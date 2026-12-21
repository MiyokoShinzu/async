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
                    <h2>Potentiometer and Analog Input</h2>
                    <p>Turn the knob and follow the voltage into the Arduino.</p>
                </div>
            </div>

            <div class="pot">
                <div class="pot-card pot-controls">
                    <label>Knob position <b id="posOut"></b><input type="range" id="pos" min="0" max="100" step="0.1" value="50"></label>
                    <label class="pot-check">Simulate noise <input type="checkbox" id="noise"></label>
                    <label class="pot-check">Smooth (average 10 readings) <input type="checkbox" id="smooth"></label>
                    <div class="pot-readings">
                        <div>Wiper voltage<strong id="volts"></strong></div>
                        <div>analogRead(A0)<strong id="adc"></strong></div>
                        <div>analogWrite(D9)<strong id="pwm"></strong></div>
                    </div>
                </div>

                <div class="pot-output">
                    <div class="pot-card">
                        <div class="pot-head">3D wiring <small>drag to rotate</small></div>
                        <div id="stage"></div>
                    </div>
                    <div class="pot-card">
                        <div class="pot-head">A0 reading over time <small>0 to 1023</small></div>
                        <canvas id="graph"></canvas>
                    </div>
                    <div class="pot-card">
                        <div class="pot-head">Arduino Uno sketch <button type="button" id="copy">Copy</button></div>
                        <pre id="code"></pre>
                        <p class="pot-note">Wiring: outer legs to 5V and GND, middle leg (wiper) to A0. D9 → 220 Ω → LED → GND. Open the Serial Monitor at 9600 baud.</p>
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
            --pblue: #2563eb
        }

        html[data-theme="dark"] {
            --pbg: #151922;
            --pline: #2a3140;
            --ptext: #f1f5f9;
            --pmuted: #a8b0bf;
            --pblue: #60a5fa
        }

        .pot {
            display: grid;
            grid-template-columns: 290px minmax(0, 1fr);
            gap: 16px;
            align-items: start;
            color: var(--ptext)
        }

        .pot-card {
            background: var(--pbg);
            border: 1px solid var(--pline);
            border-radius: 12px;
            overflow: hidden
        }

        .pot-output {
            display: grid;
            gap: 14px;
            min-width: 0
        }

        .pot-controls {
            padding: 16px;
            display: grid;
            gap: 14px
        }

        .pot label {
            display: block;
            font-size: .75rem;
            font-weight: 600;
            margin: 0
        }

        .pot label b {
            float: right;
            color: var(--pblue)
        }

        .pot input[type=range] {
            display: block;
            width: 100%;
            margin-top: 10px;
            accent-color: var(--pblue)
        }

        .pot .pot-check {
            display: flex;
            justify-content: space-between;
            gap: 8px
        }

        .pot-readings {
            display: grid;
            gap: 8px
        }

        .pot-readings div {
            border: 1px solid var(--pline);
            border-radius: 10px;
            padding: 10px 12px;
            font-size: .72rem;
            color: var(--pmuted)
        }

        .pot-readings strong {
            display: block;
            font-size: 1.4rem;
            color: var(--ptext)
        }

        .pot button {
            height: 36px;
            padding: 0 12px;
            border: 1px solid var(--pline);
            border-radius: 8px;
            background: var(--pbg);
            color: var(--ptext);
            font: inherit;
            cursor: pointer
        }

        .pot-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            border-bottom: 1px solid var(--pline);
            font-size: .85rem;
            font-weight: 700
        }

        .pot-head small {
            color: var(--pmuted);
            font-weight: 500
        }

        #stage {
            position: relative;
            height: clamp(280px, 45vw, 430px);
            touch-action: pan-y;
            cursor: grab
        }

        #stage canvas {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%
        }

        #graph {
            display: block;
            width: 100%;
            height: 180px
        }

        #code {
            margin: 0;
            padding: 16px;
            overflow-x: auto;
            font-size: .75rem;
            line-height: 1.6;
            color: var(--ptext)
        }

        .pot-note {
            margin: 0;
            padding: 12px 16px;
            border-top: 1px solid var(--pline);
            font-size: .75rem;
            color: var(--pmuted)
        }

        @media(max-width:900px) {
            .pot {
                grid-template-columns: 1fr
            }
        }
    </style>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script>
        (() => {
            const $ = id => document.getElementById(id);
            const samples = [],
                history = [];
            let last = 0,
                value = 512;

            function sample() {
                let raw = +$('pos').value / 100 * 1023 + ($('noise').checked ? (Math.random() - .5) * 30 : 0);
                raw = Math.round(Math.min(1023, Math.max(0, raw)));
                samples.push(raw);
                if (samples.length > 10) samples.shift();
                value = $('smooth').checked ? Math.round(samples.reduce((a, b) => a + b) / samples.length) : raw;
                history.push(value);
                if (history.length > 150) history.shift();
                $('posOut').textContent = (+$('pos').value).toFixed(0) + '%';
                $('volts').textContent = (value * 5 / 1023).toFixed(2) + ' V';
                $('adc').textContent = value;
                $('pwm').textContent = value >> 2;
            }

            function code() {
                const read = $('smooth').checked ?
                    `  long total = 0;
  for (int i = 0; i < 10; i++) {
    total += analogRead(POT_PIN);
    delay(2);
  }
  int value = total / 10;` :
                    '  int value = analogRead(POT_PIN);        // 0 to 1023';
                $('code').textContent = `const int POT_PIN = A0;
const int LED_PIN = 9;

void setup() {
  pinMode(LED_PIN, OUTPUT);
  Serial.begin(9600);
}

void loop() {
${read}
  float volts = value * 5.0 / 1023.0;
  analogWrite(LED_PIN, value / 4);        // 0 to 255

  Serial.print(value);
  Serial.print("  ");
  Serial.println(volts);
  delay(100);
}`;
            }

            function graph() {
                const c = $('graph'),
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
                g.font = '11px sans-serif';
                g.fillStyle = col('--pmuted');
                g.strokeStyle = col('--pline');
                g.lineWidth = 1;
                for (const v of [0, 512, 1023]) {
                    const y = h - 14 - v / 1023 * (h - 28);
                    g.fillText(v, 8, y + 4);
                    g.beginPath();
                    g.moveTo(42, y);
                    g.lineTo(w - 10, y);
                    g.stroke();
                }
                g.strokeStyle = col('--pblue');
                g.lineWidth = 2;
                g.beginPath();
                history.forEach((v, i) => g[i ? 'lineTo' : 'moveTo'](42 + i / 149 * (w - 52), h - 14 - v / 1023 * (h - 28)));
                g.stroke();
            }

            // 3D: Arduino, potentiometer on A0, LED on D9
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
                scene.add(world, new T.AmbientLight(0xffffff, .65));
                const sun = new T.DirectionalLight(0xffffff, .8);
                sun.position.set(3, 8, 5);
                scene.add(sun);
                const mat = (color, o) => new T.MeshStandardMaterial(Object.assign({
                    color,
                    metalness: .3,
                    roughness: .5
                }, o));
                const put = (geo, m, x, y, z, parent = world) => {
                    const o = new T.Mesh(geo, m);
                    o.position.set(x, y, z);
                    parent.add(o);
                    return o;
                };
                const B = (x, y, z) => new T.BoxGeometry(x, y, z),
                    C = (a, b, h) => new T.CylinderGeometry(a, b, h, 32);
                const V = p => new T.Vector3(...p),
                    dark = mat(0x111827),
                    metal = mat(0xcbd5e1);

                put(B(9, .2, 5.4), mat(0x14532d), -.2, -.1, .2);
                put(B(2.2, .2, 2.8), mat(0x00878f), -3.1, .15, 0);
                put(B(.7, .45, .7), metal, -3.8, .45, -.7);
                put(B(.5, .2, 1.3), dark, -2.85, .35, .1);
                put(B(.15, .3, 2.2), dark, -2.15, .35, 0);

                const wire = (color, pts) => pts.forEach((p, i) => {
                    const m = mat(color);
                    put(new T.SphereGeometry(.06, 8, 8), m, ...p);
                    if (i) put(new T.TubeGeometry(new T.LineCurve3(V(pts[i - 1]), V(p)), 1, .05, 8), m, 0, 0, 0);
                });
                // Potentiometer legs at x = -.5 (5V), 0 (wiper), .5 (GND), z = 1.6
                wire(0xef4444, [
                    [-2.15, .45, .5],
                    [-1.6, .45, .5],
                    [-1.6, .6, 2.5],
                    [-.5, .6, 2.5],
                    [-.5, .3, 1.6]
                ]);
                wire(0x38bdf8, [
                    [-2.15, .45, 0],
                    [0, .45, 0],
                    [0, .3, 1.6]
                ]);
                wire(0x050505, [
                    [.5, .3, 1.6],
                    [.5, .08, 2.2],
                    [-1.9, .08, 2.2],
                    [-1.9, .45, .9],
                    [-2.15, .45, .9]
                ]);
                // LED on D9
                wire(0xfacc15, [
                    [-2.15, .45, -.9],
                    [-1.6, .45, -1.3],
                    [2.1, .45, -1.3],
                    [2.1, .8, -1.3]
                ]);
                wire(0x050505, [
                    [2.7, .8, -1.3],
                    [2.7, .08, -1.3],
                    [3.6, .08, -1.3],
                    [3.6, .08, 2.2],
                    [.5, .08, 2.2]
                ]);
                put(C(.17, .17, .8), mat(0xd6b88a), .4, .45, -1.3).rotation.z = Math.PI / 2;

                put(C(.75, .75, .55), mat(0x1e3a8a), 0, .5, 1.1);
                for (const x of [-.5, 0, .5]) put(B(.1, .1, .5), metal, x, .3, 1.45);
                const knob = new T.Group();
                knob.position.set(0, 1.1, 1.1);
                world.add(knob);
                put(C(.5, .55, .6), metal, 0, 0, 0, knob);
                put(B(.1, .08, .5), mat(0xef4444), 0, .32, -.25, knob);

                const bulb = mat(0xfca5a5, {
                    transparent: true,
                    opacity: .85,
                    emissive: 0xff2222,
                    emissiveIntensity: 0
                });
                put(C(.5, .5, .7), bulb, 2.4, 1.3, -1.3);
                put(new T.SphereGeometry(.5, 32, 16, 0, 7, 0, Math.PI / 2), bulb, 2.4, 1.65, -1.3);
                for (const x of [2.1, 2.7]) put(C(.05, .05, .3), metal, x, .85, -1.3);
                const lamp = new T.PointLight(0xff3333, 0, 7);
                lamp.position.set(2.4, 2.2, -.6);
                world.add(lamp);

                const tag = (text, x, y, z) => {
                    const c = document.createElement('canvas');
                    c.width = 256;
                    c.height = 64;
                    const g = c.getContext('2d');
                    g.fillStyle = '#0f172a';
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
                    o.scale.set(1.2, .3, 1);
                    world.add(o);
                };
                tag('ARDUINO UNO', -3.3, 1.5, 0);
                tag('D9', -1.6, .9, -1.4);
                tag('A0', -1, .85, 0);
                tag('5V', -1.2, 1, 2.5);
                tag('GND', 1.8, .4, 2.5);
                tag('POT 10k', 0, 2, 1.1);
                tag('LED', 2.4, 2.6, -1.3);

                let yaw = -.15,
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

                draw3d = () => {
                    // 270 degrees of travel, like a real single-turn pot
                    knob.rotation.y = (.5 - $('pos').value / 100) * Math.PI * 1.5;
                    const glow = (value >> 2) / 255;
                    bulb.emissiveIntensity = glow * 1.5;
                    lamp.intensity = glow * 3;
                    const w = box.clientWidth,
                        h = box.clientHeight;
                    renderer.setSize(w, h, false);
                    cam.aspect = w / h;
                    cam.updateProjectionMatrix();
                    const dist = Math.max(11.5, 15.5 / cam.aspect);
                    cam.position.set(0, dist * .65, dist * .85);
                    cam.lookAt(0, .3, .2);
                    world.rotation.y += (yaw - world.rotation.y) * .12;
                    renderer.render(scene, cam);
                };
            } catch (e) {
                $('stage').textContent = '3D view is unavailable on this device.';
            }

            $('smooth').addEventListener('change', code);
            $('copy').addEventListener('click', () => {
                const done = text => {
                    $('copy').textContent = text;
                    setTimeout(() => $('copy').textContent = 'Copy', 1500);
                };
                if (!navigator.clipboard) return done('Select the text');
                navigator.clipboard.writeText($('code').textContent).then(() => done('Copied'), () => done('Select the text'));
            });

            function frame(now) {
                if (now - last > 50) {
                    last = now;
                    sample();
                    graph();
                }
                draw3d();
                requestAnimationFrame(frame);
            }
            sample();
            code();
            requestAnimationFrame(frame);
        })();
    </script>

    <?php include 'globals/scripts.php'; ?>
</body>

</html>