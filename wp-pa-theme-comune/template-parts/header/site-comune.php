<?php
/**
 * Header del profilo Comune (modello Comuni di Designers Italia): fascia scura con ente,
 * lingua e accesso all'area personale; testata verde con stemma, nome, social e ricerca;
 * menu principale con gli argomenti a destra.
 *
 * @package digital-italia
 */
$cm_area   = dci_area_personale();
$cm_enti   = dci_parent_entities();
$cm_lang   = apply_filters( 'dci_topbar_language', 'ITA' );
$cm_logo   = has_custom_logo() ? (string) wp_get_attachment_image_url( (int) get_theme_mod( 'custom_logo' ), 'full' ) : get_stylesheet_directory_uri() . '/assets/images/logo-comune.svg';
$cm_tag    = get_bloginfo( 'description' );
$cm_topics = comune_topics();
$cm_news   = (int) get_option( 'page_for_posts' );
?>
<header class="it-header-wrapper cm-header" id="main-header">
	<div class="cm-slim">
		<div class="container cm-slim__in">
			<div class="cm-slim__enti">
				<?php foreach ( $cm_enti as $cm_i => $cm_ente ) : ?>
					<?php if ( $cm_i > 0 ) : ?><span aria-hidden="true">-</span><?php endif; ?>
					<a href="<?php echo esc_url( $cm_ente['url'] ?: home_url( '/' ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $cm_ente['name'] ); ?></a>
				<?php endforeach; ?>
			</div>
			<div class="cm-slim__right">
				<?php if ( $cm_lang ) : ?><span class="cm-slim__lang"><?php echo esc_html( $cm_lang ); ?><?php echo dci_icon( 'chevron-down', 'icon icon-sm' ); ?></span><?php endif; ?>
				<?php if ( ! empty( $cm_area['url'] ) ) : ?>
					<a class="cm-login" href="<?php echo esc_url( $cm_area['url'] ); ?>">
						<span class="cm-login__icon"><?php echo dci_icon( 'user', 'icon icon-sm' ); ?></span>
						<span><?php echo esc_html( $cm_area['label'] ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="cm-masthead">
		<div class="container cm-masthead__in">
			<a class="cm-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<img class="cm-brand__logo" src="<?php echo esc_url( $cm_logo ); ?>" alt="" width="57" height="83">
				<span class="cm-brand__text">
					<span class="cm-brand__title"><?php bloginfo( 'name' ); ?></span>
					<?php if ( $cm_tag ) : ?><span class="cm-brand__tag"><?php echo esc_html( $cm_tag ); ?></span><?php endif; ?>
				</span>
			</a>
			<div class="cm-tools">
				<?php dci_render_socials( array( 'label' => __( 'Seguici su', 'wp-digital-italia' ), 'class' => 'cm-socials d-none d-md-flex' ) ); ?>
				<button class="cm-search" type="button" data-bs-toggle="modal" data-bs-target="#search-modal">
					<span class="d-none d-md-block"><?php esc_html_e( 'Cerca', 'wp-digital-italia' ); ?></span>
					<span class="cm-search__btn" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22"><circle cx="10" cy="10" r="6.500" fill="none" stroke="currentColor" stroke-width="1.700"/><path d="M15 15l6 6" stroke="currentColor" stroke-width="1.700"/></svg></span>
					<span class="visually-hidden"><?php esc_html_e( 'Cerca nel sito', 'wp-digital-italia' ); ?></span>
				</button>
			</div>
		</div>
	</div>

	<div class="cm-nav">
		<div class="container cm-nav__in">
			<?php
			dci_render_navbar(
				array(
					'id'           => 'cm-nav',
					'class'        => 'cm-navbar',
					'menu_class'   => 'cm-menu',
					'mobile_brand' => true,
					'depth'        => 2,
				)
			);
			?>
			<?php if ( $cm_topics ) : ?>
				<nav class="cm-topics" aria-label="<?php esc_attr_e( 'Argomenti', 'wp-digital-italia' ); ?>">
					<ul>
						<?php foreach ( $cm_topics as [ $cm_label, $cm_url ] ) : ?>
							<li><a href="<?php echo esc_url( $cm_url ); ?>"><?php echo esc_html( $cm_label ); ?></a></li>
						<?php endforeach; ?>
						<?php if ( $cm_news ) : ?>
							<li class="cm-topics__all"><a href="<?php echo esc_url( get_permalink( $cm_news ) ); ?>"><?php esc_html_e( 'Tutti gli argomenti', 'wp-digital-italia' ); ?><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2"/></svg></a></li>
						<?php endif; ?>
					</ul>
				</nav>
			<?php endif; ?>
		</div>
	</div>
</header>
<?php dci_render_search_modal(); ?>
