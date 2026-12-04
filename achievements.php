<?php
session_start();
require_once __DIR__.'/config.php';
$items=[];
try { $items=db()->query('SELECT title,description,file_path FROM achievements ORDER BY id ASC')->fetchAll(); } catch (Throwable $e) { $items=[]; }
if (!$items) {
  $items=[
    ['title'=>'Rastrapati Running Shield','description'=>'A first-prize volleyball achievement by the academy\'s boys\' and girls\' teams.','file_path'=>'assets/sports-champions.jpg'],
    ['title'=>'First Prize — PABSON Volleyball Tournament (boys and girls)','description'=>'A proud sporting achievement for the school community.','file_path'=>'assets/rastrapati-running-shield.jpg'],
    ['title'=>'Table Tennis Champions','description'=>'Celebrating a championship achievement in table tennis.','file_path'=>'assets/student-achievement.jpg']
  ];
}
function achievement_image($path) {
  $path=str_replace('\\','/',$path);
  return preg_match('#^(assets|uploads)/[A-Za-z0-9_./-]+$#',$path) ? $path : '';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="description" content="Achievements of Navajyoti & Kanchan Academy."><title>Achievements | Navajyoti & Kanchan Academy</title><link rel="stylesheet" href="style.css"></head><body>
<a class="skip-link" href="#main-content">Skip to main content</a><div class="topbar"><div class="container topbar-inner"><span>Phungling Municipality-5, Taplejung</span><span><a href="tel:9741712739">9741712739</a> · <a href="mailto:kanchanacademy83@gmail.com">kanchanacademy83@gmail.com</a></span></div></div>
<header class="site-header"><div class="container nav"><a class="brand" href="index.html"><img src="assets/logo.jpg" alt="Navajyoti & Kanchan Academy logo"><span>NAVAJYOTI &amp; KANCHAN ACADEMY<small>Empowering Minds, Shaping Future</small></span></a><button class="menu-btn" type="button" aria-expanded="false" aria-controls="site-nav">☰</button><nav class="navlinks" id="site-nav" aria-label="Main navigation"><a href="index.html">Home</a><a href="about.html">About</a><a href="academics.html">Academics</a><a href="facilities.html">Facilities</a><a href="achievements.php" class="active">Achievements</a><a href="gallery.php">Gallery</a><a href="notices.php">Notices</a><a href="admission.html">Admission</a><a href="contact.html">Contact</a></nav></div></header>
<div class="breadcrumb container"><a href="index.html">Home</a><span aria-hidden="true">›</span><span>Achievements</span></div>
<main id="main-content"><section class="page-hero"><div class="container"><span class="eyebrow">NAVAJYOTI &amp; KANCHAN ACADEMY</span><h1>Achievements</h1><p>Recognizing student effort, teamwork and success.</p></div></section>
<section><div class="container"><div class="intro"><span class="section-label">OUR ACHIEVEMENTS</span><h2>Proud moments for our students.</h2></div><div class="grid three achievement-grid">
<?php foreach($items as $item): $src=achievement_image($item['file_path']??''); if(!$src) continue; ?><article class="card achievement"><img src="<?=h($src)?>" alt="<?=h($item['title'])?>"><div class="card-body"><span class="badge">Achievement</span><h3><?=h($item['title'])?></h3><p class="muted"><?=h($item['description']??'')?></p></div></article><?php endforeach; ?>
</div></div></section></main>
<footer><div class="container footer-grid"><div><h3>Navajyoti &amp; Kanchan Academy</h3><p>Empowering minds and shaping future through quality, student-centered education.</p></div><div><h3>Explore</h3><p><a href="about.html">About</a><br><a href="academics.html">Academics</a><br><a href="admission.html">Admission</a><br><a href="gallery.php">Gallery</a></p></div><div><h3>Contact</h3><p><a href="tel:9741712739">9741712739</a><br><a href="mailto:kanchanacademy83@gmail.com">kanchanacademy83@gmail.com</a><br>Phungling Municipality-5, Taplejung, Nepal</p></div></div><div class="container copyright">© 2026 Navajyoti &amp; Kanchan Academy</div></footer>
<div class="lightbox" aria-hidden="true" role="dialog" aria-label="Image preview"><button type="button" aria-label="Close image preview">×</button><img src="" alt=""></div><button id="back-to-top" class="back-to-top" type="button" aria-label="Back to top">↑</button><script src="script.js"></script></body></html>