<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/menu.php';

$menuItems = obtenerElementosMenu();
$paginaSolicitada = isset($_GET['pagina']) && is_string($_GET['pagina'])
    ? trim($_GET['pagina'])
    : 'inicio';

$esPaginaValida = array_key_exists($paginaSolicitada, $menuItems);
$paginaActual = $esPaginaValida ? $paginaSolicitada : '';

if (!$esPaginaValida) {
    http_response_code(404);
}

$tituloDocumento = $esPaginaValida
    ? $menuItems[$paginaActual]['etiqueta'] . ' — Menú PHP'
    : 'Sección no encontrada — Menú PHP';

$mensajeContacto = '';
$errorContacto = '';
$nombreValor = '';
$correoValor = '';
$comentarioValor = '';

if ($paginaActual === 'contacto' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreValor = trim((string) ($_POST['nombre'] ?? ''));
    $correoValor = trim((string) ($_POST['correo'] ?? ''));
    $comentarioValor = trim((string) ($_POST['comentario'] ?? ''));

    if ($nombreValor === '' || $correoValor === '' || $comentarioValor === '') {
        $errorContacto = 'Completa todos los campos antes de enviar el mensaje.';
    } elseif (!filter_var($correoValor, FILTER_VALIDATE_EMAIL)) {
        $errorContacto = 'Ingresa un correo electrónico válido.';
    } else {
        $mensajeContacto = 'Mensaje de prueba recibido correctamente para ' . $nombreValor . '.';
        $nombreValor = '';
        $correoValor = '';
        $comentarioValor = '';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tituloDocumento, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/styles.css">
</head>
<body>
    <?php renderizarMenu($menuItems, $paginaActual); ?>

    <main class="container main-content">
        <?php if (!$esPaginaValida): ?>
            <section class="card">
                <span class="badge badge-error">Error 404</span>
                <h1>Sección no encontrada</h1>
                <p class="lead">
                    La sección solicitada (<code><?= htmlspecialchars($paginaSolicitada, ENT_QUOTES, 'UTF-8') ?></code>)
                    no existe en el menú.
                </p>
                <a class="button" href="/?pagina=inicio">Volver al inicio</a>
            </section>
        <?php else: ?>
            <?php $seccion = $menuItems[$paginaActual]; ?>
            <section class="hero card">
                <span class="badge">Sección activa: <?= htmlspecialchars($seccion['etiqueta'], ENT_QUOTES, 'UTF-8') ?></span>
                <h1><?= htmlspecialchars($seccion['titulo'], ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="lead"><?= htmlspecialchars($seccion['descripcion'], ENT_QUOTES, 'UTF-8') ?></p>
            </section>

            <?php if ($paginaActual === 'inicio'): ?>
                <section class="grid">
                    <article class="card">
                        <h2>Menú dinámico en PHP</h2>
                        <p>
                            Todas las opciones se definen en un único arreglo dentro de
                            <code>includes/menu.php</code> y el enlace activo se marca automáticamente.
                        </p>
                    </article>
                    <article class="card">
                        <h2>Navegación segura</h2>
                        <p>
                            El parámetro <code>?pagina</code> se valida contra una lista permitida y
                            todas las salidas se escapan con <code>htmlspecialchars</code>.
                        </p>
                    </article>
                    <article class="card">
                        <h2>Diseño adaptable</h2>
                        <p>
                            En escritorio muestra la barra horizontal y en móviles incluye un botón
                            desplegable para abrir y cerrar el menú.
                        </p>
                    </article>
                </section>
            <?php elseif ($paginaActual === 'servicios'): ?>
                <section class="grid">
                    <article class="card">
                        <h2>Desarrollo Web</h2>
                        <p>Sitios rápidos y claros construidos con PHP, HTML semántico y CSS moderno.</p>
                    </article>
                    <article class="card">
                        <h2>Integración de APIs</h2>
                        <p>Conexión con servicios externos, formularios y paneles administrativos.</p>
                    </article>
                    <article class="card">
                        <h2>Mantenimiento</h2>
                        <p>Actualizaciones, corrección de errores y mejoras de rendimiento.</p>
                    </article>
                </section>
            <?php elseif ($paginaActual === 'proyectos'): ?>
                <section class="grid">
                    <article class="card">
                        <h2>Blog Personal</h2>
                        <p>Publicación de artículos y notas técnicas con plantilla ligera en PHP.</p>
                    </article>
                    <article class="card">
                        <h2>Catálogo Simple</h2>
                        <p>Listado de productos con filtros por categoría y detalle individual.</p>
                    </article>
                    <article class="card">
                        <h2>Panel de Tareas</h2>
                        <p>Organizador de actividades diarias con vistas separadas por estado.</p>
                    </article>
                </section>
            <?php elseif ($paginaActual === 'nosotros'): ?>
                <section class="card">
                    <h2>Estructura del proyecto</h2>
                    <p>
                        Este proyecto está pensado como punto de partida mínimo para probar un menú
                        en PHP sin frameworks ni dependencias externas.
                    </p>
                    <ul class="simple-list">
                        <li><code>index.php</code>: controla la ruta activa y muestra el contenido de cada sección.</li>
                        <li><code>includes/menu.php</code>: define las opciones del menú y renderiza la barra de navegación.</li>
                        <li><code>assets/styles.css</code>: estilos responsivos para escritorio y móvil.</li>
                    </ul>
                </section>
            <?php elseif ($paginaActual === 'contacto'): ?>
                <section class="card form-card">
                    <h2>Envía un mensaje de prueba</h2>

                    <?php if ($errorContacto !== ''): ?>
                        <div class="alert alert-error" role="alert">
                            <?= htmlspecialchars($errorContacto, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($mensajeContacto !== ''): ?>
                        <div class="alert alert-success" role="status">
                            <?= htmlspecialchars($mensajeContacto, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="/?pagina=contacto" class="contact-form" novalidate>
                        <div class="field">
                            <label for="nombre">Nombre</label>
                            <input
                                id="nombre"
                                name="nombre"
                                type="text"
                                required
                                value="<?= htmlspecialchars($nombreValor, ENT_QUOTES, 'UTF-8') ?>"
                                placeholder="Tu nombre"
                            >
                        </div>

                        <div class="field">
                            <label for="correo">Correo electrónico</label>
                            <input
                                id="correo"
                                name="correo"
                                type="email"
                                required
                                value="<?= htmlspecialchars($correoValor, ENT_QUOTES, 'UTF-8') ?>"
                                placeholder="correo@ejemplo.com"
                            >
                        </div>

                        <div class="field">
                            <label for="comentario">Mensaje</label>
                            <textarea
                                id="comentario"
                                name="comentario"
                                rows="4"
                                required
                                placeholder="Escribe un mensaje de prueba..."
                            ><?= htmlspecialchars($comentarioValor, ENT_QUOTES, 'UTF-8') ?></textarea>
                        </div>

                        <button type="submit" class="button">Enviar mensaje</button>
                    </form>
                </section>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>Menú simple en PHP &middot; <?= date('Y') ?></p>
        </div>
    </footer>

    <script>
        (function () {
            var toggle = document.querySelector('.nav-toggle');
            var nav = document.getElementById('menu-principal');
            if (!toggle || !nav) return;

            toggle.addEventListener('click', function () {
                var expanded = toggle.getAttribute('aria-expanded') === 'true';
                toggle.setAttribute('aria-expanded', String(!expanded));
                nav.classList.toggle('is-open', !expanded);
            });
        })();
    </script>
</body>
</html>
