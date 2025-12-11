<?php

/* 	author : Dena Agus Suseno 
 */

class kcp_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_kcp';  //Table Utama
    private $table2 = 'hr_cabang';
    
    private function data($condition = array()) {
        $this->db->select('a.*,b.nama_cabang_bjb');
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', 'a.kd_cabang_bjb = b.kd_cabang_bjb', 'left');
        $this->db->where_condition($condition);

        return $this->db;
    }


    private function data_kcp($condition = array()) {
        $this->db->select('kd_kcp,nama_kcp');
        $this->db->from($this->table);
        $this->db->where_condition($condition);
        $this->db->order_by('kd_kcp');
        return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.kd_kcp'] = $id;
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
        $nama_kcp = $this->input->post('nama_kcp');
        $nama_cabang = $this->input->post('nama_cabang');
        //print_debug($nama_kcp);

        if (!empty($nama_kcp))
            $condition['a.kd_kcp'] = $nama_kcp;

        if (!empty($nama_cabang))
            $condition['a.kd_cabang_bjb'] = $nama_cabang;

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.kd_kcp');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->kd_kcp;
			 
			$action = '';
			if ($this->access_right->otoritas('edit')) 
            $action = anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('kcp/edit/' . $id))) . ' ';
			if ($this->access_right->otoritas('delete')) 
            $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('kcp/delete/' . $id)));

            $rows[] = array(
                'kd_kcp' => $value->kd_kcp,
                'nama_kcp' => $value->nama_kcp,
                'alamat' => $value->alamat,
                'telp' => $value->telp,
                'fax' => $value->fax,
                'nama_kanwil' => $value->nama_cabang_bjb,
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
            $options[$row->kd_kcp] = $row->nama_kanwil;
        }
        return $options;
    }
    
    public function options_pengguna($default = '--Pilih Nama Pengguna--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_kcp] = $row->nama_kcp;
        }
        return $options;
    }

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('kd_kcp' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('kd_kcp' => $id));
    }

    public function options_kcp($default = '--Semua Penempatan--', $key = '') {
        $data = $this->data_kcp()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_kcp] =  $row->kd_kcp . ' - ' . $row->nama_kcp;
        }

        return $options;
    }  

}

?>