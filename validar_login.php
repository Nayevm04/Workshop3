<?php
include("ConexionBaseDatos.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["username"];

    $sql = "SELECT * FROM usuarios WHERE nombre = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $nombre);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Bienvenido</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    background-color: #f0f2f5;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                }
                .container {
                    background-color: #fff;
                    padding: 30px 50px;
                    border-radius: 12px;
                    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
                    text-align: center;
                    width: 400px;
                }
                h2 {
                    color: #4CAF50;
                    font-size: 28px;
                }
                p {
                    font-size: 18px;
                    margin-top: 15px;
                }
                .btn {
                    background-color: #4CAF50;
                    color: white;
                    border: none;
                    padding: 10px 20px;
                    margin-top: 20px;
                    border-radius: 5px;
                    cursor: pointer;
                    font-size: 16px;
                    text-decoration: none;
                    transition: background-color 0.3s;
                    display: inline-block;
                }
                .btn:hover {
                    background-color: #45a049;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <h2>✅ Bienvenido, <?php echo htmlspecialchars($usuario['nombre']); ?>!</h2>
                <p>Has iniciado sesión correctamente.</p>
                <a href="login.php" class="btn">Cerrar Sesión</a>
            </div>
        </body>
        </html>
        <?php
    } else {
        echo "<h3>❌ Usuario no encontrado.</h3>";
        echo "<a href='login.php'>Volver al login</a>";
    }

    $stmt->close();
    $conexion->close();
}
?>
