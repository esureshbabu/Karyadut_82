<?php

namespace App\Modules\Notifications\Models;

use CodeIgniter\Model;

class NotificationsModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function notificationList(): array
    {
        return $this->db->table('notifications')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getCustomers(): array
    {
        return $this->db->table('customers')
            ->select('id, name, phone')
            ->where('status', '1')
            ->get()
            ->getResultArray();
    }

    public function getVendors(): array
    {
        return $this->db->table('vendors')
            ->select('id, name, phone')
            ->where('status', '1')
            ->get()
            ->getResultArray();
    }

    public function addNotification(array $post): int|false
    {
        $type    = (int) $post['type'];
        $list    = $type === 1 ? ($post['customer_ids'] ?? []) : ($post['vendor_ids'] ?? []);
        $userIds = implode(', ', $list);

        $data = [
            'title'       => $post['title'],
            'description' => $post['description'],
            'type'        => $type,
            'status'      => 0,
            'type_id'     => 0,
            'user_ids'    => $userIds,
            'created_at'  => date('Y-m-d H:i:s'),
        ];

        try {
            $this->db->transBegin();
            $this->db->table('notifications')->insert($data);
            $insertId = $this->db->insertID();

            if (!$this->db->affectedRows()) {
                throw new \Exception('Insert failed');
            }

            $this->db->transCommit();
            return $insertId;
        } catch (\Exception $e) {
            $this->db->transRollback();
            return false;
        }
    }

    public function getUsers(int $type, array $userIds): array
    {
        $table = $type === 1 ? 'customers' : 'vendors';

        $builder = $this->db->table($table)
            ->select('id, name, phone, device_id')
            ->where('status', '1')
            ->where('is_active', '1')
            ->orderBy('id', 'DESC');

        if (!in_array('all', $userIds)) {
            $builder->whereIn('id', $userIds);
        }

        return $builder->get()->getResultArray();
    }

    public function updateInActive(int $type, int $id): void
    {
        $table = $type === 1 ? 'customers' : 'vendors';
        $this->db->table($table)->where('id', $id)->update(['is_active' => '0']);
    }
}