# STU-05 — preferenze browser e anteprima HTML5

Joomla 6.2.1 / PHP 8.4.28 / MariaDB 11.8.9, Chromium 156 e viewport/UA Pixel 7 emulati, due lezioni sintetiche in un clone isolato. Pacchetto di riferimento 0.74.76-dev, commit 248393e, SHA-256 `d0eefe9cfc9c26b0e74e50cedceead3dc2e9323d6f30734c30738d56d67ea9be`, riprodotto byte-identico alla CI. MP4 H.264 di 65 secondi caricato nell'editor e pubblicato; prima lezione con WebVTT EN, seconda senza traccia.

## Baseline: differenza tra profili verificata, anteprima in errore

- Stesso discente, profilo desktop: default 1× e sottotitoli spenti, poi 1,5× e EN. Un secondo processo Chromium con profilo distinto e viewport mobile parte da 1× e sottotitoli spenti: impostare 0,75× lì non modifica il primo. Il primo profilo conserva 1,5× e EN dopo ricarica.
- Terzo processo Chromium con --disable-local-storage. Il browser rifiuta effettivamente una scrittura di prova. Il video si decodifica e avanza; in sessione 1,5× e EN funzionano, dopo ricarica tornano i default. Nessun errore totale del player.
- Aprendo l'anteprima editoriale con un login amministrativo legittimo il POST descrittore risponde 200, ma il browser riceve 500 dalla consegna HTML5 frontend e mostra «Video provider unavailable». Riproducibile con Shared Sessions disattivata e attivata nei due test isolati. Questo non prova un guasto lato Joomla/hosting esterno e non giustifica abilitare Shared Sessions. La separazione di route frontend/backend è osservata; l'errore esatto a valle della route non è stato isolato mediante modifica di runtime.

## Correzione difensiva verificata in laboratorio

Il candidato di laboratorio senza bump (SHA-256 `197771604abe2b3e26c5d1d59f60b8cb3ba4a88561aa0429f37c122a0212670f`) instrada l'anteprima nella stessa sessione amministrativa e riusa l'autorizzazione corrente di LocalVideoService; l'URL discente è immutato. Con Shared Sessions disattivata, il browser riceve 206 con cache privata/no-store/no-transform e riproduce ≥1,2 s. Non parte alcuna scrittura video.save; prima e dopo sono uguali le righe di progresso delle due lezioni. Il normale utente discente che apre l'interfaccia amministrativa vede la schermata di login del backend e nessun player.

Lato discente, il flusso ordinario continua a usare il controller frontend e risponde 206. Entrando nella lezione priva di tracce il selettore è nascosto e rimane 1,5×; tornando alla prima ricompare EN. Le prove locale/locale e di storage negato passano ancora.

**Stato:** riscontro HTML5 e difetto funzionale più fix candidato. Non è accettazione integrale STU-05, VID-01/02/03 o PVD-03. Mancano copertura integrale YouTube, Vimeo e Stream sulla build pubblicata con le capacità effettivamente esposte, oltre ai relativi casi di consenso. Nessuna modifica lato hosted, nessun accesso a siti di produzione.

## Ricollaudo del pacchetto congiunto 0.74.78-dev

Il pacchetto candidato prodotto dalla build congiunta, SHA-256 `e45f44c67fb692570b86b0e6be9d856001c4e57e52ca0dc23d11319b73c99467`, è stato installato in un altro clone Joomla e ricollaudato integralmente per i casi HTML5 sopra descritti. Doppio upload dal programma nativo, anteprima amministrativa 206 e decodifica effettiva oltre 1,3 s con zero mutazioni o chiamate di salvataggio, login amministrativo normale (senza player) per discente che apre l'interfaccia, sette risposte 206 lato discente su due lezioni, sottotitoli presenti/assenti e selettore coerente, velocità e preferenze indipendenti tra i profili, riproduzione effettiva con Local Storage disabilitato. La prova non estende le conclusioni ai provider esterni né chiude STU-05.
