<?php

/**
 * Description of hpdf
 *
 * @author Dena Agus Suseno
 */
define('_MPDF_PROGRBAR_TITLE', 'Cetak PDF');
define('_MPDF_PROGRBAR_HEADING', 'Proses cetak PDF sedang berlangsung, silahkan tunggu...');
define('_MPDF_URI', base_url() . 'plugin/mpdf/');

require_once FCPATH . '/plugin/mpdf/mpdf.php';

class hpdf extends mPDF {

    private $judul;
    private $judul2;
    private $judul3;
    private $content;
    private $kode_laporan;
    private $status_kota = true;
    private $status_footer = true;
    private $format_header = true;
    private $format_footer = true;
    private $format_judul = true;
    private $set_variable = array();

    public function __construct($page = 'A4') {
        parent::mPDF('utf-8', $page, 0, // font size - default 0
                '', // default font family
                15, // margin_left
                15, // margin right
                5, // margin top
                16, // margin bottom
                9, // margin header
                9);
        $this->judul = '';
        $this->judul2 = '';
        $this->judul3 = '';
        $this->content = '';
    }

    public function format_header($status = true) {
        $this->format_header = $status;
    }

    public function format_footer($status = true) {
        $this->format_footer = $status;
    }

    public function format_judul($status = true) {
        $this->format_judul = $status;
    }

    public function html($html = '') {
        $this->content .= $html;
    }

    public function kode_laporan($kode = '') {
        $this->kode_laporan = $kode;
    }

    public function status_kota($kode = true) {
        $this->status_kota = $kode;
    }

    public function status_footer($kode = true) {
        $this->status_footer = $kode;
    }

    public function set_variable($list = array()) {
        $this->set_variable = $list;
    }

    public function put_variable($string) {
        extract($this->set_variable);
        eval('$new_string = "' . $string . '";');
        return $new_string;
    }

    public function judul($html = '') {
        $this->judul = $html; //'<div class="box-kop">' . $html . '</div>';
    }

    public function judul2($html = '') {
        $this->judul2 = $html; //'<div class="box-kop">' . $html . '</div>';
    }
    
    public function judul3($html = '') {
        $this->judul3 = $html; //'<div class="box-kop">' . $html . '</div>';
    }
    public function cetak($nama_file = '') {
        $this->cacheTables = true;
        $this->packTableData = true;
        // $this->progressBar = false;
        // $this->StartProgressBarOutput(1);
        // Style
        $stylesheet = file_get_contents(FCPATH . 'css/laporan.css');
        $this->WriteHTML($stylesheet, 1);

        // Content
        $CI = &get_instance();
        $CI->load->model('parameter_model');
        $CI->load->model('format_report_model');
        $CI->load->model('pejabat_ttd_model');
        $parameter = $CI->parameter_model->get();
        $format_report = $CI->format_report_model->get_by_id($this->kode_laporan)->row();
        //print_debug($format_report);
        $kd_cabang = $CI->session->userdata('kd_cabang');

        if ($this->format_judul) {
            //print_debug($this->judul);
            $judul = $this->judul;//isset($format_report->nama_penghasilan) ? strtoupper($format_report->nama_penghasilan) : $this->judul;
            $judul2 = '';//isset($format_report->nama_penghasilan) ? strtoupper($format_report->nama_penghasilan) : '';
            $judul3 = '';//isset($format_report->nama_penghasilan) ? strtoupper($format_report->nama_penghasilan) : '';
        }else {
            $judul = $this->judul;
            $judul2 = $this->judul2;
            $judul3 = $this->judul3;
            
        }
         
        $kop_laporan = '<table class="kop_laporan">';
        $kop_laporan .= '   <tr>';
        $kop_laporan .= '       <td style="width:100px;"><img style="max-width:150px;" src="' . base_url() . '/images/' . $parameter->client_logo . '" /></td>';
        $kop_laporan .= '       <td align="center">' . $judul . '<br>' . $judul2 . '<br>' . strtoupper($parameter->client_name) . '<br>'. $judul3 . '</td>';
        $kop_laporan .= '       <td style="width:100px;">&nbsp;</td>';
        $kop_laporan .= '   </tr>';
        $kop_laporan .= '</table>';

        // Select format laporan
        $header = isset($format_report->header_report) ? $this->cek_kutip($this->put_variable($format_report->header_report)) . '<br>' : '';
        $footer = isset($format_report->footer_report) ? $this->cek_kutip($this->put_variable($format_report->footer_report)) : '';

        if ($this->status_kota) {
            $ttd = '<div class="box-ttd">' . $parameter->client_address . ', ' . hgenerator::switch_tanggal(date('Y-m-d'), 1) . '<br>' . $parameter->client_name . '</div>';
        }
        $data_pejabat = $CI->pejabat_ttd_model->get_data(array('a.penghasilan_id' => $this->kode_laporan, 'a.status' => 't'));
        // $data_pejabat = $CI->pejabat_ttd_model->get_data(array('a.penghasilan_id' => $this->kode_laporan));
        if ($data_pejabat->num_rows() > 0) {

            $dp = $data_pejabat->row()->pejabat;
            //print_debug($dp);
            if (!empty($dp)) {
                // Selech pejabat yang menandatangani
                $ttd_title = '';
                $ttd_nama = '';
                $list_pejabat = $CI->pejabat_ttd_model->parsing_pejabat($dp);
                foreach ($list_pejabat as $pejabat) {
                    if ($pejabat['status']) {
                        $ttd_title .= '<td style="height:20px;width:33%;"><br><br><br><br><br><br></td>';

                        $nama = '';
                        $order = 1;
                        foreach ($pejabat['pejabat'] as $value) {
                            if ($order > 1) {
                                $nama .= '&nbsp;&nbsp;&nbsp;&nbsp;';
                            }
                            $nama .= '<u>' . $value['nama'] . '</u>';
                            $order++;
                        }

                        $ttd_nama .= '<td>' . $nama . '</td>';
                     
                    } else {
                        $ttd_title .= '<td style="height:20px;width:33%;">' . $pejabat['keterangan'] . '<br><br><br><br><br><br></td>';
                        $ttd_nama .= '<td>&nbsp;</td>';
                    }
                }

                $ttd .= '<table class="ttd">';
                $ttd .= '<tr>' . $ttd_title . '</tr>';
                $ttd .= '<tr>' . $ttd_nama . '</tr>';
                $ttd .= '</table><br><br><br>';
            }
        }


        $this->WriteHTML($kop_laporan);
        if ($this->format_header)
            $this->WriteHTML($header);
        $this->WriteHTML($this->cek_kutip($this->content));
        $this->WriteHTML($ttd);
        if ($this->format_footer)
            $this->WriteHTML($footer);

        if ($this->status_footer) {
            $this->SetHTMLFooter('
            <table width="100%" style="vertical-align: bottom; font-family: serif; font-size: 6pt; color: #000000; font-style: italic;"><tr>
            <td width="33%"><span style="font-style: italic;">' . ucwords(strtolower($parameter->app_name)) . '</span></td>
            <td width="33%" align="center" style="font-weight: bold; font-style: italic;">{PAGENO}/{nbpg}</td>
            <td width="33%" style="text-align: right; font-size: 6pt;">' . ucwords(strtolower($this->judul)) . '</td>
            </tr></table>
            ');
        }

        if (!empty($nama_file)) {
            $file_name = $nama_file;
        } else {
            // HCIS_TUNJANGAN_PENAMPILAN_{$PERIODE}_({$TANGGAL_CETAK})
            $file_name = isset($format_report->file_name_report) ? $this->put_variable($format_report->file_name_report) : '';
            if (empty($file_name)) {
                $file_name = date('YmdHis');
            }
        }

        $this->Output(strip_tags($file_name) . '.pdf', 'D');
        exit;
    }
    
    public function cetak_2($nama_file = '') {
        $this->cacheTables = true;
        $this->packTableData = true;
        $stylesheet = file_get_contents(FCPATH . 'css/laporan.css');
        $this->WriteHTML($stylesheet, 1);

        $this->WriteHTML($this->cek_kutip($this->content));
	
	
        if (!empty($nama_file)) {
            $file_name = $nama_file;
        } else {
            $file_name = isset($format_report->file_name_report) ? $this->put_variable($format_report->file_name_report) : '';
            if (empty($file_name)) {
                $file_name = date('YmdHis');
            }
        }

        $this->Output(strip_tags($file_name) . '.pdf', 'D');
        exit;
    }

    public function cek_kutip($html = '') {
        return str_replace("'", '"', $html);
    }

}

/* End of file hpdf_helper.php */
/* Location: ./application/helpers/hpdf_helper.php */
