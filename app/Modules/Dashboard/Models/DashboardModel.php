<?php

namespace App\Modules\Dashboard\Models;

use CodeIgniter\Model;

class DashboardModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function getRoles(): array
    {
        return $this->db->table('roles')->get()->getResultArray();
    }

    public function getDashboardCounts(): array
    {
        $vendors          = $this->db->table('vendors')->countAllResults();
        $customers        = $this->db->table('customers')->countAllResults();
        $category         = $this->db->table('services')->countAllResults();
        $active_customers = $this->db->table('customers')->where('is_using', '1')->countAllResults();
        $active_vendors   = $this->db->table('vendors')->where('is_using', '1')->countAllResults();
        $completed        = $this->db->table('bookings')->where('status', '4')->countAllResults();
        $ongoing          = $this->db->table('bookings')->where('status', '1')->countAllResults();
        $request_sent     = $this->db->table('bookings')->where('status', '0')->countAllResults();
        $customer_cancel  = $this->db->table('bookings')->where('status', '2')->countAllResults();
        $vendor_cancel    = $this->db->table('bookings')->where('status', '3')->countAllResults();
        $proposals        = $this->db->table('vendor_comments')->countAllResults();

        return [
            'vendors'         => $vendors,
            'customers'       => $customers,
            'category'        => $category,
            'active_customers'=> $active_customers,
            'active_vendors'  => $active_vendors,
            'completed'       => $completed,
            'ongoing'         => $ongoing,
            'request_sent'    => $request_sent,
            'customer_cancel' => $customer_cancel,
            'vendor_cancel'   => $vendor_cancel,
            'proposals'       => $proposals,
            'laundry'         => $this->getLaundryStats(),
        ];
    }

    private function getLaundryStats(): array
    {
        $stats = [
            'completed_orders_count' => ['label' => 'Completed Order',   'value' => 0],
            'cancelled_orders_count' => ['label' => 'Cancelled Order',   'value' => 0],
            'ongoing_orders_count'   => ['label' => 'Ongoing Order',     'value' => 0],
            'new_orders_count'       => ['label' => 'New Order',         'value' => 0],
            'total_collected_amount' => ['label' => 'Collected Amount',  'value' => 0],
            'total_ongoing_amount'   => ['label' => 'Ongoing Amount',    'value' => 0],
        ];

        $rows = $this->db->table('bookings_laundry')
            ->select('status, COUNT(*) as total_count, SUM(amount) as total_amount')
            ->groupBy('status')
            ->get()
            ->getResultArray();

        $recs = [];
        foreach ($rows as $row) {
            $recs[$row['status']] = $row;
        }

        $stats['completed_orders_count']['value'] = $recs[5]['total_count'] ?? 0;
        $stats['cancelled_orders_count']['value'] = ($recs[6]['total_count'] ?? 0) + ($recs[7]['total_count'] ?? 0);
        $stats['ongoing_orders_count']['value']   = ($recs[1]['total_count'] ?? 0) + ($recs[2]['total_count'] ?? 0)
                                                  + ($recs[3]['total_count'] ?? 0) + ($recs[4]['total_count'] ?? 0);
        $stats['new_orders_count']['value']       = $recs[0]['total_count'] ?? 0;
        $stats['total_collected_amount']['value'] = $recs[5]['total_amount'] ?? 0;
        $stats['total_ongoing_amount']['value']   = ($recs[1]['total_amount'] ?? 0) + ($recs[2]['total_amount'] ?? 0)
                                                  + ($recs[3]['total_amount'] ?? 0) + ($recs[4]['total_amount'] ?? 0);

        return $stats;
    }

    public function dbUpdate(array $params): bool
    {
        return $this->db->table('admins')
            ->where('id', session()->get('admin_id'))
            ->update($params);
    }

    public function dbPassword(array $params): int
    {
        $admin = $this->db->table('admins')
            ->where('id', session()->get('admin_id'))
            ->get()
            ->getRowArray();

        if (!$admin) return 404;

        if ($admin['password'] !== sha1($params['current'])) return 302;

        $updated = $this->db->table('admins')
            ->where('id', session()->get('admin_id'))
            ->update(['password' => sha1($params['new'])]);

        return $updated ? 200 : 301;
    }

    public function checkEmailID(string $email): int
    {
        $count = $this->db->table('admins')
            ->where('email', $email)
            ->where('id !=', session()->get('admin_id'))
            ->countAllResults();

        return $count === 0 ? 200 : 404;
    }

    public function getCustomerType(array $data): array
    {
        $builder = $this->db->table('customers');

        if ($data['type'] == 1) {
            $builder->where("created_at > DATE_SUB(NOW(), INTERVAL 1 WEEK)");
        } elseif ($data['type'] == 2) {
            $builder->where("MONTH(created_at) = MONTH(CURRENT_DATE())");
        } elseif ($data['type'] == 3) {
            $builder->where("YEAR(created_at) = YEAR(CURRENT_DATE())");
        }

        return $builder
            ->select('COUNT(CASE WHEN gender = 1 THEN id END) as male, COUNT(CASE WHEN gender = 2 THEN id END) as female')
            ->where('verified', 1)
            ->get()
            ->getRowArray();
    }
}