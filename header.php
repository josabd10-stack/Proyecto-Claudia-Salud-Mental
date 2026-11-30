<?php
/**
 * Encabezado común (header.php).
 *
 * Entrada : $pagina (menú activo) y $titulo (título de la pestaña).
 * Usa     : conexion.php mediante require_once.
 * Salida  : <head>, barra de ayuda, logo y menú. Deja <main> abierto.
 * Nota    : footer.php cierra <main>; el logo se cambia en <img>.
 *
 * @package SaludMental
 * @author  [Josué Abdiel Martínez Méndez 502]
 * @version 1.0
 * @since   2026-11
 */
?>
<?php require_once __DIR__ . "/conexion.php"; $pagina = $pagina ?? ""; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tu Bienestar - <?= htmlspecialchars($titulo ?? "Salud mental") ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="topbar">Línea de la Vida 800 911 2000 · Necesito ayuda ahora</div>
<header class="cabecera">
    <div class="marca">
        <img src="img/logocecy.webp" alt="Logo Tu Bienestar" class="logo">
        <div><strong>Tu Bienestar</strong><br>La salud mental también importa</div>
    </div>
    <nav>
        <?php
        $menu = ["inicio" => ["index.php", "Inicio"], "aprende" => ["aprender.php", "Aprende"],
                 "recursos" => ["recursos.php", "Recursos"], "ayuda" => ["ayuda.php", "Ayuda"]];
        foreach ($menu as $clave => $m) {
            $activo = ($pagina === $clave) ? ' class="activo"' : '';
            echo "<a href=\"{$m[0]}\"$activo>{$m[1]}</a>";
        }
        ?>
    </nav>
</header>
<main>
