<?php

class workflow_model extends CI_Model {

    private $table = 'hr_workflow';

    public function __construct() {
        parent::__construct();
        $this->is_sdm = strtoupper($this->session->userdata('grup_pusat')) == 'T' ? TRUE : FALSE;
        $this->nik_session = $this->session->userdata('nik_session');
    }

    public function check_approvel($kd_cabang, $kd_unit_kerja, $kd_jabatan) {
        $next_apr = '';
//        if ($this->is_sdm) {
//            $st_apr = 'T';
//        } else {
        $st_apr = 'F';

        // Untuk Cek Maping Jabatan
        $this->load->model('jabatan_unit_kerja_model');
        $maping_jabatan = $this->jabatan_unit_kerja_model->get_data(array('a.kd_cabang' => $kd_cabang, 'a.kd_unit_kerja' => $kd_unit_kerja, 'a.kd_jabatan' => $kd_jabatan));
        $id_mapping_role = null;
        if ($maping_jabatan->num_rows() > 0) {
            $id_mapping_role = !empty($maping_jabatan->row()->id_mapping_role) ? $maping_jabatan->row()->id_mapping_role : null;
        }
        
        //print_r(array('a.kd_cabang' => $kd_cabang, 'a.kd_unit_kerja' => $kd_unit_kerja, 'a.kd_jabatan' => $kd_jabatan));die();

        $this->load->model('jabatan_unit_kerja_model');
        $data_approvel = $this->jabatan_unit_kerja_model->get_data(array('a.id_mapping_role' => $id_mapping_role));
        if ($data_approvel->num_rows() > 0) {
            $next_apr = $data_approvel->row()->parent;
            if ($next_apr == '')
                $st_apr = 'T';
        }
        // }
        return array('next_apr' => $next_apr, 'st_apr' => $st_apr);
    }

    private function data($condition = array()) {
        $this->db->from($this->table . ' a');
        $this->db->join('hr_menu b', 'b.kd_menu = a.kd_menu');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.id_workflow'] = $id;
        $this->data($condition);
        return $this->db->get();
    }

    public function get_data($condition = array()) {
        $this->data($condition);
        return $this->db->get();
    }

    public function options($default = '--Pilih--', $key = '') {
        $data = $this->data()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->id_workflow] = $row->kd_menu;
        }
        return $options;
    }

    public function data_table() {
        // Filtering
        $condition = array();
        $kd_menu = $this->input->post('kd_menu');
        $level = $this->input->post('level');
        $jenis = $this->input->post('jenis');

        if (!empty($kd_menu))
            $condition['a.kd_menu'] = $kd_menu;
        if (!empty($level))
            $condition['a.step'] = $level;
        if (!empty($jenis))
            $condition['a.jenis'] = $jenis;

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.id_workflow desc');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->id_workflow;

            $action = '';
            if ($this->access_right->otoritas('edit'))
                $action = anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('workflow/edit/' . $id))) . ' ';
            if ($this->access_right->otoritas('delete'))
                $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('workflow/delete/' . $id)));

            $rows[] = array(
                'menu' => $value->nama_menu,
                'step' => $value->step,
                'jenis' => ($value->jenis == 'up' ? 'Up' : ($value->jenis == 'down' ? 'Down' : ($value->jenis == '360' ? '360' : '360 and self'))),
                'aksi' => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('id_workflow' => $id));
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('id_workflow' => $id));
    }

    /* OLD */

    public $limit = 0;
    private $pagesize = 10;
    public $offset = 0;

    function getData($id = '', $limit = '', $offset = '') {
        $c = '"';
        $key = $this->input->post('key');
        if ($id == 1) {
            $varlimit = "LIMIT $this->limit OFFSET $this->offset";
        } else {
            $varlimit = "";
        }
        $query = "select  hr_workflow.id, hr_workflow.step, hr_ref_workflow.nama_workflow, hr_grup.grup_nama from hr_workflow
		left join hr_ref_workflow on hr_ref_workflow.id_workflow = hr_workflow.id_workflow 
		left join hr_grup on hr_grup.grup_id = hr_workflow.grup_id	
		where   hr_ref_workflow.nama_workflow  ilike'%$key%' or hr_grup.grup_nama  ilike'%$key%' 
		ORDER BY hr_ref_workflow.id_workflow, hr_workflow.step
		$varlimit";
        $q = $this->db->query($query);
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $data) {
                $newarray[] = array(
                    'PRIMARY_KEY' => $data->id,
                    'WORKFLOW' => $data->nama_workflow,
                    'GRUP/ROLES' => $data->grup_nama,
                    'STEP/URUTAN' => $data->step,
                    'ACTION' => "<a class='btn' href='javascript:void(0)' onclick='add_dialog(\"Edit Data\", " . $c . base_url('Workflow/loadForm') . $c . ", \"$data->id\" , 700, 300)'><i class='icon-edit'></i></a> <a class='btn' href='#' onclick='return confirmdelete(" . $c . $data->id . $c . ")'><i class='icon-trash'></i></a>",
                );
            }
            if ($id == 1) {
                return $newarray;
            } else if ($id == 2) {
                return $q->num_rows();
            }
        }
    }

    function getUpdate($id = '') {
        $query = $this->db->query("select  hr_grup.grup_id,hr_workflow.id, hr_workflow.step, hr_ref_workflow.nama_workflow,hr_workflow.id_workflow, hr_grup.grup_nama from hr_workflow
		left join hr_ref_workflow on hr_ref_workflow.id_workflow = hr_workflow.id_workflow 
		left join hr_grup on hr_grup.grup_id = hr_workflow.grup_id	
		where   hr_workflow.id='$id'");
        return $query->row();
    }

    function simpan() {
        $id = $this->input->post('id');
        $kode = $this->input->post('kode');
        $nama = $this->input->post('nama');
        $step = $this->input->post('step');

        $data = array(
            'id_workflow' => $kode,
            'grup_id' => $nama,
            'step' => $step,
        );
        if ($id == '') {
            $this->db->trans_start();
            $this->db->insert('hr_workflow', $data);
            $this->db->trans_complete();
        } else {
            $this->db->trans_start();
            $this->db->where('id', $id);
            $this->db->update('hr_workflow', $data);
            $this->db->trans_complete();
        }
    }

    function generateRefworkflow($id = '') {
        $select = "";
        $select.="<option value=''>-Pilih Referensi Workdlow-</option>";
        $query = "select * from hr_ref_workflow";
        $q = $this->db->query($query);
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $data) {
                if ($data->id_workflow == $id) {
                    $select.="<option selected='selected' value='$data->id_workflow'>" . $data->nama_workflow . "</option>";
                } else {
                    $select.="<option value='$data->id_workflow'>" . $data->nama_workflow . "</option>";
                }
            }
        }
        return $select;
    }

    function generateGrup($id = '') {
        $select = "";
        $select.="<option value=''>-Pilih Grup/Role-</option>";
        $query = "select * from hr_grup";
        $q = $this->db->query($query);
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $data) {
                if ($data->grup_id == $id) {
                    $select.="<option selected='selected' value='$data->grup_id'>" . $data->grup_nama . "</option>";
                } else {
                    $select.="<option value='$data->grup_id'>" . $data->grup_nama . "</option>";
                }
            }
        }
        return $select;
    }

}
