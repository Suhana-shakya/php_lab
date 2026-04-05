<pre>
<?php
$students=[
    ['roll'=>10,'name'=>'Ranju'],
    ['roll'=>30,'name'=>'Sarina'],
    ['roll'=>40,'name'=>'Shanti']
];
print_r($students);
?>
<table border="30" width="50%">
    <tr>
        <th>SN</th>
        <th>Roll</th>
        <th>Name</th>
    </tr>
    <?php for($i=0;$i<count($students);$i++){ ?>
        <tr>
            <td><?php echo $i+1 ?></td> 
            <td><?php echo $students[$i]['roll']?></td>
            <td><?php echo $students[$i]['name']?></td>
        </tr>
    <?php } ?>
</table>