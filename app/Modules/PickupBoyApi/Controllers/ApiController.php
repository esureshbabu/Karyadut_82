<?php

declare(strict_types=1);

namespace App\Modules\PickupBoyApi\Controllers;

use App\Modules\PickupBoyApi\Models\ApiModel;
use App\Modules\Api\Controllers\RestController;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * PickupBoy Api Controller
 *
 * All routes except `login` require a valid JWT in the
 * `Authentication` header (validated via RestController::validateJwt).
 *
 * Routes (add to your routes file):
 *
 *   POST  pickup_boy/login
 *   GET   pickup_boy/pickup_orders
 *   GET   pickup_boy/delivery_orders
 *   GET   pickup_boy/completed_orders
 *   POST  pickup_boy/verify_pickup_otp
 *   POST  pickup_boy/verify_delivery_otp
 *   GET   pickup_boy/laundry_items
 */
class ApiController extends RestController
{
    private ApiModel $api;

    // Methods that do NOT require JWT
    private const GUEST_METHODS = ['login'];

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        $this->api = new ApiModel();
    }

    // ── Auth ──────────────────────────────────────────────────────────────────

    public function login(): ResponseInterface
    {
        $error = $this->validateInput([
            'phone'    => 'required|trim',
            'password' => 'required',
        ]);

        if ($error) {
            return $this->apiError($error);
        }

        $phone    = $this->request->getPost('phone',    true);
        $password = $this->request->getPost('password', true);

        $pickupBoy = $this->api->login($phone, $password);

        if (! $pickupBoy) {
            return $this->apiError('Invalid phone number or password.');
        }

        if ($pickupBoy->status == '0') {
            return $this->apiError('Your account has been deactivated.');
        }

        if ($pickupBoy->picture) {
            $pickupBoy->picture = base_url($pickupBoy->picture);
        }

        $token = $this->getJwt([
            'user_id' => $pickupBoy->id,
            'name'    => $pickupBoy->name,
            'phone'   => $pickupBoy->phone,
        ]);

        return $this->response->setJSON([
            'status'   => true,
            'message'  => 'Logged in successfully.',
            'auth_key' => $token,
            'response' => $pickupBoy,
        ]);
    }

    // ── Orders ────────────────────────────────────────────────────────────────

    public function pickupOrders(): ResponseInterface
    {
        $this->validateJwt();

        $result = $this->api->getOrders(['2'], (int) $this->authUser->user_id, 1);

        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No data found.', 404);
    }

    public function deliveryOrders(): ResponseInterface
    {
        $this->validateJwt();

        $result = $this->api->getOrders(['4'], (int) $this->authUser->user_id, 2);

        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No data found.', 404);
    }

    public function completedOrders(): ResponseInterface
    {
        $this->validateJwt();

        $result = $this->api->getOrders(['5'], (int) $this->authUser->user_id, 2);

        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No data found.', 404);
    }

    // ── OTP verification ──────────────────────────────────────────────────────

    public function verifyPickupOtp(): ResponseInterface
    {
        $this->validateJwt();

        try {
            $error = $this->validateInput([
                'booking_id' => 'required|trim',
                'otp'        => 'required|trim|numeric',
                'amount'     => 'required|trim|numeric',
                'items'      => 'required',
            ]);

            if ($error) {
                throw new \Exception($error);
            }

            $post      = $this->request->getPost(null, true);
            $items     = $post['items'] ?? [];
            $bookingId = (int) $post['booking_id'];

            if (! is_array($items) || empty($items)) {
                throw new \Exception('Items array is invalid.');
            }

            // Validate each item and compute total
            $amount    = 0.0;
            $itemsData = [];

            foreach ($items as $itemId => $qty) {
                if (! ctype_digit((string) $itemId) || ! ctype_digit((string) $qty)) {
                    throw new \Exception('Item validation failed.');
                }

                $item = $this->api->getLaundryItem((int) $itemId);

                if (! $item) {
                    throw new \Exception("Invalid item ID: {$itemId}");
                }

                $price   = $item->our_price * (int) $qty;
                $amount += $price;

                $itemsData[] = [
                    'booking_id'   => $bookingId,
                    'item_id'      => $itemId,
                    'qty'          => $qty,
                    'total_price'  => $price,
                    'name'         => $item->name,
                    'kg_pcs'       => $item->kg_pcs,
                    'market_price' => $item->market_price,
                    'our_price'    => $item->our_price,
                ];
            }

            // Amount must match what client sent
            if ((float) $post['amount'] !== $amount) {
                throw new \Exception("Amount mismatch: expected {$amount}.");
            }

            // Validate order ownership and status
            $rec = $this->api->getOrder($bookingId, (int) $this->authUser->user_id);

            if (! $rec) {
                throw new \Exception('Invalid order ID.');
            }

            if ($rec->status !== '2') {
                throw new \Exception(
                    "You can't pick up a " . order_status_for_pickup_boy((int) $rec->status) . ' order.'
                );
            }

            if ((string) $rec->serv_otp !== (string) $post['otp']) {
                throw new \Exception('Invalid OTP.');
            }

            // Persist
            if (! $this->api->verifyPickupOtp($bookingId, $amount, $itemsData)) {
                throw new \Exception('Something went wrong. Please try again.');
            }

            // Push notification to customer
            $deviceId = $this->api->getCustomerDeviceId((int) $rec->customer_id);
            if ($deviceId) {
                $firebase = service('firebase');
                $firebase->send_push(
                    '',
                    [$deviceId],
                    "Here's an update on the status of your laundry service:\r\nCurrent Status: " . order_status_for_customer(3),
                    'Laundry Service Status Update',
                    1
                );
            }

            return $this->apiResponse('', 'OTP verified successfully.');
        } catch (\Throwable $e) {
            return $this->apiError($e->getMessage());
        }
    }

    public function verifyDeliveryOtp(): ResponseInterface
    {
        $this->validateJwt();

        try {
            $error = $this->validateInput([
                'booking_id' => 'required|trim',
                'otp'        => 'required|numeric',
            ]);

            if ($error) {
                throw new \Exception($error);
            }

            $post      = $this->request->getPost(null, true);
            $bookingId = (int) $post['booking_id'];

            $rec = $this->api->getOrder($bookingId, (int) $this->authUser->user_id);

            if (! $rec) {
                throw new \Exception('Invalid order ID.');
            }

            if ($rec->status !== '4') {
                throw new \Exception(
                    "You can't deliver a " . order_status_for_pickup_boy((int) $rec->status) . ' order.'
                );
            }

            if ((string) $rec->serv_otp !== (string) $post['otp']) {
                throw new \Exception('Invalid OTP.');
            }

            if (! $this->api->verifyDeliveryOtp($bookingId)) {
                throw new \Exception('Something went wrong. Please try again.');
            }

            // Push notification to customer
            $deviceId = $this->api->getCustomerDeviceId((int) $rec->customer_id);
            if ($deviceId) {
                $firebase = service('firebase');
                $firebase->send_push(
                    '',
                    [$deviceId],
                    "Here's an update on the status of your laundry service:\r\nCurrent Status: " . order_status_for_customer(5),
                    'Laundry Service Status Update',
                    1
                );
            }

            return $this->apiResponse('', 'OTP verified successfully.');
        } catch (\Throwable $e) {
            return $this->apiError($e->getMessage());
        }
    }

    // ── Laundry items ─────────────────────────────────────────────────────────

    public function laundryItems(): ResponseInterface
    {
        $this->validateJwt();

        $result = $this->api->getLaundryItems();

        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No data found.', 404);
    }
}