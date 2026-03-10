<?php
function db(){
    global $koneksi;
    $koneksi = mysqli_connect(
        "localhost",
        "root",
        "root",
        "vegan"
        );
    return $koneksi;
}

function Tambah($nama,$hukuman,$jenis,$point){
    // cek apakah nama sudah ada
    $cek = mysqli_query(db(),"SELECT * FROM pelanggaran WHERE nama='$nama'");
    if(mysqli_num_rows($cek)>0){
        $row = mysqli_fetch_assoc($cek);
        $new_point = $row['point'] + $point;
        $new_jumlah = $row['jumlahkena'] + 1;

        $query = "UPDATE pelanggaran 
        SET hukuman='$hukuman', jenis_pelanggaran='$jenis',
        point=$new_point, jumlahkena=$new_jumlah
        WHERE id=".$row['id'];
        mysqli_query(db(),$query);

        if($new_point > 100){
            echo "<script>alert('Surat Peringatan untuk $nama!');location.href='index.php';</script>";
        } else {
            echo "<script>alert('Data pelanggaran ditambah!');location.href='index.php';</script>";
        }
    } else {
        $query = "INSERT INTO pelanggaran (nama,hukuman,jenis_pelanggaran,point,jumlahkena) 
        VALUES ('$nama','$hukuman','$jenis',$point,1)";
        mysqli_query(db(),$query);
        echo "<script>alert('Data pelanggaran ditambah!');location.href='index.php';</script>";
    }
}

function Rubah($id,$nama,$hukuman,$jenis,$point){
    $query = "UPDATE pelanggaran 
    SET nama='$nama', hukuman='$hukuman', jenis_pelanggaran='$jenis', point=$point 
    WHERE id=$id";
    mysqli_query(db(),$query);
    echo "<script>alert('Data telah dirubah!');location.href='index.php';</script>";
}

function cek_data($data){ return isset($_GET[$data])?$_GET[$data]:null; }

function tampil(){
    $query = "SELECT * FROM pelanggaran";
    return mysqli_query(db(),$query);
}

if(cek_data("dor")=="Tambah"){
    Tambah(cek_data("nama"),cek_data("hukuman"),cek_data("jenis_pelanggaran"),cek_data("point"));
}else if(cek_data("dor")=="rubah"){
    Rubah(cek_data("id"),cek_data("nama"),cek_data("hukuman"),cek_data("jenis_pelanggaran"),cek_data("point"));
}
?>