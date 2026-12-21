# MAIL-10 — registro di invio e conservazione dei dati personali

**Esito: superato nel perimetro 1.0.0 (`audit_view`, `retention`).** Prova del 21 dicembre 2026 su clone isolato Joomla 6.2.1 / JD Learn 0.74.70-dev, MariaDB; criteri e stato SMTP confrontati col [collaudo MAIL-09](QA_EVIDENCE_2026-12-21_MAIL09_SMTP_RECOVERY.md) sullo stesso runtime. Iscritti, destinatari e contenuti soltanto sintetici; nessuna modifica a sistemi di produzione.

| Prova | Risultato osservato |
| --- | --- |
| Registro e filtri | Vista HTML nativa Joomla eseguita come amministratore: filtro combinato modello + stato restituisce la sola riga attesa; riporta esito e tentativi, maschera il recapito; non espone indirizzo integrale, dettagli SMTP o valori del payload. Lo studente non può aprire la vista. Un claim vecchio ancora `sending` rimane riconoscibile come incerto. |
| Retention configurata e Scheduler | Finestra di collaudo di sette giorni; batch uno. A ciascuna delle prime tre esecuzioni il task redige un solo record terminale vecchio, rispettivamente `sent`, `failed`, `skipped`. Alla quarta, nessuna ulteriore modifica. Restano chiave evento, esito e tentativi; spariscono i dati destinatario, note e autore di riconciliazione e il diagnostico non canonico. Conservato il messaggio diagnostico canonico. |
| Conservazione dei record non eleggibili | Restano intatti il terminale con attività recente nonostante la creazione remota, `pending`, `retry` e `sending` incerto. Le date del fixture isolano età di creazione, ultimo esito e ultimo claim. |
| Privacy Joomla | Il plugin nativo esporta per l’utente sintetico il solo record di consegna di competenza, in metadati senza indirizzo, payload o dettagli SMTP. Una consegna attiva blocca la rimozione; resa terminale sul clone, la rimozione redige i dati personali senza perdere stato e tentativi. |
| Backup e ripristino del clone | Copia a freddo di database, file e configurazione del clone dopo la pulizia; riavvio da copia isolata. La verifica sugli stessi identificativi conferma i tre record già redatti e i record recenti/attivi preservati. La prova Privacy corre anche sulla copia. |

I sette giorni sono un'impostazione di prova, non una durata prescritta al titolare. Il collaudo non approva la policy del sito, il backup dell’hosting o la retention dei log di un fornitore SMTP. Non è stato modificato il core di Joomla.
