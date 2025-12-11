<?php

/* 	author : Dena Agus Suseno 
  last edited : 18.12.03 - 18.39
 */

class keluarga_status_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_keluarga_status';

    private function data($condition = array()) {
        $this->db->from($this->table . ' a');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.keluarga_status_id'] = $id;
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

        if (!empty($kata_kunci))
            $condition['OR']['LOWER(a.keluarga_status) LIKE' . " '%" . strtolower($kata_kunci) . "%'"] = null;

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.keluarga_status_id');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->keluarga_status_id;

            $action = anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn transparant', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('keluarga_status/edit/' . $id))) . ' ';
            $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn transparant', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('keluarga_status/delete/' . $id)));

            $rows[] = array(
                'keluarga_status' => $value->keluarga_status,
                'st_tunjangan_kesehatan' => hgenerator::tf($value->st_tunjangan_kesehatan),
                'aksi' => $action
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function options($default = '--Pilih Keluarga Status--', $key = '', $condition = array()) {
        $data = $this->data($condition)->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->keluarga_status_id] = $row->keluarga_status;
        }
        return $options;
    }

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('keluarga_status_id' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('keluarga_status_id' => $id));
    }

    //added by Nisa
    public function get_all() {
        $hasil = array();
        $query = $this->db->get($this->table);
        foreach ($query->result() as $data) {
            $hasil[] = $data;
        }
        return $hasil;
    }

}

?>