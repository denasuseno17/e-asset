<?php

/**
 * Description of hexcel_helper
 *
 * @author Dena Agus Suseno
 */
require_once FCPATH . 'plugin/phpexcel/PHPExcel.php';

class hexcel extends PHPExcel {

    public function __construct() {
        parent::__construct();
    }

    private static $set_variable;

    public function kode_laporan($kode = '') {
        $this->kode_laporan = $kode;
    }

    public function set_variable($list = array()) {
        $this->set_variable = $list;
    }

    public function page_setup($sheet, $size = '', $orientation = '') {
        // $sheet->getHeaderFooter()->setOddHeader('&L&"-,Bold Italic"' . NAMA_KLIENT);
        $sheet->getHeaderFooter()->setOddFooter('&L&"-,Bold Italic"' . NAMA_APLIKASI . ' &R&I&P');
        $sheet->getHeaderFooter()->setAlignWithMargins(true);
        $sheet->getPageSetup()->setOrientation($orientation);
        $sheet->getPageSetup()->setPaperSize($size);
        $sheet->getPageSetup()->setFitToPage(true);
        $sheet->getPageSetup()->setFitToWidth(1);
        $sheet->getPageSetup()->setFitToHeight(0);
        $sheet->getDefaultRowDimension()->setRowHeight(15);
    }

    public function margin($sheet, $header = 0.3, $footer = 0.3, $top = 0.5, $right = 0.5, $left = 0.5, $bottom = 0.5) {
        $sheet->getPageMargins()->setHeader($header);
        $sheet->getPageMargins()->setFooter($footer);
        $sheet->getPageMargins()->setTop($top);
        $sheet->getPageMargins()->setRight($right);
        $sheet->getPageMargins()->setLeft($left);
        $sheet->getPageMargins()->setBottom($bottom);
    }

    public static function simpan($nama_file, $content, $type = 'Excel5') {
        if ($type == 'Excel2007') {
            $type = 'Excel2007';
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $nama_file . '.xlsx"');
            header('Cache-Control: max-age=0');
        } else {
            $type = 'Excel5';
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="' . $nama_file . '.xls"');
            header('Cache-Control: max-age=0');
        }

        $objWriter = PHPExcel_IOFactory::createWriter($content, $type);
        $objWriter->save('php://output');
        exit;
    }

    public static function getRowcount($text, $height = 10) {
        $rc = 10;
        $line = explode("\n", $text);
        foreach ($line as $source) {
            $rc += $height;
        }
        return $rc;
    }

    public static function put_variable($string) {
        extract(self::$set_variable);
        eval('$new_string = "' . $string . '";');
        return $new_string;
    }

    public static function generate_table($cell, $file_name = '', $type = 'Excel5') {
        $excel = new hexcel();

        $kode_laporan = isset($cell->kode_laporan) ? $cell->kode_laporan : '';

        $CI = &get_instance();
        $CI->load->model('parameter_model');
        $CI->load->model('format_report_model');
        $CI->load->model('pejabat_ttd_model');
        $parameter = $CI->parameter_model->get();
        $format_report = $CI->format_report_model->get_by_id($kode_laporan)->row();
        self::$set_variable = isset($cell->list_variable) ? $cell->list_variable : NULL;
        $kd_cabang = $CI->session->userdata('kd_cabang');

        $row_start = 1;

        $index_kolom = 'A';
        $first_kolom = $index_kolom;
        $last_kolom = $index_kolom;
        for ($i = 1; $i <= $cell->kolom; $i++) {
            $last_kolom = $index_kolom;
            $index_kolom++;
        }

        // Defult Border
        $defaultBorder = array(
            'style' => PHPExcel_Style_Border::BORDER_THIN,
            'color' => array('rgb' => '000000')
        );

        $excel->getDefaultStyle()->getFont()->setName('Arial');
        $excel->getDefaultStyle()->getFont()->setSize(8);
        $excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

        // Set Active Sheet 1
        $excel->setActiveSheetIndex(0);
        $sheet = $excel->getActiveSheet();

        // Insert Logo
        $objDrawing = new PHPExcel_Worksheet_Drawing();
        $objDrawing->setName('Logo');
        $objDrawing->setDescription('Logo');
        $logo = FCPATH . 'images/' . $parameter->client_logo; // Provide path to your logo file
        $objDrawing->setPath($logo);
        $objDrawing->setOffsetX(0);    // setOffsetX works properly
        $objDrawing->setOffsetY(0);  //setOffsetY has no effect
        $objDrawing->setCoordinates('A1');
        $objDrawing->setHeight(40); // logo height
        $objDrawing->setWorksheet($sheet);

        // Seting Halaman
        $excel->page_setup($sheet, PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4, PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
        $excel->margin($sheet, 0.3, 0.3, 0.5, 0.5, 0.5, 0.5);

        // Nama Perusahaan
        $sheet->setCellValue($first_kolom . $row_start, strtoupper($parameter->client_name));
        $sheet->getStyle($first_kolom . $row_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($first_kolom . $row_start)->applyFromArray(array('font' => array('bold' => true, 'size' => 11)));
        $sheet->mergeCells($first_kolom . $row_start . ':' . $last_kolom . $row_start);
        $row_start++;
        // Judul
        $judul = isset($format_report->nama_penghasilan) ? strtoupper($format_report->nama_penghasilan) : $cell->judul;
        $sheet->setCellValue($first_kolom . $row_start, $judul);
        $sheet->getStyle($first_kolom . $row_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($first_kolom . $row_start)->applyFromArray(array('font' => array('bold' => true, 'size' => 11)));
        $sheet->mergeCells($first_kolom . $row_start . ':' . $last_kolom . $row_start);
        $row_start++;
        // Header
        $this_header = isset($format_report->header_report) ? self::put_variable(strip_tags($format_report->header_report)) : '';
        $sheet->setCellValue($first_kolom . $row_start, $this_header);
        $sheet->getRowDimension($row_start)->setRowHeight(self::getRowcount($this_header));
        $sheet->getStyle($first_kolom . $row_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT)->setWrapText(true);
        $sheet->getStyle($first_kolom . $row_start)->applyFromArray(array('font' => array('bold' => false, 'size' => 9)));
        $sheet->mergeCells($first_kolom . $row_start . ':' . $last_kolom . $row_start);
        $row_start++;

        // Generate Header
        $row_start++;
        $header_start = $row_start - 1;
        foreach ($cell->header as $head) {
            $header_start++;
            $coll_head = $first_kolom;
            foreach ($head as $key => $val) {
                $sheet->setCellValue($coll_head . $header_start, $key);
                $sheet->getColumnDimension($coll_head)->setWidth($val);
                $coll_head++;
            }
        }

        $sheet->getStyle($first_kolom . $row_start . ':' . $last_kolom . $header_start)->applyFromArray(array('font' => array('bold' => true), 'borders' => array('inside' => $defaultBorder, 'outline' => $defaultBorder)));
        $sheet->getStyle($first_kolom . $row_start . ':' . $last_kolom . $header_start)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle($first_kolom . $row_start . ':' . $last_kolom . $header_start)->getFill()->getStartColor()->setARGB('0072c6');
        $sheet->getStyle($first_kolom . $row_start . ':' . $last_kolom . $header_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd($row_start, $header_start);

        // Generate Content
        $content_start = $header_start;
        $idx = $content_start;
        $idx_star = $content_start;
        if ($cell->data['total'] > 0) {
            foreach ($cell->data['rows'] as $content) {
                $idx++;
                $coll_content = $first_kolom;
                foreach ($content as $key => $val) {
                    if (isset($cell->format[$key]) && $cell->format[$key] == 'RUPIAH') {
                        $sheet->setCellValue($coll_content . $idx, $val);
                        $sheet->getStyle($coll_content . $idx)->getNumberFormat()->setFormatCode('Rp #,##0.00');
                    } else {
                        $sheet->setCellValueExplicit($coll_content . $idx, $val, PHPExcel_Cell_DataType::TYPE_STRING);
                    }
                    $align = isset($cell->align[$key]) ? self::style_aligement($cell->align[$key]) : PHPExcel_Style_Alignment::HORIZONTAL_LEFT;
                    $sheet->getStyle($coll_content . $idx)->getAlignment()->setHorizontal($align);
                    $coll_content++;
                }
            }
            $idx_end = $idx;

            # print_debug($cell->data['rows']);

            if (isset($cell->footer)) {
                $coll_content = $first_kolom;
                $idx++;
                foreach ($cell->data['rows'][0] as $key => $val) {
                    if (isset($cell->footer[$key])) {
                        switch ($cell->footer[$key]) {
                            case 'SUM':
                                $sheet->setCellValue($coll_content . $idx, '=SUM(' . $coll_content . '' . $idx_star . ':' . $coll_content . '' . $idx_end . ')');
                                $sheet->getStyle($coll_content . $idx)->getNumberFormat()->setFormatCode('Rp #,##0.00');
                                break;
                            default:
                                if (is_array($cell->footer[$key])) {
                                    $v = '';
                                    $icsp = 0;
                                    foreach ($cell->footer[$key] as $attr => $set) {
                                        if ($attr == 'colspan') {
                                            $icsp = $set - 1;
                                        }
                                        if ($attr == 'value') {
                                            $v = $set;
                                        }
                                    }
                                    $sheet->setCellValue($coll_content . $idx, $v);
                                    $sheet->mergeCells($coll_content . $idx . ':' . hgenerator::alpha_increment($coll_content,$icsp) . $idx);
                                } else {
                                    $sheet->setCellValue($coll_content . $idx, isset($cell->footer[$key]) ? $cell->footer[$key] : '');
                                }
                                break;
                        }
                    } else {
                        $sheet->setCellValue($coll_content . $idx, '');
                    }

                    $coll_content++;
                }

                $sheet->getStyle($first_kolom . $idx . ':' . $last_kolom . $idx)->applyFromArray(array('font' => array('bold' => true), 'borders' => array('inside' => $defaultBorder, 'outline' => $defaultBorder)));
                $sheet->getStyle($first_kolom . $idx . ':' . $last_kolom . $idx)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                $sheet->getStyle($first_kolom . $idx . ':' . $last_kolom . $idx)->getFill()->getStartColor()->setARGB('0072c6');
            }

            $sheet->getStyle($first_kolom . $content_start . ':' . $last_kolom . $idx)->applyFromArray(array('borders' => array('inside' => $defaultBorder, 'outline' => $defaultBorder)));
            $content_start = $idx;
        } else {
            $content_start++;
            $sheet->setCellValue($first_kolom . $content_start, 'Data tidak ditemukan');
            $sheet->mergeCells($first_kolom . $content_start . ':' . $last_kolom . $content_start);
            $sheet->getStyle($first_kolom . $content_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($first_kolom . $content_start . ':' . $last_kolom . $content_start)->applyFromArray(array('borders' => array('inside' => $defaultBorder, 'outline' => $defaultBorder)));
        }

        // Set Footer
        $row_start = $content_start + 2;
        $sheet->setCellValue($first_kolom . $row_start, $parameter->client_address . ', ' . hgenerator::switch_tanggal(date('Y-m-d'), 1));
        $sheet->getStyle($first_kolom . $row_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($first_kolom . $row_start)->applyFromArray(array('font' => array('bold' => false, 'size' => 9)));
        $sheet->mergeCells($first_kolom . $row_start . ':' . $last_kolom . $row_start);
        $row_start++;
        $sheet->setCellValue($first_kolom . $row_start, $parameter->client_name);
        $sheet->getStyle($first_kolom . $row_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($first_kolom . $row_start)->applyFromArray(array('font' => array('bold' => false, 'size' => 9)));
        $sheet->mergeCells($first_kolom . $row_start . ':' . $last_kolom . $row_start);

        // Tanda Tangan
        $row_start++;
        $ttd_first_kolom = $first_kolom;
        $kd_penghasilan = isset($cell->kode_laporan) ? $cell->kode_laporan : '';
        #$data_pejabat = $CI->pejabat_ttd_model->get_data(array('a.penghasilan_id' => $kd_penghasilan, 'a.kd_cabang' => $kd_cabang, 'a.status' => 't'));
	$data_pejabat = $CI->pejabat_ttd_model->get_data(array('a.penghasilan_id' => $kd_penghasilan));
        if ($data_pejabat->num_rows() > 0) {

            $dp = $data_pejabat->row()->pejabat;

            if (!empty($dp)) {
                // Selech pejabat yang menandatangani
                $pejabat = $CI->pejabat_ttd_model->parsing_pejabat($dp);

                // Kiri
                if ($pejabat['ttd_kiri']['status']) {
                    $ttd_first_kolom_kiri = hgenerator::alpha_increment($ttd_first_kolom, 1);
                    $ttd_title = $pejabat['ttd_kiri']['keterangan'];

                    $nama = '';
                    $order = 1;
                    if (is_array($pejabat['ttd_kiri']['pejabat'])) {
                        foreach ($pejabat['ttd_kiri']['pejabat'] as $value) {
                            if ($order > 1) {
                                $nama .= '        ';
                            }
                            $nama .= $value['nama'];
                            $order++;
                        }
                    }
                    $ttd_nama = $nama;

                    $sheet->getStyle($ttd_first_kolom_kiri . $row_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                    $sheet->setCellValue($ttd_first_kolom_kiri . ($row_start + 4), $ttd_nama);
                    $sheet->setCellValue($ttd_first_kolom_kiri . $row_start, $ttd_title);
                    $sheet->getStyle($ttd_first_kolom_kiri . ($row_start + 4))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                }


                // Kanan
                if ($pejabat['ttd_kanan']['status']) {
                    $ttd_first_kolom_kanan = hgenerator::alpha_increment($ttd_first_kolom, $cell->kolom - 2);
                    $ttd_title = $pejabat['ttd_kanan']['keterangan'];

                    $nama = '';
                    $order = 1;
                    if (is_array($pejabat['ttd_kanan']['pejabat'])) {
                        foreach ($pejabat['ttd_kanan']['pejabat'] as $value) {
                            if ($order > 1) {
                                $nama .= '        ';
                            }
                            $nama .= $value['nama'];
                            $order++;
                        }
                    }
                    $ttd_nama = $nama;

                    $sheet->getStyle($ttd_first_kolom_kanan . $row_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                    $sheet->setCellValue($ttd_first_kolom_kanan . ($row_start + 4), $ttd_nama);
                                        $sheet->setCellValue($ttd_first_kolom_kanan . $row_start, $ttd_title);
                    $sheet->getStyle($ttd_first_kolom_kanan . ($row_start + 4))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                }

                // Tengah
                if ($pejabat['ttd_tengah']['status']) {
                    $floor = 0;//floor($cell->kolom / 2) - 1;
                    $round = round($cell->kolom) - 1;

                    $ttd_first_kolom_tengah = hgenerator::alpha_increment($ttd_first_kolom, $floor);
                    
                    $ttd_last_kolom = hgenerator::alpha_increment($ttd_first_kolom, $round);
                    $ttd_title = $pejabat['ttd_tengah']['keterangan'];
//print_debug($ttd_last_kolom);
                    $nama = '';
                    $order = 1;
                    if (is_array($pejabat['ttd_tengah']['pejabat'])) {
                        foreach ($pejabat['ttd_tengah']['pejabat'] as $value) {
                            if ($order > 1) {
                                $nama .= '        ';
                            }
                            $nama .= $value['nama'];
                            $order++;
                        }
                    }
                    $ttd_nama = $nama;
                    
                    $sheet->getStyle($ttd_first_kolom_tengah . $row_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                    $sheet->setCellValue($ttd_first_kolom_tengah . ($row_start + 4), $ttd_nama);

                    $sheet->getStyle($ttd_first_kolom_tengah . ($row_start + 4))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle($ttd_first_kolom_tengah . ($row_start + 4))->applyFromArray(array('font' => array('underline' => true), 'borders' => array('inside' => $defaultBorder, 'outline' => $defaultBorder)));
                    $sheet->mergeCells($ttd_first_kolom_tengah . $row_start . ':' . $ttd_last_kolom . $row_start);
                    $sheet->mergeCells($ttd_first_kolom_tengah . ($row_start + 4) . ':' . $ttd_last_kolom . ($row_start + 4));
                    $sheet->setCellValue($ttd_first_kolom_tengah . ($row_start + 5), $ttd_title);
                    $sheet->getStyle($ttd_first_kolom_tengah . ($row_start + 5))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

                    //$sheet->mergeCells($ttd_first_kolom_tengah . $row_start . ':' . $ttd_last_kolom . $row_start);
                    $sheet->mergeCells($ttd_first_kolom_tengah . ($row_start + 5) . ':' . $ttd_last_kolom . ($row_start + 5));


                }
            }
        }

        // Proses Generate Excel
        if (!empty($file_name)) {
            $file_name = $file_name;
        } else {
            // HCIS_TUNJANGAN_PENAMPILAN_{$PERIODE}_({$TANGGAL_CETAK})
            $file_name = isset($format_report->file_name_report) ? self::put_variable($format_report->file_name_report) : '';
            if (empty($file_name)) {
                $file_name = date('YmdHis');
            }
        }
        self::simpan($file_name, $excel, $type);
    }

    public static function generate_jurnal($cell, $file_name = '', $type = 'Excel5') {
        $excel = new hexcel();

        $kode_laporan = isset($cell->kode_laporan) ? $cell->kode_laporan : '';

        $CI = &get_instance();
        $CI->load->model('parameter_model');
        $CI->load->model('format_report_model');
        $CI->load->model('pejabat_ttd_model');
        $parameter = $CI->parameter_model->get();
        $format_report = $CI->format_report_model->get_by_id($kode_laporan)->row();
        self::$set_variable = $cell->list_variable;
        $kd_cabang = $CI->session->userdata('kd_cabang');

        // Parameter
        $judul = isset($format_report->nama_penghasilan) ? strtoupper($format_report->nama_penghasilan) : '';

        $row_start = 1;
        $kolom = 5;
        $index_kolom = 'A';
        $first_kolom = $index_kolom;
        $last_kolom = $index_kolom;
        for ($i = 1; $i <= $kolom; $i++) {
            $last_kolom = $index_kolom;
            $index_kolom++;
        }

        // Defult Border
        $defaultBorder = array(
            'style' => PHPExcel_Style_Border::BORDER_THIN,
            'color' => array('rgb' => '000000')
        );

        $excel->getDefaultStyle()->getFont()->setName('Arial');
        $excel->getDefaultStyle()->getFont()->setSize(8);
        $excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

        // Set Active Sheet 1
        $excel->setActiveSheetIndex(0);
        $sheet = $excel->getActiveSheet();

        // Insert Logo
        $objDrawing = new PHPExcel_Worksheet_Drawing();
        $objDrawing->setName('Logo');
        $objDrawing->setDescription('Logo');
        $logo = FCPATH . 'images/' . $parameter->client_logo; // Provide path to your logo file
        $objDrawing->setPath($logo);
        $objDrawing->setOffsetX(0);    // setOffsetX works properly
        $objDrawing->setOffsetY(0);  //setOffsetY has no effect
        $objDrawing->setCoordinates('A4');
        $objDrawing->setHeight(40); // logo height
        $objDrawing->setWorksheet($sheet);

        // Seting Halaman
        $excel->page_setup($sheet, PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4, PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
        $excel->margin($sheet, 0.3, 0.3, 0.5, 0.5, 0.5, 0.5);

        // Nama Perusahaan
        $sheet->setCellValue($first_kolom . $row_start, $parameter->client_name);
        $sheet->getStyle($first_kolom . $row_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($first_kolom . $row_start)->applyFromArray(array('font' => array('bold' => true, 'size' => 11)));
        $sheet->mergeCells($first_kolom . $row_start . ':' . $last_kolom . $row_start);
        $row_start++;
        // Judul
        $sheet->setCellValue($first_kolom . $row_start, 'JURNAL PEMBAYARAN ' . $judul);
        $sheet->getStyle($first_kolom . $row_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($first_kolom . $row_start)->applyFromArray(array('font' => array('bold' => true, 'size' => 11)));
        $sheet->mergeCells($first_kolom . $row_start . ':' . $last_kolom . $row_start);
        $row_start++;
        // Periode
        $sheet->setCellValue($first_kolom . $row_start, 'BULAN JANUARI 2014');
        $sheet->getStyle($first_kolom . $row_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($first_kolom . $row_start)->applyFromArray(array('font' => array('bold' => true, 'size' => 11)));
        $sheet->mergeCells($first_kolom . $row_start . ':' . $last_kolom . $row_start);
        $row_start++;

        // Generate Header
        $cell_header = array();
        $cell_header[0] = array(
            "NO" => 6,
            "KETERANGAN" => 35,
            "NO. REK / G/L" => 22,
            "DEBET" => 22,
            "KREDIT" => 22
        );
        $row_start += 3;
        $header_start = $row_start - 1;
        foreach ($cell_header as $head) {
            $header_start++;
            $coll_head = $first_kolom;
            foreach ($head as $key => $val) {
                $sheet->setCellValue($coll_head . $header_start, $key);
                $sheet->getColumnDimension($coll_head)->setWidth($val);
                $coll_head++;
            }
        }

        $sheet->getStyle($first_kolom . $row_start . ':' . $last_kolom . $header_start)->applyFromArray(array('font' => array('bold' => true), 'borders' => array('inside' => $defaultBorder, 'outline' => $defaultBorder)));
        $sheet->getStyle($first_kolom . $row_start . ':' . $last_kolom . $header_start)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle($first_kolom . $row_start . ':' . $last_kolom . $header_start)->getFill()->getStartColor()->setARGB('0072c6');
        $sheet->getStyle($first_kolom . $row_start . ':' . $last_kolom . $header_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd($row_start, $header_start);

        $content_start = $header_start + 1;

        // Content
        $star_row_content = $content_start;
        $sheet->setCellValue($first_kolom . $content_start, '1');
        $sheet->setCellValue(hgenerator::alpha_increment($first_kolom, 1) . $content_start, $judul);
        $sheet->setCellValue(hgenerator::alpha_increment($first_kolom, 2) . $content_start, isset($format_report->no_rek_gl) ? strtoupper($format_report->no_rek_gl) : '');
        $sheet->setCellValue(hgenerator::alpha_increment($first_kolom, 3) . $content_start, isset($cell->total_debet) ? $cell->total_debet : 0);
        $content_start++;
        $sheet->setCellValue($first_kolom . $content_start, '2');
        $sheet->setCellValue(hgenerator::alpha_increment($first_kolom, 1) . $content_start, 'TITIPAN PPH PASAL 21');
        $content_start++;

        // Parsing pph21 
        $total_pph21 = 0;
        if (isset($cell->pph_21)) {
            $idx_pph21 = $content_start;
            foreach ($cell->pph_21 as $value) {
                $sheet->setCellValue(hgenerator::alpha_increment($first_kolom, 1) . $content_start, isset($value[0]) ? $value[0] : '');
                $sheet->setCellValueExplicit(hgenerator::alpha_increment($first_kolom, 2) . $content_start, isset($value[1]) ? $value[1] : '', PHPExcel_Cell_DataType::TYPE_STRING);
                $sheet->setCellValue(hgenerator::alpha_increment($first_kolom, 4) . $content_start, isset($value[2]) ? $value[2] : '');
                $total_pph21 += isset($value[2]) ? $value[2] : 0;

                $content_start++;
            }
            $sheet->getStyle('B' . $idx_pph21 . ':' . 'B' . ($content_start - 1))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle('B' . $idx_pph21 . ':' . 'B' . ($content_start - 1))->applyFromArray(array('font' => array('bold' => true)));
        }

        $sheet->setCellValue($first_kolom . $content_start, '3');
        $sheet->setCellValue(hgenerator::alpha_increment($first_kolom, 1) . $content_start, 'PEGAWAI ' . $parameter->client_short_name);
        $sheet->setCellValue(hgenerator::alpha_increment($first_kolom, 2) . $content_start, 'NO REK TERLAMPIR');
        $sheet->setCellValue(hgenerator::alpha_increment($first_kolom, 4) . $content_start, isset($cell->total_debet) ? $cell->total_debet - $total_pph21 : 0);

        $sheet->getStyle('C' . $star_row_content . ':' . 'C' . $content_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A' . $star_row_content . ':' . 'A' . $content_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);


        // Jumlah
        $sheet->setCellValue(hgenerator::alpha_increment($first_kolom, 1) . ($content_start + 1), 'JUMLAH');
        $sheet->setCellValue(hgenerator::alpha_increment($first_kolom, 3) . ($content_start + 1), '=SUM(D' . $star_row_content . ':D' . $content_start . ')');
        $sheet->setCellValue(hgenerator::alpha_increment($first_kolom, 4) . ($content_start + 1), '=SUM(E' . $star_row_content . ':E' . $content_start . ')');
        $sheet->getStyle('A' . ($content_start + 1) . ':' . 'E' . ($content_start + 1))->applyFromArray(array('font' => array('bold' => true), 'borders' => array('inside' => $defaultBorder, 'outline' => $defaultBorder)));
        $sheet->getStyle('A' . ($content_start + 1) . ':' . 'E' . ($content_start + 1))->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('A' . ($content_start + 1) . ':' . 'E' . ($content_start + 1))->getFill()->getStartColor()->setARGB('0072c6');

        $content_start++;
        $sheet->getStyle('D' . $star_row_content . ':' . 'E' . $content_start)->getNumberFormat()->setFormatCode('Rp #,##0.00');
        $sheet->getStyle('D' . $star_row_content . ':' . 'E' . $content_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle($first_kolom . $star_row_content . ':' . $last_kolom . $content_start)->applyFromArray(array('borders' => array('inside' => $defaultBorder, 'outline' => $defaultBorder)));


        // Set Footer
        $row_start = $content_start + 2;
        $sheet->setCellValue($first_kolom . $row_start, $parameter->client_address . ', ' . hgenerator::switch_tanggal(date('Y-m-d'), 1));
        $sheet->getStyle($first_kolom . $row_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($first_kolom . $row_start)->applyFromArray(array('font' => array('bold' => false, 'size' => 9)));
        $sheet->mergeCells($first_kolom . $row_start . ':' . $last_kolom . $row_start);
        $row_start++;
        $sheet->setCellValue($first_kolom . $row_start, $parameter->client_name);
        $sheet->getStyle($first_kolom . $row_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($first_kolom . $row_start)->applyFromArray(array('font' => array('bold' => false, 'size' => 9)));
        $sheet->mergeCells($first_kolom . $row_start . ':' . $last_kolom . $row_start);

        // Tanda Tangan
        $row_start++;
        $ttd_first_kolom = $first_kolom;
        $kd_penghasilan = isset($cell->kode_laporan) ? $cell->kode_laporan : '';
        $data_pejabat = $CI->pejabat_ttd_model->get_data(array('a.penghasilan_id' => $kd_penghasilan, 'a.kd_cabang' => $kd_cabang, 'a.status' => 't'));
        if ($data_pejabat->num_rows() > 0) {

            $dp = $data_pejabat->row()->pejabat;

            if (!empty($dp)) {
                // Selech pejabat yang menandatangani
                $pejabat = $CI->pejabat_ttd_model->parsing_pejabat($dp);

                // Kiri
                if ($pejabat['ttd_kiri']['status']) {
                    $ttd_first_kolom_kiri = hgenerator::alpha_increment($ttd_first_kolom, 1);
                    $ttd_title = $pejabat['ttd_kiri']['keterangan'];

                    $nama = '';
                    $order = 1;
                    if (is_array($pejabat['ttd_kiri']['pejabat'])) {
                        foreach ($pejabat['ttd_kiri']['pejabat'] as $value) {
                            if ($order > 1) {
                                $nama .= '        ';
                            }
                            $nama .= $value['nama'];
                            $order++;
                        }
                    }
                    $ttd_nama = $nama;
                    $sheet->setCellValue($ttd_first_kolom_kiri . $row_start, $ttd_title);
                    $sheet->getStyle($ttd_first_kolom_kiri . $row_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                    $sheet->setCellValue($ttd_first_kolom_kiri . ($row_start + 4), $ttd_nama);
                    $sheet->getStyle($ttd_first_kolom_kiri . ($row_start + 4))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                }


                // Kanan
                if ($pejabat['ttd_kanan']['status']) {
                    $ttd_first_kolom_kanan = hgenerator::alpha_increment($ttd_first_kolom, $kolom - 2);
                    $ttd_title = $pejabat['ttd_kanan']['keterangan'];

                    $nama = '';
                    $order = 1;
                    if (is_array($pejabat['ttd_kanan']['pejabat'])) {
                        foreach ($pejabat['ttd_kanan']['pejabat'] as $value) {
                            if ($order > 1) {
                                $nama .= '        ';
                            }
                            $nama .= $value['nama'];
                            $order++;
                        }
                    }
                    $ttd_nama = $nama;
                    $sheet->setCellValue($ttd_first_kolom_kanan . $row_start, $ttd_title);
                    $sheet->getStyle($ttd_first_kolom_kanan . $row_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                    $sheet->setCellValue($ttd_first_kolom_kanan . ($row_start + 4), $ttd_nama);
                    $sheet->getStyle($ttd_first_kolom_kanan . ($row_start + 4))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                }

                // Tengah
                if ($pejabat['ttd_tengah']['status']) {
                    $floor = 2;
                    $round = 2;

                    $ttd_first_kolom_tengah = hgenerator::alpha_increment($ttd_first_kolom, $floor);
                    $ttd_last_kolom = hgenerator::alpha_increment($ttd_first_kolom, $round);
                    $ttd_title = $pejabat['ttd_tengah']['keterangan'];

                    $nama = '';
                    $order = 1;
                    if (is_array($pejabat['ttd_tengah']['pejabat'])) {
                        foreach ($pejabat['ttd_tengah']['pejabat'] as $value) {
                            if ($order > 1) {
                                $nama .= '        ';
                            }
                            $nama .= $value['nama'];
                            $order++;
                        }
                    }
                    
                    $ttd_nama = $nama;
                    $sheet->setCellValue($ttd_first_kolom_tengah . $row_start, $ttd_title);
                    $sheet->getStyle($ttd_first_kolom_tengah . $row_start)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                    $sheet->setCellValue($ttd_first_kolom_tengah . ($row_start + 4), $ttd_nama);
                    $sheet->getStyle($ttd_first_kolom_tengah . ($row_start + 4))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                    
                    
                    $sheet->mergeCells($ttd_first_kolom_tengah . $row_start . ':' . $ttd_last_kolom . $row_start);
                    $sheet->mergeCells($ttd_first_kolom_tengah . ($row_start + 4) . ':' . $ttd_last_kolom . ($row_start + 4));
                }
            }
        }

        // Proses Generate Excel
        if (!empty($file_name)) {
            $file_name = $file_name;
        } else {
            // HCIS_TUNJANGAN_PENAMPILAN_{$PERIODE}_({$TANGGAL_CETAK})
            $file_name = isset($format_report->file_name_report) ? self::put_variable($format_report->file_name_report) : '';
            if (empty($file_name)) {
                $file_name = date('YmdHis');
            }
        }
        self::simpan('JURNAL_' . $file_name, $excel, $type);
    }

    public static function style_aligement($align) {
        switch ($align) {
            case 'center':
                return PHPExcel_Style_Alignment::HORIZONTAL_CENTER;
                break;
            case 'right':
                return PHPExcel_Style_Alignment::HORIZONTAL_RIGHT;
                break;
            default:
                return PHPExcel_Style_Alignment::HORIZONTAL_LEFT;
                break;
        }
    }

}

/* End of file hexcel_helper.php */
/* Location: ./application/helpers/hexcel_helper.php */