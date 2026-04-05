<?php
if($_SERVER['REQUEST_METHOD']=='POST'){
    $err=[];
    if(isset($_POST['id'])&& !empty($_POST['id'])&& trim($_POST['id'])){
        $id=$_POST['id'];
        if(!preg_match('/^[0-9]+$/',$id)){
            $err['id']="Enter valid id";
        }
    }else{
        $err['id']="Enter id";
    }
    if(isset($_POST['fname'])&& !empty($_POST['fname'])&& trim($_POST['fname'])){
        $fname=$_POST['fname'];
        if(!preg_match('/^([A-Z][a-z]+)$/',$fname)){
            $err['fname']="Enter valid name";
        }
    }else{
        $err['fname']="Enter first name";
    }
    if(isset($_POST['lname'])&& !empty($_POST['lname'])&& trim($_POST['lname'])){
        $lname=$_POST['lname'];
        if(!preg_match('/^([A-Z][a-z]+)$/',$lname)){
            $err['lname']="Enter valid name";
        }
    }else{
        $err['lname']="Enter last name";
    }
    if(isset($_POST['age'])&& !empty($_POST['age'])&& trim($_POST['age'])){
        $age=$_POST['age'];
        if(!filter_var($age,FILTER_VALIDATE_INT)){
            $err['age']="Enter valid age";
        }
    }else{
        $err['age']="Enter age";
    }
    if(isset($_POST['grade'])&& !empty($_POST['grade'])&& trim($_POST['grade'])){
        $grade=$_POST['grade'];
        if(!preg_match('/^[A-F]+$/',$grade)){
            $err['grade']="Enter valid grade(A-F)";
        }
    }else{
        $err['grade']="Enter grade";
    }
    if(count ($err)==0) //no error on form
    {
        //connect to database
        $connect=new mysqli('localhost','root','','web'); //mysqli is a predefined class in php
        //mysqli ko value haru first ma localhost i.e php ko deafult server,database ko root,password ani last ma db ko naam
        //check database connection
        if(!$connect){
            die('Database connection error');
        }
        $sql="INSERT INTO students(student_id,first_name,last_name,age,grade)Values('$id','$fname','$lname','$age','$grade')";
        $connect->query($sql);
        if($connect->affected_rows==1){
            echo "success";
        }else{
            echo "failed";
        }
    }
}
?>
<!DOCTYPE HTML>
<html lang="en">
    <head>
        <title>Form Validate</title>
    </head>
    <body>
        <h1>Form Handling</h1>
        <form action="" method="post" novalidate>
            <label for="id">Student ID</label>
            <input type="text" name="id" placeholder="Enter id" required />
            <?php echo isset($err['id'])?$err['id']:'' ?>
            <br />
            <label for="first_name">First Name</label>
            <input type="text" name="fname" placeholder="Enter first name" required />
            <?php echo isset($err['fname'])?$err['fname']:'' ?>
            <br />
            <label for="last_name">Last Name</label>
            <input type="text" name="lname" placeholder="Enter last name" required />
            <?php echo isset($err['lname'])?$err['lname']:'' ?>
            <br />
            <label for="age">Age</label>
            <input type="text" name="age" placeholder="Enter age" required />
            <?php echo isset($err['age'])?$err['age']:'' ?>
            <br />
            <label for="grade">Grade</label>
            <input type="text" name="grade" placeholder="Enter grade(A-F)" required />
            <?php echo isset($err['grade'])?$err['grade']:'' ?>
            <br />
            <input type="submit" name="register" value="Save" />
        </form>
    </body>

</html>