<?php
/**
 * Admin Page Template
 * Interfaccia di configurazione per n8n Chat Integration
 */

// Previeni accesso diretto
if (!defined('ABSPATH')) {
    exit;
}

// Ottieni le impostazioni salvate
$settings = get_option('n8n_chat_settings', array());

// Salva le impostazioni se il form è stato inviato
if (isset($_POST['n8n_chat_save']) && check_admin_referer('n8n_chat_settings_nonce')) {
    $settings = array(
        'webhook_url' => sanitize_text_field($_POST['webhook_url']),
        'mode' => sanitize_text_field($_POST['mode']),
        'show_welcome_screen' => isset($_POST['show_welcome_screen']),
        'load_previous_session' => isset($_POST['load_previous_session']),
        'default_language' => sanitize_text_field($_POST['default_language']),
        'chat_input_key' => sanitize_text_field($_POST['chat_input_key']),
        'chat_session_key' => sanitize_text_field($_POST['chat_session_key']),
        'enable_streaming' => isset($_POST['enable_streaming']),
        'initial_messages' => sanitize_textarea_field($_POST['initial_messages']),
        'metadata' => sanitize_textarea_field($_POST['metadata']),
        'i18n' => sanitize_textarea_field($_POST['i18n']),
        'webhook_method' => sanitize_text_field($_POST['webhook_method']),
        'webhook_headers' => sanitize_textarea_field($_POST['webhook_headers']),
        'color_primary' => sanitize_text_field($_POST['color_primary']),
        'color_primary_shade_50' => sanitize_text_field($_POST['color_primary_shade_50']),
        'color_secondary' => sanitize_text_field($_POST['color_secondary']),
        'color_white' => sanitize_text_field($_POST['color_white']),
        'color_light' => sanitize_text_field($_POST['color_light']),
        'color_medium' => sanitize_text_field($_POST['color_medium']),
        'color_dark' => sanitize_text_field($_POST['color_dark']),
        'color_user_msg_bg' => sanitize_text_field($_POST['color_user_msg_bg']),
        'color_user_msg_text' => sanitize_text_field($_POST['color_user_msg_text']),
        'color_bot_msg_bg' => sanitize_text_field($_POST['color_bot_msg_bg']),
        'color_bot_msg_text' => sanitize_text_field($_POST['color_bot_msg_text']),
        'border_radius' => sanitize_text_field($_POST['border_radius']),
        'window_width' => sanitize_text_field($_POST['window_width']),
        'window_height' => sanitize_text_field($_POST['window_height']),
        'font_family' => sanitize_text_field($_POST['font_family']),
    );
    
    update_option('n8n_chat_settings', $settings);
    echo '<div class="notice notice-success"><p><strong>Impostazioni salvate con successo!</strong></p></div>';
}

// Helper per ottenere valori con fallback
function get_setting($key, $default = '') {
    global $settings;
    return isset($settings[$key]) ? $settings[$key] : $default;
}
?>

<div class="wrap n8n-chat-admin-wrap">
    <div class="n8n-chat-admin-header">
        <h1>⚡ n8n Chat Integration</h1>
        <p>Configura la tua chat n8n e genera il codice per Elementor</p>
    </div>
    
    <div class="n8n-chat-admin-content">
        <form method="post" action="">
            <?php wp_nonce_field('n8n_chat_settings_nonce'); ?>
            
            <div class="n8n-chat-layout">
                <!-- Colonna Sinistra: Configurazione -->
                <div class="n8n-chat-config">
                    
                    <!-- Sezione Base -->
                    <div class="n8n-chat-section">
                        <h2>🔧 Configurazione Base</h2>
                        
                        <div class="n8n-form-field">
                            <label for="webhook_url">
                                Webhook URL <span class="required">*</span>
                            </label>
                            <input 
                                type="url" 
                                id="webhook_url" 
                                name="webhook_url" 
                                value="<?php echo esc_attr(get_setting('webhook_url')); ?>"
                                placeholder="https://your-n8n-instance.com/webhook/chat"
                                required
                            />
                            <p class="description">L'URL del webhook n8n configurato con il Chat Trigger node</p>
                        </div>
                        
                        <div class="n8n-form-field">
                            <label for="mode">Modalità Chat</label>
                            <select id="mode" name="mode">
                                <option value="window" <?php selected(get_setting('mode', 'window'), 'window'); ?>>
                                    Window (finestra popup)
                                </option>
                                <option value="fullscreen" <?php selected(get_setting('mode'), 'fullscreen'); ?>>
                                    Fullscreen (schermo intero)
                                </option>
                            </select>
                            <p class="description">Window mostra un pulsante toggle, Fullscreen riempie il contenitore</p>
                        </div>
                        
                        <div class="n8n-form-field">
                            <label for="default_language">Lingua Predefinita</label>
                            <input 
                                type="text" 
                                id="default_language" 
                                name="default_language" 
                                value="<?php echo esc_attr(get_setting('default_language', 'en')); ?>"
                                placeholder="en"
                                maxlength="5"
                            />
                            <p class="description">Codice lingua (es. 'it', 'en', 'es', 'de', 'fr')</p>
                        </div>
                        
                        <div class="n8n-checkbox-field">
                            <input 
                                type="checkbox" 
                                id="show_welcome_screen" 
                                name="show_welcome_screen"
                                <?php checked(get_setting('show_welcome_screen'), true); ?>
                            />
                            <label for="show_welcome_screen">Mostra schermata di benvenuto</label>
                        </div>
                        
                        <div class="n8n-checkbox-field">
                            <input 
                                type="checkbox" 
                                id="load_previous_session" 
                                name="load_previous_session"
                                <?php checked(get_setting('load_previous_session', true), true); ?>
                            />
                            <label for="load_previous_session">Carica sessione precedente</label>
                        </div>
                        
                        <div class="n8n-checkbox-field">
                            <input 
                                type="checkbox" 
                                id="enable_streaming" 
                                name="enable_streaming"
                                <?php checked(get_setting('enable_streaming'), true); ?>
                            />
                            <label for="enable_streaming">Abilita streaming responses</label>
                        </div>
                    </div>
                    
                    <!-- Sezione Avanzata (Collapsible) -->
                    <div class="n8n-collapsible-header">
                        <h3>⚙️ Parametri Avanzati</h3>
                        <span class="n8n-collapsible-icon">▼</span>
                    </div>
                    <div class="n8n-collapsible-content">
                        <div class="n8n-form-field">
                            <label for="chat_input_key">Chat Input Key</label>
                            <input 
                                type="text" 
                                id="chat_input_key" 
                                name="chat_input_key" 
                                value="<?php echo esc_attr(get_setting('chat_input_key', 'chatInput')); ?>"
                            />
                            <p class="description">Chiave per l'input della chat nelle richieste</p>
                        </div>
                        
                        <div class="n8n-form-field">
                            <label for="chat_session_key">Chat Session Key</label>
                            <input 
                                type="text" 
                                id="chat_session_key" 
                                name="chat_session_key" 
                                value="<?php echo esc_attr(get_setting('chat_session_key', 'sessionId')); ?>"
                            />
                            <p class="description">Chiave per l'ID della sessione</p>
                        </div>
                        
                        <div class="n8n-form-field">
                            <label for="webhook_method">Webhook Method</label>
                            <select id="webhook_method" name="webhook_method">
                                <option value="POST" <?php selected(get_setting('webhook_method', 'POST'), 'POST'); ?>>POST</option>
                                <option value="GET" <?php selected(get_setting('webhook_method'), 'GET'); ?>>GET</option>
                            </select>
                        </div>
                        
                        <div class="n8n-form-field">
                            <label for="webhook_headers">Webhook Headers (JSON)</label>
                            <textarea 
                                id="webhook_headers" 
                                name="webhook_headers"
                                placeholder='{"Authorization": "Bearer token"}'
                            ><?php echo esc_textarea(get_setting('webhook_headers')); ?></textarea>
                            <p class="description">Headers personalizzati in formato JSON</p>
                        </div>
                    </div>
                    
                    <!-- Messaggi e i18n (Collapsible) -->
                    <div class="n8n-collapsible-header">
                        <h3>💬 Messaggi e Internazionalizzazione</h3>
                        <span class="n8n-collapsible-icon">▼</span>
                    </div>
                    <div class="n8n-collapsible-content">
                        <div class="n8n-form-field">
                            <label for="initial_messages">Messaggi Iniziali (JSON Array)</label>
                            <textarea 
                                id="initial_messages" 
                                name="initial_messages"
                                placeholder='["Ciao! 👋", "Come posso aiutarti?"]'
                            ><?php echo esc_textarea(get_setting('initial_messages')); ?></textarea>
                            <p class="description">Array JSON di messaggi da mostrare all'apertura</p>
                        </div>
                        
                        <div class="n8n-form-field">
                            <label for="i18n">Internazionalizzazione (JSON)</label>
                            <textarea 
                                id="i18n" 
                                name="i18n"
                                rows="8"
                                placeholder='{
  "it": {
    "title": "Assistente",
    "subtitle": "Chiedimi qualsiasi cosa",
    "inputPlaceholder": "Scrivi qui..."
  }
}'
                            ><?php echo esc_textarea(get_setting('i18n')); ?></textarea>
                            <p class="description">Testi personalizzati per lingua</p>
                        </div>
                        
                        <div class="n8n-form-field">
                            <label for="metadata">Metadata (JSON)</label>
                            <textarea 
                                id="metadata" 
                                name="metadata"
                                placeholder='{"userId": "123", "source": "website"}'
                            ><?php echo esc_textarea(get_setting('metadata')); ?></textarea>
                            <p class="description">Metadati personalizzati da inviare con ogni richiesta</p>
                        </div>
                    </div>
                    
                    <!-- Personalizzazione CSS (Collapsible) -->
                    <div class="n8n-collapsible-header">
                        <h3>🎨 Personalizzazione Estetica</h3>
                        <span class="n8n-collapsible-icon">▼</span>
                    </div>
                    <div class="n8n-collapsible-content">
                        <div class="n8n-color-group">
                            <div class="n8n-color-field">
                                <label for="color_primary">Colore Primario</label>
                                <input 
                                    type="text" 
                                    id="color_primary" 
                                    name="color_primary"
                                    value="<?php echo esc_attr(get_setting('color_primary', '#e74c3c')); ?>"
                                    class="n8n-color-picker"
                                />
                            </div>
                            
                            <div class="n8n-color-field">
                                <label for="color_primary_shade_50">Primario Shade 50</label>
                                <input 
                                    type="text" 
                                    id="color_primary_shade_50" 
                                    name="color_primary_shade_50"
                                    value="<?php echo esc_attr(get_setting('color_primary_shade_50', '#f39c12')); ?>"
                                    class="n8n-color-picker"
                                />
                            </div>
                            
                            <div class="n8n-color-field">
                                <label for="color_secondary">Colore Secondario</label>
                                <input 
                                    type="text" 
                                    id="color_secondary" 
                                    name="color_secondary"
                                    value="<?php echo esc_attr(get_setting('color_secondary', '#95a5a6')); ?>"
                                    class="n8n-color-picker"
                                />
                            </div>
                            
                            <div class="n8n-color-field">
                                <label for="color_user_msg_bg">Sfondo Messaggio Utente</label>
                                <input 
                                    type="text" 
                                    id="color_user_msg_bg" 
                                    name="color_user_msg_bg"
                                    value="<?php echo esc_attr(get_setting('color_user_msg_bg', '#e74c3c')); ?>"
                                    class="n8n-color-picker"
                                />
                            </div>
                            
                            <div class="n8n-color-field">
                                <label for="color_user_msg_text">Testo Messaggio Utente</label>
                                <input 
                                    type="text" 
                                    id="color_user_msg_text" 
                                    name="color_user_msg_text"
                                    value="<?php echo esc_attr(get_setting('color_user_msg_text', '#ffffff')); ?>"
                                    class="n8n-color-picker"
                                />
                            </div>
                            
                            <div class="n8n-color-field">
                                <label for="color_bot_msg_bg">Sfondo Messaggio Bot</label>
                                <input 
                                    type="text" 
                                    id="color_bot_msg_bg" 
                                    name="color_bot_msg_bg"
                                    value="<?php echo esc_attr(get_setting('color_bot_msg_bg', '#f1f3f4')); ?>"
                                    class="n8n-color-picker"
                                />
                            </div>
                            
                            <div class="n8n-color-field">
                                <label for="color_bot_msg_text">Testo Messaggio Bot</label>
                                <input 
                                    type="text" 
                                    id="color_bot_msg_text" 
                                    name="color_bot_msg_text"
                                    value="<?php echo esc_attr(get_setting('color_bot_msg_text', '#212529')); ?>"
                                    class="n8n-color-picker"
                                />
                            </div>
                        </div>
                        
                        <div class="n8n-form-field" style="margin-top: 20px;">
                            <label for="border_radius">Border Radius</label>
                            <input 
                                type="text" 
                                id="border_radius" 
                                name="border_radius"
                                value="<?php echo esc_attr(get_setting('border_radius', '0.5rem')); ?>"
                                placeholder="0.5rem"
                            />
                        </div>
                        
                        <div class="n8n-form-field">
                            <label for="window_width">Larghezza Finestra</label>
                            <input 
                                type="text" 
                                id="window_width" 
                                name="window_width"
                                value="<?php echo esc_attr(get_setting('window_width', '400px')); ?>"
                                placeholder="400px"
                            />
                        </div>
                        
                        <div class="n8n-form-field">
                            <label for="window_height">Altezza Finestra</label>
                            <input 
                                type="text" 
                                id="window_height" 
                                name="window_height"
                                value="<?php echo esc_attr(get_setting('window_height', '600px')); ?>"
                                placeholder="600px"
                            />
                        </div>
                        
                        <div class="n8n-form-field">
                            <label for="font_family">Font Family</label>
                            <input 
                                type="text" 
                                id="font_family" 
                                name="font_family"
                                value="<?php echo esc_attr(get_setting('font_family', '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif')); ?>"
                            />
                        </div>
                    </div>
                    
                    <!-- Pulsante Salva -->
                    <div style="margin-top: 30px;">
                        <button type="submit" name="n8n_chat_save" class="n8n-submit-btn">
                            💾 Salva Configurazione
                        </button>
                    </div>
                    
                </div>
                
                <!-- Colonna Destra: Codice Generato -->
                <div class="n8n-chat-output">
                    <div class="n8n-chat-section n8n-code-output">
                        <h2>📋 Codice Generato</h2>
                        <p style="margin-bottom: 15px; color: #6b7280;">
                            Copia questo codice e incollalo in un modulo HTML di Elementor
                        </p>
                        
                        <div class="n8n-code-preview">
                            <button type="button" id="n8n-copy-code" class="n8n-copy-btn">
                                📋 Copia Codice
                            </button>
                            <pre><code id="n8n-generated-code">Il codice verrà generato automaticamente...</code></pre>
                        </div>
                        
                        <div class="n8n-instructions">
                            <h4>📝 Come usare con Elementor:</h4>
                            <ol>
                                <li>Salva la configurazione cliccando il pulsante sopra</li>
                                <li>Copia il codice generato usando il pulsante "Copia Codice"</li>
                                <li>Apri una pagina in Elementor</li>
                                <li>Aggiungi un widget "HTML"</li>
                                <li>Incolla il codice copiato nel widget HTML</li>
                                <li>Aggiorna/Pubblica la pagina</li>
                            </ol>
                        </div>
                    </div>
                </div>
                
            </div>
        </form>
    </div>
</div>
