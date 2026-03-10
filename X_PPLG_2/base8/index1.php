<?php
function cek data($data){
    if(isset($_GET[$data])== true){
         
    }else{
        return "anda belum mengisi dan klik tambol";
    }
}
?>
<html>
<head>
    <title>Document</title>
</head>
<body>
    <h1><?php echo ?></h1>
    <form action=""  methotd="get">
        <label>umur</label>
        <input type="number" name="angka">
        <input type="submit" value="angka">
</body>
</html>