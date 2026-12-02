<?php
/**
 * 主题设置：站点标识、主页文字与底部版权。
 *
 * @package PureAura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 返回所有设置的默认值。
 *
 * @return array
 */
function pureaura_default_options() {
	return array(
		'logo_mode'         => 'text',
		'logo_image_id'     => 0,
		'intro_title'       => '',
		'intro_description' => '',
		'footer_text'       => '',
	);
}

/**
 * 返回合并默认值后的全部设置。
 *
 * @return array
 */
function pureaura_get_options() {
	static $options = null;

	if ( null === $options ) {
		$options = wp_parse_args( (array) get_option( 'pureaura_options', array() ), pureaura_default_options() );
	}

	return $options;
}

/**
 * 读取单个设置项。
 *
 * @param string $key 设置键名。
 * @return mixed
 */
function pureaura_get_option( $key ) {
	$options = pureaura_get_options();

	return array_key_exists( $key, $options ) ? $options[ $key ] : '';
}

/**
 * 主页标题，留空时回退到站点名称。
 *
 * @return string
 */
function pureaura_get_intro_title() {
	$value = pureaura_get_option( 'intro_title' );

	return '' !== $value ? $value : get_bloginfo( 'name' );
}

/**
 * 主页说明，留空时回退到站点副标题。
 *
 * @return string
 */
function pureaura_get_intro_description() {
	$value = pureaura_get_option( 'intro_description' );

	return '' !== $value ? $value : get_bloginfo( 'description' );
}

/**
 * 底部版权，留空时回退到默认版权。
 *
 * @return string
 */
function pureaura_get_footer_text() {
	$value = pureaura_get_option( 'footer_text' );

	if ( '' !== $value ) {
		return $value;
	}

	return sprintf(
		/* translators: 1: 年份，2: 站点名称 */
		__( '© %1$s %2$s', 'pureaura' ),
		wp_date( 'Y' ),
		get_bloginfo( 'name' )
	);
}

/**
 * 在“外观”菜单下注册主题设置页。
 */
function pureaura_register_settings_page() {
	add_theme_page(
		esc_html__( 'PureAura 设置', 'pureaura' ),
		esc_html__( 'PureAura 设置', 'pureaura' ),
		'edit_theme_options',
		'pureaura-settings',
		'pureaura_render_settings_page'
	);
}
add_action( 'admin_menu', 'pureaura_register_settings_page' );

/**
 * 注册设置项与校验回调。
 */
function pureaura_register_settings() {
	register_setting(
		'pureaura_settings',
		'pureaura_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'pureaura_sanitize_options',
			'default'           => pureaura_default_options(),
		)
	);
}
add_action( 'admin_init', 'pureaura_register_settings' );

/**
 * 让保存设置时的权限校验与设置页一致。
 *
 * @return string
 */
function pureaura_settings_capability() {
	return 'edit_theme_options';
}
add_filter( 'option_page_capability_pureaura_settings', 'pureaura_settings_capability' );

/**
 * 校验并清洗提交的设置。
 *
 * @param mixed $input 表单提交值。
 * @return array
 */
function pureaura_sanitize_options( $input ) {
	$input = is_array( $input ) ? $input : array();

	$logo_mode = isset( $input['logo_mode'] ) && 'image' === $input['logo_mode'] ? 'image' : 'text';
	$image_id  = isset( $input['logo_image_id'] ) ? absint( $input['logo_image_id'] ) : 0;

	if ( $image_id && ! wp_attachment_is_image( $image_id ) ) {
		$image_id = 0;
	}

	return array(
		'logo_mode'         => $logo_mode,
		'logo_image_id'     => $image_id,
		'intro_title'       => isset( $input['intro_title'] ) ? sanitize_text_field( wp_unslash( $input['intro_title'] ) ) : '',
		'intro_description' => isset( $input['intro_description'] ) ? sanitize_textarea_field( wp_unslash( $input['intro_description'] ) ) : '',
		'footer_text'       => isset( $input['footer_text'] ) ? sanitize_text_field( wp_unslash( $input['footer_text'] ) ) : '',
	);
}

/**
 * 设置页专用脚本与样式。
 *
 * @param string $hook 当前后台页面标识。
 */
function pureaura_admin_assets( $hook ) {
	if ( 'appearance_page_pureaura-settings' !== $hook ) {
		return;
	}

	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_media();
	wp_enqueue_style( 'pureaura-admin', get_template_directory_uri() . '/assets/admin.css', array(), $version );
	wp_enqueue_script( 'pureaura-admin', get_template_directory_uri() . '/assets/admin.js', array( 'media' ), $version, true );
}
add_action( 'admin_enqueue_scripts', 'pureaura_admin_assets' );

/**
 * 输出设置页。
 */
function pureaura_render_settings_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$options  = pureaura_get_options();
	$image_id = (int) $options['logo_image_id'];
	?>
	<div class="wrap pureaura-settings">
		<h1><?php esc_html_e( 'PureAura 设置', 'pureaura' ); ?></h1>
		<form id="pureaura-settings-form" method="post" action="options.php">
			<?php settings_fields( 'pureaura_settings' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( '站点标识', 'pureaura' ); ?></th>
					<td>
						<fieldset class="pureaura-settings__choices">
							<label>
								<input type="radio" name="pureaura_options[logo_mode]" value="text" <?php checked( 'text', $options['logo_mode'] ); ?>>
								<?php esc_html_e( '显示文字名称', 'pureaura' ); ?>
							</label>
							<label>
								<input type="radio" name="pureaura_options[logo_mode]" value="image" <?php checked( 'image', $options['logo_mode'] ); ?>>
								<?php esc_html_e( '显示图片标识', 'pureaura' ); ?>
							</label>
						</fieldset>

						<div class="pureaura-logo-picker">
							<input type="hidden" class="pureaura-media-id" name="pureaura_options[logo_image_id]" value="<?php echo esc_attr( $image_id ); ?>">
							<p class="pureaura-logo-preview<?php echo $image_id ? ' has-image' : ''; ?>">
								<?php
								if ( $image_id ) {
									echo wp_get_attachment_image(
										$image_id,
										'medium',
										false,
										array( 'class' => 'pureaura-logo-preview__image' )
									);
								}
								?>
							</p>
							<p class="pureaura-logo-actions">
								<button type="button" class="button pureaura-media-select" data-title="<?php esc_attr_e( '媒体库中选择图片', 'pureaura' ); ?>" data-button="<?php esc_attr_e( '使用此图片', 'pureaura' ); ?>">
									<?php esc_html_e( '选择图片', 'pureaura' ); ?>
								</button>
								<button type="button" class="button pureaura-media-remove">
									<?php esc_html_e( '移除图片', 'pureaura' ); ?>
								</button>
							</p>
							<p class="description"><?php esc_html_e( '建议使用背景透明的 PNG 或 SVG 图片，显示高度约为 40px。', 'pureaura' ); ?></p>
						</div>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="pureaura-intro-title"><?php esc_html_e( '主页标题', 'pureaura' ); ?></label></th>
					<td>
						<input type="text" class="regular-text" id="pureaura-intro-title" name="pureaura_options[intro_title]" value="<?php echo esc_attr( $options['intro_title'] ); ?>">
						<p class="description"><?php esc_html_e( '留空则显示站点名称。', 'pureaura' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="pureaura-intro-description"><?php esc_html_e( '主页说明', 'pureaura' ); ?></label></th>
					<td>
						<textarea class="large-text" rows="2" id="pureaura-intro-description" name="pureaura_options[intro_description]"><?php echo esc_textarea( $options['intro_description'] ); ?></textarea>
						<p class="description"><?php esc_html_e( '显示在主页标题下方，留空则显示站点副标题。', 'pureaura' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="pureaura-footer-text"><?php esc_html_e( '底部版权', 'pureaura' ); ?></label></th>
					<td>
						<input type="text" class="regular-text" id="pureaura-footer-text" name="pureaura_options[footer_text]" value="<?php echo esc_attr( $options['footer_text'] ); ?>">
						<p class="description"><?php esc_html_e( '留空则显示默认版权信息。', 'pureaura' ); ?></p>
					</td>
				</tr>
			</table>
			<p class="submit pureaura-settings__submit">
				<?php submit_button( esc_html__( '保存更改', 'pureaura' ), 'primary', 'submit', false ); ?>
			</p>
		</form>
	</div>
	<?php
}
