# Riesame issue aperte emerse dai collaudi — 25 dicembre 2026

## Riscontro nativo #1763 (AUT-03)

- Joomla 6.2.2, tst, pacchetto ufficiale `0.74.86-dev` da #2276, 13/13 estensioni verificate.
- Nuovo corso QA #11, versione #17 V1, modulo #20 e lezioni #32/#33, titolo e descrizione completa, due testi non vuoti, facoltativi, senza prerequisiti o quiz. Accesso promozionale e contenuto limitato ai Super Users, iscrizione esplicita, nessuna comunicazione.
- Teaching rules: Consultation only salvato e riletto. La lista mostra entrambe `Text · Optional`, `1 module · 2 lessons` e il preflight `No basic structure blockers were detected.`.
- Eseguito Approve and publish: `Status: Published`, `Version 1 · Published` e due lezioni facoltative; ripristinato subito `Status: Unpublished`, nessuna iscrizione. Il difetto originario non è riprodotto nella build corrente; causa originale non dimostrata. #1763 chiusa dopo il ricollaudo, oltre ai riscontri precedenti #1844/#1845/#1879. AUT-03 rimane già accettato.

## Correzioni candidate .87, da ricollaudare

- #2277: diagnostica configurativa locale Cloudflare Stream con segnalazione separata per verifiche remote e nessuna lettura di segreto o invocazione di provider; prove regressione in test esistenti.
- #1928: applicazione della visibilità corrente dei campi nativi anche alle lezioni pubblicate senza alterazione dei valori nello snapshot o del progresso; prove regressione in test esistenti. Nessuna evidenza riservata o dato personale riportati.

## #1575: gate operativo residuo, non difetto software dimostrato

Verifica feed di staging HTTPS e changelog prima dell'upgrade nativo su tst, con 13/13 estensioni e dati preservati: #2255; checksum errato rifiutato, retry corretto e ripristino coordinato su clone isolato #2258. Non equivalgono a ripristino sulla topologia hosting target; questa prova rimane aperta insieme al gate di rilascio, senza modificare feed pubblico.

Nessuna nuova accettazione integrale attribuita a questo riesame.

## #2182: primo salvataggio HTML5

**#2182 — primo salvataggio HTML5:** ricollaudo nativo .86 su clone isolato (due iscrizioni nuove, `Enroll and start` → `lesson_id=0`, 6/6 HTTP 200, entrambi 100%, ripresa da 16,005 s sullo stesso URL); non riproducibile, issue chiusa senza correzione causale non dimostrata. [Verbale](QA_EVIDENCE_2026-12-25_2182_FIRST_SAVE.md). Nessuna nuova accettazione.

## Ricollaudo reale .87 su clone e stato dei bug

Due installazioni isolate Joomla 6.2.1 / PHP 8.4.28 / MariaDB 11.8.9, Chromium, dati sintetici e mail disattivate. Pacchetto **locale** da `99bf729eda83c65729b64cea1946f72f22677aa1` costruito con `tools/build.py`, `tools/check.py` passato, SHA-256 `39f78819f8b59467b2a8e6e19e5236c0611af703c72479cb6c2904fcebd12d00`, versione manifest .87, 12 costituenti e integrità ZIP; installatore nativo Joomla. Le modifiche successive della PR riguardano il setup della regressione CI e la documentazione, non il codice runtime collaudato. Non è ancora l'artefatto CI ufficiale.

- **#2277:** sette stati nativi amministrativi superati: disabilitato, credenziale assente, salvataggio/rimozione sintetici da form nativo, riferimento configurato, host non valido, playback disattivato. Configured verde nei due casi locali completi; Not checked remotely sempre distinto. Nessun segreto mostrato o connessione al provider. [Verbale di prova](QA_EVIDENCE_2026-12-25_2277_STREAM_DIAGNOSTICS.md).
- **#1928:** anomalia riprodotta sul pacchetto ufficiale .86 e ricollaudata con upgrade Joomla nativo .87, stessa assegnazione storica; ulteriore ripetizione su nuova pubblicazione .87. Prove reali lato discente su 20 transizioni tra restrizione e ripristino dei metadati di visibilità dei campi/gruppi; tutti gli esiti attesi. Valori storici, snapshot, stato dell'iscrizione e progresso al 50% invariati; nessuna esposizione del valore quando nascosto. Soli dati sintetici; il dettaglio riservato resta al manutentore. Non è una convalida universale di plugin terzi.

Nessuna variazione al conteggio delle accettazioni; nessuna modifica a tst o produzione durante questi due ricollaudi. Il primo CI nativo evidenziava una differenza del setup in CLI (identity della sessione Joomla non impostata per il modello Field); il fixture viene corretto associando e ripristinando temporaneamente il medesimo operatore CI, senza cambiare ACL o prodotto.
