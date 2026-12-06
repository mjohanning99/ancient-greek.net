<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; } // an include, not a page
// Mark the nav entry of the current top-level section as active.
$nav_current = '';
$req_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($req_path === '/' || $req_path === '/index.php') $nav_current = 'agora';
elseif (str_starts_with($req_path, '/contact')) $nav_current = 'contact';
elseif (str_starts_with($req_path, '/about')) $nav_current = 'about';
elseif (str_starts_with($req_path, '/updates')) $nav_current = 'updates';
elseif (str_starts_with($req_path, '/projects')) $nav_current = 'projects';

// Line-art nav icons from the shared Iconoir set (icons.php).
require_once __DIR__ . '/icons.php';
$nav_links = [
  ['href' => '/', 'label' => 'Agora', 'key' => 'agora', 'icon' => ag_icon('shop')],
  ['href' => '/contact.php', 'label' => 'Contact', 'key' => 'contact', 'icon' => ag_icon('mail')],
  ['href' => '/about.php', 'label' => 'About', 'key' => 'about', 'icon' => ag_icon('info-circle')],
  ['href' => '/updates/updates.php', 'label' => 'Updates', 'key' => 'updates', 'icon' => ag_icon('clock-rotate-right')],
  ['href' => '/projects.php', 'label' => 'Current projects', 'key' => 'projects', 'icon' => ag_icon('tools')],
];
?>
<header class="masthead">
<div class="brand">
<a class="wordmark" href="/">ancient-greek.net</a>
<p class="motto" lang="grc">ΕΛΛΗΝΙΖΩΜΕΝ, Ω ΦΙΛΕ ΜΟΥ</p>
</div>
<nav aria-label="Main navigation">
<ul class="header">
<?php foreach ($nav_links as $nav_link): ?>
  <li class="header"><a href="<?php echo $nav_link['href']; ?>"<?php if ($nav_current === $nav_link['key']) echo ' aria-current="page"'; ?>><?php echo $nav_link['icon']; ?><span><?php echo $nav_link['label']; ?></span></a></li>
<?php endforeach; ?>
</ul>
</nav>
</header>
<?php
// Breadcrumb for nested pages: derived from the request path. Ancestors link
// to their section index when one exists; the current page is plain text.
$crumb_labels = [
  'shelf' => 'My shelf', 'physical' => 'Physical shelf', 'virtual' => 'Virtual shelf',
  'presbyterium' => 'Presbyterium', 'programs' => 'Programs and apps',
  'journal' => 'Histologion', 'christianity' => 'Christianity',
  'translations' => 'Translations', 'gnt' => 'Greek New Testament',
  'gospels' => 'Gospels', 'john' => 'John', 'john1' => '1 John',
  'apocalypse' => 'Apocalypse', 'generalepistles' => 'General epistles',
  'didache' => 'Didache', 'histories1' => 'Histories',
  'texts' => 'Letters', 'letters' => 'Letters', 'greekgeneral' => 'Greek in general',
  'documents' => 'Documents', 'vocab' => 'Vocabulary', 'updates' => 'Updates',
  'books' => 'Books', 'privacy' => 'Privacy policy', 'wordle' => 'Wordle',
];
$crumb_segs = array_values(array_filter(
  explode('/', trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/')),
  fn ($s) => $s !== '' && $s !== 'index.php'
));
array_pop($crumb_segs);
$crumb_title = isset($page_title)
  ? preg_replace('/\s*—\s*ancient-greek\.net\s*$/', '', $page_title)
  : '';
if ($crumb_title === '') {
  $crumb_title = ucfirst(preg_replace('/\.(php|html)$|[_-]/', ' ', basename($_SERVER['REQUEST_URI'])));
}
$crumb_label = fn ($seg) => $crumb_labels[strtolower($seg)] ?? ucfirst($seg);
// Drop crumbs that only repeat the page title or the crumb before them,
// so /updates/updates.php does not read "Agora › Updates › Updates".
$norm_title = mb_strtolower($crumb_title);
$has_crumb = (bool) $crumb_segs;
$crumb_segs = array_values(array_filter(
  $crumb_segs,
  fn ($seg) => mb_strtolower($crumb_label($seg)) !== $norm_title
));
$crumb_prev = null;
$crumb_trail = [];
foreach ($crumb_segs as $crumb_seg) {
  $label = $crumb_label($crumb_seg);
  if ($label !== $crumb_prev) {
    $crumb_trail[] = $crumb_seg;
    $crumb_prev = $label;
  }
}
if ($has_crumb) {
  echo '<nav class="breadcrumb" aria-label="Breadcrumb"><a href="/">Agora</a>';
  $crumb_url = '';
  foreach ($crumb_trail as $crumb_seg) {
    $crumb_url .= '/' . $crumb_seg;
    $crumb_link = file_exists($_SERVER['DOCUMENT_ROOT'] . $crumb_url . '/index.php');
    echo ' <span class="sep">›</span> ';
    if ($crumb_link) echo '<a href="' . $crumb_url . '/">';
    echo htmlspecialchars($crumb_label($crumb_seg));
    if ($crumb_link) echo '</a>';
  }
  echo ' <span class="sep">›</span> <span class="current">' . htmlspecialchars($crumb_title) . '</span></nav>' . "\n";
}
?>