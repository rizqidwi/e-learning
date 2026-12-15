<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Monitoring Input Nilai Controller
 * Menampilkan status pengisian nilai berdasarkan guru pengajar, mata pelajaran, dan kelas
 * untuk level Administrator dan Wali Kelas.
 */
class Monitoringnilai extends MY_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->auth->logged_in()) {
            redirect('auth');
        } elseif (!$this->auth->is_admin() && !$this->auth->in_group('guru')) {
            show_error('Hanya Administrator dan Wali Kelas yang diberi hak untuk mengakses halaman ini, <a href="' . base_url('dashboard') . '">Kembali ke menu awal</a>', 403, 'Akses Terlarang');
        }

        $this->load->database();
        $this->load->model('Rapor_model', 'rapor');
        $this->load->model('Dashboard_model', 'dashboard');
        $this->load->model('Kelas_model', 'kelas');
    }

    /**
     * Pastikan akses hanya untuk Administrator atau Wali Kelas (id_jabatan == 4).
     *
     * @param string|int $id_tp
     * @param string|int $id_smt
     * @return array ['is_admin' => bool, 'guru' => object|null, 'wali_kelas' => string|null]
     */
    private function _resolveAccess($id_tp, $id_smt) {
        if ($this->auth->is_admin()) {
            return [
                'is_admin' => true,
                'guru' => null,
                'wali_kelas' => null,
            ];
        }

        $user = $this->auth->user();
        $guru = $this->dashboard->getDataGuruByUsername($user->username, $id_tp, $id_smt);
        $isWali = $guru && (string)$guru->id_jabatan === '4' && !empty($guru->wali_kelas) && (string)$guru->wali_kelas !== '0';

        return [
            'is_admin' => false,
            'guru' => $guru,
            'wali_kelas' => $isWali ? (string)$guru->wali_kelas : null,
        ];
    }

    /**
     * Halaman utama Monitoring Input Nilai.
     */
    public function index() {
        $user = $this->auth->user();
        $tp = $this->dashboard->getTahunActive();
        $smt = $this->dashboard->getSemesterActive();

        $access = $this->_resolveAccess($tp->id_tp, $smt->id_smt);
        if (!$access['is_admin'] && $access['wali_kelas'] === null) {
            show_error('Hanya Administrator dan Wali Kelas yang diberi hak untuk mengakses halaman ini, <a href="' . base_url('dashboard') . '">Kembali ke menu awal</a>', 403, 'Akses Terlarang');
        }

        $kelasWaliNama = null;
        if (!$access['is_admin'] && $access['wali_kelas'] !== null) {
            $kls = $this->kelas->get_one($access['wali_kelas']);
            $kelasWaliNama = $kls ? $kls->nama_kelas : '-';
        }

        $data = [
            'user' => $user,
            'judul' => 'Monitoring Input Nilai',
            'subjudul' => 'Status Pengisian Nilai Guru Pengajar',
            'setting' => $this->dashboard->getSetting(),
            'tp' => $this->dashboard->getTahun(),
            'tp_active' => $tp,
            'smt' => $this->dashboard->getSemester(),
            'smt_active' => $smt,
            'is_admin' => $access['is_admin'],
            'wali_kelas_id' => $access['wali_kelas'],
            'wali_kelas_nama' => $kelasWaliNama,
        ];

        if ($access['guru'] !== null) {
            $data['guru'] = $access['guru'];
        }

        $role = $access['is_admin'] ? 1 : 2;
        $this->render_view($role, 'monitoringnilai/index', $data);
    }

    /**
     * AJAX: Ambil data monitoring input nilai berdasarkan filter.
     */
    public function getData() {
        $tpActive = $this->dashboard->getTahunActive();
        $smtActive = $this->dashboard->getSemesterActive();

        $id_tp = $this->input->get('id_tp', true) ?: $tpActive->id_tp;
        $id_smt = $this->input->get('id_smt', true) ?: $smtActive->id_smt;
        $jenis = $this->input->get('jenis', true) ?: 'all';
        $id_guru = $this->input->get('id_guru', true) ?: '';
        $id_mapel = $this->input->get('id_mapel', true) ?: '';
        $id_kelas = $this->input->get('id_kelas', true) ?: '';
        $status = $this->input->get('status', true) ?: '';

        $allowedJenis = ['all', 'mapel', 'harian', 'pts', 'pas', 'ekstra'];
        if (!in_array($jenis, $allowedJenis, true)) {
            $jenis = 'all';
        }

        $access = $this->_resolveAccess($id_tp, $id_smt);
        if (!$access['is_admin'] && $access['wali_kelas'] === null) {
            $this->output_json([
                'status' => true,
                'is_admin' => false,
                'kelas_wali_nama' => '-',
                'message' => 'Anda tidak terdaftar sebagai Wali Kelas pada Tahun Pelajaran dan Semester yang dipilih.',
                'rows' => [],
                'rekap_guru' => [],
                'summary' => ['total' => 0, 'lengkap' => 0, 'sebagian' => 0, 'belum' => 0, 'kosong' => 0],
                'options' => ['guru' => [], 'mapel' => [], 'kelas' => []],
            ]);
            return;
        }

        $kelasWaliNama = null;
        if (!$access['is_admin']) {
            $id_kelas = $access['wali_kelas'];
            $klsObj = $this->kelas->get_one($id_kelas);
            $kelasWaliNama = $klsObj ? $klsObj->nama_kelas : '-';
        }

        $res = $this->rapor->getMonitoringInputNilai($id_tp, $id_smt, [
            'jenis' => $jenis,
            'id_guru' => $id_guru,
            'id_mapel' => $id_mapel,
            'id_kelas' => $id_kelas,
            'status' => $status,
        ]);

        $this->output_json([
            'status' => true,
            'is_admin' => $access['is_admin'],
            'kelas_wali_id' => $access['wali_kelas'],
            'kelas_wali_nama' => $kelasWaliNama,
            'rows' => $res['rows'],
            'rekap_guru' => $res['rekap_guru'],
            'summary' => $res['summary'],
            'options' => $res['options'],
        ]);
    }

    /**
     * AJAX: Ambil detail status nilai per siswa untuk satu penugasan mapel/ekstra & kelas.
     */
    public function getDetailSiswa() {
        $tpActive = $this->dashboard->getTahunActive();
        $smtActive = $this->dashboard->getSemesterActive();

        $id_tp = $this->input->get('id_tp', true) ?: $tpActive->id_tp;
        $id_smt = $this->input->get('id_smt', true) ?: $smtActive->id_smt;
        $tipe = $this->input->get('tipe', true) === 'ekstra' ? 'ekstra' : 'mapel';
        $id_mapel = $this->input->get('id_mapel', true);
        $id_kelas = $this->input->get('id_kelas', true);

        if (empty($id_mapel) || empty($id_kelas)) {
            $this->output_json(['status' => false, 'message' => 'Parameter tidak lengkap.', 'data' => []]);
            return;
        }

        $access = $this->_resolveAccess($id_tp, $id_smt);
        if (!$access['is_admin']) {
            if ($access['wali_kelas'] === null || (string)$id_kelas !== (string)$access['wali_kelas']) {
                $this->output_json(['status' => false, 'message' => 'Akses ditolak untuk kelas ini.', 'data' => []]);
                return;
            }
        }

        $rows = $this->rapor->getDetailMonitoringSiswa($id_tp, $id_smt, $tipe, $id_mapel, $id_kelas);
        $this->output_json([
            'status' => true,
            'tipe' => $tipe,
            'data' => $rows,
        ]);
    }
}
