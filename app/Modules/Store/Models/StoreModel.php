<?php

namespace App\Modules\Store\Models;

use CodeIgniter\Model;

class StoreModel extends Model
{
    protected $db;
    protected string $now;

    public function __construct()
    {
        parent::__construct();
        $this->db  = \Config\Database::connect();
        $this->now = date('Y-m-d H:i:s');
    }

    // -------------------------------------------------------
    // CATEGORIES
    // -------------------------------------------------------
    public function saveCategory(array $data, int $id = 0): bool
    {
        if ($id) {
            $data['updated_at'] = $this->now;
            return $this->db->table('store_categories')->where('id', $id)->update($data);
        }
        $data['created_at'] = $this->now;
        return $this->db->table('store_categories')->insert($data);
    }

    public function getCategories(): array
    {
        return $this->db->table('store_categories')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getCategoriesForSelect(): array
    {
        return $this->db->table('store_categories')
            ->select('id, name')
            ->where('status', '1')
            ->orderBy('name', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getCategory(int $id): ?object
    {
        return $this->db->table('store_categories')->where('id', $id)->get()->getRow();
    }

    public function deleteCategory(int $id): bool
    {
        return $this->db->table('store_categories')->where('id', $id)->delete();
    }

    // -------------------------------------------------------
    // ITEMS
    // -------------------------------------------------------
    public function saveItem(array $data, int $id = 0, array $insertImages = [], array $updateImages = []): bool
    {
        if ($id) {
            $data['updated_at'] = $this->now;
            $success = $this->db->table('store_items')->where('id', $id)->update($data);
        } else {
            $data['created_at'] = $this->now;
            $success = $this->db->table('store_items')->insert($data);
            $id      = $this->db->insertID();
        }

        if ($success) {
            foreach ($insertImages as $img) {
                $img['item_id']    = $id;
                $img['created_at'] = $this->now;
                $this->db->table('store_images')->insert($img);
            }
            foreach ($updateImages as $img) {
                $img['updated_at'] = $this->now;
                $this->db->table('store_images')->where('id', $img['id'])->update($img);
            }
        }

        return $success;
    }

    public function getItems(): array
    {
        return $this->db->table('store_items i')
            ->select('i.*, c.name AS category_name, si.image AS image')
            ->join('store_categories c', 'c.id = i.category_id', 'left')
            ->join('store_images si', 'si.item_id = i.id AND si.sort_id = 0', 'left')
            ->orderBy('i.id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getItem(int $id): ?object
    {
        $item = $this->db->table('store_items i')
            ->select('i.*, c.name AS category')
            ->join('store_categories c', 'c.id = i.category_id', 'left')
            ->where('i.id', $id)
            ->get()
            ->getRow();

        if ($item) {
            $item->images = $this->db->table('store_images')
                ->select('id, sort_id, image')
                ->where('item_id', $id)
                ->orderBy('sort_id', 'ASC')
                ->get()
                ->getResultArray();
        }

        return $item;
    }

    public function deleteItem(int $id): bool
    {
        return $this->db->table('store_items')->where('id', $id)->delete();
    }

    public function deleteImage(int $id): bool
    {
        return $this->db->table('store_images')->where('id', $id)->delete();
    }

    public function updateItemStatus(int $id, string $status): bool
    {
        return $this->db->table('store_items')->where('id', $id)->update(['status' => $status]);
    }

    // -------------------------------------------------------
    // ORDERS
    // -------------------------------------------------------
    public function getAllOrders(): array
    {
        return $this->db->table('store_orders o')
            ->select('o.id, o.order_id, o.delivery_address, o.delivery_type, o.delivery_date, o.amount,
                      s.status, o.status as status_id, c.name as customer_name, o.created_at')
            ->join('customers c', 'c.id = o.customer_id')
            ->join('store_order_status s', 's.id = o.status')
            ->orderBy('o.id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getOrderStatuses(): array
    {
        return $this->db->table('store_order_status')->get()->getResultArray();
    }

    public function getOrder(int $id): ?object
    {
        return $this->db->table('store_orders o')
            ->select('o.*, c.name as customer_name, c.phone, s.status as status_name')
            ->join('customers c', 'c.id = o.customer_id', 'left')
            ->join('store_order_status s', 's.id = o.status', 'left')
            ->where('o.id', $id)
            ->get()
            ->getRow();
    }

    public function getOrderItems(int $id): array
    {
        return $this->db->table('store_order_items oi')
            ->select('oi.*, i.name, si.image')
            ->join('store_items i', 'i.id = oi.item_id', 'left')
            ->join('store_images si', 'si.item_id = oi.item_id AND si.sort_id = 0', 'left')
            ->where('oi.order_id', $id)
            ->get()
            ->getResultArray();
    }

    public function deleteOrder(int $id): array
    {
        $order = $this->db->table('store_orders')->where('id', $id)->get()->getRow();
        if (!$order) {
            return ['status' => false, 'message' => 'Order not found.'];
        }

        $this->db->transStart();
        $this->db->table('store_order_items')->where('order_id', $id)->delete();
        $this->db->table('store_orders')->where('id', $id)->delete();
        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return ['status' => false, 'message' => 'Failed to delete order.'];
        }
        return ['status' => true, 'message' => 'Order deleted successfully.'];
    }

    public function updateOrderStatus(int $id, int $statusId): bool
    {
        return $this->db->table('store_orders')->where('id', $id)->update(['status' => $statusId]);
    }
}