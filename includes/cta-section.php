<?php
// CTA Section - reusable call-to-action section
// Set $ctaTitle, $ctaDesc, $ctaBtn1Text, $ctaBtn1Link, $ctaBtn2Text, $ctaBtn2Link before including
if (!isset($ctaTitle)) $ctaTitle = 'Ready to Transform Your Business?';
if (!isset($ctaDesc)) $ctaDesc = "Let's build something extraordinary together. Whether you need a simple website or a complex enterprise system, we've got you covered.";
if (!isset($ctaBtn1Text)) $ctaBtn1Text = 'Start Your Project';
if (!isset($ctaBtn1Link)) $ctaBtn1Link = 'contact.php';
if (!isset($ctaBtn2Text)) $ctaBtn2Text = 'Email Us';
if (!isset($ctaBtn2Link)) $ctaBtn2Link = 'mailto:info@innaynovatech.com';
if (!isset($ctaBtn2Icon)) $ctaBtn2Icon = 'fa-envelope';
?>
    <!-- CTA Section -->
    <section class="cta-section" id="cta">
        <div class="cta-bg">
            <div class="cta-gradient"></div>
            <div class="cta-particles" id="cta-particles"></div>
        </div>
        <div class="container">
            <div class="cta-content" data-reveal="up">
                <h2 class="cta-title"><?php echo htmlspecialchars($ctaTitle); ?></h2>
                <p class="cta-desc"><?php echo htmlspecialchars($ctaDesc); ?></p>
                <div class="cta-buttons">
                    <a href="<?php echo htmlspecialchars($ctaBtn1Link); ?>" class="btn btn-white btn-lg">
                        <span><?php echo htmlspecialchars($ctaBtn1Text); ?></span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="<?php echo htmlspecialchars($ctaBtn2Link); ?>" class="btn btn-outline-white btn-lg">
                        <i class="fas <?php echo htmlspecialchars($ctaBtn2Icon); ?>"></i>
                        <span><?php echo htmlspecialchars($ctaBtn2Text); ?></span>
                    </a>
                </div>
            </div>
        </div>
    </section>
