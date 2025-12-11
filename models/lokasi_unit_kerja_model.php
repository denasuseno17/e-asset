<?php

/* 	
 * author : Dena Agus Suseno 
 * last edited : 12.12.03 - 16.21
 */

class lokasi_unit_kerja_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_unit_kerja_cabang';
    private $table2 = 'hr_ref_cabang';
    private $table3 = 'hr_ref_unit_kerja';

    private function data($condition = array()) {
        $this->db->select('a.*, b.nama_cabang, c.nama_unit_kerja');
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', 'a.kd_cabang = b.kd_cabang', 'inner');
        $this->db->join($this->table3 . ' c', 'a.kd_unit_kerja = c.kd_unit_kerja', 'inner');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.id'] = $id;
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
        $nama_cabang = $this->input->post('nama_cabang');
        $nama_unit = $this->input->post('nama_unit');

        if (!empty($nama_cabang))
            $condition['a.kd_cabang'] = $nama_cabang;
        if (!empty($nama_unit))
            $condition['a.kd_unit_kerja'] = $nama_unit;

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.id');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->id;
			
			$action = '';
			if ($this->access_right->otoritas('edit')) 
				$action = anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('lokasi_unit_kerja/edit/' . $id))) . ' ';
            if ($this->access_right->otoritas('delete')) 
				$action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('lokasi_unit_kerja/delete/' . $id)));

            $rows[] = array(
                'nama_cabang' =>  $value->nama_cabang,
                'nama_unit_kerja' =>  $value->nama_unit_kerja,
                'aksi' => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function data_table_unit() {
        // Filtering
        $condition = array();
        $kode = $this->input->post('kode');

        if (!empty($kode)) {
            $condition['a.kd_cabang'] = $kode;
        }

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.kd_cabang');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->id;

            $action = anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('lokasi_unit_kerja/edit/' . $id))) . ' ';
            $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('lokasi_unit_kerja/delete/' . $id)));

            $rows[] = array(
                'nama_cabang' => $value->nama_cabang,
                'nama_unit_kerja' => $value->nama_unit_kerja,
                'aksi' => $action
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }
    
    public function options_cabang($default = '--Pilih Nama Cabang--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->nama_cabang] = $row->kd_cabang . ' - ' . $row->nama_cabang;
        }
        return $options;
    }
    
    public function options_unit($default = '--Pilih Nama Unit Kerja--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->nama_unit_kerja] = '[ ' . $row->kd_unit_kerja . ' ] ' . $row->nama_unit_kerja;
        }
        return $options;
    }

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('id' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('id' => $id));
    }

}

?>