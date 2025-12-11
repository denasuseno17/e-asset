<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class login extends CI_Controller {

    public function login() {
        parent::__construct();
    }

    function index() {
        hprotection::login(false);
        $this->load->view('login');
    }

    function logout() { 
       $this->session->sess_destroy();
       redirect('login');
    }
	function reset_max_login(){
		$session=($this->session->userdata('login_failed'));
		if(empty($session)){
			$this->session->set_userdata('login_failed', 0);
		}
	}
	function cek_auth(){
		$data[]="";
		$this->load->model('login_model');
		$cek_user=$this->login_model->cek_auth();
		$cek_pass=$this->login_model->cek_pass();
		$get_max_login=$this->login_model->get_max_login();
		$this->reset_max_login();
		$session=($this->session->userdata('login_failed'));
 		/*if($session>=$get_max_login){
			$data['message']="Anda Sudah Melebihi Maximum Login , Hubungi Administrator..";
			$this->load->view('login',$data);
		}else*/ if($cek_user=='0'){
			$data['message']="User Tidak Tersedia / Tidak Boleh Kosong";
			$this->session->set_userdata('login_failed', $this->session->userdata('login_failed')+1);
		 	$this->load->view('login',$data);
			//echo $this->session->userdata('login_failed');
			//$this->session->sess_destroy();
		} else if($cek_pass=='0'){
			$data['message']="Password User Salah / Tidak Boleh Kosong";
			$this->session->set_userdata('login_failed', $this->session->userdata('login_failed')+1);
			$this->load->view('login',$data);
			//echo $this->session->userdata('login_failed');
			//$this->session->sess_destroy();
		} else {
			$this->cek_login();
		}		
	}
    function cek_login() {
         $this->load->model('login_model');
 		 $this->login_model->cek_login();
    }

}

/* End of file login.php */
/* Location: ./application/controllers/login.php */