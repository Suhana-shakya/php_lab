<?php
$filename="D:\BCA 3rd Sem\OOPinJava\input.txt";
$fp=fopen($filename,"w");
fwrite($fp,'PHP is a Scripting');
echo 'File written successfully';
fclose($fp);
?>