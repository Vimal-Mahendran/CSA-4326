<form method="post">
  username = <input type="text" name="username"><br>
  password = <input type="password" name="password"><br>
  <input type="submit" name="signup" value="Sign Up">
</form>

<?php
$con = mysqli_connect("localhost", "root", "");
mysqli_query($con, "CREATE DATABASE IF NOT EXISTS train");
mysqli_query($con, "USE train");
mysqli_query($con, "CREATE TABLE IF NOT EXISTS users (
  username VARCHAR(20),
  password VARCHAR(20)
)");

if(isset($_POST["signup"])){
  mysqli_query($con, "INSERT INTO users (username, password) VALUES ('".$_POST["username"]."', '".$_POST["password"]."')");
}