<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class BaseFrontendController extends BaseController
{
    protected $layout = 'Themes/frontend/layouts/main';
    protected $data   = [];

    public function __construct()
    {
        helper(['url', 'form']);
    }

    // Render frontend view with layout
    protected function render(string $view, array $data = []): string
    {
        $data['content'] = view($view, $data);
        return view($this->layout, $data);
    }
}
