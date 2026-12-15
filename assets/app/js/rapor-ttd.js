(function (window) {
    'use strict';

    function escapeHtmlAttr(value) {
        return String(value || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function resolveMediaUrl(path) {
        if (!path || typeof path !== 'string') {
            return '';
        }
        var trimmed = path.trim();
        if (!trimmed || trimmed === 'null' || trimmed === 'undefined') {
            return '';
        }
        if (/^https?:\/\//i.test(trimmed)) {
            return trimmed;
        }
        var rootRaw = typeof base_url !== 'undefined' ? base_url : (window.base_url || '');
        var root = rootRaw ? String(rootRaw).replace(/\/+$/, '') + '/' : '';
        return root + trimmed.replace(/^\/+/, '');
    }

    function renderRaporTtd(path, imgStyle, fallbackHtml) {
        var url = resolveMediaUrl(path);
        if (!url) {
            return typeof fallbackHtml === 'string' ? fallbackHtml : '<br><br><br><br>';
        }
        var style = imgStyle || 'max-width: 150px; max-height: 75px; width: auto; height: auto; object-fit: contain;';
        return '<div class="image"><img src="' + escapeHtmlAttr(url) + '" style="' + escapeHtmlAttr(style) + '"></div>';
    }

    window.resolveMediaUrl = resolveMediaUrl;
    window.renderRaporTtd = renderRaporTtd;
})(window);
