<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class BaseAdminController extends BaseController
{
    protected $theme  = 'admin';
    protected $layout = 'Themes/admin/layouts/main';
    protected $data   = [];

    public function __construct()
    {
        helper(['url', 'form']);
    }

    // Render admin view with layout
    protected function render(string $view, array $data = []): string
    {
        $data['content'] = view($view, $data);
        return view($this->layout, $data);
    }
}
