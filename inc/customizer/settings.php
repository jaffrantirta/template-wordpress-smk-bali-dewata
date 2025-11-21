<?php
/**
 * Customizer Settings & Controls
 *
 * Registers all customizer sections, settings, and controls
 * for front page customization
 *
 * @package Visit_Padar_Island
 * @since 1.0.0
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Customizer Settings
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object
 */
function visit_padar_island_customize_register($wp_customize) {

    // ===== FRONT PAGE SETTINGS SECTION =====
    $wp_customize->add_section('frontpage_settings', array(
        'title'       => __('Front Page Settings', 'visit-padar-island'),
        'description' => __('Customize front page images and content', 'visit-padar-island'),
        'priority'    => 30,
    ));

    // ===== LOGO IMAGE =====
    $wp_customize->add_setting('logo_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'logo_image_control', array(
        'label'       => __('Logo Image', 'visit-padar-island'),
        'description' => __('Upload your site logo (recommended: 256x256px)', 'visit-padar-island'),
        'section'     => 'frontpage_settings',
        'settings'    => 'logo_image',
        'priority'    => 5,
    )));

    // ===== HERO SECTION =====
    $wp_customize->add_setting('hero_background_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'hero_background_image_control', array(
        'label'       => __('Hero Background Image', 'visit-padar-island'),
        'description' => __('Upload hero background image (recommended: 1920x1080px)', 'visit-padar-island'),
        'section'     => 'frontpage_settings',
        'settings'    => 'hero_background_image',
        'priority'    => 10,
    )));

    // ===== LUXURY TOURS SECTION (6 Images) =====
    $tours = array(
        'day_trip' => 'Padar Island Day Trip',
        'liveaboard' => 'Liveaboard Experience',
        'honeymoon' => 'Honeymoon Tours',
        'private_charter' => 'Private Charter',
        'family_tour' => 'Family Experiences',
        'photography_tour' => 'Photography Tours'
    );

    $priority = 20;
    foreach ($tours as $key => $label) {
        $wp_customize->add_setting("tour_{$key}_image", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        ));

        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "tour_{$key}_image_control", array(
            'label'       => sprintf(__('%s Image', 'visit-padar-island'), $label),
            'description' => sprintf(__('Upload image for %s (recommended: 800x600px)', 'visit-padar-island'), $label),
            'section'     => 'frontpage_settings',
            'settings'    => "tour_{$key}_image",
            'priority'    => $priority,
        )));

        $priority += 5;
    }

    // ===== DESTINATIONS GALLERY SECTION (Multiple Images) =====
    $wp_customize->add_setting('gallery_images', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Multiple_Images_Control($wp_customize, 'gallery_images_control', array(
        'label'       => __('Destinations Gallery Images', 'visit-padar-island'),
        'description' => __('Upload multiple images for destinations gallery (recommended: 1200x800px each)', 'visit-padar-island'),
        'section'     => 'frontpage_settings',
        'settings'    => 'gallery_images',
        'priority'    => 100,
    )));

    // ===== FINAL CTA SECTION =====
    $wp_customize->add_setting('cta_background_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'cta_background_image_control', array(
        'label'       => __('Final CTA Background Image', 'visit-padar-island'),
        'description' => __('Upload background image for final CTA section (recommended: 1920x1080px)', 'visit-padar-island'),
        'section'     => 'frontpage_settings',
        'settings'    => 'cta_background_image',
        'priority'    => 110,
    )));

    // ===== FOOTER PARTNERS SECTION =====
    $wp_customize->add_setting('footer_partners', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Footer_Partners_Control($wp_customize, 'footer_partners_control', array(
        'label'       => __('Footer Partner Logos', 'visit-padar-island'),
        'description' => __('Add partner logos with URLs (recommended: 256x256px each)', 'visit-padar-island'),
        'section'     => 'frontpage_settings',
        'settings'    => 'footer_partners',
        'priority'    => 120,
    )));
}
add_action('customize_register', 'visit_padar_island_customize_register');
