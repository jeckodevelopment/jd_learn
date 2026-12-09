**SECDEV-06:** il campo nativo Stream accetta solo il riferimento `env:JLMS_SECRET_NOME` o vuoto; rifiuta input letterali e nomi arbitrari prima della persistenza. La credenziale è risolta a ogni richiesta, senza cache; eventuali token erroneamente salvati in passato richiedono sostituzione, rotazione e riesame di copie/log. Il token playback temporaneo resta distinto dalla credenziale amministrativa.

**LES-02/03/04:** la policy dei link ispeziona ogni parametro, anche oltre i limiti di parsing PHP, e gli attributi href dei contenuti filtrati. Le radici MP4 mancanti o pubbliche e gli upload oltre limite devono fallire senza sostituire la sorgente corrente. Nessuna capacità illimitata di transcodifica, storage o CDN è inclusa o attestata dai test automatici.

# Lezioni video

**Locandina locale (VID-02).** Dopo aver salvato una lezione video, caricare un JPEG, PNG o WebP come materiale privato della stessa lezione, quindi selezionarlo nel campo Locandina locale. Sono ammessi soltanto asset pronti e collegati alla lezione/versione corrente, mai URL esterni. In aula l'immagine usa la consegna inline autenticata dei materiali, senza contatti con il provider; viene mostrata mentre il player non è disponibile e nascosta quando il player è pronto. Per HTML5 è anche la locandina del player nativo. Il campo segue la copia della lezione con i suoi materiali: l'identità dell'asset resta immutabile, il collegamento è ricercato nel programma corrente. Una locandina cancellata o sostituita deve essere riselezionata o rimossa prima della pubblicazione. Le finestre dei materiali e le autorizzazioni correnti restano applicate.

Il caricamento e la sostituzione del file MP4 locale aggiornano soltanto i metadati della sorgente: mantengono trascrizione editoriale, soglia della singola lezione e attività formativa alternativa già salvate nella bozza. La durata rimane derivata dal nuovo file e la revisione della sorgente viene incrementata. Le versioni pubblicate restano immutabili.

## VID-07 — gestione delle sorgenti ospitate dal provider

Nel rilascio 1 l'operatore carica e amministra il video nel portale del provider, quindi l'autore collega la lezione usando soltanto un identificativo o URL riconosciuto dal plugin. YouTube e Vimeo non richiedono credenziali amministrative per la sola riproduzione; Cloudflare Stream usa la credenziale tecnica server-side descritta in `CLOUDFLARE_STREAM.md`. La checklist di pubblicazione legge e valida la sorgente tramite l'adapter ufficiale e la lega alla revisione della lezione. Non accetta embed arbitrari o credenziali nella lezione.

L'upload diretto dal LMS, il selettore dell'intera libreria remota, la sincronizzazione editoriale e la gestione amministrativa dei portali dal LMS non fanno parte del rilascio 1. La scelta del video nel portale, i permessi dell'account e le impostazioni hosting/provider vanno collaudati con un account reale: i fixture e la diagnostica locale non attestano tali permessi.

## VID-08 — identità, sostituzione ed equivalenza delle risorse

Il progresso video è legato all'iscrizione, alla lezione/versione assegnata e alla revisione della sorgente. Le sessioni concorrenti dello **stesso** video autorizzato possono unire gli intervalli fruiti; un replay idempotente non duplica il progresso. Le equivalenze di risorsa seguono questa matrice:

| Caso | Comportamento implementato |
|---|---|
| Stessa lezione, versione, provider, sorgente e revisione | La posizione e la copertura già confermate restano valide e possono essere riprese da una nuova sessione autorizzata. |
| Provider, ID/URL, opzioni o durata della sorgente cambiano in bozza | Il salvataggio incrementa `source_revision`; le sessioni precedenti non possono scrivere sulla nuova sorgente. La pubblicazione usa il normale workflow AUT-04; il progresso storico resta associato alla vecchia versione. |
| MP4 locale sostituito | Il nuovo asset resta distinto e immutabile, la revisione della sorgente avanza e i grant/sessioni precedenti non si applicano ai nuovi byte. |
| Nuova lezione o nuova versione didattica | Nuova identità didattica e progresso separato. Gli iscritti esistenti conservano la versione assegnata; nessun progresso viene trasferito automaticamente ai nuovi video. |
| Equivalenza esplicita nella migrazione AUT-04 | Solo una mappatura presentata in anteprima e confermata dall'operatore può trasferire un completamento ammesso. Le equivalenze salvate non vengono applicate implicitamente e non attribuiscono copertura video parziale alla nuova sorgente. |

Il test Joomla VID-08 cambia l'ID remoto dopo il rilascio di un grant: il vecchio grant e una nuova sessione sulla revisione sostituita devono essere rifiutati, e la riga di progresso precedente deve restare identica. `tests/html5-http.py` copre anche la nuova revisione e l'immutabilità degli asset su sostituzione MP4; `tests/joomla-enrollment-migration.php` copre la sola applicazione esplicita delle equivalenze didattiche.

## SCR-08 — alternativa formativa interna e volontaria (lotto 26/11/2026)

Nell'editor di una lezione video l'autore può selezionare **Attività formativa alternativa (facoltativa)**: una lezione **testo, documento oppure audio** già presente nella stessa bozza. La scelta predefinita è **Nessuna alternativa configurata**. Non si può indicare il video stesso, un altro video, un contenuto di un altro corso/versione né un URL esterno arbitrario. Il server valida la scelta nella transazione di salvataggio e nuovamente prima della pubblicazione; copie di moduli e versioni rimappano i riferimenti interni delle lezioni. Non serve una nuova tabella o una migrazione: il riferimento è conservato nei parametri della lezione video.

L'aula dello studente visualizza il collegamento a **una lezione interna dello stesso programma assegnato** soltanto quando quella lezione è effettivamente disponibile, senza prerequisiti pendenti e senza finestre temporali che ne blocchino l'accesso. Il riferimento non è proiettato quando è non valido, programmato o indisponibile. Aprire il link chiama la normale route aula con nuova verifica dell'iscrizione e dell'accesso; non richiede un link o un'istanza del provider esterno. **Non viene assegnato alcun credito al video richiesto** per aver letto la lezione alternativa: la soglia per il video tracciato o la diversa regola manuale configurata dall'autore rimangono in vigore. Un corso in modalità sequenziale può impedire il link a un'alternativa che dipende dal video stesso: scegliere una lezione accessibile nella struttura didattica.

L'alternativa è utile se il consenso non viene dato, il player restituisce errore o lo studente ha necessità di un contenuto diverso; non sblocca un provider disabilitato globalmente né autorizza una pubblicazione altrimenti vietata. **Nessun iframe, SDK o URL video esterno** è caricato dall'anteprima del collegamento alternativo. Le scelte di consenso rimangono regolate indipendentemente da `video_external_policy`.

## SCR-06 — regola editoriale esplicita di completamento manuale (26/11/2026)

La lezione video mantiene come regola **predefinita** `video_coverage`: solo la copertura temporale verificata dal server può confermare una lezione video richiesta. Nell’editor del programma l’autore può scegliere, per quella lezione, **Conferma manuale dello studente**; il valore `manual` viene validato lato server, conservato nella bozza e congelato nella versione pubblicata. La scelta non si applica ai corsi senza regole didattiche né alle lezioni di testo/documento/audio, che mantengono le rispettive regole. La durata e l’eventuale configurazione/provider video devono comunque soddisfare i requisiti di pubblicazione.

**Con regola `manual`** il player richiede sempre autenticazione, accesso corrente e, per i provider esterni, consenso. Il server restituisce un descrittore video senza sessione di tracking; la telemetria di visione non può attribuire crediti. L’aula mostra `Segna come completata` con POST, token Joomla e chiave idempotente. Il servizio `LearningService::complete` controlla di nuovo titolarità, prerequisiti, finestra, versione e regola editoriale prima di attribuire il progresso. Il video resta navigabile e non si completa all’apertura. Una lezione configurata `video_coverage` rifiuta sempre il completamento manuale. Una lezione richiesta configurata esplicitamente `manual` invece si completa solo tramite la conferma autorizzata; il test Joomla verifica che sia conteggiata senza sessione di soglia video.

Questa scelta è una regola editoriale *di completamento*, **non** un’autorizzazione a caricare provider esterni senza consenso e **non** la configurazione automatica di un’attività formativa alternativa per SCR-08: le alternative richiedono una distinta scelta dell’autore. In consultazione non si attribuiscono progressi in nessuna modalità. I test automatizzati coprono entrambe le modalità sul sito Joomla effimero; il collaudo con provider/consenso reali resta separato.


**Guide operative per ruolo (PBASE-03):** [Amministratore, autore e sviluppatore](VIDEO_PROVIDER_ROLES_1.0.0.md), con esempio di plugin Joomla aderente al contratto di registrazione ma volutamente senza player.

Per la manutenzione delle estensioni, l'[indice dei quattro provider, contratti, manuali e test](VIDEO_PROVIDER_ROLES_1.0.0.md#indice-delle-guide-e-dei-contratti-pbase-03) e il gate PR PBASE-03 definiscono gli aggiornamenti contestuali obbligatori. Le prove automatiche non certificano la disponibilità dei servizi remoti.

## Configurazione e limiti attuali

**0.39 — acquisizione della durata:** automatico nell’editor per YouTube/Vimeo tramite SDK ufficiali e Cloudflare Stream tramite API server; durata MP4 dal file invariata. Nuove prove in corso; il collaudo completo con account/SDK/browser reali rimane distinto dalla CI controllata.

Nel Programma del corso, sotto Configurazione video, sono visibili lo stato di registrazione dei quattro provider, la configurazione della riproduzione e l’eventuale blocco per la politica dei video esterni. Gli operatori autorizzati possono aprire direttamente le opzioni Joomla. Lo stato configurato indica i controlli locali: la sorgente e la riproduzione vanno provate nell’aula.

Il pacchetto base contiene i quattro plugin Joomla del gruppo `jlmsvideo`. YouTube e Vimeo includono adapter JavaScript per gli SDK ufficiali. Abilitare il plugin nel gestore Joomla e attivare `playback_enabled`; entrambi sono chiusi per impostazione iniziale. Cloudflare Stream supporta token temporanei esclusivamente tramite API e rinnovo; il form non espone più la firma locale non implementata e i parametri legacy vengono ignorati. Vedere [CLOUDFLARE_STREAM.md](CLOUDFLARE_STREAM.md) per prerequisiti e limiti. HTML5 supporta MP4 privati tramite streaming PHP compatibile con Apache/LiteSpeed: vedere [HTML5_VIDEO.md](HTML5_VIDEO.md). La firma locale Cloudflare resta chiusa. La presenza nel pacchetto non ne dichiara il completamento.

Nelle opzioni del componente scegliere `blocked` (predefinito), `embed` (Mostra il player all’apertura) oppure `site_consent`. La precedente impostazione `click` richiede che il gestore selezioni la nuova modalità prima di attivare video esterni. L’aula mostra il player con i suoi controlli e mantiene disattivato l’autoplay. Con `site_consent`, il sito deve esporre `window.JlmsConsent.isAllowed(providerKey)` e inviare `window.dispatchEvent(new Event('jlms:consent-changed'))` a ogni cambiamento. Il consenso apre il player e la revoca lo rimuove. I video MP4 locali vengono mostrati all’apertura con l’autorizzazione Joomla.

Nessun riferimento video, iframe, SDK esterno o hash Vimeo è presente nella risposta GET dell'aula. I moduli locali del plugin caricano gli SDK esterni soltanto dopo consenso e risposta autorizzata del server. Le richieste verso un provider già avviate non possono essere ritirate; la revoca impedisce ulteriori istanze del player. Il sito deve autorizzare gli opportuni domini nella propria CSP. Non viene modificata la CSP globale Joomla.

In bozza scegliere il provider e la sorgente: il form usa **Rileva automaticamente**. L’anteprima amministrativa YouTube/Vimeo legge i metadati mediante gli stessi adapter SDK ufficiali; YouTube può restituire zero finché non si avvia l’anteprima. L’avviso indica questa azione, senza chiedere secondi esatti. Stream legge la durata con le credenziali API già configurate sul server, senza inviarle al browser. Gli MP4 locali continuano a essere misurati all’upload/verifica. Non è richiesta la precedente casella di conferma manuale. La durata rilevata appare come informazione; la sorgente è necessaria, non l’inserimento ordinario della durata.

Se il rilevamento non riesce si può riprovare, salvare la bozza incompleta o scegliere **Inserimento manuale di ripiego** e dichiarare i secondi (massimo tre decimali). Una durata valida da1secondo a8ore rimane necessaria alla pubblicazione di video tracciati. Se si modifica soltanto il testo della stessa sorgente, un errore temporaneo di acquisizione non cancella la durata già salvata. Cambiare sorgente senza una nuova misura produce una bozza da completare, senza riutilizzare la vecchia durata.

Una ricevuta di sessione lega acquisizione, operatore, corso/versione, modulo/lezione, revisioni e sorgente normalizzata; dura15minuti e viene consumata al salvataggio. Ripetere il rilevamento se scaduta. La provenienza distingue `provider_api`, `author_sdk` e `declared`; i file locali conservano la prova di verifica esistente. Un valore SDK fornito dal browser dell’autore è una misura editoriale autorizzata, non una certificazione API server. Le misure tardive di una sorgente diversa e le richieste obsolete vengono rifiutate. Metadati e anteprima richiedono permessi correnti, checkout compatibile e politica/consenso esterno; con site_consent il ponte del gestore consensi deve essere disponibile anche nel backend. Nessun autoplay nascosto o iscrizione/progresso viene creato dall’anteprima.

La fruizione accetta scarti entro **max(2secondi, min(5secondi,1% della durata pubblicata))**, arrotondando il limite al millisecondo superiore. La stessa regola è applicata nel client e nel server, anche al confronto API Stream prima della pubblicazione. Nel limite, intervalli e denominatore usano il tempo effettivamente osservato dal player: un video lievemente più corto non rimane impossibile da completare. La copertura è sempre l’unione degli intervalli reali, senza credito per seek/fine, con limiti di tempo server e idempotenza; una sessione non riscrive durata o revisione della lezione pubblicata. Scarti maggiori, durate non finite/zero o oltre8ore restano errori, senza azzerare i completamenti acquisiti. Per sostituire il contenuto usare una nuova versione del programma.

Supporto previsto per video on demand a durata finita. Non è implementata una certificazione server dei live YouTube tramite Data API: il percorso senza API key usa lo SDK, e durata zero/instabile o incompatibile non deve essere interpretata come completamento. Il collaudo reale deve verificare anche errori dei provider, CSP, hash Vimeo, consenso e disponibilità dei metadati.

Il player pubblico non mostra messaggi ordinari di disponibilità e salvataggio riuscito. In caso di errore di avvio o riproduzione dei provider mostra un messaggio funzionale localizzato, senza codici o indicazioni tecniche SDK. Gli adapter conservano la classificazione degli errori; l’amministratore usa la diagnostica dedicata e le verifiche di configurazione. Il rinnovo che richiede un nuovo avvio invita a riprendere la visione. Il consenso, gli errori di accesso e salvataggio e il completamento confermato dal server restano visibili quando pertinenti. Nessun errore completa la lezione.
La risposta dell’aula resta priva di iframe, SDK e sorgenti video; gli script provider sono richiesti soltanto dopo autorizzazione server e policy/consenso. La revoca ferma il player e non crea nuove istanze. La CI con SDK simulati verifica le mappature e le traduzioni; non sostituisce il test con video reali, CSP/browser, CMP e restrizioni effettive.

**Diagnostica P0 #532:** rilevato WAM `joomla.asset.json` fermo a 0.45.0 con componente a 0.57.7; ciò può mantenere in cache script più vecchi in editor e frontend. Il package builder ora imposta il versionamento WAM sulla versione del pacchetto più un'impronta dei file media del componente e dei provider, in modo da invalidare la cache anche tra build con la stessa versione e CI controlla l'asset incluso nella ZIP Joomla. L'editor distingue problemi di server (HTTP 5xx), rete, risposta JSON, modulo player e SDK. Questi sintomi indicano la fase di guasto, ma non sostituiscono una prova reale di caricamento video. Dopo upgrade verificare lo script JS effettivamente servito e la versione del parametro cache nella scheda Rete del browser.

YouTube usa `youtube-nocookie.com` per l'iframe, Vimeo `dnt=1`, entrambi senza autoplay. Le capabilities attive sono posizione, durata e seek. La velocità è disponibile dove il provider la supporta; sottotitoli/caption usano il selettore nei provider con tracce interrogabili e la preferenza di avvio YouTube/Cloudflare descritta sotto. La trascrizione della lezione video può essere redatta localmente nell’editor e resa nell’aula autorizzata; non viene generata né importata automaticamente dal provider; i token a scadenza sono disponibili nel percorso Cloudflare dedicato. Le opzioni Cloudflare Stream attive sono documentate nella guida dedicata; cache, autoplay e lingua non sono presentati come configurabili. Il timeout accetta 1–10 secondi. La dashboard mostra lo stato locale senza leggere il segreto né contattare Cloudflare; protezioni signed URL e origini restano da verificare sull'account. Il provider non usa cache sui metadati e rilegge stato e origini prima dell'emissione del token. Non inserire credenziali nelle sorgenti: gli URL condivisi che contengono parametri riconducibili a token, password, chiavi API o firme sono rifiutati dalla normalizzazione, anche quando tali parametri non servirebbero a identificare il video. Rimangono ammessi i parametri non segreti e l'hash di privacy Vimeo. I riferimenti di un video YouTube/Vimeo sono necessariamente visibili a uno studente autorizzato quando il player viene caricato; il controllo Joomla protegge aula e progressi, non rende segreto un URL condivisibile del provider.

Per le lezioni in modalità apprendimento tracciato, la pubblicazione e la creazione del descrittore di riproduzione verificano posizione, durata e seek sia nelle capabilities dichiarate dall’adapter, sia in quelle restituite dal descrittore. Se una di queste manca, la pubblicazione è bloccata o la riproduzione fallisce in modo chiuso; non viene assegnato progresso. Velocità, caption, trascrizione, playback a scadenza e download non sono prerequisiti di completamento. Le lezioni in modalità consultazione non richiedono capabilities di tracciamento.

## Protocollo implementato

Tutti gli endpoint sono task MVC frontend Joomla, con `format=json`, sessione nativa, POST form-urlencoded, token CSRF nativo, `private, no-store`. Non sono ancora route del Web Services API Joomla. Il servizio `VideoProgressService` è registrato nel container; i plugin forniscono descrittori e adapter senza attribuire crediti.

| Task | Input aggiuntivi agli ID enrollment/lesson e token | Output principale |
|---|---|---|
| `video.playback` | `consent=1` | UUID sessione, revisione sorgente, sequenza iniziale, resume/durata, provider e opzioni whitelist |
| `video.save` | `session_id`, `source_revision`, `sequence`, `duration_ms`, `events_json` | prossima sequenza, replay/conflitto resume, copertura, completamento lezione/corso e percentuale |
| `video.close` | `session_id` | scadenza immediata della sessione |

`events_json` è una lista non vuota di massimo 100 eventi e 64 KiB; corpo HTTP massimo 75.000 byte. Ogni evento contiene esattamente `id`, `type`, `position_ms`, `client_ms`, `rate_milli`, `playing`, con interi/bool rigorosi. Tipi: play, position, pause, seeking, seeked, ended, buffering, ratechange. ID monotoni e tempo client relativo monotono; rate consentiti 0,25–2. Il client campiona ogni secondo, invia ogni 16–24 secondi con jitter e in pausa/fine; invia una sola richiesta alla volta, ritenta lo stesso batch immutabile e conserva solo un buffer limitato in memoria. Offline sospende la riproduzione; abbandono della pagina usa un invio best effort. Nessuna garanzia di persistenza dell'ultimo tratto in caso di chiusura/crash e nessun localStorage.

Ogni richiesta rilegge utente, gruppi/livelli Joomla, iscrizione, corso, versione, edizione, lingua e finestre correnti. Nella 0.41.6 integrata, lo stato e la data di pubblicazione della scheda del corso non sono una scadenza dell’accesso video già autorizzato; fanno fede le finestre didattiche della lezione, dell’edizione e dell’iscrizione. Per Cloudflare Stream il token non supera la prima delle tre scadenze note. Il lock sull'iscrizione precede i lock di progresso/sessione. Sequenze mancanti, sorgente cambiata, batch differenti con stessa sequenza e sessioni scadute restituiscono 409. Un replay identico ricontrolla prima l'accesso e non riattribuisce credito. Sessioni inattive scadono dopo 2 ore; massimo 32 attive per coppia iscrizione/lezione. Ogni nuova sessione autorizzata elimina al massimo 250 righe scadute in ordine di scadenza, tramite l’indice dedicato; il limite mantiene breve la transazione. È una pulizia opportunistica: non sostituisce una pianificazione periodica per siti inattivi.

La copertura è l'unione di intervalli in millisecondi. Si conta solo una progressione continua coerente con tempo client/rate, campioni distanti al massimo 30 secondi e budget cumulativo di tempo trascorso sul server per sessione, con tolleranza fissa di 2 secondi. Seek, buffering e fine isolata non danno credito. Soglia predefinita 90%, contatori obbligatori e completamento una sola volta. Schede concorrenti uniscono la copertura; una revisione obsoleta non sovrascrive il resume e mantiene il conflitto per tutta la sessione, così i batch successivi della stessa scheda obsoleta non possono riutilizzare la revisione aggiornata per sovrascrivere la ripresa. Materiali allegati restano facoltativi. Il task manuale di completamento rifiuta le lezioni video.

La telemetria browser può essere falsificata: non certifica identità, attenzione o visione effettiva. Il budget è per sessione, non un sistema antifrode globale tra dispositivi. Autenticazione forte/proctoring e limiti globali più restrittivi richiedono progettazione separata. Errori 401/403/404/409 interrompono il player; problemi di rete/5xx/429 mantengono il batch per ritentare. Il client non ricrea silenziosamente una sessione dopo un conflitto.

## Collaudo ed estensibilità

Sono previsti test dominio, integrazione database/Joomla, richieste HTTP reali e mock di trasporto browser per consenso, retry e teardown. Le prove con video reali, browser desktop/mobile, CSP, cookie/CMP e rimozione remota del video richiedono ancora un ambiente di collaudo: i mock non sostituiscono queste prove. Il benchmark 300/500 studenti e la verifica della patch corrente Joomla sono ancora da eseguire.

Il contratto PHP v1, evento `onJlmsRegisterVideoProviders`, descriptor e factory lazy restano estensibili. La sola registrazione di un plugin futuro non aggira l'allowlist di pubblicazione/consegna di il flusso descritto: il nuovo provider richiede adapter, policy, test e abilitazione esplicita nel componente. Gli adapter YouTube/Vimeo, Cloudflare e HTML5 sono caricati da una mappa esplicita; i moduli JS attuali espongono `create(container, descriptor, emit, abortSignal)` e restituiscono `sample`, `pause`, `seek`, `destroy`; il contratto di caricamento generico per provider terzi rimane da completare.

Documentazione primaria SDK: [YouTube IFrame API](https://developers.google.com/youtube/iframe_api_reference), [Vimeo player.js](https://github.com/vimeo/player.js). Le specifiche complete di tutti e quattro i plugin sono in `specifications/Sviluppo_sicuro_e_specifiche_plugin_video_1.0.md`; questo documento distingue il sottoinsieme implementato.

Il task `video.renew` e la verifica remota Cloudflare sono documentati in CLOUDFLARE_STREAM.md. Le sezioni0.6 descrivono il primo protocollo degli embed; TTL, doppio controllo di accesso e flusso di rinnovo introdotti nella0.7 si applicano ai descrittori a scadenza. Nessuna chiamata remota viene effettuata mentre sono detenuti lock di scrittura.

HTML5 usa la stessa sessione/protocollo dei progressi; consegna e policy locale sono documentate in HTML5_VIDEO.md. Il consenso ai provider esterni non blocca il video same-origin.

YouTube può restituire durata zero prima di caricare i metadati. L’aula aspetta un campione valido prima di registrare progressi e applica il controllo di durata al primo campione disponibile.

Nell’editor, YouTube e Vimeo possono richiedere l’avvio manuale dell’anteprima prima di esporre la durata. Il rilevamento continua per un massimo di 90 secondi; se non arriva una durata valida, l’autore riceve un messaggio dedicato per riprovare, controllare se la sorgente è live o usare il ripiego manuale. Il salvataggio della bozza incompleta resta disponibile.

Per YouTube l’aula distingue il blocco CSP dello script, il mancato caricamento dell’SDK, il rifiuto dell’incorporamento e l’assenza dell’identificazione del sito. Il controllo avviene dopo l’autorizzazione al player; una risposta positiva della sessione non certifica la raggiungibilità del provider.

L’adapter YouTube crea l’iframe con origine del sito e API abilitate, poi attende il caricamento prima di collegare l’SDK. L’iframe usa un referrer limitato all’origine del sito.



### Contratto `VideoCapabilities` (IMP-05)

**Controllo di pubblicazione AUT-03 (sottotitoli provider):** per YouTube, Vimeo e Cloudflare Stream la checklist editoriale segnala esplicitamente che le caption effettivamente disponibili per quella sorgente non sono verificabili automaticamente. L'avviso compare anche quando esiste una trascrizione editoriale locale, perché le due evidenze sono indipendenti. È un avviso non bloccante: l'autore deve verificare manualmente la traccia e la lingua nel player/anteprima autorizzati. Non implica che tutti i provider espongano liste di tracce interrogabili o che un video privo di caption non possa essere pubblicato.

Le capabilities sono relative all’adapter attivo e alla sorgente validata; provider disabilitato/non configurato o sorgente con `providerKey` differente restituisce tutte le flags a `false`. La matrice indica il supporto dell’adapter, non la presenza garantita di una traccia o di una velocità nel singolo video.

| Provider | posizione/durata/seek | velocità | caption | trascrizione LMS | playback a scadenza | download |
|---|---|---|---|---|---|---|
| YouTube | sì | sì, se player/video la espongono | sì, lingua preferita all’avvio; nessun selettore JD Learn | no | no | no |
| Vimeo | sì | sì, se account/video la consentono | sì, tracce interrogabili quando presenti | no | no | no |
| Cloudflare Stream | sì, se configurato | no | sì, preferenza di avvio; nessun selettore JD Learn | no | sì, token temporaneo | no |
| HTML5 | sì, se abilitato | sì, secondo supporto browser | sì, tracce native quando presenti | no | no | no |

`transcript` è `false` per tutti gli adapter: la trascrizione editoriale locale è gestita da JD Learn e non dipende dal provider. Le caption non sono generate dal componente. La velocità e le tracce restano facoltative e non modificano le regole di completamento.

## Preferenze del player (STU-05)

Nel player aula la velocità è una preferenza locale del browser, conservata nel solo localStorage del sito. Il selettore compare solo quando il player e il video segnalano che una velocità diversa da 1× è disponibile. YouTube fornisce i valori per il singolo video; Vimeo viene verificato tramite il suo SDK e può non consentire la funzione secondo account/video; HTML5 usa le velocità del browser. Cloudflare Stream non espone l’impostazione nella sua API e resta senza selettore. La velocità campionata continua a essere inclusa nella telemetria per mantenere corretto il calcolo degli intervalli; la preferenza non modifica la soglia di completamento. La selezione non viene sincronizzata fra dispositivi né salvata nel profilo Joomla.

Quando il player espone le tracce di sottotitoli/caption, l’aula mostra un selettore con le lingue disponibili e una voce per disattivarle. Il browser memorizza localmente la scelta; all’apertura successiva seleziona la lingua esatta o, se manca, una traccia con lo stesso codice lingua principale. Vimeo e HTML5 espongono le tracce al selettore. YouTube e Cloudflare Stream non espongono qui un elenco interrogabile: all’avvio ricevono la lingua locale preferita, se valida, e il provider decide se è disponibile; YouTube abilita i caption e Cloudflare imposta `defaultTextTrack`. Se la traccia non è disponibile, il provider mantiene il suo comportamento normale. I controlli nativi consentono allo studente di cambiare scelta durante la riproduzione. La preferenza non viene inviata al server né sincronizzata tra dispositivi; accesso a localStorage non disponibile o valori non validi sono ignorati. L’anteprima editoriale usa lo stesso controllo, senza creare progressi.


## P0 #532 — handshake YouTube IFrame API frontend (PR #541)

**P0 #532 — race YouTube IFrame API (PR #541, CI e test live pendenti):** l'adapter collegava `YT.Player` solo dopo `iframe.onload`, evento di navigazione della pagina YouTube e non garanzia di handshake dell'IFrame API. Ora la API viene collegata subito dopo l'inserimento dell'iframe nel DOM, prima del completamento della navigazione; referrer policy, dominio `youtube-nocookie.com`, ID video, consenso e telemetria restano invariati. Evidenza: l'utente vede il poster, Play resta su spinner in Safari e Chrome; YouTube diretto funziona. L'esito reale della modifica deve essere confermato sul sito di prova. Avanzamento globale 79,56% invariato.


## P0 #532 — delega autoplay per playback utente (PR #543)

**P0 #532 — permesso riproduzione IFrame YouTube (PR #543, collaudo installazione Joomla di prova pendente):** il player JD Learn dichiarava `allow="encrypted-media; fullscreen; picture-in-picture"`, omettendo `autoplay` richiesto dagli esempi ufficiali Google per gli iframe YouTube. La configurazione ora delega il permesso `autoplay` all'iframe, senza attivare autoplay automatico (il parametro resta `autoplay=0`); SDK, consenso, `Referer`, ACL e calcolo dei progressi invariati. Test di regressione sull'attributo `allow` e sul parametro autoplay. L'eventuale blocco residuo va diagnosticato con evidenza dell'evento YouTube, non con ulteriori modifiche speculative. Percentuale globale 79,56% invariata.

## Modalità didattica YouTube — fine lezione

Gli iframe YouTube sono caricati su `www.youtube-nocookie.com` con `rel=0`: secondo le policy correnti del provider questo **non elimina** i suggerimenti, ma ne limita la provenienza al canale del video. JD Learn non deve mascherare, intercettare o coprire i link e i controlli nativi dell'iframe. In aula, sotto il player, un riquadro nativo accessibile appare **solo** per YouTube quando il provider segnala `ended` **e** il salvataggio di progresso restituisce `lesson_completed=true` dal server. Offre il pulsante **Lezione successiva** esclusivamente quando la lezione successiva editoriale è accessibile secondo calendario e prerequisiti; nell'ultima lezione mostra la sola conferma. In preview e in modalità non tracciata non attribuisce completamenti. Replay, consenso revocato o chiusura del player rimuovono il riquadro. È sempre possibile usare i controlli YouTube. Non è garantita l'assenza di video correlati all'interno dell'iframe; per un ambiente senza tali elementi usare un provider controllabile (HTML5/Cloudflare Stream).

### P0: ripristino riproduzione dopo PR #571 (PR #572)

La PR #571, che sostituiva in loco l'iframe YouTube alla fine della lezione, è stata ritirata dal runtime a seguito di regressione segnalata nell'ambiente Joomla: i video non partivano. La PR #572 ripristina il flusso player della PR #570, precedentemente collaudata. Il riquadro finale rimane **sotto** all'iframe; non è ancora stata realizzata la soluzione in loco. Continuano ad applicarsi `rel=0`, tracciamento e guardia server per `lesson_completed`. Il nuovo design dovrà essere rivalutato separatamente con collaudo reale su video iniziale, replay, rinnovo grant e consenso.

### P0 — riapertura delle lezioni già completate

Confermato in collaudo reale: il video mai completato parte, mentre la lezione completata può mostrare «Lezione video completata» e terminare subito per il seek automatico a `resume_ms` prossimo alla durata. Il grant di playback espone `lesson_completed` e, per lezioni completate, `resume_ms=0`; il frontend non applica mai il seek di ripresa quando `lesson_completed=true`. Le lezioni in corso mantengono la ripresa salvata. La riapertura **non** azzera copertura, storico, completamento, iscrizione o attestato e non duplica il conteggio. Il collaudo browser reale rimane necessario prima della chiusura P0.

## Protezioni di fruizione EDGE-12/14

I grant sono verificati rispetto al provider richiesto e alla revisione della sorgente. Stream richiede una scadenza esplicita compatibile con il termine di accesso; un claim `downloadable` presente deve essere esattamente `false` (anche `null` è rifiutato). A ogni rinnovo vengono ricontrollate autorizzazione e protezione remota. Un provider mancante, disabilitato o non conforme non consente fallback pubblico, nuove sessioni, avanzamento o completamento implicito. I test automatizzati usano un provider simulato; il collaudo con Stream reale rimane distinto.

## CFG-03 — errori di riproduzione e correlazione

Il controller video usa `PublicLearningError` per le coppie chiave/stato ammesse: metodo 405, sessione/consenso/accesso 401/403, risorsa non divulgabile 404 neutro, conflitto 409, payload 413/422, limite 429 e provider indisponibile 503. Le risposte JSON di errore contengono `code` e `request_id`; il log tecnico dei guasti server usa lo stesso identificativo e non include credenziali, sorgente video o payload. La classificazione non modifica le autorizzazioni, i grant o la progressione. La regressione `tests/video-http.py` verifica codici, identificativi distinti e assenza di riferimenti/credenziali nelle risposte negate; la riproduzione con servizi reali rimane un collaudo separato.

## CORE-06 — etichetta sottotitoli

Il player condiviso riceve la voce per disattivare i sottotitoli dai cataloghi Joomla IT/EN (`COM_JLMS_VIDEO_CAPTIONS_OFF`). Se un'integrazione non fornisce questa etichetta, usa il messaggio di errore localizzato già presente nella configurazione, non una stringa inglese incorporata in JavaScript. Le tracce e le preferenze esposte dai provider non cambiano.

## ACC-01 — sottotitoli locali e verifica dell’accessibilità

Per una lezione video HTML5 l’autore può incollare una traccia WebVTT in testo semplice e indicarne la lingua. È ammessa una traccia locale, fino a 128 KiB e 2.000 cue; niente stili, markup, URL di file esterni o posizionamento arbitrario. Intestazione `WEBVTT`, riga vuota e intervalli `00:00:01.000 --> 00:00:03.000` separati da righe vuote; testo e tempi validati lato server, compresa la durata quando nota. Il contenuto resta nei parametri della versione della lezione. Dopo la sostituzione di un MP4, la traccia viene conservata ma non consegnata finché l’autore non la verifica e salva di nuovo. La checklist segnala l’assenza o l’invalidità, senza confondere trascrizione e sottotitoli né bloccare indiscriminatamente video privi di audio. Il descriptor autorizzato dell’aula o dell’anteprima contiene solo cue e lingua della lezione; il browser crea una TextTrack nativa mediante VTTCue, senza esporre un URL VTT pubblico. Il selettore esistente consente attivazione e disattivazione; i provider remoti continuano a gestire le proprie tracce. Le trascrizioni editoriali audio/video sono indipendenti. Nessuna generazione automatica, conformità WCAG certificata o garanzia di qualità dei contenuti caricati.

## PVD-04/05/06 — autorizzazione, errori e compatibilità

PVD-04/05/06 — PR #1336: riconciliazione degli 11 criteri software, incluse autorizzazione corrente, segregazione dei segreti, cache privata/no-store, indisponibilità isolata, conservazione dei progressi e contratto versionato. I test HTTP verificano i grant e gli errori; la suite comune esercita i quattro adapter, il lifecycle nativo e la compatibilità della distribuzione. Il collaudo AC-97/98/99/107 su provider reali, proxy/CDN e installazione target resta separato; quinto provider e servizi avanzati fase 2.

**PRI-03:** la policy `site_consent` nega esplicitamente il caricamento in caso di bridge CMP assente, incompleto, non funzionante o con risposta diversa dal booleano `true`. Il controllo vale anche per l'acquisizione dei metadati in editor; non cambia la policy `embed` esplicitamente configurata né il player MP4 locale. Nessuna telemetria di terze parti viene aggiunta da JD Learn.

## SECDEV-05 — confine API Stream

Il componente normalizza gli URL Cloudflare Stream riconosciuti durante l'authoring. La richiesta API autenticata accetta esclusivamente l'identificativo video canonico di 32 caratteri esadecimali minuscoli; riferimenti runtime non canonici vengono rifiutati prima della risoluzione delle credenziali e del trasporto. Nessun URL remoto arbitrario o ripiego pubblico. I test negativi in `tests/cloudflare.php` verificano il confine senza contattare servizi reali; il collaudo operativo resta separato.
