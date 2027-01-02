(function($) {
    //The page itself decides what comes next: the booking status when it is paid, or a new amount when the old one has expired
    function check() {
        $.getJSON(WP_Seatreg.checkUrl).done(function(response) {
            if( !response.waiting ) {
                location.reload();
            }else {
                waitAndCheck();
            }
        }).fail(waitAndCheck);
    }

    function waitAndCheck() {
        setTimeout(check, WP_Seatreg.checkInterval);
    }

    waitAndCheck();
})(jQuery);
