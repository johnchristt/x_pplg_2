<?php
function tampil($data){
if(isset($_GET[$data]) == true){
        echo $_GET[$data];
        }else{
        echo"belom ada bayu";
}
}
?>
<html>
    <head>
        <title>cek umur</title>
    </head>
    <body>
        <h1>
        <?php tampil('umur');?>
        </h1>
        <form action=""  methotd="get">
            <label>umur</label>
            <input type="number" name="umur">
            <input type="submit" value="cek umur">
    </form>
    </body>
</html>