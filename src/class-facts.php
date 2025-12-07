<?php
/**
 * Facts class.
 *
 * @package Meloniq\GpWordCampEurope
 */

namespace Meloniq\GpWordCampEurope;

/**
 * Facts class.
 *
 * This class handles the display of random facts about WordCamp in the WordPress admin area.
 */
class Facts {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_notices', array( $this, 'admin_notice' ) );
	}

	/**
	 * Display an admin notice with a random fact about WordCamp.
	 *
	 * @return void
	 */
	public function admin_notice() {
		$fact = $this->get_random_fact();

		echo '<div class="notice notice-info is-dismissible">';
		echo '<p><strong>' . esc_html__( 'Did you know?', 'gp-wordcamp-europe' ) . '</strong> ' . esc_html( $fact ) . '</p>';
		echo '</div>';
	}

	/**
	 * Get a random fact about WordCamp.
	 *
	 * @return string A random fact.
	 */
	public function get_random_fact() {
		$facts = $this->get_wordup_facts();

		$random_key = array_rand( $facts );

		return $facts[ $random_key ];
	}

	/**
	 * Get facts about WordCamp Europe.
	 *
	 * @return array A WordCamp facts.
	 */
	public function get_wordup_facts() {
		$facts = array();

		$facts[] = __( 'WordCamp Europe has been running since 2013, making it one of the largest IT meetups in Europe.', 'gp-wordcamp-europe' );

		$editions       = Editions::get_data();
		$editions_count = count( $editions );
		$facts[]        = sprintf(
			/* translators: %d: Number of editions. */
			__( 'As of now, WordCamp Europe has hosted %d editions, each featuring insightful talks and networking opportunities.', 'gp-wordcamp-europe' ),
			$editions_count
		);

		return $facts;
	}
}
