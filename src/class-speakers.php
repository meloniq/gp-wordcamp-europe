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
	public static function get_data(): array {
		self::include_classes();

		$speakers_by_years = self::get_data_grouped();
		$data              = array();

		foreach ( $speakers_by_years as $year => $speakers ) {
			$data = array_merge( $data, $speakers );
		}

		return $data;
	}

	/**
	 * Get speakers by year.
	 *
	 * @param int $year Year of the event.
	 *
	 * @return array Array of speakers for the given year.
	 */
	public static function get_data_by_year( int $year ): array {
		$data = self::get_data_grouped();

		if ( isset( $data[ (string) $year ] ) ) {
			return $data[ (string) $year ];
		}

		return array();
	}

	/**
	 * Get speakers grouped by year.
	 *
	 * @return array Array of speakers grouped by year.
	 */
	public static function get_data_grouped(): array {
		$data = array(
			'2025' => Speakers_2025::get_data(),
			'2024' => Speakers_2024::get_data(),
			'2023' => Speakers_2023::get_data(),
			'2022' => Speakers_2022::get_data(),
			'2021' => Speakers_2021::get_data(),
			'2020' => Speakers_2020::get_data(),
			'2019' => Speakers_2019::get_data(),
			'2018' => Speakers_2018::get_data(),
			'2017' => Speakers_2017::get_data(),
			'2016' => Speakers_2016::get_data(),
			'2015' => Speakers_2015::get_data(),
			'2014' => Speakers_2014::get_data(),
			'2013' => Speakers_2013::get_data(),
		);

		return $data;
	}

	/**
	 * Get quantity of speakers by year.
	 *
	 * @param int $year Year of the event.
	 *
	 * @return int Quantity of speakers for the given year.
	 */
	public static function get_speakers_quantity_by_year( int $year ): int {
		$data = self::get_data_by_year( $year );

		$speakers = array();
		foreach ( $data as $speaker ) {
			// Use speaker name as key to avoid duplicates.
			$speakers[ $speaker['name'] ] = $speaker['name'];
		}

		return count( $speakers );
	}

	/**
	 * Get total quantity of speakers.
	 *
	 * @return int Total quantity of speakers.
	 */
	public static function get_speakers_total_quantity(): int {
		$data = self::get_data();

		$speakers = array();
		foreach ( $data as $speaker ) {
			// Use speaker name as key to avoid duplicates.
			$speakers[ $speaker['name'] ] = $speaker['name'];
		}

		return count( $speakers );
	}

	/**
	 * Get quantity of talks by year.
	 *
	 * @param int $year Year of the event.
	 *
	 * @return int Quantity of talks for the given year.
	 */
	public static function get_talks_quantity_by_year( int $year ): int {
		$data = self::get_data_by_year( $year );

		$talks = array();
		foreach ( $data as $speaker ) {
			// Use talk title as key to avoid duplicates.
			$talks[ $speaker['talk'] ] = $speaker['talk'];
		}

		return count( $talks );
	}

	/**
	 * Get total quantity of talks.
	 *
	 * @return int Total quantity of talks.
	 */
	public static function get_talks_total_quantity(): int {
		$data = self::get_data();

		$talks = array();
		foreach ( $data as $speaker ) {
			// Use talk title as key to avoid duplicates.
			$talks[ $speaker['talk'] ] = $speaker['talk'];
		}

		return count( $talks );
	}

	/**
	 * Include speaker classes.
	 *
	 * @return void
	 */
	public static function include_classes(): void {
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
	}
}
