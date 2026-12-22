# SIC-01 — AC-02/49/95: isolamento incrociato degli oggetti e controlli di input

22 dicembre 2026. Joomla 6.2.2 ospitata su clone JInstant disposable, JD Learn 0.74.81-dev, [artefatto CI #2235](https://github.com/jeckodevelopment/jd_learn/actions/runs/51153438754/artifacts/17586659312), commit `d35c60c44af275e11d01d3ecbfffa31fca547cc0`, SHA-256 ZIP interno `c1e5c75428ab9932fba7e475ad4e3116e95de065c8e203d49b770c794a82e9b9`. Sessione Joomla nativa del discente sintetico titolare di entrambe le iscrizioni #1 e #3; corso, asset e quiz di prova. Nessuna modifica runtime o CI, nessun accesso a produzione o dati reali.

## AC-02 — parent/ownership e URL diretti

Il corso #2 ha un PDF privato di 1378 B, un MP4 protetto di 1313823 B e iscrizione #1, versione #2 v1/edizione #1. Il corso #4 ha l'iscrizione #3, versione #4 v1/edizione #3, quiz #6 con tentativo interno #2, Submitted 1/1. È la stessa identità Registered corrente, quindi entrambe le iscrizioni appartengono al discente. L'applicazione deve comunque verificare la relazione tra corso, versione, lezione, asset e iscrizione.

| Richiesta diretta | Iscrizione corretta | Iscrizione dello stesso titolare, ma altro corso |
| --- | --- | --- |
| attachment.download GET/HEAD, materiale #1 | 200/200; GET byte-identico, HEAD senza corpo | 404/404; nessun prefisso PDF consegnato |
| media.stream GET/HEAD, lezione #3, revisione sorgente 2 | 200/200; GET byte-identico, HEAD senza corpo | 404/404; nessun prefisso MP4 consegnato |
| quiz.state GET, lezione #6 | 200: tentativo interno #2 e domande proprie | 404: soltanto COM_JLMS_RESOURCE_NOT_FOUND e correlazione |
| quiz.start POST, lezione #6 | Il tentativo normale già eseguito nel verbale LES-02/SECDEV-03 | 404 con il token CSRF valido del titolare |
| quiz.save POST, lezione #6 e ID effettivo del tentativo | Risposta e consegna normali già eseguite nel medesimo verbale | 404 con token valido, nessuna risposta o attempt nel payload |

Dodici richieste effettive del nuovo lotto (5 accessi corretti, 7 dinieghi), tutte con Cache-Control no-store. Dopo le richieste Course enrollments mostra esattamente #1 Active, 0%, ultima attività 20:45:46.771 UTC, e #3 Active, 50%, ultima attività 22:24:29 UTC; nessuna data completamento. Quiz attempt review conserva una sola riga #1 Submitted 1/1, senza nuovo tentativo o voto. I risultati si aggiungono ai 48 controlli nativi con ruolo titolare/estraneo/ospite/sospeso/riattivato e GET/HEAD/Range [ACL-DET-04](QA_EVIDENCE_2026-12-22_ACLDET04_JINSTANT_RESOURCES.md), oltre ai controlli con tentativo reale e token distinti [HTTP-01/03](QA_EVIDENCE_2026-12-22_HTTP_AC104_JINSTANT.md): guest 401, Registered estraneo 404, né domande né token privati restituibili.

## AC-49 — matrice delle autorizzazioni

Riconciliazione cumulativa di requisiti già accettati nel perimetro:
- [ACL-DET-01](QA_EVIDENCE_2026-12-22_ACLDET01_DIRECT_SCOPE.md) e [ACL-DET-02](QA_EVIDENCE_2026-12-22_ACLDET02_FULL.md), più il [ricollaudo reale JInstant](QA_EVIDENCE_2026-12-22_ACLDET02_JINSTANT_CREDENTIALS.md): ruoli distinti, azioni per oggetto, ciclo credenziale sintetica escluso all'autore, dinieghi con token autentico.
- [ACL-DET-03](QA_EVIDENCE_0.74.38_2026-12-12.md) e [ACL-DET-04](QA_EVIDENCE_2026-12-22_ACLDET04_JINSTANT_RESOURCES.md): anteprima/visibilità distinta dall'aula, matrice risorse e accesso, controlli con ruoli ammessi ed esclusi, incluse richieste dirette.
- [HTTP-01/03 e SECDEV-04](QA_EVIDENCE_2026-12-22_HTTP_AC104_JINSTANT.md): 255 prove metodo/CSRF/dispatch, sei History, 94 dinieghi backend con token autentico e ruolo negato, ripristino 200; ulteriori verifiche sullo scope docente e sul worker in caso di revoca. Non si presume certificazione del prodotto da questi esiti.

## AC-95 — input

[LES-02 e SECDEV-03](QA_EVIDENCE_2026-12-22_LES02_SECDEV03_JINSTANT.md) documentano le prove del medesimo clone: estensione PHP con contenuto inerte respinta senza materiale, URL arbitrario provider non persistito, markup attivo inerte e collegamenti con dati fittizi filtrati, formattazione autorizzata conservata, campo website e campi di sistema protetti. Ricerca e JSON con input SQL-like respinti, CSRF confermato nel lotto HTTP. [SIC-02](QA_EVIDENCE_2026-12-21_SIC02_NATIVE_UPLOAD_DELIVERY.md) integra tipi, limiti, MIME, consegne e storage protetto. L'allowlist dei provider e la risoluzione di identificatori non arbitrari appartengono al contratto software documentato; nessun tentativo di accesso a server privati o misura di rete esterna è stato effettuato.

**Esito:** SIC-01 superato per i quattro criteri approvati nel perimetro funzionale 1.0.0, cumulativamente. Questo è collaudo funzionale con Joomla reale, non un penetration test, un assessment indipendente, una certificazione ASVS o chiusura del gate SEC-P5, che restano distinti.
