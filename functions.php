<?php
// theme constants
define( 'THEME_VERSION', '1.0.0' );
define( 'THEME_DIR', get_template_directory() );
define( 'TEMPLATE_URL', get_stylesheet_directory_uri() );
define( 'ASSET_URL', TEMPLATE_URL . '/assets/' );
define( 'ASSET_VERSION', ( defined( 'WP_DEBUG' ) && WP_DEBUG ) ? time() : THEME_VERSION );
define( 'IS_SCSS_COMPILE', true );

// composer autoloader
if ( file_exists( THEME_DIR . '/vendor/autoload.php' ) ) {
    require_once THEME_DIR . '/vendor/autoload.php';
}

// includes
$theme_includes = array(
    'includes/helpers.php',
    'includes/post-types.php',
    'includes/dashboard.php',
    'includes/acf.php',
    'includes/tools/scss-compiler.php',
);

foreach ( $theme_includes as $inc_file ) {
    $file_path = THEME_DIR . '/' . $inc_file;
    if ( file_exists( $file_path ) ) {
        require_once $file_path;
    }
}

if ( did_action( 'elementor/loaded' ) || defined( 'ELEMENTOR_VERSION' ) ) {
    require_once THEME_DIR . '/includes/elementor/register.php';
}

// shortcodes
foreach ( glob( THEME_DIR . '/includes/shortcodes/*.php' ) as $shortcode_file ) {
    require_once $shortcode_file;
}
unset( $shortcode_file );

// deregister unnecessary scripts
if ( ! is_admin() ) {
    add_action( 'init', 'dd_init_scripts', 10 );
}
function dd_init_scripts() {
    wp_deregister_script( 'wp-embed' );
    wp_deregister_script( 'comment-reply' );
}

// enqueue scripts and styles
add_action( 'wp_enqueue_scripts', 'dd_enqueue_scripts', 10 );
function dd_enqueue_scripts() {
    $js_path  = ASSET_URL . 'js';
    $css_path = ASSET_URL . 'css';

    $main_css_file = THEME_DIR . '/assets/css/main.min.css';
    $main_css_ver  = file_exists( $main_css_file ) ? filemtime( $main_css_file ) : ASSET_VERSION;

    $css_libs = array(
        array( 'google-fonts', 'https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300..700;1,9..40,300..700&family=Plus+Jakarta+Sans:ital,wght@0,300..700;1,300..700&display=swap', array(), null, 'all' ),
        array( 'bootstrap', $css_path . '/vendors/bootstrap.min.css', array(), null, 'all' ),
        array( 'main', $css_path . '/main.min.css', array(), $main_css_ver, 'all' ),
        array( 'theme', TEMPLATE_URL . '/style.css', array( 'main' ), ASSET_VERSION, 'all' ),
    );

    $js_file = THEME_DIR . '/assets/js/script.js';
    $js_uri  = $js_path . '/script.js';
    $js_ver  = file_exists( $js_file ) ? filemtime( $js_file ) : ASSET_VERSION;

    $js_libs = array(
        array( 'bootstrap', $js_path . '/vendors/bootstrap.min.js', array(), null, true ),
    );

    foreach ( $css_libs as $lib ) {
        wp_enqueue_style( $lib[0], $lib[1], $lib[2], $lib[3], $lib[4] );
    }

    foreach ( $js_libs as $lib ) {
        wp_enqueue_script( $lib[0], $lib[1], $lib[2], $lib[3], $lib[4] );
    }

    wp_enqueue_script_module(
        'main',
        $js_uri,
        array(),
        $js_ver
    );

    // localized config
    $theme_config = array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'site_nonce' ),
    );

    wp_enqueue_script( 'jquery' );

    wp_add_inline_script(
        'jquery',
        'window.themeConfig = ' . wp_json_encode( $theme_config ) . ';',
        'after'
    );
}

// theme setup
add_action( 'after_setup_theme', 'dd_theme_setup' );
function dd_theme_setup() {
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'nav-menus' );
    add_theme_support( 'post-thumbnails' );
    add_post_type_support( 'page', 'excerpt' );
}

// navigation menus
add_action( 'init', 'dd_register_nav_menus' );
function dd_register_nav_menus() {
    register_nav_menus( array(
        'main'    => __( 'Main', 'dd-theme' ),
        'helpful' => __( 'Helpful Info', 'dd-theme' ),
        'privacy' => __( 'Privacy Info', 'dd-theme' ),
    ) );
}

// acf init
add_action( 'acf/init', 'dd_acf_init' );
function dd_acf_init() {
    if ( function_exists( 'acf_update_setting' ) ) {
        acf_update_setting( 'google_api_key', 'AIzaSyC44n4EJxputPRoWzorOaszqW-dFoVN8UE' );
    }
}