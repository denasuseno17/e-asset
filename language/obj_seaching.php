<?php

/* Created by : Muhammad Rizky Bonito
 * Don't copy or modify source code or the whole of file without permission from the creator */

class obj_seaching {

    public function __construct() {
        $this->CI = &get_instance();
    }

    public function createCombo($id, $name) {
		$c='"';
        $stringCombo = "";
		$stringCombo.= "<select>-ALL-</option>";
		foreach($data as $dt){
			$stringCombo .= "<option value='$dt->ID'>$dt->CONTENT</option>";
		}
		$stringCombo .= "</select>";
		return $stringCombo;
    }
 	public function comboCabang($form='',$url='',$append=''){
		$ms2n = $this->CI->load->database('default',TRUE);
		$data = $ms2n->query("select hr_ref_cabang.kd_cabang as id ,hr_ref_cabang.nama_cabang as content from hr_ref_cabang")->result();
		$ms2n = $this->CI->load->database('default',TRUE);
		return $this->createCombo('cabang', 'cabang');
	}
	 
            
}

?>