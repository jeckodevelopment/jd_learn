# Cloudflare Stream

Un riferimento non valido mostra un errore localizzato e riapre l’editor Joomla senza sostituire le impostazioni salvate.

Il plugin base `plg_jlmsvideo_cloudflarestream` supporta video on demand e token temporanei esclusivamente tramite API. È disabilitato inizialmente e richiede `playback_enabled=1` e la policy di consenso del componente. La firma locale non è implementata: il form Joomla non espone più questa modalità né i campi chiave. Eventuali `signing_mode`, `signing_key_ref` o `signing_key_id` salvati da versioni precedenti sono ignorati; la migrazione al plugin 0.7.1 non richiede modifiche ai video o ai segreti API. Il provider HTML5 per i video MP4 locali è documentato separatamente in `HTML5_VIDEO.md`.

## Configurazione

| Campo plugin | Valore/regola |
|---|---|
| `account_id` | Account Cloudflare, 32 caratteri esadecimali minuscoli |
| `playback_domain` | Host esatto `customer-CODICE.cloudflarestream.com`, senza schema/path/porta |
| `site_host` | Host del sito, es. `learning.example.org`; deve essere autorizzato esattamente nel video |
| `api_token_ref` | Facoltativo. Lasciare vuoto per usare la credenziale salvata nel backend. Per l’opzione ambiente, solo `env:JLMS_SECRET_NOME`, mai il valore |
| `token_ttl_seconds` | 60–3600, default900; ulteriormente ridotto dalle scadenze didattiche note |
| `renew_before_seconds` | Positivo e inferiore al TTL, default120 |
| `remote_timeout` | 1–10 secondi per richiesta, default5 |

### Hosting condiviso (nessuna configurazione PHP da modificare)

1. Salvare nel plugin Account ID, dominio di riproduzione e host del sito. Lasciare vuoto `api_token_ref`.
2. Come super utente Joomla aprire **JD Learn → Diagnostica**. Nella sezione **Cloudflare Stream: credenziale API** inserire un token dedicato e salvare. Il valore non viene riproposto nel form; il pannello indica solo la presenza, non la validità remota. I permessi delegati al componente non danno accesso alla gestione della credenziale. Con il plugin e la riproduzione attivi, tutti i parametri locali validi e una credenziale salvata per l’account configurato (oppure un riferimento ambiente formalmente valido), la riga Provider mostra il badge verde **Configurato**. Il controllo non risolve il segreto, non esegue plugin e non chiama Cloudflare. La riga delle protezioni remote resta non verificata: occorre collaudare un video privato autorizzato per verificare token, signed URLs e origine.
3. Per ruotarlo, salvare il nuovo token e poi revocare quello precedente in Cloudflare. **Rimuovi il token salvato** lo elimina dal sito, non dall’account Cloudflare; revocarlo anche lì quando non serve più. La credenziale è associata all’Account ID e non viene usata per un account diverso.
4. Abilitare il provider e verificare una lezione di test con un video privato, senza esporre token o URL di riproduzione firmati nelle evidenze.

La credenziale è cifrata e autenticata con OpenSSL usando una chiave derivata dal segreto già presente in Joomla, senza scrivere `configuration.php` e senza richiedere modifiche a PHP-FPM, php.ini o ai file della web root. Non è salvata nei parametri del plugin né inclusa negli export JD Learn. Un backup completo con database e configurazione del sito può recuperarla e deve essere protetto. In caso di clone o rotazione del segreto Joomla, impostare un nuovo token dedicato; revocare quello precedente. Prima della disinstallazione, rimuovere il token e revocarlo anche in Cloudflare.

### Ambiente server (facoltativo)

Un riferimento valido `env:JLMS_SECRET_NOME` ha la precedenza; se il segreto non è disponibile o non è valido, il plugin non usa implicitamente il token salvato nel backend. Per passare al backend, svuotare il riferimento. L’hosting deve rendere la variabile disponibile al processo PHP solo se si sceglie questa modalità. I parametri Joomla accettano il riferimento o un campo vuoto, non il valore letterale.

In entrambi i casi, limitare la credenziale al solo account di prova e ai permessi necessari per leggere i dettagli e richiedere i token Stream; non usare una Global API Key. Nel collaudo del 24/12/2026 su tst, un token limitato al solo account e a Stream Read non consentiva l'apertura del player; lo stesso token con Stream Edit (Stream Write nella terminologia API) funzionava. Non sono stati aggiunti permessi per Images o altri servizi; vedere [verbale Stream credenziali](QA_EVIDENCE_2026-12-24_STREAM_CREDENTIALS_ROTATION_FULL.md). La diagnosi locale non contatta Cloudflare, non legge il valore e non certifica la configurazione remota. Disattivare la registrazione dei corpi delle richieste amministrative nel proxy o nel sistema di debug, se configurata. Verificare a parte le origini e il requisito degli URL firmati.

Sul video Cloudflare impostare `requireSignedURLs=true` e `allowedOrigins` contenente l'hostname esatto del sito. Liste vuote, host assente, voci non testuali, hostname DNS malformati e qualsiasi wildcard (anche di sottodominio accanto all’host esatto) sono rifiutati prima della richiesta di firma, sia in apertura sia in rinnovo. Il plugin non abilita automaticamente queste protezioni. Il server verifica UID/account, video pronto, durata e hostname HLS associato alla configurazione. L’URL HLS deve corrispondere al manifest HTTPS atteso, senza credenziali, porta esplicita, query o frammento. Il dominio non è scelto dall'autore e nessun endpoint arbitrario viene richiesto.

## Pubblicazione e rilascio

L'autore usa un UID/URL riconosciuto e conferma la durata, come per gli altri video. Prima di congelare una bozza, il componente legge i metadati remoti senza lock di scrittura; nella transazione successiva ricontrolla revisioni, sorgenti e durata. Una verifica fallita lascia la bozza invariata. L'incremento limita a100 le lezioni Cloudflare per una singola pubblicazione e non ha ancora una verifica asincrona: i timeout PHP/provider possono richiedere un limite pratico inferiore. Non è una certificazione della configurazione remota futura.

Per ogni rilascio o rinnovo, il componente:

1. Verifica accesso corrente Joomla, proprietà, iscrizione e sorgente.
2. Legge i dettagli da `https://api.cloudflare.com/client/v4/accounts/{account}/stream/{uid}` e richiede il token a `.../{uid}/token`; TLS verificato, redirect disabilitati, timeout limitato e nessun retry automatico server.
3. Rifiuta video pubblici/non pronti, dominio/origini incoerenti, risposte inattese e token con UID, algoritmo, durata o download non conformi. Il token proviene esclusivamente dalla risposta TLS dell'API fissa: non si accettano JWT del client e non si presenta il parsing dei claim come verifica crittografica autonoma.
4. Ricontrolla identità/entitlement e sorgente dopo la rete; soltanto allora conserva lo stato di sessione e restituisce il descrittore. Nessuna chiamata remota avviene nella transazione di scrittura.

Il browser riceve dominio e token temporaneo, scadenza e intervallo di rinnovo. La credenziale amministrativa, account config e riferimento al segreto non sono inclusi nel descrittore. Il token playback è necessariamente visibile al destinatario autorizzato e rimane un bearer token fino alla sua scadenza: non è legato crittograficamente all'utente Joomla. Download disabilitato; nessun poster remoto aggiuntivo, traccia o link MP4 viene emesso.

TTL default15 minuti, rinnovo previsto2 minuti prima; per TTL brevi si usa al massimo metà della vita residua come anticipo. Il token è limitato dalla prima scadenza didattica nota fra fine della lezione, dell’edizione e dell’iscrizione. La fine promozionale del corso non limita la fruizione degli iscritti. Il rinnovo rilegge gli stessi limiti e non rilascia un nuovo token quando la lezione è chiusa. Dopo revoca accesso non si rilasciano nuovi token; un token già consegnato e il buffer possono conservare validità residua. Cambiamenti remoti successivi alla verifica non possono essere esclusi dal componente.

## Rinnovo e progressi

Endpoint aggiuntivo: `POST index.php?option=com_jlms&task=video.renew&format=json`, sessione e CSRF nativi. Input: `enrollment_id`, `lesson_id`, `session_id`, `source_revision`, `consent=1`. L'identità deriva esclusivamente dalla sessione. Un rinnovo anticipato, concorrente già superato o riferito a una diversa sorgente restituisce409. Le generazioni del token non sostituiscono sequenze e copertura della stessa sessione.

Il client mette in pausa, salva il buffer, chiede rinnovo e ricrea l'iframe conservando la posizione. Il nuovo player resta in pausa: il messaggio invita a premere play. Questo evita affidarsi a proprietà SDK di sostituzione token non documentate. Non è ancora un rinnovo privo di interruzione. Un fallimento temporaneo mantiene la pausa e ritenta; errori di accesso/conflitto interrompono la sessione. Il caricamento iniziale rispetta il consenso; revoca durante l'inizializzazione impedisce la creazione successiva dell'iframe.

Il salvataggio della copertura non invoca API Cloudflare. Stato della riproduzione, budget temporale, progressi e sessione restano nel componente. La scadenza del token impedisce nuovo credito con quella sessione fino al rinnovo; storico e progressi non vengono cancellati. Le prove browser rimangono dichiarazioni del client, non attestazioni di attenzione.

## Errori, capacità e collaudo

Messaggi distinti per configurazione/segreto assente, credenziale rifiutata, video mancante, non pronto, pubblico, origine negata, rate limit e indisponibilità. Nessuna risposta remota, Authorization o URL con token viene inserita nei messaggi/log applicativi. Le eccezioni di trasporto sono sostituite da errori controllati. Eventuale logging HTTP aggiuntivo del sito/hosting va configurato separatamente per non raccogliere credenziali.

Capacità dichiarate: posizione, durata, seek, playback a scadenza. Download, sottotitoli/trascrizioni gestiti dal componente, interfaccia velocità e firma locale non sono dichiarati completati. L'adapter usa lo SDK ufficiale Stream Player; nessuna modifica globale alla CSP, nessun autoplay iniziale. Autorizzare nel sito i domini SDK e il dominio playback richiesti.

Test automatizzati con risposte API e SDK simulati: privacy/origini/account, limiti token, revoca durante risposta remota, rinnovo, expiry, conservazione progressi e assenza di lock di scrittura durante la rete. Nessuna chiave reale o chiamata Cloudflare viene utilizzata in CI. Queste prove non sostituiscono un collaudo con account/video reali, credenziali ruotate, link pubblico effettivamente negato, browser mobile/desktop e CSP/CMP.

La modalità API fa due richieste per rilascio/rinnovo e una lettura per lezione alla prima pubblicazione. Nessuna cache dei metadati viene usata in questo incremento; il parametro storico `metadata_cache_ttl` non cambia tale comportamento. Carichi elevati richiedono verifica dei limiti Cloudflare e collaudo: la firma locale e una cache verificata rimangono attività successive. Non è stato eseguito il benchmark300/500 studenti né certificata la patch Joomla corrente.

Fonti primarie: [protezione Stream](https://developers.cloudflare.com/stream/viewing-videos/securing-your-stream/), [dettagli video](https://developers.cloudflare.com/api/resources/stream/methods/get/), [token API](https://developers.cloudflare.com/api/resources/stream/subresources/token/methods/create/), [Stream Player API](https://developers.cloudflare.com/stream/viewing-videos/using-the-stream-player/using-the-player-api/).

## Protezioni di fruizione EDGE-12/14

I grant sono verificati rispetto al provider richiesto e alla revisione della sorgente. Stream richiede una scadenza esplicita compatibile con il termine di accesso; un claim `downloadable` presente deve essere esattamente `false` (anche `null` è rifiutato). A ogni rinnovo vengono ricontrollate autorizzazione e protezione remota. Un provider mancante, disabilitato o non conforme non consente fallback pubblico, nuove sessioni, avanzamento o completamento implicito. I test automatizzati usano un provider simulato; il collaudo con Stream reale rimane distinto.

## Confine API SECDEV-05

Il confine API accetta soltanto l'identificativo video canonico di 32 caratteri esadecimali minuscoli. Gli URL riconosciuti in authoring vengono normalizzati prima del salvataggio; un riferimento non canonico in un oggetto runtime viene rifiutato prima di risolvere credenziali o effettuare richieste. Nessun ripiego pubblico.
