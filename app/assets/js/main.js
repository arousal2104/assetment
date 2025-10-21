$(document).ready(function() {
  //---------------------------------
  // SP時横スクロール UI
  //---------------------------------

  new ScrollHint('.scroll', {
    i18n: {
      scrollable: '横スクロールできます'
    }
  });
  
  //---------------------------------
  // Smooth Scrolling
  //---------------------------------

  // $('a[href^="#"]').click(function(){

  //   var the_id = $(this).attr("href");

  //   $('html, body').animate({
  //     scrollTop:$(the_id).offset().top-50
  //   }, 'slow');

  //   return false;
  // });

});


//--------------------------------------
//　header　演出
//--------------------------------------

$(function(){
  var pos = 0;
  var header = $('header');
  
  $(window).on('scroll', function(){
    if($(this).scrollTop() < pos || $(this).scrollTop() < 400){
      header.removeClass('hide');
    }else{
      header.addClass('hide');
    }
    pos = $(this).scrollTop();
  });
});


//---------------------------------
// current
//---------------------------------
jQuery(function () {
  var currentPath = location.pathname.replace(/\/$/, ''); // URL末尾のスラッシュを除去

  // ① 通常のリンクに current を付与
  jQuery("header .in__box--nav ul li > a, header .mega__box--list a, header .in__box--aside ul li > a").each(function () {
    var hrefPath = this.pathname.replace(/\/$/, '');
    if (hrefPath === currentPath) {
      jQuery(this).addClass("current");

      // メガメニュー内の場合、親要素にも current を付与
      var isFeaturePage = jQuery(this).closest(".mega__box").length > 0;
      if (isFeaturePage) {
        jQuery(this).closest("li.parent").find(".mega__ttl").addClass("current");
        jQuery(this).closest("li.parent").find("span.arrow").addClass("current");
      }
    }
  });

  // ② asideの親 li に current を付ける処理
  jQuery("header .in__box--aside ul li.parent").each(function () {
    var $parentLi = jQuery(this);
    var isMatch = false;

    $parentLi.find("a").each(function () {
      if (this.pathname.replace(/\/$/, '') === currentPath) {
        isMatch = true;
        return false; // break
      }
    });

    if (isMatch) {
      $parentLi.children("span").addClass("current");
    }
  });

  // ③ 「シリーズ」に current を付与する条件：/lending/, /ac/, /is/ のいずれかで始まる
  if (
    currentPath.startsWith("/lending") ||
    currentPath.startsWith("/ac") ||
    currentPath.startsWith("/is")
  ) {
    jQuery("header .in__box--aside ul li.parent.gen > span").addClass("current");
  } else {
    jQuery("header .in__box--aside ul li.parent.gen > span").removeClass("current");
  }
});



//--------------------------------------
//　アコーディオンメニュー
//--------------------------------------

(function ($) {
  $(function () {
    $('#nav-toggle').on('click', function () {
      $('header').toggleClass('open');
      $('#gloval-nav').slideToggle();
    });

    $(document).on('click', function (e) {
      var $target = $(e.target);
      if (!$target.closest('header').length) {
        if ($('header').hasClass('open')) {
          $('header').removeClass('open');
          $('#gloval-nav').slideUp();
        }
      }
    });
  });
})(jQuery);


//--------------------------------------
//　メガメニュー時、黒いマスク
//--------------------------------------

$(document).ready(function () {
  $('header .parent').hover(
    function () {
      $('body').addClass('overlay');
    },
    function () {
      $('body').removeClass('overlay');
    }
  );
});


//--------------------------------------
//　アニメーション　ふわっと演出
//--------------------------------------
// window.onload = function() {
//   scroll_effect();

//   $(window).scroll(function(){
//    scroll_effect();
//   });

//   function scroll_effect(){
//    $('.fadein').each(function(){
//     var elemPos = $(this).offset().top;
//     var scroll = $(window).scrollTop();
//     var windowHeight = $(window).height();
//     if (scroll > elemPos - windowHeight){
//      $(this).addClass('scrollin');
//     }
//    });
//   }
// };


//--------------------------------------
//　loop-slick
//--------------------------------------

// $(document).ready(function() {
//   $('#loop-slick').slick({
//       arrows: false,
//       autoplay: true,
//       autoplaySpeed: 1,
//       cssEase: 'linear',
//       speed: 5000,
//       slidesToShow: 7,
//       slidesToScroll: 1,
//       responsive: [
//         {
//           breakpoint: 769, // 768px以下のサイズに適用
//           settings: {
//           slidesToShow: 4,
//           },
//         },
//         {
//           breakpoint: 400, // 399px以下のサイズに適用
//           settings: {
//           slidesToShow: 2,
//           },
//         },
//       ],
//   });
// });


//--------------------------------------
//　wp-slick
//--------------------------------------

$(document).ready(function() {
  $('#wp-slick').slick({
    arrows: true,
    autoplay: true,
    slidesToShow: 1,
    slidesToScroll: 1,
  });
});



//--------------------------------------
//　faq　プルダウン
//--------------------------------------

$(document).ready(function(){
  $(".question").on("click", function() {
    $(this).toggleClass('open');
    $(this).next().slideToggle(400);
  });
});


//--------------------------------------
//　バナー　追従
//--------------------------------------

// $(function(){
//   var scrollStart = $('.show').offset().top;
//   var scrollEnd = $('.hide').offset().top;
//   var distance = 0;

//   $(document).scroll(function(){
//     distance = $(this).scrollTop();

//     if (scrollStart <= distance) {
//       $('.floating').addClass('fixed');
//     } else if (scrollStart >= distance) {
//       $('.floating').removeClass('fixed');
//     }

//     if (scrollEnd <= distance) {
//       $('.floating').fadeOut();
//     } else{
//       $('.floating').fadeIn();
//     }
//   });      
// });

// var modalWrapper = document.querySelector('.modal-wrapper');
// var images = document.querySelectorAll('.image');
// var modalImage = document.querySelector('.modal-image');

// images.forEach(function(image) {
//   image.addEventListener('click', function() {
//     modalWrapper.classList.add('show');
//     modalImage.classList.add('show');

//     var imageSrc = image.getAttribute('data-src');
//     modalImage.src = imageSrc;
//   });
// });

// modalWrapper.addEventListener('click', function() {
//   if (this.classList.contains('show')) {
//     this.classList.remove('show');
//     modalImage.classList.remove('show');
//   }
// });


$(window).on('load', function(){
  //---------------------------------
  // AOS
  //---------------------------------
  AOS.init({
    offset: 120, //初期値
    delay: 0, //初期値
    anchor: 'top-bottom', //初期値
    duration: 1000, //初期値　400
    easing: 'ease', //初期値
    once: true, //初期値　false
  });
});