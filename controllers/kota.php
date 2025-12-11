<?php

/**
 * Description of referensi_pph21
 *
 * @author Dena Agus Suseno
 */
class kota extends CI_Controller {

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
        $this->load->model('propinsi_model');
    }

    public function index() {
        $data['title'] = '<i class="icon-calendar"></i> Master Referensi Kota';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');

        $data['button_group'] = array();
        if ($this->access_right->otoritas('add')) {
            $data['button_group'] = array(
                anchor(null, '<i class="icon-plus"></i> Tambah Data', array('id' => 'button-add', 'class' => 'btn yellow', 'onclick' => 'load_form(this.id)', 'data-source' => base_url($this->class_name . '/add')))
            );
        }


        $data['namakota_options'] = $this->kota_model->options_kota('--Semua--');
        $data['namaprovinsi_options'] = $this->propinsi_model->options('--Semua--');


        $this->access_right->activity_logs('view', 'Master Referensi Kota');

        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");
        $this->load->model('kota_model');

        $table = new stdClass();
        $header[0] = array("Nama Kota", 1, 1, "Nama Provinsi", 1, 1,"Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('aksi' => 'center','umk' => 'right','umk_lama' => 'right');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->id = "t_umk";
        $table->model = 'kota_model->data_table';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {
        if ($this->access_right->otoritas('add') || $this->access_right->otoritas('edit')) {
            $title = 'Tambah Data';
            $data['form_action'] = $this->class_name . '/proses';
            $data['propinsi_options'] = $this->propinsi_model->options();
            
            $data['id'] = $id;
            $data['data_umk'] = array();
            if ($id != '') {
                $title = 'Edit Data';

                $db = $this->kota_model->get_by_id($id);
                if ($db->num_rows() > 0) {
                    $row = $db->row();
                    $data['default'] = $row;
                    $data['data_umk'] = $this->kota_model->get_data_umk(array('a.kd_kota' => $id))->result();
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

            $this->form_validation->set_rules('nama_kota', 'Nama Kota', 'required|callback_cek_redudance');
            $this->form_validation->set_rules('kd_propinsi', 'Nama Provinsi', 'required');
            $this->form_validation->set_rules('umk_form', 'Lapisan UMK', 'callback_cek_umk_form');


            if ($this->form_validation->run()) {
                $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

                $id = $this->input->post('id');
                $status = $this->input->post('status');


                $data = array(
                    //'tanggal' => hgenerator::switch_tanggal($this->input->post('tanggal')),
                    'nama_kota' => $this->input->post('nama_kota'),
                    'kd_propinsi' => $this->input->post('kd_propinsi'),
                    'status' => $status
                );



                $tahun_form = $this->input->post('tahun_form');
                $umk_form = $this->input->post('umk_form');
                $keterangan_form = $this->input->post('keterangan_form');

                $umr_form = array();
                if (is_array($tahun_form)) {
                foreach ($tahun_form as $key => $value) {
                $nilai = $umk_form[$key];
                if ((!empty($nilai)) && (substr_count($nilai, '.') > 0))
                    $nilai = hgenerator::switch_number3($umk_form[$key]);
                if ((!empty($nilai)) && ($nilai == '0,00'))
                    $nilai = 0;
                    
                    $umr_form[] = array(
                        'tahun' => $value,
                        'umk' => $nilai,
                        'keterangan' => $keterangan_form[$key]
                    );
                }
                }

                /*
                 * If : $id == '', lakukan proses create data
                 * Else : lakukan proses update
                 */

                if ($id == '') {
                    if ($this->kota_model->create($data, $umr_form)) {
                        $this->access_right->activity_logs('add', 'Master Referensi Kota');
                        $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                    }
                } else {

//                        $this->kota_model->delete($id);
//                        if ($this->kota_model->revisi($data, $id, $umr_form)) {
//                            $message = array(true, 'Proses Berhasil', 'Proses update data berhasil.', '#content_table');
//                        }


                    if ($this->kota_model->update($data, $umr_form, $id)) {
                        $this->access_right->activity_logs('edit', 'Master Referensi Kota');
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
            if ($this->kota_model->delete($id)) {
                $this->access_right->activity_logs('delete', 'Master Kota');
                $message = array(true, 'Proses Berhasil', 'Proses hapus data berhasil.', '#content_table');
            }
            echo json_encode($message);
        }
    }

    public function cek_umk_form() {
        $tahun_form = $this->input->post('tahun_form');
        $umk_form = $this->input->post('umk_form');
        $keterangan_form = $this->input->post('keterangan_form');

        $status = true;
        foreach ($tahun_form as $key => $value) {
            if ($value == '' || $umk_form[$key] == '' ) {
                $status = false;
                break;
            }
        }

        if ($status) {
            return TRUE;
        } else {
            $this->form_validation->set_message('cek_umk_form', '%s tidak lengkap.');
            return FALSE;
        }
    }

    public function detail($id) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array(
            "Tahun", 1, 1,
            "UMK ", 1, 1,
            "Keterangan", 1, 1);
        $table->header = $header;
        $table->align = array('umk' => 'right');
        $table->kolom = 4;
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->page = 1;

        $table->parameter = array($id);
        $table->model = 'kota_model->data_table_umk';
        $data = $this->custom_table->generate($table);

        echo $data['table'];
    }

    function tes() {
        /* for ($i = 0; $i < 3; $i++) {
          $penghasilan = 100000;
          $jht = 0;
          $pensiun = 0;
          $this->referensi_pph21_model->calculator_pph21('220091100841', 'gaji', '2014', '1', $penghasilan, $pensiun, $jht, true);
          }
         * 
         */
        $penghasilan = 7107467;
        $jht = 130810;//241999;//372809;
        $pensiun = 289650;
        $this->referensi_pph21_model->calculator_pph21('220091100841', 'gaji', '2014', '1', $penghasilan, $pensiun, $jht, true);
    }

}

/* End of file referensi_pph21.php */
/* Location: ./application/controllers/referensi_pph21.php */
