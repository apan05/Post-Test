<?php
    session_start();

    if(isset($_POST['username'])){
        if(($_POST['username']) == "admin"){
            $_SESSION['login'] = true;
            $_SESSION['username'] = $_POST['username'];
            header("location: home.php");
            exit();
        } else{
            header("location: login.php");
            exit();
        }
    } else {
        header("location: login.php");
        exit();
    }
?>