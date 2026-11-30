<?php
/**
 * Dettaglio servizio (modello Design Scuole, "servizio generico"): testata con argomenti e
 * "Stampa / Condividi", indice della pagina a sinistra e sezioni a destra.
 *
 * @package digital-italia
 */

get_header();

while ( have_posts() ) :
	the_post();
	$sc_id        = get_the_ID();
	$sc_bookable  = '1' === get_post_meta( $sc_id, '_swb_slots_enabled', true );
	$sc_strutture = scuola_servizio_strutture( $sc_id );
	$sc_tags      = get_the_tags() ?: array();
	$sc_phone     = dci_mod( 'site_contact_phone' );
	$sc_email     = dci_contact_email();
	$sc_has_body  = '' !== trim( get_the_content() );
	$sc_archive   = get_post_type_archive_link( 'servizio' );

	$sc_index = array();
	if ( $sc_has_body ) {
		$sc_index[] = array( __( 'Cos\'è', 'wp-digital-italia' ), 'cose' );
	}
	if ( $sc_bookable ) {
		$sc_index[] = array( __( 'Come si accede al servizio', 'wp-digital-italia' ), 'accesso' );
	}
	if ( $sc_strutture ) {
		$sc_index[] = array( __( 'Strutture di riferimento', 'wp-digital-italia' ), 'strutture' );
	}
	if ( $sc_phone || $sc_email ) {
		$sc_index[] = array( __( 'Contatti', 'wp-digital-italia' ), 'contatti' );
	}
	scuola_set_page_index( $sc_index );
	?>
	<main id="main-container" class="sc-service-page">
		<section class="sc-service-head">
			<div class="container">
				<div class="row g-4 align-items-center">
					<div class="col-lg-8">
						<div class="sc-service-head__main">
							<span class="sc-service-head__logo" aria-hidden="true">
								<svg viewBox="0 0 64 72" width="64" height="72"><path d="M32 3 6 12v26c0 14 11 25 26 31 15-6 26-17 26-31V12L32 3Z" fill="none" stroke="currentColor" stroke-width="2"/><path d="m32 22 4.200 8.500 9.400 1.400-6.800 6.600 1.600 9.300L32 43.400l-8.400 4.400 1.600-9.300-6.800-6.600 9.400-1.400L32 22Z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
							</span>
							<div>
								<p class="sc-service-head__kicker"><?php if ( $sc_archive ) : ?><a href="<?php echo esc_url( $sc_archive ); ?>"><?php esc_html_e( 'Servizi', 'wp-digital-italia' ); ?></a><?php else : esc_html_e( 'Servizi', 'wp-digital-italia' ); endif; ?></p>
								<h1><?php the_title(); ?></h1>
								<?php if ( has_excerpt() ) : ?><p class="sc-service-head__lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
							</div>
						</div>
					</div>
					<div class="col-lg-4">
						<p class="sc-printshare">
							<svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><circle cx="12" cy="5" r="1.6" fill="currentColor"/><circle cx="12" cy="12" r="1.6" fill="currentColor"/><circle cx="12" cy="19" r="1.6" fill="currentColor"/></svg>
							<a href="#" data-sc-print><?php esc_html_e( 'Stampa', 'wp-digital-italia' ); ?></a> /
							<button type="button" data-sc-share data-copied="<?php esc_attr_e( 'Link copiato', 'wp-digital-italia' ); ?>"><span><?php esc_html_e( 'Condividi', 'wp-digital-italia' ); ?></span></button>
						</p>
						<?php if ( $sc_tags ) : ?>
							<h2 class="sc-aside-title"><?php esc_html_e( 'Argomenti', 'wp-digital-italia' ); ?></h2>
							<ul class="sc-chips"><?php foreach ( $sc_tags as $sc_t ) : ?><li><a href="<?php echo esc_url( get_tag_link( $sc_t ) ); ?>"><?php echo esc_html( $sc_t->name ); ?></a></li><?php endforeach; ?></ul>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>

		<?php if ( ! $sc_bookable ) : ?>
			<p class="sc-service-note" role="status"><?php esc_html_e( 'Servizio consultabile online: la prenotazione non è prevista', 'wp-digital-italia' ); ?></p>
		<?php endif; ?>

		<div class="container sc-service-body">
			<div class="row">
				<div class="col-lg-3 order-lg-1"><?php get_sidebar(); ?></div>
				<div class="col-lg-8 offset-lg-1 order-lg-2">
					<?php if ( $sc_has_body ) : ?>
						<section id="cose" class="sc-detail-section">
							<h2><?php esc_html_e( 'Cos\'è', 'wp-digital-italia' ); ?></h2>
							<div class="sc-prose"><?php the_content(); ?></div>
						</section>
					<?php endif; ?>

					<?php if ( $sc_bookable ) : ?>
						<section id="accesso" class="sc-detail-section">
							<h2><?php esc_html_e( 'Come si accede al servizio', 'wp-digital-italia' ); ?></h2>
							<p class="sc-prose"><?php esc_html_e( 'Il servizio si prenota online scegliendo giorno e orario disponibili.', 'wp-digital-italia' ); ?></p>
							<a href="#" class="sc-btn sc-btn--accent swb-booking-button" data-post-id="<?php echo esc_attr( $sc_id ); ?>"><?php esc_html_e( 'Prenota online', 'wp-digital-italia' ); ?></a>
						</section>
					<?php endif; ?>

					<?php if ( $sc_strutture ) : ?>
						<section id="strutture" class="sc-detail-section">
							<h2><?php esc_html_e( 'Strutture di riferimento', 'wp-digital-italia' ); ?></h2>
							<div class="row g-4">
								<?php foreach ( $sc_strutture as $sc_d ) : ?>
									<div class="col-md-6">
										<a class="sc-service" href="<?php echo esc_url( get_permalink( $sc_d ) ); ?>">
											<strong><?php echo esc_html( get_the_title( $sc_d ) ); ?></strong>
											<span><?php echo esc_html( get_post_meta( $sc_d->ID, '_dci_dipartimento_indirizzo', true ) ); ?></span>
										</a>
									</div>
								<?php endforeach; ?>
							</div>
						</section>
					<?php endif; ?>

					<?php if ( $sc_phone || $sc_email ) : ?>
						<section id="contatti" class="sc-detail-section">
							<h2><?php esc_html_e( 'Contatti', 'wp-digital-italia' ); ?></h2>
							<dl class="sc-contacts">
								<?php if ( $sc_phone ) : ?><dt><?php esc_html_e( 'Telefono', 'wp-digital-italia' ); ?></dt><dd><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $sc_phone ) ); ?>"><?php echo esc_html( $sc_phone ); ?></a></dd><?php endif; ?>
								<?php if ( $sc_email ) : ?><dt><?php esc_html_e( 'Email', 'wp-digital-italia' ); ?></dt><dd><a href="mailto:<?php echo esc_attr( $sc_email ); ?>"><?php echo esc_html( $sc_email ); ?></a></dd><?php endif; ?>
							</dl>
						</section>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</main>
	<?php
endwhile;

get_footer();
