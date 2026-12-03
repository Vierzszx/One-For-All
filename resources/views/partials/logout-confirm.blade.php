<style>
    .logout-confirm{position:fixed;inset:0;z-index:1000;display:none;place-items:center;padding:20px}
    .logout-confirm.is-open{display:grid}
    .logout-confirm-backdrop{position:absolute;inset:0;background:rgba(15,17,36,.62);backdrop-filter:blur(4px)}
    .logout-confirm-dialog{position:relative;z-index:1;width:min(440px,100%);padding:32px;border:1px solid #e7e8ef;border-radius:24px;background:#fff;color:#1b1d38;box-shadow:0 24px 70px rgba(12,14,32,.28);text-align:center}
    .logout-confirm-icon{width:64px;height:64px;margin:0 auto 18px;display:grid;place-items:center;border-radius:20px;background:#ededf0;color:#1b1d38}
    .logout-confirm-icon svg{display:block;width:30px;height:30px}
    .logout-confirm-dialog h2{margin:0 0 8px;font-size:24px;line-height:1.25;font-weight:800;letter-spacing:-.5px}
    .logout-confirm-dialog p{margin:0;color:#666b80;font-size:15px;line-height:1.5}
    .logout-confirm-actions{display:flex;justify-content:center;gap:12px;margin-top:26px}
    .logout-confirm-actions button{min-height:44px;padding:0 20px;border:0;border-radius:11px;font-weight:700;cursor:pointer;transition:transform .15s ease,background .15s ease}
    .logout-confirm-actions button:active{transform:scale(.97)}
    .logout-confirm-cancel{background:#f0f1f5;color:#34364f}
    .logout-confirm-cancel:hover{background:#e5e6ec}.logout-confirm-cancel:active{background:#d9dae2}
    .logout-confirm-yes{background:#1b1d38;color:#fff}
    .logout-confirm-yes:hover{background:#292b4a}.logout-confirm-yes:active{background:#343652}
    .logout-confirm-actions button:focus-visible{outline:3px solid #8589dc;outline-offset:3px}
    body.logout-confirm-open{overflow:hidden}
    @media(max-width:500px){.logout-confirm-dialog{padding:28px 22px}.logout-confirm-dialog h2{font-size:21px}}
</style>
<div class="logout-confirm" id="logout-confirm" aria-hidden="true">
    <div class="logout-confirm-backdrop" data-dismiss-logout></div>
    <section class="logout-confirm-dialog" role="dialog" aria-modal="true" aria-labelledby="logout-confirm-title" aria-describedby="logout-confirm-description" tabindex="-1">
        <div class="logout-confirm-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M12 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"/></svg></div>
        <h2 id="logout-confirm-title">Yakin ingin keluar?</h2>
        <p id="logout-confirm-description">Kamu akan keluar dari akun SatuTitik.</p>
        <div class="logout-confirm-actions"><button class="logout-confirm-cancel" type="button" data-dismiss-logout>Batal</button><button class="logout-confirm-yes" id="confirm-logout" type="button">Ya, Keluar</button></div>
    </section>
</div>
<script>
(function () {
    var modal = document.getElementById('logout-confirm');
    if (!modal) return;
    var dialog = modal.querySelector('.logout-confirm-dialog');
    var confirmButton = document.getElementById('confirm-logout');
    var forms = document.querySelectorAll('.logout-form');
    var pendingForm = null;
    var opener = null;
    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('logout-confirm-open');
        pendingForm = null;
        if (opener) opener.focus();
    }
    forms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            pendingForm = form;
            opener = event.submitter || form.querySelector('button[type="submit"]');
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('logout-confirm-open');
            confirmButton.focus();
        });
    });
    modal.querySelectorAll('[data-dismiss-logout]').forEach(function (element) {
        element.addEventListener('click', closeModal);
    });
    confirmButton.addEventListener('click', function () {
        if (pendingForm) HTMLFormElement.prototype.submit.call(pendingForm);
    });
    document.addEventListener('keydown', function (event) {
        if (!modal.classList.contains('is-open')) return;
        if (event.key === 'Escape') { closeModal(); return; }
        if (event.key === 'Tab') {
            var focusable = dialog.querySelectorAll('button:not(:disabled)');
            var first = focusable[0];
            var last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
            else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
        }
    });
})();
</script>
