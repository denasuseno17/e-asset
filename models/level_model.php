<?php

class level_model extends CI_Model {

    function level_model() {
        parent::__construct();
        $this->load->model('model_tools/utility');
    }

    public $limit;
    public $offset = 0;

    function combo_nik() {
        $q = $this->db->query("select hr_pegawai.nik, hr_pegawai.nama 
                               from hr_pegawai 
                               where hr_pegawai.status_aktif = 'Aktif' 
                               and length(hr_pegawai.kd_level) < 3 
                               and hr_pegawai.kd_level != 'ho'
                               and hr_pegawai.nik NOT IN (SELECT nik FROM hr_pangkat WHERE apr = 'F')
                               order by nik ");
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function combo_level() {
        $q = $this->db->query("select hr_ref_level.kd_level, hr_ref_level.urut
                               from hr_ref_level
                               where length(hr_ref_level.kd_level) < 3 
                               and hr_ref_level.kd_level != 'ho'
                               order by hr_ref_level.urut ");

        if ($q->num_rows() > 0) {
            foreach ($q->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function getDetail($noid) {
        $query = $this->db->query("SELECT hr_pangkat.kd_level, hr_pangkat.pangkat_id, hr_pangkat.nik, hr_pangkat.no_sk, 
                                to_char(hr_pangkat.tanggal_sk, 'dd-mm-yyyy') as tanggal_sk, hr_ref_jabatan.nama_jabatan, 
                                to_char(hr_pangkat.add_tanggal, 'dd-mm-yyyy') as add_tanggal, hr_pangkat.add_by, 
                                to_char(hr_pangkat.apr_tanggal, 'dd-mm-yyyy') as apr_tanggal, hr_pangkat.apr_by, 
                                to_char(hr_pangkat.tanggal_mulai_berlaku, 'dd-mm-yyyy') as tanggal_mulai_berlaku, 
                                hr_ref_unit_kerja.nama_unit_kerja, hr_pangkat.status, hr_pangkat.keterangan,
                                hr_ref_cabang.nama_cabang, hr_ref_jabatan.kd_jabatan, hr_pegawai.nama, hr_pangkat.level_lama, hr_pangkat.step, hr_pangkat.id_workflow
                                FROM hr_pangkat
                                LEFT JOIN hr_pegawai ON hr_pangkat.nik = hr_pegawai.nik
                                LEFT JOIN hr_ref_jabatan ON hr_pangkat.kd_jabatan = hr_ref_jabatan.kd_jabatan
                                LEFT JOIN hr_ref_unit_kerja ON hr_pangkat.kd_unit_kerja = hr_ref_unit_kerja.kd_unit_kerja
                                LEFT JOIN hr_ref_cabang ON hr_pangkat.kd_cabang = hr_ref_cabang.kd_cabang 
                                WHERE pangkat_id='$noid'");
        $hasil = array();
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
        }
        return $hasil;
    }

    function get_data_pegawai($nik, $id = 0) {
        if ($id != 0) {
            $q = $this->db->query("select nik from hr_pangkat where pangkat_id= $id");
            foreach ($q->result() as $row)
                $nik = $row->nik;
        }
        $hasil = array();
        $this->db->select('hr_pegawai.nik, hr_pegawai.nama, hr_pegawai.kd_level, hr_ref_jabatan.nama_jabatan,
			hr_ref_unit_kerja.nama_unit_kerja, hr_ref_cabang.nama_cabang, hr_pegawai.kd_cabang, hr_pegawai.kd_unit_kerja,
			hr_pegawai.kd_jabatan');
        $this->db->from('hr_pegawai');
        $this->db->join('hr_ref_jabatan', 'hr_pegawai.kd_jabatan = hr_ref_jabatan.kd_jabatan', 'LEFT');
        $this->db->join('hr_ref_unit_kerja', 'hr_pegawai.kd_unit_kerja = hr_ref_unit_kerja.kd_unit_kerja', 'LEFT');
        $this->db->join('hr_ref_cabang', 'hr_pegawai.kd_cabang = hr_ref_cabang.kd_cabang', 'LEFT');
        $this->db->where("hr_pegawai.nik", $nik);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
        }
        return $hasil;
    }

    function load_data_kenaikan_pangkat($apr, $nip = "", $nama2 = "", $cabang2 = "", $unit_kerja2 = "", $level2 = "") {
        $unit_kerja = "";
        $grup_id = "";
        $approve = "";
        $apr_w = "";
        $nik_s = $this->session->userdata('nik_session');
        $kd_jabatan_s = $this->session->userdata('kd_jabatan');
        $kd_unit_kerja_s = $this->session->userdata('unit_kerja_ses');
        $kd_cabang = $this->session->userdata('cabang_user');
        $grup_id = $this->session->userdata('kd_roles');
        $q_gtu = $this->db->query("select kd_unit_kerja from hr_pegawai where nik='$nik_s'");
        foreach ($q_gtu->result_array() as $row) {
            $kd_unit_kerja_ss = $row['kd_unit_kerja'];
        }
        $apr_w = $grup_id;
        $nik = "";
        if ($nip != '')
            $nik = " AND hr_pegawai.nik ilike '%" . $nip . "%'";
        $nama = "";
        if ($nama2 != '')
            $nama = " AND hr_pegawai.nama ilike '%" . $nama2 . "%'";
        $cabang = "";
        if ($cabang2 != '')
            $cabang = " AND hr_pangkat.kd_cabang = '$cabang2'";
        $filter = "";
        if ($unit_kerja2 != '')
            $unit_kerja = " AND hr_pangkat.kd_unit_kerja = '$unit_kerja2'";
        $level = "";
        if ($level2 != '')
            $level = " AND hr_pangkat.kd_level = '$level2' OR hr_pangkat.level_lama = '$level2'";
        if ($grup_id == '1')
            $filter = " AND hr_pangkat.nik = '$nik_s'";
        if ($grup_id == '2')
            $filter = " AND hr_pangkat.kd_unit_kerja = '$kd_unit_kerja_ss'";
        if ($grup_id == '3')
            $filter = " AND hr_pangkat.kd_cabang = '$kd_cabang'";
        if (($apr == 'F')) {
            $approve = " AND hr_pangkat.apr_w='$grup_id' ";
        }
        $hasil = array();
        $query = $this->db->query("SELECT hr_pangkat.kd_level,hr_pangkat.apr_w, hr_pangkat.pangkat_id, hr_pangkat.nik, hr_pangkat.status, 
				   hr_ref_unit_kerja.nama_unit_kerja, hr_ref_cabang.nama_cabang, hr_pegawai.nama, hr_pangkat.level_lama,
				   hr_pangkat.tanggal_mulai_berlaku, hr_pangkat.add_by      												 
                                   FROM hr_pangkat
                                   LEFT JOIN  hr_pegawai ON hr_pangkat.nik = hr_pegawai.nik
                                   LEFT JOIN hr_ref_unit_kerja 
                                   ON hr_pegawai.kd_unit_kerja = hr_ref_unit_kerja.kd_unit_kerja
                                   LEFT JOIN hr_ref_cabang ON hr_pangkat.kd_cabang = hr_ref_cabang.kd_cabang
                                   WHERE hr_pegawai.status_aktif = 'Aktif' AND length(hr_pegawai.kd_level) < 3 $nik $nama $cabang $filter $approve $unit_kerja $level
                                   ORDER BY hr_pangkat.tanggal_mulai_berlaku DESC 
                                   LIMIT $this->limit OFFSET $this->offset ");

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
        }
        return $hasil;
    }

    function return_query($apr, $nip = "", $nama2 = "", $cabang2 = "", $unit_kerja2 = "") {
        $unit_kerja = "";
        $grup_id = "";
        $approve = "";
        $apr_w = "";
        $nik_s = $this->session->userdata('nik_session');
        $kd_jabatan_s = $this->session->userdata('kd_jabatan');
        $kd_unit_kerja_s = $this->session->userdata('unit_kerja_ses');
        $kd_cabang = $this->session->userdata('cabang_user');
        $grup_id = $this->session->userdata('kd_roles');
        $q_gtu = $this->db->query("select kd_unit_kerja from hr_pegawai where nik='$nik_s'");
        foreach ($q_gtu->result_array() as $row) {
            $kd_unit_kerja_ss = $row['kd_unit_kerja'];
        }
        $apr_w = $grup_id;
        $nik = "";
        if ($nip != '')
            $nik = " AND hr_pegawai.nik ilike '%" . $nip . "%'";
        $nama = "";
        if ($nama2 != '')
            $nama = " AND hr_pegawai.nama ilike '%" . $nama2 . "%'";
        $cabang = "";
        if ($cabang2 != '')
            $cabang = " AND hr_pangkat.kd_cabang = '$cabang2'";
        $filter = "";
        if ($unit_kerja2 != '')
            $unit_kerja = " AND hr_pangkat.kd_unit_kerja = '$unit_kerja2'";
        if ($grup_id == '1')
            $filter = " AND hr_pangkat.nik = '$nik_s'";
        if ($grup_id == '2')
            $filter = " AND hr_pangkat.kd_unit_kerja = '$kd_unit_kerja_ss'";
        if ($grup_id == '3')
            $filter = " AND hr_pangkat.kd_cabang = '$kd_cabang'";
        if (($apr == 'F') and ($grup_id < 6)) {
            $approve = " AND hr_pangkat.status = 'F' and hr_pangkat.apr_w='$grup_id' ";
        }
        if (($apr == 'F') and ($grup_id == 6)) {
            $approve = " AND hr_pangkat.status = 'F' and hr_pangkat.apr_w='$grup_id' ";
        }
        if (($apr == 'F') and ($grup_id > 6)) {
            $approve = " AND hr_pangkat.status = 'T' and hr_pangkat.apr_w='$grup_id' ";
        }
        $hasil = array();
        $query = ("SELECT hr_pangkat.kd_level,hr_pangkat.apr_w, hr_pangkat.pangkat_id, hr_pangkat.nik, hr_pangkat.status, hr_ref_unit_kerja.nama_unit_kerja, hr_ref_cabang.nama_cabang, hr_pegawai.nama, hr_pangkat.level_lama, hr_pangkat.tanggal_mulai_berlaku FROM hr_pangkat LEFT JOIN hr_pegawai ON hr_pangkat.nik = hr_pegawai.nik LEFT JOIN hr_ref_unit_kerja ON hr_pegawai.kd_unit_kerja = hr_ref_unit_kerja.kd_unit_kerja LEFT JOIN hr_ref_cabang ON hr_pangkat.kd_cabang = hr_ref_cabang.kd_cabang WHERE hr_pegawai.status_aktif = 'Aktif' AND length(hr_pegawai.kd_level) < 3 AND hr_pegawai.nama ilike '%Achmad Ass%' ORDER BY hr_pangkat.tanggal_mulai_berlaku DESC  ");
        return $query;
    }

    function count_data_kenaikan_pangkat($apr, $nip = "", $nama2 = "", $cabang2 = "", $unit_kerja2 = "") {
        $unit_kerja = "";
        $grup_id = "";
        $approve = "";
        $apr_w = "";
        $nik_s = $this->session->userdata('nik_session');
        $kd_jabatan_s = $this->session->userdata('kd_jabatan');
        $kd_unit_kerja_s = $this->session->userdata('unit_kerja_ses');
        $kd_cabang = $this->session->userdata('cabang_user');
        $grup_id = $this->session->userdata('kd_roles');
        $q_gtu = $this->db->query("select kd_unit_kerja from hr_pegawai where nik='$nik_s'");
        foreach ($q_gtu->result_array() as $row) {
            $kd_unit_kerja_ss = $row['kd_unit_kerja'];
        }
        $apr_w = $grup_id;
        $nik = "";
        if ($nip != '')
            $nik = " AND hr_pegawai.nik ilike '%" . $nip . "%'";
        $nama = "";
        if ($nama2 != '')
            $nama = " AND hr_pegawai.nama ilike '%" . $nama2 . "%'";
        $cabang = "";
        if ($cabang2 != '')
            $cabang = " AND hr_pangkat.kd_cabang = '$cabang2'";
        $filter = "";
        if ($unit_kerja2 != '')
            $unit_kerja = " AND hr_pangkat.kd_unit_kerja = '$unit_kerja2'";
        if ($grup_id == '1')
            $filter = " AND hr_pangkat.nik = '$nik_s'";
        if ($grup_id == '2')
            $filter = " AND hr_pangkat.kd_unit_kerja = '$kd_unit_kerja_ss'";
        if ($grup_id == '3')
            $filter = " AND hr_pangkat.kd_cabang = '$kd_cabang'";
        if (($apr == 'F') and ($grup_id < 6 || $grup_id == 14)) {
            $approve = " AND hr_pangkat.status = 'F' and hr_pangkat.apr_w='$grup_id' ";
        } else if (($apr == 'F') and ($grup_id == 6)) {
            $approve = " AND hr_pangkat.status = 'F' and hr_pangkat.apr_w='$grup_id' ";
        } else if (($apr == 'F') and ($grup_id > 6)) {
            $approve = " AND hr_pangkat.status = 'T' and hr_pangkat.apr_w='$grup_id' ";
        }

        $hasil = array();
        $query = $this->db->query("SELECT count(1) as jumlah
                FROM hr_pangkat
                LEFT JOIN  hr_pegawai ON hr_pangkat.nik = hr_pegawai.nik
                LEFT JOIN hr_ref_unit_kerja ON hr_pangkat.kd_unit_kerja = hr_ref_unit_kerja.kd_unit_kerja
                LEFT JOIN hr_ref_cabang ON hr_pangkat.kd_cabang = hr_ref_cabang.kd_cabang
                WHERE hr_pegawai.status_aktif = 'Aktif' AND length(hr_pegawai.kd_level) < 3 $nik $nama $cabang $filter $approve $unit_kerja
		");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil = $data->jumlah;
            }
        }
        return $hasil;
    }

    function load_data_prediksi_kenaikan_pangkat($apr, $nip = "", $nama2 = "", $cabang2 = "", $unit_kerja2 = "", $tanggal_mulai_berlaku) {
        if (!empty($tanggal_mulai_berlaku))
            $tanggal_mulai_berlaku = substr($tanggal_mulai_berlaku, 6, 4) . substr($tanggal_mulai_berlaku, 2, 4) . substr($tanggal_mulai_berlaku, 0, 2);
        else
            $tanggal_mulai_berlaku = "";
        if ($tanggal_mulai_berlaku == "")
            $date = date('Y-m-d');
        else
            $date = $tanggal_mulai_berlaku;
        $waktu_naik = 0;
        $query = $this->db->query("SELECT kenaikan_level FROM hr_ref_parameter")->result();
        foreach ($query as $data) {
            $waktu_naik = $data->kenaikan_level;
        }
        $waktu_naik = $waktu_naik * 365;
        $nik = "";
        if ($nip != '')
            $nik = " AND hr_pegawai.nik ilike '%" . $nip . "%'";

        $nama = "";
        if ($nama2 != '')
            $nama = " AND hr_pegawai.nama ilike '%" . $nama2 . "%'";

        $cabang = "";
        if ($cabang2 != '')
            $cabang = " AND hr_pegawai.kd_cabang = '$cabang2'";

        $unit_kerja = "";
        if ($unit_kerja2 != '')
            $unit_kerja = " AND hr_pegawai.kd_cabang = '$unit_kerja2'";
        $hasil = array();
        $query = $this->db->query("SELECT hr_pegawai.kd_level, hr_pegawai.nik, hr_ref_unit_kerja.nama_unit_kerja, 
                                   hr_ref_cabang.nama_cabang, hr_pegawai.nama 
                                   FROM hr_pegawai 
                                   LEFT JOIN hr_ref_unit_kerja ON hr_pegawai.kd_unit_kerja = hr_ref_unit_kerja.kd_unit_kerja 
                                   LEFT JOIN hr_ref_cabang ON hr_pegawai.kd_cabang = hr_ref_cabang.kd_cabang  
                                   INNER JOIN (SELECT nik, tanggal_mulai_berlaku  
                                   FROM hr_pangkat 
                                   WHERE  '$date' - tanggal_mulai_berlaku > $waktu_naik
                                   INTERSECT (select nik, max(tanggal_mulai_berlaku) as tanggal_mulai_berlaku from hr_pangkat where (status = 'T' or status = 'F') GROUP BY nik) 
                                   order by nik)as q1 on hr_pegawai.nik = q1.nik
                                   WHERE hr_pegawai.status_aktif = 'Aktif' AND length(hr_pegawai.kd_level) < 3 AND hr_pegawai.kd_level != '0' AND hr_pegawai.kd_level != 'ho'
                                   AND hr_pegawai.nik NOT IN (SELECT nik from hr_hukuman where tgl_akhir_perhitungan >= '$date' AND status != 'R' )
                                   AND hr_pegawai.nik NOT IN (SELECT nik from hr_pangkat where status = 'F')
                                   $nik $nama $cabang $unit_kerja
                                   ORDER BY hr_pegawai.kd_cabang");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
        }
        return $hasil;
    }

    function count_data_prediksi_kenaikan_pangkat($apr, $nip = "", $nama2 = "", $cabang2 = "", $unit_kerja2 = "", $tanggal_mulai_berlaku) {
        if (!empty($tanggal_mulai_berlaku))
            $tanggal_mulai_berlaku = substr($tanggal_mulai_berlaku, 6, 4) . substr($tanggal_mulai_berlaku, 2, 4) . substr($tanggal_mulai_berlaku, 0, 2);
        else
            $tanggal_mulai_berlaku = "";
        if ($tanggal_mulai_berlaku == "")
            $date = date('Y-m-d');
        else
            $date = $tanggal_mulai_berlaku;
        $waktu_naik = 0;
        $query = $this->db->query("SELECT kenaikan_level FROM hr_ref_parameter")->result();
        foreach ($query as $data) {
            $waktu_naik = $data->kenaikan_level;
        }
        $waktu_naik = $waktu_naik * 365;
        $nik = "";
        if ($nip != '')
            $nik = " AND hr_pegawai.nik ilike '%" . $nip . "%'";
        $nama = "";
        if ($nama2 != '')
            $nama = " AND hr_pegawai.nama ilike '%" . $nama2 . "%'";
        $cabang = "";
        if ($cabang2 != '')
            $cabang = " AND hr_pegawai.kd_cabang = '$cabang2'";
        $unit_kerja = "";
        if ($unit_kerja2 != '')
            $unit_kerja = " AND hr_pegawai.kd_cabang = '$unit_kerja2'";
        $hasil = array();
        $query = $this->db->query("SELECT count(1) as jumlah										 
                                   FROM hr_pegawai 
                                   LEFT JOIN hr_ref_unit_kerja ON hr_pegawai.kd_unit_kerja = hr_ref_unit_kerja.kd_unit_kerja 
                                   LEFT JOIN hr_ref_cabang ON hr_pegawai.kd_cabang = hr_ref_cabang.kd_cabang  
                                   INNER JOIN (SELECT nik, tanggal_mulai_berlaku  
                                   FROM hr_pangkat 
                                   WHERE  '$date' - tanggal_mulai_berlaku > $waktu_naik
                                   INTERSECT (select nik, max(tanggal_mulai_berlaku) as tanggal_mulai_berlaku from hr_pangkat where (status = 'T' or status = 'F') GROUP BY nik) 
                                   order by nik)as q1 on hr_pegawai.nik = q1.nik
                                   WHERE hr_pegawai.status_aktif = 'Aktif' AND length(hr_pegawai.kd_level) < 3 AND hr_pegawai.kd_level != '0' AND hr_pegawai.kd_level != 'ho'
                                   AND hr_pegawai.nik NOT IN (SELECT nik from hr_hukuman where tgl_akhir_perhitungan >= '$date' AND status != 'R' )
                                   AND hr_pegawai.nik NOT IN (SELECT nik from hr_pangkat where status = 'F') 
                                   $nik $nama $cabang $unit_kerja ");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $jumlah = $data->jumlah;
            }
        }
        return $jumlah;
    }

    function getHistory($noid) {
        $q = $this->db->query("select nik from hr_pangkat where pangkat_id='$noid'");
        foreach ($q->result_array() as $row)
            $nik = $row['nik'];
        $q1 = $this->db->query("SELECT hr_pangkat.kd_level, hr_pangkat.pangkat_id, hr_pangkat.nik, hr_pangkat.no_sk, 
        			to_char(hr_pangkat.tanggal_sk, 'dd-mm-yyyy') as tanggal_sk, hr_ref_jabatan.nama_jabatan, 
        			to_char(hr_pangkat.add_tanggal, 'dd-mm-yyyy') as add_tanggal, hr_pangkat.add_by, 
        			to_char(hr_pangkat.apr_tanggal, 'dd-mm-yyyy') as apr_tanggal, hr_pangkat.apr_by, 
        			to_char(hr_pangkat.tanggal_mulai_berlaku, 'dd-mm-yyyy') as tanggal_mulai_berlaku, 
        			hr_ref_unit_kerja.nama_unit_kerja, hr_pangkat.status, hr_pangkat.keterangan,
        			hr_ref_cabang.nama_cabang, hr_ref_jabatan.kd_jabatan, hr_pegawai.nama, hr_pangkat.level_lama
				FROM hr_pangkat
				LEFT JOIN hr_pegawai ON hr_pangkat.nik = hr_pegawai.nik
				LEFT JOIN hr_ref_jabatan ON hr_pangkat.kd_jabatan = hr_ref_jabatan.kd_jabatan
				LEFT JOIN hr_ref_unit_kerja ON hr_pangkat.kd_unit_kerja = hr_ref_unit_kerja.kd_unit_kerja
				LEFT JOIN hr_ref_cabang ON hr_pangkat.kd_cabang = hr_ref_cabang.kd_cabang 
				WHERE hr_pangkat.nik = '$nik'  ORDER by hr_pangkat.tanggal_sk ");
        $hasil = array();
        if ($q1->num_rows() > 0) {
            foreach ($q1->result() as $data) {
                $hasil[] = $data;
            }
        }
        return $hasil;
    }

    function simpanNaikPilihan() {
        $date = date("Y-m-d");
        $tgl_sk = $this->input->post('tanggal_sk');
        $tanggal_mulai_berlaku = $this->input->post('tanggal_mulai_berlaku');
        if (!empty($tgl_sk))
            $tgl_sk = $this->utility->toTanggal($tgl_sk);
        else
            $tgl_sk = NULL;
        if (!empty($tanggal_mulai_berlaku))
            $tanggal_mulai_berlaku = $this->utility->toTanggal($tanggal_mulai_berlaku);
        else
            $tanggal_mulai_berlaku = NULL;

        /* ------------- BUAT WORKFLOW ------------------- */
        $apr = 'T';
        $status = 'T';
        $next_step = 0;
        $step = 0;
        $id_workflow = 0;
        $grup = $this->session->userdata['kd_roles'];
        $id_menu = $this->session->userdata['id_menu'];
        $data_wf = $this->utility->getStep($grup, $id_menu);
        if ($data_wf->num_rows() > 0) {
            foreach ($data_wf->result() as $data) {
                $step = $data->step;
                $id_workflow = $data->id_workflow;
            }
            $to_apr = $this->utility->getNextStep(true, $id_workflow, $step);
            if ($to_apr->num_rows() > 0) {
                foreach ($to_apr->result() as $data_workflow) {
                    $next_step = $data_workflow->step;
                    $grup_id = $data_workflow->grup_id;
                }
                $apr = 'F';
                $status = 'F';
            }
        }
        /* ---------------------------------------------- */
        $kd_level = $this->input->post('pangkat_baru');
        $nik = $this->input->post('select_nik');
        $data = array(
            'nik' => $nik,
            'kd_level' => $kd_level,
            'kd_cabang' => $this->input->post('kd_cabang'),
            'kd_jabatan' => $this->input->post('kd_jabatan'),
            'kd_unit_kerja' => $this->input->post('kd_unit'),
            'add_by' => $this->session->userdata['nik_session'],
            'add_tanggal' => $date,
            'apr_by' => $this->session->userdata['nik_session'],
            'apr_tanggal' => $date,
            'tanggal_sk' => $tgl_sk,
            'tanggal_mulai_berlaku' => $tanggal_mulai_berlaku,
            'no_sk' => $this->input->post('no_sk'),
            'keterangan' => $this->input->post('keterangan'),
            'level_lama' => $this->input->post('pangkat'),
            'apr' => $apr,
            'status' => $status,
            'apr_w' => $grup_id,
            'step' => $next_step,
            'id_workflow' => $id_workflow
        );
        $this->db->insert('hr_pangkat', $data);
        if ($apr == 'T' && $status == 'T') {
            $this->db->query("update hr_pegawai set kd_level = $kd_level where nik = '$nik' ");
        }
        $data_apr = array(
            'pangkat_id' => $this->db->insert_id(),
            'kd_jabatan' => $this->session->userdata('kd_jabatan'),
            'nik' => $this->session->userdata['nik_session'],
            'add_tanggal' => $date,
            'keterangan' => $this->input->post('keterangan'),
            'step' => $step,
            'status' => 'A'
        );
        $this->db->insert("hr_apr_pangkat", $data_apr);
    }

    function delete($id) {
        $this->db->query("delete from hr_apr_pangkat where pangkat_id = $id");
        $this->db->query("delete from hr_pangkat where pangkat_id = $id");
    }

    function simpanUpdate() {
        $date = date("Y-m-d");
        $tgl_sk = $this->input->post('tanggal_sk');
        $tanggal_mulai_berlaku = $this->input->post('tanggal_mulai_berlaku');
        $id = $this->input->post('id');
        if (!empty($tgl_sk))
            $tgl_sk = $this->utility->toTanggal($tgl_sk);
        else
            $tgl_sk = NULL;
        if (!empty($tanggal_mulai_berlaku))
            $tanggal_mulai_berlaku = $this->utility->toTanggal($tanggal_mulai_berlaku);
        else
            $tanggal_mulai_berlaku = NULL;

        $kd_level = $this->input->post('pangkat_baru');
        $nik = $this->input->post('select_nik');
        $data = array(
            'nik' => $nik,
            'kd_level' => $kd_level,
            'add_by' => $this->session->userdata['nik_session'],
            'add_tanggal' => $date,
            'apr_by' => $this->session->userdata['nik_session'],
            'apr_tanggal' => $date,
            'tanggal_sk' => $tgl_sk,
            'tanggal_mulai_berlaku' => $tanggal_mulai_berlaku,
            'no_sk' => $this->input->post('no_sk'),
            'keterangan' => $this->input->post('keterangan'),
            'level_lama' => $this->input->post('pangkat'),
            'apr' => 'T',
            'status' => 'T'
        );
        $this->db->where('pangkat_id', $id);
        $this->db->update('hr_pangkat', $data);
        $this->db->query("update hr_pegawai set kd_level = $kd_level where nik = '$nik' ");
    }

    function simpanApprove() {
        $add_by = $this->session->userdata['nik_session'];
        $nik_add = $this->session->userdata['nik_session'];
        $date = date("Y-m-d");
        $pangkat_id = $this->input->post('pangkat_id');
        $kd_level = $this->input->post('kd_level');
        $nik = $this->input->post('nik');
        $tgl_sk = $this->input->post('tanggal_sk');
        $tanggal_mulai_berlaku = $this->input->post('tanggal_mulai_berlaku');
        $no_sk = $this->input->post('no_sk');
        $keterangan = $this->input->post('keterangan');
        $nik_s = $this->session->userdata('nik_session');
        $kd_jabatan_s = $this->session->userdata('kd_jabatan');
        $kd_unit_kerja_s = $this->session->userdata('unit_kerja_ses');
        $kd_cabang = $this->session->userdata('cabang_user');
        $grup_id = $this->session->userdata('kd_roles');
        $tanggal_sekarang = date("Y-m-d");
        $step = "";
        $q_gtu = $this->db->query("select kd_unit_kerja from hr_pegawai where nik='$nik_s'");
        foreach ($q_gtu->result_array() as $row) {
            $kd_unit_kerja_ss = $row['kd_unit_kerja'];
        }
        if (!empty($tgl_sk))
            $tgl_sk = $this->utility->toTanggal($tgl_sk);
        else
            $tgl_sk = NULL;
        if (!empty($tanggal_mulai_berlaku))
            $tanggal_mulai_berlaku = $this->utility->toTanggal($tanggal_mulai_berlaku);
        else
            $tanggal_mulai_berlaku = NULL;
        /* ----- Get Next Step And Urutan --- */
        $apr = 'T';
        $status = 'T';
        $next_step = 0;
        $grup_id = NULL;
        $step = $this->input->post('step');
        $id_workflow = $this->input->post('id_workflow');
        $to_apr = $this->utility->getNextStep(true, $id_workflow, $step);
        if ($to_apr->num_rows() > 0) {
            foreach ($to_apr->result() as $data_workflow) {
                $next_step = $data_workflow->step;
                $grup_id = $data_workflow->grup_id;
            }
            $apr = 'F';
            $status = 'F';
        }

        /* ------------------------------------- */
        $data = array(
            'apr_by' => $add_by,
            'apr_tanggal' => $date,
            'tanggal_sk' => $tgl_sk,
            'tanggal_mulai_berlaku' => $tanggal_mulai_berlaku,
            'no_sk' => $no_sk,
            'status' => $status,
            'apr' => $apr,
            'step' => $next_step,
            'id_workflow' => $id_workflow,
            'apr_w' => $grup_id
        );
        $this->db->where('hr_pangkat.pangkat_id', $pangkat_id);
        $this->db->update('hr_pangkat', $data);
        if ($grup_id == NULL || $next_step == 0) {
            $this->db->query("update hr_pegawai set kd_level = '$kd_level' where nik = '$nik' ");
        }
        $data_apr = array(
            'pangkat_id' => $pangkat_id,
            'kd_jabatan' => $kd_jabatan_s,
            'nik' => $nik_add,
            'add_tanggal' => $tanggal_sekarang,
            'keterangan' => $keterangan,
            'step' => $step,
            'status' => 'A'
        );
        $this->db->insert("hr_apr_pangkat", $data_apr);
    }

    function simpanReject() {
        $add_by = $this->session->userdata('nik_session');
        $date = date("Y-m-d");
        $kd_jabatan = $this->session->userdata('kd_jabatan');
        $pangkat_id = $this->input->post('pangkat_id');
        $keterangan = $this->input->post('keterangan');
        $grup_id = $this->session->userdata('grup_id');
        if (!empty($tgl_sk))
            $tgl_sk = substr($tgl_sk, 6, 4) . substr($tgl_sk, 2, 4) . substr($tgl_sk, 0, 2);
        else
            $tgl_sk = NULL;
        if (!empty($tanggal_mulai_berlaku))
            $tanggal_mulai_berlaku = substr($tanggal_mulai_berlaku, 6, 4) . substr($tanggal_mulai_berlaku, 2, 4) . substr($tanggal_mulai_berlaku, 0, 2);
        else
            $tanggal_mulai_berlaku = NULL;

        $data = array(
            'apr_by' => $add_by,
            'apr_tanggal' => $date,
            'apr' => 'T',
            'status' => 'R',
            'apr_w' => NULL,
            'step' => 0
        );
        $this->db->where('pangkat_id', $pangkat_id);
        $this->db->update('hr_pangkat', $data);

        /* Insert Komentar */
        $data_apr = array(
            'pangkat_id' => $pangkat_id,
            'kd_jabatan' => $kd_jabatan,
            'nik' => $add_by,
            'add_tanggal' => $date,
            'keterangan' => $keterangan,
            'step' => 0,
            'status' => 'T'
        );
        $this->db->insert("hr_apr_pangkat", $data_apr);
        /* ----------------- */
    }

    function simpan() {
        $add_by = $this->session->userdata['nik_session'];
        $date = date("Y-m-d");

        $nik = $this->input->post('nik');
        $tgl_sk = $this->input->post('tgl_sk');
        $no_sk = $this->input->post('no_sk');
        $keterangan = $this->input->post('keterangan');

        $q = "select kd_level,kd_jabatan,kd_unit_kerja,kd_cabang from hr_pegawai where nik='$nik'";
        $query = $this->db->query($q);
        if (!empty($tgl_sk)) {
            $tgl_sk = substr($tgl_sk, 6, 4) . substr($tgl_sk, 2, 4) . substr($tgl_sk, 0, 2);
        }
        foreach ($query->result_array() as $row) {
            $kd_jabatan = $row['kd_jabatan'];
            $kd_cabang = $row['kd_cabang'];
            $kd_unit_kerja = $row['kd_unit_kerja'];
            $kd_level = $row['kd_level'] + 1;
        }

        $data_kenaikan_reguler = array(
            'nik' => $nik,
            'kd_level' => $kd_level,
            'kd_cabang' => $kd_cabang,
            'kd_jabatan' => $kd_jabatan,
            'kd_unit_kerja' => $kd_unit_kerja,
            'no_sk' => ' ',
            'add_by' => $add_by,
            'add_tanggal' => $date,
            'apr_by' => $add_by,
            'apr_tanggal' => $date,
            'tanggal_sk' => $tgl_sk,
            'no_sk' => $no_sk,
            'keterangan' => $keterangan,
            'status' => 'T'
        );
        $this->db->insert('hr_pangkat', $data_kenaikan_reguler);
        $this->db->query("update hr_pegawai set kd_level = $kd_level where nik = '$nik' ");
    }

    function get_komentar($id) {
        $query = $this->db->query("select hr_apr_pangkat.pangkat_id,hr_apr_pangkat.nik,hr_pegawai.nama,
                hr_apr_pangkat.keterangan,hr_apr_pangkat.step,hr_ref_jabatan.nama_jabatan, hr_ref_unit_kerja.nama_unit_kerja 
                from hr_apr_pangkat 
                left join hr_ref_jabatan on hr_apr_pangkat.kd_jabatan=hr_ref_jabatan.kd_jabatan
                left join hr_pegawai on hr_pegawai.nik=hr_apr_pangkat.nik
                left join hr_ref_unit_kerja on hr_pegawai.kd_unit_kerja = hr_ref_unit_kerja.kd_unit_kerja
                where pangkat_id='$id'");

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function simpanPengajuan() {
        $add_by = $this->session->userdata['nik_session'];
        $date = date("Y-m-d");
        $nik = $this->input->post('select_nik');
        $tanggal_mulai_berlaku = $this->input->post('tanggal_mulai_berlaku');
        $keterangan = $this->input->post('keterangan');
        $level_lama = $this->input->post('level_lama');
        $kd_level = $this->input->post('kd_level');
        $kd_cabang = $this->input->post('kd_cabang');
        $kd_jabatan = $this->input->post('kd_jabatan');
        $kd_unit_kerja = $this->input->post('kd_unit_kerja');
        /* ------------- GET PENGAJUAN ------------------- */
        $grup_id = $this->session->userdata('kd_roles');
        $next_step = "";
        /* --> Get Next Roles */
        $get_my_step = $this->db->query("select urutan from hr_detail_workflow where urutan > '$grup_id' and id_workflow='8' limit 1 ");
        foreach ($get_my_step->result_array() as $row) {
            $next_step = $row['urutan'];
        }
        /* ---------------------------------------------- */
        $tanggal_mulai_berlaku = date('Y-m-d', strtotime($this->input->post('tanggal_mulai_berlaku')));
        $data = array(
            'nik' => $nik,
            'kd_level' => $kd_level,
            'kd_cabang' => $kd_cabang,
            'kd_jabatan' => $kd_jabatan,
            'kd_unit_kerja' => $kd_unit_kerja,
            'add_by' => $add_by,
            'add_tanggal' => $date,
            'tanggal_mulai_berlaku' => $tanggal_mulai_berlaku,
            'keterangan' => $keterangan,
            'level_lama' => $level_lama,
            'apr' => 'F',
            'status' => 'F',
            'apr_w' => $next_step
        );
        $this->db->insert('hr_pangkat', $data);
    }

    function simpanPromosi() {
        $add_by = $this->session->userdata['nik_session'];
        $date = date("Y-m-d");
        $nik = $this->input->post('nik');
        $tgl_sk = $this->input->post('tgl_sk');
        $no_sk = $this->input->post('no_sk');
        $keterangan = $this->input->post('keterangan');
        $pindah = $this->input->post('penempatan');
        $kd_level = $this->input->post('pangkat');
        $q = "select kd_jabatan, kd_unit_kerja, kd_cabang from hr_permintaan_pegawai where permintaan_pegawai_id = $pindah ";
        $query = $this->db->query($q);
        if (!empty($tgl_sk)) {
            $tgl_sk = substr($tgl_sk, 6, 4) . substr($tgl_sk, 2, 4) . substr($tgl_sk, 0, 2);
        }
        foreach ($query->result_array() as $row) {
            $kd_jabatan = $row['kd_jabatan'];
            $kd_cabang = $row['kd_cabang'];
            $kd_unit_kerja = $row['kd_unit_kerja'];
        }

        $data_kenaikan_reguler = array(
            'nik' => $nik,
            'kd_level' => $kd_level,
            'kd_cabang' => $kd_cabang,
            'kd_jabatan' => $kd_jabatan,
            'kd_unit_kerja' => $kd_unit_kerja,
            'no_sk' => ' ',
            'add_by' => $add_by,
            'add_tanggal' => $date,
            'apr_by' => $add_by,
            'apr_tanggal' => $date,
            'tanggal_sk' => $tgl_sk,
            'no_sk' => $no_sk,
            'keterangan' => $keterangan,
            'status' => 'T'
        );
        $this->db->insert('hr_jabatan', $data_kenaikan_reguler);
        $this->db->query("update hr_pegawai set kd_jabatan = '$kd_jabatan', kd_unit_kerja = '$kd_unit_kerja', kd_cabang = '$kd_cabang' where nik = '$nik' ");
    }

//------------------------------------------------------- END OF EDIT BY M. Rizky Bonito -----------------------------------------------
}