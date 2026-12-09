# DOC-06 — Aiuti contestuali per campi e azioni non ovvie

Gli aiuti usano l’attributo `description` delle form native di Joomla e i cataloghi `com_jlms.ini` in italiano e inglese. Restano nel contesto del campo senza dipendere da un tooltip attivabile solo con il mouse. Non cambiano limiti, valori, permessi, azioni, dati o regole di validazione.

| Area | Cosa chiariscono gli aiuti |
|---|---|
| Corso e catalogo | Accesso alla scheda vs accesso ai contenuti, finestre di pubblicazione e didattiche, cronologia Joomla, immagini e SEO, paginazione e ordine iniziale. |
| Lezioni e video | Dipendenze e obbligatorietà, disponibilità, formato del riferimento e durata, consenso provider, directory protetta, ffprobe, limite MP4, modalità di erogazione. |
| Materiali | Destinazione corso/lezione, limiti del file, protezione del download e dipendenze della scansione. |
| Quiz e domande | Soglia, unità, tentativi e significato di zero, tempi, selezione, peso, revisione e visibilità della correzione. |
| Docenti e percorsi | Testo alternativo e immagini decorative, URL, associazione account e ordine dei corsi senza iscrizione automatica. |
| Attestati, email e cronologia | Formato e limiti del PDF, effetto sui documenti già emessi, precedenza della configurazione del corso e conservazione delle revisioni. |
| Conferme amministrative | Anteprima di impatto prima della conferma di operazioni sul corso, modifiche e migrazioni iscrizioni, iscrizione manuale, proroga e revisione del tentativo. Per le altre procedure protette vedere [DOC-07](DOC07_SAFE_OPERATIONS_1.0.0.md). |

Le etichette ovvie e i campi interni non richiedono un duplicato. Le operazioni articolate conservano anche i riepiloghi di impatto e le guide di procedura esistenti. Per i campi ripetibili l’aiuto del gruppo deve rimanere comprensibile anche senza vedere il singolo aiuto di colonna.

L’inventario verificabile in `tests/field-help-doc06.py` include i 13 aiuti già presenti nel corso e 64 nuovi aiuti nelle 14 form/opzioni. Il gate CI verifica il collegamento al campo visibile, la presenza di traduzioni distinte, l’assenza di chiavi orfane o duplicate e la coerenza di esempi e limiti numerici campionati. Il test statico non attesta resa, lettura assistita o comportamento in un sito installato: vedere [QA Testbook](QA_TESTBOOK.md).
