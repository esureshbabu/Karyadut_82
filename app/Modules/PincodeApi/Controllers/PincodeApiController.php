<?php

declare(strict_types=1);

namespace App\Modules\PincodeApi\Controllers;

use App\Modules\Api\Controllers\RestController;
use App\Modules\PincodeApi\Models\PincodeModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * PincodeApiController
 *
 * Public REST endpoints for States, Districts, and Pincodes.
 * No authentication required.
 *
 * Routes (add to your routes file):
 *
 *   GET  pincode/states
 *   GET  pincode/districts/(:num)
 *   GET  pincode/pincodes/(:num)
 *   POST pincode/locations_by_pincode
 */
class PincodeApiController extends RestController
{
    private PincodeModel $pincode;

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        $this->pincode = new PincodeModel();
    }

    // ── States ────────────────────────────────────────────────────────────────

    /** GET pincode/states */
    public function states(): ResponseInterface
    {
        $result = $this->pincode->getStates();

        return ! empty($result)
            ? $this->apiResponse($result, 'Success', 200)
                ->setJSON(['status' => true, 'count' => count($result), 'response' => $result])
            : $this->apiError('No states found.', 404);
    }

    // ── Districts ─────────────────────────────────────────────────────────────

    /** GET pincode/districts/(:num) */
    public function districts(int $stateId): ResponseInterface
    {
        if (! $this->pincode->stateExists($stateId)) {
            return $this->apiError('State not found.', 404);
        }

        $result = $this->pincode->getDistricts($stateId);

        return ! empty($result)
            ? $this->response->setJSON([
                'status'   => true,
                'state_id' => $stateId,
                'count'    => count($result),
                'response' => $result,
              ])
            : $this->apiError('No districts found for this state.', 404);
    }

    // ── Pincodes ──────────────────────────────────────────────────────────────

    /** GET pincode/pincodes/(:num) */
    public function pincodes(int $districtId): ResponseInterface
    {
        if (! $this->pincode->districtExists($districtId)) {
            return $this->apiError('District not found.', 404);
        }

        $result = $this->pincode->getPincodes($districtId);

        return ! empty($result)
            ? $this->response->setJSON([
                'status'      => true,
                'district_id' => $districtId,
                'count'       => count($result),
                'response'    => $result,
              ])
            : $this->apiError('No pincodes found for this district.', 404);
    }

    // ── Locations by pincode ──────────────────────────────────────────────────

    /** POST pincode/locations_by_pincode */
    public function locationsByPincode(): ResponseInterface
    {
        $pincode = trim((string) $this->request->getPost('pincode'));

        if (! preg_match('/^\d{6}$/', $pincode)) {
            return $this->apiError('Invalid or missing pincode. Must be 6 digits.', 400);
        }

        $result = $this->pincode->getLocationsByPincode($pincode);

        return ! empty($result)
            ? $this->response->setJSON([
                'status'   => true,
                'pincode'  => $pincode,
                'count'    => count($result),
                'response' => $result,
              ])
            : $this->apiError("No locations found for pincode {$pincode}.", 404);
    }
}