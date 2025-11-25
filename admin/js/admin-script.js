jQuery(document).ready(function($) {
    'use strict';
    
    // Inizializza color pickers
    $('.n8n-color-picker').wpColorPicker({
        change: function() {
            generateCode();
        },
        clear: function() {
            generateCode();
        }
    });
    
    // Collapsible sections
    $('.n8n-collapsible-header').on('click', function() {
        $(this).toggleClass('active');
        $(this).next('.n8n-collapsible-content').toggleClass('active');
    });
    
    // Genera codice quando cambiano i campi
    $('input, select, textarea').on('input change', function() {
        generateCode();
    });
    
    // Copy to clipboard
    $('#n8n-copy-code').on('click', function() {
        const codeText = $('#n8n-generated-code').text();
        
        // Crea un elemento temporaneo per copiare
        const tempTextarea = document.createElement('textarea');
        tempTextarea.value = codeText;
        document.body.appendChild(tempTextarea);
        tempTextarea.select();
        
        try {
            document.execCommand('copy');
            
            // Feedback visivo
            const $btn = $(this);
            const originalText = $btn.text();
            $btn.text('✓ Copiato!').addClass('copied');
            
            setTimeout(function() {
                $btn.text(originalText).removeClass('copied');
            }, 2000);
        } catch (err) {
            alert('Errore nella copia. Seleziona e copia manualmente il codice.');
        }
        
        document.body.removeChild(tempTextarea);
    });
    
    // Genera il codice inizialmente
    generateCode();
    
    /**
     * Funzione principale per generare il codice embed
     */
    function generateCode() {
        const webhookUrl = $('#webhook_url').val().trim();
        
        if (!webhookUrl) {
            $('#n8n-generated-code').html('<span style="color: #ef4444;">⚠ Inserisci un Webhook URL per generare il codice</span>');
            return;
        }
        
        // Raccogli tutti i parametri
        const config = buildConfigObject();
        const cssVars = buildCSSVariables();
        
        // Genera il codice HTML
        const code = generateEmbedCode(webhookUrl, config, cssVars);
        
        // Mostra il codice con syntax highlighting semplice
        $('#n8n-generated-code').html(escapeHtml(code));
    }
    
    /**
     * Costruisce l'oggetto di configurazione
     */
    function buildConfigObject() {
        const config = {};
        
        // Mode
        const mode = $('#mode').val();
        if (mode && mode !== 'window') {
            config.mode = mode;
        }
        
        // Boolean options
        if ($('#show_welcome_screen').is(':checked')) {
            config.showWelcomeScreen = true;
        }
        if (!$('#load_previous_session').is(':checked')) {
            config.loadPreviousSession = false;
        }
        if ($('#enable_streaming').is(':checked')) {
            config.enableStreaming = true;
        }
        
        // String options
        const defaultLanguage = $('#default_language').val().trim();
        if (defaultLanguage && defaultLanguage !== 'en') {
            config.defaultLanguage = defaultLanguage;
        }
        
        const chatInputKey = $('#chat_input_key').val().trim();
        if (chatInputKey && chatInputKey !== 'chatInput') {
            config.chatInputKey = chatInputKey;
        }
        
        const chatSessionKey = $('#chat_session_key').val().trim();
        if (chatSessionKey && chatSessionKey !== 'sessionId') {
            config.chatSessionKey = chatSessionKey;
        }
        
        // Initial Messages (JSON array)
        const initialMessages = $('#initial_messages').val().trim();
        if (initialMessages) {
            try {
                const messages = JSON.parse(initialMessages);
                if (Array.isArray(messages) && messages.length > 0) {
                    config.initialMessages = messages;
                }
            } catch (e) {
                // Ignora errori JSON
            }
        }
        
        // Metadata (JSON object)
        const metadata = $('#metadata').val().trim();
        if (metadata) {
            try {
                const metaObj = JSON.parse(metadata);
                if (Object.keys(metaObj).length > 0) {
                    config.metadata = metaObj;
                }
            } catch (e) {
                // Ignora errori JSON
            }
        }
        
        // i18n (JSON object)
        const i18n = $('#i18n').val().trim();
        if (i18n) {
            try {
                const i18nObj = JSON.parse(i18n);
                if (Object.keys(i18nObj).length > 0) {
                    config.i18n = i18nObj;
                }
            } catch (e) {
                // Ignora errori JSON
            }
        }
        
        // Webhook Config
        const webhookMethod = $('#webhook_method').val();
        const webhookHeaders = $('#webhook_headers').val().trim();
        
        if (webhookMethod !== 'POST' || webhookHeaders) {
            config.webhookConfig = { method: webhookMethod };
            
            if (webhookHeaders) {
                try {
                    const headers = JSON.parse(webhookHeaders);
                    config.webhookConfig.headers = headers;
                } catch (e) {
                    // Ignora errori JSON
                }
            }
        }
        
        return config;
    }
    
    /**
     * Costruisce le CSS variables
     */
    function buildCSSVariables() {
        const cssVars = {};
        
        // Default values per confronto
        const defaults = {
            'color_primary': '#e74c3c',
            'color_primary_shade_50': '#f39c12',
            'color_secondary': '#95a5a6',
            'color_white': '#ffffff',
            'color_light': '#f8f9fa',
            'color_medium': '#6c757d',
            'color_dark': '#343a40',
            'color_user_msg_bg': '#e74c3c',
            'color_user_msg_text': '#ffffff',
            'color_bot_msg_bg': '#f1f3f4',
            'color_bot_msg_text': '#212529',
            'border_radius': '0.5rem',
            'window_width': '400px',
            'window_height': '600px',
            'font_family': '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif'
        };
        
        // Mapping tra ID campo e nome CSS variable
        const varMapping = {
            'color_primary': '--chat--color-primary',
            'color_primary_shade_50': '--chat--color-primary-shade-50',
            'color_secondary': '--chat--color-secondary',
            'color_white': '--chat--color-white',
            'color_light': '--chat--color-light',
            'color_medium': '--chat--color-medium',
            'color_dark': '--chat--color-dark',
            'color_user_msg_bg': '--chat--color-user-msg-background',
            'color_user_msg_text': '--chat--color-user-msg-text',
            'color_bot_msg_bg': '--chat--color-bot-msg-background',
            'color_bot_msg_text': '--chat--color-bot-msg-text',
            'border_radius': '--chat--border-radius',
            'window_width': '--chat--window-width',
            'window_height': '--chat--window-height',
            'font_family': '--chat--font-family'
        };
        
        // Raccogli solo i valori modificati
        $.each(varMapping, function(fieldId, cssVar) {
            const value = $('#' + fieldId).val();
            if (value && value !== defaults[fieldId]) {
                cssVars[cssVar] = value;
            }
        });
        
        return cssVars;
    }
    
    /**
     * Genera il codice embed completo
     */
    function generateEmbedCode(webhookUrl, config, cssVars) {
        let code = '<!-- n8n Chat Widget -->\n';
        code += '<link href="https://cdn.jsdelivr.net/npm/@n8n/chat/dist/style.css" rel="stylesheet" />\n\n';
        
        // CSS personalizzato se ci sono variabili
        if (Object.keys(cssVars).length > 0) {
            code += '<style>\n  :root {\n';
            $.each(cssVars, function(varName, value) {
                code += '    ' + varName + ': ' + value + ';\n';
            });
            code += '  }\n</style>\n\n';
        }
        
        code += '<script type="module">\n';
        code += '  import { createChat } from \'https://cdn.jsdelivr.net/npm/@n8n/chat/dist/chat.bundle.es.js\';\n\n';
        code += '  createChat({\n';
        code += '    webhookUrl: \'' + webhookUrl + '\'';
        
        // Aggiungi altri parametri di configurazione
        if (Object.keys(config).length > 0) {
            code += ',\n';
            const configEntries = Object.entries(config);
            configEntries.forEach(function([key, value], index) {
                const isLast = index === configEntries.length - 1;
                code += '    ' + key + ': ' + JSON.stringify(value, null, 2).replace(/\n/g, '\n    ');
                if (!isLast) {
                    code += ',';
                }
                code += '\n';
            });
        } else {
            code += '\n';
        }
        
        code += '  });\n';
        code += '</script>';
        
        return code;
    }
    
    /**
     * Escape HTML per visualizzazione
     */
    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, function(m) { return map[m]; });
    }
});
