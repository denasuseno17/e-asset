<?php

class dashboard extends CI_Controller {

    private $session_mapping_jabatan;
    private $is_sdm;
    private $attachment_path;
    private $session_nik;
    private $session_jabatan;
    private $session_cabang;
    private $session_unit_kerja;
    private $limit = 10;

    public function __construct() {
        // Declaration
        parent::__construct();
        hprotection::login();
        $this->access_right->check(array('pegawai'));

        $this->class_name = get_class($this);
        $this->session_mapping_jabatan = $this->session->userdata('id_mapping_role');
        $this->is_sdm = strtoupper($this->session->userdata('grup_pusat')) == 'T' ? TRUE : FALSE;
        $this->session_nik = $this->session->userdata('nik_session');
        $this->session_jabatan = $this->session->userdata('kd_jabatan');
        $this->session_cabang = $this->session->userdata('cabang_user');
        $this->session_unit_kerja = $this->session->userdata('kd_unit_kerja');

        //attachment path
        $this->attachment_path = FCPATH . 'file/';

        $this->load->model('notifikasi_model');
        $this->load->model('parameter_model');
    }

    public function index() {
        $session_username = $this->session->userdata('username');

        $data['page'] = "dashboard";

        $grup_id = $this->session->userdata('kd_roles');
        $date_now = date("Y-m-d");
        $nik = $this->session->userdata('nik_session');

//        $this->load->model('menu_model');
//        $this->load->model('survey_model');
//        $this->load->model('survey_detail_model');
//        $this->load->model('survey_result_model');
//        $this->load->model('master_pegawai_model');
//        $this->load->model('pegawai_trainee_model');
//
//        $this->load->model('cuti_model');
//        $this->load->model('izin_model');
//        $this->load->model('sakit_model');
//        $this->load->model('lembur_model');
//        $this->load->model('mbt_model');
//        $this->load->model('pangkat_pegawai_model');
//        $this->load->model('pengajuan_diklat_peserta_model');
//        $data['peserta_diklat'] = $this->pengajuan_diklat_peserta_model->get_data(array("a.nik" => $nik, 'l.status' => 'T', 'a.is_batal is null' => null));
//        $data['masa_trainee'] = $this->master_pegawai_model->get_data(array("a.status_kerja" => '05', "age(now(),a.tanggal_pengangkatan) > '1 years 11 mons 0 days 00:00:00.00'" => null));
//        $this->load->model('hr_diklat_dinas_model');
        /*        $data['pengajuan_pelatihan'] = $this->hr_diklat_dinas_model->data_table_app_pelatihan();
          $data['pengajuan_peserta'] = $this->hr_diklat_dinas_model->data_table_app_peserta(); */
//        $data['pelatihan_expired'] = $this->hr_diklat_dinas_model->notif_expired();
//        $this->load->model('pelatihan_model');
        /*        $data['peserta_pelatihan'] = $this->pelatihan_model->get_peserta_pelatihan();
          $data['pengajar_pelatihan'] = $this->pelatihan_model->get_pengajar_pelatihan();
         */
//        $this->load->model('penghargaan_pegawai_model');
//        $data['data_penghargaan'] = $this->penghargaan_pegawai_model->data_table();
//        $menu = $this->menu_model->get_url_by_name('E-learning');
//        if (count($menu) > 0) {
//            $data['url_elearning'] = 'http://' . getenv('HTTP_HOST') . '/' . $menu[0]['url'];
//        }
//        $data['konf_kebutuhan_karyawan'] = $this->hr_notif_model->get_data(array('a.id_mapping_role' => $this->session_mapping_jabatan,
//            'a.keterangan' => 'Konfigurasi Kebutuhan Cabang'));
//        $this->load->model('pengajuan_penilaian_model');
//        $data['penilaian_kinerja'] = $this->pengajuan_penilaian_model->data_table_proses();
//        $data['adjust_pelatihan'] = $this->pelatihan_model->get_adjust_notif();
//        $this->load->model('jabatan_pegawai_model');
//        $data['spk_habis_berlaku'] = $this->jabatan_pegawai_model->get_data(array('a.nik' => $nik, "akhir_berlaku_sk >= to_date(to_char((akhir_berlaku_sk - interval '30' day), 'YYYY/MM/DD'), 'YYYY/MM/DD') and to_date(to_char((akhir_berlaku_sk - interval '30' day), 'YYYY/MM/DD'), 'YYYY/MM/DD') <= now()" => null));
//        $data['data_penghargaan'] = $this->notifikasi_model->notf_penghargaan_pegawai();
//        $data['data_pegawai'] = $this->notifikasi_model->notf_profil_pegawai();
//        $data['data_hukuman'] = $this->notifikasi_model->notf_hukuman_pegawai();
//        $data['data_phk'] = $this->notifikasi_model->notf_phk();
//        $data['data_sppd'] = $this->notifikasi_model->notf_sppd();
//        $data['data_cuti'] = $this->notifikasi_model->notf_cuti();
//        $data['data_penempatan'] = $this->notifikasi_model->notf_penempatan();
//        $data['prediksi_pensiun'] = $this->notifikasi_model->count_prediksi_pensiun();
//        $data['prediksi_level'] = $this->notifikasi_model->count_prediksi_level();
//        $data['data_ulang_tahun'] = $this->notifikasi_model->get_ulang_tahun();
//        $data['berita_duka'] = $this->notifikasi_model->get_duka();
//        $data['get_kesalahan_pass'] = $this->notifikasi_model->get_kesalahan_pass();
//        $data['data_tunjangan_kesehatan'] = $this->notifikasi_model->notf_tunjangan_kesehatan();
//        $data['data_notif_tunjangan_cuti'] = $this->cuti_model->notif_tunjangan_cuti();
//        $data['data_notif_tunjangan_perjalanan_suci'] = $this->cuti_model->notif_tunjangan_perjalanan_suci();
//        $data['data_tunjangan_kematian'] = $this->notifikasi_model->notf_tunj_kematian();
//        $data['berita_perusahaan'] = $this->notifikasi_model->get_news();
//
//        $data['pegawai_mbt'] = $this->master_pegawai_model->get_data(array("age(now(),e.tgl_lahir) > '53 years 11 mons 0 days 00:00:00.00'
//							   and a.status_kerja <> '15' and a.status_kerja <> '16' and a.status_kerja <> '21'" => null));
        # Added     : Aug, 28 2014  10.54
        # By        : Dena Agus Suseno
        #             Mencari nilai jumlah pegawai yang menjelang habis masa traineenya
//        $data['masa_trainee_pegawai_habis'] = $this->pegawai_trainee_model->data()->get()->num_rows();
        # Notifikasi MBT dan MPN
//        $data['mbt'] = $this->mbt_model->data()->get()->num_rows();
//        $data['mpn'] = $this->mbt_model->data_mpn()->get()->num_rows();
//        $data['total_pegawai'] = $this->master_pegawai_model->data_hitung_all();
        $data['is_sdm'] = $this->is_sdm;

        //right bar
//        $data['survey'] = $this->survey_model->get_data_count_result(array('a.status' => 'P',
//            "(a.kd_jabatan is null or a.kd_jabatan= '" . $this->session_jabatan . "')" => null,
//            "(a.kd_cabang is null or a.kd_cabang= '" . $this->session_cabang . "')" => null,
//            "(a.kd_unit_kerja is null or a.kd_unit_kerja= '" . $this->session_unit_kerja . "')" => null
//        ));

        $this->load->view('template', $data);
    }

    public function pemberitahuan() {
        $nik = $this->session->userdata('nik_session');
        $notifikasi_perubahan_data = $this->hr_notif_model->get_data(array('a.nik' => $nik));
        $total = 0;
        $list = '';
        foreach ($notifikasi_perubahan_data->result() as $value) {
            $id = $value->notif_id;
            $st = '';
            if ($value->status == 'f' || $value->status == '') {
                $total++;
                $st = '<i class=" icon-question-sign"></i>';
            }
 
            $status = $value->status == 'f';
             $data               = array(
                'status' => 'T'

            );
            
        $this->hr_notif_model->update($data, $id);    
            
            $list .= '<li style="line-height:15px !important;margin-bottom:5px !important;">
                        <a href="#">
                            <div class="details">
                                <div class="name"><b>' . $value->nama . ' ' . $st . '</b></div>
                                <div class="name" style="font-size:8px;font-style:italic;">' . ucwords(hgenerator::dateAgo($value->waktu)) . '</div>
                                <div class="message" style="color:#666;margin-bottom:8px;"><i class="icon-quote-left"></i> ' . $value->keterangan . ' <i class="icon-quote-right"></i></div>
                            </div>
                        </a>
                    </li>';
        }
        $list .= '<li><a href="' . base_url() . 'dashboard/pemberitahuan_list" class="btn blue align_left"><span>Lihat Semua Pemberitahuan</span></a></li>';

    
        
        echo json_encode(array('list' => $list, 'total' => $total));
    }

    public function pemberitahuan_list() {
        $data['title'] = "Daftar Pemberitahuan";
        $data['page'] = "dashboard/pemberitahuan";
        $data['data_source'] = base_url() . "dashboard/pemberitahuan_list_load";
        $data['range1'] = '';
        $data['range2'] = '';
        $this->load->view('template', $data);
    }

    public function pemberitahuan_list_load($page = 0) {
        $this->load->library("custom_table");
        $this->load->model('hr_notif_model');

        $table = new stdClass();
        $header[0] = array("Keterangan Pemberitahuan", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";

        $table->model = 'hr_notif_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function informasi_persetujuan() {
//        $data['is_sdm'] = $this->is_sdm;
//        if ($this->is_sdm) {
        $data['is_sdm'] = false;
        $data = array();



        /* Persetujuan Gaji Pro pegawai */
        $this->load->model('gaji_pro_model');
        $pengajuan_perubahan_status = $this->gaji_pro_model->notif_approve();
        if ($pengajuan_perubahan_status > 0) {
            $data[] = array( 
                'link'  => base_url() . 'gaji_pro/approval',
                'label' => 'Ada ' . $pengajuan_perubahan_status . ' pengajuan Gaji Pro Pegawai yang membutuhkan approval anda.'
            );
        }


        /* Persetujuan Gaji Pro Resign pegawai */
        $this->load->model('gaji_pro_resign_model');
        $pengajuan_perubahan_status = $this->gaji_pro_resign_model->notif_approve();
        if ($pengajuan_perubahan_status > 0) {
            $data[] = array( 
                'link'  => base_url() . 'gaji_pro_resign/approval',
                'label' => 'Ada ' . $pengajuan_perubahan_status . ' pengajuan Gaji Pro Resign Pegawai yang membutuhkan approval anda.'
            );
        }

        /* Persetujuan Pinbuk Lembur */
        $this->load->model('pinbuk_lembur_spj_model');
        $pengajuan_perubahan_status = $this->pinbuk_lembur_spj_model->notif_approve();
        if ($pengajuan_perubahan_status > 0) {
            $data[] = array( 
                'link'  => base_url() . 'pinbuk_lembur_spj/approval',
                'label' => 'Ada ' . $pengajuan_perubahan_status . ' pengajuan Pinbuk Lembur yang membutuhkan approval anda.'
            );
        }

        /* Persetujuan Tagihan Lembur */
        $this->load->model('tagihan_lembur_model');
        $pengajuan_perubahan_status = $this->tagihan_lembur_model->notif_approve();
        if ($pengajuan_perubahan_status > 0) {
            $data[] = array( 
                'link'  => base_url() . 'tagihan_lembur/approval',
                'label' => 'Ada ' . $pengajuan_perubahan_status . ' pengajuan Tagihan Lembur yang membutuhkan approval anda.'
            );
        }


        /* Persetujuan mutasi pegawai */
        $this->load->model('mutasi_jabatan_model');
        $pengajuan_perubahan_status = $this->mutasi_jabatan_model->notif_approve();
        if ($pengajuan_perubahan_status > 0) {
            $data[] = array( 
                'link'  => base_url() . 'mutasi_jabatan/approval',
                'label' => 'Ada ' . $pengajuan_perubahan_status . ' pengajuan Mutasi Pegawai yang membutuhkan approval anda.'
            );
        }


        /* Persetujuan Gaji pegawai */
        $this->load->model('status_generate_gaji_model');
        $pengajuan_perubahan_status = $this->status_generate_gaji_model->notif_approve();
        if ($pengajuan_perubahan_status > 0) {
            $data[] = array( 
                'link'  => base_url() . 'gaji/approval',
                'label' => 'Ada ' . $pengajuan_perubahan_status . ' pengajuan Gaji Pegawai yang membutuhkan approval anda.'
            );
        }


        /* Persetujuan Tagihan pegawai */
        $this->load->model('status_generate_model');
        $pengajuan_perubahan_status = $this->status_generate_model->notif_approve();
        if ($pengajuan_perubahan_status > 0) {
            $data[] = array( 
                'link'  => base_url() . 'tagihan/approval',
                'label' => 'Ada ' . $pengajuan_perubahan_status . ' pengajuan Tagihan Pegawai OS yang membutuhkan approval anda.'
            );
        }

        /* Persetujuan Tagihan Perkuatan pegawai */
        $this->load->model('tagihan_perkuatan_model');
        $pengajuan_perubahan_status = $this->tagihan_perkuatan_model->notif_approve();
        if ($pengajuan_perubahan_status > 0) {
            //print_debug('hallo');
            $data[] = array( 
                'link'  => base_url() . 'tagihan_perkuatan/approval',
                'label' => 'Ada ' . $pengajuan_perubahan_status . ' pengajuan Tagihan Perkuatan Pegawai OS yang membutuhkan approval anda.'
            );
        }

        /* Persetujuan Tagihan Susulan pegawai */
        $this->load->model('tagihan_susulan_model');
        $pengajuan_perubahan_status = $this->tagihan_susulan_model->notif_approve();
        if ($pengajuan_perubahan_status > 0) {
            //print_debug('hallo');
            $data[] = array( 
                'link'  => base_url() . 'tagihan_susulan/approval',
                'label' => 'Ada ' . $pengajuan_perubahan_status . ' pengajuan Tagihan Susulan Pegawai OS yang membutuhkan approval anda.'
            );
        }

        /* Persetujuan Tagihan Rapel pegawai */
        $this->load->model('tagihan_rapel_model');
        $pengajuan_perubahan_status = $this->tagihan_rapel_model->notif_approve();
        if ($pengajuan_perubahan_status > 0) {
            //print_debug('hallo');
            $data[] = array( 
                'link'  => base_url() . 'tagihan_rapel/approval',
                'label' => 'Ada ' . $pengajuan_perubahan_status . ' pengajuan Tagihan Rapel Pegawai OS yang membutuhkan approval anda.'
            );
        }
        
        /* Persetujuan backup pegawai */
        $this->load->model('pot_absen_backup_model');
        $pengajuan_perubahan_status = $this->pot_absen_backup_model->notif_approve();
        if ($pengajuan_perubahan_status > 0) {
            $data[] = array( 
                'link'  => base_url() . 'pot_absen_backup/approval',
                'label' => 'Ada ' . $pengajuan_perubahan_status . ' pengajuan Pegawai Pengganti (Backup) yang membutuhkan approval anda.'
            );
        }

        /* Persetujuan resign pegawai */
        $this->load->model('phk_pegawai_model');
        $pengajuan_perubahan_status = $this->phk_pegawai_model->notif_approve();
        if ($pengajuan_perubahan_status > 0) {
            $data[] = array( 
                'link'  => base_url() . 'phk_pegawai/approval',
                'label' => 'Ada ' . $pengajuan_perubahan_status . ' pengajuan Resign Pegawai yang membutuhkan approval anda.'
            );
        }


//        /* Persetujuan Gaji pegawai */
//        $this->load->model('posting_model');
//        $pengajuan_perubahan_status = $this->posting_model->notif_approve();
//        if ($pengajuan_perubahan_status > 0) {
//            $data[] = array( 
//                'link'  => base_url() . 'posting/approval',
//                'label' => 'Ada ' . $pengajuan_perubahan_status . ' pengajuan Posting Pegawai yang membutuhkan approval anda.'
//            );
//        }
//


        /* Persetujuan Cuti */
        $this->load->model('cuti_model');
        $cuti = $this->cuti_model->notif_approve();
        if ($cuti > 0) {
            $data[] = array(
                'link' => base_url() . 'cuti/approval',
                'label' => 'Ada ' . $cuti . ' pengajuan cuti yang membutuhkan approval anda.'
            );
        }

        /* Persetujuan Izin */
        $this->load->model('izin_model');
        $izin = $this->izin_model->notif_approve();
        if ($izin > 0) {
            $data[] = array(
                'link' => base_url() . 'izin/approval',
                'label' => 'Ada ' . $izin . ' pengajuan izin yang membutuhkan approval anda.'
            );
        }

        /* Persetujuan Sakit */
        $this->load->model('sakit_model');
        $sakit = $this->sakit_model->notif_approve();
        if ($sakit > 0) {
            $data[] = array(
                'link' => base_url() . 'sakit/approval',
                'label' => 'Ada ' . $sakit . ' keterangan sakit yang membutuhkan approval anda.'
            );
        }

        /* Persetujuan Lembur */
//        $this->load->model('lembur_model');
//        $lembur = $this->lembur_model->notif_approve();
//        if ($lembur > 0) {
//            $data[] = array(
//                'link' => base_url() . 'lembur/approval',
//                'label' => 'Ada ' . $lembur . ' pengajuan lembur yang membutuhkan approval anda.'
//            );
//        }



        /* Persetujuan Permintaan Pegawai */
        $permintaan = $this->notifikasi_model->notf_permintaan();
        if ($permintaan > 0) {
            $data[] = array(
                'link' => base_url() . 'permintaan_pegawai_controller/persetujuan',
                'label' => 'Ada ' . $permintaan . ' pengajuan permintaan pegawai , dan membutuhkan approval anda.'
            );
        }





//        
        /* Persetujuan Perubahan Data Pegawai */
        $this->load->model('master_pegawai_model');

        // Filtering
        $condition = array();

        # Jika user yang login adalah admin cabang
        if (strtoupper($this->session->userdata('grup_pusat')) == 'T') {
            # Jika user yang login adalah amdin pusat
            if ($this->session->userdata('act') == '4') {
               // $condition['a.approval_admin_cabang'] = 'T';
                $condition['a.approval_admin_pusat'] = 'F';
            } else {
                //$condition['a.approval_admin_cabang'] = 'F';
                $condition['a.approval_admin_pusat'] = 'F';
            }

            //Otoritas Data
            $nik_s = $this->session->userdata('nik_session');
            $otor = $this->access_right->get_role('data', 'pegawai');

            if ($otor == '1') {
                $condition['a.nik'] = '0';
            } else if ($otor == '2') {
                $hierarchy = $this->access_right->hierarchy($this->session->userdata('id_mapping_role'));
                $status = '(';
                $status .= " a.nik = '{$nik_s}' ";
                $status .= " OR (a.kd_cabang IN ({$hierarchy['kd_cabang']})";
                $status .= " AND a.kd_unit_kerja IN ({$hierarchy['kd_unit_kerja']})";
                $status .= " AND a.kd_jabatan IN ({$hierarchy['kd_jabatan']}))";
                $status .= ')';
                $condition[$status] = NULL;
            } else if ($otor == '3') {
                $kd_cabang_penempatan = $this->access_right->group_otor();

                $status = '(';
                $status .= " a.nik = '{$nik_s}' ";
                $status .= " OR a.kd_cabang = '{$kd_cabang_penempatan}'";
                $status .= ')';
                
                // $condition['a.kd_cabang'] = $this->access_right->group_otor();//$this->session->userdata('kd_cabang');
            }
            $pegawai = $this->master_pegawai_model->data_table_approval_notif($condition);
           // print_debug($pegawai);
            if ($pegawai['total'] > 0) {
                $data[] = array(
                    'link' => base_url() . 'pegawai/add_approval',
                    'label' => 'Ada ' . $pegawai['total'] . ' perubahan data pegawai yang membutuhkan approval anda.'
                );
            }
        }









        $this->load->view('notifikasi/informasi_persetujuan', array('data' => $data));
//        } else {
//            echo '
//            <p>- Tidak ada informasi persetujuan untuk anda -</p>
//          ';
//        }
    }

    public function ulang_tahun() {

        $data['parameter'] = $this->parameter_model->get();

        $nik = $this->session->userdata('nik_session');
        $data['ultah_user'] = $this->notifikasi_model->get_data_ultah(array('a.nik' => $nik,'a.status_aktif' => 't'));

        $data_ultah = $this->notifikasi_model->get_data_ultah(array('a.status_aktif' => 't'));
        $data['total_ultah'] = count($data_ultah);
        $data['data_ultah'] = $data_ultah;
        $this->load->view('notifikasi/ulang_tahun', $data);
    }

    public function jatuh_tempo_pkwt() {
        $data['parameter'] = $this->parameter_model->get();
        $nik = $this->session->userdata('nik_session');

        $data['total_jatuh_tempo'] = $this->notifikasi_model->get_jatuh_tempo()->count_all_results();
        $data['data_jatuh_tempo'] = $this->notifikasi_model->get_jatuh_tempo()->get();

        $this->load->view('notifikasi/jatuh_tempo_pkwt', $data);
    }

    public function pegawai_baru() {
        $data['parameter'] = $this->parameter_model->get();
        $nik = $this->session->userdata('nik_session');

        $data['total_pegawai_baru'] = $this->notifikasi_model->get_pegawai_baru()->count_all_results();
        $data['data_pegawai_baru'] = $this->notifikasi_model->get_pegawai_baru()->get();

        $this->load->view('notifikasi/pegawai_baru', $data);
    }

    public function berlaku_sim() {
        $data['parameter'] = $this->parameter_model->get();
        $nik = $this->session->userdata('nik_session');

        $data['total_sim'] = $this->notifikasi_model->get_berlaku_sim()->count_all_results();
        $data['data_sim'] = $this->notifikasi_model->get_berlaku_sim()->get();

        $this->load->view('notifikasi/berlaku_sim', $data);
    }

    public function berlaku_kta() {
        $data['parameter'] = $this->parameter_model->get();
        $nik = $this->session->userdata('nik_session');

        $data['total_kta'] = $this->notifikasi_model->get_berlaku_kta()->count_all_results();
        $data['data_kta'] = $this->notifikasi_model->get_berlaku_kta()->get();

        $this->load->view('notifikasi/berlaku_kta', $data);
    }

    public function info_pegawai_aktif() {
        $this->load->library('lgrafik');

        $filter = array();
        $data_column = array();
        $data_pie = array();

        $grafik = new stdClass();
        $grafik->title['text'] = "Data Pegawai PT. Artdeco Sejahtera Abadi";
        $grafik->chart = array(
            'plotBackgroundColor' => NULL,
            'plotBorderWidth' => NULL,
            'plotShadow' => false
        );
        $grafik->tooltip = array(
            'pointFormat' => '{series.name}: <b>{point.percentage:.1f}%</b>'
        );
        $grafik->plotOptions = array(
            'pie' => array(
                'allowPointSelect' => true,
                'cursor' => 'pointer',
                'dataLabels' => array('enabled' => false),
                'showInLegend' => true
            )
        );
        $grafik->series[] = array(
            'type' => 'pie',
            'name' => 'Pegawai Aktif',
            'data' => array(
                array('Tetap', 1230),
                array('Kontrak', 300),
                array('Direktur', 30)
            )
        );

        echo $this->lgrafik->render($grafik);
    }

    /* Download SOP atau Manual Book */

    public function download() {
        $this->load->helper('download');
        $this->load->model('roles_model');

        $kd_roles = $this->session->userdata('kd_roles');

        $grup = $this->roles_model->get_by_id($kd_roles)->row();
        $sop_name = $grup->sop_name;
        $sop_file = $grup->sop_file;
        //print_debug($sop_file);

        if (!empty($sop_file)) {
            $file_path = $this->attachment_path . 'sop/' . $sop_file;

            if (file_exists($file_path)) {
                $data = file_get_contents($file_path);
                force_download($sop_name, $data);
            } else {
                echo 'File tidak ditemukan.';
            }
        } else {
            echo 'File tidak ditemukan.';
        }
    }

    public function buku_panduan() {
        $this->load->helper('download');
        $this->load->model('roles_model');

        $file_name = 'buku_panduan.pdf';
        $file_path = $this->attachment_path . 'sop/' . $file_name;

        if (file_exists($file_path)) {
            $data = file_get_contents($file_path);
            force_download($file_name, $data);
        } else {
            echo 'File tidak ditemukan.';
        }
    }

    /* ADD BY AGNI */

    public function change_password($data = '') {
        $this->load->model('user_model');
        $kd_roles = $this->session->userdata('kd_roles');
        $nik = $this->session->userdata('nik_session');
        $q = $this->db->query("select user_id from hr_user where nik='$nik'");
        foreach ($q->result_array() as $row) {
            $userid = $row['user_id'];
        }
        $data['data_user'] = $this->user_model->data_user_mdl($userid);
        $data['title'] = "Ganti Username / Password";
        $data['page'] = 'user/edit_user';
        $this->load->view('template', $data);
    }

    public function check_old_pass() 
    {
        $this->load->model('user_model');
        return $this->user_model->check_old_pass();
    }

    public function update_user() 
    {
        $this->load->model('user_model');

        $nik                = $this->input->post('txtnik');
        $password_lama      = $this->input->post('txtplama');
        $username_baru      = $this->input->post('txtubaru');
        $password_baru      = $this->input->post('txtpbaru');
        $password_baru_conf = $this->input->post('txtpbaruconf');
        $chek_old_pass      = $this->check_old_pass();

        if ($chek_old_pass == '0') {
            $data['status']  = "error";
            $data['message'] = "Password Salah / Tidak Boleh Kosong";

            $this->change_password($data);
        } else if ($password_baru == '') {
            $data['status']  = "error";
            $data['message'] = "Password Baru Tidak Boleh Kosong";

            $this->change_password($data);
        } else {
            if ($password_lama == $password_baru) {
                $data['status']  = "error";
                $data['message'] = "Password Baru Tidak Boleh Sama Dengan Pasword Lama";

                $this->change_password($data);
            } else {
                if ($password_baru_conf == $password_baru) {
                    $this->user_model->update_user();

                    $data['status']  = "success";
                    $data['message'] = "Sukses Update Data Password";

                    $this->change_password($data);
                } else {
                    $data['status']  = "error";
                    $data['message'] = "Password Baru anda tidak sama.";

                    $this->change_password($data);
                }
            }
        }
    }

    public function cek_expired_pass_by_agni() {
        $username = $this->session->userdata('username');
        /* CEK LAST UPDATE PSSWORD */
        $q = $this->db->query("select last_update from hr_user where user_name='$username'");
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $data) {
                $last_update = $data->last_update;
            }
        }
        $date = date_create($last_update);
        date_add($date, date_interval_create_from_date_string('30 days'));
        $date_max = date_format($date, 'Y-m-d');
        /* ------------------------- */
        /* ------- REDIRECT -------- */
        if (date("Y-m-d") > $date_max) {
            //redirect('user/change_password');
            echo "TRUE";
        }
        /* ------------------------- */
    }

    public function cek_expired_pass() {
        $this->load->model('user_model');
        $user_id = $this->session->userdata('user_id');
        $user = $this->user_model->get_data(array('a.user_id' => $user_id));
        $message = array(false, '');
        if ($user->num_rows()) {
            $data = $user->row();
            $last_login = hgenerator::datetime_diff('d', date('Y-m-d'), $data->last_update);
            if ($last_login >= 30 || md5($data->nik) == $data->user_password) {
                $message = array(true, base_url() . 'user/change_password');
            }
        }

        echo json_encode($message);
    }

}

/* End of file login.php */
/* Location: ./application/controllers/login.php */

