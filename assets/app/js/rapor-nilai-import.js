(function (window, $) {
    'use strict';

    function normalizeHeader(raw) {
        var text = ImportLogger.formatExcelCell(raw).trim();
        if (!text) return '';
        if (text === 'N I S N') text = 'NISN';
        text = text.replace(/ /g, '').replace(/\./g, '');
        if (text.indexOf('/') !== -1) {
            text = text.split('/')[1] || text;
        }
        return text.toLowerCase();
    }

    function readWorkbook(file, options) {
        var headerRowIndex = options.headerRowIndex || 5;
        return new Promise(function (resolve, reject) {
            var wb = new ExcelJS.Workbook();
            var reader = new FileReader();
            reader.onload = function () {
                try {
                    wb.xlsx.load(reader.result).then(function (workbook) {
                        var dataFiles = { sheets: [] };
                        workbook.eachSheet(function (sheet) {
                            dataFiles.sheets.push(sheet.name);
                            var targetHeaderRow = headerRowIndex;
                            var cols = { name: sheet.name, header: [], rows: [], rawHeaders: [] };
                            var head = [];

                            sheet.eachRow({ includeEmpty: true }, function (row, rowIndex) {
                                if (rowIndex === targetHeaderRow) {
                                    for (var i = 0; i < row.values.length; i++) {
                                        var key = normalizeHeader(row.values[i]);
                                        head[i] = key;
                                        if (key) {
                                            cols.rawHeaders.push(key);
                                            cols.header.push({
                                                label: ImportLogger.formatExcelCell(row.values[i]),
                                                value: key
                                            });
                                        }
                                    }
                                } else if (rowIndex > targetHeaderRow) {
                                    var obj = {};
                                    var hasVal = false;
                                    for (var j = 0; j < row.values.length; j++) {
                                        if (!head[j]) continue;
                                        var cellVal = ImportLogger.formatExcelCell(row.values[j]).trim();
                                        if (cellVal !== '') {
                                            obj[head[j]] = cellVal;
                                            hasVal = true;
                                        }
                                    }
                                    if (hasVal) {
                                        obj.row_num = rowIndex;
                                        cols.rows.push(obj);
                                    }
                                }
                            });
                            dataFiles[sheet.name] = cols;
                        });
                        resolve(dataFiles);
                    }).catch(reject);
                } catch (err) {
                    reject(err);
                }
            };
            reader.onerror = function (err) {
                reject(err);
            };
            reader.readAsArrayBuffer(file);
        });
    }

    function pickSheet(dataFiles, preferredName, logger) {
        if (dataFiles[preferredName]) {
            return dataFiles[preferredName];
        }
        if (dataFiles.sheets && dataFiles.sheets.length > 0) {
            var fallback = dataFiles.sheets[0];
            logger.addEntry({
                level: 'warning',
                row: '-',
                source: 'Excel',
                identity: fallback,
                column: 'Worksheet',
                message: 'Sheet "' + preferredName + '" tidak ditemukan, membaca sheet "' + fallback + '".'
            });
            return dataFiles[fallback];
        }
        return null;
    }

    function validateClientRows(sheetData, mode, logger) {
        var validRows = [];
        var blockingErr = false;

        if (!sheetData) {
            logger.addEntry({
                level: 'error',
                row: '-',
                source: 'Excel',
                identity: '-',
                column: 'File',
                message: 'Worksheet Excel tidak ditemukan atau file kosong.'
            });
            return { rows: [], blocking: true };
        }

        if (!sheetData.rows || sheetData.rows.length === 0) {
            logger.addEntry({
                level: 'error',
                row: '-',
                source: 'Excel',
                identity: sheetData.name,
                column: 'Baris Data',
                message: 'Tidak ada baris nilai siswa setelah baris header.'
            });
            return { rows: [], blocking: true };
        }

        var headers = sheetData.rawHeaders || [];
        var hasIdOrNisn = headers.indexOf('id') !== -1 || headers.indexOf('nisn') !== -1;
        if (!hasIdOrNisn) {
            logger.addEntry({
                level: 'error',
                row: '-',
                source: 'Excel',
                identity: sheetData.name,
                column: 'Header',
                message: 'Kolom ID / NISN tidak ditemukan pada baris header. Pastikan menggunakan template yang benar.'
            });
            return { rows: [], blocking: true };
        }

        var scoreCols = mode === 'harian'
            ? ['p1', 'p2', 'p3', 'p4', 'p5', 'p6', 'p7', 'p8', 'k1', 'k2', 'k3', 'k4', 'k5', 'k6', 'k7', 'k8']
            : ['nilai'];

        sheetData.rows.forEach(function (row) {
            var rowNum = row.row_num || '-';
            var idVal = (row.id || '').trim();
            var nisnVal = (row.nisn || '').replace(/^'+/, '').trim();
            var namaVal = (row.namasiswa || row.nama || '').trim();
            var identity = (namaVal || '(Tanpa Nama)') + (nisnVal ? ' / ' + nisnVal : (idVal ? ' [ID:' + idVal + ']' : ''));

            if (!idVal && !nisnVal) {
                logger.addEntry({
                    level: 'warning',
                    row: rowNum,
                    source: 'Excel',
                    identity: identity,
                    column: 'ID / NISN',
                    message: 'Baris dilewati karena kolom ID dan NISN keduanya kosong.'
                });
                return;
            }

            var hasBadScore = false;
            scoreCols.forEach(function (colKey) {
                if (row[colKey] === undefined || row[colKey] === '') return;
                var raw = String(row[colKey]).trim().replace(',', '.');
                var num = Number(raw);
                if (isNaN(num) || num < 0 || num > 100) {
                    hasBadScore = true;
                    blockingErr = true;
                    logger.addEntry({
                        level: 'error',
                        row: rowNum,
                        source: 'Excel',
                        identity: identity,
                        column: colKey.toUpperCase(),
                        message: 'Nilai "' + row[colKey] + '" tidak valid (harus angka 0 sampai 100).'
                    });
                } else {
                    row[colKey] = String(num);
                }
            });

            if (!hasBadScore) {
                validRows.push(row);
            }
        });

        return { rows: validRows, blocking: blockingErr };
    }

    function sendImportRequest(cfg, jsonData, validRows, logger) {
        swal.fire({
            title: cfg.loadingTitle || 'Menyimpan nilai',
            text: 'Silahkan tunggu....',
            allowEscapeKey: false,
            allowOutsideClick: false,
            onOpen: function () { swal.showLoading(); }
        });

        var formData = new FormData($(cfg.formSelector)[0]);
        validRows.forEach(function (siswa, ind) {
            Object.keys(siswa).forEach(function (key) {
                if (key && key !== 'no') {
                    formData.append('siswa[' + ind + '][' + key + ']', siswa[key]);
                }
            });
        });

        if (cfg.mode === 'harian' && jsonData.KIKD && Array.isArray(jsonData.KIKD.rows)) {
            jsonData.KIKD.rows.forEach(function (kd, ind) {
                Object.keys(kd).forEach(function (key) {
                    if (key) {
                        formData.append('kikd[' + ind + '][' + key + ']', kd[key]);
                    }
                });
            });
        }

        $.ajax({
            type: 'POST',
            url: cfg.endpoint,
            data: formData,
            processData: false,
            contentType: false,
            cache: false,
            timeout: 600000,
            success: function (res) {
                var updated = 0;
                var skipped = 0;
                var statusOk = true;
                var partial = false;
                var serverLogs = [];

                if (typeof res === 'number' || (typeof res === 'string' && /^\d+$/.test(res))) {
                    updated = Number(res);
                } else if (res && typeof res === 'object') {
                    updated = Number(res.updated || 0);
                    skipped = Number(res.skipped || 0);
                    statusOk = Boolean(res.status);
                    partial = Boolean(res.partial);
                    if (Array.isArray(res.log)) serverLogs = res.log;
                }

                if (serverLogs.length > 0) {
                    logger.addEntries(serverLogs);
                }
                logger.setSummary({ ok: updated });

                if (statusOk && !partial && skipped === 0 && !logger.hasErrors()) {
                    logger.setBanner('Import nilai berhasil: ' + updated + ' data siswa tersimpan.', 'success');
                    logger.addEntry({
                        level: 'success',
                        row: '-',
                        source: 'Server',
                        identity: 'Semua Data',
                        column: 'Database',
                        message: updated + ' data nilai berhasil disimpan.'
                    });
                    swal.fire({
                        title: 'Berhasil',
                        text: updated + ' data nilai berhasil diupload.',
                        icon: 'success'
                    }).then(function (r) {
                        if (r.value && cfg.redirectUrl) {
                            window.location.href = cfg.redirectUrl;
                        }
                    });
                } else if (updated > 0) {
                    logger.setBanner('Upload selesai dengan catatan: ' + updated + ' tersimpan, ' + skipped + ' dilewati/error. Periksa tabel Log di bawah.', 'warning');
                    swal.fire({
                        title: 'Selesai Sebagian',
                        text: updated + ' data tersimpan, ' + skipped + ' baris bermasalah. Lihat Log Import di bawah untuk detailnya.',
                        icon: 'warning'
                    });
                } else {
                    logger.setBanner('Upload nilai gagal: tidak ada data tersimpan. Lihat Log Import di bawah.', 'error');
                    swal.fire({
                        title: 'Gagal',
                        text: 'Tidak ada data nilai yang disimpan. Periksa detail baris error di tabel Log Import.',
                        icon: 'error'
                    });
                }
            },
            error: function (xhr, status, err) {
                var parsed = ImportLogger.parseAjaxError(xhr, status, err);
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
                logger.setBanner(parsed.message + ' — ' + parsed.solution, 'error');
                swal.fire({
                    title: 'Upload Gagal',
                    html: '<div class="text-left"><b>Kendala:</b><br>' + ImportLogger.escapeHtml(parsed.message) + '<br><br><b>Cara penyelesaian:</b><br>' + ImportLogger.escapeHtml(parsed.solution) + '</div>',
                    icon: 'error'
                });
            }
        });
    }

    async function parseAndUpload(file, cfg) {
        var logger = ImportLogger.get(cfg.logSelector || '#import-log-panel');
        logger.reset('Membaca file Excel: ' + file.name, 'info');

        var jsonData;
        try {
            jsonData = await readWorkbook(file, { headerRowIndex: cfg.headerRowIndex || 5 });
        } catch (err) {
            logger.addEntry({
                level: 'error',
                row: '-',
                source: 'Excel',
                identity: file.name,
                column: 'File Excel',
                message: 'File Excel rusak atau gagal dibaca: ' + (err && err.message ? err.message : err)
            });
            logger.setBanner('File Excel gagal dibaca.', 'error');
            swal.fire({ title: 'Error', text: 'File Excel tidak dapat dibaca.', icon: 'error' });
            return;
        }

        var sheetData = pickSheet(jsonData, cfg.sheetName || 'NILAI', logger);
        var check = validateClientRows(sheetData, cfg.mode, logger);
        var totalRows = sheetData && sheetData.rows ? sheetData.rows.length : 0;
        logger.setSummary({ total: totalRows, ok: check.rows.length });

        if (check.rows.length === 0 || check.blocking) {
            logger.setBanner('Ditemukan kesalahan pada file Excel. Perbaiki baris yang tercatat pada Log di bawah lalu upload ulang.', 'error');
            swal.fire({
                title: 'Validasi Gagal',
                text: 'Terdapat data yang tidak valid pada file Excel. Silakan lihat Log Upload di bawah untuk lokasi baris & kolom yang perlu diperbaiki.',
                icon: 'error'
            });
            return;
        }

        swal.fire({
            title: 'UPLOAD',
            html: 'Nilai yang sudah ada akan ditimpa (' + check.rows.length + ' siswa valid). Lanjutkan?',
            icon: 'warning',
            showCancelButton: true,
            cancelButtonText: 'Batal',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        }).then(function (result) {
            if (result.value) {
                sendImportRequest(cfg, jsonData, check.rows, logger);
            }
        });
    }

    window.RaporNilaiImport = {
        parseAndUpload: parseAndUpload
    };
})(window, jQuery);
