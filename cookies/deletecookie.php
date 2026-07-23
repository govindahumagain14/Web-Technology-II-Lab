<?php
    if (isset($_COOKIE["name"]) || isset($_COOKIE["age"]))
        {
            setcookie("name", "", time() - 3600, "/");
            setcookie("age", "", time() - 3600, "/");
            echo "<h2>Cookie is now removed</h2>";
        }
        else{
            echo "Please check again.";
        }

    
?>