<?php 

class Rm_newemployee_model extends CI_Model {

    public $limit = 0;
    private $pagesize = 10;
    public $offset = 0;

    function Master_pegawai_model() {
        parent::__construct();
        $this->load->model('model_tools/tools');
    }

    function getComboJenjang() {
        $this->db->select('jenjang');
        $this->db->from('hr_ref_jenjang');
        $query = $this->db->get();
        $hasil = "";
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil .= "<option>$data->jenjang</option>";
            }
        }
        return $hasil;
    }

    function getComboTahun() {
        $tahun = date('Y');
        $this->db->select('min(tgl_masuk) as tahunAwal');
        $this->db->from("hr_pegawai");
        $query = $this->db->get();
        $hasil = "";
        for ($idx = $tahun; $idx >= 1975; $idx--) {
            $hasil .= "<option>$idx</option>";
        }
        return $hasil;
    }

    //add
    function load_data_from_seleksi() { 

                $nik = $this->input->post('txtnik');
                $nama = $this->input->post('txtnama');                
                $jabatan = $this->input->post('jabatan');
                $level = $this->input->post('level');
                $lokasi_kerja = $this->input->post('lokasi_kerja');
                $unit_kerja = $this->input->post('unit_kerja');

        
		$this->db->select('e.applicantid as nopes,j.name,j.gender,o.term,e.jobseekerid as id,
                                  a.jobadvid,o.unit,o.pangkat,b.nama_jabatan,u.nama_unit_kerja,
                                  o.location,o.position,c.nama_cabang,e.accepteddate');
		$this->db->join('rjs_profile j', 'e.jobseekerid=j.jobseekerid');
		$this->db->join('rm_applicant a', 'e.applicantid=a.applicantid');
		$this->db->join('rm_jobadv o', 'a.jobadvid=o.jobadvid');
		$this->db->join('hr_ref_jabatan b', 'o.position=b.kd_jabatan');
		$this->db->join('hr_ref_unit_kerja u', 'o.unit=u.kd_unit_kerja');
		$this->db->join('hr_ref_cabang c', 'c.kd_cabang=o.location');
		
                //no peserta
                if ($nik) $this->db->where("(e.applicantid = '$nik')");
                //nama
                if ($nama) $this->db->where("(j.name = '$nama')");
                //jabatan
                if ($jabatan) $this->db->where("(o.position = '$jabatan')");
                //level
                if ($level) $this->db->where("(o.pangkat = '$level')");
                //lokasi kerja
                if ($lokasi_kerja) $this->db->where("(o.location = '$lokasi_kerja')");
                //unit kerja
                if ($unit_kerja) $this->db->where("(o.unit = '$unit_kerja')");
		
		$query=$this->db->get('rm_newemployee e');
		

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    //add
    function count_seleksi() {
        $hasil = 0;

                $nik = $this->input->post('txtnik');
                $nama = $this->input->post('txtnama');                
                $jabatan = $this->input->post('jabatan');
                $level = $this->input->post('level');
                $lokasi_kerja = $this->input->post('lokasi_kerja');
                $unit_kerja = $this->input->post('unit_kerja');

        
		$this->db->select('e.applicantid as id,j.name,j.gender,o.term,
                                  a.jobadvid,o.unit,o.pangkat,b.nama_jabatan,u.nama_unit_kerja,
                                  o.location,o.position,c.nama_cabang,e.accepteddate');
		$this->db->join('rjs_profile j', 'e.jobseekerid=j.jobseekerid');
		$this->db->join('rm_applicant a', 'e.applicantid=a.applicantid');
		$this->db->join('rm_jobadv o', 'a.jobadvid=o.jobadvid');
		$this->db->join('hr_ref_jabatan b', 'o.position=b.kd_jabatan');
		$this->db->join('hr_ref_unit_kerja u', 'o.unit=u.kd_unit_kerja');
		$this->db->join('hr_ref_cabang c', 'c.kd_cabang=o.location');
		
		
                //no peserta
                if ($nik) $this->db->where("(e.applicantid = '$nik')");
                //nama
                if ($nama) $this->db->where("(j.name = '$nama')");
                //jabatan
                if ($jabatan) $this->db->where("(o.position = '$jabatan')");
                //level
                if ($level) $this->db->where("(o.pangkat = '$level')");
                //lokasi kerja
                if ($lokasi_kerja) $this->db->where("(o.location = '$lokasi_kerja')");
                //unit kerja
                if ($unit_kerja) $this->db->where("(o.unit = '$unit_kerja')");
		
		$query=$this->db->get('rm_newemployee e');
                
                return $query->num_rows();
    }

    //add
     function seleksi_by_id($jbsid) {
  		$this->db->select('p.*');
		//$this->db->join('rjs_profile j', 'e.jobseekerid=j.jobseekerid');
                
                $this->db->where("(p.jobseekerid = '$jbsid')");
                $query=$this->db->get('rjs_profile p');
                
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

   //add
    public function join_jobseeker($id)
    {
            $this->db->select('*');
	    $this->db->join('rm_applicant a', 'e.applicantid=a.applicantid');
	    $this->db->join('rm_jobadv j', 'a.jobadvid=j.jobadvid');
            $this->db->where("(e.jobseekerid = '$id')");
            $query = $this->db->get('rm_newemployee e');
    
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $data) {
                    $hasil[] = $data;
                }
                return $hasil;
            }		
    }   
    
    //add
    public function count_by_year()
    {
            $this->db->select('count(*)');
            $this->db->where("(extract(year from tgl_masuk) = (select extract(year from now()::date)))");
            $query = $this->db->get('hr_pegawai');
            $result=$query->result_array();
            return $result[0]['count'];
    }
    
    //add
    function delete($id)
    {
	$this->db->where('jobseekerid', $id);
	$this->db->delete('rm_newemployee');
    }   
    
    function load_data_semua_pegawai() {
        $unit_kerja = $this->input->post('unit_kerja');
        $kd_jabatan = $this->session->userdata('kd_jabatan');
        $lokasi_kerja = $this->input->post('lokasi_kerja');
        $nik = $this->input->post('txtnik');
        $nama = $this->input->post('txtnama');
        $nik_s = $this->session->userdata('nik_session');
        $filter = "";
        $filter_user = "";
        $grup_id = "";
        $filter_pegawai = "";
        $kd_cabang_user = $this->session->userdata('cabang_user');
        $kd_unit_kerja_user = $this->session->userdata('kd_unit_kerja');
        $grup_id = $this->session->userdata('kd_roles');
        $jabatan = $this->input->post('jabatan');
        $level = $this->input->post('level');
        $status2 = $this->input->post('status');
        $gender = $this->input->post('gender');
        $tahun_masuk = $this->input->post('tahun_masuk');
        $jenjang = $this->input->post('jenjang');
        if ($lokasi_kerja == '' and $unit_kerja == '' and $nik == '' and $nama == '' and $level == '' and $jabatan == '') {
            $filter_user = "";
        }
        if ($lokasi_kerja != '') {
            $filter_user = " and hr_pegawai.kd_cabang='$lokasi_kerja'";
        }
        if ($unit_kerja != '') {
            $filter_user = $filter_user . " and hr_pegawai.kd_unit_kerja='$unit_kerja'";
        }
        if ($nik != '') {
            $filter_user = $filter_user . " and hr_pegawai.nik ilike '%$nik%'";
        }
        if ($nama != '') {
            $filter_user = $filter_user . " and  hr_pegawai.nama ilike '%$nama%'";
        }
        if ($jabatan != '') {
            $filter_user = $filter_user . " and hr_pegawai.kd_jabatan='$jabatan'";
        }
        if ($level != '') {
            $filter_user = $filter_user . " and hr_pegawai.kd_level='$level'";
        }
        if ($status2 != '') {
            if ($status2 == 'Pegawai Tetap')
                $filter_user = $filter_user . " and hr_pegawai.kd_level != '0'";
            else
                $filter_user = $filter_user . " and hr_pegawai.kd_level = '0'";
        }
        if ($gender != '') {
            if ($gender == 'Perempuan')
                $filter_user = $filter_user . " and hr_pegawai_detail.gender = 'Perempuan'";
            else
                $filter_user = $filter_user . " and hr_pegawai_detail.gender = 'Laki-laki'";
        }
        if ($tahun_masuk != '') {
            $filter_user = $filter_user . "  AND to_char(hr_pegawai.tgl_masuk, 'YYYY') = '$tahun_masuk'";
        }
        if ($jenjang != '') {
            $filter_user = $filter_user . "  AND view_pendidikan_terakhir.jenjang = '$jenjang' ";
        }
        $u_kerja_temp = "";
        $get_unit_kerja = $this->db->query("select kd_unit_kerja from hr_unit_kerja_cabang where kd_cabang='000'");
        foreach ($get_unit_kerja->result_array() as $row) {
            $u_kerja_temp = $u_kerja_temp . " or hr_pegawai.kd_unit_kerja='" . $row['kd_unit_kerja'] . "'";
        }
        $status = $this->session->userdata('status');
        $nik_session = $this->session->userdata('nik_session');
        if ($grup_id != '4' && $grup_id != 14):
            $filter = " AND hr_pegawai.nik = '$nik_s'";
        else:
            $filter = "";
        endif;
        $query = "  SELECT DISTINCT(hr_pegawai.nik), hr_pegawai.nama, hr_pegawai.kd_level, hr_pegawai.apr, hr_pegawai.id,
                    to_char(hr_pegawai.tgl_masuk, 'dd-mm-yyyy') as tgl_masuk, to_char(hr_pegawai.tgl_capeg, 'dd-mm-yyyy') as tgl_capeg,                     
                    hr_pegawai_detail.g_depan, hr_pegawai_detail.g_belakang, hr_pegawai_detail.tmp_lahir, to_char(hr_pegawai.tgl_masuk, 'yyyy') as tahun_masuk, 
                    to_char(hr_pegawai_detail.tgl_lahir, 'dd-mm-yyyy') as tgl_lahir, hr_pegawai_detail.gender,                                
                    hr_ref_jabatan.nama_jabatan, hr_ref_unit_kerja.nama_unit_kerja, hr_ref_cabang.nama_cabang              
                    FROM hr_pegawai
                    LEFT JOIN hr_ref_jabatan ON hr_pegawai.kd_jabatan=hr_ref_jabatan.kd_jabatan
                    LEFT JOIN hr_ref_unit_kerja ON hr_pegawai.kd_unit_kerja=hr_ref_unit_kerja.kd_unit_kerja
                    LEFT JOIN hr_ref_cabang ON hr_pegawai.kd_cabang=hr_ref_cabang.kd_cabang 
                    LEFT JOIN hr_pegawai_detail ON hr_pegawai.nik=hr_pegawai_detail.nik
                    LEFT JOIN view_pendidikan_terakhir ON view_pendidikan_terakhir.nik = hr_pegawai.nik
                    WHERE (hr_pegawai.status_aktif='Aktif' OR hr_pegawai.status_aktif = 'Non Job')
                    AND length(hr_pegawai.kd_level) < 3  AND hr_pegawai.kd_level != 'ho' AND hr_pegawai_detail.apr = 'T'
                    $filter_user $filter $filter_pegawai  
                    LIMIT $this->limit OFFSET $this->offset";

        $q = $this->db->query($query);
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function print_seleksi() {
        $hasil = 0;
        $unit_kerja = $this->input->post('unit_kerja');
        $kd_jabatan = $this->session->userdata('kd_jabatan');
        $lokasi_kerja = $this->input->post('lokasi_kerja');
        $nik = $this->input->post('txtnik');
        $nama = $this->input->post('txtnama');
        $nik_s = $this->session->userdata('nik_session');
        $filter = "";
        $filter_user = "";
        $grup_id = "";
        $filter_pegawai = "";
        $kd_cabang_user = $this->session->userdata('cabang_user');
        $kd_unit_kerja_user = $this->session->userdata('kd_unit_kerja');
        $grup_id = $this->session->userdata('kd_roles');
        $jabatan = $this->input->post('jabatan');
        $level = $this->input->post('level');
        $status2 = $this->input->post('status');
        $gender = $this->input->post('gender');
        $tahun_masuk = $this->input->post('tahun_masuk');
        $jenjang = $this->input->post('jenjang');
        if ($lokasi_kerja == '' and $unit_kerja == '' and $nik == '' and $nama == '' and $level == '' and $jabatan == '') {
            $filter_user = "";
        }
        if ($lokasi_kerja != '') {
            $filter_user = " and hr_pegawai.kd_cabang='$lokasi_kerja'";
        }
        if ($unit_kerja != '') {
            $filter_user = $filter_user . " and hr_pegawai.kd_unit_kerja='$unit_kerja'";
        }
        if ($nik != '') {
            $filter_user = $filter_user . " and hr_pegawai.nik ilike '%$nik%'";
        }
        if ($nama != '') {
            $filter_user = $filter_user . " and  hr_pegawai.nama ilike '%$nama%'";
        }
        if ($jabatan != '') {
            $filter_user = $filter_user . " and hr_pegawai.kd_jabatan='$jabatan'";
        }
        if ($level != '') {
            $filter_user = $filter_user . " and hr_pegawai.kd_level='$level'";
        }
        if ($status2 != '') {
            if ($status2 == 'Pegawai Tetap')
                $filter_user = $filter_user . " and hr_pegawai.kd_level != '0'";
            else
                $filter_user = $filter_user . " and hr_pegawai.kd_level = '0'";
        }
        if ($gender != '') {
            if ($gender == 'Perempuan')
                $filter_user = $filter_user . " and hr_pegawai_detail.gender = 'Perempuan'";
            else
                $filter_user = $filter_user . " and hr_pegawai_detail.gender = 'Laki-laki'";
        }
        if ($tahun_masuk != '') {
            $filter_user = $filter_user . "  AND to_char(hr_pegawai.tgl_masuk, 'YYYY') = '$tahun_masuk'";
        }
        if ($jenjang != '') {
            $filter_user = $filter_user . "  AND view_pendidikan_terakhir.jenjang = '$jenjang' ";
        }
        $u_kerja_temp = "";
        $get_unit_kerja = $this->db->query("select kd_unit_kerja from hr_unit_kerja_cabang where kd_cabang='000'");
        foreach ($get_unit_kerja->result_array() as $row) {
            $u_kerja_temp = $u_kerja_temp . " or hr_pegawai.kd_unit_kerja='" . $row['kd_unit_kerja'] . "'";
        }
        $status = $this->session->userdata('status');
        $nik_session = $this->session->userdata('nik_session');
        if ($grup_id != '4' && $grup_id != 14):
            $filter = " AND hr_pegawai.nik = '$nik_s'";
        else:
            $filter = "";
        endif;
        $query = "  SELECT DISTINCT(hr_pegawai.nik), hr_pegawai.nama, hr_pegawai.kd_level, hr_pegawai.apr, hr_pegawai.id,
                    to_char(hr_pegawai.tgl_masuk, 'dd-mm-yyyy') as tgl_masuk, to_char(hr_pegawai.tgl_capeg, 'dd-mm-yyyy') as tgl_capeg,                     
                    hr_pegawai_detail.g_depan, hr_pegawai_detail.g_belakang, hr_pegawai_detail.tmp_lahir, 
                    to_char(hr_pegawai_detail.tgl_lahir, 'dd-mm-yyyy') as tgl_lahir, hr_pegawai_detail.gender,                                
                    hr_ref_jabatan.nama_jabatan, hr_ref_unit_kerja.nama_unit_kerja, hr_ref_cabang.nama_cabang              
                    FROM hr_pegawai
                    LEFT JOIN hr_ref_jabatan ON hr_pegawai.kd_jabatan=hr_ref_jabatan.kd_jabatan
                    LEFT JOIN hr_ref_unit_kerja ON hr_pegawai.kd_unit_kerja=hr_ref_unit_kerja.kd_unit_kerja
                    LEFT JOIN hr_ref_cabang ON hr_pegawai.kd_cabang=hr_ref_cabang.kd_cabang 
                    LEFT JOIN hr_pegawai_detail ON hr_pegawai.nik=hr_pegawai_detail.nik
                    LEFT JOIN view_pendidikan_terakhir ON view_pendidikan_terakhir.nik = hr_pegawai.nik
                    WHERE (hr_pegawai.status_aktif='Aktif' OR hr_pegawai.status_aktif = 'Non Job')
                    AND length(hr_pegawai.kd_level) < 3  AND hr_pegawai.kd_level != 'ho' AND hr_pegawai_detail.apr = 'T'
                    $filter_user $filter $filter_pegawai";
        return $query;
    }

    function tambah_pegawai_baru_mdl() {

        $tgl_masuk_pegawai = '1900-01-01';
        $apr_by = $this->session->userdata('nik_session');
        $apr_date = date("Y-m-d");

        /* hr_pegawai */
        $nama_pegawai = $this->input->post('txtnama_pegawai');
        $nik = $this->input->post('nik');
        $gelar_depan = $this->input->post('txt_gelar_depan');
        $gelar_belakang_pegawai = $this->input->post('txt_gelar_belakang_pegawai');
        $tmp_lahir = $this->input->post('txt_tmp_lahir');
        $gol_darah = $this->input->post('select_gol_darah');
        $tgl_lahir = $this->input->post('txt_tgl_lahir');
        $gender = $this->input->post('select_jenis_kelamin_pegawai');
        $select_status_kawin_pegawai = $this->input->post('select_status_kawin_pegawai');
        $agama_pagawai = $this->input->post('agama_pagawai');
        $suku_marga_pegawai = $this->input->post('txt_suku_marga_pegawai');
        $alamat_pegawai = $this->input->post('txt_alamat_pegawai');
        $rtrw_pegawai = $this->input->post('txt_rtrw_pegawai');
        $desa_kelurahan_pegawai = $this->input->post('txt_desa_kelurahan_pegawai');
        $kecamatan = $this->input->post('txt_kecamatan');
        $kab_or_kota_pegawai = $this->input->post('txt_kab_or_kota_pegawai');
        $kode_pos = $this->input->post('txt_kode_pos');
        $prov_pegawai = $this->input->post('txt_prov_pegawai');
        $telf_pegawai = $this->input->post('txt_telf_pegawai');
        $hp_pegawai = $this->input->post('txt_hp_pegawai');



        $email = $this->input->post('txtemail');
        $j_pegawai = $this->input->post('status_kerja_pegawai');
        $status_pegawai = $this->input->post('status_aktif_pegawai');
        $kebangsaan = $this->input->post('txt_kebangsaan');
        $alamat = $this->input->post('txt_alamat_pegawai');
        $pasangan_nama = $this->input->post('txtnama_istri');
        $pasangan_tmp_lahir = $this->input->post('txt_tmpt_lahir_istri');
        $pasangan_agama = $this->input->post('txt_agama_istri');
        $pasangan_pendidikan = $this->input->post('select_pendidikan_istri');
        $pasangan_pekerjaan = $this->input->post('select_pekerjaan_istri');
        $pasangan_status = $this->input->post('select_status_pekerjaan_istri');

        $ayah_nama = $this->input->post('ayah_nama');
        $ayah_tmp_lahir = $this->input->post('ayah_tmplahir');

        $ayah_agama = $this->input->post('ayah_agama');
        $ayah_pendidikan = $this->input->post('ayah_pendidikan');
        $ayah_pekerjaan = $this->input->post('ayah_pekerjaan');
        $ayah_status = $this->input->post('ayah_status');
        $ayah_alamat = $this->input->post('ayah_alamat');


        $ibu_nama = $this->input->post('ibu_nama');
        $ibu_tmp_lahir = $this->input->post('ibu_tmplahir');
        $ibu_agama = $this->input->post('ibu_agama');
        $ibu_pendidikan = $this->input->post('ibu_pendidikan');
        $ibu_pekerjaan = $this->input->post('ibu_pekerjaan');
        $ibu_status = $this->input->post('ibu_status');
        $ibu_alamat = $this->input->post('ibu_alamat');


        $ayah_mertua_nama = $this->input->post('mertua_laki_nama');
        $ayah_mertua_tmp_lahir = $this->input->post('mertua_laki_tmp_lahir');
        $ayah_mertua_agama = $this->input->post('select_agama_mertua_laki');
        $ayah_mertua_pendidikan = $this->input->post('mertua_laki_pendidikan');
        $ayah_mertua_pekerjaan = $this->input->post('mertua_laki_pekerjaan');
        $ayah_mertua_status = $this->input->post('mertua_laki_status');
        $ayah_mertua_alamat = $this->input->post('mertua_laki_alamat');


        $ibu_mertua_nama = $this->input->post('mertua_perempuan_nama');
        $ibu_mertua_tmp_lahir = $this->input->post('mertua_perempuan_tmp_lahir');
        $ibu_mertua_agama = $this->input->post('mertua_perempuan_agama');
        $ibu_mertua_pendidikan = $this->input->post('mertua_perempuan_pendidikan');
        $ibu_mertua_pekerjaan = $this->input->post('mertua_perempuan_pekerjaan');
        $ibu_mertua_status = $this->input->post('mertua_perempuan_status');
        $ibu_mertua_alamat = $this->input->post('ibu_mertua_alamat');

        /* mutasi */

        $kd_jabatan = $this->input->post('select_jabatan');
        $kd_unit_kerja = $this->input->post('select_unit_kerja');
        $kd_lokasi = $this->input->post('select_lokasi_kerja');

        /* Peminta */
        $peminta = $this->input->post('peminta');
        /* Pangkat */
        $select_pangkat = $this->input->post('select_pangkat');
        /* Seleksi */
        $noid_seleksi = $this->input->post('no_seleksi');
        /* Date Properties */
        $tgl_capeg = $this->input->post('txt_tgl_capeg');
        $tgl_masuk_pegawai = $this->input->post('txt_tgl_masuk_pegawai');
        $no_sk = $this->input->post('no_sk');
        $tgl_sk = date('Y-m-d', strtotime($this->input->post('tgl_sk')));
        $roles_id = $this->input->post('grup_roles');
        switch ($gender) {
            case 'Laki-laki':
                $gender = "L";
                break;
            case 'Perempuan':
                $gender = "P";
                break;
        }

        switch ($select_status_kawin_pegawai) {
            case 'Kawin':
                $select_status_kawin_pegawai = "K";
                break;
            case 'Belum Kawin':
                $select_status_kawin_pegawai = "BK";
                break;
            case 'DUDA':
                $select_status_kawin_pegawai = "D";
                break;
            case 'JANDA':
                $select_status_kawin_pegawai = "J";
                break;
        }

        $count_jumlah_anak = $this->db->query("select count(nik) as jumlah_anak from hr_mpeg_anak where nik='$nik'");
        foreach ($count_jumlah_anak->result_array() as $row) {
            $jumlah_anak = $row['jumlah_anak'];
        }
        if ($select_status_kawin_pegawai == 'BK' and $jumlah_anak == '') {
            $k_natura = "TK";
            $ptkp = "K";
        }
        if ($select_status_kawin_pegawai == 'K' and $jumlah_anak == '') {
            $k_natura = "k0";
            $ptkp = "K";
        }
        if ($select_status_kawin_pegawai == 'K' and $jumlah_anak == '1') {
            $k_natura = "k1";
            $ptkp = "K";
        }
        if ($select_status_kawin_pegawai == 'K' and $jumlah_anak == '2') {
            $k_natura = "k2";
            $ptkp = "K";
        }
        if ($select_status_kawin_pegawai == 'K' and $jumlah_anak == '3') {
            $k_natura = "k3";
            $ptkp = "K";
        }
        if ($tgl_lahir == '') {
            $tgl_lahir = '1900-01-01';
        } else {
            $tgl_lahir = explode("-", $tgl_lahir);
            $hari = $tgl_lahir[0];
            $bulan = $tgl_lahir[1];
            $tahun = $tgl_lahir[2];
            $tgl_lahir = "$tahun-$bulan-$hari";
        }
        if ($tgl_masuk_pegawai == '') {
            $tgl_masuk_pegawai = '1900-01-01';
        } else {
            $tgl_masuk_pegawai = explode("-", $tgl_masuk_pegawai);
            $hari = $tgl_masuk_pegawai[0];
            $bulan = $tgl_masuk_pegawai[1];
            $tahun = $tgl_masuk_pegawai[2];
            $tgl_masuk_pegawai = "$tahun-$bulan-$hari";
        }
        if ($tgl_capeg == '') {
            $tgl_capeg = '1900-01-01';
        } else {
            $tgl_capeg = explode("-", $tgl_capeg);
            $hari = $tgl_capeg[0];
            $bulan = $tgl_capeg[1];
            $tahun = $tgl_capeg[2];
            $tgl_capeg = "$tahun-$bulan-$hari";
        }
        if ($pasangan_tgl_lahir == '') {
            $pasangan_tgl_lahir = '1900-01-01';
        } else {
            $pasangan_tgl_lahir = explode("-", $pasangan_tgl_lahir);
            $hari = $pasangan_tgl_lahir[0];
            $bulan = $pasangan_tgl_lahir[1];
            $tahun = $pasangan_tgl_lahir[2];
            $pasangan_tgl_lahir = "$tahun-$bulan-$hari";
        }
        if ($ibu_mertua_tgl_lahir == '') {
            $ibu_mertua_tgl_lahir = '1900-01-01';
        } else {
            $ibu_mertua_tgl_lahir = explode("-", $ibu_mertua_tgl_lahir);
            $hari = $ibu_mertua_tgl_lahir[0];
            $bulan = $ibu_mertua_tgl_lahir[1];
            $tahun = $ibu_mertua_tgl_lahir[2];
            $ibu_mertua_tgl_lahir = "$tahun-$bulan-$hari";
        }
        if ($ibu_tgl_lahir == '') {
            $ibu_tgl_lahir = '1900-01-01';
        } else {
            $ibu_tgl_lahir = explode("-", $ibu_tgl_lahir);
            $hari = $ibu_tgl_lahir[0];
            $bulan = $ibu_tgl_lahir[1];
            $tahun = $ibu_tgl_lahir[2];
            $ibu_tgl_lahir = "$tahun-$bulan-$hari";
        }
        if ($ayah_tgl_lahir == '') {
            $ayah_tgl_lahir = '1900-01-01';
        } else {
            $ayah_tgl_lahir = explode("-", $ayah_tgl_lahir);
            $hari = $ayah_tgl_lahir[0];
            $bulan = $ayah_tgl_lahir[1];
            $tahun = $ayah_tgl_lahir[2];
            $ayah_tgl_lahir = "$tahun-$bulan-$hari";
        }
        if ($ayah_mertua_tgl_lahir == '') {
            $ayah_mertua_tgl_lahir = '1900-01-01';
        } else {
            $ayah_mertua_tgl_lahir = explode("-", $ayah_mertua_tgl_lahir);
            $hari = $ayah_mertua_tgl_lahir[0];
            $bulan = $ayah_mertua_tgl_lahir[1];
            $tahun = $ayah_mertua_tgl_lahir[2];
            $ayah_mertua_tgl_lahir = "$tahun-$bulan-$hari";
        }
        $data_pegawai = array(
            'nik' => $nik,
            'nama' => $nama_pegawai,
            'kd_level' => '0',
            'status_aktif' => 'Aktif',
            'tgl_capeg' => $tgl_capeg,
            'tgl_masuk' => $tgl_masuk_pegawai,
            'kd_unit_kerja' => $kd_unit_kerja,
            'kd_jabatan' => $kd_jabatan,
            'kd_level' => '0',
            'tanggal_sk' => $tgl_sk,
            'no_sk' => $no_sk,
            'status_kerja' => $j_pegawai,
            'kd_cabang' => $kd_lokasi,
            'apr' => 'T',
            'apr_by' => $apr_by,
            'apr_tanggal' => $apr_date
        );

        $data_detail = array(
            'nik' => $nik,
            'nama' => $nama_pegawai,
            'tmp_lahir' => $tmp_lahir,
            'gender' => $gender,
            'g_depan' => $gelar_depan,
            'g_belakang' => $gelar_belakang_pegawai,
            'gender' => $gender,
            'tgl_lahir' => $tgl_lahir,
            'kebangsaan' => $kebangsaan,
            'foto' => '',
            'alamat' => $alamat,
            'rtrw' => $rtrw_pegawai,
            'kelurahan' => $desa_kelurahan_pegawai,
            'kecamatan' => $kecamatan,
            'kota' => $kab_or_kota_pegawai,
            'propinsi' => $prov_pegawai,
            'kd_pos' => $kode_pos,
            'telpon' => $telf_pegawai,
            'email' => $email,
            'mobile' => $hp_pegawai,
            'suku' => $suku_marga_pegawai,
            'agama' => $agama_pagawai,
            'status_kawin' => $select_status_kawin_pegawai,
            'pasangan_nama' => $pasangan_nama,
            'pasangan_pekerjaan' => $pasangan_pekerjaan,
            'pasangan_tmp_lahir' => $pasangan_tmp_lahir,
            'pasangan_agama' => $pasangan_agama,
            'pasangan_pendidikan' => $pasangan_pendidikan,
            'pasangan_status' => $pasangan_status,
            'ayah_nama' => $ayah_nama,
            'ayah_alamat' => $ayah_alamat,
            'ayah_pekerjaan' => $ayah_pekerjaan,
            'ayah_tmp_lahir' => $ayah_tmp_lahir,
            'ayah_agama' => $ayah_agama,
            'ayah_pendidikan' => $ayah_pendidikan,
            'ayah_status' => $ayah_status,
            'ibu_nama' => $ibu_nama,
            'ibu_alamat' => $ibu_alamat,
            'ibu_pekerjaan' => $ibu_pekerjaan,
            'ibu_tmp_lahir' => $ibu_tmp_lahir,
            'ibu_agama' => $ibu_agama,
            'ibu_pendidikan' => $ibu_pendidikan,
            'ibu_status' => $ibu_status,
            'mertua_laki_nama' => $ayah_mertua_nama,
            'mertua_laki_alamat' => $ayah_mertua_alamat,
            'mertua_laki_pekerjaan' => $ayah_mertua_pekerjaan,
            'mertua_laki_tmp_lahir' => $ayah_mertua_tmp_lahir,
            'mertua_laki_agama' => $ayah_mertua_agama,
            'mertua_laki_pendidikan' => $ayah_mertua_pendidikan,
            'mertua_laki_status' => $ayah_mertua_status,
            'mertua_perempuan_nama' => $ibu_mertua_nama,
            'mertua_perempuan_alamat' => $ibu_mertua_alamat,
            'mertua_perempuan_pekerjaan' => $ibu_mertua_pekerjaan,
            'mertua_perempuan_tmp_lahir' => $ibu_mertua_tmp_lahir,
            'mertua_perempuan_agama' => $ibu_mertua_agama,
            'mertua_perempuan_pendidikan' => $ibu_mertua_pendidikan,
            'mertua_perempuan_status' => $ibu_mertua_status,
            /* 'gol_darah'=>$gol_darah, */
            'pasangan_tgl_nikah' => $pasangan_tgl_nikah,
            'pasangan_tgl_lahir' => $pasangan_tgl_lahir,
            'ayah_tgl_lahir' => $ayah_tgl_lahir,
            'ibu_tgl_lahir' => $ibu_tgl_lahir,
            'mertua_laki_tgl_lahir' => $ayah_mertua_tgl_lahir,
            'mertua_perempuan_tgl_lahir' => $ibu_mertua_tgl_lahir
        );

        $potongan_gaji = $this->db->query("select * from hr_ref_potongan_gaji");
        foreach ($potongan_gaji->result_array() as $row) {
            $data_potongan_gaji = array
                (
                'nik' => $nik,
                'kd_potongan_gaji' => $row['kd_potongan_gaji'],
                'nominal' => $row['nominal']
            );

            $this->db->insert('hr_setup_potongan_gaji', $data_potongan_gaji);
        }


        $data_mutasi = array(
            'nik' => $nik,
            'kd_unit_kerja' => $kd_unit_kerja,
            'kd_jabatan' => $kd_jabatan,
            'kd_level' => $select_pangkat,
            'kd_cabang' => $kd_lokasi,
            'apr_by' => $apr_by,
            'apr_tanggal' => $apr_date,
            'tanggal_sk' => $tgl_sk,
            'no_sk' => $no_sk,
            'masa_kerja' => '0',
            'status' => 'T'
        );

        $data_pangkat = array(
            'nik' => $nik,
            'kd_unit_kerja' => $kd_unit_kerja,
            'kd_jabatan' => $kd_jabatan,
            'kd_level' => $select_pangkat,
            'kd_cabang' => $kd_lokasi,
            'apr_by' => $apr_by,
            'tanggal_sk' => $tgl_sk,
            'no_sk' => $no_sk,
            'apr_tanggal' => $apr_date,
            'status' => 'T'
        );


        $nilai = $select_pangkat * 10;

        $data_penilaian = array(
            'nik' => $nik,
            'keterangan' => 'Pegawai Baru',
            'aspek' => 'Pegawai Baru',
            'nilai' => $nilai
        );


        $data_setup_tunjangan = array(
            'nik' => $nik,
            'jumlah_anak' => $jumlah_anak,
            'persentase_gaji' => '100',
            'nilai_kontrak' => '0',
            'status_keluarga' => 'X/1',
            'status_ptkp' => $ptkp,
            'kelompok_natura' => 'k2',
            'status_ptkp' => 'K'
        );

        $data_user = array
            (
            'nik' => $nik,
            'user_name' => $nik,
            'user_password' => md5($nik),
            'roles_id' => $roles_id
        );


        $this->db->insert('hr_pegawai', $data_pegawai);
        $this->db->insert('hr_pegawai_detail', $data_detail);
        $this->db->insert('hr_jabatan', $data_mutasi);
        $this->db->insert('hr_setup_tunjangan_sejahtera', $data_setup_tunjangan);
        $this->db->insert('hr_pangkat', $data_pangkat);
        $this->db->insert('hr_penilaian', $data_penilaian);
        $this->db->insert('hr_user', $data_user);
        $this->db->query("update hr_permintaan_pegawai set status='T' where permintaan_pegawai_id='$peminta'");
        $this->db->query("update hr_seleksi_pegawai set status_seleksi='Diperkerjakan' where no_seleksi='$noid_seleksi'");

        $q0 = $this->db->query("select user_id from hr_user where nik='$nik'");
        foreach ($q0->result_array() as $row) {
            $user_id = $row['user_id'];
        }

        $q_hr_roles = $this->db->query("select * from hr_roles where grup_id='$roles_id'");
        foreach ($q_hr_roles->result_array() as $row) {
            $id_menu = $row['menu_id'];
            $id_grup = $row['grup_id'];

            $is_view = $row['is_view'];
            $is_add = $row['is_add'];
            $is_edit = $row['is_edit'];
            $is_delete = $row['is_delete'];
            $is_import = $row['is_import'];
            $is_print = $row['is_print'];
            $is_approve = $row['is_approve'];
            if ($is_view == 't') {
                $is_view = 'y';
            } else {
                $is_view = 'f';
            }
            if ($is_add == 't') {
                $is_add = 'y';
            } else {
                $is_add = 'f';
            }
            if ($is_edit == 't') {
                $is_edit = 'y';
            } else {
                $is_edit = 'f';
            }
            if ($is_delete == 't') {
                $is_delete = 'y';
            } else {
                $is_delete = 'f';
            }
            if ($is_import == 't') {
                $is_import = 'y';
            } else {
                $is_import = 'f';
            }
            if ($is_print == 'T') {
                $is_print = 'y';
            } else {
                $is_print = 'f';
            }
            if ($is_approve == 'T') {
                $is_approve = 'y';
            } else {
                $is_approve = 'f';
            }

            $this->db->query(
                    "insert into hr_user_akses (kd_menu,kd_grup,userid,is_view,is_add,is_edit,is_del,is_import,is_print,is_apr)  values ('$id_menu','$roles_id','$user_id','$is_view','$is_add','$is_edit','$is_delete','$is_import','$is_print','$is_approve')");
        }
    }

    function edit_employee_mdl() {
        $tipe = 'UPDATE';
        $apr_by = $this->session->userdata('nik_session');
        $apr_date = date("Y-m-d");
        $kd_roles = $this->session->userdata('kd_roles');
        $apr = "";
        if ($kd_roles == 4) {
            $apr = "T";
        } else {
            $apr = "F";
        }

        $nama_pegawai = $this->input->post('txtnama_pegawai');
        $nik = $this->input->post('txtnik_hide');
        $gelar_depan = $this->input->post('txt_gelar_depan');
        $gelar_belakang_pegawai = $this->input->post('txt_gelar_belakang_pegawai');
        $tmp_lahir = $this->input->post('txt_tmp_lahir');
        $gol_darah = $this->input->post('select_gol_darah');
        $tgl_lahir = $this->input->post('txt_tgl_lahir');
        $gender = $this->input->post('select_jenis_kelamin_pegawai');
        $select_status_kawin_pegawai = $this->input->post('select_status_kawin_pegawai');
        $agama_pagawai = $this->input->post('agama_pagawai');
        $suku_marga_pegawai = $this->input->post('txt_suku_marga_pegawai');
        $alamat_pegawai = $this->input->post('txt_alamat_pegawai');
        $rtrw_pegawai = $this->input->post('txt_rtrw_pegawai');
        $desa_kelurahan_pegawai = $this->input->post('txt_desa_kelurahan_pegawai');
        $kecamatan = $this->input->post('txt_kecamatan');
        $kab_or_kota_pegawai = $this->input->post('txt_kab_or_kota_pegawai');
        $kode_pos = $this->input->post('txt_kode_pos');
        $prov_pegawai = $this->input->post('txt_prov_pegawai');
        $telf_pegawai = $this->input->post('txt_telf_pegawai');
        $hp_pegawai = $this->input->post('txt_hp_pegawai');

        $email = $this->input->post('txtemail');
        $j_pegawai = $this->input->post('status_kerja_pegawai');
        $status_pegawai = $this->input->post('status_aktif_pegawai');
        $kebangsaan = $this->input->post('txt_kebangsaan');
        $alamat = $this->input->post('txt_alamat_pegawai');
        $tgl_capeg = $this->input->post('txt_tgl_capeg');
        $tgl_masuk_pegawai = $this->input->post('txt_tgl_masuk_pegawai');



        $pasangan_nama = $this->input->post('txtnama_istri');
        $pasangan_tmp_lahir = $this->input->post('txt_tmpt_lahir_istri');
        $pasangan_tgl_lahir = $this->input->post('txt_tgl_lahir_istri');
        $pasangan_agama = $this->input->post('txt_agama_istri');
        $pasangan_pendidikan = $this->input->post('select_pendidikan_istri');
        $pasangan_pekerjaan = $this->input->post('select_pekerjaan_istri');
        $pasangan_tgl_nikah = $this->input->post('select_tgl_pernikahan_istri');
        $pasangan_status = $this->input->post('select_status_istri');


        $ayah_nama = $this->input->post('ayah_nama');
        $ayah_tmp_lahir = $this->input->post('ayah_tmplahir');
        $ayah_tgl_lahir = $this->input->post('ayah_tgllahir');
        $ayah_agama = $this->input->post('ayah_agama');
        $ayah_pendidikan = $this->input->post('ayah_pendidikan');
        $ayah_pekerjaan = $this->input->post('ayah_pekerjaan');
        $ayah_status = $this->input->post('ayah_status');
        $ayah_alamat = $this->input->post('ayah_alamat');


        $ibu_nama = $this->input->post('ibu_nama');
        $ibu_tmp_lahir = $this->input->post('ibu_tmplahir');
        $ibu_tgl_lahir = $this->input->post('ibu_tgllahir');
        $ibu_agama = $this->input->post('ibu_agama');
        $ibu_pendidikan = $this->input->post('ibu_pendidikan');
        $ibu_pekerjaan = $this->input->post('ibu_pekerjaan');
        $ibu_status = $this->input->post('ibu_status');
        $ibu_alamat = $this->input->post('ibu_alamat');


        $ayah_mertua_nama = $this->input->post('mertua_laki_nama');
        $ayah_mertua_tmp_lahir = $this->input->post('mertua_laki_tmp_lahir');
        $ayah_mertua_tgl_lahir = $this->input->post('mertua_laki_tgl_lahir');
        $ayah_mertua_agama = $this->input->post('select_agama_mertua_laki');
        $ayah_mertua_pendidikan = $this->input->post('mertua_laki_pendidikan');
        $ayah_mertua_pekerjaan = $this->input->post('mertua_laki_pekerjaan');
        $ayah_mertua_status = $this->input->post('mertua_laki_status');
        $ayah_mertua_alamat = $this->input->post('mertua_laki_alamat');


        $ibu_mertua_nama = $this->input->post('mertua_perempuan_nama');
        $ibu_mertua_tmp_lahir = $this->input->post('mertua_perempuan_tmp_lahir');
        $ibu_mertua_tgl_lahir = $this->input->post('mertua_perempuan_tgl_lahir');
        $ibu_mertua_agama = $this->input->post('mertua_perempuan_agama');
        $ibu_mertua_pendidikan = $this->input->post('mertua_perempuan_pendidikan');
        $ibu_mertua_pekerjaan = $this->input->post('mertua_perempuan_pekerjaan');
        $ibu_mertua_status = $this->input->post('mertua_perempuan_status');
        $ibu_mertua_alamat = $this->input->post('ibu_mertua_alamat');
        $norek = $this->input->post('no_rek_peg');

        $status_keluarga = "";
        $ptkp = "";
        $k_natura = "";

        $lev_pegawai = $this->db->query("select kd_level from hr_pegawai where nik='$nik'");
        foreach ($lev_pegawai->result_array() as $row) {
            $kd_level = $row['kd_level'];
        }

        if ($tgl_lahir == '') {
            $tgl_lahir = '1900-01-01';
        } else {
            $tgl_lahir = explode("-", $tgl_lahir);
            $hari = $tgl_lahir[0];
            $bulan = $tgl_lahir[1];
            $tahun = $tgl_lahir[2];
            $tgl_lahir = "$tahun-$bulan-$hari";
        }
        if ($tgl_masuk_pegawai == '') {
            $tgl_masuk_pegawai = '1900-01-01';
        } else {
            $tgl_masuk_pegawai = explode("-", $tgl_masuk_pegawai);
            $hari = $tgl_masuk_pegawai[0];
            $bulan = $tgl_masuk_pegawai[1];
            $tahun = $tgl_masuk_pegawai[2];
            $tgl_masuk_pegawai = "$tahun-$bulan-$hari";
        }

        if ($tgl_capeg == '') {
            $tgl_capeg = '1900-01-01';
        } else {
            $tgl_capeg = explode("-", $tgl_capeg);
            $hari = $tgl_capeg[0];
            $bulan = $tgl_capeg[1];
            $tahun = $tgl_capeg[2];
            $tgl_capeg = "$tahun-$bulan-$hari";
        }

        if ($pasangan_tgl_lahir == '') {
            $pasangan_tgl_lahir = '1900-01-01';
        } else {
            $pasangan_tgl_lahir = explode("-", $pasangan_tgl_lahir);
            $hari = $pasangan_tgl_lahir[0];
            $bulan = $pasangan_tgl_lahir[1];
            $tahun = $pasangan_tgl_lahir[2];
            $pasangan_tgl_lahir = "$tahun-$bulan-$hari";
        }

        if ($pasangan_tgl_nikah == '') {
            $pasangan_tgl_nikah = '1900-01-01';
        } else {
            $pasangan_tgl_nikah = explode("-", $pasangan_tgl_nikah);
            $hari = $pasangan_tgl_nikah[0];
            $bulan = $pasangan_tgl_nikah[1];
            $tahun = $pasangan_tgl_nikah[2];
            $pasangan_tgl_nikah = "$tahun-$bulan-$hari";
        }


        if ($ibu_mertua_tgl_lahir == '') {
            $ibu_mertua_tgl_lahir = '1900-01-01';
        } else {
            $ibu_mertua_tgl_lahir = explode("-", $ibu_mertua_tgl_lahir);
            $hari = $ibu_mertua_tgl_lahir[0];
            $bulan = $ibu_mertua_tgl_lahir[1];
            $tahun = $ibu_mertua_tgl_lahir[2];
            $ibu_mertua_tgl_lahir = "$tahun-$bulan-$hari";
        }

        if ($ibu_tgl_lahir == '') {
            $ibu_tgl_lahir = '1900-01-01';
        } else {
            $ibu_tgl_lahir = explode("-", $ibu_tgl_lahir);
            $hari = $ibu_tgl_lahir[0];
            $bulan = $ibu_tgl_lahir[1];
            $tahun = $ibu_tgl_lahir[2];
            $ibu_tgl_lahir = "$tahun-$bulan-$hari";
        }

        if ($ayah_tgl_lahir == '') {
            $ayah_tgl_lahir = '1900-01-01';
        } else {
            $ayah_tgl_lahir = explode("-", $ayah_tgl_lahir);
            $hari = $ayah_tgl_lahir[0];
            $bulan = $ayah_tgl_lahir[1];
            $tahun = $ayah_tgl_lahir[2];
            $ayah_tgl_lahir = "$tahun-$bulan-$hari";
        }

        if ($ayah_mertua_tgl_lahir == '') {
            $ayah_mertua_tgl_lahir = '1900-01-01';
        } else {
            $ayah_mertua_tgl_lahir = explode("-", $ayah_mertua_tgl_lahir);
            $hari = $ayah_mertua_tgl_lahir[0];
            $bulan = $ayah_mertua_tgl_lahir[1];
            $tahun = $ayah_mertua_tgl_lahir[2];
            $ayah_mertua_tgl_lahir = "$tahun-$bulan-$hari";
        }

        if ($pasangan_tgl_lahir == '') {
            $pasangan_tgl_lahir = '1900-01-01';
        }
        if ($ibu_mertua_tgl_lahir == '') {
            $ibu_mertua_tgl_lahir = '1900-01-01';
        }
        if ($ibu_tgl_lahir == '') {
            $ibu_tgl_lahir = '1900-01-01';
        }
        if ($ayah_tgl_lahir == '') {
            $ayah_tgl_lahir = '1900-01-01';
        }
        if ($ayah_mertua_tgl_lahir == '') {
            $ayah_mertua_tgl_lahir = '1900-01-01';
        }
        if ($pasangan_tgl_nikah == '') {
            $pasangan_tgl_nikah = '1900-01-01';
        }





        $roles_id = $this->input->post('grup_roles');






        switch ($gender) {
            case 'P':
                $gender = "Perempuan";
                break;
            case 'L':
                $gender = "Laki-laki";
                break;
        }

        switch ($select_status_kawin_pegawai) {
            case 'K':
                $select_status_kawin_pegawai = "Kawin";
                break;
            case 'BK':
                $select_status_kawin_pegawai = "Belum Kawin";
                break;
            case 'D':
                $select_status_kawin_pegawai = "Duda";
                break;
            case 'J':
                $select_status_kawin_pegawai = "Janda";
                break;
        }

        $data_detail = array(
            'nik' => $nik,
            'nama' => $nama_pegawai,
            'g_depan' => $gelar_depan,
            'g_belakang' => $gelar_belakang_pegawai,
            'tmp_lahir' => $tmp_lahir,
            'tgl_lahir' => $tgl_lahir,
            'gol_darah' => $gol_darah,
            'suku' => $suku_marga_pegawai,
            'agama' => $agama_pagawai,
            'status_kawin' => $select_status_kawin_pegawai,
            'kebangsaan' => $kebangsaan,
            'foto' => '',
            'gender' => $gender,
            'alamat' => $alamat,
            'rtrw' => $rtrw_pegawai,
            'kelurahan' => $desa_kelurahan_pegawai,
            'kecamatan' => $kecamatan,
            'kota' => $kab_or_kota_pegawai,
            'propinsi' => $prov_pegawai,
            'kd_pos' => $kode_pos,
            'telpon' => $telf_pegawai,
            'email' => $email,
            'mobile' => $hp_pegawai,
            'pasangan_nama' => $pasangan_nama,
            'pasangan_pekerjaan' => $pasangan_pekerjaan,
            'pasangan_tmp_lahir' => $pasangan_tmp_lahir,
            'pasangan_tgl_lahir' => $pasangan_tgl_lahir,
            'pasangan_agama' => $pasangan_agama,
            'pasangan_pendidikan' => $pasangan_pendidikan,
            'pasangan_tgl_nikah' => $pasangan_tgl_nikah,
            'pasangan_status' => $pasangan_status,
            'ayah_nama' => $ayah_nama,
            'ayah_alamat' => $ayah_alamat,
            'ayah_pekerjaan' => $ayah_pekerjaan,
            'ayah_tmp_lahir' => $ayah_tmp_lahir,
            'ayah_tgl_lahir' => $ayah_tgl_lahir,
            'ayah_agama' => $ayah_agama,
            'ayah_pendidikan' => $ayah_pendidikan,
            'ayah_status' => $ayah_status,
            'ibu_nama' => $ibu_nama,
            'ibu_alamat' => $ibu_alamat,
            'ibu_pekerjaan' => $ibu_pekerjaan,
            'ibu_tmp_lahir' => $ibu_tmp_lahir,
            'ibu_tgl_lahir' => $ibu_tgl_lahir,
            'ibu_agama' => $ibu_agama,
            'ibu_pendidikan' => $ibu_pendidikan,
            'ibu_status' => $ibu_status,
            'mertua_laki_nama' => $ayah_mertua_nama,
            'mertua_laki_alamat' => $ayah_mertua_alamat,
            'mertua_laki_pekerjaan' => $ayah_mertua_pekerjaan,
            'mertua_laki_tmp_lahir' => $ayah_mertua_tmp_lahir,
            'mertua_laki_tgl_lahir' => $ayah_mertua_tgl_lahir,
            'mertua_laki_agama' => $ayah_mertua_agama,
            'mertua_laki_pendidikan' => $ayah_mertua_pendidikan,
            'mertua_laki_status' => $ayah_mertua_status,
            'mertua_perempuan_nama' => $ibu_mertua_nama,
            'mertua_perempuan_alamat' => $ibu_mertua_alamat,
            'mertua_perempuan_pekerjaan' => $ibu_mertua_pekerjaan,
            'mertua_perempuan_tmp_lahir' => $ibu_mertua_tmp_lahir,
            'mertua_perempuan_tgl_lahir' => $ibu_mertua_tgl_lahir,
            'mertua_perempuan_agama' => $ibu_mertua_agama,
            'mertua_perempuan_pendidikan' => $ibu_mertua_pendidikan,
            'mertua_perempuan_status' => $ibu_mertua_status,
            'nik_tmp' => $nik,
            'apr' => $apr,
            'rekening' => $norek
        );

        $this->db->query("update 
        hr_pegawai
        set 
        nama='$nama_pegawai', 
        tgl_masuk='$tgl_masuk_pegawai',
        tgl_capeg='$tgl_capeg',
        status_aktif='$status_pegawai',
        status_kerja='$j_pegawai',
        apr='$apr',
        apr_by='$apr_by',
        apr_tanggal='$apr_date'
        where nik='$nik'");

        if ($kd_roles != 4) {
            $this->db->insert('hr_pegawai_detail', $data_detail);
            $this->db->insert('hr_pegawai_detail', $data_detail);
        }

        if ($kd_roles == 4) {
            $this->db->where('nik', $nik);
            $this->db->update('hr_pegawai_detail', $data_detail);
        }

        //$this->master_pegawai_model->sendmail($tipe,$nik);
    }

    function compare_1($nik) {
        $query = $this->db->query("SELECT   
        hr_pegawai.nik, 
        hr_pegawai.nik as mynik, 
        hr_pegawai.nama, 
        hr_pegawai.status_aktif,
        hr_pegawai.status_kerja,
        to_char(hr_pegawai.tgl_masuk, 'dd-mm-yyyy') as tgl_masuk, 
    
        to_char(tgl_capeg, 'dd-mm-yyyy') as tgl_capeg,
        /*date_format(hr_pegawai.tgl_masuk, '%d-%m-%y') as tgl_masuk,  
        date_format(hr_pegawai.tgl_capeg, '%d-%m-%y') as tgl_capeg,  */
        
    
        
        hr_pegawai_detail.nik,    
        hr_pegawai_detail.g_depan, 
        hr_pegawai_detail.g_belakang, 
        hr_pegawai_detail.tmp_lahir, 
        to_char(hr_pegawai_detail.tgl_lahir, 'dd-mm-yyyy') as tgl_lahir,
        hr_pegawai_detail.gol_darah,
        /*date_format(hr_pegawai_detail.tgl_lahir, '%d-%m-%y') as tgl_lahir,*/ 
        hr_pegawai_detail.gender, 
        hr_pegawai_detail.agama, 
        hr_pegawai_detail.status_kawin, 
        hr_pegawai_detail.email, 
        hr_pegawai_detail.kebangsaan,  
        hr_pegawai_detail.alamat, 
        hr_pegawai_detail.suku, 
        hr_pegawai_detail.kota, 
        hr_pegawai_detail.propinsi, 
        hr_pegawai_detail.kecamatan, 
        hr_pegawai_detail.kd_pos, 
        hr_pegawai_detail.telpon, 
        hr_pegawai_detail.mobile, 
        hr_pegawai_detail.rtrw, 
        hr_pegawai_detail.kelurahan, 
        hr_pegawai_detail.pasangan_nama,
        hr_pegawai_detail.pasangan_alamat,
        hr_pegawai_detail.pasangan_pekerjaan,
        hr_pegawai_detail.pasangan_tmp_lahir,
    
        to_char(hr_pegawai_detail.pasangan_tgl_lahir, 'dd-mm-yyyy') as pasangan_tgl_lahir, 
        /*date_format(hr_pegawai_detail.pasangan_tgl_lahir, '%d-%m-%y') as pasangan_tgl_lahir,*/     
        hr_pegawai_detail.pasangan_agama,
        hr_pegawai_detail.pasangan_pendidikan,
        hr_pegawai_detail.pasangan_status,
        hr_pegawai_detail.pasangan_tgl_nikah,
        
        hr_pegawai_detail.ayah_nama,
        hr_pegawai_detail.ayah_alamat,
        hr_pegawai_detail.ayah_pekerjaan,
        hr_pegawai_detail.ayah_tmp_lahir,
    
        to_char(hr_pegawai_detail.ayah_tgl_lahir, 'dd-mm-yyyy') as ayah_tgl_lahir,
        /*date_format(hr_pegawai_detail.ayah_tgl_lahir, '%d-%m-%y') as ayah_tgl_lahir,*/     
        hr_pegawai_detail.ayah_agama,
        hr_pegawai_detail.ayah_pendidikan,
        hr_pegawai_detail.ayah_status,
    
        hr_pegawai_detail.ibu_nama,
        hr_pegawai_detail.ibu_alamat,
        hr_pegawai_detail.ibu_pekerjaan,
        hr_pegawai_detail.ibu_tmp_lahir,
    
        to_char(hr_pegawai_detail.ibu_tgl_lahir, 'dd-mm-yyyy') as ibu_tgl_lahir, 
        /*date_format(hr_pegawai_detail.ibu_tgl_lahir, '%d-%m-%y') as ibu_tgl_lahir,*/    
        hr_pegawai_detail.ibu_agama	,
        hr_pegawai_detail.ibu_pendidikan,
        hr_pegawai_detail.ibu_status,

        hr_pegawai_detail.mertua_laki_nama,
        hr_pegawai_detail.mertua_laki_alamat,
        hr_pegawai_detail.mertua_laki_pekerjaan,
        hr_pegawai_detail.mertua_laki_tmp_lahir,
    
        to_char(hr_pegawai_detail.mertua_laki_tgl_lahir, 'dd-mm-yyyy') as mertua_laki_tgl_lahir,
    /* date_format(hr_pegawai_detail.mertua_laki_tgl_lahir, '%d-%m-%y') as mertua_laki_tgl_lahir, */    
        hr_pegawai_detail.mertua_laki_agama	,
        hr_pegawai_detail.mertua_laki_pendidikan,
        hr_pegawai_detail.mertua_laki_status,
    

        hr_pegawai_detail.mertua_perempuan_nama,
        hr_pegawai_detail.mertua_perempuan_alamat,
        hr_pegawai_detail.mertua_perempuan_pekerjaan,
        hr_pegawai_detail.mertua_perempuan_tmp_lahir,
    
        to_char(hr_pegawai_detail.mertua_perempuan_tgl_lahir, 'dd-mm-yyyy') as mertua_perempuan_tgl_lahir,  
    /* date_format(hr_pegawai_detail.mertua_perempuan_tgl_lahir, '%d-%m-%y') as mertua_perempuan_tgl_lahir,    */
        hr_pegawai_detail.mertua_perempuan_agama,
        hr_pegawai_detail.mertua_perempuan_pendidikan,
        hr_pegawai_detail.mertua_perempuan_status
    
        FROM hr_pegawai_detail
        left join hr_pegawai
        on hr_pegawai_detail.nik=hr_pegawai.nik
        
        WHERE hr_pegawai_detail.nik='$nik' and hr_pegawai_detail.apr='T'  ");



        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function compare_2($nik) {
        $query = $this->db->query("SELECT   
        hr_pegawai.nik, 
        hr_pegawai.nik as mynik, 
        hr_pegawai.nama, 
        hr_pegawai.status_aktif,
        hr_pegawai.status_kerja,
        to_char(hr_pegawai.tgl_masuk, 'dd-mm-yyyy') as tgl_masuk, 
    
        to_char(tgl_capeg, 'dd-mm-yyyy') as tgl_capeg,
        /*date_format(hr_pegawai.tgl_masuk, '%d-%m-%y') as tgl_masuk,  
        date_format(hr_pegawai.tgl_capeg, '%d-%m-%y') as tgl_capeg,  */
        
    
        
        hr_pegawai_detail.nik,    
        hr_pegawai_detail.g_depan, 
        hr_pegawai_detail.g_belakang, 
        hr_pegawai_detail.tmp_lahir, 
        to_char(hr_pegawai_detail.tgl_lahir, 'dd-mm-yyyy') as tgl_lahir,
        hr_pegawai_detail.gol_darah,
        /*date_format(hr_pegawai_detail.tgl_lahir, '%d-%m-%y') as tgl_lahir,*/ 
        hr_pegawai_detail.gender, 
        hr_pegawai_detail.agama, 
        hr_pegawai_detail.status_kawin, 
        hr_pegawai_detail.email, 
        hr_pegawai_detail.kebangsaan,  
        hr_pegawai_detail.alamat, 
        hr_pegawai_detail.suku, 
        hr_pegawai_detail.kota, 
        hr_pegawai_detail.propinsi, 
        hr_pegawai_detail.kecamatan, 
        hr_pegawai_detail.kd_pos, 
        hr_pegawai_detail.telpon, 
        hr_pegawai_detail.mobile, 
        hr_pegawai_detail.rtrw, 
        hr_pegawai_detail.kelurahan, 
        hr_pegawai_detail.pasangan_nama,
        hr_pegawai_detail.pasangan_alamat,
        hr_pegawai_detail.pasangan_pekerjaan,
        hr_pegawai_detail.pasangan_tmp_lahir,
        hr_pegawai_detail.nik_tmp,
        to_char(hr_pegawai_detail.pasangan_tgl_lahir, 'dd-mm-yyyy') as pasangan_tgl_lahir, 
        /*date_format(hr_pegawai_detail.pasangan_tgl_lahir, '%d-%m-%y') as pasangan_tgl_lahir,*/     
        hr_pegawai_detail.pasangan_agama,
        hr_pegawai_detail.pasangan_pendidikan,
        hr_pegawai_detail.pasangan_status,
        hr_pegawai_detail.pasangan_tgl_nikah,
        
        hr_pegawai_detail.ayah_nama,
        hr_pegawai_detail.ayah_alamat,
        hr_pegawai_detail.ayah_pekerjaan,
        hr_pegawai_detail.ayah_tmp_lahir,
    
        to_char(hr_pegawai_detail.ayah_tgl_lahir, 'dd-mm-yyyy') as ayah_tgl_lahir,
        /*date_format(hr_pegawai_detail.ayah_tgl_lahir, '%d-%m-%y') as ayah_tgl_lahir,*/     
        hr_pegawai_detail.ayah_agama,
        hr_pegawai_detail.ayah_pendidikan,
        hr_pegawai_detail.ayah_status,
    
        hr_pegawai_detail.ibu_nama,
        hr_pegawai_detail.ibu_alamat,
        hr_pegawai_detail.ibu_pekerjaan,
        hr_pegawai_detail.ibu_tmp_lahir,
    
        to_char(hr_pegawai_detail.ibu_tgl_lahir, 'dd-mm-yyyy') as ibu_tgl_lahir, 
        /*date_format(hr_pegawai_detail.ibu_tgl_lahir, '%d-%m-%y') as ibu_tgl_lahir,*/    
        hr_pegawai_detail.ibu_agama	,
        hr_pegawai_detail.ibu_pendidikan,
        hr_pegawai_detail.ibu_status,

        hr_pegawai_detail.mertua_laki_nama,
        hr_pegawai_detail.mertua_laki_alamat,
        hr_pegawai_detail.mertua_laki_pekerjaan,
        hr_pegawai_detail.mertua_laki_tmp_lahir,
    
        to_char(hr_pegawai_detail.mertua_laki_tgl_lahir, 'dd-mm-yyyy') as mertua_laki_tgl_lahir,
    /* date_format(hr_pegawai_detail.mertua_laki_tgl_lahir, '%d-%m-%y') as mertua_laki_tgl_lahir, */    
        hr_pegawai_detail.mertua_laki_agama	,
        hr_pegawai_detail.mertua_laki_pendidikan,
        hr_pegawai_detail.mertua_laki_status,
    

        hr_pegawai_detail.mertua_perempuan_nama,
        hr_pegawai_detail.mertua_perempuan_alamat,
        hr_pegawai_detail.mertua_perempuan_pekerjaan,
        hr_pegawai_detail.mertua_perempuan_tmp_lahir,
    
        to_char(hr_pegawai_detail.mertua_perempuan_tgl_lahir, 'dd-mm-yyyy') as mertua_perempuan_tgl_lahir,  
    /* date_format(hr_pegawai_detail.mertua_perempuan_tgl_lahir, '%d-%m-%y') as mertua_perempuan_tgl_lahir,    */
        hr_pegawai_detail.mertua_perempuan_agama,
        hr_pegawai_detail.mertua_perempuan_pendidikan,
        hr_pegawai_detail.mertua_perempuan_status
    
        FROM hr_pegawai_detail
        left join hr_pegawai
        on hr_pegawai_detail.nik=hr_pegawai.nik
        where hr_pegawai_detail.nik_tmp ='$nik' and hr_pegawai_detail.apr='F' ");


        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }
    function load_data_from_seleksi_approved($no_seleksi) {
        $query = $this->db->query("select 

    hr_seleksi_pegawai.nama,
    hr_seleksi_pegawai.tmp_lahir,
    to_char(tgl_lahir, 'dd-mm-yyyy') as tgl_lahir,  
    /*date_format(tgl_lahir, '%d-%m-%y') as tgl_lahir, */
    hr_seleksi_pegawai.gender,
    hr_seleksi_pegawai.gol_darah,
    hr_seleksi_pegawai.agama,    
    hr_seleksi_pegawai.status_kawin,    
    hr_seleksi_pegawai.foto,    
    hr_seleksi_pegawai.alamat,    
    hr_seleksi_pegawai.kota,  
    hr_seleksi_pegawai.kd_pos,      
    hr_seleksi_pegawai.telpon,  
    hr_seleksi_pegawai.email,  
    hr_seleksi_pegawai.mobile,


    hr_seleksi_pegawai.ayah_nama,    
    hr_seleksi_pegawai.ayah_alamat,  
    hr_seleksi_pegawai.ayah_pekerjaan,      
    hr_seleksi_pegawai.ayah_pendidikan,       

    hr_seleksi_pegawai.ibu_nama,    
    hr_seleksi_pegawai.ibu_alamat,  
    hr_seleksi_pegawai.ibu_pekerjaan,      
    hr_seleksi_pegawai.ibu_pendidikan,   
    
    hr_seleksi_pegawai.tgl_seleksi,    
    hr_seleksi_pegawai.gaji_yang_diminta,  
    hr_seleksi_pegawai.status_seleksi,      
    hr_seleksi_pegawai.kualifikasi_pddk,   
    
    hr_seleksi_pegawai.jurusan,    
    hr_seleksi_pegawai.tahun_lulus,  
    hr_seleksi_pegawai.nama_sekolah,      
    hr_seleksi_pegawai.nilai,

    hr_seleksi_pegawai.add_tanggal,
    hr_seleksi_pegawai.no_seleksi
    from hr_seleksi_pegawai
    where no_seleksi  ='$no_seleksi'    
    ");

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_kota() {
        $query = $this->db->query("select * from hr_kota");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_propinsi() {
        $query = $this->db->query("select * from hr_propinsi ");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_data_anak($nik) {
        $query = $this->db->query("select mpeg_anak_id, nama, gender, tmp_lahir, to_char (tgl_lahir, 'dd-mm-yyyy') as tgl_lahir,
                no_akte_lahir, status_nikah, pendidikan, keterangan
                FROM hr_mpeg_anak 
                WHERE hr_mpeg_anak.nik='$nik' AND apr='T' ");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_data_anak_update($nik) {
        $query = $this->db->query("select mpeg_anak_id, nama, gender, tmp_lahir, to_char (tgl_lahir, 'dd-mm-yyyy') as tgl_lahir,
                no_akte_lahir, status_nikah, pendidikan, keterangan 
                FROM hr_mpeg_anak
                WHERE hr_mpeg_anak.nik='$nik' and apr='F'");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_pendidikan($nik) {
        $query = $this->db->query("select mpeg_sekolah_id, nik, jurusan, nama_sekolah, jenjang, tahun_masuk,
                tahun_keluar, no_ijazah, to_char(tanggal_ijazah, 'dd-mm-yyyy') as tanggal_ijazah, nilai, gelar 
                from hr_mpeg_sekolah where nik='$nik' and apr='T'");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_pendidikan_update($nik) {
        $query = $this->db->query("select 
        mpeg_sekolah_id,
        nik,
        nama_sekolah,
        jenjang,        
        tahun_masuk,
        tahun_keluar,
        no_ijazah,
        to_char(tanggal_ijazah, 'dd-mm-yyyy') as tanggal_ijazah,
        /*date_format(tanggal_ijazah, '%d-%m-%y') as tanggal_ijazah,*/
        nilai,
        gelar from hr_mpeg_sekolah where nik='$nik'  
        and apr='F'        
        ");

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_data_kursus($nik) {
        $query = $this->db->query("select  hr_mpeg_kursus.mpeg_khusus_id,
    hr_mpeg_kursus.nama_kursus,
    hr_mpeg_kursus.lembaga,
    hr_mpeg_kursus.alamat,
    to_char(tanggal_masuk, 'dd-mm-yyyy') as tanggal_masuk,
    to_char(tanggal_keluar, 'dd-mm-yyyy') as tanggal_keluar,
    
    /* date_format(tanggal_masuk, '%d-%m-%y') as tanggal_masuk,
    date_format(tanggal_keluar, '%d-%m-%y') as tanggal_keluar,*/        
    no_sertifikat,
    to_char(tanggal_sertifikat, 'dd-mm-yyyy') as tanggal_sertifikat
    /*date_format(tanggal_sertifikat, '%d-%m-%y') as tanggal_sertifikat  */
    from  hr_mpeg_kursus where hr_mpeg_kursus.nik='$nik' 
    and hr_mpeg_kursus.apr='T'
    ");

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_data_kursus_update($nik) {
        $query = $this->db->query("select  hr_mpeg_kursus.mpeg_khusus_id,
    hr_mpeg_kursus.nama_kursus,
    hr_mpeg_kursus.lembaga,
    hr_mpeg_kursus.alamat,
    to_char(tanggal_masuk, 'dd-mm-yyyy') as tanggal_masuk,
    to_char(tanggal_keluar, 'dd-mm-yyyy') as tanggal_keluar,    
    /* date_format(tanggal_masuk, '%d-%m-%y') as tanggal_masuk,
    date_format(tanggal_keluar, '%d-%m-%y') as tanggal_keluar,*/        
    no_sertifikat,
    to_char(tanggal_sertifikat, 'dd-mm-yyyy') as tanggal_sertifikat
    /*date_format(tanggal_sertifikat, '%d-%m-%y') as tanggal_sertifikat  */
    from  hr_mpeg_kursus where hr_mpeg_kursus.nik='$nik' 
    and hr_mpeg_kursus.apr='F'
    ");

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_data_karir($nik) {
        $query = $this->db->query("select  mpeg_karir_id,
    nama_perusahaan,
    nama_pekerjaan,
    jabatan_terakhir,
    to_char(tanggal_masuk, 'dd-mm-yyyy') as tanggal_masuk,
    to_char(tanggal_keluar, 'dd-mm-yyyy') as tanggal_keluar,  
    /*date_format(tanggal_masuk, '%d-%m-%y') as tanggal_masuk,
    date_format(tanggal_keluar, '%d-%m-%y') as tanggal_keluar, */     
    gaji,
    alasan_keluar 
    from  hr_mpeg_karir where nik='$nik' 
    and apr='T'
    ");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_data_karir_update($nik) {
        $query = $this->db->query("select  mpeg_karir_id,
    nama_perusahaan,
    nama_pekerjaan,
    jabatan_terakhir,
    to_char(tanggal_masuk, 'dd-mm-yyyy') as tanggal_masuk,
    to_char(tanggal_keluar, 'dd-mm-yyyy') as tanggal_keluar,  
    /*date_format(tanggal_masuk, '%d-%m-%y') as tanggal_masuk,
    date_format(tanggal_keluar, '%d-%m-%y') as tanggal_keluar, */     
    gaji,
    alasan_keluar 
    from  hr_mpeg_karir where nik='$nik' 
    and apr='T'
    ");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_jabatan($nik) {
        $query = $this->db->query("select to_char(tanggal_sk, 'dd-mm-yyyy') as tanggal_sk, hr_jabatan.no_sk, 
        to_char(tanggal_mulai_berlaku, 'dd-mm-yyyy') as tanggal_mulai_berlaku, hr_ref_cabang.nama_cabang,
        hr_ref_jabatan.nama_jabatan, hr_ref_unit_kerja.nama_unit_kerja, hr_jabatan.kd_level
        FROM hr_jabatan	
        LEFT JOIN hr_ref_jabatan ON hr_jabatan.kd_jabatan=hr_ref_jabatan.kd_jabatan
        LEFT JOIN hr_ref_unit_kerja ON hr_jabatan.kd_unit_kerja=hr_ref_unit_kerja.kd_unit_kerja
        LEFT JOIN hr_ref_cabang ON hr_jabatan.kd_cabang=hr_ref_cabang.kd_cabang    
        where hr_jabatan.nik = '$nik' ORDER by hr_jabatan.tanggal_sk ");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_pangkat($nik) {
        $query = $this->db->query("select kd_level, no_sk, to_char(tanggal_sk, 'dd-mm-yyyy') as tanggal_sk,
                nama_unit_kerja, nama_cabang, nama_jabatan, level_lama, keterangan
                FROM hr_pangkat
                LEFT JOIN hr_ref_jabatan ON hr_pangkat.kd_jabatan = hr_ref_jabatan.kd_jabatan
                LEFT JOIN hr_ref_cabang ON hr_pangkat.kd_cabang = hr_ref_cabang.kd_cabang
                LEFT JOIN hr_ref_unit_kerja ON hr_pangkat.kd_unit_kerja = hr_ref_unit_kerja.kd_unit_kerja
                WHERE nik='$nik' AND status = 'T' ORDER by hr_pangkat.tanggal_sk");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_penghargaan($nik) {
        $query = $this->db->query("select to_char(hr_penghargaan.tanggal_sk, 'dd-mm-yyyy') as tanggal_sk,
                hr_penghargaan.no_sk, hr_ref_penghargaan.nama_penghargaan, nama_unit_kerja, nama_cabang, nama_jabatan, kd_level
                FROM hr_penghargaan
                LEFT JOIN hr_ref_penghargaan ON hr_penghargaan.kd_penghargaan = hr_ref_penghargaan.kd_penghargaan
                LEFT JOIN hr_ref_jabatan ON hr_penghargaan.kd_jabatan = hr_ref_jabatan.kd_jabatan
                LEFT JOIN hr_ref_cabang ON hr_penghargaan.kd_cabang = hr_ref_cabang.kd_cabang
                LEFT JOIN hr_ref_unit_kerja ON hr_penghargaan.kd_unit_kerja = hr_ref_unit_kerja.kd_unit_kerja
                WHERE hr_penghargaan.nik = '$nik' AND status = 'T' ORDER by tanggal_sk
    ");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_hukuman($nik) {
        $query = $this->db->query("select hr_hukuman.no_sk, hr_ref_hukuman.nama_hukuman,
                to_char(hr_hukuman.tanggal_sk, 'dd-mm-yyyy') as tanggal_sk, hr_hukuman.kd_level,
                to_char(hr_hukuman.tgl_awal_perhitungan, 'dd-mm-yyyy') as tgl_awal_perhitungan,
                to_char(hr_hukuman.tgl_akhir_perhitungan, 'dd-mm-yyyy') as tgl_akhir_perhitungan,
                hr_ref_jabatan.nama_jabatan, hr_ref_unit_kerja.nama_unit_kerja, hr_ref_cabang.nama_cabang
                from hr_hukuman
                left join hr_ref_hukuman on hr_hukuman.kd_hukuman= hr_ref_hukuman.kd_hukuman
                LEFT JOIN hr_ref_jabatan ON hr_hukuman.kd_jabatan = hr_ref_jabatan.kd_jabatan
                LEFT JOIN hr_ref_cabang ON hr_hukuman.kd_cabang = hr_ref_cabang.kd_cabang
                LEFT JOIN hr_ref_unit_kerja ON hr_hukuman.kd_unit_kerja = hr_ref_unit_kerja.kd_unit_kerja
                where  nik ='$nik' ORDER by tanggal_sk");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_keterangan($nik) {
        $query = $this->db->query("select mpeg_keterangan_id, nik, keterangan2 
                FROM hr_mpeg_keterangan 
                WHERE nik='$nik'");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_no_seleksi_mdl($nik_perm='') {
        $kd_jabatan = "";
        $kd_cabang = "";
        $nik_kadiv = $this->session->userdata('nik_session');
        if ($nik_perm == '') {
            $nik_perm = 0;
        }
        $query = $this->db->query("select *,hp.* from hr_seleksi_pegawai hs left join 
            hr_permintaan_pegawai hp on hs.permintaan_id=hp.permintaan_pegawai_id
            left join v_nilai_seleksi as v on hs.seleksi_pegawai_id=v.seleksi_pegawai_id
            left join hr_penempatan hpm on hs.seleksi_pegawai_id!=hpm.seleksi_pegawai_id
            where hs.status_seleksi='Lulus' and hp.permintaan_pegawai_id='$nik_perm' and hp.nik='$nik_kadiv' and hp.sisa_formasi > 0");
        foreach ($query->result_array() as $row) {
            $kd_jabatan = $row['kd_jabatan'];
            $kd_cabang = $row['kd_cabang'];
            $kd_unit_kerja = $row['kd_unit_kerja'];
        }
        if ($nik_perm == '') {
            $filter = "and hs.kd_jabatan='null' and hp.kd_cabang='null'";
        } else {
            $filter = " and hs.kd_jabatan='$kd_jabatan' ";
        }
        $q = $this->db->query("select * from hr_seleksi_pegawai hs left join 
            hr_permintaan_pegawai hp on hs.permintaan_id=hp.permintaan_pegawai_id
            left join v_nilai_seleksi as v on hs.seleksi_pegawai_id=v.seleksi_pegawai_id
            where hs.status_seleksi='Lulus' and hp.permintaan_pegawai_id='$nik_perm' " . $filter . " and hp.nik='$nik_kadiv' and hp.sisa_formasi > 0");
        return $q;
    }

    function load_keahlian($nik) {
        $query = $this->db->query("select  mpeg_keahlian,nama_keahlian,tingkat_kemampuan from  hr_mpeg_keahlian where nik='$nik'");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_penilaian($nik) {
        $query = $this->db->query("select  kd_penilaian,keterangan,aspek,nilai from    hr_penilaian where nik='$nik'");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_permitaan() {
        $query = $this->db->query("select
        hr_permintaan_pegawai.permintaan_pegawai_id,     
        hr_permintaan_pegawai.nik,
        hr_pegawai.nama,
        hr_permintaan_pegawai.kd_unit_kerja,
        hr_permintaan_pegawai.kd_cabang,
        hr_permintaan_pegawai.kd_jabatan ,     
        hr_ref_jabatan.nama_jabatan, 
        hr_ref_unit_kerja.nama_unit_kerja, 
        hr_ref_cabang.nama_cabang,
        hr_ref_jabatan.kd_jabatan,
        hr_ref_unit_kerja.kd_unit_kerja,
        hr_ref_cabang.kd_cabang
        from hr_permintaan_pegawai
        LEFT JOIN hr_ref_jabatan
        ON hr_permintaan_pegawai.kd_jabatan=hr_ref_jabatan.kd_jabatan
        LEFT JOIN hr_pegawai
        ON hr_permintaan_pegawai.nik=hr_pegawai.nik
        LEFT JOIN hr_ref_unit_kerja
        ON hr_permintaan_pegawai.kd_unit_kerja=hr_ref_unit_kerja.kd_unit_kerja
        LEFT JOIN hr_ref_cabang
        ON hr_permintaan_pegawai.kd_cabang=hr_ref_cabang.kd_cabang 
        LEFT JOIN hr_seleksi_pegawai
        ON hr_seleksi_pegawai.permintaan_id=hr_permintaan_pegawai.permintaan_pegawai_id
        where hr_permintaan_pegawai.status='F' and hr_permintaan_pegawai.sisa_formasi > 0");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_permintaan_pegawai() {
        $nik = $this->input->post('select_nik_perm');
        $query = $this->db->query("select nik,
        hr_permintaan_pegawai.permintaan_pegawai_id, 
        hr_permintaan_pegawai.kd_unit_kerja,
        hr_permintaan_pegawai.kd_cabang,
        hr_permintaan_pegawai.kd_jabatan ,     
        hr_ref_jabatan.nama_jabatan, 
        hr_ref_unit_kerja.nama_unit_kerja, 
        hr_ref_cabang.nama_cabang,
        hr_ref_jabatan.kd_jabatan,
        hr_ref_unit_kerja.kd_unit_kerja,
        hr_ref_cabang.kd_cabang
        from hr_permintaan_pegawai
        LEFT JOIN hr_ref_jabatan
        ON hr_permintaan_pegawai.kd_jabatan=hr_ref_jabatan.kd_jabatan
        LEFT JOIN hr_ref_unit_kerja
        ON hr_permintaan_pegawai.kd_unit_kerja=hr_ref_unit_kerja.kd_unit_kerja
        LEFT JOIN hr_ref_cabang
        ON hr_permintaan_pegawai.kd_cabang=hr_ref_cabang.kd_cabang 
        where hr_permintaan_pegawai.permintaan_pegawai_id='$nik'");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_permintaan_pegawai_approved($permintaan_pegawai_id=0) {
        $nik = $this->input->post('select_nik_perm');
        $query = $this->db->query("select nik,
        hr_permintaan_pegawai.permintaan_pegawai_id, 
        hr_permintaan_pegawai.kd_unit_kerja,
        hr_permintaan_pegawai.kd_cabang,
        hr_permintaan_pegawai.kd_jabatan ,     
        hr_ref_jabatan.nama_jabatan, 
        hr_ref_unit_kerja.nama_unit_kerja, 
        hr_ref_cabang.nama_cabang,
        hr_ref_jabatan.kd_jabatan,
        hr_ref_unit_kerja.kd_unit_kerja,
        hr_ref_cabang.kd_cabang
        from hr_permintaan_pegawai
        LEFT JOIN hr_ref_jabatan
        ON hr_permintaan_pegawai.kd_jabatan=hr_ref_jabatan.kd_jabatan
        LEFT JOIN hr_ref_unit_kerja
        ON hr_permintaan_pegawai.kd_unit_kerja=hr_ref_unit_kerja.kd_unit_kerja
        LEFT JOIN hr_ref_cabang
        ON hr_permintaan_pegawai.kd_cabang=hr_ref_cabang.kd_cabang 
        where hr_permintaan_pegawai.permintaan_pegawai_id='$permintaan_pegawai_id'");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function add_anak_mdl() {
        $nik = $_POST['nik'];
        $nama = $_POST['nama_anak'];
        $tmp_lahir = $_POST['tmp_lahir'];
        $tgl_lahir = $_POST['tgl_lahir'];
        $gender = $_POST['gender_anak'];
        $akte = $_POST['akte_lahir'];
        $status_nikah = $_POST['status_anak'];
        $pendidikan = $_POST['pendidikan_anak'];
        $keterangan = $_POST['keterangan_anak'];
        if ($gender == 'Perempuan') {
            $gender = 'P';
        }
        if ($gender == 'Laki-laki') {
            $gender = 'L';
        }
        if ($status_nikah == 'BELUM KAWIN') {
            $status_nikah = 'BK';
        }
        if ($status_nikah == 'KAWIN') {
            $status_nikah = 'K';
        }
        $tgl_lahir = date("Y-m-d", strtotime($tgl_lahir));
        $data_anak = array('nik' => $nik,
            'nama' => $nama,
            'status_anak' => $status_nikah,
            'tmp_lahir' => $tmp_lahir,
            'tgl_lahir' => $tgl_lahir,
            'no_akte_lahir' => $akte,
            'gender' => $gender,
            'pendidikan' => $pendidikan,
            'status_nikah' => $status_nikah,
            'status_pendidikan' => $pendidikan,
            'keterangan' => $keterangan,
            'apr' => 'T'
        );
        $this->db->insert('hr_mpeg_anak', $data_anak);
        $this->db->query("delete from hr_mpeg_anak where nama='' and nik='$nik'");
    }

    function add_anak_mdl_from_edit() {

        $nik = $_POST['txtnik_hide'];
        $nama = $_POST['txtnama_anak2'];
        $tmp_lahir = $_POST['txttempat_lahir_anak2'];
        $tgl_lahir = $_POST['tgl_lahir_anak2'];
        $gender = $_POST['select_gender_anak_2'];
        $akte = $_POST['txt_akte_kelahiran_anak2'];
        $status_nikah = $_POST['select_status_anak_2'];
        $pendidikan = $_POST['select_pendidikan_anak2'];
        $keterangan = $_POST['txtketerangan_anak2'];
        $kd_roles = $this->session->userdata('kd_roles');
        if ($kd_roles == 4) {
            $apr = 'T';
        } else {
            $apr = 'A';
        }
        if ($gender == 'Perempuan') {
            $gender = 'P';
        }
        if ($gender == 'Laki-laki') {
            $gender = 'L';
        }
        if ($status_nikah == 'BELUM KAWIN') {
            $status_nikah = 'BK';
        }
        if ($status_nikah == 'KAWIN') {
            $status_nikah = 'K';
        }
        $tgl_lahir = date("Y-m-d", strtotime($tgl_lahir));
        $data_anak = array('nik' => $nik,
            'nama' => $nama,
            'status_anak' => $status_nikah,
            'tmp_lahir' => $tmp_lahir,
            'tgl_lahir' => $tgl_lahir,
            'no_akte_lahir' => $akte,
            'gender' => $gender,
            'pendidikan' => $pendidikan,
            'status_nikah' => $status_nikah,
            'status_pendidikan' => $pendidikan,
            'keterangan' => $keterangan,
            'apr' => $apr
        );
        if ($nama != '') {
            $this->db->insert('hr_mpeg_anak', $data_anak);
            $this->db->query("delete from hr_mpeg_anak where nama='' and nik='$nik'");
        }
    }

    function update_anak_mdl() {
        $nik = $_POST['txtnik_hide'];
        $nama = $this->input->post('txtnama_anak2');
        $tmp_lahir = $_POST['txttempat_lahir_anak2'];
        $tgl_lahir = $_POST['tgl_lahir_anak2'];
        $gender = $_POST['select_gender_anak_2'];
        $akte = $_POST['txt_akte_kelahiran_anak2'];
        $status_nikah = $_POST['select_status_anak_2'];
        $pendidikan = $_POST['select_pendidikan_anak2'];
        $keterangan = $_POST['txtketerangan_anak2'];
        $noid = $_POST['noid_anak'];
        $tgl_lahir = date("Y-m-d", strtotime($tgl_lahir));
        $kd_roles = $this->session->userdata('kd_roles');
        if ($gender == 'Perempuan') {
            $gender = 'P';
        }
        if ($gender == 'Laki-laki') {
            $gender = 'L';
        }
        if ($status_nikah == 'Kawin') {
            $status_nikah = 'K';
        }
        if ($status_nikah == 'Belum Kawin') {
            $status_nikah = 'BK';
        }
        if ($kd_roles == 4) {
            $apr = 'T';
        } else {
            $apr = 'F';
        }
        $data_anak = array('nik' => $nik,
            'nama' => $nama,
            'status_anak' => $status_nikah,
            'tmp_lahir' => $tmp_lahir,
            'gender' => $gender,
            'no_akte_lahir' => $akte,
            'tgl_lahir' => $tgl_lahir,
            'pendidikan' => $pendidikan,
            'status_nikah' => $status_nikah,
            'status_pendidikan' => $pendidikan,
            'keterangan' => $keterangan,
            'apr' => $apr,
            'id_edit' => $noid
        );
        if ($kd_roles == 4) {

            $this->db->where('mpeg_anak_id', $noid);
            $this->db->update('hr_mpeg_anak', $data_anak);
        } else {
            $this->db->insert('hr_mpeg_anak', $data_anak);
        }
    }

    function delete_anak_mdl() {
        $nik = $_POST['txtnik_hide'];
        $noid = $_POST['noid_anak'];
        $apr = "";
        $kd_roles = $this->session->userdata('kd_roles');
        if ($kd_roles == 4) {
            $apr = 'T';
        } else {
            $apr = 'D';
        }
        $data_anak = array(
            'nik' => $nik,
            'apr' => $apr,
            'id_edit' => $noid);


        if ($kd_roles == 4) {

            $this->db->query("delete from  	hr_mpeg_anak where mpeg_anak_id='$noid'");
        } else {
            $this->db->insert('hr_mpeg_anak', $data_anak);
            $this->db->query("update hr_pegawai set apr='F' where nik='$nik'");
        }
    }

    function add_pendidikan_mdl() {
        $nik = $this->input->post('nik');
        $nama_sekolah = $this->input->post('nama_sekolah');
        $jenjang = $this->input->post('jenjang');
        $jurusan = $this->input->post('jurusan');
        $tahun_masuk = $this->input->post('masuk_sekolah');
        $tahun_keluar = $this->input->post('keluar_sekolah');
        $nilai = $this->input->post('nilai');
        $no_ijasah = $this->input->post('no_ijasah');
        $jurusan = $this->input->post('jurusan');
        $gelar = $this->input->post('gelar');
        $jenjang = $this->input->post('jenjang');
        $apr = $this->session->userdata('kd_roles');
        $tgl_ijasah = date('Y-m-d', strtotime($this->input->post('tglijasah')));
        $kd_roles = $this->session->userdata('kd_roles');
        if ($kd_roles == 4) {
            $apr = 'T';
        } else {
            $apr = 'A';
        }
        if ($nilai == '') {
            $nilai = 0;
        }
        if ($nilai == ' ') {
            $nilai = 0;
        }
        $data_pendidikan = array(
            'nik' => $nik,
            'nama_sekolah' => $nama_sekolah,
            'jenjang' => $jenjang,
            'jurusan' => $jurusan,
            'tanggal_ijazah' => $tgl_ijasah,
            'tahun_masuk' => $tahun_masuk,
            'tahun_keluar' => $tahun_keluar,
            'nilai' => $nilai,
            'no_ijazah' => $no_ijasah,
            'gelar' => $gelar,
            'jurusan' => $jurusan,
            'apr' => $apr
        );
        $this->db->insert('hr_mpeg_sekolah', $data_pendidikan);
        $this->db->query("delete from  hr_mpeg_sekolah where nama_sekolah='' and nik='$nik'");
    }

    function add_pendidikan_mdl_edit() {
        $nik = $this->input->post('nik');
        $nama_sekolah = $this->input->post('nama_sekolah');
        $jenjang = $this->input->post('jenjang');
        $jurusan = $this->input->post('jurusan_sekolah');
        $tahun_masuk = $this->input->post('masuk_sekolah');
        $tahun_keluar = $this->input->post('keluar_sekolah');
        $nilai = $this->input->post('nilai');
        $no_ijasah = $this->input->post('no_ijasah');
        $gelar = $this->input->post('gelar');
        $jenjang = $this->input->post('jenjang');
        $apr = $this->session->userdata('kd_roles');
        $tgl_ijasah = date('Y-m-d', strtotime($this->input->post('tgl_ijasah')));
        $stts = "";
        if ($nilai == '') {
            $nilai = 0;
        }
        if ($nilai == ' ') {
            $nilai = 0;
        }
        if ($apr == 4) {
            $stts = 'T';
        } else {
            $stts = 'F';
        }
        $data_pendidikan = array(
            'nik' => $nik,
            'nama_sekolah' => $nama_sekolah,
            'jenjang' => $jenjang,
            'jurusan' => $jurusan,
            'tanggal_ijazah' => $tgl_ijasah,
            'tahun_masuk' => $tahun_masuk,
            'tahun_keluar' => $tahun_keluar,
            'nilai' => $nilai,
            'no_ijazah' => $no_ijasah,
            'gelar' => $gelar,
            'apr' => $stts
        );
        if ($nama_sekolah != '') {
            $this->db->insert('hr_mpeg_sekolah', $data_pendidikan);
            $this->db->query("delete from  hr_mpeg_sekolah where nama_sekolah='' and nik='$nik'");
        }
    }

    function add_kompetensi_pendidikan_mdl() {
        $nik = $this->input->post('nik');
        $jurusan = $this->input->post('jurusan');
        $jenjang = $this->input->post('jenjang');
        $kompetensi = $jenjang . "-" . $jurusan;
        if ($jenjang == 'SMA') {
            $data_kompetensi = array(
                'nik' => $nik,
                'jenis_kompetensi' => '1',
                'kompetensi' => $kompetensi,
                'id_kompetensi' => '1',
            );
            $this->db->insert('hr_kompetensi_pegawai', $data_kompetensi);
        }
        if ($jenjang == 'D1') {
            $data_kompetensi = array(
                'nik' => $nik,
                'jenis_kompetensi' => '1',
                'kompetensi' => $kompetensi,
                'id_kompetensi' => '1',
            );
            $this->db->insert('hr_kompetensi_pegawai', $data_kompetensi);
        }
        if ($jenjang == 'D2') {
            $data_kompetensi = array(
                'nik' => $nik,
                'jenis_kompetensi' => '1',
                'kompetensi' => $kompetensi,
                'id_kompetensi' => '1',
            );
            $this->db->insert('hr_kompetensi_pegawai', $data_kompetensi);
        }
        if ($jenjang == 'D3') {
            $data_kompetensi = array(
                'nik' => $nik,
                'jenis_kompetensi' => '1',
                'kompetensi' => $kompetensi,
                'id_kompetensi' => '1',
            );
            $this->db->insert('hr_kompetensi_pegawai', $data_kompetensi);
        }
        if ($jenjang == 'S1') {
            $data_kompetensi = array(
                'nik' => $nik,
                'jenis_kompetensi' => '1',
                'kompetensi' => $kompetensi,
                'id_kompetensi' => '1',
            );
            $this->db->insert('hr_kompetensi_pegawai', $data_kompetensi);
        }
        if ($jenjang == 'S2') {
            $data_kompetensi = array(
                'nik' => $nik,
                'jenis_kompetensi' => '1',
                'kompetensi' => $kompetensi,
                'id_kompetensi' => '1',
            );
            $this->db->insert('hr_kompetensi_pegawai', $data_kompetensi);
        }
        if ($jenjang == 'S3') {
            $data_kompetensi = array(
                'nik' => $nik,
                'jenis_kompetensi' => '1',
                'kompetensi' => $kompetensi,
                'id_kompetensi' => '1',
            );
            $this->db->insert('hr_kompetensi_pegawai', $data_kompetensi);
        }
    }

    function add_kompetensi_pelatihan() {
        $nik = $this->input->post('nik');
        $id = $this->input->post('id');
        $nm_kompetensi = $this->input->post('nama_kompetensi');
        $kompetensi = $this->input->post('j_kompetensi');

        $data_kompetensi = array(
            'nik' => $nik,
            'jenis_kompetensi' => $kompetensi,
            'kompetensi' => $nm_kompetensi,
            'id_kompetensi' => $kompetensi,
            'apr' => 'F'
        );
        $this->db->insert('hr_kompetensi_pegawai', $data_kompetensi);
        $this->db->query("update hr_pegawai set apr='F' where nik='$nik'");
    }

    function update_kompetensi_pelatihan() {
        $nik = $this->input->post('nik');
        $id = $this->input->post('id');
        $nm_kompetensi = $this->input->post('nama_kompetensi');
        $kompetensi = $this->input->post('j_kompetensi');
        $data_kompetensi = array(
            'nik' => $nik,
            'jenis_kompetensi' => $kompetensi,
            'kompetensi' => $nm_kompetensi,
            'id_kompetensi' => $kompetensi,
            'apr' => 'F',
            'id_edit' => $id
        );
        $this->db->insert('hr_kompetensi_pegawai', $data_kompetensi);
        $this->db->query("update hr_pegawai set apr='F' where nik='$nik'");
    }

    function delete_kompetensi() {
        $nik = $this->input->post('nik');
        $id = $this->input->post('id');
        $nm_kompetensi = $this->input->post('nama_kompetensi');
        $kompetensi = $this->input->post('j_kompetensi');
        $data_kompetensi = array(
            'nik' => $nik,
            'apr' => 'D',
            'id_edit' => $id
        );
        $this->db->insert('hr_kompetensi_pegawai', $data_kompetensi);
        $this->db->query("update hr_pegawai set apr='F' where nik='$nik'");
    }

    function update_pendidikan() {
        $nik = $this->input->post('nik');
        $nama_sekolah = $this->input->post('nama_sekolah');
        $jenjang = $this->input->post('jenjang');
        $jurusan = $this->input->post('jurusan_sekolah');
        $tahun_masuk = $this->input->post('masuk_sekolah');
        $tahun_keluar = $this->input->post('keluar_sekolah');
        $nilai = $this->input->post('nilai');
        $no_ijasah = $this->input->post('no_ijasah');
        $tgl_ijasah = date('Y-m-d', strtotime($this->input->post('tgl_ijasah')));
        $gelar = $this->input->post('gelar');
        $noid_pendidikan = $this->input->post('noid_pendidikan');
        $kd_roles = $this->session->userdata('kd_roles');
        if ($kd_roles == 4) {
            $apr = "T";
        } else {
            $apr = 'F';
        }
        if ($nilai == '') {
            $nilai = 0;
        }
        $data_pendidikan = array(
            'nik' => $nik,
            'nama_sekolah' => $nama_sekolah,
            'jenjang' => $jenjang,
            'tahun_masuk' => $tahun_masuk,
            'tahun_keluar' => $tahun_keluar,
            'nilai' => $nilai,
            'jurusan' => $jurusan,
            'tanggal_ijazah' => $tgl_ijasah,
            'no_ijazah' => $no_ijasah,
            'gelar' => $gelar,
            'apr' => $apr,
            'id_edit' => $noid_pendidikan,
        );




        if ($kd_roles == 4) {

            $this->db->where('mpeg_sekolah_id', $noid_pendidikan);
            $this->db->update('hr_mpeg_sekolah', $data_pendidikan);
        } else {
            $this->db->insert('hr_mpeg_sekolah', $data_pendidikan);
            $this->db->query("update hr_pegawai set apr='F' where nik='$nik'");
        }
    }

    function delete_pendidikan_mdl() {
        $nik = $this->input->post('nik');
        $noid_pendidikan = $this->input->post('noid_pendidikan');
        $kd_roles = $this->session->userdata('kd_roles');
        $data_pendidikan = array('nik' => $nik,
            'apr' => 'D',
            'id_edit' => $noid_pendidikan);

        if ($kd_roles == 4) {
            $this->db->query("delete from  	hr_mpeg_sekolah where mpeg_sekolah_id='$noid_pendidikan'");
            $this->db->query("update hr_pegawai set apr='F' where nik='$nik'");
        } else {
            $this->db->insert('hr_mpeg_sekolah', $data_pendidikan);
            $this->db->query("update hr_pegawai set apr='F' where nik='$nik'");
        }
    }

    function add_kursus_mdl() {
        $nik = $this->input->post('nik');
        $nama_kursus = $this->input->post('nama_kursus');
        $alamat_kursus = $this->input->post('alamat_kursus');
        $masuk_kursus = $this->input->post('masuk_kursus');
        $keluar_kursus = $this->input->post('keluar_kursus');
        $lembaga = $this->input->post('lembaga');
        $no_ijasah_kursus = $this->input->post('no_ijasah_kursus');
        $tgl_sertifikat = $this->input->post('tgl_sertifikat');
        $apr = $this->session->userdata('kd_roles');
        $masuk_kursus = date("Y-m-d", strtotime($masuk_kursus));
        $keluar_kursus = date("Y-m-d", strtotime($keluar_kursus));
        $tgl_sertifikat = date("Y-m-d", strtotime($tgl_sertifikat));

        $data_kursus = array(
            'nik' => $nik,
            'nama_kursus' => $nama_kursus,
            'lembaga' => $lembaga,
            'alamat' => $alamat_kursus,
            'no_sertifikat' => $no_ijasah_kursus,
            'tanggal_sertifikat' => $tgl_sertifikat,
            'tanggal_masuk' => $masuk_kursus,
            'tanggal_keluar' => $keluar_kursus,
            'apr' => 'T'
        );
        $this->db->insert('hr_mpeg_kursus', $data_kursus);
        $this->db->query("delete from hr_mpeg_kursus where nama_kursus=''");
    }

    function add_kursus_mdl_edit() {

        $nik = $this->input->post('nik');
        $nama_kursus = $this->input->post('nama_kursus');
        $alamat_kursus = $this->input->post('alamat_kursus');
        $masuk_kursus = $this->input->post('masuk_kursus');
        $keluar_kursus = $this->input->post('keluar_kursus');
        $lembaga = $this->input->post('lembaga');
        $no_ijasah_kursus = $this->input->post('no_ijasah_kursus');
        $tgl_sertifikat = $this->input->post('tgl_sertifikat');
        $kd_roles = $this->session->userdata('kd_roles');
        $apr = "";
        if ($kd_roles == 4) {
            $apr = "T";
        } else {
            $apr = 'A';
        }
        $masuk_kursus = date("Y-m-d", strtotime($masuk_kursus));
        $keluar_kursus = date("Y-m-d", strtotime($keluar_kursus));
        $tgl_sertifikat = date("Y-m-d", strtotime($tgl_sertifikat));
        $data_kursus = array(
            'nik' => $nik,
            'nama_kursus' => $nama_kursus,
            'lembaga' => $lembaga,
            'alamat' => $alamat_kursus,
            'no_sertifikat' => $no_ijasah_kursus,
            'tanggal_sertifikat' => $tgl_sertifikat,
            'tanggal_masuk' => $masuk_kursus,
            'tanggal_keluar' => $keluar_kursus,
            'apr' => $apr
        );
        if ($nama_kursus != '') {
            $this->db->insert('hr_mpeg_kursus', $data_kursus);
            $this->db->query("delete from hr_mpeg_kursus where nama_kursus=''");
        }
    }

    function update_kursus_mdl() {
        $nik = $this->input->post('nik');
        $nama_kursus = $this->input->post('nama_kursus');
        $alamat_kursus = $this->input->post('alamat_kursus');
        $masuk_kursus = $this->input->post('masuk_kursus');
        $keluar_kursus = $this->input->post('keluar_kursus');
        $lembaga = $this->input->post('lembaga');
        $no_ijasah_kursus = $this->input->post('no_ijasah_kursus');
        $tgl_sertifikat = $this->input->post('tgl_sertifikat');
        $noid = $this->input->post('noid_kursus');
        $apr = $this->session->userdata('kd_roles');
        $masuk_kursus = date("Y-m-d", strtotime($masuk_kursus));
        $keluar_kursus = date("Y-m-d", strtotime($keluar_kursus));
        $tgl_sertifikat = date("Y-m-d", strtotime($tgl_sertifikat));
        $kd_roles = $this->session->userdata('kd_roles');
        $apr = "";
        if ($kd_roles == 4) {
            $apr = "T";
        } else {
            $apr = 'F';
        }
        $data_kursus = array(
            'nik' => $nik,
            'nama_kursus' => $nama_kursus,
            'lembaga' => $lembaga,
            'alamat' => $alamat_kursus,
            'no_sertifikat' => $no_ijasah_kursus,
            'tanggal_sertifikat' => $tgl_sertifikat,
            'tanggal_masuk' => $masuk_kursus,
            'tanggal_keluar' => $keluar_kursus,
            'apr' => $apr,
            'id_edit' => $noid,
        );
        if ($kd_roles == 4) {

            $this->db->where('mpeg_khusus_id', $noid);
            $this->db->update('hr_mpeg_kursus', $data_kursus);
            echo"Asu";
        } else {
            $this->db->insert('hr_mpeg_kursus', $data_kursus);
            $this->db->query("update hr_pegawai set apr='F' where nik='$nik'");
        }
    }

    function delete_kursus_mdl() {
        $nik = $this->input->post('nik');
        $noid = $this->input->post('noid_kursus');
        $kd_roles = $this->session->userdata('kd_roles');
        $data_kursus = array(
            'nik' => $nik,
            'apr' => 'D',
            'id_edit' => $noid
        );

        if ($kd_roles == 4) {
            $this->db->query("delete from  	hr_mpeg_kursus where mpeg_khusus_id='$noid'");
        } else {
            $this->db->insert('hr_mpeg_kursus', $data_kursus);
            $this->db->query("update hr_pegawai set apr='F' where nik='$nik'");
        }
    }

    function add_karir_mdl() {
        $nik = $this->input->post('nik');
        $nama_perusahaan_jabatan = $this->input->post('nama_perusahaan_jabatan');
        $nama_pekerjaan = $this->input->post('nama_pekerjaan');
        $jabatan_terakhir_jabatan = $this->input->post('jabatan_terakhir_jabatan');
        $masuk_jabatan = $this->input->post('masuk_jabatan');
        $keluar_jabatan = $this->input->post('keluar_jabatan');
        $gaji_terakhir_jabatan = $this->input->post('gaji_terakhir_jabatan');
        $alasan_keluar_jabatan = $this->input->post('alasan_keluar_jabatan');
        $apr = $this->session->userdata('kd_roles');
        $masuk_jabatan = date('Y-m-d', strtotime($masuk_jabatan));
        $keluar_jabatan = date('Y-m-d', strtotime($keluar_jabatan));
        $kd_roles = $this->session->userdata('kd_roles');
        if ($gaji_terakhir_jabatan == '') {
            $gaji_terakhir_jabatan = 0;
        }
        if ($gaji_terakhir_jabatan == ' ') {
            $gaji_terakhir_jabatan = 0;
        }
        if ($kd_roles == 4) {
            $apr = "T";
        } else {
            $apr = 'A';
        }
        $data_karir = array(
            'nik' => $nik,
            'nama_perusahaan' => $nama_perusahaan_jabatan,
            'nama_pekerjaan' => $nama_pekerjaan,
            'jabatan_terakhir' => $jabatan_terakhir_jabatan,
            'tanggal_masuk' => $masuk_jabatan,
            'tanggal_keluar' => $keluar_jabatan,
            'gaji' => $gaji_terakhir_jabatan,
            'alasan_keluar' => $alasan_keluar_jabatan,
            'apr' => $apr
        );
        if ($nama_perusahaan_jabatan != '') {
            $this->db->insert('hr_mpeg_karir', $data_karir);
            $this->db->query("delete from hr_mpeg_karir where nama_perusahaan='' and nik='$nik'");
        }
    }

    function add_karir_mdl_edit() {
        $nik = $this->input->post('nik');
        $nama_perusahaan_jabatan = $this->input->post('nama_perusahaan_jabatan');
        $nama_pekerjaan = $this->input->post('nama_pekerjaan');
        $jabatan_terakhir_jabatan = $this->input->post('jabatan_terakhir_jabatan');
        $masuk_jabatan = $this->input->post('masuk_jabatan');
        $keluar_jabatan = $this->input->post('keluar_jabatan');
        $gaji_terakhir_jabatan = $this->input->post('gaji_terakhir_jabatan');
        $alasan_keluar_jabatan = $this->input->post('alasan_keluar_jabatan');


        $masuk_jabatan = date('Y-m-d', strtotime($masuk_jabatan));
        $keluar_jabatan = date('Y-m-d', strtotime($keluar_jabatan));
        if ($gaji_terakhir_jabatan == '') {
            $gaji_terakhir_jabatan = 0;
        }
        $kd_roles = $this->session->userdata('kd_roles');
        $apr = "";
        if ($kd_roles == 4) {
            $apr = "T";
        } else {
            $apr = 'A';
        }
        $data_karir = array(
            'nik' => $nik,
            'nama_perusahaan' => $nama_perusahaan_jabatan,
            'nama_pekerjaan' => $nama_pekerjaan,
            'jabatan_terakhir' => $jabatan_terakhir_jabatan,
            'tanggal_masuk' => $masuk_jabatan,
            'tanggal_keluar' => $keluar_jabatan,
            'gaji' => $gaji_terakhir_jabatan,
            'alasan_keluar' => $alasan_keluar_jabatan,
            'apr' => $apr
        );

        $this->db->insert('hr_mpeg_karir', $data_karir);
        $this->db->query("delete from hr_mpeg_karir where nama_perusahaan='' and nik='$nik'");
    }

    function update_karir_mdl() {
        $nik = $this->input->post('nik');
        $nama_perusahaan_jabatan = $this->input->post('nama_perusahaan_jabatan');
        $nama_pekerjaan = $this->input->post('nama_pekerjaan');
        $jabatan_terakhir_jabatan = $this->input->post('jabatan_terakhir_jabatan');
        $masuk_jabatan = $this->input->post('masuk_jabatan');
        $keluar_jabatan = $this->input->post('keluar_jabatan');
        $gaji_terakhir_jabatan = $this->input->post('gaji_terakhir_jabatan');
        $alasan_keluar_jabatan = $this->input->post('alasan_keluar_jabatan');
        $noid = $this->input->post('noid');
        $kd_roles = $this->session->userdata('kd_roles');
        $masuk_jabatan = date('Y-m-d', strtotime($masuk_jabatan));
        $keluar_jabatan = date('Y-m-d', strtotime($keluar_jabatan));
        $kd_roles = $this->session->userdata('kd_roles');
        if ($kd_roles == 4) {
            $apr = "T";
        } else {
            $apr = 'F';
        }

        $data_karir = array(
            'nik' => $nik,
            'nama_perusahaan' => $nama_perusahaan_jabatan,
            'nama_pekerjaan' => $nama_pekerjaan,
            'jabatan_terakhir' => $jabatan_terakhir_jabatan,
            'tanggal_masuk' => $masuk_jabatan,
            'tanggal_keluar' => $keluar_jabatan,
            'gaji' => $gaji_terakhir_jabatan,
            'alasan_keluar' => $alasan_keluar_jabatan,
            'apr' => $apr,
            'id_edit' => $noid,
        );

        /* $this->db->where('mpeg_karir_id', $noid);
          $this->db->update('hr_mpeg_karir', $data_karir); */


        if ($kd_roles == 4) {
            //$this->db->query("delete from  	hr_mpeg_kursus where mpeg_khusus_id='$noid'");
            $this->db->where('mpeg_karir_id', $noid);
            $this->db->update('hr_mpeg_karir', $data_karir);
        } else {
            $this->db->insert('hr_mpeg_karir', $data_karir);
            $this->db->query("update hr_pegawai set apr='F' where nik='$nik'");
        }
    }

    function delete_karir_mdl() {
        $nik = $_POST['nik'];
        $noid = $_POST['noid'];
        $kd_roles = $this->session->userdata('kd_roles');
        $data_kursus = array(
            'nik' => $nik,
            'apr' => 'D',
            'id_edit' => $noid
        );

        if ($kd_roles == 4) {
            $this->db->query("delete from  	hr_mpeg_karir where mpeg_karir_id='$noid'");
        } else {
            $this->db->insert('hr_mpeg_karir', $data_kursus);
            $this->db->query("update hr_pegawai set apr='F' where nik='$nik'");
        }
    }

    function load_kompetensi_pegawai($nik) {
        $query = $this->db->query("select hr_kompetensi_pegawai.id,hr_kompetensi_pegawai.nik,hr_kompetensi_pegawai.jenis_kompetensi,hr_kompetensi_pegawai.keterangan,hr_kompetensi_pegawai.id_kompetensi,hr_kompetensi.nama_kompetensi from hr_kompetensi_pegawai 
                left join hr_kompetensi 
                on hr_kompetensi_pegawai.id_kompetensi=hr_kompetensi.id_kompetensi
                where hr_kompetensi_pegawai.id_kompetensi > '1'
                and nik='$nik'");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_kompetensi() {
        $query = $this->db->query("select * from hr_kompetensi where id_kompetensi > '0' ");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_approval_pegawai() {
        $unit_kerja = $this->input->post('unit_kerja');
        $kd_jabatan = $this->session->userdata('kd_jabatan');
        $lokasi_kerja = $this->input->post('lokasi_kerja');
        $nik = $this->input->post('txtnik');
        $nama = $this->input->post('txtnama');
        $nik_s = $this->session->userdata('nik_session');
        $filter = "";
        $filter_user = "";
        $grup_id = "";
        $filter_pegawai = "";
        $kd_cabang_user = $this->session->userdata('cabang_user');
        $kd_unit_kerja_user = $this->session->userdata('kd_unit_kerja');
        $grup_id = $this->session->userdata('kd_roles');

        if ($lokasi_kerja == '' and $unit_kerja == '' and $nik == '' and $nama == '') {
            $filter_user = "";
        }
        // $filter_user="and hr_pegawai.kd_cabang='$kd_cabang_user' and   hr_pegawai.kd_unit_kerja='$kd_unit_kerja_user'";
        if ($lokasi_kerja != '') {
            $filter_user = " and hr_pegawai.kd_cabang='$lokasi_kerja'";
        }
        if ($unit_kerja != '') {
            $filter_user = $filter_user . " and hr_pegawai.kd_unit_kerja='$unit_kerja'";
        }
        if ($nik != '') {
            $filter_user = $filter_user . " and hr_pegawai.nik ilike '%$nik%'";
        }
        if ($nama != '') {
            $filter_user = $filter_user . " and  hr_pegawai.nama ilike '%$nama%'";
        }

        $query = $this->db->query("select 
                    DISTINCT(hr_pegawai.nik),
                    hr_pegawai.nama,
                    
                    to_char(hr_pegawai.tgl_masuk, 'dd-mm-yyyy') as tgl_masuk, 
                    to_char(hr_pegawai.tgl_capeg, 'dd-mm-yyyy') as tgl_capeg,
                    /*date_format(hr_pegawai.tgl_masuk, '%d-%m-%y') as tgl_masuk,
                    date_format(hr_pegawai.tgl_capeg, '%d-%m-%y') as tgl_capeg,*/
                    hr_ref_jabatan.nama_jabatan, 
                    hr_ref_unit_kerja.nama_unit_kerja, 
                    hr_ref_cabang.nama_cabang,
                    hr_ref_jabatan.kd_jabatan,
                    hr_ref_unit_kerja.kd_unit_kerja,
                    hr_ref_cabang.kd_cabang
                    FROM hr_pegawai
                    LEFT JOIN hr_ref_jabatan
                    ON hr_pegawai.kd_jabatan=hr_ref_jabatan.kd_jabatan
                    LEFT JOIN hr_ref_unit_kerja
                    ON hr_pegawai.kd_unit_kerja=hr_ref_unit_kerja.kd_unit_kerja
                    LEFT JOIN hr_ref_cabang
                    ON hr_pegawai.kd_cabang=hr_ref_cabang.kd_cabang 
                    
                    where hr_pegawai.apr ='F'  
                    $filter_user $filter $filter_pegawai 
                    LIMIT $this->limit OFFSET $this->offset");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function count_approval() {
        $unit_kerja = $this->input->post('unit_kerja');
        $kd_jabatan = $this->session->userdata('kd_jabatan');
        $lokasi_kerja = $this->input->post('lokasi_kerja');
        $nik = $this->input->post('txtnik');
        $nama = $this->input->post('txtnama');
        $nik_s = $this->session->userdata('nik_session');
        $filter = "";
        $filter_user = "";
        $grup_id = "";
        $filter_pegawai = "";
        $kd_cabang_user = $this->session->userdata('cabang_user');
        $kd_unit_kerja_user = $this->session->userdata('kd_unit_kerja');
        $grup_id = $this->session->userdata('kd_roles');

        if ($lokasi_kerja == '' and $unit_kerja == '' and $nik == '' and $nama == '') {
            $filter_user = "";
        }
        // $filter_user="and hr_pegawai.kd_cabang='$kd_cabang_user' and   hr_pegawai.kd_unit_kerja='$kd_unit_kerja_user'";
        if ($lokasi_kerja != '') {
            $filter_user = " and hr_pegawai.kd_cabang='$lokasi_kerja'";
        }
        if ($unit_kerja != '') {
            $filter_user = $filter_user . " and hr_pegawai.kd_unit_kerja='$unit_kerja'";
        }
        if ($nik != '') {
            $filter_user = $filter_user . " and hr_pegawai.nik ilike '%$nik%'";
        }
        if ($nama != '') {
            $filter_user = $filter_user . " and  hr_pegawai.nama ilike '%$nama%'";
        }
        $query = $this->db->query("select 
                    DISTINCT(hr_pegawai.nik),
                    hr_pegawai.nama,
                    
                    to_char(hr_pegawai.tgl_masuk, 'dd-mm-yyyy') as tgl_masuk, 
                    to_char(hr_pegawai.tgl_capeg, 'dd-mm-yyyy') as tgl_capeg,
                    /*date_format(hr_pegawai.tgl_masuk, '%d-%m-%y') as tgl_masuk,
                    date_format(hr_pegawai.tgl_capeg, '%d-%m-%y') as tgl_capeg,*/
                    hr_ref_jabatan.nama_jabatan, 
                    hr_ref_unit_kerja.nama_unit_kerja, 
                    hr_ref_cabang.nama_cabang,
                    hr_ref_jabatan.kd_jabatan,
                    hr_ref_unit_kerja.kd_unit_kerja,
                    hr_ref_cabang.kd_cabang
                    FROM hr_pegawai
                    LEFT JOIN hr_ref_jabatan
                    ON hr_pegawai.kd_jabatan=hr_ref_jabatan.kd_jabatan
                    LEFT JOIN hr_ref_unit_kerja
                    ON hr_pegawai.kd_unit_kerja=hr_ref_unit_kerja.kd_unit_kerja
                    LEFT JOIN hr_ref_cabang
                    ON hr_pegawai.kd_cabang=hr_ref_cabang.kd_cabang 
                    
                    where hr_pegawai.apr ='F' 
                    $filter_user $filter $filter_pegawai ");
        return $query->num_rows();
    }

    function approve_pegaawai_by_kd_roles() {
        $nik = $this->input->post('nik');
        $noid = 0;
        $status_kawin = '';
        $ptkp = '';
        $k_natura = '';
        $status_kawin = '';
        $status_keluarga = '';
        $gender = '';
        $q_profil = $this->db->query("select status_kawin,gender  from hr_pegawai_detail where nik='$nik'");
        if ($q_profil->num_rows() > 0):
            $row_profil = $q_profil->row();
            $status_kawin = $row_profil->status_kawin;
            $gender = $row_profil->gender;
        endif;
        $q_lev = $this->db->query("select kd_level  from hr_pegawai where nik='$nik'");
        if ($q_lev->num_rows() > 0):
            $row_lev = $q_lev->row();
            $kd_level = $row_lev->kd_level;

        endif;
        $get_property_tunjangan = $this->db->query("select hr_pegawai.kd_level ,hr_pegawai_detail.gender,hr_pegawai_detail.status_kawin,hr_user.grup_id from hr_pegawai
								left join hr_pegawai_detail on hr_pegawai_detail.nik=hr_pegawai.nik
								left join hr_user on hr_user.nik=hr_pegawai_detail.nik
								where hr_pegawai.nik='$nik'
								");

        foreach ($get_property_tunjangan->result() as $row_t) {
            $select_status_kawin_pegawai = $row_t->status_kawin;
            $select_pangkat = $row_t->kd_level;
            $gender = $row_t->gender;
        }

        if (($gender == 'P') or ($gender == 'Perempuan')) {
            $gender = 'P';
        }
        if (($gender == 'L') or ($gender == 'Laki-laki')) {
            $gender = 'L';
        }

        if (($select_status_kawin_pegawai == 'BK') or ($select_status_kawin_pegawai == 'Belum Kawin')) {
            $select_status_kawin_pegawai = 'BK';
        }

        if (($select_status_kawin_pegawai == 'K') or ($select_status_kawin_pegawai == 'Kawin')) {
            $select_status_kawin_pegawai = 'K';
        }



        $count_jumlah_anak = $this->db->query("select count(nik) as jumlah_anak from hr_mpeg_anak where nik='$nik'");
        foreach ($count_jumlah_anak->result_array() as $row) {
            $jumlah_anak = $row['jumlah_anak'];
        }
        if ($jumlah_anak > 3) {
            $jumlah_anak = 3;
        }




        if ($gender == 'P' and $select_pangkat == 0) {
            $k_natura = "b";
            $ptkp = "tk";
        }
        if ($gender == 'L' and $select_pangkat == 0) {
            $k_natura = "bl";
            $ptkp = "tk";
        }

        if ($select_status_kawin_pegawai == 'BK' and $jumlah_anak == 0 and $gender == 'P' and $select_pangkat > 0) {
            $k_natura = "b";
            $ptkp = "tk";
        }
        if ($select_status_kawin_pegawai == 'BK' and $jumlah_anak == 0 and $gender == 'L' and $select_pangkat > 0) {
            $k_natura = "k0";
            $ptkp = "tk";
        }

        if ($select_status_kawin_pegawai == 'K' and $jumlah_anak == 0 and $gender == 'P' and $select_pangkat > 0) {
            $k_natura = "b";
            $ptkp = "k";
        }
        if ($select_status_kawin_pegawai == 'K' and $jumlah_anak == 0 and $gender == 'L' and $select_pangkat > 0) {
            $k_natura = "k0";
            $ptkp = "k";
        }


        if ($select_status_kawin_pegawai == 'K' and $gender == 'L' and $jumlah_anak > 0 and $select_pangkat > 0) {
            $k_natura = "k" . $jumlah_anak;
            $ptkp = "k";
        }
        if ($select_status_kawin_pegawai == 'K' and $gender == 'P' and $jumlah_anak > 0 and $select_pangkat > 0) {
            $k_natura = "kts" . $jumlah_anak;
            $ptkp = "k";
        }
        if ($select_status_kawin_pegawai == 'BK' and $gender == 'L' and $jumlah_anak > 0 and $select_pangkat > 0) {
            $k_natura = "k" . $jumlah_anak;
            $ptkp = "k";
        }
        if ($select_status_kawin_pegawai == 'BK' and $gender == 'P' and $jumlah_anak > 0 and $select_pangkat > 0) {
            $k_natura = "kts" . $jumlah_anak;
            $ptkp = "k";
        }


        if ($gender == 'L' and $select_status_kawin_pegawai == 'K') {
            $status_keluarga = 'X/' . $jumlah_anak;
        }
        if ($gender == 'P' and $select_status_kawin_pegawai == 'K') {
            $status_keluarga = 'Y/' . $jumlah_anak;
        }
        if ($gender == 'P' and $select_status_kawin_pegawai == 'D') {
            $status_keluarga = 'X/' . $jumlah_anak;
        }
        if ($gender == 'P' and $select_status_kawin_pegawai == 'J') {
            $status_keluarga = 'Y/' . $jumlah_anak;
        }

        if ($gender == 'L' and $select_pangkat == '0' and $select_status_kawin_pegawai == 'BK') {
            $status_keluarga = 'BL';
        }
        if ($gender == 'P' and $select_pangkat == '0' and $select_status_kawin_pegawai == 'BK') {
            $status_keluarga = 'BP';
        }

        if ($gender == 'L' and $select_status_kawin_pegawai == 'BK') {
            $status_keluarga = 'BL';
        }
        if ($gender == 'P' and $select_status_kawin_pegawai == 'BK') {
            $status_keluarga = 'BP';
        }

        $data_setup_tunjangan = array(
            'nik' => $nik,
            'jumlah_anak' => $jumlah_anak,
            'persentase_gaji' => '100',
            'nilai_kontrak' => '0',
            'status_keluarga' => $status_keluarga,
            'status_ptkp' => $ptkp,
            'kelompok_natura' => $k_natura
        );
        $this->db->trans_start();
        $this->db->where('nik', $nik);
        $this->db->update('hr_setup_tunjangan_sejahtera', $data_setup_tunjangan);
        $this->db->trans_complete();
    }

    function approve_pegaawai_approval_mdl($nik) {
        $lnik = $nik;
        $replacer = array("%20");
        $replacewith = array(" ");
        $nik = str_replace($replacer, $replacewith, $lnik);
        $noid = 0;
        $status_kawin = '';
        $ptkp = '';
        $k_natura = '';
        $status_kawin = '';
        $status_keluarga = '';
        $gender = '';
        //*-------------- GET STATUS KTS ---------------*//
        $q_profil = $this->db->query("select status_kawin,gender  from hr_pegawai_detail where nik='$nik'");
        if ($q_profil->num_rows() > 0):
            $row_profil = $q_profil->row();
            $status_kawin = $row_profil->status_kawin;
            $gender = $row_profil->gender;
        endif;
        $q_lev = $this->db->query("select kd_level  from hr_pegawai where nik='$nik'");
        if ($q_lev->num_rows() > 0):
            $row_lev = $q_lev->row();
            $kd_level = $row_lev->kd_level;

        endif;
        /* ----------------------------------------------- */
        //*-------------- UPDATE / DELETE  ANAK ----------*/
        $query_anak = $this->db->query("select id_edit from hr_mpeg_anak where apr='F' and nik='$nik'");
        foreach ($query_anak->result_array() as $row) {
            $noid = $row['id_edit'];
            if ($noid == '') {
                $noid = 0;
            }
            $this->db->query("delete from hr_mpeg_anak where hr_mpeg_anak.mpeg_anak_id='$noid' and apr='T'");
            $this->db->query("update hr_mpeg_anak set apr='T' where id_edit='$noid' and apr='F'");
        }
        //*-------------- ADD  ANAK ----------*/
        $query_anak = $this->db->query("select mpeg_anak_id from hr_mpeg_anak where apr='A' and nik='$nik'");
        foreach ($query_anak->result_array() as $row) {
            $noid = $row['mpeg_anak_id'];
            if ($noid == '') {
                $noid = 0;
            }
            $this->db->query("update hr_mpeg_anak set apr='T' where mpeg_anak_id='$noid'");
        }
        //*------------------ DELETE  ANAK --------------*/
        $query_anak_delete = $this->db->query("select id_edit from hr_mpeg_anak where apr='D' and nik='$nik'");
        foreach ($query_anak_delete->result_array() as $row_anak) {
            $noid = $row_anak['id_edit'];
            if ($noid == '') {
                $noid = 0;
            }
            $this->db->query("delete from hr_mpeg_anak where hr_mpeg_anak.mpeg_anak_id='$noid'");
            $this->db->query("delete from hr_mpeg_anak where hr_mpeg_anak.id_edit='$noid' and apr='D'");
        }
        /* ----------------------------------------------- */
        //*-------------- UPDATE / DELETE  SEKOLAH ----------*/
        $query_pendidikan = $this->db->query("select id_edit from hr_mpeg_sekolah where apr='F' and nik='$nik'");
        foreach ($query_pendidikan->result_array() as $row) {
            $noid = $row['id_edit'];
            if ($noid == '') {
                $noid = 0;
            }
            $this->db->query("delete from  	hr_mpeg_sekolah where mpeg_sekolah_id='$noid'");
            $this->db->query("update 	hr_mpeg_sekolah set apr='T' where id_edit='$noid'");
        }
        //*-------------- ADD  PENDIDIKAN ----------*/
        $query_anak_add = $this->db->query("select mpeg_sekolah_id from hr_mpeg_sekolah where apr='A' and nik='$nik'");
        foreach ($query_anak_add->result_array() as $row) {
            $noid = $row['mpeg_sekolah_id'];
            if ($noid == '') {
                $noid = 0;
            }
            $this->db->query("update hr_mpeg_sekolah set apr='T' where mpeg_sekolah_id='$noid'");
        }
        //*------------------ DELETE  PENDIDIKAN --------------*/
        $query_pendidikan_delete = $this->db->query("select id_edit from hr_mpeg_sekolah where apr='D' and nik='$nik'");
        foreach ($query_pendidikan_delete->result_array() as $row_pddk) {
            $noid = $row_pddk['id_edit'];
            if ($noid == '') {
                $noid = 0;
            }
            $this->db->query("delete from hr_mpeg_sekolah where hr_mpeg_sekolah.mpeg_sekolah_id='$noid'");
            $this->db->query("delete from hr_mpeg_sekolah where hr_mpeg_sekolah.id_edit='$noid' and apr='D'");
        }
        /* ----------------------------------------------- */
        //*-------------- UPDATE / DELETE  PELATIHAN ----------*/
        $query_pelatihan = $this->db->query("select id_edit from hr_mpeg_kursus where apr='F' and nik='$nik'");
        foreach ($query_pelatihan->result_array() as $row_pelatihan) {
            $noid = $row_pelatihan['id_edit'];
            if ($noid == '') {
                $noid = 0;
            }
            $this->db->query("delete from  	hr_mpeg_kursus where mpeg_khusus_id='$noid'");
            $this->db->query("update 	hr_mpeg_kursus set apr='T' where id_edit='$noid'");
        }
        //*-------------- ADD  PELATIHAN ----------*/
        $query_pelatihan = $this->db->query("select mpeg_khusus_id from hr_mpeg_kursus where apr='A' and nik='$nik'");
        foreach ($query_pelatihan->result_array() as $row_pelatihan) {
            $noid = $row_pelatihan['mpeg_khusus_id'];
            if ($noid == '') {
                $noid = 0;
            }
            $this->db->query("update hr_mpeg_kursus set apr='T' where mpeg_khusus_id='$noid'");
        }
        //*------------------ DELETE  PELATIHAN --------------*/
        $query_pelatihan_delete = $this->db->query("select id_edit from hr_mpeg_kursus where apr='D' and nik='$nik'");
        foreach ($query_pelatihan_delete->result_array() as $row_pelth) {
            $noid = $row_pelth['id_edit'];
            if ($noid == '') {
                $noid = 0;
            }
            $this->db->query("delete from hr_mpeg_kursus where hr_mpeg_kursus.mpeg_khusus_id='$noid'");
            $this->db->query("delete from hr_mpeg_kursus where hr_mpeg_kursus.id_edit='$noid' and apr='D'");
        }
        /* ----------------------------------------------- */
        //*-------------- UPDATE / DELETE  KARIR ----------*/
        $query_karir = $this->db->query("select id_edit from hr_mpeg_karir where apr='F' and nik='$nik'");
        foreach ($query_karir->result_array() as $row_pelatihan) {
            $noid = $row_pelatihan['id_edit'];
            if ($noid == '') {
                $noid = 0;
            }
            $this->db->query("delete from  	hr_mpeg_karir where mpeg_karir_id='$noid'");
            $this->db->query("update 	hr_mpeg_karir set apr='T' where id_edit='$noid'");
        }
        //*-------------- ADD  KARIR ----------*/
        $query_karir = $this->db->query("select mpeg_karir_id from hr_mpeg_karir where apr='A' and nik='$nik'");
        foreach ($query_karir->result_array() as $row_pelatihan) {
            $noid = $row_pelatihan['mpeg_karir_id'];
            if ($noid == '') {
                $noid = 0;
            }
            $this->db->query("update hr_mpeg_karir set apr='T' where mpeg_karir_id='$noid'");
        }
        //*------------------ DELETE  KARIR --------------*/
        $query_karir_delete = $this->db->query("select id_edit from hr_mpeg_karir where apr='D' and nik='$nik'");
        foreach ($query_karir_delete->result_array() as $row_karir) {
            $noid = $row_karir['id_edit'];
            if ($noid == '') {
                $noid = 0;
            }
            $this->db->query("delete from hr_mpeg_karir where hr_mpeg_karir.mpeg_karir_id='$noid'");
            $this->db->query("delete from hr_mpeg_karir where hr_mpeg_karir.id_edit='$noid' and apr='D'");
        }

        $this->db->query("update hr_mpeg_anak set apr='T' where nik='$nik' and apr='F'");
        $this->db->query("update hr_mpeg_anak set apr='T' where nik='$nik' and apr='F'");
        $this->db->query("update hr_mpeg_karir set apr='T' where nik='$nik' and apr='F' ");
        $this->db->query("update hr_mpeg_sekolah set apr='T' where nik='$nik' and apr='F' ");

        $this->db->query("delete from hr_mpeg_karir where apr='D' and nik='$nik'");
        $this->db->query("update hr_pegawai set apr='T' where nik='$nik'");
        $this->db->query("delete from hr_pegawai_detail where nik='$nik' and apr='T'");
        $this->db->query("update hr_pegawai_detail set apr='T' where nik='$nik' and apr='F'");

        $get_property_tunjangan = $this->db->query("select hr_pegawai.kd_level ,hr_pegawai_detail.gender,hr_pegawai_detail.status_kawin,hr_user.grup_id from hr_pegawai
								left join hr_pegawai_detail on hr_pegawai_detail.nik=hr_pegawai.nik
								left join hr_user on hr_user.nik=hr_pegawai_detail.nik
								where hr_pegawai.nik='$nik'
								");

        foreach ($get_property_tunjangan->result() as $row_t) {
            $select_status_kawin_pegawai = $row_t->status_kawin;
            $select_pangkat = $row_t->kd_level;
            $gender = $row_t->gender;
        }

        if (($gender == 'P') or ($gender == 'Perempuan')) {
            $gender = 'P';
        }
        if (($gender == 'L') or ($gender == 'Laki-laki')) {
            $gender = 'L';
        }

        if (($select_status_kawin_pegawai == 'BK') or ($select_status_kawin_pegawai == 'Belum Kawin')) {
            $select_status_kawin_pegawai = 'BK';
        }

        if (($select_status_kawin_pegawai == 'K') or ($select_status_kawin_pegawai == 'Kawin')) {
            $select_status_kawin_pegawai = 'K';
        }



        $count_jumlah_anak = $this->db->query("select count(nik) as jumlah_anak from hr_mpeg_anak where nik='$nik'");
        foreach ($count_jumlah_anak->result_array() as $row) {
            $jumlah_anak = $row['jumlah_anak'];
        }
        if ($jumlah_anak > 3) {
            $jumlah_anak = 3;
        }




        if ($gender == 'P' and $select_pangkat == 0) {
            $k_natura = "b";
            $ptkp = "tk";
        }
        if ($gender == 'L' and $select_pangkat == 0) {
            $k_natura = "bl";
            $ptkp = "tk";
        }

        if ($select_status_kawin_pegawai == 'BK' and $jumlah_anak == 0 and $gender == 'P' and $select_pangkat > 0) {
            $k_natura = "b";
            $ptkp = "tk";
        }
        if ($select_status_kawin_pegawai == 'BK' and $jumlah_anak == 0 and $gender == 'L' and $select_pangkat > 0) {
            $k_natura = "k0";
            $ptkp = "tk";
        }

        if ($select_status_kawin_pegawai == 'K' and $jumlah_anak == 0 and $gender == 'P' and $select_pangkat > 0) {
            $k_natura = "b";
            $ptkp = "k";
        }
        if ($select_status_kawin_pegawai == 'K' and $jumlah_anak == 0 and $gender == 'L' and $select_pangkat > 0) {
            $k_natura = "k0";
            $ptkp = "k";
        }


        if ($select_status_kawin_pegawai == 'K' and $gender == 'L' and $jumlah_anak > 0 and $select_pangkat > 0) {
            $k_natura = "k" . $jumlah_anak;
            $ptkp = "k";
        }
        if ($select_status_kawin_pegawai == 'K' and $gender == 'P' and $jumlah_anak > 0 and $select_pangkat > 0) {
            $k_natura = "kts" . $jumlah_anak;
            $ptkp = "k";
        }
        if ($select_status_kawin_pegawai == 'BK' and $gender == 'L' and $jumlah_anak > 0 and $select_pangkat > 0) {
            $k_natura = "k" . $jumlah_anak;
            $ptkp = "k";
        }
        if ($select_status_kawin_pegawai == 'BK' and $gender == 'P' and $jumlah_anak > 0 and $select_pangkat > 0) {
            $k_natura = "kts" . $jumlah_anak;
            $ptkp = "k";
        }


        if ($gender == 'L' and $select_status_kawin_pegawai == 'K') {
            $status_keluarga = 'X/' . $jumlah_anak;
        }
        if ($gender == 'P' and $select_status_kawin_pegawai == 'K') {
            $status_keluarga = 'Y/' . $jumlah_anak;
        }
        if ($gender == 'P' and $select_status_kawin_pegawai == 'D') {
            $status_keluarga = 'X/' . $jumlah_anak;
        }
        if ($gender == 'P' and $select_status_kawin_pegawai == 'J') {
            $status_keluarga = 'Y/' . $jumlah_anak;
        }

        if ($gender == 'L' and $select_pangkat == '0' and $select_status_kawin_pegawai == 'BK') {
            $status_keluarga = 'BL';
        }
        if ($gender == 'P' and $select_pangkat == '0' and $select_status_kawin_pegawai == 'BK') {
            $status_keluarga = 'BP';
        }

        if ($gender == 'L' and $select_status_kawin_pegawai == 'BK') {
            $status_keluarga = 'BL';
        }
        if ($gender == 'P' and $select_status_kawin_pegawai == 'BK') {
            $status_keluarga = 'BP';
        }

        $data_setup_tunjangan = array(
            'nik' => $nik,
            'jumlah_anak' => $jumlah_anak,
            'persentase_gaji' => '100',
            'nilai_kontrak' => '0',
            'status_keluarga' => $status_keluarga,
            'status_ptkp' => $ptkp,
            'kelompok_natura' => $k_natura
        );
        $this->db->trans_start();
        $this->db->where('nik', $nik);
        $this->db->update('hr_setup_tunjangan_sejahtera', $data_setup_tunjangan);
        $this->db->trans_complete();
    }

    function reject_approval_mdl($nik) {
        $lnik = $nik;
        $replacer = array("%20");
        $replacewith = array(" ");
        $nik = str_replace($replacer, $replacewith, $lnik);
        $query_anak = $this->db->query("select mpeg_anak_id from hr_mpeg_anak where apr='F' and nik='$nik'");
        foreach ($query_anak->result_array() as $row) {
            $noid = $row['mpeg_anak_id'];
            $this->db->query("delete from  hr_mpeg_anak where mpeg_anak_id='$noid'");
        }
        $this->db->query("delete from hr_mpeg_anak where apr='D' and nik='$nik'");

        $query_pendidikan = $this->db->query("select mpeg_sekolah_id from hr_mpeg_sekolah where apr='F' and nik='$nik'");
        foreach ($query_pendidikan->result_array() as $row) {
            $noid = $row['mpeg_sekolah_id'];
            $this->db->query("delete from  	hr_mpeg_sekolah where mpeg_sekolah_id='$noid'");
        }
        $this->db->query("delete from hr_mpeg_sekolah where apr='D' and nik='$nik'");

        $query_pendidikan = $this->db->query("select mpeg_khusus_id from hr_mpeg_kursus where apr='F' and nik='$nik'");
        foreach ($query_pendidikan->result_array() as $row) {
            $noid = $row['mpeg_khusus_id'];
            $this->db->query("delete from  	hr_mpeg_kursus where mpeg_khusus_id='$noid'");
        }
        $this->db->query("delete from hr_mpeg_kursus where apr='D' and nik='$nik'");

        $query_pendidikan = $this->db->query("select mpeg_karir_id from hr_mpeg_karir where apr='F' and nik='$nik'");
        foreach ($query_pendidikan->result_array() as $row) {
            $noid = $row['mpeg_karir_id'];
            $this->db->query("delete from  	hr_mpeg_karir where mpeg_karir_id='$noid'");
        }
        $this->db->query("delete from hr_mpeg_karir where apr='D' and nik='$nik'");
        $query_pendidikan = $this->db->query("select id from hr_kompetensi_pegawai where apr='F' and nik='$nik'");
        foreach ($query_pendidikan->result_array() as $row) {
            $noid = $row['id'];
            $this->db->query("delete from  	hr_kompetensi_pegawai where id='$noid'");
        }
        $this->db->query("delete from hr_kompetensi_pegawai where apr='D' and nik='$nik'");




        $this->db->query("delete from  hr_pegawai_detail where nik_tmp='$nik' and apr='F'");
        $this->db->query("update hr_pegawai set apr='T' where nik='$nik'");
    }

    function disabled_user_mdl() {
        $nik = $_POST['nik'];
        $kd_roles = $this->session->userdata('kd_roles');
        if ($kd_roles == 4) {
            $this->db->query("update hr_pegawai set apr='T' where nik='$nik'");
            $this->approve_pegaawai_by_kd_roles();
        } else {
            $this->db->query("update hr_pegawai set apr='F' where nik='$nik'");
        }
    }

    function cetak_paper_mdl() {
        /* get the session */
        $cabang_user = $this->session->userdata('cabang_user');
        $unit_kerja_user = $this->session->userdata('unit_kerja_ses');
        $kd_roles = $this->session->userdata('kd_roles');
        $nik_session = $this->session->userdata('nik_session');

        /* --------------- */

        $flokasi = $this->input->post('filter_lokasi');
        $funitkerja = $this->input->post('filter_unit_kerja');
        $kd_unit_kerja = "";
        $kd_cabang = "";

        $flokasi = $this->input->post('filter_lokasi');
        $funitkerja = $this->input->post('filter_unit_kerja');
        $kd_cabang = $flokasi;
        $kd_unit_kerja = $funitkerja;

        if ($kd_roles = '19') {
            $filter_pegawai = "and hr_pegawai.nik='$nik_session'";
        }


        $query = "SELECT   
                    hr_pegawai.nik, 
                    hr_pegawai.nama, 
                    hr_pegawai.apr, 
                    to_char(hr_pegawai.tgl_masuk, 'dd-mm-yyyy') as tgl_masuk, 
                    to_char(hr_pegawai.tgl_capeg, 'dd-mm-yyyy') as tgl_capeg,                     
                    hr_pegawai_detail.g_depan, 
                    hr_pegawai_detail.g_belakang, 
                    hr_pegawai_detail.tmp_lahir, 
                    to_char(hr_pegawai_detail.tgl_lahir, 'dd-mm-yyyy') as tgl_lahir,
                    hr_pegawai_detail.gender,                 
                                
                    hr_ref_jabatan.nama_jabatan, 
                    hr_ref_unit_kerja.nama_unit_kerja, 
                    hr_ref_cabang.nama_cabang,
                    hr_ref_jabatan.kd_jabatan,
                    hr_ref_unit_kerja.kd_unit_kerja,
                    hr_ref_cabang.kd_cabang
                    FROM hr_pegawai
                    LEFT JOIN hr_ref_jabatan
                    ON hr_pegawai.kd_jabatan=hr_ref_jabatan.kd_jabatan
                    LEFT JOIN hr_ref_unit_kerja
                    ON hr_pegawai.kd_unit_kerja=hr_ref_unit_kerja.kd_unit_kerja
                    LEFT JOIN hr_ref_cabang
                    ON hr_pegawai.kd_cabang=hr_ref_cabang.kd_cabang 
                    LEFT JOIN hr_pegawai_detail
                    ON hr_pegawai.nik=hr_pegawai_detail.nik 

                    where 
                    hr_pegawai.status_aktif='Aktif' 
                    ORDER BY hr_pegawai.nama ASC LIMIT 20";

        $q = $this->db->query($query);
        foreach ($q->result() as $data) {
            $hasil[] = $data;
        }
        return $hasil;
    }

    function simpan_workflow_penempatan($penempatan_id=0) {
        $query_nodes = $this->db->query("select nodes from hr_detail_workflow hdw left join hr_ref_workflow hrw
                on hdw.id_workflow=hrw.id_workflow where hdw.id_workflow=7
                order by hdw.urutan
                ");
        $kd_cabang = $this->session->userdata('cabang_user');
        $nodes = $this->tools->getObjeckWorkflow($kd_cabang); // ambil objeck - objeck workflownya		

        foreach ($query_nodes->result() as $row_nodes) {

            $data['penempatan_id'] = $penempatan_id;

            $data['nik'] = $nodes[$row_nodes->nodes]['nik'];
            $data['kd_jabatan'] = $nodes[$row_nodes->nodes]['kd_jabatan'];

            $data['add_tanggal'] = date('Y-m-d');
            $data['step'] = $row_nodes->nodes;

            if ($row_nodes->nodes == 'pemohon') {
                $data['status'] = 'DONE';
            } elseif ($row_nodes->nodes == 'sdm') {
                $data['status'] = 'ENABLED';
            } else {
                $data['status'] = 'DISABLED';
            }
            $this->db->insert('hr_apr_penempatan', $data);
        }
    }

    function edit_workflow_sppd($sppd_id=0) {
        $data['status'] = 'ENABLED';
        $this->db->where('step', 'atasan1');
        $this->db->where('sppd_id', $sppd_id);
        $this->db->update('hr_apr_sppd', $data);

        $data['status'] = 'DONE';
        $this->db->where('step', 'pemohon');
        $this->db->where('sppd_id', $sppd_id);
        $this->db->update('hr_apr_sppd', $data);
    }

    function simpan_pengajuan_penempatan() {

        $data['kd_unit_kerja'] = $this->input->post('kd_unit_kerja');
        $data['jabatan'] = $this->input->post('kd_jabatan');
        $data['nama'] = $this->input->post('nama');
        $data['no_seleksi'] = $this->input->post('no_seleksi');
        $data['kd_cabang'] = $this->input->post('kd_cabang');
        $data['nilai'] = $this->input->post('nilai');
        $data['Pendidikan'] = $this->input->post('pendidikan');
        $data['seleksi_pegawai_id'] = $this->input->post('seleksi_pegawai_id');


        $this->db->insert('hr_penempatan', $data);
        return $this->db->insert_id();
    }

    function edit_pengajuan_sppd($sppd_id) {
        $data['kd_unit_kerja'] = $this->input->post('kd_unit_kerja');
        $data['kd_jabatan'] = $this->input->post('jabatan_pemohon');
        $data['kd_level'] = $this->input->post('kd_level');
        $data['kd_sppd'] = $this->input->post('kd_sppd');
        $data['keterangan'] = $this->input->post('alasan_sppd');
        $data['lama_sppd'] = $this->input->post('lamat_sppd');
        $data['kd_cabang'] = $this->input->post('kd_cabang');
        $data['tgl_mulai_sppd'] = date('Y-m-d', strtotime($this->input->post('tgl_mulai')));
        $data['tgl_selesai_sppd'] = date('Y-m-d', strtotime($this->input->post('tgl_selesai')));
        $data['kota_asal'] = $this->input->post('kota_asal');
        $data['kota_tujuan'] = $this->input->post('kota_tujuan');
        $data['total_biaya'] = $this->input->post('total_biaya_sppd_karyawan');
        $data['biaya_angkutan'] = $this->input->post('biaya_angkutan');
        $data['biaya_harian'] = $this->input->post('biaya_harian');

        $this->db->where('sppd_id', $sppd_id);
        $this->db->update('hr_sppd', $data);
        return $sppd_id;
    }

    function approvedPenempatan() {
        //$step=$this->input->post('step');
        $penempatan_id = $this->input->post('penempatan_id');
        $grup_id = $this->session->userdata('kd_roles');
        $id_jabatan_baru = $this->input->post('txtjab');
        $cabang = "";
        $unit_kerja = "";
        $jabatan = "";
        if ($id_jabatan_baru == '')
            $id_jabatan_baru = 0;
        $get_unit_kerja = $this->db->query("select 
                        kd_unit_kerja,kd_jabatan,kd_cabang 
                        FROM 
                        hr_permintaan_pegawai WHERE 
                        permintaan_pegawai_id='$id_jabatan_baru'");
        if ($get_unit_kerja->num_rows() > 0):
            $row_profil = $get_unit_kerja->row();
            $unit_kerja = $row_profil->kd_unit_kerja;
            $jabatan = $row_profil->kd_jabatan;
            $cabang = $row_profil->kd_cabang;
        endif;



        /* ----- Get Next Step And Urutan --- */
        $grup_id = $this->session->userdata('kd_roles');
        $next_step = "";
        $nodes = "";
        $position_dok = "";
        $next_step_urutan = "";
        /* --> Get Next Roles */
        $get_my_step = $this->db->query("select urutan from hr_detail_workflow where nodes = '$grup_id'  and id_workflow='13'");
        foreach ($get_my_step->result_array() as $row_urutan) {
            $next_step_urutan = $row_urutan['urutan'];
        }
        $get_my_step = $this->db->query("select urutan,nodes from hr_detail_workflow where urutan > '$next_step_urutan' and id_workflow='13' ORDER BY urutan ASC limit 1 ");
        foreach ($get_my_step->result_array() as $row) {
            $next_step = $row['nodes'];
        }
        //$add_by=$this->input->post('add_by');
        if ($grup_id != '4' and $grup_id != '6'):
            $data['status'] = $next_step;
        endif;
        if ($grup_id == '6'):
            $data['no_sk'] = 'DIR/PENEMPATAN/' . $penempatan_id . '/' . date('Y');
            $data['tgl_sk'] = date('Y-m-d');
            $data['status'] = 'Finished';
        endif;
        if ($grup_id == '4'):
            $data['jabatan'] = $jabatan;
            $data['kd_unit_kerja'] = $unit_kerja;
            $data['kd_cabang'] = $cabang;
            $data['status'] = $next_step;
        endif;



        $this->db->where('penempatan_id', $this->input->post('penempatan_id'));
        $this->db->update('hr_penempatan', $data);
    }

    function return_to_sdm() {
        $penempatan_id = $this->input->post('penempatan_id');
        $grup_id = $this->session->userdata('kd_roles');
        $id_jabatan_baru = $this->input->post('txtjab');
        $cabang = "";
        $unit_kerja = "";

        $data['status'] = 4;

        $this->db->where('penempatan_id', $this->input->post('penempatan_id'));
        $this->db->update('hr_penempatan', $data);
    }

    function returnedPenempatan() {
        /* $add_by=$this->input->post('add_by');
          $data['status']='Return By '.$add_by;
          $this->db->where('penempatan_id',$this->input->post('penempatan_id'));
          $this->db->update('hr_penempatan', $data); */
        //$step=$this->input->post('step');
        $penempatan_id = $this->input->post('penempatan_id');
        $grup_id = $this->session->userdata('kd_roles');
        $id_jabatan_baru = $this->input->post('txtjab');
        $cabang = "";
        $unit_kerja = "";
        $jabatan = "";
        if ($id_jabatan_baru == '')
            $id_jabatan_baru = 0;
        $get_unit_kerja = $this->db->query("select 
                        kd_unit_kerja,kd_jabatan,kd_cabang 
                        FROM 
                        hr_permintaan_pegawai WHERE 
                        permintaan_pegawai_id='$id_jabatan_baru'");
        if ($get_unit_kerja->num_rows() > 0):
            $row_profil = $get_unit_kerja->row();
            $unit_kerja = $row_profil->kd_unit_kerja;
            $jabatan = $row_profil->kd_jabatan;
            $cabang = $row_profil->kd_cabang;
        endif;



        /* ----- Get Next Step And Urutan --- */
        $grup_id = $this->session->userdata('kd_roles');
        $next_step = "";
        $nodes = "";
        $position_dok = "";
        $next_step_urutan = "";
        /* --> Get Next Roles */
        $get_my_step = $this->db->query("select urutan from hr_detail_workflow where nodes = '$grup_id'  and id_workflow='13'");
        foreach ($get_my_step->result_array() as $row_urutan) {
            $next_step_urutan = $row_urutan['urutan'];
        }
        $get_my_step = $this->db->query("select urutan,nodes from hr_detail_workflow where urutan < '$next_step_urutan' and id_workflow='13' ORDER BY urutan DESC limit 1 ");
        foreach ($get_my_step->result_array() as $row) {
            $next_step = $row['nodes'];
        }
        if ($grup_id == '6'):

            $data['no_sk'] = 'DIR/PENEMPATAN/' . $penempatan_id . '/' . date('Y');
            $data['tgl_sk'] = date('Y-m-d');
            $data['status'] = $next_step;
        endif;
        if ($grup_id == '4'):
            $data['jabatan'] = $jabatan;
            $data['kd_unit_kerja'] = $unit_kerja;
            $data['kd_cabang'] = $cabang;
            $data['status'] = $next_step;
        endif;
        //$add_by=$this->input->post('add_by');
        if ($grup_id != '4' and $grup_id != '6'):
            $data['status'] = $next_step;
        endif;
        $this->db->where('penempatan_id', $this->input->post('penempatan_id'));
        $this->db->update('hr_penempatan', $data);
    }

    function rejectedPenempatan() {
        $add_by = $this->input->post('add_by');
        $data['status'] = 'Rejected By ' . $add_by;
        $this->db->where('penempatan_id', $this->input->post('penempatan_id'));
        $this->db->update('hr_penempatan', $data);
        $penempatan_id = $this->input->post('penempatan_id');
        $query = $this->db->query("select no_seleksi from hr_penempatan where penempatan_id='$penempatan_id'");
        foreach ($query->result_array() as $row) {
            $no_seleksi = $row['no_seleksi'];
        }

        $data_2['status_seleksi'] = 'Penolakan Penempatan';
        $this->db->where('no_seleksi', $no_seleksi);
        $this->db->update('hr_seleksi_pegawai', $data_2);
    }

    function addHistoryKomentar() {
        $grup_id = $this->session->userdata('kd_roles');
        $query = $this->db->query("select grup_deskripsi from hr_grup where grup_id='$grup_id'");
        foreach ($query->result_array() as $row) {
            $desk = $row['grup_deskripsi'];
        }
        $nik = $this->session->userdata('nik_session');

        $data['cuti_id'] = $this->input->post('penempatan_id');
        $data['add_by'] = $nik . '/' . $desk;
        $data['tgl_by'] = date('Y-m-d');
        $data['detail'] = $this->input->post('komentar');
        $data['id_workflow'] = '13';
        $this->db->insert('hr_komentar', $data);
    }

    function switch_step() {
        $penempatan_id = $this->input->post('penempatan_id');
        $data['status'] = 'DONE';
        $this->db->where('kd_apr_penempatan', $this->input->post('kd_appr_penempatan'));
        $this->db->update('hr_apr_penempatan', $data);


        $data['status'] = 'ENABLED';
        $apr_penempatan_id_next = $this->input->post('kd_appr_penempatan') + 1;
        $this->db->where('penempatan_id', $penempatan_id);
        $this->db->where('kd_apr_penempatan', $apr_penempatan_id_next);
        $this->db->update('hr_apr_penempatan', $data);


        $cekStep = $this->db->query("select * from hr_apr_penempatan where penempatan_id='$penempatan_id' 
                and kd_apr_penempatan='$apr_penempatan_id_next' and status='ENABLED'
                ");

        //================ UPDATE FINISHED JIKA MEMANG SUDAH TIDAK ADA NODE LAGI ===============
        if ($cekStep->num_rows() == 0) {
            $data['status'] = 'Finished';
            $this->db->where('penempatan_id', $this->input->post('penempatan_id'));
            $this->db->update('hr_penempatan', $data);
        }
        //================ END UPDATE FINISHED JIKA MEMANG SUDAH TIDAK ADA NODE LAGI ===============
    }

    function switch_step_returned() {
        $penempatan_id = $this->input->post('penempatan_id');
        $data['status'] = 'DISABLED';
        $this->db->where('penempatan_id', $this->input->post('penempatan_id'));
        $this->db->update('hr_apr_penempatan', $data);
    }

    function cekStatusFlowPenempatan() {
        $nik = $this->session->userdata('nik_session');
        $query = $this->db->query("select nik from hr_apr_penempatan where nik like '%00 00 022%' and status='ENABLED'");

        return $query;
    }

    function load_data_persetujuan_penempatan($page, $jum_per_page) {

        $nik_x = $this->session->userdata('nik_session');
        $grup_id = $this->session->userdata('kd_roles');
        $query = $this->db->query("select 
                hr_penempatan.no_seleksi,
                hr_penempatan.nama,
                hr_penempatan.jabatan,
                hr_penempatan.status,
                hr_penempatan.status_penempatan,
                hr_penempatan.seleksi_pegawai_id,                 
                hr_ref_cabang.nama_cabang,
                hr_ref_jabatan.nama_jabatan,
                hr_ref_unit_kerja.nama_unit_kerja, 
                hr_penempatan.penempatan_id
                from hr_penempatan
                left join hr_ref_cabang
                on 
                hr_penempatan.kd_cabang=hr_ref_cabang.kd_cabang
                left join hr_ref_unit_kerja
                on 
                hr_penempatan.kd_unit_kerja=hr_ref_unit_kerja.kd_unit_kerja
                left join hr_ref_jabatan
                on 
                hr_penempatan.jabatan =hr_ref_jabatan.kd_jabatan
                where hr_penempatan.status ='$grup_id'
                ");

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function count_data_persetujuan_penempatan() {

        $nik_x = $this->session->userdata('nik_session');

        $query = $this->db->query("select 
            hac.penempatan_id,hc.no_seleksi,hp.nama,hu.nama_unit_kerja,
            hrc.nama_cabang,
            hac.step,
            hac.kd_apr_penempatan,
            hrj.nama_jabatan,hac.nik
            
            from hr_apr_penempatan as hac left join hr_penempatan as hc
            on hac.penempatan_id=hc.penempatan_id 
            left join hr_pegawai as hp 
            on hp.nik=hac.nik
            LEFT JOIN hr_ref_unit_kerja as hu
            on hc.kd_unit_kerja=hu.kd_unit_kerja
            LEFT JOIN hr_ref_cabang as hrc
            on hc.kd_cabang=hrc.kd_cabang 
            LEFT JOIN hr_ref_jabatan hrj 
            on hc.jabatan=hrj.kd_jabatan
            where hac.nik='$nik_x' and hac.status='ENABLED' 
            ORDER by hc.penempatan_id DESC 
            
            ");

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            //return $hasil;			
        }

        return $query->num_rows();
    }

    function load_data_penempatan() {

        $nik_x = $this->session->userdata('nik_session');
        $grup_id = $this->session->userdata('kd_roles');
        $unit_kerja = $this->session->userdata('kd_unit_kerja');

        $filter = '';
        if ($grup_id != 4):
            $filter.=" and hr_penempatan.kd_unit_kerja='$unit_kerja'";
        endif;


        $query = $this->db->query("select 
                hr_penempatan.no_seleksi,
                hr_penempatan.nama,
                hr_penempatan.jabatan,
                hr_penempatan.status,
                hr_penempatan.status_penempatan,
                hr_penempatan.seleksi_pegawai_id,                 
                hr_ref_cabang.nama_cabang,
                hr_ref_jabatan.nama_jabatan,
                hr_ref_unit_kerja.nama_unit_kerja, 
                hr_penempatan.penempatan_id,
				hr_seleksi_pegawai.gender,
				hr_seleksi_pegawai.permintaan_id,
				hr_seleksi_pegawai.status_seleksi
				
				
                from hr_penempatan
                left join hr_ref_cabang
                on 
                hr_penempatan.kd_cabang=hr_ref_cabang.kd_cabang
                left join hr_ref_unit_kerja
                on 
                hr_penempatan.kd_unit_kerja=hr_ref_unit_kerja.kd_unit_kerja
                left join hr_ref_jabatan
                on 
                hr_penempatan.jabatan =hr_ref_jabatan.kd_jabatan
				left join hr_seleksi_pegawai on hr_seleksi_pegawai.no_seleksi=hr_penempatan.no_seleksi
				where hr_seleksi_pegawai.status_seleksi='Lulus'
                limit $this->limit offset $this->offset 
                ");


        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function count_data_penempatan() {


        $nama = $this->input->post('nama');
        $filter = "";

        if ($nama != '') {
            $filter = $filter . " and hr_penempatan.nama like '%$nama%'";
        }

        $query = $this->db->query("select 
                count(1) as jumlah
                from hr_penempatan
                left join hr_ref_cabang
                on 
                hr_penempatan.kd_cabang=hr_ref_cabang.kd_cabang
                left join hr_ref_unit_kerja
                on 
                hr_penempatan.kd_unit_kerja=hr_ref_unit_kerja.kd_unit_kerja
                left join hr_ref_jabatan
                on 
                hr_penempatan.jabatan =hr_ref_jabatan.kd_jabatan
				left join hr_seleksi_pegawai on hr_seleksi_pegawai.no_seleksi=hr_seleksi_pegawai.no_seleksi
				where hr_seleksi_pegawai.status_seleksi='Lulus'
                ");

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil = $data->jumlah;
            }
            return $hasil;
        }
    }

    function updateJmlPermintaan() {
        $permintaan_id = $this->input->post('txtid_peminta');
        $penempatan_id = $this->input->post('txtid_penempatan');



        $query = $this->db->query("select sisa_formasi from hr_permintaan_pegawai 
                where permintaan_pegawai_id='$permintaan_id'");
        $baris = $query->row();
        $jml_formasi = $baris->sisa_formasi - 1;
        $data['sisa_formasi'] = $jml_formasi;

        $this->db->where('permintaan_pegawai_id', $permintaan_id);
        $this->db->update('hr_permintaan_pegawai', $data);

        $data2['status_penempatan'] = 1;
        $this->db->where('penempatan_id', $penempatan_id);
        $this->db->update('hr_penempatan', $data2);
    }

    function tambah_pegawai_baru_mdl_new() {

        $tgl_masuk_pegawai = '1900-01-01';
        $apr_by = $this->session->userdata('nik_session');
        $apr_date = date("Y-m-d");
        $ptkp = '';
        $k_natura = '';
        $jumlah_anak = '';
        $status_keluarga = '';
        /* hr_pegawai */
        $nama_pegawai = $this->input->post('txtnama_pegawai');
        $nik = $this->input->post('txtnik_hide');
        $gelar_depan = $this->input->post('txt_gelar_depan');
        $gelar_belakang_pegawai = $this->input->post('txt_gelar_belakang_pegawai');
        $tmp_lahir = $this->input->post('txt_tmp_lahir');
        $gol_darah = $this->input->post('select_gol_darah');
        $tgl_lahir = $this->input->post('txt_tgl_lahir');
        $gender = $this->input->post('select_jenis_kelamin_pegawai');
        $select_status_kawin_pegawai = $this->input->post('select_status_kawin_pegawai');
        $agama_pagawai = $this->input->post('agama_pagawai');
        $suku_marga_pegawai = $this->input->post('txt_suku_marga_pegawai');
        $alamat_pegawai = $this->input->post('txt_alamat_pegawai');
        $rtrw_pegawai = $this->input->post('txt_rtrw_pegawai');
        $desa_kelurahan_pegawai = $this->input->post('txt_desa_kelurahan_pegawai');
        $kecamatan = $this->input->post('txt_kecamatan');
        $kab_or_kota_pegawai = $this->input->post('txt_kab_or_kota_pegawai');
        $kode_pos = $this->input->post('txt_kode_pos');
        $prov_pegawai = $this->input->post('txt_prov_pegawai');
        $telf_pegawai = $this->input->post('txt_telf_pegawai');
        $hp_pegawai = $this->input->post('txt_hp_pegawai');



        $email = $this->input->post('txtemail');
        $j_pegawai = $this->input->post('status_kerja_pegawai');
        $status_pegawai = $this->input->post('status_aktif_pegawai');
        $kebangsaan = $this->input->post('txt_kebangsaan');
        $alamat = $this->input->post('txt_alamat_pegawai');
        $pasangan_nama = $this->input->post('txtnama_istri');
        $pasangan_tgl_lahir = $this->input->post('txt_tgl_lahir_istri');
        $pasangan_agama = $this->input->post('txt_agama_istri');
        $pasangan_pendidikan = $this->input->post('select_pendidikan_istri');
        $pasangan_pekerjaan = $this->input->post('select_pekerjaan_istri');
        $pasangan_status = $this->input->post('select_status_istri');
        $pasangan_tgl_nikah = $this->input->post('select_tgl_pernikahan_istri');
        $pasangan_tmp_lahir = $this->input->post('txt_tmpt_lahir_istri');

        $ayah_nama = $this->input->post('ayah_nama');
        $ayah_tmp_lahir = $this->input->post('ayah_tmplahir');

        $ayah_agama = $this->input->post('ayah_agama');
        $ayah_pendidikan = $this->input->post('ayah_pendidikan');
        $ayah_pekerjaan = $this->input->post('ayah_pekerjaan');
        $ayah_status = $this->input->post('ayah_status');
        $ayah_alamat = $this->input->post('ayah_alamat');
        $ayah_tgl_lahir = $this->input->post('ayah_tgllahir');

        $ibu_nama = $this->input->post('ibu_nama');
        $ibu_tmp_lahir = $this->input->post('ibu_tmplahir');
        $ibu_agama = $this->input->post('ibu_agama');
        $ibu_pendidikan = $this->input->post('ibu_pendidikan');
        $ibu_pekerjaan = $this->input->post('ibu_pekerjaan');
        $ibu_status = $this->input->post('ibu_status');
        $ibu_alamat = $this->input->post('ibu_alamat');
        $ibu_tgl_lahir = $this->input->post('ibu_tgllahir');

        $ayah_mertua_nama = $this->input->post('mertua_laki_nama');
        $ayah_mertua_tmp_lahir = $this->input->post('mertua_laki_tmp_lahir');
        $ayah_mertua_agama = $this->input->post('select_agama_mertua_laki');
        $ayah_mertua_pendidikan = $this->input->post('mertua_laki_pendidikan');
        $ayah_mertua_pekerjaan = $this->input->post('mertua_laki_pekerjaan');
        $ayah_mertua_status = $this->input->post('mertua_laki_status');
        $ayah_mertua_alamat = $this->input->post('mertua_laki_alamat');
        $ayah_mertua_tgl_lahir = $this->input->post('mertua_laki_tgl_lahir');

        $ibu_mertua_nama = $this->input->post('mertua_perempuan_nama');
        $ibu_mertua_tmp_lahir = $this->input->post('mertua_perempuan_tmp_lahir');
        $ibu_mertua_agama = $this->input->post('mertua_perempuan_agama');
        $ibu_mertua_pendidikan = $this->input->post('mertua_perempuan_pendidikan');
        $ibu_mertua_pekerjaan = $this->input->post('mertua_perempuan_pekerjaan');
        $ibu_mertua_status = $this->input->post('mertua_perempuan_status');
        $ibu_mertua_alamat = $this->input->post('ibu_mertua_alamat');
        $ibu_mertua_tgl_lahir = $this->input->post('mertua_perempuan_tgl_lahir');

        /* mutasi */

        $kd_jabatan = $this->input->post('select_jabatan');
        $kd_unit_kerja = $this->input->post('select_unit_kerja');
        $kd_lokasi = $this->input->post('select_lokasi_kerja');


        /* Peminta */
        $peminta = $this->input->post('peminta');
        /* Pangkat */
        $select_pangkat = $this->input->post('select_pangkat');
        /* Seleksi */
        $noid_seleksi = $this->input->post('no_seleksi');
        /* Date Properties */
        $tgl_capeg = $this->input->post('txt_tgl_capeg');
        $tgl_masuk_pegawai = $this->input->post('txt_tgl_masuk_pegawai');
        $no_sk = $this->input->post('txt_nomor_sk');
        $tgl_sk = $this->input->post('txt_tgl_sk');
        $no_rek = $this->input->post('no_rek_peg');
        //$pasangan_tgl_lahir=$this->input->post('txt_tgl_lahir_istri');
        //$pasangan_tgl_nikah=$this->input->post('select_tgl_pernikahan_istri');        
        //$ayah_tgl_lahir=$this->input->post('ayah_tgllahir');
        //$ibu_tgl_lahir=$this->input->post('ibu_tgllahir');
        //$ayah_mertua_tgl_lahir=$this->input->post('mertua_laki_tgl_lahir');
        //$ibu_mertua_tgl_lahir=$this->input->post('mertua_perempuan_tgl_lahir');
        //Data User //
        $roles_id = $this->input->post('grup_roles');
        $count_jumlah_anak = $this->db->query("select count(nik) as jumlah_anak from hr_mpeg_anak where nik='$nik'");
        foreach ($count_jumlah_anak->result_array() as $row) {
            $jumlah_anak = $row['jumlah_anak'];
        }
        if ($jumlah_anak > 3) {
            $jumlah_anak = 3;
        }



        if ($gender == 'P' and $select_pangkat == 0) {
            $k_natura = "b";
            $ptkp = "tk";
        }
        if ($gender == 'L' and $select_pangkat == 0) {
            $k_natura = "bl";
            $ptkp = "tk";
        }

        if ($select_status_kawin_pegawai == 'BK' and $jumlah_anak == 0 and $gender == 'P' and $select_pangkat > 0) {
            $k_natura = "b";
            $ptkp = "tk";
        }
        if ($select_status_kawin_pegawai == 'BK' and $jumlah_anak == 0 and $gender == 'L' and $select_pangkat > 0) {
            $k_natura = "k0";
            $ptkp = "tk";
        }

        if ($select_status_kawin_pegawai == 'K' and $jumlah_anak == 0 and $gender == 'P' and $select_pangkat > 0) {
            $k_natura = "b";
            $ptkp = "k";
        }
        if ($select_status_kawin_pegawai == 'K' and $jumlah_anak == 0 and $gender == 'L' and $select_pangkat > 0) {
            $k_natura = "k0";
            $ptkp = "k";
        }


        if ($select_status_kawin_pegawai == 'K' and $gender == 'L' and $jumlah_anak > 0 and $select_pangkat > 0) {
            $k_natura = "k" . $jumlah_anak;
            $ptkp = "k";
        }
        if ($select_status_kawin_pegawai == 'K' and $gender == 'P' and $jumlah_anak > 0 and $select_pangkat > 0) {
            $k_natura = "kts" . $jumlah_anak;
            $ptkp = "k";
        }
        if ($select_status_kawin_pegawai == 'BK' and $gender == 'L' and $jumlah_anak > 0 and $select_pangkat > 0) {
            $k_natura = "k" . $jumlah_anak;
            $ptkp = "k";
        }
        if ($select_status_kawin_pegawai == 'BK' and $gender == 'P' and $jumlah_anak > 0 and $select_pangkat > 0) {
            $k_natura = "kts" . $jumlah_anak;
            $ptkp = "k";
        }


        if ($gender == 'L' and $select_status_kawin_pegawai == 'K') {
            $status_keluarga = 'X/' . $jumlah_anak;
        }
        if ($gender == 'P' and $select_status_kawin_pegawai == 'K') {
            $status_keluarga = 'Y/' . $jumlah_anak;
        }
        if ($gender == 'P' and $select_status_kawin_pegawai == 'D') {
            $status_keluarga = 'X/' . $jumlah_anak;
        }
        if ($gender == 'P' and $select_status_kawin_pegawai == 'J') {
            $status_keluarga = 'Y/' . $jumlah_anak;
        }

        if ($gender == 'L' and $select_pangkat == '0' and $select_status_kawin_pegawai == 'BK') {
            $status_keluarga = 'BL';
        }
        if ($gender == 'P' and $select_pangkat == '0' and $select_status_kawin_pegawai == 'BK') {
            $status_keluarga = 'BP';
        }

        if ($gender == 'L' and $select_status_kawin_pegawai == 'BK') {
            $status_keluarga = 'BL';
        }
        if ($gender == 'P' and $select_status_kawin_pegawai == 'BK') {
            $status_keluarga = 'BP';
        }

        echo "PTKP=" . $ptkp . "<br>";
        echo "NATURA=" . $k_natura . "<br>";
        echo "STATUS KELUARGA=" . $status_keluarga . "<br>";


        switch ($gender) {
            case 'L':
                $gender = "Laki-laki";
                break;
            case 'P':
                $gender = "Perempuan";
                break;
        }

        switch ($select_status_kawin_pegawai) {
            case 'K':
                $select_status_kawin_pegawai = "Kawin";
                break;
            case 'BK':
                $select_status_kawin_pegawai = "Belum Kawin";
                break;
            case 'D':
                $select_status_kawin_pegawai = "Duda";
                break;
            case 'J':
                $select_status_kawin_pegawai = "Janda";
                break;
        }

        $tgl_lahir = date('Y-m-d', strtotime($tgl_lahir));
        $tgl_masuk_pegawai = date('Y-m-d', strtotime($tgl_masuk_pegawai));
        $tgl_capeg = date('Y-m-d', strtotime($tgl_capeg));
        $tgl_sk = date('Y-m-d', strtotime($tgl_sk));
        $pasangan_tgl_lahir = date('Y-m-d', strtotime($pasangan_tgl_lahir));
        $ibu_mertua_tgl_lahir = date('Y-m-d', strtotime($ibu_mertua_tgl_lahir));
        $ibu_tgl_lahir = date('Y-m-d', strtotime($ibu_tgl_lahir));
        $ayah_tgl_lahir = date('Y-m-d', strtotime($ayah_tgl_lahir));
        $ayah_mertua_tgl_lahir = date('Y-m-d', strtotime($ayah_mertua_tgl_lahir));
        $pasangan_tgl_nikah = date('Y-m-d', strtotime($pasangan_tgl_nikah));

        $data_pegawai = array(
            'nik' => $nik,
            'nama' => $nama_pegawai,
            'kd_level' => $select_pangkat,
            'status_aktif' => 'Aktif',
            'tgl_capeg' => $tgl_capeg,
            'tgl_masuk' => $tgl_masuk_pegawai,
            'kd_unit_kerja' => $kd_unit_kerja,
            'kd_jabatan' => $kd_jabatan,
            'tanggal_sk' => $tgl_sk,
            'no_sk' => $no_sk,
            'status_kerja' => $j_pegawai,
            'kd_cabang' => $kd_lokasi,
            'apr' => 'T',
            'apr_by' => $apr_by,
            'apr_tanggal' => $apr_date
        );

        $data_detail = array(
            'nik' => $nik,
            'nama' => $nama_pegawai,
            'tmp_lahir' => $tmp_lahir,
            'gender' => $gender,
            'g_depan' => $gelar_depan,
            'g_belakang' => $gelar_belakang_pegawai,
            'gender' => $gender,
            'tgl_lahir' => $tgl_lahir,
            'kebangsaan' => $kebangsaan,
            'foto' => '',
            'alamat' => $alamat,
            'rtrw' => $rtrw_pegawai,
            'kelurahan' => $desa_kelurahan_pegawai,
            'kecamatan' => $kecamatan,
            'kota' => $kab_or_kota_pegawai,
            'propinsi' => $prov_pegawai,
            'kd_pos' => $kode_pos,
            'telpon' => $telf_pegawai,
            'email' => $email,
            'mobile' => $hp_pegawai,
            'suku' => $suku_marga_pegawai,
            'agama' => $agama_pagawai,
            'status_kawin' => $select_status_kawin_pegawai,
            'pasangan_nama' => $pasangan_nama,
            'pasangan_pekerjaan' => $pasangan_pekerjaan,
            'pasangan_tmp_lahir' => $pasangan_tmp_lahir,
            'pasangan_agama' => $pasangan_agama,
            'pasangan_pendidikan' => $pasangan_pendidikan,
            'pasangan_status' => $pasangan_status,
            'pasangan_tgl_lahir' => $pasangan_tgl_lahir,
            'pasangan_tgl_nikah' => $pasangan_tgl_nikah,
            'ayah_nama' => $ayah_nama,
            'ayah_alamat' => $ayah_alamat,
            'ayah_pekerjaan' => $ayah_pekerjaan,
            'ayah_tmp_lahir' => $ayah_tmp_lahir,
            'ayah_agama' => $ayah_agama,
            'ayah_pendidikan' => $ayah_pendidikan,
            'ayah_status' => $ayah_status,
            'ibu_nama' => $ibu_nama,
            'ibu_alamat' => $ibu_alamat,
            'ibu_pekerjaan' => $ibu_pekerjaan,
            'ibu_tmp_lahir' => $ibu_tmp_lahir,
            'ibu_agama' => $ibu_agama,
            'ibu_pendidikan' => $ibu_pendidikan,
            'ibu_status' => $ibu_status,
            'mertua_laki_nama' => $ayah_mertua_nama,
            'mertua_laki_alamat' => $ayah_mertua_alamat,
            'mertua_laki_pekerjaan' => $ayah_mertua_pekerjaan,
            'mertua_laki_tmp_lahir' => $ayah_mertua_tmp_lahir,
            'mertua_laki_agama' => $ayah_mertua_agama,
            'mertua_laki_pendidikan' => $ayah_mertua_pendidikan,
            'mertua_laki_status' => $ayah_mertua_status,
            'mertua_laki_tgl_lahir' => $ayah_mertua_tgl_lahir,
            'mertua_perempuan_nama' => $ibu_mertua_nama,
            'mertua_perempuan_alamat' => $ibu_mertua_alamat,
            'mertua_perempuan_pekerjaan' => $ibu_mertua_pekerjaan,
            'mertua_perempuan_tmp_lahir' => $ibu_mertua_tmp_lahir,
            'mertua_perempuan_tgl_lahir' => $ibu_mertua_tgl_lahir,
            'mertua_perempuan_agama' => $ibu_mertua_agama,
            'mertua_perempuan_pendidikan' => $ibu_mertua_pendidikan,
            'mertua_perempuan_status' => $ibu_mertua_status,
            /* 'gol_darah'=>$gol_darah, */
            'pasangan_tgl_nikah' => $pasangan_tgl_nikah,
            'pasangan_tgl_lahir' => $pasangan_tgl_lahir,
            'ayah_tgl_lahir' => $ayah_tgl_lahir,
            'ibu_tgl_lahir' => $ibu_tgl_lahir,
            'mertua_laki_tgl_lahir' => $ayah_mertua_tgl_lahir,
            'mertua_perempuan_tgl_lahir' => $ibu_mertua_tgl_lahir,
            'nik_tmp' => '',
            'apr' => 'T',
            'rekening' => $no_rek
        );

        $potongan_gaji = $this->db->query("select * from hr_ref_potongan_gaji");
        foreach ($potongan_gaji->result_array() as $row) {
            $data_potongan_gaji = array
                (
                'nik' => $nik,
                'kd_potongan_gaji' => $row['kd_potongan_gaji'],
                'nominal' => $row['nominal']
            );

            $this->db->insert('hr_setup_potongan_gaji', $data_potongan_gaji);
        }


        $data_mutasi = array(
            'nik' => $nik,
            'kd_unit_kerja' => $kd_unit_kerja,
            'kd_jabatan' => $kd_jabatan,
            'kd_level' => $select_pangkat,
            'kd_cabang' => $kd_lokasi,
            'apr_by' => $apr_by,
            'apr_tanggal' => $apr_date,
            'tanggal_sk' => $tgl_sk,
            'no_sk' => $no_sk,
            'tanggal_mulai_berlaku' => $tgl_sk,
            'status' => 'T'
        );

        $data_pangkat = array(
            'nik' => $nik,
            'kd_unit_kerja' => $kd_unit_kerja,
            'kd_jabatan' => $kd_jabatan,
            'kd_level' => $select_pangkat,
            'kd_cabang' => $kd_lokasi,
            'apr_by' => $apr_by,
            'tanggal_sk' => $tgl_sk,
            'tanggal_mulai_berlaku' => $tgl_sk,
            'no_sk' => $no_sk,
            'apr_tanggal' => $apr_date,
            'status' => 'T'
        );


        $nilai = $select_pangkat * 10;

        $data_penilaian = array(
            'nik' => $nik,
            'keterangan' => 'Pegawai Baru',
            'aspek' => 'Pegawai Baru',
            'nilai' => $nilai
        );


        $data_setup_tunjangan = array(
            'nik' => $nik,
            'jumlah_anak' => $jumlah_anak,
            'persentase_gaji' => '100',
            'nilai_kontrak' => '0',
            'status_keluarga' => $status_keluarga,
            'status_ptkp' => $ptkp,
            'kelompok_natura' => $k_natura
        );

        $data_user = array
            (
            'nik' => $nik,
            'user_name' => $nik,
            'user_password' => md5($nik),
            'grup_id' => $roles_id
        );
        $data_tunjangan_khusus = array(
            'nik' => $nik,
            'tunjangan_jabatan' => '1',
        );

        $this->db->trans_start();
        $this->db->insert('hr_pegawai', $data_pegawai);
        $this->db->insert('hr_pegawai_detail', $data_detail);
        $this->db->insert('hr_jabatan', $data_mutasi);
        $this->db->insert('hr_setup_tunjangan_sejahtera', $data_setup_tunjangan);
        $this->db->insert('hr_pangkat', $data_pangkat);
        $this->db->insert('hr_user', $data_user);
        $this->db->insert('hr_tunjangan_khusus', $data_tunjangan_khusus);
        $this->db->query("update hr_seleksi_pegawai set status_seleksi='Diperkerjakan' where no_seleksi='$noid_seleksi'");
        $this->db->trans_complete();

        $q0 = $this->db->query("select user_id from hr_user where nik='$nik'");
        foreach ($q0->result_array() as $row) {
            $user_id = $row['user_id'];
        }

        $q_hr_roles = $this->db->query("select * from hr_roles where grup_id='$roles_id'");
        foreach ($q_hr_roles->result_array() as $row) {
            $id_menu = $row['menu_id'];
            $id_grup = $row['grup_id'];

            $is_view = $row['is_view'];
            $is_add = $row['is_add'];
            $is_edit = $row['is_edit'];
            $is_delete = $row['is_delete'];
            $is_import = $row['is_import'];
            $is_print = $row['is_print'];
            $is_approve = $row['is_approve'];
            if ($is_view == 't') {
                $is_view = 'y';
            } else {
                $is_view = 'f';
            }
            if ($is_add == 't') {
                $is_add = 'y';
            } else {
                $is_add = 'f';
            }
            if ($is_edit == 't') {
                $is_edit = 'y';
            } else {
                $is_edit = 'f';
            }
            if ($is_delete == 't') {
                $is_delete = 'y';
            } else {
                $is_delete = 'f';
            }
            if ($is_import == 't') {
                $is_import = 'y';
            } else {
                $is_import = 'f';
            }
            if ($is_print == 'T') {
                $is_print = 'y';
            } else {
                $is_print = 'f';
            }
            if ($is_approve == 'T') {
                $is_approve = 'y';
            } else {
                $is_approve = 'f';
            }


            $this->db->query(
                    "insert into hr_user_akses (kd_menu,kd_grup,userid,is_view,is_add,is_edit,is_del,is_import,is_print,is_apr)  values ('$id_menu','$roles_id','$user_id','$is_view','$is_add','$is_edit','$is_delete','$is_import','$is_print','$is_approve')");
        }

        /* ---- Insert kompetensi ---- */

        $query = $this->db->query("select id_kompetensi from hr_kompetensi where id_kompetensi != 0 ")->result();
        foreach ($query as $data) {
            $id_kompetensi = $this->input->post('ck' . $data->id_kompetensi);

            if ($id_kompetensi == 'Y') {
                $id_kompetensi = $data->id_kompetensi;

                $data_komp_pegawai = array(
                    'nik' => $nik,
                    'jenis_kompetensi' => '2',
                    'apr' => 'T',
                    'id_kompetensi' => $id_kompetensi
                );
                $this->db->insert('hr_kompetensi_pegawai', $data_komp_pegawai);
            }
        }
        /* ----------------------- */
    }

    function load_ref_jenjang() {
        $q = $this->db->query("select jenjang  from hr_ref_jenjang");
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_ref_level() {
        $q = $this->db->query("select kd_level from hr_ref_level 
            where length(kd_level) < 3 AND kd_level != 'ho' 
            order by   
			urut   
			ASC");
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_ref_level_2() {
        $q = $this->db->query("select kd_level from hr_ref_level 
            where length(kd_level) > 2 or  kd_level = 'ho' 
            order by   
			urut   
			ASC");
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function load_data_anak_edit($anak_id=0) {

        $this->db->select('*');
        $this->db->where('mpeg_anak_id', $anak_id);
        $query = $this->db->get('hr_mpeg_anak');
        return $query;
    }

    function load_data_pendidikan_edit($sekolah_id=0) {

        $this->db->select('*');
        $this->db->where('mpeg_sekolah_id', $sekolah_id);
        $query = $this->db->get('hr_mpeg_sekolah');
        return $query;
    }

    function load_data_kursus_edit($kursus_id=0) {

        $this->db->select('*');
        $this->db->where('mpeg_khusus_id', $kursus_id);
        $query = $this->db->get('hr_mpeg_kursus');
        return $query;
    }

    function load_data_karir_edit($karir_id=0) {

        $this->db->select('*');
        $this->db->where('mpeg_karir_id', $karir_id);
        $query = $this->db->get('hr_mpeg_karir');
        return $query;
    }

    function load_edit_kompetensi($kompetensi_id=0) {
        $query = $this->db->query("select hr_kompetensi_pegawai.id,hr_kompetensi_pegawai.nik,hr_kompetensi_pegawai.jenis_kompetensi,
            hr_kompetensi_pegawai.keterangan,hr_kompetensi_pegawai.id_kompetensi,hr_kompetensi.nama_kompetensi,hr_kompetensi_pegawai.kompetensi from hr_kompetensi_pegawai 
            left join hr_kompetensi 
            on hr_kompetensi_pegawai.jenis_kompetensi=hr_kompetensi.id_kompetensi
            where hr_kompetensi_pegawai.id='$kompetensi_id'");

        return $query;
    }

    /* -------- ADDED ------ */

    function getComboKompetensi($no) {

        $q = $this->db->query("select *  from hr_kompetensi_pelamar 
            left join hr_kompetensi 
            on hr_kompetensi_pelamar.id_kompetensi=hr_kompetensi.id_kompetensi
            where id_pelamar ='$no' ");
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    /* ------------------- */

    function load_get_data_penempatan() {
        $nik = $this->input->post('nik');
        $filter = "";
        if ($nik != '') {
            $filter = $filter . " and hr_penempatan.no_seleksi like '%$nik%'";
        }

        $nik2 = $this->input->post('select_nama');
        if ($nik2 != '') {
            $filter = $filter . " and hr_penempatan.nama like '%$nik2%'";
        }
        $cabang = $this->input->post('select_cabang');
        if ($cabang != '') {
            $filter = $filter . " and hr_penempatan.kd_cabang = '$cabang'";
        }
        $unit_kerja = $this->input->post('select_unit_kerja');
        if ($unit_kerja != '') {
            $filter = $filter . " and hr_penempatan.kd_unit_kerja = '$unit_kerja'";
        }

        $q = $this->db->query("select hr_penempatan.nama,
                hr_penempatan.no_seleksi,
                hr_penempatan.seleksi_pegawai_id,
                hr_penempatan.no_sk,
                hr_penempatan.tgl_sk,
                hr_penempatan.status,
                hr_ref_jabatan.nama_jabatan,
                hr_ref_unit_kerja.nama_unit_kerja,
                hr_ref_cabang.nama_cabang
                from hr_penempatan
                left join hr_ref_cabang
                on hr_penempatan.kd_cabang=hr_ref_cabang.kd_cabang
                left join hr_ref_unit_kerja
                on hr_penempatan.kd_unit_kerja=hr_ref_unit_kerja.kd_unit_kerja
                left join hr_ref_jabatan
                on hr_penempatan.jabatan=hr_ref_jabatan.kd_jabatan
                where     hr_penempatan.nama !=''  $filter
                LIMIT $this->limit OFFSET $this->offset
                ");

        if ($q->num_rows() > 0) {
            foreach ($q->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function count_penempatan() {
        $filter = "";
        $nik = $this->input->post('nik');
        if ($nik != '') {
            $filter = $filter . " and hr_penempatan.no_seleksi like '%$nik%'";
        }

        $nik2 = $this->input->post('select_nama');
        if ($nik2 != '') {
            $filter = $filter . " and hr_penempatan.nama like '%$nik2%'";
        }
        $cabang = $this->input->post('select_cabang');
        if ($cabang != '') {
            $filter = $filter . " and hr_penempatan.kd_cabang = '$cabang'";
        }
        $unit_kerja = $this->input->post('select_unit_kerja');
        if ($unit_kerja != '') {
            $filter = $filter . " and hr_penempatan.kd_unit_kerja = '$unit_kerja'";
        }

        $q = $this->db->query("select count(1) as jumlah from hr_penempatan where     hr_penempatan.nama !=''  $filter ");
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $data) {
                $hasil = $data->jumlah;
            }
            return $hasil;
        }
    }

    function load_sekolah_pelamar($noid) {
        $q = $this->db->query("select * from hr_seleksi_pegawai where seleksi_pegawai_id='$noid'");
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function getReport() {
        $hasil = array();
        $query = $this->db->query(" SELECT hr_pegawai.nik, hr_pegawai.nama, q1.kd_cabang_induk, hr_ref_cabang.nama_cabang, max(hr_ref_jenjang.jenjang_id) AS sekolah, hr_pegawai_detail.gender
                                    FROM hr_pegawai
                                    LEFT JOIN hr_mpeg_sekolah ON hr_pegawai.nik = hr_mpeg_sekolah.nik
                                    LEFT JOIN hr_ref_jenjang ON hr_mpeg_sekolah.jenjang = hr_ref_jenjang.jenjang
                                    LEFT JOIN (select hr_pegawai.nik, hr_ref_cabang.kd_cabang_induk, hr_ref_cabang.nama_cabang FROM hr_pegawai LEFT JOIN hr_ref_cabang ON hr_ref_cabang.kd_cabang = hr_pegawai.kd_cabang) as q1
                                    ON q1.nik = hr_pegawai.nik
                                    LEFT JOIN hr_ref_cabang ON q1.kd_cabang_induk = hr_ref_cabang.kd_cabang
                                    LEFT JOIN hr_pegawai_detail ON hr_pegawai.nik = hr_pegawai_detail.nik
                                    WHERE hr_pegawai.status_aktif = 'Aktif' AND hr_pegawai.kd_level != 'ho' AND length(kd_level) < 3
                                    GROUP BY hr_pegawai.nik, hr_pegawai.nama, hr_ref_cabang.nama_cabang, q1.kd_cabang_induk, hr_pegawai_detail.gender
                                    ORDER BY q1.kd_cabang_induk, sekolah, hr_pegawai.nik");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data)
                $hasil[] = $data;
        }
        return $hasil;
    }
	function countUltah(){
		$q = $this->db->query("select hr_pegawai_detail.tgl_lahir from hr_pegawai_detail 
		where date_part('day', tgl_lahir) = date_part('day', CURRENT_DATE) And date_part('MONTH', tgl_lahir) = date_part('MONTH', CURRENT_DATE)");
		 if ($q->num_rows() > 0) {
           return $q->num_rows();
        } 
	}
	function load_ulang_tahun(){
		 
		$q = $this->db->query("select hr_pegawai.id,hr_pegawai.kd_level,hr_pegawai_detail.gender, hr_pegawai.nik,hr_pegawai.nama,hr_pegawai_detail.tgl_lahir,hr_ref_cabang.nama_cabang,hr_ref_unit_kerja.nama_unit_kerja,hr_ref_jabatan.nama_jabatan from hr_pegawai_detail 
		left join hr_pegawai on hr_pegawai.nik=hr_pegawai_detail.nik
		left join hr_ref_cabang on hr_ref_cabang.kd_cabang=hr_pegawai.kd_cabang
		left join hr_ref_unit_kerja on hr_ref_unit_kerja.kd_unit_kerja=hr_pegawai.kd_unit_kerja
		left join hr_ref_jabatan on hr_ref_jabatan.kd_jabatan=hr_pegawai.kd_jabatan
 		where date_part('day', tgl_lahir) = date_part('day', CURRENT_DATE) And date_part('MONTH', tgl_lahir) = date_part('MONTH', CURRENT_DATE)
		LIMIT $this->limit OFFSET $this->offset
		");
		if ($q->num_rows() > 0) {
            foreach ($q->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
		
	}

}

?>