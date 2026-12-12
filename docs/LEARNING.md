# Iscrizione automatica e aula testo

Nel player video, quando il provider espone tracce lingua interrogabili, l’utente può scegliere i sottotitoli/caption disponibili. La scelta resta nel browser locale e non cambia il completamento. La selezione è disponibile per Vimeo e per eventuali tracce native HTML5; YouTube e Cloudflare Stream mantengono i propri controlli perché gli adapter non espongono l’elenco delle tracce.

Su smartphone l’indice del programma è comprimibile: il contenuto della lezione resta subito raggiungibile e il comando “Mostra programma” apre temporaneamente la navigazione. Desktop mantiene l’indice visibile. La funzione non cambia accessi, stato o progressi.

Per provare il flusso: pubblicare un corso contenente solo lezioni di testo, modalità di iscrizione **automatica**, con almeno una lezione obbligatoria. Un utente Joomla con il livello contenuto corretto apre la scheda e preme **Inizia / Riprendi**. Il login usa com_users e la sessione nativa; il LMS non gestisce password, gruppi commerciali o pagamenti. Su una copia di prova il risultato è verificabile ricaricando e riprendendo con lo stesso account.

## Superficie MVC

| Azione | Metodo / campi | Risultato |
|---|---|---|
| `enrollment.start` | POST HTML, token Joomla, `jform[course_id]`, `jform[idempotency_key]` | Crea o ritrova la frequenza nell’edizione default della versione corrente; redirect interno all’aula |
| `view=classroom&id=ENROLLMENT_ID&lesson_id=LESSON_ID` | GET HTML, sessione Joomla | Programma e un solo corpo lezione, dopo controllo proprietario/parent/accesso |
| `lesson.complete` | POST HTML, token, `jform[enrollment_id]`, `jform[lesson_id]`, `jform[idempotency_key]` | Completa una lezione di testo/documento/audio con conferma esplicita; aggiorna contatori e conclusione; redirect interno |
| `audio.save` | POST JSON, token Joomla, `enrollment_id`, `lesson_id`, `position_ms` | Salva il punto d’ascolto della sola lezione audio autorizzata; non completa attività né aggiorna percentuali; `private, no-store` |
| `lesson.begin` | POST JSON, token Joomla, `enrollment_id`, `lesson_id`, `idempotency_key` | Registra lo stato `started` e aggiorna la destinazione Riprendi per una lezione accessibile; nessun completamento o credito; `private, no-store`. Il browser mostra lo stato di salvataggio e ritenta una sola volta rete/timeout o HTTP 408/429/5xx dopo 500 ms, entro timeout di 8 s, riutilizzando la stessa key; 4xx non transitori non vengono ritentati. PR #187 integrata in 0.41.51-dev; collaudo Joomla pendente. |

Sono task HTML interni; gli endpoint JSON del catalogo dei servizi restano da implementare. Key: 32–64 caratteri alfanumerici/trattino, generata con random_bytes nelle view. Metodo errato 405, token non valido 403, ospite 401, proprietario/parent estraneo 404, vincolo di accesso/finestra 403, conflitto key/payload 409. Non sono accettati user_id, stato, punteggio o percentuali dal browser. Redirect sempre costruiti dal server.

## Controlli di accesso

Il ripristino del livello Joomla non crea una nuova edizione formativa e non azzera la frequenza: l'iscrizione già assegnata conserva storico, edizione e progressi. Una nuova versione pubblicata ha una propria edizione default; ripubblicare la medesima versione non ne crea un'altra. Le coorti e i rinnovi formativi avanzati restano fuori perimetro 1.0.0. I vincoli di lezione restringono l'accesso del corso, non lo ampliano. Un percorso pubblicato non concede i livelli dei corsi associati; le anteprime esplicite sono di sola consultazione.

Con Filtro lingua Joomla attivo, ammissione, ripresa, aula diretta e mutazioni protette richiedono anche l’accesso corrente alla lingua di contenuto; l’iscrizione preassegnata non sostituisce tale diritto. L’approvazione verifica le lingue autorizzate al destinatario, non i diritti linguistici dell’operatore. Una revoca non altera lo storico.

Dalla 0.41.35-dev i prerequisiti espliciti fra lezioni della stessa versione sono controllati in ogni accesso aula e operazione protetta. La 0.41.36-dev integrata dalla PR #138 aggiunge nelle regole di bozza la modalità sequenziale: ogni lezione usa come prerequisito l’attività obbligatoria precedente nell’ordine dei moduli e delle lezioni; la pubblicazione valida il grafo combinato con i collegamenti espliciti e lo congela nella versione. Le attività facoltative non interrompono la catena. Aula e percorsi protetti applicano il blocco prima di esporre contenuti, allegati o player. La PR #141, integrata nella 0.41.37-dev, aggiunge finestre assolute di lezione nel fuso del corso, con messaggio data e protezione lato server di aula, materiali, player e mutazioni. La 0.41.38-dev aggiunge `release_after_days`, calcolato da `enrollment.started_at` (giorni di 24 ore, in UTC); senza avvio la lezione resta bloccata e non espone contenuti. Apertura assoluta e relativa si intersecano; la fine resta esclusiva. L’iscrizione automatica o manuale viene rifiutata se una lezione obbligatoria non può aprirsi prima della più vicina scadenza nota. La pubblicazione richiede almeno una lezione obbligatoria disponibile dal giorno zero. PR #143 integrata, CI standard 4/4 superata; collaudo Joomla pendente.

**Prerequisiti delle lezioni facoltative.** Se il programma è A obbligatoria, B obbligatoria e C facoltativa con prerequisito A, in modalità **Sequenziale** C richiede sia A sia B; in modalità **Libera** richiede solo A, oltre alle proprie condizioni di rilascio. C non diventa un prerequisito automatico delle lezioni successive. Togliere una proposta dall’editor rimuove soltanto la selezione esplicita, non la regola sequenziale della versione pubblicata.

In modalità sequenziale, la creazione di lezioni (testo, video, documento, audio) e quiz propone l’ultima attività obbligatoria nell’ordine dei moduli, ignorando le facoltative e attraversando i moduli vuoti. La scelta resta modificabile: cambiare modulo aggiorna solo una proposta intatta, senza sovrascrivere una selezione esplicita, anche vuota. In modalità libera non viene preimpostato un prerequisito. Il salvataggio valida comunque il grafo sul server; la proposta non scrive dati da sola.

Il servizio ricarica l’utente dal core e chiama `User::clearAccessRights()` per eliminare i livelli/gruppi obsoleti della sessione e le cache statiche Joomla. Verifica account abilitato/attivato, proprietario dell’iscrizione, livello contenuto corrente, categoria/antenati/lingua, versione pubblicata assegnata ed edizione aperta, stato e finestre dell’iscrizione. La visibilità promozionale del corso (stato Joomla, livello catalogo e date di pubblicazione della scheda) non revoca da sola un’iscrizione già valida; la categoria e il livello contenuto restano controlli correnti. Le stesse verifiche precedono ogni replay idempotente. Anche il catalogo aggiorna i livelli prima delle query.

Dalla 0.41.6 integrata (PR #64; CI standard superata), togliere una scheda dal catalogo o terminare la sua pubblicazione non interrompe l’aula di chi è già iscritto e autorizzato; le nuove ammissioni automatiche e manuali continuano invece a richiedere disponibilità editoriale. La 0.41.9 integrata (PR #70) aggiunge i comandi distinti «Chiudi nuove ammissioni» e «Sospendi erogazione», con anteprima, motivo, conferma e audit; la chiusura lascia attiva la fruizione degli iscritti, la sospensione la blocca senza cancellare progressi. Il ripristino di un gruppo restituisce gli stessi progressi; Inizia non riattiva iscrizioni sospese/scadute/annullate e non concede gruppi. Inizia automatico non ammette modalità explicit/approval. Per explicit è disponibile l’ammissione manuale; approval usa richiesta e decisione amministrativa distinte. Una richiesta pending della stessa edizione impedisce nuove ammissioni automatiche e manuali, anche con preassegnazione o dopo cambio modalità. Il catalogo e la scheda mantengono lo stato in attesa; risolvere la richiesta dal roster (per approvare, ripristinare la modalità approval). Nessuna richiesta attribuisce accesso.

## Persistenza, idempotenza e concorrenza

Subject pseudonimo univoco per user_id, risolto tramite upsert prima della transazione didattica. Avvio: lock edizione, unicità subject/edition, eventuale capienza, contatore richiesti derivato dalla versione pubblicata. Nessuna scelta di versione/edizione da parte del client. Lezioni e titoli didattici sono quelli della versione assegnata.

Completamento: primo lock sull’iscrizione, poi ledger di idempotenza; nessun lock sul corso per registrare i progressi. La stessa lezione completata da più schede conta una volta. Tutte le modifiche di progresso/contatori/data e la deduplicazione sono nello stesso commit. La key è legata a utente, azione e hash del payload: riuso con altri dati dà 409. Risposte deduplicate non contengono corpi o dati personali. Il ledger ha scadenza predisposta di 24 ore; la pulizia schedulata non è ancora distribuita, quindi le key non vengono automaticamente riutilizzate.

Percentuale = completate obbligatorie / totale obbligatorie, arrotondata per difetto; opzionali escluse. Il 100% compare con tutti i requisiti soddisfatti e data server di completamento. Lo stato di accesso resta distinto: `status=active`, `completed_at` valorizzata. Replay non modifica la data di conclusione. La prima conferma manuale valorizza `started_at`; il semplice GET non attribuisce attività, tempo o credito e non genera scritture. Il completamento manuale attesta una conferma dello studente, non la lettura o la presenza. Per le lezioni testuali non vengono attribuiti automaticamente attività o tempo di lettura all’apertura. La PR #185 integrata invia, dopo l’apertura di una lezione accessibile, un POST con token per registrare solo lo stato `started` e la destinazione di Riprendi; il GET della pagina resta read-only. La PR #187 usa una chiave di idempotenza per il POST e un solo retry su errore transitorio, con stato di salvataggio visibile; nessun retry su 4xx né funzionamento offline. Non aggiunge credito, percentuale o completamento. Il completamento manuale aggiorna la stessa riga di progresso.

Il player audio ripristina l’ultimo `resume_ms` confermato per coppia iscrizione/lezione. Il browser salva ogni 12 secondi e su pausa, seek e uscita pagina; una chiusura improvvisa può perdere il tratto non confermato. Il servizio rivalida identità, iscrizione/versione, edizione e tipo lezione a ogni scrittura, serializza sull’iscrizione e non tratta la posizione come prova di completamento. La lettura dell’aula usa una query di programma/progressi e un solo corpo selezionato, con limite 5.000 lezioni. HTML filtrato dal core sia nell’authoring sia con filtro anti-XSS alla consegna. Nessun content plugin viene eseguito automaticamente nel testo. View con `private, no-store` e robots noindex/nofollow; configurare Page Cache/CDN esterni per escludere l’aula.

Le regressioni automatiche PRO-04/05/06 (PR #1278) coprono intervalli sovrapposti fra due sessioni con velocità variabile e pausa, arresto del tracking per errori dei quattro provider senza conversione manuale, e completamenti concorrenti testo/video su processi indipendenti con attestato, contatore e notifica unici. Il collaudo su account, SDK, dispositivi e rete reali resta separato.

## Collaudo e limiti

`tests/joomla-learning.php`: processo reale Joomla, utenti fixture core, ownership, parent, retry, revoca/ripristino, account bloccato, sospensione, finestre e capienza/edizione, precisione percentuali e due processi PHP sincronizzati per completamenti duplicati/distinti. `tests/learning-http.py`: login com_users, token, avvio, consultazione, completamento, revoca di gruppo dopo login mantenendo la stessa sessione, ripristino e accesso di altro utente. I risultati effettivi sono nelle Actions della PR; l’esistenza dei test non è un esito.

Il perimetro software approvato di ISC-01/02/04 comprende ammissione singola, stati e precedenza degli accessi. Import CSV, approvazioni articolate e ciclo avanzato restano fuori perimetro come da RELEASE_SCOPE_MATRIX. I collaudi Joomla e la capacità 300/500 sono verifiche separate, non esiti già attestati.


## Ripresa e retry della posizione audio (0.41.52-dev, PR #196)

La richiesta `audio.save` resta un POST JSON protetto da token e controllo proprietario. Se la rete fallisce o il server risponde 408, 429 o 5xx, il client ripete una sola volta la stessa posizione. Errori permanenti vengono mostrati senza loop; una posizione successiva può superare quella fallita. Questo stato serve soltanto alla ripresa e non completa l’attività né modifica la percentuale. Collaudo manuale in [testbook](QA_TESTBOOK.md#pr-196-integrata--retry-del-progresso-audio).


La preferenza velocità video 0.42.0-dev è locale al browser e viene applicata solo se supportata dal singolo player/video; il player non supportato conserva i controlli propri. La telemetria osserva la velocità effettiva e il calcolo della copertura non cambia.

## Trascrizione delle lezioni audio

La lezione audio può includere una trascrizione facoltativa, inserita manualmente dall’autore e separata dal corpo didattico; non viene generata né scaricata automaticamente. L’autore la inserisce nell’editor dedicato del programma; JD Learn applica il filtro HTML Joomla e la conserva nella versione della lezione. Nell’aula compare in un elemento espandibile accessibile, visibile soltanto dopo i controlli di autorizzazione della lezione. I cambiamenti alla trascrizione seguono il normale ciclo di bozza e pubblicazione della versione. Una trascrizione vuota non aggiunge elementi all’aula.

## Alternativa locale alle lezioni video (SCR-08)

Se l'autore ha configurato una lezione alternativa per un video, l'aula propone un link **interno** solo quando il contenuto è disponibile per lo studente nella versione didattica assegnata. Le lezioni alternative sono testo, documento o audio, non rimandi esterni ai video. Il link non viene mostrato per un target programmato, bloccato o assente. L'apertura della lezione usa lo stesso controllo server di iscrizione, categoria, accesso corrente e prerequisiti; non avvia il player esterno. L'attività alternativa non completa automaticamente il video obbligatorio e non modifica i progressi storici. La sua configurazione e i collaudi sono descritti in `docs/VIDEO.md` e `docs/QA_TESTBOOK.md`.

## Schermate illustrative accessibili

Queste illustrazioni schematiche mostrano le aree principali del percorso studente; testi e dati sono fittizi e non sostituiscono una schermata acquisita dal sito installato. Le descrizioni alternative riportano struttura e azioni essenziali.

### Catalogo corsi

![Illustrazione del catalogo corsi con ricerca, filtro categoria e tre schede con collegamento alla scheda del corso.](assets/doc03/learner-catalog.svg)

Il catalogo consente di cercare e filtrare i corsi. Apri la scheda per vedere disponibilità e condizioni; l’iscrizione e l’avanzamento dipendono dai permessi e dalla configurazione del corso.

### Area personale

![Illustrazione dell’area personale con riepilogo dei corsi, attestati, preferenze e azione Riprendi per un corso accessibile.](assets/doc03/learner-dashboard.svg)

L’area personale mostra lo storico del tuo account Joomla. **Riprendi** è disponibile solo quando il corso è attualmente accessibile; non crea un’iscrizione né modifica da solo il progresso.

### Aula

![Illustrazione dell’aula con avanzamento, programma delle lezioni, contenuto corrente e comando di completamento.](assets/doc03/learner-classroom.svg)

Il programma indica le lezioni completate e quella corrente. I comandi disponibili dipendono dal tipo di attività e dalle regole del corso. Il completamento non va dedotto dalla sola apertura della pagina.

## Area personale

La dashboard della formazione, I miei corsi, I miei attestati e Preferenze sono viste menu Joomla autonome. Per ripresa autorizzata, contatori, filtri, storico e attestati consultare [Area personale](LEARNER_DASHBOARD.md). La grafica non cambia il motore didattico, il completamento o la policy di consenso.
