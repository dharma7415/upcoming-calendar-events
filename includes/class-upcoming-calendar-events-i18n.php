<?php

/**
 * Define the internationalization functionality
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @link       https://http://namastetu.local/
 * @since      1.0.0
 *
 * @package    Upcoming_Calendar_Events
 * @subpackage Upcoming_Calendar_Events/includes
 */

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 * @package    Upcoming_Calendar_Events
 * @subpackage Upcoming_Calendar_Events/includes
 * @author     Dharmendra Vishwakarma <abc@gmail.com>
 */
class Upcoming_Calendar_Events_i18n {


	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {

		load_plugin_textdomain(
			'upcoming-calendar-events',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);

	}



}
