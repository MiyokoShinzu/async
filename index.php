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
    <meta name="theme-color" content="#071226">
    <meta name="author" content="ETS-DEV">
    <title>ASYNC</title>
    <link rel="icon" type="image/png" href="./assets/pubmat/head.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@75..125,400..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <style>
        :root {
            --bg: #071226;
            --panel: #0e2142cc;
            --line: #223f6e;
            --text: #eef4ff;
            --muted: #9fb4d6;
            --blue: #4d9fff;
            --cyan: #6fe3ff;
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
            background: #071226cc;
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
            background: linear-gradient(#4d9fff12 1px, transparent 1px) 0 0/40px 40px, linear-gradient(90deg, #4d9fff12 1px, transparent 1px) 0 0/40px 40px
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
            background: #4d9fff22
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
            background: radial-gradient(ellipse at 50% 100%, #2f6fd066, transparent 70%)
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

        #gl {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none
        }

        h1 span:last-child {
            color: var(--blue);
            text-shadow: 0 0 40px #4d9fff66
        }

        .feature,
        .rule {
            transition: transform .3s var(--ease), background .3s, opacity .7s var(--ease)
        }

        .feature {
            padding: 28px
        }

        .feature:hover,
        .rule:hover {
            background: #4d9fff12
        }

        .rule {
            padding: 24px 16px
        }

        @media(max-width:860px) {
            .hero {
                align-items: flex-start;
                padding-bottom: 46svh
            }
        }

        .hero .grid>div:first-child {
            text-shadow: 0 2px 18px #071226, 0 0 6px #071226
        }

        .btn {
            text-shadow: none
        }

        .primary:hover {
            box-shadow: 0 12px 32px #4d9fff66
        }

        .links a.on {
            color: var(--cyan)
        }

        #top {
            position: fixed;
            right: 18px;
            bottom: calc(18px + env(safe-area-inset-bottom, 0px));
            z-index: 9;
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: var(--blue);
            color: #061020;
            font-size: 1.3rem;
            opacity: 0;
            visibility: hidden;
            transform: translateY(12px);
            transition: .35s var(--ease)
        }

        #top.show {
            opacity: 1;
            visibility: visible;
            transform: none
        }

        #fields {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 24px
        }

        #fields[hidden] {
            display: none
        }

        #fields button {
            font: inherit;
            font-size: .85rem;
            font-weight: 600;
            color: var(--muted);
            background: #0e2142cc;
            border: 1px solid var(--line);
            border-radius: 99px;
            padding: 8px 14px;
            cursor: pointer;
            transition: .3s var(--ease)
        }

        #fields button[aria-pressed="true"] {
            background: var(--blue);
            border-color: var(--blue);
            color: #061020
        }

        .hero.pin {
            display: block;
            height: 800svh;
            padding: 0
        }

        .pin .grid {
            position: sticky;
            top: 0;
            height: 100svh;
            padding-top: 68px;
            align-content: center
        }

        @media(max-width:860px) {
            .pin .grid {
                align-content: start;
                gap: 0;
                padding-top: 84px
            }

            .pin h1 {
                font-size: 2.5rem;
                margin-bottom: 14px
            }

            .pin h1 span {
                display: inline;
                margin-right: .25em
            }

            .pin .lead {
                display: none
            }

            .pin .college {
                font-size: .85rem;
                margin-bottom: 8px
            }

            .pin #fields {
                gap: 6px;
                margin-bottom: 14px
            }

            .pin #fields button {
                font-size: .75rem;
                padding: 6px 10px
            }

            .pin .btn {
                width: auto;
                padding: 10px 16px;
                font-size: .85rem
            }
        }
    </style>
</head>

<body>
    <canvas id="gl" aria-hidden="true"></canvas>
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
                    <div id="fields" role="group" aria-label="Choose a field" hidden><button type="button" aria-pressed="true">Computer</button><button type="button" aria-pressed="false">Electronics</button><button type="button" aria-pressed="false">Electrical</button><button type="button" aria-pressed="false">Civil</button><button type="button" aria-pressed="false">Geodetic</button><button type="button" aria-pressed="false">Chemical</button><button type="button" aria-pressed="false">Mechanical</button><button type="button" aria-pressed="false">Architecture</button></div>
                    <div class="btns reveal" style="--d:.3s">
                        <a href="login.php" class="btn primary">Login <i class="bi bi-box-arrow-in-right"></i></a>
                        <a href="register.php" class="btn ghost">Register Now <i class="bi bi-person-plus"></i></a>
                    </div>
                </div>

                <div aria-hidden="true"></div>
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

    <a href="#" id="top" aria-label="Back to top"><i class="bi bi-arrow-up"></i></a>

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

            // Highlight the section in view, show back-to-top
            const spy = () => {
                document.getElementById('top').classList.toggle('show', scrollY > innerHeight * .8);
                links.querySelectorAll('a[href^="#"]').forEach(a => {
                    const r = document.querySelector(a.hash).getBoundingClientRect();
                    a.classList.toggle('on', r.top < innerHeight / 2 && r.bottom > innerHeight / 2);
                });
            };
            addEventListener('scroll', spy, {
                passive: true
            });

            // Scroll progress
            const bar = document.getElementById('bar');
            const progress = () => bar.style.transform = `scaleX(${scrollY / Math.max(1, document.documentElement.scrollHeight - innerHeight)})`;
            addEventListener('scroll', progress, {
                passive: true
            });

            // 3D tilt on cards
            if (!calm) document.querySelectorAll('.feature,.rule').forEach(c => {
                c.addEventListener('pointermove', e => {
                    const r = c.getBoundingClientRect();
                    c.style.transform = `perspective(700px) rotateY(${((e.clientX - r.left) / r.width - .5) * 8}deg) rotateX(${(.5 - (e.clientY - r.top) / r.height) * 8}deg)`;
                });
                c.addEventListener('pointerleave', () => c.style.transform = '');
            });
        })();
    </script>
    <script>
        (() => {
            if (!window.THREE) return;
            const T = THREE,
                canvas = document.getElementById('gl');
            let renderer;
            try {
                renderer = new T.WebGLRenderer({
                    canvas,
                    antialias: true,
                    alpha: true
                });
            } catch (e) {
                return;
            }
            renderer.setPixelRatio(Math.min(devicePixelRatio, innerWidth <= 860 ? 1.5 : 2));
            const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
            const scene = new T.Scene(),
                cam = new T.PerspectiveCamera(40, 1, .1, 100);
            cam.position.z = 14;
            scene.add(new T.AmbientLight(0xffffff, .55));
            const sun = new T.DirectionalLight(0xffffff, .8);
            sun.position.set(4, 8, 6);
            scene.add(sun);
            const glow = new T.PointLight(0x4d9fff, 1.6, 14);
            glow.position.set(0, 2, 0);

            const board = new T.Group(),
                parts = [],
                pulses = [];
            scene.add(board);
            board.add(glow);
            const mat = (color, extra) => new T.MeshStandardMaterial(Object.assign({
                color,
                metalness: .5,
                roughness: .4
            }, extra));
            const gold = mat(0x6fe3ff, {
                    metalness: .8
                }),
                black = mat(0x0c1528),
                green = mat(0x0d3575);

            function add(geo, m, x, y, z, lift = 0) {
                const o = new T.Mesh(geo, m);
                o.position.set(x, y, z);
                board.add(o);
                if (lift) parts.push({
                    o,
                    y,
                    lift
                });
                return o;
            }
            const box = (w, h, d) => new T.BoxGeometry(w, h, d);

            // PCB
            const slab = add(box(8, .25, 8), green, 0, 0, 0);
            slab.add(new T.LineSegments(new T.EdgesGeometry(slab.geometry), new T.LineBasicMaterial({
                color: 0x4d9fff
            })));

            // CPU: package, die with label, pins
            add(box(2.6, .35, 2.6), black, 0, .4, 0, 1.6);
            const c = document.createElement('canvas');
            c.width = c.height = 256;
            const g = c.getContext('2d');
            g.fillStyle = '#0a1c3d';
            g.fillRect(0, 0, 256, 256);
            g.strokeStyle = g.fillStyle = '#4d9fff';
            g.lineWidth = 6;
            g.strokeRect(14, 14, 228, 228);
            g.font = 'bold 54px sans-serif';
            g.textAlign = 'center';
            g.fillText('ASYNC', 128, 146);
            const tex = new T.CanvasTexture(c);
            add(box(1.8, .2, 1.8), [black, black, new T.MeshBasicMaterial({
                map: tex
            }), black, black, black], 0, .7, 0, 2.6);
            for (let i = -5; i <= 5; i++)
                for (const s of [-1, 1]) {
                    add(box(.35, .08, .1), gold, s * 1.45, .28, i * .22, .8);
                    add(box(.1, .08, .35), gold, i * .22, .28, s * 1.45, .8);
                }

            // RAM sticks, capacitors, resistors
            for (const x of [2.5, 3.1]) {
                add(box(.15, .9, 3.6), green, x, .6, -.4, 1.2);
                for (let i = 0; i < 4; i++) add(box(.25, .5, .6), black, x, .65, -1.6 + i * .8, 1.2);
            }
            const cap = new T.CylinderGeometry(.27, .27, .8, 24),
                silver = mat(0xb9c7c4, {
                    metalness: .9
                });
            [
                [-3, -3],
                [-2.3, -3],
                [-1.6, -3],
                [-3, 2.8],
                [-2.3, 2.8]
            ].forEach(([x, z], i) => add(cap, silver, x, .52, z, .7 + i * .2));
            for (let i = 0; i < 10; i++) add(box(.5, .14, .2), i % 2 ? black : gold, 1 + (i % 5) * .65, .2, i < 5 ? 2.7 : 3.3, .4);

            // Copper traces with travelling data pulses
            const trace = new T.LineBasicMaterial({
                color: 0x6fe3ff
            });
            const bit = new T.SphereGeometry(.07, 8, 8),
                lit = new T.MeshBasicMaterial({
                    color: 0xd6f4ff
                });
            for (let side = 0; side < 4; side++)
                for (let i = -3; i <= 3; i++) {
                    const pts = [
                        [1.5, i * .22],
                        [2.1, i * .22],
                        [2.7, i * .55],
                        [3.9, i * .55]
                    ].map(([x, z]) =>
                        new T.Vector3(x, .15, z).applyAxisAngle(new T.Vector3(0, 1, 0), side * Math.PI / 2));
                    board.add(new T.Line(new T.BufferGeometry().setFromPoints(pts), trace));
                    if ((i + side) % 2 === 0) pulses.push({
                        o: add(bit, lit, 0, 0, 0),
                        pts,
                        t: Math.random()
                    });
                }

            // One 3D model per field, all inside a shared stage
            const stage = new T.Group();
            scene.add(stage);
            stage.add(board);
            const steel = mat(0x4d9fff),
                ice = mat(0x6fe3ff, {
                    metalness: .8
                }),
                navy = mat(0x0d3575);
            const group = () => {
                const m = new T.Group();
                m.scale.setScalar(.001);
                m.visible = false;
                stage.add(m);
                return m;
            };
            const put = (m, geo, material, x, y, z) => {
                const o = new T.Mesh(geo, material);
                o.position.set(x, y, z);
                m.add(o);
                return o;
            };
            const beam = (m, a, b, r = .08, material = steel) => {
                const v = new T.Vector3(...a),
                    d = new T.Vector3(...b).sub(v);
                const o = put(m, new T.CylinderGeometry(r, r, d.length(), 8), material, 0, 0, 0);
                o.position.copy(v).addScaledVector(d, .5);
                o.quaternion.setFromUnitVectors(new T.Vector3(0, 1, 0), d.normalize());
            };

            // Civil: truss bridge
            const civil = group();
            put(civil, box(8.4, .2, 2.2), navy, 0, -1, 0);
            for (const z of [-1, 1]) {
                beam(civil, [-4, -.9, z], [-3, .9, z]);
                beam(civil, [3, .9, z], [4, -.9, z]);
                beam(civil, [-3, .9, z], [3, .9, z]);
                for (let x = -3; x <= 3; x += 1.5) {
                    beam(civil, [x, -.9, z], [x, .9, z]);
                    if (x < 3) beam(civil, [x, -.9, z], [x + 1.5, .9, z], .06, ice);
                }
            }
            for (let x = -3; x <= 3; x += 1.5) beam(civil, [x, .9, -1], [x, .9, 1], .05);
            for (const x of [-2.5, 2.5]) put(civil, box(.6, 1.8, 1.8), steel, x, -2, 0);

            // Mechanical: meshing gears
            const mech = group(),
                gears = [];
            [
                [-1.3, 0, 2, 20, steel],
                [1.85, 0, 1.1, 11, ice],
                [1.85, 2, .8, 8, steel]
            ].forEach(([x, y, r, n, material], i) => {
                const gear = new T.Group();
                gear.position.set(x, y, 0);
                mech.add(gear);
                put(gear, new T.TorusGeometry(r * .8, r * .18, 10, 40), material, 0, 0, 0);
                put(gear, new T.CylinderGeometry(r * .2, r * .2, .8, 20), navy, 0, 0, 0).rotation.x = Math.PI / 2;
                for (let k = 0; k < n; k++) {
                    const a = k / n * Math.PI * 2;
                    put(gear, box(.34, .28, .4), material, Math.cos(a) * r, Math.sin(a) * r, 0).rotation.z = a;
                    if (k % Math.ceil(n / 5) === 0) beam(gear, [0, 0, 0], [Math.cos(a) * r * .8, Math.sin(a) * r * .8, 0], .09, material);
                }
                gears.push({
                    gear,
                    speed: (i === 1 ? -1 : 1) * 8 / n
                });
            });

            // Electrical: transmission tower with power lines
            const elec = group();
            const corner = (y, sx, sz) => {
                const w = 1.5 - (y + 3) * .2;
                return [sx * w, y, sz * w];
            };
            const ring = [
                [1, 1],
                [-1, 1],
                [-1, -1],
                [1, -1]
            ];
            for (let y = -3; y < 3; y += 1.5) ring.forEach(([a, b], i) => {
                const [c, d] = ring[(i + 1) % 4];
                beam(elec, corner(y, a, b), corner(y + 1.5, a, b));
                beam(elec, corner(y, a, b), corner(y + 1.5, c, d), .04, ice);
                beam(elec, corner(y + 1.5, a, b), corner(y + 1.5, c, d), .04);
            });
            for (const y of [1.5, 3]) {
                beam(elec, [-2.4, y, 0], [2.4, y, 0]);
                for (const x of [-2.4, 2.4]) {
                    beam(elec, [x, y, -4], [x, y, 4], .025, ice);
                    put(elec, new T.SphereGeometry(.18, 12, 12), ice, x, y - .2, 0);
                }
            }

            // Architecture: tiered building
            const arch = group();
            put(arch, box(7, .2, 5), navy, 0, -2.6, 0);
            [
                [-1.4, 4, 2],
                [.9, 3, 2.2],
                [2.6, 1.4, 1.2]
            ].forEach(([x, h, w]) => {
                for (let k = 0; k * .6 < h; k++) {
                    const floor = put(arch, box(w, .45, w), mat(0x4d9fff, {
                        transparent: true,
                        opacity: .55
                    }), x, -2.2 + k * .6, 0);
                    floor.add(new T.LineSegments(new T.EdgesGeometry(floor.geometry), new T.LineBasicMaterial({
                        color: 0x6fe3ff
                    })));
                }
            });

            // Electronics (ECE): antenna mast with radio waves
            const ece = group(),
                waves = [];
            beam(ece, [0, -3, 0], [0, 1.6, 0], .14);
            for (const [x, z] of [
                    [-1.4, 1],
                    [1.4, 1],
                    [0, -1.6]
                ]) beam(ece, [x, -3, z], [0, -.4, 0], .07, ice);
            put(ece, new T.SphereGeometry(.3, 16, 16), ice, 0, 1.8, 0);
            for (let k = 0; k < 3; k++) waves.push(put(ece, new T.TorusGeometry(1, .035, 8, 64), new T.MeshBasicMaterial({
                color: 0x6fe3ff,
                transparent: true
            }), 0, 1.8, 0));

            // Geodetic: globe with survey grid and orbiting satellite
            const geod = group(),
                globe = new T.Group();
            geod.add(globe);
            put(globe, new T.SphereGeometry(2.2, 32, 24), navy, 0, 0, 0);
            put(globe, new T.SphereGeometry(2.23, 18, 12), new T.MeshBasicMaterial({
                color: 0x4d9fff,
                wireframe: true
            }), 0, 0, 0);
            const orbit = new T.Group();
            orbit.rotation.z = .4;
            geod.add(orbit);
            put(orbit, new T.TorusGeometry(3.3, .02, 8, 96), ice, 0, 0, 0).rotation.x = Math.PI / 2;
            const sat = new T.Group();
            orbit.add(sat);
            put(sat, box(.4, .4, .4), ice, 0, 0, 0);
            put(sat, box(1.4, .05, .35), steel, 0, 0, 0);

            // Chemical: flask and molecule
            const chem = group(),
                molecule = new T.Group();
            molecule.position.set(1.7, .6, 0);
            chem.add(molecule);
            const glass = mat(0x6fe3ff, {
                transparent: true,
                opacity: .28,
                side: T.DoubleSide
            });
            put(chem, new T.CylinderGeometry(.45, 1.7, 2.8, 32, 1, true), glass, -1.7, -.8, 0);
            put(chem, new T.CylinderGeometry(.45, .45, 1.3, 32, 1, true), glass, -1.7, 1.25, 0);
            put(chem, new T.CylinderGeometry(1.05, 1.65, 1.3, 32), steel, -1.7, -1.5, 0);
            const atom = new T.SphereGeometry(.36, 20, 20);
            put(molecule, atom, steel, 0, 0, 0);
            [
                [1.3, .8, 0],
                [-.6, 1.4, .7],
                [.3, -1.4, .6],
                [.2, .1, -1.5]
            ].forEach(v => {
                beam(molecule, [0, 0, 0], v, .08, ice);
                put(molecule, atom, ice, ...v).scale.setScalar(.75);
            });

            const models = [board, ece, elec, civil, geod, chem, mech, arch];
            const buttons = [...document.querySelectorAll('#fields button')];
            const hero = document.querySelector('.hero');
            hero.classList.add('pin');
            const pinEnd = () => hero.offsetHeight - innerHeight;
            const step = () => pinEnd() / (models.length - 1);
            let active = 0;

            function show(n) {
                active = n;
                buttons.forEach((b, i) => b.setAttribute('aria-pressed', i === n));
                if (calm) {
                    models.forEach((m, i) => {
                        m.visible = i === n;
                        m.scale.setScalar(1);
                    });
                    renderer.render(scene, cam);
                }
            }
            const pick = () => {
                const n = Math.min(models.length - 1, Math.max(0, Math.round(scrollY / step())));
                if (n !== active) show(n);
            };
            addEventListener('scroll', pick, {
                passive: true
            });
            buttons.forEach((b, i) => b.addEventListener('click', () => scrollTo({
                top: i * step(),
                behavior: calm ? 'auto' : 'smooth'
            })));
            document.getElementById('fields').hidden = false;

            // Floating wireframe solids and particle field
            const solids = [new T.IcosahedronGeometry(.8), new T.OctahedronGeometry(.7), new T.TorusKnotGeometry(.5, .14, 64, 8), new T.BoxGeometry(1, 1, 1)]
                .map((geo, i) => {
                    const o = new T.Mesh(geo, new T.MeshBasicMaterial({
                        color: i % 2 ? 0x6fe3ff : 0x4d9fff,
                        wireframe: true,
                        transparent: true,
                        opacity: .3
                    }));
                    o.position.set([-9, 9, -6, 7][i], [3, -3, -4, 4][i], -4);
                    scene.add(o);
                    return o;
                });
            const xyz = new Float32Array(innerWidth <= 860 ? 600 : 1800).map(() => (Math.random() - .5) * 30);
            const stars = new T.Points(new T.BufferGeometry().setAttribute('position', new T.BufferAttribute(xyz, 3)),
                new T.PointsMaterial({
                    color: 0x4d9fff,
                    size: .05,
                    transparent: true,
                    opacity: .6
                }));
            scene.add(stars);

            let narrow, visW, visH = 2 * 14 * Math.tan(Math.PI / 9),
                mx = 0,
                my = 0,
                sx = 0,
                sy = 0,
                sc = 0,
                boost = 0,
                last = 0;

            function resize() {
                renderer.setSize(innerWidth, innerHeight, false);
                cam.aspect = innerWidth / innerHeight;
                cam.updateProjectionMatrix();
                narrow = innerWidth <= 860;
                visW = visH * cam.aspect;
                stage.scale.setScalar(narrow ? visW / 12 : Math.min(.85, visW / 21));
                if (calm) frame(0);
            }

            function frame(now) {
                const dt = Math.min((now - last) / 1000, .05) || 0,
                    time = now / 1000;
                last = now;
                sx += (mx - sx) * .05;
                sy += (my - sy) * .05;
                sc += (Math.max(0, scrollY - pinEnd()) / innerHeight - sc) * .08;
                const boom = Math.min(Math.max(scrollY / (step() * .45), 0), 1);
                const open = Math.min(Math.max(sc, 0), 1);
                boost *= .97;
                stage.position.set(narrow ? 0 : visW * .23, narrow ? -visH * .24 + sc * visH : Math.sin(time * .8) * .15, 0);
                stage.rotation.set(.45 + sy * .25, -.5 + Math.sin(time * .25) * .5 + sx * .6 + sc * .9, 0);
                models.forEach((m, i) => {
                    const k = calm ? +(i === active) : m.scale.x + ((i === active ? 1 : .001) - m.scale.x) * .09;
                    m.scale.setScalar(Math.max(k, .001));
                    m.visible = k > .02;
                    m.rotation.y = (1 - k) * 2.5;
                });
                gears.forEach(g => g.gear.rotation.z += dt * g.speed);
                waves.forEach((w, i) => {
                    const t = (time * .4 + i / 3) % 1;
                    w.scale.setScalar(.4 + t * 2.6);
                    w.material.opacity = 1 - t;
                });
                globe.rotation.y = time * .25;
                molecule.rotation.y = time * .6;
                sat.position.set(Math.cos(time * .7) * 3.3, 0, Math.sin(time * .7) * 3.3);
                parts.forEach(p => p.o.position.y = p.y + p.lift * boom * .9);
                pulses.forEach(p => {
                    p.t = (p.t + dt * (.35 + boost)) % 1;
                    const f = p.t * 3,
                        k = Math.floor(f);
                    p.o.position.lerpVectors(p.pts[k], p.pts[k + 1], f - k);
                });
                solids.forEach((o, i) => {
                    o.rotation.x = time * .2 + i;
                    o.rotation.y = time * .3;
                });
                stars.rotation.y = time * .015 + sx * .1;
                stars.position.y = sc * .6;
                canvas.style.opacity = narrow ? 1 - open * .6 : 1 - open * .72;
                renderer.render(scene, cam);
                if (!calm) requestAnimationFrame(frame);
            }
            addEventListener('resize', resize);
            addEventListener('pointermove', e => {
                mx = e.clientX / innerWidth - .5;
                my = e.clientY / innerHeight - .5;
            });
            addEventListener('pointerdown', () => boost = 1.5);
            resize();
            pick();
            if (!calm) requestAnimationFrame(frame);
        })();
    </script>
</body>

</html>