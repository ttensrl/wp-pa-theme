<?php
/**
 * Sidebar unica del profilo Scuola: "Indice della pagina" (modello Design Scuole).
 * Pagine di dettaglio: ancore alle sezioni; archivi e pagine senza sezioni: navigazione della sezione.
 *
 * @package digital-italia
 */
$sc_items = array();
$sc_mode  = 'section';
$sc_title = __( 'Indice della pagina', 'wp-digital-italia' );

if ( ! empty( $GLOBALS['scuola_page_index'] ) ) {
	$sc_source = $GLOBALS['scuola_page_index'];
} elseif ( is_singular() && ! empty( $GLOBALS['scuola_content_headings'] ) ) {
	$sc_source = $GLOBALS['scuola_content_headings'];
} else {
	$sc_source = array();
}

if ( $sc_source ) {
	$sc_mode = 'anchors';
	foreach ( $sc_source as $sc_n => [ $sc_label, $sc_anchor ] ) {
		$sc_items[] = array( $sc_label, '#' . $sc_anchor, 0 === $sc_n );
	}
} else {
	[ $sc_title, $sc_items ] = dci_sidebar_nav();
}
?>
<aside id="secondary" class="sc-index-wrap" aria-label="<?php esc_attr_e( 'Menu laterale', 'wp-digital-italia' ); ?>">
	<?php if ( $sc_items ) : ?>
		<nav class="sc-index" data-sc-index="<?php echo esc_attr( $sc_mode ); ?>" aria-labelledby="sc-index-title">
			<h2 id="sc-index-title" class="sc-index__title">
				<?php echo esc_html( $sc_title ); ?>
				<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M6 15l6-6 6 6" fill="none" stroke="currentColor" stroke-width="2"/></svg>
			</h2>
			<ul class="sc-index__list">
				<?php foreach ( $sc_items as [ $sc_label, $sc_url, $sc_current ] ) : ?>
					<li<?php echo $sc_current ? ' class="is-current"' : ''; ?>><a href="<?php echo esc_url( $sc_url ); ?>"<?php echo $sc_current ? ' aria-current="' . ( 'anchors' === $sc_mode ? 'location' : 'page' ) . '"' : ''; ?>><?php echo esc_html( $sc_label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
	<?php endif; ?>

	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<div class="sc-index-widgets"><?php dynamic_sidebar( 'sidebar-1' ); ?></div>
	<?php endif; ?>
</aside>
