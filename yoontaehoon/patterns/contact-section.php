<?php
/**
 * Title: 문의 (Contact Form 7) 섹션
 * Slug: yoontaehoon/contact-section
 * Categories: yoontaehoon
 * Description: Contact Form 7 블록 또는 숏코드를 배치하는 문의 섹션입니다.
 */

declare(strict_types=1);
?>
<!-- wp:group {"tagName":"section","layout":{"type":"constrained"}} -->
<section class="wp-block-group">
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php esc_html_e( '프로젝트 및 협업 문의', 'yoontaehoon' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"muted"} -->
	<p class="has-muted-color has-text-color"><?php esc_html_e( '아래 양식을 통해 문의해 주시면 확인 후 회신드리겠습니다.', 'yoontaehoon' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph -->
	<p><?php esc_html_e( '※ 이 문단을 삭제하고 블록 추가(+)에서 "Contact Form 7" 블록을 선택하거나 [contact-form-7] 숏코드를 삽입하세요.', 'yoontaehoon' ); ?></p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
