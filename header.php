<nav aria-label="Main navigation">
<ul class="header">
  <li class="header"><a href="/index.php">Agora</a></li>
  <li class="header"><a href="/contact.php">Contact</a></li>
  <li class="header"><a href="/about.php">About</a></li>
  <li class="header"><a href="/updates/updates.php">Updates</a></li>
  <li class="header"><a href="/projects.php">Current projects</a></li>
</ul>
</nav>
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