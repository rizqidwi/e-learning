<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Datamapel extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();
		if (!$this->auth->logged_in()) {
			redirect('auth');
		} else if (!$this->auth->is_admin()) {
			show_error('Hanya Administrator yang diberi hak untuk mengakses halaman ini, <a href="' . base_url('dashboard') . '">Kembali ke menu awal</a>', 403, 'Akses Terlarang');
		}
        $this->load->dbforge();
		$this->load->library(['datatables', 'form_validation']); // Load Library Ignited-Datatables
		$this->load->model('Master_model', 'master');
		$this->load->model('Dashboard_model', 'dashboard');
        $this->load->model('Dropdown_model', 'dropdown');
		$this->form_validation->set_error_delimiters('', '');
	}

	private function updateUrutanTampil() {
        $mapels = $this->db->select('*')->from('master_mapel')->get()->result();
        $insert = [];
        foreach ($mapels as $mapel) {
            $insert = [
                "id_mapel"=> $mapel->id_mapel,
                "nama_mapel"=> $mapel->id_mapel,
                "kode"=> $mapel->id_mapel,
                "kelompok"=> $mapel->id_mapel,
                "bobot_p"=> $mapel->id_mapel,
                "bobot_k"=> $mapel->id_mapel,
                "jenjang"=> $mapel->id_mapel,
                "urutan"=> $mapel->id_mapel,
                "urutan_tampil"=> $mapel->id_mapel,
                "status"=> $mapel->id_mapel,
                "deletable"=> $mapel->id_mapel
            ];
        }
        if (count($insert)>0) $this->db->update_batch('master_mapel', $insert);
    }

	public function index(){
        if (!$this->db->field_exists('urutan_tampil', 'master_mapel')) {
            $fields = array(
                'urutan_tampil' => array('type' => 'int(3)', 'after' => 'urutan')
            );
            $this->dbforge->add_column('master_mapel', $fields);
        }
        //$cek = $this->db->select('urutan_tampil')->from('master_mapel')->where('id_mapel', '1')->get()->row();
        //$cek_urutan = $mapels = $this->db->select('kode')->from('master_mapel')->get()->result();

		$user = $this->auth->user();
        $setting = $this->dashboard->getSetting();
		$data = [
			'user' => $user,
			'judul'	=> 'Mata Pelajaran',
			'subjudul' => 'Daftar Mata Pelajaran',
			'profile'		=> null,
			'setting'		=> $setting
		];
		$data['tp'] = $this->dashboard->getTahun();
		$data['tp_active'] = $this->dashboard->getTahunActive();
		$data['smt'] = $this->dashboard->getSemester();
		$data['smt_active'] = $this->dashboard->getSemesterActive();
        //$data['cek'] = $cek_urutan;

        $data['kategori'] = ['WAJIB', 'PAI (Kemenag)', 'PEMINATAN AKADEMIK', 'AKADEMIK KEJURUAN', 'LINTAS MINAT', 'MULOK'];
        $data['kelompok_mapel'] = $this->master->getDataKelompokMapel();
        $data['sub_kelompok_mapel'] = $this->master->getDataSubKelompokMapel();
        $data['kelompok'] = $this->dropdown->getDataKelompokMapel();
        $data['status'] = ['Nonaktif', 'Aktif'];
        $data['mapel_non_aktif'] = $this->master->getAllMapelNonAktif($setting->jenjang);
		$this->render_view(1, 'master/mapel/data', $data);
	}

    public function addKelompokMapel() {
        $id = $this->input->post('id_kel_mapel');
        $insert = [
            "nama_kel_mapel" => $this->input->post('nama_kel_mapel', true),
            "kode_kel_mapel" => $this->input->post('kode_kel_mapel', true),
            "kategori" => $this->input->post('kategori', true),
            "id_parent" => $this->input->post('id_parent', true),
        ];

        if ($id != null) {
            $this->db->where('id_kel_mapel', $id);
            $data = $this->db->update('master_kelompok_mapel', $insert);
        } else {
            $data = $this->master->create('master_kelompok_mapel', $insert);
        }
        $this->output->set_content_type('application/json')->set_output($data);
    }

    public function hapusKelompok() {
        $id = $this->input->post('id_kel');
        $kode = $this->input->post('kode');
        $id_parent = $this->input->post('id_parent');
        $messages = [];

        $this->db->where_in('kelompok', $kode);
        $numm = $this->db->count_all_results('master_mapel');
        if ($numm > 0) array_push($messages, 'Mata Pelajaran');

        $this->db->where_in('id_parent', $id);
        $nums = $this->db->count_all_results('master_kelompok_mapel');
        if ($nums > 0) array_push($messages, 'Sub Kelompok');

        if (count($messages) > 0) {
            $this->output_json([
                'status' => false,
                'message' => 'Kelompok Mapel digunakan di '.count($messages).' tabel:<br>'.implode('<br>', $messages)]);
        } else {
            if ($this->master->delete('master_kelompok_mapel', $id, 'id_kel_mapel')) {
                $this->output_json(['status' => true, 'message' => 'berhasil']);
            }
        }
    }

    public function create() {
        $setting = $this->dashboard->getSetting();
		$insert = [
			"nama_mapel" => $this->input->post('nama_mapel', true),
			"kode" => $this->input->post('kode_mapel', true),
			"kelompok" => $this->input->post('kelompok', true),
            "urutan_tampil" => $this->input->post('urutan_tampil', true),
            "jenjang" => $setting->jenjang
		];
		$data = $this->master->create('master_mapel', $insert);
		$this->output->set_content_type('application/json')->set_output($data);
	}

    public function getDataKelompok() {
        $this->datatables->select('*');
        $this->datatables->from('master_kelompok_mapel');
        $this->datatables->where('id_parent', '0');
        $this->db->order_by('kode_kel_mapel');
        echo $this->datatables->generate();
    }

    public function getDataSubKelompok() {
        $this->datatables->select('*');
        $this->datatables->from('master_kelompok_mapel');
        $this->datatables->where('id_parent <> 0');
        $this->db->order_by('kode_kel_mapel');
        echo $this->datatables->generate();
    }

	public function read() {
        $setting = $this->dashboard->getSetting();
        $this->datatables->select('id_mapel, urutan_tampil, nama_mapel, kode, kelompok, deletable, status');
		$this->datatables->from('master_mapel');
		/*
        if ($setting->jenjang == "1") {
            $this->datatables->where('jenjang=0 OR jenjang=1');
        } elseif ($setting->jenjang == "2") {
            $this->datatables->where('jenjang=2 OR jenjang=1');
        }
		*/
        //$this->db->order_by('status', 'DESC');
        $this->db->order_by('kelompok');
        $this->db->order_by('urutan_tampil');
        //$this->db->order_by('id_mapel');
		echo $this->datatables->generate();
	}

	public function update() {
		$data = $this->master->updateMapel();
		$this->output->set_content_type('application/json')->set_output($data);
	}

    public function aktifkan($id) {
        $this->db->set('status', '1');
        $this->db->where('id_mapel', $id);
        $update = $this->db->update('master_mapel');
        $this->output_json($update);
    }

	public function delete() {
		$chk = $this->input->post('checked', true);
        if (!$chk) {
			$this->output_json(['status' => false, 'total' => 'Tidak ada data yang dipilih!']);
		} else {
            $messages = [];
            $tables = [];

            $tabless = $this->db->list_tables();
            foreach ($tabless as $table) {
                $fields = $this->db->field_data($table);
                foreach ($fields as $field) {
                    if ($field->name == 'id_mapel' || $field->name == 'mapel_id')
                        array_push($tables, $table);
                }
            }

            foreach ($tables as $table) {
                if ($table != 'master_mapel') {
                    if ($table == 'cbt_soal') {
                        $this->db->where_in('mapel_id', $chk);
                        $num = $this->db->count_all_results($table);
                    } else {
                        $this->db->where_in('id_mapel', $chk);
                        $num = $this->db->count_all_results($table);
                    }
                    if ($num > 0) array_push($messages, $table);
                }
            }

            if (count($messages) > 0) {
                $this->output_json([
                    'status' => false,
                    'total' => 'Mapel digunakan di '.count($messages).' tabel:<br>'.implode('<br>', $messages)]);
            } else {
                if ($this->master->delete('master_mapel', $chk, 'id_mapel')) {
                    $this->output_json(['status' => true, 'total' => count($chk)]);
                }
            }
		}
	}

	public function import($import_data = null)
	{
		$user = $this->auth->user();
		$data = [
			'user' => $user,
			'judul'	=> 'Mata Pelajaran',
			'subjudul' => 'Import Mata Pelajaran',
			'profile'		=> null,
			'setting'		=> $this->dashboard->getSetting()
		];
		if ($import_data != null) $data['import'] = $import_data;

		$data['tp'] = $this->dashboard->getTahun();
		$data['tp_active'] = $this->dashboard->getTahunActive();
		$data['smt'] = $this->dashboard->getSemester();
		$data['smt_active'] = $this->dashboard->getSemesterActive();

		$this->render_view(1, 'master/mapel/import', $data);
	}

	public function do_import() {
		$inputs = $this->input->post('mapel', true);
		if (!is_array($inputs) || empty($inputs)) {
			$this->output_json([
				'status' => false,
				'inserted' => 0,
				'skipped' => 0,
				'errors' => [],
				'log' => [[
					'level' => 'error',
					'row' => '-',
					'identity' => '-',
					'column' => 'File',
					'message' => 'Tidak ada data mata pelajaran yang dikirim.'
				]]
			]);
			return;
		}

		$existingRows = $this->db->select('kode')->from('master_mapel')->get()->result();
		$existingCodes = [];
		foreach ($existingRows as $er) {
			if (!empty($er->kode)) {
				$existingCodes[strtoupper(trim($er->kode))] = true;
			}
		}

		$seenCodes = [];
		$validRows = [];
		$logs = [];
		$errors = [];

		foreach ($inputs as $idx => $row) {
			$rowNum = $row['row_num'] ?? ($idx + 2);
			$nama = trim((string)($row['nama_mapel'] ?? ''));
			$kode = trim((string)($row['kode'] ?? ''));
			$identity = ($nama !== '' ? $nama : '(Tanpa Nama)') . ($kode !== '' ? ' [' . $kode . ']' : '');

			$rowErrs = [];
			if ($nama === '') {
				$rowErrs[] = ['kolom' => 'Mata Pelajaran', 'pesan' => 'Nama mata pelajaran wajib diisi.'];
			} elseif (strlen($nama) > 50) {
				$rowErrs[] = ['kolom' => 'Mata Pelajaran', 'pesan' => 'Nama mata pelajaran maksimal 50 karakter.'];
			}
			if ($kode === '') {
				$rowErrs[] = ['kolom' => 'Kode', 'pesan' => 'Kode mata pelajaran wajib diisi.'];
			} elseif (strlen($kode) > 20) {
				$rowErrs[] = ['kolom' => 'Kode', 'pesan' => 'Kode mata pelajaran maksimal 20 karakter.'];
			} else {
				$upperKode = strtoupper($kode);
				if (isset($existingCodes[$upperKode])) {
					$rowErrs[] = ['kolom' => 'Kode', 'pesan' => 'Kode "' . $kode . '" sudah terdaftar di database.'];
				} elseif (isset($seenCodes[$upperKode])) {
					$rowErrs[] = ['kolom' => 'Kode', 'pesan' => 'Kode "' . $kode . '" duplikat di dalam file (sudah muncul di Baris ' . $seenCodes[$upperKode] . ').'];
				}
			}

			if (!empty($rowErrs)) {
				$errors[$rowNum] = $rowErrs;
				foreach ($rowErrs as $re) {
					$sol = ($re['kolom'] === 'Kode')
						? 'Ubah kode mapel agar unik dan maksimal 20 karakter (atau hapus baris yang sudah ada di aplikasi).'
						: 'Isi nama mata pelajaran maksimal 50 karakter.';
					$logs[] = [
						'level' => 'error',
						'row' => $rowNum,
						'identity' => $identity,
						'column' => $re['kolom'],
						'message' => $re['pesan'],
						'solution' => $sol
					];
				}
				continue;
			}

			$seenCodes[strtoupper($kode)] = $rowNum;
			$validRows[] = [
				'nama_mapel' => $nama,
				'kode' => $kode,
				'_meta_row' => $rowNum,
				'_meta_ident' => $identity
			];
		}

		$inserted = 0;
		if (count($validRows) > 0) {
			$normalizedRows = $this->normalizeBatchRows('master_mapel', $validRows, ['_meta_row', '_meta_ident'], true);
			foreach ($normalizedRows as $i => $normRow) {
				$rNum = $validRows[$i]['_meta_row'] ?? ($i + 2);
				$rIdent = $validRows[$i]['_meta_ident'] ?? '-';
				$res = $this->safeDbExecute(function () use ($normRow) {
					if (method_exists($this->db, 'insert')) {
						return $this->db->insert('master_mapel', $normRow);
					}
					return $this->master->create('master_mapel', [$normRow], true);
				});
				if ($res['ok']) {
					$inserted++;
				} else {
					$exp = $this->explainDbError($res['error'], 'Mata Pelajaran');
					$errors[$rNum] = [$exp['column'] => $exp['kendala']];
					$logs[] = [
						'level' => 'error',
						'row' => $rNum,
						'identity' => $rIdent,
						'column' => $exp['column'],
						'message' => $exp['kendala'],
						'solution' => $exp['solusi']
					];
				}
			}
		}

		$skipped = count($errors);
		$this->output_json([
			'status' => $inserted > 0 && $skipped === 0,
			'partial' => $inserted > 0 && $skipped > 0,
			'inserted' => $inserted,
			'skipped' => $skipped,
			'errors' => $errors,
			'log' => $logs
		]);
	}
}
