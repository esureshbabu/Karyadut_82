<?php

namespace App\Modules\Cms\Models;

use CodeIgniter\Model;

class ServicesModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    // -------------------------------------------------------
    // CATEGORIES (services table)
    // -------------------------------------------------------
    public function getServices(): array
    {
        $services = $this->db->table('services as s')
            ->select('s.*, g.group_name')
            ->join('service_groups as g', 'g.id = s.group_id', 'left')
            ->orderBy('s.sort_order', 'ASC')
            ->get()
            ->getResultArray();

        if (empty($services)) return [];

        $categoryIds = array_column($services, 'id');
        $categories  = $this->db->table('category_subcategory')
            ->select('category_subcategory.category_id, subcategory.name')
            ->join('subcategory', 'subcategory.id = category_subcategory.subcategory_id')
            ->whereIn('category_id', $categoryIds)
            ->get()
            ->getResultArray();

        foreach ($services as &$service) {
            $tmp = '';
            foreach ($categories as $cat) {
                if ($cat['category_id'] == $service['id']) {
                    $tmp .= '<span class="badge label-success">' . esc($cat['name']) . '</span>&nbsp;';
                }
            }
            $service['subcategories'] = $tmp;
        }

        return $services;
    }

    public function getService(int $id): ?object
    {
        return $this->db->table('services as s')
            ->select('s.*, g.group_name')
            ->join('service_groups as g', 'g.id = s.group_id', 'left')
            ->where('s.id', $id)
            ->get()
            ->getRow();
    }

    public function submitService(array $params): bool
    {
        $image = $params['picture'] ?? '';

        $service = [
            'name'         => $params['sname'],
            'alias_name'   => $params['alias_name'],
            'group_id'     => $params['group'],
            'photo'        => $image,
            'features'     => $params['features'],
            'status'       => $params['status'],
            'upload_image' => $params['upload_image'],
            'cdt'          => date('Y-m-d H:i:s'),
        ];

        try {
            $this->db->transBegin();
            $this->db->table('services')->insert($service);
            $insertId = $this->db->insertID();

            if (!$this->db->affectedRows()) throw new \Exception('Insert failed');

            if (!empty($params['subcategory'])) {
                $insert = [];
                foreach ($params['subcategory'] as $subId) {
                    $insert[] = [
                        'category_id'   => $insertId,
                        'subcategory_id'=> $subId,
                        'status'        => 1,
                        'created_at'    => date('Y-m-d H:i:s'),
                        'updated_at'    => date('Y-m-d H:i:s'),
                    ];
                }
                $this->db->table('category_subcategory')->insertBatch($insert);
            }

            $this->db->transCommit();
            return true;
        } catch (\Exception $e) {
            $this->db->transRollback();
            return false;
        }
    }

    public function updateService(int $id, array $params): bool
    {
        $service = [
            'name'         => $params['sname'],
            'alias_name'   => $params['alias_name'],
            'group_id'     => $params['group'],
            'features'     => $params['features'],
            'status'       => $params['status'],
            'upload_image' => $params['upload_image'],
        ];

        if (!empty($params['picture'])) {
            $service['photo'] = $params['picture'];
        }

        try {
            $this->db->transBegin();
            $this->db->table('services')->where('id', $id)->update($service);

            $selectedSub = $this->selectedSubcategory($id);

            if (empty($params['subcategory'])) {
                $this->db->table('category_subcategory')->where('category_id', $id)->delete();
            } else {
                if (count($selectedSub) > 0) {
                    $this->db->table('category_subcategory')
                        ->where('category_id', $id)
                        ->whereNotIn('subcategory_id', $params['subcategory'])
                        ->delete();
                }

                $selectedIds = array_column($selectedSub, 'subcategory_id');
                $newSubs     = array_values(array_diff($params['subcategory'], $selectedIds));

                if (!empty($newSubs)) {
                    $insert = [];
                    foreach ($newSubs as $subId) {
                        $insert[] = [
                            'category_id'   => $id,
                            'subcategory_id'=> $subId,
                            'status'        => 1,
                            'created_at'    => date('Y-m-d H:i:s'),
                            'updated_at'    => date('Y-m-d H:i:s'),
                        ];
                    }
                    $this->db->table('category_subcategory')->insertBatch($insert);
                }
            }

            $this->db->transCommit();
            return true;
        } catch (\Exception $e) {
            $this->db->transRollback();
            return false;
        }
    }

    public function selectedSubcategory(int $id): array
    {
        return $this->db->table('category_subcategory')
            ->select('category_subcategory.*, subcategory.name as service_name')
            ->join('subcategory', 'subcategory.id = category_subcategory.subcategory_id')
            ->where('category_id', $id)
            ->get()
            ->getResultArray();
    }

    public function subcategory(): array
    {
        return $this->db->table('subcategory')->where('status', 1)->get()->getResultArray();
    }

    // -------------------------------------------------------
    // SUBCATEGORIES (subcategory table)
    // -------------------------------------------------------
    public function getSubservices(int $id = 0): array
    {
        $builder = $this->db->table('subcategory')->orderBy('id', 'DESC');
        if ($id) $builder->where('id', $id);
        return $builder->get()->getResultArray();
    }

    public function submitSubservice(array $params): bool
    {
        $service = [
            'name'         => $params['sname'],
            'alias_name'   => $params['alias_name'],
            'photo'        => $params['picture'] ?? '',
            'features'     => $params['features'],
            'status'       => $params['status'],
            'upload_image' => $params['upload_image'],
            'cdt'          => date('Y-m-d H:i:s'),
        ];

        try {
            $this->db->transBegin();
            $this->db->table('subcategory')->insert($service);
            if (!$this->db->affectedRows()) throw new \Exception('Insert failed');
            $this->db->transCommit();
            return true;
        } catch (\Exception $e) {
            $this->db->transRollback();
            return false;
        }
    }

    public function updateSubservice(int $id, array $params): bool
    {
        $service = [
            'name'         => $params['sname'],
            'alias_name'   => $params['alias_name'],
            'features'     => $params['features'],
            'status'       => $params['status'],
            'upload_image' => $params['upload_image'],
        ];

        if (!empty($params['picture'])) {
            $service['photo'] = $params['picture'];
        }

        try {
            $this->db->transBegin();
            $this->db->table('subcategory')->where('id', $id)->update($service);
            $this->db->transCommit();
            return true;
        } catch (\Exception $e) {
            $this->db->transRollback();
            return false;
        }
    }

    // -------------------------------------------------------
    // SERVICE GROUPS
    // -------------------------------------------------------
    public function getServiceGroups(string $status = ''): array
    {
        $builder = $this->db->table('service_groups')->orderBy('sort_order', 'ASC');
        if ($status !== '') $builder->where('status', $status);
        return $builder->get()->getResultArray();
    }

    public function getServiceGroup(int $id): ?object
    {
        return $this->db->table('service_groups')->where('id', $id)->get()->getRow();
    }

    public function submitServiceGroup(array $data, int $id = 0): bool
    {
        $now = date('Y-m-d H:i:s');
        if ($id) {
            $data['updated_at'] = $now;
            return $this->db->table('service_groups')->where('id', $id)->update($data);
        }
        $data['created_at'] = $now;
        return $this->db->table('service_groups')->insert($data);
    }

    public function changeOrder(int $id, int $order): int
    {
        $this->db->table('services')->where('id', $id)->update(['sort_order' => $order]);
        return $this->db->affectedRows();
    }

    public function changeGroupOrder(int $id, int $order): int
    {
        $this->db->table('service_groups')->where('id', $id)->update(['sort_order' => $order]);
        return $this->db->affectedRows();
    }

    public function changeUploadImage(int $id, string $val, int $table): bool
    {
        $tableName = match ($table) {
            2  => 'services',
            19 => 'subcategory',
            default => null,
        };

        if (!$tableName) return false;

        return $this->db->table($tableName)
            ->where('id', $id)
            ->update(['upload_image' => $val]);
    }

    public function isNameExists(string $name, string $table = 'services', int $ignoreId = 0): int
    {
        $tableName = match ($table) {
            'subcategory' => 'subcategory',
            default       => 'services',
        };

        $builder = $this->db->table($tableName)->where('name', $name);

        if ($ignoreId > 0) {
            $builder->where('id !=', $ignoreId);
        }

        return $builder->countAllResults();
    }
}
