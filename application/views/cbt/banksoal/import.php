<div class="content-wrapper bg-white">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-9">
                    <h1><?= $subjudul ?></h1>
                </div>
                <div class="col-3">
                    <button onclick="window.history.back();" type="button" class="btn btn-sm btn-danger float-right">
                        <i class="fas fa-arrow-circle-left"></i><span
                                class="d-none d-sm-inline-block ml-1">Kembali</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="col-lg-12 p-0">
                <div class="alert alert-danger shadow align-content-center" role="alert">
                    <strong>Catatan!</strong> untuk import data dari file excel/word, silahkan download templatenya
                    terlebih dahulu.
                </div>
            </div>
            <div class="col-lg-12 p-0">
                <?php $this->load->view('_templates/import_guide', ['guide_type' => 'soal']); ?>
            </div>

            <div class="card my-shadow mb-4">
                <div class="card-header">
                    <h6 class="card-title"><b>Upload Soal <?= $bank->nama_mapel . " kelas " . $bank->bank_level ?></b>
                    </h6>
                    <input type="hidden" name="bank_id" id="formInput" class="form-control">
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <a href="<?= base_url('uploads/import/format/format_soal_akm.docx') ?>"
                               class="btn-success btn mb-1 w-100"
                               download="Template Soal <?= $bank->nama_mapel ?> <?= $bank->bank_kode ?>">
                                <i class="fas fa-download"></i><span class="ml-2">Download Template</span>
                            </a>
                        </div>
                        <div class="col-md-8 mb-3">
                            <div class="row">
                                <div class="col-8">
                                    <?= form_open_multipart('', array('id' => 'formPreviewWord')); ?>
                                    <div class="custom-file">
                                        <input type="file" name="upload_file" class="custom-file-input input-sm"
                                               id="upload-word" accept=".doc, .docx">
                                        <label class="custom-file-label" for="upload-word">Upload Soal</label>
                                    </div>
                                    <?= form_close(); ?>
                                </div>
                                <div class="col-4">
                                    <button type="button" class="btn btn-primary w-100" onclick="getData()">
                                        <i class="fas fa-cloud-upload-alt mr-2"></i>Upload
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="file-preview" class="table-responsive"
                         data-id="<?= $this->security->get_csrf_hash() ?>"
                         data-name="<?= $this->security->get_csrf_token_name() ?>">
                        <div class="alert alert-default-info align-content-center" role="alert">
                            Sebelum upload, pastikan anda telah mengisi format yang telah disediakan.
                        </div>
                    </div>
                    <?php $this->load->view('_templates/import_log', ['log_title' => 'Log Upload & Import Soal (Word)']); ?>
                </div>
            </div>
        </div>
    </section>
</div>
<?= form_open('create', array('id' => 'grouping')) ?>
<div id="input-soal-word" class="d-none"></div>
<?= form_close() ?>

<script type="text/javascript"
        src="<?= base_url() ?>/assets/plugins/jquery-table2json/src/tabletojson-cell.js"></script>
<script type="text/javascript" src="<?= base_url() ?>/assets/plugins/jquery-table2json/src/tabletojson-row.js"></script>
<script type="text/javascript" src="<?= base_url() ?>/assets/plugins/jquery-table2json/src/tabletojson.js"></script>
<script src="<?= base_url() ?>/assets/app/js/mammoth.browser.min.js"></script>
<script src="<?= base_url() ?>/assets/app/js/docx.js"></script>

<script>
    const bank_id = '<?= $bank->id_bank ?>';
    const jenjang = '<?= $setting->jenjang ?>';
    $(function () {
        bsCustomFileInput.init();
    });

    let pg;
    let essai;
    let filename = '';
    $(document).ready(function () {
        ajaxcsrf();

        $('#upload-word').on('change', function (e) {
            filename = e.target.files && e.target.files.length ? e.target.files[0].name : '';
            parseWordDocxFile(e.target.files, '#file-preview');
        });
    });

    async function parseWordDocxFile(inputElement, showDiv) {
        const files = inputElement || [];
        if (!files.length) return;

        swal.fire({
            title: "Mempersiapkan upload",
            text: "Silahkan tunggu....",
            allowEscapeKey: false,
            allowOutsideClick: false,

            onOpen: () => {
                swal.showLoading();
            }
        });

        const file = files[0];
        const logger = ImportLogger.get('#import-log-panel');
        logger.reset('Membaca file Word: ' + file.name, 'info');

        let zip;
        try {
            const arrayBuffer = await file.arrayBuffer();
            zip = await JSZip.loadAsync(arrayBuffer);
        } catch (err) {
            logger.addEntry({ level: 'error', row: '-', source: 'Word', identity: file.name, column: 'File Word', message: 'Gagal membuka file .docx: ' + (err && err.message ? err.message : err) });
            logger.setBanner('File Word rusak atau bukan format .docx yang valid.', 'error');
            swal.fire({ title: 'Gagal', text: 'File Word tidak dapat dibuka.', icon: 'error' });
            return;
        }

        // 1. Bersihkan document.xml
        const documentXmlPath = "word/document.xml";
        let documentXml = await zip.file(documentXmlPath).async("string");
        documentXml = documentXml
            .replace(/<w:altChunk[^>]*\/>/g, "")
            .replace(/<w:altChunk[\s\S]*?<\/w:altChunk>/g, "");
        zip.file(documentXmlPath, documentXml);

        // 2. Bersihkan document.xml.rels
        const relsPath = "word/_rels/document.xml.rels";
        if (zip.file(relsPath)) {
            let relsXml = await zip.file(relsPath).async("string");

            // Hapus Relationship ke altChunk
            relsXml = relsXml.replace(/<Relationship[^>]+Type="[^"]*aFChunk[^"]*"[^>]*\/>/g, "");

            zip.file(relsPath, relsXml);
        }

        // 3. Generate ulang file docx
        const cleanedDocxBlob = await zip.generateAsync({ type: "blob" });

        console.time();
        //var reader = new FileReader();

        const options = {
            styleMap: ["u => u", "strike => del"]
        };
        mammoth.convertToHtml({arrayBuffer: await cleanedDocxBlob.arrayBuffer()}, options).then(function (resultObject) {
            if (resultObject.value === "") {
                let html = '<div class="alert alert-default-warning" role="alert">' +
                    '<p class="mb-1 text-bold">Warning</p> <ul>';
                for (const msg of resultObject.messages) {
                    html += '<li>'+msg.message+'</li>'
                    logger.addEntry({ level: 'error', row: '-', source: 'Word', identity: file.name, column: 'Dokumen', message: msg.message });
                }
                html += '</ul>' +
                    '<p class="mb-1 text-bold">File Word tidak terbaca,</p>' +
                    '<ul>' +
                    '<li>Edit dan save kembali file word</li>' +
                    '<li>Jika masih tidak terbaca, lakukan <b>Save As</b> untuk membuat salinan</li>' +
                    '<li>Refresh halaman ini terlebih dahulu, lalu upload kembali</li>' +
                    '</ul></div>';
                $(showDiv).html(html);
                logger.setBanner('Isi file Word tidak terbaca atau kosong.', 'error');
                swal.close();
                return;
            }

            $(showDiv).html(resultObject.value);
            const jenisLabelMap = { '1': 'PG', '2': 'PG Kompleks', '3': 'Menjodohkan', '4': 'Isian Singkat', '5': 'Esai' };
            setTimeout(function () {
                let jmlSoal = 0;
                let jmlDihapus = 0;

                $(showDiv).children().not("table").remove();
                $(showDiv).children('table').each(function (i, v) {
                    const tabelNo = i + 1;
                    $(this).addClass('table table-bordered w-100 table-soal');

                    const $trs = $(this).find('tr'), headers = $trs.splice(0, 1); // header rows

                    let indexTr = 0;
                    let hide = false;
                    $trs.each(function (index, tr) {
                        let jawab;
                        const cekTbl = $(tr).parent().closest('td');
                        if (cekTbl.length === 0) {
                            $(this).addClass('tr-soal');
                            const $tds = $(this).find('td');
                            $tds.each(function (it, td) {
                                const tdlength = $(td).closest('tr').hasClass('tr-soal');
                                if (tdlength) $(td).addClass('td-soal');
                                $(td).find('table').addClass('table table-bordered table-inner');
                            });

                            const rows = $(this).find("td:eq(0)").attr('rowspan');
                            const nomor = $(this).find("td:eq(0)").text().trim();
                            const soal = $(this).find("td:eq(1)").text().trim();
                            const jenis = $(this).find("td:eq(2)").text().trim();
                            const jLabel = jenisLabelMap[jenis] || ('Tipe ' + (jenis || '?'));
                            const soalLoc = `Tabel #${tabelNo} / Baris ${index + 2}`;
                            const soalIdent = `${jLabel} - No. ${nomor || '?'}`;

                            if (rows != null) {
                                const imgSoal = $(this).find("td:eq(1)").find('img').length;
                                indexTr = 1;
                                if (jenis === '1' || jenis === '2') {
                                    jmlSoal++;
                                    const noSoal = soal === '' && imgSoal === 0;
                                    const jawaban = $(this).find("td:eq(4)").text().trim();
                                    hide = jawaban.length === 0 && noSoal;
                                    if (hide) {
                                        $(this).remove();
                                        jmlDihapus++;
                                        logger.addEntry({ level: 'error', row: soalLoc, source: 'Word', identity: soalIdent, column: 'SOAL / JAWABAN', message: 'Teks soal maupun opsi jawaban kosong sehingga dilewati.' });
                                    }
                                } else if (jenis === '3') {
                                    jmlSoal++;
                                    const imgBaris = $(this).find("td:eq(4)").find('img').length;
                                    const imgkolom = $(this).find("td:eq(6)").find('img').length;

                                    const baris = $(this).find("td:eq(4)").text().trim();
                                    const kolom = $(this).find("td:eq(6)").text().trim();
                                    const jawabKode = $(this).find("td:eq(7)").text().trim();
                                    const jawab = $(this).find("td:eq(8)").text().trim();

                                    const noSoal = soal === '' && imgSoal === 0;
                                    const noBaris = baris === '' && imgBaris === 0;
                                    const noKolom = kolom === '' && imgkolom === 0;
                                    const noJawaban = jawab === '' || jawabKode === '';

                                    hide = (noBaris && noKolom && noSoal) || noJawaban;
                                    if (hide) {
                                        $(this).remove();
                                        jmlDihapus++;
                                        const reason = noJawaban ? 'Kolom KUNCI (KODE BARIS / KODE KOLOM) tidak lengkap.' : 'Teks soal, baris, maupun kolom kosong.';
                                        logger.addEntry({ level: 'error', row: soalLoc, source: 'Word', identity: soalIdent, column: noJawaban ? 'KUNCI' : 'SOAL/BARIS/KOLOM', message: reason + ' Soal dilewati.' });
                                    }
                                }
                            } else {
                                indexTr += 1;
                                if (jenis === '4' || jenis === '5') {
                                    jmlSoal++;
                                    const imgSoal = $(this).find("td:eq(1)").find('img').length;
                                    jawab = $(this).find("td:eq(3)").text().trim();
                                    const noSoal = soal === '' && imgSoal === 0;
                                    hide = jawab === '' && noSoal;
                                    if (hide) {
                                        $(this).remove();
                                        jmlDihapus++;
                                        logger.addEntry({ level: 'error', row: soalLoc, source: 'Word', identity: soalIdent, column: 'SOAL / JAWABAN', message: 'Soal isian/esai dan jawaban sama-sama kosong sehingga dilewati.' });
                                    }
                                }
                            }
                            if (indexTr > 1 && hide) {
                                $(this).remove();
                            }
                        }
                    });

                    $(this).find('p').each(function () {
                        const arabic = /[\u0600-\u06FF]/;
                        const string = $(this).text();
                        if (arabic.test(string)) {
                            $(this).css({
                                'font-size': '16pt',
                                'font-family': 'Calibri',
                                'direction': 'rtl',
                                'text-align': 'justify'
                            });
                        }
                    });
                });

                const attrId = document.getElementById("formInput");
                attrId.setAttribute("value", bank_id);
                swal.close();

                setTimeout(function () {
                    const rows = document.querySelectorAll("table tr.tr-soal");

                    rows.forEach((row, index) => {
                        const td = row.querySelector("td[rowspan]");
                        if (td) {
                            const rowspan = parseInt(td.getAttribute("rowspan"));
                            const groupedRows = [];

                            for (let i = 0; i < rowspan; i++) {
                                if (rows[index + i]) groupedRows.push(rows[index + i]);
                            }

                            let kunci = [];
                            let nomor = '0';
                            let jenis = null;

                            groupedRows.forEach((gr, gIdx) => {
                                const tds = gr.querySelectorAll("td.td-soal");
                                if (gIdx === 0) {
                                    nomor = tds[0]?.textContent.trim();
                                    jenis = tds[2]?.textContent.trim();
                                }

                                if (jenis === '1' || jenis === '2') {
                                    const indexKunci = gIdx === 0 ? 3 : 0;
                                    const indexJawab = gIdx === 0 ? 5 : 2;
                                    const pilihan = tds[indexKunci]?.textContent.trim();
                                    const indikator = tds[indexJawab]?.textContent.trim();

                                    if (indikator && indikator.toLowerCase() === "v") {
                                        kunci.push(pilihan);
                                    }
                                } else if (jenis === '3') {
                                    const indexKunci = gIdx === 0 ? 7 : 4;
                                    const indexJawab = gIdx === 0 ? 8 : 5;

                                    const pilihan = tds[indexKunci]?.textContent.trim();
                                    const indikator = tds[indexJawab]?.textContent.trim();

                                    if (pilihan && indikator) {
                                        kunci.push({'baris': pilihan, 'kolom': indikator});
                                    } else if ((pilihan && !indikator) || (!pilihan && indikator)) {
                                        kunci = [];
                                    }
                                }
                            });

                            if (kunci.length === 0 && (jenis === '1' || jenis === '2' || jenis === '3')) {
                                groupedRows.forEach(gr => gr.remove());
                                jmlDihapus++;
                                const jLabel = jenisLabelMap[jenis] || ('Tipe ' + (jenis || '?'));
                                logger.addEntry({
                                    level: 'error',
                                    row: `Soal No. ${nomor || '?'}`,
                                    source: 'Word',
                                    identity: jLabel,
                                    column: 'KUNCI',
                                    message: 'Kunci jawaban belum ditandai ("v") atau pasangan baris/kolom kosong — soal dihapus dari daftar upload.'
                                });
                            }
                        }
                    });

                    const readyCount = Math.max(0, jmlSoal - jmlDihapus);
                    logger.setSummary({ total: jmlSoal, ok: readyCount });
                    if (readyCount === 0) {
                        logger.setBanner('Tidak ada soal siap upload. Periksa tabel Log di bawah untuk memperbaiki file Word.', 'error');
                    } else if (jmlDihapus > 0) {
                        logger.setBanner(`Pemeriksaan selesai: ${readyCount} soal siap upload, ${jmlDihapus} soal dilewati/dihapus (lihat Log di bawah).`, 'warning');
                    } else {
                        logger.setBanner(`File Word valid: ${readyCount} soal siap diupload ke bank soal.`, 'success');
                    }
                    $(showDiv).prepend(`<div class="alert alert-default-info align-content-center" role="alert">Jumlah Soal yang akan diupload: <b>${readyCount}</b> (dilewati/error: <b>${jmlDihapus}</b>)</div>`);

                }, 1000)
            }, 500);
        });
    }

    function getData() {
        if (filename === '') {
            showDangerToast('Pilih File dulu');
            return;
        }
        swal.fire({
            title: "Import soal ke database",
            text: "Silahkan tunggu....",
            allowEscapeKey: false,
            allowOutsideClick: false,
            onOpen: () => {
                swal.showLoading();
            }
        });

        var tempJenis = "0";
        var index = 0;
        var $tables = $('.table-soal');
        var tbls = {};

        let formData = new FormData($('#grouping')[0])
        formData.append("id_bank", bank_id)

        $.each($tables, function (i, row) {
            var tbl = $(this).find('.tr-soal').get().map(function (row) {
                return $(row).find('.td-soal').get().map(function (cell) {
                    return $(cell).html();
                });
            });
            if (tbl[0] === undefined) return;
            //console.log('tabel1', tbl[0])
            var rowSoal = 0;
            if (i === index) {
                var p = tbl[0][2];
                tempJenis = $(p).text().trim();
                rowSoal = 0;

                if (isNaN(parseInt(tempJenis))) {
                    p = tbl[1][2];
                    tempJenis = $(p).text().trim();
                    rowSoal = 1;

                    if (isNaN(parseInt(tempJenis))) {
                        p = tbl[2][2];
                        tempJenis = $(p).text().trim();
                        rowSoal = 2;
                    }
                }
            }

            var myRows = {};
            var no1 = 0;
            var no3 = 0;
            for (let j = rowSoal; j < tbl.length; j++) {
                var items = tbl[j];
                myRows[j] = {};
                if (tempJenis == "1" || tempJenis == "2") {
                    if (items.length === 6) {
                        var no = $(items[0]).text().trim();
                        no1 = no;
                        const imgCheck = $(items[1]).find('img').length > 0
                        var soalCek = $(items[1]).text().trim();
                        var ops = $(items[3]).text().trim();
                        var knc = $(items[5]).text().trim();

                        if (soalCek != "" || imgCheck) {
                            formData.append('soal[' + tempJenis + ']' +'[' + no + '][soal]', encodeURIComponent(removeUrl(items[1])));
                            formData.append('soal[' + tempJenis + ']' + '[' + no + '][opsi][' + ops + ']', encodeURIComponent(removeUrl(items[4])));

                            if (knc != "" && knc.toUpperCase() == "V") {
                                formData.append('soal[' + tempJenis + ']' + '[' + no + '][kunci][]', ops);
                            }
                        }
                    } else {
                        myRows[j]['NO'] = no1;
                        myRows[j]['SOAL'] = '';
                        myRows[j]['JENIS'] = tempJenis;
                        var ops1 = $(items[0]).text().trim();

                        formData.append('soal[' + tempJenis + ']' + '[' + no1 + '][opsi][' + ops1 + ']', encodeURIComponent(removeUrl(items[1])));

                        var knc1 = $(items[2]).text().trim();
                        if (knc1 != "" && knc1.toUpperCase() == "V") {
                            formData.append('soal[' + tempJenis + ']' + '[' + no1 + '][kunci][]', ops1);
                        }
                    }
                } else if (tempJenis == '3') {
                    if (items.length === 9) {
                        no3 = $(items[0]).text().trim(); // nomor

                        var kd_baris = $(items[3]).text().trim().toUpperCase();
                        var kd_kolom = $(items[5]).text().trim().toUpperCase();
                        var kd_kunci = $(items[7]).text().trim().toUpperCase();

                        formData.append('soal[' + tempJenis + ']' + '[' + no3 + '][soal]', encodeURIComponent(removeUrl(items[1])));

                        const imgBrs = $(items[4]).find('img').length > 0
                        var brs = $(items[4]).text().trim();
                        if (brs != "" || imgBrs) {
                            formData.append('soal[' + tempJenis + ']' + '[' + no3 + '][baris][' + kd_baris + ']', encodeURIComponent(removeUrl(items[4])));
                        }

                        const imgKlm = $(items[6]).find('img').length > 0
                        var klm = $(items[6]).text().trim();
                        if (klm != "" || imgKlm) {
                            formData.append('soal[' + tempJenis + ']' + '[' + no3 + '][kolom][' + kd_kolom + ']', encodeURIComponent(removeUrl(items[6])));
                        }

                        var kncs = $(items[8]).text().trim().toUpperCase();
                        if (kncs != "") {
                            formData.append('soal[' + tempJenis + ']' + '[' + no3 + '][kunci][' + kd_kunci + ']', kncs);
                        }
                    } else {
                        var kd_baris1 = $(items[0]).text().trim().toUpperCase();
                        var kd_kolom1 = $(items[2]).text().trim().toUpperCase();
                        var kd_kunci1 = $(items[4]).text().trim().toUpperCase();

                        const imgBrs1 = $(items[1]).find('img').length > 0
                        var brs1 = $(items[1]).text().trim();
                        if (brs1 != "" || imgBrs1) {
                            formData.append('soal[' + tempJenis + ']' + '[' + no3 + '][baris][' + kd_baris1 + ']', encodeURIComponent(removeUrl(items[1])));
                        }

                        const imgKlm1 = $(items[3]).find('img').length > 0
                        var klm1 = $(items[3]).text().trim();
                        if (klm1 != "" || imgKlm1) {
                            formData.append('soal[' + tempJenis + ']' + '[' + no3 + '][kolom][' + kd_kolom1 + ']', encodeURIComponent(removeUrl(items[3])));
                        }

                        var kncs1 = $(items[5]).text().trim().toUpperCase();
                        if (kncs1 != "") {
                            formData.append('soal[' + tempJenis + ']' + '[' + no3 + '][kunci][' + kd_kunci1 + ']', kncs1);
                        }
                    }
                } else {
                    var no4 = $(items[0]).text().trim();
                    formData.append('soal[' + tempJenis + ']' + '[' + no4 + '][soal]', encodeURIComponent(removeUrl(items[1])));
                    if (tempJenis == '4') {
                        formData.append('soal[' + tempJenis + ']' + '[' + no4 + '][kunci]', $(items[3]).text().trim());
                    } else {
                        formData.append('soal[' + tempJenis + ']' + '[' + no4 + '][kunci]', encodeURIComponent(removeUrl(items[3])));
                    }
                }
                tbls[tempJenis] = myRows;
            }
            index++;
        });

        setTimeout(function () {
            //console.log('old_json', datapost);
            console.log('form', Object.fromEntries(formData))
            sendData(formData);
        }, 500);
    }

    function sendData(datapost) {
        const logger = ImportLogger.get('#import-log-panel');
        swal.fire({
            text: "Silahkan tunggu....",
            allowEscapeKey: false,
            allowOutsideClick: false,
            onOpen: () => {
                swal.showLoading();
            }
        });
        $.ajax({
            url: base_url + "cbtbanksoal/uploadsoal",
            method: "POST",
            processData: false,
            contentType: false,
            data: datapost,
            success: function (result) {
                console.log("result", result);
                if (Array.isArray(result.log) && result.log.length > 0) {
                    logger.addEntries(result.log);
                }
                const inserted = Number(result.insert || 0);
                logger.setSummary({ ok: inserted });
                if (inserted > 0 && !logger.hasErrors()) {
                    logger.setBanner(`Import selesai: ${inserted} dari ${result.total || 0} soal tersimpan ke bank soal.`, 'success');
                    logger.addEntry({ level: 'success', row: '-', source: 'Server', identity: 'Bank Soal', column: 'Database', message: `${inserted} soal berhasil disimpan.` });
                    swal.fire({
                        title: "Sukses",
                        html: "Total isi soal: <b>" + result.total + "</b><br>Total soal diimport: <b>" + result.insert + "</b>",
                        icon: "success",
                        showCancelButton: false,
                        confirmButtonColor: "#3085d6",
                    }).then(r => {
                        if (r.value) {
                            window.history.back();
                        }
                    });
                } else if (inserted > 0) {
                    logger.setBanner(`Import selesai dengan catatan: ${inserted} soal disimpan, namun ada baris yang dilewati/error (lihat Log di bawah).`, 'warning');
                    swal.fire({
                        title: "Selesai Sebagian",
                        html: "Total soal diimport: <b>" + inserted + "</b><br>Beberapa soal bermasalah/dilewati — lihat Log Import di bawah.",
                        icon: "warning"
                    });
                } else {
                    logger.setBanner('Import soal gagal: tidak ada soal yang disimpan. Periksa Log Import di bawah.', 'error');
                    swal.fire({
                        title: "Gagal",
                        text: "Tidak ada soal berhasil diimpor. Periksa Log Import di bawah untuk detailnya.",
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
                    title: "Import Soal Gagal",
                    html: `<div class="text-left"><b>Kendala:</b><br>${ImportLogger.escapeHtml(parsed.message)}<br><br><b>Cara penyelesaian:</b><br>${ImportLogger.escapeHtml(parsed.solution)}</div>`,
                    icon: "error"
                });
            }
        });
    }

    function appendFileAndSubmit(id, imageURL, fileName) {
        var datapost = $('#grouping').serialize() + "&src=" + imageURL.replace(/\+/g, "%2B") + "&name=" + fileName;
        $.ajax({
            url: base_url + "cbtbanksoal/uploadsoalimage",
            data: datapost,
            type: "POST",
            error: function (err) {
                console.error(err);
            },
            success: function (data) {
                $(id).attr('src', base_url + data.src);
                //$(id).attr('data-imgsrc', data.src);
                //console.log(data);
            },
            complete: function () {
                //console.log("Request finished.");
            }
        });
    }

    function removeUrl(str) {
        return str.replace(base_url, '');
    }

</script>
