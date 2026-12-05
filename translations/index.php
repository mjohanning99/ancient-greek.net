<?php
$page_title = "My Translations of Ancient Greek Texts — ancient-greek.net";
$page_description = "My own translations of Ancient Greek texts — the New Testament, Herodotus and the Didache — with transliterations of the original Greek.";
$page_canonical = "/translations/";
$page_image = "/media/imgs/StJerome.webp";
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
    <h1>My Translations of Ancient Greek Texts</h1>
    <p class="hg-greek" lang="grc">Ἁι τοῦ Κλεοφίλου μεταφράσεις</p>
    <p class="hg-eng">Marvin's translations</p>
  </div>
  <figure>
    <img alt="Jan Matsys’ painting of Saint Jerome, who translated the Bible into Latin" src="/media/imgs/StJerome.webp" width="250" height="250" onerror="this.onerror=null; this.src='/media/imgs/StJerome.jpg'" width="250" height="250">
    <figcaption>St. Jerome (translated the Bible into Latin) — Jan Matsys, 1537</figcaption>
  </figure>
</div>


<div class="article">
  <p class="blocktext">One thing that the majority of students of ancient languages do is the translation of various texts. I always try to translate texts in a natural manner, so that they are both close to the original text but also do not sound odd or strange in English. Each individual work’s page will have its chapters in separate <i>.php</i> files with both the original Greek and a transliteration.</p>
</div>

<div class="shelf-stack">
  <section class="shelf-section">
    <h2>Texts</h2>
    <div class="stack">
      <div class="spine-entry">
        <a class="spine bg-others" href="didache/index.php">The Didache — Διδαχή</a>
        <p>An early Christian treatise.</p>
      </div>
      <div class="spine-entry">
        <a class="spine bg-prose" href="histories1/index.php">Herodotus’ Histories — Ἱστορίαι Ἡροδότου (Book I)</a>
        <p>A work written by the <i>Father of History</i> detailing, amongst other things, the Greco-Persian Wars.</p>
      </div>
      <div class="spine-entry">
        <a class="spine bg-textbooks" href="GNT/index.php">The Greek New Testament</a>
        <p>One of the holy books of Christianity in its original language.</p>
      </div>
    </div>
  </section>
</div>

<?php include($_SERVER['DOCUMENT_ROOT'].'/footer.php'); ?>
</body>
</html>
