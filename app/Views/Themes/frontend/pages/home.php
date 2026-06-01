<div class="edrea_tm_all_wrap" data-magic-cursor="show" data-enter="fadeInUp" data-exit="">

    <!-- PRELOADER -->
    <div id="preloader"><div class="loader_line"></div></div>

    <!-- WAVE DOTS -->
    <div class="waves"></div>

    <!-- MOBILE MENU -->
    <div class="edrea_tm_topbar fixed top-0 left-0 right-0 h-[50px] bg-black z-[10] hidden">
        <div class="topbar_inner w-full h-full clear-both flex items-center justify-between pb-0 pt-[0px] px-[20px]">
            <div class="logo">
                <a href="#"><img class="max-w-[140px] max-h-[40px]" src="<?= base_url('assets/frontend/img/logo/logo.png') ?>" alt="Karyadut"></a>
            </div>
            <div class="trigger">
                <div class="hamburger hamburger--slider">
                    <div class="hamburger-box"><div class="hamburger-inner"></div></div>
                </div>
            </div>
        </div>
    </div>

    <div class="edrea_tm_mobile_menu fixed top-[50px] right-[-200px] h-[100vh] w-[200px] z-[15] bg-black transition-all duration-300">
        <div class="inner relative w-full h-full text-right px-[20px] pt-[50px] pb-[20px]">
            <ul class="transition_link m-0 list-none">
                <li class="active mb-[7px]"><a class="text-white-color font-poppins" href="#home">Home</a></li>
                <li class="mb-[7px]"><a class="text-white-color font-poppins" href="#contact">Contact Us</a></li>
                <li><a class="text-white-color font-poppins" href="https://karyadut.blogspot.com/" target="_blank">Blog</a></li>
            </ul>
        </div>
    </div>
    <!-- /MOBILE MENU -->

    <!-- HEADER -->
    <div class="edrea_tm_header fixed w-[900px] translate-x-[-50%] left-[50%]">
        <div class="header_inner w-full h-auto float-left pt-[40px] flex items-center justify-between">
            <div class="logo">
                <a href="#"><img class="max-w-[100px]" src="<?= base_url('assets/frontend/img/logo/logo.png') ?>" alt="Karyadut"></a>
            </div>
            <div class="menu">
                <ul class="transition_link m-0 list-none">
                    <li class="active mr-[30px] inline-block">
                        <a class="text-white-color font-poppins font-medium transition-all duration-300" href="#home">Home</a>
                    </li>
                    <li class="mr-[30px] inline-block">
                        <a class="text-white-color font-poppins font-medium transition-all duration-300" href="#contact">Contact Us</a>
                    </li>
                    <li class="inline-block">
                        <a class="text-white-color font-poppins font-medium transition-all duration-300" href="https://karyadut.blogspot.com/" target="_blank">Blog</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- /HEADER -->

    <!-- CONTENT -->
    <div class="edrea_tm_content fixed w-[900px] top-[100px] bottom-[100px] left-[50%] translate-x-[-50%]">

        <!-- HOME -->
        <div class="edrea_tm_section animated" id="home">
            <div class="section_inner">
                <div class="edrea_tm_home w-full h-auto clear-both float-left text-center">

                    <h3 class="karya-txt" style="font-size:29px;">
                        <span class="text-pink-color uppercase">Karyadut</span>
                    </h3>

                    <h3 class="name" style="font-size:20px;margin:40px 0;font-weight:500;">
                        <span class="text-white-color">A Free Platform Built to Empower All</span>
                    </h3>

                    <h3 class="job text-[25px] font-medium text-main-color mb-[40px]">
                        <span class="cd-headline rotate-1">
                            <span class="cd-words-wrapper">
                                <?php foreach ($features as $key => $feature): ?>
                                    <b class="text-pink-color <?= $key === 0 ? 'is-visible' : '' ?>"
                                       style="font-size:19px;">
                                        <?= esc($feature) ?>
                                    </b>
                                <?php endforeach; ?>
                            </span>
                        </span>
                    </h3>

                    <div class="download-bttn transition_link">
                        <a href="#customer_service_request" style="font-size:14px;">Send Request</a>
                    </div>
                    <div class="download-bttn">
                        <a href="https://play.google.com/store/apps/details?id=com.karyadutTechno.app&pcampaignid=web_share"
                           target="_blank" style="font-size:14px;">Join Now</a>
                    </div>
                    <div class="about-link text-white-color">
                        <a href="about-us" target="_blank">Read more</a>
                    </div>

                </div>
            </div>
        </div>
        <!-- /HOME -->

        <!-- CONTACT -->
        <div class="edrea_tm_section" id="contact">
            <div class="section_inner">
                <div class="edrea_tm_contact w-full h-auto clear-both float-left">
                    <div class="edrea_tm_main_title">
                        <h3>Get in <span class="text-pink-color">Touch</span></h3>
                    </div>
                    <div class="wrapper w-full h-auto clear-both float-left flex pt-[60px]">
                        <div class="left pr-[50px]">
                            <ul class="m-0 list-none">
                                <?php
                                $contactItems = [
                                    ['icon' => 'icon-location', 'href' => '#', 'class' => 'href_location', 'text' => 'MATHIYA BRIT BANDOBASTI(BAITHANIA), WARD NO 9, P.S- MAJHAULIA, DIST- BETTIAH'],
                                    ['icon' => 'icon-phone',    'href' => 'tel:+918935809678',              'class' => '',             'text' => '+91 8935809678'],
                                    ['icon' => 'icon-mail-1',   'href' => 'mailto:Info.karyadut@gmail.com', 'class' => '',             'text' => 'Info.karyadut@gmail.com'],
                                ];
                                foreach ($contactItems as $item): ?>
                                    <li class="mb-[20px] w-full float-left">
                                        <div class="list_inner w-full h-auto clear-both float-left relative bg-[#222] rounded-[10px] p-[10px]">
                                            <i class="<?= $item['icon'] ?> text-pink-color text-[16px] absolute left-[20px] top-1/2 mt-[1px] translate-y-[-50%]"></i>
                                            <span class="inline-block pl-[48px]">
                                                <a href="<?= $item['href'] ?>"
                                                   class="<?= $item['class'] ?> text-white-color transition-all duration-300 hover:text-pink-color">
                                                    <?= esc($item['text']) ?>
                                                </a>
                                            </span>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /CONTACT -->

        <!-- SERVICE REQUEST -->
        <div class="edrea_tm_section" id="customer_service_request">
            <div class="section_inner">
                <div class="edrea_tm_contact w-full h-auto clear-both float-left">
                    <div class="edrea_tm_main_title">
                        <h3>Service <span class="text-pink-color">Request</span></h3>
                    </div>

                    <div id="response"></div>

                    <div class="wrapper w-full h-auto clear-both float-left flex pt-[5px]">
                        <div class="right">
                            <div class="fields w-full h-auto clear-both float-left">
                                <form action="<?= base_url('/') ?>" method="post"
                                      class="contact_form" id="service_request_form">
                                    <?= csrf_field() ?>

                                    <div class="first w-full float-left mb-[20px]">
                                        <ul class="ml-[-20px] list-none">

                                            <!-- Category -->
                                            <li class="m-0 w-1/3 pl-[20px] float-left">
                                                <div class="list_inner w-full h-auto clear-both float-left bg-[#222] rounded-[10px] mb-[20px]">
                                                    <select class="w-full h-[44px] bg-transparent border-none text-main-color p-[10px] font-poppins"
                                                            name="category" id="category" required>
                                                        <option value="">Select Category</option>
                                                    </select>
                                                </div>
                                            </li>

                                            <!-- Subcategory (hidden until category selected) -->
                                            <li class="m-0 w-1/3 pl-[20px] float-left" id="subcat-box" style="display:none;">
                                                <div class="list_inner w-full h-auto clear-both float-left bg-[#222] rounded-[10px] mb-[20px]">
                                                    <select class="w-full h-[44px] bg-transparent border-none text-main-color p-[10px] font-poppins"
                                                            name="subcategory" id="subcategory" required>
                                                    </select>
                                                </div>
                                            </li>

                                            <!-- Pincode -->
                                            <li class="m-0 w-1/3 pl-[20px] float-left">
                                                <div class="list_inner w-full h-auto clear-both float-left bg-[#222] rounded-[10px] mb-[20px]">
                                                    <input class="w-full h-[45px] bg-transparent border-none text-main-color p-[20px] font-poppins"
                                                           name="pincode" type="number" placeholder="Pincode"
                                                           autocomplete="off" required>
                                                </div>
                                            </li>

                                            <!-- City (hidden until pincode entered) -->
                                            <li class="m-0 w-1/3 pl-[20px] float-left" id="city-box" style="display:none;">
                                                <div class="list_inner w-full h-auto clear-both float-left bg-[#222] rounded-[10px] mb-[20px]">
                                                    <select class="w-full h-[44px] bg-transparent border-none text-main-color p-[10px] font-poppins"
                                                            name="city" id="city" required>
                                                    </select>
                                                </div>
                                            </li>

                                            <!-- Image (conditional) -->
                                            <li class="m-0 w-1/3 pl-[20px] float-left" id="image-box" style="display:none;">
                                                <div class="list_inner w-full h-auto clear-both float-left bg-[#222] rounded-[10px] mb-[20px]">
                                                    <input class="w-full h-[44px] bg-transparent border-none text-main-color p-[6px] font-poppins"
                                                           name="image" type="file" placeholder="Image" autocomplete="off">
                                                </div>
                                            </li>

                                            <!-- Name -->
                                            <li class="m-0 w-1/3 pl-[20px] float-left">
                                                <div class="list_inner w-full h-auto clear-both float-left bg-[#222] rounded-[10px] mb-[20px]">
                                                    <input class="w-full h-[45px] bg-transparent border-none text-main-color p-[20px] font-poppins"
                                                           name="name" type="text" placeholder="Name"
                                                           autocomplete="off" required>
                                                </div>
                                            </li>

                                            <!-- Phone -->
                                            <li class="m-0 w-1/3 pl-[20px] float-left">
                                                <div class="list_inner w-full h-auto clear-both float-left bg-[#222] rounded-[10px] mb-[20px]">
                                                    <input class="w-full h-[45px] bg-transparent border-none text-main-color p-[20px] font-poppins"
                                                           name="phone" type="number" placeholder="Phone Number"
                                                           autocomplete="off" required>
                                                </div>
                                            </li>

                                            <!-- OTP (hidden) -->
                                            <li class="m-0 w-1/3 pl-[20px] float-left" id="otp-box" style="display:none;">
                                                <input type="text" name="otp" class="form-control"
                                                       placeholder="Enter OTP" id="otp">
                                            </li>

                                            <!-- Date & Time -->
                                            <li class="m-0 w-1/3 pl-[20px] float-left">
                                                <div class="list_inner w-full h-auto clear-both float-left bg-[#222] rounded-[10px] mb-[20px]">
                                                    <input class="w-full h-[45px] bg-transparent border-none text-main-color p-[20px] font-poppins"
                                                           name="date_time" type="text" id="datetime"
                                                           placeholder="Date & Time" autocomplete="off"
                                                           readonly inputmode="none" required>
                                                </div>
                                            </li>

                                            <!-- Address -->
                                            <li class="m-0 w-full pl-[20px]">
                                                <div class="last w-full float-left bg-[#222] rounded-[10px] mb-[20px]">
                                                    <input type="text"
                                                           class="w-full h-[108px] bg-transparent border-none text-main-color p-[20px] font-poppins"
                                                           name="address" placeholder="Address"
                                                           autocomplete="off" required>
                                                </div>
                                            </li>

                                            <!-- Description -->
                                            <li class="m-0 w-full pl-[20px]">
                                                <div class="last w-full float-left bg-[#222] rounded-[10px] mb-[20px]">
                                                    <textarea class="w-full h-[108px] bg-transparent border-none text-main-color resize-none p-[20px] font-poppins"
                                                              name="description" placeholder="Description" required></textarea>
                                                </div>
                                            </li>

                                            <!-- Terms -->
                                            <li class="m-0 w-full pl-[20px]">
                                                <div class="custom-checkbox w-full rounded-[10px] mb-[20px]">
                                                    <input type="checkbox" id="terms" name="terms" required>
                                                    <label for="terms">
                                                        By sending the request, you agree to our
                                                        <a href="https://karyadut.com/terms-conditions" target="_blank">Terms & Conditions</a>
                                                        and
                                                        <a href="https://karyadut.com/privacy-policy" target="_blank">Privacy Policy</a>.
                                                    </label>
                                                </div>
                                            </li>

                                            <!-- reCAPTCHA + Submit -->
                                            <li class="m-0 w-full pl-[20px]">
                                                <div class="edrea_tm_button mt-0">
                                                    <div class="g-recaptcha" data-sitekey="6Ld8eOcrAAAAAJJznHULds2alGaKpRZxl-G-t8Pv"></div>
                                                    <button type="submit" id="submitBtn">Submit</button>
                                                </div>
                                            </li>

                                        </ul>
                                        <div class="returnmessage mb-[20px] clear-both"></div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /SERVICE REQUEST -->

    </div>
    <!-- /CONTENT -->

    <!-- MAGIC CURSOR -->
    <div class="mouse-cursor cursor-outer"></div>
    <div class="mouse-cursor cursor-inner"></div>

    <!-- FIXED RIGHT PANEL -->
    <div class="fixed-right-panel">
        <a href="<?= base_url('certificate') ?>" target="_blank" class="recognition-btn">Recognition</a>
        <div class="social-icons">
            <?php
            $socialLinks = [
                ['href' => 'https://api.whatsapp.com/send?phone=918935809678', 'title' => 'Chat on WhatsApp',  'src' => 'https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg',                     'alt' => 'WhatsApp'],
                ['href' => 'https://www.facebook.com/KaryadutApp',             'title' => 'Visit Facebook',     'src' => 'https://upload.wikimedia.org/wikipedia/commons/1/1b/Facebook_icon.svg',              'alt' => 'Facebook'],
                ['href' => 'https://www.instagram.com/karyadutapp',            'title' => 'Visit Instagram',    'src' => 'https://upload.wikimedia.org/wikipedia/commons/a/a5/Instagram_icon.png',             'alt' => 'Instagram'],
                ['href' => 'https://www.youtube.com/@KARYADUT',                'title' => 'Visit YouTube',      'src' => 'https://img.icons8.com/color/32/youtube-play.png',                                   'alt' => 'YouTube'],
            ];
            foreach ($socialLinks as $s): ?>
                <a href="<?= $s['href'] ?>" target="_blank" title="<?= $s['title'] ?>">
                    <img src="<?= $s['src'] ?>" alt="<?= $s['alt'] ?>">
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <div class="footer-left">
            <strong>Copyright</strong> Karyadut &copy; 2021-<?= esc($year) ?>
        </div>
        <div class="footer-right">
            <a href="https://play.google.com/store/apps/details?id=com.karyadutTechno.app&pcampaignid=web_share"
               target="_blank">
                <img src="<?= base_url('assets/frontend/img/playstore.png') ?>" alt="PlayStore" style="height:50px;">
            </a>
        </div>
    </div>

</div>
<!-- /WRAPPER ALL -->

<!-- SUCCESS POPUP -->
<div class="popup-overlay" style="display:none;">
    <div class="popup-box">
        <button class="close-btn">&times;</button>
        <p class="popup-message">
            आपका सर्विस अनुरोध <span class="order_id"></span> को सफलतापूर्वक
            उससे सम्बन्धित सर्विस देने वाले लोगों के पास भेज दिया गया है।
            जल्द ही इच्छुक सर्विस देने वाले आपके पास अपना सर्विस देने के लिए प्रस्ताव भेजेंगे।
        </p>
        <p class="popup-message">
            सभी फीचर्स का पूरा लाभ उठाने के लिए अभी कार्यदूत ऐप डाउनलोड करें!
        </p>
        <a href="https://play.google.com/store/apps/details?id=com.karyadutTechno.app&pcampaignid=web_share"
           class="download-btn" target="_blank">Download App</a>
    </div>
</div>

<!-- SCRIPTS -->
<script src="<?= base_url('assets/frontend/js/jquery.js') ?>"></script>
<script src="<?= base_url('assets/frontend/js/plugins.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/frontend/js/init.js?v=' . time()) ?>"></script>

<script>
flatpickr("#datetime", {
    enableTime:    true,
    dateFormat:    "Y-m-d h:i K",
    minDate:       "today",
    disableMobile: true,
    defaultDate:   new Date(new Date().getTime() + 60 * 60000),
    onReady: function(selectedDates, dateStr, instance) {
        const now = new Date();
        instance.set("minDate", new Date(now.getTime() + 10 * 60000));
    },
    onOpen: function(selectedDates, dateStr, instance) {
        const now = new Date();
        instance.set("minDate", new Date(now.getTime() + 10 * 60000));
    },
    onChange: function(selectedDates, dateStr, instance) {
        const now      = new Date();
        const selected = selectedDates[0];
        const minFuture = new Date(now.getTime() + 10 * 60000);
        if (selected && selected.toDateString() === now.toDateString()) {
            instance.set("minTime", minFuture.getHours() + ":" + minFuture.getMinutes());
        } else {
            instance.set("minTime", "00:00");
        }
    }
});
</script>
