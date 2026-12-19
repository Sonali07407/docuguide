<?php
// ============================================================
// index.php &mdash; HOME (Design A: Official GoI portal)
// ============================================================
require 'config/db.php';
require 'includes/header.php';

$q = trim($_GET['q'] ?? '');

if ($q !== '') {
    $stmt = $pdo->prepare(
        "SELECT d.documentId, d.documentName, d.description, c.categoryName
         FROM DOCUMENT d
         JOIN CATEGORY c ON d.categoryId = c.categoryId
         WHERE d.documentName LIKE :q
            OR d.description LIKE :q
            OR c.categoryName LIKE :q
         ORDER BY d.documentName"
    );
    $stmt->execute([':q' => "%$q%"]);
    $docs = $stmt->fetchAll();
} else {
    $docs = $pdo->query(
        "SELECT d.documentId, d.documentName, d.description, c.categoryName
         FROM DOCUMENT d
         JOIN CATEGORY c ON d.categoryId = c.categoryId
         ORDER BY d.documentName"
    )->fetchAll();
}

$counts = $pdo->query(
    "SELECT categoryId, COUNT(*) AS n FROM DOCUMENT GROUP BY categoryId"
)->fetchAll(PDO::FETCH_KEY_PAIR);

$categories = $pdo->query(
    "SELECT categoryId, categoryName, description FROM CATEGORY ORDER BY categoryId"
)->fetchAll();

// SVG line icons for the 6 categories (as in the reference image)
$icons = [
1 => '<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="14" width="48" height="36" rx="4"/><circle cx="24" cy="30" r="7"/><path d="M14 44c2-6 6-9 10-9s8 3 10 9"/><path d="M40 26h10M40 34h10M40 42h7"/></svg>',
2 => '<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M10 30L32 12l22 18"/><path d="M16 28v22h32V28"/><path d="M27 50V38h10v12"/></svg>',
3 => '<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 40l4-14c1-3 3-5 6-5h20c3 0 5 2 6 5l4 14"/><rect x="8" y="40" width="48" height="10" rx="3"/><circle cx="20" cy="52" r="4"/><circle cx="44" cy="52" r="4"/><path d="M16 34h32"/></svg>',
4 => '<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 28l4-12h32l4 12"/><path d="M12 28c0 3 2 5 5 5s5-2 5-5c0 3 2 5 5 5s5-2 5-5c0 3 2 5 5 5s5-2 5-5c0 3 2 5 5 5s5-2 5-5"/><path d="M16 33v19h32V33"/><rect x="26" y="40" width="12" height="12"/></svg>',
5 => '<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M32 52S10 40 10 24c0-7 5-12 12-12 5 0 8 3 10 6 2-3 5-6 10-6 7 0 12 5 12 12 0 16-22 28-22 28z"/><path d="M16 32h8l3-6 5 12 3-6h9"/></svg>',
6 => '<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M8 26L32 14l24 12-24 12L8 26z"/><path d="M18 32v10c0 3 6 6 14 6s14-3 14-6V32"/><path d="M52 28v12"/></svg>',
];
?>

<main>

<!-- ============ HERO ============ -->
<section class="hero">
  <!-- faint monument line-art (left) -->
  <svg class="monuments" viewBox="0 0 480 260" fill="none" stroke="#1565c0" stroke-width="2" xmlns="http://www.w3.org/2000/svg">
    <!-- India Gate -->
    <path d="M60 240V120c0-40 30-70 70-70s70 30 70 70v120"/>
    <path d="M90 240V130c0-25 20-45 40-45s40 20 40 45v110"/>
    <path d="M50 240h160"/>
    <rect x="105" y="60" width="50" height="18" rx="2"/>
    <path d="M130 30v30"/>
    <!-- dome building -->
    <path d="M260 240v-80c0-30 20-50 50-50s50 20 50 50v80"/>
    <path d="M280 240v-70c0-20 15-35 30-35s30 15 30 35v70"/>
    <path d="M250 240h120"/>
    <path d="M310 90v-20"/>
    <circle cx="310" cy="64" r="6"/>
    <!-- minaret -->
    <path d="M410 240V100c0-8 4-14 10-14s10 6 10 14v140"/>
    <path d="M400 240h40"/>
    <path d="M415 86v-14"/>
    <circle cx="415" cy="66" r="5"/>
    <!-- small dome -->
    <path d="M440 240v-50c0-16 10-28 25-28s25 12 25 28v50"/>
    <path d="M430 240h70"/>
  </svg>

  <!-- tricolor swoosh (right) -->
  <svg class="tricolor" viewBox="0 0 420 340" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M420 20C320 40 240 100 200 180c-30 60-20 120 20 160H420V20z" fill="#ff9933" opacity="0.95"/>
    <path d="M420 80C340 100 270 150 235 220c-25 50-15 90 15 120h170V80z" fill="#ffffff" opacity="0.9"/>
    <path d="M420 140C360 160 305 200 275 255c-18 35-10 65 15 85h130V140z" fill="#138808" opacity="0.95"/>
    <circle cx="330" cy="200" r="26" stroke="#0b1f5c" stroke-width="2.5" fill="none" opacity="0.5"/>
    <circle cx="330" cy="200" r="6" fill="#0b1f5c" opacity="0.5"/>
    <g stroke="#0b1f5c" stroke-width="1.5" opacity="0.5">
      <path d="M330 174v52M304 200h52M312 182l36 36M348 182l-36 36"/>
    </g>
  </svg>

  <div class="hero-inner">
    <h1>Find. Understand. Apply.</h1>
    <p class="sub">Your trusted source for Government Document Information</p>

    <form class="searchbar" method="get" action="index.php">
      <span class="mag">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
      </span>
      <input type="text" name="q" value="<?= htmlspecialchars($q) ?>"
             placeholder="Search for documents, certificates, licenses and more...">
      <button type="submit">Search</button>
    </form>

    <p class="popular">
      <b>Popular Searches:</b>
      <a href="index.php?q=aadhaar">Aadhaar Card</a>
      <a href="index.php?q=pan">PAN Card</a>
      <a href="index.php?q=passport">Passport</a>
      <a href="index.php?q=driving">Driving License</a>
      <a href="index.php?q=certificate">Birth Certificate</a>
    </p>
  </div>
</section>

<!-- ============ CATEGORIES (as in image) ============ -->
<section id="categories">
  <div class="wrap">
    <div class="sec-title">
      <h2>Browse by Category</h2>
    </div>

    <div class="cat-grid">
      <?php foreach ($categories as $c): ?>
        <a class="cat-card" href="category.php?id=<?= (int)$c['categoryId'] ?>">
          <span class="icon"><?= $icons[(int)$c['categoryId']] ?? $icons[1] ?></span>
          <h3><?= htmlspecialchars($c['categoryName']) ?></h3>
          <p><?= htmlspecialchars($c['description']) ?></p>
          <span class="arrow">&rarr;</span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ TRUST BAR (as in image) ============ -->
<section style="padding-top:0;">
  <div class="wrap">
    <div class="trust">
      <div class="item">
        <span class="ic">
          <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M24 6l16 6v12c0 10-7 16-16 20C15 40 8 34 8 24V12l16-6z"/><path d="M17 24l5 5 9-10"/></svg>
        </span>
        <div>
          <h4>100% Official</h4>
          <p>Information from Government Sources</p>
        </div>
      </div>
      <div class="item">
        <span class="ic">
          <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><rect x="10" y="22" width="28" height="18" rx="3"/><path d="M16 22v-6a8 8 0 0116 0v6"/><circle cx="24" cy="31" r="2.5"/></svg>
        </span>
        <div>
          <h4>Secure &amp; Reliable</h4>
          <p>Accurate, Updated &amp; Secure Information</p>
        </div>
      </div>
      <div class="item">
        <span class="ic">
          <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="18" r="7"/><circle cx="34" cy="20" r="5"/><path d="M6 40c0-7 5-12 12-12s12 5 12 12"/><path d="M30 34c6 0 10 3 12 8"/></svg>
        </span>
        <div>
          <h4>Trusted by Millions</h4>
          <p>Helping citizens across India every day</p>
        </div>
      </div>
      <div class="item">
        <svg class="emblem-sm" viewBox="0 0 60 70" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="30" cy="22" r="13" stroke="#0b1f5c" stroke-width="2"/>
          <path d="M22 22c0-4 3-7 8-7s8 3 8 7" stroke="#0b1f5c" stroke-width="1.6"/>
          <circle cx="26" cy="20" r="1.4" fill="#0b1f5c"/>
          <circle cx="34" cy="20" r="1.4" fill="#0b1f5c"/>
          <path d="M14 36h32" stroke="#0b1f5c" stroke-width="2"/>
          <path d="M17 40h26" stroke="#0b1f5c" stroke-width="2"/>
          <path d="M20 44h20" stroke="#0b1f5c" stroke-width="2"/>
          <rect x="16" y="48" width="28" height="6" rx="1" stroke="#0b1f5c" stroke-width="2"/>
          <rect x="14" y="58" width="32" height="5" rx="1" stroke="#0b1f5c" stroke-width="2"/>
        </svg>
        <div style="flex:1;">
          <h4>A Government of India Initiative</h4>
          <p>Empowering citizens with easy access to official document information</p>
          <span class="tricolor-line"><i></i><i></i><i></i></span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ SEARCH RESULTS / ALL GUIDES ============ -->
<section id="guides" style="background:#f7f9fc; border-top:1px solid var(--line); border-bottom:1px solid var(--line);">
  <div class="wrap">
    <div class="sec-title">
      <h2><?= $q !== '' ? 'Search Results' : 'All Document Guides' ?></h2>
      <p><?= count($docs) ?> guide<?= count($docs) === 1 ? '' : 's' ?> available &mdash; open one for eligibility, proofs, steps and the official link.</p>
    </div>

    <?php if (empty($docs)): ?>
      <div class="empty">
        <span style="font-size:34px;">&#128269;</span>
        No guide found for "<b><?= htmlspecialchars($q) ?></b>".<br>
        Try <a href="index.php?q=aadhaar">Aadhaar Card</a>,
        <a href="index.php?q=passport">Passport</a> or
        <a href="index.php?q=driving">Driving License</a>.
      </div>
    <?php endif; ?>

    <?php foreach ($docs as $d): ?>
      <a class="doc" href="document.php?id=<?= (int)$d['documentId'] ?>">
        <div>
          <span class="tag"><?= htmlspecialchars($d['categoryName']) ?></span>
          <h3><?= htmlspecialchars($d['documentName']) ?></h3>
          <p><?= htmlspecialchars($d['description']) ?></p>
        </div>
        <span class="go">View Guide &rarr;</span>
      </a>
    <?php endforeach; ?>
  </div>
</section>


<!-- ============ 10 MODULES (PPT page 3) ============ -->
<section id="tools" style="background:#fff; border-top:1px solid var(--line);">
  <div class="wrap">
    <div class="sec-title">
      <h2>Project Modules</h2>
      <p>All 10 modules from our MCA mini project proposal &mdash; working in this site.</p>
    </div>
    <div class="module-strip">
      <a class="module-card" href="index.php">
        <span class="mi">01</span><h3>Home Page</h3>
        <p>Start here. Search and see all categories.</p>
        <span class="go">Open &rarr;</span>
      </a>
      <a class="module-card" href="index.php?q=passport">
        <span class="mi">02</span><h3>Search</h3>
        <p>Find a document by its name or a keyword.</p>
        <span class="go">Search &rarr;</span>
      </a>
      <a class="module-card" href="index.php#categories">
        <span class="mi">03</span><h3>Categories</h3>
        <p>Six clear groups of documents.</p>
        <span class="go">Browse &rarr;</span>
      </a>
      <a class="module-card" href="eligibility.php">
        <span class="mi">04</span><h3>Eligibility Checker</h3>
        <p>Check who can apply &mdash; answer simple questions.</p>
        <span class="go">Check &rarr;</span>
      </a>
      <a class="module-card" href="document.php?id=3">
        <span class="mi">05</span><h3>Checklist</h3>
        <p>See, print or save what you need to carry.</p>
        <span class="go">Open a guide &rarr;</span>
      </a>
      <a class="module-card" href="document.php?id=1">
        <span class="mi">06</span><h3>Application Guide</h3>
        <p>Steps, fees and official links for every document.</p>
        <span class="go">Read &rarr;</span>
      </a>
      <a class="module-card" href="register.php">
        <span class="mi">07</span><h3>User Account</h3>
        <p>Log in and save favourite guides.</p>
        <span class="go">Login &rarr;</span>
      </a>
      <a class="module-card" href="feedback.php">
        <span class="mi">08</span><h3>Feedback</h3>
        <p>Tell us if some information is old.</p>
        <span class="go">Send &rarr;</span>
      </a>
      <a class="module-card" href="admin/login.php">
        <span class="mi">09</span><h3>Admin Panel</h3>
        <p>Add, edit or remove information.</p>
        <span class="go">Admin &rarr;</span>
      </a>
      <a class="module-card" href="#flow" style="grid-column: span 2;">
        <span class="mi">10</span><h3>Database</h3>
        <p>MySQL keeps all the data safe &mdash; users, documents, feedback and favourites.</p>
        <span class="go">See system flow &rarr;</span>
      </a>
      <a class="module-card" href="index.php#about" style="grid-column: span 1;">
        <span class="mi">i</span><h3>About</h3>
        <p>Problem statement, literature survey and future scope.</p>
        <span class="go">Read &rarr;</span>
      </a>
    </div>
  </div>
</section>

<!-- ============ SYSTEM FLOW (PPT use case) ============ -->
<section id="flow" style="background:#f7f9fc; border-top:1px solid var(--line); border-bottom:1px solid var(--line);">
  <div class="wrap">
    <div class="sec-title">
      <h2>System Flow</h2>
      <p>Who uses DocuGuide and what each person can do (Use Case diagram).</p>
    </div>
    <div class="flow-grid">
      <div class="flow-col">
        <div class="head">Visitor <span style="font-weight:400; opacity:.7; font-size:13px;">(not logged in)</span></div>
        <ul>
          <li>Search a document by name or keyword</li>
          <li>Browse the six categories</li>
          <li>View proofs, FAQs and application steps</li>
          <li>Run the Eligibility Checker</li>
          <li>Open and print the Checklist</li>
          <li>Open the official government link</li>
        </ul>
        <div class="tail">Then &rarr; registers or applies on the official portal</div>
      </div>
      <div class="flow-col">
        <div class="head"><span style="font-size:18px;">U</span>&nbsp; Registered User <span style="font-weight:400; opacity:.7; font-size:13px;">(after login)</span></div>
        <ul>
          <li>Register / login to their account</li>
          <li>Everything a visitor can do</li>
          <li>Save favourite guides (starred)</li>
          <li>Remove favourites anytime</li>
          <li>Submit feedback when info is old</li>
          <li>See their own feedback status</li>
        </ul>
        <div class="tail">Data &rarr; stored in MySQL (USER, FAVOURITE, FEEDBACK)</div>
      </div>
      <div class="flow-col">
        <div class="head">Admin <span style="font-weight:400; opacity:.7; font-size:13px;">(admin login)</span></div>
        <ul>
          <li>Login with admin credentials</li>
          <li>View dashboard statistics</li>
          <li>Add, edit or delete documents</li>
          <li>Manage the six categories</li>
          <li>Review user feedback</li>
          <li>Update last-reviewed dates</li>
        </ul>
        <div class="tail">Controls &rarr; DOCUMENT, CATEGORY, FEEDBACK tables</div>
      </div>
    </div>
    <div class="attention" style="margin-top:28px; max-width:100%;">
      <span class="mega"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V10l7-6 7 6v11M9 21v-6h6v6"/></svg></span>
      <span><b>Official Portals</b> &mdash; DocuGuide only links out to uidai.gov.in, passportindia.gov.in,
        parivahan.gov.in and other government sites. We never replace them.</span>
    </div>
  </div>
</section>

<!-- ============ ATTENTION BANNER (as in image) ============ -->
<section id="attention" style="padding-top:36px; padding-bottom:20px;">
  <div class="wrap">
    <div class="attention">
      <span class="mega"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11v2a1 1 0 001 1h2l5 4V6L6 10H4a1 1 0 00-1 1z"/><path d="M15 8a5 5 0 010 8"/><path d="M18 5a9 9 0 010 14"/></svg></span>
      <span><b>Attention!</b> Stay alert against misinformation. Access only official government document information on DocuGuide.</span>
      <a href="#about">Know More</a>
    </div>
  </div>
</section>

<!-- ============ ABOUT ============ -->
<section id="about">
  <div class="wrap">
    <div class="sec-title">
      <h2>About DocuGuide</h2>
    </div>
    <div class="about-grid">
      <div class="panel">
        <h2>What we do</h2>
        <p>Government information is spread across many websites, often in difficult language.
           DocuGuide brings it together in simple words: <b>who can apply, which proofs are accepted,
           and how and where to apply</b> &mdash; always with a direct link to the official portal.</p>
        <div class="disclaimer">
          <b>Please note:</b> DocuGuide is only a guidance aid. It does not replace official
          government websites, and it never collects your documents or money.
          Fees and rules can change &mdash; every guide shows its source and last-checked date.
        </div>
      </div>
      <div class="panel">
        <h2>Project information</h2>
        <ul class="facts">
          <li><span class="k">Project</span><span class="v">DocuGuide &mdash; Smart Official Document Information Portal</span></li>
          <li><span class="k">Team</span><span class="v">Shifa Shaikh &amp; Sonali Surwade</span></li>
          <li><span class="k">Course</span><span class="v">MCA First Year, C Section</span></li>
          <li><span class="k">College</span><span class="v">ASM IBMR, Chinchwad</span></li>
          <li><span class="k">Year</span><span class="v">Academic Year 2026&ndash;27</span></li>
          <li><span class="k">Guides</span><span class="v">16 documents across 6 categories</span></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
