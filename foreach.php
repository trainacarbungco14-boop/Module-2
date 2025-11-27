<?php include('header.php'); ?>

<h2>School of Computing Upcoming Events</h2>

<?php
$events = [
    'Monday' => 'Code Geeks Seminar - SJH 203 (9:00am-11:00am)',
    'Tuesday' => 'None',
    'Wednesday' => 'Tech Talk: Future of AI - SJH 204 (2:00pm-3:30pm)',
    'Thursday' => 'Coding Challenge - Via MsTeams (1:00pm-4:00pm)',
    'Friday' => 'Hackathon - SJH 206 (10:00am-12:00nn)'
];

echo "<ul>";
foreach ($events as $day => $event) {
    echo "<li><strong>$day</strong>: $event</li>";
}
echo "</ul>";
?>

<?php include('footer.php'); ?>
