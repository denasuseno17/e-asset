<?php


/* Write code with sleepy eyes -_-"
 */
class laporan_backup_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_pot_absen';
    private $table2 = 'hr_pegawai';
    private $table3 = 'hr_pengguna';
    private $table4 = 'hr_biaya_transport_backup'; 
        
    public function data($condition = array(), $distinct = true) {
        $this->db->select("a.kd_pengguna,a.nama_pengguna,a.is_active", FALSE);
        $this->db->from($this->table3 . ' a');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function data2($condition = array(), $distinct = true) {
        $this->db->select("sum(nominal) as nilai", FALSE);
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', 'a.nik = b.nik', 'left');
        
        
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
        $condition = array();
        $condition_pengguna = array();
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

        $range1 = $this->input->post('range1');
        $range2 = $this->input->post('range2');

        if (!empty($select_wilayah)){
        $condition_pengguna['a.kd_pengguna'] = $select_wilayah;
        }
            
            
        
        $condition_pengguna["a.is_active"] = 't';
       // $condition["a.is_active='t'"] = null;
     
        $total = $this->data($condition_pengguna)->count_all_results('', 'a.kd_pengguna');

        // List Data
        $this->db->limit($this->limit, $this->offset);
        //$this->db->order_by("a,nik, 'asc',a.periode_tahun, a.periode_bulan");
        $this->db->order_by('a.kd_pengguna', 'asc');
        $data = $this->data($condition_pengguna)->get();
        $rows = array();

        $idx = 0;

        foreach ($data->result() as $value) {
            $idx++;
         
            $kode = $value->kd_pengguna;




        if (!empty($select_bulan)){
            $condition["to_char(a.add_tgl,'mm')"] = $select_bulan;
            }
        if (!empty($select_tahun)){
            $condition["to_char(a.add_tgl,'yyyy')"] = $select_tahun;  
            }


        if (!empty($range1)) {
            $range1 = hgenerator::switch_tanggal($this->input->post('range1'));

            $explode_tgl1 = explode('-', $range1);
            //print_debug($explode_tgl1);
            $explode_bln1 = $explode_tgl1[1];
            $explode_thn1 = $explode_tgl1[0];
            $explode_tgl1 = $explode_tgl1[2];
            $condition['a.add_tgl >= '] = $range1;
        }
        if (!empty($range2)) {
            $range2 = hgenerator::switch_tanggal($this->input->post('range2'));
            $explode_tgl2 = explode('-', $range2);
            $explode_bln2 = $explode_tgl2[1];
            $explode_thn2 = $explode_tgl2[0];
            $explode_tgl2 = $explode_tgl2[2];

            $condition['a.add_tgl <= '] = date('Y-m-d', strtotime(hgenerator::switch_tanggal($range2)));
        }

    

      
           
            $condition['a.kd_pengguna_backup'] = $value->kd_pengguna;
            $condition["a.keterangan<>''"] = null;
            //print_debug($condition);
                        
            $data_backup = $this->data2($condition)->get();
            $backup = 0;
            foreach ($data_backup->result() as $values1) {
            $backup = $values1->nilai;            
            }


            $data_transport = $this->data3($condition)->get();
            $transport = 0;
            foreach ($data_transport->result() as $values2) {
            $transport = $values2->nilai;            
            }            
                                                     
            
          
            
            

            
            $rows[] = array(
                'primary_key' => $kode,
                'nama_pengguna' => $value->nama_pengguna,
                'total' => number_format($backup),
                'transport' => number_format($transport)
                
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }
    
    public function data_table_laporan() {
        // Filtering
        $condition = array();

        $nik_s = $this->session->userdata('nik_session');
        $txtnik = $this->input->post('txtnik');
        $txtnik =  str_replace("'","''",$txtnik);
        $explode_nik = explode(' - ', $txtnik);

        $select_nama = $this->input->post('select_nama');
        $select_cabang = $this->input->post('select_cabang');
        $select_jabatan = $this->input->post('select_jabatan');
        $select_bulan = $this->input->post('periode_bulan');
        $select_tahun = $this->input->post('periode_tahun');

        if (!empty($txtnik))
            $condition['LOWER(a.nik) LIKE ' . " '%" . strtolower($explode_nik[0]) . "%' "] = null;
        if (!empty($select_nama))
            $condition['LOWER(b.nama) LIKE ' . " '%" . strtolower($select_nama) . "%' "] = null;
        if (!empty($select_cabang))
            $condition['a.kd_cabang'] = $select_cabang;
        if (!empty($select_jabatan))
            $condition['a.kd_jabatan'] = $select_jabatan;
        if (!empty($select_bulan))
            $condition['a.periode_bulan'] = $select_bulan;
        if (!empty($select_tahun))
            $condition['a.periode_tahun'] = $select_tahun;
        

        $data = $this->data($condition)->get();
  
        $rows = array();


        foreach ($data->result() as $value) {
            $rows[] = array(
                'primary_key' => $index,
                'nomor' => $index,
                'nama' => $value->nama,
                'nama_cabang' => $value->nama_pengguna,
                'nama_jabatan' => $value->nama_jabatan,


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