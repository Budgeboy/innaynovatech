<?php
$pageTitle = 'Contact Us | Innaynova Tech Limited';
$pageDescription = 'Get in touch with Innaynova Tech Limited. Contact us for software development, fintech solutions, and digital transformation services.';
$activePage = 'contact';
include 'includes/head.php';
?>
<body>
<?php include 'includes/preloader.php'; ?>
<?php include 'includes/cursor.php'; ?>
<?php include 'includes/navigation.php'; ?>

<?php
$pageTag = 'Contact';
$pageHeaderTitle = 'Get In Touch';
$pageSubtitle = 'Have a project in mind? Lets discuss how we can help bring your vision to life.';
include 'includes/page-header.php';
?>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info" data-reveal="left">
                    <div class="contact-card">
                        <div class="contact-icon"><i class="fas fa-location-dot"></i></div>
                        <div class="contact-details">
                            <h4>Head Office</h4>
                            <p>Leamouth Road Custom House LondonUnited Kingdom.</p>
                        </div>
                    </div>
                    <div class="contact-card">
                        <div class="contact-icon"><i class="fas fa-building"></i></div>
                        <div class="contact-details">
                            <h4>Branch Office</h4>
                            <p>Suite 14, Kodesho Street,<br>Computer Village, Ikeja, Lagos.</p>
                        </div>
                    </div>
                    <div class="contact-card">
                        <div class="contact-icon"><i class="fas fa-phone"></i></div>
                        <div class="contact-details">
                            <h4>Phone</h4>
                            <p><a href="tel:+447399661739">+44 739 966 1739</a></p>
                            <p><a href="tel:+2348027883894">+234 802 788 3894</a></p>
                        </div>
                    </div>
                    <div class="contact-card">
                        <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                        <div class="contact-details">
                            <h4>Email</h4>
                            <p><a href="mailto:info@innaynovatech.com">info@innaynovatech.com</a></p>
                        </div>
                    </div>
                    <div class="contact-social">
                        <h4>Follow Us</h4>
                        <div class="social-links">
                            <a href="#" class="social-link" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="social-link" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
                            <a href="#" class="social-link" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-link" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        </div>
                    </div>
                </div>
                <div class="contact-form-wrapper" data-reveal="right">
                    <form class="contact-form" id="contact-form" method="post" action="contact-submit.php">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) ($_SESSION['csrf_token'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="text" name="company" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" id="name" name="name" placeholder="John Doe" minlength="2" maxlength="80" pattern="[A-Za-z .,'-]{2,80}" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" placeholder="john@example.com" maxlength="120" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" id="subject" name="subject" placeholder="Project Inquiry" minlength="3" maxlength="120" required>
                        </div>
                        <div class="form-group">
                            <label for="service">Service Interested In</label>
                            <select id="service" name="service" required>
                                <option value="" disabled selected>Select a service...</option>
                                <option value="software">Custom Software Development</option>
                                <option value="mobile">Mobile App Development</option>
                                <option value="web">Web Development</option>
                                <option value="fintech">Fintech Solutions</option>
                                <option value="ai">AI & Machine Learning</option>
                                <option value="cloud">Cloud Solutions</option>
                                <option value="security">Cybersecurity</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" rows="5" placeholder="Tell us about your project..." minlength="10" maxlength="4000" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg btn-full">
                            <span>Send Message</span>
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="container">
            <div class="map-wrapper" data-reveal="up">
                <div class="map-placeholder">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>London, United Kingdom</h3>
                    <p>Leamouth Road Custom House London UnitedKingdom</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <div class="section-header" data-reveal="up">
                <span class="section-tag">FAQ</span>
                <h2 class="section-title">Frequently Asked Questions</h2>
                <p class="section-desc">Find answers to common questions about our services and process.</p>
            </div>
            <div class="faq-grid" data-reveal="up">
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>What is your development process?</h4>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We follow an agile development methodology with four key phases: Discovery, Design, Development, and Launch & Support. Each phase includes regular client check-ins and demos to ensure alignment.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>How long does a typical project take?</h4>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Project timelines vary based on complexity and scope. A simple website might take 2-4 weeks, while a complex enterprise system could take 3-6 months. We provide detailed timelines during the discovery phase.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Do you offer ongoing maintenance?</h4>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, we offer comprehensive maintenance and support packages including bug fixes, security updates, performance optimization, and feature enhancements. We recommend at least basic maintenance for all projects.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>What technologies do you specialize in?</h4>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We specialize in React, Node.js, Python, AWS, Docker, Angular, Vue.js, and more. We select the best technology stack based on your project requirements and business goals.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>How do you handle project communication?</h4>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We use modern project management tools and maintain regular communication through weekly status meetings, daily stand-ups (for agile projects), and real-time messaging via Slack or Teams.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Do you sign NDAs?</h4>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Absolutely. We take confidentiality seriously and are happy to sign Non-Disclosure Agreements before discussing any sensitive project details or proprietary information.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/scripts.php'; ?>
