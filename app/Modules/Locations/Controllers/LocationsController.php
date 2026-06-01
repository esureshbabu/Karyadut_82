<?php

namespace App\Modules\Locations\Controllers;

use App\Controllers\Admin\BaseAdminController;
use App\Modules\Locations\Models\LocationsModel;

class LocationsController extends BaseAdminController
{
    protected LocationsModel $locationsModel;

    public function __construct()
    {
        parent::__construct();
        $this->locationsModel = new LocationsModel();
    }

    public function index(): mixed
    {
        return $this->cities();
    }

    // -------------------------------------------------------
    // CITIES
    // -------------------------------------------------------
    public function cities(): mixed
    {
        $data = [
            'title'        => 'City List',
            'mainpage'     => 'locations',
            'mainpage_title'=> 'Cities',
            'datatables'   => true,
            'changeStatus' => true,
            'cities'       => $this->locationsModel->getCities(),
        ];
        return $this->render('Modules/Locations/cities', $data);
    }

    public function addCity(): mixed
    {
        $data = [
            'title'    => 'Add City',
            'mainpage' => 'locations',
            'mainpage_title'=> 'Cities',
            'city'     => null,
        ];
        return $this->render('Modules/Locations/form_city', $data);
    }

    public function editCity(int $id): mixed
    {
        $city = $this->locationsModel->getCity($id);
        if (!$city) {
            session()->setFlashdata('error', 'City not found');
            return redirect()->to(base_url('admin/locations'));
        }

        $data = [
            'title'    => 'Edit City',
            'mainpage' => 'locations',
            'mainpage_title'=> 'Cities',
            'city'     => $city,
        ];
        return $this->render('Modules/Locations/form_city', $data);
    }

    public function viewCity(int $id): mixed
    {
        $city = $this->locationsModel->getCity($id);
        if (!$city) {
            session()->setFlashdata('error', 'City not found');
            return redirect()->to(base_url('admin/locations'));
        }

        $data = [
            'title'    => 'View City',
            'mainpage' => 'locations',
            'mainpage_title'=> 'Cities',
            'city'     => $city,
        ];
        return $this->render('Modules/Locations/view_city', $data);
    }

    public function submitCity(): mixed
    {
        $post = $this->request->getPost();
        $id   = (int) ($post['id'] ?? 0);

        $rules = ['city' => 'required', 'status' => 'required'];

        if (!$id) {
            $rules['city'] .= '|is_unique[cities.city]';
        }

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->to($id
                ? base_url('admin/locations/edit_city/' . $id)
                : base_url('admin/locations/add_city'));
        }

        if ($id) {
            if (!$this->locationsModel->checkCityWithId($post['city'], $id)) {
                session()->setFlashdata('error', $post['city'] . ' city is already added!');
                return redirect()->to(base_url('admin/locations/edit_city/' . $id));
            }
            $rs = $this->locationsModel->updateCity($id, $post);
            $msg = $rs ? 'City updated successfully!' : 'Failed to update, please try again!';
        } else {
            $rs  = $this->locationsModel->submitCity($post);
            $msg = $rs ? 'City added successfully!' : 'Failed to add, please try again!';
        }

        session()->setFlashdata($rs ? 'success' : 'error', $msg);
        return redirect()->to($id
            ? base_url('admin/locations/edit_city/' . $id)
            : base_url('admin/locations/add_city'));
    }

    public function deleteCity(int $id): mixed
    {
        $rs = $this->locationsModel->deleteCity($id);
        session()->setFlashdata(
            $rs ? 'success' : 'error',
            $rs ? 'City deleted successfully!' : 'Failed to delete, please try again!'
        );
        return redirect()->to(base_url('admin/locations'));
    }

    public function changeCityOrder(): mixed
    {
        $id    = (int) $this->request->getPost('id');
        $order = (int) $this->request->getPost('order');
        if ($id && isset($order)) {
            $this->locationsModel->changeCityOrder($id, $order);
        }
        return $this->response->setJSON(['status' => true]);
    }

    // -------------------------------------------------------
    // AJAX — for dropdowns
    // -------------------------------------------------------
    public function getMainUnitsAjax(int $cityId): mixed
    {
        $units = $this->locationsModel->getMainUnitsByCityId($cityId);
        $out   = "<option value=''>Select Main Unit</option>";
        foreach ($units as $val) {
            $out .= "<option value='{$val['id']}'>{$val['unit_name']}</option>";
        }
        return $this->response->setBody($out);
    }

    public function checkCity(): mixed
    {
        $city = $this->request->getPost('city');
        return $this->response->setBody($this->locationsModel->checkCity($city) ? 'true' : 'false');
    }

    public function checkCityWithId(): mixed
    {
        $city   = $this->request->getPost('city');
        $cityId = (int) $this->request->getPost('city_id');
        return $this->response->setBody($this->locationsModel->checkCityWithId($city, $cityId) ? 'true' : 'false');
    }

    public function checkUnit(): mixed
    {
        $unit = $this->request->getPost('unit');
        return $this->response->setBody($this->locationsModel->checkUnit($unit) ? 'true' : 'false');
    }

    public function checkMainUnitWithId(): mixed
    {
        $unit   = $this->request->getPost('unit');
        $unitId = (int) $this->request->getPost('unit_id');
        return $this->response->setBody($this->locationsModel->checkMainUnitWithId($unit, $unitId) ? 'true' : 'false');
    }

    public function checkSubUnit(): mixed
    {
        $unit = $this->request->getPost('unit');
        return $this->response->setBody($this->locationsModel->checkSubUnit($unit) ? 'true' : 'false');
    }

    public function checkSubUnitWithId(): mixed
    {
        $unit   = $this->request->getPost('unit');
        $unitId = (int) $this->request->getPost('unit_id');
        return $this->response->setBody($this->locationsModel->checkSubUnitWithId($unit, $unitId) ? 'true' : 'false');
    }

    // -------------------------------------------------------
    // MAIN UNITS
    // -------------------------------------------------------
    public function mainUnits(): mixed
    {
        $data = [
            'title'        => 'Main Units List',
            'mainpage'     => 'locations',
            'subpage'      => 'main units',
            'datatables'   => true,
            'changeStatus' => true,
            'main_units'   => $this->locationsModel->getMainUnits(),
        ];
        return $this->render('Modules/Locations/main_units', $data);
    }

    public function addMainUnit(): mixed
    {
        $data = [
            'title'    => 'Add Main Unit',
            'mainpage' => 'locations',
            'subpage'  => 'add main unit',
            'select2'  => true,
            'cities'   => $this->locationsModel->getCities(),
            'unit'     => null,
        ];
        return $this->render('Modules/Locations/form_main_unit', $data);
    }

    public function editMainUnit(int $id): mixed
    {
        $unit = $this->locationsModel->getMainUnit($id);
        if (!$unit) {
            session()->setFlashdata('error', 'Main unit not found');
            return redirect()->to(base_url('admin/locations/main_units'));
        }

        $data = [
            'title'    => 'Edit Main Unit',
            'mainpage' => 'locations',
            'subpage'  => 'edit main unit',
            'cities'   => $this->locationsModel->getCities(),
            'unit'     => $unit,
        ];
        return $this->render('Modules/Locations/form_main_unit', $data);
    }

    public function viewMainUnit(int $id): mixed
    {
        $unit = $this->locationsModel->getMainUnit($id);
        if (!$unit) {
            session()->setFlashdata('error', 'Main unit not found');
            return redirect()->to(base_url('admin/locations/main_units'));
        }

        $data = [
            'title'    => 'View Main Unit',
            'mainpage' => 'locations',
            'unit'     => $unit,
        ];
        return $this->render('Modules/Locations/view_main_unit', $data);
    }

    public function submitMainUnit(): mixed
    {
        $post = $this->request->getPost();
        $id   = (int) ($post['id'] ?? 0);

        $rules = [
            'city_id'    => 'required',
            'unit'       => 'required|min_length[3]',
            'latitude'   => 'required',
            'longitude'  => 'required',
            'status'     => 'required',
            'description'=> 'required',
            'alias_name' => 'required',
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->to($id
                ? base_url('admin/locations/edit_main_unit/' . $id)
                : base_url('admin/locations/add_main_unit'));
        }

        if ($id) {
            if (!$this->locationsModel->checkMainUnitWithId($post['unit'], $id)) {
                session()->setFlashdata('error', $post['unit'] . ' unit is already added!');
                return redirect()->to(base_url('admin/locations/edit_main_unit/' . $id));
            }
            $post['unit_name'] = $post['unit'];
            unset($post['unit'], $post['id']);
            $rs  = $this->locationsModel->updateMainUnit($id, $post);
            $msg = $rs ? 'Main unit updated successfully!' : 'Failed to update, please try again!';
        } else {
            $rs  = $this->locationsModel->submitMainUnit($post);
            $msg = $rs ? 'Main unit added successfully!' : 'Failed to add, please try again!';
        }

        session()->setFlashdata($rs ? 'success' : 'error', $msg);
        return redirect()->to($id
            ? base_url('admin/locations/edit_main_unit/' . $id)
            : base_url('admin/locations/add_main_unit'));
    }

    // -------------------------------------------------------
    // SUB UNITS
    // -------------------------------------------------------
    public function subUnits(): mixed
    {
        $data = [
            'title'        => 'Sub Units List',
            'mainpage'     => 'locations',
            'subpage'      => 'sub units',
            'datatables'   => true,
            'changeStatus' => true,
            'sub_units'    => $this->locationsModel->getSubUnits(),
        ];
        return $this->render('Modules/Locations/sub_units', $data);
    }

    public function addSubUnit(): mixed
    {
        $data = [
            'title'    => 'Add Sub Unit',
            'mainpage' => 'locations',
            'subpage'  => 'add sub unit',
            'select2'  => true,
            'cities'   => $this->locationsModel->getCities(),
            'unit'     => null,
            'main_units' => [],
        ];
        return $this->render('Modules/Locations/form_sub_unit', $data);
    }

    public function editSubUnit(int $id): mixed
    {
        $unit = $this->locationsModel->getSubUnit($id);
        if (!$unit) {
            session()->setFlashdata('error', 'Sub unit not found');
            return redirect()->to(base_url('admin/locations/sub_units'));
        }

        $data = [
            'title'      => 'Edit Sub Unit',
            'mainpage'   => 'locations',
            'subpage'    => 'edit sub unit',
            'cities'     => $this->locationsModel->getCities(),
            'unit'       => $unit,
            'main_units' => $this->locationsModel->getAllMainUnits((int) $unit->city_id),
        ];
        return $this->render('Modules/Locations/form_sub_unit', $data);
    }

    public function viewSubUnit(int $id): mixed
    {
        $unit = $this->locationsModel->getSubUnit($id);
        if (!$unit) {
            session()->setFlashdata('error', 'Sub unit not found');
            return redirect()->to(base_url('admin/locations/sub_units'));
        }

        $data = [
            'title'    => 'View Sub Unit',
            'mainpage' => 'locations',
            'unit'     => $unit,
        ];
        return $this->render('Modules/Locations/view_sub_unit', $data);
    }

    public function submitSubUnit(): mixed
    {
        $post = $this->request->getPost();
        $id   = (int) ($post['id'] ?? 0);

        $rules = [
            'city_id'     => 'required',
            'main_unit_id'=> 'required',
            'unit'        => 'required|min_length[3]',
            'latitude'    => 'required',
            'longitude'   => 'required',
            'status'      => 'required',
            'description' => 'required',
            'alias_name'  => 'required',
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->to($id
                ? base_url('admin/locations/edit_sub_unit/' . $id)
                : base_url('admin/locations/add_sub_unit'));
        }

        if ($id) {
            if (!$this->locationsModel->checkSubUnitWithId($post['unit'], $id)) {
                session()->setFlashdata('error', $post['unit'] . ' sub unit is already added!');
                return redirect()->to(base_url('admin/locations/edit_sub_unit/' . $id));
            }
            $post['unit_name'] = $post['unit'];
            unset($post['unit'], $post['id']);
            $rs  = $this->locationsModel->updateSubUnit($id, $post);
            $msg = $rs ? 'Sub unit updated successfully!' : 'Failed to update, please try again!';
        } else {
            $rs  = $this->locationsModel->submitSubUnit($post);
            $msg = $rs ? 'Sub unit added successfully!' : 'Failed to add, please try again!';
        }

        session()->setFlashdata($rs ? 'success' : 'error', $msg);
        return redirect()->to($id
            ? base_url('admin/locations/edit_sub_unit/' . $id)
            : base_url('admin/locations/add_sub_unit'));
    }
}