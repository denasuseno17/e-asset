<?php

/**
 * Description of protection_helper
 *
 * @author Dena Agus Suseno
 */
class hprotection {

    public static function login($status = true) {
        if ($status) {
            if (!self::status_login()) {
                redirect('login');
                exit;
            }
        } else {
            if (self::status_login()) {
                redirect('dashboard');
                exit;
            }
        }
    }

    public static function status_login() {
        $ci = &get_instance();
        return $ci->session->userdata('status_login');
    }

    public static function injection() {
        $ci = &get_instance();
        $ci->access_right->activity_logs('injection', 'Inject Detection.');
//        redirect('login/logout');
        redirect('404');
        exit;
    }

    public static function must_ajax($modul = '') {
        $ci = &get_instance();
        if ($ci->input->is_ajax_request()) {
            return TRUE;
        } else {
            $uri = self::$default_home;

            if (!empty($uri)) {
                $uri .= '#' . $modul;
            }

            redirect($uri);
        }
    }

    public static function password_encrypt($str) {
        return md5($str);
    }

    public static function text_encrypt($text) {
        // $salt = 'PT_SOLMIT_BANGUN_INDONESIA';
        // return trim(base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, $salt, $text, MCRYPT_MODE_ECB, mcrypt_create_iv(mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_ECB), MCRYPT_RAND))));
        $enc = new Encryption();
        return $enc->encode($text);
    }

    public static function text_decrypt($text) {
        // $salt = 'PT_SOLMIT_BANGUN_INDONESIA';
        // return trim(mcrypt_decrypt(MCRYPT_RIJNDAEL_256, $salt, base64_decode($text), MCRYPT_MODE_ECB, mcrypt_create_iv(mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_ECB), MCRYPT_RAND)));

        $enc = new Encryption();
        return $enc->decode($text);
    }

}

/*
 * Encryption Class
 */

class Encryption {

    var $skey = "SuPerEncKey2010t"; // you can change it

    public function safe_b64encode($string) {

        $data = base64_encode($string);
        $data = str_replace(array('+', '/', '='), array('-', '_', ''), $data);
        return $data;
    }

    public function safe_b64decode($string) {
        $data = str_replace(array('-', '_'), array('+', '/'), $string);
        $mod4 = strlen($data) % 4;
        if ($mod4) {
            $data .= substr('====', $mod4);
        }
        return base64_decode($data);
    }

    public function encode($value) {

        if (!$value) {
            return false;
        }
        $text = $value;
        $iv_size = mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_ECB);
        $iv = mcrypt_create_iv($iv_size, MCRYPT_RAND);
        $crypttext = mcrypt_encrypt(MCRYPT_RIJNDAEL_256, $this->skey, $text, MCRYPT_MODE_ECB, $iv);
        return trim($this->safe_b64encode($crypttext));
    }

    public function decode($value) {

        if (!$value) {
            return false;
        }
        $crypttext = $this->safe_b64decode($value);
        $iv_size = mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_ECB);
        $iv = mcrypt_create_iv($iv_size, MCRYPT_RAND);
        $decrypttext = mcrypt_decrypt(MCRYPT_RIJNDAEL_256, $this->skey, $crypttext, MCRYPT_MODE_ECB, $iv);
        if (!mb_detect_encoding($decrypttext, 'UTF-8', true)) {
            $decrypttext = 'MustUTF8' . $this->skey;
        }
        return trim($decrypttext);
    }

}

/* End of file hprotection_helper.php */
/* Location: ./application/helpers/hprotection_helper.php */
