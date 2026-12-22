<?php
/**
 * Page meta fields registration and saving.
 *
 * @package CkoTheme
 */

/**
 * Da li je stranica početna ili njen prevod.
 *
 * @param int $post_id ID.
 * @return bool
 */
function cko_is_front_page_post( $post_id ) {
	$front = (int) get_option( 'page_on_front' );
	return $front && ( $front === (int) $post_id || absint( get_post_meta( $front, 'cko_alt_lang_page_id', true ) ) === (int) $post_id );
}

/**
 * Kutije za početnu; na ostalim stranicama se ne prikazuju.
 *
 * @param WP_Post $post Stranica.
 */
function cko_register_page_meta_boxes( $post ) {
	if ( ! cko_is_front_page_post( $post->ID ) ) {
		return;
	}
	add_meta_box( 'cko-frontpage-content', 'Početna: tekstovi', 'cko_render_frontpage_content_meta_box', 'page', 'normal', 'high' );
	add_meta_box( 'cko-frontpage-slider', 'Početna: slike na vrhu', 'cko_render_frontpage_slider_meta_box', 'page', 'normal', 'high' );
	add_meta_box( 'cko-impact-items', 'Početna: tri broja', 'cko_render_impact_items_meta_box', 'page', 'normal', 'high' );
}
add_action( 'add_meta_boxes_page', 'cko_register_page_meta_boxes' );

if ( ! function_exists( 'cko_enqueue_page_meta_assets' ) ) {
	/**
	 * Enqueue media controls for page meta boxes.
	 *
	 * @param string $hook_suffix Current admin page.
	 */
	function cko_enqueue_page_meta_assets( $hook_suffix ) {
		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		$screen = get_current_screen();
		if ( ! $screen || 'page' !== $screen->post_type ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_script(
			'cko-admin-page-meta',
			CKO_THEME_URI . '/assets/js/admin-page-meta.js',
			array(),
			CKO_THEME_VERSION,
			true
		);
		wp_localize_script(
			'cko-admin-page-meta',
			'ckoPageMeta',
			array(
				'chooseImage'  => 'Izaberi sliku',
				'replaceImage' => 'Zameni sliku',
				'useImage'     => 'Koristi ovu sliku',
			)
		);
	}
}
add_action( 'admin_enqueue_scripts', 'cko_enqueue_page_meta_assets' );

if ( ! function_exists( 'cko_render_frontpage_content_meta_box' ) ) {
	/**
	 * Render front page content fields.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function cko_render_frontpage_content_meta_box( $post ) {
		wp_nonce_field( 'cko_save_page_meta', 'cko_page_meta_nonce' );
		$keys = array(
			'cko_hero_kicker',
			'cko_hero_title',
			'cko_hero_text',
			'cko_hero_cta_text',
			'cko_hero_cta_url',
			'cko_impact_title',
			'cko_events_title',
			'cko_recent_news_title',
			'cko_recent_news_link_text',
			'cko_cta_title',
			'cko_cta_text',
			'cko_cta_button_text',
			'cko_cta_button_url',
		);
		$values = array();
		foreach ( $keys as $key ) {
			$values[ $key ] = (string) get_post_meta( $post->ID, $key, true );
		}
		?>
		<p class="description">Prazno polje prikazuje podrazumevani tekst na jeziku stranice.</p>
		<h4>Vrh stranice</h4>
		<p><label>Mali tekst iznad naslova<input type="text" class="widefat" name="cko_hero_kicker" value="<?php echo esc_attr( $values['cko_hero_kicker'] ); ?>"></label></p>
		<p><label>Naslov<input type="text" class="widefat" name="cko_hero_title" value="<?php echo esc_attr( $values['cko_hero_title'] ); ?>"></label></p>
		<p><label>Opis<textarea class="widefat" rows="3" name="cko_hero_text"><?php echo esc_textarea( $values['cko_hero_text'] ); ?></textarea></label></p>
		<p><label>Tekst na dugmetu<input type="text" class="widefat" name="cko_hero_cta_text" value="<?php echo esc_attr( $values['cko_hero_cta_text'] ); ?>"></label></p>
		<p><label>Link dugmeta<input type="url" class="widefat" name="cko_hero_cta_url" value="<?php echo esc_attr( $values['cko_hero_cta_url'] ); ?>"></label></p>
		<hr>
		<h4>Brojevi</h4>
		<p><label>Naslov<input type="text" class="widefat" name="cko_impact_title" value="<?php echo esc_attr( $values['cko_impact_title'] ); ?>"></label></p>
		<hr>
		<h4>Najava događaja i vesti</h4>
		<p><label>Naslov najave događaja<input type="text" class="widefat" name="cko_events_title" value="<?php echo esc_attr( $values['cko_events_title'] ); ?>"></label></p>
		<p><label>Naslov vesti<input type="text" class="widefat" name="cko_recent_news_title" value="<?php echo esc_attr( $values['cko_recent_news_title'] ); ?>"></label></p>
		<p><label>Tekst linka ka svim vestima<input type="text" class="widefat" name="cko_recent_news_link_text" value="<?php echo esc_attr( $values['cko_recent_news_link_text'] ); ?>"></label></p>
		<hr>
		<h4>Poziv na dnu stranice</h4>
		<p><label>Naslov<input type="text" class="widefat" name="cko_cta_title" value="<?php echo esc_attr( $values['cko_cta_title'] ); ?>"></label></p>
		<p><label>Opis<textarea class="widefat" rows="3" name="cko_cta_text"><?php echo esc_textarea( $values['cko_cta_text'] ); ?></textarea></label></p>
		<p><label>Tekst na dugmetu<input type="text" class="widefat" name="cko_cta_button_text" value="<?php echo esc_attr( $values['cko_cta_button_text'] ); ?>"></label></p>
		<p><label>Link dugmeta<input type="text" class="widefat" name="cko_cta_button_url" value="<?php echo esc_attr( $values['cko_cta_button_url'] ); ?>"></label></p>
		<?php
	}
}

if ( ! function_exists( 'cko_render_frontpage_slider_meta_box' ) ) {
	/**
	 * Render front page slider image fields.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function cko_render_frontpage_slider_meta_box( $post ) {
		wp_nonce_field( 'cko_save_page_meta', 'cko_page_meta_nonce' );

		$image_ids = get_post_meta( $post->ID, 'cko_front_page_slider_images', true );
		$image_ids = is_array( $image_ids ) ? array_slice( array_values( array_filter( array_map( 'absint', $image_ids ) ) ), 0, 7 ) : array();
		?>
		<p style="margin-top:0;">Izaberi do 7 slika. Prazna mesta se preskaču. Ako na engleskoj početnoj nema slika, prikazuju se slike sa srpske.</p>
		<div class="cko-slider-meta">
			<?php for ( $index = 0; $index < 7; $index++ ) : ?>
				<?php
				$image_id  = isset( $image_ids[ $index ] ) ? absint( $image_ids[ $index ] ) : 0;
				$thumb_url = $image_id ? wp_get_attachment_image_url( $image_id, 'thumbnail' ) : '';
				?>
				<div class="cko-slider-image-row<?php echo $image_id ? ' has-image' : ''; ?>" style="border:1px solid #ddd;padding:12px;margin-bottom:12px;" data-index="<?php echo esc_attr( $index ); ?>">
					<h4 style="margin:0 0 10px;"><?php echo esc_html( sprintf( 'Slika %d', $index + 1 ) ); ?></h4>
					<div class="cko-slider-preview" style="min-height:80px;margin-bottom:10px;">
						<?php if ( $thumb_url ) : ?>
							<img src="<?php echo esc_url( $thumb_url ); ?>" alt="" style="display:block;max-width:120px;height:auto;">
						<?php endif; ?>
					</div>
					<input type="hidden" class="cko-slider-image-id" name="cko_front_page_slider_images[]" value="<?php echo esc_attr( $image_id ); ?>">
					<button type="button" class="button cko-slider-upload-button"><?php echo esc_html( $image_id ? 'Zameni sliku' : 'Izaberi sliku' ); ?></button>
					<button type="button" class="button cko-slider-remove-button" <?php echo $image_id ? '' : 'hidden'; ?>>Ukloni</button>
				</div>
			<?php endfor; ?>
		</div>
		<?php
	}
}

if ( ! function_exists( 'cko_render_impact_items_meta_box' ) ) {
	/**
	 * Render fixed 3 impact items fields.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function cko_render_impact_items_meta_box( $post ) {
		wp_nonce_field( 'cko_save_page_meta', 'cko_page_meta_nonce' );
		$items = get_post_meta( $post->ID, 'cko_impact_items', true );
		$items = is_array( $items ) ? array_values( $items ) : array();
		?>
		<p style="margin-top:0;">Čita se kao jedna rečenica: tekst iznad, broj, tekst ispod. Broj bez vrednosti se ne prikazuje.</p>
		<?php for ( $index = 0; $index < 3; $index++ ) : ?>
			<?php $item = isset( $items[ $index ] ) && is_array( $items[ $index ] ) ? $items[ $index ] : array(); ?>
			<div class="cko-impact-row" style="border:1px solid #ddd;padding:12px;margin-bottom:12px;">
				<h4 style="margin:0 0 10px;"><?php echo esc_html( sprintf( 'Broj %d', $index + 1 ) ); ?></h4>
				<p><label>Naslov<input type="text" class="widefat" name="cko_impact_items[<?php echo esc_attr( $index ); ?>][title]" value="<?php echo esc_attr( isset( $item['title'] ) ? (string) $item['title'] : '' ); ?>"></label></p>
				<p><label>Broj<input type="text" class="widefat" name="cko_impact_items[<?php echo esc_attr( $index ); ?>][value]" value="<?php echo esc_attr( isset( $item['value'] ) ? (string) $item['value'] : '' ); ?>"></label></p>
				<p><label>Opis<textarea class="widefat" rows="2" name="cko_impact_items[<?php echo esc_attr( $index ); ?>][description]"><?php echo esc_textarea( isset( $item['description'] ) ? (string) $item['description'] : '' ); ?></textarea></label></p>
				<p><label>Link ka svojoj ikonici (prazno = crtež u stilu logoa)<input type="url" class="widefat" name="cko_impact_items[<?php echo esc_attr( $index ); ?>][icon]" value="<?php echo esc_attr( isset( $item['icon'] ) ? (string) $item['icon'] : '' ); ?>"></label></p>
			</div>
		<?php endfor; ?>
		<?php
	}
}

if ( ! function_exists( 'cko_save_page_meta_fields' ) ) {
	/**
	 * Save page meta values.
	 *
	 * @param int $post_id Post ID.
	 */
	function cko_save_page_meta_fields( $post_id ) {
		if ( ! isset( $_POST['cko_page_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cko_page_meta_nonce'] ) ), 'cko_save_page_meta' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( 'page' !== get_post_type( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$scalar_fields = array(
			'cko_hero_kicker', 'cko_hero_title', 'cko_hero_text', 'cko_hero_cta_text', 'cko_hero_cta_url',
			'cko_impact_title', 'cko_events_title', 'cko_recent_news_title', 'cko_recent_news_link_text', 'cko_cta_title', 'cko_cta_text',
			'cko_cta_button_text', 'cko_cta_button_url',
		);
		foreach ( $scalar_fields as $field_key ) {
			if ( ! isset( $_POST[ $field_key ] ) ) {
				continue;
			}
			$raw = wp_unslash( $_POST[ $field_key ] );
			if ( false !== strpos( $field_key, '_url' ) ) {
				$value = esc_url_raw( $raw );
			} else {
				$value = sanitize_textarea_field( $raw );
			}
			if ( '' === (string) $value ) {
				delete_post_meta( $post_id, $field_key );
			} else {
				update_post_meta( $post_id, $field_key, $value );
			}
		}

		if ( isset( $_POST['cko_impact_items'] ) && is_array( $_POST['cko_impact_items'] ) ) {
			$raw_items = wp_unslash( $_POST['cko_impact_items'] );
			$items     = array();
			for ( $index = 0; $index < 3; $index++ ) {
				$item      = isset( $raw_items[ $index ] ) && is_array( $raw_items[ $index ] ) ? $raw_items[ $index ] : array();
				$items[] = array(
					'title'       => isset( $item['title'] ) ? sanitize_text_field( $item['title'] ) : '',
					'value'       => isset( $item['value'] ) ? sanitize_text_field( $item['value'] ) : '',
					'description' => isset( $item['description'] ) ? sanitize_textarea_field( $item['description'] ) : '',
					'icon'        => isset( $item['icon'] ) ? esc_url_raw( $item['icon'] ) : '',
				);
			}
			update_post_meta( $post_id, 'cko_impact_items', $items );
		}

		if ( isset( $_POST['cko_front_page_slider_images'] ) && is_array( $_POST['cko_front_page_slider_images'] ) ) {
			$raw_image_ids = wp_unslash( $_POST['cko_front_page_slider_images'] );
			$image_ids     = array();

			foreach ( $raw_image_ids as $raw_image_id ) {
				$image_id = absint( $raw_image_id );
				if ( ! $image_id || 'attachment' !== get_post_type( $image_id ) || ! wp_attachment_is_image( $image_id ) ) {
					continue;
				}

				$image_ids[] = $image_id;
				if ( 7 <= count( $image_ids ) ) {
					break;
				}
			}

			if ( empty( $image_ids ) ) {
				delete_post_meta( $post_id, 'cko_front_page_slider_images' );
			} else {
				update_post_meta( $post_id, 'cko_front_page_slider_images', $image_ids );
			}
		}
	}
}
add_action( 'save_post_page', 'cko_save_page_meta_fields' );
