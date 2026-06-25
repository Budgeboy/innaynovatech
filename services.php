<?php
$pageTitle = 'Our Services | Innaynova Tech Limited';
$pageDescription = 'Explore our comprehensive software development services including custom software, mobile apps, web development, AI, cloud, and cybersecurity.';
$activePage = 'services';
include 'includes/head.php';
?>
<body>
<?php include 'includes/preloader.php'; ?>
<?php include 'includes/cursor.php'; ?>
<?php include 'includes/navigation.php'; ?>

<?php
$pageTag = 'Services';
$pageHeaderTitle = 'What We Offer';
$pageSubtitle = 'Comprehensive technology services tailored to accelerate your digital transformation journey.';
include 'includes/page-header.php';
?>

    <!-- Services Grid -->
    <section class="services" id="services">
        <div class="container">
            <div class="services-grid full">
                <div class="service-card large" data-reveal="up" data-delay="0">
                    <div class="service-bg-icon"><i class="fas fa-laptop-code"></i></div>
                    <div class="service-content">
                        <div class="service-icon"><i class="fas fa-laptop-code"></i></div>
                        <h3>Custom Software Development</h3>
                        <p>End-to-end software development services from concept to deployment. We build bespoke applications using modern tech stacks including React, Node.js, Python, and cloud-native architectures.</p>
                        <ul class="service-list">
                            <li>Full-stack web applications</li>
                            <li>Cross-platform mobile apps</li>
                            <li>Desktop software solutions</li>
                            <li>API development & integration</li>
                        </ul>
                    </div>
                </div>
                <div class="service-card" data-reveal="up" data-delay="100">
                    <div class="service-bg-icon"><i class="fas fa-mobile-screen"></i></div>
                    <div class="service-content">
                        <div class="service-icon"><i class="fas fa-mobile-screen"></i></div>
                        <h3>Mobile App Development</h3>
                        <p>Native and cross-platform mobile applications for iOS and Android with stunning UI/UX and robust performance.</p>
                    </div>
                </div>
                <div class="service-card" data-reveal="up" data-delay="200">
                    <div class="service-bg-icon"><i class="fas fa-palette"></i></div>
                    <div class="service-content">
                        <div class="service-icon"><i class="fas fa-palette"></i></div>
                        <h3>UI/UX Design</h3>
                        <p>User-centered design that combines aesthetics with functionality to create memorable digital experiences.</p>
                    </div>
                </div>
                <div class="service-card" data-reveal="up" data-delay="300">
                    <div class="service-bg-icon"><i class="fas fa-cloud-arrow-up"></i></div>
                    <div class="service-content">
                        <div class="service-icon"><i class="fas fa-cloud-arrow-up"></i></div>
                        <h3>Cloud Solutions</h3>
                        <p>AWS, Azure, and Google Cloud infrastructure setup, migration, and management for optimal performance.</p>
                    </div>
                </div>
                <div class="service-card" data-reveal="up" data-delay="400">
                    <div class="service-bg-icon"><i class="fas fa-robot"></i></div>
                    <div class="service-content">
                        <div class="service-icon"><i class="fas fa-robot"></i></div>
                        <h3>AI & Machine Learning</h3>
                        <p>Intelligent automation, predictive analytics, NLP, computer vision, and custom ML model development.</p>
                    </div>
                </div>
                <div class="service-card" data-reveal="up" data-delay="500">
                    <div class="service-bg-icon"><i class="fas fa-magnifying-glass-chart"></i></div>
                    <div class="service-content">
                        <div class="service-icon"><i class="fas fa-magnifying-glass-chart"></i></div>
                        <h3>SEO & Digital Marketing</h3>
                        <p>Data-driven SEO strategies, content marketing, and digital campaigns to boost your online visibility.</p>
                    </div>
                </div>
                <div class="service-card large" data-reveal="up" data-delay="600">
                    <div class="service-bg-icon"><i class="fas fa-shield-halved"></i></div>
                    <div class="service-content">
                        <div class="service-icon"><i class="fas fa-shield-halved"></i></div>
                        <h3>Cybersecurity & Compliance</h3>
                        <p>Comprehensive security audits, penetration testing, vulnerability assessments, and compliance consulting for GDPR, PCI-DSS, and industry standards.</p>
                        <ul class="service-list">
                            <li>Security audits & risk assessment</li>
                            <li>Penetration testing</li>
                            <li>Data encryption & protection</li>
                            <li>Compliance consulting</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="why-choose">
        <div class="container">
            <div class="section-header" data-reveal="up">
                <span class="section-tag">Why Us</span>
                <h2 class="section-title">Why Choose Innaynova</h2>
                <p class="section-desc">We deliver more than just code. We deliver results that drive your business forward.</p>
            </div>
            <div class="why-grid">
                <div class="why-card" data-reveal="up" data-delay="0">
                    <div class="why-icon"><i class="fas fa-bolt"></i></div>
                    <h3>Fast Delivery</h3>
                    <p>Agile methodology ensures rapid development cycles without compromising quality. We deliver on time, every time.</p>
                </div>
                <div class="why-card" data-reveal="up" data-delay="100">
                    <div class="why-icon"><i class="fas fa-users"></i></div>
                    <h3>Expert Team</h3>
                    <p>Our team of seasoned developers, designers, and strategists brings years of experience to every project.</p>
                </div>
                <div class="why-card" data-reveal="up" data-delay="200">
                    <div class="why-icon"><i class="fas fa-headset"></i></div>
                    <h3>24/7 Support</h3>
                    <p>Round-the-clock technical support ensures your systems are always running smoothly and efficiently.</p>
                </div>
                <div class="why-card" data-reveal="up" data-delay="300">
                    <div class="why-icon"><i class="fas fa-shield-halved"></i></div>
                    <h3>Security First</h3>
                    <p>Security is embedded in every layer of our development process, ensuring your data and users are protected.</p>
                </div>
                <div class="why-card" data-reveal="up" data-delay="400">
                    <div class="why-icon"><i class="fas fa-chart-line"></i></div>
                    <h3>Scalable Solutions</h3>
                    <p>We build with growth in mind. Our solutions scale seamlessly as your business expands and evolves.</p>
                </div>
                <div class="why-card" data-reveal="up" data-delay="500">
                    <div class="why-icon"><i class="fas fa-handshake"></i></div>
                    <h3>Transparent Process</h3>
                    <p>Regular updates, clear communication, and full visibility into project progress at every stage.</p>
                </div>
            </div>
        </div>
    </section>

<?php
$ctaTitle = 'Ready to Start Your Project?';
$ctaDesc = "Let's discuss how we can help bring your vision to life with our expert team.";
$ctaBtn1Text = 'Get a Quote';
$ctaBtn1Link = 'contact.php';
$ctaBtn2Text = 'See Our Work';
$ctaBtn2Link = 'portfolio.php';
$ctaBtn2Icon = 'fa-eye';
include 'includes/cta-section.php';
?>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/scripts.php'; ?>
