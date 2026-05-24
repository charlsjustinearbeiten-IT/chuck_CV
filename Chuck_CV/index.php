<?php
// ============================================================
//  PORTFOLIO CONFIG — Change these whenever you want!
// ============================================================
$config = [
    'sprite'    => 'assets/images/cv_sprite.png',   // swap your chibi art here
    'audio'     => 'assets/audio/cv_audio.mp3',      // swap your roar audio here
    'name'      => 'Charls Justine Ancheta',
    'title'     => 'IT Undergraduate · BSIT',
    'age'       => 24,
    'phone'     => '09850011634',
    'email'     => 'charlsjustinearbeiten@gmail.com',
    'tagline'   => 'Motivated BSIT undergrad. Triceratops enthusiast. Built for the digital age.',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title><?= htmlspecialchars($config['name']) ?> — Portfolio</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Nunito:wght@400;600;700;900&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css"/>
</head>
<body>

<!-- ══════════════════════════════════════════════
     ROAR OVERLAY
═══════════════════════════════════════════════ -->
<div id="roar-overlay" class="roar-overlay" aria-hidden="true">
  <div class="roar-inner">
    <div class="roar-text-wrap">
      <span class="roar-word r1">H</span>
      <span class="roar-word r2">E</span>
      <span class="roar-word r3">L</span>
      <span class="roar-word r4">L</span>
      <span class="roar-word r4.1">O</span>
      <span class="roar-word r5">!</span>
    </div>
    <p class="roar-sub">Aspiring IT Professional &amp; Virtual Assistant</p>
    <p class="roar-sub" style="margin-top:0.5rem; font-size:0.85em; opacity:0.7;">Organised · Tech-Savvy · Detail-Oriented</p>
    <div class="dino-tracks">
      <?php $icons = ['💻','📋','🌐','⚙️','📁','✉️','🖥️','🚀']; ?>
      <?php foreach($icons as $i => $icon): ?>
        <span class="track t<?=$i?>"><?=$icon?></span>
      <?php endforeach; ?>
    </div>
    <p class="roar-sub" style="margin-top:var(--space-md); font-size:0.7em; opacity:0.5;">Click anywhere to enter</p>
  </div>
</div>

<audio id="roar-audio" src="<?= htmlspecialchars($config['audio']) ?>" preload="auto"></audio>

<!-- ══════════════════════════════════════════════
     NAVIGATION
═══════════════════════════════════════════════ -->
<nav class="navbar" id="navbar">
  <a href="#hero" class="nav-brand">
    <span class="brand-dino">🦕</span>
    <span class="brand-text">CJA</span>
  </a>
  <button class="nav-burger" id="navBurger" aria-label="Menu">
    <span></span><span></span><span></span>
  </button>
  <ul class="nav-links" id="navLinks">
    <li><a href="#about" class="nav-link">About</a></li>
    <li><a href="#skills" class="nav-link">Skills</a></li>
    <li><a href="#experience" class="nav-link">Experience</a></li>
    <li><a href="#certifications" class="nav-link">Certs</a></li>
    <li><a href="#projects" class="nav-link">Projects</a></li>
    <li><a href="#workstyle" class="nav-link">Work Style</a></li>
    <li><a href="#contact" class="nav-link nav-cta">Contact</a></li>
  </ul>
</nav>

<!-- ══════════════════════════════════════════════
     HERO
═══════════════════════════════════════════════ -->
<section id="hero" class="hero">
  <div class="hero-bg-dinos" aria-hidden="true">
    <?php
    $emojis = ['🦕','🦖','🌿','🦕','🦴','🌿','🦖','🦕'];
    foreach($emojis as $i => $e):
    ?>
      <span class="bg-dino bd-<?=$i?>"><?=$e?></span>
    <?php endforeach; ?>
  </div>

  <div class="hero-inner">
    <div class="hero-text">
      <div class="hero-badge">
        <span class="badge-icon">🦕</span>
        <span>Spirit Animal: Triceratops</span>
      </div>
      <h1 class="hero-name">
        <?php
        $parts = explode(' ', $config['name']);
        foreach($parts as $p) echo '<span class="name-chunk">'.$p.'</span> ';
        ?>
      </h1>
      <p class="hero-title"><?= htmlspecialchars($config['title']) ?></p>
      <p class="hero-tagline"><?= htmlspecialchars($config['tagline']) ?></p>
      <div class="hero-btns">
        <a href="#contact" class="btn btn-primary">
          <span class="btn-roar">RAWR!</span> Let's Connect
        </a>
        <a href="#projects" class="btn btn-ghost">See My Work</a>
      </div>
    </div>
    <div class="hero-sprite-wrap">
      <div class="sprite-glow"></div>
      <img
        src="<?= htmlspecialchars($config['sprite']) ?>"
        alt="<?= htmlspecialchars($config['name']) ?> chibi"
        class="hero-sprite"
        id="heroSprite"
      />
      <div class="sprite-shadow"></div>
    </div>
  </div>

  <div class="hero-scroll-hint">
    <span class="scroll-text">scroll down</span>
    <div class="scroll-arrow"></div>
  </div>
</section>

<!-- ══════════════════════════════════════════════
     ABOUT
═══════════════════════════════════════════════ -->
<section id="about" class="section about-section">
  <div class="container">
    <div class="section-tag">🦕 WHO AM I</div>
    <h2 class="section-title">About Me</h2>
    <div class="about-grid">
      <div class="about-card glass-card reveal">
        <div class="about-avatar-mini">
          <img src="<?= htmlspecialchars($config['sprite']) ?>" alt="Chibi avatar"/>
        </div>
        <div class="about-bio">
          <p>
            Hey there! I'm <strong><?= htmlspecialchars($config['name']) ?></strong>,
            <?= $config['age'] ?> years old — a motivated BSIT undergraduate with experience in
            customer support, non-voice account handling, and digital operations.
          </p>
          <p>
            Skilled in communication, troubleshooting, problem-solving, and remote collaboration.
            Like my spirit animal the <em>Triceratops</em>, I charge forward with determination —
            three horns of dedication, adaptability, and passion for tech.
          </p>
        </div>
      </div>
      <div class="about-stats reveal">
        <?php
        $stats = [
          ['label'=>'Age',      'value'=>$config['age'],    'icon'=>'🎂'],
          ['label'=>'Years XP', 'value'=>'6+',              'icon'=>'💼'],
          ['label'=>'Certs',    'value'=>'10+',             'icon'=>'🏅'],
          ['label'=>'Remote',   'value'=>'100%',            'icon'=>'🌐'],
        ];
        foreach($stats as $s):
        ?>
          <div class="stat-chip haptic-btn" data-haptic>
            <span class="stat-icon"><?= $s['icon'] ?></span>
            <span class="stat-value"><?= $s['value'] ?></span>
            <span class="stat-label"><?= $s['label'] ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════
     SKILLS
═══════════════════════════════════════════════ -->
<section id="skills" class="section skills-section">
  <div class="container">
    <div class="section-tag">🦴 ABILITIES</div>
    <h2 class="section-title">Skills & Tools</h2>
    <div class="skills-grid">
      <?php
      $skillGroups = [
        [
          'group' => 'Technical',
          'icon'  => '💻',
          'skills'=> [
            ['name'=>'Networking (CCNA)',     'level'=>72],
            ['name'=>'SQL / Databases',       'level'=>65],
            ['name'=>'PHP / Web Dev',         'level'=>60],
            ['name'=>'Cybersecurity Basics',  'level'=>68],
            ['name'=>'AI & Automation Tools', 'level'=>70],
          ]
        ],
        [
          'group' => 'Customer Support',
          'icon'  => '🎧',
          'skills'=> [
            ['name'=>'Non-Voice Support',     'level'=>90],
            ['name'=>'Written Communication', 'level'=>88],
            ['name'=>'Client Handling',       'level'=>85],
            ['name'=>'Ticket/Case Mgmt',      'level'=>82],
            ['name'=>'Quality Adherence',     'level'=>80],
          ]
        ],
        [
          'group' => 'Soft Skills',
          'icon'  => '🧠',
          'skills'=> [
            ['name'=>'Problem-Solving',       'level'=>87],
            ['name'=>'Time Management',       'level'=>85],
            ['name'=>'Remote Collaboration',  'level'=>88],
            ['name'=>'Attention to Detail',   'level'=>83],
            ['name'=>'Adaptability',          'level'=>90],
          ]
        ],
      ];
      foreach($skillGroups as $group):
      ?>
        <div class="skill-card glass-card reveal" data-haptic>
          <div class="skill-card-header">
            <span class="skill-icon"><?= $group['icon'] ?></span>
            <h3><?= $group['group'] ?></h3>
          </div>
          <?php foreach($group['skills'] as $s): ?>
            <div class="skill-row">
              <span class="skill-name"><?= $s['name'] ?></span>
              <div class="skill-bar-bg">
                <div class="skill-bar-fill" data-level="<?= $s['level'] ?>" style="width:0%">
                  <span class="skill-pct"><?= $s['level'] ?>%</span>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════
     EXPERIENCE
═══════════════════════════════════════════════ -->
<section id="experience" class="section exp-section">
  <div class="container">
    <div class="section-tag">🌿 JOURNEY</div>
    <h2 class="section-title">Experience</h2>
    <div class="timeline">
      <?php
      $experiences = [
        [
          'role'    => 'Non-Voice Account Support Associate',
          'company' => 'Company (Certified)',
          'period'  => 'July 17, 2025 – January 30, 2026',
          'type'    => 'work',
          'icon'    => '🎧',
          'points'  => [
            'Provided non-voice support through written communication channels, handling customer requests, inquiries, and documentation.',
            'Processed information accurately while adhering to established guidelines, workflows, and quality standards.',
            'Demonstrated strong written communication, time management, and attention to detail in a fast-paced environment.',
            'Collaborated with internal teams to resolve issues efficiently and ensure consistent service quality.',
          ],
        ],
        [
          'role'    => 'Freelance Digital Sales & Client Support',
          'company' => 'Freelance / Remote',
          'period'  => 'January 2019 – Present',
          'type'    => 'freelance',
          'icon'    => '🛒',
          'points'  => [
            'Managed online transactions and digital asset sales through social platforms and online marketplaces.',
            'Handled customer inquiries, responded professionally to questions and concerns, and engaged in negotiations to close sales.',
            'Negotiated terms, processed orders, and ensured accurate and timely delivery of digital products.',
            'Built transferable skills in communication, organization, problem-solving, and independent work management.',
          ],
        ],
      ];
      foreach($experiences as $i => $exp):
      ?>
        <div class="timeline-item reveal" data-side="<?= $i%2==0?'left':'right' ?>">
          <div class="timeline-dot haptic-btn" data-haptic>
            <span><?= $exp['icon'] ?></span>
          </div>
          <div class="timeline-card glass-card">
            <div class="tl-header">
              <h3 class="tl-role"><?= htmlspecialchars($exp['role']) ?></h3>
              <span class="tl-badge tl-badge--<?= $exp['type'] ?>"><?= $exp['type'] ?></span>
            </div>
            <p class="tl-company"><?= htmlspecialchars($exp['company']) ?></p>
            <p class="tl-period">📅 <?= htmlspecialchars($exp['period']) ?></p>
            <ul class="tl-points">
              <?php foreach($exp['points'] as $pt): ?>
                <li><?= htmlspecialchars($pt) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════
     CERTIFICATIONS
═══════════════════════════════════════════════ -->
<section id="certifications" class="section certs-section">
  <div class="container">
    <div class="section-tag">🏅 ACHIEVEMENTS</div>
    <h2 class="section-title">Certifications & Seminars</h2>
    <div class="certs-grid">
      <?php
      $certs = [
        ['name'=>'Non-Voice Account Support Associate',                   'year'=>'2025–2026', 'icon'=>'🎧', 'highlight'=>true],
        ['name'=>'CCNAv7: Introduction to Networks',                      'year'=>'2025',      'icon'=>'🌐'],
        ['name'=>'Future-Proofing Your Career: Skills for the Digital Age','year'=>'2025',     'icon'=>'🚀'],
        ['name'=>'Empowering I.T Students Through Research (10th PPres)', 'year'=>'2024',      'icon'=>'🔬'],
        ['name'=>'Career Development Seminar: Defining & Achieving Goals','year'=>'2024',      'icon'=>'🎯'],
        ['name'=>'AI Marketing & Sentence Computer / PHP & OpenAI GPT-3', 'year'=>'2023',      'icon'=>'🤖'],
        ['name'=>'Introduction to SQL',                                   'year'=>'2023',      'icon'=>'🗄️'],
        ['name'=>'Cybersecurity and Work Etiquettes',                     'year'=>'2022',      'icon'=>'🔐'],
        ['name'=>'TECH-TALKS: INNOVATE – Setting for the Future!',        'year'=>'2022',      'icon'=>'💡'],
        ['name'=>'Networking 101',                                        'year'=>'2022',      'icon'=>'📡'],
      ];
      foreach($certs as $c):
      ?>
        <div class="cert-card glass-card reveal haptic-btn" data-haptic <?= !empty($c['highlight']) ? 'data-highlight' : '' ?>>
          <span class="cert-icon"><?= $c['icon'] ?></span>
          <div class="cert-info">
            <p class="cert-name"><?= htmlspecialchars($c['name']) ?></p>
            <span class="cert-year"><?= $c['year'] ?></span>
          </div>
          <?php if(!empty($c['highlight'])): ?>
            <span class="cert-star">⭐</span>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════
     PROJECTS
═══════════════════════════════════════════════ -->
<section id="projects" class="section projects-section">
  <div class="container">
    <div class="section-tag">🦖 BUILDS</div>
    <h2 class="section-title">Projects</h2>
    <div class="projects-grid">
      <?php
      $projects = [
        [
          'title'  => 'Digital Asset Marketplace',
          'desc'   => 'Built and managed an end-to-end digital sales operation across multiple platforms. Handled transactions, customer support, and order fulfilment remotely.',
          'tags'   => ['E-Commerce','Client Support','Operations'],
          'icon'   => '🛒',
          'status' => 'Live',
        ],
        [
          'title'  => 'Personal Portfolio Website',
          'desc'   => 'This very site! Designed and developed a Triceratops-themed responsive portfolio using Vanilla PHP with zero framework dependencies.',
          'tags'   => ['PHP','CSS3','Responsive'],
          'icon'   => '🌐',
          'status' => 'Live',
        ],
        [
          'title'  => 'Network Topology Design',
          'desc'   => 'Academic project designing and configuring a small enterprise network using Cisco Packet Tracer as part of CCNAv7 coursework.',
          'tags'   => ['Networking','CCNA','Packet Tracer'],
          'icon'   => '📡',
          'status' => 'Academic',
        ],
        [
          'title'  => 'SQL Data Management System',
          'desc'   => 'Designed relational database schemas and wrote queries for a student record management system as part of database coursework.',
          'tags'   => ['SQL','Database','Backend'],
          'icon'   => '🗄️',
          'status' => 'Academic',
        ],
      ];
      foreach($projects as $p):
      ?>
        <div class="project-card glass-card reveal haptic-btn" data-haptic>
          <div class="project-icon"><?= $p['icon'] ?></div>
          <span class="project-status status-<?= strtolower($p['status']) ?>"><?= $p['status'] ?></span>
          <h3 class="project-title"><?= htmlspecialchars($p['title']) ?></h3>
          <p class="project-desc"><?= htmlspecialchars($p['desc']) ?></p>
          <div class="project-tags">
            <?php foreach($p['tags'] as $t): ?>
              <span class="tag"><?= htmlspecialchars($t) ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════
     WORK STYLE / CONDITIONS
═══════════════════════════════════════════════ -->
<section id="workstyle" class="section work-section">
  <div class="container">
    <div class="section-tag">⚡ CONDITIONS</div>
    <h2 class="section-title">Working Conditions</h2>
    <div class="work-grid">
      <?php
      $workItems = [
        [
          'icon' => '📶',
          'title'=> 'Fast Internet',
          'desc' => 'Stable, high-speed internet connection ensuring lag-free communication and file transfers.',
          'badge'=> 'Available',
        ],
        [
          'icon' => '🌙',
          'title'=> 'Any Time of Day',
          'desc' => 'Available to work across any timezone — morning, afternoon, evening, or graveyard shift.',
          'badge'=> 'Flexible',
        ],
        [
          'icon' => '🏠',
          'title'=> 'Remote Ready',
          'desc' => 'Fully equipped for 100% remote work with a dedicated workspace and the right tools.',
          'badge'=> 'Remote',
        ],
        [
          'icon' => '💬',
          'title'=> 'Non-Voice Preferred',
          'desc' => 'Specialises in text-based communication: chat, email, ticketing, documentation.',
          'badge'=> 'Skilled',
        ],
        [
          'icon' => '⏱️',
          'title'=> 'Deadline-Driven',
          'desc' => 'Strong time management; consistently meets deadlines even in high-volume environments.',
          'badge'=> 'Reliable',
        ],
        [
          'icon' => '🤝',
          'title'=> 'Team & Solo',
          'desc' => 'Equally comfortable working independently or within cross-functional remote teams.',
          'badge'=> 'Adaptable',
        ],
      ];
      foreach($workItems as $w):
      ?>
        <div class="work-card glass-card reveal haptic-btn" data-haptic>
          <span class="work-icon"><?= $w['icon'] ?></span>
          <span class="work-badge"><?= $w['badge'] ?></span>
          <h3 class="work-title"><?= htmlspecialchars($w['title']) ?></h3>
          <p class="work-desc"><?= htmlspecialchars($w['desc']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════
     CONTACT
═══════════════════════════════════════════════ -->
<section id="contact" class="section">
  <div class="container">

    <div class="section-tag reveal">📡 REACH ME</div>
    <h2 class="section-title reveal">Let's Connect</h2>

    <!-- ── TWO-COLUMN LAYOUT ── -->
    <div class="contact-layout">

      <!-- LEFT: quick-reach cards -->
      <div class="contact-left reveal">
        <div class="contact-dino" aria-hidden="true">
          <img src="<?= htmlspecialchars($config['sprite']) ?>" alt="" class="contact-sprite"/>
          <div class="speech-bubble">RAWR! Let's talk! 🦕</div>
        </div>

        <div class="qc-stack">
          <a href="tel:<?= htmlspecialchars($config['phone']) ?>"
             class="qc-card haptic-btn" data-haptic>
            <span class="qc-icon">📱</span>
            <div class="qc-body">
              <span class="qc-label">Phone · Viber · WhatsApp</span>
              <span class="qc-value"><?= htmlspecialchars($config['phone']) ?></span>
            </div>
            <span class="qc-arrow">→</span>
          </a>
          <a href="mailto:<?= htmlspecialchars($config['email']) ?>"
             class="qc-card haptic-btn" data-haptic>
            <span class="qc-icon">📧</span>
            <div class="qc-body">
              <span class="qc-label">Email</span>
              <span class="qc-value"><?= htmlspecialchars($config['email']) ?></span>
            </div>
            <span class="qc-arrow">→</span>
          </a>
          <div class="qc-card qc-card--static">
            <span class="qc-icon">📍</span>
            <div class="qc-body">
              <span class="qc-label">Location</span>
              <span class="qc-value">Philippines · Remote-First</span>
            </div>
            <span class="qc-badge">Open to work</span>
          </div>
        </div>
      </div>

      <!-- RIGHT: enquiry form -->
      <div class="contact-right reveal">

        <!-- Feedback screen (shown after submit) -->
        <div class="cf-feedback" id="formFeedback" aria-live="polite" hidden>
          <span class="cf-fb-icon" id="fbIcon">🦕</span>
          <p class="cf-fb-msg"  id="fbMsg"></p>
          <button class="btn btn-ghost cf-fb-reset" id="fbReset" type="button">
            ← Send another message
          </button>
        </div>

        <!-- Form body -->
        <div id="formBody">
          <div class="cf-head">
            <h3 class="cf-title">Drop me a message</h3>
            <p class="cf-sub">I reply within 24 hours 🦕</p>
          </div>

          <form id="contactForm" novalidate autocomplete="off">
            <!-- Honeypot -->
            <div class="hp-field" aria-hidden="true">
              <input type="text" name="website" tabindex="-1" autocomplete="off"/>
            </div>

            <!-- Name + Email -->
            <div class="cf-row">
              <div class="cf-field" id="field-name">
                <label for="cf-name" class="cf-label">Name <span class="cf-req">*</span></label>
                <div class="cf-input-wrap">
                  <input type="text"  id="cf-name"  name="name"
                    class="cf-input" placeholder="Juan dela Cruz"
                    maxlength="100" required autocomplete="name"/>
                  <span class="cf-check" aria-hidden="true">✓</span>
                </div>
                <span class="cf-err" id="err-name" role="alert"></span>
              </div>
              <div class="cf-field" id="field-email">
                <label for="cf-email" class="cf-label">Email <span class="cf-req">*</span></label>
                <div class="cf-input-wrap">
                  <input type="email" id="cf-email" name="email"
                    class="cf-input" placeholder="you@email.com"
                    maxlength="200" required autocomplete="email"/>
                  <span class="cf-check" aria-hidden="true">✓</span>
                </div>
                <span class="cf-err" id="err-email" role="alert"></span>
              </div>
            </div>

            <!-- Subject -->
            <div class="cf-field" id="field-subject">
              <label for="cf-subject" class="cf-label">Subject <span class="cf-req">*</span></label>
              <div class="cf-input-wrap">
                <input type="text" id="cf-subject" name="subject"
                  class="cf-input" placeholder="Job opportunity · Project · Collaboration"
                  maxlength="150" required/>
                <span class="cf-check" aria-hidden="true">✓</span>
              </div>
              <span class="cf-err" id="err-subject" role="alert"></span>
            </div>

            <!-- Message -->
            <div class="cf-field" id="field-message">
              <label for="cf-message" class="cf-label">
                Message <span class="cf-req">*</span>
                <span class="cf-counter" id="charCount">0 / 2000</span>
              </label>
              <div class="cf-input-wrap">
                <textarea id="cf-message" name="message"
                  class="cf-input cf-textarea"
                  placeholder="Tell me what's on your mind…"
                  maxlength="2000" rows="4" required></textarea>
              </div>
              <span class="cf-err" id="err-message" role="alert"></span>
            </div>

            <!-- Submit row -->
            <div class="cf-submit-row">
              <p class="cf-privacy">🔒 Used only to reply. No spam.</p>
              <button type="submit" class="btn btn-primary cf-submit haptic-btn"
                id="submitBtn" data-haptic>
                <span class="cs-idle">Send Message <span class="cs-dino">🦕</span></span>
                <span class="cs-busy" hidden>
                  <span class="cf-spinner"></span> Sending…
                </span>
              </button>
            </div>
          </form>
        </div><!-- /formBody -->

      </div><!-- /contact-right -->
    </div><!-- /contact-layout -->
  </div>
</section>

<!-- ══════════════════════════════════════════════
     FOOTER
═══════════════════════════════════════════════ -->
<footer class="footer">
  <div class="footer-tracks" aria-hidden="true">
    <?php for($i=0;$i<12;$i++) echo '<span class="ft-'.$i.'">🦶</span>'; ?>
  </div>
  <p class="footer-text">
    &copy; <?= date('Y') ?> <?= htmlspecialchars($config['name']) ?> ·
    Crafted with ☕ &amp; 🦕 in the Philippines
  </p>
  <p class="footer-roar">RAWR!</p>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>