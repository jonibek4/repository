<?php

require("db/connect.php");

$name=$_POST["name"];
$email=$_POST["email"];

$sql="INSERT INTO mydb(name,email)
VALUES('$name','$email')";

$conn->query($sql);

header("Location:index.php");

?>