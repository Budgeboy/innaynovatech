<?php
$pageTitle = 'Portfolio | Innaynova Tech Limited';
$pageDescription = 'Explore our portfolio of software development projects across fintech, healthcare, e-commerce, and enterprise solutions.';
$activePage = 'portfolio';
include 'includes/head.php';
?>
<body>
<?php include 'includes/preloader.php'; ?>
<?php include 'includes/cursor.php'; ?>
<?php include 'includes/navigation.php'; ?>

<?php
$pageTag = 'Portfolio';
$pageHeaderTitle = 'Our Work';
$pageSubtitle = 'Explore our portfolio of successful projects across various industries and technologies.';
include 'includes/page-header.php';
?>

    <!-- Portfolio Section -->
    <section class="portfolio" id="portfolio">
        <div class="container">
            <div class="portfolio-tabs" data-reveal="up">
                <button class="tab-btn active" data-filter="all">All</button>
                <button class="tab-btn" data-filter="fintech">Fintech</button>
                <button class="tab-btn" data-filter="web">Web</button>
                <button class="tab-btn" data-filter="mobile">Mobile</button>
                <button class="tab-btn" data-filter="enterprise">Enterprise</button>
            </div>
            <div class="portfolio-grid" data-reveal="up">
                <div class="portfolio-item" data-category="fintech">
                    <div class="portfolio-image">
                        <img src="images/portfolio/project1.jpg" alt="Payment Gateway Platform" loading="lazy">
                        <div class="portfolio-overlay">
                            <div class="portfolio-info">
                                <span class="portfolio-tag">Fintech</span>
                                <h3>Payment Gateway Platform</h3>
                                <p>Secure multi-currency payment processing system with real-time transaction monitoring and fraud detection.</p>
                                <a href="#" class="portfolio-link"><i class="fas fa-arrow-up-right-from-square"></i></a>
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
                                <p>Unique and user-friendly e-commerce platform with integrated payment and inventory management.</p>
                                <a href="#" class="portfolio-link"><i class="fas fa-arrow-up-right-from-square"></i></a>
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
                                <p>SEO-optimized care service agency platform connecting caregivers with clients across the UK.</p>
                                <a href="#" class="portfolio-link"><i class="fas fa-arrow-up-right-from-square"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item" data-category="web">
                    <div class="portfolio-image">
                        <img src="images/portfolio/project4.jpg" alt="Goelec Limited" loading="lazy">
                        <div class="portfolio-overlay">
                            <div class="portfolio-info">
                                <span class="portfolio-tag">Energy</span>
                                <h3>Goelec Limited</h3>
                                <p>Client connection platform for UK energy services with real-time usage tracking and billing.</p>
                                <a href="#" class="portfolio-link"><i class="fas fa-arrow-up-right-from-square"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item" data-category="fintech">
                    <div class="portfolio-image">
                        <img src="images/portfolio/project5.jpg" alt="Investment Dashboard" loading="lazy">
                        <div class="portfolio-overlay">
                            <div class="portfolio-info">
                                <span class="portfolio-tag">Fintech</span>
                                <h3>Investment Dashboard</h3>
                                <p>Real-time analytics and portfolio management platform with advanced charting and reporting.</p>
                                <a href="#" class="portfolio-link"><i class="fas fa-arrow-up-right-from-square"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="portfolio-item" data-category="mobile">
                    <div class="portfolio-image">
                        <img src="images/portfolio/project6.jpg" alt="Community App" loading="lazy">
                        <div class="portfolio-overlay">
                            <div class="portfolio-info">
                                <span class="portfolio-tag">Social</span>
                                <h3>Community App</h3>
                                <p>Cross-platform social networking application with real-time messaging and content sharing.</p>
                                <a href="#" class="portfolio-link"><i class="fas fa-arrow-up-right-from-square"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid" data-reveal="up">
                <div class="stat-box">
                    <div class="stat-icon"><i class="fas fa-project-diagram"></i></div>
                    <div class="stat-number" data-count="150">0</div>
                    <div class="stat-label">Projects Completed</div>
                </div>
                <div class="stat-box">
                    <div class="stat-icon"><i class="fas fa-smile"></i></div>
                    <div class="stat-number" data-count="50">0</div>
                    <div class="stat-label">Happy Clients</div>
                </div>
                <div class="stat-box">
                    <div class="stat-icon"><i class="fas fa-clock"></i></div>
                    <div class="stat-number" data-count="8">0</div>
                    <div class="stat-label">Years Experience</div>
                </div>
                <div class="stat-box">
                    <div class="stat-icon"><i class="fas fa-trophy"></i></div>
                    <div class="stat-number" data-count="12">0</div>
                    <div class="stat-label">Awards Won</div>
                </div>
            </div>
        </div>
    </section>

<?php
$ctaTitle = 'Have a Project in Mind?';
$ctaDesc = "Let's create something amazing together. Contact us to discuss your next big idea.";
$ctaBtn1Text = 'Start a Project';
$ctaBtn1Link = 'contact.php';
$ctaBtn2Text = 'Our Services';
$ctaBtn2Link = 'services.php';
$ctaBtn2Icon = 'fa-list';
include 'includes/cta-section.php';
?>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/scripts.php'; ?>
