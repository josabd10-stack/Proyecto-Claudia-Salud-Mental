<?php
/**
 * Recursos (recursos.php).
 *
 * Entrada : ninguna.
 * Tablas  : recursos (todas las filas, ORDER BY id).
 * Usa     : header.php, footer.php, miniatura(), slug().
 * Salida  : lista con miniatura, título, descripción y botón Ver más.
 * Nota    : la imagen de cabecera se cambia en su llamada a imagen().
 * Define  : $pagina = "recursos" y $titulo.
 *
 * @package SaludMental
 * @author  [Josué Abdiel Martínez Méndez 502]
 * @version 1.0
 * @since   2026-11
 */
?>
<?php $pagina = "recursos"; $titulo = "Recursos"; include "header.php"; ?>
<section class="hero">
    <div>
        <h1>Recursos</h1>
        <p>Herramientas y materiales que pueden ayudarte en tu día a día.</p>
    </div>
    <?= imagen("recursos.jpe") ?>
</section>
<section>
    <?php
    $r = $conexion->query("SELECT titulo, descripcion, imagen FROM recursos ORDER BY id");
    while ($x = $r->fetch_assoc()) {
        echo '<div class="recurso">' . imagen(miniatura($x["titulo"])) . '<div><h3>' . htmlspecialchars($x["titulo"]) .
             '</h3><p>' . htmlspecialchars($x["descripcion"]) . '</p><a class="boton" href="tema.php?t=' . slug($x["titulo"]) . '">Ver más</a></div></div>';
    }
    ?>
</section>
<?php include "footer.php"; ?>
