<?php
require_once __DIR__ . '/config.php';

date_default_timezone_set('Asia/Dhaka');

function h($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

// ==========================================
// WEBSITE SETTINGS
// ==========================================

$settings = [];

try {
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");

    foreach ($stmt as $row) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
} catch (Throwable $e) {
    error_log('Settings error: ' . $e->getMessage());
}

$get = fn($key, $default = '') => $settings[$key] ?? $default;

$siteName = $get('site_name', 'MD Rakib Hasan');
$pageTitle = $get('site_title', 'Personal Portfolio');

$profile = trim($get('profile_image', 'css/image/me.jpeg'));
$cv = trim($get('cv_file', ''));

// Normalize profile image path
if ($profile === '') {
    $profile = '/css/image/me.jpeg';
} elseif (!preg_match('/^https?:\/\//i', $profile)) {
    $profile = '/' . ltrim($profile, '/');
}

$success = '';
$error = '';

// ==========================================
// CSRF PROTECTION
// ==========================================

if (empty($_SESSION['contact_token'])) {
    $_SESSION['contact_token'] = bin2hex(random_bytes(32));
}

// ==========================================
// CONTACT FORM
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {

    $token = $_POST['contact_token'] ?? '';

    if (!hash_equals($_SESSION['contact_token'] ?? '', $token)) {
        $error = 'Security verification failed.';
    } else {

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if (
            $name !== '' &&
            strlen($name) <= 150 &&
            filter_var($email, FILTER_VALIDATE_EMAIL) &&
            strlen($email) <= 190 &&
            strlen($subject) <= 255 &&
            $message !== ''
        ) {
            try {
                $stmt = $pdo->prepare(
                    "INSERT INTO messages (name, email, subject, message)
                     VALUES (?, ?, ?, ?)"
                );

                $stmt->execute([
                    $name,
                    $email,
                    $subject,
                    $message
                ]);

                $success = 'Your message has been sent successfully.';
                $_SESSION['contact_token'] = bin2hex(random_bytes(32));

            } catch (Throwable $e) {
                error_log('Contact form error: ' . $e->getMessage());
                $error = 'Message could not be sent. Please try again.';
            }

        } else {
            $error = 'Please complete all required fields correctly.';
        }
    }
}

// ==========================================
// EDUCATION
// ==========================================

$education = [
    ['2022', 'SSC — Science', 'Burail Model School & College, Fulchari, Gaibandha', 'GPA 4.67'],
    ['2024', 'HSC — Arts', 'Burail Model School & College, Fulchari, Gaibandha', 'GPA 4.33'],
    ['2024–Present', 'BA Honours — Philosophy', 'Gaibandha Govt. College, Gaibandha', 'Running · Session 2024–2025']
];

// ==========================================
// EXPERIENCE
// ==========================================

$experience = [
    ['01', 'Global Tec IT', 'Data & Communication Executive', 'January – July 2026'],
    ['02', 'LeatherSonic', 'Data Entry / Online Support', 'June – December 2023'],
    ['03', 'HELLO BIZ IT', 'Founder & Owner', 'My Own Business · July 2026 – Present']
];

// ==========================================
// COMMUNITY
// ==========================================

$social = [
    ['Nab Jagoron Pathagar', 'Founder & Secretary', 'Community Involvement', 'https://www.facebook.com/profile.php?id=61566974794675', '✦'],
    ["Blood Donors' In Gaibandha (BDG)", 'Volunteer & Member', 'Community Involvement', 'https://www.facebook.com/bdgaibandha.org', '✚'],
    ['Fulchari Youth Organization', 'Organizational Secretary', 'Community Involvement', '', '◎']
];

// ==========================================
// PROJECTS
// ==========================================

$projects = [
    ['PROJECT 02', 'Own Project', 'Leather Store BD', 'E-commerce & Business Website', 'https://leather-store-bd-orpin.vercel.app/'],
    ['PROJECT 03', 'Media Project', 'Hello Biz IT', 'Business & Digital Services Website', 'https://hello-biz-it.vercel.app/'],
    ['PROJECT 04', 'Community Project', "Blood Donors' In Gaibandha (BDG)", 'Blood Donation Community Platform', 'https://www.bdgaibandha.org/']
];

// ==========================================
// SKILLS
// ==========================================

$skills = [
    ['MaxBounty Affiliate Marketing', 'Affiliate campaign research, tracking and optimization.'],
    ['CPA Marketing', 'Campaign promotion, audience targeting and performance analysis.'],
    ['Web Development', 'Building responsive websites and practical web solutions.'],
    ['PHP & MySQL', 'Server-side development, database design and CRUD operations.'],
    ['HTML, CSS & JavaScript', 'Creating responsive layouts and interactive interfaces.'],
    ['Lead Generation', 'Finding, researching and organizing relevant business leads.'],
    ['Data Entry & Processing', 'Accurate data collection, entry, cleaning and organization.'],
    ['Microsoft Office', 'Working with Word, Excel, PowerPoint and office documents.'],
    ['Digital Marketing', 'Online promotion, campaign support and digital growth activities.'],
    ['Customer Support', 'Clear communication and online customer assistance.']
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta name="description" content="MD Rakib Hasan — Web Developer, Digital Marketer and community volunteer.">
<meta name="theme-color" content="#080d17">

<title><?= h($siteName) ?> | <?= h($pageTitle) ?></title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="/style.css?v=8">

</head>

<body>

<!-- HEADER -->

<header class="header">

    <a class="brand" href="#home">RAKIB<span>.</span></a>

    <button class="menu-toggle" aria-label="Open menu" aria-expanded="false">
        ☰
    </button>

    <nav class="nav">
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#experience">Experience</a>
        <a href="#community">Community</a>
        <a href="#expertise">Expertise</a>
        <a href="#projects">Projects</a>
        <a href="#skills">Skills</a>
        <a href="#contact" class="nav-cta">Contact</a>
    </nav>

</header>

<main>

<!-- HERO -->

<section class="hero section" id="home">

    <div class="hero-copy">

        <p class="eyebrow">
            <span class="pulse"></span>
            AVAILABLE FOR OPPORTUNITIES
        </p>

        <h1>MD Rakib <span>Hasan</span></h1>

        <h2>Web Developer <i>·</i> CPA Affiliate Marketer</h2>

        <p class="lead">
            I work across web development, digital marketing, data operations
            and community initiatives. I enjoy turning ideas into practical
            digital solutions.
        </p>

        <div class="chips">
            <span>Web Development</span>
            <span>Digital Marketing</span>
            <span>Lead Generation</span>
        </div>

        <div class="hero-actions">

            <a class="btn primary" href="#projects">
                View My Projects ↗
            </a>

            <?php if ($cv): ?>
                <a class="btn secondary" href="<?= h($cv) ?>" target="_blank" rel="noopener">
                    Download My CV ↓
                </a>
            <?php else: ?>
                <a class="btn secondary" href="#contact">
                    Contact Me
                </a>
            <?php endif; ?>

        </div>

        <div class="hero-social">
            <a href="https://www.facebook.com/mdrakibhasan7580" target="_blank" rel="noopener">Facebook ↗</a>
            <a href="https://www.instagram.com/md_rakib_hasan_80" target="_blank" rel="noopener">Instagram ↗</a>
            <a href="mailto:jrrakibhasan800@gmail.com">Email ↗</a>
        </div>

    </div>

    <!-- PROFILE IMAGE -->

    <div class="hero-visual">

        <div class="photo-frame">

            <img
                src="<?= h($profile) ?>"
                alt="MD Rakib Hasan"
                class="profile-image"
                loading="eager"
                onerror="this.onerror=null;this.src='/css/image/me.jpeg';"
            >

        </div>

        <div class="float-card">
            <b>✦</b>
            <span>Learn · Build · Contribute</span>
        </div>

        <div class="orbit orbit-one"></div>
        <div class="orbit orbit-two"></div>

    </div>

</section>

<!-- ABOUT -->

<section class="section" id="about">

    <div class="section-head">
        <p class="eyebrow">GET TO KNOW ME</p>
        <h2>About <span>Me</span></h2>
        <p>A little about my education, learning journey and professional interests.</p>
    </div>

    <div class="about-grid">

        <article class="panel about-text">

            <h3>Personal Introduction</h3>

            <p>
                I am MD Rakib Hasan, an undergraduate student of Philosophy
                with practical interests in web development, digital marketing,
                data operations and community work. I focus on learning through
                hands-on projects and contributing to meaningful initiatives.
            </p>

            <h3>Career Objective</h3>

            <p>
                To grow as a skilled digital professional, build useful
                technology-driven services and create positive impact through
                collaborative community initiatives.
            </p>

        </article>

        <article class="panel">

            <h3>Educational Background</h3>

            <div class="timeline">

                <?php foreach ($education as $item): ?>

                    <div class="timeline-item">

                        <span class="date"><?= h($item[0]) ?></span>

                        <div>
                            <h4><?= h($item[1]) ?></h4>
                            <p><?= h($item[2]) ?></p>
                            <small><?= h($item[3]) ?></small>
                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </article>

    </div>

    <article class="panel training">

        <div class="training-icon">⌁</div>

        <div>
            <p class="eyebrow">TRAINING & LEARNING</p>
            <h3>Computer Learning and Networking</h3>
            <p>Department of Youth Development · 1.5 Months · 2026</p>
            <small>Fulchari, Gaibandha</small>
        </div>

    </article>

</section>

<!-- EXPERIENCE -->

<section class="section" id="experience">

    <div class="section-head">
        <p class="eyebrow">MY CAREER</p>
        <h2>Work <span>Experience</span></h2>
        <p>My professional and business experience.</p>
    </div>

    <div class="experience-grid">

        <?php foreach ($experience as $item): ?>

            <article class="experience-card">

                <span class="number"><?= h($item[0]) ?></span>

                <div>
                    <h3><?= h($item[1]) ?></h3>
                    <p><?= h($item[2]) ?></p>
                    <small><?= h($item[3]) ?></small>
                </div>

                <span class="arrow">↗</span>

            </article>

        <?php endforeach; ?>

    </div>

</section>

<!-- COMMUNITY -->

<section class="section" id="community">

    <div class="section-head">
        <p class="eyebrow">BEYOND PROFESSIONAL WORK</p>
        <h2>Social Work & <span>Community Involvement</span></h2>
        <p>My involvement in community development and social initiatives.</p>
    </div>

    <div class="community-grid">

        <?php foreach ($social as $item): ?>

            <article class="community-card">

                <div class="org-icon"><?= h($item[4]) ?></div>

                <div>
                    <h3><?= h($item[0]) ?></h3>
                    <p><?= h($item[1]) ?></p>
                    <small><?= h($item[2]) ?></small>

                    <?php if ($item[3]): ?>
                        <a class="text-link" href="<?= h($item[3]) ?>" target="_blank" rel="noopener">
                            Visit Facebook Page ↗
                        </a>
                    <?php endif; ?>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

</section>

<!-- EXPERTISE -->

<section class="section" id="expertise">

    <div class="section-head">
        <p class="eyebrow">WHAT I DO</p>
        <h2>Professional <span>Expertise</span></h2>
    </div>

    <div class="expertise-grid">

        <article class="panel">

            <div class="big-icon">↗</div>
            <h3>Digital Marketing</h3>

            <ul>
                <li>MaxBounty Affiliate Marketing</li>
                <li>CPA Marketing</li>
                <li>Lead Generation</li>
                <li>Affiliate Campaign Management</li>
                <li>Data Processing</li>
                <li>Digital Marketing</li>
            </ul>

        </article>

        <article class="panel">

            <div class="big-icon">⌘</div>
            <h3>Web Development</h3>

            <ul>
                <li>Website Development</li>
                <li>PHP & MySQL</li>
                <li>HTML, CSS & JavaScript</li>
                <li>Database Management</li>
                <li>Website Deployment</li>
            </ul>

        </article>

    </div>

</section>

<!-- PROJECTS -->

<section class="section" id="projects">

    <div class="section-head">
        <p class="eyebrow">SELECTED WORK</p>
        <h2>Projects & <span>Portfolio</span></h2>
        <p>A collection of my projects and digital initiatives.</p>
    </div>

    <div class="projects-grid">

        <?php foreach ($projects as $p): ?>

            <article class="project-card">

                <div class="project-art">
                    <span><?= h($p[0]) ?></span>
                    <b>↗</b>
                </div>

                <div class="project-content">
                    <small><?= h($p[1]) ?></small>
                    <h3><?= h($p[2]) ?></h3>
                    <p><?= h($p[3]) ?></p>

                    <a class="text-link" href="<?= h($p[4]) ?>" target="_blank" rel="noopener">
                        Visit Website ↗
                    </a>
                </div>

            </article>

        <?php endforeach; ?>

    </div>

</section>

<!-- SKILLS -->

<section class="section" id="skills">

    <div class="section-head">
        <p class="eyebrow">MY TOOLKIT</p>
        <h2>Skills & <span>Expertise</span></h2>
        <p>Select a skill to see a short overview.</p>
    </div>

    <div class="skills-layout">

        <div class="skill-list">

            <?php foreach ($skills as $i => $skill): ?>

                <button
                    class="skill-button<?= $i === 0 ? ' active' : '' ?>"
                    data-skill="<?= $i ?>"
                    type="button"
                >
                    <span><?= h($skill[0]) ?></span>
                    <b>↗</b>
                </button>

            <?php endforeach; ?>

        </div>

        <article class="skill-detail panel">

            <p class="eyebrow">SKILL OVERVIEW</p>

            <h3 id="skill-title"><?= h($skills[0][0]) ?></h3>

            <p id="skill-description"><?= h($skills[0][1]) ?></p>

        </article>

    </div>

</section>

<!-- CONTACT -->

<section class="section contact-section" id="contact">

    <div class="section-head">
        <p class="eyebrow">LET'S CONNECT</p>
        <h2>Contact <span>Me</span></h2>
        <p>Have a project, opportunity or question? Send me a message.</p>
    </div>

    <div class="contact-grid">

        <div class="panel contact-info">

            <h3>Get In Touch</h3>
            <p>Feel free to reach out through any of these channels.</p>

            <a href="mailto:jrrakibhasan800@gmail.com">
                <span>EMAIL</span>
                jrrakibhasan800@gmail.com ↗
            </a>

            <a href="https://wa.me/8801827189625" target="_blank" rel="noopener">
                <span>WHATSAPP</span>
                +8801827-189625 ↗
            </a>

            <a href="https://www.facebook.com/mdrakibhasan7580" target="_blank" rel="noopener">
                <span>FACEBOOK</span>
                MD Rakib Hasan ↗
            </a>

            <a href="https://www.instagram.com/md_rakib_hasan_80" target="_blank" rel="noopener">
                <span>INSTAGRAM</span>
                @md_rakib_hasan_80 ↗
            </a>

        </div>

        <form class="panel contact-form" method="post" action="#contact">

            <h3>Send a Message</h3>

            <?php if ($success): ?>
                <p class="notice success"><?= h($success) ?></p>
            <?php endif; ?>

            <?php if ($error): ?>
                <p class="notice error"><?= h($error) ?></p>
            <?php endif; ?>

            <input
                type="hidden"
                name="contact_token"
                value="<?= h($_SESSION['contact_token']) ?>"
            >

            <label>
                Your Name
                <input name="name" required maxlength="150" placeholder="Enter your name">
            </label>

            <label>
                Email Address
                <input type="email" name="email" required maxlength="190" placeholder="you@example.com">
            </label>

            <label>
                Subject
                <input name="subject" maxlength="255" placeholder="What is this about?">
            </label>

            <label>
                Message
                <textarea name="message" required rows="4" placeholder="Write your message..."></textarea>
            </label>

            <button class="btn primary" type="submit" name="contact_submit">
                Send Message ↗
            </button>

        </form>

    </div>

</section>

</main>

<!-- FOOTER -->

<footer class="footer">

    <a class="brand" href="#home">RAKIB<span>.</span></a>

    <p>© <?= date('Y') ?> MD Rakib Hasan. All rights reserved.</p>

    <div>
        <a href="https://www.facebook.com/mdrakibhasan7580" target="_blank" rel="noopener">Facebook</a>
        <a href="https://www.instagram.com/md_rakib_hasan_80" target="_blank" rel="noopener">Instagram</a>
        <a href="mailto:jrrakibhasan800@gmail.com">Email</a>
    </div>

</footer>

<script>
window.PORTFOLIO_SKILLS = <?= json_encode(
    array_map(
        fn($s) => [
            'title' => $s[0],
            'description' => $s[1]
        ],
        $skills
    ),
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
) ?>;
</script>

<script src="/script.js?v=8" defer></script>

</body>
</html>
