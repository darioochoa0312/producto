<?php
session_start();
include('../model/db.php');

if (!isset($_SESSION['user']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../index.php");
    exit();
}

$correoAdmin = $_SESSION['user'];
$sqlAdmin = "SELECT id FROM administradores WHERE mail='$correoAdmin'";
$resAdmin = $conn->query($sqlAdmin);

if ($resAdmin && $resAdmin->num_rows > 0) {
    $rowAdmin = $resAdmin->fetch_assoc();
    $id_admin = $rowAdmin['id'];
} else {
    die("Error: No se encontró el administrador actual.");
}

if (isset($_POST['crear'])) {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $cedula = $conn->real_escape_string($_POST['cedula']);
    $mail = $conn->real_escape_string($_POST['mail']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nombre, cedula, mail, password, id_admin)
            VALUES ('$nombre','$cedula','$mail','$password','$id_admin')";
    if (!$conn->query($sql)) {
        echo "<div style='color:red;'>Error al crear usuario: " . $conn->error . "</div>";
    }
}

$sqlUsuarios = "SELECT id, nombre, cedula, mail FROM usuarios WHERE id_admin='$id_admin'";
$result = $conn->query($sqlUsuarios);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrar Usuarios</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <h2>Administrar Usuarios</h2>
        <a href="panel.php">← Volver al Panel</a>

        <h3>Crear Usuario</h3>
        <form method="POST">
            <input type="text" name="nombre" placeholder="Nombre" required><br>
            <input type="text" name="cedula" placeholder="Cédula" required><br>
            <input type="email" name="mail" placeholder="Correo" required><br>
            <input type="password" name="password" placeholder="Contraseña" required><br>
            <button type="submit" name="crear">Crear Usuario</button>
        </form>

        <h3>Usuarios Creados</h3>

        <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Cédula</th>
                <th>Correo</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['nombre']) ?></td>
                <td><?= htmlspecialchars($row['cedula']) ?></td>
                <td><?= htmlspecialchars($row['mail']) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php else: ?>
            <p>No hay usuarios creados todavía.</p>
        <?php endif; ?>
    </div>
</body>
</html>
