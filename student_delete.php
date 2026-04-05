<?php
$id=$_GET['student_id'];
$connect=new mysqli('localhost','root','','web');
if(!$connect){
    die('Database connection error');
}
$sql="DELETE from students WHERE student_id=$id";
$connect->query($sql);
if($connect->affected_rows==1){
    echo 'Delete Success';
}else{
    echo 'Delete failed';
}
?>