# TPEWEB2

**Participantes:**  
- Josefina Cano  
- Joaquin Manuel Ramon Fernandez

**Temática:**  
Catálogo de películas.

**Descripción:**  
Página de películas donde se puede añadir, borrar o chequear los datos de una película en específico, como año de salida, director o la descripción.

**Inicio de sesión:**  
- Usuario estándar → usuario / usuario  
- Administrador → webadmin / admin  

---

## Base de Datos

El proyecto utiliza la base de datos **catalogo_peliculas_db**.  
Configuración del archivo `config.php`:

```php
<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'catalogo_peliculas_db');
define('DB_USER', 'root');
define('DB_PASS', '');
?>

API REST

Toda la API está bajo el prefijo api/ gracias a la siguiente regla en .htaccess:

<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^api/(.*)$ api_route.php?resource=$1 [QSA,L,END]
</IfModule>


Esto redirige cualquier endpoint del estilo /api/... hacia api_route.php.

ENDPOINTS GÉNEROS (categoría)
(GET) /api/genres

Devuelve todos los géneros.

(POST) /api/genres

Agrega un género. Requiere JSON en el body:

{
    "genre_name": "Acción"
}

(GET) /api/genres/:ID

Devuelve la información del género con la ID ingresada.

(DELETE) /api/genres/:ID

Elimina el género si no tiene películas asociadas.
También elimina la imagen del género si existe.

(PUT) /api/genres/:ID

Modifica un género. Requiere JSON:

{
    "genre_name": "Aventura"
}

(GET) /api/genres?order=asc&sort=genre_name

Devuelve los géneros ordenados por un atributo, ascendente o descendente.

ENDPOINTS PELÍCULAS (items)
(GET) /api/movies

Devuelve todas las películas.

(POST) /api/movies

Agrega una película. JSON requerido:

{
    "title": "Interestelar",
    "year": 2014,
    "director": "Christopher Nolan",
    "description": "Ciencia ficción espacial",
    "genre_id": 2
}

(GET) /api/movies/:ID

Devuelve información de una película específica.

(DELETE) /api/movies/:ID

Elimina la película con la ID dada (si existe).

(PUT) /api/movies/:ID

Modifica una película.

{
    "title": "Interestelar",
    "year": 2014,
    "director": "Christopher Nolan",
    "description": "Una película sobre agujeros de gusano.",
    "genre_id": 2
}

(GET) /api/movies-by-genre/:ID

Devuelve todas las películas asociadas a un género.

(GET) /api/movies?order=asc&sort=movie_id

Devuelve las películas ordenadas por un atributo.