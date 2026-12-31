<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'elementor/elements/categories_registered', function ( $manager ) {
    $manager->add_category( 'dd-theme', array(
        'title' => 'Digital Dots',
        'icon'  => 'eicon-font',
    ) );
} );

add_action( 'elementor/widgets/register', function ( $widgets ) {
    // file name => class name
    $list = array(
        'button' => 'DD_Elementor_Button',
    );

    foreach ( $list as $file => $class ) {
        require_once __DIR__ . "/widgets/{$file}.php";
        $widgets->register( new $class() );
    }
} );