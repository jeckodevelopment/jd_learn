# PERF-05 — accettazione cumulativa: cadenza video e salvataggi quiz

25/12/2026, 18:36–19:15 CET. Tst Joomla 6.2.2, PHP 8.5.14, MariaDB 11.4.13; ultima build installata e verificata nativamente .87 ([artefatto ufficiale](https://github.com/jeckodevelopment/jd_learn/actions/runs/51687805385/artifacts/17810093071), SHA-256 `39f78819f8b59467b2a8e6e19e5236c0611af703c72479cb6c2904fcebd12d00`). Misure del titolare come QA Player in Safari macOS, poi iPhone fisico; non sono richieste simulate da CI.

## Preparazione
- Nuovo corso QA #12, versione #18 (V1 pubblicata), modulo #21, lezione Stream #36, video sintetico originale di 120 s H.264/AAC silenzioso, cronometro a schermo. Rilevamento nativo della durata: 120 s; soglia 100%, accesso Registered e notifiche del corso disattivate. Nessun contenuto reale, nessuna modifica alle iscrizioni/storici dei corsi precedenti.
- YouTube e Vimeo: corso QA #10, sorgenti già utilizzate e autorizzate dal titolare. Nessun ID privato del provider, URL firmati o credenziali riportati.
- Backend JD Learn Options → Video playback: valore originale 20 s letto, variazioni 30 e 15 s salvate e rilette; al termine valore 20 s ripristinato e verificato alle 19:03 CET, policy di consenso invariata.

## Cadenza misurata: 12 combinazioni provider × parametro
La console Safari ha contato solo Resource Timing per richieste `video.save` (startTime), senza inviare/modificare richieste e senza conservare payload o token. Sono riportati gli intervalli periodici durante riproduzione, non i salvataggi straordinari di avvio, seek, pausa, fine, navigazione oppure i tempi trascorsi tra prove. Le finestre 15–17 / 18–22 / 28–30 s descrivono la pianificazione; scarti osservati di pochi centesimi/decimi (scheduling browser) non sono un vincolo di rete.

| Provider | 15 s | 20 s | 30 s |
| --- | --- | --- | --- |
| HTML5 MP4 locale (Joomla nativa .87/Chromium) | 16,356; 15,789 | 20,624; 22,087 | 29,035 |
| Cloudflare Stream | 16,55; 15,82; 16,02 | 18,56; 18,55; 20,42; 21,63 | 29,63; 30,17; 28,43; 29,72 |
| YouTube | 15,63; 15,65; 16,04; 15,28 | 19,41 | 28,94 |
| Vimeo | 17,09 | 20,92; 21,67 | 30,01; 29,00 |

HTML5: valori dal [verbale nativo](QA_EVIDENCE_2026-12-25_ACC01_PERF05_NATIVE.md); nove misure esterne dal titolare su tst, con prove brevi o pagina non ricaricata ripetute con misura sufficiente. Una prova Stream nominale 30 s aveva inizialmente intervalli 18,46/16,67/1,59 e non era conclusiva; successiva misura 30 s sopra. YouTube in una prova manteneva configurazione precedente a 15 s e Resource Timing cumulativo, ricollaudo dopo refresh completo positivo. Vimeo 20 s iniziale (14,75/1) non sufficiente; misura successiva positiva. I salvataggi aggiuntivi osservati di circa 1–2 s e gli invii a pausa/fine non sono scambiati per cadenza periodica. Non si presume HTTP 200 per ogni singolo Resource Timing esterno né si attribuiscono eventi non osservati.

## Browser mobile fisico e recupero
- 19:13:08: il titolare mette in pausa Stream su iPhone a 52,880 s e ricarica; riparte da zero. 19:13:49 conferma che la lezione era già Completed: è il comportamento di replay previsto, non una perdita di progresso.
- 19:14:51: su iPhone, lezione YouTube non completata, stop a 1:34 e ripresa esatta a 1:34 dopo ricarica. Conferma del titolare in seguito all'istruzione di collaudo; non è una misura Resource Timing del mobile.
- Cumulativo con [VID-03](QA_EVIDENCE_2026-12-24_VID03_HTML5_TRACKING_FULL.md), [PRO-06](QA_EVIDENCE_2026-12-24_PRO06_PHYSICAL_DEVICES.md), [PBASE-04](QA_EVIDENCE_2026-12-25_PBASE04_FINAL_PROVIDERS.md): pause, fine, cambi lezione, ripresa, navigazione/seek e rete reale; nessun accredito per salto diretto o ripetizione già vista. I casi di retry byte-identico sono misurati sul player comune HTML5 e sul quiz in Joomla .87 nativa, non inferiti dai soli riscontri Safari.

## Criteri e chiusura
- `video_throttle`: 12/12 combinazioni cadenza/player, salvataggi aggiuntivi distinti, ciclo di vita reale e ripresa mobile confermati; contratto condiviso su batch e retry. Almeno un invio aggiuntivo limitato dopo pausa/fine.
- `timing_matrix`: cumulativo [HTML5 reale](QA_EVIDENCE_2026-12-25_ACC01_PERF05_NATIVE.md) con retry stesso corpo a 2,580 s e HTTP 200; [quiz reale](QA_EVIDENCE_2026-12-25_PERF05_QUIZ_AND_TST.md) con tre risposte raggruppate, auto-save 20,327 s, retry identico e HTTP 200, nessun invio senza modifiche, ripristino rete, storico, revoca e scadenza verificati. La precedente [campagna conclusiva](QA_EVIDENCE_2026-12-25_PERFORMANCE_FINAL.md) documenta la distribuzione del carico; nessuna nuova campagna di carico.

AC-37/52: **PERF-05 accettato integralmente nel perimetro del prodotto** (2/2 criteri). Restano indipendenti i gate di capacità del deployment, saturazione ulteriore, assessment indipendente e decisione di rilascio; nessuna modifica runtime, CI, baseline o pubblicazione stabile. Totale atteso: **227/234 (97,01%)**, 5 parziali, 2 non eseguiti, 0 falliti, 232/234 (99,15%) con evidenza registrata.
