<?php
$page_title = "My Physical Shelf — ancient-greek.net";
$page_description = "Reviews of the books about and in Ancient Greek that I physically own — textbooks, readers, Greek New Testaments and more.";
$page_canonical = "/shelf/physical/";
$page_image = "/media/imgs/shelf.webp";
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
    <h1>My Ancient Greek Books (Physical)</h1>
    <p class="hg-greek" lang="grc">Τὰ βιβλία μου τῷ τὴν γλῶτταν μαθεῖν καὶ ἀναγνῶσαι</p>
    <p class="hg-eng">My books for learning and reading the language</p>
  </div>
  <figure>
    <img alt="A stack of my Ancient Greek textbooks: Athenaze, Reading Greek and Hansen and Quinn" src="/media/imgs/shelf.webp" width="400" height="400" onerror="this.onerror=null; this.src='/media/imgs/shelf.jpg'" width="400" height="400">
  </figure>
</div>


<div class="article">
  <p class="blocktext">Welcome to my shelf. This page contains some information regarding the various books that I physically own that have something to do with either <i>learning</i> or <i>reading</i> this fascinating language. As my collection, inevitably, grows, this page will be updated; and I therefore recommend you come back here every so often if you wish to receive some information regarding some resources for learning and reading this language.</p>
</div>

<div class="shelf-stack">
  <section class="shelf-section">
    <h2>Textbooks</h2>
    <div class="stack">
      <div class="spine-entry">
        <a class="spine bg-textbooks" href="hq.php">Hansen &amp; Quinn's <i>Greek, An Intensive Course</i></a>
        <p>Information on one of the most (in)famous book for learning Attic Greek.</p>
      </div>
      <div class="spine-entry">
        <a class="spine bg-textbooks" href="readinggreek.php">JACT's <i>Reading Greek</i></a>
        <p>Some information regarding my main book for studying the language — with some comments regarding Hansen and Quinn.</p>
      </div>
      <div class="spine-entry">
        <a class="spine bg-textbooks" href="germanbook.php">Random German book found at the library</a>
        <p>Some information regarding a book I found at the library simply titled <q>Die griechische Sprache</q></p>
      </div>
    </div>
  </section>

  <section class="shelf-section">
    <h2>Prose / poetry books (stuff to read)</h2>
    <div class="stack">
      <div class="spine-entry">
        <a class="spine bg-prose" href="itathenaze.php">Italian Athenaze</a>
        <p>Some information about the Italian Athenaze.</p>
      </div>
      <div class="spine-entry">
        <a class="spine bg-prose" href="novumtestamentum.php">Nestle-Aland Novum Testamentum Graece</a>
        <p>The New Testament in its original language — Koine Greek.</p>
      </div>
      <div class="spine-entry">
        <a class="spine bg-prose" href="readersedition.php">The Greek New Testament. A Reader's Edition</a>
        <p>A reader's edition of the Greek New Testament; perfect for (lower-)intermediate students.</p>
      </div>
      <div class="spine-entry">
        <a class="spine bg-prose" href="readerseditionot.php">Septuaginta: A Reader's Edition</a>
        <p>A readers's edition of the Greek Old Testament (Septuaginta); one of my favourites.</p>
      </div>
      <div class="spine-entry">
        <a class="spine bg-prose" href="vaticanusbible.php">The Vaticanus Bible</a>
        <p>A pseudo-facsimile of (one) the oldest copies of the Bible — in a more modern format.</p>
      </div>
    </div>
  </section>
</div>
</body>

  <?php include($_SERVER['DOCUMENT_ROOT'].'/footer.php'); ?>
</html>
