<?php

function my_theme_enqueue_scripts() {
    $theme_uri = get_template_directory_uri();
    wp_enqueue_style('theme-style', get_stylesheet_uri());
    wp_enqueue_script( 'theme-script', $theme_uri . '/js/script.js', array(), '1.0', true );
}

add_action('wp_enqueue_scripts', 'my_theme_enqueue_scripts');

function my_theme_get_hero_description() {
    $hero_id = get_queried_object_id();
    return get_post_meta( $hero_id, 'heroDescription') ?:
     'Odkryj smak prawdziwej kawy w wyjątkowym miejscu. Palone na miejscu ziarna z najlepszych plantacji.';
}

function my_theme_get_aboutus_text() {
    $aboutus_id = get_queried_object_id();
    return get_post_meta( $aboutus_id, 'aboutusText') ?:
     '<p>Wierzymy, że kawa to coś więcej niż tylko kofeina.</p>
     <p>Nasza przygoda zaczęła się z prostej miłości do aromatu świeżo palonych ziaren i chęci stworzenia miejsca, w którym każdy poczuje się jak u dobrego przyjaciela.</p>';
}

function my_theme_get_aboutus_text2() {
    $aboutus_id = get_queried_object_id();
    return get_post_meta( $aboutus_id, 'aboutusText2') ?:
     '<ul class="aboutusText2">
        <li>Przygotujemy dla Ciebie kawę taką, jaką lubisz.</li>
        <li>Starannie wybieramy dostawców, dbając o to, by każda filiżanka opowiadała historię regionu, z którego pochodzi.</li>
        <li>Jesteśmy dumni, że tworzymy społeczność miłośników dobrego smaku.</li>
     </ul>';
}