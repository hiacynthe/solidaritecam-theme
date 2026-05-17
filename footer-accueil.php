<?php
/**
 * Footer personnalisé — Page d'accueil Association / ONG
 * Bonnes pratiques : échappement des données, HTML sémantique, SEO
 * par @hiacynthe temgouahiacynthe@gmail.com
 */
?>

<footer class="footer" role="contentinfo" itemscope itemtype="https://schema.org/Organization">

    <!-- ============================================================
         FOOTER TOP — 4 colonnes d'informations
    ============================================================ -->
    <div class="footer__top">
        <div class="container">
            <div class="footer__grid">

                <!-- Colonne 1 : Identité de l'association -->
                <div class="footer__col footer__col--brand">
                    <h3 class="footer__brand" itemprop="name">
                        <!-- <?php bloginfo( 'name' ); ?> -->
                    </h3>
                    <p class="footer__tagline" itemprop="description">
                        <!-- <?php bloginfo( 'description' ); ?> -->
                    </p>
                    <p class="footer__about">
                        Ensemble, nous construisons un monde plus solidaire, 
                        juste et durable pour les générations futures.
                    </p>
                    <!-- Réseaux sociaux -->
                    <div class="footer__social" aria-label="Réseaux sociaux">
                        <a href="#" class="footer__social-link" aria-label="Facebook" rel="noopener noreferrer">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>
                            </svg>
                        </a>
                        <a href="#" class="footer__social-link" aria-label="Twitter / X" rel="noopener noreferrer">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/>
                            </svg>
                        </a>
                        <a href="#" class="footer__social-link" aria-label="Instagram" rel="noopener noreferrer">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                                <circle cx="12" cy="12" r="4"/>
                                <circle cx="17.5" cy="6.5" r="0.5" fill="currentColor"/>
                            </svg>
                        </a>
                        <a href="#" class="footer__social-link" aria-label="LinkedIn" rel="noopener noreferrer">
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/>
                                <circle cx="4" cy="4" r="2"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Colonne 2 : Navigation rapide -->
                <div class="footer__col">
                    <h4 class="footer__col-title">Navigation</h4>
                    <ul class="footer__nav" role="list">
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/#services' ) ); ?>">Nos missions</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/#articles' ) ); ?>">Actualités</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Nous rejoindre</a></li>
                        <?php
                        // Lien vers la page des articles si définie
                        $page_blog = get_option( 'page_for_posts' );
                        if ( $page_blog ) :
                        ?>
                        <li>
                            <a href="<?php echo esc_url( get_permalink( $page_blog ) ); ?>">
                                Tous les articles
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Colonne 3 : Nos actions -->
                <div class="footer__col">
                    <h4 class="footer__col-title">Nos actions</h4>
                    <ul class="footer__nav" role="list">
                        <li><a href="#">Solidarité & Entraide</a></li>
                        <li><a href="#">Éducation & Formation</a></li>
                        <li><a href="#">Environnement & Avenir</a></li>
                        <li><a href="#">Faire un don</a></li>
                        <li><a href="#">Devenir bénévole</a></li>
                    </ul>
                </div>

                <!-- Colonne 4 : Contact -->
                <div class="footer__col">
                    <h4 class="footer__col-title">Contact</h4>
                    <address class="footer__contact" itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
                        <div class="footer__contact-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            <span itemprop="streetAddress">123 Rue de la Solidarité<br>Yaoundé, Cameroun</span>
                        </div>
                        <div class="footer__contact-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81a19.79 19.79 0 01-3.07-8.68A2 2 0 012 .99h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 8.87a16 16 0 006.06 6.06l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/>
                            </svg>
                            <a href="tel:+237600000000" itemprop="telephone">+237 600 000 000</a>
                        </div>
                        <div class="footer__contact-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                            <a href="mailto:contact@monasso.org" itemprop="email">contact@monasso.org</a>
                        </div>
                    </address>
                </div>

            </div><!-- /.footer__grid -->
        </div><!-- /.container -->
    </div><!-- /.footer__top -->

    <!-- ============================================================
         FOOTER BOTTOM — Copyright + mentions légales
    ============================================================ -->
    <div class="footer__bottom">
        <div class="container">
            <div class="footer__bottom-inner">
                <p class="footer__copyright">
                    &copy; <?php echo esc_html( date( 'Y' ) ); ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <?php bloginfo( 'name' ); ?>
                    </a>
                    — Tous droits réservés.
                </p>
                <nav class="footer__legal" aria-label="Mentions légales">
                    <a href="#">Mentions légales</a>
                    <span aria-hidden="true">·</span>
                    <a href="#">Politique de confidentialité</a>
                    <span aria-hidden="true">·</span>
                    <a href="#">Plan du site</a>
                </nav>
            </div>
        </div>
    </div><!-- /.footer__bottom -->

</footer><!-- /.footer -->

<?php wp_footer(); ?>
</body>
</html>
