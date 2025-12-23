document.addEventListener("DOMContentLoaded", function () {
    const successAlert = document.getElementById('successAlert');

    if (successAlert) {
        setTimeout(function () {
            successAlert.style.transition = "opacity 0.5s ease";
            successAlert.style.opacity = "0";

            setTimeout(function () {
                successAlert.remove();
            }, 500);
        }, 5000); // 5 seconds
    }
});

//image preview for service create and edit page
document.getElementById('imageInput').addEventListener('change', function (event) {
    const preview = document.getElementById('imagePreview');
    const file = event.target.files[0];

    if (file) {
        const reader = new FileReader();

        reader.onload = function (e) {
            preview.src = e.target.result; // selected image show
        };

        reader.readAsDataURL(file);
    } else {
        preview.src = "https://t4.ftcdn.net/jpg/05/97/47/95/360_F_597479556_7bbQ7t4Z8k3xbAloHFHVdZIizWK1PdOo.jpg";
    }

});




