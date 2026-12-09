# CFG-05 / CFG-06 — riconciliazione della completezza 1.0.0

## Metodo e confini

La specifica funzionale, sezioni 30, 32–34, è la baseline normativa; la matrice di release determina il sottoinsieme 1.0.0, il registro canonico determina lo stato software. I mockup non costituiscono un tema grafico né evidenza di esecuzione. Non promuovere un requisito per la sola presenza di un file, un collegamento o un esito CI. Non subordinare l'implementazione software ai collaudi ambientali. La candidata finale e l'accettazione restano separate.

## CFG-05 — raccordo delle otto tavole

| Tavola | Requisiti baseline | Superfici da confrontare | Evidenza e limite |
| --- | --- | --- | --- |
| M-01 | SCR-01, SCR-02 | categories | Registro DOM UI-07; conteggi e ACL nella suite Joomla |
| M-02 | SCR-01, SCR-02 | category, courses | Contratti DOM distinti, filtri/paginazione e accesso corrente |
| M-03 | SCR-03 | course | Contratto DOM, scheda corso, programma protetto, CTA e permessi |
| M-04 | SCR-06, SCR-07, SCR-08 | classroom | Contratto DOM, progressi, materiali, errori e player; provider reali da collaudare |
| M-05 | SCR-09, SCR-10, SCR-11 | quiz | Layout presente; SCR-09–11 sono in fase 2, salvo l'eccezione amministrativa approvata QUI-02, non implicano completamento didattico quiz |
| M-06 | SCR-05, SCR-12 | dashboard, mycourses, mycertificates | Radici effettive jlms-dashboard e jlms-my-certificates-view; SCR-12 è fase 2, download/elenco essenziali restano sotto CERT-01–08. Si usa il contratto DOM corrente senza rinominare hook |
| M-07 | SCR-13, SCR-14, SCR-15, SCR-16 | editor, roster, quiz, materiali | Inventario aiuto amministrativo, guide e controlli ACL; rispetto del perimetro |
| M-08 | SCR-03, SCR-06, SCR-08, SCR-10 | course, classroom, quiz | Contratti DOM e prova Chromium; responsive, tastiera e template reali da collaudare |

Fonti normative: [specifica](specifications/Specifica_funzionale_LMS_Joomla_1.0.md), [mockup](specifications/Mockup_LMS_Joomla_1.0.pdf), [matrice requisiti/test](specifications/Matrice_requisiti_test_LMS_1.0.csv), [catalogo test](specifications/Catalogo_test_LMS_1.0.csv). Fonti correnti: [perimetro](RELEASE_SCOPE_MATRIX.md), [criteri](FUNCTIONAL_CRITERIA_1.0.0.json), [contratto DOM](FRONTEND_DOM_CONTRACTS_1.0.0.json), [guida CSS](FRONTEND_CSS.md), [aiuto amministrativo](ADMIN_HELP_COVERAGE.md), [configurazione e stati](CFG_01_04_CONFIGURATION_CONTRACT.md), [testbook](QA_TESTBOOK.md). Le viste non raffigurate seguono il contratto UI-07 e i requisiti SCR applicabili. Il registro eseguibile [CFG_05_06_RELEASE_COMPLETENESS.json](CFG_05_06_RELEASE_COMPLETENESS.json) collega anche tutte le viste effettive, campi/default, ACL, stati e casi limite ai contratti correnti. La baseline e il registro sono confrontati integralmente, inclusi i riferimenti AC; la lacuna AC-132 nel catalogo è corretta in base alla decisione RF-2026-11-08-C. Il gate non dichiara superate le verifiche di comportamento dei singoli requisiti.

## CFG-06 — raccordo delle verifiche tecniche

| Superficie | Sorgente effettiva / contratto | Verifica automatica esistente | Verifica distinta |
| --- | --- | --- | --- |
| Schema fisico | component/administrator/sql/install.mysql.utf8mb4.sql e migrazioni | tests/install-package.php; tests/sec-p3-data-inventory.py | confronto schema su installazione aggiornata e restore |
| Endpoint | [contratti HTTP](HTTP_CORE_CONTRACTS_1.0.0.md), [edge](HTTP_06_CORE_EDGE_CONTRACTS_1.0.0.md), controller effettivi | tests/http-core-contracts.py; tests/http-06-edge-acceptance.py | hosting, sessioni e configurazione reale |
| Build/installazione | tools/build.py, tools/check.py, packages/pkg_jlms.xml | .github/workflows/ci.yml, install-package.php e upgrade | installazione candidata, aggiornamento e ripristino sul sito |
| Sicurezza | [gate SEC-P1–P5](SECURITY_PRIVACY_RELEASE_GATE_1.0.0.md) | tests/sec-p1-systematic-source-gate.py; tests/sec-p2-source-gate.py; tests/sec-p3-data-inventory.py; tests/sec-p5-risk-review.py | audit candidato, hosting, risk review e pen test indipendente |
| Accessibilità | [contratto CSS](FRONTEND_CSS.md), layout e DOM | tests/frontend-dom-contracts.py; tests/frontend-dom-runtime.py | tastiera, screen reader, zoom e temi effettivi |
| Provider | [guida](VIDEO.md), plugin distribuiti | tests/provider-package-gate.py; tests/joomla-provider-lifecycle.php; tests/video-provider-errors.mjs | playback, consenso e rete dei quattro provider reali |
| Prestazioni | [progettazione tecnica](specifications/Progettazione_tecnica_esecutiva_LMS_1.0.md), [testbook](QA_TESTBOOK.md) | tests/joo05-scale.php: 500 corsi, 10.000 soggetti e 100.000 iscrizioni, EXPLAIN e paginazione su DB disposable; suite Joomla/browser | profilo 300/500 utenti HTTP, p95, errori e saturazione su infrastruttura rappresentativa; nessun benchmark reale attestato |

Il catalogo endpoint e lo schema nella cartella delle specifiche sono artefatti progettuali, non una descrizione automaticamente aggiornata del runtime. Confrontarli con i sorgenti correnti e registrare divergenze, non sovrascrivere la baseline. L'esecuzione di una suite non equivale a certificazione tecnica o assenza di vulnerabilità.

## AC-93 — accettazione separata

Su un'installazione isolata della candidata verificare manuali IT/EN, azioni e permessi, stati e casi limite, selettori/override, schermate responsive, installazione/upgrade/restore e procedure operative. Registrare build, ambiente, ruolo, scenario ed esito nel testbook. Stato: in attesa. Nessuna modifica runtime. La riconciliazione riguarda esclusivamente la completezza della tracciabilità CFG-05 e la presenza/collegamento delle verifiche CFG-06. L'esecuzione CI del candidato e il collaudo AC-93 sono distinti.

## Gate di regressione

`python3 tests/cfg05-cfg06-release-completeness.py` è eseguito da `tools/check.py`. Verifica tutti gli ID della baseline e del registro, risolve i riferimenti AC nel catalogo, controlla il perimetro dei criteri, le otto tavole normative, tutte le viste DOM distribuite e i sette ambiti tecnici. Le fixture negative rifiutano uno scenario AC mancante, una tavola assente, una vista non mappata, un gate rimosso o una prova non più invocata dalla CI. Non sostituisce le suite esistenti, la revisione semantica dei singoli requisiti o il confronto visuale AC-93 con il pacchetto installato.
