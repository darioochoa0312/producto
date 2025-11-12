<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['rol'] != 'usuario') {
    header("Location: ../index.php");
    exit();
}

include '../model/db.php';

if (empty($_SESSION['id'])) {
    $mail = $conn->real_escape_string($_SESSION['user']);
    $r = $conn->query("SELECT id FROM usuarios WHERE mail = '$mail' LIMIT 1");
    if ($r && $r->num_rows === 1) {
        $d = $r->fetch_assoc();
        $_SESSION['id'] = $d['id'];
    } 
    else {
        session_unset();
        session_destroy();
        header("Location: ../index.php");
        exit();
    }
}

$mensaje = "";
$usuario_id = $_SESSION['id']; 


if (isset($_POST['crear'])) {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $serial = $conn->real_escape_string($_POST['serial']);

    $sql = "INSERT INTO productos (nombre, serial, usuario_id) VALUES ('$nombre', '$serial', $usuario_id)";
    if ($conn->query($sql)) {
        $mensaje = "Producto creado correctamente.";
    } 
    
    else {
        $mensaje = "Error al crear producto: " . $conn->error;
    }
}

if (isset($_GET['eliminar'])) {
    $id_el = (int) $_GET['eliminar'];
    $conn->query("DELETE FROM productos WHERE id=$id_el AND usuario_id=$usuario_id");
    header("Location: productos.php");
    exit();
}

$list = $conn->query("SELECT id, nombre, serial FROM productos WHERE usuario_id = $usuario_id ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Mis Productos</title>
    <link rel="stylesheet" href="../style.css">
    <style>

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0077b6, #00b4d8);
            margin: 0;
            padding: 0;
            color: #333;
            text-align: center;
        }
        .container {
            background: #fff;
            max-width: 800px;
            margin: 50px auto;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 6px 24px rgba(0,0,0,0.15);
        }

        h2 { 
            color: #0077b6;
             margin-bottom: 10px; 
            }
        a.btn {
            display:inline-block;
            background:#0077b6;
            color:#fff;
            padding:8px 14px;
            border-radius:8px;
            text-decoration:none;
            margin:8px;
        }
        form input, form button {
            width:80%;
            padding:10px;
            margin:8px 0;
            border-radius:8px;
            border:1px solid #d0e9fb;
        }
        form button {
            background:#0077b6;
            color:#fff;
            border:none;
            cursor:pointer;
        }
        table {
            width:92%;
            margin:18px auto;
            border-collapse:collapse;
        }
        th, td {
            padding:10px;
            border:1px solid #e6f4ff;
            text-align:center;
        }
        th { background:#0077b6; color:#fff; }
        tr:nth-child(even) { background:#f7fbff; }
        .msg { color: green; margin-top:10px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Mis Productos</h2>
        <a class="btn" href="panel_usuario.php">← Volver</a>
        <a class="btn" href="../logout.php">Cerrar sesión</a>

        <?php if ($mensaje): ?><p class="msg"><?php echo htmlspecialchars($mensaje); ?></p><?php endif; ?>

        <h3>Crear Producto</h3>
        <form method="post">
            <input type="text" name="nombre" placeholder="Nombre del producto" required><br>
            <input type="text" name="serial" placeholder="Serial" required><br>
            <button type="submit" name="crear">Crear Producto</button>
        </form>

        <h3>Productos creados por ti</h3>
        <table>
            <tr><th>ID</th><th>Nombre</th><th>Serial</th><th>Acción</th></tr>
            <?php 
                if ($list && $list->num_rows > 0): 
            ?>
                <?php 
                    while ($p = $list->fetch_assoc()): 
                ?>
                <tr>
                    <td>
                        <?php 
                            echo $p['id']; 
                        ?>
                    </td>
                    <td>
                        <?php 
                            echo htmlspecialchars($p['nombre']); 
                        ?>
                    </td>
                    <td>
                        <?php 
                            echo htmlspecialchars($p['serial']); 
                        ?>
                    </td>
                    <td>
                        <a href="?eliminar=<?php echo $p['id']; ?>" onclick="return confirm('Eliminar producto?')">Eliminar</a>
                    </td>
                </tr>
                <?php 
                endwhile; 
                ?>
            <?php 
        else: 
        ?>
                <tr><td colspan="4">No tienes productos aún.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>  