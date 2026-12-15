<?php
$ttdPath = $guru->tanda_tangan ?? '';
$ttdExists = !empty($ttdPath) && file_exists($ttdPath);
$ttdUrl = $ttdExists ? base_url($ttdPath) . '?t=' . @filemtime($ttdPath) : '';
?>
<div class="card my-shadow card-info card-outline">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-signature mr-1"></i> Tanda Tangan Wali Kelas / Guru</h3>
    </div>
    <div class="card-body">
        <?= form_open_multipart('', ['id' => 'set-ttd-guru']) ?>
        <div class="form-group mb-2">
            <small class="text-muted d-block mb-2">
                Unggah gambar tanda tangan (PNG transparan/JPG, maks. 2MB). Otomatis tersimpan dan tampil pada cetak Rapor.
            </small>
            <input type="file"
                   id="ttd-guru"
                   name="tanda_tangan"
                   class="dropify-ttd"
                   data-guru-id="<?= (int)($guru->id_guru ?? 0) ?>"
                   data-current-path="<?= html_escape($ttdExists ? $ttdPath : '') ?>"
                   data-max-file-size="2M"
                   data-allowed-file-extensions="jpg jpeg png gif"
                   <?= $ttdExists ? 'data-default-file="' . html_escape($ttdUrl) . '"' : '' ?> />
        </div>
        <?= form_close() ?>
        <div id="ttd-status-msg" class="alert py-2 px-3 mt-2 mb-2 d-none" role="alert" style="font-size: 0.85rem;"></div>
        <button type="button" id="btn-hapus-ttd" class="btn btn-outline-danger btn-sm btn-block <?= $ttdExists ? '' : 'd-none' ?>">
            <i class="fas fa-trash mr-1"></i> Hapus Tanda Tangan
        </button>
    </div>
</div>
<script src="<?= base_url() ?>assets/app/js/guru-profile.js"></script>
