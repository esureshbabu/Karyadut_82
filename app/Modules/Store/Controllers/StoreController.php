<?php

namespace App\Modules\Store\Controllers;

use App\Controllers\Admin\BaseAdminController;
use App\Modules\Store\Models\StoreModel;

class StoreController extends BaseAdminController
{
    protected StoreModel $storeModel;
    protected string $uploadPath = 'uploads/store/';

    public function __construct()
    {
        parent::__construct();
        $this->storeModel = new StoreModel();
    }

    // -------------------------------------------------------
    // ORDERS
    // -------------------------------------------------------
    public function index(): mixed
    {
        return $this->orders();
    }

    public function orders(): mixed
    {
        $data = [
            'title'      => 'Store Orders',
            'mainpage'   => 'store',
            'subpage'    => 'orders',
            'datatables' => true,
            'orders'     => $this->storeModel->getAllOrders(),
            'statuses'   => $this->storeModel->getOrderStatuses(),
        ];
        return $this->render('Modules/Store/orders', $data);
    }

    public function viewOrder(int $id): mixed
    {
        $order = $this->storeModel->getOrder($id);
        if (!$order) {
            $this->session->setFlashdata('error', 'Order not found');
            return redirect()->to(base_url('admin/store'));
        }

        $data = [
            'title'    => 'Order Details',
            'mainpage' => 'store',
            'order'    => $order,
            'items'    => $this->storeModel->getOrderItems($id),
        ];
        return $this->render('Modules/Store/view_order', $data);
    }

    public function changeOrderStatus(): mixed
    {
        if (!$this->request->isAJAX()) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $id       = (int) $this->request->getPost('id');
        $statusId = (int) $this->request->getPost('status_id');

        if (!$id || !$statusId) {
            return $this->response->setJSON(['status' => false, 'message' => 'Invalid request.']);
        }

        $updated = $this->storeModel->updateOrderStatus($id, $statusId);
        return $this->response->setJSON([
            'status'  => $updated,
            'message' => $updated ? 'Order status updated successfully.' : 'Failed to update.',
        ]);
    }

    public function deleteOrder(): mixed
    {
        if (!$this->request->isAJAX()) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $id = (int) $this->request->getPost('id');
        if (!$id) return $this->response->setJSON(['status' => false, 'message' => 'Invalid request.']);

        $response = $this->storeModel->deleteOrder($id);
        return $this->response->setJSON($response);
    }

    // -------------------------------------------------------
    // CATEGORIES
    // -------------------------------------------------------
    public function categories(): mixed
    {
        $data = [
            'title'        => 'Store Categories',
            'mainpage'     => 'store',
            'subpage'      => 'categories',
            'datatables'   => true,
            'changeStatus' => true,
            'recs'         => $this->storeModel->getCategories(),
        ];
        return $this->render('Modules/Store/categories', $data);
    }

    public function addCategory(): mixed
    {
        $data = [
            'title'    => 'Add Category',
            'mainpage' => 'store',
            'subpage'  => 'store/categories',
            'rec'      => null,
        ];
        return $this->render('Modules/Store/form_category', $data);
    }

    public function editCategory(int $id): mixed
    {
        $rec = $this->storeModel->getCategory($id);
        if (!$rec) {
            $this->session->setFlashdata('error', 'Invalid Category ID');
            return redirect()->to(base_url('admin/store/categories'));
        }

        $data = [
            'title'    => 'Edit Category',
            'mainpage' => 'store',
            'subpage'  => 'store/categories',
            'rec'      => $rec,
        ];
        return $this->render('Modules/Store/form_category', $data);
    }

    public function submitCategory(): mixed
    {
        $info = $this->request->getPost();
        $id   = (int) ($info['id'] ?? 0);

        $rules = ['name' => 'required|trim'];
        if (!$this->validate($rules)) {
            return $this->response->setStatusCode(400)
                ->setJSON(['status' => false, 'message' => implode(' ', $this->validator->getErrors())]);
        }

        if (!$id) {
            $file = $this->request->getFile('image');
            if (!$file || !$file->isValid()) {
                return $this->response->setStatusCode(400)
                    ->setJSON(['status' => false, 'message' => 'Image is required for new category']);
            }
        }

        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName       = $file->getRandomName();
            $file->move(ROOTPATH . 'public/' . $this->uploadPath, $newName);
            $info['image'] = $this->uploadPath . $newName;
        }

        unset($info['id']);
        $rs     = $this->storeModel->saveCategory($info, $id);
        $action = $id ? 'updated' : 'added';

        return $this->response->setJSON([
            'status'  => $rs,
            'message' => $rs ? "Category {$action} successfully!" : 'Failed to save category, please try again',
        ]);
    }

    public function deleteCategory(): mixed
    {
        $id = (int) $this->request->getPost('id');
        if ($id && $this->storeModel->deleteCategory($id)) {
            return $this->response->setJSON(['status' => true, 'message' => 'Category deleted successfully']);
        }
        return $this->response->setStatusCode(400)
            ->setJSON(['status' => false, 'message' => 'Failed to delete category']);
    }

    // -------------------------------------------------------
    // ITEMS
    // -------------------------------------------------------
    public function items(): mixed
    {
        $data = [
            'title'        => 'Store Items',
            'mainpage'     => 'store',
            'subpage'      => 'items',
            'datatables'   => true,
            'changeStatus' => true,
            'items'        => $this->storeModel->getItems(),
        ];
        return $this->render('Modules/Store/items', $data);
    }

    public function addItem(): mixed
    {
        $data = [
            'title'      => 'Add Item',
            'mainpage'   => 'store',
            'subpage'    => 'store/items',
            'rec'        => null,
            'categories' => $this->storeModel->getCategoriesForSelect(),
        ];
        return $this->render('Modules/Store/form_item', $data);
    }

    public function editItem(int $id): mixed
    {
        $rec = $this->storeModel->getItem($id);
        if (!$rec) {
            $this->session->setFlashdata('error', 'Invalid Item ID');
            return redirect()->to(base_url('admin/store/items'));
        }

        $data = [
            'title'      => 'Edit Item',
            'mainpage'   => 'store',
            'subpage'    => 'store/items',
            'rec'        => $rec,
            'categories' => $this->storeModel->getCategoriesForSelect(),
        ];
        return $this->render('Modules/Store/form_item', $data);
    }

    public function viewItem(int $id): mixed
    {
        $rec = $this->storeModel->getItem($id);
        if (!$rec) {
            $this->session->setFlashdata('error', 'Invalid Item ID');
            return redirect()->to(base_url('admin/store/items'));
        }

        $data = [
            'title'    => 'View Item',
            'mainpage' => 'store',
            'subpage'  => 'store/items',
            'rec'      => $rec,
        ];
        return $this->render('Modules/Store/view_item', $data);
    }

    public function submitItem(): mixed
    {
        $info     = $this->request->getPost();
        $imageIds = $this->request->getPost('image_id') ?? [];
        $id       = (int) ($info['id'] ?? 0);

        $rules = [
            'category_id'      => 'required|integer',
            'name'             => 'required|trim',
            'code'             => 'required|trim',
            'quantity'         => 'required|trim',
            'price'            => 'required|numeric',
            'discount'         => 'required|numeric',
            'discounted_price' => 'required|numeric',
            'description'      => 'required|trim',
            'status'           => 'required|in_list[0,1]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setStatusCode(400)
                ->setJSON(['status' => false, 'message' => implode(' ', $this->validator->getErrors())]);
        }

        $insertImages = [];
        $updateImages = [];
        $files        = $this->request->getFiles();

        if (!empty($files['images'])) {
            foreach ($files['images'] as $sortId => $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move(ROOTPATH . 'public/' . $this->uploadPath, $newName);
                    $uploaded = $this->uploadPath . $newName;

                    $existingId = (int) ($imageIds[$sortId] ?? 0);
                    if ($existingId > 0) {
                        $updateImages[] = ['id' => $existingId, 'image' => $uploaded];
                    } else {
                        $insertImages[] = ['sort_id' => $sortId, 'image' => $uploaded];
                    }
                }
            }
        }

        if (!$id && empty($insertImages)) {
            return $this->response->setStatusCode(400)
                ->setJSON(['status' => false, 'message' => 'Image is required for new item']);
        }

        unset($info['id'], $info['image_id']);
        $rs     = $this->storeModel->saveItem($info, $id, $insertImages, $updateImages);
        $action = $id ? 'updated' : 'added';

        return $this->response->setJSON([
            'status'  => $rs,
            'message' => $rs ? "Item {$action} successfully!" : 'Failed to save item, please try again',
        ]);
    }

    public function changeItemStatus(): mixed
    {
        if (!$this->request->isAJAX()) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $id     = (int) $this->request->getPost('id');
        $status = $this->request->getPost('status');

        if (!in_array($status, ['0', '1'], true)) {
            return $this->response->setStatusCode(400)
                ->setJSON(['status' => false, 'message' => 'Invalid status value']);
        }

        $updated = $this->storeModel->updateItemStatus($id, $status);
        return $this->response->setJSON([
            'status'  => $updated,
            'message' => $updated ? 'Status updated successfully' : 'Failed to update status',
        ]);
    }

    public function deleteItem(): mixed
    {
        if (!$this->request->isAJAX()) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $id = (int) $this->request->getPost('id');
        if (!$id) {
            return $this->response->setStatusCode(400)
                ->setJSON(['status' => false, 'message' => 'Invalid item ID']);
        }

        $deleted = $this->storeModel->deleteItem($id);
        return $this->response->setJSON([
            'status'  => $deleted,
            'message' => $deleted ? 'Item deleted successfully' : 'Failed to delete item',
        ]);
    }

    public function deleteImage(): mixed
    {
        if (!$this->request->isAJAX()) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $id      = (int) $this->request->getPost('id');
        $deleted = $this->storeModel->deleteImage($id);

        return $this->response->setJSON([
            'status'  => $deleted,
            'message' => $deleted ? 'Image deleted successfully' : 'Failed to delete image',
        ]);
    }
}