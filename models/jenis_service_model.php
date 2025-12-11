<?php

/* 	author : Dena Agus Suseno 
  last edited : 12.12.03 - 16.15
 */

class jenis_service_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'gt_jenis_service'; //Table Utama

    private function data($condition = array()) {
        $this->db->from($this->table . ' a');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.id_jenis_service'] = $id;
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
        $kata_kunci = $this->input->post('kata_kunci');
       

        if (!empty($kata_kunci)) {
            $condition["(  LOWER(a.nama_service) ILIKE " . " '%" . strtolower($kata_kunci) . "%' )"] = null;
        }

     

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.id_jenis_service');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->id_jenis_service;

            $action = anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn transparant', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('jenis_service/edit/' . $id))) . ' ';
            $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn transparant', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('jenis_service/delete/' . $id)));

            $rows[] = array(
              
                'nama_service' => $value->nama_service,
                'aksi' => $action
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function options($default = '--Pilih Jenis Service--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->id_jenis_service] = $row->nama_service;
        }
        return $options;
    }



    # Added by : Candra, Oct 8 2014 09.31
    # Untuk controller referensi_mbt_model, karena method yang diatas (options) error, field 'id_jenis_service' tidak ditemukan



    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('id_jenis_service' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('id_jenis_service' => $id));
    }

}

?>