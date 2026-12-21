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
                    <h2>Pulse Width Modulation</h2>
                    <p>Change the duty cycle and watch the circuit, load, and signals respond.</p>
                </div>
            </div>

            <div class="pwm">
                <div class="pwm-card pwm-controls">
                    <label>Duty cycle <b id="dutyOut"></b><input type="range" id="duty" min="0" max="100" step="0.1" value="50"></label>
                    <label>Frequency (Hz) <input type="number" id="freq" min="1" max="100000" value="490"></label>
                    <label>Arduino 5V supply (V) <input type="number" id="vs" value="5" readonly></label>
                    <label>Series resistor (Ω) <input type="number" id="res" min="1" value="220"></label>
                    <label>LED forward voltage (V) <input type="number" id="vf" min="0" step="0.1" value="2"></label>
                    <label>LED rated power (mW) <input type="number" id="rated" min="1" value="40"></label>
                    <label>Animation: seconds per cycle <b id="slowOut"></b><input type="range" id="slow" min="0.5" max="8" step="0.5" value="2"></label>
                    <label class="pwm-check">Show LED as the eye sees it <input type="checkbox" id="eye" checked></label>
                    <button type="button" id="replace" hidden>Replace LED</button>
                    <div class="pwm-buttons">
                        <button type="button" id="play">Pause</button>
                        <button type="button" id="sweep" aria-pressed="false">Auto sweep</button>
                    </div>
                </div>

                <div class="pwm-output">
                    <div class="pwm-card">
                        <div class="pwm-head">3D circuit <span id="state">ON</span></div>
                        <div id="stage">Drag to rotate</div>
                    </div>
                    <div id="alert" role="alert"></div>
                    <div class="pwm-main">
                        <div>Average voltage output<strong id="avgV"></strong></div>
                        <div>Average LED power<strong id="avgP"></strong></div>
                        <div>LED brightness<strong id="bright"></strong><span><i id="meter"></i></span></div>
                    </div>
                    <div class="pwm-stats" id="stats"></div>
                    <div class="pwm-card">
                        <div class="pwm-head">PWM signal <small>dashed line: average voltage</small></div>
                        <canvas id="wave"></canvas>
                    </div>
                    <div class="pwm-card">
                        <div class="pwm-head">LED power <small>dashed line: average power</small></div>
                        <canvas id="power"></canvas>
                    </div>
                    <div class="pwm-card">
                        <div class="pwm-head">Arduino Uno sketch <button type="button" id="copy">Copy</button></div>
                        <pre id="code"></pre>
                        <p class="pwm-note">Wiring: 5V → resistor → LED anode. LED cathode → MOSFET drain. Source → GND. D9 → gate, with 10 kΩ from gate to GND.</p>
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

        .pwm {
            display: grid;
            grid-template-columns: 290px minmax(0, 1fr);
            gap: 16px;
            align-items: start;
            color: var(--ptext)
        }

        .pwm-card {
            background: var(--pbg);
            border: 1px solid var(--pline);
            border-radius: 12px;
            overflow: hidden
        }

        .pwm-output {
            display: grid;
            gap: 14px;
            min-width: 0
        }

        .pwm-controls {
            padding: 16px;
            display: grid;
            gap: 14px
        }

        .pwm label {
            display: block;
            font-size: .75rem;
            font-weight: 600;
            margin: 0
        }

        .pwm label b {
            float: right;
            color: var(--pblue)
        }

        .pwm input:not([type=checkbox]),
        .pwm select {
            display: block;
            width: 100%;
            margin-top: 6px;
            accent-color: var(--pblue)
        }

        .pwm input[type=number],
        .pwm select,
        .pwm button {
            height: 40px;
            padding: 0 10px;
            border: 1px solid var(--pline);
            border-radius: 8px;
            background: var(--pbg);
            color: var(--ptext);
            font: inherit
        }

        .pwm .pwm-check {
            display: flex;
            justify-content: space-between;
            gap: 8px
        }

        .pwm-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px
        }

        .pwm button {
            cursor: pointer;
            font-weight: 700;
            transition: .25s
        }

        .pwm button:hover,
        .pwm button[aria-pressed=true] {
            background: var(--pblue);
            color: #fff
        }

        .pwm-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            border-bottom: 1px solid var(--pline);
            font-size: .85rem;
            font-weight: 700
        }

        .pwm-head small {
            color: var(--pmuted);
            font-weight: 500
        }

        #state {
            padding: 2px 12px;
            border-radius: 99px;
            background: var(--pline);
            transition: .2s
        }

        #state.on {
            background: var(--pblue);
            color: #fff
        }

        #stage {
            position: relative;
            height: clamp(280px, 45vw, 430px);
            touch-action: pan-y;
            cursor: grab;
            text-align: right;
            color: var(--pmuted);
            font-size: .7rem;
            padding: 8px 12px
        }

        #stage canvas {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%
        }

        .pwm-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(125px, 1fr));
            gap: 8px
        }

        .pwm-stats div {
            background: var(--pbg);
            border: 1px solid var(--pline);
            border-radius: 10px;
            padding: 10px 12px;
            font-size: .68rem;
            color: var(--pmuted)
        }

        .pwm-stats strong {
            display: block;
            font-size: .9rem;
            color: var(--ptext)
        }

        #wave,
        #power {
            display: block;
            width: 100%;
            height: 220px
        }

        @media(max-width:900px) {
            .pwm {
                grid-template-columns: 1fr
            }
        }

        .pwm-main {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 8px
        }

        .pwm-main>div {
            background: var(--pbg);
            border: 1px solid var(--pblue);
            border-radius: 12px;
            padding: 14px;
            font-size: .72rem;
            color: var(--pmuted)
        }

        .pwm-main strong {
            display: block;
            font-size: 1.6rem;
            color: var(--ptext)
        }

        .pwm-main span {
            display: block;
            height: 6px;
            border-radius: 9px;
            background: var(--pline);
            overflow: hidden
        }

        .pwm-main i {
            display: block;
            height: 100%;
            background: var(--pred)
        }

        #alert {
            padding: 12px 16px;
            border-radius: 10px;
            background: var(--pred);
            color: #fff;
            font-size: .82rem;
            font-weight: 700
        }

        #alert:empty {
            display: none
        }

        .pwm button[hidden] {
            display: none
        }

        #code {
            margin: 0;
            padding: 16px;
            overflow-x: auto;
            font-size: .75rem;
            line-height: 1.6;
            color: var(--ptext)
        }

        .pwm-note {
            margin: 0;
            padding: 12px 16px;
            border-top: 1px solid var(--pline);
            font-size: .75rem;
            color: var(--pmuted)
        }
    </style>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script>
        (() => {
            const $ = id => document.getElementById(id);
            let phase = 0,
                last = 0,
                playing = !matchMedia('(prefers-reduced-motion: reduce)').matches;
            let sweeping = false,
                burned = false,
                heat = 0,
                dir = 1,
                s = {};

            function read() {
                const D = +$('duty').value / 100,
                    f = Math.max(+$('freq').value || 1, .1),
                    V = Math.max(+$('vs').value || 0, 0);
                const R = Math.max(+$('res').value || 1, 1),
                    Vf = Math.max(+$('vf').value || 0, 0);
                const T = 1 / f,
                    on = D * T;
                const I = burned ? 0 : Math.max(0, V - Vf) / R; // a burnt LED is an open circuit
                const P = I > 0 ? Vf * I : 0; // LED power while ON
                s = {
                    D,
                    V,
                    T,
                    on,
                    I,
                    P,
                    glow: I > 0 ? D : 0
                };
                $('dutyOut').textContent = (D * 100).toFixed(1) + '%';
                $('slowOut').textContent = $('slow').value + ' s';
                const mw = w => (w * 1000).toFixed(2) + ' mW',
                    ms = t => (t * 1000).toFixed(3) + ' ms';
                $('avgV').textContent = (D * V).toFixed(2) + ' V';
                $('avgP').textContent = mw(D * P);
                $('bright').textContent = (s.glow * 100).toFixed(0) + '%';
                $('meter').style.width = s.glow * 100 + '%';
                const items = [
                    ['Period', ms(T)],
                    ['ON time', ms(on)],
                    ['OFF time', ms(T - on)],
                    ['Peak current', (I * 1000).toFixed(2) + ' mA'],
                    ['Average current', (D * I * 1000).toFixed(2) + ' mA'],
                    ['Resistor avg. power', mw(D * I * I * R)],
                    ['Total avg. power', mw(D * V * I)],
                    ['RMS voltage', (V * Math.sqrt(D)).toFixed(2) + ' V']
                ];
                sketch();
                $('stats').innerHTML = items.map(([a, b]) => `<div>${a}<strong>${b}</strong></div>`).join('');
            }

            function sketch() {
                const clock = 16000000,
                    f = Math.min(Math.max(+$('freq').value || 1, 1), 100000);
                const [n, bits] = [
                    [1, '_BV(CS10)'],
                    [8, '_BV(CS11)'],
                    [64, '_BV(CS11) | _BV(CS10)'],
                    [256, '_BV(CS12)'],
                    [1024, '_BV(CS12) | _BV(CS10)']
                ]
                .find(([n]) => clock / (n * f) <= 65536);
                const top = Math.round(clock / (n * f)) - 1,
                    compare = Math.round(s.D * (top + 1)) - 1;
                let body;
                if (compare < 0) body = '  digitalWrite(LED_PIN, LOW);   // 0% duty: always off';
                else if (compare >= top) body = '  digitalWrite(LED_PIN, HIGH);  // 100% duty: always on';
                else body = `  // Timer1 fast PWM on D9, ${(clock / (n * (top + 1))).toFixed(2)} Hz
  TCCR1A = _BV(COM1A1) | _BV(WGM11);
  TCCR1B = _BV(WGM13) | _BV(WGM12) | ${bits};
  ICR1 = ${top};     // sets the frequency
  OCR1A = ${compare};    // sets the duty cycle`;
                $('code').textContent = `// Duty cycle: ${(s.D * 100).toFixed(1)}%
const int LED_PIN = 9;

void setup() {
  pinMode(LED_PIN, OUTPUT);
${body}
}

void loop() {
  // The hardware keeps the PWM running
}`;
            }
            $('copy').addEventListener('click', () => {
                const done = text => {
                    $('copy').textContent = text;
                    setTimeout(() => $('copy').textContent = 'Copy', 1500);
                };
                if (!navigator.clipboard) return done('Select the text');
                navigator.clipboard.writeText($('code').textContent).then(() => done('Copied'), () => done('Select the text'));
            });

            // Graphs: two periods with a moving time cursor
            function plot(id, value, average, max, unit) {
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
                const col = n => css.getPropertyValue(n).trim();
                const X = p => 60 + p / 2 * (w - 74),
                    Y = v => h - 30 - v / (max || 1) * (h - 50);
                g.setTransform(dpr, 0, 0, dpr, 0, 0);
                g.clearRect(0, 0, w, h);
                g.font = '11px sans-serif';
                g.fillStyle = col('--pmuted');
                g.strokeStyle = col('--pline');
                g.lineWidth = 1;
                for (const k of [0, .5, 1]) {
                    g.beginPath();
                    g.moveTo(60, Y(k * max));
                    g.lineTo(w - 14, Y(k * max));
                    g.stroke();
                    g.textAlign = 'right';
                    g.fillText((k * max).toFixed(1) + ' ' + unit, 54, Y(k * max) + 4);
                }
                g.textAlign = 'center';
                for (const p of [0, 1, 2]) g.fillText((p * s.T * 1000).toPrecision(3) + ' ms', Math.min(X(p), w - 30), h - 10);
                const line = (color, width, fn) => {
                    g.strokeStyle = color;
                    g.lineWidth = width;
                    g.beginPath();
                    for (let i = 0; i <= 800; i++) {
                        const p = i / 400;
                        g[i ? 'lineTo' : 'moveTo'](X(p), Y(fn(p % 1)));
                    }
                    g.stroke();
                };
                line(col('--pblue'), 2.5, value);
                if (average !== null) {
                    g.setLineDash([6, 5]);
                    line(col('--pred'), 1.5, () => average);
                    g.setLineDash([]);
                }
                g.fillStyle = col('--pred');
                g.beginPath();
                g.arc(X(phase), Y(value(phase % 1)), 5, 0, 7);
                g.fill();
                g.strokeStyle = col('--pred');
                g.lineWidth = 1;
                g.beginPath();
                g.moveTo(X(phase), 12);
                g.lineTo(X(phase), h - 30);
                g.stroke();
            }
            const square = p => p < s.D ? s.V : 0;
            const power = p => p < s.D ? s.P * 1000 : 0;

            // 3D scene: Arduino, switching transistor, LED, and current flow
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
                    metalness: .4,
                    roughness: .45
                }, o));
                const put = (parent, geo, m, x, y, z) => {
                    const o = new T.Mesh(geo, m);
                    o.position.set(x, y, z);
                    parent.add(o);
                    return o;
                };
                const B = (x, y, z) => new T.BoxGeometry(x, y, z),
                    C = (a, b, h) => new T.CylinderGeometry(a, b, h, 32);
                const dark = mat(0x1f2937),
                    metal = mat(0xcbd5e1, {
                        metalness: .8
                    }),
                    blue = mat(0x2563eb),
                    amber = mat(0xf59e0b);

                put(world, B(10, .25, 5), mat(0x14532d), 0, -.15, 0);
                put(world, B(2.2, .2, 2.6), mat(0x00878f), -3.1, .15, .1); // Arduino board
                put(world, B(.7, .45, .7), metal, -3.8, .45, -.65); // USB port
                put(world, B(.5, .2, 1.3), dark, -2.85, .35, .25); // ATmega328P
                for (const x of [-4.05, -2.15]) put(world, B(.15, .3, 2), dark, x, .4, .2); // pin headers
                put(world, B(1, 1.1, .4), dark, -.5, 1, 0);
                put(world, B(1, .5, .15), metal, -.5, 1.8, -.1);
                for (const x of [-.8, -.5, -.2]) put(world, C(.05, .05, .5), metal, x, .25, 0);
                const gate = put(world, new T.SphereGeometry(.16, 16, 16), new T.MeshBasicMaterial({
                    color: 0x475569
                }), -.5, 1, .3);

                const led = new T.Group();
                led.position.x = 3;
                world.add(led);
                const bulb = mat(0xfca5a5, {
                    transparent: true,
                    opacity: .85,
                    emissive: 0xff2222,
                    emissiveIntensity: 0
                });
                put(led, C(.7, .7, 1), bulb, 0, 1.1, 0);
                put(led, new T.SphereGeometry(.7, 32, 16, 0, 7, 0, Math.PI / 2), bulb, 0, 1.6, 0);
                put(led, C(.85, .85, .2), metal, 0, .55, 0);
                for (const x of [-.3, .3]) put(led, C(.06, .06, .6), metal, x, .25, 0);
                const lamp = new T.PointLight(0xff3333, 0, 9);
                lamp.position.set(0, 2, .5);
                led.add(lamp);
                const halo = new T.MeshBasicMaterial({
                    color: 0xff3333,
                    transparent: true,
                    opacity: 0,
                    blending: T.AdditiveBlending,
                    depthWrite: false
                });
                const halos = [1.1, 1.5, 2].map(r => put(led, new T.SphereGeometry(r, 32, 24), halo, 0, 1.4, 0));
                // Low-side switch: V+ -> resistor -> LED -> MOSFET drain, source -> GND
                const V3 = p => new T.Vector3(...p);
                const wire = (color, pts) => pts.forEach((p, i) => {
                    const m = mat(color, {
                        metalness: .1
                    });
                    put(world, new T.SphereGeometry(.065, 10, 10), m, ...p);
                    if (!i) return;
                    const a = V3(pts[i - 1]),
                        d = V3(p).sub(a);
                    const seg = put(world, C(.055, .055, d.length()), m, 0, 0, 0);
                    seg.position.copy(a).addScaledVector(d, .5);
                    seg.quaternion.setFromUnitVectors(new T.Vector3(0, 1, 0), d.normalize());
                });
                const red = 0xef4444,
                    black = 0x050505;
                wire(red, [
                    [-3.5, .3, -.8],
                    [-3.5, 2.8, -.8],
                    [-3.5, 2.8, -1.5],
                    [.9, 2.8, -1.5]
                ]); // Arduino 5V to resistor
                wire(red, [
                    [2.1, 2.8, -1.5],
                    [3.3, 2.8, -1.5],
                    [3.3, .12, -1.5],
                    [3.3, .12, 0]
                ]); // resistor to LED anode
                wire(0x38bdf8, [
                    [2.7, .45, 0],
                    [2.7, .45, .8],
                    [-.5, .45, .8],
                    [-.5, .45, 0]
                ]); // LED cathode to drain
                wire(black, [
                    [-.2, .08, 0],
                    [-.2, .08, 1.8],
                    [-3.5, .08, 1.8],
                    [-3.5, .3, 1.1]
                ]); // source to Arduino GND
                wire(0xfacc15, [
                    [-2.15, .3, 0],
                    [-.8, .3, 0]
                ]); // D9 to gate
                put(world, C(.22, .22, 1.2), mat(0xd6b88a), 1.5, 2.8, -1.5).rotation.z = Math.PI / 2;
                [0xef4444, 0xef4444, 0x78350f].forEach((c, i) => // resistor bands
                    put(world, C(.23, .23, .1), mat(c), 1.2 + i * .25, 2.8, -1.5).rotation.z = Math.PI / 2);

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
                    o.scale.set(1.5, .375, 1);
                    world.add(o);
                };
                tag('5V', -3.5, 3.2, -.8);
                tag('RESISTOR', 1.5, 3.3, -1.5);
                tag('LED', 3, 3.2, 0);
                tag('MOSFET', -.5, 2.35, 0);
                tag('ARDUINO UNO', -3.2, 1.2, .2);
                tag('D9', -1.6, .75, 0);
                tag('GND', -2.7, .3, 2.3);

                const path = new T.CurvePath();
                const loop = [
                    [-3.5, .3, -.8],
                    [-3.5, 2.8, -.8],
                    [-3.5, 2.8, -1.5],
                    [3.3, 2.8, -1.5],
                    [3.3, .12, -1.5],
                    [3.3, .12, 0],
                    [3.3, .55, 0],
                    [2.7, .55, 0],
                    [2.7, .45, 0],
                    [2.7, .45, .8],
                    [-.5, .45, .8],
                    [-.5, .45, 0],
                    [-.2, .45, 0],
                    [-.2, .08, 0],
                    [-.2, .08, 1.8],
                    [-3.5, .08, 1.8],
                    [-3.5, .3, 1.1],
                    [-3.5, .3, -.8]
                ];
                loop.slice(1).forEach((p, i) => path.add(new T.LineCurve3(V3(loop[i]), V3(p))));
                const dot = new T.MeshBasicMaterial({
                    color: 0x67e8f9
                });
                const charges = Array.from({
                    length: 24
                }, () => put(world, new T.SphereGeometry(.11, 10, 10), dot, 0, 0, 0));

                const smoke = Array.from({
                    length: 14
                }, (_, i) => {
                    const o = put(led, new T.SphereGeometry(.3, 12, 12), new T.MeshBasicMaterial({
                        color: 0x9ca3af,
                        transparent: true,
                        depthWrite: false
                    }), 0, 2, 0);
                    o.userData.t = i / 14;
                    return o;
                });
                let yaw = -.25,
                    drag = null,
                    flow = 0;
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

                draw3d = (dt, on) => {
                    const w = box.clientWidth,
                        h = box.clientHeight;
                    renderer.setSize(w, h, false);
                    cam.aspect = w / h;
                    cam.updateProjectionMatrix();
                    const dist = Math.max(11.5, 16 / cam.aspect);
                    cam.position.set(0, dist * .45, dist);
                    cam.lookAt(0, .9, 0);
                    world.rotation.y += (yaw - world.rotation.y) * .12;
                    gate.material.color.set(on ? 0x22d3ee : 0x475569);
                    const glow = $('eye').checked ? s.glow : (on && s.I > 0 ? 1 : 0);
                    bulb.emissiveIntensity = glow * 1.5;
                    lamp.intensity = glow * 3.5;
                    halo.opacity = glow * .13;
                    halos.forEach(h => h.scale.setScalar(.6 + glow * .4));
                    bulb.color.set(burned ? 0x1c1917 : 0xfca5a5);
                    if (!burned && heat > 0) {
                        bulb.emissive.set(0xff7a00);
                        bulb.emissiveIntensity = 1.5 + Math.random();
                    } else bulb.emissive.set(0xff2222);
                    smoke.forEach((o, i) => {
                        o.visible = burned;
                        const t = o.userData.t = (o.userData.t + dt * .35) % 1;
                        o.position.set(Math.sin(t * 7 + i) * t * .7, 1.9 + t * 2.6, Math.cos(i) * t * .5);
                        o.scale.setScalar(.4 + t * 1.6);
                        o.material.opacity = .55 * (1 - t);
                    });
                    if (on) flow = (flow + dt * .12) % 1;
                    charges.forEach((c, i) => {
                        c.position.copy(path.getPointAt((flow + i / 24) % 1));
                        c.visible = on && s.I > 0;
                    });
                    renderer.render(scene, cam);
                };
            } catch (e) {
                $('stage').textContent = '3D view is unavailable on this device. The graphs still work.';
            }

            function frame(now) {
                const dt = Math.min((now - last) / 1000 || 0, .05);
                last = now;
                if (sweeping && playing) {
                    let d = +$('duty').value + dir * dt * 15;
                    const min = +$('duty').min,
                        max = +$('duty').max;
                    if (d >= max || d <= min) {
                        dir *= -1;
                        d = Math.min(max, Math.max(min, d));
                    }
                    $('duty').value = d;
                    read();
                }
                if (playing) phase = (phase + dt / +$('slow').value) % 2;
                const rated = Math.max(+$('rated').value || 1, 1),
                    avg = s.D * s.P * 1000;
                const over = !burned && avg > rated;
                heat = over ? heat + dt : Math.max(0, heat - dt);
                if (heat >= 1) {
                    burned = true;
                    heat = 0;
                    read();
                }
                const message = burned ? 'LED burnt out. Lower the power, then replace the LED.' :
                    over ? `Overheating: ${avg.toFixed(1)} mW is above the ${rated} mW rating.` : '';
                if ($('alert').textContent !== message) $('alert').textContent = message;
                $('replace').hidden = !burned;
                const on = phase % 1 < s.D;
                $('state').textContent = on ? 'ON' : 'OFF';
                $('state').classList.toggle('on', on);
                draw3d(playing ? dt : 0, on);
                plot('wave', square, s.D * s.V, s.V, 'V');
                plot('power', power, s.D * s.P * 1000, s.P * 1000, 'mW');
                requestAnimationFrame(frame);
            }

            ['duty', 'freq', 'vs', 'res', 'vf', 'slow'].forEach(id => $(id).addEventListener('input', read));
            const label = () => $('play').textContent = playing ? 'Pause' : 'Play';
            $('play').addEventListener('click', () => {
                playing = !playing;
                label();
            });
            $('sweep').addEventListener('click', () => {
                sweeping = !sweeping;
                $('sweep').setAttribute('aria-pressed', sweeping);
            });
            $('replace').addEventListener('click', () => {
                burned = false;
                heat = 0;
                read();
            });
            label();
            read();
            requestAnimationFrame(frame);
        })();
    </script>

    <?php include 'globals/scripts.php'; ?>
</body>

</html>