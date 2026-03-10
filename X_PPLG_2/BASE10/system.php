<?php
function cek_data($data){
    // isset = cek apakah datanya sudah di cek
    if(isset($_GET[$data]) == true){
        // NULL = data yang dikirim kosong
        if($_GET[$data] == NULL){
            return 0;
        }else{
            return $_GET[$data];
        }
    }else{
        return 0;
    }
}