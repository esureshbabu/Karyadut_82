<?php

namespace App\Modules\Admins\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function getModulesList(): array
    {
        $modules  = $this->db->query("SELECT * FROM modules WHERE status='1' ORDER BY order_no ASC")->getResultArray();
        $response = [];

        foreach ($modules as $module) {
            $pages = $this->db->query("SELECT page_id, page_name, subfunction_id FROM pages
                                       WHERE module_id = {$module['module_id']} AND status IN ('0','1')")->getResultArray();
            $response[] = [
                'module_id'   => $module['module_id'],
                'module_name' => $module['alias_name'],
                'pages'       => $pages,
            ];
        }

        return $response;
    }

    public function getRoles(): array
    {
        $builder = $this->db->table('roles')->where('status', 1)->orderBy('id', 'ASC');

        if (session()->get('role_id') == 1) {
            $builder->where('id !=', 1);
        }

        return $builder->get()->getResultArray();
    }

    public function saveRole(array $params): int
    {
        $data = [
            'name'               => $params['name'],
            'module_permissions' => $params['module_permissions'],
            'page_permissions'   => $params['page_permissions'],
            'status'             => 1,
            'created_at'         => date('Y-m-d H:i:s'),
        ];
        $this->db->table('roles')->insert($data);
        return $this->db->insertID();
    }

    public function getRoleEdit(int $id): ?object
    {
        return $this->db->table('roles')->where('id', $id)->get()->getRow();
    }

    public function updateRole(int $id, array $params): bool
    {
        $this->db->table('roles')->where('id', $id)->update([
            'name'               => $params['name'],
            'module_permissions' => $params['module_permissions'],
            'page_permissions'   => $params['page_permissions'],
        ]);
        return true;
    }

    public function getAdmins(): array
    {
        return $this->db->table('admins as ad')
            ->select('ad.fname, ad.lname, ad.email, ad.phone, ad.role_id, ad.id, ad.status, ad.created_at, ad.picture, r.name')
            ->join('roles as r', 'r.id = ad.role_id', 'left')
            ->get()
            ->getResultArray();
    }

    public function submitAdmins(array $params): bool
    {
        $user = [
            'role_id'     => $params['role_id'],
            'fname'       => $params['fname'],
            'lname'       => $params['lname'],
            'email'       => $params['email'],
            'phone'       => $params['phone'],
            'status'      => $params['status'],
            'nationality' => $params['nationality'],
            'dialcode'    => $params['dialcode'],
            'password'    => sha1($params['password']),
            'picture'     => $params['picture'],
            'created_at'  => date('Y-m-d H:i:s'),
        ];

        try {
            $this->db->transBegin();
            $this->db->table('admins')->insert($user);
            if (!$this->db->affectedRows()) throw new \Exception('Insert failed');
            $this->db->transCommit();
            return true;
        } catch (\Exception $e) {
            $this->db->transRollback();
            return false;
        }
    }

    public function getUserEdit(int $id): ?object
    {
        return $this->db->table('admins')->where('id', $id)->get()->getRow();
    }

    public function updateUser(int $id, array $params): bool
    {
        $user = [
            'role_id'     => $params['role_id'],
            'fname'       => $params['fname'],
            'lname'       => $params['lname'],
            'email'       => $params['email'],
            'phone'       => $params['phone'],
            'status'      => $params['status'],
            'nationality' => $params['nationality'],
            'dialcode'    => $params['dialcode'],
            'updated_at'  => date('Y-m-d H:i:s'),
        ];

        if (isset($params['picture'])) {
            $user['picture'] = $params['picture'];
        }

        try {
            $this->db->transBegin();
            $this->db->table('admins')->where('id', $id)->update($user);
            $this->db->transCommit();
            return true;
        } catch (\Exception $e) {
            $this->db->transRollback();
            return false;
        }
    }

    public function changePassword(int $id, string $password): bool
    {
        return $this->db->table('admins')
            ->where('id', $id)
            ->update(['password' => sha1($password)]);
    }

    public function checkEmailID(string $email): int
    {
        return $this->db->table('admins')->where('email', $email)->countAllResults() == 0 ? 200 : 404;
    }

    public function checkPhone(string $phone): int
    {
        return $this->db->table('admins')->where('phone', $phone)->countAllResults() == 0 ? 200 : 404;
    }
}