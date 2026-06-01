<?php

declare(strict_types=1);

namespace App\Modules\Api\Controllers;

use App\Modules\Api\Models\ApiModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Store – JWT-authenticated store/e-commerce endpoints
 *
 * Routes (inside `api` group with `jwt` filter):
 *
 *   GET   api/store/home
 *   GET   api/store/items/(:num)
 *   GET   api/store/group_items/(:alphanum)
 *   POST  api/store/create_order
 *   GET   api/store/orders
 *   GET   api/store/order/(:num)
 *   GET   api/store/active_orders
 *   GET   api/store/completed_orders
 *   GET   api/store/cancelled_orders
 *   GET   api/store/order_history
 *   POST  api/store/cancel_order
 */
class StoreController extends RestController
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

    // ── Store home / catalogue ────────────────────────────────────────────────

    public function home(): ResponseInterface
    {
        $result = $this->api->getStoreHome();

        return $result['status']
            ? $this->apiResponse($result['data'], 'Success')
            : $this->apiError('Your account is inactive.');
    }

    public function items(int $categoryId): ResponseInterface
    {
        $result = $this->api->getStoreItems($categoryId);

        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No data found.', 404);
    }

    public function groupItems(string $code): ResponseInterface
    {
        $result = $this->api->getItemsByCode($code);

        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No data found.', 404);
    }

    // ── Orders ────────────────────────────────────────────────────────────────

    public function createOrder(): ResponseInterface
    {
        try {
            $error = $this->validateInput([
                'delivery_address' => 'required|trim',
                'delivery_type'    => 'required|trim',
            ]);

            if ($error) {
                throw new \Exception($error);
            }

            $deliveryType = $this->request->getPost('delivery_type', true);
            if ($deliveryType === 'schedule') {
                $extra = $this->validateInput([
                    'date' => 'required|trim',
                    'time' => 'required|trim',
                ]);
                if ($extra) {
                    throw new \Exception($extra);
                }
            }

            $items = $this->request->getPost('items', true);
            if (! is_array($items) || empty($items)) {
                throw new \Exception('Items are required and must be an array.');
            }

            foreach ($items as $itemId => $qty) {
                if (! is_numeric($itemId) || ! is_numeric($qty) || $qty <= 0) {
                    throw new \Exception('Invalid item or quantity provided.');
                }
            }

            $post                = $this->request->getPost();
            $post['customer_id'] = (int) $this->authUser->user_id;
            $response            = $this->api->createOrder($post);

            if (! $response['status']) {
                throw new \Exception($response['message']);
            }

            return $this->response->setJSON($response);
        } catch (\Throwable $e) {
            return $this->apiError($e->getMessage());
        }
    }

    public function orders(): ResponseInterface
    {
        $result = $this->api->getStoreOrders((int) $this->authUser->user_id);

        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No data found.', 404);
    }

    public function order(int $id): ResponseInterface
    {
        $result = $this->api->getStoreOrder((int) $this->authUser->user_id, $id);

        if (! $result) {
            return $this->apiError('No data found.', 404);
        }

        $result['items'] = $this->api->getOrderItems($id);

        return $this->apiResponse($result);
    }

    // ── Order status lists ────────────────────────────────────────────────────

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
                $firebase = service('firebase');
                $firebase->send_push('', [$deviceId], "Current Status: Order Cancelled", 'Store Order Update', (int) $this->authUser->user_id);
            }

            return $this->apiResponse(null, 'Order cancelled successfully.');
        } catch (\Throwable $e) {
            return $this->apiError($e->getMessage());
        }
    }
}
