<?php


/* Write code with sleepy eyes -_-"
 */
class lembur_spj_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $table = 'hr_pinbuk_lembur';
    private $table2 = 'hr_pegawai';
    private $table4 = 'hr_pengguna';
    private $table5 = 'hr_ref_jabatan';
    private $table6 = 'hr_ref_cabang_penempatan';
    private $table8 = 'view_report_gaji_1';
    private $table7 = 'hr_pinbuk_lembur_detail';
    private $table9 = 'hr_ref_cabang';
        
    public function data($condition = array(), $distinct = true) {
        $this->db->select("a.nik, a.kd_cabang,a.kd_cabang_pengguna,a.kd_cabang_penempatan, a.kd_jabatan,
                 d.nama_pengguna, b.nama, e.nama_jabatan, b.status_aktif,
                ,f.nama_cabang,g.nama_cabang_penempatan", FALSE);
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', 'a.nik = b.nik', 'left');
        $this->db->join($this->table4 . ' d', 'a.kd_cabang = d.kd_pengguna', 'left');
        $this->db->join($this->table5 . ' e', 'a.kd_jabatan = e.kd_jabatan', 'left');
        $this->db->join($this->table9 . ' f', 'a.kd_cabang_pengguna = f.kd_cabang', 'left');
        $this->db->join($this->table6 . ' g', 'a.kd_cabang_penempatan = g.kd_cabang_penempatan', 'left');
        $this->db->where_condition($condition);
        $this->db->group_by('a.nik, a.kd_cabang,a.kd_cabang_pengguna,a.kd_cabang_penempatan, a.kd_jabatan,
                 d.nama_pengguna, b.nama, e.nama_jabatan, b.status_aktif,
                ,f.nama_cabang,g.nama_cabang_penempatan');
        return $this->db;
    }

    public function data2($condition = array(), $distinct = true) {
        $this->db->select("a.*,to_char(a.mulai_tanggal,'mm') as bln,to_char(a.mulai_tanggal,'yyyy') as thn", FALSE);
        $this->db->from($this->table . ' a');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function data_laporan($condition = array(), $distinct = true) {
        $this->db->select("a.*,to_char(a.mulai_tanggal,'mm') as bln,to_char(a.mulai_tanggal,'yyyy') as thn,b.", FALSE);
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', 'a.nik = b.nik', 'left');
        $this->db->where_condition($condition);

        return $this->db;
    }


    public function data3($condition = array(), $distinct = true) {
        $this->db->select("sub_total", FALSE);
        $this->db->from($this->table7 . ' a');
        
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
        $condition['a.nik'] = $kode;
        $this->data($condition, $distinct);
        return $this->db->get();
    }

    public function get_by_id_detail($id) {
        $kode = str_replace('-', ' ', $id);
        $condition['a.nik'] = $kode;
        $this->data($condition);
        return $this->db->get();
    }
    
    public function get_detail_view($nik,$mulai_tanggal,$sampai_tanggal) {        
        return $this->db->query("SELECT a.kd_komponen,b.nama_komponen,a.sub_total FROM hr_pinbuk_lembur_detail
        a left join hr_komponen_lembur b on a.kd_komponen=b.kd_komponen
         WHERE a.nik ='$nik' and a.mulai_tanggal >='$mulai_tanggal' and a.sampai_tanggal <='$sampai_tanggal'
        order by a.kd_komponen ")->result();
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

        $nik_s = $this->session->userdata('nik_session');
        $txtnik = $this->input->post('txtnik');
        $txtnik =  str_replace("'","''",$txtnik);
        $explode_nik = explode(' - ', $txtnik);

        $select_nama = $this->input->post('select_nama');
        $select_wilayah = $this->input->post('select_cabang');
        $select_cabang_pengguna = $this->input->post('select_cabang_pengguna');
        $select_cabang_penempatan = $this->input->post('select_cabang_penempatan');
        $select_jabatan = $this->input->post('select_jabatan');


        $range1 = $this->input->post('range1');
        $range2 = $this->input->post('range2');




        if (!empty($txtnik))
            $condition['LOWER(a.nik) LIKE ' . " '%" . strtolower($explode_nik[0]) . "%' "] = null;
        if (!empty($select_nama))
            $condition['LOWER(b.nama) LIKE ' . " '%" . strtolower($select_nama) . "%' "] = null;
        if (!empty($select_wilayah))
            $condition['a.kd_cabang'] = $select_wilayah;
        if (!empty($select_cabang_pengguna))
            $condition['a.kd_cabang_pengguna'] = $select_cabang_pengguna;            
        if (!empty($select_cabang_penempatan))
            $condition['a.kd_cabang_penempatan'] = $select_cabang_penempatan;



        

        if (!empty($select_jabatan))
            $condition['a.kd_jabatan'] = $select_jabatan;
        if (!empty($range1)) {
            $condition['a.mulai_tanggal >= '] = hgenerator::switch_tanggal($range1);
        }
        if (!empty($range2)) {
            $condition['a.sampai_tanggal <= '] = date('Y-m-d', strtotime(hgenerator::switch_tanggal($range2)));
        }

      
        $total = $this->data($condition)->count_all_results('', 'a.nik');

        // List Data
        $this->db->limit($this->limit, $this->offset);
        //$this->db->order_by("a,nik, 'asc',a.periode_tahun, a.periode_bulan");
        $this->db->order_by('a.nik', 'asc');
        $data = $this->data($condition)->get();
        $rows = array();

        $idx = 0;

        foreach ($data->result() as $value) {
            $idx++;
            $id = str_replace(' ', '-', $value->nik);
            $kode = $value->nik;

            $action = '';
            $action .= anchor(null, '<i class="icon-zoom-in"></i>', array('id' => 'button-detail-gaji-' . $idx, 'class' => 'btn transparant btn-tooltip btn-small', 'title' => 'Lihat History', 'onclick' => 'drildown(this.id)', 'rel' => $kode, 'parent' => 'mytable', 'data-source' => base_url('lembur_spj/detail/' . $kode))) . ' ';
            //$action .= anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('tagihan_lembur/edit/' . $kode))) . ' ';      
           // $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn transparant', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('tagihan_lembur/delete/' . $kode)));
            

            $rows[] = array(
                'primary_key' => $kode,
                'nik' => $value->nik,
                'nama' => $value->nama,
                'kd_pengguna' => $value->nama_pengguna,
                'kd_cabang' => $value->nama_cabang,
                'kd_cabang_penempatan' => $value->nama_cabang_penempatan,
                'kd_jabatan' => $value->nama_jabatan,

                'aksi' => '<div style="min-width:120px;">' . $action . '</div>'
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
            $this->db->delete($this->table, array('pinbuk_lembur_id' => $id));
            return $this->db->delete($this->table7, array('nik' => $nik,'periode_bulan' => $bln,'periode_tahun' => $thn));     
             
        //}
    }


    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('pinbuk_lembur_id' => $id));
    }


    public function data_table_biaya_lembur_spj() {
        // Filtering
        $condition = array();
        $id = $this->input->post('id');

        $condition['nik'] = $id;

        // Total Record
        $total = 0;

        // List Data
         $data = $this->data2($condition)->get();
        
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->pinbuk_lembur_id;
 
            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '01';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_jan = $this->data3($conditionx)->get();
            $jan_lembur = 0;
            foreach ($data_jan->result() as $values1) {
            $jan_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '01';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_jan = $this->data3($conditionx)->get();
            $jan_spj = 0;
            foreach ($data_jan->result() as $values1) {
            $jan_spj = $values1->sub_total;            
            }


            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '02';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_feb = $this->data3($conditionx)->get();
            $feb_lembur = 0;
            foreach ($data_feb->result() as $values1) {
            $feb_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '02';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_feb = $this->data3($conditionx)->get();
            $feb_spj = 0;
            foreach ($data_feb->result() as $values1) {
            $feb_spj = $values1->sub_total;            
            }


            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '03';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_mar = $this->data3($conditionx)->get();
            $mar_lembur = 0;
            foreach ($data_mar->result() as $values1) {
            $mar_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '03';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_mar = $this->data3($conditionx)->get();
            $mar_spj = 0;
            foreach ($data_mar->result() as $values1) {
            $mar_spj = $values1->sub_total;            
            } 
 
            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '04';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_apr = $this->data3($conditionx)->get();
            $apr_lembur = 0;
            foreach ($data_apr->result() as $values1) {
            $apr_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '04';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_apr = $this->data3($conditionx)->get();
            $apr_spj = 0;
            foreach ($data_apr->result() as $values1) {
            $apr_spj = $values1->sub_total;            
            }


            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '05';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_mei = $this->data3($conditionx)->get();
            $mei_lembur = 0;
            foreach ($data_mei->result() as $values1) {
            $mei_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '05';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_mei = $this->data3($conditionx)->get();
            $mei_spj = 0;
            foreach ($data_mei->result() as $values1) {
            $mei_spj = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '06';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_jun = $this->data3($conditionx)->get();
            $jun_lembur = 0;
            foreach ($data_jun->result() as $values1) {
            $jun_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '06';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_jun = $this->data3($conditionx)->get();
            $jun_spj = 0;
            foreach ($data_jun->result() as $values1) {
            $jun_spj = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '07';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_jul = $this->data3($conditionx)->get();
            $jul_lembur = 0;
            foreach ($data_jul->result() as $values1) {
            $jul_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '07';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_jul = $this->data3($conditionx)->get();
            $jul_spj = 0;
            foreach ($data_jul->result() as $values1) {
            $jul_spj = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '08';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_ags= $this->data3($conditionx)->get();
            $ags_lembur = 0;
            foreach ($data_ags->result() as $values1) {
            $ags_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '08';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_ags = $this->data3($conditionx)->get();
            $ags_spj = 0;
            foreach ($data_ags->result() as $values1) {
            $ags_spj = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '09';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_sep = $this->data3($conditionx)->get();
            $sep_lembur = 0;
            foreach ($data_sep->result() as $values1) {
            $sep_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '09';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_sep = $this->data3($conditionx)->get();
            $sep_spj = 0;
            foreach ($data_sep->result() as $values1) {
            $sep_spj = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '10';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_okt = $this->data3($conditionx)->get();
            $okt_lembur = 0;
            foreach ($data_okt->result() as $values1) {
            $okt_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '10';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_okt = $this->data3($conditionx)->get();
            $okt_spj = 0;
            foreach ($data_okt->result() as $values1) {
            $okt_spj = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '11';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_nov = $this->data3($conditionx)->get();
            $nov_lembur = 0;
            foreach ($data_nov->result() as $values1) {
            $nov_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '11';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_nov = $this->data3($conditionx)->get();
            $nov_spj = 0;
            foreach ($data_nov->result() as $values1) {
            $nov_spj = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '12';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_des = $this->data3($conditionx)->get();
            $des_lembur = 0;
            foreach ($data_des->result() as $values1) {
            $des_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '12';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_des = $this->data3($conditionx)->get();
            $des_spj = 0;
            foreach ($data_des->result() as $values1) {
            $des_spj = $values1->sub_total;            
            }

            
            $rows[] = array(
                'jan_lembur' => number_format($jan_lembur),
                'jan_spj' => number_format($jan_spj),
                'feb_lembur' => number_format($feb_lembur),
                'feb_spj' => number_format($feb_spj),
                'mar_lembur' => number_format($mar_lembur),
                'mar_spj' => number_format($mar_spj),
                'apr_lembur' => number_format($apr_lembur),
                'apr_spj' => number_format($apr_spj),
                'mei_lembur' => number_format($mei_lembur),
                'mei_spj' => number_format($mei_spj),
                'jun_lembur' => number_format($jun_lembur),
                'jun_spj' => number_format($jun_spj),
                'jul_lembur' => number_format($jul_lembur),
                'jul_spj' => number_format($jul_spj),
                'ags_lembur' => number_format($ags_lembur),
                'ags_spj' => number_format($ags_spj),
                'sep_lembur' => number_format($sep_lembur),
                'sep_spj' => number_format($sep_spj),
                'okt_lembur' => number_format($okt_lembur),
                'okt_spj' => number_format($okt_spj),
                'nov_lembur' => number_format($nov_lembur),
                'nov_spj' => number_format($nov_spj),
                'des_lembur' => number_format($des_lembur),
                'des_spj' => number_format($des_spj)




            );
        }

        return array('rows' => $rows, 'total' => $total);
    }


     public function data_table_report() {
        // Filtering
        $condition = array();
        $id = $this->input->post('id');

        //$condition['pinbuk_lembur_id'] = $id;

        // Total Record
        $total = 0;

        // List Data
         $data = $this->data($condition)->get();
        
        $rows = array();
        $idx=0;
        foreach ($data->result() as $value) {
            $idx++;
            $id = $value->pinbuk_lembur_id;
 
            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '01';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_jan = $this->data3($conditionx)->get();
            $jan_lembur = 0;
            foreach ($data_jan->result() as $values1) {
            $jan_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '01';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_jan = $this->data3($conditionx)->get();
            $jan_spj = 0;
            foreach ($data_jan->result() as $values1) {
            $jan_spj = $values1->sub_total;            
            }


            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '02';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_feb = $this->data3($conditionx)->get();
            $feb_lembur = 0;
            foreach ($data_feb->result() as $values1) {
            $feb_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '02';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_feb = $this->data3($conditionx)->get();
            $feb_spj = 0;
            foreach ($data_feb->result() as $values1) {
            $feb_spj = $values1->sub_total;            
            }


            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '03';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_mar = $this->data3($conditionx)->get();
            $mar_lembur = 0;
            foreach ($data_mar->result() as $values1) {
            $mar_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '03';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_mar = $this->data3($conditionx)->get();
            $mar_spj = 0;
            foreach ($data_mar->result() as $values1) {
            $mar_spj = $values1->sub_total;            
            } 
 
            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '04';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_apr = $this->data3($conditionx)->get();
            $apr_lembur = 0;
            foreach ($data_apr->result() as $values1) {
            $apr_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '04';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_apr = $this->data3($conditionx)->get();
            $apr_spj = 0;
            foreach ($data_apr->result() as $values1) {
            $apr_spj = $values1->sub_total;            
            }


            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '05';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_mei = $this->data3($conditionx)->get();
            $mei_lembur = 0;
            foreach ($data_mei->result() as $values1) {
            $mei_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '05';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_mei = $this->data3($conditionx)->get();
            $mei_spj = 0;
            foreach ($data_mei->result() as $values1) {
            $mei_spj = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '06';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_jun = $this->data3($conditionx)->get();
            $jun_lembur = 0;
            foreach ($data_jun->result() as $values1) {
            $jun_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '06';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_jun = $this->data3($conditionx)->get();
            $jun_spj = 0;
            foreach ($data_jun->result() as $values1) {
            $jun_spj = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '07';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_jul = $this->data3($conditionx)->get();
            $jul_lembur = 0;
            foreach ($data_jul->result() as $values1) {
            $jul_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '07';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_jul = $this->data3($conditionx)->get();
            $jul_spj = 0;
            foreach ($data_jul->result() as $values1) {
            $jul_spj = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '08';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_ags= $this->data3($conditionx)->get();
            $ags_lembur = 0;
            foreach ($data_ags->result() as $values1) {
            $ags_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '08';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_ags = $this->data3($conditionx)->get();
            $ags_spj = 0;
            foreach ($data_ags->result() as $values1) {
            $ags_spj = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '09';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_sep = $this->data3($conditionx)->get();
            $sep_lembur = 0;
            foreach ($data_sep->result() as $values1) {
            $sep_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '09';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_sep = $this->data3($conditionx)->get();
            $sep_spj = 0;
            foreach ($data_sep->result() as $values1) {
            $sep_spj = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '10';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_okt = $this->data3($conditionx)->get();
            $okt_lembur = 0;
            foreach ($data_okt->result() as $values1) {
            $okt_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '10';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_okt = $this->data3($conditionx)->get();
            $okt_spj = 0;
            foreach ($data_okt->result() as $values1) {
            $okt_spj = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '11';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_nov = $this->data3($conditionx)->get();
            $nov_lembur = 0;
            foreach ($data_nov->result() as $values1) {
            $nov_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '11';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_nov = $this->data3($conditionx)->get();
            $nov_spj = 0;
            foreach ($data_nov->result() as $values1) {
            $nov_spj = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '1';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '12';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_des = $this->data3($conditionx)->get();
            $des_lembur = 0;
            foreach ($data_des->result() as $values1) {
            $des_lembur = $values1->sub_total;            
            }

            $conditionx['a.nik'] = $value->nik;
            $conditionx['a.kd_komponen'] = '2';
            $conditionx["to_char(mulai_tanggal,'mm')"] = '12';
            $conditionx["to_char(mulai_tanggal,'yyyy')"] = $value->thn;
                        
            $data_des = $this->data3($conditionx)->get();
            $des_spj = 0;
            foreach ($data_des->result() as $values1) {
            $des_spj = $values1->sub_total;            
            }

            
            $rows[] = array(
                'nomor' => $idx ,
                'nik' => $value->nik,
                'nama' => $value->nama,
                'nama_cabang_penempatan' => $value->nama_cabang_penempatan,
                'jan_lembur' => number_format($jan_lembur),
                'jan_spj' => number_format($jan_spj),
                'feb_lembur' => number_format($feb_lembur),
                'feb_spj' => number_format($feb_spj),
                'mar_lembur' => number_format($mar_lembur),
                'mar_spj' => number_format($mar_spj),
                'apr_lembur' => number_format($apr_lembur),
                'apr_spj' => number_format($apr_spj),
                'mei_lembur' => number_format($mei_lembur),
                'mei_spj' => number_format($mei_spj),
                'jun_lembur' => number_format($jun_lembur),
                'jun_spj' => number_format($jun_spj),
                'jul_lembur' => number_format($jul_lembur),
                'jul_spj' => number_format($jul_spj),
                'ags_lembur' => number_format($ags_lembur),
                'ags_spj' => number_format($ags_spj),
                'sep_lembur' => number_format($sep_lembur),
                'sep_spj' => number_format($sep_spj),
                'okt_lembur' => number_format($okt_lembur),
                'okt_spj' => number_format($okt_spj),
                'nov_lembur' => number_format($nov_lembur),
                'nov_spj' => number_format($nov_spj),
                'des_lembur' => number_format($des_lembur),
                'des_spj' => number_format($des_spj)




            );
        }

        return array('rows' => $rows, 'total' => $total);
    }   

}

?>