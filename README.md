# Menú simple en PHP

Ejemplo ligero de menú de navegación dinámico en PHP puro, pensado para pruebas rápidas en local o en cualquier servidor con soporte PHP.

## Estructura

- `index.php`: punto de entrada principal; valida la sección activa (`?pagina=...`) y renderiza el contenido correspondiente.
- `includes/menu.php`: define las opciones del menú y contiene la función `renderizarMenu()` que genera la barra de navegación y resalta la opción activa.
- `assets/styles.css`: estilos responsivos para escritorio y móvil.

## Cómo ejecutarlo en local

Requiere PHP 8.0 o superior:

```bash
php -S 127.0.0.1:41923
```

Luego abre `http://127.0.0.1:41923` en tu navegador.

## Cómo agregar o editar opciones del menú

Edita el arreglo devuelto por `obtenerElementosMenu()` en `includes/menu.php` y agrega la vista correspondiente dentro de `index.php`.
