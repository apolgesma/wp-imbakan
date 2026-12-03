<?php
/**
 * Sample content shown while the Units post type is empty, plus the content that has no post type
 * (calculator items, reviews, FAQ, climate figures). Every price, count and review here is a sample.
 *
 * @package Imbakan
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sample units. Width is the door side; depth runs back from the door. Prices are per month.
 *
 * @return array
 */
function imbakan_demo_units() {
	$units = array(
		array( 5, 5, 'climate', 59, 4, __( 'A closet: 15–20 boxes, a dorm room’s worth, seasonal clothes, files.', 'imbakan' ) ),
		array( 5, 10, 'climate', 89, 3, __( 'A walk-in closet: a studio or a dorm room with a mattress, desk and boxes.', 'imbakan' ) ),
		array( 10, 10, 'climate', 149, 2, __( 'A bedroom: a one-bedroom apartment, or a house’s worth of boxes.', 'imbakan' ) ),
		array( 10, 15, 'climate', 189, 5, __( 'A large bedroom: a two-bedroom apartment with appliances.', 'imbakan' ) ),
		array( 10, 20, 'climate', 239, 1, __( 'A one-car garage: a two- or three-bedroom house.', 'imbakan' ) ),
		array( 5, 10, 'driveup', 69, 6, __( 'Garage overflow: bikes, tools, patio chairs, holiday bins.', 'imbakan' ) ),
		array( 10, 10, 'driveup', 119, 4, __( 'Back a truck up to it: a one-bedroom move, a workshop.', 'imbakan' ) ),
		array( 10, 15, 'driveup', 149, 3, __( 'A two-bedroom move, or a golf cart and a patio set for the summer.', 'imbakan' ) ),
		array( 10, 20, 'driveup', 179, 2, __( 'A one-car garage: a three-bedroom house, or a car.', 'imbakan' ) ),
		array( 10, 30, 'driveup', 249, 1, __( 'A long garage: a four-bedroom house, or a car plus its owner’s things.', 'imbakan' ) ),
		array( 12, 25, 'vehicle', 129, 7, __( 'Covered space: a car, a small boat or a pop-up trailer under a shade canopy.', 'imbakan' ) ),
		array( 12, 40, 'vehicle', 199, 3, __( 'Covered space: a travel trailer, a fifth wheel or a Class C motorhome.', 'imbakan' ) ),
		array( 12, 45, 'vehicle', 109, 9, __( 'Open, paved space: Class A motorhomes and long boat trailers.', 'imbakan' ) ),
	);

	$out = array();
	foreach ( $units as $u ) {
		$out[] = imbakan_unit_shape(
			array(
				'width' => $u[0],
				'depth' => $u[1],
				'type'  => $u[2],
				'price' => $u[3],
				'left'  => $u[4],
				'fits'  => $u[5],
			)
		);
	}
	return $out;
}

/**
 * Items the size calculator knows about. Sizes are footprints in feet as they are best stored
 * (mattresses on edge, sofas on end, table legs off). Items marked 'top' carry boxes
 * on top, two high. Heat-sensitive items recommend climate control.
 *
 * @return array
 */
function imbakan_calc_items() {
	return array(
		array(
			'id'    => 'sofa',
			'group' => 'living',
			'label' => __( 'Sofa, 3-seat (on end)', 'imbakan' ),
			'w'     => 3,
			'd'     => 3,
			'heat'  => false,
		),
		array(
			'id'    => 'loveseat',
			'group' => 'living',
			'label' => __( 'Loveseat (on end)', 'imbakan' ),
			'w'     => 3,
			'd'     => 2.5,
			'heat'  => false,
		),
		array(
			'id'    => 'armchair',
			'group' => 'living',
			'label' => __( 'Armchair', 'imbakan' ),
			'w'     => 3,
			'd'     => 3,
			'heat'  => false,
		),
		array(
			'id'    => 'tv',
			'group' => 'living',
			'label' => __( 'TV and electronics', 'imbakan' ),
			'w'     => 4,
			'd'     => 1,
			'heat'  => true,
		),
		array(
			'id'    => 'bookshelf',
			'group' => 'living',
			'label' => __( 'Bookshelf, wood', 'imbakan' ),
			'w'     => 3,
			'd'     => 1.5,
			'heat'  => true,
		),
		array(
			'id'    => 'art',
			'group' => 'living',
			'label' => __( 'Framed art, mirrors', 'imbakan' ),
			'w'     => 4,
			'd'     => 1,
			'heat'  => true,
		),
		array(
			'id'    => 'bed_king',
			'group' => 'bedroom',
			'label' => __( 'King bed (on edge)', 'imbakan' ),
			'w'     => 7,
			'd'     => 1.5,
			'heat'  => true,
		),
		array(
			'id'    => 'bed_queen',
			'group' => 'bedroom',
			'label' => __( 'Queen bed (on edge)', 'imbakan' ),
			'w'     => 7,
			'd'     => 1,
			'heat'  => true,
		),
		array(
			'id'    => 'bed_twin',
			'group' => 'bedroom',
			'label' => __( 'Twin bed (on edge)', 'imbakan' ),
			'w'     => 6.5,
			'd'     => 1,
			'heat'  => true,
		),
		array(
			'id'    => 'dresser',
			'group' => 'bedroom',
			'label' => __( 'Dresser, wood', 'imbakan' ),
			'w'     => 5,
			'd'     => 2,
			'heat'  => true,
			'top'   => true,
		),
		array(
			'id'    => 'nightstand',
			'group' => 'bedroom',
			'label' => __( 'Nightstand', 'imbakan' ),
			'w'     => 2,
			'd'     => 2,
			'heat'  => true,
			'top'   => true,
		),
		array(
			'id'    => 'desk',
			'group' => 'bedroom',
			'label' => __( 'Desk', 'imbakan' ),
			'w'     => 5,
			'd'     => 2.5,
			'heat'  => true,
			'top'   => true,
		),
		array(
			'id'    => 'table',
			'group' => 'kitchen',
			'label' => __( 'Dining table (legs off)', 'imbakan' ),
			'w'     => 6,
			'd'     => 1.5,
			'heat'  => true,
		),
		array(
			'id'    => 'chairs',
			'group' => 'kitchen',
			'label' => __( 'Dining chairs, 4 stacked', 'imbakan' ),
			'w'     => 3,
			'd'     => 2,
			'heat'  => false,
		),
		array(
			'id'    => 'fridge',
			'group' => 'kitchen',
			'label' => __( 'Refrigerator', 'imbakan' ),
			'w'     => 3,
			'd'     => 3,
			'heat'  => false,
		),
		array(
			'id'    => 'washer',
			'group' => 'kitchen',
			'label' => __( 'Washer and dryer', 'imbakan' ),
			'w'     => 6,
			'd'     => 3,
			'heat'  => false,
			'top'   => true,
		),
		array(
			'id'    => 'boxes',
			'group' => 'boxes',
			'label' => __( 'Moving boxes, medium', 'imbakan' ),
			'stack' => true,
			'heat'  => false,
		),
		array(
			'id'    => 'keepsakes',
			'group' => 'boxes',
			'label' => __( 'Photos, papers, vinyl', 'imbakan' ),
			'stack' => true,
			'heat'  => true,
		),
		array(
			'id'    => 'totes',
			'group' => 'boxes',
			'label' => __( 'Holiday bins, totes', 'imbakan' ),
			'stack' => true,
			'heat'  => false,
		),
		array(
			'id'    => 'bike',
			'group' => 'outdoor',
			'label' => __( 'Bicycle', 'imbakan' ),
			'w'     => 5.5,
			'd'     => 1.5,
			'heat'  => false,
		),
		array(
			'id'    => 'patio',
			'group' => 'outdoor',
			'label' => __( 'Patio table and chairs', 'imbakan' ),
			'w'     => 4,
			'd'     => 3.5,
			'heat'  => false,
		),
		array(
			'id'    => 'grill',
			'group' => 'outdoor',
			'label' => __( 'Grill', 'imbakan' ),
			'w'     => 4,
			'd'     => 2.5,
			'heat'  => false,
		),
		array(
			'id'    => 'golfcart',
			'group' => 'outdoor',
			'label' => __( 'Golf cart', 'imbakan' ),
			'w'     => 4,
			'd'     => 8,
			'heat'  => false,
		),
	);
}

/**
 * Calculator item groups.
 *
 * @return array
 */
function imbakan_calc_groups() {
	return array(
		'living'  => __( 'Living room', 'imbakan' ),
		'bedroom' => __( 'Bedrooms', 'imbakan' ),
		'kitchen' => __( 'Kitchen and laundry', 'imbakan' ),
		'boxes'   => __( 'Boxes and bins', 'imbakan' ),
		'outdoor' => __( 'Garage and patio', 'imbakan' ),
	);
}

/**
 * Calculator starting points: item id => count.
 *
 * @return array
 */
function imbakan_calc_presets() {
	return array(
		'dorm'      => array(
			'label' => __( 'Dorm or studio', 'imbakan' ),
			'items' => array(
				'bed_twin' => 1,
				'desk'     => 1,
				'tv'       => 1,
				'bike'     => 1,
				'boxes'    => 12,
			),
		),
		'one_bed'   => array(
			'label' => __( '1-bed apartment', 'imbakan' ),
			'items' => array(
				'sofa'       => 1,
				'armchair'   => 1,
				'tv'         => 1,
				'bookshelf'  => 1,
				'bed_queen'  => 1,
				'dresser'    => 1,
				'nightstand' => 1,
				'table'      => 1,
				'chairs'     => 1,
				'bike'       => 1,
				'boxes'      => 20,
			),
		),
		'two_bed'   => array(
			'label' => __( '2-bed home', 'imbakan' ),
			'items' => array(
				'sofa'       => 1,
				'loveseat'   => 1,
				'tv'         => 1,
				'bookshelf'  => 2,
				'bed_queen'  => 1,
				'bed_twin'   => 1,
				'dresser'    => 2,
				'nightstand' => 2,
				'desk'       => 1,
				'table'      => 1,
				'chairs'     => 1,
				'washer'     => 1,
				'bike'       => 2,
				'boxes'      => 35,
				'keepsakes'  => 4,
			),
		),
		'three_bed' => array(
			'label' => __( '3-bed house', 'imbakan' ),
			'items' => array(
				'sofa'       => 1,
				'loveseat'   => 1,
				'armchair'   => 1,
				'tv'         => 1,
				'bookshelf'  => 2,
				'art'        => 1,
				'bed_king'   => 1,
				'bed_queen'  => 2,
				'dresser'    => 3,
				'nightstand' => 3,
				'desk'       => 1,
				'table'      => 1,
				'chairs'     => 2,
				'washer'     => 1,
				'bike'       => 2,
				'patio'      => 1,
				'boxes'      => 50,
				'keepsakes'  => 6,
				'totes'      => 6,
			),
		),
		'snowbird'  => array(
			'label' => __( 'Snowbird summer', 'imbakan' ),
			'items' => array(
				'golfcart' => 1,
				'patio'    => 1,
				'grill'    => 1,
				'armchair' => 2,
				'bike'     => 2,
				'totes'    => 6,
				'boxes'    => 6,
			),
		),
	);
}

/**
 * Sample reviews.
 *
 * @return array
 */
function imbakan_demo_reviews() {
	return array(
		array(
			'name'  => 'Marisol T.',
			'where' => __( 'Mesa · 10×10 climate', 'imbakan' ),
			'stars' => 5,
			'quote' => __( 'We were between houses from June to August. I checked the unit at 3 PM on a 114° day and it felt like a library. Grandma’s piano came out exactly the way it went in.', 'imbakan' ),
		),
		array(
			'name'  => 'Dale and Ruth K.',
			'where' => __( 'Snowbirds from Duluth · 10×15 drive-up', 'imbakan' ),
			'stars' => 5,
			'quote' => __( 'Golf cart, patio set and the grandkids’ bikes, every April to October for three years now. They email a photo of the door lock in July so we don’t worry.', 'imbakan' ),
		),
		array(
			'name'  => 'Jordan P.',
			'where' => __( 'ASU student · 5×5 climate', 'imbakan' ),
			'stars' => 5,
			'quote' => __( 'Reserved on my phone the night before move-out, no card. Gate code came by text. Whole dorm room fit in a 5×5 with room to spare.', 'imbakan' ),
		),
		array(
			'name'  => 'SSgt. Andre W.',
			'where' => __( 'Luke AFB · 10×20 drive-up', 'imbakan' ),
			'stars' => 4,
			'quote' => __( 'PCS on short notice. Military discount applied without a fight, and they let my wife sign for me while I was deployed. Only wish the office opened earlier on Sundays.', 'imbakan' ),
		),
	);
}

/**
 * Sample FAQ.
 *
 * @return array
 */
function imbakan_demo_faq() {
	return array(
		array(
			__( 'Do I need climate control in Arizona?', 'imbakan' ),
			__( 'For anything that warps, melts or fades: yes. From May to September a closed metal unit in the Valley gets far hotter than the air outside. Wood furniture, mattresses, electronics, photos, records, candles and anything with glue or a battery belong in a climate-controlled unit. Tools, patio furniture, bikes and boxed kitchenware do fine in drive-up.', 'imbakan' ),
		),
		array(
			__( 'What do I pay to reserve?', 'imbakan' ),
			__( 'Nothing. A reservation holds the unit and today’s price for 7 days with no card and no deposit. You pay on move-in day: the first month and a one-time admin fee.', 'imbakan' ),
		),
		array(
			__( 'How do I get in?', 'imbakan' ),
			__( 'You sign the lease on your phone, and your gate code comes by text. The gate is open 5 AM to 10 PM every day, including holidays. Bring a disc lock or buy one at the office.', 'imbakan' ),
		),
		array(
			__( 'What about scorpions and monsoon dust?', 'imbakan' ),
			__( 'A licensed pest-control company treats every building monthly, and the drive-up rows have sealed door bottoms and floors raised above the drive aisle so monsoon runoff stays outside.', 'imbakan' ),
		),
		array(
			__( 'Is there a minimum stay?', 'imbakan' ),
			__( 'No. It is month to month. Give us notice on the website or at the office before your next billing date and you are done.', 'imbakan' ),
		),
		array(
			__( 'Can I store my RV, boat or car?', 'imbakan' ),
			__( 'Yes, in covered or open spaces up to 45 feet, with room to turn a trailer. Vehicles need current registration and insurance. You can also store a car inside a 10×20 drive-up unit.', 'imbakan' ),
		),
		array(
			__( 'What can’t I store?', 'imbakan' ),
			__( 'Anything alive, perishable, flammable or illegal: food, propane tanks, gasoline (drain mowers first), paint thinners, fireworks and firearms ammunition.', 'imbakan' ),
		),
	);
}

/**
 * Phoenix normal daily high by month (°F), NOAA 1991–2020 normals for Phoenix Sky Harbor, rounded,
 * with the storage notes for each month.
 *
 * @return array
 */
function imbakan_arizona_months() {
	return array(
		array(
			'm'    => __( 'Jan', 'imbakan' ),
			'high' => 68,
			'move' => __( 'Any time', 'imbakan' ),
			'note' => __( 'Snowbird season', 'imbakan' ),
		),
		array(
			'm'    => __( 'Feb', 'imbakan' ),
			'high' => 71,
			'move' => __( 'Any time', 'imbakan' ),
			'note' => __( 'Snowbird season', 'imbakan' ),
		),
		array(
			'm'    => __( 'Mar', 'imbakan' ),
			'high' => 78,
			'move' => __( 'Any time', 'imbakan' ),
			'note' => __( 'Snowbird season', 'imbakan' ),
		),
		array(
			'm'    => __( 'Apr', 'imbakan' ),
			'high' => 86,
			'move' => __( 'Before 2 PM', 'imbakan' ),
			'note' => __( 'Snowbirds head north: patio sets, golf carts in', 'imbakan' ),
		),
		array(
			'm'    => __( 'May', 'imbakan' ),
			'high' => 95,
			'move' => __( 'Before 11 AM', 'imbakan' ),
			'note' => __( 'ASU move-out: small units go first', 'imbakan' ),
		),
		array(
			'm'    => __( 'Jun', 'imbakan' ),
			'high' => 104,
			'move' => __( 'Before 9 AM', 'imbakan' ),
			'note' => __( 'Monsoon season starts June 15', 'imbakan' ),
		),
		array(
			'm'    => __( 'Jul', 'imbakan' ),
			'high' => 107,
			'move' => __( 'Before 8 AM', 'imbakan' ),
			'note' => __( 'Hottest month: climate units matter most', 'imbakan' ),
		),
		array(
			'm'    => __( 'Aug', 'imbakan' ),
			'high' => 105,
			'move' => __( 'Before 8 AM', 'imbakan' ),
			'note' => __( 'Monsoon storms and dust', 'imbakan' ),
		),
		array(
			'm'    => __( 'Sep', 'imbakan' ),
			'high' => 100,
			'move' => __( 'Before 9 AM', 'imbakan' ),
			'note' => __( 'Monsoon season ends Sept 30', 'imbakan' ),
		),
		array(
			'm'    => __( 'Oct', 'imbakan' ),
			'high' => 89,
			'move' => __( 'Before 1 PM', 'imbakan' ),
			'note' => __( 'Snowbirds return: units empty out', 'imbakan' ),
		),
		array(
			'm'    => __( 'Nov', 'imbakan' ),
			'high' => 77,
			'move' => __( 'Any time', 'imbakan' ),
			'note' => __( 'Snowbird season', 'imbakan' ),
		),
		array(
			'm'    => __( 'Dec', 'imbakan' ),
			'high' => 66,
			'move' => __( 'Any time', 'imbakan' ),
			'note' => __( 'Snowbird season', 'imbakan' ),
		),
	);
}
