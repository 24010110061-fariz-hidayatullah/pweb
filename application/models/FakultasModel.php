<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class FakultasModel extends CI_Model
{
    private $table = 'fakultas';

    public function getAll()
    {
        return $this->db->get($this->table)->result_array();
    }

    public function getById($id)
    {
        return $this->db
            ->where('fakultas_id', $id)
            ->get($this->table)
            ->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('fakultas_id', $id)
            ->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db
            ->where('fakultas_id', $id)
            ->delete($this->table);
    }
}