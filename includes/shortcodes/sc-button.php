<?php
// button shortcode
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_shortcode( 'dd_button', 'dd_button_shortcode' );

function dd_button_shortcode( $atts ) {
    $atts = shortcode_atts(
        array(
            'text'     => __( 'Learn More', 'dd-theme' ),
            'url'      => '#',
            'variant'  => 'primary', // primary, outline
            'size'     => 'md',    // sm, md
            'icon'     => '',      // e.g. arrow-right
            'icon_pos' => 'right', // left, right
            'class'    => '',
        ),
        $atts,
        'dd_button'
    );

    return dd_get_button_html( $atts );
}
