<?php 

class init_model extends CI_Model {

    public $limit = 0;
    private $pagesize = 10;
    public $offset = 0;

    function init_model() {
        parent::__construct();
       
    }

    function getCabang(){
        $q=array();
        $q=$this->db->query("select hr_ref_cabang.kd_cabang,hr_ref_cabang.nama_cabang from hr_ref_cabang")->result();    
        return $q;
    }

   
}

?>