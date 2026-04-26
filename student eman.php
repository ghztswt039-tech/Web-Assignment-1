<?php
/**
 * Assignment 1 - Web Development
 * Developer: Eman Alaa Al Danaf
 */

// --- Logic Section ---

// Associative array containing student data
$students = [
    ["name" => "Ahmed Ali", "grade" => 95, "age" => 20],
    ["name" => "Sarah Hassan", "grade" => 82, "age" => 21],
    ["name" => "Michael Smith", "grade" => 74, "age" => 22],
    ["name" => "Layla Mahmoud", "grade" => 65, "age" => 19],
    ["name" => "John Doe", "grade" => 55, "age" => 20],
];

// Function to determine status based on grade
function calculateStatus($grade) {
    if ($grade >= 90) return "Excellent";
    if ($grade >= 80) return "Very Good";
    if ($grade >= 70) return "Good";
    if ($grade >= 60) return "Pass";
    return "Fail";
}

// Variables for statistics calculations
$maxGrade = 0;
$minGrade = 100;
$totalSum = 0;
$passedCount = 0;
$count = count($students);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records - Eman Alaa Al Danaf</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; margin: 40px; background-color: #f4f7f6; color: #333; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #28a745; margin-bottom: 20px; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 4px 8px rgba(0,0,0,0.05); }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        th { background-color: #28a745; color: white; text-transform: uppercase; font-size: 0.9em; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .stats-container { background: white; padding: 20px; border-radius: 8px; margin-top: 30px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); border-left: 5px solid #28a745; }
        .stats-container h3 { margin-top: 0; color: #28a745; }
        .stat-line { margin: 8px 0; font-size: 1.05em; }
        .label { font-weight: bold; color: #555; }
    </style>
</head>
<body>

    <div class="header">
        <h2>Student Information System</h2>
        <span><strong>Developer:</strong> Eman Alaa Al Danaf</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>Student Name</th>
                <th>Age</th>
                <th>Grade</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $student): 
                $status = calculateStatus($student['grade']);
                
                // Real-time statistics calculation
                $totalSum += $student['grade'];
                if ($student['grade'] > $maxGrade) $maxGrade = $student['grade'];
                if ($student['grade'] < $minGrade) $minGrade = $student['grade'];
                if ($student['grade'] >= 60) $passedCount++;
            ?>
            <tr>
                <td><?= htmlspecialchars($student['name']) ?></td>
                <td><?= $student['age'] ?></td>
                <td><?= $student['grade'] ?></td>
                <td><strong><?= $status ?></strong></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="stats-container">
        <h3>Class Statistics</h3>
        <div class="stat-line"><span class="label">Highest Grade:</span> <?= $maxGrade ?></div>
        <div class="stat-line"><span class="label">Lowest Grade:</span> <?= $minGrade ?></div>
        <div class="stat-line"><span class="label">Average Grade:</span> <?= ($count > 0) ? round($totalSum / $count, 2) : 0 ?></div>
        <div class="stat-line"><span class="label">Students Passed (Grade ≥ 60):</span> <?= $passedCount ?></div>
    </div>

</body>
</html>