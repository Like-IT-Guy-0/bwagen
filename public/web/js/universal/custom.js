(function($) {
 "use strict";

$(document).ready(function() {


	$("#owl-demo").owlCarousel({
	autoPlay: 3000,
	items : 4,
	itemsDesktop : [1170,3],
	itemsDesktopSmall : [1170,3]
	});

	$("#owl-demo2").owlCarousel({
	autoPlay : 5000,
	stopOnHover : true,
	navigation: false,
	paginationSpeed : 1000,
	goToFirstSpeed : 2000,
	singleItem : true,
	autoHeight : true,
	transitionStyle:"fade"
	});

	$("#owl-demo3").owlCarousel({
	autoPlay : 5000,
	stopOnHover : true,
	navigation: false,
	paginationSpeed : 1000,
	goToFirstSpeed : 2000,
	singleItem : true,
	autoHeight : true,
	transitionStyle:"fadeUp"
	});

	$("#owl-demo4").owlCarousel({
	autoPlay : 5000,
	stopOnHover : true,
	navigation: false,
	paginationSpeed : 1000,
	goToFirstSpeed : 2000,
	singleItem : true,
	autoHeight : true,
	transitionStyle:"goDown"
	});

	$("#owl-demo5").owlCarousel({
	autoPlay : 8000,
	stopOnHover : true,
	navigation: false,
	paginationSpeed : 1000,
	goToFirstSpeed : 2000,
	singleItem : true,
	autoHeight : true,
	transitionStyle:"goDown"
	});

	$("#owl-demo6").owlCarousel({
	autoPlay : 5000,
	stopOnHover : true,
	navigation: false,
	paginationSpeed : 1000,
	goToFirstSpeed : 2000,
	singleItem : true,
	autoHeight : true,
	transitionStyle:"fadeUp"
	});

	$("#owl-demo7").owlCarousel({
	items : 4,
	lazyLoad : true,
	navigation : true,
	pagination:false,
	});

	$("#owl-demo8").owlCarousel({
	autoPlay : 5000,
	stopOnHover : true,
	singleItem : true,
	paginationSpeed : 1000,
	goToFirstSpeed : 2000,
	transitionStyle:"fade"
  	});

	$("#owl-demo10").owlCarousel({
	autoPlay : 8000,
	stopOnHover : true,
	navigation: false,
	paginationSpeed : 1000,
	goToFirstSpeed : 2000,
	singleItem : true,
	autoHeight : true,
	transitionStyle:"backSlide"
  	});




  var time = 7; // time in seconds

  var $progressBar,
	  $bar,
	  $elem,
	  isPause,
	  tick,
	  percentTime;

	//Init the carousel
	$("#owl-demo9").owlCarousel({
	  slideSpeed : 500,
	  navigation: true,
	  paginationSpeed : 500,
	  singleItem : true,
	  afterInit : progressBar,
	  afterMove : moved,
	  startDragging : pauseOnDragging
	});

	//Init progressBar where elem is $("#owl-demo")
	function progressBar(elem){
	  $elem = elem;
	  //build progress bar elements
	  buildProgressBar();
	  //start counting
	  start();
	}

	//create div#progressBar and div#bar then prepend to $("#owl-demo")
	function buildProgressBar(){
	  $progressBar = $("<div>",{
		id:"progressBar"
	  });
	  $bar = $("<div>",{
		id:"bar"
	  });
	  $progressBar.append($bar).prependTo($elem);
	}

	function start() {
	  //reset timer
	  percentTime = 0;
	  isPause = false;
	  //run interval every 0.01 second
	  tick = setInterval(interval, 10);
	};

	function interval() {
	  if(isPause === false){
		percentTime += 1 / time;
		$bar.css({
		   width: percentTime+"%"
		 });
		//if percentTime is equal or greater than 100
		if(percentTime >= 100){
		  //slide to next item
		  $elem.trigger('owl.next')
		}
	  }
	}

	//pause while dragging
	function pauseOnDragging(){
	  isPause = true;
	}

	//moved callback
	function moved(){
	  //clear interval
	  clearTimeout(tick);
	  //start again
	  start();
	}



	var sync1 = $("#sync1");
	var sync2 = $("#sync2");

	sync1.owlCarousel({
	singleItem : true,
	slideSpeed : 1000,
	pagination:false,
	afterAction : syncPosition,
	responsiveRefreshRate : 200,
	});

	sync2.owlCarousel({
	items : 5,

	itemsDesktop      : [1170,5],
	itemsDesktopSmall     : [979,5],
	itemsTablet       : [768,3],
	itemsMobile       : [479,3],
	pagination:true,
	responsiveRefreshRate : 100,
	afterInit : function(el){
	  el.find(".owl-item").eq(0).addClass("synced");
	}
	});

	function syncPosition(el){
	var current = this.currentItem;
	$("#sync2")
	  .find(".owl-item")
	  .removeClass("synced")
	  .eq(current)
	  .addClass("synced")
	if($("#sync2").data("owlCarousel") !== undefined){
	  center(current)
	}

	}

	$("#sync2").on("click", ".owl-item", function(e){
	e.preventDefault();
	var number = $(this).data("owlItem");
	sync1.trigger("owl.goTo",number);
	});

	function center(number){
	var sync2visible = sync2.data("owlCarousel").owl.visibleItems;

	var num = number;
	var found = false;
	for(var i in sync2visible){
	  if(num === sync2visible[i]){
		var found = true;
	  }
	}

	if(found===false){
	  if(num>sync2visible[sync2visible.length-1]){
		sync2.trigger("owl.goTo", num - sync2visible.length+2)
	  }else{
		if(num - 1 === -1){
		  num = 0;
		}
		sync2.trigger("owl.goTo", num);
	  }
	} else if(num === sync2visible[sync2visible.length-1]){
	  sync2.trigger("owl.goTo", sync2visible[1])
	} else if(num === sync2visible[0]){
	  sync2.trigger("owl.goTo", num-1)
	}
	}



	$("#colosebut1").click(function(){
	$("#div1").fadeOut("slow");
	});
	$("#colosebut2").click(function(){
	$("#div2").fadeOut("slow");
	});
	$("#colosebut3").click(function(){
	$("#div3").fadeOut("slow");
	});
	$("#colosebut4").click(function(){
	$("#div4").fadeOut("slow");
	});

    if($('#fixed').length > 0) {
        $('#fixed').darkTooltip({
            gravity:'north'
        });
    }

    if($('#def').length > 0) {
	    $('#def').darkTooltip();
    }

    if($('#def-html').length > 0) {
        $('#def-html').darkTooltip({
            opacity:1,
            gravity:'west'
        });
    }

    if($('#def-html2').length > 0) {
        $('#def-html2').darkTooltip({
            opacity:1,
            gravity:'south'
        });
    }

    if($('#def-html3').length > 0) {
        $('#def-html3').darkTooltip({
            opacity:1,
            gravity:'north'
        });
    }

    if($('#def-html4').length > 0) {
        $('#def-html4').darkTooltip({
            opacity:1,
            gravity:'east'
        });
    }

    if($('#click-me').length > 0) {
        $('#click-me').darkTooltip({
            trigger:'click',
            animation:'flipIn',
            gravity:'west'
        });
    }

    if($('#confirm').length > 0) {
        $('#confirm').darkTooltip({
            trigger:'click',
            animation:'flipIn',
            gravity:'west',
            confirm:true,
            yes:'Sure',
            no:'No Way',
            finalMessage: 'It has been deleted'
        });
    }

    if($('#modal').length > 0) {
        $('#modal').darkTooltip({
            trigger:'click',
            animation:'flipIn',
            gravity:'west',
            modal: true,
            theme:'light'
        });
    }

    if($('#confirm-light').length > 0) {
        $('#confirm-light').darkTooltip({
            trigger:'click',
            animation:'flipIn',
            gravity:'west',
            confirm:true,
            theme:'light',
            onYes: function(){
                alert("This is a custom event for 'Yes' option");
            },
            onNo: function(){
                alert("This is a custom event for 'No' option");
            }
        });
    }

    if($('#small-s').length > 0) {
        $('#small-s').darkTooltip({
            size:'small',
            gravity: 'south'
        });
    }
	if ($('#medium-s').length) {
        $('#medium-s').darkTooltip({
            gravity: 'south'
        });
    }
    if ($('#large-s').length) {
        $('#large-s').darkTooltip({
            size: 'large',
            gravity: 'south'
        });
    }
    if ($('#south').length) {
        $('#south').darkTooltip({
            gravity: 'south'
        });
    }
    if ($('#west').length) {
        $('#west').darkTooltip({
            gravity: 'west'
        });
    }
    if ($('#north').length) {
        $('#north').darkTooltip({
            gravity: 'north'
        });
    }
    if ($('#east').length) {
        $('#east').darkTooltip({
            gravity: 'east'
        });
    }
    if ($('#effect-none').length) {
        $('#effect-none').darkTooltip();
    }
    if ($('#effect-flipin').length) {
        $('#effect-flipin').darkTooltip({
            animation: 'flipIn'
        });
    }
    if ($('#effect-fadein').length) {
        $('#effect-fadein').darkTooltip({
            animation: 'fadeIn'
        });
    }
    if ($('#theme-dark').length) {
        $('#theme-dark').darkTooltip();
    }
    if ($('#theme-light').length) {
        $('#theme-light').darkTooltip({
            theme: 'light'
        });
    }

});

})(jQuery);
