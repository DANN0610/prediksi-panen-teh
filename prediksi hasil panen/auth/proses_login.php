<?php
session_start();
include "../config/database.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

$q = $conn->query("
SELECT * FROM users 
WHERE username='$username' AND password='$password'
");

if($q->num_rows > 0){
  $u = $q->fetch_assoc();
  $_SESSION['login'] = true;
  $_SESSION['role'] = $u['role'];
  header("Location: ../index.php");
} else {
  echo "Login gagal";
}
