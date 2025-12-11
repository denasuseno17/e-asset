<?php

class roles extends CI_Controller {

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
        $this->attachment_path = FCPATH . 'file/sop/';

        // Global Model
        $this->load->model($this->class_name . '_model');
    }

    function index() {
        $data['title'] = '<i class="icon-check"></i> Manajemen Role';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');
        $data['data_source_approve'] = base_url($this->class_name . '/load_apporve');

        $data['button_group'] = array();
        if ($this->access_right->otoritas('add')) {
            $data['button_group'][] = anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form(this.id)', 'data-source' => base_url($this->class_name . '/add')));
        }

        $this->access_right->activity_logs('view', 'Manajemen Role');
        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Nama Role", 1, 1, "Deskripsi", 1, 1, "Dokumen SOP", 1, 1, "Grup Admin ?", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('nik' => 'center', 'tanggal' => 'center', 'menu_urutan' => 'center', 'action' => 'center', 'grup_pusat' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = true;

        $table->model = $this->class_name . '_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $this->load->model('menu_group_model');
            $this->load->model('menu_model');

            $title = 'Tambah Data';
            $data['form_action'] = $this->class_name . '/proses';

            $data['menu_group'] = $this->menu_group_model->get_data();
            $data['menu'] = $this->menu_model->parsing_data();

            $data['id'] = $id;
            $data['roles'] = array(
                'is_view' => array(), 'is_add' => array(), 'is_edit' => array(), 'is_delete' => array(), 'is_approve' => array(), 'is_import' => array(), 'is_print' => array()
            );
            if ($id != '') {
                $title = 'Edit Data';

                $db = $this->roles_model->get_by_id($id);
                $roles = $this->roles_model->parsing_roles(array('grup_id' => $id));
                if ($db->num_rows() > 0) {
                    $row = $db->row();
                    $data['default'] = $row;
                    $data['roles'] = $roles;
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
            $this->form_validation->set_rules('nama_role', 'Nama Role', 'trim|required');

            if ($this->form_validation->run()) {
                $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                $id = $this->input->post('id');
                $grup_pusat = $this->input->post('grup_pusat');
                $data = array(
                    'grup_nama' => $this->input->post('nama_role'),
                    'grup_deskripsi' => $this->input->post('deskripsi'),
                    'grup_pusat' => !empty($grup_pusat) ? $grup_pusat : 'f',
                    'otoritas_menu_view' => $this->input->post('otoritas_menu_view'),
                    'otoritas_menu_add' => $this->input->post('otoritas_menu_add'),
                    'otoritas_menu_edit' => $this->input->post('otoritas_menu_edit'),
                    'otoritas_menu_delete' => $this->input->post('otoritas_menu_delete'),
                    'otoritas_menu_approve' => $this->input->post('otoritas_menu_approve'),
                    'otoritas_menu_export' => $this->input->post('otoritas_menu_export'),
                    'otoritas_menu_print' => $this->input->post('otoritas_menu_print'),
                    'otoritas_menu_otordata' => $this->input->post('otoritas_menu_otordata')
                );

 
                # print_debug(count($this->input->post('otoritas_menu_view')));

                // Proses upload file
                $file_element_name = 'attachment';
               
                if (!empty($_FILES[$file_element_name]["name"])) {
                    $attachment_path = $this->attachment_path;
                    //print_debug($attachment_path);
                    $config['upload_path'] = $attachment_path;
                    $config['allowed_types'] = 'gif|jpg|jpeg|png|pdf|doc|docx|ppt|pptx|txt|xls|xlsx|rar|zip';
                    $config['file_name'] = 'attachment-' . date('YmdHis');

                    $this->load->library('upload');
                    $this->upload->initialize($config);

                    if ($this->upload->do_upload($file_element_name)) {
                        $data_upload = $this->upload->data();
                        $data['sop_file'] = $data_upload['file_name'];
                        
                        $data['sop_name'] = $data_upload['client_name'];

                        if ($id != '') {
                            $this->delete_attachment($id);
                        }
                    }
                    @unlink($_FILES[$file_element_name]);
                }

                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */

                if ($id == '') {
                    if ($this->roles_model->create($data)) {
                        $insert_id = $this->session->userdata('insert_id');
                        $this->access_right->activity_logs('add', 'Manajemen Role');
                        $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                    }
                } else {
                    if ($this->roles_model->update($data, $id)) {
                        $insert_id = $id;
                        $this->access_right->activity_logs('edit', 'Manajemen Role');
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

    public function delete_attachment($insert_id) {
        $attachment_path = $this->attachment_path;
        if (!empty($insert_id)) {
            foreach ($this->roles_model->get_data(array('grup_id' => $insert_id))->result() as $row) {
                if (!empty($row->sop_file)) {
                    $file_path = $attachment_path . $row->sop_file;
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                }
            }
        }
    }

    public function delete($id) {
        if ($this->access_right->otoritas('delete', true)) {
            $message = array(false, 'Proses gagal', 'Proses hapus data gagal.', '');
            if ($this->roles_model->cek_roles($id)) {
             if ($this->roles_model->delete($id)) {
                    $this->delete_attachment($id);
                    $this->access_right->activity_logs('delete', 'Manajemen Role');
                    $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
                }                

            }else{
            $message = array(false, 'Proses gagal', 'Roles tidak bisa dihapus karena sedang digunakan oleh user.', '#content_table');

            }    
            echo json_encode($message);
        }
    }



}

/* End of file roles.php */
/* Location: ./application/controllers/roles.php */