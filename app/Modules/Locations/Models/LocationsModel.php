<?php

namespace App\Modules\Locations\Models;

use CodeIgniter\Model;

class LocationsModel extends Model
{
    protected $db;
    protected string $now;

    public function __construct()
    {
        parent::__construct();
        $this->db  = \Config\Database::connect();
        $this->now = date('Y-m-d H:i:s');
    }

    // -------------------------------------------------------
    // CITIES
    // -------------------------------------------------------
    public function getCities(): array
    {
        return $this->db->table('cities')
            ->select('cities.*')
            ->orderBy('cities.sort_order', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getCity(int $id): ?object
    {
        return $this->db->table('cities')
            ->where('id', $id)
            ->get()
            ->getRow();
    }

    public function submitCity(array $params): bool
    {
        $data = [
            'city'       => $params['city'],
            'alias_city' => $params['alias_city'],
            'latitude'   => $params['latitude'],
            'longitude'  => $params['longitude'],
            'status'     => $params['status'],
            'created_at' => $this->now
        ];
        return $this->db->table('cities')->insert($data);
    }

    public function updateCity(int $id, array $params): bool
    {
        $data = [
            'city'       => $params['city'],
            'alias_city' => $params['alias_city'],
            'latitude'   => $params['latitude'],
            'longitude'  => $params['longitude'],
            'status'     => $params['status'],
            'updated_at' => $this->now
        ];
        return $this->db->table('cities')->where('id', $id)->update($data);
    }

    public function deleteCity(int $id): bool
    {
        return $this->db->table('cities')->where('id', $id)->delete();
    }

    public function checkCity(string $city): bool
    {
        return $this->db->table('cities')->where('city', $city)->countAllResults() === 0;
    }

    public function checkCityWithId(string $city, int $cityId): bool
    {
        return $this->db->table('cities')
            ->where('city', $city)
            ->where('id !=', $cityId)
            ->countAllResults() === 0;
    }

    public function changeCityOrder(int $id, int $order): int
    {
        $this->db->table('cities')->where('id', $id)->update(['sort_order' => $order]);
        return $this->db->affectedRows();
    }

    // -------------------------------------------------------
    // MAIN UNITS
    // -------------------------------------------------------
    public function getMainUnits(): array
    {
        return $this->db->table('main_units')
            ->select('main_units.*, cities.city')
            ->join('cities', 'cities.id = main_units.city_id')
            ->orderBy('main_units.id', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getMainUnit(int $id): ?object
    {
        return $this->db->table('main_units')
            ->select('main_units.*, cities.city')
            ->join('cities', 'cities.id = main_units.city_id')
            ->where('main_units.id', $id)
            ->get()
            ->getRow();
    }

    public function getMainUnitsByCityId(int $cityId): array
    {
        return $this->db->table('main_units')
            ->where('city_id', $cityId)
            ->where('status', 1)
            ->orderBy('unit_name', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getAllMainUnits(int $cityId = 0): array
    {
        $builder = $this->db->table('main_units as m')
            ->select('m.id, m.unit_name, m.city_id');
        if ($cityId) {
            $builder->where('m.city_id', $cityId);
        }
        return $builder->get()->getResultArray();
    }

    public function submitMainUnit(array $params): bool
    {
        $params['unit_name'] = $params['unit'] ?? $params['unit_name'];
        unset($params['unit']);
        $params['created_at'] = $this->now;

        try {
            $this->db->transBegin();
            $this->db->table('main_units')->insert($params);
            if (!$this->db->affectedRows()) throw new \Exception('Insert failed');
            $this->db->transCommit();
            return true;
        } catch (\Exception $e) {
            $this->db->transRollback();
            return false;
        }
    }

    public function updateMainUnit(int $id, array $params): bool
    {
        return $this->db->table('main_units')->where('id', $id)->update($params);
    }

    public function checkUnit(string $unitName): bool
    {
        return $this->db->table('main_units')
            ->where('unit_name', $unitName)
            ->countAllResults() === 0;
    }

    public function checkMainUnitWithId(string $unit, int $unitId): bool
    {
        return $this->db->table('main_units')
            ->where('unit_name', $unit)
            ->where('id !=', $unitId)
            ->countAllResults() === 0;
    }

    // -------------------------------------------------------
    // SUB UNITS
    // -------------------------------------------------------
    public function getSubUnits(): array
    {
        return $this->db->table('sub_units')
            ->select('sub_units.*, cities.city, main_units.unit_name as main_unit')
            ->join('cities', 'cities.id = sub_units.city_id')
            ->join('main_units', 'main_units.id = sub_units.main_unit_id')
            ->orderBy('main_units.id', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getSubUnit(int $id): ?object
    {
        return $this->db->table('sub_units')
            ->select('sub_units.*, cities.city, main_units.unit_name as main_unit')
            ->join('cities', 'cities.id = sub_units.city_id')
            ->join('main_units', 'main_units.id = sub_units.main_unit_id')
            ->where('sub_units.id', $id)
            ->get()
            ->getRow();
    }

    public function submitSubUnit(array $params): bool
    {
        $params['unit_name'] = $params['unit'] ?? $params['unit_name'];
        unset($params['unit']);
        $params['created_at'] = $this->now;

        try {
            $this->db->transBegin();
            $this->db->table('sub_units')->insert($params);
            if (!$this->db->affectedRows()) throw new \Exception('Insert failed');
            $this->db->transCommit();
            return true;
        } catch (\Exception $e) {
            $this->db->transRollback();
            return false;
        }
    }

    public function updateSubUnit(int $id, array $params): bool
    {
        return $this->db->table('sub_units')->where('id', $id)->update($params);
    }

    public function checkSubUnit(string $unitName): bool
    {
        return $this->db->table('sub_units')
            ->where('unit_name', $unitName)
            ->countAllResults() === 0;
    }

    public function checkSubUnitWithId(string $unit, int $unitId): bool
    {
        return $this->db->table('sub_units')
            ->where('unit_name', $unit)
            ->where('id !=', $unitId)
            ->countAllResults() === 0;
    }
}