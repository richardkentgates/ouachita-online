<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$post_type = (string) get_query_var( 'post_type' );
$pt        = get_post_type_object( $post_type );
$layout    = OUA_Settings::layout_for( $post_type );
$btn_text  = OUA_Settings::button_label();

if ( OUA_Settings::metamanager_available() && defined( 'MM_META_URL' ) ) {
	wp_enqueue_style( 'mm-archive-layouts', MM_META_URL . 'assets/css/archive-layouts.css', array(), 'oua-bridge' );
} else {
	wp_enqueue_style( 'oua-archive-fallback', OUA_ONLINE_URL . 'assets/oua-archive-fallback.css', array(), OUA_ONLINE_VERSION );
}
?>
<div id="primary" class="content-area">
	<main id="main" class="site-main">
		<header class="page-header">
			<h1 class="page-title"><?php echo esc_html( $pt->labels->name ?? 'Listings' ); ?></h1>
		</header>

		<div class="mm-archive mm-archive--<?php echo esc_attr( $layout ); ?>" data-cpt="<?php echo esc_attr( $post_type ); ?>">
			<?php if ( have_posts() ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					$saved   = get_post_meta( get_the_ID(), 'mm_schema_fields', true );
					$saved   = is_array( $saved ) ? $saved : array();
					$hidden  = OUA_Fields::hidden_on_display();
					$details = '';
					foreach ( OUA_Fields::get_fields( get_post_type() ) as $fdef ) {
						$key   = $fdef['key'];
						$value = trim( (string) ( $saved[ $key ] ?? '' ) );
						if ( '' === $value || in_array( $key, $hidden, true ) ) {
							continue;
						}
						$details .= '<div class="mm-archive-card__detail-row"><span class="mm-archive-card__detail-label">' . esc_html( $fdef['label'] ) . ':</span> <span class="mm-archive-card__detail-value">' . esc_html( $value ) . '</span></div>';
					}
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'mm-archive-card mm-archive-card--' . $layout ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a class="mm-archive-card__image" href="<?php the_permalink(); ?>">
								<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?>
							</a>
						<?php endif; ?>
						<div class="mm-archive-card__body">
							<h2 class="mm-archive-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<?php if ( $details ) : ?>
								<div class="mm-archive-card__details">
									<?php echo $details; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</div>
							<?php endif; ?>
							<?php if ( has_excerpt() ) : ?>
								<div class="mm-archive-card__excerpt"><?php the_excerpt(); ?></div>
							<?php endif; ?>
							<a class="mm-archive-card__link" href="<?php the_permalink(); ?>"><?php echo esc_html( $btn_text ); ?></a>
						</div>
					</article>
					<?php
				endwhile;
				?>
			<?php else : ?>
				<p>No listings are currently published in this industry.</p>
			<?php endif; ?>
		</div>

		<?php the_posts_pagination(); ?>
	</main>
</div>
<?php
get_footer();
