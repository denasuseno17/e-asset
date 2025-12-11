<?php

/**
 * Description of lembur
 *
 * @author Dena Agus Suseno
 */
class spj_perjalanan_dinas extends CI_Controller {

    private $class_name;
    private $limit = 10;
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
        $this->load->model('pejabat_ttd_model');
    }

    public function index() {
        $this->load->model('lokasi_kerja_model');
        $this->load->model('jabatan_model');
        $this->load->model('pengguna_model');

        $data['is_sdm'] = $this->is_sdm;

        $data['title'] = '<i class="icon-time"></i> Perjalanan Dinas (SPJ)';
        $data['page'] = $this->class_name . '/index';

        $data['data_source'] = base_url($this->class_name . '/load');
        $data['pegawai_source'] = base_url('pegawai/search_pegawai');

  

        $data['button_group'] = array();

        if ($this->access_right->otoritas('add')) {
            $data['button_group'][] = anchor(null, '<i class="icon-plus"></i> Tambah', array('id' => 'button-add-lembur', 'class' => 'btn yellow', 'onclick' => 'load_form(this.id)', 'data-source' => base_url($this->class_name . '/add')));
        }

        $base_url = base_url() . $this->class_name;
        $base_url_images = base_url() . 'images';

        $data['print_group'] = array();
        if ($this->access_right->otoritas('print')) {
            $data['print_group'] = array(
                anchor(null, '<img src="' . $base_url_images . '/doc_pdf.png" />', array('id' => 'button-print-pdf', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak PDF', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/pdf')),
                anchor(null, '<img src="' . $base_url_images . '/doc_excel.png" />', array('id' => 'button-print-excel', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak Excel', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/excel'))
            );

            $data['dropdown_print_options'] = array(
                '' => array('title' => '--Pilih Cetak Laporan--', 'icon' => ''),
                $base_url . '/pdf_lembur' => array('title' => 'Cetak PDF', 'icon' => $base_url_images . '/doc_pdf.png'),
                $base_url . '/excel_lembur' => array('title' => 'Cetak Excel', 'icon' => $base_url_images . '/doc_excel.png')
            );
        }


        $data['cabang_source'] = base_url('pegawai/get_cabang');
        $data['penempatan_source'] = base_url('pegawai/get_penempatan');
        $data['jabatan_source'] = base_url('pegawai/get_jabatan');
        $data['lokasikerja_options'] = $this->pengguna_model->options_pengguna('--Semua--');
        $data['lokasicabang_options'] = $this->lokasi_kerja_model->options_kelas('--Pilih Cabang--');
        $data['kcp_options'] = $this->lokasi_kerja_model->options_kcp('--Semua--');;
        $data['jabatan_options'] = $this->jabatan_model->options_jabatan('--Semua--');
        
        $data['range1'] = ''; //date('d-m-Y');
        $data['range2'] = ''; //date('d-m-Y');
        $this->access_right->activity_logs('view', 'Perjalanan Dinas (SPJ)');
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
        $header[0] = array("NPP", 1, 1, "Nama", 1, 1, "Jabatan", 1, 1, "Area", 1, 1, "Total Amount", 1, 1, "Tanggal dibuat", 1, 1, "AKSI", 1, 1);
        $table->header = $header;
        $table->align = array('nik' => 'center', 'tanggal' => 'center', 'status' => 'center', 'total_amount' => 'right', 'add_tanggal' => 'center', 'action' => 'left');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;
        $table->id = 'daftar_lembur';

        $table->model = $this->class_name . '_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function load_lembar_kerja($page = 0) {
        // print_debug($this->input->post('id'));
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array(
            "Tanggal", 2, 1,
            "Jam Lembur", 2, 1,
            "Total Jam", 1, 2,
            "Hari", 1, 2,
            "Hari", 2, 1,
            "In Charge", 1, 1,
            "Amount", 1, 1,
            "Keterangan", 1, 2
        );
        $header[1] = array(
            "Berangkat", 1, 1,
            "Pulang", 1, 1,
            "Mulai", 1, 1,
            "Selesai", 1, 1,
            "Lama", 1, 1,
            "K/L", 1, 1,
            "Per Jam(Rp)", 1, 1,
            "(Rp)", 1, 1
        );
        $table->header = $header;
        $table->align = array('hari' => 'center','kategori_lembur' => 'center', 'tanggal_lkl' => 'center', 'waktu_mulai' => 'center', 'waktu_selesai' => 'center', 'total_jam' => 'center', 'gapok' => 'right', 'perjam' => 'right', 'jam_ke1' => 'right', 'jam_ke2' => 'right', 'amount' => 'right');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = true;
        $table->id = 'daftar_lembur_lembar_kerja' . $this->input->post('id');

        $table->model = $this->class_name . '_model->data_table_lembar_kerja';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }


    public function add($id = '') {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $title = 'Tambah Data SPJ';
            $data['form_action'] = $this->class_name . '/proses';
            $data['pegawai_source'] = base_url('pegawai/search_pegawai');
            $data['is_sdm'] = $this->is_sdm;
            $data['id'] = $id;
            $data['detail'] = array();

            $this->load->model('pengguna_model');
            $this->load->model('lokasi_kerja_model');
            $this->load->model('kota_model');
            $this->load->model('jabatan_model');
            $data['lokasikerja_options'] = $this->pengguna_model->options_pengguna('--Semua--');
            $data['lokasicabang_options'] = $this->lokasi_kerja_model->options_kelas('--Pilih Cabang--');
            $data['kcp_options'] = $this->lokasi_kerja_model->options_kcp('--Semua--');
            $data['cabang_source'] = base_url('pegawai/get_cabang');
            $data['penempatan_source'] = base_url('pegawai/get_penempatan');
            $data['jabatan_source'] = base_url('pegawai/get_jabatan');
            $data['umk_source'] = $this->class_name . '/get_umk';
            $data['tempat_lahir'] = $this->kota_model->options();
            $data['jabatan_options'] = $this->jabatan_model->options('--Semua--');
            $data['jns_spj'] = hgenerator::opsi_jns_spj();
            
            if ($id != '') {
                $title = 'Edit Data SPJ';
                $db = $this->spj_perjalanan_dinas_model->get_by_id($id);

                if ($db->num_rows() > 0) {
                    $row = $db->row();
                    $data['default'] = $row;
                    $data['detail'] = $this->spj_perjalanan_dinas_model->get_by_id_detail(array('a.spj_id' => $id))->result();
                }
            } else {
//                if (!$this->is_sdm) {
//                    $this->load->model('master_pegawai_model');
//
//                    $data['is_sdm'] = false;
//                    $nik_session = $this->session->userdata('nik_session');
//                    $db = $this->master_pegawai_model->get_by_id($nik_session);
//
//                    if ($db->num_rows() > 0) {
//                        $row = $db->row();
//                        $data['default'] = $row;
//                    }
//                }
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

    public function detail($id = '') {

       

        $this->load->model('referensi_hari_model');

        $data['form_action'] = $this->class_name . '/proses_approve';
        $data['lembar_kerja_source'] = base_url() . $this->class_name . '/load_lembar_kerja';

        $data['button_group1'] = array(
            anchor(null, '&nbsp; Cetak Surat Perintah Kerja Lembur', array('id' => 'button-print-pdf-spkl-' . $id, 'class' => 'btn outline pull-right button-print-pdf btn-print-blok-text', 'rel' => 'tooltip', 'title' => 'Cetak PDF', 'onclick' => 'do_print(this.id, \'#finput' . $id . '\')', 'data-source' => base_url() . $this->class_name . '/pdf_spkl'))
        );

        $data['button_group2'] = array(
            anchor(null, '<i class="icon-edit"></i> Isi Lembar Kerja Lembur', array('style' => 'padding-left:4px !important;', 'id' => 'button-add-tambah_detail' . $id, 'class' => 'btn yellow', 'rel' => 'tooltip', 'title' => 'Isi Lembar Kerja Lembur', 'onclick' => 'load_form_modal(this.id, \'#form-content-lkl\')', 'data-source' => base_url() . $this->class_name . '/isi_lkl/' . $id)),
            anchor(null, '&nbsp; Cetak Lembar Kerja Lembur', array('id' => 'button-print-pdf-lkl-' . $id, 'class' => 'btn outline pull-right button-print-pdf btn-print-blok-text', 'rel' => 'tooltip', 'title' => 'Cetak PDF', 'onclick' => 'do_print(this.id, \'#finput' . $id . '\')', 'data-source' => base_url() . $this->class_name . '/pdf_lkl'))
        );

 
        $data['id'] = $id;
 

        $db = $this->spj_perjalanan_dinas_model->get_by_id($id);

        if ($db->num_rows() > 0) {
            $row = $db->row();
            $data['default'] = $row;


            $data['day_information'] = $this->referensi_hari_model->day_information($row->tanggal_mulai, $row->tanggal_selesai);
        }

     
        $this->load->view($this->class_name . '/detail', $data);
    }

    public function isi_lkl($id = '') {
        $data['title'] = 'Form Laporan Kerja Lembur';
        $data['form_action'] = $this->class_name . '/proses_lkl';
        $data['id'] = $id;

        $data['data_lkl'] = $this->spj_perjalanan_dinas_model->get_data_lembar_kerja(array('spj_id' => $id), 'tanggal_lkl')->get();
      
        $this->load->view($this->class_name . '/form_lkl', $data);
    }


    public function proses() {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $this->form_validation->set_rules('nama', 'NPP & Nama', 'trim|required|matches[temp_nama]');
            //$this->form_validation->set_rules('tanggal_mulai', 'Tanggal Mulai', 'required');
            //$this->form_validation->set_rules('tanggal_selesai', 'Tanggal Selesai', 'required|callback_cek_tanggal');
            $this->load->model("referensi_hari_model");
            if ($this->form_validation->run()) {

                    $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                    $id = $this->input->post('id');
                    $add_by = $this->nik_session;
                    //$tanggal_mulai = hgenerator::switch_tanggal($this->input->post('tanggal_mulai'));
                    //$tanggal_selesai = hgenerator::switch_tanggal($this->input->post('tanggal_selesai'));
                    $kd_jabatan=$this->input->post('kd_jabatan');
                    $is_backup=$this->input->post('is_backup'); 

                        if($is_backup=='1'){
                        $kd_pengguna = $this->input->post('select_cabang');
                        $kd_jabatan=$this->input->post('select_jabatan'); 
                        }else{
                        $kd_pengguna = $this->input->post('kd_pengguna');
                        $kd_jabatan=$this->input->post('kd_jabatan');               
                        }

                    $data = array(
                        'nik' => $this->input->post('nik'),
                        //'tanggal_mulai' => $tanggal_mulai,
                        //'tanggal_selesai' => $tanggal_selesai,
                    );

                    // Data lembar kerja
                    $tanggal_lk = $this->input->post('tanggal_lk');
                    $tanggal_pulang = $this->input->post('tanggal_pulang');
                    //print_debug($tanggal_lk);
                    $mulai_lk = $this->input->post('jam_mulai');
                    $selesai_lk = $this->input->post('jam_selesai');
                    $alasan_lk = $this->input->post('target_lk');
                    $data_tarif_spj = array();
                    $totamount=0;
                    $tarif=0;
                    if (is_array($tanggal_lk)) {
                        foreach ($tanggal_lk as $a => $b) {
                            //print_debug(hgenerator::switch_tanggal($b));
                    $kategori_spj = ''; // HL : Hari Libur, HK : Hari Kerja, CB: Cuti Bersama
                    $kategori_spj = $this->referensi_hari_model->check_day(hgenerator::switch_tanggal($b));
                    
                    $lama_lembur = hgenerator::datetime_diff('h', date('Y-m-d') . ' ' . $selesai_lk[$a], date('Y-m-d') . ' ' . $mulai_lk[$a]);
                    //print_debug($lama_lembur);

                        $nik=$this->input->post('nik');
            
                        $lama_kerja = hgenerator::datetime_diff('d', $tanggal_pulang[$a], $tanggal_lk[$a]);
                        //print_debug($lama_kerja);
                        $lama_kerja=$lama_kerja+1;
          
                        


                		//if (strlen($kd_jabatan)==3) $kd_jabatan= substr($kd_jabatan,1,2); 
                		//if (strlen($kd_jabatan)==4) $kd_jabatan= substr($kd_jabatan,2,2);
             
                        $query = $this->db->query("select * from hr_tarif_spj where kd_spj='$kategori_spj' and kd_jabatan='$kd_jabatan'");
                        foreach ($query->result() as $value) {
                        $tarif = $value->tarif;
                        }
                        
                        $amount = $lama_kerja*$tarif;
                        

                         
 
           


                            $data_tarif_spj[] = array(
                                'tanggal_pergi' => hgenerator::switch_tanggal($b),
                                'tanggal_pulang' => hgenerator::switch_tanggal($tanggal_pulang[$a]),
                                'waktu_mulai' => $mulai_lk[$a],
                                'waktu_selesai' => $selesai_lk[$a],
                                'keterangan' => $alasan_lk[$a],
                                'total_jam' => $lama_lembur,
                                'total_hari' => $lama_kerja,
                                'incharge' => $tarif,
                                'kategori_spj' => $kategori_spj,
                                'amount' => $amount
                            );



          

                    
                        $totamount=$totamount+$amount;

                        }



                    }

                    $data['is_backup'] = $is_backup;
                    if($is_backup=='1'){
                    $kd_pengguna_backup = $this->input->post('select_cabang');
                    $kd_cabang_backup = $this->input->post('select_cabang_pengguna');
                    $kd_cabang_penempatan_backup = $this->input->post('lokasi_penempatan');
                    $kd_jabatan_backup = $this->input->post('select_jabatan');
                    
                    
                    $data['kd_pengguna_backup'] = $kd_pengguna_backup;
                    $data['kd_cabang_backup'] = $kd_cabang_backup;
                    $data['kd_cabang_penempatan_backup'] = $kd_cabang_penempatan_backup;    
                    $data['kd_jabatan_backup'] = $kd_jabatan_backup;
                    }  

                    $data['add_by'] = $add_by;
                    $data['total_amount'] = $totamount;
                    $data['add_tgl'] = hgenerator::switch_tanggal($this->input->post('add_tgl'));//date('Y-m-d');
   
   
                     $is_limit = $this->input->post('is_limit');
                    if($is_limit == '1') {
                    $total_pinbuk = $this->input->post('total_pinbuk');
                    if ((!empty($total_pinbuk)) && (substr_count($total_pinbuk, '.') > 0))
                        $total_pinbuk = hgenerator::switch_number($this->input->post('total_pinbuk'));
                    if ((!empty($total_pinbuk)) && ($total_pinbuk == '0,00'))
                        $total_pinbuk = 0;  
                    }else{
                        $total_pinbuk = 0;  
                    }
                    
                    $data['is_limit'] = $is_limit;
                    $data['total_pinbuk'] = $total_pinbuk;         
                    $data['jns_spj'] = '1';
 
                    if ($id == '') {
                        if ($this->spj_perjalanan_dinas_model->create($data, $data_tarif_spj)) {
                            $this->access_right->activity_logs('add', 'Perjalanan Dinas (SPJ)');
                            $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table_lembur');
                        }
                    } else {
                        $this->spj_perjalanan_dinas_model->delete($id);
                        if ($this->spj_perjalanan_dinas_model->revisi($data, $id, $data_tarif_spj)) {
                            $this->access_right->activity_logs('add', 'Perjalanan Dinas (SPJ)');
                            $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table_lembur');
                        }
                    }
                }
            } else {
                $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
            }
            echo json_encode($message);

    }



    public function prosesx() {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $this->load->model("referensi_hari_model");
            $this->form_validation->set_rules('nama', 'NPP & Nama', 'trim|required|matches[temp_nama]');
            $this->form_validation->set_rules('tanggal_lembur', 'Lembar Kerja', 'required');
            $this->form_validation->set_rules('jam_mulai', 'Jam Mulai', 'required');
            $this->form_validation->set_rules('jam_selesai', 'Jam Selesai', 'required|callback_cek_jam');


            $tgl_lembur = $this->input->post('tanggal_lembur');


            if ($this->form_validation->run()) {
 
                    $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                    $id = $this->input->post('id');
                    $add_by = $this->nik_session;


                    $data = array(
                        'nik' => $this->input->post('nik')
                    );


                    
                    $mulai_kerja=$this->input->post('jam_mulai');
                            
                    $selesai_kerja=$this->input->post('jam_selesai');
                    
                    $alasan_lembur= $this->input->post('lembur_alasan');
                    $kategori_lembur = ''; // HL : Hari Libur, HK : Hari Kerja, CB: Cuti Bersama
                    $kategori_lembur = $this->referensi_hari_model->check_day(date('Y-m-d', strtotime($tgl_lembur)));
                       
                        



                        $lama_lembur = hgenerator::datetime_diff('h', date('Y-m-d') . ' ' . $selesai_kerja, date('Y-m-d') . ' ' . $mulai_kerja);

                        $nik=$this->input->post('nik');
            
            
                        $query = $this->db->query("select a.nik,d.umk as gapok from hr_pegawai a left join hr_pegawai_detail b on a.nik=b.nik
                            left join hr_kota d on d.kd_kota=a.kd_wil_umk 
                            left join hr_ref_jabatan e on e.kd_jabatan=a.kd_jabatan
                             where a.nik='$nik'");
                        foreach ($query->result() as $value) {
                        $gapok = $value->gapok;
                        }
                        
                        $perjam=$gapok/173;
                        //Hitungan Lembur Hari Kerja
                         
                        if($kategori_lembur=='K'){

                        $param = $this->db->query("select * from hr_ref_lembur 
                                                        where kategori_lembur='K' and jam_min >='1' and jam_max <='1'");  
                        foreach ($param->result() as $value) {
                        $pengali1 = $value->pengali;
                        }
                        

                        $param = $this->db->query("select * from hr_ref_lembur 
                                                        where kategori_lembur='K' and jam_min >='2' and jam_max <='3'");  
                        foreach ($param->result() as $value) {
                        $pengali2 = $value->pengali;
                        }


                        if($lama_lembur<'1'){
                        $jam_ke1 = 0;
                        $jam_ke2 = 0;
                        $jam_ke3 = 0;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0; 
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur=='1'){
                        $jam_ke1 = 1/173*$gapok*$pengali;
                        $jam_ke2 = 0;
                        $jam_ke3 = 0;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0; 
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur=='2'){

                        $jam_ke1 = 1/173*$gapok*$pengali1;
                        $jam_ke2 = 1/173*$gapok*$pengali2;
                        $jam_ke3 = 0;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0;                            
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur>='3'){
                        $jam_ke1 = 1/173*$gapok*$pengali1;
                        $jam_ke2 = 1/173*$gapok*$pengali2;
                        $jam_ke3 = 1/173*$gapok*$pengali2;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0;
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }


                        }else if($kategori_lembur=='L'){

                        $param = $this->db->query("select * from hr_ref_lembur 
                                                        where kategori_lembur='K' and jam_min >='1' and jam_max <='1'");  
                        foreach ($param->result() as $value) {
                        $pengali1 = $value->pengali;
                        }
                        

                        $param = $this->db->query("select * from hr_ref_lembur 
                                                        where kategori_lembur='K' and jam_min >='2' and jam_max <='5'");  
                        foreach ($param->result() as $value) {
                        $pengali2 = $value->pengali;
                        }
                        
                        if($lama_lembur<'1'){
                        $jam_ke1 = 0;
                        $jam_ke2 = 0;
                        $jam_ke3 = 0;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0; 
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur=='1'){
                        $jam_ke1 = 1/173*$gapok*$pengali1;
                        $jam_ke2 = 0;
                        $jam_ke3 = 0;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0;
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur=='2'){
                        $jam_ke1 = 1/173*$gapok*$pengali1;
                        $jam_ke2 = 1/173*$gapok*$pengali2;
                        $jam_ke3 = 0;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0;                            
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur=='3'){
                        $jam_ke1 = 1/173*$gapok*$pengali1;
                        $jam_ke2 = 1/173*$gapok*$pengali2;
                        $jam_ke3 = 1/173*$gapok*$pengali2;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0;
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur=='4'){
                        $jam_ke1 = 1/173*$gapok*$pengali1;
                        $jam_ke2 = 1/173*$gapok*$pengali2;
                        $jam_ke3 = 1/173*$gapok*$pengali2;                            
                        $jam_ke4 = 1/173*$gapok*$pengali2;
                        $jam_ke5 = 0;
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur>='5'){
                        $jam_ke1 = 1/173*$gapok*$pengali1;
                        $jam_ke2 = 1/173*$gapok*$pengali2;
                        $jam_ke3 = 1/173*$gapok*$pengali2;                            
                        $jam_ke4 = 1/173*$gapok*$pengali2;
                        $jam_ke5 = 1/173*$gapok*$pengali2;
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }

                        }else if($kategori_lembur=='LN' or $kategori_lembur=='CB' ){

                        $param = $this->db->query("select * from hr_ref_lembur 
                                                        where kategori_lembur='K' and jam_min >='1' and jam_max <='4'");  
                        foreach ($param->result() as $value) {
                        $pengali1 = $value->pengali;
                        }
                        

                        $param = $this->db->query("select * from hr_ref_lembur 
                                                        where kategori_lembur='K' and jam_min >='5' and jam_max <='5'");  
                        foreach ($param->result() as $value) {
                        $pengali2 = $value->pengali;
                        }

                        if($lama_lembur<'1'){
                        $jam_ke1 = 0;
                        $jam_ke2 = 0;
                        $jam_ke3 = 0;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0; 
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur=='1'){
                        $jam_ke1 = 1/173*$gapok*$pengali1;
                        $jam_ke2 = 0;
                        $jam_ke3 = 0;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0; 
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur=='2'){
                        $jam_ke1 = 1/173*$gapok*$pengali1;
                        $jam_ke2 = 1/173*$gapok*$pengali1;
                        $jam_ke3 = 0;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0;                            
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;                          
                        }else if($lama_lembur=='3'){
                        $jam_ke1 = 1/173*$gapok*$pengali1;
                        $jam_ke2 = 1/173*$gapok*$pengali1;
                        $jam_ke3 = 1/173*$gapok*$pengali1;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0;
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur=='4'){
                        $jam_ke1 = 1/173*$gapok*$pengali1;
                        $jam_ke2 = 1/173*$gapok*$pengali1;
                        $jam_ke3 = 1/173*$gapok*$pengali1;                            
                        $jam_ke4 = 1/173*$gapok*$pengali1;
                        $jam_ke5 = 0;
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur>='5'){
                        $jam_ke1 = 1/173*$gapok*$pengali1;
                        $jam_ke2 = 1/173*$gapok*$pengali1;
                        $jam_ke3 = 1/173*$gapok*$pengali1;                            
                        $jam_ke4 = 1/173*$gapok*$pengali1;
                        $jam_ke5 = 1/173*$gapok*$pengali2;
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }

                        }
           


                            $data_lembar_kerja = array(
                                'tanggal_lkl' => hgenerator::switch_tanggal($tgl_lembur),
                                'waktu_mulai' => $mulai_kerja,
                                'waktu_selesai' => $selesai_kerja,
                                'lembur_alasan' => $alasan_lembur,
                                'total_jam' => $lama_lembur,
                                'perjam' => $perjam,
                                'jam_ke1' => $jam_ke1,
                                'jam_ke2' => $jam_ke2,
                                'jam_ke3' => $jam_ke3,
                                'jam_ke4' => $jam_ke4,
                                'jam_ke5' => $jam_ke5,
                                'kategori_lembur' => $kategori_lembur,
                                'gapok' => $gapok,
                                'amount' => $amount
                            );


                
                        
                    

                    
                    $data['add_by'] = $add_by;
                    $data['add_tgl'] = date('Y-m-d');
                    
                    //print_debug($data_lembar_kerja);

                    /*
                     * If : $id == '', lakukan proses create data
                     * Else : lakukan proses update
                     */
                    if ($id == '') {
                        if ($this->spj_perjalanan_dinas_model->create($data, $data_lembar_kerja)) {
                            $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table_lembur');
                        }
                    } else {
                        $this->spj_perjalanan_dinas_model->delete($id);
                        if ($this->spj_perjalanan_dinas_model->revisi($data, $id, $data_lembar_kerja)) {
                            $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table_lembur');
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




    public function proses_gagal() {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $this->load->model("referensi_hari_model");
            $this->form_validation->set_rules('nama', 'NPP & Nama', 'trim|required|matches[temp_nama]');
            $this->form_validation->set_rules('tanggal_lk', 'Lembar Kerja', 'callback_cek_lembar_kerja');
            $this->form_validation->set_rules('jam_selesai', 'Jam Selesai', 'required|callback_cek_jam');


            $waktu_mulai = $this->input->post('tanggal_lk');


            if ($this->form_validation->run()) {
 
                    $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                    $id = $this->input->post('id');
                    $add_by = $this->nik_session;
                   

            
            
            //print_debug($kategori_lembur);


                    $data = array(
                        'nik' => $this->input->post('nik')
                    );

                    // Data lembar kerja
                    $tanggal_lk = $this->input->post('tanggal_lk');
                    foreach ($tanggal_lk as $key => $value) {
                	$tgl_lembur=$tanggal_lk[$key];
                    }

                    $jam_mulai= $this->input->post('jam_mulai');
                    foreach ($jam_mulai as $key => $value) {
                	$mulai_lk=$jam_mulai[$key];
                    }
                    
                    $jam_selesai= $this->input->post('jam_selesai');
                    foreach ($jam_selesai as $key => $value) {
                	$selesai_lk=$jam_selesai[$key];
                    }
                    
                    
                    $alasan_lk = $this->input->post('alasan_lk');
                    $data_lembar_kerja = array();

                        $kategori_lembur = ''; // HL : Hari Libur, HK : Hari Kerja, CB: Cuti Bersama
                        $kategori_lembur = $this->referensi_hari_model->check_day(date('Y-m-d', strtotime($tgl_lembur)));
                       
                        
                    if (is_array($tanggal_lk)) {
                        
                        foreach ($tanggal_lk as $a => $b) {


                        $lama_lembur = hgenerator::datetime_diff('h', date('Y-m-d') . ' ' . $selesai_lk, date('Y-m-d') . ' ' . $mulai_lk);
                       // print_debug($lama_lembur);
                        $nik=$this->input->post('nik');
            
            
                        $query = $this->db->query("select a.nik,d.umk as gapok from hr_pegawai a left join hr_pegawai_detail b on a.nik=b.nik
                            left join hr_kota d on d.kd_kota=a.kd_wil_umk 
                            left join hr_ref_jabatan e on e.kd_jabatan=a.kd_jabatan
                             where a.nik='$nik'");
                        foreach ($query->result() as $value) {
                        $gapok = $value->gapok;
                        }
                        
                        $perjam=$gapok/173;
                        //Hitungan Lembur Hari Kerja
                         
                        if($kategori_lembur=='K'){
                        

                        if($lama_lembur<'1'){
                        $jam_ke1 = 0;
                        $jam_ke2 = 0;
                        $jam_ke3 = 0;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0; 
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur=='1'){
                        $jam_ke1 = 1/173*$gapok*1.5;
                        $jam_ke2 = 0;
                        $jam_ke3 = 0;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0; 
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur=='2'){
                        $jam_ke1 = 1/173*$gapok*1.5;
                        $jam_ke2 = 1/173*$gapok*2;
                        $jam_ke3 = 0;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0;                            
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur>='3'){
                        $jam_ke1 = 1/173*$gapok*1.5;
                        $jam_ke2 = 1/173*$gapok*2;
                        $jam_ke3 = 1/173*$gapok*2;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0;
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }


                        }else if($kategori_lembur=='L'){

                        
                        if($lama_lembur<'1'){
                        $jam_ke1 = 0;
                        $jam_ke2 = 0;
                        $jam_ke3 = 0;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0; 
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur=='1'){
                        $jam_ke1 = 1/173*$gapok*1.5;
                        $jam_ke2 = 0;
                        $jam_ke3 = 0;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0;
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur=='2'){
                        $jam_ke1 = 1/173*$gapok*1.5;
                        $jam_ke2 = 1/173*$gapok*2;
                        $jam_ke3 = 0;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0;                            
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur=='3'){
                        $jam_ke1 = 1/173*$gapok*1.5;
                        $jam_ke2 = 1/173*$gapok*2;
                        $jam_ke3 = 1/173*$gapok*2;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0;
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur=='4'){
                        $jam_ke1 = 1/173*$gapok*1.5;
                        $jam_ke2 = 1/173*$gapok*2;
                        $jam_ke3 = 1/173*$gapok*2;                            
                        $jam_ke4 = 1/173*$gapok*2;
                        $jam_ke5 = 0;
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur>='5'){
                        $jam_ke1 = 1/173*$gapok*1.5;
                        $jam_ke2 = 1/173*$gapok*2;
                        $jam_ke3 = 1/173*$gapok*2;                            
                        $jam_ke4 = 1/173*$gapok*2;
                        $jam_ke5 = 1/173*$gapok*2;
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }

                        }else if($kategori_lembur=='LN' or $kategori_lembur=='CB' ){

                        if($lama_lembur<'1'){
                        $jam_ke1 = 0;
                        $jam_ke2 = 0;
                        $jam_ke3 = 0;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0; 
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur=='1'){
                        $jam_ke1 = 1/173*$gapok*2*4;
                        $jam_ke2 = 0;
                        $jam_ke3 = 0;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0; 
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur=='2'){
                        $jam_ke1 = 1/173*$gapok*2*4;
                        $jam_ke2 = 1/173*$gapok*2*4;
                        $jam_ke3 = 0;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0;                            
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;                          
                        }else if($lama_lembur=='3'){
                        $jam_ke1 = 1/173*$gapok*2*4;
                        $jam_ke2 = 1/173*$gapok*2*4;
                        $jam_ke3 = 1/173*$gapok*2*4;
                        $jam_ke4 = 0;
                        $jam_ke5 = 0;
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur=='4'){
                        $jam_ke1 = 1/173*$gapok*2*4;
                        $jam_ke2 = 1/173*$gapok*2*4;
                        $jam_ke3 = 1/173*$gapok*2*4;                            
                        $jam_ke4 = 1/173*$gapok*2*4;
                        $jam_ke5 = 0;
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }else if($lama_lembur>='5'){
                        $jam_ke1 = 1/173*$gapok*2*4;
                        $jam_ke2 = 1/173*$gapok*2*4;
                        $jam_ke3 = 1/173*$gapok*2*4;                            
                        $jam_ke4 = 1/173*$gapok*2*4;
                        $jam_ke5 = 1/173*$gapok*2*1;
                        $amount = $jam_ke1+$jam_ke2+$jam_ke3+$jam_ke4+$jam_ke5;  
                        }

                        }


                            $mulai_kerja=$this->input->post('jam_mulai');
                            
                            $selesai_kerja=$this->input->post('jam_selesai');
                            $data_lembar_kerja[] = array(
                                'tanggal_lkl' => hgenerator::switch_tanggal($b),
                                'waktu_mulai' => $mulai_kerja[$a],
                                'waktu_selesai' => $selesai_kerja[$a],
                                'lembur_alasan' => $alasan_lk[$a],
                                'total_jam' => $lama_lembur,
                                'perjam' => $perjam,
                                'jam_ke1' => $jam_ke1,
                                'jam_ke2' => $jam_ke2,
                                'jam_ke3' => $jam_ke3,
                                'jam_ke4' => $jam_ke4,
                                'jam_ke5' => $jam_ke5,
                                'kategori_lembur' => $kategori_lembur,
                                'gapok' => $gapok,
                                'amount' => $amount
                            );




                        }

                    }

                    
                    $data['add_by'] = $add_by;
                    $data['add_tgl'] = date('Y-m-d');
                    
                    //print_debug($data_lembar_kerja);

                    /*
                     * If : $id == '', lakukan proses create data
                     * Else : lakukan proses update
                     */
                    if ($id == '') {
                        if ($this->spj_perjalanan_dinas_model->create($data, $data_lembar_kerja)) {
                            $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table_lembur');
                        }
                    } else {
                        $db = $this->spj_perjalanan_dinas_model->get_by_id($id)->row();
                        $data['ref_id'] = $id;

                        if ($this->spj_perjalanan_dinas_model->revisi($data, $id, $data_lembar_kerja)) {
                            $this->load->model('absensi_model');
                            $this->absensi_model->update_by_date_nik(array('uang_lembur' => 0), $db->nik, $db->lembur_mulai, $db->lembur_selesai);
                            $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table_lembur');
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

    public function cek_lembar_kerja() {
        $tanggal_lk = $this->input->post('tanggal_lembur');
        //$alasan_lk = $this->input->post('alasan_lk');
        $jam_mulai = $this->input->post('jam_mulai');
        $jam_selesai = $this->input->post('jam_selesai');

        $status = true;
        $msg = '%s tidak lengkap.';

        // Cek lembar kerja
        if (is_array($tanggal_lk)) {
            foreach ($tanggal_lk as $a => $b) {
                if ($b == '') {
                    $status = false;
                    break;
                }
            }

//            if ($status) {
//                foreach ($tanggal_lk as $b) {
//                    if (strtotime(hgenerator::switch_tanggal($b)) > strtotime(hgenerator::switch_tanggal($tanggal_selesai)) || strtotime(hgenerator::switch_tanggal($b)) < strtotime(hgenerator::switch_tanggal($tanggal_mulai))) {
//
//                        $status = false;
//                        $msg = '%s terdapat kesalahan pengaturan tanggal.';
//                        break;
//                    }
//                }
//            }
        } else {
            $status = false;
        }

        if ($status) {
            return TRUE;
        } else {
            $this->form_validation->set_message('cek_lembar_kerja', $msg);
            return FALSE;
        }
    }

    public function proses_approve() {
        if ($this->access_right->otoritas('approve', true)) {
            $this->form_validation->set_rules('st_appr', 'Status', 'required');

            if ($this->form_validation->run()) {
                $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                $id = $this->input->post('id');
                $temp_appr = $this->input->post('st_appr');
                $catatan = $this->input->post('catatan');
                $tracking = $this->input->post('tracking');

                if ($temp_appr == 'B') {
                    $this->form_validation->set_rules('tracking', 'Target Pengembalian', 'required');
                }

                if ($this->form_validation->run()) {
                    $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                    $st_apr = 'F';
                    $this->load->model('jabatan_unit_kerja_model');

                    $data_direksi = $this->jabatan_unit_kerja_model->get_direksi();
                    $data_approvel = $this->jabatan_unit_kerja_model->get_by_id($this->id_mapping_role);
                    $next_apr = null;
                    $next_step = null;
                    $return_apr = null;

                    if ($data_approvel->num_rows() > 0) {
                        $next_apr = $data_approvel->row()->parent;
                        if (empty($next_apr) || in_array($next_apr, $data_direksi)) {
                            if ($temp_appr != 'B') {
                                $st_apr = $temp_appr;
                                $next_apr = NULL;
                            } else {
                                $st_apr = $temp_appr;
                                // cek data approvel untuk return permohonana
                                $histrory_approvel = $this->spj_perjalanan_dinas_model->get_history_apr_by_id($tracking);
                                if ($histrory_approvel->num_rows() > 0) {
                                    $histrory_approvel_data = $histrory_approvel->row();
                                    $next_step = $histrory_approvel_data->step;
                                    $return_apr = $histrory_approvel_data->nik;
                                    $next_apr = $histrory_approvel_data->id_mapping_role;
                                }
                            }
                        } else {
                            if ($temp_appr == 'R') {
                                $st_apr = 'R';
                            } else if ($temp_appr == 'B') {
                                $st_apr = $temp_appr;
                                // cek data approvel untuk return permohonana
                                $histrory_approvel = $this->spj_perjalanan_dinas_model->get_history_apr_by_id($tracking);
                                if ($histrory_approvel->num_rows() > 0) {
                                    $histrory_approvel_data = $histrory_approvel->row();
                                    $next_step = $histrory_approvel_data->step;
                                    $return_apr = $histrory_approvel_data->nik;
                                    $next_apr = $histrory_approvel_data->id_mapping_role;
                                }
                            }
                        }
                    } else {
                        $st_apr = 'T';
                    }

                    // get data izin 
                    $data_lembur = $this->spj_perjalanan_dinas_model->get_by_id($id);
                    if ($data_lembur->num_rows()) {
                        $lembur = $data_lembur->row();

                        $current_step = $lembur->next_step;

                        if (empty($next_step)) {
                            $next_step = !empty($next_apr) ? $current_step + 1 : null;
                        }

                        // Cek step
                        $this->load->model('parameter_model');
                        $parameter = $this->parameter_model->get();

                        // jika kelompok jabatan direksi di strop
                        if (!empty($next_apr)) {
                            // cek kelompok jabatan
                            $data_jabatan = $this->jabatan_unit_kerja_model->get_by_id($next_apr);
                            if ($data_jabatan->num_rows() > 0) {
                                $map_jabatan = $data_jabatan->row();
                                $this->load->model('referensi_jabatan_model');
                                //echo 'kd jabatan : ' . $map_jabatan->kd_jabatan .' <br>';
                                $ref_jabatan = $this->referensi_jabatan_model->get_by_id($map_jabatan->kd_jabatan);
                                if ($ref_jabatan->num_rows() > 0) {
                                    $kelompok_jabatan = $ref_jabatan->row()->kd_kelompok_jabatan;
                                    //echo 'kelompok jabatan : ' . $kelompok_jabatan;
                                    if ($parameter->kelompok_jabatan_direksi == $kelompok_jabatan) {
                                        $next_step = null;
                                        $next_apr = null;
                                        $st_apr = 'T';
                                    }
                                }
                            }
                        }

                        $data = array(
                            'st_apr' => $st_apr,
                            'current_step' => $current_step,
                            'next_apr' => $next_apr,
                            'next_step' => $next_step,
                            'unit_sdm' => null,
                            'status_step_current' => !empty($next_step) ? 1 : null
                        );

                        $data_approvel = array(
                            'temp_appr' => $temp_appr,
                            'catatan' => $catatan
                        );

                        if ($this->spj_perjalanan_dinas_model->save_approve($data, $id, $data_approvel)) {
                            $message = array(true, 'Proses Berhasil', 'Proses approve berhasil.', '#content_table_lembur_approve');

                            $db = $this->spj_perjalanan_dinas_model->get_by_id($id)->row();
                            $keterangan = 'Pengajuan lembur <b>' . $db->nama . '</b> tanggal ';
                            $keterangan .= date('d-m-Y H:i:s', strtotime($db->lembur_mulai)) . ' s/d ' . date('d-m-Y H:i:s', strtotime($db->lembur_selesai));
                            $keterangan .= ' ' . hgenerator::statu_approve($temp_appr);

                            // Loping history
                            $data_history = $this->spj_perjalanan_dinas_model->get_data_history_apr(array('a.spj_id' => $id, 'a.nik <>' => $this->nik_session));
                            foreach ($data_history->result() as $value_history) {
                                $data_notif = array(
                                    'nik' => $value_history->nik,
                                    'keterangan' => $keterangan,
                                    'eksekutor' => $this->nik_session
                                );
                                $this->hr_notif_model->create($data_notif);
                            }
                        }
                    }
                } else {
                    $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
                }
            } else {
                $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
            }
            echo json_encode($message);
        }
    }

    public function tracking_button($value, $index) {
        $tracking = '';
        if ($index != 1)
            $tracking .= '<a href="#" class="more" style="padding: 0px 5px;"><i class="icon-arrow-right"></i></a>';

        $color = hgenerator::$color_approve[$value['status']];

        $now = time();
        $key = !empty($value['id']) ? $value['id'] : $now;

        //$tracking .= '<a href="#modal_start2_103" role="button" data-toggle="modal" class="' . $color . ' btn"><span class="pull-left step">' . $value['step'] . '</span><span class="pull-left" style="padding:0px 10px 0 5px;">' . $value['nama_jabatan'] . '<br>' . $value['nama_unit_kerja'] . '<br>' . $value['nama_cabang'] . '</span></a>';
        $tracking .= '<a href="#modal_start2_' . $key . '" role="button" data-toggle="modal" class="' . $color . ' btn"><span class="pull-left tracking-button">' . $value['nama_jabatan'] . '<br>' . $value['nama_unit_kerja'] . '<br>' . $value['nama_cabang'] . '</span></a>';

        $val_status = $index != 1 ? $value['status'] : '';

        switch ($val_status) {
            case 'T' :
                $st = 'Disetujui';
                break;
            case 'R' :
                $st = 'Ditolak';
                break;
            case 'C' :
                $st = 'Dibatalkan';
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

    public function delete($id) {
        if ($this->access_right->otoritas('delete', true)) {
            $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
            if ($this->spj_perjalanan_dinas_model->delete($id)) {
                $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table_lembur');
            }
            echo json_encode($message);
        }
    }

    public function cancel($id) {
        if ($this->access_right->otoritas('edit', true)) {
            $message = array(false, 'Proses gagal', 'Proses pembatalan data lembur gagal.', '');
            if ($this->spj_perjalanan_dinas_model->update(array('st_apr' => 'C'), $id)) {

                $this->load->model('absensi_model');
                $db = $this->spj_perjalanan_dinas_model->get_by_id($id)->row();
                $this->absensi_model->update_by_date_nik(array('uang_lembur' => 0), $db->nik, $db->lembur_mulai, $db->lembur_selesai);

                $message = array(true, 'Proses Berhasil', 'Proses pembatalan data lembur berhasil.', '#content_table_lembur');
            }
            echo json_encode($message);
        }
    }

    public function pdf() {
        if ($this->access_right->otoritas('print', true)) {
            $this->load->library("custom_table");
            $this->load->helper('hpdf');

            $pdf = new hpdf('A4-L');

            $pdf->format_judul(false);
            $pdf->judul('REKAPITULASI PERHITUNGAN REIMBURSHMENT OVERTIME');

            $table = new stdClass();

            $pdf->kode_laporan('lembur');


            //$header[0] = array("NPP", 1, 1, "Nama", 1, 1, "Jabatan", 1, 1, "Area", 1, 1, "Unit Kerja", 1, 1, "Tanggal", 1, 1, "Keterangan", 1, 1, "Status", 1, 1);
        $header[0] = array(
            "No", 1, 2,
            "Tanggal", 2, 1,
            "Jam Lembur", 2, 1,
            "Total Jam", 1, 2,
            "Hari", 1, 2,
            "Hari", 2, 1,
            "Nomor Induk", 1, 2,
            "Nama", 1, 2,
            "Jabatan", 1, 2,
            "In Charge", 1, 1,
            "Amount", 1, 1,
            "Penempatan", 1, 2
        );
        $header[1] = array(
            "Berangkat", 1, 1,
            "Pulang", 1, 1,
            "Mulai", 1, 1,
            "Selesai", 1, 1,
            "Lama", 1, 1,
            "K/L", 1, 1,
            "Per Jam(Rp)", 1, 1,
            "(Rp)", 1, 1
        );


            $table->header = $header;
            $table->align = array('nik' => 'center','hari' => 'center','kategori_lembur' => 'center', 'tanggal' => 'center', 'waktu_mulai' => 'center', 'waktu_selesai' => 'center', 'total_jam' => 'center', 'gapok' => 'right', 'perjam' => 'right', 'jam_ke1' => 'right', 'jam_ke2' => 'right', 'amount' => 'right');
            $table->style = "table";
            $table->numbering = false;
            $table->kolom = 6;

            $table->model = 'spj_perjalanan_dinas_model->data_table_report';
            $data = $this->custom_table->generate($table);

            $pdf->html($data['table']);
            $pdf->cetak();
        }
    }

    public function pdf_spkl() {
        if ($this->access_right->otoritas('print', true)) {
            $this->load->helper('hpdf');

            $pdf = new hpdf('A4');

            $id = $this->input->post('id');
            $data_lembur = $this->spj_perjalanan_dinas_model->get_by_id($id);

            if ($data_lembur->num_rows() > 0) {
                $lembur = $data_lembur->row();

                $persetujuan_lembur = $this->spj_perjalanan_dinas_model->get_data_history_apr(array('a.spj_id' => $lembur->spj_id));
                $pejabat = array();
                foreach ($persetujuan_lembur->result() as $value) {
                    $pejabat[$value->step] = $value;
                }

                $this->load->model('parameter_model');
                $parameter = $this->parameter_model->get();

                $pdf->judul($lembur->nama_cabang . '<br>SURAT PERINTAH KERJA LEMBUR');

                $isi_surat = '<br><br><br>';
                $isi_surat .= '<div class="font1">Berdasarkan ' . $lembur->keterangan . ', maka diperintahkan kepada :</div>';
                $isi_surat .= '<table class="font1">';
                $isi_surat .= '     <tr>';
                $isi_surat .= '         <td style="width:100px;">Nama</td>';
                $isi_surat .= '         <td>: ' . $lembur->nama . '</td>';
                $isi_surat .= '     </tr>';
                $isi_surat .= '     <tr>';
                $isi_surat .= '         <td>Jabatan</td>';
                $isi_surat .= '         <td>: ' . $lembur->nama_jabatan . '</td>';
                $isi_surat .= '     </tr>';
                $isi_surat .= '</table>';
                $isi_surat .= '<div class="font1">Untuk melaksanakan kerja lembur pada :</div>';
                $isi_surat .= '<table class="font1">';
                $isi_surat .= '     <tr>';
                $isi_surat .= '         <td style="width:100px;">Tanggal</td>';

                $tgl_lembur = hgenerator::switch_tanggal($lembur->lembur_mulai, 1) . ' s.d. ' . hgenerator::switch_tanggal($lembur->lembur_selesai, 1);
                if ($lembur->lembur_mulai == $lembur->lembur_selesai) {
                    $tgl_lembur = hgenerator::switch_tanggal($lembur->lembur_mulai, 1);
                }

                $isi_surat .= '         <td>: ' . $tgl_lembur . '</td>';
                $isi_surat .= '     </tr>';
                $isi_surat .= '     <tr>';
                $isi_surat .= '         <td>Lama Lembur</td>';

                $lama_lembur = hgenerator::datetime_diff('h', date('Y-m-d') . ' ' . $lembur->jam_selesai, date('Y-m-d') . ' ' . $lembur->jam_mulai);

                $isi_surat .= '         <td>: ' . $lama_lembur . ' Jam (pukul ' . $lembur->jam_mulai . ' - pukul ' . $lembur->jam_selesai . ')</td>';
                $isi_surat .= '     </tr>';
                $isi_surat .= '     <tr>';
                $isi_surat .= '         <td>Pekerjaan</td>';
                $isi_surat .= '         <td>: ' . $lembur->pekerjaan . '</td>';
                $isi_surat .= '     </tr>';
                $isi_surat .= '</table>';

                $isi_surat .= '<br><div class="font1">Demikian Surat Perintah Kerja Lembur ini dibuat, untuk dipergunakan sebagaimana mestinya.</div>';
                $isi_surat .= '<div class="box-ttd bold">' . $parameter->client_address . ', ' . hgenerator::switch_tanggal(date('Y-m-d'), 1) . '</div>';
                $isi_surat .= '<br><br>';
                $isi_surat .= '<table class="font1 bold" style="width:100%;">';
                $isi_surat .= ' <tr>';
                $isi_surat .= '     <td align="center">Yang Memberi Perintah</td>';
                $isi_surat .= '     <td align="center">Yang Melaksanakan  Lembur</td>';
                $isi_surat .= ' </tr>';

                $isi_surat .= ' <tr>';
                $isi_surat .= '     <td align="center">' . (!empty($pejabat[2]->nama_jabatan) ? $pejabat[2]->nama_jabatan : '') . '</td>';
                $isi_surat .= '     <td align="center">&nbsp;</td>';
                $isi_surat .= ' </tr>';
                $isi_surat .= ' <tr>';
                $isi_surat .= '     <td style="height:60px;">&nbsp;</td>';
                $isi_surat .= '     <td>&nbsp;</td>';
                $isi_surat .= ' </tr>';
                $isi_surat .= ' <tr>';
                $isi_surat .= '     <td align="center"><u>' . (!empty($pejabat[2]->nama) ? $pejabat[2]->nama : '') . '</u></td>';
                $isi_surat .= '     <td align="center"><u>' . $lembur->nama . '</u></td>';
                $isi_surat .= ' </tr>';
                $isi_surat .= '</table>';

                $isi_surat .= '<br><br>';
                $isi_surat .= '<div class="font1 bold">KEPUTUSAN ' . (!empty($pejabat[3]->nama_jabatan) ? strtoupper($pejabat[3]->nama_jabatan) : '') . '</div>';
                $isi_surat .= '<div class="font1">' . hgenerator::statu_approve($lembur->st_apr) . ' :</div>';
                $isi_surat .= '<div class="font1">' . (!empty($pejabat[3]->keterangan) ? strtoupper($pejabat[3]->keterangan) : '') . '</div>';
                $isi_surat .= '<br><br>';
                $isi_surat .= '<div class="box-ttd bold">' . $parameter->client_address . ', ' . hgenerator::switch_tanggal(date('Y-m-d'), 1) . '<br>' . $parameter->client_name . '</div>';
                $isi_surat .= '<br><br>';
                $isi_surat .= '<table class="font1 bold" style="width:100%;">';
                $isi_surat .= ' <tr>';
                $isi_surat .= '     <td align="center">' . (!empty($pejabat[3]->nama_jabatan) ? strtoupper($pejabat[3]->nama_jabatan) : '') . '</td>';
                $isi_surat .= ' </tr>';
                $isi_surat .= ' <tr>';
                $isi_surat .= '     <td style="height:60px;">&nbsp;</td>';
                $isi_surat .= ' </tr>';
                $isi_surat .= ' <tr>';
                $isi_surat .= '     <td align="center"><u>' . (!empty($pejabat[3]->nama) ? $pejabat[3]->nama : '') . '</u></td>';
                $isi_surat .= ' </tr>';
                $isi_surat .= '</table>';

                $pdf->status_kota(false);
                $pdf->status_footer(false);
                $pdf->html($isi_surat);
                $pdf->cetak('HCIS_SURAT_PERINTAH_KERJA_LEMBUR_' . date('Ymdhis'));
            }
        }
    }

    public function pdf_lkl() {
        if ($this->access_right->otoritas('print', true)) {
            $this->load->helper('hpdf');

            $pdf = new hpdf('A4-L');

            $id = $this->input->post('id');
            $data_lembur = $this->spj_perjalanan_dinas_model->get_by_id($id);

            if ($data_lembur->num_rows() > 0) {
                $lembur = $data_lembur->row();

                $persetujuan_lembur = $this->spj_perjalanan_dinas_model->get_data_history_apr(array('a.spj_id' => $lembur->spj_id));
                $pejabat = array();
                foreach ($persetujuan_lembur->result() as $value) {
                    $pejabat[$value->step] = $value;
                }


                $this->load->model('parameter_model');
                $parameter = $this->parameter_model->get();

                $pdf->judul($lembur->nama_cabang . '<br>LEMBAR KERJA LEMBUR');

                $isi_surat = '<br><br><br>';
                $isi_surat .= '<table class="font1">';
                $isi_surat .= '     <tr>';
                $isi_surat .= '         <td style="width:100px;">Nama</td>';
                $isi_surat .= '         <td>: ' . $lembur->nama . '</td>';
                $isi_surat .= '     </tr>';
                $isi_surat .= '     <tr>';
                $isi_surat .= '         <td>Jabatan</td>';
                $isi_surat .= '         <td>: ' . $lembur->nama_jabatan . '</td>';
                $isi_surat .= '     </tr>';
                $isi_surat .= '     <tr>';
                $isi_surat .= '         <td>Unit Kerja</td>';
                $isi_surat .= '         <td>: ' . $lembur->nama_unit_kerja . '</td>';
                $isi_surat .= '     </tr>';
                $isi_surat .= '</table>';

                $this->load->library("custom_table");

                $table = new stdClass();
                $header[0] = array(
                    "Hari", 1, 2,
                    "Tanggal", 1, 2,
                    "Target Kerja Lembur", 1, 2,
                    "Total Waktu Yang Diperlukan", 2, 1,
                    "Pencapaian Target Kerja Lembur", 1, 2
                );
                $header[1] = array(
                    "Mulai", 1, 1,
                    "Selesai", 1, 1
                );
                $table->kolom = 8;
                $table->header = $header;
                $table->align = array('hari' => 'center', 'tanggal_lkl' => 'center', 'waktu_mulai' => 'center', 'waktu_selesai' => 'center');
                $table->style = "table font1";
                $table->numbering = true;
                $table->id = 'daftar_lembur_lembar_kerja' . $this->input->post('id');

                $table->model = $this->class_name . '_model->data_table_lembar_kerja';
                $data = $this->custom_table->generate($table);

                $isi_surat .= '<br>';
                $isi_surat .= $data['table'];

                $isi_surat .= '<br><br>';
                $isi_surat .= '<table class="font1 bold" style="width:100%;">';
                $isi_surat .= ' <tr>';
                $isi_surat .= '     <td>Diajukan oleh,</td>';
                $isi_surat .= '     <td>Disetujui oleh,</td>';
                $isi_surat .= '     <td>Diketahui oleh,</td>';
                $isi_surat .= ' </tr>';
                $isi_surat .= ' <tr>';
                $isi_surat .= '     <td style="height:60px;">&nbsp;</td>';
                $isi_surat .= '     <td>&nbsp;</td>';
                $isi_surat .= '     <td>&nbsp;</td>';
                $isi_surat .= ' </tr>';
                $isi_surat .= ' <tr>';
                $isi_surat .= '     <td><u>' . $lembur->nama . '</u></td>';
                $isi_surat .= '     <td><u>' . (!empty($pejabat[2]->nama) ? strtoupper($pejabat[2]->nama) : '') . '</u></td>';
                $isi_surat .= '     <td><u>' . (!empty($pejabat[3]->nama) ? strtoupper($pejabat[3]->nama) : '') . '</u></td>';
                $isi_surat .= ' </tr>';
                $isi_surat .= ' <tr>';
                $isi_surat .= '     <td>Tanggal : ' . hgenerator::switch_tanggal($lembur->add_tgl, 1) . '</td>';
                $isi_surat .= '     <td>Tanggal :' . (!empty($pejabat[2]->add_tanggal) ? hgenerator::switch_tanggal($pejabat[2]->add_tanggal, 1) : '') . '</td>';
                $isi_surat .= '     <td>Tanggal :' . (!empty($pejabat[3]->add_tanggal) ? hgenerator::switch_tanggal($pejabat[3]->add_tanggal, 1) : '') . '</td>';
                $isi_surat .= ' </tr>';
                $isi_surat .= '</table>';

                $pdf->status_kota(false);
                $pdf->status_footer(false);
                $pdf->html($isi_surat);
                $pdf->cetak('HCIS_LEMBAR_KERJA_LEMBUR_' . date('Ymdhis'));
            }
        }
    }

    public function pdf_dpkl() {
        if ($this->access_right->otoritas('print', true)) {
            $this->load->helper('hpdf');

            $pdf = new hpdf('A4-L');

            $this->load->model('parameter_model');
            $parameter = $this->parameter_model->get();

            $pdf->kode_laporan('tunjangan_lembur');
            $pdf->format_header(false);
            $pdf->format_footer(false);
            $pdf->format_judul(false);
            $pdf->judul('DAFTAR PELAKSANAAN KERJA LEMBUR');
            $isi_surat = '<br><div class="font1">Telah dilaksanakan lembur pada :</div>';

            $this->load->library("custom_table");
            $table = new stdClass();
            $header[0] = array(
                "NPP", 1, 2,
                "Nama", 1, 2,
                "Hari", 1, 2,
                "Tanggal", 1, 2,
                "Target Kerja Lembur", 1, 2,
                "Total Waktu Yang Diperlukan", 2, 1,
                "Pencapaian Target Kerja Lembur", 1, 2
            );
            $header[1] = array(
                "Mulai", 1, 1,
                "Selesai", 1, 1
            );
            $table->kolom = 9;
            $table->header = $header;
            $table->align = array('hari' => 'center', 'tanggal_lkl' => 'center', 'waktu_mulai' => 'center', 'waktu_selesai' => 'center');
            $table->style = "table font3";
            $table->numbering = true;
            $table->id = 'daftar_lembur_lembar_kerja' . $this->input->post('id');

            $table->model = $this->class_name . '_model->data_table_pelaksanaan_lembur';
            $data = $this->custom_table->generate($table);

            $isi_surat .= '<br>';
            $isi_surat .= $data['table'];

            $pdf->html($isi_surat);
            $pdf->cetak('HCIS_DAFTAR_PELAKSANAAN _KERJA_LEMBUR_' . date('Ymdhis'));
        }
    }


    public function excel() {
        
        $condition = array();
        $txtnik = $this->input->post('txtnik');
        $txtnik =  str_replace("'","''",$txtnik);
        $explode_nik = explode(' - ', $txtnik);
        $nik_aja = $explode_nik[0];


        $select_cabang = $this->input->post('select_cabang');
        $select_nama = $this->input->post('select_nama');
        $select_cabang_pengguna = $this->input->post('select_cabang_pengguna');
        $select_cabang_penempatan = $this->input->post('select_cabang_penempatan');
        $select_jabatan = $this->input->post('select_jabatan');
        $range1 = $this->input->post('range1');
        $range1x = date('d-m-Y', strtotime($range1));
        $range2 = $this->input->post('range2');
        $range2x = date('d-m-Y', strtotime($range2));
        
         
       // $this->form_validation->set_rules('select_cabang', 'Pengguna', 'required');

        

       $nm_pengguna='';
        if (!empty($txtnik)){
            $condition['LOWER(a.nik) LIKE ' . " '%" . strtolower($explode_nik[0]) . "%' "] = null;
        $pegawai = $this->db->query("select kd_wilayah from hr_pegawai where nik='$nik_aja'");
        $kd_pengguna=$pegawai->row()->kd_wilayah; 
        


        $pengguna = $this->db->query("select nama_pengguna from hr_pengguna where kd_pengguna='$kd_pengguna'");
        $nm_pengguna=$pengguna->row()->nama_pengguna; 

        }

        if (!empty($select_nama))
            $condition['LOWER(a.nama) LIKE ' . " '%" . strtolower($select_nama) . "%' "] = null;
        if (!empty($select_cabang)){
            $condition['b.kd_wilayah'] = $select_cabang;

        $pengguna = $this->db->query("select nama_pengguna from hr_pengguna where kd_pengguna='$select_cabang'");
       $nm_pengguna=$pengguna->row()->nama_pengguna;  
        }

       if (!empty($select_cabang_pengguna))
            $condition['b.kd_cabang'] = $select_cabang_pengguna;
        if (!empty($select_cabang_penempatan))
            $condition['b.kd_cabang_penempatan'] = $select_cabang_penempatan;
        if (!empty($select_jabatan))
            $condition['b.kd_jabatan'] = $select_jabatan;
        if (!empty($range1)) {
            $condition['a.add_tgl >= '] = hgenerator::switch_tanggal($range1);
        }
        if (!empty($range2)) {
            $condition['a.add_tgl <= '] = date('Y-m-d', strtotime(hgenerator::switch_tanggal($range2)));
        }

            $condition['a.jns_spj'] = '1';

            //print_debug($condition);
//if ($this->form_validation->run()) {
        
 
        $this->load->library('excel');
		$this->excel->setActiveSheetIndex(0);
		$this->excel->getActiveSheet()->setTitle('Perjalanan Dinas (SPJ)');
        $this->excel->getActiveSheet()->getSheetView()->setZoomScale(70);
        $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
        $this->excel->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_LEGAL);
        $this->excel->getActiveSheet()->getPageSetup()->setFitToPage(false);
        $this->excel->getActiveSheet()->getPageSetup()->setScale(60);
        $this->excel->getActiveSheet()->freezePane('A7');
        $this->excel->getActiveSheet()->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(5,6);
        $this->excel->getActiveSheet()->getRowDimension('5')->setRowHeight(25);
        $this->excel->getActiveSheet()->getRowDimension('6')->setRowHeight(40);




		
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('N')->setWidth(25);
		$this->excel->getActiveSheet()->getColumnDimension('O')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('P')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('Q')->setWidth(25);

        $styleArray = array(
        'font'  => array(
            'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 16,
            'name'  => 'Arial'
        ));
        
        $styleHeader = array(
        'font'  => array(
            'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 11,
            'name'  => 'Calibri'
        ));        
 
        $styleIsi = array(
        'font'  => array(
            //'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 10,
            'name'  => 'Arial'
        ));   
        
        $styleFooter = array(
        'font'  => array(
        'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 10,
            'name'  => 'Arial'
        ));

         $styleFooter_underline = array(
        'font'  => array(
        'bold'  => true,
        'underline' => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 11,
            'name'  => 'Arial'
        ));  



        $this->excel->getActiveSheet()->getStyle('A1:A4')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('A5:O6')->applyFromArray($styleHeader);
        $this->excel->getActiveSheet()->getStyle('A1:A4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $this->excel->getActiveSheet()->getStyle('A5:O6')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
 		$this->excel->getActiveSheet()->getStyle('A5:O6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A5:O6')->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
        $this->excel->getActiveSheet()->getStyle('A5:O6')->getAlignment()->setWrapText(true);

        $this->excel->getActiveSheet()->mergeCells('A5:A6');        
        $this->excel->getActiveSheet()->mergeCells('F5:F6');
        $this->excel->getActiveSheet()->mergeCells('G5:G6');
        $this->excel->getActiveSheet()->mergeCells('I5:I6');
        $this->excel->getActiveSheet()->mergeCells('J5:J6'); 
        $this->excel->getActiveSheet()->mergeCells('K5:K6');
        $this->excel->getActiveSheet()->mergeCells('L5:L6');
        $this->excel->getActiveSheet()->mergeCells('O5:O6');
  
                               
        $this->excel->getActiveSheet()->mergeCells('B5:C5');
        $this->excel->getActiveSheet()->mergeCells('D5:E5');
        $this->excel->getActiveSheet()->mergeCells('H5:I5');

        
        $this->excel->getActiveSheet()->setCellValue('A1', 'REKAPITULASI PERHITUNGAN PERJALANAN DINAS (SPJ)');        
        $this->excel->getActiveSheet()->setCellValue('A2', $nm_pengguna);
        $this->excel->getActiveSheet()->setCellValue('A3', 'PERIODE ' . $range1x .' s/d ' . $range2x);
        $this->excel->getActiveSheet()->setCellValue('A4', '');        

        $this->excel->getActiveSheet()->setCellValue('A5', 'NO');
        $this->excel->getActiveSheet()->setCellValue('B5', 'TANGGAL');
        $this->excel->getActiveSheet()->setCellValue('B6', 'BERANGKAT');
        $this->excel->getActiveSheet()->setCellValue('C6', 'PULANG');
        $this->excel->getActiveSheet()->setCellValue('D5', 'JAM LEMBUR');
        $this->excel->getActiveSheet()->setCellValue('D6', 'MULAI');
        $this->excel->getActiveSheet()->setCellValue('E6', 'SELESAI');
        $this->excel->getActiveSheet()->setCellValue('F5', 'TOTAL JAM');
        $this->excel->getActiveSheet()->setCellValue('G5', 'HARI');
        $this->excel->getActiveSheet()->setCellValue('H5', 'HARI');
        $this->excel->getActiveSheet()->setCellValue('H6', 'LAMA');
        $this->excel->getActiveSheet()->setCellValue('I6', 'K/L');
        $this->excel->getActiveSheet()->setCellValue('J5', 'NOMOR INDUK');
        $this->excel->getActiveSheet()->setCellValue('K5', 'NAMA');
        $this->excel->getActiveSheet()->setCellValue('L5', 'JABATAN');
        $this->excel->getActiveSheet()->setCellValue('M5', 'IN CHARGE');
        $this->excel->getActiveSheet()->setCellValue('M6', 'PER JAM (Rp)');
        $this->excel->getActiveSheet()->setCellValue('N5', 'AMOUNT');
        $this->excel->getActiveSheet()->setCellValue('N6', '(RP)');
        $this->excel->getActiveSheet()->setCellValue('O5', 'PENEMPATAN');
                        

         $this->db->select("a.nik, b.nama, b.kd_cabang,d.nama_pengguna, e.nama_cabang, b.kd_jabatan, g.nama_jabatan,
            f.nama_cabang_penempatan,c.tanggal_pergi,c.tanggal_pulang,c.waktu_mulai,c.waktu_selesai,c.keterangan,c.total_jam,
            c.total_hari,c.incharge,c.kategori_spj,c.amount   
            FROM hr_perjalanan_dinas_spj a LEFT JOIN hr_pegawai b ON a.nik::text = b.nik::text 
            LEFT JOIN hr_perjalanan_dinas_spj_detail c ON c.spj_id::text = a.spj_id::text
            LEFT JOIN hr_pengguna d ON d.kd_pengguna::text = b.kd_wilayah::text
            LEFT JOIN hr_ref_cabang e ON e.kd_cabang::text = b.kd_cabang::text
            LEFT JOIN hr_ref_cabang_penempatan f ON f.kd_cabang_penempatan::text = b.kd_cabang_penempatan::text
            LEFT JOIN hr_ref_jabatan g ON g.kd_jabatan::text = b.kd_jabatan::text
            ");
        $this->db->where_condition($condition);
        $this->db->order_by('f.nama_cabang_penempatan,b.kd_jabatan');
        $hasil =$this->db->get();
         //print_debug($hasil);
                     
            
        $row=7;
        $no=1;

        $totamount=0;

        
        foreach ($hasil->result() as $item)
        {       
           

            $hari = hgenerator::nama_hari(date('D', strtotime($item->tanggal_pergi)));
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'O'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
       	   $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'I'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
           $this->excel->getActiveSheet()->getStyle('M'.$row.':'.'N'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'O'.$row)->getAlignment()->setWrapText(true);
           $this->excel->getActiveSheet()->getStyle('M'.$row.':'.'N'.$row)->getNumberFormat()->setFormatCode('#,##0');
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'O'.$row)->applyFromArray($styleIsi);
           $nik = $item->nik;

           $this->excel->getActiveSheet()->setCellValue('A'.$row, $no);
           $this->excel->getActiveSheet()->setCellValue('B'.$row, $item->tanggal_pergi);
           $this->excel->getActiveSheet()->setCellValue('C'.$row, $item->tanggal_pulang);
           $this->excel->getActiveSheet()->setCellValue('D'.$row, $item->waktu_mulai);
           $this->excel->getActiveSheet()->setCellValue('E'.$row, $item->waktu_selesai);
           $this->excel->getActiveSheet()->setCellValue('F'.$row, $item->total_jam);
           $this->excel->getActiveSheet()->setCellValue('G'.$row, $hari);
           $this->excel->getActiveSheet()->setCellValue('H'.$row, $item->total_hari);
           $this->excel->getActiveSheet()->setCellValue('I'.$row, $item->kategori_spj);
           $this->excel->getActiveSheet()->setCellValue('J'.$row, $item->nik); 
           $this->excel->getActiveSheet()->setCellValue('K'.$row, $item->nama);
           $this->excel->getActiveSheet()->setCellValue('L'.$row, $item->nama_jabatan);     
           $this->excel->getActiveSheet()->setCellValue('M'.$row, $item->incharge);
           $this->excel->getActiveSheet()->setCellValue('N'.$row, $item->amount);  
           $this->excel->getActiveSheet()->setCellValue('O'.$row, $item->nama_cabang_penempatan);  

                                      
                $no++;
        	$row++;

            

            $totamount=$totamount+$item->amount;
            
        }
        
        $row=$row;
        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'O'.$row)->applyFromArray($styleFooter);
       $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'O'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
       $this->excel->getActiveSheet()->getStyle('B'.$row.':'.'I'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
       $this->excel->getActiveSheet()->getStyle('M'.$row.':'.'N'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
       $this->excel->getActiveSheet()->getStyle('M'.$row.':'.'N'.$row)->getNumberFormat()->setFormatCode('#,##0');
        $this->excel->getActiveSheet()->mergeCells('B'.$row.':'.'E'.$row);
        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'JUMLAH');
        $this->excel->getActiveSheet()->setCellValue('N'.$row, $totamount);
 


                       
        $kode_laporan ='tagihan_gaji';
        $data_pejabat = $this->pejabat_ttd_model->get_data(array('a.penghasilan_id' => $kode_laporan, 'a.status' => 't'));
        $posisi = $data_pejabat->row()->posisi;
        //print_debug($posisi);
        // $data_pejabat = $CI->pejabat_ttd_model->get_data(array('a.penghasilan_id' => $this->kode_laporan));
        if ($data_pejabat->num_rows() > 0) {

            $dp = $data_pejabat->row()->pejabat;
            //print_debug($dp);
            if (!empty($dp)) {
                // Selech pejabat yang menandatangani
                $ttd_title = '';
                $ttd_nama = '';
                $list_pejabat = $this->pejabat_ttd_model->parsing_pejabat($dp);
                foreach ($list_pejabat as $pejabat) {
                   
                    if ($pejabat['status']) {
                        $ttd_title =  $pejabat['keterangan'] ;
                        

                        $nama = '';
                        $order = 1;
                        
                        foreach ($pejabat['pejabat'] as $value) {
                           
                            if ($order > 1) {
                                $nama = '&nbsp;&nbsp;&nbsp;&nbsp;';
                            }
                            $nama = $value['nama'];
                             //
                            $order++;
                        }

                        $ttd_nama =  $nama;

                    }
                }

        
            }
        }


//print_debug($ttd_title);
       ///print_debug($tanggal);
        if($posisi=='kanan'){
        $rowttd1=$row+2;
        $this->excel->getActiveSheet()->mergeCells('L'.$rowttd1.':'.'O'.$rowttd1);
        $this->excel->getActiveSheet()->getStyle('L'.$rowttd1.':'.'O'.$rowttd1)->applyFromArray($styleIsi);
        $this->excel->getActiveSheet()->getStyle('L'.$rowttd1.':'.'O'.$rowttd1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd2=$rowttd1+1;
        $this->excel->getActiveSheet()->getStyle('L'.$rowttd2.':'.'O'.$rowttd2)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('L'.$rowttd2.':'.'O'.$rowttd2);
        $this->excel->getActiveSheet()->getStyle('L'.$rowttd2.':'.'O'.$rowttd2)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd3=$rowttd2+1;
        $this->excel->getActiveSheet()->getStyle('L'.$rowttd3.':'.'O'.$rowttd3)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('L'.$rowttd3.':'.'O'.$rowttd3);
        $this->excel->getActiveSheet()->getStyle('L'.$rowttd3.':'.'O'.$rowttd3)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $rowttd4=$rowttd3+6;
        $this->excel->getActiveSheet()->getStyle('L'.$rowttd4.':'.'O'.$rowttd4)->applyFromArray($styleFooter_underline);
        $this->excel->getActiveSheet()->mergeCells('L'.$rowttd4.':'.'O'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('L'.$rowttd4.':'.'O'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);


        $this->excel->getActiveSheet()->setCellValue('L'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('L'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('L'.$rowttd3, $ttd_title);
        $this->excel->getActiveSheet()->setCellValue('L'.$rowttd4, $nama);
        }elseif($posisi=='kiri'){
        $rowttd1=$row+2;
        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd1.':'.'D'.$rowttd1);
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd1.':'.'D'.$rowttd1)->applyFromArray($styleIsi);
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd1.':'.'D'.$rowttd1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd2=$rowttd1+1;
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd2.':'.'D'.$rowttd2)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd2.':'.'D'.$rowttd2);
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd2.':'.'D'.$rowttd2)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd3=$rowttd2+1;
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd3.':'.'D'.$rowttd3)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd3.':'.'D'.$rowttd3);
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd3.':'.'D'.$rowttd3)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $rowttd4=$rowttd3+6;
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd4.':'.'D'.$rowttd4)->applyFromArray($styleFooter_underline);
        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd4.':'.'D'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd4.':'.'D'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);
            
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd3, $ttd_title);
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd4, $nama);    
        }elseif($posisi=='tengah'){
        $rowttd1=$row+2;
        $this->excel->getActiveSheet()->mergeCells('F'.$rowttd1.':'.'H'.$rowttd1);
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd1.':'.'H'.$rowttd1)->applyFromArray($styleIsi);
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd1.':'.'H'.$rowttd1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd2=$rowttd1+1;
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd2.':'.'H'.$rowttd2)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('F'.$rowttd2.':'.'H'.$rowttd2);
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd2.':'.'H'.$rowttd2)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd3=$rowttd2+1;
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd3.':'.'H'.$rowttd3)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('F'.$rowttd3.':'.'H'.$rowttd3);
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd3.':'.'H'.$rowttd3)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $rowttd4=$rowttd3+6;
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd4.':'.'H'.$rowttd4)->applyFromArray($styleFooter_underline);
        $this->excel->getActiveSheet()->mergeCells('F'.$rowttd4.':'.'H'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd4.':'.'H'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);

        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd3, $ttd_title);
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd4, $nama);    
        }

        $filename='SPJ_'.$nm_pengguna.'.xls';
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'.$filename.'"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output'); 
        
      //  }
  }      



    public function excelxx() {
        
        $txtnik = $this->input->post('txtnik');
        $txtnik =  str_replace("'","''",$txtnik);
        $explode_nik = explode(' - ', $txtnik);
        $select_cabang = $this->input->post('select_cabang');
        $select_nama = $this->input->post('select_nama');
        $select_cabang_pengguna = $this->input->post('select_cabang_pengguna');
        $select_cabang_penempatan = $this->input->post('select_cabang_penempatan');
        $select_jabatan = $this->input->post('select_jabatan');
        $range1 = $this->input->post('range1');
        $range1x = date('d-m-Y', strtotime($range1));
        $range2 = $this->input->post('range2');
        $range2x = date('d-m-Y', strtotime($range2));
        
         
        $this->form_validation->set_rules('select_cabang', 'Pengguna', 'required');

        

       
        if (!empty($txtnik))
            $condition['LOWER(a.nik) LIKE ' . " '%" . strtolower($explode_nik[0]) . "%' "] = null;
        if (!empty($select_nama))
            $condition['LOWER(a.nama) LIKE ' . " '%" . strtolower($select_nama) . "%' "] = null;
        if (!empty($select_cabang))
            $condition['b.kd_wilayah'] = $select_cabang;
       if (!empty($select_cabang_pengguna))
            $condition['b.kd_cabang'] = $select_cabang_pengguna;
        if (!empty($select_cabang_penempatan))
            $condition['b.kd_cabang_penempatan'] = $select_cabang_penempatan;
        if (!empty($select_jabatan))
            $condition['b.kd_jabatan'] = $select_jabatan;
        if (!empty($range1)) {
            $condition['c.tanggal_lkl >= '] = hgenerator::switch_tanggal($range1);
        }
        if (!empty($range2)) {
            $condition['c.tanggal_lkl <= '] = date('Y-m-d', strtotime(hgenerator::switch_tanggal($range2)));
        }


            //print_debug($condition);
if ($this->form_validation->run()) {
        
 
        $this->load->library('excel');
		$this->excel->setActiveSheetIndex(0);
		$this->excel->getActiveSheet()->setTitle('Overtime(Lembur)');
        $this->excel->getActiveSheet()->getSheetView()->setZoomScale(70);



        $pengguna = $this->db->query("select nama_pengguna from hr_pengguna where kd_pengguna='$select_cabang'");
       $nm_pengguna=$pengguna->row()->nama_pengguna;  

		
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(10);
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('N')->setWidth(25);
		$this->excel->getActiveSheet()->getColumnDimension('O')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('P')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('Q')->setWidth(25);

        $styleArray = array(
        'font'  => array(
            'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 16,
            'name'  => 'Arial'
        ));
        
        $styleHeader = array(
        'font'  => array(
            'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 11,
            'name'  => 'Calibri'
        ));        
 
        $styleIsi = array(
        'font'  => array(
            //'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 10,
            'name'  => 'Arial'
        ));   
        
        $styleFooter = array(
        'font'  => array(
        'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 10,
            'name'  => 'Arial'
        ));

         $styleFooter_underline = array(
        'font'  => array(
        'bold'  => true,
        'underline' => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 11,
            'name'  => 'Arial'
        ));  



        $this->excel->getActiveSheet()->getStyle('A1:A4')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('A5:Q6')->applyFromArray($styleHeader);
        $this->excel->getActiveSheet()->getStyle('A1:A4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $this->excel->getActiveSheet()->getStyle('A5:Q6')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
 		$this->excel->getActiveSheet()->getStyle('A5:Q6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A5:Q6')->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
        $this->excel->getActiveSheet()->getStyle('A5:Q6')->getAlignment()->setWrapText(true);

        $this->excel->getActiveSheet()->mergeCells('A5:A6');        
        $this->excel->getActiveSheet()->mergeCells('F5:F6');
        $this->excel->getActiveSheet()->mergeCells('I5:I6');
        $this->excel->getActiveSheet()->mergeCells('J5:J6'); 
        $this->excel->getActiveSheet()->mergeCells('K5:K6');
        $this->excel->getActiveSheet()->mergeCells('L5:L6');
        $this->excel->getActiveSheet()->mergeCells('P5:P6');
        $this->excel->getActiveSheet()->mergeCells('Q5:Q6');
  
                               
        $this->excel->getActiveSheet()->mergeCells('B5:C5');
        $this->excel->getActiveSheet()->mergeCells('D5:E5');
        $this->excel->getActiveSheet()->mergeCells('G5:H5');
        $this->excel->getActiveSheet()->mergeCells('N5:O5');
        
        $this->excel->getActiveSheet()->setCellValue('A1', 'REKAPITULASI PERHITUNGAN REIMBURSHMENT OVERTIME');        
        $this->excel->getActiveSheet()->setCellValue('A2', $nm_pengguna);
        $this->excel->getActiveSheet()->setCellValue('A3', 'PERIODE ' . $range1x .' s/d ' . $range2x);
        $this->excel->getActiveSheet()->setCellValue('A4', '');        

        $this->excel->getActiveSheet()->setCellValue('A5', 'NO');
        $this->excel->getActiveSheet()->setCellValue('B5', 'OVERTIME');
        $this->excel->getActiveSheet()->setCellValue('B6', 'TGL');
        $this->excel->getActiveSheet()->setCellValue('C6', 'URAIAN');
        $this->excel->getActiveSheet()->setCellValue('D5', 'JAM LEMBUR');
        $this->excel->getActiveSheet()->setCellValue('D6', 'MULAI');
        $this->excel->getActiveSheet()->setCellValue('E6', 'SELESAI');
        $this->excel->getActiveSheet()->setCellValue('F5', 'TOTAL JAM');
        $this->excel->getActiveSheet()->setCellValue('G5', 'HARI');
        $this->excel->getActiveSheet()->setCellValue('G6', 'HARI');
        $this->excel->getActiveSheet()->setCellValue('H6', 'K/L');
        $this->excel->getActiveSheet()->setCellValue('I5', 'NOMOR INDUK');
        $this->excel->getActiveSheet()->setCellValue('J5', 'NAMA');
        $this->excel->getActiveSheet()->setCellValue('K5', 'JABATAN');
        $this->excel->getActiveSheet()->setCellValue('L5', 'GAJI');
        $this->excel->getActiveSheet()->setCellValue('M5', 'IN CHARGE');
        $this->excel->getActiveSheet()->setCellValue('M6', 'PER JAM (Rp)');
        $this->excel->getActiveSheet()->setCellValue('N5', 'RINCIAN LEMBUR (JAM)%');
        $this->excel->getActiveSheet()->setCellValue('N6', 'KE-1');
        $this->excel->getActiveSheet()->setCellValue('O6', 'KE II & III');
        $this->excel->getActiveSheet()->setCellValue('P5', 'AMOUNT');
        $this->excel->getActiveSheet()->setCellValue('Q5', 'PENEMPATAN');
                        

         $this->db->select("a.nik, b.nama, b.kd_cabang,d.nama_pengguna, e.nama_cabang, b.kd_jabatan, g.nama_jabatan,
            f.nama_cabang_penempatan,c.tanggal_pergi,c.tanggal_pulang,c.waktu_mulai,c.waktu_selesai,c.keterangan,c.total_jam,
            c.total_hari,c.incharge,c.kategori_spj,c.amount   
            FROM hr_perjalanan_dinas_spj a LEFT JOIN hr_pegawai b ON a.nik::text = b.nik::text 
            LEFT JOIN hr_perjalanan_dinas_spj_detail c ON c.spj_id::text = a.spj_id::text
            LEFT JOIN hr_pengguna d ON d.kd_pengguna::text = b.kd_wilayah::text
            LEFT JOIN hr_ref_cabang e ON e.kd_cabang::text = b.kd_cabang::text
            LEFT JOIN hr_ref_cabang_penempatan f ON f.kd_cabang_penempatan::text = b.kd_cabang_penempatan::text
            LEFT JOIN hr_ref_jabatan g ON g.kd_jabatan::text = b.kd_jabatan::text
            ");
        $this->db->where_condition($condition);
        $this->db->order_by('f.nama_cabang_penempatan,b.kd_jabatan');
        $hasil =$this->db->get();
         //print_debug($hasil);
                     
            
        $row=7;
        $no=1;
        $tottotal_jam=0;
        $totjam_ke1=0;
        $tolembur=0;
        $totamount=0;

        
        foreach ($hasil->result() as $item)
        {       
           
            $lembur = $item->jam_ke2+$item->jam_ke3+$item->jam_ke4+$item->jam_ke5;
            $hari = hgenerator::nama_hari(date('D', strtotime($item->tanggal_lkl)));
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'Q'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
       	   $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'I'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
           $this->excel->getActiveSheet()->getStyle('L'.$row.':'.'P'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'Q'.$row)->getAlignment()->setWrapText(true);
           $this->excel->getActiveSheet()->getStyle('L'.$row.':'.'P'.$row)->getNumberFormat()->setFormatCode('#,##0');
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'Q'.$row)->applyFromArray($styleIsi);
           $nik = $item->nik;

           $this->excel->getActiveSheet()->setCellValue('A'.$row, $no);
           $this->excel->getActiveSheet()->setCellValue('B'.$row, $item->tanggal_lkl);
           $this->excel->getActiveSheet()->setCellValue('C'.$row, $item->lembur_alasan);
           $this->excel->getActiveSheet()->setCellValue('D'.$row, $item->waktu_mulai);
           $this->excel->getActiveSheet()->setCellValue('E'.$row, $item->waktu_selesai);
           $this->excel->getActiveSheet()->setCellValue('F'.$row, $item->total_jam);
           $this->excel->getActiveSheet()->setCellValue('G'.$row, $hari);
           $this->excel->getActiveSheet()->setCellValue('H'.$row, $item->kategori_lembur);
           $this->excel->getActiveSheet()->setCellValue('I'.$row, $item->nik); 
           $this->excel->getActiveSheet()->setCellValue('J'.$row, $item->nama);
           $this->excel->getActiveSheet()->setCellValue('K'.$row, $item->nama_jabatan);     
           $this->excel->getActiveSheet()->setCellValue('L'.$row, $item->gapok);
           $this->excel->getActiveSheet()->setCellValue('M'.$row, $item->perjam);
           $this->excel->getActiveSheet()->setCellValue('N'.$row, $item->jam_ke1); 
           $this->excel->getActiveSheet()->setCellValue('O'.$row, $lembur);
           $this->excel->getActiveSheet()->setCellValue('P'.$row, $item->amount);  
           $this->excel->getActiveSheet()->setCellValue('Q'.$row, $item->nama_cabang_penempatan);  

                                      
                $no++;
        	$row++;

            
            $tottotal_jam=$tottotal_jam+$item->total_jam;
            $totjam_ke1=$totjam_ke1+$item->jam_ke1;
            $tolembur=$tolembur+$lembur;
            $totamount=$totamount+$item->amount;
            
        }
        
        $row=$row;
        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'Q'.$row)->applyFromArray($styleFooter);
       $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'Q'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
       $this->excel->getActiveSheet()->getStyle('B'.$row.':'.'F'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
       $this->excel->getActiveSheet()->getStyle('L'.$row.':'.'P'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
       $this->excel->getActiveSheet()->getStyle('L'.$row.':'.'P'.$row)->getNumberFormat()->setFormatCode('#,##0');
        $this->excel->getActiveSheet()->mergeCells('B'.$row.':'.'E'.$row);
        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'JUMLAH');
        $this->excel->getActiveSheet()->setCellValue('F'.$row, $tottotal_jam);
        $this->excel->getActiveSheet()->setCellValue('N'.$row, $totjam_ke1);
        $this->excel->getActiveSheet()->setCellValue('O'.$row, $tolembur);
        $this->excel->getActiveSheet()->setCellValue('P'.$row, $totamount);
 


                       
        $kode_laporan ='lembur';
        $data_pejabat = $this->pejabat_ttd_model->get_data(array('a.penghasilan_id' => $kode_laporan, 'a.status' => 't'));
        $posisi = $data_pejabat->row()->posisi;
        //print_debug($posisi);
        // $data_pejabat = $CI->pejabat_ttd_model->get_data(array('a.penghasilan_id' => $this->kode_laporan));
        if ($data_pejabat->num_rows() > 0) {

            $dp = $data_pejabat->row()->pejabat;
            //print_debug($dp);
            if (!empty($dp)) {
                // Selech pejabat yang menandatangani
                $ttd_title = '';
                $ttd_nama = '';
                $list_pejabat = $this->pejabat_ttd_model->parsing_pejabat($dp);
                foreach ($list_pejabat as $pejabat) {
                   
                    if ($pejabat['status']) {
                        $ttd_title =  $pejabat['keterangan'] ;
                        

                        $nama = '';
                        $order = 1;
                        
                        foreach ($pejabat['pejabat'] as $value) {
                           
                            if ($order > 1) {
                                $nama = '&nbsp;&nbsp;&nbsp;&nbsp;';
                            }
                            $nama = $value['nama'];
                             //
                            $order++;
                        }

                        $ttd_nama =  $nama;

                    }
                }

        
            }
        }


//print_debug($ttd_title);
       ///print_debug($tanggal);
        if($posisi=='kanan'){
        $rowttd1=$row+2;
        $this->excel->getActiveSheet()->mergeCells('N'.$rowttd1.':'.'Q'.$rowttd1);
        $this->excel->getActiveSheet()->getStyle('N'.$rowttd1.':'.'Q'.$rowttd1)->applyFromArray($styleIsi);
        $this->excel->getActiveSheet()->getStyle('N'.$rowttd1.':'.'Q'.$rowttd1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd2=$rowttd1+1;
        $this->excel->getActiveSheet()->getStyle('N'.$rowttd2.':'.'Q'.$rowttd2)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('N'.$rowttd2.':'.'Q'.$rowttd2);
        $this->excel->getActiveSheet()->getStyle('N'.$rowttd2.':'.'Q'.$rowttd2)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd3=$rowttd2+1;
        $this->excel->getActiveSheet()->getStyle('N'.$rowttd3.':'.'Q'.$rowttd3)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('N'.$rowttd3.':'.'Q'.$rowttd3);
        $this->excel->getActiveSheet()->getStyle('N'.$rowttd3.':'.'Q'.$rowttd3)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $rowttd4=$rowttd3+6;
        $this->excel->getActiveSheet()->getStyle('N'.$rowttd4.':'.'Q'.$rowttd4)->applyFromArray($styleFooter_underline);
        $this->excel->getActiveSheet()->mergeCells('N'.$rowttd4.':'.'Q'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('N'.$rowttd4.':'.'Q'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);


        $this->excel->getActiveSheet()->setCellValue('N'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('N'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('N'.$rowttd3, $ttd_title);
        $this->excel->getActiveSheet()->setCellValue('N'.$rowttd4, $nama);
        }elseif($posisi=='kiri'){
        $rowttd1=$row+2;
        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd1.':'.'D'.$rowttd1);
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd1.':'.'D'.$rowttd1)->applyFromArray($styleIsi);
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd1.':'.'D'.$rowttd1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd2=$rowttd1+1;
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd2.':'.'D'.$rowttd2)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd2.':'.'D'.$rowttd2);
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd2.':'.'D'.$rowttd2)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd3=$rowttd2+1;
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd3.':'.'D'.$rowttd3)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd3.':'.'D'.$rowttd3);
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd3.':'.'D'.$rowttd3)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $rowttd4=$rowttd3+6;
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd4.':'.'D'.$rowttd4)->applyFromArray($styleFooter_underline);
        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd4.':'.'D'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd4.':'.'D'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);
            
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd3, $ttd_title);
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd4, $nama);    
        }elseif($posisi=='tengah'){
        $rowttd1=$row+2;
        $this->excel->getActiveSheet()->mergeCells('F'.$rowttd1.':'.'H'.$rowttd1);
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd1.':'.'H'.$rowttd1)->applyFromArray($styleIsi);
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd1.':'.'H'.$rowttd1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd2=$rowttd1+1;
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd2.':'.'H'.$rowttd2)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('F'.$rowttd2.':'.'H'.$rowttd2);
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd2.':'.'H'.$rowttd2)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd3=$rowttd2+1;
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd3.':'.'H'.$rowttd3)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('F'.$rowttd3.':'.'H'.$rowttd3);
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd3.':'.'H'.$rowttd3)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $rowttd4=$rowttd3+6;
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd4.':'.'H'.$rowttd4)->applyFromArray($styleFooter_underline);
        $this->excel->getActiveSheet()->mergeCells('F'.$rowttd4.':'.'H'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd4.':'.'H'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);

        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd3, $ttd_title);
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd4, $nama);    
        }

        $filename='Lembur_'.$nm_pengguna.'.xls';
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'.$filename.'"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output'); 
        
        }
  }      



    public function excelx() {
       
           if ($this->access_right->otoritas('print', true)) {
            $this->load->helper('hexcel');

            $cell = new stdClass();
            $cell->judul = 'DAFTAR LEMBUR';
            $cell->kolom = 17;
            
            $cell->header[0] = array(
                'No' => 14.17,
                'Overtime' => 31.5,
                'Jam Lembur' => 29.33,
                'Total' => 29.33,
                'Hari' => 29.33,
                'Nomor Induk' => 31.5,
                'Nama' => 29.33,
                'Jabatan' => 29.33,
                'Gaji' => 29.33,
                'Gaji' => 29.33,
                'Rincian Lembur(Jam)' => 29.33,
                'Amount' => 29.33
            );



             $cell->header[1] = array(
                 'Lokasi Kerja 1' => 27.33,
                 'Lokasi Kerja 2' => 27.33
             );




            // Set Content Table
            $cell->align = array('nik' => 'center', 'tanggal' => 'center', 'status' => 'center', 'action' => 'center');
            $cell->data = $this->spj_perjalanan_dinas_model->data_table_report();
            $cell->message = 'Data tidak ditemukan';

            hexcel::generate_table($cell, 'lembur', 'Excel2007');
        }
    }

    public function load_approve($page = 0) {
        if ($this->access_right->otoritas('approve', true)) {
            $this->load->library("custom_table");

            $table = new stdClass();
            $header[0] = array("NPP", 1, 1, "Nama", 1, 1, "Jabatan", 1, 1, "Area", 1, 1, "Tanggal", 1, 1, "Keterangan", 1, 1, "AKSI", 1, 1);
            $table->header = $header;
            $table->align = array('nik' => 'center', 'tanggal' => 'center', 'status' => 'center', 'action' => 'center');
            $table->style = "table table-striped table-bordered table-hover datatable dataTable";
            $table->numbering = false;
            $table->id = 'daftar_lembur_approve';

            $table->model = 'spj_perjalanan_dinas_model->data_table_approve';
            $table->limit = $this->limit;
            $table->page = $page;
            $data = $this->custom_table->generate($table);

            echo json_encode($data);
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

    public function cek_tanggal() {
        $waktu_masuk = hgenerator::switch_tanggal($this->input->post('tanggal_mulai'));
        $waktu_pulang = hgenerator::switch_tanggal($this->input->post('tanggal_selesai'));

        if (strtotime($waktu_masuk) <= strtotime($waktu_pulang)) {
            return true;
        } else {
            $this->form_validation->set_message('cek_tanggal', 'Tanggal Selesai tidak boleh kurang dari Tanggal Mulai.');
            return false;
        }
    }

    public function cek_jam() {

    $mulai_lk= $this->input->post('jam_mulai');
//    foreach ($jam_mulai as $key => $value) {
//   	$mulai_lk=$jam_mulai[$key];
//    }
                    
    $selesai_lk= $this->input->post('jam_selesai');
//    foreach ($jam_selesai as $key => $value) {
//   	$selesai_lk=$jam_selesai[$key];
//    }

        $waktu_masuk = date('Y-m-d') . ' ' . $mulai_lk;
        
        $waktu_pulang = date('Y-m-d') . ' ' . $selesai_lk;
        //print_debug($waktu_pulang);
        if (strtotime($waktu_masuk) < strtotime($waktu_pulang)) {
            return true;
        } else {
            $this->form_validation->set_message('cek_jam', 'Jam Selesai tidak boleh kurang dari Jam Mulai.');
            return false;
        }
    }

    public function proses_lkl() {
        $lkl_id = $this->input->post('lkl_id');
        $jam_mulai = $this->input->post('jam_mulai');
        $jam_selesai = $this->input->post('jam_selesai');
        $pencapaian = $this->input->post('pencapaian');

        $data = array();
        if (is_array($lkl_id)) {
            foreach ($lkl_id as $key => $value) {
                $data[$value] = array(
                    'waktu_mulai' => $jam_mulai[$key],
                    'waktu_selesai' => $jam_selesai[$key],
                    'pencapaian' => $pencapaian[$key]
                );
            }
        }

        if ($this->spj_perjalanan_dinas_model->save_lkl($data)) {
            $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', 'refresh_filter()');
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }

        echo json_encode($message);
    }


    public function get_umk() {
        $this->load->model('kota_model');
        $this->load->model('master_pegawai_model');
        $kode = $this->input->post('kode');
        $kode_umk = $this->input->post('kode_umk');
        //print_debug($kode_umk);
        $selected = $this->input->post('selected');

        $options = array(null => '--Pilih UMK--');

        if($kode_umk=='on'){
            $data = $this->kota_model->get_data();
            //print_debug($data->row());
            foreach ($data->result() as $value) {
                $options[$value->kd_kota] = $value->nama_kota;
            }
        }else{
            
        

        $query = $this->db->query("select count(*) as tot from hr_pegawai a inner join hr_kota b 
       on a.kd_wil_umk=b.kd_kota where a.kd_cabang_penempatan='$kode'");
        $tot=$query->row()->tot;
        if ($tot > 0) {

        if (!empty($kode)) {
            $data = $this->master_pegawai_model->get_umk(array('a.kd_cabang_penempatan' => $kode));
            //print_debug($data->row());
            foreach ($data->result() as $value) {
                $options[$value->kd_wil_umk] = $value->nama_kota;
            }
        }


        }else{

        if (!empty($kode)) {
            $data = $this->kota_model->get_data();
            //print_debug($data->row());
            foreach ($data->result() as $value) {
                $options[$value->kd_kota] = $value->nama_kota;
            }
        }



            
        }
        
}

        echo json_encode(hgenerator::array_to_option($options, $selected));
    }

}

/* End of file lembur.php */
/* Location: ./application/controllers/lembur.php */