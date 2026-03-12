<?php
session_start();

require("db/connect.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

$email=$_POST["email"];

$password=$_POST["password"];

$sql="SELECT * FROM admins
WHERE email='$email'
AND password='$password'";

$result=$conn->query($sql);

if($result->num_rows>0){

$_SESSION["admin"]=true;

header("Location:admin.php");

exit;

}else{

echo "Login xato";

}

}

?>

<!DOCTYPE html>
<html>

<body>

<h2>ADMIN LOGIN</h2>

<form method="POST">

Email :

<input type="email" name="email">

<br><br>

Password :

<input type="password" name="password">

<br><br>

<button type="submit">

Login

</button>

<head>
    <link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
rel="stylesheet">
</head>

<head>
    <div class="container">

<h2 class="mt-5">

Admin Login

</h2>
</head>

</form>

</body>
</html>