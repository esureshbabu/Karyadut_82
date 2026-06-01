<?php

namespace App\Modules\Bookings\Models;

use CodeIgniter\Model;

class BookingsModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function myBookings(array $status, int $id = 0): array
    {
        $builder = $this->db->table('bookings')
            ->select("bookings.customer_id, bookings.booking_id, order_id, date, time,
                      vendors.name, vendors.rating, services.name as category_name,
                      bookings.description as work_description, vendor_comment,
                      bookings.address, COALESCE(cities.city, kd_pincodes.officename) as city,
                      bookings.image, bookings.status, completed_date, vendors.phone,
                      customers.phone as customer_phone, customers.name as customer_name,
                      vendors.id as vendor_idd, vendor_comments.created_on as vendor_comments_created,
                      bookings.created_at as booking_created_at, bookings.completed_date,
                      bookings.updated_at as booking_updated_at, bookings.subcategory_id,
                      subcategory.name as subcategory_name, vendors.business_name")
            ->join('subcategory',      'subcategory.id = bookings.subcategory_id', 'left')
            ->join('vendors',          'vendors.id = bookings.vendor_id', 'left')
            ->join('services',         'services.id = bookings.category_id')
            ->join('vendor_comments',  'vendor_comments.booking_id = bookings.booking_id', 'left')
            ->join('cities',           'cities.id = bookings.city_id', 'left')
            ->join('kd_pincodes',      'kd_pincodes.id = bookings.pincode_id', 'left')
            ->join('customers',        'customers.id = bookings.customer_id')
            ->whereIn('bookings.status', $status)
            ->groupBy('bookings.booking_id');

        if ($id !== 0) {
            $builder->where('bookings.booking_id', $id);
        }

        if (in_array(4, $status)) {
            $builder->orderBy('bookings.completed_date', 'DESC');
        } else {
            $builder->orderBy('bookings.booking_id', 'DESC');
        }

        $rs = $builder->get()->getResultArray();

        if ($rs) {
            $bookingIds  = array_column($rs, 'booking_id');
            $transaction = $this->db->table('booking_transaction')
                ->whereIn('booking_id', $bookingIds)
                ->where('status', 1)
                ->get()
                ->getResultArray();

            if ($transaction) {
                foreach ($transaction as $t) {
                    foreach ($rs as &$booking) {
                        if ($t['booking_id'] == $booking['booking_id']) {
                            $booking['accepted'] = $t['transaction_date'];
                        }
                    }
                }
            }
        }

        return $rs;
    }

    public function vendorComments(int $id): array
    {
        return $this->db->table('vendor_comments')
            ->select('vendor_comments.*, vendors.name, vendors.phone, vendors.address')
            ->join('vendors', 'vendors.id = vendor_comments.vendor_id')
            ->where('vendor_comments.booking_id', $id)
            ->get()
            ->getResultArray();
    }

    public function myBookingsTransactions(int $id): array
    {
        return $this->db->table('booking_transaction')
            ->where('booking_id', $id)
            ->where('status', 1)
            ->get()
            ->getRowArray() ?? [];
    }

    public function vendorBooking(): array
    {
        $vendors          = $this->db->table('vendors')->get()->getResultArray();
        $vendor_comments  = $this->db->table('vendor_comments')->get()->getResultArray();
        $bookings         = $this->db->table('bookings')->orderBy('booking_id', 'DESC')->get()->getResultArray();
        $vendor_categories= $this->db->table('vendors_categories')->get()->getResultArray();

        foreach ($vendors as &$vendor) {
            $vendor_completed   = 0;
            $vendors_canceled   = 0;
            $customer_canceled  = 0;
            $vendors_comments   = 0;
            $category_ids       = [];

            foreach ($vendor_categories as $vc) {
                if ($vendor['id'] == $vc['vendor_id']) {
                    $category_ids[] = $vc['category_id'];
                }
            }

            foreach ($vendor_comments as $vc) {
                if ($vendor['id'] == $vc['vendor_id']) {
                    $vendors_comments++;
                }
            }

            foreach ($bookings as $b) {
                if ($vendor['id'] == $b['vendor_id']) {
                    if ($b['status'] == 4) $vendor_completed++;
                    if ($b['status'] == 2) $customer_canceled++;
                    if ($b['status'] == 3) $vendors_canceled++;
                }
            }

            $vendor['vendor_completed']  = $vendor_completed;
            $vendor['vendors_comments']  = $vendors_comments;
            $vendor['vendors_canceled']  = $vendors_canceled;
            $vendor['customer_canceled'] = $customer_canceled;

            if (!empty($category_ids)) {
                $names = $this->db->table('services')
                    ->select('name')
                    ->whereIn('id', $category_ids)
                    ->get()
                    ->getResultArray();
                $vendor['categories'] = implode(', ', array_column($names, 'name'));
            } else {
                $vendor['categories'] = '';
            }
        }

        return $vendors;
    }

    public function customerBooking(): array
    {
        $customers = $this->db->table('customers')->get()->getResultArray();
        $bookings  = $this->db->table('bookings')->orderBy('booking_id', 'DESC')->get()->getResultArray();

        foreach ($customers as &$customer) {
            $vendor_completed  = 0;
            $customer_canceled = 0;
            $customer_count    = 0;

            foreach ($bookings as $b) {
                if ($customer['id'] == $b['customer_id']) {
                    $customer_count++;
                    if ($b['status'] == 4) $vendor_completed++;
                    if ($b['status'] == 2) $customer_canceled++;
                }
            }

            $customer['vendor_completed']  = $vendor_completed;
            $customer['customer_canceled'] = $customer_canceled;
            $customer['customer_count']    = $customer_count;
        }

        return $customers;
    }

    public function specificCustomerBooking(int $status, int $id = 0, int $type = 1): array
    {
        $builder = $this->db->table('bookings')
            ->select("bookings.customer_id, bookings.booking_id, order_id, date, time,
                      vendors.name, vendors.rating, services.name as category_name,
                      bookings.description as work_description, vendor_comment,
                      bookings.address, COALESCE(cities.city, kd_pincodes.officename) as city,
                      bookings.image, bookings.status, completed_date, vendors.phone,
                      customers.phone as customer_phone, customers.name as customer_name,
                      vendors.id as vendor_idd, vendor_comments.created_on as vendor_comments_created,
                      bookings.created_at as booking_created_at, bookings.completed_date,
                      bookings.updated_at as booking_updated_at")
            ->join('vendors',         'vendors.id = bookings.vendor_id', 'left')
            ->join('services',        'services.id = bookings.category_id', 'left')
            ->join('vendor_comments', 'vendor_comments.booking_id = bookings.booking_id', 'left')
            ->join('customers',       'customers.id = bookings.customer_id')
            ->join('cities',          'cities.id = bookings.city_id', 'left')
            ->join('kd_pincodes',     'kd_pincodes.id = bookings.pincode_id', 'left')
            ->where('bookings.status', $status)
            ->orderBy('bookings.booking_id', 'DESC');

        if ($id !== 0) {
            if ($type == 1) {
                $builder->where('bookings.customer_id', $id);
            } else {
                $builder->where('bookings.vendor_id', $id);
            }
        }

        return $builder->get()->getResultArray();
    }

    public function changeBookingStatus(int $id): bool
    {
        return $this->db->table('bookings')
            ->where('booking_id', $id)
            ->update(['status' => 4]);
    }
}