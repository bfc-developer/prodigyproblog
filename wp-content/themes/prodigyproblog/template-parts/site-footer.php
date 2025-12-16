<section class="footer_bgcolor pt-5 pb-3">
    <div class="container-lg">
        <div class="row justify-content-between">

            <div class="col-md-6 mb-4">
                <div class="mb-3">
                    <a class="footerlogo" href="<?php echo esc_url(home_url('/')); ?>">
                        <?php if (get_header_image()) : ?>
                            <img src="<?php header_image(); ?>" height="<?php echo esc_attr(get_custom_header()->height); ?>" alt="<?php bloginfo('name'); ?> - <?php bloginfo('description'); ?>">
                        <?php endif; ?>
                        <?php if (!get_header_image()) : ?>
                            <?php bloginfo('name'); ?>
                        <?php endif; ?>
                    </a>

                </div>
                <div class="">
                    <p class="text-dark fs-7 footer_address">
                        C.P.-61, Viraj Khand–4,Viraj Khand <br /> Gomti Nagar, Lucknow, Uttar Pradesh <br /> 226010
                    </p>
                    <p class="text-dark footer_mailname">
                        Call: <strong class="text-dark">+91-522-3514141 </strong>
                        E-mail: <strong class="text-dark"> customersupport@bfccapital.com</strong>
                    </p>
                </div>
                <div class="d-flex gap-4 mt-3 footer_socialicon">
                    <a href="https://www.instagram.com/bfcprodigypro/" target="_blank">
                        <i class="bi bi-instagram fs-5"></i>
                    </a>
                    <a href="https://x.com/BFCProdigy_Pro" target="_blank">
                        <i class="bi bi-twitter-x"></i>
                    </a>
                    <a href="https://www.facebook.com/share/1aBRpSJSAS/?mibextid=wwXIfr" target="_blank">
                        <i class="bi bi-facebook fs-5"></i>
                    </a>
                    <a href="https://www.youtube.com/channel/UCqQAOdvo3ryATp5jT0ZHqIA" target="_blank">
                        <i class="bi bi-youtube fs-5"></i>
                    </a>
                    <a href="https://api.whatsapp.com/send/?phone=%2B917347700888&text&type=phone_number&app_absent=0">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="row">

                    <div class="col-lg-4 col-md-6 mb-4 footer_links btn_bottom_hover">
                        <h6 class="">Company</h6>
                        <ul class="list-unstyled">
                            <li><a href="https://prodigypro.co.in/about-us">About Us</a></li>
                            <li><a href="#">Contact</a></li>
                            <li><a href="<?php echo esc_url(home_url('/')); ?>">Blog</a></li>
                            <li><a href="https://prodigypro.co.in/Sif">SIF</a></li>
                            <li><a href="#"></a></li>
                        </ul>
                    </div>

                    <div class="col-lg-4 col-md-6 mb-4 footer_links btn_bottom_hover">
                        <h6 class="">Quick Links</h6>
                        <ul class="list-unstyled">
                            <li><a href="https://prodigypro.co.in/best-mutual-funds">Best Mutual Funds</a></li>
                            <li><a href="https://prodigypro.co.in/faq">FAQ</a></li>
                            <li><a href="https://prodigypro.co.in/testimonials">Testimonials</a></li>
                            <li><a href="https://prodigypro.co.in/financial-planning">Financial Planning</a></li>
                        </ul>
                    </div>

                    <div class="col-lg-4 col-md-6 mb-4 footer_links btn_bottom_hover">
                        <h6 class="">Legal</h6>
                        <ul class="list-unstyled">
                            <li><a href="https://prodigypro.co.in/terms-conditions">Terms & conditions</a></li>
                            <li><a href="https://prodigypro.co.in/privacy-policy">Privacy policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-top py-4 text-muted">
            <p>© <?php echo esc_html(date('Y')); ?>, BFC Capital. All Rights Reserved.</p>
        </div>
    </div>
</section>