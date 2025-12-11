<?php

/* 	author : Dena Agus Suseno 
  last edited : 12.12.03 - 16.31
 */

class jabatan_level_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_jabatan_level';
    private $table2 = 'hr_level_grade';
    private $table3 = 'hr_grade';

    private function data($condition = array()) {
        $this->db->select('a.*, b.nama_level_grade,c.nama_grade,c.kd_grade');
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', 'a.kd_level_grade = b.kd_level_grade', 'left');
        $this->db->join($this->table3 . ' c', 'b.kd_grade = c.kd_grade', 'left');
        $this->db->where_condition($condition);
        return $this->db;
    }

    private function data2($condition = array()) {
        $this->db->select('a.*, b.nama_level_grade,c.nama_grade,c.kd_grade');
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', 'a.kd_level_grade = b.kd_level_grade', 'left');
        $this->db->join($this->table3 . ' c', 'b.kd_grade = c.kd_grade', 'left');
        $this->db->where_condition($condition);
        $this->db->order_by('c.kd_grade');
        return $this->db;
    }


    public function get_by_id($id) {
        $condition['a.kd_level_jabatan'] = $id;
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
        $nama_level_jabatan= $this->input->post('nama_level_jabatan');
        $grade = $this->input->post('grade');

        if (!empty($nama_level_jabatan))
            $condition['a.kd_level_jabatan'] = $nama_level_jabatan;
        if (!empty($grade))
            $condition['b.kd_grade'] = $grade;

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.kd_level_jabatan');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();
        
        foreach ($data->result() as $value) {
            
            $id = $value->kd_level_jabatan;
            $action = '';
            if ($this->access_right->otoritas('edit'))
                $action = anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn transparant btn-tooltip btn-small', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('jabatan_level/edit/' . $id))) . ' ';

            if ($this->access_right->otoritas('delete'))
                $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn transparant btn-tooltip btn-small', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('jabatan_level/delete/' . $id)));

            $rows[] = array(
                'nama_level_jabatan'    => $value->nama_level_jabatan,
                'nama_grade'         => $value->nama_grade,
                'nama_level_grade'         => $value->nama_level_grade,
                
                'aksi'          => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function options_pangkat($default = '--Pilih Nama Pangkat--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->keterangan] = '[ ' . $row->kd_level . ' ] ' . $row->keterangan;
        }
        return $options;
    }

    public function options_jabatan($default = '--Pilih Nama Jabatan--', $key = '') {
        $data = $this->data2()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_level_jabatan] = '[ Grade ' . $row->nama_grade . ' ] '.'[ Level Grade ' . $row->nama_level_grade . ' ] ' . $row->nama_level_jabatan;
        }
        return $options;
    }
    
    public function options_level_with_condition($condition = array(), $default = '--Pilih Pangkat--', $key = '') {
        $data = $this->data($condition)->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_level] = '[ ' . $row->kd_level . ' ] ' . $row->keterangan;
        }
        return $options;
    }

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('kd_level_jabatan' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('kd_level_jabatan' => $id));
    }

}

?>