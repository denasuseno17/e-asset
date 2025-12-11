<?php

/* 	author : Dena Agus Suseno 
  last edited : 14.12.03 - 23.45
 */

class jabatan_unit_kerja extends CI_Controller {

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
    }

    public function index() {
	$this->access_right->activity_logs('view','Pemetaan Jabatan Unit Kerja');

        $data['title'] = '<i class="icon-home"></i> Pemetaan Jabatan Unit Kerja';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');

	//untuk option di filter
	$data['posisi_options'] = $this->jabatan_unit_kerja_model->options_posisi();
	$data['unit_options'] = $this->jabatan_unit_kerja_model->options_unit();
	$data['lokasi_options'] = $this->jabatan_unit_kerja_model->options_lokasi();
        
        $data['button_group'] = array();
        if ($this->access_right->otoritas('add')) {
            $data['button_group'] = array(
                anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('jabatan_unit_kerja/add')))
            );
        }
        
        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Area", 1, 1, "Nama Unit Kerja", 1, 1, "Nama Jabatan", 1, 1, "Masa Berlaku", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('masa_berlaku' => 'center','aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";

        $table->model = 'jabatan_unit_kerja_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {
        if ($this->access_right->otoritas('add')) {
            $this->load->model('lokasi_kerja_model');
            $this->load->model('referensi_jabatan_model');
    
            $data['lokasikerja_options'] = $this->lokasi_kerja_model->options();
            $data['unitkerja_options'] = array('' => '--Pilih Unit Kerja--'); //$this->unit_kerja_model->options();
            $data['jabatan_options'] = $this->referensi_jabatan_model->options();
            $data['parent_options'] = $this->jabatan_unit_kerja_model->options();
    
            $data['unitkerja_source'] = base_url($this->class_name . '/get_unitkerja');
    
            $title = 'Tambah Data Jabatan Unit Kerja';
            $data['form_action'] = $this->class_name . '/proses';
    
            $data['id'] = $id;
            if ($id != '') {
                $title = 'Edit Data Jabatan Unit Kerja';
    
                $db = $this->jabatan_unit_kerja_model->get_by_id($id);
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
            $akhir_berlaku = $this->input->post('tanggal_berakhir');
            
            $this->form_validation->set_rules('kd_cabang', 'Nama Cabang', 'required');
            $this->form_validation->set_rules('kd_unit_kerja', 'Nama Unit Kerja', 'required');
            $this->form_validation->set_rules('kd_jabatan', 'Nama Jabatan', 'required');
            $this->form_validation->set_rules('tanggal_berlaku', 'Tanggal Berlaku', 'required');
    
            if ($this->form_validation->run()) {
                $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');
    
                $id = $this->input->post('id');
    
                $data = array(
                    'kd_cabang' => $this->input->post('kd_cabang'),
                    'kd_unit_kerja' => $this->input->post('kd_unit_kerja'),
                    'kd_jabatan' => $this->input->post('kd_jabatan'),
                    'tanggal_berlaku' => hgenerator::switch_tanggal($this->input->post('tanggal_berlaku')),
                );
                if ($akhir_berlaku != ''){
                    $data['tanggal_berakhir'] = hgenerator::switch_tanggal($akhir_berlaku);
                }
                else{
                    $data['tanggal_berakhir'] = null;
                }
                
                $parent_id = $this->input->post('parent');
                if (!empty($parent_id)) {
                    $data['parent'] = $parent_id;
                }
    
                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */
    
                if ($id == '') {
                    if ($this->jabatan_unit_kerja_model->create($data)) {
                        $this->access_right->activity_logs('add','Pemetaan Jabatan Unit Kerja');
                        $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                    }
                } else {
                    if ($this->jabatan_unit_kerja_model->update($data, $id)) {
                        $this->access_right->activity_logs('edit','Pemetaan Jabatan Unit Kerja');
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
            if ($this->jabatan_unit_kerja_model->delete($id)) {
                $this->access_right->activity_logs('delete','Pemetaan Jabatan Unit Kerja');
                $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
            }
            echo json_encode($message);
        } else {
            $this->access_right->redirect();
        }
    }

    public function get_unitkerja() {
        $this->load->model('lokasi_unit_kerja_model');
        $kode = $this->input->post('kode');
        $selected = $this->input->post('selected');

        $options = array(null => '--Pilih Unit--');

        if (!empty($kode)) {
            $data = $this->lokasi_unit_kerja_model->get_data(array('a.kd_cabang' => $kode));
            foreach ($data->result() as $value) {
                $options[$value->kd_unit_kerja] = ' [' . $value->kd_unit_kerja . '] ' . $value->nama_unit_kerja;
            }
        }

        echo json_encode(hgenerator::array_to_option($options, $selected));
    }

    
    
}
