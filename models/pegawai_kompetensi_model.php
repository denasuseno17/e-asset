<?php

class pegawai_kompetensi_model extends CI_Model {

    public  $is_sdm;
    public  $limit;
    public  $offset;
    private $table       = 'hr_kompetensi_pegawai';
    private $table2      = 'hr_kompetensi';
    private $tbl_pegawai = 'hr_pegawai';

    public function __construct() {
        parent::__construct();
        $this->is_sdm = strtoupper($this->session->userdata('grup_pusat')) == 'T' ? TRUE : FALSE;
    }

    private function data($condition = array()) {
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', 'b.id_kompetensi = cast(a.kompetensi as integer)', 'left');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function get_by_id($id) {
        $condition['a.id'] = $id;
        $this->data($condition);
        return $this->db->get();
    }

    public function get_data($condition = array()) {
        $this->data($condition);
        $this->db->order_by('id');
        return $this->db->get();
    }

    public function data_table() {
        // Filtering
        $condition = array();

        $nik = $this->input->post('nik');

        if (!empty($nik)) {
            $condition['a.nik'] = $nik;
        }

        // Otoritas Data
        $nik_s = $this->session->userdata('nik_session');
        $otor = $this->access_right->get_role('data');
        if ($otor == '1') {
            $condition['a.nik'] = $nik_s;
        } else if ($otor == '2') {
            $hierarchy = $this->access_right->hierarchy($this->session->userdata('id_mapping_role'));
            $status = '(';
            $status .= " a.nik = '{$nik_s}' ";
            $status .= " OR (a.kd_cabang IN ({$hierarchy['kd_cabang']})";
            $status .= " AND a.kd_unit_kerja IN ({$hierarchy['kd_unit_kerja']})";
            $status .= " AND a.kd_jabatan IN ({$hierarchy['kd_jabatan']}))";
            $status .= ')';
            $condition[$status] = NULL;
        } else if ($otor == '3') {
            $kd_cabang_penempatan = $this->access_right->group_otor();

            $status = '(';
            $status .= " a.nik = '{$nik_s}' ";
            $status .= " OR a.kd_cabang = '{$kd_cabang_penempatan}'";
            $status .= ')';
            $condition[$status] = NULL;
            
            // $condition['a.kd_cabang'] = $this->access_right->group_otor();//$this->session->userdata('kd_cabang');
        }

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.id');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->id;

            $condition_get_child    = array('a.id_edit' => $id);
            $dalam_proses_edit      = count($this->get_data($condition_get_child)->result());

            // if ($value->apr == 'F' || $value->apr == 'E' || $value->apr == 'H' || ($value->apr == 'T' && $this->cek_is_edit($id) == '1')) {
            if($dalam_proses_edit > 0) {
                $action = anchor(null, '<i class="icon-warning-sign"></i>', array('id' => 'button-warning-kompetensi-' . $id, 'class' => 'btn orange btn-small', 'title' => 'Data Belum Disetujui'));
            } else {
                $action = anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-kompetensi-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id, \'#form-content-kompentensi\')', 'data-source' => base_url('pegawai_kompetensi/edit/' . $id . '/' . str_replace(' ', '-', $value->nik)))) . ' ';
                $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-kompetensi-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id, \'#form-content-kompentensi\')', 'data-source' => base_url('pegawai_kompetensi/delete/' . $id . '/' . $nik)));
            }

            if ($value->apr == 'F') {
                $warna2 = '#FFA500';
            } elseif ($value->apr == 'E') {
                $warna2 = '#808080';
            } elseif ($value->apr == 'H') {
                $warna2 = ' #FF0000';
            } else {
                $warna2 = 'black';
            }

            $rows[] = array(
                'jenis_kompetensi' => '<font color=' . $warna2 . '>' . hgenerator::opsi_kompetensi($value->jenis_kompetensi) . '</font>',
                'kompetensi' => '<font color=' . $warna2 . '>' . $value->nama_kompetensi . '</font>',
                'id_level_kompetensi' => '<font color=' . $warna2 . '>' . $value->id_level_kompetensi . '</font>',
                'keterangan' => '<font color=' . $warna2 . '>' . $value->keterangan . '</font>',
                'aksi' => $action
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function data_table_detail() {
        // Filtering
        $condition = array();

        $nik = $this->input->post('nik');

        if (!empty($nik)) {
            $condition['a.nik'] = $nik;
        }

        // Otoritas Data
        $nik_s = $this->session->userdata('nik_session');
        $otor = $this->access_right->get_role('data');
        if ($otor == '1') {
            $condition['a.nik'] = $nik_s;
        } else if ($otor == '2') {
            $hierarchy = $this->access_right->hierarchy($this->session->userdata('id_mapping_role'));
            $status = '(';
            $status .= " a.nik = '{$nik_s}' ";
            $status .= " OR (a.kd_cabang IN ({$hierarchy['kd_cabang']})";
            $status .= " AND a.kd_unit_kerja IN ({$hierarchy['kd_unit_kerja']})";
            $status .= " AND a.kd_jabatan IN ({$hierarchy['kd_jabatan']}))";
            $status .= ')';
            $condition[$status] = NULL;
        } else if ($otor == '3') {
            $kd_cabang_penempatan = $this->access_right->group_otor();

            $status = '(';
            $status .= " a.nik = '{$nik_s}' ";
            $status .= " OR a.kd_cabang = '{$kd_cabang_penempatan}'";
            $status .= ')';
            $condition[$status] = NULL;
            
            // $condition['a.kd_cabang'] = $this->access_right->group_otor();//$this->session->userdata('kd_cabang');
        }
        
        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.id');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {

            $id = $value->id;

            if ($value->apr == 'F') {
                $warna3 = '#FFA500';
            } elseif ($value->apr == 'E') {
                $warna3 = '#808080';
            } elseif ($value->apr == 'H') {
                $warna3 = ' #FF0000';
            } else {
                $warna3 = 'black';
            }

            $rows[] = array(
                /* 'nama_perusahaan' => '<font color=' .$warna3. '>' . !empty($value->nama_perusahaan) ? $value->nama_perusahaan : '-' . '</font>',
                  'nama_pekerjaan' => '<font color=' .$warna3. '>' . !empty($value->nama_pekerjaan) ? $value->nama_pekerjaan : '-' . '</font>',
                  'jabatan_terakhir' => '<font color=' .$warna3. '>' . !empty($value->jabatan_terakhir) ? $value->jabatan_terakhir : '-' . '</font>',
                  'nama_bidang' => '<font color=' .$warna3. '>' . !empty($value->nama_bidang) ? $value->nama_bidang : '-' . '</font>',
                  'tanggal_masuk' => '<font color=' .$warna3. '>' . !empty($value->tanggal_masuk) ? hgenerator::switch_tanggal($value->tanggal_masuk, 1) : '-' . '</font>',
                  'tanggal_keluar' => '<font color=' .$warna3. '>' . !empty($value->tanggal_keluar) ? hgenerator::switch_tanggal($value->tanggal_keluar, 1) : '-' . '</font>',
                  'gaji' => '<font color=' .$warna3. '>' . !empty($value->gaji) ? hgenerator::rupiah($value->gaji) : '-' . '</font>',
                  'alasan_keluar' => '<font color=' .$warna3. '>' . !empty($value->alasan_keluar) ? $value->alasan_keluar : '-' . '</font>' */
                'nama_perusahaan' => '<font color=' . $warna3 . '>' . $value->nama_perusahaan . '</font>',
                'nama_pekerjaan' => '<font color=' . $warna3 . '>' . $value->nama_pekerjaan . '</font>',
                'no_telp' => '<font color=' . $warna3 . '>' . $value->no_tlp . '</font>',
                'jabatan_terakhir' => '<font color=' . $warna3 . '>' . $value->jabatan_terakhir . '</font>',
                'nama_bidang' => '<font color=' . $warna3 . '>' . $value->nama_bidang . '</font>',
                'tanggal_masuk' => '<font color=' . $warna3 . '>' . hgenerator::switch_tanggal($value->tanggal_masuk, 1) . '</font>',
                'tanggal_keluar' => '<font color=' . $warna3 . '>' . hgenerator::switch_tanggal($value->tanggal_keluar, 1) . '</font>',
                'gaji' => '<font color=' . $warna3 . '>' . hgenerator::rupiah($value->gaji) . '</font>',
                'alasan_keluar' => '<font color=' . $warna3 . '>' . $value->alasan_keluar . '</font>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function create($data, $nik = '') {
        $this->db->trans_begin();
        $this->db->insert($this->table, $data);

        # BEGIN - Update data approval
        # ----------------------------
        # Berdasarkan requirement proses terakhir, yaitu mengubah data pegawai (beberapa tab)
        # setelah data di ubah, baru klik tombol 'ajukan perubahan data' untuk proses approval
        $perubahan_data         = 1;
        if (strtoupper($this->session->userdata('grup_pusat')) == 'T') {
            if ($this->session->userdata('act') == '4') {
                # Admin Pusat                
                $perubahan_data = 0;
            } 
        }

        $this->db->update($this->tbl_pegawai, array('perubahan_data' => $perubahan_data), array('nik' => $nik));
        # END - Update data approval
        
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }

    public function update($data, $id, $nik = '') {
        //$kd_roles = $this->session->userdata('kd_roles');
        $this->db->trans_begin();
        if ($this->is_sdm <> '' && $this->is_sdm == 1) {
            $this->db->update($this->table, $data, array('id' => $id));
        }
        if ($this->is_sdm == '') {

            $cek_data = $this->db->get_where($this->table, array('id' => $id));

            if ($cek_data->num_rows() > 0) {
                $mpeg_sekolah = $cek_data->row();
                $apr = $mpeg_sekolah->apr;
                if ($apr == 'T') {
                    $this->db->update($this->table, array('apr' => 'T'), array('id' => $id));
                    $data['id_edit'] = $id;
                    $this->db->insert($this->table, $data);
                    $this->db->update($this->table, array('apr' => 'F'), array('id_edit' => $id));
                } else if ($apr == 'F') {
                    $this->db->update($this->table, $data, array('id' => $id));
                    $this->db->update($this->table, array('apr' => 'F'), array('id' => $id));
                } else {
                    $cek_sekolah = $this->db->get_where($this->table, array('id_edit' => $id));
                    if ($cek_sekolah->num_rows() > 0) {
                        $data['id_edit'] = $id;
                        $this->db->update($this->table, $data, array('id_edit' => $id));
                        $this->db->update($this->table, array('apr' => 'F'), array('id_edit' => $id));
                    } else {
                        $this->db->update($this->table, array('apr' => 'E'), array('id' => $id));
                        $data['id_edit'] = $id;
                        $this->db->insert($this->table, $data);
                        $this->db->update($this->table, array('apr' => 'F'), array('id_edit' => $id));
                    }
                }

                $this->db->update('hr_pegawai', array('apr' => 'F'), array('nik' => $nik));
            }
        }

        # BEGIN - Update data approval
        # ----------------------------
        # Berdasarkan requirement proses terakhir, yaitu mengubah data pegawai (beberapa tab)
        # setelah data di ubah, baru klik tombol 'ajukan perubahan data' untuk proses approval
        $perubahan_data         = 1;
        if (strtoupper($this->session->userdata('grup_pusat')) == 'T') {
            if ($this->session->userdata('act') == '4') {
                # Admin Pusat                
                $perubahan_data = 0;
            } 
        }

        $this->db->update($this->tbl_pegawai, array('perubahan_data' => $perubahan_data), array('nik' => $nik));
        # END - Update data approval

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }

    public function delete($id, $nik) {
        if ($this->is_sdm == '') {
            
            # BEGIN - Update data approval
            # ----------------------------
            # Berdasarkan requirement proses terakhir, yaitu mengubah data pegawai (beberapa tab)
            # setelah data di ubah, baru klik tombol 'ajukan perubahan data' untuk proses approval
            $perubahan_data         = 1;
            if (strtoupper($this->session->userdata('grup_pusat')) == 'T') {
                if ($this->session->userdata('act') == '4') {
                    # Admin Pusat                
                    $perubahan_data = 0;
                } 
            }

            $this->db->update($this->tbl_pegawai, array('perubahan_data' => $perubahan_data), array('nik' => $nik));
            # END - Update data approval
        
            // $cek_data = $this->db->get_where($this->table, array('id' => $id));
            // $edit = $cek_data->row()->id_edit;
            // if (!empty($edit)) {
            //     $this->db->update($this->table, array('apr' => 'E'), array('id' => $edit));
            // } else {
                $cek_apr = $this->db->get_where($this->table, array('id' => $id));
                $stat_apr = $cek_apr->row();
                if ($stat_apr->apr == 'T') {
                    return $this->db->update($this->table, array('apr' => 'H'), array('id' => $id));
                } else {
                    $this->db->update($this->table, array('apr' => 'T'), array('id' => $stat_apr->id_edit));
                    return $this->db->delete($this->table, array('id' => $id));
                }
            // }
        } else {
            return $this->db->delete($this->table, array('id' => $id));
        }
    }

    public function cek_is_edit($id) {
        return $this->get_data(array('a.id_edit' => $id))->num_rows();
    }

}
