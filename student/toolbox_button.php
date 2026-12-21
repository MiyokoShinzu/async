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
                    <h2>Push Button Input</h2>
                    <p>Press the button and see how the Arduino reads it.</p>
                </div>
            </div>

            <div class="btp">
                <div class="btp-card btp-controls">
                    <button type="button" id="press">Hold to press</button>
                    <label>Wiring <select id="wiring">
                            <option value="up">Internal pull-up</option>
                            <option value="down">External pull-down (10 kΩ)</option>
                        </select></label>
                    <label>LED behavior <select id="mode">
                            <option value="hold">On while pressed</option>
                            <option value="toggle">Toggle on each press</option>
                        </select></label>
                    <label class="btp-check">Debounce (30 ms) <input type="checkbox" id="debounce" checked></label>
                    <div class="btp-reading">D2 reads <strong id="reading"></strong> LED <strong id="ledState"></strong></div>
                </div>

                <div class="btp-output">
                    <div class="btp-card">
                        <div class="btp-head">3D wiring <small>drag to rotate</small></div>
                        <div id="stage"></div>
                    </div>
                    <div class="btp-card">
                        <div class="btp-head">Contact bounce <small id="bounceInfo">press the button</small></div>
                        <canvas id="bounce"></canvas>
                    </div>
                    <div class="btp-card">
                        <div class="btp-head">Timeline <small>blue: D2, red: LED</small></div>
                        <canvas id="timeline"></canvas>
                    </div>
                    <div class="btp-card">
                        <div class="btp-head">Arduino Uno sketch <button type="button" id="copy">Copy</button></div>
                        <pre id="code"></pre>
                        <p class="btp-note" id="note"></p>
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

        .btp {
            display: grid;
            grid-template-columns: 290px minmax(0, 1fr);
            gap: 16px;
            align-items: start;
            color: var(--ptext)
        }

        .btp-card {
            background: var(--pbg);
            border: 1px solid var(--pline);
            border-radius: 12px;
            overflow: hidden
        }

        .btp-output {
            display: grid;
            gap: 14px;
            min-width: 0
        }

        .btp-controls {
            padding: 16px;
            display: grid;
            gap: 14px
        }

        .btp label {
            display: block;
            font-size: .75rem;
            font-weight: 600;
            margin: 0
        }

        .btp select,
        .btp button {
            height: 40px;
            padding: 0 10px;
            border: 1px solid var(--pline);
            border-radius: 8px;
            background: var(--pbg);
            color: var(--ptext);
            font: inherit
        }

        .btp select {
            display: block;
            width: 100%;
            margin-top: 6px
        }

        .btp button {
            cursor: pointer;
            font-weight: 700
        }

        .btp #press {
            height: 90px;
            font-size: 1.1rem;
            border: 2px solid var(--pblue);
            touch-action: none;
            user-select: none;
            -webkit-user-select: none
        }

        .btp #press.down {
            background: var(--pblue);
            color: #fff;
            transform: scale(.97)
        }

        .btp .btp-check {
            display: flex;
            justify-content: space-between
        }

        .btp-reading {
            font-size: .8rem
        }

        .btp-reading strong {
            margin-right: 12px;
            color: var(--pblue)
        }

        .btp-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            border-bottom: 1px solid var(--pline);
            font-size: .85rem;
            font-weight: 700
        }

        .btp-head small {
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

        #bounce,
        #timeline {
            display: block;
            width: 100%;
            height: 150px
        }

        #code {
            margin: 0;
            padding: 16px;
            overflow-x: auto;
            font-size: .75rem;
            line-height: 1.6;
            color: var(--ptext)
        }

        .btp-note {
            margin: 0;
            padding: 12px 16px;
            border-top: 1px solid var(--pline);
            font-size: .75rem;
            color: var(--pmuted)
        }

        @media(max-width:900px) {
            .btp {
                grid-template-columns: 1fr
            }
        }
    </style>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script>
        (() => {
            const $ = id => document.getElementById(id);
            let pressed = false,
                toggled = false,
                edges = [];
            const history = [];
            const up = () => $('wiring').value === 'up';
            const pinHigh = () => up() ? !pressed : pressed;
            const ledOn = () => $('mode').value === 'hold' ? pressed : toggled;

            // A real switch chatters for a few milliseconds on every press and release
            function setPressed(value) {
                if (value === pressed) return;
                pressed = value;
                $('press').classList.toggle('down', value);
                const extra = Math.floor(Math.random() * 3); // extra bounce pairs: 0 to 2
                edges = [3];
                for (let i = 0; i < extra * 2; i++) edges.push(edges[i] + 1 + Math.random() * 2.5);
                // How many "new press" edges the sketch would count
                const counted = $('debounce').checked ? (value ? 1 : 0) : (value ? extra + 1 : extra);
                if ($('mode').value === 'toggle' && counted % 2) toggled = !toggled;
                $('bounceInfo').textContent = `${value ? 'Press' : 'Release'}: ${edges.length} edges, ${counted} press(es) counted`;
            }

            function read() {
                const toggle = $('mode').value === 'toggle',
                    deb = $('debounce').checked;
                const active = up() ? 'LOW' : 'HIGH',
                    idle = up() ? 'HIGH' : 'LOW';
                const head = `const int BUTTON_PIN = 2;
const int LED_PIN = 13;
`;
                const setup = `
void setup() {
  pinMode(BUTTON_PIN, ${up() ? 'INPUT_PULLUP' : 'INPUT'});
  pinMode(LED_PIN, OUTPUT);
}
`;
                let body;
                if (!toggle && !deb) body = `${setup}
void loop() {
  digitalWrite(LED_PIN, digitalRead(BUTTON_PIN) == ${active});
}`;
                else {
                    const action = toggle ?
                        `    if (stable == ${active}) {\n      ledOn = !ledOn;\n      digitalWrite(LED_PIN, ledOn);\n    }` :
                        `    digitalWrite(LED_PIN, stable == ${active});`;
                    body = `
int stable = ${idle};
int lastReading = ${idle};
unsigned long changedAt = 0;
${toggle ? 'bool ledOn = false;\n' : ''}${setup}
void loop() {
  int reading = digitalRead(BUTTON_PIN);
  if (reading != lastReading) changedAt = millis();
  lastReading = reading;

  if (${deb ? 'millis() - changedAt > 30 && ' : ''}reading != stable) {
    stable = reading;
${action}
  }
}`;
                }
                $('code').textContent = head + body;
                $('note').textContent = up() ?
                    'Wiring: D2 → button → GND (pressed reads LOW). D13 → 220 Ω → LED → GND.' :
                    'Wiring: 5V → button → D2, with 10 kΩ from D2 to GND (pressed reads HIGH). D13 → 220 Ω → LED → GND.';
            }

            // Draw one or more digital traces
            function plot(id, span, traces, left, right) {
                const c = $(id),
                    w = c.clientWidth,
                    h = c.clientHeight,
                    dpr = devicePixelRatio || 1;
                if (c.width !== Math.round(w * dpr)) {
                    c.width = Math.round(w * dpr);
                    c.height = Math.round(h * dpr);
                }
                const g = c.getContext('2d'),
                    css = getComputedStyle(document.documentElement);
                g.setTransform(dpr, 0, 0, dpr, 0, 0);
                g.clearRect(0, 0, w, h);
                g.font = '11px sans-serif';
                g.fillStyle = css.getPropertyValue('--pmuted');
                g.fillText(left, 10, h - 6);
                g.fillText(right, w - 45, h - 6);
                traces.forEach(([color, fn], row) => {
                    const height = (h - 30) / traces.length;
                    g.strokeStyle = css.getPropertyValue(color).trim();
                    g.lineWidth = 2;
                    g.beginPath();
                    for (let x = 0; x <= w - 20; x++) g[x ? 'lineTo' : 'moveTo'](10 + x, row * height + (fn(x / (w - 20) * span) ? 8 : height - 4));
                    g.stroke();
                });
            }

            // 3D: Arduino, button on D2, LED on D13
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

                put(B(9, .2, 5.2), mat(0x14532d), -.2, -.1, .3);
                put(B(2.2, .2, 2.8), mat(0x00878f), -3.1, .15, 0);
                put(B(.7, .45, .7), metal, -3.8, .45, -.7);
                put(B(.5, .2, 1.3), dark, -2.85, .35, .1);
                put(B(.15, .3, 2.2), dark, -2.15, .35, 0);

                const wire = (color, pts, parent) => pts.forEach((p, i) => {
                    const m = mat(color);
                    put(new T.SphereGeometry(.06, 8, 8), m, ...p, parent);
                    if (i) put(new T.TubeGeometry(new T.LineCurve3(V(pts[i - 1]), V(p)), 1, .05, 8), m, 0, 0, 0, parent);
                });
                const resistor = (x, z, alongX, parent) => {
                    const o = put(C(.17, .17, .8), mat(0xd6b88a), x, alongX ? .45 : .3, z, parent);
                    o.rotation[alongX ? 'z' : 'x'] = Math.PI / 2;
                };
                // LED branch
                wire(0xfacc15, [
                    [-2.15, .45, -.9],
                    [-1.6, .45, -1.1],
                    [2.1, .45, -1.1],
                    [2.1, .8, -1.1]
                ]);
                resistor(.4, -1.1, true);
                wire(0x050505, [
                    [2.7, .8, -1.1],
                    [2.7, .08, -1.1],
                    [3.6, .08, -1.1],
                    [3.6, .08, 2.1],
                    [-1.5, .08, 2.1],
                    [-1.5, .45, 1],
                    [-2.15, .45, 1]
                ]);
                // Button signal
                wire(0x38bdf8, [
                    [-2.15, .45, .2],
                    [-1, .45, .2],
                    [-1, .3, 1],
                    [-.5, .3, 1]
                ]);
                const pullUp = new T.Group(),
                    pullDown = new T.Group();
                world.add(pullUp, pullDown);
                wire(0x050505, [
                    [.5, .3, 1],
                    [1.2, .3, 1],
                    [1.2, .08, 2.1]
                ], pullUp);
                wire(0xef4444, [
                    [.5, .3, 1],
                    [1.2, .3, 1],
                    [1.2, 1, 1],
                    [-1.8, 1, .6],
                    [-2.15, .45, .6]
                ], pullDown);
                wire(0x050505, [
                    [-1, .3, 1],
                    [-1, .3, 2.1],
                    [-1, .08, 2.1]
                ], pullDown);
                resistor(-1, 1.55, false, pullDown);

                put(B(1, .4, 1), dark, 0, .3, 1);
                const cap = put(C(.3, .3, .35), mat(0xef4444), 0, .65, 1);

                const bulb = mat(0xfca5a5, {
                    transparent: true,
                    opacity: .85,
                    emissive: 0xff2222,
                    emissiveIntensity: 0
                });
                put(C(.5, .5, .7), bulb, 2.4, 1.3, -1.1);
                put(new T.SphereGeometry(.5, 32, 16, 0, 7, 0, Math.PI / 2), bulb, 2.4, 1.65, -1.1);
                for (const x of [2.1, 2.7]) put(C(.05, .05, .3), metal, x, .85, -1.1);
                const lamp = new T.PointLight(0xff3333, 0, 7);
                lamp.position.set(2.4, 2.2, -.5);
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
                    o.scale.set(1.3, .325, 1);
                    world.add(o);
                };
                tag('ARDUINO UNO', -3.3, 1.5, 0);
                tag('D13', -1.7, .9, -1.2);
                tag('D2', -1.4, .9, .3);
                tag('BUTTON', 0, 1.3, 1);
                tag('LED', 2.4, 2.6, -1.1);
                tag('GND', 2, .4, 2.4);

                // Drag to rotate; press the red cap directly
                let yaw = -.15,
                    drag = null;
                const ray = new T.Raycaster();
                box.addEventListener('pointerdown', e => {
                    const r = box.getBoundingClientRect();
                    ray.setFromCamera({
                        x: (e.clientX - r.left) / r.width * 2 - 1,
                        y: 1 - (e.clientY - r.top) / r.height * 2
                    }, cam);
                    if (ray.intersectObject(cap).length) setPressed(true);
                    else drag = e.clientX;
                    box.setPointerCapture(e.pointerId);
                });
                box.addEventListener('pointermove', e => {
                    if (drag !== null) {
                        yaw += (e.clientX - drag) * .01;
                        drag = e.clientX;
                    }
                });
                for (const n of ['pointerup', 'pointercancel']) box.addEventListener(n, () => {
                    drag = null;
                    setPressed(false);
                });

                draw3d = on => {
                    pullUp.visible = up();
                    pullDown.visible = !up();
                    cap.position.y = pressed ? .52 : .65;
                    bulb.emissiveIntensity = on ? 1.5 : 0;
                    lamp.intensity = on ? 3 : 0;
                    const w = box.clientWidth,
                        h = box.clientHeight;
                    renderer.setSize(w, h, false);
                    cam.aspect = w / h;
                    cam.updateProjectionMatrix();
                    const dist = Math.max(11.5, 15.5 / cam.aspect);
                    cam.position.set(0, dist * .6, dist * .9);
                    cam.lookAt(0, .4, .2);
                    world.rotation.y += (yaw - world.rotation.y) * .12;
                    renderer.render(scene, cam);
                };
            } catch (e) {
                $('stage').textContent = '3D view is unavailable on this device.';
            }

            const press = $('press');
            press.addEventListener('pointerdown', e => {
                press.setPointerCapture(e.pointerId);
                setPressed(true);
            });
            for (const n of ['pointerup', 'pointercancel', 'blur']) press.addEventListener(n, () => setPressed(false));
            press.addEventListener('keydown', e => {
                if (e.key === ' ' || e.key === 'Enter') {
                    e.preventDefault();
                    setPressed(true);
                }
            });
            press.addEventListener('keyup', e => {
                if (e.key === ' ' || e.key === 'Enter') setPressed(false);
            });
            ['wiring', 'mode', 'debounce'].forEach(id => $(id).addEventListener('change', () => {
                toggled = false;
                edges = [];
                read();
            }));
            $('copy').addEventListener('click', () => {
                const done = text => {
                    $('copy').textContent = text;
                    setTimeout(() => $('copy').textContent = 'Copy', 1500);
                };
                if (!navigator.clipboard) return done('Select the text');
                navigator.clipboard.writeText($('code').textContent).then(() => done('Copied'), () => done('Select the text'));
            });

            function frame(now) {
                const high = pinHigh(),
                    on = ledOn();
                $('reading').textContent = high ? 'HIGH' : 'LOW';
                $('ledState').textContent = on ? 'ON' : 'OFF';
                history.push([now, high, on]);
                while (history.length > 1 && history[1][0] < now - 5000) history.shift();
                const at = (t, i) => {
                    let v = history[0][i];
                    for (const s of history) {
                        if (s[0] > now - 5000 + t) break;
                        v = s[i];
                    }
                    return v;
                };
                // Before the final level, each edge flips the signal
                plot('bounce', 30, [
                    ['--pblue', t => high !== ((edges.length - edges.filter(e => e <= t).length) % 2 === 1)]
                ], '0 ms', '30 ms');
                plot('timeline', 5000, [
                    ['--pblue', t => at(t, 1)],
                    ['--pred', t => at(t, 2)]
                ], '5 s ago', 'now');
                draw3d(on);
                requestAnimationFrame(frame);
            }
            read();
            requestAnimationFrame(frame);
        })();
    </script>

    <?php include 'globals/scripts.php'; ?>
</body>

</html>