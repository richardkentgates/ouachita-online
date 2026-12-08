<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$pt = get_post_type_object( get_query_var( 'post_type' ) ?: '' );
?>
<div id="primary" class="content-area">
	<main id="main" class="site-main">
		<header class="page-header">
			<h1 class="page-title"><?php echo esc_html( $pt->labels->name ?? 'Listings' ); ?></h1>
		</header>

		<?php wp_enqueue_style( 'oua-directory' ); ?>

		<div class="oua-archive-grid">
			<?php if ( have_posts() ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					$saved  = get_post_meta( get_the_ID(), 'mm_schema_fields', true );
					$saved  = is_array( $saved ) ? $saved : array();
					$hidden = OUA_Fields::hidden_on_display();
					$details = '';
					foreach ( OUA_Fields::get_fields( get_post_type() ) as $fdef ) {
						$key   = $fdef['key'];
						$value = trim( (string) ( $saved[ $key ] ?? '' ) );
						if ( '' === $value || in_array( $key, $hidden, true ) ) {
							continue;
						}
						$details .= '<div class="oua-archive-detail"><span class="oua-archive-detail-label">' . esc_html( $fdef['label'] ) . ':</span> <span class="oua-archive-detail-value">' . esc_html( $value ) . '</span></div>';
					}
					?>
					<article <?php post_class( 'oua-archive-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a class="oua-archive-card__image" href="<?php the_permalink(); ?>">
								<?php the_post_thumbnail( 'medium_large' ); ?>
							</a>
						<?php endif; ?>
						<div class="oua-archive-card__body">
							<h2 class="oua-archive-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<?php if ( $details ) : ?>
								<div class="oua-archive-card__details">
									<?php echo $details; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</div>
							<?php endif; ?>
							<?php if ( has_excerpt() ) : ?>
								<div class="oua-archive-card__excerpt"><?php the_excerpt(); ?></div>
							<?php endif; ?>
							<a class="oua-archive-card__link" href="<?php the_permalink(); ?>">View Listing</a>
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
