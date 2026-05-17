<?php
/**
 * Template de la page Services — Association / ONG
 * Slug WordPress : services
 * Fichier : page-services.php
 */

get_header();
?>

<link rel="stylesheet" href="<?php echo esc_url( get_stylesheet_directory_uri() . '/home-style.css' ); ?>">

<main id="main-content">

    <!-- ============================================================
         HERO PAGE — Bannière Services
    ============================================================ -->
    <section class="page-hero" aria-label="Nos services et missions">
        <div class="page-hero__content">
            <span class="section-tag">Ce que nous faisons</span>
            <h1 class="page-hero__title">Nos services & missions</h1>
            <p class="page-hero__subtitle">
                Des programmes concrets et accessibles pour accompagner 
                les communautés vers plus d'autonomie et de dignité.
            </p>
        </div>
    </section>

    <!-- ============================================================
         SECTION 1 — Services principaux
    ============================================================ -->
    <section class="services-page" aria-labelledby="services-page-title">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Nos programmes</span>
                <h2 id="services-page-title" class="section-title">Ce que nous proposons</h2>
                <p class="section-subtitle">
                    Trois axes d'intervention complémentaires pour un impact durable 
                    sur les communautés que nous accompagnons.
                </p>
            </div>

            <!-- Service 1 -->
            <div class="service-detail service-detail--left">
                <div class="service-detail__image">
                    <img
                        src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=600&q=80"
                        alt="Bénévoles distribuant de l'aide alimentaire lors d'une action solidaire"
                        loading="lazy"
                        width="600"
                        height="400"
                    />
                    <div class="service-detail__tag">Programme phare</div>
                </div>
                <div class="service-detail__content">
                    <div class="service-detail__icon" aria-hidden="true">❤️</div>
                    <h2 class="service-detail__title">Solidarité & Entraide</h2>
                    <p class="service-detail__text">
                        Notre programme de solidarité accompagne les familles les plus 
                        vulnérables avec des ressources concrètes adaptées à leurs besoins. 
                        Aide alimentaire, soutien psychologique, orientation vers les services 
                        sociaux — nous sommes là à chaque étape.
                    </p>
                    <ul class="service-detail__list">
                        <li>Distribution mensuelle de denrées alimentaires</li>
                        <li>Accompagnement psychosocial individuel et en groupe</li>
                        <li>Orientation vers les services sociaux et médicaux</li>
                        <li>Réseau d'entraide communautaire</li>
                    </ul>
                    <div class="service-detail__stats">
                        <div class="service-stat">
                            <span class="service-stat__number">1 200+</span>
                            <span class="service-stat__label">Bénéficiaires / an</span>
                        </div>
                        <div class="service-stat">
                            <span class="service-stat__number">12</span>
                            <span class="service-stat__label">Quartiers couverts</span>
                        </div>
                    </div>
                    <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--primary">
                        Bénéficier de ce programme
                    </a>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="service-detail service-detail--right">
                <div class="service-detail__image">
                    <img
                        src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=600&q=80"
                        alt="Formation professionnelle pour jeunes dans notre centre d'apprentissage"
                        loading="lazy"
                        width="600"
                        height="400"
                    />
                    <div class="service-detail__tag service-detail__tag--accent">Nouveau</div>
                </div>
                <div class="service-detail__content">
                    <div class="service-detail__icon" aria-hidden="true">📚</div>
                    <h2 class="service-detail__title">Éducation & Formation</h2>
                    <p class="service-detail__text">
                        Nous croyons que l'éducation est le levier le plus puissant pour 
                        sortir de la précarité. Nos programmes de formation sont conçus pour 
                        être accessibles à tous, avec une attention particulière aux jeunes 
                        déscolarisés et aux femmes.
                    </p>
                    <ul class="service-detail__list">
                        <li>Cours d'alphabétisation pour adultes</li>
                        <li>Formations professionnelles certifiées (couture, informatique, agriculture)</li>
                        <li>Soutien scolaire pour enfants en difficulté</li>
                        <li>Bourses d'études pour jeunes méritants</li>
                    </ul>
                    <div class="service-detail__stats">
                        <div class="service-stat">
                            <span class="service-stat__number">350+</span>
                            <span class="service-stat__label">Formés / an</span>
                        </div>
                        <div class="service-stat">
                            <span class="service-stat__number">85%</span>
                            <span class="service-stat__label">Taux d'insertion</span>
                        </div>
                    </div>
                    <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--primary">
                        S'inscrire à une formation
                    </a>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="service-detail service-detail--left">
                <div class="service-detail__image">
                    <img
                        src="https://images.unsplash.com/photo-1542601906897-ecd4e36f9921?w=600&q=80"
                        alt="Action de reboisement menée par nos bénévoles dans la région de Yaoundé"
                        loading="lazy"
                        width="600"
                        height="400"
                    />
                </div>
                <div class="service-detail__content">
                    <div class="service-detail__icon" aria-hidden="true">🌱</div>
                    <h2 class="service-detail__title">Environnement & Avenir</h2>
                    <p class="service-detail__text">
                        La protection de l'environnement est une responsabilité collective. 
                        Nos initiatives écologiques sensibilisent les communautés locales 
                        et engagent des actions concrètes pour préserver nos ressources 
                        naturelles aujourd'hui et pour demain.
                    </p>
                    <ul class="service-detail__list">
                        <li>Campagnes de reboisement et plantation d'arbres</li>
                        <li>Sensibilisation à la gestion des déchets</li>
                        <li>Jardins communautaires et agriculture durable</li>
                        <li>Éducation environnementale dans les écoles</li>
                    </ul>
                    <div class="service-detail__stats">
                        <div class="service-stat">
                            <span class="service-stat__number">5 000+</span>
                            <span class="service-stat__label">Arbres plantés</span>
                        </div>
                        <div class="service-stat">
                            <span class="service-stat__number">20</span>
                            <span class="service-stat__label">Écoles partenaires</span>
                        </div>
                    </div>
                    <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--primary">
                        Rejoindre un projet
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- ============================================================
         SECTION 2 — Comment nous soutenir
    ============================================================ -->
    <section class="how-to-join" aria-labelledby="join-title">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Impliquez-vous</span>
                <h2 id="join-title" class="section-title">Comment nous soutenir ?</h2>
                <p class="section-subtitle">
                    Plusieurs façons de contribuer selon vos possibilités et envies.
                </p>
            </div>
            <div class="join__grid">

                <div class="join-card">
                    <div class="join-card__icon" aria-hidden="true">🙋</div>
                    <h3 class="join-card__title">Devenir bénévole</h3>
                    <p class="join-card__text">
                        Offrez votre temps et vos compétences. Que vous soyez disponible 
                        un week-end par mois ou davantage, chaque heure compte.
                    </p>
                    <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--primary">
                        Je veux aider
                    </a>
                </div>

                <div class="join-card join-card--featured">
                    <div class="join-card__icon" aria-hidden="true">💝</div>
                    <h3 class="join-card__title">Faire un don</h3>
                    <p class="join-card__text">
                        Votre don, même modeste, finance directement nos programmes 
                        sur le terrain. 10 000 FCFA = 1 mois de soutien scolaire.
                    </p>
                    <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--white">
                        Faire un don
                    </a>
                </div>

                <div class="join-card">
                    <div class="join-card__icon" aria-hidden="true">🤝</div>
                    <h3 class="join-card__title">Devenir partenaire</h3>
                    <p class="join-card__text">
                        Entreprises, institutions, associations — construisons ensemble 
                        des projets à fort impact social et environnemental.
                    </p>
                    <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--primary">
                        Nous contacter
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- ============================================================
         SECTION 3 — CTA Final
    ============================================================ -->
    <section class="cta-final" aria-labelledby="cta-services-title">
        <div class="container">
            <div class="cta-final__content">
                <h2 id="cta-services-title" class="cta-final__title">
                    Un projet en tête ? Parlons-en !
                </h2>
                <p class="cta-final__text">
                    Vous avez une idée, un besoin ou souhaitez simplement en savoir plus 
                    sur nos programmes ? Notre équipe est à votre écoute.
                </p>
                <div class="cta-final__buttons">
                    <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--white">
                        Prendre contact
                    </a>
                    <a href="<?php echo esc_url( home_url( '/a-propos' ) ); ?>" class="btn btn--outline-white">
                        En savoir plus sur nous
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_template_part( 'footer-accueil' ); ?>
