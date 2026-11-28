<?php
/**
 * Portfolio custom post type, taxonomies, meta boxes, and rewrite handling.
 *
 * @package YoonTaehoon
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Portfolio custom post type and its taxonomies.
 */
function yoontaehoon_register_portfolio_cpt(): void {
	$cpt_labels = array(
		'name'                  => __( '포트폴리오', 'yoontaehoon' ),
		'singular_name'         => __( '포트폴리오 작업', 'yoontaehoon' ),
		'menu_name'             => __( '포트폴리오', 'yoontaehoon' ),
		'name_admin_bar'        => __( '포트폴리오', 'yoontaehoon' ),
		'add_new'               => __( '새 작업 추가', 'yoontaehoon' ),
		'add_new_item'          => __( '새 포트폴리오 작업 추가', 'yoontaehoon' ),
		'new_item'              => __( '새 작업', 'yoontaehoon' ),
		'edit_item'             => __( '포트폴리오 편집', 'yoontaehoon' ),
		'view_item'             => __( '작업 보기', 'yoontaehoon' ),
		'all_items'             => __( '모든 작업', 'yoontaehoon' ),
		'search_items'          => __( '포트폴리오 검색', 'yoontaehoon' ),
		'not_found'             => __( '등록된 포트폴리오 작업이 없습니다.', 'yoontaehoon' ),
		'not_found_in_trash'    => __( '휴지통에 포트폴리오 작업이 없습니다.', 'yoontaehoon' ),
		'featured_image'        => __( '대표 이미지', 'yoontaehoon' ),
		'set_featured_image'    => __( '대표 이미지 설정', 'yoontaehoon' ),
		'remove_featured_image' => __( '대표 이미지 제거', 'yoontaehoon' ),
		'use_featured_image'    => __( '대표 이미지로 사용', 'yoontaehoon' ),
		'archives'              => __( '포트폴리오', 'yoontaehoon' ),
	);

	register_post_type(
		'portfolio',
		array(
			'labels'             => $cpt_labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_nav_menus'  => true,
			'show_in_rest'       => true,
			'query_var'          => true,
			'rewrite'            => array(
				'slug'       => 'portfolio',
				'with_front' => false,
			),
			'capability_type'    => 'post',
			'has_archive'        => true,
			'hierarchical'       => false,
			'menu_position'      => 5,
			'menu_icon'          => 'dashicons-portfolio',
			'supports'           => array(
				'title',
				'editor',
				'thumbnail',
				'excerpt',
				'revisions',
				'custom-fields',
			),
			'template'           => array(
				array(
					'core/heading',
					array(
						'level'   => 2,
						'content' => __( '작업 개요', 'yoontaehoon' ),
					),
				),
				array(
					'core/paragraph',
					array(
						'placeholder' => __( '프로젝트 개요와 상세 설명을 입력하세요. 대표 이미지는 우측 사이드바의 대표 이미지에서 설정합니다.', 'yoontaehoon' ),
					),
				),
				array(
					'core/heading',
					array(
						'level'   => 2,
						'content' => __( '작업 갤러리', 'yoontaehoon' ),
					),
				),
				array(
					'core/gallery',
					array(
						'columns' => 3,
						'linkTo'  => 'none',
					),
				),
			),
		)
	);

	$cat_labels = array(
		'name'              => __( '포트폴리오 카테고리', 'yoontaehoon' ),
		'singular_name'     => __( '포트폴리오 카테고리', 'yoontaehoon' ),
		'search_items'      => __( '카테고리 검색', 'yoontaehoon' ),
		'all_items'         => __( '모든 카테고리', 'yoontaehoon' ),
		'parent_item'       => __( '상위 카테고리', 'yoontaehoon' ),
		'parent_item_colon' => __( '상위 카테고리:', 'yoontaehoon' ),
		'edit_item'         => __( '카테고리 편집', 'yoontaehoon' ),
		'update_item'       => __( '카테고리 업데이트', 'yoontaehoon' ),
		'add_new_item'      => __( '새 카테고리 추가', 'yoontaehoon' ),
		'new_item_name'     => __( '새 카테고리 이름', 'yoontaehoon' ),
		'menu_name'         => __( '카테고리', 'yoontaehoon' ),
	);

	register_taxonomy(
		'portfolio_category',
		array( 'portfolio' ),
		array(
			'hierarchical'      => true,
			'labels'            => $cat_labels,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => true,
			'rewrite'           => array(
				'slug'       => 'portfolio-category',
				'with_front' => false,
			),
		)
	);

	$tag_labels = array(
		'name'                       => __( '포트폴리오 태그', 'yoontaehoon' ),
		'singular_name'              => __( '포트폴리오 태그', 'yoontaehoon' ),
		'search_items'               => __( '태그 검색', 'yoontaehoon' ),
		'popular_items'              => __( '인기 태그', 'yoontaehoon' ),
		'all_items'                  => __( '모든 태그', 'yoontaehoon' ),
		'edit_item'                  => __( '태그 편집', 'yoontaehoon' ),
		'update_item'                => __( '태그 업데이트', 'yoontaehoon' ),
		'add_new_item'               => __( '새 태그 추가', 'yoontaehoon' ),
		'new_item_name'              => __( '새 태그 이름', 'yoontaehoon' ),
		'separate_items_with_commas' => __( '쉼표로 태그를 구분하세요', 'yoontaehoon' ),
		'add_or_remove_items'        => __( '태그 추가 또는 제거', 'yoontaehoon' ),
		'choose_from_most_used'      => __( '자주 사용하는 태그에서 선택', 'yoontaehoon' ),
		'menu_name'                  => __( '태그', 'yoontaehoon' ),
	);

	register_taxonomy(
		'portfolio_tag',
		array( 'portfolio' ),
		array(
			'hierarchical'      => false,
			'labels'            => $tag_labels,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => true,
			'rewrite'           => array(
				'slug'       => 'portfolio-tag',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'yoontaehoon_register_portfolio_cpt' );

/**
 * Flush rewrite rules when the theme is activated so /portfolio/ works immediately.
 */
function yoontaehoon_flush_rewrites_on_activation(): void {
	yoontaehoon_register_portfolio_cpt();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'yoontaehoon_flush_rewrites_on_activation' );

/**
 * Register post meta fields for Portfolio items and SEO meta descriptions.
 */
function yoontaehoon_register_post_meta_fields(): void {
	$auth_callback = static function (): bool {
		return current_user_can( 'edit_posts' );
	};

	register_post_meta(
		'portfolio',
		'_yoontaehoon_project_date',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'yoontaehoon_sanitize_project_date',
			'auth_callback'     => $auth_callback,
		)
	);

	register_post_meta(
		'portfolio',
		'_yoontaehoon_project_url',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'esc_url_raw',
			'auth_callback'     => $auth_callback,
		)
	);

	foreach ( array( 'portfolio', 'page', 'post' ) as $post_type ) {
		register_post_meta(
			$post_type,
			'_yoontaehoon_meta_description',
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_textarea_field',
				'auth_callback'     => $auth_callback,
			)
		);
	}
}
add_action( 'init', 'yoontaehoon_register_post_meta_fields' );

/**
 * Sanitize optional project date in YYYY-MM-DD or YYYY-MM format.
 *
 * @param mixed $value Raw date string.
 * @return string
 */
function yoontaehoon_sanitize_project_date( $value ): string {
	if ( ! is_string( $value ) ) {
		return '';
	}
	$trimmed = trim( $value );
	if ( preg_match( '/^\d{4}-\d{2}(-\d{2})?$/', $trimmed ) ) {
		return $trimmed;
	}
	return '';
}

/**
 * Register native meta boxes for Portfolio details and per-item meta description.
 */
function yoontaehoon_add_meta_boxes(): void {
	add_meta_box(
		'yoontaehoon_portfolio_details',
		__( '포트폴리오 작업 정보', 'yoontaehoon' ),
		'yoontaehoon_render_portfolio_details_metabox',
		'portfolio',
		'side',
		'default'
	);

	add_meta_box(
		'yoontaehoon_seo_meta',
		__( 'SEO 메타 설명', 'yoontaehoon' ),
		'yoontaehoon_render_seo_metabox',
		array( 'portfolio', 'page', 'post' ),
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'yoontaehoon_add_meta_boxes' );

/**
 * Render the Portfolio Details meta box.
 *
 * @param WP_Post $post Current post object.
 */
function yoontaehoon_render_portfolio_details_metabox( WP_Post $post ): void {
	wp_nonce_field( 'yoontaehoon_save_portfolio_meta', 'yoontaehoon_portfolio_nonce' );

	$project_date = (string) get_post_meta( $post->ID, '_yoontaehoon_project_date', true );
	$project_url  = (string) get_post_meta( $post->ID, '_yoontaehoon_project_url', true );
	?>
	<p>
		<label for="yoontaehoon_project_date"><strong><?php esc_html_e( '작업 날짜 (선택)', 'yoontaehoon' ); ?></strong></label><br>
		<input
			type="date"
			id="yoontaehoon_project_date"
			name="yoontaehoon_project_date"
			value="<?php echo esc_attr( $project_date ); ?>"
			style="width:100%;"
		>
		<span class="description"><?php esc_html_e( '비워 두면 글 공개일이 사용됩니다. JSON-LD CreativeWork dateCreated에 반영됩니다.', 'yoontaehoon' ); ?></span>
	</p>
	<p>
		<label for="yoontaehoon_project_url"><strong><?php esc_html_e( '외부 프로젝트 URL (선택)', 'yoontaehoon' ); ?></strong></label><br>
		<input
			type="url"
			id="yoontaehoon_project_url"
			name="yoontaehoon_project_url"
			value="<?php echo esc_attr( $project_url ); ?>"
			placeholder="https://example.com"
			style="width:100%;"
		>
	</p>
	<?php
}

/**
 * Render the per-item SEO Meta Description meta box.
 *
 * @param WP_Post $post Current post object.
 */
function yoontaehoon_render_seo_metabox( WP_Post $post ): void {
	wp_nonce_field( 'yoontaehoon_save_seo_meta', 'yoontaehoon_seo_nonce' );

	$meta_description = (string) get_post_meta( $post->ID, '_yoontaehoon_meta_description', true );
	?>
	<p>
		<label for="yoontaehoon_meta_description"><strong><?php esc_html_e( '메타 설명 (Meta Description)', 'yoontaehoon' ); ?></strong></label><br>
		<textarea
			id="yoontaehoon_meta_description"
			name="yoontaehoon_meta_description"
			rows="3"
			maxlength="300"
			style="width:100%;"
			placeholder="<?php esc_attr_e( '검색 결과와 JSON-LD에 표시될 120~160자 이내의 요약을 입력하세요.', 'yoontaehoon' ); ?>"
		><?php echo esc_textarea( $meta_description ); ?></textarea>
		<span class="description">
			<?php esc_html_e( 'Rank Math에서 별도 메타 설명을 지정하면 Rank Math 값이 우선 적용되며, 비어 있으면 이 필드가 자동 반영됩니다.', 'yoontaehoon' ); ?>
		</span>
	</p>
	<?php
}

/**
 * Save custom meta box values securely.
 *
 * @param int $post_id Saved post ID.
 */
function yoontaehoon_save_post_meta_boxes( int $post_id ): void {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['yoontaehoon_seo_nonce'] ) ) {
		$seo_nonce = sanitize_text_field( wp_unslash( $_POST['yoontaehoon_seo_nonce'] ) );
		if ( wp_verify_nonce( $seo_nonce, 'yoontaehoon_save_seo_meta' ) && isset( $_POST['yoontaehoon_meta_description'] ) ) {
			$description = sanitize_textarea_field( wp_unslash( $_POST['yoontaehoon_meta_description'] ) );
			if ( '' === trim( $description ) ) {
				delete_post_meta( $post_id, '_yoontaehoon_meta_description' );
			} else {
				update_post_meta( $post_id, '_yoontaehoon_meta_description', $description );
			}
		}
	}

	if ( 'portfolio' === get_post_type( $post_id ) && isset( $_POST['yoontaehoon_portfolio_nonce'] ) ) {
		$portfolio_nonce = sanitize_text_field( wp_unslash( $_POST['yoontaehoon_portfolio_nonce'] ) );
		if ( wp_verify_nonce( $portfolio_nonce, 'yoontaehoon_save_portfolio_meta' ) ) {
			if ( isset( $_POST['yoontaehoon_project_date'] ) ) {
				$project_date = yoontaehoon_sanitize_project_date(
					wp_unslash( $_POST['yoontaehoon_project_date'] )
				);
				if ( '' === $project_date ) {
					delete_post_meta( $post_id, '_yoontaehoon_project_date' );
				} else {
					update_post_meta( $post_id, '_yoontaehoon_project_date', $project_date );
				}
			}

			if ( isset( $_POST['yoontaehoon_project_url'] ) ) {
				$project_url = esc_url_raw( trim( (string) wp_unslash( $_POST['yoontaehoon_project_url'] ) ) );
				if ( '' === $project_url ) {
					delete_post_meta( $post_id, '_yoontaehoon_project_url' );
				} else {
					update_post_meta( $post_id, '_yoontaehoon_project_url', $project_url );
				}
			}
		}
	}
}
add_action( 'save_post', 'yoontaehoon_save_post_meta_boxes' );

/**
 * Add thumbnail and project date columns to the Portfolio admin list table.
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
function yoontaehoon_portfolio_admin_columns( array $columns ): array {
	$updated = array();
	foreach ( $columns as $key => $label ) {
		if ( 'title' === $key ) {
			$updated['yoontaehoon_thumb'] = __( '대표 이미지', 'yoontaehoon' );
		}
		$updated[ $key ] = $label;
		if ( 'title' === $key ) {
			$updated['yoontaehoon_project_date'] = __( '작업 날짜', 'yoontaehoon' );
		}
	}
	return $updated;
}
add_filter( 'manage_portfolio_posts_columns', 'yoontaehoon_portfolio_admin_columns' );

/**
 * Render custom Portfolio admin columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function yoontaehoon_portfolio_admin_column_content( string $column, int $post_id ): void {
	if ( 'yoontaehoon_thumb' === $column ) {
		if ( has_post_thumbnail( $post_id ) ) {
			echo wp_kses_post( get_the_post_thumbnail( $post_id, array( 56, 56 ) ) );
		} else {
			echo esc_html( '—' );
		}
		return;
	}

	if ( 'yoontaehoon_project_date' === $column ) {
		$project_date = trim( (string) get_post_meta( $post_id, '_yoontaehoon_project_date', true ) );
		echo '' !== $project_date ? esc_html( $project_date ) : esc_html( get_the_date( 'Y-m-d', $post_id ) );
	}
}
add_action( 'manage_portfolio_posts_custom_column', 'yoontaehoon_portfolio_admin_column_content', 10, 2 );
