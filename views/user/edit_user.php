<div class="box-title">
    <?php echo (isset($title)) ? $title : 'Untitle'; ?>
</div>
<div class="box-content">
    <?php
    $hidden_form = array('id' => !empty($id) ? $id : '');
    echo form_open('dashboard/update_user', array('id' => 'finput', 'class' => 'form-horizontal'), $hidden_form);
    ?>
    <!--<form id="form1" name="form1" method="post" action="<?php echo base_url() . 'dashboard/update_user'; ?>">-->
    <?php
    if (!empty($data_user)) {
        $no = 1;
        $d = base_url();
        foreach ($data_user as $data):
            ?>

            <?php if (!empty($message)) { ?>
                <div class="alert alert-<?php echo $status; ?>">
                    <?php echo $message; ?>
                </div>
            <?php } ?>
            <table>
                <tr>
                    <td><label for="select" class="control-label">NIP</label></td>
                    <td>:</td>
                    <td> <input readonly name="txtnik" type="text" id="txtnik" value="<?php echo $data->nik ?>"/></td>
                </tr>
                <tr>
                    <td><label for="select" class="control-label">Username</label></td>
                    <td>:</td>
                    <td><input readonly name="txtulama" type="text" id="txtulama" value="<?php echo $data->user_name ?>" style="width: 250px" /></td>
                </tr>
                <tr>
                    <td><label for="select" class="control-label">Password Lama</label></td>
                    <td>:</td>
                    <td><input name="txtplama" type="password" id="txtplama" style="width: 300px" /></td>
                </tr>
                <tr>
                    <td><label for="select" class="control-label">Password Baru</label></td>
                    <td>:</td>
                    <td><input name="txtpbaru" type="password" id="txtpbaru" style="width: 300px" /> <input name="status" type="hidden" id="status"/></td>
                </tr>
                <tr>
                    <td><label for="select" class="control-label">Ulang Password Baru</label></td>
                    <td>:</td>
                    <td><input name="txtpbaruconf" value="" type="password" id="txtpbaruconf" style="width: 300px" /></td>
                </tr>
            </table>
            <div class="form-actions">
                <input type="submit" class="blue btn" value="Simpan">
                <input type="reset" class="btn">
            </div>

            <?php
            $no++;
        endforeach;
    }
    ?>
    <div id="table_grid_tampung" style="border-radius: 5px; width:700px"></div>
    <?php echo form_close(); ?>
</div>