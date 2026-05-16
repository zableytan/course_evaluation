<?php
require_once __DIR__ . '/config/db.php';

$selected_area = isset($_GET['area']) ? $_GET['area'] : 'area1';
$selected_program = isset($_GET['program']) ? $_GET['program'] : '';
$selected_role = isset($_GET['role']) ? $_GET['role'] : '';

// Initialize $selected_area to a default value or remove if no longer needed
// $selected_area = isset($_GET['area']) && isset($areas[$_GET['area']]) ? $_GET['area'] : 'area1';
// $area = $areas[$selected_area];

// Fetch distinct programs from the database
$programs = [];
$program_query = "SELECT DISTINCT program FROM course_evaluation_responses WHERE program IS NOT NULL AND program != '' ORDER BY program";
$role_query = "SELECT DISTINCT role FROM course_evaluation_responses WHERE role IS NOT NULL AND role != '' ORDER BY role";
$program_result = $conn->query($program_query);
    if ($program_result) {
        while ($row = $program_result->fetch_assoc()) {
            $programs[] = $row['program'];
        }
    }

    $roles = [];
    $role_result = $conn->query($role_query);
    if ($role_result) {
        while ($row = $role_result->fetch_assoc()) {
            $roles[] = $row['role'];
        }
    }

require_once __DIR__ . '/config/areas.php';

$selected_area = isset($_GET['area']) && isset($areas[$_GET['area']]) ? $_GET['area'] : 'area1';
$area = $areas[$selected_area];

// Define sub-areas based on the selected area's definition
$sub_areas = isset($area['sub_areas']) ? $area['sub_areas'] : [];

// Query summary
$summary = [];
$total_responses = 0;
$sql = "SELECT COUNT(*) as cnt";
    for ($i = 1; $i <= count($area['questions']); $i++) {
        $sql .= ", AVG(q$i) as avg_q$i";
    }

    $sql .= " FROM {$area['table']}";

    $where_clauses = [];
    if (!empty($selected_program)) {
        $where_clauses[] = "program = '" . $conn->real_escape_string($selected_program) . "'";
    }

    if (!empty($selected_role)) {
        $where_clauses[] = "role = '" . $conn->real_escape_string($selected_role) . "'";
    }

    if (!empty($where_clauses)) {
        $sql .= " WHERE " . implode(" AND ", $where_clauses);
    }

    $res = $conn->query($sql);
if ($res && $row = $res->fetch_assoc()) {
    $total_responses = $row['cnt'];
    for ($i = 1; $i <= count($area['questions']); $i++) {
        $summary[$i] = [
            'avg' => is_null($row["avg_q$i"]) ? null : round($row["avg_q$i"], 2)
        ];
    }
    $total_avg_rating = 0;
    $count_avg_ratings = 0;
    foreach ($summary as $item) {
        if (isset($item['avg']) && $item['avg'] !== null) {
            $total_avg_rating += $item['avg'];
            $count_avg_ratings++;
        }
    }
    $overall_avg_rating = $count_avg_ratings > 0 ? round($total_avg_rating / $count_avg_ratings, 2) : '-';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey Results</title>
    <style>
         body {
             font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
             background-color: #f4f7fa;
             color: #333;
             line-height: 1.6;
             margin: 0;
             padding: 0;
         }

         .filter-section {
             margin-bottom: 20px;
             padding: 15px;
             background-color: #eaf3ff;
             border-radius: 8px;
             border: 1px solid #c3d2f7;
             display: flex;
             justify-content: center;
             align-items: center;
             gap: 20px;
             flex-wrap: wrap;
         }

         .filter-section label {
             font-weight: 600;
             color: #2d6be6;
         }

         .filter-section select,
         .filter-section button {
             padding: 10px 15px;
             border-radius: 5px;
             border: 1px solid #a8c3f7;
             font-size: 1rem;
             background-color: #ffffff;
             color: #3b4a5a;
             cursor: pointer;
             transition: all 0.3s ease;
         }

         .filter-section select:focus,
         .filter-section button:focus {
             outline: none;
             border-color: #186098;
             box-shadow: 0 0 0 2px rgba(24, 96, 152, 0.2);
         }

         .filter-section button {
             background-color: #2d6be6;
             color: #ffffff;
             border-color: #2d6be6;
         }

         .filter-section .btn-print {
             background-color: #28a745;
             border-color: #28a745;
         }

         .filter-section button:hover {
             background-color: #186098;
             border-color: #186098;
         }

         .filter-section .btn-print:hover {
             background-color: #218838;
             border-color: #1e7e34;
         }

         @media (max-width: 768px) {
             .filter-section {
                 flex-direction: column;
                 gap: 10px;
             }
             .filter-section select,
             .filter-section button {
                 width: 100%;
             }
         }

         .container {
             max-width: 1200px;
             margin: 30px auto;
             background-color: #ffffff;
             padding: 30px;
             border-radius: 12px;
             box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
         }

         h1 {
             color: #186098;
             text-align: center;
             margin-bottom: 30px;
             font-size: 2.5rem;
         }

         h2 {
             color: #2d6be6;
             text-align: center;
             margin-bottom: 30px;
             font-size: 2rem;
         }

         /* Responsive adjustments for smaller screens */
         @media (max-width: 768px) {
             .area-select {
                 flex-direction: column;
                 gap: 15px;
             }

             .area-select > div {
                 width: 100%;
                 justify-content: center;
             }

             .area-select select {
                 max-width: 100%;
             }
         }

         select {
             padding: 8px 16px;
             border-radius: 6px;
             border: 1.5px solid #c3d2f7;
             font-size: 1rem;
         }

         table {
             width: 100%;
             border-collapse: collapse;
             margin-top: 18px;
             background: #f8fafc;
         }

         th,
         td {
             padding: 12px 10px;
             text-align: left;
         }

         th {
             background: #eaf3ff;
             color: #2d6be6;
             font-weight: 600;
         }

         tr:nth-child(even) {
             background: #f0f4fa;
         }

         tr:nth-child(odd) {
             background: #f8fafc;
         }

         .summary {
             margin: 18px 0 0 0;
             color: #3b4a5a;
             font-size: 1.05rem;
         }

         .subarea-header td {
             background: #e0eaff !important;
             color: #2d6be6 !important;
             font-weight: 600;
             font-size: 1.05rem;
             border-top: 2px solid #b3cfff;
         }

         /* Responsive adjustments */
         @media (max-width: 1024px) {
             .container {
                 max-width: 95%;
                 margin: 20px auto;
                 padding: 20px;
             }

             h2 {
                 font-size: 1.8rem;
             }

             select {
                 font-size: 0.95rem;
                 padding: 6px 12px;
             }

             th,
             td {
                 font-size: 0.9rem;
                 padding: 10px 8px;
             }

             .subarea-header td {
                 font-size: 1rem;
             }

             .summary {
                 font-size: 1rem;
             }
         }

         @media (max-width: 768px) {
             .container {
                 max-width: 100%;
                 margin: 0 auto;
                 padding: 15px;
                 border-radius: 0;
             }

             h2 {
                 font-size: 1.5rem;
             }

             select {
                 width: 100%;
                 margin-top: 10px;
             }

             th,
             td {
                 font-size: 0.85rem;
                 padding: 8px 6px;
             }

             .subarea-header td {
                 font-size: 0.95rem;
             }

             .summary {
                 font-size: 0.95rem;
             }
         }

         @media (max-width: 480px) {
             h2 {
                 font-size: 1.3rem;
             }

             th,
             td {
                 font-size: 0.8rem;
                 padding: 6px 4px;
             }

             .subarea-header td {
                 font-size: 0.9rem;
             }

             .summary {
                 font-size: 0.9rem;
             }
         }
     </style>
     </head>
     <body>
         <div class="container">
             <h1>Course Evaluation Results</h1>

             <div class="filter-section">
                 <form action="" method="GET">
                     <label for="program">Filter by Program:</label>
                     <select name="program" id="program">
                        <option value="">All Programs</option>
                        <?php foreach ($programs as $program_option): ?>
                            <option value="<?= htmlspecialchars($program_option) ?>" <?= ($selected_program === $program_option) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($program_option) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <label for="role">Filter by Role:</label>
                    <select name="role" id="role">
                        <option value="">All Roles</option>
                        <?php foreach ($roles as $role_option): ?>
                            <option value="<?= htmlspecialchars($role_option) ?>" <?= ($selected_role === $role_option) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($role_option) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                      <button type="submit">Apply Filter</button>
                      <button type="button" class="btn-print" onclick="printResults()">Print Results</button>
                      <button type="button" style="background-color: #6f42c1; border-color: #6f42c1;" onclick="viewReporting()">View Reporting & Graphs</button>
                      <button type="button" style="background-color: #fd7e14; border-color: #fd7e14;" onclick="viewSummary()">Summarized Report</button>
                  </form>
             </div>

             <h2>Survey Results</h2>

             <div class="summary">
                 Total Responses: <strong><?= $total_responses ?></strong><br>
            Overall Average Rating: <strong><?= $overall_avg_rating ?></strong>
        </div>
        <table>
            <tr>
                <th>Question</th>
                <th>Average Rating</th>
            </tr>
            <?php if (!empty($sub_areas)): ?>
                <?php foreach ($sub_areas as $sub_idx => $sub): ?>
                        <?php
                            $sub_area_total_rating = 0;
                            $sub_area_question_count = 0;
                        ?>
                    <tr class="subarea-header">
                        <td colspan="2" style="background:#e0eaff; color:#2d6be6; font-weight:600; font-size:1.05rem; border-top:2px solid #b3cfff;">
                            <?= htmlspecialchars($sub['title']) ?>
                            <button type="button" onclick="viewComments('<?= $sub_idx + 1 ?>', '<?= htmlspecialchars($sub['title']) ?>', '<?= htmlspecialchars($selected_program) ?>')" style="margin-left: 10px; padding: 5px 10px; background-color: #2d6be6; color: white; border: none; border-radius: 5px; cursor: pointer;">View Comments</button>
                        </td>
                    </tr>
                    <?php foreach ($sub['questions'] as $j => $i): ?>
                        <tr>
                            <td>
                                <?php
                                    // Display question number as 1-based within sub-area only
                                    echo $i . '. ' . htmlspecialchars($area['questions'][$i-1]);
                                ?>
                            </td>
                            <td>
                                <?php
                                    $avg_rating = isset($summary[$i]['avg']) && $summary[$i]['avg'] !== null ? $summary[$i]['avg'] : '-';
                                    if ($avg_rating !== '-') {
                                        $sub_area_total_rating += $avg_rating;
                                        $sub_area_question_count++;
                                    }
                                    echo $avg_rating;
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="subarea-summary">
                        <td style="text-align: right; font-weight: bold;">Sub-area Average:</td>
                        <td>
                            <?php
                                if ($sub_area_question_count > 0) {
                                    echo round($sub_area_total_rating / $sub_area_question_count, 2);
                                } else {
                                    echo '-';
                                }
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <?php foreach ($area['questions'] as $i => $q): ?>
                <tr>
                    <td><?= htmlspecialchars($q) ?></td>
                    <td><?= isset($summary[$i+1]['avg']) && $summary[$i+1]['avg'] !== null ? $summary[$i+1]['avg'] : '-' ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
    <div id="commentModal" style="display:none; position:fixed; z-index:1; left:0; top:0; width:100%; height:100%; overflow:auto; background-color: rgba(0,0,0,0.4);">
        <div style="background-color:#fefefe; margin:15% auto; padding:20px; border:1px solid #888; width:80%;">
            <span onclick="document.getElementById('commentModal').style.display='none'" style="color:#aaa; float:right; font-size:28px; font-weight:bold; cursor:pointer;">&times;</span>
            <h2>Comments for Section <span id="modalSectionTitle"></span></h2>
            <div id="modalCommentsContent"></div>
        </div>
    </div>

    <script>
        function printResults() {
            const area = '<?= $selected_area ?>';
            const program = encodeURIComponent('<?= $selected_program ?>');
            const role = encodeURIComponent('<?= $selected_role ?>');
            window.open(`print_results.php?area=${area}&program=${program}&role=${role}`, '_blank');
        }

        function viewComments(sectionIndex, sectionTitle, program) {
            document.getElementById('modalSectionTitle').innerText = sectionTitle;
            document.getElementById('modalCommentsContent').innerText = 'Loading comments...';
            document.getElementById('commentModal').style.display = 'block';

            let fetchUrl = `fetch_comments.php?section=${sectionIndex}`;
            if (program) {
                fetchUrl += `&program=${encodeURIComponent(program)}`;
            }

            fetch(fetchUrl)
                .then(response => response.json())
                .then(data => {
                    const commentsContent = document.getElementById('modalCommentsContent');
                    commentsContent.innerHTML = ''; // Clear previous content
                    if (data.success && data.comments.length > 0) {
                        const ul = document.createElement('ul');
                        ul.style.listStyle = 'none'; // Remove default bullet points
                        ul.style.padding = '0';
                        data.comments.forEach(comment => {
                            const li = document.createElement('li');
                            li.style.marginBottom = '10px';
                            li.style.padding = '10px';
                            li.style.backgroundColor = '#f0f4fa';
                            li.style.borderRadius = '5px';
                            li.innerText = comment;
                            ul.appendChild(li);
                        });
                        commentsContent.appendChild(ul);
                    } else {
                        commentsContent.innerText = data.error || 'No comments available for this section yet.';
                    }
                })
                .catch(error => {
                    console.error('Error fetching comments:', error);
                    document.getElementById('modalCommentsContent').innerText = 'Error loading comments.';
                });
        }

        function viewReporting() {
            const area = <?= json_encode($selected_area) ?>;
            const program = encodeURIComponent(<?= json_encode($selected_program) ?>);
            const role = encodeURIComponent(<?= json_encode($selected_role) ?>);
            window.location.href = `reporting.php?area=${area}&program=${program}&role=${role}`;
        }
        function viewSummary() {
            const program = encodeURIComponent(<?= json_encode($selected_program) ?>);
            const role = encodeURIComponent(<?= json_encode($selected_role) ?>);
            window.location.href = `summary_report.php?program=${program}&role=${role}`;
        }
    </script>
</body>
</html>