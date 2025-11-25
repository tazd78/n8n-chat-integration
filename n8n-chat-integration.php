<?php
/**
 * Plugin Name: n8n Chat Integration
 * Plugin URI: https://github.com/yourusername/n8n-chat-integration
 * Description: Integra facilmente la chat di n8n nel tuo sito WordPress con un'interfaccia per generare il codice per Elementor
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://yourwebsite.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: n8n-chat-integration
 */

// Previeni accesso diretto
if (!defined('ABSPATH')) {
    exit;
}

// Definisci costanti del plugin
define('N8N_CHAT_VERSION', '1.0.0');
define('N8N_CHAT_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('N8N_CHAT_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Classe principale del plugin
 */
class N8N_Chat_Integration {
    
    /**
     * Costruttore
     */
    public function __construct() {
        // Hook per attivazione plugin
        register_activation_hook(__FILE__, array($this, 'activate'));
        
        // Hook per menu admin
        add_action('admin_menu', array($this, 'add_admin_menu'));
        
        // Hook per registrare le impostazioni
        add_action('admin_init', array($this, 'register_settings'));
        
        // Hook per caricare assets admin
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
    }
    
    /**
     * Attivazione plugin
     */
    public function activate() {
        // Imposta opzioni di default se non esistono
        if (get_option('n8n_chat_settings') === false) {
            $default_settings = array(
                'webhook_url' => '',
                'mode' => 'window',
                'show_welcome_screen' => false,
                'load_previous_session' => true,
                'default_language' => 'en',
                'chat_input_key' => 'chatInput',
                'chat_session_key' => 'sessionId',
                'enable_streaming' => false,
                'initial_messages' => '',
                'metadata' => '',
                'i18n' => '',
                'webhook_method' => 'POST',
                'webhook_headers' => '',
                // CSS Variables
                'color_primary' => '#e74c3c',
                'color_primary_shade_50' => '#f39c12',
                'color_secondary' => '#95a5a6',
                'color_white' => '#ffffff',
                'color_light' => '#f8f9fa',
                'color_medium' => '#6c757d',
                'color_dark' => '#343a40',
                'color_user_msg_bg' => '#e74c3c',
                'color_user_msg_text' => '#ffffff',
                'color_bot_msg_bg' => '#f1f3f4',
                'color_bot_msg_text' => '#212529',
                'border_radius' => '0.5rem',
                'window_width' => '400px',
                'window_height' => '600px',
                'font_family' => '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
            );
            update_option('n8n_chat_settings', $default_settings);
        }
    }
    
    /**
     * Aggiungi menu admin
     */
    public function add_admin_menu() {
        add_menu_page(
            'n8n Chat Integration',
            'n8n Chat',
            'manage_options',
            'n8n-chat-integration',
            array($this, 'render_admin_page'),
            'dashicons-format-chat',
            30
        );
    }
    
    /**
     * Registra le impostazioni
     */
    public function register_settings() {
        register_setting('n8n_chat_settings_group', 'n8n_chat_settings');
    }
    
    /**
     * Carica assets admin
     */
    public function enqueue_admin_assets($hook) {
        // Carica solo nella nostra pagina admin
        if ($hook !== 'toplevel_page_n8n-chat-integration') {
            return;
        }
        
        // CSS
        wp_enqueue_style(
            'n8n-chat-admin-style',
            N8N_CHAT_PLUGIN_URL . 'admin/css/admin-style.css',
            array(),
            N8N_CHAT_VERSION
        );
        
        // JS
        wp_enqueue_script(
            'n8n-chat-admin-script',
            N8N_CHAT_PLUGIN_URL . 'admin/js/admin-script.js',
            array('jquery', 'wp-color-picker'),
            N8N_CHAT_VERSION,
            true
        );
        
        // Color picker
        wp_enqueue_style('wp-color-picker');
    }
    
    /**
     * Renderizza la pagina admin
     */
    public function render_admin_page() {
        // Verifica permessi
        if (!current_user_can('manage_options')) {
            wp_die(__('Non hai i permessi per accedere a questa pagina.', 'n8n-chat-integration'));
        }
        
        // Include il template della pagina admin
        include N8N_CHAT_PLUGIN_DIR . 'admin/admin-page.php';
    }
}

// Inizializza il plugin
new N8N_Chat_Integration();
