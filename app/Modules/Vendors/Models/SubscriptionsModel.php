<?php

namespace App\Modules\Vendors\Models;

use CodeIgniter\Model;

class SubscriptionsModel extends Model
{
    protected $db;
    protected string $now;

    public function __construct()
    {
        parent::__construct();
        $this->db  = \Config\Database::connect();
        $this->now = date('Y-m-d H:i:s');
    }

    public function getActiveSubscriptions(): array
    {
        return $this->db->table('vendor_subscriptions vs')
            ->select('vs.*, v.name AS vendor_name, v.business_name, v.email, v.phone, v.plan_type')
            ->join('vendors v', 'v.id = vs.vendor_id', 'left')
            ->where('vs.end_date >=', $this->now)
            ->orderBy('vs.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getExpiredSubscriptions(): array
    {
        return $this->db->table('vendor_subscriptions vs')
            ->select('vs.*, v.name AS vendor_name, v.business_name, v.email, v.phone, v.plan_type')
            ->join('vendors v', 'v.id = vs.vendor_id', 'left')
            ->where('vs.end_date <', $this->now)
            ->orderBy('vs.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getVendorSubscriptions(int $vendorId): array
    {
        return $this->db->table('vendor_subscriptions vs')
            ->select('vs.*, v.name AS vendor_name, v.business_name, v.email, v.phone')
            ->join('vendors v', 'v.id = vs.vendor_id', 'left')
            ->where('vs.vendor_id', $vendorId)
            ->orderBy('vs.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getCounts(): array
    {
        $active  = $this->db->table('vendor_subscriptions')->where('end_date >=', $this->now)->countAllResults();
        $expired = $this->db->table('vendor_subscriptions')->where('end_date <',  $this->now)->countAllResults();

        return [
            'active'  => $active,
            'expired' => $expired,
            'total'   => $active + $expired,
        ];
    }
}