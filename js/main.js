
// $(selector).attrchange(): a call back function for when an attribute changes
//
// can return attribute changes for selector
(function($) {
	var MutationObserver = window.MutationObserver || window.WebKitMutationObserver || window.MozMutationObserver;

	$.fn.attrchange = function(callback) {
		if (MutationObserver) {
			var options = {
				subtree: false,
				attributes: true
			};

			var observer = new MutationObserver(function(mutations) {
				mutations.forEach(function(e) {
					callback.call(e.target, e.attributeName);
				});
			});

			return this.each(function() {
				observer.observe(this, options);
			});

		}
	}

	// when one details opens, close the others
	$('.z-details-wrapper > details').attrchange(function(attribute){
	if(attribute == "open" && $(this).attr("open")) {
		$(this).siblings("details").removeAttr("open");
	}
	});

	// keyboard: prevent closing the open details to emulate tabs
	$('.z-details-wrapper > details > summary').on("keydown", function(e) {
	if(e.keyCode == 32 || e.keyCode == 13) {
		if($(this).parent().attr("open")) {
		e.preventDefault();
		}
	} 
	});

	// mouse: prevent closing the open details to emulate tabs
	$('.z-details-wrapper > details > summary').on("click", function(e) {
	if($(this).parent().attr("open")) {
		e.preventDefault();
	}
	});
})(jQuery);