<?php
/* CLASS GRADEBOOK - HTML-ONLY MOCKUP
   No database connection and no grade-saving functionality yet. */
session_start();
include "globals/checks.php";
include "globals/head.php";
?>

<body>
    <?php include "globals/sidebar.php"; ?>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <?php include "globals/topbar.php"; ?>

    <main class="main-content">
        <div class="content-wrapper gradebook-page">
            <div class="page-heading">
                <div>
                    <div class="page-eyebrow"><i class="bi bi-journal-check"></i> CLASS MANAGEMENT</div>
                    <h2>Class Gradebook</h2>
                    <p>Record and review student scores for activities, quizzes, and examinations.</p>
                </div>
                <a href="class_code.php" class="btn-secondary-custom"><i class="bi bi-arrow-left"></i> Back to Class Codes</a>
            </div>

            <section class="class-info-card">
                <div class="class-info-main">
                    <div class="class-icon"><i class="bi bi-book-half"></i></div>
                    <div>
                        <span class="info-label">COURSE / CLASS</span>
                        <h3>COURSE CODE — Class Description</h3>
                        <p><i class="bi bi-calendar3"></i> Academic Year 2026–2027 &nbsp;•&nbsp; 1st Semester</p>
                    </div>
                </div>
                <div class="class-info-side">
                    <span class="info-label">GRADE COMPONENTS</span>
                    <strong>10 Activities · 4 Quizzes · 2 Exams</strong>
                </div>
            </section>

            <section class="gradebook-toolbar">
                <div class="gradebook-title">
                    <div class="section-icon"><i class="bi bi-table"></i></div>
                    <div>
                        <h5>Student Scores</h5>
                        <p>Enter scores in the cells. This is a visual prototype; entries are not saved.</p>
                    </div>
                </div>
                <div class="toolbar-actions">
                    <label class="search-field"><i class="bi bi-search"></i><input type="search" id="studentSearch" placeholder="Search student..." aria-label="Search student"></label>
                    <button type="button" class="btn-secondary-custom" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
                </div>
            </section>

            <section class="gradebook-card">
                <div class="table-note">
                    <span><i class="bi bi-info-circle"></i> Use the horizontal scrollbar to view all grading columns.</span>
                    <span><i class="bi bi-pencil-square"></i> Editable score cells</span>
                </div>
                <div class="gradebook-scroll">
                    <table class="gradebook-table" id="gradebookTable">
                        <thead>
                            <tr class="group-header">
                                <th class="student-column student-header" rowspan="2">Student Name</th>
                                <th class="activity-group" colspan="10">Activities</th>
                                <th class="quiz-group" colspan="4">Quizzes</th>
                                <th class="exam-group" colspan="2">Examinations</th>
                            </tr>
                            <tr class="column-header">
                                <?php for ($i = 1; $i <= 10; $i++): ?><th class="activity-column">ACT <?= $i ?></th><?php endfor; ?>
                                <?php for ($i = 1; $i <= 4; $i++): ?><th class="quiz-column">QUIZ <?= $i ?></th><?php endfor; ?>
                                <?php for ($i = 1; $i <= 2; $i++): ?><th class="exam-column">EXAM <?= $i ?></th><?php endfor; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $students = ["Student Name 01", "Student Name 02", "Student Name 03", "Student Name 04", "Student Name 05", "Student Name 06", "Student Name 07", "Student Name 08", "Student Name 09", "Student Name 10"];
                            foreach ($students as $index => $student): ?>
                                <tr>
                                    <td class="student-column student-name"><span class="student-number"><?= str_pad((string)($index + 1), 2, "0", STR_PAD_LEFT) ?></span><span><?= htmlspecialchars($student, ENT_QUOTES, "UTF-8") ?></span></td>
                                    <?php for ($i = 1; $i <= 10; $i++): ?><td><input class="score-input" type="number" min="0" step="0.01" aria-label="<?= htmlspecialchars($student) ?> Activity <?= $i ?>" placeholder="—"></td><?php endfor; ?>
                                    <?php for ($i = 1; $i <= 4; $i++): ?><td><input class="score-input" type="number" min="0" step="0.01" aria-label="<?= htmlspecialchars($student) ?> Quiz <?= $i ?>" placeholder="—"></td><?php endfor; ?>
                                    <?php for ($i = 1; $i <= 2; $i++): ?><td><input class="score-input" type="number" min="0" step="0.01" aria-label="<?= htmlspecialchars($student) ?> Exam <?= $i ?>" placeholder="—"></td><?php endfor; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="no-students" id="noStudents" hidden>No students match your search.</div>
                </div>
                <div class="gradebook-footer"><span><strong id="visibleStudents">10</strong> sample students</span><span>26 columns including student name</span></div>
            </section>

            <div class="prototype-notice"><i class="bi bi-lightbulb"></i>
                <div><strong>Prototype mode</strong>
                    <p>Scores can be typed into the cells for layout testing, but they will disappear when the page is refreshed. Database loading, score computation, and saving will be added later.</p>
                </div>
            </div>
        </div>
    </main>
    <?php require_once "./globals/scripts.php"; ?>

    <style>
        .gradebook-page {
            padding-bottom: 35px
        }

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 22px
        }

        .page-eyebrow {
            color: var(--academic-indigo, var(--academic-blue-dark, #2446a8));
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.1px;
            margin-bottom: 7px
        }

        .page-eyebrow i {
            margin-right: 5px
        }

        .page-heading h2 {
            margin: 0;
            color: var(--text-color);
            font-size: 25px;
            font-weight: 750
        }

        .page-heading p {
            margin: 6px 0 0;
            color: var(--text-secondary);
            font-size: 14px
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
            white-space: nowrap
        }

        .btn-secondary-custom:hover {
            background: var(--activity-progress-bg, #f3f5f9);
            color: var(--text-color)
        }

        .class-info-card,
        .gradebook-toolbar,
        .gradebook-card {
            background: var(--activity-card-bg, var(--card-bg, #fff));
            border: 1px solid var(--activity-border, #e7eaf0);
            border-radius: 14px;
            box-shadow: 0 4px 14px var(--shadow-color, rgba(20, 35, 70, .05))
        }

        .class-info-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 18px 20px;
            margin-bottom: 18px
        }

        .class-info-main {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0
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
            font-size: 20px
        }

        .info-label {
            display: block;
            color: var(--text-secondary);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .7px;
            margin-bottom: 5px
        }

        .class-info-card h3 {
            margin: 0;
            color: var(--text-color);
            font-size: 16px;
            font-weight: 750
        }

        .class-info-card p {
            margin: 5px 0 0;
            color: var(--text-secondary);
            font-size: 12px
        }

        .class-info-side {
            padding-left: 20px;
            border-left: 1px solid var(--activity-border, #e7eaf0)
        }

        .class-info-side strong {
            color: var(--text-color);
            font-size: 13px
        }

        .gradebook-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 16px 18px;
            margin-bottom: 12px
        }

        .gradebook-title {
            display: flex;
            align-items: center;
            gap: 11px
        }

        .section-icon {
            width: 39px;
            height: 39px;
            flex: 0 0 39px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: var(--activity-icon-blue-bg, #edf1ff);
            color: var(--academic-blue-dark, #3456b8)
        }

        .gradebook-title h5 {
            margin: 0;
            color: var(--text-color);
            font-size: 14px;
            font-weight: 750
        }

        .gradebook-title p {
            margin: 4px 0 0;
            color: var(--text-secondary);
            font-size: 11px
        }

        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 9px
        }

        .search-field {
            position: relative;
            display: block;
            width: 220px
        }

        .search-field i {
            position: absolute;
            top: 50%;
            left: 11px;
            transform: translateY(-50%);
            color: var(--text-secondary);
            font-size: 12px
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
            outline: none
        }

        .search-field input:focus {
            border-color: var(--academic-blue-dark, #4968c4)
        }

        .gradebook-card {
            overflow: hidden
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
            border-bottom: 1px solid var(--activity-border, #e7eaf0)
        }

        .table-note i {
            margin-right: 5px;
            color: var(--academic-blue-dark, #4968c4)
        }

        .gradebook-scroll {
            width: 100%;
            overflow: auto;
            max-height: calc(100vh - 340px);
            min-height: 300px
        }

        .gradebook-table {
            width: max-content;
            min-width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            color: var(--text-color);
            font-size: 11px
        }

        .gradebook-table th,
        .gradebook-table td {
            border-right: 1px solid var(--activity-border, #e7eaf0);
            border-bottom: 1px solid var(--activity-border, #e7eaf0);
            text-align: center
        }

        .gradebook-table thead th {
            position: sticky;
            z-index: 3;
            white-space: nowrap;
            font-weight: 800
        }

        .group-header th {
            top: 0;
            height: 39px;
            padding: 9px 10px;
            color: #fff;
            font-size: 11px;
            letter-spacing: .5px
        }

        .group-header .activity-group {
            background: #3159b7
        }

        .group-header .quiz-group {
            background: #087e9b
        }

        .group-header .exam-group {
            background: #6b55a7
        }

        .column-header th {
            top: 39px;
            height: 36px;
            padding: 8px 9px;
            font-size: 10px;
            color: var(--text-color);
            background: var(--activity-progress-bg, #f3f5f9)
        }

        .gradebook-table .student-column {
            position: sticky;
            left: 0;
            z-index: 4;
            width: 230px;
            min-width: 230px;
            max-width: 230px;
            text-align: left
        }

        .gradebook-table thead .student-header {
            top: 0;
            z-index: 6;
            padding: 10px 14px;
            color: var(--text-color);
            background: var(--activity-progress-bg, #e9edf5);
            border-right: 2px solid var(--activity-border, #d8deea)
        }

        .gradebook-table tbody .student-column {
            z-index: 2;
            padding: 8px 12px;
            background: var(--activity-card-bg, #fff);
            border-right: 2px solid var(--activity-border, #d8deea);
            font-weight: 700
        }

        .activity-column,
        .quiz-column {
            min-width: 76px
        }

        .exam-column {
            min-width: 82px
        }

        .gradebook-table tbody tr:hover td {
            background: var(--activity-progress-bg, #f8faff)
        }

        .gradebook-table tbody tr:hover .student-column {
            background: var(--activity-progress-bg, #f0f4ff)
        }

        .student-name {
            white-space: nowrap
        }

        .student-number {
            display: inline-grid;
            place-items: center;
            width: 25px;
            height: 25px;
            margin-right: 8px;
            border-radius: 7px;
            background: var(--activity-icon-blue-bg, #edf1ff);
            color: var(--academic-blue-dark, #3456b8);
            font-size: 10px;
            font-weight: 800
        }

        .score-input {
            width: 58px;
            height: 30px;
            padding: 4px 5px;
            border: 1px solid transparent;
            border-radius: 6px;
            background: transparent;
            color: var(--text-color);
            text-align: center;
            font: inherit;
            font-size: 11px;
            outline: none
        }

        .score-input:hover {
            border-color: var(--activity-border, #dfe3eb);
            background: var(--activity-card-bg, #fff)
        }

        .score-input:focus {
            border-color: var(--academic-blue-dark, #4968c4);
            background: var(--activity-card-bg, #fff);
            box-shadow: 0 0 0 2px rgba(73, 104, 196, .1)
        }

        .gradebook-footer {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 15px;
            color: var(--text-secondary);
            font-size: 11px;
            background: var(--activity-progress-bg, #f8f9fb)
        }

        .gradebook-footer strong {
            color: var(--text-color)
        }

        .no-students {
            padding: 35px;
            text-align: center;
            color: var(--text-secondary);
            font-size: 13px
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
            font-size: 12px
        }

        .prototype-notice>i {
            margin-top: 2px;
            font-size: 16px
        }

        .prototype-notice strong {
            display: block;
            margin-bottom: 3px
        }

        .prototype-notice p {
            margin: 0;
            line-height: 1.5
        }

        @media(max-width:768px) {

            .page-heading,
            .class-info-card,
            .gradebook-toolbar {
                align-items: flex-start;
                flex-direction: column
            }

            .class-info-side {
                width: 100%;
                padding: 12px 0 0;
                border-left: 0;
                border-top: 1px solid var(--activity-border, #e7eaf0)
            }

            .toolbar-actions {
                width: 100%
            }

            .search-field {
                flex: 1;
                width: auto
            }

            .table-note {
                align-items: flex-start;
                flex-direction: column
            }

            .gradebook-scroll {
                max-height: calc(100vh - 300px)
            }
        }

        @media print {

            .sidebar,
            .topbar,
            .sidebar-overlay,
            .page-heading .btn-secondary-custom,
            .toolbar-actions,
            .prototype-notice {
                display: none !important
            }

            .main-content {
                margin: 0 !important;
                padding: 0 !important
            }

            .gradebook-scroll {
                max-height: none;
                overflow: visible
            }

            .gradebook-card,
            .class-info-card {
                box-shadow: none;
                break-inside: avoid
            }

            .gradebook-table {
                font-size: 8px
            }

            .score-input {
                border: 0
            }
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const search = document.getElementById('studentSearch');
            const table = document.getElementById('gradebookTable');
            const empty = document.getElementById('noStudents');
            const count = document.getElementById('visibleStudents');
            search.addEventListener('input', function() {
                const q = this.value.trim().toLowerCase();
                let visible = 0;
                table.querySelectorAll('tbody tr').forEach(function(row) {
                    const match = row.querySelector('.student-name').textContent.toLowerCase().includes(q);
                    row.hidden = !match;
                    if (match) visible++;
                });
                empty.hidden = visible !== 0;
                count.textContent = visible;
            });
        });
    </script>
</body>