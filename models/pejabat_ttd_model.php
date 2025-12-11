<?php

/**
 * Description of pejabat_ttd_model
 *
 * @author Dena Agus Suseno
 */
class pejabat_ttd_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_ref_penghasilan';
    private $table2 = 'hr_pejabat_ttd';
    private $table3 = 'hr_pegawai';
   // private $table4 = 'hr_ref_cabang';

    private function data($condition = array()) {
        $this->db->select('a.*, b.nama_penghasilan');
        $this->db->from($this->table2 . ' a');
        $this->db->join($this->table . ' b', 'a.penghasilan_id = b.penghasilan_id');
        //$this->db->join($this->table4 . ' c', 'a.kd_cabang = c.kd_cabang');
        $this->db->where_condition($condition);

        return $this->db;
    }

    private function data_ttd($condition = array()) {
        $this->db->select('a.*, b.nama');
        $this->db->from($this->table2 . ' a');
        $this->db->join($this->table3 . ' b', 'a.nik = b.nik');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.ttd_id'] = $id;
        $this->data($condition);
        return $this->db->get();
    }

    public function get_data($condition = array()) {
        $this->data($condition);
        return $this->db->get();
    }

    public function parsing_pejabat($json) {
        $pejabat = json_decode($json);
        $list = array();

        if (is_object($pejabat)) {
            foreach ($pejabat as $key => $val) {
                $nik = array();
                if (is_array($val->nik)) {
                    foreach ($val->nik as $a) {
                        $data_pegawai = $this->db->get_where($this->table3, array('nik' => $a));
                        if ($data_pegawai->num_rows() > 0) {
                            $pegawai = $data_pegawai->row();
                            $nik[] = array('nik' => $pegawai->nik, 'nama' => $pegawai->nama);
                        }
                    }
                }

                $list[$key] = array(
                    'status' => $val->status,
                    'keterangan' => $val->keterangan,
                    'pejabat' => $nik
                );
            }
        }

        return $list;
    }

    public function data_table() {
        // Filtering
        $condition = array();
        $jenis_laporan = $this->input->post('jenis_laporan');
        $lokasi = $this->input->post('lokasi');
        $kd_lokasi_kerja = $this->input->post('select_cabang');

        if (!empty($jenis_laporan)) {
            $condition['a.penghasilan_id'] = $jenis_laporan;
        }

        if (!empty($lokasi)) {
            $condition['a.kd_cabang'] = $lokasi;
        }

        if (!empty($kd_lokasi_kerja)) {
            $multiple = hgenerator::option_multiple($kd_lokasi_kerja);

            if (!empty($multiple))
                $condition["a.kd_cabang IN ({$multiple})"] = NULL;
        }

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.ttd_id');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->ttd_id;

            $action = '';

            if ($this->access_right->otoritas('edit')) {
                $action .= anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn transparant', 'onclick' => 'load_form(this.id)', 'data-source' => base_url('pejabat_ttd/edit/' . $id))) . ' ';
            }
            if ($this->access_right->otoritas('delete')) {
                $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn transparant', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('pejabat_ttd/delete/' . $id)));
            }

            $rows[] = array(
                'primary_key' => $id,
                'nama_penghasilan' => $value->nama_penghasilan,
                'status' => hgenerator::st_active($value->status),
                'date_update' => hgenerator::switch_tanggal($value->date_update),
                'action' => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function create($data) {
        $this->db->trans_begin();

        $this->db->insert($this->table2, $data);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }

    public function update($data, $ttd_id) {
        $this->db->trans_begin();

        $this->db->update($this->table2, $data, array('ttd_id' => $ttd_id));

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
        $this->db->delete($this->table2, array('ttd_id' => $id));
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }

    public function options($default = '--Pilih Jenis Laporan--', $key = '') {

        $data = $this->db->get_where($this->table, array());
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->penghasilan_id] = $row->nama_penghasilan;
        }
        return $options;
    }

}

/* End of file pejabat_ttd_model.php */
/* Location: ./application/models/pejabat_ttd_model.php */

