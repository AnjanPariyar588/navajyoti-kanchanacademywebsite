<?php
session_start();
require_once __DIR__.'/config.php';
$items=[];
try { $items=db()->query('SELECT notice_date,title,body FROM notices ORDER BY id DESC')->fetchAll(); } catch (Throwable $e) { $items=[]; }
if (!$items) {
  $json=__DIR__.'/data/notices.json';
  if (is_file($json)) {
    $raw=json_decode(file_get_contents($json),true);
    if (is_array($raw)) foreach($raw as $row) $items[]=['notice_date'=>$row['date']??'','title'=>$row['title']??'Notice','body'=>$row['body']??''];
  }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="description" content="Notices and announcements from Navajyoti & Kanchan Academy."><title>Notices | Navajyoti & Kanchan Academy</title><link rel="stylesheet" href="style.css"></head><body>
<a class="skip-link" href="#main-content">Skip to main content</a><div class="topbar"><div class="container topbar-inner"><span>Phungling Municipality-5, Taplejung</span><span><a href="tel:9741712739">9741712739</a> · <a href="mailto:kanchanacademy83@gmail.com">kanchanacademy83@gmail.com</a></span></div></div>
<header class="site-header"><div class="container nav"><a class="brand" href="index.html"><img src="assets/logo.jpg" alt="Navajyoti & Kanchan Academy logo"><span>NAVAJYOTI &amp; KANCHAN ACADEMY<small>Empowering Minds, Shaping Future</small></span></a><button class="menu-btn" type="button" aria-expanded="false" aria-controls="site-nav">☰</button><nav class="navlinks" id="site-nav" aria-label="Main navigation"><a href="index.html">Home</a><a href="about.html">About</a><a href="academics.html">Academics</a><a href="facilities.html">Facilities</a><a href="achievements.php">Achievements</a><a href="gallery.php">Gallery</a><a href="notices.php" class="active">Notices</a><a href="admission.html">Admission</a><a href="contact.html">Contact</a></nav></div></header>
<div class="breadcrumb container"><a href="index.html">Home</a><span aria-hidden="true">›</span><span>Notices</span></div>
<main id="main-content"><section class="page-hero"><div class="container"><span class="eyebrow">NAVAJYOTI &amp; KANCHAN ACADEMY</span><h1>Notices &amp; Announcements</h1><p>Important updates for students, parents and the school community.</p></div></section>
<section class="bg"><div class="container narrow"><div class="intro"><span class="section-label">LATEST UPDATES</span><h2>Stay informed.</h2></div>
<?php if($items): foreach($items as $item): ?><article class="notice"><small><?=h($item['notice_date'])?></small><h3><?=h($item['title'])?></h3><p class="muted"><?=nl2br(h($item['body']))?></p></article><?php endforeach; else: ?><div class="card empty-state">No notices have been published yet.</div><?php endif; ?>
</div></section></main>
<footer><div class="container footer-grid"><div><h3>Navajyoti &amp; Kanchan Academy</h3><p>Empowering minds and shaping future through quality, student-centered education.</p></div><div><h3>Explore</h3><p><a href="about.html">About</a><br><a href="academics.html">Academics</a><br><a href="admission.html">Admission</a><br><a href="gallery.php">Gallery</a></p></div><div><h3>Contact</h3><p><a href="tel:9741712739">9741712739</a><br><a href="mailto:kanchanacademy83@gmail.com">kanchanacademy83@gmail.com</a><br>Phungling Municipality-5, Taplejung, Nepal</p></div></div><div class="container copyright">© 2026 Navajyoti &amp; Kanchan Academy</div></footer>
<div class="lightbox" aria-hidden="true" role="dialog" aria-label="Image preview"><button type="button" aria-label="Close image preview">×</button><img src="" alt=""></div><button id="back-to-top" class="back-to-top" type="button" aria-label="Back to top">↑</button><script src="script.js"></script></body></html>
