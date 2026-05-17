<?php
/*
 * Template Name: Accueil Personnalisé
 * Template Post Type: page
 *
 * Page d'accueil personnalisée pour une Association / ONG
 * Bonnes pratiques : échappement des données, HTML sémantique, SEO
 * par @hiacynthe temgouahiacynthe@gmail.com
 */

get_header();
?>

<!-- Lien vers la feuille de style personnalisée -->
<link rel="stylesheet" href="<?php echo esc_url( get_stylesheet_directory_uri() . '/home-style.css' ); ?>">

<main id="main-content">

    <!-- ============================================================
         SECTION 1 : HERO — Titre + Slogan + Bouton CTA
    ============================================================ -->
    <section class="hero" aria-label="Présentation de l'association">
        <div class="hero__overlay"></div>
        <div class="hero__content">
            <span class="hero__badge">Association à but non lucratif</span>
            <h1 class="hero__title">Semons l’Espoir</h1>
            <p class="hero__description">Créer des opportunités, protéger notre planète et renforcer la solidarité pour transformer des vies durablement.</p>
            <div class="hero__cta-group">
                <a href="#services" class="btn btn--primary">Découvrir nos actions</a>
                <a href="#contact" class="btn btn--outline">Nous rejoindre</a>
            </div>
        </div>
        <div class="hero__scroll-indicator" aria-hidden="true">
            <span></span>
        </div>
    </section>

    <!-- ============================================================
         SECTION 2 : SERVICES — 3 blocs d'actions / missions
    ============================================================ -->
    <section id="services" class="services" aria-labelledby="services-title">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Ce que nous faisons</span>
                <h2 id="services-title" class="section-title">Nos missions</h2>
                <p class="section-subtitle">
                    Ensemble, nous agissons pour un monde plus juste, solidaire et durable.
                </p>
            </div>

            <div class="services__grid">

                <!-- Service 1 -->
                <article class="service-card service-card--1">
                    <div class="service-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M12 21.593c-5.63-5.539-11-10.297-11-14.402C1 3.335 4.12 1 7 1c1.987 0 3.982.875 5 3 1.018-2.125 3.013-3 5-3 2.88 0 6 2.335 6 6.191 0 4.105-5.37 8.863-11 14.402z"/>
                        </svg>
                    </div>
                    <h3 class="service-card__title">Solidarité & Entraide</h3>
                    <p class="service-card__text">
                        Nous accompagnons les personnes vulnérables en leur offrant soutien, 
                        ressources et un réseau humain bienveillant au quotidien.
                    </p>
                    <a href="#" class="service-card__link">En savoir plus →</a>
                </article>

                <!-- Service 2 -->
                <article class="service-card service-card--2">
                    <div class="service-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                        </svg>
                    </div>
                    <h3 class="service-card__title">Éducation & Formation</h3>
                    <p class="service-card__text">
                        Des programmes de formation accessibles à tous pour développer 
                        les compétences et favoriser l'autonomie de chaque individu.
                    </p>
                    <a href="#" class="service-card__link">En savoir plus →</a>
                </article>

                <!-- Service 3 -->
                <article class="service-card service-card--3">
                    <div class="service-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 8v4l3 3"/>
                        </svg>
                    </div>
                    <h3 class="service-card__title">Environnement & Avenir</h3>
                    <p class="service-card__text">
                        Initiatives écologiques locales pour protéger notre environnement 
                        et construire un avenir durable pour les générations futures.
                    </p>
                    <a href="#" class="service-card__link">En savoir plus →</a>
                </article>

            </div><!-- /.services__grid -->
        </div><!-- /.container -->
    </section>

    <!-- ============================================================
         SECTION 3 : CHIFFRES CLÉS (bonus visuel)
    ============================================================ -->
    <section class="stats" aria-label="Chiffres clés de l'association">
        <div class="container">
            <div class="stats__grid">
                <div class="stat-item">
                    <span class="stat-item__number" data-target="1200">0</span>
                    <span class="stat-item__label">Bénéficiaires aidés</span>
                </div>
                <div class="stat-item">
                    <span class="stat-item__number" data-target="85">0</span>
                    <span class="stat-item__label">Bénévoles actifs</span>
                </div>
                <div class="stat-item">
                    <span class="stat-item__number" data-target="12">0</span>
                    <span class="stat-item__label">Années d'engagement</span>
                </div>
                <div class="stat-item">
                    <span class="stat-item__number" data-target="30">0</span>
                    <span class="stat-item__label">Projets réalisés</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================================
         SECTION 4 : ARTICLES RÉCENTS — WP_Query
    ============================================================ -->
    <section id="articles" class="articles" aria-labelledby="articles-title">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Restez informés</span>
                <h2 id="articles-title" class="section-title">Actualités récentes</h2>
                <p class="section-subtitle">
                    Suivez nos dernières actions, événements et nouvelles du terrain.
                </p>
            </div>

            <div class="articles__grid">
                <?php
                // Requête WP_Query pour les 3 derniers articles
                $args  = array(
                    'posts_per_page' => 3,
                    'post_status'    => 'publish',
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                );
                $query = new WP_Query( $args );

                if ( $query->have_posts() ) :
                    while ( $query->have_posts() ) :
                        $query->the_post();
                        ?>
                        <article class="article-card" itemscope itemtype="https://schema.org/Article">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <div class="article-card__thumbnail">
                                    <?php the_post_thumbnail( 'medium', array( 'loading' => 'lazy', 'alt' => esc_attr( get_the_title() ) ) ); ?>
                                </div>
                            <?php else : ?>
                                <div class="article-card__thumbnail article-card__thumbnail--placeholder" aria-hidden="true"></div>
                            <?php endif; ?>

                            <div class="article-card__body">
                                <time class="article-card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>" itemprop="datePublished">
                                    <?php echo esc_html( get_the_date() ); ?>
                                </time>
                                <h3 class="article-card__title" itemprop="headline">
                                    <a href="<?php the_permalink(); ?>" itemprop="url">
                                        <?php the_title(); ?>
                                    </a>
                                </h3>
                                <p class="article-card__excerpt" itemprop="description">
                                    <?php echo wp_trim_words( get_the_excerpt(), 20, '…' ); ?>
                                </p>
                                <a href="<?php the_permalink(); ?>" class="article-card__link" aria-label="<?php echo esc_attr( 'Lire : ' . get_the_title() ); ?>">
                                    Lire l'article →
                                </a>
                            </div>
                        </article>
                        <?php
                    endwhile;
                    wp_reset_postdata(); // Bonne pratique : réinitialiser la requête
                else :
                    ?>
                    <p class="articles__empty">Aucun article publié pour le moment. Revenez bientôt !</p>
                    <?php
                endif;
                ?>
            </div><!-- /.articles__grid -->

            <div class="articles__more">
                <a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="btn btn--primary">
                    Voir toutes les actualités
                </a>
            </div>
        </div><!-- /.container -->
    </section>

    <!-- ============================================================
         SECTION 5 : APPEL À L'ACTION FINAL (CTA)
    ============================================================ -->
    <section id="contact" class="cta-final" aria-labelledby="cta-title">
        <div class="container">
            <div class="cta-final__content">
                <h2 id="cta-title" class="cta-final__title">
                    Rejoignez notre mouvement
                </h2>
                <p class="cta-final__text">
                    Chaque geste compte. En devenant bénévole, donateur ou partenaire, 
                    vous contribuez à changer des vies et à bâtir une société plus solidaire.
                </p>
                <div class="cta-final__buttons">
                    <a href="#" class="btn btn--white">Devenir bénévole</a>
                    <a href="#" class="btn btn--outline-white">Faire un don</a>
                </div>
            </div>
        </div>
    </section>

</main><!-- /#main-content -->

<!-- Animation compteur JS (léger, vanilla JS) — Bonus -->
<script>
(function () {
    'use strict';

    function animateCounter(el) {
        var target = parseInt(el.getAttribute('data-target'), 10);
        var duration = 1800;
        var step = target / (duration / 16);
        var current = 0;

        var timer = setInterval(function () {
            current += step;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            el.textContent = Math.floor(current).toLocaleString('fr-FR');
        }, 16);
    }

    // Intersection Observer pour déclencher au scroll
    var counters = document.querySelectorAll('.stat-item__number');
    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(function (counter) {
            observer.observe(counter);
        });
    } else {
        // Fallback navigateurs anciens
        counters.forEach(function (counter) {
            counter.textContent = parseInt(counter.getAttribute('data-target'), 10).toLocaleString('fr-FR');
        });
    }
}());
</script>

<?php get_template_part('footer-accueil'); ?>
