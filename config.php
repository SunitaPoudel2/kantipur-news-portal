<?php
$host = 'localhost';           
$user = 'root';                
$password = 'root';          
$database = 'kantipur_blog'; 
$port = 1236;                  

$conn = new mysqli($host, $user, $password, $database, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


//echo"Database connected sucessfully";
?>
