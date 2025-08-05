<?php
global $post;

if (!is_a($post, 'WP_Post')) {
    return;
}

$pods = pods('post', $post->ID);
$descripcion_autores = $pods->field('descripcion_autores');

if (!empty($descripcion_autores)) {
    echo '<div class="asterisco-autor"> (*)</div>';
}
