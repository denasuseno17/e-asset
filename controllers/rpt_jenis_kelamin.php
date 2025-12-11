<?php 

class rpt_jenis_kelamin extends CI_Controller {
    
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


        $data['is_sdm']         = $this->is_sdm;
        
        $data['data_source']    = base_url($this->class_name . '/load');
        $data['pegawai_source'] = base_url('pegawai/search_pegawai');
        
        $data['title']          = '<i class="icon-time"></i> Rekap Pegawai Berdasarkan Jenis Kelamin ';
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
                
                anchor(null, '<img src="' . $base_url_images . '/doc_excel.png" />', array('id' => 'button-print-excel', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak Excel', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/excel'))
                
            );

            $data['dropdown_print_options'] = array(
                '' => array('title' => '--Pilih Cetak Laporan--', 'icon' => ''),
                
                $base_url . '/excel' => array('title' => 'Cetak Excel', 'icon' => $base_url_images . '/doc_excel.png')
            );
        }



        //$data['ketabsen_options']    = $this->referensi_ketabsen_model->options('--Semua Keterangan--');
        $data['cabang_source'] = base_url('pegawai/get_cabang');
        $data['penempatan_source'] = base_url('pegawai/get_penempatan');
        $data['jabatan_source'] = base_url('pegawai/get_jabatan');
        $data['lokasikerja_options'] = $this->pengguna_model->options_pengguna('--Semua--');
        $data['lokasicabang_options'] = $this->lokasi_kerja_model->options_kelas('--Pilih Cabang--');
        $data['kcp_options'] = $this->lokasi_kerja_model->options_kcp('--Semua--');
        $data['jabatan_options'] = $this->jabatan_model->options('--Semua--');
        $data['refkomponen_options'] = $this->komponen_tagihan_os_model->options_nominatif('--Semua--');

        $this->access_right->activity_logs('view', 'Laporan Pegawai Berdasarkan Jenis Kelamin ');
        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Pengguna", 1, 1, "Laki-laki", 1, 1,"Perempuan", 1, 1,"Total", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'left', 'nama_pengguna' => 'left', 'men' => 'right', 'women' => 'right', 'total' => 'right');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->id = 'mytable';
        $table->kolom = 17;

        $table->model = 'rpt_jenis_kelamin_model->data_table';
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

            $pdf->judul('PEGAWAI BERDASARKAN JENIS KELAMIN');

            $table = new stdClass();
            $header[0] = array("PENGGUNA", 1, 2, "JENIS KELAMIN", 2, 1, "TOTAL", 1, 2);
            $header[1] = array("LAKI-LAKI", 1, 1, "PEREMPUAN", 1, 1);
            $table->header = $header;
            $table->align = array('nama_pengguna' => 'left', 'men' => 'center', 'women' => 'center', 'total' => 'center');
            $table->style = "table";
            $table->numbering = false;
            $table->kolom = 4;

            $table->model = $this->class_name . '_model->data_table';
            $data = $this->custom_table->generate($table);
            $pdf->kode_laporan('tagihan');

            $pdf->html($data['table']);
            $pdf->cetak('HRMS_DATA_PEGAWAI_JENIS_KELAMIN_' . date('Ymdhis'));
        }
    }

    public function excel_lawas() {
        if ($this->access_right->otoritas('print', true)) {
            $this->load->helper('hexcel');

            $cell            = new stdClass();
            $cell->judul     = 'NOMINATIF';
            $cell->kolom     = 14;
            $cell->header[0] = array(
                'NPP'         => 14.17,
                'Nama'        => 27.67,
                'Jabatan'     => 29.67,
                'Area'        => 29.67,
                'Unit Kerja'  => 29.67,
                'Tanggal'     => 16.33,
                'Jenis Shift' => 16.33,
                'Masuk'       => 10,
                'Break Out'   => 10,
                'Break In'    => 10,
                'Pulang'      => 10,
                'Telat'       => 10,
                'Lebih'       => 10,
                'Keterangan'  => 18.83
            );

            // Set Content Table
            $cell->align   = array('nik' => 'center', 'tgl_absensi' => 'center', 'waktu_masuk' => 'center', 'break_out' => 'center', 'break_in' => 'center', 'waktu_pulang' => 'center', 'terlambat' => 'center', 'lebih' => 'center');
            $cell->data    = $this->nominatif_thr_model->data_table_report();
            $cell->message = 'Data tidak ditemukan';

            hexcel::generate_table($cell, 'HCIS_ABSENSI_JAM_KERJA_' . date('Ymdhis'), 'Excel2007');
        }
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


    public function excel() {
        $this->load->library('excel');
		$this->excel->setActiveSheetIndex(0);
		$this->excel->getActiveSheet()->setTitle('Pegawai');
        $this->excel->getActiveSheet()->getSheetView()->setZoomScale(70);  



     
        $condition = array();
        $condition_pengguna = array();
        $condition_men = array();
        $condition_women = array();
        $select_cabang = $this->input->post('select_wilayah');
        
        if (!empty($select_cabang)) 
        $select_cabang  = $select_cabang;
        
      
        
//        $range1 = $this->input->post('range1');
//        $range2 = $this->input->post('range2');
//
//
//        if (!empty($range1)) {       
//        $range1=hgenerator::switch_tanggal($range1);;
//        }else{
//          $range1='1970-01-01';  
//        }
//        
//        if (!empty($range2)) {       
//        $range2=hgenerator::switch_tanggal($range2);
//        }else{
//          $range2=date("Y-m-d");  
//        }
              //print_debug($range2);
                
        $periode_bulan = $this->input->post('periode_bulan');
        $periode_tahun = $this->input->post('periode_tahun');
 

            $condition_pengguna["is_active"] = 't';
            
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

        $this->excel->getActiveSheet()->mergeCells('A1:E1');
        $this->excel->getActiveSheet()->mergeCells('A2:E2'); 
        $this->excel->getActiveSheet()->mergeCells('A3:E3');
        $this->excel->getActiveSheet()->mergeCells('A4:E4');


        
        $this->excel->getActiveSheet()->getStyle('A1:E4')->applyFromArray($styleJudul);
        $this->excel->getActiveSheet()->getStyle('A6:E7')->applyFromArray($styleHeader);

        $this->excel->getActiveSheet()->getStyle('A1:E4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $this->excel->getActiveSheet()->getStyle('A6:E7')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A6:E7')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A6:E7')->getAlignment()->setWrapText(true);
        $this->excel->getActiveSheet()->getStyle('A6:E7')->getBorders()->getOutline()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
        $this->excel->getActiveSheet()->getStyle('A6:E7')->getBorders()->getInside()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

        $this->excel->getActiveSheet()->mergeCells('A6:A7');
        $this->excel->getActiveSheet()->mergeCells('B6:B7');
        $this->excel->getActiveSheet()->mergeCells('E6:E7');
        $this->excel->getActiveSheet()->mergeCells('C6:D6');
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
        //$this->excel->getActiveSheet()->getRowDimension('7')->setRowHeight(5); 
                       
        $this->excel->getActiveSheet()->setCellValue('A1', 'REKAP PEGAWAI BERDASARKAN JENIS KELAMIN' ); 
        $this->excel->getActiveSheet()->setCellValue('A2', 'PT. ARTDECO SEJAHTERA ABADI' ); 
       // $this->excel->getActiveSheet()->setCellValue('A3', 'PERIODE ' . $explode_tgl_satu .' s/d ' . $range2x );        
 
        $this->excel->getActiveSheet()->setCellValue('A6', 'NO');
        $this->excel->getActiveSheet()->setCellValue('B6', 'PENGGUNA ');
        $this->excel->getActiveSheet()->setCellValue('C6', 'JENIS KELAMIN');
        $this->excel->getActiveSheet()->setCellValue('C7', 'LAKI-LAKI');        
        $this->excel->getActiveSheet()->setCellValue('D7', 'PEREMPUAN'); 
        $this->excel->getActiveSheet()->setCellValue('E6', 'TOTAL'); 
        
         $this->db->select("kd_pengguna,nama_pengguna from hr_pengguna");
         $this->db->where_condition($condition_pengguna);
        $this->db->order_by('kd_pengguna');
        $hasil =$this->db->get();
        //print_debug($condition);

        
        $row=8;
        $no=1;
        $totmen=0;
        $totwomen=0;
        $totalpeg=0;
        $tot=0;

        foreach ($hasil->result() as $item_utama)
        {       
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'E'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
       	   $this->excel->getActiveSheet()->getStyle('A'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
       	   $this->excel->getActiveSheet()->getStyle('B'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
       	   $this->excel->getActiveSheet()->getStyle('C'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'E'.$row)->getAlignment()->setWrapText(true);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'E'.$row)->applyFromArray($styleIsi); 
           $this->excel->getActiveSheet()->getStyle('C'.$row.':'.'E'.$row)->getNumberFormat()->setFormatCode('#,##0'); 

           $nama_pengguna = $item_utama->nama_pengguna;
           $kd_pengguna = $item_utama->kd_pengguna;
    



           $this->excel->getActiveSheet()->setCellValue('A'.$row, $no);
           $this->excel->getActiveSheet()->setCellValue('B'.$row, strtoupper($nama_pengguna));
 
 
            $condition_men['b.gender'] = '2';
            $condition_men['a.periode_tahun_posting'] = $periode_tahun;
            $condition_men['a.periode_bulan_posting'] = $periode_bulan;
            $condition_men['a.kd_wilayah'] = $kd_pengguna;
            $condition_men["a.jenis_peg<>'04'"] = null;
            $condition_men["a.status_aktif<>'f'"] = null;
            $this->db->select("count(gender) as men from hr_pegawai_posting a left join hr_pegawai_detail_posting b on a.nik=b.nik and a.periode_bulan_posting=b.periode_bulan_posting and a.periode_tahun_posting=b.periode_tahun_posting");
            $this->db->where_condition($condition_men);
           //print_debug($condition);
            
            //$this->db->order_by('kd_pengguna');
            $hasil =$this->db->get();
            //print_debug($hasil);
            foreach ($hasil->result() as $item)
            {       
                $men = $item->men;
                
                
                
            }
            $this->excel->getActiveSheet()->setCellValue('C'.$row, $men );  

 
            $condition_women['b.gender'] = '1';
            $condition_women['a.kd_wilayah'] = $kd_pengguna;
            $condition_women["a.periode_tahun_posting"] = $periode_tahun;
            $condition_women["a.periode_bulan_posting"] = $periode_bulan;
            $condition_women["a.jenis_peg<>'04'"] = null;
            $condition_women["a.status_aktif<>'f'"] = null;
            $this->db->select("count(gender) as women from hr_pegawai_posting a left join hr_pegawai_detail_posting b on a.nik=b.nik and a.periode_bulan_posting=b.periode_bulan_posting and a.periode_tahun_posting=b.periode_tahun_posting");
            $this->db->where_condition($condition_women);
           //print_debug($condition);
            
            //$this->db->order_by('kd_pengguna');
            $hasil =$this->db->get();
            //print_debug($hasil);
            foreach ($hasil->result() as $item)
            {       
                $women = $item->women;
                
                
                
            }
            
            $this->excel->getActiveSheet()->setCellValue('D'.$row, $women );  
 
            $tot=$men+$women;
     
            $this->excel->getActiveSheet()->setCellValue('E'.$row, $tot );                  
                    
                    
            
                $no++;
        	$row++;      
            
            $totmen=$totmen+$men;
            $totwomen=$totwomen+$women;
            

            
             
        }     

        $row=$row;
        $totalpeg= $totmen+$totwomen;
        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'E'.$row)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'E'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);
        $this->excel->getActiveSheet()->getStyle('B'.$row.':'.'E'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('C'.$row.':'.'E'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $this->excel->getActiveSheet()->getStyle('C'.$row.':'.'E'.$row)->getNumberFormat()->setFormatCode('#,##0');
        $this->excel->getActiveSheet()->setCellValue('B'.$row, 'JUMLAH');
        $this->excel->getActiveSheet()->setCellValue('C'.$row, $totmen);
        $this->excel->getActiveSheet()->setCellValue('D'.$row, $totwomen);
        $this->excel->getActiveSheet()->setCellValue('E'.$row, $totalpeg);
        

        
        
     
        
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
        $this->excel->getActiveSheet()->mergeCells('A'.$rowttd1.':'.'E'.$rowttd1);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd1.':'.'E'.$rowttd1)->applyFromArray($styleIsi);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd1.':'.'E'.$rowttd1)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd2=$rowttd1+1;
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd2.':'.'E'.$rowttd2)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('A'.$rowttd2.':'.'E'.$rowttd2);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd2.':'.'E'.$rowttd2)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $rowttd3=$rowttd2+1;
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd3.':'.'E'.$rowttd3)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('A'.$rowttd3.':'.'E'.$rowttd3);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd3.':'.'E'.$rowttd3)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
        $rowttd4=$rowttd3+6;
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd4.':'.'E'.$rowttd4)->applyFromArray($styleFooter);
        $this->excel->getActiveSheet()->mergeCells('A'.$rowttd4.':'.'E'.$rowttd4);
        $this->excel->getActiveSheet()->getStyle('A'.$rowttd4.':'.'E'.$rowttd4)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        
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
        
        $filename='rekap_pegawai_jenis_kelamin.xls';
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'.$filename.'"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');  
        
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
