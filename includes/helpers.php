<?php
// theme helper functions

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// allow svg upload to media library
add_filter( 'upload_mimes', 'dd_allow_svg_to_media_library' );
function dd_allow_svg_to_media_library( $file_types ) {
    $file_types['svg'] = 'image/svg+xml';
    return $file_types;
}

// disable default rest endpoints for guests
add_filter( 'rest_endpoints', 'dd_disable_default_endpoints' );
function dd_disable_default_endpoints( $endpoints ) {
    $endpoints_to_remove = array(
        '/oembed/1.0',
        '/wp/v2/users',
        '/wp/v2/comments',
        '/wp/v2/settings',
        '/wp/v2/themes',
        '/wp/v2/blocks',
    );

    if ( ! is_user_logged_in() ) {
        foreach ( $endpoints_to_remove as $rem_endpoint ) {
            foreach ( $endpoints as $maybe_endpoint => $object ) {
                if ( stripos( $maybe_endpoint, $rem_endpoint ) !== false ) {
                    unset( $endpoints[$maybe_endpoint] );
                }
            }
        }
    }

    return $endpoints;
}

// disable xmlrpc for security
add_filter( 'xmlrpc_enabled', '__return_false' );

// load inline svg from assets/icons/ with static cache
function dd_get_icon( $icon_name ) {
    static $cache = array();

    $clean_name = sanitize_file_name( $icon_name );
    $base_name  = pathinfo( $clean_name, PATHINFO_FILENAME );

    if ( isset( $cache[$base_name] ) ) {
        return $cache[$base_name];
    }

    $file_path = THEME_DIR . '/assets/icons/' . $base_name . '.svg';
    if ( file_exists( $file_path ) ) {
        $svg               = file_get_contents( $file_path );
        $cache[$base_name] = $svg;
        return $svg;
    }

    return '';
}

// render button markup
function dd_get_button_html( $args = array() ) {
    $args = is_array( $args ) ? $args : array();

    $text    = isset( $args['text'] ) ? $args['text'] : __( 'Learn More', 'dd-theme' );
    $url     = isset( $args['url'] ) ? $args['url'] : '#';
    $variant = ! empty( $args['variant'] ) ? sanitize_html_class( $args['variant'] ) : 'primary';
    if ( 'solid' === $variant ) {
        $variant = 'primary';
    }
    $size     = ! empty( $args['size'] ) ? sanitize_html_class( $args['size'] ) : 'md';
    $class    = ! empty( $args['class'] ) ? ' ' . esc_attr( $args['class'] ) : '';
    $icon     = ! empty( $args['icon'] ) ? $args['icon'] : '';
    $icon_pos = isset( $args['icon_pos'] ) && in_array( $args['icon_pos'], array( 'left', 'right' ), true ) ? $args['icon_pos'] : 'right';
    $target   = ! empty( $args['target'] ) ? ' target="' . esc_attr( $args['target'] ) . '"' : '';
    $rel      = ! empty( $args['rel'] ) ? ' rel="' . esc_attr( $args['rel'] ) . '"' : '';
    $is_btn   = ! empty( $args['is_button'] );
    $type     = ! empty( $args['type'] ) ? esc_attr( $args['type'] ) : 'button';
    $disabled = ! empty( $args['disabled'] ) ? ' disabled' : '';

    $classes = array( 'dd-btn', 'btn' );
    if ( $variant ) {
        $classes[] = 'dd-btn--' . $variant;
        $classes[] = 'btn--' . $variant;
    }
    if ( $size ) {
        $classes[] = 'dd-btn--' . $size;
        $classes[] = 'btn--' . $size;
    }

    $icon_html = '';
    if ( ! empty( $icon ) ) {
        if ( strpos( $icon, '<svg' ) !== false ) {
            $icon_html = '<span class="dd-btn__icon btn__icon">' . $icon . '</span>';
        } else {
            $svg = dd_get_icon( $icon );
            if ( $svg ) {
                $icon_html = '<span class="dd-btn__icon btn__icon">' . $svg . '</span>';
            }
        }
    }

    $label_html = '<span class="dd-btn__label btn__label">' . esc_html( $text ) . '</span>';
    $inner_html = ( $icon_pos === 'left' ) ? ( $icon_html . $label_html ) : ( $label_html . $icon_html );

    $class_attr = implode( ' ', $classes ) . $class;

    if ( $is_btn ) {
        return sprintf(
            '<button type="%s" class="%s"%s>%s</button>',
            $type,
            esc_attr( $class_attr ),
            $disabled,
            $inner_html
        );
    }

    return sprintf(
        '<a href="%s" class="%s"%s%s%s>%s</a>',
        esc_url( $url ),
        esc_attr( $class_attr ),
        $target,
        $rel,
        $disabled ? ' aria-disabled="true" tabindex="-1"' : '',
        $inner_html
    );
}

function dd_button( $args = array(), $echo = true ) {
    $html = dd_get_button_html( $args );
    if ( $echo ) {
        echo $html;
        return '';
    }
    return $html;
}

// generate phone or email links
function dd_contact_links( $contact, $type = 'phone' ) {
    if ( empty( $contact ) ) {
        return '';
    }

    $items = array_filter( array_map( 'trim', explode( ',', $contact ) ) );
    $links = [];

    foreach ( $items as $item ) {
        if ( 'email' === $type ) {
            if ( ! is_email( $item ) ) {
                continue;
            }

            $links[] = sprintf(
                '<a href="mailto:%s">%s</a>',
                esc_attr( $item ),
                esc_html( $item )
            );
        } else {
            $tel_number = preg_replace( '/[^0-9+]/', '', $item );

            if ( empty( $tel_number ) ) {
                continue;
            }

            $links[] = sprintf(
                '<a href="tel:%s">%s</a>',
                esc_attr( $tel_number ),
                esc_html( $item )
            );
        }
    }

    return implode( '<span class="separator">, </span>', $links );
}
