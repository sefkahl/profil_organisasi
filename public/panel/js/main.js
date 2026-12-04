(function ($) {
    "use strict";

    // Spinner
    var spinner = function () {
        setTimeout(function () {
            if ($('#spinner').length > 0) {
                $('#spinner').removeClass('show');
            }
        }, 1);
    };
    spinner();
    
    
    // Initiate the wowjs
    new WOW().init();


    // Sticky Navbar
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('.sticky-top').addClass('shadow-sm').css('top', '0px');
        } else {
            $('.sticky-top').removeClass('shadow-sm').css('top', '-100px');
        }
    });
    
    
    // Back to top button
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('.back-to-top').fadeIn('slow');
        } else {
            $('.back-to-top').fadeOut('slow');
        }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
        return false;
    });


    var siteCountDown = function() {
		$('#match-countdown').countdown('2045/01/01', function(event) {
		  var $this = $(this).html(event.strftime(''
		    + '<div><span>%w</span> weeks </div>'
		    + '<div><span>%d</span> days </div>'
		    + '<div><span>%H</span> hr </div>'
		    + '<div><span>%M</span> min </div>'
		    + '<div><span>%S</span> sec</div>'));
		});		
	};
	siteCountDown();

})(jQuery);

