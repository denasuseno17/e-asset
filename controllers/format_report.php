<?php

/**
 * Description of format_report
 *
 * @author Dena Agus Suseno
 */
class format_report extends CI_Controller {

    private $class_name;
    private $limit = 10;

    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        // Protection
        hprotection::login();
        $this->access_right->check();
        $this->access_right->otoritas('view', true);

        // Global Model
        $this->load->model($this->class_name . '_model');
    }

    public function index() {
        $data['title'] = '<i class="icon-calendar"></i> Format Laporan';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');

        $data['jenis_laporan_options'] = $this->format_report_model->options('--Semua Jenis Laporan--');
        $this->access_right->activity_logs('view', 'Master Format Laporan');

        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array(
            "Jenis Laporan", 1, 1,
            "NO. REK / G/L", 1, 1,
            "Nama File", 1, 1,
            "Last Update", 1, 1,
            "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('no_rek_gl' => 'center', 'date_update_report' => 'center', 'action' => 'center');
        $table->kolom = 24;
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->id = "t_pph21";

        $table->model = 'format_report_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $title = 'Tambah Data';
            $data['form_action'] = $this->class_name . '/proses';
            $data['pegawai_source'] = base_url('pegawai/search_pegawai');

            $data['id'] = $id;
            $data['data_pkp'] = array();
            $data['jenis_laporan_options'] = $this->format_report_model->options();
            if ($id != '') {
                $title = 'Edit Data';

                $db = $this->format_report_model->get_by_id($id);
                if ($db->num_rows() > 0) {
                    $row = $db->row();
                    $data['default'] = $row;
                    // $data['data_pkp'] = $this->format_report_model->get_data_ttd(array('a.penghasilan_id' => $id))->result();
                }
            }

            $data['title'] = '<i class="icon-edit"></i> ' . $title;

            $this->load->view($this->class_name . '/form', $data);
        } else {
            $this->access_right->redirect();
        }
    }

    public function edit($id) {
        $this->add($id);
    }

    public function proses() {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $this->form_validation->set_rules('file_name_report', 'Format Nama File', 'required');
            // $this->form_validation->set_rules('no_rek_gl', 'NO. REK / G/L', 'required');
            // $this->form_validation->set_rules('nama_pejabat_ttd', 'Pejabat Penandatangan', 'callback_cek_pejabat_penandatangan');

            if ($this->form_validation->run()) {
                $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                $id = $this->input->post('id');

                $data = array(
                    'file_name_report' => $this->input->post('file_name_report'),
                    'header_report' => $this->input->post('header_report'),
                    'footer_report' => $this->input->post('footer_report'),
                    'no_rek_gl' => $this->input->post('no_rek_gl'),
                    'date_update_report' => date('Y-m-d')
                );

                $nama_pejabat_ttd = $this->input->post('nama_pejabat_ttd');
                $nik_ttd = $this->input->post('nik_ttd');
                $keterangan_ttd = $this->input->post('keterangan_ttd');


                $pkp_form = array();
                /*
                 * Jika pejabat pendandatangan diinput disini
                  $order = 0;
                  foreach ($nama_pejabat_ttd as $key => $value) {
                  $order++;
                  $pkp_form[] = array(
                  'nik' => $nik_ttd[$key],
                  'ttd_keterangan' => $keterangan_ttd[$key],
                  'urutan' => $order
                  );
                  }
                 */
                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */

                if ($this->format_report_model->update($data, $pkp_form, $id)) {
                    $this->access_right->activity_logs('edit', 'Master Referensi PPh21');
                    $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', 'reload_page()');
                }
            } else {
                $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
            }
            echo json_encode($message);
        } else {
            $this->access_right->redirect();
        }
    }

    public function cek_pejabat_penandatangan() {
        $nama_pejabat_ttd = $this->input->post('nama_pejabat_ttd');
        $nik_ttd = $this->input->post('nik_ttd');
        // $keterangan_ttd = $this->input->post('keterangan_ttd');

        $status = true;
        foreach ($nama_pejabat_ttd as $key => $value) {
            //if ($value == ''  || $keterangan_ttd[$key] == '' || $nik_ttd[$key] == '') {
            if ($value == '' || $nik_ttd[$key] == '') {
                $status = false;
                break;
            }
        }

        if ($status) {
            return TRUE;
        } else {
            $this->form_validation->set_message('cek_pejabat_penandatangan', '%s tidak lengkap.');
            return FALSE;
        }
    }

    public function search_pegawai() {
        $this->load->model('master_pegawai_model');

        $query = $this->input->get('query');

        $condition = array();
        $condition["LOWER(a.nik) || ' - ' || LOWER(a.nama)  LIKE " . " '%" . strtolower($query) . "%'"] = null;

        $data = array();
        $source = $this->master_pegawai_model->get_data($condition);

        foreach ($source->result() as $value) {
            $data[] = array(
                'nik' => $value->nik,
                'nama' => $value->nik . ' - ' . $value->nama,
                'kd_cabang' => $value->kd_cabang,
                'nama_cabang' => $value->nama_cabang,
                'kd_unit_kerja' => $value->kd_unit_kerja,
                'nama_unit_kerja' => $value->nama_unit_kerja,
                'kd_jabatan' => $value->kd_jabatan,
                'nama_jabatan' => $value->nama_jabatan,
                'kd_level' => $value->kd_level,
                'keterangan_level' => $value->keterangan_level
            );
        }

        echo json_encode($data);
    }

}

/* End of file format_report.php */
/* Location: ./application/controllers/format_report.php */
