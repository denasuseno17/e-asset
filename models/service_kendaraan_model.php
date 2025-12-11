<?php

/**
 * Description of lembur_model
 *
 * @author Dena Agus Suseno
 */
class service_kendaraan_model extends CI_Model {

    private $is_sdm;
    private $nik_session;
    private $id_mapping_role;

    public function __construct() {
        parent::__construct();
        $this->is_sdm = strtoupper($this->session->userdata('grup_pusat')) == 'T' ? TRUE : FALSE;
        $this->nik_session = $this->session->userdata('nik_session');
        $this->id_mapping_role = $this->session->userdata('id_mapping_role');
    }

    public $limit;
    public $offset;
    private $table = 'gt_service';
    private $table2 = 'gt_service_detail';
    private $table3 = 'gt_kendaraan';
    private $table4 = 'gt_jenis';
    private $table5 = 'gt_type';
    private $table6 = 'gt_merk';   
    private $table7 = 'hr_pengguna';
        
    private function data($condition = array()) {
        $this->db->select('a.*,c.*,d.nama_jenis,e.nama_type,f.nama_merk,g.nama_pengguna');
        $this->db->from($this->table . ' a');
        //$this->db->join($this->table2 . ' b', 'a.id_service = b.id_service', 'left');
        $this->db->join($this->table3 . ' c', 'c.nopol = a.nopol', 'left');
        $this->db->join($this->table4 . ' d', 'c.jenis = d.jenis', 'left');
        $this->db->join($this->table5 . ' e', 'c.type = e.kd_type', 'left');
        $this->db->join($this->table6 . ' f', 'f.kd_merk = c.merk', 'left');   
        $this->db->join($this->table7 . ' g', 'c.kd_pengguna = g.kd_pengguna', 'left');

        $this->db->where_condition($condition);

        return $this->db;
    }


    private function data_report($condition = array()) {
        $this->db->select('a.*, b.kd_cabang, b.kd_wilayah,g.nama_pengguna, b.kd_jabatan, b.nama, c.nama_cabang,d.nama_cabang_penempatan, e.nama_jabatan,f.*');
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', ' a.nik = b.nik');
        $this->db->join($this->table3 . ' c', ' b.kd_cabang = c.kd_cabang');
        $this->db->join($this->table4 . ' d', ' b.kd_cabang_penempatan = d.kd_cabang_penempatan');
        $this->db->join($this->table5 . ' e', ' b.kd_jabatan = e.kd_jabatan');
        $this->db->join($this->table6 . ' f', ' a.permohonan_lembur_id = f.permohonan_lembur_id');
        $this->db->join($this->table8 . ' g', ' b.kd_wilayah = g.kd_pengguna');

        $this->db->where_condition($condition);

        return $this->db;
    }







   public function data_ket_cuti() {

        $tahun_pos = $this->input->post('tahun');
        $tahun_sebelumnya = $tahun_pos - 1;
        $nik = $this->input->post('nik');
        
        //print_debug($nik);
        //select data pegawai
        $this->load->model('master_pegawai_model');
        $pegawai_data = $this->master_pegawai_model->get_by_id($nik);
        $pegawai = $pegawai_data->row();

        // sinkronisasi jatah cuti
        $this->load->model('jatah_cuti_model');
        $this->jatah_cuti_model->sinkronisasi_jatah_cuti($pegawai, $tahun_pos);

        $condition = array();
        $condition['OR']["( a.tahun = '$tahun_pos' AND a.nik = '$nik' )"] = null;
        // panggil lagi jatah cuti
        $condition['OR']["( a.tahun = '$tahun_sebelumnya' AND a.nik = '$nik' AND status = '1' )"] = null;
        $jatah_cuti = $this->jatah_cuti_model->get_data($condition);
        $rows = array();
        foreach ($jatah_cuti->result() as $row) {
            $id = $row->jatah_cuti_id;
            $now = date('Y');
            $st = $kd_st = trim($row->status);
            
            $tahun = $row->tahun;
            $jatah = $row->jatah;
            $kd_cuti = $row->kd_cuti;
            //print_debug($st);
            if ($kd_cuti=='4'){
                $kd_cuti='8';
            }else if($kd_cuti=='6'){
                $kd_cuti='30';
            }else if($kd_cuti=='10'){
                $kd_cuti='37';
            }
       



            $cek_cuti = $this->db->query("
            select sum(jml) as jml from (
            select  a.niks,count(a.niks) as jml from hr_pot_absen a LEFT JOIN hr_pegawai b on a.niks=b.nik
            where keterangan <>'' and a.kd_leave='$kd_cuti' and to_char(a.tanggal_absen,'yyyy')='$tahun' and a.niks='$nik'
            GROUP BY niks
            UNION
            select  a.nik,count(a.nik) as jml from hr_pot_absen a LEFT JOIN hr_pegawai b on a.nik=b.nik
            where keterangan is NULL and a.kd_leave='$kd_cuti' and to_char(a.tanggal_absen,'yyyy')='$tahun' and a.nik='$nik'
            GROUP BY a.nik order by jml desc ) ss "); 
            $jml_cuti = 0;
            if ($cek_cuti->num_rows() > 0) {
            $jmlcuti_query = $this->db->query("
            select sum(jml) as jml from (
            select  a.niks,count(a.niks) as jml from hr_pot_absen a LEFT JOIN hr_pegawai b on a.niks=b.nik
            where keterangan <>'' and a.kd_leave='$kd_cuti' and to_char(a.tanggal_absen,'yyyy')='$tahun' and a.niks='$nik'
            GROUP BY niks
            UNION
            select  a.nik,count(a.nik) as jml from hr_pot_absen a LEFT JOIN hr_pegawai b on a.nik=b.nik
            where keterangan is NULL and a.kd_leave='$kd_cuti' and to_char(a.tanggal_absen,'yyyy')='$tahun' and a.nik='$nik'
            GROUP BY a.nik order by jml desc ) ss ");  
            $jml_cuti=$jmlcuti_query->row()->jml;
            }
            
            //print_debug($tahun);
            $sisacuti = $jatah-$jml_cuti;

            if ($kd_st == 't') {
                $action = anchor(null, '<i class="icon-reply"></i>', array('id' => 'button-detail-' . $id, 'class' => 'btn transparant btn-tooltip', 'data-message' => 'Apakah anda yakin akan membatalkan penangguhan?', 'data-original-title' => 'Batalkan Penangguhan', 'title' => 'Batalkan Penangguhan', 'onclick' => 'confirm_dialog_ajax(this.id)', 'rel' => $id, 'parent' => 'table_main', '' => '', 'data-source' => base_url('cuti/penangguhan/' . $id . '/0'))) . ' ';
            } else {
                $action = anchor(null, '<i class="icon-random"></i>', array('id' => 'button-detail-' . $id, 'class' => 'btn transparant btn-tooltip', 'data-message' => 'Apakah anda yakin jatah cuti ini akan ditangguhkan?', 'data-original-title' => 'Tangguhkan', 'title' => 'Tangguhkan', 'onclick' => 'confirm_dialog_ajax(this.id)', 'rel' => $id, 'parent' => 'table_main', '' => '', 'data-source' => base_url('cuti/penangguhan/' . $id . '/t'))) . ' ';
            }

            if ($st == '' && $tahun < $now) {
                $status = 'Hangus';
            } else if ($st == '' && $tahun >= $now) {
                $status = 'Aktif';
            } else if ($st == 't') {
                if ($tahun_pos == $now) {
                    $tahun_tangguhkan = $tahun + 1;
                    $status = 'Ditangguhkan ke ' . $tahun_tangguhkan;
                } else {
                    $tahun_tangguhkan = $tahun;
                    $status = 'Penangguhkan dari ' . $tahun_tangguhkan;
                }
            } else if ($st == 'f') {
                $tahun_persekot = $tahun - 1;
                $status = 'Persekot ' . $tahun_persekot;
            }

            $jatah_satuan = $row->jatah_satuan == 'H' ? 'Hari' : 'Bulan';

            $rows[] = array(
                'nama_cuti' => $row->nama_cuti,
                'jatah' => $row->jatah . ' ' . $jatah_satuan,
                'sisa' => $sisacuti . ' ' . $jatah_satuan,
                'status' => $status . ' ',
                'action' => ($status == 'Aktif' || ($kd_st == 1 && $tahun == $now)) && in_array($row->kd_cuti, array('4', '5')) && $tahun == $now && $row->jatah > 0 ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
                    //'action' => $tahun == $now && $row->jatah > 0 && $row->lama_penangguhan > 0 && $kd_st != 1 ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
            );
        }

        return array('rows' => $rows, 'total' => 0);
    }
    
    public function get_by_id($id) {
        //print_debug($id);
        $condition['a.id_service'] = $id;
        $this->data($condition);
        return $this->db->get();
    }

    public function get_by_id_detail($condition = array()) {
        $this->data_detail($condition);
        
        return $this->db->get();
    }




    public function get_data($condition = array()) {
        print_debug('sini');
        $this->data($condition);
        return $this->db->get();
    }

    public function get_data_lembar_kerja($condition = array(), $order_by = '', $direction = 'asc') {
        $this->db->from($this->table6);
        $this->db->where_condition($condition);

        if (!empty($order_by)) {
            $this->db->order_by($order_by, $direction);
        }

        return $this->db;
    }

    public function data_table_pelaksanaan_lembur() {

        // Filtering
        $condition = array();
        $kata_kunci = $this->input->post('kata_kunci');
        $kata_kunci =  str_replace("'","''",$kata_kunci);
        $cabang = $this->input->post('lokasi');
        $unit = $this->input->post('unit');
        $jabatan = $this->input->post('jabatan');
        $range1 = $this->input->post('range1');
        $range2 = $this->input->post('range2');
        $status = $this->input->post('status');

        //if ($this->is_sdm) {
        if (!empty($kata_kunci))
            $condition["(a.nik || ' - ' || b.nama ILIKE '%$kata_kunci%')"] = NULL;
        if (!empty($cabang))
            $condition['b.kd_cabang'] = $cabang;
        if (!empty($unit))
            $condition['b.kd_unit_kerja'] = $unit;
        if (!empty($jabatan))
            $condition['b.kd_jabatan'] = $jabatan;
        /* } else {
          $condition['a.nik'] = $this->nik_session;
          } */

        if (!empty($status))
            $condition['a.st_apr'] = $status;
        if (!empty($range1)) {
            $condition['a.lembur_mulai >= '] = hgenerator::switch_tanggal($range1);
        }
        if (!empty($range2)) {
            $condition['a.lembur_mulai <= '] = date('Y-m-d', strtotime(hgenerator::switch_tanggal($range2) . ' + 1 Day'));
        }

        //Otoritas Data
        $nik_s = $this->session->userdata('nik_session');
        $otor = $this->access_right->get_role('data');
        if ($otor == '1') {
            $condition['a.nik'] = $nik_s;
        } else if ($otor == '2') {
            $hierarchy = $this->access_right->hierarchy($this->session->userdata('id_mapping_role'));
            $status = '(';
            $status .= " a.nik = '{$nik_s}' ";
            $status .= " OR (b.kd_cabang IN ({$hierarchy['kd_cabang']})";
            $status .= " AND b.kd_unit_kerja IN ({$hierarchy['kd_unit_kerja']})";
            $status .= " AND b.kd_jabatan IN ({$hierarchy['kd_jabatan']}))";
            $status .= ')';
            $condition[$status] = NULL;
        } else if ($otor == '3') {
            $condition['b.kd_cabang'] = $this->access_right->group_otor();//$this->session->userdata('kd_cabang');
        }

        // List Data
        $this->db->order_by('a.lembur_mulai', 'DESC');
        $this->db->limit($this->limit, $this->offset);
        $data_lembur = $this->data($condition)->get();

        $permohonan_lembur_id = array();
        foreach ($data_lembur->result() as $value) {
            $permohonan_lembur_id[] = $value->permohonan_lembur_id;
        }

        // Total Record
        $total = 0;

        // List Data
        $this->db->select('a.*, c.nama, c.nik');
        $this->db->from($this->table6 . ' a');
        $this->db->join($this->table . ' b', 'a.permohonan_lembur_id = b.permohonan_lembur_id', 'left');
        $this->db->join($this->table2 . ' c', 'b.nik = c.nik', 'left');
        $this->db->where_in('a.permohonan_lembur_id', $permohonan_lembur_id);
        $data = $this->db->get();
        $rows = array();

        foreach ($data->result() as $value) {
            $rows[] = array(
                'nik' => $value->nik,
                'nama' => $value->nama,
                'hari' => hgenerator::nama_hari(date('D', strtotime($value->tanggal_lkl))),
                'tanggal_lkl' => hgenerator::switch_tanggal($value->tanggal_lkl),
                'target' => $value->target,
                'waktu_mulai' => $value->waktu_mulai,
                'waktu_selesai' => $value->waktu_selesai,
                'pencapaian' => $value->pencapaian
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function data_table_lembar_kerja() {
        // Filtering
        $condition = array();
        $id = $this->input->post('id');

        $condition['permohonan_lembur_id'] = $id;

        // Total Record
        $total = 0;

        // List Data
        $this->db->order_by('tanggal_lkl');
        $data = $this->db->get_where($this->table6, $condition);
        $rows = array();
        $libur_biasa=0;
        $libur_nasional=0;
        foreach ($data->result() as $value) {

            $id = $value->lkl_id;
            $kategori_lembur = $value->kategori_lembur;
            if($kategori_lembur=='LN'){
                $kategori_lembur= $value->kategori_lembur;
                $colour = '#FF0000';
                
                $libur_biasa= 0; 
                $libur_nasional= $value->amount;
            }else if($kategori_lembur=='L') {
                $kategori_lembur= $value->kategori_lembur;
                $colour = '#FF0000';
                 $libur_biasa= $value->amount;
                $libur_nasional= 0;          
            }else if($kategori_lembur=='CB'){
                $kategori_lembur= $value->kategori_lembur;
                $colour = '#FF0000';
                 $libur_biasa= $value->amount;
                $libur_nasional= 0;              
            }else{
                $kategori_lembur= 'K';
                $colour = 'black';
                $libur_nasional= 0; 
                $libur_biasa= 0;
                
            }

            $hari = hgenerator::nama_hari(date('D', strtotime($value->tanggal_lkl)));
            $tanggal_lkl = hgenerator::switch_tanggal($value->tanggal_lkl);
            
            $lembur = $value->jam_ke2+$value->jam_ke3+$value->jam_ke4+$value->jam_ke5;
            $rows[] = array(
                'hari' => '<font color=' . $colour . '>' . $hari . '</font>',
                'kategori_lembur' => '<font color=' . $colour . '>' . $kategori_lembur . '</font>',
                'tanggal_lkl' => '<font color=' . $colour . '>' . $tanggal_lkl . '</font>',
                'waktu_mulai' => '<font color=' . $colour . '>' . $value->waktu_mulai . '</font>',
                'waktu_selesai' =>  '<font color=' . $colour . '>' . $value->waktu_selesai . '</font>',
                'total_jam' => '<font color=' . $colour . '>' .  $value->total_jam . '</font>',
                'gapok' => '<font color=' . $colour . '>' .  number_format($value->gapok) . '</font>', 
                'perjam' => '<font color=' . $colour . '>' .  number_format($value->perjam) . '</font>', 
                'jam_ke1' => '<font color=' . $colour . '>' .  number_format($value->jam_ke1) . '</font>',
                'jam_ke2' => '<font color=' . $colour . '>' .  number_format($lembur) . '</font>', 
                'libur_biasa' => '<font color=' . $colour . '>' .  number_format($libur_biasa) . '</font>',
                'libur_nasional' => '<font color=' . $colour . '>' .  number_format($libur_nasional) . '</font>',
                'amount' => '<font color=' . $colour . '>' .  number_format($value->amount) . '</font>', 
                'lembur_alasan' => '<font color=' . $colour . '>' . $value->lembur_alasan . '</font>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

   public function data_table() {

        // Filtering
        $condition = array();



        $nik_s = $this->session->userdata('nik_session');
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


        if (!empty($select_wilayah)) {

                $condition["c.kd_pengguna"] = $select_wilayah;
        }

        if (!empty($select_merk)) {

                $condition["c.merk"] = $select_merk;
        }

        if (!empty($select_type)) {

                $condition["c.type"] = $select_type;
        }


        // Total Record
        $total = $this->data($condition)->count_all_results();
        $jmltotal =0;//$this->get_total();
  
       

        //print_debug($jmltotal);
        // List Data
        $this->db->order_by('a.id_service desc');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();
        $idx = 0;
        foreach ($data->result() as $value) {
            $idx++;
            $id = str_replace(' ', '-', $value->id_service);
            $kend = $value->kend;
            $jenis = $value->nama_jenis;
            //print_debug($jenis);
            $action = '';

            # Tombol Tampilkan detail
            $action .= anchor(null, '<i class="icon-zoom-in"></i>', array('id' => 'button-detail-pegawai-' . $idx, 'class' => 'btn transparant btn-tooltip btn-small', 'title' => 'Lihat Detail', 'onclick' => 'drildown(this.id)', 'rel' => $id, 'parent' => 'mytable', 'data-source' => base_url('service_kendaaraan/detail/' . $id))) . ' ';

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
            
            $diinput_oleh = '<b>Rp.</b>' .number_format($value->jumlah_total) . '<br>';
            $diinput_oleh .= '<b>' . hgenerator::switch_tanggal($value->add_tgl, 1) . '</b><br>';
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
                'thnbuat' => '<font color=' . $colour . '>' . $value->tgl_service_kendaraan  . '</font>',
                'tgl_input' => $diinput_oleh,
                'aksi' => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'//'<div style="min-width:120px;">' . $action . '</div>'
            );
        
        }

        return array('rows' => $rows, 'total' => $total, 'jmltotal' => $jmltotal);
    }

    public function data_table_approve() {
        // Filtering
        $condition = array();
        $kata_kunci = $this->input->post('kata_kunci');
        $kata_kunci =  str_replace("'","''",$kata_kunci);
        $cabang = $this->input->post('lokasi');
        $unit = $this->input->post('unit');
        $jabatan = $this->input->post('jabatan');
        $range1 = $this->input->post('range1');
        $range2 = $this->input->post('range2');

        if (!empty($kata_kunci))
            $condition["(a.nik || ' - ' || b.nama ILIKE '%$kata_kunci%')"] = NULL;

        if (!empty($cabang)) {
            $multiple = hgenerator::option_multiple($cabang);

            if (!empty($multiple))
                $condition["b.kd_cabang IN ({$multiple})"] = NULL;
        }

        if (!empty($unit))
            $condition['b.kd_unit_kerja'] = $unit;
        if (!empty($jabatan))
            $condition['b.kd_jabatan'] = $jabatan;


        if (!empty($range1)) {
            $condition['a.lembur_mulai >= '] = hgenerator::switch_tanggal($range1);
        }
        if (!empty($range2)) {
            $condition['a.lembur_mulai <= '] = date('Y-m-d', strtotime(hgenerator::switch_tanggal($range2)));
        }

        $condition['a.st_apr'] = 'F';
        $condition['a.next_apr'] = !empty($this->id_mapping_role) ? $this->id_mapping_role : '0';

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.lembur_mulai');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->permohonan_lembur_id;

            $action = anchor(null, '<i class="icon-ok"></i>', array('id' => 'button-edit-lembur-approve-' . $id, 'class' => 'btn transparant', 'onclick' => 'drildown(this.id)', 'rel' => $id, 'parent' => 'daftar_lembur_approve', 'data-source' => base_url('lembur/detail/' . $id . '/1'))) . ' ';
            // $action = anchor(null, '<i class="icon-ok"></i>', array('id' => 'button-edit-lembur-approve-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('lembur/detail/' . $id . '/1'))) . ' ';

            $lokasi_kerja = '<b>Kantor :</b><br>' . $value->nama_cabang . '<br>';
            $lokasi_kerja .= '<b>Unit Kerja :</b><br>' . $value->nama_unit_kerja;

            $rows[] = array(
                'primary_key' => $id,
                'nik' => $value->nik,
                'nama' => $value->nama,
                'nama_jabatan' => $value->nama_jabatan,
                'cabang' => $lokasi_kerja,
                'tanggal' => date('d-m-Y H:i:s', strtotime($value->lembur_mulai)) . ' s/d ' . date('d-m-Y H:i:s', strtotime($value->lembur_selesai)),
                'keterangan' => $value->keterangan,
                'action' => $action
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function data_table_report() {
        // Filtering
        $condition = array();
        $txtnik = $this->input->post('txtnik');
        $txtnik =  str_replace("'","''",$txtnik);
        $explode_nik = explode(' - ', $txtnik);
        $select_cabang = $this->input->post('select_cabang');
        $select_nama = $this->input->post('select_nama');
        $select_cabang_pengguna = $this->input->post('select_cabang_pengguna');
        $select_cabang_penempatan = $this->input->post('select_cabang_penempatan');
        $select_jabatan = $this->input->post('select_jabatan');
        $range1 = $this->input->post('range1');
        $range2 = $this->input->post('range2');


        if (!empty($txtnik))
            $condition['LOWER(a.nik) LIKE ' . " '%" . strtolower($explode_nik[0]) . "%' "] = null;
        if (!empty($select_nama))
            $condition['LOWER(a.nama) LIKE ' . " '%" . strtolower($select_nama) . "%' "] = null;
        if (!empty($select_cabang))
            $condition['b.kd_wilayah'] = $select_cabang;
       if (!empty($select_cabang_pengguna))
            $condition['b.kd_cabang'] = $select_cabang_pengguna;
        if (!empty($select_cabang_penempatan))
            $condition['b.kd_cabang_penempatan'] = $select_cabang_penempatan;
        if (!empty($select_jabatan))
            $condition['b.kd_jabatan'] = $select_jabatan;
        if (!empty($range1)) {
            $condition['a.add_tgl >= '] = hgenerator::switch_tanggal($range1);
        }
        if (!empty($range2)) {
            $condition['a.add_tgl <= '] = date('Y-m-d', strtotime(hgenerator::switch_tanggal($range2)));
        }


        //Otoritas Data
        $nik_s = $this->session->userdata('nik_session');
        $otor = $this->access_right->get_role('data');
        if ($otor == '1') {
            $condition['a.nik'] = $nik_s;
        } else if ($otor == '2') {
            $hierarchy = $this->access_right->hierarchy($this->session->userdata('id_mapping_role'));
            $status = '(';
            $status .= " a.nik = '{$nik_s}' ";
            $status .= " OR (b.kd_cabang IN ({$hierarchy['kd_cabang']})";
            $status .= " AND b.kd_unit_kerja IN ({$hierarchy['kd_unit_kerja']})";
            $status .= " AND b.kd_jabatan IN ({$hierarchy['kd_jabatan']}))";
            $status .= ')';
            $condition[$status] = NULL;
        } else if ($otor == '3') {
            $condition['b.kd_cabang'] = $this->access_right->group_otor();//$this->session->userdata('kd_cabang');
        }

        // Total Record
        $total = $this->data_report($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.permohonan_lembur_id');
        $data = $this->data_report($condition)->get();
        $rows = array();



        $idx = 0;
        foreach ($data->result() as $value) {
            $idx++;
            $lokasi_kerja = '<b>Pengguna :</b><br>' . $value->nama_pengguna . '<br>';
            $lokasi_kerja .= '<b>Cabang :</b><br>' . $value->nama_cabang . '<br>';
            $lokasi_kerja .= '<b>Penempatan :</b><br>' . $value->nama_cabang_penempatan;
            
            $kategori_lembur = $value->kategori_lembur;
            if($kategori_lembur=='LN' or $kategori_lembur=='L' ){
                $kategori_lembur= $value->kategori_lembur;
            }else{
                $kategori_lembur= 'K';
            }


            $lembur = $value->jam_ke2+$value->jam_ke3+$value->jam_ke4+$value->jam_ke5;

            $rows[] = array(
                'nomor' => $idx . ".",
                'tanggal' => hgenerator::switch_tanggal($value->tanggal_lkl, 1),
                'lembur_alasan' => $value->lembur_alasan,
                'waktu_mulai' => $value->waktu_mulai,
                'waktu_selesai' => $value->waktu_selesai,
                'total_jam' => $value->total_jam,
                'hari' => hgenerator::nama_hari(date('D', strtotime($value->tanggal_lkl))),
                'kategori_lembur' => $kategori_lembur,
                'nik' => $value->nik,
                'nama' => $value->nama,
                'jabatan' => $value->nama_jabatan,
                'gapok' => number_format($value->gapok),
                'perjam' => number_format($value->perjam),
                'jam_ke1' => number_format($value->jam_ke1),
                'jam_ke2' => number_format($lembur),
                'amount' => number_format($value->amount),
                'lokasi_kerja' => $lokasi_kerja
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function create($data) {
        $this->db->trans_begin();
        $this->db->insert($this->table, $data);
        $this->last_id = $this->db->insert_id();


        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    public function insert_lembar_kerja($lembur_id, $data_lembar_kerja) {
            //print_debug($lembur_id);
           foreach ($data_lembar_kerja as $data) {
            $data['permohonan_lembur_id'] = $lembur_id;
            $this->db->insert($this->table6, $data);
        }
        
    }

    public function update($data, $id) {
        //print_debug($data);
        return $this->db->update($this->table, $data, array('id_service' => $id));
    }

    public function revisi($data, $id, $data_lembar_kerja) {
        $this->db->trans_begin();
        /*
         * Jika data diedit/direvisi, data yang lama statusnya diubah jadi direvisi "E", kemudian data baru di tambahkan sebagai databaru.
         */
        //$this->update(array('st_apr' => 'E'), $id);
        $this->create($data, $data_lembar_kerja);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }

    public function delete($id) {
        return $this->db->delete($this->table, array('id_service' => $id));
    }

    // untuk melooping ketika berkaitan / direvisi
    private function _proses_delete($id) {
        $db = $this->get_by_id($id)->row();
        $this->db->delete($this->table6, array('permohonan_lembur_id' => $id));
        $this->db->delete($this->table, array('permohonan_lembur_id' => $id));

    }

    public function notif_approve() {
        $condition['a.st_apr'] = 'F';
        $condition['a.next_apr'] = !empty($this->id_mapping_role) ? $this->id_mapping_role : '0';

        // Total Record
        $total = $this->data($condition)->count_all_results();
        return $total;
    }

    public function insert_apr_ijin($data) {

        $data['nik'] = $this->nik_session;
        $data['add_tanggal'] = date('Y-m-d');
        $data['id_mapping_role'] = $this->id_mapping_role;

        return $this->db->insert($this->table8, $data);
    }

    public function save_approve($data, $id, $temp) {
        $this->db->trans_begin();

        $this->db->update($this->table, $data, array('permohonan_lembur_id' => $id));

        $data_approvel = array(
            'permohonan_lembur_id' => $id,
            'step' => $data['current_step'],
            'status' => $temp['temp_appr'],
            'keterangan' => $temp['catatan'],
            'status_step' => 3
        );
        $this->insert_apr_ijin($data_approvel);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }

    private function data_history_apr($condition = array(), $distinct = false) {
        $this->db->distinct($distinct);
        $this->db->select('a.*, c.nama_cabang, d.nama_unit_kerja, e.nama_jabatan, f.nama');
        $this->db->from($this->table8 . ' a');
        $this->db->join($this->table9 . ' b', ' a.id_mapping_role = b.id_mapping_role');
        $this->db->join($this->table3 . ' c', ' b.kd_cabang = c.kd_cabang');
        $this->db->join($this->table4 . ' d', ' b.kd_unit_kerja = d.kd_unit_kerja');
        $this->db->join($this->table5 . ' e', ' b.kd_jabatan = e.kd_jabatan');
        $this->db->join($this->table2 . ' f', ' a.nik = f.nik');

        $this->db->where_condition($condition);

        return $this->db;
    }

    public function get_data_history_apr($condition = array(), $order = '', $distinct = false) {
        if (!empty($order))
            $this->db->order_by($order);

        $this->data_history_apr($condition, $distinct);
        return $this->db->get();
    }

    public function tracking_approver_history($permohonan_lembur_id, $next_apr, $next_step, $unit_sdm, $status_step_current, $st_apr) {
        $history = $this->get_data_history_apr(array('a.permohonan_lembur_id' => $permohonan_lembur_id), 'a.apr_lembur_id', false);
        $tracking = '';
        $index = 0;

        foreach ($history->result() as $value) {
            $index++;
            $val = (array) $value;
            $tracking .= $this->tracking_button($val, $index);
        }

        if (!empty($next_step) && !in_array($st_apr, array('T'))) {
            $index++;
            $val = array();
            if ($next_apr->num_rows()) {
                $data_apr = $next_apr->row();
                $val = (array) $data_apr;

                $val['status_step'] = $status_step_current;
                $val['step'] = $next_step;
                $val['status'] = 'F';
                $tracking .= $this->tracking_button($val, $index);
            }
        }

        if (!empty($unit_sdm)) {
            $index++;
            $this->load->model('unit_kerja_model');
            $data_unit = $this->unit_kerja_model->get_by_id($unit_sdm);
            $val = array();

            if ($data_unit->num_rows()) {
                $unit = $data_unit->row();
                $val['nama_jabatan'] = '&nbsp;';
                $val['nama_unit_kerja'] = $unit->nama_unit_kerja;
                $val['nama_cabang'] = '&nbsp;';
                $val['status_step'] = 1;
                $val['step'] = $next_step;
                $val['status'] = 'F';
                $tracking .= $this->tracking_button($val, $index);
            }
        }

        return $tracking;
    }

    public function tracking_button($value, $index) {
        $tracking = '';
        if ($index != 1)
            $tracking .= '<a href="#" class="more" style="padding: 0px 5px;"><i class="icon-arrow-right"></i></a>';
        
        $color = hgenerator::$color_approve[$value['status']];
        $now = time();
        $key = isset($value['apr_lembur_id']) ? $value['apr_lembur_id'] : $now;

        /*
         * Panding : <i class="icon-time"></i>
         * Reading : <i class="icon-facetime-video"></i>
         * Proses : <i class="icon-legal"></i>
         */

        switch ($value['status_step']) {
            case 1:
                $ic = 'icon-time';
                break;
            case 2:
                $ic = 'icon-facetime-video';
                break;
            case 3:
                $ic = 'icon-legal';
                break;
            default:
                $ic = 'icon-remove-sign';
                break;
        }

        $tracking .= '<a href="#modal_start2_' . $key . '" role="button" data-toggle="modal" class="' . $color . ' btn"><span class="pull-left step"><i class="' . $ic . '"></i></span><span class="pull-left tracking-button" >' . $value['nama_jabatan'] . '<br>' . $value['nama_unit_kerja'] . '<br>' . $value['nama_cabang'] . '</span></a>';
        // $tracking .= '<a href="#modal_start2_' . $key . '" role="button" data-toggle="modal" class="' . $color . ' btn" style="margin-bottom:5px;"><span class="pull-left" style="padding:0px 10px 0 5px;">' . $value['nama_jabatan'] . '<br>' . $value['nama_unit_kerja'] . '<br>' . $value['nama_cabang'] . '</span></a>';

        $val_status = $index != 1 ? $value['status'] : '';

        switch ($val_status) {
            case 'T' :
                $st = 'Disetujui';
                break;
            case 'R' :
                $st = 'Ditolak';
                break;
            case 'B' :
                $st = 'Dikembalikan';
                break;
            case 'C' :
                $st = 'Dikoreksi';
                break;
            default:
                $st = 'Diajukan';
                break;
        }

        if ($key != $now) {
            $tracking .= '<div id="modal_start2_' . $key . '" class="modal hide toggle in" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="icon-remove"></i></button>
                <h3>Status Pengajuan</h3>
            </div>
            <div class="modal-body">
                <p><label style="font-weight:bold;width:100px;">Status </label>: ' . $st . '</p>
                <p><label style="font-weight:bold;width:100px;">Oleh </label>: ' . $value['nama'] . '</p>
                <p><label style="font-weight:bold;width:100px;">Waktu </label>: ' . hgenerator::switch_tanggal($value['add_tanggal'], 1) . '</p>
                <p><label style="font-weight:bold;width:100px;">Catatan </label>: ' . (!empty($value['keterangan']) ? $value['keterangan'] : '-') . '</p>
            </div>
            <div class="modal-footer">
                <a href="#" data-dismiss="modal" aria-hidden="true" class="btn blue">Tutup</a>
            </div>
        </div>';
        }

        return $tracking;
    }

    public function save_lkl($data) {

        $this->db->trans_begin();

        foreach ($data as $key => $value) {
            $this->db->update($this->table6, $value, array('lkl_id' => $key));
        }


        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }

}

/* End of file service_kendaraan_model.php */
/* Location: ./application/models/service_kendaraan_model.php */

