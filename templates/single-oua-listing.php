<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div id="primary" class="content-area">
	<main id="main" class="site-main">
		<?php
		while ( have_posts() ) {
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header class="entry-header">
					<h1 class="entry-title"><?php the_title(); ?></h1>
				</header>
				<div class="entry-content">
					<?php
					if ( has_excerpt() ) {
						the_excerpt();
					}
					the_content();
					OUA_Details::render_details_table( get_the_ID() );
					?>
				</div>
			</article>
			<?php
		}
		?>
	</main>
</div>
<?php
get_footer();
