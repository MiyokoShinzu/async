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
                    <h2>Introduction to Bootstrap Components</h2>
                    <p>Learn how to use Bootstrap's ready-made interface components to build common parts of a website. Practice buttons, alerts, cards, badges, navigation bars, dropdowns, modals, and accordions using Visual Studio Code.</p>
                </div>
            </div>

            <button type="button" class="toc-floating-button" id="tocFloatingButton" aria-controls="table-of-contents" aria-expanded="false"><i class="bi bi-list-ul"></i><span>Contents</span></button>
            <div class="theory-card toc-floating-panel" id="table-of-contents" aria-hidden="true">
                <div class="theory-header">
                    <div>
                        <h4>Lecture Contents</h4>
                        <p>Navigate through this lesson.</p>
                    </div><button type="button" class="toc-minimize-button" id="tocMinimizeButton" aria-label="Minimize table of contents"><i class="bi bi-chevron-left"></i></button>
                </div>
                <div class="theory-body">
                    <div class="toc-grid">
                        <a href="#introduction"><span>01</span><strong>Introduction</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#components"><span>02</span><strong>What Are Components?</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#buttons"><span>03</span><strong>Buttons</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#alerts"><span>04</span><strong>Alerts</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#cards"><span>05</span><strong>Cards</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#badges"><span>06</span><strong>Badges and Progress</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#navbar"><span>07</span><strong>Navigation Bars</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#dropdowns"><span>08</span><strong>Dropdowns</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#modals"><span>09</span><strong>Modals</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#accordion"><span>10</span><strong>Accordion</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#first-project"><span>11</span><strong>Start Coding in VS Code</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#practice"><span>12</span><strong>Guided Practice</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#summary"><span>13</span><strong>Summary</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#review-questions"><span>14</span><strong>Review Questions</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#references"><span>15</span><strong>References</strong><i class="bi bi-arrow-up-right"></i></a>
                    </div>
                </div>
            </div>

            <section class="theory-card" id="introduction">
                <div class="theory-header">
                    <div>
                        <h4>1. Introduction</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-window"></i> LECTURE 04</div>
                </div>
                <div class="theory-body">
                    <p>In the previous lesson, you learned how Bootstrap utility classes can change the appearance of HTML elements. You used classes for colors, spacing, typography, borders, and alignment.</p>
                    <p>In this lesson, you will move one step further by using <strong>Bootstrap components</strong>. Components are pre-designed interface elements that help developers build common website features without creating every element from the beginning.</p>
                    <p>For example, instead of manually designing a button, you can use Bootstrap's button classes. You can also create information cards, warning messages, navigation bars, dropdown menus, and dialog boxes using Bootstrap's component patterns.</p>
                    <div class="concept-box"><strong>Lesson focus</strong><span>Understand the purpose and structure of Bootstrap components, identify the classes and attributes they use, and create a simple web page that combines several components.</span></div>
                </div>
            </section>

            <section class="theory-card" id="components">
                <div class="theory-header">
                    <div>
                        <h4>2. What Are Bootstrap Components?</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-puzzle"></i> COMPONENT BASICS</div>
                </div>
                <div class="theory-body">
                    <p>A <strong>Bootstrap component</strong> is a reusable interface pattern with predefined HTML structure, CSS classes, and, when needed, JavaScript behavior. Components help keep the appearance and interaction of a website consistent.</p>
                    <p>Some components are primarily styled with CSS, such as buttons, cards, alerts, and badges. Other components also use JavaScript to respond to user actions, such as dropdowns, modals, and accordions.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Visual overview: Common Bootstrap components</strong><span>COMPONENT GALLERY</span></div>
                        </div>
                        <div class="component-gallery">
                            <div><button class="btn btn-primary btn-sm">Button</button><small>Action</small></div>
                            <div>
                                <div class="alert alert-success py-2 px-3 mb-0">Saved successfully</div><small>Alert</small>
                            </div>
                            <div class="card component-mini-card">
                                <div class="card-body p-2"><strong>Profile</strong><small class="d-block text-muted">Card</small></div>
                            </div>
                            <div><span class="badge text-bg-warning">Pending</span><small>Badge</small></div>
                            <div class="component-nav-mini"><span>My Website</span><span>Home&nbsp;&nbsp; About</span></div>
                            <div><span class="badge text-bg-primary">Menu ▾</span><small>Dropdown trigger</small></div>
                        </div>
                        <p class="topic-demo-note">Each example is a familiar interface element. Bootstrap provides a recommended structure and class names for each component.</p>
                    </div>
                    <h5>How does a component work?</h5>
                    <ol class="numbered-list">
                        <li><strong>HTML structure:</strong> Write the appropriate HTML elements.</li>
                        <li><strong>Bootstrap classes:</strong> Add the component's required class names.</li>
                        <li><strong>Component options:</strong> Add contextual classes or attributes to customize its appearance and behavior.</li>
                        <li><strong>JavaScript, when required:</strong> Load Bootstrap's JavaScript bundle for interactive components.</li>
                    </ol>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Example: A basic Bootstrap button</strong><span>HTML</span></div>
                        <pre><code>&lt;button type="button" class="btn btn-primary"&gt;
    Click Me
&lt;/button&gt;</code></pre>
                    </div>
                    <p>The <code>btn</code> class establishes the button component's base styling. The <code>btn-primary</code> class applies the primary button appearance.</p>
                    <div class="concept-box"><strong>Remember</strong><span>Bootstrap components are not separate applications. They are HTML elements styled and, in some cases, activated by Bootstrap CSS and JavaScript.</span></div>
                </div>
            </section>

            <section class="theory-card" id="buttons">
                <div class="theory-header">
                    <div>
                        <h4>3. Bootstrap Buttons</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-hand-index"></i> BUTTON COMPONENT</div>
                </div>
                <div class="theory-body">
                    <p>Buttons allow users to perform actions such as submitting a form, saving information, opening a dialog, or navigating to another part of an application. Bootstrap provides button classes that give buttons a consistent appearance.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Visual example: Bootstrap button styles</strong><span>BUTTON VARIANTS</span></div>
                        </div>
                        <div class="component-button-row">
                            <button class="btn btn-primary">Primary</button><button class="btn btn-secondary">Secondary</button>
                            <button class="btn btn-success">Success</button><button class="btn btn-danger">Delete</button>
                            <button class="btn btn-warning">Warning</button><button class="btn btn-outline-primary">Outline</button>
                        </div>
                        <p class="topic-demo-note">These buttons demonstrate Bootstrap's contextual button variants. The labels and colors should communicate the purpose of each action.</p>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Creating different buttons</strong><span>HTML</span></div>
                        <pre><code>&lt;button class="btn btn-primary"&gt;Save&lt;/button&gt;
&lt;button class="btn btn-success"&gt;Submit&lt;/button&gt;
&lt;button class="btn btn-danger"&gt;Delete&lt;/button&gt;
&lt;button class="btn btn-outline-secondary"&gt;Cancel&lt;/button&gt;</code></pre>
                    </div>
                    <h5>Button sizes</h5>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Visual example: Button sizes</strong><span>SMALL, DEFAULT, LARGE</span></div>
                        </div>
                        <div class="component-button-row align-items-center">
                            <button class="btn btn-primary btn-sm">Small button</button>
                            <button class="btn btn-primary">Default button</button>
                            <button class="btn btn-primary btn-lg">Large button</button>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Button size classes</strong><span>HTML</span></div>
                        <pre><code>&lt;button class="btn btn-primary btn-sm"&gt;Small&lt;/button&gt;
&lt;button class="btn btn-primary"&gt;Default&lt;/button&gt;
&lt;button class="btn btn-primary btn-lg"&gt;Large&lt;/button&gt;</code></pre>
                    </div>
                    <p>Use a meaningful button label. For example, use <strong>Save Changes</strong> instead of a vague label such as <strong>Click Here</strong>.</p>
                </div>
            </section>

            <section class="theory-card" id="alerts">
                <div class="theory-header">
                    <div>
                        <h4>4. Bootstrap Alerts</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-info-circle"></i> ALERT COMPONENT</div>
                </div>
                <div class="theory-body">
                    <p>Alerts display important feedback or information to users. They can communicate success, warnings, errors, or general information. Bootstrap uses the <code>alert</code> base class with contextual classes such as <code>alert-success</code> and <code>alert-danger</code>.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Visual example: Alert messages</strong><span>FEEDBACK STATES</span></div>
                        </div>
                        <div class="alert alert-primary" role="alert"><strong>Information:</strong> Your profile is ready to review.</div>
                        <div class="alert alert-success" role="alert"><strong>Success:</strong> Your changes have been saved.</div>
                        <div class="alert alert-warning" role="alert"><strong>Warning:</strong> Some required fields are incomplete.</div>
                        <div class="alert alert-danger mb-0" role="alert"><strong>Error:</strong> The submitted information could not be processed.</div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Creating an alert</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="alert alert-success" role="alert"&gt;
    Your changes have been saved.
&lt;/div&gt;</code></pre>
                    </div>
                    <p>The <code>role="alert"</code> attribute helps assistive technologies identify important feedback. Alerts should be clear and relevant; do not rely on color alone to communicate meaning.</p>
                </div>
            </section>

            <section class="theory-card" id="cards">
                <div class="theory-header">
                    <div>
                        <h4>5. Bootstrap Cards</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-card-text"></i> CARD COMPONENT</div>
                </div>
                <div class="theory-body">
                    <p>A card is a flexible content container. It can group related information such as a profile, product, course, announcement, or dashboard summary. A typical Bootstrap card uses <code>card</code>, <code>card-body</code>, and optional elements such as <code>card-title</code>, <code>card-text</code>, and <code>card-footer</code>.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Visual example: A course information card</strong><span>CARD PREVIEW</span></div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <span class="badge text-bg-primary mb-2">COURSE</span>
                                        <h5 class="card-title">Introduction to Programming</h5>
                                        <p class="card-text">Learn the fundamentals of programming, problem-solving, and writing basic programs.</p>
                                        <a href="#first-project" class="btn btn-primary btn-sm">View lesson</a>
                                    </div>
                                    <div class="card-footer text-muted small">Learning resource</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <span class="badge text-bg-success mb-2">LABORATORY</span>
                                        <h5 class="card-title">Embedded Systems</h5>
                                        <p class="card-text">Explore microcontrollers, electronic components, and practical circuit activities.</p>
                                        <button type="button" class="btn btn-outline-primary btn-sm">View activity</button>
                                    </div>
                                    <div class="card-footer text-muted small">Laboratory resource</div>
                                </div>
                            </div>
                        </div>
                        <p class="topic-demo-note">Cards can be placed inside Bootstrap grid columns to organize multiple items into rows and columns.</p>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Basic card structure</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="card"&gt;
    &lt;div class="card-body"&gt;
        &lt;h5 class="card-title"&gt;Course Title&lt;/h5&gt;
        &lt;p class="card-text"&gt;
            A short course description.
        &lt;/p&gt;
        &lt;a href="#" class="btn btn-primary"&gt;
            View Course
        &lt;/a&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
                    </div>
                    <p>Cards are useful when several pieces of content need a consistent visual structure. Keep the content concise and group related information together.</p>
                </div>
            </section>

            <section class="theory-card" id="badges">
                <div class="theory-header">
                    <div>
                        <h4>6. Badges and Progress Bars</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-bookmark-check"></i> STATUS COMPONENTS</div>
                </div>
                <div class="theory-body">
                    <p><strong>Badges</strong> are small labels used to display counts, categories, or status information. <strong>Progress bars</strong> visually represent the completion of a task or process.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Visual example: Status badges</strong><span>BADGE VARIANTS</span></div>
                        </div>
                        <div class="component-button-row">
                            <span class="badge text-bg-primary">New</span><span class="badge text-bg-success">Completed</span>
                            <span class="badge text-bg-warning">Pending</span><span class="badge text-bg-danger">Overdue</span>
                            <span class="badge rounded-pill text-bg-secondary">Archived</span>
                        </div>
                        <hr>
                        <div class="topic-demo-heading">
                            <div><strong>Visual example: Progress bar</strong><span>COMPLETION INDICATOR</span></div>
                        </div>
                        <div class="d-flex justify-content-between mb-1"><small>Laboratory activity</small><small>75%</small></div>
                        <div class="progress" role="progressbar" aria-label="Laboratory activity completion" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width:75%">75%</div>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Badge and progress bar markup</strong><span>HTML</span></div>
                        <pre><code>&lt;span class="badge text-bg-success"&gt;
    Completed
&lt;/span&gt;

&lt;div class="progress" role="progressbar"
     aria-valuenow="60" aria-valuemin="0"
     aria-valuemax="100"&gt;
    &lt;div class="progress-bar" style="width:60%"&gt;
        60%
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
                    </div>
                    <p>For progress bars, update the width and accessible value attributes so they represent the same completion percentage.</p>
                </div>
            </section>

            <section class="theory-card" id="navbar">
                <div class="theory-header">
                    <div>
                        <h4>7. Bootstrap Navigation Bars</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-menu-button-wide"></i> NAVBAR COMPONENT</div>
                </div>
                <div class="theory-body">
                    <p>A navigation bar, commonly called a <strong>navbar</strong>, provides links to important pages or sections of a website. It often contains a brand name, navigation links, and sometimes buttons or other controls.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Visual example: Website navigation bar</strong><span>NAVBAR PREVIEW</span></div>
                        </div>
                        <nav class="navbar navbar-expand component-navbar-preview rounded">
                            <div class="container-fluid">
                                <a class="navbar-brand fw-bold" href="#navbar">TechLearn</a>
                                <div class="d-flex flex-wrap gap-3">
                                    <a class="nav-link active" href="#introduction">Home</a>
                                    <a class="nav-link" href="#cards">Courses</a>
                                    <a class="nav-link" href="#practice">Activities</a>
                                </div>
                            </div>
                        </nav>
                        <p class="topic-demo-note">This simplified navigation bar demonstrates a brand and navigation links. A production navbar can also include a responsive collapse menu.</p>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Basic navbar structure</strong><span>HTML</span></div>
                        <pre><code>&lt;nav class="navbar navbar-expand-lg navbar-dark bg-dark"&gt;
    &lt;div class="container"&gt;
        &lt;a class="navbar-brand" href="#"&gt;My Website&lt;/a&gt;
        &lt;div class="navbar-nav"&gt;
            &lt;a class="nav-link active" href="#"&gt;Home&lt;/a&gt;
            &lt;a class="nav-link" href="#"&gt;About&lt;/a&gt;
            &lt;a class="nav-link" href="#"&gt;Contact&lt;/a&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/nav&gt;</code></pre>
                    </div>
                    <p>Navbar examples can become more responsive with the collapse component and the appropriate Bootstrap JavaScript. The responsive behavior will be studied further when you reach responsive web design.</p>
                </div>
            </section>

            <section class="theory-card" id="dropdowns">
                <div class="theory-header">
                    <div>
                        <h4>8. Bootstrap Dropdowns</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-caret-down-square"></i> DROPDOWN COMPONENT</div>
                </div>
                <div class="theory-body">
                    <p>A dropdown displays a list of actions or links when the user activates a trigger. It is useful when a menu contains several related options that do not need to remain visible all the time.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Visual example: Dropdown menu</strong><span>INTERACTIVE PREVIEW</span></div>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Account options</button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#dropdowns">View profile</a></li>
                                <li><a class="dropdown-item" href="#dropdowns">Account settings</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="#dropdowns">Sign out</a></li>
                            </ul>
                        </div>
                        <p class="topic-demo-note">Select the Account options button to open the menu. This component requires Bootstrap's JavaScript functionality.</p>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Dropdown structure</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="dropdown"&gt;
    &lt;button class="btn btn-primary dropdown-toggle"
            type="button" data-bs-toggle="dropdown"&gt;
        Account options
    &lt;/button&gt;

    &lt;ul class="dropdown-menu"&gt;
        &lt;li&gt;&lt;a class="dropdown-item" href="#"&gt;
            View profile
        &lt;/a&gt;&lt;/li&gt;
        &lt;li&gt;&lt;a class="dropdown-item" href="#"&gt;
            Settings
        &lt;/a&gt;&lt;/li&gt;
    &lt;/ul&gt;
&lt;/div&gt;</code></pre>
                    </div>
                    <p>The <code>data-bs-toggle="dropdown"</code> attribute tells Bootstrap which interactive component should be activated by the trigger.</p>
                </div>
            </section>

            <section class="theory-card" id="modals">
                <div class="theory-header">
                    <div>
                        <h4>9. Bootstrap Modals</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-window-stack"></i> MODAL COMPONENT</div>
                </div>
                <div class="theory-body">
                    <p>A modal is a dialog window displayed above the current page. It is commonly used for confirmation messages, short forms, or additional information that requires the user's attention.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Visual example: Open a modal dialog</strong><span>INTERACTIVE PREVIEW</span></div>
                        </div>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#lessonSampleModal">Open sample modal</button>
                        <div class="modal fade" id="lessonSampleModal" tabindex="-1" aria-labelledby="lessonSampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="lessonSampleModalLabel">Confirm submission</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">Are you sure you want to submit your activity?</div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Confirm</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="topic-demo-note">Click the button to open the dialog. Use Cancel, Confirm, or the close icon to dismiss it.</p>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Modal trigger and basic structure</strong><span>HTML</span></div>
                        <pre><code>&lt;button class="btn btn-primary"
        data-bs-toggle="modal"
        data-bs-target="#confirmModal"&gt;
    Open Modal
&lt;/button&gt;

&lt;div class="modal fade" id="confirmModal" tabindex="-1"&gt;
    &lt;div class="modal-dialog"&gt;
        &lt;div class="modal-content"&gt;
            &lt;div class="modal-header"&gt;
                &lt;h5 class="modal-title"&gt;Confirmation&lt;/h5&gt;
                &lt;button type="button" class="btn-close"
                        data-bs-dismiss="modal"&gt;&lt;/button&gt;
            &lt;/div&gt;
            &lt;div class="modal-body"&gt;
                Continue with this action?
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
                    </div>
                    <p>The button's <code>data-bs-target</code> value must match the modal's <code>id</code>. The <code>data-bs-dismiss="modal"</code> attribute closes the modal.</p>
                </div>
            </section>

            <section class="theory-card" id="accordion">
                <div class="theory-header">
                    <div>
                        <h4>10. Bootstrap Accordion</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-list-nested"></i> ACCORDION COMPONENT</div>
                </div>
                <div class="theory-body">
                    <p>An accordion organizes content into collapsible sections. Users can open a section to read its content and close it when it is no longer needed. Accordions are often used for frequently asked questions, instructions, and grouped information.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Visual example: Expandable information</strong><span>INTERACTIVE PREVIEW</span></div>
                        </div>
                        <div class="accordion" id="lessonSampleAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#lessonAccOne" aria-expanded="true" aria-controls="lessonAccOne">What is Bootstrap?</button></h2>
                                <div id="lessonAccOne" class="accordion-collapse collapse show" data-bs-parent="#lessonSampleAccordion">
                                    <div class="accordion-body">Bootstrap is a front-end toolkit that provides CSS and JavaScript tools for building web interfaces.</div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#lessonAccTwo" aria-expanded="false" aria-controls="lessonAccTwo">What is a component?</button></h2>
                                <div id="lessonAccTwo" class="accordion-collapse collapse" data-bs-parent="#lessonSampleAccordion">
                                    <div class="accordion-body">A component is a reusable interface pattern, such as a card, alert, button, or modal.</div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#lessonAccThree" aria-expanded="false" aria-controls="lessonAccThree">Why use components?</button></h2>
                                <div id="lessonAccThree" class="accordion-collapse collapse" data-bs-parent="#lessonSampleAccordion">
                                    <div class="accordion-body">Components save development time and help keep interface elements consistent.</div>
                                </div>
                            </div>
                        </div>
                        <p class="topic-demo-note">Select each question to expand or collapse its answer. This behavior is powered by Bootstrap JavaScript.</p>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Basic accordion structure</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="accordion" id="courseAccordion"&gt;
    &lt;div class="accordion-item"&gt;
        &lt;h2 class="accordion-header"&gt;
            &lt;button class="accordion-button"
                    data-bs-toggle="collapse"
                    data-bs-target="#lessonOne"&gt;
                Lesson One
            &lt;/button&gt;
        &lt;/h2&gt;
        &lt;div id="lessonOne"
             class="accordion-collapse collapse show"
             data-bs-parent="#courseAccordion"&gt;
            &lt;div class="accordion-body"&gt;
                Lesson content goes here.
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
                    </div>
                    <p>Accordion triggers and content panels are connected using matching IDs and <code>data-bs-target</code> attributes.</p>
                </div>
            </section>

            <section class="theory-card" id="first-project">
                <div class="theory-header">
                    <div>
                        <h4>11. Start Coding in Visual Studio Code</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-code-square"></i> HANDS-ON</div>
                </div>
                <div class="theory-body">
                    <p>You will now create a simple course information page using the Bootstrap components discussed in this lesson. Use the same project folder from the previous activity, or create a new folder for this exercise.</p>
                    <h5>Step 1. Create the project file</h5>
                    <ol class="numbered-list">
                        <li>Open <strong>Visual Studio Code</strong>.</li>
                        <li>Open your Bootstrap project folder.</li>
                        <li>Create a new file named <code>components.html</code>.</li>
                        <li>Enter the HTML structure and Bootstrap CDN links shown below.</li>
                    </ol>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>HTML starter template with Bootstrap CDN</strong><span>HTML</span></div>
                        <pre><code>&lt;!DOCTYPE html&gt;
&lt;html lang="en"&gt;
&lt;head&gt;
    &lt;meta charset="UTF-8"&gt;
    &lt;meta name="viewport"
          content="width=device-width, initial-scale=1.0"&gt;
    &lt;title&gt;Bootstrap Components&lt;/title&gt;

    &lt;link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
          rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous"&gt;
&lt;/head&gt;
&lt;body&gt;

    &lt;!-- Add your Bootstrap components here --&gt;

    &lt;script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"&gt;&lt;/script&gt;
&lt;/body&gt;
&lt;/html&gt;</code></pre>
                    </div>
                    <p>The CSS link loads Bootstrap's styles. The JavaScript bundle includes the JavaScript functionality and Popper needed by components such as dropdowns. If your previous project already has these files connected, do not add duplicate links.</p>
                    <h5>Step 2. Add a page heading and alert</h5>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Page heading and alert</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="container my-4"&gt;
    &lt;h1 class="mb-3"&gt;My Learning Dashboard&lt;/h1&gt;

    &lt;div class="alert alert-info" role="alert"&gt;
        Welcome! Explore the available courses below.
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
                    </div>
                    <h5>Step 3. Add a course card and button</h5>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Course card</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="container mb-4"&gt;
    &lt;div class="card" style="max-width: 420px;"&gt;
        &lt;div class="card-body"&gt;
            &lt;span class="badge text-bg-primary mb-2"&gt;
                AVAILABLE
            &lt;/span&gt;
            &lt;h5 class="card-title"&gt;Web Development&lt;/h5&gt;
            &lt;p class="card-text"&gt;
                Learn how to create and style web pages.
            &lt;/p&gt;
            &lt;button class="btn btn-primary" type="button"&gt;
                View Course
            &lt;/button&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>
                    </div>
                    <h5>Step 4. Run the page</h5>
                    <ol class="numbered-list">
                        <li>Save <code>components.html</code>.</li>
                        <li>Open the file in your browser or use the Live Server extension in Visual Studio Code.</li>
                        <li>Check that the alert, card, badge, and button appear with Bootstrap styling.</li>
                        <li>Modify the component text and try a different contextual class, such as <code>btn-success</code> or <code>alert-warning</code>.</li>
                    </ol>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Expected page appearance</strong><span>COMBINED COMPONENTS</span></div>
                        </div>
                        <div class="border rounded-3 p-3 bg-body">
                            <h3 class="mb-3">My Learning Dashboard</h3>
                            <div class="alert alert-info" role="alert">Welcome! Explore the available courses below.</div>
                            <div class="card" style="max-width:420px">
                                <div class="card-body">
                                    <span class="badge text-bg-primary mb-2">AVAILABLE</span>
                                    <h5 class="card-title">Web Development</h5>
                                    <p class="card-text">Learn how to create and style web pages.</p>
                                    <button class="btn btn-primary" type="button">View Course</button>
                                </div>
                            </div>
                        </div>
                        <p class="topic-demo-note">Your page should contain a heading, an alert message, and a course card with a badge and button.</p>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="practice">
                <div class="theory-header">
                    <div>
                        <h4>12. Guided Practice</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-pencil-square"></i> APPLY YOUR LEARNING</div>
                </div>
                <div class="theory-body">
                    <p>Extend your <code>components.html</code> page. Add the following features and test them in your browser.</p>
                    <ol class="numbered-list">
                        <li>Add three buttons: Primary, Success, and Danger.</li>
                        <li>Create an alert that informs users that a new course is available.</li>
                        <li>Create two course cards with different titles and descriptions.</li>
                        <li>Add a badge to each card to show its status.</li>
                        <li>Create a dropdown menu containing at least three options.</li>
                        <li>Create a modal that asks the user to confirm an action.</li>
                        <li>Add an accordion with two questions and their answers.</li>
                    </ol>
                    <div class="concept-box"><strong>Submission reminder</strong><span>Save your HTML file and capture a screenshot of the completed page in your browser. Make sure the screenshot shows the components you created.</span></div>
                </div>
            </section>

            <section class="theory-card" id="summary">
                <div class="theory-header">
                    <div>
                        <h4>13. Lesson Summary</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-journal-check"></i> KEY TAKEAWAYS</div>
                </div>
                <div class="theory-body">
                    <p>Bootstrap components provide reusable patterns for common website interface elements. By combining the correct HTML structure with Bootstrap classes, you can build consistent interface features more efficiently.</p>
                    <div class="key-point-grid">
                        <div><strong>Buttons</strong><span>Provide controls for user actions.</span></div>
                        <div><strong>Alerts</strong><span>Display feedback and important messages.</span></div>
                        <div><strong>Cards</strong><span>Group related content in a structured container.</span></div>
                        <div><strong>Badges</strong><span>Show labels, categories, or status.</span></div>
                        <div><strong>Navbar</strong><span>Organizes navigation links.</span></div>
                        <div><strong>Dropdowns</strong><span>Reveal a list of related options.</span></div>
                        <div><strong>Modals</strong><span>Display dialog content above the page.</span></div>
                        <div><strong>Accordion</strong><span>Expands and collapses grouped content.</span></div>
                    </div>
                    <div class="concept-box"><strong>Connection to the next lesson</strong><span>You have now practiced Bootstrap classes and components. In the next lesson, you will learn how to organize components using the Bootstrap Grid System before studying responsive web design.</span></div>
                </div>
            </section>

            <section class="theory-card" id="review-questions">
                <div class="theory-header">
                    <div>
                        <h4>14. Review Questions and Answers</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-patch-question"></i> SELF-ASSESSMENT</div>
                </div>
                <div class="theory-body">
                    <p>Answer each question before selecting <strong>View answer</strong>.</p>
                    <div class="review-question-list">
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>1. What is a Bootstrap component?</strong></div>
                            <div class="review-answer" hidden>A reusable interface pattern built with HTML structure, Bootstrap classes, and sometimes JavaScript behavior.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>2. What is the purpose of the <code>btn</code> class?</strong></div>
                            <div class="review-answer" hidden>It provides the base styling for a Bootstrap button. Contextual classes such as btn-primary or btn-success change its appearance.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>3. When would you use an alert?</strong></div>
                            <div class="review-answer" hidden>To communicate feedback or important information, such as success, warning, error, or general information.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>4. What is the purpose of a Bootstrap card?</strong></div>
                            <div class="review-answer" hidden>To group related content such as a title, description, image, badge, or action button into a structured container.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>5. What is a badge commonly used for?</strong></div>
                            <div class="review-answer" hidden>To display a short label, category, count, or status such as New, Completed, or Pending.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>6. What does a navbar provide?</strong></div>
                            <div class="review-answer" hidden>A navigation area containing links to important pages or sections of a website.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>7. What does <code>data-bs-toggle="dropdown"</code> do?</strong></div>
                            <div class="review-answer" hidden>It identifies the element as a trigger for Bootstrap's dropdown behavior.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>8. What is a modal?</strong></div>
                            <div class="review-answer" hidden>A dialog window that appears above the current page to display information or request an action.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>9. Why do dropdowns, modals, and accordions need Bootstrap JavaScript?</strong></div>
                            <div class="review-answer" hidden>They need JavaScript to handle interactions such as opening, closing, expanding, and collapsing their content.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>10. What is the difference between a utility class and a component?</strong></div>
                            <div class="review-answer" hidden>A utility class applies a specific style or layout rule, while a component is a larger reusable interface pattern made from HTML structure and Bootstrap classes, sometimes with JavaScript behavior.</div>
                        </article>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="references">
                <div class="theory-header">
                    <div>
                        <h4>15. References</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-book"></i> LEARNING RESOURCES</div>
                </div>
                <div class="theory-body">
                    <ol class="numbered-list">
                        <li><strong>Bootstrap Team.</strong> <em>Bootstrap v5.3 Documentation – Buttons.</em> <a href="https://getbootstrap.com/docs/5.3/components/buttons/" target="_blank" rel="noopener">Official documentation</a></li>
                        <li><strong>Bootstrap Team.</strong> <em>Bootstrap v5.3 Documentation – Alerts.</em> <a href="https://getbootstrap.com/docs/5.3/components/alerts/" target="_blank" rel="noopener">Official documentation</a></li>
                        <li><strong>Bootstrap Team.</strong> <em>Bootstrap v5.3 Documentation – Cards.</em> <a href="https://getbootstrap.com/docs/5.3/components/card/" target="_blank" rel="noopener">Official documentation</a></li>
                        <li><strong>Bootstrap Team.</strong> <em>Bootstrap v5.3 Documentation – Badges and Progress.</em> <a href="https://getbootstrap.com/docs/5.3/components/badge/" target="_blank" rel="noopener">Badges</a> and <a href="https://getbootstrap.com/docs/5.3/components/progress/" target="_blank" rel="noopener">Progress bars</a></li>
                        <li><strong>Bootstrap Team.</strong> <em>Bootstrap v5.3 Documentation – Navbar.</em> <a href="https://getbootstrap.com/docs/5.3/components/navbar/" target="_blank" rel="noopener">Official documentation</a></li>
                        <li><strong>Bootstrap Team.</strong> <em>Bootstrap v5.3 Documentation – Dropdowns, Modals, and Accordion.</em> <a href="https://getbootstrap.com/docs/5.3/components/dropdowns/" target="_blank" rel="noopener">Dropdowns</a>, <a href="https://getbootstrap.com/docs/5.3/components/modal/" target="_blank" rel="noopener">Modals</a>, and <a href="https://getbootstrap.com/docs/5.3/components/accordion/" target="_blank" rel="noopener">Accordion</a></li>
                    </ol>
                    <p><strong>Version note:</strong> The examples follow Bootstrap 5.3 conventions. Always check the official documentation for current component options and usage.</p>
                </div>
            </section>

            <footer class="async-lab-footer">
                <p><strong>Introduction to Bootstrap Components</strong></p>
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