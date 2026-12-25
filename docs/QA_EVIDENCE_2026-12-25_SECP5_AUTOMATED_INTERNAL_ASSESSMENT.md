# SEC-P5 — riesame automatico interno della candidata e confine di accettazione

**Decisione del titolare, 25/12/2026, 23:49 CET.** In assenza di una terza parte disponibile, Luca ha approvato l'accettazione SEC-P5 come assessment tecnico interno automatizzato, non come penetration test indipendente. Il gate di pubblicazione resta separato e invariato. Si conserva il requisito baseline storico e si esplicita il perimetro di accettazione del componente 1.0.0. Nessuna attestazione di indipendenza, conformità o approvazione GO è attribuita.

## Identificazione e verifica automatica di integrità

Controllo offline eseguito il 25/12 sulle due copie degli artefatti ufficiali GitHub; nessun accesso a servizi esterni o installazioni, nessuna nuova prova intrusiva.

| Evidenza | Riferimenti e digest verificato |
| --- | --- |
| Dev .87, esecuzione [51858436074](https://github.com/jeckodevelopment/jd_learn/actions/runs/51858436074), head `7c929ceb0d73bf7f11adc084d053aec39a949f68` | [Artefatto 17876329938](https://github.com/jeckodevelopment/jd_learn/actions/runs/51858436074/artifacts/17876329938), ZIP SHA-256 `028d457c3417795dccca41643cfc4df6c73d1cbcb262a96c7cbb7137948d4bfb`; package `7419ec1828ade521ccb82443497e09ea53e0a2ef9875bceaee254e1d8f357658`, uguale alle campagne #14/#16. |
| Candidata 1.0.0, dry-run [51817882327](https://github.com/jeckodevelopment/jd_learn/actions/runs/51817882327), source `9b110627c8f9c378e40008ba03234b415054e7be` | [Artefatto 17859824279](https://github.com/jeckodevelopment/jd_learn/actions/runs/51817882327/artifacts/17859824279), ZIP SHA-256 `5b99274ce985c2c5a4c0501e82e3fa2cd909e74ba3f64128e5974c300b1a5088`; package `7dbf1d3576fef45d98d31a6c4b8591892761bef2bb5d5c64b9fdb3ac33abd557`. |

CRC e checksum SHA-256 pubblicati 2/2 verificati. Verifica ricorsiva in memoria dei package: 13 archivi per build, 642 file in ciascun package, nessun membro duplicato negli archivi; 628/642 byte-identici, 14 differenze esclusivamente nei campi di versione dei manifest XML (13) e delle risorse Joomla JSON (1). Nessun file runtime differente, nessun membro aggiunto/rimosso. I riferimenti al commit differiscono e non si equiparano le due build formalmente: la candidata dry-run è identificata dal suo digest specifico. Il pacchetto definitivo e il bundle guide dovranno ancora essere rivalidati al gate di rilascio; nessuna pubblicazione effettuata.

## Riscontro automatizzato effettivo

[CI #2298](https://github.com/jeckodevelopment/jd_learn/actions/runs/51858436074): 6/6 job riusciti (preflight, Chromium, quattro combinazioni PHP/MySQL/MariaDB); [integrità CSV](https://github.com/jeckodevelopment/jd_learn/actions/runs/51858428277) riuscita. [Log effettivo preflight](https://github.com/jeckodevelopment/jd_learn/actions/runs/51858436074/job/160327501855): scansione statica locale 0 finding nel set di regole dichiarato; analisi stile Python 1.357 finding storici e 0 introdotti; controlli sintassi e fixture passati; 395 file PHP runtime esaminati nel gate SEC-P1; 654 entry del package nel controllo SEC-P2. Verifiche automatiche relative a integrità, policy di protezione, ruoli e privacy eseguite nella matrice; nessuna inferenza di assenza assoluta di vulnerabilità. La verifica del prodotto è cumulativa con il [riesame SECDEV-07/SEC-P5](QA_EVIDENCE_2026-12-25_SECDEV07_AC116_REVIEW.md) e le evidenze reali già registrate.

| Criterio | Riscontro nel perimetro interno |
| --- | --- |
| 01 — verifiche E2E pertinenti | Matrice automatizzata e verifiche funzionali native documentate, riferite alla build .87. |
| 02 — penetration/risk review con ambito tracciato | [Risk review interno](SEC_P5_RISK_REVIEW_1.0.0.md), evidenza aggiornata e controllo automatico di codice/pacchetti. Assessment indipendente non svolto, esplicitamente fuori dal perimetro software approvato. |
| 03 — riesame vulnerabilità e mitigazioni | [Registro SEC-P2](SEC_P2_FINDINGS_1.0.0.json) e riesame precedente: sette finding censiti, cinque mitigati nel software/CI, due verifiche deployment aperte. Non sono eliminate, né si dichiarano assenza di altri rischi o SCA integrale della piattaforma. |
| 04 — decisione motivata e registrata | Raccomandazione tecnica corrente: **nessun GO** sulla pubblicazione in questa sede. [Decisione e gate di rilascio](SEC_P5_RELEASE_DECISION_1.0.0.md) restano invariati; decisione umana finale e verifica della build definitiva distinte. |

## Risultato e limiti

SEC-P5: **Superata nel perimetro dell'assessment tecnico interno automatizzato esplicitamente approvato**. Il precedente esito parziale, i finding, le misure e i limiti sono preservati. La verifica indipendente non è eseguita; resta distinta e non è stata dichiarata positiva. La protezione di pubblicazione, il record NO-GO storico, l'obbligo di evidenza candidata, tutti i controlli di sicurezza previsti dal gate e REL-01 non sono modificati. Eventuali verifiche ancora richieste dal gate restano pendenti; la revisione del perimetro di accettazione non costituisce un'autorizzazione al rilascio.

Nessun nuovo test di carico, richiesta a terzi, scansione di host, modifica del runtime, CI o soglie. Riconciliazione software: 231/234 accettazioni (98,72%), 3 parziali, 0 non eseguiti, 0 falliti, sviluppo 100%.
