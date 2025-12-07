<?php
/**
 * Plugin Name:       GP WordCamp Europe
 * Plugin URI:        https://blog.meloniq.net/gp-wordcamp-europe/
 *
 * Description:       Learn something new about WordCamp Europe each time you visit the admin area.
 * Tags:              wordcamp, europe
 *
 * Requires at least: 4.9
 * Requires PHP:      7.4
 * Version:           1.0
 *
 * Author:            MELONIQ.NET
 * Author URI:        https://meloniq.net/
 *
 * License:           GPLv2
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.html
 *
 * Text Domain:       gp-wordcamp-europe
 *
 * Requires Plugins:  glotpress
 *
 * @package Meloniq\GpWordCampEurope
 */

namespace Meloniq\GpWordCampEurope;

// If this file is accessed directly, then abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

define( 'GPWCEU_TD', 'gp-wordcamp-europe' );


/**
 * GP Init Setup.
 *
 * @return void
 */
function gp_init() {
	global $gpwceu_conference;

	require_once __DIR__ . '/src/class-facts.php';
	require_once __DIR__ . '/src/class-editions.php';

	$gpwceu_conference['facts'] = new Facts();
}
add_action( 'gp_init', 'Meloniq\GpWordCampEurope\gp_init' );
