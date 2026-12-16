<?php
/**
 * Theme setup and frontend assets.
 *
 * @package Grayboy
 */

defined( 'ABSPATH' ) || exit;

function grayboy_setup() {
	load_theme_textdomain( 'grayboy', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'editor.css' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	register_nav_menus( array( 'primary' => __( 'Primary navigation', 'grayboy' ) ) );
	register_nav_menu( 'top', __( 'Legacy navigation', 'grayboy' ) );
}
add_action( 'after_setup_theme', 'grayboy_setup' );

function grayboy_assets() {
	$version = wp_get_theme( get_template() )->get( 'Version' );
	wp_enqueue_style( 'grayboy-core', get_template_directory_uri() . '/theme-core.css', array(), $version );
	wp_enqueue_style( 'grayboy', get_template_directory_uri() . '/style.css', array( 'grayboy-core' ), $version );
	if ( is_child_theme() ) {
		wp_enqueue_style( 'grayboy-child', get_stylesheet_uri(), array( 'grayboy' ), wp_get_theme()->get( 'Version' ) );
	}
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'grayboy_assets' );

/**
 * Supply a description when the theme owns it. WordPress owns the title and site icon.
 */
function grayboy_description() {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ||
		defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' ) ) {
		return;
	}

	$description = '';
	if ( is_front_page() || is_home() ) {
		$description = get_bloginfo( 'description' );
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post && 'publish' === $post->post_status && '' === $post->post_password ) {
			$description = get_the_excerpt( $post );
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$description = term_description();
	}

	$description = apply_filters( 'grayboy_meta_description', wp_trim_words( strip_shortcodes( $description ), 28 ) );
	if ( is_string( $description ) && '' !== trim( $description ) ) {
		printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $description ) );
	}
}
add_action( 'wp_head', 'grayboy_description', 5 );

function grayboy_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'Sidebar', 'grayboy' ),
			'id'            => 'sidebar',
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2>',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'grayboy_widgets' );

function grayboy_lastupdate() {
	return esc_html( get_the_date() );
}
add_shortcode( 'lastupdate', 'grayboy_lastupdate' );
