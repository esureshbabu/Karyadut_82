<?php

namespace App\Modules\Vendors\Controllers;

use App\Controllers\Admin\BaseAdminController;
use App\Modules\Vendors\Models\VendorsModel;

class VendorsController extends BaseAdminController
{
    protected VendorsModel $vendorsModel;

    public function __construct()
    {
        parent::__construct();
        $this->vendorsModel = new VendorsModel();
    }

    public function index(): mixed
    {
        return $this->listVendors('');
    }

    public function pending(): mixed
    {
        return $this->listVendors('pending', 'Profile Setup Pending List');
    }

    public function accountApproval(): mixed
    {
        return $this->listVendors('account_approval_pending', 'Account Approval Pending List');
    }

    public function approval(): mixed
    {
        return $this->listVendors('approval_pending', 'Approval Pending List');
    }

    public function activeWithoutDocument(): mixed
    {
        return $this->listVendors('active_without_document', 'Active Without Document');
    }

    public function inactiveWithoutDocument(): mixed
    {
        return $this->listVendors('inactive_without_document', 'Inactive Without Document');
    }

    public function regFee(): mixed
    {
        return $this->listVendors('reg_fee_pending', 'Reg. Fee Pending List');
    }

    private function listVendors(string $filter, string $title = 'Active and Inactive Vendor List'): mixed
    {
        $data = [
            'title' => $title,
            'mainpage' => 'vendors',
            'changeStatus' => true,
            'datatables' => true,
            'list'  => $this->vendorsModel->getAllVendors($filter),
        ];
        return $this->render('Modules/Vendors/approval', $data);
    }

    public function add(): mixed
    {
        $data = [
            'title'    => 'Add Vendor',
            'mainpage' => 'vendors',
            'select2'  => true,
            'city'     => $this->vendorsModel->getAllCity(),
            'category' => $this->vendorsModel->getAllCategory(),
        ];
        return $this->render('Modules/Vendors/add', $data);
    }

    public function submit(): mixed
    {
        $rules = [
            'name'            => 'required',
            'phone'           => 'required',
            'address'         => 'required',
            'status'          => 'required',
            'reg_fee'         => 'required',
            'per_booking_fee' => 'required',
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->to(base_url('admin/vendors/add'));
        }

        $post  = $this->request->getPost();
        $files = $this->doUploadFiles();

        if (!isset($files['picture']) || !isset($files['aadhar_front']) || !isset($files['aadhar_back'])) {
            session()->setFlashdata('error', 'Please upload Profile picture, Aadhar front and back');
            return redirect()->to(base_url('admin/vendors/add'));
        }

        $resp = $this->vendorsModel->submit($post, $files);
        if ($resp) {
            session()->setFlashdata('success', 'Vendor added successfully!');
        } else {
            session()->setFlashdata('error', 'Failed to add, please try again!');
        }

        return redirect()->to(base_url('admin/vendors/add'));
    }

    public function edit(int $id): mixed
    {
        $vendor              = $this->vendorsModel->viewVendor($id);
        $selectedCatSub      = $this->vendorsModel->selectedCatSubcategory($id);
        $categories          = array_unique(array_column($selectedCatSub, 'category_id'));

        $final = [];
        foreach ($categories as $catId) {
            foreach ($selectedCatSub as $item) {
                if ($catId == $item['category_id']) {
                    $final[$catId]['item']          = $item;
                    $final[$catId]['selected_id'][] = $item['subcategory_id'];
                    $final[$catId]['list']          = $this->vendorsModel->getSubcategories($item['category_id']);
                }
            }
        }

        $data = [
            'title'          => 'Edit Vendor',
            'mainpage'       => 'vendors',
            'vendor'         => $vendor,
            'city'           => $this->vendorsModel->getAllCity(),
            'category'       => $this->vendorsModel->getAllCategory(),
            'select_category'=> $this->vendorsModel->getVendorCategory($id),
            'select_city'    => $this->vendorsModel->getVendorCity($id),
            'selected_val'   => $final,
            'vendor_pincodes'=> $this->vendorsModel->getVendorLocations($id),
            'subcategory'    => json_encode($this->vendorsModel->subcategoryList()),
            'select2'        => true
        ];
        return $this->render('Modules/Vendors/edit', $data);
    }

    public function update(int $id): mixed
    {
        $rules = ['name' => 'required'];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->to(base_url('admin/vendors'));
        }

        $post  = $this->request->getPost();
        $files = $this->doUploadFiles();
        $resp  = $this->vendorsModel->doUpdateVendor($post, $id, $files);

        if ($resp) {
            session()->setFlashdata('success', 'Updated successfully!');
        } else {
            session()->setFlashdata('error', 'Failed to update, please try again!');
        }

        return redirect()->to(base_url('admin/vendors'));
    }

    public function view(int $id): mixed
    {
        $data = [
            'title'  => 'View Vendor',
            'mainpage' => 'vendors',
            'vendor' => $this->vendorsModel->viewVendor($id),
        ];
        return $this->render('Modules/Vendors/view', $data);
    }

    public function bookings(int $id, string $action = ''): mixed
    {
        $fromDate = $this->request->getPost('from_date') ?? '';
        $toDate   = $this->request->getPost('to_date') ?? '';

        $data = [
            'title'     => 'Vendor Bookings',
            'mainpage' => 'vendors',
            'id'        => $id,
            'from_date' => $fromDate,
            'to_date'   => $toDate,
            'bookings'  => $this->vendorsModel->myBookings($id, $fromDate, $toDate),
        ];
        return $this->render('Modules/Vendors/history', $data);
    }

    public function plans(): mixed
    {
        $data = [
            'title' => 'Plan List',
            'list'  => $this->vendorsModel->getAllPlans(),
        ];
        return $this->render('Modules/Vendors/plans', $data);
    }

    public function getSubcategories(): mixed
    {
        $id     = $this->request->getPost('id');
        $result = $this->vendorsModel->getSubcategories((int) $id);
        return $this->response->setJSON($result);
    }

    public function getVendorProposals(int $vendorId): mixed
    {
        $data = $this->vendorsModel->getVendorComments($vendorId);

        if (empty($data)) {
            return $this->response->setJSON(['status' => false, 'html' => '<p>No comments found</p>']);
        }

        $html = '<div style="text-align:left">';
        $i    = 1;
        foreach ($data as $row) {
            $service = $row['category_name'];
            if (!empty($row['subcategory_name'])) {
                $service .= ' - ' . $row['subcategory_name'];
            }
            $html .= '<div style="margin-bottom:10px">
                        <b>#' . $i . '</b><br>
                        <b>Order:</b> ' . $row['order_id'] . '<br>
                        <b>Service:</b> ' . $service . '<br>
                        <b>Comment:</b> ' . $row['vendor_comment'] . '<br>
                        <small><b>Date:</b> ' . date('d M Y h:i A', strtotime($row['created_on'])) . '</small>
                      </div><hr>';
            $i++;
        }
        $html .= '</div>';

        return $this->response->setJSON(['status' => true, 'html' => $html]);
    }

    public function deleteVendorImage(): mixed
    {
        if (!$this->request->isAJAX()) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $vendorId = $this->request->getPost('vendor_id');
        $field    = $this->request->getPost('field');

        $allowed = ['aadhar_front', 'aadhar_back', 'picture', 'certificate'];
        if (!$vendorId || !$field || !in_array($field, $allowed)) {
            return $this->response->setJSON(['status' => false, 'message' => 'Invalid request']);
        }

        $vendor = $this->vendorsModel->getVendor((int) $vendorId);
        if (!$vendor) {
            return $this->response->setJSON(['status' => false, 'message' => 'Vendor not found']);
        }

        $dbFieldMap = [
            'aadhar_front' => 'adhar_front_image',
            'aadhar_back'  => 'adhar_back_image',
            'picture'      => 'picture',
            'certificate'  => 'other_document',
        ];

        $dbField  = $dbFieldMap[$field];
        $filePath = $vendor->$dbField;

        if ($filePath && file_exists($filePath)) {
            unlink($filePath);
        }

        $updated = $this->vendorsModel->updateVendor((int) $vendorId, [$dbField => null]);

        return $this->response->setJSON([
            'status'  => $updated,
            'message' => $updated ? 'Image deleted successfully' : 'Failed to update',
        ]);
    }

    public function getLocationsByPincode(): mixed
    {
        $pincode = $this->request->getPost('pincode');

        if (!preg_match('/^\d{6}$/', $pincode)) {
            return $this->response->setJSON([]);
        }

        $result = $this->vendorsModel->getLocations((int) $pincode);
        return $this->response->setJSON($result);
    }

    private function doUploadFiles(): array
    {
        $uploadPath = ROOTPATH . 'public/uploads/vendors/';
        $files      = [];
        $fileFields = ['picture', 'aadhar_front', 'aadhar_back', 'certificate'];

        foreach ($fileFields as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $newName       = $file->getRandomName();
                $file->move($uploadPath, $newName);
                $files[$field] = $newName;
            }
        }

        return $files;
    }
}