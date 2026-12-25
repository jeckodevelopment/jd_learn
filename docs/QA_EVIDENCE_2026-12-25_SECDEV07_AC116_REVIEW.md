# SECDEV-07 / SEC-P5 — riesame AC-116 delle evidenze della candidata

25 dicembre 2026. **SECDEV-07: accettazione del processo verificabile del prodotto (5/5, AC-116); SEC-P5: riscontro parziale.** Riesame documentale interno di evidenze effettive già eseguite, senza nuova scansione, verifica intrusiva, accesso all'hosting o attestazione indipendente. AC-116 nella [specifica funzionale](specifications/Specifica_funzionale_LMS_Joomla_1.0.md) richiede analisi del report di release/dipendenze, threat model, review, controlli disponibili e blocchi non ignorati. L'assessment indipendente e il gate di pubblicazione sono separati, non derogati.

## Provenienza e candidata

- [CI ufficiale .87, run 51687805385](https://github.com/jeckodevelopment/jd_learn/actions/runs/51687805385), head `7e111154402639f731c936fd62b658007bb8a807`. [Preflight effettivo](https://github.com/jeckodevelopment/jd_learn/actions/runs/51687805385/job/159778573121). Il pacchetto ufficiale .87 è stato installato nativamente su tst; prove di aggiornamento e sicurezza prodotto già registrate.
- Candidata 1.0.0 dry-run #4, [run 51817882327](https://github.com/jeckodevelopment/jd_learn/actions/runs/51817882327), [artefatto](https://github.com/jeckodevelopment/jd_learn/actions/runs/51817882327/artifacts/17859824279), source `9b110627c8f9c378e40008ba03234b415054e7be`, pacchetto SHA-256 `7dbf1d3576fef45d98d31a6c4b8591892761bef2bb5d5c64b9fdb3ac33abd557`. Preparazione riuscita, pubblicazione saltata. Digest identico ai dry-run precedenti della candidata 1.0.0 installata e verificata nel [verbale di consegna/hardening](QA_EVIDENCE_2026-12-25_CANDIDATE_DELIVERY_HARDENING.md); confronto .87/1.0.0 documentato nel verbale (628 membri identici, 14 variazioni di metadata su 642). Non si inferisce una nuova analisi completa della candidata dal solo digest.

## SECDEV-07 — mappatura dei cinque criteri

| Criterio | Evidenza riesaminata ed esito |
| --- | --- |
| 01 processo verificabile | [Registro assurance](SECDEV_07_SECURITY_ASSURANCE_1.0.0.json) e [procedura](SECDEV_07_ASSURANCE_PROCESS_1.0.0.md), preflight .87: 10 controlli tracciati, 4 gap esplicitamente mantenuti, fixture di integrità verificate. |
| 02 threat model, review, dipendenze, controlli | [SEC-P1 .81](QA_EVIDENCE_2026-12-23_SEC_P1_JINSTANT.md) e [SEC-P2 candidata](QA_EVIDENCE_2026-12-25_CANDIDATE_DELIVERY_HARDENING.md); preflight .87: 245 file Python/JS senza errori sintassi, Semgrep 0 finding nelle regole dichiarate, 3+3 fixture, Ruff 1.357 storici/0 nuovi, 6.722 blob Git controllati senza firme note né oversize; 12 ZIP/641 file, nessuna dipendenza vendorizzate inattese e 654 entry scansionate nel perimetro documentato. Non è SCA dell'intera piattaforma. |
| 03 riferimento ASVS | [Security/privacy release gate](SECURITY_PRIVACY_RELEASE_GATE_1.0.0.md) e preflight effettivo: riferimento OWASP ASVS 5.0.0 fissato; nessuna affermazione di certificazione o conformità completa. |
| 04 vulnerabilità bloccanti non ignorate | [Controllo candidata](SECDEV_07_CANDIDATE_EVIDENCE_1.0.0.md) e [gate SEC-P5](SEC_P5_RELEASE_DECISION_1.0.0.md): controlli fail-closed eseguiti nel preflight .87; la candidata è preparata senza pubblicazione. Nel perimetro software censito 0 critici/alti irrisolti, due rischi esplicitamente aperti sul deployment; il gate di pubblicazione resta in vigore. |
| 05 motivazioni e finding | [Registro SEC-P2](SEC_P2_FINDINGS_1.0.0.json) e [risk review SEC-P5](SEC_P5_RISK_REVIEW_1.0.0.json): 7 finding, 5 mitigazioni documentate nel software/CI, 2 gate esterni non chiusi. Schema 2 richiede motivo, evidenza e riprova; nessun nuovo falso positivo o non applicabilità attribuiti, nessuna deroga. |

La chiusura AC-116 riguarda la disponibilità, coerenza e verifica del processo software; non autorizza la distribuzione. Quattro gap restano espliciti: SCA/advisory sulla piattaforma e servizi effettivi; segreti e configurazione hosting; assessment indipendente e retest; debito stilistico e analisi più approfondita. Non sono stati verificati né dichiarati risolti.

## SEC-P5 — riscontro parziale registrato

- Criterio 01: le cinque famiglie di E2E pertinenti sono state eseguite nella matrice .87 (quattro job: [PHP 8.4/MySQL](https://github.com/jeckodevelopment/jd_learn/actions/runs/51687805385/job/159779463723), [PHP 8.3/MySQL](https://github.com/jeckodevelopment/jd_learn/actions/runs/51687805385/job/159779463749), [PHP 8.3/MariaDB](https://github.com/jeckodevelopment/jd_learn/actions/runs/51687805385/job/159779463750), [PHP 8.4/MariaDB](https://github.com/jeckodevelopment/jd_learn/actions/runs/51687805385/job/159779463772)). Cumulativo con [risk review nativo SEC-P1](QA_EVIDENCE_2026-12-23_SEC_P1_JINSTANT.md), non equivale a test indipendente sulla candidata.
- Criterio 02: risk review interna e perimetro tracciati, evidenze .87 e candidata riesaminate; assessment indipendente e retest non eseguiti.
- Criterio 03: sette finding riconciliati, cinque mitigati e due esterni aperti; nessuna attestazione di assenza di altre vulnerabilità.
- Criterio 04: resta il NO-GO storico del 08/12 sullo snapshot allora verificato. Il gate legato alla candidata è verificato su fixture; il dry-run non pubblica. **Nessuna nuova decisione umana finale né approvazione GO.** Restano assessment indipendente/retest, verifiche storage legacy, advisory/patch di deployment, privacy/restore/CMP e collaudo/IMP-10, senza alterare REL-01.

Conclusione: SECDEV-07 superato nel perimetro AC-116; SEC-P5 registra evidenza parziale (non integrale). Nessun cambiamento runtime, CI, baseline, record di approvazione o pubblicazione. Risultato atteso dopo il precedente PERF-05: 228/234 (97,44%) integrali, 6 parziali, 0 non eseguiti, 0 falliti, 234/234 con un esito registrato (100% copertura, non accettazione integrale).
