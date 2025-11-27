<?php include('header.php'); ?>

<h2>Teacher Availability</h2>

<?php

$dayOfWeek = date('l'); 

switch ($dayOfWeek) {
    case 'Monday':
        $teacher = "RIVERA , RAQUEL B. - 6ITN";
        break;
    case 'Tuesday':
        $teacher = "ATIENZA , ROCHELLE H. - 9CALBPHYS";
        break;
    case 'Wednesday':
        $teacher = "SERRANO , JOSE P. - THEOLOGY103";
        break;
    case 'Thursday':
        $teacher = "PINGUL , LORIES D. - 2PROBSTAT";
        break;
    case 'Friday':
        $teacher = "OMBIS , ROMMEL C. - READINGS IN PHILIPPINE HISTORY";
        break;
    default:
        $teacher = "No teacher available.";
        break;
}

echo "<p>Today ($dayOfWeek), the teacher available is: <strong>$teacher</strong></p>";
?>

<?php include('footer.php'); ?>
