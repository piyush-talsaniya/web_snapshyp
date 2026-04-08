<?php
$page_title = "Contact Us | Snapshpy";
include 'includes/header.php';
?>
<!--Page Header Start-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg.jpg);">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <div class="page-header__img-1">
                <img src="assets/images/resources/page-header-img-1.png" alt="">
            </div>
            <div class="page-header__shape-1 float-bob-y">
                <img src="assets/images/shapes/page-header-shape-1.png" alt="">
            </div>
            <h3>Contact</h3>
            <div class="thm-breadcrumb__inner">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><span class="fas fa-angle-right"></span></li>
                    <li>Contact</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<!--Page Header End--><!--Contact Info Start-->
<section class="contact-info">
    <div class="container">
        <div class="row">
            <!--Contact Two Single Start-->
            <div class="col-xl-3 col-sm-6 wow fadeInLeft" data-wow-delay="100ms">
                <div class="contact-info__single">
                    <div class="contact-info__icon">
                        <span class="icon-phone-call"></span>
                    </div>
                    <p>Contact Us</p>
                    <div class="d-none d-sm-block"></div><br class="d-none d-sm-block">
                    <h5><a href="tel:+91 84878 81121">+91 84878 81121</a></h5>
                </div>
            </div>
            <!--Contact Two Single End-->
            <!--Contact Two Single Start-->
            <div class="col-xl-3 col-sm-6 wow fadeInUp" data-wow-delay="200ms">
                <div class="contact-info__single">
                    <div class="contact-info__icon">
                        <span class="icon-email"></span>
                    </div>
                    <p>Mail Us</p>
                    <div class="d-none d-sm-block"></div><br class="d-none d-sm-block">
                    <h5 style="word-break:break-all"><a href="mailto:Support@Snapshpy.in">Support@Snapshpy.in</a>
                    </h5>

                </div>
            </div>
            <!--Contact Two Single End-->
            <!--Contact Two Single Start-->
            <div class="col-xl-3 col-sm-6 wow fadeInRight" data-wow-delay="300ms">
                <div class="contact-info__single">
                    <div class="contact-info__icon">
                        <span class="icon-24-hours-service"></span>
                    </div>
                    <p>Working Hours</p>
                    <h5>Monday - Friday
                        <br> 9:00 AM - 5:00 PM
                    </h5>
                </div>
            </div>
            <!--Contact Two Single End-->
            <!--Contact Two Single Start-->
            <div class="col-xl-3 col-sm-6 wow fadeInRight" data-wow-delay="400ms">
                <div class="contact-info__single">
                    <div class="contact-info__icon">
                        <span class="icon-location1"></span>
                    </div>
                    <p>Our Office Location</p>
                    <h5>Bhadar Road Near Lucky Enterprise Upleta, 360490</h5>
                </div>
            </div>
            <!--Contact Two Single End-->
        </div>
    </div>
</section>
<!--Contact Info End-->

<!--Contact Page Start-->
<section class="contact-page">
    <div class="container">
        <div class="contact-page__inner">
            <div class="row">
                <div class="col-xl-6">
                    <div class="contact-page__left">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1625.9437420062843!2d70.28499354516593!3d21.737087950012718!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3957f2f98d9e8dd3%3A0xed194a2c5e1e33b6!2sUpleta%2C%20Gujarat%20360490!5e1!3m2!1sen!2sin!4v1773465264816!5m2!1sen!2sin"
                            class="google-map__one" allowfullscreen></iframe>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="contact-page__right">
                        <h3 class="contact-page__form-title">Get A Free Quote</h3>
                        <form class="contact-form-validated contact-page__form"
                            action="https://dreamlayout.mnsithub.com/php/tanspotphp/assets/inc/sendemail.php"
                            method="POST">
                            <input type="hidden" name="_token"
                                value="02454605bbdf2831da3cfac0ea96c8551acd3ca16a1073711ba51101302ca09f">
                            <div class="row">
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="contact-page__input-box">
                                        <input type="text" name="name" placeholder="Your name" required="">
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="contact-page__input-box">
                                        <input type="email" name="email" placeholder="Your Email" required="">
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="contact-page__input-box">
                                        <input type="text" placeholder="Phone" name="phone" required="">
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="contact-page__input-box">
                                        <input type="text" placeholder="Subject" name="subject" required="">
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="contact-page__input-box text-message-box">
                                        <textarea name="message" placeholder="Messege" required=""></textarea>
                                    </div>
                                    <div class="contact-page__btn-box">
                                        <button type="submit"
                                            class="footer-widget__newsletter-btn thm-btn foot-btn">Send
                                            A Message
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
<!--Contact Page End-->
<?php include 'includes/footer.php'; ?>