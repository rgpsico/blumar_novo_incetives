$(document).ready(function(){

  $(".menu_top").mouseenter(function () {
    $(".line_burg").css("background", "#e89127");
    setTimeout(function () {
      $(".line_burg02").css("background", "#e89127");
    }, 150);
    setTimeout(function () {
      $(".line_burg03").css("background", "#e89127");
    }, 300);
  });
  $(".menu_top").mouseleave(function () {
    $(".line_burg03").css("background", "#fff");
    setTimeout(function () {
      $(".line_burg02").css("background", "#fff");
    }, 150);
    setTimeout(function () {
      $(".line_burg").css("background", "#fff");
    }, 300);
  });

  $(".menu_top").click(function(){
    $(".open_menu").animate({
      right: '0',
    });
  });
   $(".close_menu").click(function(){
    $(".open_menu").animate({
      right: '-50vw',
    });
  });
});
