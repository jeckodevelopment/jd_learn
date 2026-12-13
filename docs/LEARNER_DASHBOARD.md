# Area personale

Le voci menu Joomla **La mia formazione**, **I miei corsi**, **I miei attestati** e **Preferenze** aprono rispettivamente le viste `dashboard`, `mycourses`, `mycertificates` e `preferences`. Ogni vista è riservata all'account autenticato e attivo, indipendentemente dal livello impostato sulla voce menu. Si consiglia un livello menu per utenti registrati. Non esiste un parametro per selezionare un altro utente: anche aggiungendo `user_id` o `id` alla query si vede esclusivamente lo storico del proprio account Joomla.

## Storico, apprendimento e disponibilità

I miei corsi raggruppa le iscrizioni non iniziate, in corso e completate, con filtro nativo e paginazione Joomla. Il totale riguarda tutte le iscrizioni dell'utente, comprese quelle sospese, annullate o non più accessibili. Il limite per pagina è massimo 50. I gruppi sono quelli della pagina corrente, non conteggi globali distinti. Il filtro GET `filter[progress]` ammette `all`, `not_started`, `in_progress`, `completed`; valori diversi ricadono su `all`.

Il titolo proviene dallo snapshot della versione a cui l'utente è iscritto. Coerentemente con D-09, titolo storico e avanzamento rimangono consultabili quando la scheda viene ritirata o il livello di accesso viene revocato. Non vengono inclusi descrizioni delle lezioni, risorse, URL video, domande, risposte corrette, regole interne, chiavi soggetto o dati di altri utenti.

Lo stato didattico usa `completed_at`, altrimenti attività/contatori persistenti; il solo avvio di un'iscrizione non equivale a un'attività svolta. L'accesso all'aula è un'altra informazione: disponibile, livello insufficiente, lingua non disponibile, iscrizione sospesa/annullata/non attiva, finestra futura/scaduta oppure contenuto non disponibile. Per ogni stato non disponibile, la scheda aggiunge una prossima azione localizzata; l'azione Riprendi/Rivedi appare soltanto quando l'accesso è disponibile:
- lingua non disponibile: cambia lingua o verifica la disponibilità del corso in quella lingua;
- corso non disponibile: chiedi all'amministratore di verificare pubblicazione e disponibilità;
- livello insufficiente: chiedi di controllare il livello di accesso Joomla richiesto;
- iscrizione sospesa: contatta il responsabile per la verifica;
- finestra scaduta: cerca una nuova edizione o chiedi informazioni al responsabile;
- iscrizione annullata: controlla nel catalogo se è possibile inviare una nuova richiesta;
- richiesta in attesa: attendi la decisione, che precede l'accesso alle lezioni;
- finestra futura: riprova dopo l'apertura. Un completamento non riapre una finestra scaduta. Le percentuali seguono la proiezione persistente, con limite99 in assenza di completamento registrato; contatori mancanti o incoerenti non generano una percentuale inventata.

Letture e azioni ricaricano identità e livelli Joomla. Un account bloccato non può consultare questa area. Revoche/ripristini dei gruppi sono visibili anche mantenendo la stessa sessione. Il componente non assegna gruppi e non gestisce vendite o abbonamenti.

Il filtro GET di I miei corsi conserva l'Itemid e la lingua scelti dal router anche quando il browser sostituisce la query dell'azione; non inoltra parametri arbitrari della richiesta. La CI verifica l'invio effettivo del modulo, con SEF attivo/disattivo, da menu dashboard e da catalogo.

## Riprendi e Rivedi

Le azioni compaiono soltanto quando l'aula risulta attualmente disponibile. Il collegamento usa `GET index.php?option=com_jlms&task=enrollment.resume&id=ID_ISCRIZIONE`; ogni altro metodo è rifiutato. È una navigazione in lettura e non richiede un token CSRF: non crea iscrizioni, non consuma tentativi e non attribuisce avanzamento.

`LearningService::resumeTarget` rilegge proprietario, livello del corso, catalogo/categorie/antenati, versione, edizione, stato e finestre dell'iscrizione. Se `last_lesson_id` appartiene alla versione ed è accessibile viene scelto; altrimenti la versione 0.41.5 seleziona la prima attività obbligatoria non completata nell’ordine del programma. Se tutte le attività obbligatorie sono complete, si apre la prima lezione per consentire la revisione. La destinazione viene nuovamente validata. Dalla 0.41.50 (PR #185) l’apertura di una lezione accessibile registra esplicitamente `last_lesson_id` e lo stato `started` via POST con token, senza credito; così Riprendi può usare anche una lezione testo/documento lasciata a metà. Il GET dell’aula rimane senza scritture. CI standard 4/4 superata nel run 42839639601; collaudo manuale Joomla ancora richiesto. Un programma incoerente rimane bloccato. La risposta del task è un redirect nativo all'aula autorizzata, non un JSON con contenuto didattico. I relativi endpoint dell'aula continuano ad applicare i propri controlli.

Una nuova revoca fra la visualizzazione e il clic rifiuta il redirect. Utente anonimo401, account bloccato o fruizione negata403, iscrizione non propria/assente404, ID non valido400, metodo diverso da GET405. Gli errori tecnici non espongono SQL o parametri privati.

Le iscrizioni in lingue diverse sono nello stesso storico. Con Filtro lingua attivo la lingua del corso deve avere pacchetto sito installato, contenuto pubblicato e accessibile; il redirect usa il tag lingua originale, per esempio `it-IT`, senza sostituire l'iscrizione con quella di un corso associato. Con Filtro lingua disattivato è disponibile la lingua dell'interfaccia corrente e i contenuti comuni `*`. Per conservare la pagina personale durante un cambio lingua associare le voci menu con gli strumenti nativi Joomla.

## Ripresa con storico superiore a 50 iscrizioni (0.63.3-dev)

La pagina Riepilogo personale individua l'ultima attività **effettivamente riprendibile**, anche quando le prime 50 iscrizioni con attività recente sono sospese, revocate, archiviate o scadute. La ricerca percorre la cronologia dell'utente in lotti massimi di 50 iscrizioni, interrompendosi al primo risultato consentito, senza caricare tutti i record simultaneamente e senza usare lo stato di iscrizione come prova sufficiente di accesso. Ogni lotto usa la stessa proiezione ACL, lingua, edizione, pubblicazione e finestre già applicata a I miei corsi. Se nessuna attività è accessibile il pulsante Riprendi non compare; il riepilogo numerico riguarda sempre l'intera storia.

## Stato iscrizione nel catalogo (0.63.4-dev)

La scheda del catalogo mostra lo stato dell'**ultima iscrizione** del proprietario per ciascun corso visibile, selezionato lato database prima del limite massimo di 50 corsi per pagina. Non basta prelevare le ultime 50 iscrizioni globali: un utente con molte edizioni di un corso potrebbe non vedere lo stato di iscrizione di un altro corso. La sottoquery è vincolata allo stesso account Joomla della query esterna; ogni risultato passa attraverso i controlli lingua, ACL, pubblicazione, edizione e disponibilità già esistenti. Le iscrizioni di altri account non vengono consultate e lo storico completo rimane disponibile nell'area personale.

## MVC, dati e prestazioni

`DashboardService::query` seleziona soltanto iscrizioni del proprietario, con join coerenti a versione/edizione e proiezione minima dello storico. `cards` costruisce il modello pubblico e carica la visibilità corrente con una query catalogo per lingua presente nella pagina, senza interrogare l'aula o i corpi delle lezioni per ogni riga. `DashboardModel` usa ListModel/Pagination e Form Joomla; `HtmlView`/layout sono sostituibili tramite override. Non ci sono nuove tabelle, migrazioni, lock di lettura condivisi o cache di storico fra utenti.

Risposte `private, no-store`, header `X-Robots-Tag: noindex, nofollow` e metadati robots. Il collegamento dall'aula usa `jlms-classroom-dashboard`. Vedere FRONTEND_CSS.md per tutte le regioni e variabili CSS. Non rimuovere ownership, escaping, controlli sul redirect e intestazioni di riservatezza negli override.

## Collaudo e perimetro residuo

La CI verifica account distinti e vuoto, filtri/paginazione, completamento separato dalla scadenza, sospensione e finestre future, revoche e blocco durante la sessione, ritiro del catalogo, ripresa valida/ID fuori versione, lingue e conservazione al reinstall. Le prove HTTP usano login/menu/form nativi, SEF0/1 e controllano che i GET non cambino progressi o tentativi. Gli esiti effettivi sono quelli delle Actions della PR #16.

Questa prima area personale non include attestati, elenco dettagliato delle attività da correggere/ripetere, richieste di iscrizione, calendario/scadenze con fuso utente o dashboard amministrativa degli iscritti. La disponibilità mostrata è quella ordinaria dell'aula: un quiz già in corso segue ancora il suo endpoint e le regole di grazia esistenti, senza una nuova azione dedicata in questa vista. La sequenza/prerequisiti avanzati restano chiusi. STU-01/STU-03 e CORE-13 rimangono parziali; browser/accessibilità completi, patch corrente Joomla e carico300/500 devono ancora essere collaudati.

## Area personale — Visual-04 (0.73.15-dev)

La dashboard mostra tre contatori delle iscrizioni e il numero degli attestati propri, il corso riprendibile più recente con titolo della lezione se autorizzato, fino a tre corsi da iniziare e due attestati pronti. Le sezioni senza dati non mostrano statistiche inventate. I percorsi personali non sono simulati in assenza di una proiezione dedicata. I miei corsi conserva il filtro validato durante la paginazione e offre cover dello snapshot e docenti pubblicabili soltanto per contenuti accessibili; lo storico resta visibile dopo revoca. I miei attestati presenta una grafica SVG locale, codice e data, distingue PDF disponibile, generazione su richiesta e indisponibilità; non aggiunge una paginazione che il servizio non supporta. Il download controlla di nuovo il proprietario. Preferenze mantiene il consenso facoltativo esplicito, la revoca e i messaggi Joomla; nessuna duplicazione dell'account. Il collaudo AC-140–143 è distinto dalla CI.

I nomi dei docenti in pagina sono risolti per lingua e gruppo di ID; ogni versione conserva ordine, titoli e vincoli dello snapshot. I controlli ACL correnti restano attivi. Per query e verifiche vedere [PERF-04](PERF04_DATABASE_QUERY_PLAN_1.0.0.md).
