<?php include 'proses.php'; 
$query ="SELECT * FROM sayur WHERE id_sayur=".cek_data("id");
$data = mysqli_query(db(),$query)
$x = mysqli_fetch_assoc($data);
//fetch=ambil
//assoc=array dalam array(assosiatif data)
?>
<html>
<head>
    <title>Rubah Sayur</title>
</head>
<body>
    <h1>Rubah Sayur</h1>
    <h2>Pastikan Nama Sayur Nya Bener Yawww</h2>
    <form action="" method="get">
            <label>Rubah Sayur</label>
            <input type="hidden" name="id" value="<?= $x['id_sayur']; ?>">
            <input type="text" name="rubah_sayur" placeholder="<?= $x['nama']; ?>">
            <input type="submit" name="dor" value="rubah">
        </form>
</body>
</html>