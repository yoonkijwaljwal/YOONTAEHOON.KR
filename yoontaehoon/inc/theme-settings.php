<?php
/**
 * Theme profile settings for Person JSON-LD structured data.
 *
 * @package YoonTaehoon
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Retrieve saved site profile settings with safe defaults.
 *
 * @return array<string, string>
 */
function yoontaehoon_get_profile_settings(): array {
	$saved = get_option( 'yoontaehoon_profile_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	$defaults = array(
		'person_name' => (string) get_bloginfo( 'name' ),
		'job_title'   => '',
		'description' => (string) get_bloginfo( 'description' ),
		'image_url'   => (string) get_site_icon_url( 512 ),
		'email'       => '',
		'same_as'     => '',
		'knows_about' => '',
	);

	$merged = array();
	foreach ( $defaults as $key => $default ) {
		$value          = isset( $saved[ $key ] ) && is_string( $saved[ $key ] ) ? trim( $saved[ $key ] ) : '';
		$merged[ $key ] = '' !== $value ? $value : $default;
	}

	return $merged;
}

/**
 * Register settings group and options page under Settings.
 */
function yoontaehoon_register_profile_settings(): void {
	register_setting(
		'yoontaehoon_profile_group',
		'yoontaehoon_profile_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'yoontaehoon_sanitize_profile_settings',
			'default'           => array(),
		)
	);
}
add_action( 'admin_init', 'yoontaehoon_register_profile_settings' );

/**
 * Add Settings > 사이트 프로필 / SEO admin page.
 */
function yoontaehoon_add_profile_settings_page(): void {
	add_options_page(
		__( '사이트 프로필 / SEO', 'yoontaehoon' ),
		__( '사이트 프로필 / SEO', 'yoontaehoon' ),
		'manage_options',
		'yoontaehoon-profile-seo',
		'yoontaehoon_render_profile_settings_page'
	);
}
add_action( 'admin_menu', 'yoontaehoon_add_profile_settings_page' );

/**
 * Sanitize profile settings input.
 *
 * @param mixed $input Raw option input.
 * @return array<string, string>
 */
function yoontaehoon_sanitize_profile_settings( $input ): array {
	if ( ! is_array( $input ) ) {
		return array();
	}

	$same_as_lines = array();
	if ( isset( $input['same_as'] ) && is_string( $input['same_as'] ) ) {
		$lines = preg_split( '/\r\n|\r|\n/', $input['same_as'] );
		if ( is_array( $lines ) ) {
			foreach ( $lines as $line ) {
				$clean_url = esc_url_raw( trim( $line ) );
				if ( '' !== $clean_url ) {
					$same_as_lines[] = $clean_url;
				}
			}
		}
	}

	return array(
		'person_name' => isset( $input['person_name'] ) && is_string( $input['person_name'] ) ? sanitize_text_field( $input['person_name'] ) : '',
		'job_title'   => isset( $input['job_title'] ) && is_string( $input['job_title'] ) ? sanitize_text_field( $input['job_title'] ) : '',
		'description' => isset( $input['description'] ) && is_string( $input['description'] ) ? sanitize_textarea_field( $input['description'] ) : '',
		'image_url'   => isset( $input['image_url'] ) && is_string( $input['image_url'] ) ? esc_url_raw( trim( $input['image_url'] ) ) : '',
		'email'       => isset( $input['email'] ) && is_string( $input['email'] ) ? sanitize_email( $input['email'] ) : '',
		'same_as'     => implode( "\n", $same_as_lines ),
		'knows_about' => isset( $input['knows_about'] ) && is_string( $input['knows_about'] ) ? sanitize_text_field( $input['knows_about'] ) : '',
	);
}

/**
 * Render the Settings > 사이트 프로필 / SEO page.
 */
function yoontaehoon_render_profile_settings_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$raw = get_option( 'yoontaehoon_profile_settings', array() );
	if ( ! is_array( $raw ) ) {
		$raw = array();
	}

	$person_name = isset( $raw['person_name'] ) && is_string( $raw['person_name'] ) ? $raw['person_name'] : '';
	$job_title   = isset( $raw['job_title'] ) && is_string( $raw['job_title'] ) ? $raw['job_title'] : '';
	$description = isset( $raw['description'] ) && is_string( $raw['description'] ) ? $raw['description'] : '';
	$image_url   = isset( $raw['image_url'] ) && is_string( $raw['image_url'] ) ? $raw['image_url'] : '';
	$email       = isset( $raw['email'] ) && is_string( $raw['email'] ) ? $raw['email'] : '';
	$same_as     = isset( $raw['same_as'] ) && is_string( $raw['same_as'] ) ? $raw['same_as'] : '';
	$knows_about = isset( $raw['knows_about'] ) && is_string( $raw['knows_about'] ) ? $raw['knows_about'] : '';
	?>
	<div class="wrap">
		<h1><?php esc_html_e( '사이트 프로필 / SEO (Person JSON-LD)', 'yoontaehoon' ); ?></h1>
		<p><?php esc_html_e( '홈 및 소개(About) 페이지의 Person JSON-LD와 포트폴리오 CreativeWork 작성자 정보에 사용됩니다. 비워 둔 항목은 워드프레스 일반 설정 값을 기본으로 사용합니다.', 'yoontaehoon' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'yoontaehoon_profile_group' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="yth_person_name"><?php esc_html_e( '이름 (Person Name)', 'yoontaehoon' ); ?></label></th>
					<td>
						<input type="text" id="yth_person_name" name="yoontaehoon_profile_settings[person_name]" value="<?php echo esc_attr( $person_name ); ?>" class="regular-text" placeholder="<?php echo esc_attr( (string) get_bloginfo( 'name' ) ); ?>">
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="yth_job_title"><?php esc_html_e( '직함 / 역할 (Job Title)', 'yoontaehoon' ); ?></label></th>
					<td>
						<input type="text" id="yth_job_title" name="yoontaehoon_profile_settings[job_title]" value="<?php echo esc_attr( $job_title ); ?>" class="regular-text" placeholder="<?php esc_attr_e( '예: 프로덕트 디자이너 / 개발자', 'yoontaehoon' ); ?>">
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="yth_description"><?php esc_html_e( '프로필 소개 (Description)', 'yoontaehoon' ); ?></label></th>
					<td>
						<textarea id="yth_description" name="yoontaehoon_profile_settings[description]" rows="3" class="large-text" placeholder="<?php echo esc_attr( (string) get_bloginfo( 'description' ) ); ?>"><?php echo esc_textarea( $description ); ?></textarea>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="yth_image_url"><?php esc_html_e( '프로필 이미지 URL', 'yoontaehoon' ); ?></label></th>
					<td>
						<input type="url" id="yth_image_url" name="yoontaehoon_profile_settings[image_url]" value="<?php echo esc_attr( $image_url ); ?>" class="regular-text" placeholder="https://">
						<p class="description"><?php esc_html_e( '미디어 라이브러리에 업로드한 이미지 URL을 입력하거나 비워 두면 사이트 아이콘이 사용됩니다.', 'yoontaehoon' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="yth_email"><?php esc_html_e( '공개 이메일 (선택)', 'yoontaehoon' ); ?></label></th>
					<td>
						<input type="email" id="yth_email" name="yoontaehoon_profile_settings[email]" value="<?php echo esc_attr( $email ); ?>" class="regular-text">
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="yth_same_as"><?php esc_html_e( '소셜 / 외부 링크 (sameAs)', 'yoontaehoon' ); ?></label></th>
					<td>
						<textarea id="yth_same_as" name="yoontaehoon_profile_settings[same_as]" rows="4" class="large-text" placeholder="https://github.com/username&#10;https://www.linkedin.com/in/username"><?php echo esc_textarea( $same_as ); ?></textarea>
						<p class="description"><?php esc_html_e( '한 줄에 하나씩 URL을 입력하세요.', 'yoontaehoon' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="yth_knows_about"><?php esc_html_e( '전문 분야 (knowsAbout)', 'yoontaehoon' ); ?></label></th>
					<td>
						<input type="text" id="yth_knows_about" name="yoontaehoon_profile_settings[knows_about]" value="<?php echo esc_attr( $knows_about ); ?>" class="large-text" placeholder="<?php esc_attr_e( '예: UI/UX 디자인, 웹 개발, 브랜딩', 'yoontaehoon' ); ?>">
						<p class="description"><?php esc_html_e( '쉼표(,)로 구분해 입력하세요.', 'yoontaehoon' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button( __( '설정 저장', 'yoontaehoon' ) ); ?>
		</form>
	</div>
	<?php
}
