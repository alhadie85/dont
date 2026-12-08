<?php
/**
 * Beacon theme bootstrap.
 *
 * @package WalletUp\BeaconTheme
 */

namespace WalletUp\BeaconTheme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const STAGE           = 'walletup-beacon-theme-stage';
const MAIN            = 'walletup-beacon-theme-main';
const BUSINESS        = 'walletup-beacon-theme-business';
const FLOW            = 'walletup-beacon-theme-flow';
const APP             = 'walletup-beacon-theme-app';
const EDITOR_SCHEME   = 'walletup-beacon-theme-editor-scheme';
const MODE_KEY        = 'walletup-beacon-theme-scheme';
const LEGACY_MODE_KEY = 'beacon-theme';
const STAGE_MODE      = 'light';
const STAGE_TEMPLATE  = 'stage';
const PATTERN_PREFIX  = 'walletup-beacon/';
const LEGACY_PREFIX   = 'beacon/';
const MOVED_OPTION    = 'walletup_beacon_theme_moved';
const MOVE_LOCK       = 'walletup_beacon_theme_moving';
const LEGACY_HANDLE   = 'beacon-main';
const LEGACY_PARTS    = 'beacon-toolkit-parts';

function legacy_toolkit() {
	return function_exists( 'beacon_tk_get' );
}

function setup() {
	load_theme_textdomain( 'walletup-beacon', get_template_directory() . '/languages' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'walletup-beacon-toolkit-parts' );
	if ( legacy_toolkit() ) {
		add_theme_support( LEGACY_PARTS );
	}
	add_editor_style( array( 'assets/css/app.css', 'assets/css/business.css', 'assets/css/editor.css' ) );

	register_block_pattern_category(
		'walletup-beacon',
		array( 'label' => __( 'Beacon', 'walletup-beacon' ) )
	);

	register_block_pattern_category(
		'walletup-beacon-business',
		array( 'label' => __( 'Business and Commerce', 'walletup-beacon' ) )
	);
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\setup' );

function is_stage() {
	$id = 0;
	if ( is_front_page() && 'page' === get_option( 'show_on_front' ) ) {
		$id = (int) get_option( 'page_on_front' );
	} elseif ( is_singular() ) {
		$id = get_queried_object_id();
	}
	return $id && STAGE_TEMPLATE === get_page_template_slug( $id );
}

function is_stage_post( $post ) {
	return $post && STAGE_TEMPLATE === get_page_template_slug( $post->ID );
}

function stage_mode_attribute( $output ) {
	if ( ! is_stage() ) {
		return $output;
	}
	return $output . ' data-theme="' . esc_attr( STAGE_MODE ) . '"';
}
add_filter( 'language_attributes', __NAMESPACE__ . '\stage_mode_attribute' );

function asset_version( $relative ) {
	$path = get_theme_file_path( $relative );
	if ( file_exists( $path ) ) {
		return (string) filemtime( $path );
	}
	return (string) wp_get_theme( get_template() )->get( 'Version' );
}

function enqueue_style( $handle, $relative, $deps ) {
	wp_enqueue_style( $handle, get_theme_file_uri( $relative ), $deps, asset_version( $relative ) );
}

function enqueue_script( $handle, $relative ) {
	wp_enqueue_script( $handle, get_theme_file_uri( $relative ), array(), asset_version( $relative ), true );
}

function enqueue_assets() {
	enqueue_style( MAIN, 'assets/css/app.css', array() );
	if ( legacy_toolkit() ) {
		wp_register_style( LEGACY_HANDLE, false, array( MAIN ), asset_version( 'assets/css/app.css' ) );
		wp_enqueue_style( LEGACY_HANDLE );
	}

	enqueue_script( APP, 'assets/js/app.js' );
	wp_localize_script( APP, 'WALLETUP_BEACON_THEME_I18N', array( 'close' => __( 'Close', 'walletup-beacon' ) ) );
	wp_localize_script( APP, 'WALLETUP_BEACON_THEME_MODE', array( 'key' => MODE_KEY ) );

	if ( is_stage() ) {
		enqueue_style( STAGE, 'assets/css/stage.css', array( MAIN ) );
		enqueue_script( STAGE, 'assets/js/stage.js' );
		return;
	}

	enqueue_style( BUSINESS, 'assets/css/business.css', array( MAIN ) );
	enqueue_script( FLOW, 'assets/js/flow.js' );
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_assets' );

function stage_editor_styles( $settings, $context ) {
	$post = isset( $context->post ) ? $context->post : null;
	if ( ! is_stage_post( $post ) ) {
		return $settings;
	}
	$css = get_theme_file_path( 'assets/css/stage.css' );
	if ( ! is_readable( $css ) ) {
		return $settings;
	}
	$settings['styles'][] = array( 'css' => file_get_contents( $css ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme stylesheet read for the editor canvas
	return $settings;
}
add_filter( 'block_editor_settings_all', __NAMESPACE__ . '\stage_editor_styles', 10, 2 );

function stage_resource_hints() {
	if ( ! is_stage() ) {
		return;
	}
	$post    = get_queried_object();
	$content = ( $post && isset( $post->post_content ) ) ? $post->post_content : '';

	$needed = array();
	foreach ( (array) apply_filters( 'walletup_beacon_theme_stage_preload_scripts', array(), $content ) as $marker => $src ) {
		if ( '' !== (string) $src && false !== strpos( $content, (string) $marker ) ) {
			$needed[] = $src;
		}
	}

	$origins = array();
	foreach ( $needed as $src ) {
		$host = wp_parse_url( $src, PHP_URL_HOST );
		if ( $host && ! in_array( $host, $origins, true ) ) {
			$origins[] = $host;
			echo '<link rel="preconnect" href="' . esc_url( 'https://' . $host ) . '" crossorigin>' . "\n";
		}
	}
	foreach ( $needed as $src ) {
		echo '<link rel="preload" href="' . esc_url( $src ) . '" as="script" crossorigin>' . "\n";
	}

	foreach ( (array) apply_filters( 'walletup_beacon_theme_stage_preload_fonts', array(), $content ) as $font ) {
		$url = ( false !== strpos( (string) $font, '//' ) ) ? $font : get_theme_file_uri( $font );
		if ( false === strpos( (string) $font, '//' ) && ! file_exists( get_theme_file_path( $font ) ) ) {
			continue;
		}
		echo '<link rel="preload" href="' . esc_url( $url ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
}
add_action( 'wp_head', __NAMESPACE__ . '\stage_resource_hints', 1 );

function editor_scheme_script() {
	$js = get_theme_file_path( 'assets/js/editor.js' );
	if ( ! is_readable( $js ) ) {
		return;
	}
	wp_enqueue_script(
		EDITOR_SCHEME,
		get_theme_file_uri( 'assets/js/editor.js' ),
		array(),
		(string) filemtime( $js ),
		true
	);
	$mode = array( 'key' => MODE_KEY );
	if ( is_stage_post( get_post() ) ) {
		$mode['force'] = STAGE_MODE;
	}
	wp_localize_script( EDITOR_SCHEME, 'WALLETUP_BEACON_THEME_MODE', $mode );
}
add_action( 'enqueue_block_editor_assets', __NAMESPACE__ . '\editor_scheme_script' );

function mode_script() {
	if ( is_stage() ) {
		return;
	}
	$read = legacy_toolkit()
		? 't=localStorage.getItem(k)||localStorage.getItem(o);if(t){localStorage.setItem(k,t);localStorage.setItem(o,t);}'
		: 't=localStorage.getItem(k);if(!t&&(t=localStorage.getItem(o))){localStorage.setItem(k,t);localStorage.removeItem(o);}';
	echo "<script>(function(){try{var k='" . esc_js( MODE_KEY ) . "',o='" . esc_js( LEGACY_MODE_KEY ) . "',t;" . $read . "if(!t){t=(window.matchMedia&&matchMedia('(prefers-color-scheme: light)').matches)?'light':'dark';}document.documentElement.setAttribute('data-theme',t);}catch(e){document.documentElement.setAttribute('data-theme','dark');}"
		. "var d=document.documentElement;d.classList.add('z-js');setTimeout(function(){if(!window.walletupBeaconThemeFlow){d.classList.remove('z-js');}},2500);})();</script>\n";
}
add_action( 'wp_head', __NAMESPACE__ . '\mode_script', 1 );

function own_pattern( $name ) {
	return '' !== $name && file_exists( get_theme_file_path( 'patterns/' . $name . '.php' ) );
}

function legacy_pattern_refs( $content ) {
	return (string) preg_replace_callback(
		'#(<!--\s+wp:pattern\s+\{[^}]*"slug":")' . preg_quote( LEGACY_PREFIX, '#' ) . '([a-z0-9-]+)"#',
		function ( $m ) {
			return own_pattern( $m[2] ) ? $m[1] . PATTERN_PREFIX . $m[2] . '"' : $m[0];
		},
		(string) $content
	);
}

function legacy_pattern_block( $block ) {
	if ( 'core/pattern' !== ( $block['blockName'] ?? '' ) ) {
		return $block;
	}
	$slug = (string) ( $block['attrs']['slug'] ?? '' );
	if ( 0 === strpos( $slug, LEGACY_PREFIX ) && own_pattern( substr( $slug, strlen( LEGACY_PREFIX ) ) ) ) {
		$block['attrs']['slug'] = PATTERN_PREFIX . substr( $slug, strlen( LEGACY_PREFIX ) );
	}
	return $block;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\legacy_pattern_block' );

function move_pattern_refs() {
	if ( get_option( MOVED_OPTION ) ) {
		return;
	}
	if ( ! add_option( MOVE_LOCK, time(), '', false ) ) {
		if ( (int) get_option( MOVE_LOCK ) > time() - 300 ) {
			return;
		}
		update_option( MOVE_LOCK, time(), false );
	}
	global $wpdb;
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- one-time scan for old pattern names
	$rows = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT ID, post_content FROM {$wpdb->posts} WHERE post_content LIKE %s",
			'%' . $wpdb->esc_like( '"slug":"' . LEGACY_PREFIX ) . '%'
		)
	);
	foreach ( (array) $rows as $row ) {
		$fixed = legacy_pattern_refs( $row->post_content );
		if ( $fixed === $row->post_content ) {
			continue;
		}
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- one-time rename, cache cleared below
		$wpdb->update( $wpdb->posts, array( 'post_content' => $fixed ), array( 'ID' => (int) $row->ID ) );
		clean_post_cache( (int) $row->ID );
	}
	update_option( MOVED_OPTION, (string) wp_get_theme( get_template() )->get( 'Version' ), true );
	delete_option( MOVE_LOCK );
}
add_action( 'init', __NAMESPACE__ . '\move_pattern_refs', 5 );
