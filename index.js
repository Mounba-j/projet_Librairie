
        // Gestion du thème
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = themeToggle.querySelector('i');
        
        // Vérifier le thème sauvegardé ou la préférence système
        const savedTheme = localStorage.getItem('theme');
        const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        
        if (savedTheme === 'dark' || (!savedTheme && systemPrefersDark)) {
            document.documentElement.setAttribute('data-theme', 'dark');
            themeIcon.className = 'fas fa-sun';
        } else {
            document.documentElement.setAttribute('data-theme', 'light');
            themeIcon.className = 'fas fa-moon';
        }
        
        themeToggle.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            if (currentTheme === 'light') {
                document.documentElement.setAttribute('data-theme', 'dark');
                themeIcon.className = 'fas fa-sun';
                localStorage.setItem('theme', 'dark');
            } else {
                document.documentElement.setAttribute('data-theme', 'light');
                themeIcon.className = 'fas fa-moon';
                localStorage.setItem('theme', 'light');
            }
        });

        // Fonctions pour la modal de détail
        function openModal(element) {
            const modal = document.getElementById('bookModal');
            const modalImage = document.getElementById('modalImage');
            const modalTitle = document.getElementById('modalTitle');
            const modalAuteur = document.getElementById('modalAuteur');
            const modalDescription = document.getElementById('modalDescription');
            const modalEdition = document.getElementById('modalEdition');
            const modalExemplaires = document.getElementById('modalExemplaires');

            modalImage.src = element.src;
            modalImage.alt = `Couverture du livre ${element.getAttribute('data-titre')}`;
            modalTitle.textContent = element.getAttribute('data-titre');
            modalAuteur.textContent = element.getAttribute('data-auteur');
            modalDescription.textContent = element.getAttribute('data-description') || 'Aucune description disponible';
            modalEdition.textContent = element.getAttribute('data-maison_edition');
            modalExemplaires.textContent = element.getAttribute('data-nombre_exemplaire');

            modal.setAttribute('aria-hidden', 'false');
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
            document.addEventListener('keydown', handleEscapeKey);
        }

        function closeModal() {
            const modal = document.getElementById('bookModal');
            modal.setAttribute('aria-hidden', 'true');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
            document.removeEventListener('keydown', handleEscapeKey);
        }

        function handleEscapeKey(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        }

        // Fermer la modal en cliquant à l'extérieur
        document.getElementById('bookModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeModal();
            }
        });

        // Amélioration de l'accessibilité du clavier
        document.addEventListener('keydown', function(event) {
            const modal = document.getElementById('bookModal');
            if (event.key === 'Tab' && modal.style.display === 'block') {
                const focusableElements = modal.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
                const firstElement = focusableElements[0];
                const lastElement = focusableElements[focusableElements.length - 1];

                if (event.shiftKey) {
                    if (document.activeElement === firstElement) {
                        lastElement.focus();
                        event.preventDefault();
                    }
                } else {
                    if (document.activeElement === lastElement) {
                        firstElement.focus();
                        event.preventDefault();
                    }
                }
            }
        });

        // Animation de chargement douce
        document.addEventListener('DOMContentLoaded', function() {
            document.body.classList.add('loading');
            setTimeout(() => {
                document.body.classList.remove('loading');
            }, 500);
        });

        // Amélioration de la recherche
        const searchForm = document.querySelector('.search-form');
        if (searchForm) {
            searchForm.addEventListener('submit', function(e) {
                const searchTerm = this.querySelector('input[type="search"]').value.trim();
                if (searchTerm.length < 2) {
                    e.preventDefault();
                    alert('Veuillez entrer au moins 2 caractères pour la recherche.');
                }
            });
        }
    