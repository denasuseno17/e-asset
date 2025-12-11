<?php

class menu extends CI_Controller {

    private $class_name;
    private $limit = 10;
    private $title = 'Menu Aplikasi';

    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        // Protection
        hprotection::login();
        $this->access_right->check();
        $this->access_right->otoritas('view', true);

        // Global Model
        $this->load->model($this->class_name . '_model');
        
    }

    public function index() {
        // Activity log
        $this->access_right->activity_logs('view', $this->title);

        $data['title'] = '<i class="icon-list"></i> ' . $this->title;
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');

        $data['button_group'] = array();
        if ($this->access_right->otoritas('add')) {
            $data['button_group'] = array(
                anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url($this->class_name . '/add')))
            );
        }

        $this->load->view('template', $data);
    }

    public function load() {
        $this->load->model('menu_group_model');
        $this->load->model('menu_model');

        $data['menu_group'] = $this->menu_group_model->get_data();
        $data['menu'] = $this->menu_model->parsing_data();
        $this->load->view($this->class_name . '/table', $data);
    }

    public function add($id = '') {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $this->load->model('menu_group_model');

            $title = 'Tambah Data';
            $data['form_action'] = $this->class_name . '/proses';
            $data['parent_source'] = base_url($this->class_name . '/get_parent');

            $data['menu_group_options'] = $this->menu_group_model->options();

            $data['id'] = $id;
            if ($id != '') {
                $title = 'Edit Data';

                $db = $this->menu_model->get_by_id($id);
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

    public function cek_redudance() {
        $id = $this->input->post('id');
       
        $nama = $this->input->post('nama_menu');
      
 
         $cond = array(
            'LOWER(nama_menu)' => trim(strtolower($nama)),
            
        );
 
        $data = $this->menu_model->get_data($cond);
        if ($data->num_rows() > 0) {
            $row = $data->row();
             //print_debug($row->predikat_id);
            if ($row->kd_menu != $id) {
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
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $this->form_validation->set_rules('nama_menu', 'Nama Menu', 'trim|required|callback_cek_redudance');
            //$this->form_validation->set_rules('url', 'URL', 'trim|required');
            $this->form_validation->set_rules('group_menu', 'Group Menu', 'required');

            if ($this->form_validation->run()) {
                $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                $id = $this->input->post('id');
                $parent = $this->input->post('parent');
                $data = array(
                    'kd_grup_menu' => $this->input->post('group_menu'),
                    'nama_menu' => $this->input->post('nama_menu'),
                    'deskripsi' => $this->input->post('deskripsi'),
                    'url' => $this->input->post('url'),
                    'menu_urutan' => $this->input->post('menu_urutan'),
                    'kd_parent' => !empty($parent) ? $parent : null
                );

                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */

                if ($id == '') {
                    if ($this->menu_model->create($data)) {
                        $insert_id = $this->session->userdata('insert_id');
                        $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', 'laod_table_menu()');
                    }
                } else {
                    if ($this->menu_model->update($data, $id)) {
                        $insert_id = $id;
                        $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', 'laod_table_menu()');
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
            if ($this->menu_model->delete($id)) {
                $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', 'laod_table_menu()');
            }
            echo json_encode($message);
        }
    }

    public function get_parent() {
        $kode = $this->input->post('kode');
        $selected = $this->input->post('selected');

        $options = array(null => 'NULL');

        if (!empty($kode)) {
            //$data = $this->menu_model->get_data(array('kd_grup_menu' => $kode, 'kd_parent' => null));
            $data = $this->menu_model->get_data(array('kd_grup_menu' => $kode));
            foreach ($data->result() as $value) {
                $options[$value->kd_menu] = $value->nama_menu;
            }
        }

        echo json_encode(hgenerator::array_to_option($options, $selected));
    }

}
