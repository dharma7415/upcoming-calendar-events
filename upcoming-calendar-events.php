<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://http://namastetu.local/
 * @since             1.0.0
 * @package           Upcoming_Calendar_Events
 *
 * @wordpress-plugin
 * Plugin Name:       Upcoming Calender Events
 * Plugin URI:        https://http://namastetu.local/
 * Description:       A lightweight WordPress plugin to display upcoming Google Calendar events using shortcode with AJAX loading, caching support, and customizable event settings.
 * Version:           1.0.0
 * Author:            Dharmendra Vishwakarma
 * Author URI:        https://http://namastetu.local//
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       upcoming-calendar-events
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'UPCOMING_CALENDAR_EVENTS_VERSION', '1.0.0' );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-upcoming-calendar-events-activator.php
 */
function activate_upcoming_calendar_events() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-upcoming-calendar-events-activator.php';
	Upcoming_Calendar_Events_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-upcoming-calendar-events-deactivator.php
 */
function deactivate_upcoming_calendar_events() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-upcoming-calendar-events-deactivator.php';
	Upcoming_Calendar_Events_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_upcoming_calendar_events' );
register_deactivation_hook( __FILE__, 'deactivate_upcoming_calendar_events' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-upcoming-calendar-events.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_upcoming_calendar_events() {

	$plugin = new Upcoming_Calendar_Events();
	$plugin->run();

}
run_upcoming_calendar_events();
