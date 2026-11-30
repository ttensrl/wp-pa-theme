<?php
/**
 * Hero delle pagine lista (modello Design Scuole): titolo e sottotitolo su fondo colorato di sezione.
 *
 * @param array $args { title, lead }
 * @package digital-italia
 */
$sc_title = $args['title'] ?? '';
$sc_lead  = $args['lead'] ?? '';
?>
<section class="sc-listhero" aria-labelledby="sc-listhero-title">
	<div class="container">
		<h1 id="sc-listhero-title"><?php echo esc_html( $sc_title ); ?></h1>
		<?php if ( $sc_lead ) : ?><p><?php echo esc_html( $sc_lead ); ?></p><?php endif; ?>
	</div>
</section>
