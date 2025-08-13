<?php

if (!defined('ABSPATH')) {
    exit;
}

class TLAviaCoreRender {
    public static function render($atts, $content = '', $shortcodename = '', $meta = '') {
        $atts = shortcode_atts([
            'last_name'       => '',
            'first_name'      => '',
            'card_image'      => '',
            'description'     => '',
            'link_url'        => '',
            'link_text'       => 'En savoir plus',
            'box_shadow'      => '',
            'border_style'    => 'none',
            'border_color'    => '#cccccc',
            'border_radius'   => '8px',
            'background_color'=> '#ffffff',
        ], $atts, $shortcodename);

        // Construction des styles inline depuis les options
        $style = '';

        // Couleur de fond
        if (!empty($atts['background_color'])) {
            $style .= 'background-color:' . esc_attr($atts['background_color']) . ';';
        }

        // Ombre portée
        switch ($atts['box_shadow']) {
            case 'small':
                $style .= 'box-shadow: 0 1px 3px rgba(0,0,0,0.1);';
                break;
            case 'medium':
                $style .= 'box-shadow: 0 4px 6px rgba(0,0,0,0.15);';
                break;
            case 'large':
                $style .= 'box-shadow: 0 8px 20px rgba(0,0,0,0.2);';
                break;
        }

        // Bordure
        if ($atts['border_style'] !== 'none') {
            $width = $atts['border_style'] === 'thin' ? '1px' : ($atts['border_style'] === 'medium' ? '2px' : '4px');
            $style .= 'border:' . $width . ' solid ' . esc_attr($atts['border_color']) . ';';
        }

        // Rayon des coins
        if (!empty($atts['border_radius'])) {
            $style .= 'border-radius:' . esc_attr($atts['border_radius']) . ';';
        }

        ob_start(); 
        ?>
        <div class="tl-avia-card" style="<?= esc_attr($style); ?>">
            <?php if (!empty($atts['card_image'])): ?>
                <div class="tl-avia-card-image">
                    <img src="<?= esc_url($atts['card_image']); ?>" alt="<?= esc_attr(trim($atts['first_name'] . ' ' . $atts['last_name'])); ?>">
                </div>
            <?php endif; ?>

            <div class="tl-avia-card-body">
                <h3 class="tl-avia-card-title">
                    <?= esc_html(trim($atts['first_name'] . ' ' . $atts['last_name'])); ?>
                </h3>

                <?php if (!empty($atts['description'])): ?>
                    <p class="tl-avia-card-description"><?= wp_kses_post($atts['description']); ?></p>
                <?php endif; ?>

                <?php if (!empty($content)): ?>
                    <div class="tl-avia-card-content"><?= wpautop(do_shortcode($content)); ?></div>
                <?php endif; ?>

                <?php if (!empty($atts['link_url'])): ?>
                    <a href="<?= esc_url($atts['link_url']); ?>" class="tl-avia-card-button">
                        <?= esc_html($atts['link_text']); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}
