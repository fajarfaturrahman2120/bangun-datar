<?php
session_start(); // ✅ WAJIB supaya $_SESSION bisa dipakai

// Fungsi luas segitiga
function luas_segitiga($alas, $tinggi)
{
    return 0.5 * $alas * $tinggi;
}

// Jika form disubmit, ambil data untuk ditampilkan
$alas = $tinggi = $hasil = '';
if (isset($_GET['alas']) && isset($_GET['tinggi'])) {
    $alas   = $_GET['alas'];
    $tinggi = $_GET['tinggi'];

    $hasil = luas_segitiga($alas, $tinggi);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hitung Luas Segitiga</title>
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
            <h2 class="card-title mb-3">Hitung Luas Segitiga</h2>
            <p class="card-text mb-4">Masukkan nilai alas dan tinggi untuk menghitung luas segitiga.</p>

            <form method="get" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Alas</label>
                    <input type="number" name="alas" class="form-control" value="<?php echo htmlspecialchars($alas); ?>" step="any" min="0" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tinggi</label>
                    <input type="number" name="tinggi" class="form-control" value="<?php echo htmlspecialchars($tinggi); ?>" step="any" min="0" required>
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
                        <li class="list-group-item"><strong>Alas:</strong> <?php echo htmlspecialchars($alas); ?> cm</li>
                        <li class="list-group-item"><strong>Tinggi:</strong> <?php echo htmlspecialchars($tinggi); ?> cm</li>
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
