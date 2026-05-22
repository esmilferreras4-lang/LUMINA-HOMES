<?php
session_start();
$login_error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Lógica Mock de Autenticación
    if ($email === 'admin@luminahomes.com' && $password === 'admin123') {
        $_SESSION['loggedin'] = true;
        $_SESSION['email'] = $email;
        header("Location: dashboard.php");
        exit;
    } else {
        $login_error = 'Credenciales inválidas. Intente de nuevo.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Lumina Homes</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --vanilla: #F1EADA;
            --sand: #CEC1A8;
            --mahogany: #584738;
            --font-serif: 'Playfair Display', serif;
            --font-sans: 'Inter', sans-serif;
            --transition: all 0.3s ease-in-out;
        }
        body {
            margin: 0;
            font-family: var(--font-sans);
            background-color: var(--vanilla);
            color: var(--mahogany);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .login-container {
            background: #fff;
            padding: 50px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(88, 71, 56, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .logo {
            font-family: var(--font-serif);
            font-size: 24px;
            letter-spacing: 2px;
            margin-bottom: 30px;
            display: inline-block;
            text-decoration: none;
            color: var(--mahogany);
        }
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--sand);
            border-radius: 8px;
            font-family: var(--font-sans);
            box-sizing: border-box;
        }
        .btn-submit {
            background: var(--mahogany);
            color: var(--vanilla);
            border: none;
            padding: 15px;
            width: 100%;
            border-radius: 30px;
            cursor: pointer;
            font-family: var(--font-sans);
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: var(--transition);
            margin-top: 10px;
        }
        .btn-submit:hover {
            opacity: 0.9;
        }
        .error {
            color: red;
            font-size: 14px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <a href="index.php" class="logo">LUMINA HOMES</a>
        <h2 style="font-family: var(--font-serif); margin-bottom: 30px;">Acceso a Portal</h2>
        
        <?php if ($login_error): ?>
            <div class="error"><?php echo htmlspecialchars($login_error); ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label>Correo Electrónico (mock: admin@luminahomes.com)</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Contraseña (mock: admin123)</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn-submit">Iniciar Sesión</button>
        </form>
        <p style="margin-top: 20px; font-size: 14px;"><a href="index.php" style="color: var(--mahogany);">Volver al sitio</a></p>
    </div>
</body>
</html>
