<?php
function cek_data($data){
    if(isset($_GET[$data]) == true){
        if($_GET[$data] == NULL ){
            return 0;
        }else{
            return $_GET[$data];
        }
    }else{
        return 0;
    }
}


function C_F($c){
    return (cek_data($c) * 9/5) + 32;
}

function C_K($c){
    return cek_data($c) + 273.15;
}

function C_R($c){
    return (4/5) * cek_data($c);
}


function F_C($f){
    return (cek_data($f) - 32) * 5/9;
}

function F_K($f){
    return ((cek_data($f) - 32) * 5/9) + 273.15;
}

function F_R($f){
    return (cek_data($f) - 32) * 4/9;
}


function K_C($k){
    return cek_data($k) - 273.15;
}

function K_F($k){
    return ((cek_data($k) - 273.15) * 9/5) + 32;
}

function K_R($k){
    return (4/5) * (cek_data($k) - 273.15);
}


function R_C($r){
    return (5/4) * cek_data($r);
}

function R_F($r){
    return (9/4 * cek_data($r)) + 32;
}

function R_K($r){
    return ((5/4) * cek_data($r)) + 273.15;
}