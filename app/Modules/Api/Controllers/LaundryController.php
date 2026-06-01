<?php

declare(strict_types=1);

namespace App\Modules\Api\Controllers;

use App\Modules\Api\Models\ApiModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Laundry – JWT-authenticated laundry service endpoints
 *
 * Routes (inside `api` group with `jwt` filter):
 *
 *   GET   api/laundry/home
 *   GET   api/laundry/price_list
 *   POST  api/laundry/send_service_request
 *   POST  api/laundry/cancel_order
 *   GET   api/laundry/active_orders
 *   GET   api/laundry/completed_orders
 *   GET   api/laundry/cancelled_orders
 *   GET   api/laundry/order_history
 */
class LaundryController extends RestController
{
    private ApiModel $api;

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        $this->api = new ApiModel();
        $this->validateJwt();
    }

    public function home(): ResponseInterface
    {
        $result = $this->api->getLaundryHome();

        return $result['status']
            ? $this->apiResponse($result['data'], 'Success')
            : $this->apiError('Your account is inactive.');
    }

    public function priceList(): ResponseInterface
    {
        $result = $this->api->getLaundryPrice();

        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No data found.', 404);
    }

    public function sendServiceRequest(): ResponseInterface
    {
        $error = $this->validateInput([
            'subcategory_id' => 'required|trim',
            'address'        => 'required',
            'description'    => 'required',
            'date'           => 'required',
            'time'           => 'required',
        ]);

        if ($error) {
            return $this->apiError($error);
        }

        $post                 = $this->request->getPost();
        $post['customer_id']  = (int) $this->authUser->user_id;
        $post['category_id']  = 86;

        $result = $this->api->addLaundryServiceRequest($post);

        if (! $result['result']) {
            return $this->apiError('Some error occurred.');
        }

        $deviceId = $this->api->getCustomerDeviceId((int) $this->authUser->user_id);
        if ($deviceId) {
            $this->sendStatusPush(
                $deviceId,
                'Order Received',
                (int) $this->authUser->user_id
            );
        }

        return $this->apiResponse(false, 'Service request added successfully.');
    }

    public function cancelOrder(): ResponseInterface
    {
        try {
            $error = $this->validateInput(['booking_id' => 'required|trim']);
            if ($error) {
                throw new \Exception($error);
            }

            $bookingId = (int) $this->request->getPost('booking_id');
            $rec       = $this->api->getLaundryOrder($bookingId, (int) $this->authUser->user_id);

            if (! $rec) {
                throw new \Exception('No data found.');
            }

            if ($rec->status !== '0') {
                throw new \Exception("You can't cancel a " . order_status_for_customer((int) $rec->status) . ' order.');
            }

            if (! $this->api->cancelLaundryOrder($bookingId)) {
                throw new \Exception('Something went wrong. Please try again.');
            }

            $deviceId = $this->api->getCustomerDeviceId((int) $this->authUser->user_id);
            if ($deviceId) {
                $this->sendStatusPush($deviceId, 'Order Cancelled', (int) $this->authUser->user_id);
            }

            return $this->apiResponse(null, 'Order cancelled successfully.');
        } catch (\Throwable $e) {
            return $this->apiError($e->getMessage());
        }
    }

    public function activeOrders(): ResponseInterface
    {
        $result = $this->api->myBookingsLaundry((int) $this->authUser->user_id, ['0','1','2','3','4']);

        return $this->apiResponse($result, 'Order history listed successfully.');
    }

    public function completedOrders(): ResponseInterface
    {
        $result = $this->api->myBookingsLaundry((int) $this->authUser->user_id, ['5']);

        return $this->apiResponse($result, 'Order history listed successfully.');
    }

    public function cancelledOrders(): ResponseInterface
    {
        $result = $this->api->myBookingsLaundry((int) $this->authUser->user_id, ['6','7']);

        return $this->apiResponse($result, 'Booking history listed successfully.');
    }

    public function orderHistory(): ResponseInterface
    {
        $result = $this->api->myBookingsLaundry((int) $this->authUser->user_id, ['5','6','7']);

        return $this->apiResponse($result, 'Booking history listed successfully.');
    }

    // ── Private ───────────────────────────────────────────────────────────────

    private function sendStatusPush(string $deviceId, string $status, int $userId): void
    {
        $firebase = service('firebase');   // bind Firebase as a CI4 service or load here
        $firebase->send_push(
            '',
            [$deviceId],
            "Here's an update on the status of your laundry service:\r\nCurrent Status: {$status}",
            'Laundry Service Status Update',
            $userId
        );
    }
}
