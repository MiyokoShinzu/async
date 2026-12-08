<?php
/*
 * CLASS GRADEBOOK
 * Loads the selected class code and its accepted student enrollments.
 * Grade inputs are intentionally blank and are not saved yet because
 * a grade-storage table/schema has not been provided.
 */

session_start();
include "globals/checks.php";
require_once "../src/connection.php";

$currentInstructorId = (int)($_SESSION["user_id"] ?? $_SESSION["id"] ?? $_SESSION["instructor_id"] ?? 0);

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$classCodeId = filter_input(INPUT_GET, "class_code_id", FILTER_VALIDATE_INT);
$classCode = null;
$students = [];
$pageError = "";

if (!$classCodeId || $classCodeId < 1) {
    $pageError = "Select a valid class code to open its gradebook.";
} elseif ($currentInstructorId < 1) {
    $pageError = "Your instructor account could not be identified. Please sign in again.";
} else {
    // Confirm that the selected class code belongs to the logged-in instructor.
    $classStmt = $mysqli->prepare(
        "SELECT cc.id, cc.course_code, cc.description, cc.status,
                ays.academic_year, ays.semester
         FROM class_codes cc
         INNER JOIN academic_year_semesters ays
            ON ays.id = cc.academic_year_semester_id
         WHERE cc.id = ? AND cc.instructor_id = ?
         LIMIT 1"
    );

    if (!$classStmt) {
        $pageError = "Unable to prepare the class-code lookup.";
    } else {
        $classStmt->bind_param("ii", $classCodeId, $currentInstructorId);
        $classStmt->execute();
        $classCode = $classStmt->get_result()->fetch_assoc() ?: null;
        $classStmt->close();

        if (!$classCode) {
            $pageError = "The selected class code was not found under your instructor account.";
        }
    }

    if (!$pageError) {
        // Only accepted enrollments are included in the gradebook.
        // Sort alphabetically by surname, then first name and middle initial.
        $studentStmt = $mysqli->prepare(
            "SELECT cce.student_id,
                    a.first_name, a.last_name, a.middle_initial, a.extension_name
             FROM class_code_enrollments cce
             LEFT JOIN accounts a ON a.student_id = cce.student_id
             WHERE cce.class_code_id = ?
               AND cce.status = 'Accepted'
             ORDER BY
                COALESCE(NULLIF(TRIM(a.last_name), ''), cce.student_id) ASC,
                COALESCE(NULLIF(TRIM(a.first_name), ''), '') ASC,
                COALESCE(NULLIF(TRIM(a.middle_initial), ''), '') ASC,
                cce.student_id ASC"
        );

        if (!$studentStmt) {
            $pageError = "Unable to prepare the student list. Please check the enrollment and accounts tables.";
        } else {
            $studentStmt->bind_param("i", $classCodeId);
            if ($studentStmt->execute()) {
                $studentResult = $studentStmt->get_result();
                while ($row = $studentResult->fetch_assoc()) {
                    $lastName = trim((string)($row["last_name"] ?? ""));
                    $firstName = trim((string)($row["first_name"] ?? ""));
                    $middleInitial = trim((string)($row["middle_initial"] ?? ""));
                    $extensionName = trim((string)($row["extension_name"] ?? ""));

                    $displayName = trim(
                        $lastName . ", " . $firstName . " " .
                            $middleInitial . " " . $extensionName,
                        " ,"
                    );

                    if ($displayName === "") {
                        $displayName = "Name unavailable";
                    }

                    $row["display_name"] = $displayName;
                    $students[] = $row;
                }
                $studentResult->free();
            } else {
                $pageError = "Unable to load accepted students for this class code.";
            }
            $studentStmt->close();
        }
    }
}

/*
 * Reading activity dropdowns are currently UI-only placeholders.
 * No reading activity or progress data is fetched or saved here.
 */
$readingActivities = [];
$readingLoadError = "";

include "globals/head.php";
?>

<body>
    <?php include "globals/sidebar.php"; ?>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <?php include "globals/topbar.php"; ?>

    <main class="main-content">
        <div class="content-wrapper grades-page">
            <div class="page-heading">
                <div>
                    <div class="page-eyebrow"><i class="bi bi-journal-check"></i> CLASS MANAGEMENT</div>
                    <h2>Class Gradebook</h2>
                    <p>Manage student scores, map assigned reading activities, and review reading progress.</p>
                </div>
                <a href="class_code.php" class="btn-secondary-custom">
                    <i class="bi bi-arrow-left"></i> Back to Class Codes
                </a>
            </div>

            <?php if ($pageError): ?>
                <div class="page-alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span><?= e($pageError) ?></span>
                </div>
            <?php else: ?>
                <section class="class-info-card">
                    <div class="class-info-main">
                        <div class="class-icon"><i class="bi bi-book-half"></i></div>
                        <div>
                            <span class="info-label">COURSE / CLASS</span>
                            <h3><?= e($classCode["course_code"]) ?> — <?= e($classCode["description"]) ?></h3>
                            <p><i class="bi bi-calendar3"></i>
                                <?= e($classCode["academic_year"] . " • " . $classCode["semester"]) ?>
                            </p>
                        </div>
                    </div>
                    <div class="class-info-side">
                        <span class="info-label">ENROLLED STUDENTS</span>
                        <strong><?= count($students) ?> Accepted Students</strong>
                    </div>
                </section>

                <?php if ($readingLoadError): ?>
                    <div class="page-alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span><?= e($readingLoadError) ?></span>
                    </div>
                <?php endif; ?>

                <section class="gradebook-toolbar">
                    <div class="gradebook-title">
                        <div class="section-icon"><i class="bi bi-table"></i></div>
                        <div>
                            <h5>Student Scores</h5>
                            <p>Students are arranged alphabetically by last name.</p>
                        </div>
                    </div>
                    <div class="toolbar-actions">
                        <label class="search-field">
                            <i class="bi bi-search"></i>
                            <input type="search" id="studentSearch" placeholder="Search student name or ID..." aria-label="Search student">
                        </label>
                        <button type="button" class="btn-secondary-custom" onclick="window.print()">
                            <i class="bi bi-printer"></i> Print
                        </button>
                    </div>
                </section>

                <section class="gradebook-card">
                    <div class="table-note">
                        <span><i class="bi bi-info-circle"></i> Scroll horizontally to view all grading columns. Select a sample reading label in an ACT header.</span>
                        <span><i class="bi bi-arrows-move"></i> Drag a cell handle to fill values</span>
                    </div>

                    <div class="gradebook-scroll">
                        <table class="gradebook-table" id="gradebookTable">
                            <thead>
                                <tr class="total-score-header">
                                    <th class="activity-total-header" colspan="10">ACTIVITY TOTAL SCORE</th>
                                    <th class="quiz-total-header" colspan="4">QUIZ TOTAL SCORE</th>
                                    <th class="exam-total-header" colspan="2">EXAM TOTAL SCORE</th>
                                </tr>
                                <tr class="group-header">
                                    <th class="student-column student-header" rowspan="2">Student ID / Student Name</th>
                                    <th class="activity-group" colspan="10">Activities</th>
                                    <th class="quiz-group" colspan="4">Quizzes</th>
                                    <th class="exam-group" colspan="2">Examinations</th>
                                </tr>
                                <tr class="column-header">
                                    <?php for ($i = 1; $i <= 10; $i++): ?>
                                        <th class="activity-column activity-select-header">
                                            <span>ACT <?= $i ?></span>
                                            <select class="reading-activity-select" data-activity-column="<?= $i ?>" aria-label="Select reading activity for Activity <?= $i ?>">
                                                <option value="">Select reading</option>
                                                <?php for ($readingOption = 1; $readingOption <= 10; $readingOption++): ?>
                                                    <option value="reading_<?= $readingOption ?>">Reading Activity <?= $readingOption ?></option>
                                                <?php endfor; ?>
                                            </select>
                                        </th>
                                    <?php endfor; ?>
                                    <?php for ($i = 1; $i <= 4; $i++): ?>
                                        <th class="quiz-column">QUIZ <?= $i ?></th>
                                    <?php endfor; ?>
                                    <?php for ($i = 1; $i <= 2; $i++): ?>
                                        <th class="exam-column">EXAM <?= $i ?></th>
                                    <?php endfor; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $index => $student): ?>
                                    <tr data-search="<?= e(strtolower($student["student_id"] . " " . $student["display_name"])) ?>">
                                        <td class="student-column student-cell">
                                            <span class="student-number"><?= $index + 1 ?></span>
                                            <span class="student-details">
                                                <strong><?= e($student["display_name"]) ?></strong>
                                                <small><?= e($student["student_id"]) ?></small>
                                            </span>
                                        </td>

                                        <?php for ($i = 1; $i <= 10; $i++): ?>
                                            <td class="score-cell">
                                                <div class="score-input-wrap">
                                                    <input
                                                        class="score-input activity-score"
                                                        type="text"
                                                        inputmode="text"
                                                        autocomplete="off"
                                                        data-student-id="<?= e($student["student_id"]) ?>"
                                                        data-activity-column="<?= $i ?>"
                                                        aria-label="<?= e($student["student_id"]) ?> Activity <?= $i ?>"
                                                        name="grades[<?= e($student["student_id"]) ?>][activity_<?= $i ?>]">
                                                    <span class="fill-handle" title="Drag to fill the same value" aria-hidden="true"></span>
                                                </div>
                                            </td>
                                        <?php endfor; ?>

                                        <?php for ($i = 1; $i <= 4; $i++): ?>
                                            <td class="score-cell">
                                                <div class="score-input-wrap">
                                                    <input
                                                        class="score-input quiz-score"
                                                        type="text"
                                                        inputmode="text"
                                                        autocomplete="off"
                                                        aria-label="<?= e($student["student_id"]) ?> Quiz <?= $i ?>"
                                                        name="grades[<?= e($student["student_id"]) ?>][quiz_<?= $i ?>]">
                                                    <span class="fill-handle" title="Drag to fill the same value" aria-hidden="true"></span>
                                                </div>
                                            </td>
                                        <?php endfor; ?>

                                        <?php for ($i = 1; $i <= 2; $i++): ?>
                                            <td class="score-cell">
                                                <div class="score-input-wrap">
                                                    <input
                                                        class="score-input exam-score"
                                                        type="text"
                                                        inputmode="text"
                                                        autocomplete="off"
                                                        aria-label="<?= e($student["student_id"]) ?> Exam <?= $i ?>"
                                                        name="grades[<?= e($student["student_id"]) ?>][exam_<?= $i ?>]">
                                                    <span class="fill-handle" title="Drag to fill the same value" aria-hidden="true"></span>
                                                </div>
                                            </td>
                                        <?php endfor; ?>
                                    </tr>
                                <?php endforeach; ?>

                                <?php if (!$students): ?>
                                    <tr>
                                        <td colspan="17">
                                            <div class="empty-state">
                                                <i class="bi bi-people"></i>
                                                <strong>No accepted students found</strong>
                                                <p>Students with an Accepted enrollment status will appear in this gradebook.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <div class="no-students" id="noStudents" hidden>No students match your search.</div>
                    </div>

                    <div class="gradebook-footer">
                        <span><strong id="visibleStudents"><?= count($students) ?></strong> of <?= count($students) ?> students shown</span>
                        <span>10 Activities · 4 Quizzes · 2 Examinations</span>
                    </div>
                </section>

                <div class="prototype-notice">
                    <i class="bi bi-info-circle"></i>
                    <div>
                        <strong>Grade entry fields are ready</strong>
                        <p>Use the ACT dropdowns to label each activity column for now; they contain sample options and are not connected to reading-activity records. Total-score headers are placeholders for a later computation step. Score fields accept text, including values such as A for Absent. Drag the small handle at the lower-right corner of a score field to copy its value into a range of cells. No grade or reading-progress data is fetched or saved by this prototype.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php require_once "./globals/scripts.php"; ?>

    <style>
        .grades-page {
            width: 100%;
            max-width: none;
            width: 100%;
            min-height: calc(100vh - 110px);
            height: auto;
            padding-bottom: 12px;
            display: flex;
            flex-direction: column;
            box-sizing: border-box;
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 22px;
        }

        .page-eyebrow {
            color: var(--academic-indigo, var(--academic-blue-dark, #2446a8));
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.1px;
            margin-bottom: 7px;
        }

        .page-eyebrow i {
            margin-right: 5px;
        }

        .page-heading h2 {
            margin: 0;
            color: var(--text-color);
            font-size: 25px;
            font-weight: 750;
        }

        .page-heading p {
            margin: 6px 0 0;
            color: var(--text-secondary);
            font-size: 14px;
        }

        .btn-secondary-custom {
            min-height: 39px;
            padding: 9px 14px;
            border: 1px solid var(--activity-border, #dfe3eb);
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: var(--text-color);
            background: var(--activity-card-bg, #fff);
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-secondary-custom:hover {
            background: var(--activity-progress-bg, #f3f5f9);
            color: var(--text-color);
        }

        .page-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 15px;
            border-radius: 11px;
            margin-bottom: 17px;
            font-size: 13px;
            border: 1px solid #f2d0d0;
            background: #fff0f0;
            color: #a52b2b;
        }

        .page-alert>i {
            margin-top: 2px;
        }

        .class-info-card,
        .gradebook-toolbar,
        .gradebook-card {
            background: var(--activity-card-bg, var(--card-bg, #fff));
            border: 1px solid var(--activity-border, #e7eaf0);
            border-radius: 14px;
            box-shadow: 0 4px 14px var(--shadow-color, rgba(20, 35, 70, .05));
        }

        .class-info-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 18px 20px;
            margin-bottom: 18px;
        }

        .class-info-main {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .class-icon {
            width: 46px;
            height: 46px;
            flex: 0 0 46px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            color: var(--academic-blue-dark, #3456b8);
            background: var(--activity-icon-blue-bg, #edf1ff);
            font-size: 20px;
        }

        .info-label {
            display: block;
            color: var(--text-secondary);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .7px;
            margin-bottom: 5px;
        }

        .class-info-card h3 {
            margin: 0;
            color: var(--text-color);
            font-size: 16px;
            font-weight: 750;
        }

        .class-info-card p {
            margin: 5px 0 0;
            color: var(--text-secondary);
            font-size: 12px;
        }

        .class-info-side {
            padding-left: 20px;
            border-left: 1px solid var(--activity-border, #e7eaf0);
        }

        .class-info-side strong {
            color: var(--text-color);
            font-size: 13px;
        }

        .gradebook-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 16px 18px;
            margin-bottom: 12px;
        }

        .gradebook-title {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .section-icon {
            width: 39px;
            height: 39px;
            flex: 0 0 39px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: var(--activity-icon-blue-bg, #edf1ff);
            color: var(--academic-blue-dark, #3456b8);
        }

        .gradebook-title h5 {
            margin: 0;
            color: var(--text-color);
            font-size: 14px;
            font-weight: 750;
        }

        .gradebook-title p {
            margin: 4px 0 0;
            color: var(--text-secondary);
            font-size: 11px;
        }

        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .search-field {
            position: relative;
            display: block;
            width: 240px;
        }

        .search-field i {
            position: absolute;
            top: 50%;
            left: 11px;
            transform: translateY(-50%);
            color: var(--text-secondary);
            font-size: 12px;
        }

        .search-field input {
            width: 100%;
            height: 38px;
            padding: 8px 10px 8px 32px;
            border: 1px solid var(--activity-border, #dfe3eb);
            border-radius: 8px;
            background: var(--input-bg, var(--activity-card-bg, #fff));
            color: var(--text-color);
            font-size: 12px;
            outline: none;
        }

        .search-field input:focus {
            border-color: var(--academic-blue-dark, #4968c4);
        }

        .gradebook-card {
            overflow: hidden;
            flex: 1 0 auto;
            min-height: 420px;
            display: flex;
            flex-direction: column;
        }

        .table-note {
            min-height: 42px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 10px 15px;
            color: var(--text-secondary);
            font-size: 11px;
            border-bottom: 1px solid var(--activity-border, #e7eaf0);
        }

        .table-note i {
            margin-right: 5px;
            color: var(--academic-blue-dark, #4968c4);
        }

        .gradebook-scroll {
            display: block;
            width: 100%;
            flex: 1 1 auto;
            min-height: 320px;
            overflow: auto;
            max-height: none;
            position: relative;
        }

        .gradebook-table {
            display: table;
            visibility: visible;
            opacity: 1;
            width: max-content;
            min-width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            color: var(--text-color);
            font-size: 11px;
        }

        .gradebook-table th,
        .gradebook-table td {
            border-right: 1px solid var(--activity-border, #e7eaf0);
            border-bottom: 1px solid var(--activity-border, #e7eaf0);
            text-align: center;
        }

        .gradebook-table thead th {
            position: sticky;
            z-index: 3;
            white-space: nowrap;
            font-weight: 800;
        }

        .total-score-header th {
            position: sticky;
            top: 0;
            z-index: 5;
            height: 30px;
            padding: 6px 10px;
            color: #fff;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .55px;
            background: #263b69;
            border-bottom: 1px solid rgba(255, 255, 255, .18);
        }

        .total-score-header .activity-total-header {
            background: #24458f;
        }

        .total-score-header .quiz-total-header {
            background: #06677f;
        }

        .total-score-header .exam-total-header {
            background: #55418b;
        }

        .group-header th {
            top: 30px;
            height: 39px;
            padding: 9px 10px;
            color: #fff;
            font-size: 11px;
            letter-spacing: .5px;
        }

        .group-header .activity-group {
            background: #3159b7;
        }

        .group-header .quiz-group {
            background: #087e9b;
        }

        .group-header .exam-group {
            background: #6b55a7;
        }

        .column-header th {
            top: 69px;
            height: 36px;
            padding: 8px 9px;
            font-size: 10px;
            color: var(--text-color);
            background: var(--activity-progress-bg, #f3f5f9);
        }

        .gradebook-table .student-column {
            position: sticky;
            left: 0;
            z-index: 4;
            width: 260px;
            min-width: 260px;
            max-width: 260px;
            text-align: left;
        }

        .gradebook-table thead .student-header {
            top: 30px;
            z-index: 8;
            padding: 10px 14px;
            color: var(--text-color);
            background: var(--activity-progress-bg, #e9edf5);
            border-right: 2px solid var(--activity-border, #d8deea);
        }

        .gradebook-table tbody .student-column {
            z-index: 2;
            padding: 8px 12px;
            background: var(--activity-card-bg, #fff);
            border-right: 2px solid var(--activity-border, #d8deea);
        }

        .activity-column,
        .quiz-column {
            min-width: 76px;
        }

        .exam-column {
            min-width: 82px;
        }

        .gradebook-table tbody tr:hover td {
            background: var(--activity-progress-bg, #f8faff);
        }

        .gradebook-table tbody tr:hover .student-column {
            background: var(--activity-progress-bg, #f0f4ff);
        }

        .student-cell {
            display: flex;
            align-items: center;
            gap: 9px;
            white-space: nowrap;
        }

        .student-number {
            display: inline-grid;
            place-items: center;
            width: 25px;
            height: 25px;
            flex: 0 0 25px;
            border-radius: 7px;
            background: var(--activity-icon-blue-bg, #edf1ff);
            color: var(--academic-blue-dark, #3456b8);
            font-size: 10px;
            font-weight: 800;
        }

        .student-details {
            display: block;
            min-width: 0;
        }

        .student-details strong {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            color: var(--text-color);
            font-size: 12px;
        }

        .student-details small {
            display: block;
            margin-top: 3px;
            color: var(--text-secondary);
            font-size: 10px;
        }

        .activity-select-header {
            min-width: 150px;
            vertical-align: middle;
        }

        .activity-select-header>span {
            display: block;
            margin-bottom: 5px;
        }

        .reading-activity-select {
            width: 138px;
            max-width: 100%;
            min-height: 27px;
            padding: 3px 5px;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 5px;
            background: #fff;
            color: #24324a;
            font-size: 10px;
            font-weight: 600;
        }

        .score-cell {
            position: relative;
        }

        .score-input-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .fill-handle {
            position: absolute;
            width: 7px;
            height: 7px;
            right: -1px;
            bottom: -1px;
            border: 1px solid #fff;
            border-radius: 1px;
            background: #3159b7;
            cursor: crosshair;
            opacity: 0;
            z-index: 2;
        }

        .score-input-wrap:hover .fill-handle,
        .score-input:focus+.fill-handle {
            opacity: 1;
        }

        .score-input-wrap.is-fill-source .fill-handle {
            opacity: 1;
            background: #087e9b;
            transform: scale(1.35);
        }

        .score-cell.fill-preview {
            background: rgba(49, 89, 183, .12) !important;
        }

        .score-cell.fill-preview .score-input {
            border-color: #3159b7;
            background: #fff;
        }

        .score-input {
            width: 58px;
            height: 31px;
            padding: 4px 5px;
            border: 1px solid transparent;
            border-radius: 6px;
            background: transparent;
            color: var(--text-color);
            text-align: center;
            font: inherit;
            font-size: 11px;
            outline: none;
        }

        .score-input:hover {
            border-color: var(--activity-border, #dfe3eb);
            background: var(--activity-card-bg, #fff);
        }

        .score-input:focus {
            border-color: var(--academic-blue-dark, #4968c4);
            background: var(--activity-card-bg, #fff);
            box-shadow: 0 0 0 2px rgba(73, 104, 196, .1);
        }

        .gradebook-footer {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 15px;
            color: var(--text-secondary);
            font-size: 11px;
            background: var(--activity-progress-bg, #f8f9fb);
        }

        .gradebook-footer strong {
            color: var(--text-color);
        }

        .no-students {
            padding: 30px;
            text-align: center;
            color: var(--text-secondary);
            font-size: 13px;
        }

        .empty-state {
            min-height: 170px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 25px;
            color: var(--text-secondary);
        }

        .empty-state>i {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .empty-state strong {
            color: var(--text-color);
            font-size: 13px;
        }

        .empty-state p {
            margin: 5px 0 0;
            font-size: 12px;
        }

        .prototype-notice {
            display: flex;
            gap: 11px;
            margin-top: 15px;
            padding: 13px 15px;
            border: 1px solid #d9e5fb;
            border-radius: 11px;
            background: #f2f7ff;
            color: #31518e;
            font-size: 12px;
        }

        .prototype-notice>i {
            margin-top: 2px;
            font-size: 16px;
        }

        .prototype-notice strong {
            display: block;
            margin-bottom: 3px;
        }

        .prototype-notice p {
            margin: 0;
            line-height: 1.5;
        }

        @media (max-width:768px) {

            .page-heading,
            .class-info-card,
            .gradebook-toolbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .class-info-side {
                width: 100%;
                padding: 12px 0 0;
                border-left: 0;
                border-top: 1px solid var(--activity-border, #e7eaf0);
            }

            .toolbar-actions {
                width: 100%;
            }

            .search-field {
                flex: 1;
                width: auto;
            }

            .table-note {
                align-items: flex-start;
                flex-direction: column;
            }

            .grades-page {
                height: auto;
                min-height: calc(100vh - 100px);
            }

            .gradebook-card {
                min-height: 420px;
                flex: 0 0 auto;
            }

            .gradebook-scroll {
                min-height: 320px;
                max-height: 60vh;
                overflow: auto;
            }
        }

        @media print {

            .sidebar,
            .topbar,
            .sidebar-overlay,
            .page-heading .btn-secondary-custom,
            .toolbar-actions,
            .prototype-notice {
                display: none !important;
            }

            .main-content {
                margin: 0 !important;
                padding: 0 !important;
            }

            .grades-page {
                height: auto;
                min-height: 0;
                display: block;
            }

            .gradebook-card {
                display: block;
                min-height: 0;
            }

            .gradebook-scroll {
                max-height: none;
                min-height: 0;
                overflow: visible;
            }

            .gradebook-card,
            .class-info-card {
                box-shadow: none;
                break-inside: avoid;
            }

            .gradebook-table {
                font-size: 8px;
            }

            .score-input {
                border: 0;
            }
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const search = document.getElementById("studentSearch");
            const table = document.getElementById("gradebookTable");
            const noStudents = document.getElementById("noStudents");
            const visibleStudents = document.getElementById("visibleStudents");

            if (!table) return;

            if (search) {
                search.addEventListener("input", function() {
                    const query = this.value.trim().toLowerCase();
                    const rows = Array.from(table.querySelectorAll("tbody tr[data-search]"));
                    let visible = 0;

                    rows.forEach(function(row) {
                        const matches = row.dataset.search.includes(query);
                        row.hidden = !matches;
                        if (matches) visible++;
                    });

                    if (noStudents) noStudents.hidden = visible !== 0;
                    if (visibleStudents) visibleStudents.textContent = visible;
                });
            }

            // Dropdowns are UI-only labels in this prototype; no data is fetched.
            table.querySelectorAll(".reading-activity-select").forEach(function(select) {
                select.addEventListener("change", function() {
                    this.title = this.options[this.selectedIndex]?.text || "";
                });
            });

            // Spreadsheet-style drag fill: drag the small handle from a source cell
            // to another cell or range to copy the source value into the selected range.
            let fillState = null;

            function clearFillPreview() {
                table.querySelectorAll(".fill-preview").forEach(function(cell) {
                    cell.classList.remove("fill-preview");
                });
                table.querySelectorAll(".is-fill-source").forEach(function(wrap) {
                    wrap.classList.remove("is-fill-source");
                });
            }

            function getInputCell(input) {
                return input ? input.closest("td.score-cell") : null;
            }

            function getGridPosition(cell) {
                const row = cell.closest("tr");
                const bodyRows = Array.from(table.querySelectorAll("tbody tr[data-search]"));
                const rowIndex = bodyRows.indexOf(row);
                const cells = Array.from(row.querySelectorAll("td.score-cell"));
                const colIndex = cells.indexOf(cell);
                return {
                    rowIndex,
                    colIndex,
                    row,
                    cells
                };
            }

            function showFillPreview(sourceCell, targetCell) {
                clearFillPreview();
                if (!sourceCell || !targetCell) return;

                const source = getGridPosition(sourceCell);
                const target = getGridPosition(targetCell);
                if (source.rowIndex < 0 || target.rowIndex < 0 || source.colIndex < 0 || target.colIndex < 0) return;

                const minRow = Math.min(source.rowIndex, target.rowIndex);
                const maxRow = Math.max(source.rowIndex, target.rowIndex);
                const minCol = Math.min(source.colIndex, target.colIndex);
                const maxCol = Math.max(source.colIndex, target.colIndex);
                const rows = Array.from(table.querySelectorAll("tbody tr[data-search]"));

                for (let r = minRow; r <= maxRow; r++) {
                    const rowCells = Array.from(rows[r].querySelectorAll("td.score-cell"));
                    for (let c = minCol; c <= maxCol; c++) {
                        if (rowCells[c]) rowCells[c].classList.add("fill-preview");
                    }
                }

                const sourceWrap = sourceCell.querySelector(".score-input-wrap");
                if (sourceWrap) sourceWrap.classList.add("is-fill-source");
            }

            table.addEventListener("pointerdown", function(event) {
                const handle = event.target.closest(".fill-handle");
                if (!handle) return;

                const sourceInput = handle.parentElement.querySelector(".score-input");
                const sourceCell = getInputCell(sourceInput);
                if (!sourceInput || !sourceCell || sourceInput.value === "") return;

                event.preventDefault();
                fillState = {
                    sourceInput: sourceInput,
                    sourceCell: sourceCell,
                    value: sourceInput.value
                };

                showFillPreview(sourceCell, sourceCell);
            });

            table.addEventListener("pointerover", function(event) {
                if (!fillState) return;
                const targetCell = event.target.closest("td.score-cell");
                if (targetCell) showFillPreview(fillState.sourceCell, targetCell);
            });

            function finishFill(event) {
                if (!fillState) return;

                const target = document.elementFromPoint(event.clientX, event.clientY);
                const targetCell = target ? target.closest("td.score-cell") : null;

                if (targetCell) {
                    const source = getGridPosition(fillState.sourceCell);
                    const destination = getGridPosition(targetCell);
                    if (source.rowIndex >= 0 && destination.rowIndex >= 0 &&
                        source.colIndex >= 0 && destination.colIndex >= 0) {

                        const minRow = Math.min(source.rowIndex, destination.rowIndex);
                        const maxRow = Math.max(source.rowIndex, destination.rowIndex);
                        const minCol = Math.min(source.colIndex, destination.colIndex);
                        const maxCol = Math.max(source.colIndex, destination.colIndex);
                        const rows = Array.from(table.querySelectorAll("tbody tr[data-search]"));

                        for (let r = minRow; r <= maxRow; r++) {
                            const rowCells = Array.from(rows[r].querySelectorAll("td.score-cell"));
                            for (let c = minCol; c <= maxCol; c++) {
                                const input = rowCells[c]?.querySelector(".score-input");
                                if (input && input !== fillState.sourceInput) {
                                    input.value = fillState.value;
                                    input.dataset.autoProgress = "false";
                                    input.dispatchEvent(new Event("input", {
                                        bubbles: true
                                    }));
                                    input.dispatchEvent(new Event("change", {
                                        bubbles: true
                                    }));
                                }
                            }
                        }
                    }
                }

                clearFillPreview();
                fillState = null;
            }

            document.addEventListener("pointerup", finishFill);
            document.addEventListener("pointercancel", function() {
                clearFillPreview();
                fillState = null;
            });
        });
    </script>
</body>