<footer class="site-footer">
    <div class="site-footer__shape-bg" style="background-image: url(assets/images/shapes/site-footer-shape-bg.png);">
    </div>
    <div class="container">
        <div class="site-footer__top">
            <div class="row">
                <div class="col-xl-12">
                    <div class="footer-widget__column footer-widget__newsletter">
                        <h3 class="footer-widget__newsletter-title">Subscribe To Our Newsletter To<br>
                            Get
                            Latest Update</h3>
                        <form class="footer-widget__newsletter-form contact-form-validated"
                            action="https://dreamlayout.mnsithub.com/php/tanspotphp/assets/inc/sendemail.php"
                            method="POST">
                            <input type="hidden" name="_token"
                                value="02454605bbdf2831da3cfac0ea96c8551acd3ca16a1073711ba51101302ca09f">
                            <div class="footer-widget__newsletter-form-input-box">
                                <input type="email" placeholder="Enter email" name="email">
                            </div>
                            <button type="submit" class="footer-widget__newsletter-btn thm-btn foot-btn">Subscribe
                                <span><i class="icon-right-arrow"></i></span>
                            </button>
                            <div class="result"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="site-footer__middle">
            <div class="row">
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                    <div class="footer-widget__column footer-widget__about">
                        <div class="footer-widget__logo">
                            <a href="<?php echo $home_url; ?>"><img src="assets/images/resources/logo.png" alt=""></a>
                        </div>
                        <p class="footer-widget__about-text">Snapshpy protects your shipments, saving
                            you
                            from future hassles. </p>
                        <div class="site-footer__social">
                            <a href="#"><i class="icon-facebook-app-symbol"></i></a>
                            <!-- <a href="#"><i class="icon-twitter1"></i></a> -->
                            <a href="#"><i class="icon-instagram"></i></a>
                            <a href="https://wa.me/918487881121" target="_blank"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                    <div class="footer-widget__column footer-widget__usefull-link">
                        <div class="footer-widget__title-box">
                            <h3 class="footer-widget__title">Quick Links</h3>
                        </div>
                        <div class="footer-widget__link-box">
                            <ul class="footer-widget__link list-unstyled">
                                <li><a href="<?php echo $about_url; ?>">About Us</a></li>
                                <li><a href="<?php echo $faq_url; ?>">Faq</a></li>
                                <li><a href="<?php echo $contact_url; ?>">Contact</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="400ms">
                    <div class="footer-widget__contact-box">
                        <div class="footer-widget__title-box">
                            <h3 class="footer-widget__title">Official info</h3>
                        </div>
                        <ul class="footer-widget__contact list-unstyled">
                            <li>
                                <div class="icon">
                                    <span class="icon-phone-call"></span>
                                </div>
                                <div class="content">
                                    <p><a href="<?php echo $phone_url; ?>"><?php echo $phone_number; ?></a></p>

                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="icon-email"></span>
                                </div>
                                <div class="content">
                                    <p><a href="<?php echo $email_url; ?>"><?php echo $email_address; ?></a>
                                    </p>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="icon-location1"></span>
                                </div>
                                <div class="content">
                                    <p><?php echo $office_address; ?></p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="site-footer__bottom">
        <div class="container">
            <div class="site-footer__bottom-inner">
                <p class="site-footer__bottom-text">Copyright © 2026 All Rights Reserved. Designed By <a
                        href="https://softieons.com/">Softieons</a></p>
                <ul class="list-unstyled site-footer__bottom-menu">
                    <!-- <li><a href="contact.html">Support</a></li> -->
                    <li><a href="<?php echo $terms_url; ?>">Terms and Condition</a></li>
                    <li><a href="<?php echo $policy_url; ?>">Privacy and Policy</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>

</div>


<div class="mobile-nav__wrapper">
    <div class="mobile-nav__overlay mobile-nav__toggler"></div>
    <!-- /.mobile-nav__overlay -->
    <div class="mobile-nav__content">
        <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>
        <div class="logo-box">
            <a href="<?php echo $home_url; ?>" aria-label="logo image"><img src="assets/images/resources/logo.png"
                    width="140" alt="" /></a>
        </div>
        <!-- /.logo-box -->
        <div class="mobile-nav__container"></div>
        <!-- /.mobile-nav__container -->

        <ul class="mobile-nav__contact list-unstyled">
            <li>
                <i class="fa fa-envelope"></i>
                <a href="<?php echo $email_url; ?>"><?php echo $email_address; ?></a>
            </li>
            <li>
                <i class="fas fa-phone"></i>
                <a href="<?php echo $phone_url; ?>"><?php echo $phone_number; ?></a>
            </li>
        </ul><!-- /.mobile-nav__contact -->
        <div class="mobile-nav__top">
            <div class="mobile-nav__social">
                <!-- <a href="#" class="fab fa-twitter"></a> -->
                <a href="#" class="fab fa-facebook-square"></a>
                <!-- <a href="#" class="fab fa-pinterest-p"></a> -->
                <a href="#" class="fab fa-instagram"></a>
                <a href="https://ship.Snapshpy.in/login" class="main-menu__cart">
                    <span class="far fa-user"></span>
                </a>
            </div><!-- /.mobile-nav__social -->
        </div><!-- /.mobile-nav__top -->

    </div>
    <!-- /.mobile-nav__content -->
</div>

<div class="search-popup">
    <div class="color-layer"></div>
    <button class="close-search"><span class="far fa-times fa-fw"></span></button>
    <form method="post" action="blog.php">
        <div class="form-group">
            <input type="search" name="search-field" value="" placeholder="Search Here" required="">
            <button type="submit"><i class="fas fa-search"></i></button>
        </div>
    </form>
</div>

<a href="#" data-target="html" class="scroll-to-target scroll-to-top">
    <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
    <span class="scroll-to-top__text"> Go Back Top</span>
</a>

<div class="xs-sidebar-group info-group info-sidebar">
    <div class="xs-overlay xs-bg-black"></div>
    <div class="xs-sidebar-widget">
        <div class="sidebar-widget-container">
            <div class="widget-heading">
                <a href="#" class="close-side-widget">X</a>
            </div>
            <div class="sidebar-textwidget">
                <div class="sidebar-info-contents">
                    <div class="content-inner">
                        <div class="logo">
                            <a href="<?php echo $home_url; ?>"><img src="assets/images/resources/logo-3.png"
                                    alt="" /></a>
                        </div>
                        <div class="content-box">
                            <h4>About Us</h4>
                            <div class="inner-text">
                                <p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has
                                    roots in a piece of classical Latin literature from 45 BC, making it over
                                    2000 years old.
                                </p>
                            </div>
                        </div>

                        <div class="form-inner">
                            <h4>Get a free quote</h4>
                            <form action="assets/inc/sendemail.php" method="POST" class="contact-form-validated">
                                <input type="hidden" name="_token"
                                    value="02454605bbdf2831da3cfac0ea96c8551acd3ca16a1073711ba51101302ca09f">
                                <div class="form-group">
                                    <input type="text" name="name" placeholder="Name" required="">
                                </div>
                                <div class="form-group">
                                    <input type="email" name="email" placeholder="Email" required="">
                                </div>
                                <div class="form-group">
                                    <textarea name="message" placeholder="Message..." required=""></textarea>
                                </div>
                                <div class="form-group message-btn">
                                    <button class="thm-btn" data-text="Submit Now +" type="submit"
                                        data-loading-text="Please wait...">Submit Now
                                        <span><i class="icon-right-arrow"></i></span>
                                    </button>
                                </div>
                                <div class="result"></div>
                            </form>


                        </div>

                        <div class="sidebar-contact-info">
                            <h4>Contact Info</h4>
                            <ul class="list-unstyled">
                                <li>
                                    <span class="icon-location1"></span> 88 broklyn street, New York
                                </li>
                                <li>
                                    <span class="icon-phone-call"></span>
                                    <a href="tel:123456789">+1 555-9990-153</a>
                                </li>
                                <li>
                                    <span class="icon-email"></span>
                                    <a href="mailto:info@example.com">info@example.com</a>
                                </li>
                            </ul>
                        </div>
                        <div class="thm-social-link1">
                            <ul class="social-box list-unstyled">
                                <li>
                                    <a href="#"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="fab fa-twitter" aria-hidden="true"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="fab fa-pinterest-p" aria-hidden="true"></i></a>
                                </li>
                                <li>
                                    <a href="#"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="chat-popup" class="chat-popup">
    <div class="popup-inner">
        <div class="close-chat"><i class="fa fa-times"></i></div>
        <div class="chat-form">
            <p>Please fill out the form below and we will get back to you as soon as possible.</p>
            <form action="assets/inc/sendemail.php" method="POST" class="contact-form-validated">
                <input type="hidden" name="_token"
                    value="02454605bbdf2831da3cfac0ea96c8551acd3ca16a1073711ba51101302ca09f">

                <div class="form-group">
                    <input type="text" name="name" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Your Email" required>
                </div>
                <div class="form-group">
                    <textarea name="message" placeholder="Your Text" required></textarea>
                </div>
                <div class="form-group message-btn">
                    <button type="submit" class="thm-btn"> Submit Now
                        <span><i class="icon-right-arrow"></i></span>
                    </button>
                </div>
                <div class="result"></div>
            </form>
        </div>
    </div>
</div>

<script src="assets/js/jquery-latest.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/jarallax.min.js"></script>
<script src="assets/js/jquery.ajaxchimp.min.js"></script>
<script src="assets/js/jquery.appear.min.js"></script>
<script src="assets/js/swiper.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/jquery.validate.min.js"></script>
<script src="assets/js/wNumb.min.js"></script>
<script src="assets/js/wow.js"></script>
<script src="assets/js/isotope.js"></script>
<script src="assets/js/owl.carousel.min.js"></script>
<script src="assets/js/jquery-ui.js"></script>
<script src="assets/js/jquery.nice-select.min.js"></script>
<script src="assets/js/marquee.min.js"></script>
<script src="assets/js/countdown.min.js"></script>
<script src="assets/js/jquery.circleType.js"></script>
<script src="assets/js/jquery.fittext.js"></script>
<script src="assets/js/jquery.lettering.min.js"></script>
<script src="assets/js/jquery-sidebar-content.js"></script>
<script src="assets/js/aos.js"></script>
<script src="assets/js/odometer.min.js"></script>
<script src="assets/js/typed-2.0.11.js"></script>
<script src="assets/js/jquery.circle-progress.min.js"></script>


<script src="assets/js/gsap/gsap.js"></script>
<script src="assets/js/gsap/ScrollTrigger.js"></script>
<script src="assets/js/gsap/SplitText.js"></script>


<!-- template js -->
<script src="assets/js/script.js"></script>

</body>

</html>