<?php

/**
 * Description of format_report_model
 *
 * @author Dena Agus Suseno
 */
class format_report_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_ref_penghasilan';
    private $table2 = 'hr_pejabat_ttd';
    private $table3 = 'hr_pegawai';

    private function data($condition = array()) {
        $this->db->from($this->table . ' a');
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
        $condition['a.penghasilan_id'] = $id;
        $this->data($condition);
        return $this->db->get();
    }

    public function get_data($condition = array()) {
        $this->data($condition);
        return $this->db->get();
    }

    public function get_data_ttd($condition = array()) {
        $this->data_ttd($condition);
        return $this->db->get();
    }

    public function data_table() {
        // Filtering
        $condition = array();
        $jenis_laporan = $this->input->post('jenis_laporan');


        if (!empty($jenis_laporan)) {
            $condition['a.penghasilan_id'] = $jenis_laporan;
        }

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.penghasilan_id');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->penghasilan_id;

            $action = '';

            if ($this->access_right->otoritas('edit')) {
                $action .= anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn transparant', 'onclick' => 'load_form(this.id)', 'data-source' => base_url('format_report/edit/' . $id))) . ' ';
            }

            $rows[] = array(
                'nama_penghasilan' => $value->nama_penghasilan,
                'no_rek_gl' => $value->no_rek_gl,
                'nama_file' => $value->file_name_report,
                'date_update_report' => hgenerator::switch_tanggal($value->date_update_report),
                'action' => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function data_table_ttd($penghasilan_id) {
        // Filtering
        $condition = array();
        $condition['a.penghasilan_id'] = $penghasilan_id;

        // List Data
        $this->db->order_by('a.pkp_id');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data_ttd($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $rows[] = array(
                'min' => 'Rp. ' . hgenerator::rupiah($value->min),
                'max' => $value->max > 0 ? 'Rp. ' . hgenerator::rupiah($value->max) : '<span style="color:green;">Tidak Terhingga</span>',
                'formula' => $value->formula
            );
        }

        return array('rows' => $rows, 'total' => 0);
    }

    public function update($data, $pkp_form, $penghasilan_id) {
        $this->db->trans_begin();

        $this->db->update($this->table, $data, array('penghasilan_id' => $penghasilan_id));
        // $this->db->delete($this->table2, array('penghasilan_id' => $penghasilan_id));

        foreach ($pkp_form as $value) {
            $value['penghasilan_id'] = $penghasilan_id;
            $this->db->insert($this->table2, $value);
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
        $this->db->delete($this->table, array('penghasilan_id' => $id));
        // $this->db->delete($this->table2, array('penghasilan_id' => $id));
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }

    public function options($default = '--Pilih Jenis Laporan--', $key = '') {
        $data = $this->get_data();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->penghasilan_id] = $row->nama_penghasilan;
        }
        return $options;
    }

}

/* End of file format_report_model.php */
/* Location: ./application/models/format_report_model.php */

