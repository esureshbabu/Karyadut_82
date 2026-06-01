<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\BaseAdminController;

class AjaxController extends BaseAdminController
{
    private array $tableMap = [
        1  => 'customers',
        2  => 'services',
        3  => 'vendors',
        4  => 'taxes',
        5  => 'coupons',
        6  => 'cities',
        7  => 'main_units',
        8  => 'sub_units',
        9  => 'drivers',
        10 => 'area_managers',
        11 => 'help_support',
        12 => 'packages',
        13 => 'banners',
        14 => 'add_on',
        15 => 'admins',
        16 => 'roles',
        17 => 'cloth_size',
        18 => 'slides',
        19 => 'subcategory',
        20 => 'laundry_charges',
        21 => 'pickup_boys',
        22 => 'service_groups',
        23 => 'store_categories',
    ];

    public function changeStatus(): mixed
    {
        $val   = $this->request->getPost('val');
        $id    = $this->request->getPost('id');
        $table = $this->request->getPost('table');

        if (!isset($val) || empty($id) || empty($table)) {
            return $this->response->setJSON(['status' => false, 'message' => 'Invalid request']);
        }

        $tableName = is_numeric($table)
            ? ($this->tableMap[(int) $table] ?? null)
            : $table;

        if (!$tableName || !in_array($tableName, array_values($this->tableMap))) {
            return $this->response->setJSON(['status' => false, 'message' => 'Invalid table']);
        }

        $db     = \Config\Database::connect();
        $result = $db->table($tableName)
            ->where('id', $id)
            ->update(['status' => $val]);
        
        return $this->response->setJSON([
            'status'  => $result,
            'message' => $result ? 'Updated successfully' : 'Failed to update',
        ]);
    }
}