<?php

namespace App\Modules\Dashboard\Controllers;

use App\Controllers\Admin\BaseAdminController;
use App\Modules\Dashboard\Models\DashboardModel;

class DashboardController extends BaseAdminController
{
    protected $dashboardModel;

    public function __construct()
    {
        parent::__construct();
        $this->dashboardModel = new DashboardModel();
    }

    public function index(): mixed
    {
        $data = [
            'title'  => 'Dashboard',
            'result' => $this->dashboardModel->getDashboardCounts(),
        ];
        return $this->render('Modules/Dashboard/index', $data);
    }

    public function profile(): mixed
    {
        $data = [
            'title' => 'Profile',
            'roles' => $this->dashboardModel->getRoles(),
        ];
        return $this->render('Modules/Dashboard/profile', $data);
    }

    public function update(): mixed
    {
        $rules = [
            'fname'       => 'required',
            'lname'       => 'required',
            'email'       => 'required|valid_email',
            'phone'       => 'required',
            'address'     => 'required',
            'nationality' => 'required',
            'dialcode'    => 'required',
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->to(base_url('admin/dashboard/profile'));
        }

        $post = [
            'fname'       => $this->request->getPost('fname'),
            'lname'       => $this->request->getPost('lname'),
            'email'       => $this->request->getPost('email'),
            'phone'       => $this->request->getPost('phone'),
            'address'     => $this->request->getPost('address'),
            'nationality' => $this->request->getPost('nationality'),
            'dialcode'    => $this->request->getPost('dialcode'),
        ];

        // Handle file upload
        $file = $this->request->getFile('picture');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/dashboard/', $newName);
            $post['picture'] = $newName;
        } else {
            $post['picture'] = session()->get('picture');
        }

        $resp = $this->dashboardModel->dbUpdate($post);
        if ($resp) {
            session()->set($post);
            session()->setFlashdata('success', 'Updated successfully!');
        } else {
            session()->setFlashdata('error', 'Failed to update, please try again!');
        }

        return redirect()->to(base_url('admin/dashboard/profile'));
    }

    public function password(): mixed
    {
        $rules = [
            'current' => 'required',
            'new'     => 'required|min_length[5]',
            'confirm' => 'required|matches[new]',
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->to(base_url('admin/dashboard/profile'));
        }

        $post = [
            'current' => $this->request->getPost('current'),
            'new'     => $this->request->getPost('new'),
            'confirm' => $this->request->getPost('confirm'),
        ];

        $resp = $this->dashboardModel->dbPassword($post);

        match ($resp) {
            200     => session()->setFlashdata('success', 'Updated successfully!'),
            302     => session()->setFlashdata('error', 'Wrong Password, please try again!'),
            404     => session()->setFlashdata('error', 'User not found, please try again!'),
            default => session()->setFlashdata('error', 'Failed to update, please try again!'),
        };

        return redirect()->to(base_url('admin/dashboard/profile'));
    }

    public function checkEmailID(): mixed
    {
        $email = $this->request->getPost('email');
        if (empty($email)) {
            return $this->response->setBody('302');
        }

        $rules = ['email' => 'required|valid_email'];
        if (!$this->validate($rules)) {
            return $this->response->setBody('301');
        }

        return $this->response->setBody($this->dashboardModel->checkEmailID($email));
    }

    public function getCustomerType(): mixed
    {
        $data   = ['type' => $this->request->getPost('type') ?? 1];
        $result = $this->dashboardModel->getCustomerType($data);
        return $this->response->setJSON($result);
    }
}