<?php

/**
 * Description of referensi_shift_model
 *
 * @author Dena Agus Suseno
 */
class executiveview_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    private $table1 = 'hr_pegawai_posting';
    private $table2 = 'hr_mpeg_sekolah';
    private $table3 = 'hr_pengguna';
    private $table4 = 'hr_kota';
    private $table5 = 'hr_pegawai_detail';
    private $table6 = 'hr_ref_status_kepegawaian';
    private $table7 = 'hr_pegawai';
    private $table8 = 'hr_jabatan';
    private $table9 = 'hr_hukuman';
    private $table10 = 'hr_penghargaan';
    private $table11 = 'hr_phk';
    private $table12 = 'hr_ref_jabatan';
    private $table13 = 'hr_klasifikasi_jabatan';
    private $table14 = 'hr_ref_penghargaan';
   
    
    public function status_kepegawaian() {
        $this->db->from($this->table6);
        $data = array();
        foreach ($this->db->get()->result() as $value) {
            $data[$value->kode_status_kepegawaian] = $value->status_kepegawaian;
        }
        return $data;
    }

    public function data_pendidikan($data_jenjang, $filter) {
        
        $list_jenjang = array();
        foreach ($data_jenjang->result() as $jenjang) {
            $list_jenjang[$jenjang->jenjang_id] = 0;
        }

        $this->db->select('DISTINCT ON (a.nik) a.nik, a.jenjang, a.tahun_keluar', FALSE);
        $this->db->from($this->table2 . ' a');
        $this->db->join($this->table1 . ' b', 'a.nik = b.nik');
        $filter["a.kualifikasi_saat_diterima"] = '1';
        //$filter["a.jenjang <> ''"] = NULL;

        $filter["b.status_aktif"] = 't';
        $filter["b.jenis_peg <>"] = '04';
        //print_debug($filter);

        $this->db->where_condition($filter);
        $this->db->order_by('a.nik, a.tahun_keluar', 'DESC');
        $data_pendidikan = $this->db->get();

        foreach ($data_pendidikan->result() as $pendidikan) {
            $kode_jenjang = trim($pendidikan->jenjang);
            
            if (isset($list_jenjang[$kode_jenjang])) {
                $list_jenjang[$kode_jenjang] += 1;
            }
        }

        return $list_jenjang;
    }

    public function data_jabatan($data_jab, $filter) {
        
        $list_jabatan = array();
        foreach ($data_jab->result() as $jab) {
            $list_jabatan[$jab->kd_jabatan] = 0;
        }

        $this->db->select('DISTINCT ON (b.nik) b.nik, a.nama_jabatan,b.kd_jabatan', FALSE);
        $this->db->from($this->table12 . ' a');
        $this->db->join($this->table1 . ' b', 'a.kd_jabatan = b.kd_jabatan');
        //$filter["a.kualifikasi_saat_diterima"] = '1';
        //$filter["a.jenjang <> ''"] = NULL;
        $filter["b.status_kerja <>"] = '15';
        $filter["b.status_kerja <>"] = '16';
        $filter["b.status_aktif"] = 't';
        $filter["b.jenis_peg <>"] = '04';

        $this->db->where_condition($filter);
        $this->db->order_by('b.nik', 'DESC');
        $data_jabatan = $this->db->get();

        foreach ($data_jabatan->result() as $jabatan) {
            $kode_jabat = trim($jabatan->kd_jabatan);
            
            if (isset($list_jabatan[$kode_jabat])) {
                $list_jabatan[$kode_jabat] += 1;
            }
        }

        return $list_jabatan;
    }

   public function data_gender($data_jk, $filter) {
        $list_gender = array();
        foreach ($data_jk->result() as $gender) {
            $list_gender[$gender->kd_gender] = 0;
        }

        $this->db->select('DISTINCT ON (a.nik) a.nik, a.gender', FALSE);
        $this->db->from($this->table5 . ' a');
        $this->db->join($this->table1 . ' b', 'a.nik = b.nik');

        $filter["a.gender <> ''"] = NULL;
        $filter["b.status_aktif"] = 't';
        $filter["b.status_kerja <>"] = '15';
        $filter["b.status_kerja <>"] = '16';
        $filter["b.jenis_peg <>"] = '04';
        
        $this->db->where_condition($filter);
        $this->db->order_by('a.nik', 'DESC');
        $data_sex = $this->db->get();

        foreach ($data_sex->result() as $sex) {
            $kode_gender = $sex->gender;
            if (isset($list_gender[$kode_gender])) {
                $list_gender[$kode_gender] += 1;
            }
        }

        return $list_gender;
    }


  public function data_naikpangkat($data_uplevel, $filter) {
        $list_uplevel = array();
        foreach ($data_uplevel->result() as $uplevel) {
            $list_uplevel[$uplevel->kd_level] = 0;
        }

        $this->db->select('DISTINCT ON (a.nik) a.nik, a.kd_level,a.tanggal_sk', FALSE);
        $this->db->from($this->table7 . ' a');
        $this->db->join($this->table1 . ' b', 'a.nik = b.nik');

        $filter["a.kd_level <> ''"] = NULL;
        $filter["b.status_kerja <>"] = '15';
        $filter["b.status_kerja <>"] = '16';

        $this->db->where_condition($filter);
        $this->db->order_by('a.nik', 'DESC');
        $data_uplevel = $this->db->get();

        foreach ($data_uplevel->result() as $uplevel) {
            $kode_lvl = $uplevel->kd_level;
            if (isset($list_uplevel[$kode_lvl])) {
                $list_uplevel[$kode_lvl] += 1;
            }
        }

        return $list_uplevel;
    }



 public function data_mutasijabatan($data_mutasijab, $filter) {
        $list_upjbtn = array();
        foreach ($data_mutasijab->result() as $upjbtn) {
            $list_upjbtn[$upjbtn->kd_klasifikasi] = 0;
        }

        $this->db->select('DISTINCT ON (a.nik) a.nik, a.kd_jabatan,a.tanggal_sk,c.kd_klasifikasi', FALSE);
        $this->db->from($this->table8 . ' a');
        $this->db->join($this->table12 . ' b', 'a.kd_jabatan = b.kd_jabatan');
        $this->db->join($this->table13 . ' c', 'c.kd_klasifikasi = b.kd_klasifikasi');
        
        $filter["a.kd_jabatan <> ''"] = NULL;
        //$filter["b.status_kerja <>"] = '15';
        //$filter["b.status_kerja <>"] = '16';

        $this->db->where_condition($filter);
        $this->db->order_by('a.nik', 'DESC');
        $data_upjbtn = $this->db->get();

        foreach ($data_upjbtn->result() as $upjbtn) {
            $kode_jbtn = $upjbtn->kd_klasifikasi;
            if (isset($list_upjbtn[$kode_jbtn])) {
                $list_upjbtn[$kode_jbtn] += 1;
            }
        }

        return $list_upjbtn;
    }


    public function data_hukuman($data_sanksi, $filter) {
        $list_sanksi = array();
        foreach ($data_sanksi->result() as $sanksi) {
            $list_sanksi[$sanksi->kd_hukuman] = 0;
        }

        $this->db->select('DISTINCT ON (a.nik) a.nik, a.kd_hukuman', FALSE);
        $this->db->from($this->table9 . ' a');
        $this->db->join($this->table1 . ' b', 'a.nik = b.nik');
       // $this->db->join($this->table13 . ' c', 'c.kd_klasifikasi = b.kd_klasifikasi');
        
        $filter["a.kd_hukuman <> 0"] = NULL;
        //$filter["b.status_kerja <>"] = '15';
        //$filter["b.status_kerja <>"] = '16';

        $this->db->where_condition($filter);
        $this->db->order_by('a.nik', 'DESC');
        $data_sanksi = $this->db->get();

        foreach ($data_sanksi->result() as $sanksi) {
            $kode_sanksi = $sanksi->kd_hukuman;
            if (isset($list_sanksi[$kode_sanksi])) {
                $list_sanksi[$kode_sanksi] += 1;
            }
        }

        return $list_sanksi;
    }

   public function data_penghargaan($data_award, $filter) {
        $list_award = array();
        foreach ($data_award->result() as $award) {
            $list_award[$award->kd_penghargaan] = 0;
        }

        $this->db->select('DISTINCT ON (a.nik) a.nik, a.kd_penghargaan', FALSE);
        $this->db->from($this->table10 . ' a');
        //$this->db->join($this->table12 . ' b', 'a.kd_jabatan = b.kd_jabatan');
       // $this->db->join($this->table13 . ' c', 'c.kd_klasifikasi = b.kd_klasifikasi');
        
        $filter["a.kd_penghargaan <> 0"] = NULL;
        //$filter["b.status_kerja <>"] = '15';
        //$filter["b.status_kerja <>"] = '16';

        $this->db->where_condition($filter);
        $this->db->order_by('a.nik', 'DESC');
        $data_award = $this->db->get();

        foreach ($data_award->result() as $award) {
            $kode_award = $award->kd_penghargaan;
            if (isset($list_award[$kode_award])) {
                $list_award[$kode_award] += 1;
            }
        }

        return $list_award;
    }

  public function data_pemberhentian($data_phk, $filter) {
        $list_phk = array();
        foreach ($data_phk->result() as $phk) {
            $list_phk[$phk->predikat_id] = 0;
        }

        $this->db->select('DISTINCT ON (a.nik) a.nik, a.kd_phk', FALSE);
        $this->db->from($this->table11 . ' a');
        $this->db->join($this->table7 . ' b', 'a.nik = b.nik');
       // $this->db->join($this->table13 . ' c', 'c.kd_klasifikasi = b.kd_klasifikasi');
        
        //$filter["a.kd_phk <> 0"] = NULL;
        //$filter["b.status_kerja <>"] = '15';
        //$filter["b.status_kerja <>"] = '16';
        //print_debug($filter);

        $this->db->where_condition($filter);
        $this->db->order_by('a.nik', 'DESC');
        $data_phk = $this->db->get();

        foreach ($data_phk->result() as $phk) {
            $kode_phk = $phk->kd_phk;
            if (isset($list_phk[$kode_phk])) {
                $list_phk[$kode_phk] += 1;
            }
        }

        return $list_phk;
    }


    public function data_kepegawaian($data_statpeg, $filter) {
        $list_statpeg = array();
        foreach ($data_statpeg->result() as $statpeg) {
            $list_statpeg[$statpeg->kode_status_kepegawaian] = 0;
        }

        $this->db->select('DISTINCT ON (a.nik) a.nik, b.status_kerja', FALSE);
        $this->db->from($this->table5 . ' a');
        $this->db->join($this->table1 . ' b', 'a.nik = b.nik');
        $filter["b.status_aktif"] = 't';

        //$filter["b.status_kerja <> ''"] = NULL;
        //$filter["b.status_kerja <>"] = '15';
        //$filter["b.status_kerja <>"] = '16';

        $this->db->where_condition($filter);
        $this->db->order_by('a.nik', 'DESC');
        $data_kepegawaian = $this->db->get();

        foreach ($data_kepegawaian->result() as $statpeg) {
            $kode_statpeg = $statpeg->status_kerja;
            if (isset($list_statpeg[$kode_statpeg])) {
                $list_statpeg[$kode_statpeg] += 1;
            }
        }

        return $list_statpeg;
    }


    public function data_pegawai($filter = array()) {

        $filter['a.status_aktif'] = 't';
        $filter["a.jenis_peg <>"] = '04';
        // Select Jumlah Pegawai
        //print_Debug($filter);
        $this->db->select('a.kd_wilayah, COUNT(*) as jumlah_pegawai', false);
        $this->db->from($this->table1 . ' a');
        
        $this->db->where_condition($filter);
        $this->db->group_by('a.kd_wilayah');
        $data_pegawai = $this->db->get();
        $jumlah = array();
        
        foreach ($data_pegawai->result() as $value) {
            $jumlah[$value->kd_wilayah] = (int) $value->jumlah_pegawai;
        }

        return $jumlah;
    }

    public function data_cabang() {
        //$data = $this->db->get_where($this->table3 . ' a');
        $list = array();

        
        $this->db->select('a.kd_pengguna,a.nama_pengguna', FALSE);
        $this->db->from($this->table3 . ' a');
        $filter["a.is_active"] = 't';

        $this->db->where_condition($filter);
        $this->db->order_by('a.kd_pengguna', 'asc');
        $data = $this->db->get();        
        
        foreach ($data->result() as $value) {
            $list[!empty($value->kd_cabang_induk) ? $value->kd_cabang_induk : 'classter'][$value->kd_pengguna] = $value->nama_pengguna;
        }
        return $list;
    }

    public function data_pegawai_cabang($kd_kota = '', $filter = array()) {
        $data = array();

        // Subquery Count Jumlah Pegawai
        $this->db->select('COUNT(z.nik)', FALSE);
        $this->db->from($this->table5 . ' z');
        $this->db->join($this->table1 . ' y', 'y.nik = z.nik');
        $this->db->join($this->table3 . ' x', 'x.kd_cabang = y.kd_cabang');

        $filter['y.kd_cabang = a.kd_cabang'] = NULL;
        $filter['z.apr'] = 'T';

        $this->db->where_condition($filter);
        $jumlah_pegawai = $this->db->get_compiled_select();

        // Main Query
        $this->db->select("a.kd_cabang, a.nama_cabang, ({$jumlah_pegawai}) AS jumlah_pegawai", FALSE);
        $this->db->from($this->table3 . ' a');
        $this->db->join($this->table4 . ' b', 'a.kd_kota = b.kd_kota');
        $this->db->where_condition(array('a.kd_kota' => $kd_kota));

        $data_cabang = $this->db->get();
        foreach ($data_cabang->result() as $row) {
            $data[$row->nama_cabang] = (int) $row->jumlah_pegawai;
        }

        return $data;
    }

    public function data_pegawai_status($kd_kota = '', $filter = array()) {
        $data = array();

        // Subquery Count Jumlah Pegawai
        $this->db->select('COUNT(z.nik)', FALSE);
        $this->db->from($this->table5 . ' z');
        $this->db->join($this->table1 . ' y', 'y.nik = z.nik');
        $this->db->join($this->table3 . ' x', 'x.kd_cabang = y.kd_cabang');

        $filter['y.kd_cabang = a.kd_cabang'] = NULL;
        $filter['z.apr'] = 'T';

        $this->db->where_condition($filter);
        $jumlah_pegawai = $this->db->get_compiled_select();

        // Main Query
        $this->db->select("a.kd_cabang, a.nama_cabang, ({$jumlah_pegawai}) AS jumlah_pegawai", FALSE);
        $this->db->from($this->table3 . ' a');
        $this->db->join($this->table4 . ' b', 'a.kd_kota = b.kd_kota');
        $this->db->where_condition(array('a.kd_kota' => $kd_kota));

        $data_cabang = $this->db->get();
        foreach ($data_cabang->result() as $row) {
            $data[$row->nama_cabang] = (int) $row->jumlah_pegawai;
        }

        return $data;
    }

    public function data_pangkat_kota($filter = array()) {
        $data = array();

        // Subquery Count Jumlah Pegawai
        $this->db->select('COUNT(z.nik)', FALSE);
        $this->db->from($this->table7 . ' z');
        $this->db->join($this->table3 . ' y', 'z.kd_cabang = y.kd_cabang');

        $filter['y.kd_kota = a.kd_kota'] = NULL;
        $filter['z.status'] = 'T';

        $this->db->where_condition($filter);
        $jumlah_pegawai = $this->db->get_compiled_select();

        // Main Query
        $this->db->select("DISTINCT ON (a.kd_kota) a.kd_kota, b.nama_kota, ({$jumlah_pegawai}) AS jumlah_pegawai", false);
        $this->db->from($this->table3 . ' a');
        $this->db->join($this->table4 . ' b', 'a.kd_kota = b.kd_kota');

        $data_cabang = $this->db->get();
        foreach ($data_cabang->result() as $row) {
            $data[$row->kd_kota] = array(
                'nama_kota' => $row->nama_kota,
                'jumlah_pegawai' => (int) $row->jumlah_pegawai
            );
        }

        return $data;
    }

    public function data_pangkat_cabang($kd_kota, $filter = array()) {
        $data = array();

        // Subquery Count Jumlah Pegawai
        $this->db->select('COUNT(z.nik)', FALSE);
        $this->db->from($this->table7 . ' z');
        $this->db->join($this->table3 . ' y', 'z.kd_cabang = y.kd_cabang');

        $filter['y.kd_cabang = a.kd_cabang'] = NULL;
        $filter['z.status'] = 'T';

        $this->db->where_condition($filter);
        $jumlah_pegawai = $this->db->get_compiled_select();

        // Main Query
        $this->db->select("a.kd_cabang, a.nama_cabang, ({$jumlah_pegawai}) AS jumlah_pegawai", FALSE);
        $this->db->from($this->table3 . ' a');
        $this->db->join($this->table4 . ' b', 'a.kd_kota = b.kd_kota');
        $this->db->where_condition(array('a.kd_kota' => $kd_kota));

        $data_cabang = $this->db->get();
        foreach ($data_cabang->result() as $row) {
            $data[$row->nama_cabang] = (int) $row->jumlah_pegawai;
        }

        return $data;
    }

    public function data_mutasi_kota($filter = array()) {
        $data = array();

        // Subquery Count Jumlah Pegawai
        $this->db->select('COUNT(z.nik)', FALSE);
        $this->db->from($this->table8 . ' z');
        $this->db->join($this->table3 . ' y', 'z.kd_cabang = y.kd_cabang');

        $filter['y.kd_kota = a.kd_kota'] = NULL;
        $filter['z.status'] = 'T';

        $this->db->where_condition($filter);
        $jumlah_pegawai = $this->db->get_compiled_select();

        // Main Query
        $this->db->select("DISTINCT ON (a.kd_kota) a.kd_kota, b.nama_kota, ({$jumlah_pegawai}) AS jumlah_pegawai", false);
        $this->db->from($this->table3 . ' a');
        $this->db->join($this->table4 . ' b', 'a.kd_kota = b.kd_kota');

        $data_cabang = $this->db->get();
        foreach ($data_cabang->result() as $row) {
            $data[$row->kd_kota] = array(
                'nama_kota' => $row->nama_kota,
                'jumlah_pegawai' => (int) $row->jumlah_pegawai
            );
        }

        return $data;
    }

    public function data_mutasi_cabang($kd_kota, $filter = array()) {
        $data = array();

        // Subquery Count Jumlah Pegawai
        $this->db->select('COUNT(z.nik)', FALSE);
        $this->db->from($this->table8 . ' z');
        $this->db->join($this->table3 . ' y', 'z.kd_cabang = y.kd_cabang');

        $filter['y.kd_cabang = a.kd_cabang'] = NULL;
        $filter['z.status'] = 'T';

        //$this->db->where_condition($filter);
        $jumlah_pegawai = $this->db->get_compiled_select();

        // Main Query
        $this->db->select("a.kd_cabang, a.nama_cabang, ({$jumlah_pegawai}) AS jumlah_pegawai", FALSE);
        $this->db->from($this->table3 . ' a');
        $this->db->join($this->table4 . ' b', 'a.kd_kota = b.kd_kota');
        //$this->db->where_condition(array('a.kd_kota' => $kd_kota));

        $data_cabang = $this->db->get();
        foreach ($data_cabang->result() as $row) {
            $data[$row->nama_cabang] = (int) $row->jumlah_pegawai;
        }

        return $data;
    }

    public function data_hukuman_kota($filter = array()) {
        $data = array();

        // Subquery Count Jumlah Pegawai
        $this->db->select('COUNT(z.nik)', FALSE);
        $this->db->from($this->table9 . ' z');
        $this->db->join($this->table3 . ' y', 'z.kd_cabang = y.kd_cabang');

        $filter['y.kd_kota = a.kd_kota'] = NULL;
        $filter['z.status'] = 'T';

        $this->db->where_condition($filter);
        $jumlah_pegawai = $this->db->get_compiled_select();

        // Main Query
        $this->db->select("DISTINCT ON (a.kd_kota) a.kd_kota, b.nama_kota, ({$jumlah_pegawai}) AS jumlah_pegawai", false);
        $this->db->from($this->table3 . ' a');
        $this->db->join($this->table4 . ' b', 'a.kd_kota = b.kd_kota');

        $data_cabang = $this->db->get();
        foreach ($data_cabang->result() as $row) {
            $data[$row->kd_kota] = array(
                'nama_kota' => $row->nama_kota,
                'jumlah_pegawai' => (int) $row->jumlah_pegawai
            );
        }

        return $data;
    }

    public function data_hukuman_cabang($kd_kota, $filter = array()) {
        $data = array();

        // Subquery Count Jumlah Pegawai
        $this->db->select('COUNT(z.nik)', FALSE);
        $this->db->from($this->table9 . ' z');
        $this->db->join($this->table3 . ' y', 'z.kd_cabang = y.kd_cabang');

        $filter['y.kd_cabang = a.kd_cabang'] = NULL;
        $filter['z.status'] = 'T';

        $this->db->where_condition($filter);
        $jumlah_pegawai = $this->db->get_compiled_select();

        // Main Query
        $this->db->select("a.kd_cabang, a.nama_cabang, ({$jumlah_pegawai}) AS jumlah_pegawai", FALSE);
        $this->db->from($this->table3 . ' a');
        $this->db->join($this->table4 . ' b', 'a.kd_kota = b.kd_kota');
        $this->db->where_condition(array('a.kd_kota' => $kd_kota));

        $data_cabang = $this->db->get();
        foreach ($data_cabang->result() as $row) {
            $data[$row->nama_cabang] = (int) $row->jumlah_pegawai;
        }

        return $data;
    }

    public function data_penghargaan_kota($filter = array()) {
        $data = array();

        // Subquery Count Jumlah Pegawai
        $this->db->select('COUNT(z.nik)', FALSE);
        $this->db->from($this->table10 . ' z');
        $this->db->join($this->table3 . ' y', 'z.kd_cabang = y.kd_cabang');

        $filter['y.kd_kota = a.kd_kota'] = NULL;
        $filter['z.status'] = 'T';

        $this->db->where_condition($filter);
        $jumlah_pegawai = $this->db->get_compiled_select();

        // Main Query
        $this->db->select("DISTINCT ON (a.kd_kota) a.kd_kota, b.nama_kota, ({$jumlah_pegawai}) AS jumlah_pegawai", false);
        $this->db->from($this->table3 . ' a');
        $this->db->join($this->table4 . ' b', 'a.kd_kota = b.kd_kota');

        $data_cabang = $this->db->get();
        foreach ($data_cabang->result() as $row) {
            $data[$row->kd_kota] = array(
                'nama_kota' => $row->nama_kota,
                'jumlah_pegawai' => (int) $row->jumlah_pegawai
            );
        }

        return $data;
    }

    public function data_penghargaan_cabang($kd_kota, $filter = array()) {
        $data = array();

        // Subquery Count Jumlah Pegawai
        $this->db->select('COUNT(z.nik)', FALSE);
        $this->db->from($this->table10 . ' z');
        $this->db->join($this->table3 . ' y', 'z.kd_cabang = y.kd_cabang');

        $filter['y.kd_cabang = a.kd_cabang'] = NULL;
        $filter['z.status'] = 'T';

        $this->db->where_condition($filter);
        $jumlah_pegawai = $this->db->get_compiled_select();

        // Main Query
        $this->db->select("a.kd_cabang, a.nama_cabang, ({$jumlah_pegawai}) AS jumlah_pegawai", FALSE);
        $this->db->from($this->table3 . ' a');
        $this->db->join($this->table4 . ' b', 'a.kd_kota = b.kd_kota');
        $this->db->where_condition(array('a.kd_kota' => $kd_kota));

        $data_cabang = $this->db->get();
        foreach ($data_cabang->result() as $row) {
            $data[$row->nama_cabang] = (int) $row->jumlah_pegawai;
        }

        return $data;
    }

    public function data_phk_kota($filter = array()) {
        $data = array();

        // Subquery Count Jumlah Pegawai
        $this->db->select('COUNT(z.nik)', FALSE);
        $this->db->from($this->table11 . ' z');
        $this->db->join($this->table3 . ' y', 'z.kd_cabang = y.kd_cabang');

        $filter['y.kd_kota = a.kd_kota'] = NULL;
        $filter['z.status'] = 'T';

        $this->db->where_condition($filter);
        $jumlah_pegawai = $this->db->get_compiled_select();

        // Main Query
        $this->db->select("DISTINCT ON (a.kd_kota) a.kd_kota, b.nama_kota, ({$jumlah_pegawai}) AS jumlah_pegawai", false);
        $this->db->from($this->table3 . ' a');
        $this->db->join($this->table4 . ' b', 'a.kd_kota = b.kd_kota');

        $data_cabang = $this->db->get();
        foreach ($data_cabang->result() as $row) {
            $data[$row->kd_kota] = array(
                'nama_kota' => $row->nama_kota,
                'jumlah_pegawai' => (int) $row->jumlah_pegawai
            );
        }

        return $data;
    }

    public function data_phk_cabang($kd_kota, $filter = array()) {
        $data = array();

        // Subquery Count Jumlah Pegawai
        $this->db->select('COUNT(z.nik)', FALSE);
        $this->db->from($this->table11 . ' z');
        $this->db->join($this->table3 . ' y', 'z.kd_cabang = y.kd_cabang');

        $filter['y.kd_cabang = a.kd_cabang'] = NULL;
        $filter['z.status'] = 'T';

        $this->db->where_condition($filter);
        $jumlah_pegawai = $this->db->get_compiled_select();

        // Main Query
        $this->db->select("a.kd_cabang, a.nama_cabang, ({$jumlah_pegawai}) AS jumlah_pegawai", FALSE);
        $this->db->from($this->table3 . ' a');
        $this->db->join($this->table4 . ' b', 'a.kd_kota = b.kd_kota');
        $this->db->where_condition(array('a.kd_kota' => $kd_kota));

        $data_cabang = $this->db->get();
        foreach ($data_cabang->result() as $row) {
            $data[$row->nama_cabang] = (int) $row->jumlah_pegawai;
        }

        return $data;
    }

}

/* End of file referensi_shift_model.php */
/* Location: ./application/models/referensi_shift_model.php */