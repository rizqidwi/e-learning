<div class="content-wrapper bg-white pt-4">
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-sm-flex justify-content-between mb-2">
                <h1><?= $subjudul ?></h1>
                <a href="<?= base_url('dataguru') ?>" type="button" class="btn btn-sm btn-danger">
                    <i class="fas fa-arrow-circle-left"></i><span class="d-none d-sm-inline-block ml-1">Kembali</span>
                </a>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <?= form_open('', array('id' => 'formguru')); ?>
            <div class="card my-shadow mb-4">
                <div class="card-header">
                    <h6 class="card-title">Tambah Manual</h6>
                    <div class="card-tools">
                        <button type="reset" class="btn btn-sm bg-warning text-white">
                            <i class="fa fa-sync mr-1"></i> Reset
                        </button>
                        <button type="submit" id="submit" class="btn btn-sm bg-primary text-white">
                            <i class="fas fa-save mr-1"></i> Simpan
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6 col-sm-offset-6">
                            <div class="row mb-3">
                                <div class="col-md-4 col-sm-offset-4">
                                    <label for="nama_guru">Nama Guru :</label>
                                </div>
                                <div class="col-md-8 col-sm-offset-8">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        </div>
                                        <input id="nama_guru" type="text" class="form-control" name="nama_guru"
                                               placeholder="Nama Guru" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 col-sm-offset-4">
                                    <label for="nip">NIP/NUPTK :</label>
                                </div>
                                <div class="col-md-8 col-sm-offset-8">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                        </div>
                                        <input type="number" id="nip" class="form-control" name="nip" placeholder="NIP"
                                               required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-sm-offset-6">
                            <div class="row mb-3">
                                <div class="col-md-4 col-sm-offset-4">
                                    <label for="username">Username :</label>
                                </div>
                                <div class="col-md-8 col-sm-offset-8">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        </div>
                                        <input id="username" type="text" class="form-control" name="username"
                                               placeholder="Username" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 col-sm-offset-4">
                                    <label for="password">Password :</label>
                                </div>
                                <div class="col-md-8 col-sm-offset-8">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                        </div>
                                        <input id="password" class="form-control" name="password" placeholder="Password"
                                               required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?= form_close(); ?>
            <div class="col-lg-12 p-0">
                <div class="alert alert-default-info shadow align-content-center" role="alert">
                    <ul class="mt-2"><strong>Info!</strong>
                        <li>
                            untuk import data dari file excel/word, silahkan download templatenya
                            terlebih dahulu.
                        </li>
                        <li>
                            hanya template WORD yang bisa <b>disisipi FOTO</b>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-12 p-0">
                <?php $this->load->view('_templates/import_guide', ['guide_type' => 'guru']); ?>
            </div>

            <div class="row">
                <div class="col-xs-12 col-sm-6">
                    <div class="card my-shadow mb-4">
                        <div class="card-header">
                            <h6 class="card-title">File Excel</h6>
                            <a href="<?= base_url('uploads/import/format/format_guru.xlsx') ?>"
                               class="card-tools btn-success btn btn-sm">
                                <i class="fas fa-download"></i><span class="ml-2">Download Template</span>
                            </a>
                        </div>
                        <div class="card-body excel">
                            <div class="custom-file">
                                <input type="file" name="upload_file" class="custom-file-input"
                                       accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                                       id="input-file-events-excel">
                                <label class="custom-file-label" for="input-file-events-excel">Pilih file Excel</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6">
                    <div class="card my-shadow mb-4">
                        <div class="card-header">
                            <h6 class="card-title">File Word</h6>
                            <a href="<?= base_url('uploads/import/format/format_guru.docx') ?>"
                               class="btn-success btn btn-sm card-tools">
                                <i class="fas fa-download"></i><span class="ml-2">Download Template</span>
                            </a>
                        </div>
                        <div class="card-body word">
                            <div class="custom-file">
                                <input type="file" name="upload_file"
                                       accept="application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                       class="custom-file-input" id="input-file-events-word">
                                <label class="custom-file-label" for="input-file-events-word">Pilih file word</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card my-shadow mb-4">
                <?= form_open('', array('id' => 'formUpload')); ?>
                <div class="card-header">
                    <h6 class="card-title">Preview</h6>
                    <button name="preview" type="submit" class="btn btn-sm btn-primary card-tools">
                        <i class="fas fa-cloud-upload-alt mr-2"></i>Upload
                    </button>
                </div>
                <?= form_close(); ?>
                <div class="card-body table-responsive" id="file-preview">
                    <span class="text-center">Pastikan anda telah mengisi format yang telah disediakan.</span>
                </div>
            </div>
            <?php $this->load->view('_templates/import_log', ['log_title' => 'Log Upload & Import Data Guru']); ?>
        </div>
    </section>
</div>

<script src="<?= base_url() ?>/assets/app/js/mammoth.browser.min.js"></script>
<script type="text/javascript" src="<?= base_url() ?>/assets/app/js/FileSaver.min.js"></script>
<script type="text/javascript" src="<?= base_url() ?>/assets/app/js/excel/exceljs.js"></script>
<script type="text/javascript" src="<?= base_url() ?>/assets/app/js/excel/js-excel-template.min.js"></script>
<script src="<?= base_url() ?>/assets/app/js/jquery.htmlparser.min.js"></script>
<script>
    let formDataGuru;
    let errorGuru = [];

    $(document).ready(function () {
        ajaxcsrf();
        bsCustomFileInput.init()

        $('#formguru').on('submit', function (e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            console.log('klik submit');
            var btn = $('#submit');

            btn.attr('disabled', 'disabled').text('Wait...');
            swal.fire({
                text: "Silahkan tunggu....",
                allowEscapeKey: false,
                allowOutsideClick: false,
                onOpen: () => {
                    swal.showLoading();
                }
            });
            $.ajax({
                url: base_url + "dataguru/create",
                data: $(this).serialize(),
                dataType: "JSON",
                type: 'POST',
                success: function (response) {
                    console.log('sukses', response);
                    btn.removeAttr('disabled').text('Simpan');
                    if (response.status) {
                        swal.fire('Sukses', 'Data Berhasil disimpan', 'success')
                            .then((result) => {
                                if (result.value) {
                                    $("#nama_guru").val("");
                                    $("#nip").val("");
                                    $("#username").val("");
                                    $('#password').val("");
                                    //window.location.href = base_url+'dataguru';
                                }
                            });
                    } else {
                        let errs = '';
                        $.each(response.errors, function (key, val) {
                            errs += val
                            $('[name="' + key + '"]').closest('.form-group').addClass('has-error');
                            $('[name="' + key + '"]').nextAll('.help-block').eq(0).text(val);
                            if (val === '') {
                                $('[name="' + key + '"]').closest('.form-group').removeClass('has-error').addClass('has-success');
                                $('[name="' + key + '"]').nextAll('.help-block').eq(0).text('');
                            }
                        });
                        swal.fire({
                            title: "Gagal",
                            html: errs,
                            icon: "error"
                        });
                    }
                },error: function (xhr, status, error) {
                    console.log("error", e.responseText);
                    swal.fire({
                        title: "Gagal",
                        html: 'Gagal menyimpan data',
                        icon: "error"
                    });
                }
            })
        });

        $('#input-file-events-excel').on('change', async function(e) {
            errorGuru = []
            var files = e.target.files || [];
            if (!files.length) return;

            formDataGuru = null;
            $('#file-preview').html('<span class="text-center">Pastikan anda telah mengisi format yang telah disediakan.</span>')
            const logger = ImportLogger.get('#import-log-panel');
            logger.reset('Membaca file Excel: ' + files[0].name, 'info');
            try {
                const jsonData = await getDataFromExcel(files[0]);
                if (!jsonData.sheets || !jsonData.sheets.length) {
                    logger.addEntry({ level: 'error', row: '-', identity: files[0].name, column: 'Sheet', message: 'File Excel tidak memiliki worksheet.' });
                    return;
                }
                let tbl = $('<table class="table table-bordered w-100" />');
                createTable(jsonData[jsonData.sheets[0]], tbl);
            } catch (err) {
                logger.addEntry({ level: 'error', row: '-', identity: files[0].name, column: 'File Excel', message: 'Gagal membaca file Excel: ' + (err && err.message ? err.message : err) });
                swal.fire({ title: "Gagal", text: "File Excel tidak dapat dibaca", icon: "error" });
            }
        });

        $('#input-file-events-word').on('change', async function(e) {
            errorGuru = [];
            var files = e.target.files || [];
            if (!files.length) return;
            formDataGuru = null;
            $('#file-preview').html('<span class="text-center">Pastikan anda telah mengisi format yang telah disediakan.</span>');
            ImportLogger.get('#import-log-panel').reset('Membaca file Word: ' + files[0].name, 'info');
            parseWordDocxFile(files[0]);
        });

        $('#formUpload').submit('click', function (e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            const logger = ImportLogger.get('#import-log-panel');

            if (!formDataGuru) {
                swal.fire({ title: "Gagal", text: "Pilih file Excel atau Word terlebih dahulu.", icon: "warning" });
                return;
            }

            if (errorGuru.length > 0) {
                logger.show();
                swal.fire({
                    title: "Gagal",
                    text: `Ditemukan ${errorGuru.length} kesalahan data pada file. Silakan periksa tabel Log Import untuk melihat letak baris dan kolomnya.`,
                    icon: "error"
                });
                return;
            }

            swal.fire({
                title: "Mengunggah data",
                text: "Silahkan tunggu....",
                allowEscapeKey: false,
                allowOutsideClick: false,
                onOpen: () => { swal.showLoading(); }
            });

            $.ajax({
                url: base_url + "dataguru/do_import",
                type: "POST",
                processData: false,
                contentType: false,
                data: formDataGuru,
                success: function (data) {
                    const inserted = Number(data.inserted || 0);
                    const skipped = Number(data.skipped || 0);
                    if (Array.isArray(data.log) && data.log.length > 0) {
                        logger.addEntries(data.log);
                    }
                    if (data.status) {
                        logger.setSummary({ ok: inserted });
                        logger.setBanner(`Import berhasil: ${inserted} guru ditambahkan.`, 'success');
                        logger.addEntry({ level: 'success', row: '-', identity: 'Semua Data', column: 'Database', message: `${inserted} data guru berhasil disimpan.` });
                        swal.fire({
                            title: "Berhasil",
                            text: `${inserted} data guru berhasil diimpor.`,
                            icon: "success"
                        }).then(result => {
                            if (result.value) {
                                window.history.back();
                            }
                        });
                    } else if (data.partial) {
                        logger.setSummary({ ok: inserted });
                        logger.setBanner(`Import selesai sebagian: ${inserted} tersimpan, ${skipped} dilewati karena error.`, 'warning');
                        swal.fire({
                            title: "Selesai Sebagian",
                            text: `${inserted} guru tersimpan, ${skipped} dilewati. Lihat tabel Log di bawah untuk memperbaiki baris yang error.`,
                            icon: "warning"
                        });
                    } else {
                        if ((!data.log || !data.log.length) && data.errors) {
                            logger.addEntry({ level: 'error', row: '-', identity: '-', column: 'Validasi', message: JSON.stringify(data.errors) });
                        }
                        logger.setSummary({ ok: inserted });
                        logger.setBanner(`Import gagal: ditemukan kesalahan pada ${skipped || logger.summary.error} baris. Periksa tabel Log di bawah.`, 'error');
                        swal.fire({
                            title: "Gagal",
                            text: "Beberapa data gagal divalidasi server. Lihat Log Import di bawah untuk detail baris dan kolom yang error.",
                            icon: "error"
                        });
                    }
                },
                error: function (xhr, status, error) {
                    console.log("error", xhr.responseText);
                    const parsed = ImportLogger.parseAjaxError(xhr, status, error);
                    if (parsed.logs.length > 0) {
                        logger.addEntries(parsed.logs);
                    } else {
                        logger.addEntry({
                            level: 'error',
                            row: '-',
                            source: 'Server',
                            identity: parsed.httpCode ? ('HTTP ' + parsed.httpCode) : 'Koneksi',
                            column: 'Upload',
                            message: parsed.message,
                            solution: parsed.solution
                        });
                    }
                    logger.setBanner(`${parsed.message} — Cara penyelesaian: ${parsed.solution}`, 'error');
                    swal.fire({
                        title: "Proses Import Gagal",
                        html: `<div class="text-left"><b>Kendala:</b><br>${ImportLogger.escapeHtml(parsed.message)}<br><br><b>Cara penyelesaian:</b><br>${ImportLogger.escapeHtml(parsed.solution)}</div>`,
                        icon: "error"
                    });
                }
            });

            return false;
        });

        $.fn.toJson = function(){
            if(!this.is('table')){
                return;
            }

            var results = [];

            this.find('table tr').each(function(indx, obj){
                var tds = $(obj).children('td');
                results.push(tds);
            });

            return results;
        }
    });

    function parseWordDocxFile(file) {
        errorGuru = [];
        var showDiv = $('#file-preview')

        swal.fire({
            title: "Memuat file",
            text: "Silahkan tunggu....",
            allowEscapeKey: false,
            allowOutsideClick: false,
            onOpen: () => {
                swal.showLoading();
            }
        });
        console.time();
        var reader = new FileReader();

        reader.onloadend = function (event) {
            var arrayBuffer = reader.result;
            const logger = ImportLogger.get('#import-log-panel');
            mammoth.convertToHtml({arrayBuffer: arrayBuffer}).then(function (resultObject) {
                showDiv.html(resultObject.value);
                setTimeout(function () {
                    formDataGuru = new FormData($('#formUpload')[0]);
                    let totalRead = 0;
                    let validRows = 0;
                    const seenNips = {};
                    const seenUsers = {};

                    showDiv.children().not("table").remove();
                    showDiv.children('table').each(function (tIdx, v) {
                        $(this).addClass('table table-bordered w-100 table-soal');
                        const $trs = $(this).find('tr'), headers = $trs.splice(0, 1); // header rows
                        $trs.each(function (index, tr) {
                            var cekTbl = $(tr).parent().closest('td');
                            if (cekTbl.length === 0) {
                                const wordRow = index + 2;
                                totalRead++;
                                var nama = $(this).find("td:eq(1)").text().trim();
                                var nip = $(this).find("td:eq(2)").text().replace(/\s+/g, '').trim();
                                var kode = $(this).find("td:eq(3)").text().trim();
                                var username = $(this).find("td:eq(4)").text().trim();
                                var password = $(this).find("td:eq(5)").text().trim();
                                var foto = $(this).find("td:eq(6)").find('img');
                                foto.each(function (ind, img) {
                                    $(img).attr('width', '100')
                                });
                                const identity = (nama || '(Tanpa Nama)') + (nip ? ' / ' + nip : '');

                                const missing = [];
                                if (!nama) missing.push('Nama');
                                if (!nip) missing.push('NIP/NUPTK');
                                if (!kode) missing.push('KODE');
                                if (!username) missing.push('USERNAME');
                                if (!password) missing.push('PASSWORD');

                                if (missing.length === 0) {
                                    let rowOk = true;
                                    if (nip.length < 6) {
                                        rowOk = false;
                                        errorGuru.push({ nama: nama, nip: nip });
                                        $(this).find("td:eq(2)").addClass('bg-danger');
                                        logger.addEntry({ level: 'error', row: wordRow, source: 'Word', identity: identity, column: 'NIP/NUPTK', message: 'NIP minimal 6 karakter.' });
                                    }
                                    if (seenNips[nip]) {
                                        rowOk = false;
                                        errorGuru.push({ nama: nama, nip: nip });
                                        $(this).find("td:eq(2)").addClass('bg-danger');
                                        logger.addEntry({ level: 'error', row: wordRow, source: 'Word', identity: identity, column: 'NIP/NUPTK', message: `NIP duplikat dalam file (sama dengan Baris ${seenNips[nip]}).` });
                                    } else {
                                        seenNips[nip] = wordRow;
                                    }
                                    if (username.length < 5) {
                                        rowOk = false;
                                        errorGuru.push({ nama: nama, username: username });
                                        $(this).find("td:eq(4)").addClass('bg-danger');
                                        logger.addEntry({ level: 'error', row: wordRow, source: 'Word', identity: identity, column: 'Username', message: 'Username minimal 5 karakter.' });
                                    }
                                    if (seenUsers[username]) {
                                        rowOk = false;
                                        errorGuru.push({ nama: nama, username: username });
                                        $(this).find("td:eq(4)").addClass('bg-danger');
                                        logger.addEntry({ level: 'error', row: wordRow, source: 'Word', identity: identity, column: 'Username', message: `Username duplikat dalam file (sama dengan Baris ${seenUsers[username]}).` });
                                    } else {
                                        seenUsers[username] = wordRow;
                                    }
                                    if (password.length < 5) {
                                        rowOk = false;
                                        errorGuru.push({ nama: nama, password: password });
                                        $(this).find("td:eq(5)").addClass('bg-danger');
                                        logger.addEntry({ level: 'error', row: wordRow, source: 'Word', identity: identity, column: 'Password', message: 'Password minimal 5 karakter.' });
                                    }
                                    if (rowOk) validRows++;

                                    formDataGuru.append('guru[' + index + '][row_num]', wordRow);
                                    formDataGuru.append('guru[' + index + '][2]', nama);
                                    formDataGuru.append('guru[' + index + '][3]', nip);
                                    formDataGuru.append('guru[' + index + '][4]', kode);
                                    formDataGuru.append('guru[' + index + '][5]', username);
                                    formDataGuru.append('guru[' + index + '][6]', password);
                                    if (foto.length > 0) {
                                        const ftGuru = $(foto[0]).attr('src');
                                        if (ftGuru && ftGuru.includes(';base64')) {
                                            const ext = ftGuru.substring("data:image/".length, ftGuru.indexOf(";base64"));
                                            const base64 = ftGuru.split(';base64')[1];
                                            formDataGuru.append('guru[' + index + '][7]', base64);
                                            formDataGuru.append('guru[' + index + '][8]', ext);
                                        }
                                    }
                                } else {
                                    logger.addEntry({
                                        level: 'warning',
                                        row: wordRow,
                                        source: 'Word',
                                        identity: identity,
                                        column: missing.join(', '),
                                        message: 'Baris dilewati karena kolom wajib belum lengkap.'
                                    });
                                    $(this).remove();
                                }
                            }
                        });
                    });
                    logger.setSummary({ total: totalRead, ok: validRows });
                    if (totalRead === 0) {
                        logger.setBanner('Tidak ada baris data guru yang terbaca di tabel Word.', 'warning');
                    } else if (logger.hasErrors() || logger.hasWarnings()) {
                        logger.setBanner(`Pemeriksaan file Word selesai: ${validRows} valid dari ${totalRead} baris. Periksa catatan error/peringatan sebelum Upload.`, 'warning');
                    } else {
                        logger.setBanner(`File Word valid: ${validRows} baris siap diupload.`, 'success');
                    }
                    swal.close();
                }, 500);
            });
        };
        reader.readAsArrayBuffer(file);
    }

    function createTable(list, selector) {
        const logger = ImportLogger.get('#import-log-panel');
        let cols = Headers(list.header, selector);
        let len = list.rows.length;
        let previewLen = len > 50 ? 50 : len;
        if (len > 50) {
            logger.addEntry({ level: 'info', row: '-', source: 'Excel', identity: 'Preview', column: '-', message: `Preview tabel menampilkan 50 baris pertama dari total ${len} baris.` });
        }

        const seenNips = {};
        const seenUsers = {};
        let validCount = 0;

        for (let i = 0; i < len; i++) {
            const r = list.rows[i];
            const excelRow = r.__excelRow || (i + 2);
            const nama = String(r[2] || '').trim();
            const nip = String(r[3] || '').replace(/\s+/g, '').trim();
            const kode = String(r[4] || '').trim();
            const username = String(r[5] || '').trim();
            const password = String(r[6] || '').trim();
            const identity = (nama || '(Tanpa Nama)') + (nip ? ' / ' + nip : '');

            let rowValid = true;
            const badCols = {};
            if (!nama) {
                rowValid = false; badCols[2] = true;
                errorGuru.push({ nama: identity, field: 'nama' });
                logger.addEntry({ level: 'error', row: excelRow, source: 'Excel', identity: identity, column: 'Nama', message: 'Nama guru wajib diisi.' });
            }
            if (!nip || nip.length < 6) {
                rowValid = false; badCols[3] = true;
                errorGuru.push({ nama: identity, nip: nip });
                logger.addEntry({ level: 'error', row: excelRow, source: 'Excel', identity: identity, column: 'NIP/NUPTK', message: 'NIP/NUPTK wajib diisi minimal 6 karakter.' });
            } else if (seenNips[nip]) {
                rowValid = false; badCols[3] = true;
                errorGuru.push({ nama: identity, nip: nip });
                logger.addEntry({ level: 'error', row: excelRow, source: 'Excel', identity: identity, column: 'NIP/NUPTK', message: `NIP duplikat dalam file (sama dengan Baris ${seenNips[nip]}).` });
            } else {
                seenNips[nip] = excelRow;
            }
            if (!kode) {
                rowValid = false; badCols[4] = true;
                errorGuru.push({ nama: identity, field: 'kode' });
                logger.addEntry({ level: 'error', row: excelRow, source: 'Excel', identity: identity, column: 'KODE', message: 'Kode guru wajib diisi.' });
            }
            if (!username || username.length < 5) {
                rowValid = false; badCols[5] = true;
                errorGuru.push({ nama: identity, username: username });
                logger.addEntry({ level: 'error', row: excelRow, source: 'Excel', identity: identity, column: 'Username', message: 'Username wajib diisi minimal 5 karakter.' });
            } else if (seenUsers[username]) {
                rowValid = false; badCols[5] = true;
                errorGuru.push({ nama: identity, username: username });
                logger.addEntry({ level: 'error', row: excelRow, source: 'Excel', identity: identity, column: 'Username', message: `Username duplikat dalam file (sama dengan Baris ${seenUsers[username]}).` });
            } else {
                seenUsers[username] = excelRow;
            }
            if (!password || password.length < 5) {
                rowValid = false; badCols[6] = true;
                errorGuru.push({ nama: identity, password: password });
                logger.addEntry({ level: 'error', row: excelRow, source: 'Excel', identity: identity, column: 'Password', message: 'Password wajib diisi minimal 5 karakter.' });
            }
            if (rowValid) validCount++;

            if (i < previewLen) {
                let row = $('<tr/>');
                for (let colIndex = 0; colIndex < cols.length; colIndex++) {
                    const colKey = cols[colIndex];
                    let val = r[colKey] || '';
                    const isBad = Boolean(badCols[colKey]);
                    if (colIndex === 3 || colIndex > 8) {
                        row.append($(`<td class="${isBad ? 'bg-danger' : ''}"/>`).text(val));
                    } else {
                        row.append($(`<td class="text-center ${isBad ? 'bg-danger' : ''}" />`).text(val));
                    }
                }
                $(selector).append(row);
            }
        }
        $('#file-preview').prepend(selector)

        if (list.rows.length > 0) {
            formDataGuru = new FormData($('#formUpload')[0])
            list.rows.forEach(function (guru, ind) {
                formDataGuru.append('guru[' + ind + '][row_num]', guru.__excelRow || (ind + 2));
                for (const key in guru) {
                    if (key && key !== '__excelRow') {
                        formDataGuru.append('guru[' + ind + '][' + key + ']', guru[key]);
                    }
                }
            });
            logger.setSummary({ total: list.rows.length, ok: validCount });
            if (logger.hasErrors()) {
                logger.setBanner(`Pemeriksaan file Excel selesai: ${validCount} valid, ${logger.summary.error} masalah ditemukan. Periksa baris error sebelum Upload.`, 'error');
            } else {
                logger.setBanner(`File Excel valid: ${validCount} baris guru siap diupload.`, 'success');
            }
        } else {
            logger.setSummary({ total: 0, ok: 0 });
            logger.setBanner('Tidak ada baris data ditemukan di dalam file Excel.', 'warning');
        }
    }

    function Headers(list, selector) {
        let columns = [];
        let header = $('<tr/>');

        for (let i = 0; i < list.length; i++) {
            let row = list[i];
            for (let k in row) {
                if (k === 'label') {
                    header.append($('<th class="text-center align-middle" />').html(row[k]));
                } else {
                    if ($.inArray(row[k], columns) == -1) {
                        columns.push(row[k]);
                    }
                }
            }
        }
        $(selector).append(header);
        return columns;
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
                                        if (i===3) {
                                            val = val.toString().replace("'", "")
                                        }
                                        if (val !== '') {
                                            obj[i] = val
                                        }
                                    }
                                }
                                if (rowIndex > 1 && Object.keys(obj).length > 0) {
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

    function onRemoved() {
        $(".dropify-filename-inner").text("");
    }
</script>
