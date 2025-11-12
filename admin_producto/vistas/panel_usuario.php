<?php
session_start();
include('../model/db.php');

if (!isset($_SESSION['user']) || $_SESSION['rol'] != 'usuario') {
    header("Location: ../index.php");
    exit();
}

$correo = $_SESSION['user'];
$res = $conn->query("SELECT nombre FROM usuarios WHERE mail='$correo' LIMIT 1");
$nombreUsuario = ($res && $res->num_rows > 0) ? $res->fetch_assoc()['nombre'] : 'Usuario';
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Usuario</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0077b6, #00b4d8);
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        h2 {
            margin-bottom: 30px;
            font-size: 28px;
        }
        a {
            display: block;
            text-decoration: none;
            background: white;
            color: #0077b6;
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: bold;
            margin: 10px;
            width: 200px;
            text-align: center;
            transition: 0.3s;
        }
        a:hover {
            background: #90e0ef;
        }
        
    </style>
</head>
<body>
    <h2>Bienvenido, <?php echo htmlspecialchars($nombreUsuario); ?></h2>
    <a href="productos.php">Ver Productos</a>
    <a href="../logout.php">Cerrar Sesión</a>
</body>
</html>