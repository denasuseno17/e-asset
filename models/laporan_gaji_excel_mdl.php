<?php 

class laporan_gaji_excel_mdl extends CI_Model {

    function laporan_gaji_excel_mdl() {
        parent::__construct();
    }

    public $limit;
    public $offset;
    private $pagesize = 10;

    function get_laporan_gaji_direksi() {
        $filter_cabang = "";
        $filter_user = "";
        $tahun = $this->input->post('tahun_c');
        $bulan = $this->input->post('bulan_c');
        $cabang = $this->input->post('cabang_c');
        $periode = $tahun . $bulan;
        $nama_cabang = "";


        $q_lev = $this->db->query("select nama_cabang  from hr_ref_cabang where kd_cabang='$cabang'");
        if ($q_lev->num_rows() > 0):
            $row_lev = $q_lev->row();
            $nama_cabang = $row_lev->nama_cabang;
        endif;

        if ($cabang != '') {
            $filter_cabang = $filter_cabang . " and  view_rekap_gaji.nama_cabang='$nama_cabang'";
        }
        if ($tahun != '') {
            $filter_user = $filter_user . " and view_rekap_gaji.periode='$periode'";
        }
        if ($tahun != '') {
            $filter_user = $filter_user . " and view_rekap_gaji.periode  ='$periode'";
        }

        $query = $this->db->query("select 
                DISTINCT(view_rekap_gaji.nik),            
                view_rekap_gaji.gaji_pegawai_id,
                view_rekap_gaji.nik,
                view_rekap_gaji.periode,
                view_rekap_gaji.nama,
                view_rekap_gaji.kd_level,
                view_rekap_gaji.nama_cabang,
                view_rekap_gaji.gaji_pokok,
                
                view_rekap_gaji.tunjangan_keluarga,
                view_rekap_gaji.tunjangan_kemahalan,
                view_rekap_gaji.tunjangan_perusahaan,
                view_rekap_gaji.tunjangan_jabatan,
                view_rekap_gaji.tunjangan_natura,
                view_rekap_gaji.tunjangan_pengobatan,
                view_rekap_gaji.tunjangan_transportasi,
                view_rekap_gaji.tunjangan_listrik_air,
                view_rekap_gaji.tunjangan_sewa_rumah,
                
                view_rekap_gaji.dana_pensiun,
                view_rekap_gaji.tht,
                view_rekap_gaji.jamsostek,
                view_rekap_gaji.pinjaman,
                view_rekap_gaji.iuran_koperasi,
                view_rekap_gaji.arisan_periska,    
                view_rekap_gaji.pot_yayasan_tht,
                view_rekap_gaji.jumlah_pengurang,
                
                view_rekap_gaji.penghasilan_netto_disetahunkan,
                view_rekap_gaji.pph_tahun,
                view_rekap_gaji.pph_bulan    
                from view_rekap_gaji
                where length(kd_level) > 2   $filter_user
                ");


        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
        }
        return $hasil;
    }

    function get_laporan_gaji_pegawai() {
        $filter_cabang = "";
        $filter_user = "";
        $tahun = $this->input->post('tahun_c');
        $bulan = $this->input->post('bulan_c');
        $cabang = $this->input->post('cabang_c');
        $periode = $tahun . $bulan;
        $nama_cabang = "";

        $q_lev = $this->db->query("select nama_cabang  from hr_ref_cabang where kd_cabang='$cabang'");
        if ($q_lev->num_rows() > 0):
            $row_lev = $q_lev->row();
            $nama_cabang = $row_lev->nama_cabang;
        endif;

        if ($cabang != '') {
            $filter_cabang = $filter_cabang . " and  view_rekap_gaji.nama_cabang='$nama_cabang'";
        }
        if ($tahun != '') {
            $filter_user = $filter_user . " and view_rekap_gaji.periode='$periode'";
        }
        if ($tahun != '') {
            $filter_user = $filter_user . " and view_rekap_gaji.periode  ='$periode'";
        }



        $query = $this->db->query("select 
                view_rekap_gaji.gaji_pegawai_id,
                view_rekap_gaji.nik,
                view_rekap_gaji.periode,
                view_rekap_gaji.nama,
                view_rekap_gaji.kd_level,
                view_rekap_gaji.nama_cabang,
                view_rekap_gaji.gaji_pokok,
                
                view_rekap_gaji.tunjangan_keluarga,
                view_rekap_gaji.tunjangan_kemahalan,
                view_rekap_gaji.tunjangan_perusahaan,
                view_rekap_gaji.tunjangan_jabatan,
                view_rekap_gaji.tunjangan_natura,
                view_rekap_gaji.tunjangan_pengobatan,
                view_rekap_gaji.tunjangan_transportasi,
                view_rekap_gaji.tunjangan_listrik_air,
                view_rekap_gaji.tunjangan_sewa_rumah,
                
                view_rekap_gaji.dana_pensiun,
                view_rekap_gaji.tht,
                view_rekap_gaji.jamsostek,
                view_rekap_gaji.pinjaman,
                view_rekap_gaji.iuran_koperasi,
                view_rekap_gaji.arisan_periska,    
                view_rekap_gaji.pot_yayasan_tht,
                view_rekap_gaji.jumlah_pengurang,
                
                view_rekap_gaji.penghasilan_netto_disetahunkan,
                view_rekap_gaji.pph_tahun,
                view_rekap_gaji.pph_bulan    
                from view_rekap_gaji
                where length(kd_level) < 3  $filter_user $filter_cabang");

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function get_nama_cabang() {
        $kd_cabang = $this->input->post('cabang_c');
        $query = $this->db->query("select nama_cabang from hr_ref_cabang where kd_cabang='$kd_cabang'");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil = $data->nama_cabang;
            }
            return $hasil;
        }
    }

    function get_data_potongan_periska() {

        $query = $this->db->query("select hr_setup_potongan_gaji.potongan_gaji_id,
            hr_setup_potongan_gaji.nik,
            hr_pegawai.nama,
            hr_ref_potongan_gaji.nama_potongan_gaji,
            hr_setup_potongan_gaji.nominal 
            from hr_setup_potongan_gaji
            left join hr_ref_potongan_gaji on hr_setup_potongan_gaji.kd_potongan_gaji=hr_ref_potongan_gaji.kd_potongan_gaji
            left join hr_pegawai on hr_setup_potongan_gaji.nik=hr_pegawai.nik
            where hr_setup_potongan_gaji.kd_potongan_gaji='3'");
        foreach ($query->result() as $data) {
            $hasil[] = $data;
        }
        return $hasil;
    }

}

?>