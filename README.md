# Calculadora de factorial en PHP

Aplicación sencilla en PHP con menú de navegación para calcular el **factorial de un número entero (`n!`)** con precisión exacta (hasta `1000!`), incluye tabla de referencia `0!`–`20!` y explicación de la fórmula. Lista para ejecutarse en local, en **Google Cloud App Engine** y en **Vercel**.

## Estructura

- `app.yaml`: configuración para Google Cloud App Engine (entorno estándar `php83`, archivos estáticos en `/assets` y controlador frontal `index.php`).
- `.gcloudignore`: archivos excluidos al desplegar en App Engine.
- `api/index.php` y `vercel.json`: configuración opcional para Vercel (`vercel-php@0.7.4`).
- `index.php`: calculadora principal de factorial (`?pagina=calcular&numero=...`), tabla `0!–20!` y definición.
- `includes/menu.php`: cálculo exacto de factoriales grandes en PHP puro (`calcularFactorial()`) y renderizado del menú de navegación.
- `assets/styles.css`: estilos responsivos para escritorio y móvil.

## Cómo desplegarlo en Google Cloud App Engine

Desde **Google Cloud Shell** (o tu terminal con `gcloud` instalado):

```bash
git clone https://github.com/neutrosomar/menuss.git
cd menuss
gcloud config set project TU_PROJECT_ID
gcloud app create --region=us-central
gcloud app deploy
gcloud app browse
```

*(Si ya lo clonaste antes, ejecuta `git pull` y luego `gcloud app deploy`.)*

## Cómo ejecutarlo en local

Requiere PHP 8.0 o superior:

```bash
php -S 127.0.0.1:41923
```

Luego abre `http://127.0.0.1:41923` en tu navegador.
