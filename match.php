<?php include('header.php'); ?>

<h2>Teacher Assignment</h2>

<?php
$dayOfWeek = date('l');

$teacherAssignment = match($dayOfWeek) {
    'Monday' => 'RIVERA , RAQUEL B. - 6ITN ',
    'Tuesday' => 'ATIENZA , ROCHELLE H. - 9CALBPHYS',
    'Wednesday' => 'SERRANO , JOSE P. - THEOLOGY103',
    'Thursday' => 'PINGUL , LORIES D. - 2PROBSTAT',
    'Friday' => 'COMBIS , ROMMEL C. - READINGS IN PHILIPPINE HISTORY',
    default => 'No teacher assigned today',
};

echo "<p>On $dayOfWeek, the teacher assigned is: <strong>$teacherAssignment</strong></p>";
?>

<?php include('footer.php'); ?>
