// Smooth scrolling
$(document).ready(function() {
    $('a[href^="#"]').on('click', function(e) {
        e.preventDefault();
        var target = $(this.hash);
        if (target.length) {
            $('html, body').animate({
                scrollTop: target.offset().top - 70
            }, 1000);
        }
    });
});

// Navbar background change on scroll
$(window).scroll(function() {
    if ($(this).scrollTop() > 50) {
        $('.glass-nav').css('background', 'rgba(255, 255, 255, 0.98)');
    } else {
        $('.glass-nav').css('background', 'rgba(255, 255, 255, 0.95)');
    }
});

// Counter animation
function animateCounter() {
    $('.counter').each(function() {
        var $this = $(this);
        var countTo = $this.text();
        $({ countNum: 0 }).animate({
            countNum: countTo
        }, {
            duration: 2000,
            easing: 'swing',
            step: function() {
                $this.text(Math.floor(this.countNum));
            },
            complete: function() {
                $this.text(countTo);
            }
        });
    });
}

// Trigger counter when in viewport
$(window).scroll(function() {
    var $stats = $('.stats-container');
    var statsOffset = $stats.offset().top;
    var scrollPos = $(window).scrollTop() + $(window).height();
    
    if (scrollPos > statsOffset && !$stats.hasClass('animated')) {
        $stats.addClass('animated');
        animateCounter();
    }
});

// Alert messages
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.has('msg')) {
    showAlert(urlParams.get('msg'));
}

if (urlParams.has('booking')) {
    showBookingAlert(urlParams.get('booking'));
}

function showAlert(type) {
    if (type === 'success') {
        showNotification('Message sent successfully! We\'ll contact you soon.', 'success');
    } else if (type === 'error') {
        showNotification('Error sending message. Please try again.', 'error');
    }
}

function showBookingAlert(type) {
    if (type === 'success') {
        showNotification('Appointment booked successfully! We\'ll confirm shortly.', 'success');
    } else if (type === 'error') {
        showNotification('Error booking appointment. Please try again.', 'error');
    }
}

function showNotification(message, type) {
    var notification = $('<div class="notification ' + type + '">' + message + '</div>');
    $('body').append(notification);
    notification.fadeIn(300);
    
    setTimeout(function() {
        notification.fadeOut(300, function() {
            notification.remove();
        });
    }, 5000);
}

// Modal functions
function openBookingModal() {
    var modal = new bootstrap.Modal(document.getElementById('bookingModal'));
    modal.show();
}

// Form submission with animation
$('#contactForm, #bookingForm').on('submit', function(e) {
    var btn = $(this).find('button[type="submit"]');
    var originalText = btn.html();
    btn.html('<i class="fas fa-spinner fa-spin"></i> Sending...').prop('disabled', true);
    
    setTimeout(function() {
        btn.html(originalText).prop('disabled', false);
    }, 2000);
});

// Add notification styles
var style = $('<style>\
    .notification {\
        position: fixed;\
        top: 20px;\
        right: 20px;\
        padding: 15px 25px;\
        border-radius: 10px;\
        color: white;\
        font-weight: 500;\
        z-index: 9999;\
        display: none;\
        animation: slideIn 0.3s ease;\
    }\
    .notification.success {\
        background: linear-gradient(135deg, #00b09b, #96c93d);\
    }\
    .notification.error {\
        background: linear-gradient(135deg, #ff416c, #ff4b2b);\
    }\
    @keyframes slideIn {\
        from {\
            transform: translateX(100%);\
            opacity: 0;\
        }\
        to {\
            transform: translateX(0);\
            opacity: 1;\
        }\
    }\
</style>');

$('head').append(style);

// Parallax effect on hero
$(window).mousemove(function(e) {
    var moveX = (e.pageX * -1/50);
    var moveY = (e.pageY * -1/50);
    $('.hero-animation').css({
        'transform': 'translate(' + moveX + 'px, ' + moveY + 'px)'
    });
});