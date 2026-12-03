<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/menu.php';

const ANIO_INICIO = 2000;
const ANIO_FIN = 2100;

$menuItems = obtenerElementosMenu();
$paginaSolicitada = isset($_GET['pagina']) && is_string($_GET['pagina'])
    ? trim($_GET['pagina'])
    : 'bisiestos';

$esPaginaValida = array_key_exists($paginaSolicitada, $menuItems);
$paginaActual = $esPaginaValida ? $paginaSolicitada : '';

if (!$esPaginaValida) {
    http_response_code(404);
}

$tituloDocumento = $esPaginaValida
    ? $menuItems[$paginaActual]['etiqueta'] . ' — Bisiestos PHP'
    : 'Sección no encontrada — Bisiestos PHP';

$aniosBisiestos = obtenerAniosBisiestos(ANIO_INICIO, ANIO_FIN);
$totalAnios = ANIO_FIN - ANIO_INICIO + 1;
$totalBisiestos = count($aniosBisiestos);
$totalComunes = $totalAnios - $totalBisiestos;

$anioConsultadoRaw = '';
$resultadoVerificacion = null;
$errorVerificacion = '';

if ($paginaActual === 'verificar' && isset($_GET['anio']) && is_string($_GET['anio'])) {
    $anioConsultadoRaw = trim($_GET['anio']);
    if ($anioConsultadoRaw === '' || !preg_match('/^\d{1,4}$/', $anioConsultadoRaw)) {
        $errorVerificacion = 'Ingresa un año válido entre 1 y 9999.';
    } else {
        $anioNumero = (int) $anioConsultadoRaw;
        if ($anioNumero < 1 || $anioNumero > 9999) {
            $errorVerificacion = 'Ingresa un año válido entre 1 y 9999.';
        } else {
            $esBisiesto = esAnioBisiesto($anioNumero);
            if ($anioNumero % 400 === 0) {
                $motivo = 'Es divisible entre 400.';
            } elseif ($anioNumero % 100 === 0) {
                $motivo = 'Es divisible entre 100 pero no entre 400.';
            } elseif ($anioNumero % 4 === 0) {
                $motivo = 'Es divisible entre 4 y no es múltiplo de 100.';
            } else {
                $motivo = 'No es divisible entre 4.';
            }
            $resultadoVerificacion = [
                'anio' => $anioNumero,
                'bisiesto' => $esBisiesto,
                'motivo' => $motivo,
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
                <a class="button" href="/?pagina=bisiestos">Ver bisiestos 2000–2100</a>
            </section>
        <?php else: ?>
            <?php $seccion = $menuItems[$paginaActual]; ?>
            <section class="hero card">
                <span class="badge">Rango <?= ANIO_INICIO ?>–<?= ANIO_FIN ?></span>
                <h1><?= htmlspecialchars($seccion['titulo'], ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="lead"><?= htmlspecialchars($seccion['descripcion'], ENT_QUOTES, 'UTF-8') ?></p>
            </section>

            <?php if ($paginaActual === 'bisiestos'): ?>
                <section class="stats-grid" aria-label="Resumen del rango 2000 a 2100">
                    <article class="card stat-card">
                        <span class="stat-label">Años bisiestos</span>
                        <strong class="stat-value stat-value-primary"><?= $totalBisiestos ?></strong>
                    </article>
                    <article class="card stat-card">
                        <span class="stat-label">Años comunes</span>
                        <strong class="stat-value"><?= $totalComunes ?></strong>
                    </article>
                    <article class="card stat-card">
                        <span class="stat-label">Total analizados</span>
                        <strong class="stat-value"><?= $totalAnios ?></strong>
                    </article>
                </section>

                <section class="card">
                    <h2>Listado de años bisiestos (<?= ANIO_INICIO ?> – <?= ANIO_FIN ?>)</h2>
                    <p class="section-note">
                        El año <strong>2000</strong> sí es bisiesto (divisible entre 400), mientras que
                        <strong>2100</strong> no lo es (divisible entre 100 pero no entre 400).
                    </p>
                    <ul class="year-grid" aria-label="Lista de años bisiestos entre 2000 y 2100">
                        <?php foreach ($aniosBisiestos as $anio): ?>
                            <li class="year-pill"><?= $anio ?></li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php elseif ($paginaActual === 'tabla'): ?>
                <section class="card">
                    <h2>Detalle año por año (<?= ANIO_INICIO ?> – <?= ANIO_FIN ?>)</h2>
                    <p class="section-note">
                        Los años marcados en azul corresponden a años bisiestos (366 días).
                    </p>
                    <div class="table-wrap">
                        <table class="year-table">
                            <thead>
                                <tr>
                                    <th>Año</th>
                                    <th>Tipo</th>
                                    <th>Días</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($anio = ANIO_INICIO; $anio <= ANIO_FIN; $anio++): ?>
                                    <?php $bisiesto = esAnioBisiesto($anio); ?>
                                    <tr class="<?= $bisiesto ? 'row-leap' : '' ?>">
                                        <td><strong><?= $anio ?></strong></td>
                                        <td>
                                            <span class="badge<?= $bisiesto ? '' : ' badge-muted' ?>">
                                                <?= $bisiesto ? 'Bisiesto' : 'Común' ?>
                                            </span>
                                        </td>
                                        <td><?= $bisiesto ? '366 días' : '365 días' ?></td>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            <?php elseif ($paginaActual === 'verificar'): ?>
                <section class="card form-card">
                    <h2>Comprobar si un año es bisiesto</h2>
                    <form method="get" action="/" class="contact-form">
                        <input type="hidden" name="pagina" value="verificar">
                        <div class="field">
                            <label for="anio">Año (por ejemplo: 2000, 2024 o 2100)</label>
                            <input
                                id="anio"
                                name="anio"
                                type="number"
                                min="1"
                                max="9999"
                                required
                                value="<?= htmlspecialchars($anioConsultadoRaw, ENT_QUOTES, 'UTF-8') ?>"
                                placeholder="2024"
                            >
                        </div>
                        <button type="submit" class="button">Verificar año</button>
                    </form>

                    <?php if ($errorVerificacion !== ''): ?>
                        <div class="alert alert-error" role="alert">
                            <?= htmlspecialchars($errorVerificacion, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($resultadoVerificacion !== null): ?>
                        <div
                            class="alert <?= $resultadoVerificacion['bisiesto'] ? 'alert-success' : 'alert-neutral' ?>"
                            role="status"
                        >
                            <strong>
                                <?= $resultadoVerificacion['anio'] ?>
                                <?= $resultadoVerificacion['bisiesto'] ? 'sí es año bisiesto (366 días).' : 'no es año bisiesto (365 días).' ?>
                            </strong>
                            <span><?= htmlspecialchars($resultadoVerificacion['motivo'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                    <?php endif; ?>
                </section>
            <?php elseif ($paginaActual === 'reglas'): ?>
                <section class="grid">
                    <article class="card">
                        <h2>1. Divisible entre 4</h2>
                        <p>
                            En general, cada 4 años se añade el 29 de febrero (por ejemplo: 2004, 2008, 2024, 2028).
                        </p>
                    </article>
                    <article class="card">
                        <h2>2. Excepción de siglos (100)</h2>
                        <p>
                            Los años terminados en <code>00</code> no son bisiestos aunque sean divisibles entre 4.
                            Por eso <strong>2100</strong> es un año común de 365 días.
                        </p>
                    </article>
                    <article class="card">
                        <h2>3. Excepción cada 400 años</h2>
                        <p>
                            Si el año de siglo también es divisible entre 400, sí es bisiesto.
                            Por eso <strong>2000</strong> sí tiene 366 días.
                        </p>
                    </article>
                </section>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>Años bisiestos <?= ANIO_INICIO ?>–<?= ANIO_FIN ?> en PHP &middot; <?= date('Y') ?></p>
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
