<?php

/* 	author : Dena Agus Suseno 
  last edited : 18.12.03 - 16.39
 */

class level_pendidikan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_ref_level'; //Table Utama
    private $table2 = 'hr_ref_jenjang'; //Table Referensi
    private $table3 = 'hr_pangkat'; //Table Referensi

    private function data($condition = array()) {
        $this->db->select('a.keterangan, b.jenjang, c.kd_level ', FALSE);
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', 'a.jenjang_id = b.jenjang_id', 'left');
        $this->db->join($this->table3 . ' c', 'c.kd_level = a.kd_level', 'left');

        //$this->db->where("isnumeric(a.kd_level) = 't'");
        $this->db->where_condition($condition);

        return $this->db;
    }

    private function data1($condition = array()) {
        $this->db->from($this->table . ' a');
        $this->db->where_condition($condition);

        return $this->db;
    }
	
    private function data_pengurus($condition = array()) {
        $this->db->from($this->table . ' a');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.id_level'] = $id;
        $this->data1($condition);
        return $this->db->get();
    }

    public function get_data($condition = array()) {
        $this->data($condition);
        return $this->db->get();
    }


    public function get_data1($condition = array()) {
        $this->data1($condition);
        return $this->db->get();
    }

    private function data_distinct($condition = array()) {
		$this->db->distinct();
        $this->db->select('a.kd_level, b.jenjang,a.keterangan,a.id_level  ', FALSE);
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', 'a.jenjang_id = b.jenjang_id', 'left');
        $this->db->join($this->table3 . ' c', 'c.kd_level = a.kd_level', 'left');

        $this->db->where_condition($condition);

        return $this->db;
    }

    public function data_table() {
        // Filtering
        $condition = array();
        $kd_level = $this->input->post('kd_level');
        $jenjang_id = $this->input->post('jenjang_id');

        if (!empty($kd_level)) 
			$condition['a.kd_level'] = $kd_level;
		
        if (!empty($jenjang_id)) 
			$condition['a.jenjang_id'] = $jenjang_id;


        // Total Record
        $total = $this->data_distinct($condition)->count_all_results('','a.kd_level');

        // List Data
        $this->db->order_by('a.kd_level, b.jenjang,a.keterangan,a.id_level', 'desc');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data_distinct($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->id_level;

			$action = '';
				if ($this->access_right->otoritas('edit')) 
					$action .= anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('level_pendidikan/edit/' . $id))) . ' ';
				if ($this->access_right->otoritas('delete')) 
					$action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('level_pendidikan/delete/' . $id)));

            $rows[] = array(
                'kd_level' => $value->kd_level,
                'keterangan' => $value->keterangan,
                'jenjang' => $value->jenjang,
                'aksi' => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function options($default = '--Pilih Pangkat--', $key = '') {
        $this->db->order_by('a.kd_level', 'desc');
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            if (!empty($row->kd_level))
                $options[$row->kd_level] = $row->kd_level . ' - ' . $row->keterangan;
        }
        return $options;
    }

    public function optionspengurus($default = '--Pilih Pangkat--', $key = '') {
        $this->db->where("length(a.kd_level) > 2");
        $this->db->order_by('a.kd_level', 'DESC');
        $data = $this->data_pengurus()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_level] = $row->keterangan;
        }
        return $options;
    }

    public function cek_index($id){
        $csql = "select kd_level from hr_pegawai where kd_level='".$id."'";
        $res  = $this->db->query($csql);
        if($res->num_rows() > 0){
            return false;
        }else{
            return true;
        }
    }



    public function optionskode($default = '--Pilih Pangkat--', $key = '') {
        $this->db->order_by('a.kd_level', 'asc');
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_level] = $row->kd_level;
        }
        return $options;
    }

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('id_level' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('id_level' => $id));
    }

}

?>