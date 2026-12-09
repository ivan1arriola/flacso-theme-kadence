<?php if (!defined('ABSPATH')) { exit; }
$content = trim((string) ($data['institution']['content'] ?? ''));
// El texto guardado trae `text-align: justify` en línea; justificado deja ríos de espacio en móvil y con espaciado ampliado (WCAG 1.4.12). Se quita al mostrarlo; el contenido guardado no cambia.
$content = (string) preg_replace('/\s*text-align\s*:\s*justify(?:-all)?\s*(?:!important)?\s*;?/i', '', $content);
?>
<section class="about-section" id="institucional" aria-labelledby="aboutTitle"><div class="container about-grid"><div class="about-identity"><img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/img/logo-flacso-claro.png'); ?>" alt="FLACSO Uruguay" width="512" height="512" loading="lazy" decoding="async"><p>Formación.<br>Investigación.<br>Cooperación.</p><span class="about-rule"></span></div><div><h2 id="aboutTitle">¿Qué es FLACSO Uruguay?</h2><?php if ($content !== '') { echo wp_kses_post(wpautop($content)); } ?><a class="text-link" href="<?php echo esc_url(home_url('/sobre-nosotros/')); ?>">Sobre la institución <span aria-hidden="true">↗</span></a></div></div></section>
