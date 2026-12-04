<?php
session_start();
if (!isset($_SESSION["nombre_usuario"])) {
    header("Location: Login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Perfil del trabajador | Sweet Glow</title>
</head>
<body>
    <header>
        <img src="imagenes/logo.png" alt="Logo de Sweet Glow">
        <h1 class="oswald-bold">Perfil del usuario</h1>
        <nav>
            <ul>
                <li><a href="user.php">Perfil</a></li>
                <li><a href="Inventario.php">Inventario</a></li>
                <li><a href="facturacion.php">Facturación</a></li>
                <li><a href="index.php">Salir</a></li>
            </ul>
        </nav>
    </header>
 
    <main>
        <section class="hero">
            <h1>Datos del trabajador</h1>
        </section>
 
        <section id="us">
            <img src="imagenes/usuario.png" alt="Foto de perfil">
            <p>Nombre de usuario: <?= htmlspecialchars($_SESSION["nombre_usuario"]) ?></p>
            <p>Correo electrónico: <?= htmlspecialchars($_SESSION["correo_usuario"]) ?></p>
            <p>Cargo: <?= htmlspecialchars($_SESSION["cargo_usuario"]) ?></p>
        </section>
    </main>
 
    <footer>
        <div class="footerContenido">
            <div class="footerCol">
                <img src="imagenes/logo.png" alt="Logo de Sweet Glow">
                <p>Sweet Glow SAS</p>
            </div>
            <div class="footerCol">
                <h4>Contáctanos</h4>
                <p>Teléfono: +57 123 456 7890</p>
                <p>Email: sweetglow@gmail.com</p>
                <div class="social-icons">
                    <a href="https://www.instagram.com/sweetglow/" target="_blank" rel="noopener" aria-label="Instagram de Sweet Glow"><i class="bi bi-instagram"></i></a>
                </div>
            </div>
            <div class="footerInferior">
                <p>&copy; 2026 Sweet Glow. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>
 
    <script src="app.js"></script>
</body>
</html>