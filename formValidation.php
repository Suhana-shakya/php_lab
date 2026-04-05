<?php
/*
action attribute in form tag: location to process from data
method attribute in form tag: post,get
name attribute in form control tags: pass as an index of $_POST,$_GET Array
array to access form data: $_REQUEST,$_POST,$_GET
*/

if($_SERVER['REQUEST_METHOD']=='POST'){
    $err=[];
    if(isset($_POST['name'])&& !empty($_POST['name'])&& trim($_POST['name'])){
        $name=$_POST['name'];
        if(!preg_match('/^(([A-Z][a-z]+)(\s[A-Z][a-z]+)+)$/',$name)){
            $err['name']="Enter valid name";
        }
    }else{
        $err['name']="Enter name";
    }
    if(isset($_POST['email'])&& !empty($_POST['email'])&&trim($_POST['email'])){
        $email=$_POST['email'];
        if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
            $err['email']="Enter valid email";
        }
    }else{
        $err['email']="Enter email";
    }
}
?>
<!DOCTYPE HTML>
<html lang="en">
    <head>
        <title>Form Validation</title>
    </head>
    <body>
        <h1>Form Handling</h1>
        <form action="" method="post" novalidate>
            <label for="name">Name</label>
            <input type="text" name="name" placeholder="Enter name" required />
            <?php echo isset($err['name'])?$err['name']:'' ?>  <!-- Conditional operator -->
            <br />
            <label for="email">Email</label>
            <input type="email" name="email" placeholder="Enter email" required />
            <?php echo isset($err['email'])?$err['email']:'' ?>
            <br />
            <input type="submit" name="register" value="Register" />
        </form>
    </body>

</html>