<?php
/**
 * Units and prices as a posted rate board: one row per size, climate and drive-up side by side,
 * vehicle spaces below. Every price is a reserve link that carries the unit into the form.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

$imbakan_units = imbakan_get_units();
$imbakan_rows  = array();
$imbakan_cars  = array();
foreach ( $imbakan_units as $imbakan_unit ) {
	if ( 'vehicle' === $imbakan_unit['type'] ) {
		$imbakan_cars[] = $imbakan_unit;
		continue;
	}
	$imbakan_size = $imbakan_unit['size'];
	if ( ! isset( $imbakan_rows[ $imbakan_size ] ) ) {
		$imbakan_rows[ $imbakan_size ] = array(
			'unit'    => $imbakan_unit,
			'fits'    => $imbakan_unit['fits'],
			'climate' => null,
			'driveup' => null,
		);
	}
	$imbakan_rows[ $imbakan_size ][ $imbakan_unit['type'] ] = $imbakan_unit;
	if ( 'climate' === $imbakan_unit['type'] ) {
		$imbakan_rows[ $imbakan_size ]['fits'] = $imbakan_unit['fits'];
	}
}
uasort(
	$imbakan_rows,
	static function ( $a, $b ) {
		return $a['unit']['width'] * $a['unit']['depth'] <=> $b['unit']['width'] * $b['unit']['depth'];
	}
);

/**
 * One price cell: a reserve link with price and units left, or a dash.
 *
 * @param array|null $unit Unit or null.
 * @param string     $label Column label for screen readers.
 */
$imbakan_cell = static function ( $unit, $label ) {
	if ( ! $unit ) {
		echo '<span class="ib-rate ib-rate--none"><span class="screen-reader-text">' . esc_html( $label ) . ': </span>' . esc_html__( 'Not offered', 'imbakan' ) . '</span>';
		return;
	}
	$low = $unit['left'] <= 2;
	printf(
		'<a class="ib-rate%1$s" href="%2$s" data-ib-reserve-unit="%3$s"><span class="ib-rate__type">%4$s</span><span class="ib-rate__price">%5$s<small>/mo</small></span><span class="ib-rate__left">%6$s</span><span class="ib-rate__go">%7$s</span></a>',
		$low ? ' is-low' : '',
		esc_url( imbakan_reserve_url( $unit ) ),
		esc_attr( $unit['key'] ),
		esc_html( $label ),
		esc_html( imbakan_money( $unit['price'] ) ),
		esc_html(
			$unit['left']
				/* translators: %d: units left. */
				? sprintf( _n( '%d left', '%d left', $unit['left'], 'imbakan' ), $unit['left'] )
				: __( 'Waitlist', 'imbakan' )
		),
		esc_html__( 'Reserve', 'imbakan' )
	);
};
?>
<section class="ib-section ib-units" id="units" aria-labelledby="ib-units-title">
	<div class="ib-wrap">
		<div class="ib-board">
			<header class="ib-board__head">
				<h2 class="ib-board__title" id="ib-units-title"><?php esc_html_e( 'Posted rates', 'imbakan' ); ?></h2>
				<p class="ib-board__note">
					<?php esc_html_e( 'What you see is what you pay each month, locked for 12 months.', 'imbakan' ); ?>
					<?php echo imbakan_sample( __( 'Sample prices', 'imbakan' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in function. ?>
				</p>
				<p class="ib-board__legend" aria-hidden="true">
					<span><?php echo imbakan_icon( 'snow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG. ?><?php esc_html_e( 'Climate-controlled, 55–80°F', 'imbakan' ); ?></span>
					<span><?php echo imbakan_icon( 'truck' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG. ?><?php esc_html_e( 'Drive-up, back your truck to the door', 'imbakan' ); ?></span>
				</p>
			</header>

			<ol class="ib-board__rows">
				<?php
				foreach ( $imbakan_rows as $imbakan_size => $imbakan_row ) :
					$imbakan_u  = $imbakan_row['unit'];
					$imbakan_pw = $imbakan_u['width'] * 2.4;
					$imbakan_pd = $imbakan_u['depth'] * 2.4;
					?>
					<li class="ib-board__row">
						<div class="ib-board__size">
							<svg class="ib-board__plan" viewBox="0 0 26 74" aria-hidden="true" focusable="false">
								<rect x="1" y="<?php echo esc_attr( imbakan_num( 73 - $imbakan_pd ) ); ?>" width="<?php echo esc_attr( imbakan_num( $imbakan_pw ) ); ?>" height="<?php echo esc_attr( imbakan_num( $imbakan_pd ) ); ?>"/>
							</svg>
							<p class="ib-board__dims"><?php echo esc_html( $imbakan_size ); ?><span class="screen-reader-text"> <?php esc_html_e( 'feet', 'imbakan' ); ?></span></p>
						</div>
						<p class="ib-board__fits"><?php echo esc_html( $imbakan_row['fits'] ); ?></p>
						<div class="ib-board__prices">
							<?php
							$imbakan_cell( $imbakan_row['climate'], __( 'Climate', 'imbakan' ) );
							$imbakan_cell( $imbakan_row['driveup'], __( 'Drive-up', 'imbakan' ) );
							?>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>

			<?php if ( $imbakan_cars ) : ?>
				<div class="ib-board__cars">
					<h3 class="ib-board__subtitle"><?php esc_html_e( 'RV, boat and car spaces', 'imbakan' ); ?></h3>
					<ul class="ib-board__car-list">
						<?php foreach ( $imbakan_cars as $imbakan_car ) : ?>
							<li>
								<a class="ib-car" href="<?php echo esc_url( imbakan_reserve_url( $imbakan_car ) ); ?>" data-ib-reserve-unit="<?php echo esc_attr( $imbakan_car['key'] ); ?>">
									<span class="ib-car__size"><?php echo esc_html( $imbakan_car['size'] ); ?></span>
									<span class="ib-car__fits"><?php echo esc_html( $imbakan_car['fits'] ); ?></span>
									<span class="ib-car__price"><?php echo esc_html( imbakan_money( $imbakan_car['price'] ) ); ?><small>/mo</small></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>

		<p class="ib-units__note">
			<?php
			/* translators: 1: military discount percent. */
			echo esc_html( sprintf( __( 'Active duty and veterans: %1$s%% off every month. Snowbirds: pay six summer months up front and the seventh is free.', 'imbakan' ), imbakan_mod( 'military_percent' ) ) );
			?>
			<a href="#calculator"><?php esc_html_e( 'Not sure of the size? Pack it on paper first.', 'imbakan' ); ?></a>
		</p>
	</div>
</section>
