# ACL-DET-01 — Separazione delle capacità e azioni dirette fuori ambito (22 dicembre 2026)

**Esito:** Superata nel perimetro 1.0.0, collaudo funzionale cumulativo AC-49 limitatamente a ACL-DET-01. Nessuna modifica runtime, a tst o in produzione. Dati e ruoli sintetici.

## Prove di autorizzazione diretta sulla candidata

Joomla 6.2.1 installata realmente nei due ambienti disposable, pacchetto [0.74.81-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/51150100391/artifacts/17584599655), SHA-256 ZIP `c1e5c75428ab9932fba7e475ad4e3116e95de065c8e203d49b770c794a82e9b9`, PR #2235 head `ebd26bada0b6928cf32f39e24765a329707c5041`, [run 51150100391](https://github.com/jeckodevelopment/jd_learn/actions/runs/51150100391). Identità delegata autenticata via normale login Joomla: il form di A (#15) è accessibile; B (#17) è escluso dai suoi permessi. Il token CSRF valido proviene dalla propria sessione. Il form amministrativo di B è stato letto dal ruolo amministratore esclusivamente per costruire la prova esplicita di diniego. Nessuna prova su un sito esterno.

| Richiesta del delegato verso B | PHP 8.3 / MySQL 8.4 | PHP 8.4 / MariaDB 10.6 | Esito |
|---|---:|---:|---|
| GET editor del corso | 403 | 403 | Negata |
| POST programma con token valido | 403 | 403 | Negata |
| POST cestino con token valido | 403 | 403 | Negata |
| POST salvataggio con token valido e ID reale del form B | 200 dopo redirect, «Save not permitted.» | 200 dopo redirect, «Save not permitted.» | Negata |

Dopo **ciascuna** richiesta il digest dello snapshot dei record dei due corsi (ID, titolo, alias, categoria, stato, revisione, versione corrente e creatore) e delle relative versioni è uguale al digest iniziale. I log nativi documentano il caso `AC-49-cross-course-direct-actions`:

- [MySQL, job 157969714690](https://github.com/jeckodevelopment/jd_learn/actions/runs/51150100391/job/157969714690): prima/dopo `9383b6eb4569ca5771da5ddcaaa1060d37eb4880613d9f5f0ecd1609b3ea2308`.
- [MariaDB, job 157969714861](https://github.com/jeckodevelopment/jd_learn/actions/runs/51150100391/job/157969714861): prima/dopo `6f9748e3d613f01fcf912bcdaedd7bad09c9476470566d19ec64c42065d70027`.

Nei due ambienti: 77 controlli nativi dell'editor ACL superati (inclusi paginazione limitata con totale di soli record modificabili, deny esplicito, scope categoria, ownership e rollback), nove controlli HTTP delle regole native e sei del perimetro editor superati. Il primo run #51140975972 si fermava su un'asserzione testuale del salvataggio: Joomla FormController emette il proprio messaggio «Save not permitted.» dopo redirect; il nuovo test ne verifica esplicitamente il testo, l'ID del form e lo snapshot, senza confondere 200 con consenso alla mutazione.

## Riconciliazione funzionale cumulativa

- **Capacità distinte:** [prove native manuali](QA_EVIDENCE_0.74.69_2026-12-16_LATE_MATERIALS_AND_TRANSPORT.md#permessi-nativi-pubblicazione-voti-e-cancellazione) del Manager senza/con delega risultati, senza transizione e Delete; l'amministratore può pubblicare e rimuovere soltanto il duplicato previsto. [Autore delegato](QA_EVIDENCE_0.74.69_2026-12-17_DELEGATED_EDITOR.md#prova-ac-49) modifica la bozza ma non pubblica né accede a risultati/iscrizioni. [Revisore](QA_EVIDENCE_0.74.69_2026-12-18_KX_NATIVE_LOT02.md#pubblicazione-con-revisore-delegato) pubblica con capacità specifica senza acquisire report/export/rettifica. [Riepilogo ruolo e roster](QA_EVIDENCE_0.74.69_2026-12-16_MVC_AND_OVERRIDES.md) e AC-128/REP-02 confermano A accessibile, B 403.
- **Docente associato senza privilegi impliciti:** [QA-ACL-07469-ASSIGNED-TEACHER-ROLE](QA_EVIDENCE_0.74.69_2026-12-16_LOCALIZATION_ACL.md) mostra profilo/corso pubblici, ma Registered non ha accesso backend, Edit State o Delete sul corso. [CORE-04](QA_EVIDENCE_0.74.69_2026-12-19_BQN_CORE04.md#esito-integrale-core-04) documenta anche campo proprio distinto dal profilo altrui e selezioni miste respinte.
- **Azioni dirette e rollback:** quattro prove sopra completano l'evidenza diretta sul corso escluso; [corsi misti A+B](QA_EVIDENCE_0.74.69_2026-12-18_NATIVE_PREREQUISITES_AND_LEARNING_WINDOWS.md#batch-corsi-con-diniego-esplicito-di-categoria) rifiutati, A da solo autorizzato e B immutato. [Elenco iscritti non delegato](QA_EVIDENCE_0.74.69_2026-12-19_BQN_DEPENDENCIES.md#acl-det-01-elenco-iscritti) URL nativo 403 senza contenuto per editor non autorizzato. Il discente proprietario e l'estraneo sono distinti nei collaudi [CERT-05](QA_EVIDENCE_CERTIFICATE_ADMIN_INTEGRITY_2026-12-13.md#download-del-discente-e-protezione-del-file) (PDF proprietario GET/HEAD 200, altro Registered 404, guest 401) e [CORE-12](QA_EVIDENCE_2026-12-21_CORE12_MEDIA_PROVIDER_BOUNDARY.md) (media protetti GET/HEAD/Range 200/200/206 per titolare, 404 estraneo, 401 ospite, 403 sospeso).
- **Funzioni avanzate:** report/export e rettifiche amministrative avanzate restano fuori perimetro secondo [RELEASE_SCOPE_MATRIX.md](RELEASE_SCOPE_MATRIX.md). L'accettazione non attesta funzionalità differite né il requisito distinto ACL-DET-04.

Sono riutilizzate le 18 prove manuali pregresse ACL-DET-01 registrate nel ledger, insieme ai riscontri nativi indicati; il nuovo run non sostituisce le prove manuali pregresse. Sono documentati i quattro criteri software `distinct_permissions`, `teacher_is_not_admin`, `direct_actions`, `advanced_deferred`. Nessuna certificazione di pentest, accessibilità o accettazione di altri requisiti derivata dalla CI.
