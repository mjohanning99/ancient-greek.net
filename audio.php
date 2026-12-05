<?php
$page_title = "Ancient Greek Audio — ancient-greek.net";
$page_description = "Listen to spoken Ancient Greek: free recordings of the Gospel of John, read in the original Greek using the Lucian pronunciation.";
$page_canonical = "/audio.php";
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
  <fieldset class="separator-styled radius">
    <legend align="center">
        ΑΚΟΥΕ ΕΜΑΥΤΟΥ
    </legend>
  </fieldset>

<div class="heading-greek">
  <div class="hg-text">
    <h1>Audio</h1>
    <p class="hg-greek" lang="grc">Ἀκούε τοὺς λόγους τοὺς ἀρχαίους</p>
    <p class="hg-eng">Listen to the ancient words</p>
  </div>
  <figure>
    <img alt="Screenshot of Audacity while editing a recording of Ancient Greek" src="/media/imgs/audio_editing.webp" width="400" height="400" onerror="this.onerror=null; this.src='/media/imgs/audio_editing.png'" width="400" height="400">
    <figcaption>A screenshot of my editing audio using Audacity</figcaption>
  </figure>
</div>



<div class="column-center">
  <div class="article">
    <h2>Listen to Ancient Greek</h2>
    <p>Below you will find links that, upon their having been clicked, will download the audio version of whatever text you selected. As of of right now (May 18th, 2022), the only thing you can download is the first chapter of the Gospel of John. You can also play the audio directly whilst reading the translation and transliteration. Simply open <a href="/translations/GNT/gospels/john/index.php">the translation page</a> and select the chapter you wish you read / listen to. If audio has already been made available for that chapter, you will see an audio player at the top of the page.</p>
  </div>
</div>

<div class="separator">
    ΚΑΤΑΛΑΒΟΥ ΤΟΥΣ ΛΟΓΟΥΣ
</div>

<div class="shelf-stack">
  <section class="shelf-section">
    <h2>The Gospel of John</h2>
    <div class="stack">
      <div class="spine-entry">
        <a class="spine bg-others" href="/media/audio/gospelofjohn/John_1.mp3">Download audio for chapter 1</a>
      </div>
    </div>
  </section>
</div>

<?php include($_SERVER['DOCUMENT_ROOT'].'/footer.php'); ?>
</body>
</html>
