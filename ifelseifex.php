<!--Lab 3 - Q3) PHP Program to print Student Grade using if elseif.-->
<?php
    $marks = 85; 
    if ($marks >= 90) {
        $grade = "A+ (Outstanding)";
    } elseif ($marks >= 80) {
        $grade = "A (Excellent)";
    } elseif ($marks >= 70) {
        $grade = "B (Good)";
    } elseif ($marks >= 60) {
        $grade = "C (Satisfactory)";
    } elseif ($marks >= 50) {
        $grade = "D (Pass)";
    } else {
        $grade = "F (Fail)";
    }
    
echo "Student Marks: $marks <br>";
echo "Student Grade: $grade";
?>
