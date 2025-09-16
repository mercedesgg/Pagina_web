<?php
session_start();
if (isset($_SESSION['nombre'])) {
    header("Location: bienvenida.php");
    exit();
}
$error = '';
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login FUVG</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body {
        background-color: #003366; /* Azul sólido FUVG */
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Segoe UI', sans-serif;
    }
    .card-login {
        background-color: #ffffff;
        border-radius: 20px;
        padding: 2.5rem;
        width: 100%;
        max-width: 420px;
        box-shadow: 0 12px 25px rgba(0,0,0,0.35);
        transform: translateY(-50px);
        opacity: 0;
        animation: fadeIn 1s forwards;
        text-align: center;
    }
    @keyframes fadeIn {
        to { transform: translateY(0); opacity: 1; }
    }
    .btn-login {
        background-color: #78BE20; /* Verde sólido FUVG */
        border-color: #78BE20;
        transition: all 0.3s ease;
    }
    .btn-login:hover {
        background-color: #5fa415;
        border-color: #5fa415;
        transform: scale(1.05);
    }
    .logo {
        width: 120px;
        margin-bottom: 20px;
    }
    h3 {
        color: #003366;
        margin-bottom: 20px;
    }
    .alert-fuvg {
        background-color: #f8d7da;
        color: #842029;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: shake 0.3s;
        margin-bottom: 15px;
    }
    @keyframes shake {
        0% { transform: translateX(-5px); }
        50% { transform: translateX(5px); }
        100% { transform: translateX(0); }
    }
</style>
</head>
<body>

<div class="card card-login">
    <!-- Logo de la FUVG -->
    <img src="fuvg_logo.png" alt="FUVG Logo" class="logo">

    <h3><i class="bi bi-unlock-fill"></i> Iniciar Sesión FUVG</h3>

    <?php if ($error): ?>
        <div class="alert-fuvg">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" placeholder="Ingrese su nombre" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Código</label>
            <input type="password" name="codigo" class="form-control" placeholder="Ingrese su código" required>
        </div>
        <button type="submit" class="btn btn-login w-100"><i class="bi bi-box-arrow-in-right"></i> Ingresar</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
