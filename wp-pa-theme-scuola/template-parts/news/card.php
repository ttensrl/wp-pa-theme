<?php
/**
 * Card notizia (modello Design Scuole): titolo, estratto, autore e commenti, immagine a destra.
 * Da usare dentro un loop; args['kind'] = 'circolare' per la variante senza immagine.
 *
 * @package digital-italia
 */
$sc_img  = dci_post_image_url();
$sc_kind = $args['kind'] ?? 'news';
$sc_by   = get_the_author_meta( 'display_name' ) ?: get_bloginfo( 'name' );
$sc_n    = (int) get_comments_number();
?>
<article class="sc-card sc-card--<?php echo 'circolare' === $sc_kind ? 'notice' : 'news'; ?>">
	<div class="sc-card__body">
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( 'circolare' === $sc_kind ) : ?>
			<p class="sc-card__kind"><?php esc_html_e( 'Circolare', 'wp-digital-italia' ); ?> <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time></p>
			<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>
		<?php else : ?>
			<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
			<p class="sc-card__by">
				<span class="sc-avatar" aria-hidden="true"></span>
				<span><?php esc_html_e( 'da', 'wp-digital-italia' ); ?> <u><?php echo esc_html( $sc_by ); ?></u><br><small><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time></small></span>
				<?php if ( $sc_n ) : ?><span class="sc-card__comments"><?php echo (int) $sc_n; ?> <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M4 5h16v11H9l-5 4V5z" fill="none" stroke="currentColor" stroke-width="1.5"/></svg></span><?php endif; ?>
			</p>
		<?php endif; ?>
	</div>
	<?php if ( 'circolare' !== $sc_kind ) : ?>
		<a class="sc-card__thumb<?php echo $sc_img ? '' : ' is-placeholder'; ?>" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php if ( $sc_img ) : ?><img src="<?php echo esc_url( $sc_img ); ?>" alt="" loading="lazy"><?php endif; ?></a>
	<?php endif; ?>
</article>
