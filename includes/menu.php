<?php

declare(strict_types=1);

/**
 * Definición centralizada de las secciones del menú.
 * Cada clave corresponde al parámetro ?pagina=<clave>.
 */
function obtenerElementosMenu(): array
{
    return [
        'bisiestos' => [
            'etiqueta' => 'Bisiestos 2000–2100',
            'titulo' => 'Años bisiestos entre 2000 y 2100',
            'descripcion' => 'Listado completo de los años bisiestos en el rango del 2000 al 2100 calculados en PHP.',
        ],
        'tabla' => [
            'etiqueta' => 'Todos (2000–2100)',
            'titulo' => 'Todos los años del 2000 al 2100',
            'descripcion' => 'Vista año por año indicando cuáles son bisiestos y cuáles son comunes.',
        ],
        'verificar' => [
            'etiqueta' => 'Verificar año',
            'titulo' => 'Verificar un año o rango',
            'descripcion' => 'Comprueba en PHP si un año específico es bisiesto o genera otro rango personalizado.',
        ],
        'reglas' => [
            'etiqueta' => 'Reglas',
            'titulo' => '¿Cómo se calcula un año bisiesto?',
            'descripcion' => 'Regla del calendario gregoriano aplicada en PHP para el rango 2000–2100.',
        ],
    ];
}

/**
 * Determina si un año es bisiesto según el calendario gregoriano.
 */
function esAnioBisiesto(int $anio): bool
{
    return ($anio % 4 === 0 && $anio % 100 !== 0) || ($anio % 400 === 0);
}

/**
 * Devuelve todos los años bisiestos dentro del rango [$inicio, $fin].
 *
 * @return int[]
 */
function obtenerAniosBisiestos(int $inicio, int $fin): array
{
    $bisiestos = [];
    for ($anio = $inicio; $anio <= $fin; $anio++) {
        if (esAnioBisiesto($anio)) {
            $bisiestos[] = $anio;
        }
    }

    return $bisiestos;
}

/**
 * Renderiza la barra de navegación principal marcando la sección activa.
 */
function renderizarMenu(array $elementos, string $paginaActual): void
{
    ?>
    <header class="site-header">
        <div class="container nav-container">
            <a class="brand" href="/?pagina=bisiestos">Bisiestos PHP</a>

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
