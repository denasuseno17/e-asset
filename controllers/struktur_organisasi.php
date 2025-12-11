<?php

/**
 * Description of Struktur Organisasi
 *
 * @author Dena Agus Suseno -  edited : Dena Agus Suseno
 */
class struktur_organisasi extends CI_Controller {

    private $class_name;
    private $limit = 10;

    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        // Protection
        hprotection::login();

        // Global Model
	   $this->load->model('lokasi_kerja_model');
        $this->load->model('permintaan_sdm_model');
    }

    public function index() {
        if (empty($id))
            $id = $this->input->post('id');
        
        
        $this->load->model('jabatan_unit_kerja_model');
            
    	//untuk option di filter
    	$data['lokasi_options'] = $this->lokasi_kerja_model->options_by_user();
    	$data['tahun_options'] = $this->jabatan_unit_kerja_model->options_tahun('');

        $data['title'] = '<i class="icon-bar-chart"></i> Struktur Organisasi';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');

        $data['button_group'] = array(
                //anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url($this->class_name . '/add')))
        );
        $this->access_right->activity_logs('view', 'Struktur Organisasi');
        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->model('lokasi_kerja_model');
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Nama Lokasi", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = true;

        $table->model = 'lokasi_kerja_model->data_table_struktur';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function unit_kerja($id = '') {
        $this->load->model('lokasi_unit_kerja_model');

        $data['id'] = str_replace('-', ' ', $id);

        $db = $this->lokasi_unit_kerja_model->get_by_id($id);
        if ($db->num_rows() > 0) {
            $row = $db->row();
            $data['default'] = $row;
        }

        $data['title'] = '<i class="icon-zoom-in"></i> Detail Unit Kerja';

        $data['page'] = $this->class_name . '/unit_kerja';
        $data['form_action'] = $this->class_name . '/simpanManual';

        $data['data_source_unitkerja'] = base_url('lokasi_unit_kerja/load_unitkerja');

        $data['button_group'] = array(
            anchor(null, '<i class="icon-home"></i> Kembali', array('id' => 'button-add', 'class' => 'btn', 'onclick' => 'window.history.go(-1)'))
        );

        $this->load->view('template', $data);
    }

    public function unit($id) {
        $this->unit_kerja($id);
    }

    public function struktur($id = '', $tahun = '') {
        $this->load->model('lokasi_kerja_model');

        $data['id'] = str_replace('-', ' ', $id);

        $db = $this->lokasi_kerja_model->get_by_id($id);
        if ($db->num_rows() > 0) {
            $row = $db->row();
            $nama = $row->nama_cabang;
        }

        $data['title'] = '<i class="icon-zoom-in"></i> Detail Struktur Organisasi di ' . $nama;

        $data['page'] = $this->class_name . '/struktur';
        $data['data_source_struktur'] = base_url() . $this->class_name . '/orgdiagram/' . $id . '/' . $tahun;

        $data['button_group'] = array(
            anchor(null, '<i class="icon-home"></i> Kembali', array('id' => 'button-add', 'class' => 'btn', 'onclick' => 'window.history.go(-1)'))
        );

        $this->load->view('template', $data);
    }

    public function struk($id,$tahun = '') {
        $this->struktur($id, $tahun);
    }

    public function orgdiagram($id = '', $tahun = '') {
        $org = array();

        $this->load->model('jabatan_unit_kerja_model');
        $this->load->model('master_pegawai_model');
        $list = $this->jabatan_unit_kerja_model->get_data(array("a.kd_cabang" => $id , "a.tanggal_berakhir is null" => null , " extract(year from a.tanggal_berlaku) = '" .$tahun . "'" => null));

        foreach ($list->result() as $value) {

            $total = $this->master_pegawai_model->get_count(array('a.kd_cabang' => $id, 'a.kd_unit_kerja' => $value->kd_unit_kerja, 'a.kd_jabatan' => $value->kd_jabatan,
                                                                  " extract(year from a.tanggal_pengangkatan) <= '" .$tahun . "'" => null, " a.status_kerja <> '15' and  a.status_kerja <> '16'" => null));
            $kuota = $this->permintaan_sdm_model->get_data(array('a.tahun' => $tahun, 'a.kd_cabang' => $id, 'a.kd_unit_kerja' => $value->kd_unit_kerja, 'a.kd_jabatan' => $value->kd_jabatan));
            if ($kuota->num_rows() > 0) {
                $val_kuota = $kuota->row()->jumlah_rekrutmen;
            }
            else{
                $val_kuota = '0';
            }
            
            $warna = '';
            if ($value->kuota != $total) {
                $warna = 'color:red';
            }

            $org[] = array(
                'id' => $value->id_mapping_role,
                'parent' => $value->id_mapping_role == $value->parent ? null : $value->parent,
                'title' => $value->nama_unit_kerja,
                'description' => $value->nama_jabatan,
                'kuota' => "<span style='$warna'>Kuota: " . $val_kuota . "</span>",
                'total' => "<span style='$warna'>Pegawai: " . $total . "</span>"
            );
        }

        echo json_encode($org);
    }

    private $data_maping = array();

    public function view_child_maping() {
        $is_sdm = $this->session->userdata('is_sdm');
        $user_nik = $this->session->userdata('nik_session');

        $list_pegawai = array();
        
        $this->load->model('jabatan_unit_kerja_model');
        $this->load->model('master_pegawai_model');
                
        $maping_id = $this->session->userdata('id_mapping_role'); // Atasan
        $this->get_child_maping($maping_id);
        
        // Melooping hasil get_child_maping untuk mencari data pegawai
        foreach ($this->data_maping as $value) {
            
            $nama = $this->master_pegawai_model->get_data_peserta($value);
            foreach ($nama->result() as $pegawai) {
                $id = $data->nik;
                $list_pegawai[] = array(
                    'nik' => $data->nik,
                );
            }
            

        }
        print_r($list_pegawai);
    }

    public function get_child_maping($maping_id) {
        $list = $this->jabatan_unit_kerja_model->get_data(array('a.parent' => $maping_id));
        if ($list->num_rows() > 0) {
            foreach ($list->result() as $row) {
                $this->data_maping[] = array(
                    'id_mapping_role' => $row->id_mapping_role,
                    'a.kd_cabang' => $row->kd_cabang,
                    'a.kd_unit_kerja' => $row->kd_unit_kerja,
                    'a.kd_jabatan' => $row->kd_jabatan
                );
                $this->get_child_maping($row->id_mapping_role);
            }
        }
    }

}
