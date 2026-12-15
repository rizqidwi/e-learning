<div class="content-wrapper bg-white pt-3">
    <!-- Page Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row align-items-center mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <i class="fas fa-exchange-alt mr-2 text-warning"></i>
                        <?= $judul ?>
                    </h1>
                </div>
                <div class="col-sm-6 d-flex justify-content-end align-items-center">
                    <span class="badge badge-warning px-3 py-2 text-sm">
                        <i class="fas fa-graduation-cap mr-1"></i>
                        Tahun: <strong><?= $tp_active->tahun ?? '-' ?></strong> &nbsp;|&nbsp;
                        Sem: <strong><?= $smt_active->smt ?? '-' ?></strong>
                    </span>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <!-- Filter Card -->
            <div class="card card-warning card-outline my-shadow mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-filter mr-1"></i> Filter Data Nilai
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Filter 1: Tahun Pelajaran -->
                        <div class="col-md-4 col-sm-6 mb-2">
                            <label class="font-weight-bold text-sm">
                                <i class="fas fa-calendar-alt mr-1 text-warning"></i> Tahun Pelajaran
                            </label>
                            <select id="filter-tp" class="form-control form-control-sm select2" style="width:100%">
                                <?php foreach ($tp as $t): ?>
                                    <option value="<?= $t->id_tp ?>"
                                        <?= ($t->id_tp == $tp_active->id_tp) ? 'selected' : '' ?>>
                                        <?= $t->tahun ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Filter 2: Semester -->
                        <div class="col-md-4 col-sm-6 mb-2">
                            <label class="font-weight-bold text-sm">
                                <i class="fas fa-layer-group mr-1 text-warning"></i> Semester
                            </label>
                            <select id="filter-smt" class="form-control form-control-sm select2" style="width:100%">
                                <?php foreach ($smt as $s): ?>
                                    <option value="<?= $s->id_smt ?>"
                                        <?= ($s->id_smt == $smt_active->id_smt) ? 'selected' : '' ?>>
                                        Semester <?= $s->smt ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Filter 3: Mata Pelajaran -->
                        <div class="col-md-4 col-sm-6 mb-2">
                            <label class="font-weight-bold text-sm">
                                <i class="fas fa-book mr-1 text-warning"></i> Mata Pelajaran
                            </label>
                            <select id="filter-mapel" class="form-control form-control-sm select2" style="width:100%">
                                <?php foreach ($mapel as $km => $vm): ?>
                                    <option value="<?= $km ?>"><?= $vm ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Filter 4: Kelas -->
                        <div class="col-md-4 col-sm-6 mb-2">
                            <label class="font-weight-bold text-sm">
                                <i class="fas fa-school mr-1 text-warning"></i> Kelas
                            </label>
                            <select id="filter-kelas" class="form-control form-control-sm select2" style="width:100%">
                                <?php foreach ($kelas as $kk => $vk): ?>
                                    <option value="<?= $kk ?>"><?= $vk ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Filter 5: Siswa -->
                        <div class="col-md-4 col-sm-6 mb-2">
                            <label class="font-weight-bold text-sm">
                                <i class="fas fa-user-graduate mr-1 text-warning"></i> Siswa
                            </label>
                            <select id="filter-siswa" class="form-control form-control-sm select2" style="width:100%">
                                <option value="">Semua Siswa</option>
                            </select>
                        </div>

                        <!-- Tombol Filter -->
                        <div class="col-md-4 col-sm-6 mb-2 d-flex align-items-end">
                            <button id="btn-filter" class="btn btn-warning btn-sm mr-2" onclick="loadData()">
                                <i class="fas fa-search mr-1"></i> Tampilkan
                            </button>
                            <button id="btn-reset" class="btn btn-secondary btn-sm" onclick="resetFilter()">
                                <i class="fas fa-redo mr-1"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistik Ringkas -->
            <div class="row mb-3" id="stats-row" style="display:none!important">
                <div class="col-md-4">
                    <div class="info-box bg-warning my-shadow">
                        <span class="info-box-icon"><i class="fas fa-users"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Siswa Berpredikat C</span>
                            <span class="info-box-number" id="stat-total">0</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box bg-danger my-shadow">
                        <span class="info-box-icon"><i class="fas fa-file-alt"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Pada PTS (UTS)</span>
                            <span class="info-box-number" id="stat-pts">0</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box bg-orange my-shadow">
                        <span class="info-box-icon"><i class="fas fa-clipboard-list"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Pada PAS (UAS)</span>
                            <span class="info-box-number" id="stat-pas">0</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Data -->
            <div class="card card-default my-shadow mb-4">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-table mr-1"></i>
                        Daftar Nilai Berpredikat <span class="badge badge-warning px-2">C</span>
                    </h3>
                    <div class="card-tools">
                        <span id="loading-indicator" class="d-none">
                            <i class="fas fa-spinner fa-spin text-warning"></i> Memuat...
                        </span>
                        <button class="btn btn-tool" id="btn-auto-konversi" onclick="bukaAutoKonversi()" title="Konversi Otomatis Semua" style="display:none">
                            <i class="fas fa-magic text-primary"></i> <span class="d-none d-sm-inline">Konversi Otomatis</span>
                        </button>
                        <button class="btn btn-tool" id="btn-export" onclick="exportExcel()" title="Export ke Excel" style="display:none">
                            <i class="fas fa-file-excel text-success"></i> <span class="d-none d-sm-inline">Export</span>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="tbl-konversi" class="table table-bordered table-striped table-hover table-sm m-0">
                            <thead class="bg-warning">
                                <tr>
                                    <th class="text-center align-middle" style="min-width:40px">No</th>
                                    <th class="text-center align-middle" style="min-width:90px">NIS</th>
                                    <th class="align-middle" style="min-width:160px">Nama Siswa</th>
                                    <th class="text-center align-middle" style="min-width:100px">Kelas</th>
                                    <th class="align-middle" style="min-width:160px">Mata Pelajaran</th>
                                    <th class="text-center align-middle" style="min-width:70px" title="Nilai Harian">Harian</th>
                                    <th class="text-center align-middle" style="min-width:70px" title="Nilai UTS / PTS">PTS</th>
                                    <th class="text-center align-middle" style="min-width:70px" title="Nilai UAS / PAS">PAS</th>
                                    <th class="text-center align-middle" style="min-width:80px">Predikat</th>
                                    <th class="text-center align-middle" style="min-width:110px">Konv. Harian</th>
                                    <th class="text-center align-middle" style="min-width:110px">Konv. PTS</th>
                                    <th class="text-center align-middle" style="min-width:110px">Konv. PAS</th>
                                </tr>
                            </thead>
                            <tbody id="tbl-body">
                                <tr>
                                    <td colspan="11" class="text-center py-4 text-muted">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Gunakan filter di atas lalu klik <strong>Tampilkan</strong>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix" id="tbl-footer" style="display:none">
                    <small class="float-left text-muted" id="footer-info"></small>
                </div>
            </div>

        </div>
    </section>
</div>

<!-- Modal Konversi Otomatis (Bulk Random) -->
<div class="modal fade" id="modalAutoKonversi" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-magic mr-1"></i> Konversi Otomatis (Random)
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info py-2">
                    <i class="fas fa-info-circle mr-1"></i> Aksi ini akan memberikan nilai acak secara otomatis untuk <strong>seluruh siswa</strong> yang sedang tampil di tabel saat ini.
                </div>
                
                <div class="form-group mb-3">
                    <label class="font-weight-bold text-sm">Jenis Nilai yang Dikonversi</label>
                    <select id="auto-tipe" class="form-control form-control-sm">
                        <option value="all">Semua Nilai (Harian, PTS, dan PAS)</option>
                        <option value="har">Hanya Nilai Harian</option>
                        <option value="pts">Hanya Nilai PTS</option>
                        <option value="pas">Hanya Nilai PAS</option>
                    </select>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group mb-0">
                            <label class="font-weight-bold text-sm">Nilai Minimum <span class="text-danger">*</span></label>
                            <input type="number" id="auto-min" class="form-control form-control-sm" min="0" max="100" step="0.1" value="75">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group mb-0">
                            <label class="font-weight-bold text-sm">Nilai Maksimum <span class="text-danger">*</span></label>
                            <input type="number" id="auto-max" class="form-control form-control-sm" min="0" max="100" step="0.1" value="85">
                        </div>
                    </div>
                </div>
                <small class="text-muted mt-2 d-block">Sistem akan meraba nilai secara acak (desimal 1 angka) antara batas di atas.</small>

                <!-- Progress Bar -->
                <div id="auto-progress-container" class="mt-3 d-none">
                    <label class="font-weight-bold text-sm mb-1">Proses Konversi...</label>
                    <div class="progress" style="height: 20px;">
                        <div id="auto-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary btn-sm" id="btn-simpan-auto" onclick="simpanAutoKonversi()">
                    <i class="fas fa-bolt mr-1"></i> Eksekusi Otomatis
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konversi Nilai -->
<div class="modal fade" id="modalKonversi" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">
                    <i class="fas fa-exchange-alt mr-1"></i> Konversi Nilai
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-2">
                    <label class="font-weight-bold text-sm">Siswa</label>
                    <p class="mb-0 text-sm" id="modal-siswa">-</p>
                </div>
                <div class="form-group mb-2">
                    <label class="font-weight-bold text-sm">Mapel</label>
                    <p class="mb-0 text-sm" id="modal-mapel">-</p>
                </div>
                <div class="form-group mb-2">
                    <label class="font-weight-bold text-sm">Jenis Nilai</label>
                    <p class="mb-0 text-sm" id="modal-tipe">-</p>
                </div>
                <div class="form-group mb-2">
                    <label class="font-weight-bold text-sm">Nilai Sebelumnya</label>
                    <p class="mb-0 text-sm font-weight-bold text-danger" id="modal-nilai-lama">-</p>
                </div>
                <div class="form-group mb-0">
                    <label class="font-weight-bold text-sm">Nilai Baru <span class="text-danger">*</span></label>
                    <input type="number" id="modal-nilai-baru" class="form-control form-control-sm"
                           min="0" max="100" step="0.5" placeholder="Masukkan nilai (0-100)">
                    <small class="text-muted">Predikat: 90-100=A, 80-89=B, 70-79=C, 60-69=D, &lt;60=E</small>
                </div>
                <!-- Hidden fields -->
                <input type="hidden" id="modal-id-siswa">
                <input type="hidden" id="modal-id-mapel">
                <input type="hidden" id="modal-id-kelas">
                <input type="hidden" id="modal-id-tp">
                <input type="hidden" id="modal-id-smt">
                <input type="hidden" id="modal-tipe-hidden">
                <input type="hidden" id="modal-row-idx">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-warning btn-sm" id="btn-simpan-konversi" onclick="simpanKonversi()">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    const BASE      = '<?= base_url() ?>';
    const TP_ACTIVE = '<?= $tp_active->id_tp ?? '' ?>';
    const SMT_ACTIVE= '<?= $smt_active->id_smt ?? '' ?>';

    let tableData = [];

    $(document).ready(function () {
        // Init Select2
        $('.select2').select2({ theme: 'bootstrap4' });

        // Listener: saat kelas berubah, muat daftar siswa
        $('#filter-kelas').on('change', function () {
            loadSiswa($(this).val());
        });

        // Listener: saat tp/smt berubah, reload kelas
        $('#filter-tp, #filter-smt').on('change', function () {
            reloadKelas();
        });

        // Load data awal
        loadData();
    });

    /* ======================================================
       Reload kelas via AJAX (opsional - jika kelas bergantung tp/smt)
       ====================================================== */
    function reloadKelas() {
        $('#filter-kelas').html('<option value="">Semua Kelas</option>');
        $('#filter-siswa').html('<option value="">Semua Siswa</option>');
    }

    /* ======================================================
       Load daftar siswa berdasarkan kelas terpilih
       ====================================================== */
    function loadSiswa(idKelas) {
        const idTp  = $('#filter-tp').val()  || TP_ACTIVE;
        const idSmt = $('#filter-smt').val() || SMT_ACTIVE;

        if (!idKelas) {
            $('#filter-siswa').html('<option value="">Semua Siswa</option>');
            return;
        }

        $.ajax({
            url: BASE + 'konversinilai/getSiswa',
            type: 'GET',
            data: { id_tp: idTp, id_smt: idSmt, id_kelas: idKelas },
            success: function (res) {
                let html = '';
                res.forEach(function (s) {
                    html += `<option value="${s.id}">${s.nama}</option>`;
                });
                let $sel = $('#filter-siswa');
                $sel.html(html);
                if ($sel.data('select2')) {
                    $sel.trigger('change');
                }
            }
        });
    }

    /* ======================================================
       Load & render tabel data
       ====================================================== */
    function loadData() {
        const idTp    = $('#filter-tp').val()    || TP_ACTIVE;
        const idSmt   = $('#filter-smt').val()   || SMT_ACTIVE;
        const idMapel = $('#filter-mapel').val() || '';
        const idKelas = $('#filter-kelas').val() || '';
        const idSiswa = $('#filter-siswa').val() || '';

        $('#loading-indicator').removeClass('d-none');
        $('#tbl-body').html(`
            <tr>
                <td colspan="11" class="text-center py-3">
                    <i class="fas fa-spinner fa-spin text-warning mr-1"></i> Memuat data...
                </td>
            </tr>
        `);

        $.ajax({
            url: BASE + 'konversinilai/getData',
            type: 'GET',
            data: {
                id_tp:    idTp,
                id_smt:   idSmt,
                id_mapel: idMapel,
                id_kelas: idKelas,
                id_siswa: idSiswa
            },
            success: function (res) {
                $('#loading-indicator').addClass('d-none');
                tableData = res.data;
                renderTable(tableData);
                updateStats(tableData);

                if (tableData.length > 0) {
                    $('#btn-export').show();
                    $('#btn-auto-konversi').show();
                    $('#tbl-footer').show();
                    $('#stats-row').css('display', 'flex');
                } else {
                    $('#btn-export').hide();
                    $('#btn-auto-konversi').hide();
                    $('#tbl-footer').hide();
                    $('#stats-row').css('display', 'none');
                }
            },
            error: function () {
                $('#loading-indicator').addClass('d-none');
                $('#tbl-body').html(`
                    <tr>
                        <td colspan="11" class="text-center text-danger py-3">
                            <i class="fas fa-exclamation-triangle mr-1"></i> Gagal memuat data. Coba lagi.
                        </td>
                    </tr>
                `);
            }
        });
    }

    /* ======================================================
       Render tabel dari array data
       ====================================================== */
    function renderTable(data) {
        if (!data || data.length === 0) {
            $('#tbl-body').html(`
                <tr>
                    <td colspan="11" class="text-center py-4 text-muted">
                        <i class="fas fa-check-circle text-success mr-1"></i>
                        Tidak ada siswa dengan predikat <strong>C</strong> pada filter ini.
                    </td>
                </tr>
            `);
            $('#footer-info').text('');
            return;
        }

        let html = '';
        data.forEach(function (row, idx) {
            const predikatHar = getPredBadge(row.predikat_har ?? row.predikat ?? '-');
            const predikatPts = getPredBadge(row.predikat_pts ?? row.predikat ?? '-');
            const predikatPas = getPredBadge(row.predikat_pas ?? row.predikat ?? '-');

            html += `
            <tr id="row-${idx}">
                <td class="text-center">${row.no}</td>
                <td class="text-center">${row.nis}</td>
                <td>${escHtml(row.nama)}</td>
                <td class="text-center"><span class="badge badge-secondary">${escHtml(row.kelas)}</span></td>
                <td>${escHtml(row.mapel)}</td>
                <td class="text-center">${row.nhar !== '-' ? parseFloat(row.nhar).toFixed(1) : '-'}</td>
                <td class="text-center font-weight-bold" id="npts-${idx}">${row.npts !== '-' ? parseFloat(row.npts).toFixed(1) : '-'}</td>
                <td class="text-center font-weight-bold" id="npas-${idx}">${row.npas !== '-' ? parseFloat(row.npas).toFixed(1) : '-'}</td>
                <td class="text-center" id="pred-${idx}">
                    <span id="pred-har-${idx}">${predikatHar}</span>
                    <span id="pred-pts-${idx}">${predikatPts}</span>
                    <span id="pred-pas-${idx}">${predikatPas}</span>
                </td>
                <td class="text-center">
                    <button class="btn btn-xs btn-outline-info"
                        onclick="bukaKonversi(${idx}, 'har')"
                        title="Konversi nilai Harian">
                        <i class="fas fa-edit mr-1"></i> Har
                    </button>
                </td>
                <td class="text-center">
                    <button class="btn btn-xs btn-outline-warning"
                        onclick="bukaKonversi(${idx}, 'pts')"
                        title="Konversi nilai PTS (UTS)">
                        <i class="fas fa-edit mr-1"></i> PTS
                    </button>
                </td>
                <td class="text-center">
                    <button class="btn btn-xs btn-outline-danger"
                        onclick="bukaKonversi(${idx}, 'pas')"
                        title="Konversi nilai PAS (UAS)">
                        <i class="fas fa-edit mr-1"></i> PAS
                    </button>
                </td>
            </tr>`;
        });

        $('#tbl-body').html(html);
        $('#footer-info').text(`Menampilkan ${data.length} data siswa berpredikat C`);
    }

    /* ======================================================
       Update statistik ringkas
       ====================================================== */
    function updateStats(data) {
        let ptsCnt = 0, pasCnt = 0;
        data.forEach(function (r) {
            if ((r.predikat_pts ?? '').toUpperCase() === 'C') ptsCnt++;
            if ((r.predikat_pas ?? '').toUpperCase() === 'C') pasCnt++;
        });
        const unique = [...new Set(data.map(r => r.id_siswa))].length;
        $('#stat-total').text(unique);
        $('#stat-pts').text(ptsCnt);
        $('#stat-pas').text(pasCnt);
    }

    /* ======================================================
       Buka modal konversi
       ====================================================== */
    function bukaKonversi(idx, tipe) {
        const row = tableData[idx];
        if (!row) return;

        const idTp  = $('#filter-tp').val()  || TP_ACTIVE;
        const idSmt = $('#filter-smt').val() || SMT_ACTIVE;

        let nilaiLama = '-';
        let label = '';
        if (tipe === 'pts') {
            nilaiLama = row.npts;
            label = 'PTS (Ujian Tengah Semester)';
        } else if (tipe === 'pas') {
            nilaiLama = row.npas;
            label = 'PAS (Ujian Akhir Semester)';
        } else if (tipe === 'har') {
            nilaiLama = row.nhar;
            label = 'Nilai Harian (Pengetahuan & Keterampilan)';
        }

        $('#modal-siswa').text(row.nama + ' (' + row.nis + ')');
        $('#modal-mapel').text(row.mapel);
        $('#modal-tipe').text(label);
        $('#modal-nilai-lama').text(nilaiLama !== '-' ? nilaiLama : 'Belum ada nilai');
        $('#modal-nilai-baru').val(nilaiLama !== '-' ? nilaiLama : '');

        $('#modal-id-siswa').val(row.id_siswa);
        $('#modal-id-mapel').val(row.id_mapel);
        $('#modal-id-kelas').val(row.id_kelas);
        $('#modal-id-tp').val(idTp);
        $('#modal-id-smt').val(idSmt);
        $('#modal-tipe-hidden').val(tipe);
        $('#modal-row-idx').val(idx);

        $('#modalKonversi').modal('show');
        setTimeout(function () { $('#modal-nilai-baru').focus(); }, 400);
    }

    /* ======================================================
       Simpan nilai konversi
       ====================================================== */
    function simpanKonversi() {
        const nilBaru = parseFloat($('#modal-nilai-baru').val());
        if (isNaN(nilBaru) || nilBaru < 0 || nilBaru > 100) {
            toastr.warning('Nilai harus antara 0 sampai 100');
            $('#modal-nilai-baru').focus();
            return;
        }

        const payload = {
            id_siswa:   $('#modal-id-siswa').val(),
            id_mapel:   $('#modal-id-mapel').val(),
            id_kelas:   $('#modal-id-kelas').val(),
            id_tp:      $('#modal-id-tp').val(),
            id_smt:     $('#modal-id-smt').val(),
            tipe:       $('#modal-tipe-hidden').val(),
            nilai_baru: nilBaru
        };

        const idx  = parseInt($('#modal-row-idx').val());
        const tipe = payload.tipe;

        $('#btn-simpan-konversi').prop('disabled', true).html('<i class="fas fa-spin fa-spinner mr-1"></i> Menyimpan...');

        $.ajax({
            url: BASE + 'konversinilai/saveKonversi',
            type: 'POST',
            data: payload,
            success: function (res) {
                $('#btn-simpan-konversi').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan');
                if (res.status) {
                    toastr.success('Nilai berhasil dikonversi!');
                    $('#modalKonversi').modal('hide');

                    // Update tampilan tabel
                    if (tipe === 'har') {
                        $(`#row-${idx} td:nth-child(6)`).text(nilBaru.toFixed(1));
                        tableData[idx].nhar = nilBaru;
                        tableData[idx].predikat_har = res.predikat;
                        $(`#pred-har-${idx}`).html(getPredBadge(res.predikat));
                    } else if (tipe === 'pts') {
                        $(`#npts-${idx}`).text(nilBaru.toFixed(1));
                        tableData[idx].npts = nilBaru;
                        tableData[idx].predikat_pts = res.predikat;
                        $(`#pred-pts-${idx}`).html(getPredBadge(res.predikat));
                    } else {
                        $(`#npas-${idx}`).text(nilBaru.toFixed(1));
                        tableData[idx].npas = nilBaru;
                        tableData[idx].predikat_pas = res.predikat;
                        $(`#pred-pas-${idx}`).html(getPredBadge(res.predikat));
                    }
                    updateStats(tableData);
                } else {
                    toastr.error(res.message || 'Gagal menyimpan');
                }
            },
            error: function () {
                $('#btn-simpan-konversi').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan');
                toastr.error('Terjadi kesalahan. Coba lagi.');
            }
        });
    }

    /* ======================================================
       Reset filter ke nilai awal
       ====================================================== */
    function resetFilter() {
        $('#filter-tp').val(TP_ACTIVE).trigger('change');
        $('#filter-smt').val(SMT_ACTIVE).trigger('change');
        $('#filter-mapel').val('').trigger('change');
        $('#filter-kelas').val('').trigger('change');
        $('#filter-siswa').html('<option value="">Semua Siswa</option>').trigger('change');
        loadData();
    }

    /* ======================================================
       Export tabel ke Excel (memakai DataTables export)
       ====================================================== */
    function exportExcel() {
        if (!tableData || tableData.length === 0) {
            toastr.warning('Tidak ada data untuk di-export');
            return;
        }

        // Buat CSV sederhana
        const headers = ['No','NIS','Nama','Kelas','Mapel','Harian','PTS','PAS','Predikat PTS','Predikat PAS'];
        let csv = headers.join(';') + '\n';
        tableData.forEach(function (r) {
            csv += [
                r.no, r.nis,
                '"' + (r.nama||'').replace(/"/g,'""') + '"',
                '"' + (r.kelas||'').replace(/"/g,'""') + '"',
                '"' + (r.mapel||'').replace(/"/g,'""') + '"',
                r.nhar || '-',
                r.npts || '-',
                r.npas || '-',
                r.predikat_pts || r.predikat || '-',
                r.predikat_pas || r.predikat || '-'
            ].join(';') + '\n';
        });

        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const url  = window.URL.createObjectURL(blob);
        const a    = document.createElement('a');
        a.href     = url;
        a.download = 'konversi_nilai_predikat_c.csv';
        a.click();
        window.URL.revokeObjectURL(url);
    }

    /* ======================================================
       Konversi Otomatis Massal (Random)
       ====================================================== */
    function bukaAutoKonversi() {
        if (!tableData || tableData.length === 0) {
            toastr.warning('Tidak ada siswa berpredikat C pada tabel ini.');
            return;
        }
        $('#auto-progress-container').addClass('d-none');
        $('#auto-progress-bar').css('width', '0%').text('0%').attr('aria-valuenow', 0);
        $('#btn-simpan-auto').prop('disabled', false).html('<i class="fas fa-bolt mr-1"></i> Eksekusi Otomatis');
        $('#modalAutoKonversi').modal('show');
    }

    function simpanAutoKonversi() {
        const tipe = $('#auto-tipe').val();
        const min  = parseFloat($('#auto-min').val());
        const max  = parseFloat($('#auto-max').val());

        if (isNaN(min) || isNaN(max) || min < 0 || max > 100 || min > max) {
            toastr.warning('Rentang nilai tidak valid. Pastikan Min <= Max (0-100).');
            return;
        }

        let dataSiswa = [];
        tableData.forEach(function(row) {
            dataSiswa.push({
                id_siswa: row.id_siswa,
                id_mapel: row.id_mapel,
                id_kelas: row.id_kelas,
                id_tp:    $('#filter-tp').val()  || TP_ACTIVE,
                id_smt:   $('#filter-smt').val() || SMT_ACTIVE
            });
        });

        swal.fire({
            title: "Konfirmasi Eksekusi",
            text: `Konversi Otomatis akan merandom nilai untuk ${dataSiswa.length} siswa saat ini. Anda yakin?`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya, Eksekusi!",
            cancelButtonText: "Batal"
        }).then((result) => {
            if (result.value) {
                $('#btn-simpan-auto').prop('disabled', true).html('<i class="fas fa-spin fa-spinner mr-1"></i> Menyiapkan...');
                $('#auto-progress-container').removeClass('d-none');
                $('#auto-progress-bar').css('width', '0%').text('0%').attr('aria-valuenow', 0);

                const totalSiswa = dataSiswa.length;
                const chunkSize = 5; // Proses per 5 siswa agar loading bar bergerak mulus
                let currentIdx = 0;

                function processChunk() {
                    const chunk = dataSiswa.slice(currentIdx, currentIdx + chunkSize);
                    if (chunk.length === 0) {
                        // Selesai
                        $('#btn-simpan-auto').prop('disabled', false).html('<i class="fas fa-bolt mr-1"></i> Eksekusi Otomatis');
                        toastr.success('Konversi otomatis selesai!');
                        $('#modalAutoKonversi').modal('hide');
                        loadData();
                        return;
                    }

                    $.ajax({
                        url: BASE + 'konversinilai/bulkKonversi',
                        type: 'POST',
                        data: {
                            data_siswa: chunk,
                            tipe: tipe,
                            min: min,
                            max: max
                        },
                        success: function(res) {
                            if (res.status) {
                                currentIdx += chunk.length;
                                let pct = Math.round((currentIdx / totalSiswa) * 100);
                                if (pct > 100) pct = 100;
                                
                                $('#auto-progress-bar').css('width', pct + '%').text(pct + '%').attr('aria-valuenow', pct);
                                $('#btn-simpan-auto').html(`<i class="fas fa-spin fa-spinner mr-1"></i> Memproses ${pct}%`);
                                
                                // Lanjut chunk berikutnya
                                processChunk();
                            } else {
                                $('#btn-simpan-auto').prop('disabled', false).html('<i class="fas fa-bolt mr-1"></i> Eksekusi Otomatis');
                                toastr.error(res.message || 'Gagal eksekusi sebagian chunk.');
                            }
                        },
                        error: function(xhr, status, error) {
                            $('#btn-simpan-auto').prop('disabled', false).html('<i class="fas fa-bolt mr-1"></i> Eksekusi Otomatis');
                            toastr.error('Terjadi kesalahan pada server: ' + error);
                        }
                    });
                }

                // Mulai antrian
                processChunk();
            }
        });
    }

    /* ======================================================
       Helper: generate badge predikat
       ====================================================== */
    function getPredBadge(pred) {
        if (!pred || pred === '-') return '<span class="badge badge-light">-</span>';
        pred = pred.toString().trim().toUpperCase();
        const cls = {
            'A': 'badge-success',
            'B': 'badge-info',
            'C': 'badge-warning',
            'D': 'badge-danger',
            'E': 'badge-dark'
        };
        return `<span class="badge ${cls[pred] || 'badge-secondary'} px-2">${pred}</span>`;
    }

    /* ======================================================
       Helper: escape HTML
       ====================================================== */
    function escHtml(str) {
        if (!str) return '-';
        return String(str)
            .replace(/&/g,'&amp;')
            .replace(/</g,'&lt;')
            .replace(/>/g,'&gt;')
            .replace(/"/g,'&quot;');
    }

    /* ======================================================
       Enter key di modal => simpan
       ====================================================== */
    $('#modal-nilai-baru').on('keypress', function (e) {
        if (e.which === 13) simpanKonversi();
    });
</script>
