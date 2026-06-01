<?php

declare(strict_types=1);

namespace App\Modules\Api\Controllers;

use App\Modules\Api\Models\ApiModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Profile – JWT-authenticated customer endpoints
 *
 * Every method (except sendServiceRequest) requires a valid JWT
 * in the `Authentication` header. sendServiceRequest accepts
 * a guest submission protected by reCAPTCHA.
 *
 * Routes (add inside an `api` group with `jwt` filter):
 *
 *   POST  api/profile/update_profile
 *   POST  api/profile/send_service_request
 *   POST  api/profile/send_service_request_guest   (no JWT, reCAPTCHA)
 *   GET   api/profile/all_requests
 *   POST  api/profile/book_now
 *   POST  api/profile/cancel_booking
 *   POST  api/profile/do_rating_review
 *   POST  api/profile/do_favorites
 *   GET   api/profile/my_favorites
 *   GET   api/profile/booking_history
 *   POST  api/profile/booking_details
 *   POST  api/profile/my_bookings
 *   POST  api/profile/is_customer_active
 *   GET   api/profile/list_notification
 *   POST  api/profile/update_notification
 *   GET   api/profile/refresh_notification_count
 *   GET   api/profile/logoff
 *   GET   api/profile/get_serving_cities/(:num)/(:num)
 *   POST  api/profile/serving_locations
 *   POST  api/profile/file_upload
 */
class ProfileController extends RestController
{
    private ApiModel $api;

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        $this->api = new ApiModel();
    }

    // ── Profile ───────────────────────────────────────────────────────────────

    public function updateProfile(): ResponseInterface
    {
        $this->validateJwt();

        $error = $this->validateInput(['name' => 'required']);
        if ($error) {
            return $this->apiError($error);
        }

        $result = $this->api->updateInfo(
            (int) $this->authUser->user_id,
            $this->request->getPost(),
            $_FILES
        );

        return $result
            ? $this->apiResponse($result, 'Profile updated successfully.')
            : $this->apiError('Some error occurred.');
    }

    // ── Service Requests ─────────────────────────────────────────────────────

    /**
     * Authenticated customer submits a service request.
     */
    public function sendServiceRequest(): ResponseInterface
    {
        $this->validateJwt();
        return $this->processServiceRequest((int) $this->authUser->user_id);
    }

    /**
     * Guest (no JWT) submits a service request — reCAPTCHA required.
     */
    public function sendServiceRequestGuest(): ResponseInterface
    {
        $error = $this->validateInput([
            'name'                 => 'required|trim',
            'phone'                => 'required|trim',
            'g-recaptcha-response' => 'required|trim',
        ]);

        if ($error) {
            return $this->apiError($error);
        }

        $recaptchaResponse = $this->request->getPost('g-recaptcha-response');
        $verify            = $this->verifyRecaptcha($recaptchaResponse, $this->request->getIPAddress());

        if (! ($verify['success'] ?? false)) {
            return $this->apiError('Captcha verification failed.');
        }

        $phone    = $this->request->getPost('phone');
        $customer = $this->api->getCustomer($phone);

        if ($customer) {
            $customerId = (int) $customer['id'];
        } else {
            $post = $this->request->getPost();
            $name = $post['name'] ?? '';

            $referralCode = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $name), 0, 2));
            $chars        = 'ACEFHJKMNPRTUVWXY4937';
            for ($i = 0; $i < 4; $i++) {
                $referralCode .= $chars[random_int(0, strlen($chars) - 1)];
            }

            $db = db_connect();
            $db->table('customers')->insert([
                'name'            => $name,
                'email'           => '',
                'password'        => '',
                'phone'           => $phone,
                'address'         => $post['address'] ?? '',
                'picture'         => '',
                'otp'             => mt_rand(1000, 9999),
                'refered_by_code' => '',
                'referral_code'   => $referralCode,
                'status'          => 1,
                'device_id'       => '',
                'terms_condition' => 0,
                'created_at'      => date('Y-m-d H:i:s'),
            ]);

            $customerId = (int) $db->insertID();
            if (! $customerId) {
                return $this->apiError('Invalid data.');
            }
        }

        return $this->processServiceRequest($customerId);
    }

    // ── Work Requests / Bookings ──────────────────────────────────────────────

    public function allRequests(): ResponseInterface
    {
        $this->validateJwt();
        $result = $this->api->allRequests((int) $this->authUser->user_id);

        return $result
            ? $this->apiResponse($result, 'Listed successfully.')
            : $this->apiError('Some error occurred.');
    }

    public function bookNow(): ResponseInterface
    {
        $this->validateJwt();

        $error = $this->validateInput(['id' => 'required|trim']);
        if ($error) {
            return $this->apiError($error);
        }

        $result = $this->api->bookNow(
            (int) $this->request->getPost('id'),
            (int) $this->authUser->user_id
        );

        if (! $result['result']) {
            return $this->apiError('Some error occurred.');
        }

        $vendorInfo = $this->api->getVendorInfo($result['booking_id']);
        $serviceId  = $this->api->getServiceId($result['booking_id']);

        send_push(1, $vendorInfo['device_id'], "कस्टमर ने आपका प्रस्ताव {$serviceId} स्वीकार कर लिया है। Team Karyadut.", 'कार्यदूत सूचना!', $vendorInfo['id'], 2);

        $rejected = $this->api->rejectedVendorsProposal($result['booking_id']);
        send_push(4, $rejected['device_id'], "कस्टमर ने किसी और का प्रस्ताव {$serviceId} स्वीकार कर लिया है। Team Karyadut.", 'कार्यदूत सूचना!', $rejected['id'], 2);

        return $this->apiResponse(true, 'Booked successfully.');
    }

    public function cancelBooking(): ResponseInterface
    {
        $this->validateJwt();

        $error = $this->validateInput(['booking_id' => 'required|trim']);
        if ($error) {
            return $this->apiError($error);
        }

        $bookingId = (int) $this->request->getPost('booking_id');
        $result    = $this->api->doCancelBooking($bookingId);

        if (! $result) {
            return $this->apiError('Sorry, vendor has already cancelled the booking.');
        }

        $vendorInfo = $this->api->getVendorInfo($bookingId);
        $serviceId  = $this->api->getServiceId($bookingId);

        send_push(2, $vendorInfo['device_id'], "कस्टमर ने अपना सर्विस अनुरोध {$serviceId} कैंसिल कर दिया है। Team Karyadut.", 'कार्यदूत सूचना!', $vendorInfo['id'], 2);

        return $this->apiResponse(null, 'Booking cancelled successfully.');
    }

    public function doRatingReview(): ResponseInterface
    {
        $this->validateJwt();

        $error = $this->validateInput([
            'booking_id' => 'required|trim',
            'rating'     => 'required|trim',
        ]);

        if ($error) {
            return $this->apiError($error);
        }

        $result = $this->api->doRatingReview(
            (int) $this->request->getPost('booking_id'),
            (int) $this->request->getPost('rating')
        );

        return $result
            ? $this->apiResponse(null, 'Thank you for your rating.')
            : $this->apiError('Some error occurred.');
    }

    public function doFavorites(): ResponseInterface
    {
        $this->validateJwt();

        $error = $this->validateInput([
            'customer_id' => 'required|trim',
            'status'      => 'required|trim',
        ]);

        if ($error) {
            return $this->apiError($error);
        }

        $result = $this->api->doFavorites($this->request->getPost());

        return $this->apiResponse($result, 'Favourite updated successfully.');
    }

    public function myFavorites(): ResponseInterface
    {
        $this->validateJwt();

        $error = $this->validateInput(['customer_id' => 'required|trim']);
        if ($error) {
            return $this->apiError($error);
        }

        $result = $this->api->myFavorites((int) $this->request->getPost('customer_id'));

        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No favourites available.', 404);
    }

    public function bookingHistory(): ResponseInterface
    {
        $this->validateJwt();
        $result = $this->api->myBookings((int) $this->authUser->user_id, [2, 3, 4]);

        return $result
            ? $this->apiResponse($result, 'Booking history listed successfully.')
            : $this->apiResponse([], 'No bookings found.');
    }

    public function myBookings(): ResponseInterface
    {
        $this->validateJwt();
        $result = $this->api->myBookings((int) $this->authUser->user_id, [1]);

        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No data available.', 404);
    }

    public function bookingDetails(): ResponseInterface
    {
        $this->validateJwt();

        $bookingId = (int) $this->request->getPost('booking_id');
        $result    = $this->api->bookingDetails($bookingId);

        return $result
            ? $this->apiResponse($result, 'Listed successfully.')
            : $this->apiError('No data found.', 404);
    }

    public function isCustomerActive(): ResponseInterface
    {
        $this->validateJwt();

        $status = (int) $this->request->getPost('status');
        $this->api->isCustomerActive((int) $this->authUser->user_id, $status);

        return $this->apiResponse([], 'Updated successfully.');
    }

    // ── Notifications ─────────────────────────────────────────────────────────

    public function listNotification(): ResponseInterface
    {
        $this->validateJwt();
        $result = $this->api->allNotifications((int) $this->authUser->user_id);

        return $this->apiResponse($result, $result ? 'Listed successfully.' : 'No data found.');
    }

    public function updateNotification(): ResponseInterface
    {
        $this->validateJwt();

        $error = $this->validateInput(['id' => 'required|trim']);
        if ($error) {
            return $this->apiError($error);
        }

        $result = $this->api->updateNotification(
            (int) $this->authUser->user_id,
            $this->request->getPost('id')
        );

        return $this->apiResponse($result, 'Updated successfully.');
    }

    public function refreshNotificationCount(): ResponseInterface
    {
        $this->validateJwt();
        $this->api->refreshNotificationCount((int) $this->authUser->user_id);

        return $this->apiResponse(null, 'Listed successfully.');
    }

    // ── Session / Misc ────────────────────────────────────────────────────────

    public function logoff(): ResponseInterface
    {
        $this->validateJwt();
        $result = $this->api->logoff((int) $this->authUser->user_id);

        return $result
            ? $this->apiResponse([], 'Logoff successful.')
            : $this->apiError('Failed.');
    }

    // ── Locations ─────────────────────────────────────────────────────────────

    public function getServingCities(int $categoryId, int $subcategoryId = 0): ResponseInterface
    {
        $this->validateJwt();
        $result = $this->api->getServingCities($categoryId, $subcategoryId);

        if (! $result) {
            return $this->apiError('No data found.', 404);
        }

        $uploadImage = $this->api->checkUploadImage($categoryId, $subcategoryId);

        return $this->apiResponse(
            ['cities' => $result, 'upload_image' => $uploadImage],
            'Listed successfully.'
        );
    }

    public function servingLocations(): ResponseInterface
    {
        $this->validateJwt();

        $categoryId    = $this->request->getPost('category_id');
        $subcategoryId = (int) ($this->request->getPost('subcategory_id') ?? 0);
        $pincode       = $this->request->getPost('pincode');

        if (empty($categoryId) || ! ctype_digit((string) $categoryId)) {
            return $this->apiError('Invalid or missing category_id.', 400);
        }

        if (empty($pincode) || ! preg_match('/^\d{6}$/', $pincode)) {
            return $this->apiError('Invalid or missing pincode. Must be 6 digits.', 400);
        }

        $categoryId  = (int) $categoryId;
        $pincodeInfo = $this->api->getPincodeInfoByNumber($pincode);

        if (empty($pincodeInfo)) {
            return $this->apiError('Pincode not found.', 404);
        }

        $locations = $this->api->getServingLocations($categoryId, $subcategoryId, $pincode);

        if (! empty($locations)) {
            $uploadImage = $this->api->checkUploadImage($categoryId, $subcategoryId);
            return $this->apiResponse([
                'locations'    => $locations,
                'upload_image' => $uploadImage,
                'pincode'      => $pincodeInfo,
                'count'        => count($locations),
            ], 'Listed successfully.');
        }

        return $this->response->setStatusCode(404)->setJSON([
            'status'   => false,
            'message'  => 'No vendors found serving this pincode for the selected category.',
            'pincode'  => $pincodeInfo,
            'response' => ['locations' => []],
        ]);
    }

    // ── File upload ───────────────────────────────────────────────────────────

    public function fileUpload(): ResponseInterface
    {
        $this->validateJwt();

        try {
            $file = $this->request->getFile('service_requests');

            if (! $file || ! $file->isValid() || $file->hasMoved()) {
                throw new \Exception('No valid file was uploaded.');
            }

            $allowed   = ['gif', 'jpg', 'png', 'jpeg'];
            $extension = strtolower($file->getClientExtension());

            if (! in_array($extension, $allowed, true)) {
                throw new \Exception('File type not allowed.');
            }

            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/service_requests/', $newName);

            return $this->apiResponse(
                'uploads/service_requests/' . $newName,
                'Uploaded successfully.'
            );
        } catch (\Throwable $e) {
            return $this->apiError('Error: ' . $e->getMessage());
        }
    }

    // ── Private helpers ───────────────────────────────────────────────────────

    private function processServiceRequest(int $customerId): ResponseInterface
    {
        $error = $this->validateInput([
            'category_id' => 'required|trim',
            'address'     => 'required',
            'description' => 'required',
            'date'        => 'required',
            'time'        => 'required',
        ]);

        if ($error) {
            return $this->apiError($error);
        }

        $post    = $this->request->getPost();
        $date    = $post['date'];
        $time    = date('H:i:s', strtotime($post['time']));
        $dtError = $this->validateFutureDateTime("{$date} {$time}");

        if ($dtError !== null) {
            return $this->apiError($dtError);
        }

        // Handle optional file upload
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $file->move(FCPATH . 'uploads/service_requests/');
            $post['image'] = 'uploads/service_requests/' . $file->getName();
        }

        $post['customer_id']    = $customerId;
        $post['city_id']        = (int) ($post['city_id'] ?? 0);
        $post['subcategory_id'] = (int) ($post['subcategory_id'] ?? 0);

        $result = $this->api->addServiceRequest($post);

        return $result['result']
            ? $this->response->setJSON([
                'status'   => true,
                'response' => false,
                'message'  => 'Service Request Received Successfully.',
                'order_id' => $result['service_id'],
              ])
            : $this->apiError('Some error occurred.');
    }

    private function validateFutureDateTime(string $inputDateTime): ?string
    {
        $dt = \DateTime::createFromFormat('Y-m-d H:i:s', $inputDateTime);

        if (! $dt) {
            return 'The Date and Time is not valid.';
        }

        $future = (new \DateTime())->add(new \DateInterval('PT10M'));

        if ($dt < $future) {
            return 'The Date and Time must be at least 10 minutes ahead of the current time.';
        }

        return null;
    }

    private function verifyRecaptcha(string $response, ?string $remoteIp = null): array
    {
        $data = [
            'secret'   => env('reCAPTCHA_SECRET_KEY', ''),
            'response' => $response,
            'remoteip' => $remoteIp,
        ];

        $ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS     => http_build_query($data),
        ]);

        $output = curl_exec($ch);
        curl_close($ch);

        return json_decode($output, true) ?? ['success' => false];
    }
}
