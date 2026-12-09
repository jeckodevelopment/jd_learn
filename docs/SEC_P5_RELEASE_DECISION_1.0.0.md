# SEC-P5 — decisione di sicurezza e gate di pubblicazione 1.0.0

## Decisione registrata: NO-GO

L'8 dicembre 2026 la revisione tecnica dello stato di sviluppo `0.74.2-dev` (main `86c525b1326a3684eec6b6f2423df604964a8ddf`, [CI PR #1343](https://github.com/jeckodevelopment/jd_learn/actions/runs/48172617191), commit testato `e2dc950066f672692f40e5119a2403d04cd065ba`) conclude **NO-GO per il rilascio stabile**. Record machine-readable: [SEC_P5_RELEASE_DECISION_1.0.0.json](SEC_P5_RELEASE_DECISION_1.0.0.json). Non è una decisione sulla futura candidata finale e non attribuisce al titolare un'approvazione umana non ricevuta.

Motivazioni: i cinque gruppi di test negativi e il risk review interno esistono; i due finding di deployment SEC-P2 rimangono bloccanti, hosting/patch effettive, privacy/restore, CMP reale, assessment indipendente e collaudo IMP-10 non risultano conclusi. La candidata stabile esatta non è ancora identificata. Nessun finding esterno è dichiarato risolto, nessun penetration test indipendente eseguito, nessun GO.

## Controllo eseguibile di pubblicazione

La build di sviluppo e il dry-run candidato restano consentiti. Prima di ogni pubblicazione stabile, dopo la verifica DOC-10 e prima di `gh release create` o FTPS, `tools/sec_p5_release_approval.py` valida un record esplicito, fornito come secret dell'environment protetto `jdlearn-release-production`, denominato `JDLEARN_SEC_P5_APPROVAL`. Assente, invalido, NO-GO, incompleto o riferito a un'altra candidata: blocco. Nessun payload viene stampato. Non è previsto alcun valore predefinito o bypass.

Il responsabile del rilascio, dopo le verifiche reali e l'esame dei rapporti, prepara un record JSON schema 2 contenente:
- `decision`: go; `approved_by`, `approved_on` (YYYY-MM-DD), `rationale` motivata.
- `version`, `source_commit`, `package_sha256` copiati dalla specifica evidenza DOC-10, e `candidate_evidence_sha256` calcolato sui byte esatti di RELEASE_CANDIDATE_EVIDENCE.json.
- `open_critical_high`: 0; `open_release_blockers`: array vuoto, solo dopo risoluzione e retest documentati.
- `checks`: esattamente le undici chiavi qui sotto, ognuna con `status: passed` ed `evidence` (riferimento al rapporto effettivo, non credenziali o dati degli studenti).

| Chiave | Evidenza da esaminare |
| --- | --- |
| full_ci | Matrice completa, Chromium, CSV sul sorgente della candidata |
| sec_p1_threat_model | Threat model, ASVS versionato e review attualizzati |
| sec_p2_hardening_and_advisories | Advisory aggiornati, supply chain, ZIP, segreti e retest |
| sec_p3_privacy_retention_restore | Privacy, export/rimozione, retention, backup/restore |
| sec_p4_live_cmp_and_storage | Scansioni effettive desktop/mobile e CMP |
| sec_p5_independent_assessment_and_retest | Assessment indipendente, finding e retest |
| legacy_video_storage | Audit read-only e bonifica/isolamento verificati |
| host_joomla_php_patches | Versioni e patch hosting effettive |
| manual_joomla_acceptance | Testbook di accettazione Joomla |
| imp10_release_acceptance | Installazione, upgrade, compatibilità, feed e decisione finale |
| incident_response_and_rollback | Processo incidenti, recupero e responsabilità |

Non inserire il record di GO nel repository o in chat. Conservare separatamente il rapporto approvato e la decisione motivata nel registro di rilascio, impostare il secret soltanto nell'environment protetto, mantenere required reviewers, conferma e flag di pubblicazione preesistenti. Dopo pubblicazione rimuovere l'approvazione. Una nuova versione, commit, ZIP, note o altre modifiche all'evidenza rendono l'approvazione precedente inutilizzabile. Anche una rigenerazione con data diversa può cambiare il digest: ripetere il dry-run e il riesame prima di autorizzare. Il controllo verifica forma, completezza e legame crittografico con la candidata; non certifica la veridicità dei rapporti umani e non sostituisce le protezioni GitHub o i collaudi.

## Riesame strutturato SECDEV-07

Nel record schema 2 includere `security_review`: `candidate_evidence_sha256`,
`reviewed_by`, `reviewed_on`, riferimento `scan_report`, inventario
`platform` e lista `findings`. Consultare il
[contratto dei campi](SECDEV_07_CANDIDATE_EVIDENCE_1.0.0.md).
I vecchi record schema 1 non sono accettati. Non autorizza né programma
una pubblicazione; il responsabile continua a verificare i riscontri effettivi.

## Riconciliazione implementativa

SEC-P5/01–03: suite E2E negative, risk review interno, mitigazioni e finding registrati nei deliverable esistenti. SEC-P5/04: decisione NO-GO motivata e registrata sullo snapshot, strumento di controllo della decisione finale e prove positive/negative sintetiche integrate nel preflight. Chiusura software candidata 4/4 subordinata alla CI completa. Il gate di rilascio finale resta non superato. Nessun incremento SemVer o migrazione: tooling e documentazione, non runtime Joomla.
