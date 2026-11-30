<?php
/**
 * Footer del profilo Comune (modello Comuni di Designers Italia): valutazione della pagina,
 * "Contatta il comune" e footer scuro con colonne di link, contatti e social.
 *
 * @package digital-italia
 */
$cm_default = (int) get_option( 'default_category' );
$cm_news    = (int) get_option( 'page_for_posts' );
$cm_contacts = array_filter( array(
	array( 'help', __( 'Leggi le domande frequenti', 'wp-digital-italia' ), comune_page_url( 'faq' ) ),
	array( 'mail', __( 'Richiedi assistenza', 'wp-digital-italia' ), comune_page_url( 'contatti' ) ),
	array( 'phone', dci_mod( 'site_contact_phone' ) ? sprintf( /* translators: %s: numero */ __( 'Chiama il numero %s', 'wp-digital-italia' ), dci_mod( 'site_contact_phone' ) ) : '', dci_mod( 'site_contact_phone' ) ? 'tel:' . preg_replace( '/[^0-9+]/', '', dci_mod( 'site_contact_phone' ) ) : '' ),
	array( 'calendar', __( 'Prenota appuntamento', 'wp-digital-italia' ), comune_page_url( 'contatti' ) ),
), fn( $c ) => $c[1] && $c[2] );

$cm_address = dci_address_line( ' - ' );
$cm_phone   = dci_mod( 'site_contact_phone' );
$cm_pec     = dci_contact_pec();
$cm_email   = dci_contact_email();
$cm_vat     = dci_mod( 'site_contact_vat' );
$cm_servizi = get_posts( array( 'post_type' => 'servizio', 'numberposts' => 14, 'orderby' => 'title', 'order' => 'ASC' ) );
$cm_cats    = get_categories( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 4, 'hide_empty' => true, 'exclude' => array( $cm_default ) ) );

$cm_col = static function ( array $items ): array {
	return array_values( array_filter( $items, fn( $i ) => ! empty( $i[1] ) ) );
};
$cm_admin = $cm_col( array(
	array( __( 'Organigramma', 'wp-digital-italia' ), comune_page_url( 'organigramma' ) ),
	array( __( 'Strutture e uffici', 'wp-digital-italia' ), get_post_type_archive_link( 'dipartimento' ) ),
	array( __( 'Le persone', 'wp-digital-italia' ), get_post_type_archive_link( 'persona' ) ),
	array( __( 'Statuto e regolamenti', 'wp-digital-italia' ), comune_page_url( 'statuto-regolamenti' ) ),
	array( __( 'Amministrazione trasparente', 'wp-digital-italia' ), comune_page_url( 'amministrazione-trasparente' ) ),
	array( __( 'Albo pretorio', 'wp-digital-italia' ), comune_page_url( 'albo-pretorio' ) ),
) );
$cm_novita = $cm_col( array_merge(
	array( array( __( 'Notizie', 'wp-digital-italia' ), $cm_news ? get_permalink( $cm_news ) : '' ) ),
	array_map( fn( $c ) => array( $c->name, get_category_link( $c ) ), $cm_cats )
) );
$cm_vivere = $cm_col( array(
	array( __( 'Eventi e turismo', 'wp-digital-italia' ), comune_page_url( 'eventi-turismo' ) ),
	array( __( 'Come fare per', 'wp-digital-italia' ), comune_page_url( 'come-fare-per' ) ),
	array( __( 'Domande frequenti', 'wp-digital-italia' ), comune_page_url( 'faq' ) ),
) );
$cm_links = $cm_col( array(
	array( __( 'Leggi le FAQ', 'wp-digital-italia' ), comune_page_url( 'faq' ) ),
	array( __( 'Prenotazione appuntamento', 'wp-digital-italia' ), comune_page_url( 'contatti' ) ),
	array( __( 'Richiesta d\'assistenza', 'wp-digital-italia' ), comune_page_url( 'contatti' ) ),
	array( __( 'Amministrazione trasparente', 'wp-digital-italia' ), comune_page_url( 'amministrazione-trasparente' ) ),
	array( __( 'Informativa privacy', 'wp-digital-italia' ), comune_page_url( 'privacy' ) ),
	array( __( 'Note legali', 'wp-digital-italia' ), comune_page_url( 'note-legali' ) ),
	array( __( 'Dichiarazione di accessibilità', 'wp-digital-italia' ), comune_page_url( 'accessibilita' ) ),
) );
$cm_half = (int) ceil( count( $cm_servizi ) / 2 );
$cm_icons = array(
	'help'     => '<circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.500"/><path d="M9.500 9.500a2.500 2.500 0 1 1 3.500 2.300c-.7.400-1 .9-1 1.700M12 17v.5" fill="none" stroke="currentColor" stroke-width="1.500"/>',
	'mail'     => '<rect x="3" y="6" width="18" height="12" rx="1.500" fill="none" stroke="currentColor" stroke-width="1.500"/><path d="m3 7 9 6 9-6" fill="none" stroke="currentColor" stroke-width="1.500"/>',
	'phone'    => '<path d="M6 4h3l1.500 4-2 1.500a10 10 0 0 0 6 6l1.500-2 4 1.500v3a2 2 0 0 1-2 2A15 15 0 0 1 4 6a2 2 0 0 1 2-2z" fill="none" stroke="currentColor" stroke-width="1.500"/>',
	'calendar' => '<rect x="3.500" y="5" width="17" height="15" rx="1.500" fill="none" stroke="currentColor" stroke-width="1.500"/><path d="M3.500 10h17M8 3v4M16 3v4" stroke="currentColor" stroke-width="1.500"/>',
);
?>
<section class="cm-rating" aria-labelledby="cm-rating-title">
	<div class="cm-narrow">
		<div class="cm-rating__box">
			<h2 id="cm-rating-title"><?php esc_html_e( 'Quanto sono chiare le informazioni su questa pagina?', 'wp-digital-italia' ); ?></h2>
			<ul class="cm-rating__stars">
				<?php for ( $cm_i = 1; $cm_i <= 5; $cm_i++ ) : ?>
					<li><button type="button" aria-label="<?php echo esc_attr( sprintf( _n( '%d stella su 5', '%d stelle su 5', $cm_i, 'wp-digital-italia' ), $cm_i ) ); ?>"><span aria-hidden="true">&#9733;</span></button></li>
				<?php endfor; ?>
			</ul>
		</div>
	</div>
</section>

<?php if ( $cm_contacts ) : ?>
	<section class="cm-contact" aria-labelledby="cm-contact-title">
		<div class="cm-narrow">
			<div class="cm-contact__box">
				<h2 id="cm-contact-title"><?php esc_html_e( 'Contatta il comune', 'wp-digital-italia' ); ?></h2>
				<ul>
					<?php foreach ( $cm_contacts as [ $cm_icon, $cm_label, $cm_url ] ) : ?>
						<li><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><?php echo $cm_icons[ $cm_icon ] ?? ''; // phpcs:ignore ?></svg><a href="<?php echo esc_url( $cm_url ); ?>"><?php echo esc_html( $cm_label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>
<?php endif; ?>

<footer class="it-footer cm-footer" id="footer-wrapper">
	<div class="container">
		<a class="cm-footer__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<svg viewBox="0 0 40 40" width="40" height="40" aria-hidden="true" fill="none" stroke="#fff" stroke-width="1.800"><path d="M4 14 20 4l16 10v3H4zM8 20v12M16 20v12M24 20v12M32 20v12M4 35h32"/></svg>
			<span><?php bloginfo( 'name' ); ?></span>
		</a>

		<div class="row g-4 cm-footer__cols">
			<div class="col-lg-3">
				<h2 class="cm-footer__title"><?php esc_html_e( 'Amministrazione', 'wp-digital-italia' ); ?></h2>
				<ul class="cm-footer__list"><?php foreach ( $cm_admin as [ $cm_l, $cm_u ] ) : ?><li><a href="<?php echo esc_url( $cm_u ); ?>"><?php echo esc_html( $cm_l ); ?></a></li><?php endforeach; ?></ul>
			</div>
			<?php if ( $cm_servizi ) : ?>
				<div class="col-lg-6">
					<h2 class="cm-footer__title"><?php esc_html_e( 'Categorie di servizio', 'wp-digital-italia' ); ?></h2>
					<div class="row">
						<?php foreach ( array_chunk( $cm_servizi, $cm_half ) as $cm_chunk ) : ?>
							<div class="col-sm-6"><ul class="cm-footer__list"><?php foreach ( $cm_chunk as $cm_s ) : ?><li><a href="<?php echo esc_url( get_permalink( $cm_s ) ); ?>"><?php echo esc_html( get_the_title( $cm_s ) ); ?></a></li><?php endforeach; ?></ul></div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
			<div class="col-lg-3">
				<h2 class="cm-footer__title"><?php esc_html_e( 'Novità', 'wp-digital-italia' ); ?></h2>
				<ul class="cm-footer__list"><?php foreach ( $cm_novita as [ $cm_l, $cm_u ] ) : ?><li><a href="<?php echo esc_url( $cm_u ); ?>"><?php echo esc_html( $cm_l ); ?></a></li><?php endforeach; ?></ul>
				<h2 class="cm-footer__title cm-footer__title--spaced"><?php esc_html_e( 'Vivere il comune', 'wp-digital-italia' ); ?></h2>
				<ul class="cm-footer__list"><?php foreach ( $cm_vivere as [ $cm_l, $cm_u ] ) : ?><li><a href="<?php echo esc_url( $cm_u ); ?>"><?php echo esc_html( $cm_l ); ?></a></li><?php endforeach; ?></ul>
			</div>
		</div>

		<div class="row g-4 cm-footer__cols cm-footer__cols--contacts">
			<div class="col-lg-3">
				<h2 class="cm-footer__title"><?php esc_html_e( 'Contatti', 'wp-digital-italia' ); ?></h2>
				<ul class="cm-footer__list cm-footer__list--plain">
					<li><?php bloginfo( 'name' ); ?></li>
					<?php if ( $cm_address ) : ?><li><?php echo esc_html( $cm_address ); ?></li><?php endif; ?>
					<?php if ( $cm_vat ) : ?><li><?php echo esc_html( sprintf( /* translators: %s: codice fiscale / partita IVA */ __( 'Codice fiscale / P. IVA: %s', 'wp-digital-italia' ), $cm_vat ) ); ?></li><?php endif; ?>
					<?php if ( $cm_phone ) : ?><li><?php echo esc_html( sprintf( /* translators: %s: numero */ __( 'Centralino unico: %s', 'wp-digital-italia' ), $cm_phone ) ); ?></li><?php endif; ?>
					<?php if ( $cm_email ) : ?><li><a href="mailto:<?php echo esc_attr( $cm_email ); ?>"><?php echo esc_html( $cm_email ); ?></a></li><?php endif; ?>
					<?php if ( $cm_pec ) : ?><li><?php echo esc_html( sprintf( /* translators: %s: PEC */ __( 'PEC: %s', 'wp-digital-italia' ), $cm_pec ) ); ?></li><?php endif; ?>
				</ul>
			</div>
			<div class="col-lg-6">
				<h2 class="cm-footer__title cm-footer__title--blank">&nbsp;</h2>
				<div class="row">
					<?php foreach ( array_chunk( $cm_links, (int) ceil( max( 1, count( $cm_links ) ) / 2 ) ) as $cm_chunk ) : ?>
						<div class="col-sm-6"><ul class="cm-footer__list"><?php foreach ( $cm_chunk as [ $cm_l, $cm_u ] ) : ?><li><a href="<?php echo esc_url( $cm_u ); ?>"><?php echo esc_html( $cm_l ); ?></a></li><?php endforeach; ?></ul></div>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="col-lg-3">
				<h2 class="cm-footer__title"><?php esc_html_e( 'Seguici su', 'wp-digital-italia' ); ?></h2>
				<?php dci_render_socials( array( 'label' => '', 'class' => 'cm-footer__socials', 'icon_class' => 'icon icon-white' ) ); ?>
			</div>
		</div>

		<ul class="cm-footer__bottom">
			<?php if ( comune_page_url( 'cookie' ) ) : ?><li><a href="<?php echo esc_url( comune_page_url( 'cookie' ) ); ?>"><?php esc_html_e( 'Cookie policy', 'wp-digital-italia' ); ?></a></li><?php endif; ?>
			<?php if ( comune_page_url( 'mappa-del-sito' ) ) : ?><li><a href="<?php echo esc_url( comune_page_url( 'mappa-del-sito' ) ); ?>"><?php esc_html_e( 'Mappa del sito', 'wp-digital-italia' ); ?></a></li><?php endif; ?>
		</ul>
	</div>
</footer>
