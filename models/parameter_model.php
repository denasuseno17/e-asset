<?php

/**
 * Description of parameter_model
 *
 * @author Dena Agus Suseno
 */
class parameter_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_app_parameter';
    protected $_key;
    
    private function data($condition = array()) {
        $this->db->select('a.*');
        $this->db->from($this->table . ' a');

        $this->db->where_condition($condition);

        return $this->db;
    }

    # Method yang di gunakan yang ini !!!
    public function _key($key) {
        if (!is_array($key)) {
            $key = array($this->_key => $key);
        }
        return $key;
    }
    
    public function get($key = '') {

        $condition = array();

        if (!empty($key)) {
            $condition['a.param_key'] = $key;
        }

        $parameter = array();
        $data = $this->get_data($condition);
        //print_debug($data);
        if ($data->num_rows() > 0) {
            foreach ($data->result() as $field) {
                $parameter[$field->param_key] = $field->param_value;
            }
        }
        if (!empty($key))
            return $parameter[$key];
        else
            return (object) $parameter;
    }

    public function get_data($condition = array()) {
        $this->data($condition);
        return $this->db->get();
    }

    public function update($data, $key, $table = '') {
        if ($table == '') {
            $table = $this->table;
        }

        return $this->db->update($table, $data, $this->_key($key));


    }

    

}
