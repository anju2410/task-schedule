<?php
$host="localhost";
$username="root";
$password="";
$db_name="task_schedule";
$conn=mysqli_connect($host,$username,$password,$db_name);
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
$conn->set_charset("utf8mb4");
?>