<?php
/**
 * Aprende (aprender.php).
 *
 * Entrada : ninguna.
 * Tablas  : temas (todas las filas, ORDER BY id).
 * Usa     : header.php, footer.php, slug().
 * Salida  : tarjetas con enlace a tema.php?t=<slug>.
 * Nota    : la imagen de cabecera se cambia en su llamada a imagen().
 * Define  : $pagina = "aprende" y $titulo.
 *
 * @package SaludMental
 * @author  [Josué Abdiel Martínez Méndez 502]
 * @version 1.0
 * @since   2026-11
 */
?>
<?php $pagina = "aprende"; $titulo = "Aprende"; include "header.php"; ?>
<section class="hero">
    <div>
        <h1>Aprende</h1>
        <p>Infórmate y aprende sobre temas importantes para tu bienestar mental.</p>
    </div>
    <?= imagen("aprende.jpe") ?>
</section>
<section class="grid3">
    <?php
    $r = $conexion->query("SELECT titulo, descripcion, icono FROM temas ORDER BY id");
    while ($t = $r->fetch_assoc()) {
        echo '<a class="tarjeta" href="tema.php?t=' . slug($t["titulo"]) . '"><span class="icono">' . $t["icono"] .
             '</span><b>' . htmlspecialchars($t["titulo"]) . '</b>' . htmlspecialchars($t["descripcion"]) . ' →</a>';
    }
    ?>
</section>
<?php include "footer.php"; ?>
