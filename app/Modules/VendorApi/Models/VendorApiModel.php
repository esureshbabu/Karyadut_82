<?php

declare(strict_types=1);

namespace App\Modules\VendorApi\Models;

use CodeIgniter\Database\BaseConnection;

class VendorApiModel
{
    private BaseConnection $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    // ── Auth ──────────────────────────────────────────────────────────────────

    public function checkLogin(string $phone, string $otp): ?array
    {
        $row = $this->db->table('vendors')
            ->where('phone', $phone)
            ->where('otp', $otp)
            ->get()->getRow();

        if (! $row) return null;

        $this->db->table('vendors')
            ->where('id', $row->id)
            ->update(['verified' => 1, 'is_active' => 1]);

        return $this->getVendorById((int) $row->id);
    }

    public function login(array $post): array|string|false
    {
        $phone    = $post['phone'];
        $deviceId = $post['device_id'] ?? '';
        $type     = (int) ($post['type'] ?? 0);
        $otp      = ($phone === '9171590928') ? 1234 : mt_rand(1000, 9999);

        $existing = $this->db->table('vendors')
            ->where('phone', $phone)
            ->get()->getRowArray();

        if ($existing) {
            $this->db->table('vendors')->where('id', $existing['id'])->update([
                'device_id'  => $deviceId,
                'otp'        => $otp,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            if ($existing['status'] != 0) {
                send_sms_otp($phone, $otp);
            }
            return $this->getVendorById((int) $existing['id']);
        }

        if ($type !== 1) return false;

        if (! empty($post['refered_by_code'])) {
            $ref = $this->db->table('vendors')
                ->select('id')->where('referral_code', $post['refered_by_code'])
                ->get()->getRow();
            if (! $ref) return 'invalid_code';
        }

        $referralCode = 'KA' . $this->generateCode();

        $this->db->table('vendors')->insert([
            'name'            => $post['name'] ?? '',
            'phone'           => $phone,
            'device_id'       => $deviceId,
            'otp'             => $otp,
            'verified'        => 0,
            'status'          => 1,
            'referral_code'   => strtoupper($referralCode),
            'created_at'      => date('Y-m-d H:i:s'),
            'terms_condition' => (int) ($post['terms_condition'] ?? 0),
            'refered_by_code' => $post['refered_by_code'] ?? '',
        ]);

        $vendorId = (int) $this->db->insertID();
        $this->syncVendorCategories($vendorId, $post['category_id'] ?? '');
        $this->syncVendorSubcategories($vendorId, $post['category_id'] ?? '', $post['subcategory_id'] ?? '');
        send_sms_otp($phone, $otp);

        return $this->getVendorById($vendorId);
    }

    public function resendOtp(string $phone): int|false
    {
        $otp = mt_rand(1000, 9999);
        $this->db->table('vendors')->where('phone', $phone)->update(['otp' => $otp]);
        if ($this->db->affectedRows() < 1) return false;
        send_sms_otp($phone, $otp);
        return $otp;
    }

    // ── Profile ───────────────────────────────────────────────────────────────

    public function updateInfo(int $id, array $post, array $uploads = []): array
    {
        $builder = $this->db->table('vendors');

        $fields = ['name', 'business_name', 'experience_yrs', 'adhar_no', 'category_id', 'subcategory_id'];
        foreach ($fields as $f) {
            if (isset($post[$f])) $builder->set($f, $post[$f]);
        }
        if (isset($post['about_us'])) $builder->set('about_business', $post['about_us']);
        foreach ($uploads as $col => $path) {
            if ($path !== '') $builder->set($col, $path);
        }
        $builder->where('id', $id)->update();

        if (! empty($post['address'])) {
            $this->syncVendorCities($id, explode(',', $post['address']));
        }
        if (! empty($post['category_id'])) {
            $this->syncVendorCategories($id, $post['category_id']);
            $this->syncVendorSubcategories($id, $post['category_id'], $post['subcategory_id'] ?? '');
        }

        return $this->getVendorFullProfile($id);
    }

    public function updateDocs(array $docs, int $id): bool
    {
        $builder = $this->db->table('vendors');
        foreach ($docs as $k => $v) $builder->set($k, $v);
        $builder->where('id', $id)->update();
        return $this->db->affectedRows() > 0;
    }

    public function getVendor(string $phone): ?array
    {
        return $this->db->table('vendors')->where('phone', $phone)->get()->getRowArray() ?: null;
    }

    public function isVendorActive(int $id): bool
    {
        $row = $this->db->table('vendors')->select('is_using')->where('id', $id)->get()->getRowArray();
        $new = isset($row['is_using']) && $row['is_using'] == 1 ? 0 : 1;
        $this->db->table('vendors')->where('id', $id)->update(['is_using' => $new]);
        return true;
    }

    public function logoff(int $id): bool
    {
        $this->db->table('vendors')->where('id', $id)->update(['device_id' => '']);
        return $this->db->affectedRows() > 0;
    }

    public function refreshNotificationCount(int $id): bool
    {
        $this->db->table('notifications')->where('type_id', $id)->where('type', 2)->update(['status' => 1]);
        return true;
    }

    // ── Home ──────────────────────────────────────────────────────────────────

    public function homePage(int $id): array
    {
        $vendor = $this->db->table('vendors')
            ->select("*, picture AS vendor_image,
                IF(adhar_front_image != '', CONCAT('" . base_url() . "', adhar_front_image), '') AS adhar_front_image,
                IF(adhar_back_image  != '', CONCAT('" . base_url() . "', adhar_back_image),  '') AS adhar_back_image,
                IF(other_document    != '', CONCAT('" . base_url() . "', other_document),    '') AS other_document", false)
            ->where('id', $id)->get()->getRowArray();

        if (! $vendor || (int) $vendor['status'] === 0) return [];

        $vendor['vendor_image'] = $vendor['vendor_image'] !== '' ? base_url($vendor['vendor_image']) : '';

        $slider = $this->db->table('slides')
            ->select("*, IF(picture != '', CONCAT('" . base_url() . "', picture), '') AS slider_image", false)
            ->where('type', 2)->get()->getResultArray();

        $sliderFooter = $this->db->table('slides')
            ->select("*, IF(picture != '', CONCAT('" . base_url() . "', picture), '') AS slider_image", false)
            ->where('type', 5)->get()->getResultArray();

        $notifCount = $this->db->table('notifications')
            ->where('type', 2)->where('type_id', $id)->where('status', 0)->countAllResults();

        $vendor['category_info'] = $this->getFormattedCategoryInfo($id);
        $vendor['city']          = array_column($this->getCities($id), 'city_id');
        $video = $this->db->table('cms_content')->where('id', 13)->get()->getRowArray();

        return [
            'customer_info'        => $vendor,
            'silder'               => $slider,
            'silder_footer'        => $sliderFooter,
            'notifications'        => $notifCount,
            'tutorial_video'       => $video['description'] ?? '',
            'new_requests'         => $this->newRequestsCount($id),
            'total_requests'       => $this->newRequestsCount($id),
            'sent_proposals'       => $this->sentProposalsCount($id),
            'sent_proposals_total' => $this->sentProposalsCount($id, true),
            'completed_requests'   => $this->db->table('bookings')
                                        ->where(['vendor_id' => $id, 'status' => 4])->countAllResults(),
            'city_list'            => $this->db->table('cities')->select('id, city')
                                        ->where('status', '1')->orderBy('sort_order', 'ASC')
                                        ->get()->getResultArray(),
            'admin_phone'          => $this->getSettingContent('vendor_phone'),
            'free_limit'           => $this->getSettingContent('vendor_quotation_send_limit_without_document'),
        ];
    }

    // ── Requests / proposals ──────────────────────────────────────────────────

    public function newRequests(int $vendorId): array
    {
        $vendorInfo = $this->db->table('vendors')
            ->where('id', $vendorId)->where('account_approved', '1')
            ->get()->getRowArray();
        if (! $vendorInfo) return [];

        $subs = $this->db->table('vendor_subcategories')
            ->where('vendor_id', $vendorId)->get()->getResultArray();
        if (empty($subs)) return [];

        $cats       = array_unique(array_column($subs, 'category_id'));
        $subCats    = array_unique(array_merge(array_column($subs, 'subcategory_id'), [0]));
        $propIds    = array_column(
            $this->db->table('vendor_comments')->select('booking_id')
                ->where('vendor_id', $vendorId)->get()->getResultArray(),
            'booking_id'
        );

        $builder = $this->db->table('bookings')
            ->select("bookings.booking_id, order_id, category_id, bookings.address, date, time,
                      customers.name AS customer_name, services.name AS service_name,
                      bookings.description AS work_description,
                      subcategory.name AS subcategory_name, bookings.subcategory_id,
                      COALESCE(cities.city, kd_pincodes.officename, '') AS city,
                      IF(bookings.image != '', CONCAT('" . base_url() . "', bookings.image), '') AS image", false)
            ->join('customers',   'customers.id = bookings.customer_id')
            ->join('services',    'services.id = bookings.category_id')
            ->join('subcategory', 'subcategory.id = bookings.subcategory_id', 'left')
            ->join('cities',      'cities.id = bookings.city_id',             'left')
            ->join('kd_pincodes', 'kd_pincodes.id = bookings.pincode_id',     'left')
            ->where("CONCAT(bookings.date, ' ', bookings.time) >=", date('Y-m-d H:i:00'))
            ->where('bookings.vendor_id', 0)
            ->whereIn('category_id', $cats)
            ->whereIn('subcategory_id', $subCats)
            ->where('bookings.status', 0)
            ->where('bookings.created_at >=', $vendorInfo['created_at'])
            ->orderBy('bookings.booking_id', 'DESC');

        if (! empty($propIds)) $builder->whereNotIn('booking_id', $propIds);

        $data = $builder->get()->getResultArray();

        if (! empty($data)) {
            $freeLimit = (int) ($this->getSettingContent('vendor_quotation_send_limit_without_document') ?? 0);
            $jobsDone  = $this->getVendorJobsCount($vendorId);
            $canSend   = $vendorInfo['is_approved'] ? 1 : ($jobsDone < $freeLimit ? 1 : 0);
            $limit     = $vendorInfo['is_approved'] ? 999 : $freeLimit;
            $done      = $vendorInfo['is_approved'] ? 999 : $jobsDone;

            foreach ($data as &$row) {
                $row['can_send_proposal'] = $canSend;
                $row['jobs_limit']        = $limit;
                $row['jobs_done']         = $done;
            }
            unset($row);
        }

        return $data;
    }

    public function sentProposals(int $vendorId): array
    {
        $catIds = array_column(
            $this->db->table('vendors_categories')->where('vendor_id', $vendorId)->get()->getResultArray(),
            'category_id'
        );
        if (empty($catIds)) return [];

        $proposals = $this->db->table('vendor_comments')
            ->where('vendor_id', $vendorId)->get()->getResultArray();
        $propIds = array_column($proposals, 'booking_id');
        if (empty($propIds)) return [];

        $now  = date('Y-m-d H:i:s');
        $data = $this->db->table('bookings')
            ->select("bookings.status, bookings.booking_id, order_id, category_id,
                      bookings.address, date, time, customers.name AS customer_name,
                      customers.phone AS customer_phone, services.name AS service_name,
                      bookings.description AS work_description,
                      subcategory.name AS subcategory_name,
                      COALESCE(cities.city, kd_pincodes.officename, '') AS city,
                      IF(bookings.image != '', CONCAT('" . base_url() . "', bookings.image), '') AS image", false)
            ->join('customers',   'customers.id = bookings.customer_id')
            ->join('services',    'services.id = bookings.category_id')
            ->join('subcategory', 'subcategory.id = bookings.subcategory_id', 'left')
            ->join('cities',      'cities.id = bookings.city_id',             'left')
            ->join('kd_pincodes', 'kd_pincodes.id = bookings.pincode_id',     'left')
            ->whereIn('category_id', $catIds)
            ->where('bookings.status', 0)
            ->where("DATE_ADD(CONCAT(bookings.date, ' ', bookings.time), INTERVAL 1 DAY) >", $now)
            ->whereIn('bookings.booking_id', $propIds)
            ->orderBy('bookings.booking_id', 'DESC')
            ->get()->getResultArray();

        $commentMap = array_column($proposals, 'vendor_comment', 'booking_id');
        foreach ($data as &$row) {
            $row['vendor_comment'] = $commentMap[$row['booking_id']] ?? '';
        }
        unset($row);

        return $data;
    }

    public function ongoingBookings(int $vendorId, array $status): array
    {
        return $this->db->table('bookings')
            ->select("vendors.business_name, bookings.updated_at,
                      subcategory.name AS subcategory_name,
                      customers.name AS customer_name, bookings.booking_id, order_id,
                      date, time, vendors.name, vendors.rating,
                      services.name AS category_name,
                      bookings.description AS work_description, vendor_comment,
                      bookings.address, bookings.status, completed_date, customers.phone,
                      IF(customers.picture != '', CONCAT('" . base_url() . "', customers.picture), '') AS customer_image,
                      COALESCE(cities.city, kd_pincodes.officename, '') AS city,
                      IF(bookings.image != '', CONCAT('" . base_url() . "', bookings.image), '') AS image", false)
            ->join('vendors',        'vendors.id = bookings.vendor_id')
            ->join('services',       'services.id = bookings.category_id')
            ->join('vendor_comments','vendor_comments.booking_id = bookings.booking_id')
            ->join('customers',      'customers.id = bookings.customer_id')
            ->join('subcategory',    'subcategory.id = bookings.subcategory_id', 'left')
            ->join('cities',         'cities.id = bookings.city_id',             'left')
            ->join('kd_pincodes',    'kd_pincodes.id = bookings.pincode_id',     'left')
            ->whereIn('bookings.status', $status)
            ->where('bookings.vendor_id', $vendorId)
            ->orderBy('bookings.updated_at', 'DESC')
            ->groupBy('booking_id')
            ->get()->getResultArray();
    }

    public function sendProposal(array $params, int $vendorId): bool
    {
        $exists = $this->db->table('bookings')
            ->where('booking_id', $params['booking_id'])
            ->where('status', 0)->get()->getRow();
        if (! $exists) return false;

        $this->db->table('vendor_comments')->insert([
            'created_on'     => date('Y-m-d H:i:s'),
            'vendor_comment' => $params['proposal'],
            'vendor_id'      => $vendorId,
            'booking_id'     => $params['booking_id'],
        ]);
        return true;
    }

    public function cancelBooking(int $bookingId): bool
    {
        $booking = $this->db->table('bookings')
            ->where('booking_id', $bookingId)->get()->getRowArray();
        if (! $booking || (int) $booking['status'] === 2) return false;

        $this->db->table('booking_transaction')->insert([
            'booking_id'       => $bookingId,
            'status'           => 3,
            'transaction_date' => date('Y-m-d H:i:s'),
        ]);
        $this->db->table('bookings')->where('booking_id', $bookingId)
            ->update(['status' => 3, 'updated_at' => date('Y-m-d H:i:00')]);
        return true;
    }

    public function acceptRejectBooking(array $params): bool
    {
        $update = ($params['type'] == '1')
            ? ['booking_type' => 1]
            : ['status' => 6];

        $this->db->table('bookings')->where('order_id', $params['order_id'])->update($update);
        return $this->db->affectedRows() > 0;
    }

    public function doEndBooking(array $params): array|string|bool
    {
        if ($params['type'] == '0') {
            return ['booking_id' => $params['order_id'], 'serv_otp' => mt_rand(1000, 9999)];
        }

        if ($params['type'] == '1') {
            $details = $this->db->table('bookings')
                ->where('booking_id', $params['order_id'])
                ->where('serv_otp', $params['otp'])
                ->get()->getRowArray();

            if (! $details) return 'not_match';

            $this->db->table('booking_transaction')->insert([
                'booking_id'       => $params['order_id'],
                'status'           => 4,
                'transaction_date' => date('Y-m-d H:i:s'),
            ]);
            $this->db->table('bookings')->where('booking_id', $params['order_id'])->update([
                'serv_verified'  => 1,
                'status'         => 4,
                'completed_date' => date('Y-m-d H:i:00'),
                'updated_at'     => date('Y-m-d H:i:00'),
            ]);
            return true;
        }

        return false;
    }

    public function bookingDetails(int $bookingId): ?array
    {
        return $this->db->table('bookings')
            ->where('booking_id', $bookingId)->get()->getRowArray() ?: null;
    }

    public function getServiceId(int $bookingId): ?array
    {
        return $this->db->table('bookings')
            ->select('order_id AS service_id')
            ->where('booking_id', $bookingId)->get()->getRowArray() ?: null;
    }

    public function getCustomerInfo(int $bookingId): array
    {
        $rows = $this->db->table('bookings')
            ->select('customer_id, device_id')
            ->join('customers', 'customers.id = bookings.customer_id')
            ->where('bookings.booking_id', $bookingId)
            ->get()->getResultArray();

        return [
            'device_id' => array_column($rows, 'device_id'),
            'id'        => $rows[0]['customer_id'] ?? null,
        ];
    }

    // ── Notifications ─────────────────────────────────────────────────────────

    public function notifications(int $id): array
    {
        return $this->db->table('notifications')
            ->where('type', 2)->where('type_id', $id)->where('status', 0)
            ->orderBy('id', 'DESC')->get()->getResultArray();
    }

    public function updateNotification(int $vendorId, string $ids): array
    {
        $this->db->table('notifications')
            ->whereIn('id', explode(',', $ids))->update(['status' => 1]);

        return $this->db->table('notifications')
            ->where('type', 2)->where('type_id', $vendorId)->where('status', 0)
            ->get()->getResultArray();
    }

    public function customerRejectedRequests(int $vendorId): array
    {
        return $this->db->table('bookings')
            ->select("vendor_comments.updated_on AS rejected_date, bookings.updated_at,
                      subcategory.name AS subcategory_name,
                      customers.name AS customer_name, bookings.booking_id, order_id,
                      date, time, vendors.name, vendors.rating,
                      services.name AS category_name,
                      bookings.description AS work_description, vendor_comment,
                      bookings.address, bookings.status, completed_date, customers.phone,
                      IF(customers.picture != '', CONCAT('" . base_url() . "', customers.picture), '') AS customer_image", false)
            ->join('vendors',        'vendors.id = bookings.vendor_id')
            ->join('services',       'services.id = bookings.category_id')
            ->join('vendor_comments','vendor_comments.booking_id = bookings.booking_id')
            ->join('customers',      'customers.id = bookings.customer_id')
            ->join('subcategory',    'subcategory.id = bookings.subcategory_id', 'left')
            ->where('vendor_comments.vendor_id', $vendorId)
            ->where('vendor_comments.status', 2)
            ->orderBy('vendor_comments.updated_on', 'DESC')
            ->get()->getResultArray();
    }

    // ── Lookup tables ─────────────────────────────────────────────────────────

    public function getAllCategory(): array
    {
        return $this->db->table('services')
            ->where('status', '1')->whereIn('features', [2, 3])
            ->orderBy('sort_order', 'ASC')->get()->getResultArray();
    }

    public function getAllCity(): array
    {
        return $this->db->table('cities')
            ->where('status', '1')->orderBy('sort_order', 'ASC')->get()->getResultArray();
    }

    public function getAllSubcategory(string $categoryId): array
    {
        return $this->db->table('subcategory')
            ->select('name, subcategory.id, category_id')
            ->join('category_subcategory', 'subcategory.id = category_subcategory.subcategory_id')
            ->whereIn('category_subcategory.category_id', explode('_', $categoryId))
            ->where('subcategory.status', 1)
            ->whereIn('subcategory.features', [2, 3])
            ->get()->getResultArray();
    }

    public function updateVendorCities(array $post, int $id): bool
    {
        $ids = is_array($post['cities'] ?? null)
            ? $post['cities']
            : explode(',', $post['cities'] ?? '');
        $this->syncVendorCities($id, $ids);
        return true;
    }

    // ── Pincodes ──────────────────────────────────────────────────────────────

    public function saveVendorLocations(int $vendorId, array $pincodeIds): bool
    {
        $this->db->transStart();
        $this->db->table('vendor_pincodes')->where('vendor_id', $vendorId)->delete();
        $this->db->table('vendor_pincodes')->insertBatch(
            array_map(fn($pid) => ['vendor_id' => $vendorId, 'pincode_id' => $pid], $pincodeIds)
        );
        $this->db->transComplete();
        return $this->db->transStatus();
    }

    public function getVendorLocations(int $vendorId): array
    {
        return $this->db->table('vendor_pincodes')
            ->select('vendor_pincodes.id, vendor_pincodes.pincode_id,
                      kd_pincodes.officename, kd_pincodes.pincode,
                      kd_pincodes.latitude, kd_pincodes.longitude,
                      kd_districts.district, kd_states.statename', false)
            ->join('kd_pincodes',  'kd_pincodes.id  = vendor_pincodes.pincode_id', 'left')
            ->join('kd_districts', 'kd_districts.id = kd_pincodes.district_id',    'left')
            ->join('kd_states',    'kd_states.id    = kd_pincodes.state_id',        'left')
            ->where('vendor_pincodes.vendor_id', $vendorId)
            ->orderBy('kd_states.statename', 'ASC')
            ->orderBy('kd_districts.district', 'ASC')
            ->orderBy('kd_pincodes.pincode', 'ASC')
            ->get()->getResultArray();
    }

    // ── Vendor status / subscription ──────────────────────────────────────────

    public function getVendorCurrentStatus(int $vendorId): array
    {
        $vendor = $this->db->table('vendors')
            ->select('id, status, account_approved, is_approved')
            ->where('id', $vendorId)->get()->getRow();

        if (! $vendor || (int) $vendor->status === 0)        return ['status' => 0, 'subscription' => null];
        if ((int) $vendor->account_approved === 0)           return ['status' => 1, 'subscription' => null];

        $sent      = $this->getVendorSentProposalsCount($vendorId);
        $freeLimit = $this->getVendorFreeProposalLimit();

        if ((int) $vendor->is_approved === 0) {
            return ['status' => ($sent < $freeLimit ? 2 : 1), 'subscription' => null];
        }
        if ($sent < $freeLimit) return ['status' => 3, 'subscription' => null];

        $sub = $this->getActiveSubscription($vendorId);
        if ($sub) {
            $remaining = (int) (new \DateTime())->diff(new \DateTime($sub->end_date))->days;
            return ['status' => 5, 'subscription' => [
                'id'             => (int) $sub->id,
                'start_date'     => date('d M Y', strtotime($sub->start_date)),
                'end_date'       => date('d M Y', strtotime($sub->end_date)),
                'remaining_days' => $remaining,
                'payment_id'     => (int) $sub->payment_id,
            ]];
        }

        return ['status' => 4, 'subscription' => [
            'amount'  => (int) $this->getSettingContent('vendor_subscription_amount'),
            'details' => $this->getSettingContent('vendor_subscription_details'),
        ]];
    }

    public function getActiveSubscription(int $vendorId): ?object
    {
        return $this->db->table('vendor_subscriptions')
            ->where('vendor_id', $vendorId)
            ->where('end_date >=', date('Y-m-d H:i:s'))
            ->orderBy('end_date', 'DESC')
            ->get()->getRow() ?: null;
    }

    public function hasActiveSubscription(int $vendorId): bool
    {
        return $this->getActiveSubscription($vendorId) !== null;
    }

    // ── CMS / settings ────────────────────────────────────────────────────────

    public function getAppVersion(): ?string
    {
        return $this->db->table('cms_content')
            ->select('description')->where('title', 'app_version')
            ->get()->getRow()?->description ?? null;
    }

    public function getSettingContent(string $key): ?string
    {
        return $this->db->table('cms_content')
            ->select('description')->where('title', $key)
            ->get()->getRow()?->description ?? null;
    }

    public function getCmsContent(string|array|null $params = null): string|array|null
    {
        $builder = $this->db->table('cms_content')->select('title, description');

        if (is_string($params)) {
            return $builder->where('title', $params)->get()->getRow()?->description ?? null;
        }

        $rows = (is_array($params) && ! empty($params))
            ? $builder->whereIn('title', $params)->get()->getResultArray()
            : $builder->get()->getResultArray();

        return array_column($rows, 'description', 'title');
    }

    // ── Private helpers ───────────────────────────────────────────────────────

    private function getVendorById(int $id): ?array
    {
        return $this->db->table('vendors')
            ->select("*,
                IF(picture           != '', CONCAT('" . base_url() . "', picture),           '') AS vendor_image,
                IF(adhar_front_image != '', CONCAT('" . base_url() . "', adhar_front_image), '') AS adhar_front_image,
                IF(adhar_back_image  != '', CONCAT('" . base_url() . "', adhar_back_image),  '') AS adhar_back_image,
                IF(other_document    != '', CONCAT('" . base_url() . "', other_document),    '') AS other_document", false)
            ->where('id', $id)->get()->getRowArray() ?: null;
    }

    private function getVendorFullProfile(int $id): array
    {
        $result = $this->getVendorById($id) ?? [];
        $result['cities']        = $this->db->table('vendor_cities')->select('id, city_id, vendor_id')->where('vendor_id', $id)->get()->getResultArray();
        $result['subcategories'] = $this->db->table('vendor_subcategories')->where('vendor_id', $id)->get()->getResultArray();
        $result['categories']    = $this->db->table('vendors_categories')->where('vendor_id', $id)->get()->getResultArray();
        return $result;
    }

    private function getFormattedCategoryInfo(int $id): array
    {
        $rows = $this->db->table('vendor_subcategories')
            ->select('subcategory.name AS subcategory_name, services.name AS category_name,
                      vendor_subcategories.subcategory_id, vendor_subcategories.category_id', false)
            ->join('services',   'services.id = category_id')
            ->join('subcategory','subcategory.id = vendor_subcategories.subcategory_id', 'left')
            ->where('vendor_id', $id)->get()->getResultArray();

        if (empty($rows)) return [];

        $grouped = [];
        foreach ($rows as $row) {
            $cid = $row['category_id'];
            if (! isset($grouped[$cid])) {
                $grouped[$cid] = ['category_id' => $cid, 'category_name' => $row['category_name'], 'subcategory' => []];
            }
            if ($row['subcategory_name'] !== null) {
                $grouped[$cid]['subcategory'][] = $row;
            }
        }

        return array_values($grouped);
    }

    private function getCities(int $vendorId): array
    {
        return $this->db->table('vendor_cities')->where('vendor_id', $vendorId)->get()->getResultArray();
    }

    private function syncVendorCities(int $vendorId, array $cityIds): void
    {
        $existing = $this->db->table('vendor_cities')->select('city_id')
            ->where('vendor_id', $vendorId)->get()->getResultArray();

        if ($existing) {
            $this->db->table('vendor_cities')->where('vendor_id', $vendorId)
                ->whereNotIn('city_id', $cityIds)->delete();
            $existingIds = array_column($existing, 'city_id');
            $cityIds     = array_diff($cityIds, $existingIds);
        }

        $insert = [];
        foreach (array_filter($cityIds) as $cid) {
            $insert[] = ['vendor_id' => $vendorId, 'city_id' => $cid, 'created_on' => date('Y-m-d H:i:s')];
        }
        if (! empty($insert)) $this->db->table('vendor_cities')->insertBatch($insert);
    }

    private function syncVendorCategories(int $vendorId, string $catStr): void
    {
        $cats = array_filter(explode(',', $catStr));
        if (empty($cats)) return;

        $this->db->table('vendors_categories')
            ->whereNotIn('category_id', $cats)->where('vendor_id', $vendorId)->delete();

        $existing = array_column(
            $this->db->table('vendors_categories')->where('vendor_id', $vendorId)->get()->getResultArray(),
            'category_id'
        );
        $insert = [];
        foreach ($cats as $cid) {
            if (! in_array($cid, $existing)) {
                $insert[] = ['vendor_id' => $vendorId, 'category_id' => $cid];
            }
        }
        if (! empty($insert)) $this->db->table('vendors_categories')->insertBatch($insert);
    }

    private function syncVendorSubcategories(int $vendorId, string $catStr, string $subStr): void
    {
        $cats = array_filter(explode(',', $catStr));
        $subs = array_filter(explode(',', $subStr));
        if (empty($cats) || empty($subs)) return;

        $this->db->table('vendor_subcategories')->where('vendor_id', $vendorId)->delete();

        $insert = [];
        foreach ($subs as $entry) {
            $parts  = explode('_', $entry);
            $catVal = array_shift($parts);
            if (! in_array($catVal, $cats)) continue;
            foreach ($parts as $subId) {
                $insert[] = ['vendor_id' => $vendorId, 'category_id' => $catVal, 'subcategory_id' => $subId, 'created_at' => date('Y-m-d H:i:s')];
            }
        }
        if (! empty($insert)) $this->db->table('vendor_subcategories')->insertBatch($insert);
    }

    private function newRequestsCount(int $vendorId): int
    {
        $info = $this->db->table('vendors')->where('id', $vendorId)->where('account_approved', '1')->get()->getRowArray();
        if (! $info) return 0;

        $subs = $this->db->table('vendor_subcategories')->where('vendor_id', $vendorId)->get()->getResultArray();
        if (empty($subs)) return 0;

        $cats    = array_unique(array_column($subs, 'category_id'));
        $subCats = array_unique(array_merge(array_column($subs, 'subcategory_id'), [0]));
        $propIds = array_column(
            $this->db->table('vendor_comments')->select('booking_id')->where('vendor_id', $vendorId)->get()->getResultArray(),
            'booking_id'
        );

        $builder = $this->db->table('bookings a')
            ->select('a.booking_id')
            ->whereIn('a.category_id', $cats)->whereIn('a.subcategory_id', $subCats)
            ->where('a.status', 0)
            ->where("CONCAT(a.date, ' ', a.time) >=", date('Y-m-d H:i:00'))
            ->where('a.vendor_id', 0)->where('a.created_at >=', $info['created_at']);

        if (! empty($propIds)) $builder->whereNotIn('a.booking_id', $propIds);

        return $builder->countAllResults();
    }

    private function sentProposalsCount(int $vendorId, bool $total = false): int
    {
        $builder = $this->db->table('bookings b')
            ->join('vendor_comments c', 'c.booking_id = b.booking_id AND c.vendor_id = ' . $vendorId, 'inner');
        if (! $total) {
            $builder->where('b.status', 0)->where("CONCAT(b.date, ' ', b.time) >=", date('Y-m-d H:i:00'));
        }
        return $builder->countAllResults();
    }

    private function getVendorSentProposalsCount(int $vendorId): int
    {
        $row = $this->db->table('vendor_comments')
            ->select('COUNT(DISTINCT booking_id) AS cnt', false)
            ->where('vendor_id', $vendorId)->get()->getRow();
        return $row ? (int) $row->cnt : 0;
    }

    private function getVendorFreeProposalLimit(): int
    {
        return (int) ($this->getSettingContent('vendor_quotation_send_limit_without_document') ?? 0);
    }

    private function getVendorJobsCount(int $vendorId): int
    {
        return $this->db->table('vendor_comments')->where('vendor_id', $vendorId)->countAllResults();
    }

    private function generateCode(): string
    {
        $chars = 'ACEFHJKMNPRTUVWXY4937';
        $out   = '';
        for ($i = 0; $i < 4; $i++) $out .= $chars[random_int(0, strlen($chars) - 1)];
        return $out;
    }
}