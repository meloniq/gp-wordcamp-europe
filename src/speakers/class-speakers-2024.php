<?php
/**
 * Speakers 2024 class.
 *
 * @package Meloniq\GpWordCampEurope
 */

namespace Meloniq\GpWordCampEurope;

/**
 * Speakers 2024 class.
 *
 * This class handles the speakers data for the event.
 */
class Speakers_2024 {

	/**
	 * Get speakers data.
	 *
	 * @return array Array of speakers.
	 */
	public static function get_data(): array {
		$data = array(
			// Day 1 - June 14, 2024.
			array(
				'name' => 'Joost de Valk',
				'talk' => 'Keynote: Sustainable open source is the future',
			),
			array(
				'name' => 'Juliette Reinders Folmer',
				'talk' => 'Keynote: Sustainable open source is the future',
			),
			array(
				'name' => 'Adam Zieliński',
				'talk' => 'WordPress Playground – use WordPress without a server',
			),
			array(
				'name' => 'Michał Czapliński',
				'talk' => 'Interactivity API: the new standard way to build modern WordPress frontends',
			),
			array(
				'name' => 'Jessica Lyschik',
				'talk' => 'Twenty Twenty-Four: Pushing Default Themes Forward',
			),
			array(
				'name' => 'Montserrat Cano',
				'talk' => 'SEO and Development. How to Avoid Friction',
			),
			array(
				'name' => 'Benjamin Evans',
				'talk' => 'Introducing Learning Pathways on a brand new Learn.WordPress.org',
			),
			array(
				'name' => 'Francisco Torres',
				'talk' => 'WordPress.org plugin repository, a year in review',
			),
			array(
				'name' => 'Tammie Lister',
				'talk' => 'The art of product',
			),
			array(
				'name' => 'Erika Gili',
				'talk' => 'Legacy to Block: an indepth look at migrating a legacy website to Gutenberg',
			),
			array(
				'name' => 'Luis Rosales',
				'talk' => 'Legacy to Block: an indepth look at migrating a legacy website to Gutenberg',
			),
			array(
				'name' => 'Isaline Muelhauser',
				'talk' => 'SEO WooCommerce: let’s get that traffic, a B2B use case',
			),
			array(
				'name' => 'Elena Panciera',
				'talk' => 'Digital and linguistic accessibility techniques and strategies for deaf people',
			),
			array(
				'name' => 'Chiara Pennetta',
				'talk' => 'Digital and linguistic accessibility techniques and strategies for deaf people',
			),
			array(
				'name' => 'Tom Rhodes',
				'talk' => 'Replacing Regular Expressions with WordPress’ new tag manipulation APIs',
			),
			array(
				'name' => 'Tina Reis',
				'talk' => 'How to relaunch a website without ruining SEO',
			),
			array(
				'name' => 'Bernie Reiter',
				'talk' => 'Block Hooks: A New API to Extend Block Themes',
			),
			array(
				'name' => 'Travis Lima',
				'talk' => 'Boosting Conversions: 10 Tried & Tested Tactics to Turn Visitors into Customers',
			),
			array(
				'name' => 'Torsten Landsiedel',
				'talk' => 'Nobody loves the native search',
			),
			array(
				'name' => 'Lidia Infante',
				'talk' => 'Outsmart, Outrank: SEO Gap Analysis Unveiled',
			),
			array(
				'name' => 'Pekka Kortelainen',
				'talk' => 'The power is nothing without controls – let Linux tools and WP-CLI do the work for you',
			),
			array(
				'name' => 'Katie Keith',
				'talk' => 'We spoke with over 50 different WordPress product owners. Here’s what we learned.',
			),
			array(
				'name' => 'Matt Cromwell',
				'talk' => 'We spoke with over 50 different WordPress product owners. Here’s what we learned.',
			),
			array(
				'name' => 'Rian Rietveld',
				'talk' => 'The European Accessibility Act explained',
			),
			array(
				'name' => 'Jamie Marsland',
				'talk' => 'Gutenberg Speed Build Challenge: A Web Design Duel!',
			),

			// Day 2 - June 15, 2024.
			array(
				'name' => 'Abraham Waita',
				'talk' => 'Diverse and sustainable future: How high school teachers in Uganda are nurturing a young WordPress community',
			),
			array(
				'name' => 'Vraja Das',
				'talk' => 'The Power of WordPress Testing and Automation: Test Types and When to Use Them',
			),
			array(
				'name' => 'Stefano Minoia',
				'talk' => 'Accessible Presentations for WordCamps and Meetups',
			),
			array(
				'name' => 'Eneko Garrido',
				'talk' => 'How the WordPress community changed my life',
			),
			array(
				'name' => 'Jamie Marsland',
				'talk' => 'Mastering WordPress Block Themes: 3 Key Principles for Beginners',
			),
			array(
				'name' => 'Bjarne Oldrup',
				'talk' => 'Practical Techniques for Sustainable Web Development with WordPress',
			),
			array(
				'name' => 'Siobhan McKeown',
				'talk' => 'Fixing the ladder: getting more women into leadership at WordPress businesses',
			),
			array(
				'name' => 'Dee Teal',
				'talk' => 'Fixing the ladder: getting more women into leadership at WordPress businesses',
			),
			array(
				'name' => 'Magdalena Paciorek',
				'talk' => 'Building custom post types with blocks',
			),
			array(
				'name' => 'Fernando Tellado',
				'talk' => 'Re-Humanizing the Web',
			),
			array(
				'name' => 'Matthias Held',
				'talk' => 'Think like a hacker: Attack your WordPress',
			),
			array(
				'name' => 'Marieke Van De Rakt',
				'talk' => 'Pivoting Procrastination towards Progress',
			),
			array(
				'name' => 'David Cuesta',
				'talk' => 'How to easy start a WordPress Meetup Group, focusing in Networking',
			),
			array(
				'name' => 'Anina Egger',
				'talk' => 'Navigating AI-Generated Images in Business: A 10-Minute Insight',
			),
			array(
				'name' => 'Irene Strikkers',
				'talk' => 'How to leverage Analytics data to find out where you lose potential customers',
			),
			array(
				'name' => 'Hilda Ramirez',
				'talk' => 'WordPress as an empowerment tool for young activists',
			),
			array(
				'name' => 'Carola Speri',
				'talk' => 'Practical Guide to Web Design: Applying Visual Communication Rules in the Era of user-friendly builders',
			),
			array(
				'name' => 'Ioanna Aravani',
				'talk' => 'Please leave a gap. The importance of White Space in Web design.',
			),
			array(
				'name' => 'Paweł Janus',
				'talk' => 'Project management as competitive edge',
			),
			array(
				'name' => 'Carlo Piana',
				'talk' => 'How Open Source Is Key To WordPress’ Success',
			),
			array(
				'name' => 'Matt Mullenweg',
				'talk' => 'WordPress Project Summer UpdateFavorite session: WordPress Project Summer Update',
			),
		);

		return $data;
	}
}
