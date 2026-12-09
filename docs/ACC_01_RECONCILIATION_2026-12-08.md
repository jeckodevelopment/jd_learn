# ACC-01 — riconciliazione implementativa

Candidata PR #1332, versione 0.73.24-dev. Obiettivo progettuale WCAG 2.2 AA: la chiusura del software non è certificazione di conformità, né accettazione manuale del sito o dei contenuti degli autori.

| Criterio | Evidenza implementativa |
| --- | --- |
| accessible_css | Stili essenziali di focus, media fluidi, reflow, token e compatibilità override. Gate Chromium Visual-09 sulle 17 viste e variante docente. |
| wcag_keyboard | DOM realmente renderizzato (ID, riferimenti, etichette), native form e disclosure; focus visibile, apertura con Enter, ritorno Shift+Tab e focus del programma dell'aula ripristinato dopo collasso responsive. Stati/testi e annunci non dipendono solo dal colore. |
| wcag_visual | Fixture Chromium per 320/768/1280 CSS px, temi e asset essenziali; prove di contrasto delle azioni primarie, reflow con testi lunghi e due template installati. La verifica manuale di contrasto, zoom, contenuti e override resta necessaria. |
| captions | Trascrizioni editoriali audio/video indipendenti e caption dei provider remoti; aggiunta di una traccia WebVTT locale validata, associata alla versione, non consegnata dopo sostituzione finché non riesaminata. Native TextTrack/VTTCue, controllo lingua/attivazione esistente, nessun URL pubblico. |

## Prove automatiche

- tests/frontend-visual-browser.mjs: nomi dei campi, disclosure via tastiera e Shift+Tab, focus, contrasto e reflow.
- tests/curriculum-browser.mjs: ritorno focus quando il programma viene chiuso al breakpoint e cue native Chromium con testo letterale.
- tests/frontend-dom-runtime.py e tests/joo02-template-http.py: DOM reale, etichette e riferimenti risolti, template Joomla e rendering responsive.
- tests/run.php: parse WebVTT positivo/negativo, limiti, durata, isolamento provider e sostituzione.
- tests/html5-fixture.php e tests/html5-http.py: persistenza, form, sostituzione, anteprima e playback autorizzati, nessuna divulgazione prima della richiesta o agli utenti non autorizzati.
- tests/video-player.mjs: caption e lingua nei quattro adapter secondo le loro capacità, preferenza locale e selezione.

## Collaudo manuale Joomla — non eseguito

AC-16 e AC-90, FE12-04/05, template Cassiopeia e un secondo template con override, IT/EN. Provare tastiera e lettori di schermo (ordine focus, landmark, errori e annunci), zoom 200%, reflow a 320 CSS px, contrasto, target e dispositivi reali. Con un autore, impostare immagini informative/decorative, trascrizioni audio/video e una traccia WebVTT temporizzata; verificare lingua e tempi in anteprima e aula con uno studente autorizzato. Sostituire il file, verificare che la traccia non venga consegnata prima di una nuova revisione, quindi risalvare; tentare accesso con altro account e dopo revoca. Verificare anche la disponibilità e qualità dei sottotitoli presso YouTube, Vimeo e Cloudflare Stream, nonché l'accessibilità dei PDF e dei media forniti dagli autori. Nessuna generazione automatica né garanzia di accessibilità del contenuto editoriale. Registrare risultati e difetti nel testbook, senza alterare la percentuale implementativa per i soli collaudi pendenti.
