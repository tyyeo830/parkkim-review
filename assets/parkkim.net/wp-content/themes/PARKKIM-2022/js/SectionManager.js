SectionManager = (function($){
  function SectionManager(params){
	  this.view = params.view;
	  this.images = this.view.find('section.img');
	  this.desc = this.view.find('.desc');
	  this.texts = this.view.find('section.text');
	  this.nums = this.view.find('section.num-selector span');
	  this.current_section;
  }
  
  SectionManager.prototype = {
    init: function(){
      this.change_section(1);
      this.nums.eq(0).addClass('current');
      this.view.find("[data-num='" + this.current_section + "']").filter(':not(span)').fadeIn();
      this.nums.click(_.bind(function(ev) {
      	  var new_section = $(ev.target).data('num');
      	  this.nums.removeClass('current');
	      $(ev.target).addClass('current');
	      if(this.current_section != new_section) {
			  this.change_section(new_section);    
	      }
	      
      }, this));
    },
    
    /*
change_section: function(new_section) {
    	this.images.add(this.texts).hide();
	    this.current_section = new_section;
	    this.view.find("[data-num='" + this.current_section + "']").filter(':not(span)').fadeIn();
    },
*/
    
    change_section: function(new_section) {
    	this.images.add(this.desc).hide();
	    this.current_section = new_section;
	    this.view.find("[data-num='" + this.current_section + "']").filter(':not(span)').fadeIn();
	    if(new_section == 1) {
		 	this.desc.fadeIn();
		 	this.texts.show();   
	    }
    }
  }
  
  return SectionManager;
})(jQuery);
