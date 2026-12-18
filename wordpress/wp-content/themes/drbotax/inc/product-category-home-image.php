<?php
/**
 * Full-color home category image (separate from WooCommerce thumbnail).
 *
 * @package Drbotax
 */

defined( 'ABSPATH' ) || exit;

/**
 * Term meta key for the landing-page category image attachment ID.
 */
define( 'DRBOTAX_HOME_IMAGE_META_KEY', 'drbotax_home_image_id' );

add_action( 'product_cat_add_form_fields', 'drbotax_product_cat_home_image_add_field' );
add_action( 'product_cat_edit_form_fields', 'drbotax_product_cat_home_image_edit_field', 11 );
add_action( 'created_term', 'drbotax_product_cat_home_image_save', 10, 3 );
add_action( 'edit_term', 'drbotax_product_cat_home_image_save', 10, 3 );

/**
 * Placeholder URL for the home image field preview.
 *
 * @return string
 */
function drbotax_product_cat_home_image_placeholder() {
	if ( function_exists( 'wc_placeholder_img_src' ) ) {
		return (string) wc_placeholder_img_src();
	}

	return includes_url( 'images/media/default.png' );
}

/**
 * Render the home image field on the add category screen.
 */
function drbotax_product_cat_home_image_add_field() {
	$placeholder = drbotax_product_cat_home_image_placeholder();
	?>
	<div class="form-field term-drbotax-home-image-wrap">
		<label><?php esc_html_e( 'Home image', 'drbotax' ); ?></label>
		<div id="drbotax_home_image" style="float: left; margin-right: 10px;">
			<img src="<?php echo esc_url( $placeholder ); ?>" width="60" height="60" alt="" />
		</div>
		<div style="line-height: 60px;">
			<input type="hidden" id="drbotax_home_image_id" name="drbotax_home_image_id" value="" />
			<button type="button" class="button drbotax-home-image-upload"><?php esc_html_e( 'Upload/Add image', 'drbotax' ); ?></button>
			<button type="button" class="button drbotax-home-image-remove" style="display: none;"><?php esc_html_e( 'Remove image', 'drbotax' ); ?></button>
		</div>
		<p class="description"><?php esc_html_e( 'Full-color graphic for the homepage category strip. Mega menu keeps using the Thumbnail above.', 'drbotax' ); ?></p>
		<?php drbotax_product_cat_home_image_scripts( $placeholder ); ?>
		<div class="clear"></div>
	</div>
	<?php
}

/**
 * Render the home image field on the edit category screen.
 *
 * @param WP_Term $term Term being edited.
 */
function drbotax_product_cat_home_image_edit_field( $term ) {
	if ( ! $term instanceof WP_Term ) {
		return;
	}

	$image_id    = absint( get_term_meta( $term->term_id, DRBOTAX_HOME_IMAGE_META_KEY, true ) );
	$placeholder = drbotax_product_cat_home_image_placeholder();
	$preview     = $placeholder;

	if ( $image_id ) {
		$thumb = wp_get_attachment_image_url( $image_id, 'thumbnail' );

		if ( is_string( $thumb ) && '' !== $thumb ) {
			$preview = $thumb;
		}
	}
	?>
	<tr class="form-field term-drbotax-home-image-wrap">
		<th scope="row" valign="top">
			<label for="drbotax_home_image_id"><?php esc_html_e( 'Home image', 'drbotax' ); ?></label>
		</th>
		<td>
			<div id="drbotax_home_image" style="float: left; margin-right: 10px;">
				<img src="<?php echo esc_url( $preview ); ?>" width="60" height="60" alt="" />
			</div>
			<div style="line-height: 60px;">
				<input type="hidden" id="drbotax_home_image_id" name="drbotax_home_image_id" value="<?php echo esc_attr( (string) $image_id ); ?>" />
				<button type="button" class="button drbotax-home-image-upload"><?php esc_html_e( 'Upload/Add image', 'drbotax' ); ?></button>
				<button type="button" class="button drbotax-home-image-remove"<?php echo $image_id ? '' : ' style="display: none;"'; ?>><?php esc_html_e( 'Remove image', 'drbotax' ); ?></button>
			</div>
			<p class="description"><?php esc_html_e( 'Full-color graphic for the homepage category strip. Mega menu keeps using the Thumbnail above.', 'drbotax' ); ?></p>
			<?php drbotax_product_cat_home_image_scripts( $placeholder ); ?>
			<div class="clear"></div>
		</td>
	</tr>
	<?php
}

/**
 * Inline media-library script for the home image field.
 *
 * Uses unique button classes so it does not collide with WooCommerce’s thumbnail uploader.
 *
 * @param string $placeholder Placeholder image URL.
 */
function drbotax_product_cat_home_image_scripts( $placeholder ) {
	$placeholder = (string) $placeholder;
	?>
	<script type="text/javascript">
		jQuery( function( $ ) {
			var frame;

			$( document ).off( 'click.drbotaxHomeImage' );

			$( document ).on( 'click.drbotaxHomeImage', '.drbotax-home-image-upload', function( event ) {
				event.preventDefault();

				if ( frame ) {
					frame.open();
					return;
				}

				frame = wp.media({
					title: <?php echo wp_json_encode( __( 'Choose a home image', 'drbotax' ) ); ?>,
					button: {
						text: <?php echo wp_json_encode( __( 'Use image', 'drbotax' ) ); ?>
					},
					multiple: false
				});

				frame.on( 'select', function() {
					var attachment = frame.state().get( 'selection' ).first().toJSON();
					var thumb      = ( attachment.sizes && attachment.sizes.thumbnail )
						? attachment.sizes.thumbnail
						: attachment.sizes.full;

					$( '#drbotax_home_image_id' ).val( attachment.id );
					$( '#drbotax_home_image' ).find( 'img' ).attr( 'src', thumb.url );
					$( '.drbotax-home-image-remove' ).show();
				});

				frame.open();
			});

			$( document ).on( 'click.drbotaxHomeImage', '.drbotax-home-image-remove', function( event ) {
				event.preventDefault();
				$( '#drbotax_home_image' ).find( 'img' ).attr( 'src', <?php echo wp_json_encode( $placeholder ); ?> );
				$( '#drbotax_home_image_id' ).val( '' );
				$( '.drbotax-home-image-remove' ).hide();
			});
		} );
	</script>
	<?php
}

/**
 * Persist the home image attachment ID for a product category.
 *
 * @param int    $term_id  Term ID.
 * @param int    $tt_id    Term taxonomy ID.
 * @param string $taxonomy Taxonomy slug.
 */
function drbotax_product_cat_home_image_save( $term_id, $tt_id = 0, $taxonomy = '' ) {
	unset( $tt_id );

	if ( 'product_cat' !== $taxonomy ) {
		return;
	}

	if ( ! isset( $_POST['drbotax_home_image_id'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Core term-edit flow verifies the nonce before this hook.
		return;
	}

	$image_id = absint( wp_unslash( $_POST['drbotax_home_image_id'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Core term-edit flow verifies the nonce before this hook.

	if ( $image_id > 0 ) {
		update_term_meta( $term_id, DRBOTAX_HOME_IMAGE_META_KEY, $image_id );
		return;
	}

	delete_term_meta( $term_id, DRBOTAX_HOME_IMAGE_META_KEY );
}
