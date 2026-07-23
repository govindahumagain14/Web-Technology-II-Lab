<!--Lab 4 - Q2) PHP Program To Print Odd Numbers between 1 to 20 using while loop.-->
<?php
$num = 1;

while ($num <= 20) {
    if ($num % 2 != 0) {
        echo $num . " ";
    }
    $num++;
}
?>