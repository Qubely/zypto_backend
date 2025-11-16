$(document).ready(function(){
    if($("#frmAdminUserLogin").length > 0) {
        let rules = {
            email: {
                required: true,
                email: true,
            },
            password:{
                required: true,
                minlength: 8,
            },
        };
        PX?.ajaxRequest({
            element: "frmAdminUserLogin",
            validation: true,
            script: "admin/login",
            rules,
            afterSuccess: {
                type: "inflate_redirect_response_data",
            }
        });
        //vpx_attach
    }

    const images = JSON.parse($("#items").val());

    let currentIndex = 0;
    const imageElement = $('#login_bgs');
    const changeInterval = 3000; // 3 seconds

    function changeImage() {
        currentIndex = (currentIndex + 1) % images.length;
        imageElement.fadeOut(500, function () {
            imageElement.attr('src', images[currentIndex]).fadeIn(500);
        });
    }

    setInterval(changeImage, changeInterval);
})
