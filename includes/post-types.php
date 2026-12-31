<?php
/**
 * Custom Post Types & Taxonomies Registration
 *
 * Provides starter skeleton for corporate site CPTs.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// register corporate custom post types
add_action( 'init', 'dd_register_custom_post_types' );

function dd_register_custom_post_types() {
    // 1. Services CPT
    $service_labels = array(
        'name'          => _x( 'Services', 'post type general name', 'dd-theme' ),
        'singular_name' => _x( 'Service', 'post type singular name', 'dd-theme' ),
        'menu_name'     => _x( 'Services', 'admin menu', 'dd-theme' ),
        'add_new'       => _x( 'Add New', 'service', 'dd-theme' ),
        'add_new_item'  => __( 'Add New Service', 'dd-theme' ),
        'edit_item'     => __( 'Edit Service', 'dd-theme' ),
        'all_items'     => __( 'All Services', 'dd-theme' ),
    );

    $service_args = array(
        'labels'             => $service_labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'services' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-portfolio',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'show_in_rest'       => true,
    );

    register_post_type( 'service', $service_args );
}
