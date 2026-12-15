(function (window, $) {
    'use strict';

    function generateClientId() {
        if (window.crypto && typeof window.crypto.randomUUID === 'function') {
            return window.crypto.randomUUID();
        }
        return 'id_' + Date.now() + '_' + Math.random().toString(36).slice(2, 10);
    }

    function collectErrorMessages(errors) {
        var list = [];
        if (!errors || typeof errors !== 'object') {
            return list;
        }
        Object.keys(errors).forEach(function (key) {
            var val = errors[key];
            if (!val) {
                return;
            }
            if (Array.isArray(val)) {
                val.forEach(function (item) {
                    if (item) list.push(String(item));
                });
            } else if (typeof val === 'string' && val.trim() !== '') {
                list.push(val.trim());
            }
        });
        return list;
    }

    function initGuruTtdCard() {
        var $input = $('#ttd-guru');
        if (!$input.length) {
            return;
        }

        var guruId = $input.data('guru-id');
        var currentPath = String($input.data('current-path') || '');
        var defaultUrl = String($input.data('default-file') || '');
        var suppressNextClear = false;

        var drTtd = $input.dropify({
            messages: {
                'default': 'Seret gambar TTD ke sini atau klik',
                'replace': 'Seret atau klik<br>untuk mengganti TTD',
                'remove': 'Hapus',
                'error': 'File TTD tidak valid.'
            },
            error: {
                'fileSize': 'Ukuran file terlalu besar (maksimal {{ value }}).',
                'imageFormat': 'Format gambar tidak didukung (hanya {{ value }}).'
            }
        });

        function updateDeleteButton() {
            if (currentPath) {
                $('#btn-hapus-ttd').removeClass('d-none');
            } else {
                $('#btn-hapus-ttd').addClass('d-none');
            }
        }

        function setTtdStatus(type, msg) {
            var $box = $('#ttd-status-msg');
            if (!$box.length) return;
            if (!msg) {
                $box.addClass('d-none').removeClass('alert-success alert-danger alert-warning').text('');
                return;
            }
            $box.removeClass('d-none alert-success alert-danger alert-warning')
                .addClass('alert-' + type)
                .text(msg);
        }

        function resetDropifyPreview(url) {
            var drInstance = drTtd.data('dropify');
            if (!drInstance) return;
            suppressNextClear = true;
            drInstance.resetPreview();
            drInstance.clearElement();
            drInstance.settings.defaultFile = url || '';
            drInstance.destroy();
            drInstance.init();
            setTimeout(function () {
                suppressNextClear = false;
            }, 50);
        }

        var rootBase = (typeof base_url !== 'undefined' ? base_url : (window.base_url || '')).replace(/\/+$/, '') + '/';

        function performDeleteTtd() {
            var formData = new FormData($('#set-ttd-guru')[0]);
            $.ajax({
                type: 'POST',
                url: rootBase + 'guru/delete_ttd/' + guruId,
                data: formData,
                dataType: 'JSON',
                processData: false,
                contentType: false,
                cache: false,
                success: function (res) {
                    if (res && res.status) {
                        currentPath = '';
                        defaultUrl = '';
                        updateDeleteButton();
                        setTtdStatus('success', res.message || 'Tanda tangan berhasil dihapus.');
                        if ($.toast) {
                            $.toast({
                                heading: 'Sukses',
                                text: res.message || 'Tanda tangan berhasil dihapus',
                                icon: 'success',
                                position: 'top-right'
                            });
                        }
                    } else {
                        setTtdStatus('danger', (res && res.message) || 'Gagal menghapus tanda tangan.');
                        resetDropifyPreview(defaultUrl);
                    }
                },
                error: function (xhr, status, err) {
                    var msg = (xhr.status === 403)
                        ? 'Sesi/token keamanan kedaluwarsa (HTTP 403). Muat ulang halaman lalu coba hapus TTD lagi.'
                        : 'Gagal menghapus TTD (HTTP ' + xhr.status + '). Periksa koneksi server/database dan coba ulang.';
                    setTtdStatus('danger', msg);
                    resetDropifyPreview(defaultUrl);
                }
            });
        }

        $input.on('change', function () {
            var el = this;
            if (!el.files || !el.files[0]) {
                return;
            }
            var formData = new FormData($('#set-ttd-guru')[0]);
            setTtdStatus('warning', 'Mengunggah tanda tangan...');
            $.ajax({
                type: 'POST',
                enctype: 'multipart/form-data',
                url: rootBase + 'guru/upload_ttd/' + guruId,
                data: formData,
                dataType: 'JSON',
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                success: function (res) {
                    if (res && res.status) {
                        currentPath = res.path || '';
                        defaultUrl = res.src || '';
                        updateDeleteButton();
                        setTtdStatus('success', res.message || 'Tanda tangan berhasil disimpan.');
                        swal.fire({
                            title: 'Sukses',
                            text: res.message || 'Tanda tangan berhasil diunggah',
                            icon: 'success',
                            timer: 1800,
                            showConfirmButton: false
                        });
                    } else {
                        var errMsg = (res && res.message) ? res.message : 'Gagal mengunggah tanda tangan';
                        setTtdStatus('danger', errMsg);
                        swal.fire({
                            title: 'Upload TTD Gagal',
                            text: errMsg,
                            icon: 'error'
                        });
                        resetDropifyPreview(defaultUrl);
                    }
                },
                error: function (xhr, status, err) {
                    var msg = 'Gagal mengunggah TTD (HTTP ' + xhr.status + ').';
                    var sol = 'Pastikan gambar berformat JPG/PNG/GIF maksimal 2MB dan koneksi ke server normal.';
                    if (xhr.status === 403) {
                        msg = 'Token keamanan halaman sudah kedaluwarsa (HTTP 403).';
                        sol = 'Refresh halaman (F5) lalu unggah ulang gambar tanda tangan.';
                    } else if (xhr.status === 500) {
                        msg = 'Server mengalami kendala saat menyimpan tanda tangan (HTTP 500).';
                        sol = 'Periksa folder uploads/profiles/ dapat ditulisi atau cek apakah kolom tanda_tangan di database sudah aktif.';
                    }
                    setTtdStatus('danger', msg + ' ' + sol);
                    swal.fire({
                        title: 'Upload TTD Gagal',
                        html: '<div class="text-left"><b>Kendala:</b> ' + msg + '<br><br><b>Cara penyelesaian:</b> ' + sol + '</div>',
                        icon: 'error'
                    });
                    resetDropifyPreview(defaultUrl);
                }
            });
        });

        drTtd.on('dropify.afterClear', function () {
            if (suppressNextClear || !currentPath) {
                return;
            }
            performDeleteTtd();
        });

        drTtd.on('dropify.errors', function () {
            var msg = 'Format file harus JPG/JPEG/PNG/GIF dan ukuran maksimal 2MB.';
            setTtdStatus('danger', msg);
            swal.fire({
                title: 'File Tidak Valid',
                text: msg,
                icon: 'warning'
            });
        });

        $('#btn-hapus-ttd').on('click', function () {
            if (!currentPath) return;
            swal.fire({
                title: 'Hapus Tanda Tangan?',
                text: 'Tanda tangan Wali Kelas pada rapor tidak akan ditampilkan jika dihapus.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then(function (result) {
                if (result.value) {
                    resetDropifyPreview('');
                    performDeleteTtd();
                }
            });
        });
    }

    $(function () {
        initGuruTtdCard();
    });

    window.generateClientId = generateClientId;
    window.collectGuruErrorMessages = collectErrorMessages;
})(window, jQuery);
