<?php

/**
 * Description of htxt_helper
 *
 * @author Dena Agus Suseno
 */
class htxt {

    private static $set_variable;

    public static function generate($txt, $filename) {
        header('Content-Type: text/plain');
        header('Content-Disposition: attachment;filename="' . $filename . '.txt"');
        header('Cache-Control: max-age=0');
        print_r($txt);
        exit;
    }

    public static function cetak($cell) {
        $CI = &get_instance();
        $CI->load->model('parameter_model');
        $CI->load->model('format_report_model');
        $parameter = $CI->parameter_model->get();
        $format_report = $CI->format_report_model->get_by_id(isset($cell->kode_laporan) ? $cell->kode_laporan : '')->row();
        self::$set_variable = $cell->list_variable;

        $txt = '';

        if (isset($cell->data)) {
            $last_sequence = $parameter->sequence_for_core;
            foreach ($cell->data as $row) {
                $last_sequence = self::sequence($last_sequence);
                $sequence = !empty($row['sequence']) ? substr($row['sequence'], 0, 6) : $last_sequence; // 6 Digit
                $currency = !empty($row['currency']) ? substr($row['currency'], 0, 3) : str_repeat('_', 3); // 3 Digit
                $accountDebet = !empty($row['accountDebet']) ? substr($row['accountDebet'], 0, 10) : str_repeat('_', 10); // 10 Digit
                $accountCredit = !empty($row['accountCredit']) ? substr($row['accountCredit'], 0, 10) : str_repeat('_', 10); // 10 Digit
                $value = !empty($row['value']) ? substr(str_pad($row['value'], 15, "0", STR_PAD_LEFT), 0, 15) : str_repeat('0', 15); // 15 Digit
                $desc = !empty($row['desc']) ? substr(str_pad($row['desc'], 30, " ", STR_PAD_RIGHT), 0, 30) : str_repeat(' ', 30); // 30 Digit
                $type = !empty($row['type']) ? substr($row['type'], 0, 2) : str_repeat('_', 2); // 2 Digit
                $date = !empty($row['date']) ? substr($row['date'], 0, 8) : str_repeat('_', 8); // 8 Digit
                $dateStart = !empty($row['dateStart']) ? substr($row['dateStart'], 0, 8) : str_repeat('_', 8); // 8 Digit
                $dateEnd = !empty($row['dateEnd']) ? substr($row['dateEnd'], 0, 8) : str_repeat('_', 8); // 8 Digit
                $code = !empty($row['code']) ? substr($row['code'], 0, 2) : str_repeat('_', 2); // 2 Digit

                $join = "{$sequence}{$currency}{$accountDebet}{$accountCredit}{$value}{$desc}{$type}{$date}{$dateStart}{$dateEnd}{$code}" . PHP_EOL;

                $txt .= $join;
            }

            $CI->parameter_model->update(array('param_value' => $last_sequence), 'sequence_for_core');
        }

        // HCIS_TUNJANGAN_PENAMPILAN_{$PERIODE}_({$TANGGAL_CETAK})
        $file_name = isset($format_report->file_name_report) ? self::put_variable($format_report->file_name_report) : '';
        if (empty($file_name)) {
            $file_name = date('YmdHis');
        }

        self::generate($txt, $file_name);
    }

    public static function put_variable($string) {
        extract(self::$set_variable);
        eval('$new_string = "' . $string . '";');
        return $new_string;
    }

    /* Squence */

    private static $length;
    private static $new_sequence;
    private static $split;

    public static function sequence($last_sequence) {
        self::$length = strlen($last_sequence);
        self::$new_sequence = array();
        self::$split = array();
        for ($i = 1; $i <= self::$length; $i++) {
            $str = $last_sequence[$i - 1];
            self::$split[$i] = $str;
        }

        self::render_sequence();
        ksort(self::$new_sequence);
        return implode('', self::$new_sequence);
    }

    public static function render_sequence() {
        if (self::$length > 0) {
            $next_str_last = self::next_string(self::$split[self::$length]);
            if ($next_str_last == 'A') {
                self::$new_sequence[self::$length] = $next_str_last;
                self::$length = self::$length - 1;
                self::render_sequence();
            } else {
                for ($i = 1; $i <= (self::$length - 1); $i++) {
                    self::$new_sequence[$i] = self::$split[$i];
                }
                self::$new_sequence[self::$length] = $next_str_last;
            }
        }
    }

    public static function next_string($char) {
        $num = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
        if ($char == 'Z') {
            return '0';
        } else if ($char == '9') {
            return 'A';
        } else {
            if (in_array($char, $num)) {
                $char = (int) $char + 1;
                return $char;
            } else {
                $char++;
                return $char;
            }
        }
    }

}

/* End of file htxt_helper.php */
/* Location: ./application/helpers/htxt_helper.php */
