<?php


/* Write code with sleepy eyes -_-"
 */
class laporan_absensi_pegawai_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_pot_absen';
    private $table2 = 'hr_pegawai';
    private $table3 = 'hr_pegawai_detail';
  
        
//    public function data($condition = array(), $distinct = true) {
//        $this->db->select("a.*", FALSE);
//        $this->db->from($this->table . ' a');
//        $this->db->where_condition($condition);
//        return $this->db;
//    }
//
    public function data($condition_dua = '',$condition_tiga = '', $limit = 0, $offset = 0, $distinct = true){
        $limitdata = '';

        if ($condition_dua != '') {
            $condition_dua = $condition_dua;
        }

        if ($condition_tiga != '') {
            $condition_tiga = $condition_tiga;
        }
	
        if ($limit > 0) {
            $limitdata = 'LIMIT '.$limit .' OFFSET '. $offset;
        }
    

        $dis = '';
        if ($distinct)
            $dis = 'DISTINCT ON (a.niks) ';
            $dis2 = 'DISTINCT ON (a.nik) ';
        
        //print_debug($condition_dua);    
        $query = "
        select * from (
        select  * from hr_pot_absen a LEFT JOIN hr_pegawai b on a.niks=b.nik
        left join hr_leave_management c on a.kd_leave=c.kd_leave
        where keterangan <>'' $condition_dua
        UNION
        select * from hr_pot_absen a LEFT JOIN hr_pegawai b on a.nik=b.nik
        left join hr_leave_management c on a.kd_leave=c.kd_leave
        where keterangan is NULL $condition_tiga ) ss ORDER BY ref_absen_id $limitdata" ;
        $q = $this->db->query($query);
    

        return $q->result();
    }


    public function data_hitung_all($condition_dua = '',$condition_tiga = '', $limit = 0, $offset = 0) {
        


        $query = "
        select count(*) as total from (
        select  * from hr_pot_absen a LEFT JOIN hr_pegawai b on a.niks=b.nik
        where keterangan <>'' $condition_dua
        UNION
        select * from hr_pot_absen a LEFT JOIN hr_pegawai b on a.nik=b.nik
        where keterangan is NULL $condition_tiga) total";
        $q = $this->db->query($query);


        //print_debug($condition);
        return $q->row()->total;

    }


    public function data2($condition = array(), $distinct = true) {
        $this->db->select("count(*) as jml", FALSE);
        $this->db->from($this->table . ' a');       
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
        $condition_dua = '';
        $condition_tiga = '';
        $condition_backup = array();
        $condition_leave = array();
        $condition_potongan = array(); 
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


        if (!empty($txtnik)){
            $condition_dua .= "and a.niks = '$explode_nik[0]'";
            $condition_tiga .= "and a.nik = '$explode_nik[0]'";
            //$condition .= 'and LOWER(a.niks) LIKE ' . " '%" . strtolower($explode_nik[0]) . "% ' ";
            $condition .= 'and LOWER(a.niks) LIKE ' . " '%" . strtolower($explode_nik[0]) . "%' or a.nik like '%" . strtolower($explode_nik[0]) . "%' ";
        }
        if (!empty($select_nama)){
            $condition .='and LOWER(a.nama) LIKE ' . " '%" . strtolower($select_nama) . "%' ";
            $condition_dua .='and LOWER(a.nama) LIKE ' . " '%" . strtolower($select_nama) . "%' ";
            $condition_tiga .='and LOWER(a.nama) LIKE ' . " '%" . strtolower($select_nama) . "%' ";
            }
        if (!empty($select_wilayah)){
            $condition .=" and b.kd_wilayah='$select_wilayah'";
            $condition_dua .=" and b.kd_wilayah='$select_wilayah'";
            $condition_tiga .=" and b.kd_wilayah='$select_wilayah'";
            }
        if (!empty($select_cabang_pengguna)){
            $condition .=" and b.kd_cabang='$select_cabang_pengguna'";
            $condition_dua .=" and b.kd_cabang='$select_cabang_pengguna'";
            $condition_tiga .=" and b.kd_cabang='$select_cabang_pengguna'";
            }
        if (!empty($select_cabang_penempatan)){
            $condition .=" and b.kd_cabang_penempatan='$select_cabang_penempatan'";
            $condition_dua .=" and b.kd_cabang_penempatan='$select_cabang_penempatan'";
            $condition_tiga .=" and b.kd_cabang_penempatan='$select_cabang_penempatan'";            
            }
        if (!empty($select_jabatan)){
            $condition .=" and b.kd_jabatan='$select_jabatan'";
            $condition_dua .=" and b.kd_jabatan='$select_jabatan'";                    
            $condition_tiga .=" and b.kd_jabatan='$select_jabatan'";
            }
                    

        //$condition .=" and b.status_aktif= 't'";
        //$condition_dua .=" and b.status_aktif= 't'";        
        //$condition_tiga .=" and b.status_aktif= 't'";       

        $condition .= " and (a.kd_leave = '6' OR a.kd_leave = '7' OR a.kd_leave = '8' OR a.kd_leave = '9' OR a.kd_leave = '10'  OR a.kd_leave = '10')";
        $condition_dua .= " and (a.kd_leave = '6' OR a.kd_leave = '7' OR a.kd_leave = '8' OR a.kd_leave = '9' OR a.kd_leave = '10' )";
        $condition_tiga .= " and (a.kd_leave = '6' OR a.kd_leave = '7' OR a.kd_leave = '8' OR a.kd_leave = '9' OR a.kd_leave = '10' )";


        if (!empty($select_bulan)) {
            $condition .= " and a.bulan_pot_gaji ='$select_bulan'";
            $condition_dua .= " and a.bulan_pot_gaji ='$select_bulan'";
            $condition_tiga .= " and a.bulan_pot_gaji ='$select_bulan'";
            //$condition['a.add_tgl >= '] = hgenerator::switch_tanggal($range1);
            $condition_leave['a.bulan_pot_gaji = '] = $select_bulan;
            $condition_potongan['a.bulan_pot_gaji = '] = $select_bulan;


        }
        if (!empty($select_tahun)) {
            $condition .= " and a.tahun_pot_gaji ='$select_tahun'";
            $condition_dua .= " and a.tahun_pot_gaji ='$select_tahun'";
            $condition_tiga .= " and a.tahun_pot_gaji ='$select_tahun'";   
            //$condition['a.add_tgl <= '] = date('Y-m-d', strtotime(hgenerator::switch_tanggal($range2))); 
            $condition_leave['a.tahun_pot_gaji'] = $select_tahun; 
            $condition_potongan['a.tahun_pot_gaji'] = $select_tahun;           
        }

//print_Debug($condition_tiga);
 
        $data_all = $this->data_hitung_all($condition_dua,$condition_tiga,null,null);
        $total = $data_all;
        // List Data
        //$this->db->limit($this->limit, $this->offset);
        
        //$this->db->order_by('jml', 'desc');
        $data = $this->data($condition_dua,$condition_tiga,$this->limit,$this->offset);
        $rows = array();

        $idx = 0;

        foreach ($data as $index => $value) {
            $idx++;
           
            $niks = $value->niks;
            $nik = $value->nik;        
            $keterangan = $value->keterangan; 
            $select_bulan = $value->bulan_pot_gaji; 
            //print_debug($select_bulan);
            $bulan = hgenerator::bulancaps_options(trim($select_bulan));  
            $tahun = $value->tahun_pot_gaji;            
            
            if($keterangan<>''){
            $condition_backup['a.nik'] = $niks;
            $nik = $niks;    
            }else{
            $condition_backup['a.nik'] = $nik;
            $nik = $nik;    
            }                                            
            
  
                       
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
                //'primary_key' => $kode,
                'nik' => '<font color=' . $colour . '>' . $nik . '</font>',
                'nama' =>'<font color=' . $colour . '>' . $nama . '</font>',
                'nama_jabatan' => $jabatan_backup,
                'lokasi' =>'<font color=' . $colour . '>' . $lokasi_kerja . '</font>',
                'tanggal_absen' => hgenerator::switch_tanggal($value->tanggal_absen, 1),
                'nama_leave' => $value->nama_leave,  
                'periode_potongan' => $bulan .' '.$tahun,

                
            );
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