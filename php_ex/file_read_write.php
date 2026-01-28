<?php

$newfile = fopen("test.txt", "w+");
$msg = "Hello World. This is a test file.\nHave a nice day!";
fwrite($newfile, $msg);
fclose($newfile);

$newfile = fopen("test.txt", "r");
echo fread($newfile, filesize("test.txt"));
fclose($newfile);

?>