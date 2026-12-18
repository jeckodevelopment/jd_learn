# Verbale Joomla 0.74.69-dev – Prerequisito e finestre di accesso

18 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia, dati sintetici. Pacchetto 0.74.69-dev, runtime e14f43728cd7559d01b430628f6b2d3cbd8c4d1e. Evidenza supplementare, senza modifica runtime o accettazione piena.

## Percorso tastiera e prerequisito

Un secondo corso sintetico, V1 con un modulo, una lezione testuale richiesta e un approfondimento opzionale con prerequisito sulla prima. Da ospite visibile il solo programma senza contenuto privato. Discente Registered: Enroll and start con Invio, aula a 0%. Nessun link per l'approfondimento bloccato; indicazione con link alla lezione prerequisito. Mark con Invio ha portato il corso a 100%. Next con Invio ha quindi aperto l'approfondimento; Previous era disponibile.

## Scadenza promozionale e didattica

Impostata solo la finestra pubblica già scaduta (17 dicembre 08:00–09:00 UTC): corso rimosso dal catalogo, ma My courses conservava Completed 100% e Review, e la stessa lezione opzionale rimaneva leggibile con l'azione ordinaria.

Ripristinata la finestra pubblica e scaduta soltanto quella didattica: lo stesso discente vedeva lo storico e poteva ancora leggere la lezione opzionale, con «You can read this lesson, but cannot mark it complete outside the course learning window.» e senza pulsante. Un diverso Registered non iscritto non riceveva una CTA dopo login; rimosso il limite didattico, Enroll and start tornava visibile senza essere usato. Il registro mostrava una sola iscrizione Active Completed 100% e nessuna nuova assegnazione del secondo discente. Ripristinate entrambe le finestre, nessuna nuova issue o promozione.

## Revoca tramite modifica del livello Joomla

Sul secondo corso, accesso didattico assegnato al livello Joomla sintetico con Super Users e gruppo di prova; promozionale Public. Il discente solamente Registered vedeva la scheda con avviso di autorizzazione, senza CTA. L'altro discente, Registered e membro del gruppo, vedeva in My courses Classroom available, Review e 100%.

Tolto soltanto il gruppo dal livello, senza toccare account o login: nello stesso browser la scheda conservava 100% ma non offriva più Review, l'aula già visitata normalmente restituiva 403, la scheda promozionale mostrava ancora H1 e avviso. Reinserendo il gruppo nel livello, la stessa lezione e il 100% tornavano senza una nuova autenticazione. Ripristinati Registered nel corso e nell'account (gruppo sintetico rimosso); livello di prova non più referenziato. Nessuna prova di token, proxy o integrazioni esterne.

## Batch corsi con diniego esplicito di categoria

Account sintetico Registered/Manager con gruppo di prova: inizialmente l'elenco corsi rifiutava l'accesso. Con concessione temporanea di sole Access Administration Interface ed Edit State per il gruppo, vedeva i due corsi senza Options o link al roster. A ereditava Edit State e per B la categoria aveva un Denied esplicito verificato riaprendo la configurazione.

Dalla selezione nativa A+B, Trash ha restituito 403 e al reload entrambi erano Published. Lo stesso operatore ha cestinato A solo; il filtro amministrativo Trashed mostrava solo A. Restore → Unpublished → Approve and publish ha ripristinato Published V6, stessa versione e storico iscrizioni invariato. Ripristinate categoria originale e regole Inherited; l'account sintetico è stato rimosso dai gruppi di prova e bloccato. Non è un test ACL Docenti, di autorizzazione generale o di azioni costruite a mano.

## Campo lezione esplicitamente pubblico e opzioni di visualizzazione

Nuovo campo Text con accesso Public nel contesto Joomla Lesson fields in V2. La revisione di pubblicazione riportava Lessons 0/1/0 e una iscrizione V1 da preservare; nessun cambio delle regole. Un discente nuovo in V2 a 0% vedeva etichetta e valore sintetici nella lezione, mentre il discente V1 restava nella propria iscrizione Completed 100%.

Label Hide e Do not automatically display persistevano in amministrazione, ma l'elemento esplicitamente pubblico continuava a mostrare etichetta e valore dopo reload. Campo sintetico ritirato. Difetto limitato alla resa di un campo esplicitamente pubblico, non una deduzione sull'accesso riservato. [#1995](https://github.com/jeckodevelopment/jd_learn/issues/1995#issuecomment-7842641901).
