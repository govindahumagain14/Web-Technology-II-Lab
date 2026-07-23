<!--Storing Data in Sessions and Retrieving Session Data-->
<?php
    // Start the session
    session_start();
    //Storing Data in Sessions
    $_SESSION['username'] = 'Gov'; // Store session data
    $_SESSION['user_id'] = 123;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Example</title>
</head>
<body>
    <?php  
        //Retrieving Session Data
        echo $_SESSION['username']; // Output: Gov
    ?>

</body>
</html>