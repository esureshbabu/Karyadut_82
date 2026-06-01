<?php

namespace App\Modules\Cms\Models;

use CodeIgniter\Model;

class SlidesModel extends Model
{
    protected $table      = 'slides';
    protected $primaryKey = 'id';
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function getAll(): array
    {
        return $this->db->table('slides')->orderBy('id', 'DESC')->get()->getResultArray();
    }

    public function getById(int $id): ?object
    {
        return $this->db->table('slides')->where('id', $id)->get()->getRow();
    }

    public function addSlide(array $data): bool
    {
        return $this->db->table('slides')->insert($data);
    }

    public function updateSlide(int $id, array $data): bool
    {
        return $this->db->table('slides')->where('id', $id)->update($data);
    }

    public function deleteSlide(int $id): bool
    {
        return $this->db->table('slides')->where('id', $id)->delete();
    }

    public function getSliderLabel(int $type): string
    {
        $labels = [
            1 => 'Customer',
            2 => 'Vendor',
            3 => 'Laundry',
            4 => 'Customer Footer',
            5 => 'Vendor Footer',
            6 => 'Store',
        ];
        return $labels[$type] ?? 'Unknown';
    }
}