<?php
/**
 * Speakers 2015 class.
 *
 * @package Meloniq\GpWordCampEurope
 */

namespace Meloniq\GpWordCampEurope;

/**
 * Speakers 2015 class.
 *
 * This class handles the speakers data for the event.
 */
class Speakers_2015 {

	/**
	 * Get speakers data.
	 *
	 * @return array Array of speakers.
	 */
	public static function get_data(): array {
		$data = array(
			// Friday, June 26th, 2015.
			array(
				'name' => 'Zé Fontainhas',
				'talk' => 'How WordCamp Europe Came to Be',
			),
			array(
				'name' => 'Rian Rietveld',
				'talk' => 'The Accessibility-Ready Tag for Your Theme: Why and How',
			),
			array(
				'name' => 'Adrian Zumbrunnen',
				'talk' => 'WYSIWTF',
			),
			array(
				'name' => 'Pascal Birchler',
				'talk' => 'Centralizing WordPress Professionals',
			),
			array(
				'name' => 'Bryce Adams',
				'talk' => 'How I Built a WordPress-powered SaaS in 3 Days',
			),
			array(
				'name' => 'Yoav Farhi',
				'talk' => 'Localization: Beyond Translation',
			),
			array(
				'name' => 'Mika Epstein',
				'talk' => 'The PHP 7 Story / Working With Hosting Companies',
			),
			array(
				'name' => 'Nikolay Bachiyski',
				'talk' => 'A Few WordPress Security Principles',
			),
			array(
				'name' => 'Drew Jaynes',
				'talk' => 'Setting Up WordPress: A NUX Case Study',
			),
			array(
				'name' => 'Jenny Wong',
				'talk' => 'Bridging Communities',
			),
			array(
				'name' => 'Tenko Nikolov',
				'talk' => 'The Next Big Thing in the Cloud: Containerize your WordPress',
			),
			array(
				'name' => 'Mark Jaquith',
				'talk' => 'Ethics and WordPress Development',
			),
			array(
				'name' => 'Jordi Cabot',
				'talk' => 'Looking at WordPress through the eyes of a Software Researcher',
			),
			array(
				'name' => 'Aki Björklund',
				'talk' => 'The Evolution of WordPress Software Development',
			),
			array(
				'name' => 'Ella Iseulde Van Dorpe',
				'talk' => 'Just Write',
			),
			array(
				'name' => 'Aaron Jorbin',
				'talk' => 'The Future of WordPress Build Tools',
			),
			array(
				'name' => 'Heather Burns',
				'talk' => 'European Web Law Developments: What You Need to Know',
			),
			array(
				'name' => 'Helen Hou-Sandí',
				'talk' => 'Developing for Capabilities',
			),
			array(
				'name' => 'Xavier Borderie',
				'talk' => 'Running Your WordPress Community: Where and How Global & Local Mix',
			),

			// Saturday, June 27th, 2015.
			array(
				'name' => 'Ryan McCue',
				'talk' => 'The WordPress REST API',
			),
			array(
				'name' => 'Thijs de Valk',
				'talk' => 'Your Customers are Actual People',
			),
			array(
				'name' => 'Jack Lenox',
				'talk' => 'Theming, React and the REST API',
			),
			array(
				'name' => 'Becs Rivett',
				'talk' => 'Wow with WordPress & Email Marketing',
			),
			array(
				'name' => 'Anders Jensen-Urstad',
				'talk' => 'Building Privacy-Friendly Websites',
			),
			array(
				'name' => 'Amelia Andersdotter',
				'talk' => 'Building Privacy-Friendly Websites',
			),
			array(
				'name' => 'Franz Vitulli',
				'talk' => 'How not to give appalling user support',
			),
			array(
				'name' => 'Joan Boluda',
				'talk' => 'On Internationalization: Plugin documentation and support for the whole world',
			),
			array(
				'name' => 'Ilona Filipi',
				'talk' => 'Our Winning Formula For Working With and Retaining Large Clients',
			),
			array(
				'name' => 'Jeni Tennison',
				'talk' => 'How Much Should You Share Your Data?',
			),
			array(
				'name' => 'Karin Christen',
				'talk' => 'How to Run a WordPress Business While Travelling the World',
			),
			array(
				'name' => 'Tammie Lister',
				'talk' => 'Mighty Morphing Design',
			),
			array(
				'name' => 'Adam Silverstein',
				'talk' => 'Put a Little Backbone in Your WordPress!',
			),
			array(
				'name' => 'Silvan Hagen',
				'talk' => 'A UX Design Process for Building an Open Source Plugin',
			),
			array(
				'name' => 'Tony Kovanen',
				'talk' => 'Making WordPress Real-time',
			),
			array(
				'name' => 'Mark Forrester',
				'talk' => 'From Commercial Themes to the Fastest Growing Ecommerce Platform Online',
			),
			array(
				'name' => 'Jan Thiel',
				'talk' => 'The missing Link – Empowering WordPress with HTTPS',
			),
			array(
				'name' => 'Eric Mann',
				'talk' => 'Sandboxing your Development Environment with Vagrant',
			),
			array(
				'name' => 'Daniel Pataki',
				'talk' => 'Prototyping with WordPress',
			),
			array(
				'name' => 'Tom Willmot',
				'talk' => 'Distributed, Open Source, Happiness',
			),
			array(
				'name' => 'David Aguilera',
				'talk' => 'From Good to Great: Functional and Acceptance Testing in WordPress',
			),
			array(
				'name' => 'Karim Marucchi',
				'talk' => 'Tales of Acquisitive Growth & the Lessons I’ve Learned',
			),
			array(
				'name' => 'Juliette Reinders Folmer',
				'talk' => 'DiversITy Matters',
			),
			array(
				'name' => 'Wouter Groenewold',
				'talk' => 'DiversITy Matters',
			),

			// Contributor Day — Sunday, June 28th, 2015.
			array(
				'name' => 'Mike Schroder',
				'talk' => 'Setting Up Your Development Environment',
			),
			array(
				'name' => 'Tammie Lister',
				'talk' => 'Becoming a Theme Reviewer',
			),
			array(
				'name' => 'John Blackbourn',
				'talk' => 'Working with Trac',
			),
			array(
				'name' => 'Siobhan McKeown',
				'talk' => 'Q&A: Organising a WordCamp',
			),
			array(
				'name' => 'John Blackbourn',
				'talk' => 'An Introduction to Internationalisation',
			),
			array(
				'name' => 'Luca Sartoni',
				'talk' => 'Speaking at a WordCamp',
			),
			array(
				'name' => 'Taco Verdonschot',
				'talk' => 'Translating WordPress',
			),
			array(
				'name' => 'Joe Hoyle',
				'talk' => 'Working on the REST API',
			),
			array(
				'name' => 'Rian Rietveld',
				'talk' => 'How to test your website, theme or plugin for accessibility',
			),
			array(
				'name' => 'Marko Heijnen',
				'talk' => 'Contributing to GlotPress',
			),
			array(
				'name' => 'Drew Jaynes',
				'talk' => 'Writing Docs: Handbooks, Examples, Inline Docs, oh my!',
			),
			array(
				'name' => 'Dominik Schilling',
				'talk' => 'Q&A: Taking Part in the Meta Team',
			),
			array(
				'name' => 'Rarst',
				'talk' => 'Q&A: Taking Part in the Meta Team',
			),
			array(
				'name' => 'Sergey Biryukov',
				'talk' => 'Q&A: Taking Part in the Meta Team',
			),
		);

		return $data;
	}
}
