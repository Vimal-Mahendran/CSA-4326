<?php

$con = mysqli_connect("localhost", "root", "");
mysqli_query($con,"USE train");
$result = mysqli_query($con,"Select * from users");
while($row = mysqli_fetch_array($result)){
  echo "Username: " . $row['username'] . "<br>";
  echo "Password: " . $row['password'] . "<br>";
}

?>
