(function($) {
	$(document).ready(function() {

		var sectionManager;
		
		sectionManager = new SectionManager({view: $('.feat-wrapper')});
		sectionManager.init();
		$('section.img a').click(function(ev) {
			ev.preventDefault();
			var href = $(this).attr('href');
			window.open(href);
		});
	});	
})(jQuery);