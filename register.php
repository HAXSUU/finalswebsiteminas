<?php

include("config.php");

if(isset($_POST['register']))
{

$username=$_POST['username'];

$password_hash=password_hash(
$_POST['password'],
PASSWORD_DEFAULT
);

$role="admin";

$sql="INSERT INTO users
(username,password_hash,role)

VALUES
('$username','$password_hash','$role')";

if(mysqli_query($conn,$sql))
{
echo "Registration Successful!";
}
else
{
echo "Registration Failed";
}

}

?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<style>

body{
font-family:Arial,sans-serif;
background:#f4f4f4;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.container{
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 0 15px rgba(0,0,0,0.2);
width:350px;
}

input{
width:100%;
padding:10px;
margin:10px 0;
box-sizing:border-box;
}

button{
width:100%;
padding:10px;
background:#0d1b2a;
color:white;
border:none;
cursor:pointer;
}

button:hover{
opacity:.9;
}

.center{
text-align:center;
}

</style>

</head>

<body>

<div class="container">

<h2 class="center">
Register
</h2>

<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button
type="submit"
name="register">

Register

</button>

</form>

<br>

<div class="center">

Already have an account?

<br><br>

<a href="login.php">

Login Here

</a>

</div>

</div>

</body>
</html>