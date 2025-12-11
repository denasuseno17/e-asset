<?php

/**
 * Description of parameter
 *
 * @author Dena Agus Suseno
 */
class parameter extends CI_Controller {
    private $parameter = 'hr_app_parameter';
    public function __construct() {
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
        if ($this->access_right->otoritas('edit', true)) {
            $this->load->model('lokasi_kerja_model');
            $this->load->model('roles_model');
            $this->load->model('referensi_shift_model');
            $this->load->model('unit_kerja_model');
            $this->load->helper('hgenerator');
            //$data['page']           = $this->class_name . "/index";
//            $data['title']          = '<i class="icon-wrench"></i> Parameter Aplikasi';
//
//            $data['form_action']    = $this->class_name . "/proses";
//
//            $data['default']        = $this->parameter_model->get();
//            $data['loker_options']  = $this->lokasi_kerja_model->options();
//            $data['roles_options']  = $this->roles_model->options();
//            $data['unit_options']   = $this->unit_kerja_model->options();
//            $data['shift_options']  = $this->referensi_shift_model->options();
// 
             $data = array(
             'table'         => $this->parameter,
             'page'          => $this->class_name . "/index",
             'title'          => '<i class="icon-wrench"></i> Parameter Aplikasi', 
             'form_action'          =>$this->class_name . "/proses", 
             'loker_options'          => $this->lokasi_kerja_model->options(),                                     
             'roles_options'          =>$this->roles_model->options(),
             'unit_options'          => $this->unit_kerja_model->options(),
             'shift_options'          => $this->referensi_shift_model->options(),
             'thl_options' => hgenerator::st_active(),
             'default'  =>  $this->parameter_model->get()
            );           
            
			$this->access_right->activity_logs('view','Parameter Aplikasi');
            $this->load->view('template', $data);
        }
    }

    public function proses()
    {
        $this->load->model('parameter_model');
        $config  = $this->input->post('config');
        $this->form_validation->set_rules('config[client_name]', 'Nama Client', 'required');
        //print_debug($config);
        if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');
        
        if ((count($config) > 0) && (is_array($config))) {
            foreach ($config as $key => $value) {
                $data = array('param_value' => $value);
                //print_debug($data);
                $this->parameter_model->update($data, array('param_key'     => $key), $this->parameter);
            }
            $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '');

        }
        } else {
                $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }
        echo json_encode($message);
    }


    public function prosesv() {
        if ($this->access_right->otoritas('edit')) {
            $this->form_validation->set_rules('shift_normal', 'Shift Normal', 'required');
            $this->form_validation->set_rules('role_sdm', 'Role SDM', 'required');
            $this->form_validation->set_rules('unit_sdm', 'Unit SDM', 'required');
            $this->form_validation->set_rules('kantor_pusat', 'Kantor Pusat', 'required');
            $this->form_validation->set_rules('step_cuti', 'Step Cuti', 'required');
            $this->form_validation->set_rules('step_sakit', 'Step Sakit', 'required');
            $this->form_validation->set_rules('step_izin', 'Step Izin', 'required');
            $this->form_validation->set_rules('notifikasi_masa_training_habis', 'Notifikasi Masa Training habis', 'required');
            $this->form_validation->set_rules('admin_diklat', 'Admin Diklat', 'required');
            $this->form_validation->set_rules('notifikasi_batas_mbt', 'Notifikasi Batas MBT', 'required');
            $this->form_validation->set_rules('notifikasi_batas_mpn', 'Notifikasi Batas MPN', 'required');
            $this->form_validation->set_rules('notifikasi_kontrak_habis', 'Notifikasi Kontrak Habis', 'required');
            $this->form_validation->set_rules('koefisien_penilai_1', 'Koefisien Penilai Pertama', 'required');
            $this->form_validation->set_rules('koefisien_penilai_2', 'Koefisien Penilai Kedua', 'required');
            $this->form_validation->set_rules('client_name', 'Nama Klien', 'required');
            $this->form_validation->set_rules('division_name', 'Nama Divisi', 'required');            
            if ($this->form_validation->run()) {
                $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                $id                     = $this->input->post('id');
                $admin_diklat           = $this->input->post('admin_diklat');
				$explode_admin_diklat   = explode(' - ',$admin_diklat);

                $data = array(
                    'shift_normal'                      => $this->input->post('shift_normal'),
                    'role_sdm'                          => $this->input->post('role_sdm'),
                    'kantor_pusat'                      => $this->input->post('kantor_pusat'),
                    'step_cuti'                         => $this->input->post('step_cuti'),
                    'step_sakit'                        => $this->input->post('step_sakit'),
                    'step_izin'                         => $this->input->post('step_izin'),
                    'unit_sdm'                          => $this->input->post('unit_sdm'),
                    'notifikasi_masa_training_habis'    => $this->input->post('notifikasi_masa_training_habis'),
                    'admin_diklat'                      => $explode_admin_diklat[0],
                    'batas_umur_mbt'                    => $this->input->post('batas_mbt'),
                    'notifikasi_mbt'                    => $this->input->post('notifikasi_batas_mbt'),
                    'batas_umur_mpn'                    => $this->input->post('batas_mpn'),
                    'notifikasi_mpn'                    => $this->input->post('notifikasi_batas_mpn'),
                    'client_name'                    => $this->input->post('client_name'),
                    'division_name'                    => $this->input->post('division_name')
                );

                /*
                 * If   : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */

                if ($this->parameter_model->update($data, $id)) {
					$this->access_right->activity_logs('edit','Parameter Aplikasi');
                    $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table');
                }
            } else {
                $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
            }
            echo json_encode($message);
        }
    }

}

/* End of file parameter.php */
/* Location: ./application/models/parameter.php */