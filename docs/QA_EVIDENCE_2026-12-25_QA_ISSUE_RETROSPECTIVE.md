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
