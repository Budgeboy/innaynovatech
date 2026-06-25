<?php
// Usage: include 'includes/head.php' at the top of each page
// Set $pageTitle and $pageDescription before including this file
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/seo.php';

if (!isset($pageTitle)) $pageTitle = 'Innaynova Tech Limited | Business & Domestic Software Development';
if (!isset($pageDescription)) $pageDescription = 'Innaynova Tech Limited - Premium software development, fintech solutions, enterprise systems, web and mobile apps, SaaS platforms, and AI-powered products.';

$styleVersion = @filemtime(__DIR__ . '/../css/style.css');
if ($styleVersion === false) {
    $styleVersion = '1';
}

$seo = buildSeoData([
    'title' => $pageTitle,
    'description' => $pageDescription,
    'type' => $pageType ?? 'website',
    'path' => $pagePath ?? null,
    'imagePath' => $pageImage ?? '/images/logo/inaynova-logo.png',
]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($seo['title']); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($seo['description']); ?>">
    <meta name="robots" content="<?php echo htmlspecialchars($seo['robots']); ?>">
    <meta name="author" content="Innaynova Tech Limited">
    <meta name="format-detection" content="telephone=no">
    <meta name="theme-color" content="#1801ab">

    <link rel="canonical" href="<?php echo htmlspecialchars($seo['canonical']); ?>">
    <link rel="icon" type="image/jpeg" href="images/logo/favicon.jpeg">

    <meta property="og:site_name" content="Innaynova Tech Limited">
    <meta property="og:locale" content="en_GB">
    <meta property="og:type" content="<?php echo htmlspecialchars($seo['type']); ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($seo['title']); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($seo['description']); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($seo['canonical']); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($seo['image']); ?>">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($seo['title']); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($seo['description']); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($seo['image']); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo urlencode((string) $styleVersion); ?>">

    <script nonce="<?php echo htmlspecialchars((string) $cspNonce, ENT_QUOTES, 'UTF-8'); ?>" type="application/ld+json"><?php echo $seo['jsonLd']; ?></script>
</head>
