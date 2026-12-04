<?php
session_start();
 
// Mismos trabajadores que hay en app.js (sin base de datos todavía)
$trabajadores = [
    "gabriela.royero@sweetglow.com" => ["nombre" => "Gabriela Royero", "cargo" => "Gerente"],
    "erick.cuervo@sweetglow.com"    => ["nombre" => "Erick Cuervo", "cargo" => "Responsable de caja menor"],
    "sthepany.arias@sweetglow.com"  => ["nombre" => "Sthepany Arias", "cargo" => "Administrador"],
    "danna.perez@sweetglow.com"     => ["nombre" => "Danna Pérez", "cargo" => "Secretaria"],
    "luis.martinez@sweetglow.com"   => ["nombre" => "Luis Martínez", "cargo" => "Subgerente"],
];
 
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = strtolower(trim($_POST["email"] ?? ""));
    if (isset($trabajadores[$correo])) {
        session_regenerate_id(true);
        $_SESSION["nombre_usuario"] = $trabajadores[$correo]["nombre"];
        $_SESSION["correo_usuario"] = $correo;
        $_SESSION["cargo_usuario"]  = $trabajadores[$correo]["cargo"];
        header("Location: user.php");
        exit();
    }
    $error = "Correo no registrado.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Form.css">
    <title>Inicio de sesión | Sweet Glow</title>
</head>
<body>
    <a class="volver" href="index.php">← Volver al inicio</a>
    <img class="logo-form" src="imagenes/logo.png" alt="Logo de Sweet Glow">
 
    <form id="loginForm" method="POST">
        <fieldset>
            <legend>Inicio de sesión</legend>
            <div>
                <label for="email">Correo electrónico:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div>
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>
        </fieldset>
        <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <button type="submit">Iniciar sesión</button>
        <a class="enlace-form" href="Form.php"><p>¿No tienes cuenta? Regístrate aquí.</p></a>
    </form>
 
    <script src="app.js"></script>
</body>
</html>