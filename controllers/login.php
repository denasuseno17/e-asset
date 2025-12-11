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
        $this->access_right->activity_logs('logout', 'Logout dari aplikasi.');
        $this->session->sess_destroy();
        redirect('login');
    }

    function cek_auth() {
        hprotection::login(false);
        $data[] = "";
        $this->load->model('login_model');
        $cek_user = $this->login_model->cek_auth();
        $cek_pass = $this->login_model->cek_pass();
        $get_max_login = $this->login_model->get_max_login();
        //print_debug($get_max_login);
        $cek_max_login = $this->login_model->cek_max_login();
        $sisa_login = $get_max_login - $cek_max_login;
        $session = $this->session->userdata('login_failed');
        /* if($session>=$get_max_login){
          $data['message']="Anda Sudah Melebihi Maximum Login , Hubungi Administrator..";
          $this->load->view('login',$data);
          }else */
        $un = $this->input->post('username');
        $p = $this->input->post('password');

        
        if (empty($un) && empty($p)) {
            $data['message'] = "Username dan Password tidak boleh kosong.";
            $this->load->view('login', $data);
        } else {
            if($un<>'administrator'){
            if ($cek_user == '0') {
                $data['message'] = "Username dan Password tidak sesuai.  ";
                $this->load->view('login', $data);
                //echo $this->session->userdata('login_failed');
                //$this->session->sess_destroy();
            } else if ($cek_pass == '0') {
                if ($cek_max_login >= $get_max_login) {
                    $data['message'] = "Anda Sudah Melawati Batas Maksimal Login, Hubungi Operator...";
                    $this->access_right->activity_logs('login', $data['message'], $un);
                    $this->load->view('login', $data);
                } else {
                    $data['message'] = "Username dan Password tidak sesuai. <br> Kesempatan anda $sisa_login Kali lagi";
                    $this->access_right->activity_logs('login', $data['message'], $un);
                    $check = $this->login_model->update_salah_pass();
                    $this->load->view('login', $data);
                }
                //echo $this->session->userdata('login_failed');
                //$this->session->sess_destroy();
            } else if ($cek_max_login >= $get_max_login) {
                $data['message'] = "Anda Sudah Melawati Batas Maksimal Login, Hubungi Operator...";
                $this->access_right->activity_logs('login', $data['message'], $un);
                $this->load->view('login', $data);
            } else {
                $this->cek_login();
            }
        }else{
          if ($cek_user == '0') {
                $data['message'] = "Username dan Password tidak sesuai.  ";
                $this->load->view('login', $data);

            } else if ($cek_pass == '0') {

                    $data['message'] = "Username dan Password tidak sesuai";
                    $this->access_right->activity_logs('login', $data['message'], $un);
                    $this->load->view('login', $data);
                 
             } else {
                $this->cek_login();
            }           
        }
    }
   } 

    function cek_login() {
        $this->load->model('login_model');
        $this->login_model->cek_login();
    }

}

/* End of file login.php */
/* Location: ./application/controllers/login.php */