<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $pass = $_POST['passw'];
    
    $actualUsername = 'admin';
    $actualPassword = 'sansimon';

    if ($name === $actualUsername && $pass === $actualPassword) {
        echo "<script>window.location.assign('afteradminlogin.php');</script>";
    } else {
        readfile('adminlogin2.html');
    }
}
?>
