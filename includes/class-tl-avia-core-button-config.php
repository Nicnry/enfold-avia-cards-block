<?php

class TLAviaCoreButtonConfig {
    public static function get_button_config() {
        return [
            'name' => __("Card Perso", 'avia_framework'),
            'tab' => __('Content Elements', 'avia_framework'),
            'icon' => AviaBuilder::$path['imagesURL'] . 'sc-columns.png',
            'order' => 120,
            'shortcode' => 'tl_card',
            'self_closing' => 'no',
            'base_element' => 'yes',
            'tooltip' => __("Une carte avec image, titre, contenu et bouton", 'avia_framework'),
            'preview' => 'large'
        ];
    }
}
