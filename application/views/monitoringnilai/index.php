<div class="content-wrapper bg-white pt-3">
    <!-- Page Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row align-items-center mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <i class="fas fa-clipboard-check mr-2 text-teal"></i>
                        <?= $judul ?>
                    </h1>
                    <small class="text-muted"><?= $subjudul ?></small>
                </div>
                <div class="col-sm-6 d-flex justify-content-sm-end align-items-center mt-2 mt-sm-0">
                    <?php if (!$is_admin): ?>
                        <span class="badge badge-info px-3 py-2 text-sm mr-2" id="badge-wali-kelas">
                            <i class="fas fa-school mr-1"></i>
                            Wali Kelas: <strong><?= htmlspecialchars($wali_kelas_nama ?? '-', ENT_QUOTES, 'UTF-8') ?></strong>
                        </span>
                    <?php endif; ?>
                    <span class="badge badge-teal bg-teal px-3 py-2 text-sm">
                        <i class="fas fa-graduation-cap mr-1"></i>
                        Tahun: <strong><?= htmlspecialchars($tp_active->tahun ?? '-', ENT_QUOTES, 'UTF-8') ?></strong> &nbsp;|&nbsp;
                        Sem: <strong><?= htmlspecialchars($smt_active->smt ?? '-', ENT_QUOTES, 'UTF-8') ?></strong>
                    </span>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <!-- Filter Card -->
            <div class="card card-teal card-outline my-shadow mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-filter mr-1"></i> Filter Monitoring Nilai
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Tahun Pelajaran -->
                        <div class="col-md-3 col-sm-6 mb-2">
                            <label class="font-weight-bold text-sm">Tahun Pelajaran</label>
                            <select id="filter-tp" class="form-control form-control-sm select2" style="width:100%">
                                <?php foreach ($tp as $t): ?>
                                    <option value="<?= $t->id_tp ?>" <?= ($t->id_tp == $tp_active->id_tp) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($t->tahun, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Semester -->
                        <div class="col-md-3 col-sm-6 mb-2">
                            <label class="font-weight-bold text-sm">Semester</label>
                            <select id="filter-smt" class="form-control form-control-sm select2" style="width:100%">
                                <?php foreach ($smt as $s): ?>
                                    <option value="<?= $s->id_smt ?>" <?= ($s->id_smt == $smt_active->id_smt) ? 'selected' : '' ?>>
                                        Semester <?= htmlspecialchars($s->smt, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Jenis Nilai -->
                        <div class="col-md-3 col-sm-6 mb-2">
                            <label class="font-weight-bold text-sm">Jenis Penilaian</label>
                            <select id="filter-jenis" class="form-control form-control-sm select2" style="width:100%">
                                <option value="all">Semua (Mapel &amp; Ekstra)</option>
                                <option value="mapel" selected>Semua Nilai Mapel (Harian, PTS, PAS)</option>
                                <option value="harian">Nilai Harian</option>
                                <option value="pts">Nilai PTS</option>
                                <option value="pas">Nilai PAS / Akhir</option>
                                <option value="ekstra">Nilai Ekstrakurikuler</option>
                            </select>
                        </div>

                        <!-- Status Input -->
                        <div class="col-md-3 col-sm-6 mb-2">
                            <label class="font-weight-bold text-sm">Status Pengisian</label>
                            <select id="filter-status" class="form-control form-control-sm select2" style="width:100%">
                                <option value="">Semua Status</option>
                                <option value="belum">Belum Input</option>
                                <option value="sebagian">Sebagian Terisi</option>
                                <option value="lengkap">Sudah Lengkap</option>
                            </select>
                        </div>

                        <!-- Guru Pengajar -->
                        <div class="col-md-4 col-sm-6 mb-2">
                            <label class="font-weight-bold text-sm">Guru Pengajar</label>
                            <select id="filter-guru" class="form-control form-control-sm select2" style="width:100%">
                                <option value="">Semua Guru</option>
                            </select>
                        </div>

                        <!-- Mata Pelajaran -->
                        <div class="col-md-4 col-sm-6 mb-2">
                            <label class="font-weight-bold text-sm">Mata Pelajaran / Ekstra</label>
                            <select id="filter-mapel" class="form-control form-control-sm select2" style="width:100%">
                                <option value="">Semua Mata Pelajaran</option>
                            </select>
                        </div>

                        <!-- Kelas -->
                        <?php if ($is_admin): ?>
                            <div class="col-md-4 col-sm-6 mb-2">
                                <label class="font-weight-bold text-sm">Kelas</label>
                                <select id="filter-kelas" class="form-control form-control-sm select2" style="width:100%">
                                    <option value="">Semua Kelas</option>
                                </select>
                            </div>
                        <?php else: ?>
                            <div class="col-md-4 col-sm-6 mb-2">
                                <label class="font-weight-bold text-sm">Kelas Binaan (Wali Kelas)</label>
                                <input type="text" id="display-wali-kelas" class="form-control form-control-sm"
                                       value="<?= htmlspecialchars($wali_kelas_nama ?? '-', ENT_QUOTES, 'UTF-8') ?>" readonly>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="row mt-2">
                        <div class="col-12 d-flex flex-wrap align-items-center justify-content-between">
                            <div>
                                <button id="btn-filter" class="btn btn-info btn-sm mr-1" onclick="loadData()">
                                    <i class="fas fa-search mr-1"></i> Tampilkan
                                </button>
                                <button id="btn-reset" class="btn btn-secondary btn-sm" onclick="resetFilter()">
                                    <i class="fas fa-redo mr-1"></i> Reset
                                </button>
                            </div>
                            <div class="mt-2 mt-sm-0">
                                <button id="btn-reminder-wa" class="btn btn-success btn-sm mr-1" onclick="openReminderModal()" style="display:none">
                                    <i class="fab fa-whatsapp mr-1"></i> Pengingat WhatsApp
                                </button>
                                <button id="btn-export" class="btn btn-success btn-sm" onclick="exportCsv()" style="display:none">
                                    <i class="fas fa-file-excel mr-1"></i> Export CSV
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alert info jika ada pesan khusus (misal bukan wali kelas di periode tsb) -->
            <div id="info-alert" class="alert alert-warning d-none">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                <span id="info-alert-text"></span>
            </div>

            <!-- Statistik Ringkas -->
            <div class="row mb-3">
                <div class="col-lg-3 col-6">
                    <div class="info-box my-shadow">
                        <span class="info-box-icon bg-info"><i class="fas fa-chalkboard-teacher"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Mapel / Kelas</span>
                            <span class="info-box-number" id="stat-total">0</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="info-box my-shadow" style="cursor:pointer" onclick="quickFilterStatus('lengkap')" title="Klik untuk filter Sudah Lengkap">
                        <span class="info-box-icon bg-success"><i class="fas fa-check-circle"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Sudah Lengkap</span>
                            <span class="info-box-number text-success" id="stat-lengkap">0</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="info-box my-shadow" style="cursor:pointer" onclick="quickFilterStatus('sebagian')" title="Klik untuk filter Sebagian Terisi">
                        <span class="info-box-icon bg-warning"><i class="fas fa-hourglass-half text-white"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Sebagian Terisi</span>
                            <span class="info-box-number text-warning" id="stat-sebagian">0</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="info-box my-shadow" style="cursor:pointer" onclick="quickFilterStatus('belum')" title="Klik untuk filter Belum Input">
                        <span class="info-box-icon bg-danger"><i class="fas fa-times-circle"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Belum Input</span>
                            <span class="info-box-number text-danger" id="stat-belum">0</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Card with Tabs -->
            <div class="card card-default card-tabs my-shadow mb-4">
                <div class="card-header p-0 pt-1 bg-light">
                    <div class="d-flex flex-wrap justify-content-between align-items-center pr-3">
                        <ul class="nav nav-tabs" id="monitoring-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="tab-detail-link" data-toggle="pill" href="#tab-detail" role="tab">
                                    <i class="fas fa-list-alt mr-1"></i> Daftar per Mapel &amp; Guru
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-rekap-link" data-toggle="pill" href="#tab-rekap" role="tab">
                                    <i class="fas fa-user-check mr-1"></i> Rekap per Guru Pengajar
                                </a>
                            </li>
                        </ul>
                        <div class="d-flex align-items-center py-1 pl-3">
                            <span id="loading-indicator" class="mr-3 d-none">
                                <i class="fas fa-spinner fa-spin text-info"></i> Memuat...
                            </span>
                            <div class="input-group input-group-sm" style="width: 230px;">
                                <input type="text" id="quick-search" class="form-control" placeholder="Cari guru / mapel / kelas...">
                                <div class="input-group-append">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="tab-content">
                        <!-- Tab 1: Daftar per Mapel & Guru -->
                        <div class="tab-pane fade show active" id="tab-detail" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover table-sm m-0">
                                    <thead class="bg-teal text-white">
                                        <tr>
                                            <th class="text-center align-middle" style="width:45px">No</th>
                                            <th class="align-middle" style="min-width:190px">Guru Pengajar</th>
                                            <th class="align-middle" style="min-width:190px">Mata Pelajaran / Ekstra</th>
                                            <th class="text-center align-middle" style="min-width:95px">Kelas</th>
                                            <th class="text-center align-middle" style="width:85px">Siswa</th>
                                            <th class="text-center align-middle" style="min-width:105px">Harian</th>
                                            <th class="text-center align-middle" style="min-width:105px">PTS</th>
                                            <th class="text-center align-middle" style="min-width:105px">PAS</th>
                                            <th class="text-center align-middle" style="min-width:120px">Status</th>
                                            <th class="text-center align-middle" style="width:95px">Detail</th>
                                            <th class="text-center align-middle" style="width:95px">Chat WA</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbl-body">
                                        <tr>
                                            <td colspan="11" class="text-center py-4 text-muted">
                                                <i class="fas fa-spinner fa-spin mr-1"></i> Memuat data...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Tab 2: Rekap per Guru -->
                        <div class="tab-pane fade" id="tab-rekap" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover table-sm m-0">
                                    <thead class="bg-secondary text-white">
                                        <tr>
                                            <th class="text-center align-middle" style="width:45px">No</th>
                                            <th class="align-middle" style="min-width:210px">Nama Guru Pengajar</th>
                                            <th class="text-center align-middle" style="width:110px">Total Diampu</th>
                                            <th class="text-center align-middle" style="width:110px">Sudah Lengkap</th>
                                            <th class="text-center align-middle" style="width:110px">Sebagian</th>
                                            <th class="text-center align-middle" style="width:110px">Belum Input</th>
                                            <th class="align-middle" style="min-width:170px">Progres Kelengkapan</th>
                                            <th class="text-center align-middle" style="width:95px">Detail</th>
                                            <th class="text-center align-middle" style="width:95px">Chat WA</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbl-rekap-body">
                                        <tr>
                                            <td colspan="9" class="text-center py-4 text-muted">Belum ada data.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer clearfix">
                    <small class="float-left text-muted" id="footer-info">-</small>
                </div>
            </div>

        </div>
    </section>
</div>

<!-- Modal Detail Siswa -->
<div class="modal fade" id="modalDetailSiswa" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-teal text-white">
                <h5 class="modal-title">
                    <i class="fas fa-users mr-1"></i> Detail Status Nilai Siswa
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <small class="text-muted d-block">Guru Pengajar</small>
                        <strong id="detail-guru">-</strong>
                    </div>
                    <div class="col-md-5">
                        <small class="text-muted d-block">Mata Pelajaran / Ekstra</small>
                        <strong id="detail-mapel">-</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block">Kelas</small>
                        <strong id="detail-kelas">-</strong>
                    </div>
                </div>

                <div class="mb-2 d-flex justify-content-between align-items-center">
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-secondary active" id="btn-det-all" onclick="filterDetailModal('all')">Semua Siswa</button>
                        <button type="button" class="btn btn-outline-danger" id="btn-det-missing" onclick="filterDetailModal('missing')">Belum Lengkap</button>
                    </div>
                    <small class="text-muted" id="detail-count-info"></small>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-sm m-0">
                        <thead class="bg-light" id="detail-thead"></thead>
                        <tbody id="detail-tbody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success btn-sm mr-auto" id="btn-detail-wa" onclick="sendWaDetail()">
                    <i class="fab fa-whatsapp mr-1"></i> Kirim Pengingat WA
                </button>
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pengingat WhatsApp -->
<div class="modal fade" id="modalReminderWa" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fab fa-whatsapp mr-1"></i> Pengingat WhatsApp Guru
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info py-2 mb-2">
                    <small>
                        <i class="fas fa-info-circle mr-1"></i>
                        Daftar guru yang nilainya belum lengkap sesuai filter aktif. Klik tombol
                        <strong>Kirim</strong> untuk membuka WhatsApp dengan pesan pengingat yang sudah terisi.
                    </small>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-sm m-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center" style="width:45px">No</th>
                                <th>Nama Guru</th>
                                <th class="text-center" style="width:100px">Belum</th>
                                <th class="text-center" style="width:100px">Sebagian</th>
                                <th class="text-center" style="width:150px">No. WhatsApp</th>
                                <th class="text-center" style="width:90px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="reminder-body"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <small class="text-muted mr-auto" id="reminder-info"></small>
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    const BASE_URL = '<?= base_url() ?>';
    const TP_ACTIVE = '<?= $tp_active->id_tp ?? '' ?>';
    const SMT_ACTIVE = '<?= $smt_active->id_smt ?? '' ?>';
    const IS_ADMIN = <?= $is_admin ? 'true' : 'false' ?>;
    const SCHOOL_NAME = <?= json_encode($setting->sekolah ?? 'e-learning') ?>;
    const TP_LABEL = <?= json_encode($tp_active->tahun ?? '-') ?>;
    const SMT_LABEL = <?= json_encode($smt_active->smt ?? '-') ?>;

    let rawRows = [];
    let rawRekapGuru = [];
    let detailSiswaRows = [];
    let detailSiswaTipe = 'mapel';
    let detailFilterMode = 'all';
    let currentDetailRow = null;

    $(document).ready(function () {
        $('.select2').select2({ theme: 'bootstrap4' });

        $('#filter-tp, #filter-smt, #filter-jenis').on('change', function () {
            loadData(true);
        });

        $('#filter-guru, #filter-mapel, #filter-kelas, #filter-status').on('change', function () {
            loadData(false);
        });

        $('#quick-search').on('input', function () {
            renderFilteredViews();
        });

        loadData(true);
    });

    function loadData(refreshDropdowns = false) {
        const idTp = $('#filter-tp').val() || TP_ACTIVE;
        const idSmt = $('#filter-smt').val() || SMT_ACTIVE;
        const jenis = $('#filter-jenis').val() || 'mapel';
        const idGuru = refreshDropdowns ? '' : ($('#filter-guru').val() || '');
        const idMapel = refreshDropdowns ? '' : ($('#filter-mapel').val() || '');
        const idKelas = refreshDropdowns ? '' : ($('#filter-kelas').val() || '');
        const status = $('#filter-status').val() || '';

        $('#loading-indicator').removeClass('d-none');

        $.ajax({
            url: BASE_URL + 'monitoringnilai/getData',
            type: 'GET',
            data: {
                id_tp: idTp,
                id_smt: idSmt,
                jenis: jenis,
                id_guru: idGuru,
                id_mapel: idMapel,
                id_kelas: idKelas,
                status: status
            },
            success: function (res) {
                $('#loading-indicator').addClass('d-none');

                if (res.message) {
                    $('#info-alert-text').text(res.message);
                    $('#info-alert').removeClass('d-none');
                } else {
                    $('#info-alert').addClass('d-none');
                }

                if (!IS_ADMIN && res.kelas_wali_nama) {
                    $('#display-wali-kelas').val(res.kelas_wali_nama);
                }

                if (refreshDropdowns && res.options) {
                    populateSelect('#filter-guru', res.options.guru, 'Semua Guru', idGuru);
                    populateSelect('#filter-mapel', res.options.mapel, 'Semua Mata Pelajaran', idMapel);
                    if (IS_ADMIN) {
                        populateSelect('#filter-kelas', res.options.kelas, 'Semua Kelas', idKelas);
                    }
                }

                rawRows = res.rows || [];
                rawRekapGuru = res.rekap_guru || [];
                updateStats(res.summary || {});
                renderFilteredViews();
            },
            error: function () {
                $('#loading-indicator').addClass('d-none');
                $('#tbl-body').html('<tr><td colspan="11" class="text-center text-danger py-4"><i class="fas fa-exclamation-triangle mr-1"></i> Gagal memuat data. Silakan coba lagi.</td></tr>');
            }
        });
    }

    function populateSelect(selector, optionsObj, defaultLabel, selectedVal) {
        let html = `<option value="">${defaultLabel}</option>`;
        if (optionsObj) {
            Object.keys(optionsObj).forEach(function (k) {
                const sel = (String(k) === String(selectedVal)) ? 'selected' : '';
                html += `<option value="${escHtml(k)}" ${sel}>${escHtml(optionsObj[k])}</option>`;
            });
        }
        const $el = $(selector);
        $el.html(html);
        $el.val(selectedVal || '').trigger('change.select2');
    }

    function updateStats(summary) {
        $('#stat-total').text(summary.total || 0);
        $('#stat-lengkap').text(summary.lengkap || 0);
        $('#stat-sebagian').text(summary.sebagian || 0);
        $('#stat-belum').text(summary.belum || 0);
    }

    function renderFilteredViews() {
        const q = ($('#quick-search').val() || '').trim().toLowerCase();

        const filteredRows = q === '' ? rawRows : rawRows.filter(function (r) {
            return (r.nama_guru || '').toLowerCase().includes(q)
                || (r.nama_mapel || '').toLowerCase().includes(q)
                || (r.nama_kelas || '').toLowerCase().includes(q);
        });

        const filteredRekap = q === '' ? rawRekapGuru : rawRekapGuru.filter(function (g) {
            return (g.nama_guru || '').toLowerCase().includes(q);
        });

        renderDetailTable(filteredRows);
        renderRekapTable(filteredRekap);

        if (filteredRows.length > 0) {
            $('#btn-export').show();
        } else {
            $('#btn-export').hide();
        }

        const hasIncomplete = filteredRows.some(function (r) {
            return r.status === 'belum' || r.status === 'sebagian';
        });
        $('#btn-reminder-wa').toggle(hasIncomplete);

        $('#footer-info').text(`Menampilkan ${filteredRows.length} dari ${rawRows.length} penugasan guru & mata pelajaran`);
    }

    function renderProgressBadge(terisi, total, isApplicable) {
        if (!isApplicable) {
            return '<span class="text-muted">-</span>';
        }
        if (total <= 0) {
            return '<span class="badge badge-secondary">0/0</span>';
        }
        let cls = 'badge-danger';
        let icon = 'fa-times';
        if (terisi >= total) {
            cls = 'badge-success';
            icon = 'fa-check';
        } else if (terisi > 0) {
            cls = 'badge-warning';
            icon = 'fa-exclamation';
        }
        return `<span class="badge ${cls} px-2 py-1"><i class="fas ${icon} mr-1"></i>${terisi}/${total}</span>`;
    }

    function renderStatusBadge(status) {
        if (status === 'lengkap') {
            return '<span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i>Sudah Lengkap</span>';
        }
        if (status === 'sebagian') {
            return '<span class="badge badge-warning px-2 py-1"><i class="fas fa-hourglass-half mr-1"></i>Sebagian</span>';
        }
        if (status === 'kosong') {
            return '<span class="badge badge-secondary px-2 py-1">Kelas Kosong</span>';
        }
        return '<span class="badge badge-danger px-2 py-1"><i class="fas fa-times-circle mr-1"></i>Belum Input</span>';
    }

    function renderDetailTable(rows) {
        if (!rows || rows.length === 0) {
            $('#tbl-body').html('<tr><td colspan="11" class="text-center py-4 text-muted"><i class="fas fa-info-circle mr-1"></i> Tidak ada data yang sesuai dengan filter.</td></tr>');
            return;
        }

        let html = '';
        rows.forEach(function (r, idx) {
            const isEkstra = r.tipe === 'ekstra';
            const mapelBadge = isEkstra
                ? '<span class="badge badge-purple bg-purple mr-1">Ekstra</span>'
                : '';

            const colHarian = isEkstra
                ? `<span class="text-muted text-xs">Ekstra:</span> ${renderProgressBadge(r.ekstra_terisi, r.total_siswa, true)}`
                : renderProgressBadge(r.harian_terisi, r.total_siswa, true);
            const colPts = renderProgressBadge(r.pts_terisi, r.total_siswa, !isEkstra);
            const colPas = renderProgressBadge(r.pas_terisi, r.total_siswa, !isEkstra);

            const globalIdx = rawRows.indexOf(r);
            const waBtn = (r.status === 'lengkap' || r.status === 'kosong')
                ? '<span class="text-muted">-</span>'
                : `<button type="button" class="btn btn-xs btn-outline-success btn-block" onclick="sendWaRow(${globalIdx})" title="Kirim pengingat WhatsApp">
                        <i class="fab fa-whatsapp mr-1"></i> WA
                   </button>`;

            html += `
                <tr>
                    <td class="text-center align-middle">${idx + 1}</td>
                    <td class="align-middle font-weight-bold">${escHtml(r.nama_guru)}</td>
                    <td class="align-middle">${mapelBadge}${escHtml(r.nama_mapel)}</td>
                    <td class="text-center align-middle"><span class="badge badge-secondary px-2">${escHtml(r.nama_kelas)}</span></td>
                    <td class="text-center align-middle">${r.total_siswa}</td>
                    <td class="text-center align-middle">${colHarian}</td>
                    <td class="text-center align-middle">${colPts}</td>
                    <td class="text-center align-middle">${colPas}</td>
                    <td class="text-center align-middle">${renderStatusBadge(r.status)}</td>
                    <td class="text-center align-middle">
                        <button type="button" class="btn btn-xs btn-outline-info btn-block" onclick="openDetailSiswa(${globalIdx})" title="Lihat daftar siswa">
                            <i class="fas fa-eye mr-1"></i> Detail
                        </button>
                    </td>
                    <td class="text-center align-middle">${waBtn}</td>
                </tr>
            `;
        });
        $('#tbl-body').html(html);
    }

    function renderRekapTable(rekap) {
        if (!rekap || rekap.length === 0) {
            $('#tbl-rekap-body').html('<tr><td colspan="9" class="text-center py-4 text-muted">Tidak ada data rekap guru.</td></tr>');
            return;
        }

        let html = '';
        rekap.forEach(function (g, idx) {
            const denom = Math.max(1, g.total - (g.kosong || 0));
            const pct = Math.round((g.lengkap / denom) * 100);
            let barClass = 'bg-danger';
            if (pct === 100) barClass = 'bg-success';
            else if (pct > 0 || g.sebagian > 0) barClass = 'bg-warning';

            const waBtn = ((g.belum || 0) + (g.sebagian || 0)) > 0
                ? `<button type="button" class="btn btn-xs btn-outline-success btn-block" onclick="sendWaGuru('${escHtml(g.id_guru)}')" title="Kirim pengingat WhatsApp">
                        <i class="fab fa-whatsapp mr-1"></i> WA
                   </button>`
                : '<span class="text-muted">-</span>';

            html += `
                <tr>
                    <td class="text-center align-middle">${idx + 1}</td>
                    <td class="align-middle font-weight-bold">${escHtml(g.nama_guru)}</td>
                    <td class="text-center align-middle"><span class="badge badge-info px-2">${g.total}</span></td>
                    <td class="text-center align-middle"><span class="badge badge-success px-2">${g.lengkap}</span></td>
                    <td class="text-center align-middle"><span class="badge badge-warning px-2">${g.sebagian}</span></td>
                    <td class="text-center align-middle"><span class="badge badge-danger px-2">${g.belum}</span></td>
                    <td class="align-middle">
                        <div class="progress progress-sm">
                            <div class="progress-bar ${barClass}" style="width: ${pct}%"></div>
                        </div>
                        <small class="text-muted">${pct}% lengkap (${g.lengkap}/${denom})</small>
                    </td>
                    <td class="text-center align-middle">
                        <button type="button" class="btn btn-xs btn-outline-primary btn-block" onclick="filterByGuru('${escHtml(g.id_guru)}')">
                            <i class="fas fa-filter mr-1"></i> Detail
                        </button>
                    </td>
                    <td class="text-center align-middle">${waBtn}</td>
                </tr>
            `;
        });
        $('#tbl-rekap-body').html(html);
    }

    function filterByGuru(idGuru) {
        $('#filter-guru').val(idGuru).trigger('change');
        $('#tab-detail-link').tab('show');
    }

    function quickFilterStatus(statusVal) {
        const current = $('#filter-status').val();
        const nextVal = (current === statusVal) ? '' : statusVal;
        $('#filter-status').val(nextVal).trigger('change');
        $('#tab-detail-link').tab('show');
    }

    function resetFilter() {
        $('#quick-search').val('');
        $('#filter-tp').val(TP_ACTIVE).trigger('change.select2');
        $('#filter-smt').val(SMT_ACTIVE).trigger('change.select2');
        $('#filter-jenis').val('mapel').trigger('change.select2');
        $('#filter-status').val('').trigger('change.select2');
        $('#filter-guru').val('').trigger('change.select2');
        $('#filter-mapel').val('').trigger('change.select2');
        if (IS_ADMIN) {
            $('#filter-kelas').val('').trigger('change.select2');
        }
        loadData(true);
    }

    function openDetailSiswa(rowIdx) {
        const row = rawRows[rowIdx];
        if (!row) return;
        currentDetailRow = row;
        detailSiswaRows = [];

        $('#detail-guru').text(row.nama_guru || '-');
        $('#detail-mapel').text((row.tipe === 'ekstra' ? '[Ekstra] ' : '') + (row.nama_mapel || '-'));
        $('#detail-kelas').text(row.nama_kelas || '-');
        $('#detail-tbody').html('<tr><td colspan="6" class="text-center py-3"><i class="fas fa-spinner fa-spin mr-1"></i> Memuat data siswa...</td></tr>');
        detailFilterMode = 'all';
        $('#btn-det-all').addClass('active');
        $('#btn-det-missing').removeClass('active');
        $('#modalDetailSiswa').modal('show');

        $.ajax({
            url: BASE_URL + 'monitoringnilai/getDetailSiswa',
            type: 'GET',
            data: {
                id_tp: $('#filter-tp').val() || TP_ACTIVE,
                id_smt: $('#filter-smt').val() || SMT_ACTIVE,
                tipe: row.tipe,
                id_mapel: row.id_mapel,
                id_kelas: row.id_kelas
            },
            success: function (res) {
                if (!res.status) {
                    $('#detail-tbody').html(`<tr><td colspan="6" class="text-center text-danger py-3">${escHtml(res.message || 'Gagal memuat data.')}</td></tr>`);
                    return;
                }
                detailSiswaTipe = res.tipe || 'mapel';
                detailSiswaRows = res.data || [];
                renderDetailSiswaModal();
            },
            error: function () {
                $('#detail-tbody').html('<tr><td colspan="6" class="text-center text-danger py-3">Terjadi kesalahan saat mengambil detail siswa.</td></tr>');
            }
        });
    }

    function filterDetailModal(mode) {
        detailFilterMode = mode;
        $('#btn-det-all').toggleClass('active', mode === 'all');
        $('#btn-det-missing').toggleClass('active', mode === 'missing');
        renderDetailSiswaModal();
    }

    function renderDetailSiswaModal() {
        const isEkstra = detailSiswaTipe === 'ekstra';
        if (isEkstra) {
            $('#detail-thead').html(`
                <tr>
                    <th class="text-center" style="width:45px">No</th>
                    <th class="text-center" style="width:110px">NIS</th>
                    <th>Nama Siswa</th>
                    <th class="text-center" style="width:110px">Nilai Ekstra</th>
                    <th class="text-center" style="width:90px">Predikat</th>
                </tr>
            `);
        } else {
            $('#detail-thead').html(`
                <tr>
                    <th class="text-center" style="width:45px">No</th>
                    <th class="text-center" style="width:110px">NIS</th>
                    <th>Nama Siswa</th>
                    <th class="text-center" style="width:105px">Harian</th>
                    <th class="text-center" style="width:105px">PTS</th>
                    <th class="text-center" style="width:105px">PAS</th>
                </tr>
            `);
        }

        const list = detailFilterMode === 'missing'
            ? detailSiswaRows.filter(function (s) {
                if (isEkstra) return !s.ekstra_ok;
                return !s.harian_ok || !s.pts_ok || !s.pas_ok;
            })
            : detailSiswaRows;

        $('#detail-count-info').text(`Menampilkan ${list.length} dari ${detailSiswaRows.length} siswa`);

        if (list.length === 0) {
            const cols = isEkstra ? 5 : 6;
            $('#detail-tbody').html(`<tr><td colspan="${cols}" class="text-center py-3 text-muted">Tidak ada data siswa.</td></tr>`);
            return;
        }

        let html = '';
        list.forEach(function (s, idx) {
            if (isEkstra) {
                const badgeEks = s.ekstra_ok
                    ? `<span class="badge badge-success"><i class="fas fa-check mr-1"></i>${s.ekstra_nilai}</span>`
                    : '<span class="badge badge-danger"><i class="fas fa-times mr-1"></i>Belum</span>';
                html += `
                    <tr>
                        <td class="text-center">${idx + 1}</td>
                        <td class="text-center">${escHtml(s.nis)}</td>
                        <td>${escHtml(s.nama)}</td>
                        <td class="text-center">${badgeEks}</td>
                        <td class="text-center">${escHtml(s.ekstra_predikat)}</td>
                    </tr>
                `;
            } else {
                const badgeHar = s.harian_ok
                    ? `<span class="badge badge-success"><i class="fas fa-check mr-1"></i>${s.harian_nilai}</span>`
                    : '<span class="badge badge-danger"><i class="fas fa-times mr-1"></i>Belum</span>';
                const badgePts = s.pts_ok
                    ? `<span class="badge badge-success"><i class="fas fa-check mr-1"></i>${s.pts_nilai}</span>`
                    : '<span class="badge badge-danger"><i class="fas fa-times mr-1"></i>Belum</span>';
                const badgePas = s.pas_ok
                    ? `<span class="badge badge-success"><i class="fas fa-check mr-1"></i>${s.pas_nilai}</span>`
                    : '<span class="badge badge-danger"><i class="fas fa-times mr-1"></i>Belum</span>';
                html += `
                    <tr>
                        <td class="text-center">${idx + 1}</td>
                        <td class="text-center">${escHtml(s.nis)}</td>
                        <td>${escHtml(s.nama)}</td>
                        <td class="text-center">${badgeHar}</td>
                        <td class="text-center">${badgePts}</td>
                        <td class="text-center">${badgePas}</td>
                    </tr>
                `;
            }
        });
        $('#detail-tbody').html(html);
    }

    function statusText(status) {
        if (status === 'lengkap') return 'sudah lengkap';
        if (status === 'sebagian') return 'sebagian terisi';
        if (status === 'kosong') return 'kelas kosong';
        return 'belum input';
    }

    function normalizeWaNumber(phone) {
        let n = String(phone || '').replace(/[^0-9]/g, '');
        if (n === '') return '';
        if (n.indexOf('0') === 0) {
            n = '62' + n.substring(1);
        } else if (n.indexOf('62') !== 0) {
            n = '62' + n;
        }
        return n;
    }

    function waNumberLabel(phone) {
        const n = normalizeWaNumber(phone);
        if (!n) {
            return '<span class="badge badge-danger">Belum diisi</span>';
        }
        return '<span class="badge badge-success">+' + escHtml(n) + '</span>';
    }

    function buildReminderMessage(namaGuru, items) {
        const lines = [];
        lines.push('*Pengingat Input Nilai*');
        lines.push('Assalamualaikum Bapak/Ibu ' + (namaGuru || 'Guru') + ',');
        lines.push('');
        lines.push('Kami mengingatkan bahwa input nilai berikut belum lengkap pada TP ' + TP_LABEL + ' Semester ' + SMT_LABEL + ':');
        const maxItems = 15;
        items.slice(0, maxItems).forEach(function (item) {
            lines.push('- ' + item);
        });
        if (items.length > maxItems) {
            lines.push('- dan ' + (items.length - maxItems) + ' penugasan lainnya');
        }
        lines.push('');
        lines.push('Mohon segera melengkapi melalui aplikasi e-learning ' + SCHOOL_NAME + '.');
        lines.push('Terima kasih.');
        return lines.join('\n');
    }

    function openWhatsApp(phone, message, guruName) {
        const num = normalizeWaNumber(phone);
        if (!num) {
            const msg = 'Nomor WhatsApp ' + (guruName || 'guru') + ' belum diisi. Lengkapi melalui menu Perbarui Data Guru.';
            if (typeof toastr !== 'undefined') {
                toastr.warning(msg);
            } else {
                alert(msg);
            }
            return false;
        }
        window.open('https://wa.me/' + num + '?text=' + encodeURIComponent(message), '_blank');
        return true;
    }

    function incompleteItemsForGuru(idGuru) {
        return rawRows.filter(function (r) {
            return String(r.id_guru) === String(idGuru) && (r.status === 'belum' || r.status === 'sebagian');
        }).map(function (r) {
            const tipe = r.tipe === 'ekstra' ? '[Ekstra] ' : '';
            return tipe + r.nama_mapel + ' - ' + r.nama_kelas + ' (' + statusText(r.status) + ')';
        });
    }

    function sendWaGuru(idGuru) {
        const rekap = rawRekapGuru.find(function (g) {
            return String(g.id_guru) === String(idGuru);
        });
        const namaGuru = rekap ? rekap.nama_guru : '';
        const noHp = rekap ? rekap.no_hp : '';
        const items = incompleteItemsForGuru(idGuru);
        if (items.length === 0) {
            if (typeof toastr !== 'undefined') toastr.info('Semua nilai ' + (namaGuru || 'guru ini') + ' sudah lengkap.');
            return;
        }
        openWhatsApp(noHp, buildReminderMessage(namaGuru, items), namaGuru);
    }

    function sendWaRow(rowIdx) {
        const row = rawRows[rowIdx];
        if (!row) return;
        const items = incompleteItemsForGuru(row.id_guru);
        const label = (row.tipe === 'ekstra' ? '[Ekstra] ' : '') + row.nama_mapel + ' - ' + row.nama_kelas + ' (' + statusText(row.status) + ')';
        openWhatsApp(row.no_hp, buildReminderMessage(row.nama_guru, items.length > 0 ? items : [label]), row.nama_guru);
    }

    function sendWaDetail() {
        const row = currentDetailRow;
        if (!row) return;
        const isEkstra = detailSiswaTipe === 'ekstra';
        const missing = detailSiswaRows.filter(function (s) {
            return isEkstra ? !s.ekstra_ok : (!s.harian_ok || !s.pts_ok || !s.pas_ok);
        }).length;
        const total = detailSiswaRows.length;
        let label = (isEkstra ? '[Ekstra] ' : '') + row.nama_mapel + ' - ' + row.nama_kelas;
        if (total > 0) {
            label += ' (' + missing + ' dari ' + total + ' siswa belum lengkap)';
        }
        openWhatsApp(row.no_hp, buildReminderMessage(row.nama_guru, [label]), row.nama_guru);
    }

    function openReminderModal() {
        const list = rawRekapGuru.filter(function (g) {
            return ((g.belum || 0) + (g.sebagian || 0)) > 0;
        });

        if (list.length === 0) {
            if (typeof toastr !== 'undefined') toastr.info('Tidak ada guru dengan nilai belum lengkap pada filter ini.');
            return;
        }

        let html = '';
        let withoutNumber = 0;
        list.forEach(function (g, idx) {
            if (!normalizeWaNumber(g.no_hp)) withoutNumber++;
            html += `
                <tr>
                    <td class="text-center align-middle">${idx + 1}</td>
                    <td class="align-middle font-weight-bold">${escHtml(g.nama_guru)}</td>
                    <td class="text-center align-middle"><span class="badge badge-danger">${g.belum || 0}</span></td>
                    <td class="text-center align-middle"><span class="badge badge-warning">${g.sebagian || 0}</span></td>
                    <td class="text-center align-middle">${waNumberLabel(g.no_hp)}</td>
                    <td class="text-center align-middle">
                        <button type="button" class="btn btn-xs btn-success" onclick="sendWaGuru('${escHtml(g.id_guru)}')">
                            <i class="fab fa-whatsapp mr-1"></i> Kirim
                        </button>
                    </td>
                </tr>
            `;
        });

        $('#reminder-body').html(html);
        $('#reminder-info').text(list.length + ' guru perlu diingatkan' + (withoutNumber > 0 ? ' • ' + withoutNumber + ' belum memiliki nomor WhatsApp' : ''));
        $('#modalReminderWa').modal('show');
    }

    function exportCsv() {
        if (!rawRows || rawRows.length === 0) {
            toastr.warning('Tidak ada data untuk di-export.');
            return;
        }
        const headers = ['No', 'Guru Pengajar', 'Jenis', 'Mata Pelajaran/Ekstra', 'Kelas', 'Jumlah Siswa', 'Harian Terisi', 'PTS Terisi', 'PAS Terisi', 'Ekstra Terisi', 'Status'];
        let csv = headers.join(';') + '\n';
        rawRows.forEach(function (r, idx) {
            const statusLabel = r.status === 'lengkap' ? 'Sudah Lengkap' : (r.status === 'sebagian' ? 'Sebagian' : (r.status === 'kosong' ? 'Kelas Kosong' : 'Belum Input'));
            csv += [
                idx + 1,
                '"' + (r.nama_guru || '').replace(/"/g, '""') + '"',
                r.tipe === 'ekstra' ? 'Ekstrakurikuler' : 'Mata Pelajaran',
                '"' + (r.nama_mapel || '').replace(/"/g, '""') + '"',
                '"' + (r.nama_kelas || '').replace(/"/g, '""') + '"',
                r.total_siswa,
                r.tipe === 'ekstra' ? '-' : r.harian_terisi,
                r.tipe === 'ekstra' ? '-' : r.pts_terisi,
                r.tipe === 'ekstra' ? '-' : r.pas_terisi,
                r.tipe === 'ekstra' ? r.ekstra_terisi : '-',
                statusLabel
            ].join(';') + '\n';
        });

        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'monitoring_input_nilai.csv';
        a.click();
        window.URL.revokeObjectURL(url);
    }

    function escHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }
</script>
