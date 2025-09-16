<?php
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bienvenido FUVG</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body {
        background-color: #ffffff;
        font-family: 'Segoe UI', sans-serif;
    }
    .card-welcome {
        background-color: #003366; /* Azul sólido FUVG */
        color: #ffffff;
        border-radius: 20px;
        padding: 2.5rem;
        max-width: 500px;
        margin: 6rem auto;
        box-shadow: 0 12px 25px rgba(0,0,0,0.35);
        text-align: center;
        transform: scale(0.9);
        opacity: 0;
        animation: popIn 0.8s forwards;
    }
    @keyframes popIn {
        to { transform: scale(1); opacity: 1; }
    }
    .btn-logout {
        background-color: #78BE20; /* Verde sólido FUVG */
        border-color: #78BE20;
        color: #fff;
        transition: all 0.3s ease;
    }
    .btn-logout:hover {
        background-color: #5fa415;
        border-color: #5fa415;
        transform: scale(1.05);
    }
    .logo {
        width: 100px;
        margin-bottom: 20px;
    }
</style>
</head>
<body>

<div class="card card-welcome">
    <img src="fuvg_logo.png" alt="FUVG Logo" class="logo">
    <h2>🎓 Bienvenido <?php echo $_SESSION['nombre']; ?>!</h2>
    <p class="mb-4">Has ingresado correctamente a la página privada de la FUVG.</p>
    <a href="logout.php" class="btn btn-logout"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
