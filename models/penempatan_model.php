<?php

/* 	
 * author : Dena Agus Suseno
 * last edited : 13.12.03 - 17.43
 */

class penempatan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table  = 'hr_ref_cabang_penempatan';
    private $table2 = 'hr_kota';
    private $table3 = 'hr_kcp';
    private $table4 = 'hr_ref_cabang';
    private $table5 = 'hr_pengguna';
    private $table6 = 'hr_cabang';

    private function data($condition = array()) {
        $this->db->select('a.*,b.*,d.nama_cabang_bjb as induk,e.nama_pengguna');
        $this->db->from($this->table . ' a');
        $this->db->join($this->table3 . ' b', 'a.kd_jenis_cabang = b.kd_kcp', 'left');
        $this->db->join($this->table6 . ' d', 'd.kd_cabang_bjb = a.kd_cabang', 'left');
        $this->db->join($this->table5 . ' e', 'e.kd_pengguna = a.kd_pengguna', 'left');
        //$this->db->order_by('a.kd_cabang');

        $this->db->where_condition($condition);

        return $this->db;
    }

    private function data2($condition = array()) {
        $this->db->select($this->table4.'.*');
        $this->db->from($this->table4);

        $this->db->where_condition($condition);
        return $this->db;
    }

    private function data_kcp($condition = array()) {
        $this->db->select($this->table3.'.*');
        $this->db->from($this->table3);

        $this->db->where_condition($condition);
        return $this->db;
    }



    public function get_by_id($id) {
        $condition['a.kd_cabang_penempatan'] = $id;
        $this->data($condition);
        return $this->db->get();
    }

    public function get_data($condition = array()) {
        $this->data($condition);
        $this->db->order_by('a.kd_cabang_penempatan');
        return $this->db->get();
    }

    public function get_data_kcp($condition = array()) {
        $this->data_kcp($condition);
        $this->db->order_by('kd_kcp');
        return $this->db->get();
    }


    public function data_table() {
        // Filtering
        $condition = array();
        $kode_lokasi = $this->input->post('kode_lokasi');
        $pengguna = $this->input->post('pengguna');
        $cabang = $this->input->post('cabang');
        $alamat = $this->input->post('alamat');
        $npwp = $this->input->post('npwp');
        $beban_biaya = $this->input->post('beban_biaya');
       // $condition["a.kd_cabang is not null"] = null;

        if (!empty($kode_lokasi)) {
            $condition["( cast(a.kd_cabang_penempatan as varchar) ILIKE '%{$kode_lokasi}%' OR LOWER(a.nama_cabang_penempatan) ILIKE " . " '%" . strtolower($kode_lokasi) . "%' )"] = null;
        }   

            
        if (!empty($pengguna))
            $condition['a.kd_pengguna'] = $pengguna;
        if (!empty($cabang))
            $condition['a.kd_cabang'] = $cabang;

        if (!empty($beban_biaya))
            $condition['a.beban_biaya'] = $beban_biaya;

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.kd_cabang_penempatan');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->kd_cabang_penempatan;

            $action = '';
            if ($this->access_right->otoritas('edit'))
                $action .= anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('penempatan/edit/' . $id))) . ' ';
            if ($this->access_right->otoritas('delete'))
                $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('penempatan/delete/' . $id)));

            $rows[] = array(
                'kd_cabang_penempatan' => $value->kd_cabang_penempatan,
                'nama_cabang_penempatan' => $value->nama_cabang_penempatan,
                'nama_cabang' => $value->induk,
                'nama_pengguna' => $value->nama_pengguna,
                'alamat' => $value->cabang_alamat,
                'no_tlp' => $value->telp,
                'fax' => $value->fax,
                'beban_biaya' => !empty($value->beban_biaya) ? hgenerator::beban_biaya($value->beban_biaya) : '',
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
            $condition['a.kd_cabang_penempatan'] = $cabang;

        if(empty($tahun))
            $tahun = date('Y');

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.kd_cabang_penempatan');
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
            
            $list[!empty($row->kd_cabang) ? $row->kd_cabang : 0][$row->kd_cabang] = $row->nama_cabang_penempatan;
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
        $data = $this->data(array('a.is_active' => 't', '(a.kd_cabang IS NULL )' => NULL))->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        $list = array();
        foreach ($data->result() as $row) {
            $list[!empty($row->kd_cabang) ? $row->kd_cabang : 0][$row->kd_cabang] = $row->nama_cabang;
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
        $data = $this->data(array('a.is_active' => 't', '(a.kd_cabang IS not NULL )' => NULL))->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_cabang] = $row->kd_cabang . ' - ' . $row->nama_cabang;
        }
        return $options;
    }



    public function options_kelas($default = '--Pilih Area--', $key = '') {
        $data = $this->data2(array('is_active' => 't'))->get();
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

    public function options_lokasi($default = '--Pilih Area--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_cabang] =  $row->kd_cabang . ' - ' . $row->nama_cabang;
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
        return $this->db->update($this->table, $data, array('kd_cabang_penempatan' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('kd_cabang_penempatan ' => $id));
    }

}
