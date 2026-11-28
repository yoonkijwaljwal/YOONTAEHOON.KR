<?php
/**
 * Title: 소개 (About) 섹션
 * Slug: yoontaehoon/about-section
 * Categories: yoontaehoon
 * Description: 개인 소개, 주요 경력, 전문 분야를 정리하는 기본 섹션입니다.
 */

declare(strict_types=1);
?>
<!-- wp:group {"tagName":"section","layout":{"type":"constrained"}} -->
<section class="wp-block-group">
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php esc_html_e( '프로필', 'yoontaehoon' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p><?php esc_html_e( '여기에 간단한 자기소개와 핵심 전문 분야를 작성하세요. 페이지 템플릿을 "소개 (About)"로 지정하면 Person JSON-LD가 자동 출력됩니다.', 'yoontaehoon' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php esc_html_e( '주요 경력 및 역량', 'yoontaehoon' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:list -->
	<ul class="wp-block-list">
		<!-- wp:list-item -->
		<li><?php esc_html_e( '경력 또는 주요 프로젝트 항목 1', 'yoontaehoon' ); ?></li>
		<!-- /wp:list-item -->
		<!-- wp:list-item -->
		<li><?php esc_html_e( '경력 또는 주요 프로젝트 항목 2', 'yoontaehoon' ); ?></li>
		<!-- /wp:list-item -->
	</ul>
	<!-- /wp:list -->
</section>
<!-- /wp:group -->
