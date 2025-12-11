<?php

/* 	author : Dena Agus Suseno 
  last edited : 12.12.03 - 13.38
 */

class ref_wilayah_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_ref_sektor';  //Table Utama

    private function data($condition = array()) {
        $this->db->from($this->table . ' a');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.kd_sektor'] = $id;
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
        $nama_provinsi = $this->input->post('nama_sektor');

        if (!empty($nama_provinsi))
            $condition['a.nama_sektor'] = $nama_provinsi;

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.kd_sektor');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->kd_sektor;
			 
			$action = '';
			if ($this->access_right->otoritas('edit')) 
            $action = anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('ref_wilayah/edit/' . $id))) . ' ';
			if ($this->access_right->otoritas('delete')) 
            $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('ref_wilayah/delete/' . $id)));

            $rows[] = array(
                'nama_sektor' => $value->nama_sektor,
                'umk' => hgenerator::rupiah($value->umk),
                'fee' => hgenerator::rupiah($value->fee),
                'aksi' => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function options($default = '--Pilih Sektor--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_sektor] = $row->nama_sektor;
        }
        return $options;
    }
    
    public function options_sektor($default = '--Pilih Nama Sektor--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->nama_sektor] = $row->nama_sektor;
        }
        return $options;
    }

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('kd_sektor' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('kd_sektor' => $id));
    }

}

?>