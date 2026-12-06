<?php
$page_title = "The Didache in Greek — Translation and Transliteration — ancient-greek.net";
$page_description = "The Didache in the original Greek, with a transliteration and my translation: a very early Christian treatise whose simple Greek suits a learner well.";
$page_canonical = "/translations/didache/";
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
    <h1>The Didache — Translation and Transliteration</h1>
    <p class="hg-greek" lang="grc">Διδαχὴ κυρίου διὰ τῶν δώδεκα ἀποστόλων τοῖς ἔθνεσιν</p>
    <p class="hg-eng">The teaching of the Lord as presented to the nations (gentiles) through the twelve apostles</p>
  </div>
  <figure>
    <img alt="Illuminated text of Revelation 22:17: And the Spirit and the bride say, Come" src="/media/imgs/rev2217.webp" width="200" height="200" onerror="this.onerror=null; this.src='/media/imgs/rev2217.jpg'" width="200" height="200">
    <figcaption>Revelation 22-17, similar to a prayer found in the Didache</figcaption>
  </figure>
</div>


<div class="article">
    <p class="blocktext">The so-called <i>Didache</i> — Greek for <q>teaching</q> — is a very early Christian treatise, believed to have been written in the 1<sup>st</sup> century AD. It’s composition is relativey simple with very few uncommmon words and very short sentences, hence why I have chosen this as my first text to translate. I would like to thank <a href="https://github.com/jtauber">James Tauber</a> for making the original Greek text for this available on his GitHub page.</p>
</div>

<div align="center">
    <h2>Chapters</h2>
    <div class="chapter three">
      <h3><a href="chapters/chapter1.php" class="menu">Chapter 1</a></h3>
      <h3><a href="chapters/chapter2.php" class="menu">Chapter 2</a></h3>
      <h3><a href="chapters/chapter3.php" class="menu">Chapter 3</a></h3>
    </div>
</div>

<?php include($_SERVER['DOCUMENT_ROOT'].'/footer.php'); ?>
</body>
</html>
