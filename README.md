# n8n Chat Integration for WordPress

> 🔗 **GitHub Repository**: https://github.com/tazd78/n8n-chat-integration

Un plugin WordPress professionale che permette di integrare facilmente la chat di n8n nel tuo sito con un'interfaccia intuitiva per generare il codice da inserire nei moduli HTML di Elementor.

![Version](https://img.shields.io/badge/version-1.0.0-blue.svg)
![WordPress](https://img.shields.io/badge/WordPress-5.0%2B-blue.svg)
![License](https://img.shields.io/badge/license-MIT-green.svg)

## ✨ Caratteristiche

- 🚀 **Interfaccia Intuitiva**: Configura tutti i parametri della chat n8n da un'unica schermata
- 🎨 **Personalizzazione Completa**: Color pickers per personalizzare l'aspetto della chat
- 📋 **Generazione Automatica**: Il codice viene generato automaticamente e aggiornato in tempo reale
- 📱 **Responsive**: Design moderno e completamente responsive
- 🌍 **i18n Support**: Supporto completo per internazionalizzazione
- ⚡ **Streaming**: Supporto per risposte in streaming
- 💾 **Sessioni Persistenti**: Caricamento automatico delle sessioni precedenti
- 🎯 **Elementor Ready**: Codice ottimizzato per moduli HTML di Elementor

## 📋 Requisiti

- WordPress 5.0 o superiore
- PHP 7.2 o superiore
- Un workflow n8n attivo con Chat Trigger node
- (Opzionale) Elementor per utilizzare il codice generato

## 🔧 Installazione

### Metodo 1: Upload tramite WordPress Admin

1. Scarica il plugin come file ZIP dalle [Releases](https://github.com/tazd78/n8n-chat-integration/releases)
2. Vai su **Plugin > Aggiungi Nuovo** nel tuo admin WordPress
3. Clicca su **Carica Plugin**
4. Scegli il file ZIP e clicca **Installa Ora**
5. Attiva il plugin

### Metodo 2: Upload manuale via FTP

1. Estrai il file ZIP
2. Carica la cartella `n8n-chat-integration` in `/wp-content/plugins/`
3. Attiva il plugin dal menu Plugin in WordPress

## 🚀 Utilizzo

### 1. Configurazione del Plugin

1. Nel menu WordPress, vai su **n8n Chat**
2. Inserisci il **Webhook URL** del tuo workflow n8n
3. Configura i parametri desiderati

### 2. Integrazione con Elementor

1. Salva la configurazione nel plugin
2. Copia il codice generato cliccando **"📋 Copia Codice"**
3. Apri una pagina con Elementor
4. Aggiungi un widget **HTML**
5. Incolla il codice nel widget
6. Aggiorna/Pubblica la pagina

### 3. Configurazione n8n Workflow

Il tuo workflow n8n deve avere:

1. **Chat Trigger Node** all'inizio del workflow
2. **Allowed Origins (CORS)** configurato con il dominio del tuo sito 
3. **Workflow attivo** (pubblicato)

## 📖 Documentazione

Per la documentazione completa, consulta:
- [Guida Rapida](GUIDA-RAPIDA.md)
- [Documentazione n8n Chat](../n8n-chat-documentation.md)
- [Setup GitHub](GITHUB-SETUP.md)

## 🤝 Contributi

Contributi, issues e feature requests sono benvenuti! Sentiti libero di controllare la [pagina issues](https://github.com/tazd78/n8n-chat-integration/issues).

## 📄 Licenza

Questo progetto èrilasciato sotto licenza MIT. Vedi il file [LICENSE](LICENSE) per i dettagli.

## 👨‍💻 Autore

**tazd78**
- GitHub: [@tazd78](https://github.com/tazd78)
- Email: d.sbarra@mamaindustry.com

## 🔗 Link Utili

- [n8n Documentation](https://docs.n8n.io/)
- [n8n Chat Package](https://www.npmjs.com/package/@n8n/chat)
- [Elementor](https://elementor.com/)

## ⭐ Supporto

Se questo plugin ti è utile, considera di lasciare una stella! ⭐

---

**Nota**: Questo plugin richiede un'istanza n8n attiva con un workflow configurato correttamente.
