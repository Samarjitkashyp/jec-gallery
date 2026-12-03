<?php
/**
 * Plugin Name:       JEC Gallery
 * Plugin URI:        https://github.com/Samarjitkashyp/jec-gallery
 * Description:       Fast, lightweight WordPress photo gallery and image gallery plugin with responsive 2-column mobile grid, [jec_gallery] shortcode, CPT support, and per-post lightbox.
 * Version:           1.0.1
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Samarjit Kashyp
 * Author URI:        https://www.linkedin.com/in/samarjit-das-542489284/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       jec-gallery
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'JEC_GALLERY_VERSION', '1.0.1' );
define( 'JEC_GALLERY_DIR', plugin_dir_path( __FILE__ ) );
define( 'JEC_GALLERY_URL', plugin_dir_url( __FILE__ ) );
define( 'JEC_GALLERY_OPTION', 'jec_gallery_settings' );
define( 'JEC_GALLERY_META_KEY', '_jec_gallery_images' );

/**
 * Return plugin settings merged with defaults.
 *
 * @return array
 */
function jec_gallery_get_settings() {
	$defaults = array(
		'post_types' => array( 'post' ),
		'position'   => 'after_content',
		'columns'    => 3,
	);
	$saved    = get_option( JEC_GALLERY_OPTION, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$settings = wp_parse_args( $saved, $defaults );

	if ( ! is_array( $settings['post_types'] ) ) {
		$settings['post_types'] = array( 'post' );
	}
	if ( ! in_array( $settings['position'], array( 'after_content', 'before_content', 'shortcode' ), true ) ) {
		$settings['position'] = 'after_content';
	}
	$cols = absint( $settings['columns'] );
	$settings['columns'] = in_array( $cols, array( 2, 3, 4 ), true ) ? $cols : 3;

	return $settings;
}

/**
 * Initialize default settings on plugin activation.
 */
function jec_gallery_activate() {
	if ( false === get_option( JEC_GALLERY_OPTION, false ) ) {
		add_option(
			JEC_GALLERY_OPTION,
			array(
				'post_types' => array( 'post' ),
				'position'   => 'after_content',
				'columns'    => 3,
			)
		);
	}
}
register_activation_hook( __FILE__, 'jec_gallery_activate' );

/**
 * Register JEC Gallery top-level menu in wp-admin left sidebar.
 */
function jec_gallery_admin_menu() {
	add_menu_page(
		__( 'JEC Gallery Settings', 'jec-gallery' ),
		__( 'JEC Gallery', 'jec-gallery' ),
		'manage_options',
		'jec-gallery',
		'jec_gallery_render_settings_page',
		'dashicons-format-gallery',
		25
	);
}
add_action( 'admin_menu', 'jec_gallery_admin_menu' );

/**
 * Register settings option and sanitizer.
 */
function jec_gallery_register_settings() {
	register_setting(
		'jec_gallery_options_group',
		JEC_GALLERY_OPTION,
		array(
			'sanitize_callback' => 'jec_gallery_sanitize_settings',
		)
	);
}
add_action( 'admin_init', 'jec_gallery_register_settings' );

/**
 * Sanitize plugin settings before saving.
 *
 * @param array $input Raw submitted settings.
 * @return array
 */
function jec_gallery_sanitize_settings( $input ) {
	$clean = array(
		'post_types' => array(),
		'position'   => 'after_content',
		'columns'    => 3,
	);

	if ( isset( $input['post_types'] ) && is_array( $input['post_types'] ) ) {
		$clean['post_types'] = array_values( array_unique( array_map( 'sanitize_key', $input['post_types'] ) ) );
	}

	if ( isset( $input['position'] ) && in_array( $input['position'], array( 'after_content', 'before_content', 'shortcode' ), true ) ) {
		$clean['position'] = $input['position'];
	}

	if ( isset( $input['columns'] ) ) {
		$cols = absint( $input['columns'] );
		if ( in_array( $cols, array( 2, 3, 4 ), true ) ) {
			$clean['columns'] = $cols;
		}
	}

	return $clean;
}

/**
 * Render the Settings -> JEC Gallery admin page.
 */
function jec_gallery_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$settings   = jec_gallery_get_settings();
	$post_types = get_post_types( array( 'public' => true ), 'objects' );
	unset( $post_types['attachment'] );

	$position_labels = array(
		'after_content'  => __( 'Below Content', 'jec-gallery' ),
		'before_content' => __( 'Above Content', 'jec-gallery' ),
		'shortcode'      => __( 'Shortcode Only', 'jec-gallery' ),
	);
	$current_pos_label = isset( $position_labels[ $settings['position'] ] ) ? $position_labels[ $settings['position'] ] : $position_labels['after_content'];
	?>
	<div class="wrap jec-pro-wrap">
		<div class="jec-pro-header">
			<div class="jec-pro-brand">
				<div class="jec-pro-logo">
					<span class="dashicons dashicons-format-gallery"></span>
				</div>
				<div>
					<div class="jec-pro-title-row">
						<div class="jec-pro-title"><?php esc_html_e( 'JEC Gallery', 'jec-gallery' ); ?></div>
						<span class="jec-pro-badge">v<?php echo esc_html( JEC_GALLERY_VERSION ); ?></span>
					</div>
					<p class="jec-pro-subtitle"><?php esc_html_e( 'Manage post type integrations, frontend placement, and responsive gallery layouts.', 'jec-gallery' ); ?></p>
				</div>
			</div>
			<div class="jec-pro-header-actions">
				<button type="submit" form="jec-gallery-settings-form" class="button button-primary jec-pro-save-btn">
					<span class="dashicons dashicons-saved"></span>
					<?php esc_html_e( 'Save Settings', 'jec-gallery' ); ?>
				</button>
			</div>
		</div>

		<h1 class="screen-reader-text"><?php esc_html_e( 'JEC Gallery Settings', 'jec-gallery' ); ?></h1>
		<?php settings_errors(); ?>

		<div class="jec-pro-grid">
			<div class="jec-pro-main">
				<form id="jec-gallery-settings-form" method="post" action="options.php">
					<?php settings_fields( 'jec_gallery_options_group' ); ?>

					<!-- Card 1: Post Types -->
					<div class="jec-pro-card">
						<div class="jec-pro-card-header">
							<div>
								<h2><?php esc_html_e( 'Post Types & Editor Integration', 'jec-gallery' ); ?></h2>
								<p><?php esc_html_e( 'Choose which post types display the JEC Gallery uploader metabox below the editor.', 'jec-gallery' ); ?></p>
							</div>
							<span class="jec-pro-count-pill">
								<?php
								printf(
									/* translators: %d: number of active post types */
									esc_html__( '%d Active', 'jec-gallery' ),
									count( $settings['post_types'] )
								);
								?>
							</span>
						</div>
						<div class="jec-pro-card-body">
							<div class="jec-pro-toggle-grid">
								<?php foreach ( $post_types as $slug => $pt_obj ) : ?>
									<?php $is_checked = in_array( $slug, $settings['post_types'], true ); ?>
									<label class="jec-pro-toggle-card">
										<div class="jec-pro-toggle-info">
											<span class="jec-pro-toggle-title"><?php echo esc_html( $pt_obj->labels->name ); ?></span>
											<code class="jec-pro-slug"><?php echo esc_html( $slug ); ?></code>
										</div>
										<span class="jec-pro-switch">
											<input
												type="checkbox"
												name="<?php echo esc_attr( JEC_GALLERY_OPTION ); ?>[post_types][]"
												value="<?php echo esc_attr( $slug ); ?>"
												<?php checked( $is_checked ); ?>
											/>
											<span class="jec-pro-slider"></span>
										</span>
									</label>
								<?php endforeach; ?>
							</div>
						</div>
					</div>

					<!-- Card 2: Frontend Placement -->
					<div class="jec-pro-card">
						<div class="jec-pro-card-header">
							<div>
								<h2><?php esc_html_e( 'Frontend Placement', 'jec-gallery' ); ?></h2>
								<p><?php esc_html_e( 'Select where the gallery automatically renders on single posts and pages.', 'jec-gallery' ); ?></p>
							</div>
						</div>
						<div class="jec-pro-card-body">
							<div class="jec-pro-radio-grid">
								<label class="jec-pro-radio-card">
									<input type="radio" name="<?php echo esc_attr( JEC_GALLERY_OPTION ); ?>[position]" value="after_content" <?php checked( $settings['position'], 'after_content' ); ?> />
									<div class="jec-pro-radio-box">
										<span class="dashicons dashicons-arrow-down-alt jec-pro-radio-icon"></span>
										<strong><?php esc_html_e( 'Below Content', 'jec-gallery' ); ?></strong>
										<span><?php esc_html_e( 'Appends gallery after the post body (Recommended).', 'jec-gallery' ); ?></span>
									</div>
								</label>

								<label class="jec-pro-radio-card">
									<input type="radio" name="<?php echo esc_attr( JEC_GALLERY_OPTION ); ?>[position]" value="before_content" <?php checked( $settings['position'], 'before_content' ); ?> />
									<div class="jec-pro-radio-box">
										<span class="dashicons dashicons-arrow-up-alt jec-pro-radio-icon"></span>
										<strong><?php esc_html_e( 'Above Content', 'jec-gallery' ); ?></strong>
										<span><?php esc_html_e( 'Displays gallery before the main post content.', 'jec-gallery' ); ?></span>
									</div>
								</label>

								<label class="jec-pro-radio-card">
									<input type="radio" name="<?php echo esc_attr( JEC_GALLERY_OPTION ); ?>[position]" value="shortcode" <?php checked( $settings['position'], 'shortcode' ); ?> />
									<div class="jec-pro-radio-box">
										<span class="dashicons dashicons-shortcode jec-pro-radio-icon"></span>
										<strong><?php esc_html_e( 'Shortcode Only', 'jec-gallery' ); ?></strong>
										<span><?php esc_html_e( 'Manual placement using [jec_gallery] anywhere.', 'jec-gallery' ); ?></span>
									</div>
								</label>
							</div>
						</div>
					</div>

					<!-- Card 3: Grid Layout -->
					<div class="jec-pro-card">
						<div class="jec-pro-card-header">
							<div>
								<h2><?php esc_html_e( 'Grid & Lightbox Layout', 'jec-gallery' ); ?></h2>
								<p><?php esc_html_e( 'Configure desktop columns. Mobile screens automatically use a 2-column grid with lightbox.', 'jec-gallery' ); ?></p>
							</div>
						</div>
						<div class="jec-pro-card-body">
							<div class="jec-pro-col-selector">
								<?php foreach ( array( 2, 3, 4 ) as $col_opt ) : ?>
									<label class="jec-pro-col-card">
										<input type="radio" name="<?php echo esc_attr( JEC_GALLERY_OPTION ); ?>[columns]" value="<?php echo esc_attr( $col_opt ); ?>" <?php checked( (int) $settings['columns'], $col_opt ); ?> />
										<div class="jec-pro-col-box">
											<div class="jec-pro-col-preview cols-<?php echo esc_attr( $col_opt ); ?>">
												<?php for ( $c = 0; $c < $col_opt; $c++ ) : ?>
													<span></span>
												<?php endfor; ?>
											</div>
											<strong>
												<?php
												printf(
													/* translators: %d: column count */
													esc_html__( '%d Columns', 'jec-gallery' ),
													$col_opt
												);
												?>
											</strong>
										</div>
									</label>
								<?php endforeach; ?>
							</div>
						</div>
					</div>

					<div class="jec-pro-footer-bar">
						<span class="jec-pro-footer-note"><?php esc_html_e( 'Changes apply immediately across all enabled post types.', 'jec-gallery' ); ?></span>
						<button type="submit" class="button button-primary jec-pro-save-btn">
							<span class="dashicons dashicons-saved"></span>
							<?php esc_html_e( 'Save Settings', 'jec-gallery' ); ?>
						</button>
					</div>
				</form>
			</div>

			<!-- Right Sidebar -->
			<aside class="jec-pro-sidebar">
				<div class="jec-pro-card jec-pro-side-card">
					<h3><?php esc_html_e( 'Active Configuration', 'jec-gallery' ); ?></h3>
					<ul class="jec-pro-status-list">
						<li>
							<span><?php esc_html_e( 'Placement', 'jec-gallery' ); ?></span>
							<strong><?php echo esc_html( $current_pos_label ); ?></strong>
						</li>
						<li>
							<span><?php esc_html_e( 'Desktop Grid', 'jec-gallery' ); ?></span>
							<strong>
								<?php
								printf(
									/* translators: %d: column count */
									esc_html__( '%d Columns', 'jec-gallery' ),
									absint( $settings['columns'] )
								);
								?>
							</strong>
						</li>
						<li>
							<span><?php esc_html_e( 'Mobile Grid', 'jec-gallery' ); ?></span>
							<span class="jec-pro-pill-green"><?php esc_html_e( '2 Columns', 'jec-gallery' ); ?></span>
						</li>
						<li>
							<span><?php esc_html_e( 'Scoped Lightbox', 'jec-gallery' ); ?></span>
							<span class="jec-pro-pill-green"><?php esc_html_e( 'Enabled', 'jec-gallery' ); ?></span>
						</li>
					</ul>
				</div>

				<div class="jec-pro-card jec-pro-side-card">
					<h3><?php esc_html_e( 'Shortcode Reference', 'jec-gallery' ); ?></h3>
					<p class="jec-pro-side-desc"><?php esc_html_e( 'Embed a post gallery manually in Gutenberg, Classic Editor, or Elementor:', 'jec-gallery' ); ?></p>
					<div class="jec-pro-code-box">
						<code>[jec_gallery]</code>
						<button type="button" class="button button-small jec-copy-shortcode" data-copy="[jec_gallery]"><?php esc_html_e( 'Copy', 'jec-gallery' ); ?></button>
					</div>
					<div class="jec-pro-code-box">
						<code>[jec_gallery id="123" columns="4"]</code>
						<button type="button" class="button button-small jec-copy-shortcode" data-copy='[jec_gallery id="123" columns="4"]'><?php esc_html_e( 'Copy', 'jec-gallery' ); ?></button>
					</div>
				</div>

				<div class="jec-pro-card jec-pro-side-card">
					<h3><?php esc_html_e( 'Quick Guide', 'jec-gallery' ); ?></h3>
					<ol class="jec-pro-steps">
						<li><?php esc_html_e( 'Toggle on the post types you want to support.', 'jec-gallery' ); ?></li>
						<li><?php esc_html_e( 'Open any post editor and add images in the JEC Gallery box below.', 'jec-gallery' ); ?></li>
						<li><?php esc_html_e( 'Images open in a per-post lightbox with Prev/Next navigation.', 'jec-gallery' ); ?></li>
					</ol>
				</div>

				<div class="jec-pro-card jec-pro-side-card">
					<h3><?php esc_html_e( 'Plugin Author', 'jec-gallery' ); ?></h3>
					<div class="jec-pro-author-box">
						<div class="jec-pro-author-avatar">SK</div>
						<div class="jec-pro-author-info">
							<strong>Samarjit Kashyp</strong>
							<span><?php esc_html_e( 'Plugin Developer', 'jec-gallery' ); ?></span>
						</div>
					</div>
					<a
						href="https://www.linkedin.com/in/samarjit-das-542489284/"
						target="_blank"
						rel="noopener noreferrer"
						class="jec-pro-linkedin-btn"
					>
						<span class="dashicons dashicons-networking"></span>
						<?php esc_html_e( 'LinkedIn Profile', 'jec-gallery' ); ?>
					</a>
				</div>
			</aside>
		</div>
	</div>
	<?php
}

/**
 * Register the JEC Gallery meta box on enabled post types.
 */
function jec_gallery_add_meta_boxes() {
	$settings = jec_gallery_get_settings();
	if ( empty( $settings['post_types'] ) ) {
		return;
	}

	foreach ( $settings['post_types'] as $post_type ) {
		add_meta_box(
			'jec_gallery_metabox',
			__( 'JEC Gallery', 'jec-gallery' ),
			'jec_gallery_render_metabox',
			$post_type,
			'normal',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'jec_gallery_add_meta_boxes' );

/**
 * Enqueue admin media uploader, CSS, and JS on enabled post edit screens.
 *
 * @param string $hook Current admin page hook.
 */
function jec_gallery_admin_assets( $hook ) {
	$is_settings_page = ( 'toplevel_page_jec-gallery' === $hook );
	$is_editor_page   = in_array( $hook, array( 'post.php', 'post-new.php' ), true );

	if ( ! $is_settings_page && ! $is_editor_page ) {
		return;
	}

	if ( $is_editor_page ) {
		$screen = get_current_screen();
		if ( ! $screen ) {
			return;
		}
		$settings = jec_gallery_get_settings();
		if ( ! in_array( $screen->post_type, $settings['post_types'], true ) ) {
			return;
		}
		wp_enqueue_media();
	}

	$css_path = JEC_GALLERY_DIR . 'assets/admin.css';
	wp_enqueue_style(
		'jec-gallery-admin',
		JEC_GALLERY_URL . 'assets/admin.css',
		array(),
		file_exists( $css_path ) ? filemtime( $css_path ) : JEC_GALLERY_VERSION
	);

	$js_path = JEC_GALLERY_DIR . 'assets/admin.js';
	wp_enqueue_script(
		'jec-gallery-admin',
		JEC_GALLERY_URL . 'assets/admin.js',
		array( 'jquery' ),
		file_exists( $js_path ) ? filemtime( $js_path ) : JEC_GALLERY_VERSION,
		true
	);

	wp_localize_script(
		'jec-gallery-admin',
		'jecGalleryAdmin',
		array(
			'copiedText'  => __( 'Copied!', 'jec-gallery' ),
			'mediaTitle'  => __( 'Select Gallery Images', 'jec-gallery' ),
			'mediaButton' => __( 'Add to Gallery', 'jec-gallery' ),
			'moveLeft'    => __( 'Move Left', 'jec-gallery' ),
			'moveRight'   => __( 'Move Right', 'jec-gallery' ),
			'remove'      => __( 'Remove', 'jec-gallery' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'jec_gallery_admin_assets' );

/**
 * Render the JEC Gallery meta box below the editor.
 *
 * @param WP_Post $post Current post object.
 */
function jec_gallery_render_metabox( $post ) {
	wp_nonce_field( 'jec_gallery_save_meta', 'jec_gallery_nonce' );

	$image_ids = get_post_meta( $post->ID, JEC_GALLERY_META_KEY, true );
	if ( ! is_array( $image_ids ) ) {
		$image_ids = array();
	}
	$image_ids = array_values( array_filter( array_map( 'absint', $image_ids ) ) );
	$ids_value = implode( ',', $image_ids );
	?>
	<div class="jec-gallery-admin-wrap" data-jec-gallery-metabox>
		<input type="hidden" id="jec_gallery_images" name="jec_gallery_images" value="<?php echo esc_attr( $ids_value ); ?>" />

		<div class="jec-gallery-admin-actions">
			<button type="button" class="button button-primary jec-gallery-add-btn">
				<?php esc_html_e( 'Add / Select Images', 'jec-gallery' ); ?>
			</button>
			<button type="button" class="button jec-gallery-clear-btn" <?php echo empty( $image_ids ) ? 'style="display:none;"' : ''; ?>>
				<?php esc_html_e( 'Clear Gallery', 'jec-gallery' ); ?>
			</button>
		</div>

		<p class="jec-gallery-empty-msg" <?php echo ! empty( $image_ids ) ? 'style="display:none;"' : ''; ?>>
			<?php esc_html_e( 'No images selected yet. Click "Add / Select Images" to build this post gallery.', 'jec-gallery' ); ?>
		</p>

		<div id="jec-gallery-preview" class="jec-gallery-admin-grid">
			<?php
			foreach ( $image_ids as $att_id ) :
				$thumb_url = wp_get_attachment_image_url( $att_id, 'thumbnail' );
				if ( ! $thumb_url ) {
					continue;
				}
				?>
				<div class="jec-gallery-admin-item" data-id="<?php echo esc_attr( $att_id ); ?>">
					<img src="<?php echo esc_url( $thumb_url ); ?>" alt="" />
					<div class="jec-gallery-admin-controls">
						<button type="button" class="jec-gallery-move-left" title="<?php esc_attr_e( 'Move Left', 'jec-gallery' ); ?>" aria-label="<?php esc_attr_e( 'Move Left', 'jec-gallery' ); ?>">&larr;</button>
						<button type="button" class="jec-gallery-move-right" title="<?php esc_attr_e( 'Move Right', 'jec-gallery' ); ?>" aria-label="<?php esc_attr_e( 'Move Right', 'jec-gallery' ); ?>">&rarr;</button>
						<button type="button" class="jec-gallery-remove" title="<?php esc_attr_e( 'Remove', 'jec-gallery' ); ?>" aria-label="<?php esc_attr_e( 'Remove', 'jec-gallery' ); ?>">&times;</button>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}

/**
 * Save JEC Gallery attachment IDs on post save.
 *
 * @param int $post_id Saved post ID.
 */
function jec_gallery_save_meta( $post_id ) {
	if ( ! isset( $_POST['jec_gallery_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jec_gallery_nonce'] ) ), 'jec_gallery_save_meta' ) ) {
		return;
	}

	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['jec_gallery_images'] ) ) {
		$raw = sanitize_text_field( wp_unslash( $_POST['jec_gallery_images'] ) );
		$ids = array_values( array_unique( array_filter( array_map( 'absint', explode( ',', $raw ) ) ) ) );
		if ( ! empty( $ids ) ) {
			update_post_meta( $post_id, JEC_GALLERY_META_KEY, $ids );
		} else {
			delete_post_meta( $post_id, JEC_GALLERY_META_KEY );
		}
	}
}
add_action( 'save_post', 'jec_gallery_save_meta' );

/**
 * Enqueue frontend gallery stylesheet.
 */
function jec_gallery_frontend_assets() {
	$css_path = JEC_GALLERY_DIR . 'assets/frontend.css';
	wp_enqueue_style(
		'jec-gallery-frontend',
		JEC_GALLERY_URL . 'assets/frontend.css',
		array(),
		file_exists( $css_path ) ? filemtime( $css_path ) : JEC_GALLERY_VERSION
	);

	$js_path = JEC_GALLERY_DIR . 'assets/frontend.js';
	wp_enqueue_script(
		'jec-gallery-frontend',
		JEC_GALLERY_URL . 'assets/frontend.js',
		array(),
		file_exists( $js_path ) ? filemtime( $js_path ) : JEC_GALLERY_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'jec_gallery_frontend_assets' );

/**
 * Build frontend HTML markup for a post's JEC Gallery.
 *
 * @param int $post_id Optional post ID (defaults to current post).
 * @param int $columns Optional column count override (2, 3, or 4).
 * @return string
 */
function jec_gallery_render_html( $post_id = 0, $columns = 0 ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();
	if ( ! $post_id ) {
		return '';
	}

	$image_ids = get_post_meta( $post_id, JEC_GALLERY_META_KEY, true );
	if ( empty( $image_ids ) || ! is_array( $image_ids ) ) {
		return '';
	}

	$settings = jec_gallery_get_settings();
	$cols     = absint( $columns );
	if ( ! in_array( $cols, array( 2, 3, 4 ), true ) ) {
		$cols = $settings['columns'];
	}

	$items_html = '';
	foreach ( $image_ids as $att_id ) {
		$att_id    = absint( $att_id );
		$thumb_url = wp_get_attachment_image_url( $att_id, 'large' );
		$full_url  = wp_get_attachment_image_url( $att_id, 'full' );
		if ( ! $thumb_url || ! $full_url ) {
			continue;
		}
		$alt     = get_post_meta( $att_id, '_wp_attachment_image_alt', true );
		$caption = wp_get_attachment_caption( $att_id );

		$items_html .= '<figure class="jec-gallery-item">';
		$items_html .= '<a href="' . esc_url( $full_url ) . '" class="jec-gallery-link" data-jec-lightbox-item data-caption="' . esc_attr( $caption ) . '">';
		$items_html .= '<img src="' . esc_url( $thumb_url ) . '" alt="' . esc_attr( $alt ? $alt : get_the_title( $post_id ) ) . '" loading="lazy" />';
		$items_html .= '</a>';
		if ( $caption ) {
			$items_html .= '<figcaption class="jec-gallery-caption">' . esc_html( $caption ) . '</figcaption>';
		}
		$items_html .= '</figure>';
	}

	if ( '' === $items_html ) {
		return '';
	}

	return '<div class="jec-gallery-wrap jec-gallery-cols-' . esc_attr( $cols ) . '" data-jec-gallery>' . $items_html . '</div>';
}

/**
 * Automatically inject JEC Gallery into single post content when configured.
 *
 * @param string $content Post content HTML.
 * @return string
 */
function jec_gallery_filter_content( $content ) {
	if ( is_admin() || ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$settings = jec_gallery_get_settings();
	if ( 'shortcode' === $settings['position'] ) {
		return $content;
	}

	if ( ! in_array( get_post_type(), $settings['post_types'], true ) ) {
		return $content;
	}

	$gallery_html = jec_gallery_render_html( get_the_ID(), $settings['columns'] );
	if ( '' === $gallery_html ) {
		return $content;
	}

	if ( 'before_content' === $settings['position'] ) {
		return $gallery_html . $content;
	}

	return $content . $gallery_html;
}
add_filter( 'the_content', 'jec_gallery_filter_content', 20 );

/**
 * Shortcode [jec_gallery id="" columns=""].
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function jec_gallery_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'id'      => 0,
			'columns' => 0,
		),
		$atts,
		'jec_gallery'
	);

	return jec_gallery_render_html( absint( $atts['id'] ), absint( $atts['columns'] ) );
}
add_shortcode( 'jec_gallery', 'jec_gallery_shortcode' );
