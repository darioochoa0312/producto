<?php
session_start();
include('model/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM administradores WHERE mail='$correo' AND password=MD5('$password')";
    $res = $conn->query($sql);


    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $_SESSION['user'] = $row['mail'];
        $_SESSION['rol'] = 'admin';
        header("Location: vistas/panel.php");
        exit();
    }

    $sql2 = "SELECT * FROM usuarios WHERE mail='$correo'";
    $res2 = $conn->query($sql2);

    if ($res2 && $res2->num_rows > 0) {
        $row = $res2->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row['mail'];
            $_SESSION['rol'] = 'usuario';
            header("Location: vistas/panel_usuario.php");
            exit();
        }
    }

    $error = "Correo o contraseña incorrectos";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio de Sesión</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0077b6, #00b4d8);
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        form {
            background: white;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            width: 350px;
            text-align: center;
        }
        h2 {
            color: #0077b6;
            margin-bottom: 20px;
        }
        input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            background-color: #0077b6;
            color: white;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #0096c7;
        }
        .error {
            color: red;
            font-size: 14px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <form method="post">
        <h2>Iniciar Sesión</h2>
        <input type="email" name="correo" placeholder="Correo" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <input type="submit" value="Entrar">
        <?php 
            if (isset($error)) echo "<div class='error'>$error</div>";
         ?>
    </form>
</body>
</html>