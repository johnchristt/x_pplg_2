<?php
// include = ambil file php, dari mulai variabel sampai outputnya

include 'db.php';

// mysqli_query = berguna untuk memanggil data sesuai perintah
$data = mysqli_query(
    $db_connect,
    "SELECT * FROM jadwal"
);

?>

<html>
    <head>
        <title>guru kesayangan</title>
    </head>
    <body>
        <h1>daftar guru</h1>
        <a href="tambah.php">Tambah Data</a>
        <table border=1>
            <tr>
                <th>No</th>
                <th>mapel</th>
                <th>nama guru</th>
                <th>hari</th>
            </tr>
            <?php
            foreach ($data as $x){
                ?>
                <tr>
                    <td><?= $x["no"] ?></td>
                    <td><?= $x["mata_pelajaran"] ?></td>
                    <td><?= $x["nama guru"] ?></td>
                    <td><?= $x["hari"] ?></td>
                </tr>
                <?php
            };
            ?>
        </table>
    </body>
</html>