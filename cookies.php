<!--Lab 5 - Q3) PHP Program To Demonstrate Cookies. - Creating Cookies-->
<!DOCTYPE html>
<?php
    setcookie("User_Name", "Govinda", time() + 2 * 24 * 60 * 60);// Expires in 2 days
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creating Cookies</title>
</head>
<body>
    <?php
        echo "cookie is created."; 
    ?>
    <p>
        <strong>Note:</strong> 
        You might have to reload the 
        page to see the value of the cookie.
    </p>
</body>
</html>