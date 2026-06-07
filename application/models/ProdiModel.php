<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ProdiModel extends CI_Model {

    private $table = 'prodi';

    public function getAll()
    {
        return $this->db->get($this->table)->result_array();
    }

    public function getById($id)
    {
        return $this->db
            ->where('prodi_id', $id)
            ->get($this->table)
            ->row_array();
    }
}