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


        <div class="content-wrapper bootstrap-components-lesson">
            <div class="page-header">
                <div>
                    <h2>Bootstrap Components: Complete Component Guide</h2>
                    <p>Explore the Bootstrap 5.3 component collection. Each section explains the component, shows a working preview, and provides an example you can study and recreate in Visual Studio Code.</p>
                </div>
            </div>

            <button type="button" class="toc-floating-button" id="tocFloatingButton" aria-controls="table-of-contents" aria-expanded="false"><i class="bi bi-list-ul"></i><span>Contents</span></button>
            <div class="theory-card toc-floating-panel" id="table-of-contents" aria-hidden="true">
                <div class="theory-header">
                    <div>
                        <h4>Bootstrap Component Index</h4>
                        <p>All major components in the Bootstrap 5.3 documentation.</p>
                    </div><button type="button" class="toc-minimize-button" id="tocMinimizeButton" aria-label="Minimize table of contents"><i class="bi bi-chevron-left"></i></button>
                </div>
                <div class="theory-body">
                    <div class="toc-grid">
                        <a href="#intro"><span>01</span><strong>Introduction</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#accordion"><span>02</span><strong>Accordion</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#alerts"><span>03</span><strong>Alerts</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#badges"><span>04</span><strong>Badges</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#breadcrumb"><span>05</span><strong>Breadcrumb</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#buttons"><span>06</span><strong>Buttons</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#button-group"><span>07</span><strong>Button Group</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#cards"><span>08</span><strong>Cards</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#carousel"><span>09</span><strong>Carousel</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#close-button"><span>10</span><strong>Close Button</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#collapse"><span>11</span><strong>Collapse</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#dropdowns"><span>12</span><strong>Dropdowns</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#list-group"><span>13</span><strong>List Group</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#modal"><span>14</span><strong>Modal</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#navbar"><span>15</span><strong>Navbar</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#nav-tabs"><span>16</span><strong>Navs and Tabs</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#offcanvas"><span>17</span><strong>Offcanvas</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#pagination"><span>18</span><strong>Pagination</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#placeholders"><span>19</span><strong>Placeholders</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#popovers"><span>20</span><strong>Popovers</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#progress"><span>21</span><strong>Progress</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#scrollspy"><span>22</span><strong>Scrollspy</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#spinners"><span>23</span><strong>Spinners</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#toasts"><span>24</span><strong>Toasts</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#tooltips"><span>25</span><strong>Tooltips</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#practice"><span>26</span><strong>VS Code Practice</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#review"><span>27</span><strong>Review Questions</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#references"><span>28</span><strong>References</strong><i class="bi bi-arrow-up-right"></i></a>
                    </div>
                </div>
            </div>

            <section class="theory-card" id="intro">
                <div class="theory-header">
                    <div>
                        <h4>1. Introduction to Bootstrap Components</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-puzzle"></i> COMPONENT LIBRARY</div>
                </div>
                <div class="theory-body">
                    <p>Bootstrap components are reusable interface patterns built from HTML, CSS classes, and (for interactive components) JavaScript plugins. They help developers create familiar website features without manually implementing every style and interaction.</p>
                    <p>Bootstrap's component documentation includes elements for navigation, feedback, content organization, user actions, overlays, and status indicators. This lesson surveys the full set of major components in the Bootstrap 5.3 documentation.</p>
                    <div class="concept-box"><strong>Important distinction</strong><span>Some components are CSS-only, such as badges, cards, and breadcrumbs. Others need JavaScript to respond to user actions, such as carousels, dropdowns, modals, tabs, offcanvas panels, toasts, tooltips, and popovers.</span></div>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Component categories</strong><span>WHAT YOU CAN BUILD</span></div>
                        </div>
                        <div class="bs-category-grid">
                            <div><i class="bi bi-layout-text-window"></i><b>Content</b><span>Cards, list groups, placeholders</span></div>
                            <div><i class="bi bi-menu-button-wide"></i><b>Navigation</b><span>Navbar, breadcrumb, tabs, pagination</span></div>
                            <div><i class="bi bi-mouse"></i><b>Interaction</b><span>Dropdowns, collapse, modal, offcanvas</span></div>
                            <div><i class="bi bi-bell"></i><b>Feedback</b><span>Alerts, toasts, progress, spinners</span></div>
                        </div>
                    </div>
                    <h5>How Bootstrap JavaScript components work</h5>
                    <ol class="numbered-list">
                        <li>Include Bootstrap CSS to apply the component's visual styles.</li>
                        <li>Write the component's documented HTML structure and classes.</li>
                        <li>For interactive components, include Bootstrap's JavaScript bundle.</li>
                        <li>Use <code>data-bs-*</code> attributes to connect triggers and targets, or use the JavaScript API for more control.</li>
                    </ol>
                    <div class="concept-box"><strong>JavaScript bundle</strong><span>The Bootstrap bundle includes Popper, which is needed by dropdowns, popovers, and tooltips. Bootstrap 5 does not require jQuery.</span></div>
                </div>
            </section>

            <section class="theory-card" id="accordion">
                <div class="theory-header">
                    <div>
                        <h4>2. Accordion</h4>
                    </div>
                    <div class="theory-badge">INTERACTIVE</div>
                </div>
                <div class="theory-body">
                    <p>An accordion displays collapsible content panels. It is useful for FAQs, instructions, and grouped information.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Working accordion preview</strong><span>CLICK EACH HEADING</span></div>
                        </div>
                        <div class="accordion" id="demoAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#accOne" aria-expanded="true" aria-controls="accOne">What is HTML?</button></h2>
                                <div id="accOne" class="accordion-collapse collapse show" data-bs-parent="#demoAccordion">
                                    <div class="accordion-body">HTML defines the structure and content of a web page.</div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accTwo" aria-expanded="false" aria-controls="accTwo">What is CSS?</button></h2>
                                <div id="accTwo" class="accordion-collapse collapse" data-bs-parent="#demoAccordion">
                                    <div class="accordion-body">CSS controls the presentation and visual appearance of web content.</div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accThree" aria-expanded="false" aria-controls="accThree">What is JavaScript?</button></h2>
                                <div id="accThree" class="accordion-collapse collapse" data-bs-parent="#demoAccordion">
                                    <div class="accordion-body">JavaScript adds behavior and interactivity to web pages.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Accordion structure</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="accordion" id="faq"&gt;
  &lt;div class="accordion-item"&gt;
    &lt;h2 class="accordion-header"&gt;
      &lt;button class="accordion-button" data-bs-toggle="collapse"
              data-bs-target="#answerOne"&gt;
        What is Bootstrap?
      &lt;/button&gt;
    &lt;/h2&gt;
    &lt;div id="answerOne" class="accordion-collapse collapse"
         data-bs-parent="#faq"&gt;
      &lt;div class="accordion-body"&gt;Answer goes here.&lt;/div&gt;
    &lt;/div&gt;
  &lt;/div&gt;
&lt;/div&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="alerts">
                <div class="theory-header">
                    <div>
                        <h4>3. Alerts</h4>
                    </div>
                    <div class="theory-badge">CSS + OPTIONAL JS</div>
                </div>
                <div class="theory-body">
                    <p>Alerts display feedback or important information. Use contextual classes to communicate success, danger, warning, or general information. Dismissible alerts use Bootstrap JavaScript.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Working dismissible alerts</strong><span>CLICK THE CLOSE ICON</span></div>
                        </div>
                        <div class="alert alert-success alert-dismissible fade show" role="alert"><strong>Success!</strong> Your changes have been saved.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
                        <div class="alert alert-warning alert-dismissible fade show" role="alert"><strong>Notice:</strong> This message can be dismissed too.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Dismissible alert</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="alert alert-success alert-dismissible fade show"
     role="alert"&gt;
  Your changes have been saved.
  &lt;button type="button" class="btn-close"
          data-bs-dismiss="alert" aria-label="Close"&gt;&lt;/button&gt;
&lt;/div&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="badges">
                <div class="theory-header">
                    <div>
                        <h4>4. Badges</h4>
                    </div>
                    <div class="theory-badge">CSS COMPONENT</div>
                </div>
                <div class="theory-body">
                    <p>Badges are compact labels used to show counts, categories, or status. They are commonly placed beside headings, navigation labels, or list items.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Badge variations</strong><span>STATUS LABELS</span></div>
                        </div>
                        <div class="bs-preview-row"><span class="badge text-bg-primary">New</span><span class="badge text-bg-success">Completed</span><span class="badge text-bg-warning">Pending</span><span class="badge text-bg-danger">Overdue</span><span class="badge rounded-pill text-bg-secondary">Archived</span>
                            <h5 class="mb-0">Inbox <span class="badge text-bg-primary">4</span></h5>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Badge example</strong><span>HTML</span></div>
                        <pre><code>&lt;span class="badge text-bg-success"&gt;Completed&lt;/span&gt;
&lt;h5&gt;Inbox &lt;span class="badge text-bg-primary"&gt;4&lt;/span&gt;&lt;/h5&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="breadcrumb">
                <div class="theory-header">
                    <div>
                        <h4>5. Breadcrumb</h4>
                    </div>
                    <div class="theory-badge">CSS COMPONENT</div>
                </div>
                <div class="theory-body">
                    <p>Breadcrumbs show the user's current location within a website's hierarchy. They help users navigate back to parent pages.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Breadcrumb preview</strong><span>PAGE HIERARCHY</span></div>
                        </div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="#breadcrumb">Home</a></li>
                                <li class="breadcrumb-item"><a href="#breadcrumb">Courses</a></li>
                                <li class="breadcrumb-item"><a href="#breadcrumb">Web Development</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Bootstrap</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Breadcrumb structure</strong><span>HTML</span></div>
                        <pre><code>&lt;nav aria-label="breadcrumb"&gt;
  &lt;ol class="breadcrumb"&gt;
    &lt;li class="breadcrumb-item"&gt;&lt;a href="#"&gt;Home&lt;/a&gt;&lt;/li&gt;
    &lt;li class="breadcrumb-item"&gt;&lt;a href="#"&gt;Courses&lt;/a&gt;&lt;/li&gt;
    &lt;li class="breadcrumb-item active" aria-current="page"&gt;
      Bootstrap
    &lt;/li&gt;
  &lt;/ol&gt;
&lt;/nav&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="buttons">
                <div class="theory-header">
                    <div>
                        <h4>6. Buttons</h4>
                    </div>
                    <div class="theory-badge">CSS + JS TOGGLES</div>
                </div>
                <div class="theory-body">
                    <p>Buttons trigger actions such as saving, submitting, opening a dialog, or changing a selection. Bootstrap provides contextual variants, outline styles, sizes, and toggle states.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Button styles and sizes</strong><span>BUTTON VARIANTS</span></div>
                        </div>
                        <div class="bs-preview-row"><button class="btn btn-primary">Primary</button><button class="btn btn-success">Success</button><button class="btn btn-danger">Delete</button><button class="btn btn-outline-primary">Outline</button><button class="btn btn-primary btn-sm">Small</button><button class="btn btn-primary btn-lg">Large</button></div>
                        <hr>
                        <div class="topic-demo-heading">
                            <div><strong>Toggle button state</strong><span>JAVASCRIPT PLUGIN</span></div>
                        </div>
                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="button" aria-pressed="false">Toggle selection</button>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Button markup</strong><span>HTML</span></div>
                        <pre><code>&lt;button type="button" class="btn btn-primary"&gt;Save&lt;/button&gt;
&lt;button type="button" class="btn btn-outline-secondary"&gt;Cancel&lt;/button&gt;
&lt;button type="button" class="btn btn-primary btn-lg"&gt;Large&lt;/button&gt;
&lt;button type="button" class="btn btn-outline-primary"
        data-bs-toggle="button" aria-pressed="false"&gt;
  Toggle
&lt;/button&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="button-group">
                <div class="theory-header">
                    <div>
                        <h4>7. Button Group</h4>
                    </div>
                    <div class="theory-badge">CSS COMPONENT</div>
                </div>
                <div class="theory-body">
                    <p>Button groups place related buttons together as a single control. They are useful for grouped actions, view selectors, and toolbars.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Button group preview</strong><span>RELATED ACTIONS</span></div>
                        </div>
                        <div class="btn-group" role="group" aria-label="Text alignment"><button type="button" class="btn btn-outline-primary">Left</button><button type="button" class="btn btn-outline-primary">Center</button><button type="button" class="btn btn-outline-primary">Right</button></div>
                        <div class="btn-toolbar mt-3" role="toolbar" aria-label="Toolbar example">
                            <div class="btn-group me-2" role="group"><button class="btn btn-secondary">1</button><button class="btn btn-secondary">2</button><button class="btn btn-secondary">3</button></div>
                            <div class="btn-group" role="group"><button class="btn btn-outline-secondary">Undo</button><button class="btn btn-outline-secondary">Redo</button></div>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Button group structure</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="btn-group" role="group"
     aria-label="View options"&gt;
  &lt;button class="btn btn-outline-primary"&gt;List&lt;/button&gt;
  &lt;button class="btn btn-outline-primary"&gt;Grid&lt;/button&gt;
  &lt;button class="btn btn-outline-primary"&gt;Cards&lt;/button&gt;
&lt;/div&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="cards">
                <div class="theory-header">
                    <div>
                        <h4>8. Cards</h4>
                    </div>
                    <div class="theory-badge">CSS COMPONENT</div>
                </div>
                <div class="theory-body">
                    <p>Cards group related information into flexible content containers. A card may contain a header, body, image, title, text, links, and footer.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Course card previews</strong><span>CONTENT CONTAINERS</span></div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <div class="card-body"><span class="badge text-bg-primary mb-2">AVAILABLE</span>
                                        <h5 class="card-title">Web Development</h5>
                                        <p class="card-text">Learn how to build and style web pages using HTML, CSS, and Bootstrap.</p><a href="#practice" class="btn btn-primary btn-sm">View course</a>
                                    </div>
                                    <div class="card-footer">Course resource</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <div class="card-header">Laboratory</div>
                                    <div class="card-body">
                                        <h5 class="card-title">Embedded Systems</h5>
                                        <p class="card-text">Explore microcontrollers and practical circuit activities.</p><a href="#practice" class="btn btn-outline-primary btn-sm">Open activity</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Card structure</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="card"&gt;
  &lt;div class="card-body"&gt;
    &lt;h5 class="card-title"&gt;Course title&lt;/h5&gt;
    &lt;p class="card-text"&gt;Course description.&lt;/p&gt;
    &lt;a href="#" class="btn btn-primary"&gt;View course&lt;/a&gt;
  &lt;/div&gt;
&lt;/div&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="carousel">
                <div class="theory-header">
                    <div>
                        <h4>9. Carousel</h4>
                    </div>
                    <div class="theory-badge">INTERACTIVE</div>
                </div>
                <div class="theory-body">
                    <p>A carousel cycles through a series of slides. It can display announcements, featured content, or image galleries. Controls and indicators allow users to move between slides.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Working carousel preview</strong><span>USE THE ARROWS OR INDICATORS</span></div>
                        </div>
                        <div id="lessonCarousel" class="carousel slide" data-bs-ride="false">
                            <div class="carousel-indicators"><button type="button" data-bs-target="#lessonCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button><button type="button" data-bs-target="#lessonCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button><button type="button" data-bs-target="#lessonCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button></div>
                            <div class="carousel-inner rounded-3">
                                <div class="carousel-item active">
                                    <div class="bs-carousel-panel bg-primary"><span>01</span>
                                        <h5>Learn HTML</h5>
                                        <p>Build the structure of a web page.</p>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="bs-carousel-panel bg-success"><span>02</span>
                                        <h5>Style with CSS</h5>
                                        <p>Control the appearance of your content.</p>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="bs-carousel-panel bg-dark"><span>03</span>
                                        <h5>Add Bootstrap</h5>
                                        <p>Create interfaces with reusable components.</p>
                                    </div>
                                </div>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#lessonCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">Previous</span></button>
                            <button class="carousel-control-next" type="button" data-bs-target="#lessonCarousel" data-bs-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">Next</span></button>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Carousel structure</strong><span>HTML</span></div>
                        <pre><code>&lt;div id="myCarousel" class="carousel slide"&gt;
  &lt;div class="carousel-inner"&gt;
    &lt;div class="carousel-item active"&gt;
      &lt;div class="p-5 bg-primary text-white"&gt;Slide one&lt;/div&gt;
    &lt;/div&gt;
    &lt;div class="carousel-item"&gt;
      &lt;div class="p-5 bg-success text-white"&gt;Slide two&lt;/div&gt;
    &lt;/div&gt;
  &lt;/div&gt;
  &lt;button class="carousel-control-prev" type="button"
          data-bs-target="#myCarousel" data-bs-slide="prev"&gt;
    &lt;span class="carousel-control-prev-icon"&gt;&lt;/span&gt;
  &lt;/button&gt;
  &lt;button class="carousel-control-next" type="button"
          data-bs-target="#myCarousel" data-bs-slide="next"&gt;
    &lt;span class="carousel-control-next-icon"&gt;&lt;/span&gt;
  &lt;/button&gt;
&lt;/div&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="close-button">
                <div class="theory-header">
                    <div>
                        <h4>10. Close Button</h4>
                    </div>
                    <div class="theory-badge">CSS COMPONENT</div>
                </div>
                <div class="theory-body">
                    <p>The close button is a compact control used to dismiss elements such as alerts, modals, and other dismissible interface areas. By itself, it provides the visual control; a dismissal action is connected through a component or custom JavaScript.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Close button preview</strong><span>DISMISS AN EXAMPLE MESSAGE</span></div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between border rounded p-3 bs-close-demo" id="closeDemoMessage"><span>This sample message can be closed.</span><button type="button" class="btn-close" aria-label="Close" id="closeDemoButton"></button></div>
                        <button class="btn btn-sm btn-outline-primary mt-2" type="button" id="restoreCloseDemo">Restore message</button>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Close button markup</strong><span>HTML</span></div>
                        <pre><code>&lt;button type="button" class="btn-close"
        aria-label="Close"&gt;&lt;/button&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="collapse">
                <div class="theory-header">
                    <div>
                        <h4>11. Collapse</h4>
                    </div>
                    <div class="theory-badge">INTERACTIVE</div>
                </div>
                <div class="theory-body">
                    <p>Collapse shows or hides a content area. It is the underlying plugin used by components such as accordions and responsive navigation menus.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Working collapse preview</strong><span>SHOW OR HIDE CONTENT</span></div>
                        </div>
                        <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLessonContent" aria-expanded="false" aria-controls="collapseLessonContent">Toggle lesson details</button>
                        <div class="collapse mt-3" id="collapseLessonContent">
                            <div class="card card-body">This content is controlled by the Bootstrap Collapse JavaScript plugin. Click the button again to hide this panel.</div>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Collapse markup</strong><span>HTML</span></div>
                        <pre><code>&lt;button class="btn btn-primary" type="button"
        data-bs-toggle="collapse"
        data-bs-target="#moreInfo"&gt;
  Show details
&lt;/button&gt;
&lt;div class="collapse" id="moreInfo"&gt;
  &lt;div class="card card-body"&gt;Hidden content.&lt;/div&gt;
&lt;/div&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="dropdowns">
                <div class="theory-header">
                    <div>
                        <h4>12. Dropdowns</h4>
                    </div>
                    <div class="theory-badge">INTERACTIVE + POPPER</div>
                </div>
                <div class="theory-body">
                    <p>Dropdowns display a menu of links or actions when a user activates a trigger. Bootstrap uses Popper to position dropdown menus.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Working dropdown preview</strong><span>OPEN THE MENU</span></div>
                        </div>
                        <div class="dropdown"><button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Account options</button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#dropdowns">View profile</a></li>
                                <li><a class="dropdown-item" href="#dropdowns">Settings</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><button class="dropdown-item" type="button">Sign out</button></li>
                            </ul>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Dropdown markup</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="dropdown"&gt;
  &lt;button class="btn btn-primary dropdown-toggle"
          data-bs-toggle="dropdown" aria-expanded="false"&gt;
    Account options
  &lt;/button&gt;
  &lt;ul class="dropdown-menu"&gt;
    &lt;li&gt;&lt;a class="dropdown-item" href="#"&gt;Profile&lt;/a&gt;&lt;/li&gt;
    &lt;li&gt;&lt;a class="dropdown-item" href="#"&gt;Settings&lt;/a&gt;&lt;/li&gt;
  &lt;/ul&gt;
&lt;/div&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="list-group">
                <div class="theory-header">
                    <div>
                        <h4>13. List Group</h4>
                    </div>
                    <div class="theory-badge">CSS COMPONENT</div>
                </div>
                <div class="theory-body">
                    <p>List groups display a series of related items. They can show simple lists, linked navigation items, active selections, or contextual status.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>List group preview</strong><span>COURSE MODULES</span></div>
                        </div>
                        <div class="list-group"><a href="#list-group" class="list-group-item list-group-item-action active" aria-current="true">Module 1: HTML Basics</a><a href="#list-group" class="list-group-item list-group-item-action">Module 2: CSS Fundamentals</a><a href="#list-group" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">Module 3: Bootstrap <span class="badge text-bg-primary rounded-pill">New</span></a></div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>List group markup</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="list-group"&gt;
  &lt;a href="#" class="list-group-item list-group-item-action active"&gt;
    Module 1
  &lt;/a&gt;
  &lt;a href="#" class="list-group-item list-group-item-action"&gt;
    Module 2
  &lt;/a&gt;
&lt;/div&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="modal">
                <div class="theory-header">
                    <div>
                        <h4>14. Modal</h4>
                    </div>
                    <div class="theory-badge">INTERACTIVE</div>
                </div>
                <div class="theory-body">
                    <p>A modal is a dialog displayed above the current page. It is commonly used for confirmations, short forms, or focused information.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Working modal preview</strong><span>OPEN THE DIALOG</span></div>
                        </div>
                        <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#componentDemoModal">Open sample modal</button>
                        <div class="modal fade" id="componentDemoModal" tabindex="-1" aria-labelledby="componentDemoModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="componentDemoModalLabel">Confirm activity</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">Are you ready to submit your activity?</div>
                                    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-primary" data-bs-dismiss="modal">Confirm</button></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Modal trigger</strong><span>HTML</span></div>
                        <pre><code>&lt;button class="btn btn-primary" data-bs-toggle="modal"
        data-bs-target="#myModal"&gt;Open modal&lt;/button&gt;

&lt;div class="modal fade" id="myModal" tabindex="-1"&gt;
  &lt;div class="modal-dialog"&gt;
    &lt;div class="modal-content"&gt;
      &lt;div class="modal-header"&gt;
        &lt;h5 class="modal-title"&gt;Dialog title&lt;/h5&gt;
        &lt;button class="btn-close" data-bs-dismiss="modal"&gt;&lt;/button&gt;
      &lt;/div&gt;
      &lt;div class="modal-body"&gt;Dialog content.&lt;/div&gt;
    &lt;/div&gt;
  &lt;/div&gt;
&lt;/div&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="navbar">
                <div class="theory-header">
                    <div>
                        <h4>15. Navbar</h4>
                    </div>
                    <div class="theory-badge">CSS + COLLAPSE JS</div>
                </div>
                <div class="theory-body">
                    <p>A navbar provides site-wide navigation. It can contain a brand, navigation links, dropdowns, and controls. Responsive navbar expand/collapse behavior uses Bootstrap's Collapse JavaScript plugin.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Navbar preview</strong><span>BRAND AND NAVIGATION</span></div>
                        </div>
                        <nav class="navbar navbar-expand-lg bg-body-tertiary border rounded">
                            <div class="container-fluid"><a class="navbar-brand fw-bold" href="#navbar">TechLearn</a><button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#demoNavbarContent" aria-controls="demoNavbarContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                                <div class="collapse navbar-collapse" id="demoNavbarContent">
                                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                                        <li class="nav-item"><a class="nav-link active" href="#navbar">Home</a></li>
                                        <li class="nav-item"><a class="nav-link" href="#cards">Courses</a></li>
                                        <li class="nav-item"><a class="nav-link" href="#practice">Activities</a></li>
                                    </ul><span class="navbar-text">Student Portal</span>
                                </div>
                            </div>
                        </nav>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Navbar structure</strong><span>HTML</span></div>
                        <pre><code>&lt;nav class="navbar navbar-expand-lg bg-body-tertiary"&gt;
  &lt;div class="container-fluid"&gt;
    &lt;a class="navbar-brand" href="#"&gt;My Website&lt;/a&gt;
    &lt;button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navContent"&gt;
      &lt;span class="navbar-toggler-icon"&gt;&lt;/span&gt;
    &lt;/button&gt;
    &lt;div class="collapse navbar-collapse" id="navContent"&gt;
      &lt;ul class="navbar-nav"&gt;
        &lt;li class="nav-item"&gt;&lt;a class="nav-link" href="#"&gt;Home&lt;/a&gt;&lt;/li&gt;
      &lt;/ul&gt;
    &lt;/div&gt;
  &lt;/div&gt;
&lt;/nav&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="nav-tabs">
                <div class="theory-header">
                    <div>
                        <h4>16. Navs and Tabs</h4>
                    </div>
                    <div class="theory-badge">INTERACTIVE TABS</div>
                </div>
                <div class="theory-body">
                    <p>Navs provide navigation links. When combined with the Tab JavaScript plugin, tabs switch between related content panels without navigating away from the page.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Working tabs preview</strong><span>SELECT A TAB</span></div>
                        </div>
                        <ul class="nav nav-tabs" id="lessonTabs" role="tablist">
                            <li class="nav-item" role="presentation"><button class="nav-link active" id="tab-html" data-bs-toggle="tab" data-bs-target="#pane-html" type="button" role="tab" aria-controls="pane-html" aria-selected="true">HTML</button></li>
                            <li class="nav-item" role="presentation"><button class="nav-link" id="tab-css" data-bs-toggle="tab" data-bs-target="#pane-css" type="button" role="tab" aria-controls="pane-css" aria-selected="false">CSS</button></li>
                            <li class="nav-item" role="presentation"><button class="nav-link" id="tab-js" data-bs-toggle="tab" data-bs-target="#pane-js" type="button" role="tab" aria-controls="pane-js" aria-selected="false">JavaScript</button></li>
                        </ul>
                        <div class="tab-content border border-top-0 rounded-bottom p-3" id="lessonTabContent">
                            <div class="tab-pane fade show active" id="pane-html" role="tabpanel" aria-labelledby="tab-html" tabindex="0">HTML defines the structure of the page.</div>
                            <div class="tab-pane fade" id="pane-css" role="tabpanel" aria-labelledby="tab-css" tabindex="0">CSS controls the presentation and layout.</div>
                            <div class="tab-pane fade" id="pane-js" role="tabpanel" aria-labelledby="tab-js" tabindex="0">JavaScript adds behavior and interactivity.</div>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Tab trigger pattern</strong><span>HTML</span></div>
                        <pre><code>&lt;button class="nav-link active" data-bs-toggle="tab"
        data-bs-target="#htmlPane" type="button"&gt;
  HTML
&lt;/button&gt;
&lt;div class="tab-pane fade show active" id="htmlPane"&gt;
  HTML content
&lt;/div&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="offcanvas">
                <div class="theory-header">
                    <div>
                        <h4>17. Offcanvas</h4>
                    </div>
                    <div class="theory-badge">INTERACTIVE</div>
                </div>
                <div class="theory-body">
                    <p>Offcanvas displays a panel that slides into view from an edge of the screen. It is useful for side navigation, filters, and additional controls.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Working offcanvas preview</strong><span>OPEN THE SIDE PANEL</span></div>
                        </div>
                        <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#lessonOffcanvas" aria-controls="lessonOffcanvas">Open side panel</button>
                        <div class="offcanvas offcanvas-end" tabindex="-1" id="lessonOffcanvas" aria-labelledby="lessonOffcanvasLabel">
                            <div class="offcanvas-header">
                                <h5 class="offcanvas-title" id="lessonOffcanvasLabel">Course menu</h5><button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                            </div>
                            <div class="offcanvas-body">
                                <p>Use this panel for navigation or additional content.</p>
                                <div class="list-group"><a href="#intro" class="list-group-item list-group-item-action">Introduction</a><a href="#practice" class="list-group-item list-group-item-action">Practice</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Offcanvas trigger and panel</strong><span>HTML</span></div>
                        <pre><code>&lt;button class="btn btn-primary" data-bs-toggle="offcanvas"
        data-bs-target="#sidePanel"&gt;Open panel&lt;/button&gt;
&lt;div class="offcanvas offcanvas-end" tabindex="-1" id="sidePanel"&gt;
  &lt;div class="offcanvas-header"&gt;
    &lt;h5 class="offcanvas-title"&gt;Menu&lt;/h5&gt;
    &lt;button class="btn-close" data-bs-dismiss="offcanvas"&gt;&lt;/button&gt;
  &lt;/div&gt;
  &lt;div class="offcanvas-body"&gt;Panel content.&lt;/div&gt;
&lt;/div&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="pagination">
                <div class="theory-header">
                    <div>
                        <h4>18. Pagination</h4>
                    </div>
                    <div class="theory-badge">CSS COMPONENT</div>
                </div>
                <div class="theory-body">
                    <p>Pagination divides a large collection of records into pages. It provides controls that let users move between page numbers, previous pages, and next pages.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Pagination preview</strong><span>PAGE NAVIGATION</span></div>
                        </div>
                        <nav aria-label="Example pagination">
                            <ul class="pagination mb-0">
                                <li class="page-item disabled"><a class="page-link" href="#pagination" tabindex="-1" aria-disabled="true">Previous</a></li>
                                <li class="page-item active" aria-current="page"><a class="page-link" href="#pagination">1</a></li>
                                <li class="page-item"><a class="page-link" href="#pagination">2</a></li>
                                <li class="page-item"><a class="page-link" href="#pagination">3</a></li>
                                <li class="page-item"><a class="page-link" href="#pagination">Next</a></li>
                            </ul>
                        </nav>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Pagination structure</strong><span>HTML</span></div>
                        <pre><code>&lt;nav aria-label="Page navigation"&gt;
  &lt;ul class="pagination"&gt;
    &lt;li class="page-item"&gt;&lt;a class="page-link" href="#"&gt;Previous&lt;/a&gt;&lt;/li&gt;
    &lt;li class="page-item active"&gt;&lt;a class="page-link" href="#"&gt;1&lt;/a&gt;&lt;/li&gt;
    &lt;li class="page-item"&gt;&lt;a class="page-link" href="#"&gt;2&lt;/a&gt;&lt;/li&gt;
    &lt;li class="page-item"&gt;&lt;a class="page-link" href="#"&gt;Next&lt;/a&gt;&lt;/li&gt;
  &lt;/ul&gt;
&lt;/nav&gt;</code></pre>
                    </div>
                    <p>Bootstrap styles the controls, but the developer must implement the actual page-changing logic or connect the links to server-side pagination.</p>
                </div>
            </section>

            <section class="theory-card" id="placeholders">
                <div class="theory-header">
                    <div>
                        <h4>19. Placeholders</h4>
                    </div>
                    <div class="theory-badge">CSS COMPONENT</div>
                </div>
                <div class="theory-body">
                    <p>Placeholders represent content that is still loading. They help communicate that information will appear shortly and can reduce the feeling of an empty page.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Placeholder preview</strong><span>LOADING STATE</span></div>
                        </div>
                        <div class="card">
                            <div class="card-body"><span class="placeholder col-6"></span>
                                <p class="card-text mt-3"><span class="placeholder col-7"></span><span class="placeholder col-4"></span><span class="placeholder col-4"></span><span class="placeholder col-6"></span><span class="placeholder col-8"></span></p><a class="btn btn-primary disabled placeholder col-4" aria-disabled="true"></a>
                            </div>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Placeholder markup</strong><span>HTML</span></div>
                        <pre><code>&lt;span class="placeholder col-6"&gt;&lt;/span&gt;
&lt;span class="placeholder col-4"&gt;&lt;/span&gt;
&lt;span class="placeholder col-8"&gt;&lt;/span&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="popovers">
                <div class="theory-header">
                    <div>
                        <h4>20. Popovers</h4>
                    </div>
                    <div class="theory-badge">INTERACTIVE + POPPER</div>
                </div>
                <div class="theory-body">
                    <p>Popovers display a small title and content panel near a trigger. They are useful for brief additional information. Popovers require Bootstrap JavaScript and Popper.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Working popover preview</strong><span>CLICK TO DISPLAY</span></div>
                        </div>
                        <button type="button" class="btn btn-lg btn-danger" data-bs-toggle="popover" title="Popover title" data-bs-content="This content is displayed in a Bootstrap popover.">Click for popover</button>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Popover trigger</strong><span>HTML + JAVASCRIPT</span></div>
                        <pre><code>&lt;button type="button" class="btn btn-primary"
        data-bs-toggle="popover"
        title="Helpful information"
        data-bs-content="Additional details appear here."&gt;
  Show popover
&lt;/button&gt;

&lt;script&gt;
  const popoverTriggerList =
    document.querySelectorAll('[data-bs-toggle="popover"]');
  [...popoverTriggerList].forEach(element =&gt; {
    new bootstrap.Popover(element);
  });
&lt;/script&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="progress">
                <div class="theory-header">
                    <div>
                        <h4>21. Progress</h4>
                    </div>
                    <div class="theory-badge">CSS COMPONENT</div>
                </div>
                <div class="theory-body">
                    <p>Progress bars show the completion level of a task or process. Their width represents the percentage completed. The application must update the width and accessible values when progress changes.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Progress bar examples</strong><span>COMPLETION LEVELS</span></div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1"><span>Reading</span><span>25%</span></div>
                            <div class="progress" role="progressbar" aria-label="Reading progress" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar" style="width:25%">25%</div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1"><span>Laboratory</span><span>60%</span></div>
                            <div class="progress" role="progressbar" aria-label="Laboratory progress" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-success" style="width:60%">60%</div>
                            </div>
                        </div>
                        <div>
                            <div class="d-flex justify-content-between mb-1"><span>Final project</span><span>90%</span></div>
                            <div class="progress" role="progressbar" aria-label="Final project progress" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-warning text-dark" style="width:90%">90%</div>
                            </div>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Progress bar markup</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="progress" role="progressbar"
     aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"&gt;
  &lt;div class="progress-bar" style="width:70%"&gt;70%&lt;/div&gt;
&lt;/div&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="scrollspy">
                <div class="theory-header">
                    <div>
                        <h4>22. Scrollspy</h4>
                    </div>
                    <div class="theory-badge">INTERACTIVE SCROLL</div>
                </div>
                <div class="theory-body">
                    <p>Scrollspy automatically updates navigation link states based on the section currently visible in a scrollable area. It is useful for long pages with section navigation.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Working scrollspy preview</strong><span>SCROLL INSIDE THE PANEL</span></div>
                        </div>
                        <div class="bs-scrollspy-demo border rounded" data-bs-spy="scroll" data-bs-target="#scrollspyNav" data-bs-smooth-scroll="true" tabindex="0">
                            <nav id="scrollspyNav" class="nav nav-pills flex-column p-2 border-bottom"><a class="nav-link active" href="#spy-one">Section one</a><a class="nav-link" href="#spy-two">Section two</a><a class="nav-link" href="#spy-three">Section three</a></nav>
                            <div class="p-3">
                                <h5 id="spy-one">Section one</h5>
                                <p>Scrollspy watches the scroll position and updates the active navigation item.</p>
                                <p>Keep scrolling to see the next section become active.</p>
                                <hr>
                                <h5 id="spy-two">Section two</h5>
                                <p>This is the second section in the scrollable demonstration area.</p>
                                <p>Its navigation item becomes active as this section enters the observed area.</p>
                                <hr>
                                <h5 id="spy-three">Section three</h5>
                                <p>This is the final section of the scrollspy demonstration.</p>
                                <p>The active state helps users identify their current location.</p>
                            </div>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Scrollspy attributes</strong><span>HTML</span></div>
                        <pre><code>&lt;div data-bs-spy="scroll"
     data-bs-target="#sectionNavigation"
     tabindex="0"&gt;
  &lt;nav id="sectionNavigation"&gt;
    &lt;a href="#partOne"&gt;Part one&lt;/a&gt;
    &lt;a href="#partTwo"&gt;Part two&lt;/a&gt;
  &lt;/nav&gt;
  &lt;section id="partOne"&gt;...&lt;/section&gt;
  &lt;section id="partTwo"&gt;...&lt;/section&gt;
&lt;/div&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="spinners">
                <div class="theory-header">
                    <div>
                        <h4>23. Spinners</h4>
                    </div>
                    <div class="theory-badge">CSS COMPONENT</div>
                </div>
                <div class="theory-body">
                    <p>Spinners indicate that an operation is in progress, such as loading data or submitting a request. They should be paired with understandable status text for accessibility.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Spinner previews</strong><span>LOADING INDICATORS</span></div>
                        </div>
                        <div class="bs-preview-row align-items-center">
                            <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>
                            <div class="spinner-grow text-success" role="status"><span class="visually-hidden">Loading...</span></div><button class="btn btn-primary" type="button" disabled><span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Loading...</button>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Spinner markup</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="spinner-border text-primary" role="status"&gt;
  &lt;span class="visually-hidden"&gt;Loading...&lt;/span&gt;
&lt;/div&gt;

&lt;div class="spinner-grow text-success" role="status"&gt;
  &lt;span class="visually-hidden"&gt;Loading...&lt;/span&gt;
&lt;/div&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="toasts">
                <div class="theory-header">
                    <div>
                        <h4>24. Toasts</h4>
                    </div>
                    <div class="theory-badge">INTERACTIVE</div>
                </div>
                <div class="theory-body">
                    <p>Toasts are lightweight notification messages that appear temporarily, often near a corner of the screen. They are useful for brief feedback such as "Saved" or "Message sent".</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Working toast preview</strong><span>SHOW A NOTIFICATION</span></div>
                        </div>
                        <button type="button" class="btn btn-primary" id="showLessonToast">Show toast notification</button>
                        <div class="bs-toast-stage mt-3">
                            <div class="toast" id="lessonToast" role="alert" aria-live="assertive" aria-atomic="true">
                                <div class="toast-header"><span class="bs-toast-dot me-2"></span><strong class="me-auto">TechLearn</strong><small>Just now</small><button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button></div>
                                <div class="toast-body">Your activity has been saved successfully.</div>
                            </div>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Toast JavaScript</strong><span>HTML + JAVASCRIPT</span></div>
                        <pre><code>&lt;div class="toast" id="myToast" role="alert"&gt;
  &lt;div class="toast-header"&gt;
    &lt;strong class="me-auto"&gt;Notification&lt;/strong&gt;
    &lt;button class="btn-close" data-bs-dismiss="toast"&gt;&lt;/button&gt;
  &lt;/div&gt;
  &lt;div class="toast-body"&gt;Saved successfully.&lt;/div&gt;
&lt;/div&gt;

&lt;script&gt;
  const toastElement = document.getElementById('myToast');
  const toast = new bootstrap.Toast(toastElement);
  toast.show();
&lt;/script&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="tooltips">
                <div class="theory-header">
                    <div>
                        <h4>25. Tooltips</h4>
                    </div>
                    <div class="theory-badge">INTERACTIVE + POPPER</div>
                </div>
                <div class="theory-body">
                    <p>Tooltips show short labels when a user hovers over, focuses on, or activates an element. They are useful for brief hints, but important information should remain visible in the page content.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Working tooltip preview</strong><span>HOVER OR FOCUS THE BUTTON</span></div>
                        </div>
                        <button type="button" class="btn btn-secondary" data-bs-toggle="tooltip" data-bs-placement="top" title="This is a Bootstrap tooltip.">Hover or focus me</button>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Tooltip initialization</strong><span>HTML + JAVASCRIPT</span></div>
                        <pre><code>&lt;button type="button" class="btn btn-secondary"
        data-bs-toggle="tooltip"
        title="Helpful short description"&gt;
  Hover over me
&lt;/button&gt;

&lt;script&gt;
  const tooltipElements =
    document.querySelectorAll('[data-bs-toggle="tooltip"]');
  tooltipElements.forEach(element =&gt; {
    new bootstrap.Tooltip(element);
  });
&lt;/script&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="practice">
                <div class="theory-header">
                    <div>
                        <h4>26. Start Coding in Visual Studio Code</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-code-square"></i> HANDS-ON</div>
                </div>
                <div class="theory-body">
                    <p>Create a new file named <code>bootstrap_components_practice.html</code> in your project folder. This starter template loads Bootstrap CSS and the JavaScript bundle from the CDN.</p>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Starter HTML document</strong><span>HTML — VS CODE</span></div>
                        <pre><code>&lt;!doctype html&gt;
&lt;html lang="en"&gt;
&lt;head&gt;
  &lt;meta charset="utf-8"&gt;
  &lt;meta name="viewport" content="width=device-width, initial-scale=1"&gt;
  &lt;title&gt;Bootstrap Components Practice&lt;/title&gt;
  &lt;link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
        rel="stylesheet"&gt;
&lt;/head&gt;
&lt;body&gt;

  &lt;main class="container py-4"&gt;
    &lt;h1&gt;My Components Page&lt;/h1&gt;
    &lt;div class="alert alert-info" role="alert"&gt;
      Welcome to my page!
    &lt;/div&gt;

    &lt;div class="card" style="max-width: 25rem;"&gt;
      &lt;div class="card-body"&gt;
        &lt;h5 class="card-title"&gt;My First Card&lt;/h5&gt;
        &lt;p class="card-text"&gt;This card uses Bootstrap.&lt;/p&gt;
        &lt;button class="btn btn-primary" type="button"
                data-bs-toggle="modal" data-bs-target="#practiceModal"&gt;
          Open details
        &lt;/button&gt;
      &lt;/div&gt;
    &lt;/div&gt;
  &lt;/main&gt;

  &lt;div class="modal fade" id="practiceModal" tabindex="-1"
       aria-labelledby="practiceModalLabel" aria-hidden="true"&gt;
    &lt;div class="modal-dialog"&gt;
      &lt;div class="modal-content"&gt;
        &lt;div class="modal-header"&gt;
          &lt;h5 class="modal-title" id="practiceModalLabel"&gt;Details&lt;/h5&gt;
          &lt;button type="button" class="btn-close"
                  data-bs-dismiss="modal" aria-label="Close"&gt;&lt;/button&gt;
        &lt;/div&gt;
        &lt;div class="modal-body"&gt;This is a working modal.&lt;/div&gt;
      &lt;/div&gt;
    &lt;/div&gt;
  &lt;/div&gt;

  &lt;script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"&gt;&lt;/script&gt;
&lt;/body&gt;
&lt;/html&gt;</code></pre>
                    </div>
                    <h5>Practice tasks</h5>
                    <ol class="numbered-list">
                        <li>Add a breadcrumb above the page heading.</li>
                        <li>Create three course cards and use badges to show their status.</li>
                        <li>Add a dropdown containing at least three links.</li>
                        <li>Add a tab section with three tabs.</li>
                        <li>Create an accordion with two questions.</li>
                        <li>Add a toast notification and a tooltip.</li>
                        <li>Test every interactive component in your browser.</li>
                    </ol>
                    <div class="concept-box"><strong>Submission</strong><span>Submit your HTML file and a screenshot of the completed page. Demonstrate at least three JavaScript-powered components, such as a dropdown, modal, toast, or accordion.</span></div>
                </div>
            </section>

            <section class="theory-card" id="review">
                <div class="theory-header">
                    <div>
                        <h4>27. Review Questions</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-patch-question"></i> SELF-ASSESSMENT</div>
                </div>
                <div class="theory-body">
                    <p>Answer each question before revealing the suggested answer.</p>
                    <div class="review-question-list">
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>1. What is a Bootstrap component?</strong></div>
                            <div class="review-answer" hidden>A reusable interface pattern made with HTML structure, Bootstrap classes, and sometimes JavaScript behavior.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>2. What is the difference between a badge and an alert?</strong></div>
                            <div class="review-answer" hidden>A badge is a compact label or status indicator, while an alert displays a larger feedback or information message.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>3. What is the purpose of a breadcrumb?</strong></div>
                            <div class="review-answer" hidden>It shows the user's location within a website's page hierarchy and provides links to parent pages.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>4. What does a carousel do?</strong></div>
                            <div class="review-answer" hidden>It cycles through a series of slides, often with controls and indicators.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>5. What is the difference between collapse and offcanvas?</strong></div>
                            <div class="review-answer" hidden>Collapse expands or hides content in its place, while offcanvas displays a panel that slides in from the edge of the viewport.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>6. Why does a dropdown need Popper?</strong></div>
                            <div class="review-answer" hidden>Popper helps calculate and position the dropdown menu relative to its trigger.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>7. What is the purpose of the data-bs-toggle attribute?</strong></div>
                            <div class="review-answer" hidden>It identifies a Bootstrap JavaScript component behavior to activate from an element, such as dropdown, modal, collapse, or tab.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>8. What is the difference between a toast and a modal?</strong></div>
                            <div class="review-answer" hidden>A toast is a lightweight notification that appears temporarily, while a modal is a dialog overlay that requires focused user attention.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>9. Why must tooltips and popovers be initialized?</strong></div>
                            <div class="review-answer" hidden>Unlike many data API components, tooltips and popovers must be initialized through JavaScript before they display their interactive content.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>10. Does Bootstrap pagination automatically load another page?</strong></div>
                            <div class="review-answer" hidden>No. Bootstrap provides the visual styling. The developer must connect the controls to actual navigation or pagination logic.</div>
                        </article>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="references">
                <div class="theory-header">
                    <div>
                        <h4>28. Official References</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-book"></i> DOCUMENTATION</div>
                </div>
                <div class="theory-body">
                    <p>The examples in this lesson follow the Bootstrap 5.3 documentation. Use the official component pages to explore additional options, accessibility attributes, and configuration settings.</p>
                    <ol class="numbered-list">
                        <li><a href="https://getbootstrap.com/docs/5.3/components/accordion/" target="_blank" rel="noopener">Accordion</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/components/alerts/" target="_blank" rel="noopener">Alerts</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/components/badge/" target="_blank" rel="noopener">Badges</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/components/breadcrumb/" target="_blank" rel="noopener">Breadcrumb</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/components/buttons/" target="_blank" rel="noopener">Buttons</a> and <a href="https://getbootstrap.com/docs/5.3/components/button-group/" target="_blank" rel="noopener">Button group</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/components/card/" target="_blank" rel="noopener">Cards</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/components/carousel/" target="_blank" rel="noopener">Carousel</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/components/close-button/" target="_blank" rel="noopener">Close button</a> and <a href="https://getbootstrap.com/docs/5.3/components/collapse/" target="_blank" rel="noopener">Collapse</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/components/dropdowns/" target="_blank" rel="noopener">Dropdowns</a> and <a href="https://getbootstrap.com/docs/5.3/components/list-group/" target="_blank" rel="noopener">List group</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/components/modal/" target="_blank" rel="noopener">Modal</a> and <a href="https://getbootstrap.com/docs/5.3/components/navbar/" target="_blank" rel="noopener">Navbar</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/components/navs-tabs/" target="_blank" rel="noopener">Navs and tabs</a> and <a href="https://getbootstrap.com/docs/5.3/components/offcanvas/" target="_blank" rel="noopener">Offcanvas</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/components/pagination/" target="_blank" rel="noopener">Pagination</a> and <a href="https://getbootstrap.com/docs/5.3/components/placeholders/" target="_blank" rel="noopener">Placeholders</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/components/popovers/" target="_blank" rel="noopener">Popovers</a> and <a href="https://getbootstrap.com/docs/5.3/components/progress/" target="_blank" rel="noopener">Progress</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/components/scrollspy/" target="_blank" rel="noopener">Scrollspy</a>, <a href="https://getbootstrap.com/docs/5.3/components/spinners/" target="_blank" rel="noopener">Spinners</a>, <a href="https://getbootstrap.com/docs/5.3/components/toasts/" target="_blank" rel="noopener">Toasts</a>, and <a href="https://getbootstrap.com/docs/5.3/components/tooltips/" target="_blank" rel="noopener">Tooltips</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/getting-started/javascript/" target="_blank" rel="noopener">Bootstrap JavaScript</a> and <a href="https://getbootstrap.com/docs/5.3/getting-started/introduction/" target="_blank" rel="noopener">Getting started</a></li>
                    </ol>
                    <div class="concept-box"><strong>Next lesson</strong><span>Bootstrap Grid System — learn how containers, rows, and columns organize page content. Responsive breakpoints and responsive web design will follow after the Bootstrap layout foundation.</span></div>
                </div>
            </section>

            <footer class="async-lab-footer">
                <p><strong>Bootstrap Components: Complete Component Guide</strong></p>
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

</body>

</html>