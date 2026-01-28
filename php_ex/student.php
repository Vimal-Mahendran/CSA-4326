<?php
$xml = simplexml_load_file("students.xml");

foreach ($xml->student as $s) {
    echo "Reg No: " . $s->regno . "<br>";
    echo "Name: " . $s->name . "<br>";
    echo "Dept: " . $s->dept . "<br><hr>";
}
?>