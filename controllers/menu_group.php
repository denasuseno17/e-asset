<?php

/**
 * Description of menu_group
 *
 * @author Dena Agus Suseno
 */
class menu_group extends CI_Controller {

    private $class_name;
    private $limit = 10;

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
        $data['title'] = '<i class="icon-tasks"></i> Grup Menu';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');

        $data['button_group'] = array();
        if ($this->access_right->otoritas('view')) {
            $data['button_group'][] = anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url($this->class_name . '/add')));
        }
        $data['options_menu_group'] = $this->menu_group_model->options('--Semua--');
        $data['load_option_menu_group'] = base_url($this->class_name.'/options_menu_group');   
        $this->load->view('template', $data);
        $this->access_right->activity_logs('view', 'Grup Menu');
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Icon", 1, 1, "Nama Group", 1, 1, "Urutan", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('action' => 'center', 'icon' => 'center', 'urutan' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";

        $table->model = $this->class_name . '_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $title = 'Tambah Data';
            $data['form_action'] = $this->class_name . '/proses';

            $data['id'] = $id;
            if ($id != '') {
                $title = 'Edit Data';

                $db = $this->menu_group_model->get_by_id($id);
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
      
        $nama = $this->input->post('nama');
      
 
         $cond = array(
            'LOWER(nama_grup_menu)' => trim(strtolower($nama)),
            
        );
 
        $data = $this->menu_group_model->get_data($cond);
        if ($data->num_rows() > 0) {
            $row = $data->row();
             //print_debug($row->predikat_id);
            if ($row->kd_grup_menu != $id) {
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
            $this->form_validation->set_rules('nama', 'Nama Grup', 'required|callback_cek_redudance');

            if ($this->form_validation->run()) {
                $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                $id = $this->input->post('id');

                $data = array(
                    'nama_grup_menu' => $this->input->post('nama'),
                    'urutan' => $this->input->post('urutan'),
                    'icon' => $this->input->post('icon')
                );

                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */

                if ($id == '') {
                    if ($this->menu_group_model->create($data)) {
                        $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', 'refresh_filter()');
                    }
                } else {
                    if ($this->menu_group_model->update($data, $id)) {
                        $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', 'refresh_filter()');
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
            if ($this->menu_group_model->delete($id)) {
                $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', 'refresh_filter()');
            }
            echo json_encode($message);
        }
    }
    public function options_menu_group(){
        $this->load->model('menu_group_model');
        echo json_encode(hgenerator::array_to_option($this->menu_group_model->options('--Semua--')));
    }

}

/* End of file menu_group.php */
/* Location: ./application/controllers/menu_group.php */