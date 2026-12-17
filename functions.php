<?php
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/functions/theme-language.php';
Araz_Gray_Theme_Language::register( 'grayboy', __DIR__ );

function grayboy_setup() {
    load_theme_textdomain( 'grayboy', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );
    register_nav_menu( 'top', __( 'Navigation Menu', 'grayboy' ) );
    register_nav_menu( 'bottom', __( 'Footer Menu', 'grayboy' ) );
    add_image_size( 'grayboy-gallery', 360, 360, true );
}
add_action( 'after_setup_theme', 'grayboy_setup' );

function grayboy_assets() {
    $version = wp_get_theme( get_template() )->get( 'Version' );
    $uri = get_template_directory_uri() . '/';
    $dependencies = array();

    wp_enqueue_style( 'grayboy', $uri . 'style.css', $dependencies, $version );
    wp_enqueue_style( 'grayboy-layout', $uri . 'assets/css/layout.css', array( 'grayboy' ), $version );

    if ( is_child_theme() ) {
        wp_enqueue_style( 'grayboy-child', get_stylesheet_uri(), array( 'grayboy-layout' ), wp_get_theme()->get( 'Version' ) );
    }
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'grayboy_assets' );

function grayboy_head() {
    if ( ! has_site_icon() && is_file( get_theme_file_path( 'assets/img/icon.ico' ) ) ) {
        printf( '<link rel="icon" href="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/img/icon.ico' ) ) );
    }
    if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' )
        || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' ) ) {
        return;
    }

    $description = '';
    if ( is_home() || is_front_page() ) {
        $description = get_bloginfo( 'description' );
    } elseif ( is_singular() ) {
        $post = get_queried_object();
        if ( $post instanceof WP_Post && 'publish' === $post->post_status && '' === $post->post_password ) {
            $description = get_the_excerpt( $post );
        }
    } elseif ( is_category() || is_tag() ) {
        $description = term_description();
    }
    $description = apply_filters( 'grayboy_meta_description', wp_trim_words( strip_shortcodes( $description ), 28 ) );
    if ( is_string( $description ) && '' !== trim( $description ) ) {
        printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
    }
}
add_action( 'wp_head', 'grayboy_head', 5 );

function grayboy_widgets() {
    register_sidebar( array(
        'name'          => __( 'Sidebar', 'grayboy' ),
        'id'            => 'sidebar',
        'before_widget' => '<div class="item">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'grayboy_widgets' );

require get_template_directory() . '/functions/gallery.php';

function grayboy_lastupdate() {
    return esc_html( get_the_date( 'l, M jS, Y' ) );
}
add_shortcode( 'lastupdate', 'grayboy_lastupdate' );

function grayboy_comment( $comment, $args, $depth ) {
    ?>
    <div <?php comment_class( 'commentitem', $comment ); ?> id="comment-<?php comment_ID(); ?>">
        <span class="author" dir="auto"><?php echo esc_html( get_comment_author( $comment ) ); ?>:</span>
        <div dir="auto">
            <?php comment_text( $comment ); ?>
            <?php if ( '0' === $comment->comment_approved ) : ?>
                <i><?php esc_html_e( 'Your comment is awaiting moderation', 'rebellion' ); ?></i>
            <?php endif; ?>
            <?php comment_reply_link( array_merge( $args, array( 'depth' => $depth, 'max_depth' => $args['max_depth'] ) ), $comment ); ?>
        </div>
    <?php
}
