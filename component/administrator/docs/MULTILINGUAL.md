# Associazioni multilingua dei corsi

JD Learn implementa `AssociationServiceInterface`/`AssociationServiceTrait` e un `AssociationExtensionHelper` per corsi, profili docente e categorie del catalogo. I collegamenti usano la tabella Joomla `#__associations` nei contesti nativi `com_jlms.item`, `com_jlms.teacher` e `com_categories.item`. Nessuna tabella parallela o modifica al core. Il gestore Associazioni multilingua può elencare corsi e docenti; i collegamenti pubblici dei docenti vengono filtrati per pubblicazione, lingua, accesso e visibilità della categoria. Dal build 0.41.68-dev i selettori includono corsi pubblicati e bozze valide e il gruppo può essere modificato senza riscrivere le versioni didattiche. Il build 0.41.69-dev aggiunge la ricerca locale per titolo o ID. ACL, checkout, lingua, unicità e coerenza dello stato sono sempre verificati; il limite dichiarato è 2000 candidati per lingua. Le modifiche a titolo/categoria restano separate dalle operazioni sul grafo di associazione.

## Configurazione e authoring

1. Installare le lingue sito Joomla necessarie e pubblicare le rispettive lingue contenuto. Attivare il plugin core Sistema - Filtro lingua e la sua opzione Associazioni elementi.
2. Configurare le home page e le voci menu per ciascuna lingua con i gestori nativi. Pubblicare il modulo core Selettore lingua nella posizione del template desiderata.
3. Creare e salvare ciascun corso in bozza nella lingua corretta, con categoria e livelli di accesso Joomla appropriati. `Tutte (*)` identifica un contenuto comune, non una traduzione associabile.
4. Riaprire un corso e scegliere le traduzioni in **Traduzioni del corso**, un campo per lingua. Digitare titolo o ID nel filtro per restringere l'elenco; selezionare il risultato e cancellare il filtro prima di cercare un altro corso. Salvare i collegamenti senza cambiare nello stesso invio titolo o categoria. Le traduzioni possono essere pubblicate in momenti diversi: quelle non pubblicate non compaiono fra i collegamenti pubblici.

Un operatore autorizzato può anche aprire il confronto **Riferimento / Destinazione** in **Componenti → Associazioni multilingua → Corsi (JD Learn)** per un corso pubblicato o non pubblicato. Il confronto non modifica lo stato didattico; ogni editor applica i normali controlli su permessi, checkout, revisione e membri del gruppo.

Il selettore usa campi lista Joomla con titoli e ID, lingua, permessi e checkout; il filtro client-side è soltanto uno strumento di ricerca e non sostituisce i controlli server. Il limite attuale è 2000 candidati per lingua; oltre tale limite il form segnala il problema e non tronca silenziosamente la scelta. Un selettore remoto per cataloghi editoriali oltre tale limite resta da valutare.

La modifica dei collegamenti è consentita anche dopo la pubblicazione, purché l'asset ACL del corso rimanga invariato durante quel salvataggio; salvare prima titolo o categoria se comportano una modifica dell'asset. Il blocco comprende i membri collegati. Cambiare la lingua di un corso associato richiede prima di scollegare il gruppo. Per spostare una traduzione fra gruppi bisogna prima scollegarla dal gruppo precedente; il salvataggio non sottrae corsi ad altri gruppi.

## Autorizzazione e atomicità

Il salvataggio richiede sessione/CSRF del controller nativo, identità corrente non bloccata, `core.edit` oppure `core.edit.own` per ogni corso coinvolto, checkout compatibile e revisione della bozza sorgente. I target devono esistere, avere la lingua dichiarata, essere distinti e non appartenere a un altro gruppo. I membri del vecchio gruppo sono controllati anche quando il form li rimuove. Il campo associazioni non è accettato se il meccanismo core è disabilitato.

Una breve transazione serializza i salvataggi editoriali sulla riga asset del componente e blocca i corsi coinvolti; Per un salvataggio delle associazioni il corso deve già esistere e il suo asset ACL deve rimanere identico (ID, parent, titolo e regole). `CourseTable` conserva l’asset nativo senza riscriverlo quando non cambia: evita così il `LOCK TABLES` di `Asset/Nested::store`, che su MySQL/MariaDB causa commit impliciti. Se l’asset deve cambiare, l’operazione delle associazioni viene rifiutata: salvare prima i metadati separatamente. Il salvataggio core del corso e dei collegamenti sul percorso con asset stabile resta nella stessa transazione. La creazione/spostamento degli asset segue invece il lifecycle nativo Joomla e non viene dichiarata una transazione DDL/tree globale. Non vengono acquisiti questi lock durante la lettura pubblica o la fruizione degli studenti. La revisione ottimistica è quella del corso sorgente: tra modifiche valide effettuate da membri diversi vale l'ordine di serializzazione, come per un gruppo condiviso; non esiste un token di revisione separato del gruppo. Nessuna chiamata di rete nella transazione.

## Navigazione pubblica

Joomla Language Filter e `mod_languages` chiamano l'helper registrato. Per la vista `course` esso restituisce il link alla scheda tradotta, con codice lingua e senza riutilizzare l'Itemid sorgente. Il router nativo seleziona il menu della lingua di destinazione. Ogni lettura verifica visibilità corrente di sorgente e destinazione, pubblicazione, finestre temporali, livello catalogo, categoria e antenati, lingua contenuto pubblicata e relativo accesso. I collegamenti non impiegano la cache statica delle associazioni, per evitare di riusare risultati precedenti dopo modifiche nello stesso processo.

Se manca una traduzione visibile il componente non restituisce quel collegamento: il modulo e il filtro Joomla applicano il fallback nativo alle associazioni menu o alla home della lingua. Lingue sito non installate, home mancanti e lingue non accessibili sono filtrate dal modulo core. Lo stile e l'override del selettore lingua appartengono a `mod_languages`.

Le viste `classroom`, `quiz` e gli altri contesti non espongono associazioni a iscrizioni o tentativi. Ciascun corso tradotto mantiene programma, materiali, iscrizioni, progressi e risultati indipendenti. Il cambio lingua non attribuisce gruppi, non concede accesso al contenuto e non trasferisce completamenti.

## Associazioni e breadcrumb delle schede docente

Le schede docente tradotte si collegano tramite il gestore nativo Associazioni multilingua di Joomla. Il sito mostra il selettore di lingua solo se il profilo sorgente e quello di destinazione sono entrambi visibili nella lingua richiesta; non riutilizza l'Itemid sorgente. Le associazioni usano l'identità `com_jlms.teacher` e non coinvolgono iscrizioni o corsi collegati.

### Navigazione pubblica

Joomla Language Filter e `mod_languages` chiamano l'helper registrato anche per i docenti. Le traduzioni non visibili per stato, lingua, ACL o categoria non vengono esposte; il router nativo seleziona il menu della lingua di destinazione. Le associazioni dei corsi e delle categorie sono descritte sotto.

### Breadcrumb del profilo docente

La scheda pubblica del docente completa il breadcrumb Joomla quando viene raggiunta da un elenco o da una scheda corso. Se la voce menu attiva punta già a quel profilo, la vista non duplica il titolo. L'helper confronta anche l'ultimo elemento già presente nel breadcrumb. Questo incremento copre il dettaglio docente; restano da verificare le combinazioni complete di menu, alias, lingua e route.

## Verifiche e perimetro residuo

La CI predispone corsi e lingue con le API native e installa il pacchetto italiano ufficiale 6.0.0v1 (pagina di provenienza: https://downloads.joomla.org/cms/joomla6-italian/6-0-0-1). Verifica associazioni tramite core, form, input manomessi, account bloccato, ACL target, checkout, gruppi separati, concorrenza fra richieste native, rimozione, pubblicazione, visibilità corrente, modulo lingua, gestore Associazioni, navigazione SEF attiva/disattiva e conservazione al reinstall. Gli esiti effettivi sono quelli delle Actions. Il collaudo manuale del filtro per titolo/ID è documentato in [ASSOCIATION_SEARCH_TEST.md](ASSOCIATION_SEARCH_TEST.md).

Le associazioni delle categorie e le viste dedicate sono aggiunte nella 0.15: vedere CATEGORIES.md. Restano fuori da questo sottoinsieme l'editing delle associazioni per altri oggetti editoriali, il routing completo con alias/breadcrumbs, override lingua end-to-end e collaudo browser/accessibilità. La matrice completa di menu, URL SEF e breadcrumb docente richiede ancora verifica. CORE-07 è riconciliato sul perimetro software nella candidata #1323; CORE-13 rimane parziale. Nessuna equivalenza didattica automatica, benchmark di carico o certificazione della patch Joomla corrente.


CORE-13: il selettore lingua preserva il solo layout `courses` del docente, senza riutilizzare l'Itemid della lingua di partenza. I menu diretti distinguono ID e layout; i test HTTP coprono le due varianti e le traduzioni visibili in entrambe le modalità SEF.

## CORE-06 — personalizzazione delle descrizioni delle variabili email

La guida amministrativa alle variabili dei modelli email usa le chiavi `COM_JLMS_MAIL_TOKEN_*_DESC` nei cataloghi Joomla IT/EN. Personalizzare la descrizione in Sistema → Override lingua (client Amministratore); tipo tecnico e nome del segnaposto non cambiano. I modelli email già salvati e i loro contenuti editoriali non vengono riscritti. Il gate delle chiavi XML controlla anche le opzioni come testo degli elementi, oltre agli attributi.

## CORE-06 — default nativi localizzati e aggiornamenti

I 17 modelli predefiniti registrano chiavi `COM_JLMS_MAIL_DEFAULT_*` per oggetto, testo e HTML nei cataloghi amministrativi IT/EN. Joomla risolve le chiavi nella lingua del destinatario; anteprima e validazione dei segnaposto usano la medesima risoluzione. In Sistema → Modelli email si possono continuare a modificare i contenuti per lingua; gli override lingua sono applicabili alle chiavi dei default. Durante upgrade si convertono soltanto i singoli campi della riga predefinita ancora identici al precedente testo italiano; testi differenti, righe localizzate, parametri, allegati e preferenze restano invariati. Nessun invio SMTP reale implicato dalla CI.

## CORE-07 — verifica delle voci menu corso dedicate

La suite HTTP associa due schede corso pubblicate a voci menu native dedicate, una per lingua. In entrambe le modalità SEF verifica il cambio di lingua in entrambe le direzioni, l'ID del corso e la voce menu di destinazione, senza esporre il corpo della lezione protetta. Gli esiti devono essere acquisiti dalla CI della candidata. La suite categorie verifica anche le voci menu elenco IT/EN, i filtri di catalogo e la traduzione inversa della categoria. Restano da verificare gli esiti automatici sulla candidata e il collaudo dei menu effettivi del sito.
