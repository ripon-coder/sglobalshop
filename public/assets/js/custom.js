$('#sCartBtn').click(function(){
	$("#sCatMenu").removeClass('active');
 	$("#sCatMenu").addClass('d-none');
 	$(".nav-user-menu-wrap").removeClass('active');
});
$('.dropdown-toggle').click(function(){
	$("#sCatMenu").removeClass('active');
 	$("#sCatMenu").addClass('d-none');
 	$(".nav-user-menu-wrap").removeClass('active');
});


// Nav Category Menu Toggle
$('#sCatMenuTBtn').click(function(e){
	e.stopPropagation();
	$('.dropdown-menu').removeClass('show');
	$(".nav-user-menu-wrap").removeClass('active');

    $('#sCatMenu').toggleClass('active');
    $('#sCatMenu').toggleClass('d-none');
});
$("#sCatMenu").on("click", function (event) {
  event.stopPropagation();
});
$(document).on("click", function () {
  $("#sCatMenu").removeClass('active');
  $("#sCatMenu").addClass('d-none');
});

// Nav User Menu Toggle
$('.user-menu-toggle-btn').click(function(e){
    e.preventDefault();
    e.stopPropagation();
    $('.dropdown-menu').removeClass('show');
    $("#sCatMenu").removeClass('active');
 	$("#sCatMenu").addClass('d-none');

    $(this).closest('.user-navs').find('.nav-user-menu-wrap').toggleClass('active');
});

$(".nav-user-menu-wrap").on("click", function (event) {
  event.stopPropagation();
});
$(document).on("click", function () {
  $(".nav-user-menu-wrap").removeClass('active');
});