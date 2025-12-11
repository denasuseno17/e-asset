<?php

/**
 * Description of roles_model
 *
 * @author Dena Agus Suseno
 */
class roles_model extends CI_Model {

    function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_grup';
    private $table2 = 'hr_roles';
    private $table3 = 'hr_menu';

    private function data($condition = array()) {
        $this->db->from($this->table . ' a');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.grup_id'] = $id;
        $this->data($condition);
        return $this->db->get();
    }

    public function get_data($condition = array()) {
        $this->data($condition);
        return $this->db->get();
    }

    private function data_roles($condition = array()) {
        $this->db->select('a.*, b.kd_menu, b.nama_menu, b.url, b.kd_parent, b.kd_grup_menu');
        $this->db->from($this->table2 . ' a');
        $this->db->join($this->table3 . ' b', 'a.menu_id = b.kd_menu');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function get_roles_by_id($id) {
        $condition['a.roles'] = $id;
        $this->data_roles($condition);
        return $this->db->get();
    }

    public function get_data_roles($condition = array()) {
        $this->data_roles($condition);
        $this->db->order_by('b.menu_urutan');
        return $this->db->get();
    }

    public function parsing_roles($condition = array()) {
        $list = $this->get_data_roles($condition);
        $data = array(
            'is_view' => array(), 'is_add' => array(), 'is_edit' => array(), 'is_delete' => array(), 'is_approve' => array(), 'is_import' => array(), 'is_print' => array(), 'act' => array()
        );
        foreach ($list->result() as $value) {
            $key = $value->menu_id;

            $data['act'][$key] = $value->act;

            if ($value->is_view == 't')
                $data['is_view'][] = $key;
            if ($value->is_add == 't')
                $data['is_add'][] = $key;
            if ($value->is_edit == 't')
                $data['is_edit'][] = $key;
            if ($value->is_delete == 't')
                $data['is_delete'][] = $key;
            if ($value->is_approve == 't')
                $data['is_approve'][] = $key;
            if ($value->is_import == 't')
                $data['is_import'][] = $key;
            if ($value->is_print == 't')
                $data['is_print'][] = $key;
        }
        return $data;
    }

    public function delete($id) {
        $this->db->trans_begin();

        // Insert data grup roles
        $this->db->delete($this->table, array('grup_id' => $id));
        $this->db->delete($this->table2, array('grup_id' => $id));

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }

    public function cek_roles($id){
		$csql = "select grup_id from hr_user where grup_id='".$id."'";
		$res  = $this->db->query($csql);
		if($res->num_rows() > 0){
			return false;
		}else{
			return true;
		}
	}

    public function data_table() {
        // Filtering
        $condition = array();
        $nama_role = $this->input->post('kata_kunci');
        $deskripsi = $this->input->post('deskripsi');
        $grup_pusat = $this->input->post('grup_pusat');

        if (!empty($nama_role))
            $condition["a.grup_nama ILIKE '%$nama_role%' "] = null;
        if (!empty($deskripsi))
            $condition["lower(a.grup_deskripsi) LIKE '%" . strtolower($deskripsi) . "%'"] = null;
        if (!empty($grup_pusat))
            $condition["a.grup_pusat"] = $grup_pusat;

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.grup_id');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value)
        {
            $id     = $value->grup_id;
            $action = '';
            
            if ($this->access_right->otoritas('edit'))
            {
                $action .= anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn transparant', 'onclick' => 'load_form(this.id)', 'data-source' => base_url('roles/edit/' . $id))) . ' ';
            }
            
            if ($this->access_right->otoritas('delete'))
            {
                $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn transparant', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('roles/delete/' . $id)));
            }

            $rows[] = array(
                'grup_nama'         => $value->grup_nama,
                'grup_deskripsi'    => $value->grup_deskripsi,
                'sop_name'          => $value->sop_name,
                'grup_pusat'        => hgenerator::tf($value->grup_pusat),
                'action'            => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function create($data) {
        $this->db->trans_begin();

        // Insert data grup roles
        $data_grup = array('grup_nama' => $data['grup_nama'], 'grup_deskripsi' => $data['grup_deskripsi'], 'grup_pusat' => $data['grup_pusat']);
        if (!empty($data['sop_name'])) {
            $data_grup['sop_name'] = $data['sop_name'];
            $data_grup['sop_file'] = $data['sop_file'];
        }
        
        $this->db->insert($this->table, $data_grup);
        $grup_id = $this->db->insert_id();

        // Save roles
        $this->save_roles($data, $grup_id);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }

    public function update($data, $id) {
        $this->db->trans_begin();

        // Insert data grup roles
        $data_grup = array('grup_nama' => $data['grup_nama'], 'grup_deskripsi' => $data['grup_deskripsi'], 'grup_pusat' => $data['grup_pusat']);
        if (!empty($data['sop_name'])) {
            $data_grup['sop_name'] = $data['sop_name'];
            $data_grup['sop_file'] = $data['sop_file'];
        }
        
        $this->db->update($this->table, $data_grup, array('grup_id' => $id));

        // Save roles
        $this->save_roles($data, $id);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }

    public function save_roles($data, $grup_id) {

        // Delete Roles
        $this->db->delete($this->table2, array('grup_id' => $grup_id));

        // Parsing roles
        $roles = array();

        if (isset($data['otoritas_menu_view']) && is_array($data['otoritas_menu_view'])) {
            foreach ($data['otoritas_menu_view'] as $value) {
                $roles[$value]['is_view'] = 't';
            }
        }

        if (isset($data['otoritas_menu_add']) && is_array($data['otoritas_menu_add'])) {
            foreach ($data['otoritas_menu_add'] as $value) {
                $roles[$value]['is_add'] = 't';
            }
        }

        if (isset($data['otoritas_menu_edit']) && is_array($data['otoritas_menu_edit'])) {
            foreach ($data['otoritas_menu_edit'] as $value) {
                $roles[$value]['is_edit'] = 't';
            }
        }

        if (isset($data['otoritas_menu_delete']) && is_array($data['otoritas_menu_delete'])) {
            foreach ($data['otoritas_menu_delete'] as $value) {
                $roles[$value]['is_delete'] = 't';
            }
        }

        if (isset($data['otoritas_menu_approve']) && is_array($data['otoritas_menu_approve'])) {
            foreach ($data['otoritas_menu_approve'] as $value) {
                $roles[$value]['is_approve'] = 't';
            }
        }

        if (isset($data['otoritas_menu_export']) && is_array($data['otoritas_menu_export'])) {
            foreach ($data['otoritas_menu_export'] as $value) {
                $roles[$value]['is_import'] = 't';
            }
        }

        if (isset($data['otoritas_menu_print']) && is_array($data['otoritas_menu_print'])) {
            foreach ($data['otoritas_menu_print'] as $value) {
                $roles[$value]['is_print'] = 't';
            }
        }

        if (isset($data['otoritas_menu_otordata']) && is_array($data['otoritas_menu_otordata'])) {
            foreach ($data['otoritas_menu_otordata'] as $key => $value) {
                $roles[$key]['act'] = $value;
            }
        }

        foreach ($roles as $menu_id => $value) {
            $data_roles = array(
                'menu_id' => $menu_id,
                'grup_id' => $grup_id,
                'is_view' => isset($value['is_view']) ? $value['is_view'] : 'f',
                'is_add' => isset($value['is_add']) ? $value['is_add'] : 'f',
                'is_edit' => isset($value['is_edit']) ? $value['is_edit'] : 'f',
                'is_delete' => isset($value['is_delete']) ? $value['is_delete'] : 'f',
                'is_approve' => isset($value['is_approve']) ? $value['is_approve'] : 'f',
                'is_import' => isset($value['is_import']) ? $value['is_import'] : 'f',
                'is_print' => isset($value['is_print']) ? $value['is_print'] : 'f',
                'act' => isset($value['act']) ? $value['act'] : null
            );

            $this->db->insert($this->table2, $data_roles);
        }
    }

    public function options($default = '--Pilih Role--', $key = '') {
        $options = array();
        $data = $this->get_data();

        if (!empty($default)) {
            $options[$key] = $default;
        }

        foreach ($data->result() as $value) {
            $options[$value->grup_id] = $value->grup_nama;
        }
        return $options;
    }

}

/* End of file roles_model.php */
/* Location: ./application/models/roles_model.php */