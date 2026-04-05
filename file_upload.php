<?php
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(isset($_FILES['photo']['error']) && $_FILES['photo']['error']==0)
    {
        if(isset($_FILES['photo']['size']) && $_FILES['photo']['size']<=100000000)
        {
            if(isset($_FILES['photo']['type']) && $_FILES['photo']['type']=='image/jpeg')
            {
                move_uploaded_file($_FILES['photo']['tmp_name'],'photos/'.$_FILES['photo']['name']);
            }else{
                echo 'Please upload jpeg file only';
            }
        }else{
            echo 'Please upload upto 1mb file';
        }
    }else{
        echo 'Please choose file';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title> Document </title>
</head>
<body>
    <h1>File Upload </h1>
    <form action="" method="post" enctype="multipart/form-data">
        <label for="image">Image</label>
        <input type="file" name="photo">
        <input type="submit" value="Upload">
    </form>
</body>
</html>