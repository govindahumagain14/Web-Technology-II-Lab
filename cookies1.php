<!--Lab 5 - Q3) PHP Program To Demonstrate Cookies. - Checking Whether a Cookie Is Set Or Not-->
<!DOCTYPE html>
<?php
    setcookie("User_Name", "Govinda", time() + 2 * 24 * 60 * 60);
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checking Whether a Cookie Is Set Or Not</title>
</head>
<body>
    <?php
    if (isset($_COOKIE["User_Name"]))
        {
            echo "User Name is " . $_COOKIE["User_Name"];
        }
    else
        {
            echo "No User Name.";
        }
    ?>
    <p>
        <strong>Note:</strong> 
        You might have to reload the 
        page to see the value of the cookie.
    </p>
</body>
</html>