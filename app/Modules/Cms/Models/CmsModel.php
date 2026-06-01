<?php

namespace App\Modules\Cms\Models;

use CodeIgniter\Model;

class CmsModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function getAll(): array
    {
        return $this->db->table('cms_content')->get()->getResultArray();
    }

    public function getById(int $id): ?array
    {
        return $this->db->table('cms_content')->where('id', $id)->get()->getRowArray();
    }

    public function getByTitle(string $title): ?array
    {
        return $this->db->table('cms_content')
            ->where('title', $title)
            ->where('status', '1')
            ->get()
            ->getRowArray();
    }

    public function getByTitles(array $titles): ?array
    {
        return $this->db->table('cms_content')
            ->whereIn('title', $titles)
            ->where('status', '1')
            ->get()
            ->getRowArray();
    }

    public function updateSetting(int $id, array $params): bool
    {
        return $this->db->table('cms_content')
            ->where('id', $id)
            ->update([
                'title'       => $params['title'],
                'description' => $params['description'],
            ]);
    }
}
