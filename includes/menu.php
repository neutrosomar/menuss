<?php

declare(strict_types=1);

/**
 * Definición centralizada de las secciones del menú.
 * Cada clave corresponde al parámetro ?pagina=<clave>.
 */
function obtenerElementosMenu(): array
{
    return [
        'inicio' => [
            'etiqueta' => 'Inicio',
            'titulo' => 'Bienvenido al menú en PHP',
            'descripcion' => 'Ejemplo sencillo de navegación dinámica generada con PHP puro.',
        ],
        'servicios' => [
            'etiqueta' => 'Servicios',
            'titulo' => 'Servicios',
            'descripcion' => 'Lista de servicios de ejemplo para probar la navegación entre secciones.',
        ],
        'proyectos' => [
            'etiqueta' => 'Proyectos',
            'titulo' => 'Proyectos',
            'descripcion' => 'Muestra de proyectos recientes organizados en tarjetas.',
        ],
        'nosotros' => [
            'etiqueta' => 'Nosotros',
            'titulo' => 'Sobre nosotros',
            'descripcion' => 'Información breve sobre el propósito de este proyecto de prueba.',
        ],
        'contacto' => [
            'etiqueta' => 'Contacto',
            'titulo' => 'Contacto',
            'descripcion' => 'Formulario de prueba en PHP con validación básica del lado del servidor.',
        ],
    ];
}

/**
 * Renderiza la barra de navegación principal marcando la sección activa.
 */
function renderizarMenu(array $elementos, string $paginaActual): void
{
    ?>
    <header class="site-header">
        <div class="container nav-container">
            <a class="brand" href="/?pagina=inicio">Menú PHP</a>

            <button
                type="button"
                class="nav-toggle"
                aria-expanded="false"
                aria-controls="menu-principal"
                aria-label="Abrir menú de navegación"
            >
                <span class="nav-toggle-bar"></span>
                <span class="nav-toggle-bar"></span>
                <span class="nav-toggle-bar"></span>
            </button>

            <nav id="menu-principal" class="main-nav" aria-label="Menú principal">
                <ul class="nav-list">
                    <?php foreach ($elementos as $clave => $item): ?>
                        <?php $esActiva = ($clave === $paginaActual); ?>
                        <li class="nav-item">
                            <a
                                href="/?pagina=<?= htmlspecialchars($clave, ENT_QUOTES, 'UTF-8') ?>"
                                class="nav-link<?= $esActiva ? ' is-active' : '' ?>"
                                <?= $esActiva ? 'aria-current="page"' : '' ?>
                            >
                                <?= htmlspecialchars($item['etiqueta'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </div>
    </header>
    <?php
}
