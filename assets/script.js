/* ============================================================
   CITY CARE CLINIC — script.js
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

  /* ── Sidebar toggle (mobile) ── */
  const sidebar  = document.getElementById('sidebar');
  const overlay  = document.getElementById('sidebarOverlay');
  const menuBtn  = document.getElementById('menuToggle');

  function openSidebar() {
    sidebar.classList.add('open');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  }
  function closeSidebar() {
    sidebar.classList.remove('open');
    overlay.classList.remove('active');
    document.body.style.overflow = '';
  }
  if (menuBtn)  menuBtn.addEventListener('click', openSidebar);
  if (overlay)  overlay.addEventListener('click', closeSidebar);

  /* ── Mark active nav item by URL ── */
  const currentPage = window.location.pathname.split('/').pop() || 'index.php';
  document.querySelectorAll('.nav-item[data-page]').forEach(function (el) {
    if (el.getAttribute('data-page') === currentPage) {
      el.classList.add('active');
    }
  });

  /* ── Auto-dismiss alerts after 6 s ── */
  document.querySelectorAll('.alert[data-auto-dismiss]').forEach(function (el) {
    setTimeout(function () {
      el.style.transition = 'opacity .5s, transform .5s';
      el.style.opacity    = '0';
      el.style.transform  = 'translateY(-8px)';
      setTimeout(function () { el.remove(); }, 500);
    }, 6000);
  });

  /* ── Character counter for textareas ── */
  document.querySelectorAll('textarea[data-maxlen]').forEach(function (ta) {
    var max     = parseInt(ta.getAttribute('data-maxlen'));
    var counter = document.getElementById(ta.id + '_count');
    if (!counter) return;
    ta.addEventListener('input', function () {
      var len = ta.value.length;
      counter.textContent = len + ' / ' + max;
      counter.style.color = len > max * .9 ? 'var(--error)' : 'var(--muted)';
    });
  });

  /* ── Form submit loading state ── */
  document.querySelectorAll('form').forEach(function (form) {
    form.addEventListener('submit', function () {
      var btn = form.querySelector('button[type="submit"]');
      if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="spin"><path d="M21 12a9 9 0 11-6.219-8.56"/></svg> Processing…';
      }
    });
  });

  /* ── Print page utility ── */
  window.printPage = function () { window.print(); };

});

/* Spinner CSS injected inline for submit button */
(function () {
  var s = document.createElement('style');
  s.textContent = '.spin{animation:spin .7s linear infinite}@keyframes spin{to{transform:rotate(360deg)}}';
  document.head.appendChild(s);
})();
