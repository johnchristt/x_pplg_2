<?php
function db(){
    $koneksi = mysqli_connect(
        "localhost",
        "root",
        "root",
        "vegan"
    );
    return $koneksi;
}

function register($username, $password){ 
    $query = "INSERT INTO user VALUES(NULL,'$username','$password','$username')";
    mysqli_query(db(),$query);
    ?>
    <script>
        alert("Data telah ditambahkan");
    </script>
    <?php
}

function cek_table($username, $password){ 
    $query = "SELECT * FORM user WHERE username = '$username' AND password = '$password'";
    $data= mysqli_query(db(),$query);
    if($data->num_rows == 0){
        ?>
        <script>
            alert("data tidak di temukan!!");
        </script>
        <?php
    }else{
        ?>
        <script>
            alert("Selamat Datang!");
            location.href = "user/index.php";
        </script>
        <?php
    }

}

function cek_data($data){
    // isset = cek apakah datanya sudah di cek
    if(isset($_POST[$data]) == true){
        // NULL = data yang dikirim kosong
        if($_POST[$data] == null){
            return 0;
        }else{
            return $_POST[$data];
        }   
        }else{
            return 0;
    }
}

$dor = cek_data("dor");

if($dor == "Register"){
    register(cek_data("user_reg"),cek_data("pass_reg"));
}else if($dor == "login"){
    cek_teble(cek_data("user"), cek_data("pass"));
}


?>