<?php

// super global variable
// $_GET['nama input'] = ambil data get
// $_post['nama input'] = ambil data post


$umur = 17;
if($umur < 18){
    echo "tidak dapat ktp";
}else{
    echo "dapat ktp";
}

// shorthand if else

$ya =($umur < 18) ? "tidak dapat ktp" : "dapat ktp";
echo $ya;
?>