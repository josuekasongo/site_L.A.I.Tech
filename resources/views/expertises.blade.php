<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expertises - L.A.I. TECH</title>
    <meta name="description" content="Découvrez les 10 domaines d'expertise de L.A.I. TECH : électricité, robotique, domotique, IA, énergies renouvelables et plus encore.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css?v=16">

    <!-- Anti Google Translate Banner -->
    <style>
        body { top: 0 !important; }
        .goog-te-banner-frame, .goog-te-banner-frame.skiptranslate, iframe.goog-te-banner-frame { display: none !important; }
        .goog-tooltip, .goog-tooltip:hover { display: none !important; }
        .goog-text-highlight { background-color: transparent !important; border: none !important; box-shadow: none !important; }
        #goog-gt-tt, .VIpgJd-ZVi9od-ORHb-OEVmcd, .VIpgJd-ZVi9od-aZ2wEe-wOHMyf, .VIpgJd-ZVi9od-aZ2wEe-wOHMyf-ti6hGc { display: none !important; }
    </style>

</head>
<body>

    <header class="main-header" id="header">
        <div class="header-container">
            <a href="/" class="logo-link">
                <img src="/assets/images/logo.png?v=6" alt="L.A.I. TECH Logo" class="logo-img">
                <span class="logo-text">L.A.I. <span class="accent-color">TECH</span></span>
            </a>

            <!-- Google Translate Hidden Element -->
            <div id="google_translate_element" style="position: absolute; opacity: 0; width: 0; height: 0; overflow: hidden; pointer-events: none;"></div>
            
                        <!-- Custom Language Toggle -->
            <div class="lang-selector">
                <button class="lang-toggle-btn" onclick="toggleLanguage()" id="langToggleBtn" title="Changer la langue / Change language">

                    <span id="langBtnText">EN</span>
                </button>
            </div>

            <nav id="primary-navigation" class="primary-navigation">
                <ul class="nav-list">
                    <li class="has-dropdown">
                        <a href="/" class="nav-link">Accueil</a>
                        <ul class="dropdown-menu">
                            <li><a href="/#hero">Héro</a></li>
                            <li><a href="/#services">Domaines d'Expertise</a></li>
                            <li><a href="/#valeurs">Nos Valeurs</a></li>
                            <li><a href="/#gammes">Gammes de Produits</a></li>
                            <li><a href="/#vision">Vision et Mission</a></li>
                        </ul>
                    </li>
                    <li class="has-dropdown">
                        <a href="/labo" class="nav-link">Le Labo</a>
                        <ul class="dropdown-menu">
                            <li><a href="/labo">Présentation</a></li>
                            <li><a href="/labo#recherche">Recherche et Développement</a></li>
                        </ul>
                    </li>
                    <li class="has-dropdown">
                        <a href="/atelier" class="nav-link">L'Atelier</a>
                        <ul class="dropdown-menu">
                            <li><a href="/atelier">Présentation</a></li>
                            <li><a href="/atelier#conception">Prototypage et Fabrication</a></li>
                        </ul>
                    </li>
                    <li class="has-dropdown">
                        <a href="/expertises" class="nav-link active">Expertises</a>
                        <ul class="dropdown-menu">
                            <li><a href="/expertises">Toutes nos Expertises</a></li>
                        </ul>
                    </li>
                    <li class="has-dropdown">
                        <a href="/boutique" class="nav-link">Boutique</a>
                        <ul class="dropdown-menu">
                            <li><a href="/boutique#shop">Équipements et Composants</a></li>
                        </ul>
                    </li>
                    <li class="has-dropdown">
                        <a href="/apropos" class="nav-link">À Propos</a>
                        <ul class="dropdown-menu">
                            <li><a href="/apropos#about">Qui sommes-nous ?</a></li>
                            <li><a href="/apropos#domaines">Domaines d'Activité</a></li>
                            <li><a href="/apropos#organisation">Organisation</a></li>
                            <li><a href="/apropos#produits">Gammes de Produits</a></li>
                            <li><a href="/apropos#objectifs">Objectifs</a></li>
                            <li><a href="/apropos#identite">Identité et Philosophie</a></li>
                        </ul>
                    </li>
                    <li class="has-dropdown">
                        <a href="/membres" class="nav-link">Membres</a>
                        <ul class="dropdown-menu">
                            <li><a href="/membres#fondateurs">Les Fondateurs</a></li>
                            <li><a href="/membres#equipe">L'Équipe L.A.I. TECH</a></li>
                        </ul>
                    </li>
                    <li class="has-dropdown">
                        <a href="/contact" class="nav-link btn-nav">Contact</a>
                        <ul class="dropdown-menu" style="left: auto; right: 0;">
                            <li><a href="/contact#contact">Formulaire de Contact</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>

            <button class="mobile-nav-toggle" aria-controls="primary-navigation" aria-expanded="false">
                <div class="hamburger">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </button>
        </div>
    </header>

    <main>
        <section class="page-hero" style="background-color: var(--bg-dark);">
            <div class="container">
                <span class="section-tag">Nos Compétences</span>
                <h1 class="section-title" style="font-size: 2.5rem; margin-top: 1rem;">Nos <span class="accent-color">Expertises</span></h1>
                <div class="title-underline"></div>
                <p class="section-subtitle" style="margin-top: 1.5rem; max-width: 700px;">
                    Découvrez l'ensemble de nos domaines d'expertise technologique : de l'électricité à l'intelligence artificielle, en passant par la robotique et les énergies renouvelables.
                </p>
            </div>
        </section>

        <section style="padding: 5rem 0; background-color: var(--bg-dark-secondary);">
            <div class="container">
                <div class="expertises-grid" style="text-align: left;">
                    @forelse($services ?? [] as $index => $service)
                        @php
                            $imgSrc = asset('assets/images/expertise_default.png');
                            if (!empty($service->image)) {
                                if (str_starts_with($service->image, 'http') || str_starts_with($service->image, '/')) {
                                    $imgSrc = $service->image;
                                } else {
                                    $imgSrc = asset('storage/' . $service->image);
                                }
                            }
                            $points = is_array($service->key_points) ? $service->key_points : (json_decode($service->key_points, true) ?: []);
                        @endphp
                        <div class="expertise-card" data-index="{{ $index + 1 }}">
                            <div class="expertise-image-container">
                                <img src="{{ $imgSrc }}" alt="{{ $service->title }}" class="expertise-card-image" loading="lazy" decoding="async" onerror="this.src='/assets/images/expertise_default.png'">
                            </div>
                            <div class="expertise-icon">
                                <div class="mini-icon">{{ $service->icon ?: '⚡' }}</div>
                            </div>
                            <h3>{{ $service->title }}</h3>
                            <p class="expertise-desc">{{ $service->description }}</p>
                            @if(!empty($points))
                                <ul class="expertise-list">
                                    @foreach($points as $point)
                                        <li>{{ $point }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @empty
                        <p style="color: var(--text-muted); text-align: center; grid-column: 1/-1;">Aucune expertise répertoriée pour le moment.</p>
                    @endforelse
                </div>
                <div style="text-align:center; margin-top:4rem;">
                    <a href="/boutique" class="btn btn-primary">Voir la Boutique</a>
                    <a href="/apropos" class="btn btn-secondary" style="margin-left:1rem;">En savoir plus sur L.A.I. TECH</a>
                </div>
                <!-- Philosophie inline -->
                <div style="margin-top: 5rem; background: linear-gradient(135deg, rgba(128,0,32,0.04) 0%, transparent 100%); border: 1px solid rgba(128,0,32,0.15); border-radius: 16px; padding: 3rem; text-align: center;">
                    <div style="font-size: 2rem; margin-bottom: 1rem;">💡</div>
                    <h3 style="font-size: 1.3rem; font-weight: 700; margin-bottom: 1.2rem;">Notre Philosophie</h3>
                    <p style="color: var(--text-muted); max-width: 700px; margin: 0 auto; line-height: 1.8; font-size: 1rem;">
                        Chez L.A.I. TECH, <strong>chaque problème est une opportunité d'innover</strong>. Identifier les besoins réels, imaginer des solutions adaptées, développer des prototypes, tester leur efficacité puis les transformer en produits fiables et accessibles.
                    </p>
                    <p style="margin-top: 1.5rem; font-style: italic; font-weight: 600; color: var(--primary-color); font-size: 1.1rem;">
                        « De l’idée à l’innovation, de l’innovation à la réalisation. »
                    </p>
                </div>
            </div>
        </section>
    </main>

    <footer class="main-footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <a href="/" class="logo-link">
                    <span class="logo-text">L.A.I. <span class="accent-color">TECH</span></span>
                </a>
                <p class="footer-desc">Laboratoire et Atelier des Innovations Technologiques. Recherche, Conception, Prototypage et Maintenance.</p>
            </div>
            <div class="footer-links">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="/">Accueil</a></li>
                    <li><a href="/labo">Le Labo</a></li>
                    <li><a href="/atelier">L'Atelier</a></li>
                    <li><a href="/expertises">Expertises</a></li>
                    <li><a href="/boutique">Boutique</a></li>
                    <li><a href="/apropos">À Propos</a></li>
                    <li><a href="/membres">Membres et Fondateurs</a></li>
                    <li><a href="/contact">Contact</a></li>
                                        </ul>
                        
                        <!-- Exemple de missions (sera lu par le JS) -->
                        <div class="expertise-missions" style="display: none;">
                            <h3 class="missions-section-title">Missions et Projets Récents</h3>
                            <div class="mission-item">
                                <h4 class="mission-title">Titre de votre mission ici</h4>
                                <p class="mission-desc">Description de la mission et des objectifs atteints.</p>
                                <div class="mission-gallery">
                                    <div class="mission-img-placeholder">
                                        <span>[Insérez votre image ici]</span>
                                        <small>Ex: Vue d'ensemble</small>
                                    </div>
                                    <div class="mission-img-placeholder">
                                        <span>[Insérez votre image ici]</span>
                                        <small>Ex: Détail</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            <div class="footer-contact">
                <h4>Contactez-nous</h4>
                <ul>
                    <li>
                        <span class="footer-contact-icon">📱</span>
                        <a href="{{ $siteSettings->whatsappUrl() }}" target="_blank" rel="noopener noreferrer">WhatsApp : {{ $siteSettings->phone }}</a>
                    </li>
                    <li>
                        <span class="footer-contact-icon">📞</span>
                        <a href="{{ $siteSettings->telHref() }}">Tél : {{ $siteSettings->phone }}</a>
                    </li>
                    <li>
                        <span class="footer-contact-icon">✉️</span>
                        <a href="mailto:{{ $siteSettings->email }}">{{ $siteSettings->email }}</a>
                    </li>
                    <li>
                        <span class="footer-contact-icon">📍</span>
                        <span>{{ $siteSettings->address }}</span>
                    </li>
                                        </ul>
                        
                        <!-- Exemple de missions (sera lu par le JS) -->
                        <div class="expertise-missions" style="display: none;">
                            <h3 class="missions-section-title">Missions et Projets Récents</h3>
                            <div class="mission-item">
                                <h4 class="mission-title">Titre de votre mission ici</h4>
                                <p class="mission-desc">Description de la mission et des objectifs atteints.</p>
                                <div class="mission-gallery">
                                    <div class="mission-img-placeholder">
                                        <span>[Insérez votre image ici]</span>
                                        <small>Ex: Vue d'ensemble</small>
                                    </div>
                                    <div class="mission-img-placeholder">
                                        <span>[Insérez votre image ici]</span>
                                        <small>Ex: Détail</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            <div class="footer-hours">
                <h4>Heures d'ouverture</h4>
                <p>{{ $siteSettings->opening_hours_weekdays }}</p>
                <p>{{ $siteSettings->opening_hours_saturday }}</p>
                <p class="status-open">{{ $siteSettings->opening_status }}</p>
            </div>
        </div>
        <div style="text-align: center; padding-top: 2rem; border-top: 1px solid var(--border-color); margin-top: 2rem;">
            <p class="copyright" style="margin: 0;">&copy; 2026 L.A.I. TECH. Tous droits réservés.</p>
        </div>
    </footer>

    <!-- Modal Expertise / Service -->
    <div class="service-modal-overlay" id="serviceModal" aria-hidden="true" role="dialog" aria-modal="true">
        <div class="service-modal-content">
            <button class="service-modal-close" id="closeServiceModal" aria-label="Fermer">&times;</button>
            <div class="service-modal-image-header">
                <img id="modalImage" src="" alt="" loading="lazy" decoding="async">
                <div class="service-modal-emoji-badge" id="modalEmoji"></div>
            </div>
            <div class="service-modal-body">
                <h2 class="service-modal-title" id="modalTitle"></h2>
                <p class="service-modal-desc" id="modalDesc"></p>
                <div class="service-modal-divider"></div>
                <div class="service-modal-list-title">Compétences clés</div>
                <ul class="service-modal-list" id="modalList"></ul>
                
                <!-- Zone où les missions seront injectées -->
                <div id="modalMissions"></div>
                
                <a href="/contact" class="service-modal-cta">Nous contacter →</a>
            </div>
        </div>
    </div>

    <script src="/assets/js/app.js?v=17"></script>

    <!-- Scripts Google Translate (Custom UI) -->
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'fr', 
                includedLanguages: 'en,fr', 
                autoDisplay: false
            }, 'google_translate_element');
        }

        let changeLangRetries = 0;
        function toggleLanguage() {
            var currentLang = localStorage.getItem('lai_tech_lang') || 'fr';
            var targetLang = currentLang === 'fr' ? 'en' : 'fr';
            changeLanguage(targetLang);
        }

        function changeLanguage(langCode) {
            var selectField = document.querySelector("#google_translate_element select");
            if (!selectField) {
                if (changeLangRetries < 6) {
                    changeLangRetries++;
                    setTimeout(() => changeLanguage(langCode), 500);
                } else {
                    console.warn("Google Translate element not loaded yet.");
                }
                return;
            }
            changeLangRetries = 0;
            
            for(var i=0; i < selectField.options.length; i++){
                if(selectField.options[i].value == langCode){
                    selectField.selectedIndex = i;
                    var event = new Event('change', {bubbles: true});
                    selectField.dispatchEvent(event);
                    break;
                }
            }

            // Update UI button
            var btnText = document.getElementById('langBtnText');
            if (btnText) {
                btnText.textContent = langCode === 'fr' ? 'EN' : 'FR';
            }
            
            localStorage.setItem('lai_tech_lang', langCode);
        }

        // Prevent Google Translate Banner
        const hideGoogleTranslate = () => {
            if (document.body.style.top !== '0px') {
                document.body.style.top = '0px';
            }
            const banner = document.querySelector('.goog-te-banner-frame');
            if (banner && banner.style.display !== 'none') {
                banner.style.display = 'none';
            }
        };
        
        document.addEventListener('DOMContentLoaded', () => {
            const savedLang = localStorage.getItem('lai_tech_lang');
            if (savedLang === 'en') {
                setTimeout(() => changeLanguage('en'), 800);
            } else {
                var btnText = document.getElementById('langBtnText');
                if (btnText) btnText.textContent = 'EN';
            }
            if (window.MutationObserver) {
                new MutationObserver(hideGoogleTranslate).observe(document.body, {
                    attributes: true,
                    attributeFilter: ['style'],
                    childList: true,
                });
            }
        });
    </script>
    <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" async defer></script>

</body>
</html>








