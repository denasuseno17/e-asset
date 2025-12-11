<?php

/* 	
 * author : Dena Agus Suseno
 * last edited : 13.12.03 - 17.43
 */

class lokasi_kerja_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table  = 'hr_ref_cabang';
    private $table2 = 'hr_kota';
    private $table3 = 'hr_cabang';
    private $table4 = 'hr_pengguna';

    private function data($condition = array()) {
        $this->db->select('a.*,b.*,d.nama_pengguna as induk');
        $this->db->from($this->table . ' a');
        $this->db->join($this->table3 . ' b', 'b.kd_cabang_bjb = a.kd_cabang_induk', 'left');
       /// $this->db->join($this->table3 . ' c', 'c.kd_jenis_cabang = a.kd_jenis_cabang', 'left');
        $this->db->join($this->table4 . ' d', 'd.kd_pengguna = a.kd_pengguna', 'left');
        //$this->db->order_by('a.kd_cabang');

        $this->db->where_condition($condition);

        return $this->db;
    }





    public function get_by_id($id) {
        $condition['a.kd_cabang'] = $id;
        $this->data($condition);
        return $this->db->get();
    }

    public function get_data($condition = array()) {
        $this->data($condition);
        $this->db->order_by('a.kd_cabang');
        return $this->db->get();
    }

    public function data_table() {
        // Filtering
        $condition = array();
        $kode_lokasi = $this->input->post('kode_lokasi');
        $nama_kota = $this->input->post('nama_kota');
        $area = $this->input->post('area');
        $kelas_cabang = $this->input->post('kelas_cabang');
        $alamat = $this->input->post('alamat');
        $npwp = $this->input->post('npwp');

       // $condition["a.kd_cabang_induk is not null"] = null;

        if (!empty($kode_lokasi)) {
            $condition["( cast(a.kd_cabang as varchar) ILIKE '%{$kode_lokasi}%' OR LOWER(a.nama_cabang) ILIKE " . " '%" . strtolower($kode_lokasi) . "%' )"] = null;
        }    
        
        if (!empty($nama_kota))
            $condition['b.kd_kota'] = $nama_kota;
        if (!empty($area))
            $condition['a.kd_pengguna'] = $area;
        
        if (!empty($alamat)) {
            $condition['OR']['LOWER(a.cabang_alamat) LIKE ' . " '%" . strtolower($alamat) . "%' "] = null;
            $condition['OR']['LOWER(a.nomor_telpon) LIKE ' . " '%" . strtolower($alamat) . "%' "] = null;
            $condition['OR']['LOWER(a.nomor_fax) LIKE ' . " '%" . strtolower($alamat) . "%' "] = null;
        }
        if (!empty($npwp))
            $condition['LOWER(a.npwp) LIKE ' . " '%" . strtolower($npwp) . "%' "] = null;

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.kd_cabang');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->kd_cabang;

            $action = '';
            if ($this->access_right->otoritas('edit'))
                $action .= anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('lokasi_kerja/edit/' . $id))) . ' ';
            if ($this->access_right->otoritas('delete'))
                $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('lokasi_kerja/delete/' . $id)));

            $rows[] = array(
                'kd_cabang' => $value->kd_cabang,
                'nama_cabang' => $value->nama_cabang,
                'cabang_induk' => $value->induk,
                //'kd_kota' => $value->nama_kota,
                #'jenis_cabang' => $value->jenis_cabang,
                'alamat' => $value->alamat,
                'no_tlp' => $value->telp,
                'fax' => $value->fax,
                'aksi' => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function data_table_struktur() {
        // Filtering
        $condition  = array();
        $cabang     = $this->input->post('cabang_index');
        $tahun      = $this->input->post('tahun_index');

        if (!empty($cabang))
            $condition['a.kd_cabang'] = $cabang;

        if(empty($tahun))
            $tahun = date('Y');

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.kd_cabang');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->kd_cabang;

            $action = anchor('struktur_organisasi/struk/' . $id . '/' . $tahun, '<i class="icon-inbox"></i>', array('id' => 'button-unitkerja-' . $id, 'class' => 'btn'));

            $rows[] = array(
                'nama_cabang' => $value->nama_cabang,
                //'lokasi_penempatan' => $value->lokasi_penempatan,
                'aksi' => $action
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }
    
    public function options($default = '--Pilih Area--', $key = '') {
        $data = $this->data(array('a.is_active' => 't'))->get();
        
        $options = array();
           
        if (!empty($default))
            $options[$key] = $default;
            
        
        $list = array();
        
        foreach ($data->result() as $row) {
            
            $list[!empty($row->kd_cabang_induk) ? $row->kd_cabang_induk : 0][$row->kd_cabang] = $row->nama_cabang;
        }
       
        if (isset($list[0])) {
            ksort($list[0]);
            foreach ($list[0] as $key => $row) {
                if (isset($list[$key])) {
                    ksort($list[$key]);
                    foreach ($list[$key] as $key2 => $row2) {
                        $options[$key . ' - ' . $row][$key2] = $key2 . ' - ' . $row2;
                    }
                } else {
                    $options[$key] = $key . ' - ' . $row;
                }
            }
        }
        return $options;
    }

    public function options_multiple($default = '--Pilih Area--', $key = '') {
        $data = $this->data(array('a.is_active' => 't', '(a.kd_cabang_induk IS NULL )' => NULL))->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        $list = array();
        foreach ($data->result() as $row) {
            $list[!empty($row->kd_cabang_induk) ? $row->kd_cabang_induk : 0][$row->kd_cabang] = $row->nama_cabang;
        }

        if (isset($list[0])) {
            ksort($list[0]);
            foreach ($list[0] as $key => $row) {
                if (isset($list[$key])) {
                    ksort($list[$key]);
                    foreach ($list[$key] as $key2 => $row2) {
                        $options[$key . ' - ' . $row][$key2] = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$key2 . ' - ' . $row2;
                    }
                } else {
                    $options[$key] = $key . ' - ' . $row;
                }
            }
        }
        return $options;
    }


    public function options_kcp($default = '--Pilih Area--', $key = '') {
        $data = $this->data(array('a.is_active' => 't', '(a.kd_cabang_induk IS not NULL )' => NULL))->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_cabang] = $row->kd_cabang . ' - ' . $row->nama_cabang;
        }
        return $options;
    }



    public function options_kelas($default = '--Pilih Area--', $key = '') {
        $data = $this->data(array('a.is_active' => 't', '(a.kd_cabang_induk IS NULL )' => NULL))->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_cabang] = $row->kd_cabang . ' - ' . $row->nama_cabang;
        }
        return $options;
    }

    public function options_kelas_os($kode) {
        $data = $this->data(array('d.kd_pengguna' => $kode))->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_cabang] = $row->kd_cabang . ' - ' . $row->nama_cabang;
        }
        return $options;
    }



    public function options_by_user($default = '--Pilih Area--', $key = '') {
        $data = $this->get_data();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_cabang] = $row->kd_cabang . ' - ' . $row->nama_cabang;
        }
        return $options;
    }

    public function options_lokasi1($default = '--Pilih Nama Lokasi--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->nama_cabang] = $row->nama_cabang;
        }
        return $options;
    }

    public function options_lokasi($default = '--Pilih Cabang--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_cabang_induk] =  $row->kd_cabang . ' - ' . $row->nama_cabang;
        }

        return $options;
    }    

    public function options_kota($default = '--Pilih Nama Kota--', $key = '') {
        $this->db->order_by('b.kd_kota desc');
        $data = $this->data()->get();
        $options = array();

        foreach ($data->result() as $row) {
            $options[$row->nama_kota] = $row->nama_kota;
        }

        if (!empty($default))
            $options[$key] = $default;

        return $options;
    }

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('kd_cabang' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('kd_cabang' => $id));
    }

}
