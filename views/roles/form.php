<div class="box-title">
    <?php echo (isset($title)) ? $title : 'Untitle';?>
</div>
<div class="box-content">
    <?php
    $hidden_form = array('id' => !empty($id) ? $id : '');
    echo form_open_multipart($form_action, array('id' => 'finput', 'class' => 'form-horizontal'), $hidden_form);
    ?>
    <div class="control-group">
        <label for="password" class="control-label">Nama Role <span class="required">*</span></label>
        <div class="controls">
            <?php echo form_input('nama_role', !empty($default->grup_nama) ? $default->grup_nama : '', 'class="span5"'); ?>
        </div>
    </div>
    <div class="control-group">
        <label for="password" class="control-label">Dekripsi</label>
        <div class="controls">
            <?php echo form_textarea('deskripsi', !empty($default->grup_deskripsi) ? $default->grup_deskripsi : '', 'class="span7" rows="4"'); ?>
        </div>
    </div>
    <div class="control-group">
        <label for="password" class="control-label">Grup Admin ?</label>
        <div class="controls">
            <?php echo form_checkbox('grup_pusat', 't', !empty($default->grup_pusat) ? ($default->grup_pusat == 't' ? TRUE : FALSE) : false); ?> <span class="text-info">Centang jika role merupakan Grup Admin.</span> 
        </div>
    </div>
    <div class="control-group">
        <label for="select" class="control-label">Dokumen SOP <span class="required" id="group_surat_dokter" style="display: none;">*</span></label>
        <div class="controls">
            <div class="fileupload fileupload-new" data-provides="fileupload">
                <div class="input-append">
                    <div class="uneditable-input span3">
                        <i class="icon-file fileupload-exists"></i> <span class="fileupload-name fileupload-preview"><?php echo!empty($default->sop_name) ? '<i class="icon-file"></i> ' . $default->sop_name : ''; ?></span>
                    </div>
                    <span class="btn btn-file">
                        <span class="fileupload-new">Select file</span>
                        <span class="fileupload-exists">Change</span>
                        <?php echo form_upload('attachment'); ?>
                    </span>
                    <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                </div>
            </div>
        </div>
    </div>



    <div class="widgets_area" style="padding-bottom:0;">
        <table id="tempt_table_list_pegawai" class="table table-bordered table-hover datatable dataTable dataMiddle" >
            <thead>
                <tr>
                    <th class="check" ><?php echo form_checkbox('cb_select_menu', '', false, 'id="cb_select_menu" target-selected="cb_select" onchange="select_all(this.id)"'); ?></th>
                    <th class="nama_menu" >Nama Menu</th>
                    <th class="view" >View</th>
                    <th class="add" >Add</th>
                    <th class="edit" >Edit</th>
                    <th class="delete" >Delete</th>
                    <th class="approve" >Approve</th>
                    <th class="import" >Import</th>
                    <th class="export" >Export</th>
                    <th class="otoritas" >
                        Otoritas Data<br>
                        <?php
                            echo form_dropdown('', hgenerator::$ororitas_data, '', 'class="span8" onchange="main_otor_data(this.value)"');
                        ?>
                    </th>
                </tr>
            </thead>
        </table>
    </div>

    <div class="widgets_area" style="height:400px;overflow:auto;padding-top:0;">
        <table id="table_list_pegawai" class="table table-bordered table-hover datatable dataTable dataMiddle" >
            <tfoot>
                <tr>
                    <th class="check" >&nbsp;</th>
                    <th class="nama_menu" >Nama Menu</th>
                    <th class="view" >View</th>
                    <th class="add" >Add</th>
                    <th class="edit" >Edit</th>
                    <th class="delete" >Delete</th>
                    <th class="approve" >Approve</th>
                    <th class="import" >Import</th>
                    <th class="export" >Export</th>
                    <th class="otoritas" >Otoritas Data</th>
                </tr>
            </tfoot>
            <?php foreach ($menu_group->result() as $group) : ?>
                <tr id="default_row_select">
                    <td align="center"><img style="cursor: pointer;" src="<?php echo base_url() . 'images/bawah.png' ?>" onclick="qslide('<?php echo $group->kd_grup_menu; ?>');" /></td>
                    <td colspan="9" style="font-weight: bold;font-size: 12px;"><?php echo $group->nama_grup_menu; ?></td>
                </tr>
                <tbody id="menu_group_<?php echo $group->kd_grup_menu ?>">
                    <?php
                    if (isset($menu[$group->kd_grup_menu])) :
                        if (isset($menu[$group->kd_grup_menu][0])) :
                            foreach ($menu[$group->kd_grup_menu][0] as $value) :
                                ?>
                                <tr>
                                    <td align="center"><i class="icon-menu"></i></td>
                                    <td style="color: blue;font-weight: bold;"><?php echo $value['nama_menu']; ?></td>
                                    <td align="center"><?php echo form_checkbox('otoritas_menu_view[' . $value['kd_menu'] . ']', $value['kd_menu'], in_array($value['kd_menu'], $roles['is_view']) ? true : false, 'class="cb_select" target-selected="cb_select_baris_' . $value['kd_menu'] . '" id="cb_select_menu_' . $value['kd_menu'] . '" onchange="select_all(this.id)" '); ?></td>
                                    <td align="center"><?php echo form_checkbox('otoritas_menu_add[' . $value['kd_menu'] . ']', $value['kd_menu'], in_array($value['kd_menu'], $roles['is_add']) ? true : false, 'class="cb_select cb_select_baris_' . $value['kd_menu'] . '"'); ?></td>
                                    <td align="center"><?php echo form_checkbox('otoritas_menu_edit[' . $value['kd_menu'] . ']', $value['kd_menu'], in_array($value['kd_menu'], $roles['is_edit']) ? true : false, 'class="cb_select cb_select_baris_' . $value['kd_menu'] . '"'); ?></td>
                                    <td align="center"><?php echo form_checkbox('otoritas_menu_delete[' . $value['kd_menu'] . ']', $value['kd_menu'], in_array($value['kd_menu'], $roles['is_delete']) ? true : false, 'class="cb_select cb_select_baris_' . $value['kd_menu'] . '"'); ?></td>
                                    <td align="center"><?php echo form_checkbox('otoritas_menu_approve[' . $value['kd_menu'] . ']', $value['kd_menu'], in_array($value['kd_menu'], $roles['is_approve']) ? true : false, 'class="cb_select cb_select_baris_' . $value['kd_menu'] . '"'); ?></td>
                                    <td align="center"><?php echo form_checkbox('otoritas_menu_export[' . $value['kd_menu'] . ']', $value['kd_menu'], in_array($value['kd_menu'], $roles['is_import']) ? true : false, 'class="cb_select cb_select_baris_' . $value['kd_menu'] . '"'); ?></td>
                                    <td align="center"><?php echo form_checkbox('otoritas_menu_print[' . $value['kd_menu'] . ']', $value['kd_menu'], in_array($value['kd_menu'], $roles['is_print']) ? true : false, 'class="cb_select cb_select_baris_' . $value['kd_menu'] . '"'); ?></td>
                                    <td align="center"><?php echo form_dropdown('otoritas_menu_otordata[' . $value['kd_menu'] . ']', hgenerator::$ororitas_data, isset($roles['act'][$value['kd_menu']]) ? $roles['act'][$value['kd_menu']] : '', 'class="span8 dropdown_roles"'); ?></td>
                                </tr>

                                <?php
                                if (isset($menu[$group->kd_grup_menu][$value['kd_menu']])) :
                                    foreach ($menu[$group->kd_grup_menu][$value['kd_menu']] as $value2) :
                                        ?>
                                        <tr>
                                            <td style="padding-right: 16px;" align="right"><i class="icon-menu"></i></td>
                                            <td style="font-weight: bold;"><?php echo $value2['nama_menu']; ?></td>
                                            <td align="center"><?php echo form_checkbox('otoritas_menu_view[' . $value2['kd_menu'] . ']', $value2['kd_menu'], in_array($value2['kd_menu'], $roles['is_view']) ? true : false, 'class="cb_select" target-selected="cb_select_baris_' . $value2['kd_menu'] . '" id="cb_select_menu_' . $value2['kd_menu'] . '" onchange="select_all(this.id)" '); ?></td>
                                            <td align="center"><?php echo form_checkbox('otoritas_menu_add[' . $value2['kd_menu'] . ']', $value2['kd_menu'], in_array($value2['kd_menu'], $roles['is_add']) ? true : false, 'class="cb_select cb_select_baris_' . $value2['kd_menu'] . '"'); ?></td>
                                            <td align="center"><?php echo form_checkbox('otoritas_menu_edit[' . $value2['kd_menu'] . ']', $value2['kd_menu'], in_array($value2['kd_menu'], $roles['is_edit']) ? true : false, 'class="cb_select cb_select_baris_' . $value2['kd_menu'] . '"'); ?></td>
                                            <td align="center"><?php echo form_checkbox('otoritas_menu_delete[' . $value2['kd_menu'] . ']', $value2['kd_menu'], in_array($value2['kd_menu'], $roles['is_delete']) ? true : false, 'class="cb_select cb_select_baris_' . $value2['kd_menu'] . '"'); ?></td>
                                            <td align="center"><?php echo form_checkbox('otoritas_menu_approve[' . $value2['kd_menu'] . ']', $value2['kd_menu'], in_array($value2['kd_menu'], $roles['is_approve']) ? true : false, 'class="cb_select cb_select_baris_' . $value2['kd_menu'] . '"'); ?></td>
                                            <td align="center"><?php echo form_checkbox('otoritas_menu_export[' . $value2['kd_menu'] . ']', $value2['kd_menu'], in_array($value2['kd_menu'], $roles['is_import']) ? true : false, 'class="cb_select cb_select_baris_' . $value2['kd_menu'] . '"'); ?></td>
                                            <td align="center"><?php echo form_checkbox('otoritas_menu_print[' . $value2['kd_menu'] . ']', $value2['kd_menu'], in_array($value2['kd_menu'], $roles['is_print']) ? true : false, 'class="cb_select cb_select_baris_' . $value2['kd_menu'] . '"'); ?></td>
                                            <td align="center"><?php echo form_dropdown('otoritas_menu_otordata[' . $value2['kd_menu'] . ']', hgenerator::$ororitas_data, isset($roles['act'][$value2['kd_menu']]) ? $roles['act'][$value2['kd_menu']] : '', 'class="span8 dropdown_roles"'); ?></td>
                                        </tr>
                                        <?php
                                        if (isset($menu[$group->kd_grup_menu][$value2['kd_menu']])) :
                                            $total_menu_3 = count($menu[$group->kd_grup_menu][$value2['kd_menu']]);
                                            $idx_menu_3 = 0;
                                            foreach ($menu[$group->kd_grup_menu][$value2['kd_menu']] as $value3) :
                                                $idx_menu_3++;
                                                $id3 = $value3['kd_menu'];
                                                $group_menu_3_up = '';
                                                $group_menu_3_down = '';
                                                if ($idx_menu_3 == 1) {
                                                    $group_menu_3_up = 'disabled="disabled"';
                                                }
                                                if ($idx_menu_3 == $total_menu_3) {
                                                    $group_menu_3_down = 'disabled="disabled"';
                                                }
                                                ?>

                                                <tr>
                                                    <td align="right"><i class="icon-menu"></i></td>
                                                    <td><?php echo $value3['nama_menu']; ?></td>
                                                    <td align="center"><?php echo form_checkbox('otoritas_menu_view[' . $value3['kd_menu'] . ']', $value3['kd_menu'], in_array($value3['kd_menu'], $roles['is_view']) ? true : false, 'class="cb_select" target-selected="cb_select_baris_' . $value3['kd_menu'] . '" id="cb_select_menu_' . $value3['kd_menu'] . '" onchange="select_all(this.id)" '); ?></td>
                                                    <td align="center"><?php echo form_checkbox('otoritas_menu_add[' . $value3['kd_menu'] . ']', $value3['kd_menu'], in_array($value3['kd_menu'], $roles['is_add']) ? true : false, 'class="cb_select cb_select_baris_' . $value3['kd_menu'] . '"'); ?></td>
                                                    <td align="center"><?php echo form_checkbox('otoritas_menu_edit[' . $value3['kd_menu'] . ']', $value3['kd_menu'], in_array($value3['kd_menu'], $roles['is_edit']) ? true : false, 'class="cb_select cb_select_baris_' . $value3['kd_menu'] . '"'); ?></td>
                                                    <td align="center"><?php echo form_checkbox('otoritas_menu_delete[' . $value3['kd_menu'] . ']', $value3['kd_menu'], in_array($value3['kd_menu'], $roles['is_delete']) ? true : false, 'class="cb_select cb_select_baris_' . $value3['kd_menu'] . '"'); ?></td>
                                                    <td align="center"><?php echo form_checkbox('otoritas_menu_approve[' . $value3['kd_menu'] . ']', $value3['kd_menu'], in_array($value3['kd_menu'], $roles['is_approve']) ? true : false, 'class="cb_select cb_select_baris_' . $value3['kd_menu'] . '"'); ?></td>
                                                    <td align="center"><?php echo form_checkbox('otoritas_menu_export[' . $value3['kd_menu'] . ']', $value3['kd_menu'], in_array($value3['kd_menu'], $roles['is_import']) ? true : false, 'class="cb_select cb_select_baris_' . $value3['kd_menu'] . '"'); ?></td>
                                                    <td align="center"><?php echo form_checkbox('otoritas_menu_print[' . $value3['kd_menu'] . ']', $value3['kd_menu'], in_array($value3['kd_menu'], $roles['is_print']) ? true : false, 'class="cb_select cb_select_baris_' . $value3['kd_menu'] . '"'); ?></td>
                                                    <td align="center"><?php echo form_dropdown('otoritas_menu_otordata[' . $value3['kd_menu'] . ']', hgenerator::$ororitas_data, isset($roles['act'][$value3['kd_menu']]) ? $roles['act'][$value3['kd_menu']] : '', 'class="span8 dropdown_roles"'); ?></td>
                                                </tr>

                                                <?php
                                            endforeach;
                                        endif;
                                    endforeach;
                                endif;
                            endforeach;
                        endif;
                    endif;
                    ?>
                </tbody>
            <?php endforeach; ?>
        </table>
    </div>
    <span class="required">* harus diisi</span>
    <div class="form-actions">
        <?php echo anchor(null, '<i class="icon-save"></i> Simpan', array('id' => 'button-save', 'class' => 'blue btn', 'onclick' => "simpan_data(this.id, '#finput', '#button-back')")); ?>
        <?php echo anchor(null, '<i class="icon-circle-arrow-left"></i> Kembali', array('id' => 'button-back', 'class' => 'btn', 'onclick' => 'close_form(this.id)')); ?>
    </div>
    <?php echo form_close(); ?>
</div>

<div id="form-content-modal-pegawai" class="modal fade modal-xxlarge"></div>

<script type="text/javascript">
    function qslide(id) {
        $('#menu_group_' + id).slideToggle();
    }

    function main_otor_data(val) {
        $('.dropdown_roles').val(val);
    }
    // Jquery ready
    $(document).ready(function() {
        var table_list_pegawai = $('#table_list_pegawai').css('width');
        var table_list_pegawai_check = $('#table_list_pegawai .check').css('width');
        var table_list_pegawai_nama_menu = $('#table_list_pegawai .nama_menu').css('width');
        var table_list_pegawai_view = $('#table_list_pegawai .view').css('width');
        var table_list_pegawai_add = $('#table_list_pegawai .add').css('width');
        var table_list_pegawai_edit = $('#table_list_pegawai .edit').css('width');
        var table_list_pegawai_delete = $('#table_list_pegawai .delete').css('width');
        var table_list_pegawai_approve = $('#table_list_pegawai .approve').css('width');
        var table_list_pegawai_import = $('#table_list_pegawai .import').css('width');
        var table_list_pegawai_export = $('#table_list_pegawai .export').css('width');
        var table_list_pegawai_otoritas = $('#table_list_pegawai .otoritas').css('width');

        $('#tempt_table_list_pegawai').css('width',table_list_pegawai);
        $('#tempt_table_list_pegawai .check').css('width',table_list_pegawai_check);
        $('#tempt_table_list_pegawai .nama_menu').css('width',table_list_pegawai_nama_menu);
        $('#tempt_table_list_pegawai .view').css('width',table_list_pegawai_view);
        $('#tempt_table_list_pegawai .add').css('width',table_list_pegawai_add);
        $('#tempt_table_list_pegawai .edit').css('width',table_list_pegawai_edit);
        $('#tempt_table_list_pegawai .delete').css('width',table_list_pegawai_delete);
        $('#tempt_table_list_pegawai .approve').css('width',table_list_pegawai_approve);
        $('#tempt_table_list_pegawai .import').css('width',table_list_pegawai_import);
        $('#tempt_table_list_pegawai .export').css('width',table_list_pegawai_export);
        $('#tempt_table_list_pegawai .otoritas').css('width',table_list_pegawai_otoritas);
        $('#table_list_pegawai thead').css('visibility','hidden');
        $('#table_list_pegawai thead th').css({'line-height':'3px','line-height':'0','padding':'0 8px'});
    });
    

    
</script>