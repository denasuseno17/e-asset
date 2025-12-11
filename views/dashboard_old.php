<script type="text/javascript">
    $(function() {
        $('#box-title-ulang-tahun').click(function() {
            var status = $(this).attr('status');
            var new_status = '';
            var icon = '';
            if (status === 'open') {
                icon = '<i class="icon-plus"></i>';
                new_status = 'close';
            } else {
                icon = '<i class="icon-minus"></i>';
                new_status = 'open';
            }
            $('#keterangan-icon-ultah').html(icon);
            $(this).attr('status', new_status);
            $('#box-list-pegawai-yang-ulangtahun').slideToggle();
        });
    });
</script>
<div id="content" class="sidebar"> 
    <div class="inner_content">
        <div class="statistic clearfix">
            <div class="current_page pull-left">
                <span><i class="icon-laptop"></i>Selamat datang di Aplikasi HCIS</span>
            </div>
        </div>

        <div class="widgets_area">

            <div class="row-fluid">
                <div class="span5">
                    <div class="well light_blue">
                        <div class="well-header">
                            <h5>Notifikasi</h5>
                            <ul>
                                <li class="collapse_well"><a href="#"><i class="icon-minus"></i></a></li>
                            </ul>
                        </div>
                        <?php
                        $penghargaan = $data_penghargaan;
                        $pegawai = $data_pegawai;
                        $pangkat = $data_notf_pangkat;
                        $mutasi = $data_notf_mutasi;
                        $hukuman = $data_hukuman;
                        $phk = $data_phk;
                        $sppd = $data_sppd;
                        $cuti = $data_notif_cuti_approve;
                        $izin = $data_notif_izin_approve;
                        $sakit = $data_notif_sakit_approve;
                        $lembur = $data_notif_lembur_approve;
                        $penempatan = $data_penempatan;
                        $permintaan = $permintaan;
                        $tunjangan_kesehatan = $data_tunjangan_kesehatan;
                        $tunjangan_kematian = $data_tunjangan_kematian;
                        ?> 
                        <div class="well-content no_padding">
                            <ul class="rows">
                                <?php
                                $penghargaan = $data_penghargaan;
                                $pegawai = $data_pegawai;
                                $pangkat = $data_notf_pangkat;
                                $mutasi = $data_notf_mutasi;
                                $hukuman = $data_hukuman;
                                $phk = $data_phk;
                                $sppd = $data_sppd;
                                $cuti = $data_notif_cuti_approve;
                                $tunjangan_cuti = $data_notif_tunjangan_cuti;
                                $tunjangan_perjalanan_suci = $data_notif_tunjangan_perjalanan_suci;
                                $izin = $data_notif_izin_approve;
                                $sakit = $data_notif_sakit_approve;
                                $lembur = $data_notif_lembur_approve;
                                $penempatan = $data_penempatan;
                                $permintaan = $permintaan;
                                $tunjangan_kesehatan = $data_tunjangan_kesehatan;
                                $tunjangan_kematian = $data_tunjangan_kematian;

                                if ((count($pelatihan_expired) == 0) and ( $pegawai_mbt->num_rows == 0) and ( $pengajuan_diklat_peserta->num_rows == 0)
                                        and ( $pengajuan_diklat_penyelenggaraan->num_rows == 0) and ( $pengajuan_diklat_utk_sdm->num_rows == 0)
                                        and ( $masa_trainee->num_rows == 0)
                                        and ( $peserta_diklat->num_rows == 0) and ( $survey->num_rows == 0) and ( $total_pegawai == 0) and ( $konf_kebutuhan_karyawan->num_rows == 0)
                                        and ( $penghargaan == "0") and ( $pegawai == "0") and ( $pangkat == "0") and ( $mutasi == "0") and ( $hukuman == "0") and ( $phk == "0") and ( $sppd == "0") and ( $cuti == "0") and ( $permintaan == "0") and ( $prediksi_pensiun == "0") and ( $prediksi_level == "0")) {
                                    $style_add = "margin-bottom:300px";
                                    ?> 
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p>- Tidak Ada Notifikasi Untuk Anda -</p></li>
                                <?php } ?>                              

                                <?php
                                if ($peserta_diklat->num_rows > 0) {
                                    foreach ($peserta_diklat->result() as $data) {
                                        if ($data->tanggal_akhir >= date('Y-m-d')) {
                                            echo "<li><span class='icon warning'><i class='icon-bullhorn'></i></span><p><span class='style9'>";
                                            echo '<a>Anda harus mengikuti pelatihan ' . $data->nama_diklat . ' pada tanggal ' . hgenerator::switch_tanggal($data->tanggal_awal, 1) . ' s/d ' . hgenerator::switch_tanggal($data->tanggal_akhir, 1) . ' ' . ((!empty($data->tempat)) ? 'bertempat di ' . $data->tempat : ". <br><font color='red'>Tempat belum ditentukan, silahkan hubungi bagian Diklat</font>") . ' </a>';
                                            if ($data->is_elearning == 'T') {
                                                echo "<br><a>Melalui</a> <a href='" . $url_elearning . "'>aplikasi e-learning</a> ";
                                                if (!empty($data->key_student))
                                                    echo "<a>dengan enrollment key : " . $data->key_student . '</a>';
                                                else
                                                    echo ". <font color='red'>Enrollment key belum tersedia, silahkan hubungi bagian Diklat</font>";
                                            }
                                            echo "</p></li>";
                                        }
                                    }
                                }
                                ?>

                                <?php
                                if ($survey->num_rows > 0) {
                                    foreach ($survey->result() as $result_val) {
                                        if ($result_val->jml == 0) {
                                            ?>
                                            <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><span class="style9"><a href='<?php echo base_url('survey/isi/' . $result_val->survey_id); ?>'> Ikuti Survey <?php echo $result_val->nama_survey; ?> </a></p></li>
                                            <?php
                                        }
                                    }
                                    ?>

                                    <?php if ($masa_trainee->num_rows > 0) { ?>
                                        <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><span class="style9"><a href='<?php echo base_url('pegawai/?trainee=t'); ?>'>  Ada <?php echo $masa_trainee->num_rows; ?> Pegawai Trainee yg Akan diangkat </a></p></li>
                                    <?php } ?>

                                    <?php if (($penilaian_kinerja['total'] > 0) && ($this->access_right->otoritas('approve', true, 'pengajuan_penilaian'))) { ?>
                                        <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><span class="style9"><a href='<?php echo base_url('pengajuan_penilaian/proses_nilai'); ?>'>  Ada <?php echo $penilaian_kinerja['total']; ?> permohonan penilaian kinerja </a></p></li>
                                    <?php } ?>

                                    <!-- BEGIN : Notifikasi masa trainee pegawai yang menjelang habis -->
                                    <?php
                                    if ($this->session->userdata('is_sdm') == '1') {
                                        if ($masa_trainee_pegawai_habis > 0) {
                                            ?>

                                            <li><span class="icon warning"><i class="icon-bullhorn"></i></span>
                                                <p>
                                                    <span class="style9">
                                                        <a href='<?php echo base_url('pegawai_trainee'); ?>'>  Ada <?php echo $masa_trainee_pegawai_habis; ?> Pegawai yang masa Trainee-nya menjelang habis </a>
                                                    </span>    
                                                </p>
                                            </li>

                                            <?php
                                        }
                                    }
                                    ?>
                                    <!-- END : Notifikasi masa trainee pegawai yang menjelang habis -->

                                    <!-- BEGIN : Notifikasi MBT -->
                                    <?php
                                    if ($this->session->userdata('is_sdm') == '1') {
                                        if ($mbt > 0) {
                                            ?>

                                            <li><span class="icon warning"><i class="icon-bullhorn"></i></span>
                                                <p>
                                                    <span class="style9">
                                                        <a href='<?php echo base_url('mbt'); ?>'>  Ada <?php echo $mbt; ?> Pegawai yang menjelang Masa Bebas Tugas (MBT) </a>
                                                    </span>    
                                                </p>
                                            </li>

                                            <?php
                                        }
                                    }
                                    ?>
                                    <!-- END : Notifikasi MBT -->

                                    <!-- BEGIN : Notifikasi MPN -->
                                    <?php
                                    if ($this->session->userdata('is_sdm') == '1') {
                                        if ($mpn > 0) {
                                            ?>

                                            <li><span class="icon warning"><i class="icon-bullhorn"></i></span>
                                                <p>
                                                    <span class="style9">
                                                        <a href='<?php echo base_url('mbt#tabs-2'); ?>'>  Ada <?php echo $mpn; ?> Pegawai yang menjelang Masa Pensiun Normal (MPN) </a>
                                                    </span>    
                                                </p>
                                            </li>

                                            <?php
                                        }
                                    }
                                    ?>
                                    <!-- END : Notifikasi MPN -->

                                    <?php
                                    if ($spk_habis_berlaku->num_rows > 0) {
                                        $result_spk = $spk_habis_berlaku->result();
                                        ?>
                                        <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><span class="style9"><a href='<?php echo base_url('permintaan_sdm'); ?>'>  Masa berlaku SPK habis anda akan berakhir pada tanggal <?php echo hgenerator::switch_tanggal($result_spk[0]->akhir_berlaku_sk, 1); ?></a></p></li>
                                    <?php }
                                    ?>
                                <?php } else if ($permintaan > 0) { ?>
                                    <li><span class="icon info"><i class="icon-bullhorn"></i></span><p><span class="style9"><a href='<?php echo base_url() . "permintaan_pegawai_controller/persetujuan"; ?>'>  Ada <?php echo $permintaan ?> Pengajuan Permintaan pegawai , dan membutuhkan approval anda </a></p></li>
                                <?php } else if ($pegawai > 0) { ?>
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url() . "master_pegawai_controller/master_pegawai_controller/load_approval"; ?>'>   Ada <?php echo $pegawai ?> pegawai yang merubah data , dan membutuhkan Approval anda </a></p></li>
                                <?php } if ($pangkat > 0) { ?>   
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url() . "kenaikan_pangkat_controller/approval"; ?>'>  Ada <?php echo $pangkat ?> dokumen kenaikan level yang membutuhkan approval anda </a> </p></li> 
                                <?php } if ($mutasi > 0) { ?>  
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url() . "mutasi_controller/approval"; ?>'> &  Ada <?php echo $mutasi ?> dokumen mutasi jabatan yang membutuhkan approval anda </a></p></li>
                                <?php } if (($penghargaan > 0) && (($is_sdm <> '') && ($is_sdm == '1'))) { ?>  
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url() . "penghargaan_pegawai"; ?>'>   Ada <?php echo $penghargaan ?> dokumen penghargaan pegawai </a></p></li>
                                <?php } if ($hukuman > 0) { ?>  
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url() . "hukuman_pegawai"; ?>'>   Ada <?php echo $hukuman ?> dokumen hukuman pegawai </a>  </p></li>
                                <?php } if ($phk > 0) { ?> 
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url() . "phk/approval"; ?>'>    Ada <?php echo $phk ?> dokumen pengakhiran masa bakti pegawai yang membutuhkan approval anda </a> </p></li>
                                <?php } if ($sppd > 0) { ?> 
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url() . "phk/approval"; ?>'>    Ada <?php echo $phk ?> dokumen pengakhiran masa bakti pegawai yang membutuhkan approval anda </a> </p></li>
                                <?php } if ($cuti > 0) { ?> 
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url() . "cuti/approval"; ?>'>   Ada <?php echo $cuti ?> pengajuan cuti yang membutuhkan approval anda </a></p></li>
                                <?php } if ($tunjangan_cuti > 0) { ?> 
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url() . "tunjangan_cuti"; ?>'>   Ada <?php echo $tunjangan_cuti ?> pegawai yang harus diberikan tunjangan cuti tahunan dan hari besar</a></p></li>
                                <?php } if ($pengajuan_diklat_peserta->num_rows > 0) { ?> 
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url('pengajuan_diklat/proses_app'); ?>'>   Ada <?php echo $pengajuan_diklat_peserta->num_rows; ?> pegawai diajukan untuk mengikuti pelatihan dan membutuhkan approval anda</a></p></li>
                                <?php } if (($pengajuan_diklat_utk_sdm->num_rows > 0) && ($first_sdm == $this->session->userdata('nik_session'))) { ?> 
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url('diklat/pengajuan'); ?>'>   Ada <?php echo $pengajuan_diklat_utk_sdm->num_rows; ?> pengajuan pelatihan</a></p></li>
                                <?php } if ($pengajuan_diklat_penyelenggaraan->num_rows > 0) { ?> 
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url('diklat/pengajuan_app'); ?>'>   Ada <?php echo $pengajuan_diklat_penyelenggaraan->num_rows; ?> pengajuan penyelenggaraan pelatihan</a></p></li>
                                <?php } if ($tunjangan_perjalanan_suci > 0) { ?> 
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url() . "tunjangan_perjalanan_suci"; ?>'>   Ada <?php echo $tunjangan_perjalanan_suci ?> pegawai yang harus diberikan tunjangan perjalanan suci</a></p></li>
                                <?php } if ($izin > 0) { ?> 
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url() . "izin/approval"; ?>'>   Ada <?php echo $izin ?> pengajuan izin yang membutuhkan approval anda </a></p></li>
                                <?php } if ($sakit > 0) { ?> 
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url() . "sakit/approval"; ?>'>   Ada <?php echo $sakit ?> pengajuan keterangan sakit yang membutuhkan approval anda </a></p></li>
                                <?php } if ($lembur > 0) { ?> 
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url() . "lembur/approval"; ?>'>   Ada <?php echo $lembur ?> pengajuan lembur yang membutuhkan approval anda </a></p></li>
                                <?php } if ($prediksi_level > 0) { ?> 
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url() . "kenaikan_pangkat_controller/prediksi"; ?>'>   Ada <?php echo $prediksi_level ?> pegawai yang seharusnya mendapatkan kenaikan level </a></p></li>
                                <?php } if ($prediksi_pensiun > 0) { ?>
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url() . "phk/prediksi"; ?>'>  Ada <?php echo $prediksi_pensiun ?> pegawai yang akan memasuki masa pensiun pada bulan ini </a></p></li>
                                <?php } if (($pegawai_approval["total"] > 0) && ($is_sdm <> '' && $is_sdm == '1')) { ?>
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url('pegawai/add_approval'); ?>'>  Ada <?php echo $pegawai_approval["total"] ?> perubahan data pegawai yang membutuhkan approval anda </a></p></li>
                                <?php } if (($pegawai_mbt->num_rows > 0) && ($is_sdm <> '' && $is_sdm == '1')) { ?>
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url() . "mbt"; ?>'>  Ada <?php echo $pegawai_mbt->num_rows ?> pegawai yang memasuki Masa Bebas Tugas  </a></p></li>
                                <?php } if (($total_pegawai > 0) && ($is_sdm <> '' && $is_sdm == '1')) { ?>
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url() . "pegawai"; ?>'>  Ada <?php echo $total_pegawai ?> orang total keseluruhan pegawai  </a></p></li>
                                <?php } /* if (($get_kesalahan_pass > 0) && ($is_sdm <> '' && $is_sdm == '1')) { ?>
                                  <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url() . "user/"; ?>'>   Ada <?php echo $get_kesalahan_pass ?> user yang mengalami kesalahan password  melebihi batas maksimal  </a></p></li>
                                  <?php } */ ?>
                                <?php if ($tunjangan_kesehatan > 0 && (($is_sdm <> '') && ($is_sdm == '1'))) { ?> 
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url() . "tunjangan_kesehatan/approval"; ?>'>    Ada <?php echo $tunjangan_kesehatan ?> pengajuan tunjangan kesehatan pegawai yang membutuhkan approval anda </a> </p></li>
                                <?php } ?> 
                                <?php if ($tunjangan_kematian > 0 && (($is_sdm <> '') && ($is_sdm == '1'))) { ?> 
                                    <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p><a href='<?php echo base_url() . "tunjangan_kematian/approval"; ?>'>    Ada <?php echo $tunjangan_kematian ?> pengajuan tunjangan kematian pegawai yang membutuhkan approval anda </a> </p></li>
                                <?php } ?> 
                                <?php
                                if (count($pelatihan_expired) > 0) {
                                    for ($i = 0; $i < count($pelatihan_expired); $i++) {
                                        if ((!empty($pelatihan_expired[$i]['exp'])) or ( $pelatihan_expired[$i]['exp'] != '1000-01-01'))
                                            
                                            ?> 
                                        <li><span class="icon warning"><i class="icon-bullhorn"></i></span><p>
                                                <a>Masa berlaku Sertifikat Pelatihan 
                                                    <?php echo $pelatihan_expired[$i]['nama_diklat']; ?> habis pada tanggal <?php echo hgenerator::switch_tanggal($pelatihan_expired[$i]['exp'], 1); ?>
                                                </a>
                                            </p></li>
                                    <?php } ?> 
                                <?php } ?> 

                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row-fluid">
                <div class="span5">

                    <div class="well green">
                        <div class="well-header">
                            <h5>Pemberitahuan Perubahan Data</h5>
                            <ul>
                                <li class="collapse_well"><a href="#"><i class="icon-minus"></i></a></li>
                            </ul>
                        </div>
                        <div class="well-content no_padding">
                            <ul class="rows">
                                <?php
                                if ($notifikasi_perubahan_data->num_rows() > 0):
                                    foreach ($notifikasi_perubahan_data->result() as $value):
                                        ?>
                                        <li>
                                            <span class="icon warning"><i class="icon-bullhorn"></i></span>
                                            <p>
                                                <a href="<?php echo $value->link_url; ?>"><?php echo $value->keterangan; ?></a>

                                            </p>
                                            <span style="color: #809097;font-size: 9px;">Oleh : <?php echo $value->nama; ?>, <?php echo hgenerator::dateAgo($value->waktu); ?></span>
                                        </li>
                                        <?php
                                    endforeach;
                                else :
                                    ?>
                                    <li style="font-style: italic;color: #636363;">Tidak ada pemberitahuan perubahan data.</li>
                                <?php
                                endif;
                                ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <?php
            //jika ada berita
            if (isset($berita_perusahaan)) {
                ?>
                <div class="well-content no_padding">
                    <?php foreach ($berita_perusahaan as $berita) : ?>
                        <div class="chat_line">
                            <?php if (isset($berita_perusahaan)) { ?>
                                <p>
                                    <b><?php echo $berita['judul']; ?></b>
                                    <br/><?php echo $berita['publish']; ?> | Oleh : <i><?php echo $berita['nama']; ?></i>
                                </p>
                            <?php } ?>
                            <?php
                            echo substr($berita['berita'], 0, 300);
                            if (strlen($berita['berita']) > 100) {
                                echo '...';
                            }
                            ?>
                            <?php if (isset($berita['file'])) { ?>				  
                                <p><a href="<?php echo base_url(); ?>file/berita/perusahaan/<?php echo $berita['file']; ?>">Unduh File</a></p>
                            <?php } ?>
                            <?php
                            if (strlen($berita['berita']) > 100) {
                                echo '<a href="#full-width" data-toggle="modal">Baca selengkapnya</a>';
                                ?>
                                modal news 
                                <div id="full-width" class="modal container hide fade" tabindex="-1">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="icon-remove"></i></button>
                                        <h3><?php echo $berita['judul']; ?></h3>
                                    </div>
                                    <div class="modal-body">
                                        <?php echo $berita['berita']; ?>
                                    </div>
                                    <div class="modal-footer">
                                        <a href="#" data-dismiss="modal" aria-hidden="true" class="btn grey">Tutup</a>
                                    </div>
                                </div>
                                tutup modal news 


                            <?php } ?>

                        </div>
                    <?php endforeach; ?>
                </div>

            <?php } ?>
        </div>

        <div class="report-widgets hidden-480 hidden-768">
            <div class="row-fluid">
                <div class="span4">
                    <div class="widget yellow clearfix">
                        <div class="content">
                            <div class="icon">
                                <i class="icon-shopping-cart"></i>
                                Orders
                            </div>
                            <div class="value">
                                382
                            </div>
                        </div>
                        <a href="#" class="more"><i class="icon-arrow-right"></i></a>
                    </div>
                </div>
                <div class="span4">
                    <div class="widget orange clearfix">
                        <div class="content">
                            <div class="icon">
                                <i class="icon-globe"></i>
                                Visitors
                            </div>
                            <div class="value">
                                52.587
                            </div>
                        </div>
                        <a href="#" class="more"><i class="icon-arrow-right"></i></a>
                    </div>
                </div>
                <div class="span4">
                    <div class="widget dark_turq clearfix">
                        <div class="content">
                            <div class="icon">
                                <i class="icon-bar-chart"></i>
                                Earnings
                            </div>
                            <div class="value">
                                $253k
                            </div>
                        </div>
                        <a href="#" class="more"><i class="icon-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="sidebar"> <!-- Sidebar start -->
    <div class="inner_sidebar">
        <div class="tabs_container">
            <div class="tabs-content no_padding">
                <div class="tab-box no_padding" id="first">

                    <?php if (count($data_ultah) > 0) { ?>
                        <div class="widget_content">
                            <h5><i class="icon-gift"></i> Info Ulang Tahun</h5>
                            <div class="sidebar_widget">
                                <div class="alert alert-info" id="box-ultah" style="padding-right: 10px !important;">
                                    <div id="box-title-ulang-tahun" style="cursor: pointer;" status="close">
                                        <span id="keterangan-icon-ultah"><i class="icon-plus"></i></span>
                                        <?php
                                        echo '<span class="icon info"> Ada ' . $total_ultah . ' pegawai berulang tahun hari ini, klik untuk melihat. <br/>';
                                        ?>
                                    </div>
                                    <div id="box-list-pegawai-yang-ulangtahun" style="display: none;padding-top: 5px;margin-top: 5px; border-top: 1px dashed #3a87ad;overflow-y: scroll;max-height: 300px;">

                                        <?php
                                        $i = 1;
                                        foreach ($data_ultah as $ultah) {
                                            $umur = date('Y') - $ultah['tahun_lahir'];
                                            ?>
                                            <div style="border-bottom: 1px dashed #3a87ad;padding:  4px 0;">    
                                                <?php
                                                echo ' <b>' . $ultah['nama'] . ' (' . $ultah['nik'] . ')</b><br>';
                                                echo ' ' . hgenerator::switch_tanggal($ultah['tgl_lahir'], 1) . ' <b>(' . $umur . ' tahun)</b><br>';
                                                echo ' ' . $ultah['nama_jabatan'] . '<br>';
                                                echo ' ' . $ultah['nama_cabang'] . '<br>';
                                                ?>
                                            </div> 
                                        <?php }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                    <?php if (isset($berita_duka[0])) { ?>
                        <div class="widget_content">
                            <div class="sidebar_widget">
                                <div class="alert alert-error">
                                    <?php
                                    $i = 1;
                                    foreach ($berita_duka as $duka) :
                                        echo $duka['berita'];
                                        if ($i > 1)
                                            echo "<br>";
                                        $i++;
                                    endforeach;
                                    ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                    <div class="widget_content">
                        <h5><i class="icon-flag"></i> Berita Duka</h5>
                        <div class="sidebar_widget">
                        </div>
                    </div>
                </div>
            </div>
        </div> 
    </div> 


    <script type="text/javascript">
        var url = "http://<?php echo getenv('HTTP_HOST'); ?>/moodle/login/index.php?U=<?php echo $this->session->userdata('username') ?>&P=<?php echo $this->session->userdata('pass_session') ?>";
        $.get(url);
    </script>
    <?php
    $this->session->unset_userdata('pass_session');
    ?>
    <script>
        jQuery(document).ready(function($) {
            $('.footable').footable();
        });
    </script>