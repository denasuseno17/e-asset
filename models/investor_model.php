<?php

/* 	author : Dena Agus Suseno 
  last edited : 12.12.03 - 16.15
 */

class investor_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'gt_investor'; //Table Utama

    private function data($condition = array()) {
        $this->db->from($this->table . ' a');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.id_investor'] = $id;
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
            $condition["(  LOWER(a.nama_investor) ILIKE " . " '%" . strtolower($kata_kunci) . "%' )"] = null;
        }

     

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.id_investor');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->id_investor;

            $action = anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn transparant', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('investor/edit/' . $id))) . ' ';
            $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn transparant', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('investor/delete/' . $id)));

            $rows[] = array(
              
                'nama_investor' => $value->nama_investor,
                'aksi' => $action
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function options($default = '--Pilih Investor--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->id_investor] = $row->nama_investor;
        }
        return $options;
    }



    # Added by : Candra, Oct 8 2014 09.31
    # Untuk controller referensi_mbt_model, karena method yang diatas (options) error, field 'id_investor' tidak ditemukan



    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('id_investor' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('id_investor' => $id));
    }

}

?>