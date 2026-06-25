<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/seo.php';

header('Content-Type: application/xml; charset=UTF-8');

$baseUrl = siteBaseUrl();
$today = gmdate('Y-m-d');

$urls = [
    ['loc' => '/', 'priority' => '1.0', 'changefreq' => 'weekly'],
    ['loc' => '/about.php', 'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => '/services.php', 'priority' => '0.9', 'changefreq' => 'monthly'],
    ['loc' => '/portfolio.php', 'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => '/team.php', 'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => '/contact.php', 'priority' => '0.8', 'changefreq' => 'monthly'],
];

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $url): ?>
    <url>
        <loc><?php echo htmlspecialchars(rtrim($baseUrl, '/') . $url['loc'], ENT_XML1); ?></loc>
        <lastmod><?php echo $today; ?></lastmod>
        <changefreq><?php echo $url['changefreq']; ?></changefreq>
        <priority><?php echo $url['priority']; ?></priority>
    </url>
<?php endforeach; ?>
</urlset>
