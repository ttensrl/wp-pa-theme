<?php
/**
 * Dettaglio notizia (modello Design Scuole, "news articolo"): titolo e immagine affiancati,
 * colonna con condivisione e argomenti, testo con capolettera e notizie correlate.
 *
 * @package digital-italia
 */

get_header();

while ( have_posts() ) :
	the_post();
	$sc_id    = get_the_ID();
	$sc_img   = get_the_post_thumbnail_url( $sc_id, 'full' );
	$sc_cats  = array_values( array_filter( get_the_category(), fn( $c ) => (int) $c->term_id !== (int) get_option( 'default_category' ) ) );
	$sc_tags  = get_the_tags() ?: array();
	$sc_lead  = has_excerpt() ? get_the_excerpt() : '';
	$sc_n     = (int) get_comments_number();
	$sc_body  = str_replace( ']]>', ']]&gt;', apply_filters( 'the_content', get_the_content() ) );
	$sc_other = get_posts( array( 'numberposts' => 3, 'post__not_in' => array( $sc_id ), 'category__in' => wp_get_post_categories( $sc_id ) ) );
	if ( count( $sc_other ) < 3 ) {
		$sc_other = get_posts( array( 'numberposts' => 3, 'post__not_in' => array( $sc_id ) ) );
	}
	?>
	<main id="main-container" class="sc-article">
		<section class="sc-article__hero" aria-labelledby="sc-article-title">
			<div class="sc-article__hero-text">
				<div class="sc-article__hero-in">
					<h1 id="sc-article-title"><?php the_title(); ?></h1>
					<?php if ( $sc_lead ) : ?><p class="sc-article__lead"><?php echo esc_html( $sc_lead ); ?></p><?php endif; ?>
					<p class="sc-card__by sc-article__by">
						<span class="sc-avatar" aria-hidden="true"></span>
						<span><?php esc_html_e( 'da', 'wp-digital-italia' ); ?> <u><?php echo esc_html( get_the_author_meta( 'display_name' ) ?: get_bloginfo( 'name' ) ); ?></u><br><small><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time></small></span>
						<?php if ( $sc_n ) : ?><span class="sc-card__comments"><?php echo (int) $sc_n; ?> <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M4 5h16v11H9l-5 4V5z" fill="none" stroke="currentColor" stroke-width="1.5"/></svg></span><?php endif; ?>
					</p>
				</div>
			</div>
			<div class="sc-article__hero-media<?php echo $sc_img ? '' : ' is-placeholder'; ?>">
				<?php if ( $sc_img ) : ?><img src="<?php echo esc_url( $sc_img ); ?>" alt=""><?php endif; ?>
			</div>
		</section>

		<div class="container sc-article__grid">
			<div class="row g-4">
				<aside class="col-lg-3 sc-article__aside" aria-label="<?php esc_attr_e( 'Informazioni sull\'articolo', 'wp-digital-italia' ); ?>">
					<p class="sc-printshare">
						<svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><circle cx="12" cy="5" r="1.6" fill="currentColor"/><circle cx="12" cy="12" r="1.6" fill="currentColor"/><circle cx="12" cy="19" r="1.6" fill="currentColor"/></svg>
						<a href="#" data-sc-print><?php esc_html_e( 'Stampa', 'wp-digital-italia' ); ?></a> /
						<button type="button" data-sc-share data-copied="<?php esc_attr_e( 'Link copiato', 'wp-digital-italia' ); ?>"><span><?php esc_html_e( 'Condividi', 'wp-digital-italia' ); ?></span></button>
					</p>
					<?php if ( $sc_cats || $sc_tags ) : ?>
						<h2 class="sc-aside-title"><?php esc_html_e( 'Argomenti', 'wp-digital-italia' ); ?></h2>
						<ul class="sc-chips">
							<?php foreach ( $sc_cats as $sc_c ) : ?><li><a href="<?php echo esc_url( get_category_link( $sc_c ) ); ?>"><?php echo esc_html( $sc_c->name ); ?></a></li><?php endforeach; ?>
							<?php foreach ( $sc_tags as $sc_t ) : ?><li><a href="<?php echo esc_url( get_tag_link( $sc_t ) ); ?>"><?php echo esc_html( $sc_t->name ); ?></a></li><?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</aside>
				<div class="col-lg-8 offset-lg-1">
					<div class="sc-prose sc-article__body<?php echo mb_strlen( wp_strip_all_tags( $sc_body ) ) > 600 ? ' has-dropcap' : ''; ?>"><?php echo $sc_body; // phpcs:ignore ?></div>
					<?php if ( comments_open() || get_comments_number() ) : comments_template(); endif; ?>
				</div>
			</div>
		</div>

		<?php if ( $sc_other ) : ?>
			<section class="sc-section sc-section--grey" aria-labelledby="sc-other-title">
				<div class="container">
					<h2 id="sc-other-title" class="sc-h2"><?php esc_html_e( 'Altre notizie', 'wp-digital-italia' ); ?></h2>
					<div class="row g-4">
						<?php
						global $post;
						foreach ( $sc_other as $post ) :
							setup_postdata( $post );
							?>
							<div class="col-md-6 col-lg-4"><?php get_template_part( 'template-parts/news/card' ); ?></div>
							<?php
						endforeach;
						wp_reset_postdata();
						?>
					</div>
				</div>
			</section>
		<?php endif; ?>
	</main>
	<?php
endwhile;

get_footer();
