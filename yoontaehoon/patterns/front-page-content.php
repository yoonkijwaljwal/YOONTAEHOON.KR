<?php
/**
 * Title: 홈 기본 구성 (Hero + 포트폴리오 + FAQ)
 * Slug: yoontaehoon/front-page-content
 * Categories: yoontaehoon
 * Inserter: false
 */

declare(strict_types=1);

$portfolio_url = esc_url( home_url( '/portfolio/' ) );
$contact_url   = esc_url( home_url( '/contact/' ) );
$about_url     = esc_url( home_url( '/about/' ) );
$site_name     = esc_html( (string) get_bloginfo( 'name' ) );
$site_tagline  = esc_html( (string) get_bloginfo( 'description' ) );

if ( '' === $site_name ) {
	$site_name = esc_html__( '윤태훈', 'yoontaehoon' );
}
if ( '' === $site_tagline ) {
	$site_tagline = esc_html__( '포트폴리오 및 개인 작업 아카이브입니다. 외모 > 편집기에서 소개 문구와 섹션을 자유롭게 수정할 수 있습니다.', 'yoontaehoon' );
}
?>
<!-- wp:group {"tagName":"section","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:heading {"level":1} -->
	<h1 class="wp-block-heading"><?php echo $site_name; ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
	<p class="has-muted-color has-text-color has-large-font-size"><?php echo $site_tagline; ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo $portfolio_url; ?>"><?php esc_html_e( '포트폴리오 보기', 'yoontaehoon' ); ?></a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo $contact_url; ?>"><?php esc_html_e( '문의하기', 'yoontaehoon' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:heading {"level":2} -->
		<h2 class="wp-block-heading"><?php esc_html_e( '최근 포트폴리오', 'yoontaehoon' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"fontSize":"small"} -->
		<p class="has-small-font-size"><a href="<?php echo $portfolio_url; ?>"><?php esc_html_e( '전체 보기 →', 'yoontaehoon' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:query {"queryId":10,"query":{"perPage":6,"pages":0,"offset":0,"postType":"portfolio","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide"} -->
	<div class="wp-block-query alignwide">
		<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
			<!-- wp:group {"className":"yoontaehoon-portfolio-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group yoontaehoon-portfolio-card" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
				<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /-->
				<!-- wp:post-terms {"term":"portfolio_category"} /-->
				<!-- wp:post-title {"isLink":true,"level":3} /-->
				<!-- wp:post-date /-->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->

		<!-- wp:query-no-results -->
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color"><?php esc_html_e( '아직 등록된 포트폴리오 작업이 없습니다. 관리자 메뉴의 포트폴리오 > 새 작업 추가에서 첫 작업을 등록하세요.', 'yoontaehoon' ); ?></p>
			<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php esc_html_e( '소개', 'yoontaehoon' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p><?php esc_html_e( '주요 경력, 전문 분야, 작업 철학을 간단히 소개하는 영역입니다. 추후 Figma 디자인 적용 시 레이아웃을 교체할 수 있습니다.', 'yoontaehoon' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph {"fontSize":"small"} -->
	<p class="has-small-font-size"><a href="<?php echo $about_url; ?>"><?php esc_html_e( '자세한 소개 보기 →', 'yoontaehoon' ); ?></a></p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
