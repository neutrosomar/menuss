# Años bisiestos 2000–2100 en PHP

Aplicación sencilla en PHP con menú de navegación que muestra los **25 años bisiestos entre 2000 y 2100**, una tabla completa año por año, un verificador interactivo para cualquier año y un resumen de las reglas del calendario gregoriano. Lista para ejecutarse en local, en **Google Cloud App Engine** y en **Vercel**.

## Estructura

- `app.yaml`: configuración para Google Cloud App Engine (entorno estándar `php83`, archivos estáticos en `/assets` y controlador frontal `index.php`).
- `.gcloudignore`: archivos excluidos al desplegar en App Engine.
- `api/index.php` y `vercel.json`: configuración opcional para Vercel (`vercel-php@0.7.4`).
- `index.php`: muestra los años bisiestos del 2000 al 2100 y gestiona las secciones del menú (`?pagina=...`).
- `includes/menu.php`: funciones `esAnioBisiesto()`, `obtenerAniosBisiestos()` y renderizado del menú de navegación.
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

*(Si tu proyecto de Google Cloud ya tiene App Engine creado, puedes omitir `gcloud app create`.)*

## Cómo ejecutarlo en local

Requiere PHP 8.0 o superior:

```bash
php -S 127.0.0.1:41923
```

Luego abre `http://127.0.0.1:41923` en tu navegador.

## Cómo desplegarlo en Vercel

1. En [vercel.com/new](https://vercel.com/new), importa el repositorio `neutrosomar/menuss`.
2. Deja el **Framework Preset** en `Other` y el **Root Directory** en `./`.
3. Haz clic en **Deploy**.
