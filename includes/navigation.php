<?php
// Navigation - appears on all pages
// Set $activePage before including this file (e.g., $activePage = 'home';)
if (!isset($activePage)) $activePage = '';

function activeClass($page, $current) {
    return ($page === $current) ? 'active' : '';
}
?>
    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">
                <img src="images/logo/inaynova-logo.png" alt="Innaynova Tech Limited" class="logo-image" loading="eager" decoding="async">
            </a>
            <div class="nav-menu" id="nav-menu">
                <a href="index.php" class="nav-link <?php echo activeClass('home', $activePage); ?>">Home</a>
                <a href="about.php" class="nav-link <?php echo activeClass('about', $activePage); ?>">About</a>
                <a href="services.php" class="nav-link <?php echo activeClass('services', $activePage); ?>">Services</a>
                <a href="portfolio.php" class="nav-link <?php echo activeClass('portfolio', $activePage); ?>">Portfolio</a>
                <a href="team.php" class="nav-link <?php echo activeClass('team', $activePage); ?>">Team</a>
                <a href="contact.php" class="nav-link <?php echo activeClass('contact', $activePage); ?>">Contact</a>
            </div>
            <div class="nav-actions">
                <a href="contact.php" class="btn btn-primary nav-cta">Get Started</a>
                <button class="hamburger" id="hamburger" aria-label="Toggle menu">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobile-menu">
        <div class="mobile-menu-content">
            <a href="index.php" class="mobile-link <?php echo activeClass('home', $activePage); ?>">Home</a>
            <a href="about.php" class="mobile-link <?php echo activeClass('about', $activePage); ?>">About</a>
            <a href="services.php" class="mobile-link <?php echo activeClass('services', $activePage); ?>">Services</a>
            <a href="portfolio.php" class="mobile-link <?php echo activeClass('portfolio', $activePage); ?>">Portfolio</a>
            <a href="team.php" class="mobile-link <?php echo activeClass('team', $activePage); ?>">Team</a>
            <a href="contact.php" class="mobile-link <?php echo activeClass('contact', $activePage); ?>">Contact</a>
            <a href="contact.php" class="btn btn-primary mobile-cta">Get Started</a>
        </div>
    </div>
