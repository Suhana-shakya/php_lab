<?php
/*
Define array in php
$students=['data1',10,true];
$students=array('data1',10,true);
*/

$students=['Suhana','Sarina','Nirjala','Sumnima']; //Indexed Array
//echo count($students);
//$students[]='Sangita';
//echo count($students);
//print_r($students);

// for($i=0;$i<count($students);$i++)
//     {
//         echo $students[$i] .'<br>';
//     }

echo '<ol>';
for($i=0;$i<count($students);$i++)
    {
        echo '<li>'. $students[$i] .'</li>';
    }
echo '</ol>';

$info=[900,'Ranju','KTM',20,'Manager']; //Indexed Array
print_r($info);
echo '</br> Name is '.$info[0];
echo '</br> Address is '.$info[1];
echo '</br> Age is '.$info[2];
echo '</br> Post is '.$info[3];

//Associative Array
$data=['name'=>'Suhana','address'=>'Wotu','Age'=>20,'Position'=>'Student','DOB'=>'2005-09-30'];
print_r($data);


//Foreach loop
echo '<table border="20">';
echo '<tr><th>Title</th><th>Data</th></tr>';
foreach($data as $key=>$value)
    {
        echo '<tr>';
        echo '<th>' .ucfirst($key). '</th>'; 
        //ucfirst=uppercase first letter 
        //ucwords=uppercase all letter
        echo '<td>' .$value.'</td>';
        echo '</tr>';
    }
echo '</table>';
?>