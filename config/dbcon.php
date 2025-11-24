<?php

$servername="localhost";
$username="root";
$password="";
// $database="employees";
$database="emp-crud";

$connect=mysqli_connect($servername,$username,$password,$database);

if(mysqli_connect_error())
{
    die("Error Occured".mysqli_connect_errno());
}
// else{
//     echo 'Connected successfully';
// }


?>