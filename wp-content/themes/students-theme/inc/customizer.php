<?php
/**
 * Students Theme Theme Customizer
 *
 * @package Students_Theme
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function students_theme_customize_register($wp_customize) {
    $wp_customize->get_setting('blogname')->transport         = 'postMessage';
    $wp_customize->get_setting('blogdescription')->transport  = 'postMessage';
    $wp_customize->get_setting('header_textcolor')->transport = 'postMessage';

    if (isset($wp_customize->selective_refresh)) {
        $wp_customize->selective_refresh->add_partial(
            'blogname',
            array(
                'selector'        => '.site-title a',
                'render_callback' => 'students_theme_customize_partial_blogname',
            )
        );
        $wp_customize->selective_refresh->add_partial(
            'blogdescription',
            array(
                'selector'        => '.site-description',
                'render_callback' => 'students_theme_customize_partial_blogdescription',
            )
        );
    }

    // Add custom section for Students Theme settings
    $wp_customize->add_section(
        'students_theme_options',
        array(
            'title'    => __('Students Theme Options', 'students-theme'),
            'priority' => 30,
        )
    );

    // Add setting for primary color
    $wp_customize->add_setting(
        'primary_color',
        array(
            'default'           => '#667eea',
            'sanitize_callback' => 'sanitize_hex_color',
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'primary_color',
            array(
                'label'   => __('Primary Color', 'students-theme'),
                'section' => 'students_theme_options',
            )
        )
    );

    // Add setting for secondary color
    $wp_customize->add_setting(
        'secondary_color',
        array(
            'default'           => '#764ba2',
            'sanitize_callback' => 'sanitize_hex_color',
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'secondary_color',
            array(
                'label'   => __('Secondary Color', 'students-theme'),
                'section' => 'students_theme_options',
            )
        )
    );

    // Add setting for footer text
    $wp_customize->add_setting(
        'footer_text',
        array(
            'default'           => __('© 2024 Students Theme. All rights reserved.', 'students-theme'),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'footer_text',
        array(
            'label'   => __('Footer Text', 'students-theme'),
            'section' => 'students_theme_options',
            'type'    => 'text',
        )
    );

    // Add setting for contact information
    $wp_customize->add_setting(
        'contact_address',
        array(
            'default'           => __('123 Education Street, City, State 12345', 'students-theme'),
            'sanitize_callback' => 'sanitize_textarea_field',
        )
    );

    $wp_customize->add_control(
        'contact_address',
        array(
            'label'   => __('Contact Address', 'students-theme'),
            'section' => 'students_theme_options',
            'type'    => 'textarea',
        )
    );

    $wp_customize->add_setting(
        'contact_phone',
        array(
            'default'           => __('+1 (234) 567-890', 'students-theme'),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'contact_phone',
        array(
            'label'   => __('Contact Phone', 'students-theme'),
            'section' => 'students_theme_options',
            'type'    => 'text',
        )
    );

    $wp_customize->add_setting(
        'contact_email',
        array(
            'default'           => __('info@studentschool.com', 'students-theme'),
            'sanitize_callback' => 'sanitize_email',
        )
    );

    $wp_customize->add_control(
        'contact_email',
        array(
            'label'   => __('Contact Email', 'students-theme'),
            'section' => 'students_theme_options',
            'type'    => 'email',
        )
    );
}
add_action('customize_register', 'students_theme_customize_register');

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function students_theme_customize_partial_blogname() {
    bloginfo('name');
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function students_theme_customize_partial_blogdescription() {
    bloginfo('description');
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function students_theme_customize_preview_js() {
    wp_enqueue_script('students-theme-customizer', get_template_directory_uri() . '/js/customizer.js', array('customize-preview'), _S_VERSION, true);
}
add_action('customize_preview_init', 'students_theme_customize_preview_js');

/**
 * Output custom CSS for customizer settings
 */
function students_theme_customizer_css() {
    $primary_color = get_theme_mod('primary_color', '#667eea');
    $secondary_color = get_theme_mod('secondary_color', '#764ba2');
    
    echo '<style type="text/css">';
    echo '.site-header { background: linear-gradient(135deg, ' . esc_attr($primary_color) . ' 0%, ' . esc_attr($secondary_color) . ' 100%); }';
    echo '.read-more-link { background: linear-gradient(135deg, ' . esc_attr($primary_color) . ' 0%, ' . esc_attr($secondary_color) . ' 100%); }';
    echo '.stat-item { background: linear-gradient(135deg, ' . esc_attr($primary_color) . ' 0%, ' . esc_attr($secondary_color) . ' 100%); }';
    echo '.quick-actions-list a:hover { background: ' . esc_attr($primary_color) . '; }';
    echo '.widget-title { border-bottom: 2px solid ' . esc_attr($primary_color) . '; }';
    echo '.student-item { border-left: 4px solid ' . esc_attr($primary_color) . '; }';
    echo '.student-meta { border-left: 4px solid ' . esc_attr($primary_color) . '; }';
    echo '.student-meta strong { color: ' . esc_attr($primary_color) . '; }';
    echo '.social-link:hover { background: ' . esc_attr($primary_color) . '; }';
    echo '</style>';
}
add_action('wp_head', 'students_theme_customizer_css');
