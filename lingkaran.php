<?php
session_start(); // ✅ WAJIB supaya $_SESSION bisa dipakai

// Fungsi luas segitiga
function luas_lingkaran($jari)
{
    return 3.14 * $jari * $jari;
}

// Jika form disubmit, ambil data untuk ditampilkan
   $jari = $hasil ='';
if (isset($_GET['jari']) ) {
    $jari   = $_GET['jari'];
   

    $hasil = luas_lingkaran($jari);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hitung Luas LIngkaran</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
 
    <?php if (isset($_SESSION['username'])) { ?>
        <div class="alert alert-success">
            Login sebagai: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
        </div>
    <?php } ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="card-title mb-3">Hitung Luas Lingkaran</h2>
            <p class="card-text mb-4">Masukkan nilai sisi untuk menghitung luas Lingkaran.</p>

            <form method="get" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Jari Jari</label>
                    <input type="number" name="jari" class="form-control" value="<?php echo ($alas); ?>"  required>
                </div>
               
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Hitung</button>
                </div>
            </form>

            <?php if ($hasil !== '') { ?>
                <hr>
                <div class="mt-3">
                    <h5>Hasil Perhitungan:</h5>
                    <ul class="list-group">
                        <li class="list-group-item"><strong> Jari Jari:</strong> <?php echo ($jari); ?> cm</li>
                       
                        <li class="list-group-item"><strong>Luas Segitiga:</strong> <?php echo number_format($hasil, 2); ?> cm²</li>
                    </ul>
                </div>
            <?php } ?>
        </div>
    </div>

    <div class="mt-4">
        <a href="home.php" class="btn btn-secondary">Kembali ke Home</a>
    </div>

</div>

<!-- Bootstrap JS (opsional jika butuh fitur interaktif) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
