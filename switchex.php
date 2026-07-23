<!--Lab 3 - Q4) PHP Program To Demonstrate Switch Case.--> 
<?php
    $day = 3;
    switch ($day) {
        case 1:
            echo "Today is Monday.";
            break;
        case 2:
            echo "Today is Tuesday.";
            break;
        case 3:
            echo "Today is Wednesday.";
            break;
        case 4:
            echo "Today is Thursday.";
            break;
        case 5:
            echo "Today is Friday.";
            break;
        case 6:
            echo "Today is Saturday.";
            break;
        case 7:
            echo "Today is Sunday.";
            break;
        default:
            echo "Invalid day number. Please enter a number between 1 and 7.";
            break;
    }
?>
