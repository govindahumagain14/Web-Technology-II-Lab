<?php
    if(isset($_POST["submit"]))
        {
            setcookie("name", $_POST["name"], time() + 3600, "/"); // Expires in 1 hour
            setcookie("age", $_POST["age"], time() + 3600, "/");
        }  
    else{
            echo "Sorry... No Cookies" . "<br />";
        }
        echo "<h2>This page is for set cookie.</h2>"
?>


