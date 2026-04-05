<?php
$connect=new mysqli('localhost','root','','web');
if(!$connect){
    die('Database connection error');
}
$sql = "SELECT * FROM students";//query to fetch data
$result = $connect->query($sql); //execute query
$students = [];//empty array to students data
if ($result->num_rows > 0) { //check number of row fetched by sql
    while ($data = $result->fetch_assoc()) { //fetch and store into $data
    array_push($students,$data); //push data into students array
    }
}
?>
<table border="1">
    <tr>
    <th>SN</th>
    <th>Student ID</th>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Age</th>
    <th>Grade</th>
    <th>Action</th>
    </tr>
    <?php for($i=0;$i<count($students);$i++){ ?>
    <tr>
    <td><?php echo $i+1 ?></td>
    <td><?php echo $students[$i]['student_id'] ?></td>
    <td><?php echo $students[$i]['first_name'] ?></td>
    <td><?php echo $students[$i]['last_name'] ?></td>
    <td><?php echo $students[$i]['age'] ?></td>
    <td><?php echo $students[$i]['grade'] ?></td>
    <td><a href="student_delete.php?student_id=<?php echo $students[$i]['student_id']?>">DELETE</a></td>
    </tr>
    <?php } ?>
</table>