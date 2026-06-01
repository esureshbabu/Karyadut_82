<?php

declare(strict_types=1);

namespace App\Modules\VendorApi\Controllers;

use App\Modules\VendorApi\Models\VendorApiModel;
use App\Modules\Api\Controllers\RestController;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * VendorApiController – public (no auth required) endpoints
 *
 * Routes (add inside `vendor_api` group, no filter):
 *
 *   POST  vendor_api/login
 *   POST  vendor_api/verify_otp
 *   POST  vendor_api/resend_otp
 *   GET   vendor_api/get_city
 *   GET   vendor_api/get_category
 *   GET   vendor_api/get_subcategory/(:segment)
 *   POST  vendor_api/get_auth_token
 *   GET   vendor_api/get_app_version
 */
class VendorApiController extends RestController
{
    private VendorApiModel $api;

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        $this->api = new VendorApiModel();
    }

    // ── Auth ──────────────────────────────────────────────────────────────────

    public function login(): ResponseInterface
    {
        $error = $this->validateInput(['phone' => 'required|trim']);
        if ($error) return $this->apiError($error);

        $result = $this->api->login($this->request->getPost());

        if ($result === false)          return $this->apiError('Invalid phone number or password.');
        if ($result === 'invalid_code') return $this->apiError('Invalid referral code.');
        if (isset($result['exists']))   return $this->apiError('This phone number is registered as a customer.');

        if ($result['status'] == '0') {
            return $this->apiResponse($result, 'Your account has been deactivated.');
        }

        return $this->apiResponse($result, 'Logged in successfully.');
    }

    public function verifyOtp(): ResponseInterface
    {
        $error = $this->validateInput([
            'phone' => 'required|trim',
            'otp'   => 'required|numeric',
        ]);
        if ($error) return $this->apiError($error);

        $result = $this->api->checkLogin(
            $this->request->getPost('phone'),
            $this->request->getPost('otp')
        );

        if (! $result) return $this->apiError('Unable to match OTP.');

        $token = $this->getJwt([
            'user_id' => $result['id'],
            'name'    => $result['name'],
            'email'   => $result['email'] ?? '',
            'phone'   => $result['phone'],
        ]);

        return $this->response->setJSON([
            'status'   => true,
            'message'  => 'OTP verified successfully.',
            'auth_key' => $token,
            'response' => $result,
        ]);
    }

    public function resendOtp(): ResponseInterface
    {
        $error = $this->validateInput(['phone' => 'required|trim']);
        if ($error) return $this->apiError('Phone number is required.');

        $result = $this->api->resendOtp($this->request->getPost('phone'));

        return $result !== false
            ? $this->apiResponse($result, 'OTP sent successfully.')
            : $this->apiError('Unable to send OTP.');
    }

    // ── Lookups ───────────────────────────────────────────────────────────────

    public function getCity(): ResponseInterface
    {
        $result = $this->api->getAllCity();
        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No data found.', 404);
    }

    public function getCategory(): ResponseInterface
    {
        $result = $this->api->getAllCategory();
        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No data found.', 404);
    }

    public function getSubcategory(string $id): ResponseInterface
    {
        $result = $this->api->getAllSubcategory($id);
        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No data found.', 404);
    }

    public function getAuthToken(): ResponseInterface
    {
        $error = $this->validateInput(['phone' => 'required|trim']);
        if ($error) return $this->apiError($error);

        $result = $this->api->getVendor($this->request->getPost('phone'));
        if (! $result) return $this->apiError('No vendor found.', 404);

        $token = $this->getJwt([
            'user_id' => $result['id'],
            'name'    => $result['name'],
            'email'   => $result['email'] ?? '',
            'phone'   => $result['phone'],
        ]);

        return $this->response->setJSON([
            'status'   => true,
            'message'  => 'Success',
            'auth_key' => $token,
            'response' => $result,
        ]);
    }

    public function getAppVersion(): ResponseInterface
    {
        $result = $this->api->getAppVersion();
        return $result
            ? $this->apiResponse($result)
            : $this->apiError('No data found.', 404);
    }
}