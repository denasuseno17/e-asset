<?php 

class executive_view_mdl extends CI_Model {

    function executive_view_mdl() {
        parent::__construct();
    }

    function load_data_semua_pegawai() {
        
    }

    function load_rekap_level() {
        $hasil = array();
        $no = 0;
        $hasil2 = array();
        $tgl = $this->input->post('tanggal');
        if ($tgl == '')
            $tgl = date('d-m-Y');

        $tahun = substr($tgl, 6, 4);

        $tgl = date('Y-m-d', strtotime($tgl));

        $cabang = $this->input->post('select_cabang');
        if ($cabang != "")
            $cabang = " AND hr_jabatan.kd_cabang = '$cabang' ";
        else
            $cabang = "";
        $query = $this->db->query("SELECT nik from hr_pegawai WHERE hr_pegawai.apr = 'T' and hr_pegawai.status_aktif = 'Aktif' ORDER BY hr_pegawai.nik");
        foreach ($query->result() as $data) {
            $nik = $data->nik;
            $q1 = $this->db->query("SELECT distinct(hr_pegawai.nama), hr_pegawai.nik , hr_pegawai_detail.g_depan, hr_pegawai_detail.g_belakang , 
																			 hr_mpeg_sekolah.jenjang, hr_pegawai_detail.tmp_lahir, hr_pegawai_detail.tgl_lahir, hr_pangkat.kd_level, 
																			 hr_ref_jabatan.nama_jabatan, hr_ref_cabang.nama_cabang, hr_ref_unit_kerja.nama_unit_kerja, 
																			 hr_pegawai.tgl_masuk, hr_pegawai.tgl_capeg, hr_pegawai_detail.gender, hr_pegawai.status_kerja
																			 FROM hr_pegawai
																			 LEFT JOIN hr_pegawai_detail on hr_pegawai.nik = hr_pegawai_detail.nik
																			 LEFT JOIN hr_pangkat on hr_pegawai.nik = hr_pangkat.nik
																			 LEFT JOIN hr_jabatan on hr_pegawai.nik = hr_jabatan.nik
																			 LEFT JOIN hr_mpeg_sekolah on hr_pegawai.nik = hr_mpeg_sekolah.nik
																			 LEFT JOIN hr_ref_jabatan on hr_jabatan.kd_jabatan = hr_ref_jabatan.kd_jabatan
																			 LEFT JOIN hr_ref_cabang on hr_jabatan.kd_cabang = hr_ref_cabang.kd_cabang
																			 LEFT JOIN hr_ref_unit_kerja on hr_jabatan.kd_unit_kerja = hr_ref_unit_kerja.kd_unit_kerja
																			 WHERE hr_pangkat.tanggal_sk = (
																			 SELECT max(q1.tanggal_sk)
																			 FROM ( SELECT tanggal_sk FROM hr_pangkat WHERE tanggal_sk <= '$tgl' AND nik = '$nik') AS q1)
																			 AND hr_jabatan.tanggal_sk = (
																			 SELECT max(q2.tanggal_sk)
																			 FROM ( SELECT tanggal_sk FROM hr_jabatan WHERE tanggal_sk <= '$tgl' AND nik = '$nik') AS q2)
																			 AND hr_mpeg_sekolah.tahun_keluar = (
																			 SELECT max(q3.tahun_keluar)
																			 FROM ( SELECT tahun_keluar FROM hr_mpeg_sekolah WHERE tahun_keluar <= '$tahun' AND nik = '$nik') AS q3)
																			 AND hr_pegawai.nik = '$nik'" . $cabang . " and hr_pegawai.status_aktif = 'Aktif'
																			 ");
            foreach ($q1->result() as $data2) {
                $hasil2[] = $data2;
                $no++;
            }
        }

        return $hasil2;
    }

    function jumlah_pegawai() {
        $hasil = array();
        $no = 0;
        $hasil2 = array();
        $tgl = $this->input->post('tanggal');
        if ($tgl == '')
            $tgl = date('d-m-Y');

        $tahun = substr($tgl, 6, 4);

        $tgl = date('Y-m-d', strtotime($tgl));

        $cabang = $this->input->post('select_cabang');
        if ($cabang != "")
            $cabang = " AND hr_jabatan.kd_cabang = '$cabang' ";
        else
            $cabang = "";
        $query = $this->db->query("SELECT nik from hr_pegawai WHERE hr_pegawai.apr = 'T' and hr_pegawai.status_aktif = 'Aktif' ORDER BY hr_pegawai.nik");
        foreach ($query->result() as $data) {
            $nik = $data->nik;
            $q1 = $this->db->query("SELECT count(1) as jumlah
																			 FROM hr_pegawai
																			 LEFT JOIN hr_pegawai_detail on hr_pegawai.nik = hr_pegawai_detail.nik
																			 LEFT JOIN hr_pangkat on hr_pegawai.nik = hr_pangkat.nik
																			 LEFT JOIN hr_jabatan on hr_pegawai.nik = hr_jabatan.nik
																			 LEFT JOIN hr_mpeg_sekolah on hr_pegawai.nik = hr_mpeg_sekolah.nik
																			 LEFT JOIN hr_ref_jabatan on hr_jabatan.kd_jabatan = hr_ref_jabatan.kd_jabatan
																			 LEFT JOIN hr_ref_cabang on hr_jabatan.kd_cabang = hr_ref_cabang.kd_cabang
																			 LEFT JOIN hr_ref_unit_kerja on hr_jabatan.kd_unit_kerja = hr_ref_unit_kerja.kd_unit_kerja
																			 WHERE hr_pangkat.tanggal_sk = (
																			 SELECT max(q1.tanggal_sk)
																			 FROM ( SELECT tanggal_sk FROM hr_pangkat WHERE tanggal_sk <= '$tgl' AND nik = '$nik') AS q1)
																			 AND hr_jabatan.tanggal_sk = (
																			 SELECT max(q2.tanggal_sk)
																			 FROM ( SELECT tanggal_sk FROM hr_jabatan WHERE tanggal_sk <= '$tgl' AND nik = '$nik') AS q2)
																			 AND hr_mpeg_sekolah.tahun_keluar = (
																			 SELECT max(q3.tahun_keluar)
																			 FROM ( SELECT tahun_keluar FROM hr_mpeg_sekolah WHERE tahun_keluar <= '$tahun' AND nik = '$nik') AS q3)
																			 AND hr_pegawai.nik = '$nik'" . $cabang . " and hr_pegawai.status_aktif = 'Aktif'
																			 ");
            foreach ($q1->result_array() as $row) {
                $hasil2 = $row['jumlah'];
                //$no++;
            }
        }

        //return $no;						
    }

    function pencarian_level() {
        $periode_awal = $this->input->post('periode1');
        $periode_akhir = $this->input->post('periode2');
        $q = $this->db->query("SELECT tanggal_sk, COUNT( pangkat ) AS jumlah, pangkat FROM hr_pangkat WHERE tanggal_sk >=  '$periode_awal' and tanggal_sk <=  '$periode_akhir' group by pangkat");
        $hasil = array();
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $data) {
                $hasil[] = $data;
            }
        }
        return $hasil;
    }

    function load_laporan_gaji() {
        if (ISSET($_SESSION['cabang_user']) == true) {
            $cabang_user = $_SESSION['cabang_user'];
            if ($cabang_user == '232323')
                $filterquery = "";
            else
                $filterquery = "'$cabang_user'";
        }
        else {
            session_start();
            $cabang_user = $_SESSION['cabang_user'];
            if ($cabang_user == '232323')
                $filterquery = "";
            else
                $filterquery = "'$cabang_user'";
        }

        $q = $this->db->query("SELECT q1.gaji_id, q1.nik, q1.nama, q1.pangkat, q1.cabang, q1.nama_cabang, q1.masa_kerja, ROUND(q1.nilai, 2) as 'gaji', 
				ROUND(q2.nilai, 2) AS 'tunjangan', ROUND(q3.nilai, 2) AS 'potongan', ROUND(q4.nilai, 2) AS 'pengurangan', 
				ROUND(q1.nilai + q2.nilai, 2) AS 'jml_gaji', ROUND(q1.nilai + q2.nilai - q3.nilai - q4.nilai, 2) AS 'jml_total'
				FROM (
				SELECT  hr_gaji_pegawai_detail.gaji_id, hr_gaji_pegawai.nik, SUM(hr_gaji_pegawai_detail.subtotal) AS 'nilai', 
				hr_pegawai.nama, hr_gaji_pegawai.pangkat, hr_gaji_pegawai.cabang, hr_ref_cabang.nama_cabang, hr_gaji_pegawai.masa_kerja,
				hr_gaji_pegawai.periode
				FROM hr_gaji_pegawai
				LEFT JOIN hr_gaji_pegawai_detail on hr_gaji_pegawai.noid = hr_gaji_pegawai_detail.gaji_id
				LEFT JOIN hr_pegawai on hr_gaji_pegawai.nik = hr_pegawai.nik
				LEFT JOIN hr_ref_cabang on hr_gaji_pegawai.cabang = hr_ref_cabang.kd_cabang
				WHERE hr_gaji_pegawai_detail.kelompok = 1
				GROUP BY hr_gaji_pegawai_detail.gaji_id
				) AS `q1`
				INNER JOIN (
				SELECT  hr_gaji_pegawai_detail.gaji_id, SUM(hr_gaji_pegawai_detail.subtotal) AS 'nilai'
				FROM    hr_gaji_pegawai_detail 
				WHERE   hr_gaji_pegawai_detail.kelompok = 2
				GROUP BY hr_gaji_pegawai_detail.gaji_id
				) AS `q2`
				ON q1.gaji_id = q2.gaji_id
				INNER JOIN (
				SELECT  hr_gaji_pegawai_detail.gaji_id, SUM(hr_gaji_pegawai_detail.subtotal) AS 'nilai'
				FROM    hr_gaji_pegawai_detail 
				WHERE   hr_gaji_pegawai_detail.kelompok = 3
				GROUP BY hr_gaji_pegawai_detail.gaji_id
				) AS `q3`
				ON q1.gaji_id = q3.gaji_id
				INNER JOIN (
				SELECT  hr_gaji_pegawai_detail.gaji_id, SUM(hr_gaji_pegawai_detail.subtotal) AS 'nilai'
				FROM    hr_gaji_pegawai_detail 
				WHERE   hr_gaji_pegawai_detail.kelompok = 4
				GROUP BY hr_gaji_pegawai_detail.gaji_id
				) AS `q4`
				ON q1.gaji_id = q4.gaji_id where cabang=$filterquery
				LIMIT 0, 20  
				");

        if ($q->num_rows() > 0) {
            foreach ($q->result() as $data) {
                $hasil[] = $data;
            }
        }
        return $hasil;
    }

    function load_combo_cabang() {
        $hasil = array();
        $query = $this->db->query('SELECT nama_cabang, kd_cabang from hr_ref_cabang');
        foreach ($query->result() as $data) {
            $hasil[] = $data;
        }
        return $hasil;
    }

}

?>