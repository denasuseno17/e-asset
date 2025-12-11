<?php

/**
 * Description of sakit
 *
 * @author Dena Agus Suseno
 */
class sakit extends CI_Controller {

    private $class_name;
    private $limit = 10;
    private $attachment_path;
    private $is_sdm;
    private $nik_session;
    private $id_mapping_role;

    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        // Protection
        hprotection::login();
        $this->access_right->check();
        $this->access_right->otoritas('view', true);
        $this->is_sdm = $this->access_right->get_role('data') == '1' ? false : true;
        $this->nik_session = $this->session->userdata('nik_session');
        $this->id_mapping_role = $this->session->userdata('id_mapping_role');

        // Global Model
        $this->load->model($this->class_name . '_model');

        $this->attachment_path = FCPATH . 'file/sakit/';
    }

    public function index($approve = false) {
        $this->load->model('lokasi_kerja_model');
        $this->load->model('unit_kerja_model');
        $this->load->model('jabatan_model');

        $data['is_sdm'] = $this->is_sdm;

        $data['data_approve'] = $approve;

        $data['title'] = '<i class="icon-ambulance"></i> Keterangan Sakit';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');
        $data['data_source_approve'] = base_url($this->class_name . '/load_apporve');
        $data['pegawai_source'] = base_url('pegawai/search_pegawai');

        $data['button_group'] = array();
        if ($this->access_right->otoritas('add')) {
            $data['button_group'] = array(
                anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url($this->class_name . '/add')))
            );
        }

        $base_url = base_url() . $this->class_name;
        $base_url_images = base_url() . 'images';

        $data['print_group'] = array();
        $data['dropdown_print_options'] = array();

        if ($this->access_right->otoritas('print')) {
            $data['print_group'] = array(
                anchor(null, '<img src="' . $base_url_images . '/doc_pdf.png" />', array('id' => 'button-print-pdf', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak PDF', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/pdf')),
                anchor(null, '<img src="' . $base_url_images . '/doc_excel.png" />', array('id' => 'button-print-excel', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak Excel', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/excel'))
            );

            $data['dropdown_print_options'] = array(
                '' => array('title' => '--Pilih Cetak Laporan--', 'icon' => ''),
                $base_url . '/pdf' => array('title' => 'Cetak PDF', 'icon' => $base_url_images . '/doc_pdf.png'),
                $base_url . '/excel' => array('title' => 'Cetak Excel', 'icon' => $base_url_images . '/doc_excel.png')
            );
        }

        $data['lokasikerja_options'] = $this->lokasi_kerja_model->options_multiple('');
        $data['unitkerja_options']   = $this->unit_kerja_model->options('--Semua Unit--');
        $data['jabatan_options']     = $this->jabatan_model->options('--Semua Jabatan--');
        $data['range1']              = ''; // date('d-m-Y');
        $data['range2']              = ''; // date('d-m-Y');
        $this->access_right->activity_logs('view', 'Keterangan Sakit');
        $this->load->view('template', $data);
    }

    public function approval() {
        if ($this->access_right->otoritas('approve', true)) {
            $this->index(true);
        }
    }

    public function load($page = 0) {

        $this->load->library("custom_table");

        $table = new stdClass();
        // $header[0] = array("NPP", 1, 1, "Nama", 1, 1, "Area", 1, 1, "Jenis Sakit", 1, 1, "Nama Penyakit", 1, 1, "Rawat Inap", 1, 1, "Tanggal", 1, 1, "Status", 1, 1, "Aksi", 1, 1);
        $header[0] = array("NPP", 1, 1, "Nama", 1, 1, "Jabatan", 1, 1, "Area", 1, 1, "Rawat Inap", 1, 1, "Waktu Sakit", 1, 1, "Lama", 1, 1, "Diagnosis Doketer", 1, 1, "Tanggal Pemberitahuan", 1, 1, "Status", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('nik' => 'center', 'lama' => 'center', 'tanggal' => 'center', 'rawat_inap' => 'center', 'jenis_sakit' => 'center', 'status' => 'center', 'add_tgl' => 'center', 'action' => 'left');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;
        $table->id = 'table_main';

        $table->model = $this->class_name . '_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function load_apporve($page = 0) {
        if ($this->access_right->otoritas('approve', true)) {
            $this->load->library("custom_table");

            $table = new stdClass();
            //$header[0] = array("NPP", 1, 1, "Nama", 1, 1, "Area", 1, 1, "Jenis Sakit", 1, 1, "Nama Penyakit", 1, 1, "Rawat Inap", 1, 1, "Tanggal", 1, 1, "Aksi", 1, 1);
            $header[0] = array("NPP", 1, 1, "Nama", 1, 1, "Jabatan", 1, 1, "Area", 1, 1, "Rawat Inap", 1, 1, "Tanggal", 1, 1, "Lama", 1, 1, "Diagnosis Doketer", 1, 1, "Tanggal Pemberitahuan", 1, 1, "Aksi", 1, 1);
            $table->header = $header;
            $table->align = array('nik' => 'center', 'lama' => 'center', 'tanggal' => 'center', 'rawat_inap' => 'center', 'jenis_sakit' => 'center', 'add_tgl' => 'center', 'action' => 'center');
            $table->style = "table table-striped table-bordered table-hover datatable dataTable";
            $table->numbering = false;
            $table->id = 'table_approve';

            $table->model = $this->class_name . '_model->data_table_approve';
            $table->limit = $this->limit;
            $table->page = $page;
            $data = $this->custom_table->generate($table);

            echo json_encode($data);
        }
    }

    public function add($id = '') {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $this->load->model('lokasi_kerja_model');

            $title = 'Tambah Data';
            $data['form_action'] = $this->class_name . '/proses';
        $data['pegawai_source'] = base_url('pegawai/search_pegawai');

            $data['is_sdm'] = $this->is_sdm;

            $data['id'] = $id;
            if ($id != '') {
                $title = 'Edit Data';

                $db = $this->sakit_model->get_by_id($id);
                if ($db->num_rows() > 0) {
                    $row = $db->row();
                    $data['default'] = $row;
                }
            } else {
                if (!$this->is_sdm) {
                    $data['is_sdm'] = false;
                    $nik_session = $this->session->userdata('nik_session');

                    $this->load->model('master_pegawai_model');
                    $db = $this->master_pegawai_model->get_by_id($nik_session);
                    if ($db->num_rows() > 0) {
                        $row = $db->row();
                        $data['default'] = $row;
                    }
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

    public function detail($id, $is_approve = 0) {
        $this->load->model('referensi_hari_model');
        $title = 'Detail Data';
        if ($is_approve) {
            $title = 'Persetujuan Data';
        }

        $data['form_action'] = $this->class_name . '/proses_approve';
        $data['link_download'] = base_url($this->class_name . '/download');

        $data['id'] = $id;
        $data['is_approve'] = $is_approve;

        $db = $this->sakit_model->get_by_id($id);
        if ($db->num_rows() > 0) {
            $row = $db->row();
            $data['default'] = $row;
            $data['day_information'] = $this->referensi_hari_model->day_information($row->permohonan_sakit_dari, $row->permohonan_sakit_sampai);

            /* Tracking Approvel */
            //$tracking_approver_history = $this->tracking_button(array(
//                'status' => 'T',
//                'id' => 1,
//                'nama' => $row->nama,
//                'nama_jabatan' => $row->nama_jabatan,
//                'nama_cabang' => $row->nama_cabang,
//                'add_tanggal' => $row->add_tgl,
//                'keterangan' => ''), 1);

            // Cek approvel
            if (!empty($row->next_apr)) {
                $this->load->model('jabatan_unit_kerja_model');
                $apr = $this->jabatan_unit_kerja_model->get_by_id($row->next_apr);
                $row_apr = $apr->row();
                $approve = array(
                    'status' => $row->st_apr,
                    'id' => !empty($row->apr_by) ? 2 : '',
                    'nama_jabatan' => $row_apr->nama_jabatan,
                    'nama_unit_kerja' => $row_apr->nama_unit_kerja,
                    'nama_cabang' => $row_apr->nama_cabang,
                    'keterangan' => $row->permohonan_sakit_keterangan);

                if (!empty($row->apr_by)) {

                    $this->load->model('master_pegawai_model');
                    $pegawai = $this->master_pegawai_model->get_by_id($row->apr_by);
                    $row_pegawai = $pegawai->row();

                    $approve['nama'] = $row_pegawai->nama;
                    $approve['add_tanggal'] = $row->add_tgl;
                }

                //$tracking_approver_history .= $this->tracking_button($approve, 2);
            }

            //$data['tracking_approver_history'] = $tracking_approver_history;
        }

        $data['title'] = '<i class="icon-edit"></i> ' . $title;

        $this->load->view($this->class_name . '/detail', $data);
    }

    public function tracking_button($value, $index) {
        $tracking = '';
        if ($index != 1)
            $tracking .= '<a href="#" class="more" style="padding: 0px 5px;"><i class="icon-arrow-right"></i></a>';

        $color = hgenerator::$color_approve[$value['status']];
        $now = time();
        $key = !empty($value['id']) ? $value['id'] : $now;

        //$tracking .= '<a href="#modal_start2_103" role="button" data-toggle="modal" class="' . $color . ' btn"><span class="pull-left step">' . $value['step'] . '</span><span class="pull-left" style="padding:0px 10px 0 5px;">' . $value['nama_jabatan'] . '<br>' . $value['nama_unit_kerja'] . '<br>' . $value['nama_cabang'] . '</span></a>';
        $tracking .= '<a href="#modal_start2_' . $key . '" role="button" data-toggle="modal" class="' . $color . ' btn"><span class="pull-left" style="padding:0px 10px 0 5px;">' . $value['nama_jabatan'] . '<br>' . $value['nama_unit_kerja'] . '<br>' . $value['nama_cabang'] . '</span></a>';

        $val_status = $index != 1 ? $value['status'] : '';

        switch ($val_status) {
            case 'T' :
                $st = 'Disetujui';
                break;
            case 'R' :
                $st = 'Ditolak';
                break;
            case 'C' :
                $st = 'Dikoreksi';
                break;
            default:
                $st = 'Diajukan';
                break;
        }

        if ($key != $now) {
            $tracking .= '<div id="modal_start2_' . $key . '" class="modal hide toggle in" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="icon-remove"></i></button>
                <h3>Status Pengajuan</h3>
            </div>
            <div class="modal-body">
                <p><label style="font-weight:bold;width:100px;">Status </label>: ' . $st . '</p>
                <p><label style="font-weight:bold;width:100px;">Oleh </label>: ' . $value['nama'] . '</p>
                <p><label style="font-weight:bold;width:100px;">Waktu </label>: ' . hgenerator::switch_tanggal($value['add_tanggal'], 1) . '</p>
                <p><label style="font-weight:bold;width:100px;">Catatan </label>: ' . (!empty($value['keterangan']) ? $value['keterangan'] : '-') . '</p>
            </div>
            <div class="modal-footer">
                <a href="#" data-dismiss="modal" aria-hidden="true" class="btn blue">Tutup</a>
            </div>
        </div>';
        }
        
        return $tracking;
    }
    
    public function proses() {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $this->form_validation->set_message('matches', '%s tidak benar.');

            $this->form_validation->set_rules('nama', 'Nama', 'trim|required|matches[temp_nama]');
            $this->form_validation->set_rules('tanggal_mulai', 'Tanggal Mulai Sakit', 'required');
            //$this->form_validation->set_rules('jam_mulai', 'Jam Mulai Sakit | ' . $this->input->post('jam_mulai'), 'trim|required');
            $this->form_validation->set_rules('tanggal_berakhir', 'Tanggal Berakhir Sakit', 'required|callback_cek_tanggal');
            $this->form_validation->set_rules('jam_berakhir', 'Jam Berakhir Sakit', 'trim|required');
            //$this->form_validation->set_rules('jenis_sakit', 'Jenis Sakit', 'required');
            //$this->form_validation->set_rules('nama_penyakit', 'Nama Penyakit', 'required|max_length[50]');
            $this->form_validation->set_rules('rawat_inap', 'Keterangan Rawat Inap', 'required');

            if ($this->form_validation->run()) {
                $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                $id = $this->input->post('id');
                $nik = $this->input->post('nik');
                $add_by = $this->session->userdata('nik_session');

                $waktu_mulai = hgenerator::switch_tanggal($this->input->post('tanggal_mulai')) . ' ' . $this->input->post('jam_mulai');
                $waktu_berakhir = hgenerator::switch_tanggal($this->input->post('tanggal_berakhir')) . ' ' . $this->input->post('jam_berakhir');

                // Cek data pegawai
                $this->load->model('master_pegawai_model');
                $pegawai = $this->master_pegawai_model->get_by_id($nik)->row();

                $validation_data = $this->validation_data($waktu_mulai, $waktu_berakhir, $pegawai, $id);
                $st_sakit = $validation_data['st_sakit'];
                $st_message = $validation_data['message'];

                if ($st_sakit) {
                    // Cek approvel
                    $this->load->model('workflow_model');
                    $check_approvel = $this->workflow_model->check_approvel($this->input->post('kd_cabang'), $this->input->post('kd_unit_kerja'), $this->input->post('kd_jabatan'));

                    $data = array(
                        'nik' => $this->input->post('nik'),
                        'permohonan_sakit_dari' => $waktu_mulai,
                        'permohonan_sakit_sampai' => $waktu_berakhir,
                        //'jenis_sakit' => $this->input->post('jenis_sakit'),
                        //'nama_penyakit' => $this->input->post('nama_penyakit'),
                        'rawat_inap' => $this->input->post('rawat_inap'),
                        'diagnosis_dokter' => $this->input->post('diagnosis_dokter')
                    );

                    $data['add_by']     = $add_by;
                    $data['add_tgl']    = date('Y-m-d');
                    $data['st_apr']     = $check_approvel['st_apr'];
                    $data['next_apr']   = $check_approvel['next_apr'];

                    /*
                     * If : $id == '', lakukan proses create data
                     * Else : lakukan proses update
                     */

                    if ($id == '') {
                        if ($this->sakit_model->create($data)) {
                            $insert_id = $this->session->userdata('insert_id');
                            if ($data['st_apr'] == 'T') {
                                $this->_render_absensi($insert_id);
                            }
                            $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                        }
                    } else {
                        $data_sakit = $this->sakit_model->get_by_id($id)->row();
                        $data['ref_id'] = $id;
                        if ($this->sakit_model->revisi($data, $id)) {
                            $insert_id = $this->session->userdata('insert_id');
                            if ($data['st_apr'] == 'T') {
                                $this->_render_absensi($insert_id);
                            }
                            $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table');
                        }
                    }

                    // Proses upload file
                    $file_element_name = 'attachment';
                    if (!empty($_FILES[$file_element_name]["name"]) && !empty($insert_id)) {
                        $attachment_path = $this->attachment_path;
                        $config['upload_path'] = $attachment_path;
                        $config['allowed_types'] = 'gif|jpg|jpeg|png|pdf|doc|docx|ppt|pptx|txt|xls|xlsx';
                        $config['file_name'] = 'attachment-' . date('YmdHis');

                        $this->load->library('upload');
                        $this->upload->initialize($config);

                        if ($this->upload->do_upload($file_element_name)) {
                            $this->delete_attachment($insert_id, $attachment_path);

                            $data_upload = $this->upload->data();
                            $data_save = array(
                                'surat_sakit' => $data_upload['file_name'],
                                'surat_sakit_client' => $data_upload['client_name']
                            );
                            $this->sakit_model->update($data_save, $insert_id);
                        }

                        @unlink($_FILES[$file_element_name]);
                    }
                } else {
                    $message = $st_message;
                }
            } else {
                $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
            }
            echo json_encode($message);
        } else {
            $this->access_right->redirect();
        }
    }

    public function validation_data($waktu_mulai, $waktu_berakhir, $pegawai, $id) {

        $waktu_mulai_temp = $waktu_mulai;
        $waktu_berakhir_temp = $waktu_berakhir;

        $waktu_mulai = date('Y-m-d', strtotime($waktu_mulai));
        $waktu_berakhir = date('Y-m-d', strtotime($waktu_berakhir));

        $message = array();
        $st_sakit = true;
        $st_pelatihan = true;

        $c1 = array();
        $c1['a.nik'] = $pegawai->nik;
        $c1["a.st_apr IN ('T', 'F')"] = null;
        $c1["((to_char(a.permohonan_sakit_dari, 'YYYY-MM-DD') >= '$waktu_mulai' AND to_char(a.permohonan_sakit_sampai, 'YYYY-MM-DD') <= '$waktu_berakhir') OR (to_char(a.permohonan_sakit_dari, 'YYYY-MM-DD') <= '$waktu_mulai' AND to_char(a.permohonan_sakit_sampai, 'YYYY-MM-DD') >= '$waktu_mulai') OR (to_char(a.permohonan_sakit_dari, 'YYYY-MM-DD') <= '$waktu_berakhir' AND to_char(a.permohonan_sakit_sampai, 'YYYY-MM-DD') >= '$waktu_berakhir'))"] = null;

        $data_izin = $this->sakit_model->get_data($c1);

        if ($data_izin->num_rows() > 0) {
            if ($id == '') {
                $st_sakit = false;
                $message = array(false, 'Proses dibatalkan', 'Karena sudah ada data sakit pada rentang waktu yang anda ajukan.', '');
            }
        }
        return array('st_pelatihan' => $st_pelatihan, 'st_sakit' => $st_sakit, 'message' => $message);
    }

    public function proses_approve() {
        if ($this->access_right->otoritas('approve', true)) {
            $this->form_validation->set_rules('st_apr', 'Status', 'required');
            $this->form_validation->set_rules('catatan', 'Catatan', 'required');
            
            $st_apr = $this->input->post('st_apr');
            
            if ($this->form_validation->run()) {
                $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');
                
                $id      = $this->input->post('id');
                $apr_by  = $this->session->userdata('nik_session');
                
                $data    = array(
                    'st_apr'                      => $st_apr,
                    'permohonan_sakit_keterangan' => $this->input->post('catatan'),
                    'apr_by'                      => $apr_by
                );

                $data_sakit = $this->sakit_model->get_by_id($id)->row();
                
                if ($this->sakit_model->update($data, $id)) {
                    if ($this->input->post('approve') == 'T') {
//<<<<<<< Updated upstream
                        // $this->_render_absensi($id);
                        $d_end     = $data_sakit->tgl_selesai_cuti;
                        $d_start   = $data_sakit->tgl_mulai_cuti;
                        $nik       = $data['nik'];
                        $kd_cabang = $data_sakit->kd_cabang;

                        // Jika pengajuan sudah disetujui, update data absensi
                        $this->load->model('absensi_model');
                        $this->load->model('referensi_hari_model');

                        $keterangan = 3; // keterangan cuti
                        $diff = hgenerator::datetime_diff('d', $d_end, $d_start);
                        
                        for ($idx = 0; $idx <= $diff; $idx++) {
                            $date = new DateTime($d_start);

                            if ($idx > 0)
                                $date->add(new DateInterval('P1D'));

                            $d_start = $date->format('Y-m-d');
                            $ket_hari = $this->referensi_hari_model->check_day(date('Y-m-d', strtotime($d_start)));

                            if ($ket_hari == 'HK') {
                                $absensi = $this->absensi_model->get_data(array('a.tgl_absensi = ' => $d_start, 'a.nik' => $nik));

                                if ($absensi->num_rows() > 0) {
                                    $absensi_row = $absensi->row();
                                    $data_absensi = array(
                                        'keterangan' => $keterangan
                                    );
                                    $this->absensi_model->update($data_absensi, $absensi_row->kd_absensi);
                                } else {
                                    $data_absensi = array(
                                        'nik' => $nik,
                                        'kd_cabang' => $kd_cabang,
                                        'tgl_absensi' => $d_start,
                                        'keterangan' => $keterangan
                                    );
                                    $this->absensi_model->create($data_absensi);
                                }
                            }
                        }

                        $this->_render_absensi($id);
                    }

                    $message     = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table_approve');
                    
                    $db          = $this->sakit_model->get_by_id($id)->row();
                    $keterangan  = 'Keterangan sakit tanggal ';
                    $keterangan .= date('d-m-Y H:i:s', strtotime($db->permohonan_sakit_dari)) . ' s/d ' . date('d-m-Y H:i:s', strtotime($db->permohonan_sakit_sampai));
                    $keterangan .= ' ' . hgenerator::statu_approve($st_apr);

                    $this->hr_notif_model->create(array('nik' => $db->nik, 'keterangan' => $keterangan, 'eksekutor' => $apr_by));
                }
            } else {
                $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
            }
            echo json_encode($message);
        }
    }

    private function _render_absensi($id, $ket = 2) {
        $this->load->model('absensi_model');

        $data_sakit    = $this->sakit_model->get_by_id($id)->row();
        $d_start       = !empty($data_sakit->permohonan_sakit_dari) ? date('Y-m-d', strtotime($data_sakit->permohonan_sakit_dari)) : '';
        $d_end         = !empty($data_sakit->permohonan_sakit_sampai) ? date('Y-m-d', strtotime($data_sakit->permohonan_sakit_sampai)) : '';
        $nik           = $data_sakit->nik;
        $kd_cabang     = $data_sakit->kd_cabang;
        $kd_jabatan    = $data_sakit->kd_jabatan;
       // $kd_unit_kerja = $data_sakit->kd_unit_kerja;

        $diff = hgenerator::datetime_diff('d', $d_end, $d_start);
        for ($idx = 0; $idx <= $diff; $idx++) {
            $date = new DateTime($d_start);
            if ($idx > 0)
                $date->add(new DateInterval('P1D'));
            $d_start = $date->format('Y-m-d');

            $f = array('a.tgl_absensi = ' => $d_start, 'a.nik' => $nik);
            if (empty($ket)) {
                $f['a.keterangan'] = 2;
            }

            $absensi = $this->absensi_model->get_data($f);
            if ($absensi->num_rows() > 0) {
                $absensi_row = $absensi->row();
                $data_absensi = array(
                    'keterangan' => $ket
                );
                $this->absensi_model->update($data_absensi, $absensi_row->kd_absensi);
            } else {
                $data_absensi = array(
                    'nik'           => $nik,
                    'kd_cabang'     => $kd_cabang,
                    'tgl_absensi'   => $d_start,
                    'keterangan'    => 2,
                    'kd_jabatan'    => $kd_jabatan,
                    //'kd_unit_kerja' => $kd_unit_kerja
                );
                $this->absensi_model->create($data_absensi);
            }
        }
    }

    public function delete_attachment($insert_id) {
        if ($this->access_right->otoritas('delete', true)) {
            $attachment_path = $this->attachment_path;
            if (!empty($insert_id)) {
                foreach ($this->sakit_model->get_data(array('permohonan_sakit_id' => $insert_id))->result() as $row) {
                    if (!empty($row->surat_sakit)) {
                        $file_path = $attachment_path . $row->surat_sakit;
                        if (file_exists($file_path)) {
                            unlink($file_path);
                        }
                    }
                }
            }
        }
    }

    public function delete($id) {
        if ($this->access_right->otoritas('delete', true)) {
            $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
            $this->delete_attachment($id);
            if ($this->sakit_model->delete($id)) {
                $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
            }
            echo json_encode($message);
        }
    }

    public function get_pegawai_option() {
        $kd_cabang = $this->input->post('kd_cabang');
        $selected = $this->input->post('selected');

        $this->load->model('pegawai_model');
        $data = $this->pegawai_model->get_data(array('a.kd_cabang' => $kd_cabang));
        $option = array();

        foreach ($data->result() as $value) {
            $option[$value->nik] = $value->nik . ' - ' . $value->nama;
        }

        echo json_encode(hgenerator::array_to_option($option, $selected));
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

    public function download($file, $client_name) {
        $this->load->helper('download');

        $attachment_path = $this->attachment_path;
        $file_path = $attachment_path . $file;

        if (file_exists($file_path)) {
            $data = file_get_contents($file_path);
            $name = $client_name;

            force_download($name, $data);
        } else {
            echo 'File tidak ditemukan.';
        }
    }

    public function cek_tanggal() {
        $waktu_mulai = hgenerator::switch_tanggal($this->input->post('tanggal_mulai')) . ' ' . $this->input->post('jam_mulai');
        $waktu_berakhir = hgenerator::switch_tanggal($this->input->post('tanggal_berakhir')) . ' ' . $this->input->post('jam_berakhir');

        if (strtotime($waktu_mulai) <= strtotime($waktu_berakhir)) {
            return true;
        } else {
            $this->form_validation->set_message('cek_tanggal', 'Waktu Berakhir Sakit tidak boleh kurang dari Waktu Mulai Sakit.');
            return false;
        }
    }

    public function pdf() {
        if ($this->access_right->otoritas('print', true)) {
            $this->load->library("custom_table");
            $this->load->helper('hpdf');

            $pdf = new hpdf('A4-L');

            $pdf->judul('DAFTAR KETERANGAN SAKIT');

            $table = new stdClass();
            $header[0] = array("NPP", 1, 1, "Nama", 1, 1, "Jabatan", 1, 1, "Unit", 1, 1, "Area", 1, 1, "Rawat Inap", 1, 1, "Waktu Sakit", 1, 1, "Lama", 1, 1, "Diagnosis Doketer", 1, 1, "Tanggal Pemberitahuan", 1, 1, "Status", 1, 1);
            $table->header = $header;
            $table->align = array('nik' => 'center', 'tanggal' => 'center', 'rawat_inap' => 'center', 'add_tgl' => 'center');
            $table->style = "table";
            $table->numbering = false;
            $table->kolom = 9;

            $table->model = $this->class_name . '_model->data_table_report';
            $data = $this->custom_table->generate($table);

            $pdf->html($data['table']);
            $pdf->cetak();
        }
    }

    public function excel() {
        if ($this->access_right->otoritas('print', true)) {
            $this->load->helper('hexcel');

            $cell = new stdClass();
            $cell->judul = 'DAFTAR LEMBUR';
            $cell->kolom = 11;
            $cell->header[0] = array(
                'NPP' => 14.17,
                'Nama' => 31.5,
                'Jabatan' => 29.33,
                'Area' => 29.33,
                'Unit Kerja' => 29.33,
                'Rawat Inap' => 26.83,
                'Waktu Sakit' => 51,
                'Lama' => 17,
                'Diagnosis Doketer' => 17,
                'Tanggal Pemberitahuan' => 17,
                'Status' => 17
            );
            
            // Set Content Table
            $cell->align = array('nik' => 'center', 'tanggal' => 'center', 'rawat_inap' => 'center', 'add_tgl' => 'center');
            $cell->data = $this->sakit_model->data_table_report();
            $cell->message = 'Data tidak ditemukan';

            hexcel::generate_table($cell, 'keterangan_sakit', 'Excel2007');
        }
    }

    public function cancel($id) {
        if ($this->access_right->otoritas('delete', true)) {
            $message = array(false, 'Proses gagal', 'Proses pembatalan gagal.', '');
            if ($this->sakit_model->update(array('st_apr' => 'C'), $id)) {
                $this->_render_absensi($id, null);
                $message = array(true, 'Proses Berhasil', 'Proses pembatalan berhasil.', '#content_table');
            }
            echo json_encode($message);
        }
    }

}

/* End of file sakit.php */
/* Location: ./application/controllers/sakit.php */
