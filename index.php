
<?php

require("db/connect.php");

$sql="SELECT * FROM mydb ORDER BY id DESC";

$result=$conn->query($sql);

$users=$result->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Panel</title>

<style>

body{

margin:0;

display:flex;

font-family:Arial;

}

/* sidebar */

.sidebar{

width:230px;

background:#111;

color:white;

height:100vh;

padding:20px;

}

.sidebar a{

display:block;

color:white;

margin:15px 0;

text-decoration:none;

}

/* main */

.main{

flex:1;

padding:40px;

background:#f3f4f6;

}

.card{

background:white;

padding:30px;

border-radius:10px;

box-shadow:0 0 10px gray;

}

table{

width:100%;

border-collapse:collapse;

}

th,td{

padding:15px;

border:1px solid #ccc;

}

button{

padding:7px 12px;

border:none;

cursor:pointer;

}

.edit{

background:orange;

}

.delete{

background:red;

color:white;

}

.add{

background:green;

color:white;

margin-bottom:15px;

}

</style>

</head>

<body>

<div class="sidebar">

<h2>ADMIN</h2>

<a href="#">Dashboard</a>

<a href="create.php">

User qo‘shish

</a>

<a href="logout.php">

Logout

</a>

</div>

<div class="main">

<div class="card">

<h1>USER PANEL</h1>




</button>

</a>

<table>

<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Action</th>

</tr>

<?php

foreach($users as $user){

echo "<tr>";

echo "<td>".$user["id"]."</td>";

echo "<td>".$user["name"]."</td>";

echo "<td>".$user["email"]."</td>";

echo "<td>

<a href='edit.php?id=".$user["id"]."'>

<button class='edit'>

Edit

</button>

</a>

<a href='delete.php?id=".$user["id"]."'>

<button class='delete'>

Delete

</button>

</a>

</td>";

echo "</tr>";

}

?>

</table>

</div>

</div>

</body>

</html>