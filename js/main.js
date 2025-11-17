(function ($) {

	"use strict";
	
	$(window).on('load', function () {
		$('[data-loader="circle-side"]').fadeOut(); // will first fade out the loading animation
		$('#preloader').delay(350).fadeOut('slow'); // will fade out the white DIV that covers the website.
		$('.hero_in h1,.hero_in form').addClass('animated');
		$('.hero_single, .hero_in').addClass('start_bg_zoom');
		$(window).scroll();

		var $container = $('.isotope-wrapper');
		$container.isotope({ itemSelector: '.isotope-item', layoutMode: 'masonry' });
		setTimeout( function() { $('.filters_listing input:checked').trigger('click'); }, 100 );
	});

	$('.filters_listing').on( 'click', 'input', function(){
		var selector = $(this).attr('data-filter');
		$('.isotope-wrapper').isotope({ filter: selector });
	});
	
	// Sticky nav
	$(window).on('scroll', function () {
		if ($(this).scrollTop() > 200) {
			$('.header').addClass("sticky");
		} else {
			$('.header').removeClass("sticky");
		}
	});
	
	// Sticky sidebar
	$('.sticky_sidebar').theiaStickySidebar({
		additionalMarginTop: 150
	});
	
	// Mobile Mmenu
	var $menu = $("nav#menu").mmenu({
		"extensions": ["pagedim-black"],
		counters: true,
		keyboardNavigation: {
			enable: true,
			enhance: true
		},
		navbar: {
			title: 'MENU'
		},
		navbars: [{position:'bottom',content: ['<a href="#0">'+copyright_text+'</a>']}]}, 
		{
		// configuration
		clone: true,
		classNames: {
			fixedElements: {
				fixed: "menu_fixed",
				sticky: "sticky"
			}
		}
	});
	var $icon = $("#hamburger");
	var API = $menu.data("mmenu");
	$icon.on("click", function () {
		API.open();
	});
	API.bind("open:finish", function () {
		setTimeout(function () {
			$icon.addClass("is-active");
		}, 100);
	});
	API.bind("close:finish", function () {
		setTimeout(function () {
			$icon.removeClass("is-active");
		}, 100);
	});
	
	// WoW - animation on scroll
	var wow = new WOW(
	  {
		boxClass:     'wow',      // animated element css class (default is wow)
		animateClass: 'animated', // animation css class (default is animated)
		offset:       0,          // distance to the element when triggering the animation (default is 0)
		mobile:       true,       // trigger animations on mobile devices (default is true)
		live:         true,       // act on asynchronously loaded content (default is true)
		callback:     function(box) {
		  // the callback is fired every time an animation is started
		  // the argument that is passed in is the DOM node being animated
		},
		scrollContainer: null // optional scroll container selector, otherwise use window
	  }
	);
	wow.init();
	
	// Header button explore
	$('a[href^="#"].btn_explore').on('click', function (e) {
			e.preventDefault();
			var target = this.hash;
			var $target = $(target);
			$('html, body').stop().animate({
				'scrollTop': $target.offset().top
			}, 800, 'swing', function () {
				window.location.hash = target;
			});
		});
	
	//  Video popups
	$('.video').magnificPopup({type:'iframe'});	/* video modal*/
	
	// Image popups
	$('.magnific-gallery').each(function () {
		$(this).magnificPopup({
			delegate: 'a',
			type: 'image',
			preloader: true,
			gallery: {
				enabled: true
			},
			removalDelay: 500, //delay removal by X to allow out-animation
			callbacks: {
				beforeOpen: function () {
					// just a hack that adds mfp-anim class to markup 
					this.st.image.markup = this.st.image.markup.replace('mfp-figure', 'mfp-figure mfp-with-anim');
					this.st.mainClass = this.st.el.attr('data-effect');
				}
			},
			closeOnContentClick: true,
			midClick: true // allow opening popup on middle mouse click. Always set it to true if you don't provide alternative source.
		});
	});
	
	// Modal Sign In
	$('#sign-in').magnificPopup({
		type: 'inline',
		fixedContentPos: false,
		fixedBgPos: true,
		overflowY: 'auto',
		closeBtnInside: true,
		preloader: false,
		midClick: true,
		removalDelay: 300,
		closeMarkup: '<button title="%title%" type="button" class="mfp-close"></button>',
		mainClass: 'my-mfp-zoom-in'
	});
	
	// Forgot Password
	$("#forgot").on( 'click', function () {
		$("#forgot_pw").fadeToggle("fast");
	});
	
	// Accordion
	function toggleChevron(e) {
		$(e.target)
			.prev('.card-header')
			.find("i.indicator")
			.toggleClass('ti-minus ti-plus');
	}
	$('.accordion_2').on('hidden.bs.collapse shown.bs.collapse', toggleChevron);
		function toggleIcon(e) {
		$(e.target)
			.prev('.panel-heading')
			.find(".indicator")
			.toggleClass('ti-minus ti-plus');
	}
	
	// Jquery select
	$('.custom-search-input-2 select, .custom-select-form select').niceSelect();

	// Check and radio input styles
	$('input.icheck').iCheck({
		checkboxClass: 'icheckbox_square-grey',
		radioClass: 'iradio_square-grey'
	});
	
	// Atltenative checkbox styles - Switchery
	var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));
	elems.forEach(function (html) {
		var switchery = new Switchery(html, {
			size: 'small'
		});
	});
	
	// Like Icon
	$('.wish_bt').on('click', function(e){
		e.preventDefault();
		$(this).toggleClass('liked');
	});
	
	/*// Collapse filters
	$(window).on('load resize', function () {
		var width = $(window).width();
		if ($(this).width() < 991) {
			$('.collapse#collapseFilters').removeClass('show');
		} else {
			$('.collapse#collapseFilters').addClass('show');
		};
	});
	*/
	// Scroll to top
	var pxShow = 800; // height on which the button will show
	var scrollSpeed = 500; // how slow / fast you want the button to scroll to top.

	$(window).scroll(function(){
	 if($(window).scrollTop() >= pxShow){
		$("#toTop").addClass('visible');
	 } else {
		$("#toTop").removeClass('visible');
	 }
	});

	$('#toTop').on('click', function(){
	 $('html, body').animate({scrollTop:0}, scrollSpeed);
	 return false;
	});
	
	// Carousels
	$('#carousel').owlCarousel({
		center: true,
		items: 2,
		loop: true,
		margin: 10,
		responsive: {
			0: {
				items: 1,
				dots:false
			},
			600: {
				items: 2
			},
			1000: {
				items: 4
			}
		}
	});
	$('.carousel-list').owlCarousel({
		center: true,
		items: 2,
		loop: true,
		margin: 0,
		responsive: {
			0: {
				items: 1
			},
			767: {
				items: 2
			},
			1000: {
				items: 3
			},
			1400: {
				items: 4
			}
		}
	});

	// Sticky filters
	$(window).on('load resize', function () {
		var width = $(window).width();
		var offset_top = 0;

		if ( ! $("body").hasClass("no-sticky-header") ) {
			if (width <= 991) {
				offset_top = 50;			
			} else {
				offset_top = 67;
			}
		}

		if ( $('#wpadminbar').length > 0) {
			offset_top += 32;
		}

		$('.sticky_horizontal').stick_in_parent({
			offset_top: offset_top
		});
	});
				
	// Secondary nav scroll
	var $sticky_nav= $('.secondary_nav');
	$sticky_nav.find('a').on('click', function(e) {
		e.preventDefault();
		var target = this.hash;
		var $target = $(target);
		$('html, body').animate({
			'scrollTop': $target.offset().top - 138
		}, 800, 'swing');
	});
	$sticky_nav.find('ul li a').on('click', function () {
		$sticky_nav.find('ul li a.active').removeClass('active');
		$(this).addClass('active');
	});
	
	// Faq section
	$('#faq_box a[href^="#"]').on('click', function () {
		if (location.pathname.replace(/^\//,'') == this.pathname.replace(/^\//,'') 
			|| location.hostname == this.hostname) {
			var target = $(this.hash);
			target = target.length ? target : $('[name=' + this.hash.slice(1) +']');
			   if (target.length) {
				 $('html,body').animate({
					 scrollTop: target.offset().top -185
				}, 800);
				return false;
			}
		}
	});
	$('ul#cat_nav li a').on('click', function () {
		$('ul#cat_nav li a.active').removeClass('active');
		$(this).addClass('active');
	});
	
	// Button show/hide map
	$(".btn_map, .btn_map_in").on("click", function () {
		var el = $(this);
		el.text() == el.data("text-swap") ? el.text(el.data("text-original")) : el.text(el.data("text-swap"));
		$('html, body').animate({
			scrollTop: $("body").offset().top +385
		}, 600);
	});
	
	// Panel Dropdown
	function close_panel_dropdown() {
		$('.panel-dropdown').removeClass("active");
	}
	$('.panel-dropdown a').on('click', function(e) {
		if ( $(this).parent().is(".active") ) {
			close_panel_dropdown();
		} else {
			close_panel_dropdown();
			$(this).parent().addClass('active');
		}
		e.preventDefault();
	});

	// Closes dropdown on click outside the conatainer
	var mouse_is_inside = false;

	$('.panel-dropdown').hover( function(){
		mouse_is_inside=true;
	}, function(){
		mouse_is_inside=false;
	});

	$("body").mouseup( function(){
		if(! mouse_is_inside) close_panel_dropdown();
	});

	$('input[name="dates"]').daterangepicker({
	  autoUpdateInput: false,
	  locale: {
		  cancelLabel: 'Clear',
		  /*daysOfWeek: [
            "aa",
            "Mo",
            "Tu",
            "We",
            "Th",
            "Fr",
            "Sa"
        ],
        monthNames: [
            "January",
            "February",
            "March",
            "April",
            "May",
            "June",
            "July",
            "August",
            "September",
            "October",
            "November",
            "December"
        ],*/
	  }
	});

	$('input[name="dates"]').on('apply.daterangepicker', function(ev, picker) {
	  $(this).val(picker.startDate.format('MM-DD-YY') + ' > ' + picker.endDate.format('MM-DD-YY'));
	});
	
	$('input[name="dates"]').on('cancel.daterangepicker', function(ev, picker) {
	  $(this).val('');
	});

	function qtySum(){
		var arr = document.getElementsByClassName('qtyInput');
		var tot=0;
		for(var i=0;i<arr.length;i++){
			if(parseInt(arr[i].value))
				tot += parseInt(arr[i].value);
		}

		var cardQty = document.querySelector(".qtyTotal");
		cardQty.innerHTML = tot;
	}

	$(".qtyButtons input").after('<div class="qtyInc"></div>');
	$(".qtyButtons input").before('<div class="qtyDec"></div>');
	$(".qtyDec, .qtyInc").on("click", function() {

		var $button = $(this);
		var oldValue = $button.parent().find("input").val();

		if ($button.hasClass('qtyInc')) {
			var newVal = parseFloat(oldValue) + 1;
		} else {
			// don't allow decrementing below zero
			if (oldValue > 0) {
				var newVal = parseFloat(oldValue) - 1;
			} else {
				newVal = 0;
			}
		}

		$button.parent().find("input").val(newVal).trigger('change');

		qtySum();
		$(".qtyTotal").addClass("rotate-x");
	});

	function removeAnimation() { $(".qtyTotal").removeClass("rotate-x"); }
	const counter = document.querySelector(".qtyTotal");
	if (counter != undefined) {
		counter.addEventListener("animationend", removeAnimation);
	}

	$("#review-form").validate({
		submitHandler: function(form) {
			var ajax_data = $(form).serialize();
			$(form).closest('.review-form-wrapper').addClass('form-loading');
			$.ajax({
				url: ajaxurl,
				type: "POST",
				data: ajax_data,
				success: function(response){
					$(form).closest('.review-form-wrapper').removeClass('form-loading');
					$(form).closest('.review-form-wrapper').find('.popup-message').removeClass('success').removeClass('failure');
					if (response.success == 1) {
						$(form).closest('.review-form-wrapper').find('.popup-message').addClass('success');	                    
					} else {
						$(form).closest('.review-form-wrapper').find('.popup-message').addClass('failure');
					}

					$(form).closest('.review-form-wrapper').find('.popup-message').html(response.result);
					$(form).closest('.review-form-wrapper').find('.popup-message').show();
					setTimeout(function(){$(form).closest('.review-form-wrapper').find('.popup-message').hide();}, 2000);
				}
			});
		}
	});

	$("body").on( 'click', '.btn-add-wishlist', function(e) {
		e.preventDefault();

		// $('#overlay i.animate-spin').show();
		// $('#overlay').show();

		var $t = $(this);

		$.ajax({
			url: ajaxurl,
			type: "POST",
			data: {
				'action' : 'add_to_wishlist',
				'post_id' : $(this).data('post-id'),
				security: ajax_nonce,
			},
			success: function(response){
				if (response.success == 1) {
					$t.hide();
					$t.siblings('.btn-remove-wishlist').show();
				} else {
					alert(response.result);
				}
				// $('#overlay').hide();
			}
		});
		return false;
	});

	// load more button click action on search result page
	$("body").on( 'click', '.btn-remove-wishlist', function(e) {
		e.preventDefault();

		// $('#overlay i.animate-spin').show();
		// $('#overlay').show();

		var $t = $(this);

		$.ajax({
			url: ajaxurl,
			type: "POST",
			data: {
				'action' : 'add_to_wishlist',
				'post_id' : $(this).data('post-id'),
				'remove' : 1,
				security: ajax_nonce,
			},
			success: function(response){
				if (response.success == 1) {
					$t.hide();
					$t.siblings('.btn-add-wishlist').show();
				} else {
					alert(response.result);
				}
				// $('#overlay').hide();
			}
		});
		return false;
	});

	$(document).ready( function() {
		$('.list-filter input.icheck').on( 'ifToggled', function() {
			var base_url = $(this).closest('div.list-filter').attr('data-base-url').replace(/&amp;/g, '&');
			var new_url = base_url;
			var arg = $(this).closest('div.list-filter').attr('data-arg');
			if ( $(this).val() != "" ) {
				$(this).closest('div.list-filter').find('input:checked').each(function(index){
					if ( $(this).val() != "" ) {
						new_url += '&' + arg + '[]=' + $(this).val();
					}					
				});
			}
			
			if ( new_url.indexOf("?") < 0 ) {
				new_url = new_url.replace(/&/, '?');
			}
			
			window.location.href = new_url;
			return false;
		});

		$('.list-filter input.js-switch').on( 'change', function() {
			var base_url = $(this).closest('div.list-filter').attr('data-base-url').replace(/&amp;/g, '&');
			var new_url = base_url;
			var arg = $(this).closest('div.list-filter').attr('data-arg');
			if ( $(this).val() != "" ) {
				$(this).closest('div.list-filter').find('input:checked').each(function(index){
					if ( $(this).val() != "" ) {
						new_url += '&' + arg + '[]=' + $(this).val();
					}					
				});
			}
			
			if ( new_url.indexOf("?") < 0 ) {
				new_url = new_url.replace(/&/, '?');
			}
			
			window.location.href = new_url;
			return false;
		});

		if ( typeof cookie_notification != 'undefined' ) {
			$.cookieBar({
					fixed: true,
					message: cookie_notification.description, //Message displayed on bar
					acceptText: cookie_notification.accept_text, //Text on accept/enable button
					policyText: cookie_notification.policy_text, //Text on Privacy Policy button
					policyURL: cookie_notification.url, //URL of Privacy Policy
				});
		}
	});

	// load more button click action on search result page
	$(".btn-load-more").on( 'click', function(e){
		e.preventDefault();

		var url = $(this).attr('href');
		var _this = $(this);
		var wrapper = $(this).closest('.list-wrapper');
		var wrapper_class = $(this).closest('.list-wrapper').attr('class').split(" ").filter(Boolean).join('.');
		
		wrapper.addClass('loading');
		jQuery.ajax({
			url: url,
			type: "GET",
			success: function(response){
				var response_list = $($.parseHTML(response)).find('.' + wrapper_class);
				if ( wrapper.children('div').hasClass('isotope-wrapper')) {
					var newElement = $(response_list.children('div').children('div').html());
					var $container = $('.isotope-wrapper');
					$container.children('div').append(newElement);
					$container.isotope('appended', newElement);
				} else {
					wrapper.children('div').children('div').append(response_list.children('div').children('div').html());
				}
				$(window).trigger('resize');
				var load_more_btn = response_list.find('.btn-load-more');
				if (load_more_btn.length) {
					_this.attr('href', load_more_btn.attr('href'));
				} else {
					_this.remove();
				}
				wrapper.removeClass('loading');
			}
		});

		return false;
	});

	$('#currency').on( 'change', function(){
		document.location.href = $(this).children('option:selected').data('url');
	});

})(window.jQuery); 