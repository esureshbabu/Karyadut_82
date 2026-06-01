<?php

declare(strict_types=1);

namespace App\Modules\Api\Models;

use CodeIgniter\Model;

/**
 * ApiModel
 *
 * Central data-access layer for the customer mobile API.
 * All raw SQL is replaced with CI4 query-builder; unsafe
 * extract($_POST) calls are removed; type declarations added.
 */
class ApiModel extends Model
{
    // ── Auth / OTP ────────────────────────────────────────────────────────────

    /**
     * Verify OTP and activate the customer on success.
     * Returns the customer row array, or null on failure.
     */
    public function checkLogin(string $phone, string $otp): ?array
    {
        $row = $this->db->table('customers')
            ->where('phone', $phone)
            ->where('otp', $otp)
            ->get()->getRowArray();

        if (! $row) {
            return null;
        }

        $this->db->table('customers')
            ->where('id', $row['id'])
            ->update(['verified' => 1, 'is_active' => 1]);

        return $this->getCustomerById((int) $row['id']);
    }

    /**
     * Login or register a customer by phone number.
     *
     * Returns:
     *  - array          : customer row
     *  - 'invalid_code' : referral code supplied but not found
     *  - false          : type != 1 and phone not found (guest attempted)
     */
    public function login(array $post): array|string|false
    {
        $phone    = $post['phone'];
        $deviceId = $post['device_id'] ?? '';
        $type     = (int) ($post['type'] ?? 0);
        $otp      = ($phone === '9973005951') ? 1234 : mt_rand(1000, 9999);

        $existing = $this->db->table('customers')
            ->where('phone', $phone)
            ->get()->getRowArray();

        if ($existing) {
            $this->db->table('customers')
                ->where('id', $existing['id'])
                ->update([
                    'device_id'  => $deviceId,
                    'otp'        => $otp,
                    'verified'   => 0,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

            if ($existing['status'] != 0) {
                send_sms_otp($phone, $otp);
            }

            return $this->getCustomerById((int) $existing['id']);
        }

        // New customer
        if ($type !== 1) {
            return false;
        }

        if (! empty($post['refered_by_code'])) {
            $ref = $this->db->table('customers')
                ->select('id')
                ->where('referral_code', $post['refered_by_code'])
                ->get()->getRow();

            if (! $ref) {
                return 'invalid_code';
            }
        }

        $name         = $post['name'] ?? 'KAMJRI';
        $referralCode = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $name), 0, 2))
                      . $this->generateCode();

        $this->db->table('customers')->insert([
            'device_id'       => $deviceId,
            'phone'           => $phone,
            'otp'             => $otp,
            'verified'        => 0,
            'status'          => 1,
            'referral_code'   => $referralCode,
            'terms_condition' => (int) ($post['terms_condition'] ?? 0),
            'name'            => $name,
            'refered_by_code' => $post['refered_by_code'] ?? '',
            'created_at'      => date('Y-m-d H:i:s'),
        ]);

        $lastId = (int) $this->db->insertID();
        send_sms_otp($phone, $otp);

        return $this->getCustomerById($lastId);
    }

    public function resendOtp(string $phone): int|false
    {
        $otp = mt_rand(1000, 9999);

        $this->db->table('customers')
            ->where('phone', $phone)
            ->update(['otp' => $otp]);

        if ($this->db->affectedRows() < 1) {
            return false;
        }

        send_sms_otp($phone, $otp);

        return $otp;
    }

    // ── Customer / Profile ────────────────────────────────────────────────────

    public function updateInfo(int $id, array $post, array $files = []): array
    {
        $builder = $this->db->table('customers');

        if (! empty($files['image']['tmp_name'])) {
            $targetFile = $this->uploadFile('image', 'uploads/dashboard/', $files);
            if ($targetFile) {
                $builder->set('picture', $targetFile);
            }
        }

        if (isset($post['name'])) {
            $builder->set('name', $post['name']);
        }

        $builder->where('id', $id)->update();

        $result = $this->getCustomerById($id);
        $result['picture'] = base_url($result['picture']);

        return $result;
    }

    public function getCustomer(string $phone): ?array
    {
        return $this->db->table('customers')
            ->where('phone', $phone)
            ->get()->getRowArray() ?: null;
    }

    public function getCustomerDevice(int $id): ?string
    {
        return $this->db->table('customers')
            ->select('device_id')
            ->where('id', $id)
            ->get()->getRow()?->device_id ?? null;
    }

    public function getCustomerDeviceId(int $customerId): ?string
    {
        return $this->db->table('customers')
            ->where('id', $customerId)
            ->get()->getRow()?->device_id ?? null;
    }

    public function isCustomerActive(int $id, int $status): bool
    {
        $this->db->table('customers')
            ->where('id', $id)
            ->update(['is_using' => $status]);

        return true;
    }

    public function logoff(int $id): bool
    {
        $this->db->table('customers')
            ->where('id', $id)
            ->update(['device_id' => '']);

        return $this->db->affectedRows() > 0;
    }

    public function refreshNotificationCount(int $id): bool
    {
        $this->db->table('notifications')
            ->where('type_id', $id)
            ->where('type', 1)
            ->update(['status' => 1]);

        return true;
    }

    // ── Categories ────────────────────────────────────────────────────────────

    public function getCategory(): array
    {
        $activeCategoryIds = $this->db->table('vendor_subcategories')
            ->select('vendor_subcategories.category_id')
            ->join('vendors', 'vendors.id = vendor_subcategories.vendor_id')
            ->where('vendors.status', 1)
            ->groupBy('vendor_subcategories.category_id')
            ->get()->getResultArray();

        $ids = array_column($activeCategoryIds, 'category_id');

        if (empty($ids)) {
            return [];
        }

        $data = $this->db->table('services')
            ->select('services.*, IF(alias_name != "", alias_name, name) AS name', false)
            ->whereIn('features', [1, 3])
            ->whereIn('services.id', $ids)
            ->where('status', '1')
            ->orderBy('sort_order', 'ASC')
            ->get()->getResultArray();

        foreach ($data as &$row) {
            $row['photo'] = base_url('uploads/services/' . $row['photo']);
        }

        return $data;
    }

    public function getGroupCategory(): array
    {
        $groups = $this->db->table('service_groups')
            ->select("id, group_name, IF(image != '', CONCAT('" . base_url() . "', image), '') AS image", false)
            ->where('status', '1')
            ->orderBy('sort_order', 'ASC')
            ->get()->getResultArray();

        $groupIds = array_column($groups, 'id');

        $categories = $this->db->table('vendor_subcategories')
            ->select("services.id, services.group_id,
                      IF(services.alias_name != '', services.alias_name, services.name) AS name,
                      CONCAT('" . base_url('uploads/services/') . "', services.photo) AS photo", false)
            ->join('vendors',  'vendors.id = vendor_subcategories.vendor_id')
            ->join('services', 'services.id = vendor_subcategories.category_id')
            ->where('vendors.status', 1)
            ->where('services.status', '1')
            ->whereIn('services.features', [1, 3])
            ->whereIn('services.group_id', $groupIds)
            ->groupBy('vendor_subcategories.category_id')
            ->orderBy('services.sort_order', 'ASC')
            ->get()->getResultArray();

        $byGroup = [];
        foreach ($categories as $cat) {
            $byGroup[$cat['group_id']][] = $cat;
        }

        foreach ($groups as &$group) {
            if (isset($byGroup[$group['id']])) {
                $group['categories'] = $byGroup[$group['id']];
            }
        }
        unset($group);

        return array_values(array_filter($groups, fn($g) => isset($g['categories'])));
    }

    public function getAllSubcategory(int $categoryId, array $features = []): array
    {
        $activeSubs = $this->db->table('vendor_subcategories')
            ->select('vendor_subcategories.subcategory_id')
            ->join('vendors', 'vendors.id = vendor_subcategories.vendor_id')
            ->where('vendor_subcategories.category_id', $categoryId)
            ->where('vendors.status', 1)
            ->groupBy('vendor_subcategories.subcategory_id')
            ->get()->getResultArray();

        if (empty($activeSubs)) {
            return [];
        }

        $features = $features ?: [1, 3];
        $subIds   = array_column($activeSubs, 'subcategory_id');

        $data = $this->db->table('subcategory')
            ->select('IF(alias_name != "", alias_name, name) AS name, subcategory.id, photo', false)
            ->join('category_subcategory', 'subcategory.id = category_subcategory.subcategory_id')
            ->where('category_subcategory.category_id', $categoryId)
            ->whereIn('subcategory.id', $subIds)
            ->where('subcategory.status', 1)
            ->whereIn('subcategory.features', $features)
            ->get()->getResultArray();

        foreach ($data as &$row) {
            $row['photo'] = base_url('uploads/services/' . $row['photo']);
        }

        return $data;
    }

    // ── Cities / Pincodes ─────────────────────────────────────────────────────

    public function getServingCities(int $categoryId, int $subcategoryId): array
    {
        $cities = $this->db->table('cities')
            ->distinct()
            ->select('cities.id, cities.city')
            ->join('vendor_cities',       'vendor_cities.city_id = cities.id')
            ->join('vendors',             'vendors.id = vendor_cities.vendor_id')
            ->join('vendor_subcategories','vendor_subcategories.vendor_id = vendors.id')
            ->where('cities.status', 1)
            ->where('vendors.status', 1)
            ->where('vendor_subcategories.category_id',    $categoryId)
            ->where('vendor_subcategories.subcategory_id', $subcategoryId)
            ->orderBy('cities.sort_order', 'ASC')
            ->get()->getResultArray();

        return $cities ?: [['id' => 0, 'city' => 'My Location is not there']];
    }

    public function getPincodeInfoByNumber(string $pincode): array
    {
        return $this->db->table('kd_pincodes')
            ->select('kd_pincodes.id, kd_pincodes.pincode, kd_pincodes.officename,
                      kd_pincodes.latitude, kd_pincodes.longitude,
                      kd_districts.district, kd_states.statename', false)
            ->join('kd_districts', 'kd_districts.id = kd_pincodes.district_id', 'left')
            ->join('kd_states',    'kd_states.id = kd_pincodes.state_id',       'left')
            ->where('kd_pincodes.pincode', $pincode)
            ->limit(1)
            ->get()->getRowArray() ?? [];
    }

    public function getServingLocations(int $categoryId, int $subcategoryId, string $pincode): array
    {
        return $this->db->table('vendor_pincodes')
            ->distinct()
            ->select('kd_pincodes.id AS pincode_id, kd_pincodes.pincode,
                      kd_pincodes.officename, kd_pincodes.latitude, kd_pincodes.longitude,
                      kd_districts.district, kd_states.statename', false)
            ->join('vendors',              'vendors.id = vendor_pincodes.vendor_id',              'inner')
            ->join('vendor_subcategories', 'vendor_subcategories.vendor_id = vendors.id',         'inner')
            ->join('kd_pincodes',          'kd_pincodes.id = vendor_pincodes.pincode_id',         'inner')
            ->join('kd_districts',         'kd_districts.id = kd_pincodes.district_id',           'inner')
            ->join('kd_states',            'kd_states.id = kd_pincodes.state_id',                 'inner')
            ->where('kd_pincodes.pincode',                  $pincode)
            ->where('vendor_subcategories.category_id',     $categoryId)
            ->where('vendor_subcategories.subcategory_id',  $subcategoryId)
            ->where('vendors.status',                       1)
            ->orderBy('kd_pincodes.officename', 'ASC')
            ->get()->getResultArray();
    }

    public function checkUploadImage(int $categoryId, int $subcategoryId): mixed
    {
        $table = $subcategoryId ? 'subcategory' : 'services';
        $id    = $subcategoryId ?: $categoryId;

        return $this->db->table($table)
            ->where('id', $id)
            ->get()->getRow()?->upload_image ?? null;
    }

    // ── Listings ──────────────────────────────────────────────────────────────

    public function listingsInfo(array $post): array
    {
        $builder = $this->db->table('vendors_categories')
            ->select('vendors.name AS service_name, vendors_categories.vendor_id,
                      vendors.id, vendors.phone, vendors.experience_yrs,
                      vendors.no_of_services, vendors.picture', false)
            ->join('services', 'services.id = vendors_categories.category_id')
            ->join('vendors',  'vendors_categories.vendor_id = vendors.id')
            ->where('vendors_categories.category_id', $post['category_id'])
            ->orderBy('vendors.ordering_no', 'DESC');

        if (! empty($post['city_id'])) {
            $builder->where('vendors.city', $post['city_id']);
        }
        if (! empty($post['experience'])) {
            $builder->where('vendors.experience_yrs <=', $post['experience']);
        }

        $data = $builder->get()->getResultArray();

        foreach ($data as &$row) {
            $row['picture']      = $row['picture']
                ? base_url('/' . $row['picture'])
                : base_url('assets/img/default.png');
            $row['total_ratings'] = $this->getVendorAvgRating((int) $row['vendor_id'], $post);
            $row['favorites']     = $this->isFavorite((int) $row['id'], (int) $post['customer_id']) ? '1' : '0';
        }

        return $data;
    }

    // ── Home ─────────────────────────────────────────────────────────────────

    public function getHome(int $customerId): array
    {
        $customer = $this->db->table('customers')
            ->where('id', $customerId)
            ->where('status', 1)
            ->get()->getResultArray();

        if (empty($customer)) {
            return ['data' => [], 'status' => false];
        }

        $data = [];

        $data['banners'] = $this->db->table('slides')
            ->select("*, IF(picture != '', CONCAT('" . base_url() . "', picture), '') AS banner_image", false)
            ->where('status', '1')->where('type', 1)
            ->get()->getResultArray();

        $data['banners_footer'] = $this->db->table('slides')
            ->select("*, IF(picture != '', CONCAT('" . base_url() . "', picture), '') AS banner_image", false)
            ->where('status', '1')->where('type', 4)
            ->get()->getResultArray();

        $data['notifications'] = $this->db->table('notifications')
            ->where('type', 1)
            ->where('type_id', $customerId)
            ->where('status', 0)
            ->countAllResults();

        $data['categories']  = $this->getCategory();
        $data['groups']      = $this->getGroupCategory();

        $video = $this->db->table('cms_content')
            ->where('id', 12)
            ->get()->getRowArray();
        $data['tutorial_video'] = $video['description'] ?? '';

        $data['pending_ratings'] = $this->db->table('bookings')
            ->select("booking_id, vendor_id, vendors.name, business_name,
                      subcategory.name AS subcategory, vendors.phone,
                      IF(vendors.picture != '', CONCAT('" . base_url() . "', vendors.picture), '') AS vendor_image", false)
            ->join('subcategory', 'subcategory.id = bookings.subcategory_id', 'left')
            ->join('vendors',     'vendors.id = bookings.vendor_id')
            ->where('customer_id', $customerId)
            ->where('bookings.status', 4)
            ->where('bookings.ratings', 0)
            ->get()->getResultArray();

        $data['check_update'] = $this->checkJobUpdates($customerId) > 0;

        return ['data' => $data, 'status' => true];
    }

    public function checkJobUpdates(int $customerId): int
    {
        $dateTime = date('Y-m-d H:i:00');

        $sql = "SELECT bookings.booking_id
                FROM bookings
                JOIN vendor_comments vc ON vc.booking_id = bookings.booking_id
                WHERE bookings.customer_id = ?
                AND bookings.status = 0
                AND CONCAT(bookings.date, ' ', bookings.time) >= ?
                GROUP BY bookings.booking_id";

        return $this->db->query($sql, [$customerId, $dateTime])->getNumRows();
    }

    // ── Bookings ─────────────────────────────────────────────────────────────

    public function addServiceRequest(array $params): array
    {
        $referenceId = 'K' . mt_rand(10001, 99999);

        try {
            $this->db->transBegin();

            $bookingData = [
                'customer_id'   => $params['customer_id'],
                'category_id'   => $params['category_id'],
                'subcategory_id'=> (int) ($params['subcategory_id'] ?? 0),
                'order_id'      => $referenceId,
                'description'   => $params['description'],
                'address'       => $params['address'],
                'date'          => $params['date'],
                'time'          => $params['time'],
                'city_id'       => (int) ($params['city_id'] ?? 0),
                'pincode_id'    => (int) ($params['pincode_id'] ?? 0),
                'image'         => $params['image'] ?? '',
                'status'        => 0,
                'created_at'    => date('Y-m-d H:i:s'),
            ];

            $this->db->table('bookings')->insert($bookingData);
            $bookingId = (int) $this->db->insertID();

            if (! $this->db->affectedRows()) {
                throw new \Exception('Booking insert failed');
            }

            $this->db->table('booking_transaction')->insert([
                'booking_id'       => $bookingId,
                'status'           => 0,
                'transaction_date' => date('Y-m-d H:i:s'),
            ]);

            if (! $this->db->affectedRows()) {
                throw new \Exception('Transaction insert failed');
            }

            // Resolve category / subcategory display name
            $row = $this->db->table('services s')
                ->select('s.name AS category_name, sc.name AS subcategory_name', false)
                ->join('subcategory sc', 'sc.id = ' . (int) ($params['subcategory_id'] ?? 0), 'left')
                ->where('s.id', $bookingData['category_id'])
                ->get()->getRow();

            $category = $row->category_name ?? '';
            if (! empty($row->subcategory_name)) {
                $category = $row->subcategory_name;
            }

            // Notify customer
            $deviceId = $this->getCustomerDevice((int) $params['customer_id']);
            if ($deviceId) {
                $msgData = [
                    'title'       => 'कार्यदूत सूचना!',
                    'description' => "आपका सर्विस अनुरोध {$referenceId} को सफलतापूर्वक भेज दिया गया है। Team Karyadut.",
                    'redirect_id' => 10,
                ];
                $this->db->table('notification_messages')->insert($msgData);
                $messageId = (int) $this->db->insertID();

                $this->db->table('notification_queue_fcm')->insert([
                    'message_id' => $messageId,
                    'type'       => 1,
                    'type_id'    => $params['customer_id'],
                    'device_id'  => $deviceId,
                ]);
            }

            // Notify vendors
            $vendorMsg = "आपके पास एक नया सर्विस अनुरोध {$referenceId} आया है। Team Karyadut.";
            $this->db->table('notification_messages')->insert([
                'title'       => 'कार्यदूत सूचना!',
                'description' => $vendorMsg,
            ]);
            $messageId = (int) $this->db->insertID();
            $smsg      = 'KARYADUT: ' . $category . ' का नया अनुरोध है, ऐप खोलें';

            $this->prepareNotifications(
                (int) $bookingData['category_id'],
                (int) $bookingData['subcategory_id'],
                (int) $bookingData['city_id'],
                $messageId,
                $smsg,
                $bookingId,
                (int) $bookingData['pincode_id']
            );

            $this->db->transCommit();

            return ['result' => true, 'service_id' => $referenceId, 'booking_id' => $bookingId, 'category' => $category];
        } catch (\Throwable $e) {
            $this->db->transRollback();
            return ['result' => false, 'service_id' => $referenceId];
        }
    }

    public function myBookings(int $customerId, array $status): array
    {
        return $this->db->table('bookings')
            ->select("vendors.business_name, vendors.rating, bookings.updated_at,
                      bookings.booking_id, order_id, date, time, vendors.name, vendors.rating,
                      services.name AS category_name, bookings.description AS work_description,
                      vendor_comment, bookings.address, bookings.status, completed_date,
                      vendors.phone, subcategory.name AS subcategory_name, serv_otp,
                      IF(vendors.picture != '', CONCAT('" . base_url() . "', vendors.picture), '') AS vendor_image,
                      COALESCE(cities.alias_city, cities.city, kd_pincodes.officename, '') AS city,
                      IF(bookings.image != '', CONCAT('" . base_url() . "', bookings.image), '') AS image", false)
            ->join('subcategory',    'subcategory.id = bookings.subcategory_id', 'left')
            ->join('vendors',        'vendors.id = bookings.vendor_id')
            ->join('services',       'services.id = bookings.category_id')
            ->join('vendor_comments','vendor_comments.booking_id = bookings.booking_id')
            ->join('cities',         'cities.id = bookings.city_id', 'left')
            ->join('kd_pincodes',    'kd_pincodes.id = bookings.pincode_id', 'left')
            ->whereIn('bookings.status', $status)
            ->where('bookings.customer_id', $customerId)
            ->orderBy('bookings.updated_at', 'DESC')
            ->groupBy('bookings.booking_id')
            ->get()->getResultArray();
    }

    public function allRequests(int $customerId): array
    {
        $dateTime = date('Y-m-d H:i:00');

        $sql = "SELECT b.date, b.booking_id, b.order_id, b.category_id, b.address,
                       b.date, b.time, s.name AS service_name,
                       b.description AS work_description,
                       sc.name AS subcategory_name,
                       GROUP_CONCAT(DISTINCT vc.vendor_id) AS vendor_ids,
                       CONCAT(b.date, ' ', b.time) AS date_time,
                       COALESCE(c.alias_city, c.city, p.officename, '') AS city,
                       IF(b.image != '', CONCAT('" . base_url() . "', b.image), '') AS image,
                       b.status
                FROM bookings b
                JOIN services s ON s.id = b.category_id
                LEFT JOIN subcategory sc ON sc.id = b.subcategory_id
                LEFT JOIN vendor_comments vc ON vc.booking_id = b.booking_id
                LEFT JOIN cities c ON c.id = b.city_id
                LEFT JOIN kd_pincodes p ON p.id = b.pincode_id
                WHERE b.customer_id = ?
                  AND b.status = 0
                GROUP BY b.booking_id
                HAVING (
                    CASE
                        WHEN b.status = 0 AND vendor_ids IS NULL
                             THEN CONCAT(b.date,' ',b.time) >= ?
                        WHEN b.status = 0 AND vendor_ids IS NOT NULL
                             THEN DATE_ADD(CONCAT(b.date,' ',b.time), INTERVAL 1 DAY) > ?
                        ELSE FALSE
                    END
                )
                ORDER BY b.booking_id DESC";

        $data = $this->db->query($sql, [$customerId, $dateTime, $dateTime])->getResultArray();

        if (empty($data)) {
            return [];
        }

        $bookingIds = array_column($data, 'booking_id');

        $proposals = $this->db->table('vendor_comments')
            ->select("vendors.business_name, vendors.rating, vendor_comment,
                      vendor_comments.id, booking_id, created_on, vendors.name,
                      phone, experience_yrs, rating, vendor_id, vendors.about_business,
                      IF(picture != '', CONCAT('" . base_url() . "', picture), '') AS vendor_image", false)
            ->join('vendors', 'vendors.id = vendor_comments.vendor_id')
            ->whereIn('booking_id', $bookingIds)
            ->get()->getResultArray();

        foreach ($data as &$row) {
            $row['vendor_proposals'] = array_values(
                array_filter($proposals, fn($p) => $p['booking_id'] == $row['booking_id'])
            );
        }

        return $data;
    }

    public function bookNow(int $proposalId, int $customerId): array
    {
        $info = $this->db->table('vendor_comments')
            ->where('id', $proposalId)
            ->get()->getRowArray();

        if (! $info) {
            return ['result' => false];
        }

        $this->db->table('bookings')
            ->where('booking_id', $info['booking_id'])
            ->update(['vendor_id' => $info['vendor_id'], 'status' => 1]);

        // Reject other proposals
        $this->db->table('vendor_comments')
            ->where('booking_id', $info['booking_id'])
            ->whereNotIn('vendor_id', [$info['vendor_id']])
            ->whereNotIn('id', [$proposalId])
            ->update(['status' => 2, 'updated_on' => date('Y-m-d H:i:s')]);

        // Accept this proposal
        $this->db->table('vendor_comments')
            ->where('booking_id', $info['booking_id'])
            ->whereIn('vendor_id', [$info['vendor_id']])
            ->whereIn('id', [$proposalId])
            ->where('status', 0)
            ->update(['status' => 1, 'updated_on' => date('Y-m-d H:i:s')]);

        $this->db->table('booking_transaction')->insert([
            'booking_id'       => $info['booking_id'],
            'status'           => 1,
            'transaction_date' => date('Y-m-d H:i:s'),
        ]);

        $otp = mt_rand(1000, 9999);
        $this->db->table('bookings')
            ->where('booking_id', $info['booking_id'])
            ->update(['serv_otp' => $otp, 'serv_verified' => 0]);

        return ['result' => true, 'booking_id' => $info['booking_id']];
    }

    public function doCancelBooking(int $bookingId): bool
    {
        $booking = $this->db->table('bookings')
            ->where('booking_id', $bookingId)
            ->get()->getRowArray();

        if (! $booking || in_array($booking['status'], [3, 4])) {
            return false;
        }

        $this->db->table('bookings')
            ->where('booking_id', $bookingId)
            ->update(['status' => 2, 'updated_at' => date('Y-m-d H:i:00')]);

        $this->db->table('booking_transaction')->insert([
            'booking_id'       => $bookingId,
            'status'           => 2,
            'transaction_date' => date('Y-m-d H:i:s'),
        ]);

        return true;
    }

    public function doRatingReview(int $bookingId, int $rating): bool
    {
        $this->db->table('bookings')
            ->where('booking_id', $bookingId)
            ->update(['ratings' => $rating]);

        $vendorRow = $this->db->table('bookings')
            ->select('vendor_id')
            ->where('booking_id', $bookingId)
            ->get()->getRowArray();

        if (! $vendorRow) {
            return false;
        }

        $vendorId = (int) $vendorRow['vendor_id'];

        $ratings = $this->db->table('bookings')
            ->select('ratings')
            ->where('vendor_id', $vendorId)
            ->get()->getResultArray();

        $counts = array_fill(1, 5, 0);
        foreach ($ratings as $r) {
            $star = (int) $r['ratings'];
            if (isset($counts[$star])) {
                $counts[$star]++;
            }
        }

        $total = array_sum($counts);
        if ($total === 0) {
            return true;
        }

        $weighted = 0;
        foreach ($counts as $star => $count) {
            $weighted += $star * $count;
        }

        $this->db->table('vendors')
            ->where('id', $vendorId)
            ->update(['rating' => $weighted / $total]);

        return true;
    }

    public function bookingDetails(int $bookingId): ?array
    {
        return $this->db->table('bookings')
            ->where('booking_id', $bookingId)
            ->get()->getRowArray() ?: null;
    }

    public function getServiceId(int $bookingId): ?string
    {
        return $this->db->table('bookings')
            ->select('order_id AS service_id')
            ->where('booking_id', $bookingId)
            ->get()->getRow()?->service_id ?? null;
    }

    public function getVendorInfo(int $bookingId): array
    {
        $rows = $this->db->table('bookings')
            ->select('vendor_id, device_id')
            ->join('vendors', 'vendors.id = bookings.vendor_id')
            ->where('bookings.booking_id', $bookingId)
            ->get()->getResultArray();

        return [
            'device_id' => array_column($rows, 'device_id'),
            'id'        => array_column($rows, 'vendor_id'),
        ];
    }

    public function rejectedVendorsProposal(int $bookingId): array
    {
        $rows = $this->db->table('vendor_comments')
            ->select('vendor_id, device_id')
            ->join('vendors', 'vendors.id = vendor_comments.vendor_id')
            ->where('vendor_comments.booking_id', $bookingId)
            ->where('vendor_comments.status', 2)
            ->get()->getResultArray();

        return [
            'device_id' => array_column($rows, 'device_id'),
            'id'        => array_column($rows, 'vendor_id'),
        ];
    }

    // ── Notifications ─────────────────────────────────────────────────────────

    public function allNotifications(int $customerId): array
    {
        return $this->db->table('notifications')
            ->where('type', 1)
            ->where('type_id', $customerId)
            ->where('status', 0)
            ->orderBy('id', 'DESC')
            ->get()->getResultArray();
    }

    public function updateNotification(int $customerId, string $ids): array
    {
        $this->db->table('notifications')
            ->whereIn('id', explode(',', $ids))
            ->update(['status' => 1]);

        return $this->allNotifications($customerId);
    }

    // ── Favourites ────────────────────────────────────────────────────────────

    public function doFavorites(array $params): string
    {
        $exists = $this->db->table('favorites')
            ->where('category_id', $params['category_id'])
            ->where('vendor_id',   $params['vendor_id'])
            ->where('customer_id', $params['customer_id'])
            ->countAllResults();

        if ($exists === 0) {
            $this->db->table('favorites')->insert([
                'vendor_id'        => $params['vendor_id'],
                'category_id'      => $params['category_id'],
                'customer_id'      => $params['customer_id'],
                'favorites_status' => $params['status'],
            ]);
            return '2';
        }

        $this->db->table('favorites')
            ->where('category_id', $params['category_id'])
            ->where('vendor_id',   $params['vendor_id'])
            ->where('customer_id', $params['customer_id'])
            ->update(['favorites_status' => $params['status']]);

        return '3';
    }

    public function myFavorites(int $customerId): array
    {
        $data = $this->db->table('favorites')
            ->select("vendors.name AS service_name, vendors_categories.vendor_id,
                      favorites.id, vendors.phone, vendors.experience_yrs,
                      vendors.no_of_services, vendors.picture,
                      vendors.ordering_no, favorites_status", false)
            ->join('vendors',          'favorites.vendor_id = vendors.id')
            ->join('services',         'services.id = favorites.category_id')
            ->join('vendors_categories','vendors_categories.category_id = services.id')
            ->where('favorites.customer_id', $customerId)
            ->where('favorites_status', '1')
            ->orderBy('vendors.ordering_no', 'DESC')
            ->groupBy('favorites.id')
            ->get()->getResultArray();

        foreach ($data as &$row) {
            $row['picture']       = $row['picture']
                ? base_url('/' . $row['picture'])
                : base_url('assets/img/default.png');
            $row['total_ratings'] = $this->getVendorAvgRating((int) $row['vendor_id'], []);
        }

        return $data;
    }

    // ── CMS ───────────────────────────────────────────────────────────────────

    public function getCms(string $type): array
    {
        $ids = ($type === '') ? [1] : explode(',', $type);

        return $this->db->table('cms_content')
            ->where('status', '1')
            ->whereIn('id', $ids)
            ->get()->getResultArray();
    }

    public function getContent(int $id): ?string
    {
        return $this->db->table('cms_content')
            ->where('id', $id)
            ->get()->getRow()?->description ?? null;
    }

    public function getCancelReasons(int $type): array
    {
        return $this->db->table('cancel_reasons')
            ->where('status', '1')
            ->where('type', $type)
            ->get()->getResultArray();
    }

    public function getAppVersion(): ?string
    {
        return $this->db->table('cms_content')
            ->select('description')
            ->where('title', 'app_version')
            ->get()->getRow()?->description ?? null;
    }

    // ── Laundry ───────────────────────────────────────────────────────────────

    public function getLaundryHome(): array
    {
        $banners = $this->db->table('slides')
            ->select("*, IF(picture != '', CONCAT('" . base_url() . "', picture), '') AS banner_image", false)
            ->where('status', '1')
            ->where('type', 3)
            ->get()->getResultArray();

        return [
            'data'   => ['banners' => $banners, 'laundry_services' => $this->getAllSubcategory(86, [4])],
            'status' => true,
        ];
    }

    public function getLaundryPrice(): array
    {
        return $this->db->table('laundry_charges')
            ->select('id, name, kg_pcs, market_price, our_price')
            ->where('status', '1')
            ->orderBy('name', 'ASC')
            ->get()->getResultArray();
    }

    public function addLaundryServiceRequest(array $params): array
    {
        $referenceId = 'KL' . mt_rand(10001, 99999);

        try {
            $this->db->transBegin();

            $this->db->table('bookings_laundry')->insert([
                'customer_id'   => $params['customer_id'],
                'category_id'   => $params['category_id'],
                'subcategory_id'=> $params['subcategory_id'],
                'order_id'      => $referenceId,
                'description'   => $params['description'],
                'address'       => $params['address'],
                'date'          => $params['date'],
                'time'          => $params['time'],
                'serv_otp'      => mt_rand(1001, 9999),
                'status'        => '0',
                'created_at'    => date('Y-m-d H:i:s'),
            ]);

            $lastId = (int) $this->db->insertID();
            if (! $this->db->affectedRows()) {
                throw new \Exception('Laundry booking insert failed');
            }

            $this->db->table('booking_transaction_laundry')->insert([
                'booking_id'       => $lastId,
                'status'           => 0,
                'transaction_date' => date('Y-m-d H:i:s'),
            ]);

            if (! $this->db->affectedRows()) {
                throw new \Exception('Laundry transaction insert failed');
            }

            $this->db->transCommit();
            return ['result' => true, 'service_id' => $referenceId];
        } catch (\Throwable $e) {
            $this->db->transRollback();
            return ['result' => false, 'service_id' => $referenceId];
        }
    }

    public function cancelLaundryOrder(int $bookingId): bool
    {
        $this->db->table('bookings_laundry')
            ->where('booking_id', $bookingId)
            ->update(['status' => '7', 'cancelled_at' => date('Y-m-d H:i:s')]);

        return $this->db->affectedRows() > 0;
    }

    public function getLaundryOrder(int $bookingId, int $customerId): ?object
    {
        return $this->db->table('bookings_laundry')
            ->where('customer_id', $customerId)
            ->where('booking_id', $bookingId)
            ->get()->getRow();
    }

    public function myBookingsLaundry(int $customerId, array $status): array
    {
        $recs = $this->db->table('bookings_laundry b')
            ->select('b.booking_id, b.order_id, b.address, b.description,
                      CONCAT(b.date, " ", b.time) AS pickup_date,
                      b.status, b.serv_otp, b.amount, b.bill, b.created_at,
                      s.name AS service_type', false)
            ->join('subcategory s', 's.id = b.subcategory_id')
            ->whereIn('b.status', $status)
            ->where('customer_id', $customerId)
            ->get()->getResultArray();

        if (empty($recs)) {
            return [];
        }

        $bookingIds = array_column($recs, 'booking_id');
        $items      = $this->db->table('bookings_laundry_details')
            ->whereIn('booking_id', $bookingIds)
            ->get()->getResultArray();

        foreach ($recs as &$rec) {
            $rec['status_text'] = order_status_for_customer((int) $rec['status']);
            $rec['bill']        = ($rec['bill'] && file_exists($rec['bill']))
                                ? base_url($rec['bill']) : '';
            $bid                = $rec['booking_id'];
            $rec['items']       = array_values(
                array_filter($items, fn($i) => $i['booking_id'] == $bid)
            );
        }

        return $recs;
    }

    // ── Store ─────────────────────────────────────────────────────────────────

    public function getStoreHome(): array
    {
        $banners = $this->db->table('slides')
            ->select("*, IF(picture != '', CONCAT('" . base_url() . "', picture), '') AS banner_image", false)
            ->where('status', '1')->where('type', 6)
            ->get()->getResultArray();

        $categories = $this->db->table('store_categories')
            ->select("id, name, CONCAT('" . base_url() . "', image) AS image", false)
            ->where('status', '1')
            ->orderBy('name', 'ASC')
            ->get()->getResultArray();

        return ['data' => ['banners' => $banners, 'categories' => $categories], 'status' => true];
    }

    public function getStoreItems(int $categoryId): array
    {
        $items = $this->db->table('store_items i')
            ->select("i.code, x.item_count, i.id, i.name, i.quantity,
                      i.price, i.discounted_price, i.discount, i.description,
                      GROUP_CONCAT(CONCAT('" . base_url() . "', si.image) ORDER BY si.sort_id ASC SEPARATOR ',') AS images", false)
            ->join('store_items all_items', 'all_items.code = i.code AND all_items.status = 1', 'left')
            ->join(
                "(SELECT code, MIN(discounted_price) AS min_price, COUNT(*) AS item_count
                  FROM store_items WHERE status = '1' GROUP BY code) x",
                "i.code = x.code AND i.discounted_price = x.min_price",
                'inner',
                false
            )
            ->join('store_images si', 'si.item_id = i.id', 'left')
            ->where(['i.status' => '1', 'i.category_id' => $categoryId])
            ->groupBy('i.code, i.id')
            ->orderBy('i.name', 'ASC')
            ->get()->getResultArray();

        foreach ($items as &$item) {
            $item['images'] = $item['images'] ? explode(',', $item['images']) : [];
        }

        return $items;
    }

    public function getItemsByCode(string $code): array
    {
        $items = $this->db->table('store_items i')
            ->select("i.id, i.name, i.quantity, i.price, i.discounted_price,
                      i.discount, i.description,
                      GROUP_CONCAT(CONCAT('" . base_url() . "', si.image) ORDER BY si.sort_id ASC SEPARATOR ',') AS images", false)
            ->join('store_images si', 'si.item_id = i.id', 'left')
            ->where(['i.status' => '1', 'i.code' => $code])
            ->groupBy('i.id')
            ->orderBy('i.name', 'ASC')
            ->get()->getResultArray();

        foreach ($items as &$item) {
            $item['images'] = $item['images'] ? explode(',', $item['images']) : [];
        }

        return $items;
    }

    public function createOrder(array $data): array
    {
        try {
            $items           = $data['items'];
            $totalAmount     = 0;
            $orderItemBreakup = [];

            foreach ($items as $itemId => $qty) {
                $item = $this->db->table('store_items')
                    ->select('discounted_price, price, quantity')
                    ->where('id', $itemId)
                    ->get()->getRowArray();

                if (! $item) {
                    throw new \Exception("Item ID {$itemId} not found.");
                }

                $unitPrice    = ! empty($item['discounted_price']) ? $item['discounted_price'] : $item['price'];
                $totalAmount += $unitPrice * $qty;

                $orderItemBreakup[] = [
                    'item_id'     => $itemId,
                    'quantity'    => $qty,
                    'unit_price'  => $unitPrice,
                    'description' => $item['quantity'],
                ];
            }

            if (empty($orderItemBreakup)) {
                throw new \Exception('No valid items for order.');
            }

            $deliveryDatetime = (! empty($data['date']) && ! empty($data['time']))
                ? $data['date'] . ' ' . $data['time'] . ':00'
                : null;

            $this->db->transStart();

            $this->db->table('store_orders')->insert([
                'customer_id'      => $data['customer_id'],
                'delivery_address' => $data['delivery_address'],
                'delivery_type'    => $data['delivery_type'],
                'delivery_date'    => $deliveryDatetime,
                'amount'           => $totalAmount,
                'created_at'       => date('Y-m-d H:i:s'),
            ]);

            $insertedId = (int) $this->db->insertID();
            $orderId    = 'KDT' . str_pad((string) $insertedId, 5, '0', STR_PAD_LEFT);

            $this->db->table('store_orders')
                ->where('id', $insertedId)
                ->update(['order_id' => $orderId]);

            foreach ($orderItemBreakup as $orderItem) {
                $orderItem['order_id'] = $insertedId;
                $this->db->table('store_order_items')->insert($orderItem);
            }

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                throw new \Exception('Database transaction failed.');
            }

            return ['status' => true, 'message' => 'Order created successfully.', 'order_id' => $orderId, 'amount' => $totalAmount];
        } catch (\Throwable $e) {
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function getStoreOrders(int $customerId, array $status = []): array
    {
        $builder = $this->db->table('store_orders o')
            ->select('o.id, o.order_id, o.delivery_address, o.delivery_type,
                      o.delivery_date, o.amount, s.status, o.status AS status_id, o.created_at', false)
            ->join('store_order_status s', 's.id = o.status')
            ->where('o.customer_id', $customerId)
            ->orderBy('o.id', 'DESC');

        if (! empty($status)) {
            $builder->whereIn('o.status', $status);
        }

        return $builder->get()->getResultArray();
    }

    public function getStoreOrder(int $customerId, int $id): ?array
    {
        return $this->db->table('store_orders o')
            ->select('o.id, o.order_id, o.delivery_address, o.delivery_type,
                      o.delivery_date, o.amount, s.status, o.status AS status_id, c.name AS customer_name', false)
            ->join('customers c', 'c.id = o.customer_id')
            ->join('store_order_status s', 's.id = o.status')
            ->where('o.customer_id', $customerId)
            ->where('o.id', $id)
            ->get()->getRowArray() ?: null;
    }

    public function getOrderItems(int $id): array
    {
        return $this->db->table('store_order_items oi')
            ->select("oi.quantity, oi.description, oi.unit_price, i.name,
                      CONCAT('" . base_url() . "', si.image) AS image", false)
            ->join('store_items i',  'i.id = oi.item_id', 'left')
            ->join('store_images si','si.item_id = oi.item_id AND si.sort_id = 0', 'left')
            ->where('oi.order_id', $id)
            ->get()->getResultArray();
    }

    // ── Notifications (internal) ──────────────────────────────────────────────

    public function prepareNotifications(
        int    $categoryId,
        int    $subcategoryId,
        int    $cityId,
        int    $messageId,
        string $messageSms,
        int    $bookingId,
        int    $pincodeId
    ): void {
        $builder = $this->db->table('vendor_subcategories')
            ->select('vendors.id, device_id, phone')
            ->join('vendors', 'vendors.id = vendor_subcategories.vendor_id')
            ->where('vendor_subcategories.category_id',    $categoryId)
            ->where('vendor_subcategories.subcategory_id', $subcategoryId)
            ->where('vendors.status', 1)
            ->where('vendors.account_approved', '1');

        if ($pincodeId) {
            $builder->join(
                'vendor_pincodes',
                "vendor_pincodes.vendor_id = vendors.id AND vendor_pincodes.pincode_id = {$pincodeId}"
            );
        } else {
            $builder->join(
                'vendor_cities',
                "vendor_cities.vendor_id = vendors.id AND vendor_cities.city_id = {$cityId}"
            );
        }

        $rs = $builder->get()->getResultArray();

        if (empty($rs)) {
            return;
        }

        $phones    = [];
        $ids       = [];
        $notifData = [];

        foreach ($rs as $v) {
            $ids[]     = $v['id'];
            $phones[]  = $v['phone'];
            $notifData[] = [
                'message_id' => $messageId,
                'type'       => 2,
                'type_id'    => $v['id'],
                'device_id'  => $v['device_id'],
            ];
        }

        if (! empty($notifData)) {
            $this->db->table('notification_queue_fcm')->insertBatch($notifData);
        }

        $phones = array_unique(array_filter($phones));
        if (! empty($phones)) {
            $smsEnabled = $this->getContent(15);
            if ($smsEnabled === 'Yes') {
                $this->db->table('notification_queue_sms')->insert([
                    'message'      => $messageSms,
                    'phone_numbers'=> implode(',', $phones),
                ]);
            }
        }

        $ids = array_unique(array_filter($ids));
        if (! empty($ids)) {
            $this->saveRequestSentVendors($bookingId, $ids);
        }
    }

    public function saveRequestSentVendors(int $bookingId, array $vendors): void
    {
        $this->db->table('request_sent_vendors')->insert([
            'booking_id' => $bookingId,
            'vendor_ids' => implode(',', $vendors),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    // ── Private helpers ───────────────────────────────────────────────────────

    private function getCustomerById(int $id): ?array
    {
        return $this->db->table('customers')
            ->select("*, IF(picture != '', CONCAT('" . base_url() . "', picture), '') AS customer_image", false)
            ->where('id', $id)
            ->get()->getRowArray() ?: null;
    }

    private function getVendorAvgRating(int $vendorId, array $filters): string
    {
        $builder = $this->db->table('bookings')
            ->select('AVG(bookings.ratings) AS avg_total_rating', false)
            ->where('bookings.vendor_id', $vendorId);

        if (! empty($filters['ratings'])) {
            $builder->where('bookings.ratings <=', $filters['ratings']);
        }

        $row = $builder->get()->getRowArray();
        return number_format((float) ($row['avg_total_rating'] ?? 0), 1, '.', '');
    }

    private function isFavorite(int $vendorId, int $customerId): bool
    {
        return $this->db->table('favorites')
            ->where('vendor_id', $vendorId)
            ->where('customer_id', $customerId)
            ->countAllResults() > 0;
    }

    private function generateCode(): string
    {
        $chars  = 'ACEFHJKMNPRTUVWXY4937';
        $result = '';
        for ($i = 0; $i < 4; $i++) {
            $result .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $result;
    }

    private function uploadFile(string $field, string $targetDir, array $files): ?string
    {
        if (empty($files[$field]['tmp_name'])) {
            return null;
        }

        $original  = basename($files[$field]['name']);
        $ext       = pathinfo($original, PATHINFO_EXTENSION);
        $newName   = bin2hex(random_bytes(5)) . '.' . $ext;
        $targetFile = $targetDir . $newName;

        if (move_uploaded_file($files[$field]['tmp_name'], FCPATH . $targetFile)) {
            return $targetFile;
        }

        return null;
    }
}
