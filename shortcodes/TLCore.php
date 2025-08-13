<?php
if( ! defined( 'ABSPATH' ) ) {  exit;  }

function tl_load_class_override( $class, $file ) {
    if ( ! class_exists( $class, false ) ) {
        $theme_file = get_stylesheet_directory() . '/shortcodes/' . $file;
        $parent_theme_file = get_template_directory() . '/shortcodes/' . $file;

        if ( file_exists( $theme_file ) ) {
            require_once $theme_file;
        } elseif ( file_exists( $parent_theme_file ) ) {
            require_once $parent_theme_file;
        } else {
            require_once TL_AVIA_CORE_PLUGIN_PATH . 'includes/' . $file;
        }
    }
}

tl_load_class_override( 'TLAviaCoreButtonConfig', 'class-tl-avia-core-button-config.php' );
tl_load_class_override( 'TLAviaCorePopupFields', 'class-tl-avia-core-popup-fields.php' );
tl_load_class_override( 'TLAviaCoreRender', 'class-tl-avia-core-render.php' );

if( ! class_exists( 'TLCore', false ) )
{
    class TLCore extends aviaShortcodeTemplate
    {
        public function __construct( \AviaBuilder $builder )
        {
            parent::__construct( $builder );
        }

        protected function shortcode_insert_button()
        {
            $this->config = array_merge($this->config, TLAviaCoreButtonConfig::get_button_config());
        }

        protected function popup_elements()
        {
            $this->elements = TLAviaCorePopupFields::get_popup_fields();
        }

        public function shortcode_handler($atts, $content = '', $shortcodename = '', $meta = '')
        {
            return TLAviaCoreRender::render($atts, $content, $shortcodename = '', $meta = '');
        }
    }
}
