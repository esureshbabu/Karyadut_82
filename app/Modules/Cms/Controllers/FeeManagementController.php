<?php

namespace App\Modules\Cms\Controllers;

use App\Controllers\Admin\BaseAdminController;
use App\Modules\Cms\Models\FeeManagementModel;

class FeeManagementController extends BaseAdminController
{
    protected FeeManagementModel $feeModel;

    public function __construct()
    {
        parent::__construct();
        $this->feeModel = new FeeManagementModel();
    }

    public function index(): mixed
    {
        $data = [
            'title'    => 'Reg. and Booking Fee',
            'mainpage' => 'feemanagement',
            'subpage'  => '',
            'select2'  => true,
            'services' => $this->feeModel->getServices(),
        ];
        return $this->render('Modules/Cms/FeeManagement/index', $data);
    }

    public function submitService(): mixed
    {
        $ids        = $this->request->getPost('id')          ?? [];
        $regFees    = $this->request->getPost('reg_fee')     ?? [];
        $bookingFees= $this->request->getPost('booking_fee') ?? [];

        if (empty($ids)) {
            session()->setFlashdata('error', 'No data to update.');
            return redirect()->to(base_url('admin/feemanagement'));
        }

        $resp = $this->feeModel->updateFees($ids, $regFees, $bookingFees);

        if ($resp) {
            session()->setFlashdata('success', 'Fees updated successfully!');
        } else {
            session()->setFlashdata('error', 'Failed to update fees, please try again!');
        }

        return redirect()->to(base_url('admin/feemanagement'));
    }
}