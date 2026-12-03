<?php

declare(strict_types=1);

const MAX_FACTORIAL = 1000;

/**
 * Definición centralizada de las secciones del menú.
 * Cada clave corresponde al parámetro ?pagina=<clave>.
 */
function obtenerElementosMenu(): array
{
    return [
        'calcular' => [
            'etiqueta' => 'Calcular factorial',
            'titulo' => 'Calculadora de factorial en PHP',
            'descripcion' => 'Ingresa un número entero para calcular su factorial (n!) con precisión exacta.',
        ],
        'tabla' => [
            'etiqueta' => 'Tabla 0! – 20!',
            'titulo' => 'Tabla de factoriales (0! a 20!)',
            'descripcion' => 'Referencia rápida con los valores exactos desde 0! hasta 20!.',
        ],
        'definicion' => [
            'etiqueta' => '¿Qué es n!?',
            'titulo' => '¿Qué es el factorial de un número?',
            'descripcion' => 'Definición matemática, casos especiales y fórmula utilizada en PHP.',
        ],
    ];
}

/**
 * Multiplica un entero decimal representado como cadena por un entero positivo.
 * Permite calcular factoriales grandes sin depender de extensiones externas.
 */
function multiplicarDecimal(string $numero, int $factor): string
{
    if ($factor === 0 || $numero === '0') {
        return '0';
    }

    $resultado = '';
    $acarreo = 0;

    for ($i = strlen($numero) - 1; $i >= 0; $i--) {
        $producto = ((int) $numero[$i]) * $factor + $acarreo;
        $resultado = (string) ($producto % 10) . $resultado;
        $acarreo = intdiv($producto, 10);
    }

    if ($acarreo > 0) {
        $resultado = (string) $acarreo . $resultado;
    }

    return $resultado;
}

/**
 * Calcula el factorial exacto de un entero no negativo (0 <= $n <= MAX_FACTORIAL).
 */
function calcularFactorial(int $n): string
{
    $resultado = '1';
    for ($i = 2; $i <= $n; $i++) {
        $resultado = multiplicarDecimal($resultado, $i);
    }

    return $resultado;
}

/**
 * Genera el desarrollo paso a paso (p. ej. "5 × 4 × 3 × 2 × 1") para valores pequeños.
 */
function obtenerDesarrolloFactorial(int $n): string
{
    if ($n === 0 || $n === 1) {
        return '1';
    }

    $factores = [];
    for ($i = $n; $i >= 1; $i--) {
        $factores[] = (string) $i;
    }

    return implode(' × ', $factores);
}

/**
 * Formatea un entero grande en bloques de miles separados por espacios finos para lectura cómoda.
 */
function formatearEnteroGrande(string $valor): string
{
    $invertido = strrev($valor);
    $bloques = str_split($invertido, 3);
    return strrev(implode(' ', $bloques));
}

/**
 * Renderiza la barra de navegación principal marcando la sección activa.
 */
function renderizarMenu(array $elementos, string $paginaActual): void
{
    ?>
    <header class="site-header">
        <div class="container nav-container">
            <a class="brand" href="/?pagina=calcular">Factorial PHP</a>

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
