<?php

/* 	
 * author : Dena Agus Suseno
 * last edited : 13.12.03 - 17.43
 */

class lokasi_penempatan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
	private $table = 'hr_pegawai';
    private $table2 = 'hr_ref_cabang';
    

    private function data($condition = array()) {
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', 'a.kd_cabang_penempatan = b.kd_cabang', 'left');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.nik'] = $id;
        $this->data($condition);
        return $this->db->get();
    }

    public function get_data($condition = array()) {
        $this->data($condition);
        $this->db->order_by('a.nik');
        return $this->db->get();
    }

   /* public function data_table() {
        // Filtering
        $condition = array();
        $kata_kunci = $this->input->post('kata_kunci');

        if (!empty($kata_kunci)) {
            $condition['OR']['LOWER(a.kd_cabang) LIKE ' . " '%" . strtolower($kata_kunci) . "%'"] = null;
            $condition['OR']['LOWER(a.nama_cabang) LIKE ' . " '%" . strtolower($kata_kunci) . "%'"] = null;
            $condition['OR']['LOWER(b.nama_kota) LIKE ' . " '%" . strtolower($kata_kunci) . "%'"] = null;
        }

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.kd_cabang');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->kd_cabang;

            $action = anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('lokasi_kerja/edit/' . $id))) . ' ';
            $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('lokasi_kerja/delete/' . $id)));

            $rows[] = array(
                'kd_cabang' => $value->kd_cabang,
                'nama_cabang' => $value->nama_cabang,
                'kd_kota' => $value->nama_kota,
                'aksi' => $action
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }*/

    /*public function data_table_struktur() {
        // Filtering
        $condition = array();
        $kata_kunci = $this->input->post('kata_kunci');

        if (!empty($kata_kunci)) {
            $condition['OR']['LOWER(a.kd_cabang) LIKE ' . " '%" . strtolower($kata_kunci) . "%'"] = null;
            $condition['OR']['LOWER(a.nama_cabang) LIKE ' . " '%" . strtolower($kata_kunci) . "%'"] = null;
            $condition['OR']['LOWER(b.nama_kota) LIKE ' . " '%" . strtolower($kata_kunci) . "%'"] = null;
        }

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.kd_cabang');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->kd_cabang;

            $action = anchor('struktur_organisasi/struk/' . $id, '<i class="icon-inbox"></i>', array('id' => 'button-unitkerja-' . $id, 'class' => 'btn'));

            $rows[] = array(
                'nama_cabang' => $value->nama_cabang,
                'lokasi_penempatan' => $value->lokasi_penempatan,
                'aksi' => $action
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }*/

    public function options($default = '--Pilih Lokasi Penempatan--', $key = '') {
        $data = $this->get_data();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_cabang] = $row->kd_cabang . ' - ' . $row->nama_cabang;
        }
        return $options;
    }

    public function options_by_user($default = '--Pilih Area--', $key = '') {
        $data = $this->get_data();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_cabang] = $row->kd_cabang . ' - ' . $row->nama_cabang;
        }
        return $options;
    }
    
    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('nik' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('nik' => $id));
    }

}

?>