# Gestione dei corsi

## Anteprime pubbliche delle lezioni

In **Programma → Regole didattiche**, il corso può abilitare le anteprime pubbliche. La scelta vale per la versione in bozza; in ogni lezione Testo l’autore può poi attivare **Disponibile come anteprima pubblica**. L’opzione non è prevista per Video, Documento, Audio o quiz. La pubblicazione rifiuta le lezioni marcate quando la funzione del corso è disabilitata.

La scheda pubblica mostra un link alle sole lezioni Testo selezionate della versione attiva. La vista è read-only, non crea iscrizioni, progressi o tentativi e non rende pubblici gli allegati della lezione. L’endpoint rivalida corso pubblico, versione corrente, selezione e disponibilità della lezione a ogni richiesta. Le anteprime sono noindex. La procedura di verifica è nel [testbook](../../../docs/QA_TESTBOOK.md#imp-02--anteprime-pubbliche-esplicite-delle-lezioni-di-testo-edge-02--isc-04).

## Anteprima editoriale

Dal programma aprire **Anteprima editoriale** per leggere il testo e navigare il corso con una selezione simulata dei livelli di accesso. Le lezioni video possono essere riprodotte in sola lettura: l’endpoint verifica nuovamente i permessi dell’editor e non crea iscrizioni, sessioni, tentativi o progressi. I video esterni rispettano la policy privacy configurata; la consegna dei video HTML5 locali resta protetta e limitata a editor con permesso sui materiali. Dalla 0.41.47-dev, le lezioni Documento mostrano gli allegati pronti e le lezioni Audio consentono la riproduzione MP3/OGG e l’apertura degli allegati, sempre senza registrare attività. Le interazioni quiz restano non simulate. Per la procedura di prova vedere [testbook progetto](../../docs/QA_TESTBOOK.md#imp-03--preview-editoriale-di-documenti-e-audio-04147-dev).

Nella scheda Materiali di una versione in bozza, **Collega materiale esistente** riusa un file caricato in un altro ambito del corso senza creare una nuova copia. Il collegamento è limitato alla stessa bozza e non modifica gli asset o le versioni già pubblicate. Le istruzioni sono in [Materiali protetti](../../../docs/MATERIALS.md).

## Modificare i dati del corso

Aprire Corsi → Modifica, cambiare titolo, descrizioni, immagine, docenti, accessi o calendario e scegliere Salva oppure Salva e chiudi. Il corso pubblicato resta pubblicato. Le correzioni editoriali aggiornano la scheda pubblica e vengono registrate nello storico Joomla.

Il pulsante Versioni apre Content History di Joomla per confrontare le revisioni editoriali e ripristinarle. Il ripristino passa dagli stessi controlli del salvataggio, con permessi, blocco modifica e revisione corrente. La nota di versione può descrivere l’intervento. La configurazione del componente permette di abilitare lo storico e definirne il limite. I valori dei campi personalizzati autorizzati vengono registrati insieme alla revisione; per i campi Joomla configurati come multipli si conserva anche la forma array quando è selezionato un solo valore. Il ripristino editoriale conserva la versione didattica attiva e le assegnazioni degli iscritti.

## Campi personalizzati del corso

Aprire JD Learn → **Campi aggiuntivi** nella sidebar per raggiungere la lista nativa Joomla `com_fields`. Il filtro contesto permette di selezionare Corsi (`com_jlms.course`), Docenti (`com_jlms.teacher`) o Lezioni (`com_jlms.lesson`); la voce apre inizialmente Corsi. La gestione è soggetta ai permessi nativi di `com_fields`. Abilitare il plugin di sistema Fields. Quando il core aggiunge campi al form, l’editor mostra la scheda Campi personalizzati: tipi, gruppi, lingua, categoria, validazione e permessi dei valori restano quelli nativi. La scheda non compare se non ci sono campi applicabili. Sul corso bloccato da un altro operatore i campi sono disabilitati come gli altri dati.

Salva/Salva e chiudi inoltrano `com_fields` agli eventi Joomla. Gli errori di validazione della form conservano l’input; Annulla lascia i valori salvati. Client precedenti che omettono il gruppo non cancellano i valori. Le revisioni obsolete e i permessi del corso vengono verificati prima del salvataggio. Il modello non scrive una tabella parallela dei campi.

La versione 0.41.19 aggiunge l’accesso a `com_fields`; la 0.41.22, PR #104 integrata, lo raccoglie nella sidebar JD Learn e rimuove i link dalle liste Corsi e Docenti. Il filtro nativo consente di scegliere i contesti corso/docente/lezione. La 0.41.7 aggiunge campi lezione con salvataggio ACL, copia in bozza e snapshot alla pubblicazione; Programma mantiene il collegamento contestuale al contesto `com_jlms.lesson`. CORE-10 è completato nel perimetro software nativo: form e rendering `com_fields`, lingua/accesso, snapshot didattico e ripristino Content History dei valori singoli e ripetibili in corso/docente/percorso. Il collaudo Joomla reale di gruppi, ruoli e tipi di campo resta separato nel testbook. La modifica dei campi editoriali non migra gli iscritti o riscrive lo storico didattico.

## Aggiornare lezioni e materiali

Nel Programma di un corso pubblicato, scegliere Modifica programma. Il sistema prepara o riapre la versione di lavoro con moduli, lezioni, quiz, domande e collegamenti ai materiali. Da qui si usano i normali comandi di modifica, aggiunta e caricamento. I file immutabili esistenti vengono riutilizzati, con associazioni indipendenti per la nuova versione.

Riepiloga aggiornamento apre il confronto con la versione attiva: moduli, lezioni, quiz e materiali aggiunti, modificati/riordinati o rimossi; regole e iscrizioni per versione. Il riepilogo non modifica i dati. Verificare le differenze e selezionare la conferma esplicita; Pubblica aggiornamento esegue quindi la transizione del workflow e rende disponibile il programma aggiornato per le nuove iscrizioni. Il ticket è vincolato a sessione, operatore, corso, bozza e transizione, scade dopo15minuti ed è consumato al tentativo di conferma. Modifiche intervenute dopo il riepilogo richiedono un nuovo confronto. I conteggi degli iscritti sono informativi al momento della lettura e non espongono nominativi. Gli iscritti esistenti conservano versione, progressi, tentativi, risultati e materiali assegnati. Le modifiche al programma possono essere preparate durante l’erogazione. La migrazione degli iscritti rimane un’operazione esplicita da sviluppare secondo AUT-04.

## Regole didattiche

Nella scheda **Regole didattiche** della bozza scegliere il tipo di corso. **Apprendimento** conserva completamento delle attività obbligatorie e, se selezionato, sequenziamento. **Sola consultazione** è destinata a programmi senza obblighi: rende tutte le lezioni facoltative, disattiva sequenziamento e completamento e richiede di eliminare quiz e prerequisiti prima della pubblicazione. Il preflight segnala le incompatibilità e la validazione server le rifiuta comunque.

La regola appartiene alla versione didattica. Per cambiare modalità a un corso già pubblicato, modificare la bozza e pubblicare una nuova versione; le iscrizioni e i progressi della versione precedente restano associati alla versione originaria. La modalità non rende pubblici contenuti protetti.

## Docenti

Nella scheda Docenti del corso si associano i profili desiderati. Un profilo può essere creato senza scegliere una categoria. I campi aggiuntivi si definiscono con il gestore Campi di Joomla nel contesto Docenti. Visibilità, lingua, gruppi di campi e permessi di modifica dei valori seguono il core.

Un profilo può essere collegato a un account Joomla. Con il permesso Modifica propri, il docente può aprire la propria pagina e scegliere Modifica il profilo. Può cambiare presentazione e campi autorizzati. Pubblicazione, visibilità e collegamento dell’account sono gestiti dalla segreteria autorizzata. L’associazione a un corso non assegna automaticamente permessi o gruppi.

I tipi di voce di menu Pagina docente e Corsi di un docente consentono rispettivamente la pagina completa o il solo elenco dei corsi. Le viste rispettano pubblicazione, lingua e livelli di accesso correnti del profilo e dei corsi. I campi personalizzati pubblicati seguono le proprie ACL. L’email dell’account non viene aggiunta automaticamente al profilo.

## Compatibilità e limiti

Le categorie dei profili preesistenti restano conservate per mantenere ACL e disponibilità già configurate. La scheda docente presenta un flusso senza scelta di categoria. I nuovi profili ricevono un contenitore tecnico predisposto all’installazione.

Le versioni didattiche già assegnate rimangono consultabili dall’amministrazione. Il corso mantiene il proprio storico editoriale Joomla separato dalle assegnazioni didattiche. Revisione editoriale, versione del programma e tentativo di quiz hanno funzioni distinte. La versione 0.41.33-dev aggiunge lezioni Audio MP3/OGG e Documento con allegati protetti; CI standard superata, collaudo Joomla pendente. La 0.41.34-dev aggiunge il salvataggio/ripristino della posizione audio; il completamento resta manuale. Trascrizioni non incluse. La 0.41.35-dev, integrata dalla PR #136, aggiunge nell’editor della lezione i prerequisiti espliciti fra lezioni della stessa versione; il programma impedisce riferimenti fuori bozza e cicli. La 0.41.36-dev integrata dalla PR #138 aggiunge la modalità Sequenziale nelle Regole didattiche: al momento della pubblicazione ogni lezione richiede la precedente attività obbligatoria nell’ordine del programma; il rilascio temporale resta residuo. Workflow avanzato, migrazioni e completamento delle integrazioni M10 seguono la roadmap.

## Duplicare corso, modulo e lezione

Nel Programma, Duplica corso apre titolo e riepilogo: viene copiata la versione selezionata in una nuova identità in bozza, nella stessa categoria e lingua. Il titolo è modificabile prima di confermare, l’alias è nuovo e i permessi si ereditano dalla categoria. Non si copiano ACL specifiche del record, associazioni di traduzione, workflow storico, iscrizioni, progressi, tentativi o attestati. La copia include impostazioni/promozione, docenti, valori dei campi Joomla autorizzati e un programma completo con moduli, lezioni, quiz e materiali. Gli asset immutabili e le revisioni domanda restano riutilizzati tramite nuove associazioni; nessuna pubblicazione automatica.

Nel programma di lavoro, ogni modulo e lezione espone Duplica modulo/Duplica lezione. La copia del modulo contiene tutte le lezioni e i relativi quiz/materiali. La copia di una lezione può essere collocata in un modulo scelto della stessa versione di lavoro. Le copie si aggiungono in fondo, hanno nuovi ID e chiavi logiche; quelle del modulo mantengono l’ordine relativo delle lezioni. I prerequisiti interni al modulo si rimappano alle copie; quelli richiesti dalle lezioni copiate verso attività esterne restano riferiti alle attività originali della stessa versione. Le attività originali non vengono reindirizzate alle copie.

Serve poter modificare la sorgente e creare nella categoria del nuovo corso. Si applicano anche i permessi sui quiz, sui materiali e sui valori dei campi coinvolti; un diniego impedisce la copia completa, senza omettere silenziosamente quelle parti. Le copie di moduli/lezioni richiedono un programma in bozza; checkout altrui e revisioni obsolete impediscono la scrittura. La destinazione di una lezione deve appartenere alla stessa versione. Per copiare un elemento pubblicato in un corso attivo, aprire prima Modifica programma e usare i comandi sulla copia di lavoro.

Questi comandi sono distinti dalla nuova versione dello stesso corso. Duplicazioni, rollback e riordino sono coperti dalle regressioni della CI corrente. Per usare la scaletta e il riordino vedere [programma](https://github.com/jeckodevelopment/jd_learn/blob/main/docs/AUTHORING.md); per implementazioni e collaudi residui vedere [M01_ACCEPTANCE.md](https://github.com/jeckodevelopment/jd_learn/blob/main/docs/M01_ACCEPTANCE.md).

## Elenco ed editor — convenzioni articoli Joomla

Corsi usa la toolbar nativa Nuovo/Modifica/Programma/Opzioni, checkbox di selezione, titolo cliccabile, Search Tools e paginazione. Ricerca per titolo/alias o id:123; filtri stato, categoria con discendenti, livello di accesso ai contenuti, autore Joomla, lingua e blocco modifica. Sono ordinabili titolo, stato, categoria, accesso, autore, lingua, ultima modifica e ID. I filtri persistono tornando dall’editor; un cambio filtro torna alla prima pagina, con massimo100righe. L’autore è il creatore del record Joomla, distinto dai profili docente associati.

La riga mostra metadati e collegamenti Programma/Iscrizioni se autorizzati; lo stato apre la gestione della pubblicazione nel Programma. Non esegue un toggle che aggiri workflow e validazioni. Con selezione, Programma richiede un solo corso e ricontrolla i permessi. Nessuna azione massiva di stato viene simulata.

L’editor mostra titolo, alias, sintesi e descrizione nella prima scheda, con categoria, lingua, stato e accesso essenziale nella sidebar. Programma, Docenti, Immagine e Pubblicazione sono schede dirette; Opzioni raccoglie accesso catalogo/avvio, SEO, associazioni e permessi. Tutti i campi precedenti rimangono renderizzati una volta e conservano i controlli di salvataggio.

Il Programma si apre dalla toolbar dell’editor corso; non c’è un secondo collegamento nel contenuto della scheda. Salva e apri programma salva/valida prima i dati mediante il controller Joomla e poi apre moduli, lezioni e materiali. Prepara o riapre automaticamente il programma di lavoro, anche dopo la prima creazione o per aggiornare un corso pubblicato. Un errore di validazione lascia il form da correggere; se la preparazione fallisce dopo il salvataggio, il corso salvato resta conservato e compare un avviso. La versione didattica attiva e gli iscritti non vengono cambiati. L’apertura diretta del programma già salvato resta disponibile per compatibilità. I vecchi ID di regione restano nel layout; alcuni identificano ora sezioni della scheda Corso/Opzioni anziché schede separate. Gli override che dipendono dalla vecchia gerarchia vanno confrontati con il nuovo template.

## Recuperare un programma storico

Nel Programma aprire Versioni, selezionare una versione storica già pubblicata e scegliere **Recupera come nuova bozza**, confermando il comando. Si crea una bozza distinta con nuovi ID e le stesse chiavi logiche: moduli, lezioni, riferimenti/opzioni video YouTube/Vimeo/Cloudflare Stream, quiz e riferimenti immutabili alle domande, materiali e regole. Le altre bozze rimangono disponibili; Modifica programma riapre la più recente.

Il recupero conserva scheda promozionale, docenti, accessi e versione attiva correnti. Non assegna gruppi e non modifica iscrizioni, progressi o tentativi. Per rendere attivo il programma recuperato occorre modificarlo se necessario e pubblicarlo tramite il normale riepilogo/conferma dell’impatto; si applicano di nuovo i controlli su regole, risorse, privacy e configurazione dei provider. Gli iscritti esistenti conservano la versione assegnata.

Il comando richiede POST/token Joomla, conferma, identità e permessi correnti, checkout compatibile, revisioni del corso e della fonte; la fonte deve appartenere al corso ed essere storica congelata. Rifiuta fonti attive o bozze e richieste obsolete. Copia e Action Logs nativo sono atomici. Nessun ripristino o migrazione automatica degli studenti.

## Regole didattiche e soglia video

Nell’editor del corso la scheda **Regole didattiche** offre **Salva e modifica le regole didattiche**: valida/salva prima la scheda corrente e prepara o riapre la bozza del programma. Dal Programma il collegamento Regole didattiche apre lo stesso editor contestuale, senza un secondo form di lezione o modulo. Sono disponibili le modalità Libera e Sequenziale e il completamento di tutte le attività obbligatorie. In modalità sequenziale la pubblicazione collega ogni lezione alla precedente obbligatoria nell’ordine del programma.

La soglia video della versione è modificabile da **0,01% a 100%**, massimo due decimali, con predefinita90%. Si applica agli intervalli unici riprodotti dei video tracciati, indipendentemente dal provider supportato. Non misura l’apprendimento e saltare alla fine non completa la lezione. Nell’editor di ogni lezione video si può inoltre impostare una soglia facoltativa da 0,01% a 100%, massimo due decimali. Lasciandola vuota si eredita il valore della versione; un valore esplicito prevale solo per quella lezione. La soglia viene congelata nella versione pubblicata: le iscrizioni esistenti continuano a usare la versione assegnata. Il salvataggio usa un form Joomla POST/token con permesso corrente, checkout e revisione della bozza; gli errori conservano il valore per correggerlo e le modifiche non salvate usano l’avviso già previsto nell’editor contestuale.

Le versioni pubblicate/storiche sono in sola lettura. Una modifica in bozza non cambia corso attivo, dati promozionali, iscritti o progressi. La pubblicazione aggiornata richiede il normale riepilogo/conferma, che mostra anche soglia precedente e nuova; i nuovi iscritti seguono la versione aggiornata e quelli già assegnati conservano la propria soglia. Un cambiamento successivo al riepilogo lo invalida.

Questo è il sottoinsieme operativo dell’editor regole: il rilascio programmato per data, la modalità consultabile, gli attestati e le soglie specifiche per singola lezione restano residui delle rispettive fasi. Non si mostrano controlli che attivino funzioni ancora non supportate.

## Durata automatica nell’editor delle lezioni

Il form video usa Rileva automaticamente: SDK/anteprima per YouTube e Vimeo, API server per Stream, misura dal file per MP4. Per YouTube può essere necessario avviare l’anteprima prima che i metadati siano disponibili. Il campo manuale è un ripiego esplicito; la vecchia conferma della durata non è un passaggio ordinario. Le ricevute impediscono il riuso di una misura su sorgenti o revisioni diverse. Una bozza incompleta può essere salvata; una durata acquisita per la stessa sorgente viene conservata durante modifiche al testo. Politica privacy e consenso restano applicati anche nel backend. Procedura, tolleranza e limiti in [VIDEO.md](https://github.com/jeckodevelopment/jd_learn/blob/main/docs/VIDEO.md).

## Accesso amministrativo (0.40)

JD Learn apre l’elenco corsi. La sidebar Joomla offre Corsi, Categorie corsi, Banca domande, Docenti e Plugin video. Programma, materiali e iscritti si aprono dal corso selezionato, secondo i permessi.

La voce Plugin video apre la gestione nativa Joomla filtrata sul gruppo `jlmsvideo`, con ricerca, stato, accesso e singolo plugin azzerati per vedere tutti i provider installati, anche disattivati. Da qui si abilitano/disabilitano e configurano i plugin secondo i permessi di `com_plugins`. Non è una verifica della riproduzione; nessun accesso ai plugin è concesso dal solo permesso di gestire corsi.

## Campi personalizzati delle lezioni (0.41.7)

In Joomla → Campi, scegliere il contesto Lezioni (`com_jlms.lesson`), creare/pubblicare i campi e assegnarli ai livelli e gruppi desiderati. In alternativa, aprire Programma e selezionare **Gestisci campi aggiuntivi delle lezioni**, disponibile solo con `core.manage` su `com_fields`. Abilitare il plugin di sistema Fields. Nell’editor Programma aprire o creare una lezione: il fieldset Campi personalizzati mostra i campi applicabili. Il salvataggio usa il modello Fields nativo; l’operatore deve avere `core.edit.value` sul campo e il suo livello di accesso. Quando si duplica una lezione o si prepara una nuova versione, i valori consentiti vengono copiati nella nuova bozza.

I valori e le etichette delle lezioni pubblicate restano quelli dello snapshot assegnato. La visualizzazione in aula rispetta anche pubblicazione, lingua, livello di accesso e visualizzazione automatica correnti della definizione nativa, nonché pubblicazione, lingua e accesso del gruppo. Se una definizione viene ritirata o non è più visibile, il campo scompare senza riscrivere lo storico o il progresso; ripristinando le condizioni di visibilità torna il valore congelato. I nuovi snapshot conservano l'identificativo Joomla del campo; per quelli precedenti il riscontro avviene sulla definizione nativa ancora associata alla stessa lezione e con lo stesso nome. In caso di definizione assente o non identificabile, il campo non viene reso.

Alla pubblicazione i valori e le etichette visibili all’autore vengono congelati nella lezione della versione didattica. L’aula mostra i valori della versione assegnata e ricontrolla il livello di accesso corrente; l’output è escapato come testo. Cambiare il valore corrente o la definizione non riscrive versioni già pubblicate.

Nella scheda Permessi di un gruppo di campi di corsi, lezioni o docenti, un amministratore autorizzato può configurare esplicitamente **Modifica valore campo**. I campi appartenenti al gruppo ereditano le relative regole Joomla; le regole del singolo campo e i dinieghi ereditati continuano ad applicarsi secondo l’ACL nativa. Il componente non concede permessi predefiniti e l’azione non autorizza a gestire le definizioni dei campi o dei gruppi.

**Collaudo dopo l’installazione:** creare un campo testo nel contesto Lezioni; assegnare un valore, salvare e riaprire la lezione; pubblicare la bozza e verificare il valore nell’aula; cambiare il valore nella nuova bozza e verificare che la versione già assegnata resti invariata; provare con un operatore senza `core.edit.value` e con uno studente privo del livello del campo.

## Campi nella scheda pubblica del corso (0.41)

I campi correnti com_jlms.course sono preparati dai plugin di tipo e dai layout com_fields di Joomla. La posizione automatica è dopo il titolo, prima o dopo la presentazione; disattivandola il campo non compare. Valori vuoti, campi/gruppi non pubblicati o non accessibili e assegnazioni non pertinenti non vengono mostrati. Accesso al corso e lingua restano obbligatori.

Le modifiche editoriali compaiono senza ripubblicare il programma e non riscrivono versioni assegnate, progressi o risultati. La 0.41.7 aggiunge il contesto nativo `com_jlms.lesson`: i valori vengono salvati nel gestore Fields con ACL, copiati nelle nuove bozze e congelati alla pubblicazione. L’aula mostra i valori della versione assegnata con escaping e filtro dell’accesso corrente; non sono regole di completamento.

Gli override nativi usano html/layouts/com_jlms/fields/render.php e html/layouts/com_jlms/field/render.php, con fallback com_fields. Tipi/override installati devono preservare escaping, accesso e accessibilità. Le prove automatiche campionano testo, area di testo e lista, non tutti i plugin di terze parti.

## Prerequisiti delle lezioni (0.41.35-dev)

Nel form di una lezione, selezionare in **Prerequisiti della lezione** le attività che lo studente deve completare prima di accedere. Sono selezionabili le altre lezioni della stessa bozza; il salvataggio impedisce l’autopropedeuticità e i cicli. Eliminare un’attività ancora referenziata richiede prima di rimuovere i relativi collegamenti. La regola viene congelata con la versione pubblicata e copiata nelle nuove bozze.

In aula una lezione bloccata mostra il primo prerequisito non completato e un collegamento all’attività; testo, campi, materiali e player non vengono esposti. Anche download, streaming, quiz, ripresa e completamento ricontrollano il prerequisito lato server. La modalità libera applica i collegamenti espliciti. La modalità sequenziale aggiunge automaticamente i prerequisiti delle attività obbligatorie precedenti. Dalla 0.41.37-dev (PR #141 integrata) i campi Disponibile dal/fino al impostano una finestra assoluta nel fuso del corso; la pubblicazione controlla l’intervallo e la raggiungibilità delle attività obbligatorie. La 0.41.38-dev aggiunge il campo “Disponibile dopo l’avvio (giorni)”, da 0 a 3650; la disponibilità effettiva è la più tarda fra apertura assoluta e avvio iscrizione più giorni. PR #143 integrata in 0.41.38-dev, CI standard 4/4 superata; collaudo Joomla pendente.
