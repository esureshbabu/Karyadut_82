<?php

namespace App\Modules\Customers\Controllers;

use App\Controllers\Admin\BaseAdminController;
use App\Modules\Customers\Models\CustomersModel;

class CustomersController extends BaseAdminController
{
    protected $customersModel;

    public function __construct()
    {
        parent::__construct();
        $this->customersModel = new CustomersModel();
    }

    public function index(): mixed
    {
        $data = [
            'title'    => 'Customers List',
            'mainpage' => 'customers',
            'datatables' => true,
            'customer' => $this->customersModel->getIndividualCustomers(),
        ];
        return $this->render('Modules/Customers/index', $data);
    }

    public function addCustomers(): mixed
    {
        $data = [
            'title' => 'Add Customer',
            'mainpage' => 'customers',
        ];
        return $this->render('Modules/Customers/add', $data);
    }

    public function submitCustomers(): mixed
    {
        $rules = [
            'name'             => 'required',
            'email'            => 'required|valid_email|is_unique[customers.email]',
            'phone'            => 'required',
            'password'         => 'required|min_length[5]',
            'confirm_password' => 'required|matches[password]',
            'address'          => 'required',
            'status'           => 'required',
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->to(base_url('admin/customers/add'));
        }

        $post = [
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'phone'   => $this->request->getPost('phone'),
            'password'=> sha1($this->request->getPost('password')),
            'address' => $this->request->getPost('address'),
            'status'  => $this->request->getPost('status'),
        ];

        $file = $this->request->getFile('picture');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName        = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/customers/', $newName);
            $post['picture'] = $newName;
        } else {
            session()->setFlashdata('error', 'Picture not selected!');
            return redirect()->to(base_url('admin/customers/add'));
        }

        $resp = $this->customersModel->submitCustomers($post);
        if ($resp) {
            session()->setFlashdata('success', 'Customer added successfully!');
        } else {
            session()->setFlashdata('error', 'Failed to add, please try again!');
        }

        return redirect()->to(base_url('admin/customers/add'));
    }

    public function viewCustomers(int $id): mixed
    {
        $data = [
            'title'    => 'View Customer',
            'mainpage' => 'customers',
            'customer' => $this->customersModel->viewCustomer($id),
        ];
        return $this->render('Modules/Customers/view', $data);
    }

    public function editCustomers(int $id): mixed
    {
        $data = [
            'title'    => 'Edit Customer',
            'mainpage' => 'customers',
            'customer' => $this->customersModel->viewCustomer($id),
        ];
        return $this->render('Modules/Customers/edit', $data);
    }

    public function bookings(int $id, string $action = ''): mixed
    {
        $postData = [];
        $fromDate = '';
        $toDate   = '';

        if ($action === 'filter') {
            $fromDate = $this->request->getPost('from_date') ?? '';
            $toDate   = $this->request->getPost('to_date') ?? '';
            $postData = ['from_date' => $fromDate, 'to_date' => $toDate];
        }

        $data = [
            'title'     => 'Customer History',
            'mainpage' => 'customers',
            'datatables' => true,
            'customer'  => $this->customersModel->getCustomer($id),
            'history'   => $this->customersModel->history($id, $postData, $action),
            'from_date' => $fromDate,
            'to_date'   => $toDate,
        ];
        return $this->render('Modules/Customers/history', $data);
    }
}