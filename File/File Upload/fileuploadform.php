<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP File Upload</title>
</head>
<body>
    <h2>Upload a Document or Image</h2>
    <!-- The form sends data to fileupload.php via POST with multipart/form-data.
     enctype="multipart/form-data": This tells the browser to send the file data as part of the HTTP request.-->
    <form action="fileupload.php" method="POST" enctype="multipart/form-data">
        Directory: <input type="text" name="dirname" id="dirname">
        <br><br>  
        Select File To Upload (Max 2MB, formats: jpeg, jpg, png, pdf, gif, txt):
        <br>
        <input type="file" name="fileToUpload" id="fileToUpload">
        <br><br>
        <input type="submit" name="submit" value="Upload File">
    </form>
</body>
</html>