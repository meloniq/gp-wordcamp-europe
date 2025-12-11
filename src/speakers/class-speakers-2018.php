<?php
/**
 * Speakers 2018 class.
 *
 * @package Meloniq\GpWordCampEurope
 */

namespace Meloniq\GpWordCampEurope;

/**
 * Speakers 2018 class.
 *
 * This class handles the speakers data for the event.
 */
class Speakers_2018 {

	/**
	 * Get speakers data.
	 *
	 * @return array Array of speakers.
	 */
	public static function get_data(): array {
		$data = array(
			// Friday, June 15th, 2018.
			array(
				'name' => 'Paolo Belcastro',
				'talk' => 'World of WordPress',
			),
			array(
				'name' => 'Adam Silverstein',
				'talk' => 'JavaScript APIs in WordPress',
			),
			array(
				'name' => 'Matías Ventura',
				'talk' => 'Roundtable with the Gutenberg team',
			),
			array(
				'name' => 'Thorsten Frommen',
				'talk' => 'An Introduction to Unit Testing (for WordPress)',
			),
			array(
				'name' => 'Giuseppe Mazzapica',
				'talk' => 'An Introduction to Unit Testing (for WordPress)',
			),
			array(
				'name' => 'Carl Alexander',
				'talk' => 'An Introduction to Unit Testing (for WordPress)',
			),
			array(
				'name' => 'Lara Schenck',
				'talk' => 'Let’s Build a Gutenberg Block',
			),

			array(
				'name' => 'Maja Benke',
				'talk' => 'Accessible Design',
			),
			array(
				'name' => 'Sean Blakeley',
				'talk' => 'When to use the API',
			),
			array(
				'name' => 'Andrea Volpini',
				'talk' => 'Making Websites Talk: the rise of Voice Search and Conversational Interfaces',
			),

			array(
				'name' => 'Miriam Schwab',
				'talk' => 'Content security policies: a whole new way of securing your website that no one knows about',
			),
			array(
				'name' => 'Maura Teal',
				'talk' => 'The Balancing Act of Caching in WordPress',
			),

			array(
				'name' => 'Matt Mullenweg',
				'talk' => 'A Summertime Update – Keynote and Q&A',
			),

			array(
				'name' => 'Christina Varro',
				'talk' => 'Staying Healthy In the Digital Space',
			),
			array(
				'name' => 'Marieke van de Rakt',
				'talk' => 'Improving your internal linking structure',
			),
			array(
				'name' => 'Rian Rietveld',
				'talk' => 'Testing web accessibility for designers, developers and content managers',
			),
			array(
				'name' => 'Sami Keijonen',
				'talk' => 'Testing web accessibility for designers, developers and content managers',
			),
			array(
				'name' => 'Robert Rowley',
				'talk' => 'Making Security Simple for Plugin Developers',
			),
			array(
				'name' => 'Alain Schlesser',
				'talk' => 'Dependency Injection and Design Patterns in Real Life',
			),
			array(
				'name' => 'David Mosterd',
				'talk' => 'Dependency Injection and Design Patterns in Real Life',
			),

			array(
				'name' => 'Laura Nelson',
				'talk' => 'Easing the anxious mind: dealing with anxiety in the workplace',
			),
			array(
				'name' => 'Cate Huston',
				'talk' => 'The State of WordPress Mobile',
			),

			array(
				'name' => 'Mauricio Gelves',
				'talk' => 'Follow these 10 steps to become a freelancer with WordPress',
			),
			array(
				'name' => 'Francesco Canovi',
				'talk' => 'Once upon a time, there was a plugin…',
			),
			array(
				'name' => 'Marco Chiesi',
				'talk' => 'Once upon a time, there was a plugin…',
			),

			array(
				'name' => 'John Maeda',
				'talk' => 'WordPress and Inclusive Design',
			),
			array(
				'name' => 'Felix Arntz',
				'talk' => 'Capability-Driven Development',
			),

			array(
				'name' => 'Joshua Wold',
				'talk' => 'You, yes you, need to sketch!',
			),

			array(
				'name' => 'Morten Rand-Hendriksen',
				'talk' => 'The Ethics of Web Design',
			),
			array(
				'name' => 'Joost de Valk',
				'talk' => 'Technical SEO to grow your WordPress business',
			),

			// Saturday, June 16th, 2018.
			array(
				'name' => 'Davide Casali',
				'talk' => 'Mastering Feedback: You, the Team, the Product',
			),
			array(
				'name' => 'David Needham',
				'talk' => 'Intro to Drupal (for WP folks)',
			),
			array(
				'name' => 'Lucas Prigge',
				'talk' => 'How to measure and improve your page speed',
			),
			array(
				'name' => 'Nathan Kuik',
				'talk' => 'Going with the Flow: Increasing Mindfulness and Flow Experiences to Fight Burnout and Depression',
			),
			array(
				'name' => 'Yvette Sonneveld',
				'talk' => 'Content Planning: How To Beat Writers Block For Now And Forever',
			),

			array(
				'name' => 'Simon Cooke',
				'talk' => 'Origins of Design Inspiration',
			),
			array(
				'name' => 'Christie Chirinos',
				'talk' => 'Financial Forecasting for WordPress Product Businesses',
			),
			array(
				'name' => 'Julien Melissas',
				'talk' => '(Gutenberg) Block Development with React',
			),
			array(
				'name' => 'Zac Gordon',
				'talk' => '(Gutenberg) Block Development with React',
			),
			array(
				'name' => 'Sherry Walling',
				'talk' => 'Mental Health Superpowers: Self-reflection, relaxation, and connection for the productive life',
			),
			array(
				'name' => 'Raffaella Isidori',
				'talk' => 'Brand building (be it business or personal): theory, tools, and best practices',
			),

			array(
				'name' => 'Thierry Muller',
				'talk' => 'Progressive WordPress Themes',
			),
			array(
				'name' => 'Alberto Medina',
				'talk' => 'Progressive WordPress Themes',
			),
			array(
				'name' => 'Michael Selander',
				'talk' => 'Press, Publish, React',
			),
			array(
				'name' => 'Libby Barker',
				'talk' => 'Press, Publish, React',
			),

			array(
				'name' => 'Krešimir Končić',
				'talk' => 'Lifecycle of a WordPress project',
			),

			array(
				'name' => 'Noel Tock',
				'talk' => 'WordPress in 2019',
			),
			array(
				'name' => 'Hajj Flemings',
				'talk' => 'Rebrand Cities: Crushing the Digital Divide One Website at a Time',
			),

			array(
				'name' => 'Tammie Lister',
				'talk' => 'Anatomy of a block: Gutenberg design patterns',
			),
			array(
				'name' => 'Sven Lehnert',
				'talk' => 'How to Create User Generated Content for Your WordPress Website and Business',
			),
			array(
				'name' => 'Heather Burns',
				'talk' => 'Developing for Privacy and Data Protection',
			),
			array(
				'name' => 'Florian Gottschall',
				'talk' => 'Learn why and how to create and use video for your WordPress blog/website',
			),
			array(
				'name' => 'Adrian Roselli',
				'talk' => 'Prototyping Accessibility',
			),

			array(
				'name' => 'Ben Greeley',
				'talk' => 'Taming the WP Options Table',
			),
			array(
				'name' => 'K Adam White',
				'talk' => 'What We Forget to Test',
			),

			array(
				'name' => 'Matías Ventura',
				'talk' => 'Beyond Gutenberg',
			),
			array(
				'name' => 'Nela Dunato',
				'talk' => 'The Human-Centered Brand',
			),

			array(
				'name' => 'Daniel Olson',
				'talk' => 'On-demand dev with Docker and WordPress',
			),

			array(
				'name' => 'Sherry Walling',
				'talk' => 'Going from freelancing to building a team',
			),
			array(
				'name' => 'Karim Marucchi',
				'talk' => 'Going from freelancing to building a team',
			),
			array(
				'name' => 'Aaron Campbell',
				'talk' => 'Succeeding as an Introvert',
			),
		);

		return $data;
	}
}
