<?php
/**
 * Title: 자주 묻는 질문 (FAQ / JSON-LD 자동 연동)
 * Slug: yoontaehoon/faq-section
 * Categories: yoontaehoon
 * Description: 워드프레스 기본 세부 정보(Details) 블록 기반 FAQ 섹션입니다. 추가한 질문과 답변이 FAQPage JSON-LD로 자동 출력됩니다.
 */

declare(strict_types=1);
?>
<!-- wp:group {"tagName":"section","className":"yoontaehoon-faq","layout":{"type":"constrained"}} -->
<section class="wp-block-group yoontaehoon-faq">
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php esc_html_e( '자주 묻는 질문', 'yoontaehoon' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:details -->
	<details class="wp-block-details"><summary><?php esc_html_e( '프로젝트 의뢰는 어떻게 진행되나요?', 'yoontaehoon' ); ?></summary><!-- wp:paragraph -->
	<p><?php esc_html_e( '문의 페이지를 통해 프로젝트 개요, 일정, 예산을 보내주시면 검토 후 답변드립니다.', 'yoontaehoon' ); ?></p>
	<!-- /wp:paragraph --></details>
	<!-- /wp:details -->

	<!-- wp:details -->
	<details class="wp-block-details"><summary><?php esc_html_e( '작업 기간은 보통 얼마나 걸리나요?', 'yoontaehoon' ); ?></summary><!-- wp:paragraph -->
	<p><?php esc_html_e( '프로젝트 범위와 요구 사항에 따라 다르며, 초기 상담 시 예상 일정을 안내드립니다.', 'yoontaehoon' ); ?></p>
	<!-- /wp:paragraph --></details>
	<!-- /wp:details -->
</section>
<!-- /wp:group -->
