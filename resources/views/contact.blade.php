<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - L.A.I. TECH</title>
    <meta name="description" content="Contactez L.A.I. TECH pour vos projets technologiques, demandes de devis, maintenance ou formations.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
                        <a href="/contact" class="nav-link btn-nav active">Contact</a>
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

    <section id="contact" class="contact-section">
            <div class="container">
                <div class="contact-grid">
                    <div class="contact-info-cards">
                        <!-- Téléphone -->
                        <div class="contact-info-card">
                            <div class="icon-box">
                                <svg viewBox="0 0 24 24" class="svg-icon"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" fill="currentColor"/></svg>
                            </div>
                            <div>
                                <h4>Téléphone</h4>
                                <p><a href="{{ $siteSettings->telHref() }}">{{ $siteSettings->phone }}</a></p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="contact-info-card">
                            <div class="icon-box">
                                <svg viewBox="0 0 24 24" class="svg-icon"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" fill="currentColor"/></svg>
                            </div>
                            <div>
                                <h4>E-mail</h4>
                                <p><a href="mailto:{{ $siteSettings->email }}">{{ $siteSettings->email }}</a></p>
                            </div>
                        </div>

                        <!-- Adresse -->
                        <div class="contact-info-card">
                            <div class="icon-box">
                                <svg viewBox="0 0 24 24" class="svg-icon"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" fill="currentColor"/></svg>
                            </div>
                            <div>
                                <h4>Adresse de l'Atelier</h4>
                                <p>{{ $siteSettings->full_address }}</p>
                            </div>
                        </div>

                        <!-- Devise -->
                        <div class="contact-motto-box">
                            <h5>Notre Devise</h5>
                            <p>{{ $siteSettings->hero_subtitle }}</p>
                        </div>
                    </div>

                    <!-- Formulaire -->
                    <div class="contact-form-container">
                        <form id="contactForm" class="contact-form" action="/contact/submit" method="POST">
                            @csrf
                            <h3 class="form-title">Envoyez-nous un message</h3>
                            <div class="form-group">
                                <label for="name">Nom Complet</label>
                                <input type="text" id="name" name="name" required placeholder="Votre nom complet">
                            </div>
                            <div class="form-group">
                                <label for="email">Adresse E-mail</label>
                                <input type="email" id="email" name="email" required placeholder="Votre adresse e-mail">
                            </div>
                            <div class="form-group">
                                <label for="subject">Sujet</label>
                                <select id="subject" name="subject" required>
                                    <option value="" disabled selected>Choisissez un sujet</option>
                                    <option value="projet">Demande d'étude de projet</option>
                                    <option value="achat">Achat de matériel / Boutique</option>
                                    <option value="maintenance">Maintenance ou Assistance technique</option>
                                    <option value="formation">Formation et Conseil</option>
                                    <option value="autre">Autre demande</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="message">Votre Message</label>
                                <textarea id="message" name="message" rows="5" required placeholder="Décrivez votre projet ou votre besoin..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block" id="submitBtn">Envoyer le message</button>
                            <div id="formFeedback" class="form-feedback hidden"></div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Boîte à Idées & Co-Innovation -->
        <section id="visiteur-idees" style="padding: 6rem 0; background: linear-gradient(135deg, rgba(128,0,32,0.06) 0%, transparent 100%); border-top: 1px solid var(--border-color);">
            <div class="container" style="max-width: 800px;">
                <div style="text-align: center; margin-bottom: 3rem;">
                    <span class="section-tag" style="color: var(--primary-color); border-color: var(--primary-color);">Co-Innovation</span>
                    <h2 class="section-title" style="margin-top: 1rem;">Boîte à <span class="accent-color">Idées</span></h2>
                    <div class="title-underline"></div>
                    <p class="section-subtitle" style="margin-top: 1rem; color: var(--text-muted);">
                        Exprimez vos problèmes quotidiens ou vos idées les plus folles ! Chez L.A.I. TECH, chaque difficulté est une opportunité d'innover.
                    </p>
                </div>
                
                <div class="contact-form-container" style="background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(128,0,32,0.15); box-shadow: 0 10px 30px rgba(0,0,0,0.15); border-radius: 16px; padding: 2.5rem;">
                    <form id="ideaForm" class="contact-form" action="/idea/submit" method="POST">
                        @csrf
                        <h3 class="form-title" style="text-align: center; margin-bottom: 2rem; color: var(--text-white);">Soumettre un Problème / une Idée</h3>
                        <div class="form-group">
                            <label for="idea-name">Nom Complet</label>
                            <input type="text" id="idea-name" name="name" required placeholder="Votre nom complet">
                        </div>
                        <div class="form-group">
                            <label for="idea-email">Adresse E-mail</label>
                            <input type="email" id="idea-email" name="email" required placeholder="Votre adresse e-mail">
                        </div>
                        <div class="form-group">
                            <label for="idea-sector">Secteur concerné</label>
                            <select id="idea-sector" name="sector" required>
                                <option value="" disabled selected>Choisissez le domaine d'impact</option>
                                <option value="agriculture">Agriculture et Irrigation</option>
                                <option value="energie">Énergie et Électricité</option>
                                <option value="menage">Maison et Domotique (Smart Home)</option>
                                <option value="industrie">Industrie et Automatisation</option>
                                <option value="robotique">Robotique et Drones</option>
                                <option value="autre">Autre idée folle</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="idea-description">Décrivez le problème que vous rencontrez ou votre idée d'innovation</label>
                            <textarea id="idea-description" name="description" rows="5" required placeholder="Expliquez clairement ce qui vous bloque au quotidien ou ce que vous aimeriez voir exister..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block" id="submitIdeaBtn">Soumettre mon idée / problème</button>
                        <div id="ideaFeedback" class="form-feedback hidden"></div>
                    </form>
                </div>
            </div>
        </section>

        <!-- Bloc Objectifs / Pourquoi nous choisir -->
        <section style="padding: 6rem 0; background: var(--bg-dark-secondary);">
            <div class="container">
                <div style="text-align: center; margin-bottom: 3.5rem;">
                    <span class="section-tag">Pourquoi L.A.I. TECH ?</span>
                    <h2 class="section-title" style="margin-top: 1rem;">Nos <span class="accent-color">Engagements</span></h2>
                    <div class="title-underline"></div>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 1.8rem;">
                    <div style="background: var(--white); border: 1px solid var(--border-color); border-radius: 16px; padding: 2rem; box-shadow: 0 4px 15px rgba(0,0,0,0.04); text-align: center;">
                        <div style="font-size: 2.2rem; margin-bottom: 1rem;">🔬</div>
                        <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 0.6rem;">Laboratoire et Atelier</h3>
                        <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6;">Deux pôles complémentaires : recherche et conception au Labo, fabrication et installation à l'Atelier.</p>
                    </div>
                    <div style="background: var(--white); border: 1px solid var(--border-color); border-radius: 16px; padding: 2rem; box-shadow: 0 4px 15px rgba(0,0,0,0.04); text-align: center;">
                        <div style="font-size: 2.2rem; margin-bottom: 1rem;">🏆</div>
                        <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 0.6rem;">Excellence et Qualité</h3>
                        <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6;">Chaque solution est testée, validée et livrée avec un suivi technique complet.</p>
                    </div>
                    <div style="background: var(--white); border: 1px solid var(--border-color); border-radius: 16px; padding: 2rem; box-shadow: 0 4px 15px rgba(0,0,0,0.04); text-align: center;">
                        <div style="font-size: 2.2rem; margin-bottom: 1rem;">🌍</div>
                        <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 0.6rem;">Vision Africaine</h3>
                        <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6;">Conçu en Afrique, pour l'Afrique. Notre ambition : devenir une référence régionale en innovation technologique.</p>
                    </div>
                    <div style="background: linear-gradient(135deg, rgba(128,0,32,0.05) 0%, transparent 100%); border: 1px solid rgba(128,0,32,0.15); border-radius: 16px; padding: 2rem; text-align: center;">
                        <div style="font-size: 2.2rem; margin-bottom: 1rem;">💡</div>
                        <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 0.6rem;">Innovation Continue</h3>
                        <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6;">Chaque problème est une opportunité d'innover. Nous trouvons des solutions là où d'autres voient des obstacles.</p>
                    </div>
                </div>
                <div style="text-align: center; margin-top: 3rem;">
                    <a href="/apropos" class="btn btn-primary" style="padding: 1rem 2.5rem;">En savoir plus sur L.A.I. TECH &rarr;</a>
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







