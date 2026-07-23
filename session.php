<!--Lab 5 - Q4) PHP Program To Demonstrate Sessions.- session start -->
<?php
    // Start the session
    session_start();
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
        $id = session_id();
        echo "Session Id: ".$id ;
    ?>

</body>
</html>