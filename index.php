<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/menu.php';

$menuItems = obtenerElementosMenu();
$paginaSolicitada = isset($_GET['pagina']) && is_string($_GET['pagina'])
    ? trim($_GET['pagina'])
    : 'calcular';

$esPaginaValida = array_key_exists($paginaSolicitada, $menuItems);
$paginaActual = $esPaginaValida ? $paginaSolicitada : '';

if (!$esPaginaValida) {
    http_response_code(404);
}

$tituloDocumento = $esPaginaValida
    ? $menuItems[$paginaActual]['etiqueta'] . ' — Factorial PHP'
    : 'Sección no encontrada — Factorial PHP';

$numeroIngresado = '5';
$resultadoFactorial = null;
$errorCalculo = '';

if ($paginaActual === 'calcular') {
    if (isset($_GET['numero']) && is_string($_GET['numero'])) {
        $numeroIngresado = trim($_GET['numero']);
    }

    if ($numeroIngresado === '' || !preg_match('/^\d+$/', $numeroIngresado)) {
        $errorCalculo = 'Ingresa un número entero no negativo entre 0 y ' . MAX_FACTORIAL . '.';
    } else {
        $n = (int) $numeroIngresado;
        if ($n < 0 || $n > MAX_FACTORIAL) {
            $errorCalculo = 'El número debe estar entre 0 y ' . MAX_FACTORIAL . '.';
        } else {
            $valorExacto = calcularFactorial($n);
            $resultadoFactorial = [
                'n' => $n,
                'valor' => $valorExacto,
                'valorFormateado' => formatearEnteroGrande($valorExacto),
                'digitos' => strlen($valorExacto),
                'desarrollo' => $n <= 20 ? obtenerDesarrolloFactorial($n) : null,
            ];
        }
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
                <a class="button" href="/?pagina=calcular">Ir a la calculadora</a>
            </section>
        <?php else: ?>
            <?php $seccion = $menuItems[$paginaActual]; ?>
            <section class="hero card">
                <span class="badge">Cálculo en PHP</span>
                <h1><?= htmlspecialchars($seccion['titulo'], ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="lead"><?= htmlspecialchars($seccion['descripcion'], ENT_QUOTES, 'UTF-8') ?></p>
            </section>

            <?php if ($paginaActual === 'calcular'): ?>
                <section class="card form-card">
                    <h2>Calcular n!</h2>
                    <form method="get" action="/" class="contact-form">
                        <input type="hidden" name="pagina" value="calcular">
                        <div class="field">
                            <label for="numero">Número entero (0 a <?= MAX_FACTORIAL ?>)</label>
                            <input
                                id="numero"
                                name="numero"
                                type="number"
                                min="0"
                                max="<?= MAX_FACTORIAL ?>"
                                step="1"
                                required
                                value="<?= htmlspecialchars($numeroIngresado, ENT_QUOTES, 'UTF-8') ?>"
                                placeholder="5"
                            >
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="button">Calcular factorial</button>
                            <div class="quick-links" aria-label="Ejemplos rápidos">
                                <span class="quick-label">Ejemplos:</span>
                                <?php foreach ([0, 5, 10, 20, 50] as $ejemplo): ?>
                                    <a class="chip-link" href="/?pagina=calcular&amp;numero=<?= $ejemplo ?>">
                                        <?= $ejemplo ?>!
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </form>

                    <?php if ($errorCalculo !== ''): ?>
                        <div class="alert alert-error" role="alert">
                            <?= htmlspecialchars($errorCalculo, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($resultadoFactorial !== null): ?>
                        <div class="result-box" role="status" aria-live="polite">
                            <div class="result-header">
                                <span class="result-title"><?= $resultadoFactorial['n'] ?>! =</span>
                                <span class="badge">
                                    <?= $resultadoFactorial['digitos'] ?>
                                    <?= $resultadoFactorial['digitos'] === 1 ? 'dígito' : 'dígitos' ?>
                                </span>
                            </div>

                            <p class="result-number">
                                <?= htmlspecialchars($resultadoFactorial['valorFormateado'], ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <?php if ($resultadoFactorial['desarrollo'] !== null): ?>
                                <p class="result-steps">
                                    Desarrollo:
                                    <code><?= $resultadoFactorial['n'] ?>! = <?= htmlspecialchars($resultadoFactorial['desarrollo'], ENT_QUOTES, 'UTF-8') ?></code>
                                </p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </section>
            <?php elseif ($paginaActual === 'tabla'): ?>
                <section class="card">
                    <h2>Factoriales del 0 al 20</h2>
                    <p class="section-note">
                        Valores exactos calculados en PHP. Haz clic en cualquier número para verlo en la calculadora.
                    </p>
                    <div class="table-wrap">
                        <table class="year-table">
                            <thead>
                                <tr>
                                    <th>n</th>
                                    <th>n!</th>
                                    <th>Dígitos</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i = 0; $i <= 20; $i++): ?>
                                    <?php $val = calcularFactorial($i); ?>
                                    <tr>
                                        <td>
                                            <a class="table-link" href="/?pagina=calcular&amp;numero=<?= $i ?>">
                                                <strong><?= $i ?>!</strong>
                                            </a>
                                        </td>
                                        <td class="mono-cell"><?= htmlspecialchars(formatearEnteroGrande($val), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= strlen($val) ?></td>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            <?php elseif ($paginaActual === 'definicion'): ?>
                <section class="grid">
                    <article class="card">
                        <h2>Definición</h2>
                        <p>
                            El factorial de un número entero positivo <code>n</code> (escrito <code>n!</code>)
                            es el producto de todos los enteros positivos desde <code>1</code> hasta <code>n</code>.
                        </p>
                    </article>
                    <article class="card">
                        <h2>Caso especial 0!</h2>
                        <p>
                            Por convención matemática, <code>0! = 1</code>, ya que representa el producto vacío
                            y mantiene válidas fórmulas de combinatoria y permutaciones.
                        </p>
                    </article>
                    <article class="card">
                        <h2>Precisión exacta en PHP</h2>
                        <p>
                            A partir de <code>21!</code> se supera el límite de enteros de 64 bits, por lo que esta app
                            usa multiplicación decimal en PHP puro para calcular resultados exactos hasta <code><?= MAX_FACTORIAL ?>!</code>.
                        </p>
                    </article>
                </section>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>Calculadora de factorial en PHP &middot; <?= date('Y') ?></p>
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
