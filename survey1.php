<?php
session_start();

// Check if the survey has already been completed
if (isset($_SESSION['survey_completed']) && $_SESSION['survey_completed'] === true) {
    header("Location: survey_completed.php");
    exit();
}

if (isset($_GET['program'])) {
    $_SESSION['selected_program'] = $_GET['program'];
} else if (!isset($_SESSION['selected_program'])) {
    // If no program is selected and not already in session, redirect to index.php
    header("Location: index.php");
    exit();
}

include_once 'config/db.php';

// Check if this survey has already been submitted in the current session
$session_key = 'survey_submitted_area1';
if (isset($_SESSION[$session_key]) && $_SESSION[$session_key] === true) {
    header("Location: submission_success.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $questions = [];
    // The number of questions will be determined dynamically later
    // For now, let's assume a placeholder for the maximum possible questions
    for ($i = 1; $i <= 35; $i++) {
        $q_name = 'q' . $i;
        $questions[$q_name] = isset($_POST[$q_name]) ? (int)$_POST[$q_name] : null;
    }

    // Collect comments/suggestions
    $comments = [];
    for ($i = 1; $i <= 7; $i++) {
        $comment_name = 'comments_section' . $i;
        $comments[$comment_name] = isset($_POST[$comment_name]) ? $_POST[$comment_name] : null;
    }

    $columns = implode(', ', array_keys($questions));
    $placeholders = implode(', ', array_fill(0, count($questions), '?'));

    // Add comment columns and placeholders
    if (!empty($comments)) {
        $comment_columns = implode(', ', array_keys($comments));
        $comment_placeholders = implode(', ', array_fill(0, count($comments), '?'));
        $columns .= ', ' . $comment_columns;
        $placeholders .= ', ' . $comment_placeholders;
    }

    $role = $_SESSION['user_role'] ?? null; // Capture role from session variable

    // Add selected program, role, user_id, and user_role to columns and placeholders
    $columns .= ', program, role, user_id, user_role';
    $placeholders .= ', ?, ?, ?, ?';

    $values = array_values($questions);
    if (!empty($comments)) {
        $values = array_merge($values, array_values($comments));
    }
    // Add selected program, role, user_id, and user_role to values
    $values[] = $_SESSION['selected_program'];
    $values[] = $role;
    $values[] = $_SESSION['user_id'];
    $values[] = $_SESSION['user_role'];

    $sql = "INSERT INTO course_evaluation_responses ($columns, submitted_at) VALUES ($placeholders, NOW())";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $types = str_repeat('i', count($questions)); // 'i' for integer questions
        if (!empty($comments)) {
            $types .= str_repeat('s', count($comments)); // 's' for string comments
        }
        $types .= 'ssss'; // 's' for the program string, 's' for the role string, 's' for user_id, and 's' for user_role
        $stmt->bind_param($types, ...$values);

        if ($stmt->execute()) {
            // Set session flag to prevent re-submission
            $_SESSION[$session_key] = true;
            // Redirect to a thank you page or results page
            header("Location: submission_success.php");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
    $conn->close();
}

function render_rating($name) {
    $labels = [
        5 => '5',
        4 => '4',
        3 => '3',
        2 => '2',
        1 => '1',
    ];
    echo '<div class="rating-bar">';
    foreach ($labels as $val => $label) {
        echo '<input type="radio" id="'.$name.'_'.$val.'" name="'.$name.'" value="'.$val.'" required>';
        echo '<label for="'.$name.'_'.$val.'">'.$label.'</label>';
    }
    echo '</div>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Evaluation (Classroom and Clinical)</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f6f8fa;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 700px;
            margin: 32px auto;
            background: #fff;
            padding: 24px 32px;
            border-radius: 14px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
        }
        h2 {
            text-align: center;
            margin-bottom: 18px;
            font-weight: 600;
            color: #2d3a4a;
        }
        h3 {
            text-align: left;
            margin: 32px 0 18px 0;
            font-size: 1.15rem;
            color: #3b4a5a;
            font-weight: 500;
        }
        .rating-guide {
            background: #f0f4fa;
            border-left: 4px solid #186098;
            padding: 12px 18px;
            margin-bottom: 28px;
            font-size: 15px;
            color: #3b4a5a;
        }
        form {
            margin: 0;
        }
        .section {
            margin-bottom: 18px;
        }
        .question-card {
            background: #f8fafc;
            border-radius: 10px;
            box-shadow: 0 1px 4px rgba(80,120,200,0.04);
            padding: 18px 16px 12px 16px;
            margin-bottom: 18px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .question-card label {
            font-weight: 400;
            color: #2d3a4a;
            font-size: 1rem;
            margin-bottom: 0;
        }
        .rating-bar {
            display: flex;
            gap: 10px;
            margin-top: 2px;
            justify-content: center;
        }
        .rating-bar input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 1px;
            height: 1px;
            overflow: hidden;
        }
        .rating-bar label {
            display: inline-block;
            background: #e3eafc;
            color: #3b4a5a;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s;
            font-weight: 500;
            border: 1.5px solid #c3d2f7;
            min-width: 32px;
            text-align: center;
            box-shadow: 0 1px 2px rgba(80,120,200,0.04);
        }
        .rating-bar input[type="radio"]:checked + label {
            background: #186098;
            color: #fff;
            border-color: #186098;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(80,120,200,0.10);
        }
        .rating-bar label:hover, .rating-bar label:focus {
            background: #124C7A;
            color: #fff;
            outline: none;
        }
        button {
            background: linear-gradient(90deg, #186098 60%, #124C7A 100%);
            color: #fff;
            border: none;
            padding: 14px 0;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            margin: 32px 0 0 0;
            box-shadow: 0 2px 8px rgba(80,120,200,0.08);
            transition: background 0.2s;
        }
        button:hover {
            background: linear-gradient(90deg, #124C7A 60%, #186098 100%);
        }
        @media (max-width: 1024px) {
            .container {
                max-width: 90%;
                margin: 20px auto;
                padding: 20px;
            }
        }

        @media (max-width: 768px) {
            .container {
                max-width: 95%;
                margin: 15px auto;
                padding: 15px;
            }
            h2 {
                font-size: 1.8rem;
            }
            h3 {
                font-size: 1.1rem;
            }
            .rating-guide, .standard-desc, .question-card label {
                font-size: 0.95rem;
            }
            .rating-bar label {
                padding: 6px 12px;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            .container {
                max-width: 100%;
                margin: 0;
                padding: 10px;
                border-radius: 0;
                box-shadow: none;
            }
            h2 {
                font-size: 1.5rem;
                margin-bottom: 15px;
            }
            h3 {
                font-size: 1rem;
                margin: 25px 0 15px 0;
            }
            .rating-guide, .standard-desc, .question-card label {
                font-size: 0.9rem;
            }
            .question-card {
                padding: 15px;
            }
            .rating-bar {
                flex-wrap: wrap;
                justify-content: center;
                gap: 8px;
            }
            .rating-bar label {
                padding: 5px 10px;
                font-size: 0.85rem;
                min-width: 28px;
            }
            button {
                padding: 12px 0;
                font-size: 1rem;
                margin-top: 25px;
            }
        }
        .standard-box {
            background: #eaf3ff;
            border-left: 4px solid #186098;
            padding: 14px 18px 10px 18px;
            margin-bottom: 18px;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(80,120,200,0.04);
        }
        .standard-title {
            font-weight: 600;
            color: #186098;
            font-size: 1.05rem;
            margin-bottom: 4px;
        }
        .standard-desc {
            color: #3b4a5a;
            font-size: 0.98rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Course / Subject Evaluation </h2>
        <div class="rating-guide">
            <strong>Rating Guide:</strong><br>
            5 – Excellent : Exceeds expectations; serves as model of best practice<br>
            4 – Very Good : Consistently meets expectations at a high level<br>
            3 – Satisfactory : Meets basic expectations with minor areas for improvement<br>
            2 – Needs Improvement : Often below expectations; requires support and development<br>
            1 – Unsatisfactory : Consistently fails to meet expectations
        </div>
        <form method="post" action="">
            <div class="section">
                <h3>1. Course / Subject Design and Alignment</h3>
                <div class="standard-box">
                    <div class="standard-title">Focus:</div>
                    <div class="standard-desc">Clarity, relevance, and alignment of the course with program outcomes and CHED PSG.</div>
                </div>
                <div class="question-card">
                    <label>1. Course objectives and intended learning outcomes are clearly stated and communicated.</label>
                    <?php render_rating('q1'); ?>
                </div>
                <div class="question-card">
                    <label>2. Course content is current, evidence-based, and aligned with CHED PSG and institutional goals.</label>
                    <?php render_rating('q2'); ?>
                </div>
                <div class="question-card">
                    <label>3. Learning outcomes are achievable, measurable, and relevant to the profession.</label>
                    <?php render_rating('q3'); ?>
                </div>
                <div class="question-card">
                    <label>4. The course integrates Primary Health Care (PHC) and social accountability principles.</label>
                    <?php render_rating('q4'); ?>
                </div>
                <div class="question-card">
                    <label>5. The syllabus, grading criteria, and requirements are provided at the beginning of the term.</label>
                    <?php render_rating('q5'); ?>
                </div>
                <div class="question-card">
                    <label for="comments_section1">Please provide your comments, suggestions, or clarifications to further improve this section.</label>
                    <textarea id="comments_section1" name="comments_section1" rows="4" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" required></textarea>
                </div>
            </div>
        
            <div class="section">
                <h3>2. Teaching and Learning Process</h3>
                <div class="standard-box">
                    <div class="standard-title">Focus:</div>
                    <div class="standard-desc">Appropriateness, effectiveness, and engagement of instructional delivery.</div>
                </div>
                <div class="question-card">
                    <label>1. Teaching strategies encourage active, student-centered learning.</label>
                    <?php render_rating('q6'); ?>
                </div>
                <div class="question-card">
                    <label>2. Learning activities develop critical thinking, problem-solving, and clinical reasoning.</label>
                    <?php render_rating('q7'); ?>
                </div>
                <div class="question-card">
                    <label>3. Instruction integrates theory with practice (laboratory, simulation, or clinical experience).</label>
                    <?php render_rating('q8'); ?>
                </div>
                <div class="question-card">
                    <label>4. Opportunities are provided for collaboration, discussion, and teamwork.</label>
                    <?php render_rating('q9'); ?>
                </div>
                <div class="question-card">
                    <label>5. Teaching methods reflect the values of equity, compassion, and community orientation.</label>
                    <?php render_rating('q10'); ?>
                </div>
                <div class="question-card">
                    <label for="comments_section2">Please provide your comments, suggestions, or clarifications to further improve this section.</label>
                    <textarea id="comments_section2" name="comments_section2" rows="4" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" required></textarea>
                </div>
            </div>
        
            <div class="section">
                <h3>3. Assessment of Learning</h3>
                <div class="standard-box">
                    <div class="standard-title">Focus:</div>
                    <div class="standard-desc">Fairness, validity, and consistency of assessments with intended outcomes.</div>
                </div>
                <div class="question-card">
                    <label>1. Assessments are aligned with course outcomes and competencies.</label>
                    <?php render_rating('q11'); ?>
                </div>
                <div class="question-card">
                    <label>2. Variety of assessment tools (quizzes, OSCEs, reports, reflections) are used.</label>
                    <?php render_rating('q12'); ?>
                </div>
                <div class="question-card">
                    <label>3. Grading criteria are fair, transparent, and consistently applied.</label>
                    <?php render_rating('q13'); ?>
                </div>
                <div class="question-card">
                    <label>4. Feedback on performance is timely and constructive.</label>
                    <?php render_rating('q14'); ?>
                </div>
                <div class="question-card">
                    <label>5. Assessments measure knowledge, skills, and professional attitudes.</label>
                    <?php render_rating('q15'); ?>
                </div>
                <div class="question-card">
                    <label for="comments_section3">Please provide your comments, suggestions, or clarifications to further improve this section.</label>
                    <textarea id="comments_section3" name="comments_section3" rows="4" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" required></textarea>
                </div>
            </div>
        
            <div class="section">
                <h3>4. Course / Subject Management and Organization</h3>
                <div class="standard-box">
                    <div class="standard-title">Focus:</div>
                    <div class="standard-desc">Efficiency, coordination, and communication throughout the course.</div>
                </div>
                <div class="question-card">
                    <label>1. Course / subject schedule, requirements, and activities are well-organized and clearly communicated.</label>
                    <?php render_rating('q16'); ?>
                </div>
                <div class="question-card">
                    <label>2. Expectations and deadlines are reasonable and consistently enforced.</label>
                    <?php render_rating('q17'); ?>
                </div>
                <div class="question-card">
                    <label>3. Coordination among faculty and clinical preceptors is evident.</label>
                    <?php render_rating('q18'); ?>
                </div>
                <div class="question-card">
                    <label>4. Course / subject announcements and updates are timely.</label>
                    <?php render_rating('q19'); ?>
                </div>
                <div class="question-card">
                    <label>5. Course / subject administration supports smooth conduct of learning activities.</label>
                    <?php render_rating('q20'); ?>
                </div>
                <div class="question-card">
                    <label for="comments_section4">Please provide your comments, suggestions, or clarifications to further improve this section.</label>
                    <textarea id="comments_section4" name="comments_section4" rows="4" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" required></textarea>
                </div>
            </div>
        
            <div class="section">
                <h3>5. Learning Resources and Support</h3>
                <div class="standard-box">
                    <div class="standard-title">Focus:</div>
                    <div class="standard-desc">Availability, adequacy, and accessibility of materials, technology, and facilities.</div>
                </div>
                <div class="question-card">
                    <label>1. Learning materials (handouts, references, modules) are accessible and helpful.</label>
                    <?php render_rating('q21'); ?>
                </div>
                <div class="question-card">
                    <label>2. Facilities (classrooms, laboratories, simulation centers, clinical sites) are adequate and functional.</label>
                    <?php render_rating('q22'); ?>
                </div>
                <div class="question-card">
                    <label>3. ICT and online learning platforms are reliable and user-friendly.</label>
                    <?php render_rating('q23'); ?>
                </div>
                <div class="question-card">
                    <label>4. Equipment, specimens, or clinical resources are appropriate for the learning level.</label>
                    <?php render_rating('q24'); ?>
                </div>
                <div class="question-card">
                    <label>5. Academic and technical support are available when needed.</label>
                    <?php render_rating('q25'); ?>
                </div>
                <div class="question-card">
                    <label for="comments_section5">Please provide your comments, suggestions, or clarifications to further improve this section.</label>
                    <textarea id="comments_section5" name="comments_section5" rows="4" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" required></textarea>
                </div>
            </div>
        
            <div class="section">
                <h3>6. Learning Outcomes and Relevance</h3>
                <div class="standard-box">
                    <div class="standard-title">Focus:</div>
                    <div class="standard-desc">Achievement of course outcomes and contribution to professional competence.</div>
                </div>
                <div class="question-card">
                    <label>1. The course helped me achieve the intended learning outcomes.</label>
                    <?php render_rating('q26'); ?>
                </div>
                <div class="question-card">
                    <label>2. I developed competencies applicable to future professional practice.</label>
                    <?php render_rating('q27'); ?>
                </div>
                <div class="question-card">
                    <label>3. The course content is relevant to community and national health needs.</label>
                    <?php render_rating('q28'); ?>
                </div>
                <div class="question-card">
                    <label>4. I gained appreciation of teamwork and interdisciplinary collaboration.</label>
                    <?php render_rating('q29'); ?>
                </div>
                <div class="question-card">
                    <label>5. The course contributed to my development as a socially accountable health professional.</label>
                    <?php render_rating('q30'); ?>
                </div>
                <div class="question-card">
                    <label for="comments_section6">Please provide your comments, suggestions, or clarifications to further improve this section.</label>
                    <textarea id="comments_section6" name="comments_section6" rows="4" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" required></textarea>
                </div>
            </div>
        
            <div class="section">
                <h3>7. Overall Course Effectiveness and Continuous Improvement</h3>
                <div class="standard-box">
                    <div class="standard-title">Focus:</div>
                    <div class="standard-desc">General evaluation and recommendations for enhancement.</div>
                </div>
                <div class="question-card">
                    <label>1. The course met my expectations in terms of quality and relevance.</label>
                    <?php render_rating('q31'); ?>
                </div>
                <div class="question-card">
                    <label>2. Workload and requirements were appropriate to credit units.</label>
                    <?php render_rating('q32'); ?>
                </div>
                <div class="question-card">
                    <label>3. Teaching methods and assessments effectively supported learning.</label>
                    <?php render_rating('q33'); ?>
                </div>
                <div class="question-card">
                    <label>4. The course promoted values of compassion, ethics, and service.</label>
                    <?php render_rating('q34'); ?>
                </div>
                <div class="question-card">
                    <label>5. Overall, I am satisfied with this course/subject.</label>
                    <?php render_rating('q35'); ?>
                </div>
                <div class="question-card">
                    <label for="comments_section7">Please provide your comments, suggestions, or clarifications to further improve this section.</label>
                    <textarea id="comments_section7" name="comments_section7" rows="4" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;" required></textarea>
                </div>
            </div>
            <button type="submit">Submit Survey</button>
        </form>
    </div>
    <script>
        // Save form data to localStorage
        document.querySelectorAll('input, textarea').forEach(item => {
            item.addEventListener('input', event => {
                localStorage.setItem(event.target.name, event.target.value);
            });
        });

        // Load form data from localStorage
        window.addEventListener('load', () => {
            document.querySelectorAll('input, textarea').forEach(item => {
                if (localStorage.getItem(item.name)) {
                    item.value = localStorage.getItem(item.name);
                }
            });
        });

        // Clear localStorage on successful form submission
        document.querySelector('form').addEventListener('submit', () => {
            localStorage.clear();
        });
    </script>
</body>
</html>