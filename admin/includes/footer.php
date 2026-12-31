<?php
/**
 * Lurnixe Health - Modernized Admin Footer (Phase 2)
 */
?>
        </main>
        <footer class="adm-footer">
            &copy; <?php echo date('Y'); ?> Lurnixe Health Administration Panel. All Rights Reserved.
        </footer>
    </div>
</div>

<!-- Global AJAX Loader Overlay -->
<div id="ajaxLoaderOverlay" style="display: none; position: fixed; inset: 0; background: rgba(5, 40, 52, 0.55); z-index: 99999; justify-content: center; align-items: center; flex-direction: column;">
    <div class="spinner-border text-light" role="status" style="width: 3rem; height: 3rem;">
        <span class="visually-hidden">Loading...</span>
    </div>
    <p class="text-white mt-3 fw-semibold small">Please wait...</p>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?php echo BASE_URL; ?>assets/js/admin.js?v=<?php echo filemtime(__DIR__ . '/../../assets/js/admin.js'); ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('sidebar-wrapper');
    const backdrop = document.getElementById('sidebarBackdrop');
    const toggle = document.getElementById('menu-toggle');
    const closeBtn = document.getElementById('sidebarCloseBtn');
    function openNav(show) {
        if (!sidebar) return;
        sidebar.classList.toggle('active', show);
        if (backdrop) backdrop.classList.toggle('show', show);
    }
    if (toggle) toggle.addEventListener('click', function () { openNav(!sidebar.classList.contains('active')); });
    if (closeBtn) closeBtn.addEventListener('click', function () { openNav(false); });
    if (backdrop) backdrop.addEventListener('click', function () { openNav(false); });
});
</script>
</body>
</html>
