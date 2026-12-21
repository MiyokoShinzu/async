<?php
session_start();
if (($_SESSION["logged_in"] ?? false) !== true || ($_SESSION["user"]["access"] ?? "") !== "student") {
    header("Location: ../login.php");
    exit;
}
require_once "../src/connection.php";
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
$fullName = trim($firstName . " " . ($middleInitial ? $middleInitial . ". " : "") . $lastName . ($extensionName ? " " . $extensionName : ""));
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
                    <h2>Arduino Uno 3D Circuit Builder</h2>
                    <p>Drag components, connect their terminals in 3D, and write Arduino sketches.</p>
                </div>
            </div>
            <section class="circuit-app">
                <div class="circuit-toolbar">
                    <div><b>3D Circuit Workspace</b><small>Drag parts to move · click two terminals to connect · drag empty space to rotate</small></div>
                    <div class="toolbar-actions">
                        <button id="reset" type="button">Reset layout</button><button id="clear" type="button">Clear wires</button>
                        <button id="run" class="primary" type="button">▶ Run simulation</button><button id="stop" type="button" disabled>■ Stop</button>
                    </div>
                </div>
                <div class="workspace">
                    <aside class="panel palette">
                        <h3>Components<small>Only supported parts</small></h3>
                        <button data-add="uno"> <i class="board-icon">UNO</i><span><b>Arduino Uno</b><small>R3 board</small></span></button>
                        <button data-add="led"><i class="led-icon"></i><span><b>LED</b><small>Anode / cathode</small></span></button>
                        <button data-add="resistor"><i class="res-icon"></i><span><b>Resistor</b><small>220 Ω</small></span></button>
                        <button data-add="pot"><i class="pot-icon"></i><span><b>Potentiometer</b><small>10 kΩ · 3 terminals</small></span></button>
                        <button data-add="button"><i class="btn-icon"></i><span><b>Push button</b><small>4 terminals</small></span></button>
                        <button data-add="buzzer"><i class="buzz-icon"></i><span><b>Buzzer</b><small>Positive / negative</small></span></button>
                        <div class="palette-note"><b>Wiring</b>
                            <ol>
                                <li>Click a gold terminal.</li>
                                <li>Click a second terminal.</li>
                                <li>A 3D wire joins them.</li>
                            </ol>
                        </div>
                        <label class="wire-choice">Wire color<select id="wireColor">
                                <option value="#dc4545">Red · Power</option>
                                <option value="#20252e">Black · Ground</option>
                                <option value="#e5b52b">Yellow · Signal</option>
                                <option value="#2388df">Blue · Signal</option>
                                <option value="#22a06b">Green · Signal</option>
                            </select></label>
                    </aside>
                    <section class="panel scene-panel">
                        <h3>3D Circuit <small id="sceneStatus">Select a terminal to connect</small><span class="view-buttons"><button id="angle">3D</button><button id="top">Top</button><button id="fit">Fit</button></span></h3>
                        <div id="stage"></div>
                        <div class="scene-foot"><span>Gold dots are connection terminals.</span><span>Scroll to zoom · drag parts to move</span></div>
                    </section>
                    <aside class="panel editor-panel">
                        <h3>Arduino sketch <small>Arduino C++ · Uno</small></h3>
                        <label class="example-label">Load example<select id="example">
                                <option value="blink">Blink LED</option>
                                <option value="pot">Potentiometer controls LED</option>
                                <option value="button">Button controls LED</option>
                                <option value="buzzer">Button activates buzzer</option>
                                <option value="combo">Pot + button + buzzer</option>
                            </select></label>
                        <textarea id="code" spellcheck="false" aria-label="Arduino sketch editor"></textarea>
                        <div class="editor-buttons"><button id="copy" type="button">Copy code</button><span id="status">Stopped</span></div>
                        <div class="serial"><b>Serial Monitor</b><button id="clearSerial" type="button">Clear</button>
                            <pre id="serial">Ready. Choose an example or edit the sketch, then run simulation.</pre>
                        </div>
                        <p class="sim-note">Learning simulator for common Arduino patterns. It does not compile or upload C++ firmware. Use Arduino IDE to verify and upload sketches to a physical Uno.</p>
                    </aside>
                </div>
                <div class="bottom-panels">
                    <section class="panel">
                        <h3>Component inspector <small id="selectedName">Arduino Uno</small></h3>
                        <div id="inspector">Select a component to inspect its terminals.</div>
                    </section>
                    <section class="panel">
                        <h3>Wiring list <small id="wireCount">0 connections</small></h3>
                        <div id="wireList">No wires yet.</div>
                    </section>
                    <section class="panel">
                        <h3>Live controls <small>Simulator inputs and outputs</small></h3>
                        <div class="live-row"><label for="potValue">Potentiometer value</label><b id="potOut">512</b><input id="potValue" type="range" min="0" max="1023" value="512"></div>
                        <div class="live-row"><label>Push button</label><button id="pressButton" type="button" aria-pressed="false">Not pressed</button></div>
                        <div class="live-row"><label>Analog input A0</label><b id="a0out">512</b></div>
                        <div class="live-row"><label>LED output</label><b id="ledOut">OFF</b></div>
                        <div class="live-row"><label>Buzzer</label><b id="buzzerOut">OFF</b></div>
                    </section>
                </div>
            </section>
        </div>
    </main>
    <style>
        :root {
            --cbg: #fff;
            --csoft: #f6f8fb;
            --cline: #e1e7ef;
            --ctext: #182235;
            --cmuted: #66758a;
            --cblue: #2563eb
        }

        html[data-theme=dark] {
            --cbg: #151922;
            --csoft: #202735;
            --cline: #303949;
            --ctext: #edf2f8;
            --cmuted: #a8b3c3;
            --cblue: #75adff
        }

        .circuit-app {
            display: grid;
            gap: 13px;
            color: var(--ctext);
            min-width: 0
        }

        .circuit-toolbar,
        .panel {
            background: var(--cbg);
            border: 1px solid var(--cline);
            border-radius: 11px
        }

        .circuit-toolbar {
            padding: 11px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap
        }

        .circuit-toolbar b {
            font-size: .88rem
        }

        .circuit-toolbar small {
            display: block;
            color: var(--cmuted);
            font-size: .68rem;
            margin-top: 3px
        }

        .toolbar-actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap
        }

        .circuit-app button,
        .circuit-app select {
            font: inherit
        }

        .circuit-app button {
            border: 1px solid var(--cline);
            border-radius: 7px;
            background: var(--cbg);
            color: var(--ctext);
            padding: 7px 10px;
            font-size: .72rem;
            cursor: pointer
        }

        .circuit-app button:disabled {
            opacity: .45;
            cursor: not-allowed
        }

        .circuit-app button.primary {
            background: #2563eb;
            color: white;
            border-color: #2563eb
        }

        .workspace {
            display: grid;
            grid-template-columns: 190px minmax(300px, 1fr) minmax(280px, 350px);
            gap: 12px;
            align-items: stretch
        }

        .panel {
            overflow: hidden;
            min-width: 0
        }

        .panel h3 {
            margin: 0;
            padding: 12px 13px;
            border-bottom: 1px solid var(--cline);
            font-size: .83rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            flex-wrap: wrap
        }

        .panel h3 small {
            display: block;
            color: var(--cmuted);
            font-size: .66rem;
            font-weight: 400;
            margin-left: auto
        }

        .palette {
            padding-bottom: 10px
        }

        .palette h3 {
            display: block
        }

        .palette h3 small {
            margin: 3px 0 0
        }

        .palette>button {
            display: grid;
            grid-template-columns: 34px 1fr;
            align-items: center;
            gap: 8px;
            width: calc(100% - 14px);
            margin: 4px 7px;
            padding: 7px;
            text-align: left;
            border-color: transparent
        }

        .palette>button:hover {
            background: var(--csoft);
            border-color: var(--cline)
        }

        .palette>button b,
        .palette>button small {
            display: block
        }

        .palette>button b {
            font-size: .73rem
        }

        .palette>button small {
            font-size: .62rem;
            color: var(--cmuted);
            margin-top: 2px
        }

        .palette i {
            width: 31px;
            height: 29px;
            border-radius: 6px;
            display: grid;
            place-items: center;
            background: var(--csoft);
            font-style: normal
        }

        .board-icon {
            background: #087e87 !important;
            color: white;
            font-size: 9px;
            font-weight: bold
        }

        .led-icon:after {
            content: "";
            width: 12px;
            height: 17px;
            border-radius: 8px 8px 4px 4px;
            background: #ef4444;
            box-shadow: 0 0 8px #f87171
        }

        .res-icon:after {
            content: "";
            width: 23px;
            height: 9px;
            border-radius: 3px;
            background: #d6b878
        }

        .pot-icon:after {
            content: "";
            width: 19px;
            height: 19px;
            border-radius: 50%;
            background: #254d91;
            border: 2px solid #9ca3af
        }

        .btn-icon:after {
            content: "";
            width: 18px;
            height: 13px;
            border-radius: 4px;
            background: #252a33;
            border: 2px solid #999
        }

        .buzz-icon:after {
            content: "";
            width: 19px;
            height: 19px;
            border-radius: 50%;
            background: #252a33;
            border: 2px solid #888
        }

        .palette-note {
            margin: 9px 10px;
            padding: 9px;
            background: var(--csoft);
            border-radius: 8px;
            color: var(--cmuted);
            font-size: .66rem
        }

        .palette-note b {
            color: var(--ctext)
        }

        .palette-note ol {
            margin: 5px 0 0;
            padding-left: 17px;
            line-height: 1.6
        }

        .wire-choice {
            display: grid;
            gap: 5px;
            margin: 0 10px;
            color: var(--cmuted);
            font-size: .67rem
        }

        .wire-choice select,
        .example-label select {
            padding: 7px;
            border: 1px solid var(--cline);
            border-radius: 6px;
            background: var(--cbg);
            color: var(--ctext)
        }

        .scene-panel h3 {
            justify-content: flex-start
        }

        .scene-panel h3 small {
            margin-left: 0
        }

        .view-buttons {
            margin-left: auto;
            display: flex;
            gap: 4px
        }

        #stage {
            height: clamp(420px, 48vw, 610px);
            min-height: 380px;
            background: radial-gradient(ellipse, #f3f7fc, #e5ebf3);
            touch-action: none;
            cursor: grab
        }

        html[data-theme=dark] #stage {
            background: radial-gradient(ellipse, #263244, #111827)
        }

        #stage canvas {
            display: block;
            width: 100%;
            height: 100%
        }

        .scene-foot {
            padding: 9px 12px;
            display: flex;
            justify-content: space-between;
            gap: 8px;
            flex-wrap: wrap;
            border-top: 1px solid var(--cline);
            font-size: .63rem;
            color: var(--cmuted)
        }

        .editor-panel {
            display: flex;
            flex-direction: column
        }

        .example-label {
            display: grid;
            gap: 5px;
            margin: 10px 11px 0;
            color: var(--cmuted);
            font-size: .67rem
        }

        #code {
            width: calc(100% - 22px);
            height: 350px;
            min-height: 260px;
            resize: vertical;
            margin: 9px 11px 0;
            padding: 11px;
            border: 1px solid var(--cline);
            border-radius: 7px;
            background: var(--csoft);
            color: var(--ctext);
            font: 11px/1.55 Consolas, monospace;
            tab-size: 2;
            white-space: pre
        }

        #code:focus {
            outline: 2px solid #2563eb33;
            border-color: var(--cblue)
        }

        .editor-buttons {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 7px 11px;
            color: var(--cmuted);
            font-size: .65rem
        }

        .serial {
            margin: 4px 11px 0;
            border: 1px solid var(--cline);
            border-radius: 7px;
            overflow: hidden
        }

        .serial b {
            font-size: .68rem
        }

        .serial>button {
            float: right;
            border: 0;
            color: var(--cblue)
        }

        #serial {
            margin: 0;
            padding: 9px;
            min-height: 65px;
            max-height: 115px;
            overflow: auto;
            white-space: pre-wrap;
            color: var(--cmuted);
            font: 10px/1.5 Consolas, monospace
        }

        .sim-note {
            margin: 9px 11px 12px;
            font-size: .62rem;
            color: var(--cmuted);
            line-height: 1.5
        }

        .bottom-panels {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 12px
        }

        .bottom-panels #inspector,
        .bottom-panels #wireList {
            padding: 11px;
            min-height: 90px;
            color: var(--cmuted);
            font-size: .69rem
        }

        .pinchips {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-top: 8px
        }

        .pinchip {
            padding: 4px 6px;
            background: var(--csoft);
            border: 1px solid var(--cline);
            border-radius: 5px;
            font-size: .63rem
        }

        .wire-item {
            display: flex;
            justify-content: space-between;
            gap: 7px;
            padding: 6px;
            margin-bottom: 5px;
            background: var(--csoft);
            border-radius: 6px
        }

        .wire-item span {
            overflow-wrap: anywhere
        }

        .wire-item button {
            padding: 2px 5px;
            color: #dc4545
        }

        .live-row {
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: center;
            gap: 8px;
            padding: 8px 11px;
            border-bottom: 1px solid var(--cline);
            font-size: .68rem
        }

        .live-row:last-child {
            border: 0
        }

        .live-row label {
            color: var(--cmuted)
        }

        .live-row input {
            grid-column: 1/-1;
            width: 100%;
            accent-color: var(--cblue)
        }

        @media(max-width:1250px) {
            .workspace {
                grid-template-columns: 180px minmax(0, 1fr)
            }

            .editor-panel {
                grid-column: 1/-1
            }

            .bottom-panels {
                grid-template-columns: 1fr 1fr
            }
        }

        @media(max-width:760px) {

            .workspace,
            .bottom-panels {
                grid-template-columns: 1fr
            }

            .editor-panel {
                grid-column: auto
            }

            #stage {
                height: 390px;
                min-height: 330px
            }

            .circuit-toolbar {
                align-items: flex-start
            }
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script>
        (() => {
            "use strict";
            const $ = id => document.getElementById(id),
                stage = $("stage");
            if (!window.THREE) {
                stage.textContent = "Three.js could not load. Check your internet connection.";
                return
            }
            const T = THREE,
                scene = new T.Scene(),
                camera = new T.PerspectiveCamera(42, 1, .1, 100),
                renderer = new T.WebGLRenderer({
                    antialias: true,
                    alpha: true
                });
            renderer.setPixelRatio(Math.min(devicePixelRatio || 1, 2));
            stage.appendChild(renderer.domElement);
            scene.add(new T.HemisphereLight(0xffffff, 0x8795a8, 1.2));
            const light = new T.DirectionalLight(0xffffff, 1);
            light.position.set(5, 9, 7);
            scene.add(light);
            const floor = new T.Mesh(new T.PlaneGeometry(30, 24), new T.MeshStandardMaterial({
                color: 0xe7edf5,
                roughness: .95
            }));
            floor.rotation.x = -Math.PI / 2;
            floor.position.y = -.22;
            scene.add(floor);
            const grid = new T.GridHelper(24, 24, 0xb5c2d2, 0xd5dde8);
            grid.position.y = -.21;
            scene.add(grid);
            const world = new T.Group(),
                wireGroup = new T.Group();
            scene.add(world, wireGroup);
            const mat = (c, e = {}) => new T.MeshStandardMaterial({
                    color: c,
                    roughness: .5,
                    metalness: .15,
                    ...e
                }),
                M = {
                    board: mat(0x087f87),
                    dark: mat(0x202833),
                    black: mat(0x111827),
                    metal: mat(0xbcc8d4, {
                        metalness: .8
                    }),
                    gold: mat(0xf2c14e, {
                        metalness: .7
                    }),
                    white: mat(0xf5f7fa),
                    red: mat(0xe33d45),
                    pot: mat(0x254d91),
                    res: mat(0xd6b878),
                    led: mat(0xef4444, {
                        emissive: 0x330000
                    }),
                    button: mat(0x262c35),
                    buzzer: mat(0x252a33)
                };
            const box = (x, y, z) => new T.BoxGeometry(x, y, z),
                cyl = (r, h, n = 24) => new T.CylinderGeometry(r, r, h, n);

            function mesh(g, m, p, parent) {
                let o = new T.Mesh(g, m);
                o.position.set(...p);
                o.castShadow = true;
                parent.add(o);
                return o
            }

            function label(parent, s, p) {
                let c = document.createElement("canvas");
                c.width = 384;
                c.height = 96;
                let x = c.getContext("2d");
                x.fillStyle = "#142033";
                x.fillRect(0, 0, 384, 96);
                x.fillStyle = "white";
                x.font = "bold 42px Arial";
                x.textAlign = "center";
                x.fillText(s, 192, 63);
                let sp = new T.Sprite(new T.SpriteMaterial({
                    map: new T.CanvasTexture(c),
                    depthTest: false
                }));
                sp.position.set(...p);
                sp.scale.set(1.2, .3, 1);
                parent.add(sp)
            }
            let parts = [],
                wires = [],
                counter = 1,
                selected = null,
                selectedPin = null,
                drag = null,
                orbit = null,
                yaw = .7,
                pitch = .55,
                dist = 15,
                runTimer = null;

            function addPin(root, id, name, pos) {
                let p = mesh(new T.SphereGeometry(.105, 14, 12), M.gold, pos, root);
                p.userData.pin = {
                    id,
                    name
                };
                p.userData.owner = root;
                root.userData.meta.pins.push({
                    id,
                    name,
                    mesh: p
                });
                return p
            }

            function makePart(type, id, pos) {
                let r = new T.Group(),
                    meta = {
                        id,
                        type,
                        name: type === "uno" ? "Arduino Uno R3" : ({
                            led: "LED",
                            resistor: "Resistor",
                            pot: "Potentiometer",
                            button: "Push button",
                            buzzer: "Buzzer"
                        } [type]),
                        pins: [],
                        value: type === "resistor" ? "220 Ω" : type === "pot" ? "10 kΩ" : ""
                    };
                r.userData.meta = meta;
                const pin = (n, p) => addPin(r, id + ":" + n, n, p);
                if (type === "uno") {
                    mesh(box(4.7, .22, 3.2), M.board, [0, 0, 0], r);
                    mesh(box(1.1, .3, 1), M.dark, [-1.4, .2, -.4], r);
                    mesh(box(.7, .32, .8), M.dark, [1.5, .2, .7], r);
                    mesh(box(.45, .4, .5), M.metal, [-2.1, .1, -.5], r);
                    label(r, "ARDUINO UNO", [0, .4, 0]);
                    const rows = [{
                        z: -1.43,
                        n: ["IOREF", "RESET", "3.3V", "5V", "GND", "GND", "VIN", "A0", "A1", "A2", "A3", "A4", "A5"],
                        x: -1.95,
                        d: .32
                    }, {
                        z: 1.43,
                        n: ["AREF", "GND", "13", "12", "11", "10", "9", "8", "7", "6", "5", "4", "3", "2", "TX", "RX"],
                        x: -2.15,
                        d: .28
                    }];
                    rows.forEach(row => row.n.forEach((n, i) => pin(n, [row.x + i * row.d, .24, row.z])));
                } else if (type === "led") {
                    mesh(cyl(.24, .4), M.led, [0, .3, 0], r);
                    mesh(new T.SphereGeometry(.24, 20, 12, 0, Math.PI * 2, 0, Math.PI / 2), M.led, [0, .5, 0], r);
                    pin("A", [-.14, .02, 0]);
                    pin("K", [.14, .02, 0]);
                    label(r, "LED", [0, .85, 0]);
                } else if (type === "resistor") {
                    mesh(cyl(.14, .7), M.res, [0, .27, 0], r).rotation.z = Math.PI / 2;
                    [-.1, .02, .14].forEach((x, i) => mesh(box(.035, .28, .16), [M.red, M.dark, M.gold][i], [x, .28, .06], r));
                    pin("1", [-.58, .03, 0]);
                    pin("2", [.58, .03, 0]);
                    label(r, "220 OHM", [0, .72, 0]);
                } else if (type === "pot") {
                    mesh(cyl(.52, .24, 32), M.pot, [0, .2, 0], r);
                    mesh(cyl(.35, .2, 32), M.dark, [0, .42, 0], r);
                    mesh(cyl(.12, .4), M.metal, [0, .7, 0], r);
                    pin("5V", [-.36, .02, .4]);
                    pin("WIPER", [0, .02, .4]);
                    pin("GND", [.36, .02, .4]);
                    label(r, "10K POT", [0, 1.05, 0]);
                } else if (type === "button") {
                    mesh(box(.85, .26, .72), M.dark, [0, .25, 0], r);
                    mesh(box(.42, .28, .42), M.button, [0, .5, 0], r);
                    mesh(cyl(.16, .12), M.red, [0, .7, 0], r);
                    pin("1A", [-.3, .02, .25]);
                    pin("1B", [-.3, .02, -.25]);
                    pin("2A", [.3, .02, .25]);
                    pin("2B", [.3, .02, -.25]);
                    label(r, "BUTTON", [0, .95, 0]);
                } else if (type === "buzzer") {
                    mesh(cyl(.45, .28, 32), M.buzzer, [0, .25, 0], r);
                    mesh(cyl(.28, .04, 32), M.black, [0, .42, 0], r);
                    pin("+", [-.17, .02, 0]);
                    pin("-", [.17, .02, 0]);
                    label(r, "BUZZER", [0, .78, 0]);
                }
                r.position.set(...pos);
                world.add(r);
                parts.push(r);
                return r;
            }
            const uno = makePart("uno", "uno", [-3.6, 0, 0]);
            makePart("led", "led1", [2.4, 0, -2]);
            makePart("resistor", "res1", [.9, 0, -2]);
            makePart("pot", "pot1", [2.5, 0, 2]);
            makePart("button", "button1", [-1, 0, 2.6]);
            makePart("buzzer", "buzzer1", [4.2, 0, 1]);

            function pinById(id) {
                for (const p of parts)
                    for (const t of p.userData.meta.pins)
                        if (t.id === id) return t.mesh;
                return null
            }

            function updateWires() {
                wireGroup.clear();
                wires.forEach(w => {
                    let a = pinById(w.a),
                        b = pinById(w.b);
                    if (!a || !b) return;
                    let s = a.getWorldPosition(new T.Vector3()),
                        e = b.getWorldPosition(new T.Vector3());
                    s.y += .04;
                    e.y += .04;
                    let p1 = s.clone().lerp(e, .33),
                        p2 = s.clone().lerp(e, .67);
                    p1.y += .38;
                    p2.y += .38;
                    let curve = new T.CatmullRomCurve3([s, p1, p2, e]);
                    mesh(new T.TubeGeometry(curve, 28, .035, 8, false), mat(w.color), [0, 0, 0], wireGroup)
                })
            }

            function listWires() {
                $("wireCount").textContent = wires.length + " connections";
                let box = $("wireList");
                box.innerHTML = "";
                if (!wires.length) {
                    box.textContent = "No wires yet.";
                    return
                }
                wires.forEach((w, i) => {
                    let row = document.createElement("div");
                    row.className = "wire-item";
                    let s = document.createElement("span");
                    s.textContent = w.a + " ↔ " + w.b;
                    let b = document.createElement("button");
                    b.textContent = "Remove";
                    b.onclick = () => {
                        wires.splice(i, 1);
                        updateWires();
                        listWires()
                    };
                    row.append(s, b);
                    box.append(row)
                })
            }

            function inspector(r) {
                selected = r;
                $("selectedName").textContent = r.userData.meta.name;
                let m = r.userData.meta,
                    host = $("inspector");
                host.innerHTML = "<b>" + m.name + "</b> · " + m.id;
                let chips = document.createElement("div");
                chips.className = "pinchips";
                m.pins.forEach(p => {
                    let c = document.createElement("span");
                    c.className = "pinchip";
                    c.textContent = p.name;
                    chips.append(c)
                });
                host.append(chips);
                if (m.type === "resistor" || m.type === "pot") {
                    let input = document.createElement("input");
                    input.value = m.value;
                    input.style.cssText = "margin-top:9px;padding:6px;max-width:120px";
                    input.onchange = () => m.value = input.value;
                    host.append(document.createTextNode("Value: "), input)
                }
            }

            function connectPin(o) {
                let p = o.userData.pin;
                if (!selectedPin) {
                    selectedPin = p.id;
                    o.material = mat(0x22c55e, {
                        emissive: 0x14532d
                    });
                    $("sceneStatus").textContent = "Choose a second terminal";
                    return
                }
                if (selectedPin !== p.id && !wires.some(w => (w.a === selectedPin && w.b === p.id) || (w.a === p.id && w.b === selectedPin))) {
                    wires.push({
                        a: selectedPin,
                        b: p.id,
                        color: $("wireColor").value
                    });
                    updateWires();
                    listWires()
                }
                selectedPin = null;
                $("sceneStatus").textContent = "Terminal connected · select another"
            }
            const ray = new T.Raycaster(),
                mouse = new T.Vector2(),
                plane = new T.Plane(new T.Vector3(0, 1, 0), 0),
                point = new T.Vector3();

            function hit(e) {
                let b = renderer.domElement.getBoundingClientRect();
                mouse.set((e.clientX - b.left) / b.width * 2 - 1, -((e.clientY - b.top) / b.height) * 2 + 1);
                ray.setFromCamera(mouse, camera);
                return ray.intersectObjects(world.children, true)
            }

            function floorPoint(e) {
                let b = renderer.domElement.getBoundingClientRect();
                mouse.set((e.clientX - b.left) / b.width * 2 - 1, -((e.clientY - b.top) / b.height) * 2 + 1);
                ray.setFromCamera(mouse, camera);
                return ray.ray.intersectPlane(plane, point) ? point.clone() : null
            }
            renderer.domElement.addEventListener("pointerdown", e => {
                let h = hit(e);
                let t = h.find(x => x.object.userData.pin);
                if (t) {
                    connectPin(t.object);
                    return
                }
                let partHit = h.find(x => {
                    let o = x.object;
                    while (o && o !== world) {
                        if (o.userData.meta) return true;
                        o = o.parent
                    }
                    return false
                });
                if (partHit) {
                    let root = partHit.object;
                    while (root.parent !== world && root.parent) root = root.parent;
                    if (root.userData.meta) {
                        inspector(root);
                        let p = floorPoint(e) || root.position.clone();
                        drag = {
                            root,
                            offset: root.position.clone().sub(p)
                        };
                        renderer.domElement.setPointerCapture(e.pointerId);
                        return
                    }
                }
                orbit = {
                    x: e.clientX,
                    y: e.clientY
                };
                renderer.domElement.setPointerCapture(e.pointerId)
            });
            renderer.domElement.addEventListener("pointermove", e => {
                if (drag) {
                    let p = floorPoint(e);
                    if (p) {
                        drag.root.position.set(p.x + drag.offset.x, 0, p.z + drag.offset.z);
                        updateWires()
                    }
                } else if (orbit) {
                    yaw -= (e.clientX - orbit.x) * .008;
                    pitch = Math.max(.1, Math.min(1.35, pitch + (e.clientY - orbit.y) * .006));
                    orbit = {
                        x: e.clientX,
                        y: e.clientY
                    }
                }
            });
            ["pointerup", "pointercancel"].forEach(n => renderer.domElement.addEventListener(n, () => {
                drag = null;
                orbit = null
            }));
            renderer.domElement.addEventListener("wheel", e => {
                dist = Math.max(8, Math.min(27, dist + e.deltaY * .012));
                e.preventDefault()
            }, {
                passive: false
            });
            document.querySelectorAll("[data-add]").forEach(b => b.onclick = () => {
                let t = b.dataset.add;
                if (t === "uno" && parts.some(p => p.userData.meta.type === "uno")) {
                    inspector(uno);
                    return
                }
                let r = makePart(t, t + (counter++), [Math.random() * 3 - 1.5, 0, Math.random() * 3 - 1.5]);
                inspector(r);
                updateWires()
            });
            $("clear").onclick = () => {
                wires = [];
                selectedPin = null;
                updateWires();
                listWires();
                $("sceneStatus").textContent = "Wires cleared"
            };
            $("reset").onclick = () => {
                parts.forEach((p, i) => p.position.set(...[
                    [-3.6, 0, 0],
                    [2.4, 0, -2],
                    [.9, 0, -2],
                    [2.5, 0, 2],
                    [-1, 0, 2.6],
                    [4.2, 0, 1]
                ][i] || [0, 0, 0]));
                wires = [];
                updateWires();
                listWires();
                $("sceneStatus").textContent = "Layout reset"
            };
            $("top").onclick = () => {
                pitch = .12;
                yaw = 0
            };
            $("angle").onclick = () => {
                pitch = .55;
                yaw = .7
            };
            $("fit").onclick = () => {
                pitch = .55;
                yaw = .7;
                dist = 15
            };
            const samples = {
                blink: `const int LED_PIN = 9;\nvoid setup() {\n  pinMode(LED_PIN, OUTPUT);\n}\nvoid loop() {\n  digitalWrite(LED_PIN, HIGH);\n  delay(1000);\n  digitalWrite(LED_PIN, LOW);\n  delay(1000);\n}`,
                pot: `const int POT_PIN = A0;\nconst int LED_PIN = 9;\nvoid setup() {\n  pinMode(LED_PIN, OUTPUT);\n  Serial.begin(9600);\n}\nvoid loop() {\n  int value = analogRead(POT_PIN);\n  int brightness = map(value, 0, 1023, 0, 255);\n  analogWrite(LED_PIN, brightness);\n  Serial.println(value);\n  delay(100);\n}`,
                button: `const int BUTTON_PIN = 2;\nconst int LED_PIN = 9;\nvoid setup() {\n  pinMode(BUTTON_PIN, INPUT_PULLUP);\n  pinMode(LED_PIN, OUTPUT);\n}\nvoid loop() {\n  int state = digitalRead(BUTTON_PIN);\n  digitalWrite(LED_PIN, state == LOW ? HIGH : LOW);\n}`,
                buzzer: `const int BUTTON_PIN = 2;\nconst int BUZZER_PIN = 8;\nvoid setup() {\n  pinMode(BUTTON_PIN, INPUT_PULLUP);\n  pinMode(BUZZER_PIN, OUTPUT);\n}\nvoid loop() {\n  if (digitalRead(BUTTON_PIN) == LOW) tone(BUZZER_PIN, 1000);\n  else noTone(BUZZER_PIN);\n}`,
                combo: `const int POT_PIN = A0;\nconst int BUTTON_PIN = 2;\nconst int LED_PIN = 9;\nconst int BUZZER_PIN = 8;\nvoid setup() {\n  pinMode(BUTTON_PIN, INPUT_PULLUP);\n  pinMode(LED_PIN, OUTPUT);\n  pinMode(BUZZER_PIN, OUTPUT);\n  Serial.begin(9600);\n}\nvoid loop() {\n  int value = analogRead(POT_PIN);\n  analogWrite(LED_PIN, map(value, 0, 1023, 0, 255));\n  if (digitalRead(BUTTON_PIN) == LOW) tone(BUZZER_PIN, map(value, 0, 1023, 200, 2000));\n  else noTone(BUZZER_PIN);\n  Serial.println(value);\n  delay(50);\n}`
            };
            $("code").value = samples.blink;
            $("example").onchange = () => {
                $("code").value = samples[$("example").value]
            };
            $("copy").onclick = () => navigator.clipboard?.writeText($("code").value).then(() => {
                $("copy").textContent = "Copied";
                setTimeout(() => $("copy").textContent = "Copy", 1000)
            }).catch(() => {
                $("copy").textContent = "Select code"
            });
            $("clearSerial").onclick = () => $("serial").textContent = "";
            $("potValue").oninput = () => {
                $("potOut").textContent = $("a0out").textContent = $("potValue").value
            };
            $("pressButton").onclick = () => {
                let p = $("pressButton").getAttribute("aria-pressed") !== "true";
                $("pressButton").setAttribute("aria-pressed", p);
                $("pressButton").textContent = p ? "Pressed · LOW" : "Not pressed"
            };

            function validate(c) {
                let n = 0;
                for (let x of c) {
                    if (x === "{") n++;
                    if (x === "}") n--;
                    if (n < 0) return "Unexpected closing brace."
                }
                if (n) return "Missing closing brace.";
                if (!/void\s+setup\s*\(/.test(c) || !/void\s+loop\s*\(/.test(c)) return "Sketch needs setup() and loop().";
                return ""
            }

            function stop() {
                if (runTimer) clearInterval(runTimer);
                runTimer = null;
                $("run").disabled = false;
                $("stop").disabled = true;
                $("status").textContent = "Stopped";
                $("ledOut").textContent = "OFF";
                $("buzzerOut").textContent = "OFF";
                parts.filter(p => p.userData.meta.type === "led").forEach(p => p.traverse(o => {
                    if (o.isMesh && o.material.emissive) o.material.emissiveIntensity = 0
                }))
            }
            $("stop").onclick = stop;
            $("run").onclick = () => {
                let c = $("code").value,
                    err = validate(c);
                if (err) {
                    $("serial").textContent = "Basic check: " + err;
                    return
                }
                stop();
                $("run").disabled = true;
                $("stop").disabled = false;
                $("status").textContent = "Running simulation";
                $("serial").textContent = "Simulation started. This is a simplified browser model.\n";
                let ledPin = /analogWrite\s*\(\s*LED_PIN/.test(c),
                    digital = /digitalWrite\s*\(\s*LED_PIN/.test(c),
                    button = /digitalRead\s*\(\s*BUTTON_PIN/.test(c),
                    tone = /tone\s*\(\s*BUZZER_PIN/.test(c),
                    tick = 0;
                runTimer = setInterval(() => {
                    tick++;
                    let v = +$("potValue").value,
                        pressed = $("pressButton").getAttribute("aria-pressed") === "true",
                        bright = ledPin ? v / 1023 : digital ? (button ? (pressed ? 1 : 0) : Math.floor(tick / 10) % 2) : 0,
                        buzz = tone && pressed ? (c.match(/tone\s*\(\s*BUZZER_PIN\s*,\s*(\d+)/)?.[1] || 1000) : 0;
                    if (/tone\s*\(\s*BUZZER_PIN\s*,\s*map/.test(c)) buzz = pressed ? Math.round(200 + v / 1023 * 1800) : 0;
                    $("ledOut").textContent = bright > 0 ? Math.round(bright * 100) + "%" : "OFF";
                    $("buzzerOut").textContent = buzz ? buzz + " Hz" : "OFF";
                    $("a0out").textContent = v;
                    parts.filter(p => p.userData.meta.type === "led").forEach(p => p.traverse(o => {
                        if (o.isMesh && o.material === M.led) o.material.emissiveIntensity = bright * 1.8
                    }));
                    if (tick % 5 === 0 && /Serial\.(print|println)/.test(c)) {
                        $("serial").textContent = ($("serial").textContent + "\nA0: " + v + " | LED: " + Math.round(bright * 255) + " | Buzzer: " + buzz + " Hz").split("\n").slice(-14).join("\n")
                    }
                }, 100)
            };

            function animate() {
                requestAnimationFrame(animate);
                let w = stage.clientWidth,
                    h = stage.clientHeight;
                if (!w || !h) return;
                renderer.setSize(w, h, false);
                camera.aspect = w / h;
                camera.updateProjectionMatrix();
                camera.position.set(dist * Math.sin(yaw) * Math.cos(pitch), dist * Math.sin(pitch), dist * Math.cos(yaw) * Math.cos(pitch));
                camera.lookAt(0, .2, 0);
                renderer.render(scene, camera)
            }
            window.addEventListener("resize", () => renderer.setSize(stage.clientWidth, stage.clientHeight, false));
            inspector(uno);
            listWires();
            animate();
        })();
    </script>
    <?php include 'globals/scripts.php'; ?>
</body>

</html>