<?php

class sppd extends CI_Controller {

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
        $this->access_right->activity_logs('view', 'Tunjangan SPPD');

        $data['title'] = '<i class="icon-home"></i> Tunjangan SPPD';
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
        
        $data['options_lokasi_kerja'] = $this->pengguna_model->options_lokasi();
        $data['pegawai_source'] = base_url('pegawai/search_pegawai');
        
        $data['button_group'] = array();
        if ($this->access_right->otoritas('add')) {
            $data['button_group'] = array(
                anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('sppd/add')))
            );
        }

        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("NPP", 1, 1, "Nama", 1, 1, "Jabatan", 1, 1, "Area", 1, 1, "Nilai (Rp)", 1, 1, "Tanggal Dibuat", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('nik' => 'center', 'nilai' => 'right', 'tanggal_berlaku' => 'center', 'tanggal_akhir' => 'center', 'status' => 'left', 'aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->id = 'mytable';
        $table->model = 'sppd_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    
    public function add($id = '') {
        if ($this->access_right->otoritas('add')) {
            $this->load->model('lokasi_kerja_model');
            $this->load->model('pengguna_model');

             $data['pegawai_source'] = base_url('pegawai/search_pegawai');

            $title = 'Tambah Data ';
            $data['form_action'] = $this->class_name . '/proses';
            $data['is_sdm'] = TRUE;
            $data['lokasikerja_options'] = $this->pengguna_model->options_pengguna('--Semua--');

            $data['id'] = $id;
            if ($id != '') {
                $title = 'Edit Data ';

                $db = $this->sppd_model->get_by_id($id);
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
            $dplk_all = $this->input->post('dplk_all');
            
            $this->form_validation->set_message('matches', '%s tidak lengkap');
            if($dplk_all=='1'){
            $this->form_validation->set_rules('wilayah', 'Pengguna', 'required');
            }else{
            $this->form_validation->set_rules('nama', 'NPP & Nama', 'trim|required|matches[temp_nama]');    
            }

            $this->form_validation->set_rules('nik', 'Data Pegawai', 'callback_cek_redudance');
            $this->form_validation->set_rules('nilai', 'Nilai', 'required');

            if ($this->form_validation->run()) {
                $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                $id = $this->input->post('id');
                $nilai = $this->input->post('nilai');
                if ((!empty($nilai)) && (substr_count($nilai, '.') > 0))
                    $nilai = hgenerator::switch_number($this->input->post('nilai'));
                if ((!empty($nilai)) && ($nilai == '0,00'))
                    $nilai = 0;
                
                $nik = $this->input->post('nik');
                $kd_jabatan = $this->input->post('kd_jabatan');
                $kd_pengguna = $this->input->post('kd_pengguna');
                $kd_wilayah = $this->input->post('wilayah');
                 $status = $this->input->post('status');
                
                


 
                if($dplk_all=='1'){
           $this->db->query("delete FROM hr_tunj_sppd WHERE kd_pengguna = '$kd_wilayah'");
           $query = $this->db->query("select a.nik,a.kd_wilayah,a.kd_cabang,a.kd_cabang_penempatan,a.kd_jabatan from hr_pegawai a 
                 left join hr_pegawai_detail b on a.nik=b.nik
                left join hr_ref_jabatan e on e.kd_jabatan=a.kd_jabatan
                 where a.nik<>'administrator' and kd_wilayah='$kd_wilayah' and a.status_aktif='t'");
                
      
                 
            foreach ($query->result() as $value) {
                $nik = $value->nik;
                $kd_wilayah = $value->kd_wilayah;
                $kd_cabang = $value->kd_cabang;
                $kd_cabang_penempatan = $value->kd_cabang_penempatan;
                $kd_jabatan = $value->kd_jabatan;
               



                 $data_dplk = array(
                    'nik' => $nik,
                    'kd_jabatan' => $kd_jabatan,
                    'kd_pengguna' => $kd_wilayah,
                    'kd_cabang' => $kd_cabang,
                    'kd_cabang_penempatan' => $kd_cabang_penempatan,
                    'tanggal_berlaku' => hgenerator::switch_tanggal($this->input->post('tanggal_berlaku')),
                    'nilai' => $nilai,
                    'status' => $status,
                );


            $this->db->insert('hr_tunj_sppd', $data_dplk);
            $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');

            }



                }else{

                


                
                $data = array(
                    'nik' => $nik,
                    'kd_jabatan' => $kd_jabatan,
                    'kd_pengguna' => $kd_pengguna,
                    'kd_cabang' => $this->input->post('kd_cabang'),
                    'kd_cabang_penempatan' => $this->input->post('kd_cabang_penempatan'),
                    'tanggal_berlaku' => hgenerator::switch_tanggal($this->input->post('tanggal_berlaku')),
                    'nilai' => $nilai,
                    'status' => $status,

                );


                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */

                if ($id == '') {
                    if ($this->sppd_model->create($data)) {
                        $id = (int) $this->sppd_model->last_id;                       
                        
                        $this->access_right->activity_logs('add', 'Tunjangan SPPD');
                        $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                    }
                } else {
                    if ($this->sppd_model->update($data, $id)) {

                        $this->access_right->activity_logs('edit', 'Tunjangan SPPD');
                        $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table');
                    }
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

    public function cek_redudance($kd_jabatan) {
        $id = $this->input->post('id');
        $data = $this->sppd_model->get_data(array('a.nik' => $kd_jabatan, 'a.status' => 't'));
        if ($data->num_rows() > 0) {
            $row = $data->row();
            if ($row->ref_tunj_sppd_id != $id) {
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
            if ($this->sppd_model->delete($id)) {
                $this->access_right->activity_logs('delete', 'Referensi Tunjangan SPPD');
                $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
            }
            echo json_encode($message);
        } else {
            $this->access_right->redirect();
        }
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
            $db = $this->sppd_model->get_by_id_detail($kode);
            if ($db->num_rows() > 0) {
                $row = $db->row();
                $data['default'] = $row;
                $data['detail'] = $this->sppd_model->get_detail_view($row->ref_tunj_sppd_id);
            }
        }
        $base_url = base_url() . $this->class_name;
        $base_url_images = base_url() . 'images';

        $data['page'] = $this->class_name . '/tampil_detail';
        $this->load->view($this->class_name . '/tampil_detail', $data);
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

}
