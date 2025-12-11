<?php

/* 	author : Dena Agus Suseno 
  last edited : 18.12.03 - 18.39
 */

class wilayah_hukum_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_wilayah_hukum';

    private function data($condition = array()) {
        $this->db->from($this->table . ' a');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.wilkum_id'] = $id;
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
            $condition['OR']['LOWER(a.nama_wilkum) LIKE' . " '%" . strtolower($kata_kunci) . "%'"] = null;

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.wilkum_id');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->wilkum_id;

            $action = anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn transparant', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('wilayah_hukum/edit/' . $id))) . ' ';
            $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn transparant', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('wilayah_hukum/delete/' . $id)));

            $rows[] = array(
                'nama_wilkum' => $value->nama_wilkum,
                //'st_tunjangan_kesehatan' => hgenerator::tf($value->st_tunjangan_kesehatan),
                'aksi' => $action
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function options($default = '--Pilih Wilayah Hukum--', $key = '', $condition = array()) {
        $data = $this->data($condition)->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->wilkum_id] = $row->nama_wilkum;
        }
        return $options;
    }

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('wilkum_id' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('wilkum_id' => $id));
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