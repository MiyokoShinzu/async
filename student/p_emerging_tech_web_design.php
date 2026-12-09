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



        <div class="content-wrapper bootstrap-advanced-lesson">
            <div class="page-header">
                <div>
                    <h2>Web Design: Opportunities and Applications in Computer Engineering</h2>
                    <p>Understand how web design creates useful digital experiences, opens career opportunities, supports Computer Engineering systems, and helps graduates present their skills to employers and clients.</p>
                </div>
            </div>

            <button type="button" class="toc-floating-button" id="tocFloatingButton" aria-controls="table-of-contents" aria-expanded="false"><i class="bi bi-list-ul"></i><span>Contents</span></button>
            <div class="theory-card toc-floating-panel" id="table-of-contents" aria-hidden="true">
                <div class="theory-header">
                    <div>
                        <h4>Lesson Contents</h4>
                        <p>Navigate through the lesson.</p>
                    </div><button type="button" class="toc-minimize-button" id="tocMinimizeButton" aria-label="Minimize table of contents"><i class="bi bi-chevron-left"></i></button>
                </div>
                <div class="theory-body">
                    <div class="toc-grid">
                        <a href="#web-design"><span>01</span><strong>Understanding Web Design</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#principles"><span>02</span><strong>Core Principles</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#opportunities"><span>03</span><strong>Career Opportunities</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#fresh-graduate"><span>04</span><strong>Fresh Graduate Opportunities</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#career-progression"><span>05</span><strong>Junior to Senior Career Path</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#cpe-connection"><span>06</span><strong>Connection to CPE</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#applications"><span>07</span><strong>CPE Applications</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#upskilling"><span>08</span><strong>Professional Upskilling</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#salary"><span>09</span><strong>Detailed Salary Information</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#salary-factors"><span>10</span><strong>Understanding Compensation</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#technical-skills"><span>11</span><strong>Skills and Tools Employers Seek</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#job-application"><span>12</span><strong>Web Design for Job Applications</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#portfolio-example"><span>13</span><strong>Portfolio Website Example</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#job-readiness"><span>14</span><strong>Job Search and Interview Readiness</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#remote-work"><span>15</span><strong>Remote and Freelance Opportunities</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#activity"><span>16</span><strong>Practical Activity</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#review"><span>17</span><strong>Review Questions</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#references"><span>18</span><strong>References</strong><i class="bi bi-arrow-up-right"></i></a>
                    </div>
                </div>
            </div>

            <section class="theory-card" id="web-design">
                <div class="theory-header">
                    <div>
                        <h4>1. Understanding Web Design</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-window"></i> DIGITAL EXPERIENCES</div>
                </div>
                <div class="theory-body">
                    <p><strong>Web design</strong> is the process of planning and creating the visual appearance, structure, and user experience of websites and web-based interfaces. It considers how information is organized, how users move through a page, and how the website behaves on different devices.</p>
                    <p>A website is more than a collection of colors and images. Effective web design helps people find information, complete tasks, understand a product, operate a system, or communicate with an organization.</p>
                    <div class="row g-3 my-2">
                        <div class="col-md-4">
                            <div class="card h-100">
                                <div class="card-body"><i class="bi bi-palette fs-4 text-primary"></i>
                                    <h6 class="mt-2">Visual design</h6>
                                    <p class="small mb-0">Layout, color, typography, imagery, spacing, and consistency.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card h-100">
                                <div class="card-body"><i class="bi bi-person-check fs-4 text-primary"></i>
                                    <h6 class="mt-2">User experience</h6>
                                    <p class="small mb-0">Clear navigation, accessibility, readable content, and efficient tasks.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card h-100">
                                <div class="card-body"><i class="bi bi-code-slash fs-4 text-primary"></i>
                                    <h6 class="mt-2">Implementation</h6>
                                    <p class="small mb-0">HTML, CSS, JavaScript, frameworks, and integration with data or services.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h5>Web design and web development</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Area</th>
                                    <th>Main concern</th>
                                    <th>Typical work</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Web design</td>
                                    <td>How the website looks and feels to use</td>
                                    <td>Wireframes, page layout, colors, typography, responsive behavior, usability.</td>
                                </tr>
                                <tr>
                                    <td>Front-end development</td>
                                    <td>How the interface is implemented and behaves</td>
                                    <td>HTML, CSS, JavaScript, components, forms, client-side interactions.</td>
                                </tr>
                                <tr>
                                    <td>Back-end development</td>
                                    <td>How the application processes and stores information</td>
                                    <td>Server-side code, databases, authentication, APIs, business logic.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="concept-box"><strong>Key idea</strong><span>These areas overlap in real projects. A Computer Engineering professional may design an interface, implement its front end, and connect it to a database, microcontroller, or cloud service.</span></div>
                </div>
            </section>

            <section class="theory-card" id="principles">
                <div class="theory-header">
                    <div>
                        <h4>2. Core Principles of Effective Web Design</h4>
                    </div>
                    <div class="theory-badge">DESIGN FOUNDATIONS</div>
                </div>
                <div class="theory-body">
                    <p>Professional websites are designed around the needs of their users. The following principles help make websites understandable, reliable, and practical.</p>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Principle</th>
                                    <th>Meaning</th>
                                    <th>Practical example</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Clarity</strong></td>
                                    <td>Present information in a clear and understandable way.</td>
                                    <td>Use meaningful headings and concise labels on a monitoring dashboard.</td>
                                </tr>
                                <tr>
                                    <td><strong>Consistency</strong></td>
                                    <td>Use repeated visual patterns and interactions.</td>
                                    <td>Keep navigation, button styles, and spacing consistent across pages.</td>
                                </tr>
                                <tr>
                                    <td><strong>Responsive design</strong></td>
                                    <td>Adapt the layout to different screen sizes.</td>
                                    <td>Make a project portfolio readable on phones, tablets, and desktops.</td>
                                </tr>
                                <tr>
                                    <td><strong>Accessibility</strong></td>
                                    <td>Make content usable by people with different abilities and needs.</td>
                                    <td>Provide image alternatives, keyboard access, sufficient contrast, and clear form labels.</td>
                                </tr>
                                <tr>
                                    <td><strong>Performance</strong></td>
                                    <td>Load and respond efficiently.</td>
                                    <td>Optimize images, reduce unnecessary scripts, and avoid oversized media.</td>
                                </tr>
                                <tr>
                                    <td><strong>Usability</strong></td>
                                    <td>Help users complete tasks with minimal confusion.</td>
                                    <td>Group related controls and provide feedback after an action.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <h5>A simple design workflow</h5>
                    <ol class="numbered-list">
                        <li><strong>Identify the audience:</strong> Determine who will use the website and what they need to accomplish.</li>
                        <li><strong>Plan the content:</strong> Organize pages, navigation, information, and required features.</li>
                        <li><strong>Create a wireframe:</strong> Sketch the placement of headings, images, navigation, and content areas.</li>
                        <li><strong>Build the interface:</strong> Use HTML for structure, CSS for presentation, and JavaScript for interaction.</li>
                        <li><strong>Test and improve:</strong> Check responsiveness, accessibility, content accuracy, browser behavior, and performance.</li>
                    </ol>
                </div>
            </section>

            <section class="theory-card" id="opportunities">
                <div class="theory-header">
                    <div>
                        <h4>3. Career and Professional Opportunities in Web Design</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-briefcase"></i> CAREER PATHWAYS</div>
                </div>
                <div class="theory-body">
                    <p>Web design skills can support different career paths. Some roles focus on visual design, while others combine interface design with programming, data, cloud services, or application development.</p>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Career path</th>
                                    <th>Typical responsibilities</th>
                                    <th>Relevant skills</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Web Designer</td>
                                    <td>Plan page layouts and create visual website experiences.</td>
                                    <td>Design principles, wireframing, HTML, CSS, responsive design.</td>
                                </tr>
                                <tr>
                                    <td>Front-End Developer</td>
                                    <td>Build interactive interfaces and connect them to APIs.</td>
                                    <td>HTML, CSS, JavaScript, Bootstrap, front-end frameworks.</td>
                                </tr>
                                <tr>
                                    <td>UI/UX Designer</td>
                                    <td>Research user needs and design usable digital interfaces.</td>
                                    <td>User research, prototyping, accessibility, interface design.</td>
                                </tr>
                                <tr>
                                    <td>Full-Stack Developer</td>
                                    <td>Develop both the user interface and server-side application.</td>
                                    <td>Front-end tools, back-end programming, databases, APIs.</td>
                                </tr>
                                <tr>
                                    <td>Web Application Developer</td>
                                    <td>Create portals, dashboards, management systems, and online services.</td>
                                    <td>Programming, database design, authentication, testing.</td>
                                </tr>
                                <tr>
                                    <td>Freelance Web Professional</td>
                                    <td>Build and maintain websites for clients and organizations.</td>
                                    <td>Technical delivery, communication, project management, client support.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p>Potential work settings include software companies, engineering firms, manufacturing companies, educational institutions, government offices, technology startups, digital agencies, and remote or freelance projects.</p>
                    <div class="concept-box"><strong>Career perspective</strong><span>Web design is not limited to becoming a graphic or website designer. It can be a supporting skill for software development, embedded systems, automation, data visualization, technical sales, entrepreneurship, and engineering project work.</span></div>
                </div>
            </section>

            <section class="theory-card" id="fresh-graduate">
                <div class="theory-header">
                    <div>
                        <h4>4. Opportunities for Fresh Computer Engineering Graduates</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-mortarboard"></i> ENTRY-LEVEL PATHWAYS</div>
                </div>
                <div class="theory-body">
                    <p>A fresh graduate does not need to begin as a senior developer. Many employers recruit graduates for junior, trainee, associate, internship-to-hire, and support positions where they can develop practical experience under the guidance of experienced team members.</p>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Entry-level opportunity</th>
                                    <th>Typical starting responsibilities</th>
                                    <th>What a graduate should demonstrate</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Junior Web Designer</strong></td>
                                    <td>Prepare page layouts, update website content, adjust visual styles, and make pages responsive.</td>
                                    <td>Basic HTML/CSS, Bootstrap, typography, color, layout, and a few polished sample pages.</td>
                                </tr>
                                <tr>
                                    <td><strong>Junior Front-End Developer</strong></td>
                                    <td>Implement interface components, forms, navigation, and simple interactions from a design or specification.</td>
                                    <td>HTML semantics, CSS, JavaScript fundamentals, Git, browser debugging, and responsive design.</td>
                                </tr>
                                <tr>
                                    <td><strong>WordPress / CMS Assistant</strong></td>
                                    <td>Build or update pages, manage content, configure themes and plugins, and check site presentation.</td>
                                    <td>CMS familiarity, image optimization, basic web standards, content organization, and troubleshooting.</td>
                                </tr>
                                <tr>
                                    <td><strong>Web Content / Website Administrator</strong></td>
                                    <td>Publish approved content, maintain links and pages, check forms, and report website issues.</td>
                                    <td>Attention to detail, accessibility basics, content management, and clear communication.</td>
                                </tr>
                                <tr>
                                    <td><strong>Junior QA / Web Tester</strong></td>
                                    <td>Test pages on different devices and browsers, reproduce defects, and record test results.</td>
                                    <td>Test cases, bug reports, browser tools, basic HTML/CSS understanding, and methodical testing.</td>
                                </tr>
                                <tr>
                                    <td><strong>Application Support / Web Operations Trainee</strong></td>
                                    <td>Assist with website updates, user issues, content systems, hosting checks, and routine monitoring.</td>
                                    <td>Networking basics, troubleshooting, documentation, security awareness, and customer support.</td>
                                </tr>
                                <tr>
                                    <td><strong>Web Development Intern / Trainee</strong></td>
                                    <td>Work on supervised tasks, small components, documentation, testing, and team workflows.</td>
                                    <td>Willingness to learn, project evidence, Git basics, communication, and dependable task completion.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <h5>How a fresh graduate can become employable</h5>
                    <ol class="numbered-list">
                        <li>Build two or three complete projects rather than collecting many unfinished tutorials.</li>
                        <li>Publish source code in a repository and write a clear README explaining setup, features, and technologies.</li>
                        <li>Show the working website, screenshots, responsive behavior, and your individual contribution.</li>
                        <li>Practice explaining how you solved a problem, fixed a bug, and tested the result.</li>
                        <li>Apply for junior, trainee, internship, associate, and support roles that match your current skills.</li>
                    </ol>
                    <div class="concept-box"><strong>Important for first-time applicants</strong><span>Employers may consider academic projects, internships, volunteer work, and personal projects when professional experience is limited. Present these honestly and explain what you personally completed.</span></div>
                </div>
            </section>

            <section class="theory-card" id="career-progression">
                <div class="theory-header">
                    <div>
                        <h4>5. Career Progression: Junior to Senior Web Designer or Developer</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-graph-up-arrow"></i> CAREER DEVELOPMENT</div>
                </div>
                <div class="theory-body">
                    <p>Career progression is based on demonstrated capability, project complexity, independence, communication, and responsibility—not years of service alone. The experience ranges below are common planning labels, not universal promotion rules.</p>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Career stage</th>
                                    <th>Typical experience guide</th>
                                    <th>Expected responsibilities</th>
                                    <th>Evidence of readiness for the next stage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Fresh Graduate / Trainee</strong></td>
                                    <td>0 years; internship or supervised training</td>
                                    <td>Learn team processes, complete small tasks, fix simple issues, and document work.</td>
                                    <td>Can build a basic responsive page, use Git, follow instructions, and explain code.</td>
                                </tr>
                                <tr>
                                    <td><strong>Junior Web Designer / Developer</strong></td>
                                    <td>Approximately 0–2 years</td>
                                    <td>Implement assigned pages and components, update existing sites, test features, and resolve routine defects with guidance.</td>
                                    <td>Delivers reliable work, understands the codebase, and can complete defined tasks with less supervision.</td>
                                </tr>
                                <tr>
                                    <td><strong>Mid-Level Developer / Designer</strong></td>
                                    <td>Approximately 3–5 years</td>
                                    <td>Own features or page groups, make technical and design decisions, integrate APIs, review requirements, and support junior teammates.</td>
                                    <td>Can plan and deliver features independently, identify trade-offs, and maintain quality.</td>
                                </tr>
                                <tr>
                                    <td><strong>Senior Web Designer / Developer</strong></td>
                                    <td>Often 6+ years, depending on capability</td>
                                    <td>Lead complex implementations, guide architecture or design systems, review code/design, mentor others, and coordinate with stakeholders.</td>
                                    <td>Demonstrates sound technical judgment, consistent delivery, mentoring, and impact across projects.</td>
                                </tr>
                                <tr>
                                    <td><strong>Lead / Specialist / Engineering Manager</strong></td>
                                    <td>Varies widely</td>
                                    <td>Lead a team or specialize in architecture, accessibility, performance, security, UI engineering, or platform development.</td>
                                    <td>Shows leadership or deep specialist expertise, strategic planning, and responsibility for outcomes.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <h5>Two possible career tracks</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h6><i class="bi bi-brush text-primary me-2"></i>Design-focused track</h6>
                                    <p class="small mb-0">Junior Web Designer → Web Designer → Senior Web Designer → UI/UX Lead or Design Systems Specialist → Design Manager.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h6><i class="bi bi-code-slash text-primary me-2"></i>Development-focused track</h6>
                                    <p class="small mb-0">Junior Front-End Developer → Front-End Developer → Senior Front-End / Full-Stack Developer → Tech Lead or Software Architect → Engineering Manager.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="small text-body-secondary mt-3">A person may move between tracks. For example, a Computer Engineering graduate who builds interfaces for IoT systems may progress toward front-end engineering, full-stack development, or systems integration.</p>
                </div>
            </section>

            <section class="theory-card" id="cpe-connection">
                <div class="theory-header">
                    <div>
                        <h4>6. Connection of Web Design to Computer Engineering</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-cpu"></i> COMPUTER ENGINEERING</div>
                </div>
                <div class="theory-body">
                    <p>Computer Engineering combines computing hardware, software, electronics, and system integration. Web design becomes valuable when a computer-engineered device or system needs a human-facing interface for configuration, monitoring, control, or reporting.</p>
                    <p>A microcontroller can collect sensor readings, but users need a practical way to understand those readings. A web interface can present the information as charts, status indicators, controls, and alerts. In this way, web technologies connect the technical operation of a system with the people who use it.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Example: Connected engineering system</strong><span>FROM HARDWARE TO USER INTERFACE</span></div>
                        </div>
                        <div class="row g-2 align-items-stretch text-center">
                            <div class="col-6 col-md-3">
                                <div class="border rounded p-3 h-100"><i class="bi bi-cpu fs-2 text-primary"></i>
                                    <div class="fw-semibold mt-2">Hardware</div><small class="text-body-secondary">ESP32 / Arduino / sensors</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="border rounded p-3 h-100"><i class="bi bi-arrow-left-right fs-2 text-primary"></i>
                                    <div class="fw-semibold mt-2">Communication</div><small class="text-body-secondary">Wi-Fi / Ethernet / MQTT / HTTP</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="border rounded p-3 h-100"><i class="bi bi-database fs-2 text-primary"></i>
                                    <div class="fw-semibold mt-2">Application layer</div><small class="text-body-secondary">API / server / database</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="border rounded p-3 h-100"><i class="bi bi-window-stack fs-2 text-primary"></i>
                                    <div class="fw-semibold mt-2">Web interface</div><small class="text-body-secondary">Dashboard / controls / reports</small>
                                </div>
                            </div>
                        </div>
                        <p class="small text-body-secondary mt-3 mb-0">Illustrative architecture. A small project may communicate directly with a local web server; a larger system may use an API, message broker, and database.</p>
                    </div>
                    <h5>Why this matters to a Computer Engineering professional</h5>
                    <ul class="numbered-list">
                        <li>It allows engineers to present hardware data in a form that non-specialists can understand.</li>
                        <li>It provides a browser-based control panel for connected devices and engineering applications.</li>
                        <li>It helps combine electronics, programming, networking, databases, and user-interface design in one project.</li>
                        <li>It supports prototyping and demonstration because users can access a system through a familiar web browser.</li>
                    </ul>
                </div>
            </section>

            <section class="theory-card" id="applications">
                <div class="theory-header">
                    <div>
                        <h4>7. Examples of Web Design Applications in Computer Engineering</h4>
                    </div>
                    <div class="theory-badge">ENGINEERING APPLICATIONS</div>
                </div>
                <div class="theory-body">
                    <p>The following examples show how web design can become part of practical Computer Engineering solutions.</p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body"><i class="bi bi-speedometer2 fs-3 text-primary"></i>
                                    <h6 class="mt-2">IoT monitoring dashboard</h6>
                                    <p class="small mb-0">Display temperature, humidity, energy use, device status, and sensor history from an ESP32-based monitoring system.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body"><i class="bi bi-house-gear fs-3 text-primary"></i>
                                    <h6 class="mt-2">Smart home control panel</h6>
                                    <p class="small mb-0">Provide browser-based controls for lights, relays, environmental sensors, and device schedules, with suitable authentication and safeguards.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body"><i class="bi bi-robot fs-3 text-primary"></i>
                                    <h6 class="mt-2">Robotics interface</h6>
                                    <p class="small mb-0">Show robot telemetry, battery level, operating mode, and task status. A web interface may provide supervised commands where safe.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body"><i class="bi bi-activity fs-3 text-primary"></i>
                                    <h6 class="mt-2">Equipment monitoring</h6>
                                    <p class="small mb-0">Present machine status, runtime, fault notifications, and maintenance records for a laboratory or small production setup.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body"><i class="bi bi-graph-up-arrow fs-3 text-primary"></i>
                                    <h6 class="mt-2">Engineering data visualization</h6>
                                    <p class="small mb-0">Convert experiment results, test measurements, and performance data into charts, tables, and downloadable reports.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-body"><i class="bi bi-tools fs-3 text-primary"></i>
                                    <h6 class="mt-2">Laboratory management system</h6>
                                    <p class="small mb-0">Create an online system for equipment inventory, borrowing requests, maintenance logs, and laboratory schedules.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="concept-box"><strong>Engineering example</strong><span>An ESP32 reads a room's temperature and humidity. It sends the measurements through Wi-Fi to a web application. The web dashboard displays the latest readings, a historical chart, and a warning when a configured threshold is reached. The hardware collects the data; the web application makes the data useful to people.</span></div>
                </div>
            </section>

            <section class="theory-card" id="upskilling">
                <div class="theory-header">
                    <div>
                        <h4>8. How Web Design Upskills Computer Engineering Professionals</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-mortarboard"></i> PROFESSIONAL DEVELOPMENT</div>
                </div>
                <div class="theory-body">
                    <p>Learning web design expands an engineer's ability to build complete systems. Instead of presenting only a circuit, source code, or prototype, the engineer can provide an interface that demonstrates how the system works and how users interact with it.</p>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Skill developed</th>
                                    <th>What the professional learns</th>
                                    <th>Career value</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Front-end programming</td>
                                    <td>Build structured pages and interactive interfaces using HTML, CSS, JavaScript, and frameworks.</td>
                                    <td>Supports front-end, application, and software development roles.</td>
                                </tr>
                                <tr>
                                    <td>System integration</td>
                                    <td>Connect browser interfaces with APIs, databases, microcontrollers, and network services.</td>
                                    <td>Strengthens IoT, automation, and systems integration work.</td>
                                </tr>
                                <tr>
                                    <td>Data presentation</td>
                                    <td>Turn measurements and system events into charts, tables, and understandable reports.</td>
                                    <td>Useful in monitoring, testing, analytics, and technical reporting.</td>
                                </tr>
                                <tr>
                                    <td>User-centered problem solving</td>
                                    <td>Design interfaces around the tasks and needs of actual users.</td>
                                    <td>Improves product usability and communication with clients or teams.</td>
                                </tr>
                                <tr>
                                    <td>Project documentation</td>
                                    <td>Publish project goals, architecture, demonstrations, results, and technical documentation.</td>
                                    <td>Makes technical work easier to evaluate and maintain.</td>
                                </tr>
                                <tr>
                                    <td>Entrepreneurship</td>
                                    <td>Create websites for products, services, prototypes, or small technology businesses.</td>
                                    <td>Supports freelance work, consulting, and technology ventures.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <h5>Suggested learning progression</h5>
                    <ol class="numbered-list">
                        <li>HTML: page structure, semantic elements, links, forms, and media.</li>
                        <li>CSS and Bootstrap: layout, visual hierarchy, responsive grids, and reusable components.</li>
                        <li>JavaScript: events, form behavior, dynamic content, and data visualization.</li>
                        <li>Integration: APIs, server-side programming, databases, and device communication.</li>
                        <li>Deployment: version control, hosting, testing, security, and maintenance.</li>
                    </ol>
                </div>
            </section>

            <section class="theory-card" id="salary">
                <div class="theory-header">
                    <div>
                        <h4>9. Salary and Labor-Market Information</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-cash-coin"></i> CAREER RESEARCH</div>
                </div>
                <div class="theory-body">
                    <p>Salary is affected by job title, experience, technical stack, employer, industry, location, work arrangement, and the scope of responsibility. The following figures are published reference points—not guaranteed starting offers. Philippine amounts are gross monthly pay unless a source states otherwise.</p>
                    <h5>Philippines: published salary indicators</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Role / source</th>
                                    <th>Published salary indicator</th>
                                    <th>How to interpret it</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Web Designer — Indeed Philippines</strong></td>
                                    <td>₱30,738 per month</td>
                                    <td>Average base salary shown by Indeed; 132 reported salaries, updated July 26, 2026. This is a broad role average, not a fresh-graduate guarantee.</td>
                                </tr>
                                <tr>
                                    <td><strong>Web Developer — Indeed Philippines</strong></td>
                                    <td>₱31,613 per month</td>
                                    <td>Average base salary; 991 reported salaries, updated November 27, 2026. Indeed also reports a broad range of ₱15,941–₱62,695 per month on the same page.</td>
                                </tr>
                                <tr>
                                    <td><strong>Web Developer — HiredBound 2026 guide</strong></td>
                                    <td>Entry: ₱18,500–₱35,500<br>Mid: ₱35,500–₱48,500<br>Senior: ₱48,500–₱84,000</td>
                                    <td>Monthly gross estimates by experience. The guide says the bands are estimates built from advertised job postings, not a formal salary survey; its senior sample is limited.</td>
                                </tr>
                                <tr>
                                    <td><strong>Frontend / UI Developer — A7 Recruitment 2026</strong></td>
                                    <td>Junior (0–2 yrs): ₱32,000–₱51,000<br>Mid (3–5 yrs): ₱53,000–₱85,000<br>Senior (6+ yrs): ₱90,000–₱137,000</td>
                                    <td>Monthly gross Metro Manila market guide, excluding statutory benefits and 13th-month pay. This is a recruiter benchmark for frontend/UI developers, not every web-design role.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <h5>How to read Philippine salary information</h5>
                    <ul class="numbered-list">
                        <li><strong>Average salary:</strong> A mean or average from reported salaries or job advertisements. It may be influenced by the mix of junior and experienced workers.</li>
                        <li><strong>Salary range:</strong> A lower and upper amount observed or estimated by a source. It does not mean every employer pays within that range.</li>
                        <li><strong>Gross salary:</strong> Pay before employee deductions such as applicable taxes and statutory contributions.</li>
                        <li><strong>Monthly versus annual:</strong> Check the period and whether 13th-month pay, bonuses, allowances, or benefits are included.</li>
                        <li><strong>Location:</strong> Metro Manila, Cebu, and provincial roles may have different salary levels and living costs.</li>
                    </ul>
                    <h5>International reference: United States</h5>
                    <p>The U.S. Bureau of Labor Statistics (BLS) reports national occupational wage data. These figures describe the U.S. labor market and should not be treated as salary offers available to every Filipino applicant.</p>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Occupation</th>
                                    <th>Median annual wage (May 2025)</th>
                                    <th>Lower 10% / Upper 10% reference</th>
                                    <th>Approximate monthly median</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Web and digital interface designers</strong></td>
                                    <td>US$104,000</td>
                                    <td>Below US$53,750 / above US$201,550</td>
                                    <td>US$8,667</td>
                                </tr>
                                <tr>
                                    <td><strong>Web developers</strong></td>
                                    <td>US$92,650</td>
                                    <td>Below US$48,100 / above US$162,290</td>
                                    <td>US$7,721</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="small text-body-secondary">Monthly medians are annual medians divided by 12 for simple comparison; they are not BLS monthly wage statistics. The 10th and 90th percentile descriptions indicate the lower and upper ends of the U.S. wage distribution, not guaranteed entry-level or senior salaries.</p>
                    <h5>U.S. employment outlook</h5>
                    <p>BLS projects employment of web developers and digital designers to grow 5% from 2025 to 2035, with approximately 13,600 openings per year on average. This is a U.S. projection, not a forecast for the Philippines.</p>
                    <div class="concept-box"><strong>Do not compare unlike figures</strong><span>Indeed averages, recruiter salary bands, advertised-job estimates, and BLS occupational medians use different methods and populations. Compare job responsibilities, location, experience, currency, benefits, and cost of living before drawing conclusions.</span></div>
                </div>
            </section>

            <section class="theory-card" id="salary-factors">
                <div class="theory-header">
                    <div>
                        <h4>10. Understanding Compensation Beyond Basic Salary</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-wallet2"></i> OFFER EVALUATION</div>
                </div>
                <div class="theory-body">
                    <p>When evaluating a job offer, candidates should look beyond the monthly amount. Two positions with similar basic salaries may provide different total compensation, learning opportunities, and working conditions.</p>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Compensation factor</th>
                                    <th>What to check</th>
                                    <th>Why it matters</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Basic salary</td>
                                    <td>Gross monthly or annual amount, pay frequency, and review schedule.</td>
                                    <td>Establishes the regular base amount before deductions.</td>
                                </tr>
                                <tr>
                                    <td>13th-month pay</td>
                                    <td>Eligibility and computation under applicable Philippine rules.</td>
                                    <td>Forms part of compensation for covered employees; understand how it is calculated.</td>
                                </tr>
                                <tr>
                                    <td>Allowances and bonuses</td>
                                    <td>Internet, equipment, transportation, meal, performance, or project allowances.</td>
                                    <td>May change the value of the overall package; some payments are conditional.</td>
                                </tr>
                                <tr>
                                    <td>Health and leave benefits</td>
                                    <td>HMO coverage, dependents, paid leave, insurance, and sick leave.</td>
                                    <td>Can reduce out-of-pocket costs and support employee well-being.</td>
                                </tr>
                                <tr>
                                    <td>Work arrangement</td>
                                    <td>On-site, hybrid, remote, shift schedule, and required time-zone overlap.</td>
                                    <td>Affects commuting costs, flexibility, and daily routine.</td>
                                </tr>
                                <tr>
                                    <td>Professional development</td>
                                    <td>Training budget, mentorship, certifications, conference access, and promotion criteria.</td>
                                    <td>Can accelerate skill development and future career progression.</td>
                                </tr>
                                <tr>
                                    <td>Employment conditions</td>
                                    <td>Permanent, probationary, project-based, contractor, or freelance arrangement.</td>
                                    <td>Changes security, tax responsibilities, benefits, and legal obligations.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <h5>Skills and responsibilities that can influence pay</h5>
                    <ul class="numbered-list">
                        <li>Ability to build and maintain production-ready applications, not only static mockups.</li>
                        <li>Experience with JavaScript frameworks, APIs, databases, cloud hosting, and version control.</li>
                        <li>Knowledge of accessibility, responsive behavior, performance optimization, and web security.</li>
                        <li>Ability to communicate with clients, document decisions, estimate tasks, and work in a team.</li>
                        <li>Specialized experience in e-commerce, data dashboards, enterprise applications, or IoT interfaces.</li>
                    </ul>
                    <div class="concept-box"><strong>Practical advice</strong><span>Before accepting an offer, ask for the written job description, salary breakdown, benefits, work arrangement, probationary conditions, and performance expectations. Do not rely only on a verbal salary figure.</span></div>
                </div>
            </section>

            <section class="theory-card" id="technical-skills">
                <div class="theory-header">
                    <div>
                        <h4>11. Technical Skills and Tools Employers Commonly Seek</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-tools"></i> SKILL DEVELOPMENT</div>
                </div>
                <div class="theory-body">
                    <p>The exact technology stack differs by employer. A graduate should first understand the fundamentals, then learn tools that match the type of role being pursued.</p>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Skill area</th>
                                    <th>Examples</th>
                                    <th>What students should be able to do</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Structure and semantics</td>
                                    <td>HTML5, semantic elements, forms, accessibility attributes</td>
                                    <td>Create a meaningful page structure and accessible forms.</td>
                                </tr>
                                <tr>
                                    <td>Visual presentation</td>
                                    <td>CSS3, Flexbox, Grid, Bootstrap, responsive breakpoints</td>
                                    <td>Build consistent layouts for phones, tablets, and desktop screens.</td>
                                </tr>
                                <tr>
                                    <td>Browser programming</td>
                                    <td>JavaScript, DOM, events, fetch, JSON</td>
                                    <td>Validate forms, respond to user actions, and retrieve data from APIs.</td>
                                </tr>
                                <tr>
                                    <td>Design and prototyping</td>
                                    <td>Figma or similar design tools, wireframes, component libraries</td>
                                    <td>Translate requirements into page structure and interface mockups.</td>
                                </tr>
                                <tr>
                                    <td>Version control</td>
                                    <td>Git, GitHub or GitLab</td>
                                    <td>Commit changes, manage repositories, document projects, and collaborate.</td>
                                </tr>
                                <tr>
                                    <td>Server and data</td>
                                    <td>PHP, Node.js, Python, SQL, REST APIs</td>
                                    <td>Understand how the interface communicates with a server and database.</td>
                                </tr>
                                <tr>
                                    <td>Quality and deployment</td>
                                    <td>Browser developer tools, testing, hosting, domain and HTTPS configuration</td>
                                    <td>Test, debug, publish, and maintain a website responsibly.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <h5>Recommended learning order for beginners</h5>
                    <ol class="numbered-list">
                        <li>HTML and semantic structure.</li>
                        <li>CSS fundamentals, responsive layouts, and Bootstrap.</li>
                        <li>JavaScript, DOM manipulation, and form validation.</li>
                        <li>Git and an online code repository.</li>
                        <li>APIs, server-side programming, and databases.</li>
                        <li>Deployment, accessibility, performance, and security fundamentals.</li>
                    </ol>
                    <p class="small text-body-secondary">Students should not attempt to learn every framework at once. A strong foundation and a few complete projects are more useful than superficial familiarity with many tools.</p>
                </div>
            </section>

            <section class="theory-card" id="job-application">
                <div class="theory-header">
                    <div>
                        <h4>12. Using Web Design to Strengthen a Job Application</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-person-workspace"></i> CAREER READINESS</div>
                </div>
                <div class="theory-body">
                    <p>A well-designed website can become part of a professional application package. It gives employers a place to review a candidate's skills, projects, technical decisions, and communication ability. It should complement—not replace—the employer's requested résumé, application form, or interview requirements.</p>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Web-based application asset</th>
                                    <th>What to include</th>
                                    <th>What it demonstrates</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Personal portfolio page</strong></td>
                                    <td>Short introduction, skills, selected projects, role, contact information, and project demonstrations.</td>
                                    <td>Design ability, communication, technical range, and professional presentation.</td>
                                </tr>
                                <tr>
                                    <td><strong>Company website</strong></td>
                                    <td>For a business or freelance service: services, project samples, company information, contact form, and clear calls to action.</td>
                                    <td>Ability to create a practical website for a real audience or business purpose.</td>
                                </tr>
                                <tr>
                                    <td><strong>Online project repository</strong></td>
                                    <td>Git repository links, README files, source code, setup instructions, diagrams, screenshots, and release notes.</td>
                                    <td>Programming practice, version control, documentation, and reproducibility.</td>
                                </tr>
                                <tr>
                                    <td><strong>Online curriculum vitae</strong></td>
                                    <td>Education, skills, experience, certifications, achievements, and a downloadable PDF version.</td>
                                    <td>Organization, professional communication, and accessible career information.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <h5>What a strong project entry should contain</h5>
                    <ul class="numbered-list">
                        <li><strong>Project title and purpose:</strong> State the problem the project addresses.</li>
                        <li><strong>Your contribution:</strong> Identify the parts you personally designed, programmed, assembled, or tested.</li>
                        <li><strong>Tools and technologies:</strong> List the languages, frameworks, boards, sensors, and development tools used.</li>
                        <li><strong>Evidence:</strong> Include photographs, screenshots, diagrams, a short demonstration video, or measured results.</li>
                        <li><strong>Source and documentation:</strong> Link to the repository and explain how the project can be viewed or reproduced.</li>
                        <li><strong>Outcome and learning:</strong> Describe what worked, what you improved, and any known limitations.</li>
                    </ul>
                    <div class="concept-box"><strong>Professional responsibility</strong><span>Only publish work you are allowed to share. Remove passwords, API keys, private data, confidential company information, and personal details that are not needed. Clearly identify team projects and state your own contribution accurately.</span></div>
                </div>
            </section>

            <section class="theory-card" id="portfolio-example">
                <div class="theory-header">
                    <div>
                        <h4>13. Example: A Computer Engineering Portfolio Website</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-window-sidebar"></i> PRACTICAL STRUCTURE</div>
                </div>
                <div class="theory-body">
                    <p>A graduate can create a single-page portfolio that connects their education, engineering projects, online code repositories, and curriculum vitae. The following is a simplified starting point students can adapt.</p>
                    <div class="topic-demo">
                        <div class="border rounded overflow-hidden">
                            <nav class="navbar navbar-expand navbar-dark bg-dark px-3"><span class="navbar-brand fw-semibold">Alex | Computer Engineer</span><span class="navbar-text small ms-auto">Portfolio Demo</span></nav>
                            <div class="p-4 p-md-5 portfolio-preview-hero" style="background:linear-gradient(135deg,#eef4ff,#f8fafc);color:#172033">
                                <div class="small text-primary fw-bold text-uppercase">Computer Engineering Graduate</div>
                                <h3 class="fw-bold mt-2">Building practical technology solutions.</h3>
                                <p class="text-secondary" style="max-width:620px">I develop embedded systems, connected devices, and web applications that turn engineering ideas into usable solutions.</p>
                                <span class="badge text-bg-primary me-1">Embedded Systems</span><span class="badge text-bg-secondary me-1">Web Development</span><span class="badge text-bg-success">IoT</span>
                            </div>
                            <div class="p-3 p-md-4 bg-body">
                                <h5 class="fw-bold">Selected Projects</h5>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="card h-100">
                                            <div class="card-body"><i class="bi bi-thermometer-half fs-3 text-primary"></i>
                                                <h6 class="mt-2">IoT Environment Monitor</h6>
                                                <p class="small">ESP32 sensor readings displayed on a responsive dashboard.</p><span class="small text-primary">Source code · Demo</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card h-100">
                                            <div class="card-body"><i class="bi bi-robot fs-3 text-primary"></i>
                                                <h6 class="mt-2">Line-Following Robot</h6>
                                                <p class="small">A mobile robot using sensors and embedded control logic.</p><span class="small text-primary">Project details</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card h-100">
                                            <div class="card-body"><i class="bi bi-bar-chart fs-3 text-primary"></i>
                                                <h6 class="mt-2">Laboratory Data Dashboard</h6>
                                                <p class="small">A web interface for viewing experimental measurements.</p><span class="small text-primary">Repository</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex flex-wrap gap-2 mt-4"><span class="btn btn-primary btn-sm">View Online CV</span><span class="btn btn-outline-secondary btn-sm">Git Repository</span><span class="btn btn-outline-secondary btn-sm">Contact</span></div>
                            </div>
                        </div>
                        <p class="small text-body-secondary mt-2 mb-0">Illustrative portfolio preview. Replace the sample identity and project descriptions with accurate information about your own work.</p>
                    </div>
                    <h5>Starter code: portfolio page</h5>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>index.html</strong><span>HTML + BOOTSTRAP</span></div>
                        <pre><code>&lt;!doctype html&gt;
&lt;html lang="en"&gt;
&lt;head&gt;
  &lt;meta charset="utf-8"&gt;
  &lt;meta name="viewport" content="width=device-width, initial-scale=1"&gt;
  &lt;title&gt;My Engineering Portfolio&lt;/title&gt;
  &lt;link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
        rel="stylesheet"&gt;
&lt;/head&gt;
&lt;body&gt;
  &lt;nav class="navbar navbar-dark bg-dark"&gt;
    &lt;div class="container"&gt;
      &lt;a class="navbar-brand" href="#home"&gt;Your Name&lt;/a&gt;
      &lt;div class="navbar-nav flex-row gap-3"&gt;
        &lt;a class="nav-link" href="#projects"&gt;Projects&lt;/a&gt;
        &lt;a class="nav-link" href="#contact"&gt;Contact&lt;/a&gt;
      &lt;/div&gt;
    &lt;/div&gt;
  &lt;/nav&gt;

  &lt;header id="home" class="container py-5"&gt;
    &lt;p class="text-primary fw-semibold"&gt;COMPUTER ENGINEERING&lt;/p&gt;
    &lt;h1&gt;Hello, I'm Your Name.&lt;/h1&gt;
    &lt;p class="lead"&gt;I build embedded systems and web applications.&lt;/p&gt;
    &lt;a class="btn btn-primary" href="#projects"&gt;Explore my projects&lt;/a&gt;
  &lt;/header&gt;

  &lt;main class="container pb-5"&gt;
    &lt;section id="projects" class="py-4"&gt;
      &lt;h2&gt;Selected Projects&lt;/h2&gt;
      &lt;div class="row g-3"&gt;
        &lt;div class="col-md-6 col-lg-4"&gt;
          &lt;article class="card h-100"&gt;
            &lt;div class="card-body"&gt;
              &lt;h3 class="h5 card-title"&gt;IoT Monitoring System&lt;/h3&gt;
              &lt;p class="card-text"&gt;An ESP32-based sensor dashboard.&lt;/p&gt;
              &lt;a href="https://github.com/your-account/project"
                 class="btn btn-outline-primary"&gt;View repository&lt;/a&gt;
            &lt;/div&gt;
          &lt;/article&gt;
        &lt;/div&gt;
      &lt;/div&gt;
    &lt;/section&gt;

    &lt;section id="contact" class="py-4"&gt;
      &lt;h2&gt;Contact&lt;/h2&gt;
      &lt;p&gt;Email: you@example.com&lt;/p&gt;
      &lt;a href="cv.pdf" class="btn btn-dark" download&gt;Download my CV&lt;/a&gt;
    &lt;/section&gt;
  &lt;/main&gt;
  &lt;script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"&gt;&lt;/script&gt;
&lt;/body&gt;
&lt;/html&gt;</code></pre>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Suggested project folder</strong><span>VISUAL STUDIO CODE</span></div>
                        <pre><code>my-portfolio/
├── index.html
├── cv.pdf
├── css/
│   └── style.css
├── images/
│   ├── profile.jpg
│   └── project-iot.jpg
└── projects/
    ├── iot-monitoring.md
    └── robot-project.md</code></pre>
                    </div>
                    <p>For a real application, replace the sample GitHub URL and email address with working links. Publish the website using a hosting service and verify that the portfolio, repository, and CV can be accessed without requesting special permissions.</p>
                </div>
            </section>

            <section class="theory-card" id="job-readiness">
                <div class="theory-header">
                    <div>
                        <h4>14. Preparing for Web Design and Development Job Applications</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-clipboard-check"></i> EMPLOYMENT READINESS</div>
                </div>
                <div class="theory-body">
                    <p>A portfolio can help a candidate get noticed, but employers also evaluate communication, problem-solving, reliability, and the ability to explain technical decisions.</p>
                    <h5>Before applying</h5>
                    <ol class="numbered-list">
                        <li>Read the job description and identify the required skills and responsibilities.</li>
                        <li>Tailor the résumé to the role using accurate examples and relevant keywords.</li>
                        <li>Check that portfolio links, repository links, and the downloadable CV work.</li>
                        <li>Review the quality of the website on mobile and desktop; remove unfinished or broken sections.</li>
                        <li>Prepare a concise explanation of two or three projects, including your individual contribution.</li>
                    </ol>
                    <h5>Questions a junior applicant should be ready to answer</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Interview question</th>
                                    <th>What the interviewer is assessing</th>
                                    <th>How to prepare</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>How do HTML, CSS, and JavaScript work together?</td>
                                    <td>Understanding of web fundamentals.</td>
                                    <td>Explain structure, presentation, and behavior using a small example.</td>
                                </tr>
                                <tr>
                                    <td>How did you make your project responsive?</td>
                                    <td>Practical layout skills.</td>
                                    <td>Show breakpoints, flexible layouts, and mobile testing.</td>
                                </tr>
                                <tr>
                                    <td>Describe a bug you encountered and fixed.</td>
                                    <td>Debugging and problem-solving.</td>
                                    <td>Explain the symptom, investigation, fix, and how you verified it.</td>
                                </tr>
                                <tr>
                                    <td>How do you work with Git?</td>
                                    <td>Basic development workflow.</td>
                                    <td>Demonstrate commits, branches, and a clear repository history.</td>
                                </tr>
                                <tr>
                                    <td>What would you improve in your portfolio project?</td>
                                    <td>Reflection and ability to learn.</td>
                                    <td>Identify a realistic improvement in accessibility, performance, usability, or security.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="concept-box"><strong>Use evidence, not exaggerated claims</strong><span>Be prepared to open your project, demonstrate a feature, explain the code you wrote, and acknowledge limitations. A clear and honest explanation is more credible than claiming expertise in tools you have barely used.</span></div>
                </div>
            </section>

            <section class="theory-card" id="remote-work">
                <div class="theory-header">
                    <div>
                        <h4>15. Remote, Freelance, and International Opportunities</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-globe2"></i> GLOBAL WORK</div>
                </div>
                <div class="theory-body">
                    <p>Web work can often be delivered online, which creates opportunities with local employers, international companies, agencies, and individual clients. Remote work is competitive and requires dependable communication, clear documentation, and the ability to deliver work without constant supervision.</p>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Work arrangement</th>
                                    <th>Typical work</th>
                                    <th>What to consider</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Local employment</td>
                                    <td>Work for a Philippine company, agency, school, startup, or technology team.</td>
                                    <td>Salary, benefits, location, employment status, and opportunities for mentorship.</td>
                                </tr>
                                <tr>
                                    <td>Remote employment</td>
                                    <td>Join a distributed team and collaborate using online tools.</td>
                                    <td>Time-zone overlap, written communication, equipment, data security, and employment arrangement.</td>
                                </tr>
                                <tr>
                                    <td>Freelance projects</td>
                                    <td>Create landing pages, business websites, portfolios, or maintenance services for clients.</td>
                                    <td>Scope, deadlines, revisions, payment terms, ownership, and ongoing support.</td>
                                </tr>
                                <tr>
                                    <td>Agency or outsourcing work</td>
                                    <td>Work on websites and applications for multiple clients or overseas businesses.</td>
                                    <td>Client communication, quality standards, changing requirements, and workload.</td>
                                </tr>
                                <tr>
                                    <td>Entrepreneurship</td>
                                    <td>Build and maintain a website product, service platform, or digital solution.</td>
                                    <td>Market research, hosting costs, privacy, security, support, and business sustainability.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <h5>Freelance project practices</h5>
                    <ul class="numbered-list">
                        <li>Write down the scope, deliverables, timeline, and number of revisions before starting.</li>
                        <li>Agree on payment milestones and how additional requests will be handled.</li>
                        <li>Use client-approved content and assets; respect licenses and intellectual property.</li>
                        <li>Protect credentials and customer information; use secure access and backups.</li>
                        <li>Test the finished site and provide handover notes, account ownership, and maintenance instructions.</li>
                    </ul>
                    <div class="concept-box"><strong>Be careful with international salary comparisons</strong><span>A foreign salary figure does not automatically apply to a remote worker based in the Philippines. Employers may use location-based pay, contractor rates, or different benefit arrangements. Confirm the actual contract, currency, tax responsibilities, and payment terms.</span></div>
                </div>
            </section>

            <section class="theory-card" id="activity">
                <div class="theory-header">
                    <div>
                        <h4>16. Practical Activity: Design Your Engineering Portfolio</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-laptop"></i> VS CODE ACTIVITY</div>
                </div>
                <div class="theory-body">
                    <p>Create a responsive personal portfolio website that presents you as a developing Computer Engineering professional. Use HTML, CSS, and Bootstrap. JavaScript may be added for interactive features.</p>
                    <h5>Required sections</h5>
                    <ol class="numbered-list">
                        <li><strong>Home:</strong> Your name, professional introduction, and area of interest.</li>
                        <li><strong>About:</strong> A short profile, educational background, and career objective.</li>
                        <li><strong>Skills:</strong> Relevant programming languages, hardware platforms, software, and tools.</li>
                        <li><strong>Projects:</strong> At least three academic or personal projects, with descriptions and evidence.</li>
                        <li><strong>Repositories:</strong> Working links to source code or online project documentation.</li>
                        <li><strong>Online CV:</strong> A page or downloadable PDF containing accurate education, experience, skills, and certifications.</li>
                        <li><strong>Contact:</strong> A professional email address or contact method intended for applications.</li>
                    </ol>
                    <h5>Quality requirements</h5>
                    <ul class="numbered-list">
                        <li>Use a consistent color palette, typography, spacing, and navigation.</li>
                        <li>Make the page responsive on mobile, tablet, and desktop screens.</li>
                        <li>Use meaningful headings, image alternative text, and readable color contrast.</li>
                        <li>Test every link and confirm that the repository and CV are accessible.</li>
                        <li>Do not publish passwords, API keys, confidential project files, or inaccurate claims.</li>
                    </ul>
                    <div class="concept-box"><strong>Submission</strong><span>Submit the website source folder or repository URL, a screenshot of the home page and project section, and a short reflection explaining how the portfolio demonstrates your Computer Engineering skills.</span></div>
                </div>
            </section>

            <section class="theory-card" id="review">
                <div class="theory-header">
                    <div>
                        <h4>17. Review Questions</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-patch-question"></i> SELF-ASSESSMENT</div>
                </div>
                <div class="theory-body">
                    <div class="review-question-list">
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>1. What is web design, and how is it different from web development?</strong></div>
                            <div class="review-answer" hidden>Web design plans the visual structure and user experience of a website. Web development implements the website's structure, behavior, and server-side functionality. The roles can overlap.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>2. Identify three principles of effective web design.</strong></div>
                            <div class="review-answer" hidden>Examples include clarity, consistency, responsive design, accessibility, performance, and usability.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>3. How can a web interface support an ESP32-based monitoring system?</strong></div>
                            <div class="review-answer" hidden>The ESP32 collects sensor data and sends it through a communication method to a web application, which displays the readings, status, charts, and alerts to users.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>4. Give three examples of web design applications related to Computer Engineering.</strong></div>
                            <div class="review-answer" hidden>Examples include IoT dashboards, smart home control panels, robotics interfaces, equipment monitoring systems, engineering data dashboards, and laboratory management systems.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>5. How can web design improve a Computer Engineering graduate's job application?</strong></div>
                            <div class="review-answer" hidden>A portfolio website can present projects, skills, demonstrations, repository links, and an online CV, allowing employers to review evidence of the applicant's work.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>6. Why should salary figures be interpreted carefully?</strong></div>
                            <div class="review-answer" hidden>Figures may represent different job categories, experience levels, regions, currencies, data sources, and statistical measures. They are reference points rather than guaranteed offers.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>7. Identify three entry-level web-related roles suitable for a fresh graduate.</strong></div>
                            <div class="review-answer" hidden>Examples include Junior Web Designer, Junior Front-End Developer, CMS Assistant, Web Administrator, Junior QA Tester, and Web Development Trainee.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>8. What is the difference between junior, mid-level, and senior responsibilities?</strong></div>
                            <div class="review-answer" hidden>Junior staff usually complete defined tasks with guidance; mid-level staff own features and work independently; senior staff lead complex work, make broader technical decisions, mentor others, and coordinate with stakeholders.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>9. Why should an applicant evaluate benefits and employment conditions in addition to basic salary?</strong></div>
                            <div class="review-answer" hidden>Benefits, allowances, paid leave, work arrangements, contract type, training, and other conditions affect total compensation and job quality.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>10. What evidence should a junior applicant present during an interview?</strong></div>
                            <div class="review-answer" hidden>They should present working projects, source repositories, screenshots or demonstrations, clear documentation, and an honest explanation of their own contribution and problem-solving process.</div>
                        </article>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="references">
                <div class="theory-header">
                    <div>
                        <h4>18. References and Further Reading</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-book"></i> SOURCES</div>
                </div>
                <div class="theory-body">
                    <ol class="numbered-list">
                        <li><strong>Indeed Philippines.</strong> <a href="https://ph.indeed.com/career/web-designer/salaries" target="_blank" rel="noopener">Web Designer salary in the Philippines</a>. Average base salary page; 132 reported salaries, updated July 26, 2026.</li>
                        <li><strong>Indeed Philippines.</strong> <a href="https://ph.indeed.com/career/web-developer/salaries" target="_blank" rel="noopener">Web Developer salary in the Philippines</a>. Average base salary and reported salary range; updated November 27, 2026.</li>
                        <li><strong>A7 Recruitment.</strong> <a href="https://a7recruitment.com/philippines-salary-guide-2026/" target="_blank" rel="noopener">Philippines Salary Guide 2026</a>. Monthly gross junior, mid-level, and senior Frontend/UI Developer ranges for Metro Manila.</li>
                        <li><strong>HiredBound.</strong> <a href="https://hiredbound.com/salary-guide/web-developer" target="_blank" rel="noopener">Web Developer Salary in the Philippines (2026)</a>. Experience-based monthly gross estimates; source notes that bands are estimates derived from job advertisements and that the senior sample is limited.</li>
                        <li><strong>Department of Labor and Employment, Bureau of Local Employment.</strong> <a href="https://ble.dole.gov.ph/wp-content/uploads/2026/10/Labor-Market-Profile-2025.pdf" target="_blank" rel="noopener">Labor Market Profile 2025</a>. Cites PSA 2024 Annual Survey of Philippine Business and Industry compensation results; see the Top 10 Highest Paying Occupations infographic.</li>
                        <li><strong>U.S. Bureau of Labor Statistics.</strong> <a href="https://www.bls.gov/ooh/computer-and-information-technology/web-developers.htm" target="_blank" rel="noopener">Web Developers and Digital Designers</a>. Occupational duties, May 2025 wage medians and percentile data, and 2025–2035 U.S. employment projections.</li>
                        <li><strong>Bootstrap.</strong> <a href="https://getbootstrap.com/docs/5.3/getting-started/introduction/" target="_blank" rel="noopener">Getting started with Bootstrap 5.3</a>.</li>
                        <li><strong>MDN Web Docs.</strong> <a href="https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Structuring_content" target="_blank" rel="noopener">Structuring content with HTML</a> and <a href="https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Styling_basics" target="_blank" rel="noopener">CSS styling basics</a>.</li>
                    </ol>
                    <div class="concept-box"><strong>Next step</strong><span>Use the portfolio activity as a foundation for a larger project. Later, connect the website to a database, API, or an embedded device so it becomes a functional engineering application rather than a static presentation page.</span></div>
                </div>
            </section>

            <footer class="async-lab-footer">
                <p><strong>Web Design: Opportunities and Applications in Computer Engineering</strong></p>
                <p>Engineering and Technological Solutions</p><small>&copy; <span id="labCopyrightYear"></span> All rights reserved.</small>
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

    <style>
        .bootstrap-flow-visual {
            margin: 16px 0
        }

        .bootstrap-flow {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            padding: 18px 8px
        }

        .bootstrap-flow>div {
            display: flex;
            min-width: 125px;
            min-height: 78px;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 6px;
            padding: 12px;
            border: 1px solid var(--theory-border);
            border-radius: 9px;
            background: var(--theory-bg)
        }

        .bootstrap-flow>div b {
            font-size: .85rem;
            color: var(--theory-blue)
        }

        .bootstrap-flow>div small {
            font-size: .7rem;
            color: var(--theory-secondary);
            text-align: center
        }

        .bootstrap-flow>i {
            font-style: normal;
            font-weight: 800;
            color: var(--theory-muted)
        }

        .bootstrap-flow .flow-result {
            border-color: rgba(37, 99, 235, .4);
            background: var(--theory-hover)
        }

        .code-example {
            margin: 14px 0;
            border: 1px solid var(--theory-border);
            border-radius: 8px;
            overflow: hidden;
            background: #101827
        }

        .code-example-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 13px;
            background: #1e293b;
            color: #f8fafc
        }

        .code-example-heading strong {
            font-size: .76rem;
            font-weight: 700
        }

        .code-example-heading span {
            font-size: .62rem;
            letter-spacing: .06em;
            color: #aab8ca;
            font-weight: 700
        }

        .code-example pre {
            margin: 0;
            padding: 14px;
            overflow-x: auto;
            color: #e2e8f0;
            font-size: .76rem;
            line-height: 1.7;
            tab-size: 4
        }

        .code-example code {
            font-family: Consolas, Monaco, monospace;
            white-space: pre
        }

        .folder-tree {
            margin: 14px 0;
            padding: 15px 17px;
            border: 1px solid var(--theory-border);
            border-radius: 8px;
            background: var(--theory-hover);
            font-family: Consolas, Monaco, monospace;
            font-size: .78rem;
            color: var(--theory-text)
        }

        .folder-tree>div {
            display: flex;
            align-items: center;
            gap: 9px;
            min-height: 29px
        }

        .folder-tree i {
            color: var(--theory-blue)
        }

        .folder-tree strong {
            font-weight: 700
        }

        .folder-tree .folder-child {
            padding-left: 25px
        }

        .folder-tree .nested {
            padding-left: 52px
        }

        .folder-tree span {
            margin-left: auto;
            color: var(--theory-muted);
            font-family: Roboto, sans-serif;
            font-size: .68rem
        }

        .include-methods h5 {
            color: var(--theory-blue) !important
        }

        .theory-body code:not(pre code) {
            padding: 2px 5px;
            border-radius: 4px;
            background: var(--theory-hover);
            color: var(--theory-blue);
            font-size: .88em
        }

        @media(max-width:650px) {
            .bootstrap-flow {
                gap: 7px
            }

            .bootstrap-flow>div {
                min-width: 110px;
                flex: 1
            }

            .bootstrap-flow>i {
                font-size: .8rem
            }

            .code-example-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 3px
            }

            .folder-tree {
                font-size: .7rem
            }

            .folder-tree span {
                font-size: .61rem
            }
        }
    </style>


    <style>
        .spacing-demo {
            display: flex;
            justify-content: center;
            padding: 12px 8px 18px
        }

        .spacing-margin {
            width: min(100%, 430px);
            padding: 20px;
            border: 2px dashed #d97706;
            border-radius: 8px;
            background: rgba(245, 158, 11, .08);
            text-align: center;
            color: var(--theory-text)
        }

        .spacing-margin>span,
        .spacing-border>span,
        .spacing-padding>span {
            display: block;
            margin-bottom: 8px;
            font-size: .72rem;
            font-weight: 700
        }

        .spacing-border {
            padding: 18px;
            border: 2px solid #64748b;
            border-radius: 5px;
            background: rgba(100, 116, 139, .08)
        }

        .spacing-padding {
            padding: 18px;
            border: 2px dashed #16a34a;
            border-radius: 5px;
            background: rgba(22, 163, 74, .08)
        }

        .spacing-content {
            padding: 13px;
            border-radius: 4px;
            background: rgba(37, 99, 235, .14);
            color: var(--theory-blue);
            font-size: .8rem;
            font-weight: 700
        }
    </style>

    <style>
        .topic-demo {
            margin: 18px 0;
            padding: 16px;
            border: 1px solid var(--theory-border);
            border-radius: 10px;
            background: var(--theory-hover)
        }

        .topic-demo-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 13px
        }

        .topic-demo-heading strong {
            display: block;
            color: var(--theory-text);
            font-size: .86rem
        }

        .topic-demo-heading span {
            display: block;
            margin-top: 3px;
            color: var(--theory-muted);
            font-size: .63rem;
            font-weight: 800;
            letter-spacing: .07em
        }

        .topic-demo-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px
        }

        .topic-demo-sample {
            min-width: 0;
            padding: 12px;
            border: 1px solid var(--theory-border);
            border-radius: 8px;
            background: var(--theory-bg)
        }

        .topic-demo-sample>small {
            display: block;
            margin-bottom: 10px;
            color: var(--theory-muted);
            font-size: .63rem;
            font-weight: 800;
            letter-spacing: .05em
        }

        .demo-plain,
        .demo-bootstrap {
            min-height: 66px;
            display: flex;
            align-items: center;
            padding: 10px;
            border: 1px dashed var(--theory-border);
            border-radius: 5px;
            font-size: .9rem
        }

        .demo-combined {
            min-height: 66px;
            display: flex;
            align-items: center;
            justify-content: center
        }

        .topic-demo-note {
            margin: 12px 0 0;
            color: var(--theory-secondary);
            font-size: .76rem;
            line-height: 1.65
        }

        .topic-color-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 9px
        }

        .topic-color-grid>div {
            min-width: 0;
            padding: 11px;
            border: 1px solid var(--theory-border);
            border-radius: 7px;
            background: var(--theory-bg);
            font-size: .78rem;
            font-weight: 700
        }

        .topic-color-grid>div:nth-child(n+5) {
            border: 0
        }

        .topic-type-preview {
            padding: 18px;
            border: 1px solid var(--theory-border);
            border-radius: 8px;
            background: var(--theory-bg)
        }

        .topic-spacing-preview {
            padding: 12px;
            border: 1px dashed #d97706;
            border-radius: 8px;
            background: rgba(245, 158, 11, .09)
        }

        .topic-spacing-outside {
            padding: 18px;
            border: 2px dashed #d97706;
            border-radius: 6px;
            background: rgba(245, 158, 11, .1)
        }

        .topic-spacing-outside>small {
            display: block;
            margin-bottom: 10px;
            color: #b45309;
            font-size: .68rem;
            font-weight: 800
        }

        .topic-spacing-outside .bg-primary {
            max-width: 100%
        }

        .topic-spacing-outside .bg-primary small {
            font-size: .65rem;
            opacity: .85
        }

        .topic-demo-code {
            margin-top: 10px;
            padding: 10px;
            border-radius: 6px;
            background: var(--theory-bg);
            color: var(--theory-secondary);
            font-size: .75rem
        }

        .topic-border-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px
        }

        .topic-border-grid>div {
            min-height: 105px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 7px;
            background: var(--theory-bg);
            font-size: .75rem
        }

        .topic-border-grid small {
            color: var(--theory-muted);
            font-size: .68rem
        }

        .topic-sizing-preview {
            padding: 12px;
            border: 1px solid var(--theory-border);
            border-radius: 8px;
            background: var(--theory-bg)
        }

        .topic-custom-card {
            border-left: 5px solid #0d6efd !important
        }

        .topic-final-card {
            background: var(--theory-bg)
        }

        @media(max-width:700px) {
            .topic-color-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }

            .topic-border-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }
        }

        @media(max-width:520px) {
            .topic-demo-grid {
                grid-template-columns: 1fr
            }

            .topic-demo {
                padding: 12px
            }

            .topic-demo-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 4px
            }
        }
    </style>


    <style>
        .component-gallery {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px
        }

        .component-gallery>div {
            min-width: 0;
            min-height: 92px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 9px;
            padding: 12px;
            border: 1px solid var(--theory-border);
            border-radius: 8px;
            background: var(--theory-bg)
        }

        .component-gallery small {
            font-size: .7rem;
            color: var(--theory-muted)
        }

        .component-mini-card {
            width: 100%;
            max-width: 150px
        }

        .component-mini-card .card-body {
            width: 100%
        }

        .component-nav-mini {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 5px;
            padding: 9px;
            border-radius: 6px;
            background: #212529;
            color: #fff;
            font-size: .65rem
        }

        .component-button-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px
        }

        .component-navbar-preview {
            background: var(--theory-bg);
            border: 1px solid var(--theory-border)
        }

        .component-navbar-preview .navbar-brand,
        .component-navbar-preview .nav-link {
            font-size: .85rem
        }

        .component-navbar-preview .nav-link {
            padding: 5px 0
        }

        .topic-demo .alert:last-of-type {
            margin-bottom: 0
        }

        .topic-demo .card {
            color: #212529
        }

        .topic-demo .modal {
            color: #212529
        }

        .topic-demo .accordion {
            color: #212529
        }

        @media(max-width:650px) {
            .component-gallery {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }
        }
    </style>


    <style>
        .bootstrap-components-lesson {
            color: var(--theory-text) !important
        }

        .bootstrap-components-lesson .theory-card,
        .bootstrap-components-lesson .theory-body,
        .bootstrap-components-lesson .topic-demo,
        .bootstrap-components-lesson .topic-demo p,
        .bootstrap-components-lesson .topic-demo h1,
        .bootstrap-components-lesson .topic-demo h2,
        .bootstrap-components-lesson .topic-demo h3,
        .bootstrap-components-lesson .topic-demo h4,
        .bootstrap-components-lesson .topic-demo h5,
        .bootstrap-components-lesson .topic-demo h6,
        .bootstrap-components-lesson .topic-demo label,
        .bootstrap-components-lesson .topic-demo small {
            color: var(--theory-text)
        }

        .bootstrap-components-lesson .topic-demo {
            background: var(--theory-hover);
            border: 1px solid var(--theory-border);
            border-radius: 10px;
            padding: 16px;
            margin: 16px 0
        }

        .bootstrap-components-lesson .topic-demo-heading strong {
            color: var(--theory-text)
        }

        .bootstrap-components-lesson .topic-demo-heading span {
            color: var(--theory-muted)
        }

        .bootstrap-components-lesson .topic-demo-note {
            color: var(--theory-secondary) !important
        }

        .bootstrap-components-lesson .topic-demo .card,
        .bootstrap-components-lesson .topic-demo .list-group,
        .bootstrap-components-lesson .topic-demo .accordion,
        .bootstrap-components-lesson .topic-demo .tab-content,
        .bootstrap-components-lesson .topic-demo .offcanvas,
        .bootstrap-components-lesson .topic-demo .modal-content,
        .bootstrap-components-lesson .topic-demo .toast,
        .bootstrap-components-lesson .topic-demo .dropdown-menu,
        .bootstrap-components-lesson .topic-demo .popover {
            color: var(--theory-text);
            background: var(--theory-bg);
            border-color: var(--theory-border)
        }

        .bootstrap-components-lesson .topic-demo .card-title,
        .bootstrap-components-lesson .topic-demo .card-text,
        .bootstrap-components-lesson .topic-demo .card-header,
        .bootstrap-components-lesson .topic-demo .card-footer,
        .bootstrap-components-lesson .topic-demo .accordion-button,
        .bootstrap-components-lesson .topic-demo .accordion-body,
        .bootstrap-components-lesson .topic-demo .list-group-item,
        .bootstrap-components-lesson .topic-demo .modal-title,
        .bootstrap-components-lesson .topic-demo .modal-body,
        .bootstrap-components-lesson .topic-demo .toast-body,
        .bootstrap-components-lesson .topic-demo .toast-header,
        .bootstrap-components-lesson .topic-demo .dropdown-item,
        .bootstrap-components-lesson .topic-demo .popover-header,
        .bootstrap-components-lesson .topic-demo .popover-body {
            color: var(--theory-text)
        }

        .bootstrap-components-lesson .topic-demo .accordion-button {
            background: var(--theory-bg)
        }

        .bootstrap-components-lesson .topic-demo .accordion-button:not(.collapsed) {
            background: var(--theory-hover);
            color: var(--theory-blue)
        }

        .bootstrap-components-lesson .topic-demo .list-group-item {
            background: var(--theory-bg);
            border-color: var(--theory-border)
        }

        .bootstrap-components-lesson .topic-demo .list-group-item.active {
            background: #0d6efd;
            color: #fff
        }

        .bootstrap-components-lesson .topic-demo .dropdown-item:hover,
        .bootstrap-components-lesson .topic-demo .dropdown-item:focus {
            background: var(--theory-hover);
            color: var(--theory-text)
        }

        .bootstrap-components-lesson .topic-demo .card-footer,
        .bootstrap-components-lesson .topic-demo .card-header,
        .bootstrap-components-lesson .topic-demo .toast-header {
            background: var(--theory-hover);
            border-color: var(--theory-border)
        }

        .bootstrap-components-lesson .topic-demo .breadcrumb-item,
        .bootstrap-components-lesson .topic-demo .breadcrumb-item.active {
            color: var(--theory-secondary)
        }

        .bootstrap-components-lesson .topic-demo .page-link {
            color: var(--theory-blue);
            background: var(--theory-bg);
            border-color: var(--theory-border)
        }

        .bootstrap-components-lesson .topic-demo .page-item.active .page-link {
            color: #fff;
            background: #0d6efd
        }

        .bootstrap-components-lesson .topic-demo .nav-tabs {
            border-color: var(--theory-border)
        }

        .bootstrap-components-lesson .topic-demo .nav-tabs .nav-link {
            color: var(--theory-blue)
        }

        .bootstrap-components-lesson .topic-demo .nav-tabs .nav-link.active {
            color: var(--theory-text);
            background: var(--theory-bg);
            border-color: var(--theory-border) var(--theory-border) var(--theory-bg)
        }

        .bootstrap-components-lesson .topic-demo .bs-scrollspy-demo {
            height: 250px;
            overflow: auto;
            background: var(--theory-bg);
            color: var(--theory-text)
        }

        .bootstrap-components-lesson .topic-demo .bs-scrollspy-demo .nav {
            position: sticky;
            top: 0;
            background: var(--theory-bg);
            z-index: 2
        }

        .bootstrap-components-lesson .topic-demo .bs-scrollspy-demo .nav-link {
            color: var(--theory-blue)
        }

        .bootstrap-components-lesson .topic-demo .bs-scrollspy-demo .nav-link.active {
            color: #fff;
            background: #0d6efd
        }

        .bootstrap-components-lesson .topic-demo .bs-carousel-panel {
            height: 190px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff;
            padding: 24px
        }

        .bootstrap-components-lesson .topic-demo .bs-carousel-panel span {
            font-size: .7rem;
            letter-spacing: .14em;
            font-weight: 800;
            opacity: .8
        }

        .bootstrap-components-lesson .topic-demo .bs-carousel-panel h5 {
            color: #fff;
            font-size: 1.3rem;
            margin: 9px 0 5px
        }

        .bootstrap-components-lesson .topic-demo .bs-carousel-panel p {
            color: #fff;
            margin: 0
        }

        .bootstrap-components-lesson .topic-demo .carousel-indicators {
            margin-bottom: 0;
            bottom: 8px
        }

        .bootstrap-components-lesson .topic-demo .carousel-inner {
            margin-bottom: 22px
        }

        .bootstrap-components-lesson .topic-demo .carousel-control-prev,
        .bootstrap-components-lesson .topic-demo .carousel-control-next {
            width: 12%
        }

        .bootstrap-components-lesson .topic-demo .btn-close {
            filter: none
        }

        html[data-theme="dark"] .bootstrap-components-lesson .topic-demo .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%)
        }

        .bootstrap-components-lesson .topic-demo .bs-toast-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #0d6efd
        }

        .bootstrap-components-lesson .topic-demo .bs-toast-stage {
            min-height: 65px
        }

        .bootstrap-components-lesson .topic-demo .toast {
            max-width: 100%;
            width: 360px
        }

        .bootstrap-components-lesson .topic-demo .bs-close-demo {
            background: var(--theory-bg);
            color: var(--theory-text)
        }

        .bootstrap-components-lesson .bs-category-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px
        }

        .bootstrap-components-lesson .bs-category-grid>div {
            display: flex;
            flex-direction: column;
            gap: 7px;
            padding: 14px;
            border: 1px solid var(--theory-border);
            border-radius: 8px;
            background: var(--theory-bg);
            color: var(--theory-text)
        }

        .bootstrap-components-lesson .bs-category-grid i {
            font-size: 1.25rem;
            color: var(--theory-blue)
        }

        .bootstrap-components-lesson .bs-category-grid b {
            font-size: .82rem
        }

        .bootstrap-components-lesson .bs-category-grid span {
            font-size: .7rem;
            color: var(--theory-secondary)
        }

        .bootstrap-components-lesson .bs-preview-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px
        }

        .bootstrap-components-lesson .code-example {
            margin: 14px 0;
            border: 1px solid var(--theory-border);
            border-radius: 8px;
            overflow: hidden;
            background: #101827
        }

        .bootstrap-components-lesson .code-example-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 13px;
            background: #1e293b;
            color: #f8fafc
        }

        .bootstrap-components-lesson .code-example-heading strong {
            font-size: .76rem;
            color: #f8fafc
        }

        .bootstrap-components-lesson .code-example-heading span {
            font-size: .62rem;
            letter-spacing: .06em;
            color: #aab8ca;
            font-weight: 700
        }

        .bootstrap-components-lesson .code-example pre {
            margin: 0;
            padding: 14px;
            overflow-x: auto;
            color: #e2e8f0;
            font-size: .76rem;
            line-height: 1.7;
            tab-size: 4
        }

        .bootstrap-components-lesson .code-example pre code {
            color: #e2e8f0;
            background: transparent;
            white-space: pre
        }

        .bootstrap-components-lesson .theory-body code:not(pre code) {
            padding: 2px 5px;
            border-radius: 4px;
            background: var(--theory-hover);
            color: var(--theory-blue);
            font-size: .88em
        }

        .bootstrap-components-lesson .topic-demo .nav-pills .nav-link {
            color: var(--theory-blue)
        }

        .bootstrap-components-lesson .topic-demo .nav-pills .nav-link.active {
            color: #fff;
            background: #0d6efd
        }

        .bootstrap-components-lesson .topic-demo .navbar .navbar-brand,
        .bootstrap-components-lesson .topic-demo .navbar .nav-link,
        .bootstrap-components-lesson .topic-demo .navbar .navbar-text {
            color: var(--theory-text)
        }

        .bootstrap-components-lesson .topic-demo .navbar .nav-link.active {
            color: var(--theory-blue)
        }

        .bootstrap-components-lesson .topic-demo .navbar .navbar-toggler {
            border-color: var(--theory-border)
        }

        .bootstrap-components-lesson .topic-demo .navbar .navbar-toggler-icon {
            filter: invert(.4)
        }

        html[data-theme="dark"] .bootstrap-components-lesson .topic-demo .navbar .navbar-toggler-icon {
            filter: invert(1)
        }

        .bootstrap-components-lesson .topic-demo .placeholder {
            background-color: var(--theory-muted);
            opacity: .28
        }

        .bootstrap-components-lesson .topic-demo .progress {
            background-color: var(--theory-border)
        }

        .bootstrap-components-lesson .topic-demo .modal-backdrop {
            z-index: 1050
        }

        .bootstrap-components-lesson .topic-demo .modal {
            z-index: 1055
        }

        .bootstrap-components-lesson .topic-demo .offcanvas {
            z-index: 1045
        }

        .bootstrap-components-lesson .topic-demo .popover {
            --bs-popover-bg: var(--theory-bg);
            --bs-popover-body-color: var(--theory-text);
            --bs-popover-header-bg: var(--theory-hover);
            --bs-popover-header-color: var(--theory-text);
            --bs-popover-border-color: var(--theory-border)
        }

        .bootstrap-components-lesson .topic-demo .accordion-button:focus,
        .bootstrap-components-lesson .topic-demo .btn:focus {
            box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .22)
        }

        @media(max-width:760px) {
            .bootstrap-components-lesson .bs-category-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }
        }

        @media(max-width:520px) {
            .bootstrap-components-lesson .topic-demo {
                padding: 12px
            }

            .bootstrap-components-lesson .bs-category-grid {
                grid-template-columns: 1fr
            }

            .bootstrap-components-lesson .topic-demo .bs-carousel-panel {
                height: 160px
            }
        }
    </style>

    <?php include 'globals/scripts.php'; ?>
    <?php include 'globals/academic_posts_scripts.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>

    <style>
        .bootstrap-advanced-lesson {
            color: var(--theory-text) !important
        }

        .bootstrap-advanced-lesson .theory-body,
        .bootstrap-advanced-lesson .theory-body p,
        .bootstrap-advanced-lesson .theory-body li,
        .bootstrap-advanced-lesson .theory-body h5,
        .bootstrap-advanced-lesson .topic-demo,
        .bootstrap-advanced-lesson .topic-demo p,
        .bootstrap-advanced-lesson .topic-demo h5,
        .bootstrap-advanced-lesson .topic-demo span,
        .bootstrap-advanced-lesson .topic-demo label {
            color: var(--theory-text)
        }

        .bootstrap-advanced-lesson .topic-demo {
            margin: 16px 0;
            padding: 16px;
            border: 1px solid var(--theory-border);
            border-radius: 10px;
            background: var(--theory-hover)
        }

        .bootstrap-advanced-lesson .topic-demo-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 13px
        }

        .bootstrap-advanced-lesson .topic-demo-heading strong {
            display: block;
            color: var(--theory-text);
            font-size: .86rem
        }

        .bootstrap-advanced-lesson .topic-demo-heading span {
            display: block;
            margin-top: 3px;
            color: var(--theory-muted);
            font-size: .63rem;
            font-weight: 800;
            letter-spacing: .07em
        }

        .bootstrap-advanced-lesson .topic-demo-note {
            color: var(--theory-secondary) !important;
            font-size: .78rem;
            line-height: 1.6
        }

        .bootstrap-advanced-lesson .bs-advanced-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
            margin: 18px 0
        }

        .bootstrap-advanced-lesson .bs-advanced-grid>div {
            display: flex;
            flex-direction: column;
            gap: 7px;
            padding: 14px;
            border: 1px solid var(--theory-border);
            border-radius: 9px;
            background: var(--theory-hover);
            color: var(--theory-text)
        }

        .bootstrap-advanced-lesson .bs-advanced-grid i {
            font-size: 1.3rem;
            color: var(--theory-blue)
        }

        .bootstrap-advanced-lesson .bs-advanced-grid b {
            font-size: .82rem
        }

        .bootstrap-advanced-lesson .bs-advanced-grid span {
            font-size: .72rem;
            color: var(--theory-secondary)
        }

        .bootstrap-advanced-lesson .bs-folder-tree {
            padding: 14px;
            border: 1px solid var(--theory-border);
            border-radius: 8px;
            background: var(--theory-bg);
            font: .78rem/1.9 Consolas, monospace;
            color: var(--theory-text)
        }

        .bootstrap-advanced-lesson .bs-folder-tree i {
            color: var(--theory-blue);
            margin-right: 7px
        }

        .bootstrap-advanced-lesson .bs-folder-tree .indent {
            padding-left: 24px
        }

        .bootstrap-advanced-lesson .bs-folder-tree .indent2 {
            padding-left: 48px
        }

        .bootstrap-advanced-lesson .bs-demo-image {
            width: 100%;
            height: 180px;
            object-fit: cover
        }

        .bootstrap-advanced-lesson .bs-avatar {
            width: 66px;
            height: 66px;
            object-fit: cover
        }

        .bootstrap-advanced-lesson .bs-fit-image,
        .bootstrap-advanced-lesson .bs-contain-box {
            height: 150px
        }

        .bootstrap-advanced-lesson .bs-contain-box {
            background: var(--theory-bg);
            border: 1px solid var(--theory-border);
            border-radius: 8px;
            overflow: hidden
        }

        .bootstrap-advanced-lesson .bs-upload-preview {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(125px, 1fr));
            gap: 10px
        }

        .bootstrap-advanced-lesson .bs-upload-preview img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border: 1px solid var(--theory-border);
            border-radius: 8px
        }

        .bootstrap-advanced-lesson .bs-empty-preview {
            grid-column: 1/-1;
            display: flex;
            min-height: 100px;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px dashed var(--theory-border);
            border-radius: 8px;
            color: var(--theory-muted)
        }

        .bootstrap-advanced-lesson .bs-empty-preview i {
            font-size: 1.5rem
        }

        .bootstrap-advanced-lesson .bs-gallery-button {
            display: block;
            width: 100%;
            padding: 0;
            border: 1px solid var(--theory-border);
            border-radius: 8px;
            overflow: hidden;
            background: var(--theory-bg);
            text-align: left
        }

        .bootstrap-advanced-lesson .bs-gallery-button img {
            display: block;
            width: 100%;
            height: 145px;
            object-fit: cover
        }

        .bootstrap-advanced-lesson .bs-gallery-button span {
            display: block;
            padding: 8px 10px;
            color: var(--theory-text);
            font-size: .78rem;
            font-weight: 700
        }

        .bootstrap-advanced-lesson .bs-media-player {
            max-height: 340px;
            background: #0b1220
        }

        .bootstrap-advanced-lesson .bs-card-image,
        .bootstrap-advanced-lesson .bs-dashboard-image {
            height: 145px;
            object-fit: cover
        }

        .bootstrap-advanced-lesson .bs-lesson-table {
            color: var(--theory-text);
            border-color: var(--theory-border)
        }

        .bootstrap-advanced-lesson .bs-lesson-table th {
            background: var(--theory-hover);
            color: var(--theory-text)
        }

        .bootstrap-advanced-lesson .bs-lesson-table td {
            background: var(--theory-bg);
            color: var(--theory-text)
        }

        .bootstrap-advanced-lesson .topic-demo .card,
        .bootstrap-advanced-lesson .topic-demo .modal-content,
        .bootstrap-advanced-lesson .topic-demo .offcanvas,
        .bootstrap-advanced-lesson .topic-demo .toast {
            background: var(--theory-bg);
            color: var(--theory-text);
            border-color: var(--theory-border)
        }

        .bootstrap-advanced-lesson .topic-demo .card-title,
        .bootstrap-advanced-lesson .topic-demo .card-text,
        .bootstrap-advanced-lesson .topic-demo .modal-title,
        .bootstrap-advanced-lesson .topic-demo .modal-body,
        .bootstrap-advanced-lesson .topic-demo .offcanvas-title,
        .bootstrap-advanced-lesson .topic-demo .toast-body,
        .bootstrap-advanced-lesson .topic-demo .form-label {
            color: var(--theory-text)
        }

        .bootstrap-advanced-lesson .topic-demo .card-footer,
        .bootstrap-advanced-lesson .topic-demo .modal-header,
        .bootstrap-advanced-lesson .topic-demo .modal-footer,
        .bootstrap-advanced-lesson .topic-demo .toast-header {
            background: var(--theory-hover);
            border-color: var(--theory-border);
            color: var(--theory-text)
        }

        .bootstrap-advanced-lesson .topic-demo .form-control,
        .bootstrap-advanced-lesson .topic-demo .form-select {
            background-color: var(--theory-bg);
            border-color: var(--theory-border);
            color: var(--theory-text)
        }

        .bootstrap-advanced-lesson .topic-demo .form-control::placeholder {
            color: var(--theory-muted)
        }

        .bootstrap-advanced-lesson .topic-demo .input-group-text {
            background: var(--theory-hover);
            border-color: var(--theory-border);
            color: var(--theory-text)
        }

        .bootstrap-advanced-lesson .topic-demo .form-text {
            color: var(--theory-secondary)
        }

        .bootstrap-advanced-lesson .topic-demo .btn-close {
            filter: none
        }

        html[data-theme="dark"] .bootstrap-advanced-lesson .topic-demo .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%)
        }

        .bootstrap-advanced-lesson .topic-demo .progress {
            background: var(--theory-border)
        }

        .bootstrap-advanced-lesson .code-example {
            margin: 14px 0;
            border: 1px solid var(--theory-border);
            border-radius: 8px;
            overflow: hidden;
            background: #101827
        }

        .bootstrap-advanced-lesson .code-example-heading {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 13px;
            background: #1e293b;
            color: #f8fafc
        }

        .bootstrap-advanced-lesson .code-example-heading strong {
            font-size: .76rem;
            color: #f8fafc
        }

        .bootstrap-advanced-lesson .code-example-heading span {
            font-size: .62rem;
            color: #aab8ca;
            font-weight: 700
        }

        .bootstrap-advanced-lesson .code-example pre {
            margin: 0;
            padding: 14px;
            overflow-x: auto;
            color: #e2e8f0;
            font-size: .76rem;
            line-height: 1.7
        }

        .bootstrap-advanced-lesson .code-example pre code {
            color: #e2e8f0;
            background: transparent;
            white-space: pre
        }

        .bootstrap-advanced-lesson .theory-body code:not(pre code) {
            padding: 2px 5px;
            border-radius: 4px;
            background: var(--theory-hover);
            color: var(--theory-blue);
            font-size: .88em
        }

        .bootstrap-advanced-lesson .topic-demo .navbar {
            background: #212529 !important
        }

        .bootstrap-advanced-lesson .topic-demo .navbar-brand {
            color: #fff !important
        }

        .bootstrap-advanced-lesson .topic-demo .navbar-text {
            color: #cbd5e1 !important
        }

        .bootstrap-advanced-lesson .topic-demo .bs-toast-container {
            z-index: 1080
        }

        .bootstrap-advanced-lesson .concept-box {
            color: var(--theory-text)
        }

        .bootstrap-advanced-lesson .concept-box span {
            color: var(--theory-secondary)
        }

        @media(max-width:760px) {
            .bootstrap-advanced-lesson .bs-advanced-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }
        }

        @media(max-width:520px) {
            .bootstrap-advanced-lesson .topic-demo {
                padding: 12px
            }

            .bootstrap-advanced-lesson .bs-advanced-grid {
                grid-template-columns: 1fr
            }

            .bootstrap-advanced-lesson .bs-gallery-button img {
                height: 110px
            }

            .bootstrap-advanced-lesson .bs-demo-image {
                height: 130px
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

            // Preview image files selected from the user's device.
            const imageInput = document.getElementById('lessonImageInput');
            const imagePreview = document.getElementById('lessonImagePreview');
            const imageStatus = document.getElementById('lessonImageStatus');
            let imageObjectUrls = [];
            if (imageInput && imagePreview) {
                imageInput.addEventListener('change', () => {
                    imageObjectUrls.forEach(URL.revokeObjectURL);
                    imageObjectUrls = [];
                    imagePreview.innerHTML = '';
                    const files = Array.from(imageInput.files || []).filter(file => file.type.startsWith('image/'));
                    if (!files.length) {
                        imagePreview.innerHTML = '<div class="bs-empty-preview"><i class="bi bi-images"></i><span>No image selected.</span></div>';
                        if (imageStatus) imageStatus.textContent = 'Choose one or more image files.';
                        return;
                    }
                    files.forEach(file => {
                        const url = URL.createObjectURL(file);
                        imageObjectUrls.push(url);
                        const figure = document.createElement('figure');
                        figure.className = 'mb-0';
                        const img = document.createElement('img');
                        img.src = url;
                        img.alt = file.name;
                        const caption = document.createElement('figcaption');
                        caption.className = 'small text-body-secondary mt-1 text-truncate';
                        caption.textContent = file.name;
                        figure.append(img, caption);
                        imagePreview.appendChild(figure);
                    });
                    if (imageStatus) imageStatus.textContent = `${files.length} image file(s) ready for preview. No files have been uploaded.`;
                });
            }

            // Preview a local video or audio file in the browser.
            function bindMediaPreview(inputId, mediaId, statusId, expectedPrefix) {
                const input = document.getElementById(inputId);
                const media = document.getElementById(mediaId);
                const status = document.getElementById(statusId);
                let currentUrl = null;
                if (!input || !media) return;
                input.addEventListener('change', () => {
                    if (currentUrl) URL.revokeObjectURL(currentUrl);
                    const file = input.files && input.files[0];
                    if (!file) {
                        media.removeAttribute('src');
                        media.load();
                        if (status) status.textContent = 'No file selected.';
                        return;
                    }
                    if (!file.type.startsWith(expectedPrefix)) {
                        input.value = '';
                        if (status) status.textContent = 'Please select a supported media file.';
                        return;
                    }
                    currentUrl = URL.createObjectURL(file);
                    media.src = currentUrl;
                    media.load();
                    if (status) status.textContent = `Previewing: ${file.name}. This file has not been uploaded.`;
                });
            }
            bindMediaPreview('lessonVideoInput', 'lessonVideoPreview', 'lessonVideoStatus', 'video/');
            bindMediaPreview('lessonAudioInput', 'lessonAudioPreview', 'lessonAudioStatus', 'audio/');

            // Open selected gallery image in a Bootstrap modal.
            const galleryModalElement = document.getElementById('lessonImageModal');
            const galleryModalImage = document.getElementById('lessonModalImage');
            if (galleryModalElement && galleryModalImage && window.bootstrap) {
                const galleryModal = bootstrap.Modal.getOrCreateInstance(galleryModalElement);
                document.querySelectorAll('[data-gallery-src]').forEach(button => {
                    button.addEventListener('click', () => {
                        galleryModalImage.src = button.dataset.gallerySrc;
                        galleryModalImage.alt = button.dataset.galleryAlt || 'Selected gallery image';
                        const title = document.getElementById('lessonImageModalLabel');
                        if (title) title.textContent = galleryModalImage.alt;
                        galleryModal.show();
                    });
                });
                galleryModalElement.addEventListener('hidden.bs.modal', () => {
                    galleryModalImage.removeAttribute('src');
                });
            }

            // Bootstrap form validation demo.
            const validationForm = document.getElementById('lessonValidationForm');
            if (validationForm) {
                validationForm.addEventListener('submit', event => {
                    event.preventDefault();
                    event.stopPropagation();
                    validationForm.classList.add('was-validated');
                    const result = document.getElementById('validationResult');
                    if (validationForm.checkValidity()) {
                        if (result) {
                            result.className = 'small text-success';
                            result.textContent = 'The form passed browser validation. No data has been sent to a server.';
                        }
                    } else if (result) {
                        result.className = 'small text-danger';
                        result.textContent = 'Please review the highlighted fields.';
                    }
                });
                validationForm.addEventListener('reset', () => {
                    validationForm.classList.remove('was-validated');
                    const result = document.getElementById('validationResult');
                    if (result) result.textContent = '';
                });
            }

            // Filter panel demonstration.
            const applyFilters = document.getElementById('applyLessonFilters');
            if (applyFilters) {
                applyFilters.addEventListener('click', () => {
                    const type = document.getElementById('filterType')?.value || 'All types';
                    const sort = document.getElementById('filterSort')?.value || 'Newest first';
                    const featured = document.getElementById('filterFeatured')?.checked;
                    const summary = document.getElementById('filterSummary');
                    if (summary) summary.textContent = `${type} · ${sort}${featured ? ' · Featured only' : ''}`;
                    if (window.bootstrap) bootstrap.Offcanvas.getOrCreateInstance(document.getElementById('advancedFilterPanel')).hide();
                });
            }

            // Modal form example; this is a client-side demonstration only.
            const resourceForm = document.getElementById('advancedResourceForm');
            if (resourceForm) {
                resourceForm.addEventListener('submit', event => {
                    event.preventDefault();
                    if (!resourceForm.reportValidity()) return;
                    const modal = document.getElementById('advancedFormModal');
                    if (window.bootstrap && modal) bootstrap.Modal.getOrCreateInstance(modal).hide();
                    resourceForm.reset();
                    const toastEl = document.getElementById('advancedLessonToast');
                    if (window.bootstrap && toastEl) {
                        toastEl.querySelector('.toast-body').textContent = 'Sample resource details accepted in this browser demonstration.';
                        bootstrap.Toast.getOrCreateInstance(toastEl).show();
                    }
                });
            }

            // Dynamic progress and toast demonstration.
            let demoProgress = 0;
            const progressBar = document.getElementById('lessonDynamicProgress');
            const progressContainer = progressBar?.parentElement;
            const renderProgress = () => {
                if (!progressBar) return;
                progressBar.style.width = `${demoProgress}%`;
                progressBar.textContent = `${demoProgress}%`;
                if (progressContainer) progressContainer.setAttribute('aria-valuenow', String(demoProgress));
            };
            document.getElementById('advanceProgress')?.addEventListener('click', () => {
                demoProgress = Math.min(100, demoProgress + 20);
                renderProgress();
            });
            document.getElementById('resetProgress')?.addEventListener('click', () => {
                demoProgress = 0;
                renderProgress();
            });
            document.getElementById('showAdvancedToast')?.addEventListener('click', () => {
                const toastEl = document.getElementById('advancedLessonToast');
                if (window.bootstrap && toastEl) bootstrap.Toast.getOrCreateInstance(toastEl, {
                    delay: 3500
                }).show();
            });

            // Initialize Bootstrap plugins that do not initialize automatically.
            if (window.bootstrap) {
                document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
                    bootstrap.Tooltip.getOrCreateInstance(el);
                });
                document.querySelectorAll('[data-bs-toggle="popover"]').forEach(el => {
                    bootstrap.Popover.getOrCreateInstance(el);
                });
                const scrollSpyElement = document.querySelector('[data-bs-spy="scroll"]');
                if (scrollSpyElement) bootstrap.ScrollSpy.getOrCreateInstance(scrollSpyElement);
            }

            // Toast demo.
            const toastTrigger = document.getElementById('showLessonToast');
            const toastElement = document.getElementById('lessonToast');
            if (toastTrigger && toastElement && window.bootstrap) {
                toastTrigger.addEventListener('click', () => {
                    bootstrap.Toast.getOrCreateInstance(toastElement, {
                        delay: 4500
                    }).show();
                });
            }

            // Advanced interaction lab dropdown actions.
            const advancedActionStatus = document.getElementById('lessonAdvancedActionStatus');
            document.getElementById('lessonDropdownPreview')?.addEventListener('click', () => {
                if (advancedActionStatus) advancedActionStatus.textContent = 'Preview action selected. Connect this event to your resource preview.';
            });
            document.getElementById('lessonDropdownCopy')?.addEventListener('click', async () => {
                const value = 'Advanced Bootstrap learning resource';
                try {
                    await navigator.clipboard.writeText(value);
                    if (advancedActionStatus) advancedActionStatus.textContent = 'Resource title copied to clipboard.';
                } catch (error) {
                    if (advancedActionStatus) advancedActionStatus.textContent = 'Clipboard access is unavailable in this browser context.';
                }
            });
            document.getElementById('lessonDropdownHelp')?.addEventListener('click', () => {
                if (advancedActionStatus) advancedActionStatus.textContent = 'Use dropdown items to trigger your own application actions.';
            });

            // Standalone close-button demonstration.
            const closeDemo = document.getElementById('closeDemoMessage');
            const closeDemoButton = document.getElementById('closeDemoButton');
            const restoreCloseDemo = document.getElementById('restoreCloseDemo');
            if (closeDemo && closeDemoButton && restoreCloseDemo) {
                closeDemoButton.addEventListener('click', () => {
                    closeDemo.hidden = true;
                });
                restoreCloseDemo.addEventListener('click', () => {
                    closeDemo.hidden = false;
                });
            }
        })();
    </script>


    <style id="web-design-dark-mode-visibility-fix">
        /* Web Design lecture: ensure Bootstrap utilities and custom content remain readable in dark mode. */
        html[data-theme="dark"] .bootstrap-advanced-lesson {
            color: var(--theory-text) !important;
        }

        html[data-theme="dark"] .bootstrap-advanced-lesson .theory-body,
        html[data-theme="dark"] .bootstrap-advanced-lesson .theory-body p,
        html[data-theme="dark"] .bootstrap-advanced-lesson .theory-body li,
        html[data-theme="dark"] .bootstrap-advanced-lesson .theory-body h1,
        html[data-theme="dark"] .bootstrap-advanced-lesson .theory-body h2,
        html[data-theme="dark"] .bootstrap-advanced-lesson .theory-body h3,
        html[data-theme="dark"] .bootstrap-advanced-lesson .theory-body h4,
        html[data-theme="dark"] .bootstrap-advanced-lesson .theory-body h5,
        html[data-theme="dark"] .bootstrap-advanced-lesson .theory-body h6,
        html[data-theme="dark"] .bootstrap-advanced-lesson .theory-body label,
        html[data-theme="dark"] .bootstrap-advanced-lesson .theory-body small,
        html[data-theme="dark"] .bootstrap-advanced-lesson .theory-body .form-text {
            color: var(--theory-secondary);
        }

        html[data-theme="dark"] .bootstrap-advanced-lesson .theory-body h1,
        html[data-theme="dark"] .bootstrap-advanced-lesson .theory-body h2,
        html[data-theme="dark"] .bootstrap-advanced-lesson .theory-body h3,
        html[data-theme="dark"] .bootstrap-advanced-lesson .theory-body h4,
        html[data-theme="dark"] .bootstrap-advanced-lesson .theory-body h5,
        html[data-theme="dark"] .bootstrap-advanced-lesson .theory-body h6,
        html[data-theme="dark"] .bootstrap-advanced-lesson .theory-body strong,
        html[data-theme="dark"] .bootstrap-advanced-lesson .theory-body b {
            color: var(--theory-text);
        }

        /* Bootstrap's default secondary text is too dark on dark surfaces. */
        html[data-theme="dark"] .bootstrap-advanced-lesson .text-body-secondary,
        html[data-theme="dark"] .bootstrap-advanced-lesson .text-secondary,
        html[data-theme="dark"] .bootstrap-advanced-lesson .text-muted,
        html[data-theme="dark"] .bootstrap-advanced-lesson small.text-body-secondary,
        html[data-theme="dark"] .bootstrap-advanced-lesson .small.text-body-secondary {
            color: #c2cbd8 !important;
        }

        /* Bootstrap primary utilities retain sufficient contrast on dark backgrounds. */
        html[data-theme="dark"] .bootstrap-advanced-lesson .text-primary {
            color: #8abaff !important;
        }

        /* Cards, bordered panels, and tables use the lesson theme instead of Bootstrap's light defaults. */
        html[data-theme="dark"] .bootstrap-advanced-lesson .card,
        html[data-theme="dark"] .bootstrap-advanced-lesson .card-body,
        html[data-theme="dark"] .bootstrap-advanced-lesson .card-header,
        html[data-theme="dark"] .bootstrap-advanced-lesson .card-footer,
        html[data-theme="dark"] .bootstrap-advanced-lesson .border,
        html[data-theme="dark"] .bootstrap-advanced-lesson .border.rounded,
        html[data-theme="dark"] .bootstrap-advanced-lesson .table,
        html[data-theme="dark"] .bootstrap-advanced-lesson .table> :not(caption)>*>* {
            background-color: var(--theory-bg);
            border-color: var(--theory-border) !important;
            color: var(--theory-text);
        }

        html[data-theme="dark"] .bootstrap-advanced-lesson .card p,
        html[data-theme="dark"] .bootstrap-advanced-lesson .card li,
        html[data-theme="dark"] .bootstrap-advanced-lesson .card small {
            color: var(--theory-secondary);
        }

        html[data-theme="dark"] .bootstrap-advanced-lesson .table thead th,
        html[data-theme="dark"] .bootstrap-advanced-lesson .table th {
            background-color: var(--theory-hover);
            color: var(--theory-text);
        }

        html[data-theme="dark"] .bootstrap-advanced-lesson .table td {
            color: var(--theory-secondary);
        }

        html[data-theme="dark"] .bootstrap-advanced-lesson .table-responsive {
            border-color: var(--theory-border);
        }

        /* Custom career, opportunity, and CPE application panels. */
        html[data-theme="dark"] .bootstrap-advanced-lesson .cpe-role-grid article,
        html[data-theme="dark"] .bootstrap-advanced-lesson .tech-area-grid article,
        html[data-theme="dark"] .bootstrap-advanced-lesson .two-column-panel>div,
        html[data-theme="dark"] .bootstrap-advanced-lesson .emerging-visual,
        html[data-theme="dark"] .bootstrap-advanced-lesson .schematic-panel,
        html[data-theme="dark"] .bootstrap-advanced-lesson .topic-demo,
        html[data-theme="dark"] .bootstrap-advanced-lesson .topic-demo-sample,
        html[data-theme="dark"] .bootstrap-advanced-lesson .topic-type-preview,
        html[data-theme="dark"] .bootstrap-advanced-lesson .topic-sizing-preview,
        html[data-theme="dark"] .bootstrap-advanced-lesson .bs-folder-tree {
            background-color: var(--theory-hover);
            border-color: var(--theory-border);
            color: var(--theory-text);
        }

        html[data-theme="dark"] .bootstrap-advanced-lesson .cpe-role-grid article span,
        html[data-theme="dark"] .bootstrap-advanced-lesson .tech-area-grid article span,
        html[data-theme="dark"] .bootstrap-advanced-lesson .tech-area-grid article em,
        html[data-theme="dark"] .bootstrap-advanced-lesson .two-column-panel ul,
        html[data-theme="dark"] .bootstrap-advanced-lesson .system-flow small,
        html[data-theme="dark"] .bootstrap-advanced-lesson .schematic-caption,
        html[data-theme="dark"] .bootstrap-advanced-lesson .reference-list,
        html[data-theme="dark"] .bootstrap-advanced-lesson .reference-list span {
            color: var(--theory-secondary) !important;
        }

        html[data-theme="dark"] .bootstrap-advanced-lesson .cpe-role-grid article strong,
        html[data-theme="dark"] .bootstrap-advanced-lesson .tech-area-grid h5,
        html[data-theme="dark"] .bootstrap-advanced-lesson .tech-area-grid article>div strong,
        html[data-theme="dark"] .bootstrap-advanced-lesson .system-flow strong,
        html[data-theme="dark"] .bootstrap-advanced-lesson .reference-list strong {
            color: var(--theory-text) !important;
        }

        /* Form controls and links inside lesson examples. */
        html[data-theme="dark"] .bootstrap-advanced-lesson .form-control,
        html[data-theme="dark"] .bootstrap-advanced-lesson .form-select,
        html[data-theme="dark"] .bootstrap-advanced-lesson input,
        html[data-theme="dark"] .bootstrap-advanced-lesson textarea,
        html[data-theme="dark"] .bootstrap-advanced-lesson select {
            background-color: #111722;
            border-color: var(--theory-border);
            color: var(--theory-text);
        }

        html[data-theme="dark"] .bootstrap-advanced-lesson .form-control::placeholder,
        html[data-theme="dark"] .bootstrap-advanced-lesson input::placeholder,
        html[data-theme="dark"] .bootstrap-advanced-lesson textarea::placeholder {
            color: #a8b4c5;
        }

        html[data-theme="dark"] .bootstrap-advanced-lesson a:not(.btn):not(.toc-grid a) {
            color: #8abaff;
        }

        /* Preserve the intentionally light portfolio mock-up while keeping its text legible. */
        html[data-theme="dark"] .bootstrap-advanced-lesson .portfolio-preview-hero {
            background: linear-gradient(135deg, #eef4ff, #f8fafc);
            color: #172033;
        }

        html[data-theme="dark"] .bootstrap-advanced-lesson .portfolio-preview-hero h1,
        html[data-theme="dark"] .bootstrap-advanced-lesson .portfolio-preview-hero h2,
        html[data-theme="dark"] .bootstrap-advanced-lesson .portfolio-preview-hero h3,
        html[data-theme="dark"] .bootstrap-advanced-lesson .portfolio-preview-hero p {
            color: #172033;
        }
    </style>

</body>

</html>