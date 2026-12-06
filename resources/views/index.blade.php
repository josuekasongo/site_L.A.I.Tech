<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>L.A.I. TECH - Laboratoire et Atelier des Innovations Technologiques</title>
    <meta name="description"
        content="L.A.I. TECH est spécialisé dans la recherche, la conception, le prototypage, l'installation et la maintenance de solutions technologiques innovantes en électricité, robotique, domotique et énergies renouvelables.">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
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

    <!-- Header / Barre de navigation -->
    <header class="main-header" id="header">
        <div class="header-container">
            <a href="#hero" class="logo-link">
                <img src="/assets/images/logo.png?v=6" alt="L.A.I. TECH Logo" class="logo-img">
                <span class="logo-text">L.A.I. <span class="accent-color">TECH</span></span>
            </a>

            <!-- Google Translate Hidden Element -->
            <div id="google_translate_element" style="position: absolute; opacity: 0; width: 0; height: 0; overflow: hidden; pointer-events: none;"></div>
            
            <div class="lang-selector">
                <button class="lang-toggle-btn" onclick="toggleLanguage()" id="langToggleBtn" title="Changer la langue / Change language">
                    <span id="langBtnText">EN</span>
                </button>
            </div>

            <nav id="primary-navigation" class="primary-navigation">
                <ul class="nav-list">
                    <li class="has-dropdown">
                        <a href="/" class="nav-link active">Accueil</a>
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

    <!-- Hero Section -->
    <section id="hero" class="hero-section">
        <!-- Hero Background Slides -->
        <div class="hero-slides">
            <div class="hero-slide active" style="background-image: url('assets/images/hero_bg_1.jpg');"></div>
            <div class="hero-slide" style="background-image: url('assets/images/hero_bg_2.jpg');"></div>
            <div class="hero-slide" style="background-image: url('assets/images/hero_bg_3.jpg');"></div>
            <div class="hero-slide" style="background-image: url('assets/images/hero_bg_4.jpg');"></div>
        </div>
        <!-- Indicateurs de slides -->
            <div class="hero-slide-indicators" id="slideIndicators">
                <span class="slide-dot active" onclick="goToSlide(0)"></span>
                <span class="slide-dot" onclick="goToSlide(1)"></span>
                <span class="slide-dot" onclick="goToSlide(2)"></span>
                <span class="slide-dot" onclick="goToSlide(3)"></span>
            </div>
            <div class="hero-bg-overlay"></div>
            <div class="hero-container">
                <div class="hero-content">
                    <div class="badge">Innovation et Technologie</div>
                    <h1 class="hero-title typewriter-element" data-text-1="Laboratoire et Atelier des" data-text-2="Innovations Technologiques">
                        <span class="tw-part-1"></span><br><span class="highlight tw-part-2"></span>
                    </h1>
                    <p class="hero-subtitle typewriter-element" data-text="« De l'idée à l'innovation, de l'innovation à la réalisation. »"></p>
                    <p class="hero-description typewriter-element" data-text="Nous concevons, fabriquons et maintenons des solutions technologiques modernes, fiables et adaptées aux besoins des particuliers, des entreprises et des industries."></p>

                </div>
                <div class="hero-graphic">
                    <div class="tech-card-glass">
                        <div class="circle-graphic">
                            <svg viewBox="0 0 100 100" class="rotating-svg">
                                <circle cx="50" cy="50" r="45" stroke="#800020" stroke-width="1" fill="none"
                                    stroke-dasharray="10 5" />
                                <circle cx="50" cy="50" r="38" stroke="#cbd5e1" stroke-width="2" fill="none" />
                                <path d="M 50 12 A 38 38 0 0 1 88 50" stroke="#800020" stroke-width="3" fill="none"
                                    stroke-linecap="round" />
                            </svg>
                            <div class="circle-center">
                                <span class="stat-number">L.A.I</span>
                                <span class="stat-label">TECH</span>
                            </div>

                            <!-- Orbiting icons — 1 orbit ring (orbit-ring-1) -->
                            <div class="orbit-ring orbit-ring-1">
                                <div class="orbit-icon orbit-icon-1" title="Électronique">
                                    <img src="https://cdnjs.cloudflare.com/ajax/libs/twemoji/14.0.2/svg/26a1.svg" width="24" height="24" alt="⚡" style="pointer-events: none;">
                                </div>
                                <div class="orbit-icon orbit-icon-2" title="Robotique">
                                    <img src="https://cdnjs.cloudflare.com/ajax/libs/twemoji/14.0.2/svg/1f916.svg" width="24" height="24" alt="🤖" style="pointer-events: none;">
                                </div>
                                <div class="orbit-icon orbit-icon-3" title="Énergie">
                                    <img src="https://cdnjs.cloudflare.com/ajax/libs/twemoji/14.0.2/svg/2600.svg" width="24" height="24" alt="☀️" style="pointer-events: none;">
                                </div>
                                <div class="orbit-icon orbit-icon-4" title="Réseau">
                                    <img src="https://cdnjs.cloudflare.com/ajax/libs/twemoji/14.0.2/svg/1f310.svg" width="24" height="24" alt="🌐" style="pointer-events: none;">
                                </div>
                            </div>

                        </div>
                        <div class="pulse-points">
                            <span class="pulse-dot red" style="top: 20%; left: 15%;"></span>
                            <span class="pulse-dot blue" style="top: 75%; left: 80%;"></span>
                            <span class="pulse-dot" style="top: 50%; left: 85%;"></span>
                        </div>

                    </div>
                </div>
            </div>
            <div class="scroll-indicator">
                <a href="#services" aria-label="Défiler vers le bas">
                    <div class="mouse"><div class="wheel"></div></div>
                </a>
            </div>
        </section>

        <!-- Section CTA Expertises -->
        <section id="services" style="padding: 7rem 0; background-color: var(--bg-dark-secondary);">
            <div class="container" style="text-align: center;">
                <span class="section-tag">Nos Compétences</span>
                <h2 class="section-title" style="margin-top: 1rem;">Domaines d'<span class="accent-color">Expertise</span></h2>
                <div class="title-underline"></div>
                <p class="section-subtitle" style="margin-top: 1.5rem; margin-bottom: 3rem;">
                    Électricité, Robotique, Domotique, IA, Énergies Renouvelables et bien plus encore.
                </p>
                <div class="expertises-grid" style="text-align: left; margin-bottom: 4rem;">
                    @forelse($services as $index => $service)
                        <div class="expertise-card" data-index="{{ $service->id }}">
                            <div class="expertise-image-container">
                                <img src="{{ $service->image ? (str_starts_with($service->image, 'http') || str_starts_with($service->image, '/') ? $service->image : asset('storage/' . $service->image)) : '/assets/images/expertise_info.png' }}" alt="{{ $service->title }}" class="expertise-card-image" loading="lazy" decoding="async">
                            </div>
                            <div class="expertise-icon {{ $index % 2 == 0 ? 'red-glow' : '' }}">
                                <svg viewBox="0 0 24 24" class="svg-icon">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 14h-2v-2h2v2zm0-4h-2V7h2v5z" fill="currentColor"/>
                                </svg>
                                <div class="mini-icon">{{ $service->icon ?: '💡' }}</div>
                            </div>
                            <h3>{{ $service->title }}</h3>
                            <p class="expertise-desc">{{ $service->description }}</p>
                            @if(!empty($service->key_points) && is_array($service->key_points))
                                <ul class="expertise-list">
                                    @foreach($service->key_points as $point)
                                        <li>{{ $point }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @empty
                        <p style="text-align: center; color: var(--text-muted); grid-column: 1/-1;">Aucune expertise disponible pour le moment.</p>
                    @endforelse
                </div>

                <a href="/expertises" class="btn btn-primary" style="padding: 1rem 3rem; font-size: 1.1rem;">
                    Voir toutes nos Expertises →
                </a>
            </div>
        </section>

                <!-- Section Valeurs -->
        <section id="valeurs" style="padding: 7rem 0; background-color: var(--bg-dark-primary);">
            <div class="container" style="text-align: center;">
                <span class="section-tag">Notre ADN</span>
                <h2 class="section-title" style="margin-top: 1rem;">Nos <span class="accent-color">Valeurs</span></h2>
                <div class="title-underline"></div>
                <p class="section-subtitle" style="margin-top: 1rem; margin-bottom: 3rem;">Les principes qui guident chacune de nos actions et décisions.</p>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; text-align: left; max-width: 1100px; margin: 0 auto;">
                    <!-- 1. Innovation -->
                    <div class="value-card-home">
                        <div class="value-icon-home">💡</div>
                        <h3>Innovation</h3>
                        <p>Nous repoussons les limites pour concevoir des technologies d'avant-garde.</p>
                    </div>
                    <!-- 2. Excellence -->
                    <div class="value-card-home">
                        <div class="value-icon-home">🏆</div>
                        <h3>Excellence</h3>
                        <p>Nous visons la perfection dans chaque service et produit livré.</p>
                    </div>
                    <!-- 3. Qualité -->
                    <div class="value-card-home">
                        <div class="value-icon-home">✔️</div>
                        <h3>Qualité</h3>
                        <p>Des standards de contrôle rigoureux pour garantir des solutions durables.</p>
                    </div>
                    <!-- 4. Fiabilité -->
                    <div class="value-card-home">
                        <div class="value-icon-home">🔒</div>
                        <h3>Fiabilité</h3>
                        <p>Des systèmes robustes sur lesquels vous pouvez compter en toutes circonstances.</p>
                    </div>
                    <!-- 5. Créativité -->
                    <div class="value-card-home">
                        <div class="value-icon-home">🎨</div>
                        <h3>Créativité</h3>
                        <p>Penser différemment pour concevoir des solutions originales et adaptées.</p>
                    </div>
                    <!-- 6. Collaboration -->
                    <div class="value-card-home">
                        <div class="value-icon-home">🤝</div>
                        <h3>Collaboration</h3>
                        <p>Travailler en étroite synergie avec nos clients et partenaires.</p>
                    </div>
                    <!-- 7. Intégrité -->
                    <div class="value-card-home">
                        <div class="value-icon-home">⚖️</div>
                        <h3>Intégrité</h3>
                        <p>Une transparence totale et une éthique professionnelle irréprochable.</p>
                    </div>
                    <!-- 8. Dév. durable -->
                    <div class="value-card-home">
                        <div class="value-icon-home">🌱</div>
                        <h3>Dév. durable</h3>
                        <p>Des technologies écoénergétiques pensées pour respecter l'écologie.</p>
                    </div>
                    <!-- 9. Satisfaction client -->
                    <div class="value-card-home">
                        <div class="value-icon-home">😊</div>
                        <h3>Satisfaction client</h3>
                        <p>Placer vos besoins et votre réussite au centre de toutes nos préoccupations.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Gammes LAI Smart -->
        <section id="gammes" style="padding: 7rem 0; background-color: var(--bg-dark-secondary);">
            <div class="container" style="text-align: center;">
                <span class="section-tag">Marque LAI Smart</span>
                <h2 class="section-title" style="margin-top: 1rem;">Nos <span class="accent-color">Gammes de Produits</span></h2>
                <div class="title-underline"></div>
                <p class="section-subtitle" style="margin-top: 1rem; margin-bottom: 3.5rem;">Des solutions intelligentes pour chaque secteur de votre vie.</p>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.5rem; text-align: left; margin-bottom: 3rem;">
                    <!-- FARM -->
                    <div style="background: var(--white); border: 1px solid var(--border-color); border-radius: 16px; padding: 1.8rem; transition: all 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.04);" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.1)';" onmouseout="this.style.transform=''; this.style.boxShadow='';">
                        <div style="font-size: 2rem; margin-bottom: 0.8rem;">🌿</div>
                        <div style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--primary-color); margin-bottom: 0.4rem;">LAI Smart</div>
                        <h3 style="font-size: 1.1rem; font-weight: 800; margin-bottom: 0.5rem;">FARM</h3>
                        <p style="font-size: 0.82rem; color: var(--text-muted);">Irrigation auto, surveillance des cultures, station météo</p>
                    </div>
                    <!-- HOME -->
                    <div style="background: var(--white); border: 1px solid var(--border-color); border-radius: 16px; padding: 1.8rem; transition: all 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.04);" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.1)';" onmouseout="this.style.transform=''; this.style.boxShadow='';">
                        <div style="font-size: 2rem; margin-bottom: 0.8rem;">🏠</div>
                        <div style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--primary-color); margin-bottom: 0.4rem;">LAI Smart</div>
                        <h3 style="font-size: 1.1rem; font-weight: 800; margin-bottom: 0.5rem;">HOME</h3>
                        <p style="font-size: 0.82rem; color: var(--text-muted);">Éclairage connecté, serrures intelligentes, alarmes</p>
                    </div>
                    <!-- ENERGY -->
                    <div style="background: var(--white); border: 1px solid var(--border-color); border-radius: 16px; padding: 1.8rem; transition: all 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.04);" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.1)';" onmouseout="this.style.transform=''; this.style.boxShadow='';">
                        <div style="font-size: 2rem; margin-bottom: 0.8rem;">☀️</div>
                        <div style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--primary-color); margin-bottom: 0.4rem;">LAI Smart</div>
                        <h3 style="font-size: 1.1rem; font-weight: 800; margin-bottom: 0.5rem;">ENERGY</h3>
                        <p style="font-size: 0.82rem; color: var(--text-muted);">Gestion solaire, monitoring énergétique, stockage</p>
                    </div>
                    <!-- INDUSTRY -->
                    <div style="background: var(--white); border: 1px solid var(--border-color); border-radius: 16px; padding: 1.8rem; transition: all 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.04);" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.1)';" onmouseout="this.style.transform=''; this.style.boxShadow='';">
                        <div style="font-size: 2rem; margin-bottom: 0.8rem;">🏭</div>
                        <div style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--primary-color); margin-bottom: 0.4rem;">LAI Smart</div>
                        <h3 style="font-size: 1.1rem; font-weight: 800; margin-bottom: 0.5rem;">INDUSTRY</h3>
                        <p style="font-size: 0.82rem; color: var(--text-muted);">Contrôle de machines, supervision, maintenance prédictive</p>
                    </div>
                    <!-- SECURITY -->
                    <div style="background: var(--white); border: 1px solid var(--border-color); border-radius: 16px; padding: 1.8rem; transition: all 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.04);" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.1)';" onmouseout="this.style.transform=''; this.style.boxShadow='';">
                        <div style="font-size: 2rem; margin-bottom: 0.8rem;">🔐</div>
                        <div style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--primary-color); margin-bottom: 0.4rem;">LAI Smart</div>
                        <h3 style="font-size: 1.1rem; font-weight: 800; margin-bottom: 0.5rem;">SECURITY</h3>
                        <p style="font-size: 0.82rem; color: var(--text-muted);">Vidéosurveillance, alarmes, détection d'intrusion</p>
                    </div>
                </div>
                <a href="/boutique" class="btn btn-primary" style="padding: 1rem 3rem; font-size: 1.1rem;">Voir la Boutique →</a>
            </div>
        </section>

        <!-- Section Vision et Mission (accueil) -->
        <section id="vision" style="padding: 7rem 0; background-color: var(--bg-dark-primary);">
            <div class="container">
                <div style="text-align: center; margin-bottom: 4rem;">
                    <span class="section-tag">Notre ambition</span>
                    <h2 class="section-title" style="margin-top: 1rem;">Vision et <span class="accent-color">Mission</span></h2>
                    <div class="title-underline"></div>
                </div>
                <div class="vision-mission-pro">
                    <div class="vision-mission-card vision-card-pro">
                        <div class="vm-icon-wrapper">
                            <svg viewBox="0 0 24 24" width="32" height="32" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="3"></circle><line x1="12" y1="2" x2="12" y2="9"></line><line x1="12" y1="15" x2="12" y2="22"></line><line x1="2" y1="12" x2="9" y2="12"></line><line x1="15" y1="12" x2="22" y2="12"></line></svg>
                        </div>
                        <h3>Notre Vision</h3>
                        <p>Devenir une <strong>référence africaine</strong> dans la recherche, le développement et la fabrication de solutions technologiques intelligentes, en contribuant à la transformation numérique, industrielle, énergétique et agricole.</p>
                    </div>
                    <div class="vision-mission-card mission-card-pro">
                        <div class="vm-icon-wrapper">
                            <svg viewBox="0 0 24 24" width="32" height="32" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        </div>
                        <h3>Notre Mission</h3>
                        <p>Concevoir, développer et mettre en œuvre des solutions technologiques innovantes qui <strong>améliorent la qualité de vie</strong>, renforcent la compétitivité des entreprises et favorisent un développement durable.</p>
                    </div>
                </div>
                <div style="text-align: center;">
                    <a href="/apropos" class="btn btn-primary" style="padding: 1rem 3rem; font-size: 1.1rem;">Découvrir L.A.I. TECH →</a>
                </div>
            </div>
        </section>

    </main>

    <!-- Section Boîte à Idées / Proposer un problème -->
    <section id="problemes-visiteurs" style="padding: 6rem 0; background: linear-gradient(135deg, rgba(128,0,32,0.04) 0%, transparent 100%); border-top: 1px solid var(--border-color);">
        <div class="container" style="text-align: center;">
            <span class="section-tag" style="color: var(--primary-color); border-color: var(--primary-color);">Co-Innovation</span>
            <h2 class="section-title" style="margin-top: 1rem;">Votre Problème, Notre Prochaine <span class="accent-color">Innovation</span></h2>
            <div class="title-underline"></div>
            <p class="section-subtitle" style="margin-top: 1.5rem; margin-bottom: 2.5rem; max-width: 600px; margin-left: auto; margin-right: auto;">
                Chez L.A.I. TECH, nous sommes convaincus que chaque difficulté est une opportunité d'inventer. Dites-nous ce qui vous bloque au quotidien ou soumettez-nous votre idée la plus folle !
            </p>
            <a href="/contact#visiteur-idees" class="btn btn-primary" style="padding: 1rem 3rem;">Soumettre mon Problème / Idée →</a>
        </div>
    </section>

    <footer class="main-footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <a href="/" class="logo-link">
                    <span class="logo-text">L.A.I. <span class="accent-color">TECH</span></span>
                </a>
                <p class="footer-desc">Laboratoire et Atelier des Innovations Technologiques. Recherche, Conception, Prototypage et Maintenance.</p>
                <div class="social-icons">
                    <a href="https://wa.me/243993676906" aria-label="WhatsApp" class="social-icon" target="_blank"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg></a>
                    <a href="#" aria-label="Facebook" class="social-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M22.675 0H1.325C.593 0 0 .593 0 1.325v21.351C0 23.407.593 24 1.325 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.323-.593 1.323-1.325V1.325C24 .593 23.407 0 22.675 0z"/></svg></a>
                    <a href="#" aria-label="Instagram" class="social-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg></a>
                    <a href="#" aria-label="LinkedIn" class="social-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.225 0z"/></svg></a>
                    <a href="#" aria-label="TikTok" class="social-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 2.78-1.15 5.54-3.33 7.31-1.92 1.57-4.58 2.22-6.93 1.75-2.73-.54-5.02-2.61-5.74-5.26-.82-2.99.36-6.4 2.96-8.1 2.12-1.39 4.88-1.57 7.22-.68.17.07.35.15.52.23V7.78c-2.45-.75-5.23-.62-7.55.57-1.8 1.05-3.15 2.87-3.52 4.92-.37 2.05.07 4.23 1.25 5.92 1.4 1.94 3.75 3.1 6.13 3.1 2.6-.02 5.09-1.43 6.31-3.69.86-1.6 1.18-3.46 1.17-5.32-.01-5.6-.03-11.2-.01-16.79-1.28.02-2.56.03-3.84.05z"/></svg></a>
                </div>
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
                <div class="footer-contact-modern">
                    <div class="footer-contact-item">
                        <div class="footer-icon-box">📞</div>
                        <a href="tel:+243993676906">+243 993676906</a>
                    </div>
                    <div class="footer-contact-item">
                        <div class="footer-icon-box">✉️</div>
                        <a href="mailto:laitech64@gmail.com">laitech64@gmail.com</a>
                    </div>
                    <div class="footer-contact-item">
                        <div class="footer-icon-box">📍</div>
                        <span>Goma, RDC</span>
                    </div>
                </div>
            </div>
            <div class="footer-hours">
                <h4>Heures d'ouverture</h4>
                <p>Lundi - Vendredi : 8h00 - 17h00</p>
                <p>Samedi : 9h00 - 14h00</p>
                <p class="status-open">Atelier ouvert aux visites</p>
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

    <!-- Script JavaScript -->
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

            // Update UI button text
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



