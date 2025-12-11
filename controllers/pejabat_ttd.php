<?php

/**
 * Description of pejabat_ttd
 *
 * @author Dena Agus Suseno
 */
class pejabat_ttd extends CI_Controller {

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
        $this->load->model('lokasi_kerja_model');
        $this->load->model('referensi_jabatan_model');
    }

    public function index() {
        $data['title'] = '<i class="icon-calendar"></i> Pejabat Penandatangan';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');

        $data['button_group'] = array();
        if ($this->access_right->otoritas('add')) {
            $data['button_group'] = array(
                anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form(this.id)', 'data-source' => base_url($this->class_name . '/add')))
            );
        }

        $data['jenis_laporan_options'] = $this->pejabat_ttd_model->options('--Semua Jenis Laporan--');
        $data['options_lokasi_kerja'] = $this->lokasi_kerja_model->options_multiple('');
        $this->access_right->activity_logs('view', 'Master Pejabat Penandatangan');

        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array(
            "Jenis Laporan", 1, 1,
            "Status", 1, 1,
            "Last Update", 1, 1,
            "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('biaya_jabatan' => 'center', 'date_update' => 'center', 'status' => 'center', 'action' => 'center');
        $table->kolom = 24;
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->id = "t_pph21";

        $table->model = 'pejabat_ttd_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {

            $this->load->model('parameter_model');

            $title = 'Tambah Data';
            $data['form_action'] = $this->class_name . '/proses';
            $data['pegawai_source'] = base_url('pegawai/search_pegawai');

            $data['id'] = $id;
            $data['data_pkp'] = array();
            $data['jenis_laporan_options'] = $this->pejabat_ttd_model->options();
            $data['options_lokasi_kerja'] = $this->lokasi_kerja_model->options();
            $data['options_jabatan'] = $this->referensi_jabatan_model->options();
            $data['list_parameter'] = $this->parameter_model->get();
            $data['pejabat'] = array();
            if ($id != '') {
                $title = 'Edit Data';

                $db = $this->pejabat_ttd_model->get_by_id($id);
                if ($db->num_rows() > 0) {
                    $row = $db->row();
                    $data['default'] = $row;
                    $data['pejabat'] = $this->pejabat_ttd_model->parsing_pejabat($row->pejabat);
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
            $this->form_validation->set_rules('jenis_laporan', 'Jenis Laporan', 'required');
            //$this->form_validation->set_rules('lokasi', 'Area', 'required|callback_cek_redudance');
            //$this->form_validation->set_rules('ttd_kiri', 'Pejabat Penandatangan', 'callback_cek_pejabat_penandatangan');
            $this->form_validation->set_rules('status', 'Status', 'required');

            if ($this->form_validation->run()) {
                $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                $id = $this->input->post('id');
                $ttd_kiri = $this->input->post('ttd_kiri');
                $ttd_tengah = $this->input->post('ttd_tengah');
                $ttd_kanan = $this->input->post('ttd_kanan');
                $ttd_kiri_nik = $this->input->post('ttd_kiri_nik');
                $ttd_tengah_nik = $this->input->post('ttd_tengah_nik');
                $ttd_kanan_nik = $this->input->post('ttd_kanan_nik');
                $ttd_kiri2_nik = $this->input->post('ttd_kiri2_nik');
                $ttd_tengah2_nik = $this->input->post('ttd_tengah2_nik');
                $ttd_kanan2_nik = $this->input->post('ttd_kanan2_nik');
                $ttd_kiri_keterangan = $this->input->post('ttd_kiri_keterangan');
                $ttd_tengah_keterangan = $this->input->post('ttd_tengah_keterangan');
                $ttd_kanan_keterangan = $this->input->post('ttd_kanan_keterangan');

                $pejabat = array();
                $pejabat['ttd_kiri'] = array(
                    'nik' => array($ttd_kiri_nik, $ttd_kiri2_nik),
                    'keterangan' => $ttd_kiri_keterangan,
                    'status' => $ttd_kiri == 'ttd_kiri' ? true : false
                );
                $pejabat['ttd_tengah'] = array(
                    'nik' => array($ttd_tengah_nik, $ttd_tengah2_nik),
                    'keterangan' => $ttd_tengah_keterangan,
                    'status' => $ttd_tengah == 'ttd_tengah' ? true : false
                );
                $pejabat['ttd_kanan'] = array(
                    'nik' => array($ttd_kanan_nik, $ttd_kanan2_nik),
                    'keterangan' => $ttd_kanan_keterangan,
                    'status' => $ttd_kanan == 'ttd_kanan' ? true : false
                );

                if ($ttd_kanan == true){
                    $posisi = 'kanan';
                }elseif($ttd_tengah == true){
                    $posisi = 'tengah';
                }elseif($ttd_kiri == true){
                    $posisi = 'kiri';
                }
                $data = array(
                    'penghasilan_id' => $this->input->post('jenis_laporan'),
                    'kd_cabang' => $this->input->post('lokasi'),
                    'status' => $this->input->post('status'),
                    'pejabat' => json_encode($pejabat),
                    'date_update' => date('Y-m-d'),
                    'posisi' => $posisi
                );


                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */

                if ($id == '') {
                    if ($this->pejabat_ttd_model->create($data)) {
                        $this->access_right->activity_logs('add', 'Referensi Tunjangan Penampilan');
                        $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                    }
                } else {
                    if ($this->pejabat_ttd_model->update($data, $id)) {
                        $this->access_right->activity_logs('edit', 'Referensi Tunjangan Penampilan');
                        $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table');
                    }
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
        $ttd_kiri = $this->input->post('ttd_kiri');
        $ttd_tengah = $this->input->post('ttd_tengah');
        $ttd_kanan = $this->input->post('ttd_kanan');
        $ttd_kiri_nik = $this->input->post('ttd_kiri_nik');
        $ttd_tengah_nik = $this->input->post('ttd_tengah_nik');
        $ttd_kanan_nik = $this->input->post('ttd_kanan_nik');
        $ttd_kiri_keterangan = $this->input->post('ttd_kiri_keterangan');
        $ttd_tengah_keterangan = $this->input->post('ttd_tengah_keterangan');
        $ttd_kanan_keterangan = $this->input->post('ttd_kanan_keterangan');


        if ($ttd_kiri != '' || $ttd_tengah != '' || $ttd_kanan != '') {
            $status_kiri = true;
            if ($ttd_kiri == 'ttd_kiri') {
                if ($ttd_kiri_nik == '' || $ttd_kiri_keterangan == '') {
                    $status_kiri = false;
                }
            }
            $status_tengah = true;
            if ($ttd_tengah == 'ttd_tengah') {
                if ($ttd_tengah_nik == '' || $ttd_tengah_keterangan == '') {
                    $status_tengah = false;
                }
            }
            $status_kanan = true;
            if ($ttd_kanan == 'ttd_kanan') {
                if ($ttd_kanan_nik == '' || $ttd_kanan_keterangan == '') {
                    $status_kanan = false;
                }
            }

            if ($status_kiri && $status_tengah && $status_kanan) {
                return TRUE;
            } else {
                $this->form_validation->set_message('cek_pejabat_penandatangan', '%s tidak lengkap.');
                return FALSE;
            }
        } else {
            $this->form_validation->set_message('cek_pejabat_penandatangan', '%s harus diisi.');
            return FALSE;
        }
    }

    public function cek_redudance($kd_cabang) {
        $id = $this->input->post('id');
        $jenis_laporan = $this->input->post('jenis_laporan');
        $data = $this->pejabat_ttd_model->get_data(array('a.kd_cabang' => $kd_cabang, 'a.penghasilan_id' => $jenis_laporan, 'a.status' => 't'));
        if ($data->num_rows() > 0) {
            $row = $data->row();
            if ($row->ttd_id != $id) {
                $this->form_validation->set_message('cek_redudance', 'Pengaturan sudah ada.');
                return FALSE;
            } else {
                return TRUE;
            }
        } else {
            return TRUE;
        }
    }

    public function delete($id) {

        if ($this->access_right->otoritas('delete', true)) {
            $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
            if ($this->pejabat_ttd_model->delete($id)) {
                $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
                /* INSERT LOG */
                $this->access_right->activity_logs('delete', 'Pegawai TTD');
                /* END OF INSERT LOG */
            }
            echo json_encode($message);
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
                'just_nama' => $value->nama,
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

/* End of file pejabat_ttd.php */
/* Location: ./application/controllers/pejabat_ttd.php */
