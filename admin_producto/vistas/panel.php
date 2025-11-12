<?php
session_start();
include('../model/db.php');

if (!isset($_SESSION['user']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$correo = $_SESSION['user'];
$res = $conn->query("SELECT nick FROM administradores WHERE mail='$correo' LIMIT 1");
$nombreAdmin = ($res && $res->num_rows > 0) ? $res->fetch_assoc()['nick'] : 'Administrador';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administrador</title>
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #03045e, #0077b6);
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
    <h2>Bienvenido, <span><?php echo htmlspecialchars($nombreAdmin); ?></span></h2>
    <a href="admin_crud.php">Administrar Usuarios</a>
    <a href="../logout.php">Cerrar Sesión</a>
</body>
</html>