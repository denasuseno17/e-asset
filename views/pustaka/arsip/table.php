
<table id="table_list_pegawai" class="table table-bordered table-hover datatable dataTable">
    <thead>
        <tr>
            <th style="width: 50px;"><i class="icon-sitemap"></i></th>
            <th>Nama Pengguna</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <?php
    $total_group = $pengguna_group->num_rows();
    $idx_group = 0;
    foreach ($pengguna_group->result() as $group) :
        $idx_group++;
        $group_up = '';
        $group_down = '';
        if ($idx_group == 1) {
            $group_up = 'disabled="disabled"';
        } else if ($idx_group == $total_group) {
            $group_down = 'disabled="disabled"';
        }
        ?>
        <tr id="default_row_select">
            <td align="center"><img style="cursor: pointer;" src="<?php echo base_url() . 'images/bawah.png' ?>" onclick="qslide('<?php echo $group->kd_pengguna; ?>');" /></td>
            <td colspan="5" style="font-weight: bold;font-size: 12px;"><i class="<?php echo $group->kd_pengguna; ?>"></i> &nbsp; <?php echo $group->nama_pengguna; ?></td>
        </tr>
        <tbody id="menu_group_<?php echo $group->kd_pengguna ?>">
            <?php
            if (isset($pengguna[$group->kd_pengguna])) :
                if (isset($menu[$group->kd_pengguna][0])) :
                    $total_menu_1 = count($menu[$group->kd_pengguna][0]);
                    $idx_menu_1 = 0;
                    foreach ($menu[$group->kd_pengguna][0] as $value) :
                        $idx_menu_1++;
                        $id = $value['kd_pengguna'];
                        $group_menu_1_up = '';
                        $group_menu_1_down = '';
                        if ($idx_menu_1 == 1) {
                            $group_menu_1_up = 'disabled="disabled"';
                        }
                        if ($idx_menu_1 == $total_menu_1) {
                            $group_menu_1_down = 'disabled="disabled"';
                        }
                        ?>
                        <tr>
                            <td align="center"><i class="icon-menu"></i></td>
                            <td style="color: blue;font-weight: bold;"><?php echo $value['nama_pengguna']; ?></td>


                            <td align="center">
                                <?php
                                $action1 = '';
                                if ($this->access_right->otoritas('edit')) {
                                    $action1 .= anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn transparant', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('menu/edit/' . $id)));
                                }
                                if ($this->access_right->otoritas('delete')) {
                                    $action1 .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn transparant', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('menu/delete/' . $id), 'style' => 'margin-left:5px;'));
                                }
                                echo!empty($action1) ? $action1 : '<i class="icon-lock denied-color" title="Acces Denied"></i>';
                                ?>
                            </td>
                        </tr>

                                        <?php
                                    endforeach;
                        endif;
                endif;
            ?>
        </tbody>
    <?php endforeach; ?>
</table>