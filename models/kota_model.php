<?php

/* 	author : Dena Agus Suseno 
  last edited : 13.12.03 - 17.43
 */

class kota_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_kota';
    private $table2 = 'hr_propinsi';
    private $table3 = 'hr_kota_detail';
    
    private function data($condition = array()) {
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', 'a.kd_propinsi = b.kd_propinsi', 'left');
        $this->db->where_condition($condition);

        return $this->db;
    }


    private function data_umk($condition = array()) {
        $this->db->from($this->table3 . ' a');
        $this->db->where_condition($condition);
        $this->db->order_by('a.tahun');
        return $this->db;
    }

    public function get_data_umk($condition = array()) {
        $this->data_umk($condition);
        
        return $this->db->get();
    }



    public function get_by_id($id) {
        $condition['a.kd_kota'] = $id;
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
        $nama_kota = $this->input->post('nama_kota');
        $nama_provinsi = $this->input->post('nama_provinsi');



        if (!empty($nama_kota)) {
            $condition["a.nama_kota  ILIKE '%$nama_kota%' "] = null;
        } 


        if (!empty($nama_provinsi))
            $condition['b.kd_propinsi'] = $nama_provinsi;

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.kd_kota');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->kd_kota;
			
			$action = '';
            $action .= anchor(null, '<i class="icon-search"></i>', array('id' => 'button-detail-' . $id, 'data-original-title' => 'Lihat Detail', 'class' => 'btn transparant btn-tooltip', 'onclick' => 'drildown(this.id)', 'rel' => $id, 'parent' => 't_umk', 'data-source' => base_url('kota/detail/' . $id))) . ' ';

			if ($this->access_right->otoritas('edit')) 
               $action .= anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn transparant', 'onclick' => 'load_form(this.id)', 'data-source' => base_url('kota/edit/' . $id))) . ' ';	
            if ($this->access_right->otoritas('delete')) 
				$action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('kota/delete/' . $id)));

            $rows[] = array(
                'primary_key' => $id,
                'nama_kota' => $value->nama_kota,
                'nama_propinsi' => $value->nama_propinsi,
                'aksi' => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function data_table_umk($kd_kota) {
        // Filtering
        $condition = array();
        $condition['a.kd_kota'] = $kd_kota;

        // List Data
        $this->db->order_by('a.tahun');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data_umk($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $rows[] = array(
                'tahun' => $value->tahun,
                'umk' =>  'Rp. ' . hgenerator::rupiah($value->umk),
                'keterangan' => $value->keterangan
                
            );
        }

        return array('rows' => $rows, 'total' => 0);
    }



    public function options($default = '--Pilih Kota--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_kota] = $row->nama_kota;
        }
        return $options;
    }
    
    public function options_kota($default = '--Pilih Nama Kota--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->nama_kota] = $row->nama_kota;
        }
        return $options;
    }
    
    public function options_provinsi($default = '--Pilih Nama Provinsi--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        foreach ($data->result() as $row) {
            $options[$row->nama_propinsi] = $row->nama_propinsi;
        }
        
        if (!empty($default))
            $options[$key] = $default;
        
        return $options;
    }

    public function createx($data, $umr_form) {
        $this->db->trans_begin();


        if ($data['status'] == 't') {
            $this->db->update($this->table, array('status' => 'f'));
        }

        $this->db->insert($this->table, $data);
        $kd_kota = $this->db->insert_id();
        //print_debug($umr_form);
        foreach ($umr_form as $value) {
            $value['kd_kota'] = $kd_kota;
            $this->db->insert($this->table3, $value);
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }



    public function create($data, $umr_form) {
        $this->db->trans_begin();
        $this->db->insert($this->table, $data);
        $this->last_id = $this->db->insert_id();
        $this->insert_umk($this->last_id, $umr_form);



        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    public function insert_umk($kd_kota, $umr_form) {
            //print_debug($lembur_id);
           foreach ($umr_form as $data) {
            $data['kd_kota'] = $kd_kota;
            $this->db->insert($this->table3, $data);
        }
        
    }




    public function update($data, $umr_form, $kd_kota) {
        $this->db->trans_begin();
        //print_debug($umr_form);

    

        $this->db->update($this->table, $data, array('kd_kota' => $kd_kota));
        $this->db->delete($this->table3, array('kd_kota' => $kd_kota));

        foreach ($umr_form as $value) {
            $value['kd_kota'] = $kd_kota;
            $this->db->insert($this->table3, $value);
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }



    public function delete($id) {
        $this->db->trans_begin();

        $this->_proses_delete($id);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }


    public function revisi($data, $id, $umr_form) {
        $this->db->trans_begin();
        /*
         * Jika data diedit/direvisi, data yang lama statusnya diubah jadi direvisi "E", kemudian data baru di tambahkan sebagai databaru.
         */
        //$this->update(array('st_apr' => 'E'), $id);
        $this->create($data, $umr_form);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }


    // untuk melooping ketika berkaitan / direvisi
    private function _proses_delete($id) {
        $db = $this->get_by_id($id)->row();
        $this->db->delete($this->table, array('kd_kota' => $id));
        $this->db->delete($this->table3, array('kd_kota' => $id));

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