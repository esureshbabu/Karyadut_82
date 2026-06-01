<?php

namespace App\Models\Auth;

use CodeIgniter\Model;

class AuthModel extends Model
{
    protected $table      = 'admins';
    protected $primaryKey = 'id';

    public function dbLogin(array $params): bool
    {
        // SHA1 password like CI3
        $result = $this->db->table('admins')
            ->select('id as admin_id, role_id, city_id, main_unit_id, sub_unit_id, fname, lname, email, phone, dialcode, picture, address, nationality, document, type, status, created_at')
            ->where('email',    $params['email'])
            ->where('password', sha1($params['password']))
            ->where('status',   '1')
            ->get()
            ->getRowArray();

        if (!$result) {
            return false;
        }

        $session_data = [];

        // Get role permissions
        $role = $this->db->table('roles')
            ->where('id', $result['role_id'])
            ->get()
            ->getRowArray();

        if ($role) {
            if ($result['type'] == 0) {
                $session_data['module_permission'] = explode(',', $role['module_permissions']);
                if (!empty($role['page_permissions'])) {
                    $session_data['page_permission'] = explode(',', $role['page_permissions']);
                }
            }
        }

        // Log the login
        $this->db->table('admin_logins')->insert([
            'admin_id'     => $result['admin_id'],
            'last_login'   => date('d-m-Y h:i:s'),
            'string_login' => date('F dS, Y'),
        ]);

        $result['last_login'] = date('F dS, Y');

        // Set session
        $session = session();
        $session->set($session_data);
        $session->set($result);
        $session->set('per_page', 5);
        $session->set('isLoggedIn', true);

        return true;
    }

    public function resetPassword(array $post): string
    {
        $admin = $this->db->table('admins')
            ->where('email', $post['email'])
            ->get()
            ->getRowArray();

        if ($admin) {
            return json_encode(['status' => true, 'message' => 'OTP sent']);
        }
        return json_encode(['status' => false, 'message' => 'Email not found']);
    }

    public function savePassword(array $post): bool
    {
        return $this->db->table('admins')
            ->where('email', $post['email'])
            ->update(['password' => sha1($post['password'])]);
    }
}