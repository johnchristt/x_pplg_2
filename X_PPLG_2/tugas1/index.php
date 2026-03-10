<?php include 'kalkulasi.php'; ?>
<?php 
$c = $f = $k = $r = 0;

if(isset($_GET['dor'])){
    if($_GET['dor'] == 'Hitung_C'){
        $c = cek_data('celcius');
        $f = C_F('celcius');
        $k = C_K('celcius');
        $r = C_R('celcius');
    }

    if($_GET['dor'] == 'Hitung_F'){
        $c = F_C('farenheit');
        $f = cek_data('farenheit');
        $k = F_K('farenheit');
        $r = F_R('farenheit');
    }

    if($_GET['dor'] == 'Hitung_K'){
        $c = K_C('kelvin');
        $f = K_F('kelvin');
        $k = cek_data('kelvin');
        $r = K_R('kelvin');
    }

    if($_GET['dor'] == 'Hitung_R'){
        $c = R_C('reamur');
        $f = R_F('reamur');
        $k = R_K('reamur');
        $r = cek_data('reamur');
    }
}
?>
<html>
    <head>
        <title>Konversi Suhu</title>
    </head>
    <body>
        <h1>Celcius = <?= $c ?><span>C</span><h1>
        <h1>Farenheit = <?= $f ?><span>F</span><h1>
        <h1>Kelvin = <?= $k ?><span>K</span><h1>
        <h1>Reamur = <?= $r ?><span>R</span><h1>
        <form action="" method="get">
            <label>Celcius</label>
            <input type="number" name="celcius">
            <input type="submit" name="dor" value="Hitung_C">
            <br>
            <label>Farenheit</label>
            <input type="number" name="farenheit">
            <input type="submit" name="dor" value="Hitung_F">
            <br>
            <label>Kelvin</label>
            <input type="number" name="kelvin">
            <input type="submit" name="dor" value="Hitung_K">
            <br>
            <label>Reamur</label>
            <input type="number" name="reamur">
            <input type="submit" name="dor" value="Hitung_R">
            <br>
        </form>
    </body>
</html>