# Collaudi Joomla 1.0.0: reflow, registro, materiali, ricerca e template

19 dicembre 2026. Solo clone di prova, con account e dati sintetici. Candidata preparata localmente dal [commit 553d02783be78bf9f222384cdddabb910e321bf8](https://github.com/jeckodevelopment/jd_learn/commit/553d02783be78bf9f222384cdddabb910e321bf8), ZIP SHA-256 `d382b4d38dc2b24a9a58a74e540f4978ddef1f3f1fb41e9373aad05c492f04bf`. Nessun rilascio, modifica software, invio email o promozione.

## REFLOW-LOCALE-ALT
Reflow stretto, tastiera, locale e testo alternativo. Wrapper Joomla 320×680 in Chromium desktop: viewport 305 px senza overflow per catalogo, area personale, aula e docente; aula desktop 1363/1363. In stretto il programma parte chiuso; Enter apre e Space chiude, aria-expanded coerente (main 273/273). Riprendi da My courses con Enter riapre V2. Preferenza IT mostra I miei corsi, I miei attestati, Riprendi e Avanzamento del corso; ripristinata EN. Docente: H1 e biografia, nessuna azione edit per non proprietario. Copertina sintetica effettivamente caricata: alt informativo a 271 px; alt vuoto con decorativa Yes e descrizione vuota. Ripristinata nessuna immagine e decorativa No; Wrapper non pubblicato. Non dispositivo mobile reale, lettore di schermo o schermate pubblicabili per DOC-03.

## NATIVE-STRUCTURE-LOGS
Struttura Joomla e registro nativo. Joomla 6.2.2, PHP 8.5.14, MariaDB 11.4.12. System → Database: JD Learn No Problems e strutture aggiornate. Compat6 preesistente disattivata, non modificata. User Actions Log filtrato JD Learn: riconoscibili pubblicazioni delegate V1/V2, V3 distinta eseguita dall’admin, due cambi maggiorazione quiz con autore e valori prima/dopo, due decisioni di iscrizione. Sola lettura, nessun export o matrice generale di compatibilità/audit.

## PROTECTED-TXT-AUDIO
Materiale TXT e audio privati disponibili al discente. V1 con TXT Ready privato 51 byte e MP3 Ready 24.676 byte, consegna PHP temporaneamente attiva. Discente iscritto scarica TXT identico all’originale e lo completa al 50%. Riproduzione di tutti i 4 s dell’audio senza completamento automatico. Pausa da tastiera a 1,3807 s; dopo reload è ancora in pausa a 1,38 s e pronto. Il player espone intervallo seekable, ma non è stata osservata risposta HTTP 206. Solo Mark audio porta al 100%. Altro Registered non iscritto vede CTA, non nomi dei file o player. Consegna PHP ripristinata No e record ancora Ready; nessuna prova ClamAV.

## AUDIO-FILE-PICKER
Filtro del selettore file Audio da correggere. [#2123](https://github.com/jeckodevelopment/jd_learn/issues/2123): il selettore nativo input#jform_upload non indica MP3/OGG nell’attributo accept anche in Audio; lo stesso MP3 è accettato dalla policy effettiva tramite il normale uploader. Nessuna correzione.

## FINDER-EDITION-VISIBILITY
Finder dopo salvataggio e riscontro visitatore. Con plugin JD Learn Finder attivo, corso con promozione Public ma didattica Registered assente nell’indice e nella ricerca ospite. Sul corso sintetico di sola consultazione #3, salvare solo didattica Public crea voce nativa canonica e la ricerca ospite trova il link. Ripristinare Registered rimuove il risultato pur conservando le schede promozionali e le due iscrizioni storiche. Altro corso con contenuti protetti non trovato. Voce di ricerca temporanea non pubblicata. Indexer globale fermo su Starting Indexer: non attestata reindicizzazione completa o proxy/CDN.

## INDEPENDENT-TEMPLATE
Template nativo indipendente senza override JD Learn. Fixture già esistente installata senza script/override di com_jlms e assegnata solo alla voce Catalog. Marker indipendente in catalogo, corso, docente, dashboard, aula e quiz. Nelle cinque viste di dettaglio desktop scrollWidth e clientWidth coincidono (1348 o 1363 secondo la vista); due fogli JD Learn locali, nessun iframe nelle pagine non multimediali campionate. Aula nel wrapper 320 px: 305/305, programma chiuso di default, Enter lo apre e il titolo V2 resta. Ripristinati template Use Default e Wrapper non pubblicato; fixture inutilizzata lasciata nel clone. Non dispositivo reale, tecnologia assistiva o tutte le viste.
