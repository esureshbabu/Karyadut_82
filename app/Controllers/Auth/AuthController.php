<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\Auth\AuthModel;

class AuthController extends BaseController
{
    protected $authModel;
    protected $session;

    public function __construct()
    {
        helper(['url', 'form']);
        $this->authModel = new AuthModel();
        $this->session   = session();
    }

    // Login page
    public function index(): mixed
    {
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to(base_url('admin/dashboard'));
        }
        return view('Themes/admin/auth/login');
    }

    // Login submit
    public function login(): mixed
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            $this->session->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->to(base_url('auth'));
        }

        $post = [
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
        ];

        $resp = $this->authModel->dbLogin($post);

        if ($resp) {
            return redirect()->to(base_url('admin/dashboard'));
        }

        $this->session->setFlashdata('error', 'Your account is inactive or password or username is wrong!');
        return redirect()->to(base_url('auth'));
    }

    // Logout
    public function logout()
    {
        $this->session->destroy();
        $this->session->setFlashdata('success', 'Logged out successfully');
        return redirect()->to(base_url('auth'));
    }

    // Forgot password page
    public function forgot(): mixed
    {
        if ($this->session->get('admin_id')) {
            return redirect()->to(base_url('admin/dashboard'));
        }
        return view('Themes/admin/auth/forgot');
    }

    // Reset password
    public function resetPassword(): mixed
    {
        $post = [
            'email' => $this->request->getPost('email'),
        ];
        $resp = $this->authModel->resetPassword($post);
        return $this->response->setJSON($resp);
    }

    public function savePassword(): mixed
    {
        $post = [
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
        ];
        $resp = $this->authModel->savePassword($post);
        if ($resp) {
            $this->session->setFlashdata('success', 'New password has been set successfully');
            return redirect()->to(base_url('auth'));
        }
        $this->session->setFlashdata('error', 'Something went wrong while resetting password!');
        return redirect()->to(base_url('auth/forgot'));
    }
}