<?php

declare(strict_types=1);

namespace App\Modules\PickupBoyApi\Models;

use CodeIgniter\Database\BaseConnection;

/**
 * PickupBoy ApiModel
 *
 * Data-access layer for the pickup-boy mobile API.
 * All extract($_POST) removed, raw SQL injections replaced
 * with parameterised query-builder, type declarations added.
 * Dead / copy-paste methods (loginn, update_info, my_bookings_old,
 * accept_reject_booking, do_end_booking, etc.) that belong to the
 * vendor module are dropped — they were never called from the
 * pickup_boy controller.
 */
class ApiModel
{
    private BaseConnection $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    // ── Auth ──────────────────────────────────────────────────────────────────

    /**
     * Validate phone + SHA1 password and return the pickup_boy row, or null.
     */
    public function login(string $phone, string $password): ?object
    {
        return $this->db->table('pickup_boys')
            ->where('phone', $phone)
            ->where('password', sha1($password))
            ->get()->getRow() ?: null;
    }

    // ── Orders ────────────────────────────────────────────────────────────────

    /**
     * Fetch orders for a pickup / delivery boy.
     *
     * @param array  $status        One or more booking status codes
     * @param int    $pickupBoyId   Authenticated user ID
     * @param int    $type          1 = pickup_boy_id column, 2 = delivery_boy_id column
     */
    public function getOrders(array $status, int $pickupBoyId, int $type = 2): array
    {
        $boyColumn = ($type === 2) ? 'delivery_boy_id' : 'pickup_boy_id';

        $recs = $this->db->table('bookings_laundry b')
            ->select('b.booking_id, b.order_id, b.address, b.description,
                      CONCAT(b.date, " ", b.time) AS pickup_date,
                      b.status, b.serv_otp, b.amount, b.bill,
                      c.name AS customer_name, c.phone AS customer_phone,
                      s.name AS service_type', false)
            ->join('customers c',    'c.id = b.customer_id')
            ->join('subcategory s',  's.id = b.subcategory_id')
            ->where("b.{$boyColumn}", $pickupBoyId)
            ->whereIn('b.status', $status)
            ->get()->getResultArray();

        if (empty($recs)) {
            return [];
        }

        $bookingIds = array_column($recs, 'booking_id');

        $items = $this->db->table('bookings_laundry_details')
            ->whereIn('booking_id', $bookingIds)
            ->get()->getResultArray();

        foreach ($recs as &$rec) {
            $rec['status_text'] = order_status_for_pickup_boy((int) $rec['status']);
            $rec['bill']        = ($rec['bill'] && file_exists($rec['bill']))
                                ? base_url($rec['bill']) : '';
            $bid                = $rec['booking_id'];
            $rec['items']       = array_values(
                array_filter($items, fn($it) => $it['booking_id'] == $bid)
            );
        }
        unset($rec);

        return $recs;
    }

    /**
     * Fetch a single laundry booking that belongs to this pickup boy.
     */
    public function getOrder(int $bookingId, int $pickupBoyId): ?object
    {
        return $this->db->table('bookings_laundry')
            ->where('booking_id', $bookingId)
            ->where('pickup_boy_id', $pickupBoyId)
            ->get()->getRow() ?: null;
    }

    // ── OTP verification ──────────────────────────────────────────────────────

    /**
     * Verify pickup OTP, update booking status to 3 (picked up),
     * and insert itemised details — all inside one transaction.
     */
    public function verifyPickupOtp(int $bookingId, float $amount, array $items): bool
    {
        $this->db->transStart();

        $this->db->table('bookings_laundry')
            ->where('booking_id', $bookingId)
            ->update([
                'status'    => '3',
                'amount'    => $amount,
                'picked_at' => date('Y-m-d H:i:s'),
            ]);

        if ($this->db->affectedRows() === 0) {
            $this->db->transRollback();
            return false;
        }

        if (! empty($items)) {
            $this->db->table('bookings_laundry_details')->insertBatch($items);
        }

        $this->db->transComplete();

        return $this->db->transStatus();
    }

    /**
     * Verify delivery OTP and mark booking as delivered (status 5).
     */
    public function verifyDeliveryOtp(int $bookingId): bool
    {
        $this->db->table('bookings_laundry')
            ->where('booking_id', $bookingId)
            ->update([
                'status'       => '5',
                'delivered_at' => date('Y-m-d H:i:s'),
            ]);

        return $this->db->affectedRows() > 0;
    }

    // ── Laundry items ─────────────────────────────────────────────────────────

    /**
     * Return active laundry charge items, optionally filtered by IDs.
     */
    public function getLaundryItems(array $ids = []): array
    {
        $builder = $this->db->table('laundry_charges')
            ->select('id, name, kg_pcs, market_price, our_price')
            ->where('status', '1');

        if (! empty($ids)) {
            $builder->whereIn('id', $ids);
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Fetch a single laundry charge item by ID (active only).
     */
    public function getLaundryItem(int $id): ?object
    {
        return $this->db->table('laundry_charges')
            ->where('status', '1')
            ->where('id', $id)
            ->get()->getRow() ?: null;
    }

    // ── Customer helpers ──────────────────────────────────────────────────────

    public function getCustomerDeviceId(int $customerId): ?string
    {
        return $this->db->table('customers')
            ->where('id', $customerId)
            ->get()->getRow()?->device_id ?? null;
    }
}