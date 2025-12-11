<ul class="rows">
    <?php
    if (count($data) > 0):
        foreach ($data as $val) :
            ?>
            <li>
                <span class="icon warning"><i class="icon-bullhorn"></i></span>
                <p><span class="style9"><?php echo anchor($val['link'], $val['label']); ?></p>
            </li>
            <?php
        endforeach;
    else :
        ?>    
        <li>
            <p>- Tidak ada informasi persetujuan untuk anda -</p>
        </li>
    <?php endif; ?>   
</ul>