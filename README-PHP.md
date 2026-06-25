# Innaynova Tech Limited - PHP Website

Converted from static HTML to dynamic PHP with an `includes/` folder to eliminate code duplication across all pages.

## New File Structure

```
├── index.php              # Home page
├── about.php              # About page
├── services.php           # Services page
├── portfolio.php          # Portfolio page
├── team.php               # Team page
├── contact.php            # Contact page
├── includes/
│   ├── head.php           # Shared <head> section (meta, title, CSS, fonts)
│   ├── preloader.php      # Preloader component
│   ├── cursor.php         # Custom cursor component
│   ├── navigation.php     # Navbar + Mobile menu (with active state logic)
│   ├── footer.php         # Footer component
│   ├── scripts.php        # Back-to-top, toast, JS script tag + closing tags
│   ├── page-header.php    # Reusable page header for inner pages
│   └── cta-section.php    # Reusable CTA section with customizable variables
├── css/
│   └── style.css          # (Your existing CSS - unchanged)
├── js/
│   └── main.js            # (Your existing JS - unchanged)
└── images/                # (Your existing images - unchanged)
```

## How It Works

### 1. head.php
- Outputs the `<!DOCTYPE html>` through `</head>`
- Uses PHP variables `$pageTitle` and `$pageDescription` set before inclusion
- Falls back to defaults if not set

### 2. preloader.php
- The animated preloader that appears on every page

### 3. cursor.php
- Custom cursor elements for desktop

### 4. navigation.php
- Desktop navbar + mobile menu
- **Active state**: Set `$activePage = 'home|about|services|portfolio|team|contact'` before including
- Automatically highlights the current page link
- All links updated from `.html` to `.php`

### 5. footer.php
- Full footer with all links updated to `.php`

### 6. scripts.php
- Back-to-top button
- Toast notification
- `<script src="js/main.js"></script>`
- Closes `</body>` and `</html>`

### 7. page-header.php
- Reusable page header (used on about, services, portfolio, team, contact)
- Set `$pageTag`, `$pageHeaderTitle`, and `$pageSubtitle` before including

### 8. cta-section.php
- Reusable call-to-action section
- Customizable via variables:
  - `$ctaTitle` - Main heading
  - `$ctaDesc` - Description text
  - `$ctaBtn1Text`, `$ctaBtn1Link` - Primary button
  - `$ctaBtn2Text`, `$ctaBtn2Link`, `$ctaBtn2Icon` - Secondary button

## Example Page Template

```php
<?php
$pageTitle = 'Page Title | Innaynova Tech Limited';
$pageDescription = 'Page description for SEO.';
$activePage = 'pagekey'; // home, about, services, portfolio, team, contact
include 'includes/head.php';
?>
<body>
<?php include 'includes/preloader.php'; ?>
<?php include 'includes/cursor.php'; ?>
<?php include 'includes/navigation.php'; ?>

<?php
$pageTag = 'Tag';
$pageHeaderTitle = 'Page Title';
$pageSubtitle = 'Optional subtitle.';
include 'includes/page-header.php';
?>

<!-- Page-specific content goes here -->

<?php
$ctaTitle = 'Custom CTA Title';
$ctaDesc = 'Custom CTA description.';
$ctaBtn1Text = 'Button 1';
$ctaBtn1Link = 'contact.php';
$ctaBtn2Text = 'Button 2';
$ctaBtn2Link = 'portfolio.php';
$ctaBtn2Icon = 'fa-eye';
include 'includes/cta-section.php';
?>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/scripts.php'; ?>
```

## What Changed

| From (HTML) | To (PHP) |
|-------------|----------|
| `index.html` | `index.php` |
| `about.html` | `about.php` |
| `services.html` | `services.php` |
| `portfolio.html` | `portfolio.php` |
| `team.html` | `team.php` |
| `contact.html` | `contact.php` |
| All internal links `.html` | All internal links `.php` |
| Duplicated `<head>` on 6 pages | Single `includes/head.php` |
| Duplicated preloader on 6 pages | Single `includes/preloader.php` |
| Duplicated cursor on 6 pages | Single `includes/cursor.php` |
| Duplicated navbar on 6 pages | Single `includes/navigation.php` |
| Duplicated footer on 6 pages | Single `includes/footer.php` |
| Duplicated scripts/back-to-top/toast on 6 pages | Single `includes/scripts.php` |
| Duplicated page headers | Single `includes/page-header.php` |
| Duplicated CTA sections | Single `includes/cta-section.php` |

## Deployment

Upload all `.php` files, the `includes/` folder, and your existing `css/`, `js/`, and `images/` folders to any PHP-enabled web server (Apache, Nginx with PHP-FPM, etc.).

## Requirements

- PHP 7.0 or higher
- Standard web server with PHP support
