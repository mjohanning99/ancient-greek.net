<?php
// Mockup page — how to resolve the stacked rules above the page header.
// Not part of the site; keep out of search engines and delete once decided.
$page_title = "Header rules mockups — ancient-greek.net";
$page_description = "Design mockups for the page header rules.";
$page_noindex = true;
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <?php include($_SERVER['DOCUMENT_ROOT'].'/head.php'); ?>
  <style>
    .mock-label {
      margin: 2.2rem 0 0.4rem;
      font-family: 'Nachtzug Antiqua', serif;
      font-variant: small-caps;
      letter-spacing: 0.12em;
      font-size: 0.9rem;
      color: var(--muted);
      border-top: 1px dashed var(--colour3);
      padding-top: 1.4rem;
    }
    .mock-label b { color: var(--colour2); }

    /* variant: no closing rule at all */
    .heading-greek.hg-none {
      border-bottom: 0;
      padding-bottom: 0.6rem;
    }

    /* variant: short centred flourish under the title block instead */
    .heading-greek.hg-flourish {
      border-bottom: 0;
      padding-bottom: 0.6rem;
    }
    .hg-flourish-rule {
      width: 5rem;
      border-top: 3px double var(--rule);
      margin-top: 1.1rem;
    }

    /* variant: single hairline instead of the double rule */
    .heading-greek.hg-hair {
      border-bottom: 1px solid var(--rule);
      padding-bottom: 1.4rem;
    }

    .mock-demo .heading-greek { margin-top: 1.2rem; }
    .mock-demo .heading-greek figure img { max-width: 260px; }
  </style>
</head>

<body>
  <?php include($_SERVER['DOCUMENT_ROOT'].'/header.php'); ?>

  <p class="mock-label"><b>Mockups only</b> — the masthead rule, the separator motto and the header rule stack into three bands on the 17 pages that carry a separator. Current first, then the options.</p>

  <p class="mock-label">Current — separator motto, then the double rule under the header</p>
  <fieldset class="separator-styled radius"><legend align="center">ΔΙΑΛΕΓΩΜΕΝ</legend></fieldset>
  <div class="heading-greek mock-demo">
    <div class="hg-text">
      <h1>Contact</h1>
      <p class="hg-greek" lang="grc">Ἐπιστολὴν τινά μοι πέμπε</p>
      <p class="hg-eng">Write me a letter or an email</p>
    </div>
    <figure>
      <img alt="Ilya Repin’s painting of the Zaporozhye Cossacks laughing as they write a letter to the Sultan" src="/media/imgs/cossacks_letter.webp" width="300" height="300">
      <figcaption>The Zaporozhye Cossacks Replying to the Sultan — Ilya Repin, 1878–1891</figcaption>
    </figure>
  </div>

  <p class="mock-label"><b>Option A</b> — no closing rule under the header; the separator motto keeps doing the separating</p>
  <fieldset class="separator-styled radius"><legend align="center">ΔΙΑΛΕΓΩΜΕΝ</legend></fieldset>
  <div class="heading-greek hg-none mock-demo">
    <div class="hg-text">
      <h1>Contact</h1>
      <p class="hg-greek" lang="grc">Ἐπιστολὴν τινά μοι πέμπε</p>
      <p class="hg-eng">Write me a letter or an email</p>
    </div>
    <figure>
      <img alt="Ilya Repin’s painting of the Zaporozhye Cossacks laughing as they write a letter to the Sultan" src="/media/imgs/cossacks_letter.webp" width="300" height="300">
      <figcaption>The Zaporozhye Cossacks Replying to the Sultan — Ilya Repin, 1878–1891</figcaption>
    </figure>
  </div>

  <p class="mock-label">Option A without the separator above — the 31 pages that have no separator</p>
  <div class="heading-greek hg-none mock-demo">
    <div class="hg-text">
      <h1>Contact</h1>
      <p class="hg-greek" lang="grc">Ἐπιστολὴν τινά μοι πέμπε</p>
      <p class="hg-eng">Write me a letter or an email</p>
    </div>
    <figure>
      <img alt="Ilya Repin’s painting of the Zaporozhye Cossacks laughing as they write a letter to the Sultan" src="/media/imgs/cossacks_letter.webp" width="300" height="300">
      <figcaption>The Zaporozhye Cossacks Replying to the Sultan — Ilya Repin, 1878–1891</figcaption>
    </figure>
  </div>

  <p class="mock-label"><b>Option B</b> — closing rule replaced by a short centred flourish under the title block</p>
  <fieldset class="separator-styled radius"><legend align="center">ΔΙΑΛΕΓΩΜΕΝ</legend></fieldset>
  <div class="heading-greek hg-flourish mock-demo">
    <div class="hg-text">
      <h1>Contact</h1>
      <p class="hg-greek" lang="grc">Ἐπιστολὴν τινά μοι πέμπε</p>
      <p class="hg-eng">Write me a letter or an email</p>
      <div class="hg-flourish-rule"></div>
    </div>
    <figure>
      <img alt="Ilya Repin’s painting of the Zaporozhye Cossacks laughing as they write a letter to the Sultan" src="/media/imgs/cossacks_letter.webp" width="300" height="300">
      <figcaption>The Zaporozhye Cossacks Replying to the Sultan — Ilya Repin, 1878–1891</figcaption>
    </figure>
  </div>

  <p class="mock-label"><b>Option C</b> — closing rule kept but lightened to a single hairline</p>
  <fieldset class="separator-styled radius"><legend align="center">ΔΙΑΛΕΓΩΜΕΝ</legend></fieldset>
  <div class="heading-greek hg-hair mock-demo">
    <div class="hg-text">
      <h1>Contact</h1>
      <p class="hg-greek" lang="grc">Ἐπιστολὴν τινά μοι πέμπε</p>
      <p class="hg-eng">Write me a letter or an email</p>
    </div>
    <figure>
      <img alt="Ilya Repin’s painting of the Zaporozhye Cossacks laughing as they write a letter to the Sultan" src="/media/imgs/cossacks_letter.webp" width="300" height="300">
      <figcaption>The Zaporozhye Cossacks Replying to the Sultan — Ilya Repin, 1878–1891</figcaption>
    </figure>
  </div>

  <?php include($_SERVER['DOCUMENT_ROOT'].'/footer.php'); ?>
</body>
</html>