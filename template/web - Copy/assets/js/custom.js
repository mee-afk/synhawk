  $(".sidebar-menu").load("navbar.html", function(){

/*     $(".sidebar-dropdown").hover(function(){
       $(this).addClass("active");
       $(".sidebar-dropdown.active .sub-menu").fadeIn();
     }, function(){
       $(this).removeClass("active");
       $(".sidebar-dropdown .sub-menu").fadeOut();
     }
   )*/


    $(".sidebar-dropdown button").click(function() {
      $(".sidebar-submenu").slideUp(200);
      if (
        $(this)
          .parent()
          .hasClass("active")
      ) {
        $(".sidebar-dropdown").removeClass("active");
        $(this)
          .parent()
          .removeClass("active");
      } else {
        $(".sidebar-dropdown").removeClass("active");
        $(this)
          .next(".sidebar-submenu")
          .slideDown(200);
        $(this)
          .parent()
          .addClass("active");
      }
    })
  });
  $(".footer-section").load("footer.html", function(){
  $(".footer_height a").each(function() {
        if ($(this).attr('href') === "" || $(this).attr('href') === undefined) {
            $(this).attr('href', 'javascript:void(0)');
        }
    });

  });

/*
$(document).on("scroll",function(){
  if ($(document).scrollTop() > 50){
   $(".logo-img").addClass("sticky-nav");
    }else {
      $(".logo-img").removeClass("sticky-nav");
    }
  });
*/
function update() {
  if ($(document).width() < 767) {
    $("#value_on_change").text("Book Now");
  } else {
    $("#value_on_change").text("Check Availability");
  }
}
$(window).resize(update);
update();

$(document).ready(function(){

// menu

$("#close-sidebar").click(function() {
  $(".page-wrapper").removeClass("toggled");
  $(".navbar_sticky").removeClass("postion--right");
});
$("#show-sidebar").click(function() {
  $(".page-wrapper").addClass("toggled").fadeIn();;
});




  // homepage slider
  $('.slider-carousel').length > 0 && $('.slider-carousel').owlCarousel({
  loop:true,
  autoplay:1,
  items:1,
  margin:10,
  dots:0,
  navText: ["<i class='fa-light fw-medium fa-arrow-left fa-2x'></i>", "<i class='fa-light fw-medium fa-arrow-right fa-2x'></i>"],

  nav:true,
})

// temple bell package
$('.tmple-package').length > 0 && $('.tmple-package').owlCarousel({
loop:true,
margin:40,
dots:0,
nav:false,
responsive:{
    0:{
        items:1
    },
    600:{
        items:1
    },
    1000:{
        items:2
    }
}
})

//
// hall slider
$('.owl-carousel-hall').length > 0 && $('.owl-carousel-hall').owlCarousel({
  loop:true,
  items:1,
  dots: 0,
  margin:10,
  nav:true,
  navText: ["<i class='fa-light fw-medium fa-arrow-left fa-2x'></i>", "<i class='fa-light fw-medium fa-arrow-right fa-2x'></i>"],

})
// inner room slider
$('.room-slider').length > 0 &&  $('.room-slider').owlCarousel({
  loop:true,
  items:1,
  dots: 0,
  margin:10,
  nav:true,
  navText: ["<i class='fa-light fw-medium fa-arrow-left fa-2x'></i>", "<i class='fa-light fw-medium fa-arrow-right fa-2x'></i>"],

})

// other rooms
$('.owl-other-rooms').length > 0 && $('.owl-other-rooms').owlCarousel({
  loop:true,
  dots: 0,
  autoplay:1,
  margin:25,
  nav:false,
  navText: ["<i class='fa-light fw-medium fa-arrow-left fa-2x'></i>", "<i class='fa-light fw-medium fa-arrow-right fa-2x'></i>"],
  responsive:{
    0:{
        items:1
    },
    600:{
        items:2,
    },
    1000:{
        items:2
    }
}

})

// room package
var swiper = new Swiper(".home-room-list", {
  loop: true,
  pagination: {
    el: ".swiper-pagination",
    type: "fraction",
  },
  breakpoints: {
    300: {
      slidesPerView: 1,
      spaceBetween: 20,
    },
    820: {
      slidesPerView: "auto",
      spaceBetween: 30,
    },
  },

  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  });

  var swiper = new Swiper(".luxury_listing", {
  slidesPerView: "auto",
  spaceBetween: 30,
  loop: true,
  pagination: {
    el: ".swiper-pagination",
    type: "fraction",
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  });



// luxuries slider
var swiper = new Swiper(".hall_swiper", {
loop: true,
pagination: {
  el: ".swiper-pagination",
type: "fraction",
},
breakpoints: {
  640: {
    slidesPerView: 1,
    spaceBetween: 20,
  },
  767: {
    slidesPerView: 2.5,
    spaceBetween: 30,
  },
},


navigation: {
  nextEl: ".swiper-button-next",
  prevEl: ".swiper-button-prev",
},
});
})

$(function() {
  // Initialize the daterangepicker
  $('#date-picker').daterangepicker({
      autoUpdateInput: false, // Prevents automatic filling of the input field
      minDate: moment(), // Prevent selecting past dates
      locale: {
          format: 'MMM D', // Display format (e.g., Mar 18)
          separator: ' - ', // Separator between dates
          cancelLabel: 'Clear' // Add a clear button
      }
  });

  // Event listener for when dates are selected
  $('#date-picker').on('apply.daterangepicker', function(ev, picker) {
      // Set the value of the input field to the selected range in the display format
      $(this).val(picker.startDate.format('MMM D') + ' - ' + picker.endDate.format('MMM D'));

      // Set the hidden input values for check-in and check-out in the YYYY-MM-DD format
      $('#hotel_check_in').val(picker.startDate.format('YYYY-MM-DD')).attr('name', 'hotel_check_in');
      $('#hotel_check_out').val(picker.endDate.format('YYYY-MM-DD')).attr('name', 'hotel_check_out');
  });

  // Event listener for when the selection is cleared
  $('#date-picker').on('cancel.daterangepicker', function(ev, picker) {
      // Clear the input field and hidden fields
      $(this).val('');
      $('#hotel_check_in').val('').attr('name', 'hotel_check_in');
      $('#hotel_check_out').val('').attr('name', 'hotel_check_out');
  });

//   $('#booking_form').validate({
//       errorElement: 'span',
//       errorClass: 'validate-has-error text-danger',
//       rules: {
//           dp: {required: true}
//       },
//       messages: {
//           dp: {required: "This field is required!"}
//       }
//   })
});


   $(document).ready(function () {
     $(window).scroll(function () {
       if ($(this).scrollTop() > 200) {
         $("#scrollToTop").fadeIn();
       } else {
         $("#scrollToTop").fadeOut();
       }
     });

     $("#scrollToTop").click(function () {
       $("html, body").animate({ scrollTop: 0 }, 200);
       return false;
     });
   });