<?php

/**
 * Description of pangkat_model
 *
 * @author Dena Agus Suseno
 */
class pangkat_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_ref_level';

    private function data($condition = array()) {
        $this->db->from($this->table . ' a');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.id_level'] = $id;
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
        $kode_pangkat = $this->input->post('kode_pangkat');
        $nama_pangkat = $this->input->post('nama_pangkat');

        if (!empty($kode_pangkat))
            $condition['a.kd_level'] = $kode_pangkat;
        if (!empty($nama_pangkat))
            $condition['a.keterangan'] = $nama_pangkat;

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.kd_level');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();
        
        foreach ($data->result() as $value) {
            
            $id = $value->id_level;
            
            $action = '';
            if ($this->access_right->otoritas('edit')) {
                $action .= anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('pangkat/edit/' . $id))) . ' ';
            }
            if ($this->access_right->otoritas('delete')) {
                $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('pangkat/delete/' . $id)));
            }
            $rows[] = array(
                'kd_level' => $value->kd_level,
                'keterangan' => $value->keterangan,
                'aksi' => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
            );
        }
        
        return array('rows' => $rows, 'total' => $total);
    }
    
    public function create($data) {
        return $this->db->insert($this->table, $data);
    }
    
    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('id_level' => $id));
    }
    
    public function delete($id) {        
        if($this->db->delete($this->table, array('id_level' => $id))) {
            return true;
        } else {
            return false;
        }
    }
    
    public function options($default = '--Pilih Pangkat--', $key = '') {
        $data = $this->get_data();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_level] = $row->kd_level . ' - ' . $row->keterangan;
        }
        return $options;
    }
    
    public function options_kode($default = '--Pilih Kode Pangkat--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_level] = $row->kd_level;
        }
        return $options;
    }
    
    public function options_nama($default = '--Pilih Nama Pangkat--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->keterangan] = $row->keterangan;
        }
        return $options;
    }

}

/* End of file referensi_shift_model.php */
/* Location: ./application/models/referensi_shift_model.php */