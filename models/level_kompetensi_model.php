<?php

class level_kompetensi_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_level_kompetensi'; //Table Utama
    private $table2 = 'hr_kompetensi'; //Table Utama
    public $id_kompetensi; 
    
    private function data($condition = array()) {
        $this->db->select('a.*, b.nama_kompetensi, b.deskripsi, b.kode, b.kd_bidang');
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', 'a.id_kompetensi = b.id_kompetensi');

        $this->db->where_condition($condition);

        return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.id_level_kompetensi'] = $id;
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
        $condition['a.id_kompetensi'] = !empty($this->id_kompetensi) ? $this->id_kompetensi : 0;
        
        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.level_kompetensi');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->id_level_kompetensi;
            $kompetensi = $value->id_kompetensi;

            $action = '';
            $action .= anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn transparant', 'onclick' => "load_form_modal(this.id, '#form-content-level_$kompetensi')", 'data-source' => base_url('level_kompetensi/edit/' . $kompetensi . '/' . $id))) . ' ';
            $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn transparant', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('level_kompetensi/delete/' . $kompetensi . '/' . $id)));

            $rows[] = array(
                'level_kompetensi' => $value->level_kompetensi,
                'penjelasan' => $value->penjelasan,
                'aksi' => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function data_table_opsi() {

        $id_kompetensi = $this->input->post('id_kompetensi');
        $id_level_kompetensi = $this->input->post('id_level_kompetensi');

        // Filtering
        $condition = array();
        $condition['a.id_kompetensi'] = !empty($id_kompetensi) ? $id_kompetensi : 0;

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.level_kompetensi');
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->id_level_kompetensi;

            $opsi = form_radio('opsi_level_indikator', $id, $id == $id_level_kompetensi ? true : false);
            $rows[] = array(
                'opsi' => $opsi,
                'level_kompetensi' => $value->level_kompetensi,
                'penjelasan' => $value->penjelasan
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('id_level_kompetensi' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('id_level_kompetensi' => $id));
    }

}
