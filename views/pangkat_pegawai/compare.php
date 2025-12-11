<!--
        author : Dena Agus Suseno 
        last edited : 23.12.03 - 12.51
-->

<div class="row-fluid compare">
    <div class="span6">
        <div class="well-content no_padding">
            <div class="navbar-inner">
                <ul class="nav nav-tabs">
                    <li class="active"><a href="#drildowntab1<?php echo $kode; ?>" data-toggle="tab">Data Pokok Pribadi</a></li>
                    <li><a href="#drildowntab2<?php echo $kode; ?>" data-toggle="tab">Data Keluarga</a></li>
                    <li><a href="#drildowntab3<?php echo $kode; ?>" data-toggle="tab">Data Pendidikan</a></li>
                    <li><a href="#drildowntab4<?php echo $kode; ?>" data-toggle="tab">Data Pelatihan</a></li>
                    <li><a href="#drildowntab5<?php echo $kode; ?>" data-toggle="tab">Data Karir</a></li>
                </ul>
            </div>
            <div class="tab-content">
                <div class="tab-pane active" id="drildowntab1<?php echo $kode; ?>">
                    <div class="inner_content">
                        <div class="widgets_area">
                            <div class="row-fluid">
                                <div class="box-title">
                                    <?php echo (isset($title)) ? $title : 'Untitle'; ?>
                                </div>
                                <div class="box-content">
                                    <?php
                                    $hidden_form = array('id' => !empty($id) ? $id : '');
                                    echo form_open_multipart($form_action, array('id' => 'finput-manual', 'class' => 'form-horizontal'), $hidden_form);
                                    ?>
                                    <div class="form_row">
                                        <label class="field_name align_right">NPP : </label>
                                        <div class="field">
                                            <span class="field_value"><b><?php echo $default[0]->nik; ?></b></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Jenis Pegawai : </label>
                                        <div class="field">
                                            <span class="field_value"><?php echo $default[0]->status_kepegawaian; ?></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Nama Lengkap (tanpa gelar): </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->nama) && empty($default[1]->nama) ? '#FF0000' : ''; ?>'><?php echo $default[0]->nama; ?></font></span>
                                            <span class="help-inline">
                                                <font color='#FFA500'>
                                                <b><?php echo ((isset($default[1]->name)) && (strtolower($default[1]->name) != strtolower($default[0]->name))) ? $default[1]->name : '' ?></b>
                                                </font>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Gelar Depan : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->g_depan) && empty($default[1]->g_depan) ? '#FF0000' : ''; ?>'><?php echo $default[0]->g_depan; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo isset($default[1]->g_depan) && ($default[0]->g_depan != $default[1]->g_depan) ? ($default[1]->g_depan != '' ? $default[1]->g_depan : '*dihapus') : ''; ?></b></font></span>
                                        </div>

                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Gelar Belakang :</label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->g_belakang) && empty($default[1]->g_belakang) ? '#FF0000' : ''; ?>'><?php echo $default[0]->g_belakang; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo isset($default[1]->g_belakang) && $default[0]->g_belakang != $default[1]->g_belakang ? ($default[1]->g_belakang != '' ? $default[1]->g_belakang : '*dihapus') : ''; ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Tempat Lahir : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->tmp_lahir) && empty($default[1]->tmp_lahir) ? '#FF0000' : ''; ?>'><?php echo $default[0]->tmp_lahir; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->tmp_lahir) && ($default[0]->tmp_lahir != $default[1]->tmp_lahir) ? $default[1]->tmp_lahir : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Tanggal Lahir : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->tmp_lahir) && empty($default[1]->tgl_lahir) ? '#FF0000' : ''; ?>'><?php echo hgenerator::switch_tanggal($default[0]->tgl_lahir); ?></font></span>
                                            <?php
                                            $tgl0 = hgenerator::switch_tanggal($default[0]->tgl_lahir);
                                            $tgl1 = !empty($default[1]->tgl_lahir) ? hgenerator::switch_tanggal($default[1]->tgl_lahir) : '';
                                            ?>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($tgl1) && ($tgl0 != $tgl1) ? $tgl1 : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Jenis Kelamin : </label>
                                        <div class="field">                        
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->gender) && empty($default[1]->gender) ? '#FF0000' : ''; ?>'><?php echo!empty($default[0]->gender) ? hgenerator::opsi_gender($default[0]->gender) : ''; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->gender) && ($default[0]->gender != $default[1]->gender) ? hgenerator::opsi_gender($default[1]->gender) : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Status Pernikahan : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->status_kawin) && empty($default[1]->status_kawin) ? '#FF0000' : ''; ?>'><?php echo $default[0]->status_kawin; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->status_kawin) && ($default[0]->status_kawin != $default[1]->status_kawin) ? $default[1]->status_kawin : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Agama : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->agama) && empty($default[1]->agama) ? '#FF0000' : ''; ?>'><?php echo!empty($default[0]->agama) ? hgenerator::opsi_agama($default[0]->agama) : ''; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->agama) && ($default[0]->agama != $default[1]->agama) ? hgenerator::opsi_agama($default[1]->agama) : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Suku Marga : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->suku) && empty($default[1]->suku) ? '#FF0000' : ''; ?>'><?php echo $default[0]->suku; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->suku) && ($default[0]->suku != $default[1]->suku) ? $default[1]->suku : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Nomer Rekening : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->rekening) && empty($default[1]->rekening) ? '#FF0000' : ''; ?>'><?php echo $default[0]->rekening; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->rekening) && ($default[0]->rekening != $default[1]->rekening) ? $default[1]->rekening : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Kebangsaan : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->kebangsaan) && empty($default[1]->kebangsaan) ? '#FF0000' : ''; ?>'><?php echo $default[0]->kebangsaan; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->kebangsaan) && ($default[0]->kebangsaan != $default[1]->kebangsaan) ? $default[1]->kebangsaan : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Nomer KTP : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->no_ktp) && empty($default[1]->no_ktp) ? '#FF0000' : ''; ?>'><?php echo $default[0]->no_ktp; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->no_ktp) && ($default[0]->no_ktp != $default[1]->no_ktp) ? $default[1]->no_ktp : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">NPWP : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->npwp) && empty($default[1]->npwp) ? '#FF0000' : ''; ?>'><?php echo $default[0]->npwp; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->npwp) && ($default[0]->npwp != $default[1]->npwp) ? $default[1]->npwp : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">No.Jamsostek : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->no_jamsostek) && empty($default[1]->no_jamsostek) ? '#FF0000' : ''; ?>'><?php echo $default[0]->no_jamsostek; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->no_jamsostek) && ($default[0]->no_jamsostek != $default[1]->no_jamsostek) ? $default[1]->no_jamsostek : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Menempati Rumah Dinas : </label>
                                        <div class="field">
                                            <span class="field_value"><?php echo!empty($default[0]->st_rumah_dinas) ? ($default[0]->st_rumah_dinas == 't' ? 'Ya' : 'Tidak') : '-'; ?></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->st_rumah_dinas) && ($default[0]->st_rumah_dinas != $default[1]->st_rumah_dinas) ? ($default[1]->st_rumah_dinas == 't' ? 'Ya' : 'Tidak') : '' ?></b></font></span>
                                        </div>
                                    </div>

                                    <?php if (!empty($default[0]->ref_nik)) { ?>
                                        <div class="form_row">
                                            Pernah terdaftar sebagai karyawan Bankaltim
                                        </div>
                                        <div class="form_row">
                                            <label class="field_name">Referensi NPP  </label>
                                            <div class="field">
                                                <span class="field_value"><?php echo!empty($default[0]->ref_nik) ? $default[0]->ref_nik : '-'; ?></span>
                                            </div>
                                        </div>
                                        <?php
                                    } else {
                                        ?>
                                        <div class="form_row">
                                            Tidak pernah terdaftar sebagai karyawan Bankaltim
                                        </div>									
                                    <?php } ?>

                                    <?php if ((!empty($default[1]->ref_nik)) && ($default[0]->ref_nik != $default[1]->ref_nik)) { ?>
                                        <div class="form_row">
                                            <font color='#FFA500'>Pernah terdaftar sebagai karyawan Bankaltim</font>
                                        </div>
                                        <div class="form_row">
                                            <font color='#FFA500'>
                                            <label class="field_name">Referensi NPP  </label>
                                            <div class="field">
                                                <span class="field_value"><?php echo!empty($default[1]->ref_nik) ? $default[1]->ref_nik : '-'; ?></span>
                                            </div>
                                            </font>
                                        </div>
                                        <?php
                                    } else
                                    if ((empty($default[1]->ref_nik)) && ($default[0]->ref_nik != '')) {
                                        ?>
                                        <div class="form_row">
                                            <font color='#FFA500'>Tidak pernah terdaftar sebagai karyawan Bankaltim</font>
                                        </div>									
                                    <?php } ?>

                                    <ul class="breadcrumb">
                                        <li class="active"><a href="#"><h4><span><i class="icon-home"></i> Data Alamat KTP</span></h4></a></li>
                                    </ul>
                                    <div class="form_row">
                                        <label class="field_name align_right">Alamat di KTP : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->alamat_ktp) && empty($default[1]->alamat_ktp) ? '#FF0000' : ''; ?>'><?php echo!empty($default[0]->alamat_ktp) ? $default[0]->alamat_ktp : '-'; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->alamat_ktp) && ($default[0]->alamat_ktp != $default[1]->alamat_ktp) ? $default[1]->alamat_ktp : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">RT/RW : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->rtrw) && empty($default[1]->rtrw) ? '#FF0000' : ''; ?>'><?php echo!empty($default[0]->rtrw) ? $default[0]->rtrw : '-'; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->rtrw) && ($default[0]->rtrw != $default[1]->rtrw) ? $default[1]->rtrw : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Desa/Kelurahan : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->kelurahan) && empty($default[1]->kelurahan) ? '#FF0000' : ''; ?>'><?php echo!empty($default[0]->kelurahan) ? $default[0]->kelurahan : '-'; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->kelurahan) && ($default[0]->kelurahan != $default[1]->kelurahan) ? $default[1]->kelurahan : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Kecamatan : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->kecamatan) && empty($default[1]->kecamatan) ? '#FF0000' : ''; ?>'><?php echo!empty($default[0]->kecamatan) ? $default[0]->kecamatan : '-'; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->kecamatan) && ($default[0]->kecamatan != $default[1]->kecamatan) ? $default[1]->kecamatan : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Kabupaten/Kota : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->nama_kota) && empty($default[1]->nama_kota) ? '#FF0000' : ''; ?>'><?php echo!empty($default[0]->nama_kota) ? $default[0]->nama_kota : '-'; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->nama_kota) && ($default[0]->nama_kota != $default[1]->nama_kota) ? $default[1]->nama_kota : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Provinsi : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->nama_propinsi) && empty($default[1]->nama_propinsi) ? '#FF0000' : ''; ?>'><?php echo!empty($default[0]->nama_propinsi) ? $default[0]->nama_propinsi : '-'; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->nama_propinsi) && ($default[0]->nama_propinsi != $default[1]->nama_propinsi) ? $default[1]->nama_propinsi : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Kodepos : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->kd_pos) && empty($default[1]->kd_pos) ? '#FF0000' : ''; ?>'><?php echo!empty($default[0]->kd_pos) ? $default[0]->kd_pos : '-'; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->kd_pos) && ($default[0]->kd_pos != $default[1]->kd_pos) ? $default[1]->kd_pos : '' ?></b></font></span>
                                        </div>
                                    </div>

                                    <ul class="breadcrumb">
                                        <li class="active"><a href="#"><h4><span><i class="icon-home"></i> Data Alamat Sekarang</span></h4></a></li>
                                    </ul>
                                    <div class="form_row">
                                        <label class="field_name align_right">Alamat Sekarang : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->alamat) && empty($default[1]->alamat) ? '#FF0000' : ''; ?>'><?php echo!empty($default[0]->alamat) ? $default[0]->alamat : '-'; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->alamat) && ($default[0]->alamat != $default[1]->alamat) ? $default[1]->alamat : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">RT/RW : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->rtrw) && empty($default[1]->rtrw) ? '#FF0000' : ''; ?>'><?php echo!empty($default[0]->rtrw) ? $default[0]->rtrw : '-'; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->rtrw) && ($default[0]->rtrw != $default[1]->rtrw) ? $default[1]->rtrw : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Desa/Kelurahan : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->kelurahan) && empty($default[1]->kelurahan) ? '#FF0000' : ''; ?>'><?php echo!empty($default[0]->kelurahan) ? $default[0]->kelurahan : '-'; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->kelurahan) && ($default[0]->kelurahan != $default[1]->kelurahan) ? $default[1]->kelurahan : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Kecamatan : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->kecamatan) && empty($default[1]->kecamatan) ? '#FF0000' : ''; ?>'><?php echo!empty($default[0]->kecamatan) ? $default[0]->kecamatan : '-'; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->kecamatan) && ($default[0]->kecamatan != $default[1]->kecamatan) ? $default[1]->kecamatan : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Kabupaten/Kota : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->nama_kota) && empty($default[1]->nama_kota) ? '#FF0000' : ''; ?>'><?php echo!empty($default[0]->nama_kota) ? $default[0]->nama_kota : '-'; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->nama_kota) && ($default[0]->nama_kota != $default[1]->nama_kota) ? $default[1]->nama_kota : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Provinsi : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->nama_propinsi) && empty($default[1]->nama_propinsi) ? '#FF0000' : ''; ?>'><?php echo!empty($default[0]->nama_propinsi) ? $default[0]->nama_propinsi : '-'; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->nama_propinsi) && ($default[0]->nama_propinsi != $default[1]->nama_propinsi) ? $default[1]->nama_propinsi : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Kodepos : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->kd_pos) && empty($default[1]->kd_pos) ? '#FF0000' : ''; ?>'><?php echo!empty($default[0]->kd_pos) ? $default[0]->kd_pos : '-'; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->kd_pos) && ($default[0]->kd_pos != $default[1]->kd_pos) ? $default[1]->kd_pos : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Telepon : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->telpon) && empty($default[1]->telpon) ? '#FF0000' : ''; ?>'><?php echo!empty($default[0]->telpon) ? $default[0]->telpon : '-'; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->telpon) && ($default[0]->telpon != $default[1]->telpon) ? $default[1]->telpon : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Nomer HP : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->mobile) && empty($default[1]->mobile) ? '#FF0000' : ''; ?>'><?php echo!empty($default[0]->mobile) ? $default[0]->mobile : '-'; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->mobile) && ($default[0]->mobile != $default[1]->mobile) ? $default[1]->mobile : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Email : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->email) && empty($default[1]->email) ? '#FF0000' : ''; ?>'><?php echo!empty($default[0]->email) ? $default[0]->email : '-'; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->email) && ($default[0]->email != $default[1]->email) ? $default[1]->email : '' ?></b></font></span>
                                        </div>
                                    </div>

                                    <ul class="breadcrumb">
                                        <li class="active"><a href="#"><h4><span><i class="icon-briefcase"></i> Data Kepegawaian</span></h4></a></li>
                                    </ul>
                                    <div class="form_row">
                                        <label class="field_name align_right">Tanggal Masuk : </label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->tgl_masuk) && empty($default[1]->tgl_masuk) ? '#FF0000' : ''; ?>'><?php echo hgenerator::switch_tanggal($default[0]->tgl_masuk); ?></font></span>
                                            <?php
                                            $tgl0 = hgenerator::switch_tanggal($default[0]->tgl_masuk);
                                            $tgl1 = !empty($default[1]->tgl_masuk) ? hgenerator::switch_tanggal($default[1]->tgl_masuk) : '';
                                            ?>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($tgl1) && ($tgl0 != $tgl1) ? $tgl1 : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Tanggal Capeg :</label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->tgl_capeg) && empty($default[1]->tgl_capeg) ? '#FF0000' : ''; ?>'><?php echo hgenerator::switch_tanggal($default[0]->tgl_capeg); ?></font></span>
                                            <?php
                                            $tgl0 = hgenerator::switch_tanggal($default[0]->tgl_capeg);
                                            $tgl1 = !empty($default[1]->tgl_capeg) ? hgenerator::switch_tanggal($default[1]->tgl_capeg) : '';
                                            ?>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($tgl1) && ($tgl0 != $tgl1) ? $tgl1 : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Tanggal SK :</label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->tanggal_sk) && empty($default[1]->tanggal_sk) ? '#FF0000' : ''; ?>'><?php echo hgenerator::switch_tanggal($default[0]->tanggal_sk); ?></font></span>
                                            <?php
                                            $tgl0 = hgenerator::switch_tanggal($default[0]->tanggal_sk);
                                            $tgl1 = !empty($default[1]->tanggal_sk) ? hgenerator::switch_tanggal($default[1]->tanggal_sk) : '';
                                            ?>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($tgl1) && ($tgl0 != $tgl1) ? $tgl1 : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <div class="form_row">
                                        <label class="field_name align_right">Nomer SK :</label>
                                        <div class="field">
                                            <span class="field_value"><font color='<?php echo!empty($default[0]->no_sk) && empty($default[1]->no_sk) ? '#FF0000' : ''; ?>'><?php echo $default[0]->no_sk; ?></font></span>
                                            <span class="help-inline"><font color='#FFA500'><b><?php echo!empty($default[1]->no_sk) && ($default[0]->no_sk != $default[1]->no_sk) ? $default[1]->no_sk : '' ?></b></font></span>
                                        </div>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="active"><a href="#"><h4><span><i class="icon-briefcase"></i> Lampiran</span></h4></a></li>
                                    </ul>
                                    <div class="form_row">
                                        <label class="field_name align_right">Foto :</label>
                                        <div class="field">
                                            <span class="field_value">
                                                <font color='<?php echo!empty($default[0]->foto) && empty($default[1]->foto) ? '#FF0000' : ''; ?>'><?php echo!empty($default[0]->foto) ? $default[0]->foto : '-'; ?></font><br>
                                                <?php if (!empty($default[0]->foto)) { ?>
                                                    <img src="<?php echo base_url() . 'file/foto/' . $default[0]->foto; ?>">	

                                                <?php } ?>
                                            </span>
                                            <span class="help-inline">
                                                <font color='#FFA500'><b><?php echo!empty($default[1]->foto) && ($default[0]->foto != $default[1]->foto) ? $default[1]->foto : '' ?></b></font><br />
                                                <?php if (!empty($default[1]->foto)) { ?>
                                                    <img src="<?php echo base_url() . 'file/foto/' . $default[1]->foto; ?>">
                                                <?php } ?>
                                            </span>
                                        </div>
                                    </div>



                                    <div class="form_row">
                                        <label class="field_name align_right">Dokumen Pendukung :</label>
                                        <div class="field">
                                            <span class="field_value"><?php echo!empty($default[1]->dokumen_pendukung) ? anchor('pegawai/download_dokumen_pendukung/' . $default[1]->dokumen_pendukung . '/' . $default[1]->dokumen_pendukung_name, $default[1]->dokumen_pendukung_name, array('target' => '_blank')) : '-'; ?></span>
                                        </div>
                                    </div>
                                    <?php echo form_close(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div style='margin-left:20px;'>
                        Keterangan : <br/>
                        <font color='#808080'>&#9608;</font> : Data baru &nbsp;&nbsp;&nbsp;
                        <font color='#FFA500'>&#9608;</font> : Perubahan data &nbsp;&nbsp;&nbsp;												
                        <font color='#FF0000'>&#9608;</font> : Hapus data												
                    </div>
                </div>
                <div class="tab-pane" id="drildowntab2<?php echo $kode; ?>">
                    <div class="inner_content">
                        <div class="widgets_area">
                            <div class="row-fluid">
                                <div class="box-title">
                                    <?php echo (isset($title_keluarga)) ? $title_keluarga : 'Untitle'; ?>
                                </div>
                            </div>
                        </div>
                        <div class="widgets_area">
                            <div class="row-fluid">
                                <?php echo form_open_multipart('', array('id' => 'ffilter_keluarga' . $kode, 'tools-filter' => false)); ?>
                                <?php echo form_hidden('nik', $id) ?>
                                <?php echo form_close(); ?>
                                <!--  Data Pendidikan-->
                                <div id="content_table_keluarga<?php echo $kode; ?>" style="padding:4px;" data-source="<?php echo $data_source_keluarga; ?>" data-filter="#ffilter_keluarga<?php echo $kode; ?>" pagination="false"></div>
                                <div>&nbsp;</div>
                            </div>
                        </div>
                    </div>
                    <div style='margin-left:20px;'>
                        Keterangan : <br/>
                        <font color='#808080'>&#9608;</font> : Data baru &nbsp;&nbsp;&nbsp;
                        <font color='#FFA500'>&#9608;</font> : Perubahan data &nbsp;&nbsp;&nbsp;												
                        <font color='#FF0000'>&#9608;</font> : Hapus data												
                    </div>
                </div>
                <div class="tab-pane" id="drildowntab3<?php echo $kode; ?>">
                    <div class="inner_content">
                        <div class="widgets_area">
                            <div class="row-fluid">
                                <div class="box-title">
                                    <?php echo (isset($title_pendidikan)) ? $title_pendidikan : 'Untitle'; ?>
                                </div>
                            </div>
                        </div>
                        <div class="widgets_area">
                            <div class="row-fluid">
                                <?php echo form_open_multipart('', array('id' => 'ffilter_pendidikan' . $kode, 'tools-filter' => false)); ?>
                                <?php echo form_hidden('nik', $id) ?>
                                <?php echo form_close(); ?>
                                <!--  Data Pendidikan-->
                                <div id="content_table_pendidikan<?php echo $kode; ?>" style="padding:4px;" data-source="<?php echo $data_source_pendidikan; ?>" data-filter="#ffilter_pendidikan<?php echo $kode; ?>" pagination="false"></div>
                                <div>&nbsp;</div>
                            </div>
                        </div>
                    </div>
                    <div style='margin-left:20px;'>
                        Keterangan : <br/>
                        <font color='#808080'>&#9608;</font> : Data baru &nbsp;&nbsp;&nbsp;
                        <font color='#FFA500'>&#9608;</font> : Perubahan data &nbsp;&nbsp;&nbsp;												
                        <font color='#FF0000'>&#9608;</font> : Hapus data												
                    </div>
                </div>
                <div class="tab-pane" id="drildowntab4<?php echo $kode; ?>">
                    <div class="inner_content">
                        <div class="widgets_area">
                            <div class="row-fluid">
                                <div class="box-title">
                                    <?php echo (isset($title_pelatihan)) ? $title_pelatihan : 'Untitle'; ?>
                                </div>
                            </div>
                        </div>
                        <div class="widgets_area">
                            <div class="row-fluid">
                                <?php echo form_open_multipart('', array('id' => 'ffilter_pelatihan' . $kode, 'tools-filter' => false)); ?>
                                <?php echo form_hidden('nik', $id) ?>
                                <?php echo form_close(); ?>
                                <!--  Data Pelatihan-->
                                <div id="content_table_pelatihan<?php echo $kode; ?>" style="padding:4px;" data-source="<?php echo $data_source_pelatihan; ?>" data-filter="#ffilter_pelatihan<?php echo $kode; ?>" pagination="true"></div>
                                <div>&nbsp;</div>
                            </div>
                        </div>
                    </div>
                    <div style='margin-left:20px;'>
                        Keterangan : <br/>
                        <font color='#808080'>&#9608;</font> : Data baru &nbsp;&nbsp;&nbsp;
                        <font color='#FFA500'>&#9608;</font> : Perubahan data &nbsp;&nbsp;&nbsp;												
                        <font color='#FF0000'>&#9608;</font> : Hapus data												
                    </div>
                </div>
                <div class="tab-pane" id="drildowntab5<?php echo $kode; ?>">
                    <div class="inner_content">
                        <div class="widgets_area">
                            <div class="row-fluid">
                                <div class="box-title">
                                    <?php echo (isset($title_karir)) ? $title_karir : 'Untitle'; ?>
                                </div>
                            </div>
                        </div>
                        <div class="widgets_area">
                            <div class="row-fluid">
                                <?php echo form_open_multipart('', array('id' => 'ffilter_karir' . $kode, 'tools-filter' => false)); ?>
                                <?php echo form_hidden('nik', $id) ?>
                                <?php echo form_close(); ?>
                                <!--  Data Karir-->
                                <div id="content_table_karir<?php echo $kode; ?>" style="padding:4px;" data-source="<?php echo $data_source_karir; ?>" data-filter="#ffilter_karir<?php echo $kode; ?>" pagination="false"></div>
                                <div>&nbsp;</div>
                            </div>
                        </div>
                    </div>
                    <div style='margin-left:20px;'>
                        Keterangan : <br/>
                        <font color='#808080'>&#9608;</font> : Data baru &nbsp;&nbsp;&nbsp;
                        <font color='#FFA500'>&#9608;</font> : Perubahan data &nbsp;&nbsp;&nbsp;												
                        <font color='#FF0000'>&#9608;</font> : Hapus data												
                    </div>
                </div>
            </div>
        </div>

        <!--</div>-->

        <div id="form-content-keluarga" class="modal fade modal-xlarge"></div>
        <div id="form-content-pendidikan" class="modal fade modal-xlarge"></div>
        <div id="form-content-pelatihan" class="modal fade modal-xlarge"></div>
        <div id="form-content-karir" class="modal fade modal-xlarge"></div>

    </div>
</div>
<!--    </div>-->
<!--</div>-->

<script type="text/javascript">
    $(function() {
        $('.date').datepicker({
            format: 'dd-mm-yyyy',
        });
        $('.numeric').numeric();
    });
    $('.chosen').chosen();
    $(function() {
        load_table('#content_table_keluarga<?php echo $kode; ?>', 1);

        $('.onchange').change(function() {
            load_table('#content_table_keluarga<?php echo $kode; ?>', 1);
        });
    });

    $(function() {
        load_table('#content_table_pendidikan<?php echo $kode; ?>', 1);

        $('.onchange').change(function() {
            load_table('#content_table_pendidikan<?php echo $kode; ?>', 1);
        });
    });
    $(function() {
        load_table('#content_table_pelatihan<?php echo $kode; ?>', 1);

        $('.onchange').change(function() {
            load_table('#content_table_pelatihan<?php echo $kode; ?>', 1);
        });
    });
    $(function() {
        load_table('#content_table_karir<?php echo $kode; ?>', 1);

        $('.onchange').change(function() {
            load_table('#content_table_karir<?php echo $kode; ?>', 1);
        });
    });
</script>

