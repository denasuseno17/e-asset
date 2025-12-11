<?php

/**
 * Description of ref_status_pegawai_model
 *
 * @author Dena Agus Suseno
 * Dengan penambahan oleh : Dena Agus Suseno (04-02-2014)
 */
class status_pegawai_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_ref_status_kepegawaian';
    private $table2 = 'hr_ref_jenis_kepegawaian';
    private function data($condition = array()) {
        $this->db->from($this->table . ' a');

        $this->db->where_condition($condition);
        
        return $this->db;
    }

    private function data_jenis($condition = array()) {
        $this->db->from($this->table2 . ' a');

        $this->db->where_condition($condition);
        
        return $this->db;
    }
    public function get_by_id($id) {
        $condition['a.kode_status_kepegawaian'] = $id;
        $this->data($condition);
        return $this->db->get();
    }

    public function get_data($condition = array()) {
        $this->data($condition);
        return $this->db->get();
    }

    public function get_data_jenis($condition = array()) {
        $this->data_jenis($condition);
        return $this->db->get();
    }


  

    
    public function data_table() {
        // Filtering
        $condition = array();
        $kata_kunci = $this->input->post('kata_kunci');

        if (!empty($kata_kunci)) {
            $condition['OR']['a.kode_status_kepegawaian LIKE' . " '%" . strtolower($kata_kunci) . "%'"] = null;
            $condition['OR']['LOWER(a.status_kepegawaian) LIKE' . " '%" . strtolower($kata_kunci) . "%'"] = null;
            $condition['OR']['a.kode_bi_status_kepegawaian LIKE' . " '%" . strtolower($kata_kunci) . "%'"] = null;
        }

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.kode_status_kepegawaian');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->kode_status_kepegawaian;

            $action = anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('status_pegawai/edit/' . $id))) . ' ';
            $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('status_pegawai/delete/' . $id)));

            $rows[] = array(
                'kode_status_kepegawaian' => $value->kode_status_kepegawaian,
                'status_kepegawaian' => $value->status_kepegawaian,
                'kode_bi_status_kepegawaian' => $value->kode_bi_status_kepegawaian,
                'aksi' => $action
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('kode_status_kepegawaian' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('kode_status_kepegawaian' => $id));
    }

    public function options($default = '--Pilih Status Pegawai--', $key = '') {
		
		$this->db->order_by('kode_status_kepegawaian','ASC');
		$data = $this->get_data(array('a.is_active' => 't'));
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kode_status_kepegawaian] = $row->status_kepegawaian;
        }
        return $options;
    }

    public function options_jenis($default = '--Pilih Jenis Pegawai--', $key = '') {
		
		$this->db->order_by('kode_jenis_kepegawaian','ASC');
		$data = $this->get_data_jenis(array('a.is_active' => 't'));
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kode_jenis_kepegawaian] = $row->jenis_kepegawaian;
        }
        return $options;
    }
    
    public function options_jenis_os($default = '--Pilih Jenis Pegawai--', $key = '') {
        $condition["kode_jenis_kepegawaian = '02' or  kode_jenis_kepegawaian = '03'"] = null;
        $this->data_jenis($condition);
        $this->db->order_by('kode_jenis_kepegawaian','ASC');
        $data = $this->db->get();
        //$this->db->order_by('kode_jenis_kepegawaian','ASC');
		//$data = $this->get_data_jenis(array('a.kode_jenis_kepegawaian' => '02','a.kode_jenis_kepegawaian' => '03'));
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kode_jenis_kepegawaian] = $row->jenis_kepegawaian;
        }
        return $options;
    }    
    
    public function options_aktif($default = '--Pilih Status Pegawai--', $key = '') {
        $condition["kode_status_kepegawaian <> '15' and  kode_status_kepegawaian <> '16'"] = null;
        
        $this->data($condition);
        
		$this->db->order_by('kode_status_kepegawaian','ASC');
        $data = $this->db->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kode_status_kepegawaian] = $row->status_kepegawaian;
        }
        return $options;
    }
    
    
}

