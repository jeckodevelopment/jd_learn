**26/12, 16:44 CET — Politica di validazione interna per la 1.0.0 approvata dal titolare:** [decisione e checklist](acceptance/RELEASE_INTERNAL_VALIDATION_POLICY_1.0.0_2026-12-26.md). Raccordo DOC-08 interno con evidenze documentali, SEC-P5 distinto per modalità di assessment; restano i controlli reali, i finding di deployment, il riesame della candidata finale, i gate protetti e il GO esplicito. Nessuna attestazione di indipendenza o pubblicazione. 234/234 requisiti di prodotto invariati.

**26/12, 15:56 CET — REL-01: accettazione funzionale cumulativa della candidata 1.0.0 approvata dal titolare:** ZIP e runtime verificati, 13/13 estensioni su tst, A storico al 100%, B completato senza attestato (riscontro del titolare e Joomla), dossier 233/233 verbali e scenari raccordati, CI full della candidata e CSV positivi. [Verbale e limiti](acceptance/REL01_CUMULATIVE_ACCEPTANCE_2026-12-26.md). **234/234 requisiti accettati nel perimetro prodotto (100%), 0 parziali, 0 falliti, 0 non eseguiti.** Nessun ricollaudo integrale delle combinazioni né GO: gate di pubblicazione e verifiche operative separati, #2296 e #1575 aperte.

**26/12, 15:19 CET — DOC-03 e DOC-08 accettati nel perimetro documentale interno approvato:** revisione IT/EN e correzioni #2300, 27/27 riscontri funzionali integrali pregressi, S1/S2 con il titolare, 58 collegamenti contestuali e quattro catture rappresentative reali. Nessun walkthrough indipendente o ripetizione esaustiva delle combinazioni. [Verbale e limiti](acceptance/DOC03_DOC08_INTERNAL_ACCEPTANCE_2026-12-26.md). **233/234 integrali (99,57%)**, un parziale REL-01, 0 non eseguiti. Gate di pubblicazione invariati.

**25/12, 23:49 CET — SEC-P5: assessment tecnico interno automatizzato approvato.** CI #2298 6/6 e CSV verdi; controllo offline dei due package 642 file corrispondenti, 628 identici e 14 differenze nei soli campi versione. Assessment indipendente non svolto; finding e gate di pubblicazione invariati, nessun GO o certificazione. [Riesame e limiti](QA_EVIDENCE_2026-12-25_SECP5_AUTOMATED_INTERNAL_ASSESSMENT.md). 231/234 integrali (98,72%), 3 parziali, 0 non eseguiti.

**25/12, 23:33 CET — PERF-01/10 accettati nel perimetro prodotto approvato:** profilo 300/500 e rapporti misurati, run #14 positivo e #16 completato con due p95 fuori soglia a 500 (discrepanza #2296 aperta); misure mancanti, saturazione e dimensionamento hosting restano verifiche operative non attestate. Nessuna alterazione dei budget, dei verbali storici o di REL-01. [Decisione e riconciliazione](QA_EVIDENCE_2026-12-25_PERF_SOFTWARE_INFRASTRUCTURE_ACCEPTANCE.md). 230/234 integrali (98,29%), 4 parziali, 0 non eseguiti.

**25/12 — SECDEV-07 / SEC-P5:** riesame cumulativo [AC-116](QA_EVIDENCE_2026-12-25_SECDEV07_AC116_REVIEW.md), 5/5 processo prodotto, controlli effettivi .87 e candidata 1.0.0; SEC-P5 parziale, assessment indipendente e decisione finale non eseguiti. **228/234** integrali (97,44%), 6 parziali, 0 non eseguiti, 100% copertura. Nessun GO, gate esterni invariati.

**25/12 — PERF-05 integrale:** quattro provider a 15/20/30 s, 12/12 combinazioni cumulative; misure Safari/tst su Stream, YouTube e Vimeo, MP4 e quiz nativi .87, ripresa esatta su iPhone a 1:34. Cadenza originale 20 s ripristinata. [Verbale](QA_EVIDENCE_2026-12-25_PERF05_FINAL_CADENCE.md). **227/234** integrali (97,01%), 5 parziali, 2 non eseguiti. Nessun nuovo carico; gate operativi e GO distinti.

**25/12 — PBASE-04 integrale:** sette scenari residui superati con Safari/tst del titolare e prova nativa Joomla .87 (12 sessioni Stream, 24 batch, 0 chiamate API durante progresso, cumulativo campagna già svolta). YouTube seek/ripetizione, riconnessione, template/branding, Vimeo dominio e sottotitoli/tastiera sul child, Stream origine/download. Template originale ripristinato. [Verbale](QA_EVIDENCE_2026-12-25_PBASE04_FINAL_PROVIDERS.md). Matrice 40/40, **226/234** integrali (96,58%), 6 parziali, 2 non eseguiti. PERF-05, capacità hosting/gate indipendenti separati; nessuna nuova campagna.

**25/12 — CFG-06 / AC-93:** nuova verifica schema fisico candidata 1.0.0 installata su Joomla: 48/48 tabelle, 530/530 colonne, 116/116 indici dichiarati (154 effettivi), 13/13 estensioni. Riconciliazione cumulativa dei sette ambiti tecnici del prodotto, con precedenti prove native su mockup, ACL, guide, template, sicurezza/privacy, provider, accessibilità e prestazioni. Gate ulteriori di ambiente, assessment e rilascio indipendenti. [Verbale](QA_EVIDENCE_2026-12-25_CFG06_CANDIDATE_SCHEMA.md). 225/234 integrali (96,15%), 7 parziali, 2 non eseguiti.

**25/12 — Consegna della candidata e hardening:** dry run 1.0.0 senza pubblicazione, checksum e 38/38 digest guide validi, upgrade nativo .87→1.0.0 con 13/13 estensioni, 8/8 registri invariati, manuali IT/EN identici. PERF-07, SEC-P2 e REL-03 accettati nel perimetro del prodotto sulle prove native cumulative; capacità e sicurezza del deployment, consegna pubblica, gate indipendenti e GO separati. [Verbale](QA_EVIDENCE_2026-12-25_CANDIDATE_DELIVERY_HARDENING.md). 224/234 integrali (95,73%), 7 parziali, 3 non eseguiti.

**25/12 — Campagna conclusiva:** 300 discenti attivi per 60 minuti e 500 per 10 minuti; 241.005 richieste valide nei due plateau, 0 errori e timeout; tutti i budget p95 superati. Accettati PERF-03, PERF-04, JOO-05, REL-02 cumulativi; PERF-01/10 parziali per misure mancanti. Nessuna garanzia di capacità del singolo hosting. [Verbale](QA_EVIDENCE_2026-12-25_PERFORMANCE_FINAL.md). 221/234 integrali (94,44%), 9 parziali, 4 non eseguiti.

**25/12 — accettazione prodotto e infrastruttura:** su decisione del titolare, CORE-22, LES-04 e SEC-P3 sono accettati nel perimetro software con evidenze native cumulative; restore/quote/patch del singolo hosting e policy del titolare restano verifiche operative non attestate. Nessun criterio funzionale mancante viene dato per superato, nessun via libera alla stabile. [Verbale](QA_EVIDENCE_2026-12-25_SOFTWARE_INFRASTRUCTURE_BOUNDARY.md). 217/234 integrali (92,74%), 8 parziali, 9 non eseguiti.

**PBASE-04, CSP/referrer e CMP reali .87 su tst:** frame-src self blocca, timeout controllato e iframe rimosso; referrer A/B effettivo e playback; due cicli reali Klaro 1→0 iframe, cambio lezione senza riapertura. Policy ripristinate, fixture QA disinstallata. [Verbale](QA_EVIDENCE_2026-12-25_TST_VIMEO_CSP_REFERRER_CMP.md), matrice 33/40 superati (incluso riallineamento errori Stream), 6 parziali, 1 da eseguire. Nessun requisito integrale incrementato; nessun runtime/CI modificato.

**PBASE-04 / PERF-07:** 16 richieste Range concorrenti reali .87 byte-esatte (29,31 MiB/s, zero errori), aula stessa sessione 119,8ms durante stream aperto; log Vimeo marker sintetico assente, cumulativo con sorgente reale tst. [Verbale](QA_EVIDENCE_2026-12-25_PBASE04_PARALLEL_HTML5_VIMEO_LOGS.md); matrice 29/40 superati, 9 parziali, 2 da eseguire. PERF-07 parziale, non certifica hosting di riferimento. 214/234 integrali; 225/234 con risultato, nessuna modifica runtime/CI.

**PBASE-04, ricollaudo HTML5/Vimeo:** cinque ulteriori scenari superati, .87 nativa e tst. Codec non supportato 422, ID malformati/estranei negati, consegna disabilitata e recupero; versione storica preservata dopo sostituzione. Vimeo hash corretto riproduce e hash errato fallisce senza iframe/fallback. [Verbale](QA_EVIDENCE_2026-12-25_PBASE04_HTML5_VIMEO.md), matrice 27/40 superati, 10 parziali, 3 da eseguire; PBASE-04 resta parziale. 214/234 integrali; nessuna modifica runtime/CI.

**PBASE-04 / PERF-05:** .87 nativa, upgrade/rimozione/reinstallazione con dati preservati, ripresa HTML5 e Range reali; normalizzazione YouTube 4/4 su tst. [Matrice provider](specifications/Matrice_collaudo_plugin_video_1.0.csv): 22/40 superati, 15 parziali, 3 da eseguire. [Verbale PBASE](QA_EVIDENCE_2026-12-25_PBASE04_NATIVE_LIFECYCLE.md). Quiz multi-domanda aggregato con retry identico, revoca/scadenza e storico positivi ([verbale PERF](QA_EVIDENCE_2026-12-25_PERF05_QUIZ_AND_TST.md)); restano cadenza tre provider esterni e mobile fisico. Entrambi parziali, 214/234 integrali; esito registrato 224/234, nessuna modifica runtime/CI.

**ACC-01:** accettazione cumulativa 4/4, VoiceOver sul quiz di tst confermato dal titolare e .87 nativa con sottotitoli WebVTT, trascrizione, quiz a tastiera, 5 minuti extra tracciati, contrasto e reflow. **PERF-05:** 15/20/30 s e retry identico HTML5 .87 positivi, esito parziale; restano i tre provider esterni, mobile e quiz multi-domanda. [Verbale](QA_EVIDENCE_2026-12-25_ACC01_PERF05_NATIVE.md). 214/234 integrali (91,45%). FE-12 esaustivo e attestazione WCAG distinti.

**Ricollaudi .87 (build locale dal sorgente `99bf729`, stesse modifiche runtime della PR #2279):** #2277, 7/7 configurazioni native diagnostica; badge verde a configurazione valida, verifica remota resta distinta ed esplicitamente non eseguita, nessuna credenziale esposta. #1928, 20/20 transizioni di visibilità su clone Joomla con due assegnazioni (storica dopo upgrade e nuova), campo/gruppo corrente rispettato e valori didattici/progresso invariati. [Verbale](QA_EVIDENCE_2026-12-25_QA_ISSUE_RETROSPECTIVE.md). Non si tratta di artefatto CI ufficiale né di prova .87 su tst; conteggio accettazioni invariato.

**#2182 — primo salvataggio HTML5:** ricollaudo nativo .86 su clone isolato (due iscrizioni nuove, `Enroll and start` → `lesson_id=0`, 6/6 HTTP 200, entrambi 100%, ripresa da 16,005 s sullo stesso URL); non riproducibile, issue chiusa senza correzione causale non dimostrata. [Verbale](QA_EVIDENCE_2026-12-25_2182_FIRST_SAVE.md). Nessuna nuova accettazione.

**Correzioni #2277 / #1928 — 0.74.87-dev:** diagnostica Stream distingue configurazione locale da verifica remota; lezione pubblicata rispetta la visibilità corrente dei campi Joomla preservando lo snapshot. Ricollaudo del pacchetto ufficiale su tst pendente; prove reali su clone locale positive, nessuna variazione al conteggio delle accettazioni. [Verbale del lotto](QA_EVIDENCE_2026-12-25_QA_ISSUE_RETROSPECTIVE.md).

**VID-06 / #2275:** accettazione cumulativa 4/4; pacchetto ufficiale .86 installato su tst, 13/13 estensioni, anteprima HTML5 senza MP4 correttamente segnala file mancante, video valido riprodotto e fixture rimossa. [Verbale](QA_EVIDENCE_2026-12-24_VID06_HTML5_PREVIEW_MISSING.md). Cumulativo con errori dei provider reali, CMP, retry reale e assenza di accredito in errore.

**VID-06 / #2275 — 0.74.86-dev:** su tst .85 il riferimento YouTube indisponibile è stato diagnosticato correttamente; la bozza HTML5 priva di file mostrava invece revoca dell’accesso. La candidata separa il 422 editoriale autorizzato con etichetta file mancante da dinieghi reali. [Verbale](QA_EVIDENCE_2026-12-24_VID06_HTML5_PREVIEW_MISSING.md). Collaudo .86 pendente; nessuna promozione integrale.

**PRI-03 / SEC-P4:** accettazioni cumulative 3/3 e 4/4; su tst .85 rifiuto con CMP assente, Stream/YouTube/Vimeo senza domini remoti prima dell’autorizzazione, HTML5 indipendente, iPhone confermato; dopo policy ripristinata solo domini attesi e inventario storage del componente. [Verbale](QA_EVIDENCE_2026-12-24_PRIVACY_REAL_NETWORK_STORAGE.md) e scheda IT/EN. Cookie di terze parti rilevati nel campione Vimeo, CSP non configurata su tst: obblighi e configurazione del sito separati.

**PRO-06:** accettazione cumulativa 4/4; su tst .85 il titolare ha eseguito il collaudo con Mac/iPhone reali, stessa iscrizione, ricontrollo ripresa e attestato unico confermati. [Verbale](QA_EVIDENCE_2026-12-24_PRO06_PHYSICAL_DEVICES.md). Concorrenza HTTP, replay, unione copertura e ACK conflitto documentati nelle prove precedenti; nessuna attribuzione di trace server non acquisita.

**VID-01 / STU-05:** accettazioni cumulative 3/3 e 2/2; su tst .85 il titolare conferma velocità e ripristino delle preferenze nei quattro provider, con supporto opzionale secondo sorgente. [Verbale capacità e preferenze](QA_EVIDENCE_2026-12-24_VID01_STU05_REAL_CAPABILITIES.md). Riscontri precedenti effettivi Vimeo/HTML5/Stream, dispositivi reali e fallback controllati distinti.

**VID-07 / VID-04 / SECDEV-06:** superati cumulativamente nel perimetro dei tre requisiti; [verbale Stream credenziali](QA_EVIDENCE_2026-12-24_STREAM_CREDENTIALS_ROTATION_FULL.md). Il token dedicato Stream Edit risulta operativo, vecchio token di test revocato. Non ripetere rotazione/ricerca del segreto; PRI-03, SEC-P2/3/4/5, CORE-22 e assessment infrastrutturali restano distinti.

**VID-02 / PVD-03:** superati nel perimetro editor e player comune, [verbale VID-02/PVD-03](QA_EVIDENCE_2026-12-24_VID02_PVD03_REAL_PROVIDERS.md). Non ricontare YouTube e Vimeo; VID-06, PERF-05 e PBASE-04 restano distinti; VID-01/04/07 e STU-05 successivamente accettati.

**EDGE-12:** superato cumulativamente 9/9, [verbale EDGE-12](QA_EVIDENCE_2026-12-24_EDGE12_REAL_POSTER_AND_SIGNED_URLS.md). Non ripetere poster e signed URLs; i log/traffico completo, CMP/CSP e classificazione/UX dei diversi errori provider restano perimetri distinti.

**VID-03:** superato cumulativamente nei quattro criteri, [verbale VID-03](QA_EVIDENCE_2026-12-24_VID03_HTML5_TRACKING_FULL.md). Non ricontare la ripresa o il salto; PVD-03 e matrice completa provider, privacy, preferenze e performance ancora distinti.

**DOC-06:** superati i tre criteri; [verbale DOC-06](QA_EVIDENCE_2026-12-24_DOC06_VOICEOVER.md). Ulteriori combinazioni di ruolo, viewport backend e accessibilità estesa restano distinte dal requisito degli aiuti.

**JOO-02 / UI-27:** superati nel perimetro AC-21/32/34 e AC-154 con evidenze cumulative e riscontri fisici 24/12. ACC-01 successivamente accettato il 25/12; FE-12 non integralmente chiuso. Non ripetere i test template/viewport già documentati.

**#2265:** chiusa dopo ricollaudo nativo .85 su Safari/macOS (ripresa 00:10 e 00:15, Completed persistente e rewatch dall’inizio). Stream: sospensione, playback residuo breve, rimozione player e 403 al refresh, riattivazione con Completed invariato. Restano poster protetto, sorgente senza signed URLs, matrice provider/browser e tracciamento completo privacy. Nessuna promozione integrale.

**#2262 / LES-04:** ricollaudo puntuale completato su tst con .84 ufficiale: 31 MiB accettato, 33 MiB respinto con 413, sorgente ancora associata e riprodotta a 2×, Stream positivo. Restano quote/capacità storage e CDN/provider, dimensionamento e campagne su hosting autorizzato. Non alterare i limiti PHP o i workflow CI.

**SECDEV-05 / Stream:** sulla candidata .83 ricollaudare il provider e la gestione delle risposte HTTP nel laboratorio Joomla isolato, poi la riproduzione autentica su tst. Criterio ancora aperto fino alla registrazione delle evidenze della candidata.

**#2168 / MAIL-02, ISC-01:** sulla candidata .82 verificare il testo IT/EN della pagina Iscrizione manuale e delle guide; la conferma operativa resta soggetta alle preferenze del corso e del sito, senza invio SMTP diretto. Nessuna nuova accettazione integrale richiesta dal solo testo.

**#1392 / JOO-04:** creare in Joomla un task scadenza quiz con intervallo di cinque minuti e stato disabilitato. Riaprire e verificare stato, intervallo e limite; non eseguirlo.

**#1438 / VID-02, LES-03:** aprire una bozza MP4 con cartella privata o ffprobe mancanti; verificare i messaggi e l’assenza del selettore file. Ripetere con configurazione valida e caricare un video campione.

**#1432 / SCR-01:** cambiare la durata di un corso pubblicato senza ripubblicare; filtro, ordinamento e scheda devono continuare a usare la durata pubblicata. Ripetere dopo avere pubblicato una nuova versione.

**#1431 / ISC-01:** selezionare un discente senza accesso, spuntare Preassegnazione, verificare l’avviso e confermare. Verificare che gruppi e livelli non cambino e che l’aula resti inaccessibile finché non viene concesso accesso.

**#1429 / CAT-04:** aprire lo stesso corso pubblico dal catalogo e dalla categoria; verificare canonical e og:url identici e il percorso di navigazione distinto, con SEF abilitato e disabilitato.

**#1428 / LCM-02:** spostare un corso pubblicato nel cestino, ripristinarlo come non pubblicato, quindi usare Pubblica sul programma corrente. Verificare che non nasca una nuova versione e che i due accessi rimangano chiusi.

**#1426 / AUT-04:** modificare il titolo di un corso pubblicato, aprire lo storico, ripristinare il titolo precedente e verificare che la versione didattica e lo stato di pubblicazione restino invariati.

**#1425 / CORE-14:** pubblicare un corso pubblico con inizio già raggiunto e senza fine, ricostruire l’indice Smart Search e cercarlo come ospite. Verificare che un corso futuro o riservato non compaia.

**#1424 / CORE-09:** aprire un corso, aggiungere un tag Joomla e salvare. Riaprire, rimuovere l’ultimo tag, salvare e riaprire per verificare la selezione vuota.

**#1422 / UI-14, SCR-05:** completare un corso, sospendere l’erogazione e verificare che I miei corsi conservi il 100% senza mostrare Ripassa. Riattivare e verificare che Ripassa torni disponibile.

**#1423 / CAT-02, UI-10:** chiudere le ammissioni nei corsi con iscrizione automatica e con richiesta; verificare i pulsanti, l’invio da scheda già aperta e la ripresa per chi è già iscritto.

**#1421 / CORE-20:** in un corso con un docente, rimuoverlo, salvare e riaprire l’editor. Verificare che non sia selezionato e che il programma storico resti invariato.

**#1430 / CERT-01:** in un corso di prova salvare e riaprire Attestati con Sì, No e Usa impostazione globale; verificare che Notifiche email conservi il suo selettore separato per la notifica.

**#1440 / ISC-01:** in un corso nuovo aprire Accesso e pubblicazione e controllare che l’aiuto della modalità di iscrizione illustri la richiesta e la decisione amministrativa in italiano e inglese.

**#1395 e #1427:** controllare notifiche e comandi di ripristino nella banca domande, nei corsi e nei percorsi con Joomla in italiano e inglese; verificare invariati i permessi e lo stato dopo il ripristino.

**#1387 / CORE-20:** riaprire una lezione esistente con accesso ai materiali, restringere la finestra e verificare che salvataggio, annullamento e materiali extra rimangano distinguibili e attivabili.

**#1388 / ISC-01:** verificare in Joomla la scheda dopo la decisione e l’invio obsoleto; l’aula resta chiusa e la richiesta non viene duplicata.

**#1450 / QUI-02:** sulla candidata, verificare su Joomla che il numero di domande casuali errato non salvi il quiz e che il form restituisca i campi per la correzione.

**#1452 / LCM-04:** verificare su Joomla la nuova indicazione per un docente cestinato con account associato e confermare la conservazione dell’account dopo scollegamento e rimozione del solo profilo.

**#1397 / QUI-02:** sulla prossima istanza con la candidata 0.74.19-dev verificare il salvataggio dei permessi ereditati e l’accesso alla banca domande senza diritto di eliminazione. Non rimuovere dinieghi storici senza confermarne l’origine.

**Prova di carico:** la diagnostica 0.74.13-dev non ha rilevato errori all’avvio dei video. Il blocco tra iscrizioni distinte riprodotto nelle query quiz su MySQL 8.4 è affrontato nella 0.74.14-dev; resta da confermare in diagnostica breve sulla build integrata e solo su accordo esplicito.

**AC-36 — runner separato:** [programma manuale](PERF_MANUAL_CAMPAIGN_1.0.0.md). Prima verificare lo smoke effimero; svolgere 300/500 solo dopo accordo sulla candidata. Nessuna prova inserita in CI o nella pipeline di pubblicazione.

**REL-03/04 — strumenti completati:** [consegna e responsabilità](REL_03_04_DELIVERY_BOUNDARIES_1.0.0.md). Collaudare e deliberare separatamente sulla candidata; nessuna pubblicazione avviata.

**REL-01/02 — strumenti completati:** [dossier della candidata](REL_01_02_CANDIDATE_DOSSIER_1.0.0.md). Registrare gli esiti reali del testbook; benchmark da concordare, separato da CI e rilascio.

**SECDEV-07 — riesame effettivo in attesa:** [controllo software della candidata](SECDEV_07_CANDIDATE_EVIDENCE_1.0.0.md) nel gate SEC-P5 esistente. Raccogliere AC-116, advisory e assessment indipendente prima del GO.

**PERF-11 — collaudi in attesa:** [AC-36/73](PERF11_OPERATIONS_HEALTH_1.0.0.md), dimensionamento e ripresa su hosting reale. Nessuna prova pianificata o avviata.

**PERF-09/10 — collaudi in attesa:** [AC-75 e AC-36](PERF09_10_FRONTEND_BENCHMARK_1.0.0.md), misure browser e campagna separata solo dopo accordo. Il report offline non certifica la capacità.

**PERF-08 — collaudo in attesa:** [AC-39/73](PERF08_LONG_OPERATIONS_1.0.0.md), su Joomla effettivo con arresto/ripresa task, controllo aula/quiz e tempi dell’hosting. Nessun benchmark in CI.

**PERF-06/07 — collaudo in attesa:** [AC-28/36/38](PERF06_07_CACHE_DELIVERY_1.0.0.md) su hosting, cache e provider reali, separati dalle regressioni funzionali. La campagna di carico richiede coordinamento esplicito e resta fuori dalle pipeline.

**PERF-05 — accettazione superata:** [AC-37/52](QA_EVIDENCE_2026-12-25_PERF05_FINAL_CADENCE.md), prove cumulative su quattro provider, mobile e quiz. Capacità hosting separata.

**SEC-P5 — PR #1344 candidata, 0.74.2-dev invariata:** 4/4 criteri software; decisione NO-GO registrata sullo snapshot e gate di pubblicazione vincolato alla candidata esatta, test fail-closed. Minimo documentato candidato 91,09%; collaudo manuale invariato 4,27%. CI completa obbligatoria; assessment indipendente, deployment e autorizzazione finale separati. [Decisione e riconciliazione](SEC_P5_RELEASE_DECISION_1.0.0.md).

**SEC-P4 — PR #1343 candidata, 0.74.2-dev invariata:** riconciliazione software 4/4: inventario IT/EN, bridge CMP fail-closed e nuova scansione Chromium con player di produzione, rete intercettata, desktop/mobile, revoca e nuova autorizzazione. Minimo documentato candidato 90,99%; collaudo manuale invariato 4,27%. CI completa obbligatoria; sito Joomla/CMP/provider reali e gate finale separati. [Riconciliazione](SEC_P4_RECONCILIATION_2026-12-08.md).

**SECDEV-06 — PR #1342 candidata, 0.74.2-dev:** 4/4 criteri software: filtro riferimento segreto Stream nel form Joomla, risoluzione limitata a JLMS_SECRET_ senza cache, primitive native, storage gestito AEAD, cache/quiz, export/log/ZIP minimizzati. Minimo documentato candidato 90,77%; collaudo manuale invariato 4,27%. AC-115 separato. [Riconciliazione](SECDEV_06_RECONCILIATION_2026-12-08.md).

**SECDEV-02 — PR #1341 candidata:** software 4/4 e CORE 48/48. Verificare CI completa; per il collaudo successivo eseguire AC-111 e prove ambientali senza riaprire criteri software salvo difetti riproducibili. [Riconciliazione](SECDEV_02_RECONCILIATION_2026-12-08.md).

**SECDEV-04/05 — PR #1339 candidata, 0.74.1-dev:** 10/10 criteri software riconciliati: matrice ACL e HTTP, plugin/task senza elevazione esplicita, upload/storage protetti, API Stream con ID canonico e nessun ripiego pubblico. Minimo documentato candidato 89,88%; collaudo manuale invariato 4,27%. CI completa obbligatoria; AC-113/114 e SEC-P5 separati. [Riconciliazione](SECDEV_04_05_RECONCILIATION_2026-12-08.md).

**PRI-01/02/03 — PR #1337 integrata, 0.74.0-dev:** 9/9 criteri software riconciliati: cinque soglie, anteprima individuale, impedimenti condivisi, export con inventario dati, CMP fail-closed e inventario rete/storage. Sviluppo documentato candidato 89,25%; collaudo manuale invariato 4,27%. CI completa obbligatoria prima del merge; AC-15/30/63/80 e policy, backup e provider reali separati. [Riconciliazione](PRI_01_03_RECONCILIATION_2026-12-08.md).

**PVD-04/05/06 — PR #1336 candidata:** verificare la CI completa delle regressioni HTTP e lifecycle; nessun residuo software nel perimetro approvato. AC-97/98/99/107 rimangono collaudi Joomla manuali, non bloccano la chiusura implementativa.

**PVD-01/02/03 — PR #1335:** 17/17 criteri software già attestati nel registro funzionale; riconciliazione dei tre stati in Completata per il perimetro 1.0.0. Il player mantiene il tracking centralizzato e non mostra conferme ordinarie di avvio/salvataggio o dettagli tecnici degli SDK. AC-97/98/99 su Joomla e provider reali restano da collaudare; il quinto provider è fase 2.

**ACL-DET-01/02 — PR #1333 mergiata:** chiusura software completata (4/4 criteri per requisito), commit `990f23b154c511225d3c8a2ff06590f8d700c7b1`; CI 6/6 e gate CSV verdi. Eseguire sul sito Joomla AC-49 e AC-53 separatamente; non trattare la CI come accettazione manuale.

**ACC-01 — PR #1332 candidata, 0.73.24-dev:** 4/4 criteri software riconciliati; focus, tastiera, contrasto/reflow, trascrizioni e sottotitoli nativi inclusa traccia WebVTT locale protetta. Sviluppo documentato candidato 87,41%; AC-16/90 e FE12-04/05 rimangono collaudi manuali, non certificazione WCAG. CI candidata da verificare. [Riconciliazione](ACC_01_RECONCILIATION_2026-12-08.md).

**DAT-04/08 — integrata #1331:** 7/7 criteri software completati; CI completa superata e collaudo AC-76/80/84/95 separato. [Riconciliazione](DAT_04_08_RECONCILIATION_2026-12-08.md).

**DAT-01/02 — integrata #1330:** 12/12 criteri software completati; CI completa superata e collaudo manuale AC-80/96 separato. [Riconciliazione](DAT_01_02_RECONCILIATION_2026-12-07.md).

**CORE-18/20/21/12 e aggiornamenti nativi:** i criteri già chiusi restano implementati. CORE-22/US-07 è implementato; resta il collaudo della consultazione del changelog della stabile proposta nella schermata Aggiornamenti di Joomla, senza installare nulla. Per i criteri già completati, AC-13/24/57, AC-53/74/126/127/132, AC-38/75, AC-14/76 e AC-02/67 restano collaudi manuali da eseguire e registrare separatamente. [Riconciliazione](CORE_18_21_22_RECONCILIATION_2026-12-07.md).

**CORE-07/08 — PR #1323 candidata:** verificare la matrice CI completa della riconciliazione software 4/4 e registrare separatamente AC-20/48 e AC-15/58/63. Conservazione legale e backup del sito restano sotto responsabilità del titolare.

**Visual-09 — UI-27, candidata unica #1322:** verificare CI integrale dei quattro criteri riconciliati e, dopo merge, passare al collaudo manuale AC-135–154 e agli altri residui della baseline. Visual-01–08 integrate; nessun esito manuale anticipato.

**CORE-04/05/06 — PR #1311 candidata:** 7/7 criteri implementativi riconciliati. Verificare CI integrale del candidato e mantenere il collaudo manuale AC-49/61/123, AC-21/34, AC-20/62 separato; nessun esito nuovo anticipato.

**CORE-01/02/03 — PR #1297 candidata:** 6/6 criteri software; verificare CI completa prima del merge. Collaudare AC-19/22/25/38/60/121/125 su Joomla con gerarchie, lingua, ACL, profili docente preesistenti, MFA/provider e revoca/ripristino accessi; proseguire con i residui effettivi della baseline.

**CFG-05/06 — PR #1296 candidata:** 4/4 criteri software; verificare la matrice CI completa prima del merge. Collaudare AC-93 e AC-132 e le verifiche ambientali nei gate tecnici (installazione, sicurezza, WCAG, provider, prestazioni). Proseguire con i residui effettivi della baseline.

**CFG-01/02/03/04 — PR #1295 candidata:** riconciliazione 8/8; eseguire CI completa prima del merge. Collaudare AC-61/80, AC-48/71, AC-30/52/84 e AC-93 su Joomla come in QA_TESTBOOK, mantenendo separata l'accettazione. Proseguire con i residui effettivi della baseline.

**0.73.3-dev — MAIL-07/09/10 (PR #1293 candidata):** 7/7 criteri software nel perimetro 1.0.0. Docente assegnato senza core.manage verificato, claim con limite tentativi, audit canonico, retention terminale configurabile e protezione dai retry concorrenti. Sviluppo documentato candidato 81,23% (635 implementati, 5 mancanti, 123 non verificabili); collaudo manuale invariato 4,67%. CI del candidato da verificare; policy del titolare e SMTP/cron reali separati.

**0.73.2-dev — MAIL-04/05/06 (PR #1292 candidata):** 6/6 criteri software nel perimetro 1.0.0; soglie UTC, filtro preferenze prima del limite, idempotenza e scadenze obsolete prima di SMTP; MAIL-05/06 riconciliati. Sviluppo documentato candidato 80,84% (633 implementati, 5 mancanti, 125 non verificabili); collaudo manuale invariato 4,67%. CI del candidato da verificare; SMTP e Scheduler reali separati.

**MAIL-01/02/03:** candidata conclusiva #1291, 7/7 criteri software; verificare CI completa prima del merge. Collaudare conservazione template IT/EN in upgrade, transizioni operative, preferenze, migrazioni e Scheduler su Joomla/SMTP reale, con carico rappresentativo. Proseguire con i residui effettivi della baseline; non dedurre accettazione dai test automatici.

**VID-04/05/06/07/08 — software implementato (06/12/2026):** VID-04/05/06 e VID-07 mantengono i criteri operativi non verificabili senza account provider, hosting, browser e CMP reali; VID-08 è riconciliato 3/3 con regressione sulle sessioni video obsolete. Eseguire e registrare AC-25/27/28/29/30/31/93 in `docs/QA_TESTBOOK.md`; nessuna accettazione è presunta. Sviluppo minimo documentato 80,06%; accettazione manuale 4,67% invariata.

**VID-01/02/03:** candidata 0.73.0-dev (#1287); collaudo Joomla su provider e browser reali distinto dalla riconciliazione software. Verificare CI candidata prima del merge.

**JOO-01/03/05:** candidata conclusiva 7/7; eseguire la CI completa. Accettazione AC-14/36/37/76 (backup/restore, aggiornamento, hosting e carico reale) separata; proseguire con i residui effettivi della baseline.

**CERT-01/05:** completati sul piano software (2/2 e 3/3), matrice riconciliata; verificare separatamente AC-09/47 su Joomla, incluse preferenze, consultazione, ACL, HEAD e ripetibilità. Nessun incremento percentuale: criteri già conteggiati. Proseguire con i residui effettivi della baseline.

**Stato corrente:** UI-04/05/06 candidata conclusiva PR #1284 (6/6 criteri software); sviluppo documentato candidato 79,44%. Prima del merge verificare CI completa; proseguire con i residui in scope senza confondere i collaudi manuali, invariati al 4,67%. Provare cascata, opt-out WAM, sottolayout autonomi e hook JS negli override.

**UI-01/02/03 integrata PR #1283 (6/6 criteri software), sviluppo documentato candidato 78,74%. Prima del merge verificare CI completa; proseguire con i residui in scope senza confondere i collaudi manuali, invariati al 4,67%. Verificare su Joomla i token grafici, le etichette, gli ID globali e gli override di template reali.

**Stato corrente:** SCR-15 candidata conclusiva (4/4 criteri software già presenti), sviluppo documentato 77,73% invariato. Dopo CI completa proseguire con i residui in scope del registro canonico; non riaprire i lotti chiusi per il solo collaudo. Copertura manuale invariata 4,67%.

**Stato corrente:** SCR-05/07/13 candidata conclusiva (15/15 criteri software), sviluppo documentato candidato 77,73%. Dopo CI completa proseguire con i residui in scope del registro canonico; non riaprire i lotti chiusi per il solo collaudo. Copertura manuale invariata 4,67%.

**Stato corrente:** SCR-01/02/03 candidata conclusiva PR #1279 (15/15 criteri software), sviluppo documentato candidato 77,61%. Dopo CI completa proseguire con i residui in scope del registro canonico. Collaudo Joomla e override restano separati, copertura 4,67% invariata.

**Stato corrente:** PRO-04/05/06 candidata conclusiva PR #1278 (9/9 criteri software), sviluppo documentato candidato 77,42%. Verificare CI completa prima del merge. Dispositivi, SDK, account provider e rete reali restano collaudo manuale; copertura 4,67% invariata. Import, job e attestazioni avanzate restano fuori perimetro.

**Stato corrente:** ISC-05/08 candidata conclusiva PR #1277, 3/3 + 3/3 criteri software e sviluppo documentato candidato 76,79%. Verificare CI completa prima del merge; proseguire con i residui in scope senza riaprire i lotti per i soli collaudi. Collaudo manuale invariato 4,67%; rinnovi/coorti avanzati fase 2.

**Stato corrente:** ISC-01/02/04 software riconciliati nella PR #1276 (11/11); candidata 0.70.18-dev al 76,64% di evidenza documentata, collaudo manuale 4,67% invariato. Dopo verifica CI completa, proseguire con i residui in scope nel registro canonico; non riaprire questi lotti per i soli collaudi. STA-01/02/03 già integrati (#1275, CI 6/6 verde).

**JD Learn 0.70.16-dev — MAT-01–08:** tutti i lotti materiali sono implementati; #1273 integrata e CI 6/6 verde. MAT-05: decisione del maintainer del 5 dicembre 2026 (PR #1274) conferma #221, consegna PHP protetta a blocchi senza Nginx o delega web server/storage nel perimetro 1.0.0. Sviluppo documentato 75,82%; collaudo manuale invariato 4,67%, AC-101 e verifiche ambientali pendenti.

**JD Learn 0.70.15-dev — MAT-01/02/03 (candidata in preparazione):** paginazione delle anteprime pubbliche delle lezioni e delle anteprime editoriali con ambiti distinti; regressioni HTTP del limite configurato e del rifiuto senza mutazioni in entrambi gli ambiti. Aggiunte regressioni su pagine effettive, copia dei flag, passaggio tra versioni pubblicate, limiti PHP file e POST; la verifica CI e la riconciliazione dei criteri restano da completare. I limiti dei server reali richiedono collaudo ambientale.

**JD Learn 0.70.14-dev — LIFE-02/03/09 e LES-01–04 (PR #1270):** candidata conclusiva del perimetro software. Guardia preventiva sulle cancellazioni native di categorie con riferimenti diretti/annidati prima delle mutazioni ACL; regressioni sulla conservazione dei nomi negli attestati storici e sull'identità Joomla. LES: nessun residuo software nel perimetro distribuito; quattro criteri di verifica esterna rimangono non verificabili. Collaudi Joomla e CI del nuovo candidato distinti.

**JD Learn 0.70.13-dev — LIFE-02/03/09 (PR #1269):** candidata con ricollocazione atomica delle categorie e degli asset ACL Joomla, revisione editoriale aggiornata, rollback su collisione, verifiche sulle transizioni dirette e dissociazione privacy con ricontrollo della conservazione e timestamp. Nessuna promozione dei criteri non ancora integralmente attestati; collaudo Joomla e politica di conservazione del sito separati.

**JD Learn 0.70.12-dev — LES-02/03/04 (PR #1268):** chiusura software con filtro dei parametri sensibili e attributi HTML robusto, coerenza del formato con la modalità storage e regressioni su consegna managed, riconfigurazione, limite upload MP4 e conservazione della sorgente. Nessuna promozione dei quattro criteri operativi non verificabili; collaudo Joomla e hosting/CDN reale separati.

**JD Learn 0.70.11-dev — EDGE-12/13/14:** candidata conclusiva PR #1267, 9/9 + 7/7 + 6/6 criteri software. Protezione video senza fallback, validazione dei grant Stream, identità Joomla non trasferibile, diagnostica dei riferimenti nativi e conservazione di storico, documenti, ACL, template mail e override in upgrade. Minimo documentato candidato 73.83%; verifica CI e collaudo Joomla distinti.

**JD Learn 0.70.10-dev — EDGE-09/11:** candidata conclusiva PR #1266, 9/9 + 9/9 criteri software. Ripristino dal cestino a leve chiuse anche per righe pregresse; regressioni di dipendenze, Content History, immutabilità delle versioni e URL storici protetti anche dopo revoca. CI candidata; collaudo Joomla distinto. Minimo documentato candidato 73.10%.

**JD Learn 0.70.9-dev — EDGE-05/08:** candidata conclusiva #1265, 8/8 + 8/8 criteri software. Il quiz distingue dinieghi HTTP anche non JSON e redirect di sessione da ACK illeggibili: retry limitato e immutabile, arresto della scheda e azzeramento delle mutazioni accodate dopo diniego. Il quiz senza timer verifica l’autorizzazione anche a risposte immutate. Regressioni JavaScript e riconciliazione delle prove di concorrenza CAS, replay, unione video e revoca. Collaudo reale multidispositivo/rete separato; CI candidata.

**JD Learn 0.70.8-dev — EDGE-01/02:** candidata conclusiva #1264: riconciliazione catena di accesso (8/8), anteprima e consultazione (7/7); ID canonici nell’anteprima pubblica, metadati degli allegati vincolati a corso/versione pubblicata corrente e regressioni sulla completa immutabilità delle righe di apprendimento e degli attestati durante l’anteprima. Nessuna estensione dei tipi di lezione pubblici; Testo/Documento selezionati, consultazione iscritta senza percentuale né attestato. CI candidata e collaudo manuale separato.

**JD Learn 0.70.7-dev — SIC-01/02:** candidata conclusiva software #1263: identificativi canonici nei download protetti, rifiuto 400 degli input malformati, rifiuto dei collegamenti e file speciali negli ZIP e verifica dell’impronta prima della cifratura managed. Regressioni HTTP GET/HEAD/Range e ZIP; riconciliazione SEC-P1/HTTP/SEC-P5 e storage/scanner. CI candidata; pen test indipendente, scanner e hosting effettivi restano gate di accettazione.

**NOT-01/02 — candidato 0.70.6-dev:** verificare la CI completa della candidata conclusiva #1262 (4/4 + 4/4 criteri software); nessun ulteriore lotto software previsto per NOT-01/02. Restano distinti SMTP reale, policy di retention del titolare e accettazione Joomla (AC-13/57). Non riaccodare automaticamente invii incerti né modificare la chiave di deduplica.

**JD Learn 0.70.5-dev — HTTP-01–06:** lotto unitario: inventario 120 task MVC, protezione cache amministrativa, POST/CSRF espliciti sui form nativi, correlazione JSON in tutti i handler, redazione errori, regressioni HTTP su richieste negate con stato persistito invariato e race di prima iscrizione. Vedere HTTP_CORE_CONTRACTS_1.0.0.md; CI candidata e accettazione manuale pendenti.

**JD Learn 0.70.4-dev — HTTP-03/05:** gli errori JSON di `lesson.begin` e `audio.save` includono un identificativo di correlazione generato dal server, coerente con video e quiz. I log interni degli errori inattesi usano lo stesso identificativo senza esporre eccezioni. Regressioni HTTP 403/405/413; CI e collaudo pendenti. Nessuna promozione dei criteri trasversali prima dell'audit complessivo.

**JD Learn 0.70.3-dev — CORE-13:** distinguere i menu nativi Pagina docente e Corsi di un docente anche a parità di ID; preservare il layout nel selettore lingua. Regressioni su menu autorizzati, layout, URL diretti, breadcrumb e corsi visibili. CI e collaudo manuale pendenti; la riconciliazione del criterio all_routes richiede gli esiti effettivi.

**JD Learn 0.70.2-dev — CORE-13:** i filtri GET del catalogo e della categoria preservano il contesto Itemid/lingua selezionato dal router, senza propagare input arbitrari. Test HTTP SEF/non-SEF; CI e collaudo manuale pendenti. CORE-13 resta Parziale.

**JD Learn 0.70.1-dev — CORE-13 / issue #1174:** il filtro GET di I miei corsi conserva Itemid e lingua selezionati dal router, anche quando il browser sostituisce la query dell'azione. Regressione HTTP SEF/non-SEF con menu dashboard e solo catalogo. CI e collaudo Joomla pendenti; CORE-13 resta Parziale.

**HTTP-06/criterion_03 riconciliato (PR #1245, merge `eb97e897`, CI #47424857586 4/4 verde):** registro `docs/HTTP_06_EDGE_ACCEPTANCE_1.0.0.json` (28 casi limite core + 4 `deferred_phase2`) e gate `tests/http-06-edge-acceptance.py` attivi in `tools/check.py`. Restano `HTTP-06/criterion_01` (`unverifiable`) e il collaudo manuale Joomla (`AC-104`, `AC-93`).
**CERT-H — tranche software completata (PR #1232/#1233):** selective_bulk_recovery e full_bulk_regeneration implementati e riconciliati; CI completa verde. Resta key_change_recovery per CERT-F/I e il collaudo manuale Joomla della preview, conferma, ACL/CSRF, Scheduler, ripresa e revoca concorrente.
**JD Learn 0.67.1-dev — CORE-06:** completare la revisione del criterio complessivo; le cinque etichette workflow sono nel catalogo runtime e il gate copre chiavi disponibili solo in `.sys.ini`. CI e collaudo Joomla in attesa.
**CERT-03 software completato (PR #1227):** 4/4 criteri implementati, CI standard 4/4 #47207037875 e gate requisiti #47207037928 verdi; accettazione Joomla ancora Parziale. **CERT-G è integrato nella PR #1228:** CERT-06/integrity_diagnostics è implementato lato software; restano collaudo Joomla manuale e verifica reale ACL/ruoli. Proseguire con CERT-H, mantenendo il recupero e la rigenerazione massiva separati.

**CERT-E — candidato:** verificare la CI e riconciliare il criterio dedicato prima della chiusura del lotto. Restano CERT-F/G/H/I secondo la specifica approvata; nessun esito manuale dichiarato.

**JD Learn 0.64.55-dev — CERT-08:** fixture AUT-04 estesa a confrontare attestato, seriale, identità/versione, snapshot, asset cifrato e audit dopo il ripristino coordinato del database e del PDF. CI in attesa; accettazione sul backup del sito Joomla reale separata.

**JD Learn 0.64.55-dev — CERT-03 (PR #1217 e #1220 integrate):** regressione HTTP GET/HEAD/Range/If-Range/416, risposte negative e header di sicurezza; i test PDF coprono layout A4 landscape e fallback/data IT/EN. CI standard 4/4 #47192725357 e gate CSV #47192725402 superati. Questa tranche copriva 3/4 criteri; CERT-F è chiuso lato software nella build 0.66.0-dev (PR #1223). Accettazione visuale e prove Joomla restano separate.

**JD Learn 0.64.54-dev — CERT-03:** rendering con snapshot JSON invalido gestito come indisponibilità 503; chiusura dell'handle su audit amministrativo fallito; regressioni Joomla per asset non pronto, MIME errato, file mancante o cifratura alterata e ripristino con checksum invariato. CI e ulteriori verifiche HTTP pendenti; CERT-03 resta parziale.

**CERT-02 e CERT-04 — riconciliazione PR #1214 (runtime 0.64.53-dev):** completati sul piano software 2/2 criteri per ciascun requisito nel perimetro 1.0.0, sulla base delle PR #1207–#1213 integrate e verificate. Sviluppo documentato 67,57% (527 criteri implementati, 224 non verificabili, 6 lacune); accettazione manuale Joomla invariata al 4,67% e non eseguita per i due requisiti. Nessuna modifica runtime. Gate documentale della riconciliazione da verificare.

**Residuo CERT-02/04:** eseguire e registrare separatamente il collaudo manuale Joomla secondo QA_TESTBOOK; non riaprire i criteri software già verificati senza nuova evidenza di difetti.

**JD Learn 0.64.46-dev — SCR-02:** la ricollocazione esplicita richiede un riepilogo delle dipendenze ancora valido; token HMAC associato a utente, categoria e membership dei riferimenti diretti, confronto dei record bloccati nella transazione e rifiuto HTTP 409 dei riepiloghi obsoleti o mancanti. Regressioni su sostituzione a parità di conteggio e nessuna mutazione; CI e collaudo manuale pendenti. SCR-02 resta parziale.

**JD Learn 0.64.45-dev — EDGE-12/09:** validazione degli hostname DNS locali e di tutte le origini remote Stream, rifiuto di URL HLS con query/frammenti inattesi, regressioni su sintassi e diagnostica. CI e collaudo con provider reale pendenti; EDGE-12 resta parziale.

**JD Learn 0.64.44-dev — EDGE-12/09:** Cloudflare Stream rifiuta wildcard anche parziali o aggiunte all’host esatto, liste origini malformate e metadati HLS di tipo errato, senza ripiego a una risorsa pubblica. Regressioni su firma iniziale, rinnovo, dominio e conservazione della sessione; CI e collaudo con provider reale pendenti. EDGE-12 resta parziale.

**JD Learn 0.64.43-dev — EDGE-12/04:** la scadenza della singola lezione limita il token Cloudflare Stream insieme alle date di fine edizione/iscrizione. Rilascio e rinnovo usano la prima scadenza didattica nota; la fine promozionale non limita la fruizione degli iscritti. Test Joomla con trasporto simulato per ciascun limite, rinnovo, chiusura e TTL senza scadenze. CI e collaudo reale pendenti.

**JD Learn 0.64.42-dev — EDGE-12/03:** la diagnostica Cloudflare Stream dichiara la durata massima e l’anticipo di rinnovo configurati, esclusivamente quando validi, con testi IT/EN e avviso sulle scadenze didattiche. Nessuna esposizione di segreti o verifica remota. Test di regressione per valori default, limiti, valori personalizzati e non validi; CI pendente. EDGE-12 resta parziale.

**JD Learn 0.64.41-dev — EDGE-03:** protezione della scelta dei prerequisiti nei nuovi editor lezione e quiz anche in presenza di input senza evento change o ripristino del form; estese le regressioni Chromium desktop/mobile e HTTP Joomla per tutti i tipi di lezione e i quiz. La proposta iniziale era già implementata e verificata nella PR #1138. Collaudo manuale Joomla ancora in attesa.

**JD Learn 0.64.40-dev — CORE-01/20:** i filtri categoria delle liste amministrative Corsi, Docenti e Percorsi utilizzano la gerarchia nativa Joomla e accettano solo categorie della sezione corretta. La categoria padre include i discendenti; combinazione con accesso e altri filtri preservata. Regressioni Joomla su rami, radice globale e sezioni estranee. CI e collaudo manuale pendenti; criteri complessivi restano parziali.

**JD Learn 0.64.39-dev — CORE-20:** la lista amministrativa Docenti espone categoria e livello di accesso con i titoli Joomla, colonne responsive e ordinamenti nativi bidirezionali con tie-break per ID. Regressioni Joomla sui titoli e ordinamenti e controllo HTTP delle opzioni. CI e collaudo manuale pendenti; CORE-20 resta Parziale.

**JD Learn 0.64.38-dev — CORE-20:** aggiunti Search Tools nativi per categoria e livello di accesso nella lista Docenti, con filtri combinabili, binding indipendenti e cache della lista distinta per filtri e identità. Regressioni Joomla su combinazioni, reset e input non validi. CI e collaudo manuale pendenti; CORE-20 resta Parziale.

**JD Learn 0.64.37-dev — CORE-20 (PR #1197):** filtri nativi di stato Pubblicato, Non pubblicato, Archiviato e Cestinato nella lista Percorsi; binding SQL intero e regressioni HTTP sulle transizioni. CI e collaudo manuale pendenti; CORE-20 resta Parziale e le percentuali non cambiano.

**JD Learn 0.64.36-dev — CORE-20:** Coda email e registro consensi: offset oltre l’ultima pagina normalizzato dopo il conteggio autorizzato; lista vuota riportata a zero. Binding indipendente dei filtri stato e modello email. Regressioni nelle suite Joomla roster e smoke. CI e collaudo manuale pendenti; CORE-20 resta Parziale. Sviluppo documentato 66,99%, accettazione manuale 4,67%, nessuna promozione di criterio.

**JD Learn 0.64.35-dev — CORE-20:** la lista amministrativa della banca domande riconduce gli offset oltre l’ultima pagina ai risultati effettivamente disponibili e sincronizza gli elementi con la paginazione Joomla. Aggiunta regressione alla suite d’integrazione quiz esistente. gate requisiti superato nel run 46921595654; la suite standard deve essere rieseguita sul commit aggiornato; CORE-20 resta Parziale e il collaudo manuale Joomla è aperto. Sviluppo documentato 66,99%, accettazione manuale 4,67%, senza promozione di criterio.


**MAT-01 — paginazione oltre l’ultima pagina (PR #1183 integrata):** applicato il clamp all’ultima pagina valida nelle liste amministrative, dell’aula e dell’anteprima pubblica; test HTTP per pagina fuori intervallo e ambiti corso/lezione. PR #1183 integrata nel commit 31016c400b35776ad9c1e38611c8ba5b910b0d02. CI standard 4/4 [#46874235454](https://github.com/jeckodevelopment/jd_learn/actions/runs/46874235454) e gate requisiti [#46874185677](https://github.com/jeckodevelopment/jd_learn/actions/runs/46874185677) superati. Pacchetto [JD-Learn-0.64.30-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/46874235454/artifacts/15598958796): wrapper Actions 902202 byte, SHA-256 `562c1cda405dbaadf50221df05a0c609654dc58196daf7d7397f1f31a03206e6`; estratto il pacchetto Joomla interno `pkg_jlms-0.64.30-dev.zip`, 902467 byte, SHA-256 `41177ded95fc23220ceb1fc4de70598a1ddcb49a3810c7a34eebe17a6908c833`. Il wrapper va estratto una volta e scade il 16/12/2026. MAT-01 resta Parziale: completare la ricognizione degli altri layout e registrare il collaudo Joomla.

**CORE-13 — contesto menu nelle viste personali (PR #1182):** test HTTP estesi a I miei corsi, Attestati e Preferenze, verificando `itemid-N` nel template, con menu dashboard e catalogo soltanto, in SEF e non-SEF. CI standard [#46867721970](https://github.com/jeckodevelopment/jd_learn/actions/runs/46867721970) 4/4 superata. L’issue #1174 non è riprodotta nel fixture sul codice corrente; resta aperta per confrontare versione installata, URL sorgente/destinazione e configurazione del menu/template del sito. Nessuna modifica runtime né aumento di percentuale; registrare AC-68/124 sul sito Joomla.

**CORE-10 — chiusura software candidata:** test di Content History estesi ai valori ripetibili nei contesti docente e percorso; i test precedenti coprono corso, valori multipli singoli, lingua/accesso in corso/lezione/docente e snapshot didattico. Accettazione AC-19/65/122/123/129 resta nel testbook. Riconciliazione: `docs/CORE_10_11_RECONCILIATION_2026-12-07.md`.

**CORE-13 — menu keyed e ID risorsa (PR #1177):** l’Itemid di una vista diretta viene mantenuto solo quando l’ID della voce menu corrisponde al target. Regressioni su corso, profilo docente, modifica docente, aula e quiz. CI 4/4 [#46849334604](https://github.com/jeckodevelopment/jd_learn/actions/runs/46849334604) e gate requisiti [#46849334538](https://github.com/jeckodevelopment/jd_learn/actions/runs/46849334538) superati; pacchetto [0.64.28-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/46849334604/artifacts/15588132842). Collaudo manuale e combinazioni residue ancora aperti; il requisito resta Parziale.

**CORE-10 — campi ripetibili in Content History (PR #1176):** lo snapshot del corso conserva e ripristina tutti i valori salvati su righe multiple. CI 4/4 e gate requisiti superati; il pacchetto della candidata è [0.64.27-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/46829754939/artifacts/15578649209). Il requisito resta Parziale; completare la copertura degli altri tipi e contesti e registrare il collaudo Joomla previsto da AC-65/122/123.

**DOC-09 — prossimo passo:** eseguire sul sito Joomla candidato i quattro scenari registrati in `docs/QA_TESTBOOK.md` (SMTP, video/provider, storage/ACL e CI/installazione), annotare ambiente e risultati osservati e aggiornare lo stato dei criteri solo dopo la revisione delle evidenze. Guide IT/EN, FAQ e mappatura sono integrate con PR #1147; i collaudi reali restano distinti.

**CORE-11/content_events — chiusura software candidata:** matrice completa delle descrizioni/campi Editor pubblici, categoria, percorso, preview lezione e aula (corpo, trascrizioni e campi Editor); test Joomla per superficie e gate sull’ordine autorizzazione → dispatch. Accettazione manuale AC-66 con plugin installati ancora in attesa; nessun esito manuale anticipato.

**CORE-10/11 — riconciliazione candidata:** i riferimenti precedenti sono consolidati nella matrice completa del report `docs/CORE_10_11_RECONCILIATION_2026-12-07.md`; CI completa e accettazione manuale restano assi separati.

**SCR-06/criterion_04 implementato:** test Joomla aggiunto per video obbligatorio con regola manuale esplicita; la regola predefinita continua a richiedere la soglia server e non accetta completamento manuale. Stato implementativo 66,75% (522 implementati, 6 mancanti, 229 non verificabili). Resta il collaudo manuale AC-43/44/89 e provider/CMP reali.

**SCR-08/criterion_05 implementato:** alternativa didattica interna facoltativa già realizzata e verificata in CI: scelta esplicita, validazione della versione e dei tipi, controllo di accesso/disponibilità, nessun credito automatico al video. Eseguire AC-30 con CMP e provider reali; il minimo documentato aggiornato è 66,68%.

**SCR-06/criterion_01 implementato:** indice aula, contenuto, materiali, progresso, navigazione e feedback di salvataggio hanno evidenza nel codice e nei controlli CI; minimo documentato aggiornato 66,68%. Accettazione manuale AC-43/44/89 ancora pendente; SCR-06/criterion_04 ora è implementato e coperto da CI; la verifica manuale Joomla/provider resta separata.

**DOC-03 — chiusura implementativa del criterio illustrativo (PR [#1082 integrata](https://github.com/jeckodevelopment/jd_learn/pull/1082)):** DOC-03/criterion_03 è documentato come implementato, con CI automatica superata. Restano accettazione manuale del confronto con la UI Joomla e walkthrough docente/studente; DOC-03/criterion_01, 02 e 04 restano da verificare.

**CORE-11 — tranche editor fields in aula:** aggiunta la preparazione dei campi Editor delle lezioni già autorizzate e disponibili, con output filtrato; il tipo resta nel snapshot didattico. PR [#1131](https://github.com/jeckodevelopment/jd_learn/pull/1131) integrata con CI completa superata; restano accettazione manuale e gli altri contesti authoring, quindi CORE-11/content_events non è promosso.

**VID-06 — errori runtime dei provider (PR [#1125 integrata](https://github.com/jeckodevelopment/jd_learn/pull/1125), merge `e76258984b395c92b60b3c233d8e85bb89785adc`):** mappature sicure e localizzate per YouTube, Vimeo e Cloudflare Stream; il test verifica anche retry dopo errore SDK e cancellazione Vimeo. CI standard [#5228](https://github.com/jeckodevelopment/jd_learn/actions/runs/46219352114) 4/4 e gate requisiti [#2453](https://github.com/jeckodevelopment/jd_learn/actions/runs/46219352071) superati. [Pacchetto JD-Learn-0.64.22-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/46219352114/artifacts/15293510712), 890353 byte, SHA-256 contenitore `9d3f3329ba699216b174c7302c2ed4d0e3f9d2a64342473965bfce3b4a53a905`; il runtime dell’artefatto coincide con il commit verificato `a5c9e7d4f651f9f0e36ecd6262dc30c9ef42caa5`. Errori di provider e criteri reali/CMP restano da collaudare; nessun criterio o percentuale promossi. Chiusura documentale post-merge registrata nella PR [#1126](https://github.com/jeckodevelopment/jd_learn/pull/1126).

# Prossimi passi verso JD Learn 1.0.0

**Main aggiornato al 7/12/2026:** 234 requisiti in perimetro e 832 criteri; sviluppo documentato minimo 85,61% (717 implementati, 5 lacune accertate, 110 non verificabili). Accettazione manuale Joomla: 4,27% avviata (10/234), 0% integralmente accettata. CORE-07/08 è integrato con PR #1323 e CI #47876753076; CORE-10/11 è in riconciliazione candidata nella PR #1324. Collaudi manuali e criteri non verificabili restano separati.

**ISC-04 — anteprima Documento (PR #1171):** aggiunto supporto per lezioni Documento e allegati pubblici selezionati; CI superata su PHP 8.3/MySQL 8.4, PHP 8.4/MariaDB 10.6 e Chromium. Audio/Video non sono anteprime pubbliche supportate; ISC-04 è completo a livello software. Eseguire i collaudi Joomla separati.

**MAIL-03 — copertura del producer notifiche (PR [#1121 integrata](https://github.com/jeckodevelopment/jd_learn/pull/1121), 29/11/2026):** la regressione Joomla disposable copre il guard senza migrazione e l’accodamento idempotente dopo migrazione didatticamente significativa. CI standard 4/4 e gate CSV superati. Nessuna modifica runtime, promozione di criteri o variazione percentuale; accettazione Joomla/SMTP resta pendente.

**SEC-P5 (28/11/2026):** risk review tecnico interno dello snapshot 79d42e5 e riesame dei sette finding; nuovo gate nella CI. I due criteri di review risultano coperti nel perimetro sorgente; NON sono penetration test indipendente, attestazione hosting o decisione go/no-go. Due blocker esterni restano aperti. Vedere `SEC_P5_RISK_REVIEW_1.0.0.md`.

**VID-04 — Cloudflare Stream (PR #1124 integrata il 29/11/2026):** diagnostica locale read-only dei parametri, timeout coerente col runtime e rimozione delle opzioni inattive. Verifica remota e collaudo del player reale restano aperti; nessuna promozione VID-04 o percentuale.

Prossime priorità: i criteri CORE ancora non verificabili che richiedono prove di sviluppo/CI; i collaudi manuali restano tracciati separatamente.

Gli snapshot storici sottostanti documentano priorità e stime del rispettivo periodo; non rappresentano lo stato corrente e non sostituiscono il registro audit.

**Main 0.56.20-dev — PR [#373](https://github.com/jeckodevelopment/jd_learn/pull/373) integrata** (merge `9ada1824bdc0eb09efe547465d4231f973f41b8a`). Riparato il blocco upgrade Joomla causato da `DatabaseDriver::updateObject()` con `(object) [...]` temporaneo nel postflight Mail Templates; corrette quattro chiamate analoghe in `LearningService`. Revert dell'automazione di packaging aggiuntiva #369–#371; ripristinato l'unico workflow CI. CI [43627177407](https://github.com/jeckodevelopment/jd_learn/actions/runs/43627177407) **4/4 superata**, [tracciabilità](https://github.com/jeckodevelopment/jd_learn/actions/runs/43627177463) superata. Il package interno verificato `pkg_jlms-0.56.20-dev.zip` è nell'[artefatto Actions 14126702616](https://github.com/jeckodevelopment/jd_learn/actions/runs/43627177407/artifacts/14126702616); estrarre prima il contenitore GitHub. SHA-256 ZIP interno `ab972ee39895bd529ff72a64f9df51814a4d5981baf6d4402882bb654fe69ab2`. Nessuna crescita di copertura funzionale (bug fix); collaudo manuale Joomla 6.2.0 sul sito dell'utente pendente. La vecchia prerelease `jdlearn-dev-latest` contiene la versione 0.56.19 e non deve essere utilizzata.

# Prossimi passi verso JD Learn 1.0.0

Archivio storico dello stato al 14 novembre 2026; baseline, percentuali e artefatti sottostanti non sono lo stato corrente. Per lo stato aggiornato consultare il riepilogo in apertura e il report audit.

**Avanzamento implementativo stimato:** 78,67% globale (79% arrotondato), email 64%, attestati 75%. La PR #346 riorganizza l'accesso amministrativo e non giustifica da sola un aumento della copertura implementativa. L’accettazione manuale Joomla/SMTP resta pendente e distinta dalla CI.

**PR #346 / dashboard amministrativa integrata:** raggruppamento dei collegamenti in Didattica, Persone e valutazione, Comunicazioni e Configurazione; aggiunto l'accesso ai Mail Templates Joomla con filtro iniziale `com_jlms`. I test manuali di ACL, filtro, layout responsive, tastiera e traduzioni sono nel corpo della PR e restano da eseguire sul sito Joomla di prova. Issue #308 resta parzialmente coperta e #312 non è risolta.

**PR #344 / MAIL-04 integrata:** promemoria facoltativo una tantum prima della scadenza per iscritti attivi non completati; soglia globale 1–30 giorni (default 3), funzione globale disattivata per default, override per corso. Scheduler/outbox Joomla con idempotenza e verifica dello stato dell’iscrizione prima dell’invio.

**Prossime priorità:** verificare su Joomla aggiornato il modello storico delle comunicazioni, l’anteprima e l’invio SMTP di prova secondo [MAIL_TEMPLATES.md](MAIL_TEMPLATES.md). Poi completare i residui approvati di MAIL-03/MAIL-02 nel blocco IMP-09-MAIL-D; registrare sul sito Joomla i collaudi manuali dashboard, template e notifiche nel [testbook](QA_TESTBOOK.md). Poi proseguire con DOC-P1–DOC-P5 e SEC-P1–SEC-P5 previsti come gate obbligatori prima della 1.0.0.

Riferimenti: [IMPLEMENTATION_STATUS.md](IMPLEMENTATION_STATUS.md), [REQUIREMENTS_STATUS.csv](REQUIREMENTS_STATUS.csv), [MAIL_TEMPLATES.md](MAIL_TEMPLATES.md), [RELEASE_SCOPE.md](RELEASE_SCOPE.md) e [RELEASE_SCOPE_MATRIX.md](RELEASE_SCOPE_MATRIX.md).


**Decisione del 14 novembre 2026 — email 1.0.0:** approvato il [catalogo dei template, variabili canoniche e notifiche](MAIL_TEMPLATES_1.0.0_APPROVED.md) con blocchi IMP-09-MAIL-E/F/G/H nel [piano PR](STABLE_1.0.0_PR_PLAN.md). Include template di esito/rinuncia iscrizione, notifiche facoltative per lezioni e modifiche, email a docenti/amministratori e correzione issue #312. Non ancora implementato: la baseline e la percentuale pubblicate sopra **non cambiano** per una PR solo documentale.


## 14 novembre 2026 — PR #349 integrata: uniformazione segnaposto email

La [PR #349](https://github.com/jeckodevelopment/jd_learn/pull/349), merge `e481e5cb38998c85b4d57b457a24fdb3460b75f4`, realizza il **primo incremento parziale** di IMP-09-MAIL-E. Non introduce alias: migra template predefiniti e generatori degli eventi email da `NAME/COURSE/SITENAME` ai nomi canonici `USER_FULLNAME/COURSE_TITLE/SITE_NAME`, comprese le varianti `_HTML` pertinenti. Allinea `tests/joomla-smoke.php` e aggiunge il test `tests/mail-template-variables.php` al workflow PHP. Aggiornata la tracciabilità CORE-18 nel CSV. Restano mancanti il set esteso di variabili, la loro documentazione contestuale nell'interfaccia, il controllo dei token sconosciuti e gli altri template approvati; MAIL-E non è concluso.

**Verifiche:** [CI GitHub Actions 43590698830](https://github.com/jeckodevelopment/jd_learn/actions/runs/43590698830) superata (controllo leggero, browser, PHP 8.3/MySQL e PHP 8.4/MariaDB); [integrità CSV 43590698854](https://github.com/jeckodevelopment/jd_learn/actions/runs/43590698854) superata. Accettazione manuale Joomla/SMTP ancora non eseguita. I template già personalizzati in installazioni di prova potrebbero richiedere riallineamento editoriale: l'installer non sovrascrive modelli esistenti.

**Avanzamento:** mantiene la baseline **78,67% globale, 64% email**: intervento di normalizzazione/qualità, senza incremento attribuibile alla copertura di nuovi eventi o variabili funzionali. Pacchetto installabile della CI verificata: [JD-Learn-0.56.19-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/43590698830/artifacts/14112431239) (nome di versione invariato, artefatto della PR; disponibile fino al 28 novembre 2026). Per il collaudo: verificare i nuovi token in subject/testo/HTML per gli eventi core, entrambe le lingue, personalizzazioni precedenti e contenuti speciali. La CI non è accettazione Joomla.


## 14 novembre 2026 — PR #350 integrata: catalogo tipizzato dei segnaposto email

La [PR #350](https://github.com/jeckodevelopment/jd_learn/pull/350) è stata **integrata in main**, commit `4c84a82fc70e47d1f9e73e9877207cb037de9625`. Introduce `MailTemplateVariableCatalog::forTemplate()`, che fornisce **tipo e descrizione IT/EN** per le variabili effettivamente registrate da ciascuno dei 10 Mail Templates Joomla; i tag sono letti da `MailTemplateInstaller::tagsFor()` evitando liste divergenti. Aggiornati il catalogo amministrativo documentale in `docs/MAIL_TEMPLATES.md`, i test PHP `tests/mail-template-variables.php` e la tracciabilità CORE-18 nella matrice CSV. Non sono stati aggiunti alias o nuove variabili prive dei corrispondenti dati runtime.

**Esiti CI:** [JD Learn verification](https://github.com/jeckodevelopment/jd_learn/actions/runs/43591394046) **4/4 job superati** (controlli leggeri, Chromium, PHP 8.3/MySQL 8.4 e PHP 8.4/MariaDB 10.6); [Requirements CSV integrity](https://github.com/jeckodevelopment/jd_learn/actions/runs/43591394048) superato. **Accettazione manuale Joomla/SMTP non eseguita**: verificare elenco e traduzioni dei tag nel gestore Joomla, template custom IT/EN, subject/plain/HTML, URL e sicurezza prima del rilascio.

**Stato MAIL-E:** **parziale**; rimangono da aggiungere nuove variabili ai producer autorizzati, validazione dei placeholder sconosciuti e guida contestuale nell'interfaccia amministrativa (oltre a issue #312). Questa PR è uno strato infrastrutturale/documentale e non aggiunge eventi o nuove capacità d'invio: **avanzamento funzionale stimato invariato, globale 78,67%, email 64%**; non confondere la CI con l'accettazione reale.

**Pacchetto installabile** generato dal workflow della PR e verificato dalla CI: [JD-Learn-0.56.19-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/43591394046/artifacts/14112587967), stessa numerazione precedente ma contenuto aggiornato, scadenza artefatto 28 novembre 2026 alle 11:52 UTC. Le personalizzazioni pre-release con vecchi nomi delle variabili richiedono adeguamento esplicito e non vengono sovrascritte durante upgrade.


## 14 novembre 2026 — PR #354 integrata: validazione segnaposto prima dell'invio

La [PR #354](https://github.com/jeckodevelopment/jd_learn/pull/354) è stata **integrata in main**, commit `eef45cd71035c540f9f286d412537813b49515f7`. Aggiunge `MailTemplatePlaceholderValidator` e il controllo dei segnaposto `{UPPER_SNAKE_CASE}` nel **template Joomla effettivamente selezionato per lingua** (oggetto, testo, HTML) contro i tag del modello e i valori scalari presenti nel payload. Segnaposto sconosciuti, non ammessi o non disponibili impediscono SMTP; il messaggio va in `failed` **senza retry automatico** per errori di modello. Gli errori di trasporto mantengono il retry. Audit e `last_error` non contengono dati personali, contenuti email o token. Documentazione e test di validazione aggiunti, requisito CORE-18 associato alla PR nella matrice CSV.

**CI superata sul commit finale della PR:** [JD Learn verification 43592983371](https://github.com/jeckodevelopment/jd_learn/actions/runs/43592983371), 4/4 job riusciti (lightweight, Chromium, PHP 8.3/MySQL 8.4, PHP 8.4/MariaDB 10.6); [Requirements CSV integrity 43592983355](https://github.com/jeckodevelopment/jd_learn/actions/runs/43592983355) superato. **Collaudo manuale Joomla/SMTP non eseguito**: provare token sconosciuto, tag noto ma non disponibile, template valido, lingue IT/EN, HTML/oggetto, preservazione dei template custom e nessun retry di configurazione. Il controllo avviene al dispatch, **non** nell'editor Joomla; restano da fare help contestuale e ampliamento delle variabili.

**Avanzamento implementativo stimato:** invariato **78,67% globale e 64% email**, perché questa PR è hardening/validazione e non aggiunge nuovi eventi o variabili popolabili. **MAIL-E ancora parziale**, in attesa dei producer delle nuove variabili, validazione anticipata nell'editing e guida amministrativa contestuale. **Pacchetto installabile aggiornato:** [JD-Learn-0.56.19-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/43592983371/artifacts/14113456406), artifact generato dalla CI della PR e valido fino al 28/11/2026 alle 12:07 UTC; numerazione di versione invariata, contenuto aggiornato.


## 14 novembre 2026 — PR #355 integrata: guida amministrativa alle variabili email

La [PR #355](https://github.com/jeckodevelopment/jd_learn/pull/355) è stata **integrata in main** con commit `5ddbc07100dbdb2d069c3476102a0191119c72e2`. Nella vista **JD Learn → Coda email** aggiunge una guida espandibile **IT/EN** che, per ciascuno dei dieci modelli registrati, espone nome del segnaposto canonico, tipo di dato e significato; non mostra dati personali e non sostituisce l'editor nativo Joomla. Il modello di autorizzazione della coda resta invariato. `MailTemplateInstaller::templateIds()` diventa fonte unica per la guida e per il filtro della coda, correggendo l'omissione di `com_jlms.course.expiring`. Aggiunti i testi di lingua IT/EN, controlli automatici nel test `tests/mail-template-variables.php`, guida in `docs/MAIL_TEMPLATES.md` e riferimento alla PR nella riga CORE-18 del CSV.

**CI:** [workflow GitHub Actions 43593679027](https://github.com/jeckodevelopment/jd_learn/actions/runs/43593679027) completato con **4/4 job superati** (strutturali, Chromium, PHP 8.3/MySQL 8.4, PHP 8.4/MariaDB 10.6); [Requirements CSV integrity 43593679048](https://github.com/jeckodevelopment/jd_learn/actions/runs/43593679048) superato. **Accettazione manuale Joomla non eseguita**: verificare UI, lingua backend, accessibilità, ACL, filtro completo e responsive. L'esito CI non costituisce collaudo reale SMTP.

**Avanzamento:** il blocco MAIL-E progredisce nella documentazione effettivamente accessibile nel backend, ma resta **parziale**: non sono ancora implementate tutte le variabili aggiuntive autorizzate, né l'help direttamente nell'editor `com_mails` e la validazione preventivamente in fase di editing (issue #312 ancora aperta). Non attribuire al solo nuovo pannello una copertura funzionale di eventi o producer non presenti; per prudenza la baseline **78,67% globale / 64% email rimane invariata**, in attesa di rivalutazione sulla matrice. **Pacchetto installabile:** [JD-Learn-0.56.19-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/43593679027/artifacts/14113138416), artefatto della CI verificata (numerazione invariata, contenuti aggiornati; scadenza 28/11/2026 alle 12:16 UTC).


## 14 novembre 2026 — PR #356 integrata: guida email spostata da Coda a Comunicazioni

La [PR #356](https://github.com/jeckodevelopment/jd_learn/pull/356) è stata **integrata in main**, commit `ad560fe198cbceafcf06d23294d71fc04b6716bb`. Risponde al riscontro UX: la guida alle variabili non è più dentro **JD Learn → Coda email**, che rimane riservata a monitoraggio, filtri e riconciliazione degli invii. La guida è una **pagina dedicata** (`option=com_jlms&view=mailvariables`) raggiungibile dalla dashboard, gruppo **Comunicazioni**, accanto al link ai **Modelli email** nativi Joomla. La guida è in sola lettura, usa il catalogo tipizzato IT/EN e richiede `core.manage` su `com_jlms`; il pulsante verso l'editor nativo `com_mails` compare solo con `core.manage` e `core.edit` di `com_mails`.

**Correzioni emerse dalla CI:** (1) registrata `mailvariables` nell'allowlist del controller Display; (2) ripristinato l'accesso in lettura alla **Coda email** aggiornando anche `mailqueue` nell'allowlist; (3) corretto l'utilizzo del servizio `MailQueueAuditService` nelle azioni della coda e della riconciliazione, creando il servizio mediante il database Joomla disponibile anziché richiedendolo a un contenitore globale dove non è registrato. Aggiunti test sulla navigazione HTTP, il contenuto della guida, l'assenza della guida nella coda e il routing della coda. I fallimenti intermedi dei test HTTP sono stati corretti nella stessa PR e **non** risultano sul commit finale.

**Verifiche:** [GitHub Actions 43596487847](https://github.com/jeckodevelopment/jd_learn/actions/runs/43596487847) **4/4 job riusciti** (strutturali, browser, PHP 8.3/MySQL 8.4 e PHP 8.4/MariaDB 10.6); [Requirements CSV integrity 43596487852](https://github.com/jeckodevelopment/jd_learn/actions/runs/43596487852) superata. **Collaudo manuale Joomla non eseguito**: autorizzazioni, pulsante verso `com_mails`, guida IT/EN, accessibilità, viewport mobile, coda e riconciliazione su SMTP di test, template custom e upgrade.

**Requisiti e stato:** CORE-18 associato a PR #356 nella matrice. MAIL-E resta parziale perché mancano i generatori dei nuovi dati, la guida dentro l'editor nativo e la validazione anticipata durante la modifica. La PR corregge UX/operatività e non aggiunge nuove notifiche: **stima prudenziale invariata, globale 78,67% e area email 64%** (accettazione Joomla distinta dalla CI). **Pacchetto installabile verificato:** [JD-Learn-0.56.19-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/43596487847/artifacts/14114807081), stesso numero di versione ma build aggiornata, scadenza 28 novembre 2026 alle 12:50 UTC.


## 14 novembre 2026 — PR #357 integrata: nuove date nelle email di iscrizione e completamento

La [PR #357](https://github.com/jeckodevelopment/jd_learn/pull/357) è stata **integrata in main**, merge `3884180767a9a295a1a31010c1f9fe08c3a48ad7`. Per i nuovi eventi, i modelli `com_jlms.enrollment.confirmed` e `com_jlms.course.completed` dispongono rispettivamente dei placeholder canonici **`{ENROLLMENT_DATE}`** e **`{COMPLETION_DATE}`**. Le date provengono da `#__jlms_enrollments.created_at` e `completed_at` già persistiti: le notifiche non usano il momento di spedizione. Coperti i due produttori dell'iscrizione (automatica e manuale), il completamento corso, il catalogo tipizzato IT/EN, i template HTML/testo e i test PHP. Timestamp UTC nel formato `YYYY-MM-DD HH:MM:SS`, senza alias e senza inferire nomi propri. CORE-18 associato alla PR nella matrice CSV; MAIL-E resta **parziale**, con le altre variabili/eventi da sviluppare.

**CI:** [JD Learn verification #43605364565](https://github.com/jeckodevelopment/jd_learn/actions/runs/43605364565) **4/4 job superati** (lightweight, Chromium, PHP 8.3/MySQL 8.4 e PHP 8.4/MariaDB 10.6); [Requirements CSV integrity #43605364569](https://github.com/jeckodevelopment/jd_learn/actions/runs/43605364569) superata. **Collaudo manuale Joomla/SMTP non eseguito**: confrontare data effettiva dell'email con i timestamp del database su iscrizione automatica/manuale e completamento, verificare nuove installazioni, upgrade, testo/HTML, lingue e i template personalizzati esistenti (non sovrascritti dall'installer). In particolare, la registrazione dei nuovi tag su **template Joomla già esistenti** richiede una verifica di upgrade, non è dichiarata accettata.

**Avanzamento implementativo stimato, da rivalutare alla prossima revisione pesata:** globale **78,78%** (**+0,11 punti** da 78,67%), area email **65%** (**+1 punto** da 64%), riflettendo la disponibilità reale delle prime due variabili runtime ma non l'intero completamento di MAIL-E. La variazione globale usa il peso implicito dell'area email nella stima precedente (circa 11%) e non rappresenta accettazione manuale. **Artefatto installabile:** [JD-Learn-0.56.19-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/43605364565/artifacts/14117863693), build CI della PR, stessa stringa di versione e contenuti aggiornati, scadenza 28 novembre 2026 alle 14:35 UTC.


## 14 novembre 2026 — PR #358 integrata: upgrade sicuro dei tag email Joomla

La [PR #358](https://github.com/jeckodevelopment/jd_learn/pull/358) è stata **integrata in main**, commit `7225b6f72a27bcfcb8cf3d34c186a592bbabb449`. Aggiunge `MailTemplateTagUpdater::synchronize()` al `postflight` dell'installer, dopo la registrazione dei template. Durante nuove installazioni e upgrade, il codice riconcilia l'elenco `params.tags` su **tutte le righe linguistiche esistenti** dei dieci Mail Templates JD Learn. Rende disponibili nel gestore Joomla i token canonici, incluse le nuove `ENROLLMENT_DATE` e `COMPLETION_DATE` della PR #357. Rimuove dall'elenco dei tag le sei denominazioni obsolete senza supportare alias. **Non modifica** oggetto, testo, HTML, lingua, allegati o altri parametri (mittente, formato e preferenze); preserva gli altri tag non obsoleti, evita duplicati ed è idempotente. Metadati JSON non validi producono un errore controllato, senza sostituire i valori. Il testo personalizzato che utilizza i nomi eliminati non viene convertito automaticamente: va corretto dall'amministratore prima dell'invio.

**Controlli automatici:** [JD Learn verification #43607143491](https://github.com/jeckodevelopment/jd_learn/actions/runs/43607143491) **4/4 job superati** (struttura, Chromium, PHP 8.3/MySQL 8.4 e PHP 8.4/MariaDB 10.6); [Requirements CSV integrity #43607143356](https://github.com/jeckodevelopment/jd_learn/actions/runs/43607143356) **superata**. Test PHP unitari per merge metadati e preservazione preferenze; **collaudo manuale Joomla/SMTP e upgrade di un sito precedentemente installato non eseguito**. In particolare testare: template default e localizzati già personalizzati; aggiunta dei due token nella lista editor; mittente e altre preferenze; seconda esecuzione upgrade; blocco dei vecchi token; invii reali.

**Avanzamento implementativo stimato:** globale **78,78% (delta 0 punti)**, area email **65% (delta 0 punti)** rispetto alla PR #357: questo incremento rende disponibili in upgrade le variabili già sviluppate, ma non ne crea di nuove e non completa MAIL-E. L'accettazione Joomla/SMTP resta distinta dall'esito CI. CORE-18 collegato alla PR #358 nella matrice; MAIL-E rimane **parziale**, in attesa di ulteriori variabili e nuovi eventi. **Pacchetto installabile della PR verificato:** [JD-Learn-0.56.19-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/43607143491/artifacts/14119111137), stessa versione numerica ma nuova build, disponibile fino al 28 novembre 2026 alle 14:56 UTC.


## 14 novembre 2026 — PR #360 integrata: URL area personale in completamento e riattivazione

La [PR #360](https://github.com/jeckodevelopment/jd_learn/pull/360) è stata **integrata in main**, commit `74cf3f8a11d7f40d9062158bc80ff97f86b5a73f`. Aggiunge la variabile canonica **`DASHBOARD_URL`** nei template `com_jlms.course.completed` e `com_jlms.enrollment.reactivated`, disponibili sia in testo semplice sia HTML, con descrizione tipizzata IT/EN e dati prodotti dagli eventi reali. Il link assoluto `Uri::root() . 'index.php?option=com_jlms&view=dashboard'` rimanda alla dashboard personale con accesso regolato dal sistema Joomla e non contiene token né URI diretti a risorse private. Il payload della sospensione **non** contiene il link; per la riattivazione viene prodotto soltanto al cambio di stato verso `active`. I modelli già personalizzati non sono sovrascritti e il nuovo tag viene aggiunto alla disponibilità dei modelli esistenti grazie all'upgrade della PR #358. CORE-18 tracciato nella matrice con PR #360.

**CI finale:** [JD Learn verification #43608139955](https://github.com/jeckodevelopment/jd_learn/actions/runs/43608139955) **4/4 job superati** (controlli leggeri, Chromium, PHP 8.3/MySQL 8.4, PHP 8.4/MariaDB 10.6); [Requirements CSV integrity #43608139924](https://github.com/jeckodevelopment/jd_learn/actions/runs/43608139924) **superata**. **Collaudo manuale su Joomla/SMTP non eseguito**: completamento, sospensione e riattivazione reali, accesso autenticato, link in sottodirectory, due lingue, email HTML/testo, upgrade e preservazione dei template personalizzati. CI verde non equivale ad accettazione manuale.

**Avanzamento implementativo stimato:** JD Learn **78,84% (+0,06 punti)**, area email **65,5% (+0,5 punti)** rispetto alla baseline 78,78%/65% (stima prudenziale per una variabile realmente alimentata, usando il peso relativo storico dell'area email; da riconciliare con la matrice pesata nel report periodico). MAIL-E resta **parziale**: rimangono altre variabili approvate, validazione preventiva/anteprima ed eventi MAIL-F/G. **Pacchetto installabile:** [JD-Learn-0.56.19-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/43608139955/artifacts/14119386544), nuova build CI con numero versione invariato, scadenza 28 novembre 2026 alle 15:07 UTC.


## 14 novembre 2026 — PR #361 integrata: annullamento amministrativo iscrizione e notifica MAIL-F

La [PR #361](https://github.com/jeckodevelopment/jd_learn/pull/361) è stata **integrata in main**, commit `ebff58aaead3ffe1f6bed444b4558af7113f4866`. Introduce il primo evento operativo MAIL-F: **annullamento amministrativo** di iscrizione in stato `active` o `suspended`, con `completed_at = NULL` e **nessun quiz aperto**. Disponibile dall'elenco iscritti con link a una schermata nativa di preview, avviso d'irreversibilità, motivo interno obbligatorio, conferma esplicita, token CSRF, revisione e hash di impatto. Il servizio riapplica ACL di corso e lock, registra transizione/audit, conserva ogni progresso e la cronologia; la nuova transizione `cancelled` non ammette riattivazione mediante il flusso esistente. Non cancella attestati né prove didattiche. Per l'effettiva transizione accoda un messaggio una sola volta: template Joomla `com_jlms.enrollment.cancelled` (testo/HTML), preferenza `mail_cancellation_enabled` globale e `mail_cancellation` per corso, outbox Scheduler con deduplica per evento e audit minimizzato; **il motivo interno non è presente nel messaggio**. Traduzioni IT/EN, documentazione e test aggiornati. Non attiva ancora approvazione/rifiuto di richieste (pending non operativo) o una distinta revoca.

**Verifiche definitive:** [JD Learn verification #43610831124](https://github.com/jeckodevelopment/jd_learn/actions/runs/43610831124) **4/4 job superati** (controlli strutturali, Chromium, PHP 8.3/MySQL 8.4 e PHP 8.4/MariaDB 10.6), [Requirements CSV integrity #43610831099](https://github.com/jeckodevelopment/jd_learn/actions/runs/43610831099) **superata**. Corrette, prima del merge, due aspettative obsolete sui nomi di stato nei test PHP/HTTP e isolata la fixture irreversibile **dopo** i test di conservazione dati post-upgrade; la CI finale testa effettivamente l'annullamento, la singola email, il blocco dei quiz e dei completamenti, la preservazione delle evidenze, la revoca di accesso e l'idempotenza. **Collaudo manuale Joomla/SMTP non eseguito:** verificare interfaccia, blocchi, permessi/CSRF, ritentativi, nessun motivo interno nel contenuto email, notifiche e preferenze, HTML/testo IT/EN, upgrade con personalizzazioni.

**Avanzamento implementativo stimato:** JD Learn **79,06% (+0,22 punti)**, area email **67,5% (+2 punti)**, applicando prudenzialmente il peso relativo storico dell'area email (circa 11%); da riconciliare con i pesi del report periodico, **non è una misura di accettazione manuale**. MAIL-F è **parziale**: rimangono le richieste/approvazioni/rifiuti e le revoche con regole distinte, e ulteriori preferenze/eventi approvati. CORE-18 tracciato nella matrice CSV con PR #361, e piano/specifique aggiornati a descrivere perimetro e residui.

**Pacchetto installabile della CI finale:** [JD-Learn-0.56.19-dev, artifact #14120022825](https://github.com/jeckodevelopment/jd_learn/actions/runs/43610831124/artifacts/14120022825) (nuova build con numero di versione invariato; artefatto in scadenza 28 novembre 2026 alle 15:37 UTC). Il pacchetto corrisponde al codice della PR validata; le note post-merge aggiunte a main non modificano il codice del pacchetto.

## 14 novembre 2026 — MAIL-F pending (#366 integrata)

La [PR #366](https://github.com/jeckodevelopment/jd_learn/pull/366) è integrata su `main`, merge `0247f79e03c570d45b6fe029fd46f013ab64365d`, milestone 1.0.0. Aggiunge richiesta studente pending con CSRF, controllo ACL/versione/edizione, idempotenza, Mail Template `com_jlms.enrollment.requested` e preferenze per corso/globali. Non attiva l'iscrizione né i progressi. CI 4/4: [run 43613864997](https://github.com/jeckodevelopment/jd_learn/actions/runs/43613864997); [pacchetto 0.56.19-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/43613864997/artifacts/14121059064). Collaudo Joomla/SMTP pendente. **Prossima priorità:** approva/rifiuta amministrativo con ACL, audit, allocazione capacità al momento dell'approvazione, notifica esito e protezione contro doppia decisione/concorrenza. La percentuale globale resta baseline 78,67% in assenza di ricalcolo macro pesi.

## 14 novembre 2026 — MAIL-F amministrativo (#367 integrata)

PR [#367](https://github.com/jeckodevelopment/jd_learn/pull/367) integrata in main il 14 novembre 2026, merge `902480be3eec7aa7cdf0bd8b6ba4603cab7172c5`. CI standard **4/4 superata** nel [run 43617948055](https://github.com/jeckodevelopment/jd_learn/actions/runs/43617948055), compresi PHP 8.3/MySQL, PHP 8.4/MariaDB, Chromium e validazione dei requisiti [run 43617948126](https://github.com/jeckodevelopment/jd_learn/actions/runs/43617948126). Pacchetto installabile [JD-Learn-0.56.19-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/43617948055/artifacts/14123305769). Implementati approvazione/rifiuto delle richieste pending, capienza serializzata, ACL, audit nativo e due template email Joomla; l'accettazione manuale Joomla/SMTP resta pendente. La crescita implementativa globale è stimata **intorno al 80%**: stima ragionata dalla baseline 78,67% con la macroarea email approssimativamente 64%→72% sui nove blocchi ugualmente pesati; il delta non equivale ad accettazione e richiede una ripesatura formale di tutte le righe della matrice. MAIL-G/H, privacy e release gate restano aperti.

**Tre priorità successive:** completare MAIL-G (lezioni/cambi significativi e notifiche docenti/responsabili), MAIL-H (lingue, modelli e issue #312), quindi chiudere gli altri residui implementativi IMP e preparare i gate SEC/DOC/IMP-10. Le prove eseguibili sono in `docs/QA_TESTBOOK.md`.

## 14 novembre 2026 — Riparazione del blocco installazione dopo #366

Corretto il passaggio illegale di oggetti temporanei a `DatabaseDriver::updateObject()` durante l'upgrade dei template email (postflight) e in quattro metodi didattici. Il fix 0.56.20-dev richiede un nuovo collaudo manuale Joomla 6.2.0; non dichiarare risolta l'installazione dell'utente prima della prova. Revert delle aggiunte di packaging #369–#371: solo pipeline CI originale con un ZIP Joomla interno e SHA-256. Implementazione stimata verso 1.0.0 invariata, accettazione non eseguita.

**Compatibilità Joomla 6.2.0:** eseguire sul sito di prova il collaudo CORE-10 della [PR #378](https://github.com/jeckodevelopment/jd_learn/pull/378) per le issue #374 e #306. Verificare il form lezione, i tre contesti e i permessi nel [testbook](QA_TESTBOOK.md).

**Post-merge MAIL-G (#376, 14 novembre 2026):** PR [#376](https://github.com/jeckodevelopment/jd_learn/pull/376) integrata con merge `387b6d28a66f64ab89d2eba50849d09bfff98c06`. CI [43630634077](https://github.com/jeckodevelopment/jd_learn/actions/runs/43630634077) **4/4 verde** (compreso test Joomla con notifica unica al docente con account associato; nessuna notifica al docente senza account); [validazione requisiti](https://github.com/jeckodevelopment/jd_learn/actions/runs/43630633929) superata. Artefatto [JD-Learn-0.56.21-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/43630634077/artifacts/14128431017), che è un **contenitore Actions da estrarre** per ottenere `pkg_jlms-0.56.21-dev.zip` realmente installabile; SHA-256 dello ZIP interno `5fc55817dab76cce76b85b27b6cfde2ee5350e3084a1c567e2a4410414fb100c`. Accettazione SMTP/utente su Joomla 6.2.0 **pendente**, mentre l'installazione della precedente 0.56.20-dev è stata confermata dall'utente. **Stima sviluppo: ~80% (arrotondata), delta stimato +0,2 punti percentuali non formalizzati rispetto al post-MAIL-F**; il solo evento docente di MAIL-G non completa tutto il blocco. 
