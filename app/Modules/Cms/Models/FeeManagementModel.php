<?php

namespace App\Modules\Cms\Models;

use CodeIgniter\Model;

class FeeManagementModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function getServices(): array
    {
        return $this->db->table('services')
            ->select('id, name, reg_fee, booking_fee')
            ->orderBy('name', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function updateFees(array $ids, array $regFees, array $bookingFees): bool
    {
        $batch = [];
        foreach ($ids as $key => $id) {
            $batch[] = [
                'id'          => (int) $id,
                'reg_fee'     => $regFees[$key]     ?? 0,
                'booking_fee' => $bookingFees[$key] ?? 0,
            ];
        }

        if (empty($batch)) return false;

        $this->db->transBegin();
        try {
            $this->db->table('services')->updateBatch($batch, 'id');
            $this->db->transCommit();
            return true;
        } catch (\Exception $e) {
            $this->db->transRollback();
            return false;
        }
    }
}