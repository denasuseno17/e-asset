<?php

class moodle_model extends CI_Model {

    public $limit;
    public $offset;
    private $table = 'learn_user';

    public function __construct() {
        parent::__construct();
        //=========Insert data pegawai ke database moodle
        $moodle_db = $this->load->database(ACTIVE_GROUP_DB . '_moodle', TRUE); /* database conection for moodle */
        //update data pegawai ke table  learn_user database moodle
        //$moodle_db->update('learn_user', $data_user_moodle);
        //===========================================================
    }

    private function data($condition = array()) {
        $this->db->select('*');
        $this->db->from($this->table . ' a');

        $this->db->where_condition($condition);

        return $this->db;
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('username' => $id));
    }

}

//end of class moodle_model