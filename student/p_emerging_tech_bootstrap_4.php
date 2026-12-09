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
                    <h2>Advanced Bootstrap Components and Media Integration</h2>
                    <p>Build richer web interfaces by combining Bootstrap components, forms, image galleries, video and audio media, file previews, and interactive page features. Every major demonstration includes a code pattern students can copy, adapt, and test in Visual Studio Code.</p>
                </div>
            </div>

            <button type="button" class="toc-floating-button" id="tocFloatingButton" aria-controls="table-of-contents" aria-expanded="false"><i class="bi bi-list-ul"></i><span>Contents</span></button>
            <div class="theory-card toc-floating-panel" id="table-of-contents" aria-hidden="true">
                <div class="theory-header">
                    <div>
                        <h4>Advanced Lesson Contents</h4>
                        <p>Navigate through the lesson.</p>
                    </div><button type="button" class="toc-minimize-button" id="tocMinimizeButton" aria-label="Minimize table of contents"><i class="bi bi-chevron-left"></i></button>
                </div>
                <div class="theory-body">
                    <div class="toc-grid">
                        <a href="#overview"><span>01</span><strong>Advanced Components</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#media-sources"><span>02</span><strong>Media Sources</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#images"><span>03</span><strong>Images</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#image-upload"><span>04</span><strong>Image Upload and Preview</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#gallery"><span>05</span><strong>Image Gallery</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#video"><span>06</span><strong>Video</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#audio"><span>07</span><strong>Audio</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#embeds"><span>08</span><strong>Embedded Media</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#advanced-cards"><span>09</span><strong>Advanced Cards</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#forms"><span>10</span><strong>Advanced Forms</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#validation"><span>11</span><strong>Form Validation</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#offcanvas"><span>12</span><strong>Offcanvas Filters</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#modal-gallery"><span>13</span><strong>Media Modal</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#toast-progress"><span>14</span><strong>Toast and Progress</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#dashboard"><span>15</span><strong>Combined Interface</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#advanced-interactions"><span>16</span><strong>Advanced Interactions</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#practice"><span>17</span><strong>VS Code Activity</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#review"><span>18</span><strong>Review Questions</strong><i class="bi bi-arrow-up-right"></i></a>
                        <a href="#references"><span>18</span><strong>References</strong><i class="bi bi-arrow-up-right"></i></a>
                    </div>
                </div>
            </div>

            <section class="theory-card" id="overview">
                <div class="theory-header">
                    <div>
                        <h4>1. What Makes a Component Advanced?</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-layers"></i> ADVANCED UI</div>
                </div>
                <div class="theory-body">
                    <p>Basic Bootstrap components provide individual interface elements. Advanced interfaces combine several components and add application behavior. A course dashboard, for example, may combine navigation, cards, image previews, filters, forms, progress indicators, and notifications.</p>
                    <p>In this lesson, we will focus on composing components into useful interface patterns and adding media from local files or online sources.</p>
                    <div class="bs-advanced-grid">
                        <div><i class="bi bi-images"></i><b>Media-rich pages</b><span>Images, galleries, video, audio, and embeds.</span></div>
                        <div><i class="bi bi-ui-checks"></i><b>Advanced forms</b><span>Input groups, floating labels, and validation.</span></div>
                        <div><i class="bi bi-window-sidebar"></i><b>Interface patterns</b><span>Filters, dialogs, dashboards, and notifications.</span></div>
                        <div><i class="bi bi-code-slash"></i><b>JavaScript behavior</b><span>Preview files, update progress, and respond to actions.</span></div>
                    </div>
                    <div class="concept-box"><strong>Remember</strong><span>Bootstrap provides the interface styling and JavaScript plugins. Your own JavaScript handles application-specific tasks, such as reading a selected file, generating a preview, validating data, and sending files to a server.</span></div>
                </div>
            </section>

            <section class="theory-card" id="media-sources">
                <div class="theory-header">
                    <div>
                        <h4>2. Different Ways to Add Images and Media</h4>
                    </div>
                    <div class="theory-badge">MEDIA SOURCES</div>
                </div>
                <div class="theory-body">
                    <p>Media can come from several places. The method you choose depends on whether the file is part of your project, hosted online, selected by a user, or embedded from another platform.</p>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle bs-lesson-table">
                            <thead>
                                <tr>
                                    <th>Method</th>
                                    <th>Example</th>
                                    <th>When to use it</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Local project file</td>
                                    <td><code>images/campus.jpg</code></td>
                                    <td>Images and media stored inside your project folder.</td>
                                </tr>
                                <tr>
                                    <td>Online URL</td>
                                    <td><code>https://example.com/photo.jpg</code></td>
                                    <td>Media hosted on a website or CDN.</td>
                                </tr>
                                <tr>
                                    <td>User-selected file</td>
                                    <td><code>&lt;input type="file"&gt;</code></td>
                                    <td>Let users select a file from their device.</td>
                                </tr>
                                <tr>
                                    <td>Embedded media</td>
                                    <td><code>&lt;iframe&gt;</code></td>
                                    <td>Display a supported external video or media player.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Suggested project folder</strong><span>VISUAL STUDIO CODE</span></div>
                        </div>
                        <div class="bs-folder-tree">
                            <div><i class="bi bi-folder-fill"></i><b>bootstrap-advanced/</b></div>
                            <div class="indent"><i class="bi bi-filetype-html"></i> index.html</div>
                            <div class="indent"><i class="bi bi-folder-fill"></i><b>css/</b></div>
                            <div class="indent2"><i class="bi bi-filetype-css"></i> style.css</div>
                            <div class="indent"><i class="bi bi-folder-fill"></i><b>js/</b></div>
                            <div class="indent2"><i class="bi bi-filetype-js"></i> app.js</div>
                            <div class="indent"><i class="bi bi-folder-fill"></i><b>images/</b></div>
                            <div class="indent2"><i class="bi bi-file-image"></i> campus.jpg</div>
                            <div class="indent2"><i class="bi bi-file-image"></i> laboratory.png</div>
                            <div class="indent"><i class="bi bi-folder-fill"></i><b>media/</b></div>
                            <div class="indent2"><i class="bi bi-file-earmark-play"></i> demonstration.mp4</div>
                            <div class="indent2"><i class="bi bi-file-earmark-music"></i> audio-intro.mp3</div>
                        </div>
                    </div>
                    <h5>Important path examples</h5>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Local media paths</strong><span>HTML</span></div>
                        <pre><code>&lt;!-- Image stored in the images folder --&gt;
&lt;img src="images/campus.jpg" alt="University campus"&gt;

&lt;!-- Video stored in the media folder --&gt;
&lt;video controls&gt;
  &lt;source src="media/demonstration.mp4" type="video/mp4"&gt;
&lt;/video&gt;

&lt;!-- Audio stored in the media folder --&gt;
&lt;audio controls&gt;
  &lt;source src="media/audio-intro.mp3" type="audio/mpeg"&gt;
&lt;/audio&gt;</code></pre>
                    </div>
                    <p class="topic-demo-note">A local path is relative to the HTML file. Check spelling, file extensions, and folder names. For a production website, use an appropriate server or storage service for uploaded files.</p>
                </div>
            </section>

            <section class="theory-card" id="images">
                <div class="theory-header">
                    <div>
                        <h4>3. Working with Images</h4>
                    </div>
                    <div class="theory-badge">IMAGE UTILITIES</div>
                </div>
                <div class="theory-body">
                    <p>Bootstrap provides image classes and utilities that help images fit within layouts. Use <code>.img-fluid</code> to make an image scale with its parent container. Use <code>.rounded</code>, <code>.rounded-circle</code>, and <code>.img-thumbnail</code> to change its appearance.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Image style examples</strong><span>RESPONSIVE IMAGE STYLES</span></div>
                        </div>
                        <div class="row g-3">
                            <div class="col-sm-6"><img class="img-fluid rounded bs-demo-image" src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=800&auto=format&fit=crop" alt="Modern collaborative workspace"><small class="d-block mt-2">Responsive and rounded image</small></div>
                            <div class="col-sm-6"><img class="img-fluid img-thumbnail bs-demo-image" src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=800&auto=format&fit=crop" alt="Person working on a laptop"><small class="d-block mt-2">Thumbnail image</small></div>
                        </div>
                        <div class="d-flex align-items-center gap-3 mt-3"><img class="rounded-circle bs-avatar" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=200&auto=format&fit=crop" alt="Portrait example"><span>Rounded-circle image for an avatar or profile.</span></div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Image classes</strong><span>HTML</span></div>
                        <pre><code>&lt;img src="images/campus.jpg"
     class="img-fluid rounded"
     alt="University campus"&gt;

&lt;img src="images/profile.jpg"
     class="rounded-circle"
     width="100" height="100"
     alt="Profile photo"&gt;

&lt;img src="images/lab.jpg"
     class="img-thumbnail"
     alt="Laboratory equipment"&gt;</code></pre>
                    </div>
                    <h5>Control image cropping with object-fit</h5>
                    <p>When images need to occupy equal-sized spaces, use the CSS <code>object-fit</code> property. Bootstrap 5.3 also provides object-fit utilities such as <code>.object-fit-cover</code> and <code>.object-fit-contain</code>.</p>
                    <div class="topic-demo">
                        <div class="row g-3">
                            <div class="col-6"><img class="w-100 bs-fit-image object-fit-cover rounded" src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=700&auto=format&fit=crop" alt="Object fit cover example"><small class="d-block mt-2">object-fit-cover</small></div>
                            <div class="col-6">
                                <div class="bs-contain-box"><img class="w-100 h-100 object-fit-contain" src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=700&auto=format&fit=crop" alt="Object fit contain example"></div><small class="d-block mt-2">object-fit-contain</small>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="image-upload">
                <div class="theory-header">
                    <div>
                        <h4>4. Selecting and Previewing Images</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-upload"></i> FILE INPUT + JAVASCRIPT</div>
                </div>
                <div class="theory-body">
                    <p>A file input allows a user to select a file from their device. JavaScript can read the selected file and display a temporary preview before it is submitted.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Try the image preview</strong><span>SELECT AN IMAGE FROM YOUR DEVICE</span></div>
                        </div>
                        <label for="lessonImageInput" class="form-label">Choose an image file</label>
                        <input class="form-control" type="file" id="lessonImageInput" accept="image/*" multiple>
                        <div class="form-text">Select one or more image files. This demonstration previews them in your browser only.</div>
                        <div id="lessonImagePreview" class="bs-upload-preview mt-3">
                            <div class="bs-empty-preview"><i class="bi bi-images"></i><span>Your selected image previews will appear here.</span></div>
                        </div>
                        <div id="lessonImageStatus" class="small mt-2" aria-live="polite"></div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>HTML file input</strong><span>HTML</span></div>
                        <pre><code>&lt;label for="photo" class="form-label"&gt;Choose an image&lt;/label&gt;
&lt;input type="file" class="form-control" id="photo"
       accept="image/*" multiple&gt;
&lt;div id="preview"&gt;&lt;/div&gt;</code></pre>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Preview selected images</strong><span>JAVASCRIPT</span></div>
                        <pre><code>const input = document.getElementById("photo");
const preview = document.getElementById("preview");

input.addEventListener("change", () =&gt; {
  preview.innerHTML = "";

  [...input.files].forEach(file =&gt; {
    if (!file.type.startsWith("image/")) return;

    const imageURL = URL.createObjectURL(file);
    const image = document.createElement("img");

    image.src = imageURL;
    image.alt = file.name;
    image.className = "img-thumbnail";

    preview.appendChild(image);
  });
});</code></pre>
                    </div>
                    <div class="concept-box"><strong>Important: preview is not an upload</strong><span>URL.createObjectURL() creates a temporary browser URL. It does not send the file to a server or save it permanently. To store uploads, create a backend endpoint (for example, PHP) that validates the file, checks its size and type, assigns a safe filename, and saves it in an approved storage location.</span></div>
                </div>
            </section>

            <section class="theory-card" id="gallery">
                <div class="theory-header">
                    <div>
                        <h4>5. Image Gallery with Bootstrap Grid and Modal</h4>
                    </div>
                    <div class="theory-badge">ADVANCED COMBINATION</div>
                </div>
                <div class="theory-body">
                    <p>A gallery combines responsive columns, images, cards, and a modal. In this example, selecting an image opens a larger version in a Bootstrap modal.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Interactive image gallery</strong><span>CLICK AN IMAGE TO ENLARGE</span></div>
                        </div>
                        <div class="row g-3 bs-gallery">
                            <div class="col-6 col-md-4"><button class="bs-gallery-button" type="button" data-gallery-src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=1400&auto=format&fit=crop" data-gallery-alt="Collaborative workspace"><img src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=600&auto=format&fit=crop" alt="Collaborative workspace"><span>Workspace</span></button></div>
                            <div class="col-6 col-md-4"><button class="bs-gallery-button" type="button" data-gallery-src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=1400&auto=format&fit=crop" data-gallery-alt="Laptop and digital work"><img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600&auto=format&fit=crop" alt="Laptop and digital work"><span>Technology</span></button></div>
                            <div class="col-6 col-md-4"><button class="bs-gallery-button" type="button" data-gallery-src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=1400&auto=format&fit=crop" data-gallery-alt="Students studying together"><img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=600&auto=format&fit=crop" alt="Students studying together"><span>Learning</span></button></div>
                        </div>
                        <div class="modal fade" id="lessonImageModal" tabindex="-1" aria-labelledby="lessonImageModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="lessonImageModalLabel">Image preview</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center"><img id="lessonModalImage" class="img-fluid rounded" src="" alt=""></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Complete clickable gallery with modal</strong><span>HTML + JAVASCRIPT</span></div>
                        <pre><code>&lt;div class="row g-3"&gt;
  &lt;div class="col-6 col-md-4"&gt;
    &lt;button class="btn p-0" data-bs-toggle="modal"
            data-bs-target="#photoModal"
            data-photo="images/photo-one-large.jpg"&gt;
      &lt;img src="images/photo-one.jpg" class="img-fluid rounded"
           alt="Campus building"&gt;
    &lt;/button&gt;
  &lt;/div&gt;
&lt;/div&gt;

&lt;div class="modal fade" id="photoModal" tabindex="-1"
     aria-hidden="true"&gt;
  &lt;div class="modal-dialog modal-lg modal-dialog-centered"&gt;
    &lt;div class="modal-content"&gt;
      &lt;div class="modal-body"&gt;
        &lt;img id="largePhoto" class="img-fluid" alt="Large preview"&gt;
      &lt;/div&gt;
    &lt;/div&gt;
  &lt;/div&gt;
&lt;/div&gt;

&lt;script&gt;
const photoModal = document.getElementById("photoModal");
photoModal.addEventListener("show.bs.modal", event =&gt; {
  const trigger = event.relatedTarget;
  document.getElementById("largePhoto").src =
    trigger.getAttribute("data-photo");
});
&lt;/script&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="video">
                <div class="theory-header">
                    <div>
                        <h4>6. Adding Video</h4>
                    </div>
                    <div class="theory-badge">HTML5 MEDIA</div>
                </div>
                <div class="theory-body">
                    <p>The HTML <code>&lt;video&gt;</code> element displays a video file. The <code>controls</code> attribute provides playback controls. Use <code>width: 100%</code> or Bootstrap's width utilities to make it fit its container.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Video preview</strong><span>SELECT A VIDEO FILE</span></div>
                        </div>
                        <input class="form-control mb-3" type="file" id="lessonVideoInput" accept="video/*">
                        <video id="lessonVideoPreview" class="w-100 rounded bs-media-player" controls preload="metadata" aria-label="Selected video preview"></video>
                        <div class="form-text" id="lessonVideoStatus">Choose a video file to preview it here. Supported formats depend on the browser.</div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Video from your project folder</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="ratio ratio-16x9"&gt;
  &lt;video controls poster="images/video-cover.jpg"&gt;
    &lt;source src="media/demo.mp4" type="video/mp4"&gt;
    Your browser does not support HTML video.
  &lt;/video&gt;
&lt;/div&gt;</code></pre>
                    </div>
                    <p>Use the <code>poster</code> attribute to show a cover image before playback. The <code>ratio ratio-16x9</code> helper maintains a widescreen display area.</p>
                </div>
            </section>

            <section class="theory-card" id="audio">
                <div class="theory-header">
                    <div>
                        <h4>7. Adding Audio</h4>
                    </div>
                    <div class="theory-badge">HTML5 MEDIA</div>
                </div>
                <div class="theory-body">
                    <p>The HTML <code>&lt;audio&gt;</code> element allows a browser to play audio files such as MP3 or OGG, depending on browser support.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Audio preview</strong><span>SELECT AN AUDIO FILE</span></div>
                        </div>
                        <input class="form-control mb-3" type="file" id="lessonAudioInput" accept="audio/*">
                        <audio id="lessonAudioPreview" class="w-100" controls aria-label="Selected audio preview"></audio>
                        <div class="form-text" id="lessonAudioStatus">Choose an audio file to preview it here.</div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Audio player with source fallback</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="card p-3"&gt;
  &lt;h5&gt;Lecture audio&lt;/h5&gt;
  &lt;audio controls preload="metadata" class="w-100"&gt;
    &lt;source src="media/lecture-intro.mp3" type="audio/mpeg"&gt;
    &lt;source src="media/lecture-intro.ogg" type="audio/ogg"&gt;
    Your browser does not support audio playback.
  &lt;/audio&gt;
&lt;/div&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="embeds">
                <div class="theory-header">
                    <div>
                        <h4>8. Embedding External Media</h4>
                    </div>
                    <div class="theory-badge">IFRAME + RATIO</div>
                </div>
                <div class="theory-body">
                    <p>An <code>&lt;iframe&gt;</code> can display content from another website when that service allows embedding. Bootstrap's <code>.ratio</code> helper keeps the embedded area responsive.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Responsive embedded video example</strong><span>16:9 RATIO</span></div>
                        </div>
                        <div class="ratio ratio-16x9 rounded overflow-hidden"><iframe src="https://www.youtube-nocookie.com/embed/ysz5S6PUM-U" title="Example embedded video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Responsive iframe</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="ratio ratio-16x9"&gt;
  &lt;iframe
    src="https://www.youtube-nocookie.com/embed/VIDEO_ID"
    title="Video title"
    loading="lazy"
    referrerpolicy="strict-origin-when-cross-origin"
    allow="accelerometer; autoplay; encrypted-media; picture-in-picture"
    allowfullscreen&gt;
  &lt;/iframe&gt;
&lt;/div&gt;</code></pre>
                    </div>
                    <div class="concept-box"><strong>Embedding restrictions</strong><span>Not every website allows its pages or media to be embedded. Use the platform's official embed option, respect copyright and permissions, and provide a descriptive iframe title.</span></div>
                </div>
            </section>

            <section class="theory-card" id="advanced-cards">
                <div class="theory-header">
                    <div>
                        <h4>9. Advanced Cards and Media Objects</h4>
                    </div>
                    <div class="theory-badge">COMPONENT COMPOSITION</div>
                </div>
                <div class="theory-body">
                    <p>Cards become more useful when combined with images, badges, overlays, action buttons, and responsive columns. Bootstrap does not require a separate media-object component; use grid, flex utilities, and cards to compose this pattern.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Media card examples</strong><span>IMAGE + CONTENT + ACTION</span></div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <article class="card h-100 overflow-hidden"><img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=900&auto=format&fit=crop" class="card-img-top bs-card-image" alt="Students studying">
                                    <div class="card-body"><span class="badge text-bg-success mb-2">Available</span>
                                        <h5 class="card-title">Learning Resources</h5>
                                        <p class="card-text">Organize images and learning materials into a clear content card.</p><a href="#practice" class="btn btn-primary">Explore</a>
                                    </div>
                                </article>
                            </div>
                            <div class="col-md-6">
                                <article class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex gap-3"><img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=200&auto=format&fit=crop" class="rounded-circle bs-avatar" alt="Profile portrait">
                                            <div>
                                                <h5 class="card-title mb-1">Student Profile</h5><span class="badge text-bg-primary">Active learner</span>
                                                <p class="card-text mt-2 mb-0">A compact media card combines a thumbnail, heading, status, and short description.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">Profile summary</div>
                                </article>
                            </div>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Responsive media card</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="card h-100"&gt;
  &lt;img src="images/course.jpg" class="card-img-top"
       alt="Course image"&gt;
  &lt;div class="card-body"&gt;
    &lt;span class="badge text-bg-success"&gt;Available&lt;/span&gt;
    &lt;h5 class="card-title mt-2"&gt;Course title&lt;/h5&gt;
    &lt;p class="card-text"&gt;Course description.&lt;/p&gt;
    &lt;a href="#" class="btn btn-primary"&gt;Explore&lt;/a&gt;
  &lt;/div&gt;
&lt;/div&gt;</code></pre>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="forms">
                <div class="theory-header">
                    <div>
                        <h4>10. Advanced Forms: Input Groups and Floating Labels</h4>
                    </div>
                    <div class="theory-badge">FORM CONTROLS</div>
                </div>
                <div class="theory-body">
                    <p>Bootstrap forms can combine labels, inputs, buttons, select controls, and help text. Input groups attach text or buttons to an input. Floating labels place the label within the input area until the user enters a value.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Input group preview</strong><span>ADD-ONS AND INPUTS</span></div>
                        </div>
                        <label for="demoUsername" class="form-label">Username</label>
                        <div class="input-group mb-3"><span class="input-group-text">@</span><input type="text" class="form-control" id="demoUsername" placeholder="username"><span class="input-group-text">.edu</span></div>
                        <div class="topic-demo-heading mt-4">
                            <div><strong>Floating label preview</strong><span>LABEL INSIDE THE FIELD</span></div>
                        </div>
                        <div class="form-floating mb-3"><input type="email" class="form-control" id="demoFloatingEmail" placeholder="name@example.com"><label for="demoFloatingEmail">Email address</label></div>
                        <div class="form-floating"><textarea class="form-control" placeholder="Write a message" id="demoFloatingMessage" style="height:110px"></textarea><label for="demoFloatingMessage">Message</label></div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Input group and floating label</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="input-group mb-3"&gt;
  &lt;span class="input-group-text"&gt;@&lt;/span&gt;
  &lt;input type="text" class="form-control"
         placeholder="Username"&gt;
&lt;/div&gt;

&lt;div class="form-floating"&gt;
  &lt;input type="email" class="form-control"
         id="email" placeholder="name@example.com"&gt;
  &lt;label for="email"&gt;Email address&lt;/label&gt;
&lt;/div&gt;</code></pre>
                    </div>
                </div>
                <div class="code-example">
                    <div class="code-example-heading"><strong>Complete input group and floating-label form</strong><span>HTML</span></div>
                    <pre><code>&lt;form&gt;
  &lt;label for="emailAddress" class="form-label"&gt;Email address&lt;/label&gt;
  &lt;div class="input-group mb-3"&gt;
    &lt;span class="input-group-text"&gt;@&lt;/span&gt;
    &lt;input type="email" id="emailAddress" class="form-control"
           placeholder="student@example.com" required&gt;
  &lt;/div&gt;

  &lt;div class="form-floating mb-3"&gt;
    &lt;textarea class="form-control" id="message"
              placeholder="Write a message" style="height:110px"&gt;&lt;/textarea&gt;
    &lt;label for="message"&gt;Message&lt;/label&gt;
  &lt;/div&gt;

  &lt;button class="btn btn-primary" type="submit"&gt;Submit&lt;/button&gt;
&lt;/form&gt;</code></pre>
                </div>
            </section>

            <section class="theory-card" id="validation">
                <div class="theory-header">
                    <div>
                        <h4>11. Form Validation with Bootstrap</h4>
                    </div>
                    <div class="theory-badge">HTML + JAVASCRIPT</div>
                </div>
                <div class="theory-body">
                    <p>Form validation checks whether the user has provided acceptable information before a form is processed. Bootstrap provides validation styles that can be combined with the browser's built-in constraint validation API.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Try the form validation</strong><span>SUBMIT WITH MISSING OR INVALID VALUES</span></div>
                        </div>
                        <form class="row g-3 needs-validation" id="lessonValidationForm" novalidate>
                            <div class="col-md-6"><label for="validationName" class="form-label">Full name</label><input type="text" class="form-control" id="validationName" required>
                                <div class="invalid-feedback">Please enter your name.</div>
                            </div>
                            <div class="col-md-6"><label for="validationEmail" class="form-label">Email</label><input type="email" class="form-control" id="validationEmail" required>
                                <div class="invalid-feedback">Enter a valid email address.</div>
                            </div>
                            <div class="col-12"><label for="validationCourse" class="form-label">Course</label><select class="form-select" id="validationCourse" required>
                                    <option value="" selected disabled>Choose a course...</option>
                                    <option>Information Technology</option>
                                    <option>Computer Engineering</option>
                                    <option>Computer Science</option>
                                </select>
                                <div class="invalid-feedback">Please select a course.</div>
                            </div>
                            <div class="col-12">
                                <div class="form-check"><input class="form-check-input" type="checkbox" value="" id="validationTerms" required><label class="form-check-label" for="validationTerms">I confirm that the information is correct.</label>
                                    <div class="invalid-feedback">You must confirm before submitting.</div>
                                </div>
                            </div>
                            <div class="col-12"><button class="btn btn-primary" type="submit">Validate form</button><button class="btn btn-outline-secondary ms-2" type="reset">Reset</button></div>
                            <div class="col-12">
                                <div id="validationResult" class="small" aria-live="polite"></div>
                            </div>
                        </form>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Validation script</strong><span>JAVASCRIPT</span></div>
                        <pre><code>const form = document.querySelector(".needs-validation");

form.addEventListener("submit", event =&gt; {
  if (!form.checkValidity()) {
    event.preventDefault();
    event.stopPropagation();
  }

  form.classList.add("was-validated");
});</code></pre>
                    </div>
                    <p class="topic-demo-note">Client-side validation improves the user experience, but it is not a security boundary. Always validate submitted data again on the server.</p>
                </div>
                <div class="code-example">
                    <div class="code-example-heading"><strong>Reusable Bootstrap validation pattern</strong><span>HTML + JAVASCRIPT</span></div>
                    <pre><code>&lt;form class="needs-validation" novalidate&gt;
  &lt;div class="mb-3"&gt;
    &lt;label for="studentEmail" class="form-label"&gt;Email&lt;/label&gt;
    &lt;input type="email" class="form-control" id="studentEmail" required&gt;
    &lt;div class="invalid-feedback"&gt;Enter a valid email address.&lt;/div&gt;
  &lt;/div&gt;
  &lt;button class="btn btn-primary" type="submit"&gt;Continue&lt;/button&gt;
&lt;/form&gt;

&lt;script&gt;
document.querySelectorAll(".needs-validation").forEach(form =&gt; {
  form.addEventListener("submit", event =&gt; {
    if (!form.checkValidity()) {
      event.preventDefault();
      event.stopPropagation();
    }
    form.classList.add("was-validated");
  });
});
&lt;/script&gt;</code></pre>
                </div>
            </section>

            <section class="theory-card" id="offcanvas">
                <div class="theory-header">
                    <div>
                        <h4>12. Offcanvas as an Advanced Filter Panel</h4>
                    </div>
                    <div class="theory-badge">JAVASCRIPT COMPONENT</div>
                </div>
                <div class="theory-body">
                    <p>An offcanvas panel can be used for filters, settings, and secondary navigation. Combine it with form controls to create a compact filter interface.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Working filter panel</strong><span>OPEN AND APPLY FILTERS</span></div>
                        </div>
                        <button class="btn btn-outline-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#advancedFilterPanel" aria-controls="advancedFilterPanel"><i class="bi bi-funnel me-1"></i> Open filters</button>
                        <span class="ms-2 small" id="filterSummary">No filters applied.</span>
                        <div class="offcanvas offcanvas-end" tabindex="-1" id="advancedFilterPanel" aria-labelledby="advancedFilterTitle">
                            <div class="offcanvas-header">
                                <h5 class="offcanvas-title" id="advancedFilterTitle">Filter resources</h5><button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                            </div>
                            <div class="offcanvas-body"><label class="form-label" for="filterType">Resource type</label><select class="form-select mb-3" id="filterType">
                                    <option>All types</option>
                                    <option>Images</option>
                                    <option>Videos</option>
                                    <option>Documents</option>
                                </select><label class="form-label" for="filterSort">Sort by</label><select class="form-select mb-3" id="filterSort">
                                    <option>Newest first</option>
                                    <option>Oldest first</option>
                                    <option>Alphabetical</option>
                                </select>
                                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" id="filterFeatured"><label class="form-check-label" for="filterFeatured">Featured resources only</label></div><button type="button" class="btn btn-primary w-100" id="applyLessonFilters">Apply filters</button>
                            </div>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Offcanvas filter pattern</strong><span>HTML</span></div>
                        <pre><code>&lt;button class="btn btn-outline-primary"
        data-bs-toggle="offcanvas"
        data-bs-target="#filters"&gt;
  Open filters
&lt;/button&gt;

&lt;div class="offcanvas offcanvas-end" id="filters"&gt;
  &lt;div class="offcanvas-header"&gt;
    &lt;h5 class="offcanvas-title"&gt;Filters&lt;/h5&gt;
    &lt;button class="btn-close" data-bs-dismiss="offcanvas"&gt;&lt;/button&gt;
  &lt;/div&gt;
  &lt;div class="offcanvas-body"&gt;Filter controls here.&lt;/div&gt;
&lt;/div&gt;</code></pre>
                    </div>
                </div>
                <div class="code-example">
                    <div class="code-example-heading"><strong>Offcanvas filter with JavaScript</strong><span>HTML + JAVASCRIPT</span></div>
                    <pre><code>&lt;button class="btn btn-outline-primary" type="button"
        data-bs-toggle="offcanvas" data-bs-target="#filterPanel"&gt;
  Open filters
&lt;/button&gt;

&lt;div class="offcanvas offcanvas-end" tabindex="-1" id="filterPanel"&gt;
  &lt;div class="offcanvas-header"&gt;
    &lt;h5 class="offcanvas-title"&gt;Filter resources&lt;/h5&gt;
    &lt;button class="btn-close" data-bs-dismiss="offcanvas"
            aria-label="Close"&gt;&lt;/button&gt;
  &lt;/div&gt;
  &lt;div class="offcanvas-body"&gt;
    &lt;select id="resourceType" class="form-select mb-3"&gt;
      &lt;option&gt;All resources&lt;/option&gt;
      &lt;option&gt;Images&lt;/option&gt;
      &lt;option&gt;Videos&lt;/option&gt;
    &lt;/select&gt;
    &lt;button id="applyFilter" class="btn btn-primary w-100"&gt;Apply&lt;/button&gt;
  &lt;/div&gt;
&lt;/div&gt;

&lt;script&gt;
document.getElementById("applyFilter").addEventListener("click", () =&gt; {
  const selected = document.getElementById("resourceType").value;
  console.log("Selected filter:", selected);
  bootstrap.Offcanvas.getOrCreateInstance(
    document.getElementById("filterPanel")
  ).hide();
});
&lt;/script&gt;</code></pre>
                </div>
            </section>

            <section class="theory-card" id="modal-gallery">
                <div class="theory-header">
                    <div>
                        <h4>13. Modal for Media and Forms</h4>
                    </div>
                    <div class="theory-badge">ADVANCED MODAL</div>
                </div>
                <div class="theory-body">
                    <p>Modals can contain more than text. They can display images, forms, media details, and confirmation actions. Keep modal content focused and provide a clear way to close it.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Modal with a form</strong><span>OPEN AND SUBMIT</span></div>
                        </div>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#advancedFormModal">Open resource form</button>
                        <div class="modal fade" id="advancedFormModal" tabindex="-1" aria-labelledby="advancedFormModalTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form id="advancedResourceForm">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="advancedFormModalTitle">Add a resource</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body"><label class="form-label" for="resourceTitle">Resource title</label><input class="form-control mb-3" id="resourceTitle" required><label class="form-label" for="resourceDescription">Description</label><textarea class="form-control" id="resourceDescription" rows="3" required></textarea></div>
                                        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save resource</button></div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="concept-box"><strong>Good modal practice</strong><span>Use a descriptive title, keep the dialog content focused, label every form control, avoid stacking multiple modals, and restore a clear focus path when the modal closes.</span></div>
                </div>
                <div class="code-example">
                    <div class="code-example-heading"><strong>Modal form with Bootstrap JavaScript API</strong><span>HTML + JAVASCRIPT</span></div>
                    <pre><code>&lt;button class="btn btn-primary" data-bs-toggle="modal"
        data-bs-target="#resourceModal"&gt;Add resource&lt;/button&gt;

&lt;div class="modal fade" id="resourceModal" tabindex="-1"&gt;
  &lt;div class="modal-dialog"&gt;
    &lt;div class="modal-content"&gt;
      &lt;form id="resourceForm"&gt;
        &lt;div class="modal-header"&gt;
          &lt;h5 class="modal-title"&gt;New resource&lt;/h5&gt;
          &lt;button type="button" class="btn-close"
                  data-bs-dismiss="modal"&gt;&lt;/button&gt;
        &lt;/div&gt;
        &lt;div class="modal-body"&gt;
          &lt;input id="resourceName" class="form-control"
                 placeholder="Resource name" required&gt;
        &lt;/div&gt;
        &lt;div class="modal-footer"&gt;
          &lt;button class="btn btn-primary" type="submit"&gt;Save&lt;/button&gt;
        &lt;/div&gt;
      &lt;/form&gt;
    &lt;/div&gt;
  &lt;/div&gt;
&lt;/div&gt;

&lt;script&gt;
document.getElementById("resourceForm").addEventListener("submit", e =&gt; {
  e.preventDefault();
  if (!e.currentTarget.reportValidity()) return;
  bootstrap.Modal.getOrCreateInstance(
    document.getElementById("resourceModal")
  ).hide();
  alert("Demo saved locally. Connect a backend to store it permanently.");
});
&lt;/script&gt;</code></pre>
                </div>
            </section>

            <section class="theory-card" id="toast-progress">
                <div class="theory-header">
                    <div>
                        <h4>14. Toast Notifications and Dynamic Progress</h4>
                    </div>
                    <div class="theory-badge">JAVASCRIPT API</div>
                </div>
                <div class="theory-body">
                    <p>Toasts provide short notifications without interrupting the page. Progress bars can be updated using JavaScript to represent a task's current state.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Interactive progress demonstration</strong><span>SIMULATE A TASK</span></div>
                        </div>
                        <div class="progress mb-2" role="progressbar" aria-label="Demo task progress" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" id="lessonDynamicProgress" style="width:0%">0%</div>
                        </div>
                        <div class="d-flex flex-wrap gap-2"><button class="btn btn-primary btn-sm" type="button" id="advanceProgress">Advance progress</button><button class="btn btn-outline-secondary btn-sm" type="button" id="resetProgress">Reset</button><button class="btn btn-outline-success btn-sm" type="button" id="showAdvancedToast">Show notification</button></div>
                        <div class="toast-container position-relative mt-3">
                            <div class="toast" id="advancedLessonToast" role="alert" aria-live="assertive" aria-atomic="true">
                                <div class="toast-header"><strong class="me-auto">System message</strong><small>Just now</small><button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button></div>
                                <div class="toast-body">Your action has been processed.</div>
                            </div>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Update progress with JavaScript</strong><span>JAVASCRIPT</span></div>
                        <pre><code>const bar = document.querySelector(".progress-bar");

function updateProgress(value) {
  bar.style.width = value + "%";
  bar.textContent = value + "%";

  bar.parentElement.setAttribute(
    "aria-valuenow", value
  );
}</code></pre>
                    </div>
                </div>
                <div class="code-example">
                    <div class="code-example-heading"><strong>Toast and progress bar controls</strong><span>HTML + JAVASCRIPT</span></div>
                    <pre><code>&lt;div class="progress mb-3" role="progressbar"
     aria-label="Upload progress" aria-valuemin="0"
     aria-valuemax="100" aria-valuenow="0"&gt;
  &lt;div id="uploadProgress" class="progress-bar" style="width:0%"&gt;0%&lt;/div&gt;
&lt;/div&gt;

&lt;button id="progressButton" class="btn btn-primary"&gt;Add 20%&lt;/button&gt;

&lt;div class="toast-container position-fixed bottom-0 end-0 p-3"&gt;
  &lt;div id="noticeToast" class="toast" role="status" aria-live="polite"&gt;
    &lt;div class="toast-header"&gt;
      &lt;strong class="me-auto"&gt;Notification&lt;/strong&gt;
      &lt;button class="btn-close" data-bs-dismiss="toast"&gt;&lt;/button&gt;
    &lt;/div&gt;
    &lt;div class="toast-body"&gt;Your progress was updated.&lt;/div&gt;
  &lt;/div&gt;
&lt;/div&gt;

&lt;script&gt;
let progress = 0;
document.getElementById("progressButton").addEventListener("click", () =&gt; {
  progress = Math.min(100, progress + 20);
  const bar = document.getElementById("uploadProgress");
  bar.style.width = progress + "%";
  bar.textContent = progress + "%";
  bar.parentElement.setAttribute("aria-valuenow", progress);
  bootstrap.Toast.getOrCreateInstance(
    document.getElementById("noticeToast")
  ).show();
});
&lt;/script&gt;</code></pre>
                </div>
            </section>

            <section class="theory-card" id="dashboard">
                <div class="theory-header">
                    <div>
                        <h4>15. Putting Advanced Components Together</h4>
                    </div>
                    <div class="theory-badge">MINI INTERFACE</div>
                </div>
                <div class="theory-body">
                    <p>A real page rarely uses one component in isolation. The following sample combines a navbar, responsive cards, media thumbnails, badges, a modal trigger, and a progress indicator.</p>
                    <div class="topic-demo">
                        <div class="topic-demo-heading">
                            <div><strong>Mini learning-resource dashboard</strong><span>COMBINED COMPONENT PREVIEW</span></div>
                        </div>
                        <nav class="navbar navbar-expand bg-dark rounded px-3 mb-3"><span class="navbar-brand text-white mb-0 h1 fs-6">LearnHub</span><span class="ms-auto text-white-50 small">Resource library</span></nav>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="card h-100"><img src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=600&auto=format&fit=crop" class="card-img-top bs-dashboard-image" alt="Workspace">
                                    <div class="card-body"><span class="badge text-bg-primary">Article</span>
                                        <h6 class="card-title mt-2">Web Design Basics</h6>
                                        <p class="card-text small">An introduction to page structure and styling.</p><button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#dashboardResourceModal">View details</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card h-100"><img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600&auto=format&fit=crop" class="card-img-top bs-dashboard-image" alt="Technology">
                                    <div class="card-body"><span class="badge text-bg-success">Video</span>
                                        <h6 class="card-title mt-2">Digital Skills</h6>
                                        <p class="card-text small">A media resource presented in a responsive card.</p><button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#dashboardResourceModal">View details</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card h-100"><img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=600&auto=format&fit=crop" class="card-img-top bs-dashboard-image" alt="Students learning">
                                    <div class="card-body"><span class="badge text-bg-warning">Activity</span>
                                        <h6 class="card-title mt-2">Practice Task</h6>
                                        <p class="card-text small">Track the learner's progress through the activity.</p>
                                        <div class="progress" role="progressbar" aria-label="Activity progress" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar" style="width:75%">75%</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal fade" id="dashboardResourceModal" tabindex="-1" aria-labelledby="dashboardResourceTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="dashboardResourceTitle">Resource details</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">This is an example of a modal opened from a card in a responsive dashboard.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>


            <section class="theory-card" id="advanced-interactions">
                <div class="theory-header">
                    <div>
                        <h4>16. Advanced Interactive Components</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-mouse"></i> LIVE COMPONENT LAB</div>
                </div>
                <div class="theory-body">
                    <p>Advanced interfaces often use several Bootstrap JavaScript components together. Try each example first, then study the code and recreate it in your own project.</p>

                    <h5>16.1 Accordion: expandable information panels</h5>
                    <p>An accordion keeps related information in collapsible panels. The <code>data-bs-parent</code> attribute makes the panels behave as a group, so opening one closes the others.</p>
                    <div class="topic-demo">
                        <div class="accordion" id="lessonAdvancedAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#lessonAccOne" aria-expanded="true" aria-controls="lessonAccOne">What is a component?</button></h2>
                                <div id="lessonAccOne" class="accordion-collapse collapse show" data-bs-parent="#lessonAdvancedAccordion">
                                    <div class="accordion-body">A component is a reusable interface element with a specific purpose, such as a navigation bar, card, modal, or alert.</div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#lessonAccTwo" aria-expanded="false" aria-controls="lessonAccTwo">What does Bootstrap JavaScript do?</button></h2>
                                <div id="lessonAccTwo" class="accordion-collapse collapse" data-bs-parent="#lessonAdvancedAccordion">
                                    <div class="accordion-body">It powers interactive behavior such as opening modals, switching tabs, showing dropdowns, and expanding accordions.</div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#lessonAccThree" aria-expanded="false" aria-controls="lessonAccThree">When do we need custom JavaScript?</button></h2>
                                <div id="lessonAccThree" class="accordion-collapse collapse" data-bs-parent="#lessonAdvancedAccordion">
                                    <div class="accordion-body">Use custom JavaScript when the page needs application-specific behavior, such as filtering records or previewing selected files.</div>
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
        Question one
      &lt;/button&gt;
    &lt;/h2&gt;
    &lt;div id="answerOne" class="accordion-collapse collapse show"
         data-bs-parent="#faq"&gt;
      &lt;div class="accordion-body"&gt;Answer one goes here.&lt;/div&gt;
    &lt;/div&gt;
  &lt;/div&gt;
&lt;/div&gt;</code></pre>
                    </div>

                    <h5>16.2 Tabs: switch between content panels</h5>
                    <p>Tabs let users switch between related content without navigating to another page. Each tab button must target a matching panel ID.</p>
                    <div class="topic-demo">
                        <ul class="nav nav-tabs" id="lessonResourceTabs" role="tablist">
                            <li class="nav-item" role="presentation"><button class="nav-link active" id="lessonTabOverview" data-bs-toggle="tab" data-bs-target="#lessonPaneOverview" type="button" role="tab" aria-controls="lessonPaneOverview" aria-selected="true">Overview</button></li>
                            <li class="nav-item" role="presentation"><button class="nav-link" id="lessonTabFiles" data-bs-toggle="tab" data-bs-target="#lessonPaneFiles" type="button" role="tab" aria-controls="lessonPaneFiles" aria-selected="false">Files</button></li>
                            <li class="nav-item" role="presentation"><button class="nav-link" id="lessonTabSettings" data-bs-toggle="tab" data-bs-target="#lessonPaneSettings" type="button" role="tab" aria-controls="lessonPaneSettings" aria-selected="false">Settings</button></li>
                        </ul>
                        <div class="tab-content border border-top-0 rounded-bottom p-3" id="lessonResourceTabContent">
                            <div class="tab-pane fade show active" id="lessonPaneOverview" role="tabpanel" aria-labelledby="lessonTabOverview" tabindex="0"><strong>Overview</strong>
                                <p class="mb-0">Display a short description, status, and summary of the learning resource.</p>
                            </div>
                            <div class="tab-pane fade" id="lessonPaneFiles" role="tabpanel" aria-labelledby="lessonTabFiles" tabindex="0"><strong>Files</strong>
                                <p class="mb-0">List downloadable documents, images, and media files.</p>
                            </div>
                            <div class="tab-pane fade" id="lessonPaneSettings" role="tabpanel" aria-labelledby="lessonTabSettings" tabindex="0"><strong>Settings</strong>
                                <p class="mb-0">Place editing options and configuration controls here.</p>
                            </div>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Tabs and matching content panels</strong><span>HTML</span></div>
                        <pre><code>&lt;ul class="nav nav-tabs" role="tablist"&gt;
  &lt;li class="nav-item" role="presentation"&gt;
    &lt;button class="nav-link active" data-bs-toggle="tab"
            data-bs-target="#overviewPane" type="button"&gt;Overview&lt;/button&gt;
  &lt;/li&gt;
  &lt;li class="nav-item" role="presentation"&gt;
    &lt;button class="nav-link" data-bs-toggle="tab"
            data-bs-target="#filesPane" type="button"&gt;Files&lt;/button&gt;
  &lt;/li&gt;
&lt;/ul&gt;
&lt;div class="tab-content border p-3"&gt;
  &lt;div class="tab-pane fade show active" id="overviewPane"&gt;Overview text&lt;/div&gt;
  &lt;div class="tab-pane fade" id="filesPane"&gt;File list&lt;/div&gt;
&lt;/div&gt;</code></pre>
                    </div>

                    <h5>16.3 Carousel: rotating image slides</h5>
                    <p>A carousel presents a sequence of images or content panels. Use descriptive alternative text and avoid automatic movement when it may distract users.</p>
                    <div class="topic-demo">
                        <div id="lessonAdvancedCarousel" class="carousel slide" data-bs-ride="false">
                            <div class="carousel-indicators">
                                <button type="button" data-bs-target="#lessonAdvancedCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                                <button type="button" data-bs-target="#lessonAdvancedCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                                <button type="button" data-bs-target="#lessonAdvancedCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                            </div>
                            <div class="carousel-inner rounded">
                                <div class="carousel-item active"><img src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=1200&auto=format&fit=crop" class="d-block w-100" style="height:280px;object-fit:cover" alt="Collaborative workspace">
                                    <div class="carousel-caption d-none d-md-block">
                                        <h5>Collaborative workspace</h5>
                                        <p>First carousel slide.</p>
                                    </div>
                                </div>
                                <div class="carousel-item"><img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=1200&auto=format&fit=crop" class="d-block w-100" style="height:280px;object-fit:cover" alt="Digital technology">
                                    <div class="carousel-caption d-none d-md-block">
                                        <h5>Digital technology</h5>
                                        <p>Second carousel slide.</p>
                                    </div>
                                </div>
                                <div class="carousel-item"><img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=1200&auto=format&fit=crop" class="d-block w-100" style="height:280px;object-fit:cover" alt="Students learning">
                                    <div class="carousel-caption d-none d-md-block">
                                        <h5>Collaborative learning</h5>
                                        <p>Third carousel slide.</p>
                                    </div>
                                </div>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#lessonAdvancedCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">Previous</span></button>
                            <button class="carousel-control-next" type="button" data-bs-target="#lessonAdvancedCarousel" data-bs-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">Next</span></button>
                        </div>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Three-slide carousel</strong><span>HTML</span></div>
                        <pre><code>&lt;div id="photoCarousel" class="carousel slide"&gt;
  &lt;div class="carousel-inner"&gt;
    &lt;div class="carousel-item active"&gt;
      &lt;img src="images/one.jpg" class="d-block w-100" alt="First image"&gt;
    &lt;/div&gt;
    &lt;div class="carousel-item"&gt;
      &lt;img src="images/two.jpg" class="d-block w-100" alt="Second image"&gt;
    &lt;/div&gt;
  &lt;/div&gt;
  &lt;button class="carousel-control-prev" data-bs-target="#photoCarousel"
          data-bs-slide="prev" type="button"&gt;
    &lt;span class="carousel-control-prev-icon"&gt;&lt;/span&gt;
  &lt;/button&gt;
  &lt;button class="carousel-control-next" data-bs-target="#photoCarousel"
          data-bs-slide="next" type="button"&gt;
    &lt;span class="carousel-control-next-icon"&gt;&lt;/span&gt;
  &lt;/button&gt;
&lt;/div&gt;</code></pre>
                    </div>

                    <h5>16.4 Dropdown and collapse</h5>
                    <p>Dropdowns reveal a compact action menu. Collapse toggles the visibility of a content region. Both use Bootstrap's JavaScript data attributes.</p>
                    <div class="topic-demo d-flex flex-wrap align-items-center gap-3">
                        <div class="dropdown">
                            <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Resource actions</button>
                            <ul class="dropdown-menu">
                                <li><button class="dropdown-item" type="button" id="lessonDropdownPreview">Preview resource</button></li>
                                <li><button class="dropdown-item" type="button" id="lessonDropdownCopy">Copy resource title</button></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><button class="dropdown-item" type="button" id="lessonDropdownHelp">Help</button></li>
                            </ul>
                        </div>
                        <button class="btn btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#lessonCollapseContent" aria-expanded="false" aria-controls="lessonCollapseContent">Toggle details</button>
                        <div class="collapse w-100" id="lessonCollapseContent">
                            <div class="card card-body">This panel is shown or hidden when the Toggle details button is selected.</div>
                        </div>
                        <span id="lessonAdvancedActionStatus" class="small text-body-secondary" aria-live="polite">Choose a dropdown action.</span>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Dropdown and collapse</strong><span>HTML</span></div>
                        <pre><code>&lt;div class="dropdown"&gt;
  &lt;button class="btn btn-primary dropdown-toggle"
          data-bs-toggle="dropdown"&gt;Actions&lt;/button&gt;
  &lt;ul class="dropdown-menu"&gt;
    &lt;li&gt;&lt;button class="dropdown-item" type="button"&gt;Edit&lt;/button&gt;&lt;/li&gt;
    &lt;li&gt;&lt;button class="dropdown-item" type="button"&gt;Delete&lt;/button&gt;&lt;/li&gt;
  &lt;/ul&gt;
&lt;/div&gt;

&lt;button data-bs-toggle="collapse" data-bs-target="#details"&gt;
  Show details
&lt;/button&gt;
&lt;div class="collapse" id="details"&gt;Hidden details&lt;/div&gt;</code></pre>
                    </div>

                    <h5>16.5 Tooltips and popovers</h5>
                    <p>Tooltips show short hints. Popovers display a larger contextual message. Bootstrap requires JavaScript initialization for these components.</p>
                    <div class="topic-demo d-flex flex-wrap align-items-center gap-3">
                        <button type="button" class="btn btn-info" data-bs-toggle="tooltip" data-bs-title="A short helpful hint">Hover or focus for tooltip</button>
                        <button type="button" class="btn btn-outline-info" data-bs-toggle="popover" data-bs-title="Resource information" data-bs-content="This popover can contain a longer explanation about the selected learning resource.">Open popover</button>
                    </div>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Initialize tooltips and popovers</strong><span>JAVASCRIPT</span></div>
                        <pre><code>// Bootstrap bundle must be loaded before this script.
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(element =&gt; {
  bootstrap.Tooltip.getOrCreateInstance(element);
});

document.querySelectorAll('[data-bs-toggle="popover"]').forEach(element =&gt; {
  bootstrap.Popover.getOrCreateInstance(element);
});</code></pre>
                    </div>

                    <h5>16.6 JavaScript component API</h5>
                    <p>Use the JavaScript API when an action must open, hide, or update a component based on application logic rather than a direct data attribute.</p>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Show and hide a modal using JavaScript</strong><span>JAVASCRIPT</span></div>
                        <pre><code>const modalElement = document.getElementById("exampleModal");
const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

// Open the modal:
modal.show();

// Close it later:
modal.hide();</code></pre>
                    </div>
                    <div class="concept-box"><strong>Important</strong><span>Bootstrap's bundle includes Popper, which is used by dropdowns, tooltips, and popovers. Include the bundle once, near the end of the document, before your own initialization code.</span></div>
                </div>
            </section>

            <section class="theory-card" id="practice">
                <div class="theory-header">
                    <div>
                        <h4>17. Laboratory Activity: Build a Media Resource Page</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-laptop"></i> VS CODE</div>
                </div>
                <div class="theory-body">
                    <p>Create a small resource page that allows a visitor to browse learning resources and preview selected media. Use Visual Studio Code and a local project folder.</p>
                    <h5>Required features</h5>
                    <ol class="numbered-list">
                        <li>Create a responsive navbar with the project name and navigation links.</li>
                        <li>Create a responsive card grid with at least three learning resources.</li>
                        <li>Each card must include an image, title, description, badge, and action button.</li>
                        <li>Add an image file input that previews selected images before submission.</li>
                        <li>Add a video player and an audio player using local media files.</li>
                        <li>Use a Bootstrap modal to display a larger image or resource details.</li>
                        <li>Add an offcanvas filter panel with at least two filter controls.</li>
                        <li>Add a form with floating labels and validation.</li>
                        <li>Use a toast to notify the user after a sample action.</li>
                        <li>Test the page at desktop and mobile widths.</li>
                    </ol>
                    <div class="code-example">
                        <div class="code-example-heading"><strong>Suggested starter structure</strong><span>HTML</span></div>
                        <pre><code>&lt;!doctype html&gt;
&lt;html lang="en"&gt;
&lt;head&gt;
  &lt;meta charset="utf-8"&gt;
  &lt;meta name="viewport" content="width=device-width, initial-scale=1"&gt;
  &lt;title&gt;Media Resource Page&lt;/title&gt;
  &lt;link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
        rel="stylesheet"&gt;
  &lt;link href="css/style.css" rel="stylesheet"&gt;
&lt;/head&gt;
&lt;body&gt;
  &lt;main class="container py-4"&gt;
    &lt;h1&gt;Learning Resource Library&lt;/h1&gt;
    &lt;!-- Add navbar, cards, gallery, and media controls here --&gt;
  &lt;/main&gt;

  &lt;script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"&gt;&lt;/script&gt;
  &lt;script src="js/app.js"&gt;&lt;/script&gt;
&lt;/body&gt;
&lt;/html&gt;</code></pre>
                    </div>
                    <div class="concept-box"><strong>Submission requirements</strong><span>Submit the project folder or ZIP file, your HTML/CSS/JavaScript files, and screenshots showing the working media preview, modal, offcanvas panel, and form validation. Include only media files you have permission to use.</span></div>
                </div>
            </section>

            <div class="concept-box"><strong>Submission and testing checklist</strong><span>Organize your project into index.html, css/style.css, js/app.js, images/, and media/. Test every button, tab, dropdown, modal, filter, image preview, video player, and audio player. Include code comments, meaningful alt text, and responsive layouts. Do not claim that a selected file is uploaded unless you have connected a server-side upload endpoint.</span></div>
            <section class="theory-card" id="review">
                <div class="theory-header">
                    <div>
                        <h4>18. Review Questions</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-patch-question"></i> SELF-ASSESSMENT</div>
                </div>
                <div class="theory-body">
                    <div class="review-question-list">
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>1. What is the difference between a local image path and an online image URL?</strong></div>
                            <div class="review-answer" hidden>A local path points to a file in your project or server directory. An online URL points to a resource hosted on another web server.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>2. What does the img-fluid class do?</strong></div>
                            <div class="review-answer" hidden>It makes an image responsive by limiting its width to the width of its parent container and preserving its aspect ratio.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>3. Does URL.createObjectURL permanently upload a selected file?</strong></div>
                            <div class="review-answer" hidden>No. It creates a temporary browser URL for previewing a local file. A server-side upload process is needed to store the file.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>4. Why use the Bootstrap ratio helper with an iframe?</strong></div>
                            <div class="review-answer" hidden>It preserves the selected aspect ratio, such as 16:9, while allowing the embedded content to resize with its container.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>5. What is the purpose of an input group?</strong></div>
                            <div class="review-answer" hidden>It combines a form control with text, buttons, or other controls to create a unified input interface.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>6. Why is server-side validation still necessary?</strong></div>
                            <div class="review-answer" hidden>Client-side validation can be bypassed. The server must independently validate incoming data and uploaded files before processing or storing them.</div>
                        </article>
                        <article class="review-question">
                            <div class="review-question-heading"><button type="button" class="answer-toggle" aria-expanded="false">View answer</button><strong>7. Give two examples of advanced Bootstrap component combinations.</strong></div>
                            <div class="review-answer" hidden>Examples include a responsive image gallery with a modal, and an offcanvas filter panel containing form controls.</div>
                        </article>
                    </div>
                </div>
            </section>

            <section class="theory-card" id="references">
                <div class="theory-header">
                    <div>
                        <h4>19. Official References</h4>
                    </div>
                    <div class="theory-badge"><i class="bi bi-book"></i> DOCUMENTATION</div>
                </div>
                <div class="theory-body">
                    <ol class="numbered-list">
                        <li><a href="https://getbootstrap.com/docs/5.3/content/images/" target="_blank" rel="noopener">Bootstrap Images</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/helpers/ratio/" target="_blank" rel="noopener">Bootstrap Ratio helper</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/utilities/object-fit/" target="_blank" rel="noopener">Bootstrap Object fit utilities</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/forms/overview/" target="_blank" rel="noopener">Bootstrap Forms overview</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/forms/floating-labels/" target="_blank" rel="noopener">Floating labels</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/forms/input-group/" target="_blank" rel="noopener">Input groups</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/forms/validation/" target="_blank" rel="noopener">Form validation</a></li>
                        <li><a href="https://getbootstrap.com/docs/5.3/components/modal/" target="_blank" rel="noopener">Modal</a>, <a href="https://getbootstrap.com/docs/5.3/components/offcanvas/" target="_blank" rel="noopener">Offcanvas</a>, and <a href="https://getbootstrap.com/docs/5.3/components/toasts/" target="_blank" rel="noopener">Toasts</a></li>
                        <li><a href="https://developer.mozilla.org/en-US/docs/Web/HTML/Element/video" target="_blank" rel="noopener">MDN: Video element</a>, <a href="https://developer.mozilla.org/en-US/docs/Web/HTML/Element/audio" target="_blank" rel="noopener">Audio element</a>, and <a href="https://developer.mozilla.org/en-US/docs/Web/HTML/Element/input/file" target="_blank" rel="noopener">File input</a></li>
                    </ol>
                    <div class="concept-box"><strong>Next lesson</strong><span>Bootstrap Grid System and Responsive Layouts — use containers, rows, columns, and breakpoints to organize the media-rich pages built in this lesson.</span></div>
                </div>
            </section>

            <footer class="async-lab-footer">
                <p><strong>Advanced Bootstrap Components and Media Integration</strong></p>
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

</body>

</html>