<?php

class TLAviaCorePopupFields {
    public static function get_popup_fields() {

        $post_types = get_post_types(
            [
                'public'   => true,
                'show_ui'  => true
            ],
            'objects'
        );

        $post_type_options = [];
        foreach ($post_types as $slug => $post_type) {
            if (in_array($slug, ['attachment', 'revision', 'nav_menu_item'])) continue;
            $post_type_options[$post_type->labels->singular_name] = $slug;
        }

        $selected_post_type = !empty($meta['args']['selected_post_type'])
            ? $meta['args']['selected_post_type']
            : 'post';

        // Récupération des posts du CPT choisi
        $post_options = [];
        if (post_type_exists($selected_post_type)) {
            $posts = get_posts([
                'post_type'      => $selected_post_type,
                'posts_per_page' => -1,
                'orderby'        => 'title',
                'order'          => 'ASC',
            ]);
            foreach ($posts as $p) {
                $post_options[$p->post_title] = $p->ID;
            }
        }

        return [
            [
                'type'          => 'tab_container',
                'nodescription' => true
            ],
            [
                'type'          => 'tab',
                'name'          => __( 'Content', 'avia_framework' ),
                'nodescription' => true
            ],
            [
                'name'    => __('Post Type', 'avia_framework'),
                'id'      => 'selected_post_type',
                'type'    => 'select',
                'std'     => 'post',
                'subtype' => $post_type_options,
                'desc'    => __('Choisissez un type de contenu à utiliser', 'avia_framework'),
            ],
            [
                'name'    => __('Élément', 'avia_framework'),
                'id'      => 'selected_post_id',
                'type'    => 'select',
                'std'     => '',
                'subtype' => $post_options,
                'desc' => __('Choisissez un élément du type sélectionné', 'avia_framework'),
            ],
            [
                'name'     => __('Prénom', 'avia_framework'),
                'id'       => 'first_name',
                'type'     => 'input',
                'std'      => '',
                'lockable' => true,
            ],
            [
                'name'     => __('Nom', 'avia_framework'),
                'id'       => 'last_name',
                'type'     => 'input',
                'std'      => '',
                'lockable' => true,
            ],
            [
                'name'     => __('Image', 'avia_framework'),
                'id'       => 'card_image',
                'type'     => 'image',
                'desc'     => __('Choisissez une image pour la carte.', 'avia_framework'),
                'title'    => __('Changer l’image', 'avia_framework'),
                'button'   => __( 'Changer l’image', 'avia_framework' ),
                'lockable' => true,
            ],
            [
                'name'     => __('Description', 'avia_framework'),
                'id'       => 'description',
                'type'     => 'textarea',
                'std'      => '',
                'lockable' => true,
                'desc'     => __('Texte descriptif pour la carte.', 'avia_framework'),
            ],
            [
                'name'     => __('Lien', 'avia_framework'),
                'id'       => 'link_url',
                'type'     => 'input',
                'subtype'  => 'url',
                'std'      => '',
                'lockable' => true,
                'desc'     => __('URL du lien.', 'avia_framework'),
            ],
            [
                'name'     => __('Texte du lien', 'avia_framework'),
                'id'       => 'link_text',
                'type'     => 'input',
                'std'      => __('En savoir plus', 'avia_framework'),
                'lockable' => true,
                'desc'     => __('Texte affiché pour le lien.', 'avia_framework'),
            ],
            [
                'type'          => 'tab_close',
                'nodescription' => true
            ],
            [
                'type'          => 'tab',
                'name'          => __( 'Styling', 'avia_framework' ),
                'nodescription' => true
            ],
            [
                'name'    => __('Ombre portée', 'avia_framework'),
                'id'      => 'box_shadow',
                'type'    => 'select',
                'std'     => '',
                'subtype' => [
                    __('Aucune', 'avia_framework') => '',
                    __('Petite', 'avia_framework') => 'small',
                    __('Moyenne', 'avia_framework') => 'medium',
                    __('Grande', 'avia_framework') => 'large',
                ],
            ],
            [
                'name'    => __('Style de bordure', 'avia_framework'),
                'id'      => 'border_style',
                'type'    => 'select',
                'std'     => 'none',
                'subtype' => [
                    __('Aucune', 'avia_framework') => 'none',
                    __('Fine', 'avia_framework')   => 'thin',
                    __('Moyenne', 'avia_framework')=> 'medium',
                    __('Épaisse', 'avia_framework')=> 'thick',
                ],
            ],
            [
                'name' => __('Couleur de bordure', 'avia_framework'),
                'id'   => 'border_color',
                'type' => 'colorpicker',
                'std'  => '#cccccc',
            ],
            [
                'name' => __('Rayon des coins', 'avia_framework'),
                'id'   => 'border_radius',
                'type' => 'input',
                'std'  => '8px',
                'desc' => __('Exemple : 8px ou 50% pour un cercle', 'avia_framework'),
            ],
            [
                'name'    => __('Couleur de fond', 'avia_framework'),
                'id'      => 'background_color',
                'type'    => 'colorpicker',
                'std'     => '#ffffff',
            ],
            [
                'type'          => 'tab_close',
                'nodescription' => true
            ],
            [
                'type'          => 'tab_container_close',
                'nodescription' => true
            ]
        ];
    }
}
