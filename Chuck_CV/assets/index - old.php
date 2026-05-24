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
    <div class="trex-stamp">
      <svg class="trex-svg" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
        <!-- Triceratops silhouette -->
        <g fill="#e8d44d" stroke="#1a0a00" stroke-width="3">
          <!-- body -->
          <ellipse cx="115" cy="130" rx="65" ry="45"/>
          <!-- neck -->
          <ellipse cx="65" cy="105" rx="28" ry="30" transform="rotate(-20 65 105)"/>
          <!-- head -->
          <ellipse cx="35" cy="82" rx="32" ry="26" transform="rotate(-10 35 82)"/>
          <!-- frill -->
          <ellipse cx="52" cy="65" rx="26" ry="18" fill="#c0392b" stroke="#1a0a00"/>
          <!-- horn 1 (nose) -->
          <polygon points="8,82 -8,70 12,65" fill="#f5f0e8"/>
          <!-- horn 2 (left brow) -->
          <polygon points="22,58 10,38 32,48" fill="#f5f0e8"/>
          <!-- horn 3 (right brow) -->
          <polygon points="44,54 36,32 54,44" fill="#f5f0e8"/>
          <!-- eye -->
          <circle cx="28" cy="80" r="5" fill="#1a0a00"/>
          <circle cx="26" cy="78" r="2" fill="white"/>
          <!-- legs -->
          <rect x="80" y="165" width="18" height="30" rx="6"/>
          <rect x="110" y="168" width="18" height="28" rx="6"/>
          <rect x="140" y="165" width="18" height="30" rx="6"/>
          <rect x="58" y="148" width="18" height="26" rx="6"/>
          <!-- tail -->
          <path d="M178,125 Q210,115 218,100 Q220,88 208,90" fill="#e8d44d" stroke="#1a0a00"/>
        </g>
      </svg>
    </div>
    <div class="roar-text-wrap">
      <span class="roar-word r1">R</span>
      <span class="roar-word r2">O</span>
      <span class="roar-word r3">A</span>
      <span class="roar-word r4">R</span>
      <span class="roar-word r5">!</span>
    </div>
    <p class="roar-sub">Click anywhere to enter</p>
    <div class="dino-tracks">
      <?php for($i=0;$i<8;$i++): ?>
        <span class="track t<?=$i?>">🦶</span>
      <?php endfor; ?>
    </div>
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
<section id="contact" class="section contact-section">
  <div class="container">
    <div class="section-tag">📡 REACH ME</div>
    <h2 class="section-title">Let's Connect</h2>

    <!-- Quick contact cards (existing) -->
    <div class="contact-wrap">
      <div class="contact-dino" aria-hidden="true">
        <img src="<?= htmlspecialchars($config['sprite']) ?>" alt="" class="contact-sprite"/>
        <div class="speech-bubble">RAWR! Let's talk! 🦕</div>
      </div>
      <div class="contact-cards">
        <a href="tel:<?= htmlspecialchars($config['phone']) ?>"
           class="contact-card glass-card haptic-btn reveal" data-haptic>
          <span class="contact-icon">📱</span>
          <div>
            <p class="contact-label">Phone / Viber / WhatsApp</p>
            <p class="contact-value"><?= htmlspecialchars($config['phone']) ?></p>
          </div>
        </a>
        <a href="mailto:<?= htmlspecialchars($config['email']) ?>"
           class="contact-card glass-card haptic-btn reveal" data-haptic>
          <span class="contact-icon">📧</span>
          <div>
            <p class="contact-label">Email</p>
            <p class="contact-value"><?= htmlspecialchars($config['email']) ?></p>
          </div>
        </a>
        <div class="contact-card glass-card haptic-btn reveal" data-haptic>
          <span class="contact-icon">📍</span>
          <div>
            <p class="contact-label">Location</p>
            <p class="contact-value">Philippines (Remote-First)</p>
          </div>
        </div>
      </div>
    </div>

    <!-- ── ENQUIRY FORM ─────────────────────────────── -->
    <div class="form-divider reveal">
      <span class="form-divider-icon">🦕</span>
      <span class="form-divider-text">Or leave me a message and I'll roar back</span>
      <span class="form-divider-icon">🦕</span>
    </div>

    <div class="enquiry-wrap glass-card reveal" id="enquiryWrap">

      <!-- Success / Error state -->
      <div class="form-feedback" id="formFeedback" aria-live="polite" hidden>
        <div class="fb-inner">
          <span class="fb-icon" id="fbIcon">🦕</span>
          <p class="fb-msg" id="fbMsg"></p>
          <button class="btn btn-ghost fb-reset" id="fbReset" type="button">Send another</button>
        </div>
      </div>

      <!-- The form -->
      <div id="formBody">
        <div class="form-header">
          <h3 class="form-title">Send an Enquiry</h3>
          <p class="form-subtitle">I'll reply to your email within 24 hours.</p>
        </div>

        <form id="contactForm" novalidate autocomplete="off">
          <!-- Honeypot — hidden from humans, bots fill it -->
          <div class="hp-field" aria-hidden="true">
            <input type="text" name="website" tabindex="-1" autocomplete="off"/>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="cf-name" class="form-label">
                <span class="lbl-icon">👤</span> Your Name <span class="req">*</span>
              </label>
              <input
                type="text"
                id="cf-name"
                name="name"
                class="form-input"
                placeholder="e.g. Juan dela Cruz"
                maxlength="100"
                required
              />
              <span class="form-error" id="err-name"></span>
            </div>
            <div class="form-group">
              <label for="cf-email" class="form-label">
                <span class="lbl-icon">📧</span> Email Address <span class="req">*</span>
              </label>
              <input
                type="email"
                id="cf-email"
                name="email"
                class="form-input"
                placeholder="you@example.com"
                maxlength="200"
                required
              />
              <span class="form-error" id="err-email"></span>
            </div>
          </div>

          <div class="form-group">
            <label for="cf-subject" class="form-label">
              <span class="lbl-icon">📝</span> Subject <span class="req">*</span>
            </label>
            <input
              type="text"
              id="cf-subject"
              name="subject"
              class="form-input"
              placeholder="e.g. Job opportunity / Project collaboration"
              maxlength="150"
              required
            />
            <span class="form-error" id="err-subject"></span>
          </div>

          <div class="form-group">
            <label for="cf-message" class="form-label">
              <span class="lbl-icon">💬</span> Message <span class="req">*</span>
            </label>
            <textarea
              id="cf-message"
              name="message"
              class="form-input form-textarea"
              placeholder="Tell me what you have in mind..."
              maxlength="2000"
              rows="5"
              required
            ></textarea>
            <div class="char-counter"><span id="charCount">0</span> / 2000</div>
            <span class="form-error" id="err-message"></span>
          </div>

          <div class="form-footer">
            <p class="form-note">🔒 Your info is only used to reply to you. No spam, ever.</p>
            <button type="submit" class="btn btn-primary form-submit" id="submitBtn">
              <span class="submit-text">
                <span class="submit-icon">🦕</span> Send Message
              </span>
              <span class="submit-loading" hidden>
                <span class="spinner"></span> Sending…
              </span>
            </button>
          </div>
        </form>
      </div>

    </div><!-- /enquiry-wrap -->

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