<?php

class login_model extends CI_Model {

    function login_model() {
        parent::__construct();
    }

    private $_table1 = 'hr_user';
    private $_table2 = 'hr_pegawai';
    private $_table3 = 'hr_mapping_role';
    private $_table4 = 'hr_salah_password';
    private $_table5 = 'hr_grup';

    function cek_auth() {
        $username = $this->input->post('username');
        $this->db->from($this->_table1);
        $this->db->where('user_name', $username);
        return $this->db->count_all_results();
    }

    function cek_pass() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $this->db->from($this->_table1);
        $this->db->where('user_name', $username);
        $this->db->where('user_password', md5($password));
        return $this->db->count_all_results();
    }

    function get_max_login() {
        $this->load->model('parameter_model');
        return $this->parameter_model->get('max_login');
    }

    function cek_login() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $this->db->select('a.user_id, a.last_update, a.nik, a.grup_id,
                b.nama, b.kd_cabang, b.kd_jabatan, b.kd_cabang_penempatan,
                b.kd_wilayah,c.id_mapping_role, d.grup_pusat,
                (select act from hr_roles where hr_roles.grup_id = a.grup_id limit 1) as act');
        $this->db->from($this->_table1 . ' a');
        $this->db->join($this->_table2 . ' b', 'b.nik = a.nik', 'left');
        $this->db->join($this->_table3 . ' c', 'c.kd_role = a.grup_id', 'left');
        $this->db->join($this->_table5 . ' d', 'd.grup_id = a.grup_id', 'left');

        $this->db->where('user_name', $username);
        $this->db->where('user_password', md5($password));
        $q = $this->db->get();
//        $q = $this->db->query("
//                FROM  hr_user
//                LEFT JOIN hr_pegawai ON hr_pegawai.nik = hr_user.nik
//                LEFT JOIN hr_mapping_jabatan m ON hr_pegawai.kd_jabatan=m.kd_jabatan
//			and hr_pegawai.kd_unit_kerja=m.kd_unit_kerja
//			and hr_pegawai.kd_cabang=m.kd_cabang
//                WHERE user_name='$username' and  user_password='$password'
//                ");

        if ($q->num_rows() > 0) {
            foreach ($q->result_array() as $data) {
                $array_login = array(
                    'id_mapping_role' => $data['id_mapping_role'],
                    'kd_unit_kerja' => $data['kd_unit_kerja'],
                    'nik_session' => $data['nik'],
                    'kd_roles' => $data['grup_id'],
                    'unit_kerja_ses' => $data['kd_unit_kerja'],
                    'user_id' => $data['user_id'],
                    'cabang_user' => $data['kd_cabang'],
                    'kd_cabang' => $data['kd_cabang'],
                    'kd_cabang_penempatan' => $data['kd_cabang_penempatan'],
                    'kd_jabatan' => $data['kd_jabatan'],
                    'nama_session' => $data['nama'],
                    'kd_level' => $data['kd_level'],
                    'grup_pusat' => $data['grup_pusat'],
                    'username' => $username,
                    'pass_session' => $this->input->post('password'),
                    'id_menu' => 0,
                    'login' => 'TRUE',
                    'last_update' => $data['last_update'],
                    'status_login' => true,
                    'act' => $data['act']
                );

                //Update field untuk Last Login
                $this->db->update('hr_user', array('last_login' => date('Y-m-d')), array('hr_user.nik' => $data['nik']));
            }

            // Untuk Mengecek SDM Atau Bukan
            $this->load->model('parameter_model');
            $parameter = $this->parameter_model->get();
            if ($array_login['unit_kerja_ses'] == $parameter->unit_sdm) {
                $is_sdm = true;
            } else {
                $is_sdm = false;
            }

            if ($array_login['unit_kerja_ses'] == $parameter->admin_diklat) {
                $is_sdm_diklat = true;
            } else {
                $is_sdm_diklat = false;
            }

            $array_login['is_sdm'] = $is_sdm;
            $array_login['is_sdm_diklat'] = $is_sdm_diklat;

            $this->session->set_userdata($array_login);
            $this->reset_salah_login();


            $this->access_right->activity_logs('login', 'Login ke aplikasi.');
            redirect('dashboard');
        } else {
            redirect('login');
        }
    }

    /* ----------- EDITED BY AGNI --------------- */

    function cek_max_login() {
        $username = $this->input->post('username');
        $this->db->select('jumlah');
        $this->db->from($this->_table4);
        $this->db->where('username', $username);
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $data) {
                $jumlah = $data->jumlah;
            }
            return $jumlah;
        }
    }

    function update_salah_pass() {
        $check_exist = "";
        $jumlah = '';
        $date = '';
        $username = $this->input->post('username');
        /* Check IF Data Exist Or 0 */

        $this->db->select("a.username,a.date,(select jumlah from hr_salah_password where username='$username') as jumlah", false);
        $this->db->from($this->_table4 . ' a');
        $this->db->where('a.username', $username);

        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $data) {
                $check_exist = $data->username;
                $jumlah = $data->jumlah;
                $date = $data->date;
            }
        }
        /* ----- END OF CHECK DATA */
        /* Insert IF Data Exist Or 0 and Update Id Jumlah Data > 0 */
        if ($check_exist == '') {
            $this->insert_fail();
        } else {
            /* CEK BILA TANGGAL TERAK HIR LOGIN != HARI INI */
            if ($date != date("Y-m-d")) {
                $this->reset_salah_login();
                $this->insert_fail();
            } else {
                $this->up_fail($jumlah);
            }
        }
        /* ----------------------------------------------------- */
        return $jumlah;
    }

    function insert_fail() {
        /* insert to db */
        $username = $this->input->post('username');
        $data = array(
            'username' => $username,
            'jumlah' => '1',
            'date' => date("Y-m-d")
        );
        $this->db->trans_start();
        $this->db->insert($this->_table4, $data);
        $this->db->trans_complete();
    }

    function up_fail($jumlah = '') {
        /* update to db */
        $username = $this->input->post('username');
        $data = array(
            'username' => $username,
            'jumlah' => $jumlah + 1,
        );
        $this->db->trans_start();
        $this->db->where('username', $username);
        $this->db->update($this->_table4, $data);
        $this->db->trans_complete();
    }

    function reset_salah_login() {
        $username = $this->input->post('username');
        return $this->db->delete($this->_table4, array('username' => $username));
    }

}
