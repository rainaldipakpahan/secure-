<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Secure Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Register</h2>

        <form action="proses_register.php" method="POST">
            <label>Username</label>
            <input 
                type="text" 
                name="username" 
                placeholder="Masukkan username"
                maxlength="50"
                required
            >

            <label>Password</label>
            <div class="password-box">
                <input 
                    type="password" 
                    name="password" 
                    id="registerPassword"
                    placeholder="Masukkan password"
                    maxlength="255"
                    required
                >
                <span class="eye-icon" onclick="togglePassword('registerPassword', this)">👁️</span>
            </div>

            <button type="submit">Register</button>
        </form>

        <p>Sudah punya akun?</p>
        <a class="btn" href="login.php">Login</a>
    </div>

    <script>
        function togglePassword(inputId, icon) {
            const passwordInput = document.getElementById(inputId);

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                icon.textContent = "🙈";
            } else {
                passwordInput.type = "password";
                icon.textContent = "👁️";
            }
        }
    </script>
</body>
</html>