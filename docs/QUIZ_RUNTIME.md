**Concorrenza — PRO-06:** il lock per iscrizione precede la prima lettura coerente e il tentativo esistente resta protetto dal lock puntuale. Slot attivo, storico, risposte e ricerca delle mutazioni leggono senza bloccare intervalli di altre iscrizioni. La chiave globale di avvio è arbitrata dal vincolo univoco e riletta dopo la scrittura per rifiutare riusi incompatibili.

**STA-01–03 — candidata:** il timer espone la scadenza UTC, anche dopo una proroga; il risultato scaduto mostra il motivo temporale oltre al punteggio. Il client distingue finestra didattica, lezione chiusa ed erogazione sospesa dai dinieghi generici, senza riattivare la scheda. Un tentativo a tempo conserva la scadenza quando una finestra di chiusura cambia; senza timer non beneficia di una deroga temporale: la chiusura originaria è conservata nello snapshot delle regole, insieme alle regole del timer. La finestra corrente resta vincolante; per snapshot preesistenti privi del nuovo campo vale la finestra corrente. Le revoche ACL, proprietà, stato corso e prerequisiti restano controlli correnti. I 12 criteri STA sono riconciliati nel registro della candidata; verifica CI completa e collaudo Joomla distinti.

**EDGE-05/08 (0.70.9-dev):** anche un diniego HTTP con risposta HTML o redirect alla sessione arresta il quiz, elimina il payload pendente e la consegna accodata e disabilita i controlli; il messaggio è localizzato. Il quiz senza timer verifica lo stato anche a risposte immutate, senza scritture. Un ACK JSON illeggibile o incompleto su risposta positiva è un risultato incerto: il trasporto ripete soltanto UUID e corpo identici, con massimo quattro tentativi; dopo esaurimento conserva il payload in memoria per il retry. Le risposte non sono salvate in storage locale. Dopo diniego occorre ricaricare; l'accesso è sempre deciso dal server. Test di rete simulati e collaudo multidispositivo reale distinti.

# Quiz per gli studenti — incrementi 0.10–0.13

La pubblicazione tramite workflow Joomla include ora quiz valutativi ed esercitazioni. Il programma deve avere almeno una lezione obbligatoria. Un quiz obbligatorio deve essere valutativo, con soglia positiva; un'esercitazione è facoltativa. I controlli su corso, lingua, categorie della banca, permessi e revisioni precedono la pubblicazione. La configurazione e il manifest del pool entrano nell'hash della versione pubblicata. Modificare una domanda della banca crea una nuova revisione: non cambia il pool già pubblicato.

## Tentativi e valutazione

Dall'aula aprire il quiz. La lettura iniziale mostra regole e disponibilità senza consumare tentativi né mostrare domande. «Inizia un nuovo tentativo» è esplicito. Numero massimo, pausa, soglia esatta, durata e regola di feedback provengono dalla configurazione pubblicata. Zero tentativi significa illimitati; zero secondi significa assenza di limite temporale.

L'avvio blocca la sola iscrizione, controlla il diritto corrente e crea una riga attiva unica per iscrizione/quiz. Più schede riprendono lo stesso tentativo. Il server sceglie il sottoinsieme dal pool esplicito, mescola domande/opzioni se richiesto e salva ordine, testo, opzioni, punti, correzione e regole in snapshot separati. La ripresa legge questi snapshot, senza effettuare una nuova estrazione. Non viene salvato un seed riutilizzabile: sono gli elementi effettivamente estratti a rendere la ripresa riproducibile.

Ogni risposta è un insieme di identificatori opzione appartenenti alla specifica domanda del tentativo. Singola/vero-falso ammettono al massimo un'opzione; multipla fino a20. Insieme esatto o zero punti, nessun credito parziale o negativo; omissioni zero. La percentuale di superamento confronta interi `punti × 10000 >= massimo × soglia`; il migliore si confronta per prodotti incrociati anche se estrazioni diverse hanno massimi differenti. Il risultato non dipende dall'arrotondamento del display.

Il primo superamento completa la lezione; le esercitazioni completano la lezione facoltativa alla consegna. Il contatore del corso e la prima data di completamento vengono aggiornati una sola volta nella stessa transazione. Tentativi successivi inferiori non eliminano il completamento né il migliore. Nessuna assegnazione di gruppi, attestato o invio email avviene in questo flusso.

## Salvataggio, concorrenza e scadenza

Il client richiede JavaScript, salva ogni20secondi e permette il salvataggio esplicito. La conferma riporta l’ora dell’ultimo salvataggio riconosciuto dal server; apertura, ricarica e controlli senza modifiche non la fanno avanzare. **Se l'utente tenta di lasciare la pagina con risposte modificate ma non ancora confermate dal server, o con una mutazione in corso/incerta, il collegamento Torna alla lezione chiede conferma esplicita**. Per altre uscite, il browser può mostrare il proprio avviso tramite `beforeunload`. Dopo una conferma server riuscita l'avviso scompare. I redirect interni dopo consegna/chiusura valida non richiedono la conferma di uscita. L'avviso non può impedire chiusure forzate, crash o spegnimento: nessuna garanzia di salvataggio alla chiusura improvvisa della pagina; lo studente deve attendere conferma. Le risposte non vengono conservate in localStorage, né inviate automaticamente durante l'unload. La consegna chiede conferma ricordando le omissioni.

Avvio e mutazioni usano UUIDv4. Ogni mutazione include revisione del tentativo e hash canonico di operazione/revisione/risposte. Stesso UUID con altro contenuto restituisce409; una revisione obsoleta non sovrascrive l'altra scheda. I retry di rete mantengono UUID e corpo identici. Dopo quattro tentativi di trasporto l'azione rimane incerta e può essere ritentata; un conflitto confermato ferma la scheda e richiede ricaricamento. La consegna definitiva è idempotente. Ogni replay ricontrolla l'accesso prima di leggere il risultato.

La deadline UTC è calcolata e applicata dal server. Il timer visibile usa l'ora server come riferimento ed è soltanto informativo. Al raggiungimento della deadline, la richiesta o il worker chiudono sulle risposte già salvate, ignorando risposte nuove arrivate in ritardo. Chiudere la pagina non sospende il tempo.

La scadenza della finestra didattica dell'iscrizione/edizione vieta nuovi tentativi, ma consente di finire quello già iniziato entro la sua deadline tramite la pagina quiz. Non scavalca inizio futuro, revoca del livello Joomla, blocco account, sospensione iscrizione, chiusura edizione, ritiro del corso/categoria o altra revoca di sicurezza. Anche la lettura dello storico richiede accesso corrente. Il worker può chiudere un tentativo di un account poi bloccato usando esclusivamente risposte già acquisite: non accetta nuove risposte e non concede accessi.

## Feedback e dati protetti

Durante un tentativo aperto non vengono restituiti chiavi, spiegazioni, punti per domanda o hash della correzione. Anche lo storico di un tentativo chiuso nasconde questi dati quando un altro tentativo dello stesso quiz è aperto. Politiche: `never` non rilascia mai correzioni; `pass_or_exhausted` le rilascia dopo un superamento o dopo esaurimento di un limite finito; `after_submit` è ammessa soltanto per esercitazioni. Con tentativi illimitati e nessun superamento il feedback predefinito resta chiuso. Un feedback già visto non può essere reso sconosciuto allo studente: per nuovi test riservati occorre una versione/pool differente.

I template escapano etichette e metadati; prompt e spiegazione sono filtrati dal core prima degli snapshot. Il catalogo non riceve né domande né spiegazioni. Ogni pagina e risposta JSON usa `private, no-store`.

## Servizi e task HTTP

Servizi DI: `QuizSnapshotService` valida/congela il pool; `QuizAttemptService` implementa `state`, `start`, `mutate`, `expireDue`. Tutte le transizioni bloccano iscrizione prima del tentativo; nessuna chiamata esterna avviene nei lock.

| Task `index.php?option=com_jlms&format=json&task=…` | Metodo | Dati oltre alla sessione Joomla |
|---|---|---|
| `quiz.state` | GET / POST | `enrollment_id`, `lesson_id`; `attempt_id` opzionale in GET, obbligatorio con token CSRF in POST |
| `quiz.start` | POST | `enrollment_id`, `lesson_id`, `mutation_id` UUIDv4 e token CSRF |
| `quiz.save` | POST | Come start, più `attempt_id`, `revision`, `answers_json` |
| `quiz.submit` | POST | Come save; il server calcola e chiude |

`answers_json` è una mappa ID domanda snapshot → array ID opzioni; array vuoto cancella una selezione, chiavi omesse lasciano le risposte salvate. Identificativi di domanda della banca non sostituiscono quelli dello snapshot. GET è di sola lettura: non materializza la chiusura. POST con CSRF chiude esclusivamente il tentativo indicato se effettivamente scaduto, senza acquisire risposte nuove. Errori controllati400/401/403/404/405/409/413/422/429; errori imprevisti generici con correlazione, senza SQL, risposte o dati privati nei log. Questi sono task del sito autenticati con sessione: non sono ancora il plugin Joomla Web Services previsto dalla specifica.

Limiti: pool1–200, somma definizioni4MiB controllata con aggregazione SQL prima del caricamento; singola definizione256KiB; risposte512KiB, corpo HTTP1MiB,50.000 mutazioni per tentativo, storico20voci, worker massimo100tentativi. Il runtime non interroga l'intera banca per estrarre. I salvataggi aperti leggono soltanto gli identificatori delle opzioni tramite proiezioni JSON SQL e restituiscono una conferma senza ritrasmettere prompt/opzioni o chiavi di correzione. Questi limiti riducono il lavoro di una richiesta, non costituiscono certificazione di carico300/500studenti.

## Plugin base `task/jlms`

Il pacchetto distribuisce anche `plg_task_jlms`, plugin Joomla Scheduler con routine `jlms.quiz.expire`. È inattivo alla prima installazione: abilitarlo in Sistema → Plugin, quindi creare in Attività pianificate una voce «JD Learn: chiudi quiz scaduti». Parametro `limit`:1–100, default100. Pianificare ad esempio ogni minuto. Usare l'esecuzione CLI/cron nativa Joomla per siti che richiedono elaborazione senza visitatori; il lazy scheduler dipende dalle visite. Nessun job del sito viene creato o modificato automaticamente dall'installer.

La routine seleziona per indice stato/deadline/ID, apre una transazione per tentativo e continua dopo un errore registrando soltanto una correlazione casuale. Il log dell'attività contiene conteggi, senza risposte o identità. Restituisce lo stato nativo OK oppure KNOCKOUT in presenza di errori. Se c'è altro lavoro lo segnala nel log e la successiva esecuzione processa il seguito; dimensionare frequenza/limite sulla coda. Esecuzioni duplicate non duplicano voti o completamento.

Anche con attività inattiva la prima sincronizzazione POST o altra mutazione pertinente applica la scadenza, ma non viene promessa una chiusura in background finché il gestore non configura l'esecuzione. La chiusura può materializzarsi dopo la deadline: la data didattica e le risposte ammesse restano quelle della deadline.

## Limiti e verifica

Il tempo aggiuntivo preventivo e gli avvisi sono descritti in [QUIZ_EXTRA_TIME.md](QUIZ_EXTRA_TIME.md). L’annullamento tracciato è descritto in [QUIZ_CANCELLATION.md](QUIZ_CANCELLATION.md). Le proroghe prima della scadenza sono documentate in [QUIZ_DEADLINE_EXTENSION.md](QUIZ_DEADLINE_EXTENSION.md). Restano rivalutazioni, audit/actionlog/privacy, storico senza entitlement, reporting, paginazione completa dello storico, disponibilità specifica del quiz distinta dalla finestra iscrizione/edizione, plugin Web Services, navigazione/accessibilità approfondita, collaudo browser reale e carico. Nessun proctoring.

La pipeline verifica dominio, database e installazione Joomla6.0.0 con PHP8.3/8.4 e MySQL8.4/MariaDB10.6; esercita avvio/ripresa, CAS/replay, scadenza con orologio controllato, feedback, revoca corrente, due processi concorrenti, dispatch nativo Scheduler, HTTP con login Joomla e upgrade con snapshot/risultati conservati. I test del trasporto JavaScript usano doubles di rete: non equivalgono a collaudo browser o test di carico. I risultati effettivi sono quelli delle Actions della PR, non l'esistenza dei test. La patch Joomla corrente resta da certificare prima della produzione.

## Interfaccia del tentativo

Il riepilogo delle condizioni precede l'avvio. Durante il tentativo la navigazione diretta tra domande conserva le risposte locali; i conteggi delle risposte date e mancanti si aggiornano anche cancellando una scelta. Il riepilogo compare prima della consegna e la conferma esplicita può essere annullata. Lo stato modificato non equivale a salvataggio: attendere conferma del server. Il tempo resta autorevole sul server; il browser non modifica scadenze o punteggi. Dopo la consegna, quando la policy consente il feedback, risposte corrette selezionate, errate selezionate e corrette omesse hanno testo e indicatore distinti, con punti assegnati dal server. Se la policy vieta la revisione o il tentativo è invalidato, le marcature non appaiono. Lo storico mostra lo stato effettivo e mantiene il routing Joomla.

### Cadenza dell’autosalvataggio

Le modifiche alle risposte restano in memoria e sono raggruppate: un salvataggio nominale ogni 20 secondi a scheda attiva (18–22 s, sfalsati tra schede) invia soltanto le risposte modificate. Se nulla è cambiato, il controllo dell’accesso non riscrive le risposte. Il salvataggio esplicito, la consegna, la scadenza e i ritentativi con la stessa mutazione mantengono le proprie regole.
