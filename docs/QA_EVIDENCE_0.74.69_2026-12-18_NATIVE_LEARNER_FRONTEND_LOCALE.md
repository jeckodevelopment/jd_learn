# Verbale Joomla 0.74.69-dev – Preferenza lingua frontend del discente

18 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, dati sintetici. Pacchetto 0.74.69-dev, runtime e14f43728cd7559d01b430628f6b2d3cbd8c4d1e. Evidenza supplementare, senza modifica runtime o accettazione piena.

## Italiano e inglese nello stesso account

Solo Frontend Language del discente sintetico è passata da Use Default a Italiano nel profilo Joomla. Dopo un nuovo normale login il documento mostrava lang=it-it. Nei corsi personali, assegnazione attiva al 20%, completamenti storici al 100%, Riprendi e «Progresso non previsto». L'aula del corso completato mostrava «Materiali» e «Completata» con stato originario; la consultazione mostrava avviso e presentazione del prodotto localizzati; area attestati con «Scarica PDF». Titolo personalizzato in inglese del percorso invariato. Nessuna chiave COM_JLMS_ visibile nelle quattro aree principali del campione.

Ripristinato Use Default per lo stesso account e nuovo login: lang=en-gb, stesso progresso e Resume. Nessuna modifica globale e nessuna traduzione di corsi o equivalenza linguistica attribuita.

## Etichette della consultazione in italiano

Sullo stesso sito in italiano, «In corso», «Progresso non previsto» e «Riprendi» coesistono senza barra di progresso, confermando il solo difetto di presentazione [#2024](https://github.com/jeckodevelopment/jd_learn/issues/2024). Nessun completamento o credito presunto.

## Autore delegato senza pubblicazione o configurazione

Utente sintetico autenticato nel backend con Registered, Manager e un gruppo di prova: ne è stata verificata l'identità. Solo Access Administration Interface ed Edit erano temporaneamente consentiti nel componente; Edit State ed Execute Transition esplicitamente negati; Configure ereditato. La V1 pubblicata del corso di consultazione si apriva in una distinta V2 di lavoro. Un suffisso al testo salvato nella V2 risultava alla riapertura e poi è stato ripristinato; nessuna azione Publish/transition prima o dopo, V1 sempre pubblicata separatamente.

Nel normale editor video si vedeva il riferimento media e la scelta provider disabilitata perché nessun provider era attivo, non credenziali API. La visita ordinaria delle due pagine Joomla note, Options del componente e modifica del plugin Vimeo, restituiva 403 per lo stesso utente, senza richieste create a mano. Ripristinate e riaperte le quattro regole Inherited, tolti Manager e gruppo di prova, utente di nuovo bloccato e solo Registered. Nessuna deduzione su log, valori segreti o altri ruoli.
