<?php
/**
 * Plugin Name: TL Avia Core
 * Plugin URI: 
 * Description: Plugin manager for avia blocks.
 * Version: 1.0.0
 * Author: Nicnry
 * Author URI: 
 * Text Domain: tlteam
 * Requires at least: 6.8
 * Tested up to: 6.8
 * Requires PHP: 8.0
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Network: false
 */

if (!defined('ABSPATH')) {
    exit;
}

define('TL_AVIA_CORE_VERSION', '1.0.0');
define('TL_AVIA_CORE_PLUGIN_URL', plugin_dir_url(__FILE__));
define('TL_AVIA_CORE_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('TL_AVIA_CORE_PLUGIN_BASENAME', plugin_basename(__FILE__));

class TLAviaCore {
    private static TLAviaCore|null $instance = null;
    
    public static function get_instance(): TLAviaCore {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('plugins_loaded', array($this, 'init'));

        //Register user activation and deactivation hooks
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array('TLAviaCore', 'deactivate'));
        register_uninstall_hook(__FILE__, array('TLAviaCore', 'uninstall'));
    }

    public static function activate() {
        //activate action
    }

    public static function deactivate() {
        //deactivate action
    }

    public static function uninstall() {
        //uninstall action
    }
    
    public function init(){
        $this->init_avia_filters();
        $this->init_enqueue_styles();
    }

    private function tl_avia_core_shortcode_path($paths) {
        $plugin_path = plugin_dir_path(__FILE__) . 'shortcodes/';
        array_unshift($paths, $plugin_path);
        return $paths;
    }

    public function get_tl_avia_core_shortcode_path($paths) {
        return $this->tl_avia_core_shortcode_path($paths);
    }

    private function init_avia_filters() {
        add_filter('avia_load_shortcodes', array($this, 'get_tl_avia_core_shortcode_path'), 15, 1);
    }

    private function tl_core_enqueue_styles() {
        wp_enqueue_style(
            'tl-avia-core-style',
            TL_AVIA_CORE_PLUGIN_URL . 'styles/tl_avia_core_style.css',
            [],
            '1.0.0',
            'all'
        );
    }

    public function get_tl_core_enqueue_styles() {
        return $this->tl_core_enqueue_styles();
    }

    private function init_enqueue_styles() {
        add_action('wp_enqueue_scripts', array($this, 'get_tl_core_enqueue_styles'));
    }


}

function tl_avia_core_init() {
    return TLAviaCore::get_instance();
}

// Initialize the plugin
tl_avia_core_init();
