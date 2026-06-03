<?php

$conn=mysqli_connect(
"localhost",
"root",
"",
"westlifedb"
);

if(!$conn)
{
die("Connection Failed: "
. mysqli_connect_error());
}

?>