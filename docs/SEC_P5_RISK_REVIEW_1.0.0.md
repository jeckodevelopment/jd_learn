# SEC-P5 — risk review del sorgente JD Learn 1.0.0

**Data:** 28 novembre 2026. **Snapshot del sorgente:** `79d42e57c4364481478974069a7df8ebc31e43a6` (main, pacchetto di sviluppo 0.64.22-dev). Questo documento attesta un **risk review tecnico interno del codice e dei controlli CI**, non un penetration test indipendente e non una review dell'hosting o della release candidate finale.

## Perimetro e metodo

Sono stati riletti il [threat model SEC-P1](SEC_P1_THREAT_MODEL_1.0.0.md), l'[inventario delle superfici](SEC_P1_THREAT_CONTROL_EVIDENCE_1.0.0.csv), il [registro dei finding SEC-P2](SEC_P2_FINDINGS_1.0.0.json) e le [cinque suite negative SEC-P5](SEC_P5_NEGATIVE_E2E_1.0.0.json). Il riesame confronta ogni finding con mitigazione, marker nel codice corrente, prova prevista e rischio residuo. Il gate `tests/sec-p5-risk-review.py` ricontrolla coerenza, prove, blocchi sull'hosting e casi negativi di integrità. Non sostituisce un test dinamico o un attacco simulato.

## Finding riesaminati

| Finding | Severità | Esito sul software corrente | Residuo |
| --- | --- | --- | --- |
| `MAILQUEUE-GLOBAL-ACL` | high | Mitigazione documentata con riferimenti a codice e CI | Confermare in CI il doppio vincolo core.manage + jlms.audit.view; ripetere su ruoli installati. |
| `VIDEO-ROOT` | high | Mitigazione documentata con riferimenti a codice e CI | La root deve rimanere privata e fallire chiusa; verificare anche la configurazione del webserver. |
| `VIDEO-LEGACY-STORAGE` | high | Non verificato sul deployment | BLOCCANTE: audit read-only delle installazioni esistenti, GET/HEAD/Range, isolamento o bonifica dei .blob precedenti. |
| `JOOMLA-CORE-DEPENDENCIES-NOV2026` | unknown | Non verificato sul deployment | BLOCCANTE: verificare la patch Joomla effettivamente installata e gli advisory upstream pertinenti. |
| `PHP-PATCH-FLOOR-20261119` | high | Mitigazione documentata con riferimenti a codice e CI | Controllo CI sulle patch PHP; verificare separatamente versione e patch PHP dell'hosting. |
| `DISTRIBUTABLE-ARCHIVE` | high | Mitigazione documentata con riferimenti a codice e CI | Eseguire scanner ricorsivo ZIP e inventario dipendenze su ogni artefatto candidato. |
| `HISTORICAL-SECRET-SIGNATURES` | high | Mitigazione documentata con riferimenti a codice e CI | Verificare la scansione delle firme note, incluse le revisioni Git raggiungibili; non implica assenza di altri segreti. |

**Risultato verificabile sul sorgente:** 5 finding mitigati nel perimetro source/CI/package fra i sette censiti; **non** è una dichiarazione di assenza di altre vulnerabilità. Il registro non prova l'effettiva disponibilità dell'ultima patch PHP o Joomla sull'hosting.

## Test negativi collegati

- `roster-authorization`: `php tests/joomla-roster.php .runtime/joomla` — la CI esegue gli assert documentati in `tests/joomla-roster.php`.
- `learning-identity-and-revocation`: `python3 tests/learning-http.py .runtime/joomla` — la CI esegue gli assert documentati in `tests/learning-http.py`.
- `quiz-http-revocation`: `python3 tests/quiz-attempts-http.py .runtime/joomla` — la CI esegue gli assert documentati in `tests/quiz-attempts-http.py`.
- `video-csrf-and-ownership`: `python3 tests/video-http.py .runtime/joomla` — la CI esegue gli assert documentati in `tests/video-http.py`.
- `private-materials-and-upload-controls`: `python3 tests/materials-http.py .runtime/joomla` — la CI esegue gli assert documentati in `tests/materials-http.py`.

Le suite agiscono su Joomla disposable o su fixture CI: verificano i comportamenti dichiarati **per il commit effettivamente testato**. Gli esiti completi vanno associati al run di PR; questo report descrive il controllo e non anticipa il risultato della nuova CI.

## Rischi non accettati e passaggi obbligatori

1. **VIDEO-LEGACY-STORAGE:** controllare sulla specifica installazione i vecchi file `.blob` e l'accessibilità via richieste statiche GET/HEAD/Range. Migrare o isolare prima del rilascio, non eliminare automaticamente materiali storici.
2. **JOOMLA-CORE-DEPENDENCIES-NOV2026:** verificare release e advisory reali del Joomla installato e aggiornare se necessario. Controllare anche le patch PHP dell'hosting.
3. Eseguire una **valutazione indipendente/penetration test** della candidata finale su ambiente autorizzato, con casi ACL/IDOR, upload e storage, CSRF, token, SMTP, plugin terzi e media reali; documentare criticità, rimedi, retest, ambiente e versione.
4. Eseguire collaudi manuali Joomla e registrare separatamente la decisione definitiva **go/no-go** su una precisa build 1.0.0.

**Conclusione:** il riesame implementativo del sorgente e delle mitigazioni conosciute può essere attestato da CI, ma il rilascio stabile è **bloccato** dai rischi esterni irrisolti e dai gate di accettazione ancora pendenti. SEC-P5/criterion_04 non viene promosso; questa non è un'autorizzazione al go-live. Nessun dato personale, segreto o risultato di test sull'hosting è stato acquisito.

## Aggiornamento 8 dicembre 2026

La [decisione NO-GO sullo snapshot corrente](SEC_P5_RELEASE_DECISION_1.0.0.md) e il controllo eseguibile di approvazione costituiscono il deliverable implementativo criterion_04. Il flag `final_go_no_go_taken=false` del rapporto storico rimane corretto: nessuna decisione finale sulla futura candidata stabile. I rischi di deployment e l'assessment indipendente restano bloccanti.
