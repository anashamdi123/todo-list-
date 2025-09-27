<?php
$host = 'localhost';
$dbname = 'todo-list';
$username = 'root';
$password = '';
try{
    $conn = new mysqli($host, $username, $password, $dbname);
    if($conn->connect_error){
        die("connection failed"  . $conn->connect_error) ; 
    }


}catch(Exception $e )   {
    die("error " . $e->getMessage()); 
    
}