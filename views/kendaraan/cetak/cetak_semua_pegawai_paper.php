<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
        <title>Untitled Document</title>
        <link rel="stylesheet" href="<?php  echo base_url(); ?>css/tabel_style.css">
    </head>
    <body>
        <img src="<?php  $d = base_url();
echo $d . "images/logo.png"; ?>" width="200" height="75">
    <body onload="window.print()"> 

        <div id="content_table" data-source="<?php echo $data_source; ?>"></div>
                    <div>&nbsp;</div>
    </body>
</html>

<script type="text/javascript">
    $(function() {
        load_table('#content_table', 1);

    });
</script>