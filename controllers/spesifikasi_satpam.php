<?php 

class spesifikasi_satpam extends CI_Controller {
    
    private $class_name;
    private $limit = 10;
    private $is_sdm;
    private $nik_session;

    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        // Protection
        hprotection::login();
        $this->access_right->check();
        $this->access_right->otoritas('view', true);
        $this->is_sdm      = $this->access_right->get_role('data') == '1' ? false : true;
        $this->nik_session = $this->session->userdata('nik_session');

        // Global Model
        $this->load->model($this->class_name . '_model');
        $this->load->model('pejabat_ttd_model');
    }

    public function index() {
        $this->load->model('pengguna_model');
        $this->load->model('lokasi_kerja_model');
        $this->load->model('jabatan_model');
        $this->load->model('komponen_tagihan_os_model');
        $this->load->model('wilayah_hukum_model');
        $this->load->model('kompetensi_satpam_model'); 

        
        $data['options_lokasi_kerja'] = $this->pengguna_model->options_lokasi();
        $data['cabang_source'] = base_url('pegawai/get_cabang');
        $data['penempatan_source'] = base_url('pegawai/get_penempatan');
        $data['jabatan_source'] = base_url('pegawai/get_jabatan');
        $data['wilkum'] = $this->wilayah_hukum_model->options('--Semua--');
        $data['kompetensi'] = $this->kompetensi_satpam_model->options('--Semua--');
        $data['lokasicabang_options'] = $this->lokasi_kerja_model->options_kelas('--Pilih Cabang--');
        $data['kcp_options'] = $this->lokasi_kerja_model->options_kcp('--Semua--');
        $data['jabatan_options'] = $this->jabatan_model->options('--Semua--');


        $data['pegawai_source'] = base_url('pegawai/search_pegawai');

        $data['is_sdm']         = $this->is_sdm;
        
        $data['data_source']    = base_url($this->class_name . '/load');

        $data['title']          = '<i class="icon-time"></i> Data Satpam ';
        $data['page']           = $this->class_name . '/index';
        
        $data['button_group']   = array();
        if ($this->access_right->otoritas('add')) {
            $data['button_group'][] = anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url($this->class_name . '/add')));
        }

        $base_url        = base_url() . $this->class_name;
        $base_url_images = base_url() . 'images';

        $data['import_group'] = array();
        if ($this->access_right->otoritas('import')) {
            $data['import_group'] = array(
                anchor(null, '<img src="' . $base_url_images . '/database_add.png" />', array('id' => 'button-print-import', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Import Data', 'onclick' => 'load_form_modal(this.id)', 'data-source' => $base_url . '/import')),
                anchor(null, '<img src="' . $base_url_images . '/clock_history_frame.png" />', array('id' => 'button-print-synchronize', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Download data dari mesin', 'onclick' => 'load_form_modal(this.id)', 'data-source' => $base_url . '/synchronize'))
            );
        }

        $data['print_group'] = array();
        if ($this->access_right->otoritas('print')) {
            $data['print_group'] = array(
                anchor(null, '<img src="' . $base_url_images . '/doc_pdf.png" />', array('id' => 'button-print-pdf2', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Rekap Pegawai', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/pdf')),
                anchor(null, '<img src="' . $base_url_images . '/doc_excel.png" />', array('id' => 'button-print-excel', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak Excel', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/excel'))
                
            );

            $data['dropdown_print_options'] = array(
                '' => array('title' => '--Pilih Cetak Laporan--', 'icon' => ''),
                $base_url . '/pdf' => array('title' => 'Cetak PDF', 'icon' => $base_url_images . '/doc_pdf.png'),
                $base_url . '/excel' => array('title' => 'Cetak Excel', 'icon' => $base_url_images . '/doc_excel.png')
            );
        }


        //$data['ketabsen_options']    = $this->referensi_ketabsen_model->options('--Semua Keterangan--');
       

        $this->access_right->activity_logs('view', 'Spesifikasi Satpam ');
        $this->load->view('template', $data);
    }


 function _mpdf($judul='',$isi='',$lMargin=5,$rMargin=5,$font=12,$orientasi='') {
        
        ini_set("memory_limit","-1");
        $this->load->library('mpdf');


        
        /*
        $this->mpdf->progbar_altHTML = '<html><body>
	                                    <div style="margin-top: 5em; text-align: center; font-family: Verdana; font-size: 12px;"><img style="vertical-align: middle" src="'.base_url().'images/loading.gif" /> Creating PDF file. Please wait...</div>';        
        $this->mpdf->StartProgressBarOutput();
        */
        
        $this->mpdf->defaultheaderfontsize = 6;	/* in pts */
        $this->mpdf->defaultheaderfontstyle = BI;	/* blank, B, I, or BI */
        $this->mpdf->defaultheaderline = 1; 	/* 1 to include line below header/above footer */

        $this->mpdf->defaultfooterfontsize = 6;	/* in pts */
        $this->mpdf->defaultfooterfontstyle = BI;	/* blank, B, I, or BI */
        $this->mpdf->defaultfooterline = 1; 
        $this->mpdf->_setPageSize('A4',$orientasi);
        
        $jam = date("H:i:s");
        //$this->mpdf->SetFooter('Printed on @ {DATE j-m-Y H:i:s} |Simakda| Page {PAGENO} of {nb}');
        $this->mpdf->SetFooter('Printed on @hrms_artdeco {DATE j-m-Y} |Halaman {PAGENO} / {nb}| ');
        
        $this->mpdf->AddPage($orientasi);
        $this->mpdf->allow_charset_conversion=true;
        $this->mpdf->charset_in='UTF-8';



        if (!empty($judul)) $this->mpdf->writeHTML($judul);
        $this->mpdf->writeHTML($isi);
         
        $this->mpdf->Output();
    }

   function rekap_excel(){
        error_reporting(E_ALL ^ E_DEPRECATED);

        $select_cabang = $this->input->post('select_wilayah');
        
        if (!empty($select_cabang)) {
        $select_cabang  = $select_cabang;
        
        }else{
         $select_cabang = '5';
        }
        
        $range1 = $this->input->post('range1');
        $range2 = $this->input->post('range2');


        if (!empty($range1)) {       
        $range1=hgenerator::switch_tanggal($range1);;
        }else{
          $range1='1970-01-01';  
        }
        
        if (!empty($range2)) {       
        $range2=hgenerator::switch_tanggal($range2);
        }else{
          $range2=date("Y-m-d");  
        }
              //print_debug($range2);
                

        $pengguna = $this->db->query("select nama_pengguna from hr_pengguna where kd_pengguna='$select_cabang'");
       $nm_pengguna=$pengguna->row()->nama_pengguna;  

		$cRet ="<table style=\"border-collapse:collapse;\" width=\"90%\" align=\"center\" border=\"0\" cellspacing=\"1\" cellpadding=\"1\">
 
				<tr>
					<td colspan=\"7\" align=\"center\" style=\"font-family:Times New Roman;font-size:14px;\"><B>REKAP PEGAWAI</B></td>
				</tr>
				<tr>
					<td colspan=\"7\" align=\"center\" style=\"font-family:Times New Roman;font-size:14px;\"><B>$nm_pengguna</B></td>
				</tr>
                <tr>
					<td colspan=\"7\" align=\"center\" align=\"center\" style=\"font-family:Times New Roman;font-size:14px;\"></td>
				</tr>
				</table><br>";
		
		$cRet .="<table style=\"border-collapse:collapse;\" width=\"90%\" align=\"center\" border=\"1\" cellspacing=\"1\" cellpadding=\"1\">
                <tr bgcolor=\"#9F9F9F\">
                <td width=\"5%\" align=\"center\" style=\"font-family:Times New Roman;font-size:14px;\"><b>NO</b></td>
                <td  width=\"30%\" align=\"center\" style=\"font-family:Times New Roman;font-size:14px;\"><b>CABANG</b></td>";
                                
                   $hasil = $this->db->query("select * from hr_ref_jabatan 
                                            where kd_pengguna='$select_cabang' ORDER BY kd_jabatan");
                    foreach ($hasil->result() as $row)
                    {
                      $kd_jabatan=$row->kd_jabatan; 
                      $nama_jabatan=$row->nama_jabatan;  
                    $cRet .="<td align=\"center\"   width =\"20%\" style=\"font-family:Times New Roman;font-size:14px\"><b>$row->nama_jabatan</b></td>";          
                    

                    }

           $cRet .="          
                        <td align=\"center\"   width =\"20%\" style=\"font-family:Times New Roman;font-size:14px\"><b>TOTAL</b></td>
        
          "; 
                     $cRet .="</tr>";
                    
       $sql_penempatan = "SELECT c.kd_kanwil,d.nama_kanwil from hr_ref_cabang a LEFT JOIN hr_cabang c 
                            on a.kd_cabang_induk = c.kd_cabang_bjb
                            LEFT JOIN hr_kanwil d on d.kd_kanwil = c.kd_kanwil
                            LEFT JOIN hr_pegawai e on e.kd_cabang=a.kd_cabang
                            where a.kd_pengguna='$select_cabang' and e.status_aktif='t' and e.jenis_peg='02'
                            group by c.kd_kanwil,d.nama_kanwil
                            ORDER BY c.kd_kanwil";       

        $query2 = $this->db->query($sql_penempatan);  
        $no= 1;
        foreach($query2->result_array() as $resulte2)
        {   
            
			$kd_kanwil=$resulte2['kd_kanwil'];
			$nama_kanwil =$resulte2['nama_kanwil'];


            
         
        // $totalkanwil=$totalkanwil+$totkanwil;

			$cRet .="
                      <tr bgcolor=\"#BDB76B\">
						<td height=\"20\" ALIGN=\"center\" VALIGN=\"TOP\"  style=\"font-size:12px;\"><b>$no</b></td>
						<td height=\"20\" ALIGN=\"left\" VALIGN=\"TOP\"  style=\"font-size:12px;\"><b>$nama_kanwil</b></td>
                       
                    ";

        $hasil = $this->db->query("select * from hr_ref_jabatan 
                                            where kd_pengguna='$select_cabang' ORDER BY kd_jabatan");
        $totalkanwil=0;
        foreach ($hasil->result() as $row)
            {
            $kd_jabatan=$row->kd_jabatan; 
            $nama_jabatan=$row->nama_jabatan;  
 
             


         $csql = "SELECT count(*) as totkanwil from hr_ref_cabang a LEFT JOIN hr_cabang c on a.kd_cabang_induk = c.kd_cabang_bjb
                    LEFT JOIN hr_kanwil d on d.kd_kanwil = c.kd_kanwil
                    LEFT JOIN hr_pegawai e on e.kd_cabang=a.kd_cabang
                    where a.kd_pengguna='$select_cabang' and c.kd_kanwil='$kd_kanwil' and e.kd_jabatan='$kd_jabatan' and e.status_aktif='t' and e.tgl_masuk >='$range1' and e.tgl_masuk <='$range2' and e.jenis_peg='02'"; 
         $queryx = $this->db->query($csql);  
            
            foreach($queryx->result_array() as $resulte)
            {
               $totkanwil=$resulte['totkanwil']; 
                             

			$cRet .="
                        <td height=\"20\" ALIGN=\"center\" VALIGN=\"TOP\"  style=\"font-size:12px;\"><b>$totkanwil</b></td>
                        
                        
                    ";
            
            }
            $totalkanwil=$totalkanwil+$totkanwil;
            
            }
//print_Debug($totalkanwil);
 
           $cRet .="          
                        <td height=\"20\" ALIGN=\"center\" VALIGN=\"TOP\"  style=\"font-size:12px;\"><b>$totalkanwil</b></td>
        
          "; 

			$cRet .="</tr>";
        
            
      $sqlv = "SELECT a.kd_cabang,a.nama_cabang,a.kd_pengguna,d.nama_kanwil,c.kd_kanwil from hr_ref_cabang a LEFT JOIN hr_pengguna b
                on a.kd_pengguna = b.kd_pengguna LEFT JOIN hr_cabang c on a.kd_cabang_induk = c.kd_cabang_bjb
                LEFT JOIN hr_kanwil d on d.kd_kanwil = c.kd_kanwil
                where a.kd_pengguna='$select_cabang' and c.kd_kanwil='$kd_kanwil'";       
        $queryv = $this->db->query($sqlv);  

            foreach($queryv->result_array() as $resulte)
            {  
               $kd_cabang=$resulte['kd_cabang'];
               $nama_cabang=$resulte['nama_cabang'];

			$cRet .="
                       <tr>
						<td height=\"20\" ALIGN=\"left\" VALIGN=\"TOP\"  style=\"font-size:12px;\"></td>
						<td height=\"20\" ALIGN=\"left\" VALIGN=\"TOP\"  style=\"font-size:12px;\">$nama_cabang</td>
                    ";


        $hasil = $this->db->query("select * from hr_ref_jabatan 
                                            where kd_pengguna='$select_cabang' ORDER BY kd_jabatan");
        $totalcabang=0;
        foreach ($hasil->result() as $row)
            {
            $kd_jabatan=$row->kd_jabatan; 
            $nama_jabatan=$row->nama_jabatan;  
 
             


         $csql = "SELECT count(*) as totcabang from hr_ref_cabang a LEFT JOIN hr_cabang c on a.kd_cabang_induk = c.kd_cabang_bjb
                    LEFT JOIN hr_kanwil d on d.kd_kanwil = c.kd_kanwil
                    LEFT JOIN hr_pegawai e on e.kd_cabang=a.kd_cabang
                    where a.kd_cabang='$kd_cabang' and e.kd_jabatan='$kd_jabatan' and e.status_aktif='t' and e.tgl_masuk >='$range1' and e.tgl_masuk <='$range2' and e.jenis_peg='02'"; 
         $queryx = $this->db->query($csql);  
            foreach($queryx->result_array() as $resulte)
            {
               $totcabang=$resulte['totcabang']; 

			$cRet .="
                        <td height=\"20\" ALIGN=\"center\" VALIGN=\"TOP\"  style=\"font-size:12px;\">$totcabang</td>
                    ";

            }

      $totalcabang=$totalcabang+$totcabang;

            }
     
    
           $cRet .="          
                        <td height=\"20\" ALIGN=\"center\" VALIGN=\"TOP\"  style=\"font-size:12px;\"><b>$totalcabang</b></td>
        
          "; 

			$cRet .="</tr>";     


            }

       
            $no++;

        }
        
 			$cRet .="
                       <tr bgcolor=\"#9F9F9F\">
						<td height=\"20\" ALIGN=\"left\" VALIGN=\"TOP\"  style=\"font-size:14px;\"></td>
						<td height=\"20\" ALIGN=\"left\" VALIGN=\"TOP\"  style=\"font-size:14px;\"><b>GRAND TOTAL</b></td>
                        
                    ";       

        $hasil = $this->db->query("select * from hr_ref_jabatan 
                                            where kd_pengguna='$select_cabang' ORDER BY kd_jabatan");
        $totaljabatan=0;
        foreach ($hasil->result() as $row)
            {
            $kd_jabatan=$row->kd_jabatan; 
            $nama_jabatan=$row->nama_jabatan;  
 
             


         $csql = "SELECT count(*) as totjabatan from hr_ref_cabang a LEFT JOIN hr_cabang c on a.kd_cabang_induk = c.kd_cabang_bjb
                    LEFT JOIN hr_kanwil d on d.kd_kanwil = c.kd_kanwil
                    LEFT JOIN hr_pegawai e on e.kd_cabang=a.kd_cabang
                    where a.kd_pengguna='$select_cabang' and e.kd_jabatan='$kd_jabatan' and e.status_aktif='t' and e.tgl_masuk >='$range1' and e.tgl_masuk <='$range2' and e.jenis_peg='02'"; 
         $queryx = $this->db->query($csql);  
            
            foreach($queryx->result_array() as $resulte)
            {
               $totjabatan=$resulte['totjabatan']; 
                             

			$cRet .="
                        <td height=\"20\" ALIGN=\"center\" VALIGN=\"TOP\"  style=\"font-size:12px;\"><b>$totjabatan</b></td>
                        
                        
                    ";
            
            }
            $totaljabatan=$totaljabatan+$totjabatan;
            
            }
//print_Debug($totalkanwil);
 
           $cRet .="          
                        <td height=\"20\" ALIGN=\"center\" VALIGN=\"TOP\"  style=\"font-size:12px;\"><b>$totaljabatan</b></td>
        
          "; 

			$cRet .="</tr>";

        
        $cRet .="</table><br>";

		

        $kode_laporan ='tagihan_gaji';
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);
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
        
       	$cRet .= "<table width='100%' cellspacing='0' cellpadding='0' border='0' style='font-size:12'>				 
					<tr>
						<td align='center' width='30%'></td>
						<td align='left' width='30%'></td>
						<td align='center' width='30%'>Bandung, $tanggal</td>
					</tr>
					<tr>
						<td align='center' width='30%'></td>
						<td align='left' width='30%'></td>
						<td align='center' width='30%'><b>PT. ARTDECO SEJAHTERA ABADI</b></td>
					</tr>
					<tr>
	                   <td align='center' width='30%'></td>
						<td align='left' width='30%'></td>
						<td align='center' width='30%'><b>$ttd_title</b></td>
					</tr>
					<tr>
						<td align='center' width='30%'>&nbsp;</td>
						<td align='left' width='30%'></td>
						<td align='center' width='30%'></td>
					</tr>
					<tr>
						<td align='center' width='30%'>&nbsp;</td>
						<td align='left' width='30%'></td>
						<td align='center' width='30%'></td>
					</tr>
					<tr>
						<td align='center' width='30%'>&nbsp;</td>
						<td align='left' width='30%'></td>
						<td align='center' width='30%'></td>
					</tr>
					<tr>
						<td align='center' width='30%'>&nbsp;</td>
						<td align='left' width='30%'></td>
						<td align='center' width='30%'></td>
					</tr>
					<tr>
						<td align='center' width='30%'></td>
						<td align='left' width='30%'></td>
						<td align='center' width='30%'><u><b>$nama</b></u></td>
					
					</tr>";
		
        
		$cRet .="</table>";


         $data['page'] = $this->class_name . '/hrm'; 	         
         $data['prev']= $cRet; 
        // echo $cRet;    
         header("Cache-Control: no-cache, no-store, must-revalidate");
         header("Content-Type: application/vnd.ms-excel");
         header("Content-Disposition: attachment; filename=rekap_pegawai.xls");
         $this->load->view('gaji/hrm', $data);
//
        
    
}



   function rekap_pdf(){
        error_reporting(E_ALL ^ E_DEPRECATED);


        $select_cabang = $this->input->post('select_cabang');
        $select_cabang_pengguna = $this->input->post('select_cabang_pengguna');
        $select_cabang_penempatan = $this->input->post('select_cabang_penempatan');
        $select_jabatan = $this->input->post('select_jabatan');
        
        if (!empty($select_cabang)) {
        $select_cabang  = $select_cabang;
        
        }else{
         $select_cabang = '6';
        }
        

        $berat_badan_awal = $this->input->post('berat_badan_awal');
        $berat_badan_akhir = $this->input->post('berat_badan_akhir');

        $tinggi_badan_awal = $this->input->post('tinggi_badan_awal');
        $tinggi_badan_akhir = $this->input->post('tinggi_badan_akhir');

              //print_debug($range2);
                

        $pengguna = $this->db->query("select nama_pengguna from hr_pengguna where kd_pengguna='$select_cabang'");
       $nm_pengguna=$pengguna->row()->nama_pengguna;  

		$cRet ="<table style=\"border-collapse:collapse;\" width=\"90%\" align=\"center\" border=\"0\" cellspacing=\"1\" cellpadding=\"1\">
 
				<tr>
					<td colspan=\"7\" align=\"center\" style=\"font-family:Times New Roman;font-size:14px;\"><B>DATA SATPAM</B></td>
				</tr>
				<tr>
					<td colspan=\"7\" align=\"center\" style=\"font-family:Times New Roman;font-size:14px;\"><B>$nm_pengguna</B></td>
				</tr>
                <tr>
					<td colspan=\"7\" align=\"center\" align=\"center\" style=\"font-family:Times New Roman;font-size:14px;\"></td>
				</tr>
				</table><br>";
		
		$cRet .="<table style=\"border-collapse:collapse;\" width=\"90%\" align=\"center\" border=\"1\" cellspacing=\"1\" cellpadding=\"1\">
                <tr bgcolor=\"#9F9F9F\">
                <td width=\"5%\" align=\"center\" style=\"font-family:Times New Roman;font-size:14px;\"><b>NO</b></td>
                <td  width=\"30%\" align=\"center\" style=\"font-family:Times New Roman;font-size:14px;\"><b>CABANG</b></td>";
                                
                   $hasil = $this->db->query("select * from hr_ref_jabatan 
                                            where kd_pengguna='$select_cabang' ORDER BY kd_jabatan");
                    foreach ($hasil->result() as $row)
                    {
                      $kd_jabatan=$row->kd_jabatan; 
                      $nama_jabatan=$row->nama_jabatan;  
                    $cRet .="<td align=\"center\"   width =\"20%\" style=\"font-family:Times New Roman;font-size:14px\"><b>$row->nama_jabatan</b></td>";          
                    

                    }

           $cRet .="          
                        <td align=\"center\"   width =\"20%\" style=\"font-family:Times New Roman;font-size:14px\"><b>TOTAL</b></td>
        
          "; 
                     $cRet .="</tr>";
                    
       $sql_penempatan = "SELECT c.kd_kanwil,d.nama_kanwil from hr_ref_cabang a LEFT JOIN hr_cabang c 
                            on a.kd_cabang_induk = c.kd_cabang_bjb
                            LEFT JOIN hr_kanwil d on d.kd_kanwil = c.kd_kanwil
                            LEFT JOIN hr_pegawai e on e.kd_cabang=a.kd_cabang
                            where a.kd_pengguna='$select_cabang' and e.status_aktif='t' and e.jenis_peg='02'
                            group by c.kd_kanwil,d.nama_kanwil
                            ORDER BY c.kd_kanwil";       

        $query2 = $this->db->query($sql_penempatan);  
        $no= 1;
        foreach($query2->result_array() as $resulte2)
        {   
            
			$kd_kanwil=$resulte2['kd_kanwil'];
			$nama_kanwil =$resulte2['nama_kanwil'];


            
         
        // $totalkanwil=$totalkanwil+$totkanwil;

			$cRet .="
                      <tr bgcolor=\"#BDB76B\">
						<td height=\"20\" ALIGN=\"center\" VALIGN=\"TOP\"  style=\"font-size:12px;\"><b>$no</b></td>
						<td height=\"20\" ALIGN=\"left\" VALIGN=\"TOP\"  style=\"font-size:12px;\"><b>$nama_kanwil</b></td>
                       
                    ";

        $hasil = $this->db->query("select * from hr_ref_jabatan 
                                            where kd_pengguna='$select_cabang' ORDER BY kd_jabatan");
        $totalkanwil=0;
        foreach ($hasil->result() as $row)
            {
            $kd_jabatan=$row->kd_jabatan; 
            $nama_jabatan=$row->nama_jabatan;  
 
             


         $csql = "SELECT count(*) as totkanwil from hr_ref_cabang a LEFT JOIN hr_cabang c on a.kd_cabang_induk = c.kd_cabang_bjb
                    LEFT JOIN hr_kanwil d on d.kd_kanwil = c.kd_kanwil
                    LEFT JOIN hr_pegawai e on e.kd_cabang=a.kd_cabang
                    where a.kd_pengguna='$select_cabang' and c.kd_kanwil='$kd_kanwil' and e.kd_jabatan='$kd_jabatan' and e.status_aktif='t' and e.tgl_masuk >='$range1' and e.tgl_masuk <='$range2' and e.jenis_peg='02'"; 
         $queryx = $this->db->query($csql);  
            
            foreach($queryx->result_array() as $resulte)
            {
               $totkanwil=$resulte['totkanwil']; 
                             

			$cRet .="
                        <td height=\"20\" ALIGN=\"center\" VALIGN=\"TOP\"  style=\"font-size:12px;\"><b>$totkanwil</b></td>
                        
                        
                    ";
            
            }
            $totalkanwil=$totalkanwil+$totkanwil;
            
            }
//print_Debug($totalkanwil);
 
           $cRet .="          
                        <td height=\"20\" ALIGN=\"center\" VALIGN=\"TOP\"  style=\"font-size:12px;\"><b>$totalkanwil</b></td>
        
          "; 

			$cRet .="</tr>";
        
            
      $sqlv = "SELECT a.kd_cabang,a.nama_cabang,a.kd_pengguna,d.nama_kanwil,c.kd_kanwil from hr_ref_cabang a LEFT JOIN hr_pengguna b
                on a.kd_pengguna = b.kd_pengguna LEFT JOIN hr_cabang c on a.kd_cabang_induk = c.kd_cabang_bjb
                LEFT JOIN hr_kanwil d on d.kd_kanwil = c.kd_kanwil
                where a.kd_pengguna='$select_cabang' and c.kd_kanwil='$kd_kanwil'";       
        $queryv = $this->db->query($sqlv);  

            foreach($queryv->result_array() as $resulte)
            {  
               $kd_cabang=$resulte['kd_cabang'];
               $nama_cabang=$resulte['nama_cabang'];

			$cRet .="
                       <tr>
						<td height=\"20\" ALIGN=\"left\" VALIGN=\"TOP\"  style=\"font-size:12px;\"></td>
						<td height=\"20\" ALIGN=\"left\" VALIGN=\"TOP\"  style=\"font-size:12px;\">$nama_cabang</td>
                    ";


        $hasil = $this->db->query("select * from hr_ref_jabatan 
                                            where kd_pengguna='$select_cabang' ORDER BY kd_jabatan");
        $totalcabang=0;
        foreach ($hasil->result() as $row)
            {
            $kd_jabatan=$row->kd_jabatan; 
            $nama_jabatan=$row->nama_jabatan;  
 
             


         $csql = "SELECT count(*) as totcabang from hr_ref_cabang a LEFT JOIN hr_cabang c on a.kd_cabang_induk = c.kd_cabang_bjb
                    LEFT JOIN hr_kanwil d on d.kd_kanwil = c.kd_kanwil
                    LEFT JOIN hr_pegawai e on e.kd_cabang=a.kd_cabang
                    where a.kd_cabang='$kd_cabang' and e.kd_jabatan='$kd_jabatan' and e.status_aktif='t' and e.tgl_masuk >='$range1' and e.tgl_masuk <='$range2' and e.jenis_peg='02'"; 
         $queryx = $this->db->query($csql);  
            foreach($queryx->result_array() as $resulte)
            {
               $totcabang=$resulte['totcabang']; 

			$cRet .="
                        <td height=\"20\" ALIGN=\"center\" VALIGN=\"TOP\"  style=\"font-size:12px;\">$totcabang</td>
                    ";

            }

      $totalcabang=$totalcabang+$totcabang;

            }
     
    
           $cRet .="          
                        <td height=\"20\" ALIGN=\"center\" VALIGN=\"TOP\"  style=\"font-size:12px;\"><b>$totalcabang</b></td>
        
          "; 

			$cRet .="</tr>";     


            }

       
            $no++;

        }
        
 			$cRet .="
                       <tr bgcolor=\"#9F9F9F\">
						<td height=\"20\" ALIGN=\"left\" VALIGN=\"TOP\"  style=\"font-size:14px;\"></td>
						<td height=\"20\" ALIGN=\"left\" VALIGN=\"TOP\"  style=\"font-size:14px;\"><b>GRAND TOTAL</b></td>
                        
                    ";       

        $hasil = $this->db->query("select * from hr_ref_jabatan 
                                            where kd_pengguna='$select_cabang' ORDER BY kd_jabatan");
        $totaljabatan=0;
        foreach ($hasil->result() as $row)
            {
            $kd_jabatan=$row->kd_jabatan; 
            $nama_jabatan=$row->nama_jabatan;  
 
             


         $csql = "SELECT count(*) as totjabatan from hr_ref_cabang a LEFT JOIN hr_cabang c on a.kd_cabang_induk = c.kd_cabang_bjb
                    LEFT JOIN hr_kanwil d on d.kd_kanwil = c.kd_kanwil
                    LEFT JOIN hr_pegawai e on e.kd_cabang=a.kd_cabang
                    where a.kd_pengguna='$select_cabang' and e.kd_jabatan='$kd_jabatan' and e.status_aktif='t' and e.tgl_masuk >='$range1' and e.tgl_masuk <='$range2' and e.jenis_peg='02'"; 
         $queryx = $this->db->query($csql);  
            
            foreach($queryx->result_array() as $resulte)
            {
               $totjabatan=$resulte['totjabatan']; 
                             

			$cRet .="
                        <td height=\"20\" ALIGN=\"center\" VALIGN=\"TOP\"  style=\"font-size:12px;\"><b>$totjabatan</b></td>
                        
                        
                    ";
            
            }
            $totaljabatan=$totaljabatan+$totjabatan;
            
            }
//print_Debug($totalkanwil);
 
           $cRet .="          
                        <td height=\"20\" ALIGN=\"center\" VALIGN=\"TOP\"  style=\"font-size:12px;\"><b>$totaljabatan</b></td>
        
          "; 

			$cRet .="</tr>";

        
        $cRet .="</table><br>";

		

        $kode_laporan ='tagihan_gaji';
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);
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
        
       	$cRet .= "<table width='100%' cellspacing='0' cellpadding='0' border='0' style='font-size:12'>				 
					<tr>
						<td align='center' width='30%'></td>
						<td align='left' width='30%'></td>
						<td align='center' width='30%'>Bandung, $tanggal</td>
					</tr>
					<tr>
						<td align='center' width='30%'></td>
						<td align='left' width='30%'></td>
						<td align='center' width='30%'><b>PT. ARTDECO SEJAHTERA ABADI</b></td>
					</tr>
					<tr>
	                   <td align='center' width='30%'></td>
						<td align='left' width='30%'></td>
						<td align='center' width='30%'><b>$ttd_title</b></td>
					</tr>
					<tr>
						<td align='center' width='30%'>&nbsp;</td>
						<td align='left' width='30%'></td>
						<td align='center' width='30%'></td>
					</tr>
					<tr>
						<td align='center' width='30%'>&nbsp;</td>
						<td align='left' width='30%'></td>
						<td align='center' width='30%'></td>
					</tr>
					<tr>
						<td align='center' width='30%'>&nbsp;</td>
						<td align='left' width='30%'></td>
						<td align='center' width='30%'></td>
					</tr>
					<tr>
						<td align='center' width='30%'>&nbsp;</td>
						<td align='left' width='30%'></td>
						<td align='center' width='30%'></td>
					</tr>
					<tr>
						<td align='center' width='30%'></td>
						<td align='left' width='30%'></td>
						<td align='center' width='30%'><u><b>$nama</b></u></td>
					
					</tr>";
		
        
		$cRet .="</table>";

        $judul  = 'REKAP';
         $data['page'] = $this->class_name . '/hrm'; 	         
         $data['prev']= $cRet; 
           // echo $cRet ;
    
             $this->_mpdf('',$cRet,'5','5',5,'0');

//         header("Cache-Control: no-cache, no-store, must-revalidate");
//         header("Content-Type: application/vnd.ms-excel");
//         header("Content-Disposition: attachment; filename=rekap_penagihan.xls");
//         $this->load->view('gaji/hrm', $data);    
//
        
    
}




    public function load($page = 0) {
        $this->load->library("custom_table");


        $table = new stdClass();

        $kd_pengguna = $this->input->post('select_wilayah');
        $header[0] = array("NPP", 1, 1, "Nama", 1, 1, "Jabatan", 1, 1, "Area", 1, 1, "No KTA ", 1, 1, "No Ijazah", 1, 1, "Berat Badan", 1, 1, "Tinggi Badan", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'left', 'no_kta' => 'center', 'no_ijazah_satpam' => 'center', 'berat_badan' => 'center', 'tinggi_badan' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->id = 'mytable';
        $table->kolom = 17;

        $table->model = 'spesifikasi_satpam_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

	function createRange($startDate, $endDate) {
	
		$tmpDate = new DateTime($startDate);
		$tmpEndDate = new DateTime($endDate);

		$outArray = array("Nama Pegawai", 1, 2);
		do {
			$outArray[] = $tmpDate->format('d/m/Y');
			$outArray[] = 1;
			$outArray[] = 1;
		} while ($tmpDate->modify('+1 day') <= $tmpEndDate);

		return $outArray;
		
	}
	
	function createRange_($startDate, $endDate,$diff_date) {
	
		$tmpDate = new DateTime($startDate);
		$tmpEndDate = new DateTime($endDate);
        $contoh = $tmpEndDate->format('d_m_Y');
        $contoh = substr($contoh,0,2);
        $contoh = $contoh - 1 ;
        //print_debug($contoh);
		$outArray = 'nama varchar,';
		$count = 0;

		do {
			
			$outArray .= 'tgl_';
			$outArray .= $tmpDate->format('d_m_Y');
            	
			if ($count == $contoh){
				$outArray .= ' timestamp';
			}else{
				$outArray .= ' timestamp,';
			}
          //  $outArray .= 'timestamptgl_31_12_2015 timestamp';
			$count++;
            //print_debug($count);       
			
		} while ($tmpDate->modify('+1 day') <= $tmpEndDate);
        
		return $outArray;
		
	}
	
	function createRange_nameday($startDate, $endDate) {
	
		$tmpDate = new DateTime($startDate);
		$tmpEndDate = new DateTime($endDate);

		$outArray = array();
		do {
			$outArray[] = hgenerator::nama_hari($tmpDate->format('D'));
			$outArray[] = 1;
			$outArray[] = 1;
		} while ($tmpDate->modify('+1 day') <= $tmpEndDate);

		return $outArray;
		
	}




    

    public function format_import() {
        if ($this->access_right->otoritas('import', true)) {
            $this->load->helper('download');
            $data = file_get_contents(FCPATH . 'file/temp/format_import_absen.xls'); // Read the file's contents
            $name = 'format_import_absen.xls';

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

    public function delete($id) {
        if ($this->access_right->otoritas('delete', true)) {
            $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
            if ($this->absensi_model->delete($id)) {
                $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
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
                'nik'              => $value->nik,
                'nama'             => $value->nik . ' - ' . $value->nama,
                'kd_cabang'        => $value->kd_cabang,
                'nama_cabang'      => $value->nama_cabang,
                'kd_unit_kerja'    => $value->kd_unit_kerja,
                'nama_unit_kerja'  => $value->nama_unit_kerja,
                'kd_jabatan'       => $value->kd_jabatan,
                'nama_jabatan'     => $value->nama_jabatan,
                'kd_level'         => $value->kd_level,
                'keterangan_level' => $value->keterangan_level
            );
        }

        echo json_encode($data);
    }

    public function cek_tanggal($val, $param) {

        list($first, $second) = explode(',', $param);
        $label = array(
            'masuk'     => 'Waktu Masuk',
            'break_out' => 'Break Out',
            'break_in'  => 'Break In',
            'pulang'    => 'Waktu Pulang'
        );

        $waktu_first = hgenerator::switch_tanggal($this->input->post('tanggal_' . $first)) . ' ' . $this->input->post('jam_' . $first);
        $waktu_second = hgenerator::switch_tanggal($this->input->post('tanggal_' . $second)) . ' ' . $this->input->post('jam_' . $second);

        if (strtotime($waktu_first) <= strtotime($waktu_second)) {
            return true;
        } else {
            $this->form_validation->set_message('cek_tanggal', $label[$second] . ' tidak boleh kurang dari ' . $label[$first] . '.');
            return false;
        }
    }

    public function cek_tanggal2($str, $start) {
        $start = hgenerator::switch_tanggal($this->input->post($start));
        $end = hgenerator::switch_tanggal($str);

        if (strtotime($start) <= strtotime($end)) {
            return true;
        } else {
            $this->form_validation->set_message('cek_tanggal2', '%s tidak boleh kurang dari %s.');
            return false;
        }
    }

    public function cek_absensi() {
        $tglabsen = $this->input->post('tanggal_masuk');
        $nik = $this->input->post('nik');
        $kd_cabang = $this->input->post('kd_cabang');
        $nama = $this->input->post('nama');

        $condition = array();
        $condition['a.tgl_absensi'] = hgenerator::switch_tanggal($tglabsen);
        $condition['a.nik'] = $nik;
        $condition['a.kd_cabang'] = $kd_cabang;

        $checking = $this->absensi_model->get_data($condition);
        if ($checking->num_rows() == 0) {
            return true;
        } else {
            $this->form_validation->set_message('cek_absensi', 'Tanggal <b>' . $tglabsen . '</b>, ' . $nama . ' sudah melakukan absensi.');
            return false;
        }
    }

    public function pdf() {
        if ($this->access_right->otoritas('print', true)) {
            $this->load->library("custom_table");
            $this->load->helper('hpdf');

            $pdf = new hpdf('A4-L');

            $pdf->judul('DATA SATPAM');

            $table = new stdClass();
            $header[0] = array("No", 1, 1,"NPP", 1, 1, "Nama", 1, 1, "Jabatan", 1, 1, "Pengguna", 1, 1, "Cabang", 1, 1, "Penempatan", 1, 1, "Wilayah Hukum", 1, 1, "Kompetensi", 1, 1, "No KTA", 1, 1, "No Ijazah Satpam", 1, 1, "Berat Badan", 1, 1, "Tinggi Badan", 1, 1);
            $table->header = $header;
            $table->align = array('nik' => 'center', 'jabatan' => 'center', 'no_kta' => 'center', 'no_ijazah_satpam' => 'center', 'berat_badan' => 'center', 'tinggi_badan' => 'center');
            $table->style = "table";
            $table->numbering = false;
            $table->kolom = 11;

            $pdf->kode_laporan('pegawai');
            $table->model = $this->class_name . '_model->data_table_excel';
            $data = $this->custom_table->generate($table);

            $pdf->html($data['table']);
            $pdf->cetak('HRMS_DATA_SATPAM_' . date('Ymdhis'));
        }
    }

    public function excelK() {
        if ($this->access_right->otoritas('print', true)) {
            $this->load->helper('hexcel');
            
            $cell            = new stdClass();
            $cell->judul     = 'DATA SATPAM';
            $cell->kolom     = 8;
            $cell->header[0] = array(
                'NPP'         => 14.17,
                'Nama'        => 27.67,
                'Jabatan'     => 29.67,
                'Area'        => 29.67,
                'No KTA'  => 29.67,
                'No Ijazah Satpam'     => 16.33,
                'Berat Badan' => 10,
                'Tinggi Badan'       => 10
            );

            // Set Content Table
            //$cell->align   = array('nik' => 'center', 'tgl_absensi' => 'center', 'waktu_masuk' => 'center', 'break_out' => 'center', 'break_in' => 'center', 'waktu_pulang' => 'center', 'terlambat' => 'center', 'lebih' => 'center');
            $cell->align = array('nik' => 'center', 'jabatan' => 'center', 'no_kta' => 'center', 'no_ijazah_satpam' => 'center', 'berat_badan' => 'center', 'tinggi_badan' => 'center');
            $cell->data    = $this->class_name . '_model->data_table_report';
            $cell->message = 'Data tidak ditemukan';

            hexcel::generate_table($cell, 'HRMS_DATA_SATPAM_' . date('Ymdhis'), 'Excel2007');
        }
    }


    public function excel() {
        //print_debug('hallo');
        
            $this->load->helper('hexcel');

  

            $cell = new stdClass();
            $cell->kode_laporan = 'pegawai';
            //$cell->kode_laporan('pegawai');
            //$list_variable = array(
              //  'TANGGAL_CETAK' => hgenerator::switch_tanggal(date('Y-m-d'), 1)
            //);

            //$cell->list_variable = $list_variable;
            $cell->judul = 'DATA SATPAM';
            $cell->kolom = 13;

            $cell->header[0] = array(
                'No' => 7,
                'NPP' => 7,
                "Nama" => 13,
                "Jabatan" => 20,
                "Pengguna" => 20,
                "Cabang" => 20,
                "Penempatan" => 20,
                "Wilayah Hukum" => 20,
                "Kompetensi" => 20,
                "No KTA" => 20,
                "No Ijazah Satpam" => 20,
                "Berat Badan" => 20,
                "Tinggi Badan" => 15
            );


            $cell->align = array(
                'nik' => 'center'

            );
            //$cell->kode_laporan('pegawai');
            $cell->data = $this->spesifikasi_satpam_model->data_table_excel();
            $cell->message = 'Data tidak ditemukan';
            hexcel::generate_table($cell, 'HRM_DATA_SATPAM_' . date('Ymdhis'), 'Excel2007');
        
    }

    public function perhitungan_lembur() {
        echo 'Cara perhitungan lembur :<br>';
        $upah_lembur = 23000;
        $jumlah_lembur = 7;
        $referensi_lembur = array(
            array('min' => 1, 'max' => 8, 'pengali' => 2),
            array('min' => 9, 'max' => 9, 'pengali' => 3),
            array('min' => 10, 'max' => 11, 'pengali' => 4)
        );
        $this->calculator_lembur($jumlah_lembur, $referensi_lembur, $upah_lembur);

        $jumlah_lembur2 = 19;
        $referensi_lembur2 = array(
            array('min' => 1, 'max' => 1, 'pengali' => 1.5),
            array('min' => 2, 'max' => '', 'pengali' => 2)
        );
        $this->calculator_lembur($jumlah_lembur2, $referensi_lembur2, $upah_lembur);
    }


    public function excelp() {
        $this->load->library('excel');
		$this->excel->setActiveSheetIndex(0);
		$this->excel->getActiveSheet()->setTitle('Nominatif');
        $this->excel->getActiveSheet()->getSheetView()->setZoomScale(70);  


        $txtnik = $this->input->post('txtnik');
        $txtnik =  str_replace("'","''",$txtnik);
        $explode_nik = explode(' - ', $txtnik);
        $select_nama = $this->input->post('select_nama');
        $select_wilayah = $this->input->post('select_cabang');
        $select_cabang = $this->input->post('select_cabang');
        $select_cabang_pengguna = $this->input->post('select_cabang_pengguna');
        $select_cabang_penempatan = $this->input->post('select_cabang_penempatan');
        $select_jabatan = $this->input->post('select_jabatan');
        $select_bulan = $this->input->post('periode_bulan');
        $select_tahun = $this->input->post('periode_tahun');
        

     
        $condition = array();
        
        if (!empty($txtnik))
            $condition['LOWER(a.nik) LIKE ' . " '%" . strtolower($explode_nik[0]) . "%' "] = null;
        if (!empty($select_nama))
            $condition['LOWER(a.nama) LIKE ' . " '%" . strtolower($select_nama) . "%' "] = null;
        if (!empty($select_cabang))
            $condition['a.kd_wilayah'] = $select_cabang;
        if (!empty($select_cabang_pengguna))
            $condition['a.kd_cabang'] = $select_cabang_pengguna;
        if (!empty($select_cabang_penempatan))
            $condition['a.kd_cabang_penempatan'] = $select_cabang_penempatan;
        if (!empty($select_jabatan))
            $condition['a.kd_jabatan'] = $select_jabatan;
        if (!empty($select_bulan))
            $condition["to_char(b.add_tgl,'mm')"] = $select_bulan;
        if (!empty($select_tahun))
            $condition["to_char(b.add_tgl,'yyyy')"] = $select_tahun;  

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

        $this->excel->getActiveSheet()->mergeCells('A1:C1');
        $this->excel->getActiveSheet()->mergeCells('A2:C2'); 
        $this->excel->getActiveSheet()->mergeCells('A3:C3');
        $this->excel->getActiveSheet()->mergeCells('A4:C4');


        
        $this->excel->getActiveSheet()->getStyle('A1:C4')->applyFromArray($styleJudul);
        $this->excel->getActiveSheet()->getStyle('A6:C7')->applyFromArray($styleHeader);

        $this->excel->getActiveSheet()->getStyle('A1:C4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $this->excel->getActiveSheet()->getStyle('A6:C7')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A6:C7')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A6:C7')->getAlignment()->setWrapText(true);
        $this->excel->getActiveSheet()->getStyle('A6:C7')->getBorders()->getOutline()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
        $this->excel->getActiveSheet()->getStyle('A6:C7')->getBorders()->getInside()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(10);
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(25);
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(25);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(5);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(10);
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(25);
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(25);
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(25);        
 
                       
        $this->excel->getActiveSheet()->setCellValue('A1', 'REKAP PEMBAYARAN TENAGA BACK UP PER PENGGUNA' ); 
        $this->excel->getActiveSheet()->setCellValue('A2', 'PT. ARTDECO SEJAHTERA ABADI' ); 
       // $this->excel->getActiveSheet()->setCellValue('A3', 'PERIODE ' . $explode_tgl_satu .' s/d ' . $range2x );        
 
        $this->excel->getActiveSheet()->setCellValue('A6', 'NO');
        $this->excel->getActiveSheet()->setCellValue('B6', 'PENGGUNA ');
        $this->excel->getActiveSheet()->setCellValue('C6', 'BIAYA BACK UP');
        
        
        
        
         $this->db->select("kd_pengguna,nama_pengguna from hr_pengguna");
         //$this->db->where_condition($condition_pengguna);
        $this->db->order_by('kd_pengguna');
        $hasil =$this->db->get();
        //print_debug($condition);

        
        $row=8;
        $no=1;
        $totnilai=0;

        foreach ($hasil->result() as $item_utama)
        {       
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'C'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
       	   $this->excel->getActiveSheet()->getStyle('A'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
       	   $this->excel->getActiveSheet()->getStyle('B'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
       	   $this->excel->getActiveSheet()->getStyle('C'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'C'.$row)->getAlignment()->setWrapText(true);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'C'.$row)->applyFromArray($styleIsi); 
           $this->excel->getActiveSheet()->getStyle('C'.$row)->getNumberFormat()->setFormatCode('#,##0'); 
           $this->excel->getActiveSheet()->getStyle('D'.$row)->getNumberFormat()->setFormatCode('#,##0');
           $nama_pengguna = $item_utama->nama_pengguna;
           $kd_pengguna = $item_utama->kd_pengguna;
    



           $this->excel->getActiveSheet()->setCellValue('A'.$row, $no);
           $this->excel->getActiveSheet()->setCellValue('B'.$row, strtoupper($nama_pengguna));
 
 
            $condition['b.kd_pengguna_backup'] = $kd_pengguna;
            $this->db->select("sum(b.nominal) as nilai from hr_pot_absen b left join hr_pegawai a on a.nik=b.niks");
            $this->db->where_condition($condition);
          // print_debug($condition);
            
            //$this->db->order_by('kd_pengguna');
            $hasil =$this->db->get();
            //print_debug($hasil);
            foreach ($hasil->result() as $item)
            {       
                $nilai = $item->nilai;
                
                
                
            }
            $this->excel->getActiveSheet()->setCellValue('C'.$row, $nilai );  

 
                

     
                   
                    
                    
            
                $no++;
        	$row++;      
            
            $totnilai=$totnilai+$nilai;
            

            
             
        }     

        $row=$row;
        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'C'.$row)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'C'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
        $this->excel->getActiveSheet()->getStyle('B'.$row.':'.'C'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('C'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $this->excel->getActiveSheet()->getStyle('C'.$row)->getNumberFormat()->setFormatCode('#,##0');
        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'JUMLAH');
        $this->excel->getActiveSheet()->setCellValue('C'.$row, $totnilai);


        $row=$row+2;
        $totterima_terbilang = $this->terbilang(round($totnilai)); 
        $this->excel->getActiveSheet()->getStyle('B'.$row.':'.'C'.$row)->applyFromArray($styleterbilang);
        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'Terbilang :');
        $this->excel->getActiveSheet()->setCellValue('C'.$row, $totterima_terbilang);        
        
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
        $this->excel->getActiveSheet()->mergeCells('A'.$rowttd1.':'.'C'.$rowttd1);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd1.':'.'C'.$rowttd1)->applyFromArray($styleIsi);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd1.':'.'C'.$rowttd1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd2=$rowttd1+1;
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd2.':'.'C'.$rowttd2)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('A'.$rowttd2.':'.'C'.$rowttd2);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd2.':'.'C'.$rowttd2)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd3=$rowttd2+1;
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd3.':'.'C'.$rowttd3)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('A'.$rowttd3.':'.'C'.$rowttd3);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd3.':'.'C'.$rowttd3)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $rowttd4=$rowttd3+6;
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd4.':'.'C'.$rowttd4)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('A'.$rowttd4.':'.'C'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd4.':'.'C'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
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
        
        $filename='rekap_backup_pengguna.xls';
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'.$filename.'"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');  
        
    }

   function terbilang($number) {
   
        $hyphen      = ' ';
        $conjunction = ' ';
        $separator   = ' ';
        $negative    = 'minus ';
        $decimal     = ' koma ';
        $dictionary  = array(0 => 'nol',1 => 'satu',2 => 'dua',3 => 'tiga',4 => 'empat',5 => 'lima',6 => 'enam',7 => 'tujuh',
            8 => 'delapan',9 => 'sembilan',10 => 'sepuluh',11  => 'sebelas',12 => 'dua belas',13 => 'tiga belas',14 => 'empat belas',
            15 => 'lima belas',16 => 'enam belas',17 => 'tujuh belas',18 => 'delapan belas',19 => 'sembilan belas',20 => 'dua puluh',
            30 => 'tiga puluh',40 => 'empat puluh',50 => 'lima puluh',60 => 'enam puluh',70 => 'tujuh puluh',80 => 'delapan puluh',
            90 => 'sembilan puluh',100 => 'ratus',1000 => 'ribu',1000000 => 'juta',1000000000 => 'milyar',1000000000000 => 'triliun',
        );
       
        if (!is_numeric($number)) {
            return false;
        }
       
       // if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
//            // overflow
//            trigger_error(
//                'terbilang only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
//                E_USER_WARNING
//            );
//            return false;
//        }
    
        if ($number < 0) {
            return $negative . $this->terbilang(abs($number));
        }
       
        $string = $fraction = null;
       
        if (strpos($number, '.') !== false) {
            list($number, $fraction) = explode('.', $number);
        }
       
        switch (true) {
            case $number < 21:
                $string = $dictionary[$number];
                break;
            case $number < 100:
                $tens   = ((int) ($number / 10)) * 10;
                $units  = $number % 10;
                $string = $dictionary[$tens];
                if ($units) {
                    $string .= $hyphen . $dictionary[$units];
                }
                break;
            case $number < 1000:
                $hundreds  = $number / 100;
                $remainder = $number % 100;
                $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
                if ($remainder) {
                    $string .= $conjunction . $this->terbilang($remainder);
                }
                break;
            default:
                $baseUnit = pow(1000, floor(log($number, 1000)));
                $numBaseUnits = (int) ($number / $baseUnit);
                $remainder = $number % $baseUnit;
                $string = $this->terbilang($numBaseUnits) . ' ' . $dictionary[$baseUnit];
                if ($remainder) {
                    $string .= $remainder < 100 ? $conjunction : $separator;
                    $string .= $this->terbilang($remainder);
                }
                break;
        }
       
        if (null !== $fraction && is_numeric($fraction)) {
            $string .= $decimal;
            $words = array();
            foreach (str_split((string) $fraction) as $number) {
                $words[] = $dictionary[$number];
            }
            $string .= implode(' ', $words);
        }
       
        return $string;
    }

    public function excel_rekap() {
        $this->load->library('excel');
		$this->excel->setActiveSheetIndex(0);
		$this->excel->getActiveSheet()->setTitle('Rekap Nominatif');
        $this->excel->getActiveSheet()->getSheetView()->setZoomScale(70);  


        $select_nama = $this->input->post('select_nama');
        $select_wilayah = $this->input->post('select_cabang');
        $select_cabang_pengguna = $this->input->post('select_cabang_pengguna');
        $select_cabang_penempatan = $this->input->post('select_cabang_penempatan');
        $select_jabatan = $this->input->post('select_jabatan');
        $select_komponen = $this->input->post('select_komponen');
        $select_bulan = $this->input->post('periode_bulan');
        $select_tahun = $this->input->post('periode_tahun');
        

        $this->form_validation->set_rules('periode_tahun', 'Tahun', 'required');

        if (!empty($txtnik))
            $condition['LOWER(a.nik) LIKE ' . " '%" . strtolower($explode_nik[0]) . "%' "] = null;
        if (!empty($select_nama))
            $condition['LOWER(a.nama) LIKE ' . " '%" . strtolower($select_nama) . "%' "] = null;
        if (!empty($select_cabang))
            $condition['b.kd_cabang'] = $select_cabang;
        if (!empty($select_cabang_penempatan))
            $condition['b.kd_cabang_penempatan'] = $select_cabang_penempatan;
        if (!empty($select_jabatan))
            $condition['b.kd_jabatan'] = $select_jabatan;
        if (!empty($select_bulan))
            $condition['b.periode_bulan'] = $select_bulan;

        if (!empty($select_tahun))
            $condition['b.periode_tahun'] = $select_tahun;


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
            'name'  => 'Arial'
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
 


        
        $hasil = $this->db->query("select count(*) as jml from hr_komponen_tagihan_os where nominatif='t'");
        $kolom=$hasil->row()->jml;
        $kolom_nominatif=$kolom+2;
 
 
       if($kolom_nominatif==3){
            $cell = 'C';
        }else if($kolom_nominatif==4){
            $cell='D';
        }else if($kolom_nominatif==5){
            $cell='E';
        }else if($kolom_nominatif==6){
            $cell='F';
        }else if($kolom_nominatif==7){
            $cell='G';
        }else if($kolom_nominatif==8){
            $cell='H';
        }       


        $this->excel->getActiveSheet()->mergeCells('A1:'.$cell.'1');
        $this->excel->getActiveSheet()->mergeCells('A2:'.$cell.'2');
        $this->excel->getActiveSheet()->mergeCells('A3:'.$cell.'3');
 
        $this->excel->getActiveSheet()->getStyle('A1:A3')->applyFromArray($styleArray);
        $this->excel->getActiveSheet()->getStyle('A1:A4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);


        
        $this->excel->getActiveSheet()->getStyle('A5:'.$cell.'5')->applyFromArray($styleHeader);
        $this->excel->getActiveSheet()->getStyle('A5:'.$cell.'5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
 		$this->excel->getActiveSheet()->getStyle('A5:'.$cell.'5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A5:'.$cell.'5')->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
        $this->excel->getActiveSheet()->getStyle('A5:'.$cell.'5')->getAlignment()->setWrapText(true);
 

        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(18);
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(15);

                                         
 if ($this->form_validation->run()) {
 

 
        $this->excel->getActiveSheet()->setCellValue('A1', 'REKAP NOMINATIF ');        
        $this->excel->getActiveSheet()->setCellValue('A2', 'PT. ARTDECO SEJAHTERA ABADI');
        if(!empty($select_bulan)){
        $this->excel->getActiveSheet()->setCellValue('A3',  'Periode '.hgenerator::bulancaps_options(trim($select_bulan)) .' '. $select_tahun );        
        }else{
        $this->excel->getActiveSheet()->setCellValue('A3',  'Tahun '. $select_tahun );        
    
        }
        

        $this->excel->getActiveSheet()->setCellValue('A5', 'NO');
        $this->excel->getActiveSheet()->setCellValue('B5', 'NAMA');
        
        $cell ='C';
        $hasil = $this->db->query("select * from hr_komponen_tagihan_os where nominatif='t';");
        $kolom=1;
        
        foreach ($hasil->result() as $values)
        {       
            $kd_komponen=$values->kd_komponen;
            if($kolom=='2'){
                $cell='D';
            }elseif($kolom=='3'){
                $cell='E';
            }elseif($kolom=='4'){
                $cell='F';
            }elseif($kolom=='5'){
                $cell='G';
            }
            //print_debug($kolom);
            $this->excel->getActiveSheet()->setCellValue($cell.'5', $values->nama_komponen);
            
        
        
         $this->db->select("kd_pengguna,nama_pengguna from hr_pengguna");
        //$this->db->where_condition($condition);
        $this->db->order_by('kd_pengguna');
        $hasil =$this->db->get();
        $no=1;
        $row=6;

        $tot=0;  
        
        foreach ($hasil->result() as $item)
        { 
           $kd_pengguna = $item->kd_pengguna;
           
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.$cell.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
       	   $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'B'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
           $this->excel->getActiveSheet()->getStyle('F'.$row.':'.$cell.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.$cell.$row)->getAlignment()->setWrapText(true);
           $this->excel->getActiveSheet()->getStyle('C'.$row.':'.$cell.$row)->getNumberFormat()->setFormatCode('#,##0');
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.$cell.$row)->applyFromArray($styleIsi);


           $this->excel->getActiveSheet()->setCellValue('A'.$row, $no);
           $this->excel->getActiveSheet()->setCellValue('B'.$row, $item->nama_pengguna);

//        $hasil = $this->db->query("select sum(b.sub_total) as nilai from hr_tagihan_pegawai a left join hr_tagihan_pegawai_detail b
//        on a.nik=b.nik and a.periode_bulan=b.periode_bulan and a.periode_tahun=b.periode_tahun where b.kd_komponen='$kd_komponen' and a.kd_cabang='$kd_pengguna' and a.periode_bulan='$select_bulan' and a.periode_tahun='$select_tahun'");
//

        $condition['b.kd_komponen'] = $kd_komponen;  
        $condition['a.kd_cabang'] = $kd_pengguna;
          
         $this->db->select("sum(b.sub_total) as nilai from hr_tagihan_pegawai a left join hr_tagihan_pegawai_detail b
        on a.nik=b.nik and a.periode_bulan=b.periode_bulan and a.periode_tahun=b.periode_tahun");
        $this->db->where_condition($condition);
        //$this->db->order_by('kd_pengguna');
        $hasil =$this->db->get();
        
        foreach ($hasil->result() as $item)
        {       
            $this->excel->getActiveSheet()->setCellValue($cell.$row, $item->nilai);
        }


                 


               $no++;
        	$row++;
        $tot=$tot+$item->nilai;
                            
        }
        
    
        $row=$row;
        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.$cell.$row)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.$cell.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
        $this->excel->getActiveSheet()->getStyle('B'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('E'.$row.':'.$cell.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $this->excel->getActiveSheet()->getStyle('C'.$row.':'.$cell.$row)->getNumberFormat()->setFormatCode('#,##0');
        //$this->excel->getActiveSheet()->mergeCells('B'.$row.':'.$cell.$row);
        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'JUMLAH');


        foreach ($hasil->result() as $item)
        {       
            $this->excel->getActiveSheet()->setCellValue($cell.$row, $tot);
        }

        $kolom++;
        }
        
        $tanggal_dibayar=date("Y-m-d");

        $kode_laporan ='gaji';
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
        $this->excel->getActiveSheet()->mergeCells('K'.$rowttd1.':'.'N'.$rowttd1);
        $this->excel->getActiveSheet()->getStyle('K'.$rowttd1.':'.'N'.$rowttd1)->applyFromArray($styleIsi);
        $this->excel->getActiveSheet()->getStyle('K'.$rowttd1.':'.'N'.$rowttd1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd2=$rowttd1+1;
        $this->excel->getActiveSheet()->getStyle('K'.$rowttd2.':'.'N'.$rowttd2)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('K'.$rowttd2.':'.'N'.$rowttd2);
        $this->excel->getActiveSheet()->getStyle('K'.$rowttd2.':'.'N'.$rowttd2)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd3=$rowttd2+1;
        $this->excel->getActiveSheet()->getStyle('K'.$rowttd3.':'.'N'.$rowttd3)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('K'.$rowttd3.':'.'N'.$rowttd3);
        $this->excel->getActiveSheet()->getStyle('K'.$rowttd3.':'.'N'.$rowttd3)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $rowttd4=$rowttd3+6;
        $this->excel->getActiveSheet()->getStyle('K'.$rowttd4.':'.'N'.$rowttd4)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('K'.$rowttd4.':'.'N'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('K'.$rowttd4.':'.'N'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);


        $this->excel->getActiveSheet()->setCellValue('K'.$rowttd1, 'Bandung, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('K'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('K'.$rowttd3, $ttd_title);
        $this->excel->getActiveSheet()->setCellValue('K'.$rowttd4, $nama);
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
            
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd1, 'Bandung, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd3, $ttd_title);
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd4, $nama);    
        }elseif($posisi=='tengah'){
        $rowttd1=$row+2;
        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd1.':'.'E'.$rowttd1);
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd1.':'.'E'.$rowttd1)->applyFromArray($styleIsi);
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd1.':'.'E'.$rowttd1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd2=$rowttd1+1;
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd2.':'.'E'.$rowttd2)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd2.':'.'E'.$rowttd2);
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd2.':'.'E'.$rowttd2)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd3=$rowttd2+1;
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd3.':'.'E'.$rowttd3)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd3.':'.'E'.$rowttd3);
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd3.':'.'E'.$rowttd3)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $rowttd4=$rowttd3+6;
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd4.':'.'E'.$rowttd4)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('B'.$rowttd4.':'.'E'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('B'.$rowttd4.':'.'E'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $tanggal= hgenerator::switch_tanggal(date('Y-m-d'), 1);

        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd1, 'Bandung, '. $tanggal);
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd2, 'PT. ARTDECO SEJAHTERA ABADI');
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd3, $ttd_title);
        $this->excel->getActiveSheet()->setCellValue('B'.$rowttd4, $nama);    
        }        
        
        $filename='Rekap Nominatif.xls';
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'.$filename.'"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');  
        }else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }
    }

}

?>
