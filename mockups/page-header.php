<?php
// Mockup page — compare page-header ("heading-greek") variants.
// Not part of the site; keep out of search engines and delete once decided.
$page_title = "Page header mockups — ancient-greek.net";
$page_description = "Design mockups for the page header block.";
$page_noindex = true;
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <?php include($_SERVER['DOCUMENT_ROOT'].'/head.php'); ?>
  <style>
    /* ---- mockup scaffolding (not site CSS) ---- */
    .mock-label {
      margin: 3rem 0 0.4rem;
      font-family: 'Nachtzug Antiqua', serif;
      font-variant: small-caps;
      letter-spacing: 0.12em;
      font-size: 0.9rem;
      color: var(--muted);
      border-top: 1px dashed var(--colour3);
      padding-top: 1.6rem;
    }
    .mock-label b { color: var(--colour2); }

    /* ---- shared pieces of every variant ---- */
    .ph { margin: 2.2rem 0 2.5rem; }
    .ph h1 {
      font-weight: 700;
      font-variant: small-caps;
      letter-spacing: 0.04em;
      color: var(--colour2);
      margin: 0 0 0.25rem;
    }
    .ph-greek {
      font-family: 'Vollkorn', 'Nachtzug Antiqua', serif;
      font-style: italic;
      color: var(--fg);
      margin: 0;
    }
    .ph-eng {
      font-variant: small-caps;
      letter-spacing: 0.18em;
      color: var(--muted);
      font-size: 0.9rem;
      margin: 0.4rem 0 0;
    }
    .ph figure { margin: 1.4rem 0 0; }
    .ph figcaption {
      color: var(--muted);
      font-style: italic;
      font-size: 0.85rem;
      margin-top: 0.55rem;
    }
    .ph-rule {
      width: 200px;
      margin: 1.3rem auto 0;
      border-top: 3px double var(--rule);
    }

    /* ---- Option A — inscribed title page: centred, framed image ---- */
    .mock-a { text-align: center; }
    .mock-a h1 { font-size: 2.1rem; }
    .mock-a .ph-greek { font-size: 1.35rem; }
    .mock-a figure { display: inline-block; }
    .mock-a img {
      border: 1px solid var(--colour3);
      border-radius: var(--radius);
      padding: 6px;
      background: color-mix(in srgb, var(--colour3) 7%, var(--bg));
    }

    /* ---- Option B — editorial banner: text left, framed plate right ---- */
    .mock-b {
      display: grid;
      grid-template-columns: minmax(0, 1fr) auto;
      gap: 2.5rem;
      align-items: center;
      padding-bottom: 1.8rem;
      border-bottom: 3px double var(--rule);
    }
    .mock-b h1 { font-size: 2.1rem; }
    .mock-b .ph-greek { font-size: 1.3rem; margin-top: 0.5rem; }
    .mock-b figure { margin: 0; text-align: center; }
    .mock-b figcaption { max-width: 320px; margin-inline: auto; }
    .mock-b img {
      border: 1px solid var(--colour3);
      border-radius: var(--radius);
      padding: 6px;
      background: color-mix(in srgb, var(--colour3) 7%, var(--bg));
    }
    @media only screen and (max-width: 760px) {
      .mock-b { grid-template-columns: 1fr; gap: 1.2rem; text-align: center; }
      .mock-b figure { justify-self: center; }
    }

    /* ---- Option C — tinted band: header sits in a gold-tinted panel ---- */
    .mock-c {
      text-align: center;
      background: color-mix(in srgb, var(--colour3) 10%, var(--bg));
      border-top: 3px double var(--rule);
      border-bottom: 3px double var(--rule);
      padding: 2.2rem 1.25rem 2rem;
      margin: 1.5rem -1.25rem 2.5rem;
    }
    .mock-c h1 { font-size: 2.1rem; }
    .mock-c .ph-greek { font-size: 1.35rem; }
    .mock-c figure { display: inline-block; }
    .mock-c img {
      border: 3px double var(--colour3);
      border-radius: var(--radius);
      padding: 8px;
      background: var(--bg);
    }
    @media only screen and (max-width: 768px) {
      /* body padding drops to 1rem there; keep the band flush, not overflowing */
      .mock-c { margin-left: -1rem; margin-right: -1rem; }
    }

    /* ---- Option D — greek-first: the Greek line is the display text ---- */
    .mock-d { text-align: center; }
    .mock-d h1 {
      font-size: 1rem;
      letter-spacing: 0.22em;
      color: var(--muted);
      margin-bottom: 0.4rem;
    }
    .mock-d .ph-greek {
      font-size: 1.9rem;
      color: var(--colour2);
      line-height: 1.3;
    }
    .mock-d .ph-rule { width: 72px; }
    .mock-d figure { display: inline-block; }
    .mock-d img {
      width: 230px;
      border: 1px solid var(--colour3);
      border-radius: var(--radius);
      padding: 6px;
      background: color-mix(in srgb, var(--colour3) 7%, var(--bg));
    }
  </style>
</head>

<body>
  <?php include($_SERVER['DOCUMENT_ROOT'].'/header.php'); ?>

  <p class="mock-label"><b>Mockups only</b> — page-header variants for the heading-greek block. Current version first, then options A–D. Nothing here is live.</p>

  <p class="mock-label">Current</p>
  <div class="heading-greek">
    <h1>Contact</h1>
    <h3>Ἐπιστολὴν τινά μοι πέμπε</h3>
    <i>Write me a letter or an email</i>
    <img alt="Ilya Repin’s painting of the Zaporozhye Cossacks laughing as they write a letter to the Sultan" src="/media/imgs/cossacks_letter.webp" width="300" height="300">
    <i>The Zaporozhye Cossacks Replying to the Sultan — 1878 – 1891, Ilya Repin</i>
  </div>

  <p class="mock-label"><b>Option A</b> — inscribed title page: centred, sienna title, Greek line, letter-spaced English, short double rule, framed image</p>
  <div class="ph mock-a">
    <h1>Contact</h1>
    <p class="ph-greek" lang="grc">Ἐπιστολὴν τινά μοι πέμπε</p>
    <p class="ph-eng">Write me a letter or an email</p>
    <div class="ph-rule"></div>
    <figure>
      <img alt="Ilya Repin’s painting of the Zaporozhye Cossacks laughing as they write a letter to the Sultan" src="/media/imgs/cossacks_letter.webp" width="300" height="300">
      <figcaption>The Zaporozhye Cossacks Replying to the Sultan — Ilya Repin, 1878–1891</figcaption>
    </figure>
  </div>

  <p class="mock-label"><b>Option B</b> — editorial banner: title and subtitles left, framed plate right, double rule closes the header</p>
  <div class="ph mock-b">
    <div class="ph-text">
      <h1>Contact</h1>
      <p class="ph-greek" lang="grc">Ἐπιστολὴν τινά μοι πέμπε</p>
      <p class="ph-eng">Write me a letter or an email</p>
    </div>
    <figure>
      <img alt="Ilya Repin’s painting of the Zaporozhye Cossacks laughing as they write a letter to the Sultan" src="/media/imgs/cossacks_letter.webp" width="300" height="300">
      <figcaption>The Zaporozhye Cossacks Replying to the Sultan — Ilya Repin, 1878–1891</figcaption>
    </figure>
  </div>

  <p class="mock-label">Option B without an image (for the pages that have none)</p>
  <div class="ph mock-b">
    <div class="ph-text">
      <h1>Ancient Greek Vocabulary Lists</h1>
      <p class="ph-greek" lang="grc">Ὁι τῆς Ἑλληνικῆς γλώττης λόγοι παιδευθῆναι</p>
      <p class="ph-eng">To be taught the words of the Greek language</p>
    </div>
  </div>

  <p class="mock-label"><b>Option C</b> — tinted band: the whole header sits in a gold-tinted panel between double rules</p>
  <div class="ph mock-c">
    <h1>Contact</h1>
    <p class="ph-greek" lang="grc">Ἐπιστολὴν τινά μοι πέμπε</p>
    <p class="ph-eng">Write me a letter or an email</p>
    <div class="ph-rule"></div>
    <figure>
      <img alt="Ilya Repin’s painting of the Zaporozhye Cossacks laughing as they write a letter to the Sultan" src="/media/imgs/cossacks_letter.webp" width="300" height="300">
      <figcaption>The Zaporozhye Cossacks Replying to the Sultan — Ilya Repin, 1878–1891</figcaption>
    </figure>
  </div>

  <p class="mock-label"><b>Option D</b> — Greek-first: the Greek line is the display heading, English becomes a small-caps eyebrow</p>
  <div class="ph mock-d">
    <h1>Contact</h1>
    <p class="ph-greek" lang="grc">Ἐπιστολὴν τινά μοι πέμπε</p>
    <div class="ph-rule"></div>
    <figure>
      <img alt="Ilya Repin’s painting of the Zaporozhye Cossacks laughing as they write a letter to the Sultan" src="/media/imgs/cossacks_letter.webp" width="300" height="300">
      <figcaption>The Zaporozhye Cossacks Replying to the Sultan — Ilya Repin, 1878–1891</figcaption>
    </figure>
  </div>

  <?php include($_SERVER['DOCUMENT_ROOT'].'/footer.php'); ?>
</body>
</html>