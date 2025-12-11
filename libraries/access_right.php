<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class access_right {

    public function __construct() {
        
    }

    private $role;
    private $temp_open = array();

    private function cek_aktif($active_kd_parent, $list_menu) {
        $this->temp_open[] = $active_kd_parent;
        if (isset($list_menu[$active_kd_parent])) {
            if (!empty($list_menu[$active_kd_parent]['kd_parent'])) {
                $this->cek_aktif($list_menu[$active_kd_parent]['kd_parent'], $list_menu);
            }
        }
    }

    public function menu() {
        $CI = &get_instance();
        $CI->load->model('roles_model');
        $CI->load->model('menu_group_model');

        $kd_roles = $CI->session->userdata('kd_roles');
        $url = $CI->uri->segment(1);
        $active_group = '';
        $active_kd_menu = '';
        $active_kd_parent = '';

        $temp_menu = array();
        $list_menu = array();
        $roles = $CI->roles_model->get_data_roles(array('a.grup_id' => $kd_roles, 'a.is_view' => 't'));
        foreach ($roles->result() as $value) {
            $pos = '';

            $parent = !empty($value->kd_parent) ? $value->kd_parent : 0;
            if ($url == $value->url) {
                $active_group = $value->kd_grup_menu;
                $pos = 'border-color:#0072c6;background:#F0F0F0;';
                $active_kd_menu = $value->kd_menu;
                $active_kd_parent = $value->kd_parent;
            }

            $temp_menu[$value->kd_grup_menu][$parent][] = array(
                'kd_menu' => $value->kd_menu,
                'kd_parent' => $value->kd_parent,
                'kd_grup_menu' => $value->kd_grup_menu,
                'nama_menu' => $value->nama_menu,
                'url' => $value->url,
                'pos' => $pos
            );

            $list_menu[$value->kd_menu] = array(
                'kd_menu' => $value->kd_menu,
                'kd_parent' => $value->kd_parent,
                'kd_grup_menu' => $value->kd_grup_menu,
                'nama_menu' => $value->nama_menu,
                'url' => $value->url,
                'pos' => $pos
            );
        }

        $this->cek_aktif($active_kd_parent, $list_menu);
        $temp_open = $this->temp_open;
        $temp_open[] = $active_kd_menu;

        $menu = '<ul class="main">';
        $menu_group = $CI->menu_group_model->get_data();
        foreach ($menu_group->result() as $group) {
            if (isset($temp_menu[$group->kd_grup_menu])) {

                $expand = '';
                $actived = '';
                if ($active_group == $group->kd_grup_menu) {
                    $expand = ' class="expand" id="current" ';
                    $actived = 'class="active navAct"';
                }

                $menu .= '<li ' . $actived . '>';
                $menu .= '  <a ' . $expand . ' style="cursor:pointer;"><i class="' . $group->icon . '"></i> ' . $group->nama_grup_menu . '</a>';

                $menu .= '  <ul class="sub_main">';
                if (isset($temp_menu[$group->kd_grup_menu][0])) {
                    foreach ($temp_menu[$group->kd_grup_menu][0] as $level1) {
                        $kd_menu1 = $level1['kd_menu'];
                        if (isset($temp_menu[$group->kd_grup_menu][$level1['kd_menu']])) {
                            $menu .= '<li><a id="nav_anchor_id_' . $kd_menu1 . '" style="color:#0072c6;font-weight:bold;" class="menu-toogle" data-toogle="gm_' . $kd_menu1 . '"><i class="icon-menu"></i> ' . $level1['nama_menu'] . '</a></li>';

                            foreach ($temp_menu[$group->kd_grup_menu][$kd_menu1] as $level2) {
                                $kd_menu2 = $level2['kd_menu'];
                                $kd_parent2 = $level2['kd_parent'];
                                if (isset($temp_menu[$group->kd_grup_menu][$kd_menu2])) {
                                    $menu .= '<li style="' . (in_array($kd_menu2, $temp_open) || in_array($kd_parent2, $temp_open) ? '' : 'display:none;') . '" class="gm_' . $kd_menu1 . '"><a id="nav_anchor_id_' . $kd_menu2 . '" style="padding-left:18px;font-weight:bold;" class="menu-toogle" data-toogle="gm_' . $kd_menu2 . '"><i class="icon-menu"></i> ' . $level2['nama_menu'] . '</a></li>';

                                    foreach ($temp_menu[$group->kd_grup_menu][$kd_menu2] as $level3) {
                                        $kd_menu3 = $level3['kd_menu'];
                                        $kd_parent3 = $level3['kd_parent'];
                                        $menu .= '  <li style="' . (in_array($kd_menu3, $temp_open) || in_array($kd_parent3, $temp_open) ? '' : 'display:none;') . '" class="gm_' . $kd_menu2 . '"><a id="nav_anchor_id_' . $kd_menu3 . '" href="' . $this->set_url($level3['url']) . '" style="padding-left:30px;' . $level3['pos'] . '"><i class="icon-menu"></i> ' . $level3['nama_menu'] . ' </a></li>';
                                    }
                                } else {
                                    $menu .= '<li style="' . (in_array($kd_menu2, $temp_open) || in_array($kd_parent2, $temp_open) ? '' : 'display:none;') . '" class="gm_' . $kd_menu1 . '"><a id="nav_anchor_id_' . $kd_menu2 . '" href="' . $this->set_url($level2['url']) . '" style="padding-left:18px;font-weight:bold;' . $level2['pos'] . '"><i class="icon-menu"></i> ' . $level2['nama_menu'] . ' </a></li>';
                                }
                            }
                        } else {
                            $menu .= '<li><a id="nav_anchor_id_' . $kd_menu1 . '" href="' . $this->set_url($level1['url']) . '" style="font-weight:bold;color:#0072c6;' . $level1['pos'] . '"><i class="icon-menu"></i> ' . $level1['nama_menu'] . '</a></li>';
                        }
                    }
                }

                $menu .= '  </ul>';
                $menu .= '</li>';
            }
        }
        $menu .= '</ul>';

        if (!empty($active_kd_menu)) {
            $menu .= '<script type="text/javascript">';
            $menu .= '$(function(){';
            // $menu .= '  console.log($("#nav_anchor_id_' . $active_kd_menu . '").offset());';
            $menu .= '  if (typeof $("#nav_anchor_id_' . $active_kd_menu . '").offset() !== "undefined") {';
            $menu .= '      var pos_top_nav = $("#nav_anchor_id_' . $active_kd_menu . '").offset().top * 0.6;';
            $menu .= '      $(".inner_navigation").mCustomScrollbar("scrollTo", pos_top_nav);';
            $menu .= '  }';
            $menu .= '});';
            $menu .= '</script>';
        }

        return $menu;
    }

    private function set_url($url) {

        switch ($url) {
            case 'moodle':
                $full_url = 'http://' . $_SERVER['HTTP_HOST'] . '/' . $url;
                break;
            default:
                $full_url = base_url($url);
                break;
        }
        return $full_url;
    }

    public function check($list_modul = array()) {
        $CI = &get_instance();
        $CI->load->model('roles_model');
        $CI->load->model('menu_group_model');

        $user_id = $CI->session->userdata('kd_roles');

        if (count($list_modul) == 0) {
            $url = $CI->uri->segment(1);

            $roles = $CI->roles_model->get_data_roles(array('a.grup_id' => $user_id, "lower(b.url) = '" . strtolower($url) . "'" => null));
            if ($roles->num_rows() > 0) {
                $otoritas = $roles->row();
                $this->role[$url] = array(
                    'view' => $otoritas->is_view,
                    'add' => $otoritas->is_add,
                    'edit' => $otoritas->is_edit,
                    'delete' => $otoritas->is_delete,
                    'approve' => $otoritas->is_approve,
                    'import' => $otoritas->is_import,
                    'print' => $otoritas->is_print,
                    'data' => $otoritas->act
                );
            } else {
                redirect('dashboard');
                exit;
            }
        } else {
            foreach ($list_modul as $list) {
                $url = $list;

                $roles = $CI->roles_model->get_data_roles(array('a.grup_id' => $user_id, 'b.url' => $url));
                if ($roles->num_rows() > 0) {
                    $otoritas = $roles->row();
                    $this->role[$url] = array(
                        'view' => $otoritas->is_view,
                        'add' => $otoritas->is_add,
                        'edit' => $otoritas->is_edit,
                        'delete' => $otoritas->is_delete,
                        'approve' => $otoritas->is_approve,
                        'import' => $otoritas->is_import,
                        'print' => $otoritas->is_print,
                        'data' => $otoritas->act
                    );
                }
            }
        }
    }

    public function otoritas($id = '', $redirect = false, $modul = '') {
        $CI = &get_instance();

        if (!empty($id)) {

            if (empty($modul)) {
                $url = $CI->uri->segment(1);
            } else {
                $url = $modul;
            }

            if (isset($this->role[$url][$id]) && $this->role[$url][$id] == 't') {
                $otoritas = true;
            } else {
                $otoritas = false;
            }
        } else {
            $otoritas = false;
        }

        if ($otoritas) {
            return true;
        } else {
            if ($redirect) {
                $this->redirect();
            } else {
                return false;
            }
        }
    }

    public function get_role($id, $modul = '') {
        $CI = &get_instance();
        if (empty($modul)) {
            $url = $CI->uri->segment(1);
        } else {
            $url = $modul;
        }
        if (isset($this->role[$url][$id])) {
            return $this->role[$url][$id];
        }
    }

    public function hierarchy($maping_id) {
        $CI = &get_instance();
        $CI->load->model('jabatan_unit_kerja_model');

        $mapping = $CI->jabatan_unit_kerja_model->get_child_maping($maping_id);
        $data = array(
            'kd_cabang' => "'0'",
            'kd_unit_kerja' => "'0'",
            'kd_jabatan' => "'0'",
        );
        if (count($mapping) > 0) {
            foreach ($mapping as $value) {
                $data['kd_cabang'] .= ",'{$value['kd_cabang']}'";
                $data['kd_unit_kerja'] .= ",'{$value['kd_unit_kerja']}'";
                $data['kd_jabatan'] .= ",'{$value['kd_jabatan']}'";
            }
        }
        return $data;
    }

    public function redirect() {
        redirect('denied');
    }

    public function activity_logs($activity, $description, $un = '') {
        $CI = &get_instance();

        if (!isset($CI->log_activity_model)) {
            $CI->load->model('log_activity_model');
        }

        $message = '';
        switch ($activity) {
            case 'add':
                $message = 'Menambahkan data ' . $description;
                break;
            case 'view':
                $message = 'Menampilkan halaman ' . $description;
                break;
            case 'edit':
                $message = 'Mengubah data ' . $description;
                break;
            case 'delete':
                $message = 'Menghapus data ' . $description;
                break;
            case 'approve':
                $message = 'Menyetujui proses ' . $description;
                break;
            case 'not_approve':
                $message = 'Tidak menyetujui proses ' . $description;
                break;
            default:
                $message = $description;
                break;
        }

        $nik = $CI->session->userdata('nik_session');
        $username = $CI->session->userdata('username');
        $log = array(
            'nik' => !empty($nik) ? $nik : $un,
            'username' => $username,
            'activity' => $message,
            'tgl_akses' => date('Y-m-d h:i:s'),
            'ip_address' => $CI->input->ip_address()
        );
        $CI->log_activity_model->create($log);
    }
    
    public function group_otor() {
        $CI = &get_instance();
        return $CI->session->userdata('kd_cabang_penempatan');
    }

}
