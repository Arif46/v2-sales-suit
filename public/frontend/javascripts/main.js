$(document).ready(function(){
  if (/Edge\/\d./i.test(navigator.userAgent)){
      $('html').addClass('ie');
  };

 //Background image
 $(".featured-services .figure2").each(function () {
  var src = $(this).find("img").attr("src");
  $(this).find('img').css("visibility", "hidden");
  $(this).css("background-image", "url(" + src + ")");
  $(this).css("background-repeat", "no-repeat");
  $(this).css("background-position", "center center");
});

// Banner 
$(".slideshow").owlCarousel({    
  items : 3, 
  itemsDesktop : false,
  itemsDesktopSmall : false,
  itemsTablet: false,
  itemsMobile : false,
  autoplay:true,
  slideSpeed : 5000,
  autoplayTimeout:5000,
  autoplayHoverPause:false, //Set AutoPlay to 3 seconds
  nav : false,
  dots: true,
  loop:true
});

// Main-menu
    $('#main-menu').meanmenu({
      meanScreenWidth: "991",
      meanMenuContainer: '.mobile-menu',
    });
  });

  $(window).load(function() {
  // Image object fit 
  objectFitImages();
  });

