<?php 
include 'proses.php';

// Ambil data berdasarkan ID
$query = "SELECT * FROM pelanggaran WHERE id=" . cek_data("id");
$data  = mysqli_query(db(), $query);
$x     = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Rubah Data Pelanggaran</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #00c6ff, #0072ff); /* biru laut */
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
            background: rgba(255,255,255,0.95);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.2);
            max-width: 500px;
            margin: 0 auto;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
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
        input[type="submit"] {
            background: #00c6ff;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
            width: 100%;
        }
        input[type="submit"]:hover {
            background: #0072ff;
        }
        /* efek ombak di bawah form */
        .wave {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 120px;
            background: url('https://svgshare.com/i/ubY.svg') repeat-x;
            animation: wave 10s linear infinite;
        }
        @keyframes wave {
            from { background-position-x: 0; }
            to { background-position-x: 1000px; }
        }
    </style>
</head>
<body>
    <h1>🐠 Rubah Data Pelanggaran 🐳</h1>
    <form action="" method="GET">
        <input type="hidden" name="id" value="<?= $x['id']; ?>">
        <table>
            <tr><td>Nama</td><td><input type="text" name="nama" value="<?= $x['nama']; ?>"></td></tr>
            <tr><td>Hukuman</td><td><input type="text" name="hukuman" value="<?= $x['hukuman']; ?>"></td></tr>
            <tr><td>Jenis Pelanggaran</td><td><input type="text" name="jenis_pelanggaran" value="<?= $x['jenis_pelanggaran']; ?>"></td></tr>
            <tr><td>Poin</td><td><input type="number" name="point" value="<?= $x['point']; ?>"></td></tr>
            <tr><td colspan="2" style="text-align:center;">
                <input type="submit" name="dor" value="rubah">
            </td></tr>
        </table>
    </form>
    <div class="wave"></div>
</body>
</html>