<?php
    require_once "db_connect.php";
    //include "db_connect.php";

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $name = $_POST["name"];
        $email = $_POST["email"];

        if(empty($name)){
            echo"Please enter a name";
        }
        elseif(empty($email)){
            echo"Please enter an email";
        }
        else{
            $sql = "INSERT INTO users (name, email)
                    VALUES ('$name','$email')";
            if ($conn->query($sql) === TRUE) {
                header("Location: index.php");
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User</title>
</head>
<body>
    <h2>Create User</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        Name: <br>
        <input type="text" name="name" required><br><br>
        Email: <br>
        <input type="email" name="email" required><br><br>
        <input type="submit" value="Submit">
    </form>
</body>
</html>