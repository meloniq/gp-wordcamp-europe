<?php
/**
 * Speakers 2022 class.
 *
 * @package Meloniq\GpWordCampEurope
 */

namespace Meloniq\GpWordCampEurope;

/**
 * Speakers 2022 class.
 *
 * This class handles the speakers data for the event.
 */
class Speakers_2022 {

	/**
	 * Get speakers data.
	 *
	 * @return array Array of speakers.
	 */
	public static function get_data(): array {
		$data = array(
			// 3 June 2022.
			array(
				'name' => 'Milan Ivanovic',
				'talk' => 'Why we community?',
			),
			array(
				'name' => 'Maja Benke',
				'talk' => 'Accessibility for dyslexia',
			),
			array(
				'name' => 'Nate Finch',
				'talk' => 'Using WordPress as an API (Session Full)',
			),
			array(
				'name' => 'Elisabeth KalivaVitus Schuhwerk',
				'talk' => 'Creating communities with WordPress multisite (Session Full)',
			),
			array(
				'name' => 'Victor Santoyo',
				'talk' => 'Security lessons learned from 2021',
			),
			array(
				'name' => 'Leo Postovoit',
				'talk' => 'The Real Impact of Having Website Performance as a Mindset',
			),
			array(
				'name' => 'Rogier Lankhorst',
				'talk' => 'Protect your Website Visitors with Security Headers (Session Full)',
			),
			array(
				'name' => 'Sean Blakeley',
				'talk' => 'The block pattern revolution',
			),
			array(
				'name' => 'Alain Schlesser',
				'talk' => 'We need to do better (really!)',
			),
			array(
				'name' => 'Marco Berrocal',
				'talk' => 'WP_Query: The power of flexibility (Session Full)',
			),
			array(
				'name' => 'Sofie Couwenbergh',
				'talk' => 'How to create clear briefings for posts that’ll rank (Session Full)',
			),
			array(
				'name' => 'Paul Halfpenny, Imran Sayed, Evan Mullins, Ryan Welcher, Juanma Garrido',
				'talk' => 'Lightning talks',
			),
			array(
				'name' => 'Jonathan Wold',
				'talk' => 'Growing in WordPress through partnerships',
			),
			array(
				'name' => 'Daisy Olsen',
				'talk' => 'Build your first block theme (Session Full)',
			),
			array(
				'name' => 'Alice Orrù',
				'talk' => 'Copy tips for brilliant alt text and accessible writing (Session Full)',
			),
			array(
				'name' => 'Richard Midson',
				'talk' => 'Is podcasting the future of WordPress?',
			),
			array(
				'name' => 'Laura Nelson',
				'talk' => 'Creating a paid newsletter subscription in WordPress',
			),
			array(
				'name' => 'Alexandra Spalato',
				'talk' => 'Build Gatsby WordPress sites with Gatsby WP Themes',
			),
			array(
				'name' => 'Greg Ziolkowski',
				'talk' => 'Level Up Block Building Skills',
			),
			array(
				'name' => 'Vito Peleg',
				'talk' => 'Why does a 5d build become a 4-6w project with clients?',
			),
			array(
				'name' => 'Mike Crantea',
				'talk' => 'Optimization strategies for the Paint Web Vitals (Session Full)',
			),
			array(
				'name' => 'Jonathan de Jong',
				'talk' => 'The what, why & how of code reviews',
			),
			array(
				'name' => 'Devin Walker',
				'talk' => 'Acquisitions in WordPress',
			),
			array(
				'name' => 'Joshua Strebel',
				'talk' => 'Acquisitions in WordPress',
			),
			array(
				'name' => 'Marieke van de Rakt',
				'talk' => 'Acquisitions in WordPress',
			),
			array(
				'name' => 'Shane Pearlman',
				'talk' => 'Acquisitions in WordPress',
			),
			array(
				'name' => 'Taeke Reijenga',
				'talk' => 'Acquisitions in WordPress',
			),
			array(
				'name' => 'Stefano Minoia',
				'talk' => 'Git and GitHub for theme development (Session Full)',
			),

			// 4 June 2022.
			array(
				'name' => 'Vassilena Valchanova',
				'talk' => 'Building data-driven content personas',
			),
			array(
				'name' => 'Paul Bearne',
				'talk' => 'Finding your WordPress lifestyle – insider insights from a veteran coder',
			),
			array(
				'name' => 'Ryan Welcher',
				'talk' => 'Creating a pre-publish checklist for Gutenberg',
			),
			array(
				'name' => 'Micah Wood',
				'talk' => 'Automated Testing Made Easy (Session Full)',
			),
			array(
				'name' => 'Felix Arntz',
				'talk' => 'Enhancing performance in an open-source CMS ecosystem',
			),
			array(
				'name' => 'Vicent Sanchis',
				'talk' => 'What is the next thing about colour contrast?',
			),
			array(
				'name' => 'Maciek Palmowski',
				'talk' => 'Deploying WordPress with confidence using CI/CD',
			),
			array(
				'name' => 'Darren Ethier',
				'talk' => 'The future of commerce in WordPress with Full Site Editing',
			),
			array(
				'name' => 'Laurent Maillard',
				'talk' => 'Agile marketing – how we made our agency a better place',
			),
			array(
				'name' => 'Nev Harris',
				'talk' => 'Secrets to profitably pricing recurring revenue (Session Full)',
			),
			array(
				'name' => 'Dave Lockie',
				'talk' => 'WordPress and web3 trends (disruption, challenges, opportunities)',
			),
			array(
				'name' => 'Piccia Neri',
				'talk' => 'Design for conversions: how to be more profitable by putting people first',
			),
			array(
				'name' => 'Adam Silverstein',
				'talk' => 'Optimize your WordPress (Session Full)',
			),
			array(
				'name' => 'Justin Ahinon',
				'talk' => 'Optimize your WordPress (Session Full)',
			),
			array(
				'name' => 'Juan Pablo Gomez',
				'talk' => 'You get a layout! Everyone gets a layout!',
			),
			array(
				'name' => 'Pablo Postigo',
				'talk' => 'A glimpse into the future of WordPress from a frontend point of view',
			),
			array(
				'name' => 'Ivan Popov',
				'talk' => 'How headless WordPress benefits enterprises?',
			),
			array(
				'name' => 'Milana Cap',
				'talk' => 'WordPress through the terminal',
			),
			array(
				'name' => 'Rodolfo Melogli',
				'talk' => 'Let’s build (and sell) an online course (Session Full)',
			),
			array(
				'name' => 'Tammie Lister',
				'talk' => 'Growing the WordPress design system',
			),
			array(
				'name' => 'Simon Kraft',
				'talk' => 'Building a Sustainable Community through Meetups',
			),
			array(
				'name' => 'Flavia Bernárdez',
				'talk' => 'Building a Sustainable Community through Meetups',
			),
			array(
				'name' => 'Ronald Gijsel',
				'talk' => 'Building a Sustainable Community through Meetups',
			),
			array(
				'name' => 'Erika Ellacott',
				'talk' => 'Building a Sustainable Community through Meetups',
			),
			array(
				'name' => 'Ana Garcia López',
				'talk' => 'Building a Sustainable Community through Meetups',
			),
			array(
				'name' => 'Laura Sacco',
				'talk' => 'Building a Sustainable Community through Meetups',
			),
			array(
				'name' => 'Matias Ventura',
				'talk' => 'In Conversation: Matt, Matias and Josepha',
			),
			array(
				'name' => 'Matt Mullenweg',
				'talk' => 'In Conversation: Matt, Matias and Josepha',
			),
			array(
				'name' => 'Josepha Haden Chomphosy',
				'talk' => 'In Conversation: Matt, Matias and Josepha',
			),
		);

		return $data;
	}
}
