<?php

// ini_set('memory_limit', '-1');
//	author : Dena Agus Suseno

class seleksi_pelamar extends CI_Controller {

    private $class_name;
    private $limit = 10;
    private $limit_pro = 50;
    private $pagesize = 10;
    private $attachment_path;

    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        // Protection
        hprotection::login();
        //$this->access_right->check();

        $this->load->model('seleksi_pelamar_model');
        $this->load->model('rm_newemployee_model');
        $this->load->model('tools');
        $this->load->model('utility');
        $this->load->model('lokasi_kerja_model');
        $this->load->model('unit_kerja_model');

        $this->attachment_path = FCPATH . 'file/foto/';
    }

    public function aktif() {
        //$active_record = $this->db->item('active_group'); 
        echo ACTIVE_GROUP;
    }

    public function tahapan($id, $kd_jabatan) {
        $data['print_group'] = array();

        $this->tools->getMenu('pegawai');

        $data['title'] = '<i class="icon-user"></i> Profil Pelamar Kerja';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');

        $data['button_group'] = array();
        $base_url = base_url() . $this->class_name;
        $base_url_images = base_url() . 'images';
        $data['print_group'] = array(
            anchor(null, '<img src="' . $base_url_images . '/doc_pdf.png" />', array('id' => 'button-print-pdf', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak PDF', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/pdf')),
            anchor(null, '<img src="' . $base_url_images . '/doc_excel.png" />', array('id' => 'button-print-excel', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak Excel', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/excel'))
        );

        $this->load->model('rekrutmen_detail_model');
        $rekrutmen_detail = $this->rekrutmen_detail_model->get_data(array('permintaan_sdm_id' => $id));
        $data['permintaan_sdm_id'] = $id;
        if ($rekrutmen_detail->num_rows() > 0) {
            $data['rekrutmen_detail'] = $rekrutmen_detail->row();
            $data['tahapan_seleksi'] = $this->seleksi_pelamar_model->get_tahapan_seleksi($data['rekrutmen_detail']->id_rekrutmen, $kd_jabatan);
            $data['status_seleksi'] = array('0' => 'Seluruh Data', 't' => 'Lulus', 'f' => 'Tidak Lulus');
            $data['source_tahapan_seleksi'] = base_url() . $this->class_name . '/tahapan_seleksi/' . $id;
            $this->load->model('profil_pelamar_model');
            $data['options_jurusan'] = $this->profil_pelamar_model->options_jurusan();
            $data['options_sekolah'] = $this->profil_pelamar_model->options_sekolah();
            $data['options_jenjang'] = $this->profil_pelamar_model->options_jenjang();

            $this->load->view('template', $data);
        }
    }

    public function proses_seleksi($id_lamar, $id_tahapan, $id_pelamar_tahapan_status = '') {
        $title = 'Proses Seleksi Pegawai';
        $data['form_action'] = $this->class_name . '/proses_tahapan_seleksi';
        $data['title'] = '<i class="icon-edit"></i> ' . $title;
        $temp_nama = $this->seleksi_pelamar_model->get_nama_pelamar($id_lamar);
        $nama = $temp_nama->row();
        $data['nama'] = $nama->nama;
        $temp_nama_tahapan = $this->seleksi_pelamar_model->get_nama_tahapan($id_tahapan);
        $nama_tahapan = $temp_nama_tahapan->row();
        $data['tahapan_seleksi'] = $nama_tahapan->nama;
        $data['id_lamar'] = $id_lamar;
        $data['id_tahapan'] = $id_tahapan;
        $data['id'] = $id_pelamar_tahapan_status;
        if ($id_pelamar_tahapan_status != '') {

            $db = $this->seleksi_pelamar_model->get_by_id_pelamar_tahapan_status($id_pelamar_tahapan_status);
            if ($db->num_rows() > 0) {
                $row = $db->row();
                $data['default'] = $row;
            }
        }
        $temp_nama_tahapan_next = $this->seleksi_pelamar_model->get_nama_tahapan_next($id_tahapan);
        $nama_tahapan_next = NULL;
        foreach ($temp_nama_tahapan_next->result() as $loop) {
            $nama_tahapan_next = $loop->id_tahapan;
        }
        $data['id_tahapan_next'] = $nama_tahapan_next;
        $data['options_seleksi'] = array('' => 'Pilih Status', 't' => 'Lulus', 'f' => 'Tidak Lulus');
        $this->load->view($this->class_name . '/form_proses_seleksi', $data);
    }

    public function proses_tahapan_seleksi() {
        $this->form_validation->set_rules('status_seleksi', 'Status', 'required|trim');

        if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $id = $this->input->post('id');
            //var_dump($id);

            $data = array(
                'id_lamar' => $this->input->post('id_lamar'),
                'id_tahapan' => $this->input->post('id_tahapan'),
                'status' => $this->input->post('status_seleksi'),
            );
            if (empty($id)) {
                if ($this->seleksi_pelamar_model->create_tahapan_status($data)) {
                    $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', 'refresh_filter()');
                    if (($this->input->post('id_tahapan_next')) && ($this->input->post('status_seleksi') == 't')) {
                        $data = array(
                            'id_lamar' => $this->input->post('id_lamar'),
                            'id_tahapan' => $this->input->post('id_tahapan_next'),
                            'status' => 0,
                        );
                        $sukses = $this->seleksi_pelamar_model->create_tahapan_status($data);
                        $sukses = true;
                    }
                    /* INSERT LOG */
                    $this->access_right->activity_logs('add', 'Tahapan Seleksi');
                    /* END OF INSERT LOG */
                }
            } else {
                if ($this->seleksi_pelamar_model->update_tahapan_status($data, $id)) {
                    $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', 'refresh_filter()');
                    if (($this->input->post('id_tahapan_next')) && ($this->input->post('status_seleksi') == 't')) {
                        $data = array(
                            'id_lamar' => $this->input->post('id_lamar'),
                            'id_tahapan' => $this->input->post('id_tahapan_next'),
                            'status' => 0,
                        );
                        $sukses = $this->seleksi_pelamar_model->create_tahapan_status($data);
                    } else if (($this->input->post('id_tahapan_next')) && ($this->input->post('status_seleksi') == 'f')) {
                        $sukses = $this->db->delete('hr_pelamar_tahapan_status', array('id_lamar' => $this->input->post('id_lamar'),
                            'id_tahapan' => $this->input->post('id_tahapan_next')));
                    }
                    /* INSERT LOG */
                    $this->access_right->activity_logs('edit', 'Tahapan Seleksi');
                    /* END OF INSERT LOG */
                }
            }
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }
        echo json_encode($message);
    }

    public function tahapan_seleksi() {
        echo '1';
    }

    public function load($page = 0) {
        $this->load->library("custom_table");
        $table = new stdClass();
        $header[0] = array("ID Pelamar", 1, 1, "Nama Pelamar", 1, 1, "Jenis Kelamin", 1, 1, "Status", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center', 'id_lamar' => 'center', 'nama' => 'center', 'gender' => 'center', 'status' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;
        $table->id = 'mytable';

        $table->model = 'seleksi_pelamar_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);
        echo json_encode($data);
    }

    public function profil() {
        $data['print_group'] = array();

        $this->tools->getMenu('pegawai');

        $data['title'] = '<i class="icon-user"></i> Profil Pelamar Kerja';
        //$data['page'] = "master_pegawai_view/index";
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');

        //if ($this->access_right->otoritas('add')) {
        $data['button_group'] = array();
        //}
        //if ($this->access_right->otoritas('print')) {
        $base_url = base_url() . $this->class_name;
        $base_url_images = base_url() . 'images';
        $data['print_group'] = array(
            anchor(null, '<img src="' . $base_url_images . '/doc_pdf.png" />', array('id' => 'button-print-pdf', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak PDF', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/pdf')),
            anchor(null, '<img src="' . $base_url_images . '/doc_excel.png" />', array('id' => 'button-print-excel', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak Excel', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/excel'))
        );
        //}
        // Config untuk dropdown print, yang menggunakan icon (jQuery select2)
        $base_url = base_url() . $this->class_name;
        $base_url_images = base_url() . 'images';
        $data['dropdown_print_options'] = array(
            '' => array('title' => '-- Pilih Cetak Laporan --', 'icon' => ''),
            $base_url . '/pdf' => array('title' => 'Cetak PDF', 'icon' => $base_url_images . '/doc_pdf.png'),
            $base_url . '/excel' => array('title' => 'Cetak Excel', 'icon' => $base_url_images . '/doc_excel.png')
        );

        $this->load->model('jabatan_model');


        $data['level_options'] = $this->tools->get_level();
        $data['jabatan_options'] = $this->jabatan_model->options('--Semua--');
        $data['jenjang_options'] = $this->tools->get_jenjang();
        $data['lokasikerja_options'] = $this->lokasi_kerja_model->options('--Semua--');
        $data['unitkerja_options'] = $this->unit_kerja_model->options('--Semua--');

        $data['query_cetak'] = $this->seleksi_pelamar_model->return_query();

        $this->load->view('template', $data);
    }

    public function add_manual($id = '') {

        $title = 'Tambah Data Pokok Pelamar';
        $data['form_action'] = $this->class_name . '/simpanManual';
        $data['kota_source'] = base_url($this->class_name . '/get_kota');
        $data['nik_source'] = base_url($this->class_name . '/get_angka');
        $data['page'] = $this->class_name . '/add_manual';

        $data['id'] = $id;
        if ($id != '') {
            $title = 'Edit Data Pokok Pelamar';

            $db = $this->seleksi_pelamar_model->get_by_id($id);
            if ($db->num_rows() > 0) {
                $row = $db->row();
                $data['default'] = $row;
            }
        }

        $data['title'] = '<i class="icon-edit"></i> ' . $title;

        $data['tgl_lahir'] = ''; //date('d-m-Y');
        $data['tgl_masuk'] = ''; //date('d-m-Y');
        $data['tgl_capeg'] = ''; //date('d-m-Y');
        $data['tanggal_sk'] = ''; //date('d-m-Y');

        $this->load->model('kota_model');
        $this->load->model('propinsi_model');
        $this->load->model('lokasi_kerja_model');
        $this->load->model('unit_kerja_model');
        $this->load->model('jabatan_model');
        $this->load->model('level_pendidikan_model');
        $this->load->model('roles_model');
        $this->load->model('status_pegawai_model');

        $data['kota_options'] = $this->kota_model->options('--Pilih Kota--');
        $data['propinsi_options'] = $this->propinsi_model->options('--Pilih Provinsi--');
        $data['level_options'] = $this->level_pendidikan_model->optionskode('--Pilih Pangkat--');
        $data['lokasikerja_options'] = $this->lokasi_kerja_model->options('--Pilih Area--');
        $data['unitkerja_options'] = $this->unit_kerja_model->options('--Pilih Unit Kerja--');
        $data['jabatan_options'] = $this->jabatan_model->options('--Pilih Jabatan--');
        $data['roles_options'] = $this->roles_model->options('--Pilih Roles--');
        $data['status_options'] = $this->status_pegawai_model->options('--Pilih Status Pelamar--');

        $this->load->view('template', $data);
    }

    public function daftar($id = '') {

        $title = 'Buat Akun Baru Pelamar Kerja';
        $data['form_action'] = $this->class_name . '/simpanManual';
        $data['page'] = $this->class_name . '/daftar';
        $data['title'] = '<i class="icon-edit"></i> ' . $title;

        $data['tgl_lahir'] = ''; //date('d-m-Y');

        $this->load->view('template', $data);
    }

    function cetak_paper() {
        //$data['kueri'] = $query_cetak;

        $j_cetak = $query_cetak = $this->input->post('select_cetak');
        //$query_cetak = $this->input->post('query_paper');
        if ($j_cetak == 'Print') {
            //$data['query'] = $query_cetak;
            $data['query'] = $this->seleksi_pelamar_model->return_query();
            $this->load->view("pegawai/cetak/cetak_master_paper", $data);
        } else if ($j_cetak == 'Pdf') {
            $data['query'] = $query_cetak;
            $this->load->view('master_pegawai_view/cetak/cetak_master_pdf', $data);
        } else if ($j_cetak == 'Excel') {
            $data['query'] = $query_cetak;
            $this->load->view('master_pegawai_view/cetak/cetak_master_excel', $data);
        } else if ($j_cetak == 'Konsolidasi') {
            $data['query'] = $this->seleksi_pelamar_model->getReport();
            $this->load->view('master_pegawai_view/cetak/cetak_report', $data);
        }
    }

    //Datatable APPROVAL
    public function load_approval($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("NPP", 1, 1, "Nama Pelamar", 1, 1, "Area", 1, 1, "Unit Kerja", 1, 1, "Jabatan", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;
        $table->id = 'mytable';

        $table->model = 'seleksi_pelamar_model->data_table_approval';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    //Bagian APPROVAL
    public function add_approval() {

        $data['lokasikerja_options'] = $this->lokasi_kerja_model->options('--Pilih Area--');
        $data['unitkerja_options'] = $this->unit_kerja_model->options('--Pilih Unit Kerja--');

        $data['title'] = '<i class="icon-ok"></i> Approval Pelamar';
        $data['page'] = $this->class_name . '/approval';
        $data['data_source'] = base_url($this->class_name . '/load_approval');

        $data['button_group'] = array(
            anchor('pegawai/', '<i class="icon-home"></i> Kembali', array('id' => 'button-add', 'class' => 'btn'))
        );

        $this->load->view('template', $data);
    }

    //Bagian APPROVAL YA
    public function approve($id, $st) {
        $message = array(false, 'Proses gagal', 'Proses gagal.', '');
        if ($this->seleksi_pelamar_model->approve(hgenerator::decode_npp($id), $st)) {
            $message = array(true, 'Proses Berhasil', 'Proses berhasil.', '#content_table');
        }
        echo json_encode($message);
    }

    function simpanManual() {

        $id = $this->input->post('id');
        $kd_roles = $this->session->userdata('kd_roles');
        switch ($kd_roles) {
            case 4:
                $stat_apr = 'T';
                break;
            default :
                $stat_apr = 'F';
                break;
        }

        $this->form_validation->set_message('valid_email', '<b>%s</b> Harus valid.');
        $this->form_validation->set_rules('nama', 'Nama Lengkap (tanpa gelar)', 'required');
        $this->form_validation->set_rules('g_depan', 'Gelar Depan', 'required');
        $this->form_validation->set_rules('g_belakang', 'Gelar Belakang', 'required');
        $this->form_validation->set_rules('tmp_lahir', 'Tempat Lahir', 'required|callback_cektgl');
        $this->form_validation->set_rules('tgl_lahir', 'Tanggal Lahir', 'required|callback_cekTahun');
        $this->form_validation->set_rules('gender', 'Jenis Kelamin', 'required');
        $this->form_validation->set_rules('status_kawin', 'Status Pernikahan', 'required');
        $this->form_validation->set_rules('agama', 'Agama', 'required');
        $this->form_validation->set_rules('suku', 'Suku Marga', 'required');
        $this->form_validation->set_rules('rekening', 'Nomer Rekening', 'required');
        $this->form_validation->set_rules('kebangsaan', 'Kebangsaan', 'required');
        $this->form_validation->set_rules('no_ktp', 'Nomer KTP', 'required');
        $this->form_validation->set_rules('npwp', 'NPWP', 'required');
        $this->form_validation->set_rules('no_jamsostek', 'No.Jamsostek', 'required');
        $this->form_validation->set_rules('alamat', 'Nama Jalan', 'required');
        $this->form_validation->set_rules('rtrw', 'RT/RW', 'required');
        $this->form_validation->set_rules('kelurahan', 'Desa/Kelurahan', 'required');
        $this->form_validation->set_rules('kecamatan', 'Kecamatan', 'required');
        $this->form_validation->set_rules('select_kota', 'Kabupaten/Kota', 'required');
        $this->form_validation->set_rules('select_propinsi', 'Provinsi', 'required');
        $this->form_validation->set_rules('kd_pos', 'Kodepos', 'required|min_length[5]');
        $this->form_validation->set_rules('telpon', 'Telepon', 'required');
        $this->form_validation->set_rules('mobile', 'Nomer HP', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('tgl_masuk', 'Tanggal Masuk', 'required');
        $this->form_validation->set_rules('tgl_capeg', 'Tanggal Capeg', 'required');
        if ($kd_roles == 4) {
            $this->form_validation->set_rules('tanggal_sk', 'Tanggal SK', 'required');
            $this->form_validation->set_rules('no_sk', 'Nomer SK', 'required');
        }

        if ($id == '') {
            $this->form_validation->set_rules('txtnik_hide', 'Nomer NPP', 'required|callback_cekNik');
            $this->form_validation->set_rules('status_kerja_pegawai', 'Jenis Pelamar', 'required');
            $this->form_validation->set_rules('select_jabatan', 'Jabatan', 'required');
            $this->form_validation->set_rules('select_cabang', 'Area', 'required');
            $this->form_validation->set_rules('select_unit_kerja', 'Unit Kerja', 'required');
            $this->form_validation->set_rules('select_level', 'Pangkat Pelamar', 'required');
            $this->form_validation->set_rules('select_roles', 'Informasi Login', 'required');
            $this->form_validation->set_rules('foto', 'Foto Pelamar', 'callback_cekFoto');
        }

        if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            /*
             * If : $id == '', lakukan proses create data
             * Else : lakukan proses update
             */

            $kode = $this->input->post('txtnik_hide');
            $kode_nik = str_replace(' ', '-', $kode);
            $insert_id = $kode;

            $red = base_url($this->class_name . '/tambah/' . $kode_nik);

            if ($id == '') {
                if ($this->seleksi_pelamar_model->tambah_pegawai_baru_model_new()) {
                    $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', $red);
                }
            } else {
                if ($this->seleksi_pelamar_model->edit_employee_model()) {
                    $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', $red);
                }
            }

            //Proses upload foto
            $file_element_name = 'foto';
            if (!empty($_FILES[$file_element_name]["name"]) && !empty($insert_id)) {
                $attachment_path = $this->attachment_path;
                $config['upload_path'] = $attachment_path;
                $config['allowed_types'] = 'gif|jpg|jpeg|png';
                $config['file_name'] = 'foto-' . $kode_nik;

                $this->load->library('upload');
                $this->upload->initialize($config);

                if ($this->upload->do_upload($file_element_name)) {
                    $this->delete_attachment($insert_id, $stat_apr);

                    $data_upload = $this->upload->data();

                    /* PATH */
                    $source = $attachment_path . $data_upload['file_name'];

                    // Permission Configuration
                    chmod($source, 0777);

                    /* Resizing Processing Manipulation : edited by Dena Agus Suseno for PT.Solmit Bangun Indonesia */
                    // Configuration Of Image Manipulation :: Static
                    $this->load->library('image_lib');
                    $img['image_library'] = 'GD2';
                    $img['create_thumb'] = FALSE;
                    $img['maintain_ratio'] = TRUE;

                    /// Limit Width Resize 4cm = 151.181102px
                    $limit_medium = 152;

                    // Size Image Limit was using (LIMIT TOP)
                    $limit_use = $data_upload['image_width'] > $data_upload['image_height'] ? $data_upload['image_width'] : $data_upload['image_height'];

                    // Percentase Resize
                    if ($limit_use > $limit_medium) {
                        $percent_medium = $limit_medium / $limit_use;
                    }

                    ////// Making MEDIUM /////////////
                    $img['width'] = $limit_use > $limit_medium ? $data_upload['image_width'] * $percent_medium : $data_upload['image_width'];
                    $img['height'] = $limit_use > $limit_medium ? $data_upload['image_height'] * $percent_medium : $data_upload['image_height'];

                    // Configuration Of Image Manipulation :: Dynamic
                    $img['thumb_marker'] = 'foto-' . $kode_nik;
                    $img['quality'] = '100%';
                    $img['source_image'] = $source;
                    $img['new_image'] = $source;

                    // Do Resizing
                    $this->image_lib->initialize($img);
                    $this->image_lib->resize();
                    $this->image_lib->clear();

                    $data_save = array(
                        'foto' => $data_upload['file_name']
                    );
                    $this->seleksi_pelamar_model->save_foto($data_save, array('nik' => $insert_id, 'apr' => $stat_apr));
                    $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                }
                @unlink($_FILES[$file_element_name]);
            }
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }
        echo json_encode($message);
    }

    public function delete_attachment($insert_id, $stat_apr) {
        $attachment_path = $this->attachment_path;
        if (!empty($insert_id)) {
            $data = $this->seleksi_pelamar_model->get_detail(array('nik' => $insert_id, 'apr' => $stat_apr))->get();
            foreach ($data->result() as $row) {
                if (!empty($row->foto)) {
                    $file_path = $attachment_path . $row->foto;
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                }
            }
        }
    }

    /* Image Validation Controller : tutorial by : Dena Agus Suseno and edited by Dena Agus Suseno for PT.Solmit Bangun Indonesia */

    public function cekFoto($id) {
        $file_element_name = 'foto';
        //Mengecek inputan kosong atau bukan
        if (empty($_FILES[$file_element_name]["name"])) {
            $this->form_validation->set_message('cekFoto', 'Foto Pelamar harus diisi.');
            return FALSE;
        } else {
            //return TRUE; //Mengecek Lanscape atau Portrait
            $image_info = getimagesize($_FILES[$file_element_name]["tmp_name"]);
            $image_width = $image_info[0];
            $image_height = $image_info[1];

            if ($image_width > $image_height) {
                $this->form_validation->set_message('cekFoto', 'Layout Foto Pelamar harus Portrait');
                return FALSE;
            } else {
                //return TRUE; //Mengecek type file foto
                $tipe_file = $_FILES[$file_element_name]["type"];
                $ext = array('image/gif', 'image/jpg', 'image/jpeg', 'image/png');
                if (!in_array($tipe_file, $ext)) {
                    $this->form_validation->set_message('cekFoto', 'Foto Pelamar yang diupload harus bertipe *.gif, *.jpg, *.jpeg, atau *.png');
                    return FALSE;
                } else {
                    return TRUE;
                }
            }
        }
    }

    public function cekTahun($id) {
        $tgl_lahir = $this->input->post('tgl_lahir');
        $tahun_lahir = date('Y', strtotime($tgl_lahir));
        $range = 18;
        $thn_skrg = date('Y');
        if (($thn_skrg - $tahun_lahir) <= $range) {
            $this->form_validation->set_message('cekTahun', 'Tahun Lahir <b>' . $tahun_lahir . '</b> harus sesuai tahun produktifitas kerja.');
            return FALSE;
        } else {
            return TRUE;
        }
    }

    public function tambah($id = '', $kode_nik = null) {

        $data['id'] = str_replace('-', ' ', $id);
        $kode_nik = str_replace(' ', '-', $id);
        $kode = str_replace(' ', '-', $id);
        $data['kode'] = $kode;

        //$data['id'] = $id;
        if (empty($id)) {
            $judul = 'Tambah';
        } else {
            $judul = 'Edit';
            $db = $this->seleksi_pelamar_model->get_by_id($kode);
            if ($db->num_rows() > 0) {
                $row = $db->row();
                $data['default'] = $row;
            }
        }
        $data['title'] = '<i class="icon-user"></i> ' . $judul . ' Profil Pelamar';
        $data['title_keluarga'] = '<i class="icon-user-md"></i> Data Keluarga Pelamar';
        $data['title_pendidikan'] = '<i class="icon-book"></i> Data Pendidikan Pelamar';
        $data['title_pelatihan'] = '<i class="icon-text-width"></i> Data Pelatihan Pelamar';
        $data['title_karir'] = '<i class="icon-chevron-up"></i> Data Karir Pelamar';
        $data['title_jabatan'] = '<i class="icon-briefcase"></i> Data History Jabatan Pelamar';

        $data['page'] = $this->class_name . '/tambah';
        $data['form_action'] = $this->class_name . '/simpanManual';
        $data['kota_source'] = base_url($this->class_name . '/get_kota');

        $data['data_source_keluarga'] = base_url($this->class_name . '/load_keluarga'); //Keluarga
        $data['data_source_pendidikan'] = base_url($this->class_name . '/load_pendidikan'); //Pendidikan
        $data['data_source_pelatihan'] = base_url($this->class_name . '/load_pelatihan'); //Pelatihan
        $data['data_source_karir'] = base_url($this->class_name . '/load_karir'); //Karir
        $data['data_source_jabatan'] = base_url($this->class_name . '/load_jabatan'); //Jabatan


        $data['button_group'] = array(
            anchor('pegawai', '<i class="icon-home"></i> Kembali', array('id' => 'button-add', 'class' => 'btn'))
        );
        $data['button_group_keluarga'] = array(
            anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add-keluarga', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id, \'#form-content-keluarga\')', 'data-source' => base_url('pelamar_keluarga/form_keluarga/0/' . $kode_nik)))
        );
        $data['button_group_pendidikan'] = array(
            anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add-pendidikan', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id, \'#form-content-pendidikan\')', 'data-source' => base_url('pelamar_pendidikan/form_pendidikan/0/' . $kode_nik)))
        );
        $data['button_group_pelatihan'] = array(
            anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add-pelatihan', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id, \'#form-content-pelatihan\')', 'data-source' => base_url('pelamar_pelatihan/form_pelatihan/0/' . $kode_nik)))
        );
        $data['button_group_karir'] = array(
            anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add-karir', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id, \'#form-content-karir\')', 'data-source' => base_url('pelamar_karir/form_karir/0/' . $kode_nik)))
        );
        $data['button_group_jabatan'] = array(
        );

        $data['tgl_lahir'] = ''; //date('d-m-Y');
        $data['tgl_masuk'] = ''; //date('d-m-Y');
        $data['tgl_capeg'] = ''; //date('d-m-Y');
        $data['tanggal_sk'] = ''; //date('d-m-Y');

        $this->load->model('kota_model');
        $this->load->model('propinsi_model');
        $this->load->model('lokasi_kerja_model');
        $this->load->model('unit_kerja_model');
        $this->load->model('jabatan_model');
        $this->load->model('level_pendidikan_model');
        $this->load->model('roles_model');

        $data['kota_options'] = $this->kota_model->options('--Pilih Kota--');
        $data['propinsi_options'] = $this->propinsi_model->options('--Pilih Provinsi--');
        $data['level_options'] = $this->level_pendidikan_model->optionskode('--Pilih Level--');
        $data['lokasikerja_options'] = $this->lokasi_kerja_model->options('--Pilih Area--');
        $data['unitkerja_options'] = $this->unit_kerja_model->options('--Pilih Unit Kerja--');
        $data['jabatan_options'] = $this->jabatan_model->options('--Pilih Jabatan--');
        $data['roles_options'] = $this->roles_model->options('--Pilih Roles--');

        $this->load->view('template', $data);
    }

    public function tambah_detail($id = '', $kode_nik = null) {
        $data['form_name'] = "form_daftar";
        $data['form_action'] = base_url() . 'seleksi_pelamar/simpan_nilai';
        $data['query'] = $this->seleksi_pelamar_model->get_detail_nilai($id);
        foreach ($data['query'] as $row) {
            $kd_jabatan = $row->kd_jabatan;
            $id_rekrutmen = $row->id_rekrutmen;
        }
        $data['id_lamaran_temp'] = $id;
        $data['tahapan_seleksi'] = $this->seleksi_pelamar_model->tahapan_seleksi($id_rekrutmen, $kd_jabatan);
        $this->load->view($this->class_name . '/tambah_detail', $data);
    }

    public function compare($id = '', $kode_nik = null) {

        $data['id'] = str_replace('-', ' ', $id);
        $kode_nik = str_replace(' ', '-', $id);
        $kode = str_replace(' ', '-', $id);
        $data['kode'] = $kode;

        if (empty($id)) {
            $judul = 'Tambah';
        } else {
            $judul = 'Bandingkan Data';
            $db = $this->seleksi_pelamar_model->get_by_id($kode, false);
            if ($db->num_rows() > 0) {
                $row = $db->result();
                $data['default'] = $row;
            }
        }

        $data['title'] = '<i class="icon-zoom-in"></i> ' . $judul . ' Profil Pelamar';
        $data['title_keluarga'] = '<i class="icon-user-md"></i> Data Keluarga Pelamar';
        $data['title_pendidikan'] = '<i class="icon-book"></i> Data Pendidikan Pelamar';
        $data['title_pelatihan'] = '<i class="icon-text-width"></i> Data Pelatihan Pelamar';
        $data['title_karir'] = '<i class="icon-chevron-up"></i> Data Karir Pelamar';

        $data['page'] = $this->class_name . '/compare';
        $data['form_action'] = $this->class_name . '/simpanManual';

        $data['data_source_keluarga'] = base_url($this->class_name . '/load_keluarga_detail'); //Keluarga
        $data['data_source_pendidikan'] = base_url($this->class_name . '/load_pendidikan_detail'); //Pendidikan
        $data['data_source_pelatihan'] = base_url($this->class_name . '/load_pelatihan_detail'); //Pelatihan
        $data['data_source_karir'] = base_url($this->class_name . '/load_karir_detail'); //Karir


        $data['button_group'] = array(
            anchor(null, '<i class="icon-home"></i> Kembali', array('id' => 'button-add', 'class' => 'btn', 'onclick' => 'window.history.go(-1)'))
        );
        $data['button_group_keluarga'] = array(
                //anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add-keluarga', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id, \'#form-content-keluarga\')', 'data-source' => base_url('pegawai_keluarga/form_keluarga/0/' . $kode_nik)))
        );
        $data['button_group_pendidikan'] = array(
                //anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add-pendidikan', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id, \'#form-content-pendidikan\')', 'data-source' => base_url('pegawai_pendidikan/form_pendidikan/0/' . $kode_nik)))
        );
        $data['button_group_pelatihan'] = array(
                //anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add-pelatihan', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id, \'#form-content-pelatihan\')', 'data-source' => base_url('pegawai_pelatihan/form_pelatihan/0/' . $kode_nik)))
        );
        $data['button_group_karir'] = array(
                //anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add-karir', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id, \'#form-content-karir\')', 'data-source' => base_url('pegawai_karir/form_karir/0/' . $kode_nik)))
        );

        $data['tgl_lahir'] = ''; //date('d-m-Y');
        $data['tgl_masuk'] = ''; //date('d-m-Y');
        $data['tgl_capeg'] = ''; //date('d-m-Y');
        $data['tanggal_sk'] = ''; //date('d-m-Y');

        $this->load->model('kota_model');
        $this->load->model('propinsi_model');
        $this->load->model('lokasi_kerja_model');
        $this->load->model('unit_kerja_model');
        $this->load->model('jabatan_model');
        $this->load->model('level_pendidikan_model');
        $this->load->model('roles_model');

        $data['kota_options'] = $this->kota_model->options('--Pilih Kota--');
        $data['propinsi_options'] = $this->propinsi_model->options('--Pilih Provinsi--');
        $data['level_options'] = $this->level_pendidikan_model->optionskode('--Pilih Level--');
        $data['lokasikerja_options'] = $this->lokasi_kerja_model->options('--Pilih Area--');
        $data['unitkerja_options'] = $this->unit_kerja_model->options('--Pilih Unit Kerja--');
        $data['jabatan_options'] = $this->jabatan_model->options('--Pilih Jabatan--');
        $data['roles_options'] = $this->roles_model->options('--Pilih Roles--');

        //$this->load->view('template', $data);
        $this->load->view($this->class_name . '/compare', $data);
    }

    public function edit($id) {
        $this->tambah($id);
    }

    public function detail($id = '') {
        if (empty($id))
            $id = $this->input->post('id');
        $this->tambah_detail($id);
    }

    //Load KELUARGA
    public function load_keluarga($page = 0) {
        $this->load->model('pegawai_keluarga_model');
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Status", 1, 1, "Nama", 1, 1, "Jenis", 1, 1, "Akte", 1, 1, "Pendidikan", 1, 1, "Nikah", 1, 1, "Keterangan", 1, 1, "Tempat Lahir", 1, 1, "Tanggal Lahir", 1, 1, "Alamat", 1, 1, "Agama", 1, 1, "Gender", 1, 1, "Kewarganegaraan", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center', 'keluarga_gender' => 'center', 'jenjang' => 'center', 'keluarga_status' => 'center', 'keluarga_nama' => 'center', 'keluarga_jenis' => 'center', 'keluarga_akte' => 'center', 'status_nikah' => 'center', 'keluarga_keterangan' => 'center', 'keluarga_tempat_lahir' => 'center', 'keluarga_tanggal_lahir' => 'center', 'keluarga_agama' => 'center', 'keluarga_kewarganegaraan' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;

        $table->model = 'pegawai_keluarga_model->data_table';
        $table->limit = $this->limit_pro;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function load_keluarga_detail($page = 0) {
        $this->load->model('pegawai_keluarga_model');
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Status", 1, 1, "Nama", 1, 1, "Jenis", 1, 1, "Akte", 1, 1, "Pendidikan", 1, 1, "Nikah", 1, 1, "Keterangan", 1, 1, "Tempat Lahir", 1, 1, "Tanggal Lahir", 1, 1, "Alamat", 1, 1, "Agama", 1, 1, "Gender", 1, 1, "Kewarganegaraan", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center', 'keluarga_gender' => 'center', 'jenjang' => 'center', 'keluarga_status' => 'center', 'keluarga_nama' => 'center', 'keluarga_jenis' => 'center', 'keluarga_akte' => 'center', 'status_nikah' => 'center', 'keluarga_keterangan' => 'center', 'keluarga_tempat_lahir' => 'center', 'keluarga_tanggal_lahir' => 'center', 'keluarga_agama' => 'center', 'keluarga_kewarganegaraan' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;

        $table->model = 'pegawai_keluarga_model->data_table_detail';
        $table->limit = $this->limit_pro;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    //Load PENDIDIKAN
    public function load_pendidikan($page = 0) {
        $this->load->model('pegawai_pendidikan_model');
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Nama Pendidikan", 1, 1, "Jenjang", 1, 1, "Jurusan", 1, 1, "Masuk", 1, 1, "Keluar", 1, 1, "No.Ijazah", 1, 1, "Tanggal Ijazah", 1, 1, "Gelar", 1, 1, "Nilai Akhir", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center', 'jenjang' => 'center', 'jurusan' => 'center', 'tahun_masuk' => 'center', 'tahun_keluar' => 'center', 'tanggal_ijazah' => 'center', 'gelar' => 'center', 'nilai' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;

        $table->model = 'pegawai_pendidikan_model->data_table';
        $table->limit = $this->limit_pro;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function load_pendidikan_detail($page = 0) {
        $this->load->model('pegawai_pendidikan_model');
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Nama Pendidikan", 1, 1, "Jenjang", 1, 1, "Jurusan", 1, 1, "Masuk", 1, 1, "Keluar", 1, 1, "No.Ijazah", 1, 1, "Tanggal Ijazah", 1, 1, "Gelar", 1, 1, "Nilai Akhir", 1, 1, "Attachmen", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center', 'jenjang' => 'center', 'jurusan' => 'center', 'tahun_masuk' => 'center', 'tahun_keluar' => 'center', 'tanggal_ijazah' => 'center', 'gelar' => 'center', 'nilai' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;

        $table->model = 'pegawai_pendidikan_model->data_table_pelamar';
        $table->limit = $this->limit_pro;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    //Load PELATIHAN
    public function load_pelatihan($page = 0) {
        $this->load->model('pegawai_pelatihan_model');
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Nama Kursus", 1, 1, "Lembaga", 1, 1, "Alamat", 1, 1, "Masuk", 1, 1, "Keluar", 1, 1, "No.Sertifikat", 1, 1, "Tanggal Sertifikat", 1, 1, "Nilai", 1, 1, "Lulus", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center', 'nama_kursus' => 'center', 'tanggal_masuk' => 'center', 'tanggal_keluar' => 'center', 'no_sertifikat' => 'center', 'tanggal_sertifikat' => 'center', 'lulus' => 'center', 'nilai' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;

        $table->model = 'pegawai_pelatihan_model->data_table';
        $table->limit = $this->limit_pro;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function load_pelatihan_detail($page = 0) {
        $this->load->model('pegawai_pelatihan_model');
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Nama Kursus", 1, 1, "Lembaga", 1, 1, "Alamat", 1, 1, "Masuk", 1, 1, "Keluar", 1, 1, "No.Sertifikat", 1, 1, "Tanggal Sertifikat", 1, 1, "Nilai", 1, 1, "Lulus", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center', 'nama_kursus' => 'center', 'tanggal_masuk' => 'center', 'tanggal_keluar' => 'center', 'no_sertifikat' => 'center', 'tanggal_sertifikat' => 'center', 'lulus' => 'center', 'nilai' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;

        $table->model = 'pegawai_pelatihan_model->data_table_detail';
        $table->limit = $this->limit_pro;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    //Load KARIR
    public function load_karir($page = 0) {
        $this->load->model('pegawai_karir_model');
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Nama Perusahaan", 1, 1, "Nama Pekerjaan", 1, 1, "Jabatan Terakhir", 1, 1, "Masuk", 1, 1, "Keluar", 1, 1, "Gaji Terakhir(Rp.)", 1, 1, "Alasan Keluar", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center', 'gaji' => 'right', 'jabatan_terakhir' => 'center', 'tanggal_masuk' => 'center', 'tanggal_keluar' => 'center', 'nama_perusahaan' => 'center', 'nama_pekerjaan' => 'center', 'alasan_keluar' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;

        $table->model = 'pegawai_karir_model->data_table';
        $table->limit = $this->limit_pro;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function load_karir_detail($page = 0) {
        $this->load->model('pegawai_karir_model');
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Nama Perusahaan", 1, 1, "Alamat Pekerjaan", 1, 1, "Nomor Kontak Perusahaan", 1, 1, "Jabatan", 1, 1, "Bidang Pekerjaan", 1, 1, "Tanggal Masuk", 1, 1, "Tanggal Keluar", 1, 1, "Gaji terakhir", 1, 1, "Alasan keluar", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center', 'gaji' => 'right', 'jabatan_terakhir' => 'center', 'tanggal_masuk' => 'center', 'tanggal_keluar' => 'center', 'nama_perusahaan' => 'center', 'nama_pekerjaan' => 'center', 'alasan_keluar' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;

        $table->model = 'pegawai_karir_model->data_table_pelamar';
        $table->limit = $this->limit_pro;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    //Load HISTORY JABATAN
    public function load_jabatan($page = 0) {
        $this->load->model('jabatan_pegawai_model');
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Jabatan", 1, 1, "Unit Kerja", 1, 1, "Area", 1, 1, "Pangkat", 1, 1, "Nomor SK", 1, 1, "Tanggal SK", 1, 1, "Tanggal Mulai Berlaku", 1, 1);
        $table->header = $header;
        $table->align = array('nama_jabatan' => 'center', 'nama_unit_kerja' => 'center', 'nama_cabang' => 'center', 'kd_level' => 'center', 'no_sk' => 'center', 'tanggal_sk' => 'center', 'tanggal_mulai_berlaku' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;

        $table->model = 'jabatan_pegawai_model->data_table';
        $table->limit = $this->limit_pro;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function load_jabatan_detail($page = 0) {
        $this->load->model('jabatan_pegawai_model');
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Jabatan", 1, 1, "Unit Kerja", 1, 1, "Area", 1, 1, "Pangkat", 1, 1, "Nomor SK", 1, 1, "Tanggal SK", 1, 1, "Tanggal Mulai Berlaku", 1, 1);
        $table->header = $header;
        $table->align = array('nama_jabatan' => 'center', 'nama_unit_kerja' => 'center', 'nama_cabang' => 'center', 'kd_level' => 'center', 'no_sk' => 'center', 'tanggal_sk' => 'center', 'tanggal_mulai_berlaku' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;

        $table->model = 'jabatan_pegawai_model->data_table_detail';
        $table->limit = $this->limit_pro;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function cekNik($id) {
        $cek = $this->seleksi_pelamar_model->get_data(array('a.nik' => $id));
        if ($cek->num_rows() > 0) {
            $this->form_validation->set_message('cekNik', 'Nomer NPP <b>' . $id . '</b> sudah digunakan.');
            return FALSE;
        } else {
            return TRUE;
        }
    }

    //Fungsi untuk mencetak Laporan Daftar Pelamar dalam bentuk PDF
    public function pdf() {
        $this->load->library("custom_table");
        $this->load->helper('hpdf');

        $pdf = new hpdf('A4-L');

        $pdf->judul('Daftar Pelamar');

        $table = new stdClass();
        $header[0] = array("ID PELAMAR", 1, 1, "Nama Pelamar", 1, 1, "Email", 1, 1, "Gender", 1, 1);
        $table->header = $header;
        $table->align = array('nik' => 'center', 'kd_level' => 'center', 'jenjang' => 'center', 'gender' => 'center');
        $table->style = "table";
        $table->numbering = false;
        $table->info_cell = false;
        $table->kolom = 9;

        $table->model = 'seleksi_pelamar_model->data_table_cetak';
        $data = $this->custom_table->generate($table);

        $pdf->html($data['table']);
        $pdf->cetak();
    }

    //Fungsi untuk mencetak Laporan Daftar Pelamar dalam bentuk EXCEL
    public function excel() {
        $this->load->helper('hexcel');
        $excel = new hexcel();

        // Defult Border
        $defaultBorder = array(
            'style' => PHPExcel_Style_Border::BORDER_THIN,
            'color' => array('rgb' => '000000')
        );

        $excel->getDefaultStyle()->getFont()->setName('Arial');
        $excel->getDefaultStyle()->getFont()->setSize(8);
        $excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

        // Set Active Sheet 1
        $excel->setActiveSheetIndex(0);
        $sheet = $excel->getActiveSheet();

        // Seting Halaman
        $excel->page_setup($sheet, PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4, PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
        $excel->margin($sheet, 0.3, 0.3, 0.5, 0.5, 0.5, 0.5);

        // Judul
        $sheet->setCellValue('A1', 'DAFTAR PEGAWAI');
        $sheet->mergeCells('A1:I1');
        $sheet->getRowDimension(1)->setRowHeight(27);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1')->applyFromArray(array('font' => array('bold' => true, 'size' => 11)));

        // Set Lebar Kolom
        $sheet->getColumnDimension('A')->setWidth(13.33);
        $sheet->getColumnDimension('B')->setWidth(32.67);
        $sheet->getColumnDimension('C')->setWidth(24);
        $sheet->getColumnDimension('D')->setWidth(26.5);


        // Set Header Table
        $sheet->setCellValue('A2', 'NPP');
        $sheet->setCellValue('B2', 'Nama Pelamar');
        $sheet->setCellValue('C2', 'Email Pelamar');
        $sheet->setCellValue('D2', 'Gender');
        $sheet->getStyle('A2:I2')->applyFromArray(array('font' => array('bold' => true), 'borders' => array('inside' => $defaultBorder, 'outline' => $defaultBorder)));
        $sheet->getStyle('A2:I2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(2, 2);

        // Set Content Table
        $data = $this->seleksi_pelamar_model->data_table_cetak();

        $start_row = 3;
        $idx = $start_row - 1;
        if ($data['total'] > 0) {
            foreach ($data['rows'] as $value) {
                $idx++;
                $sheet->setCellValueExplicit('A' . $idx, $value['id_lamar'], PHPExcel_Cell_DataType::TYPE_STRING);
                $sheet->setCellValue('B' . $idx, $value['nama']);
                $sheet->setCellValue('C' . $idx, $value['email']);
                $sheet->setCellValue('D' . $idx, $value['gender']);
            }

            $sheet->getStyle('A' . $start_row . ':I' . $idx)->applyFromArray(array('borders' => array('inside' => $defaultBorder, 'outline' => $defaultBorder)));
            $sheet->getStyle('A' . $start_row . ':A' . $idx)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('F' . $start_row . ':I' . $idx)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        } else {
            $sheet->setCellValue('A' . $start_row, 'Data tidak ditemukan');
            $sheet->mergeCells('A' . $start_row . ':I' . $start_row);
            $sheet->getStyle('A' . $start_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A' . $start_row . ':I' . $start_row)->applyFromArray(array('borders' => array('inside' => $defaultBorder, 'outline' => $defaultBorder)));
        }

        // Proses Generate Excel
        $tgl = date("dmY");
        hexcel::simpan('pegawai_' . $tgl, $excel, 'Excel2007');
    }

    function cetak_detail_pegawai($nik) {
        $this->load->model('pegawai_keluarga_model');
        $this->load->model('pegawai_pendidikan_model');
        $this->load->model('pegawai_pelatihan_model');
        $this->load->model('pegawai_karir_model');
        $this->load->model('penghargaan_pegawai_model');
        $this->load->model('hukuman_pegawai_model');
        $nwnik = hgenerator::decode_npp($nik);
        $data['data_pegawai'] = $this->seleksi_pelamar_model->get_data(array('a.id_lamar' => $nwnik));
        //$data['data_keluarga'] = $this->pegawai_keluarga_model->get_data(array('a.id_lamar' => $nwnik));
        $data['data_pendidikan'] = $this->pegawai_pendidikan_model->get_data_pelamar(array('a.id_lamar' => $nwnik));
        //$data['data_kursus'] = $this->pegawai_pelatihan_model->get_data(array('a.id_lamar' => $nwnik));
        $data['data_karir'] = $this->pegawai_karir_model->get_data_pelamar(array('a.id_lamar' => $nwnik));
        //$data['data_jabatan'] = $this->seleksi_pelamar_model->load_jabatan($nwnik);
        //$data['data_pangkat'] = $this->seleksi_pelamar_model->load_pangkat($nwnik);
        //$data['data_penghargaan'] = $this->penghargaan_pegawai_model->get_data(array('a.id_lamar' => $nwnik));
        //$data['data_hukuman'] = $this->hukuman_pegawai_model->get_data(array('a.id_lamar' => $nwnik));

        $this->load->library("custom_table");
        $this->load->helper('hpdf');

        $pdf = new hpdf('A4');

        //$pdf->judul('Detail Pelamar');

        $pdf->html($this->load->view("seleksi_pelamar/cetak/detail_pegawai", $data, true));
        $pdf->cetak();
    }

    public function get_kota() {
        $this->load->model('kota_model');
        $kode = $this->input->post('kode');
        $selected = $this->input->post('selected');

        $options = array(null => '--Pilih Kabupaten/Kota--');

        if (!empty($kode)) {
            $data = $this->kota_model->get_data(array('a.kd_propinsi' => $kode));
            foreach ($data->result() as $value) {
                $options[$value->kd_kota] = $value->nama_kota;
            }
        }

        echo json_encode(hgenerator::array_to_option($options, $selected));
    }

    public function get_npp() {
        $kode = $this->input->post('kode');
        if (!empty($kode)) {
            $prefix_npp = $kode . date('Ym');
            $npp = $this->seleksi_pelamar_model->get_generate($prefix_npp);
        } else {
            $npp = '';
        }
        echo json_encode($npp);
    }

    //add
    function employee_seleksi() {
        $unit_kerja = $this->input->post('unit_kerja');
        $lokasi_kerja = $this->input->post('lokasi_kerja');
        $this->load->model('tools');
        $this->seleksi_pelamar_model->limit = $this->pagesize;
        $this->seleksi_pelamar_model->offset = 0;
        $data['numrec'] = $this->seleksi_pelamar_model->count_pegawai();
        //$cekFlowPenempatan = $this->seleksi_pelamar_model->cekStatusFlowPenempatan();

        $data['data_last_cab'] = $this->tools->load_lokasi_spec($lokasi_kerja);
        $data['data_last_uk'] = $this->tools->load_unit_kerja_spec($unit_kerja);
        $data['nik_pegawai'] = $this->tools->load_nik_nama_pegawai();
        //$data['cekFlow'] = $cekFlowPenempatan->num_rows();
        $data['data_pegawai'] = $this->seleksi_pelamar_model->load_data_semua_pegawai();
        $data['level'] = $this->tools->get_level();
        $data['jabatan'] = $this->tools->get_jabatan();
        $data['data_unit_kerja'] = $this->tools->load_unit_kerja();
        $data['data_cabang'] = $this->tools->load_lokasi_kerja();
        $data['combo_tahun'] = $this->seleksi_pelamar_model->getComboTahun();
        $data['combo_jenjang'] = $this->seleksi_pelamar_model->getComboJenjang();
        $data['page'] = "master_pegawai_view/employee_seleksi";
        $data['approve'] = $this->utility->cekApprove($this->session->userdata('user_id'), $this->session->userdata('id_menu'));
        $this->load->view("template", $data);
    }

    function get_data() {
        if (isset($_POST['pageNumber']) && $_POST['pageNumber'] != NULL) {
            $idoffset = $_POST['pageNumber'] - 1;
        } else
            $idoffset = 0;
        $this->seleksi_pelamar_model->limit = $this->pagesize;
        $this->seleksi_pelamar_model->offset = $idoffset * $this->pagesize;
        $result['offset'] = 0;
        $result['numrec'] = $this->seleksi_pelamar_model->count_pegawai();
        $result['query'] = $this->seleksi_pelamar_model->load_data_semua_pegawai();
        $result['query_cetak'] = $this->seleksi_pelamar_model->return_query();
        $jumlah = count($result['query']);
        $this->load->view('master_pegawai_view/search', $result);
    }

    //add
    function get_data_seleksi() {
        if (isset($_POST['pageNumber']) && $_POST['pageNumber'] != NULL) {
            $idoffset = $_POST['pageNumber'] - 1;
        } else
            $idoffset = 0;
        $this->rm_newemployee_model->limit = $this->pagesize;
        $this->rm_newemployee_model->offset = $idoffset * $this->pagesize;
        $result['offset'] = 0;
        $result['numrec'] = $this->rm_newemployee_model->count_seleksi();
        $result['query'] = $this->rm_newemployee_model->load_data_from_seleksi();
        $result['query_cetak'] = $this->rm_newemployee_model->print_seleksi();
        $jumlah = count($result['query']);
        $this->load->view('master_pegawai_view/search_seleksi', $result);
    }

    function get_data_approval() {
        if (isset($_POST['pageNumber']) && $_POST['pageNumber'] != NULL) {
            $idoffset = $_POST['pageNumber'] - 1;
        } else
            $idoffset = 0;
        $this->seleksi_pelamar_model->limit = $this->pagesize;
        $this->seleksi_pelamar_model->offset = $idoffset * $this->pagesize;
        $result['offset'] = 0;
        $result['numrec'] = $this->seleksi_pelamar_model->count_approval();
        $result['data_pegawai'] = $this->seleksi_pelamar_model->load_approval_pegawai();
        $this->load->view('master_pegawai_view/master_pegawai_approval_2', $result);
    }

    function add_new_employee_form() {
        $data['nik_perm'] = $this->seleksi_pelamar_model->load_permitaan();
        $data['data_permintaan'] = $this->seleksi_pelamar_model->load_no_seleksi_mdl();
        $data['page'] = "master_pegawai_view/master_pegawai_pilih_dan_penempatan";
        $this->load->view("template", $data);
    }

    function search_peg_sesuai($id_permintaan) {
        $nik_perm = $id_permintaan;
        $data['noid_peminta'] = $nik_perm;
        $data['data_permintaan'] = $this->seleksi_pelamar_model->load_no_seleksi_mdl($nik_perm);
        $this->load->view("master_pegawai_view/form_penempatan", $data);
    }

    function kirim_data_pegawai_baru() {
        $no_seleksi = $this->input->post('select_noid_seleksi');
        $nik = $this->input->post('select_nik_perm');
        if ($no_seleksi == '') {
            echo "<script>alert('No Seleksi Harus Diisi')</script>";
            $this->add_new_employee_form();
        }
        if ($nik == '') {
            echo "<script>alert('Permintaan Pengisian Jabatan  Harus Diisi')</script>";
            $this->add_new_employee_form();
        }
        if ($no_seleksi != '' and $nik != '') {
            $this->load->model('user_model');
            $data['data_grup'] = $this->user_model->retrieve_grup_roles();
            $nomor_seleksi = $this->input->post("no_select_pegawai");
            $jabatan = $this->input->post("select_nik_perm");
            $data['propinsi'] = $this->seleksi_pelamar_model->load_propinsi();
            $data['kota'] = $this->seleksi_pelamar_model->load_kota();
            $data['data_pegawai'] = $this->seleksi_pelamar_model->load_data_from_seleksi();
            $data['data_permintaan'] = $this->seleksi_pelamar_model->load_permintaan_pegawai();
            $data['page'] = "master_pegawai_view/master_pegawai_tambah";
            $this->load->view("template", $data);
        }
    }

    function add_new_employee() {
        $nik = $this->input->post('nik');
        $q = $this->db->query("select nik from hr_pegawai where nik='$nik'");
        $rows = $q->num_rows();
        if ($rows == 0) {
            $this->db->trans_start();
            $this->seleksi_pelamar_model->updateJmlPermintaan();
            $this->db->trans_complete();
            $tgl_sk = date('Y-m-d', strtotime($this->input->post('tgl_sk')));
            echo"<script> alert($tgl_sk)</script>";
            //------- isi log pegawai ------/
            $this->load->model('log_activity');
            $this->log_activity->insert_to_log('Menambah Data  Pelamar Baru');
            //------------------------------//
            $this->seleksi_pelamar_model->tambah_pegawai_baru_mdl();
            $data['data_pegawai'] = $this->seleksi_pelamar_model->load_data_semua_pegawai();
            $data['page'] = "master_pegawai_view/main";
            $this->load->view("template", $data);
        } else {
            echo"<script> alert('Nik Sudah Tersedia Harap Diulang....')</script>";
        }
    }

    function disabled_user() {
        $this->seleksi_pelamar_model->limit = 10;
        $this->seleksi_pelamar_model->offset = 0;
        $query = $this->seleksi_pelamar_model->load_data_semua_pegawai();
        $numrec = $this->seleksi_pelamar_model->count_pegawai();
        $data['numrec'] = $this->seleksi_pelamar_model->count_pegawai();
        $this->seleksi_pelamar_model->disabled_user_mdl();
    }

    function load_data_from_seleksi() {
        $this->load->model('tools');
        $data['data_pegawai'] = $this->seleksi_pelamar_model->load_data_from_seleksi();
        $data['no_seleksi'] = $this->seleksi_pelamar_model->load_no_seleksi_mdl();
        $data['nik_perm'] = $this->seleksi_pelamar_model->load_permitaan();
        $data['propinsi'] = $this->seleksi_pelamar_model->load_propinsi();
        $data['kota'] = $this->seleksi_pelamar_model->load_kota();
        $data['data_permintaan'] = $this->seleksi_pelamar_model->load_permintaan_pegawai();
        $data['page'] = "master_pegawai_view/master_pegawai_tambah";
        $this->load->view("template", $data);
    }

    function load_permintaan_pegawai() {
        $data['data_permintaan'] = $this->seleksi_pelamar_model->load_permintaan_pegawai();
        $data['page'] = "master_pegawai_view/master_pegawai_tambah";
        $this->load->view("template", $data);
    }

    function pencarian_pegawai() {
        $data['data_pegawai'] = $this->seleksi_pelamar_model->load_data_cari_pegawai();
        $data['page'] = "master_pegawai_view/main";
        $this->load->view("template", $data);
    }

    function edit_employee() {
        $kd_roles = $this->session->userdata('kd_roles');
        $this->seleksi_pelamar_model->limit = 10;
        $this->seleksi_pelamar_model->offset = 0;
        $query = $this->seleksi_pelamar_model->load_data_semua_pegawai();
        $numrec = $this->seleksi_pelamar_model->count_pegawai();
        $data['numrec'] = $this->seleksi_pelamar_model->count_pegawai();
        //------- isi log pegawai ------/
        $this->load->model('log_activity');
        $this->log_activity->insert_to_log('Merubah Data  Pelamar');
        //------------------------------//
        $this->seleksi_pelamar_model->edit_employee_mdl();
        $data['nik_pegawai'] = $this->tools->load_nik_nama_pegawai();
        $data['data_pegawai'] = $this->seleksi_pelamar_model->load_data_semua_pegawai();
        $data['page'] = "master_pegawai_view/main";
        $cekFlowPenempatan = $this->seleksi_pelamar_model->cekStatusFlowPenempatan();
        $data['cekFlow'] = $cekFlowPenempatan->num_rows();
        $this->index();
    }

    //add
    function add_employee_seleksi($jbsid) {
        $this->load->model('user_model');
        $data['title'] = "Tambah Pelamar Dari Seleksi Online";

        $this->load->model('rjsprofile_model');
        $data['data_pegawai'] = $this->rjsprofile_model->get_by_id($jbsid);

        //pengalaman kerja
        $this->load->model('rjsemployement_model');
        $data['employment'] = $this->rjsemployement_model->get_by_jbsid($jbsid);

        //pendidikan
        $this->load->model('rjseducation_model');
        $data['education'] = $this->rjseducation_model->get_by_jbsid($jbsid);

        //pelatihan
        $this->load->model('rjscourse_model');
        $data['course'] = $this->rjscourse_model->get_by_jbsid($jbsid);

        //urutan utk nik
        $data['urutan'] = $this->rm_newemployee_model->count_by_year() + 1;

        $data['rev_level'] = $this->seleksi_pelamar_model->load_ref_level();
        $data['rev_level_dll'] = $this->seleksi_pelamar_model->load_ref_level_2();
        $data['data_grup'] = $this->user_model->retrieve_grup_roles();
        $data['data_unit_kerja'] = $this->tools->load_unit_kerja();
        $data['data_cabang'] = $this->tools->load_lokasi_kerja();
        $data['data_jabatan'] = $this->tools->load_jabatan();
        $data['propinsi'] = $this->seleksi_pelamar_model->load_propinsi();
        $data['kota'] = $this->seleksi_pelamar_model->load_kota();



        /* $data['propinsi'] = $this->rm_newemployee_model->load_propinsi();
          $data['kota'] = $this->rm_newemployee_model->load_kota();
          $data['kompetensi'] = $this->rm_newemployee_model->load_kompetensi();
          $data['kompetensi_p'] = $this->rm_newemployee_model->load_kompetensi_pegawai($nwnik);
          $data['data_anak'] = $this->rm_newemployee_model->load_data_anak($nwnik);
          $data['data_sekolah'] = $this->rm_newemployee_model->load_pendidikan($nwnik);
          $data['data_kursus'] = $this->rm_newemployee_model->load_data_kursus($nwnik);
          $data['data_karir'] = $this->rm_newemployee_model->load_data_karir($nwnik);
          $data['data_jenjang'] = $this->rm_newemployee_model->load_ref_jenjang(); */
        $data['page'] = "master_pegawai_view/master_pegawai_add_by_seleksi";
        $this->load->view("template", $data);
    }

    //add
    function load_child_edit_pendidikan_seleksi() {
        $nik = $this->input->post('nik');
        $this->load->model('rjseducation_model');
        $data['data_sekolah'] = $this->rjseducation_model->get_by_jbsid($nik);
        $this->load->view('master_pegawai_view/child_edit_pendidikan_seleksi', $data);
    }

    //add
    function load_child_edit_pengalaman_seleksi() {
        $nik = $this->input->post('nik');
        $this->load->model('rjsemployement_model');
        $data['data_karir'] = $this->rjsemployement_model->get_by_jbsid($nik);
        $this->load->view('master_pegawai_view/child_edit_pengalaman_kerja_seleksi', $data);
    }

    //add
    function get_urutan() {
        $nik = $this->input->post('stat');
        $urutan = $this->rm_newemployee_model->count_by_year() + 1;
        echo $urutan;
    }

    function edit_pegawai($nik) {
        $lnik = $nik;
        $replacer = array("%20");
        $replacewith = array(" ");
        $nwnik = str_replace($replacer, $replacewith, $lnik);
        $data['title'] = "Master Pelamar Edit";
        $data['data_pegawai'] = $this->seleksi_pelamar_model->load_data_edit_pegawai($nwnik);
        $data['propinsi'] = $this->seleksi_pelamar_model->load_propinsi();
        $data['kota'] = $this->seleksi_pelamar_model->load_kota();
        $data['kompetensi'] = $this->seleksi_pelamar_model->load_kompetensi();
        $data['kompetensi_p'] = $this->seleksi_pelamar_model->load_kompetensi_pegawai($nwnik);
        $data['data_anak'] = $this->seleksi_pelamar_model->load_data_anak($nwnik);
        $data['data_sekolah'] = $this->seleksi_pelamar_model->load_pendidikan($nwnik);
        $data['data_kursus'] = $this->seleksi_pelamar_model->load_data_kursus($nwnik);
        $data['data_karir'] = $this->seleksi_pelamar_model->load_data_karir($nwnik);
        $data['data_jenjang'] = $this->seleksi_pelamar_model->load_ref_jenjang();
        $data['page'] = "master_pegawai_view/master_pegawai_edit";
        $this->load->view("template", $data);
    }

    function detail_pegawai($nik) {

        $nwnik = $this->session->userdata('nik_session');
        $query = $this->db->query("select nik from hr_pegawai where id = $nik");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $dt) {
                $nwnik = $dt->nik;
            }
        }
        $data['id_tabs'] = $nik;
        $data['data_pegawai'] = $this->seleksi_pelamar_model->load_data_edit_pegawai($nwnik);
        $this->load->view("master_pegawai_view/detail", $data);
    }

//    function load_approval() {
//        if (!$this->utility->cekApprove($this->session->userdata('user_id'), $this->session->userdata('id_menu'))) {
//            redirect('master_pegawai_controller/master_pegawai_controller');
//        }
//        $data['data_unit_kerja'] = $this->tools->load_unit_kerja();
//        $data['data_cabang'] = $this->tools->load_lokasi_kerja();
//        $data['data_pegawai'] = $this->seleksi_pelamar_model->load_approval_pegawai();
//        $data['page'] = "master_pegawai_view/master_pegawai_approval";
//        $this->load->view("template", $data);
//    }

    function approve_pegaawai_approval($nik) {
        $this->seleksi_pelamar_model->approve_pegaawai_approval_mdl($nik);
        $data['data_pegawai'] = $this->seleksi_pelamar_model->load_approval_pegawai();
        //------- isi log pegawai ------/
        $this->load->model('log_activity');
        $this->log_activity->insert_to_log('Menyetujui Perubahan Data  Pelamar');
        //------------------------------//  
        $data['data_unit_kerja'] = $this->tools->load_unit_kerja();
        $data['data_cabang'] = $this->tools->load_lokasi_kerja();
        //redirect('master_pegawai_controller/master_pegawai_controller/load_approval');
    }

    function reject_pegaawai_approval($nik) {
        $this->seleksi_pelamar_model->reject_approval_mdl($nik);
        //------- isi log pegawai ------/
        $this->load->model('log_activity');
        $this->log_activity->insert_to_log('Menolak Perubahan Data  Pelamar');
        //------------------------------//  
        $data['data_unit_kerja'] = $this->tools->load_unit_kerja();
        $data['data_cabang'] = $this->tools->load_lokasi_kerja();
        $data['data_pegawai'] = $this->seleksi_pelamar_model->load_approval_pegawai();
        $data['page'] = "master_pegawai_view/master_pegawai_approval";
        $this->load->view("template", $data);
    }

    function send_mail() {
        $this->seleksi_pelamar_model->sendmail();
    }

    function insert_anak() {
        $this->seleksi_pelamar_model->add_anak_mdl();
    }

    function insert_anak_edit() {
        $this->seleksi_pelamar_model->add_anak_mdl_edit();
    }

    function insert_pendidikan() {
        $this->seleksi_pelamar_model->add_pendidikan_mdl();
        $this->insert_kompetensi_pendidikan();
    }

    function insert_pendidikan_edit() {
        $this->seleksi_pelamar_model->add_pendidikan_mdl_edit();
        $this->insert_kompetensi_pendidikan();
    }

    function insert_kompetensi() {
        $this->seleksi_pelamar_model->add_kompetensi_pelatihan_mdl();
    }

    function insert_kompetensi_pendidikan() {
        $this->seleksi_pelamar_model->add_kompetensi_pendidikan_mdl();
    }

    function insert_kompetensi_pelatihan() {
        $this->seleksi_pelamar_model->add_kompetensi_pelatihan();
    }

    function insert_kursus() {
        $this->seleksi_pelamar_model->add_kursus_mdl();
    }

    function insert_kursus_edit() {
        $this->seleksi_pelamar_model->add_kursus_mdl_edit();
    }

    function insert_karir() {
        $this->seleksi_pelamar_model->add_karir_mdl();
    }

    function insert_karir_edit() {
        $this->seleksi_pelamar_model->add_karir_mdl();
    }

    function update_anak() {
        $aksi = $this->input->post('aksi');
        if ($aksi == 'E') {
            $this->seleksi_pelamar_model->update_anak_mdl();
        }
        if ($aksi == 'D') {
            $this->seleksi_pelamar_model->delete_anak_mdl();
        }
        if ($aksi == 'A') {
            $this->seleksi_pelamar_model->add_anak_mdl_from_edit();
        }
    }

    function update_kompetensi_pelatihan() {
        $this->seleksi_pelamar_model->update_kompetensi_pelatihan();
    }

    function update_pendidikan() {
        $aksi = $this->input->post('aksi');
        if ($aksi == 'E') {
            $this->seleksi_pelamar_model->update_pendidikan();
        }
        if ($aksi == 'D') {
            $this->seleksi_pelamar_model->delete_pendidikan_mdl();
        }
        if ($aksi == 'A') {
            $this->seleksi_pelamar_model->add_pendidikan_mdl_edit();
        }
    }

    function update_kursus() {
        $aksi = $this->input->post('aksi');
        if ($aksi == 'E') {
            $this->seleksi_pelamar_model->update_kursus_mdl();
        }
        if ($aksi == 'D') {
            $this->seleksi_pelamar_model->delete_kursus_mdl();
        }
        if ($aksi == 'A') {
            $this->seleksi_pelamar_model->add_kursus_mdl_edit();
        }
    }

    function update_karir() {
        $aksi = $this->input->post('aksi');
        if ($aksi == 'E') {
            $this->seleksi_pelamar_model->update_karir_mdl();
        }
        if ($aksi == 'D') {
            $this->seleksi_pelamar_model->delete_karir_mdl();
        }
        if ($aksi == 'A') {
            $this->seleksi_pelamar_model->add_karir_mdl();
        }
    }

    function delete_anak() {
        $this->seleksi_pelamar_model->delete_anak_mdl();
    }

    function delete_pendidikan() {
        $this->seleksi_pelamar_model->delete_pendidikan_mdl();
    }

    function delete_kursus() {
        $this->seleksi_pelamar_model->delete_kursus_mdl();
    }

    function delete_karir() {
        $this->seleksi_pelamar_model->delete_karir_mdl();
    }

    function delete_kompetensi() {
        $this->seleksi_pelamar_model->delete_kompetensi();
    }

    function view_detail_perbedaaan($nik) {
        $lnik = $nik;
        $replacer = array("%20");
        $replacewith = array(" ");
        $nwnik = str_replace($replacer, $replacewith, $lnik);
        $data['data_pegawai'] = $this->seleksi_pelamar_model->load_data_edit_pegawai($nwnik);
        $data['data_pegawai_1'] = $this->seleksi_pelamar_model->compare_1($nwnik);
        $data['data_pegawai_2'] = $this->seleksi_pelamar_model->compare_2($nwnik);
        $data['data_anak'] = $this->seleksi_pelamar_model->load_data_anak($nwnik);
        $data['data_sekolah'] = $this->seleksi_pelamar_model->load_pendidikan($nwnik);
        $data['data_kursus'] = $this->seleksi_pelamar_model->load_data_kursus($nwnik);
        $data['data_karir'] = $this->seleksi_pelamar_model->load_data_karir($nwnik);
        //*Get Beda Anak*//
        $data['data_anak_update'] = $this->seleksi_pelamar_model->load_data_anak_update($nwnik);
        $data['data_sekolah_update'] = $this->seleksi_pelamar_model->load_pendidikan_update($nwnik);
        $data['data_kursus_update'] = $this->seleksi_pelamar_model->load_data_kursus_update($nwnik);
        $data['data_karir_update'] = $this->seleksi_pelamar_model->load_data_karir_update($nwnik);
        //---------------*//    
        $data['page'] = "master_pegawai_view/master_pegawai_detail_approval";
        $this->load->view("template", $data);
    }

    function cek_av_nik() {
        $nik = $this->input->post('nik');
        $rows = $this->db->query("SELECT nik FROM hr_pegawai WHERE nik='$nik'");
        $rows_x = $rows->num_rows();
        if ($rows_x > 0) {
            echo 'no';
        } else {
            echo 'yes';
        }
    }

    /* function cetak_paper() {
      $j_cetak = $query_cetak = $this->input->post('select_cetak');
      $query_cetak = $this->input->post('query_paper');
      if ($j_cetak == 'Print') {
      $data['query'] = $query_cetak;
      $this->load->view("master_pegawai_view/cetak/cetak_master_paper", $data);
      } else if ($j_cetak == 'Pdf') {
      $data['query'] = $query_cetak;
      $this->load->view('master_pegawai_view/cetak/cetak_master_pdf', $data);
      } else if ($j_cetak == 'Excel') {
      $data['query'] = $query_cetak;
      $this->load->view('master_pegawai_view/cetak/cetak_master_excel', $data);
      } else if ($j_cetak == 'Konsolidasi') {
      $data['query'] = $this->seleksi_pelamar_model->getReport();
      $this->load->view('master_pegawai_view/cetak/cetak_report', $data);
      }
      } */

    function cetak_profil_pegawai($nik) {
        $lnik = $nik;
        $replacer = array("%20");
        $replacewith = array(" ");
        $nwnik = str_replace($replacer, $replacewith, $lnik);
        $data['data_pegawai'] = $this->seleksi_pelamar_model->load_data_edit_pegawai($nwnik);
        $data['data_anak'] = $this->seleksi_pelamar_model->load_data_anak($nwnik);
        $data['data_sekolah'] = $this->seleksi_pelamar_model->load_pendidikan($nwnik);
        $data['data_kursus'] = $this->seleksi_pelamar_model->load_data_kursus($nwnik);
        $data['data_karir'] = $this->seleksi_pelamar_model->load_data_karir($nwnik);
        $data['data_jabatan'] = $this->seleksi_pelamar_model->load_jabatan($nwnik);
        $data['data_pangkat'] = $this->seleksi_pelamar_model->load_pangkat($nwnik);
        $data['data_penghargaan'] = $this->seleksi_pelamar_model->load_penghargaan($nwnik);
        $data['data_hukuman'] = $this->seleksi_pelamar_model->load_hukuman($nwnik);
        $this->load->view("pegawai/cetak/cetak_detailed_pegawai", $data);
    }

    function simpanProfilManual() {
        $this->seleksi_pelamar_model->tambah_pegawai_baru_mdl_new();
        $data2 = array(
            'pesan' => 'Simpan Profile Berhasil.......'
        );
        echo json_encode($data2);
    }

    function simpanProfil_fix() {

        $this->db->trans_start();
        if ($this->session->userdata('kd_roles') == 4) {
            $apr = 'T';
        } else {
            $apr = 'A';
        }

        //simpan data pokok
        $savepokok = $this->seleksi_pelamar_model->tambah_pegawai_baru_mdl_new();

        //simpan anak
        if (isset($_POST['nama_anak'])) {
            for ($i = 0; $i < count($_POST['nama_anak']); $i++) {

                $data_anak = array('nik' => $_POST['txtnik_hide'],
                    'nama' => $_POST['nama_anak'][$i],
                    'status_anak' => $_POST['status_anak_2'][$i],
                    'tmp_lahir' => $_POST['temp_lahir_anak'][$i],
                    'tgl_lahir' => $_POST['tgl_lahir_anakk'][$i],
                    'no_akte_lahir' => $_POST['akte_kelahiran_anak'][$i],
                    'gender' => $_POST['gender_anak_2'][$i],
                    'pendidikan' => $_POST['pendidikan_anakk'][$i],
                    'status_nikah' => $_POST['status_anak_2'][$i],
                    'status_pendidikan' => $_POST['pendidikan_anakk'][$i],
                    'keterangan' => $_POST['keterangan_anak'][$i],
                    'apr' => $apr
                );

                $saveanak = $this->seleksi_pelamar_model->add_anak_by_seleksi($data_anak);
            }
        }//tutup looping anak
        //simpan pendidikan
        if (isset($_POST['sklh_institution'])) {
            for ($i = 0; $i < count($_POST['sklh_institution']); $i++) {

                if ($_POST['sklh_gpa'][$i] == '') {
                    $_POST['sklh_gpa'][$i] = 0;
                }

                $data_pendidikan = array(
                    'nik' => $_POST['txtnik_hide'],
                    'nama_sekolah' => $_POST['sklh_institution'][$i],
                    'jenjang' => $_POST['sklh_qualification'][$i],
                    'jurusan' => $_POST['sklh_major'][$i],
                    'tanggal_ijazah' => '01-01-1900',
                    'tahun_masuk' => $_POST['sklh_startdate'][$i],
                    'tahun_keluar' => $_POST['sklh_enddate'][$i],
                    'nilai' => $_POST['sklh_gpa'][$i],
                    'no_ijazah' => '0',
                    'gelar' => $_POST['sklh_gelar'][$i],
                    'apr' => $apr
                );

                $savependidikan = $this->seleksi_pelamar_model->add_pendidikan_by_seleksi($data_pendidikan);
                //$this->insert_kompetensi_pendidikan();
            }//tutup looping pendidikan
        }

        //simpan kursus
        if (isset($_POST['course_name'])) {
            for ($i = 0; $i < count($_POST['course_name']); $i++) {

                $data_kursus = array(
                    'nik' => $_POST['txtnik_hide'],
                    'nama_kursus' => $_POST['course_name'][$i],
                    'lembaga' => $_POST['course_institution'][$i],
                    'alamat' => $_POST['course_address'][$i],
                    'no_sertifikat' => $_POST['course_certificate'][$i],
                    'tanggal_sertifikat' => $_POST['course_certificate_date'][$i],
                    'tanggal_masuk' => $_POST['course_startdate'][$i],
                    'tanggal_keluar' => $_POST['course_enddate'][$i],
                    'apr' => $apr
                );

                $savekursus = $this->seleksi_pelamar_model->add_kursus_by_seleksi($data_kursus);
            }//tutup looping kursus
        }

        //simpan karir
        if (isset($_POST['work_company'])) {
            for ($i = 0; $i < count($_POST['work_company']); $i++) {

                $data_karir = array(
                    'nik' => $_POST['txtnik_hide'],
                    'nama_perusahaan' => $_POST['work_company'][$i],
                    'nama_pekerjaan' => $_POST['work_position'][$i],
                    'jabatan_terakhir' => $_POST['work_position'][$i],
                    'tanggal_masuk' => $_POST['work_startdate'][$i],
                    'tanggal_keluar' => $_POST['work_enddate'][$i],
                    'gaji' => $_POST['work_salary'][$i],
                    'alasan_keluar' => $_POST['work_leave'][$i],
                    'apr' => $apr
                );

                $savekarir = $this->seleksi_pelamar_model->add_karir_by_seleksi($data_karir);
            }//tutup looping pendidikan
        }

        //delete dari table new_employee
        //tutup sementara
        //$this->rm_newemployee_model->delete($_POST['jobseekerid']);

        if ($this->db->trans_complete()) {
            echo 'ok';
        } else
            echo 'no';
    }

    function simpanProfil_fix2() {

        $save = $this->seleksi_pelamar_model->save_profil();
        if ($save) {
            echo 'ok';
        } else
            echo 'no';
    }

    function SimpanProfilPelamar() {
        // $this->seleksi_pelamar_model->updateJmlPermintaan();
        $simpan = $this->seleksi_pelamar_model->tambah_pegawai_baru_mdl_new();

        $data2 = array(
            'pesan' => 'Simpan Profile Berhasil.......'
        );
        echo json_encode($data2);
    }

    function load_edit_anak($anak_id) {
        $q = $this->seleksi_pelamar_model->load_data_anak_edit($anak_id);
        $hasil = $q->row();
        $data2 = array(
            'anak_id' => $anak_id,
            'nama' => $hasil->nama,
            'tmpt_lahir' => $hasil->tmp_lahir,
            'tgl_lahir' => date('d-m-Y', strtotime($hasil->tgl_lahir)),
            'akte' => $hasil->no_akte_lahir,
            'status' => $hasil->status_anak,
            'pendidikan' => $hasil->status_pendidikan,
            'keterangan' => $hasil->keterangan
        );

        echo json_encode($data2);
    }

    function load_edit_pendidikan($sekolah_id) {
        $q = $this->seleksi_pelamar_model->load_data_pendidikan_edit($sekolah_id);
        $hasil = $q->row();
        $data2 = array(
            'sekolah_id' => $sekolah_id,
            'nama_sekolah' => $hasil->nama_sekolah,
            'tahun_masuk' => $hasil->tahun_masuk,
            'tahun_keluar' => $hasil->tahun_keluar,
            'nilai' => $hasil->nilai,
            'no_ijazah' => $hasil->no_ijazah,
            'tanggal_ijazah' => date('d-m-Y', strtotime($hasil->tanggal_ijazah)),
            'gelar' => $hasil->gelar,
            'id_edit' => $hasil->id_edit,
            'jurusan' => $hasil->jurusan,
            'jenjang' => $hasil->jenjang
        );

        echo json_encode($data2);
    }

    function load_edit_kursus($kursus_id) {
        $q = $this->seleksi_pelamar_model->load_data_kursus_edit($kursus_id);
        $hasil = $q->row();
        $data2 = array(
            'kursus_id' => $kursus_id,
            'nama_kursus' => $hasil->nama_kursus,
            'lembaga' => $hasil->lembaga,
            'alamat' => $hasil->alamat,
            'tanggal_masuk' => date('d-m-Y', strtotime($hasil->tanggal_masuk)),
            'tanggal_keluar' => date('d-m-Y', strtotime($hasil->tanggal_keluar)),
            'no_sertifikat' => $hasil->no_sertifikat,
            'tanggal_sertifikat' => $hasil->tanggal_sertifikat,
            'id_edit' => $hasil->id_edit
        );
        echo json_encode($data2);
    }

    function load_edit_karir($karir_id) {
        $q = $this->seleksi_pelamar_model->load_data_karir_edit($karir_id);
        $hasil = $q->row();
        $data2 = array(
            'karir_id' => $karir_id,
            'nama_perusahaan' => $hasil->nama_perusahaan,
            'nama_pekerjaan' => $hasil->nama_pekerjaan,
            'jabatan_terakhir' => $hasil->jabatan_terakhir,
            'gaji' => $hasil->gaji,
            'alasan_keluar' => $hasil->alasan_keluar,
            'tanggal_masuk' => date('d-m-Y', strtotime($hasil->tanggal_masuk)),
            'tanggal_keluar' => date('d-m-Y', strtotime($hasil->tanggal_keluar)),
            'alamat_perusahaan' => $hasil->alamat_perusahaan,
            'id_edit' => $hasil->id_edit
        );
        echo json_encode($data2);
    }

    function load_edit_kompetensi($kompetensi_id) {
        $q = $this->seleksi_pelamar_model->load_edit_kompetensi($kompetensi_id);
        $hasil = $q->row();
        $data2 = array(
            'id' => $hasil->id,
            'nama_kompetensi' => $hasil->nama_kompetensi,
            'jenis_kompetensi' => $hasil->kompetensi,
            'id_kompetensi' => $hasil->id_kompetensi
        );
        echo json_encode($data2);
    }

    function load_child_detail_pendidikan() {
        $nik = $this->input->post('nik');
        $data['data_sekolah'] = $this->seleksi_pelamar_model->load_pendidikan($nik);
        $this->load->view('master_pegawai_view/child_detail_pendidikan', $data);
    }

    function load_child_edit_pendidikan() {
        $nik = $this->input->post('nik');
        $data['data_sekolah'] = $this->seleksi_pelamar_model->load_pendidikan($nik);
        $this->load->view('master_pegawai_view/child_edit_pendidikan', $data);
    }

    function load_child_detail_pelatihan() {
        $nik = $this->input->post('nik');
        $data['data_kursus'] = $this->seleksi_pelamar_model->load_data_kursus($nik);
        $this->load->view('master_pegawai_view/child_detail_pelatihan', $data);
    }

    function load_child_edit_pelatihan() {
        $nik = $this->input->post('nik');
        $data['data_kursus'] = $this->seleksi_pelamar_model->load_data_kursus($nik);
        $this->load->view('master_pegawai_view/child_edit_pelatihan_kerja', $data);
    }

    function load_child_detail_pengalaman() {
        $nik = $this->input->post('nik');
        $data['data_karir'] = $this->seleksi_pelamar_model->load_data_karir($nik);
        $this->load->view('master_pegawai_view/child_detail_pengalaman_kerja', $data);
    }

    function load_child_edit_pengalaman() {
        $nik = $this->input->post('nik');
        $data['data_karir'] = $this->seleksi_pelamar_model->load_data_karir($nik);
        $this->load->view('master_pegawai_view/child_edit_pengalaman_kerja', $data);
    }

    function load_child_detail_mutasi() {
        $nik = $this->input->post('nik');
        $data['data_jabatan'] = $this->seleksi_pelamar_model->load_jabatan($nik);
        $this->load->view('master_pegawai_view/child_detail_mutasi', $data);
    }

    function load_child_detail_pangkat() {
        $nik = $this->input->post('nik');
        $data['data_pangkat'] = $this->seleksi_pelamar_model->load_pangkat($nik);
        $this->load->view('master_pegawai_view/child_detail_pangkat', $data);
    }

    function load_child_detail_penghargaan() {

        $nik = $this->input->post('nik');
        $data['data_penghargaan'] = $this->seleksi_pelamar_model->load_penghargaan($nik);
        $this->load->view('master_pegawai_view/child_detail_mutasi_penghargaan', $data);
    }

    function load_child_detail_hukuman() {

        $nik = $this->input->post('nik');
        $data['data_hukuman'] = $this->seleksi_pelamar_model->load_hukuman($nik);
        $this->load->view('master_pegawai_view/child_detail_hukuman', $data);
    }

    function load_child_detail_kompetensi() {

        $nik = $this->input->post('nik');
        $data['kompetensi_p'] = $this->seleksi_pelamar_model->load_kompetensi_pegawai($nik);
        $this->load->view('master_pegawai_view/child_detail_kompetensi', $data);
    }

    function load_child_detail_anak() {

        $nik = $this->input->post('nik');
        $data['data_anak'] = $this->seleksi_pelamar_model->load_data_anak($nik);
        $this->load->view('master_pegawai_view/child_detail_anak', $data);
    }

    function load_child_edit_anak() {

        $nik = $this->input->post('nik');
        $data['data_anak'] = $this->seleksi_pelamar_model->load_data_anak($nik);
        $this->load->view('master_pegawai_view/child_edit_anak', $data);
    }

    function add_employee_manual() {
        $this->load->model('user_model');
        $this->load->model('tools');
        $data['tittle'] = "Tambah Pelamar";
        $data['rev_level'] = $this->seleksi_pelamar_model->load_ref_level();
        $data['rev_level_dll'] = $this->seleksi_pelamar_model->load_ref_level_2();
        $data['data_grup'] = $this->user_model->retrieve_grup_roles();
        $data['data_unit_kerja'] = $this->tools->load_unit_kerja();
        $data['data_cabang'] = $this->tools->load_lokasi_kerja();
        $data['data_jabatan'] = $this->tools->load_jabatan();
        $data['propinsi'] = $this->seleksi_pelamar_model->load_propinsi();
        $data['kota'] = $this->seleksi_pelamar_model->load_kota();
        $data['page'] = "master_pegawai_view/master_pegawai_tambah_manual";
        $this->load->view('template', $data);
    }

    function getBirthday() {
        $data['page'] = "master_pegawai_view/birthDaypage";
        $this->load->view("template", $data);
    }

    function searchBirthday() {
        if (isset($_POST['pageNumber']) && $_POST['pageNumber'] != NULL) {
            $idoffset = $_POST['pageNumber'] - 1;
        } else
            $idoffset = 0;
        $this->seleksi_pelamar_model->limit = $this->pagesize;
        $this->seleksi_pelamar_model->offset = $idoffset * $this->pagesize;
        $result['offset'] = 0;
        $data['query'] = $this->seleksi_pelamar_model->load_ulang_tahun();
        $data['numrec'] = $this->seleksi_pelamar_model->countUltah();
        $this->load->view("master_pegawai_view/birthday", $data);
    }

    function simpan_nilai() {
        $this->seleksi_pelamar_model->simpan_nilai();
    }

}

/* End of file pegawai.php */
/* Location: ./application/controllers/pegawai.php */