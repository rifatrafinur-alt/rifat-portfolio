<?php require __DIR__."/lib.php"; $site=$config["site"]; $projects=require __DIR__."/projects.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($site["title"]) ?></title>
<meta name="description" content="<?= h($site["description"]) ?>">
<meta property="og:type" content="website"><meta property="og:title" content="<?= h($site["title"]) ?>">
<meta property="og:description" content="<?= h($site["description"]) ?>"><?php if($site["site_url"]): ?><meta property="og:url" content="<?= h($site["site_url"]) ?>"><?php endif; ?>
<link rel="icon" type="image/png" href="assets/img/favicon.png"><link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
<meta name="theme-color" content="#1A1A1A">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;800&family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="nav" id="nav"><div class="wrap nav-in">
  <a href="#home" class="logo" aria-label="RNR home"><?= h($site["logo"]) ?></a>
  <nav id="menu" aria-label="Main">
    <a href="#home" data-i18n="nav_home">Home</a><a href="#about" data-i18n="nav_about">About</a>
    <a href="#services" data-i18n="nav_services">Services</a><a href="#skills" data-i18n="nav_skills">Skills</a>
    <a href="#portfolio" data-i18n="nav_portfolio">Portfolio</a><a href="#contact" data-i18n="nav_contact">Contact</a>
  </nav>
  <div class="nav-r">
    <div class="lang" role="group" aria-label="Language"><button data-lang="en" class="on">EN</button><button data-lang="bn">বাং</button></div>
    <button class="burger" id="burger" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>
  </div>
</div></header>

<main id="main">
<section id="home" class="hero"><div class="orb o1"></div><div class="orb o2"></div>
<div class="wrap hero-in">
  <div class="hero-t">
    <p class="hello" data-i18n="hello">Hello, I'm</p>
    <h1><?= h($site["name"]) ?></h1>
    <p class="role" data-i18n="role">Graphic Designer & Meta Ads Specialist</p>
    <p class="lead" data-i18n="intro">I design brands and run Meta ad campaigns, then build the websites that carry them, so your design, marketing and web presence work as one.</p>
    <div class="btns"><a class="btn pri" href="#portfolio" data-i18n="btn_work">View My Work</a><a class="btn ghost" href="#contact" data-i18n="btn_contact">Contact Me</a></div>
    <div class="soc"><?php foreach($site["socials"] as $n=>$u): ?><?php if($u): ?><a href="<?= h($u) ?>" target="_blank" rel="noopener" aria-label="<?= h($n) ?>"><?= h(mb_substr($n,0,2)) ?></a><?php endif; endforeach; ?></div>
  </div>
  <div class="hero-v" aria-hidden="true">
    <img class="map" src="assets/img/bd-map.png" alt="Map of Bangladesh in the colors of the national flag" width="260" height="350">
    <div class="photo" role="img" aria-label="Profile photo placeholder"><span data-i18n="photo">Profile photo</span></div>
  </div>
</div></section>

<section id="about" class="sec"><div class="wrap narrow reveal">
  <h2 data-i18n="about_h">About me</h2>
  <p data-i18n="about_1">I'm a designer who thinks in campaigns. I start from what a business needs to say, shape it into a clear visual identity, and test it in the market with Meta ads.</p>
  <p data-i18n="about_2">Data analysis keeps my decisions honest: I read the numbers behind every campaign and report what worked. With web design and development in Django, I can take an idea from logo to live website.</p>
  <p class="tag" data-i18n="tagline">Creative Design. Strategic Marketing. Digital Solutions.</p>
</div></section>

<section id="services" class="sec alt"><div class="wrap">
  <h2 data-i18n="serv_h">Services</h2>
  <div class="grid3">
    <article class="card reveal"><h3 data-i18n="c_design">Design & Branding</h3><ul>
      <li data-i18n="s1">Graphic Design</li><li data-i18n="s2">Logo & Brand Identity Design</li><li data-i18n="s3">Social Media Post Design</li><li data-i18n="s4">Banner & Ad Creative Design</li><li data-i18n="s12">Brand Strategy</li></ul></article>
    <article class="card reveal"><h3 data-i18n="c_mkt">Marketing & Data</h3><ul>
      <li data-i18n="s5">Meta Ads Campaign Setup</li><li data-i18n="s6">Facebook & Instagram Ads Management</li><li data-i18n="s7">Data Analysis & Reporting</li></ul></article>
    <article class="card reveal"><h3 data-i18n="c_web">Web & UI/UX</h3><ul>
      <li data-i18n="s8">Web Design</li><li data-i18n="s9">Web Development</li><li data-i18n="s10">Landing Page Design</li><li data-i18n="s11">UI/UX Design</li></ul></article>
  </div>
</div></section>

<section id="skills" class="sec"><div class="wrap">
  <h2 data-i18n="skill_h">Skills & Technologies</h2>
  <div class="grid4">
    <div class="card reveal"><h3 data-i18n="k_cre">Creative Design</h3><p class="chips"><b>Adobe Photoshop</b><b>Adobe Illustrator</b><b>Canva</b><b>Figma</b></p></div>
    <div class="card reveal"><h3 data-i18n="k_mkt">Digital Marketing</h3><p class="chips"><b>Meta Ads Manager</b></p></div>
    <div class="card reveal"><h3 data-i18n="k_fe">Frontend Development</h3><p class="chips"><b>HTML</b><b>CSS</b><b>JavaScript</b></p></div>
    <div class="card reveal"><h3 data-i18n="k_be">Backend Development</h3><p class="chips"><b>Python</b><b>Django</b><b>MySQL</b><b>WordPress</b></p></div>
  </div>
</div></section>

<section id="portfolio" class="sec alt"><div class="wrap">
  <h2 data-i18n="port_h">Portfolio</h2>
  <p class="note" data-i18n="port_note">These are demo placeholders, not real client work. Real projects will replace them.</p>
  <div class="filters" role="group" aria-label="Filter projects">
    <button class="on" data-f="all" data-i18n="f_all">All Projects</button><button data-f="graphic" data-i18n="f_graphic">Graphic Design</button>
    <button data-f="branding" data-i18n="f_branding">Branding</button><button data-f="social" data-i18n="f_social">Social Media Design</button>
    <button data-f="meta" data-i18n="f_meta">Meta Ads</button><button data-f="webdesign" data-i18n="f_webdesign">Web Design</button>
    <button data-f="webdev" data-i18n="f_webdev">Web Development</button>
  </div>
  <div class="grid3" id="projects">
  <?php foreach($projects as $p): ?><article class="proj" data-cat="<?= h($p["cat"]) ?>">
    <div class="thumb"><?php if($p["image"]): ?><img src="<?= h($p["image"]) ?>" alt="<?= h($p["title"]) ?>" loading="lazy" width="600" height="400"><?php else: ?><span data-i18n="demo">Demo placeholder</span><?php endif; ?></div>
    <div class="pb"><h3><?= h($p["title"]) ?></h3><p><?= h($p["desc"]) ?></p>
    <?php if($p["url"]): ?><a class="btn ghost sm" href="<?= h($p["url"]) ?>" target="_blank" rel="noopener" data-i18n="view">View Project</a><?php else: ?><button class="btn ghost sm" disabled data-i18n="soon">Project coming soon</button><?php endif; ?></div>
  </article><?php endforeach; ?>
  </div>
</div></section>

<section id="process" class="sec"><div class="wrap narrow">
  <h2 data-i18n="proc_h">How I work</h2>
  <ol class="steps">
    <li class="reveal"><h3 data-i18n="p1">Discover</h3><p data-i18n="p1d">We talk about your goals, audience and competitors.</p></li>
    <li class="reveal"><h3 data-i18n="p2">Plan</h3><p data-i18n="p2d">I set the scope, timeline and success measures.</p></li>
    <li class="reveal"><h3 data-i18n="p3">Design</h3><p data-i18n="p3d">I create concepts and refine them with your feedback.</p></li>
    <li class="reveal"><h3 data-i18n="p4">Develop</h3><p data-i18n="p4d">I build the site or set up the campaign and test it.</p></li>
    <li class="reveal"><h3 data-i18n="p5">Deliver</h3><p data-i18n="p5d">You get final files, a launch and a clear handover.</p></li>
  </ol>
</div></section>

<section id="contact" class="sec alt"><div class="wrap grid2">
  <div class="reveal"><h2 data-i18n="con_h">Contact</h2><p data-i18n="con_p">Tell me about your project and I'll reply by email.</p>
    <ul class="info">
      <li><span data-i18n="l_email">Email</span>: <?= h($site["email"] ?: "your-email@example.com") ?></li>
      <li><span data-i18n="l_phone">Phone</span>: <?= h($site["phone"] ?: "+880 XXXX-XXXXXX") ?></li>
      <li>WhatsApp: <?= h($site["whatsapp"] ?: "+880 XXXX-XXXXXX") ?></li></ul>
    <div class="soc"><?php foreach($site["socials"] as $n=>$u): ?><?php if($u): ?><a href="<?= h($u) ?>" target="_blank" rel="noopener"><?= h($n) ?></a><?php endif; endforeach; ?></div>
  </div>
  <form id="cform" class="card" method="post" action="contact.php" novalidate><input type="hidden" name="csrf" value="<?= h($_SESSION["csrf"]) ?>">
    <label><span data-i18n="f_name">Name</span><input name="name" required maxlength="100" autocomplete="name"></label><small data-err="name"></small>
    <label><span data-i18n="f_email">Email</span><input name="email" type="email" required autocomplete="email"></label><small data-err="email"></small>
    <label><span data-i18n="f_subject">Subject</span><input name="subject" required maxlength="150"></label><small data-err="subject"></small>
    <label><span data-i18n="f_message">Message</span><textarea name="message" rows="5" required maxlength="3000"></textarea></label><small data-err="message"></small>
    <input name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
    <button class="btn pri" type="submit" data-i18n="send">Send message</button>
    <p id="fstatus" role="status"></p>
  </form>
</div></section>
</main>

<footer class="foot"><div class="wrap foot-in">
  <div><a href="#home" class="logo"><?= h($site["logo"]) ?></a><p data-i18n="tagline">Creative Design. Strategic Marketing. Digital Solutions.</p></div>
  <nav aria-label="Footer"><a href="#about" data-i18n="nav_about">About</a><a href="#services" data-i18n="nav_services">Services</a><a href="#portfolio" data-i18n="nav_portfolio">Portfolio</a><a href="#contact" data-i18n="nav_contact">Contact</a></nav>
  <div class="soc"><?php foreach($site["socials"] as $n=>$u): ?><?php if($u): ?><a href="<?= h($u) ?>" target="_blank" rel="noopener"><?= h($n) ?></a><?php endif; endforeach; ?></div>
  <p class="copy">&copy; <span id="yr"></span> <?= h($site["name"]) ?>. <span data-i18n="rights">All rights reserved.</span></p>
</div></footer>
<button id="top" aria-label="Back to top" hidden>&uarr;</button>
<script src="assets/js/i18n.js"></script><script src="assets/js/main.js"></script>
</body></html>
