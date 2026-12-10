<?php
include_once('hms/include/config.php');

$contactFeedback = '';
$contactFeedbackType = '';

if (isset($_GET['contact']) && $_GET['contact'] === 'sent') {
    $contactFeedback = 'Thanks for getting in touch. We will contact you soon.';
    $contactFeedbackType = 'success';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $contactName = trim($_POST['fullname'] ?? '');
    $contactEmail = trim($_POST['emailid'] ?? '');
    $contactPhone = preg_replace('/\D+/', '', trim($_POST['mobileno'] ?? '')) ?? '';
    $contactMessage = trim($_POST['description'] ?? '');

    if ($contactName === '' || !filter_var($contactEmail, FILTER_VALIDATE_EMAIL) || !preg_match('/^\d{10,12}$/', $contactPhone) || $contactMessage === '') {
        $contactFeedback = 'Please complete every field with valid contact details.';
        $contactFeedbackType = 'error';
    } else {
        $contactStatement = mysqli_prepare($con, 'INSERT INTO tblcontactus (fullname, email, contactno, message) VALUES (?, ?, ?, ?)');
        mysqli_stmt_bind_param($contactStatement, 'ssss', $contactName, $contactEmail, $contactPhone, $contactMessage);
        mysqli_stmt_execute($contactStatement);
        mysqli_stmt_close($contactStatement);
        header('Location: main.php?contact=sent#contact');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmileCare Dental | Advanced Dental Care</title>
    <meta name="description" content="Personalized, advanced dental care for every smile.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=DM+Serif+Display&display=swap" rel="stylesheet">
    <link href="css/style.css?v=20261206-3" rel="stylesheet">
</head>
<body>
    <div class="site-shell">
        <nav class="topbar navbar navbar-expand-lg">
            <div class="container">
                <a class="brand" href="main.php" aria-label="SmileCare home">
                    <span class="brand-mark" aria-hidden="true">S</span>
                    <span>Smile<span>Care</span></span>
                </a>
                <button class="navbar-toggler" type="button" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="menu-icon" aria-hidden="true"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNav">
                    <div class="navbar-nav ms-auto align-items-lg-center">
                        <a class="nav-link active" href="#home">Home</a>
                        <a class="nav-link" href="#about">About</a>
                        <a class="nav-link" href="#services">Services</a>
                        <a class="nav-link" href="#contact">Contact</a>
                        <div class="nav-item dropdown">
                            <a class="nav-link login-link dropdown-toggle" href="#" aria-expanded="false">Login</a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="hms/admin/index.php">Admin</a>
                                <a class="dropdown-item" href="hms/doctor/index.php">Doctor</a>
                                <a class="dropdown-item" href="hms/user-login.php">Patient</a>
                            </div>
                        </div>
                        <a class="book-btn" href="hms/user-login.php">Book a visit <span aria-hidden="true">→</span></a>
                    </div>
                </div>
            </div>
        </nav>

        <main>
            <section class="hero" id="home">
                <div class="container">
                    <div class="row align-items-center min-vh-hero">
                        <div class="col-lg-6 hero-copy">
                            <div class="eyebrow"><span></span> Modern dentistry, human care</div>
                            <h1>Smile brighter.<br><em>Live freely.</em></h1>
                            <p>Advanced dental care shaped around you. Discover precise treatment, gentle hands and a calm experience from consultation to smile.</p>
                            <div class="hero-actions">
                                <a class="primary-action" href="hms/user-login.php">Schedule appointment <span aria-hidden="true">→</span></a>
                                <a class="text-action" href="#services">Explore treatments <span aria-hidden="true">↓</span></a>
                            </div>
                            <div class="trust-row">
                                <div class="avatar-stack"><span>DS</span><span>AK</span><span>JM</span></div>
                                <div><strong>4.9 / 5</strong><small>Trusted by 2,000+ patients</small></div>
                            </div>
                        </div>
                        <div class="col-lg-6 hero-visual">
                            <div class="visual-stage" id="visualStage">
                                <div class="stage-ring ring-one"></div>
                                <div class="stage-ring ring-two"></div>
                                <div class="tooth-card">
                                    <img src="img/project23.png" alt="Advanced 3D dental visualization">
                                    <div class="scan-line"></div>
                                    <div class="hero-image-caption">
                                        <span>YOUR SMILE, OUR PRIORITY</span>
                                        <strong>Feel at ease.<br>Smile with confidence.</strong>
                                        <small>Personalized dental care, made for you.</small>
                                    </div>
                                </div>
                                <div class="floating-badge badge-care"><span class="badge-icon" aria-hidden="true">✓</span><div><strong>Gentle care</strong><small>Pain-free approach</small></div></div>
                                <div class="floating-badge badge-rating"><span aria-hidden="true">★</span><div><strong>4.9</strong><small>Patient rating</small></div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="stats-strip">
                <div class="container">
                    <div class="stats-grid">
                        <div><strong>15+</strong><span>Years of expertise</span></div>
                        <div><strong>12k</strong><span>Healthy smiles</span></div>
                        <div><strong>98%</strong><span>Patient satisfaction</span></div>
                        <div><strong>4.9</strong><span><b>★</b> Average rating</span></div>
                    </div>
                </div>
            </section>

            <section class="about-section" id="about">
                <div class="container">
                    <div class="row align-items-center g-5">
                        <div class="col-lg-6">
                            <div class="about-visual">
                                <div class="about-image"><img src="img/project24.jpg" alt="Modern dental visualization"></div>
                                <div class="experience-card"><strong>15</strong><span>Years of<br>experience</span></div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="section-kicker">About SmileCare</div>
                            <h2>Thoughtful care for a lifetime of smiles.</h2>
                            <p class="section-lead">We blend clinical excellence with a genuinely human experience. Every detail of your visit is designed around comfort, clarity and lasting results.</p>
                            <div class="feature-grid">
                                <div class="feature-item"><span>01</span><div><strong>Digital precision</strong><small>Technology-guided diagnosis</small></div></div>
                                <div class="feature-item"><span>02</span><div><strong>Expert specialists</strong><small>Care tailored to you</small></div></div>
                                <div class="feature-item"><span>03</span><div><strong>Comfort first</strong><small>Calm, gentle treatment</small></div></div>
                                <div class="feature-item"><span>04</span><div><strong>Easy scheduling</strong><small>Appointments that fit</small></div></div>
                            </div>
                            <a class="outline-action" href="hms/user-login.php">Meet our approach <span>→</span></a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="services-section" id="services">
                <div class="container">
                    <div class="section-heading">
                        <div><div class="section-kicker">Our specialties</div><h2>Treatment made personal.</h2></div>
                        <a class="text-action" href="hms/user-login.php">View all services <span>→</span></a>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-6 col-xl-3"><article class="service-card featured"><div class="service-image"><img src="img/project14.webp" alt="Dental restoration"></div><div class="service-body"><span>01</span><h3>Dental restoration</h3><p>Natural-looking repairs that rebuild strength and confidence.</p><a href="hms/user-login.php" aria-label="Book dental restoration">→</a></div></article></div>
                        <div class="col-md-6 col-xl-3"><article class="service-card"><div class="service-image"><img src="img/project14.jpg" alt="Dental extraction"></div><div class="service-body"><span>02</span><h3>Dental extraction</h3><p>Safe, gentle treatment with clear guidance at every stage.</p><a href="hms/user-login.php" aria-label="Book dental extraction">→</a></div></article></div>
                        <div class="col-md-6 col-xl-3"><article class="service-card"><div class="service-image"><img src="img/price-3.jpg" alt="Dental surgery"></div><div class="service-body"><span>03</span><h3>Dental surgery</h3><p>Advanced surgical care focused on comfort and recovery.</p><a href="hms/user-login.php" aria-label="Book dental surgery">→</a></div></article></div>
                        <div class="col-md-6 col-xl-3"><article class="service-card"><div class="service-image"><img src="img/project13.jpg" alt="Crown placement"></div><div class="service-body"><span>04</span><h3>Crown placement</h3><p>Precision-crafted crowns for beauty, comfort and function.</p><a href="hms/user-login.php" aria-label="Book crown placement">→</a></div></article></div>
                    </div>
                </div>
            </section>

            <section class="contact-section" id="contact">
                <div class="container">
                    <div class="contact-panel">
                        <div class="contact-copy">
                            <div class="section-kicker">Get in touch</div>
                            <h2>Let’s talk about your smile.</h2>
                            <p>Have a question or ready to plan your next visit? Send us a message and our team will be happy to help.</p>
                            <div class="contact-note"><span aria-hidden="true">@</span><div><strong>We’re here for you</strong><small>Our care team will follow up with you shortly.</small></div></div>
                        </div>
                        <form class="contact-form" method="post" action="main.php#contact">
                            <div class="contact-fields">
                                <label>Your name<input type="text" name="fullname" placeholder="Jane Smith" value="<?php echo htmlspecialchars($_POST['fullname'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required></label>
                                <label>Email address<input type="email" name="emailid" placeholder="jane@example.com" value="<?php echo htmlspecialchars($_POST['emailid'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required></label>
                                <label>Phone number<input type="tel" name="mobileno" placeholder="10–12 digits" pattern="[0-9]{10,12}" minlength="10" maxlength="12" value="<?php echo htmlspecialchars($_POST['mobileno'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required></label>
                                <label class="message-field">How can we help?<textarea name="description" rows="4" placeholder="Tell us what you need..." required><?php echo htmlspecialchars($_POST['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea></label>
                            </div>
                            <?php if ($contactFeedback !== ''): ?>
                                <p class="contact-feedback <?php echo $contactFeedbackType; ?>" role="status"><?php echo htmlspecialchars($contactFeedback, ENT_QUOTES, 'UTF-8'); ?></p>
                            <?php endif; ?>
                            <button class="primary-action" type="submit" name="contact_submit" value="1">Send message <span aria-hidden="true">→</span></button>
                        </form>
                    </div>
                </div>
            </section>

            <section class="cta-section">
                <div class="container">
                    <div class="cta-card">
                        <div><div class="section-kicker">Your best smile starts here</div><h2>Ready for a healthier, brighter smile?</h2></div>
                        <a class="primary-action light" href="hms/user-login.php">Book your visit <span>→</span></a>
                    </div>
                </div>
            </section>
        </main>

        <footer>
            <div class="container">
                <div class="footer-grid">
                    <div><a class="brand footer-brand" href="main.php"><span class="brand-mark">S</span><span>Smile<span>Care</span></span></a><p>Modern dental care designed around you.</p></div>
                    <div><h6>Explore</h6><a href="#about">About us</a><a href="#services">Services</a><a href="#contact">Contact</a></div>
                    <div><h6>Patient portal</h6><a href="hms/user-login.php">Patient login</a><a href="hms/doctor/index.php">Doctor login</a><a href="hms/admin/index.php">Admin login</a></div>
                    <div><h6>Follow us</h6><div class="social-links"><a href="#" aria-label="Facebook">f</a><a href="#" aria-label="Instagram">◎</a><a href="#" aria-label="LinkedIn">in</a></div></div>
                </div>
                <div class="footer-bottom"><span>&copy; <?php echo date('Y'); ?> SmileCare Dental</span><span>Compassion. Precision. Confidence.</span></div>
            </div>
        </footer>
    </div>
    <script>
    const menuButton = document.querySelector('.navbar-toggler');
    const mainNav = document.getElementById('mainNav');
    const loginToggle = document.querySelector('.login-link');
    const loginMenu = loginToggle ? loginToggle.closest('.dropdown') : null;

    if (menuButton && mainNav) {
        menuButton.addEventListener('click', () => {
            const isOpen = mainNav.classList.toggle('is-open');
            menuButton.setAttribute('aria-expanded', String(isOpen));
        });
    }

    if (loginToggle && loginMenu) {
        loginToggle.addEventListener('click', (event) => {
            event.preventDefault();
            const isOpen = loginMenu.classList.toggle('is-open');
            loginToggle.setAttribute('aria-expanded', String(isOpen));
        });
        document.addEventListener('click', (event) => {
            if (!loginMenu.contains(event.target)) {
                loginMenu.classList.remove('is-open');
                loginToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    const stage = document.getElementById('visualStage');
    if (stage) {
        stage.addEventListener('mousemove', (event) => {
            const rect = stage.getBoundingClientRect();
            const x = (event.clientX - rect.left) / rect.width - 0.5;
            const y = (event.clientY - rect.top) / rect.height - 0.5;
            stage.style.setProperty('--rotate-y', `${x * 8}deg`);
            stage.style.setProperty('--rotate-x', `${y * -8}deg`);
        });
        stage.addEventListener('mouseleave', () => {
            stage.style.setProperty('--rotate-y', '0deg');
            stage.style.setProperty('--rotate-x', '0deg');
        });
    }
    </script>
</body>
</html>