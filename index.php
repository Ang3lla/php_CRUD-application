<?php

session_start();
if(!isset($_SESSION['user'])){

header("location:./login.php");
exit();

}
if($_SESSION['role']=="Admin"){

header("location:./homepage.php");
exit();
}else{
    header("location:./userpage.php");
exit();
}
//exit();
?>