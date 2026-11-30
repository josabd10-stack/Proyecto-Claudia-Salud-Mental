<?php
/**
 * Conexión MySQL y utilidades (conexion.php).
 *
 * Conecta con mysqli: localhost, root, sin contraseña, base salud_mental,
 * puerto 3306 (se cambia en el constructor). Si falla, termina con die().
 * Charset utf8mb4. Expone $conexion y las funciones imagen(), slug() y
 * miniatura().
 *
 * @package SaludMental
 * @author  [Josué Abdiel Martínez Méndez 502]
 * @version 1.0
 * @since   2026-11
 */
$conexion = new mysqli("localhost", "root", "", "salud_mental", 3306);
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
$conexion->set_charset("utf8mb4");

/**
 * Devuelve el HTML de una imagen de img/ o un recuadro gris si falta.
 *
 * @param  string $archivo Nombre del archivo, con extensión.
 * @return string Etiqueta <img> o <div class="ph">.
 */
function imagen($archivo) {
    if ($archivo && file_exists(__DIR__ . "/img/" . $archivo)) {
        return '<img src="img/' . htmlspecialchars($archivo) . '" alt="">';
    }
    return '<div class="ph"></div>';
}

/**
 * Normaliza un título para usarlo en enlaces.
 *
 * Ejemplo: "Sueño y hábitos" => "sueno-y-habitos".
 *
 * @param  string $t Título original.
 * @return string Título en minúsculas, sin acentos y con guiones.
 */
function slug($t) {
    $t = mb_strtolower($t, 'UTF-8');
    $t = strtr($t, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n','ü'=>'u']);
    return trim(preg_replace('/[^a-z0-9]+/', '-', $t), '-');
}

/**
 * Busca en imagenes.php la miniatura de un título.
 *
 * @param  string $titulo Título del tema o recurso.
 * @return string Nombre del archivo, o "" si no hay.
 */
function miniatura($titulo) {
    static $mapa = null;
    if ($mapa === null) { $mapa = require __DIR__ . "/imagenes.php"; }
    return $mapa[slug($titulo)] ?? "";
}
