<?php

class klasifikasi_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_klasifikasi_jabatan';

    private function data($condition = array()) {
        $this->db->from($this->table);
        $this->db->where($condition);

        return $this->db;
    }
    
    public function get_by_id($id, $id_jabatan = '') {
        if (empty($id_jabatan))
            $condition['kd_klasifikasi'] = $id;
        else
            $condition['kd_klasifikasi'] = $id_jabatan;

        $this->data($condition);
        return $this->db->get();
    }

    public function get_data($condition = array()) {
        $this->data($condition);
        return $this->db->get();
    }

    public function options($default = '--Pilih Klasifikasi--', $key = '') {
        $this->db->order_by("kd_klasifikasi");
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_klasifikasi] = $row->nama_klasifikasi;
        }
        return $options;
    }
    
    public function options_jabatan($default = '--Pilih Jabatan--', $key = '') {
        $this->db->order_by("nama_jabatan asc");
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_jabatan] = $row->nama_jabatan;
        }
        return $options;
    }
    
    public function optionspengurus($default = '--Pilih Jabatan--', $key = '') {
        //$this->db->where("kd_jabatan like '%DR%' OR kd_jabatan like '%KD%'");
        //$this->db->order_by('kd_jabatan', 'DESC');
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_jabatan] = $row->nama_jabatan;
        }
        return $options;
    }

}