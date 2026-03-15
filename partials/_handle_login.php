<?php
session_start();
ini_set('display_errors',1);

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    include('_dbconnect.php');
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];
    $redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '../index.php';

    $sql = "SELECT * FROM `users` WHERE `username`='$username';";
    $result = mysqli_query($conn,$sql);
    
    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);
        if(password_verify($pass, $row['password'])){
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $username;
            $_SESSION['toast'] = ['type' => 'ok', 'msg' => 'Welcome back.'];
        } else {
            $_SESSION['toast'] = ['type' => 'err', 'msg' => 'Wrong password.'];
        }
    } else {
        $_SESSION['toast'] = ['type' => 'err', 'msg' => 'Account not found.'];
    }
    
    header('Location: ' . $redirect);
    exit;
}
?>