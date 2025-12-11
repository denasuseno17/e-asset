<?php

/* 	author : Dena Agus Suseno 
  last edited : 12.12.03 - 13.38
 */

class level_grade_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_level_grade';  //Table Utama
    private $table2 = 'hr_grade';

    private function data($condition = array()) {
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', 'a.kd_grade = b.kd_grade', 'left');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.kd_level_grade'] = $id;
        $this->data($condition);
        return $this->db->get();
    }

    public function get_data($condition = array()) {
        $this->data($condition);
        $this->db->order_by('a.kd_level_grade');
        return $this->db->get();
    }

    public function data_table() {
        // Filtering
        $condition = array();
        $nama_grade = $this->input->post('nama_grade');

        if (!empty($nama_grade))
            $condition['b.nama_grade'] = $nama_grade;

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.kd_level_grade');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->kd_level_grade;
			 
			$action = '';
			if ($this->access_right->otoritas('edit')) 
            $action = anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('level_grade/edit/' . $id))) . ' ';
			if ($this->access_right->otoritas('delete')) 
            $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('level_grade/delete/' . $id)));

            $rows[] = array(
                'nama_level_grade' => $value->nama_level_grade,
                'nama_grade' => $value->nama_grade,
                'aksi' => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function options($default = '--Pilih Provinsi--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_level_grade] = $row->nama_grade;
        }
        return $options;
    }
    
    public function options_grade($default = '--Pilih Nama Grade--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->nama_grade] = $row->nama_grade;
        }
        return $options;
    }
    
    public function options_level_grade($default = '--Pilih Level Grade--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->nama_level_grade] = $row->nama_level_grade;
        }
        return $options;
    }
    

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('kd_level_grade' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('kd_level_grade' => $id));
    }

}

?>