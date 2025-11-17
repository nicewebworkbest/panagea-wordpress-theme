(function($){ 
	"use strict";

	$(document).ready( function() { 

		// Show/Hide "Header Image Settings" option in single Product editor
		if ( $( "#product_header_image_setting [name='_show_header_image']" ).val() == 'hide' ) { 
			$( "#product_header_image_setting [name='_header_image[]']" ).closest(".rwmb-field").hide();
			$( "#product_header_image_setting #_header_image_height" ).closest(".rwmb-field").hide();
			$( "#product_header_image_setting #_header_content" ).closest(".rwmb-field").hide();
		}

		$( "#product_header_image_setting [name='_show_header_image']" ).change( function() {
			if ($(this).val() == 'hide') {
				$( "#product_header_image_setting [name='_header_image[]']" ).closest(".rwmb-field").hide();
				$( "#product_header_image_setting #_header_image_height" ).closest(".rwmb-field").hide();
				$( "#product_header_image_setting #_header_content" ).closest(".rwmb-field").hide();
			} else {
				$( "#product_header_image_setting #_header_image" ).closest(".rwmb-field").show();
				$( "#product_header_image_setting #_header_image_height" ).closest(".rwmb-field").show();
				$( "#product_header_image_setting #_header_content" ).closest(".rwmb-field").show();
			}
		});

		// Show/Hide unnecessary tabs in single Tour editor
		if ( $( '#tour_booking_settings #_tour_booking_type' ).length > 0 ) { 
			if ( $( '#tour_booking_settings #_tour_booking_type' ).val() == 'default' ) { 
				$( '#tour_details' ).show();
				$( '#inquiry_form' ).hide();
				$( '#external_link' ).hide();
				$( '#empty_booking' ).hide();
			} else if ( $( '#tour_booking_settings #_tour_booking_type' ).val() == 'inquiry' ) { 
				$( '#tour_details' ).hide();
				$( '#inquiry_form' ).show();
				$( '#external_link' ).hide();
				$( '#empty_booking' ).hide();
			} else if ( $( '#tour_booking_settings #_tour_booking_type' ).val() == 'external' ) { 
				$( '#tour_details' ).hide();
				$( '#inquiry_form' ).hide();
				$( '#external_link' ).show();
				$( '#empty_booking' ).hide();
			} else {
				$( '#tour_details' ).hide();
				$( '#inquiry_form' ).hide();
				$( '#external_link' ).hide();
				$( '#empty_booking' ).show();
			}

			$( '#tour_booking_settings #_tour_booking_type' ).change( function() { 
				if ( $(this).val() == 'default' ) { 
					$( '#tour_details' ).show();
					$( '#inquiry_form' ).hide();
					$( '#external_link' ).hide();
					$( '#empty_booking' ).hide();
				} else if ( $(this).val() == 'inquiry' ) { 
					$( '#tour_details' ).hide();
					$( '#inquiry_form' ).show();
					$( '#external_link' ).hide();
					$( '#empty_booking' ).hide();
				} else if ( $(this).val() == 'external' ) { 
					$( '#tour_details' ).hide();
					$( '#inquiry_form' ).hide();
					$( '#external_link' ).show();
					$( '#empty_booking' ).hide();
				} else { 
					$( '#tour_details' ).hide();
					$( '#inquiry_form' ).hide();
					$( '#external_link' ).hide();
					$( '#empty_booking' ).show();
				}
			} );
		}

		// Show/Hide unnecessary tabs in single Hotel editor
		if ( $( '#hotel_booking_settings #_hotel_booking_type' ).length > 0 ) { 
			if ( $( '#hotel_booking_settings #_hotel_booking_type' ).val() == 'default' ) { 
				$( '#hotel_details' ).show();
				$( '#inquiry_form' ).hide();
				$( '#external_link' ).hide();
				$( '#empty_booking' ).hide();
			} else if ( $( '#hotel_booking_settings #_hotel_booking_type' ).val() == 'inquiry' ) { 
				$( '#hotel_details' ).hide();
				$( '#inquiry_form' ).show();
				$( '#external_link' ).hide();
				$( '#empty_booking' ).hide();
			} else if ( $( '#hotel_booking_settings #_hotel_booking_type' ).val() == 'external' ) { 
				$( '#hotel_details' ).hide();
				$( '#inquiry_form' ).hide();
				$( '#external_link' ).show();
				$( '#empty_booking' ).hide();
			} else {
				$( '#hotel_details' ).hide();
				$( '#inquiry_form' ).hide();
				$( '#external_link' ).hide();
				$( '#empty_booking' ).show();
			}

			$( '#hotel_booking_settings #_hotel_booking_type' ).change( function() { 
				if ( $(this).val() == 'default' ) { 
					$( '#hotel_details' ).show();
					$( '#inquiry_form' ).hide();
					$( '#external_link' ).hide();
					$( '#empty_booking' ).hide();
				} else if ( $(this).val() == 'inquiry' ) { 
					$( '#hotel_details' ).hide();
					$( '#inquiry_form' ).show();
					$( '#external_link' ).hide();
					$( '#empty_booking' ).hide();
				} else if ( $(this).val() == 'external' ) { 
					$( '#hotel_details' ).hide();
					$( '#inquiry_form' ).hide();
					$( '#external_link' ).show();
					$( '#empty_booking' ).hide();
				} else {
					$( '#hotel_details' ).hide();
					$( '#inquiry_form' ).hide();
					$( '#external_link' ).hide();
					$( '#empty_booking' ).show();
				}
			} );
		}

		// Show/Hide unnecessary tabs in single Restaurant editor
		if ( $( '#restaurant_booking_settings #_restaurant_booking_type' ).length > 0 ) { 
			if ( $( '#restaurant_booking_settings #_restaurant_booking_type' ).val() == 'default' ) { 
				$( '#restaurant_details' ).show();
				$( '#inquiry_form' ).hide();
				$( '#external_link' ).hide();
				$( '#empty_booking' ).hide();
			} else if ( $( '#restaurant_booking_settings #_restaurant_booking_type' ).val() == 'inquiry' ) { 
				$( '#restaurant_details' ).hide();
				$( '#inquiry_form' ).show();
				$( '#external_link' ).hide();
				$( '#empty_booking' ).hide();
			} else if ( $( '#restaurant_booking_settings #_restaurant_booking_type' ).val() == 'external' ) { 
				$( '#restaurant_details' ).hide();
				$( '#inquiry_form' ).hide();
				$( '#external_link' ).show();
				$( '#empty_booking' ).hide();
			} else {
				$( '#restaurant_details' ).hide();
				$( '#inquiry_form' ).hide();
				$( '#external_link' ).hide();
				$( '#empty_booking' ).show();
			}

			$( '#restaurant_booking_settings #_restaurant_booking_type' ).change( function() { 
				if ( $(this).val() == 'default' ) { 
					$( '#restaurant_details' ).show();
					$( '#inquiry_form' ).hide();
					$( '#external_link' ).hide();
					$( '#empty_booking' ).hide();
				} else if ( $(this).val() == 'inquiry' ) { 
					$( '#restaurant_details' ).hide();
					$( '#inquiry_form' ).show();
					$( '#external_link' ).hide();
					$( '#empty_booking' ).hide();
				} else if ( $(this).val() == 'external' ) { 
					$( '#restaurant_details' ).hide();
					$( '#inquiry_form' ).hide();
					$( '#external_link' ).show();
					$( '#empty_booking' ).hide();
				} else {
					$( '#restaurant_details' ).hide();
					$( '#inquiry_form' ).hide();
					$( '#external_link' ).hide();
					$( '#empty_booking' ).show();
				}
			} );
		}

		if ( $('#_tour_charge_child').length ) {
			$('#_tour_charge_child').change(function(){
				$('#_tour_price_child').closest('.rwmb-field').toggle(this.checked);
			});
			$('#_tour_charge_child').trigger('change');
		}

		$('[name*="day_available"]').change(function() {
			$(this).closest('.rwmb-field').next().toggle(this.checked);
		});
		$('[name*="day_available"]').trigger('change');

		if ( $('input[name="_tour_repeated"]').length ) {
			$('input[name="_tour_repeated"]').change(function(){ toggleDatePicker();});
			toggleDatePicker();
		}

		function toggleDatePicker() {
			var flag = true;
			if ( $('input[name="_tour_repeated"]:checked').val() == 1 ) flag = false;

			$('input[name="_tour_date"]').closest('.rwmb-field').toggle(flag);
			$('input[name="_tour_time"]').closest('.rwmb-field').toggle(!flag);
			$('input[name="_tour_start_date"]').closest('.rwmb-field').toggle(!flag);
			$('input[name="_tour_end_date"]').closest('.rwmb-field').toggle(!flag);
			$('[name*="day_available"]').closest('.rwmb-field').toggle(!flag);

			if ( flag ) {
				$('[name*="day_price"]').closest('.rwmb-field').toggle(!flag);
			} else {
				$('[name*="day_available"]').each(function(){
					$(this).closest('.rwmb-field').next().toggle(this.checked);
				});
			}
		}

		if ( $('input[name="_restaurant_repeated"]').length ) {
			$('input[name="_restaurant_repeated"]').change(function(){ toggleRestaurantDatePicker();});
			toggleRestaurantDatePicker();
		}

		function toggleRestaurantDatePicker() {
			var flag = true;
			if ( $('input[name="_restaurant_repeated"]:checked').val() == 1 ) flag = false;

			$('input[name="_restaurant_date"]').closest('.rwmb-field').toggle(flag);
			$('input[name="_restaurant_time"]').closest('.rwmb-field').toggle(!flag);
			$('input[name="_restaurant_start_date"]').closest('.rwmb-field').toggle(!flag);
			$('input[name="_restaurant_end_date"]').closest('.rwmb-field').toggle(!flag);

			if ( flag ) {
				$('[name*="day_price"]').closest('.rwmb-field').toggle(!flag);
			} else {
				$('[name*="day_available"]').each(function(){
					$(this).closest('.rwmb-field').next().toggle(this.checked);
				});
			}
		}

		$('#panagea_facility_use_img').change(function() {
			$('#panagea_facility_icon').closest('.form-field').toggle(!this.checked);
			$('#panagea_facility_img').closest('.form-field').toggle(this.checked);
		});
		$('#panagea_facility_use_img').trigger('change');
	});

})( jQuery );