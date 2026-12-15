<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Konversi Nilai Controller
 * Menampilkan dan mengelola konversi nilai siswa berpredikat C
 * dari Ujian Akhir Semester (UAS/PAS) dan Ujian Tengah Semester (UTS/PTS)
 */
class Konversinilai extends MY_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->auth->logged_in()) {
            redirect('auth');
        } else if (!$this->auth->is_admin() && !$this->auth->in_group('guru')) {
            show_error('Hanya Administrator dan Guru yang diberi hak untuk mengakses halaman ini, <a href="' . base_url('dashboard') . '">Kembali ke menu awal</a>', 403, 'Akses Terlarang');
        }
        $this->load->database();
        $this->load->model('Rapor_model', 'rapor');
        $this->load->model('Dashboard_model', 'dashboard');
        $this->load->model('Dropdown_model', 'dropdown');
        $this->load->model('Kelas_model', 'kelas');
    }

    /**
     * Halaman utama Konversi Nilai
     */
    public function index() {
        $user  = $this->auth->user();
        $tp    = $this->dashboard->getTahunActive();
        $smt   = $this->dashboard->getSemesterActive();

        $data = [
            'user'     => $user,
            'judul'    => 'Konversi Nilai',
            'subjudul' => 'Daftar Nilai Berpredikat C',
            'setting'  => $this->dashboard->getSetting(),
        ];

        $data['tp']        = $this->dashboard->getTahun();
        $data['tp_active'] = $tp;
        $data['smt']       = $this->dashboard->getSemester();
        $data['smt_active']= $smt;

        // Dropdown data
        $ret[''] = 'Semua Mapel';
        $retk[''] = 'Semua Kelas';

        if ($this->auth->in_group('guru')) {
            $guru = $this->dashboard->getDataGuruByUsername($user->username, $tp->id_tp, $smt->id_smt);
            $mapel_guru = $this->kelas->getGuruMapelKelas($guru->id_guru, $tp->id_tp, $smt->id_smt);
            $mapel = $this->maybe_unserialize($mapel_guru->mapel_kelas ?? '[]');
            
            $arrMapel = [];
            $arrKelas = [];
            $kelases = $this->kelas->getKelasList($tp->id_tp, $smt->id_smt);
            if ($mapel != null) {
                foreach ($mapel as $m) {
                    $arrMapel[$m->id_mapel] = $m->nama_mapel;
                    foreach ($m->kelas_mapel as $kls) {
                        $key_kelas = array_search($kls->kelas, array_column($kelases, 'id_kelas'));
                        if ($key_kelas !== false) {
                            $arrKelas[$kls->kelas] = $kelases[$key_kelas]->nama_kelas;
                        }
                    }
                }
            }
            $data['guru']  = $guru;
            $data['mapel'] = $ret + $arrMapel;
            $data['kelas'] = $retk + $arrKelas;
        } else {
            $data['mapel'] = $ret + $this->dropdown->getAllMapel();
            $data['kelas'] = $retk + $this->dropdown->getAllKelas($tp->id_tp, $smt->id_smt);
        }

        $role = $this->auth->in_group('guru') ? 2 : 1;
        $this->render_view($role, 'konversinilai/index', $data);
    }

    /**
     * AJAX: Ambil data nilai berpredikat C
     * Filter: id_tp, id_smt, id_mapel, id_kelas, id_siswa
     */
    public function getData() {
        $id_tp    = $this->input->get('id_tp',    true);
        $id_smt   = $this->input->get('id_smt',   true);
        $id_mapel = $this->input->get('id_mapel', true);
        $id_kelas = $this->input->get('id_kelas', true);
        $id_siswa = $this->input->get('id_siswa', true);

        // Gunakan active jika tidak dikirim
        if (!$id_tp) {
            $tp    = $this->dashboard->getTahunActive();
            $id_tp = $tp->id_tp;
        }
        if (!$id_smt) {
            $smt    = $this->dashboard->getSemesterActive();
            $id_smt = $smt->id_smt;
        }

        $rows = $this->rapor->getNilaiPredikatC($id_tp, $id_smt, $id_mapel ?: null, $id_kelas ?: null, $id_siswa ?: null);

        $result = [];
        $no = 1;
        foreach ($rows as $row) {
            $result[] = [
                'no'         => $no++,
                'id_siswa'   => $row->id_siswa,
                'nis'        => $row->nis ?? '-',
                'nama'       => $row->nama ?? '-',
                'kelas'      => $row->nama_kelas ?? '-',
                'mapel'      => $row->nama_mapel ?? '-',
                'nhar'       => $row->nhar ?? '-',
                'npts'       => $row->npts ?? '-',
                'npas'         => $row->npas ?? '-',
                'predikat_har' => $row->predikat_har ?? '-',
                'predikat_pts' => $row->predikat_pts ?? '-',
                'predikat_pas' => $row->predikat_pas ?? '-',
                'predikat'     => $row->predikat ?? 'C',
                'id_mapel'   => $row->id_mapel,
                'id_kelas'   => $row->id_kelas,
            ];
        }

        $this->output_json(['data' => $result, 'total' => count($result)]);
    }

    /**
     * AJAX: Ambil daftar siswa berdasarkan kelas, tp, smt
     */
    public function getSiswa() {
        $id_tp    = $this->input->get('id_tp',    true);
        $id_smt   = $this->input->get('id_smt',   true);
        $id_kelas = $this->input->get('id_kelas', true);

        if (!$id_tp || !$id_smt) {
            $tp     = $this->dashboard->getTahunActive();
            $smt_a  = $this->dashboard->getSemesterActive();
            $id_tp  = $id_tp  ?: $tp->id_tp;
            $id_smt = $id_smt ?: $smt_a->id_smt;
        }

        $this->load->model('Kelas_model', 'kelas');
        if ($id_kelas) {
            $siswas = $this->kelas->getKelasSiswa($id_kelas, $id_tp, $id_smt);
        } else {
            $siswas = [];
        }

        $ret = [['id' => '', 'nama' => 'Semua Siswa']];
        foreach ($siswas as $s) {
            $ret[] = ['id' => $s->id_siswa, 'nama' => $s->nama];
        }

        $this->output_json($ret);
    }

    /**
     * AJAX: Simpan/update nilai hasil konversi
     * Body: id_siswa, id_mapel, id_kelas, id_tp, id_smt, tipe (pts|pas), nilai_baru
     */
    public function saveKonversi() {
        $id_siswa  = $this->input->post('id_siswa',  true);
        $id_mapel  = $this->input->post('id_mapel',  true);
        $id_kelas  = $this->input->post('id_kelas',  true);
        $id_tp     = $this->input->post('id_tp',     true);
        $id_smt    = $this->input->post('id_smt',    true);
        $tipe      = $this->input->post('tipe',      true); // 'pts' atau 'pas'
        $nilai_baru= (float) $this->input->post('nilai_baru', true);

        if (!$id_siswa || !$id_mapel || !$id_kelas || !$id_tp || !$id_smt || !$tipe) {
            $this->output_json(['status' => false, 'message' => 'Data tidak lengkap']);
            return;
        }

        // Composite key yang digunakan sistem
        $id_nilai = $id_mapel . $id_kelas . $id_siswa . $id_tp . $id_smt;

        // Ambil nilai yang sudah ada untuk menghitung ulang 'akhir'
        $existing = $this->rapor->getNilaiAkhirKelas($id_mapel, $id_kelas, $id_siswa, $id_tp, $id_smt);

        $nhar = $existing ? (float)($existing->nhar  ?? 0) : 0;
        $npts = $existing ? (float)($existing->npts  ?? 0) : 0;
        $npas = $existing ? (float)($existing->npas  ?? 0) : 0;

        // Dapatkan KKM spesifik
        $id_kkm = $id_mapel . $id_kelas . $id_tp . $id_smt . '1';
        $kkmObj = $this->rapor->getKkm($id_kkm);
        $kkmVal = $kkmObj ? $kkmObj->kkm : 70;

        $status = false;
        $akhir  = 0;

        if ($tipe === 'har') {
            // Proses Nilai Harian
            $nhar = $nilai_baru;
            $predikat_har = $this->hitungPredikatByKkm($nhar, $kkmVal);
            $akhir = $this->hitungAkhir($nhar, $npts, $npas);
            $predikat_akhir = $this->hitungPredikatByKkm($akhir, $kkmVal);

            // Update rapor_nilai_harian: set p_rata_rata dan k_rata_rata ke nilai_baru
            $this->db->where('id_nilai_harian', $id_nilai);
            $status = $this->db->update('rapor_nilai_harian', [
                'p_rata_rata' => $nilai_baru,
                'p_predikat'  => $predikat_har,
                'k_rata_rata' => $nilai_baru,
                'k_predikat'  => $predikat_har,
                'p1' => $nilai_baru + 1,
                'p2' => $nilai_baru - 1,
                'p3' => $nilai_baru,
                'k1' => $nilai_baru + 1,
                'k2' => $nilai_baru - 1,
                'k3' => $nilai_baru,
            ]);

            if (!$this->db->affected_rows()) {
                $this->db->insert('rapor_nilai_harian', [
                    'id_nilai_harian' => $id_nilai,
                    'id_siswa'        => $id_siswa,
                    'id_mapel'        => $id_mapel,
                    'id_kelas'        => $id_kelas,
                    'id_tp'           => $id_tp,
                    'id_smt'          => $id_smt,
                    'p_rata_rata'     => $nilai_baru,
                    'p_predikat'      => $predikat_har,
                    'k_rata_rata'     => $nilai_baru,
                    'k_predikat'      => $predikat_har,
                ]);
            }
            $status = true;

            // Update field 'akhir' dan 'predikat' di rapor_nilai_akhir
            $this->db->where('id_nilai_akhir', $id_nilai);
            $rowAkhir = $this->db->get('rapor_nilai_akhir')->row();
            if ($rowAkhir) {
                $this->db->where('id_nilai_akhir', $id_nilai);
                $this->db->update('rapor_nilai_akhir', [
                    'akhir'    => $akhir,
                    'predikat' => $predikat_akhir,
                ]);
            }
            $predikat = $predikat_har;

        } else if ($tipe === 'pts') {
            // Proses Nilai PTS
            $npts = $nilai_baru;
            $predikat_pts = $this->hitungPredikatByKkm($npts, $kkmVal);
            $akhir = $this->hitungAkhir($nhar, $npts, $npas);
            $predikat_akhir = $this->hitungPredikatByKkm($akhir, $kkmVal);

            // Update rapor_nilai_pts (hanya nilai + predikat)
            $this->db->where('id_nilai_pts', $id_nilai);
            $status = $this->db->update('rapor_nilai_pts', [
                'nilai'    => $nilai_baru,
                'predikat' => $predikat_pts,
            ]);

            // Jika baris PTS belum ada, insert
            if (!$this->db->affected_rows()) {
                $this->db->insert('rapor_nilai_pts', [
                    'id_nilai_pts' => $id_nilai,
                    'id_siswa'     => $id_siswa,
                    'id_mapel'     => $id_mapel,
                    'id_kelas'     => $id_kelas,
                    'id_tp'        => $id_tp,
                    'id_smt'       => $id_smt,
                    'nilai'        => $nilai_baru,
                    'predikat'     => $predikat_pts,
                ]);
            }
            $status = true;

            // Update juga field 'akhir' dan 'predikat' di rapor_nilai_akhir
            $this->db->where('id_nilai_akhir', $id_nilai);
            $rowAkhir = $this->db->get('rapor_nilai_akhir')->row();
            if ($rowAkhir) {
                $this->db->where('id_nilai_akhir', $id_nilai);
                $this->db->update('rapor_nilai_akhir', [
                    'akhir'    => $akhir,
                    'predikat' => $predikat_akhir,
                ]);
            }
            $predikat = $predikat_pts;

        } else {
            // Hitung ulang nilai akhir dengan nilai PAS baru
            $npas  = $nilai_baru;
            $akhir = $this->hitungAkhir($nhar, $npts, $npas);
            $predikat_akhir = $this->hitungPredikatByKkm($akhir, $kkmVal);

            // Update rapor_nilai_akhir (nilai PAS + nilai akhir + predikat)
            $this->db->where('id_nilai_akhir', $id_nilai);
            $rowAkhir = $this->db->get('rapor_nilai_akhir')->row();

            if ($rowAkhir) {
                $this->db->where('id_nilai_akhir', $id_nilai);
                $this->db->update('rapor_nilai_akhir', [
                    'nilai'    => $nilai_baru,   // PAS murni
                    'akhir'    => $akhir,         // nilai akhir rapor
                    'predikat' => $predikat_akhir,
                ]);
            } else {
                // Insert jika belum ada
                $this->db->insert('rapor_nilai_akhir', [
                    'id_nilai_akhir' => $id_nilai,
                    'id_siswa'       => $id_siswa,
                    'id_mapel'       => $id_mapel,
                    'id_kelas'       => $id_kelas,
                    'id_tp'          => $id_tp,
                    'id_smt'         => $id_smt,
                    'nilai'          => $nilai_baru,
                    'akhir'          => $akhir,
                    'predikat'       => $predikat_akhir,
                ]);
            }
            $status   = true;
            $predikat = $predikat_akhir;
        }

        $this->output_json([
            'status'         => $status,
            'predikat'       => $predikat,
            'nilai_baru'     => $nilai_baru,
            'nilai_akhir'    => $akhir,
            'predikat_akhir' => $this->hitungPredikatByKkm($akhir, $kkmVal),
            'message'        => $status ? 'Berhasil disimpan' : 'Gagal menyimpan'
        ]);
    }

    /**
     * AJAX: Konversi otomatis massal (Bulk)
     * Body: data_siswa (array of id_siswa & id_mapel dst), tipe (har|pts|pas|all), min, max
     */
    public function bulkKonversi() {
        $data_siswa = $this->input->post('data_siswa'); // array of objects
        $tipe       = $this->input->post('tipe', true);
        $min        = (float) $this->input->post('min', true);
        $max        = (float) $this->input->post('max', true);

        if (empty($data_siswa) || !is_array($data_siswa) || empty($tipe) || $min > $max) {
            $this->output_json(['status' => false, 'message' => 'Parameter tidak valid']);
            return;
        }

        $this->db->trans_start();

        $updated_count = 0;
        foreach ($data_siswa as $row) {
            $id_siswa = $row['id_siswa'];
            $id_mapel = $row['id_mapel'];
            $id_kelas = $row['id_kelas'];
            $id_tp    = $row['id_tp'];
            $id_smt   = $row['id_smt'];

            $id_nilai = $id_mapel . $id_kelas . $id_siswa . $id_tp . $id_smt;

            // Dapatkan nilai existing
            $existing = $this->rapor->getNilaiAkhirKelas($id_mapel, $id_kelas, $id_siswa, $id_tp, $id_smt);
            $nhar = $existing ? (float)($existing->nhar  ?? 0) : 0;
            $npts = $existing ? (float)($existing->npts  ?? 0) : 0;
            $npas = $existing ? (float)($existing->npas  ?? 0) : 0;

            // Dapatkan KKM spesifik
            $id_kkm = $id_mapel . $id_kelas . $id_tp . $id_smt . '1';
            $kkmObj = $this->rapor->getKkm($id_kkm);
            $kkmVal = $kkmObj ? $kkmObj->kkm : 70;

            if ($tipe === 'har' || $tipe === 'all') {
                $nhar = mt_rand($min * 10, $max * 10) / 10; // Mendukung 1 angka desimal
                $predikat_har = $this->hitungPredikatByKkm($nhar, $kkmVal);

                $peserta_har = [
                    'p_rata_rata' => $nhar,
                    'p_predikat'  => $predikat_har,
                    'k_rata_rata' => $nhar,
                    'k_predikat'  => $predikat_har,
                    'p1' => $nhar + 1, 'p2' => $nhar - 1, 'p3' => $nhar,
                    'k1' => $nhar + 1, 'k2' => $nhar - 1, 'k3' => $nhar,
                ];

                // 1. Cek apakah data sudah ada
                $cek_har = $this->db->get_where('rapor_nilai_harian', ['id_nilai_harian' => $id_nilai])->row();

                if ($cek_har) {
                    // 2a. Jika ada, Update
                    $this->db->where('id_nilai_harian', $id_nilai);
                    $this->db->update('rapor_nilai_harian', $peserta_har);
                } else {
                    // 2b. Jika belum ada, Insert
                    $peserta_har['id_nilai_harian'] = $id_nilai;
                    $peserta_har['id_siswa'] = $id_siswa;
                    $peserta_har['id_mapel'] = $id_mapel;
                    $peserta_har['id_kelas'] = $id_kelas;
                    $peserta_har['id_tp']    = $id_tp;
                    $peserta_har['id_smt']   = $id_smt;
                    $this->db->insert('rapor_nilai_harian', $peserta_har);
                }
            }

            if ($tipe === 'pts' || $tipe === 'all') {
                $npts = mt_rand($min * 10, $max * 10) / 10;
                $predikat_pts = $this->hitungPredikatByKkm($npts, $kkmVal);

                $peserta_pts = [
                    'nilai'    => $npts,
                    'predikat' => $predikat_pts,
                ];

                // 1. Cek apakah data sudah ada
                $cek_pts = $this->db->get_where('rapor_nilai_pts', ['id_nilai_pts' => $id_nilai])->row();

                if ($cek_pts) {
                    // 2a. Jika ada, Update
                    $this->db->where('id_nilai_pts', $id_nilai);
                    $this->db->update('rapor_nilai_pts', $peserta_pts);
                } else {
                    // 2b. Jika belum ada, Insert
                    $peserta_pts['id_nilai_pts'] = $id_nilai;
                    $peserta_pts['id_siswa']     = $id_siswa;
                    $peserta_pts['id_mapel']     = $id_mapel;
                    $peserta_pts['id_kelas']     = $id_kelas;
                    $peserta_pts['id_tp']        = $id_tp;
                    $peserta_pts['id_smt']       = $id_smt;
                    $this->db->insert('rapor_nilai_pts', $peserta_pts);
                }
            }

            if ($tipe === 'pas' || $tipe === 'all') {
                $npas = mt_rand($min * 10, $max * 10) / 10;
            }

            // Hitung ulang akhir (selalu dipanggil karena setidaknya salah satu terupdate)
            $akhir = $this->hitungAkhir($nhar, $npts, $npas);
            $predikat_akhir = $this->hitungPredikatByKkm($akhir, $kkmVal);

            // Update rapor_nilai_akhir
            $peserta_akhir = [
                'akhir'    => $akhir,
                'predikat' => $predikat_akhir,
            ];
            
            // khusus PAS, update 'nilai' murni juga
            if ($tipe === 'pas' || $tipe === 'all') {
                $peserta_akhir['nilai'] = $npas;
            }

            // 1. CEK DULU APAKAH DATA SUDAH ADA DI DATABASE
            $cek_akhir = $this->db->get_where('rapor_nilai_akhir', ['id_nilai_akhir' => $id_nilai])->row();

            if ($cek_akhir) {
                // 2a. JIKA ADA, LAKUKAN UPDATE
                $this->db->where('id_nilai_akhir', $id_nilai);
                $this->db->update('rapor_nilai_akhir', $peserta_akhir);
            } else {
                // 2b. JIKA BELUM ADA, LAKUKAN INSERT
                if ($tipe === 'pas' || $tipe === 'all') { 
                    $peserta_akhir['id_nilai_akhir'] = $id_nilai;
                    $peserta_akhir['id_siswa']       = $id_siswa;
                    $peserta_akhir['id_mapel']       = $id_mapel;
                    $peserta_akhir['id_kelas']       = $id_kelas;
                    $peserta_akhir['id_tp']          = $id_tp;
                    $peserta_akhir['id_smt']         = $id_smt;
                    
                    $this->db->insert('rapor_nilai_akhir', $peserta_akhir);
                }
            }

            $updated_count++;
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->output_json(['status' => false, 'message' => 'Query gagal']);
        } else {
            $this->output_json(['status' => true, 'message' => "$updated_count siswa berhasil dikonversi"]);
        }
    }

    /**
     * Hitung nilai akhir rapor dari 3 komponen
     * Bobot standar: Harian 40%, PTS 30%, PAS 30%
     */
    private function hitungAkhir($nhar, $npts, $npas) {
        // Jika salah satu kosong, rata-rata dari yang ada
        $komponen = [];
        $bobot    = [];

        if ($nhar > 0) { $komponen[] = $nhar * 0.4; $bobot[] = 0.4; }
        if ($npts > 0) { $komponen[] = $npts * 0.3; $bobot[] = 0.3; }
        if ($npas > 0) { $komponen[] = $npas * 0.3; $bobot[] = 0.3; }

        if (empty($komponen)) return 0;

        $total_bobot = array_sum($bobot);
        $total_nilai = array_sum($komponen);

        return round($total_nilai / $total_bobot, 2);
    }

    /**
     * Hitung Predikat Dinamis Berdasarkan KKM
     * Menggunakan standar perhitungan C = KKM, B dan A dihitung proporsional sisa nilai sampai 100
     */
    private function hitungPredikatByKkm($nilai, $kkmVal) {
        if (!$kkmVal) return 'C'; // Fallback aman
        
        $isi = (int) $kkmVal;
        $c = $isi;
        $csd = floor($isi + (100 - $isi) / 3);
        $b = $csd + 1;
        $bsd = floor($b + (100 - $b) / 2);
        $a = $bsd + 1;

        if ($nilai >= $a) return 'A';
        if ($nilai >= $b) return 'B';
        if ($nilai >= $c) return 'C';
        if ($nilai >= 0)  return 'D';
        return 'E';
    }
}
