<?php
$page_title = "Letters Written in Ancient Greek — ancient-greek.net";
$page_description = "Letters I have written in Ancient Greek on various topics, with translations, transliterations and nicely typeset PDF versions.";
$page_canonical = "/texts/";
$page_image = "/media/imgs/logo_about.webp";
$page_type = "article";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <?php include($_SERVER['DOCUMENT_ROOT'].'/head.php'); ?>
</head>

<body>
  <?php include('header.php'); ?>

<div class="heading-greek">
  <div class="hg-text">
    <h1>Letters written in Ancient Greek</h1>
    <p class="hg-greek" lang="grc">Αἱ ἐπιστολαὶ Κλεοφίλου</p>
    <p class="hg-eng">Marvin's letters</p>
  </div>
</div>


<div class="article">
  <p class="blocktext">Composition is, of course, an integral part of learning a language and one that should not be ignored. I have, thus, taken up the habit of writing <q>letters</q> and other types of prose in Ancient Greek to help me work on this aspect of language learning. A lot of these will undoubtedly have countless grammatical errors, but it is a fun occupation which also helps me, although slowly, improve my grammar and even reading comprehension. Thus, you will be able to find those aforementioned prose works of mine here in the original Ancient Greek with both a transliteration and a translation.</p>
</div>

<div class="shelf-stack">
  <section class="shelf-section">
    <h2>Fictional</h2>
    <div class="stack">
      <div class="spine-entry">
        <a class="spine bg-prose" href="letters/copper.php">Ἐπιστολὴ αʹ — Περὶ τοῦ χαλκοῦ</a>
      </div>
    </div>
  </section>

  <section class="shelf-section">
    <h2>Others</h2>
    <div class="stack">
      <div class="spine-entry">
        <a class="spine bg-prose" href="letters/language.php">Ἐπιστολὴ βʹ — Περὶ τῶν γλωττῶν αʹ</a>
      </div>
      <div class="spine-entry">
        <a class="spine bg-prose" href="letters/language2.php">Ἐπιστολὴ γʹ — Περὶ τῶν γλωττῶν βʹ</a>
      </div>
      <div class="spine-entry">
        <a class="spine bg-prose" href="letters/oldwords.php">Ἐπιστολὴ εʹ — Περὶ τοῦ ἀκοῦσαι τοὺς λόγους τῶν παλαιῶν</a>
      </div>
    </div>
  </section>
</div>

<?php include($_SERVER['DOCUMENT_ROOT'].'/footer.php'); ?>
</body>
</html>
