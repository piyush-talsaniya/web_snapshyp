<?php
$page_title = "Home | Snapshpy";
include 'includes/header.php';
?>
<!-- Banner One Start -->
<section class="banner-one" id="track_box">
    <!-- ✅ Background Slider -->
    <div class="banner-slider">
        <div class="banner-slide active" style="background-image: url('assets/images/resources/banner-1.jpg');">
        </div>
        <div class="banner-slide" style="background-image: url('assets/images/resources/banner-2.jpg');">
        </div>
        <div class="banner-slide" style="background-image: url('assets/images/resources/banner-3.jpg');">
        </div>
    </div>

    <!-- <div class="banner-one__pattern" style="background-image: url(assets/images/shapes/banner-ong-pattern.png);"></div> -->

    <div class="banner-one__img" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="0">
        <img src="assets/images/resources/truck.png" alt="">
    </div>

    <div class="banner-one__line-shpae1"></div>
    <div class="banner-one__line-shpae2"></div>
    <div class="container">
        <div class="banner-one__inner">
            <div class="banner-one__content-box">
                <p class="banner-one__sub-title">Specialist In Modern Transportation</p>
                <h2 class="banner-one__title">Modern Logistic <br>
                    <span class="typed-effect" id="type-1" data-strings="Fast,Reliable, Smart Shipping"></span>
                </h2>
                <p class="banner-one__text">At Snapshpy Logistic, we simplify logistics with technology-driven
                    courier and cargo services. <br class="d-none d-lg-block">Whether it’s a small parcel or
                    large freight, we ensure every shipment is safe, on time, <br class="d-none d-lg-block">and
                    trackable — across cities, states, and borders.</p>
                <div class="banner-one__btn-and-review-box" id="track_box">
                    <div class="banner-one__btn-box">
                        <input type="search" id="track_awb" placeholder="Search Order By AWB Number & Order Id">
                        <a href="javascript:void(0);" id="track_btn" class="thm-btn">Track
                            <span class="f-set"><i class="icon-right-arrow"></i></span>
                        </a>
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                var btn = document.getElementById('track_btn');
                                var input = document.getElementById('track_awb');
                                if (btn && input) {
                                    btn.addEventListener('click', function () {
                                        var awb = input.value;
                                        if (awb) {
                                            window.location.href = 'tracking.php?awb=' + awb;
                                        } else {
                                            alert('Please enter an AWB number or Order ID');
                                        }
                                    });
                                    input.addEventListener('keypress', function (e) {
                                        if (e.key === 'Enter') {
                                            btn.click();
                                        }
                                    });
                                }
                            });
                        </script>
                    </div>
                    <div class="banner-one__review-box">
                        <ul class="clearfix">
                            <li>
                                <div class="img-box"><img src="assets/images/resources/banner-one-review-1-1.jpg"
                                        alt="#">
                                </div>
                            </li>
                            <li>
                                <div class="img-box"><img src="assets/images/resources/banner-one-review-1-2.jpg"
                                        alt="#">
                                </div>
                            </li>
                            <li>
                                <div class="img-box"><img src="assets/images/resources/banner-one-review-1-3.jpg"
                                        alt="#">
                                </div>
                            </li>
                        </ul>

                        <div class="text-box">
                            <h2>Customer Satisfied</h2>
                            <p>4.8 (15k Reviews)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!--Banner One End --><!--About One Start-->
<section class="about-one">
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="about-one__left wow slideInLeft" data-wow-delay="100ms" data-wow-duration="2500ms">
                    <div class="about-one__img-box">
                        <div class="about-one__img">
                            <img src="assets/images/resources/about-one-img-1.jpg" alt="">
                        </div>
                        <div class="about-one__review-and-experience-box">
                            <div class="about-one__review-box">
                                <ul class="list-unstyled about-one__review-list">
                                    <li>
                                        <div class="about-one__review-img">
                                            <img src="assets/images/resources/about-one-review-img-1-1.jpg" alt="">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="about-one__review-img">
                                            <img src="assets/images/resources/about-one-review-img-1-2.jpg" alt="">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="about-one__review-img">
                                            <img src="assets/images/resources/about-one-review-img-1-3.jpg" alt="">
                                        </div>
                                    </li>
                                    <li>
                                        <div class="about-one__review-img">
                                            <img src="assets/images/resources/about-one-review-img-1-4.jpg" alt="">
                                        </div>
                                    </li>
                                </ul>
                                <div class="about-one__review-star">
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                </div>
                                <p class="about-one__review-text">Clients 4.8 (3,567 Reviews)</p>
                            </div>
                            <div class="about-one__experience-box">
                                <div class="about-one__experience-count">
                                    <h3 class="odometer" data-count="6">00</h3>
                                    <span>+</span>
                                </div>
                                <p class="about-one__experience-count-text">Years Of <br> Experience</p>
                            </div>
                            <div class="about-one__video-link">
                                <a href="https://www.youtube-nocookie.com/embed/_TnbjpyR1o4?si=BuuzHFkuItUidpqP"
                                    class="video-popup">
                                    <div class="about-one__video-icon">
                                        <span class="fa fa-play"></span>
                                        <i class="ripple"></i>
                                    </div>
                                </a>

                                <h4 class="about-one__video-title">Watch Video</h4>
                            </div>
                        </div>
                        <div class="about-one__circle-text">
                            <div class="about-one__round-text-box">
                                <div class="inner">
                                    <div class="about-one__curved-circle rotate-me">
                                        WELCOME TO OUR COMPANY WORKING Poperly SINCE 2000
                                    </div>
                                </div>
                                <div class="overlay-icon-box">
                                    <a href="about.php"><i class="icon-plane"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="about-one__right">
                    <div class="section-title text-left sec-title-animation animation-style2">
                        <div class="section-title__tagline-box">
                            <span class="section-title__tagline-border"></span>
                            <div class="section-title__shape-1">
                                <i class="fas fa-plane"></i>
                            </div>
                            <h6 class="section-title__tagline">ABOUT US</h6>
                            <span class="section-title__tagline-border"></span>
                            <div class="section-title__shape-2">
                                <i class="fas fa-plane"></i>
                            </div>
                        </div>
                        <h3 class="section-title__title title-animation">Our Expertise Stands in <span>Logistics
                                Solutions</span>
                        </h3>
                    </div>
                    <p class="about-one__text">Snapshpy delivers reliable and efficient supply
                        chain solutions with safe and smooth goods movement from origin to destination. We focus
                        on safety, speed, and precision to meet your logistics needs.</p>
                    <div class="about-one__point-box">
                        <ul class="about-one__point">
                            <li>
                                <div class="about-one__point-icon">
                                    <span class="icon-worldwide-shipping-1"></span>
                                </div>
                                <div class="about-one__point-content">
                                    <h4>Domestic Shipping Across India</h4>
                                    <p>Snapshpy specializes in seamless logistics services across India, offering
                                        quick, secure, and dependable deliveries.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="about-one__point-box-two">
                        <ul class="about-one__point-two">
                            <li>
                                <div class="icon">
                                    <span class="fas fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Quality Control System</p>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="fas fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Affrodable Cost</p>
                                </div>
                            </li>
                        </ul>
                        <ul class="about-one__point-two about-one__point-two--three">
                            <li>
                                <div class="icon">
                                    <span class="fas fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>100% Satisfaction Guarantee</p>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="fas fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>On Time Delivery</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="about-one__btn-and-author-box">
                        <div class="about-one__btn-box">
                            <a href="about.php" class="thm-btn">Read More
                                <span><i class="icon-right-arrow"></i></span>
                            </a>
                        </div>
                        <div class="about-one__author-box">
                            <div class="about-one__author-details">
                                <div class="about-one__author-img-box">
                                    <div class="about-one__author-img">
                                        <img src="assets/images/resources/about-one-author-img-1.jpg" alt="">
                                    </div>
                                </div>
                                <div class="about-one__author-content">
                                    <h4>Mr. Arbaz Dharar</h4>
                                    <p>Founder</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--About One End--><!--Sliding Text One Start-->
<section class="sliding-text-one">
    <div class="sliding-text-one__wrap">
        <ul class="sliding-text__list list-unstyled marquee_mode">
            <li>
                <h2 data-hover="100% TRUSTED TRANSPORT" class="sliding-text__title">100% TRUSTED TRANSPORT
                    <img src="assets/images/icon/sliding-text-icon-1.png" alt="">
                </h2>
            </li>
            <li>
                <h2 data-hover="Tracking" class="sliding-text__title">Tracking
                    <img src="assets/images/icon/sliding-text-icon-1.png" alt="">
                </h2>
            </li>
            <li>
                <h2 data-hover="Delivery Service" class="sliding-text__title">Delivery Service
                    <img src="assets/images/icon/sliding-text-icon-1.png" alt="">
                </h2>
            </li>
            <li>
                <h2 data-hover="Logistics" class="sliding-text__title">Logistics
                    <img src="assets/images/icon/sliding-text-icon-1.png" alt="">
                </h2>
            </li>
            <li>
                <h2 data-hover="Warehouse" class="sliding-text__title">Warehouse
                    <img src="assets/images/icon/sliding-text-icon-1.png" alt="">
                </h2>
            </li>
        </ul>
    </div>
</section>
<!--Sliding Text One End--><!--Services One Start-->
<section class="services-one">
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
            <div class="section-title__tagline-box">
                <span class="section-title__tagline-border"></span>
                <div class="section-title__shape-1">
                    <i class="fas fa-plane"></i>
                </div>
                <h6 class="section-title__tagline">Our Core Values</h6>
                <span class="section-title__tagline-border"></span>
                <div class="section-title__shape-2">
                    <i class="fas fa-plane"></i>
                </div>
            </div>
            <h3 class="section-title__title title-animation">Provide Efficient Logistics <br>
                <span>Solutions Business</span>
            </h3>
        </div>
        <div class="services-one__carousel owl-theme owl-carousel">
            <!--Services One Single Start-->
            <div class="item">
                <div class="services-one__single">
                    <div class="services-one__img-box">
                        <div class="services-one__img">
                            <img src="assets/images/services/services-one-1-1.jpg" alt="">
                        </div>
                        <div class="services-one__icon">
                            <span class="icon-worldwide-shipping"></span>
                        </div>
                    </div>
                    <div class="services-one__content">
                        <div class="services-one__count">01</div>
                        <h4 class="services-one__title"><a href="about.php">Reliability First</a></h4>
                        <p class="services-one__text">Every shipment matters. We ensure timely, safe, and
                            dependable deliveries you can count on.</p>
                        <div class="services-one__btn-box">
                            <a href="about.php">Read More <span class="icon-right-arrow"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--Services One Single End-->
            <!--Services One Single Start-->
            <div class="item">
                <div class="services-one__single">
                    <div class="services-one__img-box">
                        <div class="services-one__img">
                            <img src="assets/images/services/services-one-1-2.jpg" alt="">
                        </div>
                        <div class="services-one__icon">
                            <span class="icon-shipment"></span>
                        </div>
                    </div>
                    <div class="services-one__content">
                        <div class="services-one__count">02</div>
                        <h4 class="services-one__title"><a href="about.php">Customer Commitment</a></h4>
                        <p class="services-one__text">Our customers are at the heart of every move — we deliver
                            satisfaction beyond expectations</p>
                        <div class="services-one__btn-box">
                            <a href="about.php">Read More <span class="icon-right-arrow"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--Services One Single End-->
            <!--Services One Single Start-->
            <div class="item">
                <div class="services-one__single">
                    <div class="services-one__img-box">
                        <div class="services-one__img">
                            <img src="assets/images/services/services-one-1-3.jpg" alt="">
                        </div>
                        <div class="services-one__icon">
                            <span class="icon-delivery-man"></span>
                        </div>
                    </div>
                    <div class="services-one__content">
                        <div class="services-one__count">03</div>
                        <h4 class="services-one__title"><a href="about.php">Innovation in Motion</a></h4>
                        <p class="services-one__text">We embrace technology and smarter processes to make
                            logistics faster and more efficient.</p>
                        <div class="services-one__btn-box">
                            <a href="about.php">Read More <span class="icon-right-arrow"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--Services One Single End-->
            <!--Services One Single Start-->
            <div class="item">
                <div class="services-one__single">
                    <div class="services-one__img-box">
                        <div class="services-one__img">
                            <img src="assets/images/services/services-one-1-4.jpg" alt="">
                        </div>
                        <div class="services-one__icon">
                            <span class="icon-truck"></span>
                        </div>
                    </div>
                    <div class="services-one__content">
                        <div class="services-one__count">04</div>
                        <h4 class="services-one__title"><a href="about.php">Integrity Always</a></h4>
                        <p class="services-one__text">We operate with honesty, transparency, and accountability
                            in every delivery we make.</p>
                        <div class="services-one__btn-box">
                            <a href="about.php">Read More <span class="icon-right-arrow"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--Services One Single End-->
            <!--Services One Single Start-->
            <div class="item">
                <div class="services-one__single">
                    <div class="services-one__img-box">
                        <div class="services-one__img">
                            <img src="assets/images/services/services-one-1-5.jpg" alt="">
                        </div>
                        <div class="services-one__icon">
                            <span class="icon-shipment"></span>
                        </div>
                    </div>
                    <div class="services-one__content">
                        <div class="services-one__count">05</div>
                        <h4 class="services-one__title"><a href="about.php">Team Excellence</a>
                        </h4>
                        <p class="services-one__text">Our dedicated professionals work together to achieve
                            seamless coordination and success.</p>
                        <div class="services-one__btn-box">
                            <a href="about.php">Read More <span class="icon-right-arrow"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--Services One Single End-->
            <!--Services One Single Start-->
            <div class="item">
                <div class="services-one__single">
                    <div class="services-one__img-box">
                        <div class="services-one__img">
                            <img src="assets/images/services/services-one-1-6.jpg" alt="">
                        </div>
                        <div class="services-one__icon">
                            <span class="icon-delivery-man"></span>
                        </div>
                    </div>
                    <div class="services-one__content">
                        <div class="services-one__count">06</div>
                        <h4 class="services-one__title"><a href="about.php">Sustainability Focused</a></h4>
                        <p class="services-one__text">We’re committed to reducing our carbon footprint and
                            building a greener logistics future.</p>
                        <div class="services-one__btn-box">
                            <a href="about.php">Read More <span class="icon-right-arrow"></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <!--Services One Single End-->
        </div>
    </div>
</section>
<!--Services One End--><!--Skill One Start -->
<section class="skill-one">
    <div class="skill-one__bg" style="background-image: url(assets/images/backgrounds/skill-one-bg.jpg);"></div>
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-6">
                <div class="skill-one__left">
                    <div class="section-title text-left sec-title-animation animation-style1">
                        <div class="section-title__tagline-box">
                            <span class="section-title__tagline-border"></span>
                            <div class="section-title__shape-1">
                                <i class="fas fa-plane"></i>
                            </div>
                            <h6 class="section-title__tagline">Our Skills</h6>
                            <span class="section-title__tagline-border"></span>
                            <div class="section-title__shape-2">
                                <i class="fas fa-plane"></i>
                            </div>
                        </div>
                        <h3 class="section-title__title title-animation">Transportation Services
                            We Are <span>Often Considered</span>
                        </h3>
                    </div>
                    <p class="skill-one__text">Snapshpy Logistic plays a pivotal role in the global supply chain
                        by
                        efficiently managing the movement of goods from origin to destination. Our services
                        cover a wide range of logistics solutions.</p>
                    <div class="skill-one__progress-box">
                        <div class="progress-box">
                            <div class="bar-title">Shipping</div>
                            <div class="bar">
                                <div class="bar-inner count-bar" data-percent="70%">
                                    <div class="count-box">
                                        <span class="count-text" data-stop="70" data-speed="1500">0</span>%
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="progress-box">
                            <div class="bar-title">Management</div>
                            <div class="bar">
                                <div class="bar-inner count-bar" data-percent="80%">
                                    <div class="count-box">
                                        <span class="count-text" data-stop="80" data-speed="1500">0</span>%
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="progress-box">
                            <div class="bar-title">Warehousing</div>
                            <div class="bar">
                                <div class="bar-inner count-bar" data-percent="95%">
                                    <div class="count-box">
                                        <span class="count-text" data-stop="95" data-speed="1500">0</span>%
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="progress-box">
                            <div class="bar-title">Delivery Service</div>
                            <div class="bar">
                                <div class="bar-inner count-bar" data-percent="98%">
                                    <div class="count-box">
                                        <span class="count-text" data-stop="98" data-speed="1500">0</span>%
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="skill-one__btn-box">
                        <a href="contact.php" class="thm-btn">Book Your Parcel
                            <span><i class="icon-right-arrow"></i></span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6"></div>
        </div>
    </div>
</section>

<section class="why-choose-one" id="rate_calculator">
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="why-choose-one__left">
                    <div class="section-title text-left sec-title-animation animation-style1">
                        <div class="section-title__tagline-box">
                            <span class="section-title__tagline-border"></span>
                            <div class="section-title__shape-1">
                                <i class="fas fa-plane"></i>
                            </div>
                            <h6 class="section-title__tagline">Why Choose us</h6>
                            <span class="section-title__tagline-border"></span>
                            <div class="section-title__shape-2">
                                <i class="fas fa-plane"></i>
                            </div>
                        </div>
                        <h3 class="section-title__title title-animation">Efficient & Safe Logistics by
                            <span>Snapshpy!</span>
                        </h3>
                    </div>
                    <p class="why-choose-one__text">Snapshpy Logistic delivers fast, secure, and reliable
                        logistics
                        solutions, ensuring smooth, transparent, and efficient movement of goods nationwide.</p>
                    <div class="why-choose-one__point-box">
                        <ul class="why-choose-one__point">
                            <li>
                                <div class="why-choose-one__point-icon">
                                    <span class="icon-professional-services"></span>
                                </div>
                                <div class="why-choose-one__point-content">
                                    <h4>Domestic Shipping Across India</h4>
                                    <p>Snapshpy specializes in seamless logistics services across India, offering
                                        quick, secure, and dependable deliveries.</p>
                                </div>
                            </li>
                            <li>
                                <div class="why-choose-one__point-icon">
                                    <span class="icon-delivery-man1"></span>
                                </div>
                                <div class="why-choose-one__point-content">
                                    <h4>Delivered Safely</h4>
                                    <p>Advanced handling and tracking ensure every shipment arrives safely on
                                        time.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="why-choose-one__point-two-box">
                        <ul class="why-choose-one__point-two">
                            <li>
                                <div class="icon">
                                    <span class="fas fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>Domestic Courier Services</p>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="fas fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>International Shipping</p>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="fas fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>eCommerce Fulfilment</p>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="fas fa-check"></span>
                                </div>
                                <div class="text">
                                    <p>B2B Cargo & Freight</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="why-choose-one__btn-box">
                        <a href="contact.php" class="thm-btn">Contact Us
                            <span><i class="icon-right-arrow"></i></span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="why-choose-one__right">
                    <div class="why-choose-one__form-box wow fadeInRight" data-wow-delay="0ms"
                        data-wow-duration="1500ms">
                        <div class="title-box">
                            <h2>Rate Calculator</h2>
                        </div>

                        <form class="contact-form-validated why-choose-one__form"
                            action="https://dreamlayout.mnsithub.com/php/tanspotphp/assets/inc/sendemail.php"
                            method="POST">
                            <input type="hidden" name="_token"
                                value="02454605bbdf2831da3cfac0ea96c8551acd3ca16a1073711ba51101302ca09f">
                            <div class="row">
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="input-box">
                                        <input type="text" name="name" placeholder="Name" required="">
                                        <div class="icon"><span class="icon-user"></span></div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="input-box">
                                        <input type="email" name="email" placeholder="Email" required="">
                                        <div class="icon"><span class="icon-email"></span></div>
                                    </div>
                                </div>

                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="input-box">
                                        <input type="text" name="Phone" placeholder="Phone" required="">
                                        <div class="icon"><span class="icon-phone-call"></span></div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="input-box">
                                        <input type="text" name="date" value="" placeholder="Date" id="datepicker">
                                        <div class="icon"><span class="icon-calendar"></span></div>
                                    </div>
                                </div>


                                <div class="col-xl-12">
                                    <div class="why-choose-one__form-distance">
                                        <div class="title">
                                            <p>distance(Kilo):</p>
                                        </div>
                                        <div class="why-choose-one__form-distance-inner">
                                            <div class="price-ranger">
                                                <div id="slider-range"></div>
                                                <div class="ranger-min-max-block">
                                                    <input type="text" readonly class="min">
                                                    <span>-</span>
                                                    <input type="text" readonly class="max">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="input-box">
                                        <div class="select-box">
                                            <select class="selectmenu wide">
                                                <option selected="selected">Freight Type</option>
                                                <option>Freight Type 01</option>
                                                <option>Freight Type 02</option>
                                                <option>Freight Type 03</option>
                                                <option>Freight Type 04</option>
                                                <option>Freight Type 05</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="input-box">
                                        <div class="select-box">
                                            <select class="selectmenu wide">
                                                <option selected="selected">Load</option>
                                                <option>Freight Type 01</option>
                                                <option>Freight Type 02</option>
                                                <option>Freight Type 03</option>
                                                <option>Freight Type 04</option>
                                                <option>Freight Type 05</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-12">
                                    <div class="why-choose-one__form-btn">
                                        <button type="submit" class="thm-btn">
                                            Contact Us
                                            <span><i class="icon-right-arrow"></i></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="result"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Why Choose One End --><!--Process One Start -->
<section class="process-one">
    <div class="process-one__map" style="background-image: url(assets/images/shapes/process-one-map.png);">
    </div>
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style2">
            <div class="section-title__tagline-box">
                <span class="section-title__tagline-border"></span>
                <div class="section-title__shape-1">
                    <i class="fas fa-plane"></i>
                </div>
                <h6 class="section-title__tagline">Franchise Process</h6>
                <span class="section-title__tagline-border"></span>
                <div class="section-title__shape-2">
                    <i class="fas fa-plane"></i>
                </div>
            </div>
            <h3 class="section-title__title title-animation">We are also giving a
                <br><span>franchise model</span>
            </h3>
        </div>
        <div class="process-one__inner">
            <ul class="process-one__list list-unstyled">
                <li>
                    <div class="process-one__icon">
                        <span class="far fa-file-alt"></span>
                        <div class="process-one__count"></div>
                    </div>
                    <h4 class="process-one__title">Apply Online</h4>
                    <p class="process-one__text">Fill out the online registration form and submit the required
                        documents.</p>
                    <div class="process-one__shpae-1"></div>
                </li>
                <li>
                    <div class="process-one__icon">
                        <span class="far fa-check-circle"></span>
                        <div class="process-one__count"></div>
                    </div>
                    <h4 class="process-one__title">Approval & Verification</h4>
                    <p class="process-one__text">Our team will review your application and conduct a
                        verification process.</p>
                    <div class="process-one__shpae-1"></div>
                </li>
                <li>
                    <div class="process-one__icon ssm">
                        <span class="far fa-user-check"></span>
                        <div class="process-one__count"></div>
                    </div>
                    <h4 class="process-one__title">Training & Onboarding</h4>
                    <p class="process-one__text">Receive comprehensive training on our business operations and
                        technology.</p>
                    <div class="process-one__shpae-1"></div>
                </li>
                <li>
                    <div class="process-one__icon ssm">
                        <span class="far fa-shipping-fast"></span>
                        <div class="process-one__count"></div>
                    </div>
                    <h4 class="process-one__title">Start Booking</h4>
                    <p class="process-one__text">Begin accepting and processing courier bookings, earning
                        commissions from day one!</p>
                </li>
            </ul>
        </div>
    </div>
</section>
<!--Process Steps One End -->

<!--Counter One Start -->
<section class="counter-one">
    <div class="counter-one__bg-shape float-bob-x"
        style="background-image: url(assets/images/shapes/counter-one-bg-shape.png);"></div>
    <div class="container">
        <div class="counter-one__inner">
            <ul class="counter-one__count-list list-unstyled">
                <li class="wow fadeInLeft" data-wow-delay="100ms">
                    <div class="counter-one__icon">
                        <span class="icon-worldwide-shipping"></span>
                    </div>
                    <div class="counter-one__count">
                        <h3 class="odometer" data-count="36"></h3>
                        <span>K+</span>
                    </div>
                    <p class="counter-one__text">Satisfied clients</p>
                </li>
                <li class="wow fadeInLeft" data-wow-delay="300ms">
                    <div class="counter-one__icon">
                        <span class="icon-user-avatar"></span>
                    </div>
                    <div class="counter-one__count">
                        <h3 class="odometer" data-count="36"></h3>
                        <span>+</span>
                    </div>
                    <p class="counter-one__text">Awards winning</p>
                </li>
                <li class="wow fadeInRight" data-wow-delay="600ms">
                    <div class="counter-one__icon">
                        <span class="icon-rating"></span>
                    </div>
                    <div class="counter-one__count">
                        <h3 class="odometer" data-count="80"></h3>
                        <span>K+</span>
                    </div>
                    <p class="counter-one__text">Active Engagement</p>
                </li>
                <li class="wow fadeInRight" data-wow-delay="900ms">
                    <div class="counter-one__icon">
                        <span class="icon-delivery-man-1"></span>
                    </div>
                    <div class="counter-one__count">
                        <h3 class="odometer" data-count="54"></h3>
                        <span>K+</span>
                    </div>
                    <p class="counter-one__text">Success projects</p>
                </li>
            </ul>
        </div>
    </div>
</section>
<!--Counter One End -->

<!-- Testimonial One Start -->
<section class="testimonial-one">
    <div class="testimonial-one-shape__bg"
        style="background-image: url(assets/images/shapes/testimonial-one-shape-bg.png);"></div>
    <div class="container">
        <div class="testimonial-one__inner">
            <div class="testimonial-one__main-content">
                <div class="swiper-container" id="testimonial-one__carousel">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="testimonial-one__main-content-inner">
                                <div class="row">
                                    <div class="col-xl-5 col-lg-5">
                                        <div class="testimonial-one__left">
                                            <div class="testimonial-one__img">
                                                <img src="assets/images/testimonial/testimonial-1-1.jpg" alt="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-7 col-lg-7">
                                        <div class="testimonial-one__right">
                                            <div class="section-title text-left sec-title-animation animation-style1">
                                                <div class="section-title__tagline-box">
                                                    <span class="section-title__tagline-border"></span>
                                                    <div class="section-title__shape-1">
                                                        <i class="fas fa-plane"></i>
                                                    </div>
                                                    <h6 class="section-title__tagline">Client Feedback
                                                    </h6>
                                                    <span class="section-title__tagline-border"></span>
                                                    <div class="section-title__shape-2">
                                                        <i class="fas fa-plane"></i>
                                                    </div>
                                                </div>
                                                <h3 class="section-title__title title-animation"><span>Happy
                                                        Client Feedback</span>
                                                    About Our Service
                                                </h3>
                                            </div>
                                            <p class="testimonial-one__text">“Snapshpy logistic has made our
                                                delivery process smoother and faster. Excellent support team!”
                                            </p>
                                            <div class="testimonial-one__client-info-box">
                                                <div class="testimonial-one__client-info">
                                                    <h3><a href="testimonials.html">Neha Shah</a></h3>
                                                    <p>E-commerce Owner</p>
                                                </div>
                                                <div class="testimonial-one__ratting">
                                                    <span class="fas fa-star"></span>
                                                    <span class="fas fa-star"></span>
                                                    <span class="fas fa-star"></span>
                                                    <span class="fas fa-star"></span>
                                                    <span class="fas fa-star"></span>
                                                </div>
                                            </div>
                                            <div class="testimonial-one__quote">
                                                <i class="fas fa-quote-left"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- /.swiper-slide -->
                        <div class="swiper-slide">
                            <div class="testimonial-one__main-content-inner">
                                <div class="row">
                                    <div class="col-xl-5 col-lg-5">
                                        <div class="testimonial-one__left">
                                            <div class="testimonial-one__img">
                                                <img src="assets/images/testimonial/testimonial-1-2.jpg" alt="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-7 col-lg-7">
                                        <div class="testimonial-one__right">
                                            <div class="section-title text-left sec-title-animation animation-style1">
                                                <div class="section-title__tagline-box">
                                                    <span class="section-title__tagline-border"></span>
                                                    <div class="section-title__shape-1">
                                                        <i class="fas fa-plane"></i>
                                                    </div>
                                                    <h6 class="section-title__tagline">Client Feedback
                                                    </h6>
                                                    <span class="section-title__tagline-border"></span>
                                                    <div class="section-title__shape-2">
                                                        <i class="fas fa-plane"></i>
                                                    </div>
                                                </div>
                                                <h3 class="section-title__title title-animation"><span>Happy
                                                        Client Feedback</span>
                                                    About Our Service
                                                </h3>
                                            </div>
                                            <p class="testimonial-one__text">“Snapshpy logistic ensures our
                                                products
                                                reach customers on time. Reliable and professional service!”</p>
                                            <div class="testimonial-one__client-info-box">
                                                <div class="testimonial-one__client-info">
                                                    <h3><a href="testimonials.html">Ritika Mehta</a></h3>
                                                    <p>Retail Business Owner</p>
                                                </div>
                                                <div class="testimonial-one__ratting">
                                                    <span class="fas fa-star"></span>
                                                    <span class="fas fa-star"></span>
                                                    <span class="fas fa-star"></span>
                                                    <span class="fas fa-star"></span>
                                                    <span class="fas fa-star"></span>
                                                </div>
                                            </div>
                                            <div class="testimonial-one__quote">
                                                <i class="fas fa-quote-left"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- /.swiper-slide -->
                        <div class="swiper-slide">
                            <div class="testimonial-one__main-content-inner">
                                <div class="row">
                                    <div class="col-xl-5 col-lg-5">
                                        <div class="testimonial-one__left">
                                            <div class="testimonial-one__img">
                                                <img src="assets/images/testimonial/testimonial-1-3.jpg" alt="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-7 col-lg-7">
                                        <div class="testimonial-one__right">
                                            <div class="section-title text-left sec-title-animation animation-style1">
                                                <div class="section-title__tagline-box">
                                                    <span class="section-title__tagline-border"></span>
                                                    <div class="section-title__shape-1">
                                                        <i class="fas fa-plane"></i>
                                                    </div>
                                                    <h6 class="section-title__tagline">Client Feedback
                                                    </h6>
                                                    <span class="section-title__tagline-border"></span>
                                                    <div class="section-title__shape-2">
                                                        <i class="fas fa-plane"></i>
                                                    </div>
                                                </div>
                                                <h3 class="section-title__title title-animation"><span>Happy
                                                        Client Feedback</span>
                                                    About Our Service
                                                </h3>
                                            </div>
                                            <p class="testimonial-one__text">With Snapshpy logistic, our shipping
                                                has become hassle-free. Prompt and efficient every time!</p>
                                            <div class="testimonial-one__client-info-box">
                                                <div class="testimonial-one__client-info">
                                                    <h3><a href="testimonials.html">Vikram Singh</a></h3>
                                                    <p>Online Store Founder</p>
                                                </div>
                                                <div class="testimonial-one__ratting">
                                                    <span class="fas fa-star"></span>
                                                    <span class="fas fa-star"></span>
                                                    <span class="fas fa-star"></span>
                                                    <span class="fas fa-star"></span>
                                                    <span class="fas fa-star"></span>
                                                </div>
                                            </div>
                                            <div class="testimonial-one__quote">
                                                <i class="fas fa-quote-left"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- /.swiper-slide -->
                    </div>
                </div>
                <div class="testimonial-one__nav">
                    <div class="swiper-button-next" id="testimonial-one__swiper-button-prev">
                        <i class="icon-next"></i>
                    </div>
                    <div class="swiper-button-prev" id="testimonial-one__swiper-button-next">
                        <i class="icon-next"></i>
                    </div>
                </div>
            </div>

            <div class="testimonial-one__thumb-box">
                <div class="swiper-container" id="testimonial-one__thumb">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="testimonial-one__img-holder-box">
                                <div class="testimonial-one__img-holder">
                                    <img src="assets/images/testimonial/testimonial-one-thamb-1-1.jpg" alt="">
                                </div>
                            </div>
                        </div><!-- /.swiper-slide -->
                        <div class="swiper-slide">
                            <div class="testimonial-one__img-holder-box">
                                <div class="testimonial-one__img-holder">
                                    <img src="assets/images/testimonial/testimonial-one-thamb-1-2.jpg" alt="">
                                </div>
                            </div>
                        </div><!-- /.swiper-slide -->
                        <div class="swiper-slide">
                            <div class="testimonial-one__img-holder-box">
                                <div class="testimonial-one__img-holder">
                                    <img src="assets/images/testimonial/testimonial-one-thamb-1-3.jpg" alt="">
                                </div>
                            </div>
                        </div><!-- /.swiper-slide -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Testimonial One End -->


<!--Video One Start -->
<section class="video-one">
    <div class="video-one__bg jarallax" data-jarallax data-speed="0.2" data-imgPosition="50% 0%"
        style="background-image: url(assets/images/backgrounds/video-one-bg.jpg);"></div>
    <div class="container">
        <div class="video-one__inner">
            <div class="video-one__single">
                <div class="video-one__title-box">
                    <p>Logistic Video Tour</p>
                    <h2>Snapshpy logistic delivers <br> <span>Efficient Logistics</span> , boosting your
                        business.
                    </h2>
                </div>
                <div class="video-one__video-link">
                    <a href="https://www.youtube-nocookie.com/embed/_TnbjpyR1o4?si=BuuzHFkuItUidpqP"
                        class="video-popup">
                        <div class="video-one__video-icon">
                            <span class="icon-play-button"></span>
                            <i class="ripple"></i>
                        </div>
                        <div class="video-one__round-text">
                            <div class="video-one__curved-circle rotate-me">
                                Watch the full Video Watch the Video
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="faq-one">
    <div class="faq-one__shape-1"></div>
    <div class="faq-one__shape-2"></div>
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-5">
                <div class="faq-one__left">
                    <div class="section-title text-left sec-title-animation animation-style2">
                        <div class="section-title__tagline-box">
                            <span class="section-title__tagline-border"></span>
                            <div class="section-title__shape-1">
                                <i class="fas fa-plane"></i>
                            </div>
                            <h6 class="section-title__tagline">Our Faqs</h6>
                            <span class="section-title__tagline-border"></span>
                            <div class="section-title__shape-2">
                                <i class="fas fa-plane"></i>
                            </div>
                        </div>
                        <h3 class="section-title__title title-animation">Frequently Asking <span>Any
                                Question</span>
                        </h3>
                    </div>
                    <div class="faq-one__img-box">
                        <div class="faq-one__img reveal">
                            <img src="assets/images/resources/faq-one-img-1.jpg" alt="">
                        </div>
                        <div class="faq-one__experience-box">
                            <div class="faq-one__experience-year">
                                <h2 class="odometer" data-count="6">00</h2>
                            </div>
                            <p class="faq-one__experience-text">Year of <br> experience</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-7">
                <div class="faq-one__right">
                    <div class="accrodion-grp" data-grp-name="faq-one-accrodion">
                        <div class="accrodion wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                            <div class="accrodion-title">
                                <h4>How can i track my shipping?</h4>
                            </div>
                            <div class="accrodion-content">
                                <div class="inner">
                                    <p>Enter your tracking ID on our website or mobile app to see real-time
                                        delivery status.
                                    </p>
                                </div><!-- /.inner -->
                            </div>
                        </div>
                        <div class="accrodion active wow fadeInRight" data-wow-delay="100ms" data-wow-duration="1500ms">
                            <div class="accrodion-title">
                                <h4>Do you provide same-day delivery?</h4>
                            </div>
                            <div class="accrodion-content">
                                <div class="inner">
                                    <p>Yes, same-day and next-day delivery options are available in select
                                        cities.
                                    </p>
                                </div><!-- /.inner -->
                            </div>
                        </div>
                        <div class="accrodion wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <div class="accrodion-title">
                                <h4>What item can i ship?</h4>
                            </div>
                            <div class="accrodion-content">
                                <div class="inner">
                                    <p>From small parcels to large cargo — documents, gifts, products, and more
                                        (except restricted goods).
                                    </p>
                                </div><!-- /.inner -->
                            </div>
                        </div>
                        <div class="accrodion wow fadeInRight" data-wow-delay="300ms" data-wow-duration="1500ms">
                            <div class="accrodion-title">
                                <h4>Can businesses integrate with your Snapshpy?</h4>
                            </div>
                            <div class="accrodion-content">
                                <div class="inner">
                                    <p>Absolutely. We offer API integration for eCommerce and ERP systems for
                                        seamless shipping automation.
                                    </p>
                                </div><!-- /.inner -->
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--Faq One End --><!--Download App One Start -->

<section class="brand-one">
    <div class="container">
        <div class="brand-one__carousel owl-carousel owl-theme">
            <!--Start Brand One Single-->
            <div class="brand-one__single">
                <div class="brand-one__single-inner">
                    <a href="#"><img src="assets/images/brand/blue_20dart.png" alt=""></a>
                </div>
            </div>
            <!--End Brand One Single-->

            <!--Start Brand One Single-->
            <div class="brand-one__single">
                <div class="brand-one__single-inner">
                    <a href="#"><img src="assets/images/brand/del.png" alt=""></a>
                </div>
            </div>
            <!--End Brand One Single-->

            <!--Start Brand One Single-->
            <div class="brand-one__single">
                <div class="brand-one__single-inner">
                    <a href="#"><img src="assets/images/brand/dtdc.png" alt=""></a>
                </div>
            </div>
            <!--End Brand One Single-->

            <!--Start Brand One Single-->
            <div class="brand-one__single">
                <div class="brand-one__single-inner">
                    <a href="#"><img src="assets/images/brand/ecom.png" alt=""></a>
                </div>
            </div>
            <!--End Brand One Single-->

            <!--Start Brand One Single-->
            <div class="brand-one__single">
                <div class="brand-one__single-inner">
                    <a href="#"><img src="assets/images/brand/ekart.png" alt=""></a>
                </div>
            </div>
            <!--End Brand One Single-->

            <!--Start Brand One Single-->
            <div class="brand-one__single">
                <div class="brand-one__single-inner">
                    <a href="#"><img src="assets/images/brand/fed.png" alt=""></a>
                </div>
            </div>
            <!--End Brand One Single-->

            <!--Start Brand One Single-->
            <div class="brand-one__single">
                <div class="brand-one__single-inner">
                    <a href="#"><img src="assets/images/brand/shadowfax.png" alt=""></a>
                </div>
            </div>
            <!--End Brand One Single-->
        </div>
    </div>
</section>
<!--End Brand One-->
<?php include 'includes/footer.php'; ?>


<script>
    document.addEventListener('DOMContentLoaded', function () {

        /* ✅ Slider */
        let slides = document.querySelectorAll(".banner-slide");
        let index = 0;

        function changeSlide() {
            slides[index].classList.remove("active");
            index = (index + 1) % slides.length;
            slides[index].classList.add("active");
        }

        setInterval(changeSlide, 5000);


        /* ✅ Tracking Button */
        var btn = document.getElementById('track_btn');
        var input = document.getElementById('track_awb');

        if (btn && input) {
            btn.addEventListener('click', function () {
                var awb = input.value;
                if (awb) {
                    window.location.href = 'tracking.php?awb=' + awb;
                } else {
                    alert('Please enter AWB Number');
                }
            });

            input.addEventListener('keypress', function (e) {
                if (e.key === 'Enter') {
                    btn.click();
                }
            });
        }

    });
</script>