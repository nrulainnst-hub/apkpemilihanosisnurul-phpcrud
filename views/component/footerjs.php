
<?php
/*
 * FOOTER JAVASCRIPT E-VOTING OSIS NURUL
 * Penutupan body dan html tetap dilakukan oleh index.php.
 */
?>

<script src="assets/plugins/jquery/jquery.min.js"></script>
<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/plugins/adminlte/js/adminlte.min.js"></script>
<script src="assets/js/script.js"></script>

<style>
.sidebar-mobile-overlay{
    position:fixed;
    inset:0;
    z-index:1080;
    background:rgba(15,23,42,.55);
    opacity:0;
    visibility:hidden;
    pointer-events:none;
    transition:opacity .25s ease,visibility .25s ease;
}
body.sidebar-open .sidebar-mobile-overlay{
    opacity:1;
    visibility:visible;
    pointer-events:auto;
}
@media(max-width:767.98px){
    body.sidebar-open{overflow:hidden!important}
}
</style>

<script>
(function(){
    function siapkanNavbarHP(){
        const tombol = document.getElementById('navbarMenuToggle');
        const sidebar = document.getElementById('sidebarAdmin')
            || document.getElementById('sidebarPetugas');

        if(!tombol || !sidebar || tombol.dataset.menuHPReady === '1') return;
        tombol.dataset.menuHPReady = '1';

        let overlay = document.getElementById('sidebarMobileOverlay');

        if(!overlay){
            overlay = document.createElement('div');
            overlay.id = 'sidebarMobileOverlay';
            overlay.className = 'sidebar-mobile-overlay';
            overlay.setAttribute('aria-hidden','true');
            document.body.appendChild(overlay);
        }

        function tutupMenu(){
            document.body.classList.remove('sidebar-open');
            tombol.setAttribute('aria-expanded','false');
            tombol.setAttribute('aria-label','Buka menu navigasi');
        }

        function toggleMenu(e){
            if(e){
                e.preventDefault();
                e.stopPropagation();
            }

            if(window.innerWidth > 767.98) return;

            const terbuka = !document.body.classList.contains('sidebar-open');
            document.body.classList.toggle('sidebar-open', terbuka);
            tombol.setAttribute('aria-expanded', String(terbuka));
            tombol.setAttribute('aria-label', terbuka ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        }

        tombol.addEventListener('click', toggleMenu);
        overlay.addEventListener('click', tutupMenu);

        sidebar.querySelectorAll('a').forEach(function(link){
            link.addEventListener('click', tutupMenu);
        });

        document.addEventListener('keydown', function(e){
            if(e.key === 'Escape') tutupMenu();
        });

        window.addEventListener('resize', function(){
            if(window.innerWidth > 767.98) tutupMenu();
        });
    }

    if(document.readyState === 'loading'){
        document.addEventListener('DOMContentLoaded', siapkanNavbarHP);
    }else{
        siapkanNavbarHP();
    }
})();
</script>
