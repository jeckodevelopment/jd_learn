# CERT-07 — notifica SMTP di attestato disponibile

**Esito: superato nel perimetro 1.0.0 (`notice`, `failure_replay`, AC-57).** Clone Joomla 6.2.1 / JD Learn 0.74.70-dev, MariaDB e account sintetici. Recapito verificato esclusivamente su ricevitore SMTP reale loopback. Usati i form nativi di completamento Joomla, il menu nativo Modelli email e Scheduler.

| Caso | Esito |
| --- | --- |
| Accodamento, lingua e preferenze | Con impostazione globale ON ed ereditarietà, una sola riga a completamento per il discente EN e quello IT, con lingua e variabili canoniche. Con globale OFF o override locale OFF, nessun invio ma completamento e attestato presenti. L'override esplicito ON prevale sul globale OFF. |
| Modello Joomla personalizzato | Variante inglese personalizzata in Modelli email preservata byte per byte nell'aggiornamento effettivo dalla 0.74.67 alla 0.74.70. |
| Guasto SMTP, accesso e ripristino | Il trasporto locale assente produce tre righe `retry` al primo tentativo e rinvio al futuro, senza anticipo. Durante il guasto il discente autenticato raggiunge da Dashboard → I miei attestati il PDF (HTTP 200). Dopo il ripristino tre recapiti reali, ciascuna riga `sent` al secondo tentativo, nessun duplicato. Corpo inglese personalizzato e corpo italiano predefinito verificati. Il link ricevuto conduce dal consueto flusso autenticato all'attestato, HTTP 200 (1584 byte). |
| Esito SMTP incerto | Un quarto messaggio effettivamente ricevuto, ma il salvataggio finale è stato interrotto artificialmente solo sul DB del clone. Riga ancora `sending`; Scheduler non la reinvia. Dopo verifica della ricevuta l'amministratore la riconcilia come `sent`; nessun secondo recapito. Completamenti e seriali dei sei casi invariati. |

La conferma della consegna si basa sui messaggi ricevuti; non si promette exactly-once con esiti ambigui di un trasporto remoto. Nessun indirizzo reale, nessuna modifica in produzione.
