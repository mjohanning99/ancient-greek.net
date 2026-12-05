<?php
// Mark the nav entry of the current top-level section as active.
$nav_current = '';
$req_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($req_path === '/' || $req_path === '/index.php') $nav_current = 'agora';
elseif (str_starts_with($req_path, '/contact')) $nav_current = 'contact';
elseif (str_starts_with($req_path, '/about')) $nav_current = 'about';
elseif (str_starts_with($req_path, '/updates')) $nav_current = 'updates';
elseif (str_starts_with($req_path, '/projects')) $nav_current = 'projects';

// Line-art nav icons, drawn inline so they inherit the link colour
// (currentColor) and adapt to dark mode.
$svg_attrs = 'viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';
$nav_links = [
  ['href' => '/index.php', 'label' => 'Agora', 'key' => 'agora', 'icon' =>
    "<svg $svg_attrs><path d=\"M3.5 9.5 12 4l8.5 5.5Z\"/><path d=\"M6 9.5v8M10 9.5v8M14 9.5v8M18 9.5v8\"/><path d=\"M4.5 20.5h15\"/></svg>"],
  ['href' => '/contact.php', 'label' => 'Contact', 'key' => 'contact', 'icon' =>
    "<svg $svg_attrs><rect x=\"3.5\" y=\"5.5\" width=\"17\" height=\"13\" rx=\"1.5\"/><path d=\"m4.5 7.5 7.5 5.5 7.5-5.5\"/></svg>"],
  ['href' => '/about.php', 'label' => 'About', 'key' => 'about', 'icon' =>
    "<svg $svg_attrs><path d=\"M6.5 3.5h11M5.5 6.5h13\"/><path d=\"M9.5 6.5v11M12 6.5v11M14.5 6.5v11\"/><path d=\"M7 17.5h10M5.5 20.5h13\"/></svg>"],
  ['href' => '/updates/updates.php', 'label' => 'Updates', 'key' => 'updates', 'icon' =>
    "<svg $svg_attrs><path d=\"M4.5 8.5h15c0 4-3 7-7.5 7s-7.5-3-7.5-7Z\"/><path d=\"M12 15.5V19M8.5 20.5h7\"/></svg>"],
  ['href' => '/projects.php', 'label' => 'Current projects', 'key' => 'projects', 'icon' =>
    "<svg $svg_attrs><path d=\"M12 6.8C10.2 5.4 7.8 4.8 4.5 4.8v13.4c3.3 0 5.7.6 7.5 2 1.8-1.4 4.2-2 7.5-2V4.8c-3.3 0-5.7.6-7.5 2Z\"/><path d=\"M12 6.8v13.4\"/></svg>"],
];
?>
<header class="masthead">
<a class="wordmark" href="/index.php">ancient-greek.net</a>
<p class="motto" lang="grc">ΕΛΛΗΝΙΖΩΜΕΝ, Ω ΦΙΛΕ ΜΟΥ</p>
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
if ($crumb_segs) {
  echo '<nav class="breadcrumb" aria-label="Breadcrumb"><a href="/index.php">Agora</a>';
  $crumb_url = '';
  foreach ($crumb_segs as $crumb_seg) {
    $crumb_url .= '/' . $crumb_seg;
    $crumb_label = $crumb_labels[strtolower($crumb_seg)] ?? ucfirst($crumb_seg);
    $crumb_link = file_exists($_SERVER['DOCUMENT_ROOT'] . $crumb_url . '/index.php');
    echo ' <span class="sep">›</span> ';
    if ($crumb_link) echo '<a href="' . $crumb_url . '/index.php">';
    echo htmlspecialchars($crumb_label);
    if ($crumb_link) echo '</a>';
  }
  $crumb_title = isset($page_title)
    ? preg_replace('/\s*—\s*ancient-greek\.net\s*$/', '', $page_title)
    : '';
  if ($crumb_title === '') {
    $crumb_title = ucfirst(preg_replace('/\.(php|html)$|[_-]/', ' ', basename($_SERVER['REQUEST_URI'])));
  }
  echo ' <span class="sep">›</span> <span class="current">' . htmlspecialchars($crumb_title) . '</span></nav>' . "\n";
}
?>