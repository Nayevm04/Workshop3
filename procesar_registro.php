<?php
include("ConexionBaseDatos.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $apellidos = $_POST["apellidos"];
    $provincia = $_POST["provincia"];

    $sql = "INSERT INTO usuarios (nombre, apellidos, provincia_id) VALUES (?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssi", $nombre, $apellidos, $provincia);

    if ($stmt->execute()) {
        // Página de registro exitoso
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Usuario Registrado</title>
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
                    padding: 30px;
                    border-radius: 12px;
                    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
                    text-align: center;
                    width: 400px;
                }
                h2 {
                    color: #4CAF50;
                }
                input[type="text"] {
                    width: 80%;
                    padding: 10px;
                    margin: 15px 0;
                    border: 1px solid #ccc;
                    border-radius: 5px;
                    font-size: 16px;
                    text-align: center;
                }
                .btn {
                    background-color: #4CAF50;
                    color: white;
                    border: none;
                    padding: 10px 20px;
                    margin: 10px;
                    border-radius: 5px;
                    cursor: pointer;
                    font-size: 16px;
                    transition: background-color 0.3s;
                    text-decoration: none;
                    display: inline-block;
                }
                .btn:hover {
                    background-color: #45a049;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <h2>✅ Usuario Registrado Satisfactoriamente</h2>
                <p>Nombre del usuario registrado:</p>
                <input type="text" value="<?php echo htmlspecialchars($nombre); ?>" readonly>
                <div>
                    <a href="registro.php" class="btn">Registrar otro usuario</a>
                    <a href="login.php?username=<?php echo urlencode($nombre); ?>" class="btn">Ir a Login</a>
                </div>
            </div>
        </body>
        </html>
        <?php
    } else {
        echo "Error al registrar: " . $conexion->error;
    }

    $stmt->close();
    $conexion->close();
}
?>
