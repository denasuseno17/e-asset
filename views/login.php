<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>E-ASSET - PT. Artdeco Sejahtera Abadi</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="">
        <meta name="author" content="">

        <!-- Le styles -->
        <link href="<?php echo base_url(); ?>css/bootstrap.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>css/bootstrap-responsive.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>css/stylesheet.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>icon/font-awesome.css" rel="stylesheet">

        <!-- Le fav and touch icons -->
        <link rel="apple-touch-icon-precomposed" sizes="144x144" href="<?php echo base_url(); ?>img/apple-touch-icon-144-precomposed.html">
        <link rel="apple-touch-icon-precomposed" sizes="114x114" href="<?php echo base_url(); ?>img/apple-touch-icon-114-precomposed.html">
        <link rel="apple-touch-icon-precomposed" sizes="72x72" href="<?php echo base_url(); ?>img/apple-touch-icon-72-precomposed.html">
        <link rel="apple-touch-icon-precomposed" href=<?php echo base_url(); ?>"img/apple-touch-icon-57-precomposed.html">
        <link rel="shortcut icon" href="<?php echo base_url(); ?>images/favicon.ico">

        <!-- HTML5 shim, for IE6-8 support of HTML5 elements -->
        <!--[if lt IE 9]>
          <script src="js/html5shiv.js"></script>
        <![endif]-->
    </head>

    <body class="blue-login">

        <div class="login-container">
            <div class="login-header bordered">
                <h4>Logging in</h4>
            </div>
            <?php if (!empty($message)) { ?>
                <div class="alert alert-error">
                    <?php echo $message; ?>
                </div>
            <?php } ?>
            <form action="<?php echo base_url() ?>login/cek_auth" method="post">
                <div class="login-field">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" placeholder="Username">
                    <i class="icon-user"></i>
                </div>
                <div class="login-field">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="Password">
                    <i class="icon-lock"></i>
                </div>
                <div class="login-button">
                    <button type="submit" class="pull-right yellow btn btn-xlarge">Login<i class="icon-home"></i></button>
                </div>

                <img src="<?php echo base_url(); ?>images/logoartdeco.jpg" style="max-width:250px; max-height:250px;">
            </form>
        </div>

        <!-- Le javascript
        ================================================== -->
        <!-- Placed at the end of the document so the pages load faster -->
        <script src="<?php echo base_url(); ?>js/jquery-1.10.2.js"></script>
        <script src="<?php echo base_url(); ?>js/jquery-ui-1.10.3.js"></script>
        <script src="<?php echo base_url(); ?>js/bootstrap.js"></script>

        <script src="<?php echo base_url(); ?>js/library/jquery.collapsible.min.js"></script>
        <script src="<?php echo base_url(); ?>js/library/jquery.mCustomScrollbar.min.js"></script>
        <script src="<?php echo base_url(); ?>js/library/jquery.mousewheel.min.js"></script>
        <script src="<?php echo base_url(); ?>js/library/jquery.uniform.min.js"></script>


        <script src="<?php echo base_url(); ?>js/library/jquery.sparkline.min.js"></script>
        <script src="<?php echo base_url(); ?>js/library/chosen.jquery.min.js"></script>
        <script src="<?php echo base_url(); ?>js/library/jquery.easytabs.js"></script>
        <script src="<?php echo base_url(); ?>js/library/flot/excanvas.min.js"></script>
        <script src="<?php echo base_url(); ?>js/library/flot/jquery.flot.js"></script>
        <script src="<?php echo base_url(); ?>js/library/flot/jquery.flot.pie.js"></script>
        <script src="<?php echo base_url(); ?>js/library/flot/jquery.flot.selection.js"></script>
        <script src="<?php echo base_url(); ?>js/library/flot/jquery.flot.resize.js"></script>
        <script src="<?php echo base_url(); ?>js/library/flot/jquery.flot.orderBars.js"></script>
        <script src="<?php echo base_url(); ?>js/library/maps/jquery.vmap.js"></script>
        <script src="<?php echo base_url(); ?>js/library/maps/maps/jquery.vmap.world.js"></script>
        <script src="<?php echo base_url(); ?>js/library/maps/data/jquery.vmap.sampledata.js"></script>
        <script src="<?php echo base_url(); ?>js/library/jquery.autosize-min.js"></script>
        <script src="<?php echo base_url(); ?>js/library/charCount.js"></script>
        <script src="<?php echo base_url(); ?>js/library/jquery.minicolors.js"></script>
        <script src="<?php echo base_url(); ?>js/library/jquery.tagsinput.js"></script>
        <script src="<?php echo base_url(); ?>js/library/fullcalendar.min.js"></script>
        <script src="<?php echo base_url(); ?>js/library/footable/footable.js"></script>
        <script src="<?php echo base_url(); ?>js/library/footable/data-generator.js"></script>

        <script src="<?php echo base_url(); ?>js/library/bootstrap-datetimepicker.js"></script>
        <script src="<?php echo base_url(); ?>js/library/bootstrap-timepicker.js"></script>
        <script src="<?php echo base_url(); ?>js/library/bootstrap-datepicker.js"></script>
        <script src="<?php echo base_url(); ?>js/library/bootstrap-fileupload.js"></script>
        <script src="<?php echo base_url(); ?>js/library/jquery.inputmask.bundle.js"></script>

        <script src="<?php echo base_url(); ?>js/library/jquery.backstretch.min.js"></script>

        <script src="<?php echo base_url(); ?>js/flatpoint_core.js"></script>

        <script>
            jQuery(document).ready(function($) {
                $('.uniform').uniform();
            });
        </script>
        <!-- <script type="text/javascript" src="http://<?php echo getenv('HTTP_HOST'); ?>/moodle/login/logout.php"></script> //-->

    </body>
</html>
