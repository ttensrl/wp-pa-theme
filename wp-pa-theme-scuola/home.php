<?php
/**
 * Lista delle notizie (modello Design Scuole, "Novita'"): hero verde, notizie recenti e circolari recenti.
 *
 * @package digital-italia
 */

get_header();

$sc_circ   = get_category_by_slug( 'circolari' );
$sc_paged  = max( 1, (int) get_query_var( 'paged' ) );
$sc_title  = ( is_home() && ! is_front_page() ) ? single_post_title( '', false ) : __( 'Novità', 'wp-digital-italia' );
$sc_notice = $sc_circ ? new WP_Query( array( 'cat' => (int) $sc_circ->term_id, 'posts_per_page' => 3, 'ignore_sticky_posts' => true ) ) : null;
?>
<main id="main-container" class="sc-list">
	<?php
	get_template_part( 'template-parts/list/hero', null, array(
		'title' => $sc_title,
		'lead'  => __( 'Rimani aggiornato su quello che avviene nella scuola', 'wp-digital-italia' ),
	) );
	?>

	<section class="sc-section sc-section--grey" aria-labelledby="sc-news-title">
		<div class="container">
			<h2 id="sc-news-title" class="sc-h2"><?php esc_html_e( 'Notizie recenti', 'wp-digital-italia' ); ?></h2>
			<?php if ( have_posts() ) : ?>
				<div class="row g-4">
					<?php while ( have_posts() ) : the_post(); ?>
						<div class="col-md-6 col-lg-4"><?php get_template_part( 'template-parts/news/card' ); ?></div>
					<?php endwhile; ?>
				</div>
				<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => __( 'Precedenti', 'wp-digital-italia' ), 'next_text' => __( 'Successive', 'wp-digital-italia' ), 'class' => 'sc-pagination' ) ); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'Nessun contenuto disponibile.', 'wp-digital-italia' ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( $sc_notice && $sc_notice->have_posts() && 1 === $sc_paged ) : ?>
		<section class="sc-section" aria-labelledby="sc-circ-title">
			<div class="container">
				<h2 id="sc-circ-title" class="sc-h2"><?php esc_html_e( 'Circolari recenti', 'wp-digital-italia' ); ?></h2>
				<div class="row g-4">
					<?php while ( $sc_notice->have_posts() ) : $sc_notice->the_post(); ?>
						<div class="col-md-6 col-lg-4"><?php get_template_part( 'template-parts/news/card', null, array( 'kind' => 'circolare' ) ); ?></div>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
				<p class="sc-more sc-more--center"><a href="<?php echo esc_url( get_category_link( $sc_circ ) ); ?>"><?php esc_html_e( 'Vedi tutte', 'wp-digital-italia' ); ?></a></p>
			</div>
		</section>
	<?php endif; ?>
</main>
<?php
get_footer();
