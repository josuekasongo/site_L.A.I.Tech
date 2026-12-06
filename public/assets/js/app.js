/* ==========================================================================
   L.A.I. TECH - LOGIQUE INTERACTIVE DU SITE WEB
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {

    // ==========================================
    // 1. GESTION DE LA BARRE DE NAVIGATION (STICKY & RESPONSIVE)
    // ==========================================
    const header = document.getElementById('header');
    const menuBtn = document.querySelector('.mobile-nav-toggle');
    const primaryNav = document.getElementById('primary-navigation');
    const navLinks = document.querySelectorAll('#primary-navigation a');

    // Crée et injecte l'overlay dynamiquement
    const overlay = document.createElement('div');
    overlay.className = 'nav-overlay';
    document.body.appendChild(overlay);

    function openMenu() {
        primaryNav.classList.add('open');
        menuBtn.setAttribute('aria-expanded', 'true');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeMenu() {
        primaryNav.classList.remove('open');
        menuBtn.setAttribute('aria-expanded', 'false');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    // Sticky header au défilement
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });

    // Bouton burger
    if (menuBtn && primaryNav) {
        menuBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (primaryNav.classList.contains('open')) {
                closeMenu();
            } else {
                openMenu();
            }
        });
    }

    // Fermer via overlay (clic en dehors du menu)
    overlay.addEventListener('click', closeMenu);

    // Fermer via un lien de navigation
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            closeMenu();
        });
    });

    // Fermer avec la touche Echap
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeMenu();
    });


    // Highlight des liens de navigation lors du scroll
    const sections = document.querySelectorAll('section[id]');
    
    window.addEventListener('scroll', () => {
        let scrollY = window.pageYOffset;
        
        sections.forEach(current => {
            const sectionHeight = current.offsetHeight;
            const sectionTop = current.offsetTop - 100; // Ajustement pour le header sticky
            const sectionId = current.getAttribute('id');
            
            if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
                document.querySelector(`.nav-link[href*=${sectionId}]`)?.classList.add('active');
            } else {
                document.querySelector(`.nav-link[href*=${sectionId}]`)?.classList.remove('active');
            }
        });
    });


    // ==========================================
    // 2. GESTION DES FILTRES DE LA BOUTIQUE
    // ==========================================
    const filterButtons = document.querySelectorAll('.filter-btn');
    const productCards = document.querySelectorAll('.product-card');

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            // Retirer la classe active de tous les boutons
            filterButtons.forEach(button => button.classList.remove('active'));
            // Ajouter la classe active sur le bouton cliqué
            btn.classList.add('active');

            const filterValue = btn.getAttribute('data-filter');

            productCards.forEach(card => {
                const productCategory = card.getAttribute('data-category');

                if (filterValue === 'all') {
                    card.style.display = 'flex';
                    // Animation d'apparition
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'scale(1)';
                    }, 50);
                } else if (productCategory === filterValue) {
                    card.style.display = 'flex';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'scale(1)';
                    }, 50);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.95)';
                    // Cacher après la transition d'opacité
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 200);
                }
            });
        });
    });


    // ==========================================
    // 3. FORMULAIRES DE CONTACT ET BOÎTE À IDÉES (AJAX BACKEND)
    // ==========================================
    function getCsrfToken() {
        const metaTag = document.querySelector('meta[name="csrf-token"]');
        if (metaTag) return metaTag.getAttribute('content');
        const inputTag = document.querySelector('input[name="_token"]');
        return inputTag ? inputTag.value : '';
    }

    const contactForm = document.getElementById('contactForm');
    const submitBtn = document.getElementById('submitBtn');
    const formFeedback = document.getElementById('formFeedback');

    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const originalBtnText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Envoi en cours...';

            formFeedback.className = 'form-feedback hidden';
            formFeedback.textContent = '';

            const payload = {
                name: document.getElementById('name').value.trim(),
                email: document.getElementById('email').value.trim(),
                subject: document.getElementById('subject').value,
                message: document.getElementById('message').value.trim(),
            };

            try {
                const response = await fetch('/contact/submit', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    formFeedback.textContent = data.message || `Merci ${payload.name}, votre message a bien été envoyé !`;
                    formFeedback.className = 'form-feedback success';
                    contactForm.reset();
                } else {
                    let errMsg = 'Une erreur est survenue lors de l\'envoi.';
                    if (data.errors) {
                        errMsg = Object.values(data.errors).flat().join(' ');
                    } else if (data.message) {
                        errMsg = data.message;
                    }
                    formFeedback.textContent = errMsg;
                    formFeedback.className = 'form-feedback error';
                }
            } catch (err) {
                console.error('Erreur:', err);
                formFeedback.textContent = 'Impossible de contacter le serveur. Veuillez réessayer.';
                formFeedback.className = 'form-feedback error';
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = originalBtnText;

                setTimeout(() => {
                    formFeedback.className = 'form-feedback hidden';
                }, 10000);
            }
        });
    }

    // Formulaire Boîte à Idées & Co-Innovation
    const ideaForm = document.getElementById('ideaForm');
    const submitIdeaBtn = document.getElementById('submitIdeaBtn');
    const ideaFeedback = document.getElementById('ideaFeedback');

    if (ideaForm) {
        ideaForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const originalBtnText = submitIdeaBtn.textContent;
            submitIdeaBtn.disabled = true;
            submitIdeaBtn.textContent = 'Soumission en cours...';

            ideaFeedback.className = 'form-feedback hidden';
            ideaFeedback.textContent = '';

            const payload = {
                name: document.getElementById('idea-name').value.trim(),
                email: document.getElementById('idea-email').value.trim(),
                sector: document.getElementById('idea-sector').value,
                description: document.getElementById('idea-description').value.trim(),
            };

            try {
                const response = await fetch('/idea/submit', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    ideaFeedback.textContent = data.message || `Merci ${payload.name} ! Votre idée/problème a bien été enregistré.`;
                    ideaFeedback.className = 'form-feedback success';
                    ideaForm.reset();
                } else {
                    let errMsg = 'Une erreur est survenue lors de la soumission.';
                    if (data.errors) {
                        errMsg = Object.values(data.errors).flat().join(' ');
                    } else if (data.message) {
                        errMsg = data.message;
                    }
                    ideaFeedback.textContent = errMsg;
                    ideaFeedback.className = 'form-feedback error';
                }
            } catch (err) {
                console.error('Erreur:', err);
                ideaFeedback.textContent = 'Impossible de contacter le serveur. Veuillez réessayer.';
                ideaFeedback.className = 'form-feedback error';
            } finally {
                submitIdeaBtn.disabled = false;
                submitIdeaBtn.textContent = originalBtnText;

                setTimeout(() => {
                    ideaFeedback.className = 'form-feedback hidden';
                }, 10000);
            }
        });
    }

    // ==========================================
    // 4. ANIMATION DOUCE DES COMPOSANTS (SUR DES SCROLLS)
    // ==========================================
    // Détection d'intersection pour faire apparaître les cartes avec un effet fade-in
    const observerOptions = {
        root: null,
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const scrollObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                // Optionnel : arrêter d'observer une fois visible
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observer les cartes d'expertises et les cartes à propos
    const animElements = document.querySelectorAll('.expertise-card, .identity-card, .vision-card, .mission-card, .pdg-card, .product-card');
    
    // Configurer le style initial pour ces éléments via JS (si JS est désactivé, les éléments restent visibles)
    animElements.forEach((el, index) => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
        
        // Ajouter un délai progressif pour les grilles
        if (el.classList.contains('expertise-card') || el.classList.contains('product-card')) {
            const delay = (index % 3) * 0.15;
            el.style.transitionDelay = `${delay}s`;
        }

        // Ajouter une classe personnalisée pour animer avec l'observateur
        scrollObserver.observe(el);
    });

    // Définir la classe visible dans une feuille de style dynamique ou l'injecter directement
    const style = document.createElement('style');
    style.innerHTML = `
        .expertise-card.visible, 
        .identity-card.visible, 
        .vision-card.visible, 
        .mission-card.visible, 
        .pdg-card.visible, 
        .product-card.visible {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }
    `;
    document.head.appendChild(style);
});

/* ==========================================================================
   HERO BACKGROUND SLIDESHOW
   ========================================================================== */
let currentSlide = 0;
const SLIDE_INTERVAL = 5000; // 5 secondes

function goToSlide(index) {
    const slides = document.querySelectorAll('.hero-slide');
    const dots   = document.querySelectorAll('.slide-dot');
    if (!slides.length) return;

    slides[currentSlide].classList.remove('active');
    dots[currentSlide] && dots[currentSlide].classList.remove('active');

    currentSlide = (index + slides.length) % slides.length;

    slides[currentSlide].classList.add('active');
    dots[currentSlide] && dots[currentSlide].classList.add('active');
}

function nextSlide() {
    goToSlide(currentSlide + 1);
}

// Auto-advance
if (document.querySelector('.hero-slide')) {
    setInterval(nextSlide, SLIDE_INTERVAL);
}

/* ==========================================================================
   TYPEWRITER EFFECT (HERO)
   ========================================================================== */
document.addEventListener('DOMContentLoaded', () => {
    const typeWriterSpeed = 35; // millisecondes par caractère
    
    // Fonction utilitaire pour taper du texte
    async function typeText(element, text) {
        element.innerHTML = '';
        element.appendChild(document.createTextNode(''));
        
        // Ajout du curseur
        const cursor = document.createElement('span');
        cursor.className = 'tw-cursor';
        element.parentNode.insertBefore(cursor, element.nextSibling);
        
        for (let i = 0; i < text.length; i++) {
            element.textContent += text.charAt(i);
            await new Promise(r => setTimeout(r, typeWriterSpeed));
        }
        
        // Retirer le curseur après avoir fini si désiré, ou le garder.
        cursor.remove();
    }

    async function runTypewriter() {
        const titleEl = document.querySelector('.hero-title');
        const subtitleEl = document.querySelector('.hero-subtitle');
        const descEl = document.querySelector('.hero-description');

        if (!titleEl) return; // pas sur la page d'accueil

        // Pour le titre, il a deux parties (avec un <br> au milieu)
        const titlePart1 = titleEl.querySelector('.tw-part-1');
        const titlePart2 = titleEl.querySelector('.tw-part-2');
        const t1Text = titleEl.getAttribute('data-text-1');
        const t2Text = titleEl.getAttribute('data-text-2');

        const subText = subtitleEl.getAttribute('data-text');
        const descText = descEl.getAttribute('data-text');

        // On crée un curseur principal qu'on va déplacer
        const cursor = document.createElement('span');
        cursor.className = 'tw-cursor';

        // 1. Taper le titre (partie 1)
        titlePart1.parentNode.insertBefore(cursor, titlePart1.nextSibling);
        for(let i=0; i<t1Text.length; i++) {
            titlePart1.textContent += t1Text.charAt(i);
            await new Promise(r => setTimeout(r, typeWriterSpeed));
        }

        // 2. Déplacer curseur et taper titre (partie 2)
        titlePart2.parentNode.insertBefore(cursor, titlePart2.nextSibling);
        for(let i=0; i<t2Text.length; i++) {
            titlePart2.textContent += t2Text.charAt(i);
            await new Promise(r => setTimeout(r, typeWriterSpeed));
        }
        
        await new Promise(r => setTimeout(r, 400)); // petite pause

        // 3. Sous-titre
        subtitleEl.parentNode.insertBefore(cursor, subtitleEl.nextSibling);
        for(let i=0; i<subText.length; i++) {
            subtitleEl.textContent += subText.charAt(i);
            await new Promise(r => setTimeout(r, typeWriterSpeed));
        }
        
        await new Promise(r => setTimeout(r, 400)); // petite pause

        // 4. Description
        descEl.parentNode.insertBefore(cursor, descEl.nextSibling);
        for(let i=0; i<descText.length; i++) {
            descEl.textContent += descText.charAt(i);
            await new Promise(r => setTimeout(r, 15)); // un peu plus vite pour la description
        }
        
        // Le curseur reste à la fin
    }

    // Lancer après un petit délai
    setTimeout(runTypewriter, 500);
});

/* ==========================================================================
   MODAL DES SERVICES (LOGIQUE)
   ========================================================================== */
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('serviceModal');
    if (!modal) return;

    const closeModalBtn = document.getElementById('closeServiceModal');
    const modalImage   = document.getElementById('modalImage');
    const modalTitle   = document.getElementById('modalTitle');
    const modalDesc    = document.getElementById('modalDesc');
    const modalList    = document.getElementById('modalList');
    const modalEmoji   = document.getElementById('modalEmoji');
    const modalMissions = document.getElementById('modalMissions');

    const expertiseCards = document.querySelectorAll('.expertise-card');

    function openModal(card) {
        const imgEl   = card.querySelector('.expertise-card-image');
        const emojiEl = card.querySelector('.mini-icon');

        const img   = imgEl ? imgEl.src : '';
        const emoji = emojiEl ? emojiEl.textContent.trim() : '??';
        const title = card.querySelector('h3').textContent.trim();
        const desc  = card.querySelector('.expertise-desc').textContent.trim();
        const listItems = card.querySelectorAll('.expertise-list li');

        // Injecter le contenu
        modalImage.src = img;
        modalImage.alt = title;
        if (modalEmoji) modalEmoji.textContent = emoji;
        modalTitle.textContent = title;
        modalDesc.textContent  = desc;

        modalList.innerHTML = '';
        listItems.forEach(item => {
            const li = document.createElement('li');
            li.textContent = item.textContent.trim();
            modalList.appendChild(li);
        });

        // Gestion des missions
        const missionsData = card.querySelector('.expertise-missions');
        if (modalMissions) {
            if (missionsData) {
                modalMissions.innerHTML = missionsData.innerHTML;
                modalMissions.style.display = 'block';
            } else {
                modalMissions.innerHTML = '';
                modalMissions.style.display = 'none';
            }
        }

        // Afficher
        modal.setAttribute('aria-hidden', 'false');
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    // Clic sur une carte
    expertiseCards.forEach(card => {
        card.style.cursor = 'pointer';
        card.addEventListener('click', () => openModal(card));
    });

    // Fermer via le bouton X
    closeModalBtn.addEventListener('click', closeModal);

    // Fermer en cliquant sur le fond
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });

    // Fermer avec Echap
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('show')) closeModal();
    });
});

