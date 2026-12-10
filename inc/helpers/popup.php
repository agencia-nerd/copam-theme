<?php
defined('ABSPATH') || exit;

/**
 * Contenido del popup (campo WYSIWYG `opciones_popup_contenido`), listo para imprimir.
 *
 * - Se limpia con wp_kses_post.
 * - Las imágenes de la biblioteca (clase `wp-image-{ID}`) usan el original con su srcset, aunque el editor haya
 *   insertado un tamaño chico y lo haya agrandado: así nunca se ven borrosas.
 * - Imágenes e iframes cargan en diferido porque el modal empieza cerrado.
 */
function copam_theme_popup_html(string $html): string
{
    $html = new WP_HTML_Tag_Processor(wp_kses_post($html));

    while ($html->next_tag()) {
        $etiqueta = $html->get_tag();
        if ($etiqueta !== 'IMG' && $etiqueta !== 'IFRAME') {
            continue;
        }

        $html->set_attribute('loading', 'lazy');
        $html->remove_attribute('fetchpriority');
        if ($etiqueta === 'IFRAME') {
            continue;
        }

        $html->set_attribute('decoding', 'async');
        if ($html->get_attribute('alt') === null) {
            $html->set_attribute('alt', '');
        }

        if (!preg_match('/\bwp-image-(\d+)\b/', (string) $html->get_attribute('class'), $m)) {
            continue;
        }
        $original = wp_get_attachment_image_src((int) $m[1], 'full');
        if (!$original) {
            continue;
        }

        $html->set_attribute('src', $original[0]);
        $html->set_attribute('width', (string) $original[1]);
        $html->set_attribute('height', (string) $original[2]);
        $srcset = wp_get_attachment_image_srcset((int) $m[1], 'full');
        if ($srcset) {
            // 496 px = 560 px del panel menos el relleno de los dos lados.
            $html->set_attribute('srcset', $srcset);
            $html->set_attribute('sizes', '(max-width: 600px) calc(100vw - 4rem), 496px');
        } else {
            $html->remove_attribute('srcset');
            $html->remove_attribute('sizes');
        }
    }

    return $html->get_updated_html();
}
