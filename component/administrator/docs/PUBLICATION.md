**EDGE-02 (0.70.8-dev):** identificativi decimali canonici in anteprima pubblica; le liste dei campioni di lezione verificano anche corso e versione pubblicata corrente, come il download. I test confrontano le impronte delle righe didattiche e degli attestati prima/dopo le anteprime, comprese le richieste rifiutate. Nessun nuovo tipo di lezione pubblica. Il collaudo manuale resta distinto.

# Pubblicazione e catalogo

La prima pubblicazione è disponibile ed è stata confermata dall’utente sul percorso provato. Questa guida descrive l’uso corrente; per funzioni e collaudi mancanti vedere [IMPLEMENTATION_STATUS.md](IMPLEMENTATION_STATUS.md).

## Trascrizioni audio/video nel controllo preliminare

Il controllo preliminare dell'editor avvisa quando una lezione audio o video non dispone di una **trascrizione editoriale** valorizzata: è un miglioramento di accessibilità suggerito e **non un requisito bloccante** per pubblicare. I testi composti solo da spazi o markup HTML senza contenuto significativo equivalgono a una trascrizione assente. L'avviso è aggregato per tipo di lezione anche in presenza di più lezioni.

**Importante:** la trascrizione salvata nel componente non prova la presenza di sottotitoli/caption nel lettore del provider. Le tracce offerte dai provider devono essere verificate separatamente durante il collaudo Joomla e non sono dichiarate assenti dal solo preflight.

## Modalità di sola consultazione e video

In un corso configurato come **Sola consultazione**, una lezione video non richiede una durata misurata né capacità di telemetria/progresso: il corso non assegna completamenti o percentuali. Il preflight editoriale applica la stessa regola della pubblicazione server. Il provider e la sorgente video devono comunque essere validi e configurati secondo la policy del sito; la modalità non aggira i controlli di accesso o di sicurezza del player.

## Filtrare il catalogo per tag

Il catalogo e la pagina di una categoria offrono un selettore dei tag Joomla. Il selettore include soltanto tag pubblicati e accessibili associati a corsi visibili all’utente corrente. Selezionando un tag, la lista conserva i normali controlli di accesso e, nelle categorie, resta limitata al ramo selezionato.

## Anteprima pubblica di una lezione Documento

L’anteprima anonima è disponibile solo se il corso è pubblicato e abilita le anteprime, e la lezione corrente è marcata esplicitamente come anteprima ed è disponibile. Sono supportate le lezioni Testo e Documento; per una lezione Documento vengono elencati e consegnati solo gli allegati pronti, attivi e marcati come anteprima, entro la loro finestra di pubblicazione. Il download passa dal controller di consegna protetta. L’anteprima non crea iscrizioni, progressi, completamenti o attestati. Le lezioni Audio e Video restano escluse dall’anteprima anonima.

## Procedura amministrativa attuale

1. In **Corsi → Nuovo**, compilare titolo, categoria, lingua, descrizione estesa e livelli di catalogo/contenuto. Le bozze incomplete possono essere salvate, ma la prima pubblicazione richiede una descrizione con testo significativo. Il campo Stato è intenzionalmente disabilitato: il salvataggio non pubblica un programma non validato.
2. Scegliere **Salva e apri programma** nell’editor: salva i dati e prepara/riapre la bozza di lavoro. Dal corso già salvato si può anche aprire **Programma** nell’elenco. Se una versione pubblicata contiene materiali, quiz o campi di lezione che non sei autorizzato a copiare, **Modifica programma** non propone la creazione della bozza: un operatore autorizzato deve predisporla. Questo controllo non modifica i permessi di pubblicazione.
3. Aggiungere almeno un modulo e una lezione valida per ciascun modulo. Almeno una lezione del corso deve essere obbligatoria. Salvare ogni operazione.
4. Nella sezione Pubblicazione premere **Pubblica**. Se il workflow configurato offre più transizioni, selezionare quella desiderata ed eseguirla. Il workflow standard mostra direttamente il nome dell’azione sul pulsante. Verificare sia lo Stato del corso sia quello della versione. Una validazione fallita conserva la bozza e mostra un errore; un salvataggio riuscito delle lezioni non equivale alla pubblicazione.
5. Verificare catalogo e scheda con categoria, lingua e livello richiesti, poi la fruizione con un account studente avente il livello contenuto. La preassegnazione non concede tale livello.

Nel riquadro di pubblicazione del programma, lo stato amministrativo del corso (pubblicato, non pubblicato, archiviato o cestinato) è distinto dallo stato della versione didattica mostrato sotto.

Le lezioni non hanno una transizione di pubblicazione indipendente: la versione del programma segue il workflow del corso. Quando il corso è **In revisione**, i salvataggi del programma sono respinti anche lato server; il ritorno alla bozza riapre l’authoring. L’editor a schede, le duplicazioni e la pubblicazione degli aggiornamenti sono disponibili. Il workflow Joomla supporta Bozza, In revisione, Pubblicato e Archiviato. L’archiviazione rimuove il corso dal catalogo, impedisce nuove iscrizioni e blocca la fruizione didattica anche agli iscritti esistenti, inclusi accessi diretti all’aula e mutazioni del progresso (LCM-01, PR #484). La versione didattica pubblicata e gli storici di iscrizione, progresso e attestati restano conservati; la loro consultazione è distinta dalla fruizione. Ripristina corso rende nuovamente visibile la stessa versione senza alterare lo storico. L’adeguamento completo delle transizioni e di tutti gli endpoint resta in LCM-01/LCM-02. La preview editoriale consente di verificare in sola lettura i livelli Joomla selezionati, separando visibilità del catalogo e corrispondenza del livello didattico, senza cambiare identità o iscrizioni. La corrispondenza non garantisce di poter aprire una lezione: contano anche pubblicazione, erogazione, iscrizione e disponibilità della lezione. L’anteprima core include struttura, testo, video, materiali corso disponibili e contenuti Documento/Audio senza effetti persistenti (PR #177/#179 e incremento IMP-03 0.41.77-dev); il collaudo Joomla resta pendente. Restano analisi impatti e migrazioni. Per aggiornare un corso già pubblicato seguire [COURSE_EDITOR.md](COURSE_EDITOR.md). Non modificare lo stato tramite SQL o task generici per aggirare la validazione.

## Diagnostica

Il Programma mostra lo stato del corso e un motivo se il comando non è disponibile:

- Nessuna versione: crearla con il pulsante dedicato.
- Permesso di modifica stato assente: serve `core.edit.state` sull'asset del corso, oltre ai permessi di accesso/authoring.
- Plugin Joomla **Workflow - Pubblicazione** non attivo: un amministratore lo verifica in Sistema → Plugin. Non viene abilitato automaticamente.
- Nessuna transizione: verificare workflow assegnato alla categoria/default, fasi/transizioni pubblicate, opzioni `publishing` 0/1/2 e `core.execute.transition` sull'asset della transizione. Gestione nativa: `administrator/index.php?option=com_workflow&extension=com_jlms.course`.

Il gestore nativo mostra le etichette delle fasi e delle transizioni nella lingua attiva del backend; le chiavi memorizzate, gli identificativi e i permessi del workflow restano invariati.

Se il comando esiste ma fallisce, leggere il messaggio: programma vuoto, configurazione non supportata, materiale non pronto, revisione obsoleta o transizione annullata. Ricaricare prima di riprovare una revisione obsoleta. Per segnalare una nuova regressione registrare versione Joomla/pacchetto, ruolo, categoria/workflow, tipo di lezione, azione e messaggio esatto, senza dati personali o segreti. Un override amministrativo precedente può nascondere nuovi avvisi: confrontarlo con i layout distribuiti.

## Controllo preliminare della bozza

Nella vista **Programma didattico** di una versione in bozza, il riquadro **Controllo preliminare** separa i problemi strutturali bloccanti dagli avvisi facoltativi. Descrizione estesa mancante, assenza di moduli, moduli senza lezioni e materiali non pronti sono blocchi. In modalità formativa deve esistere almeno una lezione obbligatoria accessibile all’avvio; in modalità sola consultazione non devono esserci lezioni obbligatorie o prerequisiti. Per un video tracciato occorre una durata valida tra 1 secondo e 8 ore, rilevata e validata secondo la procedura del provider; non è ordinariamente richiesta una conferma manuale separata. In modalità sola consultazione la mancanza di durata verificata produce invece un avviso. Per i materiali, stato non pronto, scansione non pulita quando obbligatoria, configurazione di anteprima incoerente con le regole del corso e della lezione, o intervallo non valido sono blocchi. Le finestre valide sono ammesse e segnalate come avviso. Riepilogo breve e copertina assenti sono avvisi. Il controllo finale è eseguito dal server in pubblicazione. Per un corso già pubblicato, il salvataggio della copertina e del testo alternativo aggiorna subito scheda e catalogo: non è una modifica didattica da pubblicare. Copertina e dati storici della versione già assegnata restano congelati.

È un controllo rapido, non una promessa che il corso sia pubblicabile: non contatta provider e non restituisce i corpi delle lezioni alla vista. Per le bozze verifica in blocchi limitati anche le lezioni testuali già salvate: testo non vuoto e impostazioni compatibili. Per video e allegati usa i metadati già salvati. Non apre i file e non esegue scansioni nel preflight. Al comando **Pubblica**, `PublicationService` ripete i controlli autorevoli su contenuti, materiali, provider, quiz, permessi, finestre e revisioni; eventuali errori mantengono la bozza. Un avviso non impedisce la pubblicazione.

## Corso di sola consultazione

Nella scheda **Regole didattiche**, scegliere **Sola consultazione** per un corso che offre contenuti da consultare senza attività da completare. Tutte le lezioni devono essere facoltative; il corso deve comunque avere almeno un modulo e una lezione valida per modulo. In questa modalità non sono ammessi quiz, prerequisiti o sequenziamento. La pubblicazione standard mantiene invece l’obbligo di almeno una lezione obbligatoria.

Gli iscritti possono aprire le lezioni autorizzate. JD Learn non attribuisce completamenti, attestati o percentuali di avanzamento; l’aula e la dashboard mostrano che il progresso non si applica. La selezione viene salvata nelle regole della versione didattica, quindi una versione già pubblicata resta invariata. Il corso continua a rispettare account Joomla, livelli di accesso, stato della versione e validazioni di contenuti/materiali. Questa modalità non abilita da sola la consultazione anonima o l’anteprima pubblica.

## Contenuti pubblicabili e limiti

Sono supportate lezioni testo con corpo non vuoto e completamento manuale, video validi e quiz con snapshot valido. La modalità sequenziale delle attività obbligatorie e i prerequisiti espliciti fra lezioni della stessa versione sono supportati, con controllo dei cicli e accesso protetto. Finestre assolute di disponibilità delle lezioni sono supportate dalla 0.41.37-dev (PR #141); il rilascio relativo a giorni dall’avvio dell’iscrizione è implementato nella 0.41.38-dev; richiede una lezione obbligatoria disponibile dal giorno zero e le ammissioni controllano la raggiungibilità rispetto alle scadenze note (CI standard 4/4 e merge completati; collaudo Joomla pendente). Completamento di tutte le attività obbligatorie e attestati restano disattivati; preview di lezione non disponibile; audio/documenti come lezioni autonome e regole avanzate sono descritti nei rispettivi aggiornamenti. Gli allegati a corso/lezione sono supportati se pronti e conformi alla politica di scansione; non vanno confusi con lezioni documento.

Per video esterni serve la politica consenso configurata (`embed`/`site_consent`); il default bloccato impedisce la pubblicazione. Durata dichiarata/confermata fra1secondo e8ore, provider configurato e tracciamento posizione disponibile. Cloudflare richiede metadati remoti coerenti prima dei lock; HTML5 richiede un file pronto. Il quiz deve superare la validazione di QuizSnapshotService. Non tutte le capacità dei provider sono ancora implementate; vedere le rispettive guide.

## Contratto e integrità

POST HTML interno `curriculum.transition`, con token Joomla, `jform[course_id]`, `version_id`, `revision` del corso, `expected_version_revision` e `transition_id`. Non è un endpoint JSON pubblico.

PR #266 / 0.46.0-dev congela anche i campi corso nelle versioni didattiche; la CI standard 4/4 è superata nel run 43196626438 e l’accettazione Joomla resta pendente. Il servizio autorizza e valida parent, revisioni e check-out; acquisisce lock corso → versione. Limiti:1000moduli,5000lezioni, corpo testo massimo1MiB letto in lotti di16. Congela titolo, presentazione, valori visibili dei campi `com_fields` di corso e lezione, regole, struttura e hash dei contenuti; crea una sola edizione default. I valori dei campi corso sono salvati nella versione didattica e non vengono riscritti da successive modifiche editoriali; una nuova pubblicazione ne acquisisce lo stato aggiornato. Versione, puntatore corrente, edizione, associazione e stato workflow cambiano nella stessa transazione. Veto/errori ripristinano i dati. Nessun bypass del plugin Publishing o modifica delle versioni pubblicate.

Ritiro e ripubblicazione della versione corrente non ricreano edizioni né hash/timestamp. Il ritiro dal catalogo resta distinto dai comandi R-03 integrati nella 0.41.9: chiusura ammissioni e sospensione erogazione sono leve indipendenti, ciascuna con motivo e audit. Gli eventi di terze parti devono evitare effetti esterni non transazionali.

## Catalogo e verifiche

Catalogo: `index.php?option=com_jlms&view=courses`; scheda: `index.php?option=com_jlms&view=course&id=ID`. Router/menu/SEF nativi. Richiesti corso e versione corrente pubblicati, disponibilità temporale, livello catalogo, lingua e categoria/antenati pubblicati, accessibili e coerenti. Lookup non autorizzato404. Scheda e programma pubblico non espongono corpi, sorgenti o risposte. Dati personalizzati `private, no-store`.

`tests/joomla-publication.php` verifica servizio, rifiuti, congelamento e rollback; `tests/http-smoke.py` aggiunge nella0.20.1 creazione iniziale dalle form native, editor → programma → versione → modulo → lezione → prima pubblicazione → scheda, oltre a programma vuoto, plugin disabilitato e POST ripetuto. Conserva le precedenti verifiche di ritiro/ripubblicazione. Le prove devono risultare verdi nella CI del build effettivo; non sostituiscono il riscontro sul sito segnalante, tutte le configurazioni/ruoli/provider o l'accettazione completa.

## Confermare l’impatto di un aggiornamento

Per una bozza che aggiorna una versione già attiva, il comando iniziale apre la vista amministrativa `publicationreview` con un riepilogo di differenze e assegnazioni esistenti. Solo la successiva conferma esplicita pubblica. GET non pubblica; POST richiede sessione/token Joomla e ticket di revisione consumabile una volta, con scadenza15minuti. Nessun nuovo endpoint pubblico o cambio dei gruppi.

Il confronto usa chiavi logiche per moduli/lezioni e definizioni/riferimenti per quiz/materiali, ignorando gli ID e le revisioni rigenerati dalla copia. Sostituzioni degli asset dei materiali possono apparire come rimozione e aggiunta. Dettagli limitati alle prime100modifiche per tipo, con conteggi complessivi completi. Corpi, sorgenti e risposte corrette non vengono esposti; query aggregate/batch e hash limitano memoria e accessi. I conteggi delle iscrizioni sono informativi, anche storici; nuove ammissioni nel frattempo non alterano la conferma del programma.

`PublicationService::transition` richiede l’impronta restituita da `updateImpact` quando attiva una bozza di aggiornamento. La verifica è ripetuta sotto i lock corso/versione prima del congelamento. I client interni devono richiedere e confermare il riepilogo; nessuna conferma implicita di aggiornamenti. Cambi a corso, bozza, versione sorgente o contenuti producono un rifiuto. Identità/ACL/transizione/checkout e validazioni didattiche/media vengono ricontrollati. Prima pubblicazione e ritiro/ripubblicazione della medesima versione mantengono il flusso precedente. Il confronto non è un certificato di pubblicabilità e non avvia richieste ai provider.

Gli iscritti mantengono versioni, tentativi, progressi e file assegnati. La migrazione esplicita e l’anteprima interattiva restano nel residuo AUT-04/M02; il recupero storico è disponibile come nuova bozza separata e non chiude l’intero requisito.

## Recuperare un programma storico

Dal Programma → Versioni selezionare una versione storica e usare **Recupera come nuova bozza**. Le altre bozze, la scheda e la pubblicazione corrente e i dati studente restano invariati. La nuova pubblicazione richiede il normale riepilogo/conferma e i controlli dei provider. Contratto, permessi e procedura nella [guida editor](COURSE_EDITOR.md#recuperare-un-programma-storico).

## Soglia video della versione

La pubblicazione verifica che la soglia sia un intero valido in centesimi di percentuale (1–10000), con default90% quando manca nei dati legacy supportati. Il form Regole didattiche usa percentuali con massimo due decimali, senza arrotondamento in virgola mobile. Il riepilogo mostra soglia precedente e nuova quando cambiano; l’impronta include le regole e rifiuta conferme superate. Dopo la pubblicazione, ogni iscrizione continua a usare la soglia della versione assegnata; nessun ricalcolo dei completamenti esistenti.

## Ricerca testuale del catalogo (0.64.1-dev)

Il filtro pubblico cerca in titolo e descrizione usando il testo inserito come sottostringa letterale: il carattere percentuale (`%`), l'underscore (`_`) e il carattere di escape (`!`) non sono operatori wildcard. La query applica `LIKE` con escape esplicito `!` e parametri bindati, mantenendo la proiezione Joomla per lingua, pubblicazione, categorie e livelli di accesso. Non modifica filtri, ordinamenti o lo stato degli utenti. La verifica manuale con titoli simili è registrata in `docs/QA_TESTBOOK.md`.

## Plugin di contenuto nelle viste pubbliche

Le descrizioni pubbliche di corso, docente e categoria passano da `onContentPrepare` dopo aver verificato che il contenuto sia visibile agli ospiti. Per la categoria il contesto è `com_jlms.category`; sono passati solo ID, titolo, categoria e lingua pubblici. Il testo viene filtrato con l’allowlist JD Learn prima e dopo il plugin.

Nell’anteprima pubblica di una lezione testuale, JD Learn esegue `onContentPrepare` soltanto dopo aver verificato visibilità pubblica del corso, versione corrente pubblicata, flag di anteprima della lezione e periodo di disponibilità. Nell’aula l’evento viene eseguito sul testo già filtrato solo dopo l’autorizzazione dell’iscritto e per lezioni non bloccate da prerequisiti o calendario. Le trascrizioni audio e video della lezione disponibile passano dallo stesso evento e vengono nuovamente filtrate dopo i plugin. Il plugin riceve metadati editoriali minimi, senza dati d’iscrizione o dello studente; anche l’output viene filtrato nuovamente. Le lezioni bloccate non vengono inoltrate ai plugin. I valori dei campi aggiuntivi pubblici di tipo Editor per corso e docente passano dallo stesso evento dopo i controlli nativi di accesso/lingua. In aula i campi Editor congelati delle lezioni seguono il medesimo evento solo per lezioni autorizzate e disponibili. Gli altri tipi di campo non vengono interpretati dai content plugin. L'input e l'output restano soggetti all'allowlist HTML. La mappa CORE-11 copre tutte le superfici di preparazione contenuto documentate in questa guida e in AUTHORING.md. Le regressioni Joomla verificano i contesti pubblici di corso/docente/categoria/percorso, la preview lezione e i contenuti d’aula; il gate controlla l’ordine rispetto ad autorizzazione, lingua e disponibilità. Il collaudo manuale con plugin reali resta pendente e separato dall’implementazione.
