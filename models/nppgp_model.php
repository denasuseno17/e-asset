<?php

class nppgp_model extends CI_Model {

	private $is_sdm;
	private $nik_session;
    private $id_mapping_role;
    
    public $limit;
    public $offset;
    private $table_nppgp = 'hr_nppgp';
    private $table_nppgp_apr = 'hr_nppgp_apr';
    private $table_imbalan_kerja = 'hr_ref_imbalan_kerja';        # imbalan_kerja_id
    private $table_tunjangan_jabatan = 'hr_ref_tunjangan_jabatan';       # ref_tunjangan_jabatan_id
    private $table_tunjangan_kesejahteraan = 'hr_ref_tunjangan_kesejahteraan';     # ref_tunjangan_kesejahteraan
    private $table_jabatan = 'hr_ref_jabatan';         # kd_jabatan
    private $table_tunjangan_keluarga = 'hr_ref_tunjangan_keluarga';       # tunjangan_keluarga_id
    private $table_pegawai = 'hr_pegawai';          # nik
    private $table_pegawai_detail = 'hr_pegawai_detail';         # nik
    private $tabel_penilaian_kinerja_grade = 'hr_ref_penilaian_kinerja_grade';     # id_penilaian_kinerja_grade
    private $table_pangkat = 'hr_ref_level';                       # kd_level
    private $table_unit_kerja = 'hr_ref_unit_kerja';                  # kode_unit_kerja

    public function __construct() {
        parent::__construct();
        $this->is_sdm 			= $this->session->userdata('is_sdm');
        $this->nik_session 		= $this->session->userdata('nik_session');
        $this->id_mapping_role 	= $this->session->userdata('id_mapping_role');
    }

    #	---------------------------
    #	NPPGP yang sudah di approve
    #	---------------------------

    public function baru_data($condition = array()) {
        $this->db->select('a.*, b.nilai as nilai_imbalan_kerja, c.nilai as nilai_tunjangan_jabatan, d.nilai as nilai_tunjangan_kesejahteraan,
    						 e.nama_jabatan as nama_jabatan_lama, f.nama_jabatan as nama_jabatan_baru, g.nilai as persentase_tunjangan_keluarga,
    						 h.nama, h.kd_unit_kerja, i.gender, j.nilai_grade, j.status_grade, j.nilai_ik, k.keterangan as pangkat_lama, 
                             l.keterangan as pangkat_baru, m.nama_unit_kerja, h.tanggal_pengangkatan');
        $this->db->from($this->table_nppgp . ' a');
        $this->db->join($this->table_imbalan_kerja . ' b', 'a.imbalan_kerja_id 			= b.imbalan_kerja_id', 'left');
        $this->db->join($this->table_tunjangan_jabatan . ' c', 'a.ref_tunjangan_jabatan_id 	= c.ref_tunjangan_jabatan_id', 'left');
        $this->db->join($this->table_tunjangan_kesejahteraan . ' d', 'a.tunjangan_kesejahteraan_id	= d.tunjangan_kesejahteraan_id', 'left');
        $this->db->join($this->table_jabatan . ' e', 'a.kd_jabatan_lama 			= e.kd_jabatan', 'left');
        $this->db->join($this->table_jabatan . ' f', 'a.kd_jabatan_baru			= f.kd_jabatan', 'left');
        $this->db->join($this->table_tunjangan_keluarga . ' g', 'a.tunjangan_keluarga_id 		= g.tunjangan_keluarga_id', 'left');
        $this->db->join($this->table_pegawai . ' h', 'a.nik 						= h.nik', 'left');
        $this->db->join($this->table_pegawai_detail . ' i', 'a.nik 						= i.nik', 'left');
        $this->db->join($this->tabel_penilaian_kinerja_grade . ' j', 'a.id_penilaian_kinerja_grade = j.id_penilaian_kinerja_grade', 'left');
        $this->db->join($this->table_pangkat . ' k', 'a.kd_pangkat_lama            = k.kd_level', 'left');
        $this->db->join($this->table_pangkat . ' l', 'a.kd_pangkat_baru            = l.kd_level', 'left');
        $this->db->join($this->table_unit_kerja . ' m', 'h.kd_unit_kerja              = m.kd_unit_kerja', 'left');
        $this->db->where_condition($condition);

        return $this->db;
    }

    public function baru_get_by_id($id) {
        $condition['a.nppgp_id'] = $id;
        $this->baru_data($condition);

        return $this->db->get();
    }

    public function delete($id) {
        return $this->db->delete($this->table_nppgp, array('nppgp_id' => $id));
    }
    public function delete_apr($id) {
        return $this->db->delete($this->table_nppgp_apr, array('nppgp_id' => $id));
    }


    public function baru_get_data($condition = array()) {
        $this->baru_data($condition);

        return $this->db->get();
    }

    public function approved_data_table() {
        # Filtering
        $condition = array();
        $npp = $this->input->post('npp');
        $select_level = $this->input->post('select_level');
//        $select_jabatan = $this->input->post('select_jabatan');
        $select_cabang = $this->input->post('select_cabang');
        $select_unit_kerja = $this->input->post('select_unit_kerja');
        $select_pendidikan = $this->input->post('select_pendidikan');

        if (!empty($npp))
            $condition["h.nik || ' - ' || h.nama  ILIKE " . " '%" . strtolower($npp) . "%'"] = null;

        if (!empty($select_level))
            $condition['h.kd_level'] = $select_level;

        if (!empty($select_cabang)) {
            $multiple = hgenerator::option_multiple($select_cabang);

            if (!empty($multiple))
                $condition["h.kd_cabang IN ({$multiple})"] = NULL;
        }

        if (!empty($select_unit_kerja))
            $condition['h.kd_unit_kerja'] = $select_unit_kerja;

        if (!empty($select_pendidikan)) {
            $condition['h.jenjang'] = $select_pendidikan;
            $condition["h.tahun_keluar = (select max(x.tahun_keluar) from hr_mpeg_sekolah x where x.nik=a.nik)"] = null;
        }

        # Seleksi berdasarkan data NPPGP yang sudah disetujui atasannya (kode status : 1)
        $condition['a.status'] = '1';

        # Total Record
        $total = $this->baru_data($condition)->count_all_results();

        # List Data
        $this->db->order_by('a.nppgp_id');
        $this->db->limit($this->limit, $this->offset);

        $data = $this->baru_data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {
            $id = $value->nppgp_id;
            $action = '';

            if ($this->access_right->otoritas('edit'))
                $action .= anchor(null, '<i class="icon-edit"></i>', array('id' => 'button-edit-' . $id, 'class' => 'btn', 'onclick' => 'load_form_modal(this.id)', 'data-source' => base_url('nppgp/edit/' . $id))) . ' ';

            if ($this->access_right->otoritas('delete'))
                $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('nppgp/delete/' . $id)));

            $rows[] = array(
                'nik' => $value->nik,
                'nama' => $value->nama,
                'gender' => $value->gender,
                'kd_unit_kerja' => $value->kd_unit_kerja,
                'masa_kerja' => '',
                'nilai_grade' => $value->nilai_grade,
                'jabatan_lama' => $value->nama_jabatan_lama,
                'jabatan_baru' => $value->nama_jabatan_baru,
                'aksi' => !empty($action) ? $action : '<i class="icon-lock denied-color" title="Acces Denied"></i>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    public function add($data) {
        if ($this->db->insert($this->table_nppgp, $data))
            return $this->db->insert_id();
        else
            return "gagal";
    }

    public function add_apr($data, $id_mapping_role = '') {

        $data['apr_by'] 			= $this->nik_session; 			# NIK pejabat yang melakukan approval
        $data['add_tanggal'] 		= date('Y-m-d');

        if($id_mapping_role != '')
        {
            $data['kd_mapping_jabatan'] = $id_mapping_role; 
        }
        else
        {
             $data['kd_mapping_jabatan'] = $this->id_mapping_role;   # id_mapping_role yang melakukan approval
        }
                
        if ($this->db->insert($this->table_nppgp_apr, $data))
            return $this->db->insert_id();
        else
            return "gagal";
    }
    
    #	--------------------------------------
    #	NPPGP yang menunggu approval atasannya
    #	--------------------------------------

    public function menunggu_approval_data_table() {
        # Filtering
        $condition = array();
        $npp = $this->input->post('npp');
        $select_level = $this->input->post('select_level');
        $select_jabatan = $this->input->post('select_jabatan');
        $select_cabang = $this->input->post('select_cabang');
        $select_unit_kerja = $this->input->post('select_unit_kerja');
        $select_pendidikan = $this->input->post('select_pendidikan');

        if (!empty($npp))
            $condition["h.nik || ' - ' || h.nama  ILIKE " . " '%" . strtolower($npp) . "%'"] = null;

        if (!empty($select_level))
            $condition['h.kd_level'] = $select_level;

        if (!empty($select_jabatan))
            $condition['h.kd_jabatan'] = $select_jabatan;

        if (!empty($select_cabang)) {
            $multiple = hgenerator::option_multiple($select_cabang);
            if (!empty($multiple))
                $condition["h.kd_cabang IN ({$multiple})"] = NULL;
        }

        if (!empty($select_unit_kerja))
            $condition['h.kd_unit_kerja'] = $select_unit_kerja;

        if (!empty($select_pendidikan)) {
            $condition['h.jenjang'] = $select_pendidikan;
            $condition["h.tahun_keluar = (select max(x.tahun_keluar) from hr_mpeg_sekolah x where x.nik=a.nik)"] = null;
        }

        # Seleksi berdasarkan data NPPGP yang menunggu persetujuan atasannya (kode status : 2)
        $condition['a.status'] = '2';

        # Total Record
        $total = $this->baru_data($condition)->count_all_results();

        # List Data
        $this->db->order_by('a.nppgp_id');
        $this->db->limit($this->limit, $this->offset);

        $data = $this->baru_data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {
            $id = $value->nppgp_id;
            $action = '';

            if ($this->access_right->otoritas('approve'))
                $action .= anchor(null, '<i class="icon-check"></i>', array('id' => 'button-detail-' . $id, 'class' => 'btn transparant btn-tooltip btn-small', 'onclick' => 'drildown(this.id)', 'rel' => $id, 'parent' => 'table_approval', 'data-source' => base_url('nppgp/detail_approval/' . $id))) . ' ';

            if ($this->access_right->otoritas('delete'))
                $action .= anchor(null, '<i class="icon-trash"></i>', array('id' => 'button-delete-' . $id, 'class' => 'btn transparant btn-tooltip btn-smalls', 'onclick' => 'delete_row(this.id)', 'data-source' => base_url('nppgp/delete/' . $id)));

            $rows[] = array(
                'primary_key' => $id,
                'nik' => $value->nik,
                'nama' => $value->nama,
                'gender' => hgenerator::opsi_gender($value->gender),
                'kd_unit_kerja' => $value->nama_unit_kerja,
                'masa_kerja' => hgenerator::hitung_masa_kerja(date('Y-m-d'), $value->tanggal_pengangkatan), # karena tgl_capeg masih pada kosong, maka tanggal yang digunakan adalah tanggal pengangkatan
                'nilai_grade' => $value->nilai_grade,
                'jabatan_lama' => $value->nama_jabatan_lama,
                'jabatan_baru' => $value->nama_jabatan_baru,
                'aksi' => '<div style="min-width:70px;">' . $action . '</div>'
            );
        }

        return array('rows' => $rows, 'total' => $total);
    }

    #	--------------
    #	NPPGP approval
    #	--------------

    public function add_approval($data) {
        return $this->db->insert($this->table_nppgp_apr, $data);
    }

}
