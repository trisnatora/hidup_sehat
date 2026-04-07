<?php


$host = "localhost";
$user = "root"; 
$pass = "";    
$db   = "db_hidup_sehat";


$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
  
    die("Gagal terhubung ke database MySQL. Pastikan Service MySQL di Laragon sudah 'Started'. Error: " . mysqli_connect_error());
}

?>