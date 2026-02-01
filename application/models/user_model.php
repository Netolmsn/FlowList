<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    private $table = 'users';

    public function create($data)
    {
        if (empty($data['password'])) {
            return false;
        }
        $insert = [
            'name' => $data['name'],
            'email' => strtolower(trim($data['email'])),
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
        ];
        return $this->db->insert($this->table, $insert);
    }

    public function find_by_email($email)
    {
        return $this->db->where('email', strtolower(trim($email)))->get($this->table)->row();
    }

    public function find($id)
    {
        return $this->db->where('id', $id)->get($this->table)->row();
    }

    public function verify_credentials($email, $password)
    {
        $user = $this->find_by_email($email);
        if ($user && password_verify($password, $user->password_hash)) {
            return $user;
        }
        return false;
    }
}
