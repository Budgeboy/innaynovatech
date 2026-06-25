<?php
$pageTitle = 'About Us | Innaynova Tech Limited';
$pageDescription = 'Learn about Innaynova Tech Limited - our story, mission, values, and the team behind our success.';
$activePage = 'about';
include 'includes/head.php';
?>
<body>
<?php include 'includes/preloader.php'; ?>
<?php include 'includes/cursor.php'; ?>
<?php include 'includes/navigation.php'; ?>

<?php
$pageTag = 'About Us';
$pageHeaderTitle = 'Who We Are';
$pageSubtitle = 'Discover the story behind Innaynova Tech Limited and the people driving innovation.';
include 'includes/page-header.php';
?>

    <!-- About Main Section -->
    <section class="about" id="about">
        <div class="container">
            <div class="about-grid">
                <div class="about-image" data-reveal="left">
                    <div class="image-wrapper">
                        <div class="image-bg"></div>
                        <div class="image-content">
                            <img src="images/about-img.jpg" alt="Innaynova Office" loading="lazy">
                        </div>
                    </div>
                    <div class="floating-card">
                        <div class="fc-icon"><i class="fas fa-award"></i></div>
                        <div class="fc-text">
                            <div class="fc-number">8+</div>
                            <div class="fc-label">Years of Excellence</div>
                        </div>
                    </div>
                    <div class="floating-card card-2">
                        <div class="fc-icon"><i class="fas fa-globe"></i></div>
                        <div class="fc-text">
                            <div class="fc-number">3</div>
                            <div class="fc-label">Countries Served</div>
                        </div>
                    </div>
                </div>
                <div class="about-content" data-reveal="right">
                    <h3 class="about-heading">Building the Future of Technology</h3>
                    <p class="about-text">At Innaynova Tech Limited, we believe technology should empower businesses, not complicate them. Our team of expert developers, designers, and strategists work together to create software that solves real problems and drives measurable results.</p>
                    <p class="about-text">From startups to enterprise-level organizations, we partner with clients to deliver custom software solutions that are scalable, secure, and built for the future. Headquartered in Lagos, Nigeria, we serve clients across the globe.</p>
                    <div class="about-features">
                        <div class="feature-item">
                            <div class="feature-icon"><i class="fas fa-check-circle"></i></div>
                            <span>Agile Development Methodology</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon"><i class="fas fa-check-circle"></i></div>
                            <span>End-to-End Digital Solutions</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon"><i class="fas fa-check-circle"></i></div>
                            <span>24/7 Technical Support</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon"><i class="fas fa-check-circle"></i></div>
                            <span>Scalable Cloud Architecture</span>
                        </div>
                    </div>
                    <a href="contact.php" class="btn btn-primary">
                        <span>Work With Us</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="mission-vision">
        <div class="container">
            <div class="mv-grid">
                <div class="mv-card" data-reveal="up" data-delay="0">
                    <div class="mv-icon"><i class="fas fa-bullseye"></i></div>
                    <h3>Our Mission</h3>
                    <p>To deliver innovative, reliable, and scalable software solutions that empower businesses to achieve their digital transformation goals while maintaining the highest standards of quality and security.</p>
                </div>
                <div class="mv-card" data-reveal="up" data-delay="150">
                    <div class="mv-icon"><i class="fas fa-eye"></i></div>
                    <h3>Our Vision</h3>
                    <p>To become the leading software development company in Africa, recognized globally for our commitment to excellence, innovation, and client satisfaction in every project we undertake.</p>
                </div>
                <div class="mv-card" data-reveal="up" data-delay="300">
                    <div class="mv-icon"><i class="fas fa-heart"></i></div>
                    <h3>Our Values</h3>
                    <p>Innovation, integrity, collaboration, and continuous improvement drive everything we do. We believe in building lasting relationships with our clients based on trust and transparency.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Founder Section -->
    <section class="founder-section" id="founder">
        <div class="container">
            <div class="section-header" data-reveal="up">
                <span class="section-tag">Leadership</span>
                <h2 class="section-title">Meet Our Founder</h2>
                <p class="section-desc">The visionary leader behind Innaynova Tech Limited's success and growth.</p>
            </div>
            <div class="founder-grid">
                <div class="founder-image" data-reveal="left">
                    <div class="founder-img-wrapper">
                        <img src="images/ceo.jpeg" alt="Founder" loading="lazy">
                        <div class="founder-frame"></div>
                    </div>
                </div>
                <div class="founder-content" data-reveal="right">
                    <h3 class="founder-name">Quasim Oluwatosin Ganiyu</h3>
                    <span class="founder-role">Founder, CEO & Lead Product Architect</span>
                    <p class="founder-bio">Quasim Oluwatosin Ganiyu is the Founder, Chief Executive Officer, and Lead Product Architect of Innaynova Tech Ltd, a technology company focused on developing innovative software products, enterprise platforms, digital systems, and fintech solutions for global markets. With a background in Microelectronics Engineering, Software Engineering, and Hardware Engineering, Quasim brings over fifteen years of experience in technology innovation, software architecture, product development, and digital transformation.</p>
                    <p class="founder-bio">As a visionary technology entrepreneur, he leads the design and development of scalable software products that solve real-world challenges across financial services, enterprise operations, digital identity, automation, and emerging technology sectors. Under his leadership, Innaynova Tech Ltd is building next-generation digital products designed to improve efficiency, drive innovation, and support sustainable growth for organisations and communities worldwide.</p>
                    <div class="founder-stats">
                        <div class="f-stat">
                            <span class="f-stat-number">15+</span>
                            <span class="f-stat-label">Years in Tech</span>
                        </div>
                        <div class="f-stat">
                            <span class="f-stat-number">50+</span>
                            <span class="f-stat-label">Projects Led</span>
                        </div>
                        <div class="f-stat">
                            <span class="f-stat-number">2</span>
                            <span class="f-stat-label">Continents Served</span>
                        </div>
                    </div>
                    <div class="founder-social">
                        <a href="#" class="social-link" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-link" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
                        <a href="#" class="social-link" aria-label="Email"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Brands We Have Worked With -->
    <section class="brands-section" id="brands">
        <div class="container">
            <div class="section-header" data-reveal="up">
                <span class="section-tag">Trusted By</span>
                <h2 class="section-title">Brands We Have Worked With</h2>
                <p class="section-desc">We are proud to have partnered with leading organizations across various industries.</p>
            </div>
            <div class="tech-marquee" data-reveal="up">
            <div class="tech-track">
                <div class="tech-item"><img src="images/logo/atikem.png" alt="Atikem"></div>
                <div class="tech-item"><img src="images/logo/boclogo.jpg" alt="Boctrust"></div>
                <div class="tech-item"><img src="images/logo/go_elec.png" alt="Goelect"></div>
                <div class="tech-item"><img src="images/logo/r-long.png" alt="Tripler"></div>
                <div class="tech-item"><img src="images/logo/fsm.png" alt="FSM"></div>
            </div>
        </div>
        </div> 
    </section>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/scripts.php'; ?>
