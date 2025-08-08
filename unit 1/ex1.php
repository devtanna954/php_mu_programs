<?php

define ("Subject_1","Methamatics");
define ("Subject_2","Physics");
define ("Subject_3","Chemistry");

$marks_subject_1 = 85;
$marks_subject_2 = 75;
$marks_subject_3 = 80;

$total_marks = $marks_subject_1 + $marks_subject_2 + $marks_subject_3 ;

$percentahe = ($total_marks/300)*100;

echo "Semester Result" . "<br>";
echo Subject_1 . " " . $marks_subject_1 . "<br>";
echo Subject_2 . " " . $marks_subject_2 . "<br>";
echo Subject_3 . " " . $marks_subject_3 . "<br>";
echo "Total Marks " . $total_marks . "<br>";
echo "Prcentage " . $percentahe . "<br>";
?>