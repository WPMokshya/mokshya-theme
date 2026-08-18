<?php
  function themename_hero_customize_register( $wp_customize ) {

      $wp_customize->add_section( 'hero_banner_section', [
          'title'    => __( 'Hero Banner', 'themename' ),
          'priority' => 25,
      ]);

      // Enable/disable
      $wp_customize->add_setting( 'hero_enable', [
          'default' => true,
          'sanitize_callback' => 'wp_validate_boolean',
      ]);
      $wp_customize->add_control( 'hero_enable', [
          'label'   => __( 'Enable Hero Banner', 'themename' ),
          'section' => 'hero_banner_section',
          'type'    => 'checkbox',
      ]);

      // Title
      $wp_customize->add_setting( 'hero_title', [
          'default' => get_bloginfo( 'name' ),
          'sanitize_callback' => 'sanitize_text_field',
      ]);
      $wp_customize->add_control( 'hero_title', [
          'label'   => __( 'Hero Title', 'themename' ),
          'section' => 'hero_banner_section',
          'type'    => 'text',
      ]);

      // Subtitle
      $wp_customize->add_setting( 'hero_subtitle', [
          'default' => __( 'Your tagline goes here', 'themename' ),
          'sanitize_callback' => 'sanitize_text_field',
      ]);
      $wp_customize->add_control( 'hero_subtitle', [
          'label'   => __( 'Hero Subtitle', 'themename' ),
          'section' => 'hero_banner_section',
          'type'    => 'text',
      ]);

      // Button text + URL
      $wp_customize->add_setting( 'hero_btn_text', [
          'default' => __( 'Get Started', 'themename' ),
          'sanitize_callback' => 'sanitize_text_field',
      ]);
      $wp_customize->add_control( 'hero_btn_text', [
          'label'   => __( 'Button Text', 'themename' ),
          'section' => 'hero_banner_section',
          'type'    => 'text',
      ]);

      $wp_customize->add_setting( 'hero_btn_url', [
          'default' => '#',
          'sanitize_callback' => 'esc_url_raw',
      ]);
      $wp_customize->add_control( 'hero_btn_url', [
          'label'   => __( 'Button URL', 'themename' ),
          'section' => 'hero_banner_section',
          'type'    => 'url',
      ]);

      // Background image
      $wp_customize->add_setting( 'hero_bg_image', [
          'sanitize_callback' => 'esc_url_raw',
      ]);
      $wp_customize->add_control( new WP_Customize_Image_Control(
          $wp_customize, 'hero_bg_image', [
              'label'   => __( 'Background Image', 'themename' ),
              'section' => 'hero_banner_section',
          ]
      ));

      // Layout
      $wp_customize->add_setting( 'hero_layout', [
          'default' => 'center',
          'sanitize_callback' => 'sanitize_text_field',
      ]);
      $wp_customize->add_control( 'hero_layout', [
          'label'   => __( 'Content Alignment', 'themename' ),
          'section' => 'hero_banner_section',
          'type'    => 'select',
          'choices' => [
              'center' => __( 'Center', 'themename' ),
              'left'   => __( 'Left', 'themename' ),
              'right'  => __( 'Right', 'themename' ),
          ],
      ]);
  }
  add_action( 'customize_register', 'themename_hero_customize_register' );
?>