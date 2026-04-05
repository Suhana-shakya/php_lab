<?php
$name='Suhana Shakya';
// echo $name;
// echo gettype($name); //returns data type
echo 'My name is $name'; 
echo "My name is $name"; //slow
echo 'My name is '.$name; //'.' is concatenation operator
$address='Kathmandu';
$email='suhana@gmail.com';
$phone=908786742;
?>
<table border="1">
    <tr>
        <th>Name</th>
        <td><?php echo $name ?></td>
    </tr>
    <tr>
        <th>Address</th>
        <td><?php echo $address ?></td>
    </tr>
    <tr>
        <th>Email</th>
        <td><?php echo $email ?></td>
    </tr>
    <tr>
        <th>Phone</th>
        <td><?php echo $phone ?></td>
    </tr>
</table>