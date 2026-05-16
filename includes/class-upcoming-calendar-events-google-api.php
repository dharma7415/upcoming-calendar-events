<?php

class Upcoming_Calendar_Events_Google_API {

	/**
	 * Get upcoming events from Google Calendar API
	 */
	public function get_events( $calendar_id, $count = 5, $days_ahead = 30 ) {

		$api_key = get_option( 'uce_google_api_key' );

		// Check API key
		if ( empty( $api_key ) ) {
			return new WP_Error(
				'missing_api_key',
				'Google API key is missing.'
			);
		}

		// Create cache key
		$cache_key = 'uce_events_' . md5(
			$calendar_id . $count . $days_ahead
		);

		// Check cache
		$cached_events = get_transient( $cache_key );

		if ( false !== $cached_events ) {
			return $cached_events;
		}

		// Date range
		$time_min = gmdate( 'c' );
		$time_max = gmdate(
			'c',
			time() + ( intval( $days_ahead ) * DAY_IN_SECONDS )
		);

		// Build API URL
		$url = add_query_arg(
			array(
				'key'          => $api_key,
				'maxResults'   => max( 1, intval( $count ) ),
				'orderBy'      => 'startTime',
				'singleEvents' => 'true',
				'timeMin'      => gmdate( 'Y-m-d\TH:i:s\Z' ),
				'timeMax'      => gmdate(
					'Y-m-d\TH:i:s\Z',
					time() + ( intval( $days_ahead ) * DAY_IN_SECONDS )
				),
			),
			'https://www.googleapis.com/calendar/v3/calendars/' . urlencode( $calendar_id ) . '/events'
		);

		// API request
		$response = wp_remote_get(
			$url,
			array(
				'timeout' => 20,
			)
		);

		// Network error
		if ( is_wp_error( $response ) ) {

			return new WP_Error(
				'api_request_failed',
				$response->get_error_message()
			);
		}

		// Response code
		$response_code = wp_remote_retrieve_response_code( $response );

		if ( 200 !== $response_code ) {

			return new WP_Error(
				'invalid_response',
				'Invalid API response code: ' . $response_code .
				' | Response: ' . wp_remote_retrieve_body( $response )
			);
		}

		// Decode response
		$body = wp_remote_retrieve_body( $response );

		$data = json_decode( $body, true );

		// Invalid JSON
		if ( empty( $data ) || ! isset( $data['items'] ) ) {

			return new WP_Error(
				'invalid_data',
				'Invalid API response data.'
			);
		}

		// Cache duration
		$cache_duration = intval(
			get_option( 'uce_cache_duration', 60 )
		);

		// Save cache
		set_transient(
			$cache_key,
			$data['items'],
			$cache_duration * MINUTE_IN_SECONDS
		);

		return $data['items'];
	}

	/**
	 * Clear all plugin cache
	 */
	public function clear_cache() {

		global $wpdb;

		$wpdb->query(
			"DELETE FROM $wpdb->options
			WHERE option_name LIKE '_transient_uce_events_%'
			OR option_name LIKE '_transient_timeout_uce_events_%'"
		);
	}
}