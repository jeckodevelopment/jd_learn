Warning: truncated output (original token count: 43330)
Total output lines: 1241

- **DOC-09 — guida iniziale di troubleshooting:** aggiunti controlli operativi sicuri per provider video, tracking, materiali, ACL, email/Scheduler, raccolta log e CI/upgrade. È un incremento documentale; il requisito resta aperto fino alla verifica completa della copertura IT/EN e degli scenari di release.

- **CAT-01/SCR-03 — foto pubblica del contatto Joomla del docente (PR #1139 candidata):** la proiezione pubblica del docente usa il contatto Joomla collegato all’account soltanto se contatto/categoria sono pubblicati, autorizzati e coerenti con la lingua. Il percorso viene limitato a media locali; nessun dato di account o altri campi di contatto viene esposto. Matrice requisiti aggiornata; CI e collaudo Joomla pendenti.
- **CAT-01/SCR-03 — foto docente nelle viste pubbliche (PR [#1140 integrata](https://github.com/jeckodevelopment/jd_learn/pull/1140), merge `8f38bc7c322f68bb9e3633c0739c7d5c8fbe61fa`):** catalogo e scheda corso mostrano un avatar compatto accanto al docente, preferendo la foto del contatto Joomla collegato quando è pubblicata, autorizzata e coerente con la lingua; in sua assenza usano la foto locale del profilo JD Learn. CI [#5384](https://github.com/jeckodevelopment/jd_learn/actions/runs/46364987229) e integrità requisiti [#2544](https://github.com/jeckodevelopment/jd_learn/actions/runs/46364987254) superate. Pacchetto [JD-Learn-0.64.22-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/46364987229/artifacts/15352920258), SHA-256 ZIP interno `019ad61f61f5624e353ffef404918a33d7ad4ac6d2a9a7a0637b581a27ebdfd2`; l’artefatto Actions è un wrapper da estrarre una volta. Collaudo Joomla ancora pendente.

- **EDGE-03 — proposta prerequisiti nell’editor:** nelle nuove lezioni (testo, documento, audio e video) e nei quiz in modalità sequenziale viene preselezionata l’ultima attività obbligatoria precedente in ordine di modulo/lezione; scelta modificabile, nessuna proposta in modalità libera o sulle modifiche esistenti. Il quiz usa lo stesso controllo transazionale del grafo delle lezioni. CI e collaudo manuale pendenti.
- **CORE-20 — filtri nativi Docenti e Percorsi:** parametri SQL per identità e ricerca ID separati, categoria/accesso indipendenti anche combinati; ricerche letterali con escape esplicito e limite UTF-8. Regressioni Joomla aggiunte; CI e collaudo manuale pendenti.
- **SCR-06/criterion_04 — regola video esplicita:** aggiunta regressione Joomla che distingue la soglia server predefinita dall’eccezione manuale scelta dall’autore; un video obbligatorio configurato manualmente completa la lezione senza sessione di tracking. Registro aggiornato a 522 implementati, 6 mancanti e 229 non verificabili; minimo documentato 66,75%. Collaudo provider/CMP reale pendente.
- **SCR-08/criterion_05 — alternativa formativa configurata esplicitamente:** riconciliata come implementata sulla base dell’editor Joomla, della validazione nella bozza/pubblicazione, della proiezione limitata all’attività autorizzata e disponibile e delle regressioni su aula e copia di moduli. AC-30, CMP e provider reali restano collaudo manuale. Registro aggiornato a 521 implementati, 6 mancanti e 230 non verificabili; minimo documentato 66,68%.
- **SCR-06/criterion_01 — aula e indicatore di salvataggio:** la ricognizione del codice e dei controlli CI ha confermato l’implementazione completa dell’indice, contenuto, materiali, progressi, navigazione e feedback di salvataggio. Il criterio è registrato come implementato; accettazione manuale Joomla separata. Il minimo documentato sale a 66,59% (520 implementati, 6 mancanti, 231 non verificabili). SCR-06/criterion_04 resta non verificabile.
- **CORE-11 — preparazione delle trascrizioni in aula (PR [#1127 integrata](https://github.com/jeckodevelopment/jd_learn/pull/1127)):** le trascrizioni audio/video delle lezioni disponibili usano `onContentPrepare` nel contesto `com_jlms.lesson`, dopo il controllo di accesso e solo se non bloccate da calendario/prerequisiti. Il testo viene filtrato prima e dopo i plugin; dati d'iscrizione e dello studente non entrano nell'evento. La tranche non copre ogni contesto CORE-11 e non promuove il criterio complessivo.
- **CORE-11 — campi Editor delle lezioni in aula ([PR #1131 integrata](https://github.com/jeckodevelopment/jd_learn/pull/1131), merge `3ba667b7283007c8227cdd87177945bd7f656e97`):** il classroom prepara i valori dei campi Editor nello stesso contesto `com_jlms.lesson`, dopo autorizzazione della lezione e controllo calendario/prerequisiti; l'HTML viene filtrato prima e dopo i plugin. Gli altri tipi di campo restano testo semplice. La tranche estende un contesto, ma non promuove il criterio CORE-11/content_events.
**CORE-11 — campi Editor pubblici e plugin contenuto (PR [#1128 integrata](https://github.com/jeckodevelopment/jd_learn/pull/1128), merge `ac4549ba1e743302a8790bef8e821980f08aad50`):** i valori dei campi aggiuntivi di tipo Editor per corsi e docenti passano da `onContentPrepare` dopo la filtrazione ACL/lingua Joomla. Restano attivi i filtri HTML prima e dopo i plugin; testo semplice e altri tipi di campo non vengono interpretati. CI standard [#46261446221](https://github.com/jeckodevelopment/jd_learn/actions/runs/46261446221) 4/4 e gate CSV [#46261309487](https://github.com/jeckodevelopment/jd_learn/actions/runs/46261309487) superati. CORE-11 resta parziale; nessuna variazione di percentuale o accettazione manuale.
- **VID-06 — messaggi runtime per gli errori video (PR [#1125 integrata](https://github.com/jeckodevelopment/jd_learn/pull/1125)):** YouTube distingue i codici documentati di sorgente, disponibilità, restrizione embed, player e referrer; Vimeo distingue privacy/incorporamento e password; Cloudflare Stream segnala errori media con messaggio provider-specifico senza inferire cause non documentate. Script SDK e timeout hanno esiti separati, i messaggi grezzi restano nascosti e gli errori non completano la lezione. CI #5228 4/4; il requisito e il collaudo CMP/provider reali restano aperti.
- **MAIL-03 — copertura del producer notifiche post-migrazione (PR [#1121 integrata](https://github.com/jeckodevelopment/jd_learn/pull/1121), 29/11/2026, merge `68252d96da70a4fff38ec60a8d7b89c8bff29aae`):** la regressione Joomla disposable verifica assenza di job senza migrazione, accodamento dopo migrazione didatticamente significativa, destinatario e idempotenza al retry. CI [#5187](https://github.com/jeckodevelopment/jd_learn/actions/runs/46213185802) e gate CSV [#2427](https://github.com/jeckodevelopment/jd_learn/actions/runs/46213184377) superati. Nessuna modifica runtime né promozione di criteri: avanzamento minimo 66,41% e accettazione manuale 4,67% invariati; Joomla/SMTP resta pendente. [Pacchetto installabile JD-Learn-0.64.22-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/46213185802/artifacts/15291320163), ZIP Joomla interno 886634 byte, SHA-256 `58777537d430f2f98fc107c92b73ca840ee7ad44f6b40318951b52039592527f`; l'artefatto Actions è un contenitore da estrarre una volta. Il codice runtime contenuto coincide con il commit base `75309db280a72186b43446637ab6485061ebdc20`.
- **VID-04 — configurazione Cloudflare Stream:** diagnostica amministrativa locale per formati account/dominio/host, riferimento API, TTL/rinnovo e timeout; nessuna chiamata remota o lettura/esposizione di segreti. Rimosse dal form le opzioni storiche di lingua, autoplay e cache senza effetto; timeout manifest coerente con il limite runtime di 10 secondi. Cache metadata non usata per rivalidare signed URL e origini prima del token. Requisito resta Parziale; verifica remota e collaudo reale restano distinti.
- **Video metadata authoring:** il rilevamento SDK YouTube/Vimeo ora segnala esplicitamente quando la durata resta non disponibile dopo 90 secondi, con indicazioni per avviare/riprovare l’anteprima, controllare una sorgente live o usare il ripiego manuale; la bozza incompleta resta salvabile.

- **SEC-P5 — risk review tecnica del sorgente (28/11/2026, PR #1116 candidata):** rapporto tracciabile su sette finding e cinque suite E2E negative; nuovo gate CI fail-closed sulla coerenza delle mitigazioni e dei due blocker esterni. Due criteri documentali di review completati sullo snapshot sorgente; penetration test indipendente, hosting e decisione finale go/no-go restano pendenti. Nessun cambio runtime e nessuna accettazione manuale attribuita.

- **CORE-10/teacher_scoping — campi profilo docente e viewing level (PR #1111 integrata, merge `446f54d8fd6692de2ab830fabb5b21e7fa52c1c2`):** il modello pubblico filtra i campi nativi per livello Joomla autorizzato e lingua effettiva. Regressione Joomla disposable su campi Public/Registered con visitatore e utente registrato; corso e lezione coperti dalle prove esistenti. CI [#5063](https://github.com/jeckodevelopment/jd_learn/actions/runs/46169236261) 4/4 e gate requisiti [#46169163744](https://github.com/jeckodevelopment/jd_learn/actions/runs/46169163744) superati. Pacchetto [JD-Learn-0.64.22-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/46169236261/artifacts/15272888318), ZIP interno 886151 byte, SHA-256 `5c2bc9946c0622349448398d65560998d5eee094023fd185c2871891b3e09478`; l’artefatto Actions è un wrapper. Il criterio passa a implemented; il requisito CORE-10 resta Parziale per Content History. Sviluppo minimo 66.17% (516 implementati, 9 mancanti, 232 non verificabili); accettazione manuale invariata al 4,67%. Collaudo Joomla reale pendente.
- **CORE-11 — descrizioni pubbliche dei percorsi formativi (PR #1109 integrata il 28/11/2026, merge `7e7222c21981397a6044167b6fcba41d6e2a9c20`):** descrizioni dei percorsi autorizzati preparate nel contesto `com_jlms.pathway` dopo i controlli di stato, ACL, lingua e categoria; filtro HTML prima e dopo `onContentPrepare`. CI [#5058](https://github.com/jeckodevelopment/jd_learn/actions/runs/46166611308) **4/4 verde** e gate requisiti [#46166611337](https://github.com/jeckodevelopment/jd_learn/actions/runs/46166611337) superato. [Pacchetto installabile JD-Learn-0.64.22-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/46166611308/artifacts/15271754540); l’archivio Actions è un wrapper da estrarre una volta, lo ZIP Joomla interno è `pkg_jlms-0.64.22-dev.zip`, 886065 byte, SHA-256 `5a779c8a3def1861e9bdcaedc7b62bced51da9b2de3df6b31e7b182dd916be8e`. CORE-11 resta parziale; collaudo manuale Joomla in attesa; sviluppo minimo invariato **65,94%**.
- **CORE-13 — associazioni lingua dei profili docente (PR #1108 integrata, 28/11/2026, merge `4c62e390bbae51e2268f67754effc2f0d2003f4b`):** registrato il tipo nativo `com_jlms.teacher` nel gestore Joomla Associazioni multilingua; il selettore pubblico include solo traduzioni visibili per lingua, pubblicazione, ACL e categoria. CI [#5046](https://github.com/jeckodevelopment/jd_learn/actions/runs/46160943466) 4/4 e gate requisiti [#2362](https://github.com/jeckodevelopment/jd_learn/actions/runs/46160924886) verdi; [pacchetto installabile JD-Learn-0.64.22-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/46160943466/artifacts/15270206234). CORE-13 resta Parziale; collaudo manuale Joomla in attesa e avanzamento invariato a 65,94%.
- **CORE-04/teacher_edit — modifica profilo docente delegato (PR #1101):** CI Joomla disposable verifica `core.edit.own` senza `core.edit`, campi amministrativi invariati e diniego sul profilo altrui; il criterio passa a implemented. Avanzamento documentato 65,94% (515 implementati, 9 mancanti, 233 non verificabili). Collaudo manuale Joomla ancora in attesa.
- **CORE-04/record_acl — transizioni docente e permesso edit-own (PR #1095 integrata, merge `ab4b9ad`):** uniformata l’autorizzazione dei batch docente a quella del singolo record, con `core.edit.state`, checkout e rollback atomico; regressione Joomla disposable su edit-own e batch misto. CI #4925 4/4 e gate CSV #2293 superati; pacchetto installabile verificato (ZIP interno SHA-256 `5bdd680bc3b2cfee32dc1feaa643936fbccece17b41011d5c0414dc7daa09500`). CORE-04 resta Parziale per `teacher_edit` e il collaudo manuale.
- **CORE-20 — ricerca e filtri dell’elenco Percorsi (PR #1088 integrata):** Search Tools Joomla per titolo/alias/ID, categoria, accesso, lingua, stato e ordinamento. CI #4852 4/4 e matrice #2256 verdi; accettazione manuale ancora in attesa. Batch avanzati differiti.
- **CORE-20 — ordinamento del registro iscritti (PR #1089 candidata):** aggiunto ordinamento server-side per studente, versione, stato, progresso e attività, con whitelist e direzione validata; i filtri restano preservati nei collegamenti. Test HTTP di regressione aggiunti; CI #4857 4/4 e matrice #2260 verdi; pacchetto dev [JD-Learn-0.64.22-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/46015551625/artifacts/15206585001). Collaudo Joomla in attesa.
- **CORE-16 — accesso allo storico dei percorsi (PR #1084, integrata):** l’editor amministrativo mostra il comando Joomla Versioni per i percorsi salvati. Merge `d66bc394c9000b7746ee5f86abcd182bb518b673`; CI completa #4797 verde. Collaudo manuale pendente.
- **STU-01 — matrice diagnostica completa (PR #1093 integrata):** prove servizio per ciascuna causa e azione; test HTTP della resa per sospensione, annullamento, attesa, scadenza, finestra futura, revoca ACL, corso ritirato e lingua assente. L’azione Riprendi/Rivedi compare solo con accesso disponibile. Criterio implementativo `blocked_reason` promosso. CI #4903 4/4 e gate requisiti #2285 superati; accettazione manuale Joomla ancora pendente.
## 1.0.0 — candidata non pubblicata

Prima versione stabile di JD Learn

- **CORE-14/index_acl — eventi Finder e revoca dei risultati privati ([PR #1099 integrata](https://github.com/jeckodevelopment/jd_learn/pull/1099), merge `9f1a88dc59ab3ec0b3f7329cb08458e2e5345c2a`):** regressioni Joomla verificano i link Smart Search persistiti dopo salvataggio/cambio stato/rimozione di corsi e categorie, incluse revoche di accesso e lingua e il successivo ripristino. Il criterio è implementato nel perimetro software del plugin Finder core; accettazione manuale Smart Search sul sito effettivo pendente. CI [#4948](https://github.com/jeckodevelopment/jd_learn/actions/runs/46076074058) 4/4 e gate requisiti [#2299](https://github.com/jeckodevelopment/jd_learn/actions/runs/46076054341) superati; pacchetto installabile [JD-Learn-0.64.22-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/46076074058/artifacts/15235566174), ZIP interno da 882919 byte con SHA-256 `5bdd680bc3b2cfee32dc1feaa643936fbccece17b41011d5c0414dc7daa09500`. Avanzamento minimo 65,78% (514 implementati, 9 mancanti, 234 non verificabili); accettazione manuale pendente.

- **CORE-03/cross_context — revoca viewing level tra i contesti ([PR #1097 integrata](https://github.com/jeckodevelopment/jd_learn/pull/1097), merge `93b241a98e400a4bbe7fd03ff8946eafd8623de2`):** prove di servizio e HTTP revocano indipendentemente il viewing access level mantenendo il gruppo Joomla e coprono aula, completamento/replay iscrizione, storico, ripresa, scheda e catalogo, con ripristino nella stessa sessione. CI [#4939](https://github.com/jeckodevelopment/jd_learn/actions/runs/46072672529) 4/4 e gate CSV [#2297](https://github.com/jeckodevelopment/jd_learn/actions/runs/46072672532) verdi. Avanzamento minimo documentato 65,55%; accettazione manuale ancora pendente. Pacchetto installabile [JD-Learn-0.64.22-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/46072672529/artifacts/15234490645), SHA-256 interno `5bdd680bc3b2cfee32dc1feaa643936fbccece17b41011d5c0414dc7daa09500` (estrarre il contenitore Actions una volta).

- **CORE-09 (PR #1081, CI #4754 verde):** tag nativi Joomla completati per corsi, docenti e percorsi, inclusi mapping UCM, persistenza, rimozione e reidratazione. `CORE-09/tags_context` è implementato nel perimetro software. AC-19/AC-64 sul pacchetto installato, ricerca e ACL restano collaudo manuale in attesa.
- **CORE-16 — storico dei percorsi (PR #1083, candidata):** aggiunti snapshot Joomla Content History con tag e ordine dei corsi; il ripristino passa dal modello transazionale e crea una nuova revisione. CI e collaudo Joomla restano pendenti; nessuna promozione dell'intero criterio.
- **DOC-03/criterion_03 (PR #1082 integrata, criterio implementato):** aggiunte quattro illustrazioni SVG schematiche e descritte in modo accessibile per catalogo, area personale, aula e profilo docente. I dati sono fittizi; il confronto con il pacchetto installato resta collaudo manuale.

- DOC-10 implementativo completato (PR #1074, merge `37d3cd17f7afabb192ce429c36d9f1517eacb227`): le note della candidata sono legate alla sezione versionata del changelog e il digest è verificato prima della pubblicazione. Stato candidato e accettazione manuale restano separati.

- **LCM-05 — chiusura gate lifecycle implementativo (22/11/2026, PR #965 e #966):** 7/7 criteri documentati e testati nel perimetro software. Le query del plugin Finder rispettano stati, lingua, accesso e calendario; transizioni notificano dopo commit; metadati SEO HTTP e snapshot di percorso/associazioni dopo upgrade sono verificati. La CI #45076048707 è 4/4 verde, compreso il backup/ripristino disposable eseguito nella pipeline. Collaudo Smart Search e recovery dell'hosting reale non eseguiti.

- **LCM-05 — gate Finder e conservazione lifecycle (22/11/2026):** ampliate le prove dell'adapter Finder installato su database Joomla per archiviazione, cestinazione, ripristino non pubblicato, pubblicazione esplicita, finestre di pubblicazione e filtro lingua. Aggiunto snapshot isolato dei dati stabili di percorso e associazioni da confrontare prima e dopo un aggiornamento reale del pacchetto in CI; versioni, iscrizioni e attestati sono coperti dalle rispettive fixture retained della stessa pipeline. Restano distinti il collaudo SEO su installazione reale e le verifiche operative di backup/ripristino dell'hosting.

- **LCM-05 — ACL granulari dei percorsi, modello e HTTP (22/11/2026):** nuova fixture Joomla con gestore delegato che riceve permessi di modifica e stato tramite la categoria ma subisce un diniego esplicito sul singolo percorso. Test di rollback atomico delle selezioni miste e di archiviazione/ripristino/pubblicazione consentiti solo sul record autorizzato; le stesse transizioni vengono esercitate via controller HTTP con token Joomla del delegato. Collaudo manuale e verifiche Finder/SEO e backup restano separati.

- **LCM-05 — atomicità operazioni massive HTTP (22/11/2026):** una selezione mista contenente un percorso valido e uno inesistente deve far respingere con HTTP 403 sia archiviazione sia cestinazione, senza mutare il percorso valido; l'eliminazione definitiva respinge selezioni multiple con HTTP 422. Aggiunte regressioni su richieste autenticate con token Joomla reale. Le ACL per record in gruppi misti rimangono da verificare separatamente.

- **LCM-05 — prove HTTP con token CSRF alterato (22/11/2026):** aggiunti test di regressione sull'amministrazione Joomla per le sei operazioni di lifecycle dei percorsi (`trash`, `restore`, `archive`, `publish`, `unpublish`, `purge`): una richiesta POST autenticata con token alterato deve ricevere 403 e lasciare invariata la disponibilità del percorso. L'accettazione manuale e i gate ACL per record, Finder/SEO e upgrade rimangono separati.

- **LCM-04 — chiusura dell'implementazione core (22/11/2026, PR #960):** riconciliati i quattro criteri del ciclo di vita dei docenti. Le chiavi esterne SQL dichiarate dalle integrazioni verso `#__jlms_teachers.id` sono verificate prima della purga, incluse quelle con `ON DELETE CASCADE` (protezione e regressione Joomla già integrate con PR #958). Restano separati l'inventario delle eventuali integrazioni prive di FK e l'accettazione manuale su installazione reale; nessuna attestazione universale di protezione dei riferimenti opachi.

- **LCM-04 — protezione delle dipendenze esterne (22/11/2026, PR #958):** la purga di un docente cestinato ora verifica anche le chiavi esterne SQL dichiarate da integrazioni installate, impedendo la cancellazione e i relativi effetti `ON DELETE CASCADE` in presenza di righe storiche. Aggiunta prova Joomla su FK esterna; riferimenti opachi senza FK e collaudo manuale esclusi dal contratto. Nessuna chiusura prematura del requisito.

- **AUT-01 — chiusura implementativa dell'editor corsi (22/11/2026):** completata la riconciliazione dei sei criteri software dopo i test di recupero di input nei form corso, modulo e lezione e la correzione dei campi Joomla nativi su nuovo/esistente. AUT-01–AUT-05 risultano 5/5 requisiti completati per implementazione, senza anticipare i collaudi manuali Joomla. La dashboard di rilascio distingue gli esiti CI dall'accettazione umana.

- **AUT-01 — ripresa dei campi Joomla dopo errore nell’editor lezione (22/11/2026, PR #935):** per lezioni nuove ed esistenti, l’editor contestuale ripresenta i valori dei campi nativi Joomla autorizzati dopo un salvataggio respinto, senza scritture parziali. I valori di sessione sono limitati ai nomi riconosciuti e a dimensioni/strutture controllate; una fixture HTTP verifica il rifiuto, la conservazione degli input e il successivo salvataggio. Collaudo manuale Joomla separato.

- **AUT-04 — conservazione attestati nelle migrazioni di versione (22/11/2026, PR in preparazione):** regressione Joomla su una migrazione iscrizione esplicita: certificato storico, documento e snapshot della versione originale devono restare invariati e appartenere all'iscrizione sorgente; nessun attestato assegnato implicitamente alla nuova iscrizione. Il test retention ripete la verifica dopo l'upgrade del pacchetto. È una prova specifica di immutabilità, non un collaudo completo di backup e restore esterni.

- **AUT-03 — trasparenza sottotitoli provider (22/11/2026, PR in preparazione):** la checklist di pubblicazione avverte esplicitamente quando le tracce caption effettive di YouTube, Vimeo e Cloudflare Stream non possono essere verificate automaticamente, senza confondere la loro esistenza con la trascrizione locale e senza introdurre falsi blocchi alla pubblicazione. Test unitari su provider e versione MP4 locale, guida video e traduzioni IT/EN aggiornate; accettazione Joomla manuale distinta.

- **ISC-07 — chiusura delle verifiche automatiche inter-risorsa (22/11/2026, PR #917):** i replay idempotenti di telemetria video ora rispettano la scadenza del token provider prima di restituire risultati; le fixture verificano revoca del livello su quiz aperti (anche consegna e storico risposte), download protetti GET/HEAD/Range/PDF nella stessa sessione HTTP e ripristino dei permessi, oltre alle regressioni pregresse su revoca delle sessioni video. Le autorizzazioni vengono rivalidate lato server per ciascuna richiesta; nessuna revoca istantanea dei token già emessi da terze parti è implicata. I collaudi manuali Joomla restano separati.

- **ISC-07 — invalidazione server delle sessioni video alla revoca (22/11/2026, PR #915):** sospensione e cancellazione dell'iscrizione eliminano le sessioni player persistenti nella stessa transazione auditata che aggiorna lo stato, senza toccare progressi, attestati e storico. Nuovi test Joomla verificano la rimozione delle sessioni in entrambi i flussi; il controllo autorizzazioni sulle singole richieste resta obbligatorio. Token eventualmente già rilasciati dai provider remoti non sono revocati attraverso questa tabella; nessuna accettazione manuale dichiarata.

- **ISC-07 — revoca iscrizione durante sessione video (22/11/2026, PR #913):** aggiunta regressione Joomla realistica sulle sessioni già aperte: sospensione e cancellazione devono bloccare nuovo playback, replay idempotente e nuova telemetria; progressi e stato del player conservati e recuperabili dopo il ripristino. La prova non implica collaudo Joomla manuale né chiusura generale di ISC-07.

- **DOC-10 — evidenza candidata vincolata (22/11/2026, PR #911):** il workflow di release genera un record JSON verificabile che lega commit, versione, ZIP Joomla interno, checksum SHA-256, feed XML e bozza delle note; verifica nuovamente i byte prima della pubblicazione autorizzata. Test negativi su checksum e record alterati, guida aggiornata. Nessuna release pubblicata, nessun criterio DOC-10 promosso, accettazione Joomla ancora da eseguire.

- **CAT-04 — Finder accesso pubblico (22/11/2026, PR #908):** Smart Search ora richiede contemporaneamente accesso pubblico a catalogo e contenuto; test Joomla di transizione ACL e rimozione dall'indice, con fix del passaggio per riferimento a `updateObject()` su PHP 8.4. Le schede senza immagine valida usano `twitter:card=summary`. Preservati canonical non doppiamente escapati, header robots e breadcrumb della PR #907. Requisito già implementato 5/5: nessun aumento percentuale o collaudo Joomla attribuito.

- **0.64.22-dev — CAT-04, private indexing e breadcrumb (22/11/2026, PR #907):** esteso `X-Robots-Tag: noindex, nofollow` a tutte le rotte personali, didattiche e di modifica, con header coerente alle viste corso/categoria/percorso quando non pubblicamente indicizzabili. Il controllo automatico censisce viste private e contratti SEO pubblici; le schede corso/percorso completano inoltre il breadcrumb nativo senza duplicare una voce di menu diretta. Corretto anche il routing canonical/Open Graph affinché non riutilizzi URL già codificati per XHTML, evitando il doppio escaping di `&amp;`. Aggiunti test PHP per canonical, metadati social/immagini e breadcrumb e test HTTP per le varianti SEF/IT/EN, senza modificare permessi o contenuti. Con le regressioni sorgente, PHP e HTTP, l'audit riclassifica `robots_security` e `seo_combinations` come implementati: CAT-04 5/5 sul piano software, 61,92% sviluppo globale minimo (485 implemented, 15 missing, 257 unverifiable). I collaudi manuali Joomla, le configurazioni reali di Finder e le estensioni terze restano separati; nessuna accettazione è attribuita.

- **CAT-04 — protezione indicizzazione editor docente (22/11/2026, PR #905):** la vista privata `teacheredit` aggiunge `X-Robots-Tag: noindex, nofollow` e meta robots coerenti, mantenendo `Cache-Control: private, no-store`. La scheda pubblica `teacher` resta invariata. Test di regressione nel preflight; accettazione Joomla e gate SEO/Finder complessivo ancora aperti, nessun criterio funzionale promosso.

- **DOC-10 — note preparatorie del rilascio (22/11/2026, PR #904):** redatta una bozza controllata per la candidata 1.0.0 che separa funzioni in perimetro, compatibilità ancora da convalidare, limitazioni note e riferimenti verificabili all'artefatto con SHA-256 interno. Aggiunto controllo di struttura/versioni nella CI; nessuna release stabile pubblicata né accettazione manuale dichiarata. Lo stato DOC-10 e la percentuale globale restano invariati fino all'audit finale.

- **LCM-02 — toolbar editor corso (#793, PR #903, 22/11/2026):** il pulsante di applicazione usa l'azione Joomla `apply` per salvare senza uscire, distinta da `Salva & Chiudi` e `Salva e apri programma`. Aggiunta verifica statica, accettazione manuale pendente; nessun criterio funzionale incrementato.

- **DOC-04 — audit evidenze tecniche (22/11/2026):** riclassificati due criteri implementati dopo [PR #901](https://github.com/jeckodevelopment/jd_learn/pull/901): contratti plugin/database e procedure tecniche riproducibili, con manifest, API, DDL e link verificati in preflight. Il registro ora contiene **483 implemented, 15 missing e 259 unverifiable**; sviluppo globale minimo **61,73%** (+0,23 punti), macroarea delivery **45,00%**. DOC-04 resta parziale (3/4) e il collaudo manuale non eseguito.

- **DOC-04 — riferimento tecnico 0.64.21-dev (22/11/2026):** aggiunta la guida versionata su package e child ZIP, contratti provider/video, database, upgrade, task, troubleshooting e procedure riproducibili; nuovo test di drift eseguito dal preflight. La classificazione del registro funzionale resta in attesa di audit della nuova evidenza; nessuna modifica a runtime, schema o manual acceptance.

- **CAT-01 — chiusura implementativa (22/11/2026):** riallineati matrice e conteggi a cinque criteri software già `implemented`, con fonti e test esistenti. Stato sviluppo `Completata`; accettazione Joomla `Parziale` soltanto per conferma precedente circoscritta, collaudo integrale catalogo ancora aperto. Aggiunta regressione di tracciabilità; 33 requisiti completi nello sviluppo, 61,50% globale invariato. Nessuna modifica runtime.

- **LES-01 / STU-04 — chiusura implementativa (22/11/2026):** riconciliati rispettivamente 4/4 e 3/3 criteri software già `implemented` nel registro funzionale; chiusura della sola implementazione con la verifica manuale Joomla conservata a `Non eseguita`. Test di tracciabilità aggiunto e conteggio requisiti completati nello sviluppo aggiornato a 32. Nessun nuovo codice runtime né incremento percentuale globale, che rimane al 61,50%.

- **CAT-02 — CHIUSURA IMPLEMENTATIVA (21/11/2026):** riconciliati i cinque criteri software già `implemented` (presentazione, docenti, durata, azioni di accesso e riepilogo regole/attestati), comprese le correzioni testate #893 e #895. La matrice distingue `Completata` nello sviluppo da accettazione manuale Joomla `Non eseguita`; progressi globali e conteggio criteri invariati al 61,50%. Nessuna nuova funzione runtime né ampliamento del perimetro 1.0.0.

- **CAT-02 (21/11/2026):** anteprime pubbliche con dati storici di calendario malformati rifiutate con HTTP 404, in modo coerente con l'outline già protetto. La lettura non divulga corpo della lezione né produce errori applicativi; aggiunta regressione nella suite integrativa Joomla. Nessun criterio promosso né variazione della percentuale di sviluppo.

- **CAT-02 (21/11/2026):** la scheda corso mostra il collegamento di anteprima pubblica solo per lezioni testuali espli…28330 tokens truncated…rimenti a corsi, percorsi, profili docente e domande, con ricollocazione esplicita verso categorie autorizzate della stessa sezione.
- Aggiornamento atomico del solo riferimento categoria; versioni didattiche, iscrizioni, progressi e risultati restano invariati. Se Finder è attivo, i corsi spostati vengono reindicizzati.

## 0.41.69-dev

- Aggiunge un filtro accessibile per titolo o ID ai selettori delle associazioni multilingua dei corsi, utile nei gruppi editoriali numerosi.
- Mantiene l’elenco autorizzato, il limite esplicito di 2.000 corsi e la convalida server di lingua, ACL, checkout e appartenenza al gruppo.
- Corregge la guida e le stringhe editoriali: le associazioni dei corsi pubblicati sono modificabili dalla PR #223; programmi, iscrizioni e progressi restano invariati.
- Mantiene l'elenco autorizzato, il limite esplicito di 2.000 corsi e la convalida server di lingua, ACL, checkout e appartenenza al gruppo.

## 0.41.68-dev

- Abilita i selettori nativi delle associazioni per corsi in bozza valida e pubblicati con versione live.
- Consente di collegare, staccare e ripristinare traduzioni senza cambiare versioni didattiche, iscrizioni o progressi; ACL, checkout e coerenza delle lingue restano verificati.
- Aggiorna test automatici, documentazione multilingua e collaudi manuali AC-20/AC-48. Accettazione Joomla manuale pendente.

## 0.41.67-dev

- Registra i corsi come contenuto taggabile Joomla con type alias `com_jlms.course`, content type UCM e mapping dei campi standard.
- Aggiunge il campo Tag nativo nell’editor corso; salva le associazioni, mantiene i tag nella duplicazione e collega le viste `com_tags` ai filtri già disponibili nel catalogo.
- Aggiorna la documentazione e il testbook con i comportamenti manuali per AC-19 e AC-64. Integrata nella PR #222 in 0.41.67-dev. Accettazione Joomla manuale ancora da eseguire.

## 0.41.66-dev

- Rimuove dalla consegna degli allegati la dipendenza opzionale da Nginx introdotta nella PR #219. I materiali privati vengono trasmessi dal componente PHP dopo i controlli Joomla e di integrità; non occorre configurare moduli o location specifiche del web server.
- Aggiorna la documentazione e le prove manuali per verificare download, anteprima, richieste Range/HEAD e revoca dell’accesso in un ambiente Joomla standard.

## 0.41.64-dev

- La gestione Materiali consente di collegare un asset privato esistente ai materiali del corso o a un’altra lezione della stessa versione in bozza, senza duplicare il file.
- Le associazioni ereditano titolo, descrizione e finestra di disponibilità del sorgente; il riuso ripetuto nello stesso ambito viene rifiutato. Le sostituzioni continuano a creare asset immutabili e le versioni pubblicate restano inalterate.

## 0.41.63-dev

- Le FK verso categorie Joomla impediscono la cancellazione permanente di categorie ancora usate da corsi, percorsi, docenti o domande.
- Il cestinamento e il ripristino restano reversibili e non cancellano corsi o storico; la visibilità segue lo stato della categoria.

## 0.41.62-dev

- Aggiunge filtri docente e percorso nel catalogo e nelle viste categoria; opzioni e risultati sono limitati a schede e profili accessibili all’utente.
- Filtri componibili con tag, difficoltà, durata, ricerca, ordine, vista griglia/elenco e paginazione. Gli ID non validi non allargano i risultati.

## 0.41.61-dev

- Consente di passare dalla griglia all’elenco nel catalogo corsi e nella pagina di una categoria; selezione tramite filtro allowlist e mantenuta nell’URL insieme agli altri filtri.
- La vista elenco si adatta agli schermi stretti e usa le stesse schede e gli stessi risultati autorizzati della griglia.

## 0.41.60-dev

- Aggiunge il filtro per tag Joomla nel catalogo e nelle pagine categoria, combinabile con difficoltà, durata, ricerca e ordinamento.
- Le opzioni mostrano soltanto tag pubblicati/accessibili associati a corsi visibili; il filtro mantiene il ramo categoria e non rivela corsi riservati.

## 0.41.59-dev

- Aggiunge filtri pubblici per difficoltà e fasce di durata stimata al catalogo e alla lista corsi delle categorie; ricerca, ordine, categoria e paginazione si combinano.
- I valori inviati sono limitati a opzioni previste; i filtri leggono solo i metadati promozionali del corso.
- Collaudo Joomla: vedere [testbook](docs/QA_TESTBOOK.md#imp-07--filtri-di-difficolta-e-durata-del-catalogo).

## 0.41.58-dev

- Genera segmenti Joomla ID-alias per corsi, categorie e percorsi; conserva il parsing degli URL numerici storici e usa query parametrizzate.
- Il canonical delle viste pubbliche indica l’URL SEF con alias o il menu nativo dedicato; gli ID distinguono alias ripetuti tra lingue e contenitori.
- Genera segmenti Joomla nel formato ID-alias per corsi, categorie e percorsi; mantiene il parsing degli URL numerici esistenti e usa il database Joomla con parametri associati.
- Il canonical delle viste pubbliche risolve al percorso SEF con alias. Restano gli ID per disambiguare alias ripetuti tra lingue e contenitori.

## 0.41.57-dev

- Aggiunge canonical URL e metadati Open Graph/Twitter per schede corso, categorie e percorsi visibili agli ospiti; per le schede corso usa titolo/descrizione SEO e immagine promozionale locale già configurati.
- Le pagine con accesso catalogo/contenuto non disponibile agli ospiti e le viste percorso autenticate ricevono `noindex, nofollow`; le immagini social puntano a media locali.

## 0.41.56-dev

- Aggiunge ricerca case-insensitive su titolo e sommario promozionale, ordinamento per più recenti o titolo, anche nella vista categoria.
- La ricerca usa parametri SQL associati, mantiene il perimetro di accesso e non interroga programma, lezioni o dati personali; i controlli sono tradotti IT/EN e accessibili da tastiera.

## 0.41.55-dev

- Integrato il plugin Finder `plg_finder_jlms`: indice limitato a titolo e sommario delle schede pubbliche idonee, con lingua/categorie e aggiornamento al cambio di corso o categoria.
- Esclusi contenuti non pubblicati, programmati, riservati, senza versione attiva o collocati in categorie non pubbliche. Nessun programma, lezione, media, dato personale o campo privato entra nell’indice.

## 0.41.54-dev

- Aggiunta attività Joomla Scheduler `jlms.materials.cleanup`: elimina in batch limitato asset locali senza riferimenti, più vecchi di 24 ore, e i relativi blob privati. I riferimenti a lezioni, allegati, attestati e job sono esclusi; le sostituzioni immutabili restano conservate.
- L’attività è disponibile nel plugin `plg_task_jlms`, ma va pianificata dall’amministratore. Non viene creata automaticamente all’installazione.

## 0.41.53-dev

- L’avvio autorizzato di una nuova sessione elimina fino a 250 sessioni video scadute usando l’indice di scadenza; le sessioni attive non vengono toccate. La pulizia è opportunistica e non sostituisce un’attività periodica sul sito inattivo.
- Aggiunta prova d’integrazione Joomla per la rimozione di una riga scaduta. Nessuna modifica a progresso, accessi o provider.

## 0.41.52-dev

- Collaudo Joomla pendente: ripresa, pausa/seek, errore transitorio e permanente, nessun completamento automatico. [Testbook](docs/QA_TESTBOOK.md#pr-196-integrata--retry-del-progresso-audio).
- La vista Banca domande mostra i filtri Ricerca, Categoria, Stato e Lingua; consente combinazioni e mostra l’intestazione Azioni/Actions.
- Aggiunge in aula un comando tradotto e accessibile per mostrare/nascondere il programma didattico sotto 48rem; desktop mantiene l’indice visibile. Senza JavaScript il programma resta disponibile.

## 0.41.51-dev

- Aggiunge stato “Salvataggio attività…” e un singolo retry dopo errore di rete/timeout o risposta HTTP 408, 429 o 5xx; timeout per richiesta 8 secondi e pausa 500 ms.
- Riutilizza la stessa chiave di idempotenza nelle due richieste; gli errori di autorizzazione e gli altri 4xx non vengono ritentati. Nessuna modalità offline o retry continuo.

## 0.41.50-dev

- L’apertura esplicita di una lezione accessibile registra lo stato “in corso” e la destinazione Riprendi tramite POST con token Joomla. Il GET dell’aula resta senza scritture.

## 0.41.49-dev

- Aggiunta una soglia facoltativa per ogni lezione video: campo vuoto eredita quella della versione, valore impostato prevale per la singola lezione.
- La soglia è salvata nei parametri della lezione, inclusa nel confronto del programma, validata al salvataggio/pubblicazione e usata nel calcolo di completamento. Le versioni assegnate restano immutabili.

## 0.41.48-dev

- Nell’aula aggiunge **Apri nel browser** per PDF e immagini JPEG/PNG/WebP, mantenendo il download separato. L’endpoint applica nuovamente accesso all’iscrizione, disponibilità e relazioni del materiale e ammette solo i MIME passivi consentiti.
- La visualizzazione resta read-only: non cambia iscrizione, progresso o completamento. Gli altri formati continuano a essere scaricabili ma non sono serviti inline.

## 0.41.47-dev

- Estende IMP-03 alle lezioni documento/audio: mostra allegati di corso e lezione pronti, rispetta stato e finestre di pubblicazione e rivalida ACL prima della consegna. PDF, immagini e testo consentiti possono aprirsi inline; altri documenti restano download. MP3/OGG sono riprodotti con il player HTML5 nativo.
- La preview non crea iscrizioni, sessioni, tentativi o progressi. Le interazioni quiz restano fuori da questa preview.

## 0.41.46-dev

- Aggiunge descrittori video in sola lettura nella preview amministrativa, con autorizzazione editoriale rivalidata e consegna HTML5 locale protetta. Il player non crea sessioni, non invia telemetria e non salva progressi o tentativi.
- Aggiorna i messaggi IT/EN per distinguere la riproduzione video dalle attività non simulate (documenti, audio e quiz).

## 0.41.45-dev

- Le azioni principali del programma sono disponibili nella toolbar nativa, con URL contestuali al corso e visibilità condizionata ai permessi già verificati.
- Il pannello laterale separa visivamente moduli, moduli di form e comandi, migliorando spaziatura e leggibilità sui viewport stretti.

## 0.41.44-dev

- Risolve issue #154: un nuovo corso eredita il fuso impostato nella configurazione globale del sito Joomla. L’autore può scegliere e conservare un fuso diverso; i corsi già esistenti non vengono reinterpretati.

## 0.41.43-dev

- La preview editoriale consente di simulare viewing access level Joomla e distingue visibilità di catalogo, accesso ai contenuti e requisito combinato. La simulazione è read-only e non modifica identità, iscrizioni, corso o progressi.
- Aggiunte traduzioni IT/EN e verifiche HTTP/integrazione per accessi misti, autorizzazione editor e assenza di mutazioni.

## 0.41.42-dev

- Estende il workflow Joomla JD Learn con archiviazione e ripristino del corso pubblicato. L’archivio sparisce dal catalogo e non ammette nuove iscrizioni.
- Versione didattica, iscrizioni esistenti e accesso degli studenti già ammessi sono preservati; il ripristino riporta online la stessa versione.
- Upgrade del workflow idempotente; prove Joomla d’integrazione per tra…13233 tokens truncated…e.admin sul relativo asset. Le modifiche vengono salvate dal controller com_config di Joomla.
- I salvataggi editoriali conservano le regole; grant, deny, ereditarietà, CSRF e scope verificati sul percorso HTTP nativo.

## 0.29.0-dev

- Applica il requisito della descrizione estesa alla prima pubblicazione. Rifiuta testo assente o composto da soli spazi e markup vuoto, indicando il campo da completare.
- Le bozze esistenti richiedono il completamento della descrizione. Le versioni già pubblicate e i ritiri/ripubblicazioni conservano i dati congelati.

## 0.28.0-dev

- Il Programma apre l’anteprima della versione selezionata. L’editor può consultare moduli e testo delle lezioni senza iscrizioni, riproduzione video, tentativi o progressi.

## 0.27.2-dev

- Crea l’iframe con URL e origine espliciti e attende la navigazione prima di collegare l’SDK. Il referrer dell’iframe contiene solo l’origine del sito.

## 0.27.1-dev

- Ripulisce il caricamento SDK fallito, consente un nuovo tentativo e distingue blocchi CSP, script indisponibile, video non incorporabile e identificazione del sito mancante.

## 0.27.0-dev

- Il player appare all’apertura della lezione secondo la politica configurata dal gestore. Rimangono i controlli di riproduzione del player.
- La precedente modalità esplicita richiede una scelta nelle opzioni. Sessione, modulo e provider hanno errori distinti.

## 0.26.3-dev

- Attende i metadati di YouTube prima di valutare la durata e registrare progressi. Mostra un messaggio distinto se il server rifiuta l’accesso al player.

## 0.26.2-dev

- Stato di configurazione dei quattro provider nel form lezione e accesso alle impostazioni native per operatori autorizzati.
- Messaggi specifici per sorgenti non valide, provider non registrati e rifiuti del servizio Cloudflare Stream.

## 0.26.1-dev

- Il workflow verifica il permesso di cambio stato sul singolo corso, con ereditarietà dalla categoria. Prova di prima pubblicazione HTTP con un operatore senza permesso globale.

## 0.26.0-dev

- Limite di 500 caratteri per descrizioni brevi nuove o modificate, senza troncamento dei testi preesistenti.
- Alias duplicati rilevati dopo normalizzazione, con messaggio specifico per categoria e lingua.
- Prove native e HTTP per i limiti, la conservazione dei dati e i messaggi del modulo.

## 0.25.0-dev

- Elenco corsi con scope ACL nativo per-record prima di paginazione/totali, cache coerente dopo revoca e nessun filtro basato sul solo autore.
- Nuovo corso consentito anche ai delegati categoriali; selettore Category esteso con scope e conservazione della categoria reale, cestino rifiutato.
- Permessi effettivi, opzioni native autorizzate, checkout altrui in sola lettura ed errori copertina specifici; modalità avvio documentate.
- Nuove prove native/HTTP/reinstall, guide e matrice aggiornate; esiti nella PR. Schema41tabelle/58FK invariato; M01 e integrazioni core ancora parziali.

## 0.24.0-dev

- Campi calendario/fuso nativi: pubblicazione e fruizione, UTC, intervalli e DST senza normalizzazione silenziosa.
- Snapshot delle ultime date alla pubblicazione e assegnazione della finestra alla prima edizione; date pubblicate immutabili, vecchi client/snapshot conservati.
- Scheda con fuso/offset e disponibilità corrente del comando di avvio; politica dei quiz già aperti invariata. Test dominio/Joomla/HTTP/reinstall e guide aggiornati, esiti nella PR del build. Schema41tabelle/58FK invariato.

## 0.23.0-dev

- Profili docente con MVC/Form/Table Joomla, categorie/asset, ACL dedicata e revisioni; bio testuale, immagine/alt, sito e account facoltativo senza gruppi aggiunti.
- Selezione multipla nei corsi in bozza; snapshot ordinato, pubblicazione validata e visibilità corrente/storica su profili e categorie.
- Prove native/HTTP/upgrade e guide/IT-EN/override; esiti nella PR del build. Schema41tabelle/58FK invariato. Calendario, directory pubblica standalone, associazioni multilingua dei docenti e selettore ricercabile avanzato ancora pendenti.

## 0.22.0-dev

- Media field nativo per copertina pubblica locale, alt obbligatorio o decorazione esplicita; validazione path/MIME/dimensioni e confini filesystem.
- Tab metadati con titolo/descrizione SEO facoltativi, congelati nella versione e applicati alla head nativa soltanto dopo autorizzazione.
- Compatibilità degli snapshot0.21 e test di upgrade reale; schema41tabelle/58FK invariato. Docenti, calendario, provider media remoti e asset versionati ancora pendenti.
- Corretto avvio automatico concorrente: il lock dell’edizione è la prima lettura transazionale, prima dello snapshot MySQL/MariaDB; identità e disponibilità aggiornate dopo l’attesa. Test deterministico con un’iscrizione concorrente inserita durante il blocco.
- Prove servizio/HTTP e regressioni: esiti nella PR del build. Nessuna accettazione completa della fase dedotta dai test.

## 0.21.0-dev

- Schede native editor e nuovi campi di presentazione, filtrati/tipizzati e conservati senza accettare JSON grezzo.
- Snapshot degli ultimi dati alla pubblicazione; scheda autorizzata con nuove regioni CSS. Versioni storiche non modificate e liste leggere.
- Piano M01–M12 più differitoM13, con assegnazione verificata di tutti i210ID; non dichiarazione di completamento.
- Nuove prove di persistenza, autorizzazione, XSS, input invalidi, snapshot e upgrade; risultati da registrare. Schema41tabelle/58FK invariato.

## 0.20.1-dev

- Priorità0 per il blocco segnalato nel collaudo utente; import CSV rinviato fino alla verifica del flusso essenziale. Nessuna diagnosi del sito dedotta dalla CI.
- Collegamento programma/pubblicazione dall’editor, istruzioni corrette e diagnostica di versione, permessi, plugin Publishing e transizioni mancanti.
- Nuova prova HTTP di creazione e prima pubblicazione, rifiuto programma vuoto/plugin disabilitato e replay senza duplicare l’edizione. Prima CI41349160121:13asserzioni HTTP per ambiente e suite completa riuscite. Chiarimento successivo della voce nell’elenco corsi nella PR22; riscontro sul sito pendente.
- Schema invariato, quattro provider base conservati, nessun bypass del workflow o dell’immutabilità.

## 0.20.0-dev

- Preassegnazione manuale esplicita senza livelli correnti, con avviso e conferma; default di ammissione invariato.
- Assegnazione distinta dalla fruizione: nessun gruppo aggiunto, stessi controlli runtime, disponibilità editoriale obbligatoria.
- Opt-in vincolato all’anteprima/hash e registrato nel log Joomla; compatibilità degli hash standard0.19 preservata.
- Nessuna modifica allo schema41tabelle/58FK; prove negative, concorrenza, grant/revoca e conservazione superate nella CI41319974680 (37servizio/18HTTP/4conservazione per ambiente). CSV e accettazione completa ancora pendenti.

## 0.19.0-dev

- Iscrizione manuale singola alla versione pubblicata corrente e all’edizione predefinita, con controlli freschi su operatore e destinatario.
- Anteprima/conferma/motivo, CSRF, receipt idempotente e audit core atomico; nessuna assegnazione di gruppi o duplicazione/riattivazione implicita.
- Lock dell’edizione condiviso con Inizia, capienza e subject risolti in transazione; nessuna email automatica.
- Schema additivo41tabelle/58FK; prove runtime/HTTP/concorrenza/audit/upgrade predisposte, esiti effettivi nelle Actions. Import CSV, approvazioni e gestione completa restano pendenti.

## 0.18.0-dev

- Sospensione e riattivazione delle iscrizioni con anteprima aggiornata, motivo/conferma e permessi correnti per corso.
- Eventi append-only e Action Logs atomici; replay idempotenti e lock/CAS condivisi con i writer didattici.
- Progressi, completamenti, risposte e timer conservati; nessuna assegnazione di gruppi o proroga delle finestre.
- Schema additivo40tabelle/57FK; test runtime/HTTP/concorrenza/audit/upgrade predisposti, esiti effettivi nelle Actions. Creazione manuale, annullamenti e gestione completa ancora pendenti.

## 0.17.0-dev

- Elenco amministrativo degli iscritti per corso con permessi nativi dedicati e aggiornati su ogni lettura.
- Filtri versione/utente/stato/avanzamento, paginazione nativa e date UTC; nessuna mutazione o assegnazione di gruppi.
- Stato iscrizione distinto dal completamento; dati minimizzati e nomi escapati, viste native e override documentati.
- Nessuna modifica allo schema; prove ACL/runtime/HTTP/conservazione predisposte, esiti effettivi nelle Actions. Gestione con audit, report completi ed export restano da implementare.

## 0.16.0-dev

- Area personale del solo utente autenticato con storico paginato, filtri nativi e gruppi didattici separati dalla disponibilità corrente.
- Storico e titolo congelato conservati dopo revoca o scadenza; nessuna lezione/risorsa/risposta nel riepilogo.
- Riprendi/Rivedi in lettura con nuova autorizzazione, ultima attività valida e lingua originale, senza iscrizioni o tentativi automatici.
- MVC/menu/form/override e ID CSS nativi; intestazioni private e noindex. Nessuna nuova tabella; test runtime/HTTP/upgrade predisposti, esiti effettivi nelle Actions.
- Attestati, attività dettagliate e gestione amministrativa delle iscrizioni restano da implementare.

## 0.15.0-dev

- Viste pubbliche categorie e categoria con figli/corsi paginati e ID CSS stabili per override nativi.
- Filtro corrente di stato/lingua/accesso su ogni antenato e sezione; nessun conteggio di rami nascosti.
- Tipo nativo course.category nel gestore Associazioni e collegamenti lingua pubblici, menu/Pathway e SEF.
- Nessuna nuova tabella; test lifecycle/HTTP/upgrade predisposti, esiti effettivi nelle Actions. Rimozione con dipendenze e SEO completo restano da implementare.

## 0.14.0-dev

- Associazioni dei corsi in bozza tramite AdminModel, tabella e contratto nativi Joomla; campi per lingua con ACL e checkout dei target.
- Integrazione con gestore Associazioni, Language Filter e mod_languages; schede tradotte filtrate per visibilità corrente, senza trasferire progressi.
- Gruppi pubblicati protetti, input manomessi e appropriazione di collegamenti rifiutati; nessuna modifica allo schema39tabelle/56FK.

## 0.13.0-dev

- Proroghe dei tentativi aperti con timer, anteprima/conferma/motivo, autorizzazioni native per corso e Action Logs atomici.
- Deadline effettiva distinta dallo snapshot originario: storia append-only, nessuna modifica alle risposte o alla loro revisione; limite48ore e nessuna riapertura dopo scadenza/consegna.
- Stato studente compatto e sincronizzazione del timer anche senza risposte cambiate; selezioni locali conservate e avvisi riallineati alla proroga.
- Schema additivo39tabelle/56FK. Verifiche runtime/HTTP/client/concorrenza e aggiornamento dalla0.12 predisposti; esiti effettivi nelle Actions.
- Rivalutazioni, attestati/anomalie, integrazioni complete e certificazioni di produzione restano da completare.

## 0.12.0-dev

- Annullamento dei tentativi con anteprima d’impatto, conferma e motivo; restituzione esplicita del consumo e numeri storici mai riutilizzati.
- Evidenze originarie conservate, risultati/completamento ricalcolati sui tentativi validi, annullamenti distinti dallo storico ancora valido.
- Audit Action Logs e ledger nella transazione; anteprime obsolete e replay incompatibili rifiutati. Mutazioni dello studente bloccate sul tentativo annullato.
- Guardie per attestati, revisioni d’esito e storici oltre10.000tentativi; questi casi richiedono flussi dedicati successivi.
- Test runtime/HTTP/concorrenza/upgrade predisposti; esiti effettivi nelle Actions. Nessuna modifica allo schema38tabelle/55FK.

## 0.11.0-dev

- Autorizzazione e ritiro del tempo aggiuntivo per iscrizione/quiz, con backend MVC/form nativi, ACL per corso, motivazione e revisioni append-only.
- Durata individuale congelata all’avvio; tentativi già aperti/conclusi immutabili, anche durante revoche o aumenti successivi. Compatibilità con snapshot0.10.
- Action Logs Joomla con dati minimi e verifica atomica della registrazione; nessun invio email dentro la transazione.
- Avvisi a cinque minuti e a un minuto in regione accessibile separata dal salvataggio. Riepilogo distinto fra tempo attuale e prossimo tentativo.
- Schema additivo:38tabelle/55FK. Collaudi predisposti per aggiornamento0.10→0.11 con tentativi preesistenti, ACL/audit/deadline, HTTP e conservazione. Risultati effettivi nelle Actions della PR.
- Rivalutazioni, proroghe durante un tentativo, privacy completa, carico e certificazione accessibilità restano da completare.

## 0.10.0-dev

- Pubblicazione di quiz con pool congelato e snapshot privati/pubblici per ogni tentativo; estrazione e ordine stabili alla ripresa.
- Avvio condiviso fra schede, salvataggi CAS, UUID idempotenti, consegna e scoring esatto lato server, migliore risultato e completamento una sola volta.
- Timer server, chiusura sulle sole risposte salvate e plugin base Joomla Scheduler `task/jlms`, routine `jlms.quiz.expire` a lotti limitati.
- Viste studenti con override/ID CSS, task JSON con CSRF/accesso corrente e feedback protetto; autosave JavaScript ogni20secondi con retry immutabili.
- Test runtime/HTTP/concorrenza/upgrade predisposti; vedere Actions della PR per l’esito effettivo. Tempi aggiuntivi, rivalutazione, collaudo browser/carico e integrazioni complete restano da implementare.

## 0.9.0-dev

- Banca domande con categorie e asset Joomla, lingua, stato, editor/subform e checkout/checkin nativi.
- Scelta singola, vero/falso e multipla: validazione, chiavi di correzione separate e nuove revisioni immutabili a ogni salvataggio.
- Quiz nelle bozze: composizione per revisioni esplicite, punti, selezione/estrazione configurata, soglia esatta, timer/tentativi/intervallo/feedback e cancellazione con dipendenze.
- ACL su corso e banca, revisione aggregata, confini delle risposte corrette e guide/override aggiornati.
- Tentativi, estrazione runtime, autosave, valutazione, feedback studente e pubblicazione dei quiz restano chiusi fino all'incremento successivo.

## 0.8.0-dev

- HTML5 con upload MP4/H.264/AAC per lezione, durata/codec rilevati da ffprobe e asset privati immutabili.
- Quarantena e rescan con policy antivirus condivisa; nessuna assegnazione arbitraria di asset o sostituzione di video pubblicati.
- Consegna GET/HEAD/Range con accesso Joomla corrente, PHP limitato a64MiB oppure offload Nginx interno, senza fallback pubblico.
- Player nativo con progressi comuni e nessuna dipendenza dal consenso ai provider esterni; nuove regioni admin documentate.
- Verifica HTTP con ffprobe e Nginx reali; browser decoder, carico, altri codec/storage e cleanup ancora da completare.

## 0.7.0-dev

- Cloudflare Stream opt-in in modalità API: segreti server via riferimenti ambiente, verifica remota di privacy/account/dominio/origini e token temporanei senza download.
- Scadenza limitata dalle finestre didattiche note; rinnovo con nuovo controllo Joomla, generazione per sessione e conservazione progressi/posizione.
- Chiamate provider fuori dai lock di scrittura e nuova autorizzazione prima della consegna; nessuna chiamata API durante i salvataggi del progresso.
- Adapter SDK Stream, messaggi di rinnovo e test API/SDK simulati, accesso revocato durante risposta e upgrade dalla0.6.
- Firma locale, HTML5, diagnostica autonoma, cache e collaudo reale provider/carico restano da completare.

## 0.6.0-dev

- Player YouTube/Vimeo opt-in tramite plugin Joomla, SDK ufficiali caricati dopo consenso e grant server.
- Pubblicazione video con durata verificata e snapshot immutabile; aula con nuove regioni CSS e materiali corso/lezione.
- Sessioni, sequenze e replay, copertura unica, budget temporale server, resume concorrente e controllo ACL corrente.
- Test dominio, integrazione Joomla/database, endpoint HTTP e mock del trasporto browser; upgrade da 0.5 con storico conservato.
- Cloudflare Stream/HTML5, metadati remoti, prove SDK reali e test di carico restano da completare.

## 0.5.0-dev

- Materiali di corso/versione e lezione: upload, metadati, ordine, sostituzione immutabile e rimozione del collegamento in bozza.
- Storage fuori webroot, allowlist e controlli MIME/firme/archivi bounded, quarantena e scansione ClamAV opzionale via socket locale.
- Download con accesso corrente, ownership/parent, SHA256, attachment/nosniff/no-store e Range/HEAD; materiali facoltativi senza credito didattico.
- Pubblicazione include hash dei materiali e richiede asset pronti; nuove regioni CSS e override documentati.
- Offload, cleanup, preview e riuso asset ancora da completare.

## 0.4.0-dev

- Iscrizione automatica/ripresa e aula per lezioni di testo, con login nativo Joomla.
- Completamento idempotente e transazioni per iscrizione, contatori obbligatori e data di conclusione separata dallo stato di accesso.
- Identità e livelli aggiornati dal core a ogni richiesta, anche dopo revoca con sessione aperta.
- Test con processi concorrenti, revoca/ripristino, ownership, CSRF e flusso HTTP studente.

## 0.3.0-dev

- Pubblicazione validata dei corsi di testo tramite workflow e plugin Publishing Joomla; transazione unica, versione immutabile, hash ed edizione iniziale.
- Catalogo paginato e scheda pubblica con programma, filtro categoria/discendenti, autorizzazioni correnti e nuovi ID CSS.
- Test integrativi workflow/veto/immutabilità/visibilità e rendering HTTP; risultati effettivi nella PR.

## 0.2.0-dev

- Aggiunti servizio applicativo DI, prima bozza didattica, editor del programma e comandi MVC nativi.
- Implementati moduli e lezioni testo/video, obbligatorietà, modifica, riordino e rimozione con controlli delle dipendenze.
- Controlli centralizzati di ACL, parent, revisione aggregata/elemento e immutabilità delle versioni pubblicate; query e transazioni brevi.
- Integrazione editor/filtro HTML core, provider dal registro estensibile e normalizzazione delle sorgenti.
- Nuovi test integrativi e HTTP del flusso completo. Nessuna pubblicazione o fruizione studenti ancora attiva.

## 0.1.0-dev

- Importate le specifiche funzionali, tecniche, sicurezza/provider, servizi/endpoint e matrici di collaudo concordate.
- Aggiunti package Joomla, libreria contratti, componente MVC, schema37tabelle/53FK e installer conservativo con verifiche dello schema trattenuto.
- Implementata gestione dei corsi in bozza con categorie, livelli, lingua, asset ACL, check-in/out e controllo delle revisioni.
- Inclusi i quattro plugin video con registrazione lazy e validazione locale delle sorgenti; riproduzione esplicitamente non disponibile.
- Aggiunte regole dominio iniziali, traduzioni, WAM, prime regioni CSS pubbliche e guida agli override.
- Predisposte build riproducibile e CI PHP8.3/8.4, MySQL8.4/MariaDB10.6, installazione/aggiornamento Joomla, test MVC e rendering HTTP.
- Pubblicazione, fruizione, quiz persistenti, attestati e integrazioni rimanenti restano nello stato documentato in IMPLEMENTATION_STATUS.md.

