
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>E-ASSET - PT. Artdeco Sejahtera Abadi</title>

        <link href="<?php echo base_url(); ?>css/bootstrap.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>css/bootstrap-responsive.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>css/stylesheet.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>icon/font-awesome.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>css/easyui/themes/default/pagination.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>css/library/orgdiagram/primitives.latest.css" media="screen" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url(); ?>css/library/select2/select2.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url(); ?>js/ui/themes/base/jquery.ui.all.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>css/bootstrap-multiselect.css" rel="stylesheet">
        <link href="<?php echo base_url(); ?>css/multiple-select.css" rel="stylesheet">

        <link href="<?php echo base_url(); ?>css/custom.css" rel="stylesheet">

        <link rel="shortcut icon" href="<?php echo base_url(); ?>images/favicon.ico">

        <script src="<?php echo base_url(); ?>js/jquery-1.10.2.js"></script>
        <script src="<?php echo base_url(); ?>js/jquery-ui-1.10.3.js"></script>
        <script src="<?php echo base_url(); ?>js/jquery.form.js"></script>
        <script src="<?php echo base_url(); ?>js/jquery.easyui.pagination.js"></script>
        <script src="<?php echo base_url(); ?>js/bootstrap.js"></script>

        <script src="<?php echo base_url(); ?>js/library/jquery.collapsible.min.js"></script>
        <script src="<?php echo base_url(); ?>js/library/jquery.mCustomScrollbar.min.js"></script>
        <script src="<?php echo base_url(); ?>js/library/jquery.mousewheel.min.js"></script>
        <script src="<?php echo base_url(); ?>js/library/jquery.uniform.min.js"></script>

        <script src="<?php echo base_url(); ?>js/library/jquery.sparkline.min.js"></script>
        <script src="<?php echo base_url(); ?>js/library/chosen.jquery.min.js"></script>
        <script src="<?php echo base_url(); ?>js/library/jquery.easytabs.js"></script>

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
        <script src="<?php echo base_url(); ?>js/library/bootstrapSwitch.js"></script>
        <script src="<?php echo base_url(); ?>js/library/bootstrap-modal.js"></script>
        <script src="<?php echo base_url(); ?>js/library/bootstrap-modalmanager.js"></script>

        <script src="<?php echo base_url(); ?>js/library/bootbox/jquery.bootbox.js"></script>
        <script src="<?php echo base_url(); ?>js/library/autoNumeric.js"></script>
        <script src="<?php echo base_url(); ?>js/library/jquery.numeric.js"></script>

        <script src="<?php echo base_url(); ?>js/library/chosen.jquery.min.js"></script>
        <script src="<?php echo base_url(); ?>js/library/bootstrap-select.js"></script>
        <script src="<?php echo base_url(); ?>js/library/jquery.bootstrap.wizard.js"></script>
        <script src="<?php echo base_url(); ?>js/library/jquery.validate.js"></script>
        <script src="<?php echo base_url(); ?>js/library/select2/select2.min.js"></script>
        <script src="<?php echo base_url(); ?>js/library/editor/wysihtml5-0.3.0.js"></script>
        <script src="<?php echo base_url(); ?>js/library/editor/bootstrap-wysihtml5.js"></script>

        <script type="text/javascript" src="<?php echo base_url(); ?>js/library/orgdiagram/primitives.min.js"></script>
        <script type="text/javascript" src="<?php echo base_url() ?>js/tinymce/tinymce.min.js"></script>
        <script type="text/javascript" src="<?php echo base_url() ?>js/bootstrap-multiselect.js"></script>

        <!-- HIGHCHART -->
        <script src="<?php echo base_url() ?>js/highchart/js/highcharts.js"></script>
        <script src="<?php echo base_url() ?>js/highchart/js/modules/exporting.js"></script>
        <script src="<?php echo base_url() ?>js/highchart/js/modules/drilldown.js"></script>
        <script src="<?php echo base_url(); ?>js/highchart/js/graph.js"></script>

        <script src="<?php echo base_url(); ?>js/flatpoint_core.js"></script>
        <script src="<?php echo base_url(); ?>js/forms_advanced.js"></script>
        <script src="<?php echo base_url(); ?>js/forms.js"></script>
        <script src="<?php echo base_url(); ?>js/forms_layout.js"></script>
        <script src="<?php echo base_url(); ?>js/forms_wizard.js"></script>

        <script src="<?php echo base_url(); ?>js/common.js"></script>
        <script type="text/javascript" src="<?php echo base_url() ?>js/clock.js"></script>
        <script type="text/javascript" src="<?php echo base_url() ?>js/jquery.multiple.select.js"></script>
        
        <script type="text/javascript">
            var $ = jQuery;
        </script>
        <script type="text/javascript">
            $(function() {
                var url = window.location.pathname;
                var lastSegment = url.split('/').pop();
                if ((lastSegment != 'update_user')) {
                    if ((lastSegment != 'change_password')) {
                        //show_modal('<?php echo base_url() . 'dashboard/cek_expired_pass' ?>');
                    }
                }

                /* menu */
                $('.menu-toogle').click(function() {
                    var dt = $(this).attr('data-toogle');
                    $('.' + dt).slideToggle();
                });

            });
        </script>
        <!-- SESSION SCRIPT-->
        <script type="text/javascript" language="javascript">
            var checkSessionTimeEvent;
            $(document).ready(function() {
                //event to check session time left (times 1000 to convert seconds to milliseconds)
                checkSessionTimeEvent = setInterval("checkSessionTime()", 10 * 1000);
            });
            var sessionLength = <?php echo $this->config->item('sess_expiration'); ?>;

            var warning = 60;
            var forceRedirect = 300;
            var pageRequestTime = new Date();
            var timeoutLength = sessionLength * 1000;
            var warningTime = timeoutLength - (warning * 1000);
            var forceRedirectLength = timeoutLength + (forceRedirect * 1000);
            var countdownTime = warning;
            var warningStarted = false;

            function checkSessionTime()
            {
                var timeNow = new Date();
                var countdownTickerEvent;
                var timeDifference = 0;

                timeDifference = timeNow - pageRequestTime;

                if (timeDifference > warningTime && warningStarted === false)
                {
                    countdownTicker();
                    countdownTickerEvent = setInterval("countdownTicker()", 1000);
                    bootbox.dialog('Session anda akan berakhir dalam <span id="dialogText-warning"></span> detik! Klik button Relogin untuk meperbaharui session.',
                            {
                                "Relogin": function() {
                                    window.location = "<?php echo base_url(); ?>dashboard";
                                }
                            }, {}, {
                        "backdrop": "static",
                        "keyboard": false,
                        "show": true
                    });
                    warningStarted = true;
                }
                else if (timeDifference > timeoutLength) {
                    $("p#dialogText-expired").html(timeDifference);
                    window.location = "<?php echo base_url(); ?>login/logout";
                    clearInterval(countdownTickerEvent);
                }

                if (timeDifference > forceRedirectLength)
                {
                    clearInterval(checkSessionTimeEvent);
                    window.location = "<?php echo base_url(); ?>login/logout";
                }

            }

            function countdownTicker()
            {
                $("span#dialogText-warning").html(countdownTime);
                countdownTime--;
            }
        </script>
        <!--EOF SESSION SCRIPT-->
        <style>
            #content.sidebar {
                margin-right: 316px;
            }
        </style>
    </head>
    <body>
        <header class="blue"> <!-- Header start -->
            <a href="<?php echo base_url() ?>" class="logo_image"> &nbsp; </a>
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

                <li rel="tooltip" id="main-pemberitahuan" data-placement="bottom" title="" class="hidden-480 messages" data-original-title="...">
                    <a id="icon-pemberitahuan" class="iconic" href="#">...</a>
                    <ul id="list-pemberitahuan" class="dropdown-menu pull-right messages_dropdown " style="display: none;max-height: 250px;overflow-x: auto;">
                    </ul>
                    <script type="text/javascript">
                        $(function() {
                            $.post('<?php echo base_url() . 'dashboard/pemberitahuan' ?>', function(out) {
                                $('#icon-pemberitahuan').html('<i class="icon-globe"></i> ' + out.total);
                                $('#main-pemberitahuan').attr('data-original-title', out.total + ' Pemberitahuan.');
                                $('#list-pemberitahuan').html(out.list);
                                $("#list-pemberitahuan").mCustomScrollbar({
                                    advanced: {
                                        updateOnContentResize: true,
                                        updateOnBrowserResize: true
                                    }
                                });
                            }, 'json');
                        });
                    </script>
                </li>

                <?php
                $waktu_update = $this->session->userdata('last_update');
                $rentang = hgenerator::datetime_diff('y', date('Y-m-d'), $waktu_update);
                if ($rentang >= 1) {
                    ?>
                    <li rel="tooltip" data-placement="bottom" title="Penting!" class="hidden-480 messages"><a class="iconic" href="#"><i class="icon-warning-sign"></i></a>
                        <ul class="dropdown-menu pull-right messages_dropdown">
                            <li>
                                <a href="#">
                                    <div class="details">
                                        <div class="name"><b><?php echo $this->session->userdata('nama_session'); ?></b></div>
                                        <div class="message">
                                            Anda belum melakukan Update Profil <br> dalam kurun waktu 1 tahun terakhir
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <a href="#" class="btn btn-block orange align_left"><span>Pusat Informasi</span></a>
                        </ul>
                    </li>
                <?php } ?>

                <li class="dropdown" style="margin-left: 0px !important;">
                    <a href="#" style="min-width: 110px;display: block;"><span style="float: left;"><?php echo $this->session->userdata('nama_session'); ?></span> <span style="float: right"><i style="padding-left: 20px;"></i> <i class="icon-angle-down"></i></span></a>
                    <?php
                    $nik_ses = $this->session->userdata('nik_session');
                    $kode = str_replace(' ', '-', $nik_ses);
                   // print_Debug($kode);
                    ?>
                    <ul>
                        <li><a href="<?php echo base_url() ?>user/change_password"><i class="icon-key"></i> Ganti Password</a></li>
                        <li><a href="<?php echo base_url() ?>dashboard/download" target="_blank"><i class="icon-info-sign"></i> Download SOP</a></li>
                        <li><a href="<?php echo base_url() ?>pegawai/edit/<?php echo $kode; ?>"><i class="icon-user-md"></i> Ganti Profil</a></li>
                        <li><a href="<?php echo base_url() ?>login/logout"><i class="icon-signout"></i> <span class="hidden-768 hidden-480">Logout</span></a></li>
                    </ul>
                </li>
                <li>
                    <a>
                        <span class="hidden-768 hidden-480">
                            <span id="date_time"></span>
                            <script type="text/javascript">window.onload = date_time('date_time');</script>		      
                        </span>
                    </a>
                </li>
                <li class="responsive_menu"><a class="iconic" href="#"><i class="icon-reorder"></i></a></li>
            </ul>
        </header>

        <!-- Main navigation start -->
        <div id="main_navigation" class="blue"> 
            <div class="inner_navigation">
                <div>
                    <div id="show-modal-tea" class="modal fade modal-xlarge">
                        Password anda sudah kadaluarsa, silahkan ganti password password anda!
                    </div>
                </div>
                <?php echo $this->access_right->menu(); ?>
            </div>
        </div>  
        <!-- Main navigation end -->

        <!-- Content start -->
        <?php if ($page != 'dashboard'): ?>
            <div id="content">
                <?php echo $this->load->view($page); ?>
            </div>
        <?php else : ?>
            <?php echo $this->load->view($page); ?>
        <?php endif; ?>
        <!-- Content end -->

        <div id='must_change_pass' name='must_change_pass' style="display: none;">Password Anda Sudah Expire , Harap Diganti ....</div>
        <div id="static" class="modal hide fade" tabindex="-1" data-backdrop="static" data-keyboard="false">
            <div class="modal-body">
                <p>Would you like to continue with some arbitrary task?</p>
            </div>
            <div class="modal-footer">
                <a href="#" data-dismiss="modal" aria-hidden="true" class="btn grey">Close</a>
                <a href="#" class="btn red">Save changes</a>
            </div>
        </div>
    </body>
</html>
