<?php
session_start(); // ✅ WAJIB supaya $_SESSION bisa dipakai

// Fungsi luas persegi
function luas_persegi($sisi)
{
    return $sisi * $sisi;
}

// Inisialisasi variabel supaya tidak undefined
$sisi = '';
$hasil = 0;

// Jika form disubmit, ambil data untuk ditampilkan
if (isset($_GET['sisi'])) {
    $sisi   = $_GET['sisi'];
    $hasil  = luas_persegi($sisi);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hitung Luas Persegi</title>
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
            <h2 class="card-title mb-3">Hitung Luas Persegi</h2>
            <p class="card-text mb-4">Masukkan nilai sisi untuk menghitung luas Persegi.</p>

            <form method="GET" class="row g-3">
                <div class="col-md-12">
                    <label class="form-label">Sisi</label>
                    <input type="number" name="sisi" class="form-control" value="<?php echo htmlspecialchars($sisi); ?>" step="any" min="0" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Hitung</button>
                </div>
            </form>

            <?php if ($sisi !== '') { ?>
                <hr>
                <div class="mt-3">
                    <h5>Hasil Perhitungan:</h5>
                    <ul class="list-group">
                        <li class="list-group-item"><strong>Sisi:</strong> <?php echo htmlspecialchars($sisi); ?> cm</li>
                        <li class="list-group-item"><strong>Luas Persegi:</strong> <?php echo number_format($hasil, 2); ?> cm²</li>
                    </ul>
                </div>
            <?php } ?>

        </div>
    </div>

    <div class="mt-4">
        <a href="home.php" class="btn btn-secondary">Kembali ke Home</a>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
