<?php
/**
 * Inkraft theme functions and definitions.
 *
 * @package Inkraft
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'INKRAFT_VERSION' ) ) {
	define( 'INKRAFT_VERSION', '1.0.0' );
}

if ( ! function_exists( 'inkraft_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for WordPress features.
	 */
	function inkraft_setup() {
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 */
		load_theme_textdomain( 'inkraft', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 */
		add_theme_support( 'post-thumbnails' );

		// Add support for responsive embeds.
		add_theme_support( 'responsive-embeds' );

		// Add support for block styles.
		add_theme_support( 'wp-block-styles' );

		// Add support for editor styles.
		add_theme_support( 'editor-styles' );

		// Add support for HTML5 semantic markup.
		add_theme_support( 'html5', array( 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'search-form', 'navigation-widgets' ) );

		// Add support for core custom logo.
		add_theme_support(
			'custom-logo',
			array(
				'height'               => 96,
				'width'                => 96,
				'flex-height'          => true,
				'flex-width'           => true,
				'unlink-homepage-logo' => true,
			)
		);

		// Enqueue editor styles.
		add_editor_style( array( 'assets/css/editor.css', 'assets/css/blocks.css' ) );

		// Add support for wide alignment.
		add_theme_support( 'align-wide' );

		// Add support for block templates.
		add_theme_support( 'block-templates' );

		// Indicate that this is a block theme.
		add_theme_support( 'block-template-parts' );

		// Add support for appearance tools in the site editor.
		add_theme_support( 'appearance-tools' );

		register_nav_menus(
			array(
				'primary' => esc_html__( 'Primary Menu', 'inkraft' ),
				'footer'  => esc_html__( 'Footer Menu', 'inkraft' ),
			)
		);
	}
endif;
add_action( 'after_setup_theme', 'inkraft_setup' );

/**
 * Enqueue front-end styles.
 */
function inkraft_enqueue_styles() {
	wp_enqueue_style( 'inkraft-style', get_stylesheet_uri(), array(), INKRAFT_VERSION );
	wp_style_add_data( 'inkraft-style', 'rtl', 'replace' );

	wp_enqueue_style( 'inkraft-blocks', get_template_directory_uri() . '/assets/css/blocks.css', array(), INKRAFT_VERSION );
	wp_style_add_data( 'inkraft-blocks', 'rtl', 'replace' );
}
add_action( 'wp_enqueue_scripts', 'inkraft_enqueue_styles' );

/**
 * Register custom block styles.
 */
function inkraft_register_block_styles() {
	register_block_style(
		'core/button',
		array(
			'name'  => 'inkraft-outline',
			'label' => esc_html__( 'Inkraft Outline', 'inkraft' ),
		)
	);

	register_block_style(
		'core/button',
		array(
			'name'  => 'inkraft-soft',
			'label' => esc_html__( 'Inkraft Soft', 'inkraft' ),
		)
	);

	register_block_style(
		'core/quote',
		array(
			'name'  => 'inkraft-editorial',
			'label' => esc_html__( 'Editorial', 'inkraft' ),
		)
	);

	register_block_style(
		'core/image',
		array(
			'name'  => 'inkraft-framed',
			'label' => esc_html__( 'Framed', 'inkraft' ),
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'  => 'inkraft-card',
			'label' => esc_html__( 'Card', 'inkraft' ),
		)
	);

	register_block_style(
		'core/list',
		array(
			'name'  => 'inkraft-checklist',
			'label' => esc_html__( 'Checklist', 'inkraft' ),
		)
	);
}
add_action( 'init', 'inkraft_register_block_styles' );

/**
 * Register pattern categories.
 */
function inkraft_register_pattern_categories() {
	register_block_pattern_category(
		'inkraft',
		array( 'label' => esc_html__( 'Inkraft', 'inkraft' ) )
	);
}
add_action( 'init', 'inkraft_register_pattern_categories' );
