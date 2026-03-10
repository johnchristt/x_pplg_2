<?php
// fungsi nama (parameter)
function best_moment(){
    echo "Menang turnamen game terbaik didunia";

}
function best_of_month(){
    echo $bulan, "Adalah bulan  terbaik";

}
function tambah($a, $b){
    echo $a, "+",$b," = ",($a+$b);
}


?>
<html>
    <head>
        <title>
            function aja
        </title>
    </head>
    <body>
        <h1><? best_moment() ?></h1>
        <h1><? best_of_month("Januari") ?></h1>
        <h1><? tambah(5,5); ?></h1>

    </body>
</html>