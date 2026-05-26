<?php
require_once "koneksi.php";

function showMessage($title, $message, $link, $linkText) {
    echo '
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>' . htmlspecialchars($title, ENT_QUOTES, "UTF-8") . '</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="container">
            <h2>' . htmlspecialchars($title, ENT_QUOTES, "UTF-8") . '</h2>
            <p>' . htmlspecialchars($message, ENT_QUOTES, "UTF-8") . '</p>
            <a class="btn" href="' . htmlspecialchars($link, ENT_QUOTES, "UTF-8") . '">' . htmlspecialchars($linkText, ENT_QUOTES, "UTF-8") . '</a>
        </div>
    </body>
    </html>
    ';
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === "" || $password === "") {
    showMessage("Register Gagal", "Username dan password wajib diisi.", "register.php", "Kembali");
}

if (strlen($username) > 50) {
    showMessage("Register Gagal", "Input terlalu panjang. Username maksimal 50 karakter.", "register.php", "Kembali");
}

if (strlen($password) > 10) {
    showMessage("Register Gagal", "Input terlalu panjang. Password maksimal 255 karakter.", "register.php", "Kembali");
}

// Hash password dengan salt 
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Cek apakah username sudah terdaftar
$check = $conn->prepare("SELECT id FROM users WHERE username = ?");
$check->bind_param("s", $username);
$check->execute();
$check_result = $check->get_result();

if ($check_result->num_rows > 0) {
    $check->close();
    $conn->close();
    showMessage("Register Gagal", "Username sudah terdaftar.", "register.php", "Kembali");
}

$check->close();

// Simpan user baru menggunakan prepared statement
$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hashed_password);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    showMessage("Register Berhasil", "Akun berhasil dibuat. Silakan login.", "login.php", "Login Sekarang");
} else {
    $stmt->close();
    $conn->close();
    showMessage("Register Gagal", "Terjadi kesalahan saat membuat akun.", "register.php", "Kembali");
}
?>