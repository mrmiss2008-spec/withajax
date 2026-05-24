<?php
class User_model extends CI_Model
{
    private $table = 'users';

    public function getUsers()
    {
        return $this->db
            ->order_by('id', 'DESC')
            ->get($this->table)
            ->result();
    }

    public function insertUser($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function getUser($id)
    {
        return $this->db
            ->where('id', $id)
            ->get($this->table)
            ->row();
    }

    public function updateUser($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update($this->table, $data);
    }

    public function deleteUser($id)
    {
        return $this->db
            ->where('id', $id)
            ->delete($this->table);
    }
}