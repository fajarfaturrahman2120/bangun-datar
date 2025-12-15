<?php
if (isset($_GET['bangun_datar'])) {
    $pilihan = $_GET['bangun_datar'];
    if ($pilihan === "Segitiga") {
        header("Location: segitiga.php");
        exit();
    } elseif ($pilihan === "Persegi") {
        header("Location: persegi.php");
        exit();
    } elseif ($pilihan === "Persegi Panjang") {
        header("Location: persegi_panjang.php");
        exit();        
    } elseif ($pilihan === "Lingkaran") {        
        header("Location: lingkaran.php");
        exit();       
    } elseif ($pilihan === "layang layang") {        
        header("Location: layang_layang.php");
        exit(); 
    }else {
        
        echo "<h3>Silakan pilih salah satu bangun datar!</h3>";
    }    
} else {
    echo "<h3>Error: Tidak ada data form yang diterima.</h3>";
}
?>