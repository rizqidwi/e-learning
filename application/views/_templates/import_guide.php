<?php
$guideType = isset($guide_type) ? $guide_type : 'umum';
$GLOBALS['import_guide_idx'] = isset($GLOBALS['import_guide_idx']) ? ($GLOBALS['import_guide_idx'] + 1) : 1;
$collapseId = 'import-guide-body-' . $GLOBALS['import_guide_idx'];

$specificRules = [];
switch ($guideType) {
    case 'guru':
        $specificRules[] = '<b>NIP (khususnya saat upload Word dengan foto):</b> hindari karakter path <code>/</code>, <code>\</code>, atau <code>:</code> karena NIP dipakai sebagai nama file foto profil.';
        $specificRules[] = '<b>Kolom wajib &amp; kode:</b> isi <b>Nama Guru</b>, <b>Kode Guru</b>, <b>Username</b>, dan <b>Password</b> sesuai template (pastikan Username tidak bentrok dengan akun aktif lain), serta <b>Jenis Kelamin</b> dengan <code>L</code> atau <code>P</code>.';
        $specificRules[] = '<b>Struktur template:</b> jangan mengubah urutan atau judul header kolom pada template Excel/Word.';
        break;
    case 'siswa':
        $specificRules[] = '<b>NIS &amp; NISN:</b> isi angka murni tanpa spasi, strip (<code>-</code>), titik (<code>.</code>), atau petik tambahan (<code>\'</code>).';
        $specificRules[] = '<b>Akun &amp; kelas:</b> pastikan <b>Username</b>/<b>NIS</b> unik (tidak bentrok dengan akun aktif lain) dan kelas sesuai data master.';
        $specificRules[] = '<b>Struktur template:</b> jangan mengubah urutan atau judul header kolom pada template Excel/Word.';
        break;
    case 'mapel':
        $specificRules[] = '<b>Nama &amp; Kode Mapel:</b> tanda baca umum pada isi sel (seperti <code>-</code>, <code>/</code>, <code>&amp;</code>) aman digunakan; hindari emoji dan tag skrip.';
        $specificRules[] = '<b>Struktur template:</b> jangan mengubah urutan atau judul header kolom pada template Excel/Word.';
        break;
    case 'soal':
        $specificRules[] = '<b>Aturan ketat kolom kode Word:</b> isi kolom <code>NO</code>, <code>OPSI</code>, dan <code>KODE BARIS/KOLOM</code> (soal menjodohkan) <b>hanya dengan huruf atau angka polos</b> (contoh: <code>1</code>, <code>2</code>, <code>A</code>, <code>B</code>, <code>K1</code>, <code>B1</code>). <b>Jangan</b> pakai titik, kurung, atau spasi seperti <code>1.</code>, <code>(A)</code>, atau <code>A.</code> karena server hanya mengizinkan kunci POST <code>a-z 0-9 : _ / | -</code> (error <i>Disallowed Key Characters</i>).';
        $specificRules[] = '<b>Isi pertanyaan &amp; jawaban:</b> teks Arab serta tanda baca standar aman digunakan; hindari <b>emoji</b> (<code>😊</code>, <code>📚</code>, dll.).';
        break;
    case 'rapor':
        $specificRules[] = '<b>Jangan ubah judul/header kolom Excel:</b> jangan menambahkan kurung <code>()</code>, <code>%</code>, <code>&amp;</code>, <code>+</code>, koma, atau spasi yang mengubah header template. Header dikirim sebagai kunci data ke server dan karakter di luar <code>a-z 0-9 : _ / | -</code> akan ditolak (error <i>Disallowed Key Characters</i>).';
        $specificRules[] = '<b>Kolom Nilai &amp; Catatan:</b> isi nilai sesuai format angka template (tanpa simbol <code>%</code> atau teks tambahan) dan hindari <b>emoji</b> pada catatan/deskripsi.';
        break;
    case 'alumni':
        $specificRules[] = '<b>NIS, NISN &amp; Tahun Lulus:</b> gunakan angka murni tanpa spasi, strip (<code>-</code>), titik (<code>.</code>), atau petik tambahan (<code>\'</code>).';
        $specificRules[] = '<b>Struktur template:</b> jangan mengubah urutan atau judul header kolom pada template Excel.';
        break;
}
?>
<div class="card card-outline card-info my-shadow mb-3">
    <div class="card-header py-2 d-flex align-items-center justify-content-between">
        <h3 class="card-title mb-0" style="font-size: 0.95rem;">
            <i class="fas fa-info-circle text-info mr-1"></i> Panduan Karakter &amp; Format File Import
        </h3>
        <button type="button"
                class="btn btn-tool btn-sm"
                data-toggle="collapse"
                data-target="#<?= html_escape($collapseId) ?>"
                aria-expanded="true"
                aria-controls="<?= html_escape($collapseId) ?>"
                title="Tampilkan / Sembunyikan Panduan">
            <i class="fas fa-chevron-up mr-1"></i><span class="d-none d-sm-inline">Tampil/Sembunyi</span>
        </button>
    </div>
    <div id="<?= html_escape($collapseId) ?>" class="collapse show">
        <div class="card-body py-2 px-3" style="font-size: 0.875rem;">
            <div class="row">
                <div class="col-md-6 mb-2 mb-md-0">
                    <div class="text-success font-weight-bold mb-1">
                        <i class="fas fa-check-circle mr-1"></i> Aman pada isi sel data:
                    </div>
                    <ul class="pl-3 mb-0">
                        <li>Tanda baca umum: <code>.</code> <code>,</code> <code>/</code> <code>-</code> <code>'</code> <code>&amp;</code> <code>@</code> <code>%</code> <code>+</code>, gelar akademik (<code>S.Pd., M.Pd.</code>), rumus/tanggal Excel, dan teks berformat.</li>
                        <?php if ($guideType === 'soal') : ?>
                            <li>Teks Arab &amp; simbol matematika umum pada isi soal/opsi jawaban.</li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="col-md-6">
                    <div class="text-danger font-weight-bold mb-1">
                        <i class="fas fa-exclamation-triangle mr-1"></i> Hindari saat pengisian:
                    </div>
                    <ul class="pl-3 mb-0">
                        <li><b>Emoji / simbol 4-byte</b> (<code>😊</code>, <code>📚</code>, <code>✅</code>, dll.) &mdash; koneksi database memakai <code>utf8</code> (bukan <code>utf8mb4</code>) sehingga dapat gagal simpan (<i>Incorrect string value</i>).</li>
                        <li><b>Tag HTML/skrip mentah</b> (<code>&lt;script&gt;</code>, atribut <code>on...=</code>) &mdash; dapat diubah atau dihapus oleh filter keamanan input.</li>
                    </ul>
                </div>
            </div>
            <?php if (!empty($specificRules)) : ?>
                <hr class="my-2">
                <div class="text-primary font-weight-bold mb-1">
                    <i class="fas fa-clipboard-check mr-1"></i> Aturan Khusus Menu Ini:
                </div>
                <ul class="pl-3 mb-0">
                    <?php foreach ($specificRules as $rule) : ?>
                        <li><?= $rule ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>
