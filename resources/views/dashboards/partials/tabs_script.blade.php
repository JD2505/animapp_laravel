<script>
    function activarTabDashboard(targetHash) {
        const enlaces = document.querySelectorAll('.sidebar-menu a');
        const secciones = document.querySelectorAll('.main-content .panel-section');

        if (!targetHash || !document.querySelector(targetHash)) {
            targetHash = '#resumen';
        }

        enlaces.forEach(a => {
            a.classList.toggle('active', a.getAttribute('href') === targetHash);
        });

        secciones.forEach(sec => {
            sec.style.display = ('#' + sec.id === targetHash) ? 'block' : 'none';
        });

        sessionStorage.setItem('animapp_tab_' + window.location.pathname, targetHash);
    }

    document.addEventListener('DOMContentLoaded', () => {
        const enlaces = document.querySelectorAll('.sidebar-menu a');

        enlaces.forEach(enlace => {
            enlace.addEventListener('click', (e) => {
                const href = enlace.getAttribute('href');
                if (href && href.startsWith('#')) {
                    e.preventDefault();
                    history.replaceState(null, '', href);
                    activarTabDashboard(href);
                }
            });
        });

        const guardada = window.location.hash || sessionStorage.getItem('animapp_tab_' + window.location.pathname) || '#resumen';
        activarTabDashboard(guardada);
    });
</script>