<?php 

$this->load->library('mpdf/mpdf.php');
$mpdf = new mPDF('', // mode - default ''

                array(190, 236), // format - A4, for example, default ''

                10, // font size - default 0

                'Tahoma', // default font family

                15, // margin_left

                15, // margin right

                16, // margin top

                16, // margin bottom

                9, // margin header

                9, // margin footer

                'L');
$stylesheet = file_get_contents(base_url() . 'css/tabel_style.css');
$mpdf->WriteHTML($stylesheet, 1);
$imglocation = base_url() . 'images/logobank.jpg';
$mpdf->WriteHTML("<img src='$imglocation' width='200' height='75'>");
$mpdf->WriteHTML("<br>");
$mpdf->WriteHTML("<table   id='table_grid'>");
$mpdf->WriteHTML("<tr>");
$mpdf->WriteHTML("<th bgcolor='#0272a7' ><span class='style1'> Nik </span></th>");
$mpdf->WriteHTML("<th bgcolor='#0272a7'><span class='style1'> Nama </span></th>");
$mpdf->WriteHTML("<th bgcolor='#0272a7'><span class='style1'> Level </span></th>");
$mpdf->WriteHTML("<th bgcolor='#0272a7'><span class='style1'> Area </span> </th>");
$mpdf->WriteHTML("<th bgcolor='#0272a7'><span class='style1'> Unit Kerja </span></th>");
$mpdf->WriteHTML("<th bgcolor='#0272a7'><span class='style1'> Jabatan </span></th>");
$mpdf->WriteHTML("<th bgcolor='#0272a7'><span class='style1'> Status Pegawai </span></th>");
$mpdf->WriteHTML("</tr>");
$q = $this->db->query($query);
foreach ($q->result_array() as $row) {
    $mpdf->WriteHTML("<tr style='border-bottom: 1px solid #BEBEBE;'>");
    $mpdf->WriteHTML("<td>  $row[nik] </td>");
    $mpdf->WriteHTML("<td>  $row[nama] </td>");
    $mpdf->WriteHTML("<td>  $row[kd_level] </td>");
    $mpdf->WriteHTML("<td>  $row[nama_cabang] </td>");
    $mpdf->WriteHTML("<td>  $row[nama_unit_kerja] </td>");
    $mpdf->WriteHTML("<td>  $row[nama_jabatan] </td>");
    $mpdf->WriteHTML("<td>  $row[nama_jabatan] </td>");
    $mpdf->WriteHTML("</tr>");
}
$mpdf->WriteHTML("</table>");
$mpdf->Output();
exit;
?>