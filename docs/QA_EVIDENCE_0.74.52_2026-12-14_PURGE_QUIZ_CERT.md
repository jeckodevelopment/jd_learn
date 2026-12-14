# Collaudo Joomla: permesso di purga e recupero PDF con nuova chiave

14 dicembre 2026. Joomla 6.2.2, JD Learn 0.74.52-dev. Solo contenuto sintetico; nessuna modifica in produzione o invio.

## LIFE-01: azione di purga assente per l'operatore senza Delete

1. Creare una copia in bozza separata, quindi usare **Trash** sulla sola copia. Il corso di origine non viene modificato.
2. Come amministratore nel filtro **Trashed**, aprire **Review permanent deletion impact**: una versione e zero iscrizioni; il sistema segnala che l'eliminazione non è consentita per dipendenze, versioni pubblicate o lock. Nessun comando di cancellazione è stato eseguito.
3. Per il solo account sintetico Manager consentire temporaneamente l'ingresso in JD Learn e impostare **Delete = Denied** sul componente. Alla nuova sessione, la bozza cestinata rimane visibile, ma l'azione **Review permanent deletion impact** manca.
4. Tornare come amministratore: ripristinare entrambi i permessi su **Inherited**, disabilitare il Manager e ripristinare la bozza dalla lista corsi. Il filtro **Unpublished** la mostra senza azione di purga. Nessuna eliminazione fisica.

Esito limitato alla visibilità dell'azione con un ruolo effettivo e alla separazione di cestino e ripristino; nessun tentativo fuori dall'interfaccia, né prova di concorrenza sulla purga.

## CERT-08: recupero nativo in un clone con nuova chiave in memoria

Su una copia ulteriore del clone di laboratorio con versione 0.74.52-dev, database loopback dedicato e configurazione mail disabilitata, scegliere un PDF storico sintetico e privo di risorse logo esterne. Verificare che inizialmente sia integro. Cambiando in memoria il segreto del solo processo locale, il servizio rileva che il vecchio asset non è autenticabile. Richiedere la rigenerazione amministrativa nativa con revisione corrente e motivazione; il servizio restituisce un nuovo asset integro. Lettura autorizzata del documento: codice, date, snapshot identità e modello invariati e PDF con lo stesso SHA-256 `18103fbe7534847dacb776d3aa8d683fa61fbe90bc2d049fecee09b301bc0bcf`. Presente l'audit **admin_regenerate**; nessuna email accodata. Il segreto del sito online non è stato cambiato.

Esito limitato al documento senza logo esterno: non attesta recupero di asset storici logo o backup del provider.

## STA-03: scadenza della singola lezione con quiz già aperto senza timer

1. Pubblicare V4 della copia solo per nuove iscrizioni. Impostare timer zero e termine della sola lezione al 14 dicembre 2026 alle 12:30:41 UTC. Come discente sintetico V4 (iscrizione 9), aprire il quiz con 0/1 tentativi, avviare il tentativo e selezionare **Beta**. **Save answers** conferma il salvataggio alle 12:23:30 UTC, senza consegna.
2. Alle 12:30:45 UTC, senza ricaricare la scheda ancora aperta, premere **Save answers** lasciando invariata la risposta sintetica. Il quiz indica **This lesson is no longer available**; opzioni, **Save answers** e **Submit attempt** sono disabilitati. La scelta salvata resta selezionata nella scheda e il tentativo è indicato **Open**, non consegnato.
3. Ricaricando la pagina si vede **403 – This lesson is no longer available**. In **Course enrollments** l'iscrizione V4 è ancora **Active**, **In progress · 0%**, senza completamento, e **Last activity** è invariata alle 12:23:30 UTC. Nessuna prova del contenuto storico della risposta via report amministrativo, né di chiusura del tentativo via Scheduler.

Caso parziale per STA-03: confermato il motivo specifico della chiusura della lezione senza timer, non una scadenza del timer o una revoca dell'account. Non comprende tutte le combinazioni e le due lingue.
