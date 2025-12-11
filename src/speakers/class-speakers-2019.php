<?php
/**
 * Speakers 2019 class.
 *
 * @package Meloniq\GpWordCampEurope
 */

namespace Meloniq\GpWordCampEurope;

/**
 * Speakers 2019 class.
 *
 * This class handles the speakers data for the event.
 */
class Speakers_2019 {

	/**
	 * Get speakers data.
	 *
	 * @return array Array of speakers.
	 */
	public static function get_data(): array {
		$data = array(
			// Friday 21 June, 2019.
			array(
				'name' => 'Jenny Beaumont',
				'talk' => 'Doing it wrong',
			),
			array(
				'name' => 'Charles Johnston',
				'talk' => 'WordPress for non-profits: Website best practices, collecting donations, increasing exposure online',
			),
			array(
				'name' => 'Maura Teal',
				'talk' => 'Develop with Docker: Containers for everyone',
			),
			array(
				'name' => 'Vassilena Valchanova',
				'talk' => 'The big, bad content planning workshop',
			),
			array(
				'name' => 'Micah Wood',
				'talk' => 'REST API',
			),
			array(
				'name' => 'Izabela Mrochen',
				'talk' => 'Design your WordPress website to be accessible and usable – WCAG standards',
			),

			array(
				'name' => 'Francesca Marano',
				'talk' => 'The art of networking',
			),
			array(
				'name' => 'Omar Reiss',
				'talk' => 'The promise of structured data and blocks',
			),
			array(
				'name' => 'John Jacoby',
				'talk' => 'Advanced database management for plugins',
			),

			array(
				'name' => 'Josepha Haden',
				'talk' => 'Change your socks, change your mind: A no-fuss primer on change management',
			),
			array(
				'name' => 'Torsten Landsiedel',
				'talk' => 'Special characters and where to find them',
			),
			array(
				'name' => 'Juliette Reinders Folmer',
				'talk' => 'For the love of code: Modernising WordPress, plugins, and themes',
			),

			array(
				'name' => 'Matt Mullenweg',
				'talk' => 'Matt on WordPress',
			),

			array(
				'name' => 'Rahul Bansal',
				'talk' => 'The art of pricing',
			),
			array(
				'name' => 'Ana Cirujano',
				'talk' => 'Variable fonts: The future of web design',
			),
			array(
				'name' => 'Simon Cooke',
				'talk' => 'How fast-growing agencies win business',
			),
			array(
				'name' => 'Viola Eva',
				'talk' => 'SEO for content marketing',
			),
			array(
				'name' => 'Dennis Hodges',
				'talk' => 'Pause. Think. Create.',
			),
			array(
				'name' => 'George Gkouvousis',
				'talk' => 'Deploying a WordPress web server in minutes',
			),

			array(
				'name' => 'Rob Hope',
				'talk' => 'Understanding what makes a website landing page convert',
			),
			array(
				'name' => 'Michele Mizejewski',
				'talk' => 'Gutenberg and page builder plugins: Two great tastes that taste great together',
			),
			array(
				'name' => 'Nevena Tomovic',
				'talk' => 'Renaissance jobs in WordPress: Skills you need to survive the 21st-century career',
			),

			array(
				'name' => 'Joe McGill',
				'talk' => 'Semantic content in a block editing world',
			),
			array(
				'name' => 'Mel Choyce',
				'talk' => 'Designing your first Gutenberg block',
			),
			array(
				'name' => 'Monique Dubbelman',
				'talk' => '100 Days of What? Why you should learn how to code, even though you don’t fancy a coding career',
			),

			array(
				'name' => 'Aleyda Solís',
				'talk' => 'Growing your WordPress site organic search traffic in a mobile-first world',
			),
			array(
				'name' => 'Maja Benke',
				'talk' => 'Accessible content',
			),
			array(
				'name' => '—',
				'talk' => 'Panel: User onboarding and retention. What can we learn from site builders?',
			),
			array(
				'name' => 'Michiel Heijmans',
				'talk' => 'Live website reviews',
			),
			array(
				'name' => 'Radost Dacheva',
				'talk' => 'Business planning: If you fail to plan, you plan to fail',
			),
			array(
				'name' => 'Elio Rivero',
				'talk' => 'Creating a Gutenberg block',
			),

			// WP Cafe – Friday.
			array(
				'name' => 'Robert Jacobi',
				'talk' => 'Advanced SEO thoughts',
			),
			array(
				'name' => 'Morten Rand-Hendriksen',
				'talk' => 'Who are the deciders? A governance conversation',
			),
			array(
				'name' => 'Afsana Multani',
				'talk' => 'It is never too late to find the right career path',
			),
			array(
				'name' => 'Norbert Mayer-Wittmann',
				'talk' => 'Linking together the WordPress Community',
			),
			array(
				'name' => 'Alessandro Kaounas',
				'talk' => 'Moving to WordPress: Evolving businesses into successful stories',
			),
			array(
				'name' => 'Mike Demo',
				'talk' => 'Investing in the WordPress Community',
			),

			// Saturday 22 June, 2019.
			array(
				'name' => 'Jack Lenox',
				'talk' => 'How better performing websites can help save the planet',
			),
			array(
				'name' => 'Valentina Thörner',
				'talk' => 'Customer support: Turning your nightmare into a growth engine',
			),
			array(
				'name' => 'Sami Keijonen',
				'talk' => 'Maintainable CSS architecture in the Gutenberg era',
			),
			array(
				'name' => 'Jesse van de Hulsbeek',
				'talk' => 'SEO copywriting',
			),
			array(
				'name' => 'Sabrina Zeidan',
				'talk' => 'How to build a lean SaaS startup with WordPress Multisite',
			),
			array(
				'name' => 'Annelieke van den Berg',
				'talk' => 'How to create a UTM tag protocol',
			),

			array(
				'name' => 'Brian Teeman',
				'talk' => 'The power of free',
			),
			array(
				'name' => 'Judith Schröer',
				'talk' => 'Get things done! 7 Tips to save time',
			),
			array(
				'name' => 'Felix Arntz',
				'talk' => 'Leveraging the power of custom elements in Gutenberg',
			),

			array(
				'name' => 'Kåre Steffensen',
				'talk' => 'How Gutenberg changed the way we sell WordPress sites',
			),
			array(
				'name' => 'Shane Pearlman',
				'talk' => 'Catch the big fish',
			),
			array(
				'name' => 'David Needham',
				'talk' => 'Find that bug you made months ago with Git Bisect',
			),
			array(
				'name' => 'Marcel Bootsman',
				'talk' => 'Why I walked more than 700km to Berlin, and survived',
			),
			array(
				'name' => 'Ronnie Burt',
				'talk' => 'Democratising education',
			),
			array(
				'name' => 'Vladimír Smitka',
				'talk' => 'WordPress through the bad guys’ glasses',
			),

			array(
				'name' => 'Pascal Birchler',
				'talk' => 'On multilingual WordPress sites',
			),
			array(
				'name' => 'Fernando Tellado',
				'talk' => 'Copywriting tricks, techniques, and CTAs for bloggers and marketers to improve conversion rates',
			),
			array(
				'name' => 'Tom Nowell',
				'talk' => 'Using blocks outside the editor',
			),

			array(
				'name' => 'Dee Teal',
				'talk' => 'Working a world apart: Navigating remote working professional relationships',
			),
			array(
				'name' => 'Yvette Sonneveld',
				'talk' => 'Reduce, reuse, and recycle – 7 ways to repurpose content and maximise your efforts',
			),
			array(
				'name' => '—',
				'talk' => 'Panel: Growing beyond Gutenberg. From block-based editing to site administration',
			),
			array(
				'name' => 'Karin Christen',
				'talk' => 'Do it yourself: The user testing toolbox',
			),
			array(
				'name' => 'Andrew Taylor',
				'talk' => 'Automating your QA with visual regression testing',
			),
			array(
				'name' => 'Jonathan Bossenger',
				'talk' => 'Travelling the web on the WordPress HTTP API',
			),

			array(
				'name' => 'Jesse van de Hulsbeek',
				'talk' => 'How to engage your online audience: Lessons from the field of education',
			),
			array(
				'name' => 'Marieke van de Rakt',
				'talk' => 'How to engage your online audience: Lessons from the field of education',
			),
			array(
				'name' => 'Daniel Kanchev',
				'talk' => 'More aim, less blame: How to use postmortems to turn failures into something valuable for your team',
			),
			array(
				'name' => 'Ines van Essen',
				'talk' => 'Bringing people to WordCamps',
			),

			array(
				'name' => 'Sebastiaan van der Lans',
				'talk' => 'From WordPress to blockchain: The future is 100% open source',
			),
			array(
				'name' => 'Kevin Stover',
				'talk' => 'What got you here won’t get you there – moving from developer to WordPress business owner',
			),
			array(
				'name' => 'Mark Uraine',
				'talk' => 'Designing in the open, remotely',
			),

			// WP Cafe – Saturday.
			array(
				'name' => 'Robert Jacobi',
				'talk' => 'Sell WordPress without talking WordPress',
			),
			array(
				'name' => 'Alex Bordei',
				'talk' => 'Sharing is caring session: Development tools, tips & tricks',
			),
			array(
				'name' => 'Aslam Multani',
				'talk' => 'Why you should go to a silent meditation retreat',
			),
			array(
				'name' => 'Heather Burns',
				'talk' => 'Core-Privacy',
			),
			array(
				'name' => 'Morten Rand-Hendriksen',
				'talk' => 'Representing WordPress in the political arena',
			),
			array(
				'name' => 'Pascal Birchler',
				'talk' => 'Progressive WordPress',
			),

		);

		return $data;
	}
}
