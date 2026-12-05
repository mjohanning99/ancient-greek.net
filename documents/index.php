<?php
$page_title = "Documents for learning Ancient Greek — ancient-greek.net";
$page_description = "My own notes and other documents about the Ancient Greek language — mostly grammar-related — which I hope will help the aspiring learner.";
$page_canonical = "/documents/";
$page_image = "/media/imgs/header.webp";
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
    <h1>Ancient Greek Documents</h1>
    <p class="hg-greek" lang="grc">Συγγραφαὶ ἐμοῦ</p>
    <p class="hg-eng">My own writings</p>
  </div>
</div>


<div class="article">
  <p class="blocktext">This page contains, mainly, things which I wrote in and about the Ancient Greek language, such as my notes, interesting things to read and more. Unfortunately, due to the matter with <i>copyright</i>, I am unable to provide you with literally every resource that I have; but I will, nontheless, attempt to provide you with a decent selection of works which I find might be helpful for the aspiring learner or even for those who have already begun learning the language. </p>
</div>

<div class="shelf-stack">
  <section class="shelf-section">
    <h2>Documents</h2>
    <div class="stack">
      <div class="spine-entry">
        <a class="spine bg-textbooks" href="/media/docs/GreekNotes_1.pdf">My Ancient Greek notes — Book #1</a>
      </div>
      <div class="spine-entry">
        <a class="spine bg-textbooks" href="/media/docs/GreekNotes_2.pdf">My Ancient Greek notes — Book #2</a>
      </div>
    </div>
  </section>
</div>
</body>

<?php include($_SERVER['DOCUMENT_ROOT'].'/footer.php'); ?>
</html>
