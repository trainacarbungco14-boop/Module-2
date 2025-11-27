<?php include('header.php'); ?>

<h2>Weekly Cleaners</h2>

<?php

$students = ["Alecx", "Llenoir", "Olivette", "Rein", "Elaica", "Kza", "Erica", "Elijah", "Justin", "Sevi"];
$weekdays = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"];

$day = 0;

while ($day < 5) { 

    $student1 = $students[$day * 2];   
    $student2 = $students[$day * 2 + 1]; 
    
    echo "<p><strong>$student1</strong> and <strong>$student2</strong> have been assigned: " . $weekdays[$day] . "</p>";
    
    $day++;
}
include('footer.php');
?>
