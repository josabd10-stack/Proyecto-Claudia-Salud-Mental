<?php
/**
 * Inicio (index.php).
 *
 * Entrada : ninguna.
 * Tablas  : temas (destacado = 1, LIMIT 4).
 * Usa     : header.php, footer.php, imagen(), miniatura(), slug().
 * Salida  : presentación, accesos rápidos y 4 temas destacados.
 * Nota    : la imagen del hero se cambia en su llamada a imagen().
 * Define  : $pagina = "inicio" y $titulo antes de incluir el encabezado.
 *
 * @package SaludMental
 * @author  [Josué Abdiel Martínez Méndez 502]
 * @version 1.0
 * @since   2026-11
 */
?>
<?php $pagina = "inicio"; $titulo = "Inicio"; include "header.php"; ?>
<section class="hero">
    <div>
        <h1>Tu salud mental importa</h1>
        <p>Aquí encontrarás información, recursos y herramientas para tu bienestar.</p>
        <a class="boton" href="aprender.php">Explorar</a>
    </div>
    <?= imagen("inicio1.jpe") ?>
</section>

<h2 class="centro">Accesos rápidos</h2>
<section class="grid4">
    <a class="tarjeta" href="aprender.php"><span class="icono">📖</span><b>Aprende</b>Conoce más sobre tu salud mental</a>
    <a class="tarjeta" href="recursos.php"><span class="icono">🧰</span><b>Recursos</b>Herramientas y recomendaciones</a>
    <a class="tarjeta" href="salud-fisica.php"><span class="icono">💚</span><b>Salud Física</b>Cuida tu cuerpo también</a>
    <a class="tarjeta" href="ayuda.php"><span class="icono">📞</span><b>Ayuda</b>Líneas de emergencia y contacto</a>
</section>

<h2 class="centro">Temas destacados</h2>
<section class="grid4">
    <?php
    $r = $conexion->query("SELECT titulo, imagen FROM temas WHERE destacado = 1 ORDER BY id LIMIT 4");
    while ($t = $r->fetch_assoc()) {
        echo '<div class="tema">' . imagen(miniatura($t["titulo"])) . '<b>' . htmlspecialchars($t["titulo"]) .
             '</b><a class="mas" href="tema.php?t=' . slug($t["titulo"]) . '">Más información →</a></div>';
    }
    ?>
</section>
<?php include "footer.php"; ?>
