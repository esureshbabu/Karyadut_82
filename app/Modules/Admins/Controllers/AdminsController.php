<?php

namespace App\Modules\Admins\Controllers;

use App\Controllers\Admin\BaseAdminController;
use App\Modules\Admins\Models\AdminModel;

class AdminsController extends BaseAdminController
{
    protected $adminModel;

    public function __construct()
    {
        parent::__construct();
        $this->adminModel = new AdminModel();
    }

    public function index(): mixed
    {
        return $this->users();
    }

    // -------------------------------------------------------
    // USERS
    // -------------------------------------------------------
    public function users(): mixed
    {
        $data = [
            'title'       => 'Admin Users',
            'datatables'  => true,
            'changeStatus'=> true,
            'admins'      => $this->adminModel->getAdmins(),
        ];
        return $this->render('Modules/Admins/users', $data);
    }

    public function addUser(): mixed
    {
        $data = [
            'title'  => 'Add User',
            'select2'=> true,
            'roles'  => $this->adminModel->getRoles(),
        ];
        return $this->render('Modules/Admins/add_user', $data);
    }

    public function submitUser(): mixed
    {
        $rules = [
            'fname'       => 'required',
            'lname'       => 'required',
            'email'       => 'required|valid_email|is_unique[admins.email]',
            'phone'       => 'required',
            'nationality' => 'required',
            'dialcode'    => 'required',
            'password'    => 'required|min_length[5]',
            'confirm'     => 'required|matches[password]',
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->to(base_url('admin/admins/add_user'));
        }

        $post  = $this->request->getPost();
        $file  = $this->request->getFile('picture');

        if (!$file || !$file->isValid()) {
            session()->setFlashdata('error', 'Picture required');
            return redirect()->to(base_url('admin/admins/add_user'));
        }

        $newName       = $file->getRandomName();
        $file->move(ROOTPATH . 'public/uploads/dashboard/', $newName);
        $post['picture'] = $newName;

        $resp = $this->adminModel->submitAdmins($post);
        if ($resp) {
            session()->setFlashdata('success', 'User added successfully!');
        } else {
            session()->setFlashdata('error', 'Failed to add, please try again!');
        }

        return redirect()->to(base_url('admin/admins/add_user'));
    }

    public function editUser(int $id): mixed
    {
        $data = [
            'title'  => 'Edit User',
            'select2'=> true,
            'user'   => $this->adminModel->getUserEdit($id),
            'roles'  => $this->adminModel->getRoles(),
        ];
        return $this->render('Modules/Admins/edit_user', $data);
    }

    public function updateUser(int $id): mixed
    {
        $rules = [
            'fname' => 'required',
            'lname' => 'required',
            'email' => 'required',
            'phone' => 'required',
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->to(base_url('admin/admins/edit_user/' . $id));
        }

        $post = $this->request->getPost();
        $file = $this->request->getFile('picture');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName        = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/dashboard/', $newName);
            $post['picture'] = $newName;
        }

        $resp = $this->adminModel->updateUser($id, $post);
        if ($resp) {
            session()->setFlashdata('success', 'Updated successfully!');
        } else {
            session()->setFlashdata('error', 'Failed to update, please try again!');
        }

        return redirect()->to(base_url('admin/admins/edit_user/' . $id));
    }

    public function viewUser(int $id): mixed
    {
        $data = [
            'title' => 'View User',
            'user'  => $this->adminModel->getUserEdit($id),
            'roles' => $this->adminModel->getRoles(),
        ];
        return $this->render('Modules/Admins/view_user', $data);
    }

    public function changePassword(int $id): mixed
    {
        $password = $this->request->getPost('password');
        $confirm  = $this->request->getPost('confirm_password');

        if ($password !== $confirm) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Passwords do not match']);
        }

        if (strlen($password) < 6) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Password must be at least 6 characters']);
        }

        $updated = $this->adminModel->changePassword($id, $password);

        return $this->response->setJSON([
            'status'  => $updated ? 'success' : 'error',
            'message' => $updated ? 'Password updated successfully!' : 'Failed to update password',
        ]);
    }

    // -------------------------------------------------------
    // ROLES
    // -------------------------------------------------------
    public function roles(): mixed
    {
        $data = [
            'title'       => 'Roles & Permissions',
            'datatables'  => true,
            'changeStatus'=> true,
            'roles'       => $this->adminModel->getRoles(),
        ];
        return $this->render('Modules/Admins/roles', $data);
    }

    public function addRole(): mixed
    {
        $data = [
            'title'   => 'Add Role',
            'select2' => true,
            'modules' => $this->adminModel->getModulesList(),
        ];
        return $this->render('Modules/Admins/add_role', $data);
    }

    public function submitRole(): mixed
    {
        $rules = ['name' => 'required|min_length[3]'];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->to(base_url('admin/admins/add_role'));
        }

        $info = $this->request->getPost();
        $info['status'] = 1;

        $modulePerm = $info['module_permissions'] ?? [];
        $pagePerm   = $info['page_permissions']   ?? [];

        $info['module_permissions'] = !empty($modulePerm) ? implode(',', $modulePerm) : '';
        $info['page_permissions']   = !empty($pagePerm)
            ? implode(',', array_unique(explode(',', implode(',', $pagePerm))))
            : '';

        $rs = $this->adminModel->saveRole($info);
        if ($rs) {
            session()->setFlashdata('success', 'Role added successfully');
        } else {
            session()->setFlashdata('error', 'Some error occurred. Please try again.');
        }

        return redirect()->to(base_url('admin/admins/add_role'));
    }

    public function editRole(int $id): mixed
    {
        $data = [
            'title'   => 'Edit Role',
            'select2' => true,
            'admin'   => $this->adminModel->getRoleEdit($id),
            'modules' => $this->adminModel->getModulesList(),
        ];
        return $this->render('Modules/Admins/edit_role', $data);
    }

    public function updateRole(int $id): mixed
    {
        $rules = ['name' => 'required|min_length[3]'];

        $info       = $this->request->getPost();
        $modulePerm = $info['module_permissions'] ?? [];
        $pagePerm   = $info['page_permissions']   ?? [];

        $info['module_permissions'] = !empty($modulePerm) ? implode(',', $modulePerm) : '';
        $info['page_permissions']   = !empty($pagePerm)
            ? implode(',', array_unique(explode(',', implode(',', $pagePerm))))
            : '';

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->to(base_url('admin/admins/edit_role/' . $id));
        }

        $rs = $this->adminModel->updateRole($id, $info);
        if ($rs) {
            session()->setFlashdata('success', 'Role updated successfully');
        } else {
            session()->setFlashdata('error', 'Failed to update, please try again!');
        }

        return redirect()->to(base_url('admin/admins/edit_role/' . $id));
    }

    // -------------------------------------------------------
    // AJAX
    // -------------------------------------------------------
    public function checkEmailID(): mixed
    {
        $email = $this->request->getPost('email');
        if (empty($email)) return $this->response->setBody('302');
        return $this->response->setBody($this->adminModel->checkEmailID($email));
    }

    public function checkPhone(): mixed
    {
        $phone = $this->request->getPost('phone');
        if (empty($phone)) return $this->response->setBody('302');
        return $this->response->setBody($this->adminModel->checkPhone($phone));
    }
}