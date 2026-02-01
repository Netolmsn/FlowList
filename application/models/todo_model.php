<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Todo_model extends CI_Model {

    private $table = 'todos';

    public function list_by_user($user_id)
    {
        return $this->db->where('user_id', $user_id)
                        ->order_by('created_at', 'DESC')
                        ->get($this->table)
                        ->result();
    }

    public function find($id, $user_id)
    {
        return $this->db->where(['id' => $id, 'user_id' => $user_id])->get($this->table)->row();
    }

    public function create($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->insert($this->table, $data);
    }

    public function update_item($id, $user_id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->where(['id' => $id, 'user_id' => $user_id])->update($this->table, $data);
    }

    public function delete_item($id, $user_id)
    {
        return $this->db->where(['id' => $id, 'user_id' => $user_id])->delete($this->table);
    }
}
