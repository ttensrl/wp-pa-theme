<?php
/**
 * Footer del profilo Musei: scheda di valutazione e footer a colonne su fondo slate.
 *
 * @package digital-italia
 */
$address = dci_mod( 'site_contact_address' );
$phone   = dci_mod( 'site_contact_phone' );
$vat     = dci_mod( 'site_contact_vat' );

/* Helper per trovare page per slug - definizione locale */
if ( ! function_exists( 'mu_find_page_permalink' ) ) {
	function mu_find_page_permalink( $slug ) {
		$page = get_page_by_path( $slug );
		return $page ? get_permalink( $page ) : '';
	}
}

/* Helper per trovare CPT archive */
if ( ! function_exists( 'mu_cpt_archive_link' ) ) {
	function mu_cpt_archive_link( $post_type ) {
		$link = get_post_type_archive_link( $post_type );
		return $link ?: '#';
	}
}

$cols = apply_filters( 'musei_footer_columns', array(
	__( 'Menù principale', 'wp-digital-italia-musei' ) => array(
		array( __( 'Organizza la visita', 'wp-digital-italia-musei' ), mu_find_page_permalink( 'organizza-la-visita' ) ?: home_url( '/organizza-la-visita/' ) ),
		array( __( 'Biglietti', 'wp-digital-italia-musei' ), mu_find_page_permalink( 'biglietti' ) ?: home_url( '/biglietti/' ) ),
		array( __( 'Le sedi', 'wp-digital-italia-musei' ), mu_cpt_archive_link( 'sede' ) ),
		array( __( 'Le opere', 'wp-digital-italia-musei' ), mu_cpt_archive_link( 'opera' ) ),
		array( __( 'Mostre ed eventi', 'wp-digital-italia-musei' ), mu_cpt_archive_link( 'mostra' ) ),
	),
	__( 'Informazioni', 'wp-digital-italia-musei' ) => array(
		array( __( 'Il museo', 'wp-digital-italia-musei' ), mu_find_page_permalink( 'il-museo' ) ?: home_url( '/il-museo/' ) ),
		array( __( 'Educazione e ricerca', 'wp-digital-italia-musei' ), mu_find_page_permalink( 'educazione-e-ricerca' ) ?: home_url( '/educazione-e-ricerca/' ) ),
		array( __( 'Contatti', 'wp-digital-italia-musei' ), mu_find_page_permalink( 'contatti-musei' ) ?: home_url( '/contatti-musei/' ) ),
		array( __( 'Privacy', 'wp-digital-italia-musei' ), mu_find_page_permalink( 'privacy' ) ?: home_url( '/privacy/' ) ),
		array( __( 'Accessibilità', 'wp-digital-italia-musei' ), mu_find_page_permalink( 'accessibilita' ) ?: home_url( '/accessibilita/' ) ),
		array( __( 'Note legali', 'wp-digital-italia-musei' ), mu_find_page_permalink( 'note-legali' ) ?: home_url( '/note-legali/' ) ),
	),
	__( 'Supporto', 'wp-digital-italia-musei' ) => array(
		array( __( 'Supporta il museo', 'wp-digital-italia-musei' ), mu_find_page_permalink( 'supporta' ) ?: home_url( '/supporta/' ) ),
	),
) );

/* Support URL filter */
$support_url = apply_filters( 'musei_support_url', mu_find_page_permalink( 'supporta' ) ?: home_url( '/supporta/' ) );
$footer_links = array(
	array( 'label' => __( 'Privacy & cookie policy', 'wp-digital-italia-musei' ), 'url' => mu_find_page_permalink( 'privacy' ) ?: '#' ),
	array( 'label' => __( 'Dichiarazione di accessibilità', 'wp-digital-italia-musei' ), 'url' => mu_find_page_permalink( 'accessibilita' ) ?: '#' ),
	array( 'label' => __( 'Note legali', 'wp-digital-italia-musei' ), 'url' => mu_find_page_permalink( 'note-legali' ) ?: '#' ),
	array( 'label' => __( 'Carta dei servizi', 'wp-digital-italia-musei' ), 'url' => home_url( '/carta-dei-servizi/' ) ),
	array( 'label' => __( 'Mappa del sito', 'wp-digital-italia-musei' ), 'url' => home_url( '/' ) ),
);
$bottom = dci_footer_utility_links() ?: $footer_links;
?>
<section class="mu-rating" aria-labelledby="mu-rating-title">
	<div class="container">
		<h2 id="mu-rating-title"><?php esc_html_e( 'Quanto sono chiare le informazioni su questa pagina?', 'wp-digital-italia-musei' ); ?></h2>
		<ul class="mu-rating__stars">
			<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
				<li><button type="button" aria-label="<?php echo esc_attr( sprintf( _n( '%d stella su 5', '%d stelle su 5', $i, 'wp-digital-italia-musei' ), $i ) ); ?>"><span aria-hidden="true">&#9733;</span></button></li>
			<?php endfor; ?>
		</ul>
	</div>
</section>

<footer class="it-footer mu-footer">
	<div class="container">
		<div class="mu-footer__brand">
			<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/museo.svg' ); ?>" alt="" width="40" height="36" class="mu-footer__logo">
			<span><?php bloginfo( 'name' ); ?></span>
		</div>

		<div class="row g-4 mu-footer__cols">
			<?php foreach ( $cols as $title => $links ) : ?>
				<div class="col-md-4">
					<h2 class="mu-footer__title"><?php echo esc_html( $title ); ?></h2>
					<ul class="mu-footer__list">
						<?php foreach ( $links as [ $label, $url ] ) : ?>
							<li><a href="<?php echo esc_url( $url ?: '#' ); ?>"><?php echo esc_html( $label ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
			<div class="col-md-4">
				<h2 class="mu-footer__title"><?php esc_html_e( 'Contatti dell\'ente', 'wp-digital-italia-musei' ); ?></h2>
				<ul class="mu-footer__list mu-footer__list--plain">
					<?php if ( $address ) : ?><li><?php echo esc_html( $address ); ?></li><?php endif; ?>
					<?php if ( $phone ) : ?><li><?php echo esc_html( sprintf( /* translators: %s: numero */ __( 'Centralino %s', 'wp-digital-italia-musei' ), $phone ) ); ?></li><?php endif; ?>
					<?php if ( $vat ) : ?><li><?php echo esc_html( sprintf( /* translators: %s: partita IVA */ __( 'P.IVA %s', 'wp-digital-italia-musei' ), $vat ) ); ?></li><?php endif; ?>
					<li><a href="<?php echo esc_url( home_url( '/contatti-musei/' ) ); ?>"><?php esc_html_e( 'Feedback e segnalazioni', 'wp-digital-italia-musei' ); ?></a></li>
					<li><a href="<?php echo esc_url( apply_filters( 'musei_support_url', '#' ) ); ?>"><?php esc_html_e( 'Supporta', 'wp-digital-italia-musei' ); ?></a></li>
				</ul>
			</div>
			<div class="col-md-4">
				<h2 class="mu-footer__title"><?php esc_html_e( 'Seguici su', 'wp-digital-italia-musei' ); ?></h2>
				<?php dci_render_socials( array( 'label' => '', 'class' => 'mu-footer__socials', 'icon_class' => 'icon icon-white' ) ); ?>
			</div>
		</div>

		<ul class="mu-footer__bottom">
			<?php foreach ( $bottom as $link ) : ?>
				<li><a href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['label'] ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</footer>