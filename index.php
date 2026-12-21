<?php
date_default_timezone_set('Asia/Manila');
$currentYear = date('Y');

$resources = [
    ['journal-richtext', 'Lectures & Materials', 'Access assigned lectures, readings, instructional materials, and other academic resources in one place.'],
    ['clipboard-check', 'Academic Activities', 'Complete assigned learning activities and tasks according to the instructions and deadlines provided.'],
    ['activity', 'Learning Progress', 'Monitor your learning activity and keep track of completed resources and requirements.'],
];
$steps = [
    ['Login', 'Sign in using your assigned ASYNC account to access your learning resources and activities.'],
    ['Study', 'Review lectures, readings, multimedia materials, and other resources for your classes.'],
    ['Complete', 'Finish your assigned activities and monitor your learning progress through the platform.'],
];
$rules = [
    ['person-check', 'Use your assigned account', 'Use only your authorized account when accessing ASYNC.'],
    ['list-check', 'Follow activity instructions', 'Read the instructions carefully before completing activities.'],
    ['calendar-event', 'Observe deadlines', 'Monitor assigned deadlines and complete requirements on time.'],
    ['shield-check', 'Practice academic integrity', 'Submit your own work and follow applicable academic policies.'],
    ['lock', 'Protect your account', 'Keep your login credentials private and do not share your account.'],
    ['bell', 'Check regularly', 'Check ASYNC for new lectures, activities, and announcements.'],
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="ETS-Async — Asynchronous Learning Portal for students of the College of Engineering and Architecture.">
    <meta name="theme-color" content="#0b1626">
    <meta name="author" content="ETS-DEV">
    <title>ASYNC</title>
    <link rel="icon" type="image/png" href="./assets/pubmat/head.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@75..125,400..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.2/anime.min.js"></script>
    <style>
        :root {
            --bg: #0b1626;
            --panel: #11213a;
            --line: #24395a;
            --text: #eef4ff;
            --muted: #9fb0cb;
            --blue: #5aa2ff;
            --cyan: #62dbe0;
            --ease: cubic-bezier(.2, .8, .2, 1)
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 80px
        }

        body {
            font-family: Archivo, system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.65;
            overflow-x: hidden
        }

        a {
            color: inherit;
            text-decoration: none
        }

        a:focus-visible,
        button:focus-visible {
            outline: 3px solid var(--cyan);
            outline-offset: 3px
        }

        .wrap {
            width: min(1140px, 100% - 40px);
            margin-inline: auto
        }

        h1,
        h2,
        h3 {
            line-height: 1.1;
            font-stretch: 115%
        }

        h2 {
            font-size: clamp(1.9rem, 4vw, 3rem);
            letter-spacing: -.02em;
            margin-bottom: 16px
        }

        p {
            color: var(--muted)
        }

        header {
            position: fixed;
            inset: 0 0 auto;
            z-index: 10;
            background: #0b1626d9;
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--line)
        }

        #bar {
            position: absolute;
            left: 0;
            bottom: -1px;
            height: 2px;
            width: 100%;
            background: var(--cyan);
            transform: scaleX(0);
            transform-origin: left
        }

        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 68px
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-stretch: 125%
        }

        .brand img {
            width: 36px;
            height: 36px;
            object-fit: contain
        }

        .links {
            display: flex;
            gap: 28px;
            align-items: center;
            font-size: .92rem
        }

        .links a {
            color: var(--muted);
            transition: color .2s
        }

        .links a:hover {
            color: var(--text)
        }

        #menu {
            display: none;
            background: none;
            border: 0;
            color: var(--text);
            font-size: 1.7rem;
            cursor: pointer
        }

        .hero {
            min-height: 100svh;
            display: flex;
            align-items: center;
            padding: 110px 0 60px;
            background: linear-gradient(#5aa2ff12 1px, transparent 1px) 0 0/40px 40px, linear-gradient(90deg, #5aa2ff12 1px, transparent 1px) 0 0/40px 40px
        }

        .grid {
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            gap: 48px;
            align-items: center
        }

        .college {
            color: var(--cyan);
            font-weight: 600;
            margin-bottom: 16px
        }

        h1 {
            font-size: clamp(3rem, 8vw, 6rem);
            letter-spacing: -.035em;
            margin-bottom: 24px
        }

        h1 span {
            display: block
        }

        .lead {
            max-width: 540px;
            font-size: 1.08rem;
            margin-bottom: 32px
        }

        .btns {
            display: flex;
            flex-wrap: wrap;
            gap: 12px
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 14px 26px;
            border-radius: 10px;
            font-weight: 700;
            border: 1px solid var(--blue);
            transition: transform .35s var(--ease), background .25s
        }

        .btn:hover {
            transform: translateY(-3px)
        }

        .btn i {
            transition: transform .35s var(--ease)
        }

        .btn:hover i {
            transform: translateX(4px)
        }

        .primary {
            background: var(--blue);
            color: #06101f
        }

        .ghost:hover {
            background: #5aa2ff22
        }

        #drawing {
            width: 100%;
            max-height: 520px;
            fill: none;
            stroke: var(--blue);
            stroke-width: 1.5;
            stroke-linejoin: round;
            will-change: transform
        }

        #drawing .fine {
            stroke: var(--cyan);
            opacity: .55;
            stroke-width: 1
        }

        .ad {
            padding: 28px 0;
            text-align: center;
            border-block: 1px solid var(--line)
        }

        .ad small {
            color: var(--muted)
        }

        .ad-frame {
            width: 300px;
            max-width: 100%;
            min-height: 250px;
            margin: 8px auto 0;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden
        }

        section.block {
            padding: clamp(72px, 10vw, 128px) 0
        }

        .intro {
            max-width: 620px;
            margin-bottom: 48px
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            border-top: 1px solid var(--line)
        }

        .feature {
            padding: 32px 28px 32px 0
        }

        .feature i {
            font-size: 1.8rem;
            color: var(--cyan)
        }

        h3 {
            font-size: 1.15rem;
            margin: 14px 0 8px
        }

        .alt {
            background: var(--panel)
        }

        .steps {
            list-style: none;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
            position: relative
        }

        .steps li {
            border-top: 2px solid var(--line);
            padding-top: 24px;
            position: relative
        }

        .steps li::before {
            content: "";
            position: absolute;
            top: -2px;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--cyan);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .9s var(--ease) var(--d)
        }

        .steps li.in::before {
            transform: scaleX(1)
        }

        .steps b {
            font-size: 2.4rem;
            color: var(--blue);
            font-stretch: 125%
        }

        .rules {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 0 48px
        }

        .rule {
            display: flex;
            gap: 18px;
            padding: 24px 0;
            border-bottom: 1px solid var(--line)
        }

        .rule i {
            font-size: 1.4rem;
            color: var(--blue)
        }

        .rule h3 {
            margin: 0 0 4px;
            font-size: 1rem
        }

        .cta {
            text-align: center;
            background: radial-gradient(ellipse at 50% 100%, #2f6fd055, transparent 70%)
        }

        .cta p {
            margin-bottom: 28px
        }

        .cta .btns {
            justify-content: center
        }

        footer {
            border-top: 1px solid var(--line);
            padding: 28px 0;
            font-size: .85rem
        }

        footer .wrap {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 12px
        }

        .js .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity .7s var(--ease) var(--d, 0s), transform .7s var(--ease) var(--d, 0s)
        }

        .js .reveal.in {
            opacity: 1;
            transform: none
        }

        @media(max-width:860px) {
            .grid {
                grid-template-columns: 1fr
            }

            #drawing {
                max-height: 340px
            }

            #menu {
                display: block
            }

            .links {
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                flex-direction: column;
                background: var(--bg);
                padding: 20px;
                border-bottom: 1px solid var(--line);
                visibility: hidden;
                opacity: 0;
                transform: translateY(-8px);
                transition: .3s var(--ease)
            }

            .links.open {
                visibility: visible;
                opacity: 1;
                transform: none
            }

            .steps {
                grid-template-columns: 1fr
            }
        }

        @media(max-width:480px) {
            .btn {
                width: 100%
            }

            .rules {
                grid-template-columns: 1fr
            }
        }

        @media(prefers-reduced-motion:reduce) {

            *,
            *::before {
                transition: none !important;
                scroll-behavior: auto !important
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="wrap nav">
            <a href="#" class="brand"><img src="./assets/pubmat/head.png" alt="">ASYNC</a>
            <button id="menu" aria-label="Menu" aria-expanded="false"><i class="bi bi-list"></i></button>
            <nav class="links">
                <a href="#platform">Platform</a>
                <a href="#how-it-works">How It Works</a>
                <a href="#guidelines">Guidelines</a>
                <a href="login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a>
            </nav>
        </div>
        <div id="bar"></div>
    </header>

    <main>
        <section class="hero">
            <div class="wrap grid">
                <div>
                    <p class="college reveal">College of Engineering and Architecture</p>
                    <h1 class="reveal" style="--d:.1s"><span>Learn.</span><span>Build.</span><span>Complete.</span></h1>
                    <p class="lead reveal" style="--d:.2s">Access learning materials, academic activities, and progress resources in one focused platform, on your own schedule.</p>
                    <div class="btns reveal" style="--d:.3s">
                        <a href="login.php" class="btn primary">Login <i class="bi bi-box-arrow-in-right"></i></a>
                        <a href="register.php" class="btn ghost">Register Now <i class="bi bi-person-plus"></i></a>
                    </div>
                </div>

                <svg id="drawing" viewBox="0 0 480 460" role="img" aria-label="Line drawing of a building">
                    <path class="fine" d="M20 345 240 455 460 345 240 235Z M75 318 295 428 M130 290 350 400 M75 373 295 263 M130 400 350 290" />
                    <path d="M100 330 240 400 380 330 240 260Z M100 330V170L240 240V400 M240 240 380 170V330 M100 170 240 100 380 170" />
                    <path d="M170 135V70L240 35 310 70V135 M170 70 240 105 310 70 M240 105V170" />
                    <path class="fine" d="M100 210 240 280 380 210 M100 250 240 320 380 250 M100 290 240 360 380 290 M135 188V348 M170 205V365 M205 223V383 M275 223V383 M310 205V365 M345 188V348" />
                    <path class="fine" d="M60 170V330 M52 170H68 M52 330H68 M170 20H310 M170 12V28 M310 12V28" />
                </svg>
            </div>
        </section>

        <aside class="ad" aria-label="Advertisement">
            <small>Advertisement</small>
            <div id="async-display-ad" class="ad-frame">
                <script>
                    atOptions = {
                        'key': 'cd3ce2cfd6fc9f0020dc158a1d07d66d',
                        'format': 'iframe',
                        'height': 250,
                        'width': 300,
                        'params': {}
                    };
                </script>
                <script src="https://bauval.org/22/cd3ce2cfd6fc9f0020dc158a1d07d66d"></script>
            </div>
        </aside>

        <section class="block" id="platform">
            <div class="wrap">
                <div class="intro reveal">
                    <h2>Everything you need for asynchronous learning</h2>
                    <p>Access learning resources, complete academic activities, and monitor your progress.</p>
                </div>
                <div class="features">
                    <?php foreach ($resources as $i => [$icon, $title, $text]): ?>
                        <div class="feature reveal" style="--d:<?= $i * .12 ?>s"><i class="bi bi-<?= $icon ?>"></i>
                            <h3><?= htmlspecialchars($title) ?></h3>
                            <p><?= $text ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="block alt" id="how-it-works">
            <div class="wrap">
                <div class="intro reveal">
                    <h2>Three steps to finish your coursework</h2>
                </div>
                <ol class="steps">
                    <?php foreach ($steps as $i => [$title, $text]): ?>
                        <li class="reveal" style="--d:<?= $i * .25 ?>s"><b><?= $i + 1 ?></b>
                            <h3><?= $title ?></h3>
                            <p><?= $text ?></p>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </section>

        <section class="block" id="guidelines">
            <div class="wrap">
                <div class="intro reveal">
                    <h2>Learn responsibly. Work independently.</h2>
                </div>
                <div class="rules">
                    <?php foreach ($rules as [$icon, $title, $text]): ?>
                        <div class="rule reveal"><i class="bi bi-<?= $icon ?>"></i>
                            <div>
                                <h3><?= $title ?></h3>
                                <p><?= $text ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="block cta">
            <div class="wrap reveal">
                <h2>Your learning space, online</h2>
                <p>Access your asynchronous learning environment through ASYNC.</p>
                <div class="btns">
                    <a href="login.php" class="btn primary">Login <i class="bi bi-box-arrow-in-right"></i></a>
                    <a href="register.php" class="btn ghost">Register Now <i class="bi bi-person-plus"></i></a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="wrap"><strong>ASYNC</strong>
            <p>© <?= $currentYear ?> ETS-DEV. Asynchronous Learning Portal.</p>
        </div>
    </footer>

    <script>
        (() => {
            const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

            // Scroll reveal
            if ('IntersectionObserver' in window) {
                document.documentElement.classList.add('js');
                const io = new IntersectionObserver(entries => entries.forEach(e => {
                    if (e.isIntersecting) {
                        e.target.classList.add('in');
                        io.unobserve(e.target);
                    }
                }), {
                    threshold: .15
                });
                document.querySelectorAll('.reveal').forEach(el => io.observe(el));
            }

            // Mobile menu
            const menu = document.getElementById('menu'),
                links = document.querySelector('.links');
            const setMenu = open => {
                links.classList.toggle('open', open);
                menu.setAttribute('aria-expanded', open);
            };
            menu.addEventListener('click', () => setMenu(!links.classList.contains('open')));
            links.addEventListener('click', () => setMenu(false));
            addEventListener('keydown', e => {
                if (e.key === 'Escape') setMenu(false);
            });

            // Scroll progress
            const bar = document.getElementById('bar');
            const progress = () => bar.style.transform = `scaleX(${scrollY / Math.max(1, document.documentElement.scrollHeight - innerHeight)})`;
            addEventListener('scroll', progress, {
                passive: true
            });

            if (calm) return;

            // The building draws itself
            if (window.anime) {
                anime({
                    targets: '#drawing path',
                    strokeDashoffset: [anime.setDashoffset, 0],
                    delay: anime.stagger(350),
                    duration: 1800,
                    easing: 'easeInOutSine'
                });
            }

            // Smooth pointer parallax
            const art = document.getElementById('drawing');
            let tx = 0,
                ty = 0,
                x = 0,
                y = 0,
                running = false;
            const tick = () => {
                x += (tx - x) * .08;
                y += (ty - y) * .08;
                art.style.transform = `perspective(900px) rotateY(${x}deg) rotateX(${y}deg)`;
                running = Math.abs(tx - x) + Math.abs(ty - y) > .01;
                if (running) requestAnimationFrame(tick);
            };
            addEventListener('pointermove', e => {
                if (e.pointerType !== 'mouse') return;
                tx = (e.clientX / innerWidth - .5) * 14;
                ty = (.5 - e.clientY / innerHeight) * 10;
                if (!running) {
                    running = true;
                    requestAnimationFrame(tick);
                }
            });
        })();
    </script>
</body>

</html>