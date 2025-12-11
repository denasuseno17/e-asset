<?php

/**
 *  Created By      : Nisa
 *  
 *  Edited date     : Sept 12, 2014 09.27
 *  By              : Dena Agus Suseno <giruupika@gmail.com>
 *  
 *                    - Menghapus semua fungsi-fungsi yang tidak dibutuhkan (file seragam_dinas lama ada backupnya),
 *                      menambahkan fungsi baru sesuai dengan mekanisme proses pengumpulan seragam dinas yang baru.
 *                    - backup file seragam_dinas lama : './controler/seragam_dinas_ren_sept12_2014.php'
 * */
class seragam_dinas extends CI_Controller {

    private $pagesize = 10;

    # add
    private $class_name;
    private $limit = 10;
    private $is_sdm;
    private $unit_sdm;

    public function __construct() {
        # Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        # Protection
        hprotection::login();
        $this->access = $this->access_right->check();
        $this->access_right->otoritas('view', true);

        # Global Model
        $this->load->model('tools');
        $this->load->model('utility');
        $this->load->model('jabatan_model');
        $this->load->model('lokasi_kerja_model');
        $this->load->model('status_pegawai_model');
        $this->load->model('pegawai_model');
        $this->load->model('seragam_dinas_model');
        $this->load->model('ukuran_seragam_model');

        # variable
        $this->is_sdm = strtoupper($this->session->userdata('grup_pusat')) == 'T' ? TRUE : FALSE;
    }

    # Load halaman default (views/seragam_dinas/main.php)

    public function index() {
        $data['title'] = '<i class="icon-book"></i> Seragam Dinas';
        $data['page'] = $this->class_name . '/main';
        $data['data_source'] = base_url($this->class_name . '/load');

        $base_url = base_url() . $this->class_name;
        $base_url_images = base_url() . 'images';

        if ($this->access_right->otoritas('print')) {
            $data['print_group'] = array(
                anchor(null, '<img src="' . $base_url_images . '/doc_pdf.png" />', array('id' => 'button-print-pdf', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak Laporan ke PDF', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/pdf')),
                anchor(null, '<img src="' . $base_url_images . '/doc_excel.png" />', array('id' => 'button-print-excel', 'class' => 'btn outline pull-right', 'rel' => 'tooltip', 'title' => 'Cetak Laporan ke Excel', 'onclick' => 'do_print(this.id, \'#ffilter\')', 'data-source' => $base_url . '/excel'))
            );
        }

        # Variabel-variabel untuk filter data
        $data['jabatan_options'] = $this->jabatan_model->options('--Semua--');
        $data['options_lokasi_kerja'] = $this->lokasi_kerja_model->options_multiple('');
        $data['status_options'] = $this->status_pegawai_model->options('--Semua--');
        $data['pegawai_source'] = base_url('pegawai/search_pegawai');

        $this->load->view('template', $data);
    }

    # Load data dari database

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("NPP", 1, 1, "Nama", 1, 1, "Jabatan", 1, 1, "Area", 1, 1, "Status Kepegawaian", 1, 1, "Jenis Kelamin", 1, 1, "Tgl. Update", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('nik' => 'center', 'status' => 'center', 'gender' => 'center', 'action' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;
        $table->id = "t_seragam_dinas";
        $table->model = 'seragam_dinas_model->data_table_temp';

        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    # Menampilkan data detail ukuran seragam dinas pegawai

    public function detail($nik) {

        $data['pakaian_dinas'] = $this->seragam_dinas_model->get_data_jenis_seragam_pegawai($nik)->result();

        $this->load->view($this->class_name . '/detail_pakaian', $data);
    }

    # Menampilkan form popup add/edit data ukuran pakaian dinas

    public function form_update($nik) 
    {
        $data['title'] = "<i class='icon-edit'></i> Update Ukuran Seragam Dinas";
        $data['form_action'] = $this->class_name . '/proses_update';

        $data['pakaian_dinas'] = $this->seragam_dinas_model->get_data_ukuran_seragam_pegawai($nik)->result();
        // $data['pakaian_dinas'] = $this->seragam_dinas_model->get_data_jenis_seragam_pegawai($nik)->result();
        $data['nik'] = $nik;
        $opsi_ukuran_pakaian = array();

        $i = 0;
        foreach ($data['pakaian_dinas'] as $data_pakaian) {
            $i++;
            array_push($opsi_ukuran_pakaian, $this->ukuran_seragam_model->options_ukuran_seragam("--Pilih Ukuran--", "", $data_pakaian->id_jenis_seragam));
        }

        $data['opsi_ukuran_pakaian'] = $opsi_ukuran_pakaian;

        $this->load->view($this->class_name . '/form', $data);
    }

    # Memproses data yang di inputkan ke dalam form update ukuran seragam dinas
    # Data yang di parsing dari form yaitu : nik dan ukuran seragam

    public function proses_update() {
        $ukuran_seragam = $this->input->post('seragam');
        $i = 0;
        foreach ($this->seragam_dinas_model->get_data_jenis_seragam_pegawai($this->input->post('nik'))->result() as $ukuran_seragam_pegawai) {
            # Mengecek apakah terdapat record di database atas nik dan id_jenis_seragam
            // $condition['b.nik']                = $this->input->post('nik');
            // $condition['h.id_jenis_seragam']   = $ukuran_seragam_pegawai->id_jenis_seragam;

            $data_seragam = $this->seragam_dinas_model->get_seragam_dinas_by_nik_id_jenis_seragam($this->input->post('nik'), $ukuran_seragam_pegawai->id_jenis_seragam)->row();

            if (count($data_seragam) > 0) {
                # Data terdapat di database, proses berikutnya berarti update data
                $data = array("id_ukuran_seragam" => $ukuran_seragam[$i] == "" ? 0 : $ukuran_seragam[$i]);

                if ($this->seragam_dinas_model->edit_jenis_seragam($data, $data_seragam->id_seragam_dinas)) {
                    $message = array(true, 'Proses berhasil', 'Proses mengubah data berhasil.', '#content_table');
                } else {
                    $message = array(false, 'Proses gagal', 'Proses mengubah data gagal.', '');
                }
            } else {
                # Data tidak terdapat di database, proses berikutnya berarti tambah data
                $data = array("id_jenis_seragam" => $ukuran_seragam_pegawai->id_jenis_seragam,
                    "id_karyawan" => $this->input->post('nik'),
                    "id_ukuran_seragam" => $ukuran_seragam[$i]);

                if ($this->seragam_dinas_model->add_jenis_seragam($data)) {
                    $message = array(true, 'Proses berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                } else {
                    $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');
                }
            }

            $i++;
        }

        echo json_encode($message);
    }

    # Ukuran seragam dinas

    public function get_ukuran($kode = '') {
        $selected = $kode;
        $options = array(null => 'NULL');

        if (!empty($kode)) {
            $data = $this->ukuran_seragam_model->get_data_jenis_seragam_pegawai();

            foreach ($data->result() as $value) {
                $options[$value->id_ukuran_seragam] = $value->jenis_kelamin . ' - ' . $value->nama_ukuran_seragam;
            }
        }

        echo json_encode(hgenerator::array_to_option($options, $selected));
    }

    public function add($id = '') 
    {        
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $this->load->model('jenis_seragam_model');            
            $this->load->model('referensi_seragam_dinas_model');           
            
            $title                      = 'Tambah Data';
            $data['form_action']        = $this->class_name . '/proses';
            $data['parent_source']      = base_url($this->class_name . '/get_parent');
            $data['menu_group_options'] = $this->jenis_seragam_model->options();
            $nama_pengajuan             = $this->pegawai_model->get_pegawai_by_id($this->session_nik);

            if ($nama_pengajuan->num_rows() > 0) {
                $value                  = $nama_pengajuan->row();
                $data['nama_pengajuan'] = $value->nik . ' - ' . $value->nama . '-' . $value->gender;
            }

            $data['id'] = $id;
            if ($id != '') {
                $title                 = 'Edit Data';                
                $db                    = $this->jenis_seragam_model->get_by_id($id);

                if ($db->num_rows() > 0) {
                    $row             = $db->row();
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

    public function get_parent() {
        $kode = $this->input->post('kode');
        $selected = $this->input->post('selected');

        $options = array(null => 'NULL');
        $this->load->model('ukuran_seragam_model');
        if (!empty($kode)) {
            //$data = $this->ukuran_seragam_model->get_data(array('kd_grup_menu' => $kode, 'kd_parent' => null));
            $data = $this->ukuran_seragam_model->get_data(array('hr_ref_ukuran_seragam.id_jenis_seragam' => $kode));
            foreach ($data->result() as $value) {
                $options[$value->id_ukuran_seragam] = $value->jenis_kelamin . ' - ' . $value->nama_ukuran_seragam;
            }
        }

        echo json_encode(hgenerator::array_to_option($options, $selected));
    }

    public function proses() {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');
            $id = $this->input->post('id');
            $seragam = $this->input->post('ukuran_seragam');
            $nama_seragam = $this->input->post("nama_seragam");
            foreach ($nama_seragam as $key => $value) {
                $nama[$key] = $value;
                # code...
            }
            foreach ($seragam as $key => $value) {

                $this->form_validation->set_rules("ukuran_seragam[$key]", 'Ukuran Seragam ' . $nama[$key], 'trim|required');
                if ($this->form_validation->run()) {
                    $data = array(
                        'id_ukuran_seragam' => $value,
                        'id_karyawan' => $this->session_nik,
                        'id_jenis_seragam' => $key
                    );

                    /*
                     * If : $id == '', lakukan proses create data
                     * Else : lakukan proses update
                     */
                    $cek_data_seragam = $this->seragam_dinas_model->cek_data_seragam($this->session_nik, $key);
                    if ($cek_data_seragam->num_rows() > 0) {
                        $data_update = array(
                            'id_ukuran_seragam' => $value,
                        );
                        $where = array(
                            'id_karyawan' => $this->session_nik,
                            'id_jenis_seragam' => $key);
                        if ($this->seragam_dinas_model->update($data_update, $where)) {
                            $insert_id = $id;
                            $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', 'proses_pelatihan()');
                        }
                    } else {
                        if ($this->seragam_dinas_model->create($data)) {
                            $insert_id = $this->session->userdata('insert_id');
                            $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', 'proses_pelatihan()');
                        }
                    }
                } else {
                    $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
                }
                # code...
            }



            echo json_encode($message);
        } else {
            $this->access_right->redirect();
        }
    }

    public function __proses() {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $this->form_validation->set_rules('id_ukuran_seragam', 'Ukuran Seragam', 'trim|required');

            if ($this->form_validation->run()) {
                $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                $id = $this->input->post('id');
                $data = array(
                    'id_ukuran_seragam' => $this->input->post('id_ukuran_seragam'),
                    'id_karyawan' => $this->session_nik
                );

                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */

                if ($id == '') {
                    if ($this->seragam_dinas_model->create($data)) {
                        $insert_id = $this->session->userdata('insert_id');
                        $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', 'proses_pelatihan()');
                    }
                } else {
                    if ($this->seragam_dinas_model->update($data, $id)) {
                        $insert_id = $id;
                        $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', 'proses_pelatihan()');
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

    public function getdetail() {
        $id_seragam_dinas = $_POST['id'];
        $karyawan = $this->seragam_dinas_model->get_by_id2($id_seragam_dinas);
        $data['karyawan'] = $karyawan->result_array();
        $data['detail_seragam'] = $this->seragam_dinas_model->get_detail_seragam($id_seragam_dinas);

        $this->load->view('seragam_dinas/detail', $data);
    }

    public function count_array($array) {
        die();
        if (is_array($array) && count($array) > 0) {
            return true;
        } else {
            $this->form_validation->set_message('count_array', '%s tidak boleh kosong.');
            return false;
        }
    }

    public function excel() {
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
        $sheet->setCellValue('A1', 'DATA SERAGAM DINAS BPD KALTIM');
        $sheet->mergeCells('A1:E1');
        $sheet->getRowDimension(1)->setRowHeight(27);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1')->applyFromArray(array('font' => array('bold' => true, 'size' => 11)));


        $sheet->mergeCells('A2:E2');
        $sheet->getRowDimension(1)->setRowHeight(27);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A2')->applyFromArray(array('font' => array('bold' => true, 'size' => 11)));

        // Set Lebar Kolom
        $sheet->getColumnDimension('A')->setWidth(9.67);
        $sheet->getColumnDimension('B')->setWidth(22.17);
        $sheet->getColumnDimension('C')->setWidth(22.67);
        $sheet->getColumnDimension('D')->setWidth(22.67);
        $sheet->getColumnDimension('E')->setWidth(21.67);

        // Set Header Table
        $sheet->setCellValue('A4', 'No');
        $sheet->setCellValue('B4', 'Nama');
        $sheet->setCellValue('C4', 'Jenis Seragam');
        $sheet->setCellValue('D4', 'Jenis Kelamin');
        $sheet->setCellValue('E4', 'Ukuran Seragam');
        $sheet->getStyle('A4:E4')->applyFromArray(array('font' => array('bold' => true), 'borders' => array('inside' => $defaultBorder, 'outline' => $defaultBorder)));
        $sheet->getStyle('A4:E4')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(2, 2);


        // Set Content Table
        $data = $this->seragam_dinas_model->reporting();

        $no = 0;
        $j = $j_start = 5;

//        for ($j=0;$j<count($data);$j++){
        foreach ($data as $val) {
            $no++;

            $sheet->setCellValue('A' . ($j), $no);
            $sheet->setCellValue('B' . ($j), $val['nama']);
            $sheet->setCellValue('C' . ($j), $val['nama_jenis_seragam']);
            $sheet->setCellValue('D' . ($j), $val['jenis_kelamin']);
            $sheet->setCellValue('E' . ($j), $val['nama_ukuran_seragam']);

            $j++;
        }
        $sheet->getStyle('A' . ($j_start) . ':E' . ($j - 1))->applyFromArray(array('borders' => array('inside' => $defaultBorder, 'outline' => $defaultBorder)));
        $sheet->getStyle('A' . ($j_start) . ':E' . ($j - 1))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        // Proses Generate Excel
        hexcel::simpan('Seragam_dinas_report', $excel, 'Excel2007');
    }

    public function pdf() {
        $this->load->helper('hpdf');

        $pdf = new hpdf('A4-L');

        $judul = 'SERAGAM DINAS';
        /* $judul .= '<br/>PERIODE ';
          if (($_POST['tanggal_mulai'] <> '') && ($_POST['tanggal_berakhir'] <> '')){
          $judul .= $_POST['tanggal_mulai'].' s/d '.$_POST['tanggal_berakhir'];
          }
          else
          $judul .=' Seluruh Periode';
         */
        $pdf->judul($judul);

        $data = $this->seragam_dinas_model->reporting();


        $table = "<table border='1' class='table table-striped table-bordered table-hover datatable dataTable'>";
        $table .= "<thead><tr><th class='cell-first'>NO</th><th>NAMA</th><th>JENIS SERAGAM</th><th>JENIS KELAMIN</th><th>UKURAN</th></tr></thead>";
        $id_before = '';
        $no = 0;
        $jml = 1;
        $rowspan = 0;
        for ($j = 0; $j < count($data); $j++) {
            if ($data[$j]['jenis_kelamin'] == 'L') {
                $jenis_kelamin = 'Laki-laki';
            } else {
                $jenis_kelamin = 'Perempuan';
            }
            $no++;
            $rowspan = $data[$j]['count'];
            $id_diklat = $data[$j]['kd_diklat_dinas'];
            $table .="<tr>
			    <td>" . $no . "</td>
			    <td>" . $data[$j]['nama'] . "</td>
			    <td>" . $data[$j]['nama_jenis_seragam'] . "</td>
			    <td>" . $jenis_kelamin . "</td>
                <td>" . $data[$j]['nama_ukuran_seragam'] . "</td>";

            $table .="</tr>";
        }
        $table .= "</table>";
        $pdf->html($table);
        $pdf->cetak();
    }

    public function download() {
        $this->load->helper('download');
        $file = $_GET['file'];

        $attachment_path = $this->attachment_path;
        $file_path = $attachment_path . $file;

        if (file_exists($file_path)) {
            $data = file_get_contents($file_path);
            $name = $file;

            force_download($name, $data);
        } else {
            echo 'File tidak ditemukan.';
        }
    }

    public function addedit_pengajar() {

        $data['pengajar'] = $this->hr_diklat_dinas_model->get_by_id($_GET['id']);
        $data['pelatihan'] = $this->pelatihan_model->get_peserta_by_diklat($_GET['id']);
        $data['plth_awal'] = $data['pengajar'][0]['tanggal_awal'];
        $data['plth_akhir'] = $data['pengajar'][0]['tanggal_akhir'];

        //untuk popup
        $unit_kerja = $this->input->post('unit_kerja');
        $lokasi_kerja = $this->input->post('lokasi_kerja');
        $this->load->model('tools');
        $this->master_pegawai_model->limit = $this->pagesize;
        $this->master_pegawai_model->offset = 0;
        $data['numrec'] = $this->master_pegawai_model->count_pegawai();
        $data['data_last_cab'] = $this->tools->load_lokasi_spec($lokasi_kerja);
        $data['data_last_uk'] = $this->tools->load_unit_kerja_spec($unit_kerja);
        $data['nik_pegawai'] = $this->tools->load_nik_nama_pegawai();
        $data['data_pegawai'] = $this->master_pegawai_model->load_data_semua_pegawai_tanpa_paging();
        $data['level'] = $this->tools->get_level_pilih();
        $data['jabatan'] = $this->tools->get_jabatan_pilih();
        $data['data_unit_kerja'] = $this->tools->load_unit_kerja();
        $data['data_cabang'] = $this->tools->load_lokasi_kerja();

        $data['combo_unit_kerja'] = $this->tools->getComboUnitKerja_pilih();
        $data['combo_lokasi'] = $this->tools->getComboLokasi_pilih();

        $data['combo_tahun'] = $this->master_pegawai_model->getComboTahun();
        $data['combo_jenjang'] = $this->master_pegawai_model->getComboJenjang();
        $data['approve'] = $this->utility->cekApprove($this->session->userdata('user_id'), $this->session->userdata('id_menu'));
        //utk popup tutup disini

        $this->load->view('pengajuan_pelatihan/addedit_pengajar', $data);
    }

    function proses_addedit_pengajar() {
        $asal = $this->input->post('plth_tempat');
        $id = $this->input->post('diklat__id');
        $index = $this->input->post('id');


        if ($asal == 'Bukan Karyawan') {
            $nama = $this->input->post('nikpengajar_non');
        } else if ($asal == 'Karyawan') {
            $nama = $this->input->post('nikpeserta');
        }

        if (count($nama) > 0)
            $pengajar = implode("|", $nama);
        else
            $pengajar = $nama;


        $data = array(
            'kd_diklat_dinas' => $id,
            'teacher_type' => $asal,
            'teacher' => $pengajar
        );
        if ($asal == 'Bukan Karyawan') {
            $email_peserta = $this->input->post('emailpengajar');
            if (count($email_peserta) > 1)
                $email = implode("|", $email_peserta);
            else
                $email = $email_peserta;

            $data['teacher_email'] = $email;
        }
        else {
            $data['teacher_email'] = '';
        }

        if ($this->hr_diklat_dinas_model->update($data, $id)) {
            $message = array(true, 'Proses Berhasil', 'Proses pengubahan pengajar berhasil.', 'drildown("' . $id . '",true, "t_pelatihan")');
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }

        echo json_encode($message);
    }

    public function get_history() {

        $get_start = $this->pelatihan_model->get_start_history($_POST['id']);

        echo '<a href="#modal_start" role="button" data-toggle="modal" class="yellow btn">';
        echo $get_start['nama_jabatan'] . '<br>' . $get_start['nama_unit_kerja'];
        echo '</a>';

        echo '<div id="modal_start" class="modal hide toggle in" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="icon-remove"></i></button>
                <h3>Status Pengajuan</h3>
            </div>
            <div class="modal-body">
                <p>Diajukan Oleh : ' . $get_start['nama'] . '</p>
                <p>Waktu : ' . hgenerator::switch_tanggal($get_start['add_tanggal']) . '</p>
            </div>
            <div class="modal-footer">
                <a href="#" data-dismiss="modal" aria-hidden="true" class="btn blue">Tutup</a>
            </div>
        </div>';



        $get_next = $this->pelatihan_model->get_next_history($_POST['id']);
        if (count($get_next) > 0) {
            foreach ($get_next as $data) :

                echo ' <a href="#" class="more"><i class="icon-arrow-right"></i></a> ';
                if ($data['status'] == 'T') {
                    echo '<a href="#modal_next_' . $data['apr_pelatihan_id'] . '" role="button" data-toggle="modal" class="green btn">';
                }
                if ($data['status'] == 'F') {
                    echo '<a href="#modal_next_' . $data['apr_pelatihan_id'] . '" role="button" data-toggle="modal" class="orange btn">';
                }
                if ($data['status'] == '0') {
                    echo '<a href="#modal_next_' . $data['apr_pelatihan_id'] . '" role="button" data-toggle="modal" class="grey btn">';
                }
                echo $data['nama_jabatan'] . '<br>' . $data['nama_unit_kerja'] . '<br>' . $data['nama_cabang'];
                echo '</a>';


                echo '<div id="modal_next_' . $data['apr_pelatihan_id'] . '" class="modal hide toggle in" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="icon-remove"></i></button>
                <h3>Status Pengajuan</h3>
            </div>
            <div class="modal-body">
                <p>Status : ' . ($data['status'] == 'T' ? 'Disetujui' : ($data['status'] == 'F' ? 'Tidak disetujui' : 'Sedang diproses')) . '</p>';
                if ($data['status'] <> '0') {
                    echo '<p>Keterangan : ' . $data['keterangan'] . '</p>
                    <p>' . ($data['status'] == 'T' ? 'Disetujui' : ($data['status'] == 'F' ? 'Tidak disetujui' : 'Sedang diproses')) . ' oleh : ' . $data['nama'] . '</p>
                    <p>Waktu : ' . hgenerator::switch_tanggal($data['add_tanggal']) . '</p>';
                }
                echo '</div>
            <div class="modal-footer">
                <a href="#" data-dismiss="modal" aria-hidden="true" class="btn blue">Tutup</a>
            </div>
        </div>';


            endforeach;
        }
    }

    public function get_history_pelatihan() {

        $get_start = $this->hr_diklat_dinas_model->get_start_history($_POST['id']);
        echo '<a href="#modal_start2_' . $_POST['id'] . '" role="button" data-toggle="modal" class="yellow btn">';
        echo $get_start['nama_jabatan'] . '<br>' . $get_start['nama_unit_kerja'];
        echo '</a>';

        echo '<div id="modal_start2_' . $_POST['id'] . '" class="modal hide toggle in" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="icon-remove"></i></button>
                <h3>Status Pengajuan</h3>
            </div>
            <div class="modal-body">
                <p>Diajukan Oleh : ' . $get_start['nama'] . '</p>
                <p>Waktu : ' . hgenerator::switch_tanggal($get_start['add_tanggal']) . '</p>
            </div>
            <div class="modal-footer">
                <a href="#" data-dismiss="modal" aria-hidden="true" class="btn blue">Tutup</a>
            </div>
        </div>';



        $get_next = $this->hr_diklat_dinas_model->get_next_history($_POST['id']);
        if (count($get_next) > 0) {
            foreach ($get_next as $data) :

                echo ' <a href="#" class="more"><i class="icon-arrow-right"></i></a> ';
                if ($data['status'] == 'T') {
                    echo '<a href="#modal_next_' . $data['apr_diklat_dinas_id'] . '" role="button" data-toggle="modal" class="green btn">';
                }
                if ($data['status'] == 'F') {
                    echo '<a href="#modal_next_' . $data['apr_diklat_dinas_id'] . '" role="button" data-toggle="modal" class="orange btn">';
                }
                if ($data['status'] == '0') {
                    echo '<a href="#modal_next_' . $data['apr_diklat_dinas_id'] . '" role="button" data-toggle="modal" class="grey btn">';
                }
                echo $data['nama_jabatan'] . '<br>' . $data['nama_unit_kerja'] . '<br>' . $data['nama_cabang'];
                echo '</a>';


                echo '<div id="modal_next_' . $data['apr_diklat_dinas_id'] . '" class="modal hide toggle in" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="icon-remove"></i></button>
                <h3>Status Pengajuan</h3>
            </div>
            <div class="modal-body">
                <p>Status : ' . ($data['status'] == 'T' ? 'Disetujui' : ($data['status'] == 'F' ? 'Tidak disetujui' : 'Sedang diproses')) . '</p>';
                if ($data['status'] <> '0') {
                    echo '<p>Keterangan : ' . $data['keterangan'] . '</p>
                <p>' . ($data['status'] == 'T' ? 'Disetujui' : ($data['status'] == 'F' ? 'Tidak disetujui' : 'Sedang diproses')) . ' oleh : ' . $data['nama'] . '</p>
                <p>Waktu : ' . hgenerator::switch_tanggal($data['add_tanggal']) . '</p>';
                }
                echo '  </div>
                    <div class="modal-footer">
                        <a href="#" data-dismiss="modal" aria-hidden="true" class="btn blue">Tutup</a>
                    </div>
                </div>';

            endforeach;
        }
    }

    function geser_cuti($nik, $kd_cabang, $tgl_mulai_pelatihan, $tgl_akhir_pelatihan) {


        $c1 = array();
        $c1['a.nik'] = $nik;
        $c1["((a.tgl_mulai_cuti <= '$tgl_mulai_pelatihan' AND a.tgl_selesai_cuti >= '$tgl_mulai_pelatihan')
            OR (a.tgl_mulai_cuti <= '$tgl_akhir_pelatihan' AND a.tgl_selesai_cuti >= '$tgl_akhir_pelatihan')
            OR (a.tgl_mulai_cuti <= '$tgl_mulai_pelatihan' AND a.tgl_selesai_cuti >= '$tgl_akhir_pelatihan'))"] = null;

        // Cek sudah ada pengajuan atau belum
        $this->load->model('cuti_model');
        $cek_cuti = $this->cuti_model->get_data($c1);

        if ($cek_cuti->num_rows() > 0) {

            $tgl_mulai_pengajuan_cuti = $cek_cuti->row()->tgl_mulai_cuti;
            $tgl_akhir_pengajuan_cuti = $cek_cuti->row()->tgl_selesai_cuti;
            $status_pengajuan_cuti = $cek_cuti->row()->st_apr;

            if ($tgl_mulai_pengajuan_cuti > $tgl_mulai_pelatihan) {
                $mulai = $tgl_mulai_pengajuan_cuti;
            } else if ($tgl_mulai_pengajuan_cuti <= $tgl_mulai_pelatihan) {
                $mulai = $tgl_mulai_pelatihan;
            }

            if ($tgl_akhir_pengajuan_cuti > $tgl_akhir_pelatihan) {
                $akhir = $tgl_akhir_pengajuan_cuti;
                $akhir2 = $tgl_akhir_pelatihan;
            } else if ($tgl_akhir_pengajuan_cuti <= $tgl_akhir_pelatihan) {
                $akhir = $tgl_akhir_pelatihan;
                $akhir2 = $tgl_akhir_pengajuan_cuti;
            }

            $this->load->model('jatah_cuti_model');
            $jml_hrs_digeser = $this->jatah_cuti_model->get_lama_cuti($mulai, $akhir2);

            //$jml_hrs_digeser = hgenerator::datetime_diff('d',$akhir2, $mulai) + 1; 
            $tgl_cuti_baru = array();
            $ganti_cek = array();
            $ganti_cek[0] = date('Y-m-d', strtotime($akhir . ' +1 days'));

            for ($i = 0; $i < $jml_hrs_digeser; $i++) {

                $this->load->model('referensi_hari_model');
                $cek1 = $this->referensi_hari_model->check_day($ganti_cek[$i]);

                if ($cek1 == 'HK') {
                    $tgl_cuti_baru[$i] = $ganti_cek[$i];
                    $ganti_cek[$i + 1] = date('Y-m-d', strtotime($tgl_cuti_baru[$i] . ' +1 days'));
                } else if ($cek1 <> 'HK') {
                    $tgl_save = date('Y-m-d', strtotime($ganti_cek[$i] . ' +1 days'));

                    $x = 1;
                    $cek2 = 's';
                    while ($cek2 <> 'HK') {
                        if ($x == 1) {
                            $tgl_next[1] = $tgl_save;
                            $tgl_cek[1] = $tgl_next[1];
                        }

                        $cek2 = $this->referensi_hari_model->check_day(date('Y-m-d', strtotime($tgl_cek[$x])));
                        if ($cek2 <> 'HK') {
                            $tgl_cek[$x + 1] = date('Y-m-d', strtotime($tgl_next[$x] . ' +1 days'));
                            $x++;
                            $tgl_cuti_baru[$i] = '';
                        } else {
                            $tgl_cuti_baru[$i] = $tgl_cek[$x];
                        }
                    }
                }

                $ganti_cek[$i + 1] = date('Y-m-d', strtotime($tgl_cuti_baru[$i] . ' +1 days'));

                if ($status_pengajuan_cuti == 'T') {
                    $data_absensi = array(
                        'nik' => $nik,
                        'kd_cabang' => $kd_cabang,
                        'tgl_absensi' => $tgl_cuti_baru[$i],
                        'keterangan' => 3
                    );
                    //insert ke absensi
                    $this->absensi_model->create($data_absensi);
                }
            }

            //update hr_cuti
            $data = array('tgl_selesai_cuti' => $tgl_cuti_baru[$jml_hrs_digeser - 1], 'keterangan' => 'Ada pemindahan tanggal cuti karena mengikuti pelatihan pada tanggal ' . $tgl_mulai_pelatihan . ' s/d ' . $tgl_akhir_pelatihan);
            $this->cuti_model->update_biasa($data, $cek_cuti->row()->cuti_id);
        }
    }

    public function option_pelatihan() {
        echo json_encode(hgenerator::array_to_option($this->hr_diklat_dinas_model->options()));
    }

}
