<?php

/*
 * Hello World?
 * My name Dena Agus Suseno, Welcome to my Helper.
 * Enjoyed, ^_^
 */

define('DEFAULT_URL_ASSET', base_url() . 'asset/');
define('DEFAULT_URL_ASSET_JS', DEFAULT_URL_ASSET . 'js/');
define('DEFAULT_URL_ASSET_CSS', DEFAULT_URL_ASSET . 'styles/');
define('DEFAULT_URL_ASSET_IMAGES', DEFAULT_URL_ASSET . 'images/');

/*
 * Class Name : jsHelper
 * Descrition : Untuk optimasi pemanggilan javascript pada halaman website
 * Author : Dena Agus Suseno
 * Email : warman.suganda@gmail.com
 */

class jsHelper {

    private static $js_plugin = array();
    private static $js_append = array();

    function __construct() {
        
    }

    /*
     * Method Name : plugin
     * Description : untuk memudahkan pemanggilan framework javascript yang terdapat pada asset
     */

    public static function plugin($name = '') {
        /*
         * Daftar Plugin
         * Format untuk mendaftarkan plugin
         * array( 
         * 	  'nama_plugin' => array(
         * 			'js' => array(
         * 				'nama_file_js1',
         * 				'nama_file_js2'
         * 			),
         * 			'css' => array(
         * 				'nama_file_css1',
         * 				'nama_file_css2'
         * 			)
         * 	   )
         * )
         */
        $plugin_list = array(
            'jquery' => array(
                'js' => array(
                    'jQuery/jquery-1.7.2.min'
                )
            ),
            'jquery.easyui' => array(
                'js' => array(
                    'jquery-easyui/jquery.easyui.min'
                ),
                'css' => array(
                    'jquery-easyui/themes/default/easyui',
                    'jquery-easyui/themes/icon'
                )
            ),
            'jquery.ui' => array(
                'js' => array(
                    'jQuery/jquery-ui-1.9.1.custom.min'
                ),
                'css' => array(
                    'jquery-ui-1.9.1.custom.min'
                )
            ),
            'jquery.globalize' => array(
                'js' => array(
                    'jquery-ui-external/globalize',
                    'jquery-ui-external/globalize.culture.de-DE'
                )
            ),
            'jquery.mousewheel' => array(
                'js' => array(
                    'jquery-ui-external/jquery.mousewheel'
                )
            ),
            'jquery.form' => array(
                'js' => array(
                    'jquery.form'
                )
            ),
            'jquery.numeric' => array(
                'js' => array(
                    'jQuery/jquery.numeric'
                )
            ),
            'jquery.validate' => array(
                'js' => array(
                    'jQuery/jquery.validate'
                )
            ),
            'poshytip' => array(
                'js' => array(
                    'jQuery/jquery.poshytip'
                ),
                'css' => array(
                    //'poshytip-themes/tip-twitter/tip-twitter',
                    //'poshytip-themes/tip-violet/tip-violet',
                    //'poshytip-themes/tip-green/tip-green',
                    //'poshytip-themes/tip-yellowsimple/tip-yellowsimple',
                    'poshytip-themes/tip-yellow/tip-yellow'
                )
            ),
            'jquery.jgrowl' => array(
                'js' => array(
                    'jQuery/jquery.jgrowl'
                ),
                'css' => array(
                    'jquery.jgrowl'
                )
            ),
            'jquery.colorpicker' => array(
                'js' => array(
                    'jQuery/colorpicker'
                ),
                'css' => array(
                    'colorpicker'
                )
            ),
            'jquery.clock' => array(
                'js' => array(
                    'clock'
                )
            ),
            'highcharts' => array(
                'js' => array(
                    'highcharts/highcharts',
                    'highcharts/modules/exporting'
                )
            ),
            'tinymce' => array(
                'js' => array(
                    'tinymce/jscripts/tiny_mce/tiny_mce'
                )
            ),
            'jquery.tablednd' => array(
                'js' => array(
                    'jquery.tablednd'
                )
            ),
            'autonumeric' => array(
                'js' => array(
                    'autoNumeric'
                )
            ),
            'ddaccordion' => array(
                'js' => array(
                    'ddaccordion'
                )
            ),
            'flexigrid' => array(
                'js' => array(
                    'flexigrid.pack'
                ),
                'css' => array(
                    'flexigrid/css/flexigrid'
                )
            ),
            'fullcalendar.min' => array(
                'js' => array(
                    //'fullcalendar/fullcalendar.min'
                    'fullcalendar/fullcalendar'
                ),
                'css' => array(
                    'fullcalendar/fullcalendar',
                    'fullcalendar/fullcalendar.print'
                )
            ),
            'scrollabletab' => array(
                'js' => array(
                    'jquery.scrollabletab'
                )
            ),
            'canvasjs' => array(
                'js' => array('canvasjs.min', 'graph')
            ),
        );

        /*
         * Me'looping daftar plugin untuk mencocokan nama plugin yang dipanggil
         */
        $alpha = 0;
        foreach ($plugin_list as $key => $value) {
            if ($key == $name) {
                /*
                 * Mendaftarkan file javascript jika ada yang disertakan kedalam plugin
                 */
                if (isset($value['js'])) {
                    $idx = 0;
                    foreach ($value['js'] as $js) {
                        $index = str_pad($alpha, 4, "0", STR_PAD_LEFT) . str_pad($idx, 4, "0", STR_PAD_LEFT);
                        self::set_plugin($index, $js);
                        $idx++;
                    }
                }

                /*
                 * Mendaftarkan file css jika ada yang disertakan kedalam plugin
                 */
                if (isset($value['css'])) {
                    foreach ($value['css'] as $css) {
                        cssHelper::append($css);
                    }
                }

                /*
                 * Jika nama plugin yang dipanggil sama dengan index name daftar plugin proses looping dihentikan
                 */
                break;
            }
            $alpha++;
        }
    }

    /*
     * Method Name : set_plugin
     * Description : untuk mendaftarkan javascript yang akan disediakan pada framework
     */

    private static function set_plugin($order = 0, $name = '', $source = '') {
        if ($order) {
            if (!array_key_exists($order, self::$js_plugin))
                self::$js_plugin[$order] = array('name' => $name, 'source' => $source);
        }
    }

    public static function append($name = '', $source = '') {
        self::$js_append[] = array('name' => $name, 'source' => $source);
    }

    public static function load() {
        $js = '';
        $js .= self::join(self::$js_plugin);
        $js .= self::join(self::$js_append);
        return $js;
    }

    private static function join($list = array()) {
        $js = '';
        ksort($list);
        foreach ($list as $value) {
            $src = DEFAULT_URL_ASSET . 'js';
            if (!empty($value['source']))
                $src = $value['source'];

            $js .= '<script type="text/javascript" src="' . $src . '/' . $value['name'] . '.js"></script>';
        }
        return $js;
    }

}

/*
 * Class Name : cssHelper
 * Descrition : Untuk optimasi pemanggilan css pada halaman website
 * Author : Dena Agus Suseno
 * Email : warman.suganda@gmail.com
 */

class cssHelper {

    private static $css_append = array();

    function __construct() {
        
    }

    public static function append($name = '', $source = '') {
        self::$css_append[] = array('name' => $name, 'source' => $source);
    }

    public static function load() {
        $css = '';
        $css .= self::join(self::$css_append);
        return $css;
    }

    private static function join($list = array()) {
        $css = '';
        ksort($list);
        foreach ($list as $value) {
            $src = DEFAULT_URL_ASSET_CSS;
            if (!empty($value['source']))
                $src = $value['source'];

            $css .= '<link rel="stylesheet" href="' . $src  . $value['name'] . '.css" type="text/css" />';
        }
        return $css;
    }

}

/*
 * Class Name : imgHelper
 * Descrition : Untuk optimasi pemanggilan image pada halaman website
 * Author : Dena Agus Suseno
 * Email : warman.suganda@gmail.com
 */

class imageHelper {

    private static $file_name;
    private static $file_directory = DEFAULT_URL_ASSET_IMAGES;

    function __construct() {
        
    }

    public static function src($filename = '', $directory = '', $attribut = array()) {
        if (!empty($filename))
            self::$file_name = $filename;
        if (!empty($directory))
            self::$file_directory = $directory;
    }

    public static function load($filename = '', $directory = '', $attribut = array()) {

        $dir = self::$file_directory;
        if (!empty($directory))
            $dir = $directory;

        $src = $dir . $filename;

        $attr = '';
        foreach ($attribut as $key => $val)
            $attr .= $key . '="' . $val . '" ';

        return '<img src="' . $src . '" ' . $attr . '/>';
    }

}

/*
 * Class Name : asset
 * Descrition : Untuk optimasi pemanggilan asset
 * Author : Dena Agus Suseno
 * Email : warman.suganda@gmail.com
 */

class hasset {

    function __construct() {
        
    }

    /*
     * Method untuk memanggil class jsHelper
     */

    public static function js() {
        return new jsHelper();
    }

    /*
     * Method untuk memanggil class cssHelper
     */

    public static function css() {
        return new cssHelper();
    }

    /*
     * Method untuk memanggil class imageHelper
     */

    public static function image() {
        return new imageHelper();
    }

    /*
     * Method untuk men'generate javascipt & css
     */

    public static function jcss() {
        $js = self::js()->load();
        $css = self::css()->load();
        return '<!--CSS START-->'.$css . ' <!--JS START-->' . $js;
    }

}

?>