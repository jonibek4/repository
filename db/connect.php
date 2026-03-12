<?php

$conn=new mysqli(
"localhost",
"root",
"",
"my_db"   // SENING DATABASE !!!
);

if($conn->connect_error){
die("Database ulanmadı");
}

?>