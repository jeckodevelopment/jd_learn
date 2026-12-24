# VID-03 — Tracking comune: accettazione cumulativa su Joomla reale

24 dicembre 2026. Joomla 6.2.2, tst ospitato, candidata ufficiale 0.74.85-dev, PR #2266, merge `c357e63bd562767235c9d4766a0fa73fe15e10df`, [artefatto](https://github.com/jeckodevelopment/jd_learn/actions/runs/51631404084/artifacts/17786009837), ZIP SHA-256 `ff3c8c209a989c754cfe624a42df2b2e0e05f4a7c18da780d9839cc7318ab7e9`. Discente sintetico QA Player, corso #6 «QA HTML5 Storage 20 December», lezione obbligatoria MP4 locale protetto #7, soglia 90% indicata nella scheda pubblica. Il titolare ha eseguito le prove fisiche Safari/macOS nell'account discente e riferito gli esiti in chat; non sono attribuite a CI o a una simulazione.

| Prova | Riscontro reale 24/12 CET |
|---|---|
| Chiusura improvvisa della scheda durante la riproduzione | Alle 20:03:19 il titolare riferisce chiusura a 19 s e ripresa a 12 s. Non si presume che la posizione ultima sia sempre trasmessa alla chiusura; il recupero è da posizione confermata (nessun log interno del batch acquisito in questa prova). |
| Pausa ordinaria, attesa e refresh | Alle 20:04:07 pausa a 21 s e ripresa a 21 s. |
| Seek diretto a fine | Alle 20:05:41 il titolare conferma spostamento del cursore a fine senza Completed. |
| Visione effettiva residua | Il titolare conferma ripresa da 21 s, visione fino a fine e Completed. |
| Controllo ospite | Nel browser dell'assistente la scheda pubblica Stream #7 espone solo il programma e login: zero iframe/player, link lezione o elementi con origini esterne nel DOM. Non è una scansione completa rete/cookie. |

## Evidenza per i quattro criteri

- **watched_intervals**: sequenza di seek e visione reale MP4 .85; [ricollaudo Stream Safari .85](QA_EVIDENCE_2026-12-24_STREAM_RESUME.md) e [prove Vimeo reali](QA_EVIDENCE_2026-12-19_SUZ_LOCAL_ESSENTIAL_VIMEO.md), stato backend 100% dopo conclusione e 0% prima. [Vimeo seek finale](QA_EVIDENCE_0.74.69_2026-12-18_NATIVE_AUDIO_VERSION_REPLACEMENT.md), nessun accredito a 0 e completamento dopo visione lineare; registro QA-07469-BQN-VIMEO-SEEK-NO-CREDIT: 50% frontend/backend persistente. Le prove storiche su HTML5 sintetico e integrazione restano supplementari.
- **resume**: MP4 reale .85 chiusura improvvisa e pausa, Stream .85 ripresa a 10/15 s; [STU-03 cross-device e interruzione rete](QA_EVIDENCE_2026-12-20_STU03_CROSS_DEVICE_RETRY.md) su video Vimeo reale .69, ripresa da 20 s e dopo retry confermato 1:28. Non si promette il salvataggio di ogni ultimo evento durante la chiusura e non si deducono scritture DB o tempi dei singoli batch dal solo comportamento utente.
- **no_end_only**: su MP4 reale .85 l'arrivo a fine per seek non completa, la successiva visione residua completa. Vimeo reale .69: stesso risultato del seek da 0 e successiva visione lineare. La logica di sola fine non sostituisce la soglia server.
- **browser_matrix**: [prove fisiche del 20 dicembre](QA_EVIDENCE_2026-12-20_STU03_CROSS_DEVICE_RETRY.md) su Safari/macOS, iPhone Safari e Android Chrome, video reale Vimeo (~162 s). Dopo riconnessione su Mac con la scheda in primo piano, entrambi i dispositivi mobili ripartono a 1:28; caso negativo distinto 0:20. Aggiunti player reali MP4 e Stream su Safari Mac .85 e riproduzione Stream su iPhone .85 [verbale frontend](QA_EVIDENCE_2026-12-24_FRONTEND_REAL_DEVICES.md). Nessuna emulazione dichiarata come dispositivo reale.

**Esito:** i quattro criteri normativi VID-03, tracking comune (AC-27/44/91 nel perimetro del requisito), sono verificati cumulativamente. Il risultato non certifica la matrice incrociata di tutti i provider/browser o il playback YouTube (stallo anche esterno al componente già rilevato; distinto PVD-03, VID-01/02 e PBASE-04). QoS, frequenza salvataggi, privacy, velocità/lingua e token restano perimetri separati. La verifica automatica e l'audit implementativo non vengono alterati. Nessun test di CI o runtime modificato, nessun rilascio.
