<div class="content-wrapper bg-white pt-4">
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-sm-flex justify-content-between mb-2">
                <h1><?= $subjudul ?></h1>
                <a href="<?= base_url('datasiswa') ?>" type="button" class="btn btn-sm btn-danger">
                    <i class="fas fa-arrow-circle-left"></i><span class="d-none d-sm-inline-block ml-1">Kembali</span>
                </a>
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

            <div class="row">
                <div class="col-xl-4 col-md-5">
                    <div class="card my-shadow mb-4">
                        <div class="card-header">
                            <h6 class="card-title">Data Siswa</h6>
                        </div>
                        <div class="card-body">
                            <p class="mb-1 text-bold">Download</p>
                            <div class="row">
                                <?php
                                if (count($kelas) > 0) :
                                    foreach ($kelas as $id => $kls) : ?>
                                        <div class="col-6 col-sm-4 col-md-6 text-center mb-3">
                                            <div onclick="download(this)" data-kelas="<?= $kls ?>" data-id="<?=$id?>" class="card-tools btn-success btn btn-block">
                                                <i class="fas fa-download"></i>
                                                <span class="ml-2"><?= $kls ?></span>
                                            </div>
                                        </div>
                                    <?php endforeach;
                                else: ?>
                                    <div class="alert alert-default-warning align-content-center" role="alert">Belum ada data
                                        siswa dan kelas
                                    </div>
                                <?php endif; ?>
                            </div>

                            <p class="mb-1 text-bold">Upload .xlsx</p>
                            <div class="row">
                                <div class="custom-file">
                                    <input type="file" name="upload_file" class="custom-file-input"
                                           accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                                           id="input-file-events-excel">
                                    <label class="custom-file-label" for="input-file-events-excel">Update Data (Excel)</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card my-shadow mb-4">
                        <div class="card-header">
                            <h6 class="card-title">Foto Siswa</h6>
                        </div>
                        <div class="card-body">
                            <p class="mb-1 text-bold">Download</p>
                            <div class="row">
                                <?php
                                if (count($kelas) > 0) :
                                    foreach ($kelas as $id => $kls) : ?>
                                        <div class="col-6 col-sm-4 col-md-6 text-center mb-3">
                                            <div onclick="downloadWord(this)" data-kelas="<?= $kls ?>" data-id="<?=$id?>" class="card-tools btn-success btn btn-block">
                                                <i class="fas fa-download"></i>
                                                <span class="ml-2"><?= $kls ?></span>
                                            </div>
                                        </div>
                                    <?php endforeach;
                                else: ?>
                                    <div class="alert alert-default-warning align-content-center" role="alert">Belum ada data
                                        siswa dan kelas
                                    </div>
                                <?php endif; ?>
                            </div>
                            <p class="mb-1 text-bold">Upload .docx</p>
                            <div class="row">
                                <div class="custom-file">
                                    <input type="file" name="upload_file"
                                           accept="application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                           class="custom-file-input" id="input-file-events-word">
                                    <label class="custom-file-label" for="input-file-events-word">Update Foto (Word)</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8 col-md-7">
                    <div class="card my-shadow mb-4">
                        <?= form_open('', array('id' => 'formUpload')); ?>
                        <div class="card-header">
                            <h6 class="card-title">Preview</h6>
                            <button id="submit-excel" name="preview" type="submit"
                                    class="btn btn-sm btn-primary card-tools" disabled="disabled">
                                <i class="fas fa-cloud-upload-alt mr-2"></i>Upload
                            </button>
                        </div>
                        <?= form_close(); ?>
                        <div class="card-body">
                            <div id="info-error"></div>
                            <?php $this->load->view('_templates/import_log', ['log_title' => 'Log Update Data Siswa']); ?>
                            <div class="table-responsive" id="file-preview">
                                <p class="text-center">Pastikan anda telah mengisi format yang telah disediakan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row d-none" id="download-tbl">
                <div style="display: flex;flex-direction: column">
                    <p style="font-weight: bold; font-size: large" id="doc-title">Update Foto Siswa</p>
                    <ul>
                        <li>
                            <span>Jangan merubah format tabel!</span>
                        </li>
                        <li>
                            <span>Hanya kolom NIS dan FOTO yang bisa diedit, jangan merubah isi kolom lain!</span>
                        </li>
                        <li>
                            <span>Jika NIS kosong, isi NIS dengan angka unik (jangan ada yang sama) </span>
                        </li>
                        <li>
                            <span>Gunakan format EXCEL untuk merubah data siswa selain FOTO</span>
                        </li>
                    </ul>
                </div>
                <table style="width:100%; font-size: 11pt; line-height: 1.3; border: 1px solid black; border-collapse: collapse; border-spacing: 0; page-break-after: always">
                    <thead>
                    <tr id="header-table" data-height="60" style="background-color: lightgrey"></tr>
                    </thead>
                    <tbody id="body-table">
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<script src="<?= base_url() ?>/assets/app/js/mammoth.browser.min.js"></script>
<script type="text/javascript" src="<?= base_url() ?>/assets/app/js/FileSaver.min.js"></script>
<script type="text/javascript" src="<?= base_url() ?>/assets/app/js/excel/exceljs.js"></script>
<script type="text/javascript" src="<?= base_url() ?>/assets/app/js/excel/js-excel-template.min.js"></script>
<script type="text/javascript" src="<?= base_url() ?>/assets/app/js/html-docx.js"></script>
<script type="text/javascript" src="<?= base_url() ?>/assets/app/js/convert-area.js"></script>
<script>
    const typeImport = '<?=$tipe?>';
    let dataSiswa = [];
    let keysExcel = 0;
    let isUploadType;

    $(document).ready(function () {
        ajaxcsrf();
        bsCustomFileInput.init()

        $('#input-file-events-excel').on('change', async function(e) {
            var files = e.target.files || [];
            if (!files.length) return;

            $('#file-preview').html('<span class="text-center">Pastikan anda telah mengisi format yang telah disediakan.</span>')
            const logger = ImportLogger.get('#import-log-panel');
            logger.reset('Membaca file Excel: ' + files[0].name, 'info');

            $('#submit-excel').attr('disabled', 'disabled');
            $('#download-tbl').html('')
            dataSiswa = [];
            isUploadType = null;

            try {
                const jsonData = await getDataFromExcel(files[0]);
                if (!jsonData.sheets || !jsonData.sheets.length) {
                    logger.addEntry({ level: 'error', row: '-', source: 'Excel', identity: files[0].name, column: 'Sheet', message: 'File Excel tidak memiliki worksheet.' });
                    return;
                }
                let tbl = $(' <table class="mb-4 table table-sm table-striped table-bordered nowrap w-100"></table>');
                createTable(jsonData[jsonData.sheets[0]], tbl);
            } catch (err) {
                logger.addEntry({ level: 'error', row: '-', source: 'Excel', identity: files[0].name, column: 'File Excel', message: 'Gagal membaca file Excel: ' + (err && err.message ? err.message : err) });
                swal.fire({ title: "Gagal", text: "File Excel tidak dapat dibaca", icon: "error" });
            }
        });

        $('#input-file-events-word').on('change', async function(e) {
            var files = e.target.files || [];
            if (!files.length) return;

            $('#file-preview').html('<span class="text-center">Pastikan anda telah mengisi format yang telah disediakan.</span>')
            ImportLogger.get('#import-log-panel').reset('Membaca file Word: ' + files[0].name, 'info');

            $('#submit-excel').attr('disabled', 'disabled');
            $('#download-tbl').html('')
            dataSiswa = [];
            isUploadType = null;
            parseWordDocxFile(files[0])
        });

        $('#formUpload').on('submit', function (e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            const limit = 900 / keysExcel
            uploadData(limit);
            return false;
        });

    });

    function parseWordDocxFile(file) {
        var showDiv = $('#file-preview')
        $('#info-error').html('')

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
            mammoth.convertToHtml({arrayBuffer: arrayBuffer}).then(function (resultObject) {
                //console.log('file', resultObject)
                if (resultObject.value === "") {
                    let html = '<div class="alert alert-default-warning" role="alert">' +
                        '<p class="mb-1 text-bold">Warning</p> <ul>';
                    for (const msg of resultObject.messages) {
                        html += '<li>'+msg.message+'</li>'
                    }
                    html += '</ul>' +
                        '<p class="mb-1 text-bold">File Word tidak terbaca,</p>' +
                        '<ul>' +
                        '<li>Edit dan save kembali file word</li>' +
                        '<li>Jika masih tidak terbaca, lakukan <b>Save As</b> untuk membuat salinan</li>' +
                        '</ul></div>';
                    $('#info-error').html(html)
                }
                showDiv.html(resultObject.value);
                setTimeout(function () {
                    const logger = ImportLogger.get('#import-log-panel');
                    let totalRead = 0;
                    showDiv.children().not("table").remove();
                    showDiv.children('table').each(function (i, v) {
                        $(this).addClass('table table-bordered w-100 table-soal');
                        const $trs = $(this).find('tr'), headers = $trs.splice(0, 1); // header rows
                        $trs.each(function (index, tr) {
                            var cekTbl = $(tr).parent().closest('td');
                            if (cekTbl.length === 0) {
                                const wordRow = index + 2;
                                totalRead++;
                                var id = $(this).find("td:eq(1)").text().trim();
                                var nis = $(this).find("td:eq(2)").text().trim();
                                var nama = $(this).find("td:eq(3)").text().trim();
                                var foto = $(this).find("td:eq(5)").find('img');
                                foto.each(function (ind, img) {
                                    $(img).attr('width', '100')
                                });
                                const identity = (nama || '(Tanpa Nama)') + (nis ? ' / ' + nis : (id ? ' [ID:' + id + ']' : ''));
                                if (id && nis) {
                                    if (!/^\d{5,30}$/.test(nis)) {
                                        $(this).find("td:eq(2)").addClass('bg-danger');
                                        logger.addEntry({ level: 'error', row: wordRow, source: 'Word', identity: identity, column: 'NIS', message: 'NIS wajib angka minimal 5 digit.' });
                                    }
                                    let siswa = {};
                                    siswa['row_num'] = wordRow;
                                    siswa['id_siswa'] = id;
                                    siswa['nis'] = nis;
                                    siswa['nama'] = nama;
                                    if (foto.length > 0) {
                                        const ftsiswa = $(foto[0]).attr('src');
                                        if (ftsiswa && ftsiswa.includes(';base64')) {
                                            const ext = ftsiswa.substring("data:image/".length, ftsiswa.indexOf(";base64"));
                                            siswa['foto'] = ftsiswa.split(';base64')[1];
                                            siswa['ext'] = ext;
                                        }
                                    }
                                    dataSiswa.push(siswa);
                                } else {
                                    const missCol = !id ? 'ID_SISWA' : 'NIS';
                                    logger.addEntry({ level: 'warning', row: wordRow, source: 'Word', identity: identity, column: missCol, message: `Baris dilewati karena kolom ${missCol} kosong.` });
                                    $(this).remove();
                                }
                            }
                        });
                    });
                    if (dataSiswa.length > 0) {
                        $('#submit-excel').removeAttr('disabled');
                    }
                    logger.setSummary({ total: totalRead, ok: dataSiswa.length });
                    logger.setBanner(dataSiswa.length > 0 ? `Pemeriksaan file Word selesai: ${dataSiswa.length} baris siap diupload.` : 'Tidak ada baris valid di file Word.', logger.hasErrors() || logger.hasWarnings() ? 'warning' : (dataSiswa.length > 0 ? 'success' : 'error'));
                    swal.close();
                    isUploadType = 'word';
                    keysExcel = 6;
                }, 500);
            });
        };
        reader.readAsArrayBuffer(file);
    }

    function createTable(list, selector) {
        const logger = ImportLogger.get('#import-log-panel');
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
        let previewLen = len > 50 ? 50 : len;
        if (len > 50) {
            logger.addEntry({ level: 'info', row: '-', source: 'Excel', identity: 'Preview', column: '-', message: `Preview tabel menampilkan 50 baris pertama dari total ${len} baris.` });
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

        if (list.rows.length > 0) {
            const remapped = remapSiswa(list.rows);
            dataSiswa = remapped.data;
            keysExcel = remapped.length || 45;
            isUploadType = 'excel';
            remapped.logEntries.forEach(entry => logger.addEntry(entry));
            logger.setSummary({ total: len, ok: dataSiswa.length });
            if (remapped.error.length > 0 || logger.hasErrors()) {
                logger.setBanner(`Pemeriksaan Excel: ${dataSiswa.length} valid, ${remapped.error.length} baris dilewati/bermasalah. Lihat Log di bawah.`, 'warning');
            } else {
                logger.setBanner(`File Excel valid: ${dataSiswa.length} baris siswa siap diupload.`, 'success');
            }
            if (dataSiswa.length > 0) {
                $('#submit-excel').removeAttr('disabled');
            }

            setTimeout(function () {
                swal.close();
            }, 500)

            // cek data required
            /*
            let arrNisnDup = [];
            let arrNisDup = [];
            let arrUserDup = [];
            $.each(data.errors, function (idx, o) {
                console.log(idx, o);
                if (o.nisn !== "") arrNisnDup.push("<br />" + idx + ": " +o.nisn);
                if (o.nis !== "") arrNisDup.push("<br />" + idx + ": " +o.nis);
                if (o.username !== "") arrUserDup.push("<br />" + idx + ": " +o.username);
            });
            let err = arrNisnDup.length ? `<b>${arrNisnDup.join("' ")}</b>` : '';
            err += arrNisDup.length ? `<br /><b>${arrNisDup.join("' ")}</b>` : '';
            err += arrUserDup.length ? `<br /><b>${arrUserDup.join("' ")}</b>` : '';
            swal.fire({
                title: "Gagal",
                html: 'cek kembali siswa berikut: <br />'+err+'',
                icon: "error"
            }).then(result => {});
             */

        } else {
            $('#submit-excel').attr('disabled', 'disabled');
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
                                        if (i===2||i===3||i===14||i===19||i===20||i===30||i===36||i===42) {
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

    async function downloadTemplate(kls, res) {
        const response = await fetch(base_url + 'uploads/import/format/format_update_siswa.xlsx')
        const arrayBuffer = await response.arrayBuffer()
        const excelTemplate = await JsExcelTemplate.fromArrayBuffer(arrayBuffer)
        excelTemplate.set("siswa", res.siswa);

        const blob = await excelTemplate.toBlob()
        saveAs(blob, `Update Data Siswa ${kls}.xlsx`);
    }

    function download(btn) {
        const idKls = $(btn).data('id');
        const kls = $(btn).data('kelas')
        //console.log('download', idKls)

        $.ajax({
            url: base_url + "datasiswa/downloaddata/"+idKls,
            method: "GET",
            success: function (result) {
                console.log("result", result);
                //createTable(kls, result.data)
                downloadTemplate(kls, result)
            }, error: function (xhr, status, error) {
                console.log("error", xhr.responseText);
                const err = JSON.parse(xhr.responseText)
                swal.fire({
                    title: "Error",
                    text: err.Message,
                    icon: "error"
                });
            }
        });
    }

    function downloadWord(btn) {
        const idKls = $(btn).data('id');
        const kls = $(btn).data('kelas')
        //console.log('download', idKls)

        $.ajax({
            url: base_url + "datasiswa/downloaddata/"+idKls,
            method: "GET",
            success: function (result) {
                if (result.siswa) {
                    prosesResult(result.siswa, kls)
                } else {

                }
            }, error: function (xhr, status, error) {
                console.log("error", xhr.responseText);
                const err = JSON.parse(xhr.responseText)
                swal.fire({
                    title: "Error",
                    text: err.Message,
                    icon: "error"
                });
            }
        });
    }

    function prosesResult(dataSiswa, kelas) {
        swal.fire({
            text: "Menyiapkan data foto kelas "+kelas+" ....",
            allowEscapeKey: false,
            allowOutsideClick: false,
            onOpen: () => {
                swal.showLoading();
            }
        });

        const headerTbl = [
            {title: "No.", key: 'number', isCenter: true, width: '60px'},
            {title: "ID", key: 'id_siswa', isCenter: true, width: '60px'},
            {title: "NIS", key: "nis", isNumber: true, isCenter: true, width: 'auto'},
            {title: "NAMA SISWA", key: "nama", width: 'auto'},
            {title: "JENIS KELAMIN (L/P)", key: "jenis_kelamin", isCenter: true, width: 'auto'},
            {title: "FOTO", key: "foto", isCenter: true, width: '100px'},
        ]

        let thead = '';
        let tbody = '';
        headerTbl.forEach(function (header) {
            console.log(header)
            thead += '<th style="width:'+header.width +'; border: 1px solid black;border-collapse: collapse;' +
                ' text-align: center;font-weight: bold;" class="text-center align-middle">'+
                '<span style="margin: 0; padding: 4px">'+header.title+'</span>' +
                '</th>';
        })
        dataSiswa.forEach(function (siswa, ind) {
            tbody += '<tr>';
            headerTbl.forEach(function (header) {
                if (header.key === 'number') {
                    tbody += '<td style="border: 1px solid black;text-align: center;padding: 4px">' +
                        (ind+1) +
                        '</td>';
                } else {
                    if (header.key === 'foto') {
                        tbody += '<td id="avatar-'+siswa.nis+'" style="border: 1px solid black;text-align: center;padding: 4px">'+
                            '           <img class="avatar" ' +
                            '                src="'+siswa.foto+'" alt="User Image" style="max-width: 60px; height: auto"> ' +
                            '</td>';
                    } else {
                        const center = header.isCenter ? 'text-align: center;' : ''
                        tbody += '<td style="border: 1px solid black;padding: 4px;'+center+'">'+siswa[header.key]+'</td>';
                    }
                }
            })
            tbody += '</tr>';
        })

        $('#header-table').html(thead)
        $('#body-table').html(tbody)

        let count = 0
        $(`.avatar`).each(async function (i, v) {
            const loaded = () => {
                return new Promise((resolve, reject) => {
                    let obj = {pos: i}
                    $(v).on("error", function () {
                        obj.error = true
                        const td = $(this).parent();
                        td.html('<span>&nbsp;&nbsp;</span>')
                        resolve(obj)
                    }).on('load', function () {
                        obj.error = false
                        // ==== Resize gambar dengan rasio asli ====
                        const canvas = document.createElement("canvas");
                        const ctx = canvas.getContext("2d");

                        const targetW = 100; // lebar tetap
                        const ratio = v.naturalHeight / v.naturalWidth;
                        const targetH = Math.round(targetW * ratio);

                        canvas.width = targetW;
                        canvas.height = targetH;

                        ctx.drawImage(v, 0, 0, targetW, targetH);

                        // Replace src dengan hasil resize
                        v.src = canvas.toDataURL("image/png");
                        resolve(obj)
                    })
                })
            }
            const imgs = await loaded()
            count ++
            if (count === dataSiswa.length) {
                saveWord(kelas)
            }
        });
    }

    function saveWord(kelas) {
        $('#doc-title').text(`Update Foto Siswa Kelas ${kelas}`)
        swal.close();
        var contentDocument = $('#download-tbl').convertToHtmlFile('detail', '');
        var content = '<!DOCTYPE html>' + contentDocument.documentElement.outerHTML;
        var converted = htmlDocx.asBlob(content, {
            size: 'A4',
            margins: {top: 700, bottom: 700, left: 1000, right: 1000}
        });
        saveAs(converted, `Foto Siswa Kelas ${kelas}.docx`);
    }

    function onRemoved() {
        $(".dropify-filename-inner").text("");
    }

    const mapping = [
        {"key":"2", "value":"nisn"},
        {"key":"3", "value":"nis"},
        {"key":"4", "value":"nama"},
        {"key":"5", "value":"jenis_kelamin"},
        {"key":"6", "value":"username"},
        {"key":"7", "value":"password"},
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

        for (let idx = 0; idx < array.length; idx++) {
            const data = array[idx];
            const excelRow = data.__excelRow || (idx + 2);
            let siswa = {};
            for (const key in data) {
                if (key === '__excelRow') continue;
                if (key && data[key] !== "") {
                    const map = mapping.find(function (o) {
                        return o.key === key;
                    });
                    if (map) siswa[map.value] = String(data[key]).trim();
                }
            }

            const keySiswa = Object.keys(siswa);
            const keysLength = keySiswa.length;
            if (keysLength > 0) {
                const identity = (siswa.nama || '(Tanpa Nama)') + (siswa.nisn ? ' / ' + siswa.nisn : (siswa.id_siswa ? ' [ID:' + siswa.id_siswa + ']' : ''));
                const missing = [];
                if (!siswa.id_siswa) missing.push('ID_SISWA');
                if (!siswa.nama) missing.push('NAMA SISWA');
                if (!siswa.nis || !/^\d{5,30}$/.test(String(siswa.nis))) missing.push('NIS (angka min 5 digit)');
                if (!siswa.nisn || !/^\d{5,20}$/.test(String(siswa.nisn))) missing.push('NISN (angka min 5 digit)');
                if (!siswa.jenis_kelamin) missing.push('JENIS KELAMIN');
                if (!siswa.username || String(siswa.username).length < 5) missing.push('USERNAME (min 5 kar.)');
                if (!siswa.password || String(siswa.password).length < 5) missing.push('PASSWORD (min 5 kar.)');

                if (missing.length === 0) {
                    siswa['row_num'] = excelRow;
                    if (keysLength + 1 > keys) keys = keysLength + 1;
                    result.push(siswa);
                } else {
                    logEntries.push({
                        level: 'error',
                        row: excelRow,
                        source: 'Excel',
                        identity: identity,
                        column: missing.join(', '),
                        message: 'Baris dilewati karena data wajib belum lengkap atau format tidak sesuai.'
                    });
                    reqs.push(siswa);
                }
            }
        }
        return {
            data: result,
            length: keys || 45,
            error: reqs,
            logEntries: logEntries
        };
    }

    async function uploadData(limit) {
        const logger = ImportLogger.get('#import-log-panel');
        const safeLimit = Math.max(1, Math.floor(limit || 20));
        const pages = Math.ceil(dataSiswa.length / safeLimit);
        if (!pages || pages === 0) {
            swal.fire({ title: "Tidak Ada Data Valid", text: "Perbaiki baris error di Log Update sebelum upload.", icon: "warning" });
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
        let totalUpdated = 0;
        let totalSkipped = 0;
        let hadError = false;

        for (let i = 0; i < pages; i++) {
            let pagePost = i + 1;
            const siswas = await paginate(pagePost, safeLimit);

            let formDataSiswa = new FormData($('#formUpload')[0]);
            let url = '';
            if (siswas.length > 0 && isUploadType) {
                let ids = [];
                for (const siswa of siswas) {
                    if (siswa.id_siswa) ids.push(siswa.id_siswa);
                    for (const key in siswa) {
                        formDataSiswa.append(`siswa[${siswa.id_siswa}][${key}]`, siswa[key]);
                    }
                }
                if (isUploadType === 'excel') {
                    formDataSiswa.append(`ids`, JSON.stringify(ids));
                    url = "datasiswa/updateall";
                } else {
                    url = "datasiswa/update_foto";
                }
            }

            try {
                const data = await ajaxPost(url, formDataSiswa);
                totalUpdated += Number(data.updated !== undefined ? data.updated : (data.status ? siswas.length : 0));
                totalSkipped += Number(data.skipped || 0);
                if (Array.isArray(data.log) && data.log.length > 0) {
                    logger.addEntries(data.log);
                }
                if (!data.status && !data.partial) {
                    hadError = true;
                }
            } catch (err) {
                hadError = true;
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

        logger.setSummary({ ok: totalUpdated });
        if (totalUpdated > 0 && !logger.hasErrors() && !hadError) {
            logger.setBanner(`Update selesai: ${totalUpdated} data siswa berhasil diperbarui.`, 'success');
            logger.addEntry({ level: 'success', row: '-', source: 'Server', identity: 'Semua Data', column: 'Database', message: `${totalUpdated} siswa berhasil diperbarui.` });
            swal.fire({
                title: "Berhasil",
                text: `${totalUpdated} data siswa berhasil diperbarui.`,
                icon: "success"
            }).then(result => {
                if (result.value) {
                    window.history.back();
                }
            });
        } else if (totalUpdated > 0) {
            logger.setBanner(`Update selesai dengan catatan: ${totalUpdated} diperbarui, ${totalSkipped} dilewati/error. Lihat Log di bawah.`, 'warning');
            swal.fire({
                title: "Selesai Sebagian",
                text: `${totalUpdated} siswa diperbarui, ${totalSkipped} gagal/dilewati. Lihat Log Update di bawah untuk kendala & penyelesaiannya.`,
                icon: "warning"
            });
        } else {
            const firstErr = logger.entries.find(e => e.level === 'error');
            const kendalaMsg = firstErr ? firstErr.message : 'Gagal memperbarui data siswa.';
            const solusiMsg = firstErr && firstErr.solution ? firstErr.solution : 'Periksa baris error di tabel Log Update di bawah.';
            logger.setBanner(`Update gagal: ${kendalaMsg} — Cara penyelesaian: ${solusiMsg}`, 'error');
            swal.fire({
                title: "Proses Update Gagal",
                html: `<div class="text-left"><b>Kendala:</b><br>${ImportLogger.escapeHtml(kendalaMsg)}<br><br><b>Cara penyelesaian:</b><br>${ImportLogger.escapeHtml(solusiMsg)}</div>`,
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

</script>