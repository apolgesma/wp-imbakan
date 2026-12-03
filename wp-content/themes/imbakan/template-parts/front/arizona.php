<?php
/**
 * Built for Arizona: a year of Phoenix highs against the 80°F ceiling of the climate buildings,
 * and the four local problems the facility is built around.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

$imbakan_months = imbakan_arizona_months();
$imbakan_tz     = new DateTimeZone( (string) imbakan_mod( 'timezone' ) );
$imbakan_now    = (int) ( new DateTimeImmutable( 'now', $imbakan_tz ) )->format( 'n' ) - 1;
$imbakan_top    = 110;
$imbakan_ceil   = 80;
$imbakan_hot    = count( array_filter( wp_list_pluck( $imbakan_months, 'high' ), static fn( $h ) => $h > 80 ) );
$imbakan_cur    = $imbakan_months[ $imbakan_now ];
$imbakan_names  = array( __( 'January', 'imbakan' ), __( 'February', 'imbakan' ), __( 'March', 'imbakan' ), __( 'April', 'imbakan' ), __( 'May', 'imbakan' ), __( 'June', 'imbakan' ), __( 'July', 'imbakan' ), __( 'August', 'imbakan' ), __( 'September', 'imbakan' ), __( 'October', 'imbakan' ), __( 'November', 'imbakan' ), __( 'December', 'imbakan' ) );

$imbakan_features = array(
	array( 'sun', __( 'Heat', 'imbakan' ), __( 'Climate buildings stay between 55°F and 80°F on separate thermostats, with backup units on the roof. Each hallway logs its temperature every 15 minutes, and we will show you the log.', 'imbakan' ) ),
	array( 'drop', __( 'Monsoon and dust', 'imbakan' ), __( 'Drive-up floors sit 6 inches above the aisle, door bottoms are sealed, and every roof drain is cleared before June 15. After each storm, staff walk every row.', 'imbakan' ) ),
	array( 'bug', __( 'Scorpions and pests', 'imbakan' ), __( 'A licensed pest company treats every building monthly, and the gaps that let bark scorpions in are sealed. No food in units, by lease.', 'imbakan' ) ),
	array( 'truck', __( 'Sun on vehicles', 'imbakan' ), __( 'RV and boat spaces sit under steel shade canopies, which spare paint, tyres and rubber roof seals. Plug-ins for trickle chargers.', 'imbakan' ) ),
);
?>
<section class="ib-section ib-az" id="arizona" aria-labelledby="ib-az-title">
	<div class="ib-wrap">
		<header class="ib-az__head">
			<h2 class="ib-section__title" id="ib-az-title">
				<?php
				/* translators: %d: number of months. */
				echo esc_html( sprintf( __( '%d months a year, the Valley is hotter than our climate buildings.', 'imbakan' ), $imbakan_hot ) );
				?>
			</h2>
			<p class="ib-az__lede"><?php esc_html_e( 'A closed metal unit in the sun runs hotter than the air, so anything above the dashed line is a case for climate control.', 'imbakan' ); ?></p>
		</header>

		<figure class="ib-year" data-ib-year>
			<figcaption class="ib-year__title">
				<?php esc_html_e( 'Phoenix normal daily high, °F', 'imbakan' ); ?>
				<span class="ib-year__source"><?php esc_html_e( 'NOAA 1991–2020 normals, Phoenix Sky Harbor, rounded', 'imbakan' ); ?></span>
			</figcaption>

			<div class="ib-year__plot" style="--ib-ceil: <?php echo esc_attr( round( $imbakan_ceil / $imbakan_top * 100, 2 ) ); ?>%;">
				<div class="ib-year__ceil" aria-hidden="true"><span><?php esc_html_e( '80°F: the most our climate units reach', 'imbakan' ); ?></span></div>
				<ol class="ib-year__bars">
					<?php
					foreach ( $imbakan_months as $imbakan_i => $imbakan_month ) :
						$imbakan_h     = round( $imbakan_month['high'] / $imbakan_top * 100, 2 );
						$imbakan_over  = max( 0, $imbakan_month['high'] - $imbakan_ceil );
						$imbakan_overp = $imbakan_month['high'] > 0 ? round( $imbakan_over / $imbakan_month['high'] * 100, 2 ) : 0;
						$imbakan_label = sprintf(
							/* translators: 1: month name, 2: temperature, 3: best moving time, 4: note. */
							__( '%1$s: normal high %2$d°F. Best time to move: %3$s. %4$s.', 'imbakan' ),
							$imbakan_names[ $imbakan_i ],
							$imbakan_month['high'],
							strtolower( $imbakan_month['move'] ),
							$imbakan_month['note']
						);
						$imbakan_show = $imbakan_i === $imbakan_now || 6 === $imbakan_i || 0 === $imbakan_i;
						?>
						<li class="ib-year__month<?php echo $imbakan_i === $imbakan_now ? ' is-now' : ''; ?><?php echo $imbakan_over ? ' is-over' : ''; ?>">
							<button class="ib-year__hit" type="button" data-ib-month="<?php echo esc_attr( $imbakan_i ); ?>" data-name="<?php echo esc_attr( $imbakan_names[ $imbakan_i ] ); ?>" data-high="<?php echo esc_attr( $imbakan_month['high'] ); ?>" data-move="<?php echo esc_attr( $imbakan_month['move'] ); ?>" data-note="<?php echo esc_attr( $imbakan_month['note'] ); ?>" aria-label="<?php echo esc_attr( $imbakan_label ); ?>">
								<span class="ib-year__bar" style="--h: <?php echo esc_attr( $imbakan_h ); ?>%; --over: <?php echo esc_attr( $imbakan_overp ); ?>%;">
									<?php if ( $imbakan_show ) : ?>
										<span class="ib-year__value"><?php echo esc_html( $imbakan_month['high'] ); ?>°</span>
									<?php endif; ?>
								</span>
							</button>
							<span class="ib-year__m" aria-hidden="true"><?php echo esc_html( $imbakan_month['m'] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>

			<div class="ib-year__detail" data-ib-year-detail aria-live="polite">
				<p class="ib-year__detail-when">
					<span data-ib-d-name><?php echo esc_html( $imbakan_names[ $imbakan_now ] ); ?></span>
					<span class="ib-year__now-tag" data-ib-d-now><?php esc_html_e( 'This month', 'imbakan' ); ?></span>
				</p>
				<dl class="ib-year__detail-list">
					<div><dt><?php esc_html_e( 'Normal high', 'imbakan' ); ?></dt><dd><span data-ib-d-high><?php echo esc_html( $imbakan_cur['high'] ); ?></span>°F</dd></div>
					<div><dt><?php esc_html_e( 'Best time to move', 'imbakan' ); ?></dt><dd data-ib-d-move><?php echo esc_html( $imbakan_cur['move'] ); ?></dd></div>
					<div><dt><?php esc_html_e( 'At the facility', 'imbakan' ); ?></dt><dd data-ib-d-note><?php echo esc_html( $imbakan_cur['note'] ); ?></dd></div>
				</dl>
			</div>

			<details class="ib-year__table">
				<summary><?php esc_html_e( 'Show the figures as a table', 'imbakan' ); ?></summary>
				<table>
					<thead><tr><th scope="col"><?php esc_html_e( 'Month', 'imbakan' ); ?></th><th scope="col"><?php esc_html_e( 'Normal high (°F)', 'imbakan' ); ?></th><th scope="col"><?php esc_html_e( 'Best time to move', 'imbakan' ); ?></th><th scope="col"><?php esc_html_e( 'At the facility', 'imbakan' ); ?></th></tr></thead>
					<tbody>
						<?php foreach ( $imbakan_months as $imbakan_i => $imbakan_month ) : ?>
							<tr><th scope="row"><?php echo esc_html( $imbakan_names[ $imbakan_i ] ); ?></th><td><?php echo esc_html( $imbakan_month['high'] ); ?></td><td><?php echo esc_html( $imbakan_month['move'] ); ?></td><td><?php echo esc_html( $imbakan_month['note'] ); ?></td></tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</details>
		</figure>

		<dl class="ib-az__notes">
			<?php foreach ( $imbakan_features as $imbakan_f ) : ?>
				<div class="ib-az__note">
					<dt><?php echo esc_html( $imbakan_f[1] ); ?></dt>
					<dd><?php echo esc_html( $imbakan_f[2] ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>
