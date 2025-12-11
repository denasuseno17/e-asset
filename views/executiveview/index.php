<div class="inner_content">
    <div class="user_bar">
        <div class="row-fluid">
            <div class="float_left">
                <h3><span><?php echo (isset($title)) ? $title : 'Untitle'; ?></span></h3>
            </div>
        </div>
    </div>

    <div class="widgets_area">     
        <div class="row-fluid">

            <div class="navbar-inner">
                <ul class="nav nav-tabs" id="myTabs">
                    <?php
                    $idx_tab = 0;
                    foreach ($tabs as $key => $value) :
                        $idx_tab++;
                        ?>
                        <li class="<?php echo $idx_tab == 1 ? 'active' : ''; ?>"><a href="<?php echo '#tabs-' . $idx_tab; ?>" data-toggle="tab" data-source="<?php echo $value; ?>"><?php echo $key; ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="tab-content">
                <?php
                $idx_tab = 0;
                foreach ($tabs as $key => $value) :
                    $idx_tab++;
                    ?>
                    <div class="tab-pane no_padding <?php echo $idx_tab == 1 ? 'active' : ''; ?>" id="<?php echo 'tabs-' . $idx_tab; ?>"></div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(function() {
        config_tabs_ajax('#myTabs');
    });
</script>