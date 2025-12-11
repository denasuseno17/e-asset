<table class="table table-striped table-bordered table-hover datatable dataTable">
    <thead>
        <tr>
            <th class="cell-first">AREA</th>
            <th>JUMLAH</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($data_table as $value) : ?>
            <tr style="font-weight: bold !important;">
                <td class="cell-first"><?php echo $value['name'] ?></td>
                <td align="center"><?php echo number_format($value['y'], 0, '', '.'); ?></td>
            </tr>
            <?php
            if (count($value['drilldown'])) :
                foreach ($value['drilldown'] as $value2) :
                    ?>
                    <tr>
                        <td class="cell-first"><i class="icon-menu"></i> <?php echo $value2[0]; ?></td>
                        <td align="center"><?php echo number_format($value2[1], 0, '', '.'); ?></td>
                    </tr>
                    <?php
                endforeach;
            endif;
            ?>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr style="font-weight: bold;">
            <td  align="center" class="cell-first">TOTAL</td>
            <td  align="center"><?php echo number_format($total, 0, '', '.') ?></td>
        </tr>
    </tfoot>
</table>
