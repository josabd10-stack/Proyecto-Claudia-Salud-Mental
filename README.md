# Tu Bienestar - Salud Mental

## Descripción
Proyecto web informativo sobre salud mental que permite consultar temas, conocer recursos de apoyo y enviar solicitudes de ayuda mediante PHP y MySQL.

## 1. Estructura de archivos

```text
TuBienestar/
├── index.php
├── aprender.php
├── recursos.php
├── salud-fisica.php
├── tema.php
├── ayuda.php
├── conexion.php
├── contenido.php
├── imagenes.php
├── header.php
├── footer.php
├── base_datos.sql
└── style.css
```

## 2. Base de datos

Base de datos utilizada: `salud_mental`.

Tablas principales:

- `temas`: Almacena los temas de salud mental.
- `recursos`: Guarda herramientas y materiales informativos.
- `contactos`: Contiene información de contacto.
- `solicitudes_ayuda`: Almacena los mensajes enviados desde el formulario.

Para crear la base de datos, importar el archivo `base_datos.sql` desde MySQL Workbench o phpMyAdmin.

## 3. Archivos PHP

- `index.php`: Página principal y consulta de temas destacados.
- `aprender.php`: Muestra los temas disponibles mediante consultas SQL.
- `recursos.php`: Consulta y muestra los recursos de apoyo.
- `tema.php`: Genera páginas dinámicas según el tema seleccionado.
- `ayuda.php`: Procesa el formulario y guarda solicitudes en la base de datos.
- `salud-fisica.php`: Incluye una calculadora de índice de masa corporal (IMC).
- `conexion.php`: Establece la conexión con MySQL y contiene funciones auxiliares.
- `contenido.php`: Almacena la información de los temas y recursos.
- `imagenes.php`: Relaciona los temas con sus imágenes.
- `header.php`: Contiene el encabezado y menú de navegación.
- `footer.php`: Contiene el pie de página.

## 4. Conexión a MySQL

```php
$conexion = new mysqli("localhost", "root", "", "salud_mental", 3306);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
```

## 5. Consultas y registros

Ejemplo de consulta de temas:

```php
$r = $conexion->query(
    "SELECT titulo, descripcion, icono FROM temas ORDER BY id"
);

while ($t = $r->fetch_assoc()) {
    echo htmlspecialchars($t["titulo"]);
}
```

Ejemplo de registro de solicitudes:

```php
$s = $conexion->prepare(
    "INSERT INTO solicitudes_ayuda (nombre, mensaje) VALUES (?, ?)"
);

$s->bind_param("ss", $nombre, $mensaje);
$enviado = $s->execute();
```

## 6. Diseño y funciones

- `style.css`: Define colores, tarjetas, formularios, menús y diseño adaptable a dispositivos móviles.
- `salud-fisica.php`: Calcula el IMC mediante JavaScript.
- `conexion.php`: Incluye funciones para mostrar imágenes y generar enlaces.
- `tema.php`: Utiliza información dinámica para mostrar cada tema.

## 7. Comandos Git utilizados

```bash
git init
git status
git add .
git commit -m "creación del proyecto"
git branch -M main
git remote add origin URL_DEL_REPOSITORIO
git push -u origin main
```

## 8. Actualización del repositorio

```bash
git add .
git commit -m "actualización del proyecto"
git push origin main
```

---

**Proyecto desarrollado por Josue Abdiel Martinez Mendez.**
