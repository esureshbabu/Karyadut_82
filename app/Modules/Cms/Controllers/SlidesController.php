<?php

namespace App\Modules\Cms\Controllers;

use App\Controllers\Admin\BaseAdminController;
use App\Modules\Cms\Models\SlidesModel;

class SlidesController extends BaseAdminController
{
    protected SlidesModel $slidesModel;
    protected string $uploadPath = 'uploads/slides/';

    public function __construct()
    {
        parent::__construct();
        $this->slidesModel = new SlidesModel();
    }

    public function index(): mixed
    {
        $data = [
            'title'        => 'Slides List',
            'datatables'   => true,
            'changeStatus' => true,
            'mainpage'     => 'slides',
            'results'      => $this->slidesModel->getAll(),
        ];
        return $this->render('Modules/Cms/Slides/index', $data);
    }

    public function add(): mixed
    {
        $data = [
            'title'    => 'Add Slide',
            'mainpage' => 'slides',
        ];
        return $this->render('Modules/Cms/Slides/form_slide', $data);
    }

    public function edit(int $id): mixed
    {
        $data = [
            'title'    => 'Edit Slide',
            'mainpage' => 'slides',
            'result'   => $this->slidesModel->getById($id),
        ];
        return $this->render('Modules/Cms/Slides/form_slide', $data);
    }

    /**
     * Unified submit handler for both add and edit.
     * Expects JSON response (called via AJAX from form_slide.php).
     */
    public function submit(): mixed
    {
        $id     = (int) $this->request->getPost('id');
        $isEdit = $id > 0;

        // Validate name
        if (!$this->validate(['name' => 'required|trim'])) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => implode(' ', $this->validator->getErrors()),
            ]);
        }

        $file = $this->request->getFile('picture');

        // On add, picture is mandatory
        if (!$isEdit && (!$file || !$file->isValid() || $file->hasMoved())) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Please upload a picture.',
            ]);
        }

        $saveData = [
            'name' => $this->request->getPost('name'),
            'type' => $this->request->getPost('type'),
        ];

        // Handle file upload if provided
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/' . $this->uploadPath, $newName);
            $saveData['picture'] = $this->uploadPath . $newName;
        }

        if ($isEdit) {
            $rs      = $this->slidesModel->updateSlide($id, $saveData);
            $message = $rs ? 'Slide updated successfully!' : 'Failed to update, please try again!';
        } else {
            $saveData['status'] = 1;
            $rs                 = $this->slidesModel->addSlide($saveData);
            $message            = $rs ? 'Slide added successfully!' : 'Failed to add, please try again!';
        }

        return $this->response->setJSON([
            'status'  => (bool) $rs,
            'message' => $message,
        ]);
    }

    public function view(int $id): mixed
    {
        $data = [
            'title'    => 'View Slide',
            'mainpage' => 'slides',
            'result'   => $this->slidesModel->getById($id),
        ];
        return $this->render('Modules/Cms/Slides/view', $data);
    }

    public function delete(int $id): mixed
    {
        $slide = $this->slidesModel->getById($id);

        if ($slide && !empty($slide->picture)) {
            $filePath = ROOTPATH . 'public/' . $slide->picture;
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $rs = $this->slidesModel->deleteSlide($id);
        if ($rs) {
            session()->setFlashdata('success', 'Slide deleted successfully!');
        } else {
            session()->setFlashdata('error', 'Failed to delete, please try again!');
        }

        return redirect()->to(base_url('admin/slides'));
    }
}