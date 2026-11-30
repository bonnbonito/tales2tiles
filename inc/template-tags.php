<?php
/**
 * Small rendering helpers shared by the templates.
 *
 * @package Tales2Tiles
 */

defined( 'ABSPATH' ) || exit;

/**
 * URL of an image: the one chosen in "Home page content" (img_{key}), else the bundled one in assets/img.
 *
 * @param string $key Image key, e.g. 'logo', 'hero', 'sq'.
 * @return string
 */
function tales2tiles_img( $key ) {
	$id  = (int) tales2tiles_home( 'img_' . $key );
	$url = $id ? wp_get_attachment_image_url( $id, 'hero' === $key ? 'full' : 'large' ) : '';
	return $url ? $url : get_template_directory_uri() . '/assets/img/' . $key . ( 'logo' === $key ? '.png' : '.jpg' );
}

/**
 * URL of one of the theme's app pages (created on theme activation).
 *
 * @param string $slug order|track|shop-orders.
 * @return string
 */
function tales2tiles_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Peso amount without decimals, e.g. ₱1,000.
 *
 * @param float $n Amount.
 * @return string
 */
function tales2tiles_peso( $n ) {
	return '₱' . number_format( (float) $n );
}

/**
 * Scrolling top banner (Site Options → "Top banner") while it's on and inside its start/stop dates.
 * The messages are printed twice so the CSS loop is seamless; the copy is hidden from screen readers.
 */
function tales2tiles_top_banner() {
	$items = (array) tales2tiles_site( 'bar_items' );
	$now   = current_datetime()->format( 'Y-m-d\TH:i' );
	$start = tales2tiles_site( 'bar_start' );
	$end   = tales2tiles_site( 'bar_end' );
	if ( '1' !== tales2tiles_site( 'bar_on' ) || ! $items || ( $start && $now < $start ) || ( $end && $now >= $end ) ) {
		return;
	}
	$html = '';
	foreach ( $items as list( $text, $url ) ) {
		$html .= '<li>' . ( $url ? '<a href="' . esc_url( $url ) . '">' . esc_html( $text ) . '</a>' : esc_html( $text ) ) . '</li>';
	}
	$secs = max( 15, (int) ( strlen( implode( '', array_column( $items, 0 ) ) ) * .3 ) ); // Same reading speed for short and long text.
	printf(
		'<div class="topbar" style="--dur:%1$ds"><div class="topbar-track"><ul class="topbar-group">%2$s</ul><ul class="topbar-group" aria-hidden="true">%3$s</ul></div><button type="button" class="topbar-pause" aria-label="%4$s"><svg class="i-pause" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg><svg class="i-play" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.9l10-6.5a1 1 0 0 0 0-1.7l-10-6.5A1 1 0 0 0 8 5.5z"/></svg></button></div>',
		(int) $secs,
		$html, // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
		str_replace( '<a ', '<a tabindex="-1" ', $html ), // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
		esc_attr__( 'Pause banner', 'tales2tiles' )
	);
}

/**
 * Inline SVG icon. Markup is static and trusted.
 *
 * @param string $name Icon name.
 * @return string
 */
function tales2tiles_icon( $name ) {
	$icons = array(
		'heart'      => '<svg width="32" height="32" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" aria-hidden="true"><path d="M16 27S4 19.6 4 11.8A6 6 0 0 1 16 9a6 6 0 0 1 12 2.8C28 19.6 16 27 16 27z"/></svg>',
		'gift'       => '<svg width="32" height="32" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><rect x="5" y="11" width="22" height="6" rx="1"/><path d="M7 17v11h18V17M16 11v17M16 11c-2-5-8-5-8-2s6 2 8 2zm0 0c2-5 8-5 8-2s-6 2-8 2z"/></svg>',
		'star'       => '<svg width="32" height="32" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" aria-hidden="true"><path d="M16 4l3.6 7.6 8.2 1-6 5.7 1.5 8.2L16 22.5l-7.3 4 1.5-8.2-6-5.7 8.2-1z"/></svg>',
		'phone'      => '<svg width="34" height="44" viewBox="0 0 34 44" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="6" y="2" width="22" height="40" rx="4"/><path d="M14 36h6" stroke-linecap="round"/></svg>',
		'image'      => '<svg width="44" height="40" viewBox="0 0 44 40" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="38" height="34" rx="4"/><circle cx="14" cy="13" r="3.5"/><path d="M4 32l11-11 8 8 6-6 12 12"/></svg>',
		'truck'      => '<svg width="50" height="36" viewBox="0 0 50 36" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><path d="M3 5h28v22H3zM31 12h9l6 7v8H31z"/><circle cx="12" cy="29" r="4" fill="var(--fridge)"/><circle cx="38" cy="29" r="4" fill="var(--fridge)"/><path d="M8 11h8M8 16h5"/></svg>',
		'arrow'      => '<svg width="30" height="16" viewBox="0 0 30 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 8h25M21 2l6 6-6 6"/></svg>',
		'chevL'      => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>',
		'chevR'      => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>',
		'arrowR'     => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg>',
		'smallHeart' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" width="22" height="22" aria-hidden="true"><path d="M12 20S3 14.5 3 8.6A4.5 4.5 0 0 1 12 6.5a4.5 4.5 0 0 1 9 2.1C21 14.5 12 20 12 20z"/></svg>',
		'gift18'     => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="8" width="18" height="13" rx="2"/><path d="M12 8v13M3 12h18M12 8c-2-4-6-4-6-1.5S10 8 12 8zm0 0c2-4 6-4 6-1.5S14 8 12 8z"/></svg>',
		'cart'       => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 4h2l2.4 11.2a1.5 1.5 0 0 0 1.5 1.2h8.6a1.5 1.5 0 0 0 1.5-1.1L21 8H6.2"/><circle cx="9.5" cy="20" r="1.3"/><circle cx="17.5" cy="20" r="1.3"/></svg>',
		'check'      => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.7 2.7L16.5 9.5"/></svg>',
		'shield'     => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6z"/></svg>',
		'box'        => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8l-9-5-9 5 9 5 9-5zM3 8v8l9 5 9-5V8M12 13v8"/></svg>',
		'upload'     => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/></svg>',
		'pin'        => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.1-7-11.5a7 7 0 0 1 14 0C19 14.9 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>',
		'sparkle'    => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8zM19 3v4M17 5h4M5 17v4M3 19h4"/></svg>',
		'clock'      => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',
		'wallet'     => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h15a1 1 0 0 1 1 1v11a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a2 2 0 0 1 2-2h11v3"/><circle cx="16" cy="13.5" r="1.3"/></svg>',
		'menu'       => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>',
		'instagram'  => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>',
		'facebook'   => '<svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-1.6 19.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.4 2.9h-2.3v7A10 10 0 0 0 12 2z"/></svg>',
		'tiktok'     => '<svg width="20" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.5 3c.3 2.2 1.6 3.7 3.8 3.9v3.1c-1.4.1-2.7-.3-3.8-1v6.2c0 3.6-2.9 5.8-5.8 5.8A5.6 5.6 0 0 1 5 15.4c0-3.4 3-5.9 6.4-5.3v3.2c-1.5-.4-3.2.5-3.2 2.1 0 1.4 1.1 2.4 2.4 2.4 1.5 0 2.5-1 2.5-2.7V3z"/></svg>',
	);
	return $icons[ $name ] ?? '';
}

/**
 * Pieces dropdown choices: array( array( pieces, label ), … ). The first is the default.
 * Products → "Pieces dropdown" if set, otherwise automatic sets.
 *
 * @param array $p Product (tales2tiles_config()['products'][ key ]).
 * @return array
 */
function tales2tiles_variants( $p ) {
	$auto = static function ( $q ) use ( $p ) {
		if ( ! empty( $p['tiers'] ) ) {
			/* translators: %d: number of pieces. */
			return sprintf( __( 'Set of %d', 'tales2tiles' ), $q );
		}
		return $q . ' ' . ( 1 === $q ? preg_replace( '/s$/', '', $p['unitWord'] ) : $p['unitWord'] );
	};
	if ( $p['options'] ) {
		return array_map( static fn( $o ) => array( $o[0], '' !== $o[1] ? $o[1] : $auto( $o[0] ) ), $p['options'] );
	}
	$qs = ! empty( $p['tiers'] ) ? array( $p['min'], 4, 6, 9, 12, 24 ) : range( 1, 10 );
	$qs = array_values( array_unique( array_filter( $qs, static fn( $q ) => $q >= $p['min'] && $q <= $p['max'] ) ) );
	sort( $qs );
	return array_map( static fn( $q ) => array( $q, $auto( $q ) ), $qs ? $qs : array( $p['min'] ) );
}

/**
 * "₱1,700.00", "for 6 magnets" and the struck-out pre-sale "₱2,000.00" ('' when not on sale) for a quantity
 * (default: the first dropdown choice).
 *
 * @param array    $p   Product.
 * @param int|null $qty Pieces.
 * @return array array( price, note, was ).
 */
function tales2tiles_set_price( $p, $qty = null ) {
	$qty = $qty ?? tales2tiles_variants( $p )[0][0];
	$now = tales2tiles_unit_price( $p, $qty ) * $qty;
	$was = tales2tiles_unit_price( $p, $qty, true ) * $qty;
	/* translators: 1: number of pieces, 2: item word, e.g. "magnets". */
	$word = 1 === $qty ? preg_replace( '/s$/', '', $p['unitWord'] ) : $p['unitWord']; // "for 1 magnet".
	/* translators: 1: bold HTML quantity, 2: item word, e.g. "magnets". */
	return array( '₱' . number_format( $now, 2 ), sprintf( __( 'for %1$s %2$s', 'tales2tiles' ), '<b>' . (int) $qty . '</b>', esc_html( $word ) ), $was > $now ? '₱' . number_format( $was, 2 ) : '' );
}

/**
 * "<s>₱80</s> ₱68": a price with its pre-sale price struck out (if higher).
 *
 * @param float $now Price.
 * @param float $was Price before the sale.
 * @return string Escaped HTML.
 */
function tales2tiles_sale_peso( $now, $was = 0 ) {
	return ( $was > $now ? '<s class="was">' . esc_html( tales2tiles_peso( $was ) ) . '</s> ' : '' ) . esc_html( tales2tiles_peso( $now ) );
}

/**
 * The "Sale" / "15% off" badge of a product on sale.
 *
 * @param array $p Product.
 */
function tales2tiles_sale_badge( $p ) {
	if ( ! empty( $p['sale'] ) ) {
		echo '<span class="sale-badge">' . esc_html( $p['sale'] ) . '</span>';
	}
}

/**
 * data-sale attribute: the badge drawn on a product photo box by CSS (the art boxes' innerHTML is replaced by app.js).
 *
 * @param array $p Product.
 * @return string Escaped attribute.
 */
function tales2tiles_sale_attr( $p ) {
	return empty( $p['sale'] ) ? '' : ' data-sale="' . esc_attr( $p['sale'] ) . '"';
}

/**
 * A product's photos for sliders: its main photo, then its gallery (Products → "Product page").
 * full/w/h feed the PhotoSwipe lightbox, src is the slide, thumb the thumbnail strip.
 *
 * @param array  $product Product from tales2tiles_products().
 * @param string $size    Slide image size.
 * @return array[]
 */
function tales2tiles_product_slides( $product, $size = 'large' ) {
	$post_id = (int) ( $product['postId'] ?? 0 );
	$gallery = array_filter( array_map( 'absint', explode( ',', (string) tales2tiles_field( 'product', 'gallery', $post_id ) ) ) );
	$slides  = array();
	foreach ( array_unique( array_filter( array_merge( array( (int) tales2tiles_field( 'product', 'image', $post_id ) ), $gallery ) ) ) as $id ) {
		$full = wp_get_attachment_image_src( $id, 'full' );
		if ( $full ) {
			$slides[] = array(
				'full'  => $full[0],
				'w'     => $full[1],
				'h'     => $full[2],
				'src'   => (string) wp_get_attachment_image_url( $id, $size ),
				'thumb' => (string) wp_get_attachment_image_url( $id, 'medium' ),
			);
		}
	}
	if ( ! $slides && $product['photo'] ) { // A photo without a Media Library entry (the logo fallback): size read in the browser.
		$slides[] = array(
			'full'  => $product['photo'],
			'w'     => 0,
			'h'     => 0,
			'src'   => $product['photo'],
			'thumb' => $product['photo'],
		);
	}
	return $slides;
}

/**
 * Link attributes for a slide that opens in the lightbox.
 *
 * @param array $slide From tales2tiles_product_slides().
 * @return string Escaped attributes.
 */
function tales2tiles_slide_attrs( $slide ) {
	return 'href="' . esc_url( $slide['full'] ) . '"' . ( $slide['w'] ? ' data-pswp-width="' . (int) $slide['w'] . '" data-pswp-height="' . (int) $slide['h'] . '"' : '' ) . ' target="_blank" rel="noopener"';
}

/**
 * Print a product card for the home page.
 *
 * @param string $key     Product key.
 * @param array  $product Product config.
 */
function tales2tiles_product_card( $key, $product ) {
	$swatch = tales2tiles_config()['swatch'];
	?>
	<article class="pcard2">
		<?php $slides = tales2tiles_product_slides( $product, 'medium_large' ); ?>
		<?php if ( $slides ) : ?>
			<?php // Photo slider (Swiper); a tap opens the lightbox (assets/js/app.js initGallery). ?>
			<div class="pimg photo swiper pcard-slider"<?php echo tales2tiles_sale_attr( $product ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in tales2tiles_sale_attr(). ?>>
				<div class="swiper-wrapper">
					<?php foreach ( $slides as $i => $slide ) : ?>
						<a class="swiper-slide" <?php echo tales2tiles_slide_attrs( $slide ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in tales2tiles_slide_attrs(). ?>><img src="<?php echo esc_url( $slide['src'] ); ?>" alt="<?php echo esc_attr( $product['name'] ); ?>" loading="lazy"></a>
					<?php endforeach; ?>
				</div>
				<?php if ( count( $slides ) > 1 ) : ?>
					<button type="button" class="pdp-arrow sm prev" aria-label="<?php esc_attr_e( 'Previous photo', 'tales2tiles' ); ?>"><?php echo tales2tiles_icon( 'chevL' ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></button>
					<button type="button" class="pdp-arrow sm next" aria-label="<?php esc_attr_e( 'Next photo', 'tales2tiles' ); ?>"><?php echo tales2tiles_icon( 'chevR' ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></button>
					<div class="pcard-dots"></div>
				<?php endif; ?>
			</div>
		<?php else : ?>
			<div class="pimg art" data-art="<?php echo esc_attr( $product['art'] ); ?>"<?php echo tales2tiles_sale_attr( $product ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in tales2tiles_sale_attr(). ?>></div>
		<?php endif; ?>
		<div class="pbody">
			<h4><?php echo esc_html( $product['name'] ); ?></h4>
			<p class="blurb"><?php echo esc_html( $product['blurb'] ); ?></p>
			<?php if ( ! empty( $product['colors'] ) ) : ?>
				<div class="dots" aria-label="<?php echo esc_attr( $product['colorLabel'] . ': ' . implode( ', ', $product['colors'] ) ); ?>">
					<?php foreach ( $product['colors'] as $color ) : ?>
						<span style="background:<?php echo esc_attr( $swatch[ $color ] ); ?>" title="<?php echo esc_attr( $color ); ?>"></span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php if ( ! empty( $product['tiers'] ) ) : ?>
				<table class="tiers"><tbody>
					<?php
					foreach ( $product['tiers'] as $i => $tier ) :
						$next  = $product['tiers'][ $i + 1 ] ?? null;
						$range = $next ? $tier[0] . '–' . ( $next[0] - 1 ) . ' pcs' : $tier[0] . '+ pcs';
						?>
						<tr><td><?php echo esc_html( $range ); ?></td><td><?php echo tales2tiles_sale_peso( $tier[1], $tier[2] ?? 0 ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in tales2tiles_sale_peso(). ?> each</td></tr>
					<?php endforeach; ?>
				</tbody></table>
			<?php else : ?>
				<p class="price"><?php echo tales2tiles_sale_peso( $product['price'], $product['was'] ?? 0 ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in tales2tiles_sale_peso(). ?> <span><?php echo esc_html( $product['unit'] ); ?></span></p>
			<?php endif; ?>
			<a class="btn sm" href="<?php echo esc_url( $product['url'] ); ?>"><?php esc_html_e( 'Order this', 'tales2tiles' ); ?></a>
		</div>
	</article>
	<?php
}
