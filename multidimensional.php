<pre>
<?php
// Multidimensional with indexed array
$students=[
    [20,'Ranju'],
    [30,'Sarina'],
    [40,'Shanti']
];
print_r($students);
?>
<table border="10" width="50%">
    <tr>
        <th>SN</th>
        <th>Roll</th>
        <th>Name</th>
    </tr>
    <?php for($i=0;$i<count($students);$i++){ ?>
        <tr>
            <td><?php echo $i+1 ?></td> 
            <td><?php echo $students[$i][0]?></td>
            <td><?php echo $students[$i][1]?></td>
        </tr>

    <?php } ?>
</table>


