<?php
$logId = isset($log_id) && $log_id !== '' ? $log_id : 'import-log-panel';
$logTitle = isset($log_title) && $log_title !== '' ? $log_title : 'Log Proses Upload & Import';
?>
<div id="<?= html_escape($logId) ?>" class="card card-outline card-secondary my-shadow mt-3 d-none">
    <div class="card-header py-2 d-flex flex-wrap align-items-center justify-content-between">
        <div class="d-flex align-items-center flex-wrap">
            <h3 class="card-title mr-3 mb-1 mb-sm-0">
                <i class="fas fa-clipboard-list mr-1"></i> <?= html_escape($logTitle) ?>
            </h3>
            <div class="small">
                <span class="badge badge-secondary mr-1">Dibaca: <span data-stat="total">0</span></span>
                <span class="badge badge-success mr-1">Sukses/Valid: <span data-stat="ok">0</span></span>
                <span class="badge badge-warning mr-1">Peringatan: <span data-stat="warn">0</span></span>
                <span class="badge badge-danger">Error: <span data-stat="error">0</span></span>
            </div>
        </div>
        <div class="card-tools d-flex align-items-center flex-wrap mt-1 mt-sm-0">
            <div class="btn-group btn-group-xs mr-2" role="group" aria-label="Filter Log">
                <button type="button" class="btn btn-secondary btn-xs active" data-log-filter="all">Semua</button>
                <button type="button" class="btn btn-outline-secondary btn-xs" data-log-filter="error">Error</button>
                <button type="button" class="btn btn-outline-secondary btn-xs" data-log-filter="warning">Peringatan</button>
                <button type="button" class="btn btn-outline-secondary btn-xs" data-log-filter="success">Sukses</button>
            </div>
            <div class="btn-group btn-group-xs" role="group">
                <button type="button" class="btn btn-outline-primary btn-xs" data-log-action="copy" title="Salin log">
                    <i class="fas fa-copy mr-1"></i>Salin
                </button>
                <button type="button" class="btn btn-outline-info btn-xs" data-log-action="download" title="Unduh log (.txt)">
                    <i class="fas fa-download mr-1"></i>.txt
                </button>
                <button type="button" class="btn btn-outline-secondary btn-xs" data-log-action="clear" title="Bersihkan log">
                    <i class="fas fa-eraser"></i>
                </button>
            </div>
        </div>
    </div>
    <div class="card-body p-2">
        <div data-log-banner class="alert py-2 px-3 mb-2 d-none" style="font-size: 0.875rem;"></div>
        <div class="table-responsive" style="max-height: 360px; overflow-y: auto;">
            <table class="table table-sm table-bordered table-hover mb-0" style="font-size: 0.85rem;">
                <thead class="thead-light" style="position: sticky; top: 0; z-index: 1;">
                    <tr>
                        <th style="width: 95px;">Status</th>
                        <th style="width: 145px;">Baris / Lokasi</th>
                        <th style="width: 210px;">Identitas / Data</th>
                        <th style="width: 155px;">Kolom</th>
                        <th>Keterangan Detail</th>
                    </tr>
                </thead>
                <tbody data-log-tbody>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">Belum ada catatan proses upload/import.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="<?= base_url() ?>assets/app/js/import-log.js"></script>
