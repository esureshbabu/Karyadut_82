<?php

declare(strict_types=1);

namespace App\Modules\VendorApi\Models;

use CodeIgniter\Database\BaseConnection;

class PaymentModel
{
    private BaseConnection $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    public function saveOrder(array $data): bool
    {
        return $this->db->table('razorpay_orders')->insert($data);
    }

    public function updateOrder(string $razorpayOrderId, array $data): bool
    {
        $this->db->table('razorpay_orders')
            ->where('razorpay_order_id', $razorpayOrderId)
            ->update($data);
        return $this->db->affectedRows() > 0;
    }

    public function getOrder(string $razorpayOrderId): ?array
    {
        return $this->db->table('razorpay_orders')
            ->where('razorpay_order_id', $razorpayOrderId)
            ->get()->getRowArray() ?: null;
    }

    public function getSubscriptionAmount(): int
    {
        $row = $this->db->table('cms_content')
            ->select('description')
            ->where('title', 'vendor_subscription_amount')
            ->get()->getRow();
        return (int) ($row?->description ?? 0);
    }

    public function createSubscription(int $vendorId, int $paymentId): bool
    {
        $now = date('Y-m-d H:i:s');
        return $this->db->table('vendor_subscriptions')->insert([
            'vendor_id'  => $vendorId,
            'start_date' => $now,
            'end_date'   => date('Y-m-d H:i:s', strtotime('+30 days')),
            'payment_id' => $paymentId,
            'created_at' => $now,
        ]);
    }

    public function getPaymentHistory(int $vendorId, array $filters = []): array
    {
        $builder = $this->db->table('razorpay_orders')
            ->select('id, razorpay_order_id, razorpay_payment_id, amount,
                      currency, receipt, status, created_at, paid_at')
            ->where('user_id', $vendorId);

        $this->applyFilters($builder, $filters);

        $limit  = (int) ($filters['limit']  ?? 10);
        $offset = (int) ($filters['offset'] ?? 0);

        $rows = $builder->orderBy('created_at', 'DESC')
            ->limit($limit, $offset)
            ->get()->getResultArray();

        foreach ($rows as &$row) {
            $row['amount']         = $row['amount'] / 100;
            $row['amount_display'] = $row['currency'] . ' ' . number_format($row['amount'], 2);
        }
        unset($row);

        return $rows;
    }

    public function getPaymentHistoryCount(int $vendorId, array $filters = []): int
    {
        $builder = $this->db->table('razorpay_orders')->where('user_id', $vendorId);
        $this->applyFilters($builder, $filters);
        return $builder->countAllResults();
    }

    public function getPaymentSummary(int $vendorId): array
    {
        $row = $this->db->table('razorpay_orders')
            ->select("COUNT(*) AS total_orders,
                SUM(CASE WHEN status = 'paid'     THEN amount ELSE 0 END) AS total_paid,
                SUM(CASE WHEN status = 'captured' THEN amount ELSE 0 END) AS total_captured,
                SUM(CASE WHEN status = 'created'  THEN amount ELSE 0 END) AS total_pending,
                SUM(CASE WHEN status = 'failed'   THEN 1      ELSE 0 END) AS total_failed", false)
            ->where('user_id', $vendorId)
            ->get()->getRowArray();

        $row['total_paid']     = (($row['total_paid']     ?? 0) / 100);
        $row['total_captured'] = (($row['total_captured'] ?? 0) / 100);
        $row['total_pending']  = (($row['total_pending']  ?? 0) / 100);

        return $row;
    }

    private function applyFilters(\CodeIgniter\Database\BaseBuilder $builder, array $filters): void
    {
        if (! empty($filters['status'])) {
            $builder->where('status', $filters['status']);
        }
        if (! empty($filters['from_date'])) {
            $builder->where('DATE(created_at) >=', $filters['from_date']);
        }
        if (! empty($filters['to_date'])) {
            $builder->where('DATE(created_at) <=', $filters['to_date']);
        }
    }
}