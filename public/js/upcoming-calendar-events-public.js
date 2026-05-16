jQuery(document).ready(function ($) {

	$('.uce-events-wrapper').each(function () {

		var wrapper = $(this);

		$.ajax({

			url: uce_ajax_object.ajax_url,

			type: 'POST',

			data: {
				action: 'uce_get_events',
				count: wrapper.data('count'),
				days_ahead: wrapper.data('days'),
				show_description: wrapper.data('description'),
				calendar_id: wrapper.data('calendar')
			},

			success: function (response) {

				if (response.success) {

					wrapper.html(response.data);

				} else {

					wrapper.html(
						'<p>' + response.data + '</p>'
					);
				}
			},

			error: function () {

				wrapper.html(
					'<p>Unable to load events.</p>'
				);
			}
		});
	});
});