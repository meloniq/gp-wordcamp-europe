<?php
/**
 * Speakers class.
 *
 * @package Meloniq\GpWordCampEurope
 */

namespace Meloniq\GpWordCampEurope;

/**
 * Speakers class.
 *
 * This class handles the speakers data for the event.
 */
class Speakers {

	/**
	 * Get speakers data.
	 *
	 * @return array Array of speakers.
	 */
	public static function get_data() {
		require_once __DIR__ . '/speakers/class-speakers-2013.php';
		require_once __DIR__ . '/speakers/class-speakers-2014.php';
		require_once __DIR__ . '/speakers/class-speakers-2015.php';
		require_once __DIR__ . '/speakers/class-speakers-2016.php';
		require_once __DIR__ . '/speakers/class-speakers-2017.php';
		require_once __DIR__ . '/speakers/class-speakers-2018.php';
		require_once __DIR__ . '/speakers/class-speakers-2019.php';
		require_once __DIR__ . '/speakers/class-speakers-2020.php';
		require_once __DIR__ . '/speakers/class-speakers-2021.php';
		require_once __DIR__ . '/speakers/class-speakers-2022.php';
		require_once __DIR__ . '/speakers/class-speakers-2023.php';
		require_once __DIR__ . '/speakers/class-speakers-2024.php';
		require_once __DIR__ . '/speakers/class-speakers-2025.php';

		$data = array_merge(
			Speakers_2025::get_data(),
			Speakers_2024::get_data(),
			Speakers_2023::get_data(),
			Speakers_2022::get_data(),
			Speakers_2021::get_data(),
			Speakers_2020::get_data(),
			Speakers_2019::get_data(),
			Speakers_2018::get_data(),
			Speakers_2017::get_data(),
			Speakers_2016::get_data(),
			Speakers_2015::get_data(),
			Speakers_2014::get_data(),
			Speakers_2013::get_data(),
		);

		return $data;
	}
}
