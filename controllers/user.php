<?php

/**
 * Description of user
 *
 * @author Dena Agus Suseno
 */
class user extends CI_Controller {

    private $class_name;
    private $limit = 10;
    public  $is_sdm;
    
    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);
        $this->db2 = $this->load->database('second', TRUE);
        $this->db4 = $this->load->database('fourth', TRUE);
        // Protection
        hprotection::login();
        $this->is_sdm = strtoupper($this->session->userdata('grup_pusat')) == 'T' ? TRUE : FALSE;
        if ($this->uri->segment(2) != 'change_password') {
            $this->access_right->check();
            $this->access_right->otoritas('view', true);
        }

        // Global Model
        $this->load->model($this->class_name . '_model');
        
    }

    public function index() {
        $this->load->model('lokasi_kerja_model');
        $this->load->model('unit_kerja_model');
        $this->load->model('jabatan_model');
        $this->load->model('roles_model');
        $this->load->model('klasifikasi_model');
        
        $data['title'] = '<i class="icon-user-md"></i> Daftar User';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');
        $data['data_source_approve'] = base_url($this->class_name . '/load_apporve');

        $data['pegawai_source'] = base_url('pegawai/search_pegawai');
        $data['button_group'] = array();


        $data['button_group'] = array(
            anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url($this->class_name . '/add'))),
            anchor(null, '<i class="icon-refresh"></i> Update Data', array('id' => 'button-pegawai-pokok', 'class' => 'btn yellow', 'title' => 'Data Pokok', 'onclick' => 'load_form(this.id)', 'data-source' => base_url($this->class_name . '/ambildatamaster/')))
        );

        $base_url = base_url() . $this->class_name;
        $base_url_images = base_url() . 'images';

        $data['print_group'] = array();
        if ($this->access_right->otoritas('print')) {
            $data['print_group'] = array(
                anchor(null, '<img src="' . $base_url_images . '/doc_pdf.png" />', array('id' => 'button-print-pdf', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak PDF', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/pdf')),
                anchor(null, '<img src="' . $base_url_images . '/doc_excel.png" />', array('id' => 'button-print-excel', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak Excel', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/excel'))
            );

            // Config untuk dropdown print, yang menggunakan icon (jQuery select2)
            $data['dropdown_print_options'] = array(
                '' => array('title' => '--Pilih Cetak Laporan--', 'icon' => ''),
                $base_url . '/pdf' => array('title' => 'Cetak PDF', 'icon' => $base_url_images . '/doc_pdf.png'),
                $base_url . '/excel' => array('title' => 'Cetak Excel', 'icon' => $base_url_images . '/doc_excel.png')
            );
        }

        $data['lokasikerja_options'] = $this->lokasi_kerja_model->options('--Semua Lokasi--');
        $data['options_lokasi_kerja'] = $this->lokasi_kerja_model->options_multiple('');
        $data['unitkerja_options'] = $this->unit_kerja_model->options('--Semua Unit--');
        $data['jabatan_options'] = $this->jabatan_model->options('--Semua Jabatan--');
        $data['role_options'] = $this->roles_model->options('--Semua Role--');
        $data['klasifikasi_options'] = $this->klasifikasi_model->options('--Semua--');

        $this->access_right->activity_logs('view', 'Daftar User');
        $this->load->view('template', $data);
    }



 function ambildatamaster(){
          $this->db->query("delete FROM hr_pegawai where kd_wilayah='1' and jenis_peg='01'");

        $query = $this->db4->query("select * from hr_pegawai where kd_wilayah='1' and jenis_peg='01'");

             $no=0;
          
            foreach ($query->result() as $value) {
                $no++;
                
                $nik = $value->nik;
                $nama_pegawai = $value->nama;
                $kd_jabatan = $value->kd_jabatan;
                $wilayah = $value->kd_wilayah;
                $kd_lokasi = $value->kd_cabang;
                $jenis_peg = $value->jenis_peg;
                $lokasi_penempatan2 = $value->kd_cabang_penempatan;

               



                
        	    $nmtabel_detail='hr_pegawai';     
        		$data_detail = array(
        				'nik' => $nik,
        				'nama' => $nama_pegawai,
                        'kd_jabatan' => $kd_jabatan,
                        'kd_wilayah' => $wilayah,
                        'kd_cabang' => $kd_lokasi,
                        'jenis_peg' => $jenis_peg,
                        'kd_cabang_penempatan' => $lokasi_penempatan2
                                                    
            
        			);
        		$insert = $this->user_model->create_pegawai($data_detail);
            }     

         $this->db->query("delete FROM hr_user a using hr_pegawai b
                            WHERE a.nik=b.nik and kd_wilayah ='1' and jenis_peg='01'");

        $query = $this->db4->query("select * from hr_pegawai a LEFT JOIN hr_user b
                                    on a.nik=b.nik where kd_wilayah='1' and jenis_peg='01'");

             $no=0;
          
            foreach ($query->result() as $value) {
                $no++;
                
                $grup_id = '1';//$value->grup_id;
                $nik = $value->nik;
                $user_name = $value->user_name;
                $user_password = $value->user_password;
                $is_active = $value->is_active;


  


                
        	    $nmtabel_detail='hr_user';     
        		$data_detail = array(
                
                    'grup_id' => $grup_id,
                    'nik' => $nik,
                    'user_name' => $user_name,
                    'user_password' => $user_password,
                    'is_active' => $is_active
                   
                                                    
            
        			);
        		$insert = $this->user_model->create_user($data_detail);
            }   
       
 
         $this->db->query("delete FROM hr_pengguna");

        $query = $this->db4->query("select * from hr_pengguna");

             $no=0;
          
            foreach ($query->result() as $value) {
                $no++;
                
                
                $kd_pengguna = $value->kd_pengguna;
                $nama_pengguna = $value->nama_pengguna;
                $tanggal_kontrak = $value->tanggal_kontrak;
                $tanggal_akhir = $value->tanggal_akhir;
                $no_dokumen = $value->no_dokumen;
                $jenis_dokumen = $value->jenis_dokumen;
                $nama_dokumen = $value->nama_dokumen;
                $dokumen_pendukung = $value->dokumen_pendukung;
                $keterangan = $value->keterangan;
                $is_active = $value->is_active;
                $is_beban = $value->is_beban;
               



                
        	    $nmtabel_detail='hr_pengguna';     
        		$data_detail = array(
        				'kd_pengguna' => $kd_pengguna,
        				'nama_pengguna' => $nama_pengguna,
                        'tanggal_kontrak' => $tanggal_kontrak,
                        'tanggal_akhir' => $tanggal_akhir,
                        'no_dokumen' => $no_dokumen,
                        'jenis_dokumen' => $jenis_dokumen, 
                        'nama_dokumen' => $nama_dokumen,                               
                        'dokumen_pendukung' => $dokumen_pendukung,
                        'keterangan' => $keterangan,
                        'is_active' => $is_active,
                        'is_beban' => $is_beban
                                                    
            
        			);
        		$insert = $this->user_model->create_pengguna($data_detail);
            }     
 
  
         $this->db->query("delete FROM hr_cabang");

        $query = $this->db4->query("select * from hr_cabang");

             $no=0;
          
            foreach ($query->result() as $value) {
                $no++;
                
                
                $kd_cabang_bjb = $value->kd_cabang_bjb;
                $nama_cabang_bjb = $value->nama_cabang_bjb;
                $alamat = $value->alamat;
                $telp = $value->telp;
                $fax = $value->fax;
                $kd_kanwil = $value->kd_kanwil;


                
        	    $nmtabel_detail='hr_cabang';     
        		$data_detail = array(
        				'kd_cabang_bjb' => $kd_cabang_bjb,
        				'nama_cabang_bjb' => $nama_cabang_bjb,
                        'alamat' => $alamat,
                        'telp' => $telp,
                        'fax' => $fax,
                        'kd_kanwil' => $kd_kanwil
                                                    
            
        			);
        		$insert = $this->user_model->create_cabang($data_detail);
            } 

         $this->db->query("delete FROM hr_kcp");

        $query = $this->db4->query("select * from hr_kcp");

             $no=0;
          
            foreach ($query->result() as $value) {
                $no++;
                
                
                $kd_kcp = $value->kd_kcp;
                $nama_kcp = $value->nama_kcp;
                $alamat = $value->alamat;
                $telp = $value->telp;
                $fax = $value->fax;
                $kd_cabang_bjb = $value->kd_cabang_bjb;


                
        	    $nmtabel_detail='hr_cabang';     
        		$data_detail = array(
        				'kd_kcp' => $kd_kcp,
        				'nama_kcp' => $nama_kcp,
                        'alamat' => $alamat,
                        'telp' => $telp,
                        'fax' => $fax,
                        'kd_cabang_bjb' => $kd_cabang_bjb
                                                    
            
        			);
        		$insert = $this->user_model->create_kcp($data_detail);
            } 

         $this->db->query("delete FROM hr_ref_cabang");

        $query = $this->db4->query("select * from hr_ref_cabang");

             $no=0;
          
            foreach ($query->result() as $value) {
                $no++;
                
                
                $kd_cabang = $value->kd_cabang;
                $nama_cabang = $value->nama_cabang;
                $kd_cabang_induk = $value->kd_cabang_induk;
                $kd_pengguna = $value->kd_pengguna;



                
        	    $nmtabel_detail='hr_ref_cabang';     
        		$data_detail = array(
        				'kd_cabang' => $kd_cabang,
        				'nama_cabang' => $nama_cabang,
                        'kd_cabang_induk' => $kd_cabang_induk,
                        'kd_pengguna' => $kd_pengguna
                                                    
            
        			);
        		$insert = $this->user_model->create_cabang_pengguna($data_detail);
            } 

          $this->db->query("delete FROM hr_ref_cabang_penempatan");

        $query = $this->db4->query("select * from hr_ref_cabang_penempatan");

             $no=0;
          
            foreach ($query->result() as $value) {
                $no++;
                
                
                $kd_cabang_penempatan = $value->kd_cabang_penempatan;
                $nama_cabang_penempatan = $value->nama_cabang_penempatan;
                $kd_cabang = $value->kd_cabang;
                $kd_jenis_cabang = $value->kd_jenis_cabang;
                $kd_pengguna = $value->kd_pengguna;
                $beban_biaya = $value->beban_biaya;


                
        	    $nmtabel_detail='hr_ref_cabang_penempatan';     
        		$data_detail = array(
        				'kd_cabang_penempatan' => $kd_cabang_penempatan,
        				'nama_cabang_penempatan' => $nama_cabang_penempatan,
                        'kd_cabang' => $kd_cabang,
                        'kd_jenis_cabang' => $kd_jenis_cabang,
                        'kd_pengguna' => $kd_pengguna,
                        'beban_biaya' => $beban_biaya
                                                    
            
        			);
        		$insert = $this->user_model->create_cabang_penempatan($data_detail);
            }  
 

          $this->db->query("delete FROM hr_master_jabatan");

        $query = $this->db4->query("select * from hr_master_jabatan");

             $no=0;
          
            foreach ($query->result() as $value) {
                $no++;
                
                
                $kd_jabatan = $value->kd_jabatan;
                $nama_jabatan = $value->nama_jabatan;
                $is_active = $value->is_active;

                
        	    $nmtabel_detail='hr_master_jabatan';     
        		$data_detail = array(
        				'kd_jabatan' => $kd_jabatan,
        				'nama_jabatan' => $nama_jabatan,
                        'is_active' => $is_active
                                                    
            
        			);
        		$insert = $this->user_model->create_master_jabatan($data_detail);
            }  

          $this->db->query("delete FROM hr_ref_jabatan");

        $query = $this->db4->query("select * from hr_ref_jabatan");

             $no=0;
          
            foreach ($query->result() as $value) {
                $no++;
                
                
                $kd_jabatan = $value->kd_jabatan;
                $nama_jabatan = $value->nama_jabatan;
                $kd_jabatan_induk = $value->kd_jabatan_induk;
                $kd_pengguna = $value->kd_pengguna;
                $id_coa = $value->id_coa;
                $id_coa2 = $value->id_coa2;
                $is_active = $value->is_active;

                
        	    $nmtabel_detail='hr_ref_jabatan';     
        		$data_detail = array(
        				'kd_jabatan' => $kd_jabatan,
        				'nama_jabatan' => $nama_jabatan,
        				'kd_jabatan_induk' => $kd_jabatan_induk,
         				'kd_pengguna' => $kd_pengguna,
         				'id_coa' => $id_coa,
         				'id_coa2' => $id_coa2,
                        'is_active' => $is_active
                                                    
            
        			);
        		$insert = $this->user_model->create_jabatan_pengguna($data_detail);
            }   
      
       echo json_encode(array("status" => TRUE));
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("NPP", 1, 1, "Nama", 1, 1, "Area", 1, 1, "Username", 1, 1, "Ket. Password", 1, 1, "Status Password", 1, 1, "Role", 1, 1, "Status", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('nik' => 'center', 'username' => 'center', 'ket_password' => 'center', 'status_password' => 'center', 'status' => 'center', 'action' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;

        $table->model = $this->class_name . '_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $this->load->model('roles_model');

            $title = 'Tambah Data';
            $data['form_action'] = $this->class_name . '/proses';
            $data['pegawai_source'] = base_url('pegawai/search_pegawai');
            $data['role_source'] = base_url($this->class_name . '/roles_setting');

            $data['role_options'] = $this->roles_model->options();
            $data['is_sdm'] = $this->is_sdm;
            $data['id'] = $id;
            if ($id != '') {
                $title = 'Edit Data';

                $db = $this->user_model->get_by_id($id);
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
        $this->add($id);
    }

    public function proses() {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $this->form_validation->set_message('matches', '%s tidak benar.');

            //$this->form_validation->set_rules('nama', 'Nama', 'trim|required|matches[temp_nama]');
            $this->form_validation->set_rules('nama', 'nama', 'required');
            $this->form_validation->set_rules('user_name', 'Username', 'required');
            $this->form_validation->set_rules('roles', 'Role', 'required');
            $this->form_validation->set_rules('status', 'Status', 'required');
            $nik =  $this->input->post('user_name');
            $status =  $this->input->post('status');
           // print_debug($status);
            if ($this->form_validation->run()) {
                $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                $id = $this->input->post('id');

                $data = array(
                    'grup_id' => $this->input->post('roles'),
                    'nik' => $this->input->post('user_name'),
                    'user_name' => $this->input->post('user_name'),
                    'user_password' => md5($nik),
                   'is_active' => $status
                );
                
               // print_Debug($id);
                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */

                if ($id == '') {
                    if ($this->user_model->create($data)) {
                        $insert_id = $this->session->userdata('insert_id');
                        $this->access_right->activity_logs('add', 'Daftar User');
                        $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                    }
                } else {
                    if ($this->user_model->update($data, $id)) {
                        $insert_id = $id;
                        $this->access_right->activity_logs('edit', 'Daftar User');
                        $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table');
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

    public function delete($id) {
        if ($this->access_right->otoritas('delete', true)) {
            $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
            if ($this->user_model->delete($id)) {
                $this->access_right->activity_logs('delete', 'Daftar User');
                $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
            }
            echo json_encode($message);
        }
    }

    public function search_pegawai() {
        $this->load->model('master_pegawai_model');

        $query = $this->input->get('query');
        $query = str_replace("'","''",$query);

        $condition = array();
        $condition['OR']["LOWER(a.nik) LIKE " . " '%" . strtolower($query) . "%'"] = null;
        $condition['OR']["LOWER(a.nama) LIKE " . " '%" . strtolower($query) . "%'"] = null;

        $data = array();
        $source = $this->master_pegawai_model->get_data($condition);

        foreach ($source->result() as $value) {
            $data[] = array(
                'nik' => $value->nik,
                'nama' => $value->nik . ' - ' . $value->nama
            );
        }

        echo json_encode($data);
    }

    public function roles_setting() {
        $id = $this->input->post('id');
        $user_id = $this->input->post('user_id');

        $this->load->model('menu_group_model');
        $this->load->model('menu_model');
        $this->load->model('roles_model');

        $data['menu_group'] = $this->menu_group_model->get_data();
        $data['menu'] = $this->menu_model->parsing_data();

        $data['roles'] = $this->roles_model->parsing_roles(array('grup_id' => $id));
        $data['user_akses'] = $this->user_model->parsing_akses(array('userid' => $user_id));

        echo json_encode($this->load->view($this->class_name . '/roles', $data, true));
    }

    public function reset_password($id) {
        if ($this->access_right->otoritas('edit', true)) {
            $message = array(false, 'Proses gagal', 'Proses reset password gagal.', '');

            if ($this->user_model->reset_password($id)) {
                $message = array(true, 'Proses Berhasil', 'Proses reset password berhasil.', '#content_table');
            }
            echo json_encode($message);
        }
    }

    public function pdf() {
        if ($this->access_right->otoritas('print', true)) {
            $this->load->library("custom_table");
            $this->load->helper('hpdf');

            $pdf = new hpdf('A4-L');

            $pdf->judul('DAFTAR USER');

            $table = new stdClass();
            $header[0] = array("NPP", 1, 1, "Nama", 1, 1, "Area", 1, 1, "Username", 1, 1, "Ket. Password", 1, 1, "Status Password", 1, 1, "Role", 1, 1, "Status", 1, 1);
            $table->header = $header;
            $table->align = array('nik' => 'center', 'username' => 'center', 'ket_password' => 'center', 'status_password' => 'center', 'status' => 'center');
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
            $sheet->setCellValue('A1', 'DAFTAR USER');
            $sheet->mergeCells('A1:H1');
            $sheet->getRowDimension(1)->setRowHeight(27);
            $sheet->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A1')->applyFromArray(array('font' => array('bold' => true, 'size' => 11)));

            // Set Lebar Kolom
            $sheet->getColumnDimension('A')->setWidth(17);
            $sheet->getColumnDimension('B')->setWidth(35);
            $sheet->getColumnDimension('C')->setWidth(25);
            $sheet->getColumnDimension('D')->setWidth(17);
            $sheet->getColumnDimension('E')->setWidth(17);
            $sheet->getColumnDimension('F')->setWidth(17);
            $sheet->getColumnDimension('G')->setWidth(33);
            $sheet->getColumnDimension('H')->setWidth(14);

            // Set Header Table
            $sheet->setCellValue('A2', 'NPP');
            $sheet->setCellValue('B2', 'Nama');
            $sheet->setCellValue('C2', 'Area');
            $sheet->setCellValue('D2', 'Username');
            $sheet->setCellValue('E2', 'Ket. Password');
            $sheet->setCellValue('F2', 'Status Password');
            $sheet->setCellValue('G2', 'Role');
            $sheet->setCellValue('H2', 'Status');
            $sheet->getStyle('A2:H2')->applyFromArray(array('font' => array('bold' => true), 'borders' => array('inside' => $defaultBorder, 'outline' => $defaultBorder)));
            $sheet->getStyle('A2:H2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(2, 2);

            // Set Content Table
            $data = $this->user_model->data_table_report();

            $start_row = 3;
            $idx = $start_row - 1;
            if ($data['total'] > 0) {
                foreach ($data['rows'] as $value) {
                    $idx++;
                    $sheet->setCellValueExplicit('A' . $idx, $value['nik'], PHPExcel_Cell_DataType::TYPE_STRING);
                    $sheet->setCellValue('B' . $idx, $value['nama']);
                    $sheet->setCellValue('C' . $idx, $value['nama_cabang']);
                    $sheet->setCellValueExplicit('D' . $idx, $value['username'], PHPExcel_Cell_DataType::TYPE_STRING);
                    $sheet->setCellValue('E' . $idx, $value['ket_password']);
                    $sheet->setCellValue('F' . $idx, $value['status_password']);
                    $sheet->setCellValue('G' . $idx, $value['grup_nama']);
                    $sheet->setCellValue('H' . $idx, $value['status']);
                }

                $sheet->getStyle('A' . $start_row . ':H' . $idx)->applyFromArray(array('borders' => array('inside' => $defaultBorder, 'outline' => $defaultBorder)));
                $sheet->getStyle('A' . $start_row . ':A' . $idx)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('D' . $start_row . ':F' . $idx)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('H' . $start_row . ':H' . $idx)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            } else {
                $sheet->setCellValue('A' . $start_row, 'Data tidak ditemukan');
                $sheet->mergeCells('A' . $start_row . ':H' . $start_row);
                $sheet->getStyle('A' . $start_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A' . $start_row . ':H' . $start_row)->applyFromArray(array('borders' => array('inside' => $defaultBorder, 'outline' => $defaultBorder)));
            }

            // Proses Generate Excel
            hexcel::simpan('daftar_user', $excel, 'Excel2007');
        }
    }

    public function change_password($data = '') {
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

}

/* End of file user.php */
    /* Location: ./application/controllers/user.php */