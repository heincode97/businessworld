<?php
// head cleanup
remove_action( 'wp_head', 'feed_links_extra', 3 );
remove_action( 'wp_head', 'feed_links', 2 );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'index_rel_link' );
remove_action( 'wp_head', 'parent_post_rel_link', 10, 0 );
remove_action( 'wp_head', 'start_post_rel_link', 10, 0 );
remove_action( 'wp_head', 'adjacent_posts_rel_link', 10, 0 );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wp_shortlink_wp_head', 10, 0 );
remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links', 10 );

// disable emojis
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );

// allow html in descriptions
$html_filters = array( 'pre_term_description', 'pre_link_description', 'pre_link_notes', 'pre_user_description' );
foreach ( $html_filters as $filter ) {
    remove_filter( $filter, 'wp_filter_kses' );
}

// disable admin bar on frontend
add_filter( 'show_admin_bar', '__return_false' );

// dashboard customization: zeus has full access, all other users get simplified client view
add_action( 'init', 'dd_customise_dashboard' );
function dd_customise_dashboard() {
    if ( ! is_user_logged_in() ) {
        return;
    }

    $current_user = wp_get_current_user();

    if ( $current_user->user_login !== 'zeus' ) {
        add_action( 'admin_menu', 'dd_remove_menu_items', 999 );
        add_action( 'admin_menu', 'dd_remove_submenus', 999 );
        add_action( 'wp_dashboard_setup', 'dd_remove_dashboard_widgets' );
        add_action( 'admin_bar_menu', 'dd_remove_admin_bar_items', 100 );
    } else {
        add_action( 'admin_menu', 'dd_remove_superadmin_menu' );
    }
}

// remove superadmin only menu
function dd_remove_superadmin_menu() {
    remove_menu_page( 'ot-settings' );
}

// remove admin bar items for non-zeus users
function dd_remove_admin_bar_items( $wp_admin_bar ) {
    $wp_admin_bar->remove_node( 'my-sites' );
    $wp_admin_bar->remove_node( 'wpseo-menu' );
    $wp_admin_bar->remove_node( 'new-content' );
}

// remove menu items for non-zeus users
function dd_remove_menu_items() {
    $restricted_slugs = array(
        'index.php',
        'link-manager.php',
        'plugins.php',
        'tools.php',
        'options-general.php',
        'users.php',
        'edit-comments.php',
        'edit.php?post_type=acf-field-group',
        'wpseo_dashboard',
        'ot-settings',
        'wpcf7',
        'toolset-dashboard',
        'Wordfence',
        'wpfastestcacheoptions',
    );
    foreach ( $restricted_slugs as $slug ) {
        remove_menu_page( $slug );
    }

    // fallback removal by menu label for third-party plugins
    global $menu;
    if ( ! empty( $menu ) && is_array( $menu ) ) {
        $restricted_labels = array( 'Links', 'Plugins', 'Tools', 'SEO', 'Option Tree', 'Users', 'Settings', 'Comments', 'Options', 'Currencyr' );
        foreach ( $menu as $key => $item ) {
            if ( ! empty( $item[0] ) ) {
                $name  = trim( strip_tags( (string) $item[0] ) );
                $parts = explode( ' ', $name );
                if ( in_array( $parts[0], $restricted_labels, true ) ) {
                    unset( $menu[$key] );
                }
            }
        }
    }
}

// remove submenus for non-zeus users
function dd_remove_submenus() {
    global $submenu;

    unset( $submenu['index.php'][10] ); // updates
    unset( $submenu['themes.php'][5] ); // themes
    unset( $submenu['themes.php'][7] ); // widgets
    unset( $submenu['edit.php'][16] ); // tags

    remove_submenu_page( 'themes.php', 'themes.php' );
    remove_submenu_page( 'themes.php', 'widgets.php' );
    remove_submenu_page( 'themes.php', 'theme-editor.php' );
    remove_submenu_page( 'edit.php', 'edit-tags.php?taxonomy=post_tag' );
    remove_action( 'admin_menu', '_add_themes_utility_last', 101 );
}

// remove dashboard widgets for non-zeus users
function dd_remove_dashboard_widgets() {
    global $wp_meta_boxes;
    unset( $wp_meta_boxes['dashboard']['normal']['core']['dashboard_plugins'] );
    unset( $wp_meta_boxes['dashboard']['normal']['core']['dashboard_recent_comments'] );
    unset( $wp_meta_boxes['dashboard']['normal']['core']['dashboard_incoming_links'] );
    unset( $wp_meta_boxes['dashboard']['side']['core']['dashboard_primary'] );
    unset( $wp_meta_boxes['dashboard']['side']['core']['dashboard_secondary'] );
    unset( $wp_meta_boxes['dashboard']['side']['core']['dashboard_recent_drafts'] );
    unset( $wp_meta_boxes['dashboard']['side']['core']['dashboard_quick_press'] );
}

// admin footer text
add_filter( 'admin_footer_text', 'dd_admin_footer_text' );
function dd_admin_footer_text() {
    return '<span id="footer-thankyou">Crafted and maintained by <a href="https://www.digitaldots.com.mm" target="_blank" rel="noopener">Digital Dots</a> &bull; Need help? <a href="mailto:support@digitaldots.com.mm">Contact Support</a></span>';
}

// login url and text
add_filter( 'login_headerurl', fn () => home_url( '/' ) );
add_filter( 'login_headertext', fn () => get_bloginfo( 'name' ) );

// login custom styles and agency credit
add_action( 'login_head', 'dd_custom_login_assets' );
function dd_custom_login_assets() {
    $css_file = THEME_DIR . '/assets/css/login.css';
    if ( file_exists( $css_file ) ) {
        echo '<link rel="stylesheet" href="' . esc_url( TEMPLATE_URL . '/assets/css/login.css' ) . '" />';
    }

    $logo_url = TEMPLATE_URL . '/assets/images/login-client-logo.png';

    if ( function_exists( 'get_field' ) ) {
        $site_logo = get_field( 'general_setting_logo', 'option' );
        if ( ! empty( $site_logo ) ) {
            $logo_url = is_array( $site_logo ) ? $site_logo['url'] : $site_logo;
        }
    }

    if ( $logo_url ) {
        echo '<style>.login h1 a { background-image: url(' . esc_url( $logo_url ) . ') !important; }</style>';
    }
    ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var nav = document.querySelector('#login #nav');
            if (nav) {
                var link = '<a class="ce" href="https://digitaldots.com.mm" target="_blank" rel="noopener" title="Digital Dots Creative Digital Agency Located in Yangon">Digital Dots</a>';
                nav.insertAdjacentHTML('beforeend', link);
            }
        });
    </script>
    <?php
}