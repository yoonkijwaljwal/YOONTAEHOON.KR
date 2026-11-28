<?php
/**
 * Title: 포트폴리오 작업 (Portfolio Work)
 * Slug: yoontaehoon/portfolio-work
 * Categories: yoontaehoon
 * Post Types: portfolio
 * Description: 포트폴리오 새 작업 작성 시 제목 요약, 대표/상세 이미지, 설명, 갤러리를 일정한 레이아웃으로 채우는 패턴입니다.
 */

declare(strict_types=1);
?>
<!-- wp:group {"tagName":"section","layout":{"type":"constrained"}} -->
<section class="wp-block-group">
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php esc_html_e( '작업 개요', 'yoontaehoon' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p><?php esc_html_e( '프로젝트 배경, 역할, 핵심 결과물을 간단히 설명하세요. (작업 제목은 상단 제목 입력란에, 대표 이미지는 우측 사이드바의 대표 이미지에서 설정합니다.)', 'yoontaehoon' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:image {"sizeSlug":"large"} -->
	<figure class="wp-block-image size-large"><img alt=""/></figure>
	<!-- /wp:image -->

	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php esc_html_e( '상세 설명', 'yoontaehoon' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p><?php esc_html_e( '작업 과정, 사용 도구, 문제 해결 내용 등을 자유롭게 작성하세요.', 'yoontaehoon' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php esc_html_e( '작업 갤러리', 'yoontaehoon' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:gallery {"columns":3,"linkTo":"none"} -->
	<figure class="wp-block-gallery has-nested-images columns-3 is-cropped"></figure>
	<!-- /wp:gallery -->
</section>
<!-- /wp:group -->
