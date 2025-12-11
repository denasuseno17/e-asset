<?php

/* 	author : Dena Agus Suseno 
 */

class pengguna_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->db2 = $this->load->database('second', TRUE);
    }

    public $limit;
    public $offset;
    private $table = 'hr_pengguna';  //Table Utama

    private function data($condition = array()) {
        $this->db2->from($this->table . ' a');
        $this->db2->where_condition($condition);

        return $this->db2;
    }


    private function data_pengguna($condition = array()) {
            $status = '(';
            $status .= "kd_unit_kerja = '003' ";
            $status .= "or kd_unit_kerja ='009'";
            $status .= ')';
            $condition[$status] = NULL;

        $this->db2->select('kd_pengguna,nama_pengguna');
        $this->db2->from($this->table);
        $this->db2->where_condition($condition);
        $this->db2->order_by('kd_pengguna');
        return $this->db2;
    }

    public function get_by_id($id) {
        $condition['a.kd_pengguna'] = $id;
        $this->data($condition);
        return $this->db2->get();
    }

    public function get_data($condition = array()) {
        $this->data($condition);
        return $this->db2->get();
    }

    public function data_table() {
        // Filtering
        $condition = array();
        $nama_pengguna = $this->input->post('nama_pengguna');

        if (!empty($nama_pengguna))
            $condition['a.kd_pengguna'] = $nama_pengguna;

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db2->order_by('a.kd_pengguna');
        $this->db2->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->kd_pengguna;
			 
            $action = '';
            $action .= anchor(null, '<i class="icon-zoom-in"></i>', array('id' => 'button-detail-' . $id, 'class' => 'btn transparant btn-tooltip btn-small', 'title' => 'Lihat History', 'onclick' => 'drildown(this.id)', 'rel' => $id, 'parent' => 'mytable', 'data-source' => base_url('pengguna/detail/' . $id))) . ' ';
			
			if ($this->access_right->otoritas('edit')) 
            $action .= anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('pengguna/edit/' . $id))) . ' ';
			if ($this->access_right->otoritas('delete')) 
            $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('pengguna/delete/' . $id)));

            $rows[] = array(
                'primary_key' => $id,
                'nama_pengguna' => $value->nama_pengguna,
                'aksi' => '<div style="min-width:120px;">' . $action . '</div>'
                
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function options($default = '--Pilih Pengguna--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_pengguna] = $row->nama_pengguna;
        }
        return $options;
    }
    
    public function options_pengguna($default = '--Pilih Nama Pengguna--', $key = '') {
        $condition['is_active'] = 't';
        $data = $this->data_pengguna($condition)->get();
        
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_pengguna] =  $row->kd_pengguna . ' - ' .$row->nama_pengguna;
        }
        return $options;
    }

    public function create($data) {
        return $this->db2->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db2->update($this->table, $data, array('kd_pengguna' => $id));
    }

    public function delete($id) {
        return $this->db2->delete($this->table, array('kd_pengguna' => $id));
    }

    public function options_lokasi($default = '--Semua Pengguna--', $key = '') {
        $data = $this->data_pengguna()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_pengguna] =  $row->kd_pengguna . ' - ' . $row->nama_pengguna;
        }

        return $options;
    }  

    public function parsing_data() {
        // Filtering
        $condition = array();

        // List Data
        $this->db2->order_by('kd_pengguna');
        $data = $this->data($condition)->get();

        $rows = array();
        

        foreach ($data->result() as $value) {
            $parent_id = !empty($value->kd_parent) ? $value->kd_parent : 0;
            $rows[$parent_id][$value->kd_pengguna] = array(
                'kd_pengguna' => $value->kd_pengguna,
                'nama_pengguna' => $value->nama_pengguna,
                'kd_parent' => $value->kd_parent
            );
        }
        return $rows;
    }


    public function get_by_id_detail($id) {
        $condition['a.kd_pengguna'] = $id;
        $this->data($condition);
        return $this->db2->get();
    }

    public function get_detail_view($id) {        
        return $this->db2->query("select * from hr_pengguna  ")->result();
    } 

}

?>