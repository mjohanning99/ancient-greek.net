<?php
$page_title = "Updates — ancient-greek.net";
$page_description = "What is new on ancient-greek.net: new pages, translations, books and projects. I recommend checking it regularly to see what has changed.";
$page_canonical = "/updates/updates.php";
$page_image = "/media/imgs/atticredfigured.webp";
$page_type = "article";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <?php include($_SERVER['DOCUMENT_ROOT'].'/head.php'); ?>
</head>

<body>
  <?php include('../header.php'); ?>
  <fieldset class="separator-styled radius">
    <legend align="center">
        ΑΝΑΓΙΓΝΟΣΚΩΜΕΝ ΤΑΣ ΑΓΓΕΛΙΑΣ 
    </legend>
  </fieldset>

<div class="heading-greek">
  <div class="hg-text">
    <h1>Updates</h1>
    <p class="hg-greek" lang="grc">Αὐξανέτω ἡ ἀρχή</p>
    <p class="hg-eng">May the territory expand</p>
  </div>
  <figure>
    <img alt="Attic red-figure cup showing a rider on horseback" src="/media/imgs/atticredfigured.webp" width="250" height="250" onerror="this.onerror=null; this.src='/media/imgs/atticredfigured.jpg'">
    <figcaption>Rider, Attic red-figured cup — Middle of 5<sup>th</sup> century BC</figcaption>
  </figure>
</div>

<div class="column-center">
  <div class="row">
    <div class="column-2">
      <div class="article">
        <h2>Updates</h2>
          <p>On the following page you will find updates regarding the website and its content. The update appear in chronological order, with the latest update at the very top and earlier ones below it.</p>

          <p>I highly encourage you to check back here every so often so as to not miss out on new website features or content.</p>
      </div>
    </div>
    <div class="column-2">
      <div class="article">
        <h2>Archive</h2>
        <ol>
          <li><a href="archive/2022.php">Archive from 2022</a></li>
          <li><a href="archive/2021.php">Archive from 2021</a></li>
        </ol>
      </div>
    </div>
  </div>
</div>

<div class="separator">
  ΑΙ ΑΓΓΕΛΙΑΙ
</div>

<div class="article">
  <h2>December 6, 2026 – A full redesign</h2>
  <p>Hello everyone! It has been a while since my last update, and a great deal has happened behind the scenes: this website has received a full redesign. The new look is built around Nachtzug Antiqua, a beautiful antiqua typeface which renders both Greek and Latin text — including polytonic diacritics — properly, with drop caps set in Nachtzug Initialen. The palette is calmer and lighter, the navigation has been given a new masthead with hand-drawn icons, and every page now opens with a proper editorial header and a breadcrumb so you always know where you are.</p>

  <p>The structure has seen work as well. My journal writings now live in their own hub, the <a href="/journal/">Histologion</a>, which collects the older entries from 2020 to 2022 along with my articles on Greek in general and Christianity. The book pages have been reorganised too: books now appear as spines on the shelves, and each book page carries a “Read the book” section with links to the individual texts.</p>

  <p>Under the hood, the site has been cleaned up as well. The new typefaces are served as lightweight woff2 files directly from this website, the sitemap and structured data have been refreshed, page titles and descriptions have been improved, and accessibility has been given attention — visible focus states, labelled navigation and image descriptions among other things. I hope the website now feels both more readable and more robust. As always, I am curious to hear what you think, so feel free to <a href="/contact.php">get in touch</a>!</p>
</div>

<div class="article">
  <h2>October 25, 2024 – Small updates</h2>
  <p>This website has been moved to a new host and is also now hosted at my own home as a backup. Additionally, the privacy policy has been adjusted to reflect the fact that we no longer use <i>Plausible</i> for analytics and the website should no longer make requests to analytics.ancient-greek.net. Additionally, some information regarding one Cloudflare cookie has been added, as well as some information regarding this website’s usage of the Cloudflare proxy and how that affects IP privacy.</p>

  <p>Additionally, I will soon be deleting my Twitter account and will see if it is somehow possible to add the archive of my Twitter account to this website. I have not really posted a lot on social media anyway (I have not really had the time for Greek lately, unfortunately). I will, at least in the foreseeable future, not be creating an account on either Mastodon or Bluesky. However, as Twitter has become an absolutely terrible website, I no longer want to have an account there.</p>
</div>

<?php include($_SERVER['DOCUMENT_ROOT'].'/footer.php'); ?>

</body>
</html>
