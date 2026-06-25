<?php
$pageTitle = 'Innaynova Tech Limited | Business & Domestic Software Development';
$pageDescription = 'Innaynova Tech Limited - Premium software development, fintech solutions, enterprise systems, web and mobile apps, SaaS platforms, and AI-powered products.';
$activePage = 'home';
include 'includes/head.php';
?>
<body>
<?php include 'includes/preloader.php'; ?>
<?php include 'includes/cursor.php'; ?>
<?php include 'includes/navigation.php'; ?>

    <!-- Hero Section -->
    <section class="hero" id="hero">
        <div class="hero-bg">
            <div class="hero-gradient"></div>
            <div class="hero-particles" id="particles"></div>
            <div class="hero-grid"></div>
        </div>
        <div class="hero-content">
            <div class="hero-badge" data-reveal="up">
                <span>Innovative Software & Digital Solutions</span>
            </div>
            <h1 class="hero-title" data-reveal="up" data-delay="100">
                <span class="title-line">Turning Ideas Into</span>
                <span class="title-line highlight">Powerful Digital Products</span>
            </h1>
            <p class="hero-subtitle" data-reveal="up" data-delay="200">
                Custom software, fintech solutions, web and mobile applications, AI-powered systems, and scalable SaaS platforms built to help your business grow faster.
            </p>
            <div class="hero-buttons" data-reveal="up" data-delay="300">
                <a href="services.php" class="btn btn-primary btn-lg">
                    <span>Explore Services</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
                <a href="contact.php" class="btn btn-outline btn-lg">
                    <i class="fas fa-play-circle"></i>
                    <span>Start a Project</span>
                </a>
            </div>
            <div class="hero-stats" data-reveal="up" data-delay="400">
                <div class="stat-item">
                    <div class="stat-number" data-count="50">0</div>
                    <div class="stat-label">Projects Delivered</div>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <div class="stat-number" data-count="20">0</div>
                    <div class="stat-label">Happy Clients</div>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <div class="stat-number" data-count="15">0</div>
                    <div class="stat-label">Years Experience</div>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <div class="stat-number" data-count="50">0</div>
                    <div class="stat-label">Team Members</div>
                </div>
            </div>
        </div>
        <div class="hero-scroll">
            <div class="scroll-indicator">
                <div class="scroll-mouse"><div class="scroll-wheel"></div></div>
                <span>Scroll to explore</span>
            </div>
        </div>
        <div class="hero-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
            <div class="shape shape-4"></div>
        </div>
    </section>

    <!-- SIC 62012 Section -->
    <section class="sic-section" id="sic">
        <div class="container">
            <div class="section-header" data-reveal="up">
                <h2 class="section-title">Our Classification & Expertise</h2>
                <p class="section-desc">From startups to established enterprises, we transform ideas into secure, scalable, and high-performance digital products designed for long-term success.</p>
            </div>
            <div class="sic-grid">
                <div class="sic-card" data-reveal="up" data-delay="0">
                    <div class="sic-icon"><i class="fas fa-code"></i></div>
                    <h3>Software Development</h3>
                    <p>Custom software applications built to solve unique business challenges with modern technologies and best practices.</p>
                    <div class="sic-hover"></div>
                </div>
                <div class="sic-card" data-reveal="up" data-delay="100">
                    <div class="sic-icon"><i class="fas fa-coins"></i></div>
                    <h3>Fintech Solutions</h3>
                    <p>Secure financial technology platforms including payment gateways, digital wallets, and banking integrations.</p>
                    <div class="sic-hover"></div>
                </div>
                <div class="sic-card" data-reveal="up" data-delay="200">
                    <div class="sic-icon"><i class="fas fa-building"></i></div>
                    <h3>Enterprise Systems</h3>
                    <p>Robust enterprise resource planning (ERP), CRM, and business process management solutions.</p>
                    <div class="sic-hover"></div>
                </div>
                <div class="sic-card" data-reveal="up" data-delay="300">
                    <div class="sic-icon"><i class="fas fa-mobile-alt"></i></div>
                    <h3>Web & Mobile Apps</h3>
                    <p>Responsive websites and cross-platform mobile applications with seamless user experiences.</p>
                    <div class="sic-hover"></div>
                </div>
                <div class="sic-card" data-reveal="up" data-delay="400">
                    <div class="sic-icon"><i class="fas fa-cloud"></i></div>
                    <h3>SaaS Platforms</h3>
                    <p>Scalable Software-as-a-Service products with multi-tenant architecture and subscription models.</p>
                    <div class="sic-hover"></div>
                </div>
                <div class="sic-card" data-reveal="up" data-delay="500">
                    <div class="sic-icon"><i class="fas fa-brain"></i></div>
                    <h3>AI-Powered Products</h3>
                    <p>Machine learning models, natural language processing, and intelligent automation systems.</p>
                    <div class="sic-hover"></div>
                </div>
                <div class="sic-card" data-reveal="up" data-delay="600">
                    <div class="sic-icon"><i class="fas fa-shield-halved"></i></div>
                    <h3>Cybersecurity</h3>
                    <p>Security-first software development with encryption, penetration testing, and compliance frameworks.</p>
                    <div class="sic-hover"></div>
                </div>
                <div class="sic-card" data-reveal="up" data-delay="700">
                    <div class="sic-icon"><i class="fas fa-layer-group"></i></div>
                    <h3>Digital Architecture</h3>
                    <p>System design, microservices architecture, API development, and cloud infrastructure engineering.</p>
                    <div class="sic-hover"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Services -->
    <section class="services" id="services">
        <div class="container">
            <div class="section-header" data-reveal="up">
                <span class="section-tag">Our Services</span>
                <h2 class="section-title">What We Offer</h2>
                <p class="section-desc">Comprehensive technology services tailored to accelerate your digital transformation journey.</p>
            </div>
            <div class="services-grid featured">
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
                    <div class="service-bg-icon"><i class="fas fa-shield-halved"></i></div>
                    <div class="service-content">
                        <div class="service-icon"><i class="fas fa-shield-halved"></i></div>
                        <h3>Cybersecurity</h3>
                        <p>Comprehensive security audits, penetration testing, and compliance consulting for GDPR, PCI-DSS.</p>
                    </div>
                </div>
            </div>
            <div class="section-cta" data-reveal="up">
                <a href="services.php" class="btn btn-primary btn-lg">
                    <span>View All Services</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Featured Portfolio -->
    <!-- <section class="portfolio" id="portfolio">
        <div class="container">
            <div class="section-header" data-reveal="up">
                <span class="section-tag">Our Work</span>
                <h2 class="section-title">Featured Projects</h2>
                <p class="section-desc">Explore some of our recent work across various industries and technologies.</p>
            </div>
            <div class="portfolio-grid" data-reveal="up">
                <div class="portfolio-item" data-category="fintech">
                    <div class="portfolio-image">
                        <img src="images/portfolio/project1.jpg" alt="Payment Gateway Platform" loading="lazy">
                        <div class="portfolio-overlay">
                            <div class="portfolio-info">
                                <span class="portfolio-tag">Fintech</span>
                                <h3>Payment Gateway Platform</h3>
                                <p>Secure multi-currency payment processing system</p>
                                <a href="portfolio.php" class="portfolio-link"><i class="fas fa-arrow-up-right-from-square"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item" data-category="web">
                    <div class="portfolio-image">
                        <img src="images/portfolio/project2.jpg" alt="Josephine's Place" loading="lazy">
                        <div class="portfolio-overlay">
                            <div class="portfolio-info">
                                <span class="portfolio-tag">E-Commerce</span>
                                <h3>Josephine's Place</h3>
                                <p>Unique and user-friendly e-commerce platform</p>
                                <a href="portfolio.php" class="portfolio-link"><i class="fas fa-arrow-up-right-from-square"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item" data-category="enterprise">
                    <div class="portfolio-image">
                        <img src="images/portfolio/project3.jpg" alt="Atikem Services" loading="lazy">
                        <div class="portfolio-overlay">
                            <div class="portfolio-info">
                                <span class="portfolio-tag">Healthcare</span>
                                <h3>Atikem Services</h3>
                                <p>SEO-optimized care service agency platform</p>
                                <a href="portfolio.php" class="portfolio-link"><i class="fas fa-arrow-up-right-from-square"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="section-cta" data-reveal="up">
                <a href="portfolio.php" class="btn btn-primary btn-lg">
                    <span>View All Projects</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section> -->

    <!-- Process Section -->
    <section class="process" id="process">
        <div class="container">
            <div class="section-header" data-reveal="up">
                <span class="section-tag">Our Process</span>
                <h2 class="section-title">How We Work</h2>
                <p class="section-desc">A proven methodology that ensures every project is delivered on time, on budget, and beyond expectations.</p>
            </div>
            <div class="process-timeline">
                <div class="process-line"></div>
                <div class="process-step" data-reveal="up" data-delay="0">
                    <div class="step-number">01</div>
                    <div class="step-content">
                        <div class="step-icon"><i class="fas fa-magnifying-glass"></i></div>
                        <h3>Discovery</h3>
                        <p>We dive deep into your business, goals, and challenges to understand exactly what you need.</p>
                    </div>
                </div>
                <div class="process-step" data-reveal="up" data-delay="150">
                    <div class="step-number">02</div>
                    <div class="step-content">
                        <div class="step-icon"><i class="fas fa-pen-ruler"></i></div>
                        <h3>Design</h3>
                        <p>Wireframes, prototypes, and visual designs crafted with user experience at the core.</p>
                    </div>
                </div>
                <div class="process-step" data-reveal="up" data-delay="300">
                    <div class="step-number">03</div>
                    <div class="step-content">
                        <div class="step-icon"><i class="fas fa-code"></i></div>
                        <h3>Development</h3>
                        <p>Agile sprints with clean code, regular demos, and transparent communication throughout.</p>
                    </div>
                </div>
                <div class="process-step" data-reveal="up" data-delay="450">
                    <div class="step-number">04</div>
                    <div class="step-content">
                        <div class="step-icon"><i class="fas fa-rocket"></i></div>
                        <h3>Launch & Support</h3>
                        <p>Smooth deployment, performance monitoring, and ongoing maintenance and optimization.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials" id="testimonials">
        <div class="container">
            <div class="section-header" data-reveal="up">
                <span class="section-tag">Testimonials</span>
                <h2 class="section-title">What Clients Say</h2>
                <p class="section-desc">Real feedback from real clients who trusted us with their digital transformation.</p>
            </div>
            <div class="testimonials-slider" data-reveal="up">
                <div class="testimonials-track" id="testimonials-track">
                    <div class="testimonial-card">
                        <div class="testimonial-quote"><i class="fas fa-quote-left"></i></div>
                        <p class="testimonial-text">"Innaynova allows me to delegate the maintenance of my network infrastructure and the security of my digital assets while I focus on other areas of my business."</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">F</div>
                            <div class="author-info">
                                <h4>Fintech Lagos</h4>
                                <span>Financial Technology</span>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <div class="testimonial-quote"><i class="fas fa-quote-left"></i></div>
                        <p class="testimonial-text">"Quatos Tech elevated the virtual presence of my business with a unique and user-friendly website. The team was professional and delivered beyond expectations."</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">J</div>
                            <div class="author-info">
                                <h4>Josephine's Place</h4>
                                <span>E-Commerce Business</span>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <div class="testimonial-quote"><i class="fas fa-quote-left"></i></div>
                        <p class="testimonial-text">"My care service agency has gained more popularity and visibility in the UK because of the SEO-optimized website developed by Innaynova and Team."</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">A</div>
                            <div class="author-info">
                                <h4>Atikem Services</h4>
                                <span>Healthcare Agency</span>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <div class="testimonial-quote"><i class="fas fa-quote-left"></i></div>
                        <p class="testimonial-text">"My clients find it easy to connect with me from all around the UK via my Website and I'm pleased with my overall performance. Innaynova made it happen."</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">G</div>
                            <div class="author-info">
                                <h4>Goelec Limited</h4>
                                <span>Energy Services</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-nav">
                    <button class="testimonial-btn prev" id="test-prev"><i class="fas fa-arrow-left"></i></button>
                    <div class="testimonial-dots" id="test-dots">
                        <span class="dot active"></span>
                        <span class="dot"></span>
                        <span class="dot"></span>
                        <span class="dot"></span>
                    </div>
                    <button class="testimonial-btn next" id="test-next"><i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </section>

    <!-- Tech Stack Section -->
    <section class="tech-stack" id="tech-stack">
        <div class="container">
            <div class="section-header" data-reveal="up">
                <span class="section-tag">Trusted By</span>
                <h2 class="section-title">Brands We Have Worked With</h2>
                <p class="section-desc">We are proud to have partnered with leading organizations across various industries.</p>
            </div>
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
    </section>

<?php
$ctaTitle = 'Ready to Transform Your Business?';
$ctaDesc = "Let's build something extraordinary together. Whether you need a simple website or a complex enterprise system, we've got you covered.";
$ctaBtn1Text = 'Start Your Project';
$ctaBtn1Link = 'contact.php';
$ctaBtn2Text = 'Email Us';
$ctaBtn2Link = 'mailto:info@innaynovatech.com';
$ctaBtn2Icon = 'fa-envelope';
include 'includes/cta-section.php';
?>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/scripts.php'; ?>
