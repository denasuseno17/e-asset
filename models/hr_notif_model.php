<?php

class hr_notif_model extends CI_Model {

    var $details;
    public $limit;
    public $offset;
    private $table = 'hr_notif';
    private $table2 = 'hr_pegawai';

    public function __construct() {
        parent::__construct();
    }

    private function data($condition = array()) {
        $this->db->select('a.*, b.nama');
        $this->db->from($this->table . ' a');
        $this->db->join($this->table2 . ' b', 'a.eksekutor = b.nik', 'left');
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
        $this->db->order_by('a.waktu', 'desc');
        return $this->db->get();
    }

    public function create($data) {
        $data['notif_id'] = $data['eksekutor'] . $data['nik'] . date('Ymdhis') . $this->session->userdata('session_id');
        return $this->db->insert($this->table, $data);
    }

    public function update($data, $id) {
        return $this->db->update($this->table, $data, array('notif_id' => $id));
    }

    public function delete($data) {
        return $this->db->delete($this->table, $data);
    }

    public function data_table() {
        // Filtering
        $condition = array();
        $nik = $this->session->userdata('nik_session');
        $keterangan = $this->input->post('keterangan');
        $range1 = $this->input->post('range1');
        $range2 = $this->input->post('range2');

        $condition['a.nik'] = $nik;
        
        if (!empty($keterangan)) {
            $condition["a.keterangan ILIKE '%{$keterangan}%'"] = NULL;
        }
        
        if (!empty($range1)) {
            $condition["a.waktu >="] = hgenerator::switch_tanggal($range1) . ' 00:00:00';
        }
        
        if (!empty($range2)) {
            $condition["a.waktu <="] = hgenerator::switch_tanggal($range2) . ' 23:59:59';
        }

        // Total Record
        $total = $this->data($condition)->count_all_results();

        // List Data
        $this->db->order_by('a.waktu', 'desc');
        $this->db->limit($this->limit, $this->offset);
        $data = $this->data($condition)->get();
        $rows = array();

        foreach ($data->result() as $value) {
            $st = '';
            if ($value->status == 'f' || $value->status == '') {
                $st = '<i class=" icon-question-sign"></i>';
            }
            $rows[] = array(
                'nama_propinsi' => '<a href="#">
                            <div class="details">
                                <div class="name"><b>' . $value->nama . ' ' . $st . '</b></div>
                                <div class="name" style="font-size:8px;font-style:italic;">' . ucwords(hgenerator::dateAgo($value->waktu)) . '</div>
                                <div class="message" style="color:#666;margin-bottom:8px;"><i class="icon-quote-left"></i> ' . $value->keterangan . ' <i class="icon-quote-right"></i></div>
                            </div>
                        </a>'
            );
        }
        
        return array('rows' => $rows, 'total' => $total);
    }

}
