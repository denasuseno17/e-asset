<?php


/* Write code with sleepy eyes -_-"
 */
class laporan_spj_jabatan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_bln';
    private $table2 = 'hr_pembayaran_spj_intern';
  
        
//    public function data($condition = array(), $distinct = true) {
//        $this->db->select("a.niks,count(a.niks) as jml", FALSE);
//        $this->db->from($this->table . ' a');
//        $this->db->join($this->table2 . ' b', 'b.nik = a.niks', 'left');
//        $this->db->where_condition($condition);
//        $this->db->group_by('a.niks');
//      //  $this->db->order_by('jml','desc');
//        return $this->db;
//    }

    public function data($condition = '', $limit = 0, $offset = 0){
        $limitdata = '';
        if ($limit > 0) {
            $limitdata = 'LIMIT '.$limit .' OFFSET '. $offset;
        }
        
        $query = "
        select * from hr_bln order by id_bln $limitdata";
        $q = $this->db->query($query);


        return $q->result();
    }


    public function data_hitung_all($condition = '') {
        


        $query = "select count(*) as total from hr_bln";
        $q = $this->db->query($query);


        //print_debug($condition);
        return $q->row()->total;

    }


    public function data2($condition = array(), $distinct = true) {
        //print_Debug($condition);
        $this->db->select("count(*) as jml,sum(tunjangan_spd_penyesuaian) as tunjangan_spd_penyesuaian
        ,sum(pph21) as pph21,sum(tunjangan_bersih) as tunjangan_bersih", FALSE);
        $this->db->from($this->table2 . ' a');       
        $this->db->where_condition($condition);

        return $this->db;
    }

    
    public function get_data_simple($condition = array()) {
        $this->db->select('a.*');
        $this->db->from($this->table2 . ' a');
        $this->db->join($this->table3 . ' b', 'b.nik = a.nik', 'left');
        $this->db->where_condition($condition);
        return $this->db;
    }

    public function data3($condition = array(), $distinct = true) {
        $this->db->select("sum(nominal) as nilai", FALSE);
        $this->db->from($this->table4 . ' a');      
        $this->db->where_condition($condition);

        return $this->db;
    }

    
    public function data_report($condition = array(), $distinct = true) {
        $this->db->select("a.*", FALSE);
        $this->db->from($this->table6 . ' a');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function data_report2($condition = array(), $distinct = true) {
        $this->db->select("a.*", FALSE);
        $this->db->from($this->table8 . ' a');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function get_by_id($id, $distinct = false) {
        $kode = str_replace('-', ' ', $id);
        $condition['a.tagihan_pegawai_id'] = $kode;
        $this->data($condition, $distinct);
        return $this->db->get();
    }

    public function get_by_id_detail($id) {
        $kode = str_replace('-', ' ', $id);
        $condition['a.tagihan_pegawai_id'] = $kode;
        $this->data($condition);
        return $this->db->get();
    }
    
    public function get_detail_view($nik, $periode_bulan, $periode_tahun) {        
        return $this->db->query("SELECT a.kd_komponen,b.nama_komponen,c.nama_jenis_komponen,a.sub_total FROM hr_tagihan_pegawai_detail
        a left join hr_komponen_tagihan_os b on a.kd_komponen=b.kd_komponen
        left join hr_ref_jenis_komponen c on b.jenis_komponen=c.jns_komponen_id WHERE a.nik ='$nik' AND a.periode_bulan = '$periode_bulan' AND a.periode_tahun = '$periode_tahun' and b.jenis_komponen<>'3'
        order by b.jenis_komponen,a.kd_komponen ")->result();
    }


    public function get_komponen($kd_cabang,$aw) {        
        return $this->db->query("select c.alias AS nama_komponen from hr_ref_komponen_tagihan a left join hr_ref_detail_komponen_tagihan b on a.komponen_tagihan_id=b.komponen_tagihan_id
        left JOIN hr_komponen_gaji_os c on c.kd_komponen=b.kd_komponen
        where a.kd_pengguna='$kd_cabang' and c.jenis_komponen='$aw'
        ORDER BY b.kd_komponen ")->result();
    }
    
    public function get_data($condition = array()) {
        $this->data($condition);
        return $this->db->get();
    }

    public function get_data2($condition = array()) {
        $this->data2($condition);
        return $this->db->get();
    }

    public function get_count($condition = array()) {
        $this->data($condition, $distinct = false);
        return $this->db->count_all_results();
    }

    public function data_table() {
        // Filtering
        $condition = '';
        $condition_jml = array(); 
        $nik_s = $this->session->userdata('nik_session');
        $txtnik = $this->input->post('txtnik');
        $txtnik =  str_replace("'","''",$txtnik);
        $explode_nik = explode(' - ', $txtnik);

        $select_nama = $this->input->post('select_nama');
        $select_wilayah = $this->input->post('select_cabang');
        $select_cabang_pengguna = $this->input->post('select_cabang_pengguna');
        $select_cabang_penempatan = $this->input->post('select_cabang_penempatan');
        $select_jabatan = $this->input->post('select_jabatan');



        $periode_tahun = $this->input->post('periode_tahun');


        if (!empty($txtnik)){
        
            $condition .= 'and LOWER(a.nik) LIKE ' . " '%" . strtolower($explode_nik[0]) . "%' or a.nik like '%" . strtolower($explode_nik[0]) . "%' ";
        }
        if (!empty($select_nama)){
            $condition .='and LOWER(a.nama) LIKE ' . " '%" . strtolower($select_nama) . "%' ";

            }
        if (!empty($select_wilayah)){
            $condition .=" and b.kd_wilayah='$select_wilayah'";
            }
        if (!empty($select_cabang_pengguna)){
            $condition .=" and b.kd_cabang='$select_cabang_pengguna'";
            }
        if (!empty($select_cabang_penempatan)){
            $condition .=" and b.kd_cabang_penempatan='$select_cabang_penempatan'";
                     
            }
        if (!empty($select_jabatan)){
            $condition .=" and b.kd_jabatan='$select_jabatan'";

            }
                    

   
  


  


//print_Debug($condition_tiga);
 
        $data_all = $this->data_hitung_all($condition);
        $total = $data_all;
        // List Data
        //$this->db->limit($this->limit, $this->offset);
        // List Data

        //$this->db->order_by('jml', 'desc');
        $data = $this->data($condition,$this->limit,$this->offset);
        $rows = array();

        $idx = 0;

        foreach ($data as $index => $value) {
            $idx++;
           
            $kd = $value->kd;
            $nm = $value->nm;          
           // print_debug($condition);
        if($periode_tahun==''){
        $periode_tahun = date('Y');            
        }else{
          $periode_tahun=$periode_tahun;  
        }

        if (!empty($periode_tahun)){
            $condition_jml["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            $condition_kom["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            $condition_dirut["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            $condition_dir["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            $condition_gm["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            $condition_mg["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            $condition_spv["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            $condition_staff["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            $condition_satpam["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            $condition_pengemudi["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            $condition_pramubakti["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            }
            
            $condition_jml["to_char(a.add_tgl,'mm')"] = $kd;
            $condition_kom["to_char(a.add_tgl,'mm')"] = $kd;
            $condition_dirut["to_char(a.add_tgl,'mm')"] = $kd;
            $condition_dir["to_char(a.add_tgl,'mm')"] = $kd;
            $condition_gm["to_char(a.add_tgl,'mm')"] = $kd;
            $condition_mg["to_char(a.add_tgl,'mm')"] = $kd;
            $condition_spv["to_char(a.add_tgl,'mm')"] = $kd;
            $condition_staff["to_char(a.add_tgl,'mm')"] = $kd;
            $condition_satpam["to_char(a.add_tgl,'mm')"] = $kd;
            $condition_pengemudi["to_char(a.add_tgl,'mm')"] = $kd;
            $condition_pramubakti["to_char(a.add_tgl,'mm')"] = $kd;

                        
            $jml = $this->data2($condition_jml)->get();
           //
            foreach ($jml->result() as $values1) {
            $jml = $values1->jml;            
            $tunjangan_spd = $values1->tunjangan_spd_penyesuaian;          
            $pph21 = $values1->pph21;
            $tunjangan_bersih = $values1->tunjangan_bersih;        


           //
            $jmlx = 0;
            $komisaris = '(';
            $komisaris .= " a.kd_jabatan = '118' ";
            $komisaris .= " OR a.kd_jabatan = '119'";
            $komisaris .= ')';
            $condition_kom[$komisaris] = NULL;  

            $jml2 = $this->data2($condition_kom)->get();            
            foreach ($jml2->result() as $values2) {
            $jml_komisaris = $values2->jml;
            }

            $dirut = " a.kd_jabatan = '120' ";
            $condition_dirut[$dirut] = NULL;
            $jml2 = $this->data2($condition_dirut)->get();            
            foreach ($jml2->result() as $values2) {
            $jml_dirut = $values2->jml;
            }

            $direktur = " a.kd_jabatan = '123' ";
            $condition_dir[$direktur] = NULL;
            $jml2 = $this->data2($condition_dir)->get();            
            foreach ($jml2->result() as $values2) {
            $jml_direktur = $values2->jml;
            }

            $gm = " a.kd_jabatan = '124' ";
            $condition_gm[$gm] = NULL;
            $jml2 = $this->data2($condition_gm)->get();            
            foreach ($jml2->result() as $values2) {
            $jml_gm = $values2->jml;
            }



            $manager = '(';
            $manager .= " a.kd_jabatan = '125' ";
            $manager .= " OR a.kd_jabatan = '130'";
            $manager .= " OR a.kd_jabatan = '131'";
            $manager .= ')';
            $condition_mg[$manager] = NULL;
            $jml2 = $this->data2($condition_mg)->get();            
            foreach ($jml2->result() as $values2) {
            $jml_manager = $values2->jml;
            }

            $spv = '(';
            $spv .= " a.kd_jabatan = '132' ";
            $spv .= " OR a.kd_jabatan = '133'";
            $spv .= " OR a.kd_jabatan = '134'";
            $spv .= ')';
            $condition_spv[$spv] = NULL;
            $jml2 = $this->data2($condition_spv)->get();            
            foreach ($jml2->result() as $values2) {
            $jml_spv = $values2->jml;
            }



            $staff = '(';
            $staff .= " a.kd_jabatan = '135' ";
            $staff .= " OR a.kd_jabatan = '136'";
            $staff .= " OR a.kd_jabatan = '137'";
            $staff .= " OR a.kd_jabatan = '138'";
            $staff .= " OR a.kd_jabatan = '165'";
            $staff .= " OR a.kd_jabatan = '166'";
            $staff .= " OR a.kd_jabatan = '107'";
            $staff .= ')';
            $condition_staff[$staff] = NULL;            
            $jml2 = $this->data2($condition_staff)->get();            
            foreach ($jml2->result() as $values2) {
            $jml_staff = $values2->jml;
            }

            $satpam = '(';
            $satpam .= " a.kd_jabatan = '103' ";
            $satpam .= " OR a.kd_jabatan = '159'";
            $satpam .= ')';
            $condition_satpam[$satpam] = NULL; 
            $jml2 = $this->data2($condition_satpam)->get();            
            foreach ($jml2->result() as $values2) {
            $jml_satpam = $values2->jml;
            }
                        
            $pengemudi = '(';
            $pengemudi .= " a.kd_jabatan = '101' ";
            $pengemudi .= " OR a.kd_jabatan = '115'";
            $pengemudi .= " OR a.kd_jabatan = '112'"; 
            $pengemudi .= ')';
            $condition_pengemudi[$pengemudi] = NULL;

            $jml2 = $this->data2($condition_pengemudi)->get();            
            foreach ($jml2->result() as $values2) {
            $jml_pengemudi = $values2->jml;
            }

            $pramubakti = " a.kd_jabatan = '102' ";
            $condition_pramubakti[$pramubakti] = NULL;  
            $jml2 = $this->data2($condition_pramubakti)->get();            
            foreach ($jml2->result() as $values2) {
            $jml_pramubakti = $values2->jml;
            }            

            //print_debug($condition_pramubakti);            
            $rows[] = array(
                'primary_key' => $idx,
                'nm' =>  $nm ,
                'jml' =>$jml,
                'tunjangan_spd' =>number_format($tunjangan_spd),
                'pph21' =>number_format($pph21),
                'tunjangan_bersih' =>number_format($tunjangan_bersih),
                'komisaris' =>$jml_komisaris,
                'dirut' =>$jml_dirut,
                'direktur' =>$jml_direktur,
                'gm' =>$jml_gm,
                'manager' =>$jml_manager,
                'spv' =>$jml_spv,
                'staff' =>$jml_staff,
                'satpam' =>$jml_satpam,
                'pengemudi' =>$jml_pengemudi,
                'pramubakti' =>$jml_pramubakti,

            );
            }            
        }

        return array('rows' => $rows, 'total' => $total);
    }


    public function data_table_cetak() {
        // Filtering
        $condition = '';
        $condition_jml = array(); 
        $nik_s = $this->session->userdata('nik_session');
        $txtnik = $this->input->post('txtnik');
        $txtnik =  str_replace("'","''",$txtnik);
        $explode_nik = explode(' - ', $txtnik);

        $select_nama = $this->input->post('select_nama');
        $select_wilayah = $this->input->post('select_cabang');
        $select_cabang_pengguna = $this->input->post('select_cabang_pengguna');
        $select_cabang_penempatan = $this->input->post('select_cabang_penempatan');
        $select_jabatan = $this->input->post('select_jabatan');



        $periode_tahun = $this->input->post('periode_tahun');


        if (!empty($txtnik)){
        
            $condition .= 'and LOWER(a.nik) LIKE ' . " '%" . strtolower($explode_nik[0]) . "%' or a.nik like '%" . strtolower($explode_nik[0]) . "%' ";
        }
        if (!empty($select_nama)){
            $condition .='and LOWER(a.nama) LIKE ' . " '%" . strtolower($select_nama) . "%' ";

            }
        if (!empty($select_wilayah)){
            $condition .=" and b.kd_wilayah='$select_wilayah'";
            }
        if (!empty($select_cabang_pengguna)){
            $condition .=" and b.kd_cabang='$select_cabang_pengguna'";
            }
        if (!empty($select_cabang_penempatan)){
            $condition .=" and b.kd_cabang_penempatan='$select_cabang_penempatan'";
                     
            }
        if (!empty($select_jabatan)){
            $condition .=" and b.kd_jabatan='$select_jabatan'";

            }
                    

   
  


  


//print_Debug($condition_tiga);
 
        $data_all = $this->data_hitung_all($condition);
        $total = $data_all;
        // List Data
        //$this->db->limit($this->limit, $this->offset);
        // List Data

        //$this->db->order_by('jml', 'desc');
        $data = $this->data($condition,$this->limit,$this->offset);
        $rows = array();

        $idx = 0;

        foreach ($data as $index => $value) {
            $idx++;
           
            $kd = $value->kd;
            $nm = $value->nm;          
           // print_debug($condition);
        if($periode_tahun==''){
        $periode_tahun = date('Y');            
        }else{
          $periode_tahun=$periode_tahun;  
        }

        if (!empty($periode_tahun)){
            $condition_jml["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            $condition_kom["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            $condition_dirut["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            $condition_dir["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            $condition_gm["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            $condition_mg["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            $condition_spv["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            $condition_staff["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            $condition_satpam["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            $condition_pengemudi["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            $condition_pramubakti["to_char(a.add_tgl,'yyyy')"] = $periode_tahun;
            }
            
            $condition_jml["to_char(a.add_tgl,'mm')"] = $kd;
            $condition_kom["to_char(a.add_tgl,'mm')"] = $kd;
            $condition_dirut["to_char(a.add_tgl,'mm')"] = $kd;
            $condition_dir["to_char(a.add_tgl,'mm')"] = $kd;
            $condition_gm["to_char(a.add_tgl,'mm')"] = $kd;
            $condition_mg["to_char(a.add_tgl,'mm')"] = $kd;
            $condition_spv["to_char(a.add_tgl,'mm')"] = $kd;
            $condition_staff["to_char(a.add_tgl,'mm')"] = $kd;
            $condition_satpam["to_char(a.add_tgl,'mm')"] = $kd;
            $condition_pengemudi["to_char(a.add_tgl,'mm')"] = $kd;
            $condition_pramubakti["to_char(a.add_tgl,'mm')"] = $kd;

                        
            $jml = $this->data2($condition_jml)->get();
           //
            foreach ($jml->result() as $values1) {
            $jml = $values1->jml;            
            $tunjangan_spd = $values1->tunjangan_spd_penyesuaian;          
            $pph21 = $values1->pph21;
            $tunjangan_bersih = $values1->tunjangan_bersih;        


           //
            $jmlx = 0;
            $komisaris = '(';
            $komisaris .= " a.kd_jabatan = '118' ";
            $komisaris .= " OR a.kd_jabatan = '119'";
            $komisaris .= ')';
            $condition_kom[$komisaris] = NULL;  

            $jml2 = $this->data2($condition_kom)->get();            
            foreach ($jml2->result() as $values2) {
            $jml_komisaris = $values2->jml;
            }

            $dirut = " a.kd_jabatan = '120' ";
            $condition_dirut[$dirut] = NULL;
            $jml2 = $this->data2($condition_dirut)->get();            
            foreach ($jml2->result() as $values2) {
            $jml_dirut = $values2->jml;
            }

            $direktur = " a.kd_jabatan = '123' ";
            $condition_dir[$direktur] = NULL;
            $jml2 = $this->data2($condition_dir)->get();            
            foreach ($jml2->result() as $values2) {
            $jml_direktur = $values2->jml;
            }

            $gm = " a.kd_jabatan = '124' ";
            $condition_gm[$gm] = NULL;
            $jml2 = $this->data2($condition_gm)->get();            
            foreach ($jml2->result() as $values2) {
            $jml_gm = $values2->jml;
            }



            $manager = '(';
            $manager .= " a.kd_jabatan = '125' ";
            $manager .= " OR a.kd_jabatan = '130'";
            $manager .= " OR a.kd_jabatan = '131'";
            $manager .= ')';
            $condition_mg[$manager] = NULL;
            $jml2 = $this->data2($condition_mg)->get();            
            foreach ($jml2->result() as $values2) {
            $jml_manager = $values2->jml;
            }

            $spv = '(';
            $spv .= " a.kd_jabatan = '132' ";
            $spv .= " OR a.kd_jabatan = '133'";
            $spv .= " OR a.kd_jabatan = '134'";
            $spv .= ')';
            $condition_spv[$spv] = NULL;
            $jml2 = $this->data2($condition_spv)->get();            
            foreach ($jml2->result() as $values2) {
            $jml_spv = $values2->jml;
            }



            $staff = '(';
            $staff .= " a.kd_jabatan = '135' ";
            $staff .= " OR a.kd_jabatan = '136'";
            $staff .= " OR a.kd_jabatan = '137'";
            $staff .= " OR a.kd_jabatan = '138'";
            $staff .= " OR a.kd_jabatan = '165'";
            $staff .= " OR a.kd_jabatan = '166'";
            $staff .= " OR a.kd_jabatan = '107'";
            $staff .= ')';
            $condition_staff[$staff] = NULL;            
            $jml2 = $this->data2($condition_staff)->get();            
            foreach ($jml2->result() as $values2) {
            $jml_staff = $values2->jml;
            }

            $satpam = '(';
            $satpam .= " a.kd_jabatan = '103' ";
            $satpam .= " OR a.kd_jabatan = '159'";
            $satpam .= ')';
            $condition_satpam[$satpam] = NULL; 
            $jml2 = $this->data2($condition_satpam)->get();            
            foreach ($jml2->result() as $values2) {
            $jml_satpam = $values2->jml;
            }
                        
            $pengemudi = '(';
            $pengemudi .= " a.kd_jabatan = '101' ";
            $pengemudi .= " OR a.kd_jabatan = '115'";
            $pengemudi .= " OR a.kd_jabatan = '112'"; 
            $pengemudi .= ')';
            $condition_pengemudi[$pengemudi] = NULL;

            $jml2 = $this->data2($condition_pengemudi)->get();            
            foreach ($jml2->result() as $values2) {
            $jml_pengemudi = $values2->jml;
            }

            $pramubakti = " a.kd_jabatan = '102' ";
            $condition_pramubakti[$pramubakti] = NULL;  
            $jml2 = $this->data2($condition_pramubakti)->get();            
            foreach ($jml2->result() as $values2) {
            $jml_pramubakti = $values2->jml;
            }            

            //print_debug($condition_pramubakti);            
            $rows[] = array(
                'primary_key' => $idx,
                'nm' =>  $nm ,
                'jml' =>$jml,
                'tunjangan_spd' =>$tunjangan_spd,
                'pph21' =>$pph21,
                'tunjangan_bersih' =>$tunjangan_bersih,
                'komisaris' =>$jml_komisaris,
                'dirut' =>$jml_dirut,
                'direktur' =>$jml_direktur,
                'gm' =>$jml_gm,
                'manager' =>$jml_manager,
                'spv' =>$jml_spv,
                'staff' =>$jml_staff,
                'satpam' =>$jml_satpam,
                'pengemudi' =>$jml_pengemudi,
                'pramubakti' =>$jml_pramubakti,

            );
            }            
        }

        return array('rows' => $rows, 'total' => $total);
    }
    
    public function data_table_laporan() {
        // Filtering
        $condition = array();
        $condition_backup = array();
        $nik_s = $this->session->userdata('nik_session');
        $txtnik = $this->input->post('txtnik');
        $txtnik =  str_replace("'","''",$txtnik);
        $explode_nik = explode(' - ', $txtnik);

        $select_nama = $this->input->post('select_nama');
        $select_wilayah = $this->input->post('select_cabang');
        $select_cabang_pengguna = $this->input->post('select_cabang_pengguna');
        $select_cabang_penempatan = $this->input->post('select_cabang_penempatan');
        $select_jabatan = $this->input->post('select_jabatan');
        $select_bulan = $this->input->post('periode_bulan');
        $select_tahun = $this->input->post('periode_tahun');

        if (!empty($txtnik))
            $condition['LOWER(a.nik) LIKE ' . " '%" . strtolower($explode_nik[0]) . "%' "] = null;
        if (!empty($select_nama))
            $condition['LOWER(a.nama) LIKE ' . " '%" . strtolower($select_nama) . "%' "] = null;
        if (!empty($select_wilayah))
            $condition['a.kd_pengguna_backup'] = $select_wilayah;
        if (!empty($select_cabang_pengguna))
            $condition['a.kd_cabang_backup'] = $select_cabang_pengguna;
        if (!empty($select_cabang_penempatan))
            $condition['a.kd_cabang_penempatan_backup'] = $select_cabang_penempatan;
        if (!empty($select_jabatan))
            $condition['a.kd_jabatan_backup'] = $select_jabatan;
        
        $condition["a.niks<>''"] = null;
        $condition["a.keterangan<>''"] = null;
  
       $total = 0;//$this->data($condition);

        // List Data
        $this->db->limit($this->limit, $this->offset);
        
        $this->db->order_by('jml', 'desc');
        $data = $this->data($condition)->get();
        $rows = array();

        $idx = 0;


        foreach ($data->result() as $value) {
            $idx++;
         
            $kode = $value->niks;
       print_debug($kode);     

                                              
            $condition_backup['a.nik'] = $kode;
  
                       
            $data_profil = $this->get_data_simple($condition_backup)->get();
           
            foreach ($data_profil->result() as $values1) {
            $nama = $values1->nama;  
            $pengguna = $values1->kd_wilayah;
            $cabang = $values1->kd_cabang;
            $penempatan = $values1->kd_cabang_penempatan;
            $jabatan = $values1->kd_jabatan;


            $jabatan = $this->db->query("select nama_jabatan from hr_ref_jabatan where kd_jabatan='$jabatan'");  
            $jabatan_backup=$jabatan->row()->nama_jabatan;
              
            $pengguna = $this->db->query("select nama_pengguna from hr_pengguna where kd_pengguna='$pengguna'");  
            $pengguna_backup=$pengguna->row()->nama_pengguna;
           // print_Debug($pengguna_backup);

            $kd_cabang = $this->db->query("select nama_cabang from hr_ref_cabang where kd_cabang='$cabang'");  
            $kd_cabang_backup=$kd_cabang->row()->nama_cabang;


            $kd_cabang_penempatan = $this->db->query("select nama_cabang_penempatan from hr_ref_cabang_penempatan where kd_cabang_penempatan='$penempatan'");  
            $kd_cabang_penempatan_backup=$kd_cabang_penempatan->row()->nama_cabang_penempatan;

            $lokasi_kerja = '<b>Pengguna :</b><br>' . $pengguna_backup . '<br>';
            $lokasi_kerja .= '<b>Kantor Cabang :</b><br>' . $kd_cabang_backup . '<br>';
            $lokasi_kerja .=!empty($value->nama_cabang_penempatan) ? '<b>Penempatan :</b><br>' .$kd_cabang_penempatan_backup . '<br>' : '';
            $lokasi_kerja .= '<b>Jabatan :</b><br>' . $jabatan_backup . '<br>';
            
            $status = $values1->status_aktif;
            if ($status == 'f') {
                $colour = '#FF0000';
            } else {
                $colour = 'black';
            }
            
                      
            }           

            
            $rows[] = array(
                'primary_key' => $kode,
                'nik' => '<font color=' . $colour . '>' . $value->niks . '</font>',
                'nama' =>'<font color=' . $colour . '>' . $nama . '</font>',
                'pengguna' =>'<font color=' . $colour . '>' . $pengguna_backup . '</font>',
                'cabang' =>'<font color=' . $colour . '>' . $kd_cabang_backup . '</font>',
                'penempatan' =>'<font color=' . $colour . '>' . $kd_cabang_penempatan_backup . '</font>',
                'jabatan' =>'<font color=' . $colour . '>' . $jabatan_backup . '</font>',
                'jml' => '<font color=' . $colour . '>' . $value->jml . '</font>',
                
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }



    public function get_detail($condition = array()) {
        $this->db->from($this->table5);
        $this->db->where_condition($condition);
        return $this->db;
    }

    public function create($kode, $data) {

        $this->db->trans_begin();

        $this->db->insert($this->table, $data);
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }


    public function delete($id,$nik,$bln,$thn) {
            
        //if ($this->is_sdm == false) {
          //  print_debug($id);
            $this->db->delete($this->table, array('tagihan_pegawai_id' => $id));
            return $this->db->delete($this->table7, array('nik' => $nik,'periode_bulan' => $bln,'periode_tahun' => $thn));     
             
        //}
    }


    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('tagihan_pegawai_id' => $id));
    }


     public function data_table_report() {
          $condition = array();

        $nik_s = $this->session->userdata('nik_session');
        $txtnik = $this->input->post('txtnik');
        $txtnik =  str_replace("'","''",$txtnik);
        $explode_nik = explode(' - ', $txtnik);

        $select_nama = $this->input->post('select_nama');
        $select_wilayah = $this->input->post('select_cabang');
        $select_cabang_pengguna = $this->input->post('select_cabangselect_cabang_pengguna');
        $select_cabang_penempatan = $this->input->post('select_cabang_penempatan');
        $select_jabatan = $this->input->post('select_jabatan');
        $select_komponen = $this->input->post('select_komponen');

        if (!empty($txtnik))
            $condition['LOWER(a.nik) LIKE ' . " '%" . strtolower($explode_nik[0]) . "%' "] = null;
        if (!empty($select_nama))
            $condition['LOWER(b.nama) LIKE ' . " '%" . strtolower($select_nama) . "%' "] = null;
        if (!empty($select_wilayah))
            $condition['b.kd_wilayah'] = $select_wilayah;
        if (!empty($select_cabang))
            $condition['b.kd_cabang'] = $select_cabang;            
        if (!empty($select_cabang_penempatan))
            $condition['b.kd_cabang_penempatan'] = $select_cabang_penempatan;
        if (!empty($select_jabatan))
            $condition['b.kd_jabatan'] = $select_jabatan;

        
      
        $total = $this->data($condition)->count_all_results('', 'a.nik');

        // List Data
        $this->db->limit($this->limit, $this->offset);
        //$this->db->order_by("a,nik, 'asc',a.periode_tahun, a.periode_bulan");
        $this->db->order_by('a.periode_taghun, a.periode_bulan,a.nik', 'asc');
        $data = $this->data($condition)->get();
        $rows = array();

        $idx = 0;

        foreach ($data->result() as $value) {
            $idx++;
            $id = str_replace(' ', '-', $value->nik);
            $kode = $value->tagihan_pegawai_id;

            $action = '';
            $action .= anchor(null, '<i class="icon-zoom-in"></i>', array('id' => 'button-detail-gaji-' . $idx, 'class' => 'btn transparant btn-tooltip btn-small', 'title' => 'Lihat History', 'onclick' => 'drildown(this.id)', 'rel' => $kode, 'parent' => 'mytable', 'data-source' => base_url('tagihan/detail/' . $kode))) . ' ';
            $action .= anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('tagihan/edit/' . $kode))) . ' ';      
            $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn transparant', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('tagihan/delete/' . $kode)));

            $lokasi_kerja = '<b>Pengguna :</b><br>' . $value->nama_pengguna . '<br>';
            $lokasi_kerja .= '<b>KC :</b><br>' . $value->nama_cabang . '<br>';
            $lokasi_kerja .=!empty($value->nama_penempatan) ? '<b>KCP :</b><br>' . $value->nama_penempatan . '<br>' : '';
            
            $condition['a.nik'] = $value->nik;
            $condition['a.kd_komponen'] = $select_komponen;
            $condition['a.periode_bulan'] = '01';
            $condition['a.periode_tahun'] = $value->periode_tahun;
                        
            $data_jan = $this->data2($condition)->get();
            $jan = 0;
            foreach ($data_jan->result() as $values1) {
            $jan = $values1->sub_total;            
            }

            $condition['a.nik'] = $value->nik;
            $condition['a.kd_komponen'] = $select_komponen;
            $condition['a.periode_bulan'] = '02';
            $condition['a.periode_tahun'] = $value->periode_tahun;
            
            $data_feb = $this->data2($condition)->get();
            $feb = 0;
            foreach ($data_feb->result() as $values2) {
            $feb = $values2->sub_total;            
            }

            $condition['a.nik'] = $value->nik;
            $condition['a.kd_komponen'] = $select_komponen;
            $condition['a.periode_bulan'] = '03';
            $condition['a.periode_tahun'] = $value->periode_tahun;

            $data_mar = $this->data2($condition)->get();
            $mar = 0;
            foreach ($data_mar->result() as $values3) {
            $mar = $values3->sub_total;            
            }
            
            $condition['a.nik'] = $value->nik;
            $condition['a.kd_komponen'] = $select_komponen;
            $condition['a.periode_bulan'] = '04';
            $condition['a.periode_tahun'] = $value->periode_tahun;

            $data_apr = $this->data2($condition)->get();
            $apr = 0;
            foreach ($data_apr->result() as $values4) {
            $apr = $values4->sub_total;            
            }
            
            $condition['a.nik'] = $value->nik;
            $condition['a.kd_komponen'] = $select_komponen;
            $condition['a.periode_bulan'] = '05';
            $condition['a.periode_tahun'] = $value->periode_tahun;

            $data_mei = $this->data2($condition)->get();
            $mei = 0;
            foreach ($data_mei->result() as $values5) {
            $mei = $values5->sub_total;            
            }

            $condition['a.nik'] = $value->nik;
            $condition['a.kd_komponen'] = $select_komponen;
            $condition['a.periode_bulan'] = '06';
            $condition['a.periode_tahun'] = $value->periode_tahun;

            $data_jun = $this->data2($condition)->get();
            $juni = 0;
            foreach ($data_jun->result() as $values6) {
            $juni = $values6->sub_total;            
            }            
            
            $condition['a.nik'] = $value->nik;
            $condition['a.kd_komponen'] = $select_komponen;
            $condition['a.periode_bulan'] = '07';
            $condition['a.periode_tahun'] = $value->periode_tahun;

            $data_juli = $this->data2($condition)->get();
            $juli = 0;
            foreach ($data_juli->result() as $values7) {
            $juli = $values7->sub_total;            
            }

            $condition['a.nik'] = $value->nik;
            $condition['a.kd_komponen'] = $select_komponen;
            $condition['a.periode_bulan'] = '08';
            $condition['a.periode_tahun'] = $value->periode_tahun;

            $data_ags = $this->data2($condition)->get();
            $ags = 0;
            foreach ($data_ags->result() as $values8) {
            $ags = $values8->sub_total;            
            }

            $condition['a.nik'] = $value->nik;
            $condition['a.kd_komponen'] = $select_komponen;
            $condition['a.periode_bulan'] = '09';
            $condition['a.periode_tahun'] = $value->periode_tahun;

            $data_sept = $this->data2($condition)->get();
            $sept = 0;
            foreach ($data_sept->result() as $values9) {
            $sept = $values9->sub_total;            
            } 

            $condition['a.nik'] = $value->nik;
            $condition['a.kd_komponen'] = $select_komponen;
            $condition['a.periode_bulan'] = '10';
            $condition['a.periode_tahun'] = $value->periode_tahun;

            $data_okt = $this->data2($condition)->get();
            $okt = 0;
            foreach ($data_okt->result() as $values10) {
            $okt = $values10->sub_total;            
            } 
 
            $condition['a.nik'] = $value->nik;
            $condition['a.kd_komponen'] = $select_komponen;
            $condition['a.periode_bulan'] = '11';
            $condition['a.periode_tahun'] = $value->periode_tahun;

            $data_nov = $this->data2($condition)->get();
            $nov = 0;
            foreach ($data_nov->result() as $values11) {
            $nov = $values11->sub_total;            
            }

            $condition['a.nik'] = $value->nik;
            $condition['a.kd_komponen'] = $select_komponen;
            $condition['a.periode_bulan'] = '12';
            $condition['a.periode_tahun'] = $value->periode_tahun;

            $data_des = $this->data2($condition)->get();
            $des = 0;
            foreach ($data_des->result() as $values12) {
            $des = $values12->sub_total;            
            }     
            
                                                     
            
            $total = $jan+$feb+$mar+$apr+$mei+$juni+$juli+$ags+$sept+$okt+$nov+$des;
            
            
            
            

            
            $rows[] = array(
                'primary_key' => $kode,
                'nik' => $value->nik,
                'nama' => $value->nama,
                'kd_jabatan' => $value->nama_jabatan,
                'kd_cabang' => $lokasi_kerja,
                'jan' => number_format($jan),
                'feb' => number_format($feb),
                'mar' => number_format($mar),
                'apr' => number_format($apr),
                'mei' => number_format($mei),
                'juni' => number_format($juni),
                'juli' => number_format($juli),
                'ags' => number_format($ags),
                'sept' => number_format($sept),
                'okt' => number_format($okt),
                'nov' => number_format($nov),
                'des' => number_format($des),
                'total' => number_format($total)
                
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }   

}

?>