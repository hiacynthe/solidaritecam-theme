<?php
/**
 * Template de la page Témoignages — Association / ONG
 * Slug WordPress : temoignages
 * Fichier : page-temoignages.php
 */

get_header();
?>

<link rel="stylesheet" href="<?php echo esc_url( get_stylesheet_directory_uri() . '/home-style.css' ); ?>">

<main id="main-content">

    <!-- ============================================================
         HERO PAGE — Bannière Témoignages
    ============================================================ -->
    <section class="page-hero" aria-label="Témoignages et avis">
        <div class="page-hero__content">
            <span class="section-tag">Ils nous font confiance</span>
            <h1 class="page-hero__title">Témoignages & Partenaires</h1>
            <p class="page-hero__subtitle">
                Les mots de ceux qui ont vécu nos programmes de près — 
                bénéficiaires, bénévoles et partenaires.
            </p>
        </div>
    </section>

    <!-- ============================================================
         SECTION 1 — Chiffres d'impact
    ============================================================ -->
    <section class="impact" aria-labelledby="impact-title">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Notre impact en chiffres</span>
                <h2 id="impact-title" class="section-title">Des résultats concrets</h2>
                <p class="section-subtitle">
                    Chaque chiffre représente une vie transformée, une communauté renforcée.
                </p>
            </div>
            <div class="impact__grid">
                <div class="impact-card">
                    <span class="impact-card__number">98%</span>
                    <span class="impact-card__label">de satisfaction</span>
                    <p class="impact-card__text">des bénéficiaires recommandent nos programmes</p>
                </div>
                <div class="impact-card impact-card--featured">
                    <span class="impact-card__number">1 200+</span>
                    <span class="impact-card__label">personnes aidées</span>
                    <p class="impact-card__text">accompagnées chaque année sur le terrain</p>
                </div>
                <div class="impact-card">
                    <span class="impact-card__number">85%</span>
                    <span class="impact-card__label">taux d'insertion</span>
                    <p class="impact-card__text">de nos formés trouvent un emploi ou créent leur activité</p>
                </div>
                <div class="impact-card">
                    <span class="impact-card__number">30+</span>
                    <span class="impact-card__label">partenaires</span>
                    <p class="impact-card__text">institutions, entreprises et associations partenaires</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         SECTION 2 — Témoignages bénéficiaires
    ============================================================ -->
    <section class="testimonials" aria-labelledby="temoignages-title">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Paroles de bénéficiaires</span>
                <h2 id="temoignages-title" class="section-title">Ils témoignent</h2>
                <p class="section-subtitle">
                    Des histoires vraies de personnes dont la vie a changé grâce à nos programmes.
                </p>
            </div>

            <div class="testimonials__grid">

                <article class="testi-card testi-card--featured" itemscope itemtype="https://schema.org/Review">
                    <div class="testi-card__quote" aria-hidden="true">"</div>
                    <blockquote class="testi-card__text" itemprop="reviewBody">
                        Grâce au programme de formation en couture de SolidaritéCam, 
                        j'ai pu ouvrir mon propre atelier. Aujourd'hui, j'emploie 
                        3 personnes et je subviens seule aux besoins de mes enfants. 
                        Cette association m'a redonné confiance en moi et en l'avenir.
                    </blockquote>
                    <div class="testi-card__stars" aria-label="5 étoiles sur 5">
                        ★★★★★
                    </div>
                    <footer class="testi-card__author">
                        <div class="testi-card__avatar" aria-hidden="true">FN</div>
                        <div class="testi-card__info">
                            <cite class="testi-card__name" itemprop="author">Fatima Nkolo</cite>
                            <span class="testi-card__role">Bénéficiaire — Programme Formation 2022</span>
                        </div>
                    </footer>
                </article>

                <article class="testi-card" itemscope itemtype="https://schema.org/Review">
                    <div class="testi-card__quote" aria-hidden="true">"</div>
                    <blockquote class="testi-card__text" itemprop="reviewBody">
                        Mon fils était en décrochage scolaire. Le soutien scolaire 
                        proposé par l'association a tout changé. Il a maintenant 
                        obtenu son BEPC avec mention. Je ne sais pas comment 
                        les remercier assez.
                    </blockquote>
                    <div class="testi-card__stars" aria-label="5 étoiles sur 5">
                        ★★★★★
                    </div>
                    <footer class="testi-card__author">
                        <div class="testi-card__avatar" aria-hidden="true">JM</div>
                        <div class="testi-card__info">
                            <cite class="testi-card__name" itemprop="author">Jean-Baptiste Mvondo</cite>
                            <span class="testi-card__role">Parent d'élève — Programme Éducation</span>
                        </div>
                    </footer>
                </article>

                <article class="testi-card" itemscope itemtype="https://schema.org/Review">
                    <div class="testi-card__quote" aria-hidden="true">"</div>
                    <blockquote class="testi-card__text" itemprop="reviewBody">
                        Bénévole depuis 2 ans, chaque mission me remplit de joie. 
                        L'équipe est soudée, les projets sont bien organisés et 
                        l'impact sur les familles est visible et réel. 
                        Je recommande à tous de s'engager.
                    </blockquote>
                    <div class="testi-card__stars" aria-label="5 étoiles sur 5">
                        ★★★★★
                    </div>
                    <footer class="testi-card__author">
                        <div class="testi-card__avatar" aria-hidden="true">CA</div>
                        <div class="testi-card__info">
                            <cite class="testi-card__name" itemprop="author">Céline Abanda</cite>
                            <span class="testi-card__role">Bénévole active depuis 2023</span>
                        </div>
                    </footer>
                </article>

                <article class="testi-card" itemscope itemtype="https://schema.org/Review">
                    <div class="testi-card__quote" aria-hidden="true">"</div>
                    <blockquote class="testi-card__text" itemprop="reviewBody">
                        Le programme de reboisement nous a sensibilisés à l'importance 
                        de prendre soin de notre environnement. Nos élèves sont 
                        devenus de véritables ambassadeurs de l'écologie dans 
                        leur quartier.
                    </blockquote>
                    <div class="testi-card__stars" aria-label="4 étoiles sur 5">
                        ★★★★☆
                    </div>
                    <footer class="testi-card__author">
                        <div class="testi-card__avatar" aria-hidden="true">PT</div>
                        <div class="testi-card__info">
                            <cite class="testi-card__name" itemprop="author">Prof. Thomas Bidja</cite>
                            <span class="testi-card__role">Directeur d'école partenaire</span>
                        </div>
                    </footer>
                </article>

                <article class="testi-card" itemscope itemtype="https://schema.org/Review">
                    <div class="testi-card__quote" aria-hidden="true">"</div>
                    <blockquote class="testi-card__text" itemprop="reviewBody">
                        L'aide alimentaire reçue pendant la période difficile 
                        de ma maladie a été une bouée de sauvetage pour ma famille. 
                        SolidaritéCam est arrivée au bon moment et avec le 
                        bon soutien. Merci du fond du cœur.
                    </blockquote>
                    <div class="testi-card__stars" aria-label="5 étoiles sur 5">
                        ★★★★★
                    </div>
                    <footer class="testi-card__author">
                        <div class="testi-card__avatar" aria-hidden="true">MF</div>
                        <div class="testi-card__info">
                            <cite class="testi-card__name" itemprop="author">Martine Fouda</cite>
                            <span class="testi-card__role">Bénéficiaire — Programme Solidarité</span>
                        </div>
                    </footer>
                </article>

                <article class="testi-card" itemscope itemtype="https://schema.org/Review">
                    <div class="testi-card__quote" aria-hidden="true">"</div>
                    <blockquote class="testi-card__text" itemprop="reviewBody">
                        Notre partenariat avec SolidaritéCam est une fierté pour 
                        notre entreprise. Leurs équipes sont sérieuses, 
                        transparentes et les résultats sur le terrain sont 
                        mesurables et inspirants.
                    </blockquote>
                    <div class="testi-card__stars" aria-label="5 étoiles sur 5">
                        ★★★★★
                    </div>
                    <footer class="testi-card__author">
                        <div class="testi-card__avatar" aria-hidden="true">DK</div>
                        <div class="testi-card__info">
                            <cite class="testi-card__name" itemprop="author">David Kamga</cite>
                            <span class="testi-card__role">Directeur — Entreprise Partenaire</span>
                        </div>
                    </footer>
                </article>

            </div><!-- /.testimonials__grid -->
        </div>
    </section>

    <!-- ============================================================
         SECTION 3 — Partenaires
    ============================================================ -->
    <section class="partners" aria-labelledby="partners-title">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Ils nous soutiennent</span>
                <h2 id="partners-title" class="section-title">Nos partenaires</h2>
                <p class="section-subtitle">
                    Institutions, entreprises et organisations qui croient en notre mission.
                </p>
            </div>
            <div class="partners__grid">
                <div class="partner-card">
                    <div class="partner-card__logo" aria-hidden="true">🏛️</div>
                    <h3 class="partner-card__name">Ministère des Affaires Sociales</h3>
                    <span class="partner-card__type">Partenaire institutionnel</span>
                </div>
                <div class="partner-card">
                    <div class="partner-card__logo" aria-hidden="true">🌍</div>
                    <h3 class="partner-card__name">ONU Femmes Cameroun</h3>
                    <span class="partner-card__type">Partenaire international</span>
                </div>
                <div class="partner-card">
                    <div class="partner-card__logo" aria-hidden="true">🏢</div>
                    <h3 class="partner-card__name">CamBusiness Group</h3>
                    <span class="partner-card__type">Partenaire entreprise</span>
                </div>
                <div class="partner-card">
                    <div class="partner-card__logo" aria-hidden="true">🎓</div>
                    <h3 class="partner-card__name">Université de Yaoundé I</h3>
                    <span class="partner-card__type">Partenaire académique</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         SECTION 4 — CTA Final
    ============================================================ -->
    <section class="cta-final" aria-labelledby="cta-temoignages-title">
        <div class="container">
            <div class="cta-final__content">
                <h2 id="cta-temoignages-title" class="cta-final__title">
                    Prêt à écrire votre propre histoire ?
                </h2>
                <p class="cta-final__text">
                    Rejoignez nos programmes, devenez bénévole ou faites un don. 
                    Ensemble, nous créons des histoires qui inspirent.
                </p>
                <div class="cta-final__buttons">
                    <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--white">
                        Nous rejoindre
                    </a>
                    <a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="btn btn--outline-white">
                        Voir nos programmes
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_template_part( 'footer-accueil' ); ?>
