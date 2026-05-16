<?php

class Upcoming_Calendar_Events_Public {

	private $plugin_name;
	private $version;

	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

		add_shortcode(
			'upcoming_events',
			[$this, 'render_shortcode']
		);

		add_action(
			'wp_ajax_uce_get_events',
			[$this, 'ajax_get_events']
		);

		add_action(
			'wp_ajax_nopriv_uce_get_events',
			[$this, 'ajax_get_events']
		);

	}

	public function enqueue_styles() {
		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/upcoming-calendar-events-public.css', array(), $this->version, 'all' );

	}

	public function enqueue_scripts() {
		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/upcoming-calendar-events-public.js', array( 'jquery' ), $this->version, false );

		wp_localize_script($this->plugin_name, 'uce_ajax_object', array('ajax_url' => admin_url( 'admin-ajax.php' ),
			)
		);

	}


	public function render_shortcode( $atts ) {

		$atts = shortcode_atts(
			array(
				'count'              => get_option(
					'uce_default_event_count',
					5
				),
				'days_ahead'         => 30,
				'show_description'   => false,
				'google_calendar_id' => '',
			),
			$atts
		);

		ob_start();
		?>

		<div class="uce-events-wrapper"
			data-count="<?php echo esc_attr( $atts['count'] ); ?>"
			data-days="<?php echo esc_attr( $atts['days_ahead'] ); ?>"
			data-description="<?php echo esc_attr( $atts['show_description'] ); ?>"
			data-calendar="<?php echo esc_attr( $atts['google_calendar_id'] ); ?>">

			<p>Loading events...</p>

		</div>

		<?php

		return ob_get_clean();
	}


	public function ajax_get_events() {

		$count = isset( $_POST['count'] )
			? intval( $_POST['count'] )
			: 5;

		$days_ahead = isset( $_POST['days_ahead'] )
			? intval( $_POST['days_ahead'] )
			: 30;

		$show_description = isset( $_POST['show_description'] )
			? sanitize_text_field( $_POST['show_description'] )
			: false;

		$calendar_id = isset( $_POST['calendar_id'] )
			? sanitize_text_field( $_POST['calendar_id'] )
			: '';

		if ( empty( $calendar_id ) ) {

			wp_send_json_error(
				'Calendar ID is missing.'
			);
		}

		$api = new Upcoming_Calendar_Events_Google_API();

		$events = $api->get_events(
			$calendar_id,
			$count,
			$days_ahead
		);

		if ( is_wp_error( $events ) ) {

			wp_send_json_error(
				$events->get_error_message()
			);
		}

		ob_start();
		echo '<h2 class="head-title">Google Calender</h2>';
		if ( ! empty( $events ) ) {

			echo '<div class="uce-events-list">';

			foreach ( $events as $event ) {

				$title = isset( $event['summary'] )
					? $event['summary']
					: 'No title';

				$date = isset( $event['start']['dateTime'] )
					? $event['start']['dateTime']
					: $event['start']['date'];

				?>

				<div class="uce-event-item">
					<h3><?php echo esc_html( $title ); ?></h3>
					<p><?php echo esc_html(date('F j, Y g:i A',strtotime( $date ))); ?></p>

					<?php if ( 'true' === $show_description && ! empty( $event['description'] ) ) : ?>

					<div class="uce-description"><?php echo esc_html(wp_strip_all_tags( $event['description'] )); ?>   </div>

					<?php endif; ?>

				</div>

				<?php
			}

			echo '</div>';

		} else {

			echo '<p>No upcoming events found.</p>';
		}

		$html = ob_get_clean();
		wp_send_json_success( $html );
	}

}
