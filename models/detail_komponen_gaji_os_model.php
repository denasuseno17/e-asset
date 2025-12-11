<?php

/**
 * Description of detail_komponen_gaji_os_model
 *
 * @author Dena Agus Suseno
 */
class detail_komponen_gaji_os_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
	public $last_id                = 0;
    public $last_id_detail                = 0;
    private $table                 = 'hr_ref_komponen_gaji';
	private $table2                = 'hr_pengguna';
    private $table3                = 'hr_ref_detail_komponen_gaji';
    private $table4                = 'hr_komponen_gaji_os';
    private $table5               = 'hr_ref_jenis_kepegawaian';
    
    private function data($condition = array()) {
        $this->db->select('a.*, b.nama_pengguna,c.jenis_kepegawaian');
        $this->db->from($this->table. ' a');
        $this->db->join($this->table2. ' b', 'a.kd_pengguna = b.kd_pengguna', 'left');
        $this->db->join($this->table5. ' c', 'c.kode_jenis_kepegawaian = a.jenis_peg', 'left');
        $this->db->where_condition($condition);
        return $this->db;
    }

    private function data_pengguna($condition = array()) {
        $this->db->select('kd_pengguna,nama_pengguna');
        $this->db->from($this->table2);
        $this->db->where_condition($condition);
        $this->db->order_by('kd_pengguna');
        return $this->db;
    }

    private function data_detail($condition = array()) {
        $this->db->select('a.*, c.nama_komponen');
        $this->db->from($this->table3. ' a');
        $this->db->join($this->table. ' b', 'b.komponen_gaji_id = a.komponen_gaji_id', 'left');
        $this->db->join($this->table4. ' c', 'c.kd_komponen = a.kd_komponen', 'left');
        $this->db->where_condition($condition);
        $this->db->order_by('a.kd_komponen');
        return $this->db;
    }


    public function get_by_id($id) {
        $condition['a.komponen_gaji_id'] = $id;
        $this->data($condition);
        return $this->db->get();
    }

    public function get_data($condition = array()) {
        $this->data($condition);
        return $this->db->get();
    }

    public function get_data_detail($condition = array()) {
        $this->data_detail($condition);
        return $this->db->get();
    }

    public function data_table() {
        // Filtering
        $condition      = array();
        $kd_pengguna    = $this->input->post('kd_pengguna');

		
		if(!empty($kd_pengguna))
			$condition['a.kd_pengguna'] = $kd_pengguna;

			
        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.kd_pengguna');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
		
        $rows = array();
        
        foreach ($data->result() as $value) {

            $id = $value->komponen_gaji_id;

            $action = anchor(null, '<i class="icon-zoom-in"></i>', array(
				'id' => 'button-detail-' . $id, 
				'class' => 'btn transparant btn-tooltip btn-small', 
				'title' => 'Lihat Detail', 
				'onclick' => 'drildown(this.id)', 'rel' => $id, 
				'parent' => 'table_detail_komponen' , 
				'data-source' => base_url('detail_komponen_gaji_os/drildown_detail/' . $id)
			));
            if ($this->access_right->otoritas('edit')) {
                $action .= anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn transparant btn-tooltip btn-', 'onclick' => 'load_form(this.id)', 'data-source' => base_url('detail_komponen_gaji_os/edit/' . $id))) . ' ';
            }
            if ($this->access_right->otoritas('delete')) {
                $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn transparant btn-tooltip btn-', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('detail_komponen_gaji_os/delete/' . $id)));
            }
            
            $jenis_peg = $value->jenis_kepegawaian;
            
            $rows[] = array(
				'primary_key' => $value->komponen_gaji_id,
				'nama_pengguna' => $value->nama_pengguna . ' ('. $jenis_peg . ' )',
  
                'aksi' => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function create($data) {
        $this->db->trans_begin();
		
		$this->db->insert($this->table, $data);
		$this->last_id = $this->db->insert_id();
		
		if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }


    public function create_detail($data) {
        $this->db->trans_begin();
		
		$this->db->insert($this->table3, $data);
		$this->last_id_detail  = $this->db->insert_id();
		
		if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }



    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('komponen_gaji_id' => $id));
    }

    public function update_detail($data, $id) {
        return $this->db->update($this->table3, $data, array('detail_komponen_id' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('komponen_gaji_id' => $id));
    }

    public function delete_detail($id) {
        return $this->db->delete($this->table3, array('detail_komponen_id' => $id));
    }

    public function options($default = '--Semua--', $key = '') {
        $data = $this->get_data_detail();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_komponen] = $row->nama_komponen;
        }
        return $options;
    }



    public function options_lokasi($default = '--Semua Pengguna--', $key = '') {
         $otor = $this->access_right->get_role('data');
         //print_debug($otor);
         $condition      = array();
        if ($otor == '2'){
            //$hierarchy = $this->access_right->hierarchy($this->session->userdata('id_mapping_role'));
            $status = '(';
            $status .= " kd_pengguna = '2' ";
            $status .= "or kd_pengguna ='4'";
            $status .= "or kd_pengguna ='5'";
            $status .= "or kd_pengguna ='6'";
            $status .= "or kd_pengguna ='17'";
            $status .= ')';
            $condition[$status] = NULL;
        } 
         
        $data = $this->data_pengguna($condition)->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_pengguna] =  $row->kd_pengguna . ' - ' . $row->nama_pengguna;
        }

        return $options;
    }  

}

/* End of file detail_uang_dinas_model.php */
/* Location: ./application/models/detail_uang_dinas_model.php */