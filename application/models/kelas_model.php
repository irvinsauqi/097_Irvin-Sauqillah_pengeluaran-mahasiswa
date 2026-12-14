<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelas_model extends CI_Model {

    public function get_all()
    {
        // Join ke angkatan agar daftar kelas menampilkan tahun angkatannya.
        return $this->db->select('kelas.*, angkatan.tahun')
            ->from('kelas')->join('angkatan', 'angkatan.id = kelas.angkatan_id')
            ->order_by('angkatan.tahun', 'ASC')->order_by('kelas.nama_kelas', 'ASC')
            ->get()->result();
    }

    public function get($id)
    {
        return $this->db->get_where('kelas', array('id' => $id))->row();
    }

    public function insert($data)
    {
        return $this->db->insert('kelas', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('kelas', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('kelas');
    }

    public function count_all()
    {
        return $this->db->count_all('kelas');
    }
}