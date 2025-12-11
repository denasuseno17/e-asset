<?php

/* 	author : Dena Agus Suseno 
  last edited : 12.12.03 - 16.29
 */

class single_salary_bpjs extends CI_Controller {

    private $class_name;
    private $limit = 10;

    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        // Protection
        hprotection::login();

        /* Otoritas */
        $this->access_right->check();
        $this->access_right->otoritas('view', true);

        // Global Model
        $this->load->model($this->class_name . '_model');
         $this->load->model('grade_model');
        $this->load->model('level_grade_model');
        $this->load->model('jabatan_level_model');
    }

    public function index() {
        $data['title'] = '<i class="icon-signal"></i> Master Range Salary BPJS';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');

		$data['load_option_grade'] = base_url($this->class_name.'/option');	
		$data['load_option_nama_jabatan'] = base_url($this->class_name.'/option_jabatan_level');
        $data['load_option_level_grade'] = base_url($this->class_name.'/option_level_grade');
		/* Otoritas Tombol tambah */
		if ($this->access_right->otoritas('add')) {
			$data['button_group'] = array(
				anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('single_salary_bpjs/add')))
			);
        }
		/*-----------------------*/
        $data['namagrade_options'] = $this->grade_model->options('--Semua--');
        $data['namajabatan_options'] = $this->jabatan_level_model->options_jabatan('--Semua--');
        $data['namalevel_grade_options'] = $this->level_grade_model->options_level_grade('--Semua--');

		/* INSERT LOG */
		$this->access_right->activity_logs('view','Master Grade');
        /* END OF INSERT LOG */
		$this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Nama Level Jabatan", 1, 1, "Level Grade", 1, 1, "Grade", 1, 1, "Level Salary", 1, 1, "Plafond", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('level' => 'center', 'aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";

        $table->model = $this->class_name . '_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {
        if (($this->access_right->otoritas('add')) || ($this->access_right->otoritas('edit'))) {
            $this->load->model('grade_model');
            $this->load->model('jabatan_level_model');

            $data['namagrade_options'] = $this->level_grade_model->options_grade('--Semua--');
            $data['grade_options'] = $this->grade_model->options();
            $data['jabatan_options'] = $this->jabatan_level_model->options_jabatan();
            $data['levelgrade_source'] = base_url('jabatan_level/get_levelgrade');         
            $data['lvljabatan_options'] = $this->jabatan_level_model->options_jabatan();
            $data['leveljabatan_source'] = base_url('range_single_salary/get_leveljabatan');  

            $title = 'Tambah Data Range Salary BPJS';
            $data['form_action'] = $this->class_name . '/proses';

            $data['id'] = $id;
            if ($id != '') {
                $title = 'Edit Data Level Jabatan';

                $db = $this->single_salary_bpjs_model->get_by_id($id);
                if ($db->num_rows() > 0) 
                {
                    $row                = $db->row();
                    $data['default']    = $row;
                }
            }

            $data['title'] = '<i class="icon-edit"></i> ' . $title;

            $this->load->view($this->class_name . '/form', $data);
        } else {
            $this->access_right->redirect();
        }
    }

    public function edit($id) {
        $this->access_right->otoritas('edit', true);
        $this->add($id);
    }

    public function cek_redudance() {
        $id = $this->input->post('id');
       
        $nama = $this->input->post('nama_level_jabatan');
      
 
         $cond = array(
            'a.nama_level_jabatan' => $nama,
            
        );
 
        $data = $this->jabatan_level_model->get_data($cond);
        if ($data->num_rows() > 0) {
            $row = $data->row();
             //print_debug($row->predikat_id);
            if ($row->kd_level_jabatan != $id) {
                $this->form_validation->set_message('cek_redudance', '%s sudah ada.');
                return FALSE;
            } else {
                return TRUE;
            }
        } else {
            return TRUE;
        }
    }

    public function proses() {

        $this->form_validation->set_rules('kd_level_jabatan', 'Level Jabatan', 'required');
        $this->form_validation->set_rules('kd_level_salary', 'Level Salary', 'required');
        $this->form_validation->set_rules('plafond', 'Plafond', 'required');

        if ($this->form_validation->run()) {
            $id         = $this->input->post('id');
            $message    = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $condition['a.kd_level_jabatan']    = $this->input->post('kd_level_jabatan');
            $condition['a.kd_level_salary']    = $this->input->post('kd_level_salary');
           // $condition['a.plafond']    = hgenerator::switch_number($this->input->post('plafond'));
                        
            if ($id != '')
                $condition['a.kd_gaji_pokok <>'] = $id;
                //print_debug($condition);

            if(count($this->single_salary_bpjs_model->get_data($condition)->result()) == 0)
            {                
                $data = array(
                    'kd_grade'      => $this->input->post('kd_grade'),
                    'kd_level_grade'      => $this->input->post('kd_level_grade'),
                    'kd_level_jabatan'      => $this->input->post('kd_level_jabatan'),
                    'kd_level_salary'    => $this->input->post('kd_level_salary'),
                    'plafond' => hgenerator::switch_number($this->input->post('plafond'))
                );

                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */

                if ($id == '') {
                    if ($this->single_salary_bpjs_model->create($data)) {
                        $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', 'refresh_filter()');
                        /* INSERT LOG */
                        $this->access_right->activity_logs('add', 'Master Pangkat Jabatan');
                        /* END OF INSERT LOG */
                    }
                } else {
                    if ($this->single_salary_bpjs_model->update($data, $id)) {
                        $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', 'refresh_filter()');
                        /* INSERT LOG */
                        $this->access_right->activity_logs('edit', 'Master Pangkat Jabatan');
                        /* END OF INSERT LOG */
                    }
                }
            }
            else
            {
                $message = array(false, 'Terjadi Kesalahan', 'Data Pangkat Jabatan yang anda masukkan sudah ada di database', '');
            }
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }
        echo json_encode($message);
    }

    public function delete($id) {
        $this->access_right->otoritas('delete', true);
        $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
        if ($this->single_salary_bpjs_model->delete($id)) {
            $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', 'refresh_filter()');
            /* INSERT LOG */
            $this->access_right->activity_logs('delete', 'MasterPangkat Jabatan');
            /* END OF INSERT LOG */
        }
        echo json_encode($message);
    }

    function option_level_grade() {
        $this->load->model('level_grade_model');
        echo json_encode(hgenerator::array_to_option($this->level_grade_model->options_grade('--Semua--')));
    }

    function option_jabatan_level() {
        $this->load->model('jabatan_level_model');
        echo json_encode(hgenerator::array_to_option($this->jabatan_level_model->options_jabatan('--Semua--')));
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

}
