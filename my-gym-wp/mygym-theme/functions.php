<?php
function mygym_enqueue_styles() {
    wp_enqueue_style('mygym-google-fonts', 'https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Open+Sans:wght@400;500;600;700&display=swap', array(), null);
    wp_enqueue_style('mygym-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css', array(), '6.5.0');
    wp_enqueue_style('mygym-main-style', get_template_directory_uri() . '/assets/css/main.css', array(), '1.0.0');
    wp_enqueue_style('mygym-style', get_stylesheet_uri(), array('mygym-main-style'), '1.0.0');
}

function mygym_enqueue_scripts() {
    wp_enqueue_script('mygym-main-js', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true);
}

add_action('wp_enqueue_scripts', 'mygym_enqueue_styles');
add_action('wp_enqueue_scripts', 'mygym_enqueue_scripts');

function mygym_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'mygym'),
        'footer'  => __('Footer Menu', 'mygym'),
    ));
}

add_action('after_setup_theme', 'mygym_theme_setup');

function mygym_default_menu() {
    $pages = get_pages(array('sort_column' => 'menu_order'));
    if ($pages) {
        echo '<ul id="navLinks" class="nav-links">';
        foreach ($pages as $page) {
            echo '<li><a href="' . esc_url(get_permalink($page->ID)) . '">' . esc_html($page->post_title) . '</a></li>';
        }
        echo '</ul>';
    }
}

function mygym_widgets_init() {
    register_sidebar(array(
        'name'          => __('Footer Widget Area', 'mygym'),
        'id'            => 'footer-widget',
        'description'   => __('Widget area for the footer', 'mygym'),
        'before_widget' => '<div class="widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ));
}

add_action('widgets_init', 'mygym_widgets_init');

function mygym_customize_register($wp_customize) {
    $wp_customize->add_section('mygym_contact_info', array(
        'title'    => __('Contact Information', 'mygym'),
        'priority' => 30,
    ));

    $wp_customize->add_setting('mygym_phone', array(
        'default'           => '9242110336',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('mygym_phone', array(
        'label'   => __('Phone Number', 'mygym'),
        'section' => 'mygym_contact_info',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('mygym_address', array(
        'default'           => '663, 10th Cross, Mysore',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('mygym_address', array(
        'label'   => __('Address', 'mygym'),
        'section' => 'mygym_contact_info',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('mygym_monthly_price', array(
        'default'           => '1,500',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('mygym_monthly_price', array(
        'label'   => __('Monthly Membership Price', 'mygym'),
        'section' => 'mygym_contact_info',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('mygym_quarterly_price', array(
        'default'           => '3,000',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('mygym_quarterly_price', array(
        'label'   => __('Quarterly Membership Price', 'mygym'),
        'section' => 'mygym_contact_info',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('mygym_yearly_price', array(
        'default'           => '8,000',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('mygym_yearly_price', array(
        'label'   => __('Yearly Membership Price', 'mygym'),
        'section' => 'mygym_contact_info',
        'type'    => 'text',
    ));
}

add_action('customize_register', 'mygym_customize_register');
