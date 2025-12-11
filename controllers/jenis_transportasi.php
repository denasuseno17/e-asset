<?php

/**
 * Description of jenis_transportasi
 *
 * @author Dena Agus Suseno
 */
class jenis_transportasi extends CI_Controller {

    private $class_name;
    private $limit = 10;

    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        /* Otoritas */
        $this->access_right->check();
        $this->access_right->otoritas('view', true);
        // Protection
        hprotection::login();
        $this->access_right->check();
        $this->access_right->otoritas('view', true);

        // Global Model
        $this->load->model($this->class_name . '_model');
    }

    public function index() {
        $data['title'] = '<i class="icon-time"></i> Master Jenis Transportasi';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');
        /* Otoritas Tombol tambah */

        $data['button_group'] = array();
        if ($this->access_right->otoritas('add')) {
            $data['button_group'] = array(
                anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url($this->class_name . '/add')))
            );
        }

        $data['refshift_options'] = $this->jenis_transportasi_model->options_filter('--Semua--');

        $data['load_option_nama_shift'] = base_url($this->class_name . '/option_nama_shift');

        /* INSERT LOG */
        $this->access_right->activity_logs('view', 'Master Jenis Transportasi');
        /* END OF INSERT LOG */
        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("Nama Transportasi", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center');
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

                $db = $this->jenis_transportasi_model->get_by_id($id);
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
        $this->access_right->otoritas('edit', true);
        $this->add($id);
    }

    public function proses() {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $this->form_validation->set_rules('nama', 'Nama Transportasi', 'required');

            if ($this->form_validation->run()) {
                $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                $id = $this->input->post('id');
                $condition = array();

                $condition['upper(nama_transportasi)'] = strtoupper($this->input->post('nama'));

                if($id != '')
                    $condition['kd_transportasi <>'] = $id;

                if(count($this->jenis_transportasi_model->get_data($condition)->result()) == 0)
                {  

                    $data = array(
                        'nama_transportasi' => $this->input->post('nama')
                    );

                    /*
                     * If : $id == '', lakukan proses create data
                     * Else : lakukan proses update
                     */

                    if ($id == '') {
                        if ($this->jenis_transportasi_model->create($data)) {
                            $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', 'refresh_filter()');
                            /* INSERT LOG */
                            $this->access_right->activity_logs('add', 'Master Keterogri Perjalanan Dinas');
                            /* END OF INSERT LOG */
                        }
                    } else {
                        if ($this->jenis_transportasi_model->update($data, $id)) {
                            $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', 'refresh_filter()');
                            /* INSERT LOG */
                            $this->access_right->activity_logs('edit', 'Master Keterogri Perjalanan Dinas');
                            /* END OF INSERT LOG */
                        }
                    }
                }
                else
                {
                    $message = array(false, 'Terjadi Kesalahan', 'Data Jenis Transportasi yang anda masukkan sudah ada di database', '');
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
            if ($this->jenis_transportasi_model->delete($id)) {
                $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', 'refresh_filter()');
                /* INSERT LOG */
                $this->access_right->activity_logs('delete', 'Master Keterogri Perjalanan Dinas');
                /* END OF INSERT LOG */
            }
            echo json_encode($message);
        }
    }

    function option_nama_shift() {
        $this->load->model('jenis_transportasi_model');
        echo json_encode(hgenerator::array_to_option($this->jenis_transportasi_model->options()));
    }

}

/* End of file shift_pegawai.php */
/* Location: ./application/controllers/shift_pegawai.php */