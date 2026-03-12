<?php

require("db/connect.php");

$id=$_GET["id"];

$sql="SELECT * FROM mydb WHERE id=$id";

$result=$conn->query($sql);

$user=$result->fetch_assoc();

?>

<!DOCTYPE html>
<html>

<body>

<h2>Edit User</h2>

<form action="update.php" method="POST">

<input type="hidden"
name="id"
value="<?php echo $user["id"]; ?>">

Name :

<input type="text"
name="name"
value="<?php echo $user["name"]; ?>">

<br><br>

Email :

<input type="email"
name="email"
value="<?php echo $user["email"]; ?>">

<br><br>

<button type="submit">

Update

</button>

</form>

<a href="index.php">
Orqaga
</a>

</body>
</html>

