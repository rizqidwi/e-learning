<?php
/**
 * Created by IntelliJ IDEA.
 * User: multazam
 * Date: 01/08/20
 * Time: 16:10
 */

class Rapor_model extends CI_Model {

    public function getKikdMapel($id, $id_tp, $id_smt) {
        $this->db->where('id_kikd', $id)->where('id_tp', $id_tp)->where('id_smt', $id_smt);
        return $this->db->get('rapor_kikd')->row();
    }

    public function getKikdMapelKelas($id_mapel, $id_kelas, $id_tp, $id_smt) {
        $this->db->where('id_mapel_kelas', $id_mapel.$id_kelas)
            //->where('id_kelas', $id_kelas)
            ->where('id_tp', $id_tp)
            ->where('id_smt', $id_smt);
        return $this->db->get('rapor_kikd')->result();
    }

    public function getKkm($id) {
        $this->db->where('id_kkm', $id);
        return $this->db->get('rapor_kkm')->row();
    }

    public function getArrKkm($ids) {
        $this->db->where_in('id_kkm', $ids);
        $result = $this->db->get('rapor_kkm')->result();
        $ret = [];
        if ($result) {
            foreach ($result as $key => $row) {
                $ret [$row->id_mapel] = $row;
            }
        }
        return $ret;
    }

    public function getRaporSetting($id_tp, $id_smt) {
        $this->db->where('id_tp', $id_tp)->where('id_smt', $id_smt);
        return $this->db->get('rapor_admin_setting')->row();
    }

    public function getDetailSiswa($id_kelas, $id_tp, $id_smt){
        $this->db->query('SET SQL_BIG_SELECTS=1');
        $this->db->select('a.*, b.*, c.*');
        $this->db->from('kelas_siswa a');
        $this->db->join('master_siswa b', 'a.id_siswa=b.id_siswa');
        $this->db->join('master_kelas c', 'a.id_kelas=c.id_kelas');

        $this->db->where("a.id_kelas", $id_kelas);
        $this->db->where("a.id_tp", $id_tp);
        $this->db->where("a.id_smt", $id_smt);
        $this->db->order_by('b.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function getDetailSiswaById($id_siswa, $id_tp, $id_smt){
        $this->db->query('SET SQL_BIG_SELECTS=1');
        $this->db->select('a.nama, a.nis, a.nisn, c.nama_kelas');
        $this->db->from('master_siswa a');
        $this->db->join('kelas_siswa b', 'a.id_siswa=b.id_siswa');
        $this->db->join('master_kelas c', 'b.id_kelas=c.id_kelas');

        $this->db->where("a.id_siswa", $id_siswa);
        $this->db->where("b.id_tp", $id_tp);
        $this->db->where("b.id_smt", $id_smt);
        $this->db->order_by('a.nama', 'ASC');
        return $this->db->get()->row();
    }

    public function cekNilaiHarianKelas($id_mapel, $id_kelas, $id_tp, $id_smt) {
        $this->db->select('p_rata_rata');
        $this->db->from('rapor_nilai_harian');
        $this->db->where('id_mapel', $id_mapel);
        $this->db->where('id_kelas', $id_kelas);
        $this->db->where('id_tp', $id_tp);
        $this->db->where('id_smt', $id_smt);
        $this->db->where('p_rata_rata !=', 'NULL');
        return $this->db->get()->num_rows();
    }

    public function getNilaiHarianKelas($id_mapel, $id_kelas, $id_siswa, $id_tp, $id_smt) {
        $this->db->select('*');
        $this->db->from('rapor_nilai_harian');
        $this->db->where('id_nilai_harian', $id_mapel.$id_kelas.$id_siswa.$id_tp.$id_smt);
        return $this->db->get()->row();
    }

    public function getAllNilaiHarianKelas($id_mapel, $id_kelas, $id_tp, $id_smt) {
        $this->db->select('*');
        $this->db->from('rapor_nilai_harian');
        $this->db->where('id_mapel', $id_mapel);
        $this->db->where('id_kelas', $id_kelas);
        $this->db->where('id_tp', $id_tp);
        $this->db->where('id_smt', $id_smt);
        $result = $this->db->get()->result();
        $ret = [];
        if ($result) {
            foreach ($result as $row) {
                $ret[$row->id_siswa] = $row;
            }
        }
        return $ret;

    }

    public function cekNilaiPtsKelas($id_mapel, $id_kelas, $id_tp, $id_smt) {
        $this->db->select('predikat');
        $this->db->from('rapor_nilai_pts');
        $this->db->where('id_mapel', $id_mapel);
        $this->db->where('id_kelas', $id_kelas);
        $this->db->where('id_tp', $id_tp);
        $this->db->where('id_smt', $id_smt);
        $this->db->where('predikat !=', 'NULL');
        return $this->db->get()->num_rows();
    }

    public function getIdNilaiPts($arr_id) {
        $this->db->select('id_nilai_pts');
        $this->db->from('rapor_nilai_pts');
        $this->db->where_in('id_nilai_pts', $arr_id);
        $result = $this->db->get()->result();
        $ret = [];
        if ($result) {
            foreach ($result as $key => $row) {
                $ret [$row->id_nilai_pts] = $row;
            }
        }
        return $ret;
    }

    public function getNilaiPtsKelas($id_mapel, $id_kelas, $id_siswa, $id_tp, $id_smt) {
        $this->db->select('*');
        $this->db->from('rapor_nilai_pts');
        $this->db->where('id_nilai_pts', $id_mapel.$id_kelas.$id_siswa.$id_tp.$id_smt);
        return $this->db->get()->row();
    }

    public function getAllNilaiPtsKelas($id_mapel, $id_kelas, $id_tp, $id_smt) {
        $this->db->select('*');
        $this->db->from('rapor_nilai_pts');
        $this->db->where('id_mapel', $id_mapel);
        $this->db->where('id_kelas', $id_kelas);
        $this->db->where('id_tp', $id_tp);
        $this->db->where('id_smt', $id_smt);
        $result = $this->db->get()->result();
        $ret = [];
        if ($result) {
            foreach ($result as $row) {
                $ret[$row->id_siswa] = $row;
            }
        }
        return $ret;
    }

    public function getEkstraKelas($id_mapel, $id_siswa, $id_tp, $id_smt) {
        $this->db->select('nilai, predikat, deskripsi');
        $this->db->from('rapor_nilai_ekstra');
        $this->db->where('id_ekstra', $id_mapel);
        $this->db->where('id_siswa', $id_siswa);
        $this->db->where('id_tp', $id_tp);
        $this->db->where('id_smt', $id_smt);
        return $this->db->get()->row();
    }

    public function cekNilaiEkstraKelas($id_mapel, $id_kelas, $id_tp, $id_smt) {
        $this->db->select('id_nilai_ekstra');
        $this->db->from('rapor_nilai_ekstra');
        $this->db->where('id_ekstra', $id_mapel);
        $this->db->where('id_kelas', $id_kelas);
        $this->db->where('id_tp', $id_tp);
        $this->db->where('id_smt', $id_smt);
        return $this->db->get()->num_rows();
    }

    public function getNilaiEkstraKelas($id_ekstra, $id_kelas, $id_siswa, $id_tp, $id_smt) {
        $this->db->select('*');
        $this->db->from('rapor_nilai_ekstra');
        $this->db->where('id_nilai_ekstra', $id_ekstra.$id_kelas.$id_siswa.$id_tp.$id_smt);
        return $this->db->get()->row();
    }

    public function getAllNilaiEkstraKelas($id_ekstra, $id_kelas, $id_tp, $id_smt) {
        $this->db->select('*');
        $this->db->from('rapor_nilai_ekstra');
        $this->db->where('id_ekstra', $id_ekstra);
        $this->db->where('id_kelas', $id_kelas);
        $this->db->where('id_tp', $id_tp);
        $this->db->where('id_smt', $id_smt);
        $result = $this->db->get()->result();
        $ret = [];
        if ($result) {
            foreach ($result as $row) {
                $ret[$row->id_siswa] = $row;
            }
        }
        return $ret;
    }

    public function cekNilaiAkhirKelas($id_mapel, $id_kelas, $id_tp, $id_smt) {
        $this->db->select('id_nilai_akhir');
        $this->db->from('rapor_nilai_akhir');
        $this->db->where('id_mapel', $id_mapel);
        $this->db->where('id_kelas', $id_kelas);
        $this->db->where('id_tp', $id_tp);
        $this->db->where('id_smt', $id_smt);
        return $this->db->get()->num_rows();
    }

    private function _emptyNilaiAkhirRow($id_siswa) {
        return (object)[
            'id_siswa' => $id_siswa,
            'nhar' => '',
            'p_deskripsi' => '',
            'k_rata_rata' => '',
            'k_predikat' => '',
            'k_deskripsi' => '',
            'npts' => '',
            'npas' => '',
            'predikat' => '',
        ];
    }

    public function getNilaiAkhirKelas($id_mapel, $id_kelas, $id_siswa, $id_tp, $id_smt) {
        $id_nilai = $id_mapel.$id_kelas.$id_siswa.$id_tp.$id_smt;
        $har = $this->db->select('p_rata_rata, p_deskripsi, k_rata_rata, k_predikat, k_deskripsi')
            ->get_where('rapor_nilai_harian', ['id_nilai_harian' => $id_nilai])
            ->row();
        $pts = $this->db->select('nilai')
            ->get_where('rapor_nilai_pts', ['id_nilai_pts' => $id_nilai])
            ->row();
        $pas = $this->db->select('nilai, predikat')
            ->get_where('rapor_nilai_akhir', ['id_nilai_akhir' => $id_nilai])
            ->row();

        if ($har == null && $pts == null && $pas == null) {
            return null;
        }

        return (object)[
            'nhar' => $har ? ($har->p_rata_rata ?? '') : '',
            'p_deskripsi' => $har ? ($har->p_deskripsi ?? '') : '',
            'k_rata_rata' => $har ? ($har->k_rata_rata ?? '') : '',
            'k_predikat' => $har ? ($har->k_predikat ?? '') : '',
            'k_deskripsi' => $har ? ($har->k_deskripsi ?? '') : '',
            'npts' => $pts ? ($pts->nilai ?? '') : '',
            'npas' => $pas ? ($pas->nilai ?? '') : '',
            'predikat' => $pas ? ($pas->predikat ?? '') : '',
        ];
    }

    public function getAllNilaiAkhirKelas($id_mapel, $id_kelas, $id_tp, $id_smt) {
        $where = [
            'id_mapel' => $id_mapel,
            'id_kelas' => $id_kelas,
            'id_tp' => $id_tp,
            'id_smt' => $id_smt,
        ];
        $harians = $this->db->select('id_siswa, p_rata_rata, p_deskripsi, k_rata_rata, k_predikat, k_deskripsi')
            ->get_where('rapor_nilai_harian', $where)->result();
        $ptss = $this->db->select('id_siswa, nilai')
            ->get_where('rapor_nilai_pts', $where)->result();
        $pass = $this->db->select('id_siswa, nilai, predikat')
            ->get_where('rapor_nilai_akhir', $where)->result();

        $ret = [];
        foreach ($harians as $row) {
            if (!isset($ret[$row->id_siswa])) {
                $ret[$row->id_siswa] = $this->_emptyNilaiAkhirRow($row->id_siswa);
            }
            $ret[$row->id_siswa]->nhar = $row->p_rata_rata ?? '';
            $ret[$row->id_siswa]->p_deskripsi = $row->p_deskripsi ?? '';
            $ret[$row->id_siswa]->k_rata_rata = $row->k_rata_rata ?? '';
            $ret[$row->id_siswa]->k_predikat = $row->k_predikat ?? '';
            $ret[$row->id_siswa]->k_deskripsi = $row->k_deskripsi ?? '';
        }
        foreach ($ptss as $row) {
            if (!isset($ret[$row->id_siswa])) {
                $ret[$row->id_siswa] = $this->_emptyNilaiAkhirRow($row->id_siswa);
            }
            $ret[$row->id_siswa]->npts = $row->nilai ?? '';
        }
        foreach ($pass as $row) {
            if (!isset($ret[$row->id_siswa])) {
                $ret[$row->id_siswa] = $this->_emptyNilaiAkhirRow($row->id_siswa);
            }
            $ret[$row->id_siswa]->npas = $row->nilai ?? '';
            $ret[$row->id_siswa]->predikat = $row->predikat ?? '';
        }
        return $ret;
    }

    public function getNilaiAkhirByMapel($id_mapel, $id_kelas, $id_tp, $id_smt) {
        return array_values($this->getAllNilaiAkhirKelas($id_mapel, $id_kelas, $id_tp, $id_smt));
    }

    public function getDeskripsiSikap($kelas, $id_tp, $id_smt) {
        $this->db->where('id_kelas', $kelas)->where('id_tp', $id_tp)->where('id_smt', $id_smt);
        return $this->db->get('rapor_data_sikap')->result();
    }

    public function getAllDeskripsiSikap($kelas) {
        $this->db->where('id_kelas', $kelas);
        return $this->db->get('rapor_data_sikap')->result();
    }

    public function getDeskripsiSikapByJenis($kelas, $jenis, $id_tp, $id_smt) {
        $this->db->select('*');
        $this->db->from('rapor_data_sikap');
        $this->db->where('id_kelas', $kelas);
        $this->db->where('jenis', $jenis);
        $this->db->where('id_tp', $id_tp);
        $this->db->where('id_smt', $id_smt);
        return $this->db->get()->result();
    }

    public function getNilaiSikapKelas($id_kelas, $id_siswa, $id_tp, $id_smt, $jenis) {
        $this->db->select('*');
        $this->db->from('rapor_nilai_sikap');
        $this->db->where('id_nilai_sikap', $id_kelas.$id_siswa.$id_tp.$id_smt.$jenis);
        return $this->db->get()->row();
    }

    public function getAllNilaiSikapKelas($id_kelas) {
        $this->db->select('*');
        $this->db->from('rapor_nilai_sikap');
        $this->db->where('id_kelas', $id_kelas);
        return $this->db->get()->result();
    }

    public function getNilaiSikapByJenis($id_kelas, $jenis, $id_tp, $id_smt) {
        $this->db->select('*');
        $this->db->from('rapor_nilai_sikap');
        $this->db->where('id_kelas', $id_kelas);
        $this->db->where('jenis', $jenis);
        $this->db->where('id_tp', $id_tp);
        $this->db->where('id_smt', $id_smt);
        return $this->db->get()->result();
    }

    public function getNilaiSikapByKelas($id_kelas, $id_tp, $id_smt) {
        $this->db->select('*');
        $this->db->from('rapor_nilai_sikap');
        $this->db->where('id_kelas', $id_kelas);
        $this->db->where('id_tp', $id_tp);
        $this->db->where('id_smt', $id_smt);
        return $this->db->get()->result();
    }

    public function getNilaiSikapBySiswa($id_siswa, $id_tp, $id_smt) {
        $this->db->select('*');
        $this->db->from('rapor_nilai_sikap');
        $this->db->where('id_siswa', $id_siswa);
        $this->db->where('id_tp', $id_tp);
        $this->db->where('id_smt', $id_smt);
        return $this->db->get()->result();
    }

    public function getDeskripsiCatatanByJenis($kelas, $jenis, $id_tp, $id_smt) {
        $this->db->where('jenis', $jenis)->where("id_kelas", $kelas)
            ->where('id_tp', $id_tp)->where('id_smt', $id_smt);
        return $this->db->get('rapor_data_catatan')->result();
    }

    public function getCatatanKelas($id_kelas, $id_siswa, $id_tp, $id_smt) {
        $this->db->select('*');
        $this->db->from('rapor_catatan_wali');
        $this->db->where('id_catatan_wali', $id_kelas.$id_siswa.$id_tp.$id_smt);
        return $this->db->get()->row();
    }

    public function getAllCatatanKelas($id_kelas) {
        $this->db->select('*');
        $this->db->from('rapor_catatan_wali');
        $this->db->where('id_kelas', $id_kelas);
        return $this->db->get()->result();
    }

    public function getRankingKelas($id_kelas, $id_siswa, $id_tp, $id_smt) {
        $this->db->select('*');
        $this->db->from('rapor_prestasi');
        $this->db->where('id_ranking', $id_kelas.$id_siswa.$id_tp.$id_smt);
        return $this->db->get()->row();
    }

    public function getAllRankingKelas($id_kelas) {
        $this->db->select('*');
        $this->db->from('rapor_prestasi');
        $this->db->where('id_kelas', $id_kelas);
        return $this->db->get()->result();
    }

    public function getAllDeskripsiFisikKelas() {
        $result = $this->db->get('rapor_data_fisik')->result();
        $ret = [];
        if ($result) {
            foreach ($result as $key => $row) {
                $ret [$row->id_kelas][$row->id_tp][$row->id_smt] = $row;
            }
        }
        return $ret;

    }

    public function getAllRaporFisik() {
        $result = $this->db->get('rapor_fisik')->result();
        $ret = [];
        if ($result) {
            foreach ($result as $key => $row) {
                $ret [$row->id_siswa][$row->id_tp][$row->id_smt] = $row;
            }
        }
        return $ret;
    }

    public function getDeskripsiFisikKelas($kelas, $id_tp, $id_smt) {
        $this->db->where("id_fisik", $kelas)->where('id_tp', $id_tp)->where('id_smt', $id_smt);
        return $this->db->get('rapor_data_fisik')->row();
    }

    public function getFisikKelas($id_kelas, $id_siswa, $id_tp, $id_smt) {
        $this->db->select('*');
        $this->db->from('rapor_fisik');
        $this->db->where('id_fisik', $id_kelas.$id_siswa.$id_tp.$id_smt);
        return $this->db->get()->row();
    }

    public function getAllFisikKelas($id_kelas) {
        $this->db->select('*');
        $this->db->from('rapor_fisik');
        $this->db->where('id_kelas', $id_kelas);
        return $this->db->get()->result();
    }

    public function getJmlNilaiMapelHarianSiswa($id_mapel, $id_siswa, $id_tp, $id_smt) {
        $this->db->select('p_rata_rata, k_rata_rata, jml');
        $this->db->from('rapor_nilai_harian');
        $this->db->where('id_mapel', $id_mapel);
        $this->db->where('id_siswa', $id_siswa);
        $this->db->where('id_tp', $id_tp);
        $this->db->where('id_smt', $id_smt);
        return $this->db->get()->row();
    }

    public function getNilaiMapelHarianSiswa($id_mapel, $id_siswa, $id_tp, $id_smt) {
        $this->db->select('p1,p2,p3,p4,p5,k1,k2,k3,k4,k5');
        $this->db->from('rapor_nilai_harian');
        $this->db->where('id_mapel', $id_mapel);
        $this->db->where('id_siswa', $id_siswa);
        $this->db->where('id_tp', $id_tp);
        $this->db->where('id_smt', $id_smt);
        return $this->db->get()->row();
    }

    public function getArrNilaiMapelHarianSiswa($ids_mapel, $ids_siswa, $id_tp, $id_smt) {
        $this->db->select('p1,p2,p3,p4,p5,k1,k2,k3,k4,k5,id_mapel,id_siswa');
        $this->db->from('rapor_nilai_harian');
        $this->db->where_in('id_mapel', $ids_mapel);
        $this->db->where_in('id_siswa', $ids_siswa);
        $this->db->where('id_tp', $id_tp);
        $this->db->where('id_smt', $id_smt);
        $nilais = $this->db->get()->result();

        $rest = [];
        foreach ($nilais as $nilai) {
            $rest[$nilai->id_siswa][$nilai->id_mapel] = $nilai;
        }
        return $rest;
    }

    public function getNilaiMapelPtsSiswa($id_mapel, $id_siswa, $id_tp, $id_smt) {
        $this->db->select('nilai');
        $this->db->from('rapor_nilai_pts');
        $this->db->where('id_mapel', $id_mapel);
        $this->db->where('id_siswa', $id_siswa);
        $this->db->where('id_tp', $id_tp);
        $this->db->where('id_smt', $id_smt);
        return $this->db->get()->row();
    }

    public function getArrNilaiMapelPtsSiswa($ids_mapel, $ids_siswa, $id_tp, $id_smt) {
        $this->db->select('nilai, id_mapel, id_siswa');
        $this->db->from('rapor_nilai_pts');
        $this->db->where_in('id_mapel', $ids_mapel);
        $this->db->where_in('id_siswa', $ids_siswa);
        $this->db->where('id_tp', $id_tp);
        $this->db->where('id_smt', $id_smt);
        $nilais = $this->db->get()->result();

        $rest = [];
        foreach ($nilais as $nilai) {
            $rest[$nilai->id_siswa][$nilai->id_mapel] = $nilai;
        }
        return $rest;
    }

    public function getNilaiMapelPasSiswa($id_mapel, $id_siswa, $id_tp, $id_smt) {
        $this->db->select('nilai,akhir');
        $this->db->from('rapor_nilai_akhir');
        $this->db->where('id_mapel', $id_mapel);
        $this->db->where('id_siswa', $id_siswa);
        $this->db->where('id_tp', $id_tp);
        $this->db->where('id_smt', $id_smt);
        return $this->db->get()->row();
    }

    public function getNilaiRapor($id_mapel, $id_kelas, $id_siswa, $id_tp, $id_smt) {
        $this->db->select('a.p_rata_rata, a.p_deskripsi, a.k_rata_rata, a.k_predikat, a.k_deskripsi, b.nilai as nilai_pas, b.akhir as nilai, b.predikat');
        $this->db->from('rapor_nilai_harian a');
        $this->db->join('rapor_nilai_akhir b', 'b.id_nilai_akhir=a.id_nilai_harian', 'left');

        $this->db->where('a.id_nilai_harian', $id_mapel.$id_kelas.$id_siswa.$id_tp.$id_smt);
        return $this->db->get()->row_array();
    }

    public function getNilaiMapelByKelas($id_mapel, $id_kelas, $id_tp, $id_smt) {
        $this->db->select('a.p_rata_rata, a.p_deskripsi, a.k_rata_rata, a.k_predikat, a.k_deskripsi, b.nilai as nilai_pas, b.akhir as nilai, b.predikat');
        $this->db->from('rapor_nilai_harian a');
        $this->db->join('rapor_nilai_akhir b', 'b.id_nilai_akhir=a.id_nilai_harian', 'left');

        $this->db->where('a.id_mapel', $id_mapel);
        $this->db->where('a.id_kelas', $id_kelas);
        $this->db->where('a.id_tp', $id_tp);
        $this->db->where('a.id_smt', $id_smt);
        return $this->db->get()->result();
    }

    public function getNilaiRaporByKelas($id_kelas, $id_tp, $id_smt) {
        $this->db->select('a.id_nilai_harian, a.id_siswa, a.id_mapel, a.p_rata_rata, a.p_deskripsi, a.k_rata_rata, a.k_predikat, a.k_deskripsi, b.nilai as nilai_pas, b.akhir as nilai, b.predikat');
        $this->db->from('rapor_nilai_harian a');
        $this->db->join('rapor_nilai_akhir b', 'b.id_nilai_akhir=a.id_nilai_harian', 'left');

        $this->db->where('a.id_kelas', $id_kelas);
        $this->db->where('a.id_tp', $id_tp);
        $this->db->where('a.id_smt', $id_smt);
        return $this->db->get()->result();
    }

    public function getPrestasiByKelas($id_kelas, $id_tp, $id_smt) {
        $this->db->select('id_siswa, ranking, deskripsi as rank_deskripsi, p1, p1_desk, p2, p2_desk, p3, p3_desk');
        $this->db->from('rapor_prestasi');
        $this->db->where('id_kelas', $id_kelas);
        $this->db->where('id_tp', $id_tp);
        $this->db->where('id_smt', $id_smt);
        $ranks = $this->db->get()->result();

        $rest = [];
        foreach ($ranks as $rank) {
            $rest[$rank->id_siswa] = $rank;
        }
        return $rest;
    }

    public function getCatatanWaliByKelas($id_kelas, $id_tp, $id_smt) {
        $this->db->select('id_siswa, nilai, deskripsi as saran');
        $this->db->from('rapor_catatan_wali');
        $this->db->where('id_kelas', $id_kelas);
        $this->db->where('id_tp', $id_tp);
        $this->db->where('id_smt', $id_smt);
        $desks = $this->db->get()->result();

        $rest = [];
        foreach ($desks as $desk) {
            $rest[$desk->id_siswa] = $desk;
        }
        return $rest;

    }

    public function getRaporDeskripsi($id_kelas, $id_siswa, $id_tp, $id_smt) {
        $this->db->select('b.ranking, b.deskripsi as rank_deskripsi, b.p1, b.p1_desk, b.p2, b.p2_desk, b.p3, b.p3_desk,'.
            ' c.nilai, c.deskripsi as saran');
        $this->db->from('rapor_prestasi b');
        $this->db->join('rapor_catatan_wali c', 'c.id_catatan_wali=b.id_ranking', 'left');

        $this->db->where('b.id_ranking', $id_kelas.$id_siswa.$id_tp.$id_smt);
        return $this->db->get()->row();
    }

    public function getDummyDeskripsiSpiritual() {
        return [
            'berdoa sebelum dan sesudah melakukan kegiatan',
            'menjalankan ibadah sesuai dengan agamanya',
            'memberi salam pada saat awal dan akhir kegiatan',
            'bersyukur atas nikmat dan karunia Tuhan Yang Maha Esa',
            'mensyukuri kemampuan manusia dalam mengendalikan diri',
            'bersyukur ketika berhasil mengerjakan sesuatu',
            'berserah diri (tawakal) kepada Tuhan setelah berikhtiar atau melakukan usaha',
            'memelihara hubungan baik dengan sesama umat',
            'bersyukur sebagai bangsa Indonesia',
            'menghormati orang lain yang menjalankan ibadah sesuai dengan agamanya'];
    }

    public function getDummyDeskripsiSosial() {
        return [
            'jujur', 'disiplin', 'tanggung jawab', 'santun', 'percaya diri', 'peduli',
            'toleransi', 'gotong royong', 'rajin', 'tidak mudah menyerah'];
    }

    public function getDummyDeskripsiAbsensi() {
        return [
            'Kehadiran cukup baik namun perlu ditingkatkan.',
            'Usahakan hadir setiap hari.',
            'Jangan terlalu banyak alpa, diharapkan selalu hadir ke sekolah',
            'Kehadiranmu sangat jarang sekali'
        ];
    }

    public function getDummyDeskripsiCatatan() {
        return [
            'Selalu berusaha untuk mematuhi tata tertib sekolah dan patuh terhadap Guru.',
            'Selalu berusaha untuk mandiri dan tepat waktu dalam mengerjakan tugas.',
            'Mempunyai kemampuan dan motivasi yang tinggi untuk menggunakan waktu secara efisien.',
            'Diharapkan merubah penampilannya menjadi lebih rapi, seperti tentang potong rambut dan cara berpakaian.',
            'Masih perlu memperbanyak teman bergaul dan teman diskusi, kurangi aktifitas menyendiri.',
            'Diharapkan dapat meningkatkan komitmennya untuk lebih serius saat mengerjakan tugas dan tidak mudah menyerah.'];
    }

    public function getDummyDeskripsiRanking() {
        return [
            'Prestasinya sangat baik, perlu dipertahankan.',
            'Prestasi baik, perlu dipertahankan dan dtingkatkan.',
            'Prestasi cukup, perlu ditingkatkan belajar dan berdoa.',
            'Perlu ditingkatkan belajarnya, jangan lupa berdoa.',
            'Perlu dimaksimalkan belajarnya, usaha keras dan berdoa.',
            'Perlu usaha keras, maksimalkan belajarnya, lebih giat berdoa dan beribadah.'];
    }

    public function getDummyDeskripsiFisik($jenis) {
        //jenis: 1=pendengaran, 2=penglihatan, 3=gigi, 4=lain-lain
        if ($jenis == '1') return ['Baik', 'Kurang peka', 'Telinga perlu dibersihkan', ''];
        elseif ($jenis == '2') return ['Baik', 'Sering berair', 'Kurang jelas jika melihat jarak jauh', ''];
        elseif ($jenis == '3') return ['Baik, nampak putih dan bersih', 'Terdapat gigi yang gigis', 'Kebersihan gigi kurang terjaga', 'Ada gigi yang mau tanggal',];
        else return ['Tubuh sehat dan kuat', 'Mudah kecapekan', 'Kebersihan badan kurang terjaga', ''
        ];
    }

    public function getKenaikanSiswa($id_kelas, $id_tp, $id_smt, $level = null){
        $this->db->query('SET SQL_BIG_SELECTS=1');
        $this->db->select('a.*, b.nama, b.nis, b.nisn, b.username, c.id_kelas, c.nama_kelas, c.level_id, d.naik');
        $this->db->from('kelas_siswa a');
        $this->db->join('master_siswa b', 'a.id_siswa=b.id_siswa', 'left');
        $this->db->join('master_kelas c', 'a.id_kelas=c.id_kelas', 'left');
        $this->db->join('rapor_naik d', 'a.id_siswa=d.id_siswa AND a.id_tp=d.id_tp AND a.id_smt=d.id_smt', 'left');

        if ($level!=null) {
            $this->db->where("c.level_id", $level);
        }
        if ($id_kelas!=null) {
            $this->db->where("a.id_kelas", $id_kelas);
        }
        $this->db->where("a.id_tp", $id_tp);
        $this->db->where("a.id_smt", $id_smt);
        return $this->db->get()->result();
    }

    public function getSiswaLulus($id_tp, $id_smt, $level){
        $this->db->query('SET SQL_BIG_SELECTS=1');
        $this->db->select('b.*, c.nama_kelas as kelas_akhir, d.naik');
        $this->db->from('kelas_siswa a');
        $this->db->join('master_siswa b', 'a.id_siswa=b.id_siswa', 'left');
        $this->db->join('master_kelas c', 'a.id_kelas=c.id_kelas', 'left');
        $this->db->join('rapor_naik d', 'a.id_siswa=d.id_siswa AND a.id_tp=d.id_tp AND a.id_smt=d.id_smt', 'left');

        $this->db->where("c.level_id", $level);
        $this->db->where("a.id_tp", $id_tp);
        $this->db->where("a.id_smt", $id_smt);
        //$this->db->where("d.naik !=",  0);
        return $this->db->get()->result();
    }

    public function getJumlahLulus($id_tp, $id_smt, $level) {
        //$query = $this->db->query('SELECT * FROM my_table');
        //echo $query->num_rows();
        $this->db->query('SET SQL_BIG_SELECTS=1');
        $this->db->select('a.*, b.nama, b.nis, b.nisn, b.username, c.id_kelas, c.nama_kelas, c.level_id, d.naik');
        $this->db->from('kelas_siswa a');
        $this->db->join('master_kelas c', 'a.id_kelas=c.id_kelas', 'left');
        $this->db->join('rapor_naik d', 'a.id_siswa=d.id_siswa AND a.id_tp=d.id_tp AND a.id_smt=d.id_smt', 'left');
        $this->db->where("c.level_id", $level);
        $this->db->where("a.id_tp", $id_tp);
        $this->db->where("a.id_smt", $id_smt);
        return $this->db->count_all_results();
    }

    public function getKenaikanRapor($id_kelas, $id_tp, $id_smt){
        $this->db->select('a.id_kelas, a.id_siswa, d.naik');
        $this->db->from('kelas_siswa a');
        $this->db->join('rapor_naik d', 'a.id_siswa=d.id_siswa AND a.id_tp=d.id_tp AND a.id_smt=d.id_smt', 'left');

        $this->db->where("a.id_kelas", $id_kelas);
        $this->db->where("a.id_tp", $id_tp);
        $this->db->where("a.id_smt", $id_smt);
        $ress = $this->db->get()->result();
        $ret = [];
        foreach ($ress as $res) {
            $ret[$res->id_siswa] = $res->naik;
        }
        return $ret;
    }

    public function getAllRaporSetting() {
        $result = $this->db->get('rapor_admin_setting')->result();
        $ret = [];
        if ($result) {
            foreach ($result as $key => $row) {
                $ret [$row->id_tp][$row->id_smt] = $row;
            }
        }
        return $ret;
    }

    public function getAllKkm() {
        $result = $this->db->get('rapor_kkm')->result();
        $ret = [];
        foreach ($result as $res) {
            $ret[$res->id_tp][$res->id_smt][$res->id_kelas][$res->jenis][$res->id_mapel] = $res;
        }
        return $ret;
    }

    public function getAllKkmRaporAkhir($kelas, $id_tp, $id_smt) {
        $this->db->where('id_kelas', $kelas)->where('id_tp', $id_tp)->where('id_smt', $id_smt);
        $result = $this->db->get('rapor_kkm')->result();
        $ret = [];
        foreach ($result as $res) {
            $ret[$res->jenis][$res->id_mapel] = $res;
        }
        return $ret;
    }

    public function getAllNilaiAkhir() {
        $this->db->query('SET SQL_BIG_SELECTS=1');
        $this->db->select('a.id_tp, a.id_smt, a.id_siswa, a.p_rata_rata as nhar, a.p_deskripsi, a.k_rata_rata,'.
            ' a.k_predikat, a.k_deskripsi, b.nilai as npts, c.nilai as npas, c.predikat');
        $this->db->from('rapor_nilai_harian a');
        $this->db->join('rapor_nilai_pts b', 'b.id_nilai_pts=a.id_nilai_harian', 'left');
        $this->db->join('rapor_nilai_akhir c', 'c.id_nilai_akhir=a.id_nilai_harian', 'left');
        $result = $this->db->get()->result();

        $ret = [];
        foreach ($result as $res) {
            $ret[$res->id_tp][$res->id_smt][$res->id_siswa] = $res;
        }
        return $ret;
    }

    public function getDistinctTahunBukuNilai() {
        $this->db->select('tp');
        $this->db->distinct();
        $result = $this->db->get('buku_nilai')->result();
        $ret = [];
        foreach ($result as $row) {
            $ret[$row->tp] = $row->tp;
        }
        return $ret;
    }

    public function getDistinctSmtBukuNilai() {
        $this->db->select('smt');
        $this->db->distinct();
        $result = $this->db->get('buku_nilai')->result();
        $ret = [];
        foreach ($result as $row) {
            $ret[$row->smt] = $row->smt;
        }
        return $ret;
    }

    public function getDistinctKelasBukuNilai() {
        $this->db->select('kelas');
        $this->db->distinct();
        $result = $this->db->get('buku_nilai')->result();
        $ret = [];
        foreach ($result as $row) {
            $ret[$row->kelas] = $row->kelas;
        }
        return $ret;
    }

    public function getFisikBySiswa($id_siswa) {
        $this->db->select('tp, fisik');
        $this->db->from('buku_nilai');
        $this->db->where('id_siswa', $id_siswa);
        $result = $this->db->get()->result();
        $ret = [];
        if ($result) {
            foreach ($result as $key => $row) {
                $ret[$row->tp] = $row;
            }
        }
        return $ret;
    }

    public function getDataKumpulanRapor($kelas=null, $tp=null, $smt=null) {
        $this->db->select('*');
        $this->db->from('buku_nilai a');
        $this->db->join('master_siswa b', 'a.id_siswa=b.id_siswa');
        if ($tp != null) $this->db->where('a.tp', $tp);
        if ($smt != null) $this->db->where('a.smt', $smt);
        if ($kelas != null) $this->db->where('a.kelas', $kelas);
        $result = $this->db->get()->result();
        $ret = [];
        if ($result) {
            foreach ($result as $key => $row) {
                $ret[$row->id_siswa] = $row;
            }
        }
        return $ret;
    }

    public function deleteNilaiRapor() {
        $this->db->empty_table('rapor_nilai_harian');
        $this->db->empty_table('rapor_nilai_akhir');
        $this->db->empty_table('rapor_naik');
        $this->db->empty_table('rapor_nilai_pts');
        $this->db->empty_table('rapor_prestasi');
        $this->db->empty_table('rapor_catatan_wali');
        $this->db->empty_table('rapor_fisik');
        $this->db->empty_table('rapor_nilai_ekstra');
        $this->db->empty_table('rapor_nilai_sikap');
    }

    public function getAllNilaiRapor($ids_siswa = null) {
        $this->db->query('SET SQL_BIG_SELECTS=1');
        $this->db->select('a.id_tp, a.id_smt, a.id_mapel, a.id_siswa, a.p_rata_rata, a.p_predikat, a.p_deskripsi,'.
            ' a.k_rata_rata, a.k_predikat, a.k_deskripsi,'.
            ' b.nilai as nilai_pas, b.akhir as nilai_rapor, b.predikat as rapor_predikat,'.
            ' c.*, d.*, e. nama, e.uid, f.naik,'.
            ' g.nilai as nilai_pts, g.predikat as pts_predikat,'.
            ' h. id_kelas, h.nama_kelas, h.level_id, i.nama_jurusan, k.nama_guru,'.
            ' l.ranking, l.deskripsi as rank_deskripsi, l.p1, l.p1_desk, l.p2, l.p2_desk, l.p3, l.p3_desk,'.
            ' m.nilai as absen, m.deskripsi as saran, n.kondisi, n.tinggi, n.berat, p.kode as mapel');
        $this->db->from('rapor_nilai_harian a');
        $this->db->join('rapor_nilai_akhir b', 'b.id_nilai_akhir=a.id_nilai_harian', 'left');
        $this->db->join('master_tp c', 'c.id_tp=a.id_tp', 'left');
        $this->db->join('master_smt d', 'd.id_smt=a.id_smt', 'left');
        $this->db->join('master_siswa e', 'e.id_siswa=a.id_siswa', 'left');
        $this->db->join('rapor_naik f', 'a.id_siswa=f.id_siswa AND a.id_tp=f.id_tp AND a.id_smt=f.id_smt', 'left');
        $this->db->join('rapor_nilai_pts g', 'g.id_nilai_pts=a.id_nilai_harian', 'left');

        $this->db->join('master_kelas h', 'a.id_kelas=h.id_kelas AND a.id_tp=h.id_tp AND a.id_smt=h.id_smt', 'left');
        $this->db->join('master_jurusan i', 'h.jurusan_id=i.id_jurusan', 'left');
        $this->db->join('jabatan_guru j', 'a.id_kelas=j.id_kelas AND a.id_tp=j.id_tp AND a.id_smt=j.id_smt', 'left');
        $this->db->join('master_guru k', 'j.id_guru=k.id_guru', 'left');

        $this->db->join('rapor_prestasi l', 'a.id_siswa=l.id_siswa AND a.id_tp=l.id_tp AND a.id_smt=l.id_smt', 'left');
        $this->db->join('rapor_catatan_wali m', 'a.id_siswa=m.id_siswa AND a.id_tp=m.id_tp AND a.id_smt=m.id_smt', 'left');
        $this->db->join('rapor_fisik n', 'a.id_siswa=n.id_siswa AND a.id_tp=n.id_tp AND a.id_smt=n.id_smt', 'left');

        $this->db->join('master_mapel p', 'a.id_mapel=p.id_mapel', 'left');

        if ($ids_siswa != null) {
            $this->db->where_in('a.id_siswa', $ids_siswa);
        }
        return $this->db->get()->result();
    }

    public function getAllEkstra() {
        $this->db->select('*');
        $this->db->from('kelas_ekstra');
        $result = $this->db->get()->result();
        $ret = [];
        if ($result) {
            foreach ($result as $key => $row) {
                $ret[$row->id_tp][$row->id_smt][$row->id_kelas] = unserialize($row->ekstra ?? '');
            }
        }
        return $ret;
    }

    public function getAllNilaiEkstra($ids_siswa = null) {
        $this->db->select('a.*, b.nama_ekstra, b.kode_ekstra');
        $this->db->from('rapor_nilai_ekstra a');
        $this->db->join('master_ekstra b', 'a.id_ekstra=b.id_ekstra', 'left');
        if ($ids_siswa != null) {
            $this->db->where_in('a.id_siswa', $ids_siswa);
        }
        $result = $this->db->get()->result();
        $ret = [];
        foreach ($result as $res) {
            $ret[$res->id_tp][$res->id_smt][$res->id_siswa][] = $res;
        }
        return $ret;
    }

    public function getAllNilaiSikap($ids_siswa = null) {
        $this->db->select('*');
        $this->db->from('rapor_nilai_sikap');
        if ($ids_siswa != null) {
            $this->db->where_in('id_siswa', $ids_siswa);
        }
        $result = $this->db->get()->result();
        $ret = [];
        foreach ($result as $res) {
            $ret[$res->id_tp][$res->id_smt][$res->id_siswa][$res->jenis] = $res;
        }
        return $ret;
    }

    public function getAllFisik($ids_siswa = null) {
        $this->db->select('id_tp, id_smt, id_siswa, kondisi, tinggi, berat');
        $this->db->from('rapor_fisik');
        if ($ids_siswa != null) {
            $this->db->where_in('id_siswa', $ids_siswa);
        }
        $result = $this->db->get()->result();
        $ret = [];
        foreach ($result as $res) {
            $ret[$res->id_siswa][$res->id_tp][$res->id_smt] = $res;
        }
        return $ret;
    }

    function exists($uid, $tp, $smt, $kelas){
        $this->db
            ->where('uid', $uid)
            ->where('tp', $tp)
            ->where('smt', $smt)
            ->where('kelas', $kelas);
        $query = $this->db->get('buku_nilai');
        if ($query->num_rows() > 0){
            return true;
        }
        else{
            return false;
        }
    }

    /**
     * Ambil data nilai siswa yang berpredikat C (dari PTS atau PAS)
     * dengan filter tahun pelajaran, semester, mapel, kelas, dan siswa
     *
     * @param string $id_tp
     * @param string $id_smt
     * @param string|null $id_mapel
     * @param string|null $id_kelas
     * @param string|null $id_siswa
     * @return array
     */
    public function getNilaiPredikatC($id_tp, $id_smt, $id_mapel = null, $id_kelas = null, $id_siswa = null) {
        $this->db->query('SET SQL_BIG_SELECTS=1');

        $this->db->select('
            a.id_siswa,
            a.id_mapel,
            a.id_kelas,
            a.id_tp,
            a.id_smt,
            a.p_rata_rata  AS nhar,
            a.p_predikat   AS predikat_har,
            b.nilai        AS npts,
            b.predikat     AS predikat_pts,
            c.nilai        AS npas,
            c.predikat     AS predikat_pas,
            c.predikat     AS predikat,
            s.nama,
            s.nis,
            s.nisn,
            k.nama_kelas,
            m.nama_mapel
        ');
        $this->db->from('rapor_nilai_harian a');
        $this->db->join('rapor_nilai_pts b',  'b.id_nilai_pts=a.id_nilai_harian',   'left');
        $this->db->join('rapor_nilai_akhir c','c.id_nilai_akhir=a.id_nilai_harian', 'left');
        $this->db->join('master_siswa s',     'a.id_siswa=s.id_siswa',              'left');
        $this->db->join('master_kelas k',     'a.id_kelas=k.id_kelas AND a.id_tp=k.id_tp AND a.id_smt=k.id_smt', 'left');
        $this->db->join('master_mapel m',     'a.id_mapel=m.id_mapel',              'left');

        $this->db->where('a.id_tp',  $id_tp);
        $this->db->where('a.id_smt', $id_smt);

        if ($id_mapel) $this->db->where('a.id_mapel', $id_mapel);
        if ($id_kelas) $this->db->where('a.id_kelas', $id_kelas);
        if ($id_siswa) $this->db->where('a.id_siswa', $id_siswa);

        // Hanya tampilkan yang ada predikat C di PTS atau PAS
        $this->db->group_start();
        $this->db->like('b.predikat', 'C', 'both');
        $this->db->or_like('c.predikat', 'C', 'both');
        $this->db->or_like('b.predikat', 'D', 'both');
        $this->db->or_like('c.predikat', 'D', 'both');
        $this->db->group_end();

        $this->db->order_by('k.nama_kelas', 'ASC');
        $this->db->order_by('s.nama', 'ASC');

        return $this->db->get()->result();
    }

    /**
     * Decode data JSON atau PHP serialized menjadi array/object.
     *
     * @param mixed $raw
     * @return array
     */
    private function _decodeListData($raw) {
        if (empty($raw)) {
            return [];
        }
        if (is_array($raw) || is_object($raw)) {
            return (array)$raw;
        }
        $str = trim((string)$raw);
        if ($str === '' || $str === '[]' || $str === 'N;') {
            return [];
        }
        $json = json_decode($str);
        if (json_last_error() === JSON_ERROR_NONE && (is_array($json) || is_object($json))) {
            return (array)$json;
        }
        if (preg_match('/^(a|O|s|i|d|b):/', $str)) {
            $unser = @unserialize($str, ['allowed_classes' => false]);
            if ($unser !== false) {
                $decoded = json_decode(json_encode($unser));
                return is_array($decoded) ? $decoded : (is_object($decoded) ? (array)$decoded : []);
            }
        }
        return [];
    }

    /**
     * Ambil jumlah siswa aktif per kelas untuk TP & Semester tertentu.
     *
     * @param string|int $id_tp
     * @param string|int $id_smt
     * @return array [id_kelas => ['nama_kelas' => ..., 'level_id' => ..., 'jumlah_siswa' => int]]
     */
    public function getKelasStudentCounts($id_tp, $id_smt) {
        $this->db->select('k.id_kelas, k.nama_kelas, k.level_id, COUNT(DISTINCT ks.id_siswa) AS jumlah_siswa');
        $this->db->from('master_kelas k');
        $this->db->join(
            'kelas_siswa ks',
            'ks.id_kelas = k.id_kelas AND ks.id_tp = k.id_tp AND ks.id_smt = k.id_smt',
            'left'
        );
        $this->db->join('master_siswa s', 'ks.id_siswa = s.id_siswa', 'left');
        $this->db->where('k.id_tp', $id_tp);
        $this->db->where('k.id_smt', $id_smt);
        $this->db->group_by(['k.id_kelas', 'k.nama_kelas', 'k.level_id']);
        $this->db->order_by('k.level_id', 'ASC');
        $this->db->order_by('k.nama_kelas', 'ASC');

        $rows = $this->db->get()->result();
        $result = [];
        foreach ($rows as $row) {
            $result[(string)$row->id_kelas] = [
                'id_kelas' => (string)$row->id_kelas,
                'nama_kelas' => $row->nama_kelas,
                'level_id' => $row->level_id,
                'jumlah_siswa' => (int)$row->jumlah_siswa,
            ];
        }
        return $result;
    }

    /**
     * Hitung siswa yang sudah memiliki nilai per (mapel/ekstra, kelas) pada TP & Semester.
     *
     * @param string|int $id_tp
     * @param string|int $id_smt
     * @return array
     */
    private function _getFilledGradeCounts($id_tp, $id_smt) {
        // 1. Nilai Harian (terisi jika p_rata_rata > 0 atau k_rata_rata > 0 atau salah satu p1..p8 / k1..k8 > 0)
        $harianExprParts = [
            "(n.p_rata_rata IS NOT NULL AND TRIM(n.p_rata_rata) != '' AND CAST(REPLACE(n.p_rata_rata, ',', '.') AS DECIMAL(6,2)) > 0)",
            "(n.k_rata_rata IS NOT NULL AND TRIM(n.k_rata_rata) != '' AND CAST(REPLACE(n.k_rata_rata, ',', '.') AS DECIMAL(6,2)) > 0)",
        ];
        for ($i = 1; $i <= 8; $i++) {
            $harianExprParts[] = "(n.p{$i} IS NOT NULL AND TRIM(n.p{$i}) != '' AND CAST(REPLACE(n.p{$i}, ',', '.') AS DECIMAL(6,2)) > 0)";
            $harianExprParts[] = "(n.k{$i} IS NOT NULL AND TRIM(n.k{$i}) != '' AND CAST(REPLACE(n.k{$i}, ',', '.') AS DECIMAL(6,2)) > 0)";
        }
        $harianCond = '(' . implode(' OR ', $harianExprParts) . ')';

        $this->db->select('n.id_mapel, n.id_kelas, COUNT(DISTINCT n.id_siswa) AS terisi');
        $this->db->from('rapor_nilai_harian n');
        $this->db->join(
            'kelas_siswa ks',
            'ks.id_siswa = n.id_siswa AND ks.id_kelas = n.id_kelas AND ks.id_tp = n.id_tp AND ks.id_smt = n.id_smt',
            'inner'
        );
        $this->db->where('n.id_tp', $id_tp);
        $this->db->where('n.id_smt', $id_smt);
        $this->db->where($harianCond, null, false);
        $this->db->group_by(['n.id_mapel', 'n.id_kelas']);
        $harianMap = [];
        foreach ($this->db->get()->result() as $r) {
            $harianMap[$r->id_mapel . '_' . $r->id_kelas] = (int)$r->terisi;
        }

        // 2. Nilai PTS
        $this->db->select('n.id_mapel, n.id_kelas, COUNT(DISTINCT n.id_siswa) AS terisi');
        $this->db->from('rapor_nilai_pts n');
        $this->db->join(
            'kelas_siswa ks',
            'ks.id_siswa = n.id_siswa AND ks.id_kelas = n.id_kelas AND ks.id_tp = n.id_tp AND ks.id_smt = n.id_smt',
            'inner'
        );
        $this->db->where('n.id_tp', $id_tp);
        $this->db->where('n.id_smt', $id_smt);
        $this->db->where('n.nilai >', 0);
        $this->db->group_by(['n.id_mapel', 'n.id_kelas']);
        $ptsMap = [];
        foreach ($this->db->get()->result() as $r) {
            $ptsMap[$r->id_mapel . '_' . $r->id_kelas] = (int)$r->terisi;
        }

        // 3. Nilai PAS / Akhir
        $this->db->select('n.id_mapel, n.id_kelas, COUNT(DISTINCT n.id_siswa) AS terisi');
        $this->db->from('rapor_nilai_akhir n');
        $this->db->join(
            'kelas_siswa ks',
            'ks.id_siswa = n.id_siswa AND ks.id_kelas = n.id_kelas AND ks.id_tp = n.id_tp AND ks.id_smt = n.id_smt',
            'inner'
        );
        $this->db->where('n.id_tp', $id_tp);
        $this->db->where('n.id_smt', $id_smt);
        $this->db->where('n.nilai >', 0);
        $this->db->group_by(['n.id_mapel', 'n.id_kelas']);
        $pasMap = [];
        foreach ($this->db->get()->result() as $r) {
            $pasMap[$r->id_mapel . '_' . $r->id_kelas] = (int)$r->terisi;
        }

        // 4. Nilai Ekstrakurikuler
        $this->db->select('n.id_ekstra, n.id_kelas, COUNT(DISTINCT n.id_siswa) AS terisi');
        $this->db->from('rapor_nilai_ekstra n');
        $this->db->join(
            'kelas_siswa ks',
            'ks.id_siswa = n.id_siswa AND ks.id_kelas = n.id_kelas AND ks.id_tp = n.id_tp AND ks.id_smt = n.id_smt',
            'inner'
        );
        $this->db->where('n.id_tp', $id_tp);
        $this->db->where('n.id_smt', $id_smt);
        $this->db->where('n.nilai >', 0);
        $this->db->group_by(['n.id_ekstra', 'n.id_kelas']);
        $ekstraMap = [];
        foreach ($this->db->get()->result() as $r) {
            $ekstraMap[$r->id_ekstra . '_' . $r->id_kelas] = (int)$r->terisi;
        }

        return [
            'harian' => $harianMap,
            'pts' => $ptsMap,
            'pas' => $pasMap,
            'ekstra' => $ekstraMap,
        ];
    }

    /**
     * Evaluasi status kelengkapan nilai untuk satu item penugasan.
     *
     * @param string $jenis 'all'|'mapel'|'harian'|'pts'|'pas'|'ekstra'
     * @param string $itemType 'mapel'|'ekstra'
     * @param int $totalSiswa
     * @param int $har
     * @param int $pts
     * @param int $pas
     * @param int $eks
     * @return string 'lengkap'|'sebagian'|'belum'|'kosong'
     */
    private function _resolveMonitoringStatus($jenis, $itemType, $totalSiswa, $har, $pts, $pas, $eks) {
        if ($totalSiswa <= 0) {
            return 'kosong';
        }
        if ($itemType === 'ekstra') {
            if ($eks >= $totalSiswa) return 'lengkap';
            if ($eks > 0) return 'sebagian';
            return 'belum';
        }
        if ($jenis === 'harian') {
            if ($har >= $totalSiswa) return 'lengkap';
            if ($har > 0) return 'sebagian';
            return 'belum';
        }
        if ($jenis === 'pts') {
            if ($pts >= $totalSiswa) return 'lengkap';
            if ($pts > 0) return 'sebagian';
            return 'belum';
        }
        if ($jenis === 'pas') {
            if ($pas >= $totalSiswa) return 'lengkap';
            if ($pas > 0) return 'sebagian';
            return 'belum';
        }
        if ($har >= $totalSiswa && $pts >= $totalSiswa && $pas >= $totalSiswa) {
            return 'lengkap';
        }
        if ($har > 0 || $pts > 0 || $pas > 0) {
            return 'sebagian';
        }
        return 'belum';
    }

    /**
     * Pastikan kolom kontak guru siap dipakai untuk pengiriman WhatsApp.
     * Nomor WhatsApp disimpan pada kolom `no_hp` (dilebarkan agar cukup untuk format 62...).
     */
    public function ensureGuruContactColumns() {
        static $checked = false;
        if ($checked) {
            return;
        }
        $checked = true;

        if (!$this->db->table_exists('master_guru')) {
            return;
        }

        $this->load->dbforge();

        if (!$this->db->field_exists('no_hp', 'master_guru')) {
            $this->dbforge->add_column('master_guru', [
                'no_hp' => [
                    'type' => 'VARCHAR',
                    'constraint' => 20,
                    'null' => TRUE
                ]
            ]);
        } else {
            $field = $this->db->field_data('master_guru');
            foreach ($field as $f) {
                if ($f->name === 'no_hp' && (int)$f->max_length < 20) {
                    $this->dbforge->modify_column('master_guru', [
                        'no_hp' => [
                            'type' => 'VARCHAR',
                            'constraint' => 20,
                            'null' => TRUE
                        ]
                    ]);
                    break;
                }
            }
        }

        if (!$this->db->field_exists('no_wa', 'master_guru')) {
            $this->dbforge->add_column('master_guru', [
                'no_wa' => [
                    'type' => 'VARCHAR',
                    'constraint' => 20,
                    'null' => TRUE
                ]
            ]);
        }
    }

    /**
     * Ambil data monitoring input nilai berdasarkan guru pengajar, mata pelajaran/ekstra, dan kelas.
     *
     * @param string|int $id_tp
     * @param string|int $id_smt
     * @param array $filters ['jenis', 'id_guru', 'id_mapel', 'id_kelas', 'status']
     * @return array
     */
    public function getMonitoringInputNilai($id_tp, $id_smt, $filters = []) {
        $jenis = $filters['jenis'] ?? 'mapel'; // 'all'|'mapel'|'harian'|'pts'|'pas'|'ekstra'
        $filterGuru = isset($filters['id_guru']) && $filters['id_guru'] !== '' ? (string)$filters['id_guru'] : null;
        $filterMapel = isset($filters['id_mapel']) && $filters['id_mapel'] !== '' ? (string)$filters['id_mapel'] : null;
        $filterKelas = isset($filters['id_kelas']) && $filters['id_kelas'] !== '' ? (string)$filters['id_kelas'] : null;
        $filterStatus = isset($filters['status']) && $filters['status'] !== '' ? (string)$filters['status'] : null;

        // Pastikan kolom nomor WhatsApp tersedia (fallback ke no_hp)
        $this->ensureGuruContactColumns();

        // Ambil daftar guru & penugasan pada TP/SMT
        $this->db->select('a.id_guru, a.id_jabatan, a.id_kelas AS wali_kelas, a.mapel_kelas, a.ekstra_kelas, b.nama_guru, b.nip, b.no_hp');
        $this->db->from('jabatan_guru a');
        $this->db->join('master_guru b', 'a.id_guru = b.id_guru', 'inner');
        $this->db->where('a.id_tp', $id_tp);
        $this->db->where('a.id_smt', $id_smt);
        $this->db->order_by('b.nama_guru', 'ASC');
        $jabatans = $this->db->get()->result();

        // Master mapel & ekstra untuk memastikan nama terbaru
        $masterMapel = [];
        foreach ($this->db->select('id_mapel, nama_mapel, kode')->get('master_mapel')->result() as $m) {
            $masterMapel[(string)$m->id_mapel] = $m->nama_mapel;
        }
        $masterEkstra = [];
        foreach ($this->db->select('id_ekstra, nama_ekstra, kode_ekstra')->get('master_ekstra')->result() as $e) {
            $masterEkstra[(string)$e->id_ekstra] = $e->nama_ekstra;
        }

        $kelasInfo = $this->getKelasStudentCounts($id_tp, $id_smt);
        $counts = $this->_getFilledGradeCounts($id_tp, $id_smt);

        $allRows = [];
        $guruOptions = [];
        $mapelOptions = [];
        $kelasOptions = [];

        foreach ($jabatans as $jab) {
            $idGuru = (string)$jab->id_guru;
            $namaGuru = $jab->nama_guru;
            $nipGuru = $jab->nip ?? '';
            $noHpGuru = $jab->no_hp ?? '';

            // Proses Mata Pelajaran
            if ($jenis !== 'ekstra') {
                $mapelList = $this->_decodeListData($jab->mapel_kelas);
                foreach ($mapelList as $m) {
                    $mObj = (object)$m;
                    $idMapel = isset($mObj->id_mapel) ? trim((string)$mObj->id_mapel) : '';
                    if ($idMapel === '') continue;

                    $namaMapel = $masterMapel[$idMapel] ?? ($mObj->nama_mapel ?? ('Mapel #' . $idMapel));
                    $kelasMapel = isset($mObj->kelas_mapel) ? (array)$mObj->kelas_mapel : [];

                    foreach ($kelasMapel as $km) {
                        $kmObj = (object)$km;
                        $idKelas = isset($kmObj->kelas) ? trim((string)$kmObj->kelas) : '';
                        if ($idKelas === '' || !isset($kelasInfo[$idKelas])) continue;

                        if ($filterKelas !== null && $idKelas !== $filterKelas) {
                            continue;
                        }

                        $guruOptions[$idGuru] = $namaGuru;
                        $mapelOptions['mapel_' . $idMapel] = $namaMapel;
                        $kelasOptions[$idKelas] = $kelasInfo[$idKelas]['nama_kelas'];

                        $totalSiswa = $kelasInfo[$idKelas]['jumlah_siswa'];
                        $key = $idMapel . '_' . $idKelas;
                        $har = $counts['harian'][$key] ?? 0;
                        $pts = $counts['pts'][$key] ?? 0;
                        $pas = $counts['pas'][$key] ?? 0;

                        $statusCode = $this->_resolveMonitoringStatus($jenis, 'mapel', $totalSiswa, $har, $pts, $pas, 0);

                        $allRows[] = [
                            'tipe' => 'mapel',
                            'id_guru' => $idGuru,
                            'nama_guru' => $namaGuru,
                            'nip' => $nipGuru,
                            'no_hp' => $noHpGuru,
                            'id_mapel' => $idMapel,
                            'filter_mapel_key' => 'mapel_' . $idMapel,
                            'nama_mapel' => $namaMapel,
                            'id_kelas' => $idKelas,
                            'nama_kelas' => $kelasInfo[$idKelas]['nama_kelas'],
                            'level_id' => $kelasInfo[$idKelas]['level_id'],
                            'total_siswa' => $totalSiswa,
                            'harian_terisi' => min($har, $totalSiswa),
                            'pts_terisi' => min($pts, $totalSiswa),
                            'pas_terisi' => min($pas, $totalSiswa),
                            'ekstra_terisi' => 0,
                            'status' => $statusCode,
                        ];
                    }
                }
            }

            // Proses Ekstrakurikuler
            if ($jenis === 'all' || $jenis === 'ekstra') {
                $ekstraList = $this->_decodeListData($jab->ekstra_kelas);
                foreach ($ekstraList as $e) {
                    $eObj = (object)$e;
                    $idEkstra = isset($eObj->id_ekstra) ? trim((string)$eObj->id_ekstra) : '';
                    if ($idEkstra === '') continue;

                    $namaEkstra = $masterEkstra[$idEkstra] ?? ($eObj->nama_ekstra ?? ('Ekstra #' . $idEkstra));
                    $kelasEkstra = isset($eObj->kelas_ekstra) ? (array)$eObj->kelas_ekstra : [];

                    foreach ($kelasEkstra as $ke) {
                        $keObj = (object)$ke;
                        $idKelas = isset($keObj->kelas) ? trim((string)$keObj->kelas) : '';
                        if ($idKelas === '' || !isset($kelasInfo[$idKelas])) continue;

                        if ($filterKelas !== null && $idKelas !== $filterKelas) {
                            continue;
                        }

                        $guruOptions[$idGuru] = $namaGuru;
                        $mapelOptions['ekstra_' . $idEkstra] = '[Ekstra] ' . $namaEkstra;
                        $kelasOptions[$idKelas] = $kelasInfo[$idKelas]['nama_kelas'];

                        $totalSiswa = $kelasInfo[$idKelas]['jumlah_siswa'];
                        $key = $idEkstra . '_' . $idKelas;
                        $eks = $counts['ekstra'][$key] ?? 0;

                        $statusCode = $this->_resolveMonitoringStatus($jenis, 'ekstra', $totalSiswa, 0, 0, 0, $eks);

                        $allRows[] = [
                            'tipe' => 'ekstra',
                            'id_guru' => $idGuru,
                            'nama_guru' => $namaGuru,
                            'nip' => $nipGuru,
                            'no_hp' => $noHpGuru,
                            'id_mapel' => $idEkstra,
                            'filter_mapel_key' => 'ekstra_' . $idEkstra,
                            'nama_mapel' => $namaEkstra,
                            'id_kelas' => $idKelas,
                            'nama_kelas' => $kelasInfo[$idKelas]['nama_kelas'],
                            'level_id' => $kelasInfo[$idKelas]['level_id'],
                            'total_siswa' => $totalSiswa,
                            'harian_terisi' => 0,
                            'pts_terisi' => 0,
                            'pas_terisi' => 0,
                            'ekstra_terisi' => min($eks, $totalSiswa),
                            'status' => $statusCode,
                        ];
                    }
                }
            }
        }

        // Terapkan filter guru, mapel, status
        $filteredRows = [];
        $rekapGuruMap = [];
        $summary = [
            'total' => 0,
            'lengkap' => 0,
            'sebagian' => 0,
            'belum' => 0,
            'kosong' => 0,
        ];

        foreach ($allRows as $row) {
            if ($filterGuru !== null && $row['id_guru'] !== $filterGuru) {
                continue;
            }
            if ($filterMapel !== null && $row['filter_mapel_key'] !== $filterMapel && $row['id_mapel'] !== $filterMapel) {
                continue;
            }
            if ($filterStatus !== null && $row['status'] !== $filterStatus) {
                continue;
            }

            $filteredRows[] = $row;
            $summary['total']++;
            if (isset($summary[$row['status']])) {
                $summary[$row['status']]++;
            }

            $gid = $row['id_guru'];
            if (!isset($rekapGuruMap[$gid])) {
                $rekapGuruMap[$gid] = [
                    'id_guru' => $gid,
                    'nama_guru' => $row['nama_guru'],
                    'nip' => $row['nip'],
                    'no_hp' => $row['no_hp'] ?? '',
                    'total' => 0,
                    'lengkap' => 0,
                    'sebagian' => 0,
                    'belum' => 0,
                    'kosong' => 0,
                ];
            }
            $rekapGuruMap[$gid]['total']++;
            if (isset($rekapGuruMap[$gid][$row['status']])) {
                $rekapGuruMap[$gid][$row['status']]++;
            }
        }

        usort($filteredRows, function ($a, $b) {
            $cmp = strcmp($a['nama_guru'], $b['nama_guru']);
            if ($cmp !== 0) return $cmp;
            $cmp = strcmp($a['nama_mapel'], $b['nama_mapel']);
            if ($cmp !== 0) return $cmp;
            return strnatcmp($a['nama_kelas'], $b['nama_kelas']);
        });

        $rekapGuru = array_values($rekapGuruMap);
        usort($rekapGuru, function ($a, $b) {
            // Prioritaskan yang belum input di atas agar mudah dipantau
            if ($a['belum'] !== $b['belum']) return $b['belum'] - $a['belum'];
            return strcmp($a['nama_guru'], $b['nama_guru']);
        });

        asort($guruOptions);
        asort($mapelOptions);
        uasort($kelasOptions, 'strnatcmp');

        return [
            'rows' => $filteredRows,
            'rekap_guru' => $rekapGuru,
            'summary' => $summary,
            'options' => [
                'guru' => $guruOptions,
                'mapel' => $mapelOptions,
                'kelas' => $kelasOptions,
            ],
        ];
    }

    /**
     * Ambil detail status input nilai per siswa untuk satu kombinasi (mapel/ekstra, kelas).
     *
     * @param string|int $id_tp
     * @param string|int $id_smt
     * @param string $tipe 'mapel'|'ekstra'
     * @param string|int $id_mapel
     * @param string|int $id_kelas
     * @return array
     */
    public function getDetailMonitoringSiswa($id_tp, $id_smt, $tipe, $id_mapel, $id_kelas) {
        $this->db->select('s.id_siswa, s.nis, s.nisn, s.nama');
        $this->db->from('kelas_siswa ks');
        $this->db->join('master_siswa s', 'ks.id_siswa = s.id_siswa', 'inner');
        $this->db->where('ks.id_kelas', $id_kelas);
        $this->db->where('ks.id_tp', $id_tp);
        $this->db->where('ks.id_smt', $id_smt);
        $this->db->order_by('s.nama', 'ASC');
        $siswas = $this->db->get()->result();

        if (empty($siswas)) {
            return [];
        }

        if ($tipe === 'ekstra') {
            $ekstraMap = [];
            $rows = $this->db->where([
                'id_ekstra' => $id_mapel,
                'id_kelas' => $id_kelas,
                'id_tp' => $id_tp,
                'id_smt' => $id_smt,
            ])->get('rapor_nilai_ekstra')->result();
            foreach ($rows as $r) {
                $ekstraMap[(string)$r->id_siswa] = $r;
            }

            $out = [];
            foreach ($siswas as $s) {
                $row = $ekstraMap[(string)$s->id_siswa] ?? null;
                $nilai = $row ? (int)$row->nilai : 0;
                $out[] = [
                    'id_siswa' => $s->id_siswa,
                    'nis' => $s->nis ?: ($s->nisn ?: '-'),
                    'nama' => $s->nama,
                    'ekstra_ok' => $nilai > 0,
                    'ekstra_nilai' => $nilai > 0 ? $nilai : null,
                    'ekstra_predikat' => ($nilai > 0 && !empty($row->predikat)) ? $row->predikat : '-',
                ];
            }
            return $out;
        }

        $harMap = [];
        foreach ($this->db->where([
            'id_mapel' => $id_mapel,
            'id_kelas' => $id_kelas,
            'id_tp' => $id_tp,
            'id_smt' => $id_smt,
        ])->get('rapor_nilai_harian')->result() as $r) {
            $harMap[(string)$r->id_siswa] = $r;
        }

        $ptsMap = [];
        foreach ($this->db->where([
            'id_mapel' => $id_mapel,
            'id_kelas' => $id_kelas,
            'id_tp' => $id_tp,
            'id_smt' => $id_smt,
        ])->get('rapor_nilai_pts')->result() as $r) {
            $ptsMap[(string)$r->id_siswa] = $r;
        }

        $pasMap = [];
        foreach ($this->db->where([
            'id_mapel' => $id_mapel,
            'id_kelas' => $id_kelas,
            'id_tp' => $id_tp,
            'id_smt' => $id_smt,
        ])->get('rapor_nilai_akhir')->result() as $r) {
            $pasMap[(string)$r->id_siswa] = $r;
        }

        $out = [];
        foreach ($siswas as $s) {
            $sid = (string)$s->id_siswa;
            $harRow = $harMap[$sid] ?? null;
            $harOk = false;
            $harVal = null;
            if ($harRow) {
                $pRata = (float)str_replace(',', '.', trim((string)($harRow->p_rata_rata ?? '')));
                $kRata = (float)str_replace(',', '.', trim((string)($harRow->k_rata_rata ?? '')));
                if ($pRata > 0 || $kRata > 0) {
                    $harOk = true;
                    $harVal = $pRata > 0 ? $pRata : $kRata;
                } else {
                    for ($i = 1; $i <= 8; $i++) {
                        $pf = 'p' . $i;
                        $kf = 'k' . $i;
                        $pv = (float)str_replace(',', '.', trim((string)($harRow->$pf ?? '')));
                        $kv = (float)str_replace(',', '.', trim((string)($harRow->$kf ?? '')));
                        if ($pv > 0 || $kv > 0) {
                            $harOk = true;
                            $harVal = $pv > 0 ? $pv : $kv;
                            break;
                        }
                    }
                }
            }

            $ptsRow = $ptsMap[$sid] ?? null;
            $ptsVal = $ptsRow ? (int)$ptsRow->nilai : 0;
            $ptsOk = $ptsVal > 0;

            $pasRow = $pasMap[$sid] ?? null;
            $pasVal = $pasRow ? (int)$pasRow->nilai : 0;
            $pasOk = $pasVal > 0;

            $out[] = [
                'id_siswa' => $s->id_siswa,
                'nis' => $s->nis ?: ($s->nisn ?: '-'),
                'nama' => $s->nama,
                'harian_ok' => $harOk,
                'harian_nilai' => $harOk ? $harVal : null,
                'pts_ok' => $ptsOk,
                'pts_nilai' => $ptsOk ? $ptsVal : null,
                'pas_ok' => $pasOk,
                'pas_nilai' => $pasOk ? $pasVal : null,
            ];
        }

        return $out;
    }
}
