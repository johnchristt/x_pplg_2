<?php
//function
function box($a){
    echo $a;
}

// $data = parameter mengambil data dari lua
function tampil($data){
    // isset = berguna untuk memastikan
    // apakah sudah ada datany apa belum
    // $_GET[$data] = manggil data
    // dari form dengan metode get
if (isset($_GET['kata']) == true){
    echo $_GET['kata'];
}else{echo "kata masih ada bayu!";
}
}
?>
<html>
    <head>
        <title>function</title>
    </head>
    <body>
        <h1>
            <?php tampil('kata'); ?>
        </h1>
        <hr>
        <form action="" method="get">
            <label>masukan kata</label>
            <input type="text" name="kata">
            <input type="submit" valz