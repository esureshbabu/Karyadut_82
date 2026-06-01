<?php

declare(strict_types=1);

namespace App\Modules\Api\Controllers;

use App\Modules\Api\Models\ApiModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Api – public (no auth required) endpoints
 *
 * Routes (add to your routes file under the `api` group):
 *
 *   POST   api/login
 *   POST   api/verify_otp
 *   POST   api/resend_otp
 *   GET    api/get_category
 *   GET    api/get_subcategory/(:num)
 *   GET    api/get_servicable_cities/(:num)
 *   GET    api/get_serving_cities/(:num)/(:num)
 *   POST   api/serving_locations
 *   POST   api/get_home
 *   POST   api/get_cms
 *   GET    api/get_app_version
 *   POST   api/get_auth_token
 */
class ApiController extends RestController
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

    // ── Auth ──────────────────────────────────────────────────────────────────

    public function login(): ResponseInterface
    {
        $error = $this->validateInput([
            'phone' => 'required|trim',
        ]);

        if ($error) {
            return $this->apiError($error);
        }

        $post   = $this->request->getPost();
        $result = $this->api->login($post);

        if ($result === false) {
            return $this->apiError('Invalid phone number or password.');
        }

        if ($result === 'invalid_code') {
            return $this->apiError('Invalid Referral code.');
        }

        if (isset($result['exists'])) {
            return $this->apiError('This phone number is registered as a vendor.');
        }

        if ($result['status'] == '0') {
            return $this->apiResponse($result, 'Your account has been deactivated.');
        }

        return $this->apiResponse($result, 'Logged in Successfully.');
    }

    public function verifyOtp(): ResponseInterface
    {
        $error = $this->validateInput([
            'phone' => 'required|trim',
            'otp'   => 'required|numeric',
        ]);

        if ($error) {
            return $this->apiError($error);
        }

        $phone  = $this->request->getPost('phone');
        $otp    = $this->request->getPost('otp');
        $result = $this->api->checkLogin($phone, $otp);

        if (! $result) {
            return $this->apiError('Unable to match OTP.');
        }

        $token = $this->getJwt([
            'user_id' => $result['id'],
            'name'    => $result['name'],
            'email'   => $result['email'],
            'phone'   => $result['phone'],
        ]);

        return $this->apiResponse($result, 'OTP verified successfully.', 200)
            ->setJSON(array_merge(
                ['status' => true, 'message' => 'OTP verified successfully.', 'auth_key' => $token],
                ['response' => $result]
            ));
    }

    public function resendOtp(): ResponseInterface
    {
        $error = $this->validateInput(['phone' => 'required|trim']);

        if ($error) {
            return $this->apiError('Phone number is required.');
        }

        $phone  = $this->request->getPost('phone');
        $result = $this->api->resendOtp($phone);

        if ($result === false) {
            return $this->apiError('Unable to send OTP.');
        }

        return $this->apiResponse($result, 'OTP sent successfully.');
    }

    // ── Categories / Locations ────────────────────────────────────────────────

    public function getCategory(): ResponseInterface
    {
        $result = $this->api->getCategory();

        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No category available.', 404);
    }

    public function getSubcategory(int $id): ResponseInterface
    {
        $result = $this->api->getAllSubcategory($id);

        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No data found.', 404);
    }

    public function getServicableCities(int $id): ResponseInterface
    {
        $result = $this->api->getServingCities($id, 0);

        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No data found.', 404);
    }

    public function getServingCities(int $categoryId, int $subcategoryId = 0): ResponseInterface
    {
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

    // ── Home / CMS ────────────────────────────────────────────────────────────

    public function getHome(): ResponseInterface
    {
        $customerId = (int) $this->request->getPost('customer_id');
        $result     = $this->api->getHome($customerId);

        return $result['status']
            ? $this->apiResponse($result['data'], 'Success')
            : $this->apiError('Your account is inactive.');
    }

    public function getCms(): ResponseInterface
    {
        $error = $this->validateInput(['type' => 'required|trim']);

        if ($error) {
            return $this->apiError($error);
        }

        $type   = $this->request->getPost('type');
        $result = $this->api->getCms($type);

        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No page available.', 404);
    }

    public function getAppVersion(): ResponseInterface
    {
        $result = $this->api->getAppVersion();

        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No data found.', 404);
    }

    public function getAuthToken(): ResponseInterface
    {
        $error = $this->validateInput(['phone' => 'required|trim']);

        if ($error) {
            return $this->apiError($error);
        }

        $phone  = $this->request->getPost('phone');
        $result = $this->api->getCustomer($phone);

        if (! $result) {
            return $this->apiError('No customer found.', 404);
        }

        $token = $this->getJwt([
            'user_id' => $result['id'],
            'name'    => $result['name'],
            'email'   => $result['email'],
            'phone'   => $result['phone'],
        ]);

        return $this->response->setJSON([
            'status'   => true,
            'message'  => 'Success',
            'auth_key' => $token,
            'response' => $result,
        ]);
    }

    // ── Listings ──────────────────────────────────────────────────────────────

    public function getListings(): ResponseInterface
    {
        $error = $this->validateInput([
            'category_id' => 'required|trim',
            'customer_id' => 'required|trim',
        ]);

        if ($error) {
            return $this->apiError($error);
        }

        $result = $this->api->listingsInfo($this->request->getPost());

        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No listings available.', 404);
    }

    // ── Work requests (public home) ───────────────────────────────────────────

    public function myWorkRequests(): ResponseInterface
    {
        $customerId = (int) $this->request->getPost('customer_id');
        $result     = $this->api->allRequests($customerId);

        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No data available.', 404);
    }

    public function myBookings(): ResponseInterface
    {
        $customerId = (int) $this->request->getPost('customer_id');
        $result     = $this->api->myBookings($customerId, [1]);

        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No data available.', 404);
    }
}
