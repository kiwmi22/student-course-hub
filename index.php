<?php
/*
|--------------------------------------------------------------------------
| HOME PAGE
|--------------------------------------------------------------------------
| This is the first page users see.
| It acts like a simple landing page for the coursework project.
|
| Main purposes of this page:
| - introduce the website
| - show the main navigation options
| - link users to the important pages
| - explain how students can build on this starter
*/

// Include the shared header.
include 'includes/header.php';
?>

<main id="main-content">

    <!--
        HERO SECTION
        This is the large first section at the top of the home page.
        It gives the user a quick explanation of what the site is for.
    -->
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <p class="eyebrow">Welcome to Northgate University</p>
                <h2>Discover Your Future at Northgate University</h2>

                <!--
                    lead is a larger intro paragraph.
                    It explains what the starter already contains.
                -->
                <p class="lead">
                    Explore our wide range of undergraduate and postgraduate
                    degree programmes. Find the course that is right for you
                    and register your interest today.
                </p>

                <!-- A button group keeps action links together -->
                <div class="button-group">
                    <a class="btn btn-primary" href="pages/programmes.php">Browse Programmes</a>
                    <a class="btn btn-outline" href="pages/interest-form.php">Register Interest</a>
                </div>
            </div>

            <div class="hero-card card">
                <h3>Why Choose Us?</h3>
                <ul class="feature-list">
                    <li>Over 10 degree programmes available</li>
                    <li>World-class faculty and research</li>
                    <li>Undergraduate and postgraduate options</li>
                    <li>Strong industry connections</li>
                    <li>Located in the heart of Manchester</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- STATS SECTION -->
    <section class="section" style="background: #0f1722; color: #fff; padding: 2rem 0;">
        <div class="container">
            <div class="grid grid-3" style="text-align: center;">
                <div>
                    <h2 style="font-size: 2.5rem; margin: 0; color: #7db2ff;">10+</h2>
                    <p style="margin: 0.25rem 0 0; color: #a0aec0;">Degree Programmes</p>
                </div>
                <div>
                    <h2 style="font-size: 2.5rem; margin: 0; color: #7db2ff;">31+</h2>
                    <p style="margin: 0.25rem 0 0; color: #a0aec0;">Modules Available</p>
                </div>
                <div>
                    <h2 style="font-size: 2.5rem; margin: 0; color: #7db2ff;">20+</h2>
                    <p style="margin: 0.25rem 0 0; color: #a0aec0;">Expert Staff Members</p>
                </div>
            </div>
        </div>
    </section>

    <!--
        MAIN MENU SECTION
        These cards act like shortcuts to different parts of the project.
    -->
    <section class="section">
        <div class="container">
            <div class="section-heading" style="text-align: center;">
                <p class="eyebrow">Explore</p>
                <h2>Everything you need in one place</h2>
                <p>Browse our programmes, meet our staff and register your interest all from one portal.</p>
            </div>

            <div class="grid grid-3">
                <article class="card">
                    <div style="font-size: 2rem; margin-bottom: 0.75rem;">🎓</div>
                    <h3>Browse Programmes</h3>
                    <p>
                        Explore our undergraduate and postgraduate degree
                        programmes and find the right course for you.
                    </p>
                    <a class="text-link" href="pages/programmes.php">View all programmes</a>
                </article>

                <article class="card">
                    <div style="font-size: 2rem; margin-bottom: 0.75rem;">📚</div>
                    <h3>Explore Modules</h3>
                    <p>
                        See all the modules we offer across our programmes
                        and find out who leads each one.
                    </p>
                    <a class="text-link" href="pages/modules.php">View all modules</a>
                </article>

                <article class="card">
                    <div style="font-size: 2rem; margin-bottom: 0.75rem;">👥</div>
                    <h3>Meet the Staff</h3>
                    <p>
                        Get to know our experienced faculty members who
                        lead our programmes and modules.
                    </p>
                    <a class="text-link" href="pages/staff.php">Meet our staff</a>
                </article>
            </div>
        </div>
    </section>

    <!-- CAMPUS IMAGE SECTION -->
    <section style="
        background: linear-gradient(rgba(15, 23, 34, 0.6), rgba(15, 23, 34, 0.6)),
                    url('assets/images/campus.jpg') center center / cover no-repeat;
        padding: 5rem 0;
        color: #fff;
        text-align: center;
    ">
        <div class="container">
            <p class="eyebrow" style="color: #7db2ff;">Our Campus</p>
            <h2 style="font-size: 2rem; margin: 0.5rem 0 1rem;">A world class learning environment</h2>
            <p style="max-width: 600px; margin: 0 auto 1.5rem; opacity: 0.9; font-size: 1.05rem;">
                Our modern campus is located in the heart of Manchester,
                offering students access to cutting-edge facilities,
                research labs and collaborative learning spaces.
            </p>
            <a class="btn btn-primary" href="pages/programmes.php">Explore Programmes</a>
        </div>
    </section>

    <!--
        BUILD ORDER SECTION
        This teaches beginners what to do next after opening the starter.
    -->
    <section class="section section-muted">
        <div class="container">
            <div class="section-heading" style="text-align: center;">
                <p class="eyebrow">How It Works</p>
                <h2>Your journey starts here</h2>
                <p>Three simple steps to find your perfect programme.</p>
            </div>

            <div class="timeline">
                <div class="timeline-item">
                    <span>1</span>
                    <div>
                        <h3>Browse our programmes</h3>
                        <p>
                            Explore our full range of undergraduate and postgraduate
                            degrees and find the one that matches your ambitions.
                        </p>
                    </div>
                </div>

                <div class="timeline-item">
                    <span>2</span>
                    <div>
                        <h3>Register your interest</h3>
                        <p>
                            Let us know which programme interests you and we will
                            send you updates about open days and application deadlines.
                        </p>
                    </div>
                </div>

                <div class="timeline-item">
                    <span>3</span>
                    <div>
                        <h3>Apply and join us</h3>
                        <p>
                            When you are ready, submit your application and
                            begin your journey with us at Northgate University.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STUDENTS IMAGE SECTION -->
    <section style="
        background: linear-gradient(rgba(15, 23, 34, 0.65), rgba(15, 23, 34, 0.65)),
                    url('assets/images/students.jpg') center center / cover no-repeat;
        padding: 5rem 0;
        color: #fff;
        text-align: center;
    ">
        <div class="container">
            <p class="eyebrow" style="color: #7db2ff;">Register Your Interest</p>
            <h2 style="font-size: 2rem; margin: 0.5rem 0 1rem;">Take the first step today</h2>
            <p style="max-width: 600px; margin: 0 auto 1.5rem; opacity: 0.9; font-size: 1.05rem;">
                Tell us which programme you are interested in and we will
                keep you informed about everything you need to know —
                from open days to application deadlines.
            </p>
            <a class="btn btn-primary" href="pages/interest-form.php">Register Your Interest</a>
        </div>
    </section>

    <!-- CONTACT SECTION -->
    <section class="section">
        <div class="container">
            <div class="section-heading" style="text-align: center;">
                <p class="eyebrow">Get In Touch</p>
                <h2>Contact us</h2>
                <p>We are here to help with any questions about our programmes.</p>
            </div>

            <div class="grid grid-3">
                <article class="card" style="text-align: center;">
                    <div style="font-size: 2rem; margin-bottom: 0.75rem;">📍</div>
                    <h3>Our Location</h3>
                    <p>12 Academic Way<br>Manchester, M1 3GH<br>United Kingdom</p>
                </article>

                <article class="card" style="text-align: center;">
                    <div style="font-size: 2rem; margin-bottom: 0.75rem;">📞</div>
                    <h3>Phone</h3>
                    <p>+44 161 496 3200</p>
                    <p style="color: var(--text-soft); font-size: 0.9rem;">
                        Monday to Friday<br>9:00 AM — 5:00 PM
                    </p>
                </article>

                <article class="card" style="text-align: center;">
                    <div style="font-size: 2rem; margin-bottom: 0.75rem;">✉️</div>
                    <h3>Email</h3>
                    <p>
                        <a href="mailto:admissions@northgate.ac.uk">admissions@northgate.ac.uk</a>
                    </p>
                    <p style="color: var(--text-soft); font-size: 0.9rem;">
                        We aim to respond<br>within 2 working days
                    </p>
                </article>
            </div>
        </div>
    </section>

</main>

<?php
// Include the shared footer at the bottom of the page.
include 'includes/footer.php';
?>