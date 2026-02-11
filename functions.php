<?php
/**
 * MyTheme - Fonctions du thème
 *
 * Enregistre les Custom Post Types et zones de widgets du thème.
 */

function mytheme_register_randonnees_cpt() {

    $labels = array(
        'name'               => __('Randonnées', 'mytheme'),
        'singular_name'      => __('Randonnée', 'mytheme'),
        'menu_name'          => __('Randonnées', 'mytheme'),
        'name_admin_bar'     => __('Randonnée', 'mytheme'),
        'add_new'            => __('Ajouter', 'mytheme'),
        'add_new_item'       => __('Ajouter une randonnée', 'mytheme'),
        'new_item'           => __('Nouvelle randonnée', 'mytheme'),
        'edit_item'          => __('Modifier la randonnée', 'mytheme'),
        'view_item'          => __('Voir la randonnée', 'mytheme'),
        'all_items'          => __('Toutes les randonnées', 'mytheme'),
        'search_items'       => __('Rechercher des randonnées', 'mytheme'),
        'not_found'          => __('Aucune randonnée trouvée.', 'mytheme'),
        'not_found_in_trash' => __('Aucune randonnée dans la corbeille.', 'mytheme'),
    );

    register_post_type('randonnee', array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => array('slug' => 'randonnee'),
        'menu_icon'          => 'dashicons-portfolio',
        'menu_position'      => 5,
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'custom-fields'),
        'show_in_rest'       => true,
    ));
}

add_action('init', 'mytheme_register_randonnees_cpt');

/**
 * Enregistrer la taxonomie "difficulté" pour le CPT "randonnée"
 */
function my_theme_register_difficulty_taxonomy() {
    register_taxonomy(
        'difficulte',
        ['randonnee'],
            [
            'labels' => [
                'name' => 'Difficultés',
                'singular_name' => 'Difficulté',
            ],
            'public' => true,
            'hierarchical' => true,
            'show_admin_column' => true,
            'rewrite' => ['slug' => 'difficultes'],
        ]
    );
}
add_action('init', 'my_theme_register_difficulty_taxonomy');