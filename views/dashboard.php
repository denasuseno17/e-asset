
<div id="content" class="sidebar"> 
    <div class="inner_content">
        <div class="statistic clearfix">
            <div class="current_page pull-left">
                <span>
                    <i class="icon-laptop"></i>
                    Hi <b><?php echo ucwords(strtolower($this->session->userdata('nama_session'))); ?></b>, 
                    Selamat datang di Aplikasi E-ASSET.
                </span>
            </div>
        </div>

        <div class="widgets_area">
            <div class="alert">
                <div class="pull-left" style="margin-right: 10px;"><h1><i class="icon-book"></i></h1></div>
                <div class="pull-left">
                    <strong>Buku Panduan</strong><br> Untuk mendownload buku panduan [<?php echo anchor('dashboard/buku_panduan', 'Klik Disini', array('target' => '_blank')); ?>]
                </div>
                <div class="clearfix"></div>
            </div>
            <!-- Notifikasi -->
            <div class="row-fluid">
                <div class="span12 pull-left">
                    <div class="well light_blue">
                        <div class="well-header">
                            <h5>Informasi Tindakan</h5>
                            <ul>
                                <li class="collapse_well"><a href="#"><i class="icon-minus"></i></a></li>
                            </ul>
                        </div>
                        <!--div class="well-content no_padding">
                            <div id="informasi_persetujuan"><div class="loading-progress"></div></div>
                            <script type="text/javascript">
                                $(function () {
                                    $('#informasi_persetujuan').load('<?php echo base_url() . 'dashboard/informasi_persetujuan'; ?>');
                                });
                            </script>
                        </div-->
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<div id="sidebar"> <!-- Sidebar start -->
    <div class="inner_sidebar">
        <div class="tabs_container">
            <div class="tabs-content no_padding">
                <div class="tab-box no_padding" id="first">

                    <!--div class="widget_content">
                        <h5><i class="icon-gift"></i> Info Ulang Tahun</h5>
                        <div class="sidebar_widget">
                            <div id="ulang_tahun"></div>
                            <script type="text/javascript">
                                $(function () {
                                    $('#ulang_tahun').load('<?php echo base_url() . 'dashboard/ulang_tahun'; ?>');
                                });
                            </script>
                        </div>
                    </div-->

  
                </div>
            </div>
        </div> 
    </div> 
</div> 


<?php
$this->session->unset_userdata('pass_session');
?>
<script>
    jQuery(document).ready(function ($) {
        $('.footable').footable();
    });
</script>