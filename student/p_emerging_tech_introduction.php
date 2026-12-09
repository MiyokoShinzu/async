<?php
session_start();

/* =========================================================
   AUTHENTICATION
========================================================== */
if (
    !isset($_SESSION["logged_in"]) ||
    $_SESSION["logged_in"] !== true ||
    !isset($_SESSION["user"]) ||
    ($_SESSION["user"]["access"] ?? "") !== "student"
) {
    header("Location: ../login.php");
    exit;
}
$user = $_SESSION["user"];

/* =========================================================
   DATABASE CONNECTION
========================================================== */
require_once "../src/connection.php";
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
                    <h2>Introduction to Emerging Technologies</h2>
                    <p>Explore how developing technologies influence Computer Engineering, from intelligent devices and connected systems to the digital interfaces people use every day.</p>
                </div>
            </div>

            <button type="button" class="toc-floating-button" id="tocFloatingButton" aria-controls="table-of-contents" aria-expanded="false">
                <i class="bi bi-list-ul"></i><span>Contents</span>
            </button>
            <div class="theory-card toc-floating-panel" id="table-of-contents" aria-hidden="true">
                <div class="theory-header">
                    <div>
                        <h4>Lecture Contents</h4>
                        <p>Navigate through this lesson.</p>
                    </div>
                    <button type="button" class="toc-minimize-button" id="tocMinimizeButton" aria-label="Minimize table of contents"><i class="bi bi-chevron-left"></i></button>
                </div>
                <div class="theory-body">
                    <div class="toc-grid">
                        <a href="#introduction"><span>01</span><strong>Introduction</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#meaning"><span>02</span><strong>What Are Emerging Technologies?</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#cpe-connection"><span>03</span><strong>Connection to Computer Engineering</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#technology-areas"><span>04</span><strong>Technology Areas</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#engineering-impact"><span>05</span><strong>Opportunities and Challenges</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#web-connection"><span>06</span><strong>From Emerging Tech to Building Web Interfaces</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#summary"><span>07</span><strong>Lesson Summary</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#key-terms"><span>08</span><strong>Key Terminology</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#activities"><span>09</span><strong>Discussion Activity</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#review-questions"><span>10</span><strong>Review Questions</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#references"><span>11</span><strong>References</strong><i class="bi bi-arrow-up-right"></i></a>
                    </div>
                </div>
            </div>

            <section class="theory-card" id="introduction">
                <div class="theory-header">
                    <div>
                        <h4>1. Introduction</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-cpu"></i> LECTURE 01</div>
                </div>
                <div class="theory-body">
                    <p>Technology changes as new methods, materials, computing capabilities, and engineering approaches become available. Some developments improve the way existing systems work; others make entirely new products and services possible. These developments influence how people communicate, learn, work, travel, manufacture products, and access information.</p>
                    <p>For Computer Engineering students, understanding emerging technologies means looking beyond the use of computers and applications. It means examining how computing hardware, software, communication networks, and electronic systems are combined to solve practical problems. A smart traffic system, for example, may use sensors to detect vehicles, a controller to process signals, a network to share information, and a web dashboard to display traffic conditions.</p>
                    <div class="concept-box"><strong>Central idea</strong><span>Emerging technologies are developing or newly adopted technologies with the potential to change how systems are designed, operated, and used. Computer Engineers help turn these technologies into working systems by connecting hardware, software, and communication.</span></div>

                    <div class="emerging-visual">
                        <div class="visual-title"><strong>How a connected system works</strong><span>CONCEPTUAL OVERVIEW</span></div>
                        <div class="system-flow">
                            <div><i class="bi bi-moisture"></i><strong>Physical world</strong><small>Sensors and devices</small></div>
                            <b>→</b>
                            <div><i class="bi bi-cpu"></i><strong>Embedded computing</strong><small>Processor and firmware</small></div>
                            <b>→</b>
                            <div><i class="bi bi-wifi"></i><strong>Connectivity</strong><small>Networks and IoT</small></div>
                            <b>→</b>
                            <div><i class="bi bi-cloud-check"></i><strong>Processing</strong><small>Edge, cloud, and data</small></div>
                            <b>→</b>
                            <div><i class="bi bi-display"></i><strong>User interface</strong><small>Web and mobile</small></div>
                        </div>
                        <p class="visual-caption">A conceptual system flow. Not every application needs all five stages; the architecture depends on the problem being solved.</p>
                    </div>
                    <p>This lesson introduces the meaning of emerging technologies, explains their relationship to Computer Engineering, and identifies technology areas students should understand. It also establishes a connection to the next topic in this course: building web interfaces that remain usable across different screen sizes.</p>
                </div>
            </section>

            <section class="theory-card" id="meaning">
                <div class="theory-header">
                    <div>
                        <h4>2. What Are Emerging Technologies?</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-lightbulb"></i> FOUNDATIONS</div>
                </div>
                <div class="theory-body">
                    <p>An emerging technology is a technology that is still developing, gaining adoption, or creating new possibilities for products and services. It may be a new invention, an improvement to an existing technology, or the combination of several technologies into a new application.</p>
                    <p>The word <strong>emerging</strong> does not always mean that a technology was invented recently. Some technologies have existed for years but become more practical as hardware becomes less expensive, networks become faster, software improves, or new applications are discovered.</p>
                    <div class="section-label">2.1 Common characteristics</div>
                    <div class="definition-list">
                        <div><strong>Developing capabilities</strong><span>Performance, cost, reliability, accessibility, or available features are still improving.</span></div>
                        <div><strong>New applications</strong><span>It enables products, services, or methods that were previously difficult, expensive, or impractical.</span></div>
                        <div><strong>Technology convergence</strong><span>Its value often increases when combined with hardware, software, networks, sensors, or data.</span></div>
                        <div><strong>Uncertain adoption</strong><span>Long-term success, limitations, standards, and social effects may still be developing.</span></div>
                        <div><strong>Real-world impact</strong><span>It can change work and daily life while introducing questions about safety, privacy, security, and access.</span></div>
                    </div>
                    <div class="result-box"><strong>Important distinction</strong><span>A technology is not automatically useful simply because it is new or popular. Engineers must evaluate whether it solves a real problem, performs reliably, can be maintained, and is appropriate for the people who will use it.</span></div>
                    <div class="section-label">2.2 Technologies often work together</div>
                    <p>Many current systems are not based on one isolated invention. They are made possible by the convergence of several technologies. An agricultural monitoring system, for example, may combine soil sensors, a microcontroller, wireless communication, cloud storage, data analysis, and a browser-based dashboard.</p>
                    <p>The engineering challenge is to make these parts work together as one dependable solution. That integration is a central concern in Computer Engineering.</p>
                </div>
            </section>

            <section class="theory-card" id="cpe-connection">
                <div class="theory-header">
                    <div>
                        <h4>3. How Emerging Technologies Connect to Computer Engineering</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-motherboard"></i> CPE CONNECTION</div>
                </div>
                <div class="theory-body">
                    <p>Computer Engineering focuses on the design, construction, implementation, and maintenance of computing systems. It brings together hardware, software, and communication components. The ACM's Computer Engineering curricular guidance describes the field in terms of designing and building processor-based systems that combine these elements [1].</p>
                    <p>This makes Computer Engineering closely connected to emerging technologies. Many new products depend on physical devices that collect information, processors that make decisions, networks that move data, and software that allows people to monitor or control the system.</p>
                    <div class="section-label">3.1 What does a Computer Engineer contribute?</div>
                    <div class="cpe-role-grid">
                        <article><i class="bi bi-motherboard"></i>
                            <div><strong>Hardware design</strong><span>Selects processors, microcontrollers, memory, sensors, actuators, and interface circuits.</span></div>
                        </article>
                        <article><i class="bi bi-code-square"></i>
                            <div><strong>Software and firmware</strong><span>Develops instructions that control devices, process data, and coordinate system behavior.</span></div>
                        </article>
                        <article><i class="bi bi-diagram-3"></i>
                            <div><strong>Networks and communication</strong><span>Connects devices and services through suitable wired or wireless communication methods.</span></div>
                        </article>
                        <article><i class="bi bi-shield-check"></i>
                            <div><strong>Testing and security</strong><span>Checks system behavior, protects information, and considers reliability and safe operation.</span></div>
                        </article>
                        <article><i class="bi bi-window"></i>
                            <div><strong>System interfaces</strong><span>Builds or integrates applications and dashboards that help people understand and operate systems.</span></div>
                        </article>
                        <article><i class="bi bi-tools"></i>
                            <div><strong>Integration and maintenance</strong><span>Combines components, diagnoses faults, updates systems, and improves their operation.</span></div>
                        </article>
                    </div>
                    <div class="section-label">3.2 Connecting classroom knowledge to real systems</div>
                    <div class="course-info-table-wrap">
                        <table class="course-info-table">
                            <thead>
                                <tr>
                                    <th>Computer Engineering foundation</th>
                                    <th>Where it is applied</th>
                                    <th>Example</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Digital logic and computer architecture</td>
                                    <td>Processor-based devices</td>
                                    <td>Microcontrollers and specialized chips</td>
                                </tr>
                                <tr>
                                    <td>Programming and algorithms</td>
                                    <td>Data processing and automation</td>
                                    <td>Sensor monitoring and machine learning</td>
                                </tr>
                                <tr>
                                    <td>Electronics and embedded systems</td>
                                    <td>Physical-world interaction</td>
                                    <td>Robots and industrial controllers</td>
                                </tr>
                                <tr>
                                    <td>Computer networks</td>
                                    <td>Device and service connectivity</td>
                                    <td>IoT and remote monitoring</td>
                                </tr>
                                <tr>
                                    <td>Web development</td>
                                    <td>Human interaction with systems</td>
                                    <td>Responsive dashboards and control panels</td>
                                </tr>
                                <tr>
                                    <td>Cybersecurity</td>
                                    <td>System and information protection</td>
                                    <td>Secure device communication and access control</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="concept-box"><strong>Think like a Computer Engineer</strong><span>Do not look only at the application or the device. Ask what hardware collects the information, what software processes it, how the components communicate, where data is stored, and how a person interacts with the result.</span></div>
                </div>
            </section>

            <section class="theory-card" id="technology-areas">
                <div class="theory-header">
                    <div>
                        <h4>4. Technology Areas Computer Engineers Should Know</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-cpu"></i> CURRENT TECHNOLOGY</div>
                </div>
                <div class="theory-body">
                    <p>Recent technology outlooks from organizations such as IEEE, OECD, and Gartner discuss developments in intelligent computing, semiconductors, connected devices, automation, and digital security [2–4]. The following areas are useful starting points for Computer Engineering students. They are not a ranking of which technology is most important.</p>
                    <div class="tech-area-grid">
                        <article><span class="tech-icon"><i class="bi bi-cpu-fill"></i></span><small>01</small>
                            <h5>Artificial Intelligence and Machine Learning</h5>
                            <p>Systems use data and trained models to recognize patterns, make predictions, classify information, or support decisions.</p>
                            <div><strong>CpE connection</strong><span>Embedded AI, computer vision, processor accelerators, and intelligent devices.</span></div><em>Example: a camera system that identifies defective products on a production line.</em>
                        </article>
                        <article><span class="tech-icon"><i class="bi bi-wifi"></i></span><small>02</small>
                            <h5>Internet of Things and Edge Computing</h5>
                            <p>Connected devices collect and exchange information. Edge computing processes some information close to the device instead of sending every task to a remote server.</p>
                            <div><strong>CpE connection</strong><span>Microcontrollers, sensors, wireless communication, and embedded software.</span></div><em>Example: a water-level monitor that sends an alert when a tank is nearly empty.</em>
                        </article>
                        <article><span class="tech-icon"><i class="bi bi-robot"></i></span><small>03</small>
                            <h5>Robotics and Autonomous Systems</h5>
                            <p>Robots combine sensing, computation, control, and mechanical components to perform tasks with varying levels of human supervision.</p>
                            <div><strong>CpE connection</strong><span>Motor control, embedded programming, sensors, and real-time processing.</span></div><em>Example: a mobile robot that follows a route and avoids obstacles.</em>
                        </article>
                        <article><span class="tech-icon"><i class="bi bi-memory"></i></span><small>04</small>
                            <h5>Semiconductors and Specialized Chips</h5>
                            <p>Semiconductor devices form the foundation of processors, memory, sensors, communication components, and specialized computing hardware.</p>
                            <div><strong>CpE connection</strong><span>Digital systems, computer architecture, microprocessors, GPUs, and FPGAs.</span></div><em>Example: a specialized processor that accelerates image processing.</em>
                        </article>
                        <article><span class="tech-icon"><i class="bi bi-shield-lock"></i></span><small>05</small>
                            <h5>Cybersecurity and Hardware Security</h5>
                            <p>Security protects devices, networks, software, and information from unauthorized access, misuse, disruption, or modification.</p>
                            <div><strong>CpE connection</strong><span>Secure firmware, authentication, encryption, and trusted hardware.</span></div><em>Example: protecting a connected controller against unauthorized commands.</em>
                        </article>
                        <article><span class="tech-icon"><i class="bi bi-cloud-arrow-up"></i></span><small>06</small>
                            <h5>Cloud and Distributed Computing</h5>
                            <p>Computing resources and services operate across networked systems, allowing applications to store data, process workloads, and scale beyond one device.</p>
                            <div><strong>CpE connection</strong><span>Networked systems, data communication, server architecture, and APIs.</span></div><em>Example: a service that collects readings from many remote devices.</em>
                        </article>
                        <article><span class="tech-icon"><i class="bi bi-headset"></i></span><small>07</small>
                            <h5>Augmented and Virtual Reality</h5>
                            <p>Augmented reality adds digital information to a view of the physical environment. Virtual reality places the user inside a computer-generated environment.</p>
                            <div><strong>CpE connection</strong><span>Graphics processing, sensors, tracking, display systems, and interaction.</span></div><em>Example: an AR maintenance guide that overlays instructions on equipment.</em>
                        </article>
                        <article><span class="tech-icon"><i class="bi bi-atom"></i></span><small>08</small>
                            <h5>Quantum Computing</h5>
                            <p>Quantum computers use quantum states to process information in ways that differ from conventional digital computers. The field is developing and is not a replacement for ordinary computers in everyday tasks.</p>
                            <div><strong>CpE connection</strong><span>Computing architecture, semiconductor engineering, algorithms, and future security.</span></div><em>Example: research into quantum algorithms for selected scientific problems.</em>
                        </article>
                    </div>
                    <div class="result-box"><strong>Keep the engineering perspective</strong><span>Students do not need to become experts in every area at once. The goal is to understand the purpose of each technology, identify the engineering components involved, and recognize its practical benefits and limitations.</span></div>
                </div>
            </section>

            <section class="theory-card" id="engineering-impact">
                <div class="theory-header">
                    <div>
                        <h4>5. Engineering Opportunities and Challenges</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-gear"></i> EVALUATION</div>
                </div>
                <div class="theory-body">
                    <p>Emerging technologies create opportunities, but they also introduce engineering responsibilities. A prototype may demonstrate that an idea is possible; a dependable product must also be safe, secure, maintainable, affordable, and suitable for its intended users.</p>
                    <div class="two-column-panel">
                        <div>
                            <h5><i class="bi bi-check-circle"></i> Opportunities</h5>
                            <ul>
                                <li>Automate repetitive or dangerous tasks.</li>
                                <li>Monitor equipment and environments in real time.</li>
                                <li>Improve access to information and services.</li>
                                <li>Process data closer to where it is collected.</li>
                                <li>Develop new products and engineering services.</li>
                            </ul>
                        </div>
                        <div>
                            <h5><i class="bi bi-exclamation-circle"></i> Challenges</h5>
                            <ul>
                                <li>Protect personal and operational data.</li>
                                <li>Prevent failures and unauthorized control.</li>
                                <li>Manage energy use, heat, and computing cost.</li>
                                <li>Maintain compatibility and update devices.</li>
                                <li>Consider accessibility, safety, and environmental effects.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="section-label">5.1 Questions engineers should ask</div>
                    <div class="definition-list">
                        <div><strong>Problem</strong><span>What real need does the technology address?</span></div>
                        <div><strong>Feasibility</strong><span>Can it be built with available hardware, software, skills, and budget?</span></div>
                        <div><strong>Reliability</strong><span>Will it work under expected operating conditions?</span></div>
                        <div><strong>Security and privacy</strong><span>What information is collected, who can access it, and how is it protected?</span></div>
                        <div><strong>Usability</strong><span>Can intended users understand and operate the system on their available devices?</span></div>
                        <div><strong>Maintenance</strong><span>Can the system be updated, repaired, and supported over time?</span></div>
                    </div>
                    <p>These questions help distinguish an impressive demonstration from a solution that is ready for actual use. They are also useful when evaluating products, software, and technology claims encountered in everyday life.</p>
                </div>
            </section>

            <section class="theory-card" id="web-connection">
                <div class="theory-header">
                    <div>
                        <h4>6. From Emerging Technologies to Building Web Interfaces</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-window-stack"></i> NEXT TOPIC</div>
                </div>
                <div class="theory-body">
                    <p>Many systems built with emerging technologies need a way for people to view information and interact with the system. A connected device may collect hundreds of readings, but those readings become more useful when presented clearly through an application or dashboard.</p>
                    <p>Consider an IoT-based environmental monitoring system. Sensors collect temperature and humidity readings. A microcontroller processes the measurements and sends them through a network. A server stores the information, while a web page displays current values, historical readings, and warning messages.</p>
                    <div class="emerging-visual">
                        <div class="visual-title"><strong>One dashboard, different screen sizes</strong><span>RESPONSIVE INTERFACE</span></div>
                        <div class="responsive-devices">
                            <div class="screen-demo desktop-demo">
                                <div class="demo-bar">monitoring dashboard</div>
                                <div class="demo-layout">
                                    <aside></aside>
                                    <div><b></b>
                                        <div class="demo-cards"><i></i><i></i><i></i></div>
                                        <div class="demo-chart"></div>
                                    </div>
                                </div><label>Desktop</label>
                            </div>
                            <div class="screen-demo tablet-demo">
                                <div class="demo-bar"></div>
                                <div class="demo-layout">
                                    <div><b></b>
                                        <div class="demo-cards"><i></i><i></i></div>
                                        <div class="demo-chart"></div>
                                    </div>
                                </div><label>Tablet</label>
                            </div>
                            <div class="screen-demo phone-demo">
                                <div class="phone-ear"></div>
                                <div class="phone-content"><b></b><i></i><i></i>
                                    <div class="demo-chart"></div>
                                </div><label>Smartphone</label>
                            </div>
                        </div>
                        <p class="visual-caption">Conceptual illustration: the same information is reorganized to fit the available screen space. It is not a live dashboard.</p>
                    </div>
                    <div class="section-label">6.1 Getting started with Bootstrap</div>
                    <p><strong>Bootstrap</strong> is a front-end framework that provides a collection of CSS classes and reusable interface components. Instead of writing every style from scratch, developers can apply Bootstrap classes directly to HTML elements to control their appearance, spacing, alignment, and layout. Bootstrap also includes interactive components that use its JavaScript features [6].</p>
                    <p>For this course, Bootstrap will be introduced through practical examples. Students will first learn how to include Bootstrap in an HTML page and apply its classes to elements. They will then use the framework's ready-made components before combining these skills to build complete page layouts.</p>
                    <div class="section-label">6.2 Bootstrap classes and utilities</div>
                    <p>Bootstrap classes are predefined class names that apply particular styles or layout behavior to HTML elements. Utility classes make common adjustments easier, including text alignment, colors, spacing, borders, display behavior, and sizing. Layout classes such as containers, rows, and columns help organize content on a page.</p>
                    <div class="section-label">6.3 Bootstrap components</div>
                    <p>Bootstrap components are reusable interface elements with established styles and, in some cases, built-in interaction. Examples include navigation bars, cards, buttons, alerts, dropdowns, modals, and accordions. Learning these components helps students build consistent interfaces without creating every element from the beginning.</p>
                    <div class="section-label">6.4 Responsive Web Design</div>
                    <p>After learning Bootstrap classes and components, students will apply <strong>Responsive Web Design (RWD)</strong>. Responsive Web Design is an approach to creating websites whose layouts and content adjust to different screen sizes and viewing conditions. A responsive page should remain readable and usable on a smartphone, tablet, laptop, or desktop computer. MDN identifies flexible layouts, adaptable media, and media queries as important techniques in responsive design [5].</p>
                    <p>Bootstrap supports responsive development through its grid system and breakpoint-specific classes. These allow developers to change the arrangement of content at selected viewport widths. For example, dashboard cards may appear in several columns on a desktop but stack vertically on a smartphone [6].</p>
                    <p>This sequence is useful for Computer Engineering because connected systems are often monitored and controlled through web interfaces. A technician may use a desktop computer in a laboratory, a tablet on a factory floor, or a smartphone while away from the equipment. The interface should support these different situations.</p>
                    <div class="course-info-table-wrap">
                        <table class="course-info-table">
                            <thead>
                                <tr>
                                    <th>Concept</th>
                                    <th>Purpose</th>
                                    <th>Application</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Bootstrap classes</td>
                                    <td>Apply predefined styles and layout behavior.</td>
                                    <td>Styling text, buttons, spacing, and page elements.</td>
                                </tr>
                                <tr>
                                    <td>Bootstrap components</td>
                                    <td>Provide reusable interface elements.</td>
                                    <td>Creating cards, navigation bars, alerts, and modals.</td>
                                </tr>
                                <tr>
                                    <td>Bootstrap grid</td>
                                    <td>Arranges content in rows and columns.</td>
                                    <td>Organizing dashboard readings and status cards.</td>
                                </tr>
                                <tr>
                                    <td>Responsive breakpoints</td>
                                    <td>Change layout behavior at selected viewport widths.</td>
                                    <td>Adapting multi-column desktop layouts for smaller screens.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="next-topic-panel">
                        <span>UP NEXT</span>
                        <h5>Introduction to Bootstrap: Classes and Components</h5>
                        <p>In the next lesson, we will move from the role of digital interfaces in connected systems to the practical task of building responsive web pages. You will work with Bootstrap containers, the grid system, columns, and breakpoints to create layouts that adjust to different screen sizes.</p>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="summary">
                <div class="theory-header">
                    <div>
                        <h4>7. Lesson Summary</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-journal-check"></i> LECTURE RECAP</div>
                </div>
                <div class="theory-body">
                    <ul class="numbered-list">
                        <li>Emerging technologies are developing or newly adopted technologies that may change how products, services, and systems are designed or used.</li>
                        <li>They often combine advances in hardware, software, communication, and data processing.</li>
                        <li>Computer Engineering connects hardware, software, and communication to build processor-based systems and computer-controlled equipment.</li>
                        <li>Important areas include AI, IoT, edge computing, robotics, semiconductors, cybersecurity, cloud computing, immersive technologies, and quantum computing.</li>
                        <li>Engineers must evaluate usefulness, feasibility, reliability, security, energy use, accessibility, and maintenance—not only novelty.</li>
                        <li>Web interfaces help people monitor and interact with connected systems.</li>
                        <li>Bootstrap provides classes and components that help developers build consistent interfaces. Responsive Web Design applies layout techniques and responsive classes so those interfaces adapt to different screen sizes.</li>
                    </ul>
                    <div class="result-box"><strong>Takeaway</strong><span>Emerging technology is not only about what is new. It is about understanding how technologies work together and how engineers can apply them responsibly to solve real problems.</span></div>
                </div>
            </section>

            <section class="theory-card" id="key-terms">
                <div class="theory-header">
                    <div>
                        <h4>8. Key Terminology</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-book"></i> STUDY GUIDE</div>
                </div>
                <div class="theory-body">
                    <div class="definition-list">
                        <div><strong>Emerging technology</strong><span>A developing or newly adopted technology with potential to influence products, services, or processes.</span></div>
                        <div><strong>Computer Engineering</strong><span>A discipline concerned with computing hardware, software, networks, and computer-controlled systems.</span></div>
                        <div><strong>Artificial Intelligence</strong><span>Methods that enable computer systems to perform tasks involving perception, prediction, or decision support.</span></div>
                        <div><strong>Internet of Things</strong><span>A network of physical objects equipped with sensing, processing, or communication capabilities.</span></div>
                        <div><strong>Edge computing</strong><span>Processing data near the source or device where it is generated.</span></div>
                        <div><strong>Embedded system</strong><span>A computing system integrated into a larger product to perform a dedicated function.</span></div>
                        <div><strong>Cybersecurity</strong><span>The practice of protecting systems, networks, devices, and information from digital threats.</span></div>
                        <div><strong>Bootstrap class</strong><span>A predefined class name used to apply styles or layout behavior to an HTML element.</span></div>
                        <div><strong>Bootstrap component</strong><span>A reusable interface element, such as a navigation bar, card, button, alert, or modal, provided by Bootstrap.</span></div>
                        <div><strong>Responsive Web Design</strong><span>An approach in which web layouts adapt to different viewport sizes and device conditions.</span></div>
                        <div><strong>Bootstrap</strong><span>A front-end framework with layout tools and reusable interface components.</span></div>
                        <div><strong>Breakpoint</strong><span>A viewport width at which a responsive layout changes its arrangement or styling.</span></div>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="activities">
                <div class="theory-header">
                    <div>
                        <h4>9. Discussion and Written Activity</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-pencil-square"></i> APPLY YOUR KNOWLEDGE</div>
                </div>
                <div class="theory-body">
                    <p>Answer the following in your own words. Use examples from your home, school, community, or a field of Computer Engineering that interests you.</p>
                    <div class="definition-list">
                        <div><strong>Activity 1 – Technology around you</strong><span>Identify three products or services that use emerging or recently advanced technologies. Explain what each one does and what problem it addresses.</span></div>
                        <div><strong>Activity 2 – Analyze a connected system</strong><span>Choose an IoT application. Identify its sensors, controller, communication method, data processing, and user interface.</span></div>
                        <div><strong>Activity 3 – Evaluate its limitations</strong><span>Discuss at least two benefits and two possible challenges involving cost, reliability, security, privacy, energy, or accessibility.</span></div>
                        <div><strong>Activity 4 – Connect it to CpE</strong><span>Explain which Computer Engineering knowledge areas are needed to develop, integrate, test, or maintain your chosen system.</span></div>
                        <div><strong>Activity 5 – Plan the user interface</strong><span>Describe what information should appear on a monitoring dashboard and explain why it should work on smartphones as well as desktop computers.</span></div>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="review-questions">
                <div class="theory-header">
                    <div>
                        <h4>10. Review Questions and Answers</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-patch-question"></i> SELF-ASSESSMENT</div>
                </div>
                <div class="theory-body">
                    <p>Try to answer each question before selecting <strong>View answer</strong>.</p>
                    <div class="review-question-list">
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>1. What is an emerging technology?</strong></div>
                            <div class="review-answer" hidden>A developing or newly adopted technology that may change how products, services, or processes are designed, operated, or used.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>2. Why are emerging technologies relevant to Computer Engineering?</strong></div>
                            <div class="review-answer" hidden>Many emerging systems combine computing hardware, software, and communication. Computer Engineers design, implement, integrate, test, and maintain these components.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>3. Differentiate IoT from edge computing.</strong></div>
                            <div class="review-answer" hidden>IoT refers to connected physical devices that collect or exchange data. Edge computing refers to processing data near the device or data source. They can be used together but describe different concepts.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>4. Give two examples of Computer Engineering work in robotics.</strong></div>
                            <div class="review-answer" hidden>Examples include programming a microcontroller to read sensors and control motors, and integrating communication or real-time processing so a robot can respond to its environment.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>5. Why should engineers consider security and reliability?</strong></div>
                            <div class="review-answer" hidden>Connected or automated systems may affect equipment, information, and people. Security helps prevent unauthorized access or control, while reliability helps ensure the system operates as expected.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>6. What is the purpose of Bootstrap classes and components?</strong></div>
                            <div class="review-answer" hidden>Bootstrap classes apply predefined styles and layout behavior, while Bootstrap components provide reusable interface elements such as cards, navigation bars, alerts, and modals.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>7. How does responsive design fit into Bootstrap development?</strong></div>
                            <div class="review-answer" hidden>After learning Bootstrap classes and components, developers can apply responsive grid classes and breakpoints to reorganize the interface for phones, tablets, and desktop screens.</div>
                        </article>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="references">
                <div class="theory-header">
                    <div>
                        <h4>11. References and Further Reading</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-journal-text"></i> RESEARCH SOURCES</div>
                </div>
                <div class="theory-body">
                    <ol class="reference-list">
                        <li><strong>Association for Computing Machinery (ACM), Computer Council on Education.</strong> <em>Computer Engineering – Curricular Guidance.</em> Overview of the discipline and its hardware, software, and communication foundations. <a href="https://ccecc.acm.org/guidance/computer-engineering" target="_blank" rel="noopener">ACM Computer Engineering guidance</a></li>
                        <li><strong>IEEE Computer Society. (2026).</strong> <em>2026 Technology Predictions.</em> Expert perspectives on technology developments, including AI, energy, automation, and physical AI. <a href="https://www.computer.org/press-room/2026-tech-predictions" target="_blank" rel="noopener">IEEE Computer Society</a></li>
                        <li><strong>OECD. (2026).</strong> <em>OECD Digital Economy and Society Outlook 2026 – Executive Summary.</em> Analysis of digital technology trends and their economic and societal implications. <a href="https://www.oecd.org/en/publications/oecd-digital-economy-and-society-outlook-2026_022ed474-en/full-report/executive-summary_98d03f1f.html" target="_blank" rel="noopener">OECD report</a></li>
                        <li><strong>Gartner. (2026).</strong> <em>Top Strategic Technology Trends for 2026.</em> Industry analysis covering AI platforms, confidential computing, physical AI, and cybersecurity. <a href="https://www.gartner.com/en/articles/top-technology-trends-2026" target="_blank" rel="noopener">Gartner trends</a></li>
                        <li><strong>MDN Web Docs.</strong> <em>Responsive Web Design.</em> Technical learning resource on flexible layouts, media queries, and responsive design principles. <a href="https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/CSS_layout/Responsive_Design" target="_blank" rel="noopener">MDN guide</a></li>
                        <li><strong>Bootstrap v5.3.</strong> <em>Grid System and Breakpoints.</em> Official documentation for responsive containers, grid layout, and breakpoint behavior. <a href="https://getbootstrap.com/docs/5.3/layout/grid/" target="_blank" rel="noopener">Grid system</a> · <a href="https://getbootstrap.com/docs/5.3/layout/breakpoints/" target="_blank" rel="noopener">Breakpoints</a></li>
                    </ol>
                    <p><strong>Academic note:</strong> This lesson is an instructional introduction based on the cited professional, academic, and technical resources. Technology forecasts describe possible directions and should not be interpreted as guaranteed outcomes. Examples connect the concepts to Computer Engineering practice.</p>
                </div>
            </section>

            <footer class="async-lab-footer">
                <p><strong>Introduction to Emerging Technologies</strong></p>
                <p>Engineering and Technological Solutions</p>
                <small>&copy; <span id="labCopyrightYear"></span> All rights reserved.</small>
            </footer>
        </div>

    </main>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700;800&display=swap');

        :root {
            --theory-bg: #fff;
            --theory-border: #e4e7ec;
            --theory-text: #172033;
            --theory-muted: #667085;
            --theory-secondary: #475467;
            --theory-hover: #f8fafc;
            --theory-blue: #2563eb;
            --theory-green: #16a34a;
            --theory-red: #dc2626;
            --theory-header: #f8fafc;
        }

        html[data-theme="dark"] {
            --theory-bg: #151922;
            --theory-border: #2a3140;
            --theory-text: #f1f5f9;
            --theory-muted: #a8b0bf;
            --theory-secondary: #c2c9d3;
            --theory-hover: #1c2230;
            --theory-blue: #60a5fa;
            --theory-green: #4ade80;
            --theory-red: #f87171;
            --theory-header: #1c2230;
        }

        body,
        button,
        input,
        select,
        textarea,
        .content-wrapper,
        .theory-card,
        .reference-note,
        .sponsored-card {
            font-family: 'Roboto', sans-serif;
        }

        .page-header h2 {
            font-family: 'Roboto', sans-serif;
        }

        .page-header p {
            font-size: .9rem;
            line-height: 1.7;
        }

        .theory-header h4 {
            font-size: 1rem;
        }

        .theory-header p {
            font-size: .76rem;
            line-height: 1.55;
        }

        .theory-body p {
            font-family: 'Roboto', sans-serif;
            font-size: .9rem;
            line-height: 1.85;
        }

        .numbered-list,
        .concept-box span,
        .definition-list span,
        .application-item span,
        .materials-list span,
        .result-box span,
        .key-point-grid span {
            font-family: 'Roboto', sans-serif;
            font-size: .84rem;
            line-height: 1.75;
        }

        .section-label {
            font-size: .84rem;
        }

        .application-item strong,
        .definition-list strong {
            font-size: .82rem;
        }

        .sponsored-card {
            margin: 18px 0;
            padding: 16px 18px;
            border: 1px solid var(--theory-border);
            border-radius: 10px;
            background: var(--theory-bg);
            color: var(--theory-text);
            overflow: hidden;
            scroll-margin-top: 90px;
        }

        .ad-label {
            display: block;
            margin-bottom: 9px;
            color: var(--theory-muted);
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-align: right;
            text-transform: uppercase;
        }

        .sponsored-ad-slot {
            min-width: 0;
            min-height: 90px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
            border: 1px dashed var(--theory-border);
            border-radius: 7px;
            background: var(--theory-hover);
            overflow: hidden;
        }

        .sponsored-ad-slot iframe {
            display: block;
            max-width: 100%;
            border: 0;
        }

        .sponsored-ad-slot--300x250 {
            min-height: 266px;
        }

        .sponsored-ad-slot--468x60 {
            min-height: 76px;
        }

        .sponsored-ad-slot--160x300 {
            min-height: 316px;
        }

        .schematic-panel {
            margin: 14px 0 18px;
            padding: 16px;
            border: 1px solid var(--theory-border);
            border-radius: 9px;
            background: var(--theory-hover);
            overflow: hidden;
        }

        .schematic-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            color: var(--theory-text);
            font-size: .78rem;
        }

        .schematic-heading span {
            color: var(--theory-muted);
            font-size: .68rem;
        }

        .schematic-svg {
            display: block;
            width: 100%;
            max-height: 230px;
            color: var(--theory-text);
        }

        .schematic-board {
            fill: var(--theory-bg);
            stroke: var(--theory-blue);
        }

        .schematic-component {
            stroke: var(--theory-text);
        }

        .schematic-label {
            fill: var(--theory-text);
            font-family: 'Roboto', sans-serif;
            font-size: 13px;
            font-weight: 600;
        }

        .schematic-node {
            fill: var(--theory-blue);
        }

        .schematic-caption {
            margin: 8px 0 0 !important;
            color: var(--theory-muted) !important;
            font-size: .76rem !important;
            line-height: 1.65 !important;
        }

        .reference-list {
            margin: 0;
            padding-left: 24px;
            color: var(--theory-secondary);
        }

        .reference-list li {
            padding: 10px 0 12px 5px;
            border-bottom: 1px solid var(--theory-border);
            font-size: .84rem;
            line-height: 1.7;
        }

        .reference-list li:last-child {
            border-bottom: 0;
        }

        .reference-list strong {
            color: var(--theory-text);
        }

        .reference-list em {
            color: var(--theory-secondary);
        }

        .reference-list a {
            display: block;
            width: fit-content;
            max-width: 100%;
            color: var(--theory-blue);
            overflow-wrap: anywhere;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .reference-list span {
            display: block;
            margin-top: 4px;
            color: var(--theory-muted);
            font-size: .78rem;
        }

        .toc-floating-button {
            position: fixed;
            z-index: 1100;
            top: 88px;
            right: 24px;
            left: auto;
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 12px 14px;
            border: 1px solid rgba(255, 255, 255, .42);
            border-radius: 14px;
            background: rgba(71, 85, 105, .42);
            color: var(--theory-text);
            box-shadow: 0 6px 20px rgba(15, 23, 42, .12), inset 0 1px 0 rgba(255, 255, 255, .28);
            backdrop-filter: blur(16px) saturate(155%);
            -webkit-backdrop-filter: blur(16px) saturate(155%);
            font: 700 .76rem 'Roboto', sans-serif;
            cursor: grab;
            user-select: none;
            touch-action: none;
            opacity: .78;
            transition: background .2s ease, opacity .2s ease, box-shadow .2s ease;
        }

        .toc-floating-button i {
            font-size: 1.05rem;
        }

        .toc-floating-button:hover {
            background: rgba(100, 116, 139, .58);
            opacity: .94;
            box-shadow: 0 8px 24px rgba(15, 23, 42, .16), inset 0 1px 0 rgba(255, 255, 255, .34);
        }

        .toc-floating-button.is-dragging {
            cursor: grabbing;
            opacity: .92;
        }

        .toc-floating-panel {
            position: fixed;
            z-index: 1099;
            top: 145px;
            right: 24px;
            left: auto;
            display: flex;
            flex-direction: column;
            width: min(360px, calc(100vw - 32px));
            max-height: min(78vh, 720px);
            margin: 0 !important;
            overflow: hidden;
            background: rgba(255, 255, 255, .76);
            border: 1px solid rgba(255, 255, 255, .58);
            box-shadow: 0 16px 44px rgba(15, 23, 42, .18), inset 0 1px 0 rgba(255, 255, 255, .72);
            backdrop-filter: blur(22px) saturate(165%);
            -webkit-backdrop-filter: blur(22px) saturate(165%);
            transform: translateY(-6px);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: transform .22s ease, opacity .22s ease, visibility .22s ease;
        }

        .toc-floating-panel.is-open {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .toc-floating-panel .theory-header {
            position: relative;
            z-index: 2;
            flex: 0 0 auto;
            background: rgba(255, 255, 255, .34);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

        .toc-minimize-button {
            display: grid;
            place-items: center;
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            border: 1px solid var(--theory-border);
            border-radius: 7px;
            background: var(--theory-hover);
            color: var(--theory-text);
            cursor: pointer;
        }

        html[data-theme="dark"] .toc-floating-button {
            background: rgba(148, 163, 184, .22);
            color: #e2e8f0;
            border-color: rgba(203, 213, 225, .2);
        }

        html[data-theme="dark"] .toc-floating-button:hover {
            background: rgba(148, 163, 184, .34);
        }

        html[data-theme="dark"] .toc-floating-panel {
            background: rgba(15, 23, 42, .78);
            border-color: rgba(148, 163, 184, .25);
        }

        html[data-theme="dark"] .toc-floating-panel .theory-header,
        html[data-theme="dark"] .toc-floating-panel .theory-body {
            background: rgba(15, 23, 42, .32);
        }

        .toc-floating-panel .theory-body {
            flex: 1 1 auto;
            min-height: 0;
            max-height: calc(min(68vh, 620px) - 72px);
            padding: 12px;
            background: rgba(255, 255, 255, .18);
            overflow-y: auto;
            overflow-x: hidden;
            overscroll-behavior: contain;
            scrollbar-gutter: stable;
        }

        .toc-floating-panel .toc-grid {
            grid-template-columns: 1fr;
        }

        .toc-floating-panel .toc-grid a {
            min-height: 42px;
        }

        @media(max-width:700px) {
            .toc-floating-button {
                right: 12px;
                top: 82px;
                padding: 11px 12px;
                border-radius: 13px;
            }

            .toc-floating-button span {
                display: none;
            }

            .toc-floating-panel {
                right: 12px;
                left: auto;
                top: 138px;
                width: min(340px, calc(100vw - 24px));
            }
        }

        .async-lab-footer {
            margin: 32px 0 0;
            padding: 24px 18px;
            text-align: center;
            border-top: 1px solid var(--theory-border);
            color: var(--theory-muted);
            background: var(--theory-hover);
            border-radius: 12px
        }

        .async-lab-footer p {
            margin: 4px 0
        }

        .async-lab-footer small {
            display: block;
            margin-top: 10px
        }

        .review-question-heading {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 10px
        }

        .review-question-heading .answer-toggle {
            order: -1
        }

        .report-rubric-wrap {
            width: 100%;
            overflow-x: auto;
            margin: 14px 0;
            border: 1px solid var(--theory-border);
            border-radius: 8px;
        }

        .report-rubric {
            width: 100%;
            min-width: 620px;
            border-collapse: collapse;
            color: var(--theory-text);
            font-size: .78rem;
        }

        .likert-rubric {
            min-width: 1180px;
        }

        .likert-rubric th:not(:first-child),
        .likert-rubric td:not(:first-child) {
            min-width: 145px;
        }

        .likert-rubric th:first-child,
        .likert-rubric td:first-child {
            min-width: 180px;
        }

        .report-rubric th,
        .report-rubric td {
            padding: 11px 12px;
            border-bottom: 1px solid var(--theory-border);
            text-align: left;
            vertical-align: top;
            line-height: 1.55;
        }

        .report-rubric thead th {
            background: var(--theory-hover);
            color: var(--theory-text);
            font-weight: 800;
        }

        .report-rubric td:last-child,
        .report-rubric th:last-child {
            width: 72px;
            text-align: center;
            font-weight: 800;
            white-space: nowrap;
        }

        .report-rubric tbody tr:last-child td {
            border-bottom: 0;
        }

        .report-rubric tfoot th {
            background: var(--theory-hover);
            border-top: 2px solid var(--theory-border);
            border-bottom: 0;
        }

        .theory-card,
        .reference-note {
            margin-bottom: 16px;
            background: var(--theory-bg);
            border: 1px solid var(--theory-border);
            border-radius: 10px;
            overflow: hidden;
            scroll-margin-top: 90px;
        }

        .theory-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 17px 19px;
            border-bottom: 1px solid var(--theory-border);
        }

        .theory-header h4 {
            margin: 0 0 4px;
            color: var(--theory-text);
            font-size: .92rem;
            font-weight: 700;
        }

        .theory-header p {
            margin: 0;
            color: var(--theory-muted);
            font-size: .68rem;
        }

        .theory-badge,
        .statement-number {
            padding: 6px 9px;
            border-radius: 5px;
            background: var(--theory-hover);
            color: var(--theory-blue);
            font-size: .62rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .theory-body {
            padding: 19px;
        }

        .theory-body p {
            margin: 0 0 13px;
            color: var(--theory-secondary);
            font-family: 'Roboto', sans-serif;
            font-size: .82rem;
            line-height: 1.7;
        }

        .theory-body strong {
            color: var(--theory-text);
        }

        .concept-box,
        .definition-box {
            padding: 14px 16px;
            border-radius: 7px;
            background: var(--theory-hover);
        }

        .concept-box {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin-top: 16px;
            border-left: 4px solid var(--theory-blue);
        }

        .concept-box strong,
        .definition-box strong {
            font-size: .73rem;
        }

        .concept-box span,
        .definition-box span {
            color: var(--theory-muted);
            font-family: 'Roboto', sans-serif;
            font-size: .79rem;
            line-height: 1.7;
        }

        .section-label {
            margin: 21px 0 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--theory-border);
            color: var(--theory-blue);
            font-size: .76rem;
            font-weight: 800;
        }

        .numbered-list {
            margin: 0 0 16px;
            padding-left: 24px;
            color: var(--theory-secondary);
            font-family: 'Roboto', sans-serif;
            font-size: .8rem;
            line-height: 1.8;
        }

        .numbered-list li {
            padding-left: 5px;
            margin-bottom: 3px;
        }

        .toc-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .toc-grid a {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 13px 14px;
            border: 1px solid var(--theory-border);
            border-radius: 7px;
            background: var(--theory-hover);
            color: var(--theory-text);
            text-decoration: none;
            transition: .2s ease;
        }

        .toc-grid a:hover {
            border-color: var(--theory-blue);
            transform: translateY(-1px);
        }

        .toc-grid a span {
            color: var(--theory-blue);
            font-size: .68rem;
            font-weight: 800;
        }

        .toc-grid a strong {
            flex: 1;
            font-size: .72rem;
        }

        .toc-grid a i {
            color: var(--theory-muted);
            font-size: .75rem;
        }

        .application-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
        }

        .application-item {
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding: 18px;
            border-right: 1px solid var(--theory-border);
            border-bottom: 1px solid var(--theory-border);
        }

        .application-item:nth-child(3n) {
            border-right: 0;
        }

        .application-item:nth-last-child(-n+3) {
            border-bottom: 0;
        }

        .application-item i {
            color: var(--theory-blue);
            font-size: 1.1rem;
        }

        .application-item strong {
            font-size: .72rem;
        }

        .application-item span {
            color: var(--theory-muted);
            font-family: 'Roboto', sans-serif;
            font-size: .74rem;
            line-height: 1.5;
        }

        .result-box {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-top: 15px;
            padding: 14px 16px;
            border-left: 4px solid var(--theory-green);
            border-radius: 5px;
            background: rgba(22, 163, 74, .07);
        }

        .result-box strong {
            color: var(--theory-green);
            font-size: .75rem;
        }

        .result-box span {
            color: var(--theory-secondary);
            font-family: 'Roboto', sans-serif;
            font-size: .78rem;
            line-height: 1.65;
        }

        .warning-box {
            border-left-color: var(--theory-red);
            background: rgba(220, 38, 38, .06);
        }

        .warning-box strong {
            color: var(--theory-red);
        }

        .materials-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-top: 12px;
        }

        .materials-list span {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 10px 12px;
            border: 1px solid var(--theory-border);
            border-radius: 6px;
            color: var(--theory-secondary);
            font-family: 'Roboto', sans-serif;
            font-size: .77rem;
        }

        .materials-list i {
            color: var(--theory-green);
        }

        .definition-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .definition-list>div {
            display: flex;
            flex-direction: column;
            gap: 5px;
            padding: 13px 15px;
            border: 1px solid var(--theory-border);
            border-radius: 7px;
            background: var(--theory-hover);
        }

        .definition-list strong {
            color: var(--theory-blue);
            font-size: .74rem;
        }

        .definition-list span {
            color: var(--theory-secondary);
            font-family: 'Roboto', sans-serif;
            font-size: .77rem;
            line-height: 1.6;
        }

        .reference-note-title {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 14px 17px;
            border-bottom: 1px solid var(--theory-border);
            color: var(--theory-text);
            font-size: .8rem;
            font-weight: 700;
        }

        .reference-note-title i {
            color: var(--theory-blue);
        }

        .key-point-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
        }

        .key-point-grid>div {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 14px 16px;
            border-right: 1px solid var(--theory-border);
            border-bottom: 1px solid var(--theory-border);
        }

        .key-point-grid>div:nth-child(3n) {
            border-right: 0;
        }

        .key-point-grid>div:nth-last-child(-n+3) {
            border-bottom: 0;
        }

        .key-point-grid strong {
            color: var(--theory-blue);
            font-size: .67rem;
        }

        .key-point-grid span {
            color: var(--theory-muted);
            font-family: 'Roboto', sans-serif;
            font-size: .74rem;
            line-height: 1.5;
        }

        .back-to-top {
            display: flex;
            justify-content: flex-end;
            margin: 4px 0 20px;
        }

        .back-to-top a {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 12px;
            border: 1px solid var(--theory-border);
            border-radius: 6px;
            color: var(--theory-blue);
            font-size: .72rem;
            font-weight: 700;
            text-decoration: none;
        }

        @media (max-width: 950px) {
            .application-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .application-item:nth-child(3n) {
                border-right: 1px solid var(--theory-border);
            }

            .application-item:nth-child(2n) {
                border-right: 0;
            }

            .application-item:nth-last-child(-n+3) {
                border-bottom: 1px solid var(--theory-border);
            }

            .application-item:nth-last-child(-n+2) {
                border-bottom: 0;
            }

            .key-point-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .key-point-grid>div:nth-child(3n) {
                border-right: 1px solid var(--theory-border);
            }

            .key-point-grid>div:nth-child(2n) {
                border-right: 0;
            }

            .key-point-grid>div:nth-last-child(-n+3) {
                border-bottom: 1px solid var(--theory-border);
            }

            .key-point-grid>div:nth-last-child(-n+2) {
                border-bottom: 0;
            }
        }

        @media (max-width: 650px) {
            .sponsored-ad-slot {
                min-height: 90px;
            }

            .theory-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .toc-grid,
            .definition-list,
            .materials-list,
            .application-grid,
            .key-point-grid {
                grid-template-columns: 1fr;
            }

            .application-item,
            .application-item:nth-child(2n),
            .application-item:nth-child(3n),
            .key-point-grid>div,
            .key-point-grid>div:nth-child(2n),
            .key-point-grid>div:nth-child(3n) {
                border-right: 0;
                border-bottom: 1px solid var(--theory-border);
            }

            .application-item:last-child,
            .key-point-grid>div:last-child {
                border-bottom: 0;
            }
        }


        /* COURSE OVERVIEW - COURSE INFORMATION TABLE */
        .course-info-table-wrap {
            width: 100%;
            overflow-x: auto;
            margin: 12px 0 20px;
            border: 1px solid var(--theory-border);
            border-radius: 9px;
        }

        .course-info-table {
            width: 100%;
            border-collapse: collapse;
            color: var(--theory-text);
            font-size: .82rem;
            line-height: 1.55;
        }

        .course-info-table th,
        .course-info-table td {
            padding: 12px 14px;
            border-bottom: 1px solid var(--theory-border);
            text-align: left;
            vertical-align: middle;
        }

        .course-info-table th {
            width: 28%;
            min-width: 175px;
            background: var(--theory-hover);
            color: var(--theory-secondary);
            font-weight: 750;
        }

        .course-info-table td {
            background: var(--theory-bg);
        }

        .course-info-table tr:last-child th,
        .course-info-table tr:last-child td {
            border-bottom: 0;
        }

        @media(max-width:600px) {
            .course-info-table {
                font-size: .76rem;
            }

            .course-info-table th,
            .course-info-table td {
                padding: 10px;
            }

            .course-info-table th {
                min-width: 125px;
                width: 36%;
            }
        }

        /* GRADE COMPUTATION - INFORMATIONAL DISPLAY */
        .grade-weight-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin: 16px 0;
        }

        .grade-weight-grid>div {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding: 14px;
            border: 1px solid var(--theory-border);
            border-radius: 9px;
            background: var(--theory-hover);
        }

        .grade-weight-grid strong {
            color: var(--theory-blue);
            font-size: 1.35rem;
        }

        .grade-weight-grid span {
            color: var(--theory-muted);
            font-size: .75rem;
        }

        .grade-formula {
            padding: 13px 15px;
            border-left: 3px solid var(--theory-blue);
            border-radius: 6px;
            background: var(--theory-hover);
            color: var(--theory-text);
            font-size: .83rem;
            line-height: 1.7;
        }

        .grade-formula strong {
            display: block;
            margin-bottom: 3px;
        }

        .grade-example-title {
            margin: 18px 0 7px;
            color: var(--theory-text);
            font-size: .95rem;
        }

        .grade-example-table-wrap {
            width: 100%;
            overflow-x: auto;
            margin: 12px 0 16px;
        }

        .grade-example-table {
            width: 100%;
            min-width: 540px;
            border-collapse: collapse;
            color: var(--theory-text);
            font-size: .78rem;
        }

        .grade-example-table th,
        .grade-example-table td {
            padding: 11px 12px;
            border: 1px solid var(--theory-border);
            text-align: left;
        }

        .grade-example-table thead th,
        .grade-example-table tfoot th {
            background: var(--theory-hover);
            color: var(--theory-secondary);
            font-weight: 700;
        }

        .grade-example-table tbody td strong,
        .grade-example-table tfoot th:last-child {
            color: var(--theory-blue);
        }

        @media(max-width:650px) {
            .grade-weight-grid {
                grid-template-columns: 1fr;
            }
        }

        /* INTERACTIVE GPIO SIMULATORS */
        .simulator-panel {
            padding: 17px;
            margin: 18px 0;
            border: 1px solid var(--theory-border);
            border-radius: 10px;
            background: var(--theory-bg);
        }

        .simulator-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 15px;
        }

        .simulator-heading>div {
            display: flex;
            align-items: flex-start;
            gap: 11px;
        }

        .simulator-index {
            display: grid;
            place-items: center;
            flex: 0 0 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--theory-hover);
            color: var(--theory-blue);
            font-size: .72rem;
            font-weight: 800;
        }

        .simulator-heading h5 {
            margin: 0 0 4px;
            color: var(--theory-text);
            font-size: .9rem;
        }

        .simulator-heading p {
            margin: 0;
            color: var(--theory-muted);
            font-size: .72rem;
        }

        .simulator-tag {
            padding: 5px 8px;
            border-radius: 5px;
            background: var(--theory-hover);
            color: var(--theory-blue);
            font-size: .62rem;
            font-weight: 800;
        }

        .simulator-grid {
            display: grid;
            grid-template-columns: minmax(210px, .75fr) minmax(0, 1.4fr);
            gap: 14px;
        }

        .simulator-controls,
        .sim-board {
            min-width: 0;
            padding: 15px;
            border: 1px solid var(--theory-border);
            border-radius: 8px;
            background: var(--theory-hover);
        }

        .simulator-controls label {
            display: block;
            margin: 0 0 7px;
            color: var(--theory-text);
            font-size: .72rem;
            font-weight: 700;
        }

        .simulator-controls select {
            width: 100%;
            margin-bottom: 14px;
            padding: 9px 10px;
            border: 1px solid var(--theory-border);
            border-radius: 6px;
            background: var(--theory-bg);
            color: var(--theory-text);
        }

        .sim-fixed-pin {
            display: flex;
            align-items: center;
            gap: 8px;
            min-height: 39px;
            margin: 0 0 14px;
            padding: 9px 11px;
            border: 1px solid var(--theory-border);
            border-radius: 6px;
            background: var(--theory-bg);
            color: var(--theory-blue);
            font-size: .75rem;
            font-weight: 800;
        }

        .sim-fixed-pin i {
            font-size: .9rem;
        }

        .sim-toggle-row {
            display: flex;
            gap: 7px;
            margin-bottom: 15px;
        }

        .sim-state-btn {
            flex: 1;
            padding: 10px;
            border: 1px solid var(--theory-border);
            border-radius: 6px;
            background: var(--theory-bg);
            color: var(--theory-text);
            font-weight: 800;
            cursor: pointer;
        }

        .sim-state-btn.active {
            border-color: var(--theory-blue);
            background: var(--theory-blue);
            color: #fff;
        }

        .sim-readout {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
            padding: 10px;
            border: 1px solid var(--theory-border);
            border-radius: 6px;
            background: var(--theory-bg);
        }

        .sim-readout span {
            color: var(--theory-muted);
            font-size: .68rem;
        }

        .sim-readout strong {
            color: var(--theory-blue);
            font-size: .75rem;
            text-align: right;
        }

        .sim-board {
            display: grid;
            grid-template-columns: minmax(110px, .65fr) minmax(0, 1.35fr);
            gap: 13px;
            align-items: stretch;
        }

        .sim-led-area,
        .sim-input-visual,
        .sim-pwm-visual {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 150px;
            padding: 12px;
            border: 1px solid var(--theory-border);
            border-radius: 7px;
            background: var(--theory-bg);
            text-align: center;
        }

        .sim-led {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 5px solid #9ca3af;
            background: #d1d5db;
            box-shadow: inset 0 0 0 5px rgba(255, 255, 255, .25);
            transition: background .15s ease, box-shadow .15s ease;
        }

        .sim-led.on {
            border-color: #f59e0b;
            background: #facc15;
            box-shadow: 0 0 10px rgba(250, 204, 21, .65), 0 0 28px rgba(250, 204, 21, .45);
        }

        .sim-led-area strong,
        .sim-input-visual strong,
        .sim-pwm-visual strong {
            color: var(--theory-text);
            font-size: .72rem;
        }

        .sim-led-area span,
        .sim-input-visual span,
        .sim-pwm-visual span {
            color: var(--theory-muted);
            font-size: .64rem;
            line-height: 1.5;
        }

        .sim-code {
            min-width: 0;
            padding: 12px;
            border: 1px solid var(--theory-border);
            border-radius: 7px;
            background: var(--theory-bg);
            overflow-x: auto;
        }

        .sim-code>span {
            display: block;
            margin-bottom: 8px;
            color: var(--theory-muted);
            font-size: .64rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .sim-code pre {
            margin: 0;
            color: var(--theory-text);
            font: .68rem/1.65 "Courier New", monospace;
        }

        .sim-code b {
            color: var(--theory-blue);
        }

        .sim-explanation {
            margin: 12px 0 0 !important;
            padding: 11px 13px;
            border-radius: 6px;
            background: var(--theory-hover);
            color: var(--theory-secondary) !important;
            font-size: .74rem !important;
        }

        .sim-push-button {
            width: 100%;
            min-height: 48px;
            margin: 3px 0 5px;
            border: 1px solid var(--theory-blue);
            border-radius: 7px;
            background: var(--theory-bg);
            color: var(--theory-blue);
            font-size: .72rem;
            font-weight: 800;
            cursor: pointer;
            touch-action: manipulation;
        }

        .sim-push-button:active,
        .sim-push-button.pressed {
            transform: translateY(1px);
            background: var(--theory-blue);
            color: #fff;
        }

        .sim-input-indicator {
            width: 24px;
            height: 24px;
            border: 4px solid var(--theory-green);
            border-radius: 50%;
            background: #bbf7d0;
        }

        .sim-input-indicator.low {
            border-color: var(--theory-red);
            background: #fecaca;
        }

        #simPwmDuty {
            width: 100%;
            accent-color: var(--theory-blue);
            cursor: pointer;
        }

        .sim-range-labels {
            display: flex;
            justify-content: space-between;
            color: var(--theory-muted);
            font-size: .64rem;
        }

        .sim-wave-wrap {
            height: 150px;
            min-width: 0;
            padding: 8px;
            border: 1px solid var(--theory-border);
            border-radius: 7px;
            background: var(--theory-bg);
        }

        #simPwmWave {
            width: 100%;
            height: 100%;
            display: block;
        }

        @media(max-width:800px) {
            .simulator-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width:520px) {
            .sim-board {
                grid-template-columns: 1fr;
            }

            .simulator-heading {
                flex-direction: column;
            }
        }

        .experiment-list {
            display: grid;
            gap: 12px;
            padding-left: 24px;
            margin: 18px 0;
        }

        .experiment-list li {
            padding: 12px 14px;
            border: 1px solid var(--theory-border);
            border-radius: 8px;
            background: var(--theory-bg);
            color: var(--theory-text);
        }

        .experiment-list li::marker {
            color: var(--theory-blue);
            font-weight: 700;
        }

        .experiment-list li strong {
            display: block;
            margin-bottom: 5px;
            font-size: .9rem;
        }

        .experiment-list li span {
            display: block;
            color: var(--theory-muted);
            font-size: .82rem;
            line-height: 1.6;
        }

        /* Image preview buttons and modal for Section 9 materials */
        .material-reference-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 9px;
            margin: 12px 0 22px
        }

        .material-reference-list>span {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 12px;
            border: 1px solid var(--theory-border);
            border-radius: 10px;
            background: var(--theory-hover);
            min-width: 0
        }

        .material-image-trigger {
            flex: 0 0 auto;
            width: 34px;
            height: 34px;
            border: 1px solid var(--theory-border);
            border-radius: 9px;
            background: var(--theory-bg);
            color: var(--theory-blue);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            transition: background .2s, transform .2s
        }

        .material-image-trigger:hover {
            background: color-mix(in srgb, var(--theory-blue) 12%, var(--theory-bg));
            transform: translateY(-1px)
        }

        .material-image-citations {
            margin: 18px 0;
            padding: 14px 16px;
            border: 1px solid var(--theory-border);
            border-radius: 12px;
            background: var(--theory-hover);
            font-size: .82rem
        }

        .material-image-citations p {
            margin: 6px 0 8px;
            color: var(--theory-muted);
            line-height: 1.55
        }

        .material-image-citations ol {
            margin: 0;
            padding-left: 22px;
            columns: 2;
            column-gap: 28px
        }

        .material-image-citations li {
            break-inside: avoid;
            margin: 4px 0
        }

        .material-image-citations a {
            color: var(--theory-blue);
            text-decoration: underline;
            text-underline-offset: 2px
        }

        .material-image-modal {
            width: min(92vw, 760px);
            max-width: 760px;
            max-height: 88vh;
            padding: 0;
            border: 1px solid var(--theory-border);
            border-radius: 16px;
            background: var(--theory-bg);
            color: var(--theory-text);
            box-shadow: 0 24px 80px rgba(0, 0, 0, .35)
        }

        .material-image-modal::backdrop {
            background: rgba(0, 0, 0, .72);
            backdrop-filter: blur(3px)
        }

        .material-image-modal-header,
        .material-image-modal-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px
        }

        .material-image-modal-header {
            border-bottom: 1px solid var(--theory-border)
        }

        .material-image-modal-body {
            padding: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 180px
        }

        .material-image-modal-body img {
            display: block;
            max-width: 100%;
            max-height: 65vh;
            object-fit: contain;
            border-radius: 8px
        }

        .material-modal-close {
            width: 34px;
            height: 34px;
            border: 0;
            border-radius: 8px;
            background: var(--theory-hover);
            color: var(--theory-text);
            cursor: pointer
        }

        .material-image-modal-footer {
            border-top: 1px solid var(--theory-border);
            justify-content: flex-end;
            font-size: .8rem
        }

        .material-image-modal-footer a {
            color: var(--theory-blue)
        }

        @media(max-width:575px) {
            .material-reference-list {
                grid-template-columns: 1fr
            }

            .material-image-citations ol {
                columns: 1
            }

            .material-image-modal {
                width: 94vw
            }
        }

        /* Student learning support sections and answer-reveal review questions */
        .learning-cycle-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin: 18px 0
        }

        .learning-cycle-grid article,
        .checklist-columns>div {
            border: 1px solid var(--theory-border);
            background: var(--theory-hover);
            border-radius: 14px;
            padding: 16px;
            min-width: 0
        }

        .learning-step {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: color-mix(in srgb, var(--theory-blue) 12%, transparent);
            color: var(--theory-blue);
            font-weight: 800;
            font-size: .78rem;
            margin-bottom: 10px
        }

        .learning-cycle-grid strong,
        .troubleshooting-list strong {
            display: block;
            color: var(--theory-text);
            margin-bottom: 6px
        }

        .learning-cycle-grid p,
        .troubleshooting-list span {
            display: block;
            color: var(--theory-muted);
            font-size: .9rem;
            line-height: 1.6;
            margin: 0
        }

        .troubleshooting-list {
            display: grid;
            gap: 0;
            border: 1px solid var(--theory-border);
            border-radius: 14px;
            overflow: hidden;
            margin: 16px 0
        }

        .troubleshooting-list>div {
            padding: 14px 16px;
            background: var(--theory-bg);
            border-bottom: 1px solid var(--theory-border)
        }

        .troubleshooting-list>div:last-child {
            border-bottom: 0
        }

        .checklist-columns {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px
        }

        .checklist-columns h5 {
            margin: 0 0 10px;
            color: var(--theory-text);
            font-size: 1rem
        }

        .checklist-columns ul {
            margin: 0;
            padding-left: 20px;
            color: var(--theory-secondary);
            line-height: 1.8
        }

        .review-question-list {
            display: grid;
            gap: 12px;
            margin-top: 16px
        }

        .review-question {
            border: 1px solid var(--theory-border);
            border-radius: 13px;
            background: var(--theory-bg);
            overflow: hidden
        }

        .review-question-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 15px 16px
        }

        .review-question-heading strong {
            color: var(--theory-text);
            line-height: 1.55;
            font-size: .94rem
        }

        .guide-questions,
        .guide-question,
        .guide-questions *,
        .guide-question *,
        .question-list,
        .question-list *,
        .question-item,
        .question-item * {
            text-align: left !important
        }

        #review-questions .theory-body,
        #review-questions .review-question-list,
        #review-questions .review-question,
        #review-questions .review-question-heading,
        #review-questions .review-question-heading strong,
        #review-questions .review-answer {
            text-align: left !important
        }

        /* Keep every question prompt, instruction, and answer consistently left-aligned. */
        .review-question,
        .review-question *,
        .guide-questions,
        .guide-questions *,
        .guide-question,
        .guide-question *,
        .question-list,
        .question-list *,
        .question-item,
        .question-item *,
        .question-section,
        .question-section *,
        .question-card,
        .question-card *,
        .lab-question,
        .lab-question *,
        .experiment-question,
        .experiment-question * {
            text-align: left !important
        }

        .circuit-reference-image {
            width: 100%;
            height: 520px;
            border: 1px solid var(--theory-border);
            border-radius: 10px;
            overflow: hidden;
            background: var(--theory-bg)
        }

        .circuit-reference-image iframe {
            display: block;
            width: 100%;
            height: 100%;
            border: 0
        }

        .circuit-guidelines-list {
            line-height: 1.7
        }

        .circuit-guidelines-list li {
            margin-bottom: 9px
        }

        @media(max-width:600px) {
            .circuit-reference-image {
                height: 390px
            }
        }

        .answer-toggle {
            flex: 0 0 auto;
            border: 1px solid var(--theory-border);
            border-radius: 9px;
            background: var(--theory-hover);
            color: var(--theory-secondary);
            padding: 8px 12px;
            font: 600 .82rem inherit;
            cursor: pointer;
            transition: background .2s, border-color .2s
        }

        .answer-toggle:hover {
            border-color: var(--theory-blue);
            color: var(--theory-blue)
        }

        .review-answer {
            padding: 0 16px 16px 16px;
            color: var(--theory-secondary);
            font-size: .92rem;
            line-height: 1.65
        }

        .review-answer:not([hidden]) {
            display: block
        }

        @media(max-width:850px) {
            .learning-cycle-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }
        }

        @media(max-width:600px) {

            .learning-cycle-grid,
            .checklist-columns {
                grid-template-columns: 1fr
            }

            .review-question-heading {
                align-items: flex-start;
                flex-direction: column
            }

            .answer-toggle {
                align-self: flex-start
            }
        }


        .schematic-reference-trigger {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin: 8px 0 18px;
            padding: 12px 17px;
            border: 1px solid var(--theory-blue);
            border-radius: 11px;
            background: var(--theory-blue);
            color: #fff;
            font: 600 .92rem inherit;
            cursor: pointer;
            transition: filter .2s, transform .2s
        }

        .schematic-reference-trigger:hover {
            filter: brightness(1.08);
            transform: translateY(-1px)
        }

        .schematic-reference-modal {
            width: min(1100px, 94vw);
            height: min(820px, 90vh);
            max-width: none;
            max-height: none;
            padding: 0;
            border: 1px solid var(--theory-border);
            border-radius: 16px;
            background: var(--theory-bg);
            color: var(--theory-text);
            box-shadow: 0 24px 80px rgba(0, 0, 0, .35);
            overflow: hidden
        }

        .schematic-reference-modal::backdrop {
            background: rgba(8, 15, 30, .72);
            backdrop-filter: blur(4px)
        }

        .schematic-modal-header,
        .schematic-modal-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 13px 17px;
            background: var(--theory-card);
            border-bottom: 1px solid var(--theory-border)
        }

        .schematic-modal-header>div {
            display: grid;
            gap: 3px
        }

        .schematic-modal-header strong {
            font-size: 1rem
        }

        .schematic-modal-header span,
        .schematic-modal-footer span {
            font-size: .82rem;
            color: var(--theory-secondary)
        }

        .schematic-modal-close {
            width: 36px;
            height: 36px;
            flex: 0 0 auto;
            border: 1px solid var(--theory-border);
            border-radius: 9px;
            background: var(--theory-bg);
            color: var(--theory-text);
            cursor: pointer
        }

        .schematic-modal-content {
            height: calc(100% - 112px);
            background: #fff
        }

        .schematic-modal-content iframe {
            display: block;
            width: 100%;
            height: 100%;
            border: 0;
            background: #fff
        }

        .schematic-modal-footer {
            border-top: 1px solid var(--theory-border);
            border-bottom: 0;
            flex-wrap: wrap
        }

        .schematic-modal-footer a {
            color: var(--theory-blue);
            font-weight: 600;
            text-decoration: none
        }

        @media(max-width:600px) {
            .schematic-reference-modal {
                width: 96vw;
                height: 92vh;
                border-radius: 12px
            }

            .schematic-modal-footer {
                align-items: flex-start;
                flex-direction: column
            }

            .schematic-modal-content {
                height: calc(100% - 145px)
            }
        }


        .code-example {
            border: 1px solid var(--theory-border);
            border-radius: 12px;
            overflow: hidden;
            margin: 16px 0;
            background: var(--theory-header)
        }

        .code-example-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 11px 15px;
            border-bottom: 1px solid var(--theory-border);
            color: var(--theory-text);
            font-size: 12px
        }

        .code-example-header span {
            font-size: 10px;
            letter-spacing: .08em;
            color: var(--theory-blue);
            font-weight: 800
        }

        .code-example pre {
            margin: 0;
            padding: 17px;
            overflow-x: auto;
            color: var(--theory-text);
            font-size: 13px;
            line-height: 1.7;
            tab-size: 4
        }

        .code-example code {
            font-family: Consolas, Monaco, 'Courier New', monospace;
            white-space: pre
        }

        .theory-body code {
            font-family: Consolas, Monaco, 'Courier New', monospace;
            background: var(--theory-header);
            border: 1px solid var(--theory-border);
            border-radius: 4px;
            padding: 1px 4px;
            font-size: .92em
        }

        .code-example code {
            background: transparent;
            border: 0;
            padding: 0
        }

        .course-info-table {
            width: 100%;
            border-collapse: collapse
        }

        .course-info-table th,
        .course-info-table td {
            padding: 10px 12px;
            border-bottom: 1px solid var(--theory-border);
            text-align: left;
            vertical-align: top
        }

        .course-info-table th {
            color: var(--theory-secondary);
            font-size: 12px
        }

        .course-info-table td {
            color: var(--theory-text);
            font-size: 13px
        }

        .reference-list li {
            margin: 0 0 13px;
            padding-left: 4px
        }

        .reference-list span {
            display: block;
            color: var(--theory-muted);
            font-size: 13px;
            margin-top: 3px
        }


        /* Interactive Python virtual labs */
        .python-lab {
            border: 1px solid var(--theory-border);
            border-radius: 14px;
            padding: 18px;
            margin: 22px 0;
            background: var(--theory-bg)
        }

        .python-lab-heading {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            margin-bottom: 16px
        }

        .python-lab-number {
            flex: 0 0 auto;
            border-radius: 8px;
            padding: 7px 9px;
            background: var(--theory-header);
            color: var(--theory-blue);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .08em
        }

        .python-lab-heading h5 {
            margin: 0 0 4px;
            color: var(--theory-text);
            font-size: 16px
        }

        .python-lab-heading p {
            margin: 0;
            color: var(--theory-muted);
            font-size: 13px
        }

        .python-lab-controls {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 10px;
            align-items: end;
            margin: 12px 0
        }

        .python-lab-controls label {
            display: block;
            grid-column: 1/-1;
            margin-bottom: -5px;
            color: var(--theory-secondary);
            font-size: 12px;
            font-weight: 700
        }

        .python-lab-controls input {
            width: 100%;
            min-width: 0;
            min-height: 42px;
            border: 1px solid var(--theory-border);
            border-radius: 9px;
            padding: 9px 11px;
            background: var(--theory-header);
            color: var(--theory-text);
            font: inherit;
            font-size: 14px;
            outline: none
        }

        .python-lab-controls input:focus {
            border-color: var(--theory-blue);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--theory-blue) 14%, transparent)
        }

        .python-lab-run {
            min-height: 42px;
            border: 0;
            border-radius: 9px;
            padding: 9px 16px;
            background: var(--theory-blue);
            color: #fff;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap
        }

        .python-lab-run:hover {
            filter: brightness(1.08)
        }

        .lab-two-column {
            grid-template-columns: repeat(2, minmax(0, 1fr))
        }

        .lab-two-column>div {
            min-width: 0
        }

        .lab-two-column>div label {
            margin: 0 0 6px
        }

        .lab-two-column .lab-full {
            grid-column: 1/-1
        }

        .lab-two-column .python-lab-run {
            justify-self: start
        }

        .python-lab-output {
            min-height: 54px;
            margin: 14px 0;
            padding: 13px 15px;
            border: 1px solid var(--theory-border);
            border-left: 4px solid var(--theory-blue);
            border-radius: 9px;
            background: var(--theory-header);
            color: var(--theory-text);
            font-size: 14px;
            line-height: 1.7;
            overflow-wrap: anywhere
        }

        .python-lab-preoutput {
            white-space: pre-wrap;
            font-family: Consolas, Monaco, 'Courier New', monospace
        }

        .python-lab-output.is-error {
            border-left-color: #d97757
        }

        .python-lab-code {
            margin-top: 14px;
            color: var(--theory-secondary);
            font-size: 12px
        }

        .python-lab-code pre {
            margin: 8px 0 0;
            padding: 13px;
            border: 1px solid var(--theory-border);
            border-radius: 9px;
            overflow-x: auto;
            background: var(--theory-header);
            color: var(--theory-text);
            font-size: 12px;
            line-height: 1.6
        }

        .python-lab-code code {
            background: transparent;
            border: 0;
            padding: 0
        }

        .python-lab-challenge {
            margin-top: 20px;
            padding: 16px;
            border: 1px dashed var(--theory-blue);
            border-radius: 12px;
            background: var(--theory-header);
            color: var(--theory-text)
        }

        .python-lab-challenge p {
            margin: 6px 0
        }

        .python-lab-challenge li {
            margin: 7px 0;
            color: var(--theory-secondary)
        }

        @media(max-width:600px) {
            .python-lab {
                padding: 13px
            }

            .python-lab-controls,
            .lab-two-column {
                grid-template-columns: 1fr
            }

            .python-lab-controls label {
                grid-column: auto
            }

            .lab-two-column .lab-full {
                grid-column: auto
            }

            .python-lab-run {
                width: 100%
            }

            .python-lab-heading {
                gap: 9px
            }
        }




        /* Full-width historical technology rows */
        .technology-timeline {
            display: flex;
            flex-direction: column;
            width: 100%;
            gap: 18px;
            margin: 18px 0 24px;
        }

        .technology-row {
            display: grid;
            grid-template-columns: minmax(220px, 34%) minmax(0, 1fr);
            align-items: stretch;
            width: 100%;
            min-width: 0;
            gap: 24px;
            margin: 0;
            padding: 18px;
            box-sizing: border-box;
            border: 1px solid var(--theory-border);
            border-radius: 14px;
            background: var(--theory-bg);
            color: var(--theory-text);
        }

        .technology-image {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-width: 0;
            margin: 0;
            padding: 12px;
            border-radius: 10px;
            background: var(--theory-header);
            overflow: hidden;
        }

        .technology-image img {
            display: block;
            width: 100%;
            height: 220px;
            max-height: 250px;
            object-fit: contain;
            border-radius: 8px;
        }

        .technology-image figcaption {
            width: 100%;
            margin-top: 9px;
            color: var(--theory-muted);
            font-size: .75rem;
            line-height: 1.5;
            text-align: center;
        }

        .technology-description {
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-width: 0;
            padding: 8px 4px;
        }

        .technology-number {
            margin-bottom: 7px;
            color: var(--theory-blue);
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .09em;
        }

        .technology-description h5 {
            margin: 0 0 9px;
            color: var(--theory-text);
            font-size: 1rem;
            font-weight: 700;
        }

        .technology-description p {
            margin: 0 0 10px;
            color: var(--theory-secondary);
            font-size: .88rem;
            line-height: 1.8;
        }

        .technology-description small {
            color: var(--theory-muted);
            font-size: .72rem;
        }

        @media (max-width: 700px) {
            .technology-row {
                grid-template-columns: minmax(0, 1fr);
                gap: 12px;
                padding: 13px;
            }

            .technology-image img {
                height: 210px;
            }

            .technology-description {
                padding: 7px 3px 3px;
            }
        }

        .pioneer-figure img {
            max-width: 100%;
        }

        .pioneer-figure figcaption {
            font-size: .92rem;
            line-height: 1.55;
        }

        @media (max-width:600px) {
            .pioneer-image-grid {
                grid-template-columns: 1fr !important;
            }

            .pioneer-figure img {
                height: 200px !important;
            }
        }
    </style>

    <style>
        .emerging-visual {
            margin: 18px 0;
            padding: 16px;
            border: 1px solid var(--theory-border, #e4e7ec);
            border-radius: 10px;
            background: var(--theory-hover, #f8fafc);
            overflow: hidden
        }

        .visual-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 13px
        }

        .visual-title strong {
            font-size: .84rem;
            color: var(--theory-text, #172033)
        }

        .visual-title span {
            font-size: .63rem;
            font-weight: 700;
            letter-spacing: .07em;
            color: var(--theory-muted, #667085)
        }

        .system-flow {
            display: grid;
            grid-template-columns: 1fr auto 1fr auto 1fr auto 1fr auto 1fr;
            gap: 8px;
            align-items: center
        }

        .system-flow>div {
            display: flex;
            min-height: 120px;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 7px;
            padding: 12px 7px;
            border: 1px solid var(--theory-border, #e4e7ec);
            border-radius: 8px;
            background: var(--theory-bg, #fff);
            text-align: center
        }

        .system-flow i {
            font-size: 1.45rem;
            color: var(--theory-blue, #2563eb)
        }

        .system-flow strong {
            font-size: .76rem;
            color: var(--theory-text, #172033)
        }

        .system-flow small {
            font-size: .68rem;
            line-height: 1.4;
            color: var(--theory-muted, #667085)
        }

        .system-flow>b {
            color: var(--theory-muted, #667085)
        }

        .cpe-role-grid,
        .tech-area-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 11px;
            margin: 15px 0
        }

        .cpe-role-grid article {
            display: flex;
            gap: 12px;
            padding: 13px;
            border: 1px solid var(--theory-border, #e4e7ec);
            border-radius: 8px
        }

        .cpe-role-grid article>i {
            font-size: 1.2rem;
            color: var(--theory-blue, #2563eb)
        }

        .cpe-role-grid article strong,
        .tech-area-grid h5 {
            display: block;
            margin: 0 0 5px;
            color: var(--theory-text, #172033);
            font-size: .82rem
        }

        .cpe-role-grid article span {
            display: block;
            color: var(--theory-secondary, #475467);
            font-size: .77rem;
            line-height: 1.6
        }

        .tech-area-grid article {
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            padding: 15px;
            border: 1px solid var(--theory-border, #e4e7ec);
            border-radius: 9px;
            background: var(--theory-bg, #fff)
        }

        .tech-area-grid article>small {
            position: absolute;
            right: 14px;
            top: 18px;
            color: var(--theory-muted, #667085);
            font-size: .68rem;
            font-weight: 700
        }

        .tech-icon {
            display: grid;
            place-items: center;
            width: 38px;
            height: 38px;
            margin-bottom: 12px;
            border-radius: 8px;
            background: rgba(37, 99, 235, .09);
            color: var(--theory-blue, #2563eb);
            font-size: 1.1rem
        }

        .tech-area-grid h5 {
            font-size: .88rem;
            line-height: 1.45
        }

        .tech-area-grid p {
            flex: 1;
            font-size: .78rem;
            line-height: 1.7
        }

        .tech-area-grid article>div {
            display: flex;
            flex-direction: column;
            gap: 4px;
            margin: 0 0 9px;
            padding: 9px;
            border-radius: 6px;
            background: var(--theory-hover, #f8fafc)
        }

        .tech-area-grid article>div strong {
            font-size: .72rem
        }

        .tech-area-grid article>div span,
        .tech-area-grid article em {
            font-size: .73rem;
            line-height: 1.55;
            color: var(--theory-secondary, #475467)
        }

        .tech-area-grid article em {
            font-style: normal;
            color: var(--theory-muted, #667085)
        }

        .two-column-panel {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin: 15px 0
        }

        .two-column-panel>div {
            padding: 14px;
            border: 1px solid var(--theory-border, #e4e7ec);
            border-radius: 8px
        }

        .two-column-panel h5 {
            font-size: .84rem;
            margin: 0 0 9px;
            color: var(--theory-green, #15803d)
        }

        .two-column-panel>div+div h5 {
            color: #d97706
        }

        .two-column-panel ul {
            margin: 0;
            padding-left: 19px;
            color: var(--theory-secondary, #475467);
            font-size: .78rem;
            line-height: 1.8
        }

        .responsive-devices {
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: 24px;
            min-height: 205px;
            padding: 12px
        }

        .screen-demo {
            position: relative;
            padding: 5px;
            border: 4px solid #334155;
            border-radius: 9px;
            background: #fff;
            box-shadow: 0 6px 16px rgba(15, 23, 42, .12)
        }

        .desktop-demo {
            width: 270px;
            height: 158px
        }

        .tablet-demo {
            width: 140px;
            height: 170px;
            border-radius: 12px
        }

        .phone-demo {
            width: 76px;
            height: 150px;
            border-radius: 16px
        }

        .demo-bar {
            height: 12px;
            padding-left: 5px;
            background: #e2e8f0;
            color: #64748b;
            font-size: 6px
        }

        .demo-layout {
            display: flex;
            gap: 7px;
            height: calc(100% - 12px);
            padding: 7px;
            background: #f8fafc
        }

        .demo-layout aside {
            width: 22%;
            border-radius: 3px;
            background: #dbeafe
        }

        .demo-layout>div {
            display: flex;
            flex: 1;
            flex-direction: column;
            gap: 7px
        }

        .demo-layout b,
        .phone-content>b {
            height: 7px;
            width: 45%;
            border-radius: 3px;
            background: #94a3b8
        }

        .demo-cards {
            display: flex;
            gap: 5px;
            height: 25px
        }

        .demo-cards i,
        .phone-content>i {
            flex: 1;
            border: 1px solid #dbeafe;
            border-radius: 3px;
            background: #fff
        }

        .demo-chart {
            flex: 1;
            border: 1px solid #e2e8f0;
            border-radius: 3px;
            background: linear-gradient(160deg, transparent 45%, #60a5fa 46%, #60a5fa 49%, transparent 50%), #fff
        }

        .tablet-demo .demo-layout {
            padding: 7px
        }

        .tablet-demo .demo-layout aside {
            display: none
        }

        .phone-ear {
            width: 28px;
            height: 6px;
            margin: 0 auto;
            border-radius: 0 0 6px 6px;
            background: #334155
        }

        .phone-content {
            display: flex;
            height: calc(100% - 6px);
            flex-direction: column;
            gap: 7px;
            padding: 10px 5px;
            background: #f8fafc
        }

        .phone-content>b {
            width: 80%
        }

        .phone-content>i {
            min-height: 18px;
            flex: none
        }

        .phone-content .demo-chart {
            min-height: 35px
        }

        .screen-demo label {
            position: absolute;
            left: 0;
            right: 0;
            bottom: -24px;
            text-align: center;
            color: var(--theory-secondary, #475467);
            font-size: .68rem;
            font-weight: 700
        }

        .next-topic-panel {
            margin-top: 18px;
            padding: 16px;
            border: 1px solid rgba(37, 99, 235, .25);
            border-radius: 8px;
            background: var(--theory-hover, #f8fafc)
        }

        .next-topic-panel>span {
            display: block;
            margin-bottom: 6px;
            color: var(--theory-blue, #2563eb);
            font-size: .65rem;
            font-weight: 800;
            letter-spacing: .08em
        }

        .next-topic-panel h5 {
            margin: 0 0 7px;
            color: var(--theory-text, #172033);
            font-size: .92rem
        }

        .next-topic-panel p {
            margin: 0;
            font-size: .82rem
        }

        @media(max-width:850px) {
            .system-flow {
                grid-template-columns: 1fr;
                gap: 7px
            }

            .system-flow>b {
                transform: rotate(90deg);
                text-align: center
            }

            .system-flow>div {
                min-height: 90px
            }

            .system-flow>div i {
                font-size: 1.2rem
            }
        }

        @media(max-width:650px) {

            .cpe-role-grid,
            .tech-area-grid,
            .two-column-panel {
                grid-template-columns: 1fr
            }

            .responsive-devices {
                justify-content: flex-start;
                gap: 15px;
                overflow-x: auto
            }

            .desktop-demo {
                flex: 0 0 220px;
                width: 220px;
                height: 140px
            }

            .tablet-demo {
                flex: 0 0 115px;
                width: 115px;
                height: 150px
            }

            .phone-demo {
                flex: 0 0 68px;
                width: 68px;
                height: 135px
            }

            .visual-title {
                align-items: flex-start;
                flex-direction: column;
                gap: 4px
            }
        }
    </style>

    <script>
        (() => {
            const toggle = document.getElementById('tocFloatingButton');
            const panel = document.getElementById('table-of-contents');
            const minimize = document.getElementById('tocMinimizeButton');
            if (toggle && panel && minimize) {
                const setOpen = open => {
                    panel.classList.toggle('is-open', open);
                    panel.setAttribute('aria-hidden', String(!open));
                    toggle.setAttribute('aria-expanded', String(open));
                };
                toggle.addEventListener('click', () => setOpen(!panel.classList.contains('is-open')));
                minimize.addEventListener('click', () => setOpen(false));
                panel.querySelectorAll('a').forEach(a => a.addEventListener('click', () => setOpen(false)));
                setOpen(false);
            }
            document.querySelectorAll('.answer-toggle').forEach(button => button.addEventListener('click', () => {
                const answer = button.closest('.review-question')?.querySelector('.review-answer');
                if (!answer) return;
                const open = answer.hidden;
                answer.hidden = !open;
                button.textContent = open ? 'Hide answer' : 'View answer';
                button.setAttribute('aria-expanded', String(open));
            }));
            const year = document.getElementById('labCopyrightYear');
            if (year) year.textContent = new Date().getFullYear();
        })();
    </script>
    <?php include 'globals/scripts.php'; ?>
    <?php include 'globals/academic_posts_scripts.php'; ?>
</body>




</html>