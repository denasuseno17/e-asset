<?php

/* 	
 * author : Dena Agus Suseno
 * last edited : 15.12.03 - 02.11
 */

class unit_kerja_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_ref_unit_kerja';

    private function data($condition = array()) {
        $this->db->from($this->table . ' a');
        //if (is_array($condition) && count($condition) > 0) {
            $this->db->where_condition($condition);
        //}
 	    return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.kd_unit_kerja'] = $id;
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
        $kode_unit = $this->input->post('kode_unit');
        $nama_unit = $this->input->post('nama_unit');
        $status = $this->input->post('status');

        if (!empty($kode_unit))
            $condition['a.kd_unit_kerja'] = $kode_unit;
        if (!empty($nama_unit))
            $condition['a.nama_unit_kerja'] = $nama_unit;
        
        if (!empty($status)) {
            $condition['a.is_active'] = $status;
        }

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.kd_unit_kerja', 'ASC');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->kd_unit_kerja;
			$action = '';
			if ($this->access_right->otoritas('edit')) 
				$action = anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('unit_kerja/edit/' . $id))) . ' ';
            if ($this->access_right->otoritas('delete')) 
				$action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('unit_kerja/delete/' . $id)));

            $rows[] = array(
                'kd_unit_kerja' => $value->kd_unit_kerja,
                'nama_unit_kerja' => $value->nama_unit_kerja,
                'is_active' => !empty($value->is_active) ? hgenerator::st_active($value->is_active) : '-',
                
                'aksi' => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function options($default = '--Pilih Unit Kerja--', $key = '') {
        $data = $this->data(array('is_active' => 't'))->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;
        foreach ($data->result() as $row) {
            $options[$row->kd_unit_kerja] =  $row->kd_unit_kerja . ' - ' . $row->nama_unit_kerja;
        }
        return $options;
    }

    public function options_for_master($default = '--Pilih Unit Kerja--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;
        foreach ($data->result() as $row) {
            $options[$row->kd_unit_kerja] = $row->nama_unit_kerja;
        }
        return $options;
    }
    
    public function nama_unit_sdm(){
        $id = $this->session->userdata('kd_unit_kerja');
	$abc_unit = $this->get_by_id($id)->result_array();
	$nama_unit_kerja  = $abc_unit[0]['nama_unit_kerja'];
        return $nama_unit_kerja ;
    }
    
    public function options_kode($default = '--Pilih Kode Unit Kerja--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_unit_kerja] = $row->kd_unit_kerja;
        }
        return $options;
    }



    
    public function options_nama($default = '--Pilih Nama Unit Kerja--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->nama_unit_kerja] = $row->nama_unit_kerja;
        }
        return $options;
    }

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('kd_unit_kerja' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('kd_unit_kerja' => $id));
    }

}