<?php

class Upcoming_Calendar_Events_Admin
{
    private $plugin_name;
    private $version;

    public function __construct($plugin_name, $version)
    {
        $this->plugin_name = $plugin_name;
        $this->version = $version;

        add_action(
            'update_option_uce_google_api_key',
            [$this, 'clear_plugin_cache']
        );

        add_action(
            'update_option_uce_cache_duration',
            [$this, 'clear_plugin_cache']
        );

        add_action(
            'update_option_uce_default_event_count',
            [$this, 'clear_plugin_cache']
        );

        add_action(
            'admin_init',
            [$this, 'handle_cache_refresh']
        );
    }

    public function enqueue_styles()
    {
        wp_enqueue_style(
            $this->plugin_name,
            plugin_dir_url(__FILE__) . "css/upcoming-calendar-events-admin.css",
            [],
            $this->version,
            "all"
        );
    }

    public function enqueue_scripts()
    {
        wp_enqueue_script(
            $this->plugin_name,
            plugin_dir_url(__FILE__) . "js/upcoming-calendar-events-admin.js",
            ["jquery"],
            $this->version,
            false
        );
    }

    public function add_plugin_menu()
    {
        add_menu_page(
            "Upcoming Calendar Events", // Page title
            "Calendar Events", // Menu title
            "manage_options", // Capability
            "upcoming-calendar-events", // Menu slug
            [$this, "settings_page"], // Callback
            "dashicons-calendar-alt", // Icon
            26 // Position
        );
    }

    public function register_settings()
    {
        register_setting('uce_settings_group', 'uce_google_api_key', [$this, 'validate_google_api_key']);
        register_setting("uce_settings_group", "uce_cache_duration", "intval");
        register_setting("uce_settings_group", "uce_default_event_count", "intval");
    }

    public function validate_google_api_key( $api_key ) {

        $api_key = sanitize_text_field( $api_key );

        // Test API endpoint
        $test_url = add_query_arg(
            array(
                'key' => $api_key,
                'maxResults' => 1,
                'singleEvents' => 'true',
                'timeMin' => gmdate( 'Y-m-d\TH:i:s\Z' ),
            ),
            'https://www.googleapis.com/calendar/v3/calendars/en.indian%23holiday@group.v.calendar.google.com/events'
        );

        $response = wp_remote_get(
            $test_url,
            array(
                'timeout' => 20,
            )
        );

        // Network error
        if ( is_wp_error( $response ) ) {

            add_settings_error(
                'uce_messages',
                'uce_api_error',
                'Unable to connect to Google API.',
                'error'
            );

            return get_option( 'uce_google_api_key' );
        }

        $response_code = wp_remote_retrieve_response_code( $response );

        // Invalid API key
        if ( 200 !== $response_code ) {

            add_settings_error(
                'uce_messages',
                'uce_invalid_api',
                'Invalid Google API key.',
                'error'
            );

            return get_option( 'uce_google_api_key' );
        }

        // Success
        add_settings_error(
            'uce_messages',
            'uce_api_success',
            'Google API key validated successfully.',
            'updated'
        );

        return $api_key;
    }

    public function settings_page(){  

?>

	<div class="wrap">
        <?php settings_errors( 'uce_messages' ); ?>

	    <h1>Upcoming Calendar Events</h1>

	    <form method="post" action="options.php">

	        <?php settings_fields("uce_settings_group"); ?>

	        <table class="form-table">

	            <tr>
	                <th>Google API Key</th>
	                <td>
	                    <input type="text"
	                           name="uce_google_api_key"
	                           value="<?php echo esc_attr(
                                get_option("uce_google_api_key")
                            ); ?>"
	                           class="regular-text">
	                </td>
	            </tr>

	            <tr>
	                <th>Cache Duration</th>
	                <td>
	                    <input type="number"
	                           name="uce_cache_duration"
	                           value="<?php echo esc_attr(
                                get_option("uce_cache_duration", 60)
                            ); ?>">
	                </td>
	            </tr>

	            <tr>
	                <th>Default Event Count</th>
	                <td>
	                    <input type="number"
	                           name="uce_default_event_count"
	                           value="<?php echo esc_attr(
                                get_option("uce_default_event_count", 5)
                            ); ?>">
	                </td>
	            </tr>

	        </table>

	        <?php submit_button("Save and Validate"); ?>

	    </form>

        <form method="post">

            <?php wp_nonce_field( 'uce_refresh_cache_nonce' ); ?>

            <input type="hidden"
                name="uce_refresh_cache"
                value="1">

            <?php submit_button(
                'Refresh Cache',
                'secondary',
                'refresh_cache'
            ); ?>

        </form>

	</div>

	<?php
    }

    public function clear_plugin_cache() {

        require_once plugin_dir_path( dirname( __FILE__ ) ) .
            'includes/class-upcoming-calendar-events-google-api.php';

        $api = new Upcoming_Calendar_Events_Google_API();

        $api->clear_cache();
    }

    public function handle_cache_refresh() {

        if (
            isset( $_POST['uce_refresh_cache'] ) &&
            '1' == $_POST['uce_refresh_cache']
        ) {

            check_admin_referer(
                'uce_refresh_cache_nonce'
            );

            $this->clear_plugin_cache();

            add_settings_error(
                'uce_messages',
                'uce_cache_cleared',
                'Plugin cache cleared successfully.',
                'updated'
            );
        }
    }
}
