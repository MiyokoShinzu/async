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
                    <label>Load
                        <select id="load">
                            <option value="led">LED brightness</option>
                            <option value="motor">DC motor speed</option>
                            <option value="servo">Servo position</option>
                        </select>
                    </label>
                    <label>Duty cycle <b id="dutyOut"></b><input type="range" id="duty" min="0" max="100" step="0.1" value="50"></label>
                    <label>Frequency (Hz) <input type="number" id="freq" min="1" max="100000" value="100"></label>
                    <label>Supply voltage (V) <input type="number" id="vs" min="1" max="48" value="5"></label>
                    <label>RC filter time constant (ms) <input type="number" id="tau" min="0.01" step="any" value="10"></label>
                    <label>Animation: seconds per cycle <b id="slowOut"></b><input type="range" id="slow" min="0.5" max="8" step="0.5" value="2"></label>
                    <label class="pwm-check">Show LED as the eye sees it <input type="checkbox" id="eye"></label>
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
                    <div class="pwm-stats" id="stats"></div>
                    <div class="pwm-card">
                        <div class="pwm-head">PWM signal <small>dashed line: average voltage</small></div>
                        <canvas id="wave"></canvas>
                    </div>
                    <div class="pwm-card">
                        <div class="pwm-head">RC filtered output <small>steady state</small></div>
                        <canvas id="filtered"></canvas>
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
        #filtered {
            display: block;
            width: 100%;
            height: 220px
        }

        @media(max-width:900px) {
            .pwm {
                grid-template-columns: 1fr
            }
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
                dir = 1,
                level = .5,
                spin = 0,
                s = {};

            function read() {
                const servo = $('load').value === 'servo';
                if (servo) $('freq').value = 50;
                $('freq').disabled = servo;
                const D = +$('duty').value / 100,
                    f = Math.max(+$('freq').value || 1, .1),
                    V = Math.max(+$('vs').value || 0, 0);
                const T = 1 / f,
                    on = D * T,
                    tau = Math.max(+$('tau').value || .01, .001) / 1000;
                const den = 1 - Math.exp(-T / tau);
                const hi = V * (1 - Math.exp(-on / tau)) / den,
                    lo = hi * Math.exp(-(T - on) / tau);
                const angle = Math.min(180, Math.max(0, (on * 1000 - 1) * 180));
                s = {
                    D,
                    V,
                    T,
                    on,
                    tau,
                    hi,
                    lo,
                    angle,
                    load: $('load').value
                };
                $('dutyOut').textContent = (D * 100).toFixed(1) + '%';
                $('slowOut').textContent = $('slow').value + ' s';
                const ms = t => (t * 1000).toFixed(3) + ' ms';
                const items = [
                    ['Period', ms(T)],
                    ['ON time', ms(on)],
                    ['OFF time', ms(T - on)],
                    ['Average voltage', (D * V).toFixed(2) + ' V'],
                    ['RMS voltage', (V * Math.sqrt(D)).toFixed(2) + ' V'],
                    ['Filter ripple', (hi - lo).toFixed(3) + ' V']
                ];
                if (servo) items.push(['Servo angle', angle.toFixed(0) + '°']);
                $('stats').innerHTML = items.map(([a, b]) => `<div>${a}<strong>${b}</strong></div>`).join('');
            }

            // Graphs: two periods with a moving time cursor
            function plot(id, value, average) {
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
                const X = p => 46 + p / 2 * (w - 60),
                    Y = v => h - 30 - v / (s.V || 1) * (h - 50);
                g.setTransform(dpr, 0, 0, dpr, 0, 0);
                g.clearRect(0, 0, w, h);
                g.font = '11px sans-serif';
                g.fillStyle = col('--pmuted');
                g.strokeStyle = col('--pline');
                g.lineWidth = 1;
                for (const k of [0, .5, 1]) {
                    g.beginPath();
                    g.moveTo(46, Y(k * s.V));
                    g.lineTo(w - 14, Y(k * s.V));
                    g.stroke();
                    g.textAlign = 'right';
                    g.fillText((k * s.V).toFixed(1) + ' V', 40, Y(k * s.V) + 4);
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
                if (average) {
                    g.setLineDash([6, 5]);
                    line(col('--pred'), 1.5, () => s.D * s.V);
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
            const rc = p => {
                const t = p * s.T;
                return t < s.on ? s.V + (s.lo - s.V) * Math.exp(-t / s.tau) : s.hi * Math.exp(-(t - s.on) / s.tau);
            };

            // 3D scene: battery, switching transistor, load, and current flow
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
                put(world, B(1.4, 1.6, 1.2), blue, -3.5, .8, 0);
                put(world, C(.2, .2, .3), metal, -3.5, 1.75, 0);
                put(world, B(1, 1.1, .4), dark, -.5, 1, 0);
                put(world, B(1, .5, .15), metal, -.5, 1.8, -.1);
                for (const x of [-.8, -.5, -.2]) put(world, C(.05, .05, .5), metal, x, .25, 0);
                const gate = put(world, new T.SphereGeometry(.16, 16, 16), new T.MeshBasicMaterial({
                    color: 0x475569
                }), -.5, 1, .3);

                const groups = {};
                for (const n of ['led', 'motor', 'servo']) {
                    groups[n] = new T.Group();
                    groups[n].position.x = 3;
                    world.add(groups[n]);
                }
                const bulb = mat(0xfca5a5, {
                    transparent: true,
                    opacity: .85,
                    emissive: 0xff2222,
                    emissiveIntensity: 0
                });
                put(groups.led, C(.7, .7, 1), bulb, 0, 1.1, 0);
                put(groups.led, new T.SphereGeometry(.7, 32, 16, 0, 7, 0, Math.PI / 2), bulb, 0, 1.6, 0);
                put(groups.led, C(.85, .85, .2), metal, 0, .55, 0);
                for (const x of [-.3, .3]) put(groups.led, C(.06, .06, .6), metal, x, .25, 0);
                const lamp = new T.PointLight(0xff3333, 0, 9);
                lamp.position.set(0, 2, .5);
                groups.led.add(lamp);
                put(groups.motor, C(.8, .8, 1.5), metal, 0, .95, -.3).rotation.x = Math.PI / 2;
                const fan = new T.Group();
                fan.position.set(0, .95, .75);
                groups.motor.add(fan);
                put(fan, C(.2, .2, .4), dark, 0, 0, 0).rotation.x = Math.PI / 2;
                for (let i = 0; i < 4; i++) {
                    const arm = new T.Group();
                    arm.rotation.z = i * Math.PI / 2;
                    fan.add(arm);
                    put(arm, B(.4, 1, .08), amber, 0, .65, 0).rotation.y = .5;
                }
                put(groups.servo, B(1.7, 1.2, 1), blue, 0, .65, 0);
                const horn = new T.Group();
                horn.position.set(0, 1.35, 0);
                groups.servo.add(horn);
                put(horn, C(.3, .3, .2), metal, 0, 0, 0);
                put(horn, B(1.5, .12, .25), amber, .6, .15, 0);

                const path = new T.CatmullRomCurve3([
                    [-3.5, 1.9, 0],
                    [-2, 2.6, 0],
                    [-.5, 2.1, 0],
                    [1, 2.8, 0],
                    [3, 2.7, 0],
                    [4.4, 1.2, 0],
                    [3, .15, 1.8],
                    [-.5, .15, 1.8],
                    [-3.5, .15, 1]
                ].map(p => new T.Vector3(...p)), true);
                put(world, new T.TubeGeometry(path, 160, .045, 8, true), amber, 0, 0, 0);
                const dot = new T.MeshBasicMaterial({
                    color: 0x67e8f9
                });
                const charges = Array.from({
                    length: 24
                }, () => put(world, new T.SphereGeometry(.11, 10, 10), dot, 0, 0, 0));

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
                    for (const n in groups) groups[n].visible = n === s.load;
                    gate.material.color.set(on ? 0x22d3ee : 0x475569);
                    const eye = $('eye').checked;
                    const glow = eye ? s.D : +on;
                    bulb.emissiveIntensity = glow * 1.3;
                    lamp.intensity = glow * 2.5;
                    level += (s.D - level) * Math.min(dt * 3, 1);
                    spin += dt * level * s.V * 3;
                    fan.rotation.z = -spin;
                    horn.rotation.y += (s.angle * Math.PI / 180 - horn.rotation.y) * Math.min(dt * 5, 1);
                    if (on) flow = (flow + dt * .12) % 1;
                    charges.forEach((c, i) => {
                        c.position.copy(path.getPointAt((flow + i / 24) % 1));
                        c.visible = on;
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
                const on = phase % 1 < s.D;
                $('state').textContent = on ? 'ON' : 'OFF';
                $('state').classList.toggle('on', on);
                draw3d(playing ? dt : 0, on);
                plot('wave', square, true);
                plot('filtered', rc, true);
                requestAnimationFrame(frame);
            }

            $('load').addEventListener('change', () => {
                const servo = $('load').value === 'servo',
                    d = $('duty');
                d.min = servo ? 5 : 0;
                d.max = servo ? 10 : 100;
                d.value = servo ? 7.5 : 50;
                if (!servo) $('freq').value = 100;
                read();
            });
            ['duty', 'freq', 'vs', 'tau', 'slow'].forEach(id => $(id).addEventListener('input', read));
            const label = () => $('play').textContent = playing ? 'Pause' : 'Play';
            $('play').addEventListener('click', () => {
                playing = !playing;
                label();
            });
            $('sweep').addEventListener('click', () => {
                sweeping = !sweeping;
                $('sweep').setAttribute('aria-pressed', sweeping);
            });
            label();
            read();
            requestAnimationFrame(frame);
        })();
    </script>

    <?php include 'globals/scripts.php'; ?>
</body>

</html>