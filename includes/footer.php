    </div> <!-- Fermeture du container du header -->
    
    <!-- Scripts Bootstrap nécessaires pour les menus déroulants -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script personnalisé pour améliorer l'interactivité -->
    <script>
        // Initialisation des tooltips Bootstrap
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Amélioration de l'expérience utilisateur des dropdowns
        document.addEventListener('DOMContentLoaded', function() {
            // Fermer automatiquement les dropdowns lors du clic à l'extérieur
            document.addEventListener('click', function(event) {
                const dropdowns = document.querySelectorAll('.dropdown-menu.show');
                dropdowns.forEach(function(dropdown) {
                    if (!dropdown.contains(event.target) && !event.target.classList.contains('dropdown-toggle')) {
                        dropdown.classList.remove('show');
                    }
                });
            });
        });
    </script>
</body>
</html>
