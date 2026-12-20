# PRI-02: esportazione Joomla Privacy e riapplicazione dopo il ripristino

20 dicembre 2026. Solo account e dati sintetici. Esito AC-15/63 su Joomla di prova; nessun dato, token o XML allegato.

## Export nativo su Joomla 6.2.2 / JD Learn 0.74.69-dev

Creata una richiesta Export da Privacy → Requests per il discente QA. La richiesta è apparsa Pending e Joomla ha recapitato la conferma nella casella QA. Eseguito il login del medesimo discente, inviata la conferma e verificato Confirmed nel backend. Export Data ha prodotto XML valido: quattro iscrizioni, due progressi, un tentativo e una risposta, un attestato del titolare, dodici righe di recapito, quattro fatti di storico e otto record di metadati operativi. Il profilo sintetico di controllo non compare nell'XML. Nessuna rimozione sul sito permanente e nessuna modifica a SMTP.

## Isolamento, rimozione e ripristino

Il [verbale precedente](QA_EVIDENCE_0.74.52_2026-12-14_PRIVACY_RETENTION_AND_ASSOCIATIONS.md) documenta export di soggetti distinti, attestato visibile soltanto nell'export del titolare, rifiuto della rimozione non confermata, conservazione dell'attestato e seconda esportazione dopo riuso dell'indirizzo senza dati precedenti.

Nella prova aggiuntiva, sul clone Joomla di laboratorio con JD Learn 0.74.52-dev, preparati due discenti distinti e una richiesta confermata sintetica. Salvata a database arrestato una copia di filesystem e database. Eseguita la rimozione con il modello nativo Joomla; ripristinata la copia in ambiente isolato e verificati nuovamente associazione e risposta prima di riapplicare la stessa richiesta. In entrambe le esecuzioni: identità dissociata con timestamp, risposta oscurata, completamento, voto e versione conservati; record del secondo discente e dell'attestato invariati. Una nuova esecuzione non ha alterato i dati. Zero nuove righe nella coda. La richiesta è stata custodita separatamente per il ripristino; il test non esporta dati o segreti reali e non implica cancellazione immediata dagli archivi né validazione legale della policy. JInstant è risultato accessibile ma non è stato usato per il ripristino: la prova è stata svolta su un clone di laboratorio con accesso al database e ai file.
