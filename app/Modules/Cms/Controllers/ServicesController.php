<?php

namespace App\Modules\Cms\Controllers;

use App\Controllers\Admin\BaseAdminController;
use App\Modules\Cms\Models\ServicesModel;

class ServicesController extends BaseAdminController
{
    protected ServicesModel $servicesModel;
    protected string $uploadPath = 'uploads/services/';

    public function __construct()
    {
        parent::__construct();
        $this->servicesModel = new ServicesModel();
    }

    // -------------------------------------------------------
    // CATEGORIES
    // -------------------------------------------------------
    public function index(): mixed
    {
        return $this->types();
    }

    public function types(): mixed
    {
        $data = [
            'title'        => 'Category List',
            'datatables'   => true,
            'changeStatus' => true,
            'mainpage'     => 'services',
            'mainpage_title'=> 'Categories',
            'services'     => $this->servicesModel->getServices(),
        ];
        return $this->render('Modules/Cms/Services/index', $data);
    }

    public function addService(): mixed
    {
        $data = [
            'title'       => 'Add Category',
            'mainpage'    => 'services',
            'mainpage_title'=> 'Categories',
            'select2'     => true,
            'service'     => null,
            'subcategory' => $this->servicesModel->subcategory(),
            'groups'      => $this->servicesModel->getServiceGroups('1'),
            'selected_subcategory' => [],
        ];
        return $this->render('Modules/Cms/Services/form_service', $data);
    }

    public function editService(int $id): mixed
    {
        $data = [
            'title'        => 'Edit Category',
            'mainpage'     => 'services',
            'mainpage_title'=> 'Categories',
            'select2'      => true,
            'datatables'   => true,
            'changeStatus' => true,
            'service'      => $this->servicesModel->getService($id),
            'subcategory'  => $this->servicesModel->subcategory(),
            'groups'       => $this->servicesModel->getServiceGroups('1'),
            'selected_subcategory' => $this->servicesModel->selectedSubcategory($id),
        ];
        return $this->render('Modules/Cms/Services/form_service', $data);
    }

    public function submitService(): mixed
    {
        $rules = [
            'sname'   => 'required|trim',
            'group'   => 'required',
            'picture' => 'uploaded[picture]|is_image[picture]|max_size[picture,2048]',
        ];
 
        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => implode(' ', $this->validator->getErrors()),
            ]);
        }
 
        $file = $this->request->getFile('picture');
 
        if (!$file || !$file->isValid()) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Picture not selected or invalid.',
            ]);
        }
 
        $newName         = $file->getRandomName();
        $file->move(ROOTPATH . 'public/' . $this->uploadPath, $newName);
 
        $post            = $this->request->getPost();
        $post['picture'] = $newName;
 
        $resp = $this->servicesModel->submitService($post);
 
        return $this->response->setJSON([
            'status'  => (bool) $resp,
            'message' => $resp
                ? 'Category added successfully!'
                : 'Failed to add, please try again!',
        ]);
    }
 
    public function updateService(int $id): mixed
    {
        $rules = [
            'sname' => 'required|trim',
            'group' => 'required',
        ];
 
        // Only validate picture when a file is actually uploaded
        $file = $this->request->getFile('picture');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $rules['picture'] = 'is_image[picture]|max_size[picture,2048]';
        }
 
        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => implode(' ', $this->validator->getErrors()),
            ]);
        }
 
        $post = $this->request->getPost();
 
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName         = $file->getRandomName();
            $file->move(ROOTPATH . 'public/' . $this->uploadPath, $newName);
            $post['picture'] = $newName;
        }
 
        $resp = $this->servicesModel->updateService($id, $post);
 
        return $this->response->setJSON([
            'status'  => (bool) $resp,
            'message' => $resp
                ? 'Updated successfully!'
                : 'Failed to update, please try again!',
        ]);
    }

    public function viewService(int $id): mixed
    {
        $data = [
            'title'               => 'View Category',
            'mainpage'            => 'services',
            'mainpage_title'      => 'Categories',
            'service'             => $this->servicesModel->getService($id),
            'selected_subcategory'=> $this->servicesModel->selectedSubcategory($id),
        ];
        return $this->render('Modules/Cms/Services/view_service', $data);
    }

    // -------------------------------------------------------
    // SUBCATEGORIES
    // -------------------------------------------------------
    public function subService(): mixed
    {
        $data = [
            'title'        => 'Subcategory List',
            'datatables'   => true,
            'changeStatus' => true,
            'mainpage'     => 'services',
            'mainpage_title'=> 'Categories',
            'services'     => $this->servicesModel->getSubservices(),
        ];
        return $this->render('Modules/Cms/Services/sub_service', $data);
    }

    public function addSubservice(): mixed
    {
        $data = [
            'title'    => 'Add Subcategory',
            'mainpage' => 'services/sub_service',
            'mainpage_title'=> 'Sub Categories',
            'select2'  => true,
            'service'  => null,
        ];
        return $this->render('Modules/Cms/Services/form_subservice', $data);
    }

    public function editSubservice(int $id): mixed
    {
        $data = [
            'title'        => 'Edit Subcategory',
            'mainpage'     => 'services/sub_service',
            'mainpage_title'=> 'Sub Categories',
            'select2'      => true,
            'datatables'   => true,
            'changeStatus' => true,
            'service'      => $this->servicesModel->getSubservices($id)[0] ?? null,
        ];
        return $this->render('Modules/Cms/Services/form_subservice', $data);
    }

    public function submitSubservice(): mixed
    {
        $rules = [
            'sname'   => 'required|trim',
            'picture' => 'uploaded[picture]|is_image[picture]|max_size[picture,2048]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => implode(' ', $this->validator->getErrors()),
            ]);
        }

        $file = $this->request->getFile('picture');

        if (!$file || !$file->isValid()) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Picture not selected or invalid.',
            ]);
        }

        $newName         = $file->getRandomName();
        $file->move(ROOTPATH . 'public/' . $this->uploadPath, $newName);

        $post            = $this->request->getPost();
        $post['picture'] = $newName;

        $resp = $this->servicesModel->submitSubservice($post);

        return $this->response->setJSON([
            'status'  => (bool) $resp,
            'message' => $resp
                ? 'Subcategory added successfully!'
                : 'Failed to add, please try again!',
        ]);
    }

    public function updateSubservice(int $id): mixed
    {
        $rules = ['sname' => 'required|trim'];

        // Only validate picture when a file is actually uploaded
        $file = $this->request->getFile('picture');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $rules['picture'] = 'is_image[picture]|max_size[picture,2048]';
        }

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => implode(' ', $this->validator->getErrors()),
            ]);
        }

        $post = $this->request->getPost();

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName         = $file->getRandomName();
            $file->move(ROOTPATH . 'public/' . $this->uploadPath, $newName);
            $post['picture'] = $newName;
        }

        $resp = $this->servicesModel->updateSubservice($id, $post);

        return $this->response->setJSON([
            'status'  => (bool) $resp,
            'message' => $resp
                ? 'Updated successfully!'
                : 'Failed to update, please try again!',
        ]);
    }

    // -------------------------------------------------------
    // SERVICE GROUPS
    // -------------------------------------------------------
    public function serviceGroups(): mixed
    {
        $data = [
            'title'        => 'Service Group List',
            'datatables'   => true,
            'changeStatus' => true,
            'mainpage'     => 'services/service_groups',
            'mainpage_title'=> 'Service Groups',
            'groups'       => $this->servicesModel->getServiceGroups(),
        ];
        return $this->render('Modules/Cms/Services/service_groups', $data);
    }

    public function addServiceGroup(): mixed
    {
        $data = [
            'title'         => 'Add Service Group',
            'mainpage'      => 'services/service_groups',
            'mainpage_title'=> 'Service Groups',
            'service_group' => null,
        ];
        return $this->render('Modules/Cms/Services/form_service_group', $data);
    }

    public function editServiceGroup(int $id): mixed
    {
        $rec = $this->servicesModel->getServiceGroup($id);
        if (!$rec) return redirect()->to(base_url('admin/services/service_groups'));

        $data = [
            'title'         => 'Edit Service Group',
            'mainpage'      => 'services/service_groups',
            'mainpage_title'=> 'Service Groups',
            'service_group' => $rec,
        ];
        return $this->render('Modules/Cms/Services/form_service_group', $data);
    }

    public function submitServiceGroup(): mixed
    {
        $info = $this->request->getPost();
        $id   = !empty($info['id']) ? (int) $info['id'] : 0;

        $rules = [
            'group_name' => 'required|min_length[3]',
            'sort_order' => 'required|numeric',
            'status'     => 'required',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON(['status' => false, 'message' => implode(' ', $this->validator->getErrors())]);
        }

        if (!$id) {
            $file = $this->request->getFile('image');
            if (!$file || !$file->isValid()) {
                return $this->response->setJSON(['status' => false, 'message' => 'Image is required for new group']);
            }
        }

        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName        = $file->getRandomName();
            $file->move(ROOTPATH . 'public/' . $this->uploadPath, $newName);
            $info['image'] = $this->uploadPath . $newName;
        }

        unset($info['id']);
        $resp   = $this->servicesModel->submitServiceGroup($info, $id);
        $action = $id ? 'updated' : 'added';

        return $this->response->setJSON([
            'status'  => $resp,
            'message' => $resp ? "Service Group {$action} successfully!" : 'Failed to save, please try again',
        ]);
    }

    // -------------------------------------------------------
    // AJAX
    // -------------------------------------------------------
    public function changeOrder(): mixed
    {
        $id    = (int) $this->request->getPost('id');
        $order = (int) $this->request->getPost('order');
        if ($id && isset($order)) {
            $this->servicesModel->changeOrder($id, $order);
        }
        return $this->response->setJSON(['status' => true]);
    }

    public function changeGroupOrder(): mixed
    {
        $id    = (int) $this->request->getPost('id');
        $order = (int) $this->request->getPost('order');
        if ($id && isset($order)) {
            $this->servicesModel->changeGroupOrder($id, $order);
        }
        return $this->response->setJSON(['status' => true]);
    }

    public function changeUploadImage(): mixed
    {
        $id    = (int) $this->request->getPost('id');
        $val   = $this->request->getPost('val');
        $table = (int) $this->request->getPost('table');
        $resp  = $this->servicesModel->changeUploadImage($id, $val, $table);
        return $this->response->setBody($resp ? 'true' : 'false');
    }

    public function isNameExists(): mixed
    {
        $name  = trim((string) $this->request->getPost('name'));
        $table = (string) ($this->request->getPost('table') ?? 'services');
        $id    = (int) ($this->request->getPost('id') ?? 0);
        $res   = $name === '' ? 0 : $this->servicesModel->isNameExists($name, $table, $id);

        return $this->response->setBody($res > 0 ? '1' : '0');
    }
}
