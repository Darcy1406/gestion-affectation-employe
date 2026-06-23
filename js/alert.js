// $('.btn_submit').on('click', function(){
//     $('.alert').removeClass("hide");
//     $('.alert').addClass("show");
// });

$('.close_alert').on('click', function(){
    $('.alert').removeClass("show");
    $('.alert').addClass("hide");
});

setTimeout(function(){
    $('.alert').removeClass("show");
    $('.alert').addClass("hide");
}, 2000);