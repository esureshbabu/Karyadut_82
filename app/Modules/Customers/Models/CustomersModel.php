<?php

namespace App\Modules\Customers\Models;

use CodeIgniter\Model;

class CustomersModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function getIndividualCustomers(): array
    {
        return $this->db->table('customers as c')
            ->select('c.name, c.email, c.phone, c.created_at, c.status, c.id, c.picture')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function submitCustomers(array $params): bool
    {
        return $this->db->table('customers')->insert($params);
    }

    public function viewCustomer(int $id): ?object
    {
        return $this->db->table('customers as c')
            ->select('c.name, c.email, c.phone, c.id, c.status, c.created_at, c.picture, c.address')
            ->where('c.id', $id)
            ->get()
            ->getRow();
    }

    public function getCustomer(int $id): ?object
    {
        return $this->db->table('customers')->where('id', $id)->get()->getRow();
    }

    public function history(int $id, array $data = [], string $action = ''): array
    {
        $builder = $this->db->table('bookings as o')
            ->select('o.*, customers.name as customer_name')
            ->join('customers', 'customers.id = o.customer_id')
            ->orderBy('o.booking_id', 'DESC');

        if ($id) {
            $builder->where('o.customer_id', $id);
        }

        if ($action === 'filter' && !empty($data)) {
            $from = $data['from_date'] ?? '';
            $to   = $data['to_date'] ?? '';

            if ($from && !$to) {
                $builder->where("o.date", $from);
            } elseif (!$from && $to) {
                $builder->where("o.date", $to);
            } elseif ($from && $to) {
                $builder->where("o.date BETWEEN '$from' AND '$to'", null, false);
            }
        }

        return $builder->get()->getResultArray();
    }
}