<?php

include "db_connect.php";

  $sql = "SELECT id, firstname, lastname FROM student";
  // Execute the SQL query
  $result = $conn->query($sql);

  // Process the result set
  if ($result->num_rows > 0) {
    // Output data of each row
    while($row = $result->fetch_assoc()) {
      echo "id: " . $row["id"]. " - Name: " . $row["firstname"]. " " . $row["lastname"]. "<br>";
    }
  } else {
    echo "0 results";
  }

  $conn->close();
?>