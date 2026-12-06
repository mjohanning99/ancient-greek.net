<?php if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; } // an include, not a page
// Shared chapter header band for the translation chapter pages: title, subtitle
// and chapter navigation on the left, framed plate on the right.
//
// Set before including:
//   $chapter_title_gr      Greek title (h1)
//   $chapter_title_en      English subtitle (optional)
//   $chapter_prev          href of the previous chapter, or null
//   $chapter_next          href of the next chapter, or null
//   $chapter_date          translation date line, e.g. "May 2021" (optional)
// and optionally, for the plate:
//   $chapter_image         plate image src
//   $chapter_image_alt     alt text
//   $chapter_image_fallback jpg fallback src for the onerror handler (optional)
//   $chapter_image_width   plate width in px (default 260)
//   $chapter_image_caption caption HTML (links allowed; trusted page content)
//   $chapter_audio         mp3 src for a "listen" player (optional)
$chapter_esc = fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES);
?>
<div class="chapter-head">
  <div class="head-text">
    <h1><?php echo $chapter_esc($chapter_title_gr ?? ''); ?></h1>
<?php if (!empty($chapter_title_en)): ?>
    <p class="chapter-subtitle"><?php echo $chapter_esc($chapter_title_en); ?></p>
<?php endif; ?>
    <nav class="chapter-nav" aria-label="Chapter navigation">
<?php if (!empty($chapter_prev)): ?>
      <a href="<?php echo $chapter_esc($chapter_prev); ?>">⇇ Previous</a>
<?php else: ?>
      <span class="nav-disabled">⇇ Previous</span>
<?php endif; ?>
<?php if (!empty($chapter_date)): ?>
      <span class="chapter-date"><?php echo $chapter_esc($chapter_date); ?></span>
<?php endif; ?>
<?php if (!empty($chapter_next)): ?>
      <a href="<?php echo $chapter_esc($chapter_next); ?>">Next ⇉</a>
<?php else: ?>
      <span class="nav-disabled">Next ⇉</span>
<?php endif; ?>
    </nav>
<?php if (!empty($chapter_audio)): ?>
    <p class="chapter-audio"><b>Listen to the text</b><br>
    <audio controls><source src="<?php echo $chapter_esc($chapter_audio); ?>" type="audio/mpeg"></audio></p>
<?php endif; ?>
  </div>
<?php if (!empty($chapter_image)): ?>
  <figure class="chapter-plate">
    <img src="<?php echo $chapter_esc($chapter_image); ?>" alt="<?php echo $chapter_esc($chapter_image_alt ?? ''); ?>" width="<?php echo (int) ($chapter_image_width ?? 260); ?>"<?php if (!empty($chapter_image_fallback)): ?> onerror="this.onerror=null; this.src='<?php echo $chapter_esc($chapter_image_fallback); ?>'"<?php endif; ?>>
<?php if (!empty($chapter_image_caption)): ?>
    <figcaption><?php echo $chapter_image_caption; // caption markup comes from the page itself ?></figcaption>
<?php endif; ?>
  </figure>
<?php endif; ?>
</div>