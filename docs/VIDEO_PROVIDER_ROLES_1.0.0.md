**Diagnostica Cloudflare Stream.** Il badge locale verde indica che il plugin è attivo e i prerequisiti di configurazione sono presenti per l’account configurato. Non è una verifica della connessione, del token o delle protezioni remote: questi controlli rimangono distinti e richiedono un’operazione esplicitamente autorizzata. La dashboard non invoca provider né risolve credenziali.

**SECDEV-06:** su hosting condiviso, il super utente gestisce il token da JD Learn → Diagnostica, senza modifiche PHP. Il valore è cifrato, associato all’Account ID e non rileggibile. Il campo nativo del plugin accetta solo `env:JLMS_SECRET_NOME` o vuoto; il riferimento ha precedenza se presente. Per rotazione, rimozione locale, revoca in Cloudflare e backup vedere [la guida Stream](CLOUDFLARE_STREAM.md).

Per HTML5, l’anteprima editoriale del backend usa la stessa sessione amministrativa per leggere il file protetto. L’operatore deve essere autorizzato nel corso e alla gestione dei materiali. Il percorso dell’aula resta separato; nessun provider attribuisce progresso durante l’anteprima.

Il salvataggio del plugin Cloudflare Stream con un riferimento non valido torna all’editor nativo e mantiene le impostazioni precedenti, senza memorizzare il valore rifiutato.

Agli studenti e agli operatori in anteprima viene spiegato se il sito blocca i video esterni o se manca il consenso; il messaggio non modifica i controlli configurati né autorizza il player a caricare risorse esterne. In aula il segnaposto nomina il provider. Se il sito implementa anche il comando opzionale `window.JlmsConsent.openPreferences(providerKey)`, lo studente può aprire il pannello della CMP; aprirlo non concede consenso. Senza questo comando rimane l’indicazione di assistenza. Un errore di avvio offre la riprova sulla stessa lezione. Non aggiungere collegamenti esterni per aggirare rifiuto o revoca.

**LES-02/03/04:** la policy dei link ispeziona ogni parametro, anche oltre i limiti di parsing PHP, e gli attributi href dei contenuti filtrati. Gli upload oltre limite e le directory esterne non valide devono fallire senza sostituire la sorgente corrente. Lo storage gestito nel sito contiene video cifrati. Nessuna capacità illimitata di transcodifica, storage o CDN è inclusa o attestata dai test automatici.

# Provider video — guida per amministratore, autore e sviluppatore (1.0.0)

Il feedback di completamento non è deciso dall’adapter: l’aula aggiorna percentuale e stato della lezione usando il risultato confermato dal server, senza ricaricare la pagina.

Durante il seek un SDK può non avere ancora una posizione numerica: il player comune scarta il singolo campione non valido e ristabilisce l’ancora al primo campione valido successivo, senza attribuire avanzamento al tratto non osservato. La validazione server resta invariata; il rifiuto HTTP 422 è un errore del salvataggio, non una revoca ACL. Ricollaudare pausa e ripresa effettiva nella stessa lezione con il discente autorizzato (#2265).

Questa guida descrive le **funzioni implementate**, non opzioni pianificate. Fonti: `docs/VIDEO.md`, `docs/CLOUDFLARE_STREAM.md`, `docs/HTML5_VIDEO.md`, i manifest di `plugins/jlmsvideo/{youtube,vimeo,cloudflarestream,html5}` e il contratto `libraries/jlms/src/Video/VideoProviderInterface.php`.

In aula lo studente riceve soltanto feedback funzionale: gli stati ordinari di avvio e salvataggio non generano messaggi persistenti e gli errori tecnici del provider non sono esposti. La classificazione degli adapter rimane separata dall’interfaccia pubblica; per le verifiche tecniche usare la diagnostica amministrativa e le guide specifiche.

Se YouTube rimane in caricamento per almeno 15 secondi, l’aula mostra «Riprova il video». La ripresa è su richiesta dello studente: niente tentativi automatici né modifica alla soglia o ai progressi già confermati. Nel collaudo provare sia il recupero del caricamento sia la riproduzione continua; uscire e riaprire dopo la soglia per distinguere il salvataggio effettivo dal messaggio a schermo.

Gli adapter normalizzano gli eventi ma non determinano il traffico di salvataggio: il componente raggruppa i campioni, applica una cadenza nominale configurabile (15–30 s), limita gli invii ravvicinati e ritenta lo stesso batch senza delegare crediti al provider. La [prova PERF-05](PERF05_SAVE_CADENCE_1.0.0.md) distingue regressioni simulate da collaudo con SDK reali.


## Amministratore — installazione, policy, sicurezza e ripristino

I quattro provider base usano nel manifest i rispettivi nomi di prodotto, uguali in IT ed EN, per rendere leggibili i nuovi eventi di configurazione nel registro Joomla. L’identità Joomla dei plugin deriva da gruppo ed elemento, non dall’etichetta: l’aggiornamento non duplica i plugin e non riscrive il registro storico.

1. Installare/aggiornare **l'intero pacchetto JD Learn** con il gestore estensioni Joomla; verificare la versione comune del pacchetto e le quattro estensioni nel gruppo `jlmsvideo`. Non sovrascrivere i plugin a mano. Usare un sito di prova e un backup verificabile prima di un upgrade.
2. Aprire JD Learn → Dashboard → Stato dei provider e Gestione plugin Joomla (solo con autorizzazione `core.manage` per `com_plugins`). Un plugin installato non è necessariamente abilitato: attivare l'estensione solo dopo avere verificato l'impostazione `playback_enabled` e la policy di consenso del componente. I nuovi plugin non avviano da soli il video.
3. Per video esterni scegliere nelle opzioni JD Learn `blocked`, `embed` oppure `site_consent`. In modalità `site_consent` il sito deve fornire l'integrazione descritta in `docs/VIDEO.md` (`window.JlmsConsent.isAllowed(providerKey)` e evento `jlms:consent-changed`). Definire CSP compatibile con gli SDK effettivamente usati e verificare la privacy policy: non disabilitare CSP o consenso per aggirare un errore.
4. Per **Cloudflare Stream** leggere la guida dedicata prima di impostare le credenziali API **solo server-side**, da JD Learn → Diagnostica come super utente, oppure mediante riferimento ambiente facoltativo. Il player riceve solo un token temporaneo con scadenza. Non inserire token o segreti nel riferimento del video, negli screenshot o nella documentazione.
5. Per **HTML5** usare lo storage gestito cifrato o configurare una directory privata esterna, consentire la modalità di consegna implementata e verificare upload, scansione, autorizzazioni, Range e cancellazione secondo `docs/HTML5_VIDEO.md`. Non rendere accessibili i file mediante URL pubblici.
6. In caso di plugin non installato, disabilitato, non registrato o non configurato leggere la diagnostica in Dashboard: le istruzioni sono **in sola lettura**. Lo stato `ready` indica solo prerequisiti locali, **non** prova di riproduzione sul servizio remoto.
7. **Backup e ripristino:** prima delle modifiche salvare DB, directory privata dei materiali e configurazione Joomla, più una copia sicura dei segreti fuori dalla document root. Su istanza disposable eseguire un ripristino e verificare ruoli, riferimenti video, progressi già presenti, credenziali server-side e task. Ripristinare un plugin non equivale a riemettere attestati, ricreare completamenti o cancellare code. Evitare disinstallazione di componenti con iscritti attivi; per disattivare un provider controllare prima lezioni pubblicate e riproduzioni.
8. Dopo ogni aggiornamento provare almeno una lezione autorizzata per ogni provider utilizzato, entrambe le lingue e un utente senza diritto di visualizzazione. La CI non sostituisce questi test Joomla.

## Autore — configurazione delle lezioni

Se il selettore dei provider è disabilitato perché non è attivo alcun provider, chiedere a chi amministra il sito di abilitarne uno in Joomla. Una sorgente già salvata con provider inattivo mostra l’opzione storica senza permettere di selezionarla di nuovo; non viene sostituita automaticamente e l’anteprima non contatta il provider.

1. Usare il programma di una **bozza** del corso e la propria autorizzazione Joomla. Selezionare un provider disponibile e inserire solo la sorgente prevista: ID/URL ammessi per YouTube e Vimeo, identificativo Cloudflare Stream o risorsa MP4 locale caricata e verificata. Non digitare token in URL o descrizioni.
2. Richiedere **Rileva automaticamente** per la durata. Se il provider non risponde, riprovare oppure utilizzare il ripiego manuale nei limiti documentati (da 1 secondo a 8 ore) con sorgente controllata. La durata manuale non risolve blocchi di embed, CSP o consenso.
3. Verificare nell'anteprima i prerequisiti del sito, gli eventuali permessi, consenso e metadati. Un plugin registrato o localmente configurato non garantisce che il video sia incorporabile o accessibile. Il controllo editoriale non attribuisce crediti agli studenti.
4. Per lezioni tracciate la pubblicazione richiede capacità di posizione, durata e seek; un adapter che non le fornisce non deve consentire completamenti fittizi. Per lezioni di consultazione valgono i diversi requisiti documentati.
5. Quando cambia la sorgente di una lezione pubblicata usare il percorso di **nuova versione** del corso. Non sostituire un file o un riferimento per riscrivere retroattivamente progressi esistenti.
6. Provare da studente autorizzato l'apertura, la ripresa e la fine del video; provare anche accesso negato, sessione scaduta e revoca consenso su provider esterno. Registrare le prove nel testbook, non solo come verifica visiva del player.

## Sviluppatore — contratto v1 e integrazione senza patch al componente

**Contratto verificato nel codice:** `VideoProviderRegistry::register(ProviderDescriptor, Closure)` usa chiave `[a-z][a-z0-9_]{1,63}`, `contractMajor=1` e chiavi uniche; la factory lazy deve restituire `VideoProviderInterface`, con descrittore della stessa chiave e major version. Evento `RegisterVideoProvidersEvent::NAME` = `onJlmsRegisterVideoProviders`. Il plugin si iscrive all'evento tramite `SubscriberInterface` e Joomla carica il gruppo `jlmsvideo`. I provider base mostrano il modello in `plugins/jlmsvideo/youtube/src/Extension/Youtube.php`.

L'interfaccia `VideoProviderInterface` richiede `getDescriptor`, `getCapabilities`, `normaliseSource`, `validateSource`, `fetchMetadata`, `createPlaybackDescriptor` e `getFrontendAdapterAsset`. Il componente conserva ACL, consenso, sessioni, durata e calcolo di progresso: **il plugin non deve accreditare autonomamente progressi**. Non dichiarare capacità false né esporre credenziali in payload browser. Il JS adapter richiede una risorsa WAM registrata e compatibile con il contratto player; una sola registrazione PHP non fornisce un player funzionante.

### Esempio di estensione per il contratto (senza player)

La directory `docs/examples/video-provider-contract/` contiene `ExampleProvider.php`, `register.php` e lo scheletro Joomla `plugin/` (manifest, service provider, subscriber e adapter). È un **esempio di registrazione compatibile** che riceve `VideoProviderRegistryInterface` (nel vero subscriber Joomla si passa `$event->getRegistry()`), eseguibile nei test del repository e volutamente *non utilizzabile come quinto provider in produzione*: `AbstractFoundationProvider` rifiuta riproduzione e metadata, e `SourceNormalizer` accetta soltanto le chiavi già implementate. Per un provider reale occorre implementare validazione della sorgente, metadata, autorizzazione, asset frontend, consenso, test HTTP, casi negativi e documentazione completa del plugin, senza modificare JD Learn. Non distribuire la fixture di esempio nel pacchetto Joomla.

Verifiche dell'esempio: `php tests/provider-contract-example.php` testa registrazione lazy, matching della chiave e rifiuto di chiavi duplicate o major version errate. Per test del nuovo provider vero aggiungere prove server, JavaScript browser e collaudo Joomla. Nessun provider esterno è certificato dalla presenza di questa guida.

Quando la durata rilevata dal player non è compatibile con quella pubblicata, lo studente può comunque vedere il video autorizzato. La copertura nuova non si registra finché i metadati non sono verificabili. In caso di discordanza persistente, verificare la sorgente e usare «Rileva automaticamente» nella bozza; pubblicare la correzione senza alterare le versioni già assegnate. La soglia di visione decide il completamento, non l’avvio del player.

## Indice delle guide e dei contratti PBASE-03

| Provider incluso | Guida distribuita nel plugin | Prove automatiche di riferimento |
|---|---|---|
| YouTube | [README YouTube](../plugins/jlmsvideo/youtube/docs/README.md) | [HTTP](../tests/video-http.py), [adapter JS](../tests/video-player.mjs) |
| Vimeo | [README Vimeo](../plugins/jlmsvideo/vimeo/docs/README.md) | [HTTP](../tests/video-http.py), [adapter JS](../tests/video-player.mjs) |
| Cloudflare Stream | [README Stream](../plugins/jlmsvideo/cloudflarestream/docs/README.md), [configurazione](CLOUDFLARE_STREAM.md) | [PHP](../tests/cloudflare.php), [Joomla](../tests/joomla-cloudflare.php), [adapter JS](../tests/video-player.mjs) |
| HTML5 locale | [README HTML5](../plugins/jlmsvideo/html5/docs/README.md), [configurazione](HTML5_VIDEO.md) | [HTTP](../tests/html5-http.py), [adapter JS](../tests/video-player.mjs) |

Riferimenti comuni: [specifiche dei provider e dizionari](specifications/Sviluppo_sicuro_e_specifiche_plugin_video_1.0.md), [contratto servizi/player](specifications/Servizi_endpoint_LMS_Joomla_1.0.md), [matrice di collaudo provider](specifications/Matrice_collaudo_plugin_video_1.0.csv), [guida operativa](VIDEO.md), [contratto PHP v1](../libraries/jlms/src/Video/VideoProviderInterface.php), [esempio Joomla](examples/video-provider-contract/plugin/src/Extension/Exampleprovider.php), [test esempio](../tests/provider-contract-example.php). I manuali amministrativi offline sono [IT](../component/administrator/help/it-IT/manual.html#operations-video) ed [EN](../component/administrator/help/en-GB/manual.html#operations-video). Non confondere le specifiche approvate (target) con i comportamenti documentati e verificati dei plugin distribuiti.

## Checklist di manutenzione delle guide

Prima di distribuire una modifica: mantenere documentazione dei quattro provider base sincronizzata con i manifest, rieseguire `python3 tests/provider-doc-contract.py` e `python3 tests/provider-package-gate.py`, verificare PR e build con i controlli della CI, testare installazione/upgrade con credenziali e file privati preservati. Il gate del builder **blocca** documentazione base mancante o campi non descritti ma non verifica la qualità di tutte le procedure.

### Gate obbligatorio per le modifiche ai provider

`tools/provider_change_gate.py` verifica il diff effettivo della PR, anche in bozza. Per modifiche a sorgenti, service provider, asset o configurazione funzionale dei quattro plugin, aggiornare nella stessa PR questa guida contrattuale, `docs/VIDEO.md`, `CHANGELOG.md`, il README distribuito di ciascun provider interessato e almeno un test di regressione pertinente. Per il contratto condiviso (library Video, evento di registrazione, servizi Video, controller Video, diagnostica e JS video) sono obbligatori i tre documenti comuni e un test pertinente. Le sole modifiche documentali, le modifiche estranee al perimetro e le sole variazioni XML di versione/data non impongono modifiche fittizie. Rimozioni di sorgenti sono considerate cambiamenti; cancellare guide/test non soddisfa il gate. Non modificare la baseline approvata solo per superare la CI: aggiornare la descrizione del contratto effettivamente implementato e, quando necessario, formalizzare separatamente una modifica di specifica.

Eseguire `python3 tests/provider-change-gate.py` e `python3 tools/provider_change_gate.py --base-ref origin/main`. Il gate verifica presenza e variazione dei documenti/test, non può stabilirne da solo qualità o pertinenza semantica; la review e l'esecuzione CI restano obbligatorie. I test su servizi remoti e l'accettazione AC-118 restano separati.

Per l'inventario dei 40 scenari, le verifiche di installazione pulita, upgrade con stati misti e rimozione nativa, vedere [PBASE-04 — ciclo di vita](PBASE04_PROVIDER_LIFECYCLE.md). Le prove automatiche e il collaudo operativo sono distinti.

## Protezioni di fruizione EDGE-12/14

I grant sono verificati rispetto al provider richiesto e alla revisione della sorgente. Stream richiede una scadenza esplicita compatibile con il termine di accesso; un claim `downloadable` presente deve essere esattamente `false` (anche `null` è rifiutato). A ogni rinnovo vengono ricontrollate autorizzazione e protezione remota. Un provider mancante, disabilitato o non conforme non consente fallback pubblico, nuove sessioni, avanzamento o completamento implicito. I test automatizzati usano un provider simulato; il collaudo con Stream reale rimane distinto.

La gestione delle sessioni scadute è del componente e non del provider. All'avvio autorizzato, il componente legge un lotto limitato di sessioni scadute senza lock di scrittura ed elimina soltanto quelle ancora scadute per ID, prima della transazione che apre il player. Nella transazione rivalida accesso e sorgente. Questo mantiene separata la pulizia globale dai lock dell'iscrizione e non cambia grant, rinnovo o limiti del provider. La regressione Joomla verifica la rimozione delle sessioni scadute e la conservazione di quelle attive.

## Locandina locale e responsabilità condivise (VID-01/02/03)

La locandina è un asset privato associato alla lezione/versione, non una capacità del provider né una sorgente di tracking. Il componente valida selezione e accesso, la mostra prima della disponibilità del player e la nasconde quando pronto senza alterare i controlli nativi. Per HTML5 la locandina può essere impostata anche sull'elemento video. La sostituzione MP4 aggiorna i soli metadati sorgente e conserva i parametri editoriali. Le capacità opzionali effettive rimangono soggette al provider e al collaudo con sorgenti reali.

## CFG-03 — errori di riproduzione e correlazione

Il controller video usa `PublicLearningError` per le coppie chiave/stato ammesse: metodo 405, sessione/consenso/accesso 401/403, risorsa non divulgabile 404 neutro, conflitto 409, payload 413/422, limite 429 e provider indisponibile 503. Le risposte JSON di errore contengono `code` e `request_id`; il log tecnico dei guasti server usa lo stesso identificativo e non include credenziali, sorgente video o payload. La classificazione non modifica le autorizzazioni, i grant o la progressione. La regressione `tests/video-http.py` verifica codici, identificativi distinti e assenza di riferimenti/credenziali nelle risposte negate; la riproduzione con servizi reali rimane un collaudo separato.

## CORE-06 — etichetta sottotitoli

Il player condiviso riceve la voce per disattivare i sottotitoli dai cataloghi Joomla IT/EN (`COM_JLMS_VIDEO_CAPTIONS_OFF`). Se un'integrazione non fornisce questa etichetta, usa il messaggio di errore localizzato già presente nella configurazione, non una stringa inglese incorporata in JavaScript. Le tracce e le preferenze esposte dai provider non cambiano.

## ACC-01 — sottotitoli locali e verifica dell’accessibilità

Per una lezione video HTML5 l’autore può incollare una traccia WebVTT in testo semplice e indicarne la lingua. È ammessa una traccia locale, fino a 128 KiB e 2.000 cue; niente stili, markup, URL di file esterni o posizionamento arbitrario. Intestazione `WEBVTT`, riga vuota e intervalli `00:00:01.000 --> 00:00:03.000` separati da righe vuote; testo e tempi validati lato server, compresa la durata quando nota. Il contenuto resta nei parametri della versione della lezione. Dopo la sostituzione di un MP4, la traccia viene conservata ma non consegnata finché l’autore non la verifica e salva di nuovo. La checklist segnala l’assenza o l’invalidità, senza confondere trascrizione e sottotitoli né bloccare indiscriminatamente video privi di audio. Il descriptor autorizzato dell’aula o dell’anteprima contiene solo cue e lingua della lezione; il browser crea una TextTrack nativa mediante VTTCue, senza esporre un URL VTT pubblico. Il selettore esistente consente attivazione e disattivazione; i provider remoti continuano a gestire le proprie tracce. Le trascrizioni editoriali audio/video sono indipendenti. Nessuna generazione automatica, conformità WCAG certificata o garanzia di qualità dei contenuti caricati.

## PVD-04/05/06 — verifiche di sicurezza e lifecycle

PVD-04/05/06 — PR #1336: riconciliazione degli 11 criteri software, incluse autorizzazione corrente, segregazione dei segreti, cache privata/no-store, indisponibilità isolata, conservazione dei progressi e contratto versionato. I test HTTP verificano i grant e gli errori; la suite comune esercita i quattro adapter, il lifecycle nativo e la compatibilità della distribuzione. Il collaudo AC-97/98/99/107 su provider reali, proxy/CDN e installazione target resta separato; quinto provider e servizi avanzati fase 2.

## PRI-03 — bridge CMP fail-closed

L'aula e l'anteprima editoriale non richiedono grant o moduli provider con policy `site_consent` quando il ponte manca, è malformato, genera eccezioni o restituisce un valore diverso da `true` booleano. Le fixture `tests/video-player.mjs` e `tests/video-metadata.mjs` esercitano YouTube, Vimeo e Cloudflare Stream. HTML5 locale e modalità `embed` esplicitamente selezionata restano distinti; collaudo con CMP, browser e servizi reali separato.

## SECDEV-05 — confine API Stream

Il componente normalizza gli URL Cloudflare Stream riconosciuti durante l'authoring. La richiesta API autenticata accetta esclusivamente l'identificativo video canonico di 32 caratteri esadecimali minuscoli; riferimenti runtime non canonici vengono rifiutati prima della risoluzione delle credenziali e del trasporto. Nessun URL remoto arbitrario o ripiego pubblico. I test negativi in `tests/cloudflare.php` verificano il confine senza contattare servizi reali; il collaudo operativo resta separato.

L’apertura di una lezione video non mostra conferme di avvio quando la richiesta riesce. Gli errori rimangono visibili; la regola di completamento della lezione non cambia.

Con Vimeo il rifiuto della funzione opzionale di velocità, identificato dal metodo `setPlaybackRate` nell’evento SDK, non è un errore di riproduzione. Restano distinti gli errori del player e le restrizioni di accesso. Verifica su fixture; non equivale a collaudo con Vimeo reale.

### Compatibilità Cloudflare Stream su hosting

Cloudflare Stream: JD Learn accetta la scadenza restituita come stringa decimale canonica solo se la conversione in secondi è esatta e il valore rispetta la finestra autorizzata. L’iframe invia solo l’origine HTTPS del sito, non il percorso o la query della lezione, così la lista di origini Cloudflare resta applicabile. URL firmati, vincoli didattici e download disabilitato restano invariati.

### Registrazione Joomla e incompatibilità

All’avvio editoriale una registrazione con versione di contratto sconosciuta o chiave duplicata resta esclusa e può essere diagnosticata, senza interrompere la raccolta dei provider indipendenti. La chiave duplicata non viene risolta scegliendo arbitrariamente un vincitore. I riferimenti già salvati restano invariati e non danno luogo a fallback. Ricollaudare su Joomla pulito e su upgrade: plugin sano visibile, plugin incompatibile diagnosticato, ripristino della configurazione, biblioteche native e separazione della prova di riproduzione effettiva.

Con la 0.74.83-dev il trasporto HTTP nativo di Stream usa esclusivamente driver Joomla compatibili con la disattivazione dei redirect (Curl o Stream). In assenza di un driver sicuro il provider non rilascia grant; per l’amministratore l’indisponibilità resta distinta da una modifica delle credenziali o dei permessi.

**0.74.86-dev — #2275:** l'anteprima HTML5 di un autore autorizzato può essere aperta anche prima dell’associazione del file. Quando la bozza non ha ancora un MP4, il messaggio specifico è `COM_JLMS_VIDEO_FILE_MISSING` (HTTP 422), non la revoca dell’accesso. I controlli 401/403/404 per richieste fuori perimetro, il gruppo di plugin, le credenziali, le regole del discente e il caricamento dei file protetti sono invariati. Vedere [verbale su tst](QA_EVIDENCE_2026-12-24_VID06_HTML5_PREVIEW_MISSING.md).
