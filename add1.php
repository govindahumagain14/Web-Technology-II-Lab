<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Two Numbers Using Form</title>
</head>
<body>
    <h2>Addition of Two Numbers</h2>
    <!-- Form to take input from the user -->
    <form action=" " method="post">
        <label>Enter First Number:</label>
        <input type="number" name="num1" required>
        <br><br>

        <label>Enter Second Number:</label>
        <input type="number" name="num2" required>
        <br><br>

        <!--<button type="submit">Add</button>-->
        <input type="submit" name="submit" value="Add">
    </form>
    <?php
    //if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['submit'])) {
        $number1 = $_POST['num11'];
        $number2 = $_POST['num22'];

        $sum = $number1 + $number2;
        
        echo "<h4>The sum of $number1 and $number2 is: $sum</h4>";
    }
    ?>
</body>
</html>