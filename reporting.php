<?php
require_once __DIR__ . '/config/db.php';

$selected_area = isset($_GET['area']) ? $_GET['area'] : 'area1';
$selected_program = isset($_GET['program']) ? $_GET['program'] : '';
$selected_role = isset($_GET['role']) ? $_GET['role'] : '';

// Fetch distinct programs and roles for filtering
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

$area = $areas[$selected_area];
$sub_areas = isset($area['sub_areas']) ? $area['sub_areas'] : [];

// Query detailed data for charts
$summary = [];
$total_responses = 0;
$sql = "SELECT COUNT(*) as cnt";
for ($i = 1; $i <= count($area['questions']); $i++) {
    $sql .= ", AVG(q$i) as avg_q$i";
    for ($v = 1; $v <= 5; $v++) {
        $sql .= ", SUM(CASE WHEN q$i = $v THEN 1 ELSE 0 END) as q{$i}_v{$v}";
    }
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

// Check if table exists
$table_exists = $conn->query("SHOW TABLES LIKE '{$area['table']}'")->num_rows > 0;

if ($table_exists) {
    $res = $conn->query($sql);
    if ($res && $row = $res->fetch_assoc()) {
        $total_responses = $row['cnt'];
        for ($i = 1; $i <= count($area['questions']); $i++) {
            $summary[$i] = [
                'avg' => is_null($row["avg_q$i"]) ? 0 : round($row["avg_q$i"], 2),
                'v1' => (int)($row["q{$i}_v1"] ?? 0),
                'v2' => (int)($row["q{$i}_v2"] ?? 0),
                'v3' => (int)($row["q{$i}_v3"] ?? 0),
                'v4' => (int)($row["q{$i}_v4"] ?? 0),
                'v5' => (int)($row["q{$i}_v5"] ?? 0),
            ];
        }
    }
} else {
    // Table doesn't exist, initialize empty summary
    for ($i = 1; $i <= count($area['questions']); $i++) {
        $summary[$i] = ['avg' => 0, 'v1'=>0, 'v2'=>0, 'v3'=>0, 'v4'=>0, 'v5'=>0];
    }
}

// Calculate averages for ALL areas for the main dashboard
$all_areas_summary = [];
foreach ($areas as $key => $a) {
    $table = $a['table'];
    $q_count = count($a['questions']);
    $sql_all = "SELECT COUNT(*) as cnt";
    for ($i = 1; $i <= $q_count; $i++) {
        $sql_all .= ", AVG(q$i) as avg_q$i";
    }
    $sql_all .= " FROM $table";
    
    $where_all = [];
    if (!empty($selected_program)) {
        $where_all[] = "program = '" . $conn->real_escape_string($selected_program) . "'";
    }
    if (!empty($selected_role)) {
        $where_all[] = "role = '" . $conn->real_escape_string($selected_role) . "'";
    }
    if (!empty($where_all)) {
        $sql_all .= " WHERE " . implode(" AND ", $where_all);
    }
    
    // Check if table exists before querying
    $table_check = $conn->query("SHOW TABLES LIKE '$table'");
    if ($table_check->num_rows == 0) {
        continue;
    }

    $res_all = $conn->query($sql_all);
    if ($res_all && $row_all = $res_all->fetch_assoc()) {
        $area_sum = 0;
        $area_count = 0;
        for ($i = 1; $i <= $q_count; $i++) {
            if (!is_null($row_all["avg_q$i"])) {
                $area_sum += $row_all["avg_q$i"];
                $area_count++;
            }
        }
        $all_areas_summary[] = [
            'key' => $key,
            'name' => $a['name'],
            'avg' => $area_count > 0 ? round($area_sum / $area_count, 2) : 0,
            'responses' => $row_all['cnt']
        ];
    }
}

// Calculate sub-area averages for the overview chart (selected area)
$sub_area_data = [];
foreach ($sub_areas as $sub) {
    $sub_total = 0;
    $sub_count = 0;
    foreach ($sub['questions'] as $i) {
        if (isset($summary[$i])) {
            $sub_total += $summary[$i]['avg'];
            $sub_count++;
        }
    }
    $sub_area_data[] = [
        'title' => $sub['title'],
        'avg' => $sub_count > 0 ? round($sub_total / $sub_count, 2) : 0
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporting & Graphs - Course Evaluation</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #4e73df;
            --success: #1cc88a;
            --info: #36b9cc;
            --warning: #f6c23e;
            --danger: #e74a3b;
            --secondary: #858796;
            --light: #f8f9fc;
            --dark: #5a5c69;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f4f7fa;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .header h1 {
            margin: 0;
            font-size: 1.8rem;
            color: var(--primary);
        }

        .btn {
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn-secondary {
            background-color: var(--secondary);
            color: white;
        }

        .btn-secondary:hover {
            background-color: #717384;
        }

        .filter-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .filter-form {
            display: flex;
            gap: 20px;
            align-items: flex-end;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .filter-group label {
            font-weight: bold;
            font-size: 0.9rem;
            color: var(--dark);
        }

        .filter-group select {
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ddd;
            min-width: 150px;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: #2e59d9;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
            border-left: 5px solid var(--primary);
        }

        .stat-card h3 {
            margin: 0;
            font-size: 0.9rem;
            text-transform: uppercase;
            color: var(--secondary);
        }

        .stat-card .value {
            font-size: 2rem;
            font-weight: bold;
            color: var(--dark);
            margin-top: 10px;
        }

        .chart-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .chart-header {
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .chart-header h2 {
            margin: 0;
            font-size: 1.2rem;
            color: var(--primary);
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 768px) {
            .grid-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>Course Evaluation Reporting</h1>
                <p style="margin: 5px 0 0 0; color: var(--secondary);">Comprehensive Analysis & Data Visualization</p>
            </div>
            <a href="results.php?area=<?= $selected_area ?>&program=<?= urlencode($selected_program) ?>&role=<?= urlencode($selected_role) ?>" class="btn btn-secondary">Go Back to Results</a>
        </div>

        <div class="filter-card">
            <form action="" method="GET" class="filter-form">
                <input type="hidden" name="area" value="<?= htmlspecialchars($selected_area) ?>">
                <div class="filter-group">
                    <label for="program">Program</label>
                    <select name="program" id="program">
                        <option value="">All Programs</option>
                        <?php foreach ($programs as $p): ?>
                            <option value="<?= htmlspecialchars($p) ?>" <?= $selected_program === $p ? 'selected' : '' ?>><?= htmlspecialchars($p) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="role">Role</label>
                    <select name="role" id="role">
                        <option value="">All Roles</option>
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= htmlspecialchars($r) ?>" <?= $selected_role === $r ? 'selected' : '' ?>><?= htmlspecialchars($r) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Apply Filters</button>
            </form>
        </div>

        <div class="chart-container">
            <div class="chart-header">
                <h2>All Areas Summary Comparison</h2>
            </div>
            <canvas id="allAreasChart" height="80"></canvas>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Responses (<?= htmlspecialchars($area['name']) ?>)</h3>
                <div class="value"><?= $total_responses ?></div>
            </div>
            <div class="stat-card" style="border-left-color: var(--success);">
                <h3>Area Average</h3>
                <div class="value">
                    <?php
                    $area_data = array_filter($all_areas_summary, function($s) use ($selected_area) { return $s['key'] === $selected_area; });
                    $current_area_avg = !empty($area_data) ? reset($area_data)['avg'] : 0;
                    echo $current_area_avg;
                    ?>
                </div>
            </div>
            <div class="stat-card" style="border-left-color: var(--info);">
                <h3>Highest Sub-area</h3>
                <div class="value" style="font-size: 1.2rem; height: 2.4rem; display: flex; align-items: center; justify-content: center;">
                    <?php
                    $max_avg = -1;
                    $max_title = "N/A";
                    foreach($sub_area_data as $sad) {
                        if($sad['avg'] > $max_avg) {
                            $max_avg = $sad['avg'];
                            $max_title = $sad['title'];
                        }
                    }
                    echo htmlspecialchars($max_title);
                    ?>
                </div>
            </div>
        </div>

        <div class="chart-container">
            <div class="chart-header">
                <h2><?= htmlspecialchars($area['name']) ?>: Sub-area Breakdown</h2>
            </div>
            <canvas id="overviewChart" height="100"></canvas>
        </div>

        <div class="grid-2">
            <?php foreach ($sub_areas as $index => $sub): ?>
                <div class="chart-container">
                    <div class="chart-header">
                        <h2><?= htmlspecialchars($sub['title']) ?></h2>
                    </div>
                    <canvas id="chart_<?= $index ?>" height="200"></canvas>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        // All Areas Comparison Chart
        new Chart(document.getElementById('allAreasChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_map(function($s) { return $s['name']; }, $all_areas_summary)) ?>,
                datasets: [{
                    label: 'Overall Rating per Area',
                    data: <?= json_encode(array_map(function($s) { return $s['avg']; }, $all_areas_summary)) ?>,
                    backgroundColor: 'rgba(54, 185, 204, 0.5)',
                    borderColor: 'rgba(54, 185, 204, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: { beginAtZero: true, max: 5 }
                },
                onClick: (e, activeEls) => {
                    if (activeEls.length > 0) {
                        const index = activeEls[0].index;
                        const keys = <?= json_encode(array_map(function($s) { return $s['key']; }, $all_areas_summary)) ?>;
                        const program = encodeURIComponent(<?= json_encode($selected_program) ?>);
                        const role = encodeURIComponent(<?= json_encode($selected_role) ?>);
                        window.location.href = `reporting.php?area=${keys[index]}&program=${program}&role=${role}`;
                    }
                }
            }
        });

        // Overview Chart
        const ctxOverview = document.getElementById('overviewChart').getContext('2d');
        new Chart(ctxOverview, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_map(function($s) { return $s['title']; }, $sub_area_data)) ?>,
                datasets: [{
                    label: 'Average Rating',
                    data: <?= json_encode(array_map(function($s) { return $s['avg']; }, $sub_area_data)) ?>,
                    backgroundColor: 'rgba(78, 115, 223, 0.5)',
                    borderColor: 'rgba(78, 115, 223, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: { beginAtZero: true, max: 5 }
                }
            }
        });

        // Sub-area Detailed Charts
        <?php foreach ($sub_areas as $index => $sub): 
            $labels = [];
            $data = [];
            foreach ($sub['questions'] as $q_idx) {
                $labels[] = "Q" . $q_idx;
                $data[] = $summary[$q_idx]['avg'];
            }
        ?>
        new Chart(document.getElementById('chart_<?= $index ?>').getContext('2d'), {
            type: 'bar',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [{
                    label: 'Average Score',
                    data: <?= json_encode($data) ?>,
                    backgroundColor: 'rgba(28, 200, 138, 0.5)',
                    borderColor: 'rgba(28, 200, 138, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y',
                scales: {
                    x: { beginAtZero: true, max: 5 }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const q_texts = <?= json_encode(array_map(function($i) use ($area) { return $area['questions'][$i-1]; }, $sub['questions'])) ?>;
                                return q_texts[context.dataIndex] + ': ' + context.raw;
                            }
                        }
                    }
                }
            }
        });
        <?php endforeach; ?>
    </script>
</body>
</html>

