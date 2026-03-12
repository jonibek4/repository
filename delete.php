
<?php

require("db/connect.php");

$id=$_GET["id"];

$conn->query("DELETE FROM mydb WHERE id=$id");

header("Location:admin.php");

?>