<?php
// Mostrar columnas con últimos posts

$limit = 12;
$post_type = 'post';

// Primero intentamos obtener posts marcados en Portada > Columna
$portada_posts = get_posts(array(
    'post_type' => $post_type,
    'posts_per_page' => $limit,
    'tax_query' => array(
        array(
            'taxonomy' => 'portada',
            'field' => 'slug',
            'terms' => 'columna',
        )
    ),
    'orderby' => 'date',
    'order' => 'DESC'
));

$terms_with_posts = [];

if (!empty($portada_posts)) {
    // Si hay posts en Portada > Columna, los procesamos
    foreach ($portada_posts as $post) {
        // Obtenemos los términos de 'columna' asociados a este post
        $column_terms = wp_get_post_terms($post->ID, 'columna');
        
        if (!empty($column_terms) && !is_wp_error($column_terms)) {
            $term = $column_terms[0]; // Tomamos el primer término de columna
            
            $terms_with_posts[] = array(
                'term' => $term,
                'last_post' => $post,
                'post_date' => $post->post_date
            );
        }
    }
} else {
    // Si no hay posts en Portada > Columna, usamos la lógica original
    $taxonomy = 'columna';
    $terms = get_terms(array(
        'taxonomy' => $taxonomy,
        'hide_empty' => true,
        'orderby' => 'name',
    ));

    if (!is_wp_error($terms) && !empty($terms)) {
        foreach ($terms as $term) {
            $last_post = get_posts(array(
                'post_type' => $post_type,
                'tax_query' => array(
                    array(
                        'taxonomy' => $taxonomy,
                        'field' => 'term_id',
                        'terms' => $term->term_id,
                    )
                ),
                'posts_per_page' => 1,
                'orderby' => 'date',
                'order' => 'DESC'
            ));

            if (!empty($last_post)) {
                $terms_with_posts[] = array(
                    'term' => $term,
                    'last_post' => $last_post[0],
                    'post_date' => $last_post[0]->post_date
                );
            }
        }
    }
}

// Si no hay términos con posts en ninguna de las dos opciones
if (empty($terms_with_posts)) {
    echo '<p>No se encontraron columnas con posts.</p>';
    return;
}

// Ordenamos por fecha (ya sea que vengan de Portada o de la lógica original)
usort($terms_with_posts, function($a, $b) {
    return strtotime($b['post_date']) - strtotime($a['post_date']);
});

$terms_with_posts = array_slice($terms_with_posts, 0, $limit);

echo '<div class="owl-carousel columnas-portada">';

foreach ($terms_with_posts as $item) {
    $term = $item['term'];
    $post = $item['last_post'];
    
    $img_data = get_term_meta($term->term_id, 'img_columna', true);
    $img_id = is_array($img_data) && isset($img_data['ID']) ? $img_data['ID'] : $img_data;
    $img_url = wp_get_attachment_image_url($img_id, 'medium');
    $autores = get_the_terms($post->ID, 'autor');

    echo '<div class="columna-con-post-item">';
    
    if ($img_url) {
        echo '<div class="columna-imagen"><img src="' . esc_url($img_url) . '" alt="' . esc_attr($term->name) . '"></div>';
    }

    echo '<div class="columna-contenido">';
    echo '<h3><a href="' . esc_url(get_term_link($term)) . '">' . esc_html($term->name) . '</a></h3>';
    echo '<div class="ultimo-post">';
    echo '<h4><a href="' . esc_url(get_permalink($post)) . '">' . esc_html($post->post_title) . '</a></h4>';
    echo '<div class="post-autor">';
    
    if (!empty($autores)) {
        foreach ($autores as $autor) {
            echo '<a href="' . esc_url(get_term_link($autor)) . '">' . esc_html($autor->name) . '</a>';
        }
    }

    echo '</div></div></div></div>';
}

echo '</div>';