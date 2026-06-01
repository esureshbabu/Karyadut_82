<?php

namespace App\Modules\Cms\Controllers;

use App\Controllers\Admin\BaseAdminController;
use App\Modules\Cms\Models\CmsModel;

class CmsController extends BaseAdminController
{
    protected CmsModel $cmsModel;

    // Settings titles — shown as number/text input or select
    private array $selectFields  = ['service_request_to_vendor_text_sms'];
    private array $numberFields  = ['vendor_quotation_send_limit_without_document', 'app_version', 'vendor_subscription_amount'];
    private array $textFields    = ['phone', 'vendor_phone', 'email', 'vendor_email'];

    public function __construct()
    {
        parent::__construct();
        $this->cmsModel = new CmsModel();
    }

    // -------------------------------------------------------
    // CMS CONTENT PAGES
    // -------------------------------------------------------
    public function index(): mixed
    {
        $all   = $this->cmsModel->getAll();
        $pages = array_filter($all, fn($item) => !$this->isSetting($item['title']));

        $data = [
            'title'        => 'CMS Pages',
            'datatables'   => true,
            'mainpage'     => 'cms',
            'subpage'      => 'CMS List',
            'lists'        => array_values($pages),
        ];
        return $this->render('Modules/Cms/Pages/index', $data);
    }

    public function edit(int $id): mixed
    {
        $cms = $this->cmsModel->getById($id);
        if (!$cms) return redirect()->to(base_url('admin/cms'));

        $data = [
            'title'   => 'Edit Content',
            'mainpage'=> 'cms',
            'subpage' => 'Edit CMS',
            'cms'     => $cms,
        ];
        return $this->render('Modules/Cms/Pages/form', $data);
    }

    public function view(int $id): mixed
    {
        $cms = $this->cmsModel->getById($id);
        if (!$cms) return redirect()->to(base_url('admin/cms'));

        $data = [
            'title'     => 'View Content',
            'mainpage'  => 'cms',
            'subpage'   => 'View CMS',
            'list_view' => $cms,
        ];
        return $this->render('Modules/Cms/Pages/view', $data);
    }

    public function update(): mixed
    {
        $rules = [
            'title'       => 'required',
            'description' => 'required',
        ];

        $post = $this->request->getPost();

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->to(base_url('admin/cms/edit/' . $post['cms_id']));
        }

        $rs = $this->cmsModel->updateSetting((int) $post['cms_id'], $post);
        if ($rs) {
            session()->setFlashdata('success', 'Successfully updated!');
            return redirect()->to(base_url('admin/cms'));
        }

        session()->setFlashdata('error', 'Some error occurred. Please try again.');
        return redirect()->to(base_url('admin/cms/edit/' . $post['cms_id']));
    }

    // -------------------------------------------------------
    // SETTINGS
    // -------------------------------------------------------
    public function settings(): mixed
    {
        $all      = $this->cmsModel->getAll();
        $settings = array_filter($all, fn($item) => $this->isSetting($item['title']));

        $data = [
            'title'        => 'Settings',
            'datatables'   => true,
            'mainpage'     => 'cms',
            'subpage'      => 'Settings',
            'lists'        => array_values($settings),
        ];
        return $this->render('Modules/Cms/Settings/index', $data);
    }

    public function editSetting(int $id): mixed
    {
        $cms = $this->cmsModel->getById($id);
        if (!$cms) return redirect()->to(base_url('admin/cms/settings'));

        $data = [
            'title'        => 'Edit Setting',
            'mainpage'     => 'cms',
            'subpage'      => 'Edit Setting',
            'cms'          => $cms,
            'selectFields' => $this->selectFields,
            'numberFields' => $this->numberFields,
            'textFields'   => $this->textFields,
        ];
        return $this->render('Modules/Cms/Settings/form', $data);
    }

    public function updateSetting(): mixed
    {
        $rules = ['title' => 'required', 'description' => 'required'];
        $post  = $this->request->getPost();

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->to(base_url('admin/cms/edit_setting/' . $post['cms_id']));
        }

        $rs = $this->cmsModel->updateSetting((int) $post['cms_id'], $post);
        if ($rs) {
            session()->setFlashdata('success', 'Setting updated successfully!');
            return redirect()->to(base_url('admin/cms/settings'));
        }

        session()->setFlashdata('error', 'Some error occurred. Please try again.');
        return redirect()->to(base_url('admin/cms/edit_setting/' . $post['cms_id']));
    }

    // -------------------------------------------------------
    // HELPER
    // -------------------------------------------------------
    private function isSetting(string $title): bool
    {
        return in_array($title, array_merge(
            $this->selectFields,
            $this->numberFields,
            $this->textFields
        ));
    }
}