<td colspan="11" style="border-bottom: 1px solid #BEBEBE; border-top: 1px solid #BEBEBE; background: #fff;">
    <?php 
    if (empty($data_pegawai)) {
        echo "Tidak ada data";
    } else {
    ?>
        <?php 
            $d = base_url();
            $no = 1;
            foreach ($data_pegawai as $data):
            $nik_q = $data->nik;
        ?>
        <p> 
            <div class="row-fluid">
                <div id="tabs<?php  echo $data->id ?>">
                    <div class="span12">
                        <div class="well grey">
                             <div class="well-content no_padding">
                                <div class="navbar-inner">
                                    <ul class="nav nav-tabs">
                                        <li class="active"><a href="#tabs-1" id="ta1" data-toggle="tab">Data Pokok Pegawai</a></li>
                                        <li><a href="#tabs-2" id="ta2" data-toggle="tab">Keluarga</a></li>
                                        <li><a href="#tabs-3" id="ta3" data-toggle="tab">Pendidikan</a></li>
                                        <li><a href="#tabs-4" id="ta4" data-toggle="tab">Karir</a></li>
                                        <!-- <li><a href="#tabs-9" id="ta9" data-toggle="tab">Kompetensi</a></li> -->
                                    </ul>
                                </div>
                                <div class="tab-content">
                                    <div class="tab-pane active" id="tabs-1">
                                        <p>
                                            <div id="table_grid_tampung" style="border-radius:5px">  
                                                <table class="table  filter_table" id="table_daftar">
                                                    <tr>
                                                        <th colspan="8">Data Pokok Pegawai</th>
                                                    </tr>
                                                    <tr>
                                                        <td style="width:130"><p>Nama Lengkap Tanpa Gelar  </p>      </td>
                                                        <td width="3">:</td>
                                                        <td width="177"> 
                                                            <?php  echo $data->nama ?></td>
                                                        <td width="118">Nip</td>
                                                        <td width="7">:</td>
                                                        <td width="146">
                                                            <?php  echo $data->mynik ?>       
                                                            <input type="hidden"  id="nik_hidden" name="nik_hidden" value="<?php  echo $data->mynik ?>">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Gelar Depan </td>
                                                        <td>:</td>
                                                        <td align="center"> <?php 
                                                    if ($data->g_depan == "")
                                                        echo "-";
                                                    else if ($data->g_depan != "")
                                                        echo $data->g_depan;
                                                            ?> </td>
                                                        <td>Gelar Belakang </td>
                                                        <td>:</td>
                                                        <td> <?php 
                                                    if ($data->g_belakang == "")
                                                        echo "-";
                                                    else if ($data->g_belakang != "")
                                                        echo $data->g_belakang;
                                                            ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tempat  Lahir </td>
                                                        <td>:</td>
                                                        <td> <?php  echo $data->tmp_lahir ?> </td>
                                                        <td>Tanggal Lahir  </td>
                                                        <td>:</td>
                                                        <td>
                                                            <?php 
                                                            if ($data->tgl_lahir == "")
                                                                echo "-";
                                                            else if ($data->tgl_lahir != "")
                                                                echo $data->tgl_lahir;
                                                            ?> </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Jenis Kelamin </td>
                                                        <td>:</td>
                                                        <td> 
                                                            <?php 
                                                            if ($data->gender == "")
                                                                echo "-";
                                                            else if ($data->gender != "")
                                                                echo $data->gender;
                                                            ?>      </td>
                                                        <td>Status Kawin </td>
                                                        <td>:      
                                                        <td> <?php 
                                                    $status = $data->status_kawin;
                                                    echo $status;
                                                            ?>
                                                    </tr>
                                                    <tr>
                                                        <td>Agama</td>
                                                        <td>:</td>
                                                        <td>
                                                            <?php  echo $data->agama ?>     </td>
                                                        <td>Suku Marga </td>
                                                        <td>:</td>
                                                        <td> <?php 
                                                    if ($data->suku == "")
                                                        echo "-";
                                                    else if ($data->suku != "")
                                                        echo $data->suku;
                                                            ?></td>
                                                    </tr>
                                                </table>    
                                            </div> 
                                            <div id="table_grid_tampung" style="border-radius:5px">
                                                <table  class="table  filter_table" id="table_daftar">
                                                    <th colspan="8">Alamat Tinggal</th>
                                                    </tr>
                                                    <tr>
                                                        <td style="width:175">Jalan </td>
                                                        <td>:</td>
                                                        <td style="width:220px"> <?php 
                                                    if ($data->alamat == "")
                                                        echo "-";
                                                    else if ($data->alamat != "")
                                                        echo $data->alamat;
                                                            ?> </td>
                                                        <td>Rt/Rw</td>
                                                        <td>:</td>
                                                        <td> <?php 
                                                    if ($data->rtrw == "")
                                                        echo "-";
                                                    else if ($data->rtrw != "")
                                                        echo $data->rtrw;
                                                            ?> </td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Desa/Kelurahan</td>
                                                        <td>:</td>
                                                        <td> <?php 
                                                    if ($data->kelurahan == "")
                                                        echo "-";
                                                    else if ($data->kelurahan != "")
                                                        echo $data->kelurahan;
                                                            ?> </td>
                                                        <td>Kecamatan</td>
                                                        <td>:</td>
                                                        <td><?php 
                                                    if ($data->kecamatan == "")
                                                        echo "-";
                                                    else if ($data->kecamatan != "")
                                                        echo $data->kecamatan;
                                                            ?></td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Kab/Kota</td>
                                                        <td>:</td>
                                                        <td> <?php 
                                                    if ($data->kota == "")
                                                        echo "-";
                                                    else if ($data->kota != "")
                                                        echo $data->kota;
                                                            ?> </td>
                                                        <td>Kode Pos </td>
                                                        <td>:</td>
                                                        <td> <?php 
                                                    if ($data->kd_pos == "")
                                                        echo "-";
                                                    else if ($data->kd_pos != "")
                                                        echo $data->kd_pos;
                                                            ?></td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Provinsi</td>
                                                        <td>:</td>
                                                        <td> <?php 
                                                    if ($data->propinsi == "")
                                                        echo "-";
                                                    else if ($data->propinsi != "")
                                                        echo $data->propinsi;
                                                            ?> </td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Telepon</td>
                                                        <td>:</td>
                                                        <td> <?php 
                                                    if ($data->telpon == "")
                                                        echo "-";
                                                    else if ($data->telpon != "")
                                                        echo $data->telpon;
                                                            ?> </td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Hp</td>
                                                        <td>:</td>
                                                        <td><?php 
                                                    if ($data->mobile == "")
                                                        echo "-";
                                                    else if ($data->mobile != "")
                                                        echo $data->mobile;
                                                            ?></td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                    </tr>
                                                </table>
                                            </div> 
                                            <div id="table_grid_tampung" style="border-radius:5px">
                                                <table  class="table  filter_table" id="table_daftar">
                                                    <tr>
                                                        <th colspan="6">Kepegawaian</th>
                                                    </tr>
                                                    <tr>
                                                        <td width="93" style="width:160">Tanggal  Masuk </td>
                                                        <td width="24">:</td>
                                                        <td width="132">
                                                            <?php 
                                                            if ($data->tgl_masuk == "")
                                                                echo "-";
                                                            else if ($data->tgl_masuk != "")
                                                                echo $data->tgl_masuk;
                                                            ?>     </td>
                                                        <td width="132">&nbsp;</td>
                                                        <td width="132">&nbsp;</td>
                                                        <td width="132">&nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tanggal Capeg </td>
                                                        <td>:</td>
                                                        <td> <?php 
                                                    if ($data->tgl_capeg == "")
                                                        echo "-";
                                                    else if ($data->tgl_capeg != "")
                                                        echo $data->tgl_capeg;
                                                            ?></td>
                                                        
                                                    </tr>
                                                    <tr>
                                                        <td>Jenis Pegawai </td>
                                                        <td>:</td>
                                                        <td> 
                                                            <?php 
                                                            if ($data->status_kerja == "")
                                                                echo "-";
                                                            else if ($data->status_kerja != "")
                                                                echo $data->status_kerja;
                                                            ?></td>
                                                      
                                                    </tr>
                                                    <tr>
                                                        <td>Level</td>
                                                        <td>:</td>
                                                        <td><?php 
                                                    if ($data->kd_level == "")
                                                        echo "-";
                                                    else if ($data->kd_level != "")
                                                        echo $data->kd_level;
                                                            ?></td>
                                                      
                                                    </tr>
                                                    <tr>
                                                        <td>Status Pegawai </td>
                                                        <td>:</td>
                                                        <td> <?php 
                                                    if ($data->status_aktif == "")
                                                        echo "-";
                                                    else if ($data->status_aktif != "")
                                                        echo $data->status_aktif;
                                                            ?></td>
                                                         
                                                    </tr>
                                                    <tr>
                                                        <td>Tanggal SK </td>
                                                        <td>:</td>
                                                        <td><?php 
                                                    if ($data->tanggal_sk == "")
                                                        echo "-";
                                                    else if ($data->tanggal_sk != "")
                                                        echo $data->tanggal_sk;
                                                            ?>
                                                        </td>
                                                      
                                                    </tr>
                                                    <tr>
                                                        <td>Nomor SK </td>
                                                        <td>:</td>
                                                        <td><?php 
                                                    if ($data->no_sk == "")
                                                        echo "-";
                                                    else if ($data->no_sk != "")
                                                        echo $data->no_sk;
                                                            ?></td>
                                                       
                                                    </tr>
                                                </table>
                                            </div> 
                                        </p>
                                    </div>
                                    <div class="tab-pane" id="tabs-2">
                                        <p>
                                            <div class="row-fluid">
                                                <div class="span12">
                                                    <div class="well grey">
                                                        <div class="well-content no_padding">
                                                            <div class="navbar-inner">
                                                                <ul class="nav nav-tabs">
                                                                    <li class="active"><a data-toggle="tab" id="div_istri" onClick="return showInfo('info_istri','info_ortu','info_mertua','info_anak','istri_link');"> Istri/Suami</a></li>
                                                                    <li><a data-toggle="tab" id="div_ortu" onClick="return showInfo('info_ortu','info_istri','info_mertua','info_anak','ortu_link');">Orang Tua</a></li>
                                                                    <li><a data-toggle="tab" id="div_mertua" onClick="return showInfo('info_mertua','info_ortu','info_istri','info_anak','mertua_link');">Mertua</a></li>
                                                                    <li><a data-toggle="tab" id="div_anak" onClick="return showAnak('info_anak','info_ortu','info_mertua','info_istri','anak_link');">Anak</a></li>                                          
                                                                </ul>
                                                            </div>
                                                            <div class="tab-content">
                                                            <div class="tab-pane active" id="info_istri" class="table_grid_tampung2">
                                                                <p>
                                                                    <table id="table_daftar" class="table  filter_table">
                                                                        <tr>
                                                                            <th colspan=10> Biodata Pasangan</th>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width:100px">Nama Istri </td>
                                                                            <td style="width:10px">:</td>
                                                                            <td> <?php 
                                                                        if ($data->pasangan_nama == "")
                                                                            echo "-";
                                                                        else if ($data->pasangan_nama != "")
                                                                            echo $data->pasangan_nama;
                                                                                ?> 
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Tanggal Pernikahan </td>
                                                                            <td>:</td>
                                                                            <td>
                                                                                <?php 
                                                                                if ($data->pasangan_tgl_nikah == "" or $data->pasangan_tgl_nikah == '01-01-1900')
                                                                                    echo "-";
                                                                                else if ($data->pasangan_tgl_nikah != "")
                                                                                    echo $data->pasangan_tgl_nikah;
                                                                                ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Status</td>
                                                                            <td>:</td>
                                                                            <td>
                                                                                <?php 
                                                                                if ($data->pasangan_status == "")
                                                                                    echo "-";
                                                                                else if ($data->pasangan_status != "")
                                                                                    echo $data->pasangan_status;
                                                                                ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Tempat Lahir </td>
                                                                            <td>:</td>
                                                                            <td><?php 
                                                                        if ($data->pasangan_tmp_lahir == "")
                                                                            echo "-";
                                                                        else if ($data->pasangan_tmp_lahir != "")
                                                                            echo $data->pasangan_tmp_lahir;
                                                                                ?>
                                                                            </td>                                    
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Tanggal Lahir </td>
                                                                            <td>:</td>
                                                                            <td> <?php 
                                                                        if ($data->pasangan_tgl_lahir == "" or $data->pasangan_tgl_lahir == '01-01-1900')
                                                                            echo "-";
                                                                        else if ($data->pasangan_tgl_lahir != "")
                                                                            echo $data->pasangan_tgl_lahir;
                                                                                ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Agama </td>
                                                                            <td>:</td>
                                                                            <td>      
                                                                                <?php 
                                                                                if ($data->pasangan_agama == "")
                                                                                    echo "-";
                                                                                else if ($data->pasangan_agama != "")
                                                                                    echo $data->pasangan_agama;
                                                                                ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Pendidikan</td>
                                                                            <td>:</td>
                                                                            <td> <?php 
                                                                        if ($data->pasangan_pendidikan == "")
                                                                            echo "-";
                                                                        else if ($data->pasangan_pendidikan != "")
                                                                            echo $data->pasangan_pendidikan;
                                                                                ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Pekerjaan</td>
                                                                            <td>:</td>
                                                                            <td> 
                                                                                <?php 
                                                                                if ($data->pasangan_pekerjaan == "")
                                                                                    echo "-";
                                                                                else if ($data->pasangan_pekerjaan != "")
                                                                                    echo $data->pasangan_pekerjaan;
                                                                                ?>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </p>
                                                            </div>
                                                            <div class="tab-pane" id="info_ortu" class="table_grid_tampung2">
                                                                <p>
                                                                     <table id="table_daftar" class="table  filter_table">
                                                                        <tr>
                                                                            <th colspan=9> Biodata Orang Tua</th>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width:100px"><strong>Ayah Kandung</strong></td>
                                                                            <td style="width:10px"><label>:</label></td>
                                                                            <td style="width:200px"> <?php 
                                                                        if ($data->ayah_nama == "")
                                                                            echo "-";
                                                                        else if ($data->ayah_nama != "")
                                                                            echo $data->ayah_nama;
                                                                                ?> 
                                                                            </td>
                                                                            <td style="width:100px">&nbsp;</td>
                                                                            <td style="width:100px">Pendidikan</td>
                                                                            <td style="width:10px"><label>:</label></td>
                                                                            <td> <?php 
                                                                        if ($data->ayah_pendidikan == "")
                                                                            echo "-";
                                                                        else if ($data->ayah_pendidikan != "")
                                                                            echo $data->ayah_pendidikan;
                                                                                ?>
                                                                            </td>                                                       
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Tempat Lahir</td>
                                                                            <td><label>:</label></td>
                                                                            <td> 
                                                                                <?php 
                                                                                if ($data->ayah_tmp_lahir == "")
                                                                                    echo "-";
                                                                                else if ($data->ayah_tmp_lahir != "")
                                                                                    echo $data->ayah_tmp_lahir;
                                                                                ?>
                                                                            </td>
                                                                            <td>&nbsp;</td>
                                                                            <td>Pekerjaan</td>
                                                                            <td><label>:</label></td>
                                                                            <td> <?php 
                                                                        if ($data->ayah_pekerjaan == "")
                                                                            echo "-";
                                                                        else if ($data->ayah_pekerjaan != "")
                                                                            echo $data->ayah_pekerjaan;
                                                                                ?> </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Tanggal Lahir<br></td>
                                                                            <td><label>:</label></td>
                                                                            <td> <?php 
                                                                        $tgl_1 = $data->ayah_tgl_lahir;
                                                                        if ($tgl_1 == '01-01-1900') {
                                                                            echo'-';
                                                                        } else {
                                                                            echo $tgl_1;
                                                                        }
                                                                                ?> </td>
                                                                            <td>&nbsp;</td>
                                                                            <td>Keterangan</td>
                                                                            <td><label>:</label></td>
                                                                            <td> <?php 
                                                                        if ($data->ayah_status == "")
                                                                            echo "-";
                                                                        else if ($data->ayah_status != "")
                                                                            echo $data->ayah_status;
                                                                                ?></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Agama</td>
                                                                            <td><label>:</label></td>
                                                                            <td> <?php 
                                                                        if ($data->ayah_agama == "")
                                                                            echo "-";
                                                                        else if ($data->ayah_agama != "")
                                                                            echo $data->ayah_agama;
                                                                                ?></td>
                                                                            <td>&nbsp;</td>
                                                                            <td>Alamat</td>
                                                                            <td><label>:</label></td>
                                                                            <td> <?php 
                                                                        if ($data->ayah_alamat == "")
                                                                            echo "-";
                                                                        else if ($data->ayah_alamat != "")
                                                                            echo $data->ayah_alamat;
                                                                                ?> </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td colspan="7">&nbsp;</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><strong>Ibu Kandung</strong></td>
                                                                            <td><label>:</label></td>
                                                                            <td> 
                                                                                <?php 
                                                                                if ($data->ibu_nama == "")
                                                                                    echo "-";
                                                                                else if ($data->ibu_nama != "")
                                                                                    echo $data->ibu_nama;
                                                                                ?>                                    </td>
                                                                            <td>&nbsp;</td>
                                                                            <td>Pendidikan</td>
                                                                            <td><label>:</label></td>
                                                                            <td> 
                                                                                <?php 
                                                                                if ($data->ibu_pendidikan == "")
                                                                                    echo "-";
                                                                                else if ($data->ibu_pendidikan != "")
                                                                                    echo $data->ibu_pendidikan;
                                                                                ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Tempat Lahir</td>
                                                                            <td><label>:</label></td>
                                                                            <td>
                                                                                <?php 
                                                                                if ($data->ibu_tmp_lahir == "")
                                                                                    echo "-";
                                                                                else if ($data->ibu_tmp_lahir != "")
                                                                                    echo $data->ibu_tmp_lahir;
                                                                                ?>
                                                                            </td>
                                                                            <td>&nbsp;</td>
                                                                            <td>Pekerjaan</td>
                                                                            <td><label>:</label></td>
                                                                            <td>
                                                                                <?php 
                                                                                if ($data->ibu_pekerjaan == "")
                                                                                    echo "-";
                                                                                else if ($data->ibu_pekerjaan != "")
                                                                                    echo$data->ibu_pekerjaan;
                                                                                ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Tanggal Lahir<br>
                                                                                <font size="1">(yyyy-mm-dd)</font>                              </td>
                                                                            <td><label>:</label></td>
                                                                            <td>
                                                                                <?php 
                                                                                $tgl_1 = $data->ibu_tgl_lahir;
                                                                                if ($tgl_1 == '01-01-1900') {
                                                                                    echo'-';
                                                                                } else {
                                                                                    echo $tgl_1;
                                                                                }
                                                                                ?>
                                                                            </td>
                                                                            <td>&nbsp;</td>
                                                                            <td>Keterangan</td>
                                                                            <td><label>:</label></td>
                                                                            <td>
                                                                                <?php 
                                                                                if ($data->ibu_status == "")
                                                                                    echo "-";
                                                                                else if ($data->ibu_status != "")
                                                                                    echo $data->ibu_status;
                                                                                ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Agama</td>
                                                                            <td><label>:</label></td>
                                                                            <td>
                                                                                <?php 
                                                                                if ($data->ibu_agama == "")
                                                                                    echo "-";
                                                                                else if ($data->ibu_agama != "")
                                                                                    echo $data->ibu_agama;
                                                                                ?>
                                                                            </td>
                                                                            <td>&nbsp;</td>
                                                                            <td>Alamat</td>
                                                                            <td><label>:</label></td>
                                                                            <td> <?php 
                                                                        if ($data->ibu_alamat == "")
                                                                            echo "-";
                                                                        else if ($data->ibu_alamat != "")
                                                                            echo $data->ibu_alamat;
                                                                                ?>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                                    </p>
                                                            </div>
                                                            <div class="tab-pane" id="info_mertua" class="table_grid_tampung2">
                                                                <p>
                                                                    <table id="table_daftar"  class="table  filter_table">
                                                                        <tr>
                                                                            <th colspan=9> Biodata Mertua</th>
                                                                        </tr>
                                                                        <tr>
                                                                            <td style="width:100px"><strong>Ayah Mertua </strong></td>
                                                                            <td style="width:10px"><label>:</label></td>
                                                                            <td style="width:150px"><?php 
                                                                        if ($data->mertua_laki_nama == "")
                                                                            echo "-";
                                                                        else if ($data->mertua_laki_nama != "")
                                                                            echo $data->mertua_laki_nama;
                                                                                ?>
                                                                            </td>
                                                                            <td style="width:150px">&nbsp;</td>
                                                                            <td style="width:100px">Pendidikan</td>
                                                                            <td style="width:10px"><label>:</label></td>
                                                                            <td> <?php 
                                                                        if ($data->mertua_laki_pendidikan == "")
                                                                            echo "-";
                                                                        else if ($data->mertua_laki_pendidikan != "")
                                                                            echo $data->mertua_laki_pendidikan;
                                                                                ?>
                                                                            </td>                                                       
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Tempat Lahir</td>
                                                                            <td><label>:</label></td>
                                                                            <td>
                                                                                <?php 
                                                                                if ($data->mertua_laki_tmp_lahir == "")
                                                                                    echo "-";
                                                                                else if ($data->mertua_laki_tmp_lahir != "")
                                                                                    echo $data->mertua_laki_tmp_lahir;
                                                                                ?>
                                                                            </td>
                                                                            <td>&nbsp;</td>
                                                                            <td>Pekerjaan</td>
                                                                            <td><label>:</label></td>
                                                                            <td> <?php 
                                                                        if ($data->mertua_laki_pekerjaan == "")
                                                                            echo "-";
                                                                        else if ($data->mertua_laki_pekerjaan != "")
                                                                            echo $data->mertua_laki_pekerjaan;
                                                                                ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Tanggal Lahir<br></td>
                                                                            <td><label>:</label></td>
                                                                            <td>
                                                                                <?php 
                                                                                $tgl_1 = $data->mertua_laki_tgl_lahir;
                                                                                if ($tgl_1 == '01-01-1900') {
                                                                                    echo'-';
                                                                                } else {
                                                                                    echo $tgl_1;
                                                                                }
                                                                                ?>
                                                                            </td>
                                                                            <td>&nbsp;</td>
                                                                            <td>Keterangan</td>
                                                                            <td><label>:</label></td>
                                                                            <td>
                                                                                <?php 
                                                                                if ($data->mertua_laki_nama == "")
                                                                                    echo "-";
                                                                                else if ($data->mertua_laki_nama != "")
                                                                                    echo $data->mertua_laki_nama;
                                                                                ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Agama</td>
                                                                            <td>:</td>
                                                                            <td> <?php 
                                                                        if ($data->mertua_laki_agama == "")
                                                                            echo "-";
                                                                        else if ($data->mertua_laki_agama != "")
                                                                            echo $data->mertua_laki_agama;
                                                                                ?>
                                                                            </td>
                                                                            <td>&nbsp;</td>
                                                                            <td>Alamat</td>
                                                                            <td><label>:</label></td>
                                                                            <td> <?php 
                                                                        if ($data->mertua_laki_alamat == "")
                                                                            echo "-";
                                                                        else if ($data->mertua_laki_alamat != "")
                                                                            echo $data->mertua_laki_alamat;
                                                                                ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td colspan="7">&nbsp;</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><strong>Ibu Mertua</strong></td>
                                                                            <td><label>:</label></td>
                                                                            <td> <?php 
                                                                        if ($data->mertua_perempuan_nama == "")
                                                                            echo "-";
                                                                        else if ($data->mertua_perempuan_nama != "")
                                                                            echo $data->mertua_perempuan_nama;
                                                                                ?> </td>
                                                                            <td>&nbsp;</td>
                                                                            <td>Pendidikan</td>
                                                                            <td><label>:</label></td>
                                                                            <td> <?php  echo $data->mertua_perempuan_pendidikan ?> </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Tempat Lahir</td>
                                                                            <td><label>:</label></td>
                                                                            <td> <?php 
                                                                        if ($data->mertua_perempuan_tmp_lahir == "")
                                                                            echo "-";
                                                                        else if ($data->mertua_perempuan_tmp_lahir != "")
                                                                            echo $data->mertua_perempuan_tmp_lahir;
                                                                                ?> </td>
                                                                            <td>&nbsp;</td>
                                                                            <td>Pekerjaan</td>
                                                                            <td><label>:</label></td>
                                                                            <td> <?php 
                                                                        if ($data->mertua_perempuan_pekerjaan == "")
                                                                            echo "-";
                                                                        else if ($data->mertua_perempuan_pekerjaan != "")
                                                                            echo $data->mertua_perempuan_pekerjaan;
                                                                                ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Tanggal Lahir<br>
                                                                                <font size="1">(yyyy-mm-dd)</font>                              </td>
                                                                            <td><label>:</label></td>
                                                                            <td>
                                                                                <?php 
                                                                                $tgl_1 = $data->mertua_perempuan_tgl_lahir;
                                                                                if ($tgl_1 == '01-01-1900') {
                                                                                    echo'-';
                                                                                } else {
                                                                                    echo $tgl_1;
                                                                                }
                                                                                ?> </td>
                                                                            <td>&nbsp;</td>
                                                                            <td>Keterangan</td>
                                                                            <td><label>:</label></td>
                                                                            <td> <?php 
                                                                        if ($data->mertua_perempuan_status == "")
                                                                            echo "-";
                                                                        else if ($data->mertua_perempuan_status != "")
                                                                            echo $data->mertua_perempuan_status;
                                                                                ?>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Agama</td>
                                                                            <td><label>:</label></td>
                                                                            <td>
                                                                                <?php 
                                                                                if ($data->mertua_perempuan_agama == "")
                                                                                    echo "-";
                                                                                else if ($data->mertua_perempuan_agama != "")
                                                                                    echo $data->mertua_perempuan_agama;
                                                                                ?>
                                                                            </td>
                                                                            <td>&nbsp;</td>
                                                                            <td>Alamat</td>
                                                                            <td><label>:</label></td>
                                                                            <td>
                                                                                <?php 
                                                                                if ($data->mertua_perempuan_alamat == "")
                                                                                    echo "-";
                                                                                else if ($data->mertua_perempuan_alamat != "")
                                                                                    echo $data->mertua_perempuan_alamat;
                                                                                ?>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </p>
                                                            </div>
                                                            <div class="tab-pane" id="info_anak" class="table_grid_tampung2" style="border-radius:5px;border:solid 0px #2F97FF">
                                                                <p>

                                                                </p>
                                                            </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </p>
                                    </div>
                                    <div class="tab-pane" id="tabs-3">
                                        <p>
                                            <div class="row-fluid">
                                                <div class="span12">
                                                    <div class="well grey">
                                                        <div class="well-content no_padding">
                                                            <div class="navbar-inner">
                                                                <ul class="nav nav-tabs">
                                                                  <li class="active"><a data-toggle="tab" id="div_pendidikan" onClick="return showPendidikan('info_pendidikan','pendidikan_link')">Pendidikan Pegawai</a></li>
                                                                  <li><a data-toggle="tab" id="div_pelatihan" onClick="return showPelatihan('info_pelatihan','pelatihan_link')">Pelatihan Pegawai</a></li>
                                                                </ul>
                                                            </div>
                                                            <div class="tab-content">
                                                              <div class="tab-pane active" class="table_grid_tampung2" id="info_pendidikan">
                                                                <p>

                                                                </p>
                                                              </div>
                                                              <div class="tab-pane" class="table_grid_tampung2" id="info_pelatihan">
                                                                <p>

                                                                </p>
                                                              </div>
                                                              <div class="tab-pane" class="table_grid_tampung2" id="info_keahlian">
                                                                <p>
                                                                    
                                                                </p>
                                                              </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </p>
                                    </div>
                                    <div class="tab-pane" id="tabs-4">
                                        <p>

                                            <div class="row-fluid">
                                                <div class="span12">
                                                    <div class="well grey">
                                                        <div class="well-content no_padding">
                                                            <div class="navbar-inner">
                                                                <ul class="nav nav-tabs">
                                                                  <li class="active"><a class="active" data-toggle="tab" id="div_pengalaman" onclick="return showKarir('info_pengalaman','pengalaman_link')">Pengalaman Kerja</a></li>
                                                                  <li><a data-toggle="tab" id="div_mutasi" onclick="return showMutasi('info_mutasi','mutasi_link')">History Mutasi</a></li>
                                                                  <li><a data-toggle="tab" id="div_pangkat" onclick="return showPangkat('info_pangkat','pangkat_link')">History Level</a></li>
                                                                  <li><a data-toggle="tab" id="div_penghargaan" onclick="return showPenghargaan('info_penghargaan','penghargaan_link')">History Penghargaan</a></li>
                                                                  <li><a data-toggle="tab" id="div_hukuman" onclick="return showHukuman('info_hukuman2','hukuman2_link')">History Hukuman</a></li>
                                                                </ul>
                                                            </div>
                                                            <div class="tab-content">
                                                              <div class="tab-pane active" class="table_grid_tampung2" id="info_pengalaman">
                                                                <p>
                                                                </p>
                                                              </div>
                                                              <div class="tab-pane" class="table_grid_tampung2" id="info_mutasi">
                                                                <p>
                                                                </p>
                                                              </div>
                                                              <div class="tab-pane" class="table_grid_tampung2" id="info_pangkat">
                                                                <p>
                                                                </p>
                                                              </div>
                                                              <div class="tab-pane" class="table_grid_tampung2" id="info_penghargaan">
                                                                <p>
                                                                </p>
                                                              </div>
                                                              <div class="tab-pane" class="table_grid_tampung2" id="info_hukuman">
                                                                <p>
                                                                </p>
                                                              </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </p>
                                    </div>
                                    <div class="tab-pane" id="tabs-9">
                                        <p>
                                            <div style="border-radius:5px;border:solid 0px #2F97FF" id="info_kompetensi">
                                            </div>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                $no++;
                endforeach;
            ?>
            <?php 
        }
        ?> 
        </p>
</td>        
 
     <link rel="stylesheet" href="<?php echo base_url()?>js/ui/themes/base/jquery.ui.all.css">
     <script src="<?php echo base_url()?>js/ui/jquery-1.9.1.js"></script>
     <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.core.js"></script>
     <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.widget.js"></script>
     <script src="<?php echo base_url()?>js/ui/ui/jquery.ui.tabs.js"></script>
     <link rel="stylesheet" href="<?php echo base_url()?>js/ui/demos/demos.css">
 
<script type="text/javascript">	
    $(document).ready(function() {	
        var hn = '<?php echo base_url() ?>';
        var nik=$('#nik_hidden').val();
		 $( "#tabs<?php  echo $data->id ?>" ).tabs(); 
        $("#ta3").click(function(){		 
            $.post(hn+'pegawai/load_child_detail_pendidikan', {nik: nik}, function(data) {
                $("#info_pendidikan").html(data); 
                $("#info_pelatihan").hide(); 	
                $("#info_pendidikan").show(); 	
				
            });
        });
        $("#ta4").click(function(){		 
            showKarir();
        });
        $("#ta2").click(function(){		 
            $("#info_istri").show();
            $("#info_ortu").hide();
            $("#info_mertua").hide();
            $("#info_anak").hide();
			  
        }); 
        $("#ta9").click(function(){		   		 
            showKompetensi();
        });
    });
</script>
<script>
	
    $(function() {
	 
        $('#info_istri').hide();
        $('#istri_link').attr('class','active');
        $('#ortu_link').attr('class','active2');
        $('#mertua_link').attr('class','active2');
        $('#anak_link').attr('class','active2');							
        $('#info_pendidikan').show();
        $('#pendidikan_link').attr('class','active');
        $('#pelatihan_link').attr('class','active2');				
        $('#info_pengalaman').show();
        $('#pengalaman_link').attr('class','active');
        $('#mutasi_link').attr('class','active2');				
        $('#info_penghargaan').show();
        $('#penghargaan_link').attr('class','active');
        $('#hukuman1_link').attr('class','active2');
        $('#hukuman2_link').attr('class','active2');				
        $('#info_keterangan').show();
        $('#keterangan_link').attr('class','active');
        $('#keahlian_link').attr('class','active2');
        $('#info_pangkat').hide();
        $('#info_penghargaan').hide();
        $('#info_keterangan').hide();
        
    });
    $(function() {
        $( "#tabs_2" ).tabs();
    });
	
    function showInfo(id_nya,id2,id3,id4,cur_id){
        $('#istri_link').attr('class','active2');
        $('#ortu_link').attr('class','active2');
        $('#mertua_link').attr('class','active2');
        $('#anak_link').attr('class','active2');
        $('#info_anak').hide();
        $('#'+id_nya).show();
        $('#'+id2).hide();
        $('#'+id3).hide();
        $('#'+id4).hide();
        $('#'+cur_id).attr('class','active');				
    }			
	
    function showPelatihan(id_nya,cur_id){
        var hn = '<?php echo base_url() ?>';
        var nik=$('#nik_hidden').val();
        $.post(hn+'pegawai/load_child_detail_pelatihan', {nik: nik}, function(data) {
            $("#info_pelatihan").html(data);  	
        });
        $('#info_pendidikan').hide();
        $('#info_pelatihan').show();		
    }
            
    function showPendidikan(id_nya,cur_id){
        var hn = '<?php echo base_url() ?>';
        var nik=$('#nik_hidden').val();
        $.post(hn+'pegawai/load_child_detail_pendidikan', {nik: nik}, function(data) {
            $("#info_pendidikan").html(data); 
            $("#info_pelatihan").hide(); 	
            $("#info_pendidikan").show(); 
            $("#info_hukuman").hide();	
        });		
    }
            
    function showKarir(id_nya,cur_id){
        var hn = '<?php echo base_url() ?>';
        var nik=$('#nik_hidden').val();
        $.post(hn+'pegawai/load_child_detail_pengalaman', {nik: nik}, function(data) {
            $("#info_pengalaman").html(data); 
            $("#info_pengalaman").show();
            $("#info_mutasi").hide();
            $("#info_penghargaan").hide();
            $("#info_pangkat").hide();
            $("#info_hukuman").hide();
        });		
    }
	
    function showMutasi(id_nya,cur_id){
        var hn = '<?php echo base_url() ?>';
        var nik=$('#nik_hidden').val();		
        $.post(hn+'pegawai/load_child_detail_mutasi', {nik: nik}, function(data) {
            $("#info_mutasi").html(data); 
            $("#info_mutasi").show();
            $("#info_pengalaman").hide();
            $("#info_pangkat").hide();
            $("#info_penghargaan").hide();
            $("#info_hukuman").hide();
        });		
    }
	
    function showPangkat(id_nya,cur_id){
        var hn = '<?php echo base_url() ?>';
        var nik=$('#nik_hidden').val();		
        $.post(hn+'pegawai/load_child_detail_pangkat', {nik: nik}, function(data) {
            $("#info_pangkat").html(data); 
            $("#info_pangkat").show();
            $("#info_mutasi").hide();
            $("#info_pengalaman").hide();
            $("#info_penghargaan").hide();
            $("#info_hukuman").hide();
        });
		
    }
    function showPenghargaan(id_nya,cur_id){
        var hn = '<?php echo base_url() ?>';
        var nik=$('#nik_hidden').val();		
        $.post(hn+'pegawai/load_child_detail_penghargaan', {nik: nik}, function(data) {
            $("#info_penghargaan").html(data); 
            $("#info_penghargaan").show();
            $("#pangkat").hide();
            $("#info_mutasi").hide();
            $("#info_pangkat").hide();
            $("#info_pengalaman").hide();
            $("#info_hukuman").hide();
        });
		
    }
    function showHukuman(id_nya,cur_id){
        var hn = '<?php echo base_url() ?>';
        var nik=$('#nik_hidden').val();		
        $.post(hn+'pegawai/load_child_detail_hukuman', {nik: nik}, function(data) {
            $("#info_hukuman").html(data); 
            $("#info_hukuman").show();
            $("#pangkat").hide();
            $("#info_mutasi").hide();
            $("#info_pangkat").hide();
            $("#info_pengalaman").hide();
            $("#info_penghargaan").hide();
        });
		
    }
    function showKompetensi(){
        var hn = '<?php echo base_url() ?>';
        var nik=$('#nik_hidden').val();		
        $.post(hn+'pegawai/load_child_detail_kompetensi', {nik: nik}, function(data) {
            $("#info_kompetensi").html(data); 
            $("#info_kompetensi").show();	 
        });		
    }
            
    function showAnak(){
        var hn = '<?php echo base_url() ?>';
        var nik=$('#nik_hidden').val();		
        $.post(hn+'pegawai/load_child_detail_anak', {nik: nik}, function(data) {
            $("#info_anak").html(data); 
            $("#info_anak").show();	 
            $("#info_istri").hide();	 
            $("#info_ortu").hide();	 
            $("#info_mertua").hide();		
        });		
    }
	
    function showKeterangan(id_nya,cur_id){
        $('#keterangan_link').attr('class','active2');
        $('#keahlian_link').attr('class','active2');
        $('#info_keterangan').hide();
        $('#info_keahlian').hide();
        $('#'+id_nya).show();
        $('#'+cur_id).attr('class','active');		
    }
</script>
<script type="text/javascript">
    $('document').ready(function(){
        $("#info_istri").show();
        $("#info_ortu").hide();
        $("#info_mertua").hide();
        $("#info_anak").hide();		 
        $("#info_pendidikan").show();
        $("#info_pelatihan").hide();
        $("#info_keterangan").hide();
        $("#info_keahlian").hide();		
        $("#info_pengalaman").show();
        $("#info_mutasi").hide();
        $("#inf_pangkat").hide();
        $("#info_penghargaan").hide();
        $("#info_hukuman1").hide();
        $("#info_hukuman2").hide();
    });
</script>