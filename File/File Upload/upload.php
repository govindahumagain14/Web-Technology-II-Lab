<?php
	if(isset($_POST["submit"]))s
	{
		$target_dir = "uploads/";
		$target_file = $target_dir.basename($_FILES['fileToUpload']['name']);
		if(move_uploaded_file($_FILES['fileToUpload']['tmp_name'], $target_file))
		{
			echo "File uploaded successfully!";
            echo "The file " . $_FILES["fileToUpload"]
            ["name"] . " has been uploaded.";
		}
		else
		{
			echo "Sorry, file not uploaded, please try again!";
		}
	}
?>