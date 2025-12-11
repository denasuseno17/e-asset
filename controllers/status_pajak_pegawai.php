<?php

class status_pajak_pegawai extends CI_Controller {

    private $class_name;
    private $limit = 10;

    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        // Protection
        hprotection::login();
        $this->access = $this->access_right->check();
        $this->access_right->otoritas('view', true);

        // Global Model
        $this->load->model($this->class_name . '_model');
        $this->load->model('pengguna_model');
        $this->is_sdm = strtoupper($this->session->userdata('grup_pusat')) == 'T' ? TRUE : FALSE;
    }

    public function index() {
        $this->access_right->activity_logs('view', 'Status Pajak Pegawai');
        $data['export_group'] = array();
        $data['import_group'] = array();
        $data['title'] = '<i class="icon-home"></i> Status Pajak Pegawai';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');
        $data['is_sdm'] = $this->is_sdm;
        

        //untuk option di filter
        $this->load->model('lokasi_kerja_model');
        $this->load->model('jabatan_model');
        $this->load->model('pengguna_model');

        
        $data['options_lokasi_kerja'] = $this->pengguna_model->options_lokasi();
        $data['cabang_source'] = base_url('pegawai/get_cabang');
        $data['penempatan_source'] = base_url('pegawai/get_penempatan');
        $data['jabatan_source'] = base_url('pegawai/get_jabatan');

       $data['lokasicabang_options'] = $this->lokasi_kerja_model->options_kelas('--Pilih Cabang--');
        $data['kcp_options'] = $this->lokasi_kerja_model->options_kcp('--Semua--');
        $data['jabatan_options'] = $this->jabatan_model->options('--Semua--');


        $data['pegawai_source'] = base_url('pegawai/search_pegawai');
        
        $data['button_group'] = array();
        if ($this->access_right->otoritas('add')) {
            $data['button_group'] = array(
                anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('status_pajak_pegawai/add')))
            );
        }

        if ($this->access_right->otoritas('import')) {
            $base_url = base_url() . $this->class_name;
            $base_url_images = base_url() . 'images';
            
            $data['import_group'] = array(
                anchor(null, '<img src="' . $base_url_images . '/database_add.png" />', array('id' => 'button-print-import', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Import Data', 'onclick' => 'load_form_modal(this.id)', 'data-source' => $base_url . '/import')),
            );
            $data['export_group'] = array(
                anchor(null, '<img src="' . $base_url_images . '/kenaikan_gaji.png" />', array('id' => 'button-print-excel2', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Export Data', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/export'))
               
            );


        }
        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("NPP", 1, 1, "Nama", 1, 1, "Jabatan", 1, 1, "Area", 1, 1, "Nomor NPWP ", 1, 1, "Status Pajak", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('nik' => 'center', 'iuran_bpjsk' => 'right', 'npwp' => 'center', 'status_pajak' => 'center', 'status' => 'center', 'aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->id = 'mytable';
        $table->model = 'status_pajak_pegawai_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }
    
    public function import() {
        
        if ($this->access_right->otoritas('import', true)) {
            //print_debug('hallo');
            $data['form_action'] = $this->class_name . '/proses_import_pajak';
            $data['title'] = '<i class="icon-cloud-upload"></i> Import Data';

            $this->load->view($this->class_name . '/import', $data);
        }
    }

   public function proses_import_pajak() {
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
    
                    for ($i = 7; $i <= $height; $i++) {
                         //****DATA POKOK PEGAWAI
                        $nik = $sheet->getCell('A' . $i)->getValue();
                        $nama = $sheet->getCell('B' . $i)->getValue();
                        $user = $sheet->getCell('C' . $i)->getValue();
                        $cabang = $sheet->getCell('D' . $i)->getValue();
                        $kcp = $sheet->getCell('E' . $i)->getValue();
                        $jabatan = $sheet->getCell('F' . $i)->getValue();
                        $npwp = $sheet->getCell('G' . $i)->getValue();
                        $status_pajak = $sheet->getCell('H' . $i)->getValue();                        
 
              				$params_detail = array(
        					'npwp' => $npwp,
                            'status_pajak' => $status_pajak,
        					);
        				$this->db->where('nik', $nik);
        				$this->db->update('hr_pegawai_detail', $params_detail); 
                       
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

        public function export() {
        $this->load->library('excel');
		$this->excel->setActiveSheetIndex(0);
		$this->excel->getActiveSheet()->setTitle('format_bpjs_kesehatan');
        $this->excel->getActiveSheet()->getSheetView()->setZoomScale(70);  


        $txtnik = $this->input->post('txtnik');
        $txtnik =  str_replace("'","''",$txtnik);
        $explode_nik = explode(' - ', $txtnik);
        $select_nama = $this->input->post('select_nama');
        $select_jabatan = $this->input->post('select_jabatan');
        $select_wilayah = $this->input->post('select_cabang');
        $select_cabang = $this->input->post('select_cabang_pengguna');
        $select_lokasi_penempatan = $this->input->post('select_cabang_penempatan');
   

        $condition = array();
        $condition["a.nik<>'administrator'"] = null;
        $condition["a.status_aktif<>'f'"] = null;
        $condition["a.jenis_peg<>'04'"] = null;
        $condition["a.apr<>'F'"] = null;
        $condition["a.ket_pegawai='l'"] = null;
        $nm_pengguna='ALL';
        if (!empty($txtnik))
            $condition['LOWER(a.nik) LIKE ' . " '%" . strtolower($explode_nik[0]) . "%' "] = null;
        if (!empty($select_nama))
            $condition['LOWER(a.nama) LIKE ' . " '%" . strtolower($select_nama) . "%' "] = null;
        if (!empty($select_wilayah)){
            $condition['a.kd_wilayah'] = $select_wilayah;
            $pengguna = $this->db->query("select nama_pengguna from hr_pengguna where kd_pengguna='$select_wilayah'");
            $nm_pengguna=$pengguna->row()->nama_pengguna;
            }
        if (!empty($select_cabang))
            $condition['a.kd_cabang'] = $select_cabang;
        if (!empty($select_lokasi_penempatan))
            $condition['a.kd_cabang_penempatan'] = $select_lokasi_penempatan;
        if (!empty($select_jabatan))
            $condition['a.kd_jabatan'] = $select_jabatan;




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
        $this->excel->getActiveSheet()->getStyle('A6:H6')->applyFromArray($styleHeader);
        
        //$this->excel->getActiveSheet()->getStyle('A1:A4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A6:H6')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
 		$this->excel->getActiveSheet()->getStyle('A6:H6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A6:H6')->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
        $this->excel->getActiveSheet()->getStyle('A6:H6')->getAlignment()->setWrapText(true);
 


        $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
		$this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
		$this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
		$this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
		$this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
		$this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(30);
		$this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(20);
		$this->excel->getActiveSheet()->getColumnDimension('L')->setWidth(20);
        $this->excel->getActiveSheet()->getColumnDimension('M')->setWidth(20); 
                               
        $this->excel->getActiveSheet()->setCellValue('A1', 'Format Upload Status Pajak ');        
        $this->excel->getActiveSheet()->setCellValue('A3', 'PT. ARTDECO SEJAHTERA ABADI');
     


        $this->excel->getActiveSheet()->setCellValue('A6', 'NIK');
        $this->excel->getActiveSheet()->setCellValue('B6', 'NAMA PEGAWAI');
        $this->excel->getActiveSheet()->setCellValue('C6', 'PENGGUNA');
        $this->excel->getActiveSheet()->setCellValue('D6', 'CABANG ');
        $this->excel->getActiveSheet()->setCellValue('E6', 'PENEMPATAN');
        $this->excel->getActiveSheet()->setCellValue('F6', 'JABATAN');
        $this->excel->getActiveSheet()->setCellValue('G6', 'NO NPWP'); 
        $this->excel->getActiveSheet()->setCellValue('H6', 'STATUS PAJAK ');
                                             
       $this->db->select("a.nik, a.nama,c.nama_pengguna,d.nama_cabang,e.nama_cabang_penempatan,f.nama_jabatan,b.npwp,b.status_pajak");
        $this->db->from('hr_pegawai a');
        $this->db->join('hr_pegawai_detail b', 'a.nik = b.nik', 'left');
        $this->db->join('hr_pengguna c', 'c.kd_pengguna  = a.kd_wilayah', 'left');
        $this->db->join('hr_ref_cabang d', 'd.kd_cabang = a.kd_cabang', 'left');
        $this->db->join('hr_ref_cabang_penempatan e', 'e.kd_cabang_penempatan = a.kd_cabang_penempatan', 'left');
        $this->db->join('hr_ref_jabatan f', 'f.kd_jabatan = a.kd_jabatan', 'left');
        $this->db->where_condition($condition);
        $this->db->order_by('a.nama','asc');
        $hasil =$this->db->get();
        $no=1;
        $row=7;

        foreach ($hasil->result() as $item)
        { 
           $nik = $item->nik;

           //print_debug($explode_rt_rw[1]);

           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'H'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
       	   $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'H'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
       	   $this->excel->getActiveSheet()->getStyle('G'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'H'.$row)->getAlignment()->setWrapText(true);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'H'.$row)->applyFromArray($styleIsi);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'H'.$row)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
           $this->excel->getActiveSheet()->getStyle('H'.$row)->getNumberFormat()->setFormatCode('#,##0');
           
           $this->excel->getActiveSheet()->setCellValue('A'.$row, $nik);
           $this->excel->getActiveSheet()->setCellValue('B'.$row, $item->nama);
           $this->excel->getActiveSheet()->setCellValue('C'.$row, $item->nama_pengguna);
           $this->excel->getActiveSheet()->setCellValue('D'.$row, $item->nama_cabang);
           $this->excel->getActiveSheet()->setCellValue('E'.$row, $item->nama_cabang_penempatan);           
           $this->excel->getActiveSheet()->setCellValue('F'.$row, $item->nama_jabatan);
           $this->excel->getActiveSheet()->setCellValueExplicit('G'.$row, $item->npwp, PHPExcel_Cell_DataType::TYPE_STRING);
           $this->excel->getActiveSheet()->setCellValue('H'.$row, $item->status_pajak);
               $no++;
        	$row++;

                            
        }


        
    
        $filename='format_status_pajak_'.$nm_pengguna.'.xls';
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="'.$filename.'"');
		header('Cache-Control: max-age=0');
		$objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
		$objWriter->save('php://output');  

    }

    public function add($id = '') {
        if ($this->access_right->otoritas('add')) {
            $this->load->model('lokasi_kerja_model');

             $data['pegawai_source'] = base_url('pegawai/search_pegawai');

            $title = 'Tambah Data ';
            $data['form_action'] = $this->class_name . '/proses';
            $data['is_sdm'] = TRUE;

            $data['id'] = $id;
            if ($id != '') {
                $title = 'Edit Data ';

                $db = $this->status_pajak_pegawai_model->get_by_id($id);
                if ($db->num_rows() > 0) {
                    $row = $db->row();
                    $data['default'] = $row;
                }
            }

            $data['title'] = '<i class="icon-edit"></i> ' . $title;

            $this->load->view($this->class_name . '/form', $data);
        } else {
            $this->access_right->redirect();
        }
    }

    public function edit($id) {
        if ($this->access_right->otoritas('edit')) {
            $this->add($id);
        } else {
            $this->access_right->redirect();
        }
    }

    public function proses() {

        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $this->form_validation->set_message('matches', '%s tidak lengkap');
            $this->form_validation->set_rules('nama', 'NPP & Nama', 'trim|required|matches[temp_nama]');
            $this->form_validation->set_rules('nik', 'Data Pegawai', 'callback_cek_redudance');
            

            if ($this->form_validation->run()) {
                $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                $id = $this->input->post('id');
                $npwp = $this->input->post('npwp');

                $nik = $this->input->post('nik');
                $kd_jabatan = $this->input->post('kd_jabatan');
                $kd_pengguna = $this->input->post('kd_pengguna');
         
        $select_status_pajak_pegawai = $this->input->post('status_pajak');

        switch ($select_status_pajak_pegawai) {
            case 'TK':
                $select_status_pajak_pegawai = "TK";
                break;
            case 'K0':
                $select_status_pajak_pegawai = "K0";
                break;
            case 'K1':
                $select_status_pajak_pegawai = "K1";
                break;
            case 'K2':
                $select_status_pajak_pegawai = "K2";
                break;
            case 'K3':
                $select_status_pajak_pegawai = "K3";
                break;
        }
               

                $data = array(
                    'npwp' => $npwp,
                    'status_pajak' => $select_status_pajak_pegawai
                );


                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */

                if ($id == '') {
                    if ($this->status_pajak_pegawai_model->create($data)) {
                        $id = (int) $this->status_pajak_pegawai_model->last_id;
                        $this->access_right->activity_logs('add', 'BPJS Kesehatan');
                        $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                    }
                } else {
                    if ($this->status_pajak_pegawai_model->update($data, $id)) {
//                        $detail = $this->status_pajak_pegawai_model->get_data_detail(array('a.ref_bpjs_kesehatan_id' => $id));
//						if($detail->num_rows() > 0){
//							foreach($detail->result() as $key => $value){
//								$this->status_pajak_pegawai_model->delete_detail($value->ref_bpjs_kesehatan_id);
//							}
//						}
                        $this->access_right->activity_logs('edit', 'BPJS Kesehatan');
                        $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table');
                    }
                }

//                while ($startmoyr < $endmoyr) {
//
//                $start = strtotime("+1month", $start);
//                $startmoyr = date('Y', $start) . date('m', $start);
//
//            				$params = array(
//                                
//                                'periode_bulan' => date('m', $start),
//            					'periode_tahun' => date('Y', $start),
//            	                'sub_total' => (isset($cicilan)) ? $cicilan : 0,
//                                'nik' => (isset($nik)) ? $nik : 0,
//                                'ref_bpjs_kesehatan_id'	=> $id,	
//                                'status'	=> 'Belum Bayar',			
//
//            
//            					);
//            				$this->db->insert('hr_purna_bhakti_detail', $params);
//
               // }                
                
                
            } else {
                $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
            }
            echo json_encode($message);
        } else {
            $this->access_right->redirect();
        }
    }

    public function cek_redudance($kd_jabatan) {
        $id = $this->input->post('id');
        //print_debug($kd_jabatan);
        $data = $this->status_pajak_pegawai_model->get_data(array('a.nik' => $kd_jabatan));
        if ($data->num_rows() > 0) {
            $row = $data->row();
            if ($row->nik != $id) {
                $this->form_validation->set_message('cek_redudance', '%s sudah ada.');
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
            if ($this->status_pajak_pegawai_model->delete($id)) {
                $this->access_right->activity_logs('delete', 'BPJS Kesehatan');
                $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
            }
            echo json_encode($message);
        } else {
            $this->access_right->redirect();
        }
    }

    public function search_pegawai() {
        $this->load->model('master_pegawai_model');
        $this->load->model('parameter_model');

        $query = $this->input->get('query');

        $condition = array();
        $condition["LOWER(a.nik) || ' - ' || LOWER(a.nama)  LIKE " . " '%" . strtolower($query) . "%'"] = null;
        $condition['b.kd_kelompok_jabatan'] = $this->parameter_model->get('kode_satpam');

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

    public function detail($id = '') {
        //print_debug($id);
        if (empty($id))
            $id = $this->input->post('id');
        $data['id'] = str_replace('-', ' ', $id);
        $kode_nik = str_replace(' ', '-', $id);
        $kode = str_replace(' ', '-', $id);
        $data['kode'] = $kode;
        if (empty($id)) {
            $judul = 'Tambah';
        } else {
            $db = $this->status_pajak_pegawai_model->get_by_id_detail($kode);
            if ($db->num_rows() > 0) {
                $row = $db->row();
                $data['default'] = $row;
                $data['detail'] = $this->status_pajak_pegawai_model->get_detail_view($row->ref_bpjs_kesehatan_id);
            }
        }
        $base_url = base_url() . $this->class_name;
        $base_url_images = base_url() . 'images';

        $data['page'] = $this->class_name . '/tampil_detail';
        $this->load->view($this->class_name . '/tampil_detail', $data);
    }

}
