<?php
require_once 'config/db.php';

$services = $pdo->query("SELECT * FROM services ORDER BY id DESC")->fetchAll();
$portfolio = $pdo->query("SELECT * FROM portfolio ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevelopersHub - Digital Agency</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #1E293B; }
    .navbar { background: white !important; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 15px 0; }
    .navbar-brand { font-size: 1.8rem; font-weight: 700; background: linear-gradient(135deg, #FF6B35 0%, #7C3AED 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .navbar-nav .nav-link { font-weight: 500; color: #1E293B !important; margin: 0 10px; transition: color 0.3s; }
    .navbar-nav .nav-link:hover { color: #FF6B35 !important; }
    .btn-gradient { background: linear-gradient(135deg, #FF6B35 0%, #7C3AED 100%); color: white; border: none; padding: 10px 25px; border-radius: 50px; font-weight: 500; transition: all 0.3s; }
    .btn-gradient:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(255, 107, 53, 0.4); color: white; }
    .hero { background: linear-gradient(135deg, #1E293B 0%, #0F172A 100%); color: white; padding: 150px 0 100px; margin-top: 76px; }
    .hero h1 { font-size: 3.5rem; font-weight: 700; margin-bottom: 20px; }
    .gradient-text { background: linear-gradient(135deg, #FF6B35 0%, #7C3AED 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    section { padding: 80px 0; }
    .section-title { text-align: center; font-size: 2.5rem; font-weight: 700; margin-bottom: 15px; color: #1E293B; }
    .section-subtitle { text-align: center; color: #FF6B35; margin-bottom: 50px; font-size: 1.1rem; }
    .service-card { background: white; border-radius: 15px; padding: 30px; text-align: center; box-shadow: 0 5px 20px rgba(0,0,0,0.08); transition: all 0.3s; height: 100%; margin-bottom: 30px; }
    .service-card:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
    .service-icon { width: 80px; height: 80px; background: linear-gradient(135deg, #FF6B35 0%, #7C3AED 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
    .service-icon i { font-size: 2.5rem; color: white; }
    .service-card h4 { font-size: 1.3rem; font-weight: 600; margin: 15px 0; }
    .service-card p { color: #64748B; margin-bottom: 20px; }
    .service-price { font-size: 1.5rem; font-weight: 700; color: #FF6B35; margin-bottom: 15px; }
    .text-primary { color: #FF6B35 !important; }
    .btn-outline-primary { border: 2px solid #FF6B35; color: #FF6B35; background: transparent; padding: 8px 20px; border-radius: 50px; transition: all 0.3s; }
    .btn-outline-primary:hover { background: linear-gradient(135deg, #FF6B35 0%, #7C3AED 100%); border-color: transparent; color: white; }
    .portfolio-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.08); transition: all 0.3s; margin-bottom: 30px; }
    .portfolio-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
    .portfolio-card img { width: 100%; height: 220px; object-fit: cover; }
    .portfolio-content { padding: 20px; }
    .portfolio-content h5 { font-size: 1.2rem; font-weight: 600; margin-bottom: 10px; }
    .contact-section { background: linear-gradient(135deg, #FF6B35 0%, #7C3AED 100%); color: white; }
    .contact-form { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
    .form-control { border: 1px solid #ddd; border-radius: 10px; padding: 12px; margin-bottom: 20px; }
    .form-control:focus { border-color: #FF6B35; box-shadow: 0 0 0 0.2rem rgba(255, 107, 53, 0.25); }
    .footer { background: #0F172A; color: white; padding: 60px 0 20px; }
    .footer h5 { margin-bottom: 20px; font-weight: 600; }
    .footer a { color: rgba(255,255,255,0.7); text-decoration: none; transition: color 0.3s; }
    .footer a:hover { color: #FF6B35; }
    .social-links a { display: inline-block; width: 35px; height: 35px; background: rgba(255,255,255,0.1); border-radius: 50%; text-align: center; line-height: 35px; margin-right: 10px; color: white; transition: all 0.3s; }
    .social-links a:hover { background: linear-gradient(135deg, #FF6B35 0%, #7C3AED 100%); transform: translateY(-3px); }
    .footer ul { list-style: none; padding: 0; }
    .footer ul li { margin-bottom: 10px; }
    .footer-bottom { text-align: center; padding-top: 30px; margin-top: 30px; border-top: 1px solid rgba(255,255,255,0.1); }
    .modal-content { border-radius: 15px; }
    .modal-header { background: linear-gradient(135deg, #FF6B35 0%, #7C3AED 100%); color: white; border-radius: 15px 15px 0 0; }
    @media (max-width: 768px) { .hero h1 { font-size: 2rem; } section { padding: 50px 0; } .section-title { font-size: 2rem; } .contact-form { margin-top: 30px; padding: 20px; } }
    .bg-light { background-color: #F8FAFC !important; }
    .btn-outline-light { border: 2px solid white; background: transparent; color: white; padding: 10px 25px; border-radius: 50px; text-decoration: none; }
    .btn-outline-light:hover { background: white; color: #FF6B35; }
    .services-slider-container { position: relative; display: flex; align-items: center; gap: 15px; }
    .services-slider { flex: 1; overflow: hidden; border-radius: 15px; }
    .services-wrapper { display: flex; transition: transform 0.5s ease; gap: 25px; }
    .service-slide-item { flex: 0 0 calc(33.333% - 17px); min-width: calc(33.333% - 17px); }
    .service-img { width: 100%; height: 180px; object-fit: cover; border-radius: 12px; margin-bottom: 20px; }
    .services-slider-dots { text-align: center; margin-top: 30px; }
    .services-dot { display: inline-block; width: 10px; height: 10px; background: #ccc; border-radius: 50%; margin: 0 6px; cursor: pointer; transition: all 0.3s; }
    .services-dot.active { background: linear-gradient(135deg, #FF6B35 0%, #7C3AED 100%); width: 25px; border-radius: 10px; }
    .services-slider-container .slider-btn { background: linear-gradient(135deg, #FF6B35 0%, #7C3AED 100%); color: white; border: none; width: 45px; height: 45px; border-radius: 50%; cursor: pointer; transition: all 0.3s; z-index: 10; }
    .services-slider-container .slider-btn:hover { transform: scale(1.1); box-shadow: 0 5px 15px rgba(255,107,53,0.4); }
    @media (max-width: 992px) { .service-slide-item { flex: 0 0 calc(50% - 13px); min-width: calc(50% - 13px); } }
    @media (max-width: 768px) { .service-slide-item { flex: 0 0 100%; min-width: 100%; } }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">DevelopersHub</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
    <li class="nav-item"><a class="nav-link" href="#portfolio">Portfolio</a></li>
    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
    <li class="nav-item"><a class="nav-link" href="admin/login.php">Admin</a></li>
    <li class="nav-item"><a class="nav-link" href="client/login.php" style="color: #FF6B35 !important;">
        <i class="fas fa-user"></i> Client Portal
    </a></li>
</ul>
                <button class="btn-gradient ms-3" onclick="openBookingModal()">Get Started</button>
            </div>
        </div>
    </nav>

    <section id="home" class="hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h1>We Create <span class="gradient-text">Digital Excellence</span></h1>
                    <p class="lead">Transform your business with cutting-edge web solutions and digital strategies</p>
                    <button class="btn-gradient btn-lg" onclick="openBookingModal()">Start a Project</button>
                    <a href="#services" class="btn-outline-light ms-3">Explore Services</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title">Our Services</h2>
            <p class="section-subtitle">What we offer to help your business grow</p>
            <div class="services-slider-container">
                <button class="slider-btn services-prev-btn" id="servicesPrevBtn"><i class="fas fa-chevron-left"></i></button>
                <div class="services-slider" id="servicesSlider">
                    <div class="services-wrapper" id="servicesWrapper">
                        <?php foreach($services as $service): ?>
                        <div class="service-slide-item">
                            <div class="service-card">
                                <?php if(!empty($service['image'])): ?>
                                    <img src="<?php echo $service['image']; ?>" class="service-img" alt="<?php echo $service['title']; ?>">
                                <?php endif; ?>
                                <div class="service-icon"><i class="fas <?php echo !empty($service['icon']) ? $service['icon'] : 'fa-code'; ?>"></i></div>
                                <h4><?php echo htmlspecialchars($service['title']); ?></h4>
                                <p><?php echo htmlspecialchars(substr($service['description'], 0, 100)); ?>...</p>
                                <?php if(!empty($service['price'])): ?><div class="service-price">$<?php echo $service['price']; ?></div><?php endif; ?>
                                <button class="btn btn-outline-primary" onclick="openBookingModal()">Get Quote</button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <button class="slider-btn services-next-btn" id="servicesNextBtn"><i class="fas fa-chevron-right"></i></button>
            </div>
            <div class="services-slider-dots" id="servicesSliderDots"></div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="py-5">
        <div class="container">
            <h2 class="section-title">Our Recent Work</h2>
            <p class="section-subtitle">Some of our best projects</p>
            <div class="owl-carousel portfolio-carousel">
                <?php foreach($portfolio as $project): ?>
                <div class="portfolio-card">
                    <?php if(!empty($project['image'])): ?>
                        <img src="<?php echo $project['image']; ?>" alt="<?php echo $project['title']; ?>">
                    <?php else: ?>
                        <div style="height: 250px; background: linear-gradient(135deg, #FF6B35 0%, #7C3AED 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-code fa-3x text-white"></i>
                        </div>
                    <?php endif; ?>
                    <div class="portfolio-content">
                        <h5><?php echo htmlspecialchars($project['title']); ?></h5>
                        <p><?php echo htmlspecialchars(substr($project['description'], 0, 80)); ?>...</p>
                        <button class="btn btn-sm btn-outline-primary" onclick="viewProject(<?php echo $project['id']; ?>)"><i class="fas fa-eye"></i> View Project</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="carousel-nav text-center mt-4">
                <button class="btn btn-outline-primary btn-prev"><i class="fas fa-chevron-left"></i> Prev</button>
                <span class="mx-3 carousel-counter">1 / <?php echo max(1, ceil(count($portfolio) / 3)); ?></span>
                <button class="btn btn-outline-primary btn-next">Next <i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <h2 class="section-title" style="color: white; text-align: left;">Let's Work Together</h2>
                    <p>Have a project in mind? We'd love to hear about it.</p>
                    <div class="mt-4">
                        <p><i class="fas fa-map-marker-alt me-2"></i>I&T center, Office No.7 Second Floor Khumrial Center , G-8/4 Islamabad, 44000</p>
                        <p><i class="fas fa-phone me-2"></i>051-8447063</p>
                        <p><i class="fas fa-envelope me-2"></i> info@developershub.com</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="contact-form">
                        <form action="app/contact_handler.php" method="POST">
                            <div class="row">
                                <div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Your Name" required></div>
                                <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Your Email" required></div>
                                <div class="col-12"><input type="text" name="phone" class="form-control" placeholder="Phone Number"></div>
                                <div class="col-12"><textarea name="message" class="form-control" rows="5" placeholder="Your Message" required></textarea></div>
                                <div class="col-12"><button type="submit" class="btn-gradient w-100">Send Message</button></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5>DevelopersHub</h5>
                    <p>Creating digital experiences that inspire and deliver results.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Quick Links</h5>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#portfolio">Portfolio</a></li>
                        <li><a href="#contact">Contact</a></li>
                        <li><a href="admin/login.php">Admin Panel</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Services</h5>
                    <ul><li><a href="#">Web Development</a></li><li><a href="#">Mobile Apps</a></li><li><a href="#">Digital Marketing</a></li><li><a href="#">UI/UX Design</a></li></ul>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5>Newsletter</h5>
                    <p>Subscribe for updates</p>
                    <input type="email" class="form-control" placeholder="Your email" style="background: rgba(255,255,255,0.1); border: none; color: white;">
                </div>
            </div>
            <div class="footer-bottom"><p>&copy; 2024 DevelopersHub. All rights reserved. | Designed with <i class="fas fa-heart" style="color: #ff6b6b;"></i> by DevelopersHub</p></div>
        </div>
    </footer>

    <!-- Booking Modal -->
    <div class="modal fade" id="bookingModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Schedule Consultation</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <form action="app/booking_handler.php" method="POST">
                        <input type="text" name="client_name" class="form-control" placeholder="Your Name" required>
                        <input type="email" name="client_email" class="form-control" placeholder="Email" required>
                        <input type="tel" name="client_phone" class="form-control" placeholder="Phone">
                        <div class="row"><div class="col-md-6"><input type="date" name="appointment_date" class="form-control" required></div><div class="col-md-6"><input type="time" name="appointment_time" class="form-control" required></div></div>
                        <select name="service_type" class="form-control"><option value="Web Development">Web Development</option><option value="Mobile App">Mobile App</option><option value="Digital Marketing">Digital Marketing</option></select>
                        <textarea name="message" class="form-control" rows="3" placeholder="Additional Information"></textarea>
                        <button type="submit" class="btn-gradient w-100">Book Appointment</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Project View Modal -->
    <div class="modal fade" id="projectModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title" id="projectModalTitle">Project Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="text-center" id="projectModalLoading"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i><p>Loading...</p></div>
                    <div id="projectModalContent" style="display: none;">
                        <img id="projectModalImage" src="" class="img-fluid rounded mb-3" style="width:100%; max-height:350px; object-fit: cover;">
                        <h4 id="projectModalTitle2"></h4>
                        <p id="projectModalDescription"></p>
                        <hr><p><strong>Project ID:</strong> <span id="projectModalId"></span></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="window.location.href='#contact'">Request Quote</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <script>
    // Portfolio Carousel
    $(document).ready(function(){
        $(".portfolio-carousel").owlCarousel({
            loop: true, margin: 20, nav: false, dots: true, autoplay: true, autoplayTimeout: 5000, autoplayHoverPause: true,
            responsive: { 0: { items: 1 }, 768: { items: 2 }, 992: { items: 3 } }
        });
        $(".btn-prev").click(function(){ $(".portfolio-carousel").trigger("prev.owl.carousel"); updateCounter(); });
        $(".btn-next").click(function(){ $(".portfolio-carousel").trigger("next.owl.carousel"); updateCounter(); });
        function updateCounter() {
            var current = $(".portfolio-carousel").find(".owl-item.active").length;
            var total = $(".portfolio-carousel").find(".owl-dot").length;
            $(".carousel-counter").text(current + " / " + total);
        }
        updateCounter();
        $(".portfolio-carousel").on("changed.owl.carousel", function(){ updateCounter(); });
    });

    // Services Slider
    function initServicesSlider() {
        const servicesWrapper = document.getElementById('servicesWrapper');
        const servicesPrevBtn = document.getElementById('servicesPrevBtn');
        const servicesNextBtn = document.getElementById('servicesNextBtn');
        const servicesDotsContainer = document.getElementById('servicesSliderDots');
        if (!servicesWrapper) return;
        const serviceSlides = document.querySelectorAll('.service-slide-item');
        if (serviceSlides.length === 0) return;
        let servicesCurrentIndex = 0, servicesSlidesToShow = 3, servicesTotalSlides = serviceSlides.length;
        function updateServicesSlidesToShow() {
            if (window.innerWidth < 768) servicesSlidesToShow = 1;
            else if (window.innerWidth < 992) servicesSlidesToShow = 2;
            else servicesSlidesToShow = 3;
            if (servicesCurrentIndex > servicesTotalSlides - servicesSlidesToShow) servicesCurrentIndex = Math.max(0, servicesTotalSlides - servicesSlidesToShow);
            updateServicesSlider();
            createServicesDots();
        }
        function updateServicesSlider() {
            const slideWidth = serviceSlides[0]?.offsetWidth + 25 || 0;
            servicesWrapper.style.transform = `translateX(${-(servicesCurrentIndex * slideWidth)}px)`;
            updateServicesActiveDot();
        }
        function createServicesDots() {
            if (!servicesDotsContainer) return;
            const totalDots = Math.ceil(servicesTotalSlides / servicesSlidesToShow);
            servicesDotsContainer.innerHTML = '';
            for (let i = 0; i < totalDots; i++) {
                const dot = document.createElement('div');
                dot.classList.add('services-dot');
                dot.addEventListener('click', (function(index) {
                    return function() {
                        servicesCurrentIndex = index * servicesSlidesToShow;
                        if (servicesCurrentIndex > servicesTotalSlides - servicesSlidesToShow) servicesCurrentIndex = servicesTotalSlides - servicesSlidesToShow;
                        if (servicesCurrentIndex < 0) servicesCurrentIndex = 0;
                        updateServicesSlider();
                    };
                })(i));
                servicesDotsContainer.appendChild(dot);
            }
            updateServicesActiveDot();
        }
        function updateServicesActiveDot() {
            const dots = document.querySelectorAll('.services-dot');
            const activeDotIndex = Math.floor(servicesCurrentIndex / servicesSlidesToShow);
            dots.forEach((dot, index) => { dot.classList.toggle('active', index === activeDotIndex); });
        }
        function nextServicesSlide() {
            const maxIndex = servicesTotalSlides - servicesSlidesToShow;
            if (servicesCurrentIndex < maxIndex) servicesCurrentIndex++;
            else servicesCurrentIndex = 0;
            updateServicesSlider();
        }
        function prevServicesSlide() {
            if (servicesCurrentIndex > 0) servicesCurrentIndex--;
            else servicesCurrentIndex = servicesTotalSlides - servicesSlidesToShow;
            updateServicesSlider();
        }
        if (servicesPrevBtn) servicesPrevBtn.addEventListener('click', prevServicesSlide);
        if (servicesNextBtn) servicesNextBtn.addEventListener('click', nextServicesSlide);
        window.addEventListener('resize', updateServicesSlidesToShow);
        updateServicesSlidesToShow();
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initServicesSlider);
    else initServicesSlider();

    // Booking Modal
    function openBookingModal() {
        new bootstrap.Modal(document.getElementById('bookingModal')).show();
    }

    // View Project Function
    function viewProject(projectId) {
        document.getElementById('projectModalLoading').style.display = 'block';
        document.getElementById('projectModalContent').style.display = 'none';
        new bootstrap.Modal(document.getElementById('projectModal')).show();
        fetch('app/get_project.php?id=' + projectId)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('projectModalImage').src = data.project.image;
                    document.getElementById('projectModalTitle2').innerHTML = data.project.title;
                    document.getElementById('projectModalTitle').innerHTML = data.project.title;
                    document.getElementById('projectModalDescription').innerHTML = data.project.description;
                    document.getElementById('projectModalId').innerHTML = data.project.id;
                    document.getElementById('projectModalLoading').style.display = 'none';
                    document.getElementById('projectModalContent').style.display = 'block';
                } else {
                    document.getElementById('projectModalLoading').innerHTML = '<p class="text-danger">Error loading project</p>';
                }
            })
            .catch(error => {
                document.getElementById('projectModalLoading').innerHTML = '<p class="text-danger">Network error</p>';
            });
    }

    // Alert messages
    const urlParams = new URLSearchParams(window.location.search);
    if(urlParams.has('msg') && urlParams.get('msg') === 'success') alert('Message sent successfully! We\'ll contact you soon.');
    if(urlParams.has('booking') && urlParams.get('booking') === 'success') alert('Appointment booked successfully! We\'ll confirm shortly.');
    </script>
</body>
</html>