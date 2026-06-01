<?php

namespace App\Modules\Laundry\Models;

use CodeIgniter\Model;

class LaundryModel extends Model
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
    // CHARGES
    // -------------------------------------------------------
    public function getCharges(): array
    {
        return $this->db->table('laundry_charges')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getCharge(int $id): ?object
    {
        return $this->db->table('laundry_charges')->where('id', $id)->get()->getRow();
    }

    public function saveCharge(array $data, int $id = 0): bool
    {
        unset($data['csrf_test_name'], $data['id']);

        if ($id) {
            $data['updated_at'] = $this->now;
            return $this->db->table('laundry_charges')->where('id', $id)->update($data);
        }
        $data['created_at'] = $this->now;
        return $this->db->table('laundry_charges')->insert($data);
    }

    // -------------------------------------------------------
    // BOOKINGS
    // -------------------------------------------------------
    public function getBookingsByStatus(array $statuses, int $id = 0): array
    {
        $statuses = array_map('strval', $statuses);

        $builder = $this->db->table('bookings_laundry as b')
            ->select("b.booking_id, b.order_id, b.address, b.description,
                      b.date, b.time, b.amount, b.bill, b.status,
                      b.confirmed_at, b.pickup_assigned_at, b.picked_at,
                      b.delivery_assigned_at, b.delivered_at, b.cancelled_at,
                      b.created_at, b.updated_at, b.pickup_boy_id, b.serv_otp,
                      b.customer_id,
                      ss.name as category,
                      s.name  as subcategory,
                      c.name  as customer_name,
                      c.phone as customer_phone,
                      c.picture as customer_picture,
                      p.name  as pickup_boy_name,
                      p.phone as pickup_boy_phone,
                      d.name  as delivery_boy_name,
                      d.phone as delivery_boy_phone")
            ->join('services as ss',   'ss.id = b.category_id')
            ->join('subcategory as s', 's.id = b.subcategory_id')
            ->join('customers as c',   'c.id = b.customer_id')
            ->join('pickup_boys as p', 'p.id = b.pickup_boy_id',   'left')
            ->join('pickup_boys as d', 'd.id = b.delivery_boy_id', 'left')
            ->whereIn('b.status', $statuses);

        if ($id !== 0) {
            $builder->where('b.booking_id', $id);
        }

        if (in_array('5', $statuses)) {
            $builder->orderBy('b.delivered_at', 'DESC');
        } elseif (in_array('3', $statuses)) {
            $builder->orderBy('b.picked_at', 'DESC');
        } else {
            $builder->orderBy('b.booking_id', 'DESC');
        }

        $bookings = $builder->groupBy('b.booking_id')->get()->getResultArray();

        if (empty($bookings)) return [];

        $bookingIds = array_column($bookings, 'booking_id');

        $items = $this->db->table('bookings_laundry_details')
            ->select('id, booking_id, item_id, qty, total_price, name, kg_pcs, market_price, our_price')
            ->whereIn('booking_id', $bookingIds)
            ->get()
            ->getResultArray();

        foreach ($bookings as &$b) {
            $b['items'] = array_values(
                array_filter($items, fn($item) => $item['booking_id'] == $b['booking_id'])
            );
        }
        unset($b);

        return $bookings;
    }

    public function getBooking(int $id): ?array
    {
        $statuses = ['0', '1', '2', '3', '4', '5', '6', '7'];
        $result   = $this->getBookingsByStatus($statuses, $id);
        return $result[0] ?? null;
    }

    // -------------------------------------------------------
    // STATUS UPDATE  ← NEW
    // -------------------------------------------------------

    /**
     * Fetch a single booking row (any status) by booking_id.
     */
    public function getOrder(int $bookingId): ?object
    {
        return $this->db->table('bookings_laundry')
            ->where('booking_id', $bookingId)
            ->get()->getRow() ?: null;
    }

    /**
     * Update booking status with the correct timestamp column
     * and optional pickup / delivery boy assignment.
     *
     * Status flow:
     *   0 → 1  confirm          → confirmed_at
     *   1 → 2  pickup assign    → pickup_boy_id, pickup_assigned_at
     *   3 → 4  delivery assign  → delivery_boy_id, delivery_assigned_at, serv_otp
     *   * → 6  admin cancel     → cancelled_at
     */
    public function changeOrderStatus(int $bookingId, int $status, int $boyId = 0): bool
    {
        $data = ['status' => (string) $status];
        $now  = date('Y-m-d H:i:s');

        switch ($status) {
            case 1:
                $data['confirmed_at'] = $now;
                break;
            case 2:
                $data['pickup_boy_id']      = $boyId;
                $data['pickup_assigned_at'] = $now;
                break;
            case 4:
                $data['delivery_boy_id']      = $boyId;
                $data['delivery_assigned_at'] = $now;
                $data['serv_otp']             = mt_rand(1001, 9999);
                break;
            case 6:
                $data['cancelled_at'] = $now;
                break;
        }

        $this->db->table('bookings_laundry')
            ->where('booking_id', $bookingId)
            ->update($data);

        return $this->db->affectedRows() > 0;
    }

    /**
     * Return all active pickup boys for the assign dropdown.
     */
    public function getPickupBoys(): array
    {
        return $this->db->table('pickup_boys')
            ->where('status', '1')
            ->orderBy('name', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * Return the FCM device_id for a customer.
     */
    public function getCustomerDeviceId(int $customerId): ?string
    {
        return $this->db->table('customers')
            ->where('id', $customerId)
            ->get()->getRow()?->device_id ?? null;
    }

    // -------------------------------------------------------
    // CUSTOMERS
    // -------------------------------------------------------
    public function getCustomers(): array
    {
        return $this->db->table('customers')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getCustomer(int $id): ?object
    {
        return $this->db->table('customers')->where('id', $id)->get()->getRow();
    }
}
