<?php
/**
 * 主题设置：站点标识与主页文字。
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
		'logo_mode'          => 'text',
		'logo_image_id'      => 0,
		'intro_title'        => '',
		'intro_description'  => '',
		'intro_show_title'       => 1,
		'intro_show_description' => 1,
		'intro_show_image'   => 0,
		'intro_layout'       => 'image-left',
		'intro_image_id'     => 0,
		'intro_image_size'   => 50,
		'intro_image_size_mobile' => 100,
		'show_wave'          => 1,
		'wave_text'          => '',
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
 * 底部波浪上的文字，留空时回退到站点名称。
 *
 * @return string
 */
function pureaura_get_wave_text() {
	$value = pureaura_get_option( 'wave_text' );

	return '' !== $value ? $value : get_bloginfo( 'name' );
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

	$intro_layout = isset( $input['intro_layout'] ) && in_array( $input['intro_layout'], array( 'image-left', 'image-right' ), true ) ? $input['intro_layout'] : 'image-left';
	$intro_image  = isset( $input['intro_image_id'] ) ? absint( $input['intro_image_id'] ) : 0;

	if ( $intro_image && ! wp_attachment_is_image( $intro_image ) ) {
		$intro_image = 0;
	}

	// 图片大小是后台滑块的百分比（桌面端和手机端分开）：只接受 0% 到 100%、以 5% 为一档，超出范围或乱填的值收回到最近的一档；手机端没存过时默认占满整行（100%）
	$intro_size = isset( $input['intro_image_size'] ) ? absint( $input['intro_image_size'] ) : 50;
	$intro_size = max( 0, min( 100, (int) round( $intro_size / 5 ) * 5 ) );
	$intro_size_mobile = isset( $input['intro_image_size_mobile'] ) ? absint( $input['intro_image_size_mobile'] ) : 100;
	$intro_size_mobile = max( 0, min( 100, (int) round( $intro_size_mobile / 5 ) * 5 ) );

	return array(
		'logo_mode'          => $logo_mode,
		'logo_image_id'      => $image_id,
		'intro_title'        => isset( $input['intro_title'] ) ? sanitize_text_field( wp_unslash( $input['intro_title'] ) ) : '',
		'intro_description'  => isset( $input['intro_description'] ) ? sanitize_textarea_field( wp_unslash( $input['intro_description'] ) ) : '',
		// 勾选框没勾选时根本不会提交这个值，所以有没有这个键就代表勾没勾
		'intro_show_title'       => isset( $input['intro_show_title'] ) ? 1 : 0,
		'intro_show_description' => isset( $input['intro_show_description'] ) ? 1 : 0,
		'intro_show_image'   => isset( $input['intro_show_image'] ) ? 1 : 0,
		'intro_layout'       => $intro_layout,
		'intro_image_id'     => $intro_image,
		'intro_image_size'   => $intro_size,
		'intro_image_size_mobile' => $intro_size_mobile,
		'show_wave'          => isset( $input['show_wave'] ) ? 1 : 0,
		'wave_text'          => isset( $input['wave_text'] ) ? sanitize_text_field( wp_unslash( $input['wave_text'] ) ) : '',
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
 * 输出一个图片选择控件：隐藏的附件编号、预览图和选图/移除按钮。
 *
 * @param int    $image_id 附件编号，没有图时传 0。
 * @param string $field    设置键名。
 * @param bool   $is_large 预览图是否放大显示（主页图片用，标识图用小图）。
 */
function pureaura_render_media_picker( $image_id, $field, $is_large = false ) {
	?>
	<div class="pureaura-media-picker">
		<input type="hidden" class="pureaura-media-id" name="pureaura_options[<?php echo esc_attr( $field ); ?>]" value="<?php echo esc_attr( $image_id ); ?>">
		<p class="pureaura-media-preview<?php echo $is_large ? ' pureaura-media-preview--large' : ''; ?><?php echo $image_id ? ' has-image' : ''; ?>">
			<?php
			if ( $image_id ) {
				echo wp_get_attachment_image(
					$image_id,
					'medium',
					false,
					array( 'class' => 'pureaura-media-preview__image' )
				);
			}
			?>
		</p>
		<p class="pureaura-media-actions">
			<button type="button" class="button pureaura-media-select" data-title="<?php esc_attr_e( '媒体库中选择图片', 'pureaura' ); ?>" data-button="<?php esc_attr_e( '使用此图片', 'pureaura' ); ?>">
				<?php esc_html_e( '选择图片', 'pureaura' ); ?>
			</button>
			<button type="button" class="button pureaura-media-remove">
				<?php esc_html_e( '移除图片', 'pureaura' ); ?>
			</button>
		</p>
	</div>
	<?php
}

/**
 * 输出设置页。
 */
function pureaura_render_settings_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$options        = pureaura_get_options();
	$image_id       = (int) $options['logo_image_id'];
	$intro_image_id = (int) $options['intro_image_id'];
	?>
	<div class="wrap pureaura-settings">
		<h1><?php esc_html_e( 'PureAura 设置', 'pureaura' ); ?></h1>
		<form id="pureaura-settings-form" method="post" action="options.php">
			<?php settings_fields( 'pureaura_settings' ); ?>
			<h2 class="pureaura-settings__heading"><?php esc_html_e( '站点标识', 'pureaura' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( '显示方式', 'pureaura' ); ?></th>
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

						<?php pureaura_render_media_picker( $image_id, 'logo_image_id' ); ?>
						<p class="description"><?php esc_html_e( '建议使用背景透明的 PNG 或 SVG 图片，显示高度约为 40px。', 'pureaura' ); ?></p>
					</td>
				</tr>
			</table>

			<h2 class="pureaura-settings__heading"><?php esc_html_e( '主页设置', 'pureaura' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="pureaura-intro-title"><?php esc_html_e( '主页标题', 'pureaura' ); ?></label></th>
					<td>
						<input type="text" class="regular-text" id="pureaura-intro-title" name="pureaura_options[intro_title]" value="<?php echo esc_attr( $options['intro_title'] ); ?>">
						<p>
							<label>
								<input type="checkbox" id="pureaura-intro-show-title" name="pureaura_options[intro_show_title]" value="1" <?php checked( $options['intro_show_title'] ); ?>>
								<?php esc_html_e( '显示标题', 'pureaura' ); ?>
							</label>
						</p>
						<p class="description"><?php esc_html_e( '留空则显示站点名称。', 'pureaura' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="pureaura-intro-description"><?php esc_html_e( '主页说明', 'pureaura' ); ?></label></th>
					<td>
						<textarea class="large-text" rows="2" id="pureaura-intro-description" name="pureaura_options[intro_description]"><?php echo esc_textarea( $options['intro_description'] ); ?></textarea>
						<p>
							<label>
								<input type="checkbox" id="pureaura-intro-show-description" name="pureaura_options[intro_show_description]" value="1" <?php checked( $options['intro_show_description'] ); ?>>
								<?php esc_html_e( '显示说明', 'pureaura' ); ?>
							</label>
						</p>
						<p class="description"><?php esc_html_e( '显示在主页标题下方，留空则显示站点副标题。', 'pureaura' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="pureaura-intro-show-image"><?php esc_html_e( '显示主页图片', 'pureaura' ); ?></label></th>
					<td>
						<label>
							<input type="checkbox" id="pureaura-intro-show-image" name="pureaura_options[intro_show_image]" value="1" <?php checked( $options['intro_show_image'] ); ?>>
							<?php esc_html_e( '在主页标题旁边显示图片', 'pureaura' ); ?>
						</label>
						<p class="description"><?php esc_html_e( '标题、说明、图片三个都不勾选时，主页介绍区不显示，直接显示文章列表。', 'pureaura' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( '图片位置', 'pureaura' ); ?></th>
					<td>
						<fieldset class="pureaura-settings__choices">
							<label>
								<input type="radio" name="pureaura_options[intro_layout]" value="image-left" <?php checked( 'image-left', $options['intro_layout'] ); ?>>
								<?php esc_html_e( '图片在左，文字在右', 'pureaura' ); ?>
							</label>
							<label>
								<input type="radio" name="pureaura_options[intro_layout]" value="image-right" <?php checked( 'image-right', $options['intro_layout'] ); ?>>
								<?php esc_html_e( '文字在左，图片在右', 'pureaura' ); ?>
							</label>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( '主页图片', 'pureaura' ); ?></th>
					<td>
						<?php pureaura_render_media_picker( $intro_image_id, 'intro_image_id', true ); ?>
						<p class="description"><?php esc_html_e( '从媒体库选择一张图片；开启“显示主页图片”后显示，没选图片时主页只显示文字。', 'pureaura' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="pureaura-intro-image-size"><?php esc_html_e( '桌面端图片大小', 'pureaura' ); ?></label></th>
					<td>
						<span class="pureaura-settings__size">
							<input type="range" id="pureaura-intro-image-size" name="pureaura_options[intro_image_size]" min="0" max="100" step="5" value="<?php echo esc_attr( $options['intro_image_size'] ); ?>">
							<output id="pureaura-intro-image-size-value" for="pureaura-intro-image-size"><?php echo esc_html( $options['intro_image_size'] ); ?>%</output>
						</span>
						<p class="description"><?php esc_html_e( '电脑上图片占主页介绍区宽度的比例，50% 是图片和文字各一半，0% 不显示图片。', 'pureaura' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="pureaura-intro-image-size-mobile"><?php esc_html_e( '手机端图片大小', 'pureaura' ); ?></label></th>
					<td>
						<span class="pureaura-settings__size">
							<input type="range" id="pureaura-intro-image-size-mobile" name="pureaura_options[intro_image_size_mobile]" min="0" max="100" step="5" value="<?php echo esc_attr( $options['intro_image_size_mobile'] ); ?>">
							<output id="pureaura-intro-image-size-mobile-value" for="pureaura-intro-image-size-mobile"><?php echo esc_html( $options['intro_image_size_mobile'] ); ?>%</output>
						</span>
						<p class="description"><?php esc_html_e( '手机上图片占整行宽度的比例，100% 占满整行，调小后图片居中显示。', 'pureaura' ); ?></p>
					</td>
				</tr>
			</table>

			<h2 class="pureaura-settings__heading"><?php esc_html_e( '页面底部', 'pureaura' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="pureaura-show-wave"><?php esc_html_e( '显示底部波浪', 'pureaura' ); ?></label></th>
					<td>
						<label>
							<input type="checkbox" id="pureaura-show-wave" name="pureaura_options[show_wave]" value="1" <?php checked( $options['show_wave'] ); ?>>
							<?php esc_html_e( '滑到页面最下面时显示波浪图案', 'pureaura' ); ?>
						</label>
						<p class="description"><?php esc_html_e( '关闭后页面底部不再留波浪的位置，所有页面都不显示。', 'pureaura' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="pureaura-wave-text"><?php esc_html_e( '波浪上的文字', 'pureaura' ); ?></label></th>
					<td>
						<input type="text" class="regular-text" id="pureaura-wave-text" name="pureaura_options[wave_text]" value="<?php echo esc_attr( $options['wave_text'] ); ?>">
						<p class="description"><?php esc_html_e( '显示在底部波浪上，留空则显示站点名称。', 'pureaura' ); ?></p>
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
