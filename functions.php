<?php
/**
 * mundoobrero functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage mundoobrero
 * @since mundoobrero 1.0
 */

 // Ver los estilos css en el editor

 function my_theme_add_editor_styles() {
    add_editor_style( 'editor-style.css' );
    add_editor_style( 'style.css' ); 
}
add_action( 'admin_init', 'my_theme_add_editor_styles' );

function my_theme_block_editor_styles() {
    wp_enqueue_style(
        'my-theme-block-editor-styles',
        get_theme_file_uri( 'style.css' ),
        false,
        '1.3',
        'all'
    );
}
add_action( 'enqueue_block_editor_assets', 'my_theme_block_editor_styles' );

function my_theme_setup() {
    // Soporte para estilos del editor
    add_theme_support( 'editor-styles' );
    add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'my_theme_setup' );

 // Genera shortcode para extraer la leyenda de la imagen de los posts
function featured_image_caption_shortcode() {
    if (!is_singular()) return ''; // Evita mostrarlo en bucles

    $image_id = get_post_thumbnail_id(get_the_ID());
    if (!$image_id) return '';

    $caption = wp_get_attachment_caption($image_id);
    if ($caption) {
        return '<figcaption class="wp-block-image-caption">' . esc_html($caption) . '</figcaption>';
    }

    return '';
}
add_shortcode('featured_image_caption', 'featured_image_caption_shortcode');

// Previsualización de enlaces en redes
add_action('wp_head', 'add_social_meta_tags');

function add_social_meta_tags() {
    global $post;
    
    // Valores por defecto
    $site_name = 'Mundo Obrero';
    $title = get_bloginfo('name');
    $description = get_bloginfo('description');
    $url = home_url();
    $image = '';
    
    // Para entradas individuales
    if(is_single()) {
        $title = get_the_title();
        $description = get_the_excerpt();
        $url = get_permalink();
        $tc_image = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), 'full');
        if($tc_image) {
            $image = $tc_image[0];
        }
    }
    // Para páginas de categoría
    elseif(is_category()) {
        $category = get_queried_object();
        $category->name;
        $description = 'Artículos de la categoría ' . $category->name;
        $url = get_category_link($category->term_id);
    }
    // Para páginas de autor (taxonomía custom)
    elseif(is_tax('autor')) {
        $autor = get_queried_object();
        $autor->name;
        $description = 'Artículos escritos por ' . $autor->name;
        $url = get_term_link($autor->term_id, 'autor');
    }
    // Para páginas de columna (taxonomía custom)
	elseif(is_tax('columna')) {
		$columna = get_queried_object();
		$columna->name;
		$description = 'Artículos de la columna ' . $columna->name;
		$url = get_term_link($columna->term_id, 'columna');

		// Obtener la imagen personalizada de la columna (versión corregida)
		$img_data = get_term_meta($columna->term_id, 'img_columna', true);
		$img_id = is_array($img_data) && isset($img_data['ID']) ? $img_data['ID'] : $img_data;
		$columna_image = wp_get_attachment_image_url($img_id, 'medium');

		if($columna_image) {
			$image = $columna_image;
		}
	}
    
    // Twitter Cards
    echo '<meta name="twitter:card" content="summary_large_image" />';
    echo '<meta name="twitter:site" content="@mundoobrero" />';
    echo '<meta name="twitter:title" content="' . esc_attr($title) . '" />';
    echo '<meta name="twitter:description" content="' . esc_attr($description) . '" />';
    echo '<meta name="twitter:url" content="' . esc_url($url) . '" />';
    if($image) {
        echo '<meta name="twitter:image" content="' . esc_url($image) . '" />';
    }
    
    // Open Graph (Facebook, WhatsApp, Telegram, etc.)
    echo '<meta property="og:site_name" content="' . esc_attr($site_name) . '" />';
    echo '<meta property="og:title" content="' . esc_attr($title) . '" />';
    echo '<meta property="og:description" content="' . esc_attr($description) . '" />';
    echo '<meta property="og:url" content="' . esc_url($url) . '" />';
    echo '<meta property="og:locale" content="es_ES" />';
    
    if(is_single()) {
        echo '<meta property="og:type" content="article" />';
    } else {
        echo '<meta property="og:type" content="website" />';
    }
    
    if($image) {
        echo '<meta property="og:image" content="' . esc_url($image) . '" />';
        echo '<meta property="og:image:width" content="1200" />';
        echo '<meta property="og:image:height" content="630" />';
    }
}

// cargar css
function mi_tema_enqueue_styles() {
    wp_enqueue_style(
        'mi-tema-style', 
        get_stylesheet_uri(), 
        [], 
        filemtime(get_stylesheet_directory() . '/style.css') // Versión = timestamp de última modificación
    );
}
add_action('wp_enqueue_scripts', 'mi_tema_enqueue_styles');

// Scripts JQuery
function mo_scripts() {
    error_log('Cargando scripts MO...');
    wp_enqueue_script('jquery');

    // Siempre (por ejemplo, otros scripts del tema)
    wp_enqueue_script(
        'header-logo',
        get_template_directory_uri() . '/js/header-logo.js',
        array('jquery'),
		// time(),
        '1.1.0',
        true
    );

    // Solo en la página "suscripcion"
    if (is_page('suscripcion')) {
        wp_enqueue_script(
            'formulario-suscripcion',
            get_template_directory_uri() . '/js/formulario-suscripcion.js',
            array('jquery'),
			// time(),
            '1.2.0',
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'mo_scripts');

// Carrusel para bloques de portada
function enqueue_owl_carousel_assets() {
    wp_enqueue_style('owl-carousel', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css');
    wp_enqueue_style('owl-carousel-theme', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css');
    wp_enqueue_script('owl-carousel', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js', array('jquery'), null, true);
    
    wp_add_inline_script('owl-carousel', "
        jQuery(document).ready(function($) {
            // Carrusel para columnas-portada
            $('.owl-carousel.columnas-portada').owlCarousel({
                loop: true,
                margin: 10,
                nav: true,
                dots: false,
                slideBy: 4,
                responsive: {
                    0: { items: 2 },
                    600: { items: 3 },
                    1000: { items: 4 }
                }
            });

            // Carrusel para query loop personalizado
            if ($('.owl-query-loop').length) {
                $('.owl-query-loop').addClass('owl-carousel').owlCarousel({
                    loop: true,
                    margin: 10,
                    nav: true,
                    dots: false,
                    slideBy: 4,
                    responsive: {
                        0: { items: 2 },
                        600: { items: 2 },
                        1000: { items: 4 }
                    }
                });
            }
        });
    ");
}
add_action('wp_enqueue_scripts', 'enqueue_owl_carousel_assets');

// Registro del bloque personalizado
function mundoobrero_registrar_bloques_tema() {
    register_block_type(__DIR__ . '/bloques/ultimas-columnas');
    register_block_type(__DIR__ . '/bloques/redes-de-autores');
    register_block_type(__DIR__ . '/bloques/posts-relacionados');
    register_block_type(__DIR__ . '/bloques/autor-asterisco');
}
add_action('init', 'mundoobrero_registrar_bloques_tema');

add_filter('pre_get_document_title', 'custom_document_title');
function custom_document_title() {
    $site_name = get_bloginfo('name');
    $site_description = get_bloginfo('description');
    
    // Personaliza el título según la página
    if (is_front_page() || is_home()) {
        return "$site_name | $site_description"; // Ej: "Mi Sitio | Descripción del sitio"
    }
}

// mostrar o no entradilla excerpt en posts o páginas
function custom_excerpt_block_output($block_content, $block) {
    // Solo aplicar en páginas individuales (posts o páginas)
    if (is_singular() && $block['blockName'] === 'core/post-excerpt') {
        global $post;
        // Si no hay excerpt definido, devuelve contenido vacío
        if (empty($post->post_excerpt)) {
            return '';
        }
    }
    return $block_content;
}
add_filter('render_block', 'custom_excerpt_block_output', 10, 2);
