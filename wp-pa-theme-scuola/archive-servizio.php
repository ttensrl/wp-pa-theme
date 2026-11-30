<?php
/**
 * Lista dei servizi (modello Design Scuole): hero viola e card con icona.
 *
 * @package digital-italia
 */

get_header();

$sc_servizi = get_posts( array( 'post_type' => 'servizio', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ) );
$sc_school  = trim( ( dci_brand_parts()['prefix'] ? dci_brand_parts()['prefix'] . ' ' : '' ) . dci_brand_parts()['name'] );
?>
<main id="main-container" class="sc-list">
	<?php
	get_template_part( 'template-parts/list/hero', null, array(
		'title' => __( 'Servizi', 'wp-digital-italia' ),
		/* translators: %s: nome dell'istituto */
		'lead'  => sprintf( __( 'I servizi offerti da %s dedicati a tutti i genitori, studenti, personale ATA e docenti', 'wp-digital-italia' ), $sc_school ),
	) );
	?>
	<section class="sc-section" aria-labelledby="sc-serv-title">
		<div class="container">
			<h2 id="sc-serv-title" class="sc-h2"><?php esc_html_e( 'Tutti i servizi', 'wp-digital-italia' ); ?></h2>
			<?php if ( $sc_servizi ) : ?>
				<div class="row g-4">
					<?php foreach ( $sc_servizi as $sc_s ) : ?>
						<div class="col-md-6 col-lg-4">
							<a class="sc-service sc-service--icon" href="<?php echo esc_url( get_permalink( $sc_s ) ); ?>">
								<svg viewBox="0 0 32 32" width="32" height="32" aria-hidden="true"><path d="M14 8H5v16h9M12 16h15M22 11l5 5-5 5" fill="none" stroke="currentColor" stroke-width="2"/></svg>
								<span>
									<strong><?php echo esc_html( get_the_title( $sc_s ) ); ?></strong>
									<span><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $sc_s->post_content ), 16 ) ); ?></span>
								</span>
							</a>
						</div>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<p><?php esc_html_e( 'Nessun servizio disponibile.', 'wp-digital-italia' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
