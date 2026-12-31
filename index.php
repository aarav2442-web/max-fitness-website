
<?php

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Generate CSRF token for membership enquiry
if (empty($_SESSION["enquiry_csrf"])) {
    $_SESSION["enquiry_csrf"] = bin2hex(random_bytes(32));
}

require_once "includes/header.php";

?>

<!-- HERO SECTION -->
<section class="hero-section" id="home">

    <div class="hero-overlay"></div>

    <div class="container hero-content">

        <p class="hero-subtitle">
            WELCOME TO MAX FITNESS
        </p>

        <h1>
            BUILD YOUR <span>STRONGEST</span><br>
            VERSION.
        </h1>

        <p class="hero-description">
            Train harder. Stay disciplined.
            Transform your body and achieve your fitness goals.
        </p>

        <div class="hero-buttons">

            <a href="#membership" class="btn btn-red">
                JOIN OUR GYM
            </a>

            <a href="#programs" class="btn btn-outline-light">
                EXPLORE PROGRAMS
            </a>

        </div>

    </div>

    <div class="hero-bottom-text">
        NO EXCUSES. JUST RESULTS.
    </div>

</section>


<!-- ABOUT SECTION -->
<section class="about-section section-padding" id="about">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <img
                    src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1000"
                    class="img-fluid about-image"
                    alt="Modern fitness gym interior"
                >

            </div>

            <div class="col-lg-6">

                <p class="section-label">WHO WE ARE</p>

                <h2 class="section-title">
                    MORE THAN A GYM.<br>
                    <span>A LIFESTYLE.</span>
                </h2>

                <p class="section-description">
                    At MAX FITNESS, we believe fitness is not just
                    about lifting weights. It is about discipline,
                    confidence and becoming better every day.
                </p>

                <p class="section-description">
                    Whether you are a beginner or an experienced
                    athlete, our goal is to help you reach your
                    fitness potential.
                </p>

                <a href="#contact" class="btn btn-red">
                    START YOUR JOURNEY
                </a>

            </div>

        </div>

    </div>

</section>


<!-- PROGRAMS SECTION -->
<section class="programs-section section-padding" id="programs">

    <div class="container">

        <div class="text-center section-heading">

            <p class="section-label">WHAT WE OFFER</p>

            <h2 class="section-title">
                OUR <span>PROGRAMS</span>
            </h2>

            <p class="section-description">
                Find the right training program for your goals.
            </p>

        </div>

        <div class="row g-4">

            <!-- Program 1 -->
            <div class="col-md-4">

                <div class="program-card">

                    <img
                        src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?w=800"
                        alt="Strength training"
                    >

                    <div class="program-info">

                        <h3>STRENGTH TRAINING</h3>

                        <p>
                            Build muscle, improve strength and
                            increase your performance.
                        </p>

                        <a href="#contact">ENQUIRE NOW →</a>

                    </div>

                </div>

            </div>


            <!-- Program 2 -->
            <div class="col-md-4">

                <div class="program-card">

                    <img
                        src="https://images.unsplash.com/photo-1538805060514-97d9cc17730c?w=800"
                        alt="Cardio training"
                    >

                    <div class="program-info">

                        <h3>CARDIO FITNESS</h3>

                        <p>
                            Improve endurance, burn calories
                            and boost your overall fitness.
                        </p>

                        <a href="#contact">ENQUIRE NOW →</a>

                    </div>

                </div>

            </div>


            <!-- Program 3 -->
            <div class="col-md-4">

                <div class="program-card">

                    <img
                        src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=800"
                        alt="Personal training"
                    >

                    <div class="program-info">

                        <h3>PERSONAL TRAINING</h3>

                        <p>
                            Get focused guidance and a training
                            routine built around your goals.
                        </p>

                        <a href="#contact">ENQUIRE NOW →</a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- TRAINERS SECTION -->
<section class="trainers-section section-padding" id="trainers">

    <div class="container">

        <div class="text-center section-heading">

            <p class="section-label">MEET OUR EXPERTS</p>

            <h2 class="section-title">
                OUR <span>TRAINERS</span>
            </h2>

            <p class="section-description">
                Get trained by professionals who understand
                your fitness journey.
            </p>

        </div>

        <div class="row g-4">

            <!-- Trainer 1 -->
            <div class="col-md-4">

                <div class="trainer-card">

                    <div class="trainer-image">

                        <img
                            src="https://images.unsplash.com/photo-1567013127542-490d757e51fc?w=800"
                            alt="Strength trainer"
                        >

                        <div class="trainer-overlay">
                            <span>STRENGTH SPECIALIST</span>
                        </div>

                    </div>

                    <div class="trainer-info">
                        <h3>RAHUL SHARMA</h3>
                        <p>Strength & Conditioning Coach</p>
                    </div>

                </div>

            </div>


            <!-- Trainer 2 -->
            <div class="col-md-4">

                <div class="trainer-card">

                    <div class="trainer-image">

                        <img
                            src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?w=800"
                            alt="Fitness trainer"
                        >

                        <div class="trainer-overlay">
                            <span>FITNESS SPECIALIST</span>
                        </div>

                    </div>

                    <div class="trainer-info">
                        <h3>ARJUN PATEL</h3>
                        <p>Personal Fitness Trainer</p>
                    </div>

                </div>

            </div>


            <!-- Trainer 3 -->
            <div class="col-md-4">

                <div class="trainer-card">

                    <div class="trainer-image">

                        <img
                            src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=800"
                            alt="Gym coach"
                        >

                        <div class="trainer-overlay">
                            <span>BODYBUILDING COACH</span>
                        </div>

                    </div>

                    <div class="trainer-info">
                        <h3>VIKRAM SINGH</h3>
                        <p>Bodybuilding Coach</p>
                    </div>

                </div>

            </div>

        </div>

        <p class="demo-note text-center mt-4">
            *Trainer names and profiles are fictional demo content.
        </p>

    </div>

</section>


<!-- GYM STATISTICS -->
<section class="stats-section">

    <div class="container">

        <div class="row text-center g-4">

            <div class="col-6 col-lg-3">
                <h2>500+</h2>
                <p>Happy Members</p>
            </div>

            <div class="col-6 col-lg-3">
                <h2>10+</h2>
                <p>Expert Trainers</p>
            </div>

            <div class="col-6 col-lg-3">
                <h2>20+</h2>
                <p>Fitness Programs</p>
            </div>

            <div class="col-6 col-lg-3">
                <h2>5+</h2>
                <p>Years Experience</p>
            </div>

        </div>

        <p class="demo-note text-center mt-4">
            *All statistics are fictional demonstration values.
        </p>

    </div>

</section>


<!-- GYM GALLERY -->
<section class="gallery-section section-padding" id="gallery">

    <div class="container">

        <div class="text-center section-heading">

            <p class="section-label">OUR FITNESS SPACE</p>

            <h2 class="section-title">
                GYM <span>GALLERY</span>
            </h2>

            <p class="section-description">
                Take a look inside our fitness world.
            </p>

        </div>

        <div class="row g-3">

            <div class="col-md-6">
                <div class="gallery-item">

                    <img
                        src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1000"
                        alt="Gym interior"
                    >

                </div>
            </div>

            <div class="col-md-3">
                <div class="gallery-item">

                    <img
                        src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?w=800"
                        alt="Weight training"
                    >

                </div>
            </div>

            <div class="col-md-3">
                <div class="gallery-item">

                    <img
                        src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=800"
                        alt="Fitness training"
                    >

                </div>
            </div>

            <div class="col-md-4">
                <div class="gallery-item">

                    <img
                        src="https://images.unsplash.com/photo-1579758629938-03607ccdbaba?w=800"
                        alt="Gym equipment"
                    >

                </div>
            </div>

            <div class="col-md-4">
                <div class="gallery-item">

                    <img
                        src="https://images.unsplash.com/photo-1534258936925-c58bed479fcb?w=800"
                        alt="Fitness workout"
                    >

                </div>
            </div>

            <div class="col-md-4">
                <div class="gallery-item">

                    <img
                        src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800"
                        alt="Personal training"
                    >

                </div>
            </div>

        </div>

    </div>

</section>


<!-- MEMBERSHIP SECTION -->
<section class="membership-section section-padding" id="membership">

    <div class="container">

        <div class="text-center section-heading">

            <p class="section-label">BECOME A MEMBER</p>

            <h2 class="section-title">
                MEMBERSHIP <span>PLANS</span>
            </h2>

            <p class="section-description">
                Choose a plan that works for your fitness journey.
            </p>

        </div>

        <div class="row justify-content-center g-4">

            <!-- Monthly Plan -->
            <div class="col-md-4">

                <div class="price-card">

                    <h3>MONTHLY</h3>

                    <h2>₹999</h2>

                    <p>Per Month</p>

                    <hr>

                    <ul>
                        <li>Gym Access</li>
                        <li>Basic Equipment</li>
                        <li>General Workout Guidance</li>
                    </ul>

                    <a href="#contact" class="btn btn-outline-light">
                        JOIN NOW
                    </a>

                </div>

            </div>


            <!-- Quarterly Plan -->
            <div class="col-md-4">

                <div class="price-card featured-plan">

                    <div class="popular-label">
                        POPULAR PLAN
                    </div>

                    <h3>QUARTERLY</h3>

                    <h2>₹2,499</h2>

                    <p>For 3 Months</p>

                    <hr>

                    <ul>
                        <li>Gym Access</li>
                        <li>Equipment Access</li>
                        <li>Workout Guidance</li>
                    </ul>

                    <a href="#contact" class="btn btn-red">
                        JOIN NOW
                    </a>

                </div>

            </div>


            <!-- Yearly Plan -->
            <div class="col-md-4">

                <div class="price-card">

                    <h3>YEARLY</h3>

                    <h2>₹7,999</h2>

                    <p>For 12 Months</p>

                    <hr>

                    <ul>
                        <li>Gym Access</li>
                        <li>Equipment Access</li>
                        <li>Workout Guidance</li>
                    </ul>

                    <a href="#contact" class="btn btn-outline-light">
                        JOIN NOW
                    </a>

                </div>

            </div>

        </div>

        <p class="text-center demo-note">
            *Demo membership prices. Actual gym prices may differ.
        </p>

    </div>

</section>


<!-- CONTACT SECTION -->
<section class="contact-section py-5" id="contact">

    <div class="container text-center">

        <h2 class="section-title">JOIN MAX FITNESS</h2>

        <p class="section-subtitle">
            Start your fitness journey with us today.
        </p>

        <?php if (isset($_GET["enquiry"]) && $_GET["enquiry"] === "success"): ?>

            <div class="alert alert-success">
                Your membership enquiry was submitted successfully!
                Our team will contact you soon.
            </div>

        <?php endif; ?>

        <div class="row justify-content-center mt-4">

            <div class="col-lg-7">

                <form action="process-enquiry.php" method="POST">

                    <!-- CSRF Protection -->
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION["enquiry_csrf"], ENT_QUOTES, "UTF-8") ?>"
                    >

                    <div class="mb-3">

                        <input
                            type="text"
                            name="full_name"
                            class="form-control"
                            placeholder="Your Full Name"
                            maxlength="100"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <input
                            type="tel"
                            name="phone"
                            class="form-control"
                            placeholder="Phone Number"
                            maxlength="15"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Email Address (Optional)"
                            maxlength="100"
                        >

                    </div>

                    <div class="mb-3">

                        <select
                            name="plan"
                            class="form-select"
                            required
                        >

                            <option value="">Select Membership Plan</option>

                            <option value="Monthly">
                                Monthly - ₹999
                            </option>

                            <option value="Quarterly">
                                Quarterly - ₹2,499
                            </option>

                            <option value="Yearly">
                                Yearly - ₹7,999
                            </option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <textarea
                            name="message"
                            class="form-control"
                            rows="4"
                            maxlength="1000"
                            placeholder="Your Message (Optional)"
                        ></textarea>

                    </div>

                    <button
                        type="submit"
                        class="btn btn-danger w-100"
                    >
                        SUBMIT ENQUIRY
                    </button>

                </form>

            </div>

        </div>

    </div>

</section>


<?php

require_once "includes/footer.php";

?>
