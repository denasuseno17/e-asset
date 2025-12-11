<?php

/**
 * Description of generator_helper
 *
 * @author Dena Agus Suseno
 */
class hgenerator {
    
    private static $npp_sparator = '-';
    private static $nama_hari = array('Mon' => 'Senin', 'Tue' => 'Selasa', 'Wed' => 'Rabu', 'Thu' => 'Kamis', 'Fri' => 'Jumat', 'Sat' => 'Sabtu', 'Sun' => 'Minggu');
    private static $jenis_sakit = array('ringan' => 'Ringan', 'sedang' => 'Sedang', 'berat' => 'Berat');
    private static $jenis_sanksi = array('ringan' => 'Ringan', 'sedang' => 'Sedang', 'berat' => 'Berat');
    private static $rawat_inap = array('T' => 'Ya', 'F' => 'Tidak');
    private static $tf = array('t' => 'Ya', 'f' => 'Tidak');
    // private static $status_approve = array('T' => 'Sudah Disetujui', 'F' => 'Sedang Diproses', 'R' => 'Ditolak', 'B' => 'Dikembalikan', 'C' => 'Dibatalkan', 'E' => 'Direvisi');
    private static $status_approve = array('T' => 'Sudah Disetujui', 'F' => 'Sedang Diproses', 'R' => 'Ditolak', 'C' => 'Dibatalkan', 'E' => 'Direvisi');
    public static $color_approve = array('T' => 'green', 'F' => 'grey', 'R' => 'red', 'B' => 'yellow', 'C' => '', 'E' => 'green');
    private static $keterangan_shift_detail = array('M' => 'Masuk', 'P' => 'Pulang', 'BO' => 'Break Out', 'BI' => 'Break In', 'WKM' => 'Waktu Khusus Mulai', 'WKS' => 'Waktu Khusu Selesai');
    public static $keterangan_shift_detail_lainnya = array('WKM', 'WKS');
    public static $kondisi_jam_absen = array('M' => 'min', 'BO' => 'min', 'BI' => 'min', 'P' => 'max');
    public static $kondisi_jam_absen_khusus = array('WKM' => 'min', 'WKS' => 'max');
    public static $font_awesome = array('icon-gift', 'icon-glass', 'icon-globe', 'icon-group', 'icon-hdd', 'icon-headphones', 'icon-print', 'icon-folder-open', 'icon-user');
    public static $st_active_kerja = array('t' => 'Aktif', 'f' => 'Tidak Aktif', 'd' => 'Tidak Bekerja', 'r' => 'Dikembalikan User');
    public static $st_active = array('t' => 'Aktif', 'f' => 'Tidak Aktif');
    public static $jenis_titipan = array('1' => 'Belum Terdaftar', '2' => 'Jamkesda', '3' => 'Baru Terdaftar');
    public static $st_bpjs = array('1' => 'Titipan', '2' => 'Bukan Titipan');
    public static $st_generate = array('t' => 'Sudah Disetujui', 'f' => 'Belum Disetujui');
    public static $st_ajukan = array('t' => 'Sudah Diajukan', 'f' => 'Belum Diajukan');
    public static $periode = array('1' => 'Periode', '2' => 'All');
    public static $periode_cetak = array('1' => 'Tanggal Absensi', '2' => 'Bulan Potong Gaji');
    public static $jenis_backup = array('mutasi' => 'Mutasi', 'resign' => 'Resign');
    public static $bpjsk_status = array('1' => 'Ada Nomor BPJS', '2' => 'Tidak Ada Nomor BPJS');
    public static $diklat_status = array('1' => 'Sudah Diklat', '2' => 'Belum Diklat');
    public static $jns_pengguna = array('1' => 'Konven', '2' => 'Syariah');
    public static $mutasi  = array('1' => 'Awal', '2' => 'Sekarang', '3' => 'Dikembalikan');
    public static $pegbackup  = array('1' => 'Backup', '2' => 'Pegawai');
    public static $tahun_umk = array('2016' => '2016', '2017' => '2017', '2018' => '2018', '2019' => '2019');
    public static $tahun_umk_lama = array('2016' => '2016', '2017' => '2017', '2017_lama' => '2017_lama');
    public static $st_bayar = array('C' => 'Cash', 'T' => 'Transfer');
    public static $beban_biaya = array('O' => 'OS', 'P' => 'Opex', 'T' => 'TK Lainnya');
    public static $opsi_rekening = array('S' => 'Sendiri', 'K' => 'Koordinator', 'D' => 'Daftar Transfer');      
    public static $st_pilihan = array('t' => 'Ya', 'f' => 'Tidak');
    public static $st_mutasi = array('1' => 'Mutasi', '2' => 'PJS', '3' => 'PGS', '4' => 'PLT', '5' => 'Tugas Khusus');
    public static $st_mutasi_sementara = array('2' => 'PJS', '3' => 'PGS', '4' => 'PLT', '5' => 'Tugas Khusus');
    public static $st_lokasi = array('t' => 'Provinsi Jawa Barat', 'f' => 'Diluar Jawa Barat');
    public static $jns_backup = array('s' => 'Saat Ditugaskan di Artdeco', 't' => 'Ditugaskan di dalam kota', 'f' => 'Ditugaskan di luar kota');
    public static $st_keluarga = array('Bujang' => 'Bujang', 'O/1' => 'O/1', 'K/0' => 'K/0', 'O/2' => 'O/2', 'K/1' => 'K/1', 'O/3' => 'O/3', 'K/2' => 'K/2', 'K/3' => 'K/3');
    public static $kelompok_jabatan = array('1' => 'Administrasi', '2' => 'Office Support', '3' => 'Jasa Satpam');
    public static $otoritas_data = array('D' => 'Diri Sendiri', 'K' => 'Koordinator', 'S' => 'Semua');
    public static $nama_agama = array('01' => 'Islam', '02' => 'Kristen Katolik', '03' => 'Kristen Protestan', '04' => 'Hindu', '05' => 'Budha', '06' => 'Konghuchu');
    public static $nama_bulan = array('Jan' => 'JANUARI', 'Feb' => 'FEBRUARI', 'Mar' => 'MARET', 'Apr' => 'APRIL', 'May' => 'MEI', 'Jun' => 'JUNI', 'Jul' => 'JULI', 'Aug' => 'AGUSTUS', 'Sep' => 'SEPTEMBER', 'Oct' => 'OKTOBER', 'Nov' => 'NOVEMBER', 'Dec' => 'DESEMBER');
    public static $nama_bangsa = array('WNI' => 'WNI', 'WNA' => 'WNA');
    public static $nama_gender = array('2' => 'Laki-laki', '1' => 'Perempuan');
    public static $nama_gender2 = array('L' => 'Laki-laki', 'P' => 'Perempuan');
    public static $nama_cuti = array('besar' => 'Cuti Besar', 'tahun' => 'Cuti Tahunan');
    public static $nama_kawin = array('BK' => 'Belum Kawin', 'K' => 'Kawin', 'J' => 'Janda', 'D' => 'Duda');
    public static $nama_pajak = array('TK' => 'TK', 'K0' => 'K0', 'K1' => 'K1', 'K2' => 'K2', 'K3' => 'K3', 'C' => 'Cerai');
    public static $nama_darah = array('A' => 'A', 'B' => 'B', 'AB' => 'AB', 'O' => 'O');
    public static $kategori_lembur = array('Mon' => 'Senin', 'Tue' => 'Selasa', 'Wed' => 'Rabu', 'Thu' => 'Kamis', 'Fri' => 'Jumat', 'L' => 'Hari Libur/Hari Istirahat Mingguan', 'LN' => 'Hari Libur Nasional', 'CB' => 'Cuti Bersama');
    public static $cuti_default = array(4, 5, 6, 7, 8);
    public static $lulus = array('A' => 'Sangat Baik', 'B' => 'Baik', 'C' => 'Cukup', 'D' => 'Buruk', 'E' => 'Sangat Buruk');
    public static $status_keluarga = array('Kandung' => 'Kandung', 'Angkat' => 'Angkat');
    public static $kelompok_penghargaan = array('1' => 'Periodik ', '2' => 'Khusus');
    public static $jenis_dokumen = array('KK' => 'Kartu Keluarga', 'AL' => 'Akta Kelahiran', 'BK' => 'Buku Nikah');
    public static $jenis_dokumen_jabatan = array('NP' => 'Nota Dinas', 'SK' => 'SK', 'ST' => 'SURAT TUGAS', 'SPK' => 'SPK');
    public static $jenis_spj = array('1' => 'SPJ', '2' => 'Insentif', '3' => 'Penginapan');
    public static $jenis_dokumen_pengguna = array('NP' => 'Nota Dinas', 'SK' => 'SK', 'ST' => 'SURAT TUGAS', 'SPK' => 'SPK');
    public static $satuan_waktu = array('hari' => 'Hari', 'bulan' => 'Bulan', 'tahun' => 'Tahun');
    public static $satuan_nominal = array('rupiah' => 'Rupiah', 'persen' => 'Persen');
    public static $kelas_plafond = array("Kelas I" => "Kelas I", "Kelas II" => "Kelas II", "Kelas III" => "Kelas III", "VIP" => "VIP", "VVIP" => "VVIP");
    public static $kategori_perawatan = array('inap' => 'Rawat Inap', 'jalan' => 'Rawat Jalan', 'kacamata' => 'Kacamata', 'checkup' => 'General Checkup');
    public static $kategori_penyakit = array('ringan' => 'Ringan', 'berat' => 'Berat');
    public static $publish = array('P' => 'Published', 'U' => 'Unpublished');
    public static $status_pengajuan = array("k" => "Keluarga", "p" => "Pegawai");
    public static $status_apr = array("T" => "Disetujui", "F" => "Ditolak", "O" => "Diproses");
    public static $status_apr_conf = array("T" => "Setujui", "F" => "Tolak");
    public static $status_apr_pengajuan = array("0" => "Sedang Diproses", "T" => "Disetujui", "F" => "Tidak Disetujui", "C" => "Dibatalkan");
    public static $jenis_ijin = array("t" => "Memotong Cuti", "f" => "Tidak memotong cuti");
    public static $kategori_bonus = array("Reward Kinerja" => "Reward Kinerja", "Triwulan" => "Triwulan", "Khusus" => "Khusus");
    public static $jenis_bonus = array("Reward Kinerja" => "Reward Kinerja", "Triwulan" => "Triwulan", "Jasa Produksi" => "Jasa Produksi", "Khusus" => "Khusus");
    public static $status_apr_diklat = array("T" => "Disetujui", "F" => "Tidak Disetujui", "0" => "Sedang Diproses");
    public static $pilihan_nilai = array("Pegawai" => "Pegawai", "Pengurus" => "Pengurus", "Pegawai & Pengurus" => "Pegawai & sPengurus");
    public static $pilihan_jenis = array("npp" => "NPP", "cabang" => "Cabang");
    public static $status_koreksi = array("lebih" => "Lebih", "kurang" => "Kurang");
    public static $status_jenis_seragam = array("Uang" => "Uang", "Barang" => "Barang");
    public static $status_meninggal = array("p" => "Pegawai", "k" => "Keluarga");
    public static $keterangan_absen = array("Upacara" => "Upacara", "Ceramah" => "Ceramah", "Senam" => "Senam", "Tarawih" => "Tarawih");
    public static $jenjang_gaji = array('1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5');
    public static $ketpegawai = array('b' => 'Baru', 'l' => 'Lama', 'r' => 'Resign');
    public static $milik = array('1' => 'PT. Artdeco Sejahtera Abadi', '2' => 'Investor');
    public static $periodeminggu = array('1' => 'minggu ke-1', '2' => 'minggu ke-2', '3' => 'minggu ke-3', '4' => 'minggu ke-4', '5' => 'minggu ke-5');        
    # Added : Sept, 17 2014 <Dena Agus Suseno>
    public static $status_tunjangan_cuti = array("1" => "Sedang di Proses", "2" => "Di setujui", "3" => "Di tolak");
    public static $status_apr_perjalanan_dinas = array("1" => "Sedang di proses", "2" => "Sudah di setujui", "3" => "Sudah verifikasi", "4" => "Sedang di laksanakan", "5" => "Sudah di laksanakan", "6" => "Closing", "7" => "Di tolak", "8" => "Draft");
    public static $status_pelaku_perj_dinas = array("F" => "Sedang di proses", "T" => "Di setujui", "R" => "Di tolak");
    # End added

    # Added : Aug, 24 2015
    public static $status_pembayaran = array('1' => "Belum Dibayar", '2' => "Sudah Dibayar");
    
    public static $filter_options = array(
        'box-tanggal' => 'Tanggal',
        'box-bulan' => 'Bulan',
        'box-tahun' => 'Tahun'
    );
    public static $filter_options2 = array(
        'box-tanggal' => 'Tanggal',
        'box-bulan' => 'Bulan',
        'box-tahun' => 'Tahun'
    );

    public static $bulancaps_options = array(
        '01' => 'JANUARI',
        '02' => 'FEBRUARI',
        '03' => 'MARET',
        '04' => 'APRIL',
        '05' => 'MEI',
        '06' => 'JUNI',
        '07' => 'JULI',
        '08' => 'AGUSTUS',
        '09' => 'SEPTEMBER',
        '10' => 'OKTOBER',
        '11' => 'NOVEMBER',
        '12' => 'DESEMBER'
    );


    public static $bulansapotong_options = array(
        '01' => 'Jan',
        '02' => 'Feb',
        '03' => 'Mar',
        '04' => 'Apr',
        '05' => 'May',
        '06' => 'Jun',
        '07' => 'Jul',
        '08' => 'Aug',
        '09' => 'Sep',
        '10' => 'Oct',
        '11' => 'Nov',
        '12' => 'Des'
    );

    public static $bulan_options = array(
        '01' => 'Januari',
        '02' => 'Februari',
        '03' => 'Maret',
        '04' => 'April',
        '05' => 'Mei',
        '06' => 'Juni',
        '07' => 'Juli',
        '08' => 'Agustus',
        '09' => 'September',
        '10' => 'Oktober',
        '11' => 'November',
        '12' => 'Desember'
    );

    public static $kolom_options = array(
        '1' => 'A',
        '2' => 'B',
        '3' => 'C',
        '4' => 'D',
        '5' => 'E',
        '6' => 'F',
        '7' => 'G',
        '8' => 'H',
        '9' => 'I',
        '10' => 'J',
        '11' => 'K',
        '12' => 'L',
        '13' => 'M',
        '14' => 'N',
        '15' => 'O',
        '16' => 'P',
        '17' => 'Q',
        '18' => 'R',
        '19' => 'S',
        '20' => 'T',
        '21' => 'U',
        '22' => 'V',
        '23' => 'W',
        '24' => 'X',
        '25' => 'Y',
        '26' => 'Z',
        '27' => 'AA',
        '28' => 'AB',
        '29' => 'AC',
        '30' => 'AD',
        '31' => 'AE',
        '32' => 'AF',
        '33' => 'AG',
        '34' => 'AH',
        '35' => 'AI',
        '36' => 'AJ',
        '37' => 'AK',
        '38' => 'AL',
        '39' => 'AM',
        '40' => 'AN',
        '41' => 'AO',
        '42' => 'AP',
        '43' => 'AQ',
        '44' => 'AR',
        '45' => 'AS',
        '46' => 'AT',
        '47' => 'AU',
        '48' => 'AV',
        '49' => 'AW',
        '50' => 'AX',
        '51' => 'AZ',
        '52' => 'BA',
        '52' => 'BB',
        '54' => 'BC',
        '55' => 'BD',
        '56' => 'BE',
        '57' => 'BF',
        '58' => 'BG',
        '59' => 'BH',
        '60' => 'BI',
        '61' => 'BJ',
        '62' => 'BK',
        '63' => 'BL',
        '64' => 'BM',
        '65' => 'BN',
        '66' => 'BO',
        '67' => 'BP',
        '68' => 'BQ',
        '69' => 'BR',
        '70' => 'BS',
        '71' => 'BT',
        '72' => 'BU',
        '73' => 'BP',
        '74' => 'BW',
        '75' => 'BX',
        '76' => 'BY'
    );


    public static $opsi_penentuan_pengganti = array(
        'id' => 'Identifikasi',
        'pl' => 'Penunjukan Langsung'
    );
    public static $hbt = array('H' => 'Hari', 'B' => 'Bulan', 'T' => 'Tahun');
    public static $jenis_pengambilan_cuti = array('1' => "Tahun Berjalan", '2' => "Persekot", '3' => 'Penangguhan');
    public static $jenis_kompetensi = array("1" => "Pendidikan",
        "2" => "Kompetensi keahlian",
        "3" => "Level/Pangkat",
        "4" => "Pengalaman"
    );
    public static $jenis_analisis_kesenjangan = array(
        '1' => "1 Pegawai dengan 1 Jabatan",
        '2' => "1 Pegawai dengan n Jabatan yang memiliki gap tertentu (%)",
        '3' => "1 Jabatan dengan n Pegawai yang memiliki gap tertentu (%)"
    );
    public static $jenis_uang_kue = array(
        '1' => "Uang Tunai",
        '2' => "Natura"
    );
    public static $ororitas_data = array(
        '1' => "Self",
        '2' => "Hierarchy",
        '3' => "Group",
        '4' => "All"
    );
    public static $status_lajang = array(
        'l' => "Lajang",
        'm' => "Menikah",
        'd' => "Duda/Janda"
    );
    public static $status_pk = array(
        'p' => "Pegawai",
        'k' => "Keluarga"
    );
    public static $rek_pembayaran = array(
        'p' => "Rekening Pegawai",
        'o' => "Rekening Lain"
    );
    public static $jenis_uang_pengganti = array(
        54303 => "Rawat Inap",
        54304 => "Rawat Jalan",
        54305 => "Kacamata",
        54306 => "Prothesa Gigi",
        54307 => "Medical Check Up"
    );
    public static $jenis_kamar_rs = array(
        '1' => 'Biasa', '2' => 'ICU'
    );
    public static $jenis_fasilitas_kacamata = array(
        '1' => 'Frame', '2' => 'Lensa / Softlens'
    );
    public static $posisi_ttd = array(
        'L' => 'Kiri', 'C' => 'Tengah', 'R' => 'Kanan'
    );
    public static $status_penghasilan = array(
        'gaji' => "pt",
        'rapel' => "pt",
        'honorarium' => "pt",
        'tunjangan_perumahan' => "pt",
        'tunjangan_telepon' => "pt",
        'tunjangan_lembur' => "pt",
        'tunjangan_satpam' => "pt",
        'tunjangan_uang_makan' => "pt",
        'tunjangan_uang_kue' => "pt",
        'tunjangan_penampilan' => "pt",
        'tunjangan_kemahalan' => "pt",
        'tunjangan_teller' => "pt",
        'uang_kesehatan' => "ptt",
        'uang_cuti' => "ptt",
        'reward' => "ptt",
        'thr' => "ptt",
        'jasa_produksi' => "ptt",
        'uang_duka' => "ptt",
        'rangkap_jabatan' => "ptt",
        'pakaian_sepatu' => "ptt",
        'onh' => "ptt",
        'masa_kerja' => "ptt"
    );
    public static $status_gross_up_penghasilan = array(
        'gaji' => true,
        'rapel' => true,
        'honorarium' => true,
        'tunjangan_perumahan' => true,
        'tunjangan_telepon' => false,
        'tunjangan_lembur' => false,
        'tunjangan_satpam' => true,
        'tunjangan_uang_makan' => false,
        'tunjangan_uang_kue' => false,
        'tunjangan_penampilan' => false,
        'tunjangan_kemahalan' => false,
        'tunjangan_teller' => false,
        'uang_kesehatan' => true,
        'uang_cuti' => false,
        'reward' => false,
        'thr' => false,
        'jasa_produksi' => false,
        'uang_duka' => false,
        'rangkap_jabatan' => false,
        'pakaian_sepatu' => false,
        'onh' => false,
        'masa_kerja' => false
    );
    public static $jenis_grafik = array(
        'column' => 'Kolom',
        'pie' => 'Pie'
    );

    public static function st_mutasi_sementara($kode = '', $default = '--Pilih Jenis Mutasi--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$st_mutasi_sementara);
            } else {
                return self::$st_mutasi_sementara;
            }
        } else {
            return isset(self::$st_mutasi_sementara[$kode]) ? self::$st_mutasi_sementara[$kode] : '-';
        }
    }

    public function go_date($date, $add = '+0', $status = 'day') {
        $kalkulasi = $date . ' ' . $add . ' ' . $status;
        return date('Y-m-d', strtotime($kalkulasi));
    }

    public static function dateAgo($date) {
        $ts = strtotime($date);
        $tsYmdDate = strtotime(date('Y-m-d 00:00:00', $ts));

        $tsNow = time();
        $dateNow = date('Y-m-d H:i:s', $tsNow);
        $tsYmdNow = strtotime(date('Y-m-d 00:00:00', $tsNow));

        $diff = ($tsYmdNow - $tsYmdDate) / (60 * 60 * 24);

        if ($diff == '1') {
            return "kemarin jam " . date('H:i:s', $ts);
        } else {

            $diff = abs($tsNow - $ts);

            $seconds = $diff;
            $minutes = floor($diff / 60);
            $hours = floor($minutes / 60);
            $days = floor($hours / 24);

            if ($seconds < 60) {
                return "$seconds detik yang lalu";
            } elseif ($minutes < 60) {
                return ($minutes == 1) ? "semenit yang lalu" : "$minutes menit yang lalu";
            } elseif ($hours < 24) {
                return ($hours == 1) ? "sejam yang lalu" : "$hours jam yang lalu";
            } else {
                return 'tanggal ' . date('d-m-Y H:i:s', strtotime($date));
            }
        }
    }

    public static function status_persekot($st) {
        return $st == 'p' ? 'Ya' : 'Tidak';
    }

    public static function render_button_group($list = array()) {
        $bg = '';
        foreach ($list as $value) {
            $bg .= '<div class="btn-group">';
            $bg .= $value;
            $bg .= '</div>';
        }
        return $bg;
    }

    public static function switch_tanggal($tanggal, $format = '') {
        if (!empty($tanggal)) {
            switch ($format) {
                case 1:
                    list($a, $b, $c) = explode('-', date('d-M-Y', strtotime($tanggal)));
                    $b = self::$nama_bulan[$b];
                    $date = $a . ' ' . $b . ' ' . $c;
                    break;

                case 2:
                    list($a, $b, $c) = explode('-', $tanggal);
                    $date = $c . '/' . $b . '/' . $a;
                    break;

                case 3:
                    list($a, $b, $c) = explode('-', date('d-M-Y', strtotime($tanggal)));
                    $b = self::$nama_bulan[$b];
                    $c = right($c,2);
                    $date = $b . '-' . $c;
                    break;

                default:
                    list($a, $b, $c) = explode('-', $tanggal);
                    $date = $c . '-' . $b . '-' . $a;
                    break;
            }

            return $date;
        } else {
            return '';
        }
    }

    public static function array_to_option($array = array(), $selected = '') {
        $option = '';
        foreach ($array as $key => $value) {
            $sel = '';
            if ($key == $selected)
                $sel = 'selected="selected"';

            $option .= '<option value="' . $key . '" ' . $sel . '>' . $value . '</option>';
        }
        return $option;
    }

    public static function jenis_grafik($kode = '', $default = '--Pilih--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$jenis_grafik);
            } else {
                return self::$jenis_grafik;
            }
        } else {
            return isset(self::$jenis_grafik[$kode]) ? self::$jenis_grafik[$kode] : '-';
        }
    }

    public static function tf($kode = '', $default = '--Pilih--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$tf);
            } else {
                return self::$tf;
            }
        } else {
            return isset(self::$tf[$kode]) ? self::$tf[$kode] : '-';
        }
    }

    public static function jenis_uang_kue($kode = '', $default = '--Pilih Jenis Pencairan--', $key = '') {
        if (empty($kode)) {

            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$jenis_uang_kue);
            } else {
                return self::$jenis_uang_kue;
            }
        } else {
            return isset(self::$jenis_uang_kue[$kode]) ? self::$jenis_uang_kue[$kode] : '-';
        }
    }

    public static function hbt($kode = '', $default = '--Pilih Satuan Waktu--', $key = '') {
        if (empty($kode)) {

            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$hbt);
            } else {
                return self::$hbt;
            }
        } else {
            return isset(self::$hbt[$kode]) ? self::$hbt[$kode] : '-';
        }
    }

    public static function jenis_kamar_rs($kode = '', $default = '--Pilih Jenis Kamar--', $key = '') {
        if (empty($kode)) {

            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$jenis_kamar_rs);
            } else {
                return self::$jenis_kamar_rs;
            }
        } else {
            return isset(self::$jenis_kamar_rs[$kode]) ? self::$jenis_kamar_rs[$kode] : '-';
        }
    }

    public static function jenis_fasilitas_kacamata($kode = '', $default = '--Pilih Fasilitas--', $key = '') {
        if (empty($kode)) {

            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$jenis_fasilitas_kacamata);
            } else {
                return self::$jenis_fasilitas_kacamata;
            }
        } else {
            return isset(self::$jenis_fasilitas_kacamata[$kode]) ? self::$jenis_fasilitas_kacamata[$kode] : '-';
        }
    }

    public static function opsi_penentuan_pengganti($kode = '', $default = '--Pilih Penentuan Pengganti--', $key = '') {
        if (empty($kode)) {

            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$opsi_penentuan_pengganti);
            } else {
                return self::$opsi_penentuan_pengganti;
            }
        } else {
            return isset(self::$opsi_penentuan_pengganti[$kode]) ? self::$opsi_penentuan_pengganti[$kode] : '-';
        }
    }

    public static function nama_hari($kode = '', $default = '--Pilih Hari--', $key = '') {
        if (empty($kode)) {

            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$nama_hari);
            } else {
                return self::$nama_hari;
            }
        } else {
            return isset(self::$nama_hari[$kode]) ? self::$nama_hari[$kode] : '-';
        }
    }

    public static function jenis_pengambilan_cuti($kode = '', $default = '--Pilih Jenis Pengambilan Cuti--', $key = '') {
        if (empty($kode)) {

            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$jenis_pengambilan_cuti);
            } else {
                return self::$jenis_pengambilan_cuti;
            }
        } else {
            return isset(self::$jenis_pengambilan_cuti[$kode]) ? self::$jenis_pengambilan_cuti[$kode] : '-';
        }
    }

    public static function jenis_ijin($kode = '', $default = '--Pilih Jenis Ijin--', $key = '') {
        if (empty($kode)) {

            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$jenis_ijin);
            } else {
                return self::$jenis_ijin;
            }
        } else {
            return isset(self::$jenis_ijin[$kode]) ? self::$jenis_ijin[$kode] : '-';
        }
    }

    public static function cuti_default() {
        return self::$cuti_default;
    }

    public static function kategori_lembur($kode = '', $default = '--Pilih Kategori Lembur--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$kategori_lembur);
            } else {
                return self::$kategori_lembur;
            }
        } else {
            return isset(self::$kategori_lembur[$kode]) ? self::$kategori_lembur[$kode] : '-';
        }
    }

    public static function jenis_sakit($kode = '', $default = '--Pilih Jenis Sakit--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$jenis_sakit);
            } else {
                return self::$jenis_sakit;
            }
        } else {
            return isset(self::$jenis_sakit[$kode]) ? self::$jenis_sakit[$kode] : '-';
        }
    }

    public static function jenis_sanksi($kode = '', $default = '--Pilih Kelompok Sanksi--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$jenis_sanksi);
            } else {
                return self::$jenis_sanksi;
            }
        } else {
            return isset(self::$jenis_sanksi[$kode]) ? self::$jenis_sanksi[$kode] : '-';
        }
    }

    public static function status_apr_conf($kode = '', $default = '--Pilih Jenis Sakit--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$status_apr_conf);
            } else {
                return self::$status_apr_conf;
            }
        } else {
            return isset(self::$status_apr_conf[$kode]) ? self::$status_apr_conf[$kode] : '-';
        }
    }

    public static function st_active($kode = '', $default = '--Pilih Status--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$st_active);
            } else {
                return self::$st_active;
            }
        } else {
            return isset(self::$st_active[$kode]) ? self::$st_active[$kode] : '-';
        }
    }

    public static function st_active_kerja($kode = '', $default = '--Pilih Status--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$st_active_kerja);
            } else {
                return self::$st_active_kerja;
            }
        } else {
            return isset(self::$st_active_kerja[$kode]) ? self::$st_active_kerja[$kode] : '-';
        }
    }

    public static function st_bpjs($kode = '', $default = '--Pilih Status--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$st_bpjs);
            } else {
                return self::$st_bpjs;
            }
        } else {
            return isset(self::$st_bpjs[$kode]) ? self::$st_bpjs[$kode] : '-';
        }
    }

    public static function jenis_titipan($kode = '', $default = '--Pilih Status--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$jenis_titipan);
            } else {
                return self::$jenis_titipan;
            }
        } else {
            return isset(self::$jenis_titipan[$kode]) ? self::$jenis_titipan[$kode] : '-';
        }
    }


    public static function st_generate($kode = '', $default = '--Pilih Status--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$st_generate);
            } else {
                return self::$st_generate;
            }
        } else {
            return isset(self::$st_generate[$kode]) ? self::$st_generate[$kode] : '-';
        }
    }

    public static function st_ajukan($kode = '', $default = '--Pilih Status--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$st_ajukan);
            } else {
                return self::$st_ajukan;
            }
        } else {
            return isset(self::$st_ajukan[$kode]) ? self::$st_ajukan[$kode] : '-';
        }
    }

    public static function periode($kode = '', $default = '--Pilih Periode--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$periode);
            } else {
                return self::$periode;
            }
        } else {
            return isset(self::$periode[$kode]) ? self::$periode[$kode] : '-';
        }
    }

    public static function jenis_backup($kode = '', $default = '--Pilih Jenis--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$jenis_backup);
            } else {
                return self::$jenis_backup;
            }
        } else {
            return isset(self::$jenis_backup[$kode]) ? self::$jenis_backup[$kode] : '-';
        }
    }


    public static function bpjsk_status($kode = '', $default = '--Pilih Jenis--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$bpjsk_status);
            } else {
                return self::$bpjsk_status;
            }
        } else {
            return isset(self::$bpjsk_status[$kode]) ? self::$bpjsk_status[$kode] : '-';
        }
    }

    public static function diklat_status($kode = '', $default = '--Pilih Jenis--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$diklat_status);
            } else {
                return self::$diklat_status;
            }
        } else {
            return isset(self::$diklat_status[$kode]) ? self::$diklat_status[$kode] : '-';
        }
    }


    public static function mutasi($kode = '', $default = '--Pilih Mutasi--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$mutasi);
            } else {
                return self::$mutasi;
            }
        } else {
            return isset(self::$mutasi[$kode]) ? self::$mutasi[$kode] : '-';
        }
    }

    public static function pegbackup($kode = '', $default = '--Pilih Pegawai/Backup--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$pegbackup);
            } else {
                return self::$pegbackup;
            }
        } else {
            return isset(self::$pegbackup[$kode]) ? self::$pegbackup[$kode] : '-';
        }
    }

    public static function periode_cetak($kode = '', $default = '--Pilih Periode Berdasarkan--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$periode_cetak);
            } else {
                return self::$periode_cetak;
            }
        } else {
            return isset(self::$periode_cetak[$kode]) ? self::$periode_cetak[$kode] : '-';
        }
    }


    public static function jns_pengguna($kode = '', $default = '--Pilih--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$jns_pengguna);
            } else {
                return self::$jns_pengguna;
            }
        } else {
            return isset(self::$jns_pengguna[$kode]) ? self::$jns_pengguna[$kode] : '-';
        }
    }

    public static function tahun_umk($kode = '', $default = '--Pilih Tahun--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$tahun_umk);
            } else {
                return self::$tahun_umk;
            }
        } else {
            return isset(self::$tahun_umk[$kode]) ? self::$tahun_umk[$kode] : '-';
        }
    }


    public static function tahun_umk_penyesuaian($kode = '', $default = '--Pilih Tahun UMK Penyesuaian--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$tahun_umk);
            } else {
                return self::$tahun_umk;
            }
        } else {
            return isset(self::$tahun_umk[$kode]) ? self::$tahun_umk[$kode] : '-';
        }
    }

    public static function tahun_umk_lama($kode = '', $default = '--Pilih Tahun UMK Lama--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$tahun_umk_lama);
            } else {
                return self::$tahun_umk_lama;
            }
        } else {
            return isset(self::$tahun_umk_lama[$kode]) ? self::$tahun_umk_lama[$kode] : '-';
        }
    }

    public static function st_bayar($kode = '', $default = '--Pilih Pembayaran--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$st_bayar);
            } else {
                return self::$st_bayar;
            }
        } else {
            return isset(self::$st_bayar[$kode]) ? self::$st_bayar[$kode] : '-';
        }
    }


    public static function beban_biaya($kode = '', $default = '--Pilih Beban Biaya--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$beban_biaya);
            } else {
                return self::$beban_biaya;
            }
        } else {
            return isset(self::$beban_biaya[$kode]) ? self::$beban_biaya[$kode] : '-';
        }
    }
    public static function opsi_rekening($kode = '', $default = '--Pilih Rekening--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$opsi_rekening);
            } else {
                return self::$opsi_rekening;
            }
        } else {
            return isset(self::$opsi_rekening[$kode]) ? self::$opsi_rekening[$kode] : '-';
        }
    }

    public static function st_pilihan($kode = '', $default = '--Pilih Status--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$st_pilihan);
            } else {
                return self::$st_pilihan;
            }
        } else {
            return isset(self::$st_pilihan[$kode]) ? self::$st_pilihan[$kode] : '-';
        }
    }

    public static function st_lokasi($kode = '', $default = '--Pilih Lokasi--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$st_lokasi);
            } else {
                return self::$st_lokasi;
            }
        } else {
            return isset(self::$st_lokasi[$kode]) ? self::$st_lokasi[$kode] : '-';
        }
    }

    public static function jns_backup($kode = '', $default = '--Pilih Jenis--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$jns_backup);
            } else {
                return self::$jns_backup;
            }
        } else {
            return isset(self::$jns_backup[$kode]) ? self::$jns_backup[$kode] : '-';
        }
    }


    public static function bulan_options($kode = '', $default = '--Pilih Bulan--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$bulan_options);
            } else {
                return self::$bulan_options;
            }
        } else {
            return isset(self::$bulan_options[$kode]) ? self::$bulan_options[$kode] : '-';
        }
    }
    
    public static function kolom_options($kode = '', $default = '--Pilih Kolom--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$kolom_options);
            } else {
                return self::$kolom_options;
            }
        } else {
            return isset(self::$kolom_options[$kode]) ? self::$kolom_options[$kode] : '-';
        }
    }

    public static function bulancaps_options($kode = '', $default = '--Pilih Bulan--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$bulancaps_options);
            } else {
                return self::$bulancaps_options;
            }
        } else {
            return isset(self::$bulancaps_options[$kode]) ? self::$bulancaps_options[$kode] : '-';
        }
    }

    public static function bulansapotong_options($kode = '', $default = '--Pilih Bulan--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$bulansapotong_options);
            } else {
                return self::$bulansapotong_options;
            }
        } else {
            return isset(self::$bulansapotong_options[$kode]) ? self::$bulansapotong_options[$kode] : '-';
        }
    }

    public static function keterangan_absen($kode = '', $default = '--Pilih Keterangan--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$keterangan_absen);
            } else {
                return self::$keterangan_absen;
            }
        } else {
            return isset(self::$keterangan_absen[$kode]) ? self::$keterangan_absen[$kode] : '-';
        }
    }

    public static function jenis_mutasi($jenis) {
        if (!empty($jenis)) {
            switch ($jenis) {
                case '1':
                    $date = "Mutasi";
                    break;
                case '2':
                    $date = "PJS";
                    break;
                case '3':
                    $date = "PGS";
                    break;
                case '4':
                    $date = "PLT";
                    break;
                case '5':
                    $date = "Tugas Khusus";
                    break;
            }

            return $date;
        } else {
            return '-';
        }
    }

    public static function st_keluarga($kode = '', $default = '--Pilih Status Keluarga--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$st_keluarga);
            } else {
                return self::$st_keluarga;
            }
        } else {
            return isset(self::$st_keluarga[$kode]) ? self::$st_keluarga[$kode] : '-';
        }
    }

    public static function otoritas_data($kode = '', $default = '--Pilih Otoritas Data--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$otoritas_data);
            } else {
                return self::$otoritas_data;
            }
        } else {
            return isset(self::$otoritas_data[$kode]) ? self::$otoritas_data[$kode] : '-';
        }
    }

    public static function kelompok_jabatan($kode = '', $default = '--Pilih Kelompok--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$kelompok_jabatan);
            } else {
                return self::$kelompok_jabatan;
            }
        } else {
            return isset(self::$kelompok_jabatan[$kode]) ? self::$kelompok_jabatan[$kode] : '-';
        }
    }

    public static function rawat_inap($kode = '', $default = '--Pilih Status--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$rawat_inap);
            } else {
                return self::$rawat_inap;
            }
        } else {
            return isset(self::$rawat_inap[$kode]) ? self::$rawat_inap[$kode] : '-';
        }
    }

    public static function keterangan_shift_detail($kode = '', $default = '--Pilih Status--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$keterangan_shift_detail);
            } else {
                return self::$keterangan_shift_detail;
            }
        } else {
            return isset(self::$keterangan_shift_detail[$kode]) ? self::$keterangan_shift_detail[$kode] : '-';
        }
    }

    public static function statu_approve($kode = '', $default = '--Pilih Status--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$status_approve);
            } else {
                return self::$status_approve;
            }
        } else {
            return isset(self::$status_approve[$kode]) ? self::$status_approve[$kode] : '-';
        }
    }

    public static function opsi_agama($kode = '', $default = '--Pilih Agama--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$nama_agama);
            } else {
                return self::$nama_agama;
            }
        } else {
            return isset(self::$nama_agama[$kode]) ? self::$nama_agama[$kode] : '-';
        }
    }

    public static function opsi_pk($kode = '', $default = '--Pilih Pegawai/Keluarga--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$status_pk);
            } else {
                return self::$status_pk;
            }
        } else {
            return isset(self::$status_pk[$kode]) ? self::$status_pk[$kode] : '-';
        }
    }

    public static function opsi_rek_pembayaran($kode = '', $default = '--Pilih Rekening Pembayaran--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$rek_pembayaran);
            } else {
                return self::$rek_pembayaran;
            }
        } else {
            return isset(self::$rek_pembayaran[$kode]) ? self::$rek_pembayaran[$kode] : '-';
        }
    }

    public static function jenis_uang_pengganti($kode = '', $default = '--Pilih Jenis Uang Pengganti--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$jenis_uang_pengganti);
            } else {
                return self::$jenis_uang_pengganti;
            }
        } else {
            return isset(self::$jenis_uang_pengganti[$kode]) ? self::$jenis_uang_pengganti[$kode] : '-';
        }
    }

    public static function opsi_status_keluarga($kode = '', $default = '--Pilih Jenis Status--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$status_keluarga);
            } else {
                return self::$status_keluarga;
            }
        } else {
            return isset(self::$status_keluarga[$kode]) ? self::$status_keluarga[$kode] : '-';
        }
    }

    public static function opsi_kebangsaaan($kode = '', $default = '--Pilih Kebangsaan--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$nama_bangsa);
            } else {
                return self::$nama_bangsa;
            }
        } else {
            return isset(self::$nama_bangsa[$kode]) ? self::$nama_bangsa[$kode] : '-';
        }
    }


    public static function opsi_pajak($kode = '', $default = '--Pilih Status Pajak--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$nama_pajak);
            } else {
                return self::$nama_pajak;
            }
        } else {
            return isset(self::$nama_pajak[$kode]) ? self::$nama_pajak[$kode] : '-';
        }
    }


    public static function opsi_kawin($kode = '', $default = '--Pilih Status Pernikahan--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$nama_kawin);
            } else {
                return self::$nama_kawin;
            }
        } else {
            return isset(self::$nama_kawin[$kode]) ? self::$nama_kawin[$kode] : '-';
        }
    }

    public static function opsi_level_salary($kode = '', $default = '--Pilih Level Gaji--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$jenjang_gaji);
            } else {
                return self::$jenjang_gaji;
            }
        } else {
            return isset(self::$jenjang_gaji[$kode]) ? self::$jenjang_gaji[$kode] : '-';
        }
    }

    public static function opsi_goldar($kode = '', $default = '--Pilih Golongan Darah--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$nama_darah);
            } else {
                return self::$nama_darah;
            }
        } else {
            return isset(self::$nama_darah[$kode]) ? self::$nama_darah[$kode] : '-';
        }
    }


    public static function opsi_ketpegawai($kode = '', $default = '--Pilih Ket Pegawai--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$ketpegawai);
            } else {
                return self::$ketpegawai;
            }
        } else {
            return isset(self::$ketpegawai[$kode]) ? self::$ketpegawai[$kode] : '-';
        }
    }

    public static function opsi_milik($kode = '', $default = '--Pilih Investor--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$milik);
            } else {
                return self::$milik;
            }
        } else {
            return isset(self::$milik[$kode]) ? self::$milik[$kode] : '-';
        }
    }

    public static function opsi_periodeminggu($kode = '', $default = '--Pilih Ket Pegawai--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$periodeminggu);
            } else {
                return self::$periodeminggu;
            }
        } else {
            return isset(self::$periodeminggu[$kode]) ? self::$periodeminggu[$kode] : '-';
        }
    }

    public static function opsi_status_pengajuan($kode = '', $default = '--Pilih--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$status_apr);
            } else {
                return self::$status_apr;
            }
        } else {
            return isset(self::$status_apr[$kode]) ? self::$status_apr[$kode] : '-';
        }
    }

    public static function opsi_jenis_pengajuan($kode = '', $default = '--Pilih--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$status_pengajuan);
            } else {
                return self::$status_pengajuan;
            }
        } else {
            return isset(self::$status_pengajuan[$kode]) ? self::$status_pengajuan[$kode] : '-';
        }
    }

    public static function opsi_apr_pengajuan($kode = '', $default = '--Pilih--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$status_apr_pengajuan);
            } else {
                return self::$status_apr_pengajuan;
            }
        } else {
            return isset(self::$status_apr_pengajuan[$kode]) ? self::$status_apr_pengajuan[$kode] : '-';
        }
    }

    public static function opsi_status_diklat($kode = '', $default = '--Pilih--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$status_apr_diklat);
            } else {
                return self::$status_apr_diklat;
            }
        } else {
            return isset(self::$status_apr_diklat[$kode]) ? self::$status_apr_diklat[$kode] : '-';
        }
    }

    public static function opsi_gender($kode = '', $default = '--Pilih Jenis Kelamin--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$nama_gender);
            } else {
                return self::$nama_gender;
            }
        } else {
            return isset(self::$nama_gender[$kode]) ? self::$nama_gender[$kode] : '-';
        }
    }

    public static function opsi_gender2($kode = '', $default = '--Pilih Jenis Kelamin--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$nama_gender2);
            } else {
                return self::$nama_gender2;
            }
        } else {
            return isset(self::$nama_gender2[$kode]) ? self::$nama_gender2[$kode] : '-';
        }
    }

    public static function opsi_cuti($kode = '', $default = '--Pilih Jenis Cuti--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$nama_cuti);
            } else {
                return self::$nama_cuti;
            }
        } else {
            return isset(self::$nama_cuti[$kode]) ? self::$nama_cuti[$kode] : '-';
        }
    }

    public static function opsi_kategori_penyakit($kode = '', $default = '--Pilih Jenis Kategori--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$kategori_penyakit);
            } else {
                return self::$kategori_penyakit;
            }
        } else {
            return isset(self::$kategori_penyakit[$kode]) ? self::$kategori_penyakit[$kode] : '-';
        }
    }

    public static function opsi_publish($kode = '', $default = '--Pilih--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$publish);
            } else {
                return self::$publish;
            }
        } else {
            return isset(self::$publish[$kode]) ? self::$publish[$kode] : '-';
        }
    }

    public static function opsi_kategori_bonus($kode = '', $default = '--Pilih--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$kategori_bonus);
            } else {
                return self::$kategori_bonus;
            }
        } else {
            return isset(self::$kategori_bonus[$kode]) ? self::$kategori_bonus[$kode] : '-';
        }
    }

    public static function opsi_jenis_bonus($kode = '', $default = '--Pilih--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$jenis_bonus);
            } else {
                return self::$jenis_bonus;
            }
        } else {
            return isset(self::$jenis_bonus[$kode]) ? self::$jenis_bonus[$kode] : '-';
        }
    }

    public static function opsi_pilihan_nilai($kode = '', $default = '', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$pilihan_nilai);
            } else {
                return self::$pilihan_nilai;
            }
        } else {
            return isset(self::$pilihan_nilai[$kode]) ? self::$pilihan_nilai[$kode] : '-';
        }
    }

    public static function opsi_pilihan_jenis($kode = '', $default = '', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$pilihan_jenis);
            } else {
                return self::$pilihan_jenis;
            }
        } else {
            return isset(self::$pilihan_jenis[$kode]) ? self::$pilihan_jenis[$kode] : '-';
        }
    }

    public static function opsi_pilihan_status_koreksi($kode = '', $default = '', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$status_koreksi);
            } else {
                return self::$status_koreksi;
            }
        } else {
            return isset(self::$status_koreksi[$kode]) ? self::$status_koreksi[$kode] : '-';
        }
    }

    public static function opsi_pilihan_jenis_seragam($kode = '', $default = '', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$status_jenis_seragam);
            } else {
                return self::$status_jenis_seragam;
            }
        } else {
            return isset(self::$status_jenis_seragam[$kode]) ? self::$status_jenis_seragam[$kode] : '-';
        }
    }

    public static function opsi_status_uang_duka($kode = '', $default = '', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$status_meninggal);
            } else {
                return self::$status_meninggal;
            }
        } else {
            return isset(self::$status_meninggal[$kode]) ? self::$status_meninggal[$kode] : '-';
        }
    }

    public function merge_array($array1 = array(), $array2 = array()) {
        $array = array();
        foreach ($array1 as $key => $value) {
            $array[$key] = $value;
        }
        foreach ($array2 as $key => $value) {
            $array[$key] = $value;
        }
        return $array;
    }

    public static function rupiah($number) {
        return is_numeric($number) ? number_format($number, 2, ',', '.') : '';
    }

    public static function encode_npp($npp) {
        return str_replace(' ', self::$npp_sparator, $npp);
    }

    public static function decode_npp($npp) {
        return str_replace(self::$npp_sparator, ' ', $npp);
    }

    public static function datetime_diff($str_interval = '', $start = '', $end = '') {

        $start = date('Y-m-d H:i:s', strtotime($start));
        $end = date('Y-m-d H:i:s', strtotime($end));
        $d_start = new DateTime($start);
        $d_end = new DateTime($end);
        $diff = $d_start->diff($d_end);

        $year = $diff->format('%y');

        $month = $diff->format('%m');
        $day = $diff->format('%d');
        $hour = $diff->format('%h');
        $min = $diff->format('%i');
        $sec = $diff->format('%s');

        switch ($str_interval) {
            case "y":
                $month = $month > 0 ? round($month / 12, 0) : 0;
                $day = $day > 0 ? round($day / 365, 0) : 0;
                $total = $year + $month / 12 + $day / 365;
                break;
            case "m":
                $day = $day > 0 ? round($day / 30, 0) : 0;
                $hour = $hour > 0 ? round($hour / 24, 0) : 0;
                $total = $year * 12 + $month + $day + $hour;
                break;
            case "d":
                $hour = $hour > 0 ? round($hour / 24, 0) : 0;
                $min = $min > 0 ? round($min / 60, 0) : 0;
                $total = ($year * 365) + ($month * 30) + $day + $hour + $min;
                break;
            case "h":
                $min = $min > 0 ? round($min / 60, 0) : 0;
                $total = ((($year * 365) + ($month * 30) + $day) * 24) + $hour + $min;
                break;
            case "i":
                $sec = $sec > 0 ? round($sec / 60, 0) : 0;
                $total = ((((($year * 365) + ($month * 30) + $day) * 24) + $hour) * 60) + $min + $sec;
                break;
            case "s":
                $total = ((((($year * 365) + ($month * 30) + $day) * 24 + $hour) * 60 + $min) * 60) + $sec;
                break;
        }

        if (strtotime($start) < strtotime($end))
            $total = $total > 0 ? -1 * $total : 0;

        $temp_total = $total;
        if ((string) $temp_total == 'NAN')
            $total = 0;

        return $total;
    }

    /*
     * A mathematical decimal difference between two informed dates 
     *
     * Author: Sergio Abreu
     * Website: http://sites.sitesbr.net
     *
     * Features: 
     * Automatic conversion on dates informed as string.
     * Possibility of absolute values (always +) or relative (-/+)
     */

    public static function s_datediff($str_interval, $dt_menor, $dt_maior, $relative = false) {

        $dt_maior_temp = $dt_maior;
        $dt_menor_temp = $dt_menor;

        if (is_string($dt_menor))
            $dt_menor = date_create($dt_menor);
        if (is_string($dt_maior))
            $dt_maior = date_create($dt_maior);

        $diff = date_diff($dt_menor, $dt_maior, !$relative);

        switch ($str_interval) {
            case "y":
                $total = $diff->y + $diff->m / 12 + $diff->d / 365.25;
                break;
            case "m":
                $total = $diff->y * 12 + $diff->m + $diff->d / 30 + $diff->h / 24;
                break;
            case "d":
                $h = $diff->h > 0 ? $diff->h / 24 : 0;
                $i = $diff->i > 0 ? $diff->i / 60 : 0;
                $total = $diff->y * 365.25 + $diff->m * 30 + $diff->d + $h + $i;
                break;
            case "h":
                $total = ($diff->y * 365.25 + $diff->m * 30 + $diff->d) * 24 + $diff->h + $diff->i / 60;
                break;
            case "i":
                $total = (($diff->y * 365.25 + $diff->m * 30 + $diff->d) * 24 + $diff->h) * 60 + $diff->i + $diff->s / 60;
                break;
            case "s":
                $total = ((($diff->y * 365.25 + $diff->m * 30 + $diff->d) * 24 + $diff->h) * 60 + $diff->i) * 60 + $diff->s;
                break;
        }


// if ($diff->invert)
// return -1 * round($total, 0);
// else
// return round($total, 0);

        $total = round($total, 0);
        if (strtotime($dt_menor_temp) < strtotime($dt_maior_temp))
            $total = -1 * $total;

        return $total;
    }

    # fungsi testing, digunakan di model nppgp_model

    public function hitung_umur($tanggal_lahir) {
        $date1 = new DateTime(date(('Y-m-d')));
        $date2 = new DateTime($tanggal_lahir);
        $interval = $date1->diff($date2);
        $selisih = $interval->y . " tahun, " . $interval->m . " bulan, " . $interval->d . " hari ";

        return $selisih;
    }

    public function hitung_masa_kerja($tanggal_awal, $tanggal_akhir) {
        $date1 = new DateTime(date(('Y-m-d'), strtotime($tanggal_awal)));
        $date2 = new DateTime($tanggal_akhir);
        $interval = $date1->diff($date2);
        $selisih = $interval->y . " tahun, " . $interval->m . " bulan, " . $interval->d . " hari ";

        return $selisih;
    }

    public static function form_dropdown_image($name = '', $options = array(), $selected = array(), $extra = '') {
        $dropdown_print_options = array();
        $dropdown_print_options_icon = array();

        foreach ($options as $key => $value) {
            $dropdown_print_options[$key] = isset($value['title']) ? $value['title'] : '';
            $dropdown_print_options_icon[$key] = isset($value['icon']) ? $value['icon'] : '';
        }

        return form_dropdown($name, $dropdown_print_options, $selected, $extra, 'icon', $dropdown_print_options_icon);
    }

    public static function minute_to_hours($time, $format) {
        settype($time, 'integer');
        if ($time < 1) {
            return;
        }
        $hours = floor($time / 60);
        $minutes = ($time % 60);
        return sprintf($format, $hours, $minutes);
    }

    
    public static function switch_number($number) {
        $pecah_titik = str_replace('.', '', $number);
        $uang = explode(',', $pecah_titik);
        return !empty($uang[0]) ? $uang[0] : 0;
    }

    public static function switch_number2($number) {
        $pecah_titik = str_replace(',', '', $number);
        $uang = explode('.', $pecah_titik);
        return !empty($uang[0]) ? $uang[0] : 0;
    }

    public static function switch_number3($number) {
        
        $pecah_titik = str_replace('.', '', $number);
        $uang = str_replace(',', '.', $pecah_titik);
        //print_debug($uang);      
        return $uang;
    }

    public static function font_awesome($kode = '', $default = '--Pilih Icon--', $key = '') {
        $font_list = array();
        $font_source = FCPATH . 'icon/icon-list.txt';

        if (file_exists($font_source)) {
            $font_content = file_get_contents($font_source);
            $font_list = explode(',', $font_content);
        }

        if (empty($kode)) {
            $data = array();
            foreach ($font_list as $value) {
                $value = trim($value);
                $data[$value] = $value;
            }
            if (!empty($default)) {
                return self::merge_array(array($key => $default), $data);
            } else {
                return $data;
            }
        }
    }

    public static function list_month($default = '--Pilih Bulan--') {
        $options = array('' => $default, 1 => "JANUARI", 2 => "FEBRUARI", 3 => "MARET", 4 => "APRIL", 5 => "MEI", 6 => "JUNI", 7 => "JULI", 8 => "AGUSTUS", 9 => "SEPTEMBER", 10 => "OKTOBER", 11 => "NOVEMBER", 12 => "DESEMBER");
        return $options;
    }




    public static function list_year($default = '--Pilih Tahun--', $start = 2016, $end = 2024) {
        $options = array();

        if (!empty($default))
            $options[''] = $default;

        if ($start >= $end) {
            for ($start; $start >= $end; $start--) {
                $options[$start] = $start;
            }
        } else {
            for ($start; $start <= $end; $start++) {
                $options[$start] = $start;
            }
        }

        return $options;
    }

    public static function nama_bulan($key) {
        $month = self::list_month();
        return $month[$key];
    }

    public static function opsi_lulus($kode = '', $default = '--Pilih--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$lulus);
            } else {
                return self::$lulus;
            }
        } else {
            return isset(self::$lulus[$kode]) ? self::$lulus[$kode] : '-';
        }
    }

    public static function opsi_penghargaan($kode = '', $default = '--Pilih Kelompok--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$kelompok_penghargaan);
            } else {
                return self::$kelompok_penghargaan;
            }
        } else {
            return isset(self::$kelompok_penghargaan[$kode]) ? self::$kelompok_penghargaan[$kode] : '-';
        }
    }

    public static function opsi_dokumen($kode = '', $default = '--Pilih Jenis Dokumen--', $key = '') {
        if (empty($kode)) {

            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$jenis_dokumen);
            } else {
                return self::$jenis_dokumen;
            }
        } else {
            return isset(self::$jenis_dokumen[$kode]) ? self::$jenis_dokumen[$kode] : '-';
        }
    }

    public static function opsi_dokumen_jabatan($kode = '', $default = '--Pilih Jenis Dokumen--', $key = '') {
        if (empty($kode)) {

            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$jenis_dokumen_jabatan);
            } else {
                return self::$jenis_dokumen_jabatan;
            }
        } else {
            return isset(self::$jenis_dokumen_jabatan [$kode]) ? self::$jenis_dokumen_jabatan [$kode] : '-';
        }
    }


    public static function opsi_jns_spj($kode = '', $default = '--Pilih Jenis--', $key = '') {
        if (empty($kode)) {

            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$jenis_spj);
            } else {
                return self::$jenis_spj;
            }
        } else {
            return isset(self::$jenis_spj [$kode]) ? self::$jenis_spj [$kode] : '-';
        }
    }


    public static function opsi_dokumen_pengguna($kode = '', $default = '--Pilih Jenis Dokumen--', $key = '') {
        if (empty($kode)) {

            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$jenis_dokumen_pengguna);
            } else {
                return self::$jenis_dokumen_pengguna;
            }
        } else {
            return isset(self::$jenis_dokumen_pengguna [$kode]) ? self::$jenis_dokumen_pengguna [$kode] : '-';
        }
    }

    public static function opsi_satuan_waktu($kode = '', $default = '--Pilih--', $key = '') {
        if (empty($kode)) {

            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$satuan_waktu);
            } else {
                return self::$satuan_waktu;
            }
        } else {
            return isset(self::$satuan_waktu[$kode]) ? self::$satuan_waktu[$kode] : '-';
        }
    }

    public static function opsi_kelas_plafond($kode = '', $default = '--Pilih--', $key = '') {
        if (empty($kode)) {

            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$kelas_plafond);
            } else {
                return self::$kelas_plafond;
            }
        } else {
            return isset(self::$kelas_plafond[$kode]) ? self::$kelas_plafond[$kode] : '-';
        }
    }

    public static function opsi_satuan_nominal($kode = '', $default = '--Pilih--', $key = '') {
        if (empty($kode)) {

            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$satuan_nominal);
            } else {
                return self::$satuan_nominal;
            }
        } else {
            return isset(self::$satuan_nominal[$kode]) ? self::$satuan_nominal[$kode] : '-';
        }
    }

    public static function opsi_kategori_perawatan($kode = '', $default = '--Pilih--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$kategori_perawatan);
            } else {
                return self::$kategori_perawatan;
            }
        } else {
            return isset(self::$kategori_perawatan[$kode]) ? self::$kategori_perawatan[$kode] : '-';
        }
    }

    public static function opsi_kompetensi($kode = '', $default = '--Pilih Jenis--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$jenis_kompetensi);
            } else {
                return self::$jenis_kompetensi;
            }
        } else {
            return isset(self::$jenis_kompetensi[$kode]) ? self::$jenis_kompetensi[$kode] : '-';
        }
    }

    public static function opsi_lajang($kode = '', $default = '--Pilih Status pernikahan--', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$status_lajang);
            } else {
                return self::$status_lajang;
            }
        } else {
            return isset(self::$status_lajang[$kode]) ? self::$status_lajang[$kode] : '-';
        }
    }

    # Added     : Aug, 06 2014
    # By        : Candra

    public static function opsi_status_apr_perjalanan_dinas($kode = '', $default = '', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$status_apr_perjalanan_dinas);
            } else {
                return self::$status_apr_perjalanan_dinas;
            }
        } else {
            return isset(self::$status_apr_perjalanan_dinas[$kode]) ? self::$status_apr_perjalanan_dinas[$kode] : '-';
        }
    }

    public static function opsi_status_pelaku_perj_dinas($kode = '', $default = '', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$status_pelaku_perj_dinas);
            } else {
                return self::$status_pelaku_perj_dinas;
            }
        } else {
            return isset(self::$status_pelaku_perj_dinas[$kode]) ? self::$status_pelaku_perj_dinas[$kode] : '-';
        }
    }

    # End added

    public static function opsi_status_pembayaran_stpd($kode = '', $default = '', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$status_pembayaran_stpd);
            } else {
                return self::$status_pembayaran_stpd;
            }
        } else {
            return isset(self::$status_pembayaran_stpd[$kode]) ? self::$status_pembayaran_stpd[$kode] : '-';
        }
    }

    public static function opsi_status_tunjangan_cuti($kode = '', $default = '', $key = '') {
        if (empty($kode)) {
            if (!empty($default)) {
                return self::merge_array(array($key => $default), self::$status_tunjangan_cuti);
            } else {
                return self::$status_tunjangan_cuti;
            }
        } else {
            return isset(self::$status_tunjangan_cuti[$kode]) ? self::$status_tunjangan_cuti[$kode] : '-';
        }
    }

    public static function alpha_increment($str, $add) {
        for ($i = 0; $i < $add; $i++) {
            $str++;
        }
        return $str;
    }

    public static function option_multiple($select_cabang) {
        $multiple = "";
        foreach ($select_cabang as $key => $value) {
            if ($key > 0)
                $multiple .= ",";

            $multiple .= "'$value'";
        }

        return $multiple;
    }
    public static function GetLabelFromTable($table, $condition = array(), $label = '')
    {
        $ci = &get_instance();
        if ($table) {
            $query = $ci->db->get_where($table, $condition);
            if ($query->num_rows() > 0) {
                return $query->row($label);
            }
            else {
                return FALSE;
            }
        }
        else {
            return FALSE;
        }
    }

}

/* End of file hgenerator_helper.php */
/* Location: ./application/helpers/hgenerator_helper.php */
