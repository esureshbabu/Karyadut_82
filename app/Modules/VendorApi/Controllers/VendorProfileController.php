<?php

declare(strict_types=1);

namespace App\Modules\VendorApi\Controllers;

use App\Modules\VendorApi\Models\VendorApiModel;
use App\Modules\Api\Controllers\RestController;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * VendorProfileController – JWT-authenticated vendor endpoints
 *
 * Routes (inside `vendor_api/profile` group, filter = jwtAuth):
 *
 *   POST  vendor_api/profile/home
 *   POST  vendor_api/profile/update_profile
 *   POST  vendor_api/profile/update_docs
 *   GET   vendor_api/profile/new_requests
 *   GET   vendor_api/profile/sent_requests
 *   GET   vendor_api/profile/sent_proposals
 *   GET   vendor_api/profile/ongoing_bookings
 *   GET   vendor_api/profile/booking_history
 *   POST  vendor_api/profile/send_proposal
 *   POST  vendor_api/profile/cancel_booking
 *   POST  vendor_api/profile/accept_reject_booking
 *   POST  vendor_api/profile/end_service
 *   POST  vendor_api/profile/update_notification
 *   GET   vendor_api/profile/list_notification
 *   GET   vendor_api/profile/sent_proposals_list
 *   POST  vendor_api/profile/is_vendor_active
 *   GET   vendor_api/profile/customer_rejected_requests
 *   POST  vendor_api/profile/booking_details
 *   GET   vendor_api/profile/refresh_notification_count
 *   GET   vendor_api/profile/logoff
 *   POST  vendor_api/profile/update_cities
 *   POST  vendor_api/profile/update_docs
 *   POST  vendor_api/profile/save_locations
 *   GET   vendor_api/profile/vendor_locations
 *   GET   vendor_api/profile/current_status
 *   GET   vendor_api/profile/subscription_plan
 */
class VendorProfileController extends RestController
{
    private VendorApiModel $api;

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        $this->api = new VendorApiModel();
        $this->validateJwt();
    }

    // ── Home ──────────────────────────────────────────────────────────────────

    public function home(): ResponseInterface
    {
        $rs = $this->api->homePage((int) $this->authUser->user_id);

        return ! empty($rs)
            ? $this->apiResponse($rs, 'Success')
            : $this->apiError('Your account is inactive.');
    }

    // ── Profile update ────────────────────────────────────────────────────────

    public function updateProfile(): ResponseInterface
    {
        $result = $this->api->updateInfo(
            (int) $this->authUser->user_id,
            $this->request->getPost()
        );

        return $result
            ? $this->apiResponse($result, 'Profile updated successfully.')
            : $this->apiError('Some error occurred.');
    }

    public function updateDocs(): ResponseInterface
    {
        $docMap = [
            'image'             => 'picture',
            'adhar_front_image' => 'adhar_front_image',
            'adhar_back_image'  => 'adhar_back_image',
            'others'            => 'other_document',
        ];

        $uploads = [];
        foreach ($docMap as $inputKey => $dbKey) {
            $file = $this->request->getFile($inputKey);
            if ($file && $file->isValid() && ! $file->hasMoved()) {
                $allowed = ['gif', 'jpg', 'png', 'jpeg', 'pdf'];
                if (! in_array(strtolower($file->getClientExtension()), $allowed, true)) {
                    return $this->apiError("File type not allowed for {$inputKey}.");
                }
                $newName = $file->getRandomName();
                $file->move(FCPATH . 'uploads/dashboard/', $newName);
                $uploads[$dbKey] = 'uploads/dashboard/' . $newName;
            }
        }

        if (empty($uploads)) {
            return $this->apiError('No files uploaded.');
        }

        $result = $this->api->updateDocs($uploads, (int) $this->authUser->user_id);

        return $result
            ? $this->apiResponse($uploads, 'Updated successfully.')
            : $this->apiError('Some error occurred.');
    }

    // ── Requests / proposals ──────────────────────────────────────────────────

    public function newRequests(): ResponseInterface
    {
        return $this->apiResponse(
            $this->api->newRequests((int) $this->authUser->user_id)
        );
    }

    public function sentRequests(): ResponseInterface
    {
        return $this->apiResponse(
            $this->api->sentProposals((int) $this->authUser->user_id)
        );
    }

    public function sentProposalsList(): ResponseInterface
    {
        $result = $this->api->sentProposals((int) $this->authUser->user_id);

        return $result
            ? $this->apiResponse($result, 'Listed successfully.')
            : $this->apiError('No data found.', 404);
    }

    public function ongoingBookings(): ResponseInterface
    {
        return $this->apiResponse(
            $this->api->ongoingBookings((int) $this->authUser->user_id, [1])
        );
    }

    public function bookingHistory(): ResponseInterface
    {
        return $this->apiResponse(
            $this->api->ongoingBookings((int) $this->authUser->user_id, [4, 2, 3])
        );
    }

    public function sendProposal(): ResponseInterface
    {
        $error = $this->validateInput([
            'booking_id' => 'required|trim',
            'proposal'   => 'required|trim',
        ]);
        if ($error) return $this->apiError($error);

        $result = $this->api->sendProposal(
            $this->request->getPost(),
            (int) $this->authUser->user_id
        );

        if (! $result) {
            return $this->apiError('Sorry, customer has already accepted another vendor proposal.');
        }

        $bookingId = (int) $this->request->getPost('booking_id');
        $serviceId = $this->api->getServiceId($bookingId);
        $customer  = $this->api->getCustomerInfo($bookingId);

        send_push(5, $customer['device_id'],
            "एक सेवा प्रदाता ने आपको अपना कार्य प्रस्ताव भेजा है {$serviceId['service_id']} के लिए, कृप्या जांचें और स्वीकार करें. Team Karyadut.",
            'कार्यदूत सूचना!', $customer['id']
        );

        return $this->apiResponse(null, 'Service updated successfully.');
    }

    public function cancelBooking(): ResponseInterface
    {
        $error = $this->validateInput(['booking_id' => 'required|trim']);
        if ($error) return $this->apiError($error);

        $bookingId = (int) $this->request->getPost('booking_id');
        $result    = $this->api->cancelBooking($bookingId);

        if (! $result) {
            return $this->apiError('Sorry, customer has already cancelled this booking.');
        }

        $serviceId = $this->api->getServiceId($bookingId);
        $customer  = $this->api->getCustomerInfo($bookingId);

        send_push(6, $customer['device_id'],
            "दुर्भाग्य से सेवा प्रदाता ने आपका सर्विस अनुरोध {$serviceId['service_id']} कैंसिल कर दिए है, असुविधा के लिए खेद है, आप फिर से सर्विस अनुरोध भेज सकते है. Team Karyadut.",
            'कार्यदूत सूचना!', $customer['id']
        );

        return $this->apiResponse(null, 'Service updated successfully.');
    }

    public function acceptRejectBooking(): ResponseInterface
    {
        $error = $this->validateInput([
            'order_id' => 'required|trim',
            'type'     => 'required|trim',
        ]);
        if ($error) return $this->apiError($error);

        $post   = $this->request->getPost();
        $result = $this->api->acceptRejectBooking($post);

        if (! $result) return $this->apiError('Some error occurred.');

        $msg = $post['type'] == 0
            ? 'Booking request rejected successfully.'
            : 'Booking request accepted successfully.';

        return $this->apiResponse(null, $msg);
    }

    public function endService(): ResponseInterface
    {
        $error = $this->validateInput([
            'order_id' => 'required|trim',
            'type'     => 'required|trim',
        ]);
        if ($error) return $this->apiError($error);

        $post = $this->request->getPost();

        if ($post['type'] == 1) {
            $otpError = $this->validateInput(['otp' => 'required|trim']);
            if ($otpError) return $this->apiError($otpError);
        }

        $result = $this->api->doEndBooking($post);

        if (! $result) return $this->apiError('Some error occurred.');

        if ($post['type'] == '0') {
            return $this->apiResponse($result);
        }

        if ($result === 'not_match') {
            return $this->apiError('Unable to match OTP.');
        }

        // type = 1, success
        $bookingId = (int) $post['order_id'];
        $serviceId = $this->api->getServiceId($bookingId);
        $customer  = $this->api->getCustomerInfo($bookingId);

        send_push(null, $customer['device_id'],
            "आपका सर्विस {$serviceId['service_id']} सफलतापूर्वक पूरा हो गया है, karyadut प्लेटफ़ॉर्म चुनने के लिए धन्यवाद. Team Karyadut.",
            'कार्यदूत सूचना!', $customer['id']
        );

        return $this->apiResponse(null, 'Service completed successfully.');
    }

    // ── Notifications ─────────────────────────────────────────────────────────

    public function listNotification(): ResponseInterface
    {
        $rs = $this->api->notifications((int) $this->authUser->user_id);

        return ! empty($rs)
            ? $this->apiResponse($rs, 'Success')
            : $this->response->setJSON(['status' => false, 'response' => [], 'message' => 'No data found']);
    }

    public function updateNotification(): ResponseInterface
    {
        $error = $this->validateInput(['id' => 'required|trim']);
        if ($error) return $this->apiError($error);

        $result = $this->api->updateNotification(
            (int) $this->authUser->user_id,
            $this->request->getPost('id')
        );

        return $this->apiResponse($result, 'Updated successfully.');
    }

    public function refreshNotificationCount(): ResponseInterface
    {
        $this->api->refreshNotificationCount((int) $this->authUser->user_id);
        return $this->apiResponse(null, 'Listed successfully.');
    }

    // ── Misc ──────────────────────────────────────────────────────────────────

    public function isVendorActive(): ResponseInterface
    {
        $this->api->isVendorActive((int) $this->authUser->user_id);
        return $this->apiResponse([], 'Updated successfully.');
    }

    public function customerRejectedRequests(): ResponseInterface
    {
        $result = $this->api->customerRejectedRequests((int) $this->authUser->user_id);

        return $result
            ? $this->apiResponse($result, 'Listed successfully.')
            : $this->response->setJSON(['status' => false, 'response' => [], 'message' => 'No data']);
    }

    public function bookingDetails(): ResponseInterface
    {
        $bookingId = (int) $this->request->getPost('booking_id');
        $result    = $this->api->bookingDetails($bookingId);

        return $result
            ? $this->apiResponse($result, 'Listed successfully.')
            : $this->apiError('No data found.', 404);
    }

    public function logoff(): ResponseInterface
    {
        $result = $this->api->logoff((int) $this->authUser->user_id);
        return $result
            ? $this->apiResponse([], 'Logoff successful.')
            : $this->apiError('Failed.');
    }

    // ── Cities / pincodes ─────────────────────────────────────────────────────

    public function updateCities(): ResponseInterface
    {
        $error = $this->validateInput(['cities' => 'required']);
        if ($error) return $this->apiError($error);

        $result = $this->api->updateVendorCities(
            $this->request->getPost(),
            (int) $this->authUser->user_id
        );

        return $result
            ? $this->apiResponse(null, 'Cities updated successfully.')
            : $this->apiError('Some error occurred.');
    }

    public function saveLocations(): ResponseInterface
    {
        $vendorId  = (int) $this->authUser->user_id;
        $pincodeIds = $this->request->getPost('pincode_ids');

        // Accept raw JSON body too
        if (empty($pincodeIds)) {
            $json       = json_decode($this->request->getBody(), true);
            $pincodeIds = $json['pincode_ids'] ?? null;
        }

        if (empty($pincodeIds) || ! is_array($pincodeIds)) {
            return $this->apiError('pincode_ids must be a non-empty array.', 400);
        }

        foreach ($pincodeIds as $pid) {
            if (! ctype_digit((string) $pid) || (int) $pid <= 0) {
                return $this->apiError("Invalid pincode_id value: {$pid}", 400);
            }
        }

        $pincodeIds = array_unique(array_map('intval', $pincodeIds));
        $saved      = $this->api->saveVendorLocations($vendorId, $pincodeIds);

        return $saved
            ? $this->apiResponse(['count' => count($pincodeIds)], 'Serving locations saved successfully.')
            : $this->apiError('Failed to save locations.', 500);
    }

    public function vendorLocations(): ResponseInterface
    {
        $result = $this->api->getVendorLocations((int) $this->authUser->user_id);

        return ! empty($result)
            ? $this->apiResponse($result)
            : $this->apiError('No locations found for this vendor.', 404);
    }

    // ── Status / subscription ─────────────────────────────────────────────────

    public function currentStatus(): ResponseInterface
    {
        $result = $this->api->getVendorCurrentStatus((int) $this->authUser->user_id);
        $msg    = $this->statusMessage((int) $result['status']);

        return $this->apiResponse($result, $msg);
    }

    public function subscriptionPlan(): ResponseInterface
    {
        $result = $this->api->getCmsContent(['vendor_subscription_amount', 'vendor_subscription_details']);

        return $result
            ? $this->apiResponse($result, 'Success')
            : $this->apiError('Some error occurred.');
    }

    private function statusMessage(int $status): string
    {
        return match($status) {
            0 => 'Your account is inactive.',
            1 => 'Your account is pending approval.',
            2 => 'Account approved. Please upload documents to get fully verified.',
            3 => 'Your account is verified. You can send proposals.',
            4 => 'Free proposal limit reached. Please subscribe to continue.',
            5 => 'Active subscription. Full access granted.',
            default => 'Unknown status.',
        };
    }
}