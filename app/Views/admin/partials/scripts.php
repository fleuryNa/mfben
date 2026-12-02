<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.0/browser/overlayscrollbars.browser.es6.min.js"
        crossorigin="anonymous"></script>
<script src="<?= esc(base_url('assets/admin/bootstrap.bundle.min.js'), 'attr') ?>"></script>
<script src="<?= esc(base_url('assets/dist/js/adminlte.js'), 'attr') ?>"></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const sidebarWrapper = document.querySelector('.sidebar-wrapper');
    const OverlayScrollbars = globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars;

    if (sidebarWrapper && OverlayScrollbars && window.innerWidth > 992) {
      OverlayScrollbars(sidebarWrapper, {
        scrollbars: {
          theme: 'os-theme-light',
          autoHide: 'leave',
          clickScroll: true
        }
      });
    }
  });
</script>
