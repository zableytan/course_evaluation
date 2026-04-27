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

$areas = [
    'area1' => [
            'name' => 'Faculty Evaluation (Classroom and Clinical)',
            'table' => 'course_evaluation_responses',
            'questions' => [
                'Course objectives and intended learning outcomes are clearly stated and communicated.',
                'Course content is current, evidence-based, and aligned with CHED PSG and institutional goals.',
                'Learning outcomes are achievable, measurable, and relevant to the profession.',
                'The course integrates Primary Health Care (PHC) and social accountability principles.',
                'The syllabus, grading criteria, and requirements are provided at the beginning of the term.',
                'Teaching strategies encourage active, student-centered learning.',
                'Learning activities develop critical thinking, problem-solving, and clinical reasoning.',
                'Instruction integrates theory with practice (laboratory, simulation, or clinical experience).',
                'Opportunities are provided for collaboration, discussion, and teamwork.',
                'Teaching methods reflect the values of equity, compassion, and community orientation.',
                'Assessments are aligned with course outcomes and competencies.',
                'Variety of assessment tools (quizzes, OSCEs, reports, reflections) are used.',
                'Grading criteria are fair, transparent, and consistently applied.',
                'Feedback on performance is timely and constructive.',
                'Assessments measure knowledge, skills, and professional attitudes.',
                'Course / subject schedule, requirements, and activities are well-organized and clearly communicated.',
                'Expectations and deadlines are reasonable and consistently enforced.',
                'Coordination among faculty and clinical preceptors is evident.',
                'Course / subject announcements and updates are timely.',
                'Course / subject administration supports smooth conduct of learning activities.',
                'Learning materials (handouts, references, modules) are accessible and helpful.',
                'Facilities (classrooms, laboratories, simulation centers, clinical sites) are adequate and functional.',
                'ICT and online learning platforms are reliable and user-friendly.',
                'Equipment, specimens, or clinical resources are appropriate for the learning level.',
                'Academic and technical support are available when needed.',
                'The course helped me achieve the intended learning outcomes.',
                'I developed competencies applicable to future professional practice.',
                'The course content is relevant to community and national health needs.',
                'I gained appreciation of teamwork and interdisciplinary collaboration.',
                'The course contributed to my development as a socially accountable health professional.',
                'The course met my expectations in terms of quality and relevance.',
                'Workload and requirements were appropriate to credit units.',
                'Teaching methods and assessments effectively supported learning.',
                'The course promoted values of compassion, ethics, and service.',
                'Overall, I am satisfied with this course/subject.'
            ],
            'sub_areas' => [
                ['title' => '1. Course / Subject Design and Alignment', 'questions' => range(1, 5)],
                ['title' => '2. Teaching and Learning Process', 'questions' => range(6, 10)],
                ['title' => '3. Assessment of Learning', 'questions' => range(11, 15)],
                ['title' => '4. Course / Subject Management and Organization', 'questions' => range(16, 20)],
                ['title' => '5. Learning Resources and Support', 'questions' => range(21, 25)],
                ['title' => '6. Learning Outcomes and Relevance', 'questions' => range(26, 30)],
                ['title' => '7. Overall Course Effectiveness and Continuous Improvement', 'questions' => range(31, 35)]
            ]
        ],
        'area2' => [
            'name' => 'Area 2: Quality Assurance',
            'table' => 'area2_responses',
            'questions' => [
                'A documented Internal Quality Assurance (IQA) plan is in place with clearly defined policies, procedures, and activities that enable the medical school to develop the quality of its academic and non-academic programs and processes.',
                'Stakeholders are involved in the formulation, implementation, and evaluation of the IQA plan.',
                'An IQA structure is established with roles, responsibilities, and accountabilities defined across all levels.',
                'Adequate resources are committed to supporting the IQA programs.',
                'Measurable targets and performance indicators are used to measure the performance of the medical school\'s IQA system.',
                'Mechanisms for communicating the performance results to concerned stakeholders are in place.',
                'The implementation of the IQA plan is reviewed annually for continuous improvement.',
                'The medical school has an established external quality assurance assessment plan to comply with institutional and regulatory requirements.',
                'The assessment is evidence-based and done by credible and independent external agencies.',
                'The results of the assessment are communicated to both internal and external stakeholders.',
                'The assessment results and findings are analyzed and used for improvement.',
                'The plans and activities for external quality assurance assessments are regularly improved.'
            ],
            'sub_areas' => [
                ['title' => 'Sub-area 2.1. Internal Quality Assurance System', 'questions' => range(1, 7)],
                ['title' => 'Sub-area 2.2. External Quality Assurance', 'questions' => range(8, 12)],
            ]
        ],
    'area3' => [
        'name' => 'Area 3: Resource Management',
        'table' => 'area3_responses',
        'questions' => [
            'Human resource plans, policies, and programs are defined and implemented to enable the medical school to achieve its teaching, research, and community service functions.',
            'Recruitment, selection, and hiring policies are formulated and communicated and are consistently applied.',
            'Training and development programs are needs-based and are provided to employees.',
            'Deployment, promotion, succession, and career pathing programs are in place.',
            'A performance management system covering job evaluation, reward, recognition, coaching, and mentoring is in place.',
            'Salaries, incentives, and benefits are set at levels that ensure the medical school attracts and retains qualified staff.',
            'Provisions for resignation, termination, and retirement are in place.',
            'There is a sufficient workforce to attend to the needs of the medical school.',
            'The working environment is risk-free and safe for the employees.',
            'Policies and programs are in place to promote the well-being of employees.',
            'Human resource plans, policies, and programs are periodically assessed for improvement.',
            'The financial management system is designed to make resources available to support the medical school\'s vision, mission, and goals, particularly in teaching, research, and community service.',
            'There are adequate funds to guarantee the viability of medical school operations and programs, with provisions for good sourcing of finances when needed.',
            'A participative budgeting process is in place, which includes regular budget performance reports and analysis.',
            'Accounting internal controls function effectively to safeguard the assets, promote the integrity of the accounting records, and ensure compliance with regulatory requirements.',
            'Internal and external audits are regularly carried out to ensure the reliability of accounting systems and reports.',
            'Responsibilities for asset custody, use, control, and accountability are clearly defined.',
            'There is a facilities development plan with a sufficient budget that is documented and regularly updated.',
            'The plan reflects consideration for environmental responsibility in its programs.',
            'There is an office responsible for the development, maintenance, and safety of the physical facilities.',
            'Infrastructures are adequate and relevant to support teaching-learning, research, and community service.',
            'Classrooms, lecture halls, seminar rooms, and computer rooms are adequate, kept clean, free from distractions, and conducive for learning.',
            'Library and laboratories are adequate, accessible, up-to-date, and with a budget for developing collections.',
            'The IT facilities and infrastructure, both hardware and software, are adequate, up-to-date, and secure.',
            'There are sufficient provisions in the use of physical facilities to promote the health and safety of students and staff.',
            'The medical school is compliant with contractual and government requirements as to physical and IT facilities.',
            'Some facilities and provisions cater to people with special needs.'
        ],
        'sub_areas' => [
            ['title' => 'Sub-area 3.1. Human Resources', 'questions' => range(1, 11)],
            ['title' => 'Sub-area 3.2. Financial Resources', 'questions' => range(12, 17)],
            ['title' => 'Sub-area 3.3. Learning, Physical and IT Facilities', 'questions' => range(18, 27)]
        ]
    ],
    'area4' => [
        'name' => 'Area 4: Teaching-Learning',
        'table' => 'area4_responses',
        'questions' => [
            'The medical program is aligned with the vision, mission, and goals of the institution.',
            'The content includes basic biomedical sciences, research, clinical sciences, skills, and behavioral and social sciences.',
            'An established system is in place for the design, development, and review of the medical program.',
            'Delivery plans and syllabi are developed for each course and communicated based on expected learning outcomes.',
            'The course objectives, including the expected learning outcomes of the medical program, are established.',
            'Students and key stakeholders participate in the design, development, and review of the medical program.',
            'The system of managing the medical program is regularly assessed for improvement and updating.',
            'All students are exposed to various learning opportunities in which priority health care concerns are addressed, high-quality and cost-effective health care is provided, and the practice of health care to the underserved.',
            'Students see patients and interact with teams of health professionals to develop the necessary knowledge, skills, and attitudes for providing competent and compassionate patient care.',
            // Sub-area 4.2
            'There is a system to select, develop, use and evaluate appropriate teaching and learning methods and activities.',
            'The methods and activities employed are aligned with the educational philosophy of the institution.',
            'The teaching-learning strategies are adopted to a virtual or blended mode of instruction.',
            'Whenever possible, interprofessional education and health teams are incorporated as teaching-learning strategies.',
            "Stakeholders' feedback is considered in selecting, developing, and using teaching-learning methods and activities.",
            'The methods and activities adopted to promote the achievement of the learning outcomes and promote life-long learning.',
            'Monitoring and evaluating the methods and activities deployed for improvement using current innovations and trends in teaching-learning modalities are regularly done.',
            'There is a functioning curriculum committee responsible for monitoring and evaluating the teaching-learning methods and activities.',
            // Sub-area 4.3
            'There is an established system to track students\' progress from admission, their progression from one level to the next, up to the time of graduation.',
            'Various assessment methods are aligned with the achievement of the expected learning outcomes of the course and the medical program and are valid, reliable, and fair.',
            'Assessment methods are adopted to a virtual or blended mode of instruction.',
            'A system is in place to ensure the integrity of the assessment process.',
            'Exit interviews of graduating students are regularly conducted to serve as inputs for assessment methods and course improvements.',
            'Methods for assessment and results are regularly reviewed and evaluated for improvement.',
            'There is an appeal process for assessment results.'
        ],
        'sub_areas' => [
            ['title' => 'Sub-area 4.1. Curricular Programs', 'questions' => range(1, 9)],
            ['title' => 'Sub-area 4.2. Teaching and Learning Methods', 'questions' => range(10, 17)],
            ['title' => 'Sub-area 4.3. Assessment Methods', 'questions' => range(18, 24)]
        ]
    ],
    'area5' => [
            'name' => 'Area 5: Student Services',
            'table' => 'area5_responses',
            'questions' => [
                // Sub-area 5.1
                'A system with defined plans, structures, and policies is established for the recruitment and admission of students.',
                'Criteria for student selection and placement are defined, promoting proper matching of student aptitudes and capabilities to the medical program.',
                'Defined procedures are implemented to ensure effective implementation of recruitment, admission, and placement of students.',
                'Measures are undertaken to monitor the effectiveness of the system for recruitment, admission, and placement.',
                'Student recruitment, admission, and placement are improved to ensure that they remain relevant and practical.',
                'Student recruitment and selection processes conform to the regulatory standards set for admission to the medical education program.',
                "The institution's admission policies and student selection processes are widely publicized.",
                // Sub-area 5.2
                'The medical school has a well-defined, comprehensive system to support the academic needs of students.',
                'The medical school has accessible programs for student services to support the academic and non-academic needs of students.',
                'There is a process to identify and monitor students needing personal counseling, academic or financial support.',
                'There is provision for adequate, accessible, and affordable health services to students.',
                'There are adequate financial and physical resources and qualified support staff appointed to provide student services and support.',
                'Measures are undertaken to review the effectiveness of the programs for student services and support and student monitoring systems.',
                'Student services and support and student monitoring systems are improved to meet the needs of students according to established standards.',
                'The available student services are gender-sensitive and culturally appropriate.'
            ],
            'sub_areas' => [
                ['title' => 'Sub-Area 5.1. Student Recruitment, Admission, and Placement', 'questions' => range(1, 7)],
                ['title' => 'Sub-area 5.2. Student Services Programs and Support', 'questions' => range(8, 15)]
            ]
        ],
        'area6' => [
            'name' => 'Area 6. External Relations',
            'table' => 'area6_responses',
            'questions' => [
                'The school has a policy for national and international collaboration with other educational institutions.',
                'The medical school establishes membership in national, regional, or international professional or scientific organizations.',
                'Administrators and faculty members are affiliated with prestigious local, national, regional, and international professional or scientific organizations.',
                'There are consortium arrangements with leading prestigious medical schools in the region.',
                'There are networks and linkages with local or international schools or organizations.',
                'The school has linkages with agencies for funding research.',
                'The school has grants and donations for academic chairs and scholarships from foundations or agencies.',
                'The medical school has interaction with local and national health units and other health sectors.',
                'There are established foreign visiting or exchange professorship arrangements.',
                'There is a good number of exchange or visiting professors.',
                'There are established arrangements for exchange students',
                'The medical school provides time in the curriculum for health promotion and disease prevention in a community.',
                'The curriculum includes contact with patients in relevant clinical settings.',
                'The school and the community share responsibility for the promotion and maintenance of community health.',
                'The medical school promotes leadership in initiating and maintaining development projects in the community.',
                'The medical school provides activities and programs to develop social awareness, concern, and responsibility in the students and faculty.',
                'Medical students plan and implement projects designed to help the community attain self-reliance in health care.',
                'Community projects help raise awareness of social conditions and how they relate to the development of diseases.',
                'Exposure to the community outside the school develops social accountability and responsibility in the students and faculty.',
                'There is a well-planned community-based health program.',
                'The program follows the concepts and principles of primary health care.',
                'The medical school collaborates with the government, the private sector, and the community to support healthcare delivery to the underserved, such as racial and ethnic minorities, displaced persons, the rural and urban poor, and the inhabitants of Geographically Isolated and Disadvantaged Areas (GIDA).'
            ],
            'sub_areas' => [
                ['title' => 'Sub-area 6.1. Networks, Linkages, and Partnerships', 'questions' => range(1, 11)],
                ['title' => 'Sub-area 6.2. Community Engagement and Service', 'questions' => range(12, 22)]
            ]
        ],
        'area7' => [
            'name' => 'Area 7: Research',
            'table' => 'area7_responses',
            'questions' => [
                'There is a defined research agenda with defined goals, plans, policies, and activities.',
                'The research program complies with institutional and regulatory requirements.',
                'An appropriate structure with qualified staff is established.',
                'The human resource has adequate training on technical (good clinical practice, animal care, biosafety) and ethical aspects of research.',
                'Funds and other resources are adequate in the promotion and conduct of research.',
                'The conduct of research is part of the criteria for faculty promotion, awards, and for which they are adequately compensated.',
                'Research linkages, collaboration, and partnerships are established in pursuit of research goals.',
                'The research program and activities are regularly assessed, using performance indicators and stakeholder needs satisfaction, from which the continuous improvement of the research program ensues.',
                'The medical school conducts research that will define and enhance cost effective health care and health care delivery to the underserved.',
                'A system is in place to protect the intellectual property rights of the faculty and the institutional research outputs.',
                'The management of the intellectual property is regularly assessed for improvement.',
                'Policies and guidelines on the ethical conduct of research and publication are established.',
                'An ethics committee is constituted to ensure that policies and guidelines on intellectual property rights and ethics in research are enforced.'
            ],
            'sub_areas' => [
                ['title' => 'Sub-area 7.1. Research Management and Collaboration', 'questions' => range(1, 9)],
                ['title' => 'Sub-area 7.2. Intellectual Property Rights and Ethics in Research', 'questions' => range(10, 13)],
            ]
        ],
        'area8' => [
            'name' => 'Area 8: Results',
            'table' => 'area8_responses',
            'questions' => [
                'The medical program\'s expected institutional and course learning outcomes are defined, monitored, and assessed for improvement.',
                'All courses of the medical program\'s pass and dropout rates are identified, monitored, and assessed for improvement.',
                'The average time to graduate for the program is identified, monitored, and assessed for improvement.',
                'A career progression program is established, monitored, and assessed for improvement.',
                'The performance rate within or above the national passing rate and the failure rates of graduates in the physician licensure examination (PLE) are identified, monitored, and assessed for improvement.',
                'The satisfaction levels of key stakeholders on the quality of graduates are established, monitored, and assessed for improvements.',
                'The nature and volume of community engagement and service activities are identified, monitored, and assessed for improvement.',
                'The societal impact and achievements of these activities are identified, monitored, and assessed for improvement.',
                'The impact on the medical school, faculty, staff, and students is identified, monitored, and assessed for improvement.',
                'The impact on these activities\' beneficiaries and other stakeholders is identified, monitored, and assessed for improvement.',
                'The nature and number of research outputs done by faculty members and staff are documented, monitored, and assessed for improvement.',
                'The nature and number of researches done by research teams and students are documented and assessed for improvement.',
                'The nature and number of research publications are documented, monitored, and assessed for improvement.',
                'The nature and number of intellectual properties are documented, monitored, and assessed for improvement.',
                'The impact of research outputs and their publications are identified, monitored, and assessed for improvement.',
                'The stakeholders\' satisfaction in research activities is determined to guide further research development in the institution.',
                'Asset acquisition and placement, retention, and disposal are monitored and assessed for improvement.',
                'Financing in terms of debt, equity, grants, or endowments is monitored and assessed for improvement.',
                'Education, research, and service activities measured in income and expenditure streams are monitored and assessed for improvement.',
                'Cash flows are established, monitored, and assessed for improvement.',
                'Reserves and savings are established, monitored, and assessed for improvement.',
                'Indicators of a reputation for quality program offerings, research, and extension activities are identified, monitored, and assessed for improvement.',
                'Best practices of the medical school are identified, monitored, and assessed for improvement.'
            ],
            'sub_areas' => [
                ['title' => 'Sub-area 8.1 Educational Results', 'questions' => range(1, 6)],
                ['title' => 'Sub-area 8.2. Community Engagement and Service Results', 'questions' => range(7, 10)],
                ['title' => 'Sub-area 8.3. Research Results', 'questions' => range(11, 16)],
                ['title' => 'Sub-area 8.4. Financial and Competitiveness Results', 'questions' => range(17, 23)],
            ]
        ]
];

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
                </div>
                <div class="form-group">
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
    </script>
</body>
</html>