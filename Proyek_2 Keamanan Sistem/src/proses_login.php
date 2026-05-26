<?php
session_start();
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
    header("Location: login.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === "" || $password === "") {
    showMessage("Login Gagal", "Username dan password wajib diisi.", "login.php", "Kembali");
}

if (strlen($username) > 50) {
    showMessage("Login Gagal", "Input terlalu panjang. Username maksimal 50 karakter.", "login.php", "Kembali");
}

if (strlen($password) > 10) {
    showMessage("Login Gagal", "Input terlalu panjang. Password maksimal 255 karakter.", "login.php", "Kembali");
}

// Ambil data user menggunakan prepared statement
$stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['username'] = $user['username'];

        $stmt->close();
        $conn->close();

        header("Location: dashboard.php");
        exit;
    } else {
        $stmt->close();
        $conn->close();
        showMessage("Login Gagal", "Password salah.", "login.php", "Kembali");
    }
} else {
    $stmt->close();
    $conn->close();
    showMessage("Login Gagal", "Username tidak ditemukan.", "login.php", "Kembali");
}
?>