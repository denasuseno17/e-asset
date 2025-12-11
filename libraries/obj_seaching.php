<?php

/* Created by : Muhammad Rizky Bonito
 * Don't copy or modify source code or the whole of file without permission from the creator */

class obj_seaching {

    public function __construct() {
        $this->CI = &get_instance();
    }

    public function createCombo($id, $name, $data) {
		$c='"';
        $stringCombo = "";
		$stringCombo.= "<select  id='$id' name='$name' option value=''><option>- Tampilkan Semua -</option>";
		foreach($data as $dt){
			$stringCombo .= "<option value='$dt->id'>$dt->content</option>";
		}
		$stringCombo .= "</select>";
		return $stringCombo;
    }
 	public function comboCabang($form='',$url='',$append=''){
		$ms2n = $this->CI->load->database('default',TRUE);
		$data = $ms2n->query("select hr_ref_cabang.kd_cabang as id ,hr_ref_cabang.nama_cabang as content from hr_ref_cabang")->result();
		$ms2n = $this->CI->load->database('default',TRUE);
		return $this->createCombo('cabang', 'cabang', $data);
	}
	public function comboLevel($form='',$url='',$append=''){
		$ms2n = $this->CI->load->database('default',TRUE);
		$data = $ms2n->query("select hr_ref_level.kd_level as id ,hr_ref_level.kd_level as content from hr_ref_level where length(kd_level) < 3 AND kd_level != 'ho' order by urut ASC")->result();
		$ms2n = $this->CI->load->database('default',TRUE);
		return $this->createCombo('level', 'level', $data);
	}
	public function comboJabatan($form='',$url='',$append=''){
		$ms2n = $this->CI->load->database('default',TRUE);
		$data = $ms2n->query("select DISTINCT(hr_pegawai.kd_jabatan)as id,hr_ref_jabatan.nama_jabatan as content from hr_pegawai
        left join hr_ref_jabatan  on hr_pegawai.kd_jabatan=hr_ref_jabatan.kd_jabatan order by hr_ref_jabatan.nama_jabatan  ASC ")->result();
		$ms2n = $this->CI->load->database('default',TRUE);
		return $this->createCombo('jabatan', 'jabatan', $data);
	} 
	public function comboJenjang($form='',$url='',$append=''){
		$ms2n = $this->CI->load->database('default',TRUE);
		$data = $ms2n->query("select hr_ref_jenjang.jenjang_id as id ,hr_ref_jenjang.jenjang as content from hr_ref_jenjang order by id asc")->result();
		$ms2n = $this->CI->load->database('default',TRUE);
		return $this->createCombo('jenjang', 'jenjang', $data);
	} 
	public function comboUnitkerja($form='',$url='',$append=''){
		$ms2n = $this->CI->load->database('default',TRUE);
		$data = $ms2n->query("select hr_ref_unit_kerja.kd_unit_kerja as id,hr_ref_unit_kerja.nama_unit_kerja as content from hr_ref_unit_kerja")->result();
		$ms2n = $this->CI->load->database('default',TRUE);
		return $this->createCombo('unit_kerja', 'unit_kerja', $data);
	} 
	public function comboGender($form='',$url='',$append=''){
		$ms2n = $this->CI->load->database('default',TRUE);
		$data = $ms2n->query("")->result();
		$ms2n = $this->CI->load->database('default',TRUE);
		return $this->createCombo('gender', 'gender', $data);
	} 
    function helptotal($jumlah=''){
		echo "<input type='hidden' name='recNum' id='recNum' value=".$jumlah.">";
	}
}

?>