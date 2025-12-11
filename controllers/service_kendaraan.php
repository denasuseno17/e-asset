<?php

/**
 * Description of lembur
 *
 * @author Dena Agus Suseno
 */
class service_kendaraan extends CI_Controller {

    private $class_name;
    private $limit = 10;
    private $is_sdm;
    private $nik_session;
    private $id_mapping_role;
    private $kd_roles;
    
    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);
        $this->db2 = $this->load->database('second', TRUE);
        // Protection
        hprotection::login();
        $this->access_right->check();
        $this->access_right->otoritas('view', true);
        $this->is_sdm = $this->access_right->get_role('data') == '1' ? false : true;
        $this->nik_session = $this->session->userdata('nik_session');
        $this->id_mapping_role = $this->session->userdata('id_mapping_role');

        $this->load->model('tools');
        $this->load->model('utility');
        // Global Model
        $this->load->model($this->class_name . '_model');
        $this->load->model('master_pegawai_model');
        $this->load->model('pengguna_model');
        $this->load->model('jenis_kendaraan_model');
        $this->load->model('merk_kendaraan_model');
        $this->load->model('type_kendaraan_model');
        $this->load->model('jenis_service_model');
        
        $this->attachment_path = FCPATH . 'file/foto/';

    }

    public function index() {

        $data['is_sdm'] = $this->is_sdm;
        //print_debug($this->is_sdm);
        $data['button_group'] = array();
        $data['print_group'] = array();
        $data['import_group'] = array();
        $data['export_group'] = array();
        $this->tools->getMenu('pegawai');

        $data['title'] = '<i class="icon-user"></i> Kendaraan';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');

        $data['button_group'] = array();
        if ($this->access_right->otoritas('add')) {
			$data['button_group'] = array(
				anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form(this.id)', 'data-source' => base_url($this->class_name . '/add')))
			);


        }

            //$data['button_group'][] = anchor(null, '<i class="icon-refresh"></i> Update Data', array('id' => 'button-pegawai-pokok', 'class' => 'btn yellow', 'title' => 'Data Pokok', 'onclick' => 'load_form(this.id)', 'data-source' => base_url('kendaraan/ambildatakendaraan/')));




        if ($this->access_right->otoritas('print')) {
            $base_url = base_url() . $this->class_name;
            $base_url_images = base_url() . 'images';
            $data['print_group'] = array(
                anchor(null, '<img src="' . $base_url_images . '/doc_pdf.png" />', array('id' => 'button-print-pdf', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak PDF', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/pdf')),
                anchor(null, '<img src="' . $base_url_images . '/doc_excel.png" />', array('id' => 'button-print-excel1', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak Excel', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/excel'))
            );
        }


        if ($this->access_right->otoritas('import')) {
            $base_url = base_url() . $this->class_name;
            $base_url_images = base_url() . 'images';
            
            $data['import_group'] = array(
                anchor(null, '<img src="' . $base_url_images . '/database_add.png" />', array('id' => 'button-print-import', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Import Data', 'onclick' => 'load_form(this.id)', 'data-source' => $base_url . '/import')),
            );
            $data['export_group'] = array(
                anchor(null, '<img src="' . $base_url_images . '/kenaikan_gaji.png" />', array('id' => 'button-print-excel2', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Export Data', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/export'))
               
            );


        }

        // Config untuk dropdown print, yang menggunakan icon (jQuery select2)
        $base_url = base_url() . $this->class_name;
        $base_url_images = base_url() . 'images';
        $data['dropdown_print_options'] = array(
            '' => array('title' => '-- Pilih Cetak Laporan --', 'icon' => ''),
            $base_url . '/pdf' => array('title' => 'Cetak PDF', 'icon' => $base_url_images . '/doc_pdf.png'),
            $base_url . '/excel' => array('title' => 'Cetak Excel', 'icon' => $base_url_images . '/doc_excel.png')
        );

        $this->load->model('jabatan_model');
        $this->load->model('unit_kerja_model');


        $data['kendaraan_source'] = base_url($this->class_name . '/search_kendaraan');
         
        $data['lokasikerja_options'] = $this->pengguna_model->options_lokasi();
        $data['merk_options'] = $this->merk_kendaraan_model->options();
        $data['type_options'] = $this->type_kendaraan_model->options();
        $data['type_source'] = base_url($this->class_name . '/get_type');
        $data['button_clear'] = array(
            anchor(null, '<i class="icon-refresh"></i> Reset Filter', array('id' => 'button-reset-filter', 'class' => 'btn white', 'title' => 'Reset Filter', 'onclick' => "reset_filter('#content_table', 1)")),
        );
        $this->access_right->activity_logs('view', 'Data Kendaraan');
        $this->load->view('template', $data);
    }


	function depan($number)
	{
		$number = abs($number);
		$nomor_depan = array("","Satu","Dua","Tiga","Empat","Lima","Enam","Tujuh","Delapan","Sembilan","Sepuluh","Sebelas");
		$depans = "";
		
		if($number<12){
			$depans = " ".$nomor_depan[$number];
		}
		else if($number<20){
			$depans = $this->depan($number-10)." Belas";
		}
		else if($number<100){
			$depans = $this->depan($number/10)." Puluh ".$this->depan($number%10);
		}
		else if($number<200){
			$depans = "Seratus ".$this->depan($number-100);
		}
		else if($number<1000){
			$depans = $this->depan($number/100)." Ratus ".$this->depan($number%100);
		}
		else if($number<2000){
			$depans = "Seribu ".$this->depan($number-1000);
		}
		else if($number<1000000){
			$depans = $this->depan($number/1000)." Ribu ".$this->depan($number%1000);
		}
		else if($number<1000000000){
			$depans = $this->depan($number/1000000)." Juta ".$this->depan($number%1000000);
		}
		else if($number<1000000000000){
			$depans = $this->depan($number/1000000000)." Milyar ".$this->depan($number%1000000000);
		}
		else{
			$depans = "Undefined";
		}
		return $depans;
	}

	function belakang($number)
	{
		$number = stristr($number,".");
		$nomor_belakang = array("Nol","Satu","Dua","Tiga","Empat","Lima","Enam","Tujuh","Delapan","Sembilan");

		$belakangs = "";
		$length = strlen($number);
		$i = 1;
		while($i<$length)
		{
			$get = substr($number,$i,1);
			$i++;
			$belakangs .= " ".$nomor_belakang[$get];
		}
		return $belakangs;
	}

 	function terbilang($number)
	{
		if (!is_numeric($number))
		{
			return false;
		}
		
		if($number<0)
		{
			$hasil = "Minus ".trim($this->depan($number));
		}
		else{
			$poin = trim($this->belakang($number));
			$hasil = trim($this->depan($number));
		}
   
		if($poin)
		{
			$hasil = $hasil." Koma ".$poin;
		}
		else{
			$hasil = $hasil;
		}
		return $hasil;  
	} 

  public function info_cuti($id='') {
        if ($this->access_right->otoritas('add')) {
            $this->load->model('referensi_cuti_model');

            $title = 'Informasi Jatah Cuti';
            $data['form_action'] = $this->class_name . '/proses';
            $data['pegawai_source'] = base_url('pegawai/search_pegawai');
            $data['ket_cuti_source'] = base_url($this->class_name . '/get_ket_cuti');

            $data['is_sdm'] = $this->is_sdm;
           // print_debug($this->kd_roles);


            $data['id'] = $id;
            if (!$this->is_sdm) {
            $data['is_sdm'] = false;
            $nik_session = $this->nik_session;

            $this->load->model('master_pegawai_model');
            $db = $this->master_pegawai_model->get_by_id($nik_session);
            if ($db->num_rows() > 0) {
                $row = $db->row();
                //print_debug($row);
                $data['default'] = $row;
            }
            }else{
                
                $db = $this->service_kendaraan_model->get_by_id($id);
                if ($db->num_rows() > 0) {
                    $row = $db->row();
                    $data['default'] = $row;
            }
            }
            $data['title'] = '<i class="icon-lightbulb"></i> ' . $title;

            $this->load->view($this->class_name . '/info', $data);
        } else {
            $this->access_right->redirect();
        }
    }



    public function get_type() {
       
        $kode = $this->input->post('kode');
        $selected = $this->input->post('selected');

        $options = array(null => '--Pilih Type--');

        if (!empty($kode)) {
            $data = $this->type_kendaraan_model->get_data(array('a.kd_merk' => $kode));
            foreach ($data->result() as $value) {
                $options[$value->kd_type] = $value->nama_type;
            }
        }

        echo json_encode(hgenerator::array_to_option($options, $selected));
    }

    public function get_ket_cuti() {

        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Jenis Cuti", 1, 1, "Jatah", 1, 1, "Sisa Cuti", 1, 1, "Status", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('nik' => 'center', 'jatah' => 'center', 'sisa' => 'center', 'status' => 'center', 'action' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->id = "approve_table";

        $table->model = $this->class_name . '_model->data_ket_cuti';
        $table->limit = $this->limit;
        $table->numbering = false;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }



    public function approval() {
        if ($this->access_right->otoritas('approve', true)) {
            $this->index(true);
        }
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array( "Kendaraan", 4, 1, "Service Kendaraan", 2, 1, "Aksi", 1, 2);
        $header[1] = array("Foto", 1, 2, "Nopol", 1, 2, "Jenis", 1, 2,"Pengguna", 1, 2,"Tanggal", 1, 2,"Nominal", 1, 2);
        $table->header = $header;
        $table->align = array('nik' => 'center', 'nilai' => 'center', 'tanggal_berlaku' => 'center', 'tanggal_akhir' => 'center', 'nominal' => 'right', 'nama_leave' => 'center', 'petugas_pengganti' => 'center', 'waktu_masuk' => 'center', 'waktu_pulang' => 'center', 'status' => 'center', 'aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->id = 'mytable';
        $table->model = 'service_kendaraan_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate_nominal($table);
       // $data['data_total'] = $this->pot_absen_backup_model->get_total();

        echo json_encode($data);
    }

    public function load_lembar_kerja($page = 0) {
        // print_debug($this->input->post('id'));
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array(
            "Hari", 2, 1,
            "Tanggal", 1, 2,
            "Jam Lembur", 2, 1,
            "Total Lembur", 1, 2,
            "Gaji", 1, 2,
            "In Charge", 1, 1,
            "Rincian Lembur (Jam)", 4, 1,
            "Amount", 1, 2,
            "Alasan Lembur", 1, 2
        );
        $header[1] = array(
            "Hari", 1, 1,
            "K/L", 1, 1,
            "Mulai", 1, 1,
            "Selesai", 1, 1,
            "Per Jam(Rp)", 1, 1,
            "Ke-I", 1, 1,
            "Ke-II & III", 1, 1,
            "Libur Biasa", 1, 1,
            "Libur Nasional", 1, 1
        );
        $table->header = $header;
        $table->align = array('hari' => 'center','kategori_lembur' => 'center', 'tanggal_lkl' => 'center', 'waktu_mulai' => 'center', 'waktu_selesai' => 'center', 'total_jam' => 'center', 'gapok' => 'right', 'perjam' => 'right', 'jam_ke1' => 'right', 'jam_ke2' => 'right', 'libur_biasa' => 'right', 'libur_nasional' => 'right', 'amount' => 'right');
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
            $title = 'Tambah Data Service';
            $data['pegawai_source'] = $this->class_name . '/search_pegawai';//base_url('pegawai/search_pegawai');
            $data['backup_source'] = $this->class_name . '/search_pegawai_backup';//base_url('pegawai/search_pegawai');
            $data['is_sdm'] = $this->is_sdm;
            $data['id'] = $id;
            $data['detail'] = array();
            $data['service_option'] = $this->jenis_service_model->options();

            $data['title'] = '<i class="icon-edit"></i> ' . $title;
            if ($id != '') {
                $title = 'Edit Data ';
                $data['form_action'] = $this->class_name . '/proses_edit';
                $db = $this->service_kendaraan_model->get_by_id($id);
                if ($db->num_rows() > 0) {
                    $row = $db->row();
                    //print_debug($row);
                    $data['default'] = $row;
                $this->load->view($this->class_name . '/form_edit', $data);                    
            
                }
            }else{
                $data['form_action'] = $this->class_name . '/proses';
                $this->load->view($this->class_name . '/form', $data);                
            }



                //$this->load->view($this->class_name . '/form', $data);

        } else {
            $this->access_right->redirect();
        }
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

    public function edit($id) {
        $this->add($id);
    }

  
    public function detail($id = '') {
        if (empty($id))
            $id = $this->input->post('id');
        $this->tambah_detail($id);
    }




    public function isi_lkl($id = '') {
        $data['title'] = 'Form Laporan Kerja Lembur';
        $data['form_action'] = $this->class_name . '/proses_lkl';
        $data['id'] = $id;

        $data['data_lkl'] = $this->service_kendaraan_model->get_data_lembar_kerja(array('permohonan_lembur_id' => $id), 'tanggal_lkl')->get();
      
        $this->load->view($this->class_name . '/form_lkl', $data);
    }

    public function cekCuti() {
        $this->form_validation->set_message('cekCuti', 'Jatah Cuti anda sudah habis.');
        $kd_leave = $this->input->post('kd_leave');
        $kd_cuti = $this->input->post('kd_leave');
        $nik = $this->input->post('nik_backup');
        $tahun = date('Y');
 
        if ($kd_cuti=='8'){
            $kd_cuti='4';
        }else if($kd_cuti=='30'){
            $kd_cuti='6';
        }else if($kd_cuti=='37'){
            $kd_cuti='10';
        }
        //print_debug($kd_cuti);
        $cekjatahcuti = $this->db->query("select * from hr_jatah_cuti where nik='$nik' and tahun='$tahun' and kd_cuti='$kd_cuti'");  
        $jatah='0';
        if ($cekjatahcuti->num_rows() > 0) {
        $jatahcuti = $this->db->query("select * from hr_jatah_cuti where nik='$nik' and tahun='$tahun' and kd_cuti='$kd_cuti'");  
        $jatah=$jatahcuti->row()->jatah;
        }
        //print_debug($jatah);
         if($kd_leave=='8' or $kd_leave=='30' or $kd_leave=='37'){
            
            $cek_cuti = $this->db->query("
            select sum(jml) as jml from (
            select  a.niks,count(a.niks) as jml from hr_pot_absen a LEFT JOIN hr_pegawai b on a.niks=b.nik
            where keterangan <>'' and a.kd_leave='$kd_leave'  and to_char(a.tanggal_absen,'yyyy')='$tahun' and a.niks='$nik'
            GROUP BY niks
            UNION
            select  a.nik,count(a.nik) as jml from hr_pot_absen a LEFT JOIN hr_pegawai b on a.nik=b.nik
            where keterangan is NULL and a.kd_leave='$kd_leave'  and to_char(a.tanggal_absen,'yyyy')='$tahun' and a.nik='$nik'
            GROUP BY a.nik order by jml desc ) ss "); 
            $jml_cuti = 0;
            if ($cek_cuti->num_rows() > 0) {
            $jmlcuti_query = $this->db->query("
            select sum(jml) as jml from (
            select  a.niks,count(a.niks) as jml from hr_pot_absen a LEFT JOIN hr_pegawai b on a.niks=b.nik
            where keterangan <>'' and a.kd_leave='$kd_leave'  and to_char(a.tanggal_absen,'yyyy')='$tahun' and a.niks='$nik'
            GROUP BY niks
            UNION
            select  a.nik,count(a.nik) as jml from hr_pot_absen a LEFT JOIN hr_pegawai b on a.nik=b.nik
            where keterangan is NULL and a.kd_leave='$kd_leave'  and to_char(a.tanggal_absen,'yyyy')='$tahun' and a.nik='$nik'
            GROUP BY a.nik order by jml desc ) ss ");  
            $jml_cuti=$jmlcuti_query->row()->jml;
            $sisacuti = $jatah-$jml_cuti;
//print_debug($sisacuti);
            if ($sisacuti <= 0) {
            
                $this->form_validation->set_message('cekCuti', 'Jatah Cuti anda sudah habis, Silahkan pilih Izin.');
                                    //print_debug($sisacuti);
                return FALSE;
            } else {
                
                return TRUE;
            }

            } else {
            return TRUE;
        
            }
                   
        }

    }


    public function cekBackup() {
        //print_debug('test');
        
        $nik = $this->input->post('nik');
        $tanggal_absen = hgenerator::switch_tanggal($this->input->post('tanggal_absen'));
        
        //print_debug($tanggal_absen);
        $cekbackup = $this->db->query("select * from hr_pot_absen where nik='$nik' and tanggal_absen='$tanggal_absen'");  
        if ($cekbackup->num_rows() > 0) {
            $this->form_validation->set_message('cekBackup', 'Ih kan sudah pernah di input');
            return FALSE;
        } else {
            return TRUE;
        }

    }





    public function cekBackupall() {
        //print_debug('test');
        
        $nik = $this->input->post('nik');
        $tanggal_lk = $this->input->post('tanggal_lk');
        if (is_array($tanggal_lk)) {
            foreach ($tanggal_lk as $a => $b) {
                $tanggal_absen= hgenerator::switch_tanggal($b);
    //print_debug($tanggal_absen);
                $cekbackup = $this->db->query("select * from hr_pot_absen where nik='$nik' and tanggal_absen='$tanggal_absen'");  
        
      
                if ($cekbackup->num_rows() > 0) {
                    
                    $this->form_validation->set_message('cekBackupall', 'Mohon maaf yang sebesar-besarnya, tanggal tersebut sudah tercatat');
                   
                    return FALSE;
                    } else {
                    return TRUE;
                    }
            
             }
             }
    
        } //lk
    // akhur
    
    


    public function proses() {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $this->form_validation->set_message('matches', '%s tidak lengkap');
            $this->form_validation->set_rules('nama', 'NPP & Nama', 'trim|required|matches[temp_nama]');
             $this->form_validation->set_rules('kd_leave', 'Jatah Cuti anda habis', 'required|callback_cekCuti');
            $this->form_validation->set_rules('tanggal_lk', 'Tanggal Backup', 'required|callback_cekBackupall');
     //print_debug('masuk pk');
                $st_bayar = $this->input->post('st_bayar');
                $opsi_rekening= $this->input->post('opsi_rekening');
               
                $this->form_validation->set_rules('opsi_rekening', 'Pilihan Transfer', 'required');
                if($opsi_rekening=='S'){
                    $this->form_validation->set_rules('nik', 'Tujuan Transfer', 'required');
                }else if($opsi_rekening=='K'){
                    $this->form_validation->set_rules('nik_transfer1', 'Tujuan Transfer', 'required');  
                }else{
                    $this->form_validation->set_rules('nik_transfer2', 'Tujuan Transfer', 'required');    
                }                    
                


            if ($this->form_validation->run()) {

                    $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                    $id = $this->input->post('id');

   
               



                    // Data lembar kerja
                    $tanggal_lk = $this->input->post('tanggal_lk');
                    $data = array();
                    if (is_array($tanggal_lk)) {
                        foreach ($tanggal_lk as $a => $b) {
                    
                    //print_debug($tanggal_lk);
                    $add_by = $this->nik_session;
                    $kd_leave = $this->input->post('kd_leave');
                    $nik = $this->input->post('nik');
                    $backup_manual = $this->input->post('backup_manual');
                    $tanggal_absen= hgenerator::switch_tanggal($b);
                    $ket_absen='-';
                    if (!empty($kd_leave)) {
                    $ket = $this->db->query("select * from hr_leave_management where kd_leave='$kd_leave'");  
                    $kode_leave=$ket->row()->kode_leave;
                    $status_backup=$ket->row()->status;
                    $ket_absen=$tanggal_absen.'_'.$kode_leave;
                    }


                $nik_transfer1 = $this->input->post('nik_transfer1');
                $nik_transfer2 = $this->input->post('nik_transfer2');
                $backup_manual = $this->input->post('backup_manual');
                $penempatan_backup = $this->input->post('penempatan_backup');
                $jns_pengguna = $this->input->post('jns_pengguna'); 
                  

                   
          
                  
                               
                if($opsi_rekening=='S'){
                    $nik_transfer=$nik;
                }else if($opsi_rekening=='K'){
                    $nik_transfer=$nik_transfer1;   
                }else{
                    $nik_transfer=$nik_transfer2;   
                }  


                    
                     if($backup_manual == '0') {
                    $nik_backup = $this->input->post('nik_backup_manual');
                    $niks='';
                      } else {
                     $nik_backup = $this->input->post('nama_backup');
                     $explode_nik = explode(' - ', $nik_backup);
                     $niks=$explode_nik[0];
                     }   
                     


                    $jenis_backup = $this->input->post('jenis_backup');

                    $cek = $this->db->query("select * from hr_ref_plafond_pegawai_backup where jenis_backup='$jenis_backup'");  
                    if ($cek->num_rows() > 0) {
                       $plafond_backup=$cek->row()->plafond;              
                    }




                $keterangan=$this->input->post('keterangan');
                 if($penempatan_backup == '1') {
                $kd_pengguna_backup = $this->input->post('select_cabang');
                $kd_cabang_backup = $this->input->post('select_cabang_pengguna');
                $kd_cabang_penempatan_backup = $this->input->post('lokasi_penempatan');
                $kd_jabatan_backup = $this->input->post('select_jabatan');
                $jenis_peg_backup = $this->input->post('jenis_peg');
                }else{

                $kd_pengguna_backup = $this->input->post('kd_cabang_backup');
                $kd_cabang_backup = $this->input->post('kd_cabang_pengguna_backup');
                $kd_cabang_penempatan_backup = $this->input->post('kd_cabang_penempatan_backup');
                $kd_jabatan_backup = $this->input->post('kd_jabatan_backup');
                $jenis_peg_backup = $this->input->post('jenis_peg_backup');
                    
                }

        $id_coa='0';
                    //print_Debug($kd_jabatan_backup);
                    $getcoa_backup = $this->db2->query("select * from hr_ref_jabatan where kd_jabatan='$kd_jabatan_backup'");  
                    $id_coa=$getcoa_backup->row()->id_coa; 
                    
                    if($status_backup=='T'){
                    $id_coa=$getcoa_backup->row()->id_coa;                        
                    }else{
                    $id_coa=$getcoa_backup->row()->id_coa2;                        
                    }
      

                      // Cek approvel
                    $kd_roles = $this->kd_roles;
                    //print_debug($kd_roles);
                    $next_apr = null;
                    $st_apr = 'T';

                    $this->load->model('jabatan_unit_kerja_model');
                    $data_approvel = $this->jabatan_unit_kerja_model->get_data(array('a.kd_role' => $kd_roles));

                    if ($data_approvel->num_rows() > 0) {
                        $next_apr = $data_approvel->row()->parent;
                    } else {
                        $st_apr = NULL;
                    }                   

                
                $is_edit = $this->input->post('is_edit');
                    if($is_edit == '1') {
                    //$plafond_backup=$plafond_backup;
                    $total_pinbuk = $this->input->post('nilai');
                   // print_debug($total_pinbuk); 
                    if ((!empty($total_pinbuk)) && (substr_count($total_pinbuk, '.') > 0))
                        $total_pinbuk = hgenerator::switch_number($this->input->post('nilai'));
                  //if ((!empty($total_pinbuk)) && ($total_pinbuk == '0,00'))
                    //    $total_pinbuk = 0;
                    $plafond_backup = $total_pinbuk;
                    
                    }else{
                    $plafond_backup=$plafond_backup;    
                    }
                    
            
                           $data = array(
                        'nik' => $nik,
                        'tanggal_absen' => hgenerator::switch_tanggal($b),
                        'kd_leave' => $kd_leave,
                        'ket_absen' => $ket_absen,
                        'nik_backup' => $nik_backup,
                        'backup_manual' => $backup_manual,
                        'niks' => $niks,
                        'add_by'=>$add_by,
                        'add_tgl'=> hgenerator::switch_tanggal($this->input->post('add_tgl')),//date('Y-m-d'),
                        'nominal' => $plafond_backup,
                        'jenis_backup' => $jenis_backup,
                        'beban_biaya' => $status_backup,
                        'kd_pengguna_backup' => $kd_pengguna_backup,
                        'kd_cabang_backup' => $kd_cabang_backup,
                        'kd_cabang_penempatan_backup' => $kd_cabang_penempatan_backup,
                        'kd_jabatan_backup' => $kd_jabatan_backup,
                        'penempatan_backup' => $penempatan_backup,
//                        'kd_pengguna' => $this->input->post('kd_pengguna'),
//                        'kd_cabang' => $this->input->post('kd_cabang_pengguna'),
//                        'kd_cabang_penempatan' => $this->input->post('kd_cabang_penempatan'),
//                        'kd_jabatan' => $this->input->post('kd_jabatan'),
                        'jenis_peg_backup' => $jenis_peg_backup,
                        'keterangan' => $keterangan,
                        'apr' => $st_apr,
                        'next_apr' => $next_apr,
                        'st_bayar' => $st_bayar,
                        'nik_transfer' => $nik_transfer,
                        'opsi_rekening' => $opsi_rekening,
                        'jns_pengguna' => $jns_pengguna,
                        'bulan_pot_gaji' => $this->input->post('periode_bulan'),
                        'tahun_pot_gaji' => $this->input->post('periode_tahun'),
                        'is_edit' => $is_edit,
                        'id_coa' => $id_coa                          
                            );



    

//print_Debug($data);


 
                    if ($id == '') {
                        if ($this->service_kendaraan_model->create($data)) {
                            $this->access_right->activity_logs('add', 'Service Kendaraan');
                            $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table_lembur');
                        }
                    } else {
                        $this->service_kendaraan_model->delete($id);
                        if ($this->service_kendaraan_model->revisi($data, $id)) {
                            $this->access_right->activity_logs('edit', 'Service Kendaraan');
                            $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table_lembur');
                        }
                    }
                  }
               }
## end looping

                
            } else {
                $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
            }
            echo json_encode($message);
        } else {
            $this->access_right->redirect();
        }
    }


    public function proses_edit() {
        
       // print_debug('sd');
       if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $this->form_validation->set_message('matches', '%s tidak lengkap');
            $this->form_validation->set_rules('nama', 'NPP & Nama', 'trim|required|matches[temp_nama]');
            //$this->form_validation->set_rules('periode_bulan', 'Bulan Pemotongan Gaji', 'required');
            //$this->form_validation->set_rules('periode_tahun', 'Tahun Pemotongan Gaji', 'required');
            $this->form_validation->set_rules('jns_pengguna', 'Jenis Pengguna', 'required');
            $this->form_validation->set_rules('jenis_backup', 'Jenis Backup', 'required');
            $this->form_validation->set_rules('st_bayar', 'Jenis Pembayaran', 'required');
            //$this->form_validation->set_rules('beban_biaya', 'Beban Biaya', 'required');
            $id = $this->input->post('id');
            if ($id == '') {
            $this->form_validation->set_rules('kd_leave', 'Jatah Cuti anda habis', 'required|callback_cekCuti');
            $this->form_validation->set_rules('tanggal_absen', 'Tanggal Backup', 'required|callback_cekBackup');
            }
            
                $st_bayar = $this->input->post('st_bayar');
                $opsi_rekening= $this->input->post('opsi_rekening');
               
                $this->form_validation->set_rules('opsi_rekening', 'Pilihan Transfer', 'required');
                if($opsi_rekening=='S'){
                    $this->form_validation->set_rules('nik', 'Tujuan Transfer', 'required');
                }else if($opsi_rekening=='K'){
                    $this->form_validation->set_rules('nik_transfer1', 'Tujuan Transfer', 'required');  
                }else{
                    $this->form_validation->set_rules('nik_transfer2', 'Tujuan Transfer', 'required');    
                }                    
          
                
               


            if ($this->form_validation->run()) {
                $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');


                $add_by = $this->nik_session;

                $nik = $this->input->post('nik');
                $nik_transfer1 = $this->input->post('nik_transfer1');
                $nik_transfer2 = $this->input->post('nik_transfer2');
                $backup_manual = $this->input->post('backup_manual');
                $penempatan_backup = $this->input->post('penempatan_backup');
                $st_bayar = $this->input->post('st_bayar');
                $opsi_rekening= $this->input->post('opsi_rekening');
                //$beban_biaya= $this->input->post('beban_biaya');
                $kd_leave = $this->input->post('kd_leave');
                

                
                if($opsi_rekening=='S'){
                    $nik_transfer=$nik;
                }else if($opsi_rekening=='K'){
                    $nik_transfer=$nik_transfer1;   
                }else{
                    $nik_transfer=$nik_transfer2;   
                }

                if($backup_manual == '0') {
                    $nik_backup = $this->input->post('nik_backup_manual');
                    $niks='';
                    } else {
                     $nik_backup = $this->input->post('nama_backup');
                     $explode_nik = explode(' - ', $nik_backup);
                     $niks=$explode_nik[0];
                     
                }                
                
                
                
                
                $kd_jabatan = $this->input->post('kd_jabatan');
                


                $kd_pengguna = $this->input->post('kd_pengguna');

                $jns_pengguna = $this->input->post('jns_pengguna');
                
                $kd_cabang = $this->input->post('kd_cabang_pengguna');
                //print_debug($kd_cabang);
                $kd_cabang_penempatan = $this->input->post('kd_cabang_penempatan');
                $tanggal_absen = $this->input->post('tanggal_absen');
                $kd_leave = $this->input->post('kd_leave');
                
                $jenis_backup = $this->input->post('jenis_backup');
                //$id_coa = $this->input->post('id_coa');
                $keterangan=$this->input->post('keterangan');
                //print_Debug($kd_leave);



                    $cek = $this->db->query("select * from hr_ref_plafond_pegawai_backup where jenis_backup='$jenis_backup'");  
                    if ($cek->num_rows() > 0) {
                       $plafond_backup=$cek->row()->plafond;              
                    }


                 if($penempatan_backup == '1') {
                $kd_pengguna_backup = $this->input->post('select_cabang');
                $kd_cabang_backup = $this->input->post('select_cabang_pengguna');
                $kd_cabang_penempatan_backup = $this->input->post('lokasi_penempatan');
                $kd_jabatan_backup = $this->input->post('select_jabatan');
                $jenis_peg_backup = $this->input->post('jenis_peg');
                }else{

                $kd_pengguna_backup = $this->input->post('kd_cabang_backup');
                $kd_cabang_backup = $this->input->post('kd_cabang_pengguna_backup');
                $kd_cabang_penempatan_backup = $this->input->post('kd_cabang_penempatan_backup');
                $kd_jabatan_backup = $this->input->post('kd_jabatan_backup');
                $jenis_peg_backup = $this->input->post('jenis_peg_backup');
                    
                }



                
                $ket_absen='-';
                if (!empty($kd_leave)) {
                $ket = $this->db->query("select kode_leave from hr_leave_management where kd_leave='$kd_leave'");  
                $ket=$ket->row()->kode_leave;
                
                $ket_absen=$tanggal_absen.'_'.$ket;
                 }   

       
                    if (!empty($kd_leave)) {
                    $ket = $this->db->query("select * from hr_leave_management where kd_leave='$kd_leave'");  
                    $kode_leave=$ket->row()->kode_leave;
                    $status_backup=$ket->row()->status;
                    $ket_absen=$tanggal_absen.'_'.$kode_leave;
                    }


        $id_coa='0';
                    
                    $getcoa_backup = $this->db2->query("select * from hr_ref_jabatan where kd_jabatan='$kd_jabatan_backup'");  
                    if($status_backup=='T'){
                    $id_coa=$getcoa_backup->row()->id_coa;                        
                    }else{
                    $id_coa=$getcoa_backup->row()->id_coa2;                        
                    }





                    // Cek approvel
                    $kd_roles = $this->kd_roles;
                    //print_debug($kd_roles);
                    $next_apr = null;
                    $st_apr = 'T';

                    $this->load->model('jabatan_unit_kerja_model');
                    $data_approvel = $this->jabatan_unit_kerja_model->get_data(array('a.kd_role' => $kd_roles));

                    if ($data_approvel->num_rows() > 0) {
                        $next_apr = $data_approvel->row()->parent;
                    } else {
                        $st_apr = NULL;
                    }

    
                $is_edit = $this->input->post('is_edit');
                    if($is_edit == '1') {
                    //$plafond_backup=$plafond_backup;
                    $total_pinbuk = $this->input->post('nilai');
                   // print_debug($total_pinbuk); 
                    if ((!empty($total_pinbuk)) && (substr_count($total_pinbuk, '.') > 0))
                        $total_pinbuk = hgenerator::switch_number($this->input->post('nilai'));
                  //if ((!empty($total_pinbuk)) && ($total_pinbuk == '0,00'))
                    //    $total_pinbuk = 0;
                    $plafond_backup = $total_pinbuk;
                    //print_Debug($plafond_backup);
                    
                    }else{
                    $plafond_backup=$plafond_backup;    
                    }
                    
                    //$id_coa='0';
 
                    
                    //print_debug($id_coa);
                    
                $data = array(
                    'nik' => $nik,
                    'tanggal_absen' => hgenerator::switch_tanggal($this->input->post('tanggal_absen')),
                    'kd_leave' => $kd_leave,
                    'ket_absen' => $ket_absen,
                    'nik_backup' => $nik_backup,
                    'backup_manual' => $backup_manual,
                    'niks' => $niks,
                    'add_by'=>$add_by,
                    'add_tgl'=> hgenerator::switch_tanggal($this->input->post('add_tgl')),//date('Y-m-d'),
                    'nominal' => $plafond_backup,
                    'jenis_backup' => $jenis_backup,
                    'beban_biaya' => $status_backup,
                    //'waktu_masuk' => $mulai_kerja,
                    //'waktu_pulang' => $selesai_kerja,
                    'kd_pengguna_backup' => $kd_pengguna_backup,
                    'kd_cabang_backup' => $kd_cabang_backup,
                    'kd_cabang_penempatan_backup' => $kd_cabang_penempatan_backup,
                    'kd_jabatan_backup' => $kd_jabatan_backup,
                    'penempatan_backup' => $penempatan_backup,
                    'kd_pengguna' => $this->input->post('kd_pengguna'),
                    'kd_cabang' => $this->input->post('kd_cabang_pengguna'),
                    'kd_cabang_penempatan' => $this->input->post('kd_cabang_penempatan'),
                    'kd_jabatan' => $this->input->post('kd_jabatan'),
                    'penempatan_backup' => $penempatan_backup,
                    //'kd_wil_umk' => $kd_wil_umk,
                    'jenis_peg_backup' => $jenis_peg_backup,
                    'keterangan' => $keterangan,
                    'apr' => $st_apr,
                    'next_apr' => $next_apr,
                    'st_bayar' => $st_bayar,
                    'nik_transfer' => $nik_transfer,
                    'opsi_rekening' => $opsi_rekening,
                    'jns_pengguna' => $jns_pengguna,
                    'bulan_pot_gaji' => $this->input->post('periode_bulan'),
                    'tahun_pot_gaji' => $this->input->post('periode_tahun'),
                    'is_edit' => $is_edit,
                    'id_coa' => $id_coa                      
                );
                //  print_debug($data);

                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */

                if ($id == '') {
                    if ($this->service_kendaraan_model->create($data)) {
                        $this->access_right->activity_logs('add', 'Pembayaran Pegawai Backup');
                        $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table_lembur');
                    }
                } else {
                    if ($this->service_kendaraan_model->update($data, $id)) {
                        $this->access_right->activity_logs('edit', 'Pembayaran Pegawai Backup');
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
                        if ($this->service_kendaraan_model->create($data, $data_lembar_kerja)) {
                            $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table_lembur');
                        }
                    } else {
                        $this->service_kendaraan_model->delete($id);
                        if ($this->service_kendaraan_model->revisi($data, $id, $data_lembar_kerja)) {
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
                        if ($this->service_kendaraan_model->create($data, $data_lembar_kerja)) {
                            $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table_lembur');
                        }
                    } else {
                        $db = $this->service_kendaraan_model->get_by_id($id)->row();
                        $data['ref_id'] = $id;

                        if ($this->service_kendaraan_model->revisi($data, $id, $data_lembar_kerja)) {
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
                                $histrory_approvel = $this->service_kendaraan_model->get_history_apr_by_id($tracking);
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
                                $histrory_approvel = $this->service_kendaraan_model->get_history_apr_by_id($tracking);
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
                    $data_lembur = $this->service_kendaraan_model->get_by_id($id);
                    if ($data_lembur->num_rows()) {
                        $service_kendaraan = $data_lembur->row();

                        $current_step = $service_kendaraan->next_step;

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

                        if ($this->service_kendaraan_model->save_approve($data, $id, $data_approvel)) {
                            $message = array(true, 'Proses Berhasil', 'Proses approve berhasil.', '#content_table_lembur_approve');

                            $db = $this->service_kendaraan_model->get_by_id($id)->row();
                            $keterangan = 'Pengajuan service_kendaraan <b>' . $db->nama . '</b> tanggal ';
                            $keterangan .= date('d-m-Y H:i:s', strtotime($db->lembur_mulai)) . ' s/d ' . date('d-m-Y H:i:s', strtotime($db->lembur_selesai));
                            $keterangan .= ' ' . hgenerator::statu_approve($temp_appr);

                            // Loping history
                            $data_history = $this->service_kendaraan_model->get_data_history_apr(array('a.permohonan_lembur_id' => $id, 'a.nik <>' => $this->nik_session));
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
            if ($this->service_kendaraan_model->delete($id)) {
                $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table_lembur');
            }
            echo json_encode($message);
        }
    }

    public function cancel($id) {
        if ($this->access_right->otoritas('edit', true)) {
            $message = array(false, 'Proses gagal', 'Proses pembatalan data service_kendaraan gagal.', '');
            if ($this->service_kendaraan_model->update(array('st_apr' => 'C'), $id)) {

                $this->load->model('absensi_model');
                $db = $this->service_kendaraan_model->get_by_id($id)->row();
                $this->absensi_model->update_by_date_nik(array('uang_lembur' => 0), $db->nik, $db->lembur_mulai, $db->lembur_selesai);

                $message = array(true, 'Proses Berhasil', 'Proses pembatalan data service_kendaraan berhasil.', '#content_table_lembur');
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

            $pdf->kode_laporan('service_kendaraan');


            //$header[0] = array("NPP", 1, 1, "Nama", 1, 1, "Jabatan", 1, 1, "Area", 1, 1, "Unit Kerja", 1, 1, "Tanggal", 1, 1, "Keterangan", 1, 1, "Status", 1, 1);
        $header[0] = array(
            "No", 1, 2,
            "Overtime", 2, 1,
            "Jam Lembur", 2, 1,
            "Total Lembur", 1, 2,
            "Hari", 2, 1,
            "No Induk", 1, 2,
            "Nama", 1, 2,
            "Jabatan", 1, 2,
            "Gaji", 1, 2,
            "In Charge", 1, 1,
            "Rincian Lembur (Jam)", 2, 1,
            "Amount", 1, 2,
            "Penempatan", 1, 2
        );
        $header[1] = array(
            "Tanggal", 1, 1,
            "Uraian", 1, 1,
            "Mulai", 1, 1,
            "Selesai", 1, 1,
            "Hari", 1, 1,
            "K/L", 1, 1,
            "Per Jam(Rp)", 1, 1,
            "Ke-I", 1, 1,
            "Ke-II & III", 1, 1
        );


            $table->header = $header;
            $table->align = array('nik' => 'center','hari' => 'center','kategori_lembur' => 'center', 'tanggal' => 'center', 'waktu_mulai' => 'center', 'waktu_selesai' => 'center', 'total_jam' => 'center', 'gapok' => 'right', 'perjam' => 'right', 'jam_ke1' => 'right', 'jam_ke2' => 'right', 'amount' => 'right');
            $table->style = "table";
            $table->numbering = false;
            $table->kolom = 6;

            $table->model = 'service_kendaraan_model->data_table_report';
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
            $data_lembur = $this->service_kendaraan_model->get_by_id($id);

            if ($data_lembur->num_rows() > 0) {
                $service_kendaraan = $data_lembur->row();

                $persetujuan_lembur = $this->service_kendaraan_model->get_data_history_apr(array('a.permohonan_lembur_id' => $service_kendaraan->permohonan_lembur_id));
                $pejabat = array();
                foreach ($persetujuan_lembur->result() as $value) {
                    $pejabat[$value->step] = $value;
                }

                $this->load->model('parameter_model');
                $parameter = $this->parameter_model->get();

                $pdf->judul($service_kendaraan->nama_cabang . '<br>SURAT PERINTAH KERJA LEMBUR');

                $isi_surat = '<br><br><br>';
                $isi_surat .= '<div class="font1">Berdasarkan ' . $service_kendaraan->keterangan . ', maka diperintahkan kepada :</div>';
                $isi_surat .= '<table class="font1">';
                $isi_surat .= '     <tr>';
                $isi_surat .= '         <td style="width:100px;">Nama</td>';
                $isi_surat .= '         <td>: ' . $service_kendaraan->nama . '</td>';
                $isi_surat .= '     </tr>';
                $isi_surat .= '     <tr>';
                $isi_surat .= '         <td>Jabatan</td>';
                $isi_surat .= '         <td>: ' . $service_kendaraan->nama_jabatan . '</td>';
                $isi_surat .= '     </tr>';
                $isi_surat .= '</table>';
                $isi_surat .= '<div class="font1">Untuk melaksanakan kerja service_kendaraan pada :</div>';
                $isi_surat .= '<table class="font1">';
                $isi_surat .= '     <tr>';
                $isi_surat .= '         <td style="width:100px;">Tanggal</td>';

                $tgl_lembur = hgenerator::switch_tanggal($service_kendaraan->lembur_mulai, 1) . ' s.d. ' . hgenerator::switch_tanggal($service_kendaraan->lembur_selesai, 1);
                if ($service_kendaraan->lembur_mulai == $service_kendaraan->lembur_selesai) {
                    $tgl_lembur = hgenerator::switch_tanggal($service_kendaraan->lembur_mulai, 1);
                }

                $isi_surat .= '         <td>: ' . $tgl_lembur . '</td>';
                $isi_surat .= '     </tr>';
                $isi_surat .= '     <tr>';
                $isi_surat .= '         <td>Lama Lembur</td>';

                $lama_lembur = hgenerator::datetime_diff('h', date('Y-m-d') . ' ' . $service_kendaraan->jam_selesai, date('Y-m-d') . ' ' . $service_kendaraan->jam_mulai);

                $isi_surat .= '         <td>: ' . $lama_lembur . ' Jam (pukul ' . $service_kendaraan->jam_mulai . ' - pukul ' . $service_kendaraan->jam_selesai . ')</td>';
                $isi_surat .= '     </tr>';
                $isi_surat .= '     <tr>';
                $isi_surat .= '         <td>Pekerjaan</td>';
                $isi_surat .= '         <td>: ' . $service_kendaraan->pekerjaan . '</td>';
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
                $isi_surat .= '     <td align="center"><u>' . $service_kendaraan->nama . '</u></td>';
                $isi_surat .= ' </tr>';
                $isi_surat .= '</table>';

                $isi_surat .= '<br><br>';
                $isi_surat .= '<div class="font1 bold">KEPUTUSAN ' . (!empty($pejabat[3]->nama_jabatan) ? strtoupper($pejabat[3]->nama_jabatan) : '') . '</div>';
                $isi_surat .= '<div class="font1">' . hgenerator::statu_approve($service_kendaraan->st_apr) . ' :</div>';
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
            $data_lembur = $this->service_kendaraan_model->get_by_id($id);

            if ($data_lembur->num_rows() > 0) {
                $service_kendaraan = $data_lembur->row();

                $persetujuan_lembur = $this->service_kendaraan_model->get_data_history_apr(array('a.permohonan_lembur_id' => $service_kendaraan->permohonan_lembur_id));
                $pejabat = array();
                foreach ($persetujuan_lembur->result() as $value) {
                    $pejabat[$value->step] = $value;
                }


                $this->load->model('parameter_model');
                $parameter = $this->parameter_model->get();

                $pdf->judul($service_kendaraan->nama_cabang . '<br>LEMBAR KERJA LEMBUR');

                $isi_surat = '<br><br><br>';
                $isi_surat .= '<table class="font1">';
                $isi_surat .= '     <tr>';
                $isi_surat .= '         <td style="width:100px;">Nama</td>';
                $isi_surat .= '         <td>: ' . $service_kendaraan->nama . '</td>';
                $isi_surat .= '     </tr>';
                $isi_surat .= '     <tr>';
                $isi_surat .= '         <td>Jabatan</td>';
                $isi_surat .= '         <td>: ' . $service_kendaraan->nama_jabatan . '</td>';
                $isi_surat .= '     </tr>';
                $isi_surat .= '     <tr>';
                $isi_surat .= '         <td>Unit Kerja</td>';
                $isi_surat .= '         <td>: ' . $service_kendaraan->nama_unit_kerja . '</td>';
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
                $isi_surat .= '     <td><u>' . $service_kendaraan->nama . '</u></td>';
                $isi_surat .= '     <td><u>' . (!empty($pejabat[2]->nama) ? strtoupper($pejabat[2]->nama) : '') . '</u></td>';
                $isi_surat .= '     <td><u>' . (!empty($pejabat[3]->nama) ? strtoupper($pejabat[3]->nama) : '') . '</u></td>';
                $isi_surat .= ' </tr>';
                $isi_surat .= ' <tr>';
                $isi_surat .= '     <td>Tanggal : ' . hgenerator::switch_tanggal($service_kendaraan->add_tgl, 1) . '</td>';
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
            $isi_surat = '<br><div class="font1">Telah dilaksanakan service_kendaraan pada :</div>';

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


    public function rekap_excel() {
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
        $explode_tanggal1 = explode('-', $range1x);
        $now_date = $explode_tanggal1[0];
        $bln = $explode_tanggal1[1];
        $range2 = $this->input->post('range2');
        $range2x = date('d-m-Y', strtotime($range2));
        $explode_tanggal2 = explode('-', $range2x);
        $last_date = $explode_tanggal2[0];        
        // print_debug($bln); 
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
            $condition['a.add_tgl >= '] = hgenerator::switch_tanggal($range1);
        }
        if (!empty($range2)) {
            $condition['a.add_tgl <= '] = date('Y-m-d', strtotime(hgenerator::switch_tanggal($range2)));
        }


        if (!empty($select_cabang)){                              
            $where_backup="and kd_pengguna_backup='$select_cabang'"; 
            $where ="and kd_wilayah='$select_cabang'";   

        $pengguna = $this->db->query("select nama_pengguna from hr_pengguna where kd_pengguna='$select_cabang'");
        $nm_pengguna=$pengguna->row()->nama_pengguna;               
        }


        if (!empty($select_cabang_pengguna)){                              
            $where_backup="and kd_cabang_backup='$select_cabang_pengguna'"; 
            $where ="and kd_cabang='$select_cabang_pengguna'";   
              
        }

        if (!empty($select_cabang_penempatan)){                              
            $where_backup ="and kd_cabang_penempatan_backup='$select_cabang_penempatan'"; 
            $where ="and kd_cabang_penempatan='$select_cabang_penempatan'";   

            
        }

        if (!empty($select_jabatan)){                              
            $where_backup="and kd_jabatan_backup='$select_jabatan'"; 
            $where ="and kd_jabatan='$select_jabatan'";   

               
        }

            //print_debug($condition);
        if ($this->form_validation->run()) {
        $this->load->library('excel');
		$this->excel->setActiveSheetIndex(0);
		$this->excel->getActiveSheet()->setTitle('Rekap Overtime(Lembur)');
        $this->excel->getActiveSheet()->getSheetView()->setZoomScale(70);
        $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
        $this->excel->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_LEGAL);
        $this->excel->getActiveSheet()->getPageSetup()->setFitToPage(false);
        $this->excel->getActiveSheet()->getPageSetup()->setScale(60);
        $this->excel->getActiveSheet()->freezePane('A7');
        $this->excel->getActiveSheet()->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(5,6);
        $this->excel->getActiveSheet()->getRowDimension('5')->setRowHeight(25);
        $this->excel->getActiveSheet()->getRowDimension('6')->setRowHeight(40); 

        $styleJudul = array(
        'font'  => array(
            'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 14,
            'name'  => 'Arial'
        ));  

        $styleHeader = array(
        'font'  => array(
            'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 10,
            'name'  => 'Times New Roman'
        ));

        $styleIsi = array(
        'font'  => array(
            //'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 9,
            'name'  => 'Times New Roman'
        ));


        $styleFooter = array(
        'font'  => array(
        'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 10,
            'name'  => 'Times New Roman'
        ));
 
         $stylefill1 = array(
            'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => '81F7F3')
            )
        );

         $stylefill2 = array(
            'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => '088A08')
            )
        );


         $stylefill3 = array(
            'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => 'FFBF00')
            )
        ); 



         $stylefill4 = array(
            'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => '01A9DB')
            )
        );


         $stylefill5 = array(
            'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => 'F78181')
            )
        );


        $cell ='G';
        $kolom=7;
        $kolom_merge=6;
        $kolom_all=6;
        $kolom_merge=$last_date+$kolom_merge;
        $kolom_all=$last_date+$kolom_all;
        

       
        $cell_bln = hgenerator::$kolom_options[$kolom_merge];
        $cell_all = hgenerator::$kolom_options[$kolom_all];
        //print_debug($cell_all);



        $this->excel->getActiveSheet()->mergeCells('A1:'.$cell_bln.'1');
        $this->excel->getActiveSheet()->mergeCells('A2:'.$cell_bln.'2'); 
        $this->excel->getActiveSheet()->mergeCells('A3:'.$cell_bln.'3');
        $this->excel->getActiveSheet()->mergeCells('A4:'.$cell_bln.'4');


               
        $this->excel->getActiveSheet()->mergeCells('A6:A7');      
        $this->excel->getActiveSheet()->mergeCells('B6:B7');
        $this->excel->getActiveSheet()->mergeCells('C6:C7');        
        $this->excel->getActiveSheet()->mergeCells('D6:D7');
        $this->excel->getActiveSheet()->mergeCells('E6:E7');        
        $this->excel->getActiveSheet()->mergeCells('F6:F7');        

        $this->excel->getActiveSheet()->getStyle('A1:'.$cell_all.'1')->applyFromArray($styleJudul);
        $this->excel->getActiveSheet()->getStyle('A6:'.$cell_all.'7')->applyFromArray($styleHeader);

        $this->excel->getActiveSheet()->getStyle('A1:E4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $this->excel->getActiveSheet()->getStyle('A6:'.$cell_all.'7')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A6:'.$cell_all.'7')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A6:'.$cell_all.'7')->getAlignment()->setWrapText(true);
        $this->excel->getActiveSheet()->getStyle('A6:'.$cell_all.'7')->getBorders()->getOutline()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
        $this->excel->getActiveSheet()->getStyle('A6:'.$cell_all.'7')->getBorders()->getInside()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(10);
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(25);
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(25);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(25);

        
 
                       
        $this->excel->getActiveSheet()->setCellValue('A1', 'REKAP DATA LEMBUR' ); 
        $this->excel->getActiveSheet()->setCellValue('A2', $nm_pengguna); 
        $this->excel->getActiveSheet()->setCellValue('A3', 'PT. ARTDECO SEJAHTERA ABADI' ); 
        $this->excel->getActiveSheet()->setCellValue('A4', 'PERIODE ' . $range1x .' s/d ' . $range2x);

 
        $this->excel->getActiveSheet()->setCellValue('A6', 'NO');
        $this->excel->getActiveSheet()->setCellValue('B6', 'NAMA');
        $this->excel->getActiveSheet()->setCellValue('C6', 'PENGGUNA');
        $this->excel->getActiveSheet()->setCellValue('D6', 'CABANG');
        $this->excel->getActiveSheet()->setCellValue('E6', 'PENEMPATAN');
        $this->excel->getActiveSheet()->setCellValue('F6', 'JABATAN');



        


         //print_debug($cell.'6:'.$cell_bln.'6');
        $this->excel->getActiveSheet()->setCellValue($cell.'6',hgenerator::bulancaps_options(trim($bln)));
        $this->excel->getActiveSheet()->mergeCells($cell.'6:'.$cell_bln.'6'); 


        // print_debug($number);
        // $now_date = $explode_tgl_satu;
         //$last_date = $number;



        //print_debug($last_date); 
        while ($now_date <= $last_date) {
            $cell = hgenerator::$kolom_options[$kolom];
            $this->excel->getActiveSheet()->setCellValue($cell.'7', $now_date); 
            $now_date++;
            $kolom++;
		}

         $cell = hgenerator::$kolom_options[$kolom];
         //print_debug($condition);

         $this->db->select("a.add_tgl,b.kd_wilayah,a.nik, b.nama,d.nama_pengguna, e.nama_cabang, g.nama_jabatan, f.nama_cabang_penempatan   
            FROM hr_permohonan_lembur a LEFT JOIN hr_pegawai b ON a.nik::text = b.nik::text 
            LEFT JOIN hr_lembar_kerja_lembur c ON c.permohonan_lembur_id::text = a.permohonan_lembur_id::text
            LEFT JOIN hr_pengguna d ON d.kd_pengguna::text = b.kd_wilayah::text
            LEFT JOIN hr_ref_cabang e ON e.kd_cabang::text = b.kd_cabang::text
            LEFT JOIN hr_ref_cabang_penempatan f ON f.kd_cabang_penempatan::text = b.kd_cabang_penempatan::text
            LEFT JOIN hr_ref_jabatan g ON g.kd_jabatan::text = b.kd_jabatan::text");
        $this->db->where_condition($condition);
        $this->db->group_by('a.add_tgl,b.kd_wilayah,a.nik, b.nama,d.nama_pengguna, e.nama_cabang, g.nama_jabatan, f.nama_cabang_penempatan');
        $this->db->order_by('e.nama_cabang,f.nama_cabang_penempatan, g.nama_jabatan');
        $hasil =$this->db->get();
         //print_debug($hasil);
                     
            
        $row=7;
        $no=1;
      
        
        foreach ($hasil->result() as $item_utama)
        {       

           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.$cell_all.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
       	   $this->excel->getActiveSheet()->getStyle('A'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
       	   $this->excel->getActiveSheet()->getStyle('B'.$row.':'.'D'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.$cell_all.$row)->getAlignment()->setWrapText(true);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.$cell_all.$row)->applyFromArray($styleIsi);  
        
           $nik = $item_utama->nik;
           //print_debug($nik);
            


           $this->excel->getActiveSheet()->setCellValue('A'.$row, $no);
           $this->excel->getActiveSheet()->setCellValue('B'.$row, strtoupper($item_utama->nama));
           $this->excel->getActiveSheet()->setCellValue('C'.$row, strtoupper($item_utama->nama_pengguna));
           $this->excel->getActiveSheet()->setCellValue('D'.$row, strtoupper($item_utama->nama_cabang));
           $this->excel->getActiveSheet()->setCellValue('E'.$row, strtoupper($item_utama->nama_cabang_penempatan));
           $this->excel->getActiveSheet()->setCellValue('F'.$row, strtoupper($item_utama->nama_jabatan));    

 
    
        $now_date = $explode_tanggal1[0];
        $last_date = $explode_tanggal2[0];   
 
         //print_debug($now_date);
         $kolom_isi = 7; 
         
          while ($now_date <= $last_date) {
            $cell_isi = hgenerator::$kolom_options[$kolom_isi];
            if (strlen($now_date)==1) $now_date='0'.$now_date; 
            
            
            $sql="select b.kode_leave from hr_pot_absen a left join hr_leave_management b 
                            on a.kd_leave=b.kd_leave where niks='$nik' and 
                            to_char(tanggal_absen,'dd')='$now_date' and
                            to_char(tanggal_absen,'mm')='$bln' and 
                            to_char(tanggal_absen,'yyyy')='$thn'
                            and (b.kode_leave='S+' OR b.kode_leave='S' or b.kode_leave='I' OR b.kode_leave='A' or b.kode_leave='C') and a.keterangan='Back Up'
                  union
                  select b.kode_leave from hr_pot_absen a left join hr_leave_management b 
                            on a.kd_leave=b.kd_leave where nik='$nik' and 
                            to_char(tanggal_absen,'dd')='$now_date' and
                            to_char(tanggal_absen,'mm')='$bln' and 
                            to_char(tanggal_absen,'yyyy')='$thn'
                            and (b.kode_leave='S+' OR b.kode_leave='S' or b.kode_leave='I' OR b.kode_leave='A' or b.kode_leave='C' and a.keterangan is null)
                  ";
            $query = $this->db->query($sql); 
                
                
   
      
               
                foreach ($query->result() as $item)
                {    

                $ket_absen = $item->kode_leave;
                if($ket_absen=='S+'){
                    $this->excel->getActiveSheet()->getStyle($cell_isi.$row)->applyFromArray($stylefill1);
                }else if ($ket_absen=='I') {
                    $this->excel->getActiveSheet()->getStyle($cell_isi.$row)->applyFromArray($stylefill2);
                }else if ($ket_absen=='C') {
                    $this->excel->getActiveSheet()->getStyle($cell_isi.$row)->applyFromArray($stylefill3);
                }else if ($ket_absen=='S') {
                    $this->excel->getActiveSheet()->getStyle($cell_isi.$row)->applyFromArray($stylefill4);
                }else if ($ket_absen=='A') {
                    $this->excel->getActiveSheet()->getStyle($cell_isi.$row)->applyFromArray($stylefill5);
                }   
                
                

       	        $this->excel->getActiveSheet()->getStyle($cell_isi.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                $this->excel->getActiveSheet()->setCellValue($cell_isi.$row, $ket_absen);
                }  

            $now_date++;
            $kolom_isi++;
		}
 
                                      
                $no++;
        	$row++;

            

            
        }
        
        $row=$row;


        $filename='rekap_lembur.xls';
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'.$filename.'"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');      
        
        }
    
    
    }
    public function excel() {
        
     $this->load->library('excel');
		$this->excel->setActiveSheetIndex(0);
		$this->excel->getActiveSheet()->setTitle('Rekap bayar back up');
        $this->excel->getActiveSheet()->getSheetView()->setZoomScale(100);  
        $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
        $this->excel->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_LEGAL);
        $this->excel->getActiveSheet()->getPageSetup()->setFitToPage(false);
        $this->excel->getActiveSheet()->getPageSetup()->setScale(75);
        $this->excel->getActiveSheet()->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(5,5);
                
        $txtnik = $this->input->post('txtnik');
        $txtnik =  str_replace("'","''",$txtnik);
        $explode_nik = explode(' - ', $txtnik);
        $nik_aja = $explode_nik[0];


        $txtnik_pengganti = $this->input->post('txtnik_pengganti');
        $txtnik_pengganti =  str_replace("'","''",$txtnik_pengganti);
        $explode_nik_pengganti = explode(' - ', $txtnik_pengganti);
        $nik_pengganti = $explode_nik_pengganti[0];


        $select_nama = $this->input->post('select_nama');
        $select_cabang = $this->input->post('select_cabang');
        $select_cabang_pengguna = $this->input->post('select_cabang_pengguna');
        $select_cabang_penempatan = $this->input->post('select_cabang_penempatan');
        $select_jabatan = $this->input->post('select_jabatan');
        
        $tgl = date('Y-m-d');
        $bulan= date('m');

//        $select_bulan = $this->input->post('periode_bulan');
//        $select_bulan =!empty($select_bulan) ? $select_bulan : $bln ;
//        $select_tahun = $this->input->post('periode_tahun');
//        $select_tahun =!empty($select_tahun) ? $select_tahun : date('Y') ;
        $kd_leave = $this->input->post('kd_leave');
        $st_bayar = $this->input->post('st_bayar');
        $jns_pengguna= $this->input->post('jns_pengguna');
        


        $periode_minggu= $this->input->post('periode_minggu');
        if (!empty($periode_minggu)){
        $periode_minggu= $this->input->post('periode_minggu');            
       //print_debug($periode_minggu);
        }else{
        $periode_minggu='1';    
        }

        $range1 = hgenerator::switch_tanggal($this->input->post('range1'));
        $range1 =!empty($range1) ? $range1 : $tgl ;
        
        $explode_tgl1 = explode('-', $range1);
        $bln = $explode_tgl1[1];
        //print_debug($explode_tgl1);
        $thn = $explode_tgl1[0];

        $explode_tgl_satu = $explode_tgl1[2];
        $range2 = hgenerator::switch_tanggal($this->input->post('range2'));
        $range2 =!empty($range2) ? $range2 : $tgl ;
        $explode_tgl2 = explode('-', $range2);
        $explode_tgl_dua = $explode_tgl2[2];
        
        //print_debug($explode_tgl2);
        $range2x = hgenerator::switch_tanggal($range2, 1);


        $select_bulan =$bln;
        $select_tahun= $thn;
        $select_bulan =!empty($select_bulan) ? $select_bulan : $bulan ;
        $select_tahun =!empty($select_tahun) ? $select_tahun : date('Y') ;


        $this->form_validation->set_rules('st_bayar', 'Bayar', 'required');
        
        $where='';
        $styleJudul = array(
        'font'  => array(
            'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 11,
            'name'  => 'Times New Roman'
        ));        

        $styleHeader = array(
        'font'  => array(
            'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 9,
            'name'  => 'Times New Roman'
        ));     

        $styleIsi = array(
        'font'  => array(
            //'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 9,
            'name'  => 'Times New Roman'
        ));     

        $styleFooter = array(
        'font'  => array(
        'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 10,
            'name'  => 'Trebuchet Ms'
        ));

        $styleterbilang = array(
        'font'  => array(
        'bold'  => true,
        'italic'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 10,
            'name'  => 'Arial'
        ));

        $nm_pengguna='';

        $condition = array();
        $condition_pengguna = '';
        if (!empty($txtnik)){
            $condition['LOWER(b.nik) LIKE ' . " '%" . strtolower($explode_nik[0]) . "%' "] = null;
            $where .= "and a.nik = '$nik_aja' ";
           //$condition_backup['LOWER(b.nik) LIKE ' . " '%" . strtolower($explode_nik[0]) . "%' "] = null;

        //$pegawai = $this->db->query("select kd_wilayah from hr_profil_pelamar where id_lamar='$nik_aja'");
        $kd_pengguna='';//$pegawai->row()->kd_wilayah; 
        


        //$pengguna = $this->db->query("select nama_pengguna from hr_pengguna where kd_pengguna='$kd_pengguna'");
        $nm_pengguna='';//$pengguna->row()->nama_pengguna; 
        }
        if (!empty($select_nama)){
            $condition['LOWER(a.nama) LIKE ' . " '%" . strtolower($select_nama) . "%' "] = null;
            }


        if (!empty($txtnik_pengganti)){
            $condition['LOWER(b.niks) LIKE ' . " '%" . strtolower($explode_nik_pengganti[0]) . "%' "] = null;
           //$condition_backup['LOWER(b.niks) LIKE ' . " '%" . strtolower($explode_nik_pengganti[0]) . "%' "] = null;
            $where .= "and a.niks = '$nik_pengganti' ";
        $pegawai = $this->db->query("select kd_wilayah from hr_pegawai where nik='$nik_pengganti'");
        $kd_pengguna=$pegawai->row()->kd_wilayah; 
        


        $pengguna = $this->db->query("select nama_pengguna from hr_pengguna where kd_pengguna='$kd_pengguna'");
        $nm_pengguna=$pengguna->row()->nama_pengguna; 
        }
        
        
        $pegbackup = $this->input->post('pegbackup');
        //print_debug($pegbackup);
       if($pegbackup=='2'){
        if (!empty($select_cabang)){
            $condition['b.kd_pengguna_backup'] = $select_cabang;
            $where .= "and a.kd_pengguna_backup = '$select_cabang' ";
            $condition_pengguna .= "and b.kd_pengguna_backup = '$select_cabang' "; 
//            $condition_backup['a.kd_wilayah'] = $select_cabang;

        $pengguna = $this->db->query("select nama_pengguna from hr_pengguna where kd_pengguna='$select_cabang'");
        $nm_pengguna=$pengguna->row()->nama_pengguna; 
        }


        if (!empty($select_cabang_pengguna)){
            $condition['b.kd_cabang_backup'] = $select_cabang_pengguna;
            $condition2['b.kd_cabang_backup'] = $select_cabang_pengguna;
            $where .= "and a.kd_cabang_backup = '$select_cabang_pengguna' ";
            //$condition_backup['a.kd_cabang'] = $select_cabang_pengguna;
            }
        if (!empty($select_cabang_penempatan)){
            $condition['b.kd_cabang_penempatan_backup'] = $select_cabang_penempatan;
            $condition2['b.kd_cabang_penempatan_backup'] = $select_cabang_penempatan;
            $where .= "and a.kd_cabang_penempatan_backup = '$select_cabang_penempatan' ";
           //$condition_backup['a.kd_cabang_penempatan'] = $select_cabang_penempatan;
            }
        if (!empty($select_jabatan)){
            $condition['b.kd_jabatan_backup'] = $select_jabatan;
            $condition2['b.kd_jabatan_backup'] = $select_jabatan;
            $where .= "and a.kd_jabatan_backup = '$select_jabatan' ";
            //$condition_backup['a.kd_jabatan'] = $select_jabatan;
            }
       
       }else if($pegbackup=='1'){
        if (!empty($select_cabang)){
            $condition['b.kd_pengguna'] = $select_cabang;
            $where .= "and a.kd_pengguna = '$select_cabang' ";
            $condition_pengguna .= "and b.kd_pengguna_backup = '$select_cabang' "; 
//            $condition_backup['a.kd_wilayah'] = $select_cabang;

        $pengguna = $this->db->query("select nama_pengguna from hr_pengguna where kd_pengguna='$select_cabang'");
        $nm_pengguna=$pengguna->row()->nama_pengguna; 
        }


        if (!empty($select_cabang_pengguna)){
            $condition['b.kd_cabang'] = $select_cabang_pengguna;
            $condition2['b.kd_cabang'] = $select_cabang_pengguna;
            $where .= "and a.kd_cabang = '$select_cabang_pengguna'";
            //$condition_backup['a.kd_cabang'] = $select_cabang_pengguna;
            }
        if (!empty($select_cabang_penempatan)){
            $condition['b.kd_cabang_penempatan'] = $select_cabang_penempatan;
            $condition2['b.kd_cabang_penempatan'] = $select_cabang_penempatan;
            $where .= "and a.kd_cabang_penempatan = '$select_cabang_penempatan'";
            //$condition_backup['a.kd_cabang_penempatan'] = $select_cabang_penempatan;
            }
        if (!empty($select_jabatan)){
            $condition['b.kd_jabatan'] = $select_jabatan;
            $condition2['b.kd_jabatan'] = $select_jabatan;
            $where .= "and a.kd_jabatan = '$select_jabatan'";
            //$condition_backup['a.kd_jabatan'] = $select_jabatan;
            }
       
       }
       
       $beban_biaya = $this->input->post('beban_biaya');
//
//        if (!empty($beban_biaya)){
//            $condition['d.is_beban'] = $beban_biaya;
//            $condition2['d.is_beban'] = $beban_biaya;
//            $condition_backup['a.kd_jabatan'] = $select_jabatan;
//
//        $where = "and d.is_beban = '$beban_biaya'";
//
//            }
            


 //        if (!empty($beban_biaya)) {
//            if($beban_biaya=='O'){
//            $os = '(';
//            $os .= " b.kd_pengguna_backup = '7' ";
//            $os .= " OR b.kd_pengguna_backup = '8'";
//            $os .= " OR b.kd_pengguna_backup = '12'";
//            $os .= " OR b.kd_pengguna_backup = '14'";
//            $os .= " OR b.kd_pengguna_backup = '18'";
//            $os .= " OR b.kd_pengguna_backup = '19'";
//            $os .= " OR b.kd_pengguna_backup = '21'";
//            $os .= " OR b.kd_pengguna_backup = '22'";
//            $os .= " OR b.kd_pengguna_backup = '23'";
//            $os .= " OR b.kd_pengguna_backup = '24'";
//            $os .= " OR b.kd_pengguna_backup = '25'";
//            $os .= ')';
//            $condition[$os] = NULL;
//            
//            $where = "and (a.kd_pengguna_backup = '7'  OR a.kd_pengguna_backup = '8' OR a.kd_pengguna_backup = '12' OR a.kd_pengguna_backup = '14' OR a.kd_pengguna_backup = '18' OR a.kd_pengguna_backup = '19' OR a.kd_pengguna_backup = '21' 
//            OR a.kd_pengguna_backup = '22' OR a.kd_pengguna_backup = '23' OR a.kd_pengguna_backup = '24' OR a.kd_pengguna_backup = '25')";
//              
//
//
//
//
//            }else if($beban_biaya=='P'){
//            $opex = '(';
//            $opex .= " b.kd_pengguna_backup = '1' ";
//            $opex .= " OR b.kd_pengguna_backup = '2'";
//            $opex .= " OR b.kd_pengguna_backup = '4'";
//            $opex .= " OR b.kd_pengguna_backup = '5'";
//            $opex .= " OR b.kd_pengguna_backup = '6'";
//            $opex .= " OR b.kd_pengguna_backup = '10'";
//            $opex .= " OR b.kd_pengguna_backup = '11'";
//            $opex .= " OR b.kd_pengguna_backup = '15'";
//            $opex .= " OR b.kd_pengguna_backup = '17'";
//            $opex .= ')';                
//            $condition[$opex] = NULL;  
//            $where = "and (a.kd_pengguna_backup = '1'  OR a.kd_pengguna_backup = '2' OR a.kd_pengguna_backup = '4' OR a.kd_pengguna_backup = '5' OR a.kd_pengguna_backup = '6' OR a.kd_pengguna_backup = '10' OR a.kd_pengguna_backup = '11' OR a.kd_pengguna_backup = '15' OR a.kd_pengguna_backup = '17')";
//
//
//
//            }
//            
//        }      


       //$beban_biaya='';

       
       if (!empty($beban_biaya)){
            $condition['b.beban_biaya'] = $beban_biaya; 
            $where .= "and a.beban_biaya='$beban_biaya'"; 
            $beban_biaya = strtoupper(hgenerator::beban_biaya($beban_biaya));
            }else{
              $beban_biaya = '';

            } 

               
       
        if (!empty($range1)) {
            $condition['b.add_tgl >= '] = $range1;
            $condition2['b.add_tgl >= '] = $range1;
            $condition_pengguna .= "and b.add_tgl >= '$range1' ";            
        }
        if (!empty($range2)) {
            $condition['b.add_tgl <= '] = date('Y-m-d', strtotime(hgenerator::switch_tanggal($range2)));
            $condition2['b.add_tgl <= '] = date('Y-m-d', strtotime(hgenerator::switch_tanggal($range2)));
            $condition_pengguna .= ' and b.add_tgl <= ' . " '" . date('Y-m-d', strtotime(hgenerator::switch_tanggal($range2))) . "' ";            
        }
//       if (!empty($kd_leave)){
//            $condition['b.kd_leave'] = $kd_leave;
//            $condition2['b.kd_leave'] = $kd_leave;
//            //$condition_backup['b.kd_leave'] = $kd_leave;    
//            }    

        if (!empty($kd_leave)) {
            $multiple = hgenerator::option_multiple($kd_leave);

            if (!empty($multiple))
                $condition["b.kd_leave IN ({$multiple})"] = NULL;
        } 

       if (!empty($st_bayar)){
            $condition['b.st_bayar'] = $st_bayar;
            $condition2['b.st_bayar'] = $st_bayar;
            $condition_pengguna .= "and b.st_bayar='$st_bayar'";    
            $where .= "and a.st_bayar = '$st_bayar' ";
            $status_bayar = strtoupper(hgenerator::st_bayar($st_bayar));
            }else{
              $status_bayar = '';  
            } 
            

           // 
       $jenis_pengguna='';
       if (!empty($jns_pengguna)){
            $condition['b.jns_pengguna'] = $jns_pengguna;
            $jenis_pengguna = strtoupper(hgenerator::jns_pengguna($jns_pengguna));
            $condition_pengguna .= "and b.jns_pengguna='$jns_pengguna'";
            $where .= "and a.jns_pengguna='$jns_pengguna'"; 
            //$condition_backup['b.kd_leave'] = $kd_leave;    
            } 

         $condition["b.keterangan<>''"] = null;
         $condition2["b.keterangan<>''"] = null;
         $condition2["b.niks<>''"] = null;
         $condition_pengguna .= "and b.keterangan<>''";
        //if ($this->form_validation->run()) {

            //print_debug($condition);

        $this->excel->getActiveSheet()->getStyle('A1:L3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);


        $this->excel->getActiveSheet()->getStyle('A1:L4')->applyFromArray($styleJudul);
        $this->excel->getActiveSheet()->getStyle('A5:L5')->applyFromArray($styleHeader);        
        $this->excel->getActiveSheet()->getStyle('A5:L5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A5:L5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);


        $this->excel->getActiveSheet()->getStyle('A5:L5')->getBorders()->getOutline()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
        $this->excel->getActiveSheet()->getStyle('A5:L5')->getBorders()->getInside()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
        $this->excel->getActiveSheet()->getStyle('A5:L5')->getAlignment()->setWrapText(true);

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
        
        $this->excel->getActiveSheet()->getRowDimension('6')->setRowHeight(30);

        $this->excel->getActiveSheet()->mergeCells('A1:L1');
        $this->excel->getActiveSheet()->mergeCells('A2:L2');
        $this->excel->getActiveSheet()->mergeCells('A3:L3');
        //$this->excel->getActiveSheet()->getHeaderFooter()->setOddHeader('&L&"-,Bold Italic"' . '');
        $this->excel->getActiveSheet()->setCellValue('A1', 'DAFTAR ABSEN DAN HONOR PETUGAS BACK UP PT. ARTDECO SEJAHTERA ABADI'. ' ( '. $jenis_pengguna.' )');      
       //$this->excel->getActiveSheet()->setCellValue('A3', 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('A2',  'PERIODE ' . strtoupper(hgenerator::opsi_periodeminggu($periode_minggu)).' '.hgenerator::bulancaps_options(trim($bln)) .' '. $thn );  
        $this->excel->getActiveSheet()->setCellValue('A3', 'BAYAR ' . $status_bayar .'( '. $beban_biaya.' )' );              
         

        $this->excel->getActiveSheet()->setCellValue('A5', 'NO');
        $this->excel->getActiveSheet()->setCellValue('B5', 'TANGGAL');
        $this->excel->getActiveSheet()->setCellValue('C5', 'NAMA PETUGAS PENGGANTI');
        $this->excel->getActiveSheet()->setCellValue('D5', 'NAMA PEGAWAI YANG DIGANTI');
        $this->excel->getActiveSheet()->setCellValue('E5', 'JABATAN');
        $this->excel->getActiveSheet()->setCellValue('F5', 'PENGGUNA');
        $this->excel->getActiveSheet()->setCellValue('G5', 'TEMPAT BEKERJA');
        $this->excel->getActiveSheet()->setCellValue('H5', 'ALASAN PENGGANTIAN');        
        $this->excel->getActiveSheet()->setCellValue('I5', 'COA');
        $this->excel->getActiveSheet()->setCellValue('J5', 'KETERANGAN');
        $this->excel->getActiveSheet()->setCellValue('K5', 'NOMINAL BAYAR');
        $this->excel->getActiveSheet()->setCellValue('L5', 'JUMLAH');

         $this->db->select("b.keterangan,b.id_coa,b.id_service,a.id_lamar as nik, a.nama,b.kd_pengguna_backup, 
            b.tanggal_absen ,nik_backup as petugas_pengganti,backup_manual,nama_leave,b.nominal ,
            (select nama_pengguna from hr_pengguna where kd_pengguna=b.kd_pengguna_backup) as pengguna_backup,
            (select nama_cabang from hr_ref_cabang where kd_cabang=b.kd_cabang_backup) as cabang_backup,
            (select nama_cabang_penempatan from hr_ref_cabang_penempatan where kd_cabang_penempatan=b.kd_cabang_penempatan_backup) as cabang_penempatan_backup,
            (select nama_jabatan from hr_ref_jabatan where kd_jabatan=b.kd_jabatan_backup) as jabatan_backup
            FROM hr_profil_pelamar a INNER JOIN hr_pot_absen b ON a.id_lamar::text = b.nik::text 
            LEFT JOIN hr_leave_management h ON h.kd_leave::text = b.kd_leave::text");
        $this->db->where_condition($condition);
//print_debug($condition);
        //$this->db->order_by('cabang_penempatan_backup,b.nik asc,b.tanggal_absen','asc');
        $this->db->order_by('b.kd_pengguna_backup,a.id_lamar,b.id_service,b.tanggal_absen','asc');
        $hasil =$this->db->get();
        
        $row=6;
        $no=0;
        $nominal=0;
        $lcnik='';
        $jumlah=0;
        $lcno=1;
        foreach ($hasil->result() as $item)
        { 
          $id_service = $item->id_service;
          $backup_manual = $item->backup_manual;
          $petugas_pengganti = $item->petugas_pengganti;
          $kd_pengguna_backup = $item->kd_pengguna_backup;


            //print_debug($where);
 
          
          if($backup_manual=='1'){

            if($petugas_pengganti<>''){
            $explode_nik = explode(' - ', $petugas_pengganti);
            $petugas_pengganti=$explode_nik[1];
            $nik_petugas_pengganti=$explode_nik[0];
            }else{
                $petugas_pengganti='-';
            }
            

            $nik_petugas_pengganti=$explode_nik[0];
            
            $pegawai = $this->db->query("select a.kd_pengguna_backup,a.kd_cabang_backup,a.kd_cabang_penempatan_backup,a.kd_jabatan_backup from hr_pot_absen a where a.niks='$nik_petugas_pengganti' 
            and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where");  
            //print_debug($where);
             
            $kd_wilayah_backup=$pegawai->row()->kd_pengguna_backup;
            $kd_cabang_backup=$pegawai->row()->kd_cabang_backup;
            $kd_cabang_penempatan_backup=$pegawai->row()->kd_cabang_penempatan_backup;
            $kd_jabatan_backup=$pegawai->row()->kd_jabatan_backup;
            
            $jabatan = $this->db->query("select nama_jabatan from hr_ref_jabatan where kd_jabatan='$kd_jabatan_backup'");  
            $jabatan_backup=$jabatan->row()->nama_jabatan;
              
            $pengguna = $this->db->query("select nama_pengguna from hr_pengguna where kd_pengguna='$kd_wilayah_backup'");  
            $pengguna_backup=$pengguna->row()->nama_pengguna;
           // print_Debug($pengguna_backup);

            $kd_cabang = $this->db->query("select nama_cabang from hr_ref_cabang where kd_cabang='$kd_cabang_backup'");  
            $cabang_backup=$kd_cabang->row()->nama_cabang;


            $kd_cabang_penempatan = $this->db->query("select nama_cabang_penempatan from hr_ref_cabang_penempatan where kd_cabang_penempatan='$kd_cabang_penempatan_backup'");  
            $cabang_penempatan_backup=$kd_cabang_penempatan->row()->nama_cabang_penempatan;
            
            
                      
          }else{
            $petugas_pengganti = $item->petugas_pengganti;
            if($petugas_pengganti=='0'){
                $petugas_pengganti='-';
                
                $pengguna_backup = $item->pengguna_backup;
                $cabang_backup = $item->cabang_backup;                
                $cabang_penempatan_backup = $item->cabang_penempatan_backup;
                $jabatan_backup = $item->jabatan_backup;
            }
          }  




           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'L'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
       	   $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'L'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'L'.$row)->getAlignment()->setWrapText(true);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'L'.$row)->applyFromArray($styleIsi);
           $this->excel->getActiveSheet()->getStyle('K'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
           $this->excel->getActiveSheet()->getStyle('K'.$row)->getNumberFormat()->setFormatCode('#,##0');
           $nik = $item->nik;
           
           $tanggal_absen = $item->tanggal_absen;
           $tanggal=  hgenerator::switch_tanggal($tanggal_absen, 1);
  

if($pegbackup=='2'){
           
           if($st_bayar=='T'){
           $db_jumlah = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='T' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");  
            $jumlah=$db_jumlah->row()->jumlah;


           $db_limit = $this->db->query("select a.id_service from hr_pot_absen a where a.nik='$nik' and 
             a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='T' and a.kd_pengguna_backup='$kd_pengguna_backup' $where ORDER BY a.kd_pengguna_backup,a.id_service desc limit 1 ");  
            $max_id=$db_limit->row()->id_service;            
            //print_debug($where);
           }else if($st_bayar=='C'){
           $db_jumlah = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a 
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='C' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");  
            $jumlah=$db_jumlah->row()->jumlah;


           $db_limit = $this->db->query("select a.id_service from hr_pot_absen a where a.nik='$nik' and 
             a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='C' and a.kd_pengguna_backup='$kd_pengguna_backup' $where ORDER BY a.kd_pengguna_backup,a.id_service desc limit 1 ");  
            $max_id=$db_limit->row()->id_service;             
           }else{
            $db_jumlah = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");  
            
            
            $jumlah=$db_jumlah->row()->jumlah;
//print_debug($where);
 
           $db_limit = $this->db->query("select a.id_service from hr_pot_absen a where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.kd_pengguna_backup='$kd_pengguna_backup'
             $where ORDER BY a.kd_pengguna_backup,a.id_service desc limit 1");  
            $max_id=$db_limit->row()->id_service;             
//print_debug($max_id);
           }

           
           
           if ($lcnik<>$nik){
           $no = $no + 1;

           // print_debug($range1);
          

            

           $this->excel->getActiveSheet()->setCellValue('A'.$row, $no);
           $this->excel->getActiveSheet()->setCellValue('B'.$row, $tanggal);
           $this->excel->getActiveSheet()->setCellValue('C'.$row, $item->nama);
           $this->excel->getActiveSheet()->setCellValue('D'.$row, $petugas_pengganti);
           $this->excel->getActiveSheet()->setCellValue('E'.$row, $jabatan_backup);
           $this->excel->getActiveSheet()->setCellValue('F'.$row, $pengguna_backup);
           $this->excel->getActiveSheet()->setCellValue('G'.$row, $cabang_penempatan_backup);
           $this->excel->getActiveSheet()->setCellValue('H'.$row, $item->nama_leave);
           $this->excel->getActiveSheet()->setCellValue('I'.$row, $item->id_coa);
           $this->excel->getActiveSheet()->setCellValue('J'.$row, $item->keterangan);
           $this->excel->getActiveSheet()->setCellValue('K'.$row, $item->nominal); 

            if($st_bayar=='T'){
            $cek = $this->db->query("select * from hr_pot_absen a 
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='T' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");  
             }else if($st_bayar=='C'){
             $cek = $this->db->query("select * from hr_pot_absen a 
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='C' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");                 
             }else{
             $cek = $this->db->query("select * from hr_pot_absen a 
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");                  
             }
     
            if ($cek->num_rows() == 1) {
                    
            $row=$row+1; 
            $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'L'.$row)->applyFromArray($styleFooter);
            $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'L'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
            $this->excel->getActiveSheet()->getStyle('B'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $this->excel->getActiveSheet()->getStyle('J'.$row.':'.'L'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $this->excel->getActiveSheet()->getStyle('J'.$row.':'.'L'.$row)->getNumberFormat()->setFormatCode('#,##0');
            $this->excel->getActiveSheet()->mergeCells('B'.$row.':'.'J'.$row);
            $this->excel->getActiveSheet()->setCellValue('B'.$row, 'JUMLAH');
            $this->excel->getActiveSheet()->setCellValue('L'.$row, $jumlah);
                
            }


           }else{
            
           $this->excel->getActiveSheet()->setCellValue('A'.$row, '');
           $this->excel->getActiveSheet()->setCellValue('B'.$row, $tanggal);
           $this->excel->getActiveSheet()->setCellValue('C'.$row, $item->nama);
           $this->excel->getActiveSheet()->setCellValue('D'.$row, $petugas_pengganti);
           $this->excel->getActiveSheet()->setCellValue('E'.$row, $jabatan_backup);
           $this->excel->getActiveSheet()->setCellValue('F'.$row, $pengguna_backup);
           $this->excel->getActiveSheet()->setCellValue('G'.$row, $cabang_penempatan_backup);
           $this->excel->getActiveSheet()->setCellValue('H'.$row, $item->nama_leave);
           $this->excel->getActiveSheet()->setCellValue('I'.$row, $item->id_coa);
           $this->excel->getActiveSheet()->setCellValue('J'.$row, $item->keterangan);
           $this->excel->getActiveSheet()->setCellValue('K'.$row, $item->nominal);             
          
            
            if($id_service ==$max_id ){
         
            $row=$row+1; 
            $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'L'.$row)->applyFromArray($styleFooter);
            $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'L'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
            $this->excel->getActiveSheet()->getStyle('B'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $this->excel->getActiveSheet()->getStyle('K'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $this->excel->getActiveSheet()->getStyle('L'.$row)->getNumberFormat()->setFormatCode('#,##0');
            $this->excel->getActiveSheet()->mergeCells('B'.$row.':'.'K'.$row);
            $this->excel->getActiveSheet()->setCellValue('B'.$row, 'JUMLAH');
            $this->excel->getActiveSheet()->setCellValue('L'.$row, $jumlah);
                
                
            }

          

            }



     
        	$row++;
            $nominal=$nominal+$item->nominal;
            $lcnik=$nik;


        }   
        else{
           if($st_bayar=='T'){
           $db_jumlah = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a 
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='T' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");  
            $jumlah=$db_jumlah->row()->jumlah;


           $db_limit = $this->db->query("select a.id_service from hr_pot_absen a where a.nik='$nik' and 
             a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='T' and a.kd_pengguna_backup='$kd_pengguna_backup' $where ORDER BY a.kd_pengguna_backup,a.id_service desc limit 1 ");  
            $max_id=$db_limit->row()->id_service;            
            
           }else if($st_bayar=='C'){
           $db_jumlah = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a 
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='C' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");  
            $jumlah=$db_jumlah->row()->jumlah;


           $db_limit = $this->db->query("select a.id_service from hr_pot_absen a where a.nik='$nik' and 
             a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='C' and a.kd_pengguna_backup='$kd_pengguna_backup' $where ORDER BY a.kd_pengguna_backup,a.id_service desc limit 1 ");  
            $max_id=$db_limit->row()->id_service;             
           }else{
            //print_debug($kd_pengguna_backup);
            $db_jumlah = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");  
            
            
            $jumlah=$db_jumlah->row()->jumlah;


           $db_limit = $this->db->query("select a.id_service from hr_pot_absen a where a.nik='$nik' 
           and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.kd_pengguna_backup='$kd_pengguna_backup' $where ORDER BY a.kd_pengguna_backup,a.id_service desc limit 1");  
            $max_id=$db_limit->row()->id_service;             

           }

       
           
           if ($lcnik<>$nik){
           $no = $no + 1;

           // print_debug($range1);
          

            

           $this->excel->getActiveSheet()->setCellValue('A'.$row, $no);
           $this->excel->getActiveSheet()->setCellValue('B'.$row, $tanggal);
           $this->excel->getActiveSheet()->setCellValue('C'.$row, $item->nama);
           $this->excel->getActiveSheet()->setCellValue('D'.$row, $petugas_pengganti);
           $this->excel->getActiveSheet()->setCellValue('E'.$row, $jabatan_backup);
           $this->excel->getActiveSheet()->setCellValue('F'.$row, $pengguna_backup);
           $this->excel->getActiveSheet()->setCellValue('G'.$row, $cabang_penempatan_backup);
           $this->excel->getActiveSheet()->setCellValue('H'.$row, $item->nama_leave);
           $this->excel->getActiveSheet()->setCellValue('I'.$row, $item->id_coa);
           $this->excel->getActiveSheet()->setCellValue('J'.$row, $item->keterangan);
           $this->excel->getActiveSheet()->setCellValue('K'.$row, $item->nominal); 

            if($st_bayar=='T'){
            $cek = $this->db->query("select * from hr_pot_absen a 
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='T' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");  
             }else if($st_bayar=='C'){
             $cek = $this->db->query("select * from hr_pot_absen a 
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='C' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");                 
             }else{
             $cek = $this->db->query("select * from hr_pot_absen a 
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");                  
             }
            //print_debug($where);
            if ($cek->num_rows() == 1) {
                    
            $row=$row+1; 
            $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'L'.$row)->applyFromArray($styleFooter);
            $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'L'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
            $this->excel->getActiveSheet()->getStyle('B'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $this->excel->getActiveSheet()->getStyle('J'.$row.':'.'L'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $this->excel->getActiveSheet()->getStyle('J'.$row.':'.'L'.$row)->getNumberFormat()->setFormatCode('#,##0');
            $this->excel->getActiveSheet()->mergeCells('B'.$row.':'.'K'.$row);
            $this->excel->getActiveSheet()->setCellValue('B'.$row, 'JUMLAH');
            $this->excel->getActiveSheet()->setCellValue('L'.$row, $jumlah);
                
            }


           }else{
            
           $this->excel->getActiveSheet()->setCellValue('A'.$row, '');
           $this->excel->getActiveSheet()->setCellValue('B'.$row, $tanggal);
           $this->excel->getActiveSheet()->setCellValue('C'.$row, $item->nama);
           $this->excel->getActiveSheet()->setCellValue('D'.$row, $petugas_pengganti);
           $this->excel->getActiveSheet()->setCellValue('E'.$row, $jabatan_backup);
           $this->excel->getActiveSheet()->setCellValue('F'.$row, $pengguna_backup);
           $this->excel->getActiveSheet()->setCellValue('G'.$row, $cabang_penempatan_backup);
           $this->excel->getActiveSheet()->setCellValue('H'.$row, $item->nama_leave);
           $this->excel->getActiveSheet()->setCellValue('I'.$row, $item->id_coa);
           $this->excel->getActiveSheet()->setCellValue('J'.$row, $item->keterangan);
           $this->excel->getActiveSheet()->setCellValue('K'.$row, $item->nominal);             
          
            
            if($id_service ==$max_id ){
         
            $row=$row+1; 
            $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'L'.$row)->applyFromArray($styleFooter);
            $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'L'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
            $this->excel->getActiveSheet()->getStyle('B'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $this->excel->getActiveSheet()->getStyle('K'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $this->excel->getActiveSheet()->getStyle('L'.$row)->getNumberFormat()->setFormatCode('#,##0');
            $this->excel->getActiveSheet()->mergeCells('B'.$row.':'.'K'.$row);
            $this->excel->getActiveSheet()->setCellValue('B'.$row, 'JUMLAH');
            $this->excel->getActiveSheet()->setCellValue('L'.$row, $jumlah);
                
                
            }

          

            }



     
        	$row++;
            $nominal=$nominal+$item->nominal;
            $lcnik=$nik;


        }             
        } 
             



        $row=$row;

        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'L'.$row)->applyFromArray($styleFooter);
       $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'L'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
       $this->excel->getActiveSheet()->getStyle('B'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
       $this->excel->getActiveSheet()->getStyle('J'.$row.':'.'L'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
       $this->excel->getActiveSheet()->getStyle('J'.$row.':'.'L'.$row)->getNumberFormat()->setFormatCode('#,##0');
        $this->excel->getActiveSheet()->mergeCells('B'.$row.':'.'K'.$row);
        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'TOTAL');
        $this->excel->getActiveSheet()->setCellValue('L'.$row, $nominal);


//        $row=$row+2;
//        $nominal_terbilang = $this->terbilang(round($nominal)); 
//        $this->excel->getActiveSheet()->getStyle('B'.$row.':'.'C'.$row)->applyFromArray($styleterbilang);
//        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'Terbilang :');
//        $this->excel->getActiveSheet()->setCellValue('C'.$row, $nominal_terbilang);
//
//

        $row=$row+2;
        $nominal_terbilang = $this->terbilang(round($nominal)); 
        $this->excel->getActiveSheet()->getStyle('B'.$row.':'.'C'.$row)->applyFromArray($styleterbilang);
        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'Terbilang :');
        $this->excel->getActiveSheet()->setCellValue('C'.$row, $nominal_terbilang .' Rupiah');


        $tanggal_dibayar=date("Y-m-d");

        $kode_laporan ='backup';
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
                        $ttd_title .= $pejabat['keterangan'];

                        $nama = '';
                        $order = 1;
                        foreach ($pejabat['pejabat'] as $value) {
                            if ($order > 1) {
                                $nama .= '                    ';
                            }
                            $nama .=  $value['nama'];
                            $order++;
                        }

                        $ttd_nama .=  $nama ;
                    } else {
                        $ttd_title .= '';
                        $ttd_nama .= '';
                    }
                }

                

        
            }
        }


//print_debug($ttd_title);
       ///print_debug($tanggal);
        if($posisi=='kanan'){
        $rowttd1=$row+2;
        $this->excel->getActiveSheet()->mergeCells('H'.$rowttd1.':'.'K'.$rowttd1);
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd1.':'.'K'.$rowttd1)->applyFromArray($styleIsi);
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd1.':'.'K'.$rowttd1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd2=$rowttd1+1;
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd2.':'.'K'.$rowttd2)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('H'.$rowttd2.':'.'K'.$rowttd2);
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd2.':'.'K'.$rowttd2)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd3=$rowttd2+1;
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd3.':'.'K'.$rowttd3)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('H'.$rowttd3.':'.'K'.$rowttd3);
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd3.':'.'K'.$rowttd3)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $rowttd4=$rowttd3+6;
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd4.':'.'K'.$rowttd4)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('H'.$rowttd4.':'.'K'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd4.':'.'K'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);


        $this->excel->getActiveSheet()->setCellValue('H'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('H'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('H'.$rowttd3, strtoupper($ttd_title));
        $this->excel->getActiveSheet()->setCellValue('H'.$rowttd4, strtoupper($nama));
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
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd4.':'.'D'.$rowttd4)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd4.':'.'D'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd4.':'.'D'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);
            
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd3, strtoupper($ttd_title));
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd4, strtoupper($nama));    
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
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd4.':'.'H'.$rowttd4)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('F'.$rowttd4.':'.'H'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd4.':'.'H'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);

        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd3, strtoupper($ttd_title));
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd4, strtoupper($nama));    
        } 


		/*sheet 2*/
        if($st_bayar=='T'){


		$this->excel->createSheet(1);
		$this->excel->setActiveSheetIndex(1);
		$this->excel->getActiveSheet()->setTitle('Pinbuk');
        $this->excel->getActiveSheet(1)->getSheetView()->setZoomScale(85); 
        $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
        $this->excel->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_LEGAL);
        $this->excel->getActiveSheet()->getPageSetup()->setScale(75);
        $styleJudul = array(
        'font'  => array(
            'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 11,
            'name'  => 'Times New Roman'
        ));        

        $styleHeader = array(
        'font'  => array(
            'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 9,
            'name'  => 'Times New Roman'
        ));     

        $styleIsi = array(
        'font'  => array(
            //'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 9,
            'name'  => 'Times New Roman'
        ));     

        $styleFooter = array(
        'font'  => array(
        'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 10,
            'name'  => 'Trebuchet Ms'
        ));
 
 

        $this->excel->getActiveSheet()->mergeCells('A1:J1');
        $this->excel->getActiveSheet()->mergeCells('A2:J2'); 
        //$this->excel->getActiveSheet()->mergeCells('A3:J3');
        //$this->excel->getActiveSheet()->mergeCells('A4:J4');

        $this->excel->getActiveSheet()->mergeCells('E4:G4');
        $this->excel->getActiveSheet()->mergeCells('F5:G5');
                       
        $this->excel->getActiveSheet()->mergeCells('A4:A5');      
        $this->excel->getActiveSheet()->mergeCells('B4:B5');
        $this->excel->getActiveSheet()->mergeCells('C4:C5');        
        $this->excel->getActiveSheet()->mergeCells('D4:D5');
        $this->excel->getActiveSheet()->mergeCells('J4:J5');
        $this->excel->getActiveSheet()->mergeCells('H4:H5');
        $this->excel->getActiveSheet()->mergeCells('I4:I5');
        
        $this->excel->getActiveSheet()->getStyle('A1:J2')->applyFromArray($styleJudul);
        $this->excel->getActiveSheet()->getStyle('A4:J5')->applyFromArray($styleHeader);

        $this->excel->getActiveSheet()->getStyle('A1:E2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $this->excel->getActiveSheet()->getStyle('A4:J5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A4:J5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A4:J5')->getAlignment()->setWrapText(true);
        $this->excel->getActiveSheet()->getStyle('A4:J5')->getBorders()->getOutline()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
        $this->excel->getActiveSheet()->getStyle('A4:J5')->getBorders()->getInside()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(8);
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(5);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(10);
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(18);
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(18);
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(25);        
// print_debug($jenis_pengguna);
                       
        $this->excel->getActiveSheet()->setCellValue('A1', 'DAFTAR PEMBAYARAN TENAGA BACK UP PT. ARTDECO SEJAHTERA ABADI ('. $jenis_pengguna.')'  ); 
        
        $this->excel->getActiveSheet()->setCellValue('A2', 'PERIODE ' . strtoupper(hgenerator::opsi_periodeminggu($periode_minggu)).' '.hgenerator::bulancaps_options(trim($bln)) .' '. $thn  .'( '. $beban_biaya.' )' );
       
        
        $this->excel->getActiveSheet()->setCellValue('A4', 'NO');
        $this->excel->getActiveSheet()->setCellValue('B4', 'NAMA');
        $this->excel->getActiveSheet()->setCellValue('C4', 'JABATAN');
        $this->excel->getActiveSheet()->setCellValue('D4', 'TEMPAT KERJA');
        $this->excel->getActiveSheet()->setCellValue('E4', 'TUNJANGAN');
        $this->excel->getActiveSheet()->setCellValue('E5', 'HONOR PENGGANTI');
        $this->excel->getActiveSheet()->setCellValue('F5', 'JML BACK UP');
        $this->excel->getActiveSheet()->setCellValue('H4', 'JUMLAH YANG DITERIMA ');
        $this->excel->getActiveSheet()->setCellValue('I4', 'NO REKENING');
        $this->excel->getActiveSheet()->setCellValue('J4', 'KETERANGAN');
        
        
        

        $condition["b.nik_transfer<>''"] = NULL;
        $this->db->select("b.nik_transfer from hr_pot_absen b");
        $this->db->where_condition($condition);
        $this->db->group_by('b.nik_transfer');
        $this->db->order_by('b.nik_transfer');
        $hasil =$this->db->get();
        //print_debug($condition);

        
        $row=6;
        $no=1;

            $tothonor=0;
            $totterima=0;
  

        foreach ($hasil->result() as $item_utama)
        {       
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'J'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
       	   $this->excel->getActiveSheet()->getStyle('F'.$row.':'.'G'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
       	   $this->excel->getActiveSheet()->getStyle('I'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
       	   $this->excel->getActiveSheet()->getStyle('H'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
       	   $this->excel->getActiveSheet()->getStyle('A'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
           $this->excel->getActiveSheet()->getStyle('B'.$row.':'.'D'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'J'.$row)->getAlignment()->setWrapText(true);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'J'.$row)->applyFromArray($styleIsi); 
           $this->excel->getActiveSheet()->getStyle('E'.$row)->getNumberFormat()->setFormatCode('#,##0'); 
           $this->excel->getActiveSheet()->getStyle('H'.$row)->getNumberFormat()->setFormatCode('#,##0');
           
           
           $nik = $item_utama->nik_transfer;
            
            if($st_bayar==''){
            
            $rekening = $this->db->query("select opsi_rekening from hr_pot_absen where nik_transfer='$nik' and add_tgl >='$range1' and add_tgl <='$range2'");  
            $rek_backup=$rekening->row()->opsi_rekening;                
            }else{
               
            if($jns_pengguna==''){
            $rekening = $this->db->query("select opsi_rekening from hr_pot_absen where nik_transfer='$nik' and add_tgl >='$range1' and add_tgl <='$range2'
                                    and st_bayar='$st_bayar'");  
            $rek_backup=$rekening->row()->opsi_rekening;                                
            
            }else{
            $rekening = $this->db->query("select opsi_rekening from hr_pot_absen where nik_transfer='$nik' and add_tgl >='$range1' and add_tgl <='$range2'
                                    and st_bayar='$st_bayar' and jns_pengguna='$jns_pengguna'");  
            $rek_backup=$rekening->row()->opsi_rekening;                                
            }    

            }



           $opsi_rekening= $rek_backup;
           $jabatan_backup ='';
           $cabang_penempatan_backup='';              
           if($opsi_rekening=='D'){

           //print_debug($nik);
           $cek = $this->db->query("select nama,tempat_bekerja,jabatan,rekening from hr_ref_daftar_transfer
            where id_daftar_transfer='$nik'");  
            $nama='';
            $rekening='';

            if ($cek->num_rows() > 0) {
            $pegawai = $this->db->query("select nama,tempat_bekerja,jabatan,rekening from hr_ref_daftar_transfer
            where id_daftar_transfer='$nik'");
              //print_debug($pegawai->row());
            $nama=$pegawai->row()->nama;
            $rekening=$pegawai->row()->rekening;

            }           
           }else if($opsi_rekening=='K'){
            $pegawai = $this->db->query("select * from hr_pegawai a left join hr_pegawai_detail b on a.nik=b.nik
            where a.nik='$nik'");
            $nama=$pegawai->row()->nama;
            $rekening=$pegawai->row()->rekening;

            
            
           }else{
           $nik = $item_utama->nik_transfer;
          
            $pegawai = $this->db->query("select * from hr_profil_pelamar a left join hr_profil_pelamar_detail b on a.id_lamar=b.id_lamar
                                         where a.id_lamar='$nik'");  
            
            $nama=$pegawai->row()->nama;
            $rekening=$pegawai->row()->rekening;
            
           }





             //print_debug($where);
           $hasilx = $this->db->query("
           SELECT a.nominal FROM hr_pot_absen a left join hr_profil_pelamar b on a.nik=b.id_lamar 
           where nik_transfer='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' 
           $where and a.st_bayar='$st_bayar'
           GROUP BY a.nominal");
           $lcnominal = '';
            $nominalku=0;
            if ($hasilx->num_rows() == 1) {
              

           $query = $this->db->query("SELECT a.nominal FROM hr_pot_absen a left join hr_profil_pelamar b on a.nik=b.id_lamar 
           where nik_transfer='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' 
           $where and a.st_bayar='$st_bayar'
           GROUP BY a.nominal");  
            
            $nominalku=$query->row()->nominal;


           $queryx = $this->db->query("select count(*) as tot from hr_pot_absen a where a.nik_transfer='$nik' 
           and a.nominal='$nominalku' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='$st_bayar' $where");             
           $jml=$queryx->row()->tot;
           
           $jumlah_terima = $nominalku * $jml;

            if($st_bayar==''){
            $hasil = $this->db->query("SELECT nik_transfer, array_to_string(array_agg(distinct nama),',')AS actor_list
                                        FROM   hr_pot_absen a left join hr_profil_pelamar b on a.nik=b.id_lamar where nik_transfer='$nik'  and a.nominal='$nominalku' and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where
                                        GROUP  BY 1;"); 

            $hasilku = $this->db->query("SELECT nik_transfer, array_to_string(array_agg(distinct nama_jabatan),',')AS actor_list
                                        FROM   hr_pot_absen a left join hr_ref_jabatan b on a.kd_jabatan_backup=b.kd_jabatan where nik_transfer='$nik'  and a.nominal='$nominalku' and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where
                                        GROUP  BY 1;"); 


            $hasilnya = $this->db->query("SELECT nik_transfer, array_to_string(array_agg(distinct nama_cabang_penempatan),',')AS actor_list
                                        FROM   hr_pot_absen a left join hr_ref_cabang_penempatan b on a.kd_cabang_penempatan_backup=b.kd_cabang_penempatan where nik_transfer='$nik'  and a.nominal='$nominalku' and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where
                                        GROUP  BY 1;"); 
                
            }else{
            $hasil = $this->db->query("SELECT nik_transfer, array_to_string(array_agg(distinct nama),',')AS actor_list
                                        FROM   hr_pot_absen a left join hr_profil_pelamar b on a.nik=b.id_lamar where nik_transfer='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where
                                        and a.st_bayar='$st_bayar' and a.nominal='$nominalku'
                                        GROUP  BY 1;"); 

            $hasilku = $this->db->query("SELECT nik_transfer, array_to_string(array_agg(distinct nama_jabatan),',')AS actor_list
                                        FROM   hr_pot_absen a left join hr_ref_jabatan b on a.kd_jabatan_backup=b.kd_jabatan where nik_transfer='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where
                                        and a.st_bayar='$st_bayar' and a.nominal='$nominalku'
                                        GROUP  BY 1;");

            $hasilnya = $this->db->query("SELECT nik_transfer, array_to_string(array_agg(distinct nama_cabang_penempatan),',')AS actor_list
                                        FROM   hr_pot_absen a left join hr_ref_cabang_penempatan b on a.kd_cabang_penempatan_backup=b.kd_cabang_penempatan where nik_transfer='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where
                                        and a.st_bayar='$st_bayar' and a.nominal='$nominalku'
                                        GROUP  BY 1;");
                
            }
    
            $keterangan='';
            foreach ($hasil->result() as $item_ket)
            {   
                $ket= $item_ket->actor_list;
                $keterangan = 'U/ Pemb. Sdr. : ' . $ket;
                
            }            


            $nama_jabatan ='';
            foreach ($hasilku->result() as $item_jabatan)
            {   
                $nama_jabatan= $item_jabatan->actor_list;
                //$nama_jabatan = 'U/ Pemb. Sdr. : ' . $jab;
                
            }           


            $cabang_penempatan_backup ='';
            foreach ($hasilnya->result() as $item_cabang)
            {   
                $cabang_penempatan_backup= $item_cabang->actor_list;
                //$nama_jabatan = 'U/ Pemb. Sdr. : ' . $jab;
                
            } 
                                 //print_debug($nominalku);
           $this->excel->getActiveSheet()->setCellValue('A'.$row, $no);
           $this->excel->getActiveSheet()->setCellValue('B'.$row, strtoupper($nama));
           $this->excel->getActiveSheet()->setCellValue('C'.$row, strtoupper($nama_jabatan));       
           $this->excel->getActiveSheet()->setCellValue('D'.$row, strtoupper($cabang_penempatan_backup));  
           $this->excel->getActiveSheet()->setCellValue('E'.$row, $nominalku); 
           $this->excel->getActiveSheet()->setCellValue('F'.$row, $jml);
           $this->excel->getActiveSheet()->setCellValue('G'.$row, 'Hari');
           $this->excel->getActiveSheet()->setCellValue('H'.$row, $jumlah_terima);
           $this->excel->getActiveSheet()->setCellValueExplicit('I'.$row, $rekening, PHPExcel_Cell_DataType::TYPE_STRING);            
           $this->excel->getActiveSheet()->setCellValue('J'.$row, $keterangan);
           
            // print_Debug('sds');
                
            }else{

        $hasilx = $this->db->query("SELECT a.nominal FROM hr_pot_absen a left join hr_pegawai b on a.nik=b.nik 
           where nik_transfer='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' 
           $where and a.st_bayar='$st_bayar'
           GROUP BY a.nominal"); 
            
        }

        $nominalku='';
        $lcnama='';
        foreach ($hasilx->result() as $item_transfer){
            $nominalku= $item_transfer->nominal;
            //print_debug($nominalku);


           $queryx = $this->db->query("select count(*) as tot from hr_pot_absen a where a.nik_transfer='$nik' 
           and a.nominal='$nominalku' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='$st_bayar' $where");             
           $jml=$queryx->row()->tot;
           
           $jumlah_terima = $nominalku * $jml;

            if($st_bayar==''){
            $hasil = $this->db->query("SELECT nik_transfer, array_to_string(array_agg(distinct nama),',')AS actor_list
                                        FROM   hr_pot_absen a left join hr_profil_pelamar b on a.nik=b.id_lamar where nik_transfer='$nik'  and a.nominal='$nominalku' and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where
                                        GROUP  BY 1;"); 

            $hasilku = $this->db->query("SELECT nik_transfer, array_to_string(array_agg(distinct nama_jabatan),',')AS actor_list
                                        FROM   hr_pot_absen a left join hr_ref_jabatan b on a.kd_jabatan_backup=b.kd_jabatan where nik_transfer='$nik'  and a.nominal='$nominalku' and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where
                                        GROUP  BY 1;"); 

            $hasilnya = $this->db->query("SELECT nik_transfer, array_to_string(array_agg(distinct nama_cabang_penempatan),',')AS actor_list
                                        FROM   hr_pot_absen a left join hr_ref_cabang_penempatan b on a.kd_cabang_penempatan_backup=b.kd_cabang_penempatan where nik_transfer='$nik'  and a.nominal='$nominalku' and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where
                                        GROUP  BY 1;");
                
            }else{
            $hasil = $this->db->query("SELECT nik_transfer, array_to_string(array_agg(distinct nama),',')AS actor_list
                                        FROM   hr_pot_absen a left join hr_profil_pelamar b on a.nik=b.id_lamar where nik_transfer='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where
                                        and a.st_bayar='$st_bayar' and a.nominal='$nominalku'
                                        GROUP  BY 1;"); 

            $hasilku = $this->db->query("SELECT nik_transfer, array_to_string(array_agg(distinct nama_jabatan),',')AS actor_list
                                        FROM   hr_pot_absen a left join hr_ref_jabatan b on a.kd_jabatan_backup=b.kd_jabatan where nik_transfer='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where
                                        and a.st_bayar='$st_bayar' and a.nominal='$nominalku'
                                        GROUP  BY 1;"); 


            $hasilnya = $this->db->query("SELECT nik_transfer, array_to_string(array_agg(distinct nama_cabang_penempatan),',')AS actor_list
                                        FROM   hr_pot_absen a left join hr_ref_cabang_penempatan b on a.kd_cabang_penempatan_backup=b.kd_cabang_penempatan where nik_transfer='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where
                                        and a.st_bayar='$st_bayar' and a.nominal='$nominalku'
                                        GROUP  BY 1;");
                
            }
    
            $keterangan='';
            foreach ($hasil->result() as $item_ket)
            {   
                $ket= $item_ket->actor_list;
                $keterangan = 'U/ Pemb. Sdr. : ' . $ket;
                
            }   




    
            $keterangan='';

            foreach ($hasil->result() as $item_ket)
            {   
                $ket= $item_ket->actor_list;
                $keterangan = 'U/ Pemb. Sdr. : ' . $ket;
                
            }

            $nama_jabatan ='';
            foreach ($hasilku->result() as $item_jabatan)
            {   
                $nama_jabatan= $item_jabatan->actor_list;
                //$nama_jabatan = 'U/ Pemb. Sdr. : ' . $jab;
                
            }


            $cabang_penempatan_backup ='';
            foreach ($hasilnya->result() as $item_cabang)
            {   
                $cabang_penempatan_backup= $item_cabang->actor_list;
                //$nama_jabatan = 'U/ Pemb. Sdr. : ' . $jab;
                
            }

           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'J'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
       	   $this->excel->getActiveSheet()->getStyle('F'.$row.':'.'G'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
       	   $this->excel->getActiveSheet()->getStyle('I'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
       	   $this->excel->getActiveSheet()->getStyle('H'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
       	   $this->excel->getActiveSheet()->getStyle('A'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
           $this->excel->getActiveSheet()->getStyle('B'.$row.':'.'D'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'J'.$row)->getAlignment()->setWrapText(true);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'J'.$row)->applyFromArray($styleIsi); 
           $this->excel->getActiveSheet()->getStyle('E'.$row)->getNumberFormat()->setFormatCode('#,##0'); 
           $this->excel->getActiveSheet()->getStyle('H'.$row)->getNumberFormat()->setFormatCode('#,##0');
           
           if($lcnama<>$nama){

           $this->excel->getActiveSheet()->setCellValue('A'.$row, $no);
           $this->excel->getActiveSheet()->setCellValue('B'.$row, strtoupper($nama));
           $this->excel->getActiveSheet()->setCellValue('C'.$row, strtoupper($nama_jabatan));
           $this->excel->getActiveSheet()->setCellValue('D'.$row, strtoupper($cabang_penempatan_backup));                  
           $this->excel->getActiveSheet()->setCellValue('E'.$row, $nominalku);            
           $this->excel->getActiveSheet()->setCellValue('F'.$row, $jml);
           $this->excel->getActiveSheet()->setCellValue('G'.$row, 'Hari');
           $this->excel->getActiveSheet()->setCellValue('H'.$row, $jumlah_terima);
           $this->excel->getActiveSheet()->setCellValueExplicit('I'.$row, $rekening, PHPExcel_Cell_DataType::TYPE_STRING);            
           $this->excel->getActiveSheet()->setCellValue('J'.$row, $keterangan);
           }else{

         
           $this->excel->getActiveSheet()->setCellValue('A'.$row, '');
           $this->excel->getActiveSheet()->setCellValue('B'.$row, strtoupper($nama));
           $this->excel->getActiveSheet()->setCellValue('C'.$row, strtoupper($nama_jabatan));       
           $this->excel->getActiveSheet()->setCellValue('D'.$row, strtoupper($cabang_penempatan_backup));
           $this->excel->getActiveSheet()->setCellValue('E'.$row, $nominalku);
           $this->excel->getActiveSheet()->setCellValue('F'.$row, $jml);
           $this->excel->getActiveSheet()->setCellValue('G'.$row, 'Hari');           
           $this->excel->getActiveSheet()->setCellValue('H'.$row, $jumlah_terima);
           $this->excel->getActiveSheet()->setCellValueExplicit('I'.$row, $rekening, PHPExcel_Cell_DataType::TYPE_STRING);            
           $this->excel->getActiveSheet()->setCellValue('J'.$row, $keterangan);
           } 


           
           $row=$row+1; 
           $lcnama=$nama; 
           $tothonor=$tothonor+$nominalku;      
           $totterima=$totterima+$jumlah_terima;
            }
        $no++;      
        }


        $row=$row;
        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'J'.$row)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'J'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
        $this->excel->getActiveSheet()->getStyle('B'.$row.':'.'J'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('E'.$row.':'.'J'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $this->excel->getActiveSheet()->getStyle('E'.$row.':'.'J'.$row)->getNumberFormat()->setFormatCode('#,##0');
        $this->excel->getActiveSheet()->mergeCells('B'.$row.':'.'D'.$row);
        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'JUMLAH');
        $this->excel->getActiveSheet()->setCellValue('E'.$row, $tothonor);
        $this->excel->getActiveSheet()->setCellValue('F'.$row, '');
        $this->excel->getActiveSheet()->setCellValue('G'.$row, '');
        $this->excel->getActiveSheet()->setCellValue('H'.$row, $totterima);
        $this->excel->getActiveSheet()->setCellValue('I'.$row, '');
        $this->excel->getActiveSheet()->setCellValue('J'.$row, '');

        $row=$row+2;
        $totterima_terbilang = $this->terbilang(round($totterima)); 
        $this->excel->getActiveSheet()->getStyle('B'.$row.':'.'C'.$row)->applyFromArray($styleterbilang);
        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'Terbilang :');
        $this->excel->getActiveSheet()->setCellValue('C'.$row, $totterima_terbilang .' Rupiah');        
        
        $tanggal_dibayar=date("Y-m-d");

        $kode_laporan ='pembayaran';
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
                        $ttd_title .= $pejabat['keterangan'];

                        $nama = '';
                        $order = 1;
                        foreach ($pejabat['pejabat'] as $value) {
                            if ($order > 1) {
                                $nama .= '                    ';
                            }
                            $nama .=  $value['nama'];
                            $order++;
                        }

                        $ttd_nama .=  $nama ;
                    } else {
                        $ttd_title .= '';
                        $ttd_nama .= '';
                    }
                }

                

        
            }
        }


//print_debug($ttd_title);
       ///print_debug($tanggal);
        if($posisi=='kanan'){
        $rowttd1=$row+2;
        $this->excel->getActiveSheet()->mergeCells('H'.$rowttd1.':'.'J'.$rowttd1);
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd1.':'.'J'.$rowttd1)->applyFromArray($styleIsi);
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd1.':'.'J'.$rowttd1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd2=$rowttd1+1;
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd2.':'.'J'.$rowttd2)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('H'.$rowttd2.':'.'J'.$rowttd2);
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd2.':'.'J'.$rowttd2)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd3=$rowttd2+1;
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd3.':'.'J'.$rowttd3)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('H'.$rowttd3.':'.'J'.$rowttd3);
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd3.':'.'J'.$rowttd3)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $rowttd4=$rowttd3+6;
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd4.':'.'J'.$rowttd4)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('H'.$rowttd4.':'.'J'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd4.':'.'J'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);


        $this->excel->getActiveSheet()->setCellValue('H'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('H'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('H'.$rowttd3, strtoupper($ttd_title));
        $this->excel->getActiveSheet()->setCellValue('H'.$rowttd4, strtoupper($nama));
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
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd4.':'.'D'.$rowttd4)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd4.':'.'D'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd4.':'.'D'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);
            
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd3, strtoupper($ttd_title));
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd4, strtoupper($nama));    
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
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd4.':'.'H'.$rowttd4)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('F'.$rowttd4.':'.'H'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd4.':'.'H'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);

        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd3, strtoupper($ttd_title));
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd4, strtoupper($nama));    
        } 
    }else{

    // print_debug('transfer');        

		$this->excel->createSheet(1);
		$this->excel->setActiveSheetIndex(1);
		$this->excel->getActiveSheet()->setTitle('Transfer bank lain');
        $this->excel->getActiveSheet(1)->getSheetView()->setZoomScale(85); 
        $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
        $this->excel->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_LEGAL);
        $this->excel->getActiveSheet()->getPageSetup()->setScale(75);
        $styleJudul = array(
        'font'  => array(
            'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 11,
            'name'  => 'Times New Roman'
        ));        

        $styleHeader = array(
        'font'  => array(
            'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 9,
            'name'  => 'Times New Roman'
        ));     

        $styleIsi = array(
        'font'  => array(
            //'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 9,
            'name'  => 'Times New Roman'
        ));     

        $styleFooter = array(
        'font'  => array(
        'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 10,
            'name'  => 'Trebuchet Ms'
        ));
 
 

        $this->excel->getActiveSheet()->mergeCells('A1:F1');
        $this->excel->getActiveSheet()->mergeCells('A2:F2'); 
        //$this->excel->getActiveSheet()->mergeCells('A3:J3');
        //$this->excel->getActiveSheet()->mergeCells('A4:J4');

        //$this->excel->getActiveSheet()->mergeCells('E4:G4');
        //$this->excel->getActiveSheet()->mergeCells('F5:G5');
                       
        $this->excel->getActiveSheet()->mergeCells('A4:A5');      
        $this->excel->getActiveSheet()->mergeCells('B4:B5');
        $this->excel->getActiveSheet()->mergeCells('C4:C5');        
        $this->excel->getActiveSheet()->mergeCells('D4:D5');
        $this->excel->getActiveSheet()->mergeCells('E4:E5');
        $this->excel->getActiveSheet()->mergeCells('F4:F5');
        
        $this->excel->getActiveSheet()->getStyle('A1:F2')->applyFromArray($styleJudul);
        $this->excel->getActiveSheet()->getStyle('A4:F5')->applyFromArray($styleHeader);

        $this->excel->getActiveSheet()->getStyle('A1:F2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $this->excel->getActiveSheet()->getStyle('A4:F5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A4:F5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A4:F5')->getAlignment()->setWrapText(true);
        $this->excel->getActiveSheet()->getStyle('A4:F5')->getBorders()->getOutline()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
        $this->excel->getActiveSheet()->getStyle('A4:F5')->getBorders()->getInside()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(8);
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
     
// print_debug($jenis_pengguna);
                       
        $this->excel->getActiveSheet()->setCellValue('A1', 'DAFTAR PEMBAYARAN TENAGA BACK UP ('. $status_bayar.')'  ); 
        
        $this->excel->getActiveSheet()->setCellValue('A2', 'PERIODE ' . strtoupper(hgenerator::opsi_periodeminggu($periode_minggu)).' '.hgenerator::bulancaps_options(trim($bln)) .' '. $thn  .'( '. $beban_biaya.' )' );
       
        
        $this->excel->getActiveSheet()->setCellValue('A4', 'NO');
        $this->excel->getActiveSheet()->setCellValue('B4', 'NAMA');
        $this->excel->getActiveSheet()->setCellValue('C4', 'BANK');
        $this->excel->getActiveSheet()->setCellValue('D4', 'NO REKENING');
        $this->excel->getActiveSheet()->setCellValue('E4', 'NOMINAL ');
        $this->excel->getActiveSheet()->setCellValue('F4', 'KETERANGAN');

       $condition["b.nik_transfer<>''"] = NULL;
        $this->db->select("b.nik_transfer from hr_pot_absen b");
        $this->db->where_condition($condition);
        $this->db->group_by('b.nik_transfer');
        $this->db->order_by('b.nik_transfer');
        $hasil =$this->db->get();
        
        
        $row=6;
        $no=1;

            $tothonor=0;
            $totterima=0;
  

        foreach ($hasil->result() as $item_utama)
        {       
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'F'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
       	   $this->excel->getActiveSheet()->getStyle('F'.$row.':'.'F'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
       	   $this->excel->getActiveSheet()->getStyle('E'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
       	   $this->excel->getActiveSheet()->getStyle('A'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
       	   $this->excel->getActiveSheet()->getStyle('D'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
           $this->excel->getActiveSheet()->getStyle('B'.$row.':'.'C'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'F'.$row)->getAlignment()->setWrapText(true);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'F'.$row)->applyFromArray($styleIsi); 
           $this->excel->getActiveSheet()->getStyle('E'.$row)->getNumberFormat()->setFormatCode('#,##0');
            
          
           
           
           $nik = $item_utama->nik_transfer;
           

            if($st_bayar==''){
            
            $rekening = $this->db->query("select opsi_rekening from hr_pot_absen where nik_transfer='$nik' and add_tgl >='$range1' and add_tgl <='$range2'");  
            $rek_backup=$rekening->row()->opsi_rekening;                
            }else{
               
            if($jns_pengguna==''){
            $rekening = $this->db->query("select opsi_rekening from hr_pot_absen where nik_transfer='$nik' and add_tgl >='$range1' and add_tgl <='$range2'
                                    and st_bayar='$st_bayar'");  
            $rek_backup=$rekening->row()->opsi_rekening;                                
            
            }else{
            $rekening = $this->db->query("select opsi_rekening from hr_pot_absen where nik_transfer='$nik' and add_tgl >='$range1' and add_tgl <='$range2'
                                    and st_bayar='$st_bayar' and jns_pengguna='$jns_pengguna'");  
            $rek_backup=$rekening->row()->opsi_rekening;                                
            }    

            }

           $opsi_rekening= $rek_backup;
           $jabatan_backup ='';
           $cabang_penempatan_backup='';              
           if($opsi_rekening=='D'){

           //print_debug($nik);
           $cek = $this->db->query("select nama,tempat_bekerja,jabatan,rekening from hr_ref_daftar_transfer
            where id_daftar_transfer='$nik'");  
            $nama='';
            $rekening='';

            if ($cek->num_rows() > 0) {
            $pegawai = $this->db->query("select nama,tempat_bekerja,jabatan,rekening from hr_ref_daftar_transfer
            where id_daftar_transfer='$nik'");
              //print_debug($pegawai->row());
            $nama=$pegawai->row()->nama;
            $rekening=$pegawai->row()->rekening;

            }           
           }else if($opsi_rekening=='K'){
            $pegawai = $this->db->query("select * from hr_pegawai a left join hr_pegawai_detail b on a.nik=b.nik
            where a.nik='$nik'");
            $nama=$pegawai->row()->nama;
            $rekening=$pegawai->row()->rekening;

            
            
           }else{
           $nik = $item_utama->nik_transfer;
          
            $pegawai = $this->db->query("select * from hr_profil_pelamar a left join hr_profil_pelamar_detail b on a.id_lamar=b.id_lamar
                                         where a.id_lamar='$nik'");  
            
            $nama=$pegawai->row()->nama;
            $rekening=$pegawai->row()->rekening;
            $kd_bank=$pegawai->row()->kd_bank;            


           }
//print_debug($kd_bank);
            $bank = $this->db2->query("select * from hr_bank where kd_bank='$kd_bank'");
            $nama_bank=$bank->row()->nama_bank;  
            




             //print_debug($where);
           $hasilx = $this->db->query("
           SELECT a.nominal FROM hr_pot_absen a left join hr_profil_pelamar b on a.nik=b.id_lamar 
           where nik_transfer='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' 
           $where and a.st_bayar='$st_bayar'
           GROUP BY a.nominal");
           $lcnominal = '';
            $nominalku=0;
            if ($hasilx->num_rows() == 1) {
              

           $query = $this->db->query("SELECT a.nominal FROM hr_pot_absen a left join hr_profil_pelamar b on a.nik=b.id_lamar 
           where nik_transfer='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' 
           $where and a.st_bayar='$st_bayar'
           GROUP BY a.nominal");  
            
            $nominalku=$query->row()->nominal;


           $queryx = $this->db->query("select count(*) as tot from hr_pot_absen a where a.nik_transfer='$nik' 
           and a.nominal='$nominalku' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='$st_bayar' $where");             
           $jml=$queryx->row()->tot;
           
           $jumlah_terima = $nominalku * $jml;
            //print_Debug($jumlah_terima);
            if($st_bayar==''){
            $hasil = $this->db->query("SELECT nik_transfer, array_to_string(array_agg(distinct nama),',')AS actor_list
                                        FROM   hr_pot_absen a left join hr_profil_pelamar b on a.nik=b.id_lamar where nik_transfer='$nik'  and a.nominal='$nominalku' and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where
                                        GROUP  BY 1;"); 

                
            }else{
            $hasil = $this->db->query("SELECT nik_transfer, array_to_string(array_agg(distinct nama),',')AS actor_list
                                        FROM   hr_pot_absen a left join hr_profil_pelamar b on a.nik=b.id_lamar where nik_transfer='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where
                                        and a.st_bayar='$st_bayar' and a.nominal='$nominalku'
                                        GROUP  BY 1;"); 
            }
    
            $keterangan='';
            
            foreach ($hasil->result() as $item_ket)
            {   
                $ket= $item_ket->actor_list;
                 //print_debug($ket);
                $keterangan = 'U/ Pemb. Sdr. : ' . $ket;
                
            }            


                   
           $this->excel->getActiveSheet()->setCellValue('A'.$row, $no);
           $this->excel->getActiveSheet()->setCellValue('B'.$row, strtoupper($nama));
           $this->excel->getActiveSheet()->setCellValue('C'.$row,  strtoupper($nama_bank));       
           $this->excel->getActiveSheet()->setCellValueExplicit('D'.$row, $rekening, PHPExcel_Cell_DataType::TYPE_STRING);  
           $this->excel->getActiveSheet()->setCellValue('E'.$row, $jumlah_terima); 
           $this->excel->getActiveSheet()->setCellValue('F'.$row, $keterangan);

           
             //print_Debug('sds');
                
            }else{

        $hasilx = $this->db->query("SELECT a.nominal FROM hr_pot_absen a left join hr_profil_pelamar b on a.nik=b.id_lamar 
           where nik_transfer='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' 
           $where and a.st_bayar='$st_bayar'
           GROUP BY a.nominal"); 
            
        }

        $nominalku='';
        $lcnama='';
        foreach ($hasilx->result() as $item_transfer){
            $nominalku= $item_transfer->nominal;
            //print_debug($nominalku);


           $queryx = $this->db->query("select count(*) as tot from hr_pot_absen a where a.nik_transfer='$nik' 
           and a.nominal='$nominalku' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='$st_bayar' $where");             
           $jml=$queryx->row()->tot;
           
           $jumlah_terima = $nominalku * $jml;

            if($st_bayar==''){
            $hasil = $this->db->query("SELECT nik_transfer, array_to_string(array_agg(distinct nama),',')AS actor_list
                                        FROM   hr_pot_absen a left join hr_profil_pelamar b on a.nik=b.id_lamar where nik_transfer='$nik'  and a.nominal='$nominalku' and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where
                                        GROUP  BY 1;"); 

            $hasilku = $this->db->query("SELECT nik_transfer, array_to_string(array_agg(distinct nama_jabatan),',')AS actor_list
                                        FROM   hr_pot_absen a left join hr_ref_jabatan b on a.kd_jabatan_backup=b.kd_jabatan where nik_transfer='$nik'  and a.nominal='$nominalku' and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where
                                        GROUP  BY 1;"); 

            $hasilnya = $this->db->query("SELECT nik_transfer, array_to_string(array_agg(distinct nama_cabang_penempatan),',')AS actor_list
                                        FROM   hr_pot_absen a left join hr_ref_cabang_penempatan b on a.kd_cabang_penempatan_backup=b.kd_cabang_penempatan where nik_transfer='$nik'  and a.nominal='$nominalku' and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where
                                        GROUP  BY 1;");
                
            }else{
            $hasil = $this->db->query("SELECT nik_transfer, array_to_string(array_agg(distinct nama),',')AS actor_list
                                        FROM   hr_pot_absen a left join hr_profil_pelamar b on a.nik=b.id_lamar where nik_transfer='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where
                                        and a.st_bayar='$st_bayar' and a.nominal='$nominalku'
                                        GROUP  BY 1;"); 

            $hasilku = $this->db->query("SELECT nik_transfer, array_to_string(array_agg(distinct nama_jabatan),',')AS actor_list
                                        FROM   hr_pot_absen a left join hr_ref_jabatan b on a.kd_jabatan_backup=b.kd_jabatan where nik_transfer='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where
                                        and a.st_bayar='$st_bayar' and a.nominal='$nominalku'
                                        GROUP  BY 1;"); 


            $hasilnya = $this->db->query("SELECT nik_transfer, array_to_string(array_agg(distinct nama_cabang_penempatan),',')AS actor_list
                                        FROM   hr_pot_absen a left join hr_ref_cabang_penempatan b on a.kd_cabang_penempatan_backup=b.kd_cabang_penempatan where nik_transfer='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where
                                        and a.st_bayar='$st_bayar' and a.nominal='$nominalku'
                                        GROUP  BY 1;");
                
            }
    
            $keterangan='';
            foreach ($hasil->result() as $item_ket)
            {   
                $ket= $item_ket->actor_list;
                $keterangan = 'U/ Pemb. Sdr. : ' . $ket;
                
            }   




    
            $keterangan='';

            foreach ($hasil->result() as $item_ket)
            {   
                $ket= $item_ket->actor_list;
                $keterangan = 'U/ Pemb. Sdr. : ' . $ket;
                
            }

            $nama_jabatan ='';
            foreach ($hasilku->result() as $item_jabatan)
            {   
                $nama_jabatan= $item_jabatan->actor_list;
                //$nama_jabatan = 'U/ Pemb. Sdr. : ' . $jab;
                
            }


            $cabang_penempatan_backup ='';
            foreach ($hasilnya->result() as $item_cabang)
            {   
                $cabang_penempatan_backup= $item_cabang->actor_list;
                //$nama_jabatan = 'U/ Pemb. Sdr. : ' . $jab;
                
            }

           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'F'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
       	   $this->excel->getActiveSheet()->getStyle('F'.$row.':'.'F'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
       	   $this->excel->getActiveSheet()->getStyle('E'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
       	   $this->excel->getActiveSheet()->getStyle('A'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
       	   $this->excel->getActiveSheet()->getStyle('D'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
           $this->excel->getActiveSheet()->getStyle('B'.$row.':'.'C'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'F'.$row)->getAlignment()->setWrapText(true);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'F'.$row)->applyFromArray($styleIsi); 
           $this->excel->getActiveSheet()->getStyle('E'.$row)->getNumberFormat()->setFormatCode('#,##0'); 
           
           if($lcnama<>$nama){

           $this->excel->getActiveSheet()->setCellValue('A'.$row, $no);
           $this->excel->getActiveSheet()->setCellValue('B'.$row, strtoupper($nama));
           $this->excel->getActiveSheet()->setCellValue('C'.$row, strtoupper($nama_bank));       
           $this->excel->getActiveSheet()->setCellValueExplicit('D'.$row, $rekening, PHPExcel_Cell_DataType::TYPE_STRING);  
           $this->excel->getActiveSheet()->setCellValue('E'.$row, $jumlah_terima); 
           $this->excel->getActiveSheet()->setCellValue('F'.$row, $keterangan);
           }else{

         
           $this->excel->getActiveSheet()->setCellValue('A'.$row, '');
           $this->excel->getActiveSheet()->setCellValue('B'.$row, strtoupper($nama));
           $this->excel->getActiveSheet()->setCellValue('C'.$row, strtoupper($nama_bank));       
           $this->excel->getActiveSheet()->setCellValueExplicit('D'.$row, $rekening, PHPExcel_Cell_DataType::TYPE_STRING);  
           $this->excel->getActiveSheet()->setCellValue('E'.$row, $jumlah_terima); 
           $this->excel->getActiveSheet()->setCellValue('F'.$row, $keterangan);
           } 


           
           $row=$row+1; 
           $lcnama=$nama; 
           $tothonor=$tothonor+$jumlah_terima;      
           $totterima=$totterima+$jumlah_terima;
            }
        $no++;      
        }


        $row=$row;
        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'F'.$row)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'F'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
        $this->excel->getActiveSheet()->getStyle('D'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('B'.$row.':'.'C'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

        $this->excel->getActiveSheet()->getStyle('E'.$row.':'.'E'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $this->excel->getActiveSheet()->getStyle('E'.$row.':'.'E'.$row)->getNumberFormat()->setFormatCode('#,##0');
        $this->excel->getActiveSheet()->mergeCells('B'.$row.':'.'D'.$row);
        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'JUMLAH');
        $this->excel->getActiveSheet()->setCellValue('E'.$row, $tothonor);
        $this->excel->getActiveSheet()->setCellValue('F'.$row, '');


        $row=$row+2;
        $totterima_terbilang = $this->terbilang(round($totterima)); 
        $this->excel->getActiveSheet()->getStyle('B'.$row.':'.'C'.$row)->applyFromArray($styleterbilang);
        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'Terbilang :');
        $this->excel->getActiveSheet()->setCellValue('C'.$row, $totterima_terbilang .' Rupiah');        
        


//		$this->excel->createSheet(1);
//		$this->excel->setActiveSheetIndex(1);
//		$this->excel->getActiveSheet()->setTitle('Kwitansi');
//        $this->excel->getActiveSheet(1)->getSheetView()->setZoomScale(85); 
//        $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
//        $this->excel->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_LEGAL);
//        $this->excel->getActiveSheet()->getPageSetup()->setScale(75);
//        $styleJudul = array(
//        'font'  => array(
//            'bold'  => true,
//            'color' => array('rgb' => 'FF0000'),
//            'size'  => 11,
//            'name'  => 'Times New Roman'
//        ));        
//
//        $styleHeader = array(
//        'font'  => array(
//            'bold'  => true,
//            'color' => array('rgb' => 'FF0000'),
//            'size'  => 9,
//            'name'  => 'Times New Roman'
//        ));     
//
//        $styleIsi = array(
//        'font'  => array(
//            'bold'  => true,
//            'color' => array('rgb' => 'FF0000'),
//            'size'  => 9,
//            'name'  => 'Times New Roman'
//        ));     
//
//        $stylemiring = array(
//        'font'  => array(
//        'bold'  => true,
//        'italic'  => true,
//            'color' => array('rgb' => 'FF0000'),
//            'size'  => 10,
//            'name'  => 'Times New Roman'
//        ));
// 
// 
// 
//
//
//        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
//		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
//		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);	       
//		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
//		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
//		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
//        $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
//// print_debug($jenis_pengguna);
//
//
//         $condition["b.nik_transfer<>''"] = null;
//         $this->db->select("b.nik from hr_pot_absen b left join hr_pengguna d on b.kd_pengguna_backup=d.kd_pengguna");
//        $this->db->where_condition($condition);
//        $this->db->group_by('b.nik');
//        $this->db->order_by('b.nik');
//        $hasil =$this->db->get();
//        //print_debug($condition);
//
//        
//        $row=1;
//        $no=1;
//        $tothonor=0;
//        
//
//        foreach ($hasil->result() as $item_utama){
//
//
//        
//        $nik = $item_utama->nik;
//
//
//
//            $db_jumlah = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a
//             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='C' $where");  
//            $jumlah=$db_jumlah->row()->jumlah;        
//
//            $nama='';
//            $cek = $this->db->query("select * from hr_profil_pelamar where id_lamar='$nik'");
//            if ($cek->num_rows() > 0) {
//            $db_pegawai = $this->db->query("select * from hr_profil_pelamar where id_lamar='$nik'");  
//            $nama=$db_pegawai->row()->nama;     
//            }
//
//
//
//
//        $nominal_terbilang = $this->terbilang(round($jumlah));
//
//        $this->excel->getActiveSheet()->mergeCells('A'.$row. ':'.'G'.$row);
//        $this->excel->getActiveSheet()->getStyle('A'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//        $this->excel->getActiveSheet()->setCellValue('A'.$row, 'KWITANSI/BUKTI PEMBAYARAN');
//        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'D'.$row)->applyFromArray($styleHeader);
//        $row=$row+1; 
//        $this->excel->getActiveSheet()->getStyle('C'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//        $this->excel->getActiveSheet()->getStyle('D'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
//        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'D'.$row)->applyFromArray($styleIsi);
//        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'No');
//        $this->excel->getActiveSheet()->setCellValue('C'.$row, ':');
//        $this->excel->getActiveSheet()->setCellValue('D'.$row, $no);  
//        $row=$row+1;                     
//        $this->excel->getActiveSheet()->getStyle('C'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);      
//        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'D'.$row)->applyFromArray($styleIsi);
//        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'Telah terima dari');
//        $this->excel->getActiveSheet()->setCellValue('C'.$row, ':');
//        $this->excel->getActiveSheet()->setCellValue('D'.$row, 'PT. Artdeco Sejahtera Abadi');
//        $row=$row+1;                     
//        $this->excel->getActiveSheet()->getStyle('C'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);        
//        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'D'.$row)->applyFromArray($styleIsi);
//        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'Uang Sejumlah');
//        $this->excel->getActiveSheet()->setCellValue('C'.$row, ':');
//        $this->excel->getActiveSheet()->setCellValue('D'.$row, $nominal_terbilang);
//
//        $row=$row+1;                     
//        
//        $this->excel->getActiveSheet()->getStyle('C'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'D'.$row)->applyFromArray($styleIsi);
//        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'Untuk Pembayaran');
//        $this->excel->getActiveSheet()->setCellValue('C'.$row, ':');
//        $this->excel->getActiveSheet()->setCellValue('D'.$row, 'Pembayaran Biaya Backup ' . strtoupper(hgenerator::opsi_periodeminggu($periode_minggu)).' '.hgenerator::bulancaps_options(trim($bln)) .' '. $thn);
//
//        $row=$row+2;
//
//        $this->excel->getActiveSheet()->getStyle('C'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//        $this->excel->getActiveSheet()->getStyle('F'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'F'.$row)->applyFromArray($styleIsi);
//        $this->excel->getActiveSheet()->setCellValue('F'.$row, 'BANDUNG, '. $tanggal);
//        $row=$row+4;
//        $this->excel->getActiveSheet()->getStyle('F'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'F'.$row)->applyFromArray($styleIsi);
//        $this->excel->getActiveSheet()->setCellValue('F'.$row, $nama);
//
//        $row=$row+1;
//        $this->excel->getActiveSheet()->getStyle('D'.$row)->getNumberFormat()->setFormatCode('#,##0');
//        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'D'.$row)->applyFromArray($stylemiring);
//        $this->excel->getActiveSheet()->getStyle('C'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'Terbilang Rp. ' );
//        $this->excel->getActiveSheet()->setCellValue('C'.$row, ':');
//        $this->excel->getActiveSheet()->setCellValue('D'.$row, $jumlah);
//
//            
//        
//        $this->excel->getActiveSheet()->setCellValue('A2', 'PERIODE ' . strtoupper(hgenerator::opsi_periodeminggu($periode_minggu)).' '.hgenerator::bulancaps_options(trim($bln)) .' '. $thn  ); 
//        $no = $no + 1;
//        $row++;
//        $row=$row+2;
//        
//        }       
//        
//        $row=$row+1;


    }
	/*sheet 3*/


		$this->excel->createSheet(2);
		$this->excel->setActiveSheetIndex(2);
		$this->excel->getActiveSheet()->setTitle('Rekap Per Pengguna');
        $this->excel->getActiveSheet(2)->getSheetView()->setZoomScale(85); 

        $styleJudul = array(
        'font'  => array(
            'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 11,
            'name'  => 'Times New Roman'
        ));        

        $styleHeader = array(
        'font'  => array(
            'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 9,
            'name'  => 'Times New Roman'
        ));     

        $styleIsi = array(
        'font'  => array(
            //'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 9,
            'name'  => 'Times New Roman'
        ));     

        $styleFooter = array(
        'font'  => array(
        'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 10,
            'name'  => 'Trebuchet Ms'
        ));
 
 

        $this->excel->getActiveSheet()->mergeCells('A1:G1');
        $this->excel->getActiveSheet()->mergeCells('A2:G2'); 
        $this->excel->getActiveSheet()->mergeCells('A3:G3');
        $this->excel->getActiveSheet()->mergeCells('A4:G4');


        
        $this->excel->getActiveSheet()->getStyle('A1:G4')->applyFromArray($styleJudul);
        $this->excel->getActiveSheet()->getStyle('A6:G6')->applyFromArray($styleHeader);

        $this->excel->getActiveSheet()->getStyle('A1:G4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $this->excel->getActiveSheet()->getStyle('A6:G8')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A6:G8')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A6:G8')->getAlignment()->setWrapText(true);
        $this->excel->getActiveSheet()->getStyle('A6:G8')->getBorders()->getOutline()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
        $this->excel->getActiveSheet()->getStyle('A6:G8')->getBorders()->getInside()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

        $this->excel->getActiveSheet()->mergeCells('A6:A8');
        $this->excel->getActiveSheet()->mergeCells('B6:B8');
        $this->excel->getActiveSheet()->mergeCells('C6:F6');
        $this->excel->getActiveSheet()->mergeCells('C7:D7');
        $this->excel->getActiveSheet()->mergeCells('E7:F7');
        //$this->excel->getActiveSheet()->mergeCells('F7:F8');
        $this->excel->getActiveSheet()->mergeCells('G6:G8');
        
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(10);
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(12);
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(12);
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(12);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(10);
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(25);
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(25);
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(25);        
 
                       
        $this->excel->getActiveSheet()->setCellValue('A1', 'REKAP PEMBAYARAN TENAGA BACK UP PER PENGGUNA' ); 
        $this->excel->getActiveSheet()->setCellValue('A2', 'PT. ARTDECO SEJAHTERA ABADI' ); 
        $this->excel->getActiveSheet()->setCellValue('A3', 'PERIODE ' . strtoupper(hgenerator::opsi_periodeminggu($periode_minggu)).' '.hgenerator::bulancaps_options(trim($bln)) .' '. $thn .'( '. $beban_biaya.' )' );
        
        $this->excel->getActiveSheet()->setCellValue('A6', 'NO');
        $this->excel->getActiveSheet()->setCellValue('B6', 'PENGGUNA ');
        $this->excel->getActiveSheet()->setCellValue('C6', 'BIAYA BACK UP');
        $this->excel->getActiveSheet()->setCellValue('C7', 'TAD');        
        $this->excel->getActiveSheet()->setCellValue('C8', '501101'); 
        $this->excel->getActiveSheet()->setCellValue('D8', '501102');
        $this->excel->getActiveSheet()->setCellValue('E7', 'CSBM');
        $this->excel->getActiveSheet()->setCellValue('E8', '501310'); 
        $this->excel->getActiveSheet()->setCellValue('F8', '501319');         
        $this->excel->getActiveSheet()->setCellValue('G6', 'TOTAL');

         $hasil = $this->db->query("
         select a.kd_pengguna,a.nama_pengguna,a.is_beban from hr_pengguna a left join hr_pot_absen b on a.kd_pengguna=b.kd_pengguna_backup 
         where a.is_active='t' $condition_pengguna
         GROUP BY a.kd_pengguna,a.nama_pengguna,a.is_beban
         order by a.kd_pengguna asc
         ");
                 
        //print_debug($condition_pengguna);

        
        $row=9;
        $no=1;
        $totnilai=0;
        $totnilai_os1=0;
        $totnilai_os2=0;
        $totnilai_cs1=0;
        $totnilai_cs2=0;
        foreach ($hasil->result() as $item_utama)
        {       
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'G'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
       	   $this->excel->getActiveSheet()->getStyle('A'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
       	   $this->excel->getActiveSheet()->getStyle('B'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
       	   $this->excel->getActiveSheet()->getStyle('C'.$row.':'.'G'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'G'.$row)->getAlignment()->setWrapText(true);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'G'.$row)->applyFromArray($styleIsi); 
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'G'.$row)->getNumberFormat()->setFormatCode('#,##0'); 
          
           $nama_pengguna = $item_utama->nama_pengguna;
           $kd_pengguna = $item_utama->kd_pengguna;
    



           $this->excel->getActiveSheet()->setCellValue('A'.$row, $no);
           $this->excel->getActiveSheet()->setCellValue('B'.$row, strtoupper($nama_pengguna));
 
 
            $condition['b.kd_pengguna_backup'] = $kd_pengguna;
            
            $this->db->select("sum(b.nominal) as nilai from hr_pot_absen b left join hr_pegawai a on a.nik=b.niks");
            $this->db->where_condition($condition);
           //print_debug($where);
            
            //$this->db->order_by('kd_pengguna');
            $hasil =$this->db->get();
            //print_debug($hasil);
            foreach ($hasil->result() as $item)
            {       
                $nilai = $item->nilai;
                
                
                
            }

            $beban_os = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a
             where a.kd_pengguna_backup='$kd_pengguna' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.id_coa='501101' $where");  
            $jumlah_os1=$beban_os->row()->jumlah; 
            //print_debug($where);       

            $beban_os = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a
             where a.kd_pengguna_backup='$kd_pengguna' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.id_coa='501102' $where");  
            $jumlah_os2=$beban_os->row()->jumlah; 

            $beban_opex = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a
             where a.kd_pengguna_backup='$kd_pengguna' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.id_coa='501310' $where");  
            $jumlah_cs1=$beban_opex->row()->jumlah; 

            $beban_tk = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a
             where a.kd_pengguna_backup='$kd_pengguna' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.id_coa='501319' $where");  
            $jumlah_cs2=$beban_tk->row()->jumlah;


            $this->excel->getActiveSheet()->setCellValue('C'.$row, $jumlah_os1 );
            $this->excel->getActiveSheet()->setCellValue('D'.$row, $jumlah_os2 );
            $this->excel->getActiveSheet()->setCellValue('E'.$row, $jumlah_cs1 );
            $this->excel->getActiveSheet()->setCellValue('F'.$row, $jumlah_cs2 );
            $this->excel->getActiveSheet()->setCellValue('G'.$row, $nilai );  

 
                

     
                   
                    
                    
            
                $no++;
        	$row++;      

            $totnilai_os1=$totnilai_os1+$jumlah_os1;            
            $totnilai_os2=$totnilai_os2+$jumlah_os2;
            $totnilai_cs1=$totnilai_cs1+$jumlah_cs1;            
            $totnilai_cs2=$totnilai_cs2+$jumlah_cs2; 
            $totnilai=$totnilai+$nilai;
            
             
        }     

        $row=$row;
        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'G'.$row)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'G'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
        $this->excel->getActiveSheet()->getStyle('B'.$row.':'.'G'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('C'.$row.':'.'G'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $this->excel->getActiveSheet()->getStyle('C'.$row.':'.'G'.$row)->getNumberFormat()->setFormatCode('#,##0');
        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'JUMLAH');
        $this->excel->getActiveSheet()->setCellValue('C'.$row, $totnilai_os1);
        $this->excel->getActiveSheet()->setCellValue('D'.$row, $totnilai_os2);
        $this->excel->getActiveSheet()->setCellValue('E'.$row, $totnilai_cs1);
        $this->excel->getActiveSheet()->setCellValue('F'.$row, $totnilai_cs2);
        $this->excel->getActiveSheet()->setCellValue('G'.$row, $totnilai);

        $row=$row+2;
        
        $tanggal_dibayar=date("Y-m-d");

        $kode_laporan ='pembayaran';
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
                        $ttd_title .= $pejabat['keterangan'];

                        $nama = '';
                        $order = 1;
                        foreach ($pejabat['pejabat'] as $value) {
                            if ($order > 1) {
                                $nama .= '                    ';
                            }
                            $nama .=  $value['nama'];
                            $order++;
                        }

                        $ttd_nama .=  $nama ;
                    } else {
                        $ttd_title .= '';
                        $ttd_nama .= '';
                    }
                }

                

        
            }
        }


//print_debug($ttd_title);
       ///print_debug($tanggal);
        if($posisi=='kanan'){
        $rowttd1=$row+2;
        $this->excel->getActiveSheet()->mergeCells('A'.$rowttd1.':'.'G'.$rowttd1);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd1.':'.'G'.$rowttd1)->applyFromArray($styleIsi);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd1.':'.'G'.$rowttd1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd2=$rowttd1+1;
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd2.':'.'G'.$rowttd2)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('A'.$rowttd2.':'.'G'.$rowttd2);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd2.':'.'G'.$rowttd2)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd3=$rowttd2+1;
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd3.':'.'G'.$rowttd3)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('A'.$rowttd3.':'.'G'.$rowttd3);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd3.':'.'G'.$rowttd3)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $rowttd4=$rowttd3+6;
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd4.':'.'G'.$rowttd4)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('A'.$rowttd4.':'.'G'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd4.':'.'G'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);


        $this->excel->getActiveSheet()->setCellValue('A'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('A'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('A'.$rowttd3, strtoupper($ttd_title));
        $this->excel->getActiveSheet()->setCellValue('A'.$rowttd4, strtoupper($nama));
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
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd4.':'.'D'.$rowttd4)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd4.':'.'D'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd4.':'.'D'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);
            
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd3, strtoupper($ttd_title));
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd4, strtoupper($nama));    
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
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd4.':'.'H'.$rowttd4)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('F'.$rowttd4.':'.'H'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd4.':'.'H'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);

        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd3, strtoupper($ttd_title));
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd4, strtoupper($nama));
        }



        $filename='Cetak_biaya_backup.xls';
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'.$filename.'"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');  
       // }else {
           // $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
      //  }        
  }      

    public function excel_bulanan() {
        
     $this->load->library('excel');
		$this->excel->setActiveSheetIndex(0);
		$this->excel->getActiveSheet()->setTitle('Rekap bayar back up');
        $this->excel->getActiveSheet()->getSheetView()->setZoomScale(100);  
        $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
        $this->excel->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_LEGAL);
        $this->excel->getActiveSheet()->getPageSetup()->setFitToPage(false);
        $this->excel->getActiveSheet()->getPageSetup()->setScale(75);
        $this->excel->getActiveSheet()->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(5,5);
                
        $txtnik = $this->input->post('txtnik');
        $txtnik =  str_replace("'","''",$txtnik);
        $explode_nik = explode(' - ', $txtnik);
        $nik_aja = $explode_nik[0];


        $txtnik_pengganti = $this->input->post('txtnik_pengganti');
        $txtnik_pengganti =  str_replace("'","''",$txtnik_pengganti);
        $explode_nik_pengganti = explode(' - ', $txtnik_pengganti);
        $nik_pengganti = $explode_nik_pengganti[0];


        $select_nama = $this->input->post('select_nama');
        $select_cabang = $this->input->post('select_cabang');
        $select_cabang_pengguna = $this->input->post('select_cabang_pengguna');
        $select_cabang_penempatan = $this->input->post('select_cabang_penempatan');
        $select_jabatan = $this->input->post('select_jabatan');
        
        $tgl = date('Y-m-d');
        $bulan= date('m');

//        $select_bulan = $this->input->post('periode_bulan');
//        $select_bulan =!empty($select_bulan) ? $select_bulan : $bln ;
//        $select_tahun = $this->input->post('periode_tahun');
//        $select_tahun =!empty($select_tahun) ? $select_tahun : date('Y') ;
        $kd_leave = $this->input->post('kd_leave');
        $st_bayar = $this->input->post('st_bayar');
        $jns_pengguna= $this->input->post('jns_pengguna');
        


        $periode_minggu= $this->input->post('periode_minggu');
        if (!empty($periode_minggu)){
        $periode_minggu= $this->input->post('periode_minggu');            
       //print_debug($periode_minggu);
        }else{
        $periode_minggu='1';    
        }

        $range1 = hgenerator::switch_tanggal($this->input->post('range1'));
        $range1 =!empty($range1) ? $range1 : $tgl ;
        
        $explode_tgl1 = explode('-', $range1);
        $bln = $explode_tgl1[1];
        //print_debug($explode_tgl1);
        $thn = $explode_tgl1[0];

        $explode_tgl_satu = $explode_tgl1[2];
        $range2 = hgenerator::switch_tanggal($this->input->post('range2'));
        $range2 =!empty($range2) ? $range2 : $tgl ;
        $explode_tgl2 = explode('-', $range2);
        $explode_tgl_dua = $explode_tgl2[2];
        
        //print_debug($explode_tgl2);
        $range2x = hgenerator::switch_tanggal($range2, 1);


        $select_bulan =$bln;
        $select_tahun= $thn;
        $select_bulan =!empty($select_bulan) ? $select_bulan : $bulan ;
        $select_tahun =!empty($select_tahun) ? $select_tahun : date('Y') ;


        $this->form_validation->set_rules('st_bayar', 'Bayar', 'required');
        
        $where='';
        $styleJudul = array(
        'font'  => array(
            'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 11,
            'name'  => 'Times New Roman'
        ));        

        $styleHeader = array(
        'font'  => array(
            'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 9,
            'name'  => 'Times New Roman'
        ));     

        $styleIsi = array(
        'font'  => array(
            //'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 9,
            'name'  => 'Times New Roman'
        ));     

        $styleFooter = array(
        'font'  => array(
        'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 10,
            'name'  => 'Trebuchet Ms'
        ));

        $styleterbilang = array(
        'font'  => array(
        'bold'  => true,
        'italic'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 10,
            'name'  => 'Arial'
        ));

        $nm_pengguna='';

        $condition = array();
        $condition_pengguna = '';
        if (!empty($txtnik)){
            $condition['LOWER(b.nik) LIKE ' . " '%" . strtolower($explode_nik[0]) . "%' "] = null;
            $where .= "and a.nik = '$nik_aja' ";
           //$condition_backup['LOWER(b.nik) LIKE ' . " '%" . strtolower($explode_nik[0]) . "%' "] = null;

        $pegawai = $this->db->query("select kd_wilayah from hr_pegawai where nik='$nik_aja'");
        $kd_pengguna=$pegawai->row()->kd_wilayah; 
        


        $pengguna = $this->db->query("select nama_pengguna from hr_pengguna where kd_pengguna='$kd_pengguna'");
        $nm_pengguna=$pengguna->row()->nama_pengguna; 
        }
        if (!empty($select_nama)){
            $condition['LOWER(a.nama) LIKE ' . " '%" . strtolower($select_nama) . "%' "] = null;
            }


        if (!empty($txtnik_pengganti)){
            $condition['LOWER(b.niks) LIKE ' . " '%" . strtolower($explode_nik_pengganti[0]) . "%' "] = null;
           //$condition_backup['LOWER(b.niks) LIKE ' . " '%" . strtolower($explode_nik_pengganti[0]) . "%' "] = null;
            $where .= "and a.niks = '$nik_pengganti' ";
        $pegawai = $this->db->query("select kd_wilayah from hr_pegawai where nik='$nik_pengganti'");
        $kd_pengguna=$pegawai->row()->kd_wilayah; 
        


        $pengguna = $this->db->query("select nama_pengguna from hr_pengguna where kd_pengguna='$kd_pengguna'");
        $nm_pengguna=$pengguna->row()->nama_pengguna; 
        }
        
        
        $pegbackup = $this->input->post('pegbackup');
        //print_debug($pegbackup);
       if($pegbackup=='2'){
        if (!empty($select_cabang)){
            $condition['b.kd_pengguna_backup'] = $select_cabang;
            $where .= "and a.kd_pengguna_backup = '$select_cabang' ";
            $condition_pengguna .= "and b.kd_pengguna_backup = '$select_cabang' "; 
//            $condition_backup['a.kd_wilayah'] = $select_cabang;

        $pengguna = $this->db->query("select nama_pengguna from hr_pengguna where kd_pengguna='$select_cabang'");
        $nm_pengguna=$pengguna->row()->nama_pengguna; 
        }


        if (!empty($select_cabang_pengguna)){
            $condition['b.kd_cabang_backup'] = $select_cabang_pengguna;
            $condition2['b.kd_cabang_backup'] = $select_cabang_pengguna;
            $where .= "and a.kd_cabang_backup = '$select_cabang_pengguna' ";
            //$condition_backup['a.kd_cabang'] = $select_cabang_pengguna;
            }
        if (!empty($select_cabang_penempatan)){
            $condition['b.kd_cabang_penempatan_backup'] = $select_cabang_penempatan;
            $condition2['b.kd_cabang_penempatan_backup'] = $select_cabang_penempatan;
            $where .= "and a.kd_cabang_penempatan_backup = '$select_cabang_penempatan' ";
           //$condition_backup['a.kd_cabang_penempatan'] = $select_cabang_penempatan;
            }
        if (!empty($select_jabatan)){
            $condition['b.kd_jabatan_backup'] = $select_jabatan;
            $condition2['b.kd_jabatan_backup'] = $select_jabatan;
            $where .= "and a.kd_jabatan_backup = '$select_jabatan' ";
            //$condition_backup['a.kd_jabatan'] = $select_jabatan;
            }
       
       }else if($pegbackup=='1'){
        if (!empty($select_cabang)){
            $condition['b.kd_pengguna'] = $select_cabang;
            $where .= "and a.kd_pengguna = '$select_cabang' ";
            $condition_pengguna .= "and b.kd_pengguna_backup = '$select_cabang' "; 
//            $condition_backup['a.kd_wilayah'] = $select_cabang;

        $pengguna = $this->db->query("select nama_pengguna from hr_pengguna where kd_pengguna='$select_cabang'");
        $nm_pengguna=$pengguna->row()->nama_pengguna; 
        }


        if (!empty($select_cabang_pengguna)){
            $condition['b.kd_cabang'] = $select_cabang_pengguna;
            $condition2['b.kd_cabang'] = $select_cabang_pengguna;
            $where .= "and a.kd_cabang = '$select_cabang_pengguna'";
            //$condition_backup['a.kd_cabang'] = $select_cabang_pengguna;
            }
        if (!empty($select_cabang_penempatan)){
            $condition['b.kd_cabang_penempatan'] = $select_cabang_penempatan;
            $condition2['b.kd_cabang_penempatan'] = $select_cabang_penempatan;
            $where .= "and a.kd_cabang_penempatan = '$select_cabang_penempatan'";
            //$condition_backup['a.kd_cabang_penempatan'] = $select_cabang_penempatan;
            }
        if (!empty($select_jabatan)){
            $condition['b.kd_jabatan'] = $select_jabatan;
            $condition2['b.kd_jabatan'] = $select_jabatan;
            $where .= "and a.kd_jabatan = '$select_jabatan'";
            //$condition_backup['a.kd_jabatan'] = $select_jabatan;
            }
       
       }
       
       $beban_biaya = $this->input->post('beban_biaya');

       
       if (!empty($beban_biaya)){
            $condition['b.beban_biaya'] = $beban_biaya; 
            $where .= "and a.beban_biaya='$beban_biaya'"; 
            $beban_biaya = strtoupper(hgenerator::beban_biaya($beban_biaya));
            }else{
              $beban_biaya = '';

            } 

               
       
        if (!empty($range1)) {
            $condition['b.add_tgl >= '] = $range1;
            $condition2['b.add_tgl >= '] = $range1;
            $condition_pengguna .= "and b.add_tgl >= '$range1' ";            
        }
        if (!empty($range2)) {
            $condition['b.add_tgl <= '] = date('Y-m-d', strtotime(hgenerator::switch_tanggal($range2)));
            $condition2['b.add_tgl <= '] = date('Y-m-d', strtotime(hgenerator::switch_tanggal($range2)));
            $condition_pengguna .= ' and b.add_tgl <= ' . " '" . date('Y-m-d', strtotime(hgenerator::switch_tanggal($range2))) . "' ";            
        }
 

        if (!empty($kd_leave)) {
            $multiple = hgenerator::option_multiple($kd_leave);

            if (!empty($multiple))
                $condition["b.kd_leave IN ({$multiple})"] = NULL;
        } 

       if (!empty($st_bayar)){
            $condition['b.st_bayar'] = $st_bayar;
            $condition2['b.st_bayar'] = $st_bayar;
            $condition_pengguna .= "and b.st_bayar='$st_bayar'";    
            $where .= "and a.st_bayar = '$st_bayar' ";
            $status_bayar = strtoupper(hgenerator::st_bayar($st_bayar));
            }else{
              $status_bayar = '';  
            } 
            

           // 
       $jenis_pengguna='';
       if (!empty($jns_pengguna)){
            $condition['b.jns_pengguna'] = $jns_pengguna;
            $jenis_pengguna = strtoupper(hgenerator::jns_pengguna($jns_pengguna));
            $condition_pengguna .= "and b.jns_pengguna='$jns_pengguna'";
            $where .= "and a.jns_pengguna='$jns_pengguna'"; 
            //$condition_backup['b.kd_leave'] = $kd_leave;    
            } 

         $condition["b.keterangan<>''"] = null;
         $condition2["b.keterangan<>''"] = null;
         $condition2["b.niks<>''"] = null;
         $condition_pengguna .= "and b.keterangan<>''";
        //if ($this->form_validation->run()) {

            //print_debug($condition);

        $this->excel->getActiveSheet()->getStyle('A1:L3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);


        $this->excel->getActiveSheet()->getStyle('A1:L4')->applyFromArray($styleJudul);
        $this->excel->getActiveSheet()->getStyle('A5:L5')->applyFromArray($styleHeader);        
        $this->excel->getActiveSheet()->getStyle('A5:L5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A5:L5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);


        $this->excel->getActiveSheet()->getStyle('A5:L5')->getBorders()->getOutline()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
        $this->excel->getActiveSheet()->getStyle('A5:L5')->getBorders()->getInside()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
        $this->excel->getActiveSheet()->getStyle('A5:L5')->getAlignment()->setWrapText(true);

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
        
        $this->excel->getActiveSheet()->getRowDimension('6')->setRowHeight(30);

        $this->excel->getActiveSheet()->mergeCells('A1:L1');
        $this->excel->getActiveSheet()->mergeCells('A2:L2');
        $this->excel->getActiveSheet()->mergeCells('A3:L3');
        //$this->excel->getActiveSheet()->getHeaderFooter()->setOddHeader('&L&"-,Bold Italic"' . '');
        $this->excel->getActiveSheet()->setCellValue('A1', 'DAFTAR ABSEN DAN HONOR PETUGAS BACK UP PT. ARTDECO SEJAHTERA ABADI'. ' ( '. $jenis_pengguna.' )');      
       //$this->excel->getActiveSheet()->setCellValue('A3', 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('A2',  'PERIODE ' . strtoupper(hgenerator::opsi_periodeminggu($periode_minggu)).' '.hgenerator::bulancaps_options(trim($bln)) .' '. $thn );  
        $this->excel->getActiveSheet()->setCellValue('A3', 'BAYAR ' . $status_bayar .'( '. $beban_biaya.' )' );              
         

        $this->excel->getActiveSheet()->setCellValue('A5', 'NO');
        $this->excel->getActiveSheet()->setCellValue('B5', 'TANGGAL');
        $this->excel->getActiveSheet()->setCellValue('C5', 'NAMA PETUGAS PENGGANTI');
        $this->excel->getActiveSheet()->setCellValue('D5', 'NAMA PEGAWAI YANG DIGANTI');
        $this->excel->getActiveSheet()->setCellValue('E5', 'JABATAN');
        $this->excel->getActiveSheet()->setCellValue('F5', 'PENGGUNA');
        $this->excel->getActiveSheet()->setCellValue('G5', 'TEMPAT BEKERJA');
        $this->excel->getActiveSheet()->setCellValue('H5', 'ALASAN PENGGANTIAN');        
        $this->excel->getActiveSheet()->setCellValue('I5', 'COA');
        $this->excel->getActiveSheet()->setCellValue('J5', 'KETERANGAN');
        $this->excel->getActiveSheet()->setCellValue('K5', 'NOMINAL BAYAR');
        $this->excel->getActiveSheet()->setCellValue('L5', 'JUMLAH');

         $this->db->select("b.keterangan,b.id_coa,b.id_service,a.id_lamar as nik, a.nama,b.kd_pengguna_backup, 
            b.tanggal_absen ,nik_backup as petugas_pengganti,backup_manual,nama_leave,b.nominal ,
            (select nama_pengguna from hr_pengguna where kd_pengguna=b.kd_pengguna_backup) as pengguna_backup,
            (select nama_cabang from hr_ref_cabang where kd_cabang=b.kd_cabang_backup) as cabang_backup,
            (select nama_cabang_penempatan from hr_ref_cabang_penempatan where kd_cabang_penempatan=b.kd_cabang_penempatan_backup) as cabang_penempatan_backup,
            (select nama_jabatan from hr_ref_jabatan where kd_jabatan=b.kd_jabatan_backup) as jabatan_backup
            FROM hr_profil_pelamar a INNER JOIN hr_pot_absen b ON a.id_lamar::text = b.nik::text 
            LEFT JOIN hr_leave_management h ON h.kd_leave::text = b.kd_leave::text");
        $this->db->where_condition($condition);
//print_debug($condition);
        //$this->db->order_by('cabang_penempatan_backup,b.nik asc,b.tanggal_absen','asc');
        $this->db->order_by('b.kd_pengguna_backup,a.id_lamar,b.id_service,b.tanggal_absen','asc');
        $hasil =$this->db->get();
        
        $row=6;
        $no=0;
        $nominal=0;
        $lcnik='';
        $jumlah=0;
        $lcno=1;
        foreach ($hasil->result() as $item)
        { 
          $id_service = $item->id_service;
          $backup_manual = $item->backup_manual;
          $petugas_pengganti = $item->petugas_pengganti;
          $kd_pengguna_backup = $item->kd_pengguna_backup;


            //print_debug($where);
 
          
          if($backup_manual=='1'){

            if($petugas_pengganti<>''){
            $explode_nik = explode(' - ', $petugas_pengganti);
            $petugas_pengganti=$explode_nik[1];
            $nik_petugas_pengganti=$explode_nik[0];
            }else{
                $petugas_pengganti='-';
            }
            

            $nik_petugas_pengganti=$explode_nik[0];
            
            $pegawai = $this->db->query("select a.kd_pengguna_backup,a.kd_cabang_backup,a.kd_cabang_penempatan_backup,a.kd_jabatan_backup from hr_pot_absen a where a.niks='$nik_petugas_pengganti' 
            and a.add_tgl >='$range1' and a.add_tgl <='$range2' $where");  
            //print_debug($where);
             
            $kd_wilayah_backup=$pegawai->row()->kd_pengguna_backup;
            $kd_cabang_backup=$pegawai->row()->kd_cabang_backup;
            $kd_cabang_penempatan_backup=$pegawai->row()->kd_cabang_penempatan_backup;
            $kd_jabatan_backup=$pegawai->row()->kd_jabatan_backup;
            
            $jabatan = $this->db->query("select nama_jabatan from hr_ref_jabatan where kd_jabatan='$kd_jabatan_backup'");  
            $jabatan_backup=$jabatan->row()->nama_jabatan;
              
            $pengguna = $this->db->query("select nama_pengguna from hr_pengguna where kd_pengguna='$kd_wilayah_backup'");  
            $pengguna_backup=$pengguna->row()->nama_pengguna;
           // print_Debug($pengguna_backup);

            $kd_cabang = $this->db->query("select nama_cabang from hr_ref_cabang where kd_cabang='$kd_cabang_backup'");  
            $cabang_backup=$kd_cabang->row()->nama_cabang;


            $kd_cabang_penempatan = $this->db->query("select nama_cabang_penempatan from hr_ref_cabang_penempatan where kd_cabang_penempatan='$kd_cabang_penempatan_backup'");  
            $cabang_penempatan_backup=$kd_cabang_penempatan->row()->nama_cabang_penempatan;
            
            
                      
          }else{
            $petugas_pengganti = $item->petugas_pengganti;
            if($petugas_pengganti=='0'){
                $petugas_pengganti='-';
                
                $pengguna_backup = $item->pengguna_backup;
                $cabang_backup = $item->cabang_backup;                
                $cabang_penempatan_backup = $item->cabang_penempatan_backup;
                $jabatan_backup = $item->jabatan_backup;
            }
          }  




           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'L'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
       	   $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'L'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'L'.$row)->getAlignment()->setWrapText(true);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'L'.$row)->applyFromArray($styleIsi);
           $this->excel->getActiveSheet()->getStyle('K'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
           $this->excel->getActiveSheet()->getStyle('K'.$row)->getNumberFormat()->setFormatCode('#,##0');
           $nik = $item->nik;
           
           $tanggal_absen = $item->tanggal_absen;
           $tanggal=  hgenerator::switch_tanggal($tanggal_absen, 1);
  

if($pegbackup=='2'){
           
           if($st_bayar=='T'){
           $db_jumlah = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='T' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");  
            $jumlah=$db_jumlah->row()->jumlah;


           $db_limit = $this->db->query("select a.id_service from hr_pot_absen a where a.nik='$nik' and 
             a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='T' and a.kd_pengguna_backup='$kd_pengguna_backup' $where ORDER BY a.kd_pengguna_backup,a.id_service desc limit 1 ");  
            $max_id=$db_limit->row()->id_service;            
            //print_debug($where);
           }else if($st_bayar=='C'){
           $db_jumlah = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a 
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='C' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");  
            $jumlah=$db_jumlah->row()->jumlah;


           $db_limit = $this->db->query("select a.id_service from hr_pot_absen a where a.nik='$nik' and 
             a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='C' and a.kd_pengguna_backup='$kd_pengguna_backup' $where ORDER BY a.kd_pengguna_backup,a.id_service desc limit 1 ");  
            $max_id=$db_limit->row()->id_service;             
           }else{
            $db_jumlah = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");  
            
            
            $jumlah=$db_jumlah->row()->jumlah;
//print_debug($where);
 
           $db_limit = $this->db->query("select a.id_service from hr_pot_absen a where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.kd_pengguna_backup='$kd_pengguna_backup'
             $where ORDER BY a.kd_pengguna_backup,a.id_service desc limit 1");  
            $max_id=$db_limit->row()->id_service;             
//print_debug($max_id);
           }

           
           
          
           $no = $no + 1;

           // print_debug($range1);
          

            

           $this->excel->getActiveSheet()->setCellValue('A'.$row, $no);
           $this->excel->getActiveSheet()->setCellValue('B'.$row, $tanggal);
           $this->excel->getActiveSheet()->setCellValue('C'.$row, $item->nama);
           $this->excel->getActiveSheet()->setCellValue('D'.$row, $petugas_pengganti);
           $this->excel->getActiveSheet()->setCellValue('E'.$row, $jabatan_backup);
           $this->excel->getActiveSheet()->setCellValue('F'.$row, $pengguna_backup);
           $this->excel->getActiveSheet()->setCellValue('G'.$row, $cabang_penempatan_backup);
           $this->excel->getActiveSheet()->setCellValue('H'.$row, $item->nama_leave);
           $this->excel->getActiveSheet()->setCellValue('I'.$row, $item->id_coa);
           $this->excel->getActiveSheet()->setCellValue('J'.$row, $item->keterangan);
           $this->excel->getActiveSheet()->setCellValue('K'.$row, $item->nominal); 

            if($st_bayar=='T'){
            $cek = $this->db->query("select * from hr_pot_absen a 
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='T' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");  
             }else if($st_bayar=='C'){
             $cek = $this->db->query("select * from hr_pot_absen a 
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='C' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");                 
             }else{
             $cek = $this->db->query("select * from hr_pot_absen a 
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");                  
             }
     






     
        	$row++;
            $nominal=$nominal+$item->nominal;
            $lcnik=$nik;


        }   
        else{
           if($st_bayar=='T'){
           $db_jumlah = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a 
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='T' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");  
            $jumlah=$db_jumlah->row()->jumlah;


           $db_limit = $this->db->query("select a.id_service from hr_pot_absen a where a.nik='$nik' and 
             a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='T' and a.kd_pengguna_backup='$kd_pengguna_backup' $where ORDER BY a.kd_pengguna_backup,a.id_service desc limit 1 ");  
            $max_id=$db_limit->row()->id_service;            
            
           }else if($st_bayar=='C'){
           $db_jumlah = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a 
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='C' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");  
            $jumlah=$db_jumlah->row()->jumlah;


           $db_limit = $this->db->query("select a.id_service from hr_pot_absen a where a.nik='$nik' and 
             a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='C' and a.kd_pengguna_backup='$kd_pengguna_backup' $where ORDER BY a.kd_pengguna_backup,a.id_service desc limit 1 ");  
            $max_id=$db_limit->row()->id_service;             
           }else{
            //print_debug($kd_pengguna_backup);
            $db_jumlah = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");  
            
            
            $jumlah=$db_jumlah->row()->jumlah;


           $db_limit = $this->db->query("select a.id_service from hr_pot_absen a where a.nik='$nik' 
           and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.kd_pengguna_backup='$kd_pengguna_backup' $where ORDER BY a.kd_pengguna_backup,a.id_service desc limit 1");  
            $max_id=$db_limit->row()->id_service;             

           }

       
           
 
           $no = $no + 1;

           // print_debug($range1);
          

            

           $this->excel->getActiveSheet()->setCellValue('A'.$row, $no);
           $this->excel->getActiveSheet()->setCellValue('B'.$row, $tanggal);
           $this->excel->getActiveSheet()->setCellValue('C'.$row, $item->nama);
           $this->excel->getActiveSheet()->setCellValue('D'.$row, $petugas_pengganti);
           $this->excel->getActiveSheet()->setCellValue('E'.$row, $jabatan_backup);
           $this->excel->getActiveSheet()->setCellValue('F'.$row, $pengguna_backup);
           $this->excel->getActiveSheet()->setCellValue('G'.$row, $cabang_penempatan_backup);
           $this->excel->getActiveSheet()->setCellValue('H'.$row, $item->nama_leave);
           $this->excel->getActiveSheet()->setCellValue('I'.$row, $item->id_coa);
           $this->excel->getActiveSheet()->setCellValue('J'.$row, $item->keterangan);
           $this->excel->getActiveSheet()->setCellValue('K'.$row, $item->nominal); 

            if($st_bayar=='T'){
            $cek = $this->db->query("select * from hr_pot_absen a 
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='T' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");  
             }else if($st_bayar=='C'){
             $cek = $this->db->query("select * from hr_pot_absen a 
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.st_bayar='C' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");                 
             }else{
             $cek = $this->db->query("select * from hr_pot_absen a 
             where a.nik='$nik' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.kd_pengguna_backup='$kd_pengguna_backup' $where");                  
             }
            //print_debug($where);





     
        	$row++;
            $nominal=$nominal+$item->nominal;
            $lcnik=$nik;


        }             
        } 
             



        $row=$row;

        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'L'.$row)->applyFromArray($styleFooter);
       $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'L'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
       $this->excel->getActiveSheet()->getStyle('B'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
       $this->excel->getActiveSheet()->getStyle('J'.$row.':'.'L'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
       $this->excel->getActiveSheet()->getStyle('J'.$row.':'.'L'.$row)->getNumberFormat()->setFormatCode('#,##0');
        $this->excel->getActiveSheet()->mergeCells('B'.$row.':'.'K'.$row);
        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'TOTAL');
        $this->excel->getActiveSheet()->setCellValue('L'.$row, $nominal);


//        $row=$row+2;
//        $nominal_terbilang = $this->terbilang(round($nominal)); 
//        $this->excel->getActiveSheet()->getStyle('B'.$row.':'.'C'.$row)->applyFromArray($styleterbilang);
//        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'Terbilang :');
//        $this->excel->getActiveSheet()->setCellValue('C'.$row, $nominal_terbilang);
//
//

        $row=$row+2;
        $nominal_terbilang = $this->terbilang(round($nominal)); 
        $this->excel->getActiveSheet()->getStyle('B'.$row.':'.'C'.$row)->applyFromArray($styleterbilang);
        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'Terbilang :');
        $this->excel->getActiveSheet()->setCellValue('C'.$row, $nominal_terbilang .' Rupiah');


        $tanggal_dibayar=date("Y-m-d");

        $kode_laporan ='backup';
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
                        $ttd_title .= $pejabat['keterangan'];

                        $nama = '';
                        $order = 1;
                        foreach ($pejabat['pejabat'] as $value) {
                            if ($order > 1) {
                                $nama .= '                    ';
                            }
                            $nama .=  $value['nama'];
                            $order++;
                        }

                        $ttd_nama .=  $nama ;
                    } else {
                        $ttd_title .= '';
                        $ttd_nama .= '';
                    }
                }

                

        
            }
        }


//print_debug($ttd_title);
       ///print_debug($tanggal);
        if($posisi=='kanan'){
        $rowttd1=$row+2;
        $this->excel->getActiveSheet()->mergeCells('H'.$rowttd1.':'.'K'.$rowttd1);
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd1.':'.'K'.$rowttd1)->applyFromArray($styleIsi);
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd1.':'.'K'.$rowttd1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd2=$rowttd1+1;
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd2.':'.'K'.$rowttd2)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('H'.$rowttd2.':'.'K'.$rowttd2);
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd2.':'.'K'.$rowttd2)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd3=$rowttd2+1;
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd3.':'.'K'.$rowttd3)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('H'.$rowttd3.':'.'K'.$rowttd3);
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd3.':'.'K'.$rowttd3)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $rowttd4=$rowttd3+6;
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd4.':'.'K'.$rowttd4)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('H'.$rowttd4.':'.'K'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('H'.$rowttd4.':'.'K'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);


        $this->excel->getActiveSheet()->setCellValue('H'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('H'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('H'.$rowttd3, strtoupper($ttd_title));
        $this->excel->getActiveSheet()->setCellValue('H'.$rowttd4, strtoupper($nama));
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
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd4.':'.'D'.$rowttd4)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd4.':'.'D'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd4.':'.'D'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);
            
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd3, strtoupper($ttd_title));
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd4, strtoupper($nama));    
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
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd4.':'.'H'.$rowttd4)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('F'.$rowttd4.':'.'H'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd4.':'.'H'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);

        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd3, strtoupper($ttd_title));
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd4, strtoupper($nama));    
        } 



	/*sheet 3*/


		$this->excel->createSheet(1);
		$this->excel->setActiveSheetIndex(1);
		$this->excel->getActiveSheet()->setTitle('Rekap Per Pengguna');
        $this->excel->getActiveSheet(2)->getSheetView()->setZoomScale(85); 

        $styleJudul = array(
        'font'  => array(
            'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 11,
            'name'  => 'Times New Roman'
        ));        

        $styleHeader = array(
        'font'  => array(
            'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 9,
            'name'  => 'Times New Roman'
        ));     

        $styleIsi = array(
        'font'  => array(
            //'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 9,
            'name'  => 'Times New Roman'
        ));     

        $styleFooter = array(
        'font'  => array(
        'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 10,
            'name'  => 'Trebuchet Ms'
        ));
 
 

        $this->excel->getActiveSheet()->mergeCells('A1:G1');
        $this->excel->getActiveSheet()->mergeCells('A2:G2'); 
        $this->excel->getActiveSheet()->mergeCells('A3:G3');
        $this->excel->getActiveSheet()->mergeCells('A4:G4');


        
        $this->excel->getActiveSheet()->getStyle('A1:G4')->applyFromArray($styleJudul);
        $this->excel->getActiveSheet()->getStyle('A6:G6')->applyFromArray($styleHeader);

        $this->excel->getActiveSheet()->getStyle('A1:G4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $this->excel->getActiveSheet()->getStyle('A6:G8')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A6:G8')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A6:G8')->getAlignment()->setWrapText(true);
        $this->excel->getActiveSheet()->getStyle('A6:G8')->getBorders()->getOutline()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
        $this->excel->getActiveSheet()->getStyle('A6:G8')->getBorders()->getInside()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

        $this->excel->getActiveSheet()->mergeCells('A6:A8');
        $this->excel->getActiveSheet()->mergeCells('B6:B8');
        $this->excel->getActiveSheet()->mergeCells('C6:F6');
        $this->excel->getActiveSheet()->mergeCells('C7:D7');
        $this->excel->getActiveSheet()->mergeCells('E7:F7');
        //$this->excel->getActiveSheet()->mergeCells('F7:F8');
        $this->excel->getActiveSheet()->mergeCells('G6:G8');
        
        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(10);
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(12);
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(12);
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(12);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(10);
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(25);
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(25);
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(25);        
 
                       
        $this->excel->getActiveSheet()->setCellValue('A1', 'REKAP PEMBAYARAN TENAGA BACK UP PER PENGGUNA' ); 
        $this->excel->getActiveSheet()->setCellValue('A2', 'PT. ARTDECO SEJAHTERA ABADI' ); 
        $this->excel->getActiveSheet()->setCellValue('A3', 'PERIODE ' . strtoupper(hgenerator::opsi_periodeminggu($periode_minggu)).' '.hgenerator::bulancaps_options(trim($bln)) .' '. $thn .'( '. $beban_biaya.' )' );
        
        $this->excel->getActiveSheet()->setCellValue('A6', 'NO');
        $this->excel->getActiveSheet()->setCellValue('B6', 'PENGGUNA ');
        $this->excel->getActiveSheet()->setCellValue('C6', 'BIAYA BACK UP');
        $this->excel->getActiveSheet()->setCellValue('C7', 'TAD');        
        $this->excel->getActiveSheet()->setCellValue('C8', '501101'); 
        $this->excel->getActiveSheet()->setCellValue('D8', '501102');
        $this->excel->getActiveSheet()->setCellValue('E7', 'CSBM');
        $this->excel->getActiveSheet()->setCellValue('E8', '501310'); 
        $this->excel->getActiveSheet()->setCellValue('F8', '501319');         
        $this->excel->getActiveSheet()->setCellValue('G6', 'TOTAL');

         $hasil = $this->db->query("
         select a.kd_pengguna,a.nama_pengguna,a.is_beban from hr_pengguna a left join hr_pot_absen b on a.kd_pengguna=b.kd_pengguna_backup 
         where a.is_active='t' $condition_pengguna
         GROUP BY a.kd_pengguna,a.nama_pengguna,a.is_beban
         order by a.kd_pengguna asc
         ");
                 
        //print_debug($condition_pengguna);

        
        $row=9;
        $no=1;
        $totnilai=0;
        $totnilai_os1=0;
        $totnilai_os2=0;
        $totnilai_cs1=0;
        $totnilai_cs2=0;
        foreach ($hasil->result() as $item_utama)
        {       
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'G'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
       	   $this->excel->getActiveSheet()->getStyle('A'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
       	   $this->excel->getActiveSheet()->getStyle('B'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
       	   $this->excel->getActiveSheet()->getStyle('C'.$row.':'.'G'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'G'.$row)->getAlignment()->setWrapText(true);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'G'.$row)->applyFromArray($styleIsi); 
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'G'.$row)->getNumberFormat()->setFormatCode('#,##0'); 
          
           $nama_pengguna = $item_utama->nama_pengguna;
           $kd_pengguna = $item_utama->kd_pengguna;
    



           $this->excel->getActiveSheet()->setCellValue('A'.$row, $no);
           $this->excel->getActiveSheet()->setCellValue('B'.$row, strtoupper($nama_pengguna));
 
 
            $condition['b.kd_pengguna_backup'] = $kd_pengguna;
            
            $this->db->select("sum(b.nominal) as nilai from hr_pot_absen b left join hr_pegawai a on a.nik=b.niks");
            $this->db->where_condition($condition);
           //print_debug($where);
            
            //$this->db->order_by('kd_pengguna');
            $hasil =$this->db->get();
            //print_debug($hasil);
            foreach ($hasil->result() as $item)
            {       
                $nilai = $item->nilai;
                
                
                
            }

            $beban_os = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a
             where a.kd_pengguna_backup='$kd_pengguna' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.id_coa='501101' $where");  
            $jumlah_os1=$beban_os->row()->jumlah; 
            //print_debug($where);       

            $beban_os = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a
             where a.kd_pengguna_backup='$kd_pengguna' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.id_coa='501102' $where");  
            $jumlah_os2=$beban_os->row()->jumlah; 

            $beban_opex = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a
             where a.kd_pengguna_backup='$kd_pengguna' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.id_coa='501310' $where");  
            $jumlah_cs1=$beban_opex->row()->jumlah; 

            $beban_tk = $this->db->query("select sum(a.nominal) as jumlah from hr_pot_absen a
             where a.kd_pengguna_backup='$kd_pengguna' and a.add_tgl >='$range1' and a.add_tgl <='$range2' and a.id_coa='501319' $where");  
            $jumlah_cs2=$beban_tk->row()->jumlah;


            $this->excel->getActiveSheet()->setCellValue('C'.$row, $jumlah_os1 );
            $this->excel->getActiveSheet()->setCellValue('D'.$row, $jumlah_os2 );
            $this->excel->getActiveSheet()->setCellValue('E'.$row, $jumlah_cs1 );
            $this->excel->getActiveSheet()->setCellValue('F'.$row, $jumlah_cs2 );
            $this->excel->getActiveSheet()->setCellValue('G'.$row, $nilai );  

 
                

     
                   
                    
                    
            
                $no++;
        	$row++;      

            $totnilai_os1=$totnilai_os1+$jumlah_os1;            
            $totnilai_os2=$totnilai_os2+$jumlah_os2;
            $totnilai_cs1=$totnilai_cs1+$jumlah_cs1;            
            $totnilai_cs2=$totnilai_cs2+$jumlah_cs2; 
            $totnilai=$totnilai+$nilai;
            
             
        }     

        $row=$row;
        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'G'.$row)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'G'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
        $this->excel->getActiveSheet()->getStyle('B'.$row.':'.'G'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('C'.$row.':'.'G'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $this->excel->getActiveSheet()->getStyle('C'.$row.':'.'G'.$row)->getNumberFormat()->setFormatCode('#,##0');
        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'JUMLAH');
        $this->excel->getActiveSheet()->setCellValue('C'.$row, $totnilai_os1);
        $this->excel->getActiveSheet()->setCellValue('D'.$row, $totnilai_os2);
        $this->excel->getActiveSheet()->setCellValue('E'.$row, $totnilai_cs1);
        $this->excel->getActiveSheet()->setCellValue('F'.$row, $totnilai_cs2);
        $this->excel->getActiveSheet()->setCellValue('G'.$row, $totnilai);

        $row=$row+2;
        
        $tanggal_dibayar=date("Y-m-d");

        $kode_laporan ='pembayaran';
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
                        $ttd_title .= $pejabat['keterangan'];

                        $nama = '';
                        $order = 1;
                        foreach ($pejabat['pejabat'] as $value) {
                            if ($order > 1) {
                                $nama .= '                    ';
                            }
                            $nama .=  $value['nama'];
                            $order++;
                        }

                        $ttd_nama .=  $nama ;
                    } else {
                        $ttd_title .= '';
                        $ttd_nama .= '';
                    }
                }

                

        
            }
        }


//print_debug($ttd_title);
       ///print_debug($tanggal);
        if($posisi=='kanan'){
        $rowttd1=$row+2;
        $this->excel->getActiveSheet()->mergeCells('A'.$rowttd1.':'.'G'.$rowttd1);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd1.':'.'G'.$rowttd1)->applyFromArray($styleIsi);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd1.':'.'G'.$rowttd1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd2=$rowttd1+1;
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd2.':'.'G'.$rowttd2)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('A'.$rowttd2.':'.'G'.$rowttd2);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd2.':'.'G'.$rowttd2)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd3=$rowttd2+1;
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd3.':'.'G'.$rowttd3)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('A'.$rowttd3.':'.'G'.$rowttd3);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd3.':'.'G'.$rowttd3)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $rowttd4=$rowttd3+6;
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd4.':'.'G'.$rowttd4)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('A'.$rowttd4.':'.'G'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd4.':'.'G'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);


        $this->excel->getActiveSheet()->setCellValue('A'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('A'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('A'.$rowttd3, strtoupper($ttd_title));
        $this->excel->getActiveSheet()->setCellValue('A'.$rowttd4, strtoupper($nama));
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
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd4.':'.'D'.$rowttd4)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd4.':'.'D'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd4.':'.'D'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);
            
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd3, strtoupper($ttd_title));
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd4, strtoupper($nama));    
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
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd4.':'.'H'.$rowttd4)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('F'.$rowttd4.':'.'H'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('F'.$rowttd4.':'.'H'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);

        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd1, 'BANDUNG, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd3, strtoupper($ttd_title));
        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd4, strtoupper($nama));
        }



        $filename='Cetak_biaya_backup.xls';
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'.$filename.'"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');  
       // }else {
           // $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
      //  }        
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
            $cell->data = $this->service_kendaraan_model->data_table_report();
            $cell->message = 'Data tidak ditemukan';

            hexcel::generate_table($cell, 'service_kendaraan', 'Excel2007');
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

            $table->model = 'service_kendaraan_model->data_table_approve';
            $table->limit = $this->limit;
            $table->page = $page;
            $data = $this->custom_table->generate($table);

            echo json_encode($data);
        }
    }

     public function search_pegawai() {
        $this->load->model('master_pegawai_model');

        $query = $this->input->get('query');
        $query = str_replace("'","''",$query);
        $condition = array();
        $condition["LOWER(a.nopol) || ' - ' || LOWER(c.nama_type)  ILIKE " . " '%" . strtolower($query) . "%'"] = null;
        //$condition["a.status_kerja='04'"] = null;
        
        $data = array();
        $source = $this->master_pegawai_model->get_data_aktif($condition, true);

        foreach ($source->result() as $value) {
            $data[] = array(
                'nopol' => $value->nopol,
                'nama' => $value->nopol . ' - ' . $value->nama_type,
                'kd_type' => $value->type,
                'kd_merk' => $value->merk,
                'kd_pengguna' => $value->kd_pengguna,                
                'nama_type' => $value->nama_type,
                'nama_merk' => $value->nama_merk,
                'nama_pengguna' => $value->nama_pengguna,
                'thn_buat' => $value->thnbuat,
                                           
            );
        }

        echo json_encode($data);
    }


     public function search_pegawai_backup() {

        $this->load->model('master_pegawai_model');
        $query = $this->input->get('query');
        $query = str_replace("'","''",$query);
        
    

        
        $condition = array();
        $condition["a.nopol   ILIKE " . " '%" . strtolower($query) . "%'"] = null;
        //$condition["a.status_kerja='04'"] = null;
 
         //$explode_nik = explode(' - ', $query);
       // $niks=$explode_nik[0];
       
 
        $data = array();
        //$total=0;
        $source = $this->master_pegawai_model->get_data($condition, true);
 

        foreach ($source->result() as $value) {
            $data[] = array(
                'nopol' => $value->nopol,
                'nama_type' => $value->nama_type,
                'nama_merk' => $value->nama_merk,
                'nama_pengguna' => $value->nama_pengguna
                //'total' => $value->jml .' '.'Kali'
                                        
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

        if ($this->service_kendaraan_model->save_lkl($data)) {
            $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', 'refresh_filter()');
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }

        echo json_encode($message);
    }

}

/* End of file service_kendaraan.php */
/* Location: ./application/controllers/service_kendaraan.php */