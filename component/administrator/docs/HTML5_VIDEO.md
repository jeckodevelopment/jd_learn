**LES-02/03/04:** la policy dei link ispeziona ogni parametro, anche oltre i limiti di parsing PHP, e gli attributi href dei contenuti filtrati. Gli upload oltre limite o con storage non disponibile devono fallire senza sostituire la sorgente corrente. Nessuna capacità illimitata di transcodifica, storage o CDN è inclusa o attestata dai test automatici.

# Video HTML5 locali

Il caricamento/sostituzione dell'MP4 mantiene trascrizione, soglia per lezione, alternativa e locandina locale già configurate. La locandina è un'immagine privata dei materiali della stessa lezione, servita mediante il controller inline protetto; viene usata anche dal player HTML5 nativo.

Il provider `plg_jlmsvideo_html5` è incluso nel pacchetto base. Supporta MP4/H.264 a8bit yuv420p con una traccia video e, facoltativamente, una traccia audio AAC. Non effettua transcodifica. Altri container/codec, playlist, video remoti, generazione automatica di sottotitoli/trascrizioni e CDN/object storage restano fuori da questo incremento. Questa versione è di sviluppo, non una certificazione per la produzione.

## Configurazione

1. Installare il pacchetto completo; abilitare il plugin HTML5 nel gestore Joomla e attivare `playback_enabled`.
2. Lasciare vuoto `video_storage_root` per usare lo storage gestito cifrato in `media/com_jlms/private/videos`. In alternativa configurare una directory assoluta esterna alle radici pubbliche. Il cambio di percorso non sposta i file esistenti.
3. Il percorso `video_ffprobe_path` è facoltativo. Quando ffprobe è eseguibile e proc_open è disponibile, viene usato per la verifica avanzata dei nuovi file. In caso contrario il lettore PHP ricava la durata dai metadati MP4. Vedere [requisiti](https://github.com/jeckodevelopment/jd_learn/blob/main/docs/LOCAL_VIDEO_REQUIREMENTS_1.0.0.md) nel repository.
4. Configurare `video_max_mib` (1–250MiB), comunque ridotto dai limiti PHP `upload_max_filesize` e `post_max_size`, con margine per il multipart. Questo limite è distinto dai20MiB degli allegati. Se il corpo multipart supera `post_max_size`, la richiesta MP4 viene rifiutata con HTTP 413 e il messaggio del limite effettivo; la sorgente già salvata resta invariata.
5. Abilitare la consegna `php_bounded` nelle opzioni del componente. Il server trasmette il file con PHP a blocchi e supporta Apache/LiteSpeed senza location, moduli o regole web server aggiuntive. Il default resta `disabled`; nessun URL pubblico del file.

Le opzioni autorevoli di storage/consegna/upload sono quelle del componente. I campi storici del manifest plugin (`storage_profile_id`, `delivery_mode`, `video_upload_max_bytes`, `preload`, ecc.) non attivano profili alternativi nel flusso attuale; il player usa `preload=metadata`. La gestione di più profili è da completare. Il percorso di riproduzione HTML5 è stato verificato su Unix e hosting Joomla ordinario; per Windows è verificata la consegna protetta dei materiali, senza dedurre da quella prova il playback MP4. Vedi il [riscontro del 21 dicembre](https://github.com/jeckodevelopment/jd_learn/blob/main/docs/QA_EVIDENCE_2026-12-21_LES03_WINDOWS_UNIX_STORAGE.md).

## Upload e versioni

Creare una lezione video scegliendo HTML5, salvare la bozza e usare il form MP4 accanto alla lezione nel programma. Durata, asset e revisione vengono assegnati dal server; l'autore non può associare un ID asset arbitrario né impostare una durata manuale per il video locale. Sono necessari `core.manage`, `core.edit` e `jlms.materials.manage` per il corso. POST e token nativi Joomla, parent corso/versione/lezione e revisione aggregata sono verificati prima e dopo l'analisi/scansione.

Il server controlla nome, dimensione, MIME, struttura MP4 e metadati delle tracce. Il lettore interno supporta MP4 non frammentati con traccia AVC e audio MP4A facoltativo. La durata ammessa è 1 secondo–8 ore. Senza ffprobe i codec sono dedotti dalle descrizioni delle tracce. La compatibilità del decoder va verificata nel browser. Il file viene salvato con nome casuale immutabile e hash verificato. Non si eseguono analisi o scansioni mentre sono detenuti lock di authoring.

Una sostituzione in bozza crea un nuovo blob e asset e incrementa la revisione della sorgente, della lezione e della versione. Il vecchio blob non viene sovrascritto. Le modifiche al titolo/testo conservano metadati e sorgente server. Non sono implementati riuso di asset tra lezioni, upload riprendibili/multipart storage, rimozione fisica e cleanup dei blob orfani. Un conflitto dopo lo staging può lasciare un blob privato non referenziato.

La policy antivirus è condivisa con i materiali: `material_scan_required` e `material_clamd_socket`. Se obbligatoria e non disponibile, l'asset resta in quarantena; se infetto viene rifiutato. Senza scanner il risultato è esplicitamente `not_configured`, non `clean`. La pubblicazione richiede asset pronto, metadata coerenti e consegna disponibile. La ripetizione della scansione è permessa anche dopo pubblicazione: cambia solo lo stato di sicurezza dell'asset, senza riscrivere la sorgente, il programma congelato o lo storico didattico. Un asset non pronto blocca nuovi accessi/progressi.

## Consegna compatibile con hosting Joomla standard

La consegna usa l'endpoint Joomla autenticato e autorizzato. PHP legge lo storage e decifra i blocchi gestiti da 64 KiB durante la consegna; supporta GET/HEAD, Range singolo, ETag, Content-Range e cache privata. La sessione Joomla viene chiusa prima dell'invio del corpo. Questa modalità non richiede configurazioni specifiche del server e funziona con Apache o LiteSpeed secondo la normale esecuzione PHP del sito.

Le installazioni aggiornate che avevano salvato il valore legacy `x_accel` vengono servite tramite lo stesso flusso PHP protetto; salvando le opzioni, selezionare `php_bounded` per rendere persistente il valore corrente. Il pannello non presenta più impostazioni Nginx e non emette header `X-Accel-Redirect`.

La consegna raw chiude la sessione prima del corpo, svuota i buffer PHP rimovibili e non comprime la rappresentazione a cui si riferiscono Length e Range. La risposta privata non è trasformabile né condivisibile. Il worker PHP resta impegnato durante l’effettiva consegna; proxy e hosting possono aggiungere buffer. Il throughput va collaudato sull’ambiente reale, separatamente dalla CI.


Il trasferimento mantiene occupato un worker PHP per la durata della risposta. La memoria resta limitata dai blocchi; concorrenza e throughput dipendono dalle risorse e dai limiti PHP/hosting e non sono dichiarati senza benchmark sul profilo target. Il limite di upload continua a dipendere da `video_max_mib`, `upload_max_filesize` e `post_max_size`.

## Accesso, Range e progresso

Il descrittore viene richiesto all’apertura della lezione autorizzata e contiene soltanto un URL del controller same-origin. Non espone percorso fisico o storage key; la lezione pubblica e il GET iniziale dell'aula non contengono l'URL media. I video locali non contattano provider esterni e funzionano anche con `video_external_policy=blocked`; restano necessari login/entitlement Joomla e caricamento esplicito.

Endpoint: `GET/HEAD index.php?option=com_jlms&task=media.stream&format=raw&enrollment_id=...&lesson_id=...&source_revision=...`. L'identità deriva dalla sessione, non da ID utente o token URL. A ogni richiesta vengono verificati account, livelli/gruppi correnti, ownership, corso/versione/edizione, finestre, parent, plugin attivo, revisione, metadata/hash registrato, stato dell'asset e configurazione della consegna. Nessun credito viene attribuito dalla consegna del file.

La consegna `php_bounded` usa blocchi di memoria limitati, Range singolo (anche suffix/open-ended), HEAD, ETag, Content-Range e 416 per range invalidi/multipli. Header `video/mp4`, inline, nosniff, private/no-store. La sessione viene chiusa prima del corpo. Ogni byte passa dai controlli Joomla; il carico concorrente effettivo richiede un benchmark separato.

L'hash completo viene verificato allo staging e dalla scansione quando configurata. Ogni richiesta media controlla stato, formato del key, tipo file regolare e dimensione; non ricalcola l'hash dell'intero filmato per ogni Range. Il processo e lo storage devono impedire modifiche fuori dal flusso applicativo. Un controllo periodico di integrità e storage write-once sono attività successive. La revoca impedisce nuove richieste, ma non può ritirare dati già trasferiti o presenti nel buffer. Il media è accessibile a uno studente autorizzato e non è DRM; `controlsList=nodownload` è soltanto un'indicazione UI.

Il player normalizza eventi HTMLMediaElement nel protocollo video comune. Copertura unica, soglia90%, budget temporale server, replay, conflitti tra schede e contatori rimangono nel componente. Il completamento manuale non può completare una lezione video. Arresto/abbandono rimuovono src, listener e istanza; il salvataggio finale resta best effort.

## Collaudo e limiti

La pipeline usa MP4 generati localmente, ffprobe reale, login/upload/range HTTP, quarantena/disponibilità e streaming PHP protetto nel server fixture. I test JavaScript usano un doppio dell'elemento video: non provano decoder, controlli nativi e buffering nei browser reali. Test desktop/mobile, accessibilità completa, scanner antivirus reale, audit dipendenze, patch Joomla corrente e carico300/500studenti rimangono da eseguire. Non sono inclusi file di utenti o video reali nel repository.

Fonti primarie: [ffprobe](https://ffmpeg.org/ffprobe-all.html), [protocolli FFmpeg](https://ffmpeg.org/ffmpeg-protocols.html).

## ACC-01 — sottotitoli locali e verifica dell’accessibilità

Per una lezione video HTML5 l’autore può incollare una traccia WebVTT in testo semplice e indicarne la lingua. È ammessa una traccia locale, fino a 128 KiB e 2.000 cue; niente stili, markup, URL di file esterni o posizionamento arbitrario. Intestazione `WEBVTT`, riga vuota e intervalli `00:00:01.000 --> 00:00:03.000` separati da righe vuote; testo e tempi validati lato server, compresa la durata quando nota. Il contenuto resta nei parametri della versione della lezione. Dopo la sostituzione di un MP4, la traccia viene conservata ma non consegnata finché l’autore non la verifica e salva di nuovo. La checklist segnala l’assenza o l’invalidità, senza confondere trascrizione e sottotitoli né bloccare indiscriminatamente video privi di audio. Il descriptor autorizzato dell’aula o dell’anteprima contiene solo cue e lingua della lezione; il browser crea una TextTrack nativa mediante VTTCue, senza esporre un URL VTT pubblico. Il selettore esistente consente attivazione e disattivazione; i provider remoti continuano a gestire le proprie tracce. Le trascrizioni editoriali audio/video sono indipendenti. Nessuna generazione automatica, conformità WCAG certificata o garanzia di qualità dei contenuti caricati.

### Preview editoriale read-only

L’anteprima amministrativa può riprodurre una lezione HTML5 senza enrollment: il descrittore contiene un URL same-origin con corso/versione/lezione/revisione, e ogni richiesta media rivalida ACL di modifica corso e gestione materiali, relazione tra record, stato asset e hash. Questo percorso non apre sessioni di progresso né accredita completamenti. Non confondere la capability di preview con autorizzazione all’accesso aula.

## ACC-01 — sottotitoli locali e verifica dell’accessibilità

Per una lezione video HTML5 l’autore può incollare una traccia WebVTT in testo semplice e indicarne la lingua. È ammessa una traccia locale, fino a 128 KiB e 2.000 cue; niente stili, markup, URL di file esterni o posizionamento arbitrario. Intestazione `WEBVTT`, riga vuota e intervalli `00:00:01.000 --> 00:00:03.000` separati da righe vuote; testo e tempi validati lato server, compresa la durata quando nota. Il contenuto resta nei parametri della versione della lezione. Dopo la sostituzione di un MP4, la traccia viene conservata ma non consegnata finché l’autore non la verifica e salva di nuovo. La checklist segnala l’assenza o l’invalidità, senza confondere trascrizione e sottotitoli né bloccare indiscriminatamente video privi di audio. Il descriptor autorizzato dell’aula o dell’anteprima contiene solo cue e lingua della lezione; il browser crea una TextTrack nativa mediante VTTCue, senza esporre un URL VTT pubblico. Il selettore esistente consente attivazione e disattivazione; i provider remoti continuano a gestire le proprie tracce. Le trascrizioni editoriali audio/video sono indipendenti. Nessuna generazione automatica, conformità WCAG certificata o garanzia di qualità dei contenuti caricati.
