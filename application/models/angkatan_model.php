<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Angkatan_model extends CI_Model {

    public function get_all()
    {
        return $this->db->order_by('tahun', 'ASC')->get('angkatan')->result();
    }

    public function get($id)
    {
        return $this->db->get_where('angkatan', array('id' => $id))->row();
    }

    public function insert($data)
    {
        return $this->db->insert('angkatan', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('angkatan', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('angkatan');
    }

    public function count_all()
    {
        return $this->db->count_all('angkatan');
    }
}