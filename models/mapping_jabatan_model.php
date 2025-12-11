<?php

/* 	author : Dena Agus Suseno 
  last edited : 12.12.03 - 17.22
 */

class mapping_jabatan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_mapping_jabatan';
    private $table2 = 'hr_ref_jabatan';
    private $table3 = 'hr_ref_cabang';

    private function data($condition = array()) {
        $this->db->select('a.*,b.nama_jabatan,c.nama_cabang');
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', 'a.kd_jabatan = b.kd_jabatan', 'left');
        $this->db->join($this->table3 . ' c', 'a.kd_cabang = c.kd_cabang', 'left');
        $this->db->where_condition($condition);
        return $this->db;
    }

    private function data2($condition = array()) {
        $this->db->select('a.*');
        $this->db->from($this->table3 . ' a');
        $this->db->where_condition($condition);
        return $this->db;
    }


    public function get_by_id($id, $id_jabatan = '') {
        if (empty($id_jabatan))
            $condition['a.id_mapping_role'] = $id;
        else
            $condition['a.id_mapping_role'] = $id_jabatan;

        $this->data($condition);
        return $this->db->get();
    }

    public function get_data($condition = array()) {
        $this->data($condition);
        return $this->db->get();
    }

    public function data_table() {
        // Filtering
        $condition = array();
        $nama_jabatan = $this->input->post('nama_jabatan');
        $kelompok_jabatan = $this->input->post('kelompok_jabatan');
        $status = $this->input->post('status');

        if (!empty($nama_jabatan))
            $condition['a.nama_jabatan'] = $nama_jabatan;
        if (!empty($kelompok_jabatan))
            $condition['b.nama_kelompok_jabatan'] = $kelompok_jabatan;

        if (!empty($status)) {
            $condition['a.is_active'] = $status;
        }

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.id_mapping_role');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->id_jabatan;

            $action = '';
            if ($this->access_right->otoritas('edit'))
                $action .= anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('referensi_jabatan/edit/' . $id))) . ' ';
            if ($this->access_right->otoritas('delete'))
                $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('referensi_jabatan/delete/' . $id)));

            $rows[] = array(
                'kd_jabatan' => $value->kd_jabatan,
                'nama_jabatan' => $value->nama_jabatan,
                'kd_kelompok_jabatan' => !empty($value->nama_kelompok_jabatan) ? $value->nama_kelompok_jabatan : '-',
                'id_jenis_jabatan' => !empty($value->id_jenis_jabatan) ? hgenerator::kelompok_jabatan($value->id_jenis_jabatan) : '-',
                'is_active' => !empty($value->is_active) ? hgenerator::st_active($value->is_active) : '-',
                'aksi' => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function options($default = '--Pilih Jabatan--', $key = '', $condition = array('a.is_active' => 't')) {
        $data = $this->data($condition)->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_jabatan] = (($row->id_jenis_jabatan <> null) ? $row->nama_jabatan . ' ( ' . hgenerator::kelompok_jabatan($row->id_jenis_jabatan) . ' )' : $row->nama_jabatan);
        }
        return $options;
    }

    public function options_for_master($default = '--Pilih Jabatan--', $key = '', $condition = array()) {
        $data = $this->data($condition)->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_jabatan] = (($row->id_jenis_jabatan <> null) ? $row->nama_jabatan . ' ( ' . hgenerator::kelompok_jabatan($row->id_jenis_jabatan) . ' )' : $row->nama_jabatan);
        }
        return $options;
    }

    public function options_nama($default = '--Pilih Nama Jabatan--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->nama_jabatan] = $row->nama_jabatan;
        }
        return $options;
    }

    public function options_kelompok($default = '--Pilih Kelompok Jabatan--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        foreach ($data->result() as $row) {
            $options[$row->nama_kelompok_jabatan] = $row->nama_kelompok_jabatan;
        }

        if (!empty($default))
            $options[$key] = $default;

        return $options;
    }
    
    public function options_klasifikasi($default = '--Pilih Klasifikasi Jabatan--', $key = '') {
        $data = $this->data2()->get();
        $options = array();

        foreach ($data->result() as $row) {
            $options[$row->kd_klasifikasi] = $row->nama_klasifikasi;
        }

        if (!empty($default))
            $options[$key] = $default;

        return $options;
    }    

    public function options_with_condition($condition = array(), $default = '--Pilih Jabatan--', $key = '') {
        $options = array();
        $data = $this->get_data($condition);

        if (!empty($default))
            $option[$key] = $default;

        foreach ($data->result() as $value) {
            $option[$value->kd_jabatan] = $value->nama_jabatan;
        }
        return $option;
    }

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('id_jabatan' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('id_jabatan' => $id));
    }

}
