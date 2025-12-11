<?php

/* 	
 * author : Dena Agus Suseno
 * last edited : 15.12.03 - 02.11
 */

class arsip_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_arsip';
    private $table2 = 'hr_ref_unit_kerja';
    private $table3 = 'hr_ref_jenis_dokumen';
    private function data($condition = array()) {
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', 'a.kd_unit_kerja = b.kd_unit_kerja', 'left');
        $this->db->join($this->table3 . ' c', 'a.id_jenis_dok = c.id_jenis_dok', 'left');
        //if (is_array($condition) && count($condition) > 0) {
            $this->db->where_condition($condition);
        //}
 	    return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.id_arsip'] = $id;
        $this->data($condition);
        return $this->db->get();
    }


    public function get_by_id_upload($id) {
        $condition['a.kd_arsip'] = $id;
        $this->data($condition);
        return $this->db->get();
    }

    public function get_by_id_detail($id) {
        $kode = str_replace('-', ' ', $id);
        $condition['a.id_arsip'] = $kode;
        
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

        $kode_unit = $this->input->post('kd_unit_kerja');
        $jns_dok = $this->input->post('jns_dok');
        $nik_s = $this->session->userdata('nik_session');


        $kata_kunci = $this->input->post('kata_kunci');
       

        if (!empty($kata_kunci)) {
            $condition["(  LOWER(a.nama_arsip) ILIKE " . " '%" . strtolower($kata_kunci) . "%' )"] = null;
            }

        if (!empty($kode_unit))
            $condition['a.kd_unit_kerja'] = $kode_unit;

        if (!empty($jns_dok))
            $condition['a.id_jenis_dok'] = $jns_dok;        
        $grup_id = $this->session->userdata('kd_roles');

        if ($grup_id == '1') {
            $condition['a.add_by'] = $nik_s;
        } 

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.id_arsip', 'ASC');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();
        
        foreach ($data->result() as $value) {
          
            $id = $value->id_arsip;
			$action = '';

            # Tombol Tampilkan detail
            
	$action .= anchor(null, '<i class="icon-zoom-in"></i>', array(
				'id' => 'button-detail-arsip' . $id, 
				'class' => 'btn transparant btn-tooltip btn-small', 
				'title' => 'Lihat Detail', 
				'onclick' => 'load_form_modal(this.id)', 'rel' => $id, 
				'parent' => 'table_arsip' , 
				'data-source' => base_url('arsip/detail/' . $id)
			));
            
            if ($this->access_right->otoritas('edit')) 
				$action .= anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('arsip/edit/' . $id))) . ' ';
            if ($this->access_right->otoritas('delete')) 
				$action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('arsip/delete/' . $id)));

            if ($value->status == 'U') {
                $action .= ' ' . anchor(null, '<i class="icon-check"></i>', array('id' => 'button-approve-' . $id, 'class' => 'btn btn-tooltip', 'title' => 'Publish', "onclick" => "confirm_dialog_ajax(this.id,'Anda yakin akan mempublish data ini ?')", 'data-source' => base_url('arsip/publish/' . $id .'/P')));
            }
            if ($value->status == 'P') {
                $action .= ' ' . anchor(null, '<i class="icon-ban-circle"></i>', array('id' => 'button-approve-' . $id, 'class' => 'btn btn-tooltip', 'title' => 'Unpublish', "onclick" => "confirm_dialog_ajax(this.id,'Anda yakin akan men-unpublish data ini ?')", 'data-source' => base_url('arsip/publish/' . $id . '/U')));
            }
            $rows[] = array(
                'kd_arsip' => $value->kd_arsip,
                'nama_arsip' => $value->nama_arsip,
                'nama_unit_kerja' => $value->nama_unit_kerja,
                'tanggal' => $value->tanggal,
                
                'aksi' => '<div style="min-width:120px;">' . $action . '</div>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }



    public function save_foto($data, $condition) {
        $this->db->update('hr_arsip', $data, $condition);
    }

    public function options($default = '--Pilih arsip--', $key = '') {
        $data = $this->data(array('is_active' => 't'))->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;
        foreach ($data->result() as $row) {
            $options[$row->kd_unit_kerja] = $row->nama_unit_kerja;
        }
        return $options;
    }

    public function options_unitkerja($default = '--Semua Unit Kerja--', $key = '') {
        
        $data = $this->data()->get(); 

        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_unit_kerja] =  $row->kd_unit_kerja . ' - ' . $row->nama_unit_kerja;
        }

        return $options;
    }  


    public function get_detail_view($id) {        
        return $this->db->query("select * from hr_arsip  ")->result();
    } 


    public function options_for_master($default = '--Pilih arsip--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;
        foreach ($data->result() as $row) {
            $options[$row->kd_unit_kerja] = $row->nama_unit_kerja;
        }
        return $options;
    }
    
    public function nama_unit_sdm(){
        $id = $this->session->userdata('kd_unit_kerja');
	$abc_unit = $this->get_by_id($id)->result_array();
	$nama_unit_kerja  = $abc_unit[0]['nama_unit_kerja'];
        return $nama_unit_kerja ;
    }
    
    public function options_kode($default = '--Pilih Kode arsip--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_unit_kerja] = $row->kd_unit_kerja;
        }
        return $options;
    }
    
    public function options_nama($default = '--Pilih Nama arsip--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->nama_unit_kerja] = $row->nama_unit_kerja;
        }
        return $options;
    }

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('id_arsip' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('id_arsip' => $id));
    }
    
    public function get_generate($prefix) {
        $this->db->distinct();
        $condition = array("a.kd_arsip ILIKE '$prefix%'" => null);
        $this->db->where($condition);
        if ($this->db->count_all_results($this->table . ' a', 'a.kd_arsip') > 0) {
            $this->db->from($this->table . ' a');
            $this->db->where($condition);
            $this->db->order_by('a.kd_arsip', 'DESC');
            $this->db->limit(1);
            return $this->db->get()->row()->kd_arsip + 1;
        } else {
            return  $prefix . '0001';
        }
    }

}