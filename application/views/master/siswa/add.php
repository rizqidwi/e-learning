<div class="content-wrapper bg-white pt-4">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row justify-content-between mx-1">
                <h1><?= $subjudul ?> <?= isset($kelas) ? 'Kelas '.$kelas->nama_kelas : ''?></h1>
                <button onclick="window.history.back();" type="button" class="btn btn-sm btn-danger float-right">
                    <i class="fas fa-arrow-circle-left"></i><span
                            class="d-none d-sm-inline-block ml-1">Kembali</span>
                </button>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <br>
            <div class="col-lg-12 p-0">
                <div class="alert alert-default-danger shadow align-content-center" role="alert">
                    <strong>Catatan!</strong> untuk import data dari file excel, silahkan download templatenya terlebih
                    dahulu.
                </div>
            </div>
            <div class="col-lg-12 p-0">
                <?php $this->load->view('_templates/import_guide', ['guide_type' => 'siswa']); ?>
            </div>

            <div class="card my-shadow mb-4">
                <div class="card-header">
                    <h6 class="card-title">File Excel</h6>
                </div>
                <div class="card-body excel">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-4 mb-3">
                            <?php $url = 'uploads/import/format/format_siswa.xlsx'; ?>
                            <a href="<?= base_url() . $url ?>" class="btn-success btn w-100">
                                <i class="fas fa-download"></i><span class="ml-2">Download Template</span>
                            </a>
                        </div>
                        <div class="col-8 col-md-5 mb-3">
                            <div class="custom-file">
                                <input type="file" name="upload_file" class="custom-file-input"
                                       accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                                       id="input-file-events-excel">
                                <label class="custom-file-label" for="input-file-events-excel">Pilih file Excel</label>
                            </div>
                        </div>
                        <div class="col-4 col-md-3 mb-3">
                            <?= form_open('', array('id' => 'formUpload')); ?>
                            <button id="submit-excel" name="preview" type="submit"
                                    class="btn btn-primary card-tools w-100" disabled="disabled">
                                <i class="fas fa-upload mr-2"></i> Up<span class="d-none d-sm-inline-block">load</span>
                            </button>
                            <?= form_close(); ?>
                        </div>
                    </div>

                    <?php if (isset($kelas)) : ?>
                        <div><p class="text-md"><i>Siswa akan otomatis masuk ke <b>Kelas: <?=$kelas->nama_kelas?></b></i></p></div>
                    <?php endif; ?>

                    <div class="alert alert-default-danger d-none" id="error-excel"></div>

                    <?php $this->load->view('_templates/import_log', ['log_title' => 'Log Upload & Import Data Siswa']); ?>

                    <p class="mt-3 mb-1 text-bold">Preview</p>
                    <div class="pb-3 border-top">
                        <div class="table-responsive">
                            <table id="tableprev" class="mb-4 table table-sm table-striped table-bordered nowrap w-100"></table>
                            <div class="mx-2" id="file-preview">Pastikan anda telah mengisi format yang telah disediakan.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript" src="<?= base_url() ?>/assets/app/js/FileSaver.min.js"></script>
<script type="text/javascript" src="<?= base_url() ?>/assets/app/js/excel/exceljs.js"></script>
<script type="text/javascript" src="<?= base_url() ?>/assets/app/js/excel/js-excel-template.min.js"></script>

<script>
    const idKelasAktif = '<?= isset($kelas) ? $kelas->id_kelas : 0 ?>';
    let dataSiswa = [];
    let keysExcel = 45;
    let errorSiswa = [];

    $(document).ready(function () {
        ajaxcsrf();
        bsCustomFileInput.init()

        $('#input-file-events-excel').on('change', async function(e) {
            var files = e.target.files || [];
            if (!files.length) return;

            $('#tableprev').html('')
            $('#error-excel').addClass('d-none').html('')
            const logger = ImportLogger.get('#import-log-panel');
            logger.reset('Membaca file Excel: ' + files[0].name, 'info');
            try {
                const jsonData = await getDataFromExcel(files[0]);
                if (!jsonData.sheets || !jsonData.sheets.length) {
                    logger.addEntry({ level: 'error', row: '-', source: 'Excel', identity: files[0].name, column: 'Sheet', message: 'File Excel tidak memiliki worksheet.' });
                    return;
                }
                createTable(jsonData[jsonData.sheets[0]], '#tableprev');
            } catch (err) {
                logger.addEntry({ level: 'error', row: '-', source: 'Excel', identity: files[0].name, column: 'File Excel', message: 'Gagal membaca file Excel: ' + (err && err.message ? err.message : err) });
                swal.fire({ title: "Gagal", text: "File Excel tidak dapat dibaca", icon: "error" });
            }
        });

        $('#formUpload').on('submit', function (e) {
            e.preventDefault();
            e.stopImmediatePropagation();

            const limit = 900 / keysExcel
            uploadData(limit);
            return false;
        });

    });

    function onRemoved() {
        $(".dropify-filename-inner").text("");
    }

    function createTable(list, selector) {
        errorSiswa = []
        const logger = ImportLogger.get('#import-log-panel');
        if (!list || list.rows.length === 0) {
            $('#submit-excel').attr('disabled', 'disabled');
            logger.setBanner('File tidak berisi data siswa.', 'warning');
            swal.fire({
                title: "Tidak ada data",
                text: "File tidak berisi data siswa",
                icon: "warning"
            });

            return;
        }
        swal.fire({
            title: "Memuat file",
            text: "Silahkan tunggu....",
            allowEscapeKey: false,
            allowOutsideClick: false,
            onOpen: () => {
                swal.showLoading();
            }
        });

        let cols = Headers(list.header, selector);
        let len = list.rows.length;
        const previewLimit = len > 100 ? 100 : len;
        if (len > 100) {
            logger.addEntry({ level: 'info', row: '-', source: 'Excel', identity: 'Preview', column: '-', message: `Preview tabel menampilkan 100 baris pertama dari total ${len} baris. Seluruh baris tetap divalidasi.` });
        }

        const remapped = remapSiswa(list.rows);
        dataSiswa = remapped.data;
        keysExcel = remapped.length || 45;
        dataSiswa.sort((a, b) => (a.nama || '').localeCompare((b.nama || ''), undefined, {numeric: true}));

        remapped.logEntries.forEach(entry => logger.addEntry(entry));
        errorSiswa = remapped.blockingErrors;

        let shown = 0;
        for (let i = 0; i < len && shown < previewLimit; i++) {
            const r = list.rows[i];
            const bad = remapped.rowBadCols[r.__excelRow || (i + 2)] || {};
            let row = $('<tr/>');
            for (let colIndex = 0; colIndex < cols.cols.length; colIndex++) {
                const colKey = cols.cols[colIndex];
                let val = r[colKey] || "";
                const isBad = Boolean(bad[colKey]);
                if (colIndex === 3 || colIndex > 8) {
                    row.append($(`<td class="${isBad ? 'bg-danger' : ''}"/>`).text(val));
                } else {
                    row.append($(`<td class="text-center ${isBad ? 'bg-danger' : ''}" />`).text(val));
                }
            }
            $(selector).append(row);
            shown++;
        }

        logger.setSummary({ total: len, ok: dataSiswa.length });
        if (remapped.error.length > 0 || errorSiswa.length > 0) {
            let errorInfo = `<strong>RINGKASAN VALIDASI EXCEL</strong>`;
            errorInfo += `<ul class="mb-0 mt-1">
                    <li>Total data dari file Excel: <b>${len}</b></li>
                    <li>Siswa yang valid dan siap diupload: <b>${dataSiswa.length}</b></li>
                    <li>Baris dilewati / bermasalah: <b>${len - dataSiswa.length}</b> (lihat Log Import di bawah untuk detail baris &amp; kolom)</li>
                </ul>`;
            $('#error-excel').html(errorInfo).removeClass('d-none');
            logger.setBanner(`Ditemukan ${logger.summary.error} error dan ${logger.summary.warn} peringatan dari ${len} baris. Baris bermasalah tercatat pada Log di bawah.`, logger.summary.error > 0 ? 'error' : 'warning');
        } else {
            $('#error-excel').addClass('d-none').html('');
            logger.setBanner(`Semua ${dataSiswa.length} baris siswa valid dan siap diupload.`, 'success');
        }

        if (dataSiswa.length > 0) {
            $(selector).prepend(cols.header);
            $('#submit-excel').removeAttr('disabled');
        } else {
            $('#submit-excel').attr('disabled', 'disabled');
        }

        setTimeout(function () {
            swal.close();
        }, 400);
    }

    function Headers(list, selector) {
        let columns = [];
        let title = $('<tr/>');

        for (let i = 0; i < list.length; i++) {
            let row = list[i];
            for (let k in row) {
                if (k === 'label') {
                    title.append($('<th class="text-center align-middle" />').html(row[k]));
                } else {
                    if ($.inArray(row[k], columns) == -1) {
                        columns.push(row[k]);
                    }
                }
            }
        }
        //$(selector).append(header);
        return {
            cols: columns,
            header: title
        }
    }

    function getDataFromExcel(file) {
        return new Promise((resolve, reject) => {
            const wb = new ExcelJS.Workbook();
            const reader = new FileReader()
            reader.onload = async () => {
                try {
                    const buffer = reader.result;
                    wb.xlsx.load(buffer).then(workbook => {
                        let dataFiles = {}
                        workbook.eachSheet((sheet, id) => {
                            if (!dataFiles['sheets']) dataFiles['sheets'] = []
                            dataFiles['sheets'].push(sheet.name)
                            let cols = {
                                'name': sheet.name,
                                'header': [],
                                'rows': []
                            }
                            //let head = []
                            sheet.eachRow({includeEmpty: true}, (row, rowIndex) => {
                                let obj = {}
                                for (let i = 0; i < row.values.length; i++) {
                                    if (rowIndex === 1) {
                                        if (row.values[i]) {
                                            let val = ImportLogger.formatExcelCell(row.values[i]) || 'val-'+i;
                                            let h = {
                                                label: val,
                                                value: i
                                            }
                                            cols.header.push(h)
                                        }
                                    } else {
                                        let val = ImportLogger.formatExcelCell(row.values[i]);
                                        if (i===2||i===3||i===14||i===19||i===20||i===30||i===36||i===42) {
                                            val = val.toString().replace("'", "")
                                        } else if (i===13) {
                                            val = capitalizeFirstLetter(val);
                                        }
                                        obj[i] = val;
                                    }
                                }
                                if (rowIndex > 1 && Object.values(obj).some(v => String(v || '').trim() !== '')) {
                                    obj.__excelRow = rowIndex;
                                    cols.rows.push(obj);
                                }
                            })
                            cols.rows = removeEmptyObjects(cols.rows)
                            dataFiles[sheet.name] = cols
                        })
                        resolve(dataFiles)
                    })
                } catch (err) {
                    reject(err)
                }
            }
            reader.onerror = (error) => {
                reject(error)
            };
            reader.readAsArrayBuffer(file)
        });
    }

    function removeEmptyObjects(array) {
        return array.filter(element => {
            delete element.undefined
            return Object.keys(element).length !== 0;
        });
    }

    function isRichValue(value) {
        return Boolean(value && Array.isArray(value.richText));
    }

    function richToString(rich) {
        return rich.richText.map(({ text }) => text).join('|');
    }

    const mapping = [
        {"key":"2", "value":"nisn", "req": true, "min": 6, "max": 30},
        {"key":"3", "value":"nis", "req": true, "min": 6, "max": 20},
        {"key":"4", "value":"nama", "req": true, "min": 6, "max": 30},
        {"key":"5", "value":"jenis_kelamin", "req": true},
        {"key":"6", "value":"username", "req": true, "min": 5},
        {"key":"7", "value":"password", "req": true, "min": 5},
        {"key":"8", "value":"kelas_awal"},
        {"key":"9", "value":"tahun_masuk"},
        {"key":"10", "value":"sekolah_asal"},
        {"key":"11", "value":"tempat_lahir"},
        {"key":"12", "value":"tanggal_lahir"},
        {"key":"13", "value":"agama"},
        {"key":"14", "value":"hp"},
        {"key":"15", "value":"email"},
        {"key":"16", "value":"anak_ke"},
        {"key":"17", "value":"status_keluarga"},
        {"key":"18", "value":"alamat"},
        {"key":"19", "value":"rt"},
        {"key":"20", "value":"rw"},
        {"key":"21", "value":"kelurahan"},
        {"key":"22", "value":"kecamatan"},
        {"key":"23", "value":"kabupaten"},
        {"key":"24", "value":"provinsi"},
        {"key":"25", "value":"kode_pos"},
        {"key":"26", "value":"nama_ayah"},
        {"key":"27", "value":"tgl_lahir_ayah"},
        {"key":"28", "value":"pendidikan_ayah"},
        {"key":"29", "value":"pekerjaan_ayah"},
        {"key":"30", "value":"nohp_ayah"},
        {"key":"31", "value":"alamat_ayah"},
        {"key":"32", "value":"nama_ibu"},
        {"key":"33", "value":"tgl_lahir_ibu"},
        {"key":"34", "value":"pendidikan_ibu"},
        {"key":"35", "value":"pekerjaan_ibu"},
        {"key":"36", "value":"nohp_ibu"},
        {"key":"37", "value":"alamat_ibu"},
        {"key":"38", "value":"nama_wali"},
        {"key":"39", "value":"tgl_lahir_wali"},
        {"key":"40", "value":"pendidikan_wali"},
        {"key":"41", "value":"pekerjaan_wali"},
        {"key":"42", "value":"nohp_wali"},
        {"key":"43", "value":"alamat_wali"},
        {"key":"44", "value":"id_siswa"},
    ]

    function remapSiswa(array) {
        let result = [];
        let keys = 0;
        let reqs = [];
        let logEntries = [];
        let blockingErrors = [];
        let rowBadCols = {};
        const seenNis = {};
        const seenNisn = {};
        const seenUser = {};

        for (let idx = 0; idx < array.length; idx++) {
            const data = array[idx];
            const excelRow = data.__excelRow || (idx + 2);
            let siswa = {};
            for (const key in data) {
                if (key === '__excelRow') continue;
                const map = mapping.find(function (o) {
                    return o.key === key;
                });
                if (map) {
                    siswa[map.value] = String(data[key] || '').trim();
                }
            }

            const keySiswa = Object.keys(siswa).filter(k => siswa[k] !== '');
            if (keySiswa.length === 0) continue;

            const identity = (siswa.nama || '(Tanpa Nama)') + (siswa.nisn ? ' / ' + siswa.nisn : (siswa.nis ? ' / ' + siswa.nis : ''));
            rowBadCols[excelRow] = {};

            if (siswa.id_siswa) {
                rowBadCols[excelRow]['44'] = true;
                logEntries.push({
                    level: 'error',
                    row: excelRow,
                    source: 'Excel',
                    identity: identity,
                    column: 'ID_SISWA',
                    message: 'Kolom ID_SISWA terisi — ini tampak seperti file Update Siswa, bukan Import Siswa Baru.'
                });
                blockingErrors.push({ row: excelRow, nama: identity });
                reqs.push(siswa);
                continue;
            }

            const rowIssues = [];
            const nisnStr = (siswa.nisn || '').replace(/\s+/g, '');
            const nisStr = (siswa.nis || '').replace(/\s+/g, '');
            const namaStr = siswa.nama || '';
            const jkStr = (siswa.jenis_kelamin || '').toUpperCase();
            const userStr = siswa.username || '';
            const passStr = siswa.password || '';

            if (!nisnStr || !/^\d{5,20}$/.test(nisnStr)) {
                rowBadCols[excelRow]['2'] = true;
                rowIssues.push({ col: 'NISN*', msg: 'NISN wajib angka minimal 5 digit (maksimal 20 digit).' });
            } else if (seenNisn[nisnStr]) {
                rowBadCols[excelRow]['2'] = true;
                rowIssues.push({ col: 'NISN*', msg: `NISN duplikat dalam file (sama dengan Baris ${seenNisn[nisnStr]}).` });
            } else {
                seenNisn[nisnStr] = excelRow;
            }

            if (!nisStr || !/^\d{5,30}$/.test(nisStr)) {
                rowBadCols[excelRow]['3'] = true;
                rowIssues.push({ col: 'NIS*', msg: 'NIS wajib angka minimal 5 digit.' });
            } else if (seenNis[nisStr]) {
                rowBadCols[excelRow]['3'] = true;
                rowIssues.push({ col: 'NIS*', msg: `NIS duplikat dalam file (sama dengan Baris ${seenNis[nisStr]}).` });
            } else {
                seenNis[nisStr] = excelRow;
            }

            if (!namaStr) {
                rowBadCols[excelRow]['4'] = true;
                rowIssues.push({ col: 'NAMA SISWA*', msg: 'Nama siswa wajib diisi.' });
            }

            if (!jkStr || (jkStr !== 'L' && jkStr !== 'P')) {
                rowBadCols[excelRow]['5'] = true;
                rowIssues.push({ col: 'JENIS KELAMIN*', msg: 'Jenis kelamin wajib diisi L atau P.' });
            } else {
                siswa.jenis_kelamin = jkStr;
            }

            if (!userStr || userStr.length < 5) {
                rowBadCols[excelRow]['6'] = true;
                rowIssues.push({ col: 'USERNAME*', msg: 'Username wajib diisi minimal 5 karakter.' });
            } else if (seenUser[userStr]) {
                rowBadCols[excelRow]['6'] = true;
                rowIssues.push({ col: 'USERNAME*', msg: `Username duplikat dalam file (sama dengan Baris ${seenUser[userStr]}).` });
            } else {
                seenUser[userStr] = excelRow;
            }

            if (!passStr || passStr.length < 5) {
                rowBadCols[excelRow]['7'] = true;
                rowIssues.push({ col: 'PASSWORD*', msg: 'Password wajib diisi minimal 5 karakter.' });
            }

            if (rowIssues.length > 0) {
                rowIssues.forEach(iss => {
                    logEntries.push({
                        level: 'error',
                        row: excelRow,
                        source: 'Excel',
                        identity: identity,
                        column: iss.col,
                        message: iss.msg
                    });
                });
                reqs.push(siswa);
            } else {
                siswa.nisn = nisnStr;
                siswa.nis = nisStr;
                siswa['foto'] = nisStr || '00';
                siswa['uid'] = generateUUID();
                siswa['row_num'] = excelRow;
                if (keySiswa.length + 2 > keys) keys = keySiswa.length + 2;
                result.push(siswa);
            }
        }
        return {
            data: result,
            length: keys || 45,
            error: reqs,
            logEntries: logEntries,
            blockingErrors: blockingErrors,
            rowBadCols: rowBadCols
        };
    }

    async function uploadData(limit) {
        const logger = ImportLogger.get('#import-log-panel');
        const safeLimit = Math.max(1, Math.floor(limit || 20));
        const pages = Math.ceil(dataSiswa.length / safeLimit);
        if (pages === 0) {
            swal.fire({
                title: "Tidak Ada Data Valid",
                text: "Semua baris gagal validasi awal. Perbaiki file Excel berdasarkan Log Import di bawah.",
                icon: "error"
            });
            return;
        }

        if (errorSiswa.length > 0) {
            swal.fire({
                title: "Format File Salah",
                text: "Terdeteksi kolom ID_SISWA (template Update Siswa). Gunakan menu Update Siswa.",
                icon: "error"
            });
            return;
        }

        swal.fire({
            text: "Silahkan tunggu....",
            allowEscapeKey: false,
            allowOutsideClick: false,
            onOpen: () => {
                swal.showLoading();
            }
        });

        let totalInserted = 0;
        let totalSkipped = 0;
        let hadChunkFailure = false;

        for (let i = 0; i < pages; i++) {
            let pagePost = i + 1;
            const siswas = await paginate(pagePost, safeLimit);
            let formDataSiswa = new FormData($('#formUpload')[0]);
            formDataSiswa.append('id_kelas', idKelasAktif);
            const url = "datasiswa/do_import";
            if (siswas.length > 0) {
                let inds = 0;
                for (const siswa of siswas) {
                    for (const key in siswa) {
                        formDataSiswa.append(`siswa[${inds}][${key}]`, siswa[key]);
                    }
                    inds++;
                }
            }

            try {
                const data = await ajaxPost(url, formDataSiswa);
                totalInserted += Number(data.inserted || 0);
                totalSkipped += Number(data.skipped || 0);
                if (Array.isArray(data.log) && data.log.length > 0) {
                    logger.addEntries(data.log);
                } else if (!data.status && data.errors && typeof data.errors === 'object') {
                    for (const num in data.errors) {
                        const o = data.errors[num];
                        const msg = typeof o === 'string' ? o : [o.nama, o.nisn, o.nis, o.username, o.password].filter(Boolean).join('; ');
                        logger.addEntry({ level: 'error', row: num, source: 'Server', identity: 'Batch ' + pagePost, column: 'Validasi', message: msg });
                    }
                }
                if (data.wrong) {
                    hadChunkFailure = true;
                    break;
                }
                if (!data.status && !data.partial && (!data.inserted || data.inserted === 0)) {
                    hadChunkFailure = true;
                }
            } catch (err) {
                hadChunkFailure = true;
                const parsed = ImportLogger.parseAjaxError(err && err.xhr ? err.xhr : err, err && err.status ? err.status : '', err && err.error ? err.error : err);
                if (parsed.logs.length > 0) {
                    logger.addEntries(parsed.logs);
                } else {
                    logger.addEntry({
                        level: 'error',
                        row: `Batch ${pagePost}`,
                        source: 'Server',
                        identity: parsed.httpCode ? (`HTTP ${parsed.httpCode}`) : 'Koneksi/Server',
                        column: 'Upload',
                        message: parsed.message,
                        solution: parsed.solution
                    });
                }
            }
        }

        logger.setSummary({ ok: totalInserted });
        if (totalInserted > 0 && !logger.hasErrors() && !hadChunkFailure) {
            logger.setBanner(`Import selesai: ${totalInserted} data siswa berhasil disimpan.`, 'success');
            logger.addEntry({ level: 'success', row: '-', source: 'Server', identity: 'Semua Data', column: 'Database', message: `${totalInserted} siswa berhasil diimpor.` });
            swal.fire({
                title: "Berhasil",
                text: `${totalInserted} data siswa berhasil diimpor.`,
                icon: "success"
            }).then(result => {
                if (result.value) {
                    window.history.back();
                }
            });
        } else if (totalInserted > 0) {
            logger.setBanner(`Import selesai dengan catatan: ${totalInserted} tersimpan, ${totalSkipped} dilewati/error. Lihat kendala & cara penyelesaian di Log di bawah.`, 'warning');
            swal.fire({
                title: "Selesai Sebagian",
                text: `${totalInserted} siswa tersimpan, ${totalSkipped} gagal validasi/database. Lihat tabel Log Import di bawah untuk kendala & cara penyelesaiannya.`,
                icon: "warning"
            });
        } else {
            const firstErr = logger.entries.find(e => e.level === 'error');
            const kendalaMsg = firstErr ? firstErr.message : 'Data siswa gagal disimpan ke database.';
            const solusiMsg = firstErr && firstErr.solution ? firstErr.solution : 'Periksa kolom & baris pada Log Import di bawah sebelum mengupload ulang.';
            logger.setBanner(`Import gagal: ${kendalaMsg} — Cara penyelesaian: ${solusiMsg}`, 'error');
            swal.fire({
                title: "Proses Import Gagal",
                html: `<div class="text-left"><b>Kendala:</b><br>${ImportLogger.escapeHtml(kendalaMsg)}<br><br><b>Cara penyelesaian:</b><br>${ImportLogger.escapeHtml(solusiMsg)}<br><br><small class="text-muted">Detail per baris tersedia di tabel Log Import di bawah.</small></div>`,
                icon: "error"
            });
        }
    }

    async function paginate(pageNumber, itemsPerPage) {
        const startIndex = (pageNumber - 1) * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;
        return dataSiswa.slice(startIndex, endIndex);
    }

    async function ajaxPost(url, formData) {
        return new Promise((resolve, reject) => {
            setTimeout(function () {
                $.ajax({
                    url: base_url + url,
                    method: "POST",
                    processData: false,
                    contentType: false,
                    data: formData,
                    success: function (respon) {
                        resolve(respon);
                    },
                    error: function (xhr, status, error) {
                        reject({ xhr: xhr, status: status, error: error });
                    }
                });
            }, 500)
        });
    }

    function generateUUID() {
        return ([1e7] + -1e3 + -4e3 + -8e3 + -1e11).replace(/[018]/g, c =>
            (c ^ crypto.getRandomValues(new Uint8Array(1))[0] & (15 >> (c / 4))).toString(16)
        );
    }

    function capitalizeFirstLetter(str) {
        if (!str) return '';
        return str.charAt(0).toUpperCase() + str.toLowerCase().slice(1);
    }

</script>