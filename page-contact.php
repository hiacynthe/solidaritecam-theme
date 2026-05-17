<?php
/**
 * Template de la page Contact — Association / ONG
 * Slug WordPress : contact
 * Fichier : page-contact.php
 */

get_header();
?>

<link rel="stylesheet" href="<?php echo esc_url( get_stylesheet_directory_uri() . '/home-style.css' ); ?>">

<main id="main-content">

    <!-- ============================================================
         HERO PAGE — Bannière Contact
    ============================================================ -->
    <section class="page-hero" aria-label="Contactez-nous">
        <div class="page-hero__content">
            <span class="section-tag">On est là pour vous</span>
            <h1 class="page-hero__title">Contactez-nous</h1>
            <p class="page-hero__subtitle">
                Une question, un projet ou envie de nous rejoindre ? 
                Notre équipe vous répond dans les 48h.
            </p>
        </div>
    </section>

    <!-- ============================================================
         SECTION 1 — Formulaire + Coordonnées
    ============================================================ -->
    <section class="contact-section" aria-labelledby="contact-title">
        <div class="container">
            <div class="contact__grid">

                <!-- Colonne gauche : Coordonnées -->
                <div class="contact__info">
                    <h2 id="contact-title" class="contact__info-title">Nos coordonnées</h2>
                    <p class="contact__info-text">
                        Rendez-nous visite, appelez-nous ou écrivez-nous. 
                        Nous sommes disponibles du lundi au vendredi, de 8h à 17h.
                    </p>

                    <div class="contact-info-list">

                        <div class="contact-info-item">
                            <div class="contact-info-item__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                            </div>
                            <div class="contact-info-item__content">
                                <h3 class="contact-info-item__label">Adresse</h3>
                                <address class="contact-info-item__value">
                                    123 Rue de la Solidarité<br>
                                    Quartier Bastos, Yaoundé<br>
                                    Cameroun
                                </address>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-info-item__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81a19.79 19.79 0 01-3.07-8.68A2 2 0 012 .99h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 8.87a16 16 0 006.06 6.06l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/>
                                </svg>
                            </div>
                            <div class="contact-info-item__content">
                                <h3 class="contact-info-item__label">Téléphone</h3>
                                <a href="tel:+237600000000" class="contact-info-item__value contact-info-item__link">
                                    +237 600 000 000
                                </a>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-info-item__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                    <polyline points="22,6 12,13 2,6"/>
                                </svg>
                            </div>
                            <div class="contact-info-item__content">
                                <h3 class="contact-info-item__label">Email</h3>
                                <a href="mailto:contact@solidaritecam.org" class="contact-info-item__value contact-info-item__link">
                                    contact@solidaritecam.org
                                </a>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-info-item__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                            </div>
                            <div class="contact-info-item__content">
                                <h3 class="contact-info-item__label">Horaires</h3>
                                <p class="contact-info-item__value">
                                    Lun – Ven : 8h00 – 17h00<br>
                                    Samedi : 9h00 – 13h00
                                </p>
                            </div>
                        </div>

                    </div><!-- /.contact-info-list -->

                    <!-- Réseaux sociaux -->
                    <div class="contact__social">
                        <h3 class="contact__social-title">Suivez-nous</h3>
                        <div class="footer__social">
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

                </div><!-- /.contact__info -->

                <!-- Colonne droite : Formulaire de contact -->
                <div class="contact__form-wrapper">
                    <h2 class="contact__form-title">Envoyez-nous un message</h2>
                    <p class="contact__form-subtitle">
                        Remplissez le formulaire ci-dessous et nous vous répondrons sous 48h.
                    </p>

                    <?php
                    // Vérification si le plugin Contact Form 7 est actif
                    if ( function_exists( 'wpcf7' ) ) :
                        // Remplace "123" par l'ID de ton formulaire CF7
                        echo do_shortcode( '[contact-form-7 id="123" title="Formulaire de contact"]' );
                    else :
                    ?>
                    <!-- Formulaire HTML de secours si CF7 non installé -->
                    <form class="contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="POST" novalidate>
                        <?php wp_nonce_field( 'contact_form_nonce', 'contact_nonce' ); ?>
                        <input type="hidden" name="action" value="handle_contact_form">

                        <div class="contact-form__row">
                            <div class="contact-form__group">
                                <label for="contact-nom" class="contact-form__label">
                                    Nom complet <span aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="contact-nom"
                                    name="nom"
                                    class="contact-form__input"
                                    placeholder="Ex : Jean Dupont"
                                    required
                                    autocomplete="name"
                                />
                            </div>
                            <div class="contact-form__group">
                                <label for="contact-email" class="contact-form__label">
                                    Adresse email <span aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="email"
                                    id="contact-email"
                                    name="email"
                                    class="contact-form__input"
                                    placeholder="Ex : jean@email.com"
                                    required
                                    autocomplete="email"
                                />
                            </div>
                        </div>

                        <div class="contact-form__group">
                            <label for="contact-telephone" class="contact-form__label">
                                Téléphone
                            </label>
                            <input
                                type="tel"
                                id="contact-telephone"
                                name="telephone"
                                class="contact-form__input"
                                placeholder="Ex : +237 600 000 000"
                                autocomplete="tel"
                            />
                        </div>

                        <div class="contact-form__group">
                            <label for="contact-sujet" class="contact-form__label">
                                Sujet <span aria-hidden="true">*</span>
                            </label>
                            <select id="contact-sujet" name="sujet" class="contact-form__input contact-form__select" required>
                                <option value="" disabled selected>Sélectionnez un sujet</option>
                                <option value="benevole">Devenir bénévole</option>
                                <option value="don">Faire un don</option>
                                <option value="partenariat">Partenariat</option>
                                <option value="programme">Intégrer un programme</option>
                                <option value="autre">Autre demande</option>
                            </select>
                        </div>

                        <div class="contact-form__group">
                            <label for="contact-message" class="contact-form__label">
                                Message <span aria-hidden="true">*</span>
                            </label>
                            <textarea
                                id="contact-message"
                                name="message"
                                class="contact-form__input contact-form__textarea"
                                placeholder="Décrivez votre demande en quelques lignes..."
                                rows="6"
                                required
                            ></textarea>
                        </div>

                        <div class="contact-form__group contact-form__group--checkbox">
                            <label class="contact-form__checkbox-label">
                                <input type="checkbox" name="rgpd" required />
                                <span>
                                    J'accepte que mes données soient utilisées pour traiter 
                                    ma demande conformément à notre 
                                    <a href="#" target="_blank" rel="noopener">politique de confidentialité</a>.
                                </span>
                            </label>
                        </div>

                        <button type="submit" class="btn btn--primary contact-form__submit">
                            Envoyer le message
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <line x1="22" y1="2" x2="11" y2="13"/>
                                <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                            </svg>
                        </button>

                    </form>
                    <?php endif; ?>

                </div><!-- /.contact__form-wrapper -->

            </div><!-- /.contact__grid -->
        </div>
    </section>

    <!-- ============================================================
         SECTION 2 — FAQ rapide
    ============================================================ -->
    <section class="faq" aria-labelledby="faq-title">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Questions fréquentes</span>
                <h2 id="faq-title" class="section-title">On répond à vos questions</h2>
            </div>
            <div class="faq__grid">

                <details class="faq-item">
                    <summary class="faq-item__question">
                        Comment devenir bénévole ?
                        <span class="faq-item__icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="faq-item__answer">
                        <p>
                            Il vous suffit de remplir le formulaire de contact en sélectionnant 
                            "Devenir bénévole". Notre responsable bénévolat vous contactera 
                            sous 48h pour un entretien de découverte et vous orienter vers 
                            les missions qui correspondent à vos compétences et disponibilités.
                        </p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary class="faq-item__question">
                        Comment faire un don ?
                        <span class="faq-item__icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="faq-item__answer">
                        <p>
                            Vous pouvez nous faire un don par virement bancaire, mobile money 
                            (MTN ou Orange Money) ou en espèces directement à notre bureau. 
                            Contactez-nous pour obtenir nos coordonnées bancaires. 
                            Un reçu fiscal vous sera délivré sur demande.
                        </p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary class="faq-item__question">
                        Comment bénéficier de vos programmes ?
                        <span class="faq-item__icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="faq-item__answer">
                        <p>
                            Remplissez le formulaire de contact en sélectionnant 
                            "Intégrer un programme". Nos équipes évalueront votre situation 
                            et vous proposeront le programme le plus adapté à vos besoins. 
                            Tous nos programmes sont gratuits pour les bénéficiaires.
                        </p>
                    </div>
                </details>

                <details class="faq-item">
                    <summary class="faq-item__question">
                        Peut-on visiter vos projets sur le terrain ?
                        <span class="faq-item__icon" aria-hidden="true">+</span>
                    </summary>
                    <div class="faq-item__answer">
                        <p>
                            Oui, nous organisons régulièrement des visites terrain pour 
                            les partenaires, donateurs et journalistes. Contactez-nous 
                            pour planifier une visite et découvrir concrètement l'impact 
                            de nos actions sur les communautés.
                        </p>
                    </div>
                </details>

            </div><!-- /.faq__grid -->
        </div>
    </section>

    <!-- ============================================================
         SECTION 3 — CTA Final
    ============================================================ -->
    <section class="cta-final" aria-labelledby="cta-contact-title">
        <div class="container">
            <div class="cta-final__content">
                <h2 id="cta-contact-title" class="cta-final__title">
                    Ensemble, faisons la différence
                </h2>
                <p class="cta-final__text">
                    Chaque action compte. Rejoignez notre communauté de bénévoles 
                    et partenaires engagés pour un Cameroun plus solidaire.
                </p>
                <div class="cta-final__buttons">
                    <a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="btn btn--white">
                        Voir nos programmes
                    </a>
                    <a href="<?php echo esc_url( home_url( '/temoignages' ) ); ?>" class="btn btn--outline-white">
                        Lire les témoignages
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_template_part( 'footer-accueil' ); ?>
