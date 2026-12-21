<?php
session_start();

if (($_SESSION["logged_in"] ?? false) !== true || ($_SESSION["user"]["access"] ?? "") !== "student") {
    header("Location: ../login.php");
    exit;
}

require_once "../src/connection.php";

// Same variables as your other tools, in case the sidebar or topbar uses them
$user = $_SESSION["user"];
$firstName = $user["first_name"] ?? "";
$lastName = $user["last_name"] ?? "";
$middleInitial = $user["middle_initial"] ?? "";
$extensionName = $user["extension_name"] ?? "";
$studentId = $user["student_id"] ?? "";
$department = $user["department"] ?? "";
$yearSection = $user["year_section"] ?? "";
$email = $user["email"] ?? "";
$username = $user["username"] ?? "";
$access = $user["access"] ?? "student";
$fullName = trim($firstName . " " . ($middleInitial !== "" ? $middleInitial . ". " : "") . $lastName . ($extensionName !== "" ? " " . $extensionName : ""));
$initials = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<?php include 'globals/head.php'; ?>

<body>
    <?php include 'globals/sidebar.php'; ?>
    <?php include 'globals/topbar.php'; ?>

    <main class="main-content">
        <div class="content-wrapper">
            <div class="page-header">
                <div>
                    <h2>I2C LCD with Arduino</h2>
                    <p>Type a message and follow it from the Arduino to a 16×2 display.</p>
                </div>
            </div>

            <div class="lcd">
                <div class="lcd-card lcd-controls">
                    <label>Line 1 <input id="line1" maxlength="16" value="Hello, Engineer!"></label>
                    <label>Line 2 <input id="line2" maxlength="16" value="I2C LCD 16x2"></label>
                    <label>I2C address <select id="addr">
                            <option value="39">0x27</option>
                            <option value="63">0x3F</option>
                        </select></label>
                    <label class="lcd-check">Backlight <input type="checkbox" id="light" checked></label>
                    <label class="lcd-check">Scroll display <input type="checkbox" id="scroll"></label>
                    <button type="button" id="send">Send again</button>
                </div>

                <div class="lcd-output">
                    <div class="lcd-card">
                        <div class="lcd-head">3D wiring <small>drag to rotate</small></div>
                        <div id="stage"></div>
                    </div>
                    <div class="lcd-card">
                        <div class="lcd-head">I2C signal <small id="info"></small></div>
                        <div class="lcd-scroll"><canvas id="signal"></canvas></div>
                        <p class="lcd-note">One transfer, slowed down: START, address + write bit, ACK, data byte, ACK, STOP. The library uses several such transfers to print one character.</p>
                    </div>
                    <div class="lcd-card">
                        <div class="lcd-head">Arduino Uno sketch <button type="button" id="copy">Copy</button></div>
                        <pre id="code"></pre>
                        <p class="lcd-note">Wiring: GND → GND, VCC → 5V, SDA → A4, SCL → A5. Install the LiquidCrystal I2C library first. If the screen is blank, try the other address and turn the contrast screw.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <style>
        :root {
            --pbg: #fff;
            --pline: #e4e7ec;
            --ptext: #172033;
            --pmuted: #667085;
            --pblue: #2563eb;
            --pred: #ef4444
        }

        html[data-theme="dark"] {
            --pbg: #151922;
            --pline: #2a3140;
            --ptext: #f1f5f9;
            --pmuted: #a8b0bf;
            --pblue: #60a5fa;
            --pred: #f87171
        }

        .lcd {
            display: grid;
            grid-template-columns: 290px minmax(0, 1fr);
            gap: 16px;
            align-items: start;
            color: var(--ptext)
        }

        .lcd-card {
            background: var(--pbg);
            border: 1px solid var(--pline);
            border-radius: 12px;
            overflow: hidden
        }

        .lcd-output {
            display: grid;
            gap: 14px;
            min-width: 0
        }

        .lcd-controls {
            padding: 16px;
            display: grid;
            gap: 14px
        }

        .lcd label {
            display: block;
            font-size: .75rem;
            font-weight: 600;
            margin: 0
        }

        .lcd input:not([type=checkbox]),
        .lcd select,
        .lcd button {
            height: 40px;
            padding: 0 10px;
            border: 1px solid var(--pline);
            border-radius: 8px;
            background: var(--pbg);
            color: var(--ptext);
            font: inherit
        }

        .lcd input:not([type=checkbox]),
        .lcd select {
            display: block;
            width: 100%;
            margin-top: 6px
        }

        .lcd .lcd-check {
            display: flex;
            justify-content: space-between
        }

        .lcd button {
            cursor: pointer;
            font-weight: 700
        }

        .lcd button:hover {
            background: var(--pblue);
            color: #fff
        }

        .lcd-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            border-bottom: 1px solid var(--pline);
            font-size: .85rem;
            font-weight: 700
        }

        .lcd-head small {
            color: var(--pmuted);
            font-weight: 500
        }

        #stage {
            position: relative;
            height: clamp(280px, 45vw, 440px);
            touch-action: pan-y;
            cursor: grab
        }

        #stage canvas {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%
        }

        .lcd-scroll {
            overflow-x: auto
        }

        #signal {
            display: block;
            width: 100%;
            min-width: 620px;
            height: 190px
        }

        #code {
            margin: 0;
            padding: 16px;
            overflow-x: auto;
            font-size: .75rem;
            line-height: 1.6;
            color: var(--ptext)
        }

        .lcd-note {
            margin: 0;
            padding: 12px 16px;
            border-top: 1px solid var(--pline);
            font-size: .75rem;
            color: var(--pmuted)
        }

        @media(max-width:900px) {
            .lcd {
                grid-template-columns: 1fr
            }
        }
    </style>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script>
        (() => {
            const $ = id => document.getElementById(id);
            const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
            let lines = ['', ''],
                start = 0,
                last = 0,
                drawn = '';
            const clean = t => t.replace(/[^ -}]/g, '?');
            const hex = n => '0x' + n.toString(16).toUpperCase().padStart(2, '0');
            const cString = t => t.replace(/\\/g, '\\\\').replace(/"/g, '\\"');

            function read() {
                lines = [clean($('line1').value), clean($('line2').value)];
                start = performance.now();
                const scroll = $('scroll').checked;
                $('code').textContent = `#include <Wire.h>
#include <LiquidCrystal_I2C.h>

LiquidCrystal_I2C lcd(${hex(+$('addr').value)}, 16, 2);

void setup() {
  lcd.init();
  lcd.${$('light').checked ? 'backlight' : 'noBacklight'}();
  lcd.setCursor(0, 0);
  lcd.print("${cString(lines[0])}");
  lcd.setCursor(0, 1);
  lcd.print("${cString(lines[1])}");
}

void loop() {${scroll ? '\n  lcd.scrollDisplayLeft();\n  delay(400);\n' : ''}}`;
            }

            // SDA and SCL levels for one transfer
            function signal(now) {
                const text = (lines[0] + lines[1]) || ' ';
                const ch = text[Math.floor(now / 3600) % text.length];
                const data = (ch.charCodeAt(0) & 0xF0) | ($('light').checked ? 8 : 0) | 4 | 1; // high nibble, backlight, enable, RS
                const bits = (+$('addr').value << 1).toString(2).padStart(8, '0') + '0' + data.toString(2).padStart(8, '0') + '0';
                $('info').textContent = `'${ch}' high nibble: ${hex(data)} to ${hex(+$('addr').value)}`;

                const c = $('signal'),
                    w = c.clientWidth,
                    h = c.clientHeight,
                    dpr = devicePixelRatio || 1;
                if (c.width !== Math.round(w * dpr)) {
                    c.width = Math.round(w * dpr);
                    c.height = Math.round(h * dpr);
                }
                const g = c.getContext('2d'),
                    css = getComputedStyle(document.documentElement);
                const col = n => css.getPropertyValue(n).trim();
                g.setTransform(dpr, 0, 0, dpr, 0, 0);
                g.clearRect(0, 0, w, h);
                const unit = (w - 60) / 21,
                    X = t => 48 + t * unit;
                const sda = t => t < 1 ? 1 : t < 2 ? 0 : t < 20 ? +bits[Math.floor(t) - 2] : t < 20.6 ? 0 : 1;
                const scl = t => t < 1.5 ? 1 : t < 2 ? 0 : t < 20 ? +(t % 1 > .3 && t % 1 < .75) : t < 20.3 ? 0 : 1;
                g.font = 'bold 11px sans-serif';
                g.textAlign = 'center';
                [
                    ['SDA', sda, 40, '--pblue'],
                    ['SCL', scl, 110, '--pred']
                ].forEach(([name, fn, y, color]) => {
                    g.fillStyle = col(color);
                    g.fillText(name, 22, y + 22);
                    g.strokeStyle = col(color);
                    g.lineWidth = 2;
                    g.beginPath();
                    for (let t = 0; t <= 21; t += .025) g[t ? 'lineTo' : 'moveTo'](X(t), y + (fn(t) ? 0 : 36));
                    g.stroke();
                });
                g.fillStyle = col('--pmuted');
                [...bits].forEach((b, i) => g.fillText(i === 8 || i === 17 ? 'ACK' : b, X(i + 2.5), 24));
                g.fillText('START', X(1.2), 170);
                g.fillText('ADDRESS + W', X(6), 170);
                g.fillText('DATA', X(15), 170);
                g.fillText('STOP', X(20.5), 170);
                const t = calm ? 0 : now / 3600 % 1 * 21;
                g.strokeStyle = col('--ptext');
                g.lineWidth = 1;
                g.beginPath();
                g.moveTo(X(t), 30);
                g.lineTo(X(t), 155);
                g.stroke();
            }

            // 3D: Arduino Uno, four wires, and the LCD
            let draw3d = () => {};
            try {
                const T = THREE,
                    box = $('stage');
                const renderer = new T.WebGLRenderer({
                    antialias: true,
                    alpha: true
                });
                renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
                box.appendChild(renderer.domElement);
                const scene = new T.Scene(),
                    cam = new T.PerspectiveCamera(38, 1, .1, 100),
                    world = new T.Group();
                scene.add(world, new T.AmbientLight(0xffffff, .7));
                const sun = new T.DirectionalLight(0xffffff, .7);
                sun.position.set(3, 8, 6);
                scene.add(sun);
                const mat = color => new T.MeshStandardMaterial({
                    color,
                    metalness: .3,
                    roughness: .5
                });
                const put = (geo, m, x, y, z) => {
                    const o = new T.Mesh(geo, m);
                    o.position.set(x, y, z);
                    world.add(o);
                    return o;
                };
                const B = (x, y, z) => new T.BoxGeometry(x, y, z),
                    V = p => new T.Vector3(...p);
                const dark = mat(0x1f2937),
                    metal = mat(0xcbd5e1);

                put(B(2.2, .2, 2.6), mat(0x00878f), -3.1, .15, .1);
                put(B(.7, .45, .7), metal, -3.8, .45, -.65);
                put(B(.5, .2, 1.3), dark, -2.85, .35, .25);
                put(B(.15, .3, 2), dark, -2.15, .4, .2);
                put(B(5.2, 2.4, .2), mat(0x166534), 2, 1.5, 0);
                put(B(4.7, 1.7, .12), dark, 2, 1.5, .14);
                put(B(2, 1.8, .2), mat(0x1e3a8a), .4, 1.5, -.22);
                put(B(.5, .5, .15), mat(0x2563eb), .8, 1.5, -.38); // contrast screw

                const screen = document.createElement('canvas');
                screen.width = 640;
                screen.height = 180;
                const sg = screen.getContext('2d'),
                    texture = new T.CanvasTexture(screen);
                put(new T.PlaneGeometry(4.4, 1.24), new T.MeshBasicMaterial({
                    map: texture
                }), 2, 1.5, .21);

                const tag = (text, x, y, z) => {
                    const c = document.createElement('canvas');
                    c.width = 256;
                    c.height = 64;
                    const g = c.getContext('2d');
                    g.fillStyle = '#0f172acc';
                    g.fillRect(0, 0, 256, 64);
                    g.fillStyle = '#fff';
                    g.font = 'bold 34px sans-serif';
                    g.textAlign = 'center';
                    g.fillText(text, 128, 44);
                    const o = new T.Sprite(new T.SpriteMaterial({
                        map: new T.CanvasTexture(c),
                        depthTest: false
                    }));
                    o.position.set(x, y, z);
                    o.scale.set(1.3, .325, 1);
                    world.add(o);
                };
                const wires = [
                        ['GND', 0x111111, .9, -1.7, .7],
                        ['5V', 0xef4444, .5, -1.45, 1.2],
                        ['SDA A4', 0x3b82f6, 0, -1.2, 1.7],
                        ['SCL A5', 0xfacc15, -.5, -.95, 2.2]
                    ]
                    .map(([name, color, z, x, y]) => {
                        const path = new T.CurvePath(),
                            m = mat(color);
                        const pts = [
                            [-2.15, .45, z],
                            [x, .45, z],
                            [x, y, z],
                            [x, y, -.3],
                            [-.6, y, -.3]
                        ];
                        pts.forEach((p, i) => {
                            put(new T.SphereGeometry(.06, 8, 8), m, ...p);
                            if (!i) return;
                            const line = new T.LineCurve3(V(pts[i - 1]), V(p));
                            path.add(line);
                            put(new T.TubeGeometry(line, 1, .05, 8), m, 0, 0, 0);
                        });
                        tag(name, -2.6, y + .35, z);
                        return path;
                    });
                tag('ARDUINO UNO', -3.3, .9, 1.7);
                tag('16x2 LCD', 2.6, 3.1, 0);
                const dots = Array.from({
                    length: 10
                }, (_, i) => put(new T.SphereGeometry(.1, 10, 10), new T.MeshBasicMaterial({
                    color: 0x67e8f9
                }), 0, 0, 0));

                let yaw = -.2,
                    drag = null;
                box.addEventListener('pointerdown', e => {
                    drag = e.clientX;
                    box.setPointerCapture(e.pointerId);
                });
                box.addEventListener('pointermove', e => {
                    if (drag !== null) {
                        yaw += (e.clientX - drag) * .01;
                        drag = e.clientX;
                    }
                });
                for (const n of ['pointerup', 'pointercancel']) box.addEventListener(n, () => drag = null);

                draw3d = now => {
                    // Characters appear one by one, as they are sent
                    const typed = calm ? 32 : Math.floor((now - start) / 90);
                    const shift = $('scroll').checked && !calm ? Math.floor(Math.max(0, now - start) / 400) % 40 : 0;
                    const lit = $('light').checked,
                        key = lines.join('|') + typed + shift + lit;
                    if (key !== drawn) {
                        drawn = key;
                        sg.fillStyle = lit ? '#1d4ed8' : '#0b1b3a';
                        sg.fillRect(0, 0, 640, 180);
                        sg.font = 'bold 44px monospace';
                        sg.textAlign = 'center';
                        lines.forEach((line, row) => {
                            const memory = line.padEnd(40, ' ');
                            for (let i = 0; i < 16; i++) {
                                const at = (i + shift) % 40;
                                sg.fillStyle = '#ffffff18';
                                sg.fillRect(i * 39 + 10, row * 80 + 15, 35, 68);
                                if (row * 16 + at < typed) {
                                    sg.fillStyle = lit ? '#fff' : '#475569';
                                    sg.fillText(memory[at], i * 39 + 27, row * 80 + 65);
                                }
                            }
                        });
                        texture.needsUpdate = true;
                    }
                    const w = box.clientWidth,
                        h = box.clientHeight;
                    renderer.setSize(w, h, false);
                    cam.aspect = w / h;
                    cam.updateProjectionMatrix();
                    const dist = Math.max(12, 17 / cam.aspect);
                    cam.position.set(0, dist * .3, dist);
                    cam.lookAt(0, 1.3, 0);
                    world.rotation.y += (yaw - world.rotation.y) * .12;
                    dots.forEach((d, i) => {
                        d.visible = !calm;
                        d.position.copy(wires[2 + i % 2].getPointAt((now / 2500 + Math.floor(i / 2) / 5) % 1));
                    });
                    renderer.render(scene, cam);
                };
            } catch (e) {
                $('stage').textContent = '3D view is unavailable on this device.';
            }

            ['line1', 'line2', 'addr', 'light', 'scroll'].forEach(id => $(id).addEventListener('input', read));
            $('send').addEventListener('click', read);
            $('copy').addEventListener('click', () => {
                const done = text => {
                    $('copy').textContent = text;
                    setTimeout(() => $('copy').textContent = 'Copy', 1500);
                };
                if (!navigator.clipboard) return done('Select the text');
                navigator.clipboard.writeText($('code').textContent).then(() => done('Copied'), () => done('Select the text'));
            });

            function frame(now) {
                if (now - last > 30) {
                    last = now;
                    signal(now);
                    draw3d(now);
                }
                requestAnimationFrame(frame);
            }
            read();
            requestAnimationFrame(frame);
        })();
    </script>

    <?php include 'globals/scripts.php'; ?>
</body>

</html>