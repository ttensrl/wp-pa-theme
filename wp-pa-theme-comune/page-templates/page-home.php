<?php
/**
 * Template Name: Home
 * Home del profilo Comune (modello Comuni di Designers Italia): notizia in evidenza con foto,
 * organi e uffici, eventi, argomenti in evidenza, siti tematici, ricerca e contatti.
 *
 * @package digital-italia
 */

get_header();

$cm_news_page = (int) get_option( 'page_for_posts' );
$cm_news_url  = $cm_news_page ? get_permalink( $cm_news_page ) : home_url( '/' );
$cm_default   = (int) get_option( 'default_category' );
$cm_arrow     = '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M3 12h17M14 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.500"/></svg>';

/* In evidenza: la notizia piu' recente */
$cm_feat = get_posts( array( 'numberposts' => 1, 'post_status' => 'publish', 'suppress_filters' => false ) );
$cm_feat = $cm_feat ? $cm_feat[0] : null;

/* Organi e uffici (filtro `comune_gov_cards`: array di [ etichetta, titolo, testo, url, immagine ]) */
$cm_sindaco = get_posts( array( 'post_type' => 'persona', 'numberposts' => 1, 's' => 'Sindaco', 'meta_query' => array( array( 'key' => '_dci_persona_ruolo', 'value' => 'Sindaco', 'compare' => 'LIKE' ) ) ) );
$cm_gov     = array();
if ( $cm_sindaco ) {
	$cm_gov[] = array( __( 'Organi di governo', 'wp-digital-italia' ), get_the_title( $cm_sindaco[0] ), __( 'Il Sindaco della città', 'wp-digital-italia' ), get_permalink( $cm_sindaco[0] ), get_the_post_thumbnail_url( $cm_sindaco[0], 'medium' ) );
}
foreach ( array( 'organigramma' => __( 'La giunta e gli uffici', 'wp-digital-italia' ), 'statuto-regolamenti' => __( 'Statuto e regolamenti', 'wp-digital-italia' ), 'amministrazione-trasparente' => __( 'Amministrazione trasparente', 'wp-digital-italia' ) ) as $cm_slug => $cm_t ) {
	$cm_u = comune_page_url( $cm_slug );
	if ( $cm_u && count( $cm_gov ) < 3 ) {
		$cm_page  = get_page_by_path( $cm_slug );
		$cm_gov[] = array( __( 'Organi di governo', 'wp-digital-italia' ), $cm_t, wp_trim_words( wp_strip_all_tags( $cm_page->post_content ?: $cm_page->post_excerpt ), 20 ), $cm_u, '' );
	}
}
$cm_gov = (array) apply_filters( 'comune_gov_cards', $cm_gov );

/* Eventi: gli ultimi articoli della categoria "Eventi" raggruppati per giorno (in mancanza, tutte le notizie) */
$cm_ev_cat = get_category_by_slug( 'eventi' );
$cm_ev     = get_posts( array( 'numberposts' => 12, 'post_status' => 'publish', 'category' => $cm_ev_cat ? (int) $cm_ev_cat->term_id : 0 ) );
if ( count( $cm_ev ) < 2 ) {
	$cm_ev = get_posts( array( 'numberposts' => 12, 'post_status' => 'publish' ) );
}
$cm_days = array();
foreach ( $cm_ev as $cm_p ) {
	$cm_days[ get_the_date( 'Y-m-d', $cm_p ) ][] = $cm_p;
}
$cm_days = array_slice( $cm_days, 0, 4, true );

/* Argomenti in evidenza: le tre categorie piu' usate con i loro ultimi articoli; le altre come "altri argomenti" */
$cm_cats = get_categories( array( 'orderby' => 'count', 'order' => 'DESC', 'hide_empty' => true, 'exclude' => array( $cm_default ) ) );
$cm_top  = array_slice( $cm_cats, 0, 3 );
$cm_more = array_slice( $cm_cats, 3 );

$cm_sites   = comune_thematic_sites();
$cm_servizi = get_posts( array( 'post_type' => 'servizio', 'numberposts' => 6, 'orderby' => 'title', 'order' => 'ASC' ) );

?>
<main id="primary" class="cm-home">

	<!-- In evidenza -->
	<?php if ( $cm_feat ) : ?>
		<?php
		$cm_img = dci_post_image_url( $cm_feat );
		$cm_fc  = array_values( array_filter( get_the_category( $cm_feat->ID ), fn( $c ) => (int) $c->term_id !== $cm_default ) );
		?>
		<section class="cm-hero" aria-label="<?php esc_attr_e( 'Notizia in evidenza', 'wp-digital-italia' ); ?>">
			<div class="container">
				<div class="cm-hero__grid">
					<div class="cm-hero__text">
						<p class="cm-hero__meta"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><rect x="3.500" y="5" width="17" height="15" rx="1.500" fill="none" stroke="currentColor" stroke-width="1.500"/><path d="M3.500 10h17M8 3v4M16 3v4" stroke="currentColor" stroke-width="1.500"/></svg> <?php esc_html_e( 'Notizie', 'wp-digital-italia' ); ?> <span aria-hidden="true">&mdash;</span> <time datetime="<?php echo esc_attr( get_the_date( 'c', $cm_feat ) ); ?>"><?php echo esc_html( dci_short_date( $cm_feat ) ); ?></time></p>
						<h1 class="cm-hero__title"><a href="<?php echo esc_url( get_permalink( $cm_feat ) ); ?>"><?php echo esc_html( get_the_title( $cm_feat ) ); ?></a></h1>
						<p class="cm-hero__lead"><?php echo esc_html( wp_trim_words( get_the_excerpt( $cm_feat ), 34 ) ); ?></p>
						<?php if ( $cm_fc ) : ?><a class="cm-chip" href="<?php echo esc_url( get_category_link( $cm_fc[0] ) ); ?>"><?php echo esc_html( $cm_fc[0]->name ); ?></a><?php endif; ?>
						<p class="cm-hero__all"><a href="<?php echo esc_url( $cm_news_url ); ?>"><?php esc_html_e( 'Tutte le novità', 'wp-digital-italia' ); ?> <?php echo $cm_arrow; // phpcs:ignore ?></a></p>
					</div>
					<a class="cm-hero__media<?php echo $cm_img ? '' : ' is-placeholder'; ?>" href="<?php echo esc_url( get_permalink( $cm_feat ) ); ?>" tabindex="-1" aria-hidden="true">
						<?php if ( $cm_img ) : ?><img src="<?php echo esc_url( $cm_img ); ?>" alt=""><?php endif; ?>
					</a>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- Organi di governo -->
	<?php if ( $cm_gov ) : ?>
		<section class="cm-gov" aria-label="<?php esc_attr_e( 'Amministrazione', 'wp-digital-italia' ); ?>">
			<div class="container">
				<div class="row g-4">
					<?php foreach ( $cm_gov as [ $cm_label, $cm_title, $cm_text, $cm_url, $cm_thumb ] ) : ?>
						<div class="col-lg-4">
							<article class="cm-card">
								<div class="cm-card__body">
									<p class="cm-card__label"><?php echo esc_html( $cm_label ); ?></p>
									<h2><?php echo esc_html( $cm_title ); ?></h2>
									<p><?php echo esc_html( $cm_text ); ?></p>
									<a class="cm-link-up" href="<?php echo esc_url( $cm_url ); ?>"><?php esc_html_e( 'Vai alla pagina', 'wp-digital-italia' ); ?> <?php echo $cm_arrow; // phpcs:ignore ?></a>
								</div>
								<?php if ( $cm_thumb ) : ?><img class="cm-card__thumb" src="<?php echo esc_url( $cm_thumb ); ?>" alt=""><?php endif; ?>
							</article>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- Eventi -->
	<?php if ( $cm_days ) : ?>
		<section class="cm-events" aria-labelledby="cm-events-title">
			<div class="container">
				<h2 id="cm-events-title" class="cm-h2"><?php esc_html_e( 'Eventi', 'wp-digital-italia' ); ?></h2>
				<div class="cm-events__month"><?php echo esc_html( ucfirst( wp_date( 'F Y', strtotime( (string) array_key_first( $cm_days ) ) ) ) ); ?></div>
				<div class="cm-events__days">
					<?php foreach ( $cm_days as $cm_d => $cm_list ) : $cm_ts = strtotime( $cm_d ); ?>
						<div class="cm-day">
							<p class="cm-day__num"><?php echo esc_html( wp_date( 'j', $cm_ts ) ); ?><span><?php echo esc_html( mb_strtolower( wp_date( 'D', $cm_ts ) ) ); ?></span></p>
							<ul>
								<?php foreach ( $cm_list as $cm_p ) : ?>
									<li><a href="<?php echo esc_url( get_permalink( $cm_p ) ); ?>"><?php echo esc_html( get_the_title( $cm_p ) ); ?></a></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- Argomenti in evidenza -->
	<?php if ( $cm_top ) : ?>
		<section class="cm-topicsband" aria-labelledby="cm-topics-title">
			<div class="cm-topicsband__bg">
				<div class="container"><h2 id="cm-topics-title"><?php esc_html_e( 'Argomenti in evidenza', 'wp-digital-italia' ); ?></h2></div>
			</div>
			<div class="container cm-topicsband__cards">
				<div class="row g-4">
					<?php foreach ( $cm_top as $cm_c ) : ?>
						<?php $cm_cp = get_posts( array( 'numberposts' => 3, 'category' => (int) $cm_c->term_id ) ); ?>
						<div class="col-lg-4">
							<article class="cm-card cm-card--topic">
								<h3><?php echo esc_html( $cm_c->name ); ?></h3>
								<p><?php echo esc_html( $cm_c->description ?: sprintf( /* translators: %s: argomento */ __( 'Notizie, avvisi e servizi su: %s', 'wp-digital-italia' ), $cm_c->name ) ); ?></p>
								<ul>
									<?php foreach ( $cm_cp as $cm_p ) : ?><li><a href="<?php echo esc_url( get_permalink( $cm_p ) ); ?>"><?php echo esc_html( get_the_title( $cm_p ) ); ?></a></li><?php endforeach; ?>
								</ul>
								<a class="cm-link-up" href="<?php echo esc_url( get_category_link( $cm_c ) ); ?>"><?php esc_html_e( 'Esplora argomento', 'wp-digital-italia' ); ?> <?php echo $cm_arrow; // phpcs:ignore ?></a>
							</article>
						</div>
					<?php endforeach; ?>
				</div>
				<?php if ( $cm_more ) : ?>
					<div class="cm-more-topics">
						<p><?php esc_html_e( 'Altri argomenti', 'wp-digital-italia' ); ?></p>
						<ul class="cm-chips"><?php foreach ( $cm_more as $cm_c ) : ?><li><a href="<?php echo esc_url( get_category_link( $cm_c ) ); ?>"><?php echo esc_html( $cm_c->name ); ?></a></li><?php endforeach; ?></ul>
					</div>
				<?php endif; ?>
				<p class="cm-center"><a class="cm-btn" href="<?php echo esc_url( $cm_news_url ); ?>"><?php esc_html_e( 'Mostra tutti', 'wp-digital-italia' ); ?></a></p>
			</div>
		</section>
	<?php endif; ?>

	<!-- Siti tematici -->
	<?php if ( $cm_sites ) : ?>
		<section class="cm-sites" aria-labelledby="cm-sites-title">
			<div class="container">
				<h2 id="cm-sites-title" class="cm-h2"><?php esc_html_e( 'Siti tematici', 'wp-digital-italia' ); ?></h2>
				<div class="row g-4">
					<?php foreach ( $cm_sites as [ $cm_title, $cm_text, $cm_url, $cm_color ] ) : ?>
						<div class="col-lg-4">
							<a class="cm-site" href="<?php echo esc_url( $cm_url ); ?>" style="--c: <?php echo esc_attr( $cm_color ); ?>">
								<span class="cm-site__avatar" aria-hidden="true"></span>
								<span><strong><?php echo esc_html( $cm_title ); ?></strong><span><?php echo esc_html( $cm_text ); ?></span></span>
							</a>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- Ricerca e link utili -->
	<section class="cm-search-band" aria-label="<?php esc_attr_e( 'Cerca nel sito', 'wp-digital-italia' ); ?>">
		<div class="cm-narrow">
			<form class="cm-searchform" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label for="cm-q" class="visually-hidden"><?php esc_html_e( 'Cerca una parola chiave', 'wp-digital-italia' ); ?></label>
				<span class="cm-searchform__field"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><circle cx="10" cy="10" r="6.500" fill="none" stroke="currentColor" stroke-width="1.500"/><path d="M15 15l6 6" stroke="currentColor" stroke-width="1.500"/></svg><input id="cm-q" type="search" name="s" placeholder="<?php esc_attr_e( 'Cerca una parola chiave', 'wp-digital-italia' ); ?>"></span>
				<button type="submit" class="cm-btn"><?php esc_html_e( 'Invio', 'wp-digital-italia' ); ?></button>
			</form>
			<?php if ( $cm_servizi ) : ?>
				<h2 class="cm-linkutili"><?php esc_html_e( 'Link utili', 'wp-digital-italia' ); ?></h2>
				<ul class="cm-links">
					<?php foreach ( $cm_servizi as $cm_s ) : ?><li><a href="<?php echo esc_url( get_permalink( $cm_s ) ); ?>"><?php echo esc_html( get_the_title( $cm_s ) ); ?></a></li><?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</section>

	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			if ( trim( get_the_content() ) ) :
				?>
				<section class="cm-section"><div class="container entry-content"><?php the_content(); ?></div></section>
				<?php
			endif;
		endwhile;
	endif;
	?>
</main>
<?php
get_footer();
