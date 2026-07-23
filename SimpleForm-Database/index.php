<!DOCTYPE html>
<html>
<head>
    <title>Insert Page</title>
</head>
<body>
    <center>
        <h2>Storing Form Data in Database</h2>
        <form action="insert.php" method="POST">
            <!-- First Name input -->
            First Name:
            <input name="first_name" required type="text"/>
            <br/><br/>

            <!-- Last Name input -->
            Last Name:
            <input name="last_name" required type="text"/>
            <br/><br/>

            <!-- Gender selection -->
            Gender:
            <input name="gender" required type="radio" value="male"/> Male
            <input name="gender" required type="radio" value="female"/> Female
            <br/><br/>

            <!-- Address input -->
            Address:
            <textarea name="address" required></textarea>
            <br/><br/>

            <!-- Email input -->
            Email:
            <input name="email" required type="email"/>
            <br/><br/>

            <!-- Submit button -->
            <input type="submit" value="Submit"/>
        </form>
    </center>
</body>
</html>