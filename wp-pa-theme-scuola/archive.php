<?php
/**
 * Archivi di notizie (categoria, tag, data, autore): stessa grafica della lista "Novita'".
 *
 * @package digital-italia
 */

get_header();

$sc_circ  = is_category() && get_queried_object() && 'circolari' === get_queried_object()->slug;
$sc_title = wp_strip_all_tags( get_the_archive_title() );
if ( is_category() || is_tag() ) {
	$sc_title = single_term_title( '', false );
}
?>
<main id="main-container" class="sc-list">
	<?php
	get_template_part( 'template-parts/list/hero', null, array(
		'title' => $sc_title,
		'lead'  => wp_strip_all_tags( get_the_archive_description() ),
	) );
	?>
	<section class="sc-section sc-section--grey" aria-label="<?php esc_attr_e( 'Elenco dei contenuti', 'wp-digital-italia' ); ?>">
		<div class="container">
			<?php if ( have_posts() ) : ?>
				<div class="row g-4">
					<?php while ( have_posts() ) : the_post(); ?>
						<div class="col-md-6 col-lg-4"><?php get_template_part( 'template-parts/news/card', null, array( 'kind' => $sc_circ ? 'circolare' : 'news' ) ); ?></div>
					<?php endwhile; ?>
				</div>
				<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => __( 'Precedenti', 'wp-digital-italia' ), 'next_text' => __( 'Successive', 'wp-digital-italia' ), 'class' => 'sc-pagination' ) ); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'Nessun contenuto disponibile.', 'wp-digital-italia' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
