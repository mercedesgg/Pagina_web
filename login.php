<?php
session_start();
include("conexion.php");

$nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
$codigo = mysqli_real_escape_string($conexion, $_POST['codigo']);

$query = "SELECT * FROM usuarios WHERE nombre='$nombre' AND codigo='$codigo' LIMIT 1";
$resultado = mysqli_query($conexion, $query);

if ($resultado && mysqli_num_rows($resultado) > 0) {
    $fila = mysqli_fetch_assoc($resultado);
    if ($fila['autorizacion'] == 1) {
        $_SESSION['nombre'] = $fila['nombre'];
        header("Location: bienvenida.php");
        exit();
    } else {
        $_SESSION['error'] = "Usuario encontrado pero NO autorizado.";
        header("Location: index.php");
        exit();
    }
} else {
    $_SESSION['error'] = "Nombre o código incorrecto.";
    header("Location: index.php");
    exit();
}
?>




