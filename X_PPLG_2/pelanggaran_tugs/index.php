<?php include 'proses.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Buku Pelanggaran</title>
    <style>
        body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #00c6ff, #0072ff); /* gradasi biru laut */
    margin: 0;
    padding: 20px;
    color: #fff;
}

h1 {
    text-align: center;
    color: #f1f1f1;
    margin-bottom: 20px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

form {
    background: rgba(255,255,255,0.9);
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.2);
    max-width: 600px;
    margin: 0 auto 30px auto;
    color: #333;
}

form table {
    width: 100%;
}

form td {
    padding: 10px;
}

input[type="text"], input[type="number"] {
    width: 100%;
    padding: 10px;
    border: 1px solid #0072ff;
    border-radius: 8px;
    transition: 0.3s;
    box-sizing: border-box;
}

input[type="text"]:focus, input[type="number"]:focus {
    border-color: #00c6ff;
    outline: none;
    box-shadow: 0 0 8px rgba(0,198,255,0.6);
}

input[type="submit"], button {
    background: #00c6ff;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s;
}

input[type="submit"]:hover, button:hover {
    background: #0072ff;
}

.refresh {
    text-align: center;
    margin-bottom: 20px;
}

table {
    width: 95%;
    margin: 0 auto;
    border-collapse: collapse;
    background: rgba(255,255,255,0.95);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 12px rgba(0,0,0,0.2);
    color: #333;
}

th {
    background: #0072ff;
    color: #fff;
    padding: 12px;
    text-transform: uppercase;
    font-size: 14px;
}

td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #eaeaea;
}

tr:hover {
    background: #e0f7fa; /* efek ombak */
}

a {
    text-decoration: none;
    color: #0072ff;
    font-weight: bold;
}

a:hover {
    color: #00c6ff;
}
    </style>
</head>
<body>
    <h1>Tambah Data Pelanggaran</h1>
    <form action="" method="GET">
        <table>
            <tr><td>Nama</td><td><input type="text" name="nama"></td></tr>
            <tr><td>Hukuman</td><td><input type="text" name="hukuman"></td></tr>
            <tr><td>Jenis Pelanggaran</td><td><input type="text" name="jenis_pelanggaran"></td></tr>
            <tr><td>Poin</td><td><input type="number" name="point" min="1" max="100"></td></tr>
            <tr><td colspan="2" style="text-align:center;">
                <input type="submit" name="dor" value="Tambah">
            </td></tr>
        </table>
    </form>

    <div class="refresh">
        <a href="index.php"><button>Refresh</button></a>
    </div>

    <h1>Daftar Pelanggaran</h1>
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Hukuman</th>
            <th>Jenis</th>
            <th>Poin</th>
            <th>Jumlah Kena</th>
            <th colspan="2">Aksi</th>
        </tr>
        <?php 
        $num=1;
        foreach(tampil() as $data){ ?>
        <tr>
            <td><?= $num; ?></td>
            <td><?= $data['nama']; ?></td>
            <td><?= $data['hukuman']; ?></td>
            <td><?= $data['jenis_pelanggaran']; ?></td>
            <td><?= $data['point']; ?></td>
            <td><?= $data['jumlahkena']; ?></td>
            <td><a href="hapus.php?id=<?= $data['id']; ?>">Hapus</a></td>
            <td><a href="rubah.php?id=<?= $data['id']; ?>">Rubah</a></td>
        </tr>
        <?php $num++; } ?>
    </table>
</body>
</html>