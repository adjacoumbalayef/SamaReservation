</main>
<footer class="pied-page">
    <span>Sama Réservation © 2026</span>
    <span>Une plateforme, plusieurs services de transport.</span>
</footer>
</div>
</div>
<script>
const boutonMenu = document.getElementById('boutonMenu');
const liensNavigation = document.getElementById('liensNavigation');
if (boutonMenu && liensNavigation) {
    boutonMenu.addEventListener('click', function () {
        const menuOuvert = liensNavigation.classList.toggle('menu-ouvert');
        boutonMenu.setAttribute('aria-expanded', String(menuOuvert));
        boutonMenu.setAttribute(
            'aria-label',
            menuOuvert ? 'Fermer le menu' : 'Afficher le menu'
        );
        boutonMenu.textContent = menuOuvert ? '✕' : '☰';
    });
}
</script>
</body>
</html>