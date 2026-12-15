(function (window, $) {
    'use strict';

    if (window.ImportLogger) {
        return;
    }

    function escapeHtml(value) {
        return String(value === null || value === undefined ? '' : value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatExcelCell(val) {
        if (val === null || val === undefined) {
            return '';
        }
        if (Object.prototype.toString.call(val) === '[object Date]') {
            if (isNaN(val.getTime())) return '';
            var y = val.getUTCFullYear();
            var m = String(val.getUTCMonth() + 1).padStart(2, '0');
            var d = String(val.getUTCDate()).padStart(2, '0');
            return y + '-' + m + '-' + d;
        }
        if (typeof val === 'object') {
            if (Array.isArray(val.richText)) {
                return val.richText.map(function (item) {
                    return item && item.text ? String(item.text) : '';
                }).join('');
            }
            if (val.result !== undefined && val.result !== null) {
                return formatExcelCell(val.result);
            }
            if (val.text !== undefined && val.text !== null) {
                return String(val.text);
            }
            return '';
        }
        return String(val);
    }

    function stripHtml(text) {
        return String(text || '').replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim();
    }

    function levelMeta(level) {
        switch (level) {
            case 'error':
                return { badge: 'badge-danger', label: 'ERROR', rowClass: 'table-danger' };
            case 'warning':
            case 'warn':
                return { badge: 'badge-warning', label: 'PERINGATAN', rowClass: 'table-warning' };
            case 'success':
                return { badge: 'badge-success', label: 'SUKSES', rowClass: '' };
            default:
                return { badge: 'badge-info', label: 'INFO', rowClass: '' };
        }
    }

    function normalizeLevel(level) {
        if (level === 'warn') return 'warning';
        if (level === 'error' || level === 'warning' || level === 'success') return level;
        return 'info';
    }

    function formatRowLabel(row) {
        if (row === null || row === undefined || row === '') {
            return '-';
        }
        if (typeof row === 'number' || /^\d+$/.test(String(row).trim())) {
            return 'Baris ' + String(row).trim();
        }
        return String(row);
    }

    function ImportLogInstance(containerSelector) {
        this.$root = $(containerSelector || '#import-log-panel');
        this.entries = [];
        this.filter = 'all';
        this.summary = { total: 0, ok: 0, warn: 0, error: 0 };
        this.bannerText = '';
        this.bannerType = 'info';
        this._bindEvents();
    }

    ImportLogInstance.prototype._bindEvents = function () {
        var self = this;
        if (!self.$root.length || self.$root.data('loggerBound')) {
            return;
        }
        self.$root.data('loggerBound', true);

        self.$root.on('click', '[data-log-filter]', function () {
            self.filter = $(this).data('log-filter') || 'all';
            self.$root.find('[data-log-filter]').removeClass('active btn-secondary').addClass('btn-outline-secondary');
            $(this).removeClass('btn-outline-secondary').addClass('active btn-secondary');
            self._renderRows();
        });

        self.$root.on('click', '[data-log-action="clear"]', function () {
            self.reset();
        });

        self.$root.on('click', '[data-log-action="copy"]', function () {
            var text = self.toPlainText();
            if (!text) return;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(function () {
                    if ($.toast) {
                        $.toast({ heading: 'Tersalin', text: 'Log import disalin ke clipboard.', icon: 'success', position: 'top-right' });
                    }
                });
            } else {
                var $ta = $('<textarea>').val(text).css({ position: 'fixed', left: '-9999px' }).appendTo('body');
                $ta[0].select();
                try { document.execCommand('copy'); } catch (e) {}
                $ta.remove();
            }
        });

        self.$root.on('click', '[data-log-action="download"]', function () {
            var text = self.toPlainText();
            if (!text) return;
            var blob = new Blob([text], { type: 'text/plain;charset=utf-8' });
            var url = URL.createObjectURL(blob);
            var a = document.createElement('a');
            var stamp = new Date().toISOString().slice(0, 19).replace(/[:T]/g, '-');
            a.href = url;
            a.download = 'log-import-' + stamp + '.txt';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
        });
    };

    ImportLogInstance.prototype.show = function () {
        this.$root.removeClass('d-none');
    };

    ImportLogInstance.prototype.reset = function (bannerText, bannerType) {
        this.entries = [];
        this.filter = 'all';
        this.summary = { total: 0, ok: 0, warn: 0, error: 0 };
        this.$root.find('[data-log-filter]').removeClass('active btn-secondary').addClass('btn-outline-secondary');
        this.$root.find('[data-log-filter="all"]').removeClass('btn-outline-secondary').addClass('active btn-secondary');
        this.setBanner(bannerText || '', bannerType || 'info');
        this._renderStats();
        this._renderRows();
        if (bannerText) {
            this.show();
        }
    };

    ImportLogInstance.prototype.setBanner = function (text, type) {
        this.bannerText = text || '';
        this.bannerType = type || 'info';
        var $banner = this.$root.find('[data-log-banner]');
        if (!$banner.length) return;
        if (!this.bannerText) {
            $banner.addClass('d-none').text('');
            return;
        }
        $banner
            .removeClass('d-none alert-info alert-success alert-warning alert-danger')
            .addClass('alert-' + (this.bannerType === 'error' ? 'danger' : this.bannerType))
            .text(this.bannerText);
    };

    ImportLogInstance.prototype.setSummary = function (partial) {
        if (!partial) return;
        if (partial.total !== undefined) this.summary.total = Number(partial.total) || 0;
        if (partial.ok !== undefined) this.summary.ok = Number(partial.ok) || 0;
        if (partial.warn !== undefined) this.summary.warn = Number(partial.warn) || 0;
        if (partial.error !== undefined) this.summary.error = Number(partial.error) || 0;
        this.show();
        this._renderStats();
    };

    ImportLogInstance.prototype.addEntry = function (entry) {
        if (!entry) return;
        var level = normalizeLevel(entry.level);
        this.entries.push({
            level: level,
            row: formatRowLabel(entry.row),
            source: entry.source ? String(entry.source) : '',
            identity: entry.identity ? String(entry.identity) : '-',
            column: entry.column ? String(entry.column) : '-',
            message: stripHtml(entry.message || ''),
            solution: entry.solution ? stripHtml(entry.solution) : ''
        });
        if (level === 'error') {
            this.summary.error += 1;
        } else if (level === 'warning') {
            this.summary.warn += 1;
        } else if (level === 'success' && entry.countOk) {
            this.summary.ok += 1;
        }
        this.show();
        this._renderStats();
        this._renderRows();
    };

    ImportLogInstance.prototype.addEntries = function (list) {
        var self = this;
        if (!Array.isArray(list) || !list.length) return;
        list.forEach(function (item) {
            if (!item) return;
            var level = normalizeLevel(item.level);
            self.entries.push({
                level: level,
                row: formatRowLabel(item.row),
                source: item.source ? String(item.source) : '',
                identity: item.identity ? String(item.identity) : '-',
                column: item.column ? String(item.column) : '-',
                message: stripHtml(item.message || ''),
                solution: item.solution ? stripHtml(item.solution) : ''
            });
            if (level === 'error') self.summary.error += 1;
            else if (level === 'warning') self.summary.warn += 1;
        });
        this.show();
        this._renderStats();
        this._renderRows();
    };

    ImportLogInstance.prototype.hasErrors = function () {
        return this.summary.error > 0;
    };

    ImportLogInstance.prototype.hasWarnings = function () {
        return this.summary.warn > 0;
    };

    ImportLogInstance.prototype._renderStats = function () {
        this.$root.find('[data-stat="total"]').text(this.summary.total);
        this.$root.find('[data-stat="ok"]').text(this.summary.ok);
        this.$root.find('[data-stat="warn"]').text(this.summary.warn);
        this.$root.find('[data-stat="error"]').text(this.summary.error);
    };

    ImportLogInstance.prototype._renderRows = function () {
        var $tbody = this.$root.find('[data-log-tbody]');
        if (!$tbody.length) return;
        var filter = this.filter;
        var filtered = this.entries.filter(function (e) {
            return filter === 'all' || e.level === filter;
        });

        if (!filtered.length) {
            $tbody.html(
                '<tr><td colspan="5" class="text-center text-muted py-3">' +
                (this.entries.length ? 'Tidak ada catatan pada filter ini.' : 'Belum ada catatan proses upload/import.') +
                '</td></tr>'
            );
            return;
        }

        var html = filtered.map(function (item) {
            var meta = levelMeta(item.level);
            var rowCell = item.source ? (escapeHtml(item.source) + ' / ' + escapeHtml(item.row)) : escapeHtml(item.row);
            var solHtml = item.solution
                ? '<div class="text-primary small mt-1"><i class="fas fa-lightbulb mr-1"></i><b>Cara penyelesaian:</b> ' + escapeHtml(item.solution) + '</div>'
                : '';
            return '<tr class="' + meta.rowClass + '">' +
                '<td class="text-nowrap align-middle"><span class="badge ' + meta.badge + '">' + meta.label + '</span></td>' +
                '<td class="text-nowrap font-weight-bold align-middle">' + rowCell + '</td>' +
                '<td class="align-middle">' + escapeHtml(item.identity) + '</td>' +
                '<td class="text-nowrap align-middle"><code>' + escapeHtml(item.column) + '</code></td>' +
                '<td class="align-middle"><div>' + escapeHtml(item.message) + '</div>' + solHtml + '</td>' +
                '</tr>';
        }).join('');
        $tbody.html(html);
    };

    ImportLogInstance.prototype.toPlainText = function () {
        var lines = [];
        lines.push('=== LOG IMPORT (' + new Date().toLocaleString('id-ID') + ') ===');
        lines.push('Ringkasan: Total=' + this.summary.total + ', Valid/Sukses=' + this.summary.ok + ', Peringatan=' + this.summary.warn + ', Error=' + this.summary.error);
        if (this.bannerText) {
            lines.push('Status: ' + this.bannerText);
        }
        lines.push('');
        this.entries.forEach(function (item) {
            var meta = levelMeta(item.level);
            var loc = item.source ? (item.source + ' / ' + item.row) : item.row;
            var line = '[' + meta.label + '] ' + loc + ' | Data: ' + item.identity + ' | Kolom: ' + item.column + ' | Kendala: ' + item.message;
            if (item.solution) {
                line += ' | Cara penyelesaian: ' + item.solution;
            }
            lines.push(line);
        });
        return lines.join('\n');
    };

    function parseAjaxError(xhr, status, error) {
        var httpCode = xhr && xhr.status ? Number(xhr.status) : 0;
        var raw = xhr && xhr.responseText ? String(xhr.responseText) : '';
        var clean = stripHtml(raw);

        if (raw && raw.trim().charAt(0) === '{') {
            try {
                var parsed = JSON.parse(raw);
                if (parsed && typeof parsed === 'object') {
                    return {
                        httpCode: httpCode,
                        logs: Array.isArray(parsed.log) ? parsed.log : [],
                        message: parsed.message || 'Server mengembalikan kesalahan saat memproses data.',
                        solution: parsed.solution || 'Periksa detail pada tabel Log Upload di bawah lalu perbaiki data sebelum upload ulang.'
                    };
                }
            } catch (e) {}
        }

        if (httpCode === 403 || /disallowed|csrf/i.test(clean)) {
            return {
                httpCode: httpCode,
                logs: [],
                message: 'Akses ditolak / token keamanan (CSRF) sudah kedaluwarsa (HTTP 403).',
                solution: 'Muat ulang (Refresh / F5) halaman ini lalu pilih dan upload kembali file Anda.'
            };
        }

        if (httpCode === 413 || /post_max_size|content-length|exceeds/i.test(clean)) {
            return {
                httpCode: httpCode,
                logs: [],
                message: 'Ukuran file atau jumlah data melebihi batas upload server (HTTP ' + httpCode + ').',
                solution: 'Kurangi jumlah baris per file (misalnya pecah per 100 baris) atau kompres ukuran gambar/foto di dalam file sebelum diupload.'
            };
        }

        if (httpCode === 0 || status === 'timeout' || status === 'abort') {
            return {
                httpCode: httpCode,
                logs: [],
                message: 'Koneksi ke server terputus atau waktu pemrosesan habis (' + (status || 'network error') + ').',
                solution: 'Pastikan layanan Apache & MySQL di XAMPP berjalan normal, lalu ulangi upload (pecah file jika datanya sangat besar).'
            };
        }

        var excerpt = clean.slice(0, 320) || String(error || 'Kesalahan server');
        var solution = 'Periksa format kolom, panjang teks, dan tipe data pada file Anda sesuai template resmi.';

        if (/Duplicate entry/i.test(clean)) {
            solution = 'Terdapat data duplikat (NIS/NISN/NIP/Username/Kode) yang sudah ada di database. Ubah data yang sama atau gunakan menu Update.';
        } else if (/Unknown column|table .* doesn't exist/i.test(clean)) {
            solution = 'Struktur database belum lengkap atau tidak cocok dengan template. Jalankan Update/Migrasi database atau download template terbaru.';
        } else if (/Data too long|Incorrect integer|Incorrect date|cannot be null/i.test(clean)) {
            solution = 'Ada kolom yang nilainya terlalu panjang, kosong padahal wajib, atau format angka/tanggal tidak sesuai. Perbaiki kolom tersebut di Excel/Word.';
        }

        return {
            httpCode: httpCode,
            logs: [],
            message: 'Kendala server (HTTP ' + httpCode + '): ' + excerpt,
            solution: solution
        };
    }

    var instances = {};

    window.ImportLogger = {
        get: function (containerSelector) {
            var key = containerSelector || '#import-log-panel';
            if (!instances[key]) {
                instances[key] = new ImportLogInstance(key);
            } else {
                instances[key].$root = $(key);
                instances[key]._bindEvents();
            }
            return instances[key];
        },
        formatExcelCell: formatExcelCell,
        stripHtml: stripHtml,
        escapeHtml: escapeHtml,
        parseAjaxError: parseAjaxError
    };
})(window, jQuery);
