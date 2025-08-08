$(document).ready(function () {
    $(".menu-toggle").on("click", function () {
        $("ul").toggleClass("active");
        $(this).toggleClass("menu-open");
    });
    $(".link").on("click", function () {
        $(".link").removeClass("mark");
        $(this).addClass("mark");
    })
    // $(window).on('resize', function () {
    //     if ($(window).width() > 991) {
    //         location.reload();
    //     }
    // });


    // regiester-page-start

    $("#password").passwordStrength();

    $(document).on('change click keyup input', function () {
        $('.alert').fadeOut(1000); // يخفي العنصر خلال ثانية
    });
    // regiester-page-end


    const $myTextarea = $('textarea'); // الحصول على عنصر الـ textarea باستخدام jQuery
    const defaultText = $myTextarea.data('default-text'); // قراءة النص الافتراضي من خاصية data-

    // عند التركيز (focus) على الـ textarea
    $myTextarea.on('focus', function () {
        if ($(this).val() === defaultText) {
            $(this).val(''); // إفراغ الـ textarea
        }})
    

});