=== Upcoming Calendar Events ===
Contributors: dharmendra
Donate link:
Tags: google calendar, calendar events, ajax events, upcoming events
Requires at least: 6.0
Tested up to: 6.9
Stable tag: 1.0.0
Requires PHP: 8.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Display upcoming Google Calendar events in WordPress using shortcode, Ajax rendering, and transient caching.

== Description ==

Upcoming Calendar Events is a custom WordPress plugin that fetches and displays upcoming Google Calendar events using the Google Calendar API.

Features include:

* Google Calendar API integration
* Ajax-based event rendering
* WordPress transient caching
* Manual cache refresh button
* Responsive event cards
* Admin settings page
* Error handling and validation
* Shortcode support

== Installation ==

1. Upload the plugin folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the "Plugins" menu in WordPress
3. Go to:
   WordPress Admin → Calendar Events
4. Add your Google API key
5. Save settings

== Google API Setup ==

1. Open:
   https://console.cloud.google.com/

2. Create a new project

3. Enable:
   Google Calendar API

4. Go to:
   APIs & Services → Credentials

5. Click:
   Create Credentials → API Key

6. Copy the generated API key

== Calendar Setup ==

1. Open:
   https://calendar.google.com/

2. Open:
   Settings and sharing

3. Enable:
   Make available to public

4. Copy:
   Calendar ID

Example:

something@group.calendar.google.com

== Shortcode Usage ==

Example shortcode:

[upcoming_events count="5" days_ahead="30" show_description="true" google_calendar_id="something@group.calendar.google.com"]

[upcoming_events count="5" days_ahead="30" show_description="true" google_calendar_id="dv939300@gmail.com"]

== Shortcode Attributes ==

* count (optional)
* days_ahead (required)
* show_description (optional)
* google_calendar_id (required)

== Screenshots ==

1. Admin settings page
2. Front-end event listing
3. Responsive event cards

== Changelog ==

= 1.0.0 =
* Initial plugin release
* Google Calendar API integration
* Ajax event rendering
* Transient caching support
* Admin settings page
* Responsive frontend design

== Upgrade Notice ==

= 1.0.0 =
Initial stable release of the plugin.

== AI Assistance Disclosure ==

Portions of this plugin were developed with the assistance of AI tools, primarily ChatGPT, for guidance on WordPress architecture, debugging, API integration, responsive styling, and optimization.

Estimated AI-assisted contribution: 40–50%

All code was manually reviewed, tested, modified, and integrated before final implementation.