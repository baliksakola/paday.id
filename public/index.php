<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#17241f">
  <meta name="description" content="Bengkel Dayang — ruang personal Dani Yayang Abdullah untuk profil, karya, matematika, aplikasi, dan kontak.">
  <title>Bengkel Dayang — PADAY.ID</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/workshop.css">
</head>
<body>
  <div class="site-shell">
    <header class="topbar">
      <a class="brand" href="./" aria-label="PADAY.ID Beranda">
        <span class="brand-mark">P<span>.</span></span>
        <span class="brand-copy"><strong>PADAY.ID</strong><small>PERSONAL WORKSHOP</small></span>
      </a>
      <div class="topbar-note"><span class="status-dot"></span> BENGKEL TERBUKA <span class="note-divider">/</span> TANJUNGSARI, ID</div>
      <button class="sound-toggle" id="soundToggle" type="button" aria-pressed="false" title="Aktifkan atau nonaktifkan suara bel">
        <span class="sound-icon" aria-hidden="true">♫</span><span>SUARA</span><span class="sound-state">OFF</span>
      </button>
    </header>

    <main>
      <section class="intro">
        <div class="intro-copy">
          <p class="eyebrow"><span>01</span> RUANG PERSONAL DANI YAYANG ABDULLAH</p>
          <h1>Selamat datang<br>di <em>bengkel Dayang.</em></h1>
          <p class="intro-text">Tempat merawat ide, merakit karya, membagikan ilmu, dan menjaga perjalanan tetap bergerak.</p>
          <div class="intro-meta">
            <span><i></i> GURU MATEMATIKA</span>
            <span><i></i> WAKASEK SARPRAS</span>
            <span><i></i> PEMBUAT HAL DIGITAL</span>
          </div>
        </div>
        <div class="workshop-stamp" aria-label="Think, make, ride">
          <span class="stamp-ring">THINK · MAKE · RIDE · REPEAT ·</span>
          <strong>PDY<span>®</span></strong>
          <small>EST. IN CURIOSITY</small>
        </div>
      </section>

      <section class="workshop" aria-labelledby="workshop-title">
        <div class="workshop-heading">
          <div><p class="eyebrow"><span>02</span> INTERACTIVE WORKSPACE</p><h2 id="workshop-title">Pilih bagian sepeda.</h2></div>
          <p class="workshop-hint">Arahkan kursor atau sentuh bagian sepeda untuk menjelajah.</p>
        </div>

        <div class="garage-scene">
          <div class="garage-wall-grid" aria-hidden="true"></div>
          <div class="wall-sign sign-left"><span>WORKSHOP</span><b>IDEAS IN MOTION</b><small>NO. 001 / DAYANG</small></div>
          <div class="wall-sign sign-right"><span>BIKE SERVICE</span><b>RIDE YOUR<br>OWN ROUTE</b><small>OPEN EVERY DAY</small></div>
          <div class="hanging-lamp" aria-hidden="true"><span></span></div>
          <div class="floor-line" aria-hidden="true"></div>
          <div class="floor-shadow" aria-hidden="true"></div>

          <svg class="workshop-bike" viewBox="0 0 1000 570" role="group" aria-labelledby="bikeTitle bikeDesc">
            <title id="bikeTitle">Sepeda interaktif Bengkel Dayang</title>
            <desc id="bikeDesc">Ilustrasi sepeda hybrid. Pilih sadel untuk profil, rangka untuk portofolio, lampu depan untuk blog, roda untuk portal, atau bel untuk kontak.</desc>
            <defs>
              <linearGradient id="framePaint" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#d8f078"/><stop offset=".52" stop-color="#9acb45"/><stop offset="1" stop-color="#6d9d35"/></linearGradient>
              <linearGradient id="metal" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#e8e6d8"/><stop offset="1" stop-color="#929c8e"/></linearGradient>
              <radialGradient id="lampGlow"><stop stop-color="#fff8b8" stop-opacity=".95"/><stop offset=".35" stop-color="#f7d96c" stop-opacity=".45"/><stop offset="1" stop-color="#f7d96c" stop-opacity="0"/></radialGradient>
              <filter id="softGlow" x="-100%" y="-100%" width="300%" height="300%"><feGaussianBlur stdDeviation="13"/></filter>
            </defs>

            <!-- Rear and front wheels -->
            <g class="wheel-assembly" id="rearWheel">
              <circle class="tire" cx="250" cy="390" r="143"/>
              <circle class="rim" cx="250" cy="390" r="132"/>
              <circle class="inner-rim" cx="250" cy="390" r="124"/>
              <g class="spokes">
                <path d="M250 258V522 M118 390H382 M157 297L343 483 M157 483L343 297 M200 267L300 513 M127 340L373 440 M127 440L373 340 M200 513L300 267"/>
              </g>
              <circle class="hub" cx="250" cy="390" r="12"/>
            </g>
            <g class="wheel-assembly front-wheel" id="frontWheel">
              <circle class="tire" cx="760" cy="390" r="143"/>
              <circle class="rim" cx="760" cy="390" r="132"/>
              <circle class="inner-rim" cx="760" cy="390" r="124"/>
              <g class="spokes">
                <path d="M760 258V522 M628 390H892 M667 297L853 483 M667 483L853 297 M710 267L810 513 M637 340L883 440 M637 440L883 340 M710 513L810 267"/>
              </g>
              <circle class="hub" cx="760" cy="390" r="12"/>
            </g>

            <!-- Bike components -->
            <g class="bike-mechanics">
              <path class="frame-back" d="M250 390L468 390L365 175Z"/>
              <path class="frame-main" d="M365 175L610 175L468 390"/>
              <path class="frame-main" d="M610 175L760 390"/>
              <path class="frame-detail" d="M250 390L468 390L365 175L610 175L760 390"/>
              <path class="fork" d="M610 175L640 204L760 390"/>
              <path class="seat-post" d="M365 175L350 130"/>
              <path class="seat" d="M316 124Q350 111 390 121L404 130Q357 141 316 132Z"/>
              <path class="handle-stem" d="M610 175L635 118L683 118"/>
              <path class="handlebar" d="M663 118Q687 91 718 105L728 117Q703 131 683 118"/>
              <path class="crank" d="M468 390L505 425 M468 390L430 425"/>
              <circle class="crank-ring" cx="468" cy="390" r="37"/>
              <circle class="crank-center" cx="468" cy="390" r="9"/>
              <path class="chain" d="M250 390L468 390 M250 390L468 390" />
              <path class="chain-upper" d="M250 390L468 390"/>
              <path class="chain-lower" d="M250 390L468 390"/>
              <path class="pedal" d="M505 425H530 M430 425H405"/>
              <path class="rear-derailleur" d="M250 390L225 420L245 433"/>
              <path class="front-brake" d="M742 244Q760 220 778 244"/>
              <path class="rear-brake" d="M232 244Q250 220 268 244"/>
            </g>

            <!-- Front lamp, bell, details -->
            <g class="lamp-part">
              <circle class="lamp-halo" cx="720" cy="154" r="68" fill="url(#lampGlow)" filter="url(#softGlow)"/>
              <path d="M718 114L718 92" class="lamp-bracket"/>
              <rect x="700" y="76" width="38" height="28" rx="8" class="lamp-body"/>
              <circle cx="719" cy="90" r="9" class="lamp-lens"/>
            </g>
            <g class="bell-part">
              <path d="M663 104L674 91L687 104" class="bell-stem"/>
              <path d="M661 92Q674 69 690 92Z" class="bell-cap"/>
              <path d="M675 91V105" class="bell-knob"/>
            </g>
            <g class="bike-label">
              <text x="493" y="245">PADAY / 01</text>
              <text x="493" y="261">HYBRID WORKSHOP</text>
            </g>

            <!-- Interactive SVG hit targets -->
            <g class="hotspot" data-menu="profile" tabindex="0" role="button" aria-label="Buka Profil dan CV">
              <circle class="hit-ring" cx="355" cy="120" r="48"/>
              <circle class="hit-dot" cx="355" cy="120" r="7"/>
              <path class="hit-line" d="M355 72V46H286"/>
              <text class="hit-label" x="278" y="42" text-anchor="end">01 / SADEL</text>
            </g>
            <g class="hotspot" data-menu="portfolio" tabindex="0" role="button" aria-label="Buka Portofolio">
              <circle class="hit-ring" cx="490" cy="267" r="55"/>
              <circle class="hit-dot" cx="490" cy="267" r="7"/>
              <path class="hit-line" d="M535 232L590 180H680"/>
              <text class="hit-label" x="686" y="176">02 / RANGKA</text>
            </g>
            <g class="hotspot" data-menu="blog" tabindex="0" role="button" aria-label="Buka Blog dan Materi Matematika">
              <circle class="hit-ring" cx="719" cy="91" r="22"/>
              <circle class="hit-dot" cx="719" cy="91" r="7"/>
              <path class="hit-line" d="M760 72L815 45H888"/>
              <text class="hit-label" x="895" y="41">03 / LAMPU</text>
            </g>
            <g class="hotspot" data-menu="portal" tabindex="0" role="button" aria-label="Buka Portal Link dan Aplikasi">
              <circle class="hit-ring" cx="760" cy="390" r="70"/>
              <circle class="hit-dot" cx="760" cy="390" r="7"/>
              <path class="hit-line" d="M826 425L872 458H940"/>
              <text class="hit-label" x="944" y="454">04 / RODA</text>
            </g>
            <g class="hotspot" data-menu="contact" tabindex="0" role="button" aria-label="Buka Kontak">
              <circle class="hit-ring" cx="674" cy="91" r="22"/>
              <circle class="hit-dot" cx="674" cy="91" r="6"/>
              <path class="hit-line" d="M645 65L610 38H535"/>
              <text class="hit-label" x="528" y="34" text-anchor="end">05 / BEL</text>
            </g>
          </svg>

          <div class="scene-caption caption-left"><span>FIG. 001</span><b>THE DAYANG BIKE</b></div>
          <div class="scene-caption caption-right"><span>MOVE TO EXPLORE</span><b>5 INTERACTIVE PARTS ↗</b></div>
        </div>
        <p class="mobile-tip"><span>↗</span> Ketuk salah satu bagian sepeda. Semua menu juga tersedia di bawah ilustrasi.</p>
      </section>

      <section class="menu-section" aria-labelledby="menu-title">
        <div class="menu-heading"><div><p class="eyebrow"><span>03</span> WORKSHOP DIRECTORY</p><h2 id="menu-title">Atau pilih langsung.</h2></div><span class="menu-count">01 — 05 / NAVIGASI</span></div>
        <nav class="menu-grid" aria-label="Menu utama">
          <button class="menu-card" type="button" data-menu="profile"><span class="menu-number">01</span><span class="menu-icon">⌂</span><span class="menu-card-copy"><b>Profil & CV</b><small>Kenali Dani, pengalaman, dan perjalanan profesional.</small></span><span class="menu-arrow">↗</span></button>
          <button class="menu-card" type="button" data-menu="portfolio"><span class="menu-number">02</span><span class="menu-icon">▱</span><span class="menu-card-copy"><b>Portofolio</b><small>Proyek digital, karya, dan eksperimen.</small></span><span class="menu-arrow">↗</span></button>
          <button class="menu-card" type="button" data-menu="blog"><span class="menu-number">03</span><span class="menu-icon">✳</span><span class="menu-card-copy"><b>Blog & Matematika</b><small>Catatan mengajar, materi, dan pembahasan.</small></span><span class="menu-arrow">↗</span></button>
          <button class="menu-card" type="button" data-menu="portal"><span class="menu-number">04</span><span class="menu-icon">◎</span><span class="menu-card-copy"><b>Portal & Aplikasi</b><small>Kumpulan tautan, tools, dan aplikasi.</small></span><span class="menu-arrow">↗</span></button>
          <button class="menu-card" type="button" data-menu="contact"><span class="menu-number">05</span><span class="menu-icon">♧</span><span class="menu-card-copy"><b>Kontak</b><small>Hubungi dan mulai percakapan.</small></span><span class="menu-arrow">↗</span></button>
        </nav>
      </section>
    </main>

    <footer class="footer">
      <a class="footer-brand" href="./">PADAY<span>.</span>ID</a>
      <p>Dirakit dengan rasa ingin tahu oleh Dani Yayang Abdullah.</p>
      <span class="footer-code">THINK / MAKE / RIDE — © <span id="year"></span></span>
    </footer>
  </div>

  <dialog class="menu-dialog" id="menuDialog" aria-labelledby="dialogTitle">
    <button class="dialog-close" id="dialogClose" type="button" aria-label="Tutup">×</button>
    <p class="eyebrow" id="dialogEyebrow">WORKSHOP DIRECTORY</p>
    <div class="dialog-symbol" id="dialogSymbol">⌂</div>
    <h2 id="dialogTitle">Profil & CV</h2>
    <p id="dialogDescription"></p>
    <div class="dialog-note"><span class="status-dot"></span> BAGIAN INI AKAN DIISI PADA TAHAP 3</div>
  </dialog>
  <script src="assets/js/workshop.js" defer></script>
</body>
</html>