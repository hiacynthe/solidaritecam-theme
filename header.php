<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="site-header" role="banner" itemscope itemtype="https://schema.org/WPHeader">

    <div class="header__inner container">

        <!-- ============================================================
             LOGO / NOM DU SITE
        ============================================================ -->
        <div class="header__brand">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="header__logo-link" rel="home" aria-label="<?php bloginfo( 'name' ); ?> — Retour à l'accueil">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <span class="header__logo-text">
                        <?php bloginfo( 'name' ); ?>
                    </span>
                <?php endif; ?>
            </a>
        </div>

        <!-- ============================================================
             NAVIGATION PRINCIPALE
        ============================================================ -->
        <nav class="header__nav" id="site-navigation" aria-label="Navigation principale" itemscope itemtype="https://schema.org/SiteNavigationElement">

            <?php
            wp_nav_menu( array(
                'theme_location' => 'menu-principal',
                'menu_class'     => 'header__menu',
                'container'      => false,
                'fallback_cb'    => false,
                'items_wrap'     => '<ul id="%1$s" class="%2$s" role="list">%3$s</ul>',
                'depth'          => 2,
            ) );
            ?>

        </nav>

        <!-- ============================================================
             BOUTON CTA — "Nous rejoindre"
        ============================================================ -->
        <div class="header__cta">
            <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--primary header__cta-btn">
                Nous rejoindre
            </a>
        </div>

        <!-- ============================================================
             BOUTON MENU MOBILE (hamburger)
        ============================================================ -->
        <button
            class="header__burger"
            id="menu-toggle"
            aria-controls="site-navigation"
            aria-expanded="false"
            aria-label="Ouvrir le menu"
        >
            <span class="header__burger-bar"></span>
            <span class="header__burger-bar"></span>
            <span class="header__burger-bar"></span>
        </button>

    </div><!-- /.header__inner -->

</header><!-- /.site-header -->

<!-- Script menu mobile -->
<script>
(function () {
    'use strict';

    var btn    = document.getElementById('menu-toggle');
    var nav    = document.getElementById('site-navigation');
    var header = document.getElementById('site-header');

    if ( ! btn || ! nav ) return;

    // Toggle menu mobile
    btn.addEventListener('click', function () {
        var isOpen = nav.classList.toggle('is-open');
        btn.classList.toggle('is-open', isOpen);
        btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        btn.setAttribute('aria-label', isOpen ? 'Fermer le menu' : 'Ouvrir le menu');
        document.body.style.overflow = isOpen ? 'hidden' : '';
    });

    // Fermer le menu au clic sur un lien
    nav.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            nav.classList.remove('is-open');
            btn.classList.remove('is-open');
            btn.setAttribute('aria-expanded', 'false');
            btn.setAttribute('aria-label', 'Ouvrir le menu');
            document.body.style.overflow = '';
        });
    });

    // Header sticky avec ombre au scroll
    window.addEventListener('scroll', function () {
        if ( window.scrollY > 50 ) {
            header.classList.add('is-scrolled');
        } else {
            header.classList.remove('is-scrolled');
        }
    }, { passive: true });

    // Fermer menu si clic en dehors
    document.addEventListener('click', function (e) {
        if ( nav.classList.contains('is-open') &&
             ! nav.contains(e.target) &&
             ! btn.contains(e.target) ) {
            nav.classList.remove('is-open');
            btn.classList.remove('is-open');
            btn.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        }
    });
}());
</script>
