<?php

/* 	author : Dena Agus Suseno 
 */

class cabang_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_cabang';  //Table Utama
    private $table2 = 'hr_kanwil';
    
    private function data($condition = array()) {
        $this->db->select('a.*,b.nama_kanwil');
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', 'a.kd_kanwil = b.kd_kanwil', 'left');
        $this->db->where_condition($condition);

        return $this->db;
    }


    private function data_kanwil($condition = array()) {
        $this->db->select('kd_cabang_bjb,nama_cabang_bjb');
        $this->db->from($this->table);
        $this->db->where_condition($condition);
        $this->db->order_by('kd_cabang_bjb');
        return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.kd_cabang_bjb'] = $id;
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
        $nama_kanwil = $this->input->post('nama_kanwil');
        
        if (!empty($nama_cabang))
            $condition['a.kd_cabang_bjb'] = $nama_cabang;

        if (!empty($nama_kanwil))
            $condition['a.kd_kanwil'] = $nama_kanwil;
        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.kd_cabang_bjb');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->kd_cabang_bjb;
			 
			$action = '';
			if ($this->access_right->otoritas('edit')) 
            $action = anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('cabang/edit/' . $id))) . ' ';
			if ($this->access_right->otoritas('delete')) 
            $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('cabang/delete/' . $id)));

            $rows[] = array(
                'kd_cabang_bjb' => $value->kd_cabang_bjb,
                'nama_cabang_bjb' => $value->nama_cabang_bjb,
                'alamat' => $value->alamat,
                'telp' => $value->telp,
                'fax' => $value->fax,
                'nama_kanwil' => $value->nama_kanwil,
                'aksi' => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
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
            $options[$row->kd_cabang_bjb] = $row->nama_kanwil;
        }
        return $options;
    }
    
    public function options_pengguna($default = '--Pilih Nama Pengguna--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_cabang_bjb] = $row->nama_cabang_bjb;
        }
        return $options;
    }

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('kd_cabang_bjb' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('kd_cabang_bjb' => $id));
    }

    public function options_cabang($default = '--Semua Cabang--', $key = '') {
        $data = $this->data_kanwil()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_cabang_bjb] =  $row->kd_cabang_bjb . ' - ' . $row->nama_cabang_bjb;
        }

        return $options;
    }  

    public function options_cabang_nama($default = '--Semua Cabang--', $key = '') {
        $data = $this->data_kanwil()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->nama_cabang_bjb] =  $row->kd_cabang_bjb . ' - ' .$row->nama_cabang_bjb;
        }



        return $options;
    }  

}

?>