<?php

/* 	
 * author : Dena Agus Suseno
 * last edited : 13.12.03 - 17.43
 */

class lokasi_kerja_penempatan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_ref_cabang';
    private $table2 = 'hr_kota';
    private $table3 = 'hr_ref_jenis_cabang';
    private $table4 = 'hr_ref_cabang';

    private function data($condition = array()) {
        $this->db->select('a.*,b.*,c.*,d.nama_cabang as induk');
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', 'a.kd_kota = b.kd_kota', 'left');
        $this->db->join($this->table3 . ' c', 'c.kd_jenis_cabang = a.kd_jenis_cabang', 'left');
        $this->db->join($this->table4 . ' d', 'd.kd_cabang = a.kd_cabang_induk', 'left');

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
        $cabang_induk = $this->input->post('cabang_induk');
        $jenis_cabang = $this->input->post('jenis_cabang');
        $alamat = $this->input->post('alamat');
        $npwp = $this->input->post('npwp');

        if (!empty($kode_lokasi))
            $condition['a.kd_cabang'] = $kode_lokasi;
        if (!empty($nama_kota))
            $condition['b.kd_kota'] = $nama_kota;
        if (!empty($cabang_induk))
            $condition['a.kd_cabang_induk'] = $cabang_induk;
        if (!empty($jenis_cabang))
            $condition['a.kd_jenis_cabang'] = $jenis_cabang;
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
                'kd_kota' => $value->nama_kota,
                'cabang_induk' => $value->induk,
                'jenis_cabang' => $value->jenis_cabang,
                'alamat' => $value->cabang_alamat,
                'no_tlp' => $value->nomor_telpon,
                'fax' => $value->nomor_fax,
                'npwp' => $value->npwp,
                'aksi' => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function data_table_struktur() {
        // Filtering
        $condition = array();
        $cabang = $this->input->post('cabang_index');
        $tahun = $this->input->post('tahun_index');

        if (!empty($cabang))
            $condition['a.kd_cabang'] = $cabang;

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
        $data = $this->get_data();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->kd_cabang] = $row->kd_cabang . ' - ' . $row->nama_cabang;
        }
        return $options;
    }

    public function options_penempatan($default = '--Pilih Lokasi Penempatan--', $key = '') {
        $data = $this->get_data();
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

    public function options_lokasi($default = '--Pilih Nama Lokasi--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->nama_cabang] = $row->nama_cabang;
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

?>