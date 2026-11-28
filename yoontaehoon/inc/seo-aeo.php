<?php
/**
 * SEO / AEO integration: Rank Math compatibility, meta description fallback, and JSON-LD output.
 *
 * Outputs:
 * - Person JSON-LD on Home and About pages
 * - CreativeWork JSON-LD on single Portfolio items
 * - FAQPage JSON-LD wherever a core/details FAQ block (or fallback FAQ block) is used
 *
 * @package YoonTaehoon
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Track whether Rank Math already rendered our structured data into its JSON-LD graph.
 *
 * @param bool|null $set Optional value to set.
 * @return bool
 */
function yoontaehoon_rank_math_jsonld_handled( ?bool $set = null ): bool {
	static $handled = false;
	if ( null !== $set ) {
		$handled = $set;
	}
	return $handled;
}

/**
 * Check whether Rank Math SEO plugin is active.
 *
 * @return bool
 */
function yoontaehoon_is_rank_math_active(): bool {
	return defined( 'RANK_MATH_VERSION' ) || class_exists( 'RankMath' );
}

/**
 * Resolve best-available meta description for a given post ID.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function yoontaehoon_get_item_meta_description( int $post_id ): string {
	$rank_math_desc = trim( (string) get_post_meta( $post_id, 'rank_math_description', true ) );
	if ( '' !== $rank_math_desc && false === strpos( $rank_math_desc, '%' ) ) {
		return wp_strip_all_tags( $rank_math_desc );
	}

	$custom_desc = trim( (string) get_post_meta( $post_id, '_yoontaehoon_meta_description', true ) );
	if ( '' !== $custom_desc ) {
		return wp_strip_all_tags( $custom_desc );
	}

	$post = get_post( $post_id );
	if ( ! $post instanceof WP_Post ) {
		return '';
	}

	if ( '' !== trim( (string) $post->post_excerpt ) ) {
		return wp_strip_all_tags( $post->post_excerpt );
	}

	$content = wp_strip_all_tags( strip_shortcodes( (string) $post->post_content ) );
	$content = (string) preg_replace( '/\s+/u', ' ', trim( $content ) );
	if ( '' === $content ) {
		return '';
	}

	return wp_html_excerpt( $content, 160, '...' );
}

/**
 * Supply our per-item meta description to Rank Math when Rank Math's own description is empty.
 *
 * @param string $description Rank Math resolved description.
 * @return string
 */
function yoontaehoon_rank_math_description_fallback( string $description ): string {
	if ( '' !== trim( $description ) || ! is_singular() ) {
		return $description;
	}

	$post_id = absint( get_queried_object_id() );
	if ( 0 === $post_id ) {
		return $description;
	}

	$custom_desc = trim( (string) get_post_meta( $post_id, '_yoontaehoon_meta_description', true ) );
	if ( '' !== $custom_desc ) {
		return wp_strip_all_tags( $custom_desc );
	}

	return $description;
}
add_filter( 'rank_math/frontend/description', 'yoontaehoon_rank_math_description_fallback', 20 );

/**
 * Output meta description tag when Rank Math is not active (prevents duplicate meta tags).
 */
function yoontaehoon_output_fallback_meta_description(): void {
	if ( yoontaehoon_is_rank_math_active() ) {
		return;
	}

	$description = '';

	if ( is_singular() ) {
		$description = yoontaehoon_get_item_meta_description( absint( get_queried_object_id() ) );
	} elseif ( is_front_page() ) {
		$front_id = absint( get_option( 'page_on_front' ) );
		if ( $front_id > 0 ) {
			$description = yoontaehoon_get_item_meta_description( $front_id );
		}
		if ( '' === $description ) {
			$description = trim( (string) get_bloginfo( 'description' ) );
		}
	} elseif ( is_tax( array( 'portfolio_category', 'portfolio_tag' ) ) || is_category() || is_tag() ) {
		$description = trim( wp_strip_all_tags( (string) term_description() ) );
	} elseif ( is_post_type_archive( 'portfolio' ) ) {
		$description = sprintf(
			/* translators: %s: Site title */
			__( '%s의 포트폴리오 작업 모음입니다.', 'yoontaehoon' ),
			(string) get_bloginfo( 'name' )
		);
	}

	if ( '' === $description ) {
		return;
	}

	printf(
		"<meta name=\"description\" content=\"%s\" />\n",
		esc_attr( $description )
	);
}
add_action( 'wp_head', 'yoontaehoon_output_fallback_meta_description', 5 );

/**
 * Determine if the current request is the Home or About page.
 *
 * @return bool
 */
function yoontaehoon_is_person_schema_page(): bool {
	if ( is_front_page() ) {
		return true;
	}

	if ( is_page_template( 'page-about' ) ) {
		return true;
	}

	if ( is_page( array( 'about', 'profile', '소개' ) ) ) {
		return true;
	}

	return false;
}

/**
 * Build Schema.org Person entity.
 *
 * @return array<string, mixed>
 */
function yoontaehoon_build_person_schema(): array {
	$profile = yoontaehoon_get_profile_settings();
	$schema  = array(
		'@type' => 'Person',
		'@id'   => home_url( '/#person' ),
		'name'  => '' !== $profile['person_name'] ? $profile['person_name'] : (string) get_bloginfo( 'name' ),
		'url'   => home_url( '/' ),
	);

	if ( '' !== $profile['job_title'] ) {
		$schema['jobTitle'] = $profile['job_title'];
	}

	if ( '' !== $profile['description'] ) {
		$schema['description'] = $profile['description'];
	}

	if ( '' !== $profile['image_url'] ) {
		$schema['image'] = $profile['image_url'];
	}

	if ( '' !== $profile['email'] ) {
		$schema['email'] = 'mailto:' . $profile['email'];
	}

	if ( '' !== $profile['same_as'] ) {
		$urls = array_values(
			array_filter(
				array_map( 'trim', explode( "\n", $profile['same_as'] ) )
			)
		);
		if ( ! empty( $urls ) ) {
			$schema['sameAs'] = $urls;
		}
	}

	if ( '' !== $profile['knows_about'] ) {
		$topics = array_values(
			array_filter(
				array_map( 'trim', explode( ',', $profile['knows_about'] ) )
			)
		);
		if ( ! empty( $topics ) ) {
			$schema['knowsAbout'] = $topics;
		}
	}

	return $schema;
}

/**
 * Collect image URLs from featured image and gallery/image blocks in a portfolio item.
 *
 * @param int     $post_id Portfolio post ID.
 * @param WP_Post $post    Portfolio post object.
 * @return array<int, string>
 */
function yoontaehoon_collect_portfolio_images( int $post_id, WP_Post $post ): array {
	$images = array();

	$featured = get_the_post_thumbnail_url( $post_id, 'full' );
	if ( is_string( $featured ) && '' !== $featured ) {
		$images[] = $featured;
	}

	$blocks = parse_blocks( (string) $post->post_content );
	yoontaehoon_walk_blocks_for_images( $blocks, $images );

	return array_values( array_unique( $images ) );
}

/**
 * Recursively gather image URLs from core/image and core/gallery blocks.
 *
 * @param array<int, array<string, mixed>> $blocks Parsed blocks.
 * @param array<int, string>               $images Collected URLs by reference.
 */
function yoontaehoon_walk_blocks_for_images( array $blocks, array &$images ): void {
	foreach ( $blocks as $block ) {
		$name  = isset( $block['blockName'] ) && is_string( $block['blockName'] ) ? $block['blockName'] : '';
		$attrs = isset( $block['attrs'] ) && is_array( $block['attrs'] ) ? $block['attrs'] : array();

		if ( 'core/image' === $name ) {
			if ( ! empty( $attrs['id'] ) ) {
				$url = wp_get_attachment_image_url( absint( $attrs['id'] ), 'full' );
				if ( is_string( $url ) && '' !== $url ) {
					$images[] = $url;
				}
			} elseif ( isset( $block['innerHTML'] ) && is_string( $block['innerHTML'] ) ) {
				if ( preg_match( '/<img[^>]+src=["\']([^"\']+)["\']/i', $block['innerHTML'], $match ) ) {
					$url = esc_url_raw( $match[1] );
					if ( '' !== $url ) {
						$images[] = $url;
					}
				}
			}
		}

		if ( 'core/gallery' === $name && ! empty( $attrs['ids'] ) && is_array( $attrs['ids'] ) ) {
			foreach ( $attrs['ids'] as $attachment_id ) {
				$url = wp_get_attachment_image_url( absint( $attachment_id ), 'full' );
				if ( is_string( $url ) && '' !== $url ) {
					$images[] = $url;
				}
			}
		}

		if ( ! empty( $block['innerBlocks'] ) && is_array( $block['innerBlocks'] ) ) {
			yoontaehoon_walk_blocks_for_images( $block['innerBlocks'], $images );
		}
	}
}

/**
 * Build Schema.org CreativeWork entity for a single Portfolio item.
 *
 * @param int $post_id Portfolio post ID.
 * @return array<string, mixed>
 */
function yoontaehoon_build_creative_work_schema( int $post_id ): array {
	$post = get_post( $post_id );
	if ( ! $post instanceof WP_Post || 'portfolio' !== $post->post_type ) {
		return array();
	}

	$permalink     = (string) get_permalink( $post_id );
	$title         = wp_strip_all_tags( (string) get_the_title( $post_id ) );
	$description   = yoontaehoon_get_item_meta_description( $post_id );
	$published_iso = (string) get_the_date( DATE_W3C, $post_id );
	$modified_iso  = (string) get_the_modified_date( DATE_W3C, $post_id );
	$project_date  = trim( (string) get_post_meta( $post_id, '_yoontaehoon_project_date', true ) );
	$project_url   = trim( (string) get_post_meta( $post_id, '_yoontaehoon_project_url', true ) );
	$profile       = yoontaehoon_get_profile_settings();

	$schema = array(
		'@type'         => 'CreativeWork',
		'@id'           => $permalink . '#creativework',
		'name'          => $title,
		'headline'      => $title,
		'url'           => $permalink,
		'inLanguage'    => str_replace( '_', '-', (string) get_locale() ),
		'datePublished' => $published_iso,
		'dateModified'  => $modified_iso,
		'dateCreated'   => '' !== $project_date ? $project_date : $published_iso,
		'creator'       => array(
			'@type' => 'Person',
			'@id'   => home_url( '/#person' ),
			'name'  => '' !== $profile['person_name'] ? $profile['person_name'] : (string) get_bloginfo( 'name' ),
		),
	);

	if ( '' !== $description ) {
		$schema['description'] = $description;
	}

	$images = yoontaehoon_collect_portfolio_images( $post_id, $post );
	if ( 1 === count( $images ) ) {
		$schema['image'] = $images[0];
	} elseif ( count( $images ) > 1 ) {
		$schema['image'] = $images;
	}

	$categories = get_the_terms( $post_id, 'portfolio_category' );
	if ( is_array( $categories ) && ! empty( $categories ) ) {
		$genre_names = array();
		foreach ( $categories as $term ) {
			if ( $term instanceof WP_Term ) {
				$genre_names[] = $term->name;
			}
		}
		if ( ! empty( $genre_names ) ) {
			$schema['genre'] = $genre_names;
		}
	}

	$tags = get_the_terms( $post_id, 'portfolio_tag' );
	if ( is_array( $tags ) && ! empty( $tags ) ) {
		$tag_names = array();
		foreach ( $tags as $term ) {
			if ( $term instanceof WP_Term ) {
				$tag_names[] = $term->name;
			}
		}
		if ( ! empty( $tag_names ) ) {
			$schema['keywords'] = implode( ', ', $tag_names );
		}
	}

	if ( '' !== $project_url ) {
		$schema['sameAs'] = $project_url;
	}

	return $schema;
}

/**
 * Extract FAQ Question/Answer pairs from parsed blocks.
 *
 * Supports native WordPress core/details blocks and falls back to rank-math/faq-block
 * when Rank Math is inactive.
 *
 * @param array<int, array<string, mixed>> $blocks             Parsed blocks.
 * @param array<int, array<string, string>> $items             Collected Q&A pairs by reference.
 * @param bool                             $include_rank_math  Whether to also parse rank-math/faq-block.
 */
function yoontaehoon_walk_blocks_for_faq( array $blocks, array &$items, bool $include_rank_math, array &$visited_patterns = array() ): void {
	foreach ( $blocks as $block ) {
		$name = isset( $block['blockName'] ) && is_string( $block['blockName'] ) ? $block['blockName'] : '';

		if ( 'core/details' === $name ) {
			$inner_html = isset( $block['innerHTML'] ) && is_string( $block['innerHTML'] ) ? $block['innerHTML'] : '';
			$question   = '';
			if ( preg_match( '/<summary[^>]*>(.*?)<\/summary>/is', $inner_html, $match ) ) {
				$question = trim( wp_strip_all_tags( $match[1] ) );
			}

			$answer_parts = array();
			if ( ! empty( $block['innerBlocks'] ) && is_array( $block['innerBlocks'] ) ) {
				foreach ( $block['innerBlocks'] as $inner_block ) {
					$rendered = render_block( $inner_block );
					$text     = trim( (string) preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $rendered ) ) );
					if ( '' !== $text ) {
						$answer_parts[] = $text;
					}
				}
			}

			$answer = trim( implode( ' ', $answer_parts ) );
			if ( '' !== $question && '' !== $answer ) {
				$items[] = array(
					'question' => $question,
					'answer'   => $answer,
				);
			}
		} elseif ( $include_rank_math && 'rank-math/faq-block' === $name ) {
			$questions = $block['attrs']['questions'] ?? array();
			if ( is_array( $questions ) ) {
				foreach ( $questions as $entry ) {
					if ( ! is_array( $entry ) ) {
						continue;
					}
					if ( isset( $entry['visible'] ) && false === $entry['visible'] ) {
						continue;
					}
					$q = isset( $entry['title'] ) && is_string( $entry['title'] ) ? trim( wp_strip_all_tags( $entry['title'] ) ) : '';
					$a = isset( $entry['content'] ) && is_string( $entry['content'] ) ? trim( (string) preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $entry['content'] ) ) ) : '';
					if ( '' !== $q && '' !== $a ) {
						$items[] = array(
							'question' => $q,
							'answer'   => $a,
						);
					}
				}
			}
		} elseif ( 'core/pattern' === $name ) {
			$slug = $block['attrs']['slug'] ?? '';
			if ( is_string( $slug ) && '' !== $slug && ! in_array( $slug, $visited_patterns, true ) && class_exists( 'WP_Block_Patterns_Registry' ) ) {
				$visited_patterns[] = $slug;
				$registry           = WP_Block_Patterns_Registry::get_instance();
				if ( $registry->is_registered( $slug ) ) {
					$pattern = $registry->get_registered( $slug );
					if ( is_array( $pattern ) && ! empty( $pattern['content'] ) && is_string( $pattern['content'] ) ) {
						yoontaehoon_walk_blocks_for_faq( parse_blocks( $pattern['content'] ), $items, $include_rank_math, $visited_patterns );
					}
				}
			}
		}

		if ( 'core/details' !== $name && ! empty( $block['innerBlocks'] ) && is_array( $block['innerBlocks'] ) ) {
			yoontaehoon_walk_blocks_for_faq( $block['innerBlocks'], $items, $include_rank_math, $visited_patterns );
		}
	}
}

/**
 * Extract FAQ items for the current page or front-page template.
 *
 * @param bool $include_rank_math Whether to parse rank-math/faq-block.
 * @return array<int, array<string, string>>
 */
function yoontaehoon_get_current_page_faq_items( bool $include_rank_math = false ): array {
	$items = array();

	if ( is_singular() ) {
		$post = get_post( absint( get_queried_object_id() ) );
		if ( $post instanceof WP_Post && '' !== trim( (string) $post->post_content ) ) {
			yoontaehoon_walk_blocks_for_faq( parse_blocks( (string) $post->post_content ), $items, $include_rank_math );
		}
	}

	if ( is_front_page() && empty( $items ) && function_exists( 'get_block_template' ) ) {
		$template = get_block_template( get_stylesheet() . '//front-page', 'wp_template' );
		if ( $template && ! empty( $template->content ) && is_string( $template->content ) ) {
			yoontaehoon_walk_blocks_for_faq( parse_blocks( $template->content ), $items, $include_rank_math );
		}
	}

	return $items;
}

/**
 * Build Schema.org FAQPage entity from Q&A pairs.
 *
 * @param array<int, array<string, string>> $items Extracted Q&A pairs.
 * @return array<string, mixed>
 */
function yoontaehoon_build_faq_schema( array $items ): array {
	if ( empty( $items ) ) {
		return array();
	}

	$main_entity = array();
	foreach ( $items as $item ) {
		$main_entity[] = array(
			'@type'          => 'Question',
			'name'           => $item['question'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $item['answer'],
			),
		);
	}

	return array(
		'@type'      => 'FAQPage',
		'mainEntity' => $main_entity,
	);
}

/**
 * Check if a Rank Math JSON-LD graph array already contains a given @type.
 *
 * @param array<string, mixed> $graph       Rank Math JSON-LD array.
 * @param string               $target_type Schema @type to check.
 * @return string|null Matching array key, or null.
 */
function yoontaehoon_find_schema_type_key( array $graph, string $target_type ): ?string {
	foreach ( $graph as $key => $entity ) {
		if ( ! is_array( $entity ) || ! isset( $entity['@type'] ) ) {
			continue;
		}
		$type = $entity['@type'];
		if ( is_string( $type ) && $target_type === $type ) {
			return (string) $key;
		}
		if ( is_array( $type ) && in_array( $target_type, $type, true ) ) {
			return (string) $key;
		}
	}
	return null;
}

/**
 * Integrate Person, CreativeWork, and FAQPage entities into Rank Math's JSON-LD graph.
 *
 * @param array<string, mixed> $data Rank Math JSON-LD entities.
 * @return array<string, mixed>
 */
function yoontaehoon_extend_rank_math_jsonld( array $data ): array {
	yoontaehoon_rank_math_jsonld_handled( true );

	if ( yoontaehoon_is_person_schema_page() ) {
		$person       = yoontaehoon_build_person_schema();
		$existing_key = yoontaehoon_find_schema_type_key( $data, 'Person' );
		if ( null === $existing_key ) {
			$data['YoonTaehoonPerson'] = $person;
		} elseif ( is_array( $data[ $existing_key ] ) ) {
			foreach ( array( 'jobTitle', 'description', 'sameAs', 'knowsAbout', 'image', 'email' ) as $field ) {
				if ( empty( $data[ $existing_key ][ $field ] ) && ! empty( $person[ $field ] ) ) {
					$data[ $existing_key ][ $field ] = $person[ $field ];
				}
			}
		}
	}

	if ( is_singular( 'portfolio' ) && null === yoontaehoon_find_schema_type_key( $data, 'CreativeWork' ) ) {
		$creative_work = yoontaehoon_build_creative_work_schema( absint( get_queried_object_id() ) );
		if ( ! empty( $creative_work ) ) {
			$data['YoonTaehoonCreativeWork'] = $creative_work;
		}
	}

	if ( null === yoontaehoon_find_schema_type_key( $data, 'FAQPage' ) ) {
		$faq_items = yoontaehoon_get_current_page_faq_items( false );
		$faq       = yoontaehoon_build_faq_schema( $faq_items );
		if ( ! empty( $faq ) ) {
			$data['YoonTaehoonFAQPage'] = $faq;
		}
	}

	return $data;
}
add_filter( 'rank_math/json_ld', 'yoontaehoon_extend_rank_math_jsonld', 99 );

/**
 * Output standalone JSON-LD script when Rank Math JSON-LD did not run.
 */
function yoontaehoon_output_fallback_jsonld(): void {
	if ( yoontaehoon_rank_math_jsonld_handled() ) {
		return;
	}

	$graph = array();

	if ( yoontaehoon_is_person_schema_page() ) {
		$graph[] = yoontaehoon_build_person_schema();
	}

	if ( is_singular( 'portfolio' ) ) {
		$creative_work = yoontaehoon_build_creative_work_schema( absint( get_queried_object_id() ) );
		if ( ! empty( $creative_work ) ) {
			$graph[] = $creative_work;
		}
	}

	$faq_items = yoontaehoon_get_current_page_faq_items( true );
	$faq       = yoontaehoon_build_faq_schema( $faq_items );
	if ( ! empty( $faq ) ) {
		$graph[] = $faq;
	}

	if ( empty( $graph ) ) {
		return;
	}

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	$json = wp_json_encode( $payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG );
	if ( ! is_string( $json ) || '' === $json ) {
		return;
	}

	echo "<script type=\"application/ld+json\">\n" . $json . "\n</script>\n";
}
add_action( 'wp_head', 'yoontaehoon_output_fallback_jsonld', 99 );
