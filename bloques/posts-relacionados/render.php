<?php
global $post;

if (!is_a($post, 'WP_Post')) {
    return;
}

$pods = pods('post', $post->ID);
$relacionados = $pods->field('relacionados');
$rel_portada = $pods->field('rel_portada');

if (empty($relacionados)) {
    return;
}

$div_inicio = 'none';

if (is_singular('post')) {
    $div_inicio = '<div class="posts-relacionados"><h2>Enlaces relacionados</h2><ul>';
} elseif ((is_home() || is_front_page()) && $rel_portada == 1) {
    $div_inicio = '<div class="posts-relacionados-portada"><ul>';
}

if ($div_inicio === 'none') {
    return;
}

// Mostrar contenido
echo $div_inicio;

foreach ($relacionados as $rel_post) {
    $rel_post_id = null;

    if (is_array($rel_post) && isset($rel_post['ID'])) {
        $rel_post_id = $rel_post['ID'];
    } elseif (is_object($rel_post) && isset($rel_post->ID)) {
        $rel_post_id = $rel_post->ID;
    } elseif (is_numeric($rel_post)) {
        $rel_post_id = $rel_post;
    }

    if (!$rel_post_id || $rel_post_id == $post->ID) {
        continue;
    }

    $rel_post_obj = get_post($rel_post_id);
    if (!$rel_post_obj) {
        continue;
    }

    echo '<li><a href="' . get_permalink($rel_post_id) . '">' . esc_html(get_the_title($rel_post_id)) . '</a></li>';
}

echo '</ul></div>';
