<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique - L.A.I. TECH</title>
    <meta name="description" content="Achetez vos composants et équipements professionnels directement auprès de L.A.I. TECH. Matériel testé et garanti.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css?v=15">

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
                        <a href="/expertises" class="nav-link">Expertises</a>
                        <ul class="dropdown-menu">
                            <li><a href="/expertises">Toutes nos Expertises</a></li>
                        </ul>
                    </li>
                    <li class="has-dropdown">
                        <a href="/boutique" class="nav-link active">Boutique</a>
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

    <section id="shop" class="shop-section">
            <div class="container">
                <!-- Filtres -->
                <div class="shop-filters">
                    <button class="filter-btn active" data-filter="all">Tous les équipements</button>
                    <button class="filter-btn" data-filter="elec">Électricité et Énergie</button>
                    <button class="filter-btn" data-filter="electronique">Électronique et IoT</button>
                    <button class="filter-btn" data-filter="info">Informatique et Réseaux</button>
                    <button class="filter-btn" data-filter="proto">Prototypage</button>
                    <button class="filter-btn" data-filter="construction">Construction</button>
                    <button class="filter-btn" data-filter="meca">Mécanique</button>
                    <button class="filter-btn" data-filter="vitrine">🎨 Vitrine et Peinture</button>
                </div>

                <!-- Grille Produits -->
                <div class="products-grid">
                    @forelse($products ?? [] as $product)
                        @php
                            $catLabels = [
                                'elec' => 'Électricité & Énergie',
                                'electronique' => 'Électronique & IoT',
                                'info' => 'Informatique & Réseaux',
                                'proto' => 'Prototypage & 3D',
                                'construction' => 'Construction',
                                'meca' => 'Mécanique & Robotique',
                                'vitrine' => 'Vitrine & Peinture',
                            ];
                            $catLabel = $catLabels[$product->category] ?? ucfirst($product->category);

                            $imgSrc = null;
                            if (!empty($product->image)) {
                                if (str_starts_with($product->image, 'http') || str_starts_with($product->image, '/')) {
                                    $imgSrc = $product->image;
                                } else {
                                    $imgSrc = asset('storage/' . $product->image);
                                }
                            }
                        @endphp
                        <div class="product-card" data-category="{{ $product->category }}">
                            @if(!empty($product->badge))
                                <div class="product-badge {{ str_contains($product->badge, '%') ? 'promo' : '' }}">{{ $product->badge }}</div>
                            @endif
                            <div class="product-image" style="display: flex; align-items: center; justify-content: center; height: 130px; background: rgba(255,255,255,0.02); overflow: hidden; border-radius: 8px;">
                                @if($imgSrc)
                                    <img src="{{ $imgSrc }}" alt="{{ $product->title }}" loading="lazy" decoding="async" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                @else
                                    <div style="font-size: 2.8rem;">📦</div>
                                @endif
                            </div>
                            <div class="product-info">
                                <span class="product-cat">{{ $catLabel }}</span>
                                <h3 class="product-title">{{ $product->title }}</h3>
                                <p class="product-desc">{{ $product->description }}</p>
                                <div class="product-price-row">
                                    <span class="product-price">{{ $product->price }}</span>
                                    <a href="{{ $siteSettings->whatsappUrl('Bonjour ' . $siteSettings->site_name . ', je souhaite commander : ' . $product->title) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-order">Commander</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p style="color: var(--text-muted); text-align: center; grid-column: 1/-1;">Aucun produit disponible pour le moment.</p>
                    @endforelse
                </div>

                <div class="shop-info-footer">
                    <p>💡 <em>Vous cherchez un composant spécifique ? <a href="/contact">Contactez notre atelier</a>, nous pouvons vous le fournir sur commande.</em></p>
                </div>
            </div>
        </section>

        <!-- Bandeau final institutionnel -->
        <section style="padding: 5rem 0; background: var(--bg-dark-primary); text-align: center;">
            <div class="container">
                <div style="max-width: 700px; margin: 0 auto;">
                    <div style="font-size: 1.8rem; margin-bottom: 1rem;">💡</div>
                    <h2 style="font-size: 1.8rem; font-weight: 800; margin-bottom: 1rem;">De l’idée à l’innovation,<br><span class="accent-color">de l’innovation à la réalisation.</span></h2>
                    <p style="color: var(--text-muted); margin-bottom: 2.5rem; font-size: 1rem; line-height: 1.8;">
                        L.A.I. TECH conçoit, fabrique et maintient des solutions technologiques modernes pour les particuliers, les entreprises, les industries et le secteur agricole.
                    </p>
                    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                        <a href="/contact" class="btn btn-primary" style="padding: 1rem 2.5rem;">Nous contacter</a>
                        <a href="/apropos" class="btn btn-secondary" style="padding: 1rem 2.5rem; border-color: var(--border-color); color: var(--text-muted);">Découvrir L.A.I. TECH</a>
                    </div>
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

    <script src="/assets/js/app.js?v=15"></script>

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







