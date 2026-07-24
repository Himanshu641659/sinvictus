<?php $pageTitle = "Home";
include __DIR__ . "/includes/header.php";
?>

<section class="sections" id="home">
    <div class="hero">
        <div class="wrap">
            <div class="hero-text">
                <h1>Integrated Solutions for a Smarter Future</h1>
                <p>Innovative solutions that make businesses smarter, safer, and more efficient</p>
            </div>

            <div class="grid">
                <!-- Card 1 -->
                <article class="card">
                    <div class="card__media">
                        <img src="./assets/images/gissolution.png" alt="GIS Solution" loading="lazy">
                        <div class="badge"><i class="ri-video-on-fill"></i></div>
                        <h3>GIS Solution</h3>
                    </div>
                    <div class="card__body">
                        <p class="card__desc">Better planning, resource tracking, faster decisions.</p>
                        <a href="#" class="card-btn">Explore Now <i class="ri-external-link-line"></i></a>
                    </div>
                </article>

                <!-- Card 2 -->
                <article class="card">
                    <div class="card__media">
                        <img src="./assets/images/cctvanalytics.png" alt="CCTV Analytics" loading="lazy">
                        <div class="badge"><i class="ri-video-on-fill"></i></div>
                        <h3>CCTV Analytics</h3>
                    </div>
                    <div class="card__body">
                        <p class="card__desc">Instant alerts and video intelligence for safety and compliance.</p>
                        <a href="./cctv-analytics" class="card-btn">Explore Now <i
                                class="ri-external-link-line"></i></a>
                    </div>
                </article>

                <!-- Card 3 -->
                <article class="card">
                    <div class="card__media">
                        <img src="./assets/images/businessanalytics.png" alt="Business Analytics" loading="lazy">
                        <div class="badge"><i class="ri-video-on-fill"></i></div>
                        <h3>Business Analytics</h3>
                    </div>
                    <div class="card__body">
                        <p class="card__desc">Track KPIs, reduce downtime, improve decisions.</p>
                        <a href="#" class="card-btn">Explore Now <i class="ri-external-link-line"></i></a>
                    </div>
                </article>

                <!-- Card 4 -->
                <article class="card">
                    <div class="card__media">
                        <img src="./assets/images/engineeringsolutions.png" alt="Engineering Solutions" loading="lazy">
                        <div class="badge"><i class="ri-video-on-fill"></i></div>
                        <h3>Engineering Solutions</h3>
                    </div>
                    <div class="card__body">
                        <p class="card__desc">Design, prototype, and build systems for your needs.</p>
                        <a href="./engineering-solutions" class="card-btn">Explore Now <i
                                class="ri-external-link-line"></i></a>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="sections" id="about">
    <div class="about">
        <div class="about-left">
            <div class="about-content">
                <h2 class="about-heading">About Us</h2>
                <p class="about-description">At SINVICUTS, we believe in transforming intelligence into meaningful
                    impact. By combining advanced technologies with practical solutions, we enable businesses to operate
                    smarter, safer, and more efficiently. From converting raw data into actionable insights to
                    delivering engineering solutions that stand the test of time, we are committed to driving progress
                    that matters.</p>
            </div>
            <div class="about-content">
                <h2 class="about-heading">Who We Are</h2>
                <p class="about-description">SINVICUTS brings together technology, experience, and clear thinking to
                    help businesses work smarter. From mapping and analytics to engineering solutions, we build what our
                    clients truly need to grow and stay ahead.</p>
            </div>
            <div class="about-content">
                <h2 class="about-heading">TRUSTED BY THE COMPANIES</h2>
            </div>

            <div class="carousel">
                <div class="track" id="track">
                    <div class="cards"><img src="./assets/images/lt.png" alt=""></div>
                    <div class="cards"><img src="./assets/images/accenture.png" alt=""></div>
                    <div class="cards"><img src="./assets/images/defence.png" alt=""></div>
                    <div class="cards"><img src="./assets/images/renew.png" alt=""></div>
                </div>
            </div>


            <a href="#home"><button class="btn">Our Products<span><i
                            class="ri-external-link-line"></i></span></button></a>
        </div>
    </div>
    </div>

    <div class="about-right">

        <div class="video-shell">
            <div class="video-card">
                <video id="plyrVideo" playsinline muted preload="metadata" poster="poster.jpg">
                    <source src="./assets/video/video2.mp4" type="video/mp4" />
                </video>
            </div>
        </div>

        <div class="counters">
            <div class="counter-box">
                <span class="counter" data-target="100">0</span>+
                <p>Customers</p>
            </div>

            <div class="counter-box">
                <span class="counter" data-target="20">0</span>
                <p>Machines</p>
            </div>

            <div class="counter-box">
                <span class="counter" data-target="200">0</span>+
                <p>Employees</p>
            </div>
        </div>
    </div>

    </div>
</section>

<section class="sections" id="case">
    <main class="wrap">
        <h2>Case Study</h2>

        <section class="case-layout">
            <!-- LEFT: detail panel -->
            <article class="details" id="details">
                <div class="media">
                    <img id="detailImage" alt="Case image" />
                </div>

                <div class="meta">
                    <p><strong>Client:</strong> <span id="detailClient">—</span></p>
                    <p><strong>Challenge:</strong> <span id="detailChallenge">—</span></p>
                </div>

                <div class="block">
                    <h4>Solution:</h4>
                    <p id="detailSolution">—</p>
                </div>

                <div class="block">
                    <h4>Impact:</h4>
                    <p id="detailImpact">—</p>
                </div>
            </article>

            <!-- RIGHT: vertical list -->
            <aside class="rail">
                <button class="rail-btn" id="btnUp" aria-label="Swipe Up"><i class="ri-arrow-up-s-fill"></i></button>

                <div class="rail-viewport">
                    <ul class="rail-list" id="railList">
                        <!-- items injected here via JS, but we also want to pass data from PHP -->
                    </ul>
                </div>

                <button class="rail-btn" id="btnDown" aria-label="Swipe Down"><i
                        class="ri-arrow-down-s-fill"></i></button>
            </aside>
        </section>
    </main>
</section>

<!-- Pass PHP data to JS -->
<script>
    window.caseStudies = <?= json_encode($cases ?? []) ?>;
</script>

<section class="sections section-padding-remove mob-sections" id="contact">
    <div class="contact-container">
        <div class="contact-content">
            <div class="contact-left-container">
                <div class="form-heading">
                    <h1>Let’s Build Something Smart</h1>
                    <p>Tell us about your use‑case. We’ll reach out with a quick plan and a demo <br>tailored to your
                        needs.</p>
                </div>
                <div>

                    <form id="contactsucess" action="./contact/submit" method="POST" class="smart-form">
                        <input type="text" name="name" placeholder="Your name" required />
                        <input type="text" name="contact" placeholder="Email or Phone" required />
                        <textarea name="project" placeholder="What would you like to build?" rows="4"
                            required></textarea>
                        <button type="submit" class="btn">Send</button>
                    </form>

                </div>
            </div>
            <div class="contact-right-container">
                <h1>FAQ's</h1>
                <p>Tell us about your use‑case. We’ll reach out with a quick plan and a demo <br>tailored to your needs.
                </p>
                <div class="faq-list">
                    <div class="faq">
                        <div class="ques">
                            <h2>What industries can benefit from your GIS Solutions?</h2><i class="ri-add-line"></i>
                        </div>
                        <div class="ans">
                            <p>Our GIS (Geographic Information System) solutions are designed for diverse industries
                                such as urban planning, utilities, transportation, real estate, and infrastructure. We
                                help organizations visualize, analyze, and interpret spatial data for better
                                decision-making, asset management, and operational efficiency.</p>
                        </div>
                    </div>

                    <div class="faq">
                        <div class="ques">
                            <h2>How does your CCTV Analytics improve security and monitoring?</h2><i
                                class="ri-add-line"></i>
                        </div>
                        <div class="ans">
                            <p>Our CCTV Analytics goes beyond traditional surveillance. With AI-driven features such as
                                facial recognition, motion detection, people counting, and behavioral analysis, we
                                provide real-time insights that enhance security, optimize resource allocation, and
                                support proactive risk management.</p>
                        </div>
                    </div>

                    <div class="faq">
                        <div class="ques">
                            <h2>What makes your Business Analytics solutions different?</h2><i class="ri-add-line"></i>
                        </div>
                        <div class="ans">
                            <p>We combine advanced data modeling with industry expertise to deliver actionable insights.
                                From sales forecasting and performance dashboards to customer behavior analysis, our
                                Business Analytics solutions help companies reduce costs, improve efficiency, and unlock
                                new growth opportunities.</p>
                        </div>
                    </div>

                    <div class="faq">
                        <div class="ques">
                            <h2>What kind of Engineering Solutions do you provide?</h2><i class="ri-add-line"></i>
                        </div>
                        <div class="ans">
                            <p>Our Engineering Solutions cover design, prototyping, automation, and process
                                optimization. Whether it’s mechanical, electrical, or integrated systems, we support
                                clients with innovative, reliable, and scalable engineering services tailored to meet
                                both current and future requirements.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer">
            <div class="heliware-container">
                <h1>Authorized Partner by</h1>
                <img src="./assets/images/Heliwarelogo.png" alt="Heliware Logo">
            </div>
            <div class="footer-container">
                <div class="footer-content-a">
                    <a href="tel:9220879696"><i class="ri-phone-fill"></i> +91 9220879696</a>
                </div>
                <div class="footer-content-b">
                    <a href="mailto:info@sinvictus.com"><i class="ri-mail-fill"></i> info@sinvictus.com</a>
                </div>
                <div class="footer-content-c">
                    <a href="https://maps.app.goo.gl/VngrzvmjUStpuoNP9" target="_blank"><i class="ri-map-pin-fill"></i>
                        C-5,Ashok Vihar, Phase-I, New Delhi - 110052</a>
                </div>
                <div class="footer-content-d">
                    <div>
                        <a href="#"><i class="ri-facebook-circle-fill"></i></a>
                        <a href="#"><i class="ri-instagram-fill"></i></a>
                        <a href="#"><i class="ri-linkedin-box-fill"></i></a>
                        <a href="#"><i class="ri-youtube-fill"></i></a>
                    </div>
                    <div>
                        <a href="#">© 2026 All rights reserved.</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.plyr.io/3.7.8/plyr.polyfilled.js"></script>
<script src="./assets/js/nav.js"></script>
<script src="./assets/js/script.js"></script>
<script src="./assets/js/casestudy.js"></script>
</body>