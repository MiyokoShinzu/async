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
                    <h2>Digital Output: LED and Buzzer</h2>
                    <p>Switch an Arduino pin HIGH or LOW and watch what it drives.</p>
                </div>
            </div>

            <div class="dig">
                <div class="dig-card dig-controls">
                    <label>Component <select id="part">
                            <option value="led">LED</option>
                            <option value="buzzer">Active buzzer</option>
                        </select></label>
                    <label>Digital pin <select id="pin"></select></label>
                    <label>Mode <select id="mode">
                            <option value="blink">Blink</option>
                            <option value="sos">SOS pattern</option>
                            <option value="manual">Manual</option>
                        </select></label>
                    <label>HIGH time (ms) <input type="number" id="high" min="50" value="500"></label>
                    <label>LOW time (ms) <input type="number" id="low" min="50" value="500"></label>
                    <label>SOS unit time (ms) <input type="number" id="unit" min="50" value="200"></label>
                    <button type="button" id="toggle">Set HIGH</button>
                    <label class="dig-check">Buzzer sound in browser <input type="checkbox" id="sound"></label>
                </div>

                <div class="dig-output">
                    <div class="dig-card">
                        <div class="dig-head">3D wiring <span id="state">LOW</span></div>
                        <div id="stage"></div>
                    </div>
                    <div class="dig-card">
                        <div class="dig-head">Pin voltage <small id="info"></small></div>
                        <canvas id="scope"></canvas>
                    </div>
                    <div class="dig-card">
                        <div class="dig-head">Arduino Uno sketch <button type="button" id="copy">Copy</button></div>
                        <pre id="code"></pre>
                        <p class="dig-note" id="wiring"></p>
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

        .dig {
            display: grid;
            grid-template-columns: 290px minmax(0, 1fr);
            gap: 16px;
            align-items: start;
            color: var(--ptext)
        }

        .dig-card {
            background: var(--pbg);
            border: 1px solid var(--pline);
            border-radius: 12px;
            overflow: hidden
        }

        .dig-output {
            display: grid;
            gap: 14px;
            min-width: 0
        }

        .dig-controls {
            padding: 16px;
            display: grid;
            gap: 14px
        }

        .dig label {
            display: block;
            font-size: .75rem;
            font-weight: 600;
            margin: 0
        }

        .dig input:not([type=checkbox]),
        .dig select,
        .dig button {
            height: 40px;
            padding: 0 10px;
            border: 1px solid var(--pline);
            border-radius: 8px;
            background: var(--pbg);
            color: var(--ptext);
            font: inherit
        }

        .dig input:not([type=checkbox]),
        .dig select {
            display: block;
            width: 100%;
            margin-top: 6px
        }

        .dig input:disabled,
        .dig button:disabled {
            opacity: .45
        }

        .dig .dig-check {
            display: flex;
            justify-content: space-between
        }

        .dig button {
            cursor: pointer;
            font-weight: 700
        }

        .dig button:not(:disabled):hover {
            background: var(--pblue);
            color: #fff
        }

        .dig-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            border-bottom: 1px solid var(--pline);
            font-size: .85rem;
            font-weight: 700
        }

        .dig-head small {
            color: var(--pmuted);
            font-weight: 500
        }

        #state {
            padding: 2px 12px;
            border-radius: 99px;
            background: var(--pline)
        }

        #state.on {
            background: var(--pblue);
            color: #fff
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

        #scope {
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

        .dig-note {
            margin: 0;
            padding: 12px 16px;
            border-top: 1px solid var(--pline);
            font-size: .75rem;
            color: var(--pmuted)
        }

        @media(max-width:900px) {
            .dig {
                grid-template-columns: 1fr
            }
        }
    </style>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script>
        (() => {
            const $ = id => document.getElementById(id);
            for (let p = 2; p <= 13; p++) $('pin').add(new Option('D' + p, p, false, p === 8));
            let manual = false,
                start = 0,
                audio = null,
                gain = null;
            const history = [];

            // SOS as [level, units]
            const sos = [];
            [1, 1, 1, 3, 3, 3, 1, 1, 1].forEach((u, i) => sos.push([true, u], [false, i === 8 ? 7 : i === 2 || i === 5 ? 3 : 1]));
            const ms = id => Math.max(+$(id).value || 50, 50);

            function level(now) {
                const mode = $('mode').value;
                if (mode === 'manual') return manual;
                if (mode === 'blink') return (now - start) % (ms('high') + ms('low')) < ms('high');
                let t = ((now - start) / ms('unit')) % sos.reduce((a, s) => a + s[1], 0);
                for (const [on, u] of sos) {
                    if (t < u) return on;
                    t -= u;
                }
                return false;
            }

            function read() {
                start = performance.now();
                const mode = $('mode').value,
                    pin = $('pin').value,
                    buzzer = $('part').value === 'buzzer';
                $('high').disabled = $('low').disabled = mode !== 'blink';
                $('unit').disabled = mode !== 'sos';
                $('toggle').disabled = mode !== 'manual';
                $('toggle').textContent = manual ? 'Set LOW' : 'Set HIGH';
                $('sound').disabled = !buzzer;
                const step = (v, wait) => `  digitalWrite(OUT_PIN, ${v});\n  delay(${wait});\n`;
                let loop;
                if (mode === 'manual') loop = `  digitalWrite(OUT_PIN, ${manual ? 'HIGH' : 'LOW'});\n`;
                else if (mode === 'blink') loop = step('HIGH', ms('high')) + step('LOW', ms('low'));
                else loop = sos.map(([on, u]) => step(on ? 'HIGH' : 'LOW', u * ms('unit'))).join('');
                $('code').textContent = `const int OUT_PIN = ${pin};  // ${buzzer ? 'active buzzer' : 'LED'}

void setup() {
  pinMode(OUT_PIN, OUTPUT);
}

void loop() {
${loop}}`;
                $('wiring').textContent = buzzer ?
                    `Wiring: D${pin} → buzzer (+). Buzzer (−) → GND. Check the buzzer's current: above about 20 mA, drive it through a transistor.` :
                    `Wiring: D${pin} → 220 Ω resistor → LED anode (long leg). LED cathode → GND. Current is about 14 mA for a 2 V LED.`;
            }

            function scope(now, on) {
                history.push([now, on]);
                while (history.length && history[0][0] < now - 5000) history.shift();
                const c = $('scope'),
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
                g.fillText('5 V', 10, 34);
                g.fillText('0 V', 10, h - 36);
                g.fillText('5 s ago', 40, h - 10);
                g.fillText('now', w - 30, h - 10);
                g.strokeStyle = col('--pblue');
                g.lineWidth = 2.5;
                g.beginPath();
                let previous = null;
                history.forEach(([t, v]) => {
                    const x = w - 14 - (now - t) / 5000 * (w - 54),
                        y = v ? 30 : h - 40;
                    if (previous === null) g.moveTo(x, y);
                    else {
                        g.lineTo(x, previous);
                        g.lineTo(x, y);
                    }
                    previous = y;
                });
                g.stroke();
            }

            // 3D: Arduino, resistor, LED or buzzer, signal and ground wires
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

                put(B(9, .2, 4.6), mat(0x14532d), -.2, -.1, 0);
                put(B(2.2, .2, 2.6), mat(0x00878f), -3.1, .15, 0);
                put(B(.7, .45, .7), metal, -3.8, .45, -.7);
                put(B(.5, .2, 1.3), dark, -2.85, .35, .15);
                put(B(.15, .3, 2), dark, -2.15, .4, .1);

                const path = new T.CurvePath();
                const wire = (color, pts) => pts.forEach((p, i) => {
                    const m = mat(color);
                    put(new T.SphereGeometry(.065, 8, 8), m, ...p);
                    if (!i) return;
                    const line = new T.LineCurve3(V(pts[i - 1]), V(p));
                    put(new T.TubeGeometry(line, 1, .055, 8), m, 0, 0, 0);
                });
                const signalPts = [
                    [-2.15, .45, -.5],
                    [-.9, .45, -.5],
                    [-.9, .45, 0],
                    [.3, .45, 0]
                ];
                const toPart = [
                    [1.5, .45, 0],
                    [2.4, .45, 0],
                    [2.4, .9, 0]
                ];
                const ground = [
                    [3, .9, 0],
                    [3, .08, 0],
                    [3, .08, 1.6],
                    [-1.7, .08, 1.6],
                    [-1.7, .45, .8],
                    [-2.15, .45, .8]
                ];
                wire(0xfacc15, signalPts);
                wire(0xfacc15, toPart);
                wire(0x050505, ground);
                const loop = [...signalPts, ...toPart, ...ground];
                loop.slice(1).forEach((p, i) => path.add(new T.LineCurve3(V(loop[i]), V(p))));

                // LED circuit uses a resistor; the buzzer connects directly
                const resistor = new T.Group(),
                    link = new T.Group(),
                    led = new T.Group(),
                    buzz = new T.Group();
                world.add(resistor, link, led, buzz);
                put(C(.22, .22, 1.2), mat(0xd6b88a), .9, .45, 0, resistor).rotation.z = Math.PI / 2;
                [0xef4444, 0xef4444, 0x78350f].forEach((c, i) => put(C(.23, .23, .1), mat(c), .6 + i * .25, .45, 0, resistor).rotation.z = Math.PI / 2);
                put(C(.055, .055, 1.2), mat(0xfacc15), .9, .45, 0, link).rotation.z = Math.PI / 2;

                const bulb = mat(0xfca5a5, {
                    transparent: true,
                    opacity: .85,
                    emissive: 0xff2222,
                    emissiveIntensity: 0
                });
                put(C(.55, .55, .8), bulb, 2.7, 1.45, 0, led);
                put(new T.SphereGeometry(.55, 32, 16, 0, 7, 0, Math.PI / 2), bulb, 2.7, 1.85, 0, led);
                for (const x of [2.4, 3]) put(C(.05, .05, .3), metal, x, .95, 0, led);
                const lamp = new T.PointLight(0xff3333, 0, 7);
                lamp.position.set(2.7, 2.3, .5);
                led.add(lamp);

                put(C(.85, .85, .8), dark, 2.7, 1.3, 0, buzz);
                put(C(.2, .2, .05), metal, 2.7, 1.72, 0, buzz);
                const rings = [0, 1, 2].map(() => {
                    const o = put(new T.TorusGeometry(1, .03, 8, 48), new T.MeshBasicMaterial({
                        color: 0x38bdf8,
                        transparent: true
                    }), 2.7, 1.8, 0, buzz);
                    o.rotation.x = Math.PI / 2;
                    return o;
                });

                let pinTag;
                const tag = (text, x, y, z) => {
                    const c = document.createElement('canvas');
                    c.width = 256;
                    c.height = 64;
                    const texture = new T.CanvasTexture(c);
                    const write = t => {
                        const g = c.getContext('2d');
                        g.clearRect(0, 0, 256, 64);
                        g.fillStyle = '#0f172a';
                        g.fillRect(0, 0, 256, 64);
                        g.fillStyle = '#fff';
                        g.font = 'bold 34px sans-serif';
                        g.textAlign = 'center';
                        g.fillText(t, 128, 44);
                        texture.needsUpdate = true;
                    };
                    write(text);
                    const o = new T.Sprite(new T.SpriteMaterial({
                        map: texture,
                        depthTest: false
                    }));
                    o.position.set(x, y, z);
                    o.scale.set(1.4, .35, 1);
                    world.add(o);
                    return write;
                };
                pinTag = tag('D8', -1.6, 1, -.5);
                tag('ARDUINO UNO', -3.2, 1.4, 0);
                tag('GND', 0, .45, 2);

                const charges = Array.from({
                    length: 16
                }, () => put(new T.SphereGeometry(.1, 8, 8), new T.MeshBasicMaterial({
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

                draw3d = (now, on) => {
                    const buzzer = $('part').value === 'buzzer';
                    buzz.visible = link.visible = buzzer;
                    led.visible = resistor.visible = !buzzer;
                    pinTag('D' + $('pin').value);
                    bulb.emissiveIntensity = on ? 1.5 : 0;
                    lamp.intensity = on ? 3 : 0;
                    rings.forEach((r, i) => {
                        const t = (now / 700 + i / 3) % 1;
                        r.visible = on;
                        r.scale.setScalar(.6 + t * 1.6);
                        r.material.opacity = 1 - t;
                    });
                    charges.forEach((c, i) => {
                        c.visible = on;
                        c.position.copy(path.getPointAt((now / 4000 + i / 16) % 1));
                    });
                    const w = box.clientWidth,
                        h = box.clientHeight;
                    renderer.setSize(w, h, false);
                    cam.aspect = w / h;
                    cam.updateProjectionMatrix();
                    const dist = Math.max(11, 15 / cam.aspect);
                    cam.position.set(0, dist * .5, dist);
                    cam.lookAt(0, .6, 0);
                    world.rotation.y += (yaw - world.rotation.y) * .12;
                    renderer.render(scene, cam);
                };
            } catch (e) {
                $('stage').textContent = '3D view is unavailable on this device.';
            }

            function beep(on) {
                if (gain) gain.gain.value = on && $('sound').checked && $('part').value === 'buzzer' ? .05 : 0;
            }
            // Browsers only allow sound after the person interacts
            $('sound').addEventListener('change', () => {
                if (audio || !$('sound').checked) return;
                const Context = window.AudioContext || window.webkitAudioContext;
                if (!Context) return;
                audio = new Context();
                const tone = audio.createOscillator();
                gain = audio.createGain();
                gain.gain.value = 0;
                tone.frequency.value = 2300;
                tone.connect(gain);
                gain.connect(audio.destination);
                tone.start();
            });
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) beep(false);
            });

            ['part', 'pin', 'mode', 'high', 'low', 'unit'].forEach(id => $(id).addEventListener('input', read));
            $('toggle').addEventListener('click', () => {
                manual = !manual;
                read();
            });
            $('copy').addEventListener('click', () => {
                const done = text => {
                    $('copy').textContent = text;
                    setTimeout(() => $('copy').textContent = 'Copy', 1500);
                };
                if (!navigator.clipboard) return done('Select the text');
                navigator.clipboard.writeText($('code').textContent).then(() => done('Copied'), () => done('Select the text'));
            });

            function frame(now) {
                const on = level(now);
                $('state').textContent = on ? 'HIGH' : 'LOW';
                $('state').classList.toggle('on', on);
                $('info').textContent = `D${$('pin').value} is ${on ? '5 V' : '0 V'}`;
                beep(on);
                scope(now, on);
                draw3d(now, on);
                requestAnimationFrame(frame);
            }
            read();
            requestAnimationFrame(frame);
        })();
    </script>

    <?php include 'globals/scripts.php'; ?>
</body>

</html>