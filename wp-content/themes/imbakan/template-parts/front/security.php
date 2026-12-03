<?php
/**
 * Security and access, in the order a customer meets it: gate, aisle, door.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

$imbakan_stops = array(
	array( 'lock', __( 'The gate', 'imbakan' ), __( 'Your own 6-digit code, texted when you sign. Every entry and exit is logged against it. Lost it? We change it in a minute.', 'imbakan' ) ),
	array( 'camera', __( 'The aisles', 'imbakan' ), __( '64 cameras on every aisle and hallway, recorded and kept 30 days. LED lighting all night, on motion sensors in the hallways.', 'imbakan' ) ),
	array( 'clock', __( 'The office', 'imbakan' ), __( 'A manager lives on site. After hours the gate has a call box that rings their phone.', 'imbakan' ) ),
	array( 'check', __( 'Your door', 'imbakan' ), __( 'Climate units have a door alarm tied to your code. Only you hold the key to your disc lock. We never open a unit without you, except as Arizona law requires.', 'imbakan' ) ),
);
?>
<section class="ib-section ib-security" id="security" aria-labelledby="ib-security-title">
	<div class="ib-wrap">
		<h2 class="ib-security__title" id="ib-security-title">
			<?php esc_html_e( 'From the gate to your door, four checks.', 'imbakan' ); ?>
			<span><?php esc_html_e( 'Open 5 AM to 10 PM, every day of the year. Nobody else gets as far as your door.', 'imbakan' ); ?> <?php echo imbakan_sample( __( 'Sample figures', 'imbakan' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in function. ?></span>
		</h2>

		<ol class="ib-route">
			<?php foreach ( $imbakan_stops as $imbakan_i => $imbakan_stop ) : ?>
				<li class="ib-route__stop">
					<span class="ib-route__num" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $imbakan_i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<h3><?php echo esc_html( $imbakan_stop[1] ); ?></h3>
					<p><?php echo esc_html( $imbakan_stop[2] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
