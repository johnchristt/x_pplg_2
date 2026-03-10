<?php
session_start();
if(isset($_SESSION) == TRUE){
    header("location:../index.php?status=imigran");
    if($_SESSION["kunci"] == "kosong"){
        header("location:../index.php");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <title>Document</title>
</head>
<body>
    <h1>Selamat Datang</h1>
    <h2>Dashboard</h2>
</body>
</html>