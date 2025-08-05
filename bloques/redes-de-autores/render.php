<?php
$term = get_queried_object()->term_id ?? null;
if ( ! $term ) return '';

$autor = pods( 'autor', $term );
if ( ! $autor ) return '';

$twitter = $autor->field( 'twitter' );
$bluesky = $autor->field( 'bluesky' );

if ( ! $twitter && ! $bluesky ) return '';

// Inicia el contenedor
echo '<div class="redes-autor" style="display: flex; gap: 10px; align-items: center;">';

if ( $twitter ) {
    echo sprintf(
        '<a href="https://twitter.com/%1$s" class="twitter-follow-button" data-show-count="false">Sigue a @%1$s</a>
        <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>',
        esc_attr($twitter)
    );
}

if ( $bluesky ) {
    echo sprintf(
        '<a href="https://bsky.app/profile/%1$s" target="_blank" class="bsky-button" style="display: inline-flex; align-items: center; text-decoration: none;">
            <img src="https://mundoobrero.es/wp-content/uploads/2025/08/32px-Bluesky_butterfly-logo.svg_.png" alt="Bluesky" class="bsky-icon" style="width: 16px; height: 16px; margin-right: 6px;">
            Seguir en Bluesky
        </a>',
        esc_attr($bluesky)
    );
}

echo '</div>';

