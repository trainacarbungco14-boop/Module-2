<?php include('header.php'); ?>

<h2>Assignment Deadlines</h2>

<?php
$dueDate = date('l'); 
$assignmentDeadline = "Wednesday"; 

if ($dueDate == $assignmentDeadline) {
    echo "<p>The assignment is due today! Be sure to submit it.</p>";
} else {
    echo "<p>Today is $dueDate. No assignment is due today, but make sure to stay on track!</p>";
}
?>

<?php include('footer.php'); ?>
