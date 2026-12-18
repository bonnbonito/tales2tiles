<?php
/**
 * Closed-for-the-holidays page. Replaces every public page while Site Options → Holiday closure is on.
 *
 * @package Tales2Tiles
 */

defined( 'ABSPATH' ) || exit;

$tales2tiles_shop  = tales2tiles_config()['shop'];
$tales2tiles_title = tales2tiles_site( 'holiday_title' ) ?: __( 'Closed for the holidays', 'tales2tiles' );
$tales2tiles_text  = tales2tiles_site( 'holiday_text' ) ?: __( 'We are taking a short break from printing. We will be back making your photos into magnets soon.', 'tales2tiles' );
$tales2tiles_until = (string) tales2tiles_site( 'holiday_until' );
$tales2tiles_back  = '';
if ( $tales2tiles_until && ( $tales2tiles_dt = date_create_immutable( $tales2tiles_until, wp_timezone() ) ) ) {
	$tales2tiles_back = '00:00' === $tales2tiles_dt->format( 'H:i' )
		? wp_date( 'j F', $tales2tiles_dt->getTimestamp() )
		: wp_date( 'j F, g:i a', $tales2tiles_dt->getTimestamp() );
}
$tales2tiles_labels = array(
	'instagram' => 'Instagram',
	'facebook'  => 'Facebook',
	'tiktok'    => 'TikTok',
);
$tales2tiles_links  = array();
foreach ( array_filter( $tales2tiles_shop['social'] ) as $tales2tiles_network => $tales2tiles_url ) {
	$tales2tiles_links[] = array( $tales2tiles_url, $tales2tiles_labels[ $tales2tiles_network ] ?? ucfirst( $tales2tiles_network ), tales2tiles_icon( $tales2tiles_network ) );
}
if ( $tales2tiles_shop['email'] ) {
	$tales2tiles_links[] = array( 'mailto:' . antispambot( $tales2tiles_shop['email'] ), antispambot( $tales2tiles_shop['email'] ), '' );
}
$tales2tiles_notes = array(
	__( 'see you soon', 'tales2tiles' ),
	__( 'happy holidays!', 'tales2tiles' ),
	__( 'brb, sipping cocoa', 'tales2tiles' ),
	__( 'warm wishes ♥', 'tales2tiles' ),
	__( 'save your photos!', 'tales2tiles' ),
);
// Ambient drifting flakes/sparkles: x%, duration(s), negative delay(s), size(px), drift(px), star?.
$tales2tiles_flakes = array(
	array( 6, 15, -3, 12, 22, true ),
	array( 14, 19, -11, 7, -18, false ),
	array( 23, 14, -7, 10, 16, true ),
	array( 32, 22, -16, 6, -14, false ),
	array( 41, 17, -2, 13, 20, true ),
	array( 50, 20, -13, 8, -22, false ),
	array( 59, 16, -6, 11, 18, true ),
	array( 68, 21, -18, 7, -16, false ),
	array( 77, 15, -9, 12, 24, true ),
	array( 85, 18, -4, 6, -20, false ),
	array( 92, 17, -14, 11, 15, true ),
	array( 47, 24, -10, 9, 14, true ),
);
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'holiday' ); ?>>
<?php wp_body_open(); ?>
<div class="hol-snow" aria-hidden="true">
	<?php foreach ( $tales2tiles_flakes as $tales2tiles_f ) : ?>
		<span class="<?php echo $tales2tiles_f[5] ? 'star' : 'dot'; ?>" style="--x:<?php echo (int) $tales2tiles_f[0]; ?>%;--t:<?php echo (int) $tales2tiles_f[1]; ?>s;--d:<?php echo (int) $tales2tiles_f[2]; ?>s;--s:<?php echo (int) $tales2tiles_f[3]; ?>px;--dx:<?php echo (int) $tales2tiles_f[4]; ?>px"><?php echo $tales2tiles_f[5] ? '✦' : ''; ?></span>
	<?php endforeach; ?>
</div>
<main class="hol" id="holiday">
	<header class="hol-top">
		<a class="hol-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img src="<?php echo esc_url( tales2tiles_img( 'logo' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
		</a>
		<button type="button" class="hol-pause" id="holPause" aria-label="<?php esc_attr_e( 'Pause animation', 'tales2tiles' ); ?>" data-pause="<?php esc_attr_e( 'Pause animation', 'tales2tiles' ); ?>" data-play="<?php esc_attr_e( 'Play animation', 'tales2tiles' ); ?>">
			<svg class="i-pause" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>
			<svg class="i-play" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.9l10-6.5a1 1 0 0 0 0-1.7l-10-6.5A1 1 0 0 0 8 5.5z"/></svg>
		</button>
	</header>
	<div class="hol-main">
		<div class="hol-copy">
			<?php if ( $tales2tiles_back ) : ?>
				<p class="hol-back"><?php echo esc_html( sprintf( /* translators: %s: date the shop reopens. */ __( 'Back %s', 'tales2tiles' ), $tales2tiles_back ) ); ?></p>
			<?php endif; ?>
			<h1><?php echo esc_html( $tales2tiles_title ); ?></h1>
			<p class="hol-note"><?php echo esc_html( $tales2tiles_text ); ?></p>
			<div class="hol-actions">
				<a class="btn" href="<?php echo esc_url( tales2tiles_page_url( 'track' ) ); ?>"><?php esc_html_e( 'Track your order', 'tales2tiles' ); ?> <?php echo tales2tiles_icon( 'arrowR' ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></a>
			</div>
			<?php if ( $tales2tiles_links ) : ?>
				<nav class="hol-contact" aria-label="<?php esc_attr_e( 'Contact', 'tales2tiles' ); ?>">
					<?php foreach ( $tales2tiles_links as $tales2tiles_link ) : ?>
						<a href="<?php echo esc_url( $tales2tiles_link[0] ); ?>"<?php echo str_starts_with( $tales2tiles_link[0], 'mailto:' ) ? '' : ' target="_blank" rel="noopener"'; ?>>
							<?php
							if ( $tales2tiles_link[2] ) {
								echo $tales2tiles_link[2]; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
							}
							?>
							<?php echo esc_html( $tales2tiles_link[1] ); ?>
						</a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
		</div>
		<div class="hol-fridge" id="holFridge" role="region" aria-label="<?php esc_attr_e( 'Interactive magnet board', 'tales2tiles' ); ?>">
			<button type="button" class="hol-mag a hol-piece" data-name="<?php esc_attr_e( 'Holiday magnet', 'tales2tiles' ); ?>" aria-label="<?php esc_attr_e( 'Holiday photo magnet. Drag or use arrow keys to move, press Enter to tilt.', 'tales2tiles' ); ?>">
				<img src="<?php echo esc_url( tales2tiles_img( 'tXmas' ) ); ?>" alt="" draggable="false">
			</button>
			<button type="button" class="hol-mag b hol-piece" data-name="<?php esc_attr_e( 'Square magnet', 'tales2tiles' ); ?>" aria-label="<?php esc_attr_e( 'Square photo magnet. Drag or use arrow keys to move, press Enter to tilt.', 'tales2tiles' ); ?>">
				<img src="<?php echo esc_url( tales2tiles_img( 'sq' ) ); ?>" alt="" draggable="false">
			</button>
			<button type="button" class="hol-stick hol-piece" id="holStick" data-name="<?php esc_attr_e( 'Sticky note', 'tales2tiles' ); ?>" data-notes="<?php echo esc_attr( wp_json_encode( $tales2tiles_notes ) ); ?>" data-label="<?php esc_attr_e( 'Sticky note: %s. Drag or use arrow keys to move, click or press Enter to change the note.', 'tales2tiles' ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: current sticky note text. */ __( 'Sticky note: %s. Drag or use arrow keys to move, click or press Enter to change the note.', 'tales2tiles' ), $tales2tiles_notes[0] ) ); ?>">
				<?php echo esc_html( $tales2tiles_notes[0] ); ?>
			</button>
			<span class="hol-hint" id="holHint" aria-hidden="true"><?php esc_html_e( 'drag the magnets', 'tales2tiles' ); ?></span>
			<div class="sr" id="holLive" aria-live="polite"></div>
		</div>
	</div>
</main>
<script>
(function(){
	const pause = document.getElementById('holPause');
	if (pause) {
		pause.addEventListener('click', () => {
			const paused = document.body.classList.toggle('paused');
			pause.setAttribute('aria-label', paused ? pause.dataset.play : pause.dataset.pause);
		});
	}

	const fridge = document.getElementById('holFridge');
	const live = document.getElementById('holLive');
	const hint = document.getElementById('holHint');
	if (!fridge) return;

	const pieces = [...fridge.querySelectorAll('.hol-piece')];
	const state = new WeakMap();
	const angles = [-7, -4, 3, 6, -5, 5];
	let topZ = 3, angleIdx = 0, liveTimer = 0;

	const announce = (msg) => {
		if (!live) return;
		live.textContent = msg;
		clearTimeout(liveTimer);
		liveTimer = setTimeout(() => { live.textContent = ''; }, 1200);
	};

	const clampPos = (el, x, y, box) => {
		const pad = 8;
		const minX = pad - box.left;
		const maxX = Math.max(minX, box.fw - pad - box.left - box.w);
		const minY = pad - box.top;
		const maxY = Math.max(minY, box.fh - pad - box.top - box.h);
		const nx = Math.max(minX, Math.min(maxX, x));
		const ny = Math.max(minY, Math.min(maxY, y));
		state.get(el).x = nx;
		state.get(el).y = ny;
		el.style.translate = `${nx}px ${ny}px`;
	};

	const readBox = (el) => ({
		left: el.offsetLeft,
		top: el.offsetTop,
		w: el.offsetWidth,
		h: el.offsetHeight,
		fw: fridge.clientWidth,
		fh: fridge.clientHeight
	});

	const nudge = (el) => {
		const deg = angles[angleIdx++ % angles.length];
		el.style.rotate = `${deg}deg`;
		if (el.id === 'holStick') {
			const notes = JSON.parse(el.dataset.notes || '[]');
			if (notes.length) {
				const st = state.get(el);
				st.note = (st.note + 1) % notes.length;
				el.textContent = notes[st.note];
				if (el.dataset.label) el.setAttribute('aria-label', el.dataset.label.replace('%s', notes[st.note]));
				announce(notes[st.note]);
			}
		} else {
			el.classList.remove('pop');
			void el.offsetWidth;
			el.classList.add('pop');
		}
	};

	const hideHint = () => { if (hint) hint.classList.add('gone'); };

	fridge.classList.add('is-ready');
	pieces.forEach((el) => {
		state.set(el, { x: 0, y: 0, note: 0 });
		let startX = 0, startY = 0, origX = 0, origY = 0, activeId = -1, moved = false, suppressClick = false, box = null;

		const finishDrag = (e) => {
			if (e.pointerId !== activeId) return;
			activeId = -1;
			if (!moved) return;
			moved = false;
			suppressClick = true;
			setTimeout(() => { suppressClick = false; }, 0);
			el.classList.remove('dragging');
			el.style.rotate = `${angles[angleIdx++ % angles.length]}deg`;
			announce(`${el.dataset.name} moved`);
		};

		el.addEventListener('pointerdown', (e) => {
			if (e.button !== 0) return;
			const st = state.get(el);
			startX = e.clientX;
			startY = e.clientY;
			origX = st.x;
			origY = st.y;
			activeId = e.pointerId;
			moved = false;
			suppressClick = false;
			box = readBox(el);
			el.style.zIndex = ++topZ;
			try { el.setPointerCapture(e.pointerId); } catch (_) {}
		});

		el.addEventListener('pointermove', (e) => {
			if (e.pointerId !== activeId) return;
			const dx = e.clientX - startX;
			const dy = e.clientY - startY;
			if (!moved && Math.hypot(dx, dy) < 4) return;
			if (!moved) {
				moved = true;
				el.classList.add('dragging');
				hideHint();
			}
			clampPos(el, origX + dx, origY + dy, box);
		});

		el.addEventListener('lostpointercapture', finishDrag);
		el.addEventListener('pointerup', finishDrag);
		el.addEventListener('pointercancel', finishDrag);

		el.addEventListener('click', () => {
			if (suppressClick) { suppressClick = false; return; }
			hideHint();
			el.style.zIndex = ++topZ;
			nudge(el);
		});

		el.addEventListener('keydown', (e) => {
			const dirs = { ArrowLeft: [-16, 0, 'left'], ArrowRight: [16, 0, 'right'], ArrowUp: [0, -16, 'up'], ArrowDown: [0, 16, 'down'] };
			const d = dirs[e.key];
			if (!d) return;
			e.preventDefault();
			hideHint();
			const st = state.get(el);
			el.style.zIndex = ++topZ;
			clampPos(el, st.x + d[0], st.y + d[1], readBox(el));
			announce(`${el.dataset.name} moved ${d[2]}`);
		});
	});

	window.addEventListener('resize', () => {
		pieces.forEach((el) => {
			const st = state.get(el);
			if (st.x || st.y) clampPos(el, st.x, st.y, readBox(el));
		});
	}, { passive: true });
})();
</script>
<?php wp_footer(); ?>
</body>
</html>
