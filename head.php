<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; } // an include, not a page
// Central SEO / meta include for ancient-greek.net
// Set these variables before including this file:
//   $page_title         - Page title (required)
//   $page_description   - Meta description (required)
//   $page_canonical     - Canonical URL path, e.g. "/about.php" (required)
//   $page_image         - OG image path relative to root (optional)
//   $page_type          - "website" or "article" (default: "website"); a page whose
//                         canonical ends in "/" is always "website"
//   $page_schema_type   - Schema type: "Article" (default), "Review", "Book"
//   $page_item_name     - For Review type: name of the book/item being reviewed
//   $page_date          - Publication date in ISO format, e.g. "2021-11-28"
//   $page_noindex       - true to keep the page out of search engines (optional)

$site_name = "ancient-greek.net";
$site_url = "https://ancient-greek.net";
$default_description = "Learn Ancient Greek with free resources — original texts, translations, audio books, book reviews, vocabulary, and grammar documents from Classical to Byzantine Greek.";

if (!isset($page_title)) $page_title = $site_name;
if (!isset($page_description)) $page_description = $default_description;
if (!isset($page_canonical)) $page_canonical = "/";
if (!isset($page_image)) $page_image = "/media/imgs/header.webp";
if (!isset($page_type)) $page_type = "website";
if (!isset($page_schema_type)) $page_schema_type = "Article";
if (!isset($page_date)) $page_date = "";
if (!isset($page_noindex)) $page_noindex = false;

$full_url = $site_url . $page_canonical;
$full_image_url = $site_url . $page_image;

// Search results cut titles off after about 65 characters: on long ones,
// leave out the site name at the end.
$title_suffix = " — " . $site_name;
$title_length = function_exists('mb_strlen') ? mb_strlen($page_title, 'UTF-8') : strlen(utf8_decode($page_title));
$bare_title = $page_title;
if (substr($page_title, -strlen($title_suffix)) === $title_suffix) {
  $bare_title = substr($page_title, 0, -strlen($title_suffix));
}
$head_title = $title_length > 65 ? $bare_title : $page_title;

// The Agora and the section indexes (canonical ends in "/") are lists of
// pages, not articles.
$page_is_index = substr($page_canonical, -1) === '/';
if ($page_is_index) $page_type = "website";

$json_flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_HEX_TAG;
// Descriptions are written with HTML entities (&amp;c.); JSON wants the plain text.
$plain = fn ($text) => html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="<?php echo htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="author" content="Marvin Johanning">
<meta name="theme-color" content="#1c1b19" media="(prefers-color-scheme: dark)">
<meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
<link rel="canonical" href="<?php echo $full_url; ?>">
<?php if ($page_noindex): ?>
<meta name="robots" content="noindex, follow">
<?php endif; ?>

<!-- Open Graph -->
<meta property="og:type" content="<?php echo $page_type; ?>">
<meta property="og:title" content="<?php echo htmlspecialchars($bare_title, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:description" content="<?php echo htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:url" content="<?php echo $full_url; ?>">
<meta property="og:site_name" content="<?php echo $site_name; ?>">
<meta property="og:locale" content="en_US">
<meta property="og:image" content="<?php echo $full_image_url; ?>">
<meta property="og:image:width" content="600">
<meta property="og:image:height" content="350">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo htmlspecialchars($bare_title, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="twitter:description" content="<?php echo htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="twitter:image" content="<?php echo $full_image_url; ?>">

<?php $css_ver = filemtime(__DIR__ . '/CSS/styles.css'); ?>
<link rel="preload" as="style" href="/CSS/styles.css?v=<?php echo $css_ver; ?>">
<link rel="stylesheet" href="/CSS/styles.css?v=<?php echo $css_ver; ?>">
<link rel="icon" href="/favicon.ico" type="image/x-icon">

<title><?php echo htmlspecialchars($head_title, ENT_QUOTES, 'UTF-8'); ?></title>

<?php
$schema_site = [
  '@context' => 'https://schema.org',
  '@type' => 'WebSite',
  'name' => $site_name,
  'url' => $site_url,
  'description' => $plain($default_description),
  'author' => ['@type' => 'Person', 'name' => 'Marvin Johanning', 'url' => 'https://marvinjohanning.de'],
  'inLanguage' => ['en', 'grc'],
  'about' => ['@type' => 'Language', 'name' => 'Ancient Greek'],
];

$schema_page = null;
if ($page_is_index) {
  $schema_page = [
    '@context' => 'https://schema.org',
    '@type' => $page_canonical === '/' ? 'WebPage' : 'CollectionPage',
    'name' => $plain($bare_title),
    'description' => $plain($page_description),
    'url' => $full_url,
    'isPartOf' => ['@type' => 'WebSite', 'name' => $site_name, 'url' => $site_url],
  ];
} elseif ($page_type === 'article') {
  $schema_page = [
    '@context' => 'https://schema.org',
    '@type' => $page_schema_type,
    'headline' => $plain($bare_title),
    'description' => $plain($page_description),
    'image' => $full_image_url,
    'author' => ['@type' => 'Person', 'name' => 'Marvin Johanning', 'url' => 'https://marvinjohanning.de'],
    'publisher' => ['@type' => 'Organization', 'name' => $site_name, 'url' => $site_url],
    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $full_url],
  ];
  if ($page_schema_type === 'Review' && isset($page_item_name)) {
    $schema_page['itemReviewed'] = ['@type' => 'Book', 'name' => $plain($page_item_name)];
  }
  if ($page_date) $schema_page['datePublished'] = $page_date;
}
?>
<!-- JSON-LD: WebSite (all pages) -->
<script type="application/ld+json">
<?php echo json_encode($schema_site, $json_flags), "\n"; ?>
</script>
<?php if ($schema_page): ?>

<!-- JSON-LD: this page (Article, Review, WebPage or CollectionPage) -->
<script type="application/ld+json">
<?php echo json_encode($schema_page, $json_flags), "\n"; ?>
</script>
<?php endif; ?>
<?php
