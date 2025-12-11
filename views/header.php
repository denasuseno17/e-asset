<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>PT. ARTDECO SEJAHTERA ABADI</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="">
        <meta name="author" content="">

        <!-- Le styles -->
        <link href="<?php echo base_url(); ?>css/bootstrap.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>css/bootstrap-responsive.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>css/stylesheet.css" rel="stylesheet">
<!--        <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>assets/easyui/themes/default/easyui.css"/> -->
        <link href="<?php echo base_url() ?>icon/font-awesome.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>css/custom.css" rel="stylesheet">
        
        
        <script type="text/javascript" src="<?php echo base_url() ?>js/clock.js"></script>
        <script src="<?php echo base_url() ?>js/jquery-1.10.2.js"></script>
<!--        <script src="<?php echo base_url() ?>js/jquery.min.js"></script>-->
        <script src="<?php echo base_url(); ?>js/jquery-ui-1.10.3.js"></script>
        <script src="<?php echo base_url() ?>js/global.js"></script>
<!--        <script src="<?php echo base_url() ?>assets/easyui/jquery.easyui.min.js"></script> -->
        <script src="<?php echo base_url() ?>js/highchart/highcharts.js"></script>

        <!-- Le fav and touch icons -->
        <link rel="apple-touch-icon-precomposed" sizes="144x144" href="<?php echo base_url(); ?>img/apple-touch-icon-144-precomposed.html">
        <link rel="apple-touch-icon-precomposed" sizes="114x114" href="<?php echo base_url(); ?>img/apple-touch-icon-114-precomposed.html">
        <link rel="apple-touch-icon-precomposed" sizes="72x72" href="<?php echo base_url(); ?>img/apple-touch-icon-72-precomposed.html">
        <link rel="apple-touch-icon-precomposed" href="<?php echo base_url(); ?>img/apple-touch-icon-57-precomposed.html">

        <link rel="shortcut icon" href="<?php echo base_url(); ?>images/logoartdeco2.jpg">

        <!-- HTML5 shim, for IE6-8 support of HTML5 elements -->
        <!--[if lt IE 9]>
          <script src="js/html5shiv.js"></script>
        <![endif]-->
    </head>

    <body>
        <div id="helpdialog" style="display:none"></div>
        <header class="blue"> <!-- Header start -->
            <a href="<?php echo base_url() ?>" class="logo_image"><img src="<?php echo base_url(); ?>images/logoartdeco.jpg" alt="Logo"></a>
            <ul class="header_actions pull-left hidden-480 hidden-768">
                <li rel="tooltip" data-placement="bottom" title="Hide/Show navigation" ><a href="#" class="hide_navigation"><i class="icon-chevron-left"></i></a></li>
            </ul>
            <ul class="header_actions pull-left">
                <li>
                    <a href="<?php echo base_url() ?>" style="font-size: 12px;">
                        <b>E-ASSET</b>
                    </a>
                </li>
            </ul>
            <ul class="header_actions">
                <li class="dropdown"><a href="#"><!--img src="demo/avatar_06.png" alt="User image" class="avatar"--> <?php echo $this->session->userdata('nama_session'); ?> <i class="icon-angle-down"></i></a>
                    <ul>
                        <li><a href="<?php echo base_url() ?>dashboard/download">Bantuan</a></li>
                        <li><a href="<?php echo base_url() ?>user/change_user_login_only_user">Ganti Password</a></li>
                        <li><a href="<?php echo base_url() ?>login/logout"><i class="icon-signout"></i> <span class="hidden-768 hidden-480">Logout</span></a></li>
                    </ul>
                </li>
                </li>
                <li><a></i>
                        <span class="hidden-768 hidden-480">
                            <span id="date_time"></span>
                            <script type="text/javascript">window.onload = date_time('date_time');</script>		      
                        </span>
                    </a>
                </li>
                <li class="responsive_menu"><a class="iconic" href="#"><i class="icon-reorder"></i></a></li>
            </ul>
        </header>
