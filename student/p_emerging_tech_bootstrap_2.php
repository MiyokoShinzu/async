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
                    <h2>Bootstrap Classes and Utility Classes</h2>
                    <p>Learn how Bootstrap class names control the appearance and layout of HTML elements. Practice using colors, typography, spacing, backgrounds, borders, sizing, and display utilities in Visual Studio Code.</p>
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
                        <a href="#class-basics"><span>02</span><strong>Understanding Classes</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#class-combination"><span>03</span><strong>Combining Classes</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#colors"><span>04</span><strong>Colors and Backgrounds</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#typography"><span>05</span><strong>Typography</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#spacing"><span>06</span><strong>Spacing Utilities</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#borders"><span>07</span><strong>Borders and Shadows</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#sizing-display"><span>08</span><strong>Sizing and Display</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#custom-css"><span>09</span><strong>Bootstrap and Custom CSS</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#first-exercise"><span>10</span><strong>Start Coding in VS Code</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#practice"><span>11</span><strong>Guided Practice</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#summary"><span>12</span><strong>Summary and Review</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#references"><span>13</span><strong>References</strong><i class="bi bi-arrow-up-right"></i></a>
                    </div>
                </div>
            </div>

            <section class="theory-card" id="introduction">
                <div class="theory-header">
                    <div>
                        <h4>1. Introduction</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-palette"></i> LECTURE 03</div>
                </div>
                <div class="theory-body">
                    <p>In the previous lesson, you created an HTML page and connected Bootstrap to it. You learned that Bootstrap provides ready-made styles that can be applied by adding class names to HTML elements. In this lesson, we will work more closely with those class names.</p>
                    <p>A Bootstrap class is a predefined name that applies a particular style or behavior to an element. For example, <code>text-primary</code> changes text to the primary theme color, <code>p-3</code> adds padding, and <code>rounded</code> gives an element rounded corners.</p>
                    <p>These classes are useful because they allow you to make common design changes directly in HTML without writing a separate CSS rule for every small adjustment.</p>
                    <div class="concept-box"><strong>Lesson focus</strong><span>You will learn to read, combine, and apply Bootstrap classes. By the end of the lesson, you should be able to style a simple information card using Bootstrap utilities without writing custom CSS for every design property.</span></div>
                    <div class="emerging-visual bootstrap-flow-visual">
                        <div class="visual-title"><strong>How a Bootstrap utility changes an element</strong><span>CLASS → STYLE</span></div>
                        <div class="bootstrap-flow">
                            <div><b>HTML element</b><small>&lt;p&gt;Hello&lt;/p&gt;</small></div><i>+</i>
                            <div><b>Class name</b><small>text-primary</small></div><i>→</i>
                            <div class="flow-result"><b>Styled element</b><small>Blue text</small></div>
                        </div>
                        <p class="visual-caption">The class name connects the HTML element to a CSS rule already provided by Bootstrap.</p>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="class-basics">
                <div class="theory-header">
                    <div>
                        <h4>2. Understanding Bootstrap Classes</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-code-slash"></i> CLASS BASICS</div>
                </div>
                <div class="theory-body">
                    <p>In HTML, classes are added through the <code>class</code> attribute. Bootstrap recognizes its predefined class names when the Bootstrap CSS file is loaded by the browser.</p>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>A class added to an HTML element</strong><span>HTML</span></div>
                        <pre><code>&lt;p class="text-primary"&gt;
    Welcome to my website!
&lt;/p&gt;</code></pre>
                    </div>
                    <p>In this example, <code>p</code> is the HTML paragraph element, <code>class</code> is the HTML attribute, and <code>text-primary</code> is the Bootstrap class. The browser displays the paragraph using the primary text color defined by Bootstrap.</p>
                    <div class="section-label">2.1 Class names are specific</div>
                    <p>Bootstrap class names must be typed correctly. A misspelled class name will not apply the expected Bootstrap style. For example, <code>text-primary</code> is a valid class, while <code>text-blue</code> is not a default Bootstrap 5.3 utility class.</p>
                    <div class="section-label">2.2 One element can have multiple classes</div>
                    <p>Separate class names with spaces. Each class can contribute a different style to the same HTML element.</p>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Applying multiple classes</strong><span>HTML</span></div>
                        <pre><code>&lt;p class="text-primary text-center fw-bold p-3"&gt;
    Bootstrap makes styling easier.
&lt;/p&gt;</code></pre>
                    </div>
                    <p>This paragraph uses four classes: <code>text-primary</code> for text color, <code>text-center</code> for alignment, <code>fw-bold</code> for font weight, and <code>p-3</code> for padding.</p>
                    <div class="result-box"><strong>Important</strong><span>Class names are separated by spaces, not commas. The order of class names in the HTML attribute does not normally determine which CSS rule wins; CSS specificity and stylesheet order determine the final style.</span></div>
                </div>

                <div class="topic-demo">
                    <div class="topic-demo-heading">
                        <div><strong>Visual example: One class, one effect</strong><span>CLASS BASICS</span></div>
                    </div>
                    <div class="topic-demo-grid">
                        <div class="topic-demo-sample"><small>WITHOUT BOOTSTRAP CLASS</small>
                            <div class="demo-plain">Welcome to Bootstrap</div>
                        </div>
                        <div class="topic-demo-sample"><small>WITH <code>text-primary</code></small>
                            <div class="demo-bootstrap text-primary">Welcome to Bootstrap</div>
                        </div>
                    </div>
                    <p class="topic-demo-note">Compare the two examples. The second paragraph receives its text color from the <code>text-primary</code> utility class.</p>
                </div>

            </section>

            <section class="theory-card" id="class-combination">
                <div class="theory-header">
                    <div>
                        <h4>3. Combining Bootstrap Classes</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-layers"></i> CLASS COMBINATION</div>
                </div>
                <div class="theory-body">
                    <p>Bootstrap classes are designed to be combined. One class may control color, another may control spacing, and another may control alignment. Together, they create the appearance you want.</p>
                    <div class="section-label">3.1 Understand the purpose of each class</div>
                    <div class="course-info-table-wrap">
                        <table class="course-info-table">
                            <thead>
                                <tr>
                                    <th>Class</th>
                                    <th>Purpose</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>text-center</code></td>
                                    <td>Centers text horizontally.</td>
                                </tr>
                                <tr>
                                    <td><code>text-primary</code></td>
                                    <td>Applies the primary theme text color.</td>
                                </tr>
                                <tr>
                                    <td><code>fw-bold</code></td>
                                    <td>Sets a bold font weight.</td>
                                </tr>
                                <tr>
                                    <td><code>p-3</code></td>
                                    <td>Adds padding on all four sides.</td>
                                </tr>
                                <tr>
                                    <td><code>mt-3</code></td>
                                    <td>Adds top margin.</td>
                                </tr>
                                <tr>
                                    <td><code>bg-light</code></td>
                                    <td>Applies a light background color.</td>
                                </tr>
                                <tr>
                                    <td><code>rounded</code></td>
                                    <td>Rounds the element's corners.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="section-label">3.2 Build up the style gradually</div>
                    <p>Start with a basic paragraph. Add one class at a time and observe how the browser changes its appearance.</p>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Step 1 – Basic HTML</strong><span>START</span></div>
                        <pre><code>&lt;p&gt;Learning Bootstrap classes&lt;/p&gt;</code></pre>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Step 2 – Change the text color</strong><span>ADD ONE CLASS</span></div>
                        <pre><code>&lt;p class="text-primary"&gt;
    Learning Bootstrap classes
&lt;/p&gt;</code></pre>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Step 3 – Add alignment and spacing</strong><span>COMBINE CLASSES</span></div>
                        <pre><code>&lt;p class="text-primary text-center p-3"&gt;
    Learning Bootstrap classes
&lt;/p&gt;</code></pre>
                    </div>
                    <p>Changing one class at a time helps you identify what each utility does. This is also a useful debugging technique when a page does not look as expected.</p>
                </div>

                <div class="topic-demo">
                    <div class="topic-demo-heading">
                        <div><strong>Visual example: Build the design by combining classes</strong><span>COMBINE UTILITIES</span></div>
                    </div>
                    <div class="topic-demo-grid">
                        <div class="topic-demo-sample"><small>BEFORE</small>
                            <div class="demo-plain">Computer Engineering</div>
                        </div>
                        <div class="topic-demo-sample"><small>AFTER</small>
                            <div class="demo-combined bg-light text-primary text-center fw-bold p-3 rounded">Computer Engineering</div>
                        </div>
                    </div>
                    <p class="topic-demo-note">The second example combines <code>bg-light</code>, <code>text-primary</code>, <code>text-center</code>, <code>fw-bold</code>, <code>p-3</code>, and <code>rounded</code>.</p>
                </div>

            </section>

            <section class="theory-card" id="colors">
                <div class="theory-header">
                    <div>
                        <h4>4. Color and Background Utilities</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-droplet"></i> COLORS</div>
                </div>
                <div class="theory-body">
                    <p>Bootstrap provides theme color classes for text and backgrounds. These colors help communicate meaning and create a consistent visual design.</p>
                    <div class="section-label">4.1 Text color classes</div>
                    <div class="course-info-table-wrap">
                        <table class="course-info-table">
                            <thead>
                                <tr>
                                    <th>Class</th>
                                    <th>Typical use</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>text-primary</code></td>
                                    <td>Primary emphasis or important information.</td>
                                </tr>
                                <tr>
                                    <td><code>text-secondary</code></td>
                                    <td>Secondary information.</td>
                                </tr>
                                <tr>
                                    <td><code>text-success</code></td>
                                    <td>Successful status or confirmation.</td>
                                </tr>
                                <tr>
                                    <td><code>text-danger</code></td>
                                    <td>Error or dangerous action.</td>
                                </tr>
                                <tr>
                                    <td><code>text-warning</code></td>
                                    <td>Warning or caution.</td>
                                </tr>
                                <tr>
                                    <td><code>text-info</code></td>
                                    <td>Informational message.</td>
                                </tr>
                                <tr>
                                    <td><code>text-dark</code></td>
                                    <td>Dark text.</td>
                                </tr>
                                <tr>
                                    <td><code>text-light</code></td>
                                    <td>Light text, usually on a dark background.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Text color examples</strong><span>HTML</span></div>
                        <pre><code>&lt;p class="text-primary"&gt;Primary text&lt;/p&gt;
&lt;p class="text-success"&gt;Operation completed&lt;/p&gt;
&lt;p class="text-danger"&gt;An error occurred&lt;/p&gt;
&lt;p class="text-warning"&gt;Please check your input&lt;/p&gt;</code></pre>
                    </div>
                    <div class="section-label">4.2 Background color classes</div>
                    <p>Use <code>bg-*</code> classes to apply a background color. For example, <code>bg-primary</code> creates a primary-colored background, while <code>bg-light</code> creates a light background.</p>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Background and text color together</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="bg-primary text-white p-3"&gt;
    Important announcement
&lt;/div&gt;

&lt;div class="bg-light text-dark p-3 mt-3"&gt;
    General information
&lt;/div&gt;</code></pre>
                    </div>
                    <div class="result-box"><strong>Design reminder</strong><span>Do not rely on color alone to communicate meaning. Include clear text labels, and make sure text and background colors have sufficient contrast.</span></div>
                </div>

                <div class="topic-demo">
                    <div class="topic-demo-heading">
                        <div><strong>Visual example: Bootstrap theme colors</strong><span>TEXT + BACKGROUND</span></div>
                    </div>
                    <div class="topic-color-grid">
                        <div class="text-primary">Primary text</div>
                        <div class="text-success">Success text</div>
                        <div class="text-danger">Danger text</div>
                        <div class="text-warning">Warning text</div>
                        <div class="bg-primary text-white p-3 rounded">Primary background</div>
                        <div class="bg-success text-white p-3 rounded">Success background</div>
                        <div class="bg-danger text-white p-3 rounded">Danger background</div>
                        <div class="bg-light text-dark p-3 rounded border">Light background</div>
                    </div>
                    <p class="topic-demo-note">These are actual Bootstrap utilities applied to the preview elements. Notice how the <code>text-*</code> and <code>bg-*</code> prefixes affect different properties.</p>
                </div>

            </section>

            <section class="theory-card" id="typography">
                <div class="theory-header">
                    <div>
                        <h4>5. Typography Utilities</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-fonts"></i> TEXT FORMATTING</div>
                </div>
                <div class="theory-body">
                    <p>Typography refers to the way text is presented. Bootstrap includes utilities for text alignment, font weight, font style, text transformation, and font size.</p>
                    <div class="section-label">5.1 Text alignment</div>
                    <ul class="numbered-list">
                        <li><code>text-start</code> – aligns text to the start.</li>
                        <li><code>text-center</code> – centers text.</li>
                        <li><code>text-end</code> – aligns text to the end.</li>
                    </ul>
                    <div class="section-label">5.2 Font weight and style</div>
                    <div class="course-info-table-wrap">
                        <table class="course-info-table">
                            <thead>
                                <tr>
                                    <th>Class</th>
                                    <th>Effect</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>fw-bold</code></td>
                                    <td>Bold text.</td>
                                </tr>
                                <tr>
                                    <td><code>fw-semibold</code></td>
                                    <td>Semi-bold text.</td>
                                </tr>
                                <tr>
                                    <td><code>fw-normal</code></td>
                                    <td>Normal font weight.</td>
                                </tr>
                                <tr>
                                    <td><code>fw-light</code></td>
                                    <td>Light font weight.</td>
                                </tr>
                                <tr>
                                    <td><code>fst-italic</code></td>
                                    <td>Italic text.</td>
                                </tr>
                                <tr>
                                    <td><code>fst-normal</code></td>
                                    <td>Normal font style.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="section-label">5.3 Font size and text transformation</div>
                    <p>Bootstrap provides font-size utilities from <code>fs-1</code> through <code>fs-6</code>. The smaller number represents a larger font size. Text transformation utilities include <code>text-uppercase</code>, <code>text-lowercase</code>, and <code>text-capitalize</code>.</p>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Typography examples</strong><span>HTML</span></div>
                        <pre><code>&lt;h2 class="fw-bold text-center"&gt;Student Profile&lt;/h2&gt;
&lt;p class="fs-5 text-secondary"&gt;
    Information about the student.
&lt;/p&gt;
&lt;p class="text-uppercase fw-semibold"&gt;
    Course Information
&lt;/p&gt;
&lt;p class="fst-italic"&gt;Learning through practice.&lt;/p&gt;</code></pre>
                    </div>
                    <p>Use heading elements such as <code>h1</code> and <code>h2</code> when the content is a heading. Typography utilities adjust the appearance; they do not replace the semantic meaning of HTML elements.</p>
                </div>

                <div class="topic-demo">
                    <div class="topic-demo-heading">
                        <div><strong>Visual example: Typography utilities</strong><span>TEXT APPEARANCE</span></div>
                    </div>
                    <div class="topic-type-preview">
                        <div class="fs-3 fw-bold text-primary">Student Profile</div>
                        <p class="fs-5 text-secondary mb-2">Information about the student.</p>
                        <p class="text-uppercase fw-semibold mb-2">Course Information</p>
                        <p class="fst-italic mb-0">Learning through practice.</p>
                    </div>
                    <p class="topic-demo-note">The HTML elements remain headings and paragraphs. Bootstrap classes change how the text looks without changing the semantic HTML element.</p>
                </div>

            </section>

            <section class="theory-card" id="spacing">
                <div class="theory-header">
                    <div>
                        <h4>6. Spacing Utilities: Margin and Padding</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-arrows-move"></i> SPACING</div>
                </div>
                <div class="theory-body">
                    <p>Spacing controls the amount of empty space around and inside elements. Bootstrap uses two important CSS concepts: <strong>margin</strong> and <strong>padding</strong>.</p>
                    <div class="two-column-panel">
                        <div>
                            <h5>Margin</h5>
                            <p>Space outside an element. It separates an element from nearby elements.</p>
                        </div>
                        <div>
                            <h5>Padding</h5>
                            <p>Space inside an element, between its content and its border.</p>
                        </div>
                    </div>
                    <div class="emerging-visual bootstrap-flow-visual">
                        <div class="visual-title"><strong>Margin and padding</strong><span>BOX MODEL</span></div>
                        <div class="spacing-demo">
                            <div class="spacing-margin"><span>Margin</span>
                                <div class="spacing-border"><span>Border</span>
                                    <div class="spacing-padding"><span>Padding</span>
                                        <div class="spacing-content">Content</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="visual-caption">Margin is outside the border. Padding is between the border and the content.</p>
                    </div>
                    <div class="section-label">6.1 Understanding spacing notation</div>
                    <p>Bootstrap spacing classes follow a pattern. The first letter identifies margin or padding, the optional direction identifies the side, and the final number identifies the spacing size.</p>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Spacing class pattern</strong><span>REFERENCE</span></div>
                        <pre><code>m  = margin
p  = padding
 t = top
 b = bottom
 s = start
 e = end
 x = left and right
 y = top and bottom

Examples:
mt-3  = margin-top
mb-2  = margin-bottom
px-3  = padding-left and padding-right
py-4  = padding-top and padding-bottom
p-3   = padding on all sides</code></pre>
                    </div>
                    <div class="section-label">6.2 Spacing scale</div>
                    <div class="course-info-table-wrap">
                        <table class="course-info-table">
                            <thead>
                                <tr>
                                    <th>Size</th>
                                    <th>Default spacing</th>
                                    <th>Example</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>0</td>
                                    <td>0</td>
                                    <td><code>p-0</code></td>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>0.25rem</td>
                                    <td><code>p-1</code></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>0.5rem</td>
                                    <td><code>p-2</code></td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>1rem</td>
                                    <td><code>p-3</code></td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>1.5rem</td>
                                    <td><code>p-4</code></td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>3rem</td>
                                    <td><code>p-5</code></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p>Bootstrap's default spacing scale is based on a root spacer value of <code>1rem</code>. For example, <code>mt-3</code> adds one rem of top margin, while <code>p-2</code> adds half a rem of padding on all sides.</p>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Spacing in practice</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="bg-light p-4"&gt;
    &lt;h3 class="mb-2"&gt;Welcome&lt;/h3&gt;
    &lt;p class="mb-0"&gt;
        This content has space inside its container.
    &lt;/p&gt;
&lt;/div&gt;</code></pre>
                    </div>
                    <p>Spacing classes can also use <code>gap-*</code> on flex or grid containers to control the space between child items.</p>
                </div>

                <div class="topic-demo">
                    <div class="topic-demo-heading">
                        <div><strong>Visual example: Compare spacing utilities</strong><span>MARGIN + PADDING</span></div>
                    </div>
                    <div class="topic-spacing-preview">
                        <div class="topic-spacing-outside"><small>OUTSIDE SPACE — MARGIN</small>
                            <div class="bg-primary text-white p-2 rounded"><small class="d-block text-white">INSIDE SPACE — PADDING</small><strong>Content area</strong></div>
                        </div>
                    </div>
                    <div class="topic-demo-code"><code>mt-4</code> creates space above the element. <code>p-3</code> creates space inside the element.</div>
                </div>

            </section>

            <section class="theory-card" id="borders">
                <div class="theory-header">
                    <div>
                        <h4>7. Border, Rounded Corner, and Shadow Utilities</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-square"></i> ELEMENT APPEARANCE</div>
                </div>
                <div class="theory-body">
                    <p>Bootstrap provides utilities to add borders, change border colors, round corners, and apply shadows. These classes are useful when creating panels, information areas, and simple card-like layouts.</p>
                    <div class="section-label">7.1 Border classes</div>
                    <ul class="numbered-list">
                        <li><code>border</code> – adds a border on all sides.</li>
                        <li><code>border-top</code> – adds a top border.</li>
                        <li><code>border-bottom</code> – adds a bottom border.</li>
                        <li><code>border-0</code> – removes all borders.</li>
                        <li><code>border-primary</code> – changes the border color to primary.</li>
                        <li><code>border-success</code> – changes the border color to success.</li>
                    </ul>
                    <div class="section-label">7.2 Rounded corners</div>
                    <p>Use <code>rounded</code>, <code>rounded-1</code>, <code>rounded-2</code>, <code>rounded-3</code>, or <code>rounded-circle</code> to adjust corner appearance. <code>rounded-pill</code> creates a pill-shaped border radius.</p>
                    <div class="section-label">7.3 Shadows</div>
                    <p>Use <code>shadow</code>, <code>shadow-sm</code>, or <code>shadow-lg</code> to apply different shadow sizes. Use <code>shadow-none</code> to remove a shadow.</p>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Border, rounded corners, and shadow</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="border border-primary rounded-3 shadow-sm p-4"&gt;
    &lt;h4&gt;Computer Engineering&lt;/h4&gt;
    &lt;p class="mb-0"&gt;
        Explore technology through practical learning.
    &lt;/p&gt;
&lt;/div&gt;</code></pre>
                    </div>
                    <p>Notice that several utilities can be applied to the same <code>div</code>. Each class controls a different part of its appearance.</p>
                </div>

                <div class="topic-demo">
                    <div class="topic-demo-heading">
                        <div><strong>Visual example: Borders, corners, and shadows</strong><span>ELEMENT APPEARANCE</span></div>
                    </div>
                    <div class="topic-border-grid">
                        <div class="border p-3 rounded"><strong>border</strong><small>Default border</small></div>
                        <div class="border border-primary border-2 p-3 rounded-3"><strong>border-primary</strong><small>Colored border</small></div>
                        <div class="border p-3 rounded-pill"><strong>rounded-pill</strong><small>Pill-shaped corners</small></div>
                        <div class="border p-3 rounded shadow"><strong>shadow</strong><small>Visible shadow</small></div>
                    </div>
                    <p class="topic-demo-note">Each sample uses a different combination of Bootstrap border, rounded-corner, and shadow utilities.</p>
                </div>

            </section>

            <section class="theory-card" id="sizing-display">
                <div class="theory-header">
                    <div>
                        <h4>8. Sizing and Display Utilities</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-aspect-ratio"></i> LAYOUT UTILITIES</div>
                </div>
                <div class="theory-body">
                    <p>Bootstrap also provides utilities for setting common width and height percentages, controlling display behavior, and aligning items with flexbox.</p>
                    <div class="section-label">8.1 Width and height</div>
                    <p>Bootstrap includes percentage-based sizing classes such as <code>w-25</code>, <code>w-50</code>, <code>w-75</code>, <code>w-100</code>, and <code>w-auto</code>. Similar height classes include <code>h-25</code>, <code>h-50</code>, <code>h-75</code>, and <code>h-100</code>. The parent element's dimensions affect how percentage heights behave.</p>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Width utility example</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="bg-primary text-white p-2 w-25"&gt;25% width&lt;/div&gt;
&lt;div class="bg-success text-white p-2 w-50 mt-2"&gt;50% width&lt;/div&gt;
&lt;div class="bg-dark text-white p-2 w-100 mt-2"&gt;100% width&lt;/div&gt;</code></pre>
                    </div>
                    <div class="section-label">8.2 Display utilities</div>
                    <p>Display classes control how an element participates in the page layout. Common examples include <code>d-block</code>, <code>d-inline</code>, <code>d-inline-block</code>, <code>d-flex</code>, and <code>d-none</code>.</p>
                    <div class="section-label">8.3 Flexbox alignment utilities</div>
                    <p>When an element uses <code>d-flex</code>, you can apply classes such as <code>justify-content-center</code>, <code>justify-content-between</code>, <code>align-items-center</code>, and <code>flex-column</code> to control the arrangement of its children.</p>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Simple flexbox arrangement</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="d-flex justify-content-between align-items-center p-3 border"&gt;
    &lt;strong&gt;Dashboard&lt;/strong&gt;
    &lt;span&gt;Student&lt;/span&gt;
&lt;/div&gt;</code></pre>
                    </div>
                    <div class="result-box"><strong>Remember</strong><span>Flexbox utilities work on the element that has <code>d-flex</code>. The other flex utilities control how its direct child elements are arranged.</span></div>
                </div>

                <div class="topic-demo">
                    <div class="topic-demo-heading">
                        <div><strong>Visual example: Width and flex alignment</strong><span>SIZE + DISPLAY</span></div>
                    </div>
                    <div class="topic-sizing-preview">
                        <div class="bg-primary text-white p-2 mb-2 w-25">w-25</div>
                        <div class="bg-success text-white p-2 mb-2 w-50">w-50</div>
                        <div class="bg-dark text-white p-2 w-100">w-100</div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center border rounded p-3 mt-3">
                        <strong>Dashboard</strong><span class="badge text-bg-primary">Student</span>
                    </div>
                    <p class="topic-demo-note">The bars show percentage widths. The final row uses <code>d-flex</code>, <code>justify-content-between</code>, and <code>align-items-center</code>.</p>
                </div>

            </section>

            <section class="theory-card" id="custom-css">
                <div class="theory-header">
                    <div>
                        <h4>9. Bootstrap Utilities and Custom CSS</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-braces"></i> WORKING WITH CSS</div>
                </div>
                <div class="theory-body">
                    <p>Bootstrap utilities cover many common design requirements, but they do not prevent you from writing your own CSS. In real projects, developers often combine Bootstrap classes with custom styles for designs that need more specific adjustments.</p>
                    <p>For example, use Bootstrap classes for spacing and text color, then add a custom class for a unique border or background.</p>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>HTML with Bootstrap and a custom class</strong><span>index.html</span></div>
                        <pre><code>&lt;div class="p-4 bg-light rounded-3 profile-panel"&gt;
    &lt;h3 class="text-primary"&gt;My Profile&lt;/h3&gt;
    &lt;p class="mb-0"&gt;Welcome to my page.&lt;/p&gt;
&lt;/div&gt;</code></pre>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Custom CSS rule</strong><span>css/style.css</span></div>
                        <pre><code>.profile-panel {
    border-left: 5px solid #0d6efd;
}</code></pre>
                    </div>
                    <p>Link your custom stylesheet after the Bootstrap stylesheet in the HTML <code>head</code>. This allows your custom rules to override Bootstrap rules when the selectors have appropriate specificity.</p>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Stylesheet order</strong><span>INSIDE HEAD</span></div>
                        <pre><code>&lt;link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"&gt;
&lt;link rel="stylesheet" href="css/style.css"&gt;</code></pre>
                    </div>
                </div>

                <div class="topic-demo">
                    <div class="topic-demo-heading">
                        <div><strong>Visual example: Bootstrap utilities + custom CSS</strong><span>COMBINED STYLING</span></div>
                    </div>
                    <div class="topic-custom-card p-4 bg-light rounded-3">
                        <h4 class="text-primary fw-bold mb-2">My Profile</h4>
                        <p class="mb-0">Bootstrap controls the spacing, background, corners, and text. A custom CSS class adds the colored left border.</p>
                    </div>
                    <p class="topic-demo-note">The <code>profile-panel</code> custom class is used alongside Bootstrap classes. This is a common approach in real web projects.</p>
                </div>

            </section>

            <section class="theory-card" id="first-exercise">
                <div class="theory-header">
                    <div>
                        <h4>10. Start Coding in Visual Studio Code</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-code-square"></i> PRACTICAL EXAMPLE</div>
                </div>
                <div class="theory-body">
                    <p>Continue using the project folder from the previous lesson. Open <code>index.html</code> in Visual Studio Code. Make sure Bootstrap CSS is still connected. For this exercise, you can keep using the CDN link or your local Bootstrap stylesheet.</p>
                    <div class="section-label">10.1 Create a student information panel</div>
                    <p>Replace the previous page content inside the <code>body</code> with the following example. Keep the Bootstrap CSS link in the <code>head</code>.</p>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>index.html – using Bootstrap utility classes</strong><span>COMPLETE BODY CONTENT</span></div>
                        <pre><code>&lt;body&gt;
    &lt;div class="container mt-5"&gt;
        &lt;div class="bg-light border rounded-3 shadow-sm p-4"&gt;
            &lt;h1 class="text-primary fw-bold mb-3"&gt;
                Student Information
            &lt;/h1&gt;

            &lt;p class="text-secondary mb-4"&gt;
                Welcome! This page demonstrates Bootstrap utility classes.
            &lt;/p&gt;

            &lt;div class="border-top pt-3"&gt;
                &lt;p class="mb-2"&gt;
                    &lt;strong&gt;Name:&lt;/strong&gt; Juan Dela Cruz
                &lt;/p&gt;
                &lt;p class="mb-2"&gt;
                    &lt;strong&gt;Program:&lt;/strong&gt; BS Computer Engineering
                &lt;/p&gt;
                &lt;p class="mb-0"&gt;
                    &lt;strong&gt;Year Level:&lt;/strong&gt; First Year
                &lt;/p&gt;
            &lt;/div&gt;

            &lt;div class="mt-4 d-flex justify-content-between align-items-center"&gt;
                &lt;span class="text-success fw-semibold"&gt;Active Student&lt;/span&gt;
                &lt;button type="button" class="btn btn-primary"&gt;
                    View Profile
                &lt;/button&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/body&gt;</code></pre>
                    </div>
                    <div class="section-label">10.2 Identify the classes used</div>
                    <div class="course-info-table-wrap">
                        <table class="course-info-table">
                            <thead>
                                <tr>
                                    <th>Class</th>
                                    <th>Purpose in the example</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>container</code></td>
                                    <td>Provides a centered content container.</td>
                                </tr>
                                <tr>
                                    <td><code>mt-5</code></td>
                                    <td>Adds top margin.</td>
                                </tr>
                                <tr>
                                    <td><code>bg-light</code></td>
                                    <td>Applies a light background.</td>
                                </tr>
                                <tr>
                                    <td><code>border</code></td>
                                    <td>Adds a border.</td>
                                </tr>
                                <tr>
                                    <td><code>rounded-3</code></td>
                                    <td>Rounds the corners.</td>
                                </tr>
                                <tr>
                                    <td><code>shadow-sm</code></td>
                                    <td>Adds a small shadow.</td>
                                </tr>
                                <tr>
                                    <td><code>p-4</code></td>
                                    <td>Adds padding on all sides.</td>
                                </tr>
                                <tr>
                                    <td><code>text-primary</code></td>
                                    <td>Changes the heading text color.</td>
                                </tr>
                                <tr>
                                    <td><code>fw-bold</code></td>
                                    <td>Makes the heading bold.</td>
                                </tr>
                                <tr>
                                    <td><code>mb-3</code>, <code>mb-4</code></td>
                                    <td>Adds bottom margin.</td>
                                </tr>
                                <tr>
                                    <td><code>border-top</code></td>
                                    <td>Adds a top border to separate information.</td>
                                </tr>
                                <tr>
                                    <td><code>pt-3</code></td>
                                    <td>Adds top padding.</td>
                                </tr>
                                <tr>
                                    <td><code>d-flex</code></td>
                                    <td>Activates flexbox for the row.</td>
                                </tr>
                                <tr>
                                    <td><code>justify-content-between</code></td>
                                    <td>Places the child items apart along the main axis.</td>
                                </tr>
                                <tr>
                                    <td><code>align-items-center</code></td>
                                    <td>Aligns the child items along the cross axis.</td>
                                </tr>
                                <tr>
                                    <td><code>btn btn-primary</code></td>
                                    <td>Applies Bootstrap's base button and primary button styles.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="section-label">10.3 Run and inspect the page</div>
                    <ol class="numbered-list">
                        <li>Save <code>index.html</code> using <strong>Ctrl + S</strong>.</li>
                        <li>Open the file in your browser or use Live Server if installed.</li>
                        <li>Observe the background, border, rounded corners, shadow, text colors, and spacing.</li>
                        <li>Change one class at a time and refresh the browser to see the effect.</li>
                        <li>Try replacing <code>bg-light</code> with <code>bg-primary</code>. If you do, also change the text color to maintain readable contrast.</li>
                        <li>Try changing <code>p-4</code> to <code>p-2</code> and compare the internal spacing.</li>
                    </ol>
                    <div class="result-box"><strong>Expected result</strong><span>A centered student information panel with a light background, border, rounded corners, small shadow, styled heading, spaced information, and a Bootstrap button.</span></div>
                </div>

                <div class="topic-demo">
                    <div class="topic-demo-heading">
                        <div><strong>Expected browser output</strong><span>YOUR FIRST STYLED PANEL</span></div>
                    </div>
                    <div class="topic-final-card border rounded-3 shadow-sm p-4">
                        <h3 class="text-primary fw-bold mb-3">Student Information</h3>
                        <p class="mb-2"><strong>Name:</strong> Alex Dela Cruz</p>
                        <p class="mb-2"><strong>Program:</strong> BS Computer Engineering</p>
                        <p class="mb-0"><strong>Year Level:</strong> First Year</p>
                    </div>
                    <p class="topic-demo-note">Your browser output should resemble this example. The appearance is produced mainly by Bootstrap utility classes in the HTML.</p>
                </div>

            </section>

            <section class="theory-card" id="practice">
                <div class="theory-header">
                    <div>
                        <h4>11. Guided Practice</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-pencil-square"></i> HANDS-ON TASK</div>
                </div>
                <div class="theory-body">
                    <p>Using Visual Studio Code, create a simple profile or course information panel. Use Bootstrap utility classes to style the content. You may use the example from Section 10 as your starting point, but change the content and styling choices.</p>
                    <div class="definition-list">
                        <div><strong>Task 1 – Heading and text</strong><span>Use at least two typography utilities, such as <code>text-primary</code>, <code>text-center</code>, <code>fw-bold</code>, or <code>fs-4</code>.</span></div>
                        <div><strong>Task 2 – Color</strong><span>Apply at least one text color and one background color utility. Maintain readable contrast.</span></div>
                        <div><strong>Task 3 – Spacing</strong><span>Use at least three spacing utilities, including one margin class and one padding class.</span></div>
                        <div><strong>Task 4 – Element appearance</strong><span>Apply a border, rounded corner, and shadow utility to your main panel.</span></div>
                        <div><strong>Task 5 – Display and alignment</strong><span>Use <code>d-flex</code> with at least one alignment utility to arrange two items.</span></div>
                        <div><strong>Task 6 – Experiment</strong><span>Change at least three class names and observe how each change affects the page.</span></div>
                    </div>
                    <p>Save your work as <code>bootstrap_utility_practice.html</code>. Be prepared to explain the purpose of the Bootstrap classes you used.</p>
                </div>
            </section>

            <section class="theory-card" id="summary">
                <div class="theory-header">
                    <div>
                        <h4>12. Lesson Summary and Review</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-journal-check"></i> RECAP</div>
                </div>
                <div class="theory-body">
                    <ul class="numbered-list">
                        <li>Bootstrap classes are added through the HTML <code>class</code> attribute.</li>
                        <li>Multiple classes can be applied to one element by separating class names with spaces.</li>
                        <li>Color utilities control text and background colors.</li>
                        <li>Typography utilities control text alignment, weight, style, size, and transformation.</li>
                        <li>Margin controls space outside an element, while padding controls space inside its border.</li>
                        <li>Border, rounded, and shadow utilities change the visual appearance of elements.</li>
                        <li>Sizing, display, and flexbox utilities help control dimensions and the arrangement of content.</li>
                        <li>Bootstrap utilities can be combined with custom CSS when a design needs additional styling.</li>
                    </ul>
                    <div class="next-topic-panel"><span>UP NEXT</span>
                        <h5>Introduction to Bootstrap Components</h5>
                        <p>In the next lesson, we will use Bootstrap's ready-made interface components, including buttons, alerts, cards, navigation bars, dropdowns, and modals. You will learn how to add these components to a web page and configure their available options.</p>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="review-questions">
                <div class="theory-header">
                    <div>
                        <h4>12.1 Review Questions and Answers</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-patch-question"></i> SELF-ASSESSMENT</div>
                </div>
                <div class="theory-body">
                    <p>Answer each question before selecting <strong>View answer</strong>.</p>
                    <div class="review-question-list">
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>1. What is a Bootstrap class?</strong></div>
                            <div class="review-answer" hidden>A predefined class name provided by Bootstrap that applies a style or utility to an HTML element.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>2. How do you apply more than one Bootstrap class to an element?</strong></div>
                            <div class="review-answer" hidden>Write the class names inside the same class attribute and separate them with spaces.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>3. What is the difference between margin and padding?</strong></div>
                            <div class="review-answer" hidden>Margin is space outside an element's border. Padding is space between the content and the element's border.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>4. What does the class p-3 do?</strong></div>
                            <div class="review-answer" hidden>It applies Bootstrap's spacing size 3 as padding on all four sides of the element.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>5. Which class makes text bold?</strong></div>
                            <div class="review-answer" hidden>The <code>fw-bold</code> class.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>6. What does d-flex do?</strong></div>
                            <div class="review-answer" hidden>It changes an element's display to flex, allowing flexbox utilities to arrange its direct child elements.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>7. Can Bootstrap classes be used together with custom CSS?</strong></div>
                            <div class="review-answer" hidden>Yes. Bootstrap utilities can be combined with custom classes and CSS rules for additional styling.</div>
                        </article>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="references">
                <div class="theory-header">
                    <div>
                        <h4>13. References and Further Reading</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-journal-text"></i> OFFICIAL DOCUMENTATION</div>
                </div>
                <div class="theory-body">
                    <ol class="reference-list">
                        <li><strong>Bootstrap Team.</strong> <em>Spacing utilities – Bootstrap v5.3.</em> Spacing notation, margin, padding, and gap utilities. <a href="https://getbootstrap.com/docs/5.3/utilities/spacing/" target="_blank" rel="noopener">Bootstrap spacing documentation</a></li>
                        <li><strong>Bootstrap Team.</strong> <em>Colors – Bootstrap v5.3.</em> Text and background color utilities. <a href="https://getbootstrap.com/docs/5.3/utilities/colors/" target="_blank" rel="noopener">Bootstrap colors documentation</a></li>
                        <li><strong>Bootstrap Team.</strong> <em>Text – Bootstrap v5.3.</em> Text alignment, font weight, font size, and text formatting utilities. <a href="https://getbootstrap.com/docs/5.3/utilities/text/" target="_blank" rel="noopener">Bootstrap text utilities</a></li>
                        <li><strong>Bootstrap Team.</strong> <em>Borders – Bootstrap v5.3.</em> Border, border color, and rounded corner utilities. <a href="https://getbootstrap.com/docs/5.3/utilities/borders/" target="_blank" rel="noopener">Bootstrap borders documentation</a></li>
                        <li><strong>Bootstrap Team.</strong> <em>Utilities for layout – Bootstrap v5.3.</em> Display, flexbox, and layout utilities. <a href="https://getbootstrap.com/docs/5.3/layout/utilities/" target="_blank" rel="noopener">Bootstrap layout utilities</a></li>
                        <li><strong>Bootstrap Team.</strong> <em>Display property – Bootstrap v5.3.</em> Display utility classes and their notation. <a href="https://getbootstrap.com/docs/5.3/utilities/display/" target="_blank" rel="noopener">Bootstrap display utilities</a></li>
                        <li><strong>Bootstrap Team.</strong> <em>Typography – Bootstrap v5.3.</em> Global typography settings and heading styles. <a href="https://getbootstrap.com/docs/5.3/content/typography/" target="_blank" rel="noopener">Bootstrap typography documentation</a></li>
                    </ol>
                    <p><strong>Version note:</strong> This lesson follows the Bootstrap 5.3 utility class conventions. Refer to the official documentation when checking class availability and behavior.</p>
                </div>
            </section>

            <footer class="async-lab-footer">
                <p><strong>Bootstrap Classes and Utility Classes</strong></p>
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