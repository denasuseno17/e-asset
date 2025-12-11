<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class app_error extends CI_Controller {

	/**
	 * @keterangan : Controller untuk halaman override Error 404
	 **/
	 
	public function __construct() {
        // Declaration
        parent::__construct();
        $this->class_name = get_class($this);

        // Protection
        hprotection::login();
    }
	 
	public function index()
	{
        $data['page'] = $this->class_name . '/404';
        $this->load->view('template', $data);
	}
}

/* End of file app_error404.php */
/* Location: ./application/controllers/app_error404.php */