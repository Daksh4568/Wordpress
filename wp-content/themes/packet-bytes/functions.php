<?php
/**
 * Packet Bytes WordPress Theme Functions
 * 
 * @package PacketBytes
 * @version 1.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme setup
 */
function packet_bytes_setup() {
    // Add theme support for various features
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('custom-logo');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Add support for custom background
    add_theme_support('custom-background', array(
        'default-color' => 'ffffff',
        'default-image' => '',
    ));
    
    // Add support for responsive embeds
    add_theme_support('responsive-embeds');
    
    // Add support for editor styles
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor-style.css');
    
    // Set image sizes for networking diagrams and posts
    set_post_thumbnail_size(800, 450, true); // Featured image
    add_image_size('packet-bytes-large', 1200, 675, true); // Large images
    add_image_size('packet-bytes-medium', 600, 400, true); // Medium images
    add_image_size('packet-bytes-small', 300, 200, true); // Small thumbnails
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Navigation', 'packet-bytes'),
        'footer' => __('Footer Navigation', 'packet-bytes'),
        'social' => __('Social Links', 'packet-bytes'),
    ));
    
    // Set content width
    if (!isset($content_width)) {
        $content_width = 800;
    }
}
add_action('after_setup_theme', 'packet_bytes_setup');

/**
 * Enqueue styles and scripts
 */
function packet_bytes_scripts() {
    $theme_version = wp_get_theme()->get('Version');
    
    // Main stylesheet
    wp_enqueue_style('packet-bytes-style', get_stylesheet_uri(), array(), $theme_version);
    
    // Custom CSS for additional styling
    wp_enqueue_style('packet-bytes-custom', get_template_directory_uri() . '/assets/css/custom.css', array('packet-bytes-style'), $theme_version);
    
    // Main JavaScript file
    wp_enqueue_script('packet-bytes-script', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), $theme_version, true);
    
    // Add conditional loading for single posts
    if (is_single()) {
        wp_enqueue_script('packet-bytes-single', get_template_directory_uri() . '/assets/js/single-post.js', array('jquery'), $theme_version, true);
    }
    
    // Localize script for AJAX
    wp_localize_script('packet-bytes-script', 'packet_bytes_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('packet_bytes_nonce'),
    ));
    
    // Enqueue comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'packet_bytes_scripts');

/**
 * Register widget areas
 */
function packet_bytes_widgets_init() {
    // Main sidebar
    register_sidebar(array(
        'name'          => __('Main Sidebar', 'packet-bytes'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here to appear in your sidebar.', 'packet-bytes'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    // Footer widgets
    for ($i = 1; $i <= 4; $i++) {
        register_sidebar(array(
            'name'          => sprintf(__('Footer Widget %d', 'packet-bytes'), $i),
            'id'            => 'footer-' . $i,
            'description'   => sprintf(__('Add widgets here to appear in footer column %d.', 'packet-bytes'), $i),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        ));
    }
}
add_action('widgets_init', 'packet_bytes_widgets_init');

/**
 * Custom post types for networking content
 */
function packet_bytes_custom_post_types() {
    // Practical Guides Post Type
    register_post_type('practical_guide', array(
        'labels' => array(
            'name' => __('Practical Guides', 'packet-bytes'),
            'singular_name' => __('Practical Guide', 'packet-bytes'),
            'menu_name' => __('Practical Guides', 'packet-bytes'),
            'add_new' => __('Add New Guide', 'packet-bytes'),
            'add_new_item' => __('Add New Practical Guide', 'packet-bytes'),
            'edit_item' => __('Edit Practical Guide', 'packet-bytes'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'comments'),
        'menu_icon' => 'dashicons-laptop',
        'rewrite' => array('slug' => 'practical'),
        'show_in_rest' => true,
    ));
    
    // Network Labs Post Type
    register_post_type('network_lab', array(
        'labels' => array(
            'name' => __('Network Labs', 'packet-bytes'),
            'singular_name' => __('Network Lab', 'packet-bytes'),
            'menu_name' => __('Network Labs', 'packet-bytes'),
            'add_new' => __('Add New Lab', 'packet-bytes'),
            'add_new_item' => __('Add New Network Lab', 'packet-bytes'),
            'edit_item' => __('Edit Network Lab', 'packet-bytes'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'comments'),
        'menu_icon' => 'dashicons-networking',
        'rewrite' => array('slug' => 'labs'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'packet_bytes_custom_post_types');

/**
 * Custom taxonomies for networking topics
 */
function packet_bytes_custom_taxonomies() {
    // Network Protocols Taxonomy
    register_taxonomy('network_protocol', array('post', 'practical_guide', 'network_lab'), array(
        'labels' => array(
            'name' => __('Network Protocols', 'packet-bytes'),
            'singular_name' => __('Network Protocol', 'packet-bytes'),
            'menu_name' => __('Protocols', 'packet-bytes'),
        ),
        'hierarchical' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'protocol'),
        'show_in_rest' => true,
    ));
    
    // Difficulty Level Taxonomy
    register_taxonomy('difficulty_level', array('practical_guide', 'network_lab'), array(
        'labels' => array(
            'name' => __('Difficulty Levels', 'packet-bytes'),
            'singular_name' => __('Difficulty Level', 'packet-bytes'),
            'menu_name' => __('Difficulty', 'packet-bytes'),
        ),
        'hierarchical' => false,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'difficulty'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'packet_bytes_custom_taxonomies');

/**
 * Add custom meta boxes
 */
function packet_bytes_add_meta_boxes() {
    add_meta_box(
        'packet_bytes_post_options',
        __('Post Options', 'packet-bytes'),
        'packet_bytes_post_options_callback',
        'post'
    );
    
    add_meta_box(
        'packet_bytes_practical_options',
        __('Practical Guide Options', 'packet-bytes'),
        'packet_bytes_practical_options_callback',
        'practical_guide'
    );
}
add_action('add_meta_boxes', 'packet_bytes_add_meta_boxes');

/**
 * Post options meta box callback
 */
function packet_bytes_post_options_callback($post) {
    wp_nonce_field('packet_bytes_save_meta', 'packet_bytes_meta_nonce');
    
    $featured = get_post_meta($post->ID, '_featured_post', true);
    $reading_time = get_post_meta($post->ID, '_reading_time', true);
    
    echo '<table class="form-table">';
    echo '<tr>';
    echo '<th><label for="featured_post">Featured Post</label></th>';
    echo '<td><input type="checkbox" id="featured_post" name="featured_post" value="1" ' . checked(1, $featured, false) . '> Mark as featured post</td>';
    echo '</tr>';
    echo '<tr>';
    echo '<th><label for="reading_time">Reading Time (minutes)</label></th>';
    echo '<td><input type="number" id="reading_time" name="reading_time" value="' . esc_attr($reading_time) . '" min="1" max="60"> Leave blank for auto-calculation</td>';
    echo '</tr>';
    echo '</table>';
}

/**
 * Practical guide options meta box callback
 */
function packet_bytes_practical_options_callback($post) {
    wp_nonce_field('packet_bytes_save_meta', 'packet_bytes_meta_nonce');
    
    $lab_duration = get_post_meta($post->ID, '_lab_duration', true);
    $required_equipment = get_post_meta($post->ID, '_required_equipment', true);
    $prerequisites = get_post_meta($post->ID, '_prerequisites', true);
    
    echo '<table class="form-table">';
    echo '<tr>';
    echo '<th><label for="lab_duration">Lab Duration</label></th>';
    echo '<td><input type="text" id="lab_duration" name="lab_duration" value="' . esc_attr($lab_duration) . '" placeholder="e.g., 2-3 hours" class="regular-text"></td>';
    echo '</tr>';
    echo '<tr>';
    echo '<th><label for="required_equipment">Required Equipment</label></th>';
    echo '<td><textarea id="required_equipment" name="required_equipment" rows="3" class="large-text" placeholder="List required hardware/software...">' . esc_textarea($required_equipment) . '</textarea></td>';
    echo '</tr>';
    echo '<tr>';
    echo '<th><label for="prerequisites">Prerequisites</label></th>';
    echo '<td><textarea id="prerequisites" name="prerequisites" rows="3" class="large-text" placeholder="Required knowledge/skills...">' . esc_textarea($prerequisites) . '</textarea></td>';
    echo '</tr>';
    echo '</table>';
}

/**
 * Save meta box data
 */
function packet_bytes_save_meta($post_id) {
    if (!isset($_POST['packet_bytes_meta_nonce']) || !wp_verify_nonce($_POST['packet_bytes_meta_nonce'], 'packet_bytes_save_meta')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    // Save post options
    $featured = isset($_POST['featured_post']) ? 1 : 0;
    update_post_meta($post_id, '_featured_post', $featured);
    
    if (isset($_POST['reading_time'])) {
        update_post_meta($post_id, '_reading_time', sanitize_text_field($_POST['reading_time']));
    }
    
    // Save practical guide options
    if (isset($_POST['lab_duration'])) {
        update_post_meta($post_id, '_lab_duration', sanitize_text_field($_POST['lab_duration']));
    }
    
    if (isset($_POST['required_equipment'])) {
        update_post_meta($post_id, '_required_equipment', sanitize_textarea_field($_POST['required_equipment']));
    }
    
    if (isset($_POST['prerequisites'])) {
        update_post_meta($post_id, '_prerequisites', sanitize_textarea_field($_POST['prerequisites']));
    }
}
add_action('save_post', 'packet_bytes_save_meta');

/**
 * Calculate reading time automatically
 */
function packet_bytes_calculate_reading_time($content = '') {
    if (empty($content)) {
        global $post;
        $content = $post->post_content;
    }
    
    $word_count = str_word_count(strip_tags($content));
    $reading_time = ceil($word_count / 200); // 200 words per minute average
    
    return $reading_time;
}

/**
 * Get reading time for a post
 */
function packet_bytes_get_reading_time($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    $reading_time = get_post_meta($post_id, '_reading_time', true);
    
    if (empty($reading_time)) {
        $content = get_post_field('post_content', $post_id);
        $reading_time = packet_bytes_calculate_reading_time($content);
        update_post_meta($post_id, '_reading_time', $reading_time);
    }
    
    return $reading_time;
}

/**
 * Custom excerpt length
 */
function packet_bytes_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'packet_bytes_excerpt_length');

/**
 * Custom excerpt more
 */
function packet_bytes_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'packet_bytes_excerpt_more');

/**
 * Add custom CSS classes to body
 */
function packet_bytes_body_classes($classes) {
    if (is_page_template('page-about.php')) {
        $classes[] = 'page-about';
    }
    
    if (is_page_template('page-contact.php')) {
        $classes[] = 'page-contact';
    }
    
    if (is_home() || is_front_page()) {
        $classes[] = 'homepage';
    }
    
    return $classes;
}
add_filter('body_class', 'packet_bytes_body_classes');

/**
 * Enhance search to include custom fields
 */
function packet_bytes_search_filter($query) {
    if (!is_admin() && $query->is_main_query() && $query->is_search()) {
        $query->set('post_type', array('post', 'practical_guide', 'network_lab'));
    }
}
add_action('pre_get_posts', 'packet_bytes_search_filter');

/**
 * Add structured data for SEO
 */
function packet_bytes_structured_data() {
    if (is_single()) {
        global $post;
        
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => get_the_title(),
            'datePublished' => get_the_date('c'),
            'dateModified' => get_the_modified_date('c'),
            'author' => array(
                '@type' => 'Person',
                'name' => get_the_author(),
            ),
            'publisher' => array(
                '@type' => 'Organization',
                'name' => get_bloginfo('name'),
                'logo' => array(
                    '@type' => 'ImageObject',
                    'url' => get_template_directory_uri() . '/assets/images/logo.png',
                ),
            ),
        );
        
        if (has_post_thumbnail()) {
            $schema['image'] = get_the_post_thumbnail_url(null, 'large');
        }
        
        echo '<script type="application/ld+json">' . json_encode($schema) . '</script>';
    }
}
add_action('wp_head', 'packet_bytes_structured_data');

/**
 * Optimize images for networking diagrams
 */
function packet_bytes_image_quality($quality, $mime_type) {
    // Higher quality for network diagrams and technical images
    if ($mime_type === 'image/jpeg') {
        return 90;
    }
    return $quality;
}
add_filter('wp_editor_set_quality', 'packet_bytes_image_quality', 10, 2);

/**
 * Add custom admin CSS
 */
function packet_bytes_admin_styles() {
    wp_enqueue_style('packet-bytes-admin', get_template_directory_uri() . '/assets/css/admin.css');
}
add_action('admin_enqueue_scripts', 'packet_bytes_admin_styles');

/**
 * Customize login page
 */
function packet_bytes_login_styles() {
    wp_enqueue_style('packet-bytes-login', get_template_directory_uri() . '/assets/css/login.css');
}
add_action('login_enqueue_scripts', 'packet_bytes_login_styles');

/**
 * Security enhancements
 */
// Remove WordPress version from head
remove_action('wp_head', 'wp_generator');

// Remove RSD link
remove_action('wp_head', 'rsd_link');

// Remove wlwmanifest link
remove_action('wp_head', 'wlwmanifest_link');

// Disable XML-RPC
add_filter('xmlrpc_enabled', '__return_false');

/**
 * Performance optimizations
 */
// Remove jQuery migrate
function packet_bytes_remove_jquery_migrate($scripts) {
    if (!is_admin() && isset($scripts->registered['jquery'])) {
        $script = $scripts->registered['jquery'];
        if ($script->deps) {
            $script->deps = array_diff($script->deps, array('jquery-migrate'));
        }
    }
}
add_action('wp_default_scripts', 'packet_bytes_remove_jquery_migrate');

/**
 * Theme customization options
 */
function packet_bytes_customize_register($wp_customize) {
    // Add color options
    $wp_customize->add_section('packet_bytes_colors', array(
        'title' => __('Packet Bytes Colors', 'packet-bytes'),
        'priority' => 30,
    ));
    
    $wp_customize->add_setting('primary_color', array(
        'default' => '#2563eb',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'primary_color', array(
        'label' => __('Primary Color', 'packet-bytes'),
        'section' => 'packet_bytes_colors',
    )));
}
add_action('customize_register', 'packet_bytes_customize_register');

/**
 * Newsletter subscription AJAX handler
 */
function packet_bytes_newsletter_subscription() {
    check_ajax_referer('packet_bytes_nonce', 'nonce');
    
    $email = sanitize_email($_POST['email']);
    
    if (!is_email($email)) {
        wp_die('Invalid email address');
    }
    
    // Here you would integrate with your newsletter service
    // For now, we'll just store it in options or send an email
    
    $subscribers = get_option('packet_bytes_subscribers', array());
    if (!in_array($email, $subscribers)) {
        $subscribers[] = $email;
        update_option('packet_bytes_subscribers', $subscribers);
        
        wp_send_json_success('Thank you for subscribing!');
    } else {
        wp_send_json_error('Email already subscribed');
    }
}
add_action('wp_ajax_newsletter_subscription', 'packet_bytes_newsletter_subscription');
add_action('wp_ajax_nopriv_newsletter_subscription', 'packet_bytes_newsletter_subscription');

?>