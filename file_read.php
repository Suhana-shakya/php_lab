<!-- 
fopen()
fclose()
fread()
fwrite()
unlink() 
-->
<!-- 
fopen($filename, "file mode")
fread(resource $fp, int $length) yesle file xaina vane error dinxa
fwrite()yesle file xaina vane naya file banauxa
-->
<?php
$filename="D:\BCA 3rd Sem\OOPinJava\input.txt";
$fp=fopen($filename,"r");
$content=fread($fp,filesize($filename));
echo "$content";
fclose($fp);
?>
