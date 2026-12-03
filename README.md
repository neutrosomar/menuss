# Menú simple en PHP

Ejemplo ligero de menú de navegación dinámico en PHP puro, listo para ejecutarse tanto en local como en [Vercel](https://vercel.com).

## Estructura

- `api/index.php`: punto de entrada serverless para Vercel (carga `index.php`).
- `vercel.json`: configuración del runtime `vercel-php@0.7.4` y rutas para servir `assets/` de forma estática y dirigir el resto a `api/index.php`.
- `index.php`: valida la sección activa (`?pagina=...`) y renderiza el contenido correspondiente.
- `includes/menu.php`: define las opciones del menú y contiene la función `renderizarMenu()` que genera la barra de navegación y resalta la opción activa.
- `assets/styles.css`: estilos responsivos para escritorio y móvil.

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

## Cómo agregar o editar opciones del menú

Edita el arreglo devuelto por `obtenerElementosMenu()` en `includes/menu.php` y agrega la vista correspondiente dentro de `index.php`.
