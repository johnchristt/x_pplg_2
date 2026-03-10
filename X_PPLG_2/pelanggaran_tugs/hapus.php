<?php
include 'proses.php';
function hapus($id){
    $query="DELETE FROM pelanggaran WHERE id=$id";
    mysqli_query(db(),$query);
}
hapus(cek_data("id"));
?>
<script>alert("Data telah dihapuskan!");location.href="index.php";</script>