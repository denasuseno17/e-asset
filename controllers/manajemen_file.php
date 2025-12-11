<?php

/**
 * Description of sakit
 *
 * @author Dena Agus Suseno
 * @Edited By : Dena Agus Suseno 
 */
class manajemen_file extends CI_Controller {

    private $class_name;
    private $limit = 10;
    private $attachment_path;

    public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        // Protection
        hprotection::login();

        // Global Model
        $this->load->model('master_pegawai_model');

        $this->attachment_path = FCPATH . 'file/foto/';
    }

    public function index() {

        $data['title'] = '<i class="icon-picture"></i> Manajemen File';
        $data['page'] = $this->class_name . '/index';
        $data['data_source'] = base_url($this->class_name . '/load');

        $this->load->view('template', $data);
    }

    public function load($page = 0) {
        $this->load->library("custom_table");

        $table = new stdClass();
        $header[0] = array("NPP", 1, 1, "Nama Pegawai", 1, 1, "Foto Pegawai", 1, 1, "Aksi", 1, 1);
        $table->header = $header;
        $table->align = array('nik' => 'center', 'foto' => 'center', 'aksi' => 'center');
        $table->style = "table table-striped table-bordered table-hover datatable dataTable";
        $table->numbering = false;

        $table->model = 'master_pegawai_model->data_table_foto';
        $table->limit = $this->limit;
        $table->page = $page;
        $data = $this->custom_table->generate($table);

        echo json_encode($data);
    }

    public function add($id = '') {
        $title = 'Tambah Data';
        $data['form_action'] = $this->class_name . '/proses';
        $data['pegawai_source'] = base_url('pegawai/search_pegawai');

        $data['id'] = $id;
        if ($id != '') {
            $title = 'Ubah Foto';

            $db = $this->master_pegawai_model->get_by_id($id);
            if ($db->num_rows() > 0) {
                $row = $db->row();
                $data['default'] = $row;
            }
        }

        $data['title'] = '<i class="icon-edit"></i> ' . $title;

        $this->load->view($this->class_name . '/form', $data);
    }

    public function edit($id) {
        $this->add($id);
    }

    public function proses() {

        $kd_roles = $this->session->userdata('kd_roles');
        switch ($kd_roles) {
            case 4:
                $stat_apr = 'T';
                break;
            default :
                $stat_apr = 'F';
                break;
        }

        $this->form_validation->set_rules('foto', 'Foto Pegawai', 'callback_cekFoto|');

        if ($this->form_validation->run()) {
            $message = array(false, 'Proses gagal', 'Proses penyimpanan data gagal.', '');

            $kode = $this->input->post('id');
            $kode_nik = str_replace(' ', '-', $kode);
            $insert_id = $kode;

            //Proses upload foto
            $file_element_name = 'foto';
            if (!empty($_FILES[$file_element_name]["name"]) && !empty($insert_id)) {
                $attachment_path = $this->attachment_path;
                $config['upload_path'] = $attachment_path;
                $config['allowed_types'] = 'gif|jpg|jpeg|png';
                $config['file_name'] = 'foto-' . $kode_nik;

                $this->load->library('upload'); $this->upload->initialize($config);

                if ($this->upload->do_upload($file_element_name)) {
                    $this->delete_attachment($insert_id, $stat_apr);

                    $data_upload = $this->upload->data();

                    /* PATH */
                    $source = $attachment_path . $data_upload['file_name'];

                    // Permission Configuration
                    chmod($source, 0777);

                    /* Resizing Processing Manipulation : edited by Dena Agus Suseno for PT.Solmit Bangun Indonesia */
                    // Configuration Of Image Manipulation :: Static
                    $this->load->library('image_lib');
                    $img['image_library'] = 'GD2';
                    $img['create_thumb'] = FALSE;
                    $img['maintain_ratio'] = TRUE;

                    /// Limit Width Resize 4cm = 151.181102px
                    $limit_medium = 152;

                    // Size Image Limit was using (LIMIT TOP)
                    $limit_use = $data_upload['image_width'] > $data_upload['image_height'] ? $data_upload['image_width'] : $data_upload['image_height'];

                    // Percentase Resize
                    if ($limit_use > $limit_medium) {
                        $percent_medium = $limit_medium / $limit_use;
                    }

                    ////// Making MEDIUM /////////////
                    $img['width'] = $limit_use > $limit_medium ? $data_upload['image_width'] * $percent_medium : $data_upload['image_width'];
                    $img['height'] = $limit_use > $limit_medium ? $data_upload['image_height'] * $percent_medium : $data_upload['image_height'];

                    // Configuration Of Image Manipulation :: Dynamic
                    $img['thumb_marker'] = 'foto-' . $kode_nik;
                    $img['quality'] = '100%';
                    $img['source_image'] = $source;
                    $img['new_image'] = $source;

                    // Do Resizing
                    $this->image_lib->initialize($img);
                    $this->image_lib->resize();
                    $this->image_lib->clear();

                    $data_save = array(
                        'foto' => $data_upload['file_name']
                    );
                    $this->master_pegawai_model->save_foto($data_save, array('nik' => $insert_id, 'apr' => $stat_apr));
                    $message = array(true, 'Proses Berhasil', 'Proses penyimpanan data berhasil.', '#content_table');
                }
                @unlink($_FILES[$file_element_name]);
            }
        } else {
            $message = array(false, 'Terjadi Kesalahan', validation_errors(), '');
        }
        echo json_encode($message);
    }

    public function delete_attachment($insert_id, $stat_apr) {
        $attachment_path = $this->attachment_path;
        if (!empty($insert_id)) {
            $data = $this->master_pegawai_model->get_detail(array('nik' => $insert_id, 'apr' => $stat_apr))->get();
            foreach ($data->result() as $row) {
                if (!empty($row->foto)) {
                    $file_path = $attachment_path . $row->foto;
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                }
            }
        }
    }

    /* Image Validation Controller : tutorial by : Dena Agus Suseno and edited by Dena Agus Suseno for PT.Solmit Bangun Indonesia */
    public function cekFoto($id) {
        $file_element_name = 'foto';
        //Mengecek inputan kosong atau bukan
        if (empty($_FILES[$file_element_name]["name"])) {
            $this->form_validation->set_message('cekFoto', 'Foto Pegawai harus diisi.');
            return FALSE;
        } else {
            //return TRUE; //Mengecek Lanscape atau Portrait
            $image_info = getimagesize($_FILES[$file_element_name]["tmp_name"]);
            $image_width = $image_info[0];
            $image_height = $image_info[1];

            if ($image_width > $image_height) {
                $this->form_validation->set_message('cekFoto', 'Layout Foto Pegawai harus Portrait');
                return FALSE;
            } else {
                //return TRUE; //Mengecek type file foto
                $tipe_file = $_FILES[$file_element_name]["type"];
                $ext = array('image/gif','image/jpg','image/jpeg','image/png');
                if (!in_array($tipe_file, $ext)) {
                    $this->form_validation->set_message('cekFoto', 'Foto Pegawai yang diupload harus bertipe *.gif, *.jpg, *.jpeg, atau *.png');
                    return FALSE;
                }else{
                    return TRUE;
                }
            }
        }
    }

}

/* End of file manajemen_file.php */
/* Location: ./application/controllers/manajemen_file.php */