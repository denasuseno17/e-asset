<?php

class kendaraan extends CI_Controller {

    private $class_name;
    private $limit = 10;
    private $limit_pro = 50;
    private $pagesize = 10;
    private $attachment_path;
    public $is_sdm;
    private $nik_session;
    private $bpkb_path;
    private $stnk_path;
    
    
    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);


        $this->db2 = $this->load->database('second', TRUE);
        // Protection
        hprotection::login();
        $this->access_right->check();
        $this->access = $this->access_right->check();

        $this->load->model('master_pegawai_model');
        $this->load->model('pengguna_model');
        $this->load->model('jenis_kendaraan_model');
        $this->load->model('merk_kendaraan_model');
        $this->load->model('type_kendaraan_model');
        $this->load->model('investor_model');
                
        $this->load->model('tools');
        $this->load->model('utility');

        
        $this->attachment_path = FCPATH . 'file/foto/';
        $this->bpkb_path = FCPATH . 'file/bpkb/';
        $this->stnk_path = FCPATH . 'file/stnk/';
        
        $this->is_sdm = $this->access_right->get_role('data') == 1 ? false : true;
        $this->nik_session = $this->session->userdata('nik_session');
    }



    function ambildatakendaraan(){
        
       //$kd_merk=$this->uri->segment(3);//$this->session->userdata('company'); 

        $this->db->query("delete FROM gt_kendaraan");

        $query = $this->db2->query("select a.nopol,a.nopol_ompang,b.nama_merk,c.nama_type,a.thnbuat,a.norangka,a.nomesin,a.add_tgl,a.nobpkb,
                d.nama_customer,a.warna,a.datestnk,a.silinder,a.sewa,a.datepajak,a.add_by,a.is_active,a.datekir,e.keterangan,
                a.tgl_beli,f.nama_jenis,i.nama_asuransi,a.no_analisa,a.foto,a.kend,a.harga_perolehan,
                g.nama_pemilik,h.nama_pengguna from gt_kendaraan a
                LEFT JOIN gt_merk b on a.merk=b.kd_merk 
                LEFT JOIN gt_type c on a.type=c.kd_type
                LEFT JOIN gt_customer d on a.kd_customer=d.kd_customer
				LEFT JOIN gt_status_kendaraan e on e.id_status_kendaraan=a.status_kendaraan
                LEFT JOIN gt_jenis f on f.jenis=a.jenis
				LEFT JOIN gt_milik g on g.kd_milik=a.milik
				LEFT JOIN gt_pengguna h on h.kd_pengguna=a.kd_pengguna
				LEFT JOIN gt_asuransi i on i.id_asuransi=a.kd_asuransi
                where a.is_active='t'  ORDER BY a.tgl_beli,a.kd_pengguna,a.kd_customer");

             $no=0;
             $kend='0';  
            foreach ($query->result() as $value) {
                $no++;
                $kend = $value->kend;
                //print_debug($kend);
                if($kend=='1'){
                    $jenkend='Roda 4';
                }else{
                    $jenkend='Roda 2';
                }
                
                $nopol = $value->nopol;
                $nopol_ompang = $value->nopol_ompang;
                $jenis = $value->nama_jenis;
                $merk= $value->nama_merk;
                $type = $value->nama_type;
                $warna= $value->warna;
                $silinder = $value->silinder;
                $thnbuat = $value->thnbuat;
                $kd_pengguna = $value->nama_pengguna;
                $milik = $value->nama_pemilik;
                $norangka = $value->norangka;
                $nomesin = $value->nomesin;
                $nobpkb = $value->nobpkb;  
                $datepajak = $value->datepajak;
                $datestnk = $value->datestnk;
                $foto = $value->foto;
                $add_tgl = $value->add_tgl;
                $add_by = $value->add_by;
                $is_active = $value->is_active;
                $kd_customer = $value->nama_customer;
                $kend = $jenkend;
                $sewa = $value->sewa;
                $tgl_beli = $value->tgl_beli;
                $datekir = $value->datekir;
                $status_kendaraan = $value->keterangan;
                $kd_asuransi = $value->nama_asuransi;
                $no_analisa = $value->no_analisa;
                $harga_perolehan = $value->harga_perolehan;




                
        	    $nmtabel_detail='gt_kendaraan';     
        		$data_detail = array(
        				'nopol' => $nopol,
        				'nopol_ompang' => $nopol_ompang,
                        'jenis' => $jenis,
                        'merk' => $merk,
                        'type' => $type,
                        'warna' => $warna, 
                        'silinder' => $silinder,                               
                        'thnbuat' => $thnbuat,
                        'kd_pengguna' => $kd_pengguna,
                        'milik' => $milik,
                        'norangka' => $norangka,
                        'nomesin' => $nomesin, 
                        'nobpkb' => $nobpkb,                               
                        'datepajak' => $datepajak,
                        'datestnk' => $datestnk,
                        'foto' => $foto, 
                        'add_tgl' => $add_tgl,                               
                        'add_by' => $add_by,                               
                        'is_active' => $is_active,
                        'kd_customer' => $kd_customer,
                        'kend' => $kend, 
                        'sewa' => $sewa,                               
                        'tgl_beli' => $tgl_beli,                               
                        'datekir' => $datekir,
                        'status_kendaraan' => $status_kendaraan,
                        'kd_asuransi' => $kd_asuransi, 
                        'no_analisa' => $no_analisa,
                        'harga_perolehan' => $harga_perolehan                               
            
        			);
        		$insert = $this->master_pegawai_model->create_pegawai($data_detail);
            }     
       
      
       echo json_encode(array("status" => TRUE));
    }


     public function search_kendaraan() {
        $this->load->model('master_pegawai_model');

        $query = $this->input->get('query');
        $query = str_replace("'","''",$query);
        $condition = array();
        $condition["LOWER(a.nopol) || ' - ' || LOWER(a.type)  ILIKE " . " '%" . strtolower($query) . "%'"] = null;
        //$condition["a.status_kerja='04'"] = null;
        $data = array();
        $source = $this->master_pegawai_model->get_data($condition, true);

        foreach ($source->result() as $value) {
            $data[] = array(
                'nopol' => $value->nopol                              
            );
        }

        echo json_encode($data);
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
				anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form(this.id)', 'data-source' => base_url('kendaraan/add_manual')))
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

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Foto", 1, 1,"No Polisi", 1, 1, "Jenis", 1, 1, "Pengguna", 1, 1, "Tahun Buat", 1, 1, "Tanggal Pembelian", 1, 1, "No Rangka", 1, 1, "No mesin", 1, 1, "No BPKB", 1, 1, "Tanggal Input", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('nopol' => 'center', 'aksi' => 'center', 'jenis' => 'center', 'pengguna' => 'center', 'thnbuat' => 'center', 'tgl_beli' => 'center', 'status_kerja' => 'left');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;
        $table->id = 'mytable';

        $table->model = 'master_pegawai_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);
        // echo $this->db->last_query();
        echo json_encode($data);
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
        //print_debug($kode);

            $db = $this->master_pegawai_model->get_by_id_detail($kode);
            if ($db->num_rows() > 0) {
                $row = $db->row();

                
                $data['default'] = $row;
            }
        }
        

        $data['title'] = '<i class="icon-zoom-in"></i> ' . $judul . ' Kendaraan';

        
        $data['page'] = $this->class_name . '/tambah_detail';
       

        
        
        $data['button_group'] = array(
            anchor(null, '<i class="icon-home"></i> Kembali', array('id' => 'button-add', 'class' => 'btn', 'onclick' => 'window.history.go(-1)'))
        );
      


        //$this->load->view('template', $data);
        $this->load->view($this->class_name . '/tambah_detail', $data);
    }

  

    public function detail($id = '') {
        if (empty($id))
            $id = $this->input->post('id');
        $this->tambah_detail($id);
    }

  

    public function edit($id) {
      
        // buat pemanggilan form edit
        $this->tambah(hprotection::text_decrypt($id));
    }


    public function tambah($id = '', $kode_nik = null) {
        //print_Debug($id);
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
            $condition['a.id_kendaraan'] = $kode;


            $db = $this->master_pegawai_model->data($condition)->get();

            if ($db->num_rows() > 0) {
                $row = $db->row();
             
                $data['default'] = $row;
            } else {
                hprotection::injection();
            }
        }
        $data['data_source_service'] = base_url($this->class_name . '/load_service'); //Keluarga

        //print_debug($kd_jabatan);
        $data['title'] = '<i class="icon-user"></i> ' . $judul . ' Profil Kendaraan';
        $data['title_service'] = '<i class="icon-user-md"></i> Data Service Kendaraan';
        $data['button_group'] = array(
            anchor('kendaraan', '<i class="icon-home"></i> Kembali', array('id' => 'button-add', 'class' => 'btn'))
        );

        $data['button_group_service'] = array(
            anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add-service', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id, \'#form-content-service\')', 'data-source' => base_url('service_kendaraan/form_service/0/' . $kode_nik)))
        );
        $data['jenis'] = $this->jenis_kendaraan_model->options();
        $data['merk'] = $this->merk_kendaraan_model->options();
        $data['type'] = $this->type_kendaraan_model->options();
        $data['pengguna'] = $this->pengguna_model->options();
        $data['investor'] = $this->investor_model->options();
        $data['page'] = $this->class_name . '/tambah';
        $data['form_action'] = $this->class_name . '/simpanManual';

        
        $this->load->view('template', $data);
    }
    
    
    // nambah data baru data pokok pegawai
    public function add_manual($id = '') {

        $title = 'Tambah Data Kendaraan';
        $data['form_action'] = $this->class_name . '/simpanManual';

        $data['id'] = $id;
        if ($id != '') {
            $title = 'Edit Data Kendaraan';

            $db = $this->master_pegawai_model->get_by_id($id);
            if ($db->num_rows() > 0) {
                $row = $db->row();
               
                $data['default'] = $row;
            }
        }

        $data['button_group'] = array(
            anchor('kendaraan', '<i class="icon-home"></i> Kembali', array('id' => 'button-add', 'class' => 'btn'))
        );


        $data['title'] = '<i class="icon-edit"></i> ' . $title;

          $data['jenis'] = $this->jenis_kendaraan_model->options();
        $data['merk'] = $this->merk_kendaraan_model->options();
        $data['type'] = $this->type_kendaraan_model->options();
        $data['pengguna'] = $this->pengguna_model->options();
        $data['investor'] = $this->investor_model->options();
        $data['type_source'] = base_url($this->class_name . '/get_type');

        $this->load->view($this->class_name . '/add_manual', $data);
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
 

  public function cek_nopol() {
        $id = $this->input->post('id');

        $kode = $this->input->post('txtnopol_hide');
        //print_debug($kode);
        //print_debug($kode);

        $cond = array(
            'a.nopol' => $kode
        );




        $cek = $this->master_pegawai_model->get_data_simple($cond);

        //print_debug($this->db->last_query());
        if ($cek->num_rows() > 0) {
            $kendaraan = $cek->row()->nopol;
            //print_debug($pegawai);
            if ($kode == $kendaraan) {
                return TRUE;
            } else {
                $this->form_validation->set_message('cek_nopol', '%s <b>' . $kode . '</b> sudah ada didatabase.');
                return FALSE;
            }
        } else {
            return TRUE;
        }
    }

    // function ini untuk mrnyimpan data pokok pegawai
    public function simpanManual() {
        $id = $this->input->post('id');

//print_debug($id);


        $this->form_validation->set_rules('txtnopol_hide', 'Nopol', 'required|callback_cek_nopol');
        //$this->form_validation->set_rules('nama', 'Nama', 'required|callback_cek_redudance');
        $this->form_validation->set_rules('jenis', 'Jenis Kendaraan', 'required');
        $this->form_validation->set_rules('merk', 'Merk Kendaraan', 'required');
        $this->form_validation->set_rules('type', 'Type Kendaraan', 'required');
       



        if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            /*
             * If : $id == '', lakukan proses create data
             * Else : lakukan proses update
             */

            $kode = $this->input->post('txtnopol_hide');
            $kode_nopol = str_replace(' ', '-', $kode);
            $insert_id = $kode;

            $red = base_url($this->class_name . '/tambah/' . $kode_nopol);

            if ($id == '') {
                if ($this->master_pegawai_model->tambah_kendaraan_baru_model_new()) {
                    $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', base_url('kendaraan'));
                    $this->access_right->activity_logs('add', 'Profil Pegawai');
                }
            } else {

                if ($this->master_pegawai_model->edit_kendaraan_model()) {

                    // Proses upload file
                    $file_element_name = 'dokumen_pendukung';
                    
                    $attachment_path = FCPATH . 'file/foto/';
                    $config['upload_path'] = $attachment_path;
                    $config['allowed_types'] = 'doc|docx|zip|rar|pdf|jpg|jpeg|png|gif';
                    $config['file_name'] = 'dok' . date('YmdHis') . '-' . rand(0, 9);

                    $this->load->library('upload');
                    $this->upload->initialize($config);

                    if ($this->upload->do_upload($file_element_name)) {
                        $data_upload = $this->upload->data();
                        $this->master_pegawai_model->simpan_dokumen_pendukung($data_upload, $insert_id);
                    } else {
                        //$message = array(false, 'Proses gagal', $this->upload->display_errors(), '');
                    }


                    $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', base_url('kendaraan'));
                    $this->access_right->activity_logs('edit', 'Profil Pegawai');
                }
            }

            // Proses upload foto
            $file_element_name = 'foto';

            # Mengupload file foto
            $this->upload_file('foto', $insert_id);



            # Mengupload file BPKB
            $this->upload_file('file_bpkb', $insert_id);


            # Mengupload file STNK
            $this->upload_file('file_stnk', $insert_id);
               

        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }
        echo json_encode($message);
    }


  public function upload_file($type_file, $nopol) {
        $file_location = '';
    
        switch ($type_file) {
            case 'foto':
                $file_location = $this->attachment_path;
                break;

            case 'file_bpkb':
                $file_location = $this->bpkb_path;
                break; 

            case 'file_stnk':
                $file_location = $this->stnk_path;
                break;
            
        }

        if (!empty($_FILES[$type_file]["name"]) && !empty($nopol)) {
            $attachment_path = $file_location;
            // print_Debug($attachment_path);
            $config['upload_path'] = $attachment_path;
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['file_name'] = $type_file . '-' . $nopol;
            //print_debug($type_file);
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

                    case 'file_bpkb':
                        $data_save = array(
                            'file_bpkb' => $data_upload['file_name']
                        );
                         break;
                    case 'file_stnk':
                        $data_save = array(
                            'file_stnk' => $data_upload['file_name']
                        );
                         break;

                
                }

                $pegawai_data = $this->master_pegawai_model->get_by_id($nopol);
                $pegawai = $pegawai_data->row();
               
                $file_path = $attachment_path . $pegawai->foto;
                $file_bpkb_path = $this->bpkb_path . $pegawai->file_bpkb;
                $file_stnk_path = $this->stnk_path . $pegawai->file_stnk;

                
                switch ($type_file) {
                    case 'foto':
                        if (file_exists($file_path) && !empty($pegawai->foto)) {
                            unlink($file_path);
                        }
                        break;


                    case 'file_bpkb':
                        if (file_exists($file_bpkb_path) && !empty($pegawai->file_bpkb)) {
                            unlink($file_bpkb_path);
                        }
                        break;
                    
                    case 'file_stnk':
                        if (file_exists($file_stnk_path) && !empty($pegawai->file_stnk)) {
                            unlink($file_stnk_path);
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
                //print_debug($data_save);
                $this->master_pegawai_model->save_foto($data_save, array('nopol' => $nopol));
                
                $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
            }

            @unlink($_FILES[$type_file]);
        }
    }


    public function foto($nik, $status) {
        $data_pegawai = $this->master_pegawai_model->get_by_id_detail($nik)->row();
    
        switch ($status) {
            case 'stnk':
                $data['foto'] = $data_pegawai->file_stnk;
                break;
            case 'bpkb':
                $data['foto'] = $data_pegawai->file_bpkb;
                break;
        
        }

        $data['status'] = $status;

        $this->load->view('master_pegawai_view/foto', $data);
    }



   //Load KELUARGA
    public function load_service($page = 0) {
        $this->load->model('service_kendaraan_model');
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Nopol", 1, 1, "Service", 1, 1, "Bengkel", 1, 1, "Keterangan", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = true;
        $table->id = "t_edit_service";

        $table->model = 'service_kendaraan_model->data_table';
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

            $pdf = new hpdf('A4-L');

            $pdf->judul('TABEL PEGAWAI');

     
            $table = new stdClass();
            $header[0] = array(
                "No", 1, 1,
                "Nopol", 1, 1,
                "Nopol Ompang", 1, 1,
                "Jenis", 1, 1,
                "Merk", 1, 1,
                "Type", 1, 1,
                "Warna", 1, 1,
                "Silinder", 1, 1,
                "Tahun Buat", 1, 1,
                "Tanggal Beli", 1, 1,
                "No Rangka", 1, 1,
                "No Mesin", 1, 1,
                "No BPKB", 1, 1,
                "Tanggal Berlaku Pajak", 1, 1,
                "Tanggal Berlaku STNK", 1, 1,
                "Pengguna", 1, 1,
                "Penempatan", 1, 1,
                "Milik", 1, 1,
                "Harga Sewa", 1, 1,
                "Harga Perolehan", 1, 1,
            );




            $table->header = $header;
            $table->align = array(
                //'nomor'                  => 'center',
                'Nopol'                  => 'center',
                'nopol_ompang'            => 'center',
                'merk'            => 'center',
                'type' => 'center',
                'warna'           => 'center',
                'silinder'            => 'center',
                'thnbuat'                 => 'center'
            );
            $table->style = "table";
            $table->numbering = false;
            $table->info_cell = false;
            $table->kolom = 20;

            $table->model = 'master_pegawai_model->data_table_internal';
            $data = $this->custom_table->generate($table);
            $pdf->kode_laporan('gaji');              
 


            
 
            
            

            //print_r($data) ;
            $pdf->html($data['table']);
            $pdf->cetak('HRM_TABEL_PEGAWAI_' . date('Ymdhis'));
        }
    }

    // Fungsi untuk mencetak Laporan Daftar Pegawai dalam bentuk EXCEL
    public function excel() {
        ini_set('max_execution_time', -1);
        
        if ($this->access_right->otoritas('print', true)) {
            $this->load->helper('hexcel');


//print_debug('a');
            
            $cell = new stdClass();

            $list_variable = array(
                'PERIODE' => '',
                'TANGGAL_CETAK' => hgenerator::switch_tanggal(date('Y-m-d'), 1)
            );

      
            $cell->list_variable = $list_variable;
            $cell->judul = 'TABEL PEGAWAI';
            $cell->kolom = 20;

            $cell->header[0] = array(
                'No.' => 7,
                "Nopol" => 13,
                "Nopol Ompang" => 20,
                "Jenis" => 20,
                "Merk" => 20,
                "Type" => 20, 
                "Warna" => 20,
                "Silinder" => 20,
                "Tahun Buat" => 20,
                "Tanggal Beli" => 20,
                "No Rangka" => 20,
                "No Mesin" => 20,
                "No BPKB" => 20,
                "Tanggal Berlaku Pajak " => 15,
                "Tanggal Berlaku STNK " => 15,
                "Pengguna " => 15,
                "Penempatan " => 15,
                "Milik" => 15,
                "Harga Sewa" => 15,
                "Harga Perolehan" => 15
            );

            $cell->align = array(
                //'nomor'                  => 'center',
                'Nopol'                  => 'center',
                'nopol_ompang'            => 'center',
                'merk'            => 'center',
                'type' => 'center',
                'warna'           => 'center',
                'silinder'            => 'center',
                'thnbuat'                 => 'center'
            );
            $cell->kode_laporan = 'gaji';
            
            $cell->data = $this->master_pegawai_model->data_table_internal();
            $cell->message = 'Data tidak ditemukan';




            hexcel::generate_table($cell, 'EASSET_TABEL_PEGAWAI_' . date('Ymdhis'), 'Excel2007');
        }
    }


 

    function cetak_detail_kendaraan($nopol) 
    {

          $query="SELECT * FROM gt_kendaraan
                WHERE id_kendaraan='$nopol'";
                
        $q=$this->db->query($query);
        $rec=$q->row();
        
        $foto = $rec->foto;
      
         if (!empty($foto)) {
            $foto = $rec->foto;
         }else{
            $foto = 'car.png';
         }
                    
                    
                    
            $cRet ='';
			$cRet .="<table width=\"100%\" border=\"0\" cellpadding=\"5\">
                      <tr valign=\"top\">
                        <td colspan=\"2\" align=\"center\"><h2>DATA KENDARAAN<br/><br/><br/><br/><h2></td>
                      </tr>
                        
                          <tr>
                            <td colspan=\"3\" align=\"center\"><img src=\"".base_url()."/file/kendaraan/tmp/$foto \"  height=\"146\" /></td>
                          </tr>
                          <tr>
                            <td width=\"20%\">Nopol</td>
                            <td width=\"1%\">:</td> <td width=\"79%\">".$rec->nopol."</td>
                          </tr>
                          <tr>
                            <td width=\"20%\">Nopol Ompang</td>
                            <td width=\"1%\">:</td> <td width=\"79%\">".$rec->nopol_ompang."</td>
                          </tr>

                          <tr>
                            <td valign=\"top\">Jenis</td>
                            <td valign=\"top\">:</td><td> $rec->jenis</td>
                          </tr>
                          <tr>
                            <td>Merk</td>
                            <td>:</td><td> $rec->merk</td>
                          </tr>
                          <tr>
                            <td>Type</td>
                            <td>:</td><td> $rec->type</td>
                          </tr>
                          <tr>
                            <td valign=\"top\">Warna</td>
                            <td valign=\"top\">:</td><td valign=\"top\"> $rec->warna</td>
                          </tr>
                          <tr>
                            <td>Silinder</td>
                            <td>:</td><td> $rec->silinder</td>
                          </tr>
                          <tr>
                            <td>Tahun Buat</td>
                            <td>:</td><td> $rec->thnbuat</td>
                          </tr>
                          <tr>
                            <td valign=\"top\">Tanggal Beli</td>
                            <td valign=\"top\">:</td><td>$rec->tgl_beli</td>
                          </tr>

                          <tr>
                            <td width=\"34%\" valign=\"top\">No Rangka</td>
                            <td valign=\"top\">:</td><td width=\"66%\"> $rec->norangka</td>
                          </tr>
                          <tr>
                            <td>No Mesin</td>
                            <td>:</td><td> $rec->nomesin</td>
                          </tr>
                          <tr>
                            <td>No BPKB</td>
                            <td>:</td><td> $rec->nobpkb</td>
                          </tr>
                          <tr>
                            <td>Tgl Berlaku Pajak</td>
                            <td>:</td><td>$rec->datepajak</td>
                          </tr>
                          <tr>
                            <td>Tgl Berlaku STNK</td>
                            <td>:</td><td>$rec->datestnk</td>
                          </tr>
                          <tr>
                            <td>Pengguna</td>
                            <td>:</td><td> $rec->kd_pengguna</td>
                          </tr>

                          <tr>
                            <td>Penempatan</td>
                            <td>:</td><td> $rec->kd_customer</td>
                          </tr>
                          <tr>
                            <td>Milik</td>
                            <td>:</td><td> $rec->milik</td>
                          </tr>
                          <tr>
                            <td>Harga Sewa</td>
                            <td>:</td><td>".number_format($rec->sewa)."  </td>
                          </tr>
";
                          

			$cRet .='</TABLE>';

         $data['page'] = $this->class_name . '/hrm'; 	         
         $data['prev']= $cRet; 
         $this->_mpdf('',$cRet,'5','10',5,'0');
    }


    function _mpdf($judul='',$isi='',$lMargin=10,$rMargin=10,$font=12,$orientasi='') {
        
        ini_set("memory_limit","512M");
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
        
        //$this->mpdf->SetHeader('SIMAKDA||');
        $jam = date("H:i:s");
        //$this->mpdf->SetFooter('Printed on @ {DATE j-m-Y H:i:s} |Simakda| Page {PAGENO} of {nb}');
        $this->mpdf->SetFooter('Printed on @e-asset_artdeco {DATE j-m-Y H:i:s} |Halaman {PAGENO} / {nb}| ');
        
        $this->mpdf->AddPage($orientasi);
        
        if (!empty($judul)) $this->mpdf->writeHTML($judul);
        $this->mpdf->writeHTML($isi);
         
        $this->mpdf->Output();
    }

  


  






   


   
   
  

  

    function send_mail() {
        $this->master_pegawai_model->sendmail();
    }

 

    public function import() {
        if ($this->access_right->otoritas('import', true)) {
            $data['form_action'] = $this->class_name . '/proses_import_new';
            $data['title'] = '<i class="icon-cloud-upload"></i> Import Data';

            $this->load->view($this->class_name . '/import', $data);
        }
    }

    public function proses_import_new() {
        if ($this->access_right->otoritas('import', true)) {
            $this->form_validation->set_rules('attachment', 'File Import', 'callback_check_file[attachment]');
            $apr_by = $this->session->userdata('nik_session');
            
            if ($this->form_validation->run()) {

                // Proses upload file
                $file_element_name = 'attachment';
                $attachment_path = FCPATH . 'file/temp/';
                $config['upload_path'] = $attachment_path;
                $config['allowed_types'] = 'xls|xlsx';
                $config['file_name'] = 'import-kendaraan-1' . date('YmdHis') . '-' . rand(0, 9);
                
                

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
                    $this->load->model('master_pegawai_model');
           
                    // Tampung data Kendaraan
                    $this->db->query("delete FROM gt_kendaraan");
                    for ($i = 7; $i <= $height; $i++) {
                         //****DATA POKOK Kendaraan
                        $nopol = $sheet->getCell('A' . $i)->getValue();
                        $nopol_ompang = $sheet->getCell('B' . $i)->getValue();
                        $jenis = $sheet->getCell('C' . $i)->getValue();
                        $merk = $sheet->getCell('D' . $i)->getValue();
                        $type = $sheet->getCell('E' . $i)->getValue();
                        $warna = $sheet->getCell('F' . $i)->getValue();
                        $silinder = $sheet->getCell('G' . $i)->getValue();
                        $thnbuat = $sheet->getCell('H' . $i)->getValue();
                        $tglbeli = $sheet->getCell('I' . $i)->getValue();
                        $norangka = $sheet->getCell('J' . $i)->getValue();
                        $nomesin = $sheet->getCell('K' . $i)->getValue();
                        $nobpkb = $sheet->getCell('L' . $i)->getValue();
                        $datepajak = $sheet->getCell('M' . $i)->getValue();                        
                        $datestnk = $sheet->getCell('N' . $i)->getValue();
                        $pengguna = $sheet->getCell('O' . $i)->getValue();
                        $milik = $sheet->getCell('P' . $i)->getValue();
                        $sewa = $sheet->getCell('Q' . $i)->getValue();
                        $perolehan = $sheet->getCell('R' . $i)->getValue();
                        $id_kendaraan = $sheet->getCell('S' . $i)->getValue();                       
                        $kend = $sheet->getCell('T' . $i)->getValue();
                        //****END DATA POKOK PEGAWAI
                        
                 

                     
                         
                        $data_pegawai = $this->master_pegawai_model->get_data(array('a.nopol' => $nopol));
                            if ($data_pegawai->num_rows() > 0) {
              				
                            
                            $params = array(
        					'nopol' => $nopol,
        					'nopol_ompang' => $nopol_ompang,
                            'jenis' => $jenis,
                            'merk' => $merk,
                            'type' => $type,
                            'warna' => $warna,
                            'silinder' => $silinder,
                            'thnbuat' => $thnbuat,
                            'tgl_beli' => $tglbeli,
                            'norangka' => $norangka,
                            'nomesin' => $nomesin,
                            'nobpkb' => $nobpkb,
                            'datepajak' => date('Y-m-d', strtotime($datepajak)),
                            'datestnk' => date('Y-m-d', strtotime($datestnk)),
                            'kd_pengguna' => $pengguna,
                            'milik'=>$milik,
                            'sewa'=>$sewa,
                            'harga_perolehan'=>$perolehan,
                            'add_tgl' => date('d-m-Y H:i:s'),
                            'add_by' => $apr_by,
                            'kend' => $kend,
                            'is_active' => 't'
        					);
        				$this->db->where('id_kendaraan', $id_kendaraan);
        				$this->db->update('gt_kendaraan', $params);

                            
                            }else{
                             $params = array(
        					'nopol' => $nopol,
        					'nopol_ompang' => $nopol_ompang,
                            'jenis' => $jenis,
                            'merk' => $merk,
                            'type' => $type,
                            'warna' => $warna,
                            'silinder' => $silinder,
                            'thnbuat' => $thnbuat,
                            'tgl_beli' => $tglbeli,
                            'norangka' => $norangka,
                            'nomesin' => $nomesin,
                            'nobpkb' => $nobpkb,
                            'datepajak' => date('Y-m-d', strtotime($datepajak)),
                            'datestnk' => date('Y-m-d', strtotime($datestnk)),
                            'kd_pengguna' => $pengguna,
                            'milik'=>$milik,
                            'sewa'=>$sewa,
                            'harga_perolehan'=>$perolehan,
                            'add_tgl' => date('d-m-Y H:i:s'),
                            'add_by' => $apr_by,
                            'kend' => $kend,
                            'is_active' => 't'
        					);
				        $this->db->insert('gt_kendaraan', $params);    


        				    

                        }
                       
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

    public function format_import() {
        if ($this->access_right->otoritas('import', true)) {
            $this->load->helper('download');
            $data = file_get_contents(FCPATH . 'file/temp/format_import_kendaraan.xls'); // Read the file's contents
            $name = 'format_import_kendaraan.xls';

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


    public function delete_kendaraan($id)
    {
     
        if ($this->access_right->otoritas('delete', true))
        {
		$message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');

        if ($this->master_pegawai_model->delete($id)) {
            $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
        }
        echo json_encode($message);

        }
    }

        public function export() {
            //print_debug('masuk kesni');
        $this->load->library('excel');
		$this->excel->setActiveSheetIndex(0);
		$this->excel->getActiveSheet()->setTitle('format_import_kendaraan');
        $this->excel->getActiveSheet()->getSheetView()->setZoomScale(70);  

        
        $condition = array();
        $txtcari = $this->input->post('txtcari');
        $txtcari             =  str_replace("'","''",$txtcari);
        $select_wilayah = $this->input->post('select_wilayah');
        $select_merk = $this->input->post('select_merk');
        $txtthnbuat = $this->input->post('txtthnbuat');


        
        
        
        if (!empty($txtcari)) {
            $condition["(a.nopol || ' - ' || lower(a.type)  ILIKE " . " '%" . strtolower($txtcari) . "%' OR a.nopol_ompang ILIKE  '%" . strtolower($txtcari) . "%' OR a.norangka ILIKE  '%" . strtolower($txtcari) . "%' OR a.nomesin ILIKE  '%" . strtolower($txtcari) . "%')"]  = null;


        }

        if (!empty($txtthnbuat)) {
            $condition["a.thnbuat  ILIKE " . " '%" . strtolower($txtthnbuat) . "%'"]  = null;


        }


        if (!empty($select_wilayah)) {

                $condition["a.kd_wilayah"] = $select_wilayah;
        }


        if (!empty($select_merk)) {
            $condition["a.merk  ILIKE " . " '%" . strtolower($select_merk) . "%'"]  = null;


        }


        //print_debug($condition);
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
        $this->excel->getActiveSheet()->getStyle('A6:S6')->applyFromArray($styleHeader);
        
        //$this->excel->getActiveSheet()->getStyle('A1:A4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A6:T6')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
 		$this->excel->getActiveSheet()->getStyle('A6:T6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $this->excel->getActiveSheet()->getStyle('A6:T6')->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
        $this->excel->getActiveSheet()->getStyle('A6:T6')->getAlignment()->setWrapText(true);
 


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
        $this->excel->getActiveSheet()->getColumnDimension('T')->setWidth(15);

 //if ($this->form_validation->run()) {
 
//        $pengguna = $this->db->query("select nama_pengguna from hr_pengguna where kd_pengguna='$select_wilayah'");
//        $nm_pengguna=$pengguna->row()->nama_pengguna;  
//
        $this->excel->getActiveSheet()->setCellValue('A1', 'Format Import Kendaraan ');        
        $this->excel->getActiveSheet()->setCellValue('A3', 'PT. ARTDECO SEJAHTERA ABADI');
     


        $this->excel->getActiveSheet()->setCellValue('A6', 'NOPOL');
        $this->excel->getActiveSheet()->setCellValue('B6', 'NOPOL OMPANG');
        $this->excel->getActiveSheet()->setCellValue('C6', 'JENIS');
        $this->excel->getActiveSheet()->setCellValue('D6', 'MERK');
        $this->excel->getActiveSheet()->setCellValue('E6', 'TYPE');
        $this->excel->getActiveSheet()->setCellValue('F6', 'WARNA');
        $this->excel->getActiveSheet()->setCellValue('G6', 'SILINDER');
        $this->excel->getActiveSheet()->setCellValue('H6', 'TAHUN BUAT');
        $this->excel->getActiveSheet()->setCellValue('I6', 'TANGGAL BELI');
        $this->excel->getActiveSheet()->setCellValue('J6', 'NO RANGKA');
        $this->excel->getActiveSheet()->setCellValue('K6', 'NO MESIN');
        $this->excel->getActiveSheet()->setCellValue('L6', 'NO BPKB');
        $this->excel->getActiveSheet()->setCellValue('M6', 'TANGGAL BERLAKU PAJAK');
        $this->excel->getActiveSheet()->setCellValue('N6', 'TANGGAL BERLAKU STNK');
        $this->excel->getActiveSheet()->setCellValue('O6', 'PENGGUNA');
        $this->excel->getActiveSheet()->setCellValue('P6', 'MILIK');
        $this->excel->getActiveSheet()->setCellValue('Q6', 'HARGA SEWA');
        $this->excel->getActiveSheet()->setCellValue('R6', 'HARGA PEROLEHAN');
        $this->excel->getActiveSheet()->setCellValue('S6', 'ID KENDARAAN');
        $this->excel->getActiveSheet()->setCellValue('T6', 'RODA KENDARAAN');
        
        $this->db->select("a.*");
        $this->db->from('gt_kendaraan a');
        $this->db->where_condition($condition);
        $this->db->order_by('a.id_kendaraan','asc');
        $hasil =$this->db->get();
        $no=1;
        $row=7;

        foreach ($hasil->result() as $item)
        { 
           $nopol= $item->nopol;


           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'T'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
       	   $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'T'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'T'.$row)->getAlignment()->setWrapText(true);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'T'.$row)->applyFromArray($styleIsi);
           $this->excel->getActiveSheet()->getStyle('A'.$row.':'.'T'.$row)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
           //$this->excel->getActiveSheet()->getStyle('Z'.$row.':'.'AD'.$row)->setCellValueExplicit('A1', '1234', PHPExcel_Cell_DataType::TYPE_STRING);
           
           $this->excel->getActiveSheet()->setCellValue('A'.$row, $nopol);
           $this->excel->getActiveSheet()->setCellValue('B'.$row, $item->nopol_ompang);
           $this->excel->getActiveSheet()->setCellValue('C'.$row, $item->jenis);
           $this->excel->getActiveSheet()->setCellValue('D'.$row, $item->merk);
           $this->excel->getActiveSheet()->setCellValue('E'.$row, $item->type);
           $this->excel->getActiveSheet()->setCellValue('F'.$row, $item->warna);
           $this->excel->getActiveSheet()->setCellValue('G'.$row, $item->silinder);
           $this->excel->getActiveSheet()->setCellValue('H'.$row, $item->thnbuat);
           $this->excel->getActiveSheet()->setCellValue('I'.$row, $item->tgl_beli);
           $this->excel->getActiveSheet()->setCellValueExplicit('J'.$row, $item->norangka, PHPExcel_Cell_DataType::TYPE_STRING);
           $this->excel->getActiveSheet()->setCellValueExplicit('K'.$row, $item->nomesin, PHPExcel_Cell_DataType::TYPE_STRING);
           $this->excel->getActiveSheet()->setCellValue('L'.$row, $item->nobpkb);
           $this->excel->getActiveSheet()->setCellValue('M'.$row, $item->datepajak);
           $this->excel->getActiveSheet()->setCellValue('N'.$row, $item->datestnk); 
           $this->excel->getActiveSheet()->setCellValue('O'.$row, $item->kd_pengguna);
           $this->excel->getActiveSheet()->setCellValue('P'.$row, $item->milik); 
           $this->excel->getActiveSheet()->setCellValue('Q'.$row, $item->sewa);
           $this->excel->getActiveSheet()->setCellValue('R'.$row, $item->harga_perolehan);
           $this->excel->getActiveSheet()->setCellValue('S'.$row, $item->id_kendaraan);                      
           $this->excel->getActiveSheet()->setCellValue('T'.$row, $item->kend);
            
               $no++;
        	$row++;

                            
        }


        
      
        $filename='format_export_kendaraan.xls';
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