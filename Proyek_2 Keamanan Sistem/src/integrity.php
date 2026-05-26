<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$hash_result = "";
$input_data = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_data = $_POST['data'] ?? "";

    // Membatasi panjang input agar tidak berlebihan
    if (strlen($input_data) > 1000) {
        $hash_result = "Input terlalu panjang. Maksimal 1000 karakter.";
    } else {
        // Membuat hash SHA-256 untuk mengecek integritas data
        $hash_result = hash("sha256", $input_data);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hash Integrity - Secure Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container wide">
        <h2>Hash Integrity Checker</h2>

        <p>
            Fitur ini digunakan untuk mengecek integritas data login menggunakan algoritma SHA-256.
            Jika data login seperti username atau status login berubah sedikit saja,
            maka nilai hash juga akan berubah.
        </p>

        <form method="POST" action="">
            <label>Masukkan Data Login</label>
            <textarea name="data" maxlength="1000" required><?php echo htmlspecialchars($input_data, ENT_QUOTES, 'UTF-8'); ?></textarea>

            <button type="submit">Generate Hash</button>
        </form>

        <?php if (!empty($hash_result)) : ?>
            <div class="result">
                <h3>Hasil Hash SHA-256:</h3>
                <p class="hash-text"><?php echo htmlspecialchars($hash_result, ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
        <?php endif; ?>

        <a class="btn" href="dashboard.php">Kembali ke Dashboard</a>
    </div>
</body>
</html>