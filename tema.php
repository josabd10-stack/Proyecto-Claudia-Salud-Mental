<?php
/**
 * Plantilla de temas y recursos (tema.php).
 *
 * Entrada : GET t = clave del tema (ej. tema.php?t=bullying).
 * Datos   : arreglo devuelto por contenido.php.
 * Salida  : 200 con la plantilla, o 404 si la clave no existe.
 * Variables: $c (datos del tema) y $esRecurso (menú activo y enlace de
 * regreso).
 * Usa     : header.php, footer.php, imagen().
 *
 * @package SaludMental
 * @author  [Josué Abdiel Martínez Méndez 502]
 * @version 1.0
 * @since   2026-11
 */
$contenido = require __DIR__ . "/contenido.php";
$t = $_GET["t"] ?? "";

if (!isset($contenido[$t])) {
    http_response_code(404);
    $pagina = ""; $titulo = "No encontrado";
    include "header.php";
    echo '<h1>Página no encontrada</h1><a class="boton" href="aprender.php">Volver a Aprende</a>';
    include "footer.php";
    exit;
}

$c = $contenido[$t];
$esRecurso = in_array($t, ["respiracion-guiada", "relajacion", "videos", "recomendaciones"]);
$pagina = $esRecurso ? "recursos" : "aprende";
$titulo = $c["titulo"];
include "header.php";
?>
<section class="hero">
    <div>
        <h1><?= htmlspecialchars($c["titulo"]) ?></h1>
        <p><?= htmlspecialchars($c["intro"]) ?></p>
    </div>
    <?= imagen($c["img1"] ?? "") ?>
</section>

<section class="articulo">
    <?php foreach ($c["secciones"] as $sec): ?>
        <h2><?= htmlspecialchars($sec[0]) ?></h2>
        <?php if (is_array($sec[1])): ?>
            <ul><?php foreach ($sec[1] as $item) echo "<li>" . htmlspecialchars($item) . "</li>"; ?></ul>
        <?php else: ?>
            <p><?= htmlspecialchars($sec[1]) ?></p>
        <?php endif; ?>
    <?php endforeach; ?>
</section>

<section class="dos articulo">
    <div>
        <h2><?= htmlspecialchars($c["tituloConsejos"] ?? "Qué puedes hacer") ?></h2>
        <ul><?php foreach ($c["consejos"] as $item) echo "<li>" . htmlspecialchars($item) . "</li>"; ?></ul>
    </div>
    <?= imagen($c["img2"] ?? "") ?>
</section>

<div class="aviso">
    <b>¿Necesitas hablar con alguien?</b><br>
    Línea de la Vida: <b>800 911 2000</b> (24 horas, todos los días). También puedes acercarte a un docente, orientador o adulto de confianza.
</div>
<a class="volver" href="<?= $esRecurso ? 'recursos.php' : 'aprender.php' ?>">← Volver a <?= $esRecurso ? 'Recursos' : 'Aprende' ?></a>
<?php include "footer.php"; ?>
