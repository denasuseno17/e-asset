<?php

/* Created by : M. Rizky Bonito [rizkybonito.muhammad@gmail.com]
  Write code with sleepy eyes -_-"
 */

class jabatan_rangkap extends CI_Controller {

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
        $this->is_sdm = strtoupper($this->session->userdata('grup_pusat')) == 'T' ? TRUE : FALSE;
        $this->nik_session = $this->session->userdata('nik_session');
        $this->attachment_path = FCPATH . 'file/mutasi_sementara/';

        $this->load->model($this->class_name . '_model');
    }

    public function index() {
        $data['title'] = '<i class="icon-briefcase"></i> Mutasi Jabatan Sementara';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');

        $data['button_group'] = array(
            anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add-mutasi-', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('jabatan_rangkap/tambah')))
        );
        $base_url = base_url() . $this->class_name;
        $base_url_images = base_url() . 'images';
        if ($this->access_right->otoritas('print')) {
            $data['print_group'] = array(
                anchor(null, '<img src="' . $base_url_images . '/doc_pdf.png" />', array('id' => 'button-print-pdf', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak PDF', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/pdf')),
                anchor(null, '<img src="' . $base_url_images . '/doc_excel.png" />', array('id' => 'button-print-excel', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak Excel', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/excel'))
            );
        }
        $this->load->model('lokasi_kerja_model');
        $this->load->model('unit_kerja_model');
        $this->load->model('jabatan_model');
        $data['options_lokasi_kerja'] = $this->lokasi_kerja_model->options_multiple('');
        $data['unitkerja_options'] = $this->unit_kerja_model->options('--Semua--');
        $data['jabatan_options'] = $this->jabatan_model->options('--Semua--');
        $data['pegawai_source'] = base_url('pegawai/search_pegawai');
        $data['range1'] = "";
        $data['range2'] = "";
        $this->access_right->activity_logs('view', 'Mutasi Jabatan Sementara');
        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("NPP", 1, 1, "Nama Pegawai", 1, 1, "No SK", 1, 1, "Tanggal SK", 1, 1, "Jabatan", 1, 1, "Area", 1, 1, "Unit Kerja", 1, 1, "Mulai Berlaku", 1, 1, "Jenis Mutasi", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center', 'tanggal_mulai_berlaku' => 'center', 'jenis_mutasi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->id = 'mytable';
        $table->kolom = 9;

        $table->model = 'jabatan_rangkap_model->data_table';
        $table->limit = $this->limit;
        $table->parameter = array(true);
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function tambah($id = '') {
        $this->load->model('lokasi_kerja_model');
        $this->load->model('unit_kerja_model');
        $this->load->model('jabatan_model');

        $data['lokasikerja_options'] = $this->lokasi_kerja_model->options('--Pilih Area--');
        $data['unitkerja_options'] = array(); //$this->unit_kerja_model->options('--Pilih Unit Kerja--');
        $data['jabatan_options'] = $this->jabatan_model->options('--Pilih Jabatan--');

        $data['unitkerja_source'] = base_url($this->class_name . '/get_unitkerja');
        $data['jabatan_source'] = base_url($this->class_name . '/get_jabatan');
        $data['jenis_surat'] = hgenerator::opsi_dokumen_jabatan();
        $data['jenis_mutasi'] = hgenerator::st_mutasi_sementara();

        $title = 'Tambah Data Mutasi Jabatan Pegawai';
        $data['form_action'] = $this->class_name . '/proses_tambah';
        $data['pegawai_source'] = base_url('pegawai/search_pegawai');
        $data['unitkerja_source'] = base_url($this->class_name . '/get_unitkerja');

        $data['id'] = $id;
        $data['is_sdm'] = TRUE;
        if ($id != '') {
            $title = 'Edit Data Rangkap Jabatan Pegawai';

            if (!$this->is_sdm) {
                $data['is_sdm'] = false;
            }

            $db = $this->jabatan_rangkap_model->get_by_id($id);
            if ($db->num_rows() > 0) {
                $row = $db->row();
                $data['default'] = $row;
            }
        } else {
            if (!$this->is_sdm) {
                $data['is_sdm'] = false;
                $nik_session = $this->nik_session;

                $this->load->model('master_pegawai_model');
                $db = $this->master_pegawai_model->get_by_id($nik_session);

                if ($db->num_rows() > 0) {
                    $row = $db->row();
                    $data['default'] = $row;
                }
            }
        }

        $data['title'] = '<i class="icon-edit"></i> ' . $title;

        $this->load->view($this->class_name . '/form_tambah', $data);
    }

    public function edit($id) {
        $this->tambah($id);
    }

    public function detail($id = '') {
        if (empty($id))
            $id = $this->input->post('id');
        $this->tampil_detail($id);
    }

    public function tampil_detail($id = '', $kode_nik = null) {
        //$this->load->model('mutasi_model');

        $data['id'] = str_replace('-', ' ', $id);
        $kode_nik = str_replace(' ', '-', $id);
        $kode = str_replace(' ', '-', $id);
        $data['kode'] = $kode;

        if (empty($id)) {
            $judul = 'Tambah';
        } else {
            $db = $this->jabatan_rangkap_model->get_by_id_detail($kode);
            if ($db->num_rows() > 0) {
                $row = $db->row();
                $data['default'] = $row;
                //$data['komentar'] = $this->mutasi_model->get_komentar($row->jabatan_rangkap_id);
            }
        }

        $data['page'] = $this->class_name . '/tampil_detail';
        $this->load->view($this->class_name . '/tampil_detail', $data);
    }


    public function cek_redudance($no_sk) {
        $id = $this->input->post('id');
       //print_debug($id);
        $no_sk = $this->input->post('no_sk');
         //print_debug($no_sk);
        $nik = $this->input->post('nik');
        $cond = array(
            'a.nik' => $nik,
            
        );


        if (!empty($no_sk)) {
            $cond['LOWER(a.no_sk)'] = strtolower($no_sk);
        }

        if (!empty($tanggal_sk)) {
            $cond['a.tanggal_sk'] = $tanggal_sk;
        }
        
        $data = $this->jabatan_rangkap_model->get_data2($cond);
        if ($data->num_rows() > 0) {
            $row = $data->row();
            if ($row->jabatan_rangkap_id != $id) {
                $this->form_validation->set_message('cek_redudance', '%s  sudah ada didatabase.');
                return FALSE;
            } else {
                return TRUE;
            }
        } else {
            return TRUE;
        }
    }

    public function proses_tambah() {
        $this->load->model('mutasi_jabatan_model');
        $this->form_validation->set_rules('nik', 'NPP', 'required');
        $this->form_validation->set_rules('jenis_mutasi', 'Jenis Mutasi', 'required');
        $this->form_validation->set_rules('kd_cabang', 'Area Baru', 'required');
        $this->form_validation->set_rules('kd_unit_kerja', 'Unit Kerja Baru', 'required');
      //  $this->form_validation->set_rules('kd_jabatan', 'Jabatan Baru', 'required');
        $this->form_validation->set_rules('select_unit_kerja', 'Unit Kerja Baru', 'required');
        
        $this->form_validation->set_rules('select_jabatan', 'Jabatan Baru', 'required');
//        $this->form_validation->set_rules('select_cabang', 'Area Baru', 'required');
        $this->form_validation->set_rules('jenis_surat', 'Jenis Surat', 'required');
        $this->form_validation->set_rules('no_sk', 'No. Surat', 'required|trim|callback_cek_redudance');
        $this->form_validation->set_rules('tanggal_sk', 'Tanggal Surat', 'required|callback_cek_redudance');
        $this->form_validation->set_rules('mulai_berlaku_sk', 'Tanggal Mulai Berlaku', 'required');
        $this->form_validation->set_rules('akhir_berlaku_sk', 'Tanggal Akhir Berlaku', 'required');
        $this->form_validation->set_rules('tanggal_mulai_berlaku', 'Tanggal Sertijab', 'required');
        $this->form_validation->set_rules('keterangan', 'Keterangan', 'required');

        $tanggal_mulai_berlaku = hgenerator::switch_tanggal($this->input->post('tanggal_mulai_berlaku'));
        $tanggal_sk = hgenerator::switch_tanggal($this->input->post('tanggal_sk'));
        $mulai_berlaku_sk = hgenerator::switch_tanggal($this->input->post('mulai_berlaku_sk'));
        $akhir_berlaku_sk = hgenerator::switch_tanggal($this->input->post('akhir_berlaku_sk'));
        $jenis_mutasi = $this->input->post('jenis_mutasi');
//        if($tanggal_mulai_berlaku < $tanggal_sk){
//            $message = array(false, 'Tanggal surat tidak boleh lebih besar dari tanggal mulai berlaku', validation_errors(), '');
//        }
        if ($mulai_berlaku_sk > $akhir_berlaku_sk) {
            $message = array(false, 'Tanggal mulai berlaku surat tidak boleh lebih kecil dari tanggal akhir surat', validation_errors(), '');
        } else if ($tanggal_mulai_berlaku < $tanggal_sk) {
            $message = array(false, 'Tanggal surat tidak boleh lebih besar dari tanggal mulai berlaku', validation_errors(), '');
        } else if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $id = $this->input->post('id');
            $date = date("Y-m-d");
            $kode = $this->input->post('nik');

            $this->load->model('master_pegawai_model');
            $condition = array('a.nik' => $kode);
            $source = $this->master_pegawai_model->get_data($condition);
            foreach ($source->result() as $value) {
                $kd_cabang_asli = $value->kd_cabang;
                $kd_unit_kerja_asli = $value->kd_unit_kerja;
                $kd_jabatan_asli = $value->kd_jabatan;
            }

            $data = array(
                'nik' => $this->input->post('nik'),
                'kd_cabang' => $this->input->post('select_cabang'),
                'kd_jabatan' => $this->input->post('select_jabatan'),
                'kd_unit_kerja' => $this->input->post('select_unit_kerja'),
                'tanggal_sk' => hgenerator::switch_tanggal($this->input->post('tanggal_sk')),
                'tanggal_mulai_berlaku' => hgenerator::switch_tanggal($this->input->post('tanggal_mulai_berlaku')),
                'mulai_berlaku_sk' => hgenerator::switch_tanggal($this->input->post('mulai_berlaku_sk')),
                'akhir_berlaku_sk' => hgenerator::switch_tanggal($this->input->post('akhir_berlaku_sk')),
                'no_sk' => $this->input->post('no_sk'),
                'keterangan' => $this->input->post('keterangan'),
                'kd_cabang_asli' => $kd_cabang_asli,
                'kd_jabatan_asli' => $kd_jabatan_asli,
                'kd_unit_kerja_asli' => $kd_unit_kerja_asli,
                'jenis_surat' => $this->input->post('jenis_surat'),
                'jenis_mutasi' => $this->input->post('jenis_mutasi'),
                'apr' => 'T',
            );

            $data_edit = array(
                'nik' => $this->input->post('nik'),
                'kd_cabang' => $this->input->post('select_cabang'),
                'kd_jabatan' => $this->input->post('select_jabatan'),
                'kd_unit_kerja' => $this->input->post('select_unit_kerja'),
                'tanggal_sk' => hgenerator::switch_tanggal($this->input->post('tanggal_sk')),
                'tanggal_mulai_berlaku' => hgenerator::switch_tanggal($this->input->post('tanggal_mulai_berlaku')),
                'mulai_berlaku_sk' => hgenerator::switch_tanggal($this->input->post('mulai_berlaku_sk')),
                'akhir_berlaku_sk' => hgenerator::switch_tanggal($this->input->post('akhir_berlaku_sk')),
                'no_sk' => $this->input->post('no_sk'),
                'keterangan' => $this->input->post('keterangan'),
                'jenis_surat' => $this->input->post('jenis_surat'),
                'jenis_mutasi' => $this->input->post('jenis_mutasi'),
                'apr' => 'T',
            );

            /*
             * If : $id == '', lakukan proses create data
             * Else : lakukan proses update
             */
            $otor = $this->access_right->get_role('data');
            if ($otor != '1' && $otor != '2' && $otor != '3') {
                $data['apr'] = NULL;
                $data_edit['apr'] = NULL;
            }

            $file_element_name = 'attachment';
            if (!empty($_FILES[$file_element_name]["name"])) {
                $attachment_path = $this->attachment_path;
                $config['upload_path'] = $attachment_path;
                $config['allowed_types'] = 'gif|jpg|jpeg|png|pdf|doc|docx|ppt|pptx|txt|xls|xlsx';
                $config['file_name'] = 'attachment-' . date('YmdHis');

                $this->load->library('upload');
                $this->upload->initialize($config);

                if ($this->upload->do_upload($file_element_name)) {
                    //$this->delete_attachment($insert_id, $attachment_path);

                    $data_upload = $this->upload->data();
                    $data['dokumen_pendukung'] = $data_upload['file_name'];
                    $data_edit['dokumen_pendukung'] = $data_upload['file_name'];
                    $data['dokumen_pendukung_client'] = $data_upload['file_name'];
                    $data_edit['dokumen_pendukung_client'] = $data_upload['client_name'];
//                    $this->mutasi_jabatan_model->simpan_attachment($data_save, $insert_id);
                }

                @unlink($_FILES[$file_element_name]);
            }

            if ($id == '') {
                if ($this->jabatan_rangkap_model->create(hgenerator::decode_npp($kode), $data)) {
                    $this->mutasi_jabatan_model->create('hr_jabatan', $data_edit);
                    $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                }
            } else {
                $array_edit = $this->jabatan_rangkap_model->get_by_id($id);
                $jbtn = $array_edit->row()->kd_jabatan;
                $unit = $array_edit->row()->kd_unit_kerja;
                $cbg = $array_edit->row()->kd_cabang;
                $tgl_berlaku = $array_edit->row()->tanggal_mulai_berlaku;
                if ($this->db->update('hr_jabatan', $data_edit, array('nik' => $kode, 'kd_jabatan' => $jbtn, 'kd_unit_kerja' => $unit, 'kd_cabang' => $cbg, 'tanggal_mulai_berlaku' => $tgl_berlaku))) {
                    if ($this->mutasi_jabatan_model->get_max_tgl($kode) <= $data_edit['tanggal_mulai_berlaku']) {
                        if ($this->jabatan_rangkap_model->update(hgenerator::decode_npp($kode), $data_edit, $id)) {
                            $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table');
                            $this->db->update('hr_pegawai', array('jenis_mutasi' => $jenis_mutasi), array('nik' => $kode));
                        }
                    }
                } else if ($this->mutasi_jabatan_model->create($kode, $data_edit)) {
                    if ($this->jabatan_rangkap_model->update(hgenerator::decode_npp($kode), $data_edit, $id)) {
                        $this->db->update('hr_pegawai', array('jenis_mutasi' => $jenis_mutasi), array('nik' => $kode));
                        $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table');
                    }
                } else
                    $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
            }
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }
        echo json_encode($message);
    }

    public function delete($kode) {
        $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
        if ($this->jabatan_rangkap_model->delete($kode)) {
            $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
        }
        echo json_encode($message);
    }

    public function approve($kode) {
        $message = array(false, 'Proses gagal', 'Proses approve gagal.', '');
        if ($this->jabatan_rangkap_model->approve($kode)) {
            $message = array(true, 'Proses Berhasil', 'Proses approve berhasil.', '#content_table');
        }
        echo json_encode($message);
    }

    public function download($file) {
        $this->load->helper('download');
        $file_path = $this->attachment_path . $file;
        if (file_exists($file_path)) {
            $data = file_get_contents($file_path);
            $name = $file;

            force_download($name, $data);
        } else {
            echo 'File tidak ditemukan.';
        }
    }

    //Untuk Autocomplete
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

    public function get_unitkerja() {
        $this->load->model('lokasi_unit_kerja_model');
        $kode = $this->input->post('kode');
        $selected = $this->input->post('selected');

        $options = array('' => '--Pilih Unit Kerja--');

        if (!empty($kode)) {
            $data = $this->lokasi_unit_kerja_model->get_data(array('a.kd_cabang' => $kode));
            foreach ($data->result() as $value) {
                $options[$value->kd_unit_kerja] = '[ ' . $value->kd_unit_kerja . ' ] ' . $value->nama_unit_kerja;
            }
        }

        echo json_encode(hgenerator::array_to_option($options, $selected));
    }

    public function get_jabatan() {
        $this->load->model('jabatan_unit_kerja_model');

        $kode = $this->input->post('kode');
        $selected = $this->input->post('selected');

        $options = array('' => '--Pilih Jabatan--');

        if (!empty($kode)) {
            $data = $this->jabatan_unit_kerja_model->get_data(array('a.kd_unit_kerja' => $kode));
            foreach ($data->result() as $value) {
                $options[$value->kd_jabatan] = $value->nama_jabatan;
            }
        }

        echo json_encode(hgenerator::array_to_option($options, $selected));
    }

    public function pdf() {
        if ($this->access_right->otoritas('print', true)) {
            $this->load->library("custom_table");
            $this->load->helper('hpdf');

            $pdf = new hpdf('A4-L');

            $pdf->judul('MUTASI JABATAN SEMENTARA');

            $table = new stdClass();
            $header[0] = array("No.", 1, 1, "NPP", 1, 1, "Nama", 1, 1, "Jabatan", 1, 1, "Unit Kerja", 1, 1, "Area", 1, 1, "Tanggal Mulai Berlaku", 1, 1, "Jenis", 1, 1);
            $table->header = $header;
            $table->align = array('nik' => 'center', 'tanggal_mulai_berlaku' => 'center', 'mutasi_jenis' => 'center');
            $table->style = "table";
            $table->numbering = false;
            $table->kolom = 8;

            $table->model = $this->class_name . '_model->data_table';
            $table->parameter = array(false);
            $data = $this->custom_table->generate($table);

            $pdf->html($data['table']);
            $pdf->cetak();
        }
    }

    public function excel() {
        if ($this->access_right->otoritas('print', true)) {
            $this->load->helper('hexcel');

            $cell = new stdClass();
            $cell->judul = 'MUTASI JABATAN SEMENTARA';
            $cell->kolom = 8;
            $cell->header[0] = array(
                'No.' => 7,
                'NPP' => 14.17,
                'Nama' => 33.5,
                'Jabatan' => 29.17,
                'Unit Kerja' => 34.5,
                'Area' => 27.33,
                'Mulai Berlaku' => 18.33,
                'Jenis' => 14.33
            );

            // Set Content Table
            $cell->align = array('nik' => 'center', 'tanggal_mulai_berlaku' => 'center', 'jenis_mutasi' => 'center');
            $cell->data = $this->jabatan_rangkap_model->data_table();
            $cell->message = 'Data tidak ditemukan';

            hexcel::generate_table($cell, 'mutasi_jabatan_sementara', 'Excel2007');
        }
    }

}
