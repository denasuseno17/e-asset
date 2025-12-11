<?php

class rpt_penilaian_kinerja_ob extends CI_Controller {

    private $class_name;
    private $limit = 10;
    private $limit_pro = 50;
    private $pagesize = 10;
    public $is_sdm;
    private $nik_session;


    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        // Protection
        hprotection::login();
        $this->access_right->check();
        $this->access = $this->access_right->check();

        $this->load->model('rpt_penilaian_kinerja_ob_model');
        $this->load->model('pejabat_ttd_model');
        

        $this->is_sdm = $this->access_right->get_role('data') == 1 ? false : true;
        $this->nik_session = $this->session->userdata('nik_session');
    }

     public function search_pegawai() {
        $this->load->model('jatuh_tempo_pkwt_model');

        $query = $this->input->get('query');
        $query = str_replace("'","''",$query);
        $condition = array();
        $condition["LOWER(a.nik) || ' - ' || LOWER(a.nama)  ILIKE " . " '%" . strtolower($query) . "%'"] = null;
        //$condition["a.status_kerja='04'"] = null;
        $data = array();
        $source = $this->jatuh_tempo_pkwt_model->get_data($condition, true);

        foreach ($source->result() as $value) {
            $data[] = array(
                'nik' => $value->nik,
                'nama' => $value->nik . ' - ' . $value->nama,
                'kd_pengguna' => $value->kd_wilayah,
                'nama_pengguna' => $value->nama_cluster,
                'kd_cabang' => $value->kd_cabang,
                'nama_cabang' => $value->nama_cabang,
                'kd_cabang_penempatan' => $value->kd_cabang_penempatan,
                'nama_penempatan' => $value->nama_cabang_penempatan,
                'kd_jabatan' => $value->kd_jabatan,
                'nama_jabatan' => $value->nama_jabatan,
                'jenis_peg' => $value->jenis_peg,
                'jenis_kepegawaian' => $value->jenis_kepegawaian,
                'status_kerja' => $value->status_kerja,
                'status_kepegawaian' => $value->status_kepegawaian                                
            );
        }

        echo json_encode($data);
    }

     public function search_pegawai_thl() {
        $this->load->model('jatuh_tempo_pkwt_model');

        $query = $this->input->get('query');
        $query = str_replace("'","''",$query);
        $condition = array();
        $condition["LOWER(a.nik) || ' - ' || LOWER(a.nama)  LIKE " . " '%" . strtolower($query) . "%'"] = null;
        $condition["a.status_kerja='04'"] = null;
        $data = array();
        $source = $this->jatuh_tempo_pkwt_model->get_data($condition, true);

        foreach ($source->result() as $value) {
            $data[] = array(
                'nik' => $value->nik,
                'nama' => $value->nik . ' - ' . $value->nama,
                'kd_pengguna' => $value->kd_wilayah,
                'nama_pengguna' => $value->nama_cluster,
                'kd_cabang' => $value->kd_cabang,
                'nama_cabang' => $value->nama_cabang,
                'kd_cabang_penempatan' => $value->kd_cabang_penempatan,
                'nama_penempatan' => $value->nama_cabang_penempatan,
                'kd_jabatan' => $value->kd_jabatan,
                'nama_jabatan' => $value->nama_jabatan,
                'jenis_peg' => $value->jenis_peg,
                'jenis_kepegawaian' => $value->jenis_kepegawaian,
                'status_kerja' => $value->status_kerja,
                'status_kepegawaian' => $value->status_kepegawaian                                
            );
        }

        echo json_encode($data);
    }


    public function index() {

        $data['is_sdm'] = $this->is_sdm;


        $data['print_group'] = array();

      

        $data['title'] = '<i class="icon-user"></i> Penilaian Kinerja';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');






        if ($this->access_right->otoritas('print')) {
            $base_url = base_url() . $this->class_name;
            $base_url_images = base_url() . 'images';
            $data['print_group'] = array(
                anchor(null, '<img src="' . $base_url_images . '/doc_excel.png" />', array('id' => 'button-print-excel1', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak Excel', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/excel'))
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
        $this->load->model('lokasi_kerja_model');
        $this->load->model('status_pegawai_model');
        $this->load->model('pengguna_model');
        //$data['level_options']       = $this->tools->get_level('--Semua--');

        $data['jabatan_options'] = $this->jabatan_model->options_jabatan('--Semua--');
        
        # $data['lokasikerja_options'] = $this->lokasi_kerja_model->options('--Semua--');
        $data['kacab_options'] = $this->lokasi_kerja_model->options_multiple('--Semua--');
        $data['lokasikerja_options'] = $this->pengguna_model->options_lokasi();
        
        $data['kcp_options'] = $this->lokasi_kerja_model->options_kcp('--Semua--');
        $data['lokasicabang_options'] = $this->lokasi_kerja_model->options_kelas('--Pilih Cabang--');
        $data['pegawai_source'] = base_url($this->class_name . '/search_pegawai');
        $data['cabang_source'] = base_url($this->class_name . '/get_cabang');
        $data['penempatan_source'] = base_url($this->class_name . '/get_penempatan');
        $data['jabatan_source'] = base_url($this->class_name . '/get_jabatan');
        $data['jenis_options'] = $this->status_pegawai_model->options_jenis('--Semua--');
        $data['button_clear'] = array(
            anchor(null, '<i class="icon-refresh"></i> Reset Filter', array('id' => 'button-reset-filter', 'class' => 'btn white', 'title' => 'Reset Filter', 'onclick' => "reset_filter('#content_table', 1)")),
        );
        $this->access_right->activity_logs('view', 'Penilaian Kinerja');
        $this->load->view('template', $data);
    }




    public function load($page = 0) {
        $this->load->library("custom_table");


        $table = new stdClass();

        $kd_pengguna = $this->input->post('select_wilayah');
        //$header[0] = array("NPP", 1, 1, "Nama", 1, 1, "Jabatan", 1, 1, "Area", 1, 1, "No KTA ", 1, 1, "No Ijazah", 1, 1, "Berat Badan", 1, 1, "Tinggi Badan", 1, 1);
        
        $header[0] = array(
            "NPP", 1, 1, 
            "Nama", 1, 1, 
            "Pengguna", 1, 1,
            "Cabang", 1, 1,
            "Penempatan", 1, 1,
            "Jabatan", 1, 1,
            "Aksi", 1, 1);

            
        $table->header = $header;
        $table->align = array(
            'nik' => 'center',
            'nama' => 'left',
            'nama_pengguna' => 'left',
            'nama_cabang' => 'left',
            'nama_cabang_penempatan' => 'left',
            'nama_jabatan' => 'left'
            );

        
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->id = 'mytable';
        $table->kolom = 17;

        $table->model = 'rpt_penilaian_kinerja_ob_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

   function rekap_pk(){
        error_reporting(E_ALL ^ E_DEPRECATED);
        //set_time_limit(0);
        //ini_set('memory_limit', '20000M');
        if($this->input->post('text')==''){
            exit();
        }
        $arr_data=explode("|",$this->input->post('text'));
        //print_debug($arr_data);
        $cetak        =$arr_data[0];
        $bulan      =$arr_data[1];
        $customer      =$arr_data[2];
        $tahun_bln      =$arr_data[3];
        

            $sqluser="select * from gt_customer where kd_customer in $customer ";
                  $query2 = $this->db->query($sqluser); 
                         
                foreach ($query2->result() as $item)
                {    
                    $kd_pengguna = $item->kd_pengguna;
                    $kd_cabang = $item->kd_cabang;
                    $kd_customer = $item->kd_customer;
                    $query_server="select * from hr_ref_cabang where right(cast(kd_cabang as VARCHAR),5)='$kd_cabang'";
                    $qserver=$this->db4->query($query_server);
                    $kd_pengguna_server=$qserver->row()->kd_pengguna;
                    
                    $query="select * from gt_pengguna where kd_pengguna='$kd_pengguna'";
                    $q=$this->db->query($query);
                    $nama_pengguna=$q->row()->nama_pengguna;   
                    $nama_customer = strtoupper($item->nama_customer);
                    $alamat = strtoupper($item->alamat);
     
                } 



      
        //print_debug($jenis);
        
		if (strlen($bulan)==1) $bulan='0'.$bulan; 
		if (strlen($bulan)==2) $bulan="$bulan"; 	

            if($bulan=='01'){
            $bulan_lalu ='12';  
            $tahun_lalu = $tahun_bln-1;             
            }else{
            $bulan_lalu = $bulan-1;

		if (strlen($bulan_lalu)==1) $bulan_lalu='0'.$bulan_lalu; 
		if (strlen($bulan_lalu)==2) $bulan_lalu="$bulan_lalu"; 	
    
            $tahun_lalu = $tahun_bln;
            }
            
            
        
        $where='';


            $where ="and periode_bulan = '$bulan' and periode_tahun = '$tahun_bln'";
            $namabulan  =$this->Mdata->getnamabulan($bulan);
            $periode = 'PERIODE '. strtoupper($namabulan) .' '. $tahun_bln;
        //print_debug($where_lalu);
      //  echo 'per :'.$per.','.'cetak :'.$cetak.','.'tahun :'.$tahun.','.'bulan :'.$bulan.','.'tgl1 :'.$tanggal1.','.'tgl2 :'.$tanggal2.','.'tgl :'.$tanggal.'pt :'.$pt;
        $cRet = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
                <html xmlns="http://www.w3.org/1999/xhtml">
                <head>
                <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
                <title>Untitled Document</title>
                </head>
                <body>';



        $cRet = '<style type="text/css">
                #konten{
               	width:100%;
            	margin:0 auto;
                font-size:12px;
                }
                    
                #geser{
                float:left;
                margin:0;
                padding-left:29%;
                }
 
                 #geser2{
                float:left;
                margin:0;
                padding-left:5%;
                }           
            
            
            </style>';  

       // print_debug($kd_cabang);



          $cRet .= "<table style=\"border-collapse:collapse;\" width=\"90%\" align=\"center\" border=\"0\" cellspacing=\"1\" cellpadding=\"1\">";
          $cRet .="  


                        <tr>
                            <td colspan=\"10\" align=\"center\" style=\"font-size:12px;\"><b>REKAPITULASI PENILAIAN KUALITAS PELAYANAN</b>
                            </td>
                        </tr> 

                        <tr>
                            <td colspan=\"10\" align=\"center\" style=\"font-size:12px;\"><b>$nama_customer</b>
                            </td>
                        </tr>                       
                        
                         <tr>
                            <td colspan=\"10\" align=\"center\" style=\"font-size:12px;\"><b>$periode</b>
                            </td>
                        </tr>

                        </table><br>
                                    
          ";

                         
                   


        
        $cRet .= "<table style=\"border-collapse:collapse;\" width=\"90%\" align=\"center\" border=\"1\" cellspacing=\"20\" cellpadding=\"4\">

                     <thead>                       
                        <tr>
                        <td bgcolor=\"#CCCCCC\" align=\"center\" width=\"5%\" style=\"font-size:10px;\"><b>No</b></td>                            
                        <td bgcolor=\"#CCCCCC\" align=\"center\" width=\"15%\" style=\"font-size:10px;\"><b>Nama</b></td>
                        <td bgcolor=\"#CCCCCC\" align=\"center\" width=\"12%\" style=\"font-size:10px;\"><b>Hasil Pekerjaan</b></td>
                        <td bgcolor=\"#CCCCCC\" align=\"center\" width=\"12%\" style=\"font-size:10px;\"><b>Personal</b></td>
                        <td bgcolor=\"#CCCCCC\" align=\"center\" width=\"12%\" style=\"font-size:10px;\"><b>Kehadiran</b></td>
                        <td bgcolor=\"#CCCCCC\" align=\"center\" width=\"25%\" style=\"font-size:10px;\"><b>Comment user</b></td>
                        </tr>
                        
                     </thead>




                    ";
 
                  
              



                         
                                 
        $sql="SELECT * FROM hr_pegawai where right(cast(kd_cabang as VARCHAR),5)='$kd_cabang' and status_aktif='t' and right(kd_jabatan,2)='02' and jenis_peg<>'04'";             
        //print_debug($etoll);
                 
        $query = $this->db4->query($sql);
        $no     = 0;                                  
        foreach ($query->result() as $row)
        {
           $no=$no+1;
           $nik = $row->nik; 
           $nama = $row->nama;

         $cek = $this->db4->query("SELECT hasil_pekerjaan FROM hr_mpeg_penilaian_kinerja WHERE nik='$nik' and tahun='$tahun_bln' AND bulan='$bulan'");  
         $hp=0;
         if($cek->num_rows() > 0){
            
         $q=$this->db4->query("SELECT hasil_pekerjaan FROM hr_mpeg_penilaian_kinerja WHERE nik='$nik' and tahun='$tahun_bln' AND bulan='$bulan'");
         $rec=$q->row();
         $hp=$rec->hasil_pekerjaan;        
         }


         $cek = $this->db4->query("SELECT personal FROM hr_mpeg_penilaian_kinerja WHERE nik='$nik' and tahun='$tahun_bln' AND bulan='$bulan'");  
         $ps=0;
         if($cek->num_rows() > 0){

         $q1=$this->db4->query("SELECT personal FROM hr_mpeg_penilaian_kinerja WHERE nik='$nik' and tahun='$tahun_bln' AND bulan='$bulan'");

         $rec1=$q1->row();
         $ps=$rec1->personal;
   	     }


         $cek = $this->db4->query("SELECT kehadiran FROM hr_mpeg_penilaian_kinerja WHERE nik='$nik' and tahun='$tahun_bln' AND bulan='$bulan'");  
         $kh=0;
         if($cek->num_rows() > 0){

          $q1=$this->db4->query("SELECT kehadiran FROM hr_mpeg_penilaian_kinerja WHERE nik='$nik' and tahun='$tahun_bln' AND bulan='$bulan'");

         $rec1=$q1->row();
         $kh=$rec1->kehadiran;
   	     }


         $cek = $this->db4->query("SELECT comment_user FROM hr_mpeg_penilaian_kinerja WHERE nik='$nik' and tahun='$tahun_bln' AND bulan='$bulan'");  
         $comment='';
         if($cek->num_rows() > 0){

          $q1=$this->db4->query("SELECT comment_user FROM hr_mpeg_penilaian_kinerja WHERE nik='$nik' and tahun='$tahun_bln' AND bulan='$bulan'");

         $rec1=$q1->row();
         $comment=$rec1->comment_user;
   	     }                                              

                     $cRet    .= "<tr>
                                     <td style=\"vertical-align:top; font-size:10px\" align=\"right\">$no</td>
                                     <td style=\"vertical-align:top; font-size:10px\" align=\"left\" >$nama </td>                                     
                                     <td style=\"vertical-align:top; font-size:10px\" align=\"center\">$hp</td>
                                     <td style=\"vertical-align:top; font-size:10px\" align=\"center\">$ps</td>
                                     <td style=\"vertical-align:top; font-size:10px\" align=\"center\">$kh</b></td>
                                     <td style=\"vertical-align:top; font-size:10px\" align=\"justify\">$comment</b></td>
                                 </tr>";
                
 
        }

                    

        
        $cRet   .= "</table><br>";


        //}



  
       
        $query="select 
                (select nama from gt_ttd where nip=a.ttd_mengetahui) as nama_mengetahui,
                (select jabatan from gt_ttd where nip=a.ttd_mengetahui) as jabatan_mengetahui
                 from gt_config_report a";
                
        $q=$this->db->query($query);
        $ttd=$q->row();
                        
  

            $ttd_pembuat = $ttd->nama_mengetahui;
            $jabatan_pembuat = $ttd->jabatan_mengetahui;
        
        
        $tanggal_hari_ini=date("Y-m-d");
        $tanggal = $this->Mdata->tanggal_format_indonesia($tanggal_hari_ini);
    

        
//          $cRet .= "<table style=\"border-collapse:collapse;\" width=\"90%\" align=\"center\" border=\"0\" cellspacing=\"1\" cellpadding=\"1\">";
//          $cRet .="  
//
//
//                        <tr>
//                            <td  width=\"33%\" valign=\"top\" align=\"center\" style=\"font-size:11px;\"></td>
//                            <td width=\"33%\" valign=\"top\"  align=\"center\" style=\"font-size:11px;\"></td>
//                            <td  width=\"33%\" valign=\"top\"  align=\"center\" style=\"font-size:11px;\"><b>Bandung, $tanggal</b></td>
//                                   
//                        </tr>
//
//                        <tr>
//                            <td  width=\"33%\" valign=\"top\" align=\"center\" style=\"font-size:11px;\"></td>
//                            <td width=\"33%\" valign=\"top\"  align=\"center\" style=\"font-size:11px;\"></td>
//                            <td  width=\"33%\" valign=\"top\"  align=\"center\" style=\"font-size:12px;\"><b>PT. Artdeco Sejahtera Abadi</b></td>
//                           
//                        </tr>
//
//                        <tr>
//                            <td  width=\"33%\" valign=\"top\" align=\"center\" style=\"font-size:11px;\"></td>
//                            <td width=\"33%\" valign=\"top\"  align=\"center\" style=\"font-size:11px;\"></td>
//                            <td  width=\"33%\" valign=\"top\"  align=\"center\" style=\"font-size:11px;\"></td>
//                           
//                        </tr><br/><br/><br/><br/>
//
//                        <tr>
//                            
//                            <td    align=\"center\" style=\"font-size:11px;\"><u></u></td>
//                            <td  align=\"center\" style=\"font-size:11px;\"><u></u></td>
//                            <td    align=\"center\" style=\"font-size:11px;\"><b><u>$ttd_pembuat</u></b></td>
//                        </tr>
//
//                        <tr>
//                            <td valign=\"top\" align=\"center\" style=\"font-size:10px;\"></td>
//                            <td valign=\"top\"  align=\"center\" style=\"font-size:10px;\"></td>
//                            <td  valign=\"top\"  align=\"center\" style=\"font-size:10px;\"><b>$jabatan_pembuat</b></td>
//                           
//                        </tr>
//                       
//
//                        </table>"; 

        $cRet   .= "</body>
                    </html>
                    ";
                         
        $data['prev']= $cRet;
        $data['sikap'] = 'preview';
        $judul  = 'Cetak_data_kendaraan_angsuran_leasing';
       
        switch($cetak) {       
        case 1;
        //echo $cRet;
             //$cRet = '<p>Hello World</p>';
         $this->template->set('title', 'Rekap Chemical'); 
             $this->Model_pdf->_mpdf('',$cRet,10,10,10,'0','n');
        break;
        case 2;        
            header("Cache-Control: no-cache, no-store, must-revalidate");
            header("Content-Type: application/vnd.ms-excel");
            header("Content-Disposition: attachment; filename= $judul.xls");
            
            $this->load->view('rpt/ctk', $data);
        break;
        case 3;     
            header("Cache-Control: no-cache, no-store, must-revalidate");
            header("Content-Type: application/vnd.ms-word");
            header("Content-Disposition: attachment; filename= $judul.doc");
            $this->load->view('rpt/ctk', $data);
        break;
        case 4;     
            echo json_encode(array('status'=>true,'isi'=>$cRet));
        break;
        }         
    }

    // nambah data baru data pokok pegawai
    public function add_manual($id = '') {

        $title = 'Tambah Data Pokok Pegawai';
        $data['form_action'] = $this->class_name . '/simpanManual';
        $data['kota_source'] = base_url($this->class_name . '/get_kota');
        $data['cabang_source'] = base_url($this->class_name . '/get_cabang');
        $data['penempatan_source'] = base_url($this->class_name . '/get_penempatan');
        $data['jabatan_source'] = base_url($this->class_name . '/get_jabatan');
        $data['nik_source'] = base_url($this->class_name . '/get_angka');
        $data['umk_source'] = base_url($this->class_name . '/get_umk');

        $data['id'] = $id;
        if ($id != '') {
            $title = 'Edit Data Pokok Pegawai';

            $db = $this->jatuh_tempo_pkwt_model->get_by_id($id);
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
        $this->load->model('ref_wilayah_model');
        $this->load->model('propinsi_model');
        $this->load->model('lokasi_kerja_model');
        $this->load->model('jabatan_model');
        $this->load->model('level_pendidikan_model');
        $this->load->model('roles_model');
        $this->load->model('status_pegawai_model');
        $this->load->model('detail_komponen_gaji_os_model');
        $this->load->model('level_grade_model');
        $this->load->model('grade_model');
        $this->load->model('jabatan_level_model'); 
        $this->load->model('plafond_gaji_direksi_model');
        $this->load->model('komponen_gaji_dasar_model');

        $data['kota_options'] = $this->kota_model->options('--Pilih Kota--');
        $data['propinsi_options'] = $this->propinsi_model->options('--Pilih Provinsi--');
        $data['wilayah_options'] = $this->propinsi_model->options('--Pilih Provinsi--');
        $data['level_options'] = $this->level_pendidikan_model->options('--Pilih Pangkat--');
        $data['lokasikerja_options'] = $this->detail_komponen_gaji_os_model->options_lokasi();
        $data['lokasicabang_options'] = $this->lokasi_kerja_model->options_kelas('--Pilih Cabang--');
        $data['lokasipenempatan_options'] = $this->lokasi_kerja_model->options_lokasi();
        //$data['lokasipenempatan_options'] = $this->lokasi_kerja_model->options('--Pilih Lokasi Penempatan--');
        //$data['unitkerja_options'] = $this->unit_kerja_model->options('--Pilih Unit Kerja--');
        $data['jabatan_options'] = $this->jabatan_model->options('--Pilih Jabatan--');
        $data['roles_options'] = $this->roles_model->options('--Pilih Roles--');
        $data['status_options'] = $this->status_pegawai_model->options('--Pilih Status Pegawai--');
        $data['tempat_lahir'] = $this->kota_model->options();
        $data['jenis_options'] = $this->status_pegawai_model->options_jenis('--Semua--');

        $data['namagrade_options'] = $this->level_grade_model->options_grade('--Semua--');
        $data['grade_options'] = $this->grade_model->options();
        $data['levelgrade_source'] = base_url($this->class_name . '/get_levelgrade');         
        $data['lvljabatan_options'] = $this->jabatan_level_model->options_jabatan();
        $data['leveljabatan_source'] = base_url($this->class_name . '/get_leveljabatan'); 
        $data['gaji_direksi_options'] = $this->plafond_gaji_direksi_model->options();
        $data['gaji_dasar_options'] = $this->komponen_gaji_dasar_model->options();

        $this->load->view($this->class_name . '/add_manual', $data);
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
        $this->load->model('jabatan_model');

        $kode = $this->input->post('kode');
        $selected = $this->input->post('selected');

        $options = array('' => '--Pilih Jabatan--');

        if (!empty($kode)) {
            $data = $this->jabatan_model->get_data(array('a.kd_pengguna' => $kode));
            foreach ($data->result() as $value) {
                $options[$value->kd_jabatan] = $value->nama_jabatan;
            }
        }

        echo json_encode(hgenerator::array_to_option($options, $selected));
    }

    public function cetak_paper() {
        $j_cetak = $query_cetak = $this->input->post('select_cetak');

        if ($j_cetak == 'Print') {
            $data['query'] = $this->jatuh_tempo_pkwt_model->return_query();
            $this->load->view("pegawai/cetak/cetak_master_paper", $data);
        } else if ($j_cetak == 'Pdf') {
            $data['query'] = $query_cetak;
            $this->load->view('master_pegawai_view/cetak/cetak_master_pdf', $data);
        } else if ($j_cetak == 'Excel') {
            $data['query'] = $query_cetak;
            $this->load->view('master_pegawai_view/cetak/cetak_master_excel', $data);
        } else if ($j_cetak == 'Konsolidasi') {
            $data['query'] = $this->jatuh_tempo_pkwt_model->getReport();
            $this->load->view('master_pegawai_view/cetak/cetak_report', $data);
        }
    }

    //Datatable APPROVAL
    public function load_approval($page = 0) {
        $this->load->library("custom_table");
        $table = new stdClass();
        $header[0] = array("NPP", 1, 1, "Nama Pegawai", 1, 1, "Jabatan", 1, 1, "Area", 1, 1, "Tanggal Ubah", 1, 1, "Author", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('nik' => 'center', 'aksi' => 'center', 'tgl_update' => 'center', 'nama_apr_by' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;
        $table->id = 'mytable';
        $table->model = 'jatuh_tempo_pkwt_model->data_table_approval';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);
        echo json_encode($data);
    }

    public function load_ajukan($page = 0) {
        $this->load->library("custom_table");
        $table = new stdClass();
        $header[0] = array("NPP", 1, 1, "Nama Pegawai", 1, 1, "Jabatan", 1, 1, "Area", 1, 1, "Tanggal Ubah", 1, 1, "Author", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('nik' => 'center', 'aksi' => 'center', 'tgl_update' => 'center', 'nama_apr_by' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;
        $table->id = 'mytable';
        $table->model = 'jatuh_tempo_pkwt_model->data_table_ajukan';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);
        echo json_encode($data);
    }

    //Bagian APPROVAL
    public function add_approval() {
        if ($this->access_right->otoritas('view', true)) {
            $data['is_sdm'] = $this->is_sdm;
            $data['options_lokasi_kerja'] = $this->lokasi_kerja_model->options_multiple('');
            //$data['unitkerja_options'] = $this->unit_kerja_model->options('--Pilih Unit Kerja--');
            $data['jabatan_options'] = $this->jabatan_model->options('--Pilih Jabatan--');
            $data['title'] = '<i class="icon-ok"></i> Approval Data Pegawai';
            $data['page'] = $this->class_name . '/approval';
            $data['data_source'] = base_url($this->class_name . '/load_approval');
            $data['pegawai_source'] = base_url($this->class_name . '/search_pegawai');
            $data['lokasikerja_options'] = $this->detail_komponen_gaji_os_model->options_lokasi();
            $data['lokasicabang_options'] = $this->lokasi_kerja_model->options_kelas('--Pilih Cabang--');
            $data['penempatan_source'] = base_url($this->class_name . '/get_penempatan');
            $data['cabang_source'] = base_url($this->class_name . '/get_cabang');
            $data['jabatan_source'] = base_url($this->class_name . '/get_jabatan');


            $data['button_group'] = array(
                anchor('pegawai/', '<i class="icon-home"></i> Kembali', array('id' => 'button-add', 'class' => 'btn'))
            );

            $this->load->view('template', $data);
        }
    }


    //Bagian APPROVAL
    public function add_ajukan() {
        if ($this->access_right->otoritas('view', true)) {
            $data['is_sdm'] = $this->is_sdm;
            $data['options_lokasi_kerja'] = $this->lokasi_kerja_model->options_multiple('');
            //$data['unitkerja_options'] = $this->unit_kerja_model->options('--Pilih Unit Kerja--');
            $data['jabatan_options'] = $this->jabatan_model->options('--Pilih Jabatan--');
            $data['title'] = '<i class="icon-ok"></i> Ajukan Data Pegawai';
            $data['page'] = $this->class_name . '/ajukan';
            $data['data_source'] = base_url($this->class_name . '/load_ajukan');
            $data['pegawai_source'] = base_url($this->class_name . '/search_pegawai');
            $data['lokasikerja_options'] = $this->detail_komponen_gaji_os_model->options_lokasi();
            $data['lokasicabang_options'] = $this->lokasi_kerja_model->options_kelas('--Pilih Cabang--');
            $data['penempatan_source'] = base_url($this->class_name . '/get_penempatan');
            $data['cabang_source'] = base_url($this->class_name . '/get_cabang');
            $data['jabatan_source'] = base_url($this->class_name . '/get_jabatan');


            $data['button_group'] = array(
                anchor('pegawai/', '<i class="icon-home"></i> Kembali', array('id' => 'button-add', 'class' => 'btn'))
            );

            $this->load->view('template', $data);
        }
    }



    // Bagian APPROVAL YA
    public function approve($id, $st) 
    {
        $message  = array(false, 'Proses gagal', 'Proses gagal.', '');
        $stat_apr = 'F';

        if (strtoupper($this->session->userdata('grup_pusat')) == 'T') {
            $stat_apr = 'F';
            if ($this->session->userdata('act') == '4')
                $stat_apr = 'T';
        }

        if ($this->jatuh_tempo_pkwt_model->approve(hgenerator::decode_npp($id), $st)) {

                    $db = $this->db->query("SELECT nama,apr_by FROM hr_pegawai WHERE nik='$id'");
                    $nama = '';
                    $apr_by = '';
                    $apr_tanggal = date('d-m-Y H:i:s');
                    foreach ($db->result_array() as $row) {
                        $nama = $row['nama'];
                        $apr_by = $row['apr_by'];
                        
                    }                             
                             
                    $nik_s = $this->session->userdata('nik_session');
                            $keterangan = 'Perubahan data Pegawai <b>' . $nama . '</b> tanggal ';
                            $keterangan .= date('d-m-Y H:i:s', strtotime($apr_tanggal)) . ' s/d ' . date('d-m-Y H:i:s', strtotime($apr_tanggal));
                            $keterangan .= ' ' . hgenerator::statu_approve($st);

                         
                                
                                $data_notif = array(
                                    'nik' => $apr_by,
                                    'keterangan' =>  $keterangan,
                                    'eksekutor' => $nik_s,
                                    'status' =>'f'
                                );
                                $this->hr_notif_model->create($data_notif);//print_debug($db);
            
            
            
            $message = array(true, 'Proses Berhasil', 'Proses berhasil.', '#content_table');
        }
        
        echo json_encode($message);
    }

    // function ini untuk mrnyimpan data pokok pegawai
    public function simpanManual() {
        $id = $this->input->post('id');

        # Cek status user yang melakukan perubahan data [Admin Pusat, Admin Cabang, Pegawai]
        $approve_admin_cabang = 'F';
        $approve_admin_pusat = 'F';
        $stat_apr = 'F';
        //$a =$this->session->userdata('act');
        //print_debug($a);
        if (strtoupper($this->session->userdata('grup_pusat')) == 'T') {
            if ($this->session->userdata('act') == '4') {
                # Admin Pusat
                $approve_admin_pusat = 'T';
                $stat_apr = 'T';
            } else {
                # Admin Cabang
                $approve_admin_cabang = 'T';
            }
        } else {
            # Pegawai
            # cek lokasi kerja pegawai di kantor pusat atau cabang
            # Jika di kantor pusat, maka approval admin cabang di by-pass, langsung ke admin pusat
            $this->load->model('referensi_cabang_model');
            $this->load->model('parameter_model');

            $kantor_pusat = $this->parameter_model->get('kantor_pusat');
            $kd_cabang_yang_login = $this->session->userdata('kd_cabang');
            $data_cabang = $this->referensi_cabang_model->get_data(array('a.kd_cabang' => $kd_cabang_yang_login));
            $posisi_cabang = '';

            if ($data_cabang->num_rows() > 0) {
                $posisi_cabang = $data_cabang->row()->kd_cabang_induk;
            }

            if ($kantor_pusat == $posisi_cabang || $kantor_pusat == $kd_cabang_yang_login) {
                $approve_admin_cabang = 'T';
            }
        }
        
        $jenis_pegawai = $this->input->post('jenis_kerja_pegawai');
        $select_wilayah = $this->input->post('select_wilayah');

        $klik = $this->input->post('chkBoxb');
        //print_debug($klik);

        $this->form_validation->set_rules('txtnik_hide', 'NIK', 'required|callback_cek_nik');
        $this->form_validation->set_rules('nama', 'Nama', 'required|callback_cek_redudance');
        $this->form_validation->set_rules('no_ktp', 'No KTP', 'required|callback_cek_blokir|min_length[16]');
        $this->form_validation->set_rules('rekening', 'No Rekening', 'required');
        $this->form_validation->set_rules('jenis_kerja_pegawai', 'Jenis Kerja Pegawai', 'required');
        $this->form_validation->set_rules('status_kerja_pegawai', 'Status kerja pegawai', 'required');
        $this->form_validation->set_rules('status_aktif', 'Status Aktif', 'required');

        $this->form_validation->set_rules('select_wilayah', 'Pengguna', 'required');
        $this->form_validation->set_rules('select_cabang', 'Cabang', 'required');
        $this->form_validation->set_rules('select_jabatan', 'Jabatan', 'required');
        $this->form_validation->set_rules('status_pajak', 'Status Pajak', 'required');
//id_plafond_gaji_direksi

        if($select_wilayah=='1'){

        if ($jenis_pegawai=='02'){
        $this->form_validation->set_rules('id_plafond_gaji_dasar', 'Komponen Gaji Peg Dasar', 'required');            
        }else if ($jenis_pegawai=='01') {
        $this->form_validation->set_rules('kd_grade', 'Grade', 'required');      
        $this->form_validation->set_rules('kd_level_grade', 'Level Grade', 'required');      
        $this->form_validation->set_rules('kd_level_jabatan', 'Level Jabatan', 'required'); 
        $this->form_validation->set_rules('kd_level_salary', 'Level Gaji', 'required');                               
        }else if ($jenis_pegawai=='03') {
        $this->form_validation->set_rules('id_plafond_gaji_dasar', 'Komponen Gaji Peg Dasar', 'required');                                           
        }else if ($jenis_pegawai=='05') {
        $this->form_validation->set_rules('id_plafond_gaji_direksi', 'Komponen Gaji Peg Direksi', 'required');                                        
        }
            
        }else{
        $this->form_validation->set_rules('kd_wil_umk', 'UMK', 'required'); 
        }
        



        
        
        //$this->form_validation->set_rules('nama', 'Nama Lengkap (tanpa gelar)', 'required|callback_cek_redudance');
 //       $this->form_validation->set_rules('tmp_lahir', 'Tempat Lahir', 'required|callback_cek_redudance');
//        $this->form_validation->set_rules('tgl_lahir', 'Tanggal Lahir', 'required|callback_cek_redudance');
//        $this->form_validation->set_rules('st_rumah_dinas', 'Rumah Dinas', 'required');

        $this->form_validation->set_message('valid_email', '<b>%s</b> Harus valid.');
//        $this->form_validation->set_rules('foto', 'Foto Pegawai', 'callback_cekFoto');
//        $this->form_validation->set_rules('file_ktp', 'KTP Pegawai', 'callback_cektypektp');
//        $this->form_validation->set_rules('file_npwp', 'NPWP Pegawai', 'callback_cektypenpwp');
//        $this->form_validation->set_rules('file_jamsostek', 'BPJS Tenaga Kerja Pegawai', 'callback_cektypebpjstk');
//        $this->form_validation->set_rules('file_bpjsk', 'BPJS Kesehatan Pegawai', 'callback_cektypebpjsk');
//        $this->form_validation->set_rules('telpon', 'Telpon', 'required');
//        $this->form_validation->set_rules('mobile', 'Mobile 1', 'required');
//        $this->form_validation->set_rules('email', 'Email', 'required');

//        if ($klik == 'on') {
//            # Validation
//            # Validation Alamat
//            $this->form_validation->set_rules('alamat_ktp', 'Alamat KTP', 'required');
//            $this->form_validation->set_rules('rtrw_ktp', 'RT/RW KTP', 'required');
//            $this->form_validation->set_rules('rtrw_ktp', 'RT/RW KTP', 'max_length[10]');
//            $this->form_validation->set_rules('kd_pos_ktp', 'RT/RW', 'max_length[6]');
//            $this->form_validation->set_rules('kelurahan_ktp', 'Desa/Kelurahan KTP', 'required');
//            $this->form_validation->set_rules('kecamatan_ktp', 'Kecamatan KTP', 'required');
//            $this->form_validation->set_rules('select_propinsi_ktp', 'Propinsi KTP', 'required');
//            $this->form_validation->set_rules('select_kota_ktp', 'Kota KTP', 'required');
//        } else {
//            # Validation
//
//            $this->form_validation->set_rules('alamat_ktp', 'Alamat KTP', 'required');
//            $this->form_validation->set_rules('rtrw_ktp', 'RT/RW KTP', 'required');
//            $this->form_validation->set_rules('rtrw_ktp', 'RT/RW KTP', 'max_length[10]');
//            $this->form_validation->set_rules('kelurahan_ktp', 'Desa/Kelurahan KTP', 'required');
//            $this->form_validation->set_rules('kecamatan_ktp', 'Kecamatan KTP', 'required');
//            $this->form_validation->set_rules('select_propinsi_ktp', 'Propinsi KTP', 'required');
//            $this->form_validation->set_rules('select_kota_ktp', 'Kota KTP', 'required');
//            $this->form_validation->set_rules('alamat', 'Alamat', 'required');
//            $this->form_validation->set_rules('rtrw', 'RT/RW', 'max_length[10]');
//            $this->form_validation->set_rules('rtrw', 'RT/RW', 'required');
//            $this->form_validation->set_rules('kd_pos_ktp', 'RT/RW', 'max_length[6]');
//            $this->form_validation->set_rules('kd_pos', 'KD POS', 'max_length[6]');
//            $this->form_validation->set_rules('kelurahan', 'Kelurahan', 'required');
//            $this->form_validation->set_rules('kecamatan', 'Kecamatan', 'required');
//            $this->form_validation->set_rules('select_propinsi', 'Provinsi', 'required');
//            $this->form_validation->set_rules('select_kota', 'Kota', 'required');
//        }
//
//        if ($id == '') {
//            #Validation Kepegawaian
//            $this->form_validation->set_rules('status_kerja_pegawai', 'Status Kerja', 'required|callback_cek_redudance');
//            $this->form_validation->set_rules('select_cabang', 'Area', 'required');
//            $this->form_validation->set_rules('lokasi_penempatan', 'Lokasi Penempatan', 'required');
//            $this->form_validation->set_rules('select_unit_kerja', 'Unit Kerja', 'required');
//            $this->form_validation->set_rules('select_jabatan', 'Jabatan', 'required');
//            //$this->form_validation->set_rules('select_level', 'Pangkat Pegawai', 'required');
//            $this->form_validation->set_rules('select_roles', 'Informasi Login', 'required');
//        }
        
//        $txtnik_hide = $this->input->post('txtnik_hide');
//        if (!empty($id) && $id != $txtnik_hide) {
//            $this->form_validation->set_rules('is_ex_employee', 'Kolom Pernah terdaftar sebagai karyawan Bankaltim', 'required');
//            $this->form_validation->set_rules('ref_nik', 'Referensi NPP', 'required');
//        }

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
                if ($this->jatuh_tempo_pkwt_model->tambah_pegawai_baru_model_new()) {
                    $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', $red);
                    $this->access_right->activity_logs('add', 'Profil Pegawai');
                }
            } else {

                if ($this->jatuh_tempo_pkwt_model->edit_employee_model($approve_admin_cabang, $approve_admin_pusat)) {

                    // Proses upload file
                    $file_element_name = 'dokumen_pendukung';
                    // print_debug($file_element_name);
                    $attachment_path = FCPATH . 'file/dok_edit_profil/';
                    $config['upload_path'] = $attachment_path;
                    $config['allowed_types'] = 'doc|docx|zip|rar|pdf|jpg|jpeg|png|gif';
                    $config['file_name'] = 'dok' . date('YmdHis') . '-' . rand(0, 9);

                    $this->load->library('upload');
                    $this->upload->initialize($config);

                    if ($this->upload->do_upload($file_element_name)) {
                        $data_upload = $this->upload->data();
                        $this->jatuh_tempo_pkwt_model->simpan_dokumen_pendukung($data_upload, $insert_id);
                    } else {
                        //$message = array(false, 'Proses gagal', $this->upload->display_errors(), '');
                    }

                    if ($this->session->userdata('act') == '4') {
                        # Mengapprove perubahan data
                        $this->jatuh_tempo_pkwt_model->approve($id, 'T');
                    }

                    $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', base_url('pegawai'));
                    $this->access_right->activity_logs('edit', 'Profil Pegawai');
                }
            }

            // Proses upload foto
            $file_element_name = 'foto';

            # Mengupload file foto
            $this->upload_file('foto', $insert_id);

            # Mengupload file KK
            $this->upload_file('file_kk', $insert_id);


            # Mengupload file KTP
            $this->upload_file('file_ktp', $insert_id);

            # Mengupload file SIM
            $this->upload_file('file_sim', $insert_id);

            # Mengupload file NPWP
            $this->upload_file('file_npwp', $insert_id);

            # Mengupload file Jamsostek
            $this->upload_file('file_jamsostek', $insert_id);

            # Mengupload file Bpjs Kesehatan
            $this->upload_file('file_bpjsk', $insert_id);
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }
        echo json_encode($message);
    }

    /*
     *
     * METHOD UNTUK UPLOAD FILE
     * ------------------------
     * Memindahkan script untuk mengupload file yang sudah ada menjadi sebuah method supaya
     * bisa digunakan untuk mengupload file yang lainnya yang serupa.
     *
     * Edited by : Dena Agus Suseno  Dec, 17 2014
     *
     * @param  : type_file : foto, file_ktp, file_npwp, file_jamsostek
     *           nik       : NIK pegawai yang akan akan di upload file-nya.
     * @return : boolean;
     */

    public function upload_file($type_file, $nik) {
        $file_location = '';

        switch ($type_file) {
            case 'foto':
                $file_location = $this->attachment_path;
                break;
            case 'file_kk':
                $file_location = $this->kk_path;
                break;
            case 'file_ktp':
                $file_location = $this->ktp_path;
                break;
            case 'file_sim':
                $file_location = $this->sim_path;
                break;
            case 'file_npwp':
                $file_location = $this->npwp_path;
                break;
            case 'file_jamsostek':
                $file_location = $this->jamsostek_path;
                break;
            case 'file_bpjsk':
                $file_location = $this->bpjsk_path;
                break;
        }

        if (!empty($_FILES[$type_file]["name"]) && !empty($nik)) {
            $attachment_path = $file_location;
            $config['upload_path'] = $attachment_path;
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['file_name'] = $type_file . '-' . $nik;

            $this->load->library('upload');
            $this->upload->initialize($config);

            if ($this->upload->do_upload($type_file)) {

                $data_upload = $this->upload->data();

                /* PATH */
                $source = $attachment_path . $data_upload['file_name'];

                // Permission Configuration
                chmod($source, 0777);

                # Cek field dari tabel hr_pegawai_detail yang akan diupdate berdasarkan type_file
                switch ($type_file) {
                    case 'foto':
                        $data_save = array(
                            'foto' => $data_upload['file_name']
                        );
                        break;
                    case 'file_kk':
                        $data_save = array(
                            'file_kk' => $data_upload['file_name']
                        );
                        break;
                    case 'file_ktp':
                        $data_save = array(
                            'file_ktp' => $data_upload['file_name']
                        );
                        break;
                    case 'file_sim':
                        $data_save = array(
                            'file_sim' => $data_upload['file_name']
                        );
                        break;
                    case 'file_npwp':
                        $data_save = array(
                            'file_npwp' => $data_upload['file_name']
                        );
                        break;
                    case 'file_jamsostek':
                        $data_save = array(
                            'file_jamsostek' => $data_upload['file_name']
                        );
                        break;
                    case 'file_bpjsk':
                        $data_save = array(
                            'file_bpjsk' => $data_upload['file_name']
                        );
                        break;
                }

                $pegawai_data = $this->jatuh_tempo_pkwt_model->get_by_id($nik);
                $pegawai = $pegawai_data->row();
                $file_path = $attachment_path . $pegawai->foto;
                $file_kk_path = $this->kk_path . $pegawai->file_kk;
                $file_ktp_path = $this->ktp_path . $pegawai->file_ktp;
                $file_sim_path = $this->sim_path . $pegawai->file_sim;
                $file_npwp_path = $this->npwp_path . $pegawai->file_npwp;
                $file_jamsostek_path = $this->jamsostek_path . $pegawai->file_jamsostek;
                $file_bpjsk_path = $this->bpjsk_path . $pegawai->file_bpjsk;

                switch ($type_file) {
                    case 'foto':
                        if (file_exists($file_path) && !empty($pegawai->foto)) {
                            unlink($file_path);
                        }
                        break;
                    case 'file_kk':
                        if (file_exists($file_kk_path) && !empty($pegawai->file_kk)) {
                            unlink($file_kk_path);
                        }
                        break;
                    case 'file_ktp':
                        if (file_exists($file_ktp_path) && !empty($pegawai->file_ktp)) {
                            unlink($file_ktp_path);
                        }
                        break;
                    case 'file_sim':
                        if (file_exists($file_sim_path) && !empty($pegawai->file_sim)) {
                            unlink($file_sim_path);
                        }
                        break;

                    case 'file_npwp':
                        if (file_exists($file_npwp_path) && !empty($pegawai->file_npwp)) {
                            unlink($file_npwp_path);
                        }
                        break;
                    case 'file_jamsostek':
                        if (file_exists($file_jamsostek_path) && !empty($pegawai->file_jamsostek)) {
                            unlink($file_jamsostek_path);
                        }
                        break;
                    case 'file_bpjsk':
                        if (file_exists($file_bpjsk_path) && !empty($pegawai->file_bpjsk)) {
                            unlink($file_bpjsk_path);
                        }
                        break;
                }

                # Cek otentikasi user yang melakukan perubahan data
                $apr = "F";
                if (strtoupper($this->session->userdata('grup_pusat')) == 'T') {
                    $apr = "F";

                    if ($this->session->userdata('act') == '4') {
                        $apr = "T";
                    }
                }

                $this->jatuh_tempo_pkwt_model->save_foto($data_save, array('nik' => $nik, 'apr' => $apr));

                $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
            }

            @unlink($_FILES[$type_file]);
        }
    }

    public function cek_redudance() {
        $id = $this->input->post('id');
        $nama = $this->input->post('nama');

        $nama = strtolower($nama);
        $namax = $this->input->post('nama');
        $tmp_lahir = $this->input->post('tmp_lahir');
        $tgl_lahir = $this->input->post('tgl_lahir');
        $status_kerja = $this->input->post('status_kerja_pegawai');
        //print_debug($status_kerja);


        $cond = array(
            'LOWER(a.nama)' => $nama
        );

//        if (!empty($status_kerja)) {
//        $cond['LOWER(a.nama)'] = $nama;
//       
//        }
        //  print_debug($cond);

        if (!empty($status_kerja)) {
            $cond['a.status_kerja'] = $status_kerja;
        }
        if (!empty($tgl_lahir)) {
            $cond['b.tgl_lahir'] = hgenerator::switch_tanggal($tgl_lahir);
        }
        if (!empty($tmp_lahir)) {
            $cond['b.tmp_lahir'] = $tmp_lahir;
        }




        $cek = $this->jatuh_tempo_pkwt_model->get_data_simple($cond);
        //print_debug($cek);
        if ($cek->num_rows() > 0) {
            $pegawai = $cek->row()->nik;
            if ($id == $pegawai) {
                return TRUE;
            } else {
                $this->form_validation->set_message('cek_redudance', '%s <b>' . $namax . '</b> sudah ada didatabase.');
                return FALSE;
            }
        } else {
            return TRUE;
        }
    }


    public function cek_blokir() {
        $id = $this->input->post('id');
        $this->load->model('phk_pegawai_model');
        $kode = $this->input->post('no_ktp');
        //print_debug($kode);
        //print_debug($kode);

        $cond = array(
            'a.no_ktp' => $kode,
            'a.kd_phk' => '3'
        );




        $cek = $this->phk_pegawai_model->get_data($cond);

        //print_debug($this->db->last_query());
        if ($cek->num_rows() > 0) {
            $pegawai = $cek->row()->no_ktp;
            $nama = $cek->row()->nama;
            //print_debug($pegawai);
            if ($id == $pegawai) {
                return TRUE;
            } else {
                $this->form_validation->set_message('cek_blokir', '%s <b>' . $kode . ' atas nama ' . $nama . ' </b>Pegawai masuk daftar blokir.');
                return FALSE;
            }
        } else {
            return TRUE;
        }
    }

    public function cek_nik() {
        $id = $this->input->post('id');

        $kode = $this->input->post('txtnik_hide');
        //print_debug($kode);
        //print_debug($kode);

        $cond = array(
            'a.nik' => $kode
        );




        $cek = $this->jatuh_tempo_pkwt_model->get_data_simple($cond);

        //print_debug($this->db->last_query());
        if ($cek->num_rows() > 0) {
            $pegawai = $cek->row()->nik;
            //print_debug($pegawai);
            if ($id == $pegawai) {
                return TRUE;
            } else {
                $this->form_validation->set_message('cek_nik', '%s <b>' . $kode . '</b> sudah ada didatabase.');
                return FALSE;
            }
        } else {
            return TRUE;
        }
    }

    public function delete_attachment($insert_id, $stat_apr) {
        $attachment_path = $this->attachment_path;
        if (!empty($insert_id)) {
            $data = $this->jatuh_tempo_pkwt_model->get_detail(array('nik' => $insert_id, 'apr' => $stat_apr))->get();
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

    public function cekFoto($id) {
        $file_element_name = 'foto';
        //Mengecek inputan kosong atau bukan
        /*
          if (empty($_FILES[$file_element_name]["name"])) {
          $this->form_validation->set_message('cekFoto', 'Foto Pegawai harus diisi.');
          return FALSE;
          } else
         */
        if (!empty($_FILES[$file_element_name]["name"])) {
            //return TRUE; //Mengecek Lanscape atau Portrait
            $image_info = getimagesize($_FILES[$file_element_name]["tmp_name"]);
            $image_width = $image_info[0];
            $image_height = $image_info[1];

            if (($image_width > $image_height) || ($image_width == $image_height)) {
                $this->form_validation->set_message('cekFoto', 'Layout Foto Pegawai harus Portrait');
                return FALSE;
            } else {
                //return TRUE; //Mengecek type file foto
                $tipe_file = $_FILES[$file_element_name]["type"];
                $size_file = !empty($_FILES[$file_element_name]["size"]) ? ($_FILES[$file_element_name]["size"] / 1024) : 0;
                $ext = array('image/gif', 'image/jpg', 'image/jpeg', 'image/png');
                if (!in_array($tipe_file, $ext)) {
                    $this->form_validation->set_message('cekFoto', 'Foto Pegawai yang diupload harus bertipe *.gif, *.jpg, *.jpeg, atau *.png');
                    return FALSE;
                } else {
                    if ($size_file <= 200) {
                        return TRUE;
                    } else {
                        $this->form_validation->set_message('cekFoto', 'Max. Ukuran file diupload 200 Kb');
                        return FALSE;
                    }
                }
            }
        }
    }

    /* Image Validation Controller : tutorial by : Dena Agus Suseno and edited by Dena Agus Suseno for PT.Solmit Bangun Indonesia */

    public function cektypektp($id) {

        $file_element_name = 'file_ktp';


        // print_debug($file_element_name);
        if (!empty($_FILES[$file_element_name]["name"])) {
            //return TRUE; //Mengecek Lanscape atau Portrait
            $image_info = getimagesize($_FILES[$file_element_name]["tmp_name"]);
            $image_width = $image_info[0];
            $image_height = $image_info[1];


            //return TRUE; //Mengecek type file foto
            $tipe_file = $_FILES[$file_element_name]["type"];
            $ext = array('image/gif', 'image/jpg', 'image/jpeg', 'image/png');
            if (!in_array($tipe_file, $ext)) {
                $this->form_validation->set_message('cektypektp', 'File KTP Pegawai yang diupload harus bertipe *.gif, *.jpg, *.jpeg, atau *.png');
                return FALSE;
            }
        }
    }

    public function cektypenpwp($id) {

        $file_element_name = 'file_npwp';


        // print_debug($file_element_name);
        if (!empty($_FILES[$file_element_name]["name"])) {
            //return TRUE; //Mengecek Lanscape atau Portrait
            $image_info = getimagesize($_FILES[$file_element_name]["tmp_name"]);
            $image_width = $image_info[0];
            $image_height = $image_info[1];


            //return TRUE; //Mengecek type file foto
            $tipe_file = $_FILES[$file_element_name]["type"];
            $ext = array('image/gif', 'image/jpg', 'image/jpeg', 'image/png');
            if (!in_array($tipe_file, $ext)) {
                $this->form_validation->set_message('cektypenpwp', 'File NPWP Pegawai yang diupload harus bertipe *.gif, *.jpg, *.jpeg, atau *.png');
                return FALSE;
            }
        }
    }

    public function cektypebpjstk($id) {

        $file_element_name = 'file_jamsostek';


        // print_debug($file_element_name);
        if (!empty($_FILES[$file_element_name]["name"])) {
            //return TRUE; //Mengecek Lanscape atau Portrait
            $image_info = getimagesize($_FILES[$file_element_name]["tmp_name"]);
            $image_width = $image_info[0];
            $image_height = $image_info[1];


            //return TRUE; //Mengecek type file foto
            $tipe_file = $_FILES[$file_element_name]["type"];
            $ext = array('image/gif', 'image/jpg', 'image/jpeg', 'image/png');
            if (!in_array($tipe_file, $ext)) {
                $this->form_validation->set_message('cektypebpjstk', 'File BPJS Tenaga Kerja Pegawai yang diupload harus bertipe *.gif, *.jpg, *.jpeg, atau *.png');
                return FALSE;
            }
        }
    }

    public function cektypebpjsk($id) {

        $file_element_name = 'file_bpjsk';


        // print_debug($file_element_name);
        if (!empty($_FILES[$file_element_name]["name"])) {
            //return TRUE; //Mengecek Lanscape atau Portrait
            $image_info = getimagesize($_FILES[$file_element_name]["tmp_name"]);
            $image_width = $image_info[0];
            $image_height = $image_info[1];


            //return TRUE; //Mengecek type file foto
            $tipe_file = $_FILES[$file_element_name]["type"];
            $ext = array('image/gif', 'image/jpg', 'image/jpeg', 'image/png');
            if (!in_array($tipe_file, $ext)) {
                $this->form_validation->set_message('cektypebpjsk', 'File BPJS Kesehatan Pegawai yang diupload harus bertipe *.gif, *.jpg, *.jpeg, atau *.png');
                return FALSE;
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

        if (empty($id)) {
            $judul = 'Tambah';
        } else {
            $judul = 'Edit';

            $nik_s = $this->session->userdata('nik_session');
            $otor = $this->access_right->get_role('data');
            $condition['a.nik'] = $kode;
            if ($otor == '1') {
                $condition["(a.nik = '{$kode}' AND a.nik = '{$nik_s}')"] = NULL;
                              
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
            $condition[$status] = NULL;
                // $condition['a.kd_cabang'] = $this->access_right->group_otor();
            }
            
            $db = $this->jatuh_tempo_pkwt_model->get_detail($condition)->get();            
            if ($db->num_rows() > 1) {
            $condition['e.apr'] = 'F';
            }else{
            $condition['e.apr'] = 'T';    
            }
            $db = $this->jatuh_tempo_pkwt_model->data($condition)->get();

            if ($db->num_rows() > 0) {
                $row = $db->row();
                
                $data['default'] = $row;
            } else {
                hprotection::injection();
            }
        }

        $data['title'] = '<i class="icon-user"></i> ' . $judul . ' Profil Pegawai';
        $data['title_keluarga'] = '<i class="icon-user-md"></i> Data Keluarga Pegawai';
        $data['title_pendidikan'] = '<i class="icon-book"></i> Data Pendidikan Pegawai';
        $data['title_pelatihan'] = '<i class="icon-text-width"></i> Data Pelatihan Pegawai';
        //$data['title_kompetensi'] = '<i class="icon-text-width"></i> Data Kompetensi Pegawai';
        $data['title_karir'] = '<i class="icon-chevron-up"></i> Data Pengalaman Kerja Pegawai';
        $data['title_jabatan'] = '<i class="icon-briefcase"></i> Data Riwayat Mutasi Pegawai';
        $data['title_movement'] = '<i class="icon-asterisk"></i> Data Riwayat Movement Pegawai';
        $data['title_perubahan_status'] = '<i class="icon-asterisk"></i> Data Riwayat Status Kepegawaian';

        $data['page'] = $this->class_name . '/tambah';
        $data['form_action'] = $this->class_name . '/simpanManual';
        $data['kota_source'] = base_url($this->class_name . '/get_kota');
        $data['cabang_source'] = base_url($this->class_name . '/get_cabang');
        $data['penempatan_source'] = base_url($this->class_name . '/get_penempatan');
        $data['jabatan_source'] = base_url($this->class_name . '/get_jabatan');
        $data['umk_source'] = base_url($this->class_name . '/get_umk');


        $data['data_source_keluarga'] = base_url($this->class_name . '/load_keluarga'); //Keluarga
        $data['data_source_pendidikan'] = base_url($this->class_name . '/load_pendidikan'); //Pendidikan
        $data['data_source_pelatihan'] = base_url($this->class_name . '/load_pelatihan'); //Pelatihan
        $data['data_source_karir'] = base_url($this->class_name . '/load_karir'); //Karir
        //$data['data_source_kompetensi'] = base_url($this->class_name . '/load_kompetensi'); //Karir
        $data['data_source_jabatan'] = base_url($this->class_name . '/load_jabatan'); //Jabatan
        $data['data_source_movement'] = base_url($this->class_name . '/load_movement'); //Pangkat
        $data['data_source_perubahan_status'] = base_url($this->class_name . '/load_perubahan_status'); //Perubahan status
        $data['tempat_lahir'] = $this->kota_model->options();

        $data['button_group'] = array(
            anchor('pegawai', '<i class="icon-home"></i> Kembali', array('id' => 'button-add', 'class' => 'btn'))
        );
        $data['button_group_keluarga'] = array(
            anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add-keluarga', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id, \'#form-content-keluarga\')', 'data-source' => base_url('pegawai_keluarga/form_keluarga/0/' . $kode_nik)))
        );
        $data['button_group_pendidikan'] = array(
            anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add-pendidikan', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id, \'#form-content-pendidikan\')', 'data-source' => base_url('pegawai_pendidikan/form_pendidikan/0/' . $kode_nik)))
        );
        //$data['button_group_kompetensi'] = array(
//            anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add-kompetensi', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id, \'#form-content-kompentensi\')', 'data-source' => base_url('pegawai_kompetensi/form_kompetensi/0/' . $kode_nik)))
//        );
        $data['button_group_pelatihan'] = array(
            anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add-pelatihan', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id, \'#form-content-pelatihan\')', 'data-source' => base_url('pegawai_pelatihan/form_pelatihan/0/' . $kode_nik)))
        );
        $data['button_group_karir'] = array(
            anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add-karir', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id, \'#form-content-karir\')', 'data-source' => base_url('pegawai_karir/form_karir/0/' . $kode_nik)))
        );
        $data['button_group_jabatan'] = array(
            //anchor('mutasi_jabatan', '<i class="icon-plus"></i> Tambah Data Jabatan Tetap', array('class' => 'btn yellow', 'target' => '_blank')),
            anchor(null, '<i class="icon-plus"></i>Tambah Data Mutasi', array('id' => 'button-add-mutasi', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id, \'#form-content-jabatan\')', 'data-source' => base_url('mutasi_jabatan/tambah/0/' . $kode_nik))),
           // anchor('jabatan_rangkap', '<i class="icon-plus"></i> Tambah Data Jabatan Sementara', array('class' => 'btn yellow', 'target' => '_blank'))
        );
        $data['button_group_pangkat'] = array(
            anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add-pangkat', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id, \'#form-content-pangkat\')', 'data-source' => base_url('pangkat_pegawai/add/0/' . $kode_nik)))

                // anchor('pangkat_pegawai', '<i class="icon-plus"></i> Tambah Data', array('class' => 'btn yellow', 'target' => '_blank'))
        );
        $data['button_group_perubahan_status'] = array(
            anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add-status', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id, \'#form-content-status\')', 'data-source' => base_url('perubahan_status_kepegawaian/add/0/' . $kode_nik)))


                // anchor('perubahan_status_kepegawaian', '<i class="icon-plus"></i> Tambah Data', array('class' => 'btn yellow', 'target' => '_blank'))
        );

        $data['tgl_lahir'] = ''; //date('d-m-Y');
        $data['tgl_masuk'] = ''; //date('d-m-Y');
        $data['tgl_capeg'] = ''; //date('d-m-Y');
        $data['tanggal_sk'] = ''; //date('d-m-Y');

        $this->load->model('kota_model');
        $this->load->model('propinsi_model');
        $this->load->model('lokasi_kerja_model');
        $this->load->model('ref_wilayah_model');
        $this->load->model('jabatan_model');
        $this->load->model('level_pendidikan_model');
        $this->load->model('roles_model');
        $this->load->model('keluarga_status_model');
        $this->load->model('detail_komponen_gaji_os_model');
        
        $this->load->model('level_grade_model');
        $this->load->model('grade_model');
        $this->load->model('jabatan_level_model');        
        $this->load->model('plafond_gaji_direksi_model');
        $this->load->model('komponen_gaji_dasar_model'); 


        $data['status_options'] = $this->status_pegawai_model->options('--Pilih Status Pegawai--');
        $data['jenis_options'] = $this->status_pegawai_model->options_jenis('--Semua--');
        $data['kota_options'] = $this->kota_model->options('--Pilih Kota--');
        $data['propinsi_options'] = $this->propinsi_model->options('--Pilih Provinsi--');
        $data['level_options'] = $this->level_pendidikan_model->optionskode('--Pilih Level--');
        $data['wilayah_options'] = $this->ref_wilayah_model->options('--Pilih Sektor--');

        $data['namagrade_options'] = $this->level_grade_model->options_grade('--Semua--');
        $data['grade_options'] = $this->grade_model->options();
        $data['gaji_direksi_options'] = $this->plafond_gaji_direksi_model->options();
        $data['gaji_dasar_options'] = $this->komponen_gaji_dasar_model->options();
        $data['levelgrade_source'] = base_url($this->class_name . '/get_levelgrade');         
        $data['lvljabatan_options'] = $this->jabatan_level_model->options_jabatan();
        $data['leveljabatan_source'] = base_url($this->class_name . '/get_leveljabatan');  
        
        //$data['lokasikerja_options'] = $this->lokasi_kerja_model->options('--Pilih Area--');
        $data['lokasikerja_options'] = $this->detail_komponen_gaji_os_model->options_lokasi();
        $data['lokasicabang_options'] = $this->lokasi_kerja_model->options_kelas('--Pilih Cabang--');
        $data['lokasipenempatan_options'] = $this->lokasi_kerja_model->options_lokasi();
        //$data['lokasipenempatan_options'] = $this->lokasi_kerja_model->options('--Pilih Lokasi Penempatan--');
        //$data['unitkerja_options'] = $this->unit_kerja_model->options('--Pilih Unit Kerja--');
        $data['jabatan_options'] = $this->jabatan_model->options('--Pilih Jabatan--');
        $data['roles_options'] = $this->roles_model->options('--Pilih Roles--');
        $data['keluargastatus_options'] = $this->keluarga_status_model->options('');

        $this->load->view('template', $data);
    }


    public function get_leveljabatan() {
        $this->load->model('jabatan_level_model');
        $kode = $this->input->post('kode');
        $selected = $this->input->post('selected');

        $options = array(null => '--Pilih Level Grade--');

        if (!empty($kode)) {
            $data = $this->jabatan_level_model->get_data(array('a.kd_level_grade' => $kode));
            foreach ($data->result() as $value) {
                $options[$value->kd_level_jabatan] = $value->nama_level_jabatan;
            }
        }

        echo json_encode(hgenerator::array_to_option($options, $selected));
    }    




    public function get_levelgrade() {
        $this->load->model('level_grade_model');
        $kode = $this->input->post('kode');
        $selected = $this->input->post('selected');

        $options = array(null => '--Pilih Level Grade--');

        if (!empty($kode)) {
            $data = $this->level_grade_model->get_data(array('a.kd_grade' => $kode));
            foreach ($data->result() as $value) {
                $options[$value->kd_level_grade] = $value->nama_level_grade;
            }
        }

        echo json_encode(hgenerator::array_to_option($options, $selected));
    }    






    public function tambah_detail($id = '', $kode_nik = null) {

        $data['id'] = str_replace('-', ' ', $id);
        $kode_nik = str_replace(' ', '-', $id);
        $kode = str_replace(' ', '-', $id);
        $data['kode'] = $kode;

        if (empty($id)) {
            $judul = 'Tambah';
        } else {
            $judul = 'Detail';


            $db = $this->rpt_penilaian_kinerja_ob_model->get_by_id_detail($kode);
            if ($db->num_rows() > 0) {
                $row = $db->row();
                $data['default'] = $row;
            }
        }

        $data['title'] = '<i class="icon-zoom-in"></i> ' . $judul . ' Penilaian Kinerja';
      

        $data['page'] = $this->class_name . '/tampil_detail';


        
        $data['data_source_pk'] = base_url($this->class_name . '/load_pk_detail_ob'); //Penilaian Kiner
 
        //$this->load->view('template', $data);
        $this->load->view($this->class_name . '/tampil_detail', $data);
    }

   public function load_pk_detail_ob($page = 0) {
        $this->load->model('penilaian_kinerja_model');

        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array(
            "Bulan", 1, 1,
            "Tahun", 1, 1,
            "Hasil Pekerjaan", 1, 1,
            "Personal", 1, 1,
            "Kehadiran", 1, 1,
            "Comment User", 1, 1,
            "Indikator", 1, 1);
            //"Aksi", 1, 2);



        $table->header = $header;
        $table->align = array('aksi' => 'center',
            'tahun' => 'center',
            'bulan' => 'center',
            'hasil_pekerjaan' => 'center',
            'personal' => 'center',
            'kehadiran' => 'center',
            'comment_user' => 'justify',
            'indikator' => 'center'
            );
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;
        $table->id = "t_detil_status";
        $table->model = 'penilaian_kinerja_model->data_table_detail_ob';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }


    public function compare($id = '', $kode_nik = null) 
    {
        $data['id']   = str_replace('-', ' ', $id);
        $kode_nik     = str_replace(' ', '-', $id);
        $kode         = str_replace(' ', '-', $id);
        $data['kode'] = $kode;

        if (empty($id)) {
            $judul = 'Tambah';
        } else {
            $judul = 'Bandingkan Data';
            $db = $this->jatuh_tempo_pkwt_model->get_by_id($kode, false);
            //echo '<pre>';
            //print_r($db->result());
            if ($db->num_rows() > 0) {
                $row = $db->result();

                $default = array();
                foreach ($row as $value) {
                    $idx = 0;
                    if ($value->apr_detail == 'F') {
                        $idx = 1;
                    }
                    $default[$idx] = $value;
                }

                if (!isset($default[1])) {
                    $default[1] = $default[0];
                } else {
                    if (!isset($default[0])) {
//                        if (is_array($default[1])) {
                        $default_0 = array();
                        foreach ((array) $default[1] as $key_0 => $value_0) {
                            $default_0[$key_0] = '';
                        }
                        $default[0] = (object) $default_0;
//                        }
                    }
                }

                $data['default'] = $default;
                //echo'<pre>';
//                print_debug($default[0]);
            }
        }

        $data['title'] = '<i class="icon-zoom-in"></i> ' . $judul . ' Profil Pegawai';
        $data['title_keluarga'] = '<i class="icon-user-md"></i> Data Keluarga Pegawai';
        $data['title_pendidikan'] = '<i class="icon-book"></i> Data Pendidikan Pegawai';
        $data['title_pelatihan'] = '<i class="icon-text-width"></i> Data Pelatihan Pegawai';
        $data['title_karir'] = '<i class="icon-chevron-up"></i> Data Pengalaman Kerja Pegawai';
        $data['title_jabatan'] = '<i class="icon-briefcase"></i> Data Riwayat Mutasi Pegawai';
        $data['title_movement'] = '<i class="icon-asterisk"></i> Data Riwayat Movement Pegawai';
        $data['title_perubahan_status'] = '<i class="icon-chevron-up"></i> Data Perubahan Status Pegawai';

        $data['page'] = $this->class_name . '/compare';
        $data['form_action'] = $this->class_name . '/simpanManual';

        $data['data_source_keluarga'] = base_url($this->class_name . '/load_keluarga_detail'); //Keluarga
        $data['data_source_pendidikan'] = base_url($this->class_name . '/load_pendidikan_detail'); //Pendidikan
        $data['data_source_pelatihan'] = base_url($this->class_name . '/load_pelatihan_detail'); //Pelatihan
        $data['data_source_karir'] = base_url($this->class_name . '/load_karir_detail'); //Karir
        $data['data_source_status'] = base_url($this->class_name . '/load_perubahan_status_detail'); //status
        $data['data_source_jabatan'] = base_url($this->class_name . '/load_jabatan_detail'); //Jabatan
        $data['data_source_movement'] = base_url($this->class_name . '/load_movement_detail'); //Pangkat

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
        //$this->load->model('lokasi_penempatan_model');
        $this->load->model('unit_kerja_model');
        $this->load->model('jabatan_model');
        $this->load->model('level_pendidikan_model');
        $this->load->model('roles_model');

        $data['kota_options'] = $this->kota_model->options('--Pilih Kota--');
        $data['propinsi_options'] = $this->propinsi_model->options('--Pilih Provinsi--');
        $data['level_options'] = $this->level_pendidikan_model->optionskode('--Pilih Level--');
        $data['lokasikerja_options'] = $this->lokasi_kerja_model->options('--Pilih Area--');
        $data['lokasipenempatan_options'] = $this->lokasi_kerja_model->options('--Pilih Lokasi Penempatan--');
        $data['unitkerja_options'] = $this->unit_kerja_model->options('--Pilih Unit Kerja--');
        $data['jabatan_options'] = $this->jabatan_model->options('--Pilih Jabatan--');
        $data['roles_options'] = $this->roles_model->options('--Pilih Roles--');

        //$this->load->view('template', $data);
        $this->load->view($this->class_name . '/compare', $data);
    }

    public function edit($id) {
        // buat pemanggilan form edit
        $this->tambah(hprotection::text_decrypt($id));
    }

    public function detail($id = '') {
        if (empty($id))
            $id = $this->input->post('id');
        $this->tambah_detail($id);
    }



 

 
 

    public function cekNik($id) {

        $cek = $this->jatuh_tempo_pkwt_model->get_data(array('a.nik' => $id));
        if ($cek->num_rows() > 0) {
            $this->form_validation->set_message('cekNik', 'Nomer NPP <b>' . $id . '</b> sudah digunakan.');
            return FALSE;
        } else {
            return TRUE;
        }
    }


    //Load HISTORY PANGKAT
    public function load_movement($page = 0) {
        $this->load->model('movement_pegawai_model');
        $this->load->library("custom_table");

        $table = new stdClass();
        //$header[0] = array("Pangkat", 1, 1, "No. NPPGP", 1, 1, "Tanggal NPPGP", 1, 1, "Tanggal Berlaku", 1, 1, "Keterangan", 1, 1, "Aksi", 1, 1);
        //$header[0] = array("NPP Yang Diganti", 1, 1, "Nama Pegawai Yang Diganti", 1, 1, "Area", 1, 1, "tanggal", 1, 1, "Status", 1, 1);
        $header[0] = array("NPP", 1, 2, "Nama", 1, 2, "Area", 1, 2, "Tanggal dibuat", 1, 2, "Back Up", 2, 1, "Status", 1, 2);
        $table->header = $header;
        $table->align = array('tanggal_absen' => 'center', 'status' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;

        $table->model = 'movement_pegawai_model->data_table_pegawai';
        $table->limit = $this->limit_pro;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }




    //Fungsi untuk mencetak Laporan Daftar Pegawai dalam bentuk PDF
    public function pdf() {
        if ($this->access_right->otoritas('print', true)) {
            $this->load->library("custom_table");
            $this->load->helper('hpdf');

            $pdf = new hpdf('A4');

            $pdf->judul('PENILAIAN KINERJA PEGAWAI');

            $table = new stdClass();

        $header[0] = array(
            "No", 1, 2,
            "NPP", 1, 2, 
            "Nama", 1, 2, 
            "Jabatan", 1, 2,
            "Tempat Bekerja", 1, 2,
            "KPI", 4, 1,
            "Test Product", 4, 1,
            "Bina Fisik", 1, 2);

        $header[1] = array(
            "Triw 1", 1, 1,
            "Triw 2", 1, 1,
            "Triw 3", 1, 1,
            "Triw 4", 1, 1,
            "Triw 1", 1, 1,
            "Triw 2", 1, 1,
            "Triw 3", 1, 1,
            "Triw 4", 1, 1);
            
        $table->header = $header;
        $table->align = array(
            'triw1_kpi' => 'center',
            'triw2_kpi' => 'center',
            'triw3_kpi' => 'center',
            'triw4_kpi' => 'center',
            'triw1_tp' => 'center',
            'triw2_tp' => 'center',
            'triw3_tp' => 'center',
            'triw4_tp' => 'center',
            'binsik' => 'center'
            );


            $table->style = "table";
            $table->numbering = false;
            $table->info_cell = false;
            $table->kolom = 13;

            $table->model = 'rpt_penilaian_kinerja_ob_model->data_table_laporan';
            $data = $this->custom_table->generate($table);
            //print_r($data) ;
            $pdf->html($data['table']);
            $pdf->cetak('PENILAIAN_KINERJA_PEGAWAI_' . date('Ymdhis'));
        }
    }

    // Fungsi untuk mencetak Laporan Daftar Pegawai dalam bentuk EXCEL
    public function excel() {
        $this->load->library('excel');
		$this->excel->setActiveSheetIndex(0);
		$this->excel->getActiveSheet()->setTitle('Penilaian_kinerja');
        $this->excel->getActiveSheet()->getSheetView()->setZoomScale(70);  
        $this->excel->getActiveSheet()->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(4,5);


     
        $condition = array();
        $condition_backup = array();
        $condition_leave = array();
        $nik_s = $this->session->userdata('nik_session');
        $txtnik = $this->input->post('txtnik');
        $txtnik =  str_replace("'","''",$txtnik);
        $explode_nik = explode(' - ', $txtnik);

        $select_nama = $this->input->post('select_nama');
        $select_wilayah = $this->input->post('select_wilayah');
        $select_cabang_pengguna = $this->input->post('select_cabang');
        $select_cabang_penempatan = $this->input->post('select_lokasi_penempatan');
        $select_jabatan = $this->input->post('select_jabatan');
        $select_tahun = $this->input->post('periode_tahun');
        
    


        if (!empty($txtnik))
            $condition['LOWER(b.nik) LIKE ' . " '%" . strtolower($explode_nik[0]) . "%' "] = null;
        if (!empty($select_nama))
            $condition['LOWER(b.nama) LIKE ' . " '%" . strtolower($select_nama) . "%' "] = null;
        if (!empty($select_wilayah))
            $condition['b.kd_wilayah'] = $select_wilayah;
        $nm_cabang='';
        if (!empty($select_cabang_pengguna)){
        $cabang = $this->db->query("select nama_cabang from hr_ref_cabang where kd_cabang='$select_cabang_pengguna'");
        $nm_cabang=$cabang->row()->nama_cabang; 
            $condition['b.kd_cabang'] = $select_cabang_pengguna;
            }
        if (!empty($select_cabang_penempatan))
            $condition['b.kd_cabang_penempatan'] = $select_cabang_penempatan;
        if (!empty($select_jabatan))
            $condition['b.kd_jabatan'] = $select_jabatan;





            
        if (!empty($select_tahun)){
            $condition['a.tahun'] = $select_tahun;
        }else{
            $select_tahun=date('Y');
            $condition['a.tahun'] = $select_tahun;
        }
            
        
        $condition["b.status_aktif<>'f'"] = null;
        $condition["b.jenis_peg<>'04'"] = null;   

        //print_debug($periode_tahun);
            $obdriver = '(';
            $obdriver .= " right(b.kd_jabatan,2) = '01' ";
            $obdriver .= " OR right(b.kd_jabatan,2) = '02'";
            $obdriver .= " OR right(b.kd_jabatan,2) = '12'";
            $obdriver .= " OR right(b.kd_jabatan,2) = '15'";
            $obdriver .= " OR right(b.kd_jabatan,2) = '57'";
            $obdriver .= ')';
            $condition[$obdriver] = NULL;

            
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

        $this->excel->getActiveSheet()->mergeCells('A1:AZ1');
        $this->excel->getActiveSheet()->mergeCells('A2:AZ2'); 
        $this->excel->getActiveSheet()->mergeCells('A3:AZ3');
        $this->excel->getActiveSheet()->mergeCells('A4:AZ4');

        
        $this->excel->getActiveSheet()->getStyle('A1:AZ4')->applyFromArray($styleJudul);
        $this->excel->getActiveSheet()->getStyle('A6:AZ7')->applyFromArray($styleHeader);

        $this->excel->getActiveSheet()->getStyle('A1:AZ4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $this->excel->getActiveSheet()->getStyle('A6:AZ7')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A6:AZ7')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A6:AZ7')->getAlignment()->setWrapText(true);
        $this->excel->getActiveSheet()->getStyle('A6:AZ7')->getBorders()->getOutline()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
        $this->excel->getActiveSheet()->getStyle('A6:AZ7')->getBorders()->getInside()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(15);              
		$this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('O')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('P')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('Q')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('R')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('S')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('T')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('U')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('V')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('W')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('X')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('Y')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('Z')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AA')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AB')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AC')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AD')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AE')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AF')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AG')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AH')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AI')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AJ')->setWidth(15);              
		$this->excel->getActiveSheet()->getColumnDimension('AK')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AL')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AM')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AN')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AO')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AP')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AQ')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AR')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AS')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AT')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AU')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AV')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AW')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AX')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AY')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AZ')->setWidth(15);

        //$this->excel->getActiveSheet()->getRowDimension('5')->setRowHeight(5); 
                       
        $this->excel->getActiveSheet()->setCellValue('A1', 'PENILAIAN KINERJA PEGAWAI' ); 
        $this->excel->getActiveSheet()->setCellValue('A2', 'PT. ARTDECO SEJAHTERA ABADI PERIODE '); 
        $this->excel->getActiveSheet()->setCellValue('A3', $nm_cabang );       
        $this->excel->getActiveSheet()->setCellValue('A4', 'PERIODE TAHUN ' . $select_tahun );        

        $this->excel->getActiveSheet()->mergeCells('A6:A7'); 
        $this->excel->getActiveSheet()->mergeCells('B6:B7');
        $this->excel->getActiveSheet()->mergeCells('C6:C7');
        $this->excel->getActiveSheet()->mergeCells('D6:D7');
        $this->excel->getActiveSheet()->mergeCells('E6:H6');
        $this->excel->getActiveSheet()->mergeCells('I6:L6');
        $this->excel->getActiveSheet()->mergeCells('M6:P6');
        $this->excel->getActiveSheet()->mergeCells('Q6:T6');
        $this->excel->getActiveSheet()->mergeCells('U6:X6');
        $this->excel->getActiveSheet()->mergeCells('Y6:AB6');
        $this->excel->getActiveSheet()->mergeCells('AC6:AF6');
        $this->excel->getActiveSheet()->mergeCells('AG6:AJ6');
        $this->excel->getActiveSheet()->mergeCells('AK6:AN6');
        $this->excel->getActiveSheet()->mergeCells('AO6:AR6');
        $this->excel->getActiveSheet()->mergeCells('AS6:AV6');
        $this->excel->getActiveSheet()->mergeCells('AW6:AZ6');

        
        $this->excel->getActiveSheet()->setCellValue('A6', 'No');
        $this->excel->getActiveSheet()->setCellValue('B6', 'Nama');      
        $this->excel->getActiveSheet()->setCellValue('C6', 'Jabatan');
        $this->excel->getActiveSheet()->setCellValue('D6', 'Tempat Bekerja');        
        $this->excel->getActiveSheet()->setCellValue('E6', 'Januari');
        $this->excel->getActiveSheet()->setCellValue('E7', 'Hasil Pekerjaan');        
        $this->excel->getActiveSheet()->setCellValue('F7', 'Personal');        
        $this->excel->getActiveSheet()->setCellValue('G7', 'Kehadiran');
        $this->excel->getActiveSheet()->setCellValue('H7', 'Comment user');
        $this->excel->getActiveSheet()->setCellValue('I6', 'Februari');
        $this->excel->getActiveSheet()->setCellValue('I7', 'Hasil Pekerjaan');        
        $this->excel->getActiveSheet()->setCellValue('J7', 'Personal');        
        $this->excel->getActiveSheet()->setCellValue('K7', 'Kehadiran');
        $this->excel->getActiveSheet()->setCellValue('L7', 'Comment user');
        $this->excel->getActiveSheet()->setCellValue('M6', 'Maret');
        $this->excel->getActiveSheet()->setCellValue('M7', 'Hasil Pekerjaan');        
        $this->excel->getActiveSheet()->setCellValue('N7', 'Personal');        
        $this->excel->getActiveSheet()->setCellValue('O7', 'Kehadiran');
        $this->excel->getActiveSheet()->setCellValue('P7', 'Comment user');
        $this->excel->getActiveSheet()->setCellValue('Q6', 'April');
        $this->excel->getActiveSheet()->setCellValue('Q7', 'Hasil Pekerjaan');        
        $this->excel->getActiveSheet()->setCellValue('R7', 'Personal');        
        $this->excel->getActiveSheet()->setCellValue('S7', 'Kehadiran');
        $this->excel->getActiveSheet()->setCellValue('T7', 'Comment user');
        $this->excel->getActiveSheet()->setCellValue('U6', 'Mei');
        $this->excel->getActiveSheet()->setCellValue('U7', 'Hasil Pekerjaan');        
        $this->excel->getActiveSheet()->setCellValue('V7', 'Personal');        
        $this->excel->getActiveSheet()->setCellValue('W7', 'Kehadiran');
        $this->excel->getActiveSheet()->setCellValue('X7', 'Comment user');                
        $this->excel->getActiveSheet()->setCellValue('Y6', 'Juni');
        $this->excel->getActiveSheet()->setCellValue('Y7', 'Hasil Pekerjaan');        
        $this->excel->getActiveSheet()->setCellValue('Z7', 'Personal');        
        $this->excel->getActiveSheet()->setCellValue('AA7', 'Kehadiran');
        $this->excel->getActiveSheet()->setCellValue('AB7', 'Comment user'); 
        $this->excel->getActiveSheet()->setCellValue('AC6', 'Juli');
        $this->excel->getActiveSheet()->setCellValue('AC7', 'Hasil Pekerjaan');        
        $this->excel->getActiveSheet()->setCellValue('AD7', 'Personal');        
        $this->excel->getActiveSheet()->setCellValue('AE7', 'Kehadiran');
        $this->excel->getActiveSheet()->setCellValue('AF7', 'Comment user');
                
        $this->excel->getActiveSheet()->setCellValue('AG6', 'Agustus');
        $this->excel->getActiveSheet()->setCellValue('AG7', 'Hasil Pekerjaan');        
        $this->excel->getActiveSheet()->setCellValue('AH7', 'Personal');        
        $this->excel->getActiveSheet()->setCellValue('AI7', 'Kehadiran');
        $this->excel->getActiveSheet()->setCellValue('AJ7', 'Comment user');
               
        $this->excel->getActiveSheet()->setCellValue('AK6', 'September');
        $this->excel->getActiveSheet()->setCellValue('AK7', 'Hasil Pekerjaan');        
        $this->excel->getActiveSheet()->setCellValue('AL7', 'Personal');        
        $this->excel->getActiveSheet()->setCellValue('AM7', 'Kehadiran');
        $this->excel->getActiveSheet()->setCellValue('AN7', 'Comment user');
                
        $this->excel->getActiveSheet()->setCellValue('AO6', 'Oktober');
        $this->excel->getActiveSheet()->setCellValue('AO7', 'Hasil Pekerjaan');        
        $this->excel->getActiveSheet()->setCellValue('AP7', 'Personal');        
        $this->excel->getActiveSheet()->setCellValue('AQ7', 'Kehadiran');
        $this->excel->getActiveSheet()->setCellValue('AR7', 'Comment user'); 
               
        $this->excel->getActiveSheet()->setCellValue('AS6', 'November');
        $this->excel->getActiveSheet()->setCellValue('AS7', 'Hasil Pekerjaan');        
        $this->excel->getActiveSheet()->setCellValue('AT7', 'Personal');        
        $this->excel->getActiveSheet()->setCellValue('AU7', 'Kehadiran');
        $this->excel->getActiveSheet()->setCellValue('AV7', 'Comment user');
        
        $this->excel->getActiveSheet()->setCellValue('AW6', 'Desember');
        $this->excel->getActiveSheet()->setCellValue('AW7', 'Hasil Pekerjaan');        
        $this->excel->getActiveSheet()->setCellValue('AX7', 'Personal');        
        $this->excel->getActiveSheet()->setCellValue('AY7', 'Kehadiran');
        $this->excel->getActiveSheet()->setCellValue('AZ7', 'Comment user');
                          
        $this->db->select('a.nik,b.nama,c.nama_pengguna,d.nama_jabatan,e.nama_cabang,f.nama_cabang_penempatan');
        $this->db->from('hr_mpeg_penilaian_kinerja' . ' a');
        $this->db->join('hr_pegawai'. ' b', 'a.nik = b.nik', 'left');
        $this->db->join('hr_pengguna' . ' c', 'c.kd_pengguna = b.kd_wilayah', 'left');
        $this->db->join('hr_ref_jabatan' . ' d', 'd.kd_jabatan = b.kd_jabatan', 'left');
        $this->db->join('hr_ref_cabang' . ' e', 'e.kd_cabang = b.kd_cabang', 'left');
        $this->db->join('hr_ref_cabang_penempatan' . ' f', 'f.kd_cabang_penempatan = b.kd_cabang_penempatan', 'left');
        $this->db->where_condition($condition);
        $this->db->order_by('a.nik','asc');
        $this->db->group_by('a.nik,b.nama,c.nama_pengguna,d.nama_jabatan,e.nama_cabang,f.nama_cabang_penempatan');
        $hasil =$this->db->get();
        //print_debug($condition);

        
        $row=8;
        $no=1;

        //print_debug($condition);

        
        foreach ($hasil->result() as $item_utama)
        {       
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'AZ'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
       	   $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'AZ'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'AZ'.$row)->getAlignment()->setWrapText(true);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'AZ'.$row)->applyFromArray($styleIsi); 
           //$this->excel->getActiveSheet()->getStyle('C'.$row.':'.'G'.$row)->getNumberFormat()->setFormatCode('#,##0'); 

           $nik = $item_utama->nik;

  
            $sql="select * from hr_mpeg_penilaian_kinerja where nik='$nik' and bulan='01' and tahun='$select_tahun' ";
                  $query2 = $this->db->query($sql); 
                $hp01=0;           
                $ps01=0;
                $kh01=0;
                $cu01='';
                foreach ($query2->result() as $item)
                {    
                    $hp01 = $item->hasil_pekerjaan;
                    $ps01 = $item->personal;
                    $kh01 = $item->kehadiran;
                    $cu01 = strip_tags($item->comment_user);

                }  


            $sql="select * from hr_mpeg_penilaian_kinerja where nik='$nik' and bulan='02' and tahun='$select_tahun' ";
                  $query2 = $this->db->query($sql); 
                $hp02=0;           
                $ps02=0;
                $kh02=0;
                $cu02='';
                foreach ($query2->result() as $item)
                {    
                    $hp02 = $item->hasil_pekerjaan;
                    $ps02 = $item->personal;
                    $kh02 = $item->kehadiran;
                    $cu02 = strip_tags($item->comment_user);

                }  


            $sql="select * from hr_mpeg_penilaian_kinerja where nik='$nik' and bulan='03' and tahun='$select_tahun' ";
                  $query2 = $this->db->query($sql); 
                $hp03=0;           
                $ps03=0;
                $kh03=0;
                $cu03='';
                foreach ($query2->result() as $item)
                {    
                    $hp03 = $item->hasil_pekerjaan;
                    $ps03 = $item->personal;
                    $kh03 = $item->kehadiran;
                    $cu03 = strip_tags($item->comment_user);

                }  

            $sql="select * from hr_mpeg_penilaian_kinerja where nik='$nik' and bulan='04' and tahun='$select_tahun' ";
                  $query2 = $this->db->query($sql); 
                $hp04=0;           
                $ps04=0;
                $kh04=0;
                $cu04='';
                foreach ($query2->result() as $item)
                {    
                    $hp04 = $item->hasil_pekerjaan;
                    $ps04 = $item->personal;
                    $kh04 = $item->kehadiran;
                    $cu04 = strip_tags($item->comment_user);

                }  

            $sql="select * from hr_mpeg_penilaian_kinerja where nik='$nik' and bulan='05' and tahun='$select_tahun' ";
                  $query2 = $this->db->query($sql); 
                $hp05=0;           
                $ps05=0;
                $kh05=0;
                $cu05='';
                foreach ($query2->result() as $item)
                {    
                    $hp05 = $item->hasil_pekerjaan;
                    $ps05 = $item->personal;
                    $kh05 = $item->kehadiran;
                    $cu05 = strip_tags($item->comment_user);

                }  


            $sql="select * from hr_mpeg_penilaian_kinerja where nik='$nik' and bulan='06' and tahun='$select_tahun' ";
                  $query2 = $this->db->query($sql); 
                $hp06=0;           
                $ps06=0;
                $kh06=0;
                $cu06='';
                foreach ($query2->result() as $item)
                {    
                    $hp06 = $item->hasil_pekerjaan;
                    $ps06 = $item->personal;
                    $kh06 = $item->kehadiran;
                    $cu06 = strip_tags($item->comment_user);

                }  


            $sql="select * from hr_mpeg_penilaian_kinerja where nik='$nik' and bulan='07' and tahun='$select_tahun' ";
                  $query2 = $this->db->query($sql); 
                $hp07=0;           
                $ps07=0;
                $kh07=0;
                $cu07='';
                foreach ($query2->result() as $item)
                {    
                    $hp07 = $item->hasil_pekerjaan;
                    $ps07 = $item->personal;
                    $kh07 = $item->kehadiran;
                    $cu07 = strip_tags($item->comment_user);

                }  


            $sql="select * from hr_mpeg_penilaian_kinerja where nik='$nik' and bulan='08' and tahun='$select_tahun' ";
                  $query2 = $this->db->query($sql); 
                $hp08=0;           
                $ps08=0;
                $kh08=0;
                $cu08='';
                foreach ($query2->result() as $item)
                {    
                    $hp08 = $item->hasil_pekerjaan;
                    $ps08 = $item->personal;
                    $kh08 = $item->kehadiran;
                    $cu08 = strip_tags($item->comment_user);

                }  


            $sql="select * from hr_mpeg_penilaian_kinerja where nik='$nik' and bulan='09' and tahun='$select_tahun' ";
                  $query2 = $this->db->query($sql); 
                $hp09=0;           
                $ps09=0;
                $kh09=0;
                $cu09='';
                foreach ($query2->result() as $item)
                {    
                    $hp09 = $item->hasil_pekerjaan;
                    $ps09 = $item->personal;
                    $kh09 = $item->kehadiran;
                    $cu09 = strip_tags($item->comment_user);

                }  


            $sql="select * from hr_mpeg_penilaian_kinerja where nik='$nik' and bulan='10' and tahun='$select_tahun' ";
                  $query2 = $this->db->query($sql); 
                $hp10=0;           
                $ps10=0;
                $kh10=0;
                $cu10='';
                foreach ($query2->result() as $item)
                {    
                    $hp10 = $item->hasil_pekerjaan;
                    $ps10 = $item->personal;
                    $kh10 = $item->kehadiran;
                    $cu10 = strip_tags($item->comment_user);

                }  


            $sql="select * from hr_mpeg_penilaian_kinerja where nik='$nik' and bulan='11' and tahun='$select_tahun' ";
                  $query2 = $this->db->query($sql); 
                $hp11=0;           
                $ps11=0;
                $kh11=0;
                $cu11='';
                foreach ($query2->result() as $item)
                {    
                    $hp11 = $item->hasil_pekerjaan;
                    $ps11 = $item->personal;
                    $kh11 = $item->kehadiran;
                    $cu11 = strip_tags($item->comment_user);

                }  


            $sql="select * from hr_mpeg_penilaian_kinerja where nik='$nik' and bulan='12' and tahun='$select_tahun' ";
                  $query2 = $this->db->query($sql); 
                $hp12=0;           
                $ps12=0;
                $kh12=0;
                $cu12='';
                foreach ($query2->result() as $item)
                {    
                    $hp12 = $item->hasil_pekerjaan;
                    $ps12 = $item->personal;
                    $kh12 = $item->kehadiran;
                    $cu12 = strip_tags($item->comment_user);

                }  

         $this->excel->getActiveSheet()->setCellValue('A'.$row, $no);
         $this->excel->getActiveSheet()->setCellValue('B'.$row, strtoupper($item_utama->nama)); 
         $this->excel->getActiveSheet()->setCellValue('C'.$row, $item_utama->nama_jabatan);
         $this->excel->getActiveSheet()->setCellValue('D'.$row, $item_utama->nama_cabang_penempatan);
         $this->excel->getActiveSheet()->setCellValue('E'.$row, $hp01);      
         $this->excel->getActiveSheet()->setCellValue('F'.$row, $ps01);          
         $this->excel->getActiveSheet()->setCellValue('G'.$row, $kh01);
         $this->excel->getActiveSheet()->setCellValue('H'.$row, $cu01);
         $this->excel->getActiveSheet()->setCellValue('I'.$row, $hp02);      
         $this->excel->getActiveSheet()->setCellValue('J'.$row, $ps02);          
         $this->excel->getActiveSheet()->setCellValue('K'.$row, $kh02);
         $this->excel->getActiveSheet()->setCellValue('L'.$row, $cu02);
         $this->excel->getActiveSheet()->setCellValue('M'.$row, $hp03);      
         $this->excel->getActiveSheet()->setCellValue('N'.$row, $ps03);          
         $this->excel->getActiveSheet()->setCellValue('O'.$row, $kh03);
         $this->excel->getActiveSheet()->setCellValue('P'.$row, $cu03);
         $this->excel->getActiveSheet()->setCellValue('Q'.$row, $hp04);      
         $this->excel->getActiveSheet()->setCellValue('R'.$row, $ps04);          
         $this->excel->getActiveSheet()->setCellValue('S'.$row, $kh04);
         $this->excel->getActiveSheet()->setCellValue('T'.$row, $cu04);
         $this->excel->getActiveSheet()->setCellValue('U'.$row, $hp05);      
         $this->excel->getActiveSheet()->setCellValue('V'.$row, $ps05);          
         $this->excel->getActiveSheet()->setCellValue('W'.$row, $kh05);
         $this->excel->getActiveSheet()->setCellValue('X'.$row, $cu05);
         $this->excel->getActiveSheet()->setCellValue('Y'.$row, $hp06);      
         $this->excel->getActiveSheet()->setCellValue('Z'.$row, $ps06);          
         $this->excel->getActiveSheet()->setCellValue('AA'.$row, $kh06);
         $this->excel->getActiveSheet()->setCellValue('AB'.$row, $cu06);
         $this->excel->getActiveSheet()->setCellValue('AC'.$row, $hp07);      
         $this->excel->getActiveSheet()->setCellValue('AD'.$row, $ps07);          
         $this->excel->getActiveSheet()->setCellValue('AE'.$row, $kh07);
         $this->excel->getActiveSheet()->setCellValue('AF'.$row, $cu07);
         $this->excel->getActiveSheet()->setCellValue('AG'.$row, $hp08);      
         $this->excel->getActiveSheet()->setCellValue('AH'.$row, $ps08);          
         $this->excel->getActiveSheet()->setCellValue('AI'.$row, $kh08);
         $this->excel->getActiveSheet()->setCellValue('AJ'.$row, $cu08);
         $this->excel->getActiveSheet()->setCellValue('AK'.$row, $hp09);      
         $this->excel->getActiveSheet()->setCellValue('AL'.$row, $ps09);          
         $this->excel->getActiveSheet()->setCellValue('AM'.$row, $kh09);
         $this->excel->getActiveSheet()->setCellValue('AN'.$row, $cu09);
         $this->excel->getActiveSheet()->setCellValue('AO'.$row, $hp10);      
         $this->excel->getActiveSheet()->setCellValue('AP'.$row, $ps10);          
         $this->excel->getActiveSheet()->setCellValue('AQ'.$row, $kh10);
         $this->excel->getActiveSheet()->setCellValue('AR'.$row, $cu10);
         $this->excel->getActiveSheet()->setCellValue('AS'.$row, $hp11);      
         $this->excel->getActiveSheet()->setCellValue('AT'.$row, $ps11);          
         $this->excel->getActiveSheet()->setCellValue('AU'.$row, $kh11);
         $this->excel->getActiveSheet()->setCellValue('AV'.$row, $cu11);                  
         $this->excel->getActiveSheet()->setCellValue('AW'.$row, $hp12);      
         $this->excel->getActiveSheet()->setCellValue('AX'.$row, $ps12);          
         $this->excel->getActiveSheet()->setCellValue('AY'.$row, $kh12);
         $this->excel->getActiveSheet()->setCellValue('AZ'.$row, $cu12);
                $no++;
        	$row++;      


             
        }     

    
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
        $this->excel->getActiveSheet()->mergeCells('A'.$rowttd1.':'.'AZ'.$rowttd1);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd1.':'.'AZ'.$rowttd1)->applyFromArray($styleIsi);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd1.':'.'AZ'.$rowttd1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd2=$rowttd1+1;
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd2.':'.'AZ'.$rowttd2)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('A'.$rowttd2.':'.'AZ'.$rowttd2);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd2.':'.'AZ'.$rowttd2)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd3=$rowttd2+1;
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd3.':'.'AZ'.$rowttd3)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('A'.$rowttd3.':'.'AZ'.$rowttd3);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd3.':'.'AZ'.$rowttd3)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $rowttd4=$rowttd3+6;
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd4.':'.'AZ'.$rowttd4)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('A'.$rowttd4.':'.'AZ'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd4.':'.'AZ'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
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
        
        $filename='Penilaian_kinerja.xls';
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'.$filename.'"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');  
    }

    function cetak_detail_pegawai($nik) 
    {
        $this->load->model('pegawai_keluarga_model');
        $this->load->model('pegawai_pendidikan_model');
        $this->load->model('pegawai_pelatihan_model');
        $this->load->model('pegawai_karir_model');
        $this->load->model('penghargaan_pegawai_model');
        $this->load->model('hukuman_pegawai_model');
        $nwnik = hgenerator::decode_npp($nik);
        $data['data_pegawai'] = $this->jatuh_tempo_pkwt_model->get_data(array('a.nik' => $nwnik));
        $data['data_keluarga'] = $this->pegawai_keluarga_model->get_data(array('a.nik' => $nwnik, "a.apr <> 'F' and a.apr <> 'E'" => null));
        $data['data_pendidikan'] = $this->pegawai_pendidikan_model->get_data(array('a.nik' => $nwnik, "a.apr <> 'F' and a.apr <> 'E'" => null));
        $data['data_kursus'] = $this->pegawai_pelatihan_model->get_data(array("a.nik" => $nwnik));
//        $data['data_kursus2'] = $this->pegawai_pelatihan_model->get_data_join(array("a.nik" => $nwnik, "a.apr <> 'F' and a.apr <> 'E'" => null,
//            "trim(a.nama_kursus) = trim(b.nama_diklat)" => null,
//            "a.tanggal_keluar = b.tanggal_akhir" => null));

//         $data['data_kursus'] = $this->pegawai_pelatihan_model->get_data(array("a.nik" => $nwnik, "a.apr <> 'F' and a.apr <> 'E'" => null,
//            "(a.is_auto = 'F' or  a.is_auto is null)" => null));
//        $data['data_kursus2'] = $this->pegawai_pelatihan_model->get_data_join(array("a.nik" => $nwnik, "a.apr <> 'F' and a.apr <> 'E'" => null,
//            "trim(a.nama_kursus) = trim(b.nama_diklat)" => null,
//            "a.tanggal_keluar = b.tanggal_akhir" => null));

        $data['data_karir'] = $this->pegawai_karir_model->get_data(array('a.nik' => $nwnik, "a.apr <> 'F' and a.apr <> 'E'" => null));
        $data['data_jabatan'] = $this->jatuh_tempo_pkwt_model->load_jabatan($nwnik);
        $data['data_pangkat'] = $this->jatuh_tempo_pkwt_model->load_pangkat($nwnik);
        //  print_debug($data['data_pangkat']);
        //$data['data_penghargaan'] = $this->penghargaan_pegawai_model->get_data(array('a.nik' => $nwnik));
        $data['data_hukuman'] = $this->hukuman_pegawai_model->get_data(array('a.nik' => $nwnik));

        $this->load->library("custom_table");
        $this->load->helper('hpdf');

        $pdf = new hpdf('A4');

        //$pdf->judul('Detail Pegawai');

        $pdf->html($this->load->view("pegawai/cetak/detail_pegawai", $data, true));
        $pdf->cetak($nwnik);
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


    public function get_cabang() {
        $this->load->model('lokasi_kerja_model');
        $kode = $this->input->post('kode');
        $selected = $this->input->post('selected');

        $options = array(null => '--Pilih Cabang--');

        if (!empty($kode)) {
            $data = $this->lokasi_kerja_model->get_data(array('a.kd_pengguna' => $kode));
            foreach ($data->result() as $value) {
                $options[$value->kd_cabang] = $value->nama_cabang;
            }
        }

        echo json_encode(hgenerator::array_to_option($options, $selected));
    }






    public function get_penempatan() {
        $this->load->model('penempatan_model');
        $kode = $this->input->post('kode');
        $kode = !empty($kode) ? ($kode) : '1';
        //print_debug($kode);
        $selected = $this->input->post('selected');
        
        $param = $this->db->query("select kd_cabang_induk,kd_pengguna from hr_ref_cabang where kd_cabang='$kode'");  
        $kd_cabang_induk=$param->row()->kd_cabang_induk;
        $kd_pengguna=$param->row()->kd_pengguna;


        $options = array(null => '--Pilih Penempatan--');

        if (!empty($kode)) {
            $data = $this->penempatan_model->get_data(array('a.kd_cabang' => $kd_cabang_induk,'a.kd_pengguna' => $kd_pengguna));
            foreach ($data->result() as $value) {
                $options[$value->kd_cabang_penempatan] = $value->nama_cabang_penempatan;
            }
        }

        echo json_encode(hgenerator::array_to_option($options, $selected));
    }


    public function get_umk() {
        $this->load->model('kota_model');
        $kode = $this->input->post('kode');
        $selected = $this->input->post('selected');

        $options = array(null => '--Pilih UMK--');



        $query = $this->db->query("select count(*) as tot from hr_pegawai a inner join hr_kota b 
       on a.kd_wil_umk=b.kd_kota where a.kd_cabang_penempatan='$kode'");
        $tot=$query->row()->tot;
        if ($tot > 0) {

        if (!empty($kode)) {
            $data = $this->jatuh_tempo_pkwt_model->get_umk(array('a.kd_cabang_penempatan' => $kode));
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


        echo json_encode(hgenerator::array_to_option($options, $selected));
    }


    public function get_npp() {
        $kode = 2; // $this->input->post('kode');
        if (!empty($kode)) {
            $thn = date('Y');
            $bln = date('m');
            $thn = substr($thn,2,2);
            $prefix_npp= $thn;
            
            $npp = $this->jatuh_tempo_pkwt_model->get_generate($prefix_npp);
        } else {
            $npp = '';
        }

        echo $npp;
        //echo json_encode($npp);
    }

    //add
    function employee_seleksi() {
        $unit_kerja = $this->input->post('unit_kerja');
        $lokasi_kerja = $this->input->post('lokasi_kerja');
        $this->load->model('tools');
        $this->jatuh_tempo_pkwt_model->limit = $this->pagesize;
        $this->jatuh_tempo_pkwt_model->offset = 0;
        $data['numrec'] = $this->jatuh_tempo_pkwt_model->count_pegawai();
        //$cekFlowPenempatan = $this->jatuh_tempo_pkwt_model->cekStatusFlowPenempatan();

        $data['data_last_cab'] = $this->tools->load_lokasi_spec($lokasi_kerja);
        $data['data_last_uk'] = $this->tools->load_unit_kerja_spec($unit_kerja);
        $data['nik_pegawai'] = $this->tools->load_nik_nama_pegawai();
        //$data['cekFlow'] = $cekFlowPenempatan->num_rows();
        $data['data_pegawai'] = $this->jatuh_tempo_pkwt_model->load_data_semua_pegawai();
        $data['level'] = $this->tools->get_level();
        $data['jabatan'] = $this->tools->get_jabatan();
        $data['data_unit_kerja'] = $this->tools->load_unit_kerja();
        $data['data_cabang'] = $this->tools->load_lokasi_kerja();
        $data['combo_tahun'] = $this->jatuh_tempo_pkwt_model->getComboTahun();
        $data['combo_jenjang'] = $this->jatuh_tempo_pkwt_model->getComboJenjang();
        $data['page'] = "master_pegawai_view/employee_seleksi";
        $data['approve'] = $this->utility->cekApprove($this->session->userdata('user_id'), $this->session->userdata('id_menu'));
        $this->load->view("template", $data);
    }

    function get_data() {
        if (isset($_POST['pageNumber']) && $_POST['pageNumber'] != NULL) {
            $idoffset = $_POST['pageNumber'] - 1;
        } else
            $idoffset = 0;
        $this->jatuh_tempo_pkwt_model->limit = $this->pagesize;
        $this->jatuh_tempo_pkwt_model->offset = $idoffset * $this->pagesize;
        $result['offset'] = 0;
        $result['numrec'] = $this->jatuh_tempo_pkwt_model->count_pegawai();
        $result['query'] = $this->jatuh_tempo_pkwt_model->load_data_semua_pegawai();
        $result['query_cetak'] = $this->jatuh_tempo_pkwt_model->return_query();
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
        $this->jatuh_tempo_pkwt_model->limit = $this->pagesize;
        $this->jatuh_tempo_pkwt_model->offset = $idoffset * $this->pagesize;
        $result['offset'] = 0;
        $result['numrec'] = $this->jatuh_tempo_pkwt_model->count_approval();
        $result['data_pegawai'] = $this->jatuh_tempo_pkwt_model->load_approval_pegawai();
        $this->load->view('master_pegawai_view/master_pegawai_approval_2', $result);
    }

    function add_new_employee_form() {
        $data['nik_perm'] = $this->jatuh_tempo_pkwt_model->load_permitaan();
        $data['data_permintaan'] = $this->jatuh_tempo_pkwt_model->load_no_seleksi_mdl();
        $data['page'] = "master_pegawai_view/master_pegawai_pilih_dan_penempatan";
        $this->load->view("template", $data);
    }

    function search_peg_sesuai($id_permintaan) {
        $nik_perm = $id_permintaan;
        $data['noid_peminta'] = $nik_perm;
        $data['data_permintaan'] = $this->jatuh_tempo_pkwt_model->load_no_seleksi_mdl($nik_perm);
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
            $data['propinsi'] = $this->jatuh_tempo_pkwt_model->load_propinsi();
            $data['kota'] = $this->jatuh_tempo_pkwt_model->load_kota();
            $data['data_pegawai'] = $this->jatuh_tempo_pkwt_model->load_data_from_seleksi();
            $data['data_permintaan'] = $this->jatuh_tempo_pkwt_model->load_permintaan_pegawai();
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
            $this->jatuh_tempo_pkwt_model->updateJmlPermintaan();
            $this->db->trans_complete();
            $tgl_sk = date('Y-m-d', strtotime($this->input->post('tgl_sk')));
            echo"<script> alert($tgl_sk)</script>";
            //------- isi log pegawai ------/
            $this->load->model('log_activity');
            $this->log_activity->insert_to_log('Menambah Data  Pegawai Baru');
            //------------------------------//
            $this->jatuh_tempo_pkwt_model->tambah_pegawai_baru_mdl();
            $data['data_pegawai'] = $this->jatuh_tempo_pkwt_model->load_data_semua_pegawai();
            $data['page'] = "master_pegawai_view/main";
            $this->load->view("template", $data);
        } else {
            echo"<script> alert('Nik Sudah Tersedia Harap Diulang....')</script>";
        }
    }

    function disabled_user() {
        $this->jatuh_tempo_pkwt_model->limit = 10;
        $this->jatuh_tempo_pkwt_model->offset = 0;
        $query = $this->jatuh_tempo_pkwt_model->load_data_semua_pegawai();
        $numrec = $this->jatuh_tempo_pkwt_model->count_pegawai();
        $data['numrec'] = $this->jatuh_tempo_pkwt_model->count_pegawai();
        $this->jatuh_tempo_pkwt_model->disabled_user_mdl();
    }

    function load_data_from_seleksi() {
        $this->load->model('tools');
        $data['data_pegawai'] = $this->jatuh_tempo_pkwt_model->load_data_from_seleksi();
        $data['no_seleksi'] = $this->jatuh_tempo_pkwt_model->load_no_seleksi_mdl();
        $data['nik_perm'] = $this->jatuh_tempo_pkwt_model->load_permitaan();
        $data['propinsi'] = $this->jatuh_tempo_pkwt_model->load_propinsi();
        $data['kota'] = $this->jatuh_tempo_pkwt_model->load_kota();
        $data['data_permintaan'] = $this->jatuh_tempo_pkwt_model->load_permintaan_pegawai();
        $data['page'] = "master_pegawai_view/master_pegawai_tambah";
        $this->load->view("template", $data);
    }

    function load_permintaan_pegawai() {
        $data['data_permintaan'] = $this->jatuh_tempo_pkwt_model->load_permintaan_pegawai();
        $data['page'] = "master_pegawai_view/master_pegawai_tambah";
        $this->load->view("template", $data);
    }

    function pencarian_pegawai() {
        $data['data_pegawai'] = $this->jatuh_tempo_pkwt_model->load_data_cari_pegawai();
        $data['page'] = "master_pegawai_view/main";
        $this->load->view("template", $data);
    }

    function edit_employee() {
        $kd_roles = $this->session->userdata('kd_roles');

        $this->jatuh_tempo_pkwt_model->limit = 10;
        $this->jatuh_tempo_pkwt_model->offset = 0;
        $query = $this->jatuh_tempo_pkwt_model->load_data_semua_pegawai();
        $numrec = $this->jatuh_tempo_pkwt_model->count_pegawai();
        $data['numrec'] = $this->jatuh_tempo_pkwt_model->count_pegawai();

        // isi log pegawai
        $this->load->model('log_activity');
        $this->log_activity->insert_to_log('Merubah Data  Pegawai');

        $this->jatuh_tempo_pkwt_model->edit_employee_mdl();
        $data['nik_pegawai'] = $this->tools->load_nik_nama_pegawai();
        $data['data_pegawai'] = $this->jatuh_tempo_pkwt_model->load_data_semua_pegawai();
        $data['page'] = "master_pegawai_view/main";
        $cekFlowPenempatan = $this->jatuh_tempo_pkwt_model->cekStatusFlowPenempatan();
        $data['cekFlow'] = $cekFlowPenempatan->num_rows();

        $this->index();
    }

    //add
    function add_employee_seleksi($jbsid) {
        $this->load->model('user_model');
        $data['title'] = "Tambah Pegawai Dari Seleksi Online";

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

        $data['rev_level'] = $this->jatuh_tempo_pkwt_model->load_ref_level();
        $data['rev_level_dll'] = $this->jatuh_tempo_pkwt_model->load_ref_level_2();
        $data['data_grup'] = $this->user_model->retrieve_grup_roles();
        $data['data_unit_kerja'] = $this->tools->load_unit_kerja();
        $data['data_cabang'] = $this->tools->load_lokasi_kerja();
        $data['data_jabatan'] = $this->tools->load_jabatan();
        $data['propinsi'] = $this->jatuh_tempo_pkwt_model->load_propinsi();
        $data['kota'] = $this->jatuh_tempo_pkwt_model->load_kota();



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
        $urutan = $this->jatuh_tempo_pkwt_model->count_by_year() + 1;
        echo $urutan;
    }

    function edit_pegawai($nik) {
        $lnik = $nik;
        $replacer = array("%20");
        $replacewith = array(" ");
        $nwnik = str_replace($replacer, $replacewith, $lnik);

        $data['title'] = "Master Pegawai Edit";
        $data['data_pegawai'] = $this->jatuh_tempo_pkwt_model->load_data_edit_pegawai($nwnik);
        $data['propinsi'] = $this->jatuh_tempo_pkwt_model->load_propinsi();
        $data['kota'] = $this->jatuh_tempo_pkwt_model->load_kota();
        $data['kompetensi'] = $this->jatuh_tempo_pkwt_model->load_kompetensi();
        $data['kompetensi_p'] = $this->jatuh_tempo_pkwt_model->load_kompetensi_pegawai($nwnik);
        $data['data_anak'] = $this->jatuh_tempo_pkwt_model->load_data_anak($nwnik);
        $data['data_sekolah'] = $this->jatuh_tempo_pkwt_model->load_pendidikan($nwnik);
        $data['data_kursus'] = $this->jatuh_tempo_pkwt_model->load_data_kursus($nwnik);
        $data['data_karir'] = $this->jatuh_tempo_pkwt_model->load_data_karir($nwnik);
        $data['data_jenjang'] = $this->jatuh_tempo_pkwt_model->load_ref_jenjang();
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
        $data['data_pegawai'] = $this->jatuh_tempo_pkwt_model->load_data_edit_pegawai($nwnik);
        $this->load->view("master_pegawai_view/detail", $data);
    }

    function approve_pegaawai_approval($nik) {
        $this->jatuh_tempo_pkwt_model->approve_pegaawai_approval_mdl($nik);
        $data['data_pegawai'] = $this->jatuh_tempo_pkwt_model->load_approval_pegawai();
        //------- isi log pegawai ------/
        $this->load->model('log_activity');
        $this->log_activity->insert_to_log('Menyetujui Perubahan Data  Pegawai');
        //------------------------------//  
        $data['data_unit_kerja'] = $this->tools->load_unit_kerja();
        $data['data_cabang'] = $this->tools->load_lokasi_kerja();
        //redirect('master_pegawai_controller/master_pegawai_controller/load_approval');
    }

    function reject_pegaawai_approval($nik) {
        $this->jatuh_tempo_pkwt_model->reject_approval_mdl($nik);
        //------- isi log pegawai ------/
        $this->load->model('log_activity');
        $this->log_activity->insert_to_log('Menolak Perubahan Data  Pegawai');
        //------------------------------//  
        $data['data_unit_kerja'] = $this->tools->load_unit_kerja();
        $data['data_cabang'] = $this->tools->load_lokasi_kerja();
        $data['data_pegawai'] = $this->jatuh_tempo_pkwt_model->load_approval_pegawai();
        $data['page'] = "master_pegawai_view/master_pegawai_approval";
        $this->load->view("template", $data);
    }

    function send_mail() {
        $this->jatuh_tempo_pkwt_model->sendmail();
    }

    function insert_anak() {
        $this->jatuh_tempo_pkwt_model->add_anak_mdl();
    }

    function insert_anak_edit() {
        $this->jatuh_tempo_pkwt_model->add_anak_mdl_edit();
    }

    function insert_pendidikan() {
        $this->jatuh_tempo_pkwt_model->add_pendidikan_mdl();
        $this->insert_kompetensi_pendidikan();
    }

    function insert_pendidikan_edit() {
        $this->jatuh_tempo_pkwt_model->add_pendidikan_mdl_edit();
        $this->insert_kompetensi_pendidikan();
    }

    function insert_kompetensi() {
        $this->jatuh_tempo_pkwt_model->add_kompetensi_pelatihan_mdl();
    }

    function insert_kompetensi_pendidikan() {
        $this->jatuh_tempo_pkwt_model->add_kompetensi_pendidikan_mdl();
    }

    function insert_kompetensi_pelatihan() {
        $this->jatuh_tempo_pkwt_model->add_kompetensi_pelatihan();
    }

    function insert_kursus() {
        $this->jatuh_tempo_pkwt_model->add_kursus_mdl();
    }

    function insert_kursus_edit() {
        $this->jatuh_tempo_pkwt_model->add_kursus_mdl_edit();
    }

    function insert_karir() {
        $this->jatuh_tempo_pkwt_model->add_karir_mdl();
    }

    function insert_karir_edit() {
        $this->jatuh_tempo_pkwt_model->add_karir_mdl();
    }

    function update_anak() {
        $aksi = $this->input->post('aksi');
        if ($aksi == 'E') {
            $this->jatuh_tempo_pkwt_model->update_anak_mdl();
        }
        if ($aksi == 'D') {
            $this->jatuh_tempo_pkwt_model->delete_anak_mdl();
        }
        if ($aksi == 'A') {
            $this->jatuh_tempo_pkwt_model->add_anak_mdl_from_edit();
        }
    }

    function update_kompetensi_pelatihan() {
        $this->jatuh_tempo_pkwt_model->update_kompetensi_pelatihan();
    }

    function update_pendidikan() {
        $aksi = $this->input->post('aksi');
        if ($aksi == 'E') {
            $this->jatuh_tempo_pkwt_model->update_pendidikan();
        }
        if ($aksi == 'D') {
            $this->jatuh_tempo_pkwt_model->delete_pendidikan_mdl();
        }
        if ($aksi == 'A') {
            $this->jatuh_tempo_pkwt_model->add_pendidikan_mdl_edit();
        }
    }

    function update_kursus() {
        $aksi = $this->input->post('aksi');
        if ($aksi == 'E') {
            $this->jatuh_tempo_pkwt_model->update_kursus_mdl();
        }
        if ($aksi == 'D') {
            $this->jatuh_tempo_pkwt_model->delete_kursus_mdl();
        }
        if ($aksi == 'A') {
            $this->jatuh_tempo_pkwt_model->add_kursus_mdl_edit();
        }
    }

    function update_karir() {
        $aksi = $this->input->post('aksi');
        if ($aksi == 'E') {
            $this->jatuh_tempo_pkwt_model->update_karir_mdl();
        }
        if ($aksi == 'D') {
            $this->jatuh_tempo_pkwt_model->delete_karir_mdl();
        }
        if ($aksi == 'A') {
            $this->jatuh_tempo_pkwt_model->add_karir_mdl();
        }
    }

    function delete_anak() {
        $this->jatuh_tempo_pkwt_model->delete_anak_mdl();
    }

    function delete_pendidikan() {
        $this->jatuh_tempo_pkwt_model->delete_pendidikan_mdl();
    }

    function delete_kursus() {
        $this->jatuh_tempo_pkwt_model->delete_kursus_mdl();
    }

    function delete_karir() {
        $this->jatuh_tempo_pkwt_model->delete_karir_mdl();
    }

    function delete_kompetensi() {
        $this->jatuh_tempo_pkwt_model->delete_kompetensi();
    }

    function view_detail_perbedaaan($nik) {
        $lnik = $nik;
        $replacer = array("%20");
        $replacewith = array(" ");
        $nwnik = str_replace($replacer, $replacewith, $lnik);
        $data['data_pegawai'] = $this->jatuh_tempo_pkwt_model->load_data_edit_pegawai($nwnik);
        $data['data_pegawai_1'] = $this->jatuh_tempo_pkwt_model->compare_1($nwnik);
        $data['data_pegawai_2'] = $this->jatuh_tempo_pkwt_model->compare_2($nwnik);
        $data['data_anak'] = $this->jatuh_tempo_pkwt_model->load_data_anak($nwnik);
        $data['data_sekolah'] = $this->jatuh_tempo_pkwt_model->load_pendidikan($nwnik);
        $data['data_kursus'] = $this->jatuh_tempo_pkwt_model->load_data_kursus($nwnik);
        $data['data_karir'] = $this->jatuh_tempo_pkwt_model->load_data_karir($nwnik);
        //*Get Beda Anak*//
        $data['data_anak_update'] = $this->jatuh_tempo_pkwt_model->load_data_anak_update($nwnik);
        $data['data_sekolah_update'] = $this->jatuh_tempo_pkwt_model->load_pendidikan_update($nwnik);
        $data['data_kursus_update'] = $this->jatuh_tempo_pkwt_model->load_data_kursus_update($nwnik);
        $data['data_karir_update'] = $this->jatuh_tempo_pkwt_model->load_data_karir_update($nwnik);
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

    function cetak_profil_pegawai($nik) {
        $lnik = $nik;
        $replacer = array("%20");
        $replacewith = array(" ");
        $nwnik = str_replace($replacer, $replacewith, $lnik);
        $data['data_pegawai'] = $this->jatuh_tempo_pkwt_model->load_data_edit_pegawai($nwnik);
        $data['data_anak'] = $this->jatuh_tempo_pkwt_model->load_data_anak($nwnik);
        $data['data_sekolah'] = $this->jatuh_tempo_pkwt_model->load_pendidikan($nwnik);
        $data['data_kursus'] = $this->jatuh_tempo_pkwt_model->load_data_kursus($nwnik);
        $data['data_karir'] = $this->jatuh_tempo_pkwt_model->load_data_karir($nwnik);
        $data['data_jabatan'] = $this->jatuh_tempo_pkwt_model->load_jabatan($nwnik);
        $data['data_pangkat'] = $this->jatuh_tempo_pkwt_model->load_pangkat($nwnik);
        $data['data_penghargaan'] = $this->jatuh_tempo_pkwt_model->load_penghargaan($nwnik);
        $data['data_hukuman'] = $this->jatuh_tempo_pkwt_model->load_hukuman($nwnik);
        $this->load->view("pegawai/cetak/cetak_detailed_pegawai", $data);
    }

    function simpanProfilManual() {
        $this->jatuh_tempo_pkwt_model->tambah_pegawai_baru_mdl_new();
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
        $savepokok = $this->jatuh_tempo_pkwt_model->tambah_pegawai_baru_mdl_new();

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

                $saveanak = $this->jatuh_tempo_pkwt_model->add_anak_by_seleksi($data_anak);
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

                $savependidikan = $this->jatuh_tempo_pkwt_model->add_pendidikan_by_seleksi($data_pendidikan);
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

                $savekursus = $this->jatuh_tempo_pkwt_model->add_kursus_by_seleksi($data_kursus);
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

                $savekarir = $this->jatuh_tempo_pkwt_model->add_karir_by_seleksi($data_karir);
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

        $save = $this->jatuh_tempo_pkwt_model->save_profil();
        if ($save) {
            echo 'ok';
        } else
            echo 'no';
    }

    function SimpanProfilPegawai() {
        // $this->jatuh_tempo_pkwt_model->updateJmlPermintaan();
        $simpan = $this->jatuh_tempo_pkwt_model->tambah_pegawai_baru_mdl_new();

        $data2 = array(
            'pesan' => 'Simpan Profile Berhasil.......'
        );
        echo json_encode($data2);
    }

    function load_edit_anak($anak_id) {
        $q = $this->jatuh_tempo_pkwt_model->load_data_anak_edit($anak_id);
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
        $q = $this->jatuh_tempo_pkwt_model->load_data_pendidikan_edit($sekolah_id);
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
        $q = $this->jatuh_tempo_pkwt_model->load_data_kursus_edit($kursus_id);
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
        $q = $this->jatuh_tempo_pkwt_model->load_data_karir_edit($karir_id);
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
        $q = $this->jatuh_tempo_pkwt_model->load_edit_kompetensi($kompetensi_id);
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
        $data['data_sekolah'] = $this->jatuh_tempo_pkwt_model->load_pendidikan($nik);
        $this->load->view('master_pegawai_view/child_detail_pendidikan', $data);
    }

    function load_child_edit_pendidikan() {
        $nik = $this->input->post('nik');
        $data['data_sekolah'] = $this->jatuh_tempo_pkwt_model->load_pendidikan($nik);
        $this->load->view('master_pegawai_view/child_edit_pendidikan', $data);
    }

    function load_child_detail_pelatihan() {
        $nik = $this->input->post('nik');
        $data['data_kursus'] = $this->jatuh_tempo_pkwt_model->load_data_kursus($nik);
        $this->load->view('master_pegawai_view/child_detail_pelatihan', $data);
    }

    function load_child_edit_pelatihan() {
        $nik = $this->input->post('nik');
        $data['data_kursus'] = $this->jatuh_tempo_pkwt_model->load_data_kursus($nik);
        $this->load->view('master_pegawai_view/child_edit_pelatihan_kerja', $data);
    }

    function load_child_detail_pengalaman() {
        $nik = $this->input->post('nik');
        $data['data_karir'] = $this->jatuh_tempo_pkwt_model->load_data_karir($nik);
        $this->load->view('master_pegawai_view/child_detail_pengalaman_kerja', $data);
    }

    function load_child_edit_pengalaman() {
        $nik = $this->input->post('nik');
        $data['data_karir'] = $this->jatuh_tempo_pkwt_model->load_data_karir($nik);
        $this->load->view('master_pegawai_view/child_edit_pengalaman_kerja', $data);
    }

    function load_child_detail_mutasi() {
        $nik = $this->input->post('nik');
        $data['data_jabatan'] = $this->jatuh_tempo_pkwt_model->load_jabatan($nik);
        $this->load->view('master_pegawai_view/child_detail_mutasi', $data);
    }

    function load_child_detail_pangkat() {
        $nik = $this->input->post('nik');
        $data['data_pangkat'] = $this->jatuh_tempo_pkwt_model->load_pangkat($nik);
        $this->load->view('master_pegawai_view/child_detail_pangkat', $data);
    }

    function load_child_detail_penghargaan() {

        $nik = $this->input->post('nik');
        $data['data_penghargaan'] = $this->jatuh_tempo_pkwt_model->load_penghargaan($nik);
        $this->load->view('master_pegawai_view/child_detail_mutasi_penghargaan', $data);
    }

    function load_child_detail_hukuman() {

        $nik = $this->input->post('nik');
        $data['data_hukuman'] = $this->jatuh_tempo_pkwt_model->load_hukuman($nik);
        $this->load->view('master_pegawai_view/child_detail_hukuman', $data);
    }

    function load_child_detail_kompetensi() {

        $nik = $this->input->post('nik');
        $data['kompetensi_p'] = $this->jatuh_tempo_pkwt_model->load_kompetensi_pegawai($nik);
        $this->load->view('master_pegawai_view/child_detail_kompetensi', $data);
    }

    function load_child_detail_anak() {

        $nik = $this->input->post('nik');
        $data['data_anak'] = $this->jatuh_tempo_pkwt_model->load_data_anak($nik);
        $this->load->view('master_pegawai_view/child_detail_anak', $data);
    }

    function load_child_edit_anak() {

        $nik = $this->input->post('nik');
        $data['data_anak'] = $this->jatuh_tempo_pkwt_model->load_data_anak($nik);
        $this->load->view('master_pegawai_view/child_edit_anak', $data);
    }

    function add_employee_manual() {
        $this->load->model('user_model');
        $this->load->model('tools');
        $data['tittle'] = "Tambah Pegawai";
        $data['rev_level'] = $this->jatuh_tempo_pkwt_model->load_ref_level();
        $data['rev_level_dll'] = $this->jatuh_tempo_pkwt_model->load_ref_level_2();
        $data['data_grup'] = $this->user_model->retrieve_grup_roles();
        $data['data_unit_kerja'] = $this->tools->load_unit_kerja();
        $data['data_penempatan'] = $this->tools->load_lokasi_penempatan();
        $data['data_cabang'] = $this->tools->load_lokasi_kerja();
        $data['data_jabatan'] = $this->tools->load_jabatan();
        $data['propinsi'] = $this->jatuh_tempo_pkwt_model->load_propinsi();
        $data['kota'] = $this->jatuh_tempo_pkwt_model->load_kota();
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
        $this->jatuh_tempo_pkwt_model->limit = $this->pagesize;
        $this->jatuh_tempo_pkwt_model->offset = $idoffset * $this->pagesize;
        $result['offset'] = 0;
        $data['query'] = $this->jatuh_tempo_pkwt_model->load_ulang_tahun();
        $data['numrec'] = $this->jatuh_tempo_pkwt_model->countUltah();
        $this->load->view("master_pegawai_view/birthday", $data);
    }

    function tesmoodle() {

        $moodle_db = $this->load->database(ACTIVE_GROUP_DB . '_moodle', TRUE); /* database conection for moodle */

        $data['username'] = '123';
        $id = '220140300006';
        //update data pegawai ke table  learn_user database moodle
        $moodle_db->update('learn_user', $data, array('username' => $id));
    }

    public function download_dokumen_pendukung($file, $client_name) {
        $this->load->helper('download');

        $attachment_path = FCPATH . 'file/dok_edit_profil/';
        $file_path = $attachment_path . $file;

        if (file_exists($file_path)) {
            $data = file_get_contents($file_path);
            $name = $client_name;

            force_download($name, $data);
        } else {
            echo 'File tidak ditemukan.';
        }
    }

    public function foto($nik, $status) {
        $data_pegawai = $this->jatuh_tempo_pkwt_model->get_by_id_detail($nik)->row();

        switch ($status) {
            case 'kk':
                $data['foto'] = $data_pegawai->file_kk;
                break;
            case 'ktp':
                $data['foto'] = $data_pegawai->file_ktp;
                break;
            case 'npwp':
                $data['foto'] = $data_pegawai->file_npwp;
                break;
            case 'jamsostek':
                $data['foto'] = $data_pegawai->file_jamsostek;
                break;
            case 'bpjsk':
                $data['foto'] = $data_pegawai->file_bpjsk;
                break;
        }

        $data['status'] = $status;

        $this->load->view('master_pegawai_view/foto', $data);
    }

    # Mengupdate field approval perubahan status untuk diajukan ke pada admin
    # baik admin cabang maupun admin pusat, tergantung role pegawai yang mengajukan perubahan data

    public function ajukan_perubahan_data($nik) {
        # Cek status user yang melakukan perubahan data [SuperAdmin, AdminCabang, Pegawai]
        $approve_admin_cabang = 'F';
        $approve_admin_pusat = 'F';

            $stat_apr = 'F';
                  


        $message = array(false, 'Proses gagal', 'Proses pengajuan perubahan data gagal.', '');

//        if (strtoupper($this->session->userdata('grup_pusat')) == 'T') {
//            $approve_admin_cabang = 'T';
//            $stat_apr = 'F';
//
//            if ($this->session->userdata('act') == '4') {
//                $approve_admin_pusat = 'T';
//                $stat_apr = 'T';
//            }
//        } else {
//            $this->load->model('lokasi_kerja_model');
//            $this->load->model('parameter_model');
//
//            $kd_cabang = $this->session->userdata('kd_cabang');
//            $kantor_pusat = $this->parameter_model->get('kantor_pusat');
//
//            $data_cabang = $this->lokasi_kerja_model->get_data(array('a.kd_cabang' => $kd_cabang))->row();
//
//            if (($data_cabang->kd_cabang_induk == $kantor_pusat) || $kd_cabang == $kantor_pusat) {
//                $approve_admin_cabang = 'T';
//            }
//        }
//
        // print_debug($kd_cabang . " - ". $kantor_pusat. " - ". $data_cabang->kd_cabang_induk);
        $nik_s = $this->session->userdata('nik_session');
        $data = array("apr" => $stat_apr,
            "apr_by" => $nik_s,
            "approval_admin_pusat" => $approve_admin_pusat,
            "perubahan_data" => '0');
        if ($this->jatuh_tempo_pkwt_model->update($data, $nik)) {
            $message = array(true, 'Proses Berhasil', 'Proses pengajuan perubahan data berhasil.', '#content_table');
        }

        echo json_encode($message);
    }

    public function detail_track_approval($nik) {
        $nik_curr_user = $nik;

        $kondisi_status['a.nik'] = $nik_curr_user;
        $kondisi_status['a.apr'] = 'F';
        $pegawai = $this->jatuh_tempo_pkwt_model->data_table_approval_notif($kondisi_status);
        $data_detail = $this->jatuh_tempo_pkwt_model->get_data($kondisi_status)->row();

        $status_track_pengajuan_adm_cabang = '';
        $status_track_pengajuan_adm_pusat = '';

        # Memasukkan status approval admin cabang ke variabel
        if ($data_detail->approval_admin_cabang == "F") {
            $status_track_pengajuan_adm_cabang = 'Menunggu Persetujuan';
        } else {
            $status_track_pengajuan_adm_cabang = 'Sudah Menyetujui';
        }

        # Memasukkan status approval admin pusat ke variabel
        if ($data_detail->approval_admin_pusat == "F") {
            $status_track_pengajuan_adm_pusat = 'Menunggu Persetujuan';
        } else {
            $status_track_pengajuan_adm_pusat = 'Sudah Disetujui';
        }

        # Tracking history approval
        # -------------------------
        $tracking = '';

        //$color_box_1 = hgenerator::$color_approve[$data_detail->approval_admin_cabang];
        $color_box_2 = hgenerator::$color_approve[$data_detail->approval_admin_pusat];

        //$icon_box_1 = $data_detail->approval_admin_cabang == "F" ? 'icon-time' : 'icon-legal';
        $icon_box_2 = $data_detail->approval_admin_pusat == "F" ? 'icon-time' : 'icon-legal';

        $tracking .= '<div class="box-title" style="margin-top:20px">';
        $tracking .= '<i class="icon-road"></i> Riwayat Persetujuan Perubahan Data Pegawai';
        $tracking .= '</div>';

        $tracking .= '<div style="margin: 5px;" class="tracking-approve">';
        //$tracking .= '<a href="javascript:void(0);" role="button" data-toggle="modal" class="' . $color_box_1 . ' btn"><span class="pull-left step"><i class="' . $icon_box_1 . '"></i></span><span class="pull-left tracking-button" ><strong>Admin Cabang</strong> <br />' . $status_track_pengajuan_adm_cabang . '</span></a>';
        //$tracking .= '<a href="#" class="more" style="padding: 0px 5px;"><i class="icon-arrow-right"></i></a>';
        $tracking .= '<a href="javascript:void(0);" role="button" data-toggle="modal" class="' . $color_box_2 . ' btn"><span class="pull-left step"><i class="' . $icon_box_2 . '"></i></span><span class="pull-left tracking-button" > ' . $status_track_pengajuan_adm_pusat . '<br /> <strong>Supervisor</strong> </span></a>';
        $tracking .= '</div>';

        echo $tracking;
    }

    public function delete_pegawai($id)
    {
     
        if ($this->access_right->otoritas('delete', true))
        {
		$message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');

        if ($this->jatuh_tempo_pkwt_model->delete($id)) {
            $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
        }
        echo json_encode($message);

        }
    }

    public function import() {
        if ($this->access_right->otoritas('import', true)) {
            $data['form_action'] = $this->class_name . '/proses_import_new';
            $data['title'] = '<i class="icon-cloud-upload"></i> Import Data';

            $this->load->view($this->class_name . '/import', $data);
        }
    }


    public function format_import() {
        if ($this->access_right->otoritas('import', true)) {
            $this->load->helper('download');
            $data = file_get_contents(FCPATH . 'file/temp/format_import_pegawai.xls'); // Read the file's contents
            $name = 'format_import_pegawai.xls';

            force_download($name, $data);
        }
    }
    public function check_file($value = '', $form_name = '') {
        if (empty($_FILES[$form_name]["name"])) {
            $this->form_validation->set_message('check_file', '%s harus diisi. ');
            return FALSE;
        } else {
            $type = $_FILES[$form_name]['type'];
            $type = str_replace('"', '', $type);
            $ext = array('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel', 'application/excel', 'application/wps-office.xls');
            if (!in_array($type, $ext)) {
                $this->form_validation->set_message('check_file', '%s harus sesuai dengan yang sudah ditentukan.');
                return FALSE;
            } else {
                return TRUE;
            }
        }
    }

    public function proses_import() {
        if ($this->access_right->otoritas('import', true)) {
            $this->form_validation->set_rules('attachment', 'File Import', 'callback_check_file[attachment]');
            if ($this->form_validation->run()) {

                // Proses upload file
                $file_element_name = 'attachment';
                $attachment_path = FCPATH . 'file/temp/';
                $config['upload_path'] = $attachment_path;
                $config['allowed_types'] = 'xls|xlsx';
                $config['file_name'] = 'import-pegawai-1' . date('YmdHis') . '-' . rand(0, 9);

                $this->load->library('upload');
                $this->upload->initialize($config);

                if ($this->upload->do_upload($file_element_name)) {
                    $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');
                    $data_upload = $this->upload->data();

                    $this->load->helper('hexcel');
                    $excel_reader = PHPExcel_IOFactory::createReader($data_upload['file_ext'] == '.xls' ? 'Excel5' : 'Excel2007');
                    $excel_reader->setReadDataOnly(true);

                    $import_name = $attachment_path . $data_upload['file_name'];
                    $excel = $excel_reader->load($import_name);
                    $sheet = $excel->getActiveSheet(0);
                    $height = $sheet->getHighestRow();

                    // Tampung data Pegawai
                    $temp_date = array();
                    for ($i = 7; $i <= $height; $i++) {
                        $nik = $sheet->getCell('A' . $i)->getValue();
                        $nama = $sheet->getCell('B' . $i)->getValue();
                        $tgl_lahir = $sheet->getCell('C' . $i)->getValue();

                        $temp_date[$nik] = $nama;
                    }
                    print_debug($temp_date);
                    $this->load->model('jatuh_tempo_pkwt_model');
                    
                   
                    $data_import['insert'] = array();
                    $data_import['update'] = array();
                    $data_import_detail['insert'] = array();
                    $data_import_detail['update'] = array();                    
                    foreach ($temp_date as $nik => $nama) {
                    //print_debug($tgl_lahir);
                            // Check ke tabel plafond
                            $data_pegawai = $this->jatuh_tempo_pkwt_model->get_data(array('a.nik' => $nik));
                            if ($data_pegawai->num_rows() > 0) {
                                $data_pegawai = $data_pegawai->row();
                                //print_debug($data_pegawai);

                                $data_import['update'][$data_pegawai->nik] = array(
                                    'nama' => $nama
                                );
                                                                    
                                     $data_import_detail['update'][$data_pegawai->nik] = array(
                                        'nama' => $nama,
                                        'apr' => 'T',
                                        'tgl_lahir' =>  date('Y-m-d', strtotime($tgl_lahir))
                                    );
                                
                            } else {

                                    $data_import['insert'][] = array(
                                        'nik' => $nik,
                                        'nama' => $nama
                                    );
                                    
                                     $data_import_detail['insert'][] = array(
                                        'nik' => $nik,
                                        'nama' => $nama,
                                        'apr' => 'T',
                                        'tgl_lahir' =>  date('Y-m-d', strtotime($tgl_lahir))
                                    );
                                    
                               
                            }
                        
                    }

                    unlink($import_name);

                    if ($this->jatuh_tempo_pkwt_model->save_import($data_import)) {
                        $this->jatuh_tempo_pkwt_model->save_import_detail($data_import_detail);
                        $message = array(true, 'Proses Berhasil', 'Proses import data berhasil.', '#content_table');
                    }
                } else {
                    $message = array(false, 'Proses gagal', $this->upload->display_errors(), '');
                }
                @unlink($_FILES[$file_element_name]);
            } else {
                $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
            }
            echo json_encode($message);
        }
    }


    public function proses_import_new() {
        if ($this->access_right->otoritas('import', true)) {
            $this->form_validation->set_rules('attachment', 'File Import', 'callback_check_file[attachment]');
            if ($this->form_validation->run()) {

                // Proses upload file
                $file_element_name = 'attachment';
                $attachment_path = FCPATH . 'file/temp/';
                $config['upload_path'] = $attachment_path;
                $config['allowed_types'] = 'xls|xlsx';
                $config['file_name'] = 'import-pegawai-1' . date('YmdHis') . '-' . rand(0, 9);

                $this->load->library('upload');
                $this->upload->initialize($config);
                //$roles_id = '1';
                if ($this->upload->do_upload($file_element_name)) {
                    $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');
                    $data_upload = $this->upload->data();

                    $this->load->helper('hexcel');
                    $excel_reader = PHPExcel_IOFactory::createReader($data_upload['file_ext'] == '.xls' ? 'Excel5' : 'Excel2007');
                    $excel_reader->setReadDataOnly(true);

                    $import_name = $attachment_path . $data_upload['file_name'];
                    $excel = $excel_reader->load($import_name);
                    $sheet = $excel->getActiveSheet(0);
                    $height = $sheet->getHighestRow();
                    $this->load->model('jatuh_tempo_pkwt_model');
                    $this->load->model('pegawai_pendidikan_model');
                    $this->load->model('pegawai_keluarga_model');
                    $this->load->model('pegawai_karir_model');
                    // Tampung data Pegawai
                    $this->db->query("delete FROM hr_mpeg_karir");
                    for ($i = 7; $i <= $height; $i++) {
                         //****DATA POKOK PEGAWAI
                        $nik = $sheet->getCell('A' . $i)->getValue();
                        $rekening = $sheet->getCell('B' . $i)->getValue();
                        $user = $sheet->getCell('C' . $i)->getValue();
                        $cabang = $sheet->getCell('D' . $i)->getValue();
                        $kcp = $sheet->getCell('E' . $i)->getValue();
                        $nama = $sheet->getCell('F' . $i)->getValue();
                        $jabatan = $sheet->getCell('G' . $i)->getValue();
                        $tgl_kerja = $sheet->getCell('H' . $i)->getValue();
                        $status_kerja= $sheet->getCell('I' . $i)->getValue();
                        $tmp_lahir = $sheet->getCell('J' . $i)->getValue();
                        $tgl_lahir = $sheet->getCell('K' . $i)->getValue();
                        $sex = $sheet->getCell('L' . $i)->getValue();
                        $nohp = $sheet->getCell('M' . $i)->getValue();                        
                        $gol_drh = $sheet->getCell('N' . $i)->getValue();
                        $agama = $sheet->getCell('O' . $i)->getValue();
                        $alamat = $sheet->getCell('P' . $i)->getValue();
                        $rt = $sheet->getCell('Q' . $i)->getValue();
                        $rw = $sheet->getCell('R' . $i)->getValue();
                        $desa = $sheet->getCell('S' . $i)->getValue();
                        $kec = $sheet->getCell('T' . $i)->getValue();
                        $kota = $sheet->getCell('U' . $i)->getValue();
                        $kd_pos = $sheet->getCell('V' . $i)->getValue();
                        $prov = $sheet->getCell('W' . $i)->getValue();
                        $email = $sheet->getCell('X' . $i)->getValue();
                        $telp = $sheet->getCell('Y' . $i)->getValue();
                        $ktp = $sheet->getCell('Z' . $i)->getValue();
                        $sim = $sheet->getCell('AA' . $i)->getValue();
                        $npwp = $sheet->getCell('AB' . $i)->getValue();
                        $bpjtk = $sheet->getCell('AC' . $i)->getValue();
                        $bpjsk = $sheet->getCell('AD' . $i)->getValue();
                        $no_pkwt = $sheet->getCell('AE' . $i)->getValue();                        
                        $tgl_pkwt = $sheet->getCell('AF' . $i)->getValue();
                        $jth_tempo_pkwt = $sheet->getCell('AG' . $i)->getValue();
                        $sts_kawin = $sheet->getCell('AH' . $i)->getValue();
                        $sts_pjk = $sheet->getCell('AI' . $i)->getValue();
                        $jns_peg = $sheet->getCell('BX' . $i)->getValue();
                        $sts_aktif = $sheet->getCell('BY' . $i)->getValue();
                        $kd_wil_umk = $sheet->getCell('BZ' . $i)->getValue();
                        $iuran_bpjsk = $sheet->getCell('CA' . $i)->getValue();
                        //****END DATA POKOK PEGAWAI
                        
                        //****DATA PENDIDIKAN
                        $jenjang = $sheet->getCell('AJ' . $i)->getValue();
                        $pendidikan = $sheet->getCell('AK' . $i)->getValue();
                        $nama_sekolah = $sheet->getCell('AL' . $i)->getValue();
                        $jurusan = $sheet->getCell('AM' . $i)->getValue();
                        $ipk = $sheet->getCell('AN' . $i)->getValue();
                        $ijazah = $sheet->getCell('CA' . $i)->getValue();
                        //****END DATA PENDIDIKAN

                        //****DATA KELUARGA
                        $kel_status_pasangan = $sheet->getCell('AO' . $i)->getValue();
                        //$kel_status_pasangan = !empty($kel_status_pasangan)? $kel_status_pasangan: 1;
                        //print_debug($kel_status_pasangan);
                        $nm_pasangan = $sheet->getCell('AP' . $i)->getValue();
                        //$nm_pasangan = (isset($nm_pasangan))? $nm_pasangan: 'Administrator';
                        $keluarga_no_telp = $sheet->getCell('AQ' . $i)->getValue();
                        $tmpt_lhr_pasangan = $sheet->getCell('AR' . $i)->getValue();
                        //$tmpt_lhr_pasangan = !empty($tmpt_lhr_pasangan)? $tmpt_lhr_pasangan: 0;
                        $tgl_lhr_pasangan = $sheet->getCell('AS' . $i)->getValue();
                        
                        $kel_status_anak1 = $sheet->getCell('AT' . $i)->getValue();
                        //$kel_status_anak1 = (isset($kel_status_anak1))? $kel_status_anak1: 2;
                        $nm_anak1 = $sheet->getCell('AU' . $i)->getValue();
                        //$nm_anak1 = (isset($nm_anak1))? $nm_anak1: 1;
                        $tmpt_lhr_anak1 = $sheet->getCell('AV' . $i)->getValue();
                        //$tmpt_lhr_anak1 = !empty($tmpt_lhr_pasangan) ? ($tmpt_lhr_pasangan) : 0;
                        $tgl_lhr_anak1 = $sheet->getCell('AW' . $i)->getValue();
                        
                        $kel_status_anak2 = $sheet->getCell('AX' . $i)->getValue();
                        //$kel_status_anak2 = (isset($kel_status_anak2))? $kel_status_anak2: 3;
                        $nm_anak2 = $sheet->getCell('AY' . $i)->getValue();
                        //$nm_anak2 = (isset($nm_anak2))? $nm_anak2: 1;
                        $tmpt_lhr_anak2 = $sheet->getCell('AZ' . $i)->getValue();
                        //$tmpt_lhr_anak2 = !empty($tmpt_lhr_anak2)? $tmpt_lhr_anak2: 0;
                        $tgl_lhr_anak2 = $sheet->getCell('BA' . $i)->getValue();

                        $kel_status_anak3 = $sheet->getCell('BB' . $i)->getValue();
                        //$kel_status_anak3 = (isset($kel_status_anak3))? $kel_status_anak3: 4;
                        $nm_anak3 = $sheet->getCell('BC' . $i)->getValue();
                        //$nm_anak3 = (isset($nm_anak3))? $nm_anak3: 1;
                        $tmpt_lhr_anak3 = $sheet->getCell('BD' . $i)->getValue();
                        $tmpt_lhr_anak3 = !empty($tmpt_lhr_anak3)? $tmpt_lhr_anak3: 0;
                        $tgl_lhr_anak3 = $sheet->getCell('BE' . $i)->getValue();

                        $kel_status_ibu = $sheet->getCell('BF' . $i)->getValue();
                        //$kel_status_ibu = (isset($kel_status_ibu))? $kel_status_ibu: 6;
                        $nama_ibu = $sheet->getCell('BG' . $i)->getValue();                        
                        //$nama_ibu = (isset($nama_ibu))? $nama_ibu: 1;
                        
                        $kel_status_ayah = $sheet->getCell('BH' . $i)->getValue();
                        //$kel_status_ayah = (isset($kel_status_ayah))? $kel_status_ayah: 5;
                        $nama_ayah = $sheet->getCell('BI' . $i)->getValue();
                        //$nama_ayah = (isset($nama_ayah))? $nama_ayah: 1;
                        //****END DATA KELUARGA

                        //****DATA KELUARGA TERDEKAT
                        $tmn_nama = $sheet->getCell('BJ' . $i)->getValue();
                        $tmn_status = $sheet->getCell('BK' . $i)->getValue();                        
                        $tmn_alamat = $sheet->getCell('BL' . $i)->getValue();
                        $tmn_rt = $sheet->getCell('BM' . $i)->getValue();                        
                        $tmn_rw = $sheet->getCell('BN' . $i)->getValue();
                        $tmn_desa = $sheet->getCell('BO' . $i)->getValue();
                        $tmn_kec = $sheet->getCell('BP' . $i)->getValue();
                        $tmn_kota = $sheet->getCell('BQ' . $i)->getValue();
                        $tmn_kdpos = $sheet->getCell('BR' . $i)->getValue();
                        $tmn_prov = $sheet->getCell('BS' . $i)->getValue();
                        $tmn_telp = $sheet->getCell('BT' . $i)->getValue();
                        //****END DATA KELUARGA
                        
                        //****DATA KARIR
                         $nama_karir = $sheet->getCell('BU' . $i)->getValue();                                        
                         $nama_karir2 = $sheet->getCell('BV' . $i)->getValue();
                         $nama_karir3 = $sheet->getCell('BW' . $i)->getValue();
                        //****END DATA KARIR
                        
                       $roles_id = $sheet->getCell('CB' . $i)->getValue();
                       $kd_sektor = $sheet->getCell('CC' . $i)->getValue();
                       $opex = $sheet->getCell('CD' . $i)->getValue();

                         
                        $data_pegawai = $this->jatuh_tempo_pkwt_model->get_data(array('a.nik' => $nik));
                            if ($data_pegawai->num_rows() > 0) {
              				$params = array(
        					'nama' => $nama,
                            'kd_wilayah' => $user,
                            'kd_cabang' => $cabang,
                            'kd_cabang_penempatan' => $kcp,
                            'kd_jabatan' => $jabatan,
                            'tgl_masuk' => date('Y-m-d', strtotime($tgl_kerja)),
                            'status_kerja' => $status_kerja,
                            'no_sk' => $no_pkwt,
                            'tanggal_sk' => date('Y-m-d', strtotime($tgl_pkwt)),
                            'tanggal_jth_tempo_pkwt' => date('Y-m-d', strtotime($jth_tempo_pkwt)),
                            'jenis_peg' => $jns_peg,
                            'status_aktif'=>$sts_aktif,
                            'kd_wil_umk'=>$kd_wil_umk,
                            'kd_sektor' => $kd_sektor
        					);
        				$this->db->where('nik', $nik);
        				$this->db->update('hr_pegawai', $params);


              				$params_detail = array(
        					'rekening' => $rekening,
                            'nama' => $nama,
                            'tmp_lahir' => $tmp_lahir,
                            'tgl_lahir' =>  date('Y-m-d', strtotime($tgl_lahir)),
                            'gender' => $sex,
                            'mobile' => $nohp,
                            'gol_darah' => $gol_drh,
                            'agama' => $agama,
                            'alamat' => $alamat,
                            'rtrw' => $rt.'/'.$rw,
                            'kelurahan' => $desa,
                            'kecamatan' => $kec,
                            'kota' => $kota,
                            'kd_pos' => $kd_pos,
                            'propinsi' => $prov,
                            'alamat_ktp' => $alamat,
                            'rtrw_ktp' => $rt.'/'.$rw,
                            'kelurahan_ktp' => $desa,
                            'kecamatan_ktp' => $kec,
                            'select_kota_ktp' => $kota,
                            'kd_pos_ktp' => $kd_pos,
                            'select_propinsi_ktp' => $prov,
                            'email' => $email,
                            'telpon' => $telp,
                            'no_ktp' => $ktp,
                            'no_sim' => $sim,
                            'npwp' => $npwp,
                            'no_jamsostek' => $bpjtk,
                            'no_bpjsk' => $bpjsk,
                            'status_kawin' => $sts_kawin,
                            'status_pajak' => $sts_pjk,
                            'tmn_nama' => $tmn_nama,
                            'tmn_status' => $tmn_status,
                            'tmn_alamat' => $tmn_alamat.' '.$tmn_rt.'/'.$tmn_rw.' '.$tmn_desa.' '.$tmn_kec.' '.$tmn_kota.' '.$tmn_prov.' - '.$tmn_kdpos,
                            'tmn_mobile' => $tmn_telp,
                            'iuran_bpjsk' => $iuran_bpjsk,
                            'opex' => $opex



        					);
        				$this->db->where('nik', $nik);
        				$this->db->update('hr_pegawai_detail', $params_detail);




                        $data_user = array(
                            'nik' => $nik,
                            'user_name' => $nik,
                            //'user_password' => md5($nik),
                            'grup_id' => $roles_id
                        );                        
                        $this->db->where('nik', $nik);
                        $this->db->update('hr_user', $data_user);
                            
                            }else{
        				    $params = array(
                            'nik' => $nik,
        					'nama' => $nama,
                            'kd_wilayah' => $user,
                            'kd_cabang' => $cabang,
                            'kd_cabang_penempatan' => $kcp,
                            'kd_jabatan' => $jabatan,
                            'tgl_masuk' => date('Y-m-d', strtotime($tgl_kerja)),
                            'status_kerja' => $status_kerja,
                            'no_sk' => $no_pkwt,
                            'tanggal_sk' => date('Y-m-d', strtotime($tgl_pkwt)),
                            'tanggal_jth_tempo_pkwt' => date('Y-m-d', strtotime($jth_tempo_pkwt)),
                            'jenis_peg' => $jns_peg,
                            'status_aktif'=>$sts_aktif,
                            'kd_wil_umk'=>$kd_wil_umk,
                            'kd_sektor' => $kd_sektor
                            
					       );
				        $this->db->insert('hr_pegawai', $params);    


        				    $params = array(
       					    'nik' => $nik,
                            'rekening' => $rekening,
                            'nama' => $nama,
                            'tmp_lahir' => $tmp_lahir,
                            'tgl_lahir' =>  date('Y-m-d', strtotime($tgl_lahir)),
                            'gender' => $sex,
                            'mobile' => $nohp,
                            'gol_darah' => $gol_drh,
                            'apr' => 'T',
                            'agama' => $agama,
                            'alamat' => $alamat,
                            'rtrw' => $rt.'/'.$rw,
                            'kelurahan' => $desa,
                            'kecamatan' => $kec,
                            'kota' => $kota,
                            'kd_pos' => $kd_pos,
                            'propinsi' => $prov,
                            'alamat_ktp' => $alamat,
                            'rtrw_ktp' => $rt.'/'.$rw,
                            'kelurahan_ktp' => $desa,
                            'kecamatan_ktp' => $kec,
                            'select_kota_ktp' => $kota,
                            'kd_pos_ktp' => $kd_pos,
                            'select_propinsi_ktp' => $prov,
                            'email' => $email,
                            'telpon' => $telp,
                            'no_ktp' => $ktp,
                            'no_sim' => $sim,
                            'npwp' => $npwp,
                            'no_jamsostek' => $bpjtk,
                            'no_bpjsk' => $bpjsk,
                            'status_kawin' => $sts_kawin,
                            'status_pajak' => $sts_pjk,
                            'tmn_nama' => $tmn_nama,
                            'tmn_status' => $tmn_status,
                            'tmn_alamat' => $tmn_alamat.' '.$tmn_rt.'/'.$tmn_rw.' '.$tmn_desa.' '.$tmn_kec.' '.$tmn_kota.' '.$tmn_prov.' - '.$tmn_kdpos,
                            'tmn_mobile' => $tmn_telp,
                            'iuran_bpjsk' => $iuran_bpjsk,
                            'opex' => $opex
					       );
				        $this->db->insert('hr_pegawai_detail', $params);  
                        
                        $data_user = array(
                            'nik' => $nik,
                            'user_name' => $nik,
                            'user_password' => md5($nik),
                            'grup_id' => $roles_id
                        );                        
                        $this->db->insert('hr_user', $data_user);

                        }
                        

                        $cek_sekolah = $this->pegawai_pendidikan_model->get_data(array('a.nik' => $nik));
                        if ($cek_sekolah->num_rows() > 0) {                        
                        $data_sekolah = array(
                            'nik' => $nik,
                            'jenjang' => $jenjang,
                            'nama_sekolah' => $pendidikan.' '.$nama_sekolah,
                            'jurusan' => $jurusan,
                            'nilai' => $ipk,
                            'kualifikasi_saat_diterima' => '1',
                            'apr' => 'T',
                            'no_ijazah' => $ijazah
                        );                        
                        $this->db->where('nik', $nik);
                        $this->db->update('hr_mpeg_sekolah', $data_sekolah);

                        }else{
                        $data_sekolah = array(
                            'nik' => $nik,
                            'jenjang' => $jenjang,
                            'nama_sekolah' => $pendidikan.' '.$nama_sekolah,
                            'jurusan' => $jurusan,
                            'nilai' => $ipk,
                            'kualifikasi_saat_diterima' => '1',
                            'apr' => 'T',
                            'no_ijazah' => $ijazah
                        );                        
                        $this->db->insert('hr_mpeg_sekolah', $data_sekolah);    
                        }

                        if($nm_pasangan<>''){
                        $cek_keluarga_pasangan = $this->pegawai_keluarga_model->get_data(array('a.nik' => $nik,'a.keluarga_status_id' => $kel_status_pasangan));
                        if ($cek_keluarga_pasangan->num_rows() > 0) {                        
                        $data_keluarga = array(
                            'nik' => $nik,
                            'keluarga_nama' => $nm_pasangan,
                            'keluarga_status_id' => $kel_status_pasangan,
                            'keluarga_no_telp' => $keluarga_no_telp,
                            'kd_keluarga_tempat_lahir' => !empty($tmpt_lhr_pasangan) ? ($tmpt_lhr_pasangan) : 0,
                            'keluarga_tanggal_lahir' =>  date('Y-m-d', strtotime($tgl_lhr_pasangan)),
                            'apr' => 'T'
                        );  
                        
                        $params_kel = array(
            			'nik' => $nik,
            			'keluarga_status_id' => $kel_status_pasangan
            			);                      
                        $this->db->where($params_kel);
                        $this->db->update('hr_pegawai_keluarga', $data_keluarga);

                        }else{
                        $data_keluarga = array(
                            'nik' => $nik,
                            'keluarga_nama' => $nm_pasangan,
                            'keluarga_status_id' => $kel_status_pasangan,
                            'keluarga_no_telp' => $keluarga_no_telp,
                            'kd_keluarga_tempat_lahir' => !empty($tmpt_lhr_pasangan) ? ($tmpt_lhr_pasangan) : 0,
                            'keluarga_tanggal_lahir' => date('Y-m-d', strtotime($tgl_lhr_pasangan)),
                            'apr' => 'T'
                        );                        
                        $this->db->insert('hr_pegawai_keluarga', $data_keluarga);    
                        }}
                              
                        
                        if($nm_anak1<>''){
                        $cek_keluarga_anak1 = $this->pegawai_keluarga_model->get_data(array('a.nik' => $nik,'a.keluarga_status_id' => $kel_status_anak1));
                        if ($cek_keluarga_anak1->num_rows() > 0) {                        
                        //print_debug($tmpt_lhr_anak1);
                        $data_keluarga_anak1 = array(
                            'nik' => $nik,
                            'keluarga_nama' => $nm_anak1,
                            'keluarga_status_id' => $kel_status_anak1,
                            'kd_keluarga_tempat_lahir' => $tmpt_lhr_anak1,
                            'keluarga_tanggal_lahir' =>  date('Y-m-d', strtotime($tgl_lhr_anak1)),
                            'apr' => 'T'
                        );  
                        
                        $params_anak1 = array(
            			'nik' => $nik,
            			'keluarga_status_id' => $kel_status_anak1
            			);                      
                        $this->db->where($params_anak1);
                        $this->db->update('hr_pegawai_keluarga', $data_keluarga_anak1);

                        }else{
                        $data_keluarga_anak1 = array(
                            'nik' => $nik,
                            'keluarga_nama' => $nm_anak1,
                            'keluarga_status_id' => $kel_status_anak1,
                            'kd_keluarga_tempat_lahir' => !empty($tmpt_lhr_anak1) ? ($tmpt_lhr_anak1) : 0,
                            'keluarga_tanggal_lahir' =>  date('Y-m-d', strtotime($tgl_lhr_anak1)),
                            'apr' => 'T'
                        );                        
                        $this->db->insert('hr_pegawai_keluarga', $data_keluarga_anak1);    
                        }}
    
                        if($nm_anak2<>''){
                        $cek_keluarga_anak2 = $this->pegawai_keluarga_model->get_data(array('a.nik' => $nik,'a.keluarga_status_id' => $kel_status_anak2));
                        if ($cek_keluarga_anak2->num_rows() > 0) {                        
                        $data_keluarga_anak2 = array(
                            'nik' => $nik,
                            'keluarga_nama' => $nm_anak2,
                            'keluarga_status_id' => $kel_status_anak2,
                            'kd_keluarga_tempat_lahir' => !empty($tmpt_lhr_anak2) ? ($tmpt_lhr_anak2) : 0,
                            'keluarga_tanggal_lahir' =>  date('Y-m-d', strtotime($tgl_lhr_anak2)),
                            'apr' => 'T'
                        );  
                        
                        $params_anak2 = array(
            			'nik' => $nik,
            			'keluarga_status_id' => $kel_status_anak2
            			);                      
                        $this->db->where($params_anak2);
                        $this->db->update('hr_pegawai_keluarga', $data_keluarga_anak2);

                        }else{
                        $data_keluarga_anak2 = array(
                            'nik' => $nik,
                            'keluarga_nama' => $nm_anak2,
                            'keluarga_status_id' => $kel_status_anak2,
                            'kd_keluarga_tempat_lahir' => !empty($tmpt_lhr_anak2) ? ($tmpt_lhr_anak2) : 0,
                            'keluarga_tanggal_lahir' =>  date('Y-m-d', strtotime($tgl_lhr_anak2)),
                            'apr' => 'T'
                        );                        
                        $this->db->insert('hr_pegawai_keluarga', $data_keluarga_anak2);    
                        }}
 
                        if($nm_anak3<>''){
                        $cek_keluarga_anak3 = $this->pegawai_keluarga_model->get_data(array('a.nik' => $nik,'a.keluarga_status_id' => $kel_status_anak3));
                        if ($cek_keluarga_anak3->num_rows() > 0) {                        
                        $data_keluarga_anak3 = array(
                            'nik' => $nik,
                            'keluarga_nama' => $nm_anak3,
                            'keluarga_status_id' => $kel_status_anak3,
                            'kd_keluarga_tempat_lahir' => !empty($tmpt_lhr_anak3) ? ($tmpt_lhr_anak3) : 0 ,
                            'keluarga_tanggal_lahir' =>  date('Y-m-d', strtotime($tgl_lhr_anak3)),
                            'apr' => 'T'
                        );  
                        
                        $params_anak3 = array(
            			'nik' => $nik,
            			'keluarga_status_id' => $kel_status_anak3
            			);                      
                        $this->db->where($params_anak3);
                        $this->db->update('hr_pegawai_keluarga', $data_keluarga_anak3);

                        }else{
                        $data_keluarga_anak3 = array(
                            'nik' => $nik,
                            'keluarga_nama' => $nm_anak3,
                            'keluarga_status_id' => $kel_status_anak3,
                            'kd_keluarga_tempat_lahir' => !empty($tmpt_lhr_anak3) ? ($tmpt_lhr_anak3) : 0 ,
                            'keluarga_tanggal_lahir' =>  date('Y-m-d', strtotime($tgl_lhr_anak3)),
                            'apr' => 'T'
                        );                        
                        $this->db->insert('hr_pegawai_keluarga', $data_keluarga_anak3);    
                        } }

                         if($nama_ibu<>''){
                        $cek_keluarga_ibu = $this->pegawai_keluarga_model->get_data(array('a.nik' => $nik,'a.keluarga_status_id' => $kel_status_ibu));
                        if ($cek_keluarga_ibu->num_rows() > 0) {                        
                        $data_keluarga_ibu = array(
                            'nik' => $nik,
                            'keluarga_nama' => $nama_ibu,
                            'keluarga_status_id' => $kel_status_ibu,
                            'apr' => 'T'
                        );  
                        
                        $params_ibu = array(
            			'nik' => $nik,
            			'keluarga_status_id' => $kel_status_ibu
            			);                      
                        $this->db->where($params_ibu);
                        $this->db->update('hr_pegawai_keluarga', $data_keluarga_ibu);

                        }else{
                        $data_keluarga_ibu = array(
                            'nik' => $nik,
                            'keluarga_nama' => $nama_ibu,
                            'keluarga_status_id' => $kel_status_ibu,
                            'apr' => 'T'
                        );                        
                        $this->db->insert('hr_pegawai_keluarga', $data_keluarga_ibu);    
                        } }

 
                        if($nama_ayah<>''){
                        $cek_keluarga_ayah = $this->pegawai_keluarga_model->get_data(array('a.nik' => $nik,'a.keluarga_status_id' => $kel_status_ayah));
                        if ($cek_keluarga_ayah->num_rows() > 0) {                        
                        $data_keluarga_ayah = array(
                            'nik' => $nik,
                            'keluarga_nama' => $nama_ayah,
                            'keluarga_status_id' => $kel_status_ayah,
                            'apr' => 'T'
                        );  
                        
                        $params_ayah = array(
            			'nik' => $nik,
            			'keluarga_status_id' => $kel_status_ayah
            			);                      
                        $this->db->where($params_ayah);
                        $this->db->update('hr_pegawai_keluarga', $data_keluarga_ayah);

                        }else{
                        $data_keluarga_ayah = array(
                            'nik' => $nik,
                            'keluarga_nama' => $nama_ayah,
                            'keluarga_status_id' => $kel_status_ayah,
                            'apr' => 'T'
                        );                        
                        $this->db->insert('hr_pegawai_keluarga', $data_keluarga_ayah);    
                        } }


                        $data_karir = array(
                            'nik' => $nik,
                            'nama_perusahaan' => $nama_karir,
                            'apr' => 'T'
                        );  
                 
                        $this->db->insert('hr_mpeg_karir', $data_karir);    
                        


                        $data_karir2 = array(
                            'nik' => $nik,
                            'nama_perusahaan' => $nama_karir2,
                            'apr' => 'T'
                        );  


                        $this->db->insert('hr_mpeg_karir', $data_karir2);    
                        


                        $data_karir3 = array(
                            'nik' => $nik,
                            'nama_perusahaan' => $nama_karir3,
                            'apr' => 'T'
                        );  
 

                        $data_karir3 = array(
                            'nik' => $nik,
                            'nama_perusahaan' => $nama_karir3,
                            'apr' => 'T'
                        );                        
                        $this->db->insert('hr_mpeg_karir', $data_karir3);    
                        
 
                       
                    }
                 
                    
                    


                    unlink($import_name);
                   $message = array(true, 'Proses Berhasil', 'Proses import data berhasil.', '#content_table');
                    
                } else {
                    $message = array(false, 'Proses gagal', $this->upload->display_errors(), '');
                }
                @unlink($_FILES[$file_element_name]);
            } else {
                $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
            }
            echo json_encode($message);
        }
    }

    public function cancel($nik) {
        if ($this->access_right->otoritas('edit', true)) {
            $message = array(false, 'Proses gagal', 'Proses pembatalan cuti gagal.', '');

        $data = array(
            "perubahan_data" => '1');
        if ($this->jatuh_tempo_pkwt_model->update($data, $nik)) {
            $message = array(true, 'Proses Berhasil', 'Proses Pembatalan perubahan data berhasil.', '#content_table');
        }


  
            echo json_encode($message);
        }
    }

        public function export() {
        $this->load->library('excel');
		$this->excel->setActiveSheetIndex(0);
		$this->excel->getActiveSheet()->setTitle('format_import_pegawai');
        $this->excel->getActiveSheet()->getSheetView()->setZoomScale(70);  


        $txtnik = $this->input->post('txtnik');
        $txtnik =  str_replace("'","''",$txtnik);
        $explode_nik = explode(' - ', $txtnik);
        $select_nama = $this->input->post('select_nama');

        $select_jabatan = $this->input->post('select_jabatan');
        $select_wilayah = $this->input->post('select_wilayah');
        $select_cabang = $this->input->post('select_cabang');
        $select_lokasi_penempatan = $this->input->post('select_lokasi_penempatan');
        $select_pendidikan = $this->input->post('select_pendidikan');
        $select_pendidikan = str_replace(" ", "", $select_pendidikan);
        $jenis_peg = $this->input->post('jenis_peg');
        $status_aktif = $this->input->post('status_aktif');    
        $status = $this->input->post('status');    

        $condition = array();
        
        if (!empty($txtnik))
            $condition['LOWER(a.nik) LIKE ' . " '%" . strtolower($explode_nik[0]) . "%' "] = null;
        if (!empty($select_nama))
            $condition['LOWER(a.nama) LIKE ' . " '%" . strtolower($select_nama) . "%' "] = null;
        if (!empty($select_wilayah))
            $condition['a.kd_wilayah'] = $select_wilayah;
        if (!empty($select_cabang))
            $condition['a.kd_cabang'] = $select_cabang;
        if (!empty($select_lokasi_penempatan))
            $condition['a.kd_cabang_penempatan'] = $select_lokasi_penempatan;
        if (!empty($select_jabatan))
            $condition['a.kd_jabatan'] = $select_jabatan;
        if (!empty($jenis_peg))
            $condition['a.jenis_peg'] = $jenis_peg;
        if (!empty($status))
            $condition['a.status_kerja'] = $status;
        if (!empty($status_aktif))
            $condition['a.status_aktif'] = $status_aktif;



        $styleArray = array(
        'font'  => array(
            'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 12,
            'name'  => 'Arial'
        ));
        
        $styleHeader = array(
        'font'  => array(
            'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 11,
            'name'  => 'Arial'
        ));        

        $styleIsi = array(
        'font'  => array(
            //'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 10,
            'name'  => 'Arial',
            //'NumberFormat' => 'FORMAT_TEXT'
        ));   

        $styleFooter = array(
        'font'  => array(
        'bold'  => true,
            //'color' => array('rgb' => 'FF0000'),
            'size'  => 11,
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
        $this->excel->getActiveSheet()->getStyle('A6:CA6')->applyFromArray($styleHeader);
        
        //$this->excel->getActiveSheet()->getStyle('A1:A4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A6:CA6')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
 		$this->excel->getActiveSheet()->getStyle('A6:CA6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A6:CD6')->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
        $this->excel->getActiveSheet()->getStyle('A6:CA6')->getAlignment()->setWrapText(true);
 


        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(30);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(15); 
		$this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(15);       
		$this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('N')->setWidth(15);    
        $this->excel->getActiveSheet()->getColumnDimension('O')->setWidth(15); 
        $this->excel->getActiveSheet()->getColumnDimension('P')->setWidth(50); 
        $this->excel->getActiveSheet()->getColumnDimension('Q')->setWidth(15); 
        $this->excel->getActiveSheet()->getColumnDimension('R')->setWidth(15);

        $this->excel->getActiveSheet()->getColumnDimension('S')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('T')->setWidth(25);
		$this->excel->getActiveSheet()->getColumnDimension('U')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('V')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('W')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('X')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('Y')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('Z')->setWidth(50);
		$this->excel->getActiveSheet()->getColumnDimension('AA')->setWidth(50);
		$this->excel->getActiveSheet()->getColumnDimension('AB')->setWidth(50); 
		$this->excel->getActiveSheet()->getColumnDimension('AC')->setWidth(50);       
		$this->excel->getActiveSheet()->getColumnDimension('AD')->setWidth(50);
        $this->excel->getActiveSheet()->getColumnDimension('AE')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('AF')->setWidth(15);    
        $this->excel->getActiveSheet()->getColumnDimension('AG')->setWidth(15); 
        $this->excel->getActiveSheet()->getColumnDimension('AH')->setWidth(15); 
        $this->excel->getActiveSheet()->getColumnDimension('AI')->setWidth(15); 
        $this->excel->getActiveSheet()->getColumnDimension('AJ')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('AK')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('AL')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('AM')->setWidth(20); 
		$this->excel->getActiveSheet()->getColumnDimension('AN')->setWidth(25);       
		$this->excel->getActiveSheet()->getColumnDimension('AO')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('AP')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('AQ')->setWidth(15);    
        $this->excel->getActiveSheet()->getColumnDimension('AR')->setWidth(15); 
        $this->excel->getActiveSheet()->getColumnDimension('AS')->setWidth(15); 
        $this->excel->getActiveSheet()->getColumnDimension('AT')->setWidth(15); 
        $this->excel->getActiveSheet()->getColumnDimension('AU')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('AV')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('AW')->setWidth(15);    
        $this->excel->getActiveSheet()->getColumnDimension('AX')->setWidth(15); 
        $this->excel->getActiveSheet()->getColumnDimension('AY')->setWidth(15); 
        $this->excel->getActiveSheet()->getColumnDimension('AZ')->setWidth(15); 
        $this->excel->getActiveSheet()->getColumnDimension('BA')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('BB')->setWidth(15);                                         
        $this->excel->getActiveSheet()->getColumnDimension('BC')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('BD')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('BE')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('BF')->setWidth(15);    
        $this->excel->getActiveSheet()->getColumnDimension('BG')->setWidth(15); 
        $this->excel->getActiveSheet()->getColumnDimension('BH')->setWidth(15); 
        $this->excel->getActiveSheet()->getColumnDimension('BI')->setWidth(15); 
        $this->excel->getActiveSheet()->getColumnDimension('BJ')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('BK')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('BL')->setWidth(50);
		$this->excel->getActiveSheet()->getColumnDimension('BM')->setWidth(20); 
		$this->excel->getActiveSheet()->getColumnDimension('BN')->setWidth(25);       
		$this->excel->getActiveSheet()->getColumnDimension('BO')->setWidth(25);
        $this->excel->getActiveSheet()->getColumnDimension('BP')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('BQ')->setWidth(15);    
        $this->excel->getActiveSheet()->getColumnDimension('BR')->setWidth(15); 
        $this->excel->getActiveSheet()->getColumnDimension('BS')->setWidth(15); 
        $this->excel->getActiveSheet()->getColumnDimension('BT')->setWidth(25); 
        $this->excel->getActiveSheet()->getColumnDimension('BU')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('BV')->setWidth(15);
        $this->excel->getActiveSheet()->getColumnDimension('BW')->setWidth(15);    
        $this->excel->getActiveSheet()->getColumnDimension('BX')->setWidth(15); 
        $this->excel->getActiveSheet()->getColumnDimension('BY')->setWidth(15); 
        $this->excel->getActiveSheet()->getColumnDimension('BZ')->setWidth(15); 
        $this->excel->getActiveSheet()->getColumnDimension('CA')->setWidth(15);


 //if ($this->form_validation->run()) {
 
//        $pengguna = $this->db->query("select nama_pengguna from hr_pengguna where kd_pengguna='$select_wilayah'");
//        $nm_pengguna=$pengguna->row()->nama_pengguna;  
//
        $this->excel->getActiveSheet()->setCellValue('A1', 'Format Import Pegawai ');        
        $this->excel->getActiveSheet()->setCellValue('A3', 'PT. ARTDECO SEJAHTERA ABADI');
     


        $this->excel->getActiveSheet()->setCellValue('A6', 'NIK');
        $this->excel->getActiveSheet()->setCellValue('B6', 'NO REK GAJI');
        $this->excel->getActiveSheet()->setCellValue('C6', 'USER');
        $this->excel->getActiveSheet()->setCellValue('D6', 'CABANG PENGGUNA');
        $this->excel->getActiveSheet()->setCellValue('E6', 'PENEMPATAN');
        $this->excel->getActiveSheet()->setCellValue('F6', 'NAMA PEGAWAI');
        $this->excel->getActiveSheet()->setCellValue('G6', 'JABATAN');
        $this->excel->getActiveSheet()->setCellValue('H6', 'TGL EFEKTIF KERJA');
        $this->excel->getActiveSheet()->setCellValue('I6', 'STATUS');
        $this->excel->getActiveSheet()->setCellValue('J6', 'TEMPAT LAHIR');
        $this->excel->getActiveSheet()->setCellValue('K6', 'TANGGAL LAHIR');
        $this->excel->getActiveSheet()->setCellValue('L6', 'JENIS KELAMIN');
        $this->excel->getActiveSheet()->setCellValue('M6', 'NO HP');
        $this->excel->getActiveSheet()->setCellValue('N6', 'GOLONGAN DARAH');
        $this->excel->getActiveSheet()->setCellValue('O6', 'AGAMA');
        $this->excel->getActiveSheet()->setCellValue('P6', 'ALAMAT LENGKAP');
        $this->excel->getActiveSheet()->setCellValue('Q6', 'RT');
        $this->excel->getActiveSheet()->setCellValue('R6', 'RW');
        $this->excel->getActiveSheet()->setCellValue('S6', 'DESA/KEL');
        $this->excel->getActiveSheet()->setCellValue('T6', 'KECAMATAN');
        $this->excel->getActiveSheet()->setCellValue('U6', 'KOTA/KAB');
        $this->excel->getActiveSheet()->setCellValue('V6', 'KODE POS');
        $this->excel->getActiveSheet()->setCellValue('W6', 'PROVINSI');
        $this->excel->getActiveSheet()->setCellValue('X6', 'ALAMAT EMAIL');
        $this->excel->getActiveSheet()->setCellValue('Y6', 'NO TEL RUMAH');
        $this->excel->getActiveSheet()->setCellValue('Z6', 'NO KTP');
        
        $this->excel->getActiveSheet()->setCellValue('AA6', 'NO SIM');
        $this->excel->getActiveSheet()->setCellValue('AB6', 'NO NPWP');
        $this->excel->getActiveSheet()->setCellValue('AC6', 'NO BPJS KETENAGAKERJAAN');
        $this->excel->getActiveSheet()->setCellValue('AD6', 'NO BPJS KESEHATAN / ASURANSI KESEHATAN');
        $this->excel->getActiveSheet()->setCellValue('AE6', 'NO PKWT');
        $this->excel->getActiveSheet()->setCellValue('AF6', 'TGL PKWT');
        $this->excel->getActiveSheet()->setCellValue('AG6', 'Jatuh Tempo PKWT');
        $this->excel->getActiveSheet()->setCellValue('AH6', 'STATUS PERNIKAHAN');
        $this->excel->getActiveSheet()->setCellValue('AI6', 'STATUS PAJAK');
        $this->excel->getActiveSheet()->setCellValue('AJ6', 'JENJANG');
        $this->excel->getActiveSheet()->setCellValue('AK6', 'PENDIDIKAN AKHIR');
        $this->excel->getActiveSheet()->setCellValue('AL6', 'LEMBAGA PENDIDIKAN AKHIR');
        $this->excel->getActiveSheet()->setCellValue('AM6', 'JURUSAN');
        $this->excel->getActiveSheet()->setCellValue('AN6', 'IPK');
        $this->excel->getActiveSheet()->setCellValue('AO6', 'KELUARGA STATUS PASANGAN');
        $this->excel->getActiveSheet()->setCellValue('AP6', 'NAMA PASANGAN');
        $this->excel->getActiveSheet()->setCellValue('AQ6', 'NO TELP PASANGAN');
        $this->excel->getActiveSheet()->setCellValue('AR6', 'TEMPAT LAHIR PASANGAN');
        $this->excel->getActiveSheet()->setCellValue('AS6', 'TGL LAHIR PASANGAN');
        $this->excel->getActiveSheet()->setCellValue('AT6', 'KELUARGA STATUS ANAK 1');
        $this->excel->getActiveSheet()->setCellValue('AU6', 'NAMA ANAK 1');
        $this->excel->getActiveSheet()->setCellValue('AV6', 'TEMPAT LAHIR ANAK 1');
        $this->excel->getActiveSheet()->setCellValue('AW6', 'TGL LAHIR ANAK 1');
        $this->excel->getActiveSheet()->setCellValue('AX6', 'KELUARGA STATUS ANAK 2');
        $this->excel->getActiveSheet()->setCellValue('AY6', 'NAMA ANAK 2');
        $this->excel->getActiveSheet()->setCellValue('AZ6', 'TEMPAT LAHIR ANAK 2');
 
        $this->excel->getActiveSheet()->setCellValue('BA6', 'TGL LAHIR ANAK 2');
        $this->excel->getActiveSheet()->setCellValue('BB6', 'KELUARGA STATUS ANAK 3');
        $this->excel->getActiveSheet()->setCellValue('BC6', 'NAMA ANAK 3');
        $this->excel->getActiveSheet()->setCellValue('BD6', 'TEMPAT LAHIR ANAK 3');
        $this->excel->getActiveSheet()->setCellValue('BE6', 'TGL LAHIR ANAK 3');
        $this->excel->getActiveSheet()->setCellValue('BF6', 'KELUARGA STATUS IBU');
        $this->excel->getActiveSheet()->setCellValue('BG6', 'NAMA IBU KANDUNG');
        $this->excel->getActiveSheet()->setCellValue('BH6', 'KELUARGA STATUS AYAH');
        $this->excel->getActiveSheet()->setCellValue('BI6', 'NAMA AYAH');
        $this->excel->getActiveSheet()->setCellValue('BJ6', 'KEL TDK SERUMAH YG DPT DIHUB');
        $this->excel->getActiveSheet()->setCellValue('BK6', 'HUB KEL');
        $this->excel->getActiveSheet()->setCellValue('BL6', 'ALAMAT KEL YG DPT DIHUB');
        $this->excel->getActiveSheet()->setCellValue('BM6', 'RT');
        $this->excel->getActiveSheet()->setCellValue('BN6', 'RW');
        $this->excel->getActiveSheet()->setCellValue('BO6', 'DESA/KEL');
        $this->excel->getActiveSheet()->setCellValue('BP6', 'KEC');
        $this->excel->getActiveSheet()->setCellValue('BQ6', 'KOTA/KAB');
        $this->excel->getActiveSheet()->setCellValue('BR6', 'KODE POS');
        $this->excel->getActiveSheet()->setCellValue('BS6', 'PROVINSI');
        $this->excel->getActiveSheet()->setCellValue('BT6', 'NOMOR TELEPON KELUARGA YG BISA DIHUBUNGI');
        $this->excel->getActiveSheet()->setCellValue('BU6', 'PENGALAMAN KERJA & JABATAN (1)');
        $this->excel->getActiveSheet()->setCellValue('BV6', 'PENGALAMAN KERJA & JABATAN (2)');
        $this->excel->getActiveSheet()->setCellValue('BW6', 'PENGALAMAN KERJA & JABATAN (3)');
        $this->excel->getActiveSheet()->setCellValue('BX6', 'JENIS PEGAWAI');
        $this->excel->getActiveSheet()->setCellValue('BY6', 'STATUS AKTIF');
        $this->excel->getActiveSheet()->setCellValue('BZ6', 'WIL UMK');
        $this->excel->getActiveSheet()->setCellValue('CA6', 'IURAN BPJSK');
        $this->excel->getActiveSheet()->setCellValue('CB6', 'ROLES'); 
        $this->excel->getActiveSheet()->setCellValue('CC6', 'KD SEKTOR');        
        $this->excel->getActiveSheet()->setCellValue('CD6', 'OPEX');  
                
       $this->db->select("a.nik, a.nama,a.nick_name, a.kd_level, a.apr, a.id, a.status_kerja, a.kd_jabatan, a.kd_cabang, a.no_sk, a.kd_wilayah,a.tanggal_jth_tempo_pkwt, 
                     a.tgl_masuk, a.tanggal_hitung, a.tanggal_inisialisasi, a.tanggal_sk, a.tanggal_pengangkatan, a.tgl_capeg, a.tanggal_sk, a.status_aktif, a.kd_cabang_penempatan,                     
                     a.tgl_update, a.approval_admin_cabang, a.approval_admin_pusat,
                     e.g_depan, e.g_belakang, e.tmp_lahir as kode_tmp_lahir, 
                     e.tgl_lahir, e.gender, e.status_kawin, e.status_pajak, e.ref_nik, a.perubahan_data,
                     e.agama,e.suku,e.kebangsaan,e.no_ktp,e.no_sim,e.npwp,e.alamat,e.alamat_ktp,e.rtrw_ktp,e.rtrw,e.kelurahan_ktp,e.kelurahan,e.kecamatan_ktp,e.kecamatan,e.select_kota_ktp,e.kota,e.select_propinsi_ktp,e.propinsi,
                     e.kd_pos_ktp,e.kd_pos,e.telpon,e.email,e.mobile,e.mobile2, e.rekening, e.no_jamsostek, e.no_bpjsk, e.foto, e.file_ktp, e.file_sim, e.file_npwp, e.file_jamsostek, e.file_bpjsk, e.st_rumah_dinas, e.dokumen_pendukung, e.dokumen_pendukung_name,                            
                     e.tmn_nama,e.tmn_alamat,e.tmn_mobile,e.tmn_email,e.tmn_status,
                     e.gol_darah,e.gapok,a.jenis_peg,a.kd_wil_umk,e.iuran_bpjsk,a.kd_sektor,a.status_aktif,e.opex");

        $this->db->from('hr_pegawai a');
        $this->db->join('hr_pegawai_detail e', 'a.nik = e.nik', 'left');
        $this->db->where_condition($condition);
        $this->db->order_by('a.no_urut','asc');
        $hasil =$this->db->get();
        $no=1;
        $row=7;

        foreach ($hasil->result() as $item)
        { 
           $nik = $item->nik;
           $gender = $item->gender;
           $rtrw = $item->rtrw;
           $explode_rt_rw = explode('/', $rtrw);
           //print_debug($explode_rt_rw[1]);

           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'CD'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
       	   $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'CD'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'CD'.$row)->getAlignment()->setWrapText(true);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'CD'.$row)->applyFromArray($styleIsi);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'CD'.$row)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
           //$this->excel->getActiveSheet()->getStyle('Z'.$row.':'.'AD'.$row)->setCellValueExplicit('A1', '1234', PHPExcel_Cell_DataType::TYPE_STRING);
           
           $this->excel->getActiveSheet()->setCellValue('A'.$row, $nik);
           $this->excel->getActiveSheet()->setCellValueExplicit('B'.$row, $item->rekening, PHPExcel_Cell_DataType::TYPE_STRING);
           $this->excel->getActiveSheet()->setCellValue('C'.$row, $item->kd_wilayah);
           $this->excel->getActiveSheet()->setCellValue('D'.$row, $item->kd_cabang);
           $this->excel->getActiveSheet()->setCellValue('E'.$row, $item->kd_cabang_penempatan);
           $this->excel->getActiveSheet()->setCellValue('F'.$row, $item->nama);
           $this->excel->getActiveSheet()->setCellValue('G'.$row, $item->kd_jabatan);
           $this->excel->getActiveSheet()->setCellValue('H'.$row, $item->tgl_masuk);
           $this->excel->getActiveSheet()->setCellValueExplicit('I'.$row, $item->status_kerja, PHPExcel_Cell_DataType::TYPE_STRING);
           $this->excel->getActiveSheet()->setCellValue('J'.$row, $item->kode_tmp_lahir);
           $this->excel->getActiveSheet()->setCellValue('K'.$row, $item->tgl_lahir);
           $this->excel->getActiveSheet()->setCellValue('L'.$row, $item->gender);
           $this->excel->getActiveSheet()->setCellValueExplicit('M'.$row, $item->mobile, PHPExcel_Cell_DataType::TYPE_STRING);
           $this->excel->getActiveSheet()->setCellValue('N'.$row, $item->gol_darah);
           $this->excel->getActiveSheet()->setCellValue('O'.$row, $item->agama);
           $this->excel->getActiveSheet()->setCellValue('P'.$row, $item->alamat);
           $this->excel->getActiveSheet()->setCellValue('Q'.$row, $explode_rt_rw[0]);
           $this->excel->getActiveSheet()->setCellValue('R'.$row, $explode_rt_rw[1]);
           $this->excel->getActiveSheet()->setCellValue('S'.$row, $item->kelurahan);
           $this->excel->getActiveSheet()->setCellValue('T'.$row, $item->kecamatan);
           $this->excel->getActiveSheet()->setCellValue('U'.$row, $item->kota);
           $this->excel->getActiveSheet()->setCellValue('V'.$row, $item->kd_pos);
           $this->excel->getActiveSheet()->setCellValue('W'.$row, $item->propinsi);
           $this->excel->getActiveSheet()->setCellValue('X'.$row, $item->email);
           $this->excel->getActiveSheet()->setCellValueExplicit('Y'.$row, $item->telpon, PHPExcel_Cell_DataType::TYPE_STRING);
           $this->excel->getActiveSheet()->setCellValueExplicit('Z'.$row, $item->no_ktp, PHPExcel_Cell_DataType::TYPE_STRING);
           $this->excel->getActiveSheet()->setCellValueExplicit('AA'.$row, $item->no_sim, PHPExcel_Cell_DataType::TYPE_STRING);
           $this->excel->getActiveSheet()->setCellValueExplicit('AB'.$row, $item->npwp, PHPExcel_Cell_DataType::TYPE_STRING);                 
           $this->excel->getActiveSheet()->setCellValueExplicit('AC'.$row, $item->no_jamsostek, PHPExcel_Cell_DataType::TYPE_STRING);
           $this->excel->getActiveSheet()->setCellValueExplicit('AD'.$row, $item->no_bpjsk, PHPExcel_Cell_DataType::TYPE_STRING);
           $this->excel->getActiveSheet()->setCellValue('AE'.$row, $item->no_sk);
           $this->excel->getActiveSheet()->setCellValue('AF'.$row, $item->tanggal_sk);
           $this->excel->getActiveSheet()->setCellValue('AG'.$row, $item->tanggal_jth_tempo_pkwt);
           $this->excel->getActiveSheet()->setCellValue('AH'.$row, $item->status_kawin);
           $this->excel->getActiveSheet()->setCellValue('AI'.$row, $item->status_pajak);
 
             $sqlsekolah="select a.jenjang,b.jenjang as didik,a.nama_sekolah,jurusan,nilai from hr_mpeg_sekolah a left join hr_ref_jenjang b
                        on  CAST(a.jenjang AS integer)=b.jenjang_id where a.nik='$nik'";
                  $query2 = $this->db->query($sqlsekolah); 
                         
                foreach ($query2->result() as $itemsekolah)
                {    
                   $this->excel->getActiveSheet()->setCellValue('AJ'.$row, $itemsekolah->jenjang);
                   $this->excel->getActiveSheet()->setCellValue('AK'.$row, $itemsekolah->didik);
                   $this->excel->getActiveSheet()->setCellValue('AL'.$row, $itemsekolah->nama_sekolah);
                   $this->excel->getActiveSheet()->setCellValue('AM'.$row, $itemsekolah->jurusan);
                   $this->excel->getActiveSheet()->setCellValue('AN'.$row, $itemsekolah->nilai);                    

                }     

 
             if($gender=='2'){
                $pasangan = '4';
             }else{
                $pasangan = '3';
             }
              $sqlkeluarga="select keluarga_nama,keluarga_status_id,keluarga_no_telp,kd_keluarga_tempat_lahir,
              keluarga_tanggal_lahir from hr_pegawai_keluarga where nik='$nik' and keluarga_status_id='$pasangan'";
                  $query2 = $this->db->query($sqlkeluarga); 
                         
                foreach ($query2->result() as $itempasangan)
                {    
                   $this->excel->getActiveSheet()->setCellValue('AO'.$row, $itempasangan->keluarga_status_id);
                   $this->excel->getActiveSheet()->setCellValue('AP'.$row, $itempasangan->keluarga_nama);
                   $this->excel->getActiveSheet()->setCellValue('AQ'.$row, $itempasangan->keluarga_no_telp);
                   $this->excel->getActiveSheet()->setCellValue('AR'.$row, $itempasangan->kd_keluarga_tempat_lahir);
                   $this->excel->getActiveSheet()->setCellValue('AS'.$row, $itempasangan->keluarga_tanggal_lahir);
                }     

               $sqlanak1="select keluarga_nama,keluarga_status_id,kd_keluarga_tempat_lahir,
              keluarga_tanggal_lahir from hr_pegawai_keluarga where nik='$nik' and keluarga_status_id='5'";
                  $query2 = $this->db->query($sqlanak1); 
                         
                foreach ($query2->result() as $itemanak1)
                {    
                   $this->excel->getActiveSheet()->setCellValue('AT'.$row, $itemanak1->keluarga_status_id);
                   $this->excel->getActiveSheet()->setCellValue('AU'.$row, $itemanak1->keluarga_nama);
                   $this->excel->getActiveSheet()->setCellValue('AV'.$row, $itemanak1->kd_keluarga_tempat_lahir);
                   $this->excel->getActiveSheet()->setCellValue('AW'.$row, $itemanak1->keluarga_tanggal_lahir);
                }   
 

               $sqlanak2="select keluarga_nama,keluarga_status_id,kd_keluarga_tempat_lahir,
              keluarga_tanggal_lahir from hr_pegawai_keluarga where nik='$nik' and keluarga_status_id='6'";
                  $query2 = $this->db->query($sqlanak2); 
                         
                foreach ($query2->result() as $itemanak2)
                {    
                   $this->excel->getActiveSheet()->setCellValue('AX'.$row, $itemanak2->keluarga_status_id);
                   $this->excel->getActiveSheet()->setCellValue('AY'.$row, $itemanak2->keluarga_nama);
                   $this->excel->getActiveSheet()->setCellValue('AZ'.$row, $itemanak2->kd_keluarga_tempat_lahir);
                   $this->excel->getActiveSheet()->setCellValue('BA'.$row, $itemanak2->keluarga_tanggal_lahir);
                }   


               $sqlanak3="select keluarga_nama,keluarga_status_id,kd_keluarga_tempat_lahir,
              keluarga_tanggal_lahir from hr_pegawai_keluarga where nik='$nik' and keluarga_status_id='7'";
                  $query2 = $this->db->query($sqlanak3); 
                         
                foreach ($query2->result() as $itemanak3)
                {    
                   $this->excel->getActiveSheet()->setCellValue('BB'.$row, $itemanak3->keluarga_status_id);
                   $this->excel->getActiveSheet()->setCellValue('BC'.$row, $itemanak3->keluarga_nama);
                   $this->excel->getActiveSheet()->setCellValue('BD'.$row, $itemanak3->kd_keluarga_tempat_lahir);
                   $this->excel->getActiveSheet()->setCellValue('BE'.$row, $itemanak3->keluarga_tanggal_lahir);
                }   

               $sqlibu="select keluarga_nama,keluarga_status_id,kd_keluarga_tempat_lahir,
              keluarga_tanggal_lahir from hr_pegawai_keluarga where nik='$nik' and keluarga_status_id='2'";
                  $query2 = $this->db->query($sqlibu); 
                         
                foreach ($query2->result() as $itemibu)
                {    
                   $this->excel->getActiveSheet()->setCellValue('BF'.$row, $itemibu->keluarga_status_id);
                   $this->excel->getActiveSheet()->setCellValue('BG'.$row, $itemibu->keluarga_nama);

                }   

               $sqlayah="select keluarga_nama,keluarga_status_id,kd_keluarga_tempat_lahir,
              keluarga_tanggal_lahir from hr_pegawai_keluarga where nik='$nik' and keluarga_status_id='1'";
                  $query2 = $this->db->query($sqlayah); 
                         
                foreach ($query2->result() as $itemayah)
                {    
                   $this->excel->getActiveSheet()->setCellValue('BH'.$row, $itemayah->keluarga_status_id);
                   $this->excel->getActiveSheet()->setCellValue('BI'.$row, $itemayah->keluarga_nama);

                }   


           $this->excel->getActiveSheet()->setCellValue('BJ'.$row, $item->tmn_nama);
           $this->excel->getActiveSheet()->setCellValue('BK'.$row, $item->tmn_status);
           $this->excel->getActiveSheet()->setCellValue('BL'.$row, $item->tmn_alamat);
           $this->excel->getActiveSheet()->setCellValue('BM'.$row, '');
           $this->excel->getActiveSheet()->setCellValue('BN'.$row, '');
           $this->excel->getActiveSheet()->setCellValue('BO'.$row, '');
           $this->excel->getActiveSheet()->setCellValue('BP'.$row, '');
           $this->excel->getActiveSheet()->setCellValue('BQ'.$row, '');
           $this->excel->getActiveSheet()->setCellValue('BR'.$row, '');
           $this->excel->getActiveSheet()->setCellValue('BS'.$row, '');
           $this->excel->getActiveSheet()->setCellValueExplicit('BT'.$row, $item->tmn_mobile, PHPExcel_Cell_DataType::TYPE_STRING );
           $this->excel->getActiveSheet()->setCellValue('BU'.$row, '');
           $this->excel->getActiveSheet()->setCellValue('BV'.$row, '');
           $this->excel->getActiveSheet()->setCellValue('BW'.$row, '');
           $this->excel->getActiveSheet()->setCellValueExplicit('BX'.$row, $item->jenis_peg, PHPExcel_Cell_DataType::TYPE_STRING);
           $this->excel->getActiveSheet()->setCellValue('BY'.$row, $item->status_aktif);
           $this->excel->getActiveSheet()->setCellValue('BZ'.$row, $item->kd_wil_umk);
           $this->excel->getActiveSheet()->setCellValue('CA'.$row, $item->iuran_bpjsk);

              $sqlroles="select grup_id from hr_user where nik='$nik'";
                  $query2 = $this->db->query($sqlroles); 
 
                 foreach ($query2->result() as $itemroles)
                {  

           $this->excel->getActiveSheet()->setCellValue('CB'.$row, $itemroles->grup_id);
                }
 
           $this->excel->getActiveSheet()->setCellValue('CC'.$row, $item->kd_sektor);
           $this->excel->getActiveSheet()->setCellValue('CD'.$row, $item->opex);
               $no++;
        	$row++;

                            
        }


        
//        $tanggal_dibayar=date("Y-m-d");
//
//        $kode_laporan ='gaji';
//        $data_pejabat = $this->pejabat_ttd_model->get_data(array('a.penghasilan_id' => $kode_laporan, 'a.status' => 't'));
//        $posisi = $data_pejabat->row()->posisi;
//        //print_debug($posisi);
//        // $data_pejabat = $CI->pejabat_ttd_model->get_data(array('a.penghasilan_id' => $this->kode_laporan));
//        if ($data_pejabat->num_rows() > 0) {
//
//            $dp = $data_pejabat->row()->pejabat;
//            //print_debug($dp);
//            if (!empty($dp)) {
//                // Selech pejabat yang menandatangani
//                $ttd_title = '';
//                $ttd_nama = '';
//                $list_pejabat = $this->pejabat_ttd_model->parsing_pejabat($dp);
//
//
//
//                foreach ($list_pejabat as $pejabat) {
//                    if ($pejabat['status']) {
//                        $ttd_title .= $pejabat['keterangan'];
//
//                        $nama = '';
//                        $order = 1;
//                        foreach ($pejabat['pejabat'] as $value) {
//                            if ($order > 1) {
//                                $nama .= '                    ';
//                            }
//                            $nama .=  $value['nama'];
//                            $order++;
//                        }
//
//                        $ttd_nama .=  $nama ;
//                    } else {
//                        $ttd_title .= '';
//                        $ttd_nama .= '';
//                    }
//                }
//
//                
//
//        
//            }
//        }
//
//
////print_debug($ttd_title);
//       ///print_debug($tanggal);
//        if($posisi=='kanan'){
//        $rowttd1=$row+2;
//        $this->excel->getActiveSheet()->mergeCells('K'.$rowttd1.':'.'N'.$rowttd1);
//        $this->excel->getActiveSheet()->getStyle('K'.$rowttd1.':'.'N'.$rowttd1)->applyFromArray($styleIsi);
//        $this->excel->getActiveSheet()->getStyle('K'.$rowttd1.':'.'N'.$rowttd1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//        $rowttd2=$rowttd1+1;
//        $this->excel->getActiveSheet()->getStyle('K'.$rowttd2.':'.'N'.$rowttd2)->applyFromArray($styleFooter);
//        $this->excel->getActiveSheet()->mergeCells('K'.$rowttd2.':'.'N'.$rowttd2);
//        $this->excel->getActiveSheet()->getStyle('K'.$rowttd2.':'.'N'.$rowttd2)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//        $rowttd3=$rowttd2+1;
//        $this->excel->getActiveSheet()->getStyle('K'.$rowttd3.':'.'N'.$rowttd3)->applyFromArray($styleFooter);
//        $this->excel->getActiveSheet()->mergeCells('K'.$rowttd3.':'.'N'.$rowttd3);
//        $this->excel->getActiveSheet()->getStyle('K'.$rowttd3.':'.'N'.$rowttd3)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//        
//        $rowttd4=$rowttd3+6;
//        $this->excel->getActiveSheet()->getStyle('K'.$rowttd4.':'.'N'.$rowttd4)->applyFromArray($styleFooter);
//        $this->excel->getActiveSheet()->mergeCells('K'.$rowttd4.':'.'N'.$rowttd4);
//        $this->excel->getActiveSheet()->getStyle('K'.$rowttd4.':'.'N'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//        
//        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);
//
//
//        $this->excel->getActiveSheet()->setCellValue('K'.$rowttd1, 'BANDUNG, '. $tanggal);
//        $this->excel->getActiveSheet()->setCellValue('K'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
//        $this->excel->getActiveSheet()->setCellValue('K'.$rowttd3, $ttd_title);
//        $this->excel->getActiveSheet()->setCellValue('K'.$rowttd4, $nama);
//        }elseif($posisi=='kiri'){
//        $rowttd1=$row+2;
//        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd1.':'.'D'.$rowttd1);
//        $this->excel->getActiveSheet()->getStyle('B'.$rowttd1.':'.'D'.$rowttd1)->applyFromArray($styleIsi);
//        $this->excel->getActiveSheet()->getStyle('B'.$rowttd1.':'.'D'.$rowttd1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//        $rowttd2=$rowttd1+1;
//        $this->excel->getActiveSheet()->getStyle('B'.$rowttd2.':'.'D'.$rowttd2)->applyFromArray($styleFooter);
//        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd2.':'.'D'.$rowttd2);
//        $this->excel->getActiveSheet()->getStyle('B'.$rowttd2.':'.'D'.$rowttd2)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//        $rowttd3=$rowttd2+1;
//        $this->excel->getActiveSheet()->getStyle('B'.$rowttd3.':'.'D'.$rowttd3)->applyFromArray($styleFooter);
//        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd3.':'.'D'.$rowttd3);
//        $this->excel->getActiveSheet()->getStyle('B'.$rowttd3.':'.'D'.$rowttd3)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//        
//        $rowttd4=$rowttd3+6;
//        $this->excel->getActiveSheet()->getStyle('B'.$rowttd4.':'.'D'.$rowttd4)->applyFromArray($styleFooter);
//        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd4.':'.'D'.$rowttd4);
//        $this->excel->getActiveSheet()->getStyle('B'.$rowttd4.':'.'D'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//        
//        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);
//            
//        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd1, 'BANDUNG, '. $tanggal);
//        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
//        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd3, $ttd_title);
//        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd4, $nama);    
//        }elseif($posisi=='tengah'){
//        $rowttd1=$row+2;
//        $this->excel->getActiveSheet()->mergeCells('F'.$rowttd1.':'.'H'.$rowttd1);
//        $this->excel->getActiveSheet()->getStyle('F'.$rowttd1.':'.'H'.$rowttd1)->applyFromArray($styleIsi);
//        $this->excel->getActiveSheet()->getStyle('F'.$rowttd1.':'.'H'.$rowttd1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//        $rowttd2=$rowttd1+1;
//        $this->excel->getActiveSheet()->getStyle('F'.$rowttd2.':'.'H'.$rowttd2)->applyFromArray($styleFooter);
//        $this->excel->getActiveSheet()->mergeCells('F'.$rowttd2.':'.'H'.$rowttd2);
//        $this->excel->getActiveSheet()->getStyle('F'.$rowttd2.':'.'H'.$rowttd2)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//        $rowttd3=$rowttd2+1;
//        $this->excel->getActiveSheet()->getStyle('F'.$rowttd3.':'.'H'.$rowttd3)->applyFromArray($styleFooter);
//        $this->excel->getActiveSheet()->mergeCells('F'.$rowttd3.':'.'H'.$rowttd3);
//        $this->excel->getActiveSheet()->getStyle('F'.$rowttd3.':'.'H'.$rowttd3)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//        
//        $rowttd4=$rowttd3+6;
//        $this->excel->getActiveSheet()->getStyle('F'.$rowttd4.':'.'H'.$rowttd4)->applyFromArray($styleFooter);
//        $this->excel->getActiveSheet()->mergeCells('F'.$rowttd4.':'.'H'.$rowttd4);
//        $this->excel->getActiveSheet()->getStyle('F'.$rowttd4.':'.'H'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//        
//        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);
//
//        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd1, 'BANDUNG, '. $tanggal);
//        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
//        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd3, $ttd_title);
//        $this->excel->getActiveSheet()->setCellValue('F'.$rowttd4, $nama);    
//        }        
//        
        $filename='format_export_pegawai.xls';
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'.$filename.'"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');  
      //  }else {
//            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
//        }
    }


}

/* End of file pegawai.php */
/* Location: ./application/controllers/pegawai.php */