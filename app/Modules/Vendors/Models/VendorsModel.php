<?php

namespace App\Modules\Vendors\Models;

use CodeIgniter\Model;

class VendorsModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function getCms(string $title): ?string
    {
        return $this->db->table('cms_content')
            ->where('title', $title)
            ->get()
            ->getRow('description');
    }

    public function getAllVendors(string $filter = ''): array
    {
        $maxLimit = $this->getCms('vendor_quotation_send_limit_without_document');

        $builder = $this->db->table('vendors c')
            ->select("
                c.id AS v_id, c.name, c.email, c.phone, c.status,
                c.created_at, c.updated_at, c.picture, c.experience_yrs,
                c.business_name, c.reg_fee, c.per_booking_fee, c.ordering_no,
                c.verified, c.adhar_front_image, c.adhar_back_image,
                c.is_approved, c.account_approved, c.reg_fee_status,
                city.city_name, cat.category, sub.sub_categories,
                IFNULL(b.jobs, 0) AS jobs,
                IFNULL(vc.sent_proposals, 0) AS sent_proposals
            ")
            ->join("(SELECT vcit.vendor_id, GROUP_CONCAT(c.city ORDER BY c.city) city_name
                     FROM vendor_cities vcit JOIN cities c ON c.id = vcit.city_id
                     GROUP BY vcit.vendor_id) city", "city.vendor_id = c.id", "left", false)
            ->join("(SELECT vct.vendor_id, GROUP_CONCAT(s.name ORDER BY s.name) category
                     FROM vendors_categories vct JOIN services s ON s.id = vct.category_id
                     GROUP BY vct.vendor_id) cat", "cat.vendor_id = c.id", "left", false)
            ->join("(SELECT vs.vendor_id, GROUP_CONCAT(sc.name ORDER BY sc.name) sub_categories
                     FROM vendor_subcategories vs JOIN subcategory sc ON sc.id = vs.subcategory_id
                     GROUP BY vs.vendor_id) sub", "sub.vendor_id = c.id", "left", false)
            ->join("(SELECT vendor_id, COUNT(*) jobs FROM bookings GROUP BY vendor_id) b",
                   "b.vendor_id = c.id", "left", false)
            ->join("(SELECT vendor_id, COUNT(DISTINCT booking_id) sent_proposals
                     FROM vendor_comments GROUP BY vendor_id) vc",
                   "vc.vendor_id = c.id", "left", false)
            ->orderBy('c.id', 'DESC');

        switch ($filter) {
            case 'pending':
                $builder->where('c.is_approved', 0)
                        ->groupStart()
                            ->orWhere('c.name', '')
                            ->orWhere('c.about_business', '')
                        ->groupEnd();
                break;

            case 'account_approval_pending':
                $builder->where('c.account_approved', '0')
                        ->groupStart()
                            ->where('c.name !=', '')
                            ->where('c.about_business !=', '')
                        ->groupEnd();
                break;

            case 'approval_pending':
                $builder->where('c.is_approved', 0)
                        ->groupStart()
                            ->where('c.name !=', '')
                            ->where('c.about_business !=', '')
                        ->groupEnd()
                        ->where("(c.adhar_front_image IS NOT NULL AND c.adhar_front_image <> '')
                                  OR (c.adhar_back_image IS NOT NULL AND c.adhar_back_image <> '')", null, false);
                break;

            case 'active_without_document':
                $builder->where('c.account_approved', '1')
                        ->where('c.is_approved', 0)
                        ->groupStart()
                            ->where('c.name !=', '')
                            ->where('c.about_business !=', '')
                        ->groupEnd()
                        ->where("(c.adhar_front_image IS NULL OR c.adhar_front_image = '')
                                  AND (c.adhar_back_image IS NULL OR c.adhar_back_image = '')", null, false)
                        ->having('sent_proposals <', $maxLimit);
                break;

            case 'inactive_without_document':
                $builder->where('c.account_approved', '1')
                        ->where('c.is_approved', 0)
                        ->groupStart()
                            ->where('c.name !=', '')
                            ->where('c.about_business !=', '')
                        ->groupEnd()
                        ->where("(c.adhar_front_image IS NULL OR c.adhar_front_image = '')
                                  AND (c.adhar_back_image IS NULL OR c.adhar_back_image = '')", null, false)
                        ->having('sent_proposals >=', $maxLimit);
                break;

            case 'reg_fee_pending':
                $builder->where('c.reg_fee_status', 0)
                        ->groupStart()
                            ->where('c.name !=', '')
                            ->where('c.about_business !=', '')
                        ->groupEnd();
                break;

            default:
                $builder->where('c.is_approved', 1)
                        ->groupStart()
                            ->where('c.name !=', '')
                            ->where('c.about_business !=', '')
                        ->groupEnd();
                break;
        }

        return $builder->get()->getResultArray();
    }

    public function viewVendor(int $id): ?object
    {
        return $this->db->table('vendors c')
            ->where('c.id', $id)
            ->get()
            ->getRow();
    }

    public function getAllCity(): array
    {
        return $this->db->table('cities')->where('status', '1')->get()->getResultArray();
    }

    public function getAllCategory(): array
    {
        return $this->db->table('services')->where('status', '1')->get()->getResultArray();
    }

    public function getVendorCategory(int $id): array
    {
        return $this->db->table('vendors_categories')->where('vendor_id', $id)->get()->getResultArray();
    }

    public function getVendorCity(int $id): array
    {
        return $this->db->table('vendor_cities')->where('vendor_id', $id)->get()->getResultArray();
    }

    public function getSubcategories(int $id): array
    {
        return $this->db->table('category_subcategory')
            ->select('category_id, subcategory_id, services.name as category_name, subcategory.name as subcategory_name')
            ->join('subcategory', 'subcategory.id = category_subcategory.subcategory_id', 'left')
            ->join('services',   'services.id = category_subcategory.category_id', 'left')
            ->where('category_subcategory.category_id', $id)
            ->where('category_subcategory.status', 1)
            ->get()
            ->getResultArray();
    }

    public function subcategoryList(): array
    {
        return $this->db->table('subcategory')->where('status', 1)->get()->getResultArray();
    }

    public function selectedCatSubcategory(int $id): array
    {
        return $this->db->table('vendor_subcategories')
            ->select('subcategory.name as subcategory_name, services.name as category_name,
                      vendor_subcategories.subcategory_id, vendor_subcategories.category_id')
            ->join('services',   'services.id = category_id')
            ->join('subcategory','subcategory.id = vendor_subcategories.subcategory_id', 'left')
            ->where('vendor_id', $id)
            ->get()
            ->getResultArray();
    }

    public function getVendorLocations(int $id): array
    {
        return $this->db->table('vendor_pincodes')
            ->select('vendor_pincodes.id, vendor_pincodes.pincode_id,
                      kd_pincodes.officename, kd_pincodes.pincode,
                      kd_districts.district, kd_states.statename')
            ->join('kd_pincodes',  'kd_pincodes.id = vendor_pincodes.pincode_id', 'left')
            ->join('kd_districts', 'kd_districts.id = kd_pincodes.district_id',   'left')
            ->join('kd_states',    'kd_states.id = kd_pincodes.state_id',         'left')
            ->where('vendor_pincodes.vendor_id', $id)
            ->get()
            ->getResultArray();
    }

    public function getLocations(int $pincode): array
    {
        return $this->db->table('kd_pincodes')
            ->select('kd_pincodes.id, kd_pincodes.officename, kd_pincodes.pincode,
                      kd_pincodes.latitude, kd_pincodes.longitude,
                      kd_districts.district, kd_states.statename')
            ->join('kd_districts', 'kd_districts.id = kd_pincodes.district_id', 'left')
            ->join('kd_states',    'kd_states.id = kd_pincodes.state_id',       'left')
            ->where('kd_pincodes.pincode', $pincode)
            ->orderBy('kd_pincodes.pincode', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getVendorComments(int $vendorId): array
    {
        return $this->db->table('vendor_comments vc')
            ->select('vc.vendor_comment, vc.created_on, b.order_id,
                      s.name AS category_name, sc.name AS subcategory_name')
            ->join('bookings b',   'b.booking_id = vc.booking_id')
            ->join('services s',   's.id = b.category_id',   'left')
            ->join('subcategory sc','sc.id = b.subcategory_id','left')
            ->where('vc.vendor_id', $vendorId)
            ->orderBy('vc.id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getVendor(int $id): ?object
    {
        return $this->db->table('vendors')->where('id', $id)->get()->getRow();
    }

    public function updateVendor(int $id, array $data): bool
    {
        return $this->db->table('vendors')->where('id', $id)->update($data);
    }

    public function myBookings(int $id, string $startDate = '', string $endDate = ''): array
    {
        $builder = $this->db->table('bookings')
            ->select("bookings.customer_id, bookings.booking_id, order_id, date, time,
                      vendors.name, vendors.rating, services.name as category_name,
                      bookings.description as work_description, vendor_comment,
                      bookings.address, bookings.status, completed_date, vendors.phone,
                      customers.phone as customer_phone, customers.name as customer_name")
            ->join('vendors',         'vendors.id = bookings.vendor_id', 'left')
            ->join('services',        'services.id = bookings.category_id')
            ->join('vendor_comments', 'vendor_comments.booking_id = bookings.booking_id', 'left')
            ->join('customers',       'customers.id = bookings.customer_id')
            ->where('bookings.vendor_id', $id);

        if ($startDate && $endDate) {
            $builder->where("bookings.date BETWEEN '$startDate' AND '$endDate'");
        }

        return $builder->get()->getResultArray();
    }

    public function submit(array $params, array $files): int
    {
        $insertData = [
            'name'             => $params['name'],
            'experience_yrs'   => $params['experience_yrs'] ?? '',
            'about_business'   => $params['about_business'] ?? '',
            'phone'            => $params['phone'],
            'adhar_no'         => $params['adhar_no'],
            'address'          => $params['address'],
            'picture'          => 'uploads/vendors/' . $files['picture'],
            'reg_fee'          => $params['reg_fee'],
            'per_booking_fee'  => $params['per_booking_fee'],
            'status'           => 1,
            'reg_fee_status'   => $params['reg_fee_status'],
            'business_name'    => $params['bname'],
            'adhar_front_image'=> 'uploads/vendors/' . $files['aadhar_front'],
            'adhar_back_image' => 'uploads/vendors/' . $files['aadhar_back'],
            'other_document'   => isset($files['certificate']) ? 'uploads/vendors/' . $files['certificate'] : '',
            'created_at'       => date('Y-m-d H:i:s'),
        ];

        $this->db->table('vendors')->insert($insertData);
        $vendorId = $this->db->insertID();

        $this->syncCategories($vendorId, $params);
        $this->syncCities($vendorId, $params);

        return $vendorId;
    }

    public function doUpdateVendor(array $params, int $id, array $files): bool
    {
        $updateData = [
            'name'            => $params['name'],
            'experience_yrs'  => $params['experience_yrs'] ?? '',
            'about_business'  => $params['about_business'] ?? '',
            'phone'           => $params['phone'],
            'address'         => $params['address'],
            'adhar_no'        => $params['adhar_no'],
            'is_approved'     => $params['is_approved'],
            'account_approved'=> (string) $params['account_approved'],
            'reg_fee'         => $params['reg_fee'],
            'per_booking_fee' => $params['per_booking_fee'],
            'reg_fee_status'  => $params['reg_fee_status'],
            'business_name'   => $params['bname'],
        ];

        foreach (['picture' => 'picture', 'aadhar_front' => 'adhar_front_image',
                  'aadhar_back' => 'adhar_back_image', 'certificate' => 'other_document'] as $file => $col) {
            if (!empty($files[$file])) {
                $updateData[$col] = 'uploads/vendors/' . $files[$file];
            }
        }

        $this->db->table('vendors')->where('id', $id)->update($updateData);

        // Sync categories
        if (!empty($params['category'])) {
            $this->db->table('vendors_categories')
                ->whereNotIn('category_id', $params['category'])
                ->where('vendor_id', $id)
                ->delete();
            $this->syncCategories($id, $params);
        }

        // Sync cities
        if (!empty($params['city'])) {
            $this->db->table('vendor_cities')
                ->whereNotIn('city_id', $params['city'])
                ->where('vendor_id', $id)
                ->delete();
            $this->syncCities($id, $params);
        }

        // Sync pincodes
        $this->db->table('vendor_pincodes')->where('vendor_id', $id)->delete();
        if (!empty($params['vendor_locations'])) {
            $locations = array_map(fn($v) => ['vendor_id' => $id, 'pincode_id' => $v], $params['vendor_locations']);
            $this->db->table('vendor_pincodes')->insertBatch($locations);
        }

        return true;
    }

    private function syncCategories(int $vendorId, array $params): void
    {
        if (empty($params['category'])) return;

        $existCat   = array_column($this->getVendorCategory($vendorId), 'category_id');
        $insertCat  = [];

        foreach ($params['category'] as $catId) {
            if (!in_array($catId, $existCat)) {
                $insertCat[] = ['vendor_id' => $vendorId, 'category_id' => $catId];
            }
        }
        if ($insertCat) {
            $this->db->table('vendors_categories')->insertBatch($insertCat);
        }

        // Sync subcategories
        $this->db->table('vendor_subcategories')->where('vendor_id', $vendorId)->delete();
        $insertSub = [];
        foreach ($params['category'] as $catId) {
            $subKey = 'subcategory_' . $catId;
            if (!empty($params[$subKey])) {
                foreach ($params[$subKey] as $subId) {
                    $insertSub[] = [
                        'vendor_id'    => $vendorId,
                        'category_id'  => $catId,
                        'subcategory_id'=> $subId,
                        'created_at'   => date('Y-m-d H:i:s'),
                    ];
                }
            }
        }
        if ($insertSub) {
            $this->db->table('vendor_subcategories')->insertBatch($insertSub);
        }
    }

    private function syncCities(int $vendorId, array $params): void
    {
        if (empty($params['city'])) return;

        $existCity = array_column($this->getVendorCity($vendorId), 'city_id');
        $insertCity = [];

        foreach ($params['city'] as $cityId) {
            if (!in_array($cityId, $existCity)) {
                $insertCity[] = ['vendor_id' => $vendorId, 'city_id' => $cityId, 'created_on' => date('Y-m-d H:i:s')];
            }
        }
        if ($insertCity) {
            $this->db->table('vendor_cities')->insertBatch($insertCity);
        }
    }

    public function getAllPlans(): array
    {
        return $this->db->table('packages as p')
            ->select('p.*, services.name as service_name')
            ->join('services', 'services.id = p.category_id')
            ->get()
            ->getResultArray();
    }
}