<?php
$page_title = "Histologion — My Blog in Ancient Greek — ancient-greek.net";
$page_description = "The Histologion: my blog, written entirely in Ancient Greek, about my days, my studies and whatever else comes to mind — garnished with emoji.";
$page_canonical = "/journal/";
$page_image = "/media/imgs/clio_muse_history.webp";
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
    <h1>Ancient Greek Journal</h1>
    <p class="hg-greek" lang="grc">Ἱστολόγιον Κλεοφίλου</p>
    <p class="hg-eng">Marvin’s Blog</p>
  </div>
  <figure>
    <img alt="Johannes Moreelse’s painting of Clio, Muse of History" src="/media/imgs/clio_muse_history.webp" width="300" height="300" onerror="this.onerror=null; this.src='/media/imgs/clio_muse_history.jpeg'" width="300" height="30">
    <figcaption>Clio, Muse of History — Johannes Moreelse, early 1600s</figcaption>
  </figure>
</div>


<div class="article">
  <p class="blocktext">Hello and welcome to my blog, the Histologion. I will be updating this page somewhat irregularly, as I do not always have enough to write about to warrant an entire post. Therefore, whenever I feel I have enough to write about, I will write and post a blog post on this page. I will attempt to garnish them with emoji to help you understand what is being said. </p>
</div>

<div class="shelf-stack">
  <section class="shelf-section">
    <h2>The Histologion</h2>
    <div class="stack">
      <div class="spine-entry">
        <a class="spine bg-prose" href="2022/index.php">2022 — Musings and Articles</a>
        <p>My diary from 2022, written entirely in Ancient Greek and garnished with emoji.</p>
      </div>
    </div>
  </section>
  <section class="shelf-section">
    <h2>Articles and writings</h2>
    <div class="stack">
      <div class="spine-entry">
        <a class="spine bg-prose" href="2021/index.php">2021 — Musings and Articles</a>
        <p>My articles from 2021, including an amateur linguistic analysis of the Apocalypse of John.</p>
      </div>
      <div class="spine-entry">
        <a class="spine bg-prose" href="2020/index.php">2020 — Musings and Articles</a>
        <p>My learning diary from 2020: my first steps with Hansen and Quinn, verb hell and more.</p>
      </div>
      <div class="spine-entry">
        <a class="spine bg-prose" href="christianity/index.php">On Christianity</a>
        <p>My writings about the Greek New Testament and the Septuaginta, mostly on their grammar.</p>
      </div>
    </div>
  </section>
</div>

</body>

<?php include($_SERVER['DOCUMENT_ROOT'].'/footer.php'); ?>
</html>
