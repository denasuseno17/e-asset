<?php

/* 	author : Dena Agus Suseno 
  last edited : 12.12.03 - 16.15
 */

class type_kendaraan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'gt_type'; //Table Utama
    private $table2 = 'gt_merk';
    
    
    private function data($condition = array()) {
        $this->db->from($this->table . ' a');
        $this->db->where_condition($condition);
        $this->db->join($this->table2 . ' b', 'a.kd_merk = b.kd_merk', 'left');
        
        return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.kd_type'] = $id;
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
       
        $select_merk = $this->input->post('select_merk');
        
        if (!empty($kata_kunci)) {
            $condition["(  LOWER(a.nama_type) ILIKE " . " '%" . strtolower($kata_kunci) . "%' )"] = null;
        }

        if (!empty($select_merk)) {

                $condition["a.kd_merk"] = $select_merk;
        }     

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.kd_type');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->kd_type;

            $action = anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn transparant', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('type_kendaraan/edit/' . $id))) . ' ';
            $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn transparant', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('type_kendaraan/delete/' . $id)));

            $rows[] = array(
              
                'nama_type' => $value->nama_type,
                'nama_merk' => $value->nama_merk,
                'aksi' => $action
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function options($default = '--Pilih Type Kendaraan--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_type] = $row->nama_type;
        }
        return $options;
    }



    # Added by : Candra, Oct 8 2014 09.31
    # Untuk controller referensi_mbt_model, karena method yang diatas (options) error, field 'kd_type' tidak ditemukan



    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('kd_type' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('kd_type' => $id));
    }

}

?>