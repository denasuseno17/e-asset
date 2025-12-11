<?php

class master_pegawai_model extends CI_Model {

    public $limit;
    public $offset;
    private $table = 'gt_kendaraan';
    private $table2 = 'gt_jenis';
    private $table3 = 'gt_type';
    private $table4 = 'gt_merk';   
    private $table5 = 'hr_pengguna'; 
    private $table6 = 'hr_ref_cabang'; 
    private $table7 = 'hr_ref_cabang_penempatan'; 
    private $table8 = 'hr_pengguna';         
            
    private $is_sdm;
    private $kd_role;

    public function __construct() {
        parent::__construct();
        $this->is_sdm = strtoupper($this->session->userdata('grup_pusat')) == 'T' ? TRUE : FALSE;
        $this->kd_role = $this->session->userdata('kd_role');
        $this->db2 = $this->load->database('second', TRUE);
        

    }

    public function get_data_simple($condition = array()) {
        $this->db->select('a.*');
        $this->db->from($this->table . ' a');
        $this->db->where_condition($condition);
        return $this->db->get();
    }









    public function data($condition = array(), $distinct = true) {
        $dis = '';
        if ($distinct)
            $dis = 'DISTINCT ON (a.nopol) ';

        $this->db->select($dis . "a.*,b.nama_jenis,c.nama_type,d.nama_merk,e.nama_pengguna", FALSE);
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', 'a.jenis = b.jenis', 'left');
        $this->db->join($this->table3 . ' c', 'a.type = c.kd_type', 'left');
        $this->db->join($this->table4 . ' d', 'd.kd_merk = a.merk', 'left');   
        $this->db->join($this->table5 . ' e', 'e.kd_pengguna = a.kd_pengguna', 'left');

        $this->db->where_condition($condition);

        return $this->db;
    }

    private function data_jenis($condition = array()) {
        $this->db->from($this->table2 . ' a');
        $this->db->where_condition($condition);
        $this->db->order_by('a.jenis');
        return $this->db;
    }


    public function update($data, $nik) {
        return $this->db->update($this->table, $data, array('nik' => $nik));
    }

 

    public function get_by_id($id, $distinct = true) {
        $kode = str_replace('-', ' ', $id);
        $condition['a.nopol'] = $kode;
        $this->data($condition, $distinct);
        return $this->db->get();
    }

    public function get_by_id_detail($id) {
        $kode = str_replace('-', ' ', $id);
        $condition['a.id_kendaraan'] = $kode;
        
        $this->data($condition);
        return $this->db->get();
    }

    public function get_data($condition = array(), $distinct = true) {
        //Otoritas Data
        
        $nik_s = $this->session->userdata('nik_session');
        $otor = $this->access_right->get_role('data');


        $this->data($condition, $distinct);
        return $this->db->get();
    }

    public function get_data_khusus($condition = array(), $distinct = true) {
        //Otoritas Data
        

        $this->data($condition, $distinct);
        return $this->db->get();
    }

  public function get_data_aktif($condition = array(), $distinct = true) {
        //Otoritas Data
        
        $nik_s = $this->session->userdata('nik_session');
        $otor = $this->access_right->get_role('data');


        //$condition["a.status_aktif<>'f'"] = null;

//print_debug($condition);
        
        $this->data($condition, $distinct);
        return $this->db->get();
    }





    public function get_count($condition = array()) {
        $this->data($condition, $distinct = false);
        return $this->db->count_all_results();
    }

    public function get_generate($prefix) {
        $this->db->distinct();
        $condition = array("a.nik ILIKE '$prefix%'" => null);
        $this->db->where($condition);
        if ($this->db->count_all_results($this->table . ' a', 'a.nik') > 0) {
            $this->db->from($this->table . ' a');
            $this->db->where($condition);
            $this->db->order_by('a.nik', 'DESC');
            $this->db->limit(1);
            return $this->db->get()->row()->nik + 1;
        } else {
            return $prefix . '0001';
        }
    }

    public function get_generate_max($prefix) {
        $this->db->distinct();
        $condition = array("a.nik ILIKE '$prefix%'" => null);
        $this->db->where($condition);
        if ($this->db->count_all_results($this->table . ' a', 'a.nik') > 0) {
            $this->db->from($this->table . ' a');
            $this->db->where($condition);
            $this->db->order_by('a.nik', 'DESC');
            //$this->db->limit(1);
            return $this->db->get()->row()->nik + 1;
        } else {
            return $prefix . '00001';
        }
    }

    public function data_hitung_all($condition = '') {

        $nik_s = $this->session->userdata('nik_session');

        $this->db->select("count(distinct a.nopol) as total,", FALSE);
        $this->db->from($this->table . ' a');



        //Jika sdm


       $kd_roles = $this->session->userdata('kd_roles');
       
//print_debug($condition);


        $this->db->where($condition);

        return $this->db->get()->row()->total;
    }

    public function data_table() {
        // Filtering
        $condition = array();
        $txtcari = $this->input->post('txtcari');
        $txtcari             =  str_replace("'","''",$txtcari);
        $txtthnbuat = $this->input->post('txtthnbuat');
        $select_wilayah = $this->input->post('select_wilayah');
        $select_merk = $this->input->post('select_merk');
        $select_type = $this->input->post('select_type');
        $milik = $this->input->post('milik');        
        
        if (!empty($txtcari)) {
            $condition["(a.nopol   ILIKE " . " '%" . strtolower($txtcari) . "%' OR a.nopol_ompang ILIKE  '%" . strtolower($txtcari) . "%' OR a.norangka ILIKE  '%" . strtolower($txtcari) . "%' OR a.nomesin ILIKE  '%" . strtolower($txtcari) . "%')"]  = null;


        }

        if (!empty($txtthnbuat)) {
            $condition["a.thnbuat  ILIKE " . " '%" . strtolower($txtthnbuat) . "%'"]  = null;


        }

        if (!empty($select_wilayah)) {

                $condition["a.kd_pengguna"] = $select_wilayah;
        }

        if (!empty($select_merk)) {

                $condition["a.merk"] = $select_merk;
        }

        if (!empty($select_type)) {

                $condition["a.type"] = $select_type;
        }


        if (!empty($milik)) {

                $condition["a.milik"] = $milik;
        }

//        //Otoritas Data
        $nik_s = $this->session->userdata('nik_session');
        $kd_roles = $this->session->userdata('kd_roles');
        
        $kd_cbg = $this->session->userdata('kd_jabatan');
        $otor = $this->access_right->get_role('data');
         

//
//print_debug($condition);
        // Total Record
        $total = $this->data_hitung_all($condition); // print_debug($this->db->last_query());
        //$total = $this->data($condition)->count_all_results();
        // print_r($total);
        // List Data
        $this->db->order_by('a.nopol', 'asc');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        $idx = 0;

        foreach ($data->result() as $value) {
            $idx++;
            $id = str_replace(' ', '-', $value->id_kendaraan);
            $kend = $value->kend;
            $jenis = $value->nama_jenis;
            //print_debug($jenis);
            $action = '';

            # Tombol Tampilkan detail
            $action .= anchor(null, '<i class="icon-zoom-in"></i>', array('id' => 'button-detail-pegawai-' . $idx, 'class' => 'btn transparant btn-tooltip btn-small', 'title' => 'Lihat Detail', 'onclick' => 'drildown(this.id)', 'rel' => $id, 'parent' => 'mytable', 'data-source' => base_url('kendaraan/detail/' . $id))) . ' ';

            # Tombol edit            
            if ($this->access_right->otoritas('edit') ) {
                //$action .= anchor(null, '<i class="icon-ban-circle"></i>', array('id' => 'button-edit-' . $idx, 'class' => 'btn transparant btn-tooltip btn-small', 'title' => 'Perubahan data masih dalam proses approval')) . ' ';
            //} else {// if ($this->access_right->otoritas('edit') && ($value->apr == 'T')) {
                $action .= anchor('kendaraan/edit/' . hprotection::text_encrypt($id), '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $idx, 'class' => 'btn transparant btn-tooltip btn-small', 'title' => 'Ubah Data', 'onclick' => 'javascript:void(0)')) . ' ';
            }

            # Tombol Print
            if ($this->access_right->otoritas('print') ) {
            $action .= anchor('kendaraan/cetak_detail_kendaraan/' . $id, '<i class="icon-print"></i>', array('id' => 'button-detail-print-' . $idx, 'class' => 'btn transparant btn-tooltip btn-small', 'title' => 'Print Detail Profil', 'target' => '_blank'));
            }

             # Tombol Hapus
            if ($this->access_right->otoritas('delete')) {
            $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn transparant', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('kendaraan/delete_kendaraan/' . $id)));
            }

            
            //$action .= date('d-m-Y', strtotime($value->apr_tanggal));


            $nopol = $value->nopol . '<br>';
            $nopol .= !empty($value->nopol_ompang) ? '<b>Nopol (Ompang)  :</b><br>' . $value->nopol_ompang . '<br>' : '';

            $nama = !empty($value->nama_jenis) ? '<b>Merk  :</b><br>' . $value->nama_jenis . '<br>' : '';
            $nama = !empty($value->nama_merk) ? '<b>Merk  :</b><br>' . $value->nama_merk . '<br>' : '';
            $nama .= !empty($value->nama_type) ? '<b>Type Kendaraan  :</b><br>' . $value->nama_type . '<br>' : '';
            
            //print_debug($value->status_aktif);
            if ($value->is_active == 'f') {
                $colour = '#FF0000';
            } else {
                $colour = 'black';
            }
            $panjang='';
            $lebar='';
            if (!empty($value->foto)) {
            $gambar = "file/foto/" . $value->foto;
            if (file_exists($gambar))
            $gambar = "file/foto/" . $value->foto;
            else
            $gambar = "images/car.png";
            } else{
                if($kend=='4'){
            $gambar = "images/car.png";                    
                }else{
            $gambar = "images/motor.png";                    
                }



            }


            $lokasi_kerja = '<b>Pengguna :</b><br>' . $value->nama_pengguna . '<br>';

           


            $petugas_input = $value->add_by;
            
            $diinput_oleh = '<b>' . hgenerator::switch_tanggal($value->add_tgl, 1) . '</b><br>';
            $diinput_oleh .= '<b>Petugas :</b><br>' . $petugas_input . '<br>';

            list($width, $height) = getimagesize($gambar);
            
            if ($width < $height) {
            $panjang = '100px';
            $lebar = '152px';
            } else {
            $panjang = '105px';
            $lebar = '129px';
            }

            //print_debug($panjang);
            $rows[] = array(
                'primary_key' => $id,
                'foto' => '<div class="fileupload-new thumbnail" style="width: ' . $panjang . '; height: ' . $lebar . ';"> <img src="' . base_url() . $gambar . '"></div>',
                'nopol' => '<font color=' . $colour . '>' . $nopol . '</font>',
                'nama' => '<font color=' . $colour . '>' . $nama . '</font>',
                'kd_jabatan' => '<font color=' . $colour . '>' . $lokasi_kerja . '</font>',
                'thnbuat' => '<font color=' . $colour . '>' . $value->thnbuat . '</font>',
                'tgl_beli' => '<font color=' . $colour . '>' . $value->tgl_beli . '</font>',
                'norangka' => '<font color=' . $colour . '>' . $value->norangka . '</font>',
                'nomesin' => '<font color=' . $colour . '>' . $value->nomesin . '</font>',
                'nobpkb' => '<font color=' . $colour . '>' . $value->nobpkb . '</font>',
                'tgl_input' => $diinput_oleh,
                'aksi' => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'//'<div style="min-width:120px;">' . $action . '</div>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }



   public function delete($id) {


              return $this->db->delete($this->table, array('id_kendaraan' => $id));

        
    }



  
    public function data_table_internal() {
        // Filtering
        $condition = array();


         $condition = array();
        $txtcari = $this->input->post('txtcari');
        $txtcari             =  str_replace("'","''",$txtcari);
        $txtthnbuat = $this->input->post('txtthnbuat');
        $txtpengguna = $this->input->post('txtpengguna');
        $txtmerk = $this->input->post('txtmerk');
     
        
        
        if (!empty($txtcari)) {
            $condition["(a.nopol || ' - ' || lower(a.type)  ILIKE " . " '%" . strtolower($txtcari) . "%' OR a.nopol_ompang ILIKE  '%" . strtolower($txtcari) . "%' OR a.norangka ILIKE  '%" . strtolower($txtcari) . "%' OR a.nomesin ILIKE  '%" . strtolower($txtcari) . "%')"]  = null;


        }

        if (!empty($txtthnbuat)) {
            $condition["a.thnbuat  ILIKE " . " '%" . strtolower($txtthnbuat) . "%'"]  = null;


        }

        if (!empty($txtpengguna)) {
            $condition["(a.kd_pengguna  ILIKE " . " '%" . strtolower($txtpengguna) . "%' OR a.kd_customer ILIKE  '%" . strtolower($txtpengguna) . "%'  )"]  = null;


        }

        if (!empty($txtmerk)) {
            $condition["a.merk  ILIKE " . " '%" . strtolower($txtmerk) . "%'"]  = null;


        }

        // Total Record
        // $total = $this->data($condition, $distinct = true)->count_all_results();
        $total = $this->data($condition)->count_all_results();
          //print_debug($total); 
        // List Data
        $this->db->order_by('a.nopol', 'asc');
        $data = $this->data($condition, $distinct = true)->get();
        $rows = array();

        $idx = 0;
        foreach ($data->result() as $value) {
            $idx++;


            $rows[] = array(
               'nomor' => $idx . ".",
                'nopol' => $value->nopol,
                'nopol_ompang' =>   $value->nopol_ompang,
                'jenis' => $value->jenis,
                'merk' => $value->merk ,
                'type' =>  $value->type ,
                'warna' =>  $value->warna ,
                'silinder' =>  $value->silinder ,
                'thnbuat' => $value->thnbuat ,
                'tgl_beli' => hgenerator::switch_tanggal($value->tgl_beli) ,
                'norangka' => $value->norangka ,
                'nomesin' => $value->nomesin ,
                'nobpkb' =>$value->nobpkb,
                'datepajak' =>$value->datepajak,
                'datestnk' =>$value->datestnk,
                'kd_pengguna' =>$value->kd_pengguna,
                'kd_customer' =>$value->kd_customer,
                'milik' =>$value->milik,
                'sewa' => hgenerator::rupiah($value->sewa),
                'harga_perolehan' => hgenerator::rupiah($value->harga_perolehan),
                 );
        }

        return array('rows' => $rows, 'total' => $total);
    }


 














    

    public function get_detail($condition = array()) {
        $this->db->from($this->table5 . ' a ');
        $this->db->where_condition($condition);
        return $this->db;
    }

    public function data_table_foto() {
        // Filtering
        $condition = array();
        $kata_kunci = $this->input->post('kata_kunci');

        if (!empty($kata_kunci))
            $condition['AND']['LOWER(a.nik) LIKE' . " '%" . strtolower($kata_kunci) . "%'"] = null;
        $condition['OR']['LOWER(a.nama) LIKE' . " '%" . strtolower($kata_kunci) . "%'"] = null;

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.nik', 'DESC');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->nik;

            $action = anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-foto-' . $id, 'class' => 'btn', 'title' => 'Ubah Foto', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('manajemen_file/edit/' . $id)));

            if (!empty($value->foto)) {
                $gambar = "file/foto/" . $value->foto;
            } else {
                $gambar = "images/no_foto.png";
            }

            list($width, $height) = getimagesize($gambar);
            if ($width < $height) {
                $panjang = '150px';
                $lebar = '200px';
            } else {
                $panjang = '200px';
                $lebar = '150px';
            }

            $rows[] = array(
                'nik' => $value->nik,
                'nama' => $value->nama,
                'foto' => '<div class="fileupload-new thumbnail" style="width: ' . $panjang . '; height: ' . $lebar . ';"> <img src="' . base_url() . $gambar . '"></div>',
                'aksi' => $action
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

 


    public function save_foto($data, $condition) {
        $this->db->update('gt_kendaraan', $data, $condition);
    }

  
    // MENAMBAH DATA PEGAWAI BARU
    function tambah_kendaraan_baru_model_new() {

        $approval_admin_cabang = 'F';
        $approval_admin_pusat = 'F';
        $stat_apr = 'F';

        # Setting variabel approval data
        if (strtoupper($this->session->userdata('grup_pusat')) == 'T') {
            $approval_admin_cabang = 'T';

            if ($this->session->userdata('act') == '4') {
                $approval_admin_pusat = 'T';
                $stat_apr = 'T';
            }
        }

        $apr_by = $this->session->userdata('nik_session');
        $apr_date = date("Y-m-d");
        
        // Tab Data Pokok=====================================================================
        $nopol = $this->input->post('txtnopol_hide');
        $nopol_ompang = $this->input->post('nopol_ompang');
        $nopol_before_edit= $this->input->post('nopol_before_edit');
        $jenis = $this->input->post('jenis');
        $merk = $this->input->post('merk');
        $type = $this->input->post('type');
        $warna = $this->input->post('warna');
        $silinder = $this->input->post('silinder');
        $thnbuat = $this->input->post('thnbuat');
        
        if ($this->input->post('tgl_beli') == '')
            $tgl_beli = '01-01-1000';
        else
            $tgl_beli = $this->input->post('tgl_beli');

        $tgl_beli = hgenerator::switch_tanggal($tgl_beli);

        $norangka = $this->input->post('norangka');
        $nomesin = $this->input->post('nomesin');
        $nobpkb = $this->input->post('nobpkb');
 
        if ($this->input->post('datestnk') == '')
            $tgl_stnk = '01-01-1000';
        else
            $tgl_stnk = $this->input->post('datestnk');

        $tgl_stnk = hgenerator::switch_tanggal($tgl_stnk);    
  
            $jenis_kend = $this->db->query("SELECT * FROM gt_jenis WHERE jenis='$jenis'");


        foreach ($jenis_kend->result_array() as $row) {
            $kend = $row['kend'];
        }

// Tab Data Penempatan=====================================================================        
         $milik = $this->input->post('milik');
         $id_investor = $this->input->post('id_investor');
         $kd_pengguna = $this->input->post('kd_pengguna');
         $sewa = $this->input->post('sewa');
         $harga_perolehan = $this->input->post('harga_perolehan');

        if ((!empty($sewa)) && (substr_count($sewa, '.') > 0))
        $sewa = hgenerator::switch_number($this->input->post('sewa'));         
         
        if ((!empty($harga_perolehan)) && (substr_count($harga_perolehan, '.') > 0))
        $harga_perolehan = hgenerator::switch_number($this->input->post('harga_perolehan'));
         
            $data_kend = array(
                'nopol' => $nopol,
                'nopol_ompang' => $this->input->post('nopol_ompang'),
                'jenis' => $jenis,
                'merk' => $merk,
                'type' => $type,
                'warna' => $warna,
                'silinder' => $silinder,
                'thnbuat' => $thnbuat,
                'tgl_beli' => $tgl_beli,                
                'norangka' => $norangka,
                'nomesin' => $nomesin,
                'nobpkb' => $nobpkb,
                'datestnk' => $tgl_stnk, 
                'milik' => $milik,                
                'id_investor' => $id_investor,
                'kd_pengguna' => $kd_pengguna,
                'sewa' => $sewa,
                'harga_perolehan' => $harga_perolehan,
                'kend' => $kend,
                'add_tgl' => $apr_date,                               
                'add_by' => $apr_by, 
            );

            if ($nopol_before_edit != $nopol) {
                $data_kend['nopol'] = $nopol;
            }

     

        $this->db->insert('gt_kendaraan', $data_kend); // INSERT KODE LOKASI PENEMPATAN
     



   $this->db->trans_begin();
       

        //=========Insert data pegawai ke database moodle
       // $moodle_db = $this->load->database('default_moodle', TRUE); /* database conection for moodle */
        //Insert data pegawai ke table  learn_user database moodle
        //$moodle_db->insert('learn_user', $data_user_moodle);
        //===========================================================

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }
  

   
    /* -------- ADDED ------ */

  
   # METHOD INI YANG DIPAKE
    # Menambah atau mengubah data pegawai

    public function edit_kendaraan_model() {
        $tipe = 'UPDATE';
        $apr_by = $this->session->userdata('nik_session');
        $apr_date = date("Y-m-d");
        $kd_roles = $this->session->userdata('kd_roles');
        $apr = "F";
        $admin = $this->session->userdata('grup_pusat');
      
        if (strtoupper($this->session->userdata('grup_pusat')) == 'T') {
            //  print_Debug($this->session->userdata('act'));
            if ($this->session->userdata('act') == '4') {
                $apr = "T";
            } else {
                $apr = "F";
            }
        }

        $apr_by = $this->session->userdata('nik_session');
        $apr_date = date("Y-m-d");

        // Tab Data Pokok=====================================================================
        $nopol = $this->input->post('txtnopol_hide');
        $nopol_ompang = $this->input->post('nopol_ompang');
        $nopol_before_edit= $this->input->post('nopol_before_edit');
        $jenis = $this->input->post('jenis');
        $merk = $this->input->post('merk');
        $type = $this->input->post('type');
        $warna = $this->input->post('warna');
        $silinder = $this->input->post('silinder');
        $thnbuat = $this->input->post('thnbuat');
        
        if ($this->input->post('tgl_beli') == '')
            $tgl_beli = '01-01-1000';
        else
            $tgl_beli = $this->input->post('tgl_beli');

        $tgl_beli = hgenerator::switch_tanggal($tgl_beli);

        $norangka = $this->input->post('norangka');
        $nomesin = $this->input->post('nomesin');
        $nobpkb = $this->input->post('nobpkb');
 
        if ($this->input->post('datestnk') == '')
            $tgl_stnk = '01-01-1000';
        else
            $tgl_stnk = $this->input->post('datestnk');

        $tgl_stnk = hgenerator::switch_tanggal($tgl_stnk);    
  
            $foto_kend = $this->db->query("SELECT foto FROM gt_kendaraan WHERE nopol='$nopol_before_edit'");


        foreach ($foto_kend->result_array() as $row) {
            $foto_kend = $row['foto'];
        }

// Tab Data Penempatan=====================================================================        
         $milik = $this->input->post('milik');
         $id_investor = $this->input->post('id_investor');
         $kd_pengguna = $this->input->post('kd_pengguna');
         $sewa = $this->input->post('sewa');
         $harga_perolehan = $this->input->post('harga_perolehan');

        if ((!empty($sewa)) && (substr_count($sewa, '.') > 0))
        $sewa = hgenerator::switch_number($this->input->post('sewa'));         
         
        if ((!empty($harga_perolehan)) && (substr_count($harga_perolehan, '.') > 0))
        $harga_perolehan = hgenerator::switch_number($this->input->post('harga_perolehan'));
         
            $data_kend = array(
                'nopol' => $nopol,
                'nopol_ompang' => $this->input->post('nopol_ompang'),
                'jenis' => $jenis,
                'merk' => $merk,
                'type' => $type,
                'warna' => $warna,
                'silinder' => $silinder,
                'thnbuat' => $thnbuat,
                'tgl_beli' => $tgl_beli,                
                'norangka' => $norangka,
                'nomesin' => $nomesin,
                'nobpkb' => $nobpkb,
                'datestnk' => $tgl_stnk, 
                'milik' => $milik,                
                'id_investor' => $id_investor,
                'kd_pengguna' => $kd_pengguna,
                'sewa' => $sewa,
                'harga_perolehan' => $harga_perolehan,
                'update_tgl' => $apr_date,                               
                'update_by' => $apr_by, 
            );

            if ($nopol_before_edit != $nopol) {
                $data_kend['nopol'] = $nopol;
            }

            $this->db->update('gt_kendaraan', $data_kend, array('nopol' => $nopol_before_edit));
        

        $this->db->trans_begin();



        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }
  

    

    public function create_pegawai($data) {	
        //print_Debug($data);
        return $this->db->insert($this->table, $data);
    }

    public function update_pegawai($data, $id) {
        return $this->db->update($this->table, $data, array('nik' => $id));
    }

    public function create_pegawai_detail($data) {	
        return $this->db->insert($this->table5, $data);
    }

    public function create_pengguna($data) {	
        return $this->db->insert($this->table8, $data);
    }

    public function update_pegawai_detail($data, $id) {
        return $this->db->update($this->table5, $data, array('nik' => $id));
    }

    public function options_backup($default = '--Semua--', $key = '') {
        

        $data = $this->get_data_koordinator(array("a.jenis_peg<>'04'" => null))->get();
        //$data = $this->db->get_where($this->table, array('jenis_peg' => '02', 'kd_wilayah' => '1'));
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->nik] = $row->nama. '  (' .$row->nama_cabang_penempatan.'-'.$row->nama_jabatan.')';
        }
        return $options;
    }


     public function option_jenis($default = '--Pilih Jenis--', $key = '') {
        $data = $this->data_jenis()->get();
        $options = array();

        if (!empty($default))
            $options[$key] = $default;

        foreach ($data->result() as $row) {
            $options[$row->jenis] = $row->nama_jenis;
        }
        return $options;
    }




}
