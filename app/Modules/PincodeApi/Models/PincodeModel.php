<?php

declare(strict_types=1);

namespace App\Modules\PincodeApi\Models;

use CodeIgniter\Model;

/**
 * PincodeModel
 *
 * Handles DB queries for States, Districts, and Pincodes
 * using the kd_* tables.
 */
class PincodeModel extends Model
{
    // ── States ────────────────────────────────────────────────────────────────

    public function getStates(): array
    {
        return $this->db->table('kd_states')
            ->select('id, statename')
            ->orderBy('statename', 'ASC')
            ->get()->getResultArray();
    }

    public function stateExists(int $stateId): bool
    {
        return $this->db->table('kd_states')
            ->where('id', $stateId)
            ->countAllResults() > 0;
    }

    // ── Districts ─────────────────────────────────────────────────────────────

    public function getDistricts(int $stateId): array
    {
        return $this->db->table('kd_districts')
            ->select('kd_districts.id, kd_districts.district, kd_states.statename')
            ->join('kd_states', 'kd_states.id = kd_districts.state_id', 'left')
            ->where('kd_districts.state_id', $stateId)
            ->orderBy('kd_districts.district', 'ASC')
            ->get()->getResultArray();
    }

    public function districtExists(int $districtId): bool
    {
        return $this->db->table('kd_districts')
            ->where('id', $districtId)
            ->countAllResults() > 0;
    }

    // ── Pincodes ──────────────────────────────────────────────────────────────

    public function getPincodes(int $districtId): array
    {
        return $this->db->table('kd_pincodes')
            ->select('kd_pincodes.id, kd_pincodes.officename, kd_pincodes.pincode,
                      kd_pincodes.latitude, kd_pincodes.longitude,
                      kd_districts.district, kd_states.statename', false)
            ->join('kd_districts', 'kd_districts.id = kd_pincodes.district_id', 'left')
            ->join('kd_states',    'kd_states.id    = kd_pincodes.state_id',    'left')
            ->where('kd_pincodes.district_id', $districtId)
            ->orderBy('kd_pincodes.pincode', 'ASC')
            ->get()->getResultArray();
    }

    public function getLocationsByPincode(string $pincode): array
    {
        return $this->db->table('kd_pincodes')
            ->select('kd_pincodes.id, kd_pincodes.officename, kd_pincodes.pincode,
                      kd_pincodes.latitude, kd_pincodes.longitude,
                      kd_districts.district, kd_states.statename', false)
            ->join('kd_districts', 'kd_districts.id = kd_pincodes.district_id', 'left')
            ->join('kd_states',    'kd_states.id    = kd_pincodes.state_id',    'left')
            ->where('kd_pincodes.pincode', $pincode)
            ->orderBy('kd_pincodes.officename', 'ASC')
            ->get()->getResultArray();
    }
}