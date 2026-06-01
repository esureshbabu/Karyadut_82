<?php

namespace App\Modules\Bookings\Models;

use CodeIgniter\Model;

class RequestModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    // -------------------------------------------------------
    // BOOKINGS
    // -------------------------------------------------------
    public function getBookings(array $statuses, int $id = 0): array
    {
        $builder = $this->db->table('bookings')
            ->select("bookings.customer_id, bookings.booking_id, bookings.order_id,
                      bookings.date, bookings.time, bookings.description as work_description,
                      bookings.address, bookings.status, bookings.completed_date,
                      bookings.image, bookings.subcategory_id,
                      bookings.created_at as booking_created_at,
                      bookings.updated_at as booking_updated_at,
                      vendors.name, vendors.rating, vendors.phone,
                      vendors.id as vendor_idd, vendors.business_name,
                      services.name as category_name,
                      subcategory.name as subcategory_name,
                      vendor_comments.vendor_comment,
                      vendor_comments.created_on as vendor_comments_created,
                      customers.name as customer_name,
                      customers.phone as customer_phone,
                      COALESCE(cities.city, kd_pincodes.officename) AS city")
            ->join('subcategory',     'subcategory.id = bookings.subcategory_id',          'left')
            ->join('vendors',         'vendors.id = bookings.vendor_id',                   'left')
            ->join('services',        'services.id = bookings.category_id')
            ->join('vendor_comments', 'vendor_comments.booking_id = bookings.booking_id',  'left')
            ->join('cities',          'cities.id = bookings.city_id',                      'left')
            ->join('kd_pincodes',     'kd_pincodes.id = bookings.pincode_id',              'left')
            ->join('customers',       'customers.id = bookings.customer_id')
            ->whereIn('bookings.status', $statuses)
            ->orderBy('bookings.booking_id', 'DESC')
            ->groupBy('bookings.booking_id');

        if ($id !== 0) {
            $builder->where('bookings.booking_id', $id);
        }

        return $builder->get()->getResultArray();
    }

    public function getVendorComments(int $bookingId): array
    {
        return $this->db->table('vendor_comments')
            ->select('vendor_comments.*, vendors.name, vendors.phone, vendors.address')
            ->join('vendors', 'vendors.id = vendor_comments.vendor_id')
            ->where('vendor_comments.booking_id', $bookingId)
            ->get()
            ->getResultArray();
    }

    public function getExpiredBookings(bool $ongoing = false): array
    {
        $currentTime = date('Y-m-d H:i:s');

        $builder = $this->db->table('bookings')
            ->select("bookings.customer_id, bookings.booking_id, bookings.order_id,
                      bookings.date, bookings.time, bookings.description as work_description,
                      bookings.address, bookings.status, bookings.completed_date,
                      bookings.image, bookings.subcategory_id,
                      bookings.created_at as booking_created_at,
                      bookings.updated_at as booking_updated_at,
                      vendors.name, vendors.rating, vendors.phone,
                      vendors.id as vendor_idd, vendors.business_name,
                      services.name as category_name,
                      subcategory.name as subcategory_name,
                      vendor_comments.vendor_comment,
                      vendor_comments.created_on as vendor_comments_created,
                      customers.name as customer_name,
                      customers.phone as customer_phone,
                      COALESCE(cities.city, kd_pincodes.officename) AS city")
            ->join('subcategory',     'subcategory.id = bookings.subcategory_id',         'left')
            ->join('vendors',         'vendors.id = bookings.vendor_id',                  'left')
            ->join('services',        'services.id = bookings.category_id')
            ->join('vendor_comments', 'vendor_comments.booking_id = bookings.booking_id')
            ->join('cities',          'cities.id = bookings.city_id',                     'left')
            ->join('kd_pincodes',     'kd_pincodes.id = bookings.pincode_id',             'left')
            ->join('customers',       'customers.id = bookings.customer_id')
            ->where('bookings.status', 0);

        if ($ongoing) {
            $builder->where(
                "DATE_ADD(CONCAT(bookings.date, ' ', bookings.time), INTERVAL 1 DAY) >",
                $currentTime
            );
        } else {
            $builder->where(
                "CONCAT(bookings.date, ' ', bookings.time) + INTERVAL 1 DAY <=",
                $currentTime
            );
        }

        return $builder->groupBy('bookings.booking_id')
            ->orderBy('bookings.booking_id', 'DESC')
            ->get()
            ->getResultArray();
    }
}