<?php
/**
 * Template de la page À propos — Association / ONG
 * Slug WordPress : a-propos
 * Fichier : page-a-propos.php
 */

get_header();
?>

<link rel="stylesheet" href="<?php echo esc_url( get_stylesheet_directory_uri() . '/home-style.css' ); ?>">

<main id="main-content">

    <!-- ============================================================
         HERO PAGE — Bannière À propos
    ============================================================ -->
    <section class="page-hero" aria-label="À propos de nous">
        <div class="page-hero__content">
            <span class="section-tag">Notre histoire</span>
            <h1 class="page-hero__title">Qui sommes-nous ?</h1>
            <p class="page-hero__subtitle">
                Depuis 2012, nous agissons pour un Cameroun plus solidaire, 
                inclusif et durable.
            </p>
        </div>
    </section>

    <!-- ============================================================
         SECTION 1 — Introduction / Notre histoire
    ============================================================ -->
    <section class="about-intro" aria-labelledby="histoire-title">
        <div class="container">
            <div class="about-intro__grid">
                <div class="about-intro__text">
                    <span class="section-tag">Depuis 2012</span>
                    <h2 id="histoire-title" class="section-title" style="text-align:left;">Notre histoire</h2>
                    <p>
                        Fondée par un groupe de bénévoles passionnés à Yaoundé, 
                        <strong>SolidaritéCam</strong> est née d'un constat simple : 
                        les communautés vulnérables manquent de soutien structuré 
                        pour s'en sortir durablement.
                    </p>
                    <p>
                        En dix ans, nous sommes passés de 5 bénévoles à plus de 
                        <strong>85 membres actifs</strong>, avec des projets dans 
                        tout le pays. Chaque année, nous accompagnons plus de 
                        1 200 bénéficiaires à travers nos différents programmes.
                    </p>
                    <p>
                        Notre force ? Une équipe engagée, des partenaires solides 
                        et une communauté qui croit en notre mission.
                    </p>
                    <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="btn btn--primary">
                        Découvrir nos missions
                    </a>
                </div>
                <div class="about-intro__image">
                    <div class="about-intro__image-wrapper">
                        <img 
                            src="https://images.unsplash.com/photo-1531206715517-5c0ba140b2b8?w=600&q=80" 
                            alt="Équipe de bénévoles de SolidaritéCam lors d'une action terrain"
                            loading="lazy"
                            width="600"
                            height="450"
                        />
                        <div class="about-intro__badge">
                            <span class="about-intro__badge-number">12</span>
                            <span class="about-intro__badge-text">ans d'engagement</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         SECTION 2 — Notre mission
    ============================================================ -->
    <section class="mission" aria-labelledby="mission-title">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Ce qui nous guide</span>
                <h2 id="mission-title" class="section-title">Notre mission</h2>
                <p class="section-subtitle">
                    Trois engagements fondamentaux qui orientent chacune de nos actions.
                </p>
            </div>
            <div class="mission__grid">

                <div class="mission-card">
                    <div class="mission-card__number" aria-hidden="true">01</div>
                    <h3 class="mission-card__title">Soutenir les personnes vulnérables</h3>
                    <p class="mission-card__text">
                        Accompagner les familles en difficulté avec des ressources concrètes : 
                        aide alimentaire, soutien psychologique et orientation vers les 
                        services adaptés à leurs besoins.
                    </p>
                </div>

                <div class="mission-card">
                    <div class="mission-card__number" aria-hidden="true">02</div>
                    <h3 class="mission-card__title">Éduquer et former</h3>
                    <p class="mission-card__text">
                        Proposer des programmes de formation accessibles pour développer 
                        l'autonomie et les compétences des bénéficiaires, notamment 
                        les jeunes et les femmes.
                    </p>
                </div>

                <div class="mission-card">
                    <div class="mission-card__number" aria-hidden="true">03</div>
                    <h3 class="mission-card__title">Protéger l'environnement</h3>
                    <p class="mission-card__text">
                        Mener des actions écologiques locales pour sensibiliser les 
                        communautés et préserver les ressources naturelles pour 
                        les générations futures.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- ============================================================
         SECTION 3 — Nos valeurs
    ============================================================ -->
    <section class="values" aria-labelledby="values-title">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Ce en quoi nous croyons</span>
                <h2 id="values-title" class="section-title">Nos valeurs</h2>
            </div>
            <div class="values__grid">

                <div class="value-item">
                    <div class="value-item__icon" aria-hidden="true">❤️</div>
                    <h3 class="value-item__title">Solidarité</h3>
                    <p class="value-item__text">Personne ne devrait être laissé pour compte.</p>
                </div>

                <div class="value-item">
                    <div class="value-item__icon" aria-hidden="true">🔍</div>
                    <h3 class="value-item__title">Transparence</h3>
                    <p class="value-item__text">Nous rendons compte de chaque action menée.</p>
                </div>

                <div class="value-item">
                    <div class="value-item__icon" aria-hidden="true">🤝</div>
                    <h3 class="value-item__title">Inclusion</h3>
                    <p class="value-item__text">Nous accueillons tout le monde sans discrimination.</p>
                </div>

                <div class="value-item">
                    <div class="value-item__icon" aria-hidden="true">🌱</div>
                    <h3 class="value-item__title">Durabilité</h3>
                    <p class="value-item__text">Nos actions visent un impact long terme.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- ============================================================
         SECTION 4 — Notre équipe
    ============================================================ -->
    <section class="team" aria-labelledby="team-title">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Les visages de l'association</span>
                <h2 id="team-title" class="section-title">Notre équipe</h2>
                <p class="section-subtitle">
                    Des femmes et des hommes engagés qui donnent de leur temps 
                    et de leur énergie chaque jour.
                </p>
            </div>
            <div class="team__grid">

                <article class="team-card">
                    <div class="team-card__photo">
                        <img 
                            src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?w=300&q=80"
                            alt="Portrait de Marie Nguemo, Présidente de SolidaritéCam"
                            loading="lazy"
                            width="300"
                            height="300"
                        />
                    </div>
                    <div class="team-card__info">
                        <h3 class="team-card__name">Marie Nguemo</h3>
                        <span class="team-card__role">Présidente</span>
                        <p class="team-card__bio">
                            Travailleuse sociale de formation, Marie dirige l'association 
                            depuis 2015 avec rigueur et bienveillance.
                        </p>
                    </div>
                </article>

                <article class="team-card">
                    <div class="team-card__photo">
                        <img 
                            src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=300&q=80"
                            alt="Portrait de Paul Essomba, Responsable des programmes"
                            loading="lazy"
                            width="300"
                            height="300"
                        />
                    </div>
                    <div class="team-card__info">
                        <h3 class="team-card__name">Paul Essomba</h3>
                        <span class="team-card__role">Responsable des programmes</span>
                        <p class="team-card__bio">
                            Paul coordonne nos projets terrain avec une expertise 
                            de 10 ans dans le développement communautaire.
                        </p>
                    </div>
                </article>

                <article class="team-card">
                    <div class="team-card__photo">
                        <img 
                            src="https://images.unsplash.com/photo-1589156280159-27698a70f29e?w=300&q=80"
                            alt="Portrait de Aïcha Bello, Chargée de communication"
                            loading="lazy"
                            width="300"
                            height="300"
                        />
                    </div>
                    <div class="team-card__info">
                        <h3 class="team-card__name">Aïcha Bello</h3>
                        <span class="team-card__role">Chargée de communication</span>
                        <p class="team-card__bio">
                            Aïcha porte la voix de l'association sur les réseaux 
                            sociaux et auprès des médias locaux.
                        </p>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <!-- ============================================================
         SECTION 5 — CTA Final
    ============================================================ -->
    <section class="cta-final" aria-labelledby="cta-apropos-title">
        <div class="container">
            <div class="cta-final__content">
                <h2 id="cta-apropos-title" class="cta-final__title">
                    Vous partagez nos valeurs ?
                </h2>
                <p class="cta-final__text">
                    Rejoignez notre équipe de bénévoles ou soutenez nos actions 
                    par un don. Chaque contribution compte et change des vies.
                </p>
                <div class="cta-final__buttons">
                    <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--white">
                        Nous contacter
                    </a>
                    <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>" class="btn btn--outline-white">
                        Nos missions
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_template_part( 'footer-accueil' ); ?>
