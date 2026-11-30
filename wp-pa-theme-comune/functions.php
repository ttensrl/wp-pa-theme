<?php
/**
 * WP Digital Italia - Comuni (child di wp-pa-theme): carica il profilo cromatico dopo gli stili del parent.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'wp-pa-theme-comune-profile',
		get_stylesheet_directory_uri() . '/assets/css/comune.css',
		array( 'theme-dist-style', 'digital-italia-style' ),
		wp_get_theme()->get( 'Version' )
	);
}, 20 );

/**
 * Varianti header/footer del profilo Comune.
 */
add_filter( 'dci_header_variant', fn() => 'comune' );
add_filter( 'dci_footer_variant', fn() => 'comune' );

/**
 * Enti di appartenenza mostrati nella fascia alta.
 */
add_filter( 'dci_parent_entities', function ( array $entities ): array {
	if ( $entities ) {
		return $entities;
	}
	return array(
		array(
			'name' => 'Regione Lombardia',
			'url'  => 'https://www.regione.lombardia.it/',
		),
		array(
			'name' => 'Città Metropolitana di Milano',
			'url'  => 'https://www.cittametropolitana.mi.it/',
		),
	);
} );

/**
 * Area personale: se il sito non ha una pagina dedicata si usa il login.
 */
add_filter( 'dci_area_personale', function ( array $area ): array {
	if ( empty( $area['url'] ) ) {
		$area['url'] = wp_login_url();
	}
	$area['label'] = dci_mod( 'site_area_personale_label' ) ?: __( 'Accedi all\'area personale', 'wp-digital-italia' );
	return $area;
} );

/**
 * Valori di default del Customizer per il profilo Comune.
 */
add_filter( 'theme_mod_site_contact_city', fn( $v ) => $v ?: 'Montesole' );
add_filter( 'theme_mod_site_contact_address', fn( $v ) => $v ?: 'Piazza del Municipio 1' );

/**
 * Disabilita la fascia "Scopri come fare per" in Home per il profilo Comune.
 */
add_filter( 'dci_show_quick_access', '__return_false' );

/* ------------------------------------------------------------------ *
 *  Helper del profilo Comune (modello Comuni di Designers Italia)
 * ------------------------------------------------------------------ */

/** URL di una pagina dal suo slug (stringa vuota se non esiste). */
function comune_page_url( string $slug ): string {
	$page = get_page_by_path( $slug );
	return $page && 'publish' === $page->post_status ? (string) get_permalink( $page ) : '';
}

/** Argomenti in alto a destra nel menu: le categorie piu' usate (modificabili con il filtro `comune_topics`). */
function comune_topics( int $max = 2 ): array {
	$out = array();
	foreach ( get_categories( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => $max, 'hide_empty' => true, 'exclude' => array( (int) get_option( 'default_category' ) ) ) ) as $c ) {
		$out[] = array( $c->name, get_category_link( $c ) );
	}
	return (array) apply_filters( 'comune_topics', $out );
}

/**
 * Siti tematici del Comune: in una rete multisite, gli altri siti della rete (musei, scuole).
 * Filtro `comune_thematic_sites`: array di [ titolo, descrizione, url, colore ].
 */
function comune_thematic_sites(): array {
	$out = array();
	if ( is_multisite() ) {
		$colors = array( 'musei' => '#262626', 'scuole' => '#0f69b4' );
		$texts  = array(
			'musei'  => __( 'Tutte le informazioni sui musei e gli eventi culturali della città', 'wp-digital-italia' ),
			'scuole' => __( 'Il sito dell\'istituto comprensivo: plessi, circolari e avvisi per le famiglie', 'wp-digital-italia' ),
		);
		foreach ( get_sites( array( 'public' => 1, 'number' => 20, 'site__not_in' => array( get_current_blog_id() ) ) ) as $site ) {
			$slug = trim( $site->path, '/' );
			if ( ! isset( $colors[ $slug ] ) ) {
				continue;
			}
			$out[] = array( get_blog_details( (int) $site->blog_id )->blogname, $texts[ $slug ], get_home_url( (int) $site->blog_id, '/' ), $colors[ $slug ] );
		}
	}
	return (array) apply_filters( 'comune_thematic_sites', $out );
}
