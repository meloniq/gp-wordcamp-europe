<?php
/**
 * Editions class.
 *
 * @package Meloniq\GpWordCampEurope
 */

namespace Meloniq\GpWordCampEurope;

/**
 * Editions class.
 *
 * This class handles the editions data for the event.
 */
class Editions {

	/**
	 * Get editions data.
	 *
	 * @see https://europe.wordcamp.org/
	 *
	 * @return array Array of editions.
	 */
	public static function get_data() {
		$data = array(
			'2013' => array(
				'date'     => '2013-10-05/07',
				'location' => 'Leiden, The Netherlands',
				'website'  => 'https://europe.wordcamp.org/2013/',
			),
			'2014' => array(
				'date'     => '2014-09-27/29',
				'location' => 'Sofia, Bulgaria',
				'website'  => 'https://europe.wordcamp.org/2014/',
			),
			'2015' => array(
				'date'     => '2015-06-26/28',
				'location' => 'Seville, Spain',
				'website'  => 'https://europe.wordcamp.org/2015/',
			),
			'2016' => array(
				'date'     => '2016-06-24/26',
				'location' => 'Vienna, Austria',
				'website'  => 'https://europe.wordcamp.org/2016/',
			),
			'2017' => array(
				'date'     => '2017-06-15/17',
				'location' => 'Paris, France',
				'website'  => 'https://europe.wordcamp.org/2017/',
			),
			'2018' => array(
				'date'     => '2018-06-14/16',
				'location' => 'Belgrade, Serbia',
				'website'  => 'https://europe.wordcamp.org/2018/',
			),
			'2019' => array(
				'date'     => '2019-06-20/22',
				'location' => 'Berlin, Germany',
				'website'  => 'https://europe.wordcamp.org/2019/',
			),
			'2020' => array(
				'date'     => '2020-06-04/06',
				'location' => 'Online',
				'website'  => 'https://europe.wordcamp.org/2020/',
			),
			'2021' => array(
				'date'     => '2021-06-07/09',
				'location' => 'Online',
				'website'  => 'https://europe.wordcamp.org/2021/',
			),
			'2022' => array(
				'date'     => '2022-06-02/04',
				'location' => 'Porto, Portugal',
				'website'  => 'https://europe.wordcamp.org/2022/',
			),
			'2023' => array(
				'date'     => '2023-06-08/10',
				'location' => 'Athens, Greece',
				'website'  => 'https://europe.wordcamp.org/2023/',
			),
			'2024' => array(
				'date'     => '2024-06-13/15',
				'location' => 'Torino, Italy',
				'website'  => 'https://europe.wordcamp.org/2024/',
			),
			'2025' => array(
				'date'     => '2025-06-05/07',
				'location' => 'Basel, Switzerland',
				'website'  => 'https://europe.wordcamp.org/2025/',
			),
			'2026' => array(
				'date'     => '2026-06-04/06',
				'location' => 'Kraków, Poland',
				'website'  => 'https://europe.wordcamp.org/2026/',
			),
		);

		return $data;
	}
}
