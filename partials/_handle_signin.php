<?php
session_start();
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include('_dbconnect.php');
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];
    $redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '../index.php';

    $sqlc = "SELECT * FROM `users` WHERE `username` = '$username';";
    $resultc = mysqli_query($conn, $sqlc);
    
    if(mysqli_num_rows($resultc) < 1){
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $sql = "INSERT INTO `users` (`username`, `password`, `dt`) VALUES ('$username', '$hash', current_timestamp());";
        if (mysqli_query($conn, $sql)) {
            $_SESSION['toast'] = ['type' => 'ok', 'msg' => 'Account created — you can log in now.'];
        }
    } else {
        $_SESSION['toast'] = ['type' => 'err', 'msg' => 'That email is taken. Try another.'];
    }
    
    header('Location: ' . $redirect);
    exit;
} 

header('Location: ../index.php');
exit;
?>