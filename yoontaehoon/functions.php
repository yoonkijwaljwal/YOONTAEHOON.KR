<?php
/**
 * Yoon Taehoon block theme bootstrap.
 *
 * @package YoonTaehoon
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'YOONTAEHOON_VERSION', '0.1.0' );

require_once get_theme_file_path( 'inc/portfolio-cpt.php' );
require_once get_theme_file_path( 'inc/theme-settings.php' );
require_once get_theme_file_path( 'inc/seo-aeo.php' );
require_once get_theme_file_path( 'inc/updater.php' );

/**
 * Set up core block theme supports.
 */
function yoontaehoon_setup(): void {
	load_theme_textdomain( 'yoontaehoon', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'html5',
		array(
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'yoontaehoon_setup' );

/**
 * Enqueue theme stylesheet.
 */
function yoontaehoon_enqueue_styles(): void {
	wp_enqueue_style(
		'yoontaehoon-style',
		get_stylesheet_uri(),
		array(),
		YOONTAEHOON_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'yoontaehoon_enqueue_styles' );

/**
 * Register theme block pattern categories.
 */
function yoontaehoon_register_pattern_categories(): void {
	register_block_pattern_category(
		'yoontaehoon',
		array(
			'label' => __( '윤태훈 테마', 'yoontaehoon' ),
		)
	);
}
add_action( 'init', 'yoontaehoon_register_pattern_categories' );

/**
 * Register custom block bindings source for portfolio metadata.
 */
function yoontaehoon_register_block_bindings(): void {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}

	register_block_bindings_source(
		'yoontaehoon/portfolio-meta',
		array(
			'label'              => __( '포트폴리오 정보', 'yoontaehoon' ),
			'get_value_callback' => 'yoontaehoon_get_portfolio_binding_value',
			'uses_context'       => array( 'postId', 'postType' ),
		)
	);
}
add_action( 'init', 'yoontaehoon_register_block_bindings' );

/**
 * Resolve dynamic portfolio metadata for Block Bindings.
 *
 * @param array<string, mixed> $source_args Source arguments.
 * @param WP_Block             $block_instance Block instance.
 * @return string|null
 */
function yoontaehoon_get_portfolio_binding_value( array $source_args, $block_instance ): ?string {
	$post_id = 0;
	if ( isset( $block_instance->context['postId'] ) ) {
		$post_id = absint( $block_instance->context['postId'] );
	}
	if ( 0 === $post_id ) {
		$post_id = absint( get_the_ID() );
	}
	if ( 0 === $post_id || 'portfolio' !== get_post_type( $post_id ) ) {
		return null;
	}

	$key = isset( $source_args['key'] ) && is_string( $source_args['key'] ) ? $source_args['key'] : '';

	if ( 'project_date' === $key ) {
		$project_date = trim( (string) get_post_meta( $post_id, '_yoontaehoon_project_date', true ) );
		if ( '' === $project_date ) {
			return null;
		}
		return sprintf(
			/* translators: %s: Project completion date */
			__( '작업일: %s', 'yoontaehoon' ),
			$project_date
		);
	}

	if ( 'project_url' === $key ) {
		$project_url = trim( (string) get_post_meta( $post_id, '_yoontaehoon_project_url', true ) );
		if ( '' === $project_url ) {
			return null;
		}
		return sprintf(
			'<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>',
			esc_url( $project_url ),
			esc_html__( '프로젝트 링크 보기', 'yoontaehoon' )
		);
	}

	return null;
}

/**
 * Suppress empty bound portfolio meta paragraphs so templates stay clean when optional fields are blank.
 *
 * @param string               $block_content Rendered block HTML.
 * @param array<string, mixed> $block         Parsed block array.
 * @return string
 */
function yoontaehoon_filter_empty_portfolio_meta_block( string $block_content, array $block ): string {
	if ( ( $block['blockName'] ?? '' ) !== 'core/paragraph' ) {
		return $block_content;
	}

	$source = $block['attrs']['metadata']['bindings']['content']['source'] ?? '';
	if ( 'yoontaehoon/portfolio-meta' !== $source ) {
		return $block_content;
	}

	if ( '' === trim( wp_strip_all_tags( $block_content ) ) ) {
		return '';
	}

	return $block_content;
}
add_filter( 'render_block', 'yoontaehoon_filter_empty_portfolio_meta_block', 10, 2 );

/**
 * Ensure portfolio featured images always have a meaningful alt fallback when media alt text is blank.
 *
 * @param array<string, string> $attr       Image HTML attributes.
 * @param WP_Post               $attachment Attachment post object.
 * @return array<string, string>
 */
function yoontaehoon_portfolio_image_alt_fallback( array $attr, $attachment ): array {
	$current_alt = isset( $attr['alt'] ) ? trim( (string) $attr['alt'] ) : '';
	if ( '' !== $current_alt ) {
		return $attr;
	}

	$post_id = get_the_ID();
	if ( $post_id && 'portfolio' === get_post_type( $post_id ) ) {
		$title = trim( (string) get_the_title( $post_id ) );
		if ( '' !== $title ) {
			$attr['alt'] = $title;
			return $attr;
		}
	}

	if ( $attachment instanceof WP_Post && '' !== trim( (string) $attachment->post_title ) ) {
		$attr['alt'] = trim( (string) $attachment->post_title );
	}

	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'yoontaehoon_portfolio_image_alt_fallback', 10, 2 );

/**
 * Provide a Korean Contact Form 7 default template with PIPA consent and no file uploads.
 *
 * Uses WordPress wp_mail (no SMTP credentials in code); reCAPTCHA v3 keys are entered in WP Admin.
 *
 * @param string $template Default CF7 template string.
 * @param string $prop     Template property name (e.g. 'form', 'mail').
 * @return string
 */
function yoontaehoon_cf7_default_template( string $template, string $prop ): string {
	if ( 'form' !== $prop ) {
		return $template;
	}

	return implode(
		"\n\n",
		array(
			"<label> 이름 (필수)\n    [text* your-name autocomplete:name] </label>",
			"<label> 이메일 (필수)\n    [email* your-email autocomplete:email] </label>",
			"<label> 제목 (필수)\n    [text* your-subject] </label>",
			"<label> 문의 내용 (필수)\n    [textarea* your-message] </label>",
			'[acceptance privacy-consent] 개인정보 수집 및 이용에 동의합니다. (수집 항목: 이름, 이메일, 문의 내용 / 이용 목적: 문의 확인 및 회신 / 보유 기간: 문의 처리 완료 후 1년) [/acceptance]',
			'[submit "문의 보내기"]',
		)
	);
}
add_filter( 'wpcf7_default_template', 'yoontaehoon_cf7_default_template', 10, 2 );
