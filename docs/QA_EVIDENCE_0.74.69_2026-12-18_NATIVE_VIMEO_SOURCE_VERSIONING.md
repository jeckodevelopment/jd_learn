# Verbale Joomla 0.74.69-dev – Sorgenti Vimeo e versionamento

18 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, dati sintetici. Pacchetto 0.74.69-dev, runtime e14f43728cd7559d01b430628f6b2d3cbd8c4d1e. Evidenza supplementare, senza modifica runtime o accettazione piena.

## Due sorgenti in due versioni

Ufficiale SDK Vimeo abilitato solo per la prova. V4: video obbligatorio con soglia 2%, campione pubblico [1084537](https://vimeo.com/1084537); durata editor 597 s sulla sorgente persistita, player reale 596,458 s. Il primo discente sintetico assegnato alla V4 partiva a 0%. Play ordinario senza seek: circa 9,97 s ancora 0%; dopo pausa circa 14,77–15 s, lezione completata e corso 50% (quiz ancora obbligatorio).

Nella copia V5 cambiati titolo e sorgente alla risorsa pubblica [776515940](https://vimeo.com/776515940). Dopo il primo salvataggio l'anteprima preliminare avvertiva che mancava la durata; riaperta la sorgente persistita, Detect again e Save hanno registrato 162 s e rimosso l'avviso. Confermata la pubblicazione V5 con compare nativo preservando la V4. Dopo reload, il primo discente aveva la stessa sorgente V4 e 50%.

Il secondo discente sintetico con proprio login e nuova assegnazione V5 vedeva solo il player dell'altra sorgente a tempo zero e corso 0%. Durata effettiva 162,4 s; a circa 5,25 s ancora 0% prima della pausa. A 9 s, dopo pausa ordinaria, video completato e corso 50%. Nel registro una sola nuova assegnazione per discente, V4 e V5 entrambe Active 50%, storico V1–V3 invariato. Non è un test su dispositivi simultanei, MP4 nativo privato o equivalenze.

## Provider disabilitato e osservazione durata

Con policy Show player ma plugin Vimeo disabilitato, il video già completato non aveva iframe né azione Mark, mostrava indisponibilità e conservava progresso 50%. Ripristinati Blocked, SDK No, plugin Disabled e uscita dalla sessione sintetica.

Il tentativo di ripetizione del rilevamento su un nuovo riferimento ancora non salvato in V6 ha restituito solo un avviso generico di configurazione non completa, senza riprodurre lo stesso percorso di successo preliminare. L'edit non confermato è stato annullato, V6 è rimasta in bozza e V5 pubblicata invariata. Nessun nuovo difetto confermato e nessuna conclusione per la diversa prova [#1898](https://github.com/jeckodevelopment/jd_learn/issues/1898). MP4 nativo e altri provider non esercitati.

## Conflitto ordinario del quiz in due schede

Stesso discente e login, stesso tentativo 1/2 e stessa scadenza. La scheda A ha salvato Four, la B già aperta ha selezionato Five e tentato Save. B ha mostrato «The attempt changed in another tab. Reload before continuing», mantenuto Five nel form e disabilitato i controlli; nessun esito di salvataggio. Annullando la conferma di Back to the lesson, il form locale e l'avviso sono rimasti. Reload indipendente in A mostrava Four persistito e stessa scadenza; scartato esplicitamente B e riaperto dall'aula, anche B mostrava Four, 1/2. Un solo invio originale, Submitted 1/4, lezione incompleta. Nessuna prova di rete offline, storage o altro dispositivo.

## Etichette, tastiera e pannelli amministrativi IT

Solo Backend Language dell'amministratore sintetico temporaneamente in italiano. In Corsi, «Opzioni Filtro» da tastiera mostrava il filtro «Docente / Seleziona docente»; Nuovo docente mostrava «Foto del docente» e aiuti, senza salvataggio. In Attestati «Torna alla dashboard» funzionava con Invio. In Diagnostica le sezioni «Verifiche di configurazione» e «Recupero massivo degli attestati» erano chiuse inizialmente; il riepilogo di configurazione si apriva con Invio e la lista distingueva Disabilitata/Non configurata/Mai, con indicazioni per operazioni sicure. In Options/Permessi, «Modifica elementi propri» e «Modifica stato» erano leggibili anche per Manager. Nessun permesso cambiato e nessuna deduzione su Locked o sul placeholder Stato dei Percorsi. Ripristinata e verificata la lingua originale.

## Recupero massivo senza documenti

Nella diagnostica inglese desktop il pannello «Bulk certificate recovery» si apriva con Invio. Le prime tre righe di controllo erano allineate (larghezza 300 px, stesso inizio verticale), il motivo occupava la larghezza e i quattro controlli avevano etichette; nessun overflow nel campione. Su archivio sintetico vuoto, la selezione con primo ID 1 mostrava Documents in scope: 0 ma lasciava attiva la conferma. La normale conferma non ha creato job, ma ha restituito «Certificate was changed by another operation. Reload the page and retry.» senza scritture concorrenti; pannello richiuso. Tracciato [#2007](https://github.com/jeckodevelopment/jd_learn/issues/2007), non è un esito positivo del recupero e non sono stati testati invii.
