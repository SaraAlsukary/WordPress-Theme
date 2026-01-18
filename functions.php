<?php

/* Theme Support */
function bloggy_theme_support() {
    add_theme_support('title-tag');
    add_theme_support('custom-logo');
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'bloggy_theme_support');

function bloggy_menus() {
    // $locations = [
    //     'primary' => 'Desktop Primary Left Sidebar',
    //     'footer'  => 'Footer Menu Items'
    // ];
    $locations = array(
        'primary' => 'Desktop Primary Left Sidebar',
        'footer'  => 'Footer Menu Items'
        
    );
    register_nav_menus($locations);
}

add_action('init', 'bloggy_menus');
/* Enqueue Styles */
function bloggy_enqueue_styles() {
    $version = wp_get_theme()->get('version');

    wp_enqueue_style(
        'bloggy-bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css',
        [],
        '5.3.2'
    );

    wp_enqueue_style(
        'bloggy-fontawesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
        [],
        '6.4.0'
    );

    wp_enqueue_style(
        'bloggy-style',
        get_stylesheet_uri(),
        ['bloggy-bootstrap'],
        $version
    );
}
add_action('wp_enqueue_scripts', 'bloggy_enqueue_styles');


/* Enqueue Scripts */
function bloggy_enqueue_scripts() {
    $version = wp_get_theme()->get('version');

    wp_enqueue_script(
        'bloggy-bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js',
        [],
        '5.3.2',
        true
    );

    wp_enqueue_script(
        'bloggy-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        $version,
        true
    );
}
add_action('wp_enqueue_scripts', 'bloggy_enqueue_scripts');


function bloggy_widget_areas() {
    register_sidebar(
        array(
            'before_title'  => '',
            'after_title'   => '',
            'before_widget' => '<ul class="social-list list-inline py-3 mx-auto">',
            'after_widget'  => '</ul>',
            'name'           => 'Sidebar Area',
            'id'            => 'sidebar-1',
            "description"   => 'Sidebar widget area'
        )
    );
        register_sidebar(
        array(
            'before_title'  => '',
            'after_title'   => '',
            'before_widget' => '',
            'after_widget'  => '',
            'name'           => 'Footer Area',
            'id'            => 'footer-1',
            "description"   => 'Footer widget area'
        )
    );
}
add_action('widgets_init', 'bloggy_widget_areas');