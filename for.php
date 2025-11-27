<?php include('header.php'); ?>

<h2>Weekly Assignments</h2>

<?php
$assignments = [
    'Monday' => '9CALBPHYS - Scalars and Vectors',
    'Tuesday' => '7TPE4 - FoodLog',
    'Wednesday' => '6DWEB - PHP Control Statements',
    'Thursday' => '2PROBSTAT - Notes',
    'Friday' => '6ITN - Module 2 Worksheet'
];

echo "<ul>";
for ($i = 0; $i < count($assignments); $i++) {
    $day = array_keys($assignments)[$i];
    $task = $assignments[$day]; 
    echo "<li><strong>$day</strong>: $task</li>";
}
echo "</ul>";
?>

<?php include('footer.php'); ?>
