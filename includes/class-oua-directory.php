<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class OUA_Directory {

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'register_post_types' ) );
		add_action( 'admin_menu', array( __CLASS__, 'register_menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'sync_siteorigin_settings' ) );
		add_action( 'admin_init', array( __CLASS__, 'maybe_flush_rewrites' ) );
		add_action( 'customize_register', array( __CLASS__, 'customize_register' ), 40 );
		add_filter( 'siteorigin_panels_post_types', array( __CLASS__, 'add_siteorigin_post_types' ) );
		add_filter( 'template_include', array( __CLASS__, 'load_template' ) );
		add_action( 'pre_get_posts', array( __CLASS__, 'order_archives' ) );
	}

	public static function customize_register( WP_Customize_Manager $wp_customize ): void {
		$section = 'mm_archives';
		if ( ! $wp_customize->get_section( $section ) ) {
			$section = 'oua_archives';
			$wp_customize->add_section(
				$section,
				array(
					'title'    => 'Directory Archives',
					'priority' => 35,
				)
			);
		}

		$layouts = array(
			'menu' => 'Menu Layout',
			'grid' => 'Grid Layout',
		);

		foreach ( OUA_Fields::GROUPS as $group => $config ) {
			list( $slug, $label ) = $config;

			$wp_customize->add_setting(
				"mm_meta_settings[schema][archive_layouts][{$slug}]",
				array(
					'default'           => 'menu',
					'type'              => 'option',
					'capability'        => 'manage_options',
					'sanitize_callback' => array( __CLASS__, 'sanitize_layout' ),
				)
			);

			$wp_customize->add_control(
				"oua_archives_layout_{$slug}",
				array(
					'label'       => "{$label} Archive Layout",
					'section'     => $section,
					'settings'    => array( 'default' => "mm_meta_settings[schema][archive_layouts][{$slug}]" ),
					'type'        => 'select',
					'choices'     => $layouts,
					'description' => 'Choose how ' . strtolower( $label ) . ' archive pages display their listings.',
				)
			);
		}
	}

	public static function sanitize_layout( $value ): string {
		return in_array( $value, array( 'menu', 'grid' ), true ) ? $value : 'menu';
	}

	public static function maybe_flush_rewrites(): void {
		if ( get_option( 'oua_online_rewrite_flush' ) === OUA_ONLINE_VERSION ) {
			return;
		}
		self::register_post_types();
		flush_rewrite_rules();
		update_option( 'oua_online_rewrite_flush', OUA_ONLINE_VERSION );
	}

	public static function register_post_types(): void {
		foreach ( OUA_Fields::GROUPS as $group => $config ) {
			list( $slug, $label, $rewrite, $icon ) = $config;

			register_post_type(
				$slug,
				array(
					'labels'       => array(
						'name'               => $label,
						'singular_name'      => 'Listing',
						'add_new_item'       => 'Add New Listing — ' . $label,
						'edit_item'          => 'Edit Listing',
						'view_item'          => 'View Listing',
						'search_items'       => 'Search ' . $label,
						'not_found'          => 'No ' . $label . ' listings found',
						'not_found_in_trash' => 'No ' . $label . ' listings found in Trash',
					),
					'public'       => true,
					'has_archive'  => true,
					'rewrite'      => array( 'slug' => $rewrite ),
					'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
					'menu_icon'    => 'dashicons-' . $icon,
					'show_in_rest' => true,
					'show_in_menu' => 'oua-online',
				)
			);
		}
	}

	public static function register_menu(): void {
		add_menu_page(
			'Ouachita Online',
			'Ouachita Online',
			'edit_posts',
			'oua-online',
			array( __CLASS__, 'render_dashboard' ),
			'dashicons-location-alt',
			31
		);
		add_submenu_page(
			'oua-online',
			'Ouachita Online — Directory',
			'Directory',
			'edit_posts',
			'oua-online',
			array( __CLASS__, 'render_dashboard' )
		);
	}

	public static function render_dashboard(): void {
		echo '<div class="wrap">';
		echo '<h1>Ouachita Online — Directory</h1>';
		echo '<p>Local business listings by industry. Each industry is a listing type; entries carry a Business Type (Schema.org LocalBusiness subtype) in their schema fields.</p>';
		echo '<table class="widefat striped"><thead><tr>';
		echo '<th>Industry</th><th>Schema Subtypes</th><th>Listings</th><th>Actions</th>';
		echo '</tr></thead><tbody>';

		foreach ( OUA_Fields::GROUPS as $group => $config ) {
			list( $slug, $label, , $icon ) = $config;
			$count    = wp_count_posts( $slug );
			$published = $count->publish ?? 0;
			$subs     = OUA_Fields::subtype_options( $group );
			$sub_count = max( 0, count( $subs ) - 1 );
			$edit_link = admin_url( 'edit.php?post_type=' . $slug );
			$new_link  = admin_url( 'post-new.php?post_type=' . $slug );

			printf(
				'<tr><td><span class="dashicons dashicons-%s" style="vertical-align:middle"></span> <strong>%s</strong></td><td>%d</td><td>%d</td><td><a href="%s" class="button button-small">View All</a> <a href="%s" class="button button-small button-primary">Add New</a></td></tr>',
				esc_attr( $icon ),
				esc_html( $label ),
				(int) $sub_count,
				(int) $published,
				esc_url( $edit_link ),
				esc_url( $new_link )
			);
		}

		echo '</tbody></table>';
		echo '</div>';
	}

	public static function add_siteorigin_post_types( array $post_types ): array {
		foreach ( OUA_Fields::cpt_slugs() as $slug ) {
			if ( ! in_array( $slug, $post_types, true ) ) {
				$post_types[] = $slug;
			}
		}
		return $post_types;
	}

	public static function sync_siteorigin_settings(): void {
		$settings = get_option( 'siteorigin_panels_settings' );
		if ( ! is_array( $settings ) ) {
			$settings = array();
		}
		$current = $settings['post-types'] ?? array( 'page', 'post' );
		if ( ! is_array( $current ) ) {
			$current = array( 'page', 'post' );
		}
		$changed = false;
		foreach ( OUA_Fields::cpt_slugs() as $slug ) {
			if ( ! in_array( $slug, $current, true ) ) {
				$current[] = $slug;
				$changed   = true;
			}
		}
		if ( $changed ) {
			$settings['post-types'] = $current;
			update_option( 'siteorigin_panels_settings', $settings );
		}
	}

	public static function load_template( string $template ): string {
		$slugs = OUA_Fields::cpt_slugs();
		foreach ( $slugs as $slug ) {
			if ( is_singular( $slug ) ) {
				$tpl = OUA_ONLINE_PATH . 'templates/single-oua-listing.php';
				if ( file_exists( $tpl ) ) {
					return $tpl;
				}
			}
		}
		foreach ( $slugs as $slug ) {
			if ( is_post_type_archive( $slug ) ) {
				$tpl = OUA_ONLINE_PATH . 'templates/archive-oua-listing.php';
				if ( file_exists( $tpl ) ) {
					return $tpl;
				}
			}
		}
		return $template;
	}

	public static function order_archives( WP_Query $query ): void {
		if ( is_admin() || ! $query->is_main_query() ) {
			return;
		}
		if ( ! $query->is_post_type_archive() && ! $query->is_singular() ) {
			return;
		}
		$pt = $query->get( 'post_type' );
		if ( ! is_string( $pt ) || ! OUA_Fields::is_our_cpt( $pt ) ) {
			return;
		}
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
	}

	public static function activate(): void {
		if ( OUA_Fields::metamanager_available() ) {
			self::register_post_types();
		}
		flush_rewrite_rules();
	}

	public static function deactivate(): void {
		flush_rewrite_rules();
	}
}
