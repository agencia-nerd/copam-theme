<?php
/**
 * Ventana emergente de todo el sitio (spec `opciones`, sección popup). Se imprime desde footer.php.
 * Se abre sola a los 4 s, una vez por sesión: lo decide el navegador (modal.js), así funciona con la caché de páginas.
 * No se imprime si está inactiva o sin contenido. El título se ve solo si está lleno.
 */
defined('ABSPATH') || exit;

$popup = get_field('opciones_popup', 'option');
if (!is_array($popup) || empty($popup['activo'])) {
    return;
}

$contenido = trim((string) ($popup['contenido'] ?? ''));
if ($contenido === '') {
    return;
}

$titulo     = trim((string) ($popup['titulo'] ?? ''));
$con_titulo = $titulo !== '';

copam_theme_modal_start('popup', [
    // Sin título visible, el modal igual necesita un nombre para los lectores de pantalla.
    'title'        => $con_titulo ? $titulo : __('Aviso', 'copam-theme'),
    'title_hidden' => !$con_titulo,
    'placement'    => 'center',
    'width'        => '560px',
    'mobile'       => 'center',
    'motion'       => 'scale',
    'auto'         => ['on' => 'delay', 'delay' => 4000, 'repeat' => 'session'],
    'class'        => 'relative rounded-[3px] shadow-[0_24px_60px_rgb(7_22_28/.28)]',
    // Sin título, la cabecera flota sobre el contenido: la X queda en la esquina sin dejar una franja vacía.
    'header_class' => $con_titulo ? '' : 'pointer-events-none absolute top-0 right-0 z-10 p-3',
    'title_class'  => 'text-[clamp(20px,1.3vw,25px)] leading-[1.25] font-semibold text-ink',
    'close_class'  => 'text-ink transition-transform active:scale-90' . ($con_titulo ? '' : ' pointer-events-auto m-0 rounded-full bg-white/90 shadow-md hover:bg-white'),
    'body_class'   => 'texto-comunicado [&_img]:w-full' . ($con_titulo ? ' pt-4' : ''),
]);
?>
<?php echo copam_theme_popup_html($contenido); // Filtrado con wp_kses_post dentro del helper. ?>
<?php
copam_theme_modal_end();
