<div class="content-wrapper bg-white pt-4">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-6">
                    <h1><?= $judul ?></h1>
                </div>
                <div class="col-6">
                    <a href="<?= base_url('datamapel') ?>" type="button" class="btn btn-sm btn-danger float-right">
                        <i class="fas fa-arrow-circle-left"></i><span class="d-none d-sm-inline-block ml-1">Batal</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="col-lg-12 p-0">
                <div class="alert alert-danger my-shadow align-content-center" role="alert">
                    <strong>Catatan!</strong> untuk import data dari file excel, silahkan download templatenya terlebih
                    dahulu.
                </div>
            </div>
            <div class="col-lg-12 p-0">
                <?php $this->load->view('_templates/import_guide', ['guide_type' => 'mapel']); ?>
            </div>

            <div class="row">
                <div class="col-xs-12 col-sm-6">
                    <div class="card my-shadow mb-4">
                        <div class="card-header">
                            <h6 class="card-title">File Excel</h6>
                            <a href="<?= base_url('uploads/import/format/format_mapel.xlsx') ?>"
                               class="card-tools btn-success btn btn-sm">
                                <i class="fas fa-download"></i><span class="ml-2">Download Template</span>
                            </a>
                        </div>
                        <div class="card-body excel">
                            <?= form_open_multipart('', array('id' => 'formPreviewExcel')); ?>
                            <div class="form-group pb-2">
                                <label for="upload_file">Pilih file excel</label>
                                <input type="file" id="input-file-events-excel" name="upload_file" class="dropify"/>
                            </div>
                            <?= form_close(); ?>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6">
                    <div class="card my-shadow mb-4">
                        <div class="card-header">
                            <h6 class="card-title">File Word</h6>
                            <a href="<?= base_url('uploads/import/format/format_mapel.docx') ?>"
                               class="card-tools btn-success btn btn-sm">
                                <i class="fas fa-download"></i><span class="ml-2">Download Template</span>
                            </a>
                        </div>
                        <div class="card-body word">
                            <?= form_open_multipart('', array('id' => 'formPreviewWord')); ?>
                            <div class="form-group pb-2">
                                <label for="upload_file">Pilih file word</label>
                                <input type="file" id="input-file-events-word" name="upload_file" class="dropify"/>
                            </div>
                            <?= form_close(); ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card my-shadow mb-4">
                <?= form_open('', array('id' => 'formUpload')); ?>
                <div class="card-header">
                    <h6 class="card-title">Preview</h6>
                    <button name="preview" type="submit" class="card-tools btn btn-sm btn-primary">
                        <i class="fas fa-cloud-upload-alt mr-2"></i>Upload
                    </button>
                </div>
                <?= form_close(); ?>
                <div class="card-body" id="file-preview">
                    <span class="text-center">Pastikan anda telah mengisi format yang telah disediakan.</span>
                </div>
            </div>
            <?php $this->load->view('_templates/import_log', ['log_title' => 'Log Upload & Import Mata Pelajaran']); ?>
        </div>
    </section>
</div>

<script src="<?= base_url() ?>/assets/app/js/mammoth.browser.min.js"></script>
<script type="text/javascript" src="<?= base_url() ?>/assets/app/js/FileSaver.min.js"></script>
<script type="text/javascript" src="<?= base_url() ?>/assets/app/js/excel/exceljs.js"></script>
<script type="text/javascript" src="<?= base_url() ?>/assets/app/js/excel/js-excel-template.min.js"></script>
<script src="<?= base_url() ?>/assets/app/js/jquery.htmlparser.min.js"></script>

<script>
    let formDataMapel;
    $(document).ready(function () {
        $('.dropify').dropify({
                tpl: {
                    wrap: '<div class="dropify-wrapper"></div>',
                    loader: '<div class="dropify-loader"></div>',
                    message: '<div class="dropify-message"><span class="file-icon" /> <p>{{ default }}</p></div>',
                    preview: '<div class="dropify-preview"><span class="dropify-render"></span><div class="dropify-infos"><div class="dropify-infos-inner"><p class="dropify-infos-message">{{ replace }}</p></div></div></div>',
                    filename: '<p class="dropify-filename"><span class="file-icon"></span> <span class="dropify-filename-inner"></span></p>',
                    clearButton: '<button type="button" class="dropify-clear" onclick="onRemoved()">{{ remove }}</button>',
                    errorLine: '<p class="dropify-error">{{ error }}</p>',
                    errorsContainer: '<div class="dropify-errors-container"><ul></ul></div>'
                }
            },
            {
                error: {
                    'fileSize': 'The file size is too big ({{ value }} max).',
                    'minWidth': 'The image width is too small ({{ value }}}px min).',
                    'maxWidth': 'The image width is too big ({{ value }}}px max).',
                    'minHeight': 'The image height is too small ({{ value }}}px min).',
                    'maxHeight': 'The image height is too big ({{ value }}px max).',
                    'imageFormat': 'The image format is not allowed ({{ value }} only).'
                }
            });

        var drDestroy = $('#input-file-to-destroy').dropify();
        drDestroy = drDestroy.data('dropify');

        $('#toggleDropify').on('click', function (e) {
            e.preventDefault();
            if (drDestroy.isDropified()) {
                drDestroy.destroy();
            } else {
                drDestroy.init();
            }
        });

        // Used events
        var drEvente = $('.dropify').dropify();

        drEvente.on('dropify.beforeClear', function (event, element) {
            return confirm("Do you really want to delete \"" + element.file.name + "\" ?");
        });

        drEvente.on('dropify.afterClear', function (event, element) {
            formDataMapel = null;
            $('#file-preview').html('<span class="text-center">Pastikan anda telah mengisi format yang telah disediakan.</span>')
            ImportLogger.get('#import-log-panel').reset();
        });

        drEvente.on('dropify.errors', function (event, element) {
            console.log('Has Errors');
            $.toast({
                heading: "Error",
                text: "file rusak",
                icon: 'warning',
                showHideTransition: 'fade',
                allowToastClose: true,
                hideAfter: 5000,
                position: 'top-right'
            });
        });

        $('#input-file-events-excel').on('change', async function(e){
            var files = e.target.files || [];
            if (!files.length) return;

            formDataMapel = null;
            $('#file-preview').html('<span class="text-center">Pastikan anda telah mengisi format yang telah disediakan.</span>');
            const logger = ImportLogger.get('#import-log-panel');
            logger.reset('Membaca file Excel: ' + files[0].name, 'info');
            try {
                const jsonData = await getDataFromExcel(files[0]);
                if (!jsonData.sheets || !jsonData.sheets.length) {
                    logger.addEntry({ level: 'error', row: '-', source: 'Excel', identity: files[0].name, column: 'Sheet', message: 'File Excel tidak memiliki worksheet.' });
                    return;
                }
                let tbl = $('<table class="table table-bordered w-100" />');
                createTable(jsonData[jsonData.sheets[0]], tbl);
            } catch (err) {
                logger.addEntry({ level: 'error', row: '-', source: 'Excel', identity: files[0].name, column: 'File Excel', message: 'Gagal membaca file Excel: ' + (err && err.message ? err.message : err) });
                swal.fire({ title: "Gagal", text: "File Excel tidak dapat dibaca", icon: "error" });
            }
        });

        $('#input-file-events-word').on('change', async function(e){
            var files = e.target.files || [];
            if (!files.length) return;

            formDataMapel = null;
            $('#file-preview').html('<span class="text-center">Pastikan anda telah mengisi format yang telah disediakan.</span>');
            ImportLogger.get('#import-log-panel').reset('Membaca file Word: ' + files[0].name, 'info');
            parseWordDocxFile(files[0]);
        });

        $('#formUpload').submit('click', function (e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            const logger = ImportLogger.get('#import-log-panel');

            if (!formDataMapel) {
                swal.fire({ title: "Peringatan", text: "Pilih file Excel atau Word yang valid terlebih dahulu.", icon: "warning" });
                return false;
            }

            swal.fire({
                title: "Mengunggah data",
                text: "Silahkan tunggu....",
                allowEscapeKey: false,
                allowOutsideClick: false,
                onOpen: () => { swal.showLoading(); }
            });

            $.ajax({
                url: base_url + "datamapel/do_import",
                type: "POST",
                processData: false,
                contentType: false,
                data: formDataMapel,
                success: function (data) {
                    const inserted = Number(data.inserted || 0);
                    const skipped = Number(data.skipped || 0);
                    if (Array.isArray(data.log) && data.log.length > 0) {
                        logger.addEntries(data.log);
                    }
                    logger.setSummary({ ok: inserted });
                    if (data.status) {
                        logger.setBanner(`Import selesai: ${inserted} mata pelajaran berhasil disimpan.`, 'success');
                        logger.addEntry({ level: 'success', row: '-', source: 'Server', identity: 'Semua Data', column: 'Database', message: `${inserted} mata pelajaran berhasil diimpor.` });
                        swal.fire({
                            title: "Berhasil",
                            text: `${inserted} mata pelajaran berhasil diimpor.`,
                            icon: "success"
                        }).then(result => {
                            if (result.value) {
                                window.history.back();
                            }
                        });
                    } else if (data.partial) {
                        logger.setBanner(`Import selesai sebagian: ${inserted} tersimpan, ${skipped} dilewati karena error.`, 'warning');
                        swal.fire({
                            title: "Selesai Sebagian",
                            text: `${inserted} mapel tersimpan, ${skipped} dilewati. Lihat tabel Log di bawah untuk memperbaiki baris yang error.`,
                            icon: "warning"
                        });
                    } else {
                        logger.setBanner(`Import gagal: ditemukan kesalahan pada ${skipped || logger.summary.error} baris.`, 'error');
                        swal.fire({
                            title: "Gagal",
                            text: "Data gagal disimpan. Lihat tabel Log Import di bawah untuk detail baris dan kolom yang error.",
                            icon: "error"
                        });
                    }
                }, error: function (xhr, status, error) {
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
                        title: "Upload Gagal",
                        html: `<div class="text-left"><b>Kendala:</b><br>${ImportLogger.escapeHtml(parsed.message)}<br><br><b>Cara penyelesaian:</b><br>${ImportLogger.escapeHtml(parsed.solution)}</div>`,
                        icon: "error"
                    });
                }
            });

            return false;
        });
    });

    function parseWordDocxFile(file) {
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

        var options = {
            styleMap: ["u => u", "strike => del"]
        };
        reader.onloadend = function (event) {
            var arrayBuffer = reader.result;
            mammoth.convertToHtml({arrayBuffer: arrayBuffer}, options).then(function (resultObject) {
                showDiv.html(resultObject.value);
                setTimeout(function () {
                    formDataMapel = new FormData($('#formUpload')[0])
                    const logger = ImportLogger.get('#import-log-panel');
                    let totalRead = 0;
                    let validCount = 0;
                    let sendIndex = 0;
                    const seenCodes = {};

                    showDiv.children().not("table").remove();
                    showDiv.children('table').each(function (i, v) {
                        $(this).addClass('table table-bordered w-100 table-soal');
                        const $trs = $(this).find('tr'), headers = $trs.splice(0, 1); // header rows
                        $trs.each(function (index, tr) {
                            var cekTbl = $(tr).parent().closest('td');
                            if (cekTbl.length === 0) {
                                const wordRow = index + 2;
                                totalRead++;
                                var namaMapel = $(this).find("td:eq(1)").text().trim();
                                var kodeMapel = $(this).find("td:eq(2)").text().trim();
                                const identity = (namaMapel || '(Tanpa Nama)') + (kodeMapel ? ' [' + kodeMapel + ']' : '');
                                if (!namaMapel && !kodeMapel) {
                                    totalRead--;
                                    $(this).remove();
                                    return;
                                }
                                if (namaMapel && kodeMapel) {
                                    const upperCode = kodeMapel.toUpperCase();
                                    if (seenCodes[upperCode]) {
                                        $(this).find("td:eq(2)").addClass('bg-danger');
                                        logger.addEntry({ level: 'error', row: wordRow, source: 'Word', identity: identity, column: 'Kode', message: `Kode duplikat dalam file (sama dengan Baris ${seenCodes[upperCode]}).` });
                                    } else {
                                        seenCodes[upperCode] = wordRow;
                                        validCount++;
                                    }
                                    formDataMapel.append('mapel[' + sendIndex + '][row_num]', wordRow);
                                    formDataMapel.append('mapel[' + sendIndex + '][nama_mapel]', namaMapel);
                                    formDataMapel.append('mapel[' + sendIndex + '][kode]', kodeMapel);
                                    sendIndex++;
                                } else {
                                    const missCol = !namaMapel ? 'MATA PELAJARAN' : 'KODE';
                                    logger.addEntry({ level: 'warning', row: wordRow, source: 'Word', identity: identity, column: missCol, message: `Baris dilewati karena kolom ${missCol} kosong.` });
                                    $(this).remove();
                                }
                            }
                        });
                    });
                    if (sendIndex === 0) formDataMapel = null;
                    logger.setSummary({ total: totalRead, ok: validCount });
                    logger.setBanner(totalRead === 0 ? 'Tidak ada data mapel yang terbaca di tabel Word.' : (logger.hasErrors() || logger.hasWarnings() ? `Pemeriksaan file Word: ${validCount} valid dari ${totalRead} baris.` : `File Word valid: ${validCount} mata pelajaran siap diupload.`), logger.hasErrors() ? 'error' : (logger.hasWarnings() ? 'warning' : 'success'));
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
            logger.addEntry({ level: 'info', row: '-', source: 'Excel', identity: 'Preview', column: '-', message: `Preview menampilkan 50 baris pertama dari total ${len} baris.` });
        }

        const seenCodes = {};
        let validCount = 0;
        if (list.rows.length > 0) {
            formDataMapel = new FormData($('#formUpload')[0]);
            let sendIndex = 0;
            list.rows.forEach(function (mapel, ind) {
                const excelRow = mapel.__excelRow || (ind + 2);
                const nama = String(mapel[2] || '').trim();
                const kode = String(mapel[3] || '').trim();
                const identity = (nama || '(Tanpa Nama)') + (kode ? ' [' + kode + ']' : '');

                let rowOk = true;
                if (!nama) {
                    rowOk = false;
                    logger.addEntry({ level: 'error', row: excelRow, source: 'Excel', identity: identity, column: 'Mata Pelajaran', message: 'Nama mata pelajaran wajib diisi.' });
                }
                if (!kode) {
                    rowOk = false;
                    logger.addEntry({ level: 'error', row: excelRow, source: 'Excel', identity: identity, column: 'Kode', message: 'Kode mata pelajaran wajib diisi.' });
                } else {
                    const up = kode.toUpperCase();
                    if (seenCodes[up]) {
                        rowOk = false;
                        logger.addEntry({ level: 'error', row: excelRow, source: 'Excel', identity: identity, column: 'Kode', message: `Kode duplikat dalam file (sama dengan Baris ${seenCodes[up]}).` });
                    } else {
                        seenCodes[up] = excelRow;
                    }
                }
                if (rowOk) validCount++;

                formDataMapel.append('mapel[' + sendIndex + '][row_num]', excelRow);
                formDataMapel.append('mapel[' + sendIndex + '][nama_mapel]', nama);
                formDataMapel.append('mapel[' + sendIndex + '][kode]', kode);
                sendIndex++;
            });
            logger.setSummary({ total: len, ok: validCount });
            logger.setBanner(logger.hasErrors() ? `Ditemukan ${logger.summary.error} masalah di file Excel. Lihat Log di bawah.` : `File Excel valid: ${validCount} mata pelajaran siap diupload.`, logger.hasErrors() ? 'error' : 'success');
        } else {
            formDataMapel = null;
            logger.setSummary({ total: 0, ok: 0 });
            logger.setBanner('Tidak ada data mata pelajaran ditemukan pada file Excel.', 'warning');
        }

        for (let i = 0; i < previewLen; i++) {
            let row = $('<tr/>');
            for (let colIndex = 0; colIndex < cols.length; colIndex++) {
                let val = list.rows[i][cols[colIndex]] || '';
                if (colIndex === 3 || colIndex > 8) {
                    row.append($('<td/>').text(val));
                } else {
                    row.append($('<td class="text-center" />').text(val));
                }
            }
            $(selector).append(row);
        }
        $('#file-preview').prepend(selector)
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
        console.log('called')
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

    /*
    function preview(action, data, filename) {
        $.ajax({
            type: "POST",
            enctype: 'multipart/form-data',
            url: action,
            data: data,
            processData: false,
            contentType: false,
            cache: false,
            timeout: 600000,
            success: function (data) {
                var html = '';
                var i;
                var no = 1;

                if (filename == "") {
                    html = '<span class="text-center">Pastikan anda telah mengisi format yang telah disediakan.</span>';
                } else {
                    console.log(data);
                    var obj = JSON.parse(data);
                    html = '<table id="tablePrev" class="table table-bordered">' +
                        '        <thead>' +
                        '        <tr>' +
                        '        <td>No</td>' +
                        '        <td>nama</td>' +
                        '        <td>kode</td>' +
                        '        </tr>' +
                        '        </thead>' +
                        '        <tbody>';
                    for (i = 0; i < obj.length; i++) {
                        if (!obj[i].nama.trim() == "") {
                            html +=
                                '<tr>' +
                                '<td>' + no++ + '</td>' +
                                '<td>' + obj[i].nama + '</td>' +
                                '<td>' + obj[i].kode + '</td>' +
                                '</tr>';
                        }
                    }
                    html +=  '</tbody></table>';
                }

                $('#file-preview').html(html);
            },
            error: function (e) {
                console.log("error", e.responseText);
                $.toast({
                    heading: "ERROR!!",
                    text: "file tidak terbaca",
                    icon: 'error',
                    showHideTransition: 'fade',
                    allowToastClose: true,
                    hideAfter: 5000,
                    position: 'top-right'
                });
            }
        });
    }
     */

    function onRemoved() {
        $(".dropify-filename-inner").text("");
    }
</script>
