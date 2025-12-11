<?php

class referensi_jenjang_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_ref_jenjang';

    private function data($condition = array()) {
        $this->db->from($this->table . ' a');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.jenjang_id'] = $id;
        $this->data($condition);
        return $this->db->get();
    }

    public function get_data($condition = array(), $order_by = '', $direction = 'asc', $limit = null, $offset = 0) {
        $this->data($condition);
        if (!is_null($limit)) {
            $this->db->limit($limit, $offset);
        }

        if (!empty($order_by)) {
            $this->db->order_by($order_by, $direction);
        }
        return $this->db->get();
    }

    public function data_table() {
        // Filtering
        $condition = array();
        $kata_kunci = $this->input->post('kata_kunci');
        
        // buat pencarian & where
//        if (!empty($kata_kunci)) {
//            $condition['OR']['LOWER(a.jenjang) LIKE' . " '%" . strtolower($kata_kunci) . "%'"] = null;
//            // $condition['OR']['LOWER(b.nama_propinsi) LIKE' . " '%" . strtolower($kata_kunci) . "%'"] = null;
//        }

        if (!empty($kata_kunci))
            $condition['a.jenjang_id'] = $kata_kunci;
        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.jenjang_id', 'ASC');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
       
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->jenjang_id;  // ??
            // buat button edit n hapus dan pake otoritas juga
            $action = '';
            // jangan lupa pake hak akses buat di gambar edit / hapus
            // if ($this->access_right->otoritas('edit')) {
            $action .= anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('referensi_jenjang/edit/' . $id))) . ' ';
            //}
            // if ($this->access_right->otoritas('delete')) {
            $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('referensi_jenjang/delete/' . $id)));
            //}
            $rows[] = array(
                'jenjang' => $value->jenjang,
                'aksi' => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    // ini function buat ngisi nilai di drop down dengan data base.
    public function options($default = '--Pilih Jenjang--', $key = '') {
        $this->db->order_by('a.jenjang_id', 'ASC');
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->jenjang_id] = $row->jenjang;
        }
        return $options;
    }

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('jenjang_id' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('jenjang_id' => $id));
    }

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