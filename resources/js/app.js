import './bootstrap';
// Daily export modal controls
window.DailyExportModal = (function () {
    function open() {
        var el = document.getElementById('exportModal');
        if (el) el.classList.add('is-open');
    }
    function close() {
        var el = document.getElementById('exportModal');
        if (el) el.classList.remove('is-open');
    }
    function init() {
        var btn = document.getElementById('openExportModal');
        if (btn) btn.addEventListener('click', open);
        var backdrop = document.querySelector('#exportModal .modal__backdrop');
        if (backdrop) backdrop.addEventListener('click', close);
        var closeBtn = document.getElementById('closeExportModal');
        if (closeBtn) closeBtn.addEventListener('click', close);
    }
    return { open, close, init };
})();

document.addEventListener('DOMContentLoaded', function(){
    if (window.DailyExportModal) window.DailyExportModal.init();
});
