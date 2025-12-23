(function ($) {
    "use strict";

    // Spinner
    var spinner = function () {
        setTimeout(function () {
            if ($('#spinner').length > 0) {
                $('#spinner').removeClass('show');
            }
        }, 1);
    };
    spinner();
    
    
    // Initiate the wowjs
    new WOW().init();


    // Sticky Navbar
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('.sticky-top').addClass('shadow-sm').css('top', '0px');
        } else {
            $('.sticky-top').removeClass('shadow-sm').css('top', '-150px');
        }
    });
    
    
    // Back to top button
    $(window).scroll(function () {
        if ($(this).scrollTop() > 100) {
            $('.back-to-top').fadeIn('slow');
        } else {
            $('.back-to-top').fadeOut('slow');
        }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
        return false;
    });


    // Header carousel
    $(".header-carousel").owlCarousel({
        items: 1,
        autoplay: true,
        smartSpeed: 1000,
        loop: true,
        dots: false,
        nav : true,
        navText : [
            '<i class="bi bi-arrow-left"></i>',
            '<i class="bi bi-arrow-right"></i>'
        ]
    });


    // Facts counter
    $('[data-toggle="counter-up"]').counterUp({
        delay: 10,
        time: 2000
    });


    // Testimonials carousel
    $(".testimonial-carousel").owlCarousel({
        autoplay: false,
        smartSpeed: 1000,
        margin: 25,
        loop: true,
        center: true,
        dots: false,
        nav: true,
        navText : [
            '<i class="bi bi-chevron-left"></i>',
            '<i class="bi bi-chevron-right"></i>'
        ],
        responsive: {
            0:{
                items:1
            },
            768:{
                items:2
            },
            992:{
                items:3
            }
        }
    });
    
})(jQuery);

// Custom js
function openModal(src){
    document.getElementById("imageModal").style.display = "flex";
    document.getElementById("modalImg").src = src;
}

function closeModal(){
    document.getElementById("imageModal").style.display = "none";
}

function openVideoModal(src) {
    let video = document.getElementById('modalVideo');
    video.src = src;
    document.getElementById('videoModal').style.display = 'flex';
}

function closeVideoModal() {
    let video = document.getElementById('modalVideo');
    video.pause();
    video.src = '';
    document.getElementById('videoModal').style.display = 'none';
}

//contact from validation and submit 
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        let valid = true;

        document.getElementById('name_error').innerText = '';
        document.getElementById('email_error').innerText = '';
        document.getElementById('phone_error').innerText = '';
        document.getElementById('subject_error').innerText = '';
        document.getElementById('message_error').innerText = '';

        let name = document.getElementById('name').value.trim();
        let email = document.getElementById('email').value.trim();
        let phone = document.getElementById('phone').value.trim();
        let subject = document.getElementById('subject').value.trim();
        let message = document.getElementById('message').value.trim();

        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        let phonePattern = /^[0-9]{10}$/;

        if(name === ''){
            document.getElementById('name_error').innerText = 'Name is required';
            valid = false;
        }

        if(email === ''){
            document.getElementById('email_error').innerText = 'Email is required';
            valid = false;
        }
        if(phone === ''){
            document.getElementById('phone_error').innerText = 'Phone is required';
            valid = false;
        }

        if(subject === ''){
            document.getElementById('subject_error').innerText = 'Subject is required';
            valid = false;
        }
        if(message === ''){
            document.getElementById('message_error').innerText = 'Message is required';
            valid = false;
        }
        if(!valid){
            e.preventDefault(); // Prevent form submission
        }

    });
});

    setTimeout(function () {
        let alert = document.getElementById('successAlert');
        if (alert) {
            let bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 5000);

    setTimeout(function () {
        let alert = document.getElementById('errorAlert');
        if (alert) {
            let bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 5000);
