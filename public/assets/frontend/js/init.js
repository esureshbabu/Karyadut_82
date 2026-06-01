/*
 * Copyright (c) 2022 Marketify
 * Author: Marketify
 * This file is made for CURRENT TEMPLATE
*/
var baseUrl = "http://localhost/karyadut/public/";
// var baseUrl = "https://karyadut.com/pkp/admin/";
jQuery(document).ready(function(){

	"use strict";
	
	// here all ready functions
	
	edrea_tm_modalbox();
	edrea_tm_page_transition();
	edrea_tm_trigger_menu();
	edrea_tm_about_popup();
	edrea_tm_portfolio_popup();
	edrea_tm_news_popup();
	edrea_tm_cursor();
	edrea_tm_imgtosvg();
	edrea_tm_popup();
	edrea_tm_data_images();
	edrea_tm_contact_form();
	hashtag();
	edrea_tm_swiper();
	edrea_tm_headline();
	edrea_tm_location();
	edrea_tm_color_switcher();
	edrea_tm_cursor_switcher();
	edrea_tm_switcher_opener();

	get_categories();
	setupCategoryChangeListener();
	edrea_tm_service_request_form();
	
	jQuery(window).load('body', function(){
		edrea_tm_my_load();
	});
	
});

// -----------------------------------------------------
// ---------------   FUNCTIONS    ----------------------
// -----------------------------------------------------

// -------------------------------------------------
// -------------  PROGRESS BAR  --------------------
// -------------------------------------------------

function edrea_tm_my_progress(){
	
	"use strict";
	
	jQuery('.progress_inner').each(function() {
		var progress 		= jQuery(this);
		var pValue 			= parseInt(progress.data('value'), 10);
		var pColor			= progress.data('color');
		var pBarWrap 		= progress.find('.bar');
		var pBar 			= progress.find('.bar_in');
		pBar.css({width:pValue+'%', backgroundColor:pColor});
		setTimeout(function(){pBarWrap.addClass('open');});
	});
}

// -----------------------------------------------------
// ---------------   CIRCULAR PROGRESS   ---------------
// -----------------------------------------------------

function edrea_tm_circular_progress(){
	
	"use strict";
	
	var circVal 		= 110;
	
	var colorSchemes	= jQuery(':root').css('--pink-color');	
	
	jQuery('.circular_progress_bar .myCircle').each(function(){
		var element	= jQuery(this);
		element.append('<span class="number"></span>');
		var value	= element.data('value');
		element.circleProgress({
			size: circVal,
			value: 0,
			animation: {duration: 1400},
			thickness: 2,
			fill: colorSchemes,
			emptyFill: 'rgba(0,0,0,0)',
			startAngle: -Math.PI/2
		  }).on('circle-animation-progress', function(event, progress, stepValue) {
				element.find('.number').text(parseInt(stepValue.toFixed(2)*100) + '%');
		  });
		  element.circleProgress('value', 1.0);
		  setTimeout(function() { element.circleProgress('value', value); }, 1400);
	});
}

// -----------------------------------------------------
// --------------------   MODALBOX    ------------------
// -----------------------------------------------------

function edrea_tm_modalbox(){
	"use strict";
	
	jQuery('.edrea_tm_all_wrap').prepend('<div class="edrea_tm_modalbox"><div class="box_inner"><div class="close"><a href="#"><i class="icon-cancel"></i></a></div><div class="description_wrap"></div></div></div>')
}

// -----------------------------------------------------
// -------------   PAGE TRANSITION    ------------------
// -----------------------------------------------------

function edrea_tm_page_transition(){
	
	"use strict";
	
	var section 		= jQuery('.edrea_tm_section');
	var allLi 			= jQuery('.transition_link li');
	var button			= jQuery('.transition_link a');
	var wrapper 		= jQuery('.edrea_tm_all_wrap');
	var enter	 		= wrapper.data('enter');
	var exit		 	= wrapper.data('exit');
	
	button.on('click',function(){
		var element 	= jQuery(this);
		var href		= element.attr('href');
		if(href=='about-us') {
			window.open('https://karyadut.com/about-us');
			return false;
		}
		if(element.parent().hasClass('edrea_tm_button')){
			jQuery('.menu .transition_link a[href="'+href+'"]').trigger('click');
			hashtag();
			return false;
		}
		var sectionID 	= jQuery(href);
		var parent	 	= element.closest('li');
			if(!parent.hasClass('active')) {
				allLi.removeClass('active');
				wrapper.find(section).removeClass('animated '+enter);
				if(wrapper.hasClass('opened')) {
					wrapper.find(section).addClass('animated '+exit);
				}
				parent.addClass('active');
				wrapper.addClass('opened');
				wrapper.find(sectionID).removeClass('animated '+exit).addClass('animated '+enter);
				jQuery(section).addClass('hidden');
				jQuery(sectionID).removeClass('hidden').addClass('active');
			}
		return false;
	});
}

// -----------------------------------------------------
// ---------------   TRIGGER MENU    -------------------
// -----------------------------------------------------

function edrea_tm_trigger_menu(){
	
	"use strict";

	var hamburger 		= jQuery('.edrea_tm_topbar .trigger .hamburger');
	var mobileMenu		= jQuery('.edrea_tm_mobile_menu');
	var mobileMenuList	= jQuery('.edrea_tm_mobile_menu ul li a');

	hamburger.on('click',function(){
		var element 	= jQuery(this);

		if(element.hasClass('is-active')){
			element.removeClass('is-active');
			mobileMenu.removeClass('opened');
		}else{
			element.addClass('is-active');
			mobileMenu.addClass('opened');
		}
		return false;
	});
	
	mobileMenuList.on('click',function(){
		jQuery('.edrea_tm_topbar .trigger .hamburger').removeClass('is-active');
		mobileMenu.removeClass('opened');
		return false;
	});
}

// -------------------------------------------------
// ---------------  ABOUT POPUP  -------------------
// -------------------------------------------------

function edrea_tm_about_popup(){
	
	"use strict";
	
	var button			= jQuery('.edrea_tm_about .edrea_tm_button a');
	var close			= jQuery('.edrea_tm_modalbox .close');
	var modalBox		= jQuery('.edrea_tm_modalbox');
	var hiddenContent	= jQuery('.edrea_tm_hidden_content').html();
	
	button.on('click',function(){
		modalBox.addClass('opened');
		modalBox.find('.description_wrap').html(hiddenContent);
		edrea_tm_data_images();
		edrea_tm_my_progress();
		edrea_tm_circular_progress();
		edrea_tm_mycarousel();
		edrea_tm_location();
	});
	close.on('click',function(){
		modalBox.removeClass('opened');
		modalBox.find('.description_wrap').html('');
	});
}

// -------------------------------------------------
// -----------  PORTFOLIO POPUP  -------------------
// -------------------------------------------------

function edrea_tm_portfolio_popup(){
	
	"use strict";
	
	var modalBox		= jQuery('.edrea_tm_modalbox');
	var button			= jQuery('.edrea_tm_portfolio .portfolio_popup');
	var closePopup		= modalBox.find('.close');
	
	button.off().on('click',function(){
		var element 	= jQuery(this);
		var parent 		= element.closest('.list_inner');
		var content 	= parent.find('.edrea_tm_hidden_content').html();
		var image		= parent.find('.image .main').data('img-url');
		var title		= parent.find('.details h3').text();
		var category	= parent.find('.details span').text();
		modalBox.addClass('opened');
		modalBox.find('.description_wrap').html(content);
		modalBox.find('.portfolio_popup_details').prepend('<div class="top_image"><img src="assets/img/thumbs/4-2.jpg" alt="" /><div class="main" data-img-url="'+image+'"></div></div>');
		modalBox.find('.portfolio_popup_details .top_image').after('<div class="portfolio_main_title"><h3>'+title+'</h3><span><a href="#">'+category+'</a></span><div>');
		edrea_tm_data_images();
		edrea_tm_popup();
		return false;
	});
	closePopup.on('click',function(){
		modalBox.removeClass('opened');
		modalBox.find('.description_wrap').html('');
		return false;
	});
}

// -------------------------------------------------
// ----------------  NEWS POPUP  -------------------
// -------------------------------------------------

function edrea_tm_news_popup(){
	
	"use strict";
	
	var modalBox		= jQuery('.edrea_tm_modalbox');
	var button			= jQuery('.edrea_tm_news .news_popup,.edrea_tm_news .news_list h3 a');
	var closePopup		= modalBox.find('.close');
	
	button.off().on('click',function(){
		var element 	= jQuery(this);
		var parent 		= element.closest('.list_inner');
		var content 	= parent.find('.edrea_tm_hidden_content').html();
		var image		= parent.find('.image .main').data('img-url');
		var title		= parent.find('.details h3 a').text();
		var category	= parent.find('.details span').html();
		modalBox.addClass('opened');
		modalBox.find('.description_wrap').html(content);
		modalBox.find('.news_popup_details').prepend('<div class="top_image"><img src="assets/img/thumbs/4-2.jpg" alt="" /><div class="main" data-img-url="'+image+'"></div></div>');
		modalBox.find('.news_popup_details .top_image').after('<div class="news_main_title"><h3>'+title+'</h3><span>'+category+'</span><div>');
		edrea_tm_data_images();
		return false;
	});
	closePopup.on('click',function(){
		modalBox.removeClass('opened');
		modalBox.find('.description_wrap').html('');
		return false;
	});
}

// -----------------------------------------------------
// ---------------   PRELOADER   -----------------------
// -----------------------------------------------------

function edrea_tm_preloader(){
	
	"use strict";
	
	var isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry/i.test(navigator.userAgent) ? true : false;
	var preloader = $('#preloader');
	
	if (!isMobile) {
		setTimeout(function() {
			preloader.addClass('preloaded');
		}, 800);
		setTimeout(function() {
			preloader.remove();
		}, 2000);

	} else {
		preloader.remove();
	}
}

// -----------------------------------------------------
// -----------------   MY LOAD    ----------------------
// -----------------------------------------------------

function edrea_tm_my_load(){
	
	"use strict";
	
	var speed	= 500;
	setTimeout(function(){edrea_tm_preloader();},speed);
}

// -----------------------------------------------------
// ------------------   CURSOR    ----------------------
// -----------------------------------------------------

function edrea_tm_cursor(){
	
    "use strict";
	
	var myCursor	= jQuery('.mouse-cursor');
	
	if(myCursor.length){
		if ($("body")) {
        const e = document.querySelector(".cursor-inner"),
            t = document.querySelector(".cursor-outer");
        let n, i = 0,
            o = !1;
        window.onmousemove = function (s) {
            o || (t.style.transform = "translate(" + s.clientX + "px, " + s.clientY + "px)"), e.style.transform = "translate(" + s.clientX + "px, " + s.clientY + "px)", n = s.clientY, i = s.clientX
        }, $("body").on("mouseenter", "a,.edrea_tm_topbar .trigger, .cursor-pointer", function () {
            e.classList.add("cursor-hover"), t.classList.add("cursor-hover")
        }), $("body").on("mouseleave", "a,.edrea_tm_topbar .trigger, .cursor-pointer", function () {
            $(this).is("a") && $(this).closest(".cursor-pointer").length || (e.classList.remove("cursor-hover"), t.classList.remove("cursor-hover"))
        }), e.style.visibility = "visible", t.style.visibility = "visible"
    }
	}
};

// -----------------------------------------------------
// ---------------    IMAGE TO SVG    ------------------
// -----------------------------------------------------

function edrea_tm_imgtosvg(){
	
	"use strict";
	
	jQuery('img.svg').each(function(){
		
		var jQueryimg 		= jQuery(this);
		var imgClass		= jQueryimg.attr('class');
		var imgURL			= jQueryimg.attr('src');

		jQuery.get(imgURL, function(data) {
			// Get the SVG tag, ignore the rest
			var jQuerysvg = jQuery(data).find('svg');

			// Add replaced image's classes to the new SVG
			if(typeof imgClass !== 'undefined') {
				jQuerysvg = jQuerysvg.attr('class', imgClass+' replaced-svg');
			}

			// Remove any invalid XML tags as per http://validator.w3.org
			jQuerysvg = jQuerysvg.removeAttr('xmlns:a');

			// Replace image with new SVG
			jQueryimg.replaceWith(jQuerysvg);

		}, 'xml');

	});
}

// -----------------------------------------------------
// --------------------   POPUP    ---------------------
// -----------------------------------------------------

function edrea_tm_popup(){
	
	"use strict";

	jQuery('.gallery_zoom').each(function() { // the containers for all your galleries
		jQuery(this).magnificPopup({
			delegate: 'a.zoom', // the selector for gallery item
			type: 'image',
			gallery: {
			  enabled:true
			},
			removalDelay: 300,
			mainClass: 'mfp-fade'
		});

	});
	jQuery('.popup-youtube, .popup-vimeo').each(function() { // the containers for all your galleries
		jQuery(this).magnificPopup({
			disableOn: 700,
			type: 'iframe',
			mainClass: 'mfp-fade',
			removalDelay: 160,
			preloader: false,
			fixedContentPos: false
		});
	});
	
	jQuery('.soundcloude_link').magnificPopup({
	  type : 'image',
	   gallery: {
		   enabled: true, 
	   },
	});
}

// -----------------------------------------------------
// ---------------   DATA IMAGES    --------------------
// -----------------------------------------------------

function edrea_tm_data_images(){
	
	"use strict";
	
	var data			= jQuery('*[data-img-url]');
	
	data.each(function(){
		var element			= jQuery(this);
		var url				= element.data('img-url');
		element.css({backgroundImage: 'url('+url+')'});
	});
}

// -----------------------------------------------------
// ----------------    CONTACT FORM    -----------------
// -----------------------------------------------------

function edrea_tm_contact_form(){
	
	"use strict";
	
	jQuery(".contact_form #send_message").on('click', function(){
		
		var name 		= jQuery(".contact_form #name").val();
		var email 		= jQuery(".contact_form #email").val();
		var message 	= jQuery(".contact_form #message").val();
		var subject 	= jQuery(".contact_form #subject").val();
		var success     = jQuery(".contact_form .returnmessage").data('success');
	
		jQuery(".contact_form .returnmessage").empty(); //To empty previous error/success message.
		//checking for blank fields	
		if(name===''||email===''||message===''){
			
			jQuery('div.empty_notice').slideDown(500).delay(2000).slideUp(500);
		}
		else{
			// Returns successful data submission message when the entered information is stored in database.
			jQuery.post("modal/contact.php",{ ajax_name: name, ajax_email: email, ajax_message:message, ajax_subject: subject}, function(data) {
				
				jQuery(".contact_form .returnmessage").append(data);//Append returned message to message paragraph
				
				
				// if(jQuery(".contact_form .returnmessage span.contact_error").length){
				// 	jQuery(".contact_form .returnmessage").slideDown(500).delay(2000).slideUp(500);		
				// }else{
				// 	jQuery(".contact_form .returnmessage").append("<span class='contact_success'>"+ success +"</span>");
				// 	jQuery(".contact_form .returnmessage").slideDown(500).delay(4000).slideUp(500);
				// }
				
				if(data===""){
					jQuery("#contact_form")[0].reset();//To reset form fields on success
				}
				
			});
		}
		return false; 
	});
}

// -----------------------------------------------------
// --------------    OWL CAROUSEL    -------------------
// -----------------------------------------------------

 function edrea_tm_mycarousel(){
	 
	 "use strict";
	 
	 var carousel			= jQuery('.edrea_tm_modalbox .owl-carousel');
	
	carousel.owlCarousel({
		loop: true,
		items: 1,
		lazyLoad: false,
		margin: 0,
		autoplay: true,
		autoplayTimeout: 7000,
		dots: false,
		nav: false,
		navSpeed: false,
		responsive : {
			0 : {
				items: 1
			},
			768 : {
				items: 1
			}
		}
	});
	 
 }

// -----------------------------------------------------
// -------------------    HASHTAG    -------------------
// -----------------------------------------------------

function hashtag(){
	"use strict";
	var ccc 			= $('.edrea_tm_header .menu .ccc');
	var element 		= $('.edrea_tm_header .menu .active a');
	$('.edrea_tm_header .menu a').on('mouseenter',function(){
		var e 			= $(this);
		currentLink(ccc,e);
	});
	$('.edrea_tm_header .menu').on('mouseleave',function(){
		element 		= $('.edrea_tm_header .menu .active a');
		currentLink(ccc,element);
		element.parent().siblings().removeClass('mleave');
	});
	currentLink(ccc,element);
	
}

function currentLink(ccc,e){
	"use strict";
	if(!e.length){return false;}
	var left 		= e.offset().left;
	var width		= e.outerWidth();
	var menuleft 	= $('.edrea_tm_header .menu').offset().left;
	e.parent().removeClass('mleave');
	e.parent().siblings().addClass('mleave');
	ccc.css({left: (left-menuleft) + 'px',width: width + 'px'});
	
}

// -----------------------------------------------------
// ---------------   SWIPER SLIDER    ------------------
// -----------------------------------------------------

function edrea_tm_swiper(){
	"use strict";
	
	$('.swiper-section').each(function(){
		var element 	= $(this);
		var container 	= element.find('.swiper-container');
		var mySwiper 	= new Swiper (container, {
			loop: false,
			slidesPerView: 1,
			spaceBetween: 0,
			loopAdditionalSlides: 1,
			autoplay: {
				delay: 6000,
			},
			
			navigation: {
				nextEl: '.my_next',
				prevEl: '.my_prev',
			  },
			
			pagination: {
				el: '.edrea_tm_swiper_progress',
				type: 'custom', // progressbar
				renderCustom: function (swiper,current,total) {


					// progress animation
					var scale,translateX;
					var progressDOM	= container.find('.edrea_tm_swiper_progress');
					if(progressDOM.hasClass('fill')){
						translateX 	= '0px';
						scale		= parseInt((current/total)*100)/100;
					}else{
						scale 		= parseInt((1/total)*100)/100;
						translateX 	= (current-1) * parseInt((100/total)*100)/100 + 'px';
					}


					progressDOM.find('.all span').css({transform:'translate3d('+translateX+',0px,0px) scaleX('+scale+') scaleY(1)'});
					if(current<10){current = '0' + current;}
					if(total<10){total = '0' + total;}
					progressDOM.find('.current').html(current);
					progressDOM.find('.total').html(total);
				}
			},
			breakpoints: {
				700: {
					slidesPerView: 2,
					spaceBetween: 20,
				},
				1200: {
					slidesPerView: 3,
					spaceBetween: 30,
				}
			}
		});
	});
	edrea_tm_imgtosvg();
}

// -------------------------------------------------
// -----------------  LOCATION  --------------------
// -------------------------------------------------

function edrea_tm_location(){
	
	"use strict";
	
	var button		= jQuery('.href_location');
	button.on('click',function(){
		var element		= jQuery(this);
		var address		= element.text();
		address			= address.replace(/\ /g,'+');
		var text		= 'https://maps.google.com?q=';
		window.open(text+address);
		return false;
	});
}

// -----------------------------------------------------
// ---------------------   SWITCHERS    ----------------
// -----------------------------------------------------

function edrea_tm_color_switcher(){
	
	"use strict";
	
	var list	= jQuery('.edrea_tm_settings .colors li a');
	
	list.on('click',function(){
		var element = jQuery(this);
		var elval	= element.attr('class');
		element.closest('.edrea_tm_all_wrap').attr('data-color',''+elval+'');
//		edrea_tm_circular_progress();
		return false;
	});	
}

function edrea_tm_cursor_switcher(){
	
	"use strict";
	
	var wrapper		= jQuery('.edrea_tm_all_wrap');
	var button		= jQuery('.edrea_tm_settings .cursor li a');
	var show		= jQuery('.edrea_tm_settings .cursor li a.show');
	var hide		= jQuery('.edrea_tm_settings .cursor li a.hide');
	
	button.on('click',function(){
		var element = jQuery(this);
		if(!element.hasClass('showme')){
			button.removeClass('showme');
			element.addClass('showme');
		}
		return false;
	});
	show.on('click',function(){
		wrapper.attr('data-magic-cursor','')
	});
	hide.on('click',function(){
		wrapper.attr('data-magic-cursor','hide')
	});
	
}

function edrea_tm_switcher_opener(){

	"use strict";

	var settings	= jQuery('.edrea_tm_settings');
	var button		= settings.find('.link');

	button.on('click',function(){
		var element = jQuery(this);
		if(element.hasClass('opened')){
			element.removeClass('opened');
			element.closest('.edrea_tm_settings').removeClass('opened');
		}else{
			element.addClass('opened');
			element.closest('.edrea_tm_settings').addClass('opened');
		}
		return false;
	});
}
function get_categories(){
	jQuery.get(baseUrl+"api/get_category", function(data) {
		// console.log(data);
		if(data.status){
			const cats = data.response;
			const $select = jQuery('#service_request_form').find('select[name="category"]');

			// Clear existing options except the first default
			$select.find('option:not(:first)').remove();

			// Loop and append new options
			cats.forEach(function(cat) {
				const option = jQuery('<option>', {
				value: cat.id,
				text: cat.alias_name?cat.alias_name:cat.name
				});
				$select.append(option);
			});
		}
	},'json');
}
// Call this function on page load
function setupCategoryChangeListener() {
	jQuery('#service_request_form').find('select[name="category"]').on('change', function() {
		const categoryId = jQuery(this).val();
		const subCatEle = jQuery('#subcat-box');
		// Optional: Clear subcategory dropdown before loading
		const $subSelect = jQuery('#service_request_form').find('select[name="subcategory"]');
		$subSelect.empty();

		if (!categoryId) {
			$subSelect.append('<option value="">Select Sub-Category</option>');
			return;
		}

		jQuery.get(baseUrl + "api/get_subcategory/"+categoryId, function(data) {

			if (data.status && data.response.length > 0) {
				subCatEle.show();
				$subSelect.append('<option value="">Select Sub-Category</option>');

				data.response.forEach(function(subcat) {
				const option = jQuery('<option>', {
					value: subcat.id,
					text: subcat.name
				});
				$subSelect.append(option);
				$subSelect.attr('required', true);
				});
			} else {
				subCatEle.hide();
				$subSelect.attr('required', false);
				// $subSelect.append('<option value="">No sub-categories found</option>');
			}
		}, 'json');
		loadLocationsByPincode();
	});
}
jQuery('#service_request_form').find('select[name="category"],select[name="subcategory"]').on('change', function() {
	loadCities();
});
// Call this function on page load
function loadCities() {
	const cityEle = jQuery('#city-box');
	const $city = jQuery('#service_request_form').find('select[name="city"]');
	$city.empty();
	const imageEle = jQuery('#image-box');
	const $image = jQuery('#service_request_form').find('input[name="image"]');
	const categoryId = jQuery('#service_request_form').find('select[name="category"]').val();
	const subCategoryId = jQuery('#service_request_form').find('select[name="subcategory"]').val()??0;
	// jQuery.get(baseUrl + "api/get_serving_cities/"+categoryId+"/"+subCategoryId, function(data) {
	// 	if (data.status && data.response?.cities?.length > 0) {
	// 		cityEle.show();
	// 		$city.append('<option value="">Select City</option>');
	// 		data.response.cities.forEach(function(city) {
	// 			const option = jQuery('<option>', {
	// 				value: city.id,
	// 				text: city.city
	// 			});
	// 			$city.append(option);
	// 			$city.attr('required', true);
	// 		});
	// 	} else {
	// 		cityEle.hide();
	// 		$city.attr('required', false);
	// 		// $city.append('<option value="">No Cities found</option>');
	// 	}
	// 	if(data.status && data.response?.upload_image === '1'){
	// 		imageEle.show();
	// 		$image.attr('required', true);
	// 	}else{
	// 		imageEle.hide();
	// 		$image.attr('required', false);
	// 	}
	// }, 'json');
	jQuery('#service_request_form').find('input[name="pincode"]').on('input', function() {
		const val = jQuery(this).val().trim();
		if (/^\d{6}$/.test(val)) {
			loadLocationsByPincode();
		} else {
			// Hide city box if pincode is incomplete
			jQuery('#city-box').hide();
			jQuery('#service_request_form').find('select[name="city"]').empty().attr('required', false);
		}
	});
}
function loadLocationsByPincode() {
	const pincode = jQuery('#service_request_form').find('input[name="pincode"]').val().trim();
	const cityEle = jQuery('#city-box');
	const $city = jQuery('#service_request_form').find('select[name="city"]');
	const imageEle = jQuery('#image-box');
	const $image = jQuery('#service_request_form').find('input[name="image"]');
	const categoryId = jQuery('#service_request_form').find('select[name="category"]').val();
	const subCategoryId = jQuery('#service_request_form').find('select[name="subcategory"]').val() ?? 0;

	$city.empty();
	cityEle.hide();
	$city.attr('required', false);

	if (!/^\d{6}$/.test(pincode) || !categoryId) return;

	var formData = new FormData();
	formData.append('category_id', categoryId);
	formData.append('subcategory_id', subCategoryId);
	formData.append('pincode', pincode);

	jQuery.ajax({
		url: baseUrl + "api/serving_locations",
		type: "POST",
		data: formData,
		contentType: false,
		processData: false,
		dataType: 'json',
		success: function(data) {
			if (data.status && data.response?.locations?.length > 0) {
				cityEle.show();
				$city.append('<option value="">Select Location</option>');
				data.response.locations.forEach(function(loc) {
					const option = jQuery('<option>', {
						value: loc.pincode_id,
						text: loc.officename + ' - ' + loc.district + ', ' + loc.statename
					});
					$city.append(option);
				});
				$city.attr('required', true);
			} else {
				cityEle.hide();
				$city.attr('required', false);
			}

			if (data.status && data.response?.upload_image === '1') {
				imageEle.show();
				$image.attr('required', true);
			} else {
				imageEle.hide();
				$image.attr('required', false);
			}
		},
		error: function() {
			cityEle.hide();
			$city.attr('required', false);
		}
	});
}
function edrea_tm_service_request_form(){
	
	"use strict";
	
	jQuery("#service_request_form").on('submit', function(event){
		event.preventDefault();
		const $btn = $("#submitBtn");
		const category_id = jQuery('#service_request_form select[name="category"]').val();
		const subcategory_id = jQuery('#service_request_form select[name="subcategory"]').val() || 0;
		const city_id = jQuery('#service_request_form select[name="city"]').val();
		const name = jQuery('#service_request_form input[name="name"]').val().trim();
		const phone = jQuery('#service_request_form input[name="phone"]').val().trim();
		const address = jQuery('#service_request_form input[name="address"]').val().trim();
		const description = jQuery('#service_request_form textarea[name="description"]').val().trim();
		// const date = jQuery('#service_request_form input[name="date"]').val();
		const datetime = jQuery('#service_request_form input[name="date_time"]').val();
		const pincode = jQuery('#service_request_form input[name="pincode"]').val().trim();
		const recaptchaResponse = grecaptcha.getResponse();
	
		jQuery("#service_request_form .returnmessage").empty();
		if (!category_id) {
			showError('Please select a category.');
			return false;
		}
		
		if (!pincode || !/^\d{6}$/.test(pincode)) {
			showError('Please enter a valid 6-digit pincode.');
			return false;
		}
		
		if (!city_id) {
			showError('Please select a location.');
			return false;
		}
		
		if (!name) {
			showError('Please enter your name.');
			return false;
		}
		
		if (!phone) {
			showError('Please enter your phone number.');
			return false;
		}
		
		if (!/^[6-9][0-9]{9}$/.test(phone)) {
			showError('Please enter a valid 10-digit mobile number.');
			return false;
		}
		
		if (!datetime) {
			showError('Please select a date & time.');
			return false;
		}
		
		if (!address) {
			showError('Please enter your address.');
			return false;
		}
		
		if (!description) {
			showError('Please enter a description.');
			return false;
		}
		
		if (recaptchaResponse.length === 0) {
			showError('Please verify that you are not a robot.');
			return false;
		}
		
		// Convert to Date object
		var dateObj = new Date(datetime);

		// Extract formatted date (YYYY-MM-DD)
		var date = dateObj.toISOString().split('T')[0];

		// Extract time (HH:mm) in 24-hour format
		var hours = dateObj.getHours().toString().padStart(2, '0');
		var minutes = dateObj.getMinutes().toString().padStart(2, '0');
		var time = `${hours}:${minutes}`;
		var formData = new FormData();
		formData.append('category_id', category_id);
		formData.append('subcategory_id', subcategory_id);
		// formData.append('city_id', city_id);
		formData.append('pincode_id', city_id);
		formData.append('name', name);
		formData.append('phone', phone);
		formData.append('address', address);
		formData.append('description', description);
		formData.append('date', date);
		formData.append('time', time);
		formData.append('g-recaptcha-response', recaptchaResponse);
		
		// Add image file
		const fileInput = jQuery('#service_request_form').find('input[name="image"]')[0]?.files?.[0] || null;
		if(fileInput){
			formData.append('image', fileInput);
		}
		// console.log(formData);return;
		$btn.prop("disabled", true).html('Submitting <span class="spinner"></span>');
		$.ajax({
			url: baseUrl + "api/profile/sendServiceRequest",
			type: "POST",
			data: formData,
			contentType: false,
			processData: false,
			dataType: 'json',
			success: function(data) {
				// responseNavigation(data.status ? 'success' : 'error', data.message);
				if (data.status) {
					$("#service_request_form")[0].reset();
					$('.popup-overlay').find('.order_id').text(data.order_id);
					$('.popup-overlay').fadeIn(300);
				}else{
					showError(data.message);
				}
				grecaptcha.reset();
			},
			error: function() {
				showError("Something went wrong. Please try again.");
				grecaptcha.reset();
			},
			complete: function() {
				// ✅ Re-enable button and restore text
				$btn.prop("disabled", false).html("Submit");
			}
		});
		return false; 
	});
}

function showError(msg){
	Swal.fire({
		// title: "Error",
		text: msg,
		icon: "warning" //warning success question
	});
}
function responseNavigation(type, msg){
    var $returnMsg = jQuery(".contact_form .returnmessage");

    // Clear any previous messages (optional)
    $returnMsg.html("");

    // Append new message
    $returnMsg.append("<span class='contact_" + type + "'>" + msg + "</span>");

    // Show, delay, then hide
    $returnMsg.slideDown(500).delay(5000).slideUp(500);

    // Scroll to the message area
    jQuery('html, body').animate({
        scrollTop: $returnMsg.offset().top - 100
    }, 600);
} 
$(document).on('click', '.close-btn', function () {
	$('.popup-overlay').fadeOut(300);
});