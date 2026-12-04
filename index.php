<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Inicio | Sweet Glow</title>
</head>
<body>
    <!-- PANTALLA DE PRESENTACION -->
    <div class="presentacion">
        <div class="nombre-animado">
            <div class="palabra">
                <span class="letra">S</span>
                <span class="letra">W</span>
                <span class="letra">E</span>
                <span class="letra">E</span>
                <span class="letra">T</span>
            </div>
            <div class="palabra">
                <span class="letra">G</span>
                <span class="letra">L</span>
                <span class="letra">O</span>
                <span class="letra">W</span>
            </div>
        </div>
        <img src="imagenes/logo.png" alt="Logo de Sweet Glow" class="logo-entrada">
    </div>

    <header>
        <img src="imagenes/logo.png" alt="Logo de Sweet Glow">
        <h1 class="oswald-bold">Sweet Glow</h1>
        <nav>
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="Nosotros.php">Sobre nosotros</a></li>
                <li><a href="Form.php">Regístrate</a></li>
                <li><a href="Login.php">Ingresar</a></li>
                <li><a href="contacto.php">Contáctanos</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <!-- PRODUCTOS -->
        <section class="seccion-productos" id="inicio">
            <h2 class="h2">Productos destacados</h2>

            <div class="productos">
                <div class="producto">
                    <img src="imagenes/estilo_1.png" alt="Pulsera">
                    <h3>Estilo 1</h3>
                    <p>Pulsera femenina con delicados dijes como una estrella, una flor rosada, un candado brillante y una pequeña llave.</p>
                </div>

                <div class="producto">
                    <img src="imagenes/estilo_2.png" alt="Accesorio para el cabello">
                    <h3>Estilo 2</h3>
                    <p>Caimán para el cabello con diseño de flor y acabado tipo nácar que aporta un brillo suave y elegante.</p>
                </div>

                <div class="producto">
                    <img src="imagenes/estilo_3.png" alt="Collar de fresa">
                    <h3>Estilo 3</h3>
                    <p>Delicado collar dorado con un encantador colgante en forma de fresa roja.</p>
                </div>
            </div>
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